@extends('layouts.app')

@section('title', 'Detail Pembelian')
@section('header', 'Detail Pembelian')

@section('content')

<div class="space-y-6">
    <x-back-button
        href="{{ route('pembelian.index') }}"
        label="Kembali ke Pembelian"
    />
    {{-- <br> --}}
     <x-back-button
        href="{{ route('supplier.show', $trx->supplier) }}"
        label="Kembali ke Detail Supplier"
    />

    <x-transaksi-detail :trx="$trx" />

    @if ($trx->utang)
        <x-card class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="font-semibold text-gray-900">Utang ke supplier</h2>
                <p class="text-sm text-gray-500">
                    Sisa {{ \App\Support\Format::rupiah($trx->utang->sisa()) }}
                    · jatuh tempo {{ $trx->utang->jatuh_tempo?->format('d/m/Y') ?? '—' }}
                </p>
            </div>
            <div class="flex items-center gap-3">
                <x-status-badge :status="$trx->utang->statusTampil()" />
                <a href="{{ route('utang.show', $trx->utang) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50">Kelola utang</a>
            </div>
        </x-card>
    @endif

    @if ($trx->bisaDibatalkan())
        <x-batal-form
            :action="route('pembelian.batal', $trx)"
            label="Batalkan pembelian"
            catatan="Stok yang bertambah dari pembelian ini akan dikurangi kembali. Tidak bisa dibatalkan jika utangnya sudah dibayar." />
    @endif
</div>
@endsection
