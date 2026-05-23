<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a365d;
            --accent:  #0d6efd;
            --sidebar: 240px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            margin: 0;
        }

        /* ── SIDEBAR ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar);
            height: 100vh;
            background: linear-gradient(180deg, #1a365d 0%, #0d2444 100%);
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(0,0,0,0.18);
        }

        .sidebar-brand {
            padding: 1.25rem 1.25rem 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }

        .sidebar-brand img {
            width: 40px; height: 40px;
            border-radius: 50%;
            background: white;
            padding: 3px;
            object-fit: contain;
        }

        .brand-text .name  { font-size: 1rem; font-weight: 700; color: white; }
        .brand-text .sub   { font-size: 0.62rem; color: rgba(255,255,255,0.45); }

        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }

        .nav-label {
            font-size: 0.63rem; font-weight: 600;
            color: rgba(255,255,255,0.35);
            letter-spacing: 1px; text-transform: uppercase;
            padding: 0.6rem 0.75rem 0.2rem;
        }

        .nav-item-link {
            display: flex; align-items: center; gap: 0.7rem;
            padding: 0.6rem 0.85rem;
            border-radius: 8px;
            color: rgba(255,255,255,0.68);
            text-decoration: none;
            font-size: 0.83rem;
            transition: all 0.18s;
            margin-bottom: 2px;
        }

        .nav-item-link i { width: 17px; text-align: center; font-size: 0.88rem; }

        .nav-item-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-item-link.active { background: rgba(13,110,253,0.32); color: white; font-weight: 600; }
        .nav-item-link.logout { color: rgba(255,140,140,0.8); }
        .nav-item-link.logout:hover { background: rgba(220,53,69,0.2); color: #ff7070; }

        /* ── MAIN ── */
        .main { margin-left: var(--sidebar); min-height: 100vh; }

        /* Topbar */
        .topbar {
            background: white;
            padding: 0.85rem 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky; top: 0; z-index: 50;
        }

        .topbar-left { display: flex; align-items: center; gap: 0.6rem; }
        .topbar-left .page-title { font-size: 1rem; font-weight: 600; color: #1a365d; }
        .topbar-left .breadcrumb-text { font-size: 0.75rem; color: #aaa; margin-top: -2px; }

        .admin-pill {
            display: flex; align-items: center; gap: 0.55rem;
            background: #f0f4f8; border-radius: 50px;
            padding: 0.35rem 1rem 0.35rem 0.35rem;
        }

        .admin-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #1a365d, #0d6efd);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 0.8rem; font-weight: 700;
        }

        .admin-name  { font-size: 0.8rem; font-weight: 600; color: #333; }
        .admin-role  { font-size: 0.68rem; color: #999; }

        /* ── CONTENT ── */
        .content { padding: 1.75rem; }

        /* Hero Banner */
        .hero-banner {
            background: linear-gradient(135deg, #1a365d 0%, #0d6efd 60%, #38bdf8 100%);
            border-radius: 16px;
            padding: 1.75rem 2rem;
            color: white;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        .hero-banner::before {
            content: '';
            position: absolute; 
            right: -40px; 
            top: -40px;
            width: 200px; 
            height: 200px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-banner::after {
            content: '';
            position: absolute; 
            right: 60px; 
            bottom: -60px;
            width: 160px; 
            height: 160px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
            pointer-events: none;
        }

        .hero-title  { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.2rem; }
        .hero-sub    { font-size: 0.82rem; opacity: 0.8; }

        .hero-actions { display: flex; gap: 0.6rem; flex-wrap: wrap; }

        .btn-hero-primary {
            background: white; color: #1a365d;
            border: none; border-radius: 8px;
            padding: 0.5rem 1.1rem; font-size: 0.82rem; font-weight: 600;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;
            transition: all 0.2s;
        }

        .btn-hero-primary:hover { background: #e8f0fe; color: #0d6efd; transform: translateY(-1px); }

        .btn-hero-outline {
            background: rgba(255,255,255,0.15); color: white;
            border: 1px solid rgba(255,255,255,0.35); border-radius: 8px;
            padding: 0.5rem 1.1rem; font-size: 0.82rem; font-weight: 500;
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;
            backdrop-filter: blur(4px); transition: all 0.2s;
        }

        .btn-hero-outline:hover { background: rgba(255,255,255,0.25); color: white; }

        /* Stat Cards */
        .stat-card {
            background: white; border-radius: 14px;
            padding: 1.2rem 1.35rem;
            display: flex; align-items: center; gap: 1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }

        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(0,0,0,0.1); }

        .stat-icon {
            width: 52px; height: 52px; border-radius: 13px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.25rem; flex-shrink: 0;
        }

        .si-blue   { background: #eff6ff; color: #2563eb; }
        .si-green  { background: #f0fdf4; color: #16a34a; }
        .si-yellow { background: #fffbeb; color: #d97706; }
        .si-red    { background: #fef2f2; color: #dc2626; }
        .si-purple { background: #faf5ff; color: #7c3aed; }

        .stat-label { font-size: 0.71rem; font-weight: 600; color: #999; text-transform: uppercase; letter-spacing: 0.5px; }
        .stat-value { font-size: 1.55rem; font-weight: 700; color: #1a365d; line-height: 1.1; }
        .stat-note  { font-size: 0.7rem; color: #bbb; margin-top: 1px; }

        /* Table Card */
        .table-card { background: white; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden; }

        .table-card-header {
            padding: 1rem 1.4rem; border-bottom: 1px solid #f0f4f8;
            display: flex; align-items: center; justify-content: space-between;
        }

        .table-card-header h6 { font-weight: 700; color: #1a365d; margin: 0; font-size: 0.92rem; }

        .table thead th {
            font-size: 0.73rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: 0.5px;
            color: #999; background: #fafbfc;
            border-bottom: 2px solid #f0f4f8;
            padding: 0.85rem 1rem;
        }

        .table tbody td {
            font-size: 0.84rem; color: #444;
            vertical-align: middle;
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f5f7fa;
        }

        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #f9fbff; }

        .rak-badge {
            display: inline-flex; align-items: center; gap: 0.4rem;
            background: #eff6ff; color: #1d4ed8;
            border-radius: 6px; padding: 0.2rem 0.6rem;
            font-size: 0.72rem; font-weight: 600;
        }

        .lokasi-text { color: #666; font-size: 0.82rem; }

        .btn-aksi {
            border-radius: 7px !important;
            font-size: 0.76rem; padding: 0.35rem 0.7rem;
            font-weight: 500;
        }

        /* Footer */
        .page-footer {
            text-align: center; padding: 1.5rem;
            color: #ccc; font-size: 0.74rem;
            border-top: 1px solid #e8eef4;
            margin-top: 1rem;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main { margin-left: 0; }
            .hero-banner { flex-direction: column; gap: 1rem; }
        }
    </style>
</head>
<body>

<!-- ── SIDEBAR ── -->
<div class="sidebar">
    <div class="sidebar-brand">
        <img src="<?= base_url('img/logo_mts.png'); ?>" alt="Logo" onerror="this.style.display='none'">
        <div class="brand-text">
            <div class="name">SIPERPUS</div>
            <div class="sub">MTs Islamiyah Ciputat</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-label">Menu Utama</div>
        <a href="<?= base_url('rak'); ?>" class="nav-item-link active">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="<?= base_url('peminjaman'); ?>" class="nav-item-link">
            <i class="fas fa-exchange-alt"></i> Peminjaman
        </a>

        <div class="nav-label" style="margin-top:0.5rem;">Manajemen</div>
        <a href="<?= base_url('rak/tambah'); ?>" class="nav-item-link">
            <i class="fas fa-plus-circle"></i> Tambah Rak
        </a>

        <div class="nav-label" style="margin-top:0.5rem;">Akun</div>
        <a href="<?= base_url('auth/logout'); ?>" class="nav-item-link logout">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </nav>
</div>

<!-- ── MAIN ── -->
<div class="main">

    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-left">
            <div>
                <div class="page-title"><i class="fas fa-th-large me-2 text-primary" style="font-size:0.9rem;"></i>Dashboard Admin</div>
                <div class="breadcrumb-text">Selamat datang di panel admin SIPERPUS</div>
            </div>
        </div>
        <div class="admin-pill">
            <div class="admin-avatar">A</div>
            <div>
                <div class="admin-name">Administrator</div>
                <div class="admin-role">Admin Perpustakaan</div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="content">

        <!-- Hero Banner -->
        <div class="hero-banner">
            <div>
                <div class="hero-title">
                    <i class="fas fa-book-open me-2"></i>Manajemen Perpustakaan
                </div>
                <div class="hero-sub">MTs Islamiyah Ciputat — Kelola koleksi buku dan peminjaman dengan mudah</div>
            </div>
            <div class="hero-actions">
                <a href="<?= base_url('rak/tambah'); ?>" class="btn-hero-primary">
                    <i class="fas fa-plus"></i> Tambah Rak
                </a>
                <a href="<?= base_url('peminjaman'); ?>" class="btn-hero-outline">
                    <i class="fas fa-list"></i> Daftar Peminjaman
                </a>
            </div>
        </div>

        <!-- Stat Cards -->
        <div class="row g-3 mb-4">
            <div class="col-xl-4 col-md-4 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon si-blue"><i class="fas fa-layer-group"></i></div>
                    <div>
                        <div class="stat-label">Total Rak</div>
                        <div class="stat-value"><?= $total_rak; ?></div>
                        <div class="stat-note">Rak aktif tersedia</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-4 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon si-green"><i class="fas fa-book"></i></div>
                    <div>
                        <div class="stat-label">Total Koleksi Buku</div>
                        <div class="stat-value"><?= $total_buku; ?></div>
                        <div class="stat-note">Judul buku terdaftar</div>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-md-4 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon si-yellow"><i class="fas fa-hand-holding-heart"></i></div>
                    <div>
                        <div class="stat-label">Sedang Dipinjam</div>
                        <div class="stat-value"><?= $total_pinjam; ?></div>
                        <div class="stat-note">Buku belum dikembalikan</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Rak -->
        <div class="table-card">
            <div class="table-card-header">
                <h6><i class="fas fa-layer-group me-2 text-primary"></i>Daftar Rak Buku</h6>
                <a href="<?= base_url('rak/tambah'); ?>" class="btn btn-primary btn-aksi">
                    <i class="fas fa-plus me-1"></i> Tambah Rak
                </a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="50">No</th>
                            <th>Nama Rak</th>
                            <th>Lokasi</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftar_rak)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-box-open fa-2x mb-2 d-block opacity-25"></i>
                                    Belum ada rak yang ditambahkan.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($daftar_rak as $index => $r): ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1; ?></td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width:34px;height:34px;border-radius:9px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fas fa-layer-group text-primary" style="font-size:0.75rem;"></i>
                                        </div>
                                        <span style="font-weight:600; color:#1a365d;"><?= $r['nama_rak']; ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="rak-badge">
                                        <i class="fas fa-map-marker-alt"></i><?= $r['lokasi']; ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="<?= base_url('buku/rak/' . $r['id_rak']); ?>"
                                           class="btn btn-info btn-aksi text-white" title="Lihat Isi Rak">
                                            <i class="fas fa-eye me-1"></i> Isi Rak
                                        </a>
                                        <a href="<?= base_url('rak/edit/' . $r['id_rak']); ?>"
                                           class="btn btn-warning btn-aksi" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('rak/hapus/' . $r['id_rak']); ?>"
                                           class="btn btn-danger btn-aksi" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus rak ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="page-footer">
            &copy; 2026 SIPERPUS &mdash; Teknik Informatika Universitas Pamulang
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>