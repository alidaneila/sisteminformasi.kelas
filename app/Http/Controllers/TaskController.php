<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $nim = Auth::user()->nim;

        $pendingTasks   = Task::forUser($nim)->pending()->orderBy('deadline')->get();
        $completedTasks = Task::forUser($nim)->completed()->orderByDesc('completed_at')->get();

        $allTasks = Task::forUser($nim)->get();
        $stats = [
            'total'     => $allTasks->count(),
            'pending'   => $allTasks->where('completed', false)->count(),
            'completed' => $allTasks->where('completed', true)->count(),
            'urgent'    => $allTasks->where('completed', false)
                                    ->filter(fn($t) => !$t->deadline->isPast()
                                        && $t->deadline->diffInDays(now()) <= 3)->count(),
        ];

        return view('tasks.index', compact('pendingTasks', 'completedTasks', 'stats'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline'    => 'required|date|after_or_equal:today',
            'priority'    => 'required|in:low,medium,high',
        ], [
            'title.required'          => 'Judul task wajib diisi.',
            'deadline.required'       => 'Deadline wajib diisi.',
            'deadline.after_or_equal' => 'Deadline tidak boleh di masa lalu.',
        ]);

        $validated['user_nim'] = Auth::user()->nim;
        Task::create($validated);

        return redirect()->route('tasks.index')->with('success', '✅ Tugas berhasil ditambahkan!');
    }

    public function update(Request $request, Task $task)
    {
        $this->authorizeTask($task);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string',
            'deadline'    => 'required|date',
            'priority'    => 'required|in:low,medium,high',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', '✅ Tugas berhasil diperbarui!');
    }

    public function destroy(Task $task)
    {
        $this->authorizeTask($task);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', '🗑️ Tugas berhasil dihapus.');
    }

    public function toggle(Task $task)
    {
        $this->authorizeTask($task);

        $task->completed    = !$task->completed;
        $task->completed_at = $task->completed ? now() : null;
        $task->save();

        $msg = $task->completed ? '✅ Tugas ditandai selesai!' : '↩️ Tugas dibuka kembali.';
        return redirect()->route('tasks.index')->with('success', $msg);
    }

    private function authorizeTask(Task $task)
    {
        if ($task->user_nim !== Auth::user()->nim) {
            abort(403, 'Anda tidak memiliki akses ke task ini.');
        }
    }
}
