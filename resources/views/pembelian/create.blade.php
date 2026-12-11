@extends('layouts.app')

@section('title', 'Catat Pembelian')
@section('header', 'Catat Pembelian')

@section('content')
<div class="mb-6">
    <x-back-button
        href="{{ route('pembelian.index') }}"
        label="Kembali ke Pembelian"
    />
</div>
<x-card>
    @if (empty($supplier))
        <div class="mb-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Belum ada supplier aktif. <a href="{{ route('supplier.create') }}" class="underline">Tambah supplier dulu</a>.
        </div>
    @endif

    <form method="POST" action="{{ route('pembelian.store') }}" class="space-y-6">
        @csrf

        <div class="grid gap-4 md:grid-cols-3">
            <x-field name="supplier_id" label="Supplier" type="select" :options="$supplier" required />
            <x-field name="no_faktur" label="No faktur supplier" help="Nomor faktur dari supplier." />
            <x-field name="remarks" label="Catatan" />
        </div>

        <x-item-rows :kolom="[
            ['name' => 'barang_id', 'label' => 'Barang',             'type' => 'select', 'options' => $barang, 'span' => 'md:col-span-4'],
            ['name' => 'qty',       'label' => 'Jumlah',             'type' => 'number', 'step' => '1',        'span' => 'md:col-span-2'],
            ['name' => 'satuan',    'label' => 'Satuan',             'type' => 'select', 'options' => ['satuan' => 'Satuan besar', 'pcs' => 'Pcs'], 'span' => 'md:col-span-2'],
            ['name' => 'harga',     'label' => 'Harga beli per pcs', 'type' => 'number', 'step' => '0.01',     'span' => 'md:col-span-3'],
        ]">
            Barang dibeli
        </x-item-rows>

        <div class="space-y-4 rounded-xl bg-gray-50 p-5">
            <h2 class="font-semibold text-gray-900">Pembayaran</h2>
            <div class="grid gap-4 md:grid-cols-4">
                <x-field name="mode" label="Cara bayar" type="select"
                         :options="['LUNAS' => 'Lunas (bayar sekarang)', 'UTANG' => 'Utang / cicil']" required />
                <x-field name="dp" label="Dibayar sekarang (DP)" type="number" step="0.01"
                         help="Untuk cicil. Kosongkan jika utang penuh." />
                <x-field name="metode_dp" label="Metode DP" type="select"
                         :options="['TUNAI' => 'Tunai', 'TRANSFER' => 'Transfer']" />
                <x-field name="jatuh_tempo" label="Jatuh tempo" type="date" help="Untuk utang." />
            </div>
            <p class="text-xs text-gray-500">
                Lunas: langsung terbayar dan tidak masuk menu Utang. <br>
                Utang: sisa tagihan dicicil lewat menu Utang.
            </p>
        </div>

        <x-button class="w-auto px-6">Simpan pembelian</x-button>
    </form>
</x-card>
@endsection
