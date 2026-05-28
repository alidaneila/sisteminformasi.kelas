<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $nim  = Auth::user()->nim;
        $user = Auth::user();

        // ── Task Stats ─────────────────────────────────────
        $allTasks = Task::forUser($nim)->get();
        $taskStats = [
            'total'     => $allTasks->count(),
            'completed' => $allTasks->where('completed', true)->count(),
            'pending'   => $allTasks->where('completed', false)->count(),
            'overdue'   => $allTasks->where('completed', false)
                                    ->filter(fn($t) => $t->deadline->isPast())->count(),
        ];

        // ── Task mendekati deadline (7 hari ke depan, belum selesai) ──
        $upcomingTasks = Task::forUser($nim)
            ->pending()
            ->whereDate('deadline', '>=', today())
            ->whereDate('deadline', '<=', today()->addDays(7))
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // ── Jadwal hari ini ────────────────────────────────
        $hariIni = [
            0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu',
            4 => 'Kamis',  5 => 'Jumat', 6 => 'Sabtu',
        ][now()->dayOfWeek];

        $jadwalHariIni = DB::table('jadwal_kuliah')
            ->where('hari', $hariIni)
            ->orderBy('jam')
            ->get();

        // ── Pengumuman terbaru ─────────────────────────────
        $pengumuman = DB::table('pengumuman')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('dashboard', compact(
            'user', 'taskStats', 'upcomingTasks', 'jadwalHariIni', 'pengumuman'
        ));
    }
}
