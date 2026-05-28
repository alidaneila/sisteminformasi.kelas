@extends('layouts.app')
@section('title', 'Analytics Dashboard - SIMA 2024D')

@push('styles')
<style>
/* ── Analytics Dashboard ───────────────────────────────────── */
.analytics-wrap { padding: 1.5rem 0; }

.stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.stat-card {
  background: var(--card-bg, #fff);
  border-radius: 14px;
  padding: 1.2rem 1rem;
  display: flex;
  align-items: center;
  gap: .9rem;
  box-shadow: 0 2px 10px rgba(0,0,0,.07);
  transition: transform .2s, box-shadow .2s;
}
.stat-card:hover { transform: translateY(-3px); box-shadow: 0 6px 18px rgba(0,0,0,.12); }

.stat-icon {
  width: 48px; height: 48px; border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.4rem; flex-shrink: 0;
}
.stat-icon.blue   { background: #dbeafe; }
.stat-icon.green  { background: #dcfce7; }
.stat-icon.amber  { background: #fef3c7; }
.stat-icon.red    { background: #fee2e2; }
.stat-icon.purple { background: #ede9fe; }
.stat-icon.teal   { background: #ccfbf1; }

.stat-value { font-size: 1.7rem; font-weight: 700; line-height: 1; }
.stat-label { font-size: .78rem; color: #6b7280; margin-top: .2rem; }

.chart-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
  margin-bottom: 1rem;
}
@media (max-width: 768px) { .chart-row { grid-template-columns: 1fr; } }

.chart-card {
  background: var(--card-bg, #fff);
  border-radius: 14px;
  padding: 1.2rem;
  box-shadow: 0 2px 10px rgba(0,0,0,.07);
}
.chart-card h3 { font-size: .95rem; font-weight: 600; margin-bottom: 1rem; color: #374151; }

.bottom-row {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 1rem;
}
@media (max-width: 900px) { .bottom-row { grid-template-columns: 1fr 1fr; } }
@media (max-width: 600px) { .bottom-row { grid-template-columns: 1fr; } }

.info-card {
  background: var(--card-bg, #fff);
  border-radius: 14px;
  padding: 1.2rem;
  box-shadow: 0 2px 10px rgba(0,0,0,.07);
}
.info-card h3 { font-size: .9rem; font-weight: 600; margin-bottom: .8rem; display:flex; align-items:center; gap:.4rem; }

.deadline-item {
  display: flex; align-items: flex-start; gap: .6rem;
  padding: .55rem 0; border-bottom: 1px solid #f3f4f6; font-size: .82rem;
}
.deadline-item:last-child { border-bottom: none; }
.deadline-dot { width: 8px; height: 8px; border-radius: 50%; margin-top: 5px; flex-shrink: 0; }

.badge-sm {
  display: inline-block; padding: .15rem .5rem; border-radius: 20px;
  font-size: .68rem; font-weight: 600;
}
.badge-danger  { background: #fee2e2; color: #991b1b; }
.badge-warning { background: #fef3c7; color: #92400e; }
.badge-success { background: #dcfce7; color: #166534; }
.badge-info    { background: #dbeafe; color: #1e40af; }

.pengumuman-item { padding: .6rem 0; border-bottom: 1px solid #f3f4f6; font-size: .82rem; }
.pengumuman-item:last-child { border-bottom: none; }
.pengumuman-item .p-title { font-weight: 600; margin-bottom: .2rem; }
.pengumuman-item .p-time  { font-size: .72rem; color: #9ca3af; }

.jadwal-item { display: flex; gap: .7rem; padding: .55rem 0; border-bottom: 1px solid #f3f4f6; font-size: .82rem; }
.jadwal-item:last-child { border-bottom: none; }
.jadwal-jam { color: #3b82f6; font-weight: 600; min-width: 80px; font-size: .78rem; }

.empty-state { text-align: center; color: #9ca3af; padding: 1.5rem 0; font-size: .82rem; }

/* Dark mode */
.dark-mode .stat-card,
.dark-mode .chart-card,
.dark-mode .info-card { background: #1f2937; box-shadow: 0 2px 10px rgba(0,0,0,.3); }
.dark-mode .stat-label,
.dark-mode .chart-card h3,
.dark-mode .info-card h3 { color: #d1d5db; }
.dark-mode .stat-value { color: #f9fafb; }
.dark-mode .deadline-item,
.dark-mode .pengumuman-item,
.dark-mode .jadwal-item { border-color: #374151; }
.dark-mode .deadline-item,
.dark-mode .pengumuman-item .p-title { color: #e5e7eb; }
</style>
@endpush

@section('content')
<main class="container analytics-wrap">

  {{-- Header --}}
  <div style="margin-bottom:1.2rem;">
    <h2 style="font-size:1.3rem;font-weight:700;margin:0;"> Analytics Dashboard</h2>
    <p style="font-size:.85rem;color:#6b7280;margin:.2rem 0 0;">Ringkasan akademik {{ $user->name }} · {{ now()->isoFormat('dddd, D MMMM Y') }}</p>
  </div>

  {{-- Stat Cards --}}
  <div class="stat-grid">
    <div class="stat-card">
      <div class="stat-icon blue"></div>
      <div>
        <div class="stat-value">{{ $taskStats['total'] }}</div>
        <div class="stat-label">Total Tugas</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon green"></div>
      <div>
        <div class="stat-value">{{ $taskStats['completed'] }}</div>
        <div class="stat-label">Selesai</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon amber"></div>
      <div>
        <div class="stat-value">{{ $taskStats['pending'] }}</div>
        <div class="stat-label">Belum Selesai</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon red"></div>
      <div>
        <div class="stat-value">{{ $taskStats['overdue'] }}</div>
        <div class="stat-label">Terlambat</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon purple"></div>
      <div>
        <div class="stat-value">{{ $totalPengumuman }}</div>
        <div class="stat-label">Pengumuman</div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon teal"></div>
      <div>
        <div class="stat-value">{{ $latestPerformance ? number_format($latestPerformance->ipk, 2) : '-' }}</div>
        <div class="stat-label">IPK Terakhir</div>
      </div>
    </div>
  </div>

  {{-- Charts Row --}}
  <div class="chart-row">
    {{-- Donut: Status Tugas --}}
    <div class="chart-card">
      <h3> Status Tugas</h3>
      <canvas id="chartStatus" height="200"></canvas>
    </div>
    {{-- Bar: Aktivitas 7 Hari --}}
    <div class="chart-card">
      <h3> Aktivitas 7 Hari Terakhir</h3>
      <canvas id="chartAktivitas" height="200"></canvas>
    </div>
  </div>

  {{-- Priority Chart --}}
  <div style="margin-bottom:1rem;">
    <div class="chart-card">
      <h3> Tugas per Prioritas</h3>
      <canvas id="chartPriority" height="100"></canvas>
    </div>
  </div>

  {{-- Bottom Info Row --}}
  <div class="bottom-row">

    {{-- Deadline Terdekat --}}
    <div class="info-card">
      <h3> Deadline Terdekat</h3>
      @forelse($upcomingDeadlines as $task)
        @php $diff = now()->diffInDays($task->deadline, false); @endphp
        <div class="deadline-item">
          <div class="deadline-dot" style="background:{{ $diff == 0 ? '#ef4444' : ($diff == 1 ? '#f59e0b' : '#3b82f6') }}"></div>
          <div style="flex:1">
            <div style="font-weight:600;">{{ Str::limit($task->title, 30) }}</div>
            <div style="color:#9ca3af;font-size:.72rem;">
              {{ $task->deadline->format('d M Y') }}
              @if($diff == 0) <span class="badge-sm badge-danger">Hari ini!</span>
              @elseif($diff == 1) <span class="badge-sm badge-warning">Besok</span>
              @else <span style="color:#6b7280">{{ $diff }} hari lagi</span>
              @endif
            </div>
          </div>
          <span class="badge-sm {{ $task->priority === 'high' ? 'badge-danger' : ($task->priority === 'medium' ? 'badge-warning' : 'badge-success') }}">
            {{ ucfirst($task->priority) }}
          </span>
        </div>
      @empty
        <div class="empty-state"> Tidak ada deadline<br>dalam 7 hari ke depan</div>
      @endforelse
      <div style="margin-top:.8rem;">
        <a href="{{ route('tasks.index') }}" style="font-size:.8rem;color:#3b82f6;text-decoration:none;">Lihat semua tugas →</a>
      </div>
    </div>

    {{-- Pengumuman Terbaru --}}
    <div class="info-card">
      <h3> Pengumuman Terbaru</h3>
      @forelse($pengumuman as $p)
        <div class="pengumuman-item">
          <div class="p-title">{{ Str::limit($p->judul, 40) }}</div>
          <div style="color:#6b7280;font-size:.78rem;">{{ Str::limit($p->isi, 60) }}</div>
          <div class="p-time">{{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}</div>
        </div>
      @empty
        <div class="empty-state">Belum ada pengumuman</div>
      @endforelse
      <div style="margin-top:.8rem;">
        <a href="{{ route('pengumuman') }}" style="font-size:.8rem;color:#3b82f6;text-decoration:none;">Lihat semua →</a>
      </div>
    </div>

    {{-- Jadwal Hari Ini --}}
    <div class="info-card">
      <h3> Jadwal Hari Ini</h3>
      @forelse($jadwalHariIni as $j)
        <div class="jadwal-item">
          <div class="jadwal-jam">{{ $j->jam }}</div>
          <div>
            <div style="font-weight:600;">{{ $j->mata_kuliah }}</div>
            <div style="color:#9ca3af;font-size:.72rem;">{{ $j->dosen }} · {{ $j->ruang }}</div>
          </div>
        </div>
      @empty
        <div class="empty-state"> Tidak ada jadwal<br>hari ini</div>
      @endforelse
      <div style="margin-top:.8rem;">
        <a href="{{ route('jadwal') }}" style="font-size:.8rem;color:#3b82f6;text-decoration:none;">Lihat jadwal →</a>
      </div>
    </div>

  </div>{{-- end bottom-row --}}

</main>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const isDark = document.body.classList.contains('dark-mode');
const textColor = isDark ? '#d1d5db' : '#374151';
const gridColor = isDark ? '#374151' : '#f3f4f6';

Chart.defaults.color = textColor;
Chart.defaults.font.family = 'inherit';

// 1. Donut: Status Tugas
new Chart(document.getElementById('chartStatus'), {
  type: 'doughnut',
  data: {
    labels: ['Selesai', 'Belum Selesai', 'Terlambat'],
    datasets: [{
      data: [{{ $taskStats['completed'] }}, {{ $taskStats['pending'] - $taskStats['overdue'] }}, {{ $taskStats['overdue'] }}],
      backgroundColor: ['#10b981', '#f59e0b', '#ef4444'],
      borderWidth: 0,
    }]
  },
  options: {
    responsive: true,
    cutout: '65%',
    plugins: {
      legend: { position: 'bottom', labels: { padding: 16, boxWidth: 12 } },
    }
  }
});

// 2. Bar: Aktivitas 7 Hari
const last7 = @json($last7);
new Chart(document.getElementById('chartAktivitas'), {
  type: 'bar',
  data: {
    labels: last7.map(d => d.label),
    datasets: [
      {
        label: 'Selesai',
        data: last7.map(d => d.selesai),
        backgroundColor: '#10b981',
        borderRadius: 6,
      },
      {
        label: 'Dibuat',
        data: last7.map(d => d.dibuat),
        backgroundColor: '#3b82f6',
        borderRadius: 6,
      },
    ]
  },
  options: {
    responsive: true,
    scales: {
      x: { grid: { color: gridColor } },
      y: { beginAtZero: true, grid: { color: gridColor }, ticks: { stepSize: 1 } }
    },
    plugins: { legend: { position: 'bottom', labels: { padding: 16, boxWidth: 12 } } }
  }
});

// 3. Horizontal Bar: Priority
const priority = @json($tasksByPriority);
new Chart(document.getElementById('chartPriority'), {
  type: 'bar',
  data: {
    labels: ['Tinggi (High)', 'Sedang (Medium)', 'Rendah (Low)'],
    datasets: [
      {
        label: 'Selesai',
        data: [
          priority.high?.selesai  ?? 0,
          priority.medium?.selesai ?? 0,
          priority.low?.selesai   ?? 0,
        ],
        backgroundColor: '#10b981', borderRadius: 6,
      },
      {
        label: 'Belum',
        data: [
          (priority.high?.total  ?? 0) - (priority.high?.selesai  ?? 0),
          (priority.medium?.total ?? 0) - (priority.medium?.selesai ?? 0),
          (priority.low?.total   ?? 0) - (priority.low?.selesai   ?? 0),
        ],
        backgroundColor: '#f59e0b', borderRadius: 6,
      },
    ]
  },
  options: {
    indexAxis: 'y',
    responsive: true,
    scales: {
      x: { stacked: true, beginAtZero: true, grid: { color: gridColor }, ticks: { stepSize: 1 } },
      y: { stacked: true, grid: { display: false } }
    },
    plugins: { legend: { position: 'bottom', labels: { padding: 16, boxWidth: 12 } } }
  }
});
</script>
@endpush