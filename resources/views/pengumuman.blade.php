@extends('layouts.app')
@section('title', 'Pengumuman - SIMA 2024D')

@push('styles')
<style>
.announcements { display:flex; flex-direction:column; gap:25px; margin:25px 0; }
.announcement-item {
  background:var(--bg-card);
  border-radius:var(--radius);
  padding:25px;
  border:1px solid var(--border);
  box-shadow:var(--shadow);
  transition:var(--transition);
  position:relative;
  overflow:hidden;
}
.announcement-item::before {
  content:'';
  position:absolute;
  top:0; left:0;
  width:5px; height:100%;
  background:linear-gradient(to bottom,var(--primary),var(--accent,#ffe600));
  border-radius:5px 0 0 5px;
}
.announcement-item:hover { transform:translateY(-5px); box-shadow:var(--shadow-hover); border-color:var(--primary); }
.announcement-header { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:15px; }
.announcement-title { font-size:1.3em; font-weight:700; color:var(--text-primary); margin:0; flex:1; padding-right:10px; }
.announcement-title::before { content:'📢'; margin-right:10px; }
.date-badge {
  background:linear-gradient(135deg,var(--primary),var(--primary-dark));
  color:white; padding:8px 15px; border-radius:25px;
  font-size:.85em; font-weight:600; white-space:nowrap;
}
.announcement-content {
  color:var(--text-secondary); line-height:1.7; margin:15px 0;
  font-size:1.05em; background:rgba(0,123,255,0.03);
  padding:15px; border-radius:10px;
  border-left:3px solid rgba(0,123,255,0.3);
}
.announcement-meta {
  display:flex; justify-content:space-between; align-items:center;
  color:var(--text-secondary); font-size:.85em;
  margin-top:20px; padding-top:15px;
  border-top:1px dashed var(--border);
}
.announcement-id {
  background:rgba(0,123,255,0.1); padding:4px 10px;
  border-radius:12px; font-family:monospace;
}
.announcements-counter {
  text-align:center; margin:30px 0; padding:15px;
  background:rgba(0,123,255,0.05);
  border-radius:var(--radius); border:1px solid var(--border);
}
.counter-number { font-size:2em; font-weight:700; color:var(--primary); display:block; }
.dark-mode .announcement-item { background:#2a2a2a; border-color:#444; }
@media(max-width:768px){
  .announcement-header{flex-direction:column;gap:15px;}
  .announcement-item{padding:20px;}
}
</style>
@endpush

@section('content')
<main class="container">
  <section class="card fade-in">
    <div class="section-header">
      <h2>Pengumuman Terbaru</h2>
    </div>

    @if($pengumuman->count() > 0)
      <div class="announcements">
        @foreach($pengumuman as $index => $p)
        <div class="announcement-item fade-in" style="animation-delay:{{ $index * 0.1 }}s;">
          <div class="announcement-header">
            <h3 class="announcement-title">{{ $p->judul }}</h3>
            <div class="date-badge">
              {{ \Carbon\Carbon::parse($p->created_at)->diffForHumans() }}
            </div>
          </div>
          <div class="announcement-content">
            {!! nl2br(e($p->isi)) !!}
          </div>
          <div class="announcement-meta">
            <span class="announcement-id">ID: {{ $p->id }}</span>
            <small>Diposting: {{ \Carbon\Carbon::parse($p->created_at)->isoFormat('dddd, D MMMM Y HH:mm') }}</small>
          </div>
        </div>
        @endforeach
      </div>

      <div class="announcements-counter">
        <span class="counter-number">{{ $pengumuman->count() }}</span>
        <span>pengumuman tersedia</span>
      </div>
    @else
      <div style="text-align:center;padding:60px 20px;color:var(--text-secondary);">
        <div style="font-size:4em;margin-bottom:20px;opacity:.5;">📢</div>
        <h3>Belum Ada Pengumuman</h3>
        <p>Saat ini tidak ada pengumuman yang tersedia.</p>
      </div>
    @endif
  </section>
</main>
@endsection
