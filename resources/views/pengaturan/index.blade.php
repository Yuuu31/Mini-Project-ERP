@extends('layouts.app')

@section('title', 'Aturan Member')
@section('header', 'Aturan Member')

@section('content')
<x-card class="max-w-xl">
    <form method="POST" action="{{ route('pengaturan.update') }}" class="space-y-4">
        @csrf
        @method('PUT')

        <x-field name="min_transaksi" label="Minimal transaksi untuk jadi member" type="number" step="1"
                 :value="$setting->min_transaksi" required />
        <x-field name="discount_percent" label="Diskon member (%)" type="number" step="0.01"
                 :value="$setting->discount_percent" help="Berlaku untuk transaksi berikutnya setelah jadi member." required />

        <label class="flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" name="is_discount_active" value="1" @checked($setting->is_discount_active)
                   class="rounded border-gray-300 text-brand-600 focus:ring-brand-500">
            Diskon member aktif
        </label>

        <x-button>Simpan aturan</x-button>
    </form>
</x-card>
@endsection
