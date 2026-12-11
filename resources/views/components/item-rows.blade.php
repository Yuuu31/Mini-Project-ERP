@props(['kolom', 'baris' => []])

{{--
    Baris item dinamis untuk form.
    $baris : data awal untuk metode ubah (boleh kosong). Setiap baris berupa array dengan kunci sesuai 'name' kolom.
--}}

<div data-line-items class="space-y-3">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-gray-900">{{ $slot }}</h2>
        <button type="button" data-add class="rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">+ Tambah baris</button>
    </div>

    <div data-rows class="space-y-3">
        @foreach ($baris as $i => $isi)
            <div data-row class="grid grid-cols-12 items-end gap-3">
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
                <div class="col-span-12 md:col-span-1 pb-2">
                    <button type="button" data-remove class="text-sm text-red-600 hover:underline">Hapus</button>
                </div>
            </div>
        @endforeach
    </div>

    <template>
        <div data-row class="grid grid-cols-12 items-end gap-3">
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
            
            <div class="col-span-12 md:col-span-1 pb-2">
                <button type="button" data-remove class="text-sm text-red-600 hover:underline">Hapus</button>
            </div>
        </div>
    </template>
</div>
