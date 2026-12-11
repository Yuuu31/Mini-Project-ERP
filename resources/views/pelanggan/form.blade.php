@extends('layouts.app')

@section('title', $pelanggan->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan')
@section('header', $pelanggan->exists ? 'Ubah Pelanggan' : 'Tambah Pelanggan')

@section('content')
<x-card>
    <form method="POST"
          action="{{ $pelanggan->exists ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}"
          class="grid gap-4 md:grid-cols-2">
        @csrf
        @if ($pelanggan->exists) @method('PUT') @endif

        <x-field name="nama" label="Nama" :value="$pelanggan->nama" required />
        <x-field name="email" label="Email" type="email" :value="$pelanggan->email" help="Wajib sebelum diangkat menjadi member." />
        <x-field name="no_hp" label="No HP" :value="$pelanggan->no_hp" help="Dipakai untuk mencari pelanggan di kasir." />
        <x-field name="alamat" label="Alamat" type="textarea" :value="$pelanggan->alamat" />

        @unless ($pelanggan->exists)
            <x-field name="password" label="Password (opsional)" type="password"
                     help="Bisa diisi sekarang atau saat diangkat menjadi member." />
        @endunless

        <div class="md:col-span-2 flex gap-3">
            <x-button class="w-auto px-6">Simpan</x-button>
            <a href="{{ route('pelanggan.index') }}" class="rounded-md border px-6 py-2 text-sm text-gray-600 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</x-card>
@endsection
