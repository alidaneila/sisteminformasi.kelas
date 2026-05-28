@extends('layouts.app')
@section('title', 'Kalender Akademik - SIMA 2024D')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
<style>
.cal-wrap { padding: 1.5rem 0; }

.cal-layout {
  display: grid;
  grid-template-columns: 260px 1fr;
  gap: 1.2rem;
}
@media (max-width: 800px) {
  .cal-layout { grid-template-columns: 1fr; }
  .cal-sidebar { order: 2; }
}

.cal-card {
  background: var(--card-bg, #fff);
  border-radius: 14px;
  padding: 1.2rem;
  box-shadow: 0 2px 10px rgba(0,0,0,.07);
}
.cal-card h3 { font-size: .9rem; font-weight: 600; margin-bottom: .8rem; }

/* Legend */
.legend-item {
  display: flex; align-items: center; gap: .6rem;
  padding: .4rem .5rem; border-radius: 8px; cursor: pointer;
  font-size: .82rem; transition: background .15s;
}
.legend-item:hover { background: #f3f4f6; }
.legend-item.inactive { opacity: .4; }
.legend-dot { width: 12px; height: 12px; border-radius: 50%; flex-shrink: 0; }

/* Filter chips */
.filter-chips { display: flex; flex-wrap: wrap; gap: .4rem; margin-bottom: 1rem; }
.chip {
  padding: .3rem .7rem; border-radius: 20px; font-size: .75rem;
  font-weight: 600; cursor: pointer; border: 2px solid transparent;
  transition: all .15s;
}
.chip.active { border-color: currentColor; }

/* FullCalendar overrides */
.fc .fc-toolbar-title { font-size: 1rem !important; font-weight: 700; }
.fc .fc-button { font-size: .8rem !important; }
.fc .fc-daygrid-event { border-radius: 6px !important; font-size: .75rem !important; padding: 2px 5px !important; }
.fc .fc-col-header-cell { font-size: .78rem; }
.fc .fc-daygrid-day-number { font-size: .78rem; }

/* Form */
.cal-form label { font-size: .78rem; font-weight: 600; display: block; margin-bottom: .3rem; color: #374151; }
.cal-form input, .cal-form select, .cal-form textarea {
  width: 100%; padding: .5rem .7rem; border: 1.5px solid #e5e7eb;
  border-radius: 8px; font-size: .84rem; outline: none; background: #fff;
  transition: border-color .2s; margin-bottom: .7rem;
}
.cal-form input:focus, .cal-form select:focus { border-color: #3b82f6; }
.cal-form .btn-add {
  width: 100%; padding: .6rem; background: #3b82f6; color: #fff;
  border: none; border-radius: 8px; font-weight: 600; font-size: .87rem;
  cursor: pointer; transition: background .2s;
}
.cal-form .btn-add:hover { background: #2563eb; }

/* Event detail popup */
.event-popup {
  display: none; position: fixed; z-index: 1000;
  background: #fff; border-radius: 12px; padding: 1rem 1.2rem;
  box-shadow: 0 8px 30px rgba(0,0,0,.18); max-width: 280px; min-width: 220px;
}
.event-popup.open { display: block; }
.event-popup h4 { font-size: .9rem; font-weight: 700; margin: 0 0 .4rem; }
.event-popup p  { font-size: .8rem; color: #6b7280; margin: 0; white-space: pre-line; }
.popup-close {
  position: absolute; top: .5rem; right: .7rem;
  background: none; border: none; cursor: pointer; font-size: 1rem; color: #9ca3af;
}

/* Alert */
.alert-success { background:#dcfce7;color:#166534;border:1px solid #bbf7d0; padding:.7rem 1rem;border-radius:8px;font-size:.85rem;margin-bottom:1rem; }

/* Dark mode */
.dark-mode .cal-card    { background: #1f2937; }
.dark-mode .cal-form label { color: #d1d5db; }
.dark-mode .cal-form input,
.dark-mode .cal-form select,
.dark-mode .cal-form textarea { background: #111827; border-color: #374151; color: #e5e7eb; }
.dark-mode .legend-item:hover { background: #374151; }
.dark-mode .event-popup { background: #1f2937; color: #e5e7eb; }
.dark-mode .event-popup p { color: #9ca3af; }
.dark-mode .fc { color: #e5e7eb !important; }
.dark-mode .fc .fc-toolbar-title { color: #f9fafb !important; }
.dark-mode .fc .fc-col-header-cell { background: #111827; }
.dark-mode .fc .fc-daygrid-day { background: #1f2937; }
.dark-mode .fc .fc-daygrid-day.fc-day-today { background: #1e3a5f; }
.dark-mode .fc th, .dark-mode .fc td { border-color: #374151 !important; }

/* Enhanced Highlight Today */
.fc-day-today { background-color: rgba(59, 130, 246, 0.08) !important; border: 2px solid #3b82f6 !important; }
.dark-mode .fc-day-today { background-color: rgba(59, 130, 246, 0.15) !important; border: 2px solid #60a5fa !important; }
.fc-day-today .fc-daygrid-day-number { font-weight: 800; color: #2563eb !important; background: #bfdbfe; padding: 2px 6px; border-radius: 50%; margin: 2px; }
.dark-mode .fc-day-today .fc-daygrid-day-number { color: #eff6ff !important; background: #2563eb; }

/* Text Contrast for Calendar Days & Headers */
.fc .fc-col-header-cell-cushion, .fc .fc-daygrid-day-number, .fc-event-title { color: #1e293b !important; text-decoration: none; }
.dark-mode .fc .fc-col-header-cell-cushion, .dark-mode .fc .fc-daygrid-day-number, .dark-mode .fc-event-title { color: #f1f5f9 !important; }
.fc { color: #334155; }
.dark-mode .fc { color: #cbd5e1; }
</style>
@endpush

@section('content')
<main class="container cal-wrap">

  <div style="margin-bottom:1.2rem;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:.5rem;">
    <div>
      <h2 style="font-size:1.3rem;font-weight:700;margin:0;"> Kalender Akademik</h2>
      <p style="font-size:.85rem;color:#6b7280;margin:.2rem 0 0;">Semua aktivitas akademik dalam satu kalender</p>
    </div>
    <a href="{{ route('analytics') }}" style="font-size:.82rem;color:#3b82f6;text-decoration:none;">← Analytics</a>
  </div>

  @if(session('success'))
    <div class="alert-success"> {{ session('success') }}</div>
  @endif

  {{-- Filter Chips --}}
  <div class="filter-chips">
    <span class="chip active" data-cat="all"     style="background:#e5e7eb;color:#374151;"> Semua</span>
    <span class="chip active" data-cat="jadwal"  style="background:#dbeafe;color:#1e40af;"> Jadwal</span>
    <span class="chip active" data-cat="tugas"   style="background:#fef3c7;color:#92400e;"> Tugas</span>
    <span class="chip active" data-cat="pengumuman" style="background:#fee2e2;color:#991b1b;"> Pengumuman</span>
    <span class="chip active" data-cat="event"   style="background:#ede9fe;color:#5b21b6;"> Event</span>
    <span class="chip active" data-cat="libur"   style="background:#d1fae5;color:#065f46;"> Libur</span>
  </div>

  <div class="cal-layout">

    {{-- Sidebar --}}
    <div class="cal-sidebar">

      {{-- Legenda --}}
      <div class="cal-card" style="margin-bottom:1rem;">
        <h3> Legenda</h3>
        <div class="legend-item" data-cat="jadwal">
          <div class="legend-dot" style="background:#3b82f6;"></div> Jadwal Kuliah
        </div>
        <div class="legend-item" data-cat="tugas">
          <div class="legend-dot" style="background:#f59e0b;"></div> Tugas/Deadline
        </div>
        <div class="legend-item" data-cat="pengumuman">
          <div class="legend-dot" style="background:#ef4444;"></div> Pengumuman
        </div>
        <div class="legend-item" data-cat="event">
          <div class="legend-dot" style="background:#8b5cf6;"></div> Event Akademik
        </div>
        <div class="legend-item" data-cat="libur">
          <div class="legend-dot" style="background:#10b981;"></div> Hari Libur
        </div>
      </div>

      {{-- Form Tambah Event --}}
      <div class="cal-card">
        <h3> Tambah Event</h3>
        <form id="addEventForm" class="cal-form">
          @csrf
          <label>Judul Event *</label>
          <input type="text" name="title" placeholder="Nama event..." required>

          <label>Kategori *</label>
          <select name="category">
            <option value="event"> Event Akademik</option>
            <option value="libur"> Hari Libur</option>
            <option value="tugas"> Tugas</option>
            <option value="pengumuman"> Pengumuman</option>
          </select>

          <label>Tanggal Mulai *</label>
          <input type="date" name="start_date" required>

          <label>Tanggal Selesai</label>
          <input type="date" name="end_date">

          <label>Jam Mulai</label>
          <input type="time" name="start_time">

          <label>Deskripsi</label>
          <textarea name="description" rows="2" placeholder="Opsional..." style="resize:vertical;"></textarea>

          <button type="submit" class="btn-add"> Tambah ke Kalender</button>
        </form>
      </div>
    </div>

    {{-- Kalender --}}
    <div class="cal-card">
      <div id="calendar"></div>
    </div>

  </div>
</main>

{{-- Event Popup --}}
<div class="event-popup" id="eventPopup">
  <button class="popup-close" onclick="closePopup()"></button>
  <div id="popupCategoryBadge" style="font-size:.72rem;font-weight:600;margin-bottom:.4rem;"></div>
  <h4 id="popupTitle"></h4>
  <p id="popupDesc"></p>
  <div id="popupMeta" style="font-size:.72rem;color:#9ca3af;margin-top:.5rem;"></div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script>
const EVENTS_URL = "{{ route('calendar.events') }}";
const STORE_URL  = "{{ route('calendar.store') }}";
const CSRF       = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let calendar;
let activeFilters = new Set(['all','jadwal','tugas','pengumuman','event','libur']);
let currentCategory = 'all';

// ── Init FullCalendar ────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function () {
  const el = document.getElementById('calendar');
  calendar = new FullCalendar.Calendar(el, {
    initialView: 'dayGridMonth',
    locale: 'id',
    headerToolbar: {
      left:   'prev,next today',
      center: 'title',
      right:  'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
    },
    buttonText: { today: 'Hari ini', month: 'Bulan', week: 'Minggu', day: 'Hari', list: 'Daftar' },
    height: 'auto',
    events: fetchEvents,
    eventClick: onEventClick,
    eventDidMount: function(info) {
      // Tooltip on hover
      info.el.title = info.event.title;
    },
    nowIndicator: true,
  });
  calendar.render();

  // Dark mode fix for FC
  if (document.body.classList.contains('dark-mode')) {
    el.classList.add('fc-dark');
  }
});

function fetchEvents(fetchInfo, successCallback, failureCallback) {
  const params = new URLSearchParams({
    start: fetchInfo.startStr,
    end:   fetchInfo.endStr,
    category: currentCategory,
  });
  
  fetch(EVENTS_URL + '?' + params, {
    headers: { 'X-Requested-With': 'XMLHttpRequest' }
  })
  .then(r => r.json())
  .then(data => {
    // Inject Mock National Holidays
    const mockHolidays = [
      { title: 'Tahun Baru Masehi', start: '2024-01-01', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Raya Idul Fitri', start: '2024-04-10', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Raya Idul Fitri', start: '2024-04-11', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Buruh Internasional', start: '2024-05-01', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Kenaikan Isa Al Masih', start: '2024-05-09', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Waisak', start: '2024-05-23', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Lahir Pancasila', start: '2024-06-01', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Idul Adha', start: '2024-06-17', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Tahun Baru Islam', start: '2024-07-07', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Kemerdekaan RI', start: '2024-08-17', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Maulid Nabi Muhammad', start: '2024-09-16', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
      { title: 'Hari Raya Natal', start: '2024-12-25', category: 'libur', color: '#ef4444', description: 'Hari Libur Nasional' },
    ];
    
    // Filter if currentCategory is specific
    let finalEvents = data;
    if (currentCategory === 'all' || currentCategory === 'libur') {
      finalEvents = [...data, ...mockHolidays];
    }
    
    successCallback(finalEvents);
  })
  .catch(() => failureCallback());
}

// ── Filter chips ─────────────────────────────────────────────
document.querySelectorAll('.chip').forEach(chip => {
  chip.addEventListener('click', function () {
    const cat = this.dataset.cat;
    currentCategory = cat;
    document.querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
    this.classList.add('active');
    calendar.refetchEvents();
  });
});

// Legend click
document.querySelectorAll('.legend-item').forEach(item => {
  item.addEventListener('click', function () {
    this.classList.toggle('inactive');
  });
});

// ── Event click popup ────────────────────────────────────────
function onEventClick(info) {
  const ev    = info.event;
  const props = ev.extendedProps;
  const popup = document.getElementById('eventPopup');

  const catLabel = {
    jadwal: ' Jadwal Kuliah', tugas: ' Tugas',
    pengumuman: ' Pengumuman', event: ' Event', libur: ' Libur',
  };
  document.getElementById('popupCategoryBadge').textContent = catLabel[props.category] ?? props.category;
  document.getElementById('popupTitle').textContent = ev.title.replace(/^[^\s]+\s/, '');
  document.getElementById('popupDesc').textContent  = props.description || 'Tidak ada deskripsi.';

  let meta = '';
  if (ev.start) meta += ' ' + ev.start.toLocaleDateString('id-ID', { weekday:'long', year:'numeric', month:'long', day:'numeric' });
  if (props.priority) meta += '\n Prioritas: ' + props.priority;
  if (props.completed !== undefined) meta += '\n' + (props.completed ? ' Sudah selesai' : ' Belum selesai');
  document.getElementById('popupMeta').textContent = meta;

  // Position near click
  const rect = info.el.getBoundingClientRect();
  popup.style.top  = Math.min(rect.bottom + 8, window.innerHeight - 200) + 'px';
  popup.style.left = Math.min(rect.left, window.innerWidth - 300) + 'px';
  popup.classList.add('open');

  info.jsEvent.stopPropagation();
}

document.addEventListener('click', function(e) {
  if (!e.target.closest('.event-popup')) closePopup();
});

function closePopup() {
  document.getElementById('eventPopup').classList.remove('open');
}

// ── Add Event Form ────────────────────────────────────────────
document.getElementById('addEventForm').addEventListener('submit', function(e) {
  e.preventDefault();
  const fd = new FormData(this);

  fetch(STORE_URL, {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
    body: fd,
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      calendar.refetchEvents();
      this.reset();
      // Flash feedback
      const btn = this.querySelector('.btn-add');
      btn.textContent = ' Berhasil ditambahkan!';
      setTimeout(() => btn.textContent = ' Tambah ke Kalender', 2000);
    }
  })
  .catch(() => alert('Gagal menambahkan event. Coba lagi.'));
});
</script>
@endpush