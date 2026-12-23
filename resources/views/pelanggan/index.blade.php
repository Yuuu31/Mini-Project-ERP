@extends('layouts.app')

@section('title', 'Pelanggan & Member')
@section('header', 'Pelanggan & Member')
@section('header-actions')
    <div class="flex w-full items-center justify-end gap-2">

        <a href="{{ route('pelanggan.create') }}"
            class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700 whitespace-nowrap">
            + Tambah Pelanggan
        </a>
        <a href="{{ route('pengaturan.index') }}"
            class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 whitespace-nowrap">
            Aturan member
        </a>
    </div>
@endsection

@section('content')
<x-card class="overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">No HP</th>
                <th class="px-4 py-3">Member</th>
                <th class="px-4 py-3 text-right">Transaksi</th>
                <th class="px-4 py-3">Akun</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($daftar as $p)
                <tr>
                    <td class="px-4 py-3 font-medium">{{ $p->nama }}</td>
                    <td class="px-4 py-3">{{ $p->email ?? '—' }}</td>
                    <td class="px-4 py-3">{{ $p->no_hp ?? '—' }}</td>
                    <td class="px-4 py-3">
                        <x-status-badge :status="$p->is_member ? 'MEMBER' : 'BELUM'" />
                    </td>
                    <td class="px-4 py-3 text-right">{{ $p->total_transaksi }}</td>
                    <td class="px-4 py-3"><x-status-badge :status="$p->is_active ? 'AKTIF' : 'NONAKTIF'" /></td>
                    <td class="px-4 py-3 text-right whitespace-nowrap space-x-1">
                        <a href="{{ route('pelanggan.edit', $p) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">Ubah</a>
                        @unless ($p->is_member)
                            <a href="{{ route('pelanggan.angkat', $p) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">Angkat member</a>
                        @endunless
                        <x-post-button :action="route('pelanggan.toggle', $p)" :label="$p->is_active ? 'Nonaktifkan' : 'Aktifkan'" />
                        <x-post-button :action="route('pelanggan.destroy', $p)" method="DELETE" label="Hapus" variant="danger" confirm="Hapus pelanggan ini?" />
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
