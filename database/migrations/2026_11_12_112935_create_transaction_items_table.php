<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use App\Support\SqlCheck;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transaction_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions');
            $table->foreignId('id_stock_barang')->constrained('stock_barang');
            $table->decimal('qty_pcs', 12, 3);            // jumlah dalam pcs
            $table->decimal('price', 15, 2);              // harga per pcs saat transaksi
            $table->decimal('subtotal', 15, 2);
            $table->decimal('stock_change', 12, 3);       // + masuk, - keluar
            $table->decimal('stock_after', 12, 3);        // stok setelah transaksi
            $table->timestamps();
        });

        SqlCheck::many('transaction_items', [
            'chk_item_qty'   => 'qty_pcs > 0',
            'chk_item_price' => 'price >= 0',
            'chk_item_after' => 'stock_after >= 0',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaction_items');
    }
};
