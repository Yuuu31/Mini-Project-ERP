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
        Schema::create('payables', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id')->unique();
            $table->unsignedBigInteger('supplier_id');
            $table->decimal('total_tagihan', 15, 2);
            $table->decimal('total_dibayar', 15, 2)->default(0);
            $table->date('jatuh_tempo')->nullable();
            $table->string('status', 20)->default('BELUM_DIBAYAR');
            $table->timestamps();

            $table->foreign('transaction_id')->references('id')->on('transactions');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->index(['status', 'jatuh_tempo']);
        });

        SqlCheck::many('payables', [
            'chk_payables_tagihan'  => 'total_tagihan > 0',
            'chk_payables_bayar'    => 'total_dibayar >= 0 AND total_dibayar <= total_tagihan',
            'chk_payables_status'   => "status IN ('BELUM_DIBAYAR', 'DIBAYAR_SEBAGIAN', 'LUNAS', 'DIBATALKAN')",
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payables');
    }
};
