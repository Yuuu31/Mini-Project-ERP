<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use App\Support\StockQty;

class StokMenipisMail extends Mailable
{
    use SerializesModels;

    public function __construct(public Collection $barang) {}

    public function envelope(): Envelope
    {
        $jumlah = $this->barang->count();

        return new Envelope(
            subject: "[Stok Menipis] {$jumlah} barang perlu segera di-restock"
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.stok-menipis',
            with: [
                'daftar'    => $this->barang->map(fn ($b) => [
                    'nama'      => $b->nama_barang,
                    'stok'      => $b->stokLabel(),
                    'minimum'   => StockQty::label((float) $b->stok_minimum, $b->baseQty(), $b->type),
                ])->all(),
                'toko'      => config('toko.nama'),
            ],
        );
    }
}
