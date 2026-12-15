<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('role', 20);
            $table->timestamps();
            $table->unique(['user_id', 'role']);
        });

        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kelas', 100);
            $table->string('level')->nullable();
            $table->string('jadual')->nullable();
            $table->json('sessions')->nullable();
            $table->decimal('yuran', 10, 2)->default(0);
            $table->foreignId('guru_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('kapasiti')->default(20);
            $table->string('status', 20)->default('aktif');
            $table->timestamps();
        });

        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('kelas_id')->nullable()->constrained('classes')->nullOnDelete();
            $table->string('tarikh_daftar', 10)->nullable();
            $table->timestamps();
        });

        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('kepakaran')->nullable();
            $table->timestamps();
        });

        Schema::create('attendance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('kelas_id')->constrained('classes')->cascadeOnDelete();
            $table->string('tarikh', 10);
            $table->string('status', 20); // Hadir, Tidak Hadir, Lewat, Sakit, Cuti
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'kelas_id', 'tarikh']);
        });

        Schema::create('exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kelas_id')->constrained('classes')->cascadeOnDelete();
            $table->string('subject');
            $table->string('tarikh_exam', 10);
            $table->unsignedTinyInteger('semester')->nullable();
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->boolean('released')->default(false);
            $table->timestamps();
        });

        Schema::create('results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->unsignedTinyInteger('markah');
            $table->string('gred', 3);
            $table->string('status', 10);
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'exam_id']);
        });

        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('jumlah', 10, 2);
            $table->string('status', 20)->default('Belum Bayar');
            $table->string('tarikh', 10);
            $table->string('tarikh_bayar', 10)->nullable();
            $table->string('bulan', 20)->nullable();
            $table->unsignedSmallInteger('tahun')->nullable();
            $table->string('cara_bayar', 30)->nullable();
            $table->string('no_resit', 50)->nullable();
            $table->boolean('document_confirmed')->default(false);
            $table->timestamps();
            $table->index(['student_id', 'bulan', 'tahun']);
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['settings', 'fees', 'results', 'exams', 'attendance', 'teachers', 'students', 'classes', 'user_roles'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};