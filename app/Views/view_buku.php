<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksi Rak: <?= $rak['nama_rak']; ?> - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1a365d; --accent: #0d6efd; --sidebar: 240px; }
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; margin: 0; }

        /* SIDEBAR */
        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar); height: 100vh;
            background: linear-gradient(180deg, #1a365d 0%, #0d2444 100%);
            display: flex; flex-direction: column; z-index: 100;
            box-shadow: 4px 0 20px rgba(0,0,0,0.18);
        }
        .sidebar-brand {
            padding: 1.25rem 1.25rem 0.9rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 0.7rem;
        }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; background: white; padding: 3px; object-fit: contain; }
        .brand-text .name { font-size: 1rem; font-weight: 700; color: white; }
        .brand-text .sub  { font-size: 0.62rem; color: rgba(255,255,255,0.45); }
        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; overflow-y: auto; }
        .nav-label {
            font-size: 0.63rem; font-weight: 600; color: rgba(255,255,255,0.35);
            letter-spacing: 1px; text-transform: uppercase; padding: 0.6rem 0.75rem 0.2rem;
        }
        .nav-item-link {
            display: flex; align-items: center; gap: 0.7rem;
            padding: 0.6rem 0.85rem; border-radius: 8px;
            color: rgba(255,255,255,0.68); text-decoration: none;
            font-size: 0.83rem; transition: all 0.18s; margin-bottom: 2px;
        }
        .nav-item-link i { width: 17px; text-align: center; font-size: 0.88rem; }
        .nav-item-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-item-link.active { background: rgba(13,110,253,0.32); color: white; font-weight: 600; }
        .nav-item-link.logout { color: rgba(255,140,140,0.8); }
        .nav-item-link.logout:hover { background: rgba(220,53,69,0.2); color: #ff7070; }

        /* MAIN */
        .main { margin-left: var(--sidebar); min-height: 100vh; }
        .topbar {
            background: white; padding: 0.85rem 1.75rem;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: sticky; top: 0; z-index: 50;
        }
        .topbar-title { font-size: 1rem; font-weight: 600; color: #1a365d; }
        .topbar-sub { font-size: 0.74rem; color: #aaa; }
        .admin-pill {
            display: flex; align-items: center; gap: 0.55rem;
            background: #f0f4f8; border-radius: 50px; padding: 0.35rem 1rem 0.35rem 0.35rem;
        }
        .admin-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            background: linear-gradient(135deg, #1a365d, #0d6efd);
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 0.8rem; font-weight: 700;
        }
        .admin-name { font-size: 0.8rem; font-weight: 600; color: #333; }
        .admin-role { font-size: 0.68rem; color: #999; }
        .content { padding: 1.75rem; }

        /* HERO */
        .hero-banner {
            background: linear-gradient(135deg, #1a365d 0%, #0d6efd 60%, #38bdf8 100%);
            border-radius: 16px; padding: 1.5rem 2rem; color: white;
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 1.5rem; position: relative; overflow: hidden;
        }
        .hero-banner::before {
            content: ''; position: absolute; right: -40px; top: -40px;
            width: 200px; height: 200px; background: rgba(255,255,255,0.06);
            border-radius: 50%; pointer-events: none;
        }
        .hero-title { font-size: 1.2rem; font-weight: 700; margin-bottom: 0.2rem; }
        .hero-sub   { font-size: 0.8rem; opacity: 0.8; }
        .btn-hero-primary {
            background: white; color: #1a365d; border: none; border-radius: 8px;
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
            transition: all 0.2s;
        }
        .btn-hero-outline:hover { background: rgba(255,255,255,0.25); color: white; }

        /* GENRE FILTER */
        .genre-section {
            background: white; border-radius: 14px;
            padding: 1.1rem 1.4rem; margin-bottom: 1.25rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
        }
        .genre-label { font-size: 0.72rem; font-weight: 700; color: #999; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 0.7rem; }
        .genre-pills { display: flex; flex-wrap: wrap; gap: 0.4rem; }

        .genre-pill {
            padding: 0.35rem 0.9rem;
            border-radius: 50px;
            font-size: 0.78rem;
            font-weight: 500;
            cursor: pointer;
            border: 1.5px solid transparent;
            transition: all 0.18s;
            text-decoration: none;
        }
        .genre-pill.all       { background: #1a365d; color: white; border-color: #1a365d; }
        .genre-pill.all:hover { background: #0d2444; }
        .genre-pill:not(.all) { background: #f0f4f8; color: #555; border-color: #e2e8f0; }
        .genre-pill:not(.all):hover { border-color: #0d6efd; color: #0d6efd; background: #eff6ff; }
        .genre-pill.active:not(.all) { background: #eff6ff; color: #0d6efd; border-color: #0d6efd; font-weight: 600; }

        /* Genre icon colors */
        .gp-romance  { --gc: #e11d48; }
        .gp-thriller { --gc: #7c3aed; }
        .gp-islami   { --gc: #059669; }
        .gp-sains    { --gc: #0284c7; }
        .gp-sejarah  { --gc: #b45309; }
        .gp-motivasi { --gc: #f59e0b; }
        .gp-fiksi    { --gc: #6366f1; }
        .gp-lainnya  { --gc: #64748b; }
        .genre-pill.gp-romance.active, .genre-pill.gp-romance:hover  { border-color: #e11d48; color: #e11d48; background: #fff1f2; }
        .genre-pill.gp-thriller.active,.genre-pill.gp-thriller:hover { border-color: #7c3aed; color: #7c3aed; background: #faf5ff; }
        .genre-pill.gp-islami.active,  .genre-pill.gp-islami:hover   { border-color: #059669; color: #059669; background: #f0fdf4; }
        .genre-pill.gp-sains.active,   .genre-pill.gp-sains:hover    { border-color: #0284c7; color: #0284c7; background: #eff6ff; }
        .genre-pill.gp-sejarah.active, .genre-pill.gp-sejarah:hover  { border-color: #b45309; color: #b45309; background: #fffbeb; }
        .genre-pill.gp-motivasi.active,.genre-pill.gp-motivasi:hover { border-color: #f59e0b; color: #d97706; background: #fffbeb; }
        .genre-pill.gp-fiksi.active,   .genre-pill.gp-fiksi:hover    { border-color: #6366f1; color: #6366f1; background: #eef2ff; }
        .genre-pill.gp-lainnya.active, .genre-pill.gp-lainnya:hover  { border-color: #64748b; color: #64748b; background: #f8fafc; }

        /* SEARCH BAR */
        .search-bar-wrap {
            background: white; border-radius: 14px;
            padding: 1rem 1.4rem; margin-bottom: 1.25rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.06);
            display: flex; align-items: center; gap: 0.75rem;
        }
        .search-input-wrap { position: relative; flex: 1; }
        .search-input-wrap i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #aaa; font-size: 0.85rem; }
        .search-input-wrap input {
            width: 100%; padding: 0.55rem 1rem 0.55rem 2.2rem;
            border: 1.5px solid #e2e8f0; border-radius: 8px;
            font-size: 0.85rem; font-family: 'Poppins', sans-serif;
            transition: border-color 0.2s;
        }
        .search-input-wrap input:focus { outline: none; border-color: #0d6efd; box-shadow: 0 0 0 3px rgba(13,110,253,0.08); }
        .btn-search {
            background: #0d6efd; color: white; border: none; border-radius: 8px;
            padding: 0.55rem 1.2rem; font-size: 0.83rem; font-weight: 600; cursor: pointer;
            transition: all 0.2s; white-space: nowrap;
        }
        .btn-search:hover { background: #0a58ca; }
        .btn-reset {
            background: #f0f4f8; color: #666; border: none; border-radius: 8px;
            padding: 0.55rem 1rem; font-size: 0.83rem; cursor: pointer; transition: all 0.2s;
        }
        .btn-reset:hover { background: #e2e8f0; }

        /* TABLE CARD */
        .table-card { background: white; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,0.06); overflow: hidden; }
        .table-card-header {
            padding: 1rem 1.4rem; border-bottom: 1px solid #f0f4f8;
            display: flex; align-items: center; justify-content: space-between;
        }
        .table-card-header h6 { font-weight: 700; color: #1a365d; margin: 0; font-size: 0.92rem; }
        .table-count { font-size: 0.75rem; color: #aaa; }
        .table thead th {
            font-size: 0.72rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 0.5px; color: #999; background: #fafbfc;
            border-bottom: 2px solid #f0f4f8; padding: 0.85rem 1rem;
        }
        .table tbody td {
            font-size: 0.84rem; color: #444; vertical-align: middle;
            padding: 0.8rem 1rem; border-bottom: 1px solid #f5f7fa;
        }
        .table tbody tr:last-child td { border-bottom: none; }
        .table tbody tr:hover { background: #f9fbff; }

        /* Genre badge inside table */
        .genre-tag {
            display: inline-flex; align-items: center; gap: 0.3rem;
            border-radius: 5px; padding: 0.15rem 0.5rem;
            font-size: 0.68rem; font-weight: 600;
        }
        .gt-romance  { background: #fff1f2; color: #e11d48; }
        .gt-thriller { background: #faf5ff; color: #7c3aed; }
        .gt-islami   { background: #f0fdf4; color: #059669; }
        .gt-sains    { background: #eff6ff; color: #0284c7; }
        .gt-sejarah  { background: #fffbeb; color: #b45309; }
        .gt-motivasi { background: #fffbeb; color: #d97706; }
        .gt-fiksi    { background: #eef2ff; color: #6366f1; }
        .gt-lainnya  { background: #f8fafc; color: #64748b; }

        .stok-badge {
            width: 30px; height: 30px; border-radius: 50%;
            background: #1a365d; color: white;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.78rem; font-weight: 700;
        }
        .stok-habis { background: #fef2f2; color: #dc2626; }

        .badge-tersedia { background: #f0fdf4; color: #16a34a; border-radius: 50px; padding: 0.25em 0.7em; font-size: 0.72rem; font-weight: 600; }
        .badge-habis    { background: #fef2f2; color: #dc2626; border-radius: 50px; padding: 0.25em 0.7em; font-size: 0.72rem; font-weight: 600; }

        .btn-aksi { border-radius: 7px !important; font-size: 0.76rem; padding: 0.32rem 0.65rem; font-weight: 500; }

        .page-footer { text-align: center; padding: 1.5rem; color: #ccc; font-size: 0.74rem; border-top: 1px solid #e8eef4; margin-top: 1rem; }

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
        <a href="<?= base_url('rak'); ?>" class="nav-item-link">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
        <a href="<?= base_url('peminjaman'); ?>" class="nav-item-link">
            <i class="fas fa-exchange-alt"></i> Peminjaman
        </a>
        <div class="nav-label" style="margin-top:0.5rem;">Manajemen</div>
        <a href="<?= base_url('buku/tambah/' . $rak['id_rak']); ?>" class="nav-item-link active">
            <i class="fas fa-plus-circle"></i> Tambah Buku
        </a>
        <a href="<?= base_url('rak/tambah'); ?>" class="nav-item-link">
            <i class="fas fa-layer-group"></i> Tambah Rak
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
        <div>
            <div class="topbar-title">
                <i class="fas fa-book me-2 text-primary" style="font-size:0.9rem;"></i>
                Koleksi Rak: <strong><?= $rak['nama_rak']; ?></strong>
            </div>
            <div class="topbar-sub">Lokasi: <?= $rak['lokasi']; ?></div>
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

        <!-- Hero -->
        <div class="hero-banner">
            <div>
                <div class="hero-title"><i class="fas fa-book-open me-2"></i>Rak: <?= $rak['nama_rak']; ?></div>
                <div class="hero-sub">Lokasi <?= $rak['lokasi']; ?> &mdash; Kelola dan cari buku di rak ini</div>
            </div>
            <div style="display:flex;gap:0.6rem;flex-wrap:wrap;">
                <a href="<?= base_url('buku/tambah/' . $rak['id_rak']); ?>" class="btn-hero-primary">
                    <i class="fas fa-plus"></i> Tambah Buku
                </a>
                <a href="<?= base_url('rak'); ?>" class="btn-hero-outline">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <?php
            $activeGenre    = $genre_filter ?? '';
            $currentKeyword = $keyword ?? '';
            $baseUrl        = base_url('buku/rak/' . $rak['id_rak']);
            $isRakNovel     = (stripos($rak['nama_rak'], 'novel') !== false);
        ?>

        <?php if ($isRakNovel): ?>
        <!-- GENRE FILTER — hanya tampil di Rak Novel -->
        <div class="genre-section">
            <div class="genre-label"><i class="fas fa-tags me-1"></i> Filter Genre Novel</div>
            <div class="genre-pills">
                <?php
                    $genres = [
                        ''         => ['label' => 'Semua',    'icon' => 'fas fa-border-all', 'class' => 'all'],
                        'Romance'  => ['label' => 'Romance',  'icon' => 'fas fa-heart',      'class' => 'gp-romance'],
                        'Thriller' => ['label' => 'Thriller', 'icon' => 'fas fa-skull',      'class' => 'gp-thriller'],
                        'Islami'   => ['label' => 'Islami',   'icon' => 'fas fa-mosque',     'class' => 'gp-islami'],
                        'Sains'    => ['label' => 'Sains',    'icon' => 'fas fa-flask',      'class' => 'gp-sains'],
                        'Sejarah'  => ['label' => 'Sejarah',  'icon' => 'fas fa-landmark',   'class' => 'gp-sejarah'],
                        'Motivasi' => ['label' => 'Motivasi', 'icon' => 'fas fa-fire',       'class' => 'gp-motivasi'],
                        'Fiksi'    => ['label' => 'Fiksi',    'icon' => 'fas fa-dragon',     'class' => 'gp-fiksi'],
                        'Lainnya'  => ['label' => 'Lainnya',  'icon' => 'fas fa-ellipsis-h', 'class' => 'gp-lainnya'],
                    ];

                    foreach ($genres as $key => $g):
                        $isActive   = ($activeGenre === $key);
                        $href       = $baseUrl . '?' . http_build_query(array_filter(['genre' => $key, 'keyword' => $currentKeyword]));
                        $activeClass = $isActive ? 'active' : '';
                ?>
                <a href="<?= $href; ?>" class="genre-pill <?= $g['class']; ?> <?= $activeClass; ?>">
                    <i class="<?= $g['icon']; ?> me-1" style="font-size:0.7rem;"></i><?= $g['label']; ?>
                    <?php if ($key !== '' && isset($genre_counts[$key]) && $genre_counts[$key] > 0): ?>
                        <span style="background:rgba(0,0,0,0.1);border-radius:50px;padding:0.05rem 0.45rem;font-size:0.65rem;margin-left:2px;"><?= $genre_counts[$key]; ?></span>
                    <?php endif; ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- SEARCH BAR -->
        <form action="" method="get" class="search-bar-wrap">
            <?php if ($isRakNovel): ?>
            <input type="hidden" name="genre" value="<?= $activeGenre; ?>">
            <?php endif; ?>
            <div class="search-input-wrap">
                <i class="fas fa-search"></i>
                <input type="text" name="keyword" placeholder="Cari judul atau penulis..." value="<?= htmlspecialchars($currentKeyword); ?>">
            </div>
            <button type="submit" class="btn-search"><i class="fas fa-search me-1"></i> Cari</button>
            <?php if (!empty($currentKeyword) || !empty($activeGenre)): ?>
                <a href="<?= $baseUrl; ?>" class="btn-reset"><i class="fas fa-times me-1"></i> Reset</a>
            <?php endif; ?>
        </form>

        <!-- TABLE -->
        <div class="table-card">
            <div class="table-card-header">
                <h6><i class="fas fa-book me-2 text-primary"></i>Daftar Buku</h6>
                <span class="table-count"><?= count($daftar_buku); ?> buku ditemukan</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th width="45">No</th>
                            <th>Judul Buku</th>
                            <th>Penulis</th>
                            <?php if ($isRakNovel): ?><th>Genre</th><?php endif; ?>
                            <th class="text-center" width="65">Stok</th>
                            <th width="100">Status</th>
                            <th class="text-center" width="160">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($daftar_buku)): ?>
                            <?php foreach ($daftar_buku as $index => $b):
                                $genre = $b['genre'] ?? 'Lainnya';
                                $gtClass = 'gt-' . strtolower($genre);
                                $gtIcons = [
                                    'Romance'  => 'fas fa-heart',
                                    'Thriller' => 'fas fa-skull',
                                    'Islami'   => 'fas fa-mosque',
                                    'Sains'    => 'fas fa-flask',
                                    'Sejarah'  => 'fas fa-landmark',
                                    'Motivasi' => 'fas fa-fire',
                                    'Fiksi'    => 'fas fa-dragon',
                                    'Lainnya'  => 'fas fa-ellipsis-h',
                                ];
                                $gtIcon = $gtIcons[$genre] ?? 'fas fa-tag';
                            ?>
                            <tr>
                                <td class="text-muted"><?= $index + 1; ?></td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:0.6rem;">
                                        <div style="width:32px;height:32px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                            <i class="fas fa-book text-primary" style="font-size:0.72rem;"></i>
                                        </div>
                                        <span style="font-weight:600;color:#1a365d;"><?= $b['judul_buku']; ?></span>
                                    </div>
                                </td>
                                <td style="color:#555;"><?= $b['penulis']; ?></td>
                                <?php if ($isRakNovel): ?>
                                <td>
                                    <span class="genre-tag <?= $gtClass; ?>">
                                        <i class="<?= $gtIcon; ?>" style="font-size:0.6rem;"></i><?= $genre; ?>
                                    </span>
                                </td>
                                <?php endif; ?>
                                <td class="text-center">
                                    <span class="stok-badge <?= $b['stok'] == 0 ? 'stok-habis' : ''; ?>"><?= $b['stok']; ?></span>
                                </td>
                                <td>
                                    <?php if ($b['stok'] > 0): ?>
                                        <span class="badge-tersedia"><i class="fas fa-check me-1"></i>Tersedia</span>
                                    <?php else: ?>
                                        <span class="badge-habis"><i class="fas fa-times me-1"></i>Habis</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <a href="<?= base_url('peminjaman/tambah/' . $b['id_buku']); ?>"
                                           class="btn btn-outline-primary btn-aksi" title="Pinjam">
                                            <i class="fas fa-hand-holding"></i>
                                        </a>
                                        <a href="<?= base_url('buku/edit/' . $b['id_buku']); ?>"
                                           class="btn btn-warning btn-aksi" title="Edit">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        <a href="<?= base_url('buku/hapus/' . $b['id_buku']); ?>"
                                           class="btn btn-danger btn-aksi" title="Hapus"
                                           onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="fas fa-search fa-2x mb-2 d-block opacity-25"></i>
                                    <?php if (!empty($currentKeyword) || !empty($activeGenre)): ?>
                                        Tidak ada buku yang cocok dengan filter yang dipilih.
                                        <br><a href="<?= $baseUrl; ?>" class="text-primary text-decoration-none mt-1 d-inline-block" style="font-size:0.82rem;">Reset filter</a>
                                    <?php else: ?>
                                        Belum ada koleksi buku di rak ini.
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="page-footer">&copy; 2026 SIPERPUS &mdash; Teknik Informatika Universitas Pamulang</div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
