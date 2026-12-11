
@extends('layouts.app')

@section('title', 'Detail Penjualan')
@section('header', 'Detail Penjualan')

@section('content')

<div class="space-y-6">
    <x-back-button
        href="{{ route('penjualan.index') }}"
        label="Kembali ke Penjualan"
    />
    
    <x-transaksi-detail :trx="$trx" />

    @if ($trx->bisaDibatalkan())
        <x-batal-form
            :action="route('penjualan.batal', $trx)"
            label="Batalkan transaksi"
            catatan="Stok dikembalikan. Transaksi tidak lagi dihitung untuk syarat member." />

        <x-batal-form
            :action="route('penjualan.retur', $trx)"
            label="Retur seluruh barang"
            catatan="Retur mengembalikan seluruh barang ke stok (retur sebagian belum tersedia)." />
    @endif
</div>
@endsection
