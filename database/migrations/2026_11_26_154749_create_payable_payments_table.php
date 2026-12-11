<?php

use App\Support\SqlCheck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payable_payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payable_id');
            $table->string('no_bukti', 30)->unique();
            $table->dateTime('tanggal');
            $table->decimal('jumlah', 15, 2);
            $table->enum('metode', ['TUNAI', 'TRANSFER']);
            $table->text('catatan')->nullable();
            $table->char('created_by', 36)->nullable();
            $table->timestamps();

            $table->foreign('payable_id')->references('id')->on('payables');
            $table->index(['payable_id', 'tanggal']);
        });

        SqlCheck::add('payable_payments', 'chk_pay_jumlah', 'jumlah > 0');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payable_payments');
    }
};
