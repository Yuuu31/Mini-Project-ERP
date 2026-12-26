<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\StockBarang;

class StokMenipisMail extends Mailable
{
    use SerializesModels;

    public function __construct(private StockBarang $barang) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Stok Menipis] '.$this->barang->nama_barang.'Perlu segera di restock',
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.stok-menipis',
            with: [
                'nama'      => $this->barang->nama_barang,
                'stok'      => $this->barang->stokLabel(),
                'minimum'   => \App\Support\StockQty::label($this->barang->stok_minimum, $this->barang->baseQty(), $this->barang->type),
                'toko'      => config('toko.nama'),
            ],
        );
    }
}
