<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Login - SIPERPUS MTs Islamiyah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        html { font-size: 12.5px; } /* Scale down UI */

        body {
            font-family: 'Outfit', 'Poppins', sans-serif;
            min-height: 100vh; display: flex; overflow: hidden; background: #f8fafc;
        }

        /* ── Preloader ── */
        .preloader {
            position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
            background: white; z-index: 9999;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            transition: opacity 0.6s ease, visibility 0.6s ease;
        }
        .preloader.fade-out { opacity: 0; visibility: hidden; }
        .spinner-wrapper { position: relative; width: 80px; height: 80px; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; }
        .spinner-circle { position: absolute; width: 100%; height: 100%; border: 4px solid #eeebff; border-top: 4px solid #4f46e5; border-radius: 50%; animation: spin 1s linear infinite; }
        .spinner-wrapper i { font-size: 1.5rem; color: #4f46e5; animation: pulse 1.5s ease-in-out infinite; }
        .preloader-text { font-weight: 600; color: #0f172a; letter-spacing: 2px; font-size: 0.85rem; animation: pulse 1.5s ease-in-out infinite; }

        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }
        @keyframes pulse { 0%, 100% { opacity: 0.4; transform: scale(0.95); } 50% { opacity: 1; transform: scale(1.05); } }
        @keyframes slideUpFade { 0% { opacity: 0; transform: translateY(30px); } 100% { opacity: 1; transform: translateY(0); } }
        @keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        /* ── Left Panel ── */
        .left-panel { flex: 1.3; position: relative; overflow: hidden; }
        .school-photo { width: 100%; height: 100%; object-fit: cover; object-position: center; transform: scale(1.05); animation: slowZoom 25s infinite alternate ease-in-out; }
        @keyframes slowZoom { from { transform: scale(1); } to { transform: scale(1.1); } }

        .left-overlay {
            position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.88) 0%, rgba(79, 70, 229, 0.75) 100%);
            display: flex; flex-direction: column; justify-content: flex-end;
            padding: 4rem; padding-bottom: 6rem;
        }

        .school-badge {
            display: inline-flex; align-items: center; gap: 0.6rem;
            background: rgba(255,255,255,0.12); backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2); color: white;
            border-radius: 50px; padding: 0.5rem 1.15rem;
            font-size: 0.82rem; font-weight: 600;
            margin-bottom: 1.25rem; width: fit-content;
            animation: slideUpFade 0.8s ease-out forwards;
        }

        .left-title {
            color: white; font-size: 2.8rem; font-weight: 800;
            line-height: 1.2; margin-bottom: 0.75rem;
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            letter-spacing: -1px;
            animation: slideUpFade 0.8s ease-out forwards;
            animation-delay: 0.15s; opacity: 0;
        }

        .left-subtitle {
            color: rgba(255,255,255,0.85); font-size: 1rem;
            font-weight: 400; max-width: 500px; line-height: 1.6;
            animation: slideUpFade 0.8s ease-out forwards;
            animation-delay: 0.3s; opacity: 0;
        }

        /* Feature pills */
        .feature-pills { display: flex; gap: 0.75rem; margin-top: 2rem; flex-wrap: wrap; animation: slideUpFade 0.8s ease-out forwards; animation-delay: 0.45s; opacity: 0; }
        .feature-pill {
            background: rgba(255,255,255,0.1); backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.15); color: rgba(255,255,255,0.9);
            border-radius: 50px; padding: 0.45rem 1rem; font-size: 0.78rem; font-weight: 500;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .feature-pill i { color: #a5b4fc; }

        /* ── Right Panel ── */
        .right-panel {
            flex: 0 0 480px; background: #fff;
            display: flex; flex-direction: column; justify-content: center;
            padding: 3rem 3rem; overflow-y: auto;
            border-left: 1px solid #f1f5f9;
            box-shadow: -15px 0 40px rgba(0, 0, 0, 0.03);
            position: relative; z-index: 10;
        }

        .logo-area { text-align: center; margin-bottom: 2.5rem; animation: slideUpFade 0.6s ease-out forwards; }
        .logo-area img { height: 75px; margin-bottom: 1rem; filter: drop-shadow(0 4px 8px rgba(0,0,0,0.06)); transition: transform 0.4s; }
        .logo-area img:hover { transform: scale(1.1) rotate(5deg); }
        .logo-area .app-name { font-size: 1.8rem; font-weight: 800; color: #4f46e5; letter-spacing: 0.5px; }
        .logo-area .app-desc { font-size: 0.85rem; color: #64748b; margin-top: 0.3rem; font-weight: 500; }

        .divider-line { border: none; border-top: 1.5px solid #f1f5f9; margin: 1.5rem 0; }

        .form-label { font-size: 0.82rem; font-weight: 700; color: #475569; margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px; }

        .input-group-icon { position: relative; }
        .input-group-icon i { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 0.9rem; z-index: 5; transition: all 0.3s; }

        .input-group-icon input {
            padding-left: 46px; border-radius: 14px !important;
            border: 1.5px solid #e2e8f0; font-size: 0.92rem; height: 52px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); color: #1e293b; font-family: inherit;
            box-shadow: 0 2px 4px rgba(0,0,0,0.02);
        }
        .input-group-icon input:focus { border-color: #4f46e5; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12); outline: none; transform: translateY(-1px); }
        .input-group-icon input:focus ~ i, .input-group-icon input:focus + i { color: #4f46e5; transform: translateY(-50%) scale(1.1); }

        .btn-login {
            background: linear-gradient(135deg, #4f46e5, #6366f1);
            border: none; border-radius: 14px; height: 52px; font-weight: 700;
            font-size: 0.95rem; letter-spacing: 0.5px;
            transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
            box-shadow: 0 8px 20px rgba(79, 70, 229, 0.3); color: white;
            position: relative; overflow: hidden;
        }
        .btn-login::after { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: left 0.5s; }
        .btn-login:hover::after { left: 100%; }
        .btn-login:hover { background: linear-gradient(135deg, #4338ca, #4f46e5); transform: translateY(-3px); box-shadow: 0 12px 30px rgba(79, 70, 229, 0.4); color: white; }
        .btn-login:active { transform: translateY(0); }

        .btn-login.loading { pointer-events: none; opacity: 0.8; }
        .btn-login.loading .btn-text { opacity: 0; }
        .btn-login .btn-spinner { display: none; }
        .btn-login.loading .btn-spinner { display: inline-block; animation: spin 0.8s linear infinite; }

        .footer-text { text-align: center; color: #94a3b8; font-size: 0.78rem; margin-top: 2.5rem; font-weight: 500; }

        /* Form animation staggering */
        .form-animate { animation: slideUpFade 0.6s ease-out forwards; opacity: 0; }
        .form-animate:nth-child(1) { animation-delay: 0.1s; }
        .form-animate:nth-child(2) { animation-delay: 0.2s; }
        .form-animate:nth-child(3) { animation-delay: 0.3s; }
        .form-animate:nth-child(4) { animation-delay: 0.4s; }

        @media (max-width: 991px) {
            .left-panel { display: none; }
            .right-panel { flex: 1; padding: 2.5rem 1.75rem; }
            body { background: linear-gradient(135deg, #f4f7fb 0%, #eeebff 100%); }
        }
    </style>
</head>
<body>

<!-- Preloader -->
<div class="preloader" id="preloader">
    <div class="spinner-wrapper">
        <div class="spinner-circle"></div>
        <i class="fas fa-book-open"></i>
    </div>
    <div class="preloader-text">SIPERPUS</div>
</div>

<!-- Left Panel -->
<div class="left-panel">
    <img src="<?= base_url('img/bg-sekolah.jpg'); ?>" alt="MTs Islamiyah Ciputat" class="school-photo">
    <div class="left-overlay">
        <div class="school-badge"><i class="fas fa-school"></i> MTs Islamiyah Ciputat</div>
        <div class="left-title">Perpustakaan Digital<br>SIPERPUS</div>
        <div class="left-subtitle">Temukan puluhan koleksi buku, catat peminjaman secara akurat, dan akses layanan bacaan sekolah dengan mudah dalam satu platform.</div>
        <div class="feature-pills">
            <div class="feature-pill"><i class="fas fa-qrcode"></i> Scan QR Code</div>
            <div class="feature-pill"><i class="fas fa-chart-bar"></i> Laporan Real-time</div>
            <div class="feature-pill"><i class="fas fa-shield-alt"></i> Audit Trail</div>
        </div>
    </div>
</div>

<!-- Right Panel -->
<div class="right-panel">
    <div class="logo-area">
        <img src="<?= base_url('img/logo_mts.png'); ?>" alt="Logo MTs" onerror="this.style.display='none'">
        <div class="app-name">SIPERPUS</div>
        <div class="app-desc">Sistem Informasi Perpustakaan</div>
    </div>

    <hr class="divider-line">

    <p class="text-muted form-animate" style="font-size:0.88rem; margin-bottom:1.5rem; font-weight:500;">Silakan masuk menggunakan kredensial Anda:</p>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show form-animate" role="alert" style="font-size:0.85rem; border-radius:12px; border:none; box-shadow: 0 4px 12px rgba(220,53,69,0.08);">
            <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show form-animate" role="alert" style="font-size:0.85rem; border-radius:12px; border:none; box-shadow: 0 4px 12px rgba(25,135,84,0.08);">
            <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/proses_login'); ?>" method="post" id="loginForm">
        <?= csrf_field(); ?>

        <div class="mb-3 form-animate">
            <label class="form-label">Username</label>
            <div class="input-group-icon">
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
                <i class="fas fa-user"></i>
            </div>
        </div>

        <div class="mb-4 form-animate">
            <label class="form-label">Password</label>
            <div class="input-group-icon">
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required id="passwordInput">
                <i class="fas fa-lock"></i>
            </div>
        </div>

        <div class="d-grid form-animate">
            <button type="submit" class="btn btn-primary btn-login" id="btnLogin">
                <span class="btn-text"><i class="fas fa-sign-in-alt me-2"></i>MASUK SISTEM</span>
                <i class="fas fa-spinner btn-spinner"></i>
            </button>
        </div>
    </form>

    <div class="text-center mt-3 form-animate" style="font-size: 0.88rem; font-weight: 500;">
        Belum punya akun? <a href="<?= base_url('register') ?>" style="color: #4f46e5; text-decoration: none; font-weight: 700; transition: color 0.2s;">Daftar sebagai Siswa di sini</a>
    </div>

    <div class="footer-text">&copy; 2026 SIPERPUS &mdash; Teknik Informatika UNPAM</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Preloader
    window.addEventListener('load', function() {
        setTimeout(function() { document.getElementById('preloader').classList.add('fade-out'); }, 600);
    });

    // Button loading animation
    document.getElementById('loginForm').addEventListener('submit', function() {
        document.getElementById('btnLogin').classList.add('loading');
    });
</script>
</body>
</html>
