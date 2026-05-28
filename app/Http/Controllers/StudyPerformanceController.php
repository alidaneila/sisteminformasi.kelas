<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\StudyPerformance;

class StudyPerformanceController extends Controller
{
    public function index()
    {
        $nim   = Auth::user()->nim;
        $data  = StudyPerformance::forUser($nim)->get();

        // Statistik
        $stats = [
            'ipk_tertinggi'   => $data->max('ipk') ?? 0,
            'ipk_terendah'    => $data->min('ipk') ?? 0,
            'ips_tertinggi'   => $data->max('ips') ?? 0,
            'semester_terbaik'=> $data->sortByDesc('ips')->first()?->semester ?? '-',
            'ipk_terakhir'    => $data->last()?->ipk ?? 0,
            'total_semester'  => $data->count(),
            'tren'            => $this->hitungTren($data),
        ];

        return view('study-performance.index', compact('data', 'stats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester' => 'required|integer|min:1|max:14',
            'ips'      => 'required|numeric|min:0|max:4.00',
            'ipk'      => 'required|numeric|min:0|max:4.00',
            'sks'      => 'nullable|integer|min:0|max:30',
            'catatan'  => 'nullable|string|max:500',
        ], [
            'semester.required' => 'Semester wajib diisi.',
            'ips.required'      => 'IPS wajib diisi.',
            'ips.max'           => 'IPS maksimal 4.00.',
            'ipk.required'      => 'IPK wajib diisi.',
            'ipk.max'           => 'IPK maksimal 4.00.',
        ]);

        $nim = Auth::user()->nim;

        // Cek duplikat semester
        $exists = StudyPerformance::where('user_nim', $nim)
            ->where('semester', $request->semester)
            ->exists();

        if ($exists) {
            return back()->withErrors(['semester' => 'Data semester ' . $request->semester . ' sudah ada. Gunakan Edit untuk mengubahnya.'])->withInput();
        }

        StudyPerformance::create([
            'user_nim' => $nim,
            'semester' => $request->semester,
            'ips'      => $request->ips,
            'ipk'      => $request->ipk,
            'sks'      => $request->sks,
            'catatan'  => $request->catatan,
        ]);

        return back()->with('success', 'Data semester ' . $request->semester . ' berhasil ditambahkan!');
    }

    public function update(Request $request, StudyPerformance $studyPerformance)
    {
        // Pastikan data milik user yang sedang login
        if ($studyPerformance->user_nim !== Auth::user()->nim) {
            abort(403);
        }

        $request->validate([
            'ips'     => 'required|numeric|min:0|max:4.00',
            'ipk'     => 'required|numeric|min:0|max:4.00',
            'sks'     => 'nullable|integer|min:0|max:30',
            'catatan' => 'nullable|string|max:500',
        ]);

        $studyPerformance->update($request->only('ips', 'ipk', 'sks', 'catatan'));

        return back()->with('success', 'Data semester ' . $studyPerformance->semester . ' berhasil diperbarui!');
    }

    public function destroy(StudyPerformance $studyPerformance)
    {
        if ($studyPerformance->user_nim !== Auth::user()->nim) {
            abort(403);
        }

        $sem = $studyPerformance->semester;
        $studyPerformance->delete();

        return back()->with('success', 'Data semester ' . $sem . ' berhasil dihapus.');
    }

    private function hitungTren($data): string
    {
        if ($data->count() < 2) return 'neutral';
        $last  = $data->last()->ipk;
        $prev  = $data->reverse()->skip(1)->first()->ipk;
        if ($last > $prev)  return 'naik';
        if ($last < $prev)  return 'turun';
        return 'stabil';
    }
}