<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('telefon');                       // encrypted cast
            $table->string('telefon_hash', 64)->unique();  // keyed hash, used to find a user by phone
            $table->string('ic', 12)->nullable()->unique(); // optional, added later in the profile
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->unsignedSmallInteger('umur')->nullable();
            $table->text('alamat')->nullable();            // encrypted cast
            $table->string('role', 20)->default('student')->index();
            $table->string('status', 20)->default('aktif'); // menunggu, aktif, cuti, tidak_aktif, tamat, ditolak
            $table->unsignedTinyInteger('failed_login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->boolean('must_change_password')->default(false);
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
    }
};