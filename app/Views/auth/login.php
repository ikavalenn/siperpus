<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIPERPUS MTs Islamiyah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* Sisi Kiri - Foto Sekolah */
        .left-panel {
            flex: 1.2;
            position: relative;
            overflow: hidden;
        }

        .school-photo {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .left-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(26,54,93,0.82) 0%, rgba(13,110,253,0.65) 100%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 2.5rem;
            padding-bottom: 5rem;
        }

        .school-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.25);
            color: white;
            border-radius: 50px;
            padding: 0.5rem 1rem;
            font-size: 0.78rem;
            font-weight: 500;
            margin-bottom: 1rem;
            width: fit-content;
        }

        .left-title {
            color: white;
            font-size: 1.9rem;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }

        .left-subtitle {
            color: rgba(255,255,255,0.8);
            font-size: 0.9rem;
            font-weight: 300;
        }

        /* Sisi Kanan - Form Login */
        .right-panel {
            flex: 0 0 420px;
            background: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.5rem;
            overflow-y: auto;
        }

        .logo-area {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-area img {
            height: 68px;
            margin-bottom: 0.75rem;
        }

        .logo-area .app-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #0d6efd;
            letter-spacing: 1px;
        }

        .logo-area .app-desc {
            font-size: 0.8rem;
            color: #888;
            margin-top: 0.2rem;
        }

        .divider-line {
            border: none;
            border-top: 1px solid #e9ecef;
            margin: 1.5rem 0;
        }

        .form-label {
            font-size: 0.82rem;
            font-weight: 600;
            color: #444;
            margin-bottom: 0.4rem;
        }

        .input-group-icon {
            position: relative;
        }

        .input-group-icon i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
            font-size: 0.85rem;
            z-index: 5;
        }

        .input-group-icon input {
            padding-left: 38px;
            border-radius: 8px !important;
            border: 1.5px solid #e0e0e0;
            font-size: 0.88rem;
            height: 46px;
            transition: all 0.2s;
        }

        .input-group-icon input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,0.1);
        }

        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            border: none;
            border-radius: 8px;
            height: 46px;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
            transition: all 0.25s;
            box-shadow: 0 4px 12px rgba(13,110,253,0.3);
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #0a58ca, #084298);
            transform: translateY(-1px);
            box-shadow: 0 6px 18px rgba(13,110,253,0.4);
        }

        .footer-text {
            text-align: center;
            color: #aaa;
            font-size: 0.75rem;
            margin-top: 2rem;
        }

        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { flex: 1; padding: 2rem 1.5rem; }
        }
    </style>
</head>
<body>

<!-- Sisi Kiri: Foto Sekolah -->
<div class="left-panel">
    <img src="<?= base_url('img/bg-sekolah.jpg'); ?>" alt="MTs Islamiyah Ciputat" class="school-photo">
    <div class="left-overlay">
        <div class="school-badge">
            <i class="fas fa-school"></i> MTs Islamiyah Ciputat
        </div>
        <div class="left-title">Perpustakaan Digital<br>MTs Islamiyah</div>
        <div class="left-subtitle">Akses koleksi buku, catat peminjaman, dan kelola perpustakaan sekolah Anda dengan mudah.</div>
    </div>
</div>

<!-- Sisi Kanan: Form Login -->
<div class="right-panel">
    <div class="logo-area">
        <img src="<?= base_url('img/logo_mts.png'); ?>" alt="Logo MTs" onerror="this.style.display='none'">
        <div class="app-name">SIPERPUS</div>
        <div class="app-desc">Sistem Informasi Perpustakaan</div>
    </div>

    <hr class="divider-line">

    <p class="text-muted" style="font-size:0.85rem; margin-bottom:1.25rem;">Masuk dengan akun yang telah terdaftar.</p>

    <?php if(session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert" style="font-size:0.83rem; border-radius:8px;">
            <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="font-size:0.83rem; border-radius:8px;">
            <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('auth/proses_login'); ?>" method="post">
        <?= csrf_field(); ?>

        <div class="mb-3">
            <label class="form-label">Username</label>
            <div class="input-group-icon">
                <i class="fas fa-user"></i>
                <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autocomplete="off">
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <div class="input-group-icon">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
            </div>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-login">
                <i class="fas fa-sign-in-alt me-2"></i> MASUK SISTEM
            </button>
        </div>
    </form>

    <div class="footer-text">
        &copy; 2026 Teknik Informatika Universitas Pamulang
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
