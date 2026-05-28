<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIMA 2024D</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --secondary: #64748b;
            --accent: #4cc9f0;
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

        .auth-container { display: flex; min-height: 100vh; width: 100vw; }

        /* Left Panel - Form */
        .auth-left {
            flex: 0 0 45%; display: flex; flex-direction: column; justify-content: center;
            padding: 3rem 4rem; background: var(--bg-card); position: relative; z-index: 10;
            box-shadow: 10px 0 30px rgba(0,0,0,0.03); transition: var(--transition); overflow-y: auto;
        }

        .dark-mode .auth-left { box-shadow: 10px 0 30px rgba(0,0,0,0.2); }

        .auth-header { margin-bottom: 2rem; }
        .auth-logo { font-size: 1.8rem; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.75rem; margin-bottom: 1rem; letter-spacing: -0.5px; }
        .auth-title { font-size: 1.8rem; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem; }
        .auth-subtitle { font-size: 0.95rem; color: var(--text-secondary); }

        .auth-form { display: flex; flex-direction: column; gap: 1.25rem; }
        
        .form-row { display: flex; gap: 1rem; }
        .form-group { position: relative; flex: 1; }
        .form-label { display: block; margin-bottom: 0.4rem; font-size: 0.85rem; font-weight: 500; color: var(--text-primary); }
        
        .input-wrapper { position: relative; display: flex; align-items: center; }
        .input-icon { position: absolute; left: 1rem; color: var(--text-secondary); font-size: 1rem; }
        
        .form-control {
            width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem;
            background: var(--bg-light); border: 1.5px solid var(--border);
            border-radius: 12px; font-size: 0.95rem; color: var(--text-primary);
            transition: var(--transition);
        }
        .form-control:focus { outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(67, 97, 238, 0.15); background: var(--bg-card); }
        
        .password-toggle {
            position: absolute; right: 1rem; cursor: pointer; color: var(--text-secondary);
            font-size: 1rem; transition: var(--transition); border: none; background: transparent;
        }
        .password-toggle:hover { color: var(--primary); }

        /* Password Strength */
        .password-strength { display: flex; gap: 0.3rem; margin-top: 0.5rem; height: 4px; }
        .strength-bar { flex: 1; background: var(--border); border-radius: 2px; transition: var(--transition); }
        .strength-text { font-size: 0.75rem; margin-top: 0.3rem; text-align: right; color: var(--text-secondary); font-weight: 500; }
        
        .custom-checkbox { display: flex; align-items: flex-start; gap: 0.5rem; cursor: pointer; color: var(--text-secondary); font-size: 0.85rem; line-height: 1.4; }
        .custom-checkbox input { accent-color: var(--primary); width: 16px; height: 16px; cursor: pointer; margin-top: 2px; }
        .custom-checkbox a { color: var(--primary); text-decoration: none; font-weight: 500; }
        .custom-checkbox a:hover { text-decoration: underline; }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white; border: none; padding: 0.9rem; border-radius: 12px;
            font-size: 1rem; font-weight: 600; cursor: pointer; transition: var(--transition);
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3); margin-top: 0.5rem;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(67, 97, 238, 0.4); }

        .auth-footer { margin-top: 1.5rem; text-align: center; font-size: 0.9rem; color: var(--text-secondary); }
        .auth-footer a { color: var(--primary); text-decoration: none; font-weight: 600; transition: var(--transition); }
        .auth-footer a:hover { color: var(--primary-dark); text-decoration: underline; }

        .alert-error {
            background: rgba(239, 68, 68, 0.1); color: #ef4444; padding: 0.75rem; border-radius: 12px;
            border: 1px solid rgba(239, 68, 68, 0.2); margin-bottom: 1.5rem; font-size: 0.85rem;
        }
        .alert-error ul { margin: 0; padding-left: 1.5rem; }

        /* Right Panel - Features */
        .auth-right {
            flex: 1; background: linear-gradient(135deg, #4361ee 0%, #4cc9f0 100%);
            position: relative; overflow: hidden; display: flex; flex-direction: column; justify-content: center; align-items: center;
            padding: 4rem; color: white;
        }
        .shape { position: absolute; border-radius: 50%; filter: blur(60px); opacity: 0.6; z-index: 1; }
        .shape-1 { width: 400px; height: 400px; background: #3a0ca3; top: -100px; right: -100px; }
        .shape-2 { width: 300px; height: 300px; background: #7209b7; bottom: -50px; left: -50px; }

        .right-content { position: relative; z-index: 2; width: 100%; max-width: 600px; }
        .hero-text { text-align: center; margin-bottom: 3rem; }
        .hero-text h2 { font-size: 2.2rem; font-weight: 700; margin-bottom: 1rem; line-height: 1.2; }
        .hero-text p { font-size: 1.05rem; opacity: 0.9; font-weight: 300; }

        .features-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
        .feature-card {
            background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.2); border-radius: var(--radius-lg);
            padding: 1.5rem; transition: var(--transition);
        }
        .feature-card:hover { background: rgba(255, 255, 255, 0.15); transform: translateY(-5px); }
        .feature-icon {
            width: 42px; height: 42px; border-radius: 10px; background: rgba(255,255,255,0.2);
            display: flex; align-items: center; justify-content: center; font-size: 1.3rem; margin-bottom: 1rem;
        }
        .feature-card h3 { font-size: 1rem; font-weight: 600; margin-bottom: 0.5rem; }
        .feature-card p { font-size: 0.8rem; opacity: 0.8; line-height: 1.5; }

        /* Dark Mode Toggle */
        .theme-switch-wrapper { position: absolute; top: 1.5rem; right: 1.5rem; z-index: 100; }
        .theme-switch {
            display: flex; align-items: center; justify-content: center;
            width: 42px; height: 42px; border-radius: 50%; border: none; cursor: pointer;
            background: var(--bg-light); color: var(--text-primary); border: 1px solid var(--border);
            box-shadow: var(--shadow-sm); transition: var(--transition); font-size: 1.1rem;
        }
        .theme-switch:hover { transform: scale(1.05); box-shadow: var(--shadow-md); background: var(--bg-card); }

        @media (max-width: 992px) {
            .auth-right { display: none; }
            .auth-left { flex: 1; padding: 2rem; align-items: center; }
            .auth-left > div { width: 100%; max-width: 450px; }
            .form-row { flex-direction: column; gap: 1.25rem; }
        }

        .fade-in { animation: fadeIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) forwards; opacity: 0; transform: translateY(10px); }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        @keyframes fadeIn { to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <div class="auth-container">
        
        <div class="theme-switch-wrapper">
            <button class="theme-switch" id="theme-toggle" onclick="toggleTheme()" aria-label="Toggle Dark Mode">
                <i class="bi bi-moon-stars-fill"></i>
            </button>
        </div>

        <div class="auth-left">
            <div>
                <div class="auth-header fade-in">
                    <div class="auth-logo"><i class="bi bi-mortarboard-fill"></i> SIMA 2024D</div>
                    <h1 class="auth-title">Buat Akun Baru</h1>
                    <p class="auth-subtitle">Bergabunglah dan mulai kelola perjalanan akademik Anda dengan lebih baik.</p>
                </div>

                @if ($errors->any())
                <div class="alert-error fade-in delay-1">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('register') }}" method="POST" class="auth-form fade-in delay-1">
                    @csrf
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label" for="nim">NIM</label>
                            <div class="input-wrapper">
                                <i class="bi bi-person-badge input-icon"></i>
                                <input type="text" id="nim" name="nim" class="form-control" value="{{ old('nim') }}" placeholder="22050974xxx" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="name">Nama Lengkap</label>
                            <div class="input-wrapper">
                                <i class="bi bi-person input-icon"></i>
                                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" placeholder="John Doe" required>
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">Email</label>
                        <div class="input-wrapper">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="email@contoh.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Buat kata sandi yang kuat" required oninput="checkPasswordStrength()">
                            <button type="button" class="password-toggle" onclick="togglePassword('password', 'toggleIcon1')">
                                <i class="bi bi-eye-slash" id="toggleIcon1"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <div class="strength-bar" id="str-1"></div>
                            <div class="strength-bar" id="str-2"></div>
                            <div class="strength-bar" id="str-3"></div>
                        </div>
                        <div class="strength-text" id="str-text">Terlalu pendek</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <i class="bi bi-check-circle input-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" required>
                            <button type="button" class="password-toggle" onclick="togglePassword('password_confirmation', 'toggleIcon2')">
                                <i class="bi bi-eye-slash" id="toggleIcon2"></i>
                            </button>
                        </div>
                    </div>

                    <label class="custom-checkbox">
                        <input type="checkbox" name="terms" required>
                        <span>Saya menyetujui <a href="#">Syarat dan Ketentuan</a> serta <a href="#">Kebijakan Privasi</a> yang berlaku.</span>
                    </label>

                    <button type="submit" class="btn-submit">
                        Daftar Sekarang
                    </button>
                </form>

                <div class="auth-footer fade-in delay-2">
                    Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </div>
            </div>
        </div>

        <div class="auth-right">
            <div class="shape shape-1"></div>
            <div class="shape shape-2"></div>
            
            <div class="right-content">
                <div class="hero-text fade-in">
                    <h2>Mulai Perjalanan Anda</h2>
                    <p>Dapatkan kendali penuh atas aktivitas akademik Anda dan raih prestasi maksimal dengan bantuan asisten digital terbaik.</p>
                </div>

                <div class="features-grid">
                    <div class="feature-card fade-in delay-1">
                        <div class="feature-icon"><i class="bi bi-rocket-takeoff"></i></div>
                        <h3>Mulai Cepat</h3>
                        <p>Pendaftaran kurang dari 1 menit. Akses instan ke seluruh fitur SIMA.</p>
                    </div>
                    <div class="feature-card fade-in delay-1">
                        <div class="feature-icon"><i class="bi bi-bell"></i></div>
                        <h3>Notifikasi Real-time</h3>
                        <p>Selalu perbarui jadwal, tugas, dan pengumuman kampus.</p>
                    </div>
                    <div class="feature-card fade-in delay-2">
                        <div class="feature-icon"><i class="bi bi-pie-chart"></i></div>
                        <h3>Visualisasi Data</h3>
                        <p>Pahami perkembangan belajar Anda melalui grafik yang mudah dibaca.</p>
                    </div>
                    <div class="feature-card fade-in delay-2">
                        <div class="feature-icon"><i class="bi bi-laptop"></i></div>
                        <h3>Akses Kapan Saja</h3>
                        <p>Responsif di semua perangkat. Kelola akademik dari laptop maupun HP.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        // Dark Mode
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
        function toggleTheme() { setTheme(!document.body.classList.contains('dark-mode')); }
        
        const storedTheme = localStorage.getItem('darkMode');
        if (storedTheme === 'true' || (storedTheme === null && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            setTheme(true);
        }

        // Toggle Password Visibility
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (input.type === 'password') {
                input.type = 'text'; icon.classList.replace('bi-eye-slash', 'bi-eye');
            } else {
                input.type = 'password'; icon.classList.replace('bi-eye', 'bi-eye-slash');
            }
        }

        // Password Strength
        function checkPasswordStrength() {
            const val = document.getElementById('password').value;
            const str1 = document.getElementById('str-1');
            const str2 = document.getElementById('str-2');
            const str3 = document.getElementById('str-3');
            const text = document.getElementById('str-text');

            if (val.length === 0) {
                str1.style.background = str2.style.background = str3.style.background = 'var(--border)';
                text.textContent = 'Terlalu pendek'; text.style.color = 'var(--text-secondary)';
                return;
            }

            let strength = 0;
            if (val.length >= 8) strength += 1;
            if (val.match(/[A-Z]/) && val.match(/[0-9]/)) strength += 1;
            if (val.match(/[^A-Za-z0-9]/)) strength += 1;

            if (strength === 1 || (val.length > 0 && val.length < 8)) {
                str1.style.background = '#ef4444'; str2.style.background = 'var(--border)'; str3.style.background = 'var(--border)';
                text.textContent = 'Lemah'; text.style.color = '#ef4444';
            } else if (strength === 2) {
                str1.style.background = '#f59e0b'; str2.style.background = '#f59e0b'; str3.style.background = 'var(--border)';
                text.textContent = 'Sedang'; text.style.color = '#f59e0b';
            } else if (strength >= 3) {
                str1.style.background = '#22c55e'; str2.style.background = '#22c55e'; str3.style.background = '#22c55e';
                text.textContent = 'Kuat'; text.style.color = '#22c55e';
            }
        }
    </script>
</body>
</html>
