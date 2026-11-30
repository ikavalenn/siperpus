<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .genre-picker { display: flex; flex-wrap: wrap; gap: 0.5rem; }
    .genre-opt { display: flex; align-items: center; gap: 0.4rem; padding: 0.45rem 1rem; border-radius: 50px; border: 1.5px solid #e2e8f0; background: #f8fafc; cursor: pointer; font-size: 0.8rem; font-weight: 550; color: #475569; transition: all 0.2s; user-select: none; }
    .genre-opt i { font-size: 0.75rem; }
    .genre-opt:hover { border-color: #4f46e5; color: #4f46e5; background: #eeebff; }
    .genre-opt.selected { font-weight: 600; }
    .genre-opt[data-genre="Romance"].selected   { border-color: #e11d48; color: #e11d48; background: #fff1f2; }
    .genre-opt[data-genre="Thriller"].selected  { border-color: #7c3aed; color: #7c3aed; background: #faf5ff; }
    .genre-opt[data-genre="Islami"].selected    { border-color: #059669; color: #059669; background: #f0fdf4; }
    .genre-opt[data-genre="Sains"].selected     { border-color: #0284c7; color: #0284c7; background: #eff6ff; }
    .genre-opt[data-genre="Sejarah"].selected   { border-color: #b45309; color: #b45309; background: #fffbeb; }
    .genre-opt[data-genre="Motivasi"].selected  { border-color: #d97706; color: #d97706; background: #fffbeb; }
    .genre-opt[data-genre="Fiksi"].selected     { border-color: #6366f1; color: #6366f1; background: #eef2ff; }
    .genre-opt[data-genre="Lainnya"].selected   { border-color: #64748b; color: #64748b; background: #f8fafc; }
    .genre-selected-info { margin-top: 0.6rem; font-size: 0.8rem; color: #64748b; }
    .genre-selected-info span { font-weight: 700; color: #0f172a; }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="custom-card">
            <div class="custom-card-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); padding: 1.25rem 1.75rem;">
                <div>
                    <h5 class="fw-bold mb-1 text-white"><i class="fas fa-book-medical me-2 text-warning"></i>Form Tambah Buku Baru</h5>
                    <p class="mb-0 text-white-50 small">Memasukkan data buku ke <strong><?= esc($rak['nama_rak'] ?? 'Rak Perpustakaan'); ?></strong></p>
                </div>
            </div>
            <div class="p-4">
                <form action="<?= base_url('buku/simpan'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_rak" value="<?= esc($rak['id_rak']); ?>">
                    <input type="hidden" name="genre" id="inputGenre" value="Lainnya">

                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-book me-1 text-primary"></i> Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control" placeholder="Masukkan judul buku..." required autocomplete="off" style="border-radius:10px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-pen-nib me-1 text-primary"></i> Penulis / Pengarang</label>
                        <input type="text" name="penulis" class="form-control" placeholder="Nama penulis / pengarang..." autocomplete="off" style="border-radius:10px;">
                    </div>

                    <?php $isRakNovel = (stripos($rak['nama_rak'] ?? '', 'novel') !== false); ?>
                    <?php if ($isRakNovel): ?>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-tags me-1 text-primary"></i> Genre / Kategori Novel <span class="text-danger">*</span></label>
                        <div class="genre-picker">
                            <div class="genre-opt" data-genre="Romance"><i class="fas fa-heart"></i> Romance</div>
                            <div class="genre-opt" data-genre="Thriller"><i class="fas fa-skull"></i> Thriller</div>
                            <div class="genre-opt" data-genre="Islami"><i class="fas fa-mosque"></i> Islami</div>
                            <div class="genre-opt" data-genre="Sains"><i class="fas fa-flask"></i> Sains</div>
                            <div class="genre-opt" data-genre="Sejarah"><i class="fas fa-landmark"></i> Sejarah</div>
                            <div class="genre-opt" data-genre="Motivasi"><i class="fas fa-fire"></i> Motivasi</div>
                            <div class="genre-opt" data-genre="Fiksi"><i class="fas fa-dragon"></i> Fiksi</div>
                            <div class="genre-opt selected" data-genre="Lainnya"><i class="fas fa-ellipsis-h"></i> Lainnya</div>
                        </div>
                        <div class="genre-selected-info">Kategori dipilih: <span id="genreLabel">Lainnya</span></div>
                    </div>
                    <?php endif; ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-building me-1 text-primary"></i> Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" placeholder="Nama penerbit buku..." autocomplete="off" style="border-radius:10px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-barcode me-1 text-primary"></i> ISBN</label>
                            <input type="text" name="isbn" class="form-control" placeholder="Nomor ISBN buku..." autocomplete="off" style="border-radius:10px;">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-calendar me-1 text-primary"></i> Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" min="1900" max="2099" placeholder="Contoh: 2024" style="border-radius:10px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-cubes me-1 text-primary"></i> Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" value="1" min="1" style="border-radius:10px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-align-left me-1 text-primary"></i> Sinopsis / Ringkasan</label>
                        <textarea name="sinopsis" class="form-control" rows="3" placeholder="Tuliskan sinopsis atau deskripsi buku..." style="border-radius:10px;"></textarea>
                    </div>

                    <div class="d-flex justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('buku/rak/' . $rak['id_rak']); ?>" class="btn btn-light border px-4 py-2 rounded-3 text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;"><i class="fas fa-save me-1.5"></i> Simpan Buku</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    const opts = document.querySelectorAll('.genre-opt');
    const inputGenre = document.getElementById('inputGenre');
    const genreLabel = document.getElementById('genreLabel');

    opts.forEach(opt => {
        opt.addEventListener('click', () => {
            opts.forEach(o => o.classList.remove('selected'));
            opt.classList.add('selected');
            const g = opt.dataset.genre;
            if (inputGenre) inputGenre.value = g;
            if (genreLabel) genreLabel.textContent = g;
        });
    });
</script>
<?= $this->endSection(); ?>
