@extends('layouts.app')
@section('title', 'SIMA 2024D')

@section('content')
  <!-- Hero Section -->
  <section class="hero fade-in">
    <div class="container">
      <h1>Sistem Informasi Akademik Kelas 2024D</h1>
      <h4>Prodi Manajemen Informatika UNESA. Memberikan layanan informasi akademik untuk mahasiswa Kelas 2024D, mencakup jadwal kuliah, anggota kelas, dan kontak admin prodi.</h4>
      <div class="btn-group">
        <a href="{{ route('jadwal') }}" class="btn">Lihat Jadwal</a>
        <a href="{{ route('kontak') }}" class="btn">Hubungi Admin</a>
      </div>

      <!-- Statistik -->
      <div class="stats">
        <div class="stat fade-in" style="animation-delay:0s;">
          <h3>{{ $totalMK }}</h3>
          <p>Mata Kuliah</p>
          <span class="stat-accent"></span>
        </div>
        <div class="stat fade-in" style="animation-delay:.2s;">
          <h3>{{ $totalAnggota }}</h3>
          <p>Anggota Kelas</p>
          <span class="stat-accent"></span>
        </div>
        <div class="stat fade-in" style="animation-delay:.4s;">
          <h3>{{ $totalPengumuman }}</h3>
          <p>Pengumuman</p>
          <span class="stat-accent"></span>
        </div>
      </div>
    </div>
  </section>

  <main class="container">
    <section class="card fade-in">
      <h2>Selamat Datang di SIMA 2024D</h2>
      <p>Platform ini dibuat untuk memberikan layanan informasi akademik bagi mahasiswa Kelas 2024D Prodi Manajemen Informatika UNESA, mencakup jadwal kuliah, daftar anggota, pengumuman terbaru, galeri kegiatan, dan kontak admin prodi.</p>

      <div class="teaser fade-in">
        <h3>Pengumuman Penting</h3>
        @php $pengumuman = \Illuminate\Support\Facades\DB::table('pengumuman')->orderByDesc('created_at')->first(); @endphp
        @if($pengumuman)
          <p>📢 {{ $pengumuman->judul }}</p>
          <p><em>{{ Str::limit($pengumuman->isi, 100) }}</em></p>
        @else
          <p>📢 Belum ada pengumuman terbaru.</p>
        @endif
      </div>
    </section>
  </main>
@endsection
