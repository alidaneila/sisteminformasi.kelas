@extends('layouts.app')
@section('title', 'Jadwal Kuliah - SIMA 2024D')

@push('styles')
<style>
.jadwal-container { padding: 2rem 0; }
.jadwal-card {
    background: var(--bg-card);
    border-radius: 20px;
    box-shadow: var(--shadow-sm);
    padding: 2.5rem;
    border: 1px solid var(--border);
}

.jadwal-header {
    display: flex; justify-content: space-between; align-items: flex-end;
    margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;
}
.jadwal-title h2 { font-size: 1.8rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text-primary); }
.jadwal-title p { color: var(--text-secondary); margin: 0; }

.jadwal-actions { display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center; }

.btn-modern {
    padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600; font-size: 0.95rem;
    border: none; cursor: pointer; transition: var(--transition);
    display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none;
}
.btn-primary-modern {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white;
    box-shadow: 0 4px 12px rgba(67, 97, 238, 0.25);
}
.btn-primary-modern:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(67, 97, 238, 0.35); color: white; }

.btn-outline-modern {
    background: transparent; color: var(--primary);
    border: 1.5px solid var(--primary);
}
.btn-outline-modern:hover { background: rgba(67, 97, 238, 0.1); transform: translateY(-2px); }

.filter-bar {
    display: flex; gap: 1rem; margin-bottom: 1.5rem; flex-wrap: wrap;
    background: var(--bg-light); padding: 1rem; border-radius: 16px; border: 1px solid var(--border);
}
.filter-bar input, .filter-bar select {
    padding: 0.75rem 1.2rem; border: 1.5px solid var(--border); border-radius: 10px;
    background: var(--bg-card); color: var(--text-primary); outline: none; transition: var(--transition);
}
.filter-bar input:focus, .filter-bar select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.15); }
.filter-bar input { flex: 1; min-width: 200px; }

/* Table styling uses .table-modern from style.css */
</style>
@endpush

@section('content')
<main class="container jadwal-container">
    
    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 fade-in mb-4" style="border-radius:12px; border:none; background:rgba(34, 197, 94, 0.1); color:#16a34a; font-weight:500;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger d-flex align-items-center gap-2 fade-in mb-4" style="border-radius:12px; border:none; background:rgba(239, 68, 68, 0.1); color:#ef4444; font-weight:500;">
            <i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger fade-in mb-4" style="border-radius:12px;">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <section class="jadwal-card fade-in">
        <div class="jadwal-header">
            <div class="jadwal-title">
                <h2><i class="bi bi-calendar-week-fill text-primary me-2"></i> Jadwal Perkuliahan</h2>
                <p>Manajemen Informatika Kelas 2024D UNESA</p>
            </div>
            
            <div class="jadwal-actions">
                <a href="{{ route('jadwal.export') }}" class="btn-modern btn-outline-modern">
                    <i class="bi bi-download"></i> Export CSV
                </a>
                
                <button class="btn-modern btn-primary-modern" onclick="document.getElementById('csv-file').click()">
                    <i class="bi bi-upload"></i> Import CSV
                </button>
                
                <!-- Hidden Upload Form -->
                <form id="import-form" action="{{ route('jadwal.import') }}" method="POST" enctype="multipart/form-data" style="display: none;">
                    @csrf
                    <input type="file" id="csv-file" name="csv_file" accept=".csv" onchange="document.getElementById('import-form').submit()">
                </form>
            </div>
        </div>

        <div class="filter-bar fade-in delay-1">
            <div style="flex:1; position:relative;">
                <i class="bi bi-search position-absolute top-50 translate-middle-y" style="left:1rem; color:var(--text-secondary);"></i>
                <input type="text" id="search-jadwal" placeholder="Cari mata kuliah, dosen, atau ruang..." style="width:100%; padding-left:2.5rem;">
            </div>
            <select id="filter-hari">
                <option value="">Semua Hari</option>
                @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'] as $hari)
                    <option value="{{ $hari }}">{{ $hari }}</option>
                @endforeach
            </select>
        </div>

        <div class="table-responsive fade-in delay-2">
            <table class="table-modern" id="tabel-jadwal">
                <thead>
                    <tr>
                        <th width="12%">Hari</th>
                        <th width="15%">Jam</th>
                        <th width="35%">Mata Kuliah</th>
                        <th width="25%">Dosen</th>
                        <th width="13%">Ruang</th>
                    </tr>
                </thead>
                <tbody id="tbody-jadwal">
                    @forelse($jadwal as $j)
                    <tr data-hari="{{ $j->hari }}" data-search="{{ strtolower($j->mata_kuliah . ' ' . $j->dosen . ' ' . $j->ruang) }}">
                        <td>
                            <span class="badge-modern {{ $j->hari == 'Senin' ? 'bg-primary-soft' : ($j->hari == 'Selasa' ? 'bg-success-soft' : 'bg-warning-soft') }}" style="font-size:0.8rem;">
                                {{ $j->hari }}
                            </span>
                        </td>
                        <td class="fw-medium text-primary"><i class="bi bi-clock me-1 opacity-75"></i> {{ $j->jam }}</td>
                        <td class="fw-bold" style="color:var(--text-primary);">{{ $j->mata_kuliah }}</td>
                        <td><i class="bi bi-person me-1 opacity-75"></i> {{ $j->dosen }}</td>
                        <td><i class="bi bi-door-open me-1 opacity-75"></i> {{ $j->ruang }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-secondary">
                            <i class="bi bi-folder-x fs-1 d-block mb-3 opacity-50"></i>
                            Belum ada data jadwal perkuliahan. Silakan import melalui CSV.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 text-secondary d-flex justify-content-between align-items-center fade-in delay-2" style="font-size:0.9rem;">
            <div>Total Data: <strong id="total-mk" class="text-primary">{{ $jadwal->count() }}</strong> jadwal</div>
            <div class="text-end"><em>*Jadwal dapat berubah sewaktu-waktu sesuai kebijakan program studi.</em></div>
        </div>
    </section>
</main>
@endsection

@push('scripts')
<script>
// Search & filter
const searchInput = document.getElementById('search-jadwal');
const filterHari = document.getElementById('filter-hari');
const tbody = document.getElementById('tbody-jadwal');
const rows = tbody.querySelectorAll('tr[data-hari]');
const totalEl = document.getElementById('total-mk');

function filterJadwal() {
    const q = searchInput.value.toLowerCase();
    const hari = filterHari.value;
    let count = 0;

    rows.forEach(row => {
        const searchStr = row.dataset.search || '';
        const rowHari = row.dataset.hari || '';
        const match = (!q || searchStr.includes(q)) && (!hari || rowHari === hari);
        
        row.style.display = match ? '' : 'none';
        if (match) count++;
    });
    
    if(totalEl) totalEl.textContent = count;
}

if(searchInput) searchInput.addEventListener('input', filterJadwal);
if(filterHari) filterHari.addEventListener('change', filterJadwal);
</script>
@endpush
