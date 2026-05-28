@extends('layouts.app')
@section('title', 'Anggota Kelas - SIMA 2024D')

@section('content')
<main class="container">
  <section class="card fade-in">
    <h2>Anggota Kelas</h2>
    <p class="stat-line">Jumlah Mahasiswa: <span id="total-anggota">{{ $anggota->count() }}</span></p>

    <div class="search-filter">
      <input type="text" id="search-anggota"
             placeholder="Cari nama atau NIM (contoh: Muhammad, 24091397105)...">
    </div>

    <div id="members-grid" class="members-grid">
      @foreach($anggota as $i => $a)
      <div class="member-card fade-in"
           style="animation-delay:{{ ($i % 6) * 0.1 }}s;"
           data-nama="{{ strtolower($a->nama) }}"
           data-nim="{{ $a->nim }}">
        <div class="member-avatar">
          {{ strtoupper(substr($a->nama, 0, 1)) }}
        </div>
        <div class="member-info">
          <h4>{{ $a->nama }}</h4>
          <p class="member-nim">{{ $a->nim }}</p>
          <p class="member-email">{{ $a->email ?? '-' }}</p>
        </div>
      </div>
      @endforeach
    </div>

    <p id="no-result" style="display:none;text-align:center;color:var(--text-secondary);padding:2rem;">
      Tidak ada anggota yang cocok dengan pencarian.
    </p>
  </section>
</main>
@endsection

@push('scripts')
<script>
document.getElementById('search-anggota').addEventListener('input', function() {
  const q = this.value.toLowerCase();
  let count = 0;
  document.querySelectorAll('.member-card').forEach(card => {
    const nama = card.dataset.nama || '';
    const nim  = card.dataset.nim  || '';
    const show = !q || nama.includes(q) || nim.includes(q);
    card.style.display = show ? '' : 'none';
    if (show) count++;
  });
  document.getElementById('total-anggota').textContent = count;
  document.getElementById('no-result').style.display = count === 0 ? 'block' : 'none';
});
</script>
@endpush
