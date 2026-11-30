<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .rak-card-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, #eeebff 0%, #ddd6fe 100%);
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .rak-location-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        padding: 0.35rem 0.75rem;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<!-- ── HERO / HEADER BANNER ── -->
<div class="hero-banner">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h1 class="hero-title">
                <i class="fas fa-layer-group me-2 text-warning"></i>Manajemen Rak Perpustakaan
            </h1>
            <p class="hero-subtitle">
                Atur tata letak penyimpanan buku berdasarkan kategori dan lokasi fisik rak untuk memudahkan pencarian oleh siswa maupun staf.
            </p>
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= base_url('rak/tambah'); ?>" class="btn btn-primary px-3 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                    <i class="fas fa-plus me-1.5"></i> Tambah Rak Baru
                </a>
                <a href="<?= base_url('admin/katalog'); ?>" class="btn btn-outline-light px-3 py-2 rounded-3">
                    <i class="fas fa-book me-1.5"></i> Lihat Semua Buku
                </a>
            </div>
        </div>
        <div class="d-none d-lg-block text-end pe-4">
            <div style="background: rgba(255,255,255,0.08); backdrop-filter: blur(8px); border-radius: 16px; padding: 1.25rem 1.75rem; border: 1px solid rgba(255,255,255,0.12); text-align: left;">
                <div style="font-size: 0.76rem; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.8px; font-weight: 600;">Status Koleksi Rak</div>
                <div style="font-size: 1.15rem; font-weight: 700; color: #ffffff; margin-top: 3px;">
                    <i class="fas fa-check-circle text-success me-1.5"></i><?= count($daftar_rak ?? []); ?> Rak Aktif
                </div>
                <div style="font-size: 0.8rem; color: #94a3b8; margin-top: 2px;">
                    Total <?= number_format($total_buku ?? 0, 0, ',', '.'); ?> buku terdata
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ── 3 STAT CARDS ── -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card card-blue">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Rak Buku</div>
                    <div class="stat-number"><?= (int)($total_rak ?? 0); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-layer-group"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-check-circle text-primary"></i>
                <span>Rak aktif siap pakai</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card card-emerald">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Total Koleksi Buku</div>
                    <div class="stat-number"><?= (int)($total_buku ?? 0); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-book"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-database text-success"></i>
                <span>Tersimpan di seluruh rak</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card card-amber">
            <div class="stat-header">
                <div>
                    <div class="stat-label">Sedang Dipinjam</div>
                    <div class="stat-number"><?= (int)($total_pinjam ?? 0); ?></div>
                </div>
                <div class="stat-icon-wrapper">
                    <i class="fas fa-hand-holding-heart"></i>
                </div>
            </div>
            <div class="stat-footer">
                <i class="fas fa-clock text-warning"></i>
                <span>Buku belum dikembalikan ke rak</span>
            </div>
        </div>
    </div>
</div>

<!-- ── CHART SECTION ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-chart-line text-primary"></i>
            <span>Statistik Sirkulasi Peminjaman (7 Hari Terakhir)</span>
        </div>
        <span class="badge bg-light text-secondary border px-2 py-1" style="font-size:0.75rem;">
            Tren Harian
        </span>
    </div>
    <div class="p-4" style="height: 280px; position: relative;">
        <canvas id="borrowChart"></canvas>
    </div>
</div>

<!-- ── TABLE RAK ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-list text-primary"></i>
            <span>Daftar Rak Penyimpanan Buku</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($daftar_rak ?? []); ?> Rak
            </span>
        </div>
        <a href="<?= base_url('rak/tambah'); ?>" class="btn btn-sm btn-primary px-3 rounded-pill shadow-xs" style="background:#4f46e5; border-color:#4f46e5; font-size:0.82rem;">
            <i class="fas fa-plus me-1"></i> Tambah Rak
        </a>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 50px;" class="text-center">No</th>
                    <th>Nama Rak</th>
                    <th>Lokasi Fisik</th>
                    <th class="text-center" style="width: 220px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($daftar_rak)): ?>
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-box-open d-block"></i>
                                <h6>Belum Ada Rak</h6>
                                <p>Silakan tambahkan rak baru untuk memulai menata koleksi buku.</p>
                                <a href="<?= base_url('rak/tambah'); ?>" class="btn btn-sm btn-outline-primary mt-3 px-3 py-1.5 rounded-pill">
                                    <i class="fas fa-plus me-1"></i> Tambah Rak Sekarang
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($daftar_rak as $index => $r): ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-2.5">
                                    <div class="rak-card-icon">
                                        <i class="fas fa-layer-group"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; font-size:0.92rem;">
                                            <?= esc($r['nama_rak']); ?>
                                        </div>
                                        <div style="font-size:0.75rem; color:#94a3b8;">
                                            ID Rak: #<?= esc($r['id_rak']); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="rak-location-pill">
                                    <i class="fas fa-map-pin text-primary"></i>
                                    <?= esc($r['lokasi']); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex gap-1.5 justify-content-center flex-wrap">
                                    <a href="<?= base_url('buku/rak/' . $r['id_rak']); ?>" class="btn btn-sm btn-primary px-2.5 py-1 rounded-pill" style="background:#4f46e5; border-color:#4f46e5; font-size:0.78rem;" title="Lihat Koleksi Buku di Rak ini">
                                        <i class="fas fa-book-open me-1"></i> Isi Rak
                                    </a>
                                    <a href="<?= base_url('rak/edit/' . $r['id_rak']); ?>" class="btn btn-sm btn-light border px-2.5 py-1 rounded-pill text-warning" title="Edit Data Rak" style="font-size:0.78rem;">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="<?= base_url('rak/hapus/' . $r['id_rak']); ?>" class="btn btn-sm btn-light border px-2.5 py-1 rounded-pill text-danger" title="Hapus Rak" onclick="return confirm('Apakah Anda yakin ingin menghapus rak ini?')" style="font-size:0.78rem;">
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

<?= $this->section('scripts'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvas = document.getElementById('borrowChart');
        if (!canvas) return;
        const ctx = canvas.getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 260);
        gradient.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
        gradient.addColorStop(1, 'rgba(79, 70, 229, 0.01)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?= $chart_labels ?? '[]' ?>,
                datasets: [{
                    label: 'Jumlah Buku Dipinjam',
                    data: <?= $chart_data ?? '[]' ?>,
                    borderColor: '#4f46e5',
                    backgroundColor: gradient,
                    borderWidth: 3,
                    pointBackgroundColor: '#ffffff',
                    pointBorderColor: '#4f46e5',
                    pointBorderWidth: 3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    fill: true,
                    tension: 0.35
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleFont: { family: 'Outfit', weight: '700' },
                        bodyFont: { family: 'Outfit' },
                        padding: 12,
                        cornerRadius: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1, font: { family: 'Outfit' } },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: { font: { family: 'Outfit' } },
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
<?= $this->endSection(); ?>
