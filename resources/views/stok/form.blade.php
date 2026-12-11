@extends('layouts.app')

@section('title', $barang->exists ? 'Ubah Barang' : 'Tambah Barang')
@section('header', $barang->exists ? 'Ubah Barang' : 'Tambah Barang')

@section('content')
@php($d = $barang->detail)
<x-card>
    <form method="POST"
          action="{{ $barang->exists ? route('stok.update', $barang) : route('stok.store') }}"
          class="grid gap-4 md:grid-cols-2">
        @csrf
        @if ($barang->exists) @method('PUT') @endif

        <x-field name="kode_barang" label="Kode barang" :value="$barang->kode_barang" />
        <x-field name="nama_barang" label="Nama barang" :value="$barang->nama_barang" required />
        <x-field name="type" label="Kemasan besar" type="select" :value="$barang->type"
                 :options="['dus' => 'Dus', 'pak' => 'Pak', 'slop' => 'Slop']" required />
        <x-field name="base_qty" label="Isi per kemasan (pcs)" type="number" step="1"
                 :value="$d?->base_qty ?? 1" help="Contoh: 1 slop = 10 pcs." required />
        <x-field name="price" label="Harga jual per pcs" type="number" step="0.01"
                 :value="$d?->price ?? 0" required />
        <x-field name="stok_minimum" label="Stok minimum (pcs)" type="number" step="1"
                 :value="$barang->stok_minimum ?? 0" help="Di bawah angka ini barang dianggap menipis." required />

        @unless ($barang->exists)
            <x-field name="stok_awal" label="Stok awal (pcs)" type="number" step="1" :value="0"
                     help="Dicatat sebagai penyesuaian stok (ADJ)." />
        @endunless

        <label class="flex items-center gap-2 text-sm text-gray-700 md:col-span-2">
            <input type="checkbox" name="is_active" value="1" @checked($barang->exists ? $barang->is_active : true)
                   class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
            Barang aktif (bisa dipilih di transaksi)
        </label>

        <div class="md:col-span-2 flex gap-3">
            <x-button class="w-auto px-6">Simpan</x-button>
            <a href="{{ route('stok.index') }}" class="rounded-md border px-6 py-2 text-sm text-gray-600 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</x-card>

@if ($barang->exists)
<x-card class="mt-6">
    <h2 class="font-semibold text-gray-900">Sesuaikan stok</h2>
    <p class="mb-4 text-sm text-gray-500">Stok sekarang: {{ $barang->stokLabel() }}. Isi dalam pcs. Angka negatif untuk mengurangi.</p>
    <form method="POST" action="{{ route('stok.sesuaikan', $barang) }}" class="grid gap-4 md:grid-cols-3">
        @csrf
        <x-field name="delta" label="Perubahan (pcs)" type="number" step="1" required />
        <x-field name="catatan" label="Catatan" required />
        <div class="flex items-end"><x-button class="w-auto px-6">Simpan penyesuaian</x-button></div>
    </form>
</x-card>
@endif
@endsection
