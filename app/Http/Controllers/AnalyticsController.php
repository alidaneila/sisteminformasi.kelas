<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Task;
use App\Models\StudyPerformance;
use Carbon\Carbon;

class AnalyticsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $nim  = $user->nim;

        // ── Task Stats ──────────────────────────────────────────────
        $taskStats = $user->taskStats();

        // Tugas per prioritas
        $tasksByPriority = Task::forUser($nim)
            ->select('priority', DB::raw('count(*) as total'), DB::raw('sum(completed) as selesai'))
            ->groupBy('priority')
            ->get()
            ->keyBy('priority');

        // Aktivitas 7 hari terakhir (task diselesaikan per hari)
        $last7 = collect(range(6, 0))->map(function ($daysAgo) use ($nim) {
            $date = Carbon::today()->subDays($daysAgo);
            return [
                'label'   => $date->isoFormat('D MMM'),
                'selesai' => Task::forUser($nim)
                    ->where('completed', true)
                    ->whereDate('completed_at', $date)
                    ->count(),
                'dibuat' => Task::forUser($nim)
                    ->whereDate('created_at', $date)
                    ->count(),
            ];
        });

        // Deadline terdekat (7 hari ke depan, belum selesai)
        $upcomingDeadlines = Task::forUser($nim)
            ->pending()
            ->whereBetween('deadline', [Carbon::today(), Carbon::today()->addDays(7)])
            ->orderBy('deadline')
            ->take(5)
            ->get();

        // Study Performance terbaru
        $latestPerformance = StudyPerformance::forUser($nim)->latest('semester')->first();

        // Pengumuman terbaru
        $pengumuman = DB::table('pengumuman')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        // Total pengumuman
        $totalPengumuman = DB::table('pengumuman')->count();

        // Jadwal hari ini
        $hariIni = Carbon::now()->locale('id')->isoFormat('dddd'); // Senin, Selasa, dst
        $jadwalHariIni = DB::table('jadwal_kuliah')
            ->where('hari', $hariIni)
            ->orderBy('jam')
            ->get();

        return view('analytics.index', compact(
            'user', 'taskStats', 'tasksByPriority',
            'last7', 'upcomingDeadlines', 'latestPerformance',
            'pengumuman', 'totalPengumuman', 'jadwalHariIni'
        ));
    }
}