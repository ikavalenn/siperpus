<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .filter-panel {
        background: #ffffff;
        border-radius: 18px;
        padding: 1.25rem 1.5rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.75rem;
    }

    .timeline-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background: #4f46e5;
        margin: 0 auto;
        box-shadow: 0 0 0 4px #ffffff, 0 0 0 6px rgba(79, 70, 229, 0.2);
    }

    .timeline-dot.login { background: #10b981; box-shadow: 0 0 0 4px #fff, 0 0 0 6px rgba(16, 185, 129, 0.2); }
    .timeline-dot.logout { background: #ef4444; box-shadow: 0 0 0 4px #fff, 0 0 0 6px rgba(239, 68, 68, 0.2); }
    .timeline-dot.approve { background: #3b82f6; box-shadow: 0 0 0 4px #fff, 0 0 0 6px rgba(59, 130, 246, 0.2); }
    .timeline-dot.reject { background: #f59e0b; box-shadow: 0 0 0 4px #fff, 0 0 0 6px rgba(245, 158, 11, 0.2); }
    .timeline-dot.return { background: #8b5cf6; box-shadow: 0 0 0 4px #fff, 0 0 0 6px rgba(139, 92, 246, 0.2); }
    .timeline-dot.crud { background: #06b6d4; box-shadow: 0 0 0 4px #fff, 0 0 0 6px rgba(6, 182, 212, 0.2); }

    .aksi-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .aksi-icon.login { background: #ecfdf5; color: #059669; }
    .aksi-icon.logout { background: #fef2f2; color: #dc2626; }
    .aksi-icon.approve { background: #eff6ff; color: #2563eb; }
    .aksi-icon.reject { background: #fffbeb; color: #d97706; }
    .aksi-icon.return { background: #f5f3ff; color: #7c3aed; }
    .aksi-icon.crud { background: #ecfeff; color: #0891b2; }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<?php 
    $count_login = 0; 
    $count_action = 0;
    foreach ($logs as $l) {
        if (stripos($l['aksi'], 'Login') !== false || stripos($l['aksi'], 'Logout') !== false) {
            $count_login++;
        } else {
            $count_action++;
        }
    }
?>

<!-- ── HERO / HEADER BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="hero-title">
                <i class="fas fa-clipboard-check me-2 text-warning"></i>Audit Trail & Log Aktivitas
            </h1>
            <p class="hero-subtitle">
                Pantau seluruh rekam jejak sistem perpustakaan secara transparan mulai dari aktivitas autentikasi, persetujuan sirkulasi, pengembalian, hingga manipulasi data koleksi buku.
            </p>
        </div>
        <div class="d-none d-lg-block text-end pe-4">
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); border-radius: 16px; padding: 1.25rem 1.75rem; border: 1px solid rgba(255,255,255,0.12); text-align: left;">
                <div style="font-size: 0.76rem; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600;">Integritas Sistem</div>
                <div style="font-size: 1.15rem; font-weight: 700; color: #ffffff; margin-top: 3px;">
                    <i class="fas fa-shield-halved text-success me-1.5"></i>Audit Aktif
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                    <?= count($logs); ?> rekaman log termonitor
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── 3 STAT CARDS ── -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card card-purple">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Aktivitas Terdata</div>
                    <div class="stat-number"><?= count($logs); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-history text-purple"></i>
                <span>Riwayat aksi sistem tersimpan</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card card-emerald">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Akses & Keamanan</div>
                    <div class="stat-number"><?= $count_login; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-fingerprint"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-check-circle text-success"></i>
                <span>Log login dan logout pengguna</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card card-blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Operasional Data</div>
                    <div class="stat-number"><?= $count_action; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-database"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-arrow-right-arrow-left text-primary"></i>
                <span>Sirkulasi & transaksi perpustakaan</span>
            </div>
        </div>
    </div>
</div>

<!-- ── FILTER CARD ── -->
<div class="filter-panel">
    <form method="get" action="<?= base_url('log_aktivitas'); ?>" class="row g-3 align-items-end">
        <div class="col-md-4 col-sm-6">
            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Tanggal Mulai</label>
            <input type="date" name="tgl_mulai" class="form-control" value="<?= esc($tgl_mulai ?? ''); ?>" style="border-radius:10px; height:44px;">
        </div>
        <div class="col-md-4 col-sm-6">
            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Tanggal Selesai</label>
            <input type="date" name="tgl_selesai" class="form-control" value="<?= esc($tgl_selesai ?? ''); ?>" style="border-radius:10px; height:44px;">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-3 fw-medium rounded-3 shadow-sm w-100" style="background:#4f46e5; border-color:#4f46e5; height:44px;">
                <i class="fas fa-filter me-1.5"></i> Filter Log
            </button>
            <a href="<?= base_url('log_aktivitas'); ?>" class="btn btn-light border px-3 rounded-3 text-secondary d-flex align-items-center justify-content-center" style="height:44px;" title="Reset Filter">
                <i class="fas fa-rotate-left me-1"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- ── TABLE LOG AKTIVITAS ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-clock-rotate-left text-primary"></i>
            <span>Rekaman Audit Trail Sistem</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($logs); ?> Log
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">#</th>
                    <th style="width: 170px;">Waktu & Tanggal</th>
                    <th>Nama Pengguna</th>
                    <th>Hak Akses</th>
                    <th>Uraian Aktivitas</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($logs)): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-clipboard-check d-block"></i>
                                <h6>Tidak Ada Catatan Log</h6>
                                <p>Tidak ada aktivitas yang tercatat untuk rentang waktu ini.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($logs as $log): ?>
                        <?php 
                            $aksi = $log['aksi'];
                            $icon_class = 'crud';
                            $icon = 'fa-pen';
                            if (stripos($aksi, 'Login') !== false) { $icon_class = 'login'; $icon = 'fa-right-to-bracket'; }
                            elseif (stripos($aksi, 'Logout') !== false) { $icon_class = 'logout'; $icon = 'fa-right-from-bracket'; }
                            elseif (stripos($aksi, 'Menyetujui') !== false) { $icon_class = 'approve'; $icon = 'fa-check'; }
                            elseif (stripos($aksi, 'Menolak') !== false) { $icon_class = 'reject'; $icon = 'fa-times'; }
                            elseif (stripos($aksi, 'pengembalian') !== false || stripos($aksi, 'kembalikan') !== false) { $icon_class = 'return'; $icon = 'fa-undo'; }
                            elseif (stripos($aksi, 'Menambahkan') !== false) { $icon_class = 'crud'; $icon = 'fa-plus'; }
                            elseif (stripos($aksi, 'Menghapus') !== false) { $icon_class = 'crud'; $icon = 'fa-trash'; }
                            elseif (stripos($aksi, 'Mengupdate') !== false) { $icon_class = 'crud'; $icon = 'fa-edit'; }
                        ?>
                        <tr>
                            <td class="text-center">
                                <div class="timeline-dot <?= $icon_class ?>"></div>
                            </td>
                            <td>
                                <div style="font-weight:700; color:#0f172a; font-size:0.86rem;">
                                    <?= date('d M Y', strtotime($log['created_at'])); ?>
                                </div>
                                <div style="font-size:0.75rem; color:#64748b;">
                                    <i class="far fa-clock me-1"></i><?= date('H:i:s', strtotime($log['created_at'])); ?> WIB
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark" style="font-size:0.9rem;">
                                    <?= esc($log['nama_lengkap'] ?? 'User #' . $log['id_user']); ?>
                                </div>
                                <div class="text-muted small" style="font-size:0.75rem;">
                                    @<?= esc($log['username'] ?? '-'); ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($log['role'] === 'admin'): ?>
                                    <span class="badge-role badge-role-admin">
                                        <i class="fas fa-shield-halved"></i> Admin
                                    </span>
                                <?php elseif ($log['role'] === 'siswa'): ?>
                                    <span class="badge-role badge-role-siswa">
                                        <i class="fas fa-graduation-cap"></i> Siswa
                                    </span>
                                <?php else: ?>
                                    <span class="badge-role badge-role-kepsek">
                                        <i class="fas fa-crown"></i> Kepala Sekolah
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="aksi-icon <?= $icon_class ?>">
                                        <i class="fas <?= $icon ?>"></i>
                                    </div>
                                    <span style="font-size:0.86rem; color:#334155; font-weight:500;">
                                        <?= esc($log['aksi']); ?>
                                    </span>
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
