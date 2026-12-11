<header class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-3">
    <form method="GET" action="{{ url()->current() }}" class="w-full max-w-md">
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Type to search"
           class="w-full max-w-md rounded-xl border-gray-200 bg-gray-50 text-sm focus:border-brand-500 focus:ring-brand-500">

    </form>

    <div class="ml-6 flex items-center gap-5">
        <i class="bi bi-bell text-lg text-gray-500"></i>
        <div class="text-right">
            <p class="text-sm font-medium text-gray-800">Hi, {{ auth()->user()->nama }}</p>
            <p class="text-xs text-gray-500">{{ auth()->user()->role }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <x-button variant="ghost">Keluar</x-button>
        </form>
    </div>
</header>
