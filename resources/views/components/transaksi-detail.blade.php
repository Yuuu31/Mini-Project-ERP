@props(['trx'])

@php($fmt = \App\Support\Format::class)

<x-card class="space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
            <p class="text-lg font-semibold text-gray-900">{{ $trx->invoice_no }}</p>
            <p class="text-sm text-gray-500">{{ $fmt::tanggal($trx->created_at) }} · {{ $trx->pihakLain() }}</p>
        </div>
        <x-status-badge :status="$trx->status" />
    </div>

    @if ($trx->remarks)
        <div class="rounded-lg bg-gray-50 px-4 py-3 text-sm text-gray-700">
            <span class="font-medium text-gray-900">Catatan:</span> {{  $trx->remarks }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-3 py-2">Barang</th>
                    <th class="px-3 py-2 text-right">Qty (pcs)</th>
                    <th class="px-3 py-2 text-right">Harga / pcs</th>
                    <th class="px-3 py-2 text-right">Subtotal</th>
                    <th class="px-3 py-2 text-right">Perubahan stok</th>
                    <th class="px-3 py-2 text-right">Stok sesudah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach ($trx->items as $i)
                    <tr>
                        <td class="px-3 py-2">{{ $i->barang->nama_barang }}</td>
                        <td class="px-3 py-2 text-right">{{ $fmt::angka($i->qty_pcs) }}</td>
                        <td class="px-3 py-2 text-right">{{ $fmt::rupiah($i->price) }}</td>
                        <td class="px-3 py-2 text-right">{{ $fmt::rupiah($i->subtotal) }}</td>
                        <td class="px-3 py-2 text-right">{{ $i->stock_change > 0 ? '+' : '' }}{{ $fmt::angka($i->stock_change) }}</td>
                        <td class="px-3 py-2 text-right">{{ $fmt::angka($i->stock_after) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="space-y-1 text-right text-sm">
        <p>Subtotal: {{ $fmt::rupiah($trx->subtotal) }}</p>
        @if ($trx->discount_amount > 0)
            <p>Diskon member ({{ $trx->discount_percent }}%): -{{ $fmt::rupiah($trx->discount_amount) }}</p>
        @endif
        <p class="text-lg font-semibold">Total: {{ $fmt::rupiah($trx->total) }}</p>
        @if ($trx->dp > 0)
            <p>DP dibayar ({{ $trx->metode_dp }}): {{ $fmt::rupiah($trx->dp) }}</p>
            <p>Tagihan utang: {{ $fmt::rupiah($trx->total - $trx->dp) }}</p>
        @endif
    </div>

    @if ($trx->cancel_reason)
        <p class="text-sm text-red-700">Alasan: {{ $trx->cancel_reason }}</p>
    @endif
</x-card>
