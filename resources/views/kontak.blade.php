@extends('layouts.app')
@section('title', 'Kontak - SIMA 2024D')

@push('styles')
<style>
.kontak-container { padding: 3rem 0; }
.kontak-header { text-align: center; margin-bottom: 3.5rem; }
.kontak-header h1 { font-size: 2.2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; }
.kontak-header p { font-size: 1.1rem; color: var(--text-secondary); max-width: 600px; margin: 0 auto; }

.kontak-layout {
    display: grid; grid-template-columns: 1fr 1.2fr; gap: 2.5rem;
}
@media (max-width: 992px) {
    .kontak-layout { grid-template-columns: 1fr; }
}

/* Contact Info Cards */
.contact-info-wrapper { display: flex; flex-direction: column; gap: 1.5rem; }
.info-card {
    background: var(--bg-card); border-radius: 20px; padding: 2rem;
    box-shadow: var(--shadow-sm); border: 1px solid var(--border);
    display: flex; gap: 1.5rem; transition: var(--transition);
}
.info-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); border-color: rgba(67, 97, 238, 0.3); }
.info-icon {
    width: 60px; height: 60px; border-radius: 16px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center; font-size: 1.8rem;
}
.info-card h3 { font-size: 1.1rem; font-weight: 700; margin-bottom: 0.25rem; color: var(--text-primary); }
.info-card p, .info-card a { color: var(--text-secondary); font-size: 0.95rem; text-decoration: none; line-height: 1.5; margin: 0; }
.info-card a:hover { color: var(--primary); }

.bg-blue-soft { background: rgba(67, 97, 238, 0.1); color: var(--primary); }
.bg-green-soft { background: rgba(34, 197, 94, 0.1); color: #22c55e; }
.bg-purple-soft { background: rgba(139, 92, 246, 0.1); color: #8b5cf6; }

/* Contact Form */
.contact-form-card {
    background: var(--bg-card); border-radius: 24px; padding: 3rem;
    box-shadow: 0 15px 40px rgba(0,0,0,0.06); border: 1px solid var(--border);
}
.contact-form-card h2 { font-size: 1.5rem; font-weight: 700; margin-bottom: 1.5rem; color: var(--text-primary); }

.form-group { margin-bottom: 1.5rem; display: flex; flex-direction: column; gap: 0.6rem; }
.form-group label { font-weight: 600; font-size: 0.9rem; color: var(--text-primary); }
.form-control {
    width: 100%; padding: 1rem 1.25rem; border: 1.5px solid var(--border);
    border-radius: 12px; background: var(--bg-light); color: var(--text-primary);
    font-size: 0.95rem; font-family: inherit; transition: var(--transition);
}
.form-control:focus {
    outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15); background: var(--bg-card);
}
textarea.form-control { resize: vertical; min-height: 120px; }

.btn-submit {
    background: linear-gradient(135deg, var(--primary), var(--primary-dark));
    color: white; border: none; padding: 1rem 2rem; border-radius: 12px;
    font-size: 1rem; font-weight: 600; cursor: pointer; transition: var(--transition);
    display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
    width: 100%; box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}
.btn-submit:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4); }

.social-links { display: flex; gap: 1rem; margin-top: 1rem; }
.social-link {
    width: 45px; height: 45px; border-radius: 50%; background: var(--bg-light);
    display: flex; align-items: center; justify-content: center; font-size: 1.2rem;
    color: var(--text-secondary); transition: var(--transition); border: 1px solid var(--border);
}
.social-link:hover { background: var(--primary); color: white; transform: translateY(-3px); box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3); border-color: transparent; }

@media (max-width: 768px) {
    .contact-form-card { padding: 2rem; }
}
</style>
@endpush

@section('content')
<main class="container kontak-container">

    <div class="kontak-header fade-in">
        <h1>Hubungi Kami</h1>
        <p>Punya pertanyaan, keluhan, atau ide brilian untuk kelas SIMA 2024D? Jangan ragu untuk mengirim pesan kepada pengurus kelas.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 fade-in mb-4 mx-auto" style="max-width:800px; border-radius:12px; border:none; background:rgba(34, 197, 94, 0.1); color:#16a34a; font-weight:500;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif

    <div class="kontak-layout">
        
        {{-- Contact Information --}}
        <div class="contact-info-wrapper fade-in delay-1">
            <div class="info-card">
                <div class="info-icon bg-blue-soft"><i class="bi bi-envelope-fill"></i></div>
                <div>
                    <h3>Email Resmi</h3>
                    <p>Kirimkan surat atau pertanyaan formal melalui email berikut.</p>
                    <a href="mailto:d4mi@unesa.ac.id" class="fw-semibold mt-1 d-block text-primary">d4mi@unesa.ac.id</a>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-icon bg-green-soft"><i class="bi bi-whatsapp"></i></div>
                <div>
                    <h3>WhatsApp Grup / Admin</h3>
                    <p>Respons lebih cepat untuk informasi akademik mendadak.</p>
                    <a href="tel:+62318285362" class="fw-semibold mt-1 d-block" style="color:#22c55e;">(031) 8285362</a>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-icon bg-purple-soft"><i class="bi bi-geo-alt-fill"></i></div>
                <div>
                    <h3>Alamat Kampus</h3>
                    <p>Kampus Ketintang Gedung K2, Fakultas Vokasi, Jalan Raya Ketintang, Kec. Gayungan, Kota Surabaya (60231)</p>
                </div>
            </div>

            <div class="mt-4">
                <h4 class="fw-bold mb-3" style="color:var(--text-primary); font-size:1.1rem;">Ikuti Sosial Media Kami</h4>
                <div class="social-links">
                    <a href="https://instagram.com/era24d" target="_blank" class="social-link" title="Instagram 2024D"><i class="bi bi-instagram"></i></a>
                    <a href="https://terapan-ti.vokasi.unesa.ac.id/" target="_blank" class="social-link" title="Website Prodi"><i class="bi bi-globe"></i></a>
                    <a href="#" class="social-link" title="YouTube"><i class="bi bi-youtube"></i></a>
                </div>
            </div>
        </div>

        {{-- Contact Form --}}
        <div class="contact-form-card fade-in delay-2">
            <h2><i class="bi bi-send-fill text-primary me-2"></i> Kirim Pesan</h2>
            <form action="{{ route('kontak.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" class="form-control"
                           value="{{ old('nama', Auth::user()->name) }}"
                           placeholder="Masukkan nama lengkap Anda" required>
                    @error('nama')<span style="color:#ef4444;font-size:.85rem;font-weight:500;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="email">Alamat Email</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email', Auth::user()->email) }}"
                           placeholder="contoh@domain.com" required>
                    @error('email')<span style="color:#ef4444;font-size:.85rem;font-weight:500;">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label for="pesan">Pesan Anda</label>
                    <textarea id="pesan" name="pesan" class="form-control" rows="5"
                              placeholder="Tulis kritik, saran, atau pertanyaan Anda di sini..." required>{{ old('pesan') }}</textarea>
                    @error('pesan')<span style="color:#ef4444;font-size:.85rem;font-weight:500;">{{ $message }}</span>@enderror
                </div>

                <button type="submit" class="btn-submit">
                    Kirim Pesan Sekarang <i class="bi bi-arrow-right-short fs-4"></i>
                </button>
            </form>
        </div>

    </div>
</main>
@endsection
