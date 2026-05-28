@extends('layouts.app')
@section('title', 'Galeri - SIMA 2024D')

@push('styles')
<style>
.galeri-container { padding: 2rem 0; }
.galeri-header {
    display: flex; justify-content: space-between; align-items: flex-end;
    margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem;
}
.galeri-title h2 { font-size: 1.8rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text-primary); }
.galeri-title p { color: var(--text-secondary); margin: 0; }

/* Upload Area */
.upload-card {
    background: var(--bg-card); border-radius: 16px; padding: 2rem;
    box-shadow: var(--shadow-sm); border: 1px dashed var(--primary);
    margin-bottom: 2.5rem; transition: var(--transition);
}
.upload-card:hover { box-shadow: var(--shadow-md); border-style: solid; }
.upload-area {
    display: flex; flex-direction: column; align-items: center; justify-content: center;
    padding: 2rem; background: rgba(67, 97, 238, 0.03); border-radius: 12px;
    cursor: pointer; transition: var(--transition);
}
.upload-area:hover { background: rgba(67, 97, 238, 0.08); }
.upload-area i { font-size: 3rem; color: var(--primary); margin-bottom: 1rem; }
.upload-area p { font-weight: 500; color: var(--text-primary); margin-bottom: 0.5rem; }
.upload-area span { font-size: 0.85rem; color: var(--text-secondary); }

/* Image Previews */
.preview-container {
    display: flex; flex-wrap: wrap; gap: 1rem; margin-top: 1.5rem;
}
.preview-item {
    position: relative; width: 100px; height: 100px; border-radius: 10px; overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}
.preview-item img { width: 100%; height: 100%; object-fit: cover; }
.preview-item .remove-btn {
    position: absolute; top: 5px; right: 5px; background: rgba(239, 68, 68, 0.9);
    color: white; border: none; border-radius: 50%; width: 20px; height: 20px;
    font-size: 10px; display: flex; align-items: center; justify-content: center;
    cursor: pointer;
}

/* Gallery Grid */
.gallery-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
    gap: 1.5rem;
}
.gallery-item {
    position: relative; border-radius: 16px; overflow: hidden; aspect-ratio: 4/3;
    box-shadow: var(--shadow-sm); cursor: pointer; transition: var(--transition);
    background: var(--bg-card);
}
.gallery-item:hover { transform: translateY(-5px); box-shadow: var(--shadow-md); }
.gallery-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s ease; }
.gallery-item:hover .gallery-img { transform: scale(1.08); }

.gallery-overlay {
    position: absolute; bottom: 0; left: 0; right: 0;
    background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
    padding: 2rem 1.5rem 1.5rem; color: white;
    transform: translateY(20px); opacity: 0; transition: var(--transition);
    display: flex; justify-content: space-between; align-items: flex-end;
}
.gallery-item:hover .gallery-overlay { transform: translateY(0); opacity: 1; }
.gallery-caption { font-weight: 600; font-size: 0.95rem; line-height: 1.3; margin-right: 1rem; }

.btn-delete {
    background: rgba(239, 68, 68, 0.9); color: white; border: none;
    width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center;
    justify-content: center; cursor: pointer; transition: var(--transition); z-index: 10;
}
.btn-delete:hover { background: #ef4444; transform: scale(1.1); }

/* Lightbox */
.lightbox-modal {
    display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
    background: rgba(0,0,0,0.9); z-index: 9999; align-items: center; justify-content: center;
    opacity: 0; transition: opacity 0.3s ease;
}
.lightbox-modal.show { opacity: 1; }
.lightbox-content { position: relative; max-width: 90vw; max-height: 90vh; }
.lightbox-img { max-width: 100%; max-height: 80vh; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.5); }
.lightbox-caption-text { color: white; text-align: center; margin-top: 1rem; font-size: 1.1rem; font-weight: 500; }
.lightbox-close { position: absolute; top: -40px; right: 0; background: none; border: none; color: white; font-size: 2rem; cursor: pointer; }
.lightbox-nav { position: absolute; top: 50%; transform: translateY(-50%); background: rgba(255,255,255,0.1); border: none; color: white; width: 50px; height: 50px; border-radius: 50%; font-size: 1.5rem; cursor: pointer; transition: var(--transition); display: flex; align-items: center; justify-content: center; }
.lightbox-nav:hover { background: rgba(255,255,255,0.3); }
.lightbox-prev { left: -70px; }
.lightbox-next { right: -70px; }
@media (max-width: 768px) {
    .lightbox-prev { left: 10px; }
    .lightbox-next { right: 10px; }
}
</style>
@endpush

@section('content')
<main class="container galeri-container">

    <div class="galeri-header fade-in">
        <div class="galeri-title">
            <h2><i class="bi bi-images text-primary me-2"></i> Galeri Kegiatan</h2>
            <p>Momen dan dokumentasi kelas 2024D Prodi Manajemen Informatika UNESA.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2 fade-in mb-4" style="border-radius:12px; border:none; background:rgba(34, 197, 94, 0.1); color:#16a34a; font-weight:500;">
            <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger fade-in mb-4" style="border-radius:12px; border:none; background:rgba(239, 68, 68, 0.1); color:#ef4444;">
            <ul class="mb-0">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Upload (Admin / All Users can upload) --}}
    <div class="upload-card fade-in delay-1">
        <form action="{{ route('galeri.store') }}" method="POST" enctype="multipart/form-data" id="upload-form">
            @csrf
            <div class="row align-items-center">
                <div class="col-md-7">
                    <div class="upload-area" onclick="document.getElementById('file-input').click()">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <p>Klik atau Drag & Drop foto ke sini</p>
                        <span>Mendukung file JPG, JPEG, PNG (Maks. 2MB)</span>
                    </div>
                    <input type="file" name="photos[]" id="file-input" multiple accept="image/jpeg, image/png, image/jpg" style="display: none;" onchange="previewImages()">
                </div>
                <div class="col-md-5 mt-4 mt-md-0">
                    <label class="fw-semibold mb-2" style="color:var(--text-primary);">Keterangan (Opsional)</label>
                    <textarea name="caption" class="form-control" rows="3" placeholder="Tambahkan deskripsi foto... (Akan diterapkan ke semua foto yang diunggah)" style="background:var(--bg-light); border-color:var(--border); color:var(--text-primary); border-radius:12px;"></textarea>
                    <button type="submit" class="btn btn-primary w-100 mt-3" style="border-radius:12px; padding:0.8rem; font-weight:600; background:linear-gradient(135deg, var(--primary), var(--primary-dark)); border:none; color: white;">
                        <i class="bi bi-cloud-upload-fill me-2"></i> Unggah Foto
                    </button>
                </div>
            </div>
            <div class="preview-container" id="preview-container"></div>
        </form>
    </div>

    {{-- Gallery Grid --}}
    <div class="gallery-grid" id="gallery-grid">
        @forelse($galeri as $i => $img)
        <div class="gallery-item fade-in" style="animation-delay:{{ ($i % 5) * 0.1 }}s;">
            <img src="{{ asset('storage/galeri/' . $img->gambar) }}" alt="{{ $img->caption }}" class="gallery-img" onclick="openLightbox({{ $i }})">
            
            <div class="gallery-overlay">
                <div class="gallery-caption">{{ $img->caption ?: 'Dokumentasi ' . $img->created_at->format('d M Y') }}</div>
                <form action="{{ route('galeri.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus foto ini?');">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-delete" title="Hapus Foto">
                        <i class="bi bi-trash3-fill"></i>
                    </button>
                </form>
            </div>
        </div>
        @empty
        <div class="col-12 text-center py-5 fade-in delay-2" style="grid-column: 1 / -1;">
            <i class="bi bi-images fs-1 text-secondary opacity-50 mb-3 d-block"></i>
            <h5 class="fw-semibold" style="color:var(--text-primary);">Belum ada foto di galeri</h5>
            <p class="text-secondary">Ayo unggah momen pertama kelas 2024D!</p>
        </div>
        @endforelse
    </div>

</main>

{{-- Lightbox --}}
<div id="lightbox" class="lightbox-modal">
    <div class="lightbox-content">
        <button class="lightbox-close" onclick="closeLightbox()">&times;</button>
        <button class="lightbox-nav lightbox-prev" onclick="changePhoto(-1)"><i class="bi bi-chevron-left"></i></button>
        <img id="lightbox-img" class="lightbox-img" src="" alt="">
        <div class="lightbox-caption-text" id="lightbox-caption"></div>
        <button class="lightbox-nav lightbox-next" onclick="changePhoto(1)"><i class="bi bi-chevron-right"></i></button>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Data for Lightbox
const galeriData = [
    @foreach($galeri as $img)
    { 
        src: "{{ asset('storage/galeri/' . $img->gambar) }}", 
        alt: "{{ addslashes($img->caption ?: 'Dokumentasi ' . $img->created_at->format('d M Y')) }}" 
    },
    @endforeach
];

let currentIdx = 0;

function openLightbox(idx) {
    if(galeriData.length === 0) return;
    currentIdx = idx;
    updateLightbox();
    const lb = document.getElementById('lightbox');
    lb.style.display = 'flex';
    setTimeout(() => lb.classList.add('show'), 10);
}

function closeLightbox(e) {
    const lb = document.getElementById('lightbox');
    lb.classList.remove('show');
    setTimeout(() => lb.style.display = 'none', 300);
}

function changePhoto(dir) {
    if(galeriData.length === 0) return;
    currentIdx = (currentIdx + dir + galeriData.length) % galeriData.length;
    updateLightbox();
}

function updateLightbox() {
    const img = document.getElementById('lightbox-img');
    img.style.opacity = '0.5';
    setTimeout(() => {
        img.src = galeriData[currentIdx].src;
        img.alt = galeriData[currentIdx].alt;
        document.getElementById('lightbox-caption').textContent = galeriData[currentIdx].alt;
        img.style.opacity = '1';
    }, 150);
}

// Close lightbox on outside click
document.getElementById('lightbox').addEventListener('click', function(e) {
    if (e.target === this) closeLightbox();
});

// Keyboard navigation
document.addEventListener('keydown', e => {
    if (document.getElementById('lightbox').style.display === 'flex') {
        if (e.key === 'ArrowLeft') changePhoto(-1);
        if (e.key === 'ArrowRight') changePhoto(1);
        if (e.key === 'Escape') closeLightbox();
    }
});

// File Preview Logic
function previewImages() {
    const fileInput = document.getElementById('file-input');
    const container = document.getElementById('preview-container');
    container.innerHTML = '';
    
    if (fileInput.files) {
        Array.from(fileInput.files).forEach((file, index) => {
            const reader = new FileReader();
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item fade-in';
                div.innerHTML = `
                    <img src="${e.target.result}" alt="Preview">
                `;
                container.appendChild(div);
            }
            reader.readAsDataURL(file);
        });
    }
}

// Drag & Drop
const uploadArea = document.querySelector('.upload-area');
const fileInput = document.getElementById('file-input');

uploadArea.addEventListener('dragover', (e) => {
    e.preventDefault();
    uploadArea.style.background = 'rgba(67, 97, 238, 0.1)';
    uploadArea.style.border = '2px dashed var(--primary)';
});

uploadArea.addEventListener('dragleave', (e) => {
    e.preventDefault();
    uploadArea.style.background = 'rgba(67, 97, 238, 0.03)';
    uploadArea.style.border = 'none';
});

uploadArea.addEventListener('drop', (e) => {
    e.preventDefault();
    uploadArea.style.background = 'rgba(67, 97, 238, 0.03)';
    uploadArea.style.border = 'none';
    if(e.dataTransfer.files.length > 0) {
        fileInput.files = e.dataTransfer.files;
        previewImages();
    }
});
</script>
@endpush