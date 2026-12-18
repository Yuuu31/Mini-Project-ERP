<?php

namespace App\Exports\Sheets;

use App\Exports\Support\GayaLaporan;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;

// Kerangka semua sheet laporan: judul, header, data, dan baris total.
// Sheet anak hanya menyebut isi kolom. Gayanya ditulis sekali di GayaLaporan.
abstract class BaseSheet implements FromArray, WithHeadings, WithTitle, WithCustomStartCell, WithColumnFormatting, WithEvents
{
    // Judul memakai baris 1-3, baris 4 kosong, header di baris 5
    public const BARIS_HEADER = 5;

    public function __construct(protected array $bulanan, protected int $tahun) {}

    abstract public function title(): string;
    abstract public function headings(): array;
    abstract protected function judul(): string;
    abstract protected function barisData(array $b): array;
    abstract protected function kolomUang(): array;
    abstract protected function kolomAngka(): array;
    abstract protected function kolomTotal(): array;

    public function startCell(): string
    {
        return 'A'.self::BARIS_HEADER;
    }

    public function array(): array
    {
        $baris = array_map(fn (array $b) => $this->barisData($b), $this->bulanan);

        if ($this->kolomTotal() !== []) {
            $baris[] = $this->barisTotal();
        }

        return $baris;
    }

    public function columnFormats(): array
    {
        $format = [];

        foreach ($this->kolomUang() as $kolom) {
            $format[$kolom] = GayaLaporan::FORMAT_RUPIAH;
        }

        foreach ($this->kolomAngka() as $kolom) {
            $format[$kolom] = GayaLaporan::FORMAT_ANGKA;
        }

        return $format;
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                GayaLaporan::terapkan($event->sheet->getDelegate(), [
                    'toko'        => config('toko.nama'),
                    'judul'       => $this->judul(),
                    'tahun'       => $this->tahun,
                    'header'      => self::BARIS_HEADER,
                    'jumlahKolom' => count($this->headings()),
                    'jumlahData'  => count($this->bulanan),
                    'punyaTotal'  => $this->kolomTotal() !== [],
                    'kolomUang'   => $this->kolomUang(),
                    'kolomAngka'  => $this->kolomAngka(),
                ]);
            },
        ];
    }

    // Baris TOTAL berisi rumus SUM, sehingga Excel menghitung sendiri
    private function barisTotal(): array
    {
        $baris = array_fill(0, count($this->headings()), null);
        $baris[0] = 'TOTAL '.$this->tahun;

        $awal  = self::BARIS_HEADER + 1;
        $akhir = self::BARIS_HEADER + count($this->bulanan);

        foreach ($this->kolomTotal() as $kolom) {
            $baris[ord($kolom) - ord('A')] = "=SUM({$kolom}{$awal}:{$kolom}{$akhir})";
        }

        return $baris;
    }
}
