<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use LogicException;

// Satu-satunya pembuat nomor dokumen: INV, PBL, ADJ(transaksi) dan PAY(pembayaran utang) dan RA.
// Nomor disimpan dalam transaksi tersendiri, sehingga tetap terpakai walaupun
// transaksi pemanggil gagal. Itulah yang membuat nomor transaksi gagal terlihat sebagai loncatan.
class NomorDokumen
{
    public const INV = 'INV';
    public const PBL = 'PBL';
    public const ADJ = 'ADJ';
    public const PAY = 'PAY';
    public const RAB = 'RAB';

    public static function berikutnya(string $prefix): string
    {
        // Wajib dipanggil di luar DB::transaction, jika tidak kenaikan nomor ikut batal
        if (DB::transactionLevel() > 0) {
            throw new LogicException('NomorDokumen::berikutnya() harus dipanggil di luar DB::transaction.');
        }

        $tahun = (int) now()->year;

        return DB::transaction(function () use ($prefix, $tahun) {
            DB::table('document_sequences')->insertOrIgnore([
                'doc_type'    => $prefix,
                'year'        => $tahun,
                'last_number' => 0,
            ]);

            $baris = DB::table('document_sequences')
                ->where('doc_type', $prefix)
                ->where('year', $tahun)
                ->lockForUpdate()
                ->first();

            $nomor = (int) $baris->last_number + 1;

            DB::table('document_sequences')
                ->where('doc_type', $prefix)
                ->where('year', $tahun)
                ->update(['last_number' => $nomor]);

            return sprintf('%s-%d-%05d', $prefix, $tahun, $nomor);
        });
    }
}
