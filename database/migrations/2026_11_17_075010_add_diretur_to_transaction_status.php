<?php

use Illuminate\Database\Migrations\Migration;
use App\Support\SqlCheck;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        SqlCheck::mysqlOnly(function () {
            DB::statement("
                ALTER TABLE transactions
                MODIFY status ENUM(
                    'SELESAI',
                    'DIBATALKAN',
                    'DIRETUR'
                ) NOT NULL DEFAULT 'SELESAI'
            ");
        });
    }

    public function down(): void
    {
        SqlCheck::mysqlOnly(function () {
            DB::statement("
                UPDATE transactions
                SET status = 'DIBATALKAN'
                WHERE status = 'DIRETUR'
            ");

            DB::statement("
                ALTER TABLE transactions
                MODIFY status ENUM(
                    'SELESAI',
                    'DIBATALKAN'
                ) NOT NULL DEFAULT 'SELESAI'
            ");
        });
    }
};
