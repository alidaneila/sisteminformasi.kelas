<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\StudyPerformanceController;
use App\Http\Controllers\AcademicCalendarController;

// ── AUTH ────────────────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ── PROTECTED ───────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // Halaman-halaman SIMA
    Route::get('/',           [PageController::class, 'home'])->name('home');
    Route::get('/tentang',    [PageController::class, 'tentang'])->name('tentang');
    Route::get('/jadwal',     [PageController::class, 'jadwal'])->name('jadwal');
    Route::post('/jadwal/import', [PageController::class, 'importJadwalCsv'])->name('jadwal.import');
    Route::get('/jadwal/export', [PageController::class, 'exportJadwalCsv'])->name('jadwal.export');
    Route::get('/pengumuman', [PageController::class, 'pengumuman'])->name('pengumuman');
    Route::get('/galeri',     [PageController::class, 'galeri'])->name('galeri');
    Route::post('/galeri',    [PageController::class, 'storeGaleri'])->name('galeri.store');
    Route::delete('/galeri/{id}', [PageController::class, 'destroyGaleri'])->name('galeri.destroy');
    Route::get('/anggota',    [PageController::class, 'anggota'])->name('anggota');
    Route::get('/kontak',     [PageController::class, 'kontak'])->name('kontak');
    Route::post('/kontak',    [PageController::class, 'kontakStore'])->name('kontak.store');

    // Profil
    Route::get('/profile',          [ProfileController::class, 'show'])->name('profile');
    Route::put('/profile',          [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::post('/profile/photo',   [ProfileController::class, 'updatePhoto'])->name('profile.photo');

    // My Task List
    Route::get('/tasks',                 [TaskController::class, 'index'])->name('tasks.index');
    Route::post('/tasks',                [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}',          [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{task}',       [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

    // ── ANALYTICS DASHBOARD ─────────────────────────────────────────
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');

    // ── STUDY PERFORMANCE ───────────────────────────────────────────
    Route::get('/study-performance',                          [StudyPerformanceController::class, 'index'])->name('study-performance.index');
    Route::post('/study-performance',                         [StudyPerformanceController::class, 'store'])->name('study-performance.store');
    Route::put('/study-performance/{studyPerformance}',       [StudyPerformanceController::class, 'update'])->name('study-performance.update');
    Route::delete('/study-performance/{studyPerformance}',    [StudyPerformanceController::class, 'destroy'])->name('study-performance.destroy');

    // ── KALENDER AKADEMIK ───────────────────────────────────────────
    Route::get('/calendar',        [AcademicCalendarController::class, 'index'])->name('calendar.index');
    Route::get('/calendar/events', [AcademicCalendarController::class, 'events'])->name('calendar.events');
    Route::post('/calendar',       [AcademicCalendarController::class, 'store'])->name('calendar.store');
    Route::delete('/calendar/{academicEvent}', [AcademicCalendarController::class, 'destroy'])->name('calendar.destroy');

});