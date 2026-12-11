<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

/**
 * Usable Function untuk Check Constraint di semua Database/Migration.
 * Dipanggil dari modul mana pun.
 */

class SqlCheck {

//Tambah satu Check constraint
public static function add(string $table, string $name, string $expression): void
{
    if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement("ALTER TABLE `{$table}` ADD CONSTRAINT `{$name}` CHECK ({$expression})");

}

// Tambah banyak CHECK sekaligus untuk satu tabel: ['nama' => 'ekspresi', ...]
    public static function many(string $table, array $checks): void
    {
        foreach ($checks as $name => $expression) {
            self::add($table, $name, $expression);
        }
    }

    // fungsi untuk check add_diretur_to_transaction_status
    public static function mysqlOnly(callable $callback): void
    {
        if(DB::getDriverName() !== 'mysql') {
            return;
        }
        $callback();
    }
};
