@extends('layouts.app')

@section('title', 'Supplier')
@section('header', 'Supplier')
@section('header-actions')
    <a href="{{ route('supplier.create') }}" class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700">+ Tambah Supplier</a>
@endsection

@section('content')
<x-card class="overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">No HP</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($daftar as $s)
                <tr>
                    <td class="px-4 py-3">{{ $s->kode ?? '—' }}</td>
                    <td class="px-4 py-3 font-medium">{{ $s->nama }}</td>
                    <td class="px-4 py-3">{{ $s->no_hp ?? '—' }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$s->is_active ? 'AKTIF' : 'NONAKTIF'" /></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('supplier.show', $s) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">Detail</a>
                        <a href="{{ route('supplier.edit', $s) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">Ubah</a>
                        <x-post-button :action="route('supplier.toggle', $s)" :label="$s->is_active ? 'Nonaktifkan' : 'Aktifkan'" />
                        <x-post-button :action="route('supplier.destroy', $s)" method="DELETE" label="Hapus" variant="danger" confirm="Hapus supplier ini?" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada supplier.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
