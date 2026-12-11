@props(['status'])

@php($warna = match ($status) {
    'SELESAI', 'AKTIF', 'MEMBER', 'LUNAS'                       => 'bg-green-100 text-green-800',
    'DIBATALKAN', 'NONAKTIF', 'BELUM_DIBAYAR', 'JATUH_TEMPO'    => 'bg-red-100 text-red-800',
    'DIRETUR', 'MENIPIS', 'DIBAYAR_SEBAGIAN'                    => 'bg-amber-100 text-amber-800',
    'FINAL', 'OWNER'                                            => 'bg-blue-100 text-blue-800',
    default                                                     => 'bg-gray-100 text-gray-700',
})

<span class="inline-block rounded-full px-2.5 py-0.5 text-xs font-medium {{ $warna }}">{{ str_replace('_', ' ', $status) }}</span>
