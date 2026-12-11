<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Support\SqlCheck;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_qty', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_stock_barang')->unique()->constrained('stock_barang');
            $table->decimal('base_qty', 12, 3);                  // isi pcs per satuan besar
            $table->decimal('price', 15, 2);                    // harga per pcs
            $table->decimal('actual_qty', 12, 3);              // stok nyata dalam pcs
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });

        SqlCheck::many('detail_qty', [
            'chk_detail_base'   => 'base_qty > 0',
            'chk_detail_price'  => 'price >= 0',
            'chk_detail_actual' => 'actual_qty >= 0',
        ]);

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_qty');
    }
};
