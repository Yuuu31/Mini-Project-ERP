<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\Payable;
use App\Models\PayablePayment;
use App\Models\Transaction;
use App\Support\Format;
use App\Support\NomorDokumen;
use Illuminate\Support\Facades\DB;

class PayableService
{
    private const TOLERANSI = 0.00001;

    // Membuat utang untuk satu pembelian. Dipanggil di dalam DB::transaction pembelian.
    public function buat(Transaction $trx, float $tagihan, ?string $jatuhTempo): Payable
    {
        if ($tagihan <= 0) {
            throw ApiException::unprocessable('Tagihan utang harus lebih dari 0.');
        }

        return Payable::create([
            'transaction_id'    => $trx->id,
            'supplier_id'       => $trx->supplier_id,
            'total_tagihan'     => round($tagihan, 2),
            'total_dibayar'     => 0,
            'jatuh_tempo'       => $jatuhTempo,
            'status'            => Payable::BELUM,
        ]);
    }

    // Bayar cicilan atau lunas dari halaman utang, Dipanggil dari controller dengan 5 argument.
    // Nomor PAY dibuat di sini, diluar transaksi(lihat NomorDokumen).
    public function bayar(Payable $utang, float $jumlah, string $metode, ?string $catatan, $oleh): PayablePayment
    {
        $nomor = NomorDokumen::berikutnya(NomorDokumen::PAY);

        return DB::transaction(fn () => $this->catatPembayaran($utang, $jumlah, $metode, $catatan, $nomor, $oleh));
        }

        // Inti pencatatan pembayaran. Harus dipanggil di dalam DB::transaction.
        // Dipakai juga oleh DP pada pembelian, yang nomornya sudah dibuat lebih dulu.
    public function catatPembayaran(Payable $utang, float $jumlah, string $metode, ?string $catatan, string $nomor, string $oleh): PayablePayment
    {
        $kunci = Payable::whereKey($utang->id)->lockForUpdate()->firstOrFail();

        if ($kunci->sudahTutup()) {
            throw ApiException::unprocessable('Utang ini sudah lunas atau dibatalkan.');
        }

        if ($jumlah <= 0) {
            throw ApiException::unprocessable('Jumlah bayar harus lebih dari 0');
        }

        if ($jumlah > $kunci->sisa() + self::TOLERANSI) {
            throw ApiException::unprocessable('Jumlah melebihi sisa utang: '.Format::rupiah($kunci->sisa()).'.');
        }

        $bayar = PayablePayment::create([
            'payable_id'    => $kunci->id,
            'no_bukti'      => $nomor,
            'tanggal'       => now(),
            'jumlah'        => round($jumlah, 2),
            'metode'        => $metode,
            'catatan'       => $catatan,
            'created_by'    => $oleh,
        ]);

        $kunci->total_dibayar = round($kunci->total_dibayar + $jumlah, 2);
        $kunci->status = $kunci->sisa() <= self::TOLERANSI ? Payable::LUNAS : Payable::SEBAGIAN;
        $kunci->save();

        return $bayar;
    }

     // Dipanggil saat pembelian dibatalkan. Gagal jika utangnya sudah ada pembayaran.
    public function batalkanUntuk(Transaction $trx): void
    {
        $utang = Payable::where('transaction_id', $trx->id)->lockForUpdate()->first();

        if (! $utang) {
            return;
        }

        if ($utang->total_dibayar > 0) {
            throw ApiException::unprocessable('Pembelian ini sudah punya pembayaran utang, tidak bisa dibatalkan.');
        }

        $utang->update(['status' => Payable::DIBATALKAN]);
    }
}



