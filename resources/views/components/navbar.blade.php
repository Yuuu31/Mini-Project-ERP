<header class="sticky top-0 z-30 flex min-w-0 items-center gap-3 border-b border-gray-200 bg-white px-4 py-3 sm:px-6">
    {{-- Tombol menu mobile --}}
    <button type="button" @click="menuOpen = true"
            class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 lg:hidden" aria-label="Buka menu">
        <i class="bi bi-list text-xl"></i>
    </button>

    {{-- Pencarian --}}
    <form method="GET" action="{{ url()->current() }}" class="min-w-0 flex-1 md:max-w-md">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari di halaman ini..."
               class="w-full rounded-xl border-gray-200 bg-gray-50 text-sm focus:border-brand-500 focus:ring-brand-500">
    </form>

    {{-- Informasi Pengguna dan Logout --}}
    <div class="ml-auto flex shrink-0 items-center gap-3">

    <div class="hidden text-right sm:block">
        <p class="text-sm font-medium text-gray-800">Hi, {{ auth()->user()->nama }}</p>
        <p class="text-xs text-gray-500">{{ auth()->user()->role }}</p>
    </div>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-button variant="ghost">Keluar</x-button>
    </form>
</header>
