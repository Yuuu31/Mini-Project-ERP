@props(['label', 'value', 'format' => 'angka', 'icon', 'delta' => null, 'satuan' => null])

@php
    $teks = match ($format) {
        'rupiah' => \App\Support\Format::rupiah($value),
        'angka'  => number_format((float) $value, 0, ',', '.'),
        default  => $value,
    };
    $animasi = in_array($format, ['rupiah', 'angka'], true);
@endphp

<div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-100" data-reveal>
    <div class="flex items-center gap-3">
        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brand-500 text-white">
            <i class="bi {{ $icon }}"></i>
        </span>
        <p class="font-medium text-gray-700">{{ $label }}</p>
    </div>

    <p class="mt-4 text-2xl font-semibold text-gray-900">
        <span @if ($animasi) data-count="{{ $value }}" data-format="{{ $format }}" @endif>{{ $teks }}</span>
        @if ($satuan)
            <span class="text-base font-normal text-gray-500">{{ $satuan }}</span>
        @endif
    </p>

    @if ($delta)
        <p class="mt-2 text-xs text-gray-500">
            <span class="rounded px-1.5 py-0.5 font-medium {{ $delta['naik'] ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                {{ $delta['naik'] ? '↑' : '↓' }} {{ number_format($delta['nilai'], 1, ',', '.') }}%
            </span>
            vs bulan lalu
        </p>
    @endif
</div>
