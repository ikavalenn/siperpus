<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    /* ── DASHBOARD CARD STYLES ── */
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
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .card-blue .stat-icon-wrapper { background: #eff6ff; color: #2563eb; }
    .card-amber .stat-icon-wrapper { background: #fffbeb; color: #d97706; }
    .card-emerald .stat-icon-wrapper { background: #ecfdf5; color: #059669; }
    .card-rose .stat-icon-wrapper { background: #fef2f2; color: #dc2626; }

    .stat-number {
        font-size: 2.15rem;
        font-weight: 800;
        letter-spacing: -0.5px;
        line-height: 1.1;
        margin-bottom: 0.25rem;
        color: #0f172a;
    }

    .stat-label {
        font-size: 0.86rem;
        font-weight: 600;
        color: #64748b;
        margin-bottom: 0.2rem;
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

    /* ── MODERN TABLE STYLING ── */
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
    .badge-tersedia {
        background-color: #ecfdf5 !important;
        color: #059669 !important;
        border: 1px solid #a7f3d0;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .badge-dipinjam {
        background-color: #fef2f2 !important;
        color: #dc2626 !important;
        border: 1px solid #fecaca;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        border-radius: 50px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    .genre-badge {
        font-size: 0.74rem;
        font-weight: 600;
        border-radius: 6px;
        padding: 0.25rem 0.6rem;
        background: #f1f5f9;
        color: #475569;
    }

    .book-cover-placeholder {
        width: 42px;
        height: 56px;
        border-radius: 8px;
        background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<!-- ── HERO BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="hero-title">
                <i class="fas fa-hand-wave me-2 text-warning"></i>Halo, <?= esc($user['nama_lengkap'] ?? 'Admin SIPERPUS'); ?>!
            </h1>
            <p class="hero-subtitle">
                Selamat datang kembali di panel administrasi perpustakaan MTs Islamiyah Ciputat. Anda dapat memantau stok buku, sirkulasi peminjaman, serta aktivitas anggota secara langsung.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('admin/katalog'); ?>" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-book-medical me-1.5"></i> Tambah / Kelola Buku
                </a>
                <a href="<?= base_url('peminjaman'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-arrow-right-arrow-left me-1.5"></i> Catat Transaksi Pinjam
                </a>
                <a href="<?= base_url('rak'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-layer-group me-1.5"></i> Kelola Rak Buku
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block text-center pe-md-4">
            <div style="font-size: 4rem; color: rgba(255, 255, 255, 0.2);">
                <i class="fas fa-school"></i>
            </div>
        </div>
    </div>
</div>

<!-- ── 4 KARTU STATISTIK RINGKAS ── -->
<div class="row g-3 mb-4">
    <!-- Card 1: Total Buku -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card card-blue">
            <div>
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Total Koleksi Buku</div>
                        <div class="stat-number"><?= number_format($total_buku ?? 0); ?></div>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-book-bookmark"></i>
                    </div>
                </div>
                <div class="text-muted small">Judul buku terdaftar di sistem</div>
            </div>
            <div class="stat-footer text-primary fw-medium">
                <i class="fas fa-arrow-trend-up"></i>
                <span>Database Perpustakaan</span>
            </div>
        </div>
    </div>

    <!-- Card 2: Buku Dipinjam -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card card-amber">
            <div>
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Buku Sedang Dipinjam</div>
                        <div class="stat-number"><?= number_format($buku_dipinjam ?? 0); ?></div>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-hand-holding-hand"></i>
                    </div>
                </div>
                <div class="text-muted small">Buku fisik berada di siswa</div>
            </div>
            <div class="stat-footer text-warning fw-medium">
                <i class="fas fa-clock"></i>
                <span>Sirkulasi Aktif</span>
            </div>
        </div>
    </div>

    <!-- Card 3: Anggota Aktif -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card card-emerald">
            <div>
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Anggota Siswa Aktif</div>
                        <div class="stat-number"><?= number_format($anggota_aktif ?? 0); ?></div>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-users-gear"></i>
                    </div>
                </div>
                <div class="text-muted small">Siswa MTs Islamiyah terverifikasi</div>
            </div>
            <div class="stat-footer text-success fw-medium">
                <i class="fas fa-id-card"></i>
                <span>Akun Terdaftar</span>
            </div>
        </div>
    </div>

    <!-- Card 4: Peminjaman Terlambat -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card card-rose">
            <div>
                <div class="stat-header">
                    <div>
                        <div class="stat-label">Peminjaman Terlambat</div>
                        <div class="stat-number"><?= number_format($peminjaman_terlambat ?? 0); ?></div>
                    </div>
                    <div class="stat-icon-wrapper">
                        <i class="fas fa-clock-rotate-left"></i>
                    </div>
                </div>
                <div class="text-muted small">Melewati batas waktu kembali</div>
            </div>
            <div class="stat-footer text-danger fw-medium">
                <i class="fas fa-triangle-exclamation"></i>
                <span>Perlu Tindak Lanjut</span>
            </div>
        </div>
    </div>
</div>

<!-- ── TABEL DAFTAR BUKU TERBARU & QUICK ACTIONS ── -->
<div class="row g-4">
    <!-- Kolom Tabel Buku Terbaru (Lebar 8 col di desktop) -->
    <div class="col-12 col-xl-8">
        <div class="custom-card">
            <div class="custom-card-header">
                <div class="card-title-main">
                    <i class="fas fa-sparkles text-primary"></i>
                    <span>Daftar Buku Terbaru</span>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2.5 py-1">Terbaru</span>
                </div>
                <div>
                    <a href="<?= base_url('admin/katalog'); ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3 fw-semibold">
                        Lihat Semua Katalog <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table mb-0 align-middle">
                    <thead>
                        <tr>
                            <th style="width: 50px;" class="text-center">#</th>
                            <th>Informasi Buku</th>
                            <th>Genre</th>
                            <th>Lokasi Rak</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($buku_terbaru) && is_array($buku_terbaru)): ?>
                            <?php $no = 1; foreach ($buku_terbaru as $buku): ?>
                                <?php 
                                    $is_tersedia = ($buku['status_buku'] === 'Tersedia' && (int)$buku['stok'] > 0);
                                ?>
                                <tr>
                                    <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="book-cover-placeholder">
                                                <i class="fas fa-book"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark text-truncate" style="max-width: 250px;">
                                                    <?= esc($buku['judul_buku']); ?>
                                                </div>
                                                <div class="text-muted small">
                                                    <i class="fas fa-user-pen me-1" style="font-size: 0.75rem;"></i><?= esc($buku['penulis'] ?? 'Tanpa Penulis'); ?>
                                                    <?php if(!empty($buku['tahun_terbit'])): ?>
                                                        &bull; <?= esc($buku['tahun_terbit']); ?>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="genre-badge"><?= esc($buku['genre'] ?? 'Umum'); ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-medium text-dark small">
                                            <i class="fas fa-folder-open text-primary me-1"></i><?= esc($buku['nama_rak'] ?? 'Tanpa Rak'); ?>
                                        </div>
                                        <div class="text-muted small"><?= esc($buku['lokasi'] ?? '-'); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge rounded-pill <?= (int)$buku['stok'] > 0 ? 'bg-dark' : 'bg-secondary'; ?>">
                                            <?= esc($buku['stok']); ?> Eks
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($is_tersedia): ?>
                                            <span class="badge-tersedia">
                                                <i class="fas fa-circle-check"></i> Tersedia
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-dipinjam">
                                                <i class="fas fa-circle-xmark"></i> Dipinjam
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end">
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('buku/edit/' . $buku['id_buku']); ?>" class="btn btn-outline-secondary" title="Edit Data">
                                                <i class="fas fa-pen-to-square"></i>
                                            </a>
                                            <a href="<?= base_url('buku/cetak_barcode/' . $buku['id_buku']); ?>" target="_blank" class="btn btn-outline-primary" title="Cetak Barcode">
                                                <i class="fas fa-barcode"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    <i class="fas fa-box-open fs-2 d-block mb-2 text-secondary"></i>
                                    Belum ada data buku terbaru yang dapat ditampilkan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Kolom Sidebar Kanan: Quick Info & Status Layanan (Lebar 4 col) -->
    <div class="col-12 col-xl-4">
        <!-- Card Panduan & Shortcut -->
        <div class="custom-card mb-4">
            <div class="custom-card-header">
                <div class="card-title-main">
                    <i class="fas fa-bolt text-warning"></i>
                    <span>Aksi Cepat</span>
                </div>
            </div>
            <div class="p-3">
                <div class="list-group list-group-flush gap-2">
                    <a href="<?= base_url('rak/tambah'); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3 rounded-3 border">
                        <div class="p-2.5 rounded-3 bg-primary-subtle text-primary">
                            <i class="fas fa-folder-plus fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Tambah Rak Baru</div>
                            <div class="text-muted small">Buat kategori rak penyimpanan buku</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto"></i>
                    </a>

                    <a href="<?= base_url('peminjaman'); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3 rounded-3 border">
                        <div class="p-2.5 rounded-3 bg-success-subtle text-success">
                            <i class="fas fa-handshake-angle fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Persetujuan Pinjam</div>
                            <div class="text-muted small">Verifikasi peminjaman dari siswa</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto"></i>
                    </a>

                    <a href="<?= base_url('kepsek/laporan'); ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 p-3 rounded-3 border">
                        <div class="p-2.5 rounded-3 bg-info-subtle text-info">
                            <i class="fas fa-print fs-5"></i>
                        </div>
                        <div>
                            <div class="fw-bold text-dark">Cetak Laporan</div>
                            <div class="text-muted small">Download rekapan data sirkulasi</div>
                        </div>
                        <i class="fas fa-chevron-right text-muted ms-auto"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Info Card Jam Layanan -->
        <div class="custom-card p-4 text-center">
            <div class="mb-3 text-primary">
                <i class="fas fa-clock fs-1"></i>
            </div>
            <h5 class="fw-bold text-dark mb-1">Jam Operasional Perpustakaan</h5>
            <p class="text-muted small mb-3">Senin &ndash; Jumat: 07.30 - 15.30 WIB<br>Sabtu &ndash; Minggu: Libur</p>
            <div class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill fw-semibold">
                <i class="fas fa-circle me-1" style="font-size: 0.6rem;"></i> Layanan Sedang Dibuka
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

