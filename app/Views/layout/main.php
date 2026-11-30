<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= esc($title ?? 'SIPERPUS'); ?> - Sistem Informasi Perpustakaan</title>

    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome 6.5 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts: Outfit & Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #0f172a;
            --primary-light: #1e293b;
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --accent-subtle: #eeebff;
            --sidebar-width: 270px;
            --topbar-height: 72px;
            --bg-body: #f8fafc;
            --card-border: #f1f5f9;
            --text-dark: #0f172a;
            --text-muted: #64748b;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Outfit', 'Poppins', sans-serif;
            background-color: var(--bg-body);
            background-image: 
                radial-gradient(circle at 100% 0%, #eeebff 0%, transparent 20%),
                radial-gradient(circle at 0% 100%, #e0f2fe 0%, transparent 20%);
            background-attachment: fixed;
            color: #334155;
            margin: 0;
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* ── SIDEBAR STYLING ── */
        .sidebar {
            width: var(--sidebar-width);
            background: #0f172a;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 24px rgba(0, 0, 0, 0.08);
        }

        .sidebar-brand {
            height: var(--topbar-height);
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 1.5rem;
            background: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
        }

        .sidebar-brand .brand-logo-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffffff;
            font-size: 1.25rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.4);
            flex-shrink: 0;
        }

        .sidebar-brand .brand-title {
            font-size: 1.15rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.3px;
            line-height: 1.2;
            margin: 0;
        }

        .sidebar-brand .brand-subtitle {
            font-size: 0.72rem;
            color: #94a3b8;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .sidebar-menu-wrapper {
            flex: 1;
            overflow-y: auto;
            padding: 1.25rem 0.85rem;
        }

        .sidebar-menu-wrapper::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-menu-wrapper::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 4px;
        }

        .menu-category {
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.1px;
            color: #64748b;
            padding: 0.85rem 0.85rem 0.4rem;
        }

        .sidebar-nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0.7rem 0.95rem;
            color: #94a3b8;
            font-size: 0.88rem;
            font-weight: 500;
            border-radius: 10px;
            text-decoration: none;
            transition: all 0.2s ease;
            margin-bottom: 3px;
            position: relative;
        }

        .sidebar-nav-link i {
            font-size: 1.05rem;
            width: 22px;
            text-align: center;
            transition: transform 0.2s ease;
        }

        .sidebar-nav-link:hover {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.06);
            transform: translateX(3px);
        }

        .sidebar-nav-link:hover i {
            transform: scale(1.15);
            color: #818cf8;
        }

        .sidebar-nav-link.active {
            color: #ffffff;
            background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%);
            font-weight: 600;
            box-shadow: 0 4px 16px rgba(79, 70, 229, 0.35);
        }

        .sidebar-nav-link.active i {
            color: #ffffff;
        }

        .sidebar-nav-link.nav-logout {
            color: #f87171;
        }
        .sidebar-nav-link.nav-logout:hover {
            background: rgba(239, 68, 68, 0.12);
            color: #fca5a5;
        }

        /* ── SIDEBAR OVERLAY FOR MOBILE ── */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(4px);
            z-index: 1030;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        /* ── MAIN CONTENT AREA ── */
        .main-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* ── TOPBAR ── */
        .topbar {
            height: var(--topbar-height);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            position: sticky;
            top: 0;
            z-index: 1020;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 2rem;
        }

        .btn-sidebar-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #334155;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-sidebar-toggle:hover {
            background: #f1f5f9;
            color: var(--accent);
        }

        .page-header-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .page-header-subtitle {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin: 0;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 1.25rem;
        }

        .date-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #f1f5f9;
            color: #475569;
            padding: 0.45rem 0.95rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .user-profile-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 0.35rem 0.85rem 0.35rem 0.45rem;
            border-radius: 30px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            color: inherit;
        }

        .user-profile-btn:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .user-avatar-img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--accent);
        }

        .user-info {
            text-align: left;
            line-height: 1.2;
        }

        .user-name {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .user-role-badge {
            font-size: 0.7rem;
            color: var(--accent);
            font-weight: 600;
            text-transform: uppercase;
        }

        /* ── CONTENT BODY ── */
        .content-body {
            flex: 1;
            padding: 2rem;
        }

        /* ── FOOTER ── */
        .app-footer {
            padding: 1.25rem 2rem;
            background: #ffffff;
            border-top: 1px solid #e2e8f0;
            font-size: 0.82rem;
            color: #64748b;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        /* ── UNIVERSAL CARD & STAT DESIGN SYSTEM ── */
        .stat-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 16px 32px -8px rgba(79, 70, 229, 0.12);
            border-color: #cbd5e1;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card.card-blue::before { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
        .stat-card.card-amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
        .stat-card.card-emerald::before { background: linear-gradient(90deg, #10b981, #34d399); }
        .stat-card.card-rose::before { background: linear-gradient(90deg, #ef4444, #f87171); }
        .stat-card.card-purple::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1rem;
        }

        .stat-icon-wrapper {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }

        .card-blue .stat-icon-wrapper { background: #eff6ff; color: #2563eb; }
        .card-amber .stat-icon-wrapper { background: #fffbeb; color: #d97706; }
        .card-emerald .stat-icon-wrapper { background: #ecfdf5; color: #059669; }
        .card-rose .stat-icon-wrapper { background: #fef2f2; color: #dc2626; }
        .card-purple .stat-icon-wrapper { background: #f5f3ff; color: #7c3aed; }

        .stat-number {
            font-size: 2.15rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            line-height: 1.1;
            margin-bottom: 0.25rem;
            color: #0f172a;
        }

        .stat-label {
            font-size: 0.84rem;
            font-weight: 600;
            color: #64748b;
            margin-bottom: 0.2rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-footer {
            margin-top: 1rem;
            padding-top: 0.75rem;
            border-top: 1px solid #f1f5f9;
            font-size: 0.78rem;
            color: #64748b;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ── HERO BANNER ── */
        .hero-banner {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            border-radius: 20px;
            padding: 2rem 2.25rem;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px -5px rgba(15, 23, 42, 0.25);
            margin-bottom: 1.75rem;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            right: -40px;
            bottom: -40px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(99, 102, 241, 0.25) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-title {
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.3px;
            margin-bottom: 0.4rem;
        }

        .hero-subtitle {
            font-size: 0.9rem;
            color: #cbd5e1;
            max-width: 650px;
            line-height: 1.5;
            margin-bottom: 1.25rem;
        }

        /* ── MODERN CARD & TABLE ── */
        .custom-card {
            background: #ffffff;
            border-radius: 18px;
            border: 1px solid rgba(226, 232, 240, 0.8);
            box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .custom-card-header {
            padding: 1.25rem 1.5rem;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }

        .card-title-main {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .table thead th {
            background-color: #f8fafc;
            color: #64748b;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.95rem 1.25rem;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 1rem 1.25rem;
            vertical-align: middle;
            font-size: 0.88rem;
            color: #334155;
            border-bottom: 1px solid #f8fafc;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Status Badges */
        .badge-status {
            font-size: 0.78rem;
            font-weight: 600;
            padding: 0.4rem 0.85rem;
            border-radius: 50px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .badge-tersedia, .badge-selesai, .badge-kembali {
            background-color: #ecfdf5 !important;
            color: #059669 !important;
            border: 1px solid #a7f3d0;
        }

        .badge-dipinjam {
            background-color: #eff6ff !important;
            color: #2563eb !important;
            border: 1px solid #bfdbfe;
        }

        .badge-pending {
            background-color: #fffbeb !important;
            color: #d97706 !important;
            border: 1px solid #fde68a;
        }

        .badge-terlambat, .badge-habis, .badge-ditolak {
            background-color: #fef2f2 !important;
            color: #dc2626 !important;
            border: 1px solid #fecaca;
        }

        .badge-role {
            font-size: 0.74rem;
            font-weight: 600;
            border-radius: 6px;
            padding: 0.25rem 0.65rem;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }
        .badge-role-admin { background: #e0e7ff; color: #4338ca; }
        .badge-role-siswa { background: #f0fdf4; color: #166534; }
        .badge-role-kepsek { background: #fef3c7; color: #92400e; }

        .empty-state {
            text-align: center;
            padding: 3rem 1.5rem;
            color: #94a3b8;
        }
        .empty-state i {
            font-size: 2.75rem;
            margin-bottom: 0.75rem;
            color: #cbd5e1;
        }
        .empty-state h6 {
            font-weight: 700;
            color: #475569;
            margin-bottom: 0.25rem;
        }
        .empty-state p {
            font-size: 0.85rem;
            margin: 0;
        }

        /* ── RESPONSIVE DESIGN (MOBILE & TABLET) ── */
        @media (max-width: 991.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
            .btn-sidebar-toggle {
                display: inline-flex;
            }
            .topbar {
                padding: 0 1rem;
            }
            .content-body {
                padding: 1.25rem 1rem;
            }
            .app-footer {
                padding: 1rem;
                flex-direction: column;
                gap: 8px;
                text-align: center;
            }
        }
    </style>
    <?= $this->renderSection('styles'); ?>
</head>
<body>

    <!-- Backdrop Overlay for Mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <?php
        $currentRole = session()->get('role') ?? 'admin';
        if ($currentRole === 'siswa') {
            $brandUrl = base_url('siswa/dashboard');
            $brandSubtitle = 'Portal Siswa';
        } elseif ($currentRole === 'kepsek') {
            $brandUrl = base_url('kepsek/dashboard');
            $brandSubtitle = 'Executive Dashboard';
        } else {
            $brandUrl = base_url('admin/dashboard');
            $brandSubtitle = 'MTs Islamiyah Ciputat';
        }

        $userName = session()->get('nama_lengkap') ?? ($user['nama_lengkap'] ?? 'Pengguna');
        $userRole = strtoupper(session()->get('role') ?? 'ADMIN');
        $userHandle = session()->get('username') ?? ($user['username'] ?? 'user');
    ?>

    <!-- ── SIDEBAR NAVIGATION ── -->
    <aside class="sidebar" id="sidebar">
        <!-- Brand Header -->
        <a href="<?= $brandUrl; ?>" class="sidebar-brand">
            <img src="<?= base_url('img/logo_mts.png'); ?>" alt="Logo MTs" onerror="this.style.display='none'" style="width: 38px; height: 38px; border-radius: 10px; background: white; padding: 3px; object-fit: contain;">
            <div>
                <h1 class="brand-title" style="font-size: 1.15rem; font-weight: 800; color: #ffffff; margin: 0; line-height: 1.2;">SIPERPUS</h1>
                <div class="brand-subtitle" style="font-size: 0.72rem; color: #94a3b8; letter-spacing: 0.5px; text-transform: uppercase; font-weight: 600;"><?= esc($brandSubtitle); ?></div>
            </div>
        </a>

        <!-- Menu Items -->
        <div class="sidebar-menu-wrapper">
            <?php if ($currentRole === 'siswa'): ?>
                <div class="menu-category">Menu Siswa</div>
                <a href="<?= base_url('siswa/dashboard'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard Siswa</span>
                </a>
                <a href="<?= base_url('siswa/buku'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'buku' ? 'active' : ''; ?>">
                    <i class="fas fa-book-open"></i>
                    <span>Cari & Pinjam Buku</span>
                </a>

                <div class="menu-category" style="margin-top: 0.8rem;">Akun Anda</div>
                <a href="<?= base_url('siswa/profil'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'profil' ? 'active' : ''; ?>">
                    <i class="fas fa-user-circle"></i>
                    <span>Profil Saya</span>
                </a>
                <a href="<?= base_url('auth/logout'); ?>" class="sidebar-nav-link nav-logout">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </a>

            <?php elseif ($currentRole === 'kepsek'): ?>
                <div class="menu-category">Menu Eksekutif</div>
                <a href="<?= base_url('kepsek/dashboard'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-pie"></i>
                    <span>Laporan Eksekutif</span>
                </a>
                <a href="<?= base_url('kepsek/laporan'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'laporan' ? 'active' : ''; ?>">
                    <i class="fas fa-print"></i>
                    <span>Cetak Laporan</span>
                </a>
                <a href="<?= base_url('kepsek/pengguna'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'pengguna' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Data Pengguna</span>
                </a>

                <div class="menu-category" style="margin-top: 0.8rem;">Monitoring</div>
                <a href="<?= base_url('log_aktivitas'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'log' ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Log Aktivitas</span>
                </a>

                <div class="menu-category" style="margin-top: 0.8rem;">Pengaturan Akun</div>
                <a href="<?= base_url('auth/logout'); ?>" class="sidebar-nav-link nav-logout">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </a>

            <?php else: // Admin & default ?>
                <div class="menu-category">Menu Utama</div>
                <a href="<?= base_url('admin/dashboard'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'dashboard' ? 'active' : ''; ?>">
                    <i class="fas fa-chart-line"></i>
                    <span>Dashboard</span>
                </a>
                <a href="<?= base_url('admin/katalog'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'katalog' ? 'active' : ''; ?>">
                    <i class="fas fa-book"></i>
                    <span>Katalog Buku</span>
                </a>
                <a href="<?= base_url('rak'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'rak' ? 'active' : ''; ?>">
                    <i class="fas fa-layer-group"></i>
                    <span>Manajemen Rak</span>
                </a>

                <div class="menu-category" style="margin-top: 0.8rem;">Sirkulasi & Layanan</div>
                <a href="<?= base_url('peminjaman'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'peminjaman' ? 'active' : ''; ?>">
                    <i class="fas fa-arrow-right-arrow-left"></i>
                    <span>Peminjaman & Kembali</span>
                </a>
                <a href="<?= base_url('kepsek/pengguna'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'pengguna' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i>
                    <span>Data Anggota</span>
                </a>

                <div class="menu-category" style="margin-top: 0.8rem;">Monitoring & Laporan</div>
                <a href="<?= base_url('kepsek/laporan'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'laporan' ? 'active' : ''; ?>">
                    <i class="fas fa-file-invoice"></i>
                    <span>Laporan Sirkulasi</span>
                </a>
                <a href="<?= base_url('log_aktivitas'); ?>" class="sidebar-nav-link <?= ($active_menu ?? '') === 'log' ? 'active' : ''; ?>">
                    <i class="fas fa-clipboard-check"></i>
                    <span>Log Aktivitas</span>
                </a>

                <div class="menu-category" style="margin-top: 0.8rem;">Pengaturan Akun</div>
                <a href="<?= base_url('auth/logout'); ?>" class="sidebar-nav-link nav-logout">
                    <i class="fas fa-arrow-right-from-bracket"></i>
                    <span>Keluar (Logout)</span>
                </a>
            <?php endif; ?>
        </div>
    </aside>

    <!-- ── MAIN WRAPPER ── -->
    <div class="main-wrapper">
        <!-- Topbar Header -->
        <header class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn-sidebar-toggle" id="btnSidebarToggle" type="button" aria-label="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <h2 class="page-header-title">
                        <i class="<?= $page_icon ?? 'fas fa-th-large'; ?> text-primary" style="font-size: 1.15rem;"></i>
                        <?= esc($title ?? 'Dashboard'); ?>
                    </h2>
                    <p class="page-header-subtitle d-none d-sm-block">
                        <?= esc($subtitle ?? 'Sistem Informasi Perpustakaan Terpadu'); ?>
                    </p>
                </div>
            </div>

            <!-- Topbar Right Items -->
            <div class="topbar-right">
                <div class="date-badge d-none d-md-flex">
                    <i class="far fa-calendar-alt text-primary"></i>
                    <span><?= date('l, d F Y'); ?></span>
                </div>

                <!-- User Profile Dropdown -->
                <div class="dropdown">
                    <div class="user-profile-btn" data-bs-toggle="dropdown" aria-expanded="false">
                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($userName); ?>&background=4f46e5&color=fff&bold=true" alt="Avatar" class="user-avatar-img">
                        <div class="user-info d-none d-sm-block">
                            <div class="user-name"><?= esc($userName); ?></div>
                            <div class="user-role-badge"><i class="fas fa-shield-halved me-1"></i><?= esc($userRole); ?></div>
                        </div>
                        <i class="fas fa-chevron-down text-muted ms-1" style="font-size: 0.75rem;"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2" style="font-size: 0.88rem;">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold"><?= esc($userName); ?></div>
                            <small class="text-muted">@<?= esc($userHandle); ?> &bull; <?= esc($userRole); ?></small>
                        </li>
                        <?php if ($currentRole === 'siswa'): ?>
                            <li><a class="dropdown-item py-2" href="<?= base_url('siswa/profil'); ?>"><i class="fas fa-user-circle me-2 text-primary"></i>Profil Saya</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('siswa/dashboard'); ?>"><i class="fas fa-book-reader me-2 text-primary"></i>Pinjaman Saya</a></li>
                        <?php elseif ($currentRole === 'kepsek'): ?>
                            <li><a class="dropdown-item py-2" href="<?= base_url('kepsek/dashboard'); ?>"><i class="fas fa-chart-pie me-2 text-primary"></i>Dashboard Eksekutif</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('log_aktivitas'); ?>"><i class="fas fa-history me-2 text-primary"></i>Audit Trail</a></li>
                        <?php else: ?>
                            <li><a class="dropdown-item py-2" href="<?= base_url('admin/dashboard'); ?>"><i class="fas fa-user-circle me-2 text-primary"></i>Profil Akun</a></li>
                            <li><a class="dropdown-item py-2" href="<?= base_url('log_aktivitas'); ?>"><i class="fas fa-history me-2 text-primary"></i>Riwayat Aksi</a></li>
                        <?php endif; ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2 text-danger" href="<?= base_url('auth/logout'); ?>"><i class="fas fa-sign-out-alt me-2"></i>Keluar</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Content Body -->
        <main class="content-body">
            <!-- Flash Message Alerts -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="fas fa-circle-check fs-5"></i>
                    <div><?= session()->getFlashdata('success'); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="fas fa-circle-exclamation fs-5"></i>
                    <div><?= session()->getFlashdata('error'); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Main Dynamic Page Content -->
            <?= $this->renderSection('content'); ?>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <div>
                &copy; <?= date('Y'); ?> <strong class="text-dark">SIPERPUS</strong> &mdash; MTs Islamiyah Ciputat. Hak Cipta Dilindungi.
            </div>
            <div>
                <span class="badge bg-light text-secondary border px-2.5 py-1.5 rounded-pill">
                    <i class="fas fa-code-branch me-1 text-primary"></i>v2.4 CI4 & Bootstrap 5
                </span>
            </div>
        </footer>
    </div>

    <!-- Bootstrap 5.3 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Mobile Sidebar Toggle Script -->
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const btnSidebarToggle = document.getElementById('btnSidebarToggle');

        if (btnSidebarToggle) {
            btnSidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('show');
                sidebarOverlay.classList.toggle('show');
            });
        }

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', () => {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            });
        }
    </script>
    <?= $this->renderSection('scripts'); ?>
</body>
</html>

