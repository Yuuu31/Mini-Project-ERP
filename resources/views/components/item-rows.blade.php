@props([
    'kolom' => [],
    'baris' => [],
    'mode' => 'static',
    'title' => null,
    'rowClass' => 'grid grid-cols-12 items-end gap-3',
])

{{--
    Komponen baris item yang dapat digunakan untuk pembelian dan penjualan.

    mode static : baris dikelola oleh line-items.js.
    mode alpine : baris dikelola oleh Alpine.js dari komponen induk.
--}}

<div @if ($mode === 'static') data-line-items @endif class="space-y-3">

    {{-- Header --}}
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-semibold text-gray-900">
            {{ $title ?? ($mode === 'static' ? $slot : 'Daftar barang') }}
        </h2>

        @if ($mode === 'static')
            <button type="button" data-add
                    class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-700 shadow-sm hover:bg-gray-50">
                + Tambah baris
            </button>
        @elseif ($mode === 'alpine')
            <button type="button" @click="tambah()"
                    class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-700 shadow-sm hover:bg-gray-50">
                + Tambah barang
            </button>
        @endif
    </div>

    @if ($mode === 'static')

        {{-- Mode pembelian --}}
        <div data-rows class="space-y-3">
            @foreach ($baris as $i => $isi)
                <div data-row class="{{ $rowClass }}">
                    @foreach ($kolom as $k)
                        <div class="col-span-12 {{ $k['span'] ?? 'md:col-span-2' }}">
                            <x-field
                                name="items[{{ $i }}][{{ $k['name'] }}]"
                                :label="$k['label']"
                                :type="$k['type'] ?? 'text'"
                                :options="$k['options'] ?? []"
                                :step="$k['step'] ?? null"
                                :value="$isi[$k['name']] ?? null" />
                        </div>
                    @endforeach

                    <div class="col-span-12 pb-2 md:col-span-1">
                        <button type="button" data-remove
                                class="text-sm text-red-600 hover:underline">
                            Hapus
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

        <template>
            <div data-row class="{{ $rowClass }}">
                @foreach ($kolom as $k)
                    <div class="col-span-12 {{ $k['span'] ?? 'md:col-span-2' }}">
                        <x-field
                            name="items[__INDEX__][{{ $k['name'] }}]"
                            :label="$k['label']"
                            :type="$k['type'] ?? 'text'"
                            :options="$k['options'] ?? []"
                            :step="$k['step'] ?? null" />
                    </div>
                @endforeach

                <div class="col-span-12 pb-2 md:col-span-1">
                    <button type="button" data-remove
                            class="text-sm text-red-600 hover:underline">
                        Hapus
                    </button>
                </div>
            </div>
        </template>

    @elseif ($mode === 'alpine')

        {{-- Mode penjualan --}}
        <div class="space-y-3">
            <template x-for="(baris, i) in items" :key="baris.key">
                <div data-row class="{{ $rowClass }}">
                    {{ $slot }}
                </div>
            </template>

            <p x-show="items.length === 0"
               class="rounded-lg bg-gray-50 p-4 text-center text-sm text-gray-500">
                Belum ada barang. Tambahkan barang untuk mulai belanja.
            </p>
        </div>

    @else
        <p class="text-sm text-red-600">Mode item-rows tidak dikenali.</p>
    @endif

</div>
