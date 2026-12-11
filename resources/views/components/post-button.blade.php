@props(['action', 'label', 'method' => 'POST', 'variant' => 'ghost', 'confirm' => null])

@php($kelas = match ($variant) {
    'danger' => 'rounded-lg bg-red-600 px-3 py-1.5 text-sm text-white hover:bg-red-700',
    default  => 'rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50',
})

<form method="POST" action="{{ $action }}" class="inline"
      @if ($confirm) onsubmit="return confirm(@js($confirm))" @endif>
    @csrf
    @method($method)
    <button type="submit" class="{{ $kelas }}">{{ $label }}</button>
</form>
