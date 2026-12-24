@extends('layouts.app')

@section('title', 'Kasir')
@section('header', 'Kasir Penjualan')

@section('content')
<div class="mb-6">
    <x-back-button
        href="{{ route('penjualan.index') }}"
        label="Kembali ke Penjualan"
    />
</div>
@php($daftarHarga = $harga)

<form method="POST" action="{{ route('penjualan.store') }}"
    x-data="kasir(@js($daftarHarga), @js($diskonPelanggan))"
    class="grid gap-6 xl:grid-cols-3">
@csrf

    {{-- Kiri: pelanggan dan daftar barang --}}
    <div class="space-y-6 xl:col-span-2">
        <x-card class="space-y-4 shadow-sm">
            <h2 class="font-semibold text-gray-900">Informasi Pelanggan</h2>
            <x-field name="customer_id" label="Pelanggan" type="select"
            :options="$pelanggan"
            x-model="customerId"
            @change="hitung()"
            help="Diskon member diterapkan otomatis sesuai pengaturan yang berlaku."/>
        </x-card>


    <x-card class="shadow-sm">
    <x-item-rows
        mode="alpine"
        title="Barang belanja"
        row-class="relative rounded-xl border border-gray-100 bg-white p-4 shadow-sm">

        <div class="grid grid-cols-1 gap-4 pt-8 xl:grid-cols-12 xl:items-end">

            {{-- Barang --}}
            <div class="min-w-0 xl:col-span-5">
                <label class="block text-sm font-medium text-gray-700">Barang</label>
                <select :name="`items[${i}][barang_id]`"
                        x-model="baris.barang_id"
                        @change="hitung()"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="">— pilih barang —</option>
                    @foreach ($barang as $id => $teks)
                        <option value="{{ $id }}">{{ $teks }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Jumlah --}}
            <div class="min-w-0 xl:col-span-2">
                <label class="block text-sm font-medium text-gray-700">Jumlah</label>
                <input type="number" min="1" step="1" inputmode="numeric"
                    :name="`items[${i}][qty]`"
                    x-model.number="baris.qty"
                    @input="hitung()"
                    class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
            </div>

            {{-- Satuan --}}
            <div class="min-w-0 xl:col-span-3">
                <label class="block text-sm font-medium text-gray-700">Satuan</label>
                <select :name="`items[${i}][satuan]`"
                        x-model="baris.satuan"
                        @change="hitung()"
                        class="mt-1 w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
                    <option value="satuan">Satuan besar</option>
                    <option value="pcs">Pcs</option>
                </select>
            </div>

            {{-- Subtotal dan hapus --}}
            <div class="flex min-w-0 flex-col gap-2 xl:col-span-2 xl:flex-row xl:items-center xl:justify-between">
             <div class="min-w-0 xl:col-span-2">
    <label class="block text-sm font-medium text-gray-700">Subtotal</label>
    <span class="mt-1 block whitespace-nowrap text-sm font-semibold text-gray-900"
          x-text="rupiah(baris.subtotal)"></span>
</div>

                <div class="flex justify-end">
                    <button type="button"
                            @click="hapus(i)"
                            class="absolute right-3 top-3 z-10 flex h-8 w-14 shrink-0 items-center justify-center rounded-md border border-red-100 text-sm font-semibold text-red-600 shadow-sm hover:bg-red-50"
                            aria-label="Hapus barang">
                        Hapus
                    </button>
                </div>
            </div>

        </div>
    </x-item-rows>
</x-card>


        <x-card class="shadow-sm">
            <x-field name="remarks" label="Catatan (opsional)" type="textarea" />
        </x-card>
    </div>

    {{-- Kanan: ringkasan pembayaran --}}
    <div class="xl:sticky lg:top-6 xl:self-start">
        <x-card class="space-y-5 shadow-sm">
        <div class="space-y-3">
    <div>
        <p class="text-sm text-gray-500">Total Belanja</p>
        <p class="mt-1 text-3xl font-bold text-gray-900"
            x-text="rupiah(subtotal)"></p>
    </div>

    <div class="space-y-2 rounded-lg bg-gray-50 p-3">

        <div class="flex justify-between gap-3 text-sm">
            <span class="text-gray-600">
                Diskon member (<span x-text="persenDiskon"></span>%)
            </span>
            <span class="font-medium text-green-700"
                x-text="'- ' + rupiah(diskon)"></span>
        </div>

        <div class="border-t border-gray-200 pt-2">
            <p class="text-sm text-gray-600">Total setelah diskon</p>
            <p class="mt-1 text-2xl font-bold text-brand-700"
            x-text="rupiah(total)"></p>
        </div>
    </div>
        </div>

            <div>
                <p class="mb-2 text-sm font-medium"
                :class="adaBarang ? 'text-gray-700' : 'text-gray-400'">
                Metode bayar
                </p>

            <div class="grid grid-cols-3 gap-2">
        <label class="rounded-lg border p-3 text-center text-sm transition"
            :class="[
                metode === 'TUNAI' && adaBarang
                    ? 'border-brand-600 bg-brand-50 font-semibold text-brand-700'
                    : 'border-gray-200 text-gray-400',
                adaBarang ? 'cursor-pointer' : 'cursor-not-allowed bg-gray-100'
            ]">
            <input type="radio" name="metode" value="TUNAI"
                x-model="metode" :disabled="!adaBarang" class="sr-only">
            <i class="bi bi-cash-coin block text-lg"></i> Tunai
        </label>

        <label class="rounded-lg border p-3 text-center text-sm transition"
            :class="[
                metode === 'TRANSFER' && adaBarang
                    ? 'border-brand-600 bg-brand-50 font-semibold text-brand-700'
                    : 'border-gray-200 text-gray-400',
                adaBarang ? 'cursor-pointer' : 'cursor-not-allowed bg-gray-100'
            ]">
            <input type="radio" name="metode" value="TRANSFER"
                x-model="metode" :disabled="!adaBarang" class="sr-only">
            <i class="bi bi-bank block text-lg"></i> Transfer
        </label>
        <label class="rounded-lg border p-3 text-center text-sm transition"
            :class="[
                metode === 'QRIS' && adaBarang
                    ? 'border-brand-600 bg-brand-50 font-semibold text-brand-700'
                    : 'border-gray-200 text-gray-400',
                adaBarang ? 'cursor-pointer' : 'cursor-not-allowed bg-gray-100'
            ]">
            <input type="radio" name="metode" value="QRIS"
                x-model="metode" :disabled="!adaBarang" class="sr-only">
            <i class="bi bi-qr-code block text-lg"></i> Qris
        </label>
    </div>
            </div>

            <div x-show="metode === 'TUNAI'" x-cloak
                class="space-y-3"
                :class="!adaBarang ? 'pointer-events-none opacity-40' : ''">
                <label for="uang_diterima" class="block text-sm font-medium text-gray-700">Uang diterima</label>
                <input id="uang_diterima" name="uang_diterima" type="number" min="0" step="500"
                    x-model.number="diterima" @input="hitung()" :disabled="!adaBarang" placeholder="0"
                    class="w-full rounded-lg border-gray-200 text-lg font-semibold shadow-sm focus:border-brand-500 focus:ring-brand-500 disabled:cursor-not-allowed disabled:bg-gray-100">

                <div class="grid grid-cols-3 gap-2">
                    <template x-for="p in tombolCepat" :key="p">
                        <button type="button"
                            @click="diterima = p; hitung()"
                            :disabled="!adaBarang"
                            class="rounded-lg border border-gray-200 py-1.5 text-xs text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:bg-gray-100 disabled:text-gray-400"
                            x-text="p === total ? 'Uang pas' : 'Rp ' + (p / 1000) + 'rb'">
                        </button>
                    </template>
                </div>
            </div>

            <div x-show="metode === 'TRANSFER' || metode === 'QRIS'" x-cloak
                class="rounded-lg px-4 py-3 text-sm"
                :class="adaBarang ? 'bg-gray-50 text-gray-600' : 'bg-gray-100 text-gray-400'">

                <span x-show="metode === 'TRANSFER' ">Pembayaran transfer dianggap pas dengan total belanja.</span>
                <span x-show="metode === 'QRIS' ">Pembayaran QRIS dianggap pas dengan total belanja.</span>
            </div>

            <div x-show="metode === 'TUNAI'" x-cloak
                class="rounded-xl p-4"
                :class="kembalian >= 0 ? 'bg-green-50' : 'bg-red-50'">

                <p class="text-sm" :class="kembalian >= 0 ? 'text-green-700' : 'text-red-700'"
                x-text="kembalian >= 0 ? 'Kembalian' : 'Kurang bayar'"></p>

                <p class="text-2xl font-bold" :class="kembalian >= 0 ? 'text-green-800' : 'text-red-700'"
                x-text="rupiah(Math.abs(kembalian))"></p>
            </div>

            <button type="submit" :disabled="!bisaSimpan"
                    class="w-full rounded-lg bg-brand-600 py-3 font-semibold text-white shadow-sm hover:bg-brand-700 disabled:cursor-not-allowed disabled:opacity-40">
                Simpan penjualan
            </button>

            <p x-show="!bisaSimpan && items.length > 0"
                class="text-center text-xs text-red-600" x-text="alasanTidakBisa">
            </p>
        </x-card>
    </div>
</form>

<script>
    function kasir(daftarHarga, daftarDiskon) {
        return {
            daftarHarga,
            daftarDiskon,
            customerId: '',
            items: [],
            metode: 'TUNAI',
            diterima: 0,
            total: 0,
            subtotal: 0,
            diskon: 0,
            persenDiskon: 0,
            kembalian: 0,
            key: 0,

            init() {
                this.tambah();
            },

            tambah() {
                this.items.push({ key: this.key++, barang_id: '', qty: 1, satuan: 'satuan', subtotal: 0 });
                this.hitung();
            },

            hapus(i) {
                this.items.splice(i, 1);

                if (!this.adaBarang) {
                    this.diterima = 0;
                    this.metode = 'TUNAI';
                }

                this.hitung();
            },

            // Perkiraan di browser. Server tetap menghitung ulang saat simpan.
            hitung() {
                this.subtotal = 0;

                this.items.forEach((baris) => {
                    const info = this.daftarHarga[baris.barang_id];

                    if (!info || !baris.qty || Number(baris.qty) <= 0) {
                        baris.subtotal = 0;
                        return;
                    }

                    const pcs = baris.satuan === 'satuan'
                        ? baris.qty * info.base
                        : baris.qty;

                    baris.subtotal = pcs * info.harga;
                    this.subtotal += baris.subtotal;
                });

                // Ambil diskon berdasarkan pelanggan yang sedang dipilih.
                this.persenDiskon = Number(
                    this.daftarDiskon[this.customerId] ?? 0
                );

                // Samakan pembulatan dua angka desimal dengan PHP round().
                this.diskon = Math.round(
                    (this.subtotal * this.persenDiskon / 100) * 100
                ) / 100;

                // Total yang harus dibayar setelah diskon.
                this.total = this.subtotal - this.diskon;

                // Reset pembayaran jika tidak ada barang yang valid.
                if (!this.adaBarang) {
                    this.diterima = 0;
                    this.kembalian = 0;
                    return;
                }

                this.kembalian = ['TRANSFER', 'QRIS'].includes(this.metode)
                ? 0
                : Math.round((this.diterima - this.total) * 100) / 100;
            },

            get tombolCepat() {
                const dasar = [50000, 100000, 200000, 500000];
                const pas = this.total;
                return [pas, ...dasar.filter((n) => n > pas)].slice(0, 3);
            },

            get adaBarang() {
                return this.items.some((baris) => {
                return baris.barang_id && Number(baris.qty) > 0;
                });
            },

            get bisaSimpan() {
                if (this.items.length === 0) return false;
                if (this.items.some((b) => !b.barang_id || !b.qty)) return false;
                if (this.metode === 'TUNAI' && this.kembalian < 0) return false;
                return true;
            },

            get alasanTidakBisa() {
                if (this.items.some((b) => !b.barang_id)) return 'Lengkapi pilihan barang.';
                if (this.metode === 'TUNAI' && this.kembalian < 0) return 'Uang diterima masih kurang.';
                return '';
            },

            rupiah(n) {
                return 'Rp ' + Math.round(n).toLocaleString('id-ID');
            },
        };
    }
</script>
@endsection
