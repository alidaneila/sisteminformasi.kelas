<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIMA 2024D</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --secondary: #64748b;
            --accent: #4cc9f0; /* Tosca accent for gradient */
            --bg-light: #f8fafc;
            --bg-card: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #475569;
            --border: #e2e8f0;
            --shadow-sm: 0 4px 6px -1px rgba(0,0,0,0.05);
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.1);
            --radius-lg: 20px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dark-mode {
            --bg-light: #0f172a;
            --bg-card: #1e293b;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border: #334155;
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --shadow-sm: 0 4px 6px -1px rgba(0,0,0,0.3);
            --shadow-md: 0 10px 15px -3px rgba(0,0,0,0.4);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg-light); color: var(--text-primary); transition: var(--transition); overflow-x: hidden; }

        /* Split Layout */
        .auth-container {
            display: flex;
            min-height: 100vh;
            width: 100vw;
        }

        /* Left Panel - Form */
        .auth-left {
            flex: 0 0 45%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 3rem 4rem;
            background: var(--bg-card);
            position: relative;
            z-index: 10;
            box-shadow: 10px 0 30px rgba(0,0,0,0.03);
            transition: var(--transition);
        }

        .dark-mode .auth-left {
            box-shadow: 10px 0 30px rgba(0,0,0,0.2);
        }

        .auth-header { margin-bottom: 2.5rem; }
        .auth-logo {
            font-size: 2rem; font-weight: 700; color: var(--primary);
            display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1.5rem; letter-spacing: -0.5px;
        }
        .auth-title { font-size: 2rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; }
        .auth-subtitle { font-size: 1rem; color: var(--text-secondary); }

        .auth-form { display: flex; flex-direction: column; gap: 1.5rem; }
        
        .form-group { position: relative; }
        .form-label { display: block; margin-bottom: 0.5rem; font-size: 0.9rem; font-weight: 500; color: var(--text-primary); }
        
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-icon { position: absolute; left: 1rem; color: var(--text-secondary); font-size: 1.1rem; }
        
        .form-control {
            width: 100%; padding: 0.85rem 1rem 0.85rem 2.8rem;
            background: var(--bg-light); border: 1.5px solid var(--border);
            border-radius: 12px; font-size: 1rem; color: var(--text-primary);
            transition: var(--transition);
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15); background: var(--bg-card);
        }
        
        .password-toggle {
            position: absolute; right: 1rem; cursor: pointer; color: var(--text-secondary);
            font-size: 1.1rem; transition: var(--transition); border: none; background: transparent;
        }
        .password-toggle:hover { color: var(--primary); }

        .form-options { display: flex; justify-content: space-between; align-items: center; font-size: 0.9rem; }
        .custom-checkbox { display: flex; align-items: center; gap: 0.5rem; cursor: pointer; color: var(--text-secondary); }
        .custom-checkbox input { accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer; }
        
        .forgot-link { color: var(--primary); text-decoration: none; font-weight: 500; transition: var(--transition); }
        .forgot-link:hover { text-decoration: underline; color: var(--primary-dark); }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; border: none; padding: 1rem; border-radius: 12px;
            font-size: 1rem; font-weight: 600; cursor: pointer; transition: var(--transition);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
            display: flex; justify-content: center; align-items: center; gap: 0.5rem;
        }
        .btn-submit:hover {
            transform: translateY(-2px); box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4);
        }

        .auth-footer { margin-top: 2rem; text-align: center; font-size: 0.95rem; color: var(--text-secondary); }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 600; transition: var(--transition); }
        .auth-footer a:hover { color: var(--primary-dark); text-decoration: underline; }

        .alert-error {
            background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 1rem; border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 1.5rem; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;
        }
        .alert-success {
            background: rgba(34, 197, 94, 0.1); color: #22c55e; padding: 1rem; border-radius: 12px;
            border: 1px solid rgba(34, 197, 94, 0.2); margin-bottom: 1.5rem; font-size: 0.9rem; display: flex; align-items: center; gap: 0.5rem;
        }

        /* Right Panel - Features */
        .auth-right {
            flex: 1;
            background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
            position: relative; overflow: hidden;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            padding: 4rem; color: white;
        }

        /* Abstract shapes */
        .shape { position: absolute; border-radius: 50%; filter: blur(60px); opacity: 0.6; z-index: 1; }
        .shape-1 { width: 400px; height: 400px; background: #3a0ca3; top: -100px; right: -100px; }
        .shape-2 { width: 300px; height: 300px; background: #7209b7; bottom: -50px; left: -50px; }

        .right-content { position: relative; z-index: 2; width: 100%; max-width: 600px; }
        
        .hero-text { text-align: center; margin-bottom: 3rem; }
        .hero-text h2 { font-size: 2.5rem; font-weight: 700; margin-bottom: 1rem; line-height: 1.2; }
        .hero-text p { font-size: 1.1rem; opacity: 0.9; font-weight: 300; }

        .features-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        
        .feature-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: var(--radius-lg);
            padding: 1.5rem; transition: var(--transition);
        }
        .feature-card:hover { background: rgba(255, 255, 255, 0.15); transform: translateY(-5px); }
        .feature-icon {
            width: 48px; height: 48px; border-radius: 12px; background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-bottom: 1rem;
        }
        .feature-card h3 { font-size: 1.1rem; font-weight: 600; margin-bottom: 0.5rem; }
        .feature-card p { font-size: 0.85rem; opacity: 0.8; line-height: 1.5; }

        /* Dark Mode Toggle */
        .theme-switch-wrapper { position: absolute; top: 2rem; right: 2rem; z-index: 100; }
        .theme-switch {
            display: flex; align-items: center; justify-content: center;
            width: 46px; height: 46px; border-radius: 50%; border: none; cursor: pointer;
            background: var(--bg-light); color: var(--text-primary); border: 1px solid var(--border);
            box-shadow: var(--shadow-sm); transition: var(--transition); font-size: 1.2rem;
        }
        .theme-switch:hover { transform: scale(1.05); box-shadow: var(--shadow-md); background: var(--bg-card); }

        /* Mobile */
        @media (max-width: 992px) {
            .auth-right { display: none; }
            .auth-left { flex: 1; padding: 2rem; align-items: center; }
            .auth-left > div { width: 100%; max-width: 450px; }
            .theme-switch-wrapper { top: 1.5rem; right: 1.5rem; }
        }

        /* Animations */
        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards; opacity: 0; transform: translateY(10px); }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="auth-container">
        
        <!-- Mode Toggle -->
        <div class="theme-switch-wrapper">
            <button class="theme-switch" id="theme-toggle" onclick="toggleTheme()" aria-label="Toggle Dark Mode">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
        </div>

        <!-- Left Form Panel -->
        <div class="auth-left">
            <div>
                <div class="auth-header fade-in">
                    <div class="auth-logo">
                        <i class="bi bi-mortarboard-fill"></i> SIMA 2024D
                    </div>
                    <h1 class="auth-title">Selamat Datang Kembali</h1>
                    <p class="auth-subtitle">Silakan masuk menggunakan NIM dan password Anda.</p>
                </div>

                @if ($errors->any())
                <div class="alert-error fade-in delay-1">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
                @endif

                @if(session('success'))
                <div class="alert-success fade-in delay-1">
                    <i class="bi bi-check-circle-fill"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                <form action="{{ route('login') }}" method="POST" class="auth-form fade-in delay-1">
                    @csrf
                    <div class="form-group">
                        <label class="form-label" for="nim">Nomor Induk Mahasiswa (NIM)</label>
                        <div class="input-wrapper">
                            <i class="bi bi-person input-icon"></i>
                            <input type="text" id="nim" name="nim" class="form-control" value="{{ old('nim') }}" placeholder="Contoh: 22050974001" required autofocus autocomplete="username">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Masukkan password Anda" required autocomplete="current-password">
                            <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon')">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="custom-checkbox">
                            <input type="checkbox" name="remember" id="remember">
                            <span>Ingat Saya</span>
                        </label>
                        <a href="#" class="forgot-link">Lupa kata sandi?</a>
                    </div>

                    <button type="submit" class="btn-submit">
                        Masuk ke Dashboard <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="auth-footer fade-in delay-2">
                    Belum memiliki akun? <a href="{{ route('register') }}">Daftar di sini</a>
                    <div style="margin-top: 1.5rem; padding: 1rem; background: var(--bg-light); border-radius: 12px; font-size: 0.85rem; border: 1px solid var(--border);">
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Info Panel -->
        <div class="auth-right">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            
            <div class="right-content">
                <div class="hero-text fade-in">
                    <h2>Sistem Informasi Terpadu</h2>
                    <p>Kelola aktivitas akademik, pantau performa studi, dan kelola tugas harian Anda dalam satu platform cerdas yang dirancang khusus untuk mahasiswa.</p>
                </div>

                <div class="features-grid">
                    <div class="feature-card fade-in delay-1">
                        <div class="feature-icon"><i class="bi bi-graph-up-arrow"></i></div>
                        <h3>Dashboard Analytics</h3>
                        <p>Pantau perkembangan akademik Anda dengan grafik dan analitik komprehensif.</p>
                    </div>
                    <div class="feature-card fade-in delay-1">
                        <div class="feature-icon"><i class="bi bi-calendar-event"></i></div>
                        <h3>Kalender Terintegrasi</h3>
                        <p>Jangan lewatkan jadwal kuliah dan tenggat waktu tugas penting Anda.</p>
                    </div>
                    <div class="feature-card fade-in delay-2">
                        <div class="feature-icon"><i class="bi bi-journal-check"></i></div>
                        <h3>Study Performance</h3>
                        <p>Rekapitulasi nilai dan IPK untuk strategi belajar yang lebih efektif.</p>
                    </div>
                    <div class="feature-card fade-in delay-2">
                        <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                        <h3>Keamanan Data</h3>
                        <p>Informasi Anda dienkripsi dan disimpan dengan standar keamanan tinggi.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Dark Mode Logic
        const themeToggle = document.getElementById('theme-toggle');
        const icon = themeToggle.querySelector('i');
        
        function setTheme(isDark) {
            if (isDark) {
                document.body.classList.add('dark-mode');
                icon.classList.replace('bi-moon-stars-fill', 'bi-sun-fill');
                localStorage.setItem('darkMode', 'true');
            } else {
                document.body.classList.remove('dark-mode');
                icon.classList.replace('bi-sun-fill', 'bi-moon-stars-fill');
                localStorage.setItem('darkMode', 'false');
            }
        }

        function toggleTheme() {
            const isDark = document.body.classList.contains('dark-mode');
            setTheme(!isDark);
        }

        // Initialize Theme
        const storedTheme = localStorage.getItem('darkMode');
        if (storedTheme === 'true' || (storedTheme === null && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            setTheme(true);
        }

        // Show/Hide Password
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }
    </script>
</body>
</html>
