<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'SIMA 2024D')</title>
  
  <!-- Fonts & Icons -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  
  <!-- Base Style (using existing but modernized) -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  
  <style>
    /* ─── SIDEBAR LAYOUT STYLES ─── */
    :root {
      --sidebar-width: 260px;
      --sidebar-bg: var(--bg-card);
      --sidebar-hover: rgba(67, 97, 238, 0.08);
      --sidebar-active: rgba(67, 97, 238, 0.15);
      --navbar-height: 70px;
    }
    
    .dark-mode {
      --sidebar-bg: #1e293b;
      --sidebar-hover: rgba(59, 130, 246, 0.15);
      --sidebar-active: rgba(59, 130, 246, 0.25);
    }

    body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-primary); margin: 0; padding: 0; overflow-x: hidden; }
    
    /* Wrapper */
    .app-wrapper {
      display: flex;
      min-height: 100vh;
      width: 100vw;
    }

    /* Sidebar */
    .sidebar {
      width: var(--sidebar-width);
      background: var(--sidebar-bg);
      border-right: 1px solid var(--border);
      position: fixed;
      top: 0; left: 0; bottom: 0;
      z-index: 1040;
      display: flex;
      flex-direction: column;
      transition: var(--transition);
    }
    
    .sidebar-header {
      height: var(--navbar-height);
      display: flex; align-items: center; justify-content: center;
      border-bottom: 1px solid var(--border);
      font-size: 1.5rem; font-weight: 700; color: var(--primary);
      text-decoration: none;
    }
    .sidebar-header i { margin-right: 0.5rem; }
    
    .sidebar-menu {
      flex: 1; overflow-y: auto; padding: 1.5rem 1rem;
      display: flex; flex-direction: column; gap: 0.25rem;
    }
    .sidebar-menu::-webkit-scrollbar { width: 5px; }
    .sidebar-menu::-webkit-scrollbar-thumb { background: var(--border); border-radius: 10px; }
    
    .menu-label { font-size: 0.75rem; text-transform: uppercase; font-weight: 600; color: var(--text-secondary); margin: 1rem 0 0.5rem 0.5rem; letter-spacing: 0.5px; }
    
    .menu-item {
      display: flex; align-items: center; gap: 0.75rem;
      padding: 0.75rem 1rem;
      color: var(--text-secondary);
      text-decoration: none;
      font-weight: 500; font-size: 0.95rem;
      border-radius: 10px;
      transition: var(--transition);
    }
    .menu-item:hover { background: var(--sidebar-hover); color: var(--primary); }
    .menu-item.active { background: var(--sidebar-active); color: var(--primary); font-weight: 600; }
    .menu-item i { font-size: 1.1rem; }

    /* Main Content */
    .main-content {
      flex: 1;
      margin-left: var(--sidebar-width);
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      transition: var(--transition);
      background: var(--bg-light);
    }

    /* Sticky Navbar */
    .sticky-navbar {
      height: var(--navbar-height);
      background: var(--bg-card); /* Glassmorphism effect */
      backdrop-filter: blur(10px);
      border-bottom: 1px solid var(--border);
      position: sticky; top: 0; z-index: 1030;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 2rem;
    }

    .nav-left { display: flex; align-items: center; gap: 1rem; }
    .mobile-toggle { display: none; background: none; border: none; font-size: 1.5rem; color: var(--text-primary); cursor: pointer; }
    .page-title { font-size: 1.25rem; font-weight: 600; margin: 0; color: var(--text-primary); }

    .nav-right { display: flex; align-items: center; gap: 1.5rem; }

    /* Modern Glassmorphism Theme Switch */
    .theme-switch {
      display: flex; align-items: center; justify-content: center;
      width: 40px; height: 40px; border-radius: 50%;
      background: rgba(128, 128, 128, 0.1); border: 1px solid rgba(128, 128, 128, 0.2);
      color: var(--text-primary); cursor: pointer; transition: var(--transition);
      backdrop-filter: blur(5px);
    }
    .theme-switch:hover { transform: scale(1.05); background: rgba(128, 128, 128, 0.2); }

    /* User Profile */
    .user-profile { 
      display: flex; align-items: center; gap: 0.85rem; cursor: pointer; position: relative; 
      padding: 0.5rem 0.75rem; border-radius: 12px; transition: var(--transition);
      background: rgba(67, 97, 238, 0.03); border: 1px solid transparent;
    }
    .user-profile:hover { background: rgba(67, 97, 238, 0.08); border-color: rgba(67, 97, 238, 0.1); }
    .dark-mode .user-profile:hover { background: rgba(59, 130, 246, 0.1); border-color: rgba(59, 130, 246, 0.2); }
    
    .user-avatar { width: 42px; height: 42px; border-radius: 50%; object-fit: cover; border: 2px solid var(--primary); flex-shrink: 0; }
    .user-avatar-placeholder { 
      width: 42px; height: 42px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      color: white; display: flex; align-items: center; justify-content: center; font-weight: 600; font-size: 1.1rem; flex-shrink: 0;
    }
    .nav-user-info { display: flex; flex-direction: column; max-width: 250px; justify-content: center; overflow: hidden; }
    .nav-user-name { font-weight: 600; font-size: 0.95rem; line-height: 1.2; color: var(--text-primary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 0.1rem; }
    .nav-user-role { font-size: 0.8rem; color: var(--text-secondary); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    
    .dropdown-menu-modern {
      position: absolute; top: calc(100% + 10px); right: 0;
      background: var(--bg-card); border: 1px solid var(--border);
      border-radius: 12px; box-shadow: var(--shadow-md);
      min-width: 200px; opacity: 0; visibility: hidden; transform: translateY(-10px);
      transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      padding: 0.5rem 0;
    }
    .user-profile:hover .dropdown-menu-modern, .user-profile:focus-within .dropdown-menu-modern {
      opacity: 1; visibility: visible; transform: translateY(0);
    }
    .dropdown-item-modern {
      padding: 0.75rem 1.25rem; display: flex; align-items: center; gap: 0.5rem;
      color: var(--text-primary); text-decoration: none; font-size: 0.9rem; font-weight: 500;
      transition: background 0.2s;
    }
    .dropdown-item-modern:hover { background: var(--sidebar-hover); color: var(--primary); }
    .dropdown-divider { border-top: 1px solid var(--border); margin: 0.5rem 0; }
    .logout-btn { width: 100%; text-align: left; background: none; border: none; color: #ef4444; }
    .logout-btn:hover { background: rgba(239, 68, 68, 0.1); color: #ef4444; }

    /* Content Area */
    .content-area {
      padding: 2rem;
      flex: 1;
    }

    /* Footer */
    .app-footer {
      padding: 1.5rem 2rem;
      text-align: center;
      color: var(--text-secondary);
      font-size: 0.85rem;
      border-top: 1px solid var(--border);
      background: var(--bg-card);
    }

    /* Mobile Responsive */
    @media (max-width: 992px) {
      .sidebar { transform: translateX(-100%); }
      .sidebar.show { transform: translateX(0); box-shadow: 5px 0 25px rgba(0,0,0,0.1); }
      .main-content { margin-left: 0; }
      .mobile-toggle { display: block; }
      .nav-user-info { display: none; }
      .content-area { padding: 1.5rem 1rem; }
      
      /* Overlay */
      .sidebar-overlay {
        position: fixed; top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.5); z-index: 1035;
        opacity: 0; visibility: hidden; transition: var(--transition);
      }
      .sidebar-overlay.show { opacity: 1; visibility: visible; }
    }

    /* Micro-animations */
    .fade-enter { animation: fadeEnter 0.5s ease-out forwards; }
    @keyframes fadeEnter { from { opacity: 0; transform: translateY(15px); } to { opacity: 1; transform: translateY(0); } }
  </style>
  @stack('styles')
</head>
<body>

@auth
<div class="app-wrapper">
  
  <!-- Sidebar Overlay for Mobile -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <a href="{{ route('home') }}" class="sidebar-header text-decoration-none">
      <i class="bi bi-mortarboard-fill"></i> SIMA 2024D
    </a>
    
    <div class="sidebar-menu">
      <div class="menu-label">Menu Utama</div>
      <a href="{{ route('home') }}" class="menu-item {{ request()->routeIs('home') ? 'active' : '' }}">
        <i class="bi bi-house-door"></i> Dashboard
      </a>
      <a href="{{ route('tentang') }}" class="menu-item {{ request()->routeIs('tentang') ? 'active' : '' }}">
        <i class="bi bi-info-circle"></i> Tentang
      </a>

      <div class="menu-label mt-3">Aktivitas</div>
      <a href="{{ route('jadwal') }}" class="menu-item {{ request()->routeIs('jadwal') ? 'active' : '' }}">
        <i class="bi bi-calendar-week"></i> Jadwal Kuliah
      </a>
      <a href="{{ route('pengumuman') }}" class="menu-item {{ request()->routeIs('pengumuman') ? 'active' : '' }}">
        <i class="bi bi-megaphone"></i> Pengumuman
      </a>
      <a href="{{ route('tasks.index') }}" class="menu-item {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
        <i class="bi bi-list-task"></i> My Task List
      </a>
      
      <div class="menu-label mt-3">Akademik</div>
      <a href="{{ route('analytics') }}" class="menu-item {{ request()->routeIs('analytics') ? 'active' : '' }}">
        <i class="bi bi-graph-up"></i> Analytics
      </a>
      <a href="{{ route('study-performance.index') }}" class="menu-item {{ request()->routeIs('study-performance.*') ? 'active' : '' }}">
        <i class="bi bi-journal-check"></i> Study Performance
      </a>
      <a href="{{ route('calendar.index') }}" class="menu-item {{ request()->routeIs('calendar.*') ? 'active' : '' }}">
        <i class="bi bi-calendar-event"></i> Kalender Akademik
      </a>

      <div class="menu-label mt-3">Lainnya</div>
      <a href="{{ route('galeri') }}" class="menu-item {{ request()->routeIs('galeri') ? 'active' : '' }}">
        <i class="bi bi-images"></i> Galeri
      </a>
      <a href="{{ route('anggota') }}" class="menu-item {{ request()->routeIs('anggota') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Anggota Kelas
      </a>
      <a href="{{ route('kontak') }}" class="menu-item {{ request()->routeIs('kontak') ? 'active' : '' }}">
        <i class="bi bi-envelope"></i> Kontak
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <div class="main-content">
    
    <!-- Sticky Navbar -->
    <nav class="sticky-navbar">
      <div class="nav-left">
        <button class="mobile-toggle" onclick="toggleSidebar()">
          <i class="bi bi-list"></i>
        </button>
        <h1 class="page-title">@yield('title', 'Beranda')</h1>
      </div>

      <div class="nav-right">
        <!-- Dark Mode Toggle -->
        <button class="theme-switch" id="theme-toggle" onclick="toggleTheme()" aria-label="Toggle Dark Mode">
          <i class="bi bi-moon-stars-fill"></i>
        </button>

        <!-- User Profile -->
        <div class="user-profile" tabindex="0">
          <img id="navAvatarImg" src="{{ Auth::user()->profile_picture ? asset('uploads/' . Auth::user()->profile_picture) : '' }}" class="user-avatar" style="display: {{ Auth::user()->profile_picture ? 'block' : 'none' }};" alt="Avatar">
          <div id="navAvatarPlaceholder" class="user-avatar-placeholder" style="display: {{ Auth::user()->profile_picture ? 'none' : 'flex' }};">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
          <div class="nav-user-info">
            <span class="nav-user-name">{{ Auth::user()->name }}</span>
            <span class="nav-user-role">{{ Auth::user()->nim }}</span>
          </div>

          <!-- Modern Dropdown -->
          <div class="dropdown-menu-modern">
            <a href="{{ route('profile') }}" class="dropdown-item-modern">
              <i class="bi bi-person"></i> Profil Saya
            </a>
            <a href="{{ route('analytics') }}" class="dropdown-item-modern">
              <i class="bi bi-graph-up"></i> Analytics
            </a>
            <div class="dropdown-divider"></div>
            <form action="{{ route('logout') }}" method="POST">
              @csrf
              <button type="submit" class="dropdown-item-modern logout-btn">
                <i class="bi bi-box-arrow-right"></i> Keluar
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <!-- Page Content -->
    <main class="content-area fade-enter">
      @yield('content')
    </main>

    <!-- Footer -->
    <footer class="app-footer">
      &copy; {{ date('Y') }} SIMA 2024D – Sistem Informasi Mahasiswa Terpadu. All rights reserved.
    </footer>
  </div>
</div>
@else
  <!-- Guest Fallback Layout -->
  @yield('content')
@endauth

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.css"></script>
<script>
  // Mobile Sidebar Toggle
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('show');
    document.getElementById('sidebarOverlay').classList.toggle('show');
  }

  // Dark Mode Logic (Premium Glassmorphism Switch)
  const themeToggle = document.getElementById('theme-toggle');
  const icon = themeToggle ? themeToggle.querySelector('i') : null;
  
  function setTheme(isDark) {
    if (isDark) {
      document.body.classList.add('dark-mode');
      if (icon) icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
      localStorage.setItem('darkMode', 'true');
    } else {
      document.body.classList.remove('dark-mode');
      if (icon) icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
      localStorage.setItem('darkMode', 'false');
    }
  }

  function toggleTheme() {
    setTheme(!document.body.classList.contains('dark-mode'));
  }

  // Init theme
  const storedTheme = localStorage.getItem('darkMode');
  if (storedTheme === 'true' || (storedTheme === null && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    setTheme(true);
  }
</script>
@stack('scripts')
</body>
</html>