<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── USERS ──────────────────────────────────────────────
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();
            $table->string('name', 100);
            $table->string('email', 100)->nullable();
            $table->string('phone', 20)->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_picture', 255)->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });

        // ── TASKS ──────────────────────────────────────────────
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('user_nim', 20);
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->date('deadline');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');
            $table->boolean('completed')->default(false);
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();

            $table->foreign('user_nim')->references('nim')->on('users')->onDelete('cascade');
            $table->index('user_nim');
            $table->index('deadline');
            $table->index('completed');
        });

        // ── JADWAL KULIAH ──────────────────────────────────────
        Schema::create('jadwal_kuliah', function (Blueprint $table) {
            $table->id();
            $table->enum('hari', ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])->nullable();
            $table->string('jam', 20)->nullable();
            $table->string('mata_kuliah', 100)->nullable();
            $table->string('dosen', 100)->nullable();
            $table->string('ruang', 50)->nullable();
        });

        // ── PENGUMUMAN ─────────────────────────────────────────
        Schema::create('pengumuman', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 255)->nullable();
            $table->text('isi')->nullable();
            $table->timestamps();
        });

        // ── PESAN KONTAK ───────────────────────────────────────
        Schema::create('pesan_kontak', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100)->nullable();
            $table->string('email', 100)->nullable();
            $table->text('pesan')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        // ── ANGGOTA KELAS ──────────────────────────────────────
        Schema::create('anggota_kelas', function (Blueprint $table) {
            $table->id();
            $table->string('nim', 20)->unique();
            $table->string('nama', 100);
            $table->string('email', 100)->nullable();
            $table->string('foto', 255)->nullable();
        });

        // ── SESSION (jika pakai database driver) ───────────────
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
        Schema::dropIfExists('anggota_kelas');
        Schema::dropIfExists('pesan_kontak');
        Schema::dropIfExists('pengumuman');
        Schema::dropIfExists('jadwal_kuliah');
        Schema::dropIfExists('tasks');
        Schema::dropIfExists('users');
    }
};
