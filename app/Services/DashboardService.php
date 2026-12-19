<?php

namespace App\Services;

use App\Models\DetailQty;
use App\Models\StockBarang;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use App\Support\Format;
use App\Support\Periode;
use Carbon\Carbon;

class DashboardService
{
    public function for(User $user, ?string $kata = null, ?array $filter = null): array
    {
        if (! $user->isOwner()) {
            return $this->member($user);
        }

        $filter ??= Periode::dariFilter();

        return $this->owner($kata, $filter);
    }

    private function owner(?string $kata, array $filter): array
    {
        $periode = Periode::rentang($filter);

        $awal = $filter['awal']->copy();
        $akhir = $filter['akhir']->copy();

        // Perbandingan dengan periode sebelumnya yang memiliki durasi sama.
        $jumlahHari = $awal->diffInDays($akhir) + 1;

        $akhirLalu = $awal->copy()->subSecond();
        $awalLalu = $akhirLalu->copy()->subDays($jumlahHari)->addSecond();

        $lalu = [$awalLalu, $akhirLalu];

        $jualIni  = Transaction::totalPenjualan($periode);
        $jualLalu = Transaction::totalPenjualan($lalu);
        $trxIni   = Transaction::jumlahPenjualan($periode);
        $trxLalu  = Transaction::jumlahPenjualan($lalu);

        return [
            'stats' => [
                $this->kartu('Total Penjualan', $jualIni, 'rupiah', 'bi-cash-stack', Format::persen($jualIni, $jualLalu)),
                $this->kartu('Total Transaksi', $trxIni, 'angka', 'bi-receipt', Format::persen($trxIni, $trxLalu), 'transaksi'),
                $this->kartu('Nilai Inventori', DetailQty::totalNilai(), 'rupiah', 'bi-box-seam'),
                $this->kartu('Total Stok', DetailQty::totalPcs(), 'angka', 'bi-stack', null, 'pcs'),
            ],
            'cashflow'    => $this->cashflow($filter),
            'inventory'   => $this->inventory($kata),
            'topProducts' => $this->topProducts($periode),
        ];
    }

    private function member(User $user): array
    {
        $terakhir = Transaction::visibleTo($user)->selesai()->latest('created_at')->value('created_at');

        return [
            'stats' => [
                $this->kartu('Status', $user->is_member ? 'Member' : 'Belum member', 'teks', 'bi-award'),
                $this->kartu('Total Transaksi', (int) $user->total_transaksi, 'angka', 'bi-receipt', null, 'transaksi'),
                $this->kartu('Belanja Terakhir', Format::tanggal($terakhir), 'teks', 'bi-clock-history'),
            ],
            'cashflow'    => null,
            'inventory'   => null,
            'topProducts' => null,
        ];
    }

    private function kartu(string $label, $value, string $format, string $icon, ?array $delta = null, ?string $satuan = null): array
    {
        return compact('label', 'value', 'format', 'icon', 'delta', 'satuan');
    }

        private function cashflow(array $filter): array
    {
        $awal = $filter['awal']->copy();
        $akhir = $filter['akhir']->copy();

        // Menentukan pengelompokan grafik berdasarkan periode.
        $jenis = match ($filter['preset']) {
            'hari_ini', 'hari_kemarin' => 'jam',
            'minggu_ini', 'minggu_kemarin' => 'hari',
            'bulan_ini', 'bulan_kemarin' => 'hari',
            default => match ($filter['jenis']) {
                'hari' => 'jam',
                'minggu', 'bulan' => 'hari',
                'tahun' => 'bulan',
            },
        };

        $labels = [];
        $hasil = [];

        // Menyiapkan label dan wadah data grafik.
        switch ($jenis) {
            case 'jam':
                for ($i = 0; $i < 24; $i++) {
                    $labels[] = sprintf('%02d:00', $i);
                    $hasil[$i] = [
                        'income' => 0.0,
                        'expense' => 0.0,
                    ];
                }
                break;

            case 'hari':
                $tanggal = $awal->copy()->startOfDay();

                while ($tanggal <= $akhir) {
                    $key = $tanggal->toDateString();

                    $labels[] = $tanggal->format('d/m');
                    $hasil[$key] = [
                        'income' => 0.0,
                        'expense' => 0.0,
                    ];

                    $tanggal->addDay();
                }
                break;

            case 'bulan':
                $tanggal = $awal->copy()->startOfMonth();

                while ($tanggal <= $akhir) {
                    $key = $tanggal->format('Y-m');

                    $labels[] = $tanggal->translatedFormat('M Y');
                    $hasil[$key] = [
                        'income' => 0.0,
                        'expense' => 0.0,
                    ];

                    $tanggal->addMonth();
                }
                break;
        }

        // Mengambil transaksi penjualan dan pembelian pada periode terpilih.
        $transaksi = Transaction::whereIn('type', [
            Transaction::JENIS_PENJUALAN,
            Transaction::JENIS_PEMBELIAN,
        ])
            ->selesai()
            ->periode($awal, $akhir)
            ->get(['type', 'total', 'created_at']);

        // Mengelompokkan nilai transaksi ke label grafik.
        foreach ($transaksi as $t) {
            $waktu = Carbon::parse($t->created_at);

            $key = match ($jenis) {
                'jam' => (int) $waktu->format('G'),
                'hari' => $waktu->toDateString(),
                'bulan' => $waktu->format('Y-m'),
            };

            if (! isset($hasil[$key])) {
                continue;
            }

            if ($t->type === Transaction::JENIS_PENJUALAN) {
                $hasil[$key]['income'] += (float) $t->total;
            } else {
                $hasil[$key]['expense'] += (float) $t->total;
            }
        }

        return [
            'labels' => $labels,
            'income' => array_column($hasil, 'income'),
            'expense' => array_column($hasil, 'expense'),
        ];
    }

    private function inventory(?string $kata): array
    {
        return StockBarang::aktif()->denganStok()->cari($kata)
            // ->limit(20)
            ->get()
            ->map(fn (StockBarang $s) => [
                'nama'    => $s->nama_barang,
                'stok'    => $s->stokLabel(),
                'harga'   => $s->harga(),
                'nilai'   => (float) $s->nilai,
                'menipis' => $s->menipis(),
            ])
            ->sortBy([
                ['menipis', 'desc'],    // barang menipis tampil paling atas agar owner lebih aware
                ['nilai', 'desc'],      // lalu disusul dengan nilai terbesar
            ])
            ->values()
            ->take(10)
            ->all();
    }

    private function topProducts(array $periode): array
    {
        return TransactionItem::terlaris(5, $periode)->get()
            ->map(fn ($r) => [
                'nama'    => $r->nama_barang,
                'satuan'  => $r->type,
                'terjual' => (float) $r->terjual,
            ])
            ->all();
    }
}
