<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .katalog-header {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.5rem 1.75rem;
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .filter-card {
        background: #ffffff;
        border-radius: 18px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    /* Badges */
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

    .genre-pill {
        font-size: 0.74rem;
        font-weight: 600;
        padding: 0.3rem 0.7rem;
        border-radius: 6px;
        background: #f1f5f9;
        color: #475569;
    }

    .book-avatar {
        width: 44px;
        height: 60px;
        border-radius: 8px;
        background: linear-gradient(135deg, #1e1b4b 0%, #4338ca 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    }

    .search-input-group {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #cbd5e1;
        transition: all 0.2s;
    }
    .search-input-group:focus-within {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>

<!-- Notifikasi Error Validasi Form -->
<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-4 mb-4" role="alert">
        <h6 class="fw-bold mb-2"><i class="fas fa-triangle-exclamation me-1"></i> Terjadi Kesalahan Validasi:</h6>
        <ul class="mb-0 ps-3 small">
            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                <li><?= esc($error); ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- ── HEADER & ACTION BUTTON ── -->
<div class="katalog-header">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
        <div>
            <h3 class="fw-bold text-dark mb-1">
                <i class="fas fa-book-bookmark text-primary me-2"></i>Katalog & Pencarian Buku
            </h3>
            <p class="text-muted small mb-0">
                Pencarian instan, filter multi-kriteria rak & tahun, serta pagination koleksi pustaka.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBuku" style="background:#4f46e5; border-color:#4f46e5;">
                <i class="fas fa-plus-circle me-1.5"></i> Tambah Buku Baru
            </button>
            <a href="<?= base_url('buku'); ?>" class="btn btn-outline-secondary px-3 py-2 rounded-3 fw-semibold" title="Reset Semua Filter">
                <i class="fas fa-rotate"></i>
            </a>
        </div>
    </div>
</div>

<!-- ── FORM PENCARIAN & FILTER MULTI-KRITERIA ── -->
<div class="filter-card">
    <form action="<?= base_url('buku'); ?>" method="get" class="row g-2 align-items-center">
        <!-- 1. Pencarian Judul / Penulis -->
        <div class="col-12 col-md-4">
            <div class="input-group search-input-group">
                <span class="input-group-text bg-white border-0 text-muted"><i class="fas fa-search"></i></span>
                <input type="text" name="keyword" class="form-control border-0 shadow-none ps-0" placeholder="Cari Judul atau Penulis..." value="<?= esc($filter['keyword'] ?? ''); ?>">
            </div>
        </div>

        <!-- 2. Filter Kategori / Genre -->
        <div class="col-12 col-sm-6 col-md-2">
            <select name="kategori" class="form-select rounded-3">
                <option value="">Semua Kategori</option>
                <?php if (!empty($daftar_genre)): ?>
                    <?php foreach ($daftar_genre as $g): ?>
                        <option value="<?= $g; ?>" <?= ($filter['kategori'] ?? '') === $g ? 'selected' : ''; ?>>
                            <?= $g; ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- 3. Filter Rak Penyimpanan -->
        <div class="col-12 col-sm-6 col-md-3">
            <select name="id_rak" class="form-select rounded-3">
                <option value="">Semua Lokasi Rak</option>
                <?php if (!empty($daftar_rak)): ?>
                    <?php foreach ($daftar_rak as $r): ?>
                        <option value="<?= $r['id_rak']; ?>" <?= ($filter['id_rak'] ?? '') == $r['id_rak'] ? 'selected' : ''; ?>>
                            Rak: <?= esc($r['nama_rak']); ?> (<?= esc($r['lokasi']); ?>)
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- 4. Filter Tahun Terbit -->
        <div class="col-12 col-sm-6 col-md-2">
            <select name="tahun" class="form-select rounded-3">
                <option value="">Semua Tahun</option>
                <?php if (!empty($daftar_tahun)): ?>
                    <?php foreach ($daftar_tahun as $th): ?>
                        <option value="<?= $th['tahun_terbit']; ?>" <?= ($filter['tahun'] ?? '') == $th['tahun_terbit'] ? 'selected' : ''; ?>>
                            <?= $th['tahun_terbit']; ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Tombol Submit Cari -->
        <div class="col-12 col-sm-6 col-md-1 d-grid">
            <button type="submit" class="btn btn-dark rounded-3 fw-medium">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
        </div>
    </form>
</div>

<!-- ── TABEL INVENTARIS BUKU ── -->
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-white border-bottom p-3 px-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-check text-primary"></i>
            <h5 class="mb-0 fw-bold text-dark">Daftar Hasil Pencarian</h5>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill px-2.5 py-1">
                <?= count($daftar_buku ?? []); ?> Buku per Halaman
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th style="width: 50px;" class="text-center">#</th>
                    <th>Judul & Penulis Buku</th>
                    <th>ISBN</th>
                    <th>Kategori / Genre</th>
                    <th>Lokasi Rak</th>
                    <th class="text-center">Tahun</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftar_buku) && is_array($daftar_buku)): ?>
                    <?php 
                        // Menyesuaikan nomor urut jika berpindah halaman paginasi
                        $page = (isset($pager) && is_object($pager)) ? (int) ($pager->getCurrentPage('buku') ?? 1) : 1;
                        $perPage = 10;
                        $no = 1 + (($page - 1) * $perPage);
                        foreach ($daftar_buku as $buku): 
                    ?>
                        <?php $is_tersedia = ($buku['status_buku'] === 'Tersedia' && (int)$buku['stok'] > 0); ?>
                        <tr>
                            <td class="text-center text-muted fw-bold"><?= $no++; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="book-avatar"><i class="fas fa-book"></i></div>
                                    <div>
                                        <div class="fw-bold text-dark" style="font-size: 0.95rem;">
                                            <?= esc($buku['judul_buku']); ?>
                                        </div>
                                        <div class="text-muted small">
                                            <i class="fas fa-user-pen me-1" style="font-size: 0.72rem;"></i><?= esc($buku['penulis'] ?? 'Tidak diketahui'); ?>
                                            <?php if(!empty($buku['penerbit'])): ?>
                                                &bull; <?= esc($buku['penerbit']); ?>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-secondary border font-monospace"><?= esc($buku['isbn'] ?? '-'); ?></span>
                            </td>
                            <td><span class="genre-pill"><?= esc($buku['genre'] ?? 'Umum'); ?></span></td>
                            <td>
                                <div class="fw-semibold small text-dark"><i class="fas fa-folder text-primary me-1"></i><?= esc($buku['nama_rak'] ?? 'Tanpa Rak'); ?></div>
                                <div class="text-muted small" style="font-size: 0.75rem;"><?= esc($buku['lokasi'] ?? '-'); ?></div>
                            </td>
                            <td class="text-center fw-medium text-dark small">
                                <?= esc($buku['tahun_terbit'] ?? '-'); ?>
                            </td>
                            <td class="text-center">
                                <span class="badge rounded-pill <?= (int)$buku['stok'] > 0 ? 'bg-dark' : 'bg-danger'; ?> px-2.5 py-1.5">
                                    <?= esc($buku['stok']); ?> Eks
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($is_tersedia): ?>
                                    <span class="badge-tersedia"><i class="fas fa-circle-check"></i> Tersedia</span>
                                <?php else: ?>
                                    <span class="badge-dipinjam"><i class="fas fa-circle-xmark"></i> Dipinjam</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end">
                                <div class="btn-group btn-group-sm">
                                    <button type="button" class="btn btn-outline-info" title="Lihat Detail" onclick="showDetailModal(<?= htmlspecialchars(json_encode($buku), ENT_QUOTES, 'UTF-8'); ?>)">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <a href="<?= base_url('buku/edit/' . $buku['id_buku']); ?>" class="btn btn-outline-secondary" title="Edit Buku">
                                        <i class="fas fa-pen-to-square"></i>
                                    </a>
                                    <a href="<?= base_url('buku/cetak_barcode/' . $buku['id_buku']); ?>" target="_blank" class="btn btn-outline-primary" title="Cetak Barcode">
                                        <i class="fas fa-barcode"></i>
                                    </a>
                                    <a href="<?= base_url('buku/hapus/' . $buku['id_buku']); ?>" class="btn btn-outline-danger" title="Hapus Buku" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                        <i class="fas fa-trash-can"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fas fa-book-open-reader fs-1 d-block mb-3 text-secondary"></i>
                            <div class="fw-bold">Tidak ada buku yang sesuai dengan pencarian atau filter.</div>
                            <div class="small">Silakan ubah kata kunci atau tekan tombol reset di atas.</div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- ── 3. PAGINATION NAVIGASI (CI4 PAGER) ── -->
    <?php if (!empty($pager)): ?>
        <div class="p-3 bg-white border-top d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="small text-muted">
                Halaman ke-<strong><?= esc($pager->getCurrentPage('buku')); ?></strong> dari <strong><?= esc($pager->getPageCount('buku')); ?></strong>
            </div>
            <div>
                <?= $pager->links('buku', 'bootstrap_pagination'); ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- ── MODAL DETAIL BUKU ── -->
<div class="modal fade" id="modalDetailBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-book-open me-2"></i>Detail Informasi Buku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <h4 class="fw-bold text-dark mb-1" id="detailJudul">-</h4>
                <div class="text-muted small mb-3"><span id="detailPenulis">-</span> &bull; <span id="detailPenerbit">-</span> (<span id="detailTahun">-</span>)</div>
                <div class="row g-2 mb-3">
                    <div class="col-6 col-md-3 p-2 bg-light rounded-3 border"><small class="text-muted d-block">ISBN</small><strong id="detailIsbn">-</strong></div>
                    <div class="col-6 col-md-3 p-2 bg-light rounded-3 border"><small class="text-muted d-block">LOKASI RAK</small><strong id="detailRak">-</strong></div>
                    <div class="col-6 col-md-3 p-2 bg-light rounded-3 border"><small class="text-muted d-block">SISA STOK</small><strong id="detailStok">-</strong></div>
                    <div class="col-6 col-md-3 p-2 bg-light rounded-3 border"><small class="text-muted d-block">STATUS</small><div id="detailStatusWrapper">-</div></div>
                </div>
                <label class="fw-bold small mb-1">Sinopsis Buku:</label>
                <div class="p-3 bg-light rounded-3 small text-muted" id="detailSinopsis">-</div>
            </div>
        </div>
    </div>
</div>

<!-- ── MODAL TAMBAH BUKU BARU ── -->
<div class="modal fade" id="modalTambahBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i>Tambah Koleksi Buku Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('buku/simpan'); ?>" method="post">
                <?= csrf_field(); ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12 col-md-8">
                            <label class="form-label fw-bold small">Judul Buku <span class="text-danger">*</span></label>
                            <input type="text" name="judul_buku" class="form-control" placeholder="Contoh: Laskar Pelangi" value="<?= old('judul_buku'); ?>" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold small">Lokasi Rak <span class="text-danger">*</span></label>
                            <select name="id_rak" class="form-select" required>
                                <option value="">-- Pilih Rak --</option>
                                <?php if (!empty($daftar_rak)): ?>
                                    <?php foreach ($daftar_rak as $r): ?>
                                        <option value="<?= $r['id_rak']; ?>" <?= old('id_rak') == $r['id_rak'] ? 'selected' : ''; ?>>
                                            <?= esc($r['nama_rak']); ?> (<?= esc($r['lokasi']); ?>)
                                        </option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Penulis / Pengarang</label>
                            <input type="text" name="penulis" class="form-control" placeholder="Contoh: Andrea Hirata" value="<?= old('penulis'); ?>">
                        </div>
                        <div class="col-12 col-md-6">
                            <label class="form-label fw-bold small">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" placeholder="Contoh: Bentang Pustaka" value="<?= old('penerbit'); ?>">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold small">Genre / Kategori</label>
                            <select name="genre" class="form-select">
                                <?php if (!empty($daftar_genre)): ?>
                                    <?php foreach ($daftar_genre as $g): ?>
                                        <option value="<?= $g; ?>" <?= old('genre') == $g ? 'selected' : ''; ?>><?= $g; ?></option>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold small">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" placeholder="Contoh: 2024" min="1900" max="<?= date('Y'); ?>" value="<?= old('tahun_terbit'); ?>">
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-bold small">Jumlah Stok <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control" min="0" value="<?= old('stok', 1); ?>" required>
                        </div>
                        <div class="col-12 col-md-12">
                            <label class="form-label fw-bold small">Nomor ISBN</label>
                            <input type="text" name="isbn" class="form-control" placeholder="Contoh: 978-602-xxx-x" value="<?= old('isbn'); ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small">Sinopsis Buku</label>
                            <textarea name="sinopsis" class="form-control" rows="3" placeholder="Tuliskan sinopsis singkat..."><?= old('sinopsis'); ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary px-3 rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary px-4 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                        <i class="fas fa-save me-1.5"></i> Simpan Buku
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    function showDetailModal(buku) {
        document.getElementById('detailJudul').textContent = buku.judul_buku || '-';
        document.getElementById('detailPenulis').textContent = buku.penulis || 'Tanpa Penulis';
        document.getElementById('detailPenerbit').textContent = buku.penerbit || 'Tanpa Penerbit';
        document.getElementById('detailTahun').textContent = buku.tahun_terbit || '-';
        document.getElementById('detailIsbn').textContent = buku.isbn || '-';
        document.getElementById('detailRak').textContent = (buku.nama_rak || 'Tanpa Rak') + (buku.lokasi ? ' (' + buku.lokasi + ')' : '');
        document.getElementById('detailStok').textContent = (buku.stok || '0') + ' Eksemplar';
        document.getElementById('detailSinopsis').textContent = buku.sinopsis || 'Tidak ada sinopsis untuk buku ini.';

        const statusWrapper = document.getElementById('detailStatusWrapper');
        if (buku.status_buku === 'Tersedia' && parseInt(buku.stok) > 0) {
            statusWrapper.innerHTML = '<span class="badge-tersedia"><i class="fas fa-circle-check"></i> Tersedia</span>';
        } else {
            statusWrapper.innerHTML = '<span class="badge-dipinjam"><i class="fas fa-circle-xmark"></i> Dipinjam</span>';
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailBuku'));
        modal.show();
    }
</script>
<?= $this->endSection(); ?>
