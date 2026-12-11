<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TransactionResource extends JsonResource
{
    // Satu-satunya bentuk data transaksi untuk API.
    // Tanpa HPP dan mutasi stok, sehingga aman untuk pelanggan.
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'invoice_no'     => $this->invoice_no,
            'type'           => $this->type,
            'status'         => $this->status,
            'tanggal'        => $this->created_at?->format('Y-m-d H:i'),
            'pelanggan'      => $this->namaPelanggan(),
            'catatan'        => $this->remarks,
            'subtotal'       => (float) $this->subtotal,
            'diskon_persen'  => (float) $this->discount_percent,
            'diskon_nominal' => (float) $this->discount_amount,
            'total'          => (float) $this->total,
            'alasan_batal'   => $this->cancel_reason,
            'items'          => $this->items->map(fn ($i) => [
                'barang'        => $i->barang?->nama_barang,
                'qty_pcs'       => (float) $i->qty_pcs,
                'harga_per_pcs' => (float) $i->price,
                'subtotal'      => (float) $i->subtotal,
            ])->values(),
        ];
    }
}
