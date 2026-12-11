<?php

use App\Support\SqlCheck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained('budgets')->cascadeOnDelete();
            $table->foreignId('id_stock_barang')->constrained('stock_barang');
            $table->decimal('est_qty_pcs', 12, 3);
            $table->decimal('est_harga_per_pcs', 15, 2);
            $table->decimal('est_total', 15, 2);
            $table->unique(['budget_id', 'id_stock_barang']);
        });

        SqlCheck::many('budget_items', [
            'chk_bi_qty' => 'est_qty_pcs > 0',
            'chk_bi_harga' => 'est_harga_per_pcs >= 0',
            'chk_bi_total' => 'est_total >= 0',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_items');
    }
};
