<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<?php
    $totalAdmin = count(array_filter($pengguna, fn($u) => $u['role'] === 'admin'));
    $totalSiswa = count(array_filter($pengguna, fn($u) => $u['role'] === 'siswa'));
?>

<!-- ── SUMMARY STATS ── -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card card-blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Akun Terdaftar</div>
                    <div class="stat-number"><?= count($pengguna); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-check-circle text-primary"></i>
                <span>Semua pengguna terdata di SIPERPUS</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card card-purple">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Pengelola (Admin)</div>
                    <div class="stat-number"><?= $totalAdmin; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-user-shield"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-shield text-purple"></i>
                <span>Petugas & administrator perpustakaan</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card card-emerald">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Anggota Siswa</div>
                    <div class="stat-number"><?= $totalSiswa; ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-graduation-cap"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-user-graduate text-success"></i>
                <span>Siswa aktif MTs Islamiyah</span>
            </div>
        </div>
    </div>
</div>

<!-- ── TABLE DATA PENGGUNA ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-address-book text-primary"></i>
            <span>Daftar Pengguna Sistem Perpustakaan</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($pengguna); ?> Pengguna
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No</th>
                    <th>Informasi Pengguna</th>
                    <th>Username</th>
                    <th>Kelas</th>
                    <th>Peran (Role)</th>
                    <th>Status Akun</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($pengguna)): ?>
                    <tr>
                        <td colspan="6">
                            <div class="empty-state">
                                <i class="fas fa-users-slash d-block"></i>
                                <h6>Tidak Ada Data Pengguna</h6>
                                <p>Belum ada data anggota atau pengguna yang terdaftar di sistem.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($pengguna as $index => $u): ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($u['nama_lengkap'] ?? 'User'); ?>&background=random&color=fff&bold=true" alt="Avatar" style="width:36px; height:36px; border-radius:50%; object-fit:cover;">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size:0.9rem; line-height:1.2;">
                                            <?= esc($u['nama_lengkap']); ?>
                                        </div>
                                        <div class="text-muted small" style="font-size:0.75rem;">
                                            ID Pengguna: #<?= esc($u['id_user']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border font-monospace px-2 py-1">
                                    @<?= esc($u['username']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($u['kelas'])): ?>
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1 rounded-pill fw-semibold">
                                        <?= esc($u['kelas']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($u['role'] === 'admin'): ?>
                                    <span class="badge-role badge-role-admin">
                                        <i class="fas fa-shield-halved"></i> Administrator
                                    </span>
                                <?php elseif ($u['role'] === 'siswa'): ?>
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
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill fw-medium" style="font-size:0.74rem;">
                                    <i class="fas fa-circle-check me-1"></i>Aktif
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection(); ?>
