@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Overview Dashboard')

@section('header-actions')
    <select class="rounded-lg border-gray-200 text-sm text-gray-700 focus:border-brand-500 focus:ring-brand-500">
        <option>Hari ini</option>
        <option>Minggu ini</option>
        <option>Bulan ini</option>
    </select>
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $s)
        <x-stat-card :label="$s['label']" :value="$s['value']" :format="$s['format']"
                     :icon="$s['icon']" :delta="$s['delta']" :satuan="$s['satuan']" />
    @endforeach
</div>

@if ($cashflow)
<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 xl:col-span-2" data-reveal>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-gray-900">Cashflow Reports</h2>
            <div class="flex gap-4 text-xs text-gray-600">
                <span class="flex items-center gap-1.5"><i class="h-2 w-2 rounded-full bg-brand-500"></i>Pemasukan</span>
                <span class="flex items-center gap-1.5"><i class="h-2 w-2 rounded-full bg-yellow-400"></i>Pengeluaran</span>
            </div>
        </div>
        <div class="h-72">
            <canvas id="cashflow-chart"></canvas>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100" data-reveal>
        <h2 class="mb-4 font-semibold text-gray-900">Top Selling Product</h2>
        <ul class="space-y-4">
            @forelse ($topProducts as $i => $p)
                <li class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-700">{{ $i + 1 }}</span>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $p['nama'] }}</p>
                        <p class="text-xs text-gray-500">{{ $p['satuan'] }}</p>
                    </div>
                    <p class="text-sm font-semibold text-brand-600">{{ number_format($p['terjual'], 0, ',', '.') }} pcs</p>
                </li>
            @empty
                <li class="text-sm text-gray-500">Belum ada penjualan.</li>
            @endforelse
        </ul>
    </div>
</div>

<div class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100" data-reveal>
    <h2 class="mb-4 font-semibold text-gray-900">Inventory Values</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500" >
                <tr>
                    <th class="px-3 py-2 font-medium">Produk</th>
                    <th class="px-3 py-2 font-medium">Stok</th>
                    <th class="px-3 py-2 font-medium">Status</th>
                    <th class="px-3 py-2 font-medium">Harga / pcs</th>
                    <th class="px-3 py-2 text-right font-medium">Total Nilai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($inventory as $r)
                    <tr class="{{ $r['menipis'] ? 'bg-red-100' : '' }}">
                        <td class="px-3 py-3 font-medium text-brand-600">{{ $r['nama'] }}</td>
                        <td class="px-3 py-3">{{ $r['stok'] }}</td>
                        <td class="px-3 py-3">
                            @if ($r['menipis'])
                            <x-status-badge status="MENIPIS" />
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                        </td>
                        <td class="px-3 py-3">{{ \App\Support\Format::rupiah($r['harga']) }}</td>
                        <td class="px-3 py-3 text-right font-medium">{{ \App\Support\Format::rupiah($r['nilai']) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-6 text-center text-gray-500">Belum ada stok.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<script id="dashboard-data" type="application/json">@json(['cashflow' => $cashflow])</script>
@endsection
