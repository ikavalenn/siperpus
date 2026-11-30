<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="custom-card">
            <div class="custom-card-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); padding: 1.25rem 1.75rem;">
                <div class="card-title-main text-white">
                    <i class="fas fa-pen-to-square text-warning"></i>
                    <span>Edit Data Rak Buku</span>
                </div>
            </div>
            <div class="p-4">
                <form action="<?= base_url('rak/update'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_rak" value="<?= esc($rak['id_rak']); ?>">

                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-layer-group me-1 text-primary"></i> Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control" value="<?= esc($rak['nama_rak']); ?>" required autocomplete="off" style="border-radius:10px;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-map-marker-alt me-1 text-primary"></i> Lokasi Rak Fisik</label>
                        <input type="text" name="lokasi" class="form-control" value="<?= esc($rak['lokasi']); ?>" required autocomplete="off" style="border-radius:10px;">
                    </div>

                    <div class="d-flex justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('rak'); ?>" class="btn btn-light border px-4 py-2 rounded-3 text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;"><i class="fas fa-check me-1.5"></i> Perbarui Rak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
