@extends('layouts.app')
@section('title', 'My Task List - SIMA 2024D')

@section('content')
<main class="container">
  <section class="card fade-in">
    <h2>My Task List</h2>
    <p>Kelola tugas-tugas kuliah Anda dengan mudah. Tambah tugas baru, atur deadline, dan pantau progress pengerjaan.</p>

    {{-- Notifikasi --}}
    @if(session('success'))
      <div id="flash-msg" class="task-notification success" style="position:relative;top:auto;right:auto;margin-bottom:1.5rem;animation:none;">
        <span>{{ session('success') }}</span>
        <button onclick="this.parentElement.remove()">×</button>
      </div>
    @endif
    @if(session('error'))
      <div id="flash-msg" class="task-notification" style="background:linear-gradient(135deg,#f44336,#d32f2f);color:white;position:relative;top:auto;right:auto;margin-bottom:1.5rem;animation:none;">
        <span>{{ session('error') }}</span>
        <button onclick="this.parentElement.remove()">×</button>
      </div>
    @endif

    {{-- ── FORM TAMBAH TUGAS ────────────────────────────── --}}
    <div class="task-form-section">
      <h3>Tambah Tugas Baru</h3>
      <form id="task-form" class="task-form" action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <div class="form-group">
          <label for="task-title">Judul Tugas</label>
          <input type="text" id="task-title" name="title"
                 value="{{ old('title') }}"
                 placeholder="Masukkan judul tugas..." required>
          @error('title')<span style="color:#dc3545;font-size:.85rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group" style="grid-column:1/-1;">
          <label for="task-description">Deskripsi (Opsional)</label>
          <textarea id="task-description" name="description" rows="3"
                    placeholder="Deskripsi tugas...">{{ old('description') }}</textarea>
        </div>

        <div class="form-group">
          <label for="task-deadline">Deadline</label>
          <input type="date" id="task-deadline" name="deadline"
                 value="{{ old('deadline') }}" min="{{ date('Y-m-d') }}" required>
          @error('deadline')<span style="color:#dc3545;font-size:.85rem;">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label for="task-priority">Prioritas</label>
          <select id="task-priority" name="priority">
            <option value="low"    {{ old('priority') === 'low'    ? 'selected' : '' }}>Rendah</option>
            <option value="medium" {{ old('priority','medium') === 'medium' ? 'selected' : '' }}>Sedang</option>
            <option value="high"   {{ old('priority') === 'high'   ? 'selected' : '' }}>Tinggi</option>
          </select>
        </div>

        <div style="grid-column:1/-1;">
          <button type="submit" class="btn">Tambah Tugas</button>
        </div>
      </form>
    </div>

    {{-- ── STATISTIK TUGAS ──────────────────────────────── --}}
    <div class="task-stats">
      <div class="stat-card">
        <h4>{{ $stats['total'] }}</h4>
        <p>Total Tugas</p>
      </div>
      <div class="stat-card">
        <h4>{{ $stats['pending'] }}</h4>
        <p>Belum Selesai</p>
      </div>
      <div class="stat-card">
        <h4>{{ $stats['completed'] }}</h4>
        <p>Selesai</p>
      </div>
      <div class="stat-card urgent">
        <h4>{{ $stats['urgent'] }}</h4>
        <p>Mendekati Deadline</p>
      </div>
    </div>

    {{-- ── FILTER DAN PENCARIAN ────────────────────────── --}}
    <div class="task-controls">
      <input type="text" id="task-search" placeholder="Cari tugas...">
      <select id="task-filter">
        <option value="all">Semua Tugas</option>
        <option value="pending">Belum Selesai</option>
        <option value="completed">Selesai</option>
        <option value="urgent">Mendekati Deadline</option>
      </select>
    </div>

    {{-- ── DAFTAR TUGAS ─────────────────────────────────── --}}
    <div class="task-lists">

      {{-- Tugas Belum Selesai --}}
      <div class="task-list pending-tasks">
        <h3>📋 Tugas Belum Selesai</h3>
        <div id="pending-tasks-container" class="tasks-container">
          @forelse($pendingTasks as $task)
            <div class="task-item {{ $task->is_overdue ? 'overdue' : '' }}"
                 data-title="{{ strtolower($task->title) }}"
                 data-status="pending"
                 data-deadline="{{ $task->deadline->format('Y-m-d') }}">
              <div class="task-header">
                <p class="task-title">{{ $task->title }}</p>
                <div class="task-actions">
                  {{-- Tandai Selesai --}}
                  <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <button type="submit" class="task-btn complete-btn" title="Tandai Selesai">✓</button>
                  </form>
                  {{-- Edit --}}
                  <button class="task-btn edit-btn" title="Edit"
                          onclick="openEditModal({{ $task->id }}, '{{ addslashes($task->title) }}', '{{ addslashes($task->description ?? '') }}', '{{ $task->deadline->format('Y-m-d') }}', '{{ $task->priority }}')">
                    ✏️
                  </button>
                  {{-- Hapus --}}
                  <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;"
                        onsubmit="return confirm('Hapus tugas ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="task-btn delete-btn" title="Hapus">🗑️</button>
                  </form>
                </div>
              </div>

              @if($task->description)
                <p class="task-description">{{ $task->description }}</p>
              @endif

              <div class="task-footer">
                @php
                  $daysLeft = now()->diffInDays($task->deadline, false);
                  $deadlineClass = $task->is_overdue ? 'overdue' : ($daysLeft <= 3 ? 'urgent' : 'normal');
                @endphp
                <span class="task-deadline {{ $deadlineClass }}">
                  📅 {{ $task->deadline->format('d M Y') }}
                  @if($task->is_overdue)
                    (Terlambat)
                  @elseif($daysLeft == 0)
                    (Hari ini!)
                  @elseif($daysLeft <= 3)
                    ({{ $daysLeft }} hari lagi)
                  @endif
                </span>
                <span class="task-priority priority-{{ $task->priority }}">
                  {{ $task->priority === 'high' ? '🔴 Tinggi' : ($task->priority === 'medium' ? '🟡 Sedang' : '🟢 Rendah') }}
                </span>
                <span class="task-created">{{ $task->created_at->format('d M Y') }}</span>
              </div>
            </div>
          @empty
            <div class="no-tasks">
              <div class="no-tasks-icon">🎉</div>
              <p>Tidak ada tugas yang belum selesai!</p>
            </div>
          @endforelse
        </div>
      </div>

      {{-- Tugas Selesai --}}
      <div class="task-list completed-tasks">
        <h3>✅ Tugas Selesai</h3>
        <div id="completed-tasks-container" class="tasks-container">
          @forelse($completedTasks as $task)
            <div class="task-item completed"
                 data-title="{{ strtolower($task->title) }}"
                 data-status="completed">
              <div class="task-header">
                <p class="task-title" style="text-decoration:line-through;">{{ $task->title }}</p>
                <div class="task-actions">
                  {{-- Buka Kembali --}}
                  <form action="{{ route('tasks.toggle', $task) }}" method="POST" style="display:inline;">
                    @csrf @method('PATCH')
                    <button type="submit" class="task-btn" title="Buka Kembali" style="font-size:.9rem;">↩️</button>
                  </form>
                  {{-- Hapus --}}
                  <form action="{{ route('tasks.destroy', $task) }}" method="POST" style="display:inline;"
                        onsubmit="return confirm('Hapus tugas ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="task-btn delete-btn" title="Hapus">🗑️</button>
                  </form>
                </div>
              </div>

              @if($task->description)
                <p class="task-description">{{ Str::limit($task->description, 80) }}</p>
              @endif

              <div class="task-footer">
                <span class="task-deadline completed">
                  ✅ Selesai: {{ $task->completed_at?->format('d M Y') ?? '-' }}
                </span>
                <span class="task-priority priority-{{ $task->priority }}">
                  {{ $task->priority === 'high' ? '🔴 Tinggi' : ($task->priority === 'medium' ? '🟡 Sedang' : '🟢 Rendah') }}
                </span>
              </div>
            </div>
          @empty
            <div class="no-tasks">
              <div class="no-tasks-icon">📝</div>
              <p>Belum ada tugas yang selesai.</p>
            </div>
          @endforelse
        </div>
      </div>

    </div>{{-- end task-lists --}}
  </section>
</main>

{{-- ── MODAL EDIT TUGAS (MODERN) ────────────────────────── --}}
<style>
/* Modern Modal Styling */
.modal-overlay {
  position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
  background: rgba(0, 0, 0, 0.5); backdrop-filter: blur(5px);
  display: flex; align-items: center; justify-content: center;
  z-index: 2000; opacity: 0; visibility: hidden; transition: all 0.3s ease;
}
.modal-overlay.show { opacity: 1; visibility: visible; }
.modal-content-modern {
  background: var(--bg-card); width: 100%; max-width: 600px;
  border-radius: 20px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
  transform: scale(0.95) translateY(20px); transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
  display: flex; flex-direction: column; max-height: 90vh;
  border: 1px solid var(--border);
}
.modal-overlay.show .modal-content-modern { transform: scale(1) translateY(0); }

.modal-header-modern {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1.5rem 2rem; border-bottom: 1px solid var(--border);
}
.modal-header-modern h3 { margin: 0; font-size: 1.25rem; font-weight: 700; color: var(--text-primary); }
.close-modal-modern {
  background: rgba(0,0,0,0.05); border: none; width: 36px; height: 36px;
  border-radius: 50%; display: flex; align-items: center; justify-content: center;
  font-size: 1.2rem; cursor: pointer; color: var(--text-secondary); transition: var(--transition);
}
.close-modal-modern:hover { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

.modal-body-modern {
  padding: 2rem; overflow-y: auto;
}
.modal-body-modern::-webkit-scrollbar { width: 6px; }
.modal-body-modern::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }

.modal-footer-modern {
  padding: 1.5rem 2rem; border-top: 1px solid var(--border);
  display: flex; justify-content: flex-end; gap: 1rem;
  background: var(--bg-light); border-bottom-left-radius: 20px; border-bottom-right-radius: 20px;
}

.modal-form-group { margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.5rem; }
.modal-form-group label { font-weight: 600; font-size: 0.9rem; color: var(--text-primary); }
.modal-form-control {
  width: 100%; padding: 0.85rem 1.2rem; border: 1.5px solid var(--border);
  border-radius: 12px; background: var(--bg-light); color: var(--text-primary);
  font-size: 0.95rem; transition: var(--transition); outline: none; font-family: inherit;
}
.modal-form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15); background: var(--bg-card); }

.btn-modal { padding: 0.75rem 1.5rem; border-radius: 12px; font-weight: 600; font-size: 0.95rem; border: none; cursor: pointer; transition: var(--transition); }
.btn-modal-cancel { background: transparent; border: 1.5px solid var(--border); color: var(--text-secondary); }
.btn-modal-cancel:hover { background: rgba(0,0,0,0.05); color: var(--text-primary); }
.btn-modal-save { background: linear-gradient(135deg, var(--primary), var(--primary-dark)); color: white; box-shadow: 0 4px 12px rgba(67, 97, 238, 0.2); }
.btn-modal-save:hover { transform: translateY(-2px); box-shadow: 0 6px 15px rgba(67, 97, 238, 0.3); }

.dark-mode .close-modal-modern { background: rgba(255,255,255,0.05); }
.dark-mode .btn-modal-cancel:hover { background: rgba(255,255,255,0.05); }
</style>

<div id="edit-modal" class="modal-overlay">
  <div class="modal-content-modern">
    <div class="modal-header-modern">
      <h3>✏️ Edit Tugas</h3>
      <button type="button" class="close-modal-modern" onclick="closeEditModal()">×</button>
    </div>
    <form id="edit-form" method="POST">
      @csrf @method('PUT')
      <div class="modal-body-modern">
        <div class="modal-form-group">
          <label>Judul Tugas</label>
          <input type="text" id="edit-title" name="title" class="modal-form-control" required placeholder="Masukkan judul tugas...">
        </div>
        <div class="modal-form-group">
          <label>Deskripsi Detail</label>
          <textarea id="edit-description" name="description" class="modal-form-control" rows="4" style="resize:vertical;" placeholder="Tambahkan catatan atau instruksi tugas..."></textarea>
        </div>
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem;">
          <div class="modal-form-group" style="margin-bottom:0;">
            <label>Tanggal Deadline</label>
            <input type="date" id="edit-deadline" name="deadline" class="modal-form-control" required>
          </div>
          <div class="modal-form-group" style="margin-bottom:0;">
            <label>Tingkat Prioritas</label>
            <select id="edit-priority" name="priority" class="modal-form-control">
              <option value="low">🟢 Rendah</option>
              <option value="medium">🟡 Sedang</option>
              <option value="high">🔴 Tinggi</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer-modern">
        <button type="button" class="btn-modal btn-modal-cancel" onclick="closeEditModal()">Batal</button>
        <button type="submit" class="btn-modal btn-modal-save"><i class="bi bi-check2-circle"></i> Simpan Perubahan</button>
      </div>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<script>
// ── Filter & Search ────────────────────────────────────────
document.getElementById('task-search').addEventListener('input', filterTasks);
document.getElementById('task-filter').addEventListener('change', filterTasks);

function filterTasks() {
  const search  = document.getElementById('task-search').value.toLowerCase();
  const filter  = document.getElementById('task-filter').value;
  const today   = new Date().toISOString().split('T')[0];

  document.querySelectorAll('.task-item').forEach(item => {
    const title    = item.dataset.title || '';
    const status   = item.dataset.status || '';
    const deadline = item.dataset.deadline || '';

    let matchSearch = title.includes(search);
    let matchFilter = true;

    if (filter === 'pending')   matchFilter = status === 'pending';
    if (filter === 'completed') matchFilter = status === 'completed';
    if (filter === 'urgent')    matchFilter = status === 'pending' && deadline <= new Date(Date.now() + 3*86400000).toISOString().split('T')[0];

    item.style.display = (matchSearch && matchFilter) ? '' : 'none';
  });
}

// ── Modal Edit ─────────────────────────────────────────────
function openEditModal(id, title, description, deadline, priority) {
  document.getElementById('edit-form').action = `/tasks/${id}`;
  document.getElementById('edit-title').value       = title;
  document.getElementById('edit-description').value = description;
  document.getElementById('edit-deadline').value    = deadline;
  document.getElementById('edit-priority').value    = priority;
  document.getElementById('edit-modal').style.display = 'flex';
}

function closeEditModal() {
  document.getElementById('edit-modal').style.display = 'none';
}

// Klik di luar modal = tutup
document.getElementById('edit-modal').addEventListener('click', function(e) {
  if (e.target === this) closeEditModal();
});

// Auto-hide flash message
setTimeout(() => {
  const msg = document.getElementById('flash-msg');
  if (msg) msg.style.opacity = '0', setTimeout(() => msg.remove(), 500);
}, 3000);
</script>
@endpush
