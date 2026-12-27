<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Support\NomorDokumen;
use App\Models\Supplier;
use App\Services\NotifikasiStokService;

class TransactionService
{
    public function __construct(
        private StockService $stock,
        private PelangganService $pelanggan,
        private PayableService $utang,
    ) {}

    // ---- Transaksi utama ----

    // Jual: stok berkurang, harga dari server, diskon member dari aturan saat ini
    public function sell(User $kasir, ?User $pelanggan, array $items, array $bayar, ?string $catatan = null): Transaction
    {
        if ($pelanggan && ! $pelanggan->isMember()) {
            throw ApiException::unprocessable('Transaksi dengan pelanggan hanya untuk akun member.');
        }

        if ($pelanggan && ! $pelanggan->is_active) {
            throw ApiException::unprocessable('Pelanggan ini nonaktif.');
        }

        $baris = $this->siapkanBaris($items, beli: false);

        // Nomor diambil di luar transaksi: jika stok kurang, nomor ini tetap terpakai
        // sehingga tampak sebagai loncatan (transaksi gagal).
        $nomor = NomorDokumen::berikutnya(NomorDokumen::INV);

        return $this->jalankan(function () use ($kasir, $pelanggan, $baris, $bayar, $catatan, $nomor) {
            $persen   = $this->pelanggan->diskonUntuk($pelanggan);
            $subtotal = $this->jumlah($baris);
            $diskon   = round($subtotal * $persen / 100, 2);
            $total    = $subtotal - $diskon;

            // Pembayaran: tunai wajib cukup, transfer dianggap pas
            $metode     = $bayar['metode'];
            $diterima   = in_array($metode, ['TRANSFER', 'QRIS'],true) ? $total : (float) $bayar['uang_diterima'];

            if ($diterima < $total) {
                throw ApiException::unprocessable('Uang diterima kurang dari total belanja.');
            }

            $trx = $this->buatHeader('sell', $kasir, $pelanggan?->id, $nomor, [
                'subtotal'         => $subtotal,
                'discount_percent' => $persen,
                'discount_amount'  => $diskon,
                'total'            => $total,
                'metode_bayar'     => $metode,
                'uang_diterima'    => $diterima,
                'kembalian'        => round($diterima - $total, 2),
                'remarks'          => $catatan,
            ]);

            $this->catatItem($trx, $baris, arah: -1);

            if ($pelanggan) {
                $this->pelanggan->catatTransaksi($pelanggan, 1);
            }

            return $trx->load('items.barang');
        });
    }

    // Beli stok bertambah. Cara bayar Lunas, atau UTANG dengan DP opsional (cicilan pertama).
    // $pembelian: supplier_id, no_faktur, mode (LUNAS/UTANG), dp, metode_dp, jatuh_tempo, remarks
    public function buy(User $aktor, array $items, array $pembelian): Transaction
    {
        $supplier = Supplier::aktif()->find($pembelian['supplier_id'])
            ?? throw ApiException::unprocessable('Supplier tidak ditemukan atau nonaktif.');

        $mode  = $pembelian['mode'] ?? 'LUNAS';
        $baris = $this->siapkanBaris($items, beli: true);
        $total = $this->jumlah($baris);
        $dp    = $mode === 'UTANG' ? round((float) ($pembelian['dp'] ?? 0), 2) : 0.0;

        if ($mode === 'UTANG' && $dp >= $total) {
            throw ApiException::unprocessable('DP harus lebih kecil dari total. Untuk lunas, pilih Lunas.');
        }

        // Nomor dibuat di luar transaksi (lihat NomorDokumen)
        $nomor      = NomorDokumen::berikutnya(NomorDokumen::PBL);

        return $this->jalankan(function () use ($aktor, $baris, $total, $dp, $mode, $supplier, $pembelian, $nomor) {
            $trx = $this->buatHeader('buy', $aktor, null, $nomor, [
                'supplier_id'      => $supplier->id,
                'no_faktur'        => $pembelian['no_faktur'] ?? null,
                'subtotal'         => $total,
                'discount_percent' => 0,
                'discount_amount'  => 0,
                'total'            => $total,
                'dp'               => $dp,
                'metode_dp'        => $dp > 0 ? ($pembelian['metode_dp'] ?? 'TUNAI'): null,
                'remarks'          => $pembelian['remarks'] ?? null,
            ]);

            $this->catatItem($trx, $baris, arah: 1);

            if ($mode === 'UTANG') {
                // Tagihan = total - DP. DP sudah dibayar saat pembelian, jadi tidak mengurangi sisa.
                $this->utang->buat($trx, $total - $dp, $pembelian['jatuh_tempo'] ?? null);
            }

            return $trx->load('items.barang', 'supplier', 'utang');
        });
    }

    // Penyesuaian stok (ADJ): delta pcs positif menambah, negatif mengurangi
    public function penyesuaian(User $aktor, StockBarang $barang, float $delta, string $catatan): Transaction
    {
        if ($delta == 0) {
            throw ApiException::unprocessable('Perubahan stok tidak boleh 0.');
        }

        $nomor = NomorDokumen::berikutnya(NomorDokumen::ADJ);

        return $this->jalankan(function () use ($aktor, $barang, $delta, $catatan, $nomor) {
            $harga = $barang->harga();

            $trx = $this->buatHeader('manage', $aktor, null, $nomor, [
                'subtotal'         => 0,
                'discount_percent' => 0,
                'discount_amount'  => 0,
                'total'            => 0,
                'remarks'          => $catatan,
            ]);

            $sisa = $this->stock->apply([$barang->id => $delta]);
            $pcs  = abs($delta);

            TransactionItem::create([
                'transaction_id'  => $trx->id,
                'id_stock_barang' => $barang->id,
                'qty_pcs'         => $pcs,
                'price'           => $harga,
                'subtotal'        => $pcs * $harga,
                'stock_change'    => $delta,
                'stock_after'     => $sisa[$barang->id],
            ]);

            return $trx->load('items.barang');
        });
    }

    // ---- Pembatalan dan retur ----

    public function batal(Transaction $trx, string $alasan): Transaction
    {
        return $this->tutup($trx, Transaction::DIBATALKAN, $alasan);
    }

    public function retur(Transaction $trx, string $alasan): Transaction
    {
        if ($trx->type !== 'sell') {
            throw ApiException::unprocessable('Retur hanya untuk transaksi penjualan.');
        }

        return $this->tutup($trx, Transaction::DIRETUR, $alasan);
    }

    // ---- Helper internal: setiap aturan hanya ditulis sekali ----

    private function tutup(Transaction $trx, string $status, string $alasan): Transaction
    {
        return $this->jalankan(function () use ($trx, $status, $alasan) {
            $kunci = Transaction::with('items', 'customer')->lockForUpdate()->findOrFail($trx->id);

            if ($kunci->status !== Transaction::SELESAI) {
                throw ApiException::unprocessable('Transaksi ini sudah dibatalkan atau diretur.');
            }

            // Pembelian yang sudah punya pembayaran utang tidak bisa dibatalkan
            if ($kunci->type === 'buy' && $kunci->dp > 0) {
                throw ApiException::unprocessable('Pembelian dengan DP tidak bisa dibatalkan.');
            }

            $perubahan = [];
            foreach ($kunci->items as $item) {
                $perubahan[$item->id_stock_barang] = -(float) $item->stock_change;
            }

            $this->stock->apply($perubahan);

            $kunci->update(['status' => $status, 'cancel_reason' => $alasan]);

            if ($kunci->type === 'sell' && $kunci->customer) {
                $this->pelanggan->catatTransaksi($kunci->customer, -1);
            }

            return $kunci->load('items.barang');
        });
    }

    private function siapkanBaris(array $items, bool $beli): array
    {
        $baris = [];

        foreach ($items as $item) {
            $barang = StockBarang::with('detail')->find($item['barang_id']);

            if (! $barang || ! $barang->is_active || ! $barang->detail) {
                throw ApiException::unprocessable('Barang tidak ditemukan atau nonaktif.');
            }

            if (isset($baris[$barang->id])) {
                throw ApiException::unprocessable("{$barang->nama_barang} hanya boleh muncul sekali dalam satu transaksi.");
            }

            if ($beli && ! isset($item['harga'])) {
                throw ApiException::unprocessable("Harga beli untuk {$barang->nama_barang} wajib diisi.");
            }

            $baris[$barang->id] = [
                'barang_id' => $barang->id,
                'pcs'       => $this->stock->toPcs($barang, (float) $item['qty'], $item['satuan'] ?? 'pcs'),
                'harga'     => $beli ? (float) $item['harga'] : $barang->harga(),
            ];
        }

        return array_values($baris);
    }

    private function catatItem(Transaction $trx, array $baris, int $arah): void
    {
        $perubahan = [];
        foreach ($baris as $b) {
            $perubahan[$b['barang_id']] = $arah * $b['pcs'];
        }

        $sisa = $this->stock->apply($perubahan);

        foreach ($baris as $b) {
            TransactionItem::create([
                'transaction_id'  => $trx->id,
                'id_stock_barang' => $b['barang_id'],
                'qty_pcs'         => $b['pcs'],
                'price'           => $b['harga'],
                'subtotal'        => $b['pcs'] * $b['harga'],
                'stock_change'    => $arah * $b['pcs'],
                'stock_after'     => $sisa[$b['barang_id']],
            ]);
        }
    }

    private function jumlah(array $baris): float
    {
        return array_sum(array_map(fn ($b) => $b['pcs'] * $b['harga'], $baris));
    }

    // Satu-satunya pembungkus transaksi yang mengubah stok.
    // Menjalankan aksi di dalam DB::transaction, lalu memberi tahu NotifikasiStokService
    // SETELAH transaksi berhasil disimpan. Kalau gagal, tidak ada email.
    private function jalankan(callable $aksi): Transaction
    {
        $notifikasi = app(NotifikasiStokService::class);

        try {
            $trx = DB::transaction($aksi);
        } catch (\Throwable $e) {
            $notifikasi->batalkan();
            throw $e;
        }

    $notifikasi->selesai();

    return $trx;
    }

    // Satu-satunya pembuat header transaksi
    private function buatHeader(string $type, User $user, ?string $customerId, string $nomor, array $angka): Transaction
    {
        return Transaction::create(array_merge([
            'invoice_no'  => $nomor,
            'type'        => $type,
            'user_id'     => $user->id,
            'customer_id' => $customerId,
            'status'      => Transaction::SELESAI,
        ], $angka));
    }
}
