@extends('layouts.base')

@section('body')
<div class="min-h-screen bg-gray-50"
     x-data="{ menuOpen: false }"
     @keydown.escape.window="menuOpen = false"
     x-effect="document.body.style.overflow = menuOpen ? 'hidden' : ''">

    {{-- Latar gelap di belakang menu, hanya di layar kecil --}}
    <div x-show="menuOpen" x-cloak x-transition.opacity
         @click="menuOpen = false"
         class="fixed inset-0 z-40 bg-black/40 lg:hidden"></div>

    <div class="flex min-h-screen">
        <x-sidebar />

        <div class="min-w-0 flex-1">
            <x-navbar />

            <main class="p-4 sm:p-6">
                @hasSection('header')
                    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
                        <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl">@yield('header')</h1>
                        @yield('header-actions')
                    </div>
                @endif

                <x-alert />
                @yield('content')
            </main>
        </div>
    </div>
</div>
@endsection
