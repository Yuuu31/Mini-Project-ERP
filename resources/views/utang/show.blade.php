@extends('layouts.app')

@section('title', 'Detail Utang')
@section('header', 'Detail Utang')

@section('content')
@php($fmt = \App\Support\Format::class)

<div class="space-y-6">
    <x-back-button
        href="{{ route('utang.index') }}"
        label="Kembali ke Utang"
    />
    <x-back-button
        href="{{ route('pembelian.show', $utang->transaksi) }}"
        label="Kembali ke Detail Pembelian"
    />

    <x-card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div>
                <p class="text-lg font-semibold text-gray-900">{{ $utang->transaksi->invoice_no }}</p>
                <p class="text-sm text-gray-500">
                    Supplier: {{ $utang->supplier->nama }} · No faktur: {{ $utang->transaksi->no_faktur ?? '—' }}
                </p>
            </div>
            <x-status-badge :status="$utang->statusTampil()" />
        </div>

        <div class="grid gap-4 text-sm md:grid-cols-4">
            <div><p class="text-gray-500">Tagihan</p><p class="font-semibold">{{ $fmt::rupiah($utang->total_tagihan) }}</p></div>
            <div><p class="text-gray-500">Dibayar</p><p class="font-semibold">{{ $fmt::rupiah($utang->total_dibayar) }}</p></div>
            <div><p class="text-gray-500">Sisa</p><p class="font-semibold">{{ $fmt::rupiah($utang->sisa()) }}</p></div>
            <div><p class="text-gray-500">Jatuh tempo</p><p class="font-semibold">{{ $utang->jatuh_tempo?->format('d/m/Y') ?? '—' }}</p></div>
        </div>
    </x-card>

    @unless ($utang->sudahTutup())
        <x-card>
            <h2 class="mb-4 font-semibold text-gray-900">Bayar / cicil</h2>
            <form method="POST" action="{{ route('utang.bayar', $utang) }}" class="grid gap-4 md:grid-cols-4">
                @csrf
                <x-field name="jumlah" label="Jumlah bayar" type="number" step="0.01"
                         :value="$utang->sisa()" required help="Maksimal sisa utang." />
                <x-field name="metode" label="Metode" type="select"
                         :options="['TUNAI' => 'Tunai', 'TRANSFER' => 'Transfer']" required />
                <div class="md:col-span-2">
                    <x-field name="catatan" label="Catatan" />
                </div>
                <div class="md:col-span-4">
                    <x-button class="w-auto px-6">Simpan pembayaran</x-button>
                </div>
            </form>
        </x-card>
    @endunless

    <x-card class="overflow-x-auto p-0">
        <div class="px-4 py-3 font-semibold text-gray-900">Riwayat pembayaran</div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-2">No bukti</th>
                    <th class="px-4 py-2">Tanggal</th>
                    <th class="px-4 py-2 text-right">Jumlah</th>
                    <th class="px-4 py-2">Metode</th>
                    <th class="px-4 py-2">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($utang->pembayaran as $p)
                    <tr>
                        <td class="px-4 py-2 font-medium">{{ $p->no_bukti }}</td>
                        <td class="px-4 py-2">{{ $fmt::tanggal($p->tanggal) }}</td>
                        <td class="px-4 py-2 text-right">{{ $fmt::rupiah($p->jumlah) }}</td>
                        <td class="px-4 py-2">{{ $p->metode }}</td>
                        <td class="px-4 py-2">{{ $p->catatan ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada pembayaran.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>
</div>
@endsection
