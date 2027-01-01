<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama'          => 'Owner Toko',
            'role'          => 'OWNER',
            'email'         => 'iniownertoko1@gmail.com',
            'password_hash' => 'iniAdalahAkunOwner1!',
        ]);

        $this->call(MemberSettingSeeder::class);

    }
}
//email=budi@test.id&password=Rahasia123!
