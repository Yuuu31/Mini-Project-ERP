@props([
    'name', 'label', 'type' => 'text', 'value' => null, 'options' => [],
    'help' => null, 'step' => null, 'placeholder' => null, 'required' => false,
])

@php
    $nilai = old($name, $value);
    $kelas = 'mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500';
@endphp

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
        {{ $label }}@if ($required)<span class="text-brand-600"> *</span>@endif
    </label>

    @if ($type === 'select')
        <select id="{{ $name }}" name="{{ $name }}"
                {{ $attributes->merge(['class' => $kelas]) }}
                @required($required)>
            @foreach ($options as $val => $teks)
                <option value="{{ $val }}" @selected((string) $nilai === (string) $val)>{{ $teks }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3"
                  {{ $attributes->merge(['class' => $kelas]) }}
                  @required($required)>{{ $nilai }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
               value="{{ $type === 'password' ? '' : $nilai }}"
               @if ($step) step="{{ $step }}" @endif
               @if ($placeholder) placeholder="{{ $placeholder }}" @endif
               @required($required)
               {{ $attributes->merge(['class' => $kelas]) }}>
    @endif

    @if ($help)
        <p class="mt-1 text-xs text-gray-500">{{ $help }}</p>
    @endif
</div>