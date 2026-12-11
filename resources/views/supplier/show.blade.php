@extends('layouts.app')

@section('title', $supplier->nama)
@section('header', $supplier->nama)

@section('header-actions')
    <a href="{{ route('supplier.edit', $supplier) }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ubah</a>
@endsection

@section('content')
<div class="space-y-6">
    <x-back-button
        href="{{ route('supplier.index') }}"
        label="Kembali ke Supplier"
    />


    <x-card class="text-sm">
        <p><span class="text-gray-500">Kode:</span> {{ $supplier->kode ?? '—' }}</p>
        <p><span class="text-gray-500">No HP:</span> {{ $supplier->no_hp ?? '—' }}</p>
        <p><span class="text-gray-500">Alamat:</span> {{ $supplier->alamat ?? '—' }}</p>
        <p><span class="text-gray-500">Status:</span> <x-status-badge :status="$supplier->is_active ? 'AKTIF' : 'NONAKTIF'" /></p>
    </x-card>

    <div class="grid gap-4 md:grid-cols-2">
        <x-stat-card label="Total pembelian" :value="$ringkasan['total_pembelian']" format="rupiah" icon="bi-bag-check" />
        <x-stat-card label="Sisa utang" :value="$ringkasan['sisa_utang']" format="rupiah" icon="bi-wallet2" />
    </div>

    <x-card class="overflow-x-auto p-0">
        <div class="px-4 py-3 font-semibold text-gray-900">Pembelian dari supplier ini</div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-2">Nomor</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2">No faktur</th>
                    <th class="px-4 py-2 text-right">Total</th>
                    <th class="px-4 py-2">Pembayaran</th>
                    <th class="px-4 py-2"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($pembelian as $t)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $t->invoice_no }}</td>
                        <td class="px-4 py-2">{{ \App\Support\Format::tanggal($t->created_at) }}</td>
                        <td class="px-4 py-2">{{ $t->no_faktur ?? '—' }}</td>
                        <td class="px-4 py-2 text-right">{{ \App\Support\Format::rupiah($t->total) }}</td>
                        <td class="px-4 py-2"><x-status-badge :status="$t->statusBayar()" /></td>
                        <td class="px-4 py-2 text-right">
                            <a href="{{ route('pembelian.show', $t) }}" class="text-brand-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada pembelian.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
    <div>{{ $pembelian->links() }}</div>
</div>
@endsection
