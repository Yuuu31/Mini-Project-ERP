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
        Schema::create('stock_barang', function (Blueprint $table) {
            $table->id();
            $table->string('kode_barang', 30)->nullable()->unique();
            $table->string('nama_barang', 150);
            $table->enum('type', ['dus', 'pak', 'slop']);
            $table->decimal('stok_minimum',12, 3)->default(0);     //dalam pcs
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index('nama_barang');
        });

        SqlCheck::add('stock_barang', 'chk_stock_min', 'stok_minimum >= 0');
        
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_barang');
    }
};

