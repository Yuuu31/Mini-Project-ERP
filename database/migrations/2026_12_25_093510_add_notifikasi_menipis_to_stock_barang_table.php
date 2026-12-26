<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stock_barang', function (Blueprint $table) {
            $table->boolean('sudah_diberitahu_menipis')->default(false)->after('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('stock_barang', function (Blueprint $table) {
            $table->dropColumn('sudah_diberitahu_menipis');
        });
    }
};
