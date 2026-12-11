@extends('layouts.app')

@section('title', 'Catat Penjualan')
@section('header', 'Catat Penjualan')


@section('content')
<div class="mb-6">
    <x-back-button
        href="{{ route('penjualan.index') }}"
        label="Kembali ke Penjualan"
    />
</div>
<x-card>
    <form method="POST" action="{{ route('penjualan.store') }}" class="space-y-6">
        @csrf

        <div class="grid gap-4 md:grid-cols-2">
            <x-field name="customer_id" label="Pelanggan" type="select" :options="$pelanggan"
                     help="Pelanggan Umum tidak mendapat diskon dan tidak dihitung untuk syarat member." />
            <x-field name="remarks" label="Catatan" type="textarea" />
        </div>

        <x-item-rows :kolom="[
            ['name' => 'barang_id', 'label' => 'Barang',  'type' => 'select', 'options' => $barang, 'span' => 'md:col-span-5'],
            ['name' => 'qty',       'label' => 'Jumlah',  'type' => 'number', 'step' => '1',        'span' => 'md:col-span-2'],
            ['name' => 'satuan',    'label' => 'Satuan',  'type' => 'select', 'options' => ['satuan' => 'Satuan besar', 'pcs' => 'Pcs'], 'span' => 'md:col-span-3'],
        ]">
            Barang
        </x-item-rows>

        <x-button class="w-auto px-6">Simpan penjualan</x-button>
    </form>
</x-card>
@endsection
