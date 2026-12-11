@props(['variant' => 'primary'])

@php($kelas = match ($variant) {
    'ghost'  => 'rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50',
    'danger' => 'rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700',
    default  => 'w-full rounded-md bg-brand-600 py-2 font-medium text-white hover:bg-brand-700',
})

<button {{ $attributes->merge(['type' => 'submit', 'class' => $kelas]) }}>
    {{ $slot }}
</button>
