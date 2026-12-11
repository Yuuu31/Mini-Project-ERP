@extends('layouts.app')

@section('title', 'Pembelian')
@section('header', 'Pembelian')
@section('header-actions')
    <a href="{{ route('pembelian.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700">+ Catat Pembelian</a>
@endsection

@section('content')
<x-card class="overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3">Nomor</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3">Supplier</th>
                <th class="px-4 py-3">No faktur</th>
                <th class="px-4 py-3 text-right">Total</th>
                <th class="px-4 py-3">Pembayaran</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($daftar as $t)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $t->invoice_no }}</td>
                    <td class="px-4 py-3">{{ \App\Support\Format::tanggal($t->created_at) }}</td>
                    <td class="px-4 py-3">{{ $t->supplier?->nama ?? '-' }}</td>
                    <td class="px-4 py-3">{{ $t->no_faktur ?? '-' }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($t->total) }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$t->statusBayar()" /></td>
                    <td class="px-4 py-3"><x-status-badge :status="$t->status" /></td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('pembelian.show', $t) }}" class="text-brand-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada pembelian.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
