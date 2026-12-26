<x-mail::message>
# Stok menipis

Halo, ada barang yang stoknya sudah sampai batas minimum.

**Barang:** {{ $nama }}
**Stok sekarang:** {{ $stok }}
**Batas minimum:** {{ $minimum }}

Silahkan lakukan pembelian (restock) agar penjualan tidak terhambat.

<x-mail::button :url="url('/stok')">
Buka halaman stok
</x-mail::button>

Terima kasih,<br>
{{ $toko }}
</x-mail::message>
