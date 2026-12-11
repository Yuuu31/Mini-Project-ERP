@extends('layouts.app')

@section('title', $budget->exists ? 'Ubah RAB' : 'Buat RAB')
@section('header', $budget->exists ? 'Ubah RAB' : 'Buat RAB')

@section('content')
<div class="mb-6">
    <x-back-button
        href="{{ route('rab.index') }}"
        label="Kembali ke RAB"
    />
</div>
<x-card>
    <p class="mb-6 text-sm text-gray-500">
        RAB adalah rencana belanja barang untuk satu periode. Realisasi dihitung otomatis dari pembelian selama periode ini.
        Setelah difinalkan, RAB tidak bisa diubah.
    </p>

    <form method="POST"
          action="{{ $budget->exists ? route('rab.update', $budget) : route('rab.store') }}"
          class="space-y-6">
        @csrf
        @if ($budget->exists) @method('PUT') @endif

        <div class="grid gap-4 md:grid-cols-3">
            <x-field name="judul" label="Judul RAB" :value="$budget->title" required placeholder="Contoh: Restock Desember" />
            <x-field name="periode_awal" label="Mulai" type="date" :value="$budget->period_start?->toDateString()" required />
            <x-field name="periode_akhir" label="Sampai" type="date" :value="$budget->period_end?->toDateString()" required />
        </div>

        <x-item-rows :baris="$baris" :kolom="[
            ['name' => 'barang_id', 'label' => 'Barang',              'type' => 'select', 'options' => $barang, 'span' => 'md:col-span-4'],
            ['name' => 'qty',       'label' => 'Jumlah',              'type' => 'number', 'step' => '1',        'span' => 'md:col-span-2'],
            ['name' => 'satuan',    'label' => 'Satuan',              'type' => 'select', 'options' => ['satuan' => 'Satuan besar', 'pcs' => 'Pcs'], 'span' => 'md:col-span-2'],
            ['name' => 'harga',     'label' => 'Perkiraan harga/pcs', 'type' => 'number', 'step' => '0.01',     'span' => 'md:col-span-3'],
        ]">
            Barang yang direncanakan
        </x-item-rows>

        <x-button class="w-auto px-6">Simpan RAB</x-button>
    </form>
</x-card>
@endsection
