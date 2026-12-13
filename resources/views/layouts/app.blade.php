@extends('layouts.base')

<x-toast :pesan="session('status')" tipe="success" />
@section('body')
<div class="flex min-h-screen bg-gray-50">
    <x-sidebar />

    <div class="min-w-0 flex-1">
        <x-navbar />

        <main class="p-6">
            @hasSection('header')
                <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                    <h1 class="text-2xl font-semibold text-gray-900">@yield('header')</h1>
                    @yield('header-actions')
                </div>
            @endif

            {{-- <x-alert /> --}}
            @yield('content')
        </main>
    </div>
</div>
@endsection
