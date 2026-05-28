@extends('layouts.app')
@section('title', 'Profil Saya - SIMA 2024D')

@push('styles')
<style>
.profile-hero {
  text-align: center; 
  padding: 4rem 2rem;
  background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
  color: white; 
  border-radius: 24px;
  margin-bottom: 3rem; 
  position: relative;
  overflow: hidden; 
  box-shadow: 0 20px 40px rgba(67, 97, 238, 0.2);
  z-index: 1;
}

/* Glassmorphism decorative circles */
.profile-hero::before {
  content: '';
  position: absolute; width: 300px; height: 300px;
  background: rgba(255,255,255,0.1); border-radius: 50%;
  top: -100px; right: -50px; z-index: -1; filter: blur(20px);
}
.profile-hero::after {
  content: '';
  position: absolute; width: 200px; height: 200px;
  background: rgba(255,255,255,0.1); border-radius: 50%;
  bottom: -80px; left: -20px; z-index: -1; filter: blur(15px);
}

.profile-avatar-hero {
  width: 140px; height: 140px;
  background: rgba(255,255,255,0.15);
  backdrop-filter: blur(10px);
  border-radius: 50%; display: flex;
  align-items: center; justify-content: center;
  font-size: 3.5rem; font-weight: 700;
  color: white; margin: 0 auto 1.5rem;
  border: 4px solid rgba(255,255,255,0.4);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
  overflow: hidden; transition: transform 0.3s ease;
}
.profile-avatar-hero:hover { transform: scale(1.05); }
.profile-avatar-hero img { width: 100%; height: 100%; object-fit: cover; }

.profile-hero h1 { 
  font-size: 2.2rem; font-weight: 700; 
  margin-bottom: 0.5rem; text-shadow: 0 2px 4px rgba(0,0,0,0.1); 
  color: #ffffff; /* High contrast */
}
.profile-hero p { 
  font-size: 1.1rem; opacity: 0.95; 
  color: #f8fafc; font-weight: 500;
  display: flex; align-items: center; justify-content: center; gap: 0.5rem;
}

.profile-grid {
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 2rem; margin-top: 2rem;
}

/* Sidebar Profile Card */
.profile-sidebar {
  background: var(--bg-card); padding: 2.5rem 2rem;
  border-radius: 20px; box-shadow: var(--shadow-md);
  height: fit-content; position: sticky; top: 100px;
  border: 1px solid var(--border); transition: var(--transition);
}
.profile-sidebar:hover { box-shadow: 0 15px 30px rgba(0,0,0,0.08); transform: translateY(-3px); }

.profile-sidebar-avatar {
  width: 110px; height: 110px;
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  border-radius: 50%; display: flex; align-items: center;
  justify-content: center; font-size: 2.5rem; font-weight: 700;
  color: white; margin: 0 auto 1.25rem; overflow: hidden;
  box-shadow: 0 8px 15px rgba(67, 97, 238, 0.25);
}
.profile-sidebar-avatar img { width: 100%; height: 100%; object-fit: cover; }
.profile-sidebar h3 { text-align: center; margin-bottom: 0.25rem; font-weight: 700; color: var(--text-primary); }
.profile-sidebar p { text-align: center; color: var(--text-secondary); font-size: 0.95rem; font-weight: 500; }

.meta-info {
  margin-top: 2rem; padding-top: 1.5rem; border-top: 1px dashed var(--border);
}
.meta-item { display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; color: var(--text-secondary); font-size: 0.9rem; }
.meta-icon { 
  width: 32px; height: 32px; border-radius: 8px; 
  background: rgba(67, 97, 238, 0.1); color: var(--primary);
  display: flex; align-items: center; justify-content: center; font-size: 1rem;
}

/* Forms Card */
.profile-card {
  background: var(--bg-card); padding: 2.5rem;
  border-radius: 20px; box-shadow: var(--shadow-sm);
  border: 1px solid var(--border); margin-bottom: 2rem;
  transition: var(--transition);
}
.profile-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); }

.profile-card h3 { 
  margin-bottom: 1.5rem; padding-bottom: 1rem; 
  border-bottom: 2px solid var(--border);
  font-weight: 700; font-size: 1.25rem; color: var(--text-primary);
  display: flex; align-items: center; gap: 0.5rem;
}
.profile-card h3 i { color: var(--primary); }

.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
.form-group { display: flex; flex-direction: column; gap: 0.6rem; margin-bottom: 1.5rem; }
.form-group label { font-weight: 600; color: var(--text-primary); font-size: 0.9rem; }
.form-group input,
.form-group textarea {
  padding: 0.85rem 1.2rem;
  border: 1.5px solid var(--border);
  border-radius: 12px;
  font-size: 0.95rem;
  background: var(--bg-light);
  color: var(--text-primary);
  transition: var(--transition);
  font-family: inherit;
}
.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: var(--primary);
  box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15);
  background: var(--bg-card);
}
.form-group input[disabled] {
  background: rgba(0,0,0,0.03);
  cursor: not-allowed;
  color: var(--text-secondary);
  font-weight: 500; border-color: transparent;
}
.form-group textarea { resize: vertical; min-height: 120px; }

.btn-save {
  background: linear-gradient(135deg, var(--primary), var(--primary-dark));
  color: white; border: none; padding: 0.9rem 2rem;
  border-radius: 12px; font-size: 0.95rem;
  font-weight: 600; cursor: pointer;
  transition: var(--transition);
  display: inline-flex; align-items: center; gap: 0.5rem;
  box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
}
.btn-save:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(67, 97, 238, 0.4); }

.dark-mode .form-group input[disabled] { background: rgba(255,255,255,0.03); }

@media(max-width: 992px){
  .profile-grid { grid-template-columns: 1fr; }
  .profile-sidebar { position: static; margin-bottom: 2rem; }
}
@media(max-width: 768px){
  .form-row { grid-template-columns: 1fr; gap: 0; }
  .profile-hero { padding: 3rem 1.5rem; }
}
</style>
@endpush

@section('content')
<main class="container py-4">

  {{-- Hero --}}
  <div class="profile-hero fade-in">
    <div class="profile-avatar-hero">
      <img id="heroAvatarImg" src="{{ Auth::user()->profile_picture ? asset('uploads/' . Auth::user()->profile_picture) : '' }}" alt="Foto Profil" style="display: {{ Auth::user()->profile_picture ? 'block' : 'none' }};">
      <span id="heroAvatarPlaceholder" style="display: {{ Auth::user()->profile_picture ? 'none' : 'block' }};">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
    </div>
    <h1>{{ Auth::user()->name }}</h1>
    <p><i class="bi bi-person-badge"></i> {{ Auth::user()->nim }} &nbsp;|&nbsp; <i class="bi bi-building"></i> Manajemen Informatika UNESA</p>
  </div>

  @if(session('success'))
    <div class="alert alert-success d-flex align-items-center gap-2 fade-in" style="border-radius:12px; border:none; background:rgba(34, 197, 94, 0.1); color:#16a34a; font-weight:500;">
      <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
    </div>
  @endif

  <div class="profile-grid">

    {{-- Sidebar --}}
    <div class="profile-sidebar fade-in delay-1">
      <div class="profile-sidebar-avatar">
        <img id="sidebarAvatarImg" src="{{ Auth::user()->profile_picture ? asset('uploads/' . Auth::user()->profile_picture) : '' }}" alt="Foto Profil" style="display: {{ Auth::user()->profile_picture ? 'block' : 'none' }};">
        <span id="sidebarAvatarPlaceholder" style="display: {{ Auth::user()->profile_picture ? 'none' : 'block' }};">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
      </div>
      <h3>{{ Auth::user()->name }}</h3>
      <p>{{ Auth::user()->nim }}</p>
      
      <div class="meta-info">
        <div class="meta-item">
          <div class="meta-icon"><i class="bi bi-envelope"></i></div>
          <span>{{ Auth::user()->email ?? 'Email belum diatur' }}</span>
        </div>
        <div class="meta-item">
          <div class="meta-icon"><i class="bi bi-telephone"></i></div>
          <span>{{ Auth::user()->phone ?? 'Telepon belum diatur' }}</span>
        </div>
        <div class="meta-item">
          <div class="meta-icon"><i class="bi bi-calendar-check"></i></div>
          <span>Bergabung: {{ Auth::user()->created_at ? \Carbon\Carbon::parse(Auth::user()->created_at)->isoFormat('D MMMM Y') : '-' }}</span>
        </div>
      </div>
    </div>

    {{-- Main --}}
    <div>
      {{-- Form Edit Profil --}}
      <div class="profile-card fade-in delay-2">
        <h3><i class="bi bi-person-lines-fill"></i> Informasi Pribadi</h3>
        <form action="{{ route('profile.update') }}" method="POST">
          @csrf @method('PUT')
          <div class="form-row">
            <div class="form-group">
              <label>Nomor Induk Mahasiswa (NIM)</label>
              <input type="text" value="{{ Auth::user()->nim }}" disabled>
            </div>
            <div class="form-group">
              <label>Nama Lengkap</label>
              <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}" required>
              @error('name')<span style="color:#ef4444;font-size:.8rem;font-weight:500;">{{ $message }}</span>@enderror
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Alamat Email</label>
              <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}" placeholder="email@contoh.com">
              @error('email')<span style="color:#ef4444;font-size:.8rem;font-weight:500;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
              <label>Nomor Telepon</label>
              <input type="text" name="phone" value="{{ old('phone', Auth::user()->phone) }}" placeholder="08xxxxxxxxxx">
            </div>
          </div>
          <div class="form-group">
            <label>Biografi Singkat (Bio)</label>
            <textarea name="bio" placeholder="Ceritakan sedikit tentang dirimu...">{{ old('bio', Auth::user()->bio) }}</textarea>
          </div>
          <button type="submit" class="btn-save"><i class="bi bi-save"></i> Simpan Perubahan</button>
        </form>
      </div>

      {{-- Form Ganti Password --}}
      <div class="profile-card fade-in delay-2">
        <h3><i class="bi bi-shield-lock"></i> Keamanan & Password</h3>
        <form action="{{ route('profile.password') }}" method="POST">
          @csrf @method('PUT')
          <div class="form-group">
            <label>Password Lama</label>
            <input type="password" name="current_password" placeholder="Masukkan password saat ini" required>
            @error('current_password')<span style="color:#ef4444;font-size:.8rem;font-weight:500;">{{ $message }}</span>@enderror
          </div>
          <div class="form-row">
            <div class="form-group">
              <label>Password Baru</label>
              <input type="password" name="new_password" placeholder="Buat password baru" required>
              @error('new_password')<span style="color:#ef4444;font-size:.8rem;font-weight:500;">{{ $message }}</span>@enderror
            </div>
            <div class="form-group">
              <label>Konfirmasi Password Baru</label>
              <input type="password" name="new_password_confirmation" placeholder="Ulangi password baru" required>
            </div>
          </div>
          <button type="submit" class="btn-save"><i class="bi bi-key"></i> Perbarui Password</button>
        </form>
      </div>

      {{-- Upload Foto --}}
      <div class="profile-card fade-in delay-2">
        <h3><i class="bi bi-camera"></i> Foto Profil</h3>
        <form id="avatarUploadForm" enctype="multipart/form-data">
          @csrf
          <div class="form-group text-center">
            <div id="avatarPreviewContainer" onclick="document.getElementById('photoInput').click()" style="width: 130px; height: 130px; border-radius: 50%; border: 3px dashed var(--primary); margin: 0 auto 1.5rem; display: flex; align-items: center; justify-content: center; overflow: hidden; background: rgba(67, 97, 238, 0.05); cursor: pointer; transition: all 0.3s;">
              <img id="avatarPreview" src="{{ Auth::user()->profile_picture ? asset('uploads/' . Auth::user()->profile_picture) : '' }}" style="width: 100%; height: 100%; object-fit: cover; display: {{ Auth::user()->profile_picture ? 'block' : 'none' }};">
              <i id="avatarPlaceholderIcon" class="bi bi-cloud-arrow-up text-primary" style="font-size: 2.5rem; display: {{ Auth::user()->profile_picture ? 'none' : 'block' }};"></i>
            </div>
            <input type="file" id="photoInput" name="photo" accept="image/png, image/jpeg, image/jpg" style="display: none;" onchange="previewAvatar(event)">
            <p id="uploadError" class="text-danger" style="font-size: 0.85rem; display: none; font-weight: 500;"></p>
          </div>
          <p style="color:var(--text-secondary);font-size:.85rem;margin-bottom:1.5rem; text-align: center;">
            <i class="bi bi-info-circle text-primary"></i> Klik area lingkaran di atas untuk memilih foto. Format: JPG/PNG, Maks: 2MB.
          </p>
          <button type="button" class="btn-save w-100 justify-content-center" onclick="uploadAvatar()" id="uploadBtn">
            <i class="bi bi-cloud-arrow-up"></i> Simpan Foto Profil
          </button>
        </form>
      </div>
    </div>
  </div>
</main>
@endsection

@push('scripts')
<script>
function previewAvatar(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('avatarPreview');
    const placeholder = document.getElementById('avatarPlaceholderIcon');
    const errorMsg = document.getElementById('uploadError');
    
    errorMsg.style.display = 'none';

    if (file) {
        // Validate type
        if (!['image/jpeg', 'image/png', 'image/jpg'].includes(file.type)) {
            errorMsg.textContent = 'Harap pilih file gambar (JPG/PNG).';
            errorMsg.style.display = 'block';
            event.target.value = '';
            return;
        }
        // Validate size (2MB)
        if (file.size > 2 * 1024 * 1024) {
            errorMsg.textContent = 'Ukuran file tidak boleh lebih dari 2MB.';
            errorMsg.style.display = 'block';
            event.target.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
            placeholder.style.display = 'none';
        }
        reader.readAsDataURL(file);
    }
}

function uploadAvatar() {
    const fileInput = document.getElementById('photoInput');
    const file = fileInput.files[0];
    const errorMsg = document.getElementById('uploadError');
    const btn = document.getElementById('uploadBtn');

    if (!file) {
        errorMsg.textContent = 'Pilih foto terlebih dahulu dengan mengklik area di atas.';
        errorMsg.style.display = 'block';
        return;
    }

    const formData = new FormData(document.getElementById('avatarUploadForm'));
    const url = "{{ route('profile.photo') }}";

    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Mengunggah...';
    btn.disabled = true;

    fetch(url, {
        method: 'POST',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        btn.innerHTML = '<i class="bi bi-check-circle"></i> Berhasil Disimpan!';
        btn.style.background = '#10b981';
        
        setTimeout(() => {
            btn.innerHTML = '<i class="bi bi-cloud-arrow-up"></i> Simpan Foto Profil';
            btn.style.background = '';
            btn.disabled = false;
        }, 2000);

        if (data.success) {
            // Update all avatar images across the page real-time
            const url = data.photo_url + '?t=' + new Date().getTime(); // Prevent caching
            
            // Hero
            document.getElementById('heroAvatarImg').src = url;
            document.getElementById('heroAvatarImg').style.display = 'block';
            document.getElementById('heroAvatarPlaceholder').style.display = 'none';
            
            // Sidebar
            document.getElementById('sidebarAvatarImg').src = url;
            document.getElementById('sidebarAvatarImg').style.display = 'block';
            document.getElementById('sidebarAvatarPlaceholder').style.display = 'none';

            // Navbar
            document.getElementById('navAvatarImg').src = url;
            document.getElementById('navAvatarImg').style.display = 'block';
            document.getElementById('navAvatarPlaceholder').style.display = 'none';
            
            // Also animate them to show feedback
            document.querySelectorAll('.user-avatar, #heroAvatarImg, #sidebarAvatarImg').forEach(img => {
                img.style.transform = 'scale(1.1)';
                img.style.transition = 'transform 0.3s';
                setTimeout(() => img.style.transform = 'scale(1)', 300);
            });
        } else {
            errorMsg.textContent = data.message || 'Terjadi kesalahan.';
            errorMsg.style.display = 'block';
            btn.disabled = false;
        }
    })
    .catch(err => {
        console.error(err);
        errorMsg.textContent = 'Gagal terhubung ke server.';
        errorMsg.style.display = 'block';
        btn.innerHTML = '<i class="bi bi-cloud-arrow-up"></i> Simpan Foto Profil';
        btn.disabled = false;
    });
}
</script>
