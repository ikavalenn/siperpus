<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .filter-panel {
        background: #ffffff;
        border-radius: 18px;
        padding: 1.5rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.75rem;
    }

    .filter-panel-title {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 1.25rem;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<!-- ── FILTER CARD ── -->
<div class="filter-panel">
    <div class="filter-panel-title">
        <i class="fas fa-filter text-primary"></i>
        <span>Filter Periode Sirkulasi Buku</span>
    </div>
    <form method="GET" action="<?= base_url('kepsek/laporan'); ?>" class="row g-3 align-items-end">
        <div class="col-md-4 col-sm-6">
            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Tanggal Mulai</label>
            <input type="date" class="form-control" name="tgl_mulai" value="<?= esc($tgl_mulai ?? ''); ?>" style="border-radius:10px; height:44px;">
        </div>
        <div class="col-md-4 col-sm-6">
            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Tanggal Selesai</label>
            <input type="date" class="form-control" name="tgl_selesai" value="<?= esc($tgl_selesai ?? ''); ?>" style="border-radius:10px; height:44px;">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-3 fw-medium rounded-3 shadow-sm w-100" style="background:#4f46e5; border-color:#4f46e5; height:44px;">
                <i class="fas fa-search me-1.5"></i> Tampilkan
            </button>
            <a href="<?= base_url('kepsek/laporan'); ?>" class="btn btn-light border px-3 rounded-3 text-secondary d-flex align-items-center justify-content-center" style="height:44px;" title="Reset Filter">
                <i class="fas fa-rotate-left me-1"></i> Reset
            </a>
        </div>
    </form>
</div>

<!-- ── TABLE REKAPITULASI ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-file-lines text-primary"></i>
            <span>Data Rekapitulasi Sirkulasi Perpustakaan</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($laporan); ?> Transaksi
            </span>
        </div>
        <div>
            <?php if (!empty($laporan) && !empty($tgl_mulai) && !empty($tgl_selesai)): ?>
                <a href="<?= base_url('kepsek/cetak_laporan?tgl_mulai=' . urlencode($tgl_mulai) . '&tgl_selesai=' . urlencode($tgl_selesai)); ?>" target="_blank" class="btn btn-sm btn-success px-3 rounded-pill shadow-xs">
                    <i class="fas fa-print me-1.5"></i> Cetak Laporan Resmi (PDF)
                </a>
            <?php elseif (!empty($laporan)): ?>
                <a href="<?= base_url('kepsek/cetak_laporan'); ?>" target="_blank" class="btn btn-sm btn-light border px-3 rounded-pill text-dark">
                    <i class="fas fa-print me-1.5 text-primary"></i> Cetak Semua Data
                </a>
            <?php endif; ?>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali (Aktual)</th>
                    <th>Nama Siswa & Kelas</th>
                    <th>Judul Buku</th>
                    <th>Denda</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($laporan)): ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-folder-open d-block"></i>
                                <h6>Tidak Ada Data Sirkulasi</h6>
                                <p>Tidak ditemukan data transaksi sirkulasi untuk kriteria pencarian ini.</p>
                            </div>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php 
                        $totalDendaPeriode = 0;
                        foreach ($laporan as $index => $p): 
                            $totalDendaPeriode += (int)$p['denda'];
                    ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <span class="fw-medium text-dark">
                                    <?= (!empty($p['tgl_pinjam'])) ? date('d M Y', strtotime($p['tgl_pinjam'])) : '<span class="text-muted small">-</span>'; ?>
                                </span>
                            </td>
                            <td>
                                <?php if (!empty($p['tgl_realisasi']) && $p['tgl_realisasi'] != '0000-00-00'): ?>
                                    <span class="text-success fw-medium">
                                        <?= date('d M Y', strtotime($p['tgl_realisasi'])); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($p['nama_siswa'] ?? 'Siswa'); ?>&background=random&color=fff&bold=true" alt="Avatar" style="width:32px; height:32px; border-radius:50%; object-fit:cover;">
                                    <div>
                                        <div class="fw-semibold text-dark" style="font-size:0.88rem; line-height:1.2;">
                                            <?= esc($p['nama_siswa']); ?>
                                        </div>
                                        <div class="text-muted small" style="font-size:0.75rem;">
                                            Kelas: <?= esc($p['kelas'] ?? '-'); ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:30px; height:30px; border-radius:6px; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:0.8rem;">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <span class="fw-medium text-dark"><?= esc($p['judul_buku']); ?></span>
                                </div>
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
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection(); ?>
