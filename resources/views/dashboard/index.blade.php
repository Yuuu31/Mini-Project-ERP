
@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Overview Dashboard')

@section('header-actions')
<form method="GET" action="{{ route('dashboard') }}"
      x-data="{ pilih: {{ $filter['preset'] === 'pilih' ? 'true' : 'false' }} }"
      class="flex w-full flex-wrap items-center gap-2 sm:w-auto">

    {{-- Mempertahankan kata pencarian inventori --}}
    @if (request('q'))
        <input type="hidden" name="q" value="{{ request('q') }}">
    @endif

    <select name="preset"
            x-on:change="pilih = $event.target.value === 'pilih'; if (! pilih) $el.form.submit()"
            class="w-full rounded-lg border-gray-200 text-sm text-gray-700 focus:border-brand-500 focus:ring-brand-500 sm:w-auto">
        <optgroup label="Periode berjalan">
            <option value="hari_ini" @selected($filter['preset'] === 'hari_ini')>Hari ini</option>
            <option value="minggu_ini" @selected($filter['preset'] === 'minggu_ini')>Minggu ini</option>
            <option value="bulan_ini" @selected($filter['preset'] === 'bulan_ini')>Bulan ini</option>
        </optgroup>

        <optgroup label="Periode lewat">
            <option value="hari_kemarin" @selected($filter['preset'] === 'hari_kemarin')>Hari kemarin</option>
            <option value="minggu_kemarin" @selected($filter['preset'] === 'minggu_kemarin')>Minggu kemarin</option>
            <option value="bulan_kemarin" @selected($filter['preset'] === 'bulan_kemarin')>Bulan kemarin</option>
        </optgroup>

        <option value="pilih" @selected($filter['preset'] === 'pilih')>Pilih tanggal...</option>
    </select>

    <div x-show="pilih" x-cloak class="flex w-full flex-wrap items-center gap-2">
        <input type="date"
               name="tanggal"
               value="{{ $filter['tanggal'] }}"
               max="{{ today()->toDateString() }}"
               x-bind:required="pilih"
               class="w-full rounded-lg border-gray-200 text-sm focus:border-brand-500 focus:ring-brand-500 sm:w-auto">

        <select name="jenis"
                class="w-full rounded-lg border-gray-200 text-sm text-gray-700 focus:border-brand-500 focus:ring-brand-500 sm:w-auto">
            <option value="hari" @selected($filter['jenis'] === 'hari')>Per hari</option>
            <option value="minggu" @selected($filter['jenis'] === 'minggu')>Per minggu</option>
            <option value="bulan" @selected($filter['jenis'] === 'bulan')>Per bulan</option>
            <option value="tahun" @selected($filter['jenis'] === 'tahun')>Per tahun</option>
        </select>

        <button type="submit"
                class="w-full rounded-lg bg-brand-600 px-3 py-2 text-sm text-white hover:bg-brand-700 sm:w-auto">
            Terapkan
        </button>
    </div>
</form>
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ($stats as $s)
        <x-stat-card :label="$s['label']"
                     :value="$s['value']"
                     :format="$s['format']"
                     :icon="$s['icon']"
                     :delta="$s['delta']"
                     :satuan="$s['satuan']" />
    @endforeach
</div>

@if ($cashflow)
<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100 xl:col-span-2" data-reveal>
        <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-gray-900">Cashflow Reports</h2>

            <div class="flex gap-4 text-xs text-gray-600">
                <span class="flex items-center gap-1.5">
                    <i class="h-2 w-2 rounded-full bg-brand-500"></i>
                    Pemasukan
                </span>

                <span class="flex items-center gap-1.5">
                    <i class="h-2 w-2 rounded-full bg-yellow-400"></i>
                    Pengeluaran
                </span>
            </div>
        </div>

        <div class="h-56 sm:h-72">
            <canvas id="cashflow-chart"></canvas>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-100" data-reveal>
        <h2 class="mb-4 font-semibold text-gray-900">Top Selling Product</h2>

        <ul class="space-y-4">
            @forelse ($topProducts as $i => $p)
                <li class="flex items-center gap-3">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-700">
                        {{ $i + 1 }}
                    </span>

                    <div class="flex-1">
                        <p class="text-sm font-medium text-gray-900">{{ $p['nama'] }}</p>
                        <p class="text-xs text-gray-500">{{ $p['satuan'] }}</p>
                    </div>

                    <p class="text-sm font-semibold text-brand-600">
                        {{ number_format($p['terjual'], 0, ',', '.') }} pcs
                    </p>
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
            <thead class="bg-gray-50 text-left text-gray-500">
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

                        <td class="px-3 py-3">
                            {{ \App\Support\Format::rupiah($r['harga']) }}
                        </td>

                        <td class="px-3 py-3 text-right font-medium">
                            {{ \App\Support\Format::rupiah($r['nilai']) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-3 py-6 text-center text-gray-500">
                            Belum ada stok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endif

<script id="dashboard-data" type="application/json">@json(['cashflow' => $cashflow])</script>
@endsection
