<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<?php
    $totalTransaksi = count($daftar_pinjam ?? []);
    $totalDipinjam  = count(array_filter($daftar_pinjam ?? [], fn($p) => $p['status'] === 'Dipinjam'));
    $totalPending   = count(array_filter($daftar_pinjam ?? [], fn($p) => $p['status'] === 'Pending'));
    $totalDenda     = array_sum(array_column($daftar_pinjam ?? [], 'denda'));
?>

<!-- ── HERO / HEADER BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="hero-title">
                <i class="fas fa-arrow-right-arrow-left me-2 text-warning"></i>Transaksi Sirkulasi Peminjaman
            </h1>
            <p class="hero-subtitle">
                Kelola pengajuan pinjam buku mandiri dari siswa, verifikasi persetujuan, proses pengembalian buku, dan hitung denda keterlambatan secara otomatis.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('admin/katalog'); ?>" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-book me-1.5"></i> Katalog & Pinjamkan Buku
                </a>
                <a href="<?= base_url('kepsek/laporan'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-file-invoice me-1.5"></i> Rekap Laporan Sirkulasi
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block text-end pe-4">
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); border-radius: 16px; padding: 1.25rem 1.75rem; border: 1px solid rgba(255,255,255,0.12); text-align: left;">
                <div style="font-size: 0.76rem; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600;">Status Sirkulasi</div>
                <div style="font-size: 1.15rem; font-weight: 700; color: #ffffff; margin-top: 3px;">
                    <i class="fas fa-book-reader text-warning me-1.5"></i><?= $totalDipinjam; ?> Sedang Dipinjam
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                    <?= $totalPending; ?> pengajuan menunggu approval
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── 4 STAT CARDS ── -->
<div class="row g-3 mb-4">
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-number"><?= $totalTransaksi; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-receipt"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-database text-primary"></i>
                <span>Semua riwayat peminjaman</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-amber">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Sedang Dipinjam</div>
                    <div class="stat-number"><?= $totalDipinjam; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-book-reader"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-clock text-warning"></i>
                <span>Buku fisik berada di siswa</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-rose">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Menunggu Approval</div>
                    <div class="stat-number"><?= $totalPending; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-hourglass-half"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-bell text-danger"></i>
                <span>Perlu tindakan dari admin</span>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-emerald">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Kas Denda</div>
                    <div class="stat-number" style="font-size: 1.6rem;">Rp <?= number_format($totalDenda, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-coins"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-check-circle text-success"></i>
                <span>Akumulasi denda terkumpul</span>
            </div>
        </div>
    </div>
</div>

<!-- ── TABLE PEMINJAMAN ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-list text-primary"></i>
            <span>Daftar Riwayat Sirkulasi Peminjaman</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= $totalTransaksi; ?> Data
            </span>
        </div>
        <a href="<?= base_url('admin/katalog'); ?>" class="btn btn-sm btn-primary px-3 rounded-pill shadow-xs" style="background:#4f46e5; border-color:#4f46e5; font-size:0.82rem;">
            <i class="fas fa-plus me-1"></i> Transaksi Pinjam Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No</th>
                    <th>Nama Siswa & Kelas</th>
                    <th>Judul Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Batas Jatuh Tempo</th>
                    <th>Denda</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_pinjam)): ?>
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <i class="fas fa-folder-open d-block"></i>
                                <h6>Belum Ada Data Sirkulasi</h6>
                                <p>Transaksi peminjaman dan pengembalian buku akan ditampilkan di sini.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_pinjam as $index => $p): 
                        $isTerlambat = (isset($p['tgl_kembali']) && $p['status'] == 'Dipinjam' && strtotime($p['tgl_kembali']) < time());
                    ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($p['nama_siswa'] ?? 'Siswa'); ?>&background=random&color=fff&bold=true" alt="Avatar" style="width:34px; height:34px; border-radius:50%; object-fit:cover;">
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; line-height:1.2;">
                                            <?= esc($p['nama_siswa']); ?>
                                        </div>
                                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 rounded-pill" style="font-size:0.68rem; font-weight:600;">
                                            Kelas: <?= esc($p['kelas'] ?? '-'); ?>
                                        </span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px; height:32px; border-radius:8px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.85rem;">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <span style="font-weight:600; color:#0f172a;"><?= esc($p['judul_buku']); ?></span>
                                </div>
                            </td>
                            <td>
                                <?= (!empty($p['tgl_pinjam']) && $p['tgl_pinjam'] != '0000-00-00') ? date('d M Y', strtotime($p['tgl_pinjam'])) : '<span class="text-muted small">-</span>'; ?>
                            </td>
                            <td>
                                <?php if (!empty($p['tgl_kembali']) && $p['tgl_kembali'] != '0000-00-00'): ?>
                                    <span class="<?= $isTerlambat ? 'text-danger fw-bold' : 'text-dark'; ?>">
                                        <?= date('d M Y', strtotime($p['tgl_kembali'])); ?>
                                        <?php if ($isTerlambat): ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle ms-1" style="font-size:0.65rem;">Terlambat</span>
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
                                        <i class="fas fa-hourglass-half"></i> Pending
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
                                <div class="d-flex gap-1.5 justify-content-center flex-wrap">
                                    <?php if ($p['status'] == 'Pending'): ?>
                                        <a href="<?= base_url('peminjaman/setujui/' . $p['id_pinjam']); ?>" class="btn btn-sm btn-success px-2 py-1 rounded-pill" title="Setujui Pengajuan" style="font-size:0.75rem;">
                                            <i class="fas fa-check me-1"></i> Setujui
                                        </a>
                                        <a href="<?= base_url('peminjaman/tolak/' . $p['id_pinjam']); ?>" class="btn btn-sm btn-light border text-danger px-2 py-1 rounded-pill" title="Tolak Pengajuan" onclick="return confirm('Apakah Anda yakin ingin menolak permohonan peminjaman ini?')" style="font-size:0.75rem;">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    <?php elseif ($p['status'] == 'Dipinjam'): ?>
                                        <a href="<?= base_url('peminjaman/kembalikan/' . $p['id_pinjam']); ?>" class="btn btn-sm btn-primary px-2.5 py-1 rounded-pill" style="background:#4f46e5; border-color:#4f46e5; font-size:0.75rem;" title="Terima Pengembalian Buku" onclick="return confirm('Konfirmasi terima pengembalian buku dan kalkulasi denda otomatis?')">
                                            <i class="fas fa-arrow-rotate-left me-1"></i> Kembalikan
                                        </a>
                                    <?php endif; ?>
                                    <a href="<?= base_url('peminjaman/struk/' . $p['id_pinjam']); ?>" target="_blank" class="btn btn-sm btn-light border px-2 py-1 rounded-pill text-dark" title="Cetak Struk" style="font-size:0.75rem;">
                                        <i class="fas fa-receipt text-primary"></i>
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
