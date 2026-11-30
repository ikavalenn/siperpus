<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<!-- ── HERO BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="hero-title">
                <i class="fas fa-crown me-2 text-warning"></i>Selamat Datang, <?= esc($user['nama_lengkap'] ?? 'Bapak/Ibu Kepala Sekolah'); ?>!
            </h1>
            <p class="hero-subtitle">
                Dashboard eksekutif perpustakaan MTs Islamiyah Ciputat. Pantau volume koleksi, intensitas peminjaman siswa, kepatuhan pengembalian, serta rekapitulasi denda secara real-time.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('kepsek/laporan'); ?>" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-file-invoice me-1.5"></i> Cetak Laporan Sirkulasi
                </a>
                <a href="<?= base_url('log_aktivitas'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-clipboard-check me-1.5"></i> Audit Trail & Log
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block text-end pe-4">
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); border-radius: 16px; padding: 1.25rem 1.75rem; border: 1px solid rgba(255,255,255,0.12); text-align: left;">
                <div style="font-size: 0.76rem; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600;">Hak Akses</div>
                <div style="font-size: 1.1rem; font-weight: 700; color: #ffffff; margin-top: 3px;">
                    <i class="fas fa-shield-halved text-warning me-1.5"></i>Kepala Sekolah
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                    Hak Akses: Pengawasan Eksekutif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── 4 STATISTIC CARDS ── -->
<div class="row g-3 mb-4">
    <!-- Total Buku -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Koleksi Buku</div>
                    <div class="stat-number"><?= number_format($total_buku, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-book"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-database text-primary"></i>
                <span>Judul buku terdata di sistem</span>
            </div>
        </div>
    </div>

    <!-- Total Siswa -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-purple">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Anggota Siswa</div>
                    <div class="stat-number"><?= number_format($total_siswa, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-users"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-user-check text-purple"></i>
                <span>Siswa MTs Islamiyah terdaftar</span>
            </div>
        </div>
    </div>

    <!-- Sirkulasi Aktif -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-amber">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Sirkulasi Aktif</div>
                    <div class="stat-number"><?= number_format($sirkulasi_aktif, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-arrow-right-arrow-left"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-clock text-warning"></i>
                <span>Buku sedang dipinjam siswa</span>
            </div>
        </div>
    </div>

    <!-- Total Denda -->
    <div class="col-xl-3 col-sm-6">
        <div class="stat-card card-emerald">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Pendapatan Denda</div>
                    <div class="stat-number" style="font-size: 1.65rem;">Rp <?= number_format($total_denda, 0, ',', '.'); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-wallet"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-coins text-success"></i>
                <span>Akumulasi denda keterlambatan</span>
            </div>
        </div>
    </div>
</div>

<!-- ── ANALYTICS ROW ── -->
<div class="row g-3 mb-4">
    <!-- Chart Donut -->
    <div class="col-lg-7">
        <div class="custom-card h-100">
            <div class="custom-card-header">
                <div class="card-title-main">
                    <i class="fas fa-chart-pie text-primary"></i>
                    <span>Distribusi Status Transaksi Peminjaman</span>
                </div>
                <span class="badge bg-light text-secondary border px-2 py-1" style="font-size:0.75rem;">
                    Proporsi Sirkulasi
                </span>
            </div>
            <div class="p-4" style="position: relative; height: 320px;">
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Quick Overview Panel -->
    <div class="col-lg-5">
        <div class="custom-card h-100">
            <div class="custom-card-header">
                <div class="card-title-main">
                    <i class="fas fa-chart-line text-primary"></i>
                    <span>Indikator Layanan Perpustakaan</span>
                </div>
            </div>
            <div class="p-4 d-flex flex-column gap-3">
                <div class="p-3 rounded-3 border" style="background:#f8fafc;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-semibold text-dark" style="font-size:0.88rem;">Rasio Koleksi per Siswa</span>
                        <span class="badge bg-primary px-2.5 py-1 rounded-pill">
                            <?= ($total_siswa > 0) ? round($total_buku / $total_siswa, 1) : 0; ?> buku/siswa
                        </span>
                    </div>
                    <small class="text-muted" style="font-size:0.78rem;">Rata-rata ketersediaan buku per peserta didik terdaftar.</small>
                </div>

                <div class="p-3 rounded-3 border" style="background:#f8fafc;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-semibold text-dark" style="font-size:0.88rem;">Status Audit Sistem</span>
                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1 rounded-pill">
                            <i class="fas fa-circle-check me-1"></i>Tercatat di Log
                        </span>
                    </div>
                    <small class="text-muted" style="font-size:0.78rem;">Setiap peminjaman, perpanjangan, dan pengembalian diawasi.</small>
                </div>

                <div class="p-3 rounded-3 border" style="background:#f8fafc;">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="fw-semibold text-dark" style="font-size:0.88rem;">Laporan Resmi Sirkulasi</span>
                        <a href="<?= base_url('kepsek/laporan'); ?>" class="btn btn-sm btn-outline-primary px-2.5 py-1 rounded-pill" style="font-size:0.78rem;">
                            Buka Rekap <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    <small class="text-muted" style="font-size:0.78rem;">Cetak laporan berkala untuk arsip dan akreditasi sekolah.</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── 10 AKTIVITAS TERKINI ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-clock-rotate-left text-primary"></i>
            <span>10 Aktivitas Transaksi Terkini</span>
        </div>
        <a href="<?= base_url('kepsek/laporan'); ?>" class="btn btn-sm btn-light border px-3 rounded-pill text-primary fw-medium" style="font-size:0.82rem;">
            Lihat Semua Laporan <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No</th>
                    <th>Waktu Pinjam</th>
                    <th>Nama Siswa</th>
                    <th>Buku yang Dipinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($riwayat_terkini)): ?>
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-clock-rotate-left d-block"></i>
                                <h6>Belum Ada Aktivitas Peminjaman</h6>
                                <p>Transaksi sirkulasi peminjaman siswa akan ditampilkan di sini.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($riwayat_terkini as $index => $p): ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="text-dark fw-medium">
                                    <?= (!empty($p['tgl_pinjam'])) ? date('d M Y', strtotime($p['tgl_pinjam'])) : '<span class="text-muted small">Menunggu Persetujuan</span>'; ?>
                                </div>
                                <div style="font-size:0.75rem; color:#94a3b8;">
                                    ID Pinjam: #<?= esc($p['id_pinjam']); ?>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($p['nama_siswa'] ?? 'Siswa'); ?>&background=random&color=fff&bold=true" alt="Avatar" style="width:34px; height:34px; border-radius:50%; object-fit:cover;">
                                    <div>
                                        <div style="font-weight:600; color:#0f172a; line-height:1.2;">
                                            <?= esc($p['nama_siswa']); ?>
                                        </div>
                                        <div style="font-size:0.75rem; color:#64748b;">
                                            Kelas: <?= esc($p['kelas'] ?? '-'); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:32px; height:32px; border-radius:8px; background:linear-gradient(135deg, #eff6ff, #dbeafe); color:#2563eb; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.85rem;">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <span style="font-weight:600; color:#0f172a;">
                                        <?= esc($p['judul_buku']); ?>
                                    </span>
                                </div>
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
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('statusChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: <?= $chart_labels ?? '[]' ?>,
                datasets: [{
                    data: <?= $chart_data ?? '[]' ?>,
                    backgroundColor: ['#f59e0b', '#3b82f6', '#10b981', '#ef4444'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                    hoverOffset: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            font: { family: "'Outfit', sans-serif", size: 13, weight: '500' },
                            padding: 18,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Outfit', weight: '700' },
                        bodyFont: { family: 'Outfit' },
                        padding: 12,
                        cornerRadius: 10
                    }
                },
                cutout: '72%'
            }
        });
    });
</script>
<?= $this->endSection(); ?>
