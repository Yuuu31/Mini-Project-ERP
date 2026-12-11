@extends('layouts.app')

@section('title', 'Detail RAB')
@section('header', $budget->title)
@section('header-actions')
    @if ($budget->status === \App\Models\Budget::DRAFT)
        <a href="{{ route('rab.edit', $budget) }}" class="rounded-lg border border-gray-200 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Ubah</a>
    @endif
@endsection

@section('content')
@php($t = $ringkasan['total'])
@php($fmt = \App\Support\Format::class)

<div class="mb-6">
    <x-back-button
        href="{{ route('rab.index') }}"
        label="Kembali ke RAB"
    />
</div>

<div class="space-y-6">
    <x-card class="flex flex-wrap items-center justify-between gap-3">
        <div class="text-sm text-gray-600">
            <p class="text-base font-semibold text-gray-900">{{ $budget->budget_number }}</p>
            <p>Periode {{ $budget->period_start->format('d/m/Y') }} – {{ $budget->period_end->format('d/m/Y') }}</p>
        </div>
        <x-status-badge :status="$budget->status" />
    </x-card>

    <div class="grid gap-4 md:grid-cols-3">
        <x-card>
            <p class="text-sm text-gray-500">Estimasi</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $fmt::rupiah($t['estimasi']) }}</p>
        </x-card>
        <x-card>
            <p class="text-sm text-gray-500">Realisasi</p>
            <p class="mt-2 text-2xl font-semibold text-gray-900">{{ $fmt::rupiah($t['realisasi']) }}</p>
        </x-card>
        <x-card>
            <p class="text-sm text-gray-500">{{ $t['sisa'] < 0 ? 'Lewat anggaran' : 'Sisa anggaran' }}</p>
            <p class="mt-2 text-2xl font-semibold {{ $t['sisa'] < 0 ? 'text-red-600' : 'text-gray-900' }}">
                {{ $fmt::rupiah(abs($t['sisa'])) }}
            </p>
        </x-card>
    </div>

    <x-card>
        <p class="mb-2 text-sm text-gray-500">Terpakai secara keseluruhan</p>
        <x-progress :persen="$t['persen']" />
    </x-card>

    <x-card class="overflow-x-auto p-0">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-left text-gray-500">
                <tr>
                    <th class="px-4 py-3">Barang</th>
                    <th class="px-4 py-3">Rencana</th>
                    <th class="px-4 py-3">Realisasi</th>
                    <th class="px-4 py-3 text-right">Sisa</th>
                    <th class="px-4 py-3 w-48">Terpakai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($ringkasan['baris'] as $b)
                    <tr class="{{ $b['sisa'] < 0 ? 'bg-red-50/60' : '' }}">
                        <td class="px-4 py-3 font-medium">{{ $b['nama'] }}</td>
                        <td class="px-4 py-3">
                            {{ $b['est_label'] }}
                            <p class="text-xs text-gray-500">{{ $fmt::rupiah($b['est_total']) }}</p>
                        </td>
                        <td class="px-4 py-3">
                            {{ $b['real_label'] }}
                            <p class="text-xs text-gray-500">{{ $fmt::rupiah($b['real_total']) }}</p>
                        </td>
                        <td class="px-4 py-3 text-right {{ $b['sisa'] < 0 ? 'text-red-600' : '' }}">{{ $fmt::rupiah($b['sisa']) }}</td>
                        <td class="px-4 py-3"><x-progress :persen="$b['persen']" /></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">RAB belum punya barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </x-card>

    <div class="flex flex-wrap gap-3">
        @if ($budget->status === \App\Models\Budget::DRAFT)
            <x-post-button :action="route('rab.finalkan', $budget)" label="Finalkan RAB"
                           confirm="Setelah difinalkan, RAB tidak bisa diubah. Lanjutkan?" />
            <x-post-button :action="route('rab.destroy', $budget)" method="DELETE" label="Hapus draft" variant="danger"
                           confirm="Hapus RAB draft ini?" />
        @endif

        @if ($budget->status !== \App\Models\Budget::DIBATALKAN)
            <x-post-button :action="route('rab.batal', $budget)" label="Batalkan RAB"
                           confirm="Batalkan RAB ini? Data tetap tersimpan." />
        @endif
    </div>
</div>
@endsection
