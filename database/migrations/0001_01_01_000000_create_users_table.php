<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Support\SqlCheck;

return new class extends Migration
{
    public function up(): void
    {
        // Tabel users sesuai acuan client (id UUID, kolom "nama", dst.)
        Schema::create('users', function (Blueprint $table) {
            $table->uuid('id')->primary();                       // CHAR(36)
            $table->string('nama', 100);
            $table->enum('role', ['OWNER', 'MEMBER']);
            $table->text('alamat')->nullable();
            $table->boolean('is_member')->default(false);
            $table->string('email', 120)->nullable()->unique();
            $table->string('password_hash', 255)->nullable();    // NULL untuk pelanggan yang tidak login
            $table->string('no_hp', 30)->nullable()->index();
            $table->boolean('is_active')->default(true);
            $table->dateTime('member_since')->nullable();
            $table->unsignedInteger('total_transaksi')->default(0);
            $table->rememberToken();                              // dipakai fitur "ingat saya" bawaan Laravel
            $table->timestamps();
        });

        // Bawaan Laravel, dipertahankan
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // Bawaan Laravel (session driver "database"). user_id disesuaikan menjadi UUID.
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignUuid('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        SqlCheck::many('users', [
            'chk_users_member_email'   => 'is_member = 0 OR email IS NOT NULL',
            'chk_users_owner_password' => "role = 'MEMBER' OR password_hash IS NOT NULL",
        ]);

    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};
