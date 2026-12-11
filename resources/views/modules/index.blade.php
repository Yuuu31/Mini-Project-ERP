@extends('layouts.app')

@section('title', $modul['label'])
@section('header', $modul['label'])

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
