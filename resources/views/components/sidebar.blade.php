@php($menu = \App\Support\Menu::for(auth()->user()))

<aside class="sticky top-0 flex h-screen w-60 shrink-0 flex-col overflow-y-auto bg-brand-600 text-white">
    <div class="px-6 py-6 text-2xl font-bold tracking-tight">ERP</div>

    <nav class="flex-1 space-y-2 px-4">
        @foreach ($menu as $item)
            @if ($item['children'])
                {{-- Induk dengan dropdown. Terbuka otomatis jika salah satu anaknya sedang aktif. --}}
                <div x-data="{ buka: {{ $item['active'] ? 'true' : 'false' }} }" class="space-y-1">
                    <button type="button" @click="buka = !buka"
                            class="flex w-full items-center gap-3 rounded-xl px-4 py-3 text-left text-sm font-medium transition
                                   {{ $item['active'] ? 'bg-brand-700 shadow-inner' : 'bg-brand-500/50 hover:bg-brand-500' }}">
                        <i class="bi {{ $item['icon'] }}"></i>
                        <span class="flex-1">{{ $item['label'] }}</span>
                        <i class="bi bi-chevron-down text-xs transition-transform duration-200" :class="buka ? 'rotate-180' : ''"></i>
                    </button>

                    <div x-show="buka" x-cloak x-collapse.duration.300ms class="space-y-1 pl-4">
                        @foreach ($item['children'] as $c)
                            <a href="{{ $c['url'] }}"
                               class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm transition
                                      {{ $c['active'] ? 'bg-white/20 font-medium' : 'text-white/90 hover:bg-white/10' }}">
                                <i class="bi {{ $c['icon'] }}"></i>
                                {{ $c['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <a href="{{ $item['url'] }}"
                   class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition
                          {{ $item['active'] ? 'bg-brand-700 shadow-inner' : 'bg-brand-500/50 hover:bg-brand-500' }}">
                    <i class="bi {{ $item['icon'] }}"></i>
                    <span class="flex-1">{{ $item['label'] }}</span>
                    @if ($item['segera'])
                        <span class="rounded bg-white/20 px-1.5 py-0.5 text-[10px]">Segera</span>
                    @endif
                </a>
            @endif
        @endforeach
    </nav>

    <p class="px-6 py-4 text-xs text-white/70">© ERP 2026</p>
</aside>
