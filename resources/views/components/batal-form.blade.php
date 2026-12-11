@props(['action', 'label', 'varian' => 'batal', 'catatan' => null])

<x-card>
    <h2 class="mb-3 font-semibold text-gray-900">{{ $label }}</h2>

    <form method="POST" action="{{ $action }}" class="grid gap-4 md:grid-cols-3">
        @csrf
        <div class="md:col-span-2">
            <x-field name="alasan" label="Alasan" required />
        </div>
        <div class="flex items-end">
            <x-button variant="danger">{{ $label }}</x-button>
        </div>
    </form>

    @if ($catatan)
        <p class="mt-2 text-xs text-gray-500">{{ $catatan }}</p>
    @endif
</x-card>
