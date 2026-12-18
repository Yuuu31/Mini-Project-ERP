<?php

namespace App\Exports\Support;

use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

// Satu-satunya tempat gaya laporan Excel: warna, font, garis, dan format angka.
// Ubah warna atau tampilan cukup di sini, semua sheet ikut berubah.
final class GayaLaporan
{
    public const WARNA_UTAMA = 'C62828';
    public const WARNA_MUDA  = 'FDE3E3';
    public const WARNA_ZEBRA = 'FAFAFA';
    public const WARNA_GARIS = 'E5E7EB';
    public const WARNA_TEKS  = '111827';
    public const WARNA_ABU   = '6B7280';

    public const FORMAT_RUPIAH = '"Rp" #,##0;[Red]-"Rp" #,##0';
    public const FORMAT_ANGKA  = '#,##0';

    public static function terapkan(Worksheet $sheet, array $o): void
    {
        $kolomAkhir = self::huruf($o['jumlahKolom']);
        $barisAwal  = $o['header'] + 1;
        $barisAkhir = $o['header'] + $o['jumlahData'];
        $barisTotal = $o['punyaTotal'] ? $barisAkhir + 1 : null;
        $barisTabel = $barisTotal ?? $barisAkhir;

        $sheet->setShowGridlines(false);
        $sheet->freezePane('A'.$barisAwal);

        // Judul: nama toko, judul laporan, lalu tahun dan tanggal cetak
        self::judulBlok($sheet, 1, "A1:{$kolomAkhir}1", $o['toko'], 16, true, self::WARNA_UTAMA);
        self::judulBlok($sheet, 2, "A2:{$kolomAkhir}2", $o['judul'], 13, true, self::WARNA_TEKS);
        self::judulBlok($sheet, 3, "A3:{$kolomAkhir}3", "Tahun {$o['tahun']}  ·  Dicetak ".now()->translatedFormat('d F Y'), 10, false, self::WARNA_ABU);

        $sheet->getStyle("A3:{$kolomAkhir}3")->getBorders()->getBottom()
            ->setBorderStyle(Border::BORDER_MEDIUM)
            ->getColor()->setRGB(self::WARNA_UTAMA);

        // Header tabel: merah dengan tulisan putih
        $header = $sheet->getStyle("A{$o['header']}:{$kolomAkhir}{$o['header']}");
        $header->getFont()->setBold(true)->setSize(11)->getColor()->setRGB('FFFFFF');
        $header->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::WARNA_UTAMA);
        $header->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_CENTER)
            ->setVertical(Alignment::VERTICAL_CENTER)
            ->setWrapText(true);
        $sheet->getRowDimension($o['header'])->setRowHeight(30);

        if ($o['jumlahData'] > 0) {
            $isi = $sheet->getStyle("A{$barisAwal}:{$kolomAkhir}{$barisAkhir}");
            $isi->getFont()->setSize(10);
            $isi->getBorders()->getAllBorders()
                ->setBorderStyle(Border::BORDER_THIN)
                ->getColor()->setRGB(self::WARNA_GARIS);

            // Zebra: baris bergantian diberi warna tipis
            for ($r = $barisAwal + 1; $r <= $barisAkhir; $r += 2) {
                $sheet->getStyle("A{$r}:{$kolomAkhir}{$r}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB(self::WARNA_ZEBRA);
            }

            // Angka rata kanan
            foreach (array_merge($o['kolomUang'], $o['kolomAngka']) as $k) {
                $sheet->getStyle("{$k}{$barisAwal}:{$k}{$barisTabel}")
                    ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            }
        }

        // Baris total: tebal, latar muda, garis atas tebal
        if ($barisTotal) {
            $total = $sheet->getStyle("A{$barisTotal}:{$kolomAkhir}{$barisTotal}");
            $total->getFont()->setBold(true);
            $total->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::WARNA_MUDA);
            $total->getBorders()->getTop()
                ->setBorderStyle(Border::BORDER_MEDIUM)
                ->getColor()->setRGB(self::WARNA_UTAMA);
        }

        $sheet->getColumnDimension('A')->setWidth(20);
        for ($i = 2; $i <= $o['jumlahKolom']; $i++) {
            $sheet->getColumnDimension(self::huruf($i))->setWidth(22);
        }
    }

    private static function judulBlok(Worksheet $sheet, int $baris, string $rentang, string $teks, int $ukuran, bool $tebal, string $warna): void
    {
        $sheet->mergeCells($rentang);
        $sheet->setCellValue('A'.$baris, $teks);
        $sheet->getRowDimension($baris)->setRowHeight($baris === 1 ? 28 : 20);

        $style = $sheet->getStyle($rentang);
        $style->getFont()->setBold($tebal)->setSize($ukuran)->getColor()->setRGB($warna);
        $style->getAlignment()
            ->setHorizontal(Alignment::HORIZONTAL_LEFT)
            ->setVertical(Alignment::VERTICAL_CENTER);
    }

    public static function huruf(int $nomor): string
    {
        return chr(64 + $nomor);
    }
}
