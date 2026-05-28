@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="py-2">

    {{-- ─── SELAMAT DATANG ──────────────────────────────── --}}
    <div class="card border-0 shadow-sm mb-4 hover-lift fade-in" style="border-radius:16px; background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color:#fff;">
        <div class="card-body p-4 d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width:60px;height:60px;font-size:1.8rem; backdrop-filter: blur(5px);">
                @if($user->profile_picture)
                    <img id="dashboardAvatarImg" src="{{ asset('uploads/' . $user->profile_picture) }}"
                         class="rounded-circle" style="width:60px;height:60px;object-fit:cover;">
                @else
                    <i class="bi bi-person-fill"></i>
                @endif
            </div>
            <div>
                <div class="fw-bold fs-4">Selamat datang, {{ $user->name }}!</div>
                <div class="opacity-75 small mt-1">NIM: {{ $user->nim }} &nbsp;·&nbsp; <i class="bi bi-calendar-event"></i> {{ now()->isoFormat('dddd, D MMMM Y') }}</div>
            </div>
        </div>
    </div>

    {{-- ─── TASK STATS ──────────────────────────────────── --}}
    <div class="row g-4 mb-4">
        @php
            $cards = [
                ['label'=>'Total Task',     'value'=>$taskStats['total'],     'icon'=>'bi-list-task',       'color'=>'primary'],
                ['label'=>'Belum Selesai',  'value'=>$taskStats['pending'],   'icon'=>'bi-hourglass-split', 'color'=>'warning'],
                ['label'=>'Selesai',        'value'=>$taskStats['completed'], 'icon'=>'bi-check2-all',      'color'=>'success'],
                ['label'=>'Terlambat',      'value'=>$taskStats['overdue'],   'icon'=>'bi-exclamation-circle','color'=>'danger'],
            ];
        @endphp
        @foreach($cards as $idx => $card)
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm h-100 hover-lift fade-in delay-{{ $idx % 2 == 0 ? '1' : '2' }}" style="border-radius:16px;">
                <div class="card-body p-4 d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-{{ $card['color'] }}-soft d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:50px;height:50px;font-size:1.5rem;">
                        <i class="bi {{ $card['icon'] }}"></i>
                    </div>
                    <div>
                        <div class="fw-bold fs-3 lh-1 text-primary">{{ $card['value'] }}</div>
                        <div class="text-secondary small mt-1 fw-medium">{{ $card['label'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <div class="row g-4">

        {{-- ─── TASK MENDEKATI DEADLINE ─────────────────── --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 hover-lift fade-in delay-1" style="border-radius:16px;">
                <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <strong class="fs-5"><i class="bi bi-alarm me-2 text-warning"></i>Mendekati Deadline</strong>
                    <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat Semua</a>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    @forelse($upcomingTasks as $task)
                        <div class="d-flex align-items-start gap-3 py-3 border-bottom border-light">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $task->title }}</div>
                                <div class="text-secondary mt-1" style="font-size:0.85rem;">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $task->deadline->format('d M Y') }}
                                    @php $diff = now()->diffInDays($task->deadline, false) @endphp
                                    @if($diff == 0)
                                        <span class="badge bg-danger-soft ms-2">Hari ini!</span>
                                    @elseif($diff == 1)
                                        <span class="badge bg-warning-soft ms-2">Besok</span>
                                    @else
                                        <span class="text-secondary ms-2">{{ $diff }} hari lagi</span>
                                    @endif
                                </div>
                            </div>
                            <span class="badge bg-{{ $task->priority_badge }}-soft badge-modern">
                                {{ ucfirst($task->priority) }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center text-secondary py-5">
                            <i class="bi bi-check-circle fs-1 d-block mb-3 text-success opacity-75"></i>
                            <div class="fw-medium">Semua tugas aman!</div>
                            <div class="small">Tidak ada task yang mendekati deadline.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ─── JADWAL HARI INI ─────────────────────────── --}}
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100 hover-lift fade-in delay-2" style="border-radius:16px;">
                <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                    <strong class="fs-5"><i class="bi bi-calendar-week me-2 text-primary"></i>
                        Jadwal Hari Ini <span class="text-secondary fw-normal fs-6 ms-1">({{ now()->isoFormat('dddd') }})</span>
                    </strong>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    @forelse($jadwalHariIni as $jadwal)
                        <div class="d-flex align-items-center gap-3 py-3 border-bottom border-light">
                            <div class="bg-primary-soft rounded-3 p-2 text-center" style="min-width:70px;">
                                <div class="fw-bold text-primary small">{{ explode('-', $jadwal->jam)[0] }}</div>
                            </div>
                            <div>
                                <div class="fw-semibold">{{ $jadwal->mata_kuliah }}</div>
                                <div class="text-secondary mt-1" style="font-size:0.85rem;">
                                    <i class="bi bi-person me-1"></i> {{ $jadwal->dosen }} &nbsp;·&nbsp; 
                                    <i class="bi bi-geo-alt me-1"></i> {{ $jadwal->ruang }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-secondary py-5">
                            <i class="bi bi-cup-hot fs-1 d-block mb-3 opacity-50"></i>
                            <div class="fw-medium">Waktunya bersantai!</div>
                            <div class="small">Tidak ada jadwal kuliah hari ini.</div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ─── PENGUMUMAN TERBARU ──────────────────────── --}}
        @if($pengumuman->count() > 0)
        <div class="col-12">
            <div class="card border-0 shadow-sm hover-lift fade-in" style="border-radius:16px;">
                <div class="card-header bg-transparent border-0 pt-4 pb-0 px-4">
                    <strong class="fs-5"><i class="bi bi-megaphone me-2 text-danger"></i>Pengumuman Terbaru</strong>
                </div>
                <div class="card-body px-4 pb-4 mt-2">
                    <div class="row g-4">
                        @foreach($pengumuman as $p)
                        <div class="col-md-4">
                            <div class="border rounded-4 p-4 h-100 position-relative hover-lift" style="background: var(--bg-light); border-color: var(--border) !important;">
                                <div class="fw-semibold mb-2" style="color: var(--text-primary);">{{ $p->judul }}</div>
                                <p class="text-secondary small mb-3 lh-lg">{{ Str::limit($p->isi, 80) }}</p>
                                <div class="text-primary fw-medium" style="font-size:0.8rem;">
                                    <i class="bi bi-clock me-1"></i>
                                    {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
        @endif

    </div>{{-- end row --}}
</div>
@endsection
