<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\Budget;
use App\Models\BudgetItem;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Support\NomorDokumen;
use App\Support\StockQty;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

// Satu-satunya tempat aturan RAB: buat, ubah, finalkan, batalkan, hapus, dan realisasi.
class BudgetService
{
    public function __construct(private StockService $stock) {}

    public function buat(array $data, User $aktor): Budget
    {
        $nomor = NomorDokumen::berikutnya(NomorDokumen::RAB);

        return DB::transaction(function () use ($data, $aktor, $nomor) {
            $budget = Budget::create([
                'budget_number' => $nomor,
                'title'         => $data['judul'],
                'period_start'  => $data['periode_awal'],
                'period_end'    => $data['periode_akhir'],
                'status'        => Budget::DRAFT,
                'created_by'    => $aktor->id,
            ]);

            $this->simpanItem($budget, $data['items']);

            return $budget->load('items.barang.detail');
        });
    }

    public function ubah(Budget $budget, array $data): Budget
    {
        $this->pastikanStatus($budget, Budget::DRAFT, 'RAB hanya bisa diubah saat masih draft.');

        return DB::transaction(function () use ($budget, $data) {
            $budget->update([
                'title'        => $data['judul'],
                'period_start' => $data['periode_awal'],
                'period_end'   => $data['periode_akhir'],
            ]);

            $budget->items()->delete();
            $this->simpanItem($budget, $data['items']);

            return $budget->load('items.barang.detail');
        });
    }

    public function finalkan(Budget $budget, User $aktor): Budget
    {
        $this->pastikanStatus($budget, Budget::DRAFT, 'Hanya RAB draft yang bisa difinalkan.');

        if ($budget->items()->doesntExist()) {
            throw ApiException::unprocessable('RAB belum punya barang.');
        }

        $budget->update([
            'status'       => Budget::FINAL,
            'finalized_at' => now(),
            'finalized_by' => $aktor->id,
        ]);

        return $budget;
    }

    public function batalkan(Budget $budget): Budget
    {
        if ($budget->status === Budget::DIBATALKAN) {
            throw ApiException::unprocessable('RAB ini sudah dibatalkan.');
        }

        $budget->update(['status' => Budget::DIBATALKAN]);

        return $budget;
    }

    public function hapus(Budget $budget): void
    {
        $this->pastikanStatus($budget, Budget::DRAFT, 'Hanya RAB draft yang bisa dihapus. RAB final cukup dibatalkan.');

        DB::transaction(function () use ($budget) {
            $budget->items()->delete();
            $budget->delete();
        });
    }

    // Rincian per barang dan total. Dipakai halaman detail.
    public function ringkasan(Budget $budget): array
    {
        $budget->loadMissing('items.barang.detail');
        $realisasi = $this->realisasiPerBarang($budget);

        $baris = $budget->items->map(function (BudgetItem $item) use ($realisasi) {
            $barang    = $item->barang;
            $real      = $realisasi->get($item->id_stock_barang);
            $realPcs   = (float) ($real->qty ?? 0);
            $realNilai = (float) ($real->nilai ?? 0);
            $estTotal  = (float) $item->est_total;

            return [
                'nama'       => $barang->nama_barang,
                'est_label'  => StockQty::label((float) $item->est_qty_pcs, $barang->baseQty(), $barang->type),
                'est_total'  => $estTotal,
                'real_label' => StockQty::label($realPcs, $barang->baseQty(), $barang->type),
                'real_total' => $realNilai,
                'sisa'       => round($estTotal - $realNilai, 2),
                'persen'     => $this->persen($realNilai, $estTotal),
            ];
        })->values()->all();

        $estimasi  = array_sum(array_column($baris, 'est_total'));
        $realisasiTotal = array_sum(array_column($baris, 'real_total'));

        return [
            'baris' => $baris,
            'total' => [
                'estimasi'  => $estimasi,
                'realisasi' => $realisasiTotal,
                'sisa'      => round($estimasi - $realisasiTotal, 2),
                'persen'    => $this->persen($realisasiTotal, $estimasi),
            ],
        ];
    }

    // Hanya total. Dipakai daftar RAB dan nanti kartu dashboard.
    public function total(Budget $budget): array
    {
        return $this->ringkasan($budget)['total'];
    }

    // ---- Helper internal ----

    private function simpanItem(Budget $budget, array $items): void
    {
        $sudahAda = [];
        $total    = 0.0;

        foreach ($items as $item) {
            $barang = StockBarang::with('detail')->find($item['barang_id'])
                ?? throw ApiException::unprocessable('Barang tidak ditemukan.');

            if (isset($sudahAda[$barang->id])) {
                throw ApiException::unprocessable("{$barang->nama_barang} hanya boleh muncul sekali dalam RAB.");
            }
            $sudahAda[$barang->id] = true;

            $pcs      = $this->stock->toPcs($barang, (float) $item['qty'], $item['satuan'] ?? 'pcs');
            $harga    = (float) $item['harga'];
            $subtotal = round($pcs * $harga, 2);
            $total   += $subtotal;

            BudgetItem::create([
                'budget_id'          => $budget->id,
                'id_stock_barang'    => $barang->id,
                'est_qty_pcs'        => $pcs,
                'est_harga_per_pcs'  => $harga,
                'est_total'          => $subtotal,
            ]);
        }

        $budget->update(['total_estimate' => round($total, 2)]);
    }

    // Realisasi: pembelian selesai di dalam periode, untuk barang yang ada di RAB
    private function realisasiPerBarang(Budget $budget)
    {
        return TransactionItem::query()
            ->join('transactions as t', 't.id', '=', 'transaction_items.transaction_id')
            ->where('t.type', Transaction::JENIS_PEMBELIAN)
            ->where('t.status', Transaction::SELESAI)
            ->whereBetween('t.created_at', [
                Carbon::parse($budget->period_start)->startOfDay(),
                Carbon::parse($budget->period_end)->endOfDay(),
            ])
            ->whereIn('transaction_items.id_stock_barang', $budget->items->pluck('id_stock_barang'))
            ->groupBy('transaction_items.id_stock_barang')
            ->selectRaw('transaction_items.id_stock_barang, SUM(transaction_items.qty_pcs) AS qty, SUM(transaction_items.subtotal) AS nilai')
            ->get()
            ->keyBy('id_stock_barang');
    }

    private function persen(float $bagian, float $total): float
    {
        return $total > 0 ? round($bagian / $total * 100, 1) : 0.0;
    }

    private function pastikanStatus(Budget $budget, string $status, string $pesan): void
    {
        if ($budget->status !== $status) {
            throw ApiException::unprocessable($pesan);
        }
    }
}
