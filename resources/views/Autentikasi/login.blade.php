<!DOCTYPE html>
<html lang="id" class="h-100">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
	<link rel="icon" type="image/png" sizes="16x16" href="{{ asset ('VORA') }}/images/Logona.png">
    <title>Login — WAZAP</title>

    {{-- ============================== --}}
    {{--  FONT & LIBRARY (CDN)          --}}
    {{-- ============================== --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    {{-- ============================================================= --}}
    {{--  1) CUSTOM CSS                                                --}}
    {{-- ============================================================= --}}
    <style>
        :root {
            /* ---- Palet Warna: dominan putih, aksen hijau WhatsApp ---- */
            --wa-green: #25D366;      /* aksen utama (hijau WhatsApp) */
            --wa-green-dark: #128C7E; /* hijau tua untuk gradient / hover */
            --wa-green-darker: #075E54;
            --ink: #0F172A;           /* warna teks utama */
            --muted: #6B7280;         /* warna teks sekunder */
            --border-soft: #E7EAEE;   /* border tipis */
            --bg-soft: #F7F9F8;       /* latar lembut */
            --danger: #E23744;
        }

        * { box-sizing: border-box; }

        html, body {
            height: 100%;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: var(--ink);
            background-color: #ffffff;
            -webkit-font-smoothing: antialiased;
        }

        /* ---------------------------------------------------------------
           WRAPPER — layout 2 kolom (desktop) / 1 kolom (mobile & tablet)
        ----------------------------------------------------------------*/
        .auth-wrapper {
            min-height: 100vh;
            display: flex;
        }

        /* ============== KOLOM KIRI — Ilustrasi / Brand Panel ========= */
        .auth-visual {
            position: relative;
            flex: 1 1 50%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3rem;
            overflow: hidden;
            background: radial-gradient(120% 120% at 15% 10%, #17a789 0%, var(--wa-green-dark) 45%, var(--wa-green-darker) 100%);
            color: #ffffff;
        }

        /* Pola titik halus sebagai tekstur latar (dekorasi ringan, bukan noise) */
        .auth-visual::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(rgba(255, 255, 255, 0.10) 1px, transparent 1px);
            background-size: 22px 22px;
            opacity: .5;
            pointer-events: none;
        }

        .auth-visual__brand {
            position: relative;
            z-index: 2;
            display: flex;
            align-items: center;
            gap: .65rem;
            font-weight: 700;
            font-size: 1.15rem;
            letter-spacing: .02em;
        }

        .auth-visual__brand .logo-badge {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.25);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        /* Logo gambar dibuat putih agar konsisten dengan badge hijau/gelap */
        .logo-icon {
            width: 22px;
            height: 22px;
            object-fit: contain;
            filter: brightness(0) invert(1);
        }

        .logo-icon--sm {
            width: 24px;
            height: 24px;
        }

        /* --- Ilustrasi utama: simulasi "broadcast signal" dari perangkat --- */
        .auth-visual__stage {
            position: relative;
            z-index: 2;
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 2rem 0;
        }

        .broadcast-illustration {
            position: relative;
            width: 280px;
            height: 280px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .broadcast-ring {
            position: absolute;
            border: 1.5px solid rgba(255, 255, 255, 0.35);
            border-radius: 50%;
            animation: broadcastPulse 3.2s ease-out infinite;
        }
        .broadcast-ring:nth-child(1) { width: 100%; height: 100%; animation-delay: 0s; }
        .broadcast-ring:nth-child(2) { width: 100%; height: 100%; animation-delay: 1.05s; }
        .broadcast-ring:nth-child(3) { width: 100%; height: 100%; animation-delay: 2.1s; }

        @keyframes broadcastPulse {
            0%   { transform: scale(0.35); opacity: 0.9; }
            100% { transform: scale(1); opacity: 0; }
        }

        .broadcast-core {
            position: relative;
            z-index: 3;
            width: 108px;
            height: 108px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(6px);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 20px 40px -12px rgba(0,0,0,0.35);
        }

        .broadcast-core i {
            font-size: 3rem;
            color: #ffffff;
        }

        /* Bubble kecil mengambang untuk kesan "chat aktif" */
        .float-chip {
            position: absolute;
            display: flex;
            align-items: center;
            gap: .4rem;
            background: rgba(255, 255, 255, 0.95);
            color: var(--wa-green-darker);
            padding: .45rem .75rem;
            border-radius: 999px;
            font-size: .78rem;
            font-weight: 600;
            box-shadow: 0 10px 25px -8px rgba(0,0,0,0.35);
            animation: floatChip 4.5s ease-in-out infinite;
        }
        .float-chip--1 { top: 6%; left: -6%; animation-delay: 0s; }
        .float-chip--2 { bottom: 10%; right: -10%; animation-delay: 1.4s; }
        .float-chip--3 { bottom: -4%; left: 12%; animation-delay: 2.6s; }

        @keyframes floatChip {
            0%, 100% { transform: translateY(0); }
            50%      { transform: translateY(-10px); }
        }

        .auth-visual__caption {
            position: relative;
            z-index: 2;
        }

        .auth-visual__caption h2 {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .auth-visual__caption p {
            color: rgba(255, 255, 255, 0.85);
            font-size: .95rem;
            max-width: 420px;
            margin: 0;
        }

        /* ============== KOLOM KANAN — Login Card ====================== */
        .auth-form-side {
            flex: 1 1 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
            background-color: #ffffff;
        }

        .auth-card {
            width: 100%;
            max-width: 420px;
        }

        .auth-card__logo {
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 2rem;
        }

        .auth-card__logo .logo-badge-sm {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--wa-green) 0%, var(--wa-green-dark) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.4rem;
            box-shadow: 0 8px 18px -6px rgba(18, 140, 126, 0.55);
        }

        .auth-card__logo .brand-name {
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: .01em;
            color: var(--ink);
            line-height: 1.1;
        }

        .auth-card__logo .brand-sub {
            font-size: .72rem;
            color: var(--muted);
            font-weight: 500;
        }

        .auth-card h1.title {
            font-size: 1.55rem;
            font-weight: 700;
            margin-bottom: .35rem;
            color: var(--ink);
        }

        .auth-card p.subtitle {
            color: var(--muted);
            font-size: .92rem;
            margin-bottom: 1.75rem;
        }

        /* ---- Form input modern ---- */
        .form-label {
            font-weight: 600;
            font-size: .85rem;
            color: var(--ink);
            margin-bottom: .4rem;
        }

        .input-modern {
            border: 1.5px solid var(--border-soft);
            border-radius: 12px;
            padding: .72rem .95rem;
            font-size: .93rem;
            background-color: #fbfcfc;
            transition: border-color .18s ease, box-shadow .18s ease, background-color .18s ease;
        }

        .input-modern:focus {
            border-color: var(--wa-green);
            box-shadow: 0 0 0 4px rgba(37, 211, 102, 0.14);
            background-color: #ffffff;
        }

        .input-group .input-modern {
            border-right: none;
        }

        .input-group-text-modern {
            border: 1.5px solid var(--border-soft);
            border-left: none;
            background-color: #fbfcfc;
            border-radius: 0 12px 12px 0;
            cursor: pointer;
            color: var(--muted);
            transition: color .15s ease;
        }

        .input-group:focus-within .input-group-text-modern,
        .input-group:focus-within .input-modern {
            border-color: var(--wa-green);
        }

        .input-group:focus-within .input-group-text-modern {
            background-color: #ffffff;
        }

        .input-group-text-modern:hover { color: var(--wa-green-dark); }

        .is-invalid ~ .input-group-text-modern,
        .input-modern.is-invalid {
            border-color: var(--danger) !important;
        }

        /* ---- Checkbox & link kecil ---- */
        .form-check-input:checked {
            background-color: var(--wa-green);
            border-color: var(--wa-green);
        }
        .form-check-input:focus {
            box-shadow: 0 0 0 3px rgba(37, 211, 102, 0.18);
        }
        .form-check-label {
            font-size: .87rem;
            color: var(--muted);
        }

        .link-forgot {
            font-size: .87rem;
            font-weight: 600;
            color: var(--wa-green-dark);
            text-decoration: none;
            transition: color .15s ease;
        }
        .link-forgot:hover { color: var(--wa-green-darker); text-decoration: underline; }

        /* ---- Tombol utama ---- */
        .btn-wa {
            background: linear-gradient(135deg, var(--wa-green) 0%, var(--wa-green-dark) 100%);
            border: none;
            color: #ffffff;
            font-weight: 700;
            font-size: .96rem;
            padding: .78rem 1rem;
            border-radius: 12px;
            letter-spacing: .01em;
            transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
            box-shadow: 0 10px 20px -8px rgba(18, 140, 126, 0.55);
        }

        .btn-wa:hover:not(:disabled) {
            transform: translateY(-1px);
            filter: brightness(1.04);
            box-shadow: 0 14px 26px -8px rgba(18, 140, 126, 0.62);
            color: #ffffff;
        }

        .btn-wa:active:not(:disabled) {
            transform: translateY(0);
        }

        .btn-wa:disabled {
            opacity: .85;
            cursor: progress;
        }

        /* ---- Info kredensial demo (sementara) ---- */
        .demo-credential {
            display: flex;
            align-items: center;
            gap: .5rem;
            background-color: #EAF9F0;
            border: 1px solid #BFEBCF;
            color: var(--wa-green-darker);
            border-radius: 12px;
            font-size: .82rem;
            padding: .65rem .9rem;
        }
        .demo-credential i { font-size: .95rem; }

        /* ---- Alert error modern ---- */
        .alert-modern {
            border: 1px solid #F6C6CB;
            background-color: #FDEEEF;
            color: #9C1F2B;
            border-radius: 12px;
            font-size: .87rem;
            padding: .8rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: .55rem;
        }

        .alert-modern i {
            font-size: 1rem;
            margin-top: .12rem;
        }

        .invalid-feedback {
            font-size: .8rem;
        }

        /* ---- Footer ---- */
        .auth-card__footer {
            margin-top: 2.25rem;
            text-align: center;
            font-size: .78rem;
            color: #9AA3AC;
        }

        .auth-card__footer strong {
            color: var(--muted);
        }

        /* =================================================================
           RESPONSIVE — Tablet & Mobile
           Kolom ilustrasi disembunyikan, layout jadi 1 kolom, card di tengah
        ==================================================================*/
        @media (max-width: 991.98px) {
            .auth-visual { display: none; }
            .auth-form-side { flex: 1 1 100%; padding: 2rem 1.25rem; }
        }

        @media (max-width: 575.98px) {
            .auth-form-side { padding: 1.5rem 1rem; align-items: flex-start; padding-top: 2.5rem; }
            .auth-card { max-width: 100%; }
            .auth-card h1.title { font-size: 1.35rem; }
        }
    </style>
</head>

<body class="h-100">

    {{-- ============================================================= --}}
    {{--  2) HTML — STRUKTUR HALAMAN                                   --}}
    {{-- ============================================================= --}}
    <div class="auth-wrapper">

        {{-- ============== KOLOM KIRI: ILUSTRASI (desktop only) ======= --}}
        <div class="auth-visual">

            {{-- Brand mini di pojok kiri atas panel --}}
            <div class="auth-visual__brand">
                <span class="logo-badge"><img src="{{ asset('VORA') }}/images/Logona.png" alt="WABLAST Logo" class="logo-icon"></span>
                <span>WAZAP</span>
            </div>

            {{-- Ilustrasi "broadcast signal" --}}
            <div class="auth-visual__stage">
                <div class="broadcast-illustration">
                    <div class="broadcast-ring"></div>
                    <div class="broadcast-ring"></div>
                    <div class="broadcast-ring"></div>

                    <div class="broadcast-core">
                        <i class="bi bi-whatsapp"></i>
                    </div>

                    <div class="float-chip float-chip--1"><i class="bi bi-check2-all text-primary"></i> Terkirim</div>
                    <div class="float-chip float-chip--2"><i class="bi bi-people-fill"></i> 1.204 Kontak</div>
                    <div class="float-chip float-chip--3"><i class="bi bi-qr-code"></i> Scan QR</div>
                </div>
            </div>

            {{-- Caption / value proposition --}}
            <div class="auth-visual__caption">
                <h2>Kelola Broadcast WhatsApp<br>Lebih Rapi &amp; Terkontrol</h2>
                <p>Kirim pesan massal ke pelanggan Anda hanya dengan Scan QR WhatsApp Business — tanpa ribet, tanpa API pihak ketiga.</p>
            </div>
        </div>

        {{-- ============== KOLOM KANAN: LOGIN CARD ==================== --}}
        <div class="auth-form-side">
            <div class="auth-card">

                {{-- Logo & Nama Aplikasi --}}
                <div class="auth-card__logo">
                    <span class="logo-badge-sm"><img src="{{ asset('VORA') }}/images/Logona.png" alt="WABLAST Logo" class="logo-icon logo-icon--sm"></span>
                    <div>
                        <div class="brand-name">WAZAP</div>
                        <div class="brand-sub">WhatsApp Broadcast Management System</div>
                    </div>
                </div>

                <h1 class="title">Masuk ke Akun Anda</h1>
                <p class="subtitle">Silakan masuk menggunakan akun Administrator untuk mengakses dashboard.</p>

                {{-- ===================== ALERT ERROR (dinamis) ===================== --}}
                {{-- Contoh pesan: Username atau Password salah / kosong.
                     Ditampilkan otomatis jika ada session error dari Laravel,
                     dan juga bisa dimunculkan lewat JavaScript untuk demo. --}}
                <div id="loginAlert" class="alert-modern mb-3 {{ $errors->any() || session('error') ? '' : 'd-none' }}">
                    <i class="bi bi-exclamation-triangle-fill"></i>
                    <span id="loginAlertText">
                        @if ($errors->any())
                            {{ $errors->first() }}
                        @elseif (session('error'))
                            {{ session('error') }}
                        @else
                            Username atau Password salah.
                        @endif
                    </span>
                </div>

                {{-- ===================== KREDENSIAL DEMO (SEMENTARA) =====================
                     Catatan: Ini hanya untuk keperluan demo/testing tampilan.
                     Hapus blok ini setelah autentikasi asli terhubung ke database. --}}
                <div class="demo-credential mb-3">
                    <i class="bi bi-info-circle"></i>
                    <span>
                        Demo login — Username: <strong>admin</strong> &nbsp;|&nbsp; Password: <strong>admin123</strong>
                    </span>
                </div>

                {{-- ===================== FORM LOGIN ===================== --}}
                {{-- Dummy route, sesuaikan dengan route asli aplikasi Anda --}}
                <form id="loginForm" action="{{ url('/Index') }}" method="POST" novalidate>
                    @csrf

                    {{-- Username --}}
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input
                            type="text"
                            class="form-control input-modern @error('username') is-invalid @enderror"
                            id="username"
                            name="username"
                            placeholder="Masukkan username"
                            autocomplete="username"
                            value="{{ old('username') }}"
                            required
                        >
                        <div class="invalid-feedback">
                            Username wajib diisi.
                        </div>
                    </div>

                    {{-- Password dengan Show/Hide --}}
                    <div class="mb-2">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input
                                type="password"
                                class="form-control input-modern @error('password') is-invalid @enderror"
                                id="password"
                                name="password"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            >
                            <span class="input-group-text input-group-text-modern" id="togglePassword">
                                <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                            </span>
                        </div>
                        <div class="invalid-feedback d-block d-none" id="passwordFeedback">
                            Password wajib diisi.
                        </div>
                    </div>

                    {{-- Ingat Saya & Lupa Password --}}
                    <div class="d-flex justify-content-between align-items-center my-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="rememberMe" name="remember">
                            <label class="form-check-label" for="rememberMe">
                                Ingat Saya
                            </label>
                        </div>
						{{-- JANGAN LUPA DIISIUUUUUUUUU --}}
                        <a href="#" class="link-forgot">Lupa Password?</a>
                    </div>

                    {{-- Tombol Masuk --}}
                    <button type="submit" class="btn btn-wa w-100" id="loginBtn">
                        <span id="loginBtnText">Masuk</span>
                        <span id="loginBtnSpinner" class="spinner-border spinner-border-sm ms-2 d-none" role="status" aria-hidden="true"></span>
                    </button>
                </form>

                {{-- ===================== FOOTER ===================== --}}
                <div class="auth-card__footer">
                    &copy; {{ date('Y') }} <strong>WAZAP</strong><br>
                    WhatsApp Broadcast Management
                </div>

            </div>
        </div>
    </div>

    {{-- ============================================================= --}}
    {{--  3) JAVASCRIPT — Interaksi Halaman Login                      --}}
    {{-- ============================================================= --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // -----------------------------------------------------------
            // 1) SHOW / HIDE PASSWORD
            // -----------------------------------------------------------
            const togglePassword = document.getElementById('togglePassword');
            const passwordInput  = document.getElementById('password');
            const toggleIcon     = document.getElementById('togglePasswordIcon');

            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.classList.toggle('bi-eye-slash', !isPassword);
                toggleIcon.classList.toggle('bi-eye', isPassword);
            });

            // -----------------------------------------------------------
            // 2) VALIDASI SEDERHANA (client-side) + ALERT ERROR
            // -----------------------------------------------------------
            const loginForm       = document.getElementById('loginForm');
            const usernameInput   = document.getElementById('username');
            const passwordFeedback = document.getElementById('passwordFeedback');
            const loginAlert      = document.getElementById('loginAlert');
            const loginAlertText  = document.getElementById('loginAlertText');

            const loginBtn        = document.getElementById('loginBtn');
            const loginBtnText    = document.getElementById('loginBtnText');
            const loginBtnSpinner = document.getElementById('loginBtnSpinner');

            function showAlert(message) {
                loginAlertText.textContent = message;
                loginAlert.classList.remove('d-none');
            }

            function hideAlert() {
                loginAlert.classList.add('d-none');
            }

            // Kredensial demo sementara — HAPUS setelah autentikasi asli terhubung ke database.
            const DEMO_USERNAME = 'admin';
            const DEMO_PASSWORD = 'admin123';

            loginForm.addEventListener('submit', function (e) {
                e.preventDefault(); // form ini didemokan secara client-side, ganti dengan submit asli ke server saat backend sudah siap

                hideAlert();
                usernameInput.classList.remove('is-invalid');
                passwordInput.classList.remove('is-invalid');
                passwordFeedback.classList.add('d-none');

                let hasError = false;

                if (usernameInput.value.trim() === '') {
                    usernameInput.classList.add('is-invalid');
                    hasError = true;
                }

                if (passwordInput.value.trim() === '') {
                    passwordInput.classList.add('is-invalid');
                    passwordFeedback.classList.remove('d-none');
                    hasError = true;
                }

                if (hasError) {
                    showAlert('Username dan Password wajib diisi.');
                    return;
                }

                // -------------------------------------------------------
                // 3) LOADING STATE saat tombol Login ditekan
                // -------------------------------------------------------
                loginBtn.disabled = true;
                loginBtnText.textContent = 'Sedang Masuk...';
                loginBtnSpinner.classList.remove('d-none');

                // -------------------------------------------------------
                // 4) VALIDASI KREDENSIAL DEMO
                //    Ganti blok ini dengan pemanggilan route login asli
                //    (form submit biasa / fetch ke controller Auth).
                // -------------------------------------------------------
                setTimeout(function () {
                    const usernameOk = usernameInput.value.trim() === DEMO_USERNAME;
                    const passwordOk = passwordInput.value.trim() === DEMO_PASSWORD;

                    if (usernameOk && passwordOk) {
                        // Redirect ke halaman utama setelah login berhasil
                        window.location.href = "{{ url('/Index') }}";
                    } else {
                        loginBtn.disabled = false;
                        loginBtnText.textContent = 'Masuk';
                        loginBtnSpinner.classList.add('d-none');
                        usernameInput.classList.add('is-invalid');
                        passwordInput.classList.add('is-invalid');
                        showAlert('Username atau Password salah.');
                    }
                }, 700); // simulasi jeda proses login
            });
        });
    </script>
</body>
</html>