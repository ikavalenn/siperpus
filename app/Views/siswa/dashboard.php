<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a365d;
            --accent: #0d6efd;
            --sidebar-width: 240px;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f4f8;
            margin: 0;
        }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed;
            top: 0; left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1a365d 0%, #0d2444 100%);
            display: flex;
            flex-direction: column;
            z-index: 100;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }

        .sidebar-brand {
            padding: 1.4rem 1.4rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.12);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1rem;
        }

        .brand-name {
            font-size: 1.05rem;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
        }

        .brand-sub {
            font-size: 0.65rem;
            color: rgba(255,255,255,0.5);
            margin-top: -2px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 1rem 0.75rem;
            overflow-y: auto;
        }

        .nav-section-label {
            font-size: 0.65rem;
            font-weight: 600;
            color: rgba(255,255,255,0.35);
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 0.5rem 0.75rem 0.25rem;
        }

        .nav-link-item {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.65rem 0.85rem;
            border-radius: 8px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.2s;
            margin-bottom: 2px;
        }

        .nav-link-item i {
            width: 18px;
            text-align: center;
            font-size: 0.9rem;
        }

        .nav-link-item:hover,
        .nav-link-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-link-item.active {
            background: rgba(13,110,253,0.35);
            color: white;
            font-weight: 600;
        }

        .nav-link-item.logout {
            color: rgba(255,150,150,0.8);
        }
        .nav-link-item.logout:hover {
            background: rgba(220,53,69,0.2);
            color: #ff6b6b;
        }

        /* ── Main Content ── */
        .main-wrap {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 0.9rem 1.75rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            position: sticky;
            top: 0;
            z-index: 50;
        }

        .topbar-title {
            font-size: 1.05rem;
            font-weight: 600;
            color: #1a365d;
        }

        .user-pill {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            background: #f0f4f8;
            border-radius: 50px;
            padding: 0.4rem 1rem 0.4rem 0.4rem;
        }

        .user-avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            border: 2px solid #0d6efd;
        }

        .user-name {
            font-size: 0.82rem;
            font-weight: 600;
            color: #333;
        }

        .user-class {
            font-size: 0.72rem;
            color: #888;
        }

        /* Content Body */
        .content-body {
            padding: 1.75rem;
        }

        /* Stat Cards */
        .stat-card {
            background: white;
            border-radius: 14px;
            padding: 1.25rem 1.4rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.1);
        }

        .stat-icon {
            width: 50px; height: 50px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .stat-icon.blue   { background: #eff6ff; color: #0d6efd; }
        .stat-icon.yellow { background: #fffbeb; color: #f59e0b; }
        .stat-icon.red    { background: #fef2f2; color: #ef4444; }
        .stat-icon.green  { background: #f0fdf4; color: #22c55e; }

        .stat-label {
            font-size: 0.72rem;
            font-weight: 600;
            color: #888;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a365d;
            line-height: 1.1;
        }

        /* Table Card */
        .table-card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            overflow: hidden;
        }

        .table-card-header {
            padding: 1rem 1.4rem;
            border-bottom: 1px solid #f0f4f8;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-header h6 {
            font-weight: 700;
            color: #1a365d;
            margin: 0;
            font-size: 0.9rem;
        }

        .table th {
            font-size: 0.77rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #888;
            border-bottom: 2px solid #f0f4f8;
            background: #fafbfc;
            padding: 0.85rem 1rem;
        }

        .table td {
            font-size: 0.85rem;
            color: #444;
            vertical-align: middle;
            padding: 0.8rem 1rem;
            border-bottom: 1px solid #f5f7fa;
        }

        .table tbody tr:last-child td { border-bottom: none; }

        .table tbody tr:hover { background: #f9fbff; }

        .badge-status {
            padding: 0.35em 0.75em;
            border-radius: 50px;
            font-size: 0.72rem;
            font-weight: 600;
        }

        .badge-pinjam {
            background: #fffbeb;
            color: #b45309;
        }

        .badge-kembali {
            background: #f0fdf4;
            color: #15803d;
        }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-wrap { margin-left: 0; }
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <div class="brand-logo">
            <div class="brand-icon"><i class="fas fa-book-reader"></i></div>
            <div>
                <div class="brand-name">SIPERPUS</div>
                <div class="brand-sub">MTs Islamiyah</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Menu Utama</div>
        <a href="#" class="nav-link-item active">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="<?= base_url('buku'); ?>" class="nav-link-item">
            <i class="fas fa-book"></i> Koleksi Buku
        </a>
        <a href="#" class="nav-link-item">
            <i class="fas fa-hand-holding-heart"></i> Pinjam Buku
        </a>
        <a href="#" class="nav-link-item">
            <i class="fas fa-history"></i> Riwayat Saya
        </a>
        <div class="nav-section-label" style="margin-top:0.5rem;">Akun</div>
        <a href="<?= base_url('auth/logout'); ?>" class="nav-link-item logout">
            <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
    </nav>
</div>

<!-- Main -->
<div class="main-wrap">
    <!-- Topbar -->
    <div class="topbar">
        <div class="topbar-title">
            <i class="fas fa-th-large me-2 text-primary"></i> Dashboard Siswa
        </div>
        <div class="user-pill">
            <img class="user-avatar"
                 src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama_lengkap']); ?>&background=1a365d&color=fff&bold=true"
                 alt="Avatar">
            <div>
                <div class="user-name"><?= $user['nama_lengkap']; ?></div>
                <div class="user-class"><?= $user['kelas']; ?></div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="content-body">
        <!-- Stat Cards -->
        <?php
            $aktif = array_filter($pinjaman, fn($p) => $p['status'] == 'Dipinjam');
            $kembali = count($pinjaman) - count($aktif);
        ?>
        <div class="row g-3 mb-4">
            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div>
                    <div>
                        <div class="stat-label">Total Pinjaman</div>
                        <div class="stat-value"><?= count($pinjaman); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon yellow"><i class="fas fa-book-open"></i></div>
                    <div>
                        <div class="stat-label">Sedang Dipinjam</div>
                        <div class="stat-value"><?= count($aktif); ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
                    <div>
                        <div class="stat-label">Terlambat</div>
                        <div class="stat-value"><?= $jumlah_terlambat; ?></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6">
                <div class="stat-card">
                    <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                    <div>
                        <div class="stat-label">Sudah Kembali</div>
                        <div class="stat-value"><?= $kembali; ?></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-card">
            <div class="table-card-header">
                <h6><i class="fas fa-list me-2 text-primary"></i>Data Peminjaman Aktif</h6>
                <button class="btn btn-sm btn-outline-primary" style="border-radius:8px; font-size:0.78rem; padding:0.3rem 0.9rem;">
                    <i class="fas fa-print me-1"></i> Cetak
                </button>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($pinjaman)): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="fas fa-book fa-2x mb-2 d-block opacity-25"></i>
                                    Kamu belum meminjam buku apa pun.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach($pinjaman as $p): ?>
                            <tr>
                                <td>
                                    <div style="display:flex; align-items:center; gap:0.6rem;">
                                        <div style="width:32px;height:32px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fas fa-book text-primary" style="font-size:0.75rem;"></i>
                                        </div>
                                        <span style="font-weight:500;"><?= $p['judul']; ?></span>
                                    </div>
                                </td>
                                <td><?= date('d/m/Y', strtotime($p['tanggal_pinjam'])); ?></td>
                                <td style="font-weight:600; color:#e74c3c;"><?= date('d/m/Y', strtotime($p['tgl_kembali'])); ?></td>
                                <td>
                                    <?php if($p['status'] == 'Dipinjam'): ?>
                                        <span class="badge-status badge-pinjam"><i class="fas fa-clock me-1"></i>Belum Kembali</span>
                                    <?php else: ?>
                                        <span class="badge-status badge-kembali"><i class="fas fa-check me-1"></i>Sudah Kembali</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
