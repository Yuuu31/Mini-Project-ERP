@extends('layouts.app')

@section('title', $modul['label'])
@section('header', $modul['label'])

@section('header-actions')
    @if (auth()->user()->isOwner())
        <form method="GET" action="{{ route('laporan.export') }}" class="flex items-center gap-2">
            <select name="tahun" class="rounded-lg border-gray-200 text-sm text-gray-700 focus:border-brand-500 focus:ring-brand-500">
                @for ($y = now()->year; $y >= now()->year - 4; $y--)
                    <option value="{{ $y }}">{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="rounded-lg bg-green-600 px-4 py-2 text-sm text-white hover:bg-green-700">
                <i class="bi bi-file-earmark-excel me-1"></i>Export Excel
            </button>
        </form>
    @endif
@endsection

@section('content')
    @if ($data === null)
        <x-card class="text-center">
            <i class="bi {{ $modul['icon'] }} text-4xl text-brand-600"></i>
            <h2 class="mt-3 text-lg font-semibold text-gray-800">Segera hadir</h2>
            <p class="mt-1 text-sm text-gray-500">{{ $modul['catatan'] }}</p>
        </x-card>
    @else
        @if ($modul['catatan'])
            <p class="mb-4 text-sm text-gray-500">{{ $modul['catatan'] }}</p>
        @endif

        <x-data-table :kolom="$data['kolom']" :baris="$data['baris']" />
    @endif
@endsection
