@extends('layouts.app')

@section('title', 'Angkat Member')
@section('header', 'Angkat Member')

@section('content')
<x-card class="max-w-xl">
    <p class="mb-4 text-sm text-gray-600">
        <span class="font-semibold">{{ $pelanggan->nama }}</span> ({{ $pelanggan->email ?? 'belum ada email' }}).
        Setelah diangkat, pelanggan bisa login dan melihat riwayat belanjanya.
    </p>

    <form method="POST" action="{{ route('pelanggan.angkat.simpan', $pelanggan) }}" class="space-y-4">
        @csrf
        <x-field name="password" label="Password awal" type="password"
                 :required="! $pelanggan->password_hash"
                 help="{{ $pelanggan->password_hash ? 'Kosongkan jika tidak ingin mengganti password.' : 'Wajib, minimal 8 karakter.' }}" />
        <x-button>Angkat menjadi member</x-button>
    </form>
</x-card>
@endsection
