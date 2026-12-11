<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Support\SqlCheck;


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_no', 30)->nullable()->unique();
            $table->enum('type', ['buy', 'sell', 'manage']);
            $table->foreignUuid('user_id')->constrained('users');
            $table->foreignUuid('customer_id')->nullable()->constrained('users');
            $table->enum('status', ['SELESAI', 'DIBATALKAN'])->default('SELESAI');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount_percent', 5, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2)->default(0);
            $table->text('remarks')->nullable();
            $table->text('cancel_reason')->nullable();
            $table->timestamp('created_at')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->index(['type', 'created_at']);
        });

        SqlCheck::many('transactions', [
            'chk_trx_discount' => 'discount_percent BETWEEN 0 AND 100',
            'chk_trx_cancel'   => "status = 'SELESAI' OR cancel_reason IS NOT NULL",
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
