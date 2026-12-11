<?php

use App\Support\SqlCheck;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->string('budget_number', 30)->unique();
            $table->string('title', 150);
            $table->date('period_start');
            $table->date('period_end');
            $table->string('status', 10)->default('DRAFT');
            $table->decimal('total_estimate', 15, 2)->nullable();
            $table->dateTime('finalized_at')->nullable();
            $table->foreignUuid('finalized_by')->nullable()->constrained('users');
            $table->foreignUuid('created_by')->constrained('users');
            $table->timestamps();
            $table->index(['status', 'period_start']);
        });

        SqlCheck::many('budgets', [
            'chk_budget_status' => "status IN ('DRAFT', 'FINAL', 'DIBATALKAN')",
            'chk_budget_period' => 'period_end >= period_start',
            'chk_budget_total'  => 'total_estimate >= 0',
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};
