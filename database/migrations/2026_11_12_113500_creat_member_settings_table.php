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
        Schema::create('member_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();                    // selalu 1
            $table->unsignedInteger('min_transaksi')->default(3);
            $table->decimal('discount_percent', 5, 2)->default(5.00);
            $table->boolean('is_discount_active')->default(true);
            $table->timestamp('updated_at')->nullable()->useCurrentOnUpdate();
        });

        SqlCheck::many('member_settings', [
            'chk_member_one'  => 'id = 1',
            'chk_member_min'  => 'min_transaksi > 0',
            'chk_member_disc' => 'discount_percent BETWEEN 0 AND 100',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
