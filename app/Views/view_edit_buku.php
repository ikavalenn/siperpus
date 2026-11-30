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
<?php
    $isRakNovel  = (stripos($rak['nama_rak'] ?? '', 'novel') !== false);
    $genreAktif  = $buku['genre'] ?? 'Lainnya';
    $genreList   = ['Romance','Thriller','Islami','Sains','Sejarah','Motivasi','Fiksi','Lainnya'];
    $genreIcons  = [
        'Romance' =>'fas fa-heart','Thriller'=>'fas fa-skull','Islami'=>'fas fa-mosque',
        'Sains'   =>'fas fa-flask','Sejarah' =>'fas fa-landmark','Motivasi'=>'fas fa-fire',
        'Fiksi'   =>'fas fa-dragon','Lainnya'=>'fas fa-ellipsis-h',
    ];
?>

<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
        <div class="custom-card">
            <div class="custom-card-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); padding: 1.25rem 1.75rem;">
                <div>
                    <h5 class="fw-bold mb-1 text-white"><i class="fas fa-pen-to-square me-2 text-warning"></i>Edit Data Buku</h5>
                    <p class="mb-0 text-white-50 small">Memperbarui rincian buku di <strong><?= esc($rak['nama_rak'] ?? 'Rak Perpustakaan'); ?></strong></p>
                </div>
            </div>
            <div class="p-4">
                <form action="<?= base_url('buku/update'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_buku" value="<?= esc($buku['id_buku']); ?>">
                    <input type="hidden" name="id_rak"  value="<?= esc($buku['id_rak']); ?>">
                    <input type="hidden" name="genre"   id="inputGenre" value="<?= esc($genreAktif); ?>">

                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-book me-1 text-primary"></i> Judul Buku <span class="text-danger">*</span></label>
                        <input type="text" name="judul_buku" class="form-control" value="<?= esc($buku['judul_buku']); ?>" required autocomplete="off" style="border-radius:10px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-pen-nib me-1 text-primary"></i> Penulis</label>
                        <input type="text" name="penulis" class="form-control" value="<?= esc($buku['penulis']); ?>" autocomplete="off" style="border-radius:10px;">
                    </div>

                    <?php if ($isRakNovel): ?>
                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-tags me-1 text-primary"></i> Genre / Kategori Novel</label>
                        <div class="genre-picker">
                            <?php foreach ($genreList as $g): ?>
                            <div class="genre-opt <?= ($genreAktif === $g) ? 'selected' : ''; ?>" data-genre="<?= $g; ?>">
                                <i class="<?= $genreIcons[$g]; ?>"></i> <?= $g; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="genre-selected-info">Kategori dipilih: <span id="genreLabel"><?= esc($genreAktif); ?></span></div>
                    </div>
                    <?php endif; ?>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-building me-1 text-primary"></i> Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="<?= esc($buku['penerbit'] ?? ''); ?>" autocomplete="off" style="border-radius:10px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-barcode me-1 text-primary"></i> ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="<?= esc($buku['isbn'] ?? ''); ?>" autocomplete="off" style="border-radius:10px;">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-calendar me-1 text-primary"></i> Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" value="<?= esc($buku['tahun_terbit'] ?? ''); ?>" min="1900" max="2099" style="border-radius:10px;">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-cubes me-1 text-primary"></i> Jumlah Stok</label>
                            <input type="number" name="stok" class="form-control" value="<?= esc($buku['stok']); ?>" min="0" style="border-radius:10px;">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-align-left me-1 text-primary"></i> Sinopsis / Ringkasan</label>
                        <textarea name="sinopsis" class="form-control" rows="3" style="border-radius:10px;"><?= esc($buku['sinopsis'] ?? ''); ?></textarea>
                    </div>

                    <div class="d-flex justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('buku/rak/' . $buku['id_rak']); ?>" class="btn btn-light border px-4 py-2 rounded-3 text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;"><i class="fas fa-check me-1.5"></i> Perbarui Buku</button>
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
