@props(['persen' => 0])

@php($lebar = min((float) $persen, 100))
@php($warna = $persen > 100 ? 'bg-red-600' : ($persen >= 80 ? 'bg-amber-500' : 'bg-green-500'))

<div class="flex items-center gap-2">
    <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
        <div class="h-2 rounded-full {{ $warna }}" style="width: {{ $lebar }}%"></div>
    </div>
    <span class="w-12 text-right text-xs text-gray-600">{{ number_format($persen, 0, ',', '.') }}%</span>
</div>
