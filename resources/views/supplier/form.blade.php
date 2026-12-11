@extends('layouts.app')

@section('title', $supplier->exists ? 'Ubah Supplier' : 'Tambah Supplier')
@section('header', $supplier->exists ? 'Ubah Supplier' : 'Tambah Supplier')

@section('content')
<x-card>
    <form method="POST"
          action="{{ $supplier->exists ? route('supplier.update', $supplier) : route('supplier.store') }}"
          class="grid gap-4 md:grid-cols-2">
        @csrf
        @if ($supplier->exists) @method('PUT') @endif

        <x-field name="nama" label="Nama supplier" :value="$supplier->nama" required />
        <x-field name="kode" label="Kode (opsional)" :value="$supplier->kode" />
        <x-field name="no_hp" label="No HP" :value="$supplier->no_hp" />
        <x-field name="alamat" label="Alamat" type="textarea" :value="$supplier->alamat" />

        <label class="flex items-center gap-2 text-sm text-gray-700 md:col-span-2">
            <input type="checkbox" name="is_active" value="1" @checked($supplier->exists ? $supplier->is_active : true)
                   class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
            Supplier aktif (bisa dipilih di pembelian)
        </label>

        <div class="flex gap-3 md:col-span-2">
            <x-button class="w-auto px-6">Simpan</x-button>
            <a href="{{ route('supplier.index') }}" class="rounded-md border px-6 py-2 text-sm text-gray-600 hover:bg-gray-50">Batal</a>
        </div>
    </form>
</x-card>
@endsection
