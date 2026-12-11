@extends('layouts.app')

@section('title', 'Stok Barang')
@section('header', 'Stok Barang')
@section('header-actions')
    <a href="{{ route('stok.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700">+ Tambah Barang</a>
@endsection

@section('content')
<x-card class="overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Kemasan</th>
                <th class="px-4 py-3">Stok</th>
                <th class="px-4 py-3 text-right">Harga / pcs</th>
                <th class="px-4 py-3 text-right">Nilai</th>
                <th class="px-4 py-3">Menipis</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($daftar as $b)
                <tr>
                    <td class="px-4 py-3">{{ $b->kode_barang ?? '—' }}</td>
                    <td class="px-4 py-3 font-medium">{{ $b->nama_barang }}</td>
                    <td class="px-4 py-3">{{ $b->type }} ({{ (int) $b->base_qty }} pcs)</td>
                    <td class="px-4 py-3">{{ $b->stokLabel() }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($b->price) }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($b->nilai) }}</td>
                    <td class="px-4 py-3">
                        @if ($b->menipis())
                            <x-status-badge status="MENIPIS" />
                        @else
                            —
                        @endif
                    </td>
                    <td class="px-4 py-3"><x-status-badge :status="$b->is_active ? 'AKTIF' : 'NONAKTIF'" /></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('stok.edit', $b) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">Ubah</a>
                        <x-post-button :action="route('stok.toggle', $b)" :label="$b->is_active ? 'Nonaktifkan' : 'Aktifkan'" />
                        <x-post-button :action="route('stok.destroy', $b)" method="DELETE" label="Hapus" variant="danger" confirm="Hapus barang ini?" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="9" class="px-4 py-8 text-center text-gray-500">Belum ada barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
@endsection
