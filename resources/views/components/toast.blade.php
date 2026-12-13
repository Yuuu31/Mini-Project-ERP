@props(['pesan' => null, 'tipe' => 'warning', 'durasi' => 6000])

@php
    $warna = match ($tipe) {
        'success' => 'border-green-500 bg-green-50 text-green-900',
        'error'   => 'border-red-500 bg-red-50 text-red-900',
        default   => 'border-amber-500 bg-amber-50 text-amber-900',
    };
    $ikon = match ($tipe) {
        'success' => 'bi-check-circle-fill text-green-600',
        'error'   => 'bi-x-octagon-fill text-red-600',
        default   => 'bi-exclamation-triangle-fill text-amber-600',
    };
@endphp

@if ($pesan)
<div x-data="{ tampil: true }"
     x-init="setTimeout(() => tampil = false, {{ $durasi }})"
     x-show="tampil"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="-translate-y-full opacity-0"
     x-transition:enter-end="translate-y-0 opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="-translate-y-full opacity-0"
     class="fixed inset-x-0 top-4 z-50 mx-auto flex w-full max-w-md items-start gap-3 rounded-xl border-l-4 px-4 py-3 shadow-lg {{ $warna }}"
     role="alert">
    <i class="bi {{ $ikon }} mt-0.5 text-lg"></i>
    <p class="flex-1 text-sm font-medium">{{ $pesan }}</p>
    <button type="button" @click="tampil = false" class="text-lg leading-none opacity-60 hover:opacity-100">&times;</button>
</div>
@endif
