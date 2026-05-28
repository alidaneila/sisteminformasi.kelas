@extends('layouts.app')
@section('title', 'Study Performance - SIMA 2024D')

@push('styles')
<style>
.sp-wrap { padding: 1.5rem 0; }

.sp-stat-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.sp-stat {
  background: var(--card-bg, #fff);
  border-radius: 14px;
  padding: 1rem;
  text-align: center;
  box-shadow: 0 2px 10px rgba(0,0,0,.07);
}
.sp-stat .val { font-size: 1.8rem; font-weight: 700; }
.sp-stat .lbl { font-size: .78rem; color: #6b7280; margin-top: .2rem; }

.tren-naik   { color: #10b981; }
.tren-turun  { color: #ef4444; }
.tren-stabil { color: #f59e0b; }

.sp-main {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 1.2rem;
}
@media (max-width: 900px) { .sp-main { grid-template-columns: 1fr; } }

.sp-card {
  background: var(--card-bg, #fff);
  border-radius: 14px;
  padding: 1.2rem;
  box-shadow: 0 2px 10px rgba(0,0,0,.07);
}
.sp-card h3 { font-size: .95rem; font-weight: 600; margin-bottom: 1rem; }

/* Table */
.sp-table { width: 100%; border-collapse: collapse; font-size: .85rem; }
.sp-table th {
  text-align: left; padding: .6rem .8rem;
  background: #f9fafb; font-weight: 600; font-size: .78rem;
  color: #6b7280; border-bottom: 2px solid #e5e7eb;
}
.sp-table td { padding: .7rem .8rem; border-bottom: 1px solid #f3f4f6; vertical-align: middle; }
.sp-table tr:hover td { background: #f9fafb; }

.predikat-badge {
  display: inline-block; padding: .2rem .65rem; border-radius: 20px;
  font-size: .72rem; font-weight: 600;
}
.predikat-success { background: #dcfce7; color: #166534; }
.predikat-info    { background: #dbeafe; color: #1e40af; }
.predikat-primary { background: #ede9fe; color: #5b21b6; }
.predikat-warning { background: #fef3c7; color: #92400e; }
.predikat-danger  { background: #fee2e2; color: #991b1b; }

/* Form */
.sp-form .form-row {
  display: grid; grid-template-columns: 1fr 1fr; gap: .8rem; margin-bottom: .8rem;
}
.sp-form label { font-size: .8rem; font-weight: 600; display: block; margin-bottom: .3rem; color: #374151; }
.sp-form input, .sp-form textarea, .sp-form select {
  width: 100%; padding: .55rem .75rem; border: 1.5px solid #e5e7eb;
  border-radius: 8px; font-size: .87rem; outline: none;
  background: #fff; transition: border-color .2s;
}
.sp-form input:focus { border-color: #3b82f6; }
.sp-form .btn-submit {
  width: 100%; padding: .65rem; background: #3b82f6; color: #fff;
  border: none; border-radius: 8px; font-size: .9rem; font-weight: 600;
  cursor: pointer; transition: background .2s;
}
.sp-form .btn-submit:hover { background: #2563eb; }

.btn-icon {
  background: none; border: none; cursor: pointer; padding: .3rem .5rem;
  border-radius: 6px; font-size: .85rem; transition: background .2s;
}
.btn-icon:hover { background: #f3f4f6; }

/* Alert */
.alert { padding: .75rem 1rem; border-radius: 8px; font-size: .85rem; margin-bottom: 1rem; }
.alert-success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
.alert-danger  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

/* Modal */
.modal-overlay {
  display: none; position: fixed; inset: 0;
  background: rgba(0,0,0,.5); z-index: 999;
  align-items: center; justify-content: center;
}
.modal-overlay.open { display: flex; }
.modal-box {
  background: #fff; border-radius: 14px; padding: 1.5rem;
  width: 100%; max-width: 420px; box-shadow: 0 20px 60px rgba(0,0,0,.2);
}
.modal-box h3 { margin-bottom: 1rem; font-size: 1rem; }

/* Dark mode */
.dark-mode .sp-stat,
.dark-mode .sp-card { background: #1f2937; }
.dark-mode .sp-table th { background: #111827; color: #9ca3af; border-color: #374151; }
.dark-mode .sp-table td { border-color: #374151; color: #e5e7eb; }
.dark-mode .sp-table tr:hover td { background: #111827; }
.dark-mode .sp-form label { color: #d1d5db; }
.dark-mode .sp-form input,
.dark-mode .sp-form textarea { background: #111827; border-color: #374151; color: #e5e7eb; }
.dark-mode .modal-box { background: #1f2937; }
.dark-mode .btn-icon:hover { background: #374151; }
</style>
@endpush

@section('content')
<main class="container sp-wrap">

  <div style="margin-bottom:1.2rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
    <div>
      <h2 style="font-size:1.3rem;font-weight:700;margin:0;"> Study Performance</h2>
      <p style="font-size:.85rem;color:#6b7280;margin:.2rem 0 0;">Riwayat & perkembangan akademik kamu</p>
    </div>
    <a href="{{ route('analytics') }}" style="font-size:.82rem;color:#3b82f6;text-decoration:none;">← Kembali ke Analytics</a>
  </div>

  {{-- Alerts --}}
  @if(session('success'))
    <div class="alert alert-success"> {{ session('success') }}</div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger">
      @foreach($errors->all() as $e) <div> {{ $e }}</div> @endforeach
    </div>
  @endif

  {{-- Stat Summary --}}
  <div class="sp-stat-grid">
    <div class="sp-stat">
      <div class="val" style="color:#3b82f6;">{{ number_format($stats['ipk_terakhir'], 2) }}</div>
      <div class="lbl">IPK Terakhir</div>
    </div>
    <div class="sp-stat">
      <div class="val" style="color:#10b981;">{{ number_format($stats['ipk_tertinggi'], 2) }}</div>
      <div class="lbl">IPK Tertinggi</div>
    </div>
    <div class="sp-stat">
      <div class="val" style="color:#8b5cf6;">{{ number_format($stats['ips_tertinggi'], 2) }}</div>
      <div class="lbl">IPS Terbaik</div>
    </div>
    <div class="sp-stat">
      <div class="val">{{ $stats['semester_terbaik'] !== '-' ? 'Sem ' . $stats['semester_terbaik'] : '-' }}</div>
      <div class="lbl">Semester Terbaik</div>
    </div>
    <div class="sp-stat">
      <div class="val {{ 'tren-' . $stats['tren'] }}">
        {{ $stats['tren'] === 'naik' ? '↑' : ($stats['tren'] === 'turun' ? '↓' : '→') }}
        {{ ucfirst($stats['tren']) }}
      </div>
      <div class="lbl">Tren IPK</div>
    </div>
  </div>

  {{-- Chart --}}
  @if($data->count() > 0)
  <div class="sp-card" style="margin-bottom:1.2rem;">
    <h3> Grafik Perkembangan IPS & IPK</h3>
    <canvas id="chartSP" height="100"></canvas>
  </div>
  @endif

  {{-- Main: Table + Form --}}
  <div class="sp-main">

    {{-- Tabel Riwayat --}}
    <div class="sp-card">
      <h3> Riwayat Akademik</h3>
      @if($data->count() > 0)
      <div style="overflow-x:auto;">
        <table class="sp-table">
          <thead>
            <tr>
              <th>Semester</th>
              <th>IPS</th>
              <th>IPK</th>
              <th>SKS</th>
              <th>Predikat</th>
              <th>Catatan</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            @foreach($data as $row)
            @php
              $predikat = \App\Models\StudyPerformance::predikat($row->ipk);
              $pColor   = \App\Models\StudyPerformance::predikatColor($row->ipk);
            @endphp
            <tr>
              <td><strong>Sem {{ $row->semester }}</strong></td>
              <td>{{ number_format($row->ips, 2) }}</td>
              <td><strong>{{ number_format($row->ipk, 2) }}</strong></td>
              <td>{{ $row->sks ?? '-' }}</td>
              <td><span class="predikat-badge predikat-{{ $pColor }}">{{ $predikat }}</span></td>
              <td style="color:#9ca3af;font-size:.78rem;">{{ Str::limit($row->catatan, 30) ?? '-' }}</td>
              <td>
                <button class="btn-icon" title="Edit"
                  onclick="openEdit({{ $row->id }}, {{ $row->semester }}, {{ $row->ips }}, {{ $row->ipk }}, {{ $row->sks ?? 'null' }}, '{{ addslashes($row->catatan ?? '') }}')"></button>
                <form method="POST" action="{{ route('study-performance.destroy', $row->id) }}" style="display:inline"
                  onsubmit="return confirm('Hapus data semester {{ $row->semester }}?')">
                  @csrf @method('DELETE')
                  <button class="btn-icon" title="Hapus" type="submit"></button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @else
        <div style="text-align:center;color:#9ca3af;padding:2rem 0;">
          <div style="font-size:2.5rem;margin-bottom:.5rem;"></div>
          Belum ada data akademik. Tambahkan semester pertama kamu!
        </div>
      @endif
    </div>

    {{-- Form Tambah --}}
    <div class="sp-card">
      <h3> Tambah Data Semester</h3>
      <form method="POST" action="{{ route('study-performance.store') }}" class="sp-form">
        @csrf
        <div class="form-row">
          <div>
            <label>Semester *</label>
            <select name="semester">
              @for($s = 1; $s <= 8; $s++)
                <option value="{{ $s }}" {{ old('semester') == $s ? 'selected' : '' }}>Semester {{ $s }}</option>
              @endfor
            </select>
          </div>
          <div>
            <label>SKS</label>
            <input type="number" name="sks" min="0" max="30" placeholder="cth: 20" value="{{ old('sks') }}">
          </div>
        </div>
        <div class="form-row">
          <div>
            <label>IPS *</label>
            <input type="number" name="ips" step="0.01" min="0" max="4.00"
                   placeholder="0.00 – 4.00" value="{{ old('ips') }}" required>
          </div>
          <div>
            <label>IPK *</label>
            <input type="number" name="ipk" step="0.01" min="0" max="4.00"
                   placeholder="0.00 – 4.00" value="{{ old('ipk') }}" required>
          </div>
        </div>
        <div style="margin-bottom:.8rem;">
          <label>Catatan</label>
          <textarea name="catatan" rows="3" placeholder="Opsional..." style="resize:vertical;">{{ old('catatan') }}</textarea>
        </div>
        <button type="submit" class="btn-submit"> Simpan Data</button>
      </form>
    </div>

  </div>{{-- end sp-main --}}
</main>

{{-- Modal Edit --}}
<div class="modal-overlay" id="editModal" onclick="if(event.target===this)closeEdit()">
  <div class="modal-box">
    <h3> Edit Data Semester <span id="editSemLabel"></span></h3>
    <form method="POST" id="editForm" class="sp-form">
      @csrf @method('PUT')
      <div class="form-row">
        <div>
          <label>IPS *</label>
          <input type="number" name="ips" id="editIps" step="0.01" min="0" max="4.00" required>
        </div>
        <div>
          <label>IPK *</label>
          <input type="number" name="ipk" id="editIpk" step="0.01" min="0" max="4.00" required>
        </div>
      </div>
      <div style="margin-bottom:.8rem;">
        <label>SKS</label>
        <input type="number" name="sks" id="editSks" min="0" max="30">
      </div>
      <div style="margin-bottom:.8rem;">
        <label>Catatan</label>
        <textarea name="catatan" id="editCatatan" rows="2" style="resize:vertical;"></textarea>
      </div>
      <div style="display:flex;gap:.7rem;">
        <button type="submit" class="btn-submit" style="flex:1;"> Simpan</button>
        <button type="button" onclick="closeEdit()"
                style="flex:1;padding:.65rem;border:1.5px solid #e5e7eb;border-radius:8px;background:none;cursor:pointer;">
          Batal
        </button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// Chart
@if($data->count() > 0)
const spData = @json($data);
const isDark = document.body.classList.contains('dark-mode');
const gridColor = isDark ? '#374151' : '#f3f4f6';

new Chart(document.getElementById('chartSP'), {
  type: 'line',
  data: {
    labels: spData.map(d => 'Sem ' + d.semester),
    datasets: [
      {
        label: 'IPS',
        data: spData.map(d => parseFloat(d.ips)),
        borderColor: '#8b5cf6', backgroundColor: 'rgba(139,92,246,.1)',
        tension: .4, fill: true, pointRadius: 5, pointBackgroundColor: '#8b5cf6',
      },
      {
        label: 'IPK',
        data: spData.map(d => parseFloat(d.ipk)),
        borderColor: '#3b82f6', backgroundColor: 'rgba(59,130,246,.1)',
        tension: .4, fill: true, pointRadius: 5, pointBackgroundColor: '#3b82f6',
      },
    ]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        min: 0, max: 4,
        grid: { color: gridColor },
        ticks: { stepSize: .5 }
      },
      x: { grid: { color: gridColor } }
    },
    plugins: {
      legend: { position: 'bottom', labels: { padding: 16, boxWidth: 12 } },
      tooltip: {
        callbacks: {
          label: ctx => ctx.dataset.label + ': ' + ctx.parsed.y.toFixed(2)
        }
      }
    }
  }
});
@endif

// Edit Modal
function openEdit(id, sem, ips, ipk, sks, catatan) {
  document.getElementById('editSemLabel').textContent = sem;
  document.getElementById('editForm').action = '/study-performance/' + id;
  document.getElementById('editIps').value = ips;
  document.getElementById('editIpk').value = ipk;
  document.getElementById('editSks').value = sks ?? '';
  document.getElementById('editCatatan').value = catatan;
  document.getElementById('editModal').classList.add('open');
}
function closeEdit() {
  document.getElementById('editModal').classList.remove('open');
}
</script>
@endpush