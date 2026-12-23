@extends('layouts.app')

@section('title', 'RAB')
@section('header', 'Rencana Anggaran Belanja')
@section('header-actions')
    <div class="flex w-full justify-end">
        <a href="{{ route('rab.create') }}"
           class="rounded-lg bg-brand-600 px-4 py-2 text-sm text-white hover:bg-brand-700">
            + Buat RAB
        </a>
    </div>
@endsection

@section('content')
<x-card class="overflow-x-auto p-0">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left text-gray-500">
            <tr>
                <th class="px-4 py-3">Nomor</th>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">Periode</th>
                <th class="px-4 py-3 text-right">Estimasi</th>
                <th class="px-4 py-3 text-right">Realisasi</th>
                <th class="px-4 py-3 w-48">Terpakai</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($daftar as $b)
                @php($t = $progress[$b->id])
                <tr>
                    <td class="px-4 py-3">{{ $b->budget_number }}</td>
                    <td class="px-4 py-3 font-medium">{{ $b->title }}</td>
                    <td class="px-4 py-3">{{ $b->period_start->format('d/m/Y') }} – {{ $b->period_end->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($t['estimasi']) }}</td>
                    <td class="px-4 py-3 text-right">{{ \App\Support\Format::rupiah($t['realisasi']) }}</td>
                    <td class="px-4 py-3"><x-progress :persen="$t['persen']" /></td>
                    <td class="px-4 py-3"><x-status-badge :status="$b->status" /></td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('rab.show', $b) }}" class="text-brand-600 hover:underline">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-8 text-center text-gray-500">Belum ada RAB.</td></tr>
            @endforelse
        </tbody>
    </table>
</x-card>
<div class="mt-4">{{ $daftar->links() }}</div>
@endsection
