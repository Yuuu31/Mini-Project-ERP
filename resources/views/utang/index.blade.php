@extends('layouts.app')

@section('title', 'Utang')
@section('header', 'Utang Supplier')

@section('content')
<x-card class="overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3">Pembelian</th>
                <th class="px-4 py-3">Supplier</th>
                <th class="px-4 py-3">No faktur</th>
                <th class="px-4 py-3 text-right">Tagihan</th>
                <th class="px-4 py-3 text-right">Dibayar</th>
                <th class="px-4 py-3 text-right">Sisa</th>
                <th class="px-4 py-3">Jatuh tempo</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($daftar as $u)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $u->transaksi->invoice_no }}</td>
                    <td class="px-4 py-3">{{ $u->supplier->nama }}</td>
                    <td class="px-4 py-3">{{ $u->transaksi->no_faktur ?? '—' }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($u->total_tagihan) }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($u->total_dibayar) }}</td>
                    <td class="px-4 py-3 text-right font-semibold">{{ \App\Support\Format::rupiah($u->sisa()) }}</td>
                    <td class="px-4 py-3">{{ $u->jatuh_tempo?->format('d/m/Y') ?? '—' }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$u->statusTampil()" /></td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('utang.show', $u) }}" class="text-brand-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">Belum ada utang.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
