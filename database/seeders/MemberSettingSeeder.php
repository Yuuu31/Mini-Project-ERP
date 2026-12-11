<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MemberSettingSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('member_settings')->updateOrInsert(
            ['id' => 1],
            [
                'min_transaksi' => 3,
                'discount_percent' => 5.00,
                'is_discount_active' => true,
                'updated_at' => now(),
            ]
        );
    }
}
