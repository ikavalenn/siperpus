<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --primary: #1a365d; --sidebar: 240px; }
        * { box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f0f4f8; margin: 0; }

        .sidebar {
            position: fixed; top: 0; left: 0;
            width: var(--sidebar); height: 100vh;
            background: linear-gradient(180deg, #1a365d 0%, #0d2444 100%);
            display: flex; flex-direction: column; z-index: 100;
            box-shadow: 4px 0 20px rgba(0,0,0,0.18);
        }
        .sidebar-brand { padding: 1.25rem; border-bottom: 1px solid rgba(255,255,255,0.08); display: flex; align-items: center; gap: 0.7rem; }
        .sidebar-brand img { width: 40px; height: 40px; border-radius: 50%; background: white; padding: 3px; object-fit: contain; }
        .brand-text .name { font-size: 1rem; font-weight: 700; color: white; }
        .brand-text .sub  { font-size: 0.62rem; color: rgba(255,255,255,0.45); }
        .sidebar-nav { flex: 1; padding: 1rem 0.75rem; }
        .nav-label { font-size: 0.63rem; font-weight: 600; color: rgba(255,255,255,0.35); letter-spacing: 1px; text-transform: uppercase; padding: 0.6rem 0.75rem 0.2rem; }
        .nav-item-link { display: flex; align-items: center; gap: 0.7rem; padding: 0.6rem 0.85rem; border-radius: 8px; color: rgba(255,255,255,0.68); text-decoration: none; font-size: 0.83rem; transition: all 0.18s; margin-bottom: 2px; }
        .nav-item-link i { width: 17px; text-align: center; font-size: 0.88rem; }
        .nav-item-link:hover { background: rgba(255,255,255,0.1); color: white; }
        .nav-item-link.active { background: rgba(13,110,253,0.32); color: white; font-weight: 600; }
        .nav-item-link.logout { color: rgba(255,140,140,0.8); }
        .nav-item-link.logout:hover { background: rgba(220,53,69,0.2); color: #ff7070; }

        .main { margin-left: var(--sidebar); min-height: 100vh; }
        .topbar { background: white; padding: 0.85rem 1.75rem; display: flex; align-items: center; justify-content: space-between; box-shadow: 0 2px 8px rgba(0,0,0,0.06); position: sticky; top: 0; z-index: 50; }
        .topbar-title { font-size: 1rem; font-weight: 600; color: #1a365d; }
        .topbar-sub { font-size: 0.74rem; color: #aaa; }
        .admin-pill { display: flex; align-items: center; gap: 0.55rem; background: #f0f4f8; border-radius: 50px; padding: 0.35rem 1rem 0.35rem 0.35rem; }
        .admin-avatar { width: 34px; height: 34px; border-radius: 50%; background: linear-gradient(135deg, #1a365d, #0d6efd); display: flex; align-items: center; justify-content: center; color: white; font-size: 0.8rem; font-weight: 700; }
        .admin-name { font-size: 0.8rem; font-weight: 600; color: #333; }
        .admin-role { font-size: 0.68rem; color: #999; }
        .content { padding: 1.75rem; }

        .form-card { background: white; border-radius: 16px; box-shadow: 0 2px 16px rgba(0,0,0,0.07); overflow: hidden; max-width: 680px; margin: 0 auto; }
        .form-card-header { background: linear-gradient(135deg, #b45309 0%, #d97706 100%); padding: 1.4rem 1.75rem; color: white; }
        .form-card-header h5 { font-size: 1.05rem; font-weight: 700; margin: 0 0 0.2rem; }
        .form-card-header p  { font-size: 0.78rem; opacity: 0.85; margin: 0; }
        .form-card-body { padding: 1.75rem; }

        .form-label { font-size: 0.8rem; font-weight: 600; color: #555; margin-bottom: 0.4rem; }
        .form-control {
            border: 1.5px solid #e2e8f0; border-radius: 9px;
            font-size: 0.86rem; font-family: 'Poppins', sans-serif;
            padding: 0.55rem 0.85rem; transition: all 0.2s;
        }
        .form-control:focus { border-color: #d97706; box-shadow: 0 0 0 3px rgba(217,119,6,0.1); outline: none; }

        /* Genre Picker */
        .genre-picker { display: flex; flex-wrap: wrap; gap: 0.5rem; }
        .genre-opt {
            display: flex; align-items: center; gap: 0.4rem;
            padding: 0.45rem 0.9rem; border-radius: 50px;
            border: 1.5px solid #e2e8f0; background: #f8fafc;
            cursor: pointer; font-size: 0.78rem; font-weight: 500;
            color: #555; transition: all 0.18s; user-select: none;
        }
        .genre-opt i { font-size: 0.72rem; }
        .genre-opt:hover { border-color: #d97706; color: #d97706; background: #fffbeb; }
        .genre-opt.selected { font-weight: 600; }

        .genre-opt[data-genre="Romance"].selected   { border-color: #e11d48; color: #e11d48; background: #fff1f2; }
        .genre-opt[data-genre="Thriller"].selected  { border-color: #7c3aed; color: #7c3aed; background: #faf5ff; }
        .genre-opt[data-genre="Islami"].selected    { border-color: #059669; color: #059669; background: #f0fdf4; }
        .genre-opt[data-genre="Sains"].selected     { border-color: #0284c7; color: #0284c7; background: #eff6ff; }
        .genre-opt[data-genre="Sejarah"].selected   { border-color: #b45309; color: #b45309; background: #fffbeb; }
        .genre-opt[data-genre="Motivasi"].selected  { border-color: #d97706; color: #d97706; background: #fffbeb; }
        .genre-opt[data-genre="Fiksi"].selected     { border-color: #6366f1; color: #6366f1; background: #eef2ff; }
        .genre-opt[data-genre="Lainnya"].selected   { border-color: #64748b; color: #64748b; background: #f8fafc; }

        .genre-selected-info { margin-top: 0.6rem; font-size: 0.76rem; color: #888; }
        .genre-selected-info span { font-weight: 600; color: #1a365d; }

        .divider { border: none; border-top: 1px solid #f0f4f8; margin: 1.25rem 0; }

        .btn-update {
            background: linear-gradient(135deg, #d97706, #b45309);
            border: none; border-radius: 9px; color: white;
            padding: 0.6rem 1.6rem; font-size: 0.88rem; font-weight: 600;
            font-family: 'Poppins', sans-serif; cursor: pointer;
            transition: all 0.2s; box-shadow: 0 4px 12px rgba(217,119,6,0.3);
        }
        .btn-update:hover { transform: translateY(-1px); box-shadow: 0 6px 18px rgba(217,119,6,0.4); }
        .btn-batal {
            background: #f0f4f8; border: none; border-radius: 9px; color: #555;
            padding: 0.6rem 1.3rem; font-size: 0.88rem; font-weight: 500;
            font-family: 'Poppins', sans-serif; text-decoration: none;
            display: inline-flex; align-items: center; gap: 0.4rem; transition: all 0.2s;
        }
        .btn-batal:hover { background: #e2e8f0; color: #333; }

        @media (max-width: 768px) { .sidebar { display: none; } .main { margin-left: 0; } }
    </style>
</head>
<body>
<?php
    $isRakNovel  = (stripos($rak['nama_rak'], 'novel') !== false);
    $genreAktif  = $buku['genre'] ?? 'Lainnya';
    $genreList   = ['Romance','Thriller','Islami','Sains','Sejarah','Motivasi','Fiksi','Lainnya'];
    $genreIcons  = [
        'Romance' =>'fas fa-heart','Thriller'=>'fas fa-skull','Islami'=>'fas fa-mosque',
        'Sains'   =>'fas fa-flask','Sejarah' =>'fas fa-landmark','Motivasi'=>'fas fa-fire',
        'Fiksi'   =>'fas fa-dragon','Lainnya'=>'fas fa-ellipsis-h',
    ];
?>

<!-- SIDEBAR -->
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
        <a href="<?= base_url('rak'); ?>" class="nav-item-link"><i class="fas fa-th-large"></i> Dashboard</a>
        <a href="<?= base_url('peminjaman'); ?>" class="nav-item-link"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
        <div class="nav-label" style="margin-top:0.5rem;">Akun</div>
        <a href="<?= base_url('auth/logout'); ?>" class="nav-item-link logout"><i class="fas fa-sign-out-alt"></i> Keluar</a>
    </nav>
</div>

<!-- MAIN -->
<div class="main">
    <div class="topbar">
        <div>
            <div class="topbar-title"><i class="fas fa-pen me-2 text-warning" style="font-size:0.9rem;"></i>Edit Buku</div>
            <div class="topbar-sub">Rak: <?= $rak['nama_rak']; ?></div>
        </div>
        <div class="admin-pill">
            <div class="admin-avatar">A</div>
            <div><div class="admin-name">Administrator</div><div class="admin-role">Admin Perpustakaan</div></div>
        </div>
    </div>

    <div class="content">
        <div class="form-card">
            <div class="form-card-header">
                <h5><i class="fas fa-pen me-2"></i>Edit Data Buku</h5>
                <p>Perbarui informasi buku di Rak <strong><?= $rak['nama_rak']; ?></strong></p>
            </div>
            <div class="form-card-body">
                <form action="<?= base_url('buku/update'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                    <input type="hidden" name="id_rak"  value="<?= $buku['id_rak']; ?>">
                    <input type="hidden" name="genre"   id="inputGenre" value="<?= $genreAktif; ?>">

                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-book me-1 text-warning"></i> Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control" value="<?= $buku['judul_buku']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-pen-nib me-1 text-warning"></i> Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?= $buku['penulis']; ?>">
                    </div>

                    <?php if ($isRakNovel): ?>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-tags me-1 text-warning"></i> Genre Novel</label>
                        <div class="genre-picker">
                            <?php foreach ($genreList as $g): ?>
                            <div class="genre-opt <?= ($genreAktif === $g) ? 'selected' : ''; ?>" data-genre="<?= $g; ?>">
                                <i class="<?= $genreIcons[$g]; ?>"></i> <?= $g; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="genre-selected-info">Genre dipilih: <span id="genreLabel"><?= $genreAktif; ?></span></div>
                    </div>
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-cubes me-1 text-warning"></i> Stok</label>
                        <input type="number" name="stok" class="form-control" value="<?= $buku['stok']; ?>" min="0" style="max-width:140px;">
                    </div>

                    <hr class="divider">
                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= base_url('buku/rak/' . $buku['id_rak']); ?>" class="btn-batal">
                            <i class="fas fa-arrow-left"></i> Batal
                        </a>
                        <button type="submit" class="btn-update">
                            <i class="fas fa-save me-1"></i> Update Buku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    const opts = document.querySelectorAll('.genre-opt');
    const inputGenre = document.getElementById('inputGenre');
    const genreLabel = document.getElementById('genreLabel');

    opts.forEach(opt => {
        opt.addEventListener('click', () => {
            opts.forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            const g = opt.dataset.genre;
            inputGenre.value = g;
            if (genreLabel) genreLabel.textContent = g;
        });
    });
</script>
</body>
</html>