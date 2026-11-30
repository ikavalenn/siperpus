<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<?php
    $aktif = array_filter($pinjaman, fn($p) => $p['status'] == 'Dipinjam');
    $pending = array_filter($pinjaman, fn($p) => $p['status'] == 'Pending');
    $total_denda = array_sum(array_column($pinjaman, 'denda'));
?>

<!-- ── HERO BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="hero-title">
                <i class="fas fa-hand-wave me-2 text-warning"></i>Hai, <?= esc($user['nama_lengkap'] ?? 'Siswa'); ?>!
            </h1>
            <p class="hero-subtitle">
                Selamat datang di portal perpustakaan digital MTs Islamiyah Ciputat. Kamu dapat mencari buku bacaan atau buku pelajaran, mengajukan peminjaman, dan memantau batas pengembalian dari sini.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('siswa/buku'); ?>" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-search me-1.5"></i> Cari & Pinjam Buku
                </a>
                <a href="<?= base_url('siswa/profil'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-user-circle me-1.5"></i> Profil Akun Saya
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block text-end pe-4">
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); border-radius: 16px; padding: 1.25rem 1.75rem; border: 1px solid rgba(255,255,255,0.12); text-align: left;">
                <div style="font-size: 0.76rem; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600;">Status Keanggotaan</div>
                <div style="font-size: 1.1rem; font-weight: 700; color: #ffffff; margin-top: 3px;">
                    <i class="fas fa-check-circle text-success me-1.5"></i>Siswa Aktif
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                    Kelas: <?= esc($user['kelas'] ?? '-'); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── 4 STATISTIC CARDS ── -->
<div class="row g-3 mb-4">
    <!-- Sedang Dipinjam -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Sedang Dipinjam</div>
                    <div class="stat-number"><?= count($aktif); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-info-circle text-primary"></i>
                <span>Buku fisik yang sedang kamu bawa</span>
            </div>
        </div>
    </div>

    <!-- Menunggu Persetujuan -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-amber">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Menunggu Verifikasi</div>
                    <div class="stat-number"><?= count($pending); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-clock text-warning"></i>
                <span>Pengajuan peminjaman baru</span>
            </div>
        </div>
    </div>

    <!-- Peminjaman Terlambat -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-rose">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Buku Terlambat</div>
                    <div class="stat-number"><?= (int)$jumlah_terlambat; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-triangle-exclamation"></i>
                </div>
            </div>
            <div class="stat-footer">
                <?php if ($jumlah_terlambat > 0): ?>
                    <span class="text-danger fw-bold"><i class="fas fa-exclamation-circle me-1"></i>Segera kembalikan ke perpustakaan!</span>
                <?php else: ?>
                    <span class="text-success"><i class="fas fa-circle-check me-1"></i>Tidak ada tanggungan terlambat</span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Total Denda -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-emerald">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Kewajiban Denda</div>
                    <div class="stat-number" style="font-size: 1.65rem;">Rp <?= number_format($total_denda, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-receipt text-success"></i>
                <span>Tarif: Rp1.000 / hari keterlambatan</span>
            </div>
        </div>
    </div>
</div>

<!-- ── DAFTAR PEMINJAMAN SAYA ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-clock-rotate-left text-primary"></i>
            <span>Data Peminjaman Buku Saya</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($pinjaman); ?> Transaksi
            </span>
        </div>
        <div>
            <a href="<?= base_url('siswa/buku'); ?>" class="btn btn-sm btn-primary px-3 rounded-pill" style="background:#4f46e5; border-color:#4f46e5; font-size:0.82rem;">
                <i class="fas fa-plus me-1"></i> Pinjam Buku Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Jatuh Tempo</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 120px;">Bukti / Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pinjaman)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-book-open d-block"></i>
                                <h6>Belum Ada Riwayat Peminjaman</h6>
                                <p>Kamu belum meminjam buku. Buka katalog untuk menemukan buku favoritmu!</p>
                                <a href="<?= base_url('siswa/buku'); ?>" class="btn btn-sm btn-outline-primary mt-3 px-3 py-1.5 rounded-pill">
                                    <i class="fas fa-search me-1"></i> Buka Katalog Buku
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pinjaman as $index => $p): 
                        $isTerlambat = (isset($p['tgl_kembali']) && $p['status'] == 'Dipinjam' && strtotime($p['tgl_kembali']) < time());
                    ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div style="width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg, #eff6ff, #dbeafe); color:#2563eb; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.9rem;">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:600; color:#0f172a; line-height:1.3;">
                                            <?= esc($p['judul'] ?? 'Buku Perpustakaan'); ?>
                                        </div>
                                        <div style="font-size:0.75rem; color:#94a3b8;">
                                            ID Pinjam: #<?= esc($p['id_pinjam']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <?= (!empty($p['tgl_pinjam'])) ? date('d M Y', strtotime($p['tgl_pinjam'])) : '<span class="text-muted small">Menunggu</span>'; ?>
                            </td>
                            <td>
                                <?php if (!empty($p['tgl_kembali'])): ?>
                                    <span class="<?= $isTerlambat ? 'text-danger fw-bold' : 'text-dark'; ?>">
                                        <?= date('d M Y', strtotime($p['tgl_kembali'])); ?>
                                        <?php if ($isTerlambat): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1" style="font-size:0.65rem;">Lewat</span>
                                        <?php endif; ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['denda'] > 0): ?>
                                    <span class="text-danger fw-bold">Rp <?= number_format($p['denda'], 0, ',', '.'); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($p['status'] == 'Pending'): ?>
                                    <span class="badge-status badge-pending">
                                        <i class="fas fa-hourglass-half"></i> Menunggu
                                    </span>
                                <?php elseif ($p['status'] == 'Dipinjam'): ?>
                                    <span class="badge-status badge-dipinjam">
                                        <i class="fas fa-book-reader"></i> Dipinjam
                                    </span>
                                <?php elseif ($p['status'] == 'Kembali'): ?>
                                    <span class="badge-status badge-selesai">
                                        <i class="fas fa-circle-check"></i> Selesai
                                    </span>
                                <?php elseif ($p['status'] == 'Ditolak'): ?>
                                    <span class="badge-status badge-ditolak">
                                        <i class="fas fa-circle-xmark"></i> Ditolak
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><?= esc($p['status']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <a href="<?= base_url('peminjaman/struk/' . $p['id_pinjam']); ?>" target="_blank" class="btn btn-sm btn-light border px-2.5 py-1 text-primary fw-medium rounded-pill shadow-xs" style="font-size:0.78rem;">
                                    <i class="fas fa-receipt me-1 text-primary"></i> Struk
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection(); ?>
