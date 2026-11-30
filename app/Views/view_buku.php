<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .book-cover-box {
        width: 38px;
        height: 50px;
        border-radius: 8px;
        background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(79, 70, 229, 0.2);
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<?php
    $isRakNovel = (stripos($rak['nama_rak'] ?? '', 'novel') !== false);
    $currentKeyword = $keyword ?? ($_GET['cari'] ?? '');
    $activeGenre = $genre_filter ?? ($_GET['genre'] ?? '');
    $baseUrl = base_url('buku/rak/' . $rak['id_rak']);
?>

<!-- ── HERO / HEADER BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <div class="badge bg-white-subtle text-white border border-white-subtle px-3 py-1 rounded-pill mb-2" style="font-size:0.75rem;">
                <i class="fas fa-map-pin text-warning me-1.5"></i>Lokasi: <?= esc($rak['lokasi']); ?>
            </div>
            <h1 class="hero-title">
                <?= esc($rak['nama_rak']); ?>
            </h1>
            <p class="hero-subtitle">
                Kelola koleksi buku yang tersimpan di dalam rak ini, tambah buku baru, atau cetak barcode rak.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('buku/tambah/' . $rak['id_rak']); ?>" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-plus me-1.5"></i> Tambah Buku ke Rak
                </a>
                <a href="<?= base_url('buku/cetak_barcode/' . $rak['id_rak']); ?>" target="_blank" class="btn btn-light border px-3 py-2 rounded-3 text-dark">
                    <i class="fas fa-barcode me-1.5 text-primary"></i> Cetak Barcode Rak
                </a>
                <a href="<?= base_url('rak'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-arrow-left me-1.5"></i> Kembali ke Rak
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block text-end pe-4">
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); border-radius: 16px; padding: 1.25rem 1.75rem; border: 1px solid rgba(255,255,255,0.12); text-align: left;">
                <div style="font-size: 0.76rem; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600;">Kapasitas Rak</div>
                <div style="font-size: 1.15rem; font-weight: 700; color: #ffffff; margin-top: 3px;">
                    <i class="fas fa-book-bookmark text-success me-1.5"></i><?= count($daftar_buku); ?> Judul Buku
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                    ID Rak: #<?= esc($rak['id_rak']); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── SEARCH & FILTER ── -->
<div class="custom-card mb-4">
    <div class="p-3">
        <form action="<?= $baseUrl; ?>" method="get" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="keyword" class="form-control border-start-0 ps-0" placeholder="Cari judul buku atau penulis..." value="<?= esc($currentKeyword); ?>" style="border-radius: 0 10px 10px 0;">
                </div>
            </div>
            <?php if ($isRakNovel): ?>
                <div class="col-md-3">
                    <select name="genre" class="form-select" style="border-radius:10px;">
                        <option value="">Semua Kategori/Genre</option>
                        <?php
                            $genres = ['Romance', 'Thriller', 'Misteri', 'Horor', 'Sci-Fi', 'Fantasi', 'Sejarah', 'Komedi', 'Islami', 'Motivasi', 'Lainnya'];
                            foreach ($genres as $g):
                        ?>
                            <option value="<?= $g; ?>" <?= ($activeGenre == $g) ? 'selected' : ''; ?>><?= $g; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-search me-1"></i> Cari
                </button>
                <?php if (!empty($currentKeyword) || !empty($activeGenre)): ?>
                    <a href="<?= $baseUrl; ?>" class="btn btn-light border px-3 rounded-3 text-secondary d-flex align-items-center">
                        <i class="fas fa-rotate-left me-1"></i> Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>
</div>

<!-- ── TABLE BUKU ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-book-open text-primary"></i>
            <span>Daftar Buku di <?= esc($rak['nama_rak']); ?></span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($daftar_buku); ?> Judul Ditemukan
            </span>
        </div>
        <a href="<?= base_url('buku/tambah/' . $rak['id_rak']); ?>" class="btn btn-sm btn-primary px-3 rounded-pill shadow-xs" style="background:#4f46e5; border-color:#4f46e5; font-size:0.82rem;">
            <i class="fas fa-plus me-1"></i> Tambah Buku
        </a>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Kategori</th>
                    <th class="text-center">Stok</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_buku)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-book d-block"></i>
                                <h6>Belum Ada Buku di Rak Ini</h6>
                                <p>Silakan klik tombol Tambah Buku untuk memasukkan koleksi buku ke rak ini.</p>
                                <a href="<?= base_url('buku/tambah/' . $rak['id_rak']); ?>" class="btn btn-sm btn-outline-primary mt-3 px-3 py-1.5 rounded-pill">
                                    <i class="fas fa-plus me-1"></i> Tambah Buku Baru
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_buku as $index => $b): ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="book-cover-box">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; font-size:0.92rem; line-height:1.2;">
                                            <?= esc($b['judul_buku']); ?>
                                        </div>
                                        <div class="text-muted small" style="font-size:0.75rem;">
                                            ISBN: <?= esc($b['isbn'] ?: '-'); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium text-dark"><?= esc($b['penulis'] ?: '-'); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border px-2 py-1 fw-semibold" style="font-size:0.75rem;">
                                    <?= esc($b['genre'] ?: 'Umum'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold <?= $b['stok'] > 0 ? 'text-dark' : 'text-danger'; ?>">
                                    <?= (int)$b['stok']; ?>
                                </span>
                                <small class="text-muted">eks</small>
                            </td>
                            <td>
                                <?php if ($b['stok'] > 0): ?>
                                    <span class="badge-status badge-tersedia">
                                        <i class="fas fa-circle-check"></i> Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status badge-habis">
                                        <i class="fas fa-circle-xmark"></i> Habis
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1.5 justify-content-center flex-wrap">
                                    <?php if ($b['stok'] > 0): ?>
                                        <a href="<?= base_url('peminjaman/tambah/' . $b['id_buku']); ?>" class="btn btn-sm btn-primary px-2.5 py-1 rounded-pill" style="background:#4f46e5; border-color:#4f46e5; font-size:0.75rem;" title="Pinjamkan Buku">
                                            <i class="fas fa-hand-holding-heart me-1"></i> Pinjam
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('buku/edit/' . $b['id_buku']); ?>" class="btn btn-sm btn-light border px-2.5 py-1 rounded-pill text-warning" title="Edit Buku" style="font-size:0.75rem;">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="<?= base_url('buku/hapus/' . $b['id_buku']); ?>" class="btn btn-sm btn-light border px-2.5 py-1 rounded-pill text-danger" title="Hapus Buku" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')" style="font-size:0.75rem;">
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
<?= $this->endSection(); ?>
