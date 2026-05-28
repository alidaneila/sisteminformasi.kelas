<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── STUDY PERFORMANCE ─────────────────────────────────────────
        Schema::create('study_performance', function (Blueprint $table) {
            $table->id();
            $table->string('user_nim', 20);
            $table->integer('semester');
            $table->decimal('ips', 3, 2);   // Indeks Prestasi Semester (0.00–4.00)
            $table->decimal('ipk', 3, 2);   // Indeks Prestasi Kumulatif (0.00–4.00)
            $table->integer('sks')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->unique(['user_nim', 'semester']);
            $table->index('user_nim');
        });

        // ── ACADEMIC EVENTS (Kalender) ─────────────────────────────────
        Schema::create('academic_events', function (Blueprint $table) {
            $table->id();
            $table->string('user_nim', 20)->nullable(); // null = event global/kelas
            $table->string('title', 255);
            $table->text('description')->nullable();
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();
            $table->enum('category', ['jadwal','tugas','pengumuman','event','libur'])->default('event');
            $table->string('color', 20)->nullable(); // hex color override
            $table->boolean('is_global')->default(false); // tampil ke semua user
            $table->timestamps();

            $table->index('start_date');
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academic_events');
        Schema::dropIfExists('study_performance');
    }
};