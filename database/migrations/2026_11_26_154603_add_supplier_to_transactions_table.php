<?php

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
        Schema::table('transactions', function (Blueprint $table) {
            $table->unsignedBigInteger('supplier_id')->nullable()->after('customer_id');
            $table->string('no_faktur', 50)->nullable()->after('supplier_id');
            $table->foreign('supplier_id')->references('id')->on('suppliers');
            $table->index(['supplier_id', 'no_faktur']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropForeign(['supplier_id']);
            $table->dropIndex(['supplier_id', 'no_faktur']);
            $table->dropColumn(['supplier_id', 'no_faktur']);
        });
    }
};
