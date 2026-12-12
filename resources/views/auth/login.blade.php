@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="flex min-h-screen w-full bg-white">

    {{-- LEFT PANEL: LOGIN --}}
    <section class="flex w-full items-center justify-center px-6 py-12 sm:px-12 lg:w-[52%] lg:px-20">

        <div class="w-full max-w-md">

            {{-- BRAND --}}
            <div class="mb-10">
                <a href="{{ url('/') }}"
                   class="mb-8 inline-flex items-center gap-2">

                    <div class="flex h-11 w-11 items-center justify-center
                                rounded-xl bg-brand-600 text-xl font-bold
                                text-white shadow-lg shadow-brand-100">
                        E
                    </div>

                    <span class="text-2xl font-bold tracking-tight text-gray-900">
                        ERP<span class="text-brand-500">.</span>
                    </span>
                </a>

                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    Selamat Datang!
                </h1>

                <p class="mt-3 text-sm leading-6 text-gray-500">
                    Masuk ke akun Anda untuk mengelola aktivitas bisnis
                    dengan lebih mudah dan terintegrasi.
                </p>
            </div>

            @if (session('status_sesi'))
                <div class="mt-4 rounded-lg bg-amber-50 px-4 py-3 text-sm text-amber-800">
                    {{ session('status_sesi') }}
                </div>
            @endif

            {{-- ALERT --}}
            <x-alert />

            {{-- FORM --}}
            <form method="POST"
                  action="{{ route('login') }}"
                  class="space-y-5">

                @csrf

                {{-- EMAIL --}}
                <div>
                    <label for="email"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Email
                    </label>

                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email Anda"
                        autocomplete="username"
                        required
                        autofocus
                        class="w-full rounded-xl border border-gray-200
                               bg-gray-50 px-4 py-3.5 text-sm text-gray-800
                               outline-none transition
                               placeholder:text-gray-400
                               focus:border-brand-500 focus:bg-white
                               focus:ring-4 focus:ring-brand-100
                               @error('email') border-red-500 @enderror"
                    >

                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label for="password"
                           class="mb-2 block text-sm font-semibold text-gray-700">
                        Password
                    </label>

                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Masukkan password Anda"
                            autocomplete="current-password"
                            required
                            class="w-full rounded-xl border border-gray-200
                                   bg-gray-50 px-4 py-3.5 pr-12 text-sm
                                   text-gray-800 outline-none transition
                                   placeholder:text-gray-400
                                   focus:border-brand-500 focus:bg-white
                                   focus:ring-4 focus:ring-brand-100
                                   @error('password') border-red-500 @enderror"
                        >

                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            class="absolute inset-y-0 right-0 flex items-center
                                   px-4 text-gray-400 hover:text-brand-600">

                            <svg id="eyeIcon"
                                 xmlns="http://www.w3.org/2000/svg"
                                 width="20" height="20"
                                 viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>

                    @error('password')
                        <p class="mt-1.5 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- BUTTON --}}
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2
                           rounded-xl bg-brand-600 px-5 py-3.5
                           text-sm font-semibold text-white
                           shadow-lg shadow-brand-100
                           transition duration-200
                           hover:bg-brand-700
                           focus:outline-none focus:ring-4
                           focus:ring-brand-100
                           active:scale-[0.99]">

                    Masuk ke Aplikasi

                    <svg xmlns="http://www.w3.org/2000/svg"
                         width="18" height="18"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="m12 5 7 7-7 7"/>
                    </svg>
                </button>

            </form>

            {{-- FOOTER --}}
            <div class="mt-12 border-t border-gray-100 pt-5">
                <p class="text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} ERP System.
                    All rights reserved.
                </p>
            </div>

        </div>
    </section>


    {{-- RIGHT PANEL: BUSINESS ILLUSTRATION --}}
    <section class="relative hidden w-[48%] overflow-hidden
                    bg-gradient-to-br from-brand-500
                    via-brand-600 to-brand-700
                    px-10 py-12 lg:flex lg:flex-col
                    lg:justify-between xl:px-16">

        {{-- DECORATION --}}
        <div class="absolute -right-24 -top-24 h-80 w-80
                    rounded-full border border-white/10"></div>

        <div class="absolute -bottom-32 -left-20 h-96 w-96
                    rounded-full border border-white/10"></div>

        <div class="absolute right-20 top-1/3 h-64 w-64
                    rounded-full bg-white/10 blur-3xl"></div>

        {{-- BRAND --}}
        <div class="relative z-10 flex items-center gap-3 text-white">
            <div class="flex h-10 w-10 items-center justify-center
                        rounded-xl bg-white/15 font-bold">
                E
            </div>

            <span class="font-bold tracking-wider">
                ERP SYSTEM
            </span>
        </div>

        {{-- CONTENT --}}
        <div class="relative z-10 my-auto">

            <div class="mb-5 inline-flex items-center gap-2
                        rounded-full border border-white/20
                        bg-white/10 px-4 py-2 text-xs text-white">
                <span class="h-2 w-2 rounded-full bg-green-300"></span>
                BUSINESS MANAGEMENT SYSTEM
            </div>

            <h2 class="max-w-lg text-4xl font-bold leading-tight
                       tracking-tight text-white xl:text-5xl">
                Kelola Bisnis Anda,
                <span class="text-red-100">
                    Lebih Mudah.
                </span>
            </h2>

            <p class="mt-5 max-w-md text-sm leading-7 text-red-50/90">
                Satu platform terintegrasi untuk membantu mengelola
                persediaan barang, transaksi penjualan, dan aktivitas
                operasional bisnis anda secara lebih efektif.
            </p>

            {{-- BUSINESS ILLUSTRATION --}}
            <div class="relative mx-auto mt-8 max-w-lg">

                <svg viewBox="0 0 520 340"
                     xmlns="http://www.w3.org/2000/svg"
                     class="h-auto w-full"
                     role="img"
                     aria-label="Ilustrasi aktivitas pengelolaan bisnis">

                    {{-- BACKGROUND --}}
                    <circle cx="260" cy="165" r="145"
                            fill="white" opacity=".08"/>

                    <circle cx="260" cy="165" r="115"
                            fill="white" opacity=".06"/>

                    {{-- FLOATING ELEMENTS --}}
                    <rect x="65" y="75" width="100" height="65"
                          rx="12" fill="white" opacity=".13"/>

                    <rect x="78" y="90" width="42" height="5"
                          rx="2" fill="white" opacity=".8"/>

                    <rect x="78" y="103" width="65" height="5"
                          rx="2" fill="white" opacity=".4"/>

                    <rect x="78" y="116" width="53" height="5"
                          rx="2" fill="white" opacity=".4"/>

                    <rect x="365" y="65" width="95" height="75"
                          rx="12" fill="white" opacity=".15"/>

                    <path d="M382 120 L400 105 L417 110 L440 85"
                          stroke="#FDE3E3" stroke-width="4"
                          fill="none" stroke-linecap="round"
                          stroke-linejoin="round"/>

                    <path d="M431 85 H440 V94"
                          stroke="#FDE3E3" stroke-width="3"
                          fill="none"/>

                    {{-- DESK --}}
                    <rect x="95" y="260" width="330" height="12"
                          rx="6" fill="#7F1D1D" opacity=".5"/>

                    <rect x="130" y="272" width="12" height="48"
                          rx="4" fill="#FDE3E3"/>

                    <rect x="378" y="272" width="12" height="48"
                          rx="4" fill="#FDE3E3"/>

                    {{-- LAPTOP --}}
                    <rect x="215" y="185" width="100" height="70"
                          rx="7" fill="#F3F4F6"/>

                    <rect x="222" y="192" width="86" height="54"
                          rx="3" fill="#7F1D1D"/>

                    <rect x="232" y="203" width="27" height="4"
                          rx="2" fill="#FCA5A5"/>

                    <rect x="232" y="213" width="65" height="3"
                          rx="1" fill="white" opacity=".6"/>

                    <rect x="232" y="223" width="55" height="3"
                          rx="1" fill="white" opacity=".6"/>

                    <path d="M205 256 H325 L313 263 H217 Z"
                          fill="#E5E7EB"/>

                    {{-- PERSON LEFT: BODY --}}
                    <path d="M125 202 Q125 165 155 160
                             Q180 165 184 202 L178 255
                             H115 Z"
                          fill="#FCA5A5"/>

                    {{-- HEAD --}}
                    <circle cx="155" cy="143" r="19"
                            fill="#F8C49A"/>

                    <path d="M137 141 Q134 115 157 119
                             Q177 121 175 142
                             L166 132 L143 138 Z"
                          fill="#542F2F"/>

                    {{-- ARM --}}
                    <path d="M177 183 L210 207 L222 198"
                          stroke="#F8C49A" stroke-width="12"
                          fill="none" stroke-linecap="round"/>

                    <path d="M132 255 L120 280"
                          stroke="#1F2937" stroke-width="12"
                          stroke-linecap="round"/>

                    <path d="M167 255 L178 280"
                          stroke="#1F2937" stroke-width="12"
                          stroke-linecap="round"/>

                    {{-- PERSON RIGHT: BODY --}}
                    <path d="M350 190 Q350 160 378 158
                             Q406 162 405 195
                             L410 255 H345 Z"
                          fill="#FDE3E3"/>

                    {{-- HEAD --}}
                    <circle cx="379" cy="140" r="18"
                            fill="#EFC19B"/>

                    <path d="M362 137 Q361 115 381 119
                             Q396 120 397 139 L389 130
                             L369 133 Z"
                          fill="#3F2A2A"/>

                    {{-- ARM --}}
                    <path d="M355 184 L328 210 L314 204"
                          stroke="#EFC19B" stroke-width="11"
                          fill="none" stroke-linecap="round"/>

                    <path d="M366 255 L358 280"
                          stroke="#1F2937" stroke-width="12"
                          stroke-linecap="round"/>

                    <path d="M395 255 L408 280"
                          stroke="#1F2937" stroke-width="12"
                          stroke-linecap="round"/>

                    {{-- BOXES / INVENTORY --}}
                    <rect x="38" y="225" width="58" height="38"
                          rx="4" fill="#FDE3E3"/>

                    <path d="M38 239 H96 M67 225 V263"
                          stroke="#C62828" stroke-width="2"
                          opacity=".7"/>

                    <rect x="430" y="222" width="52" height="41"
                          rx="4" fill="#FCA5A5"/>

                    <path d="M430 236 H482 M456 222 V263"
                          stroke="#C62828" stroke-width="2"
                          opacity=".7"/>

                    {{-- DECORATIVE DOTS --}}
                    <circle cx="270" cy="58" r="6"
                            fill="#FDE3E3"/>

                    <circle cx="300" cy="80" r="4"
                            fill="white" opacity=".6"/>

                    <circle cx="180" cy="80" r="5"
                            fill="#FCA5A5"/>

                </svg>
            </div>

            {{-- FEATURE LABELS --}}
            <div class="mt-3 flex flex-wrap justify-center gap-3">

                <span class="rounded-full border border-white/20
                             bg-white/10 px-4 py-2 text-xs text-white">
                    Inventory
                </span>

                <span class="rounded-full border border-white/20
                             bg-white/10 px-4 py-2 text-xs text-white">
                    Transaksi
                </span>

                <span class="rounded-full border border-white/20
                             bg-white/10 px-4 py-2 text-xs text-white">
                    Manajemen Bisnis
                </span>

            </div>
        </div>

        {{-- FOOTER --}}
        <div class="relative z-10 flex justify-between
                    text-xs text-white/60">
            <span>Smart Business Management</span>
            <span>Version 1.0</span>
        </div>

    </section>

</div>
@endsection

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', function () {
    const password = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    const icon = document.getElementById('eyeIcon');

    if (!password || !toggle || !icon) return;

    toggle.addEventListener('click', function () {
        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';

        icon.innerHTML = isHidden
            ? '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>'
            : '<path d="m3 3 18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.4 0 10 7 10 7a16 16 0 0 1-3 3.8"/><path d="M6.6 6.6C3.7 8.3 2 12 2 12s3.6 7 10 7a9.8 9.8 0 0 0 4.1-.9"/>';

        toggle.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    });
});
</script>
@endpush
