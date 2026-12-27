<x-mail::message>
# Stok menipis

Halo, ada barang yang stoknya sudah sampai batas minimum per hari ini.

<x-mail::table>
| Barang | Stok sekarang | Batas minimum |
|:--|:--:|:--:|
@foreach ($daftar as $d)
| {{ $d['nama'] }} | {{ $d['stok'] }} | {{ $d['minimum'] }} |
@endforeach
</x-mail::table>

Segera lakukan pembelian (restock) agar penjualan tidak terhambat.

<x-mail::button :url="url('/stok')">
Buka halaman stok
</x-mail::button>

Terima kasih,<br>
{{ $toko }}
</x-mail::message>
