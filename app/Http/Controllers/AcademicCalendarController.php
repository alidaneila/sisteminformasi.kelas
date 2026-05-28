<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\AcademicEvent;
use App\Models\Task;
use Carbon\Carbon;

class AcademicCalendarController extends Controller
{
    public function index()
    {
        return view('calendar.index');
    }

    // Endpoint JSON untuk FullCalendar
    public function events(Request $request)
    {
        $nim    = Auth::user()->nim;
        $start  = $request->get('start') ? Carbon::parse($request->get('start')) : Carbon::now()->startOfMonth();
        $end    = $request->get('end')   ? Carbon::parse($request->get('end'))   : Carbon::now()->endOfMonth();
        $cat    = $request->get('category'); // filter opsional

        $events = collect();

        // 1. Academic Events (custom + global)
        $evQuery = AcademicEvent::where(function ($q) use ($nim) {
            $q->where('user_nim', $nim)->orWhere('is_global', true);
        })->whereBetween('start_date', [$start, $end]);

        if ($cat && $cat !== 'all') {
            $evQuery->where('category', $cat);
        }

        $evQuery->get()->each(function ($ev) use ($events, $nim) {
            $events->push($ev->toCalendarEvent($nim));
        });

        // 2. Tasks sebagai event (deadline)
        if (!$cat || $cat === 'tugas' || $cat === 'all') {
            Task::forUser($nim)
                ->whereBetween('deadline', [$start, $end])
                ->get()
                ->each(function ($task) use ($events) {
                    $events->push([
                        'id'              => 'task-' . $task->id,
                        'title'           => $task->title,
                        'start'           => $task->deadline->format('Y-m-d'),
                        'backgroundColor' => $task->completed ? '#10b981' : ($task->is_overdue ? '#ef4444' : '#f59e0b'),
                        'borderColor'     => $task->completed ? '#059669' : ($task->is_overdue ? '#dc2626' : '#d97706'),
                        'extendedProps'   => [
                            'description' => $task->description ?? 'Tidak ada deskripsi.',
                            'category'    => 'tugas',
                            'priority'    => $task->priority,
                            'completed'   => $task->completed,
                        ],
                    ]);
                });
        }

        // 3. Jadwal kuliah sebagai event (recurring)
        if (!$cat || $cat === 'jadwal' || $cat === 'all') {
            $jadwal = DB::table('jadwal_kuliah')->get();
            $hariMap = [
                'Senin' => Carbon::MONDAY, 'Selasa' => Carbon::TUESDAY,
                'Rabu'  => Carbon::WEDNESDAY, 'Kamis' => Carbon::THURSDAY,
                'Jumat' => Carbon::FRIDAY, 'Sabtu' => Carbon::SATURDAY,
                'Minggu'=> Carbon::SUNDAY,
            ];
            $jadwal->each(function ($j) use ($events, $start, $end, $hariMap) {
                if (!isset($hariMap[$j->hari])) return;
                $dayOfWeek = $hariMap[$j->hari];
                $current   = $start->copy()->next($dayOfWeek);
                if ($start->dayOfWeek === $dayOfWeek) $current = $start->copy();
                while ($current->lte($end)) {
                    [$jamMulai] = explode('-', $j->jam . '-');
                    $events->push([
                        'id'              => 'jadwal-' . $j->id . '-' . $current->format('Ymd'),
                        'title'           => $j->mata_kuliah,
                        'start'           => $current->format('Y-m-d') . 'T' . trim($jamMulai) . ':00',
                        'backgroundColor' => '#3b82f6',
                        'borderColor'     => '#2563eb',
                        'extendedProps'   => [
                            'description' => 'Dosen: ' . $j->dosen . "\nRuang: " . $j->ruang,
                            'category'    => 'jadwal',
                        ],
                    ]);
                    $current->addWeek();
                }
            });
        }

        // 4. Pengumuman sebagai event
        if (!$cat || $cat === 'pengumuman' || $cat === 'all') {
            DB::table('pengumuman')
                ->whereBetween('created_at', [$start, $end])
                ->get()
                ->each(function ($p) use ($events) {
                    $events->push([
                        'id'              => 'pengumuman-' . $p->id,
                        'title'           => $p->judul,
                        'start'           => Carbon::parse($p->created_at)->format('Y-m-d'),
                        'backgroundColor' => '#ef4444',
                        'borderColor'     => '#dc2626',
                        'extendedProps'   => [
                            'description' => $p->isi,
                            'category'    => 'pengumuman',
                        ],
                    ]);
                });
        }

        return response()->json($events->values());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'start_date'  => 'required|date',
            'end_date'    => 'nullable|date|after_or_equal:start_date',
            'start_time'  => 'nullable|date_format:H:i',
            'end_time'    => 'nullable|date_format:H:i',
            'category'    => 'required|in:jadwal,tugas,pengumuman,event,libur',
            'description' => 'nullable|string|max:1000',
        ]);

        AcademicEvent::create([
            'user_nim'    => Auth::user()->nim,
            'title'       => $request->title,
            'description' => $request->description,
            'start_date'  => $request->start_date,
            'end_date'    => $request->end_date,
            'start_time'  => $request->start_time,
            'end_time'    => $request->end_time,
            'category'    => $request->category,
            'is_global'   => false,
        ]);

        return response()->json(['success' => true]);
    }

    public function destroy(AcademicEvent $academicEvent)
    {
        if ($academicEvent->user_nim !== Auth::user()->nim) {
            abort(403);
        }
        $academicEvent->delete();
        return response()->json(['success' => true]);
    }
}