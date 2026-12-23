<?php

use App\Support\SqlCheck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('metode_bayar', 10)->nullable()->after('total');
            $table->decimal('uang_diterima', 15, 2)->nullable()->after('metode_bayar');
            $table->decimal('kembalian', 15, 2)->nullable()->after('uang_diterima');
        });

        SqlCheck::add('transactions', 'chk_trx_metode', "metode_bayar IS NULL OR metode_bayar IN ('TUNAI', 'TRANSFER')");
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['metode_bayar', 'uang_diterima', 'kembalian']);
        });
    }
};
