<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="custom-card">
            <div class="custom-card-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); padding: 1.25rem 1.75rem;">
                <div class="card-title-main text-white">
                    <i class="fas fa-layer-group text-warning"></i>
                    <span>Tambah Rak Buku Baru</span>
                </div>
            </div>
            <div class="p-4">
                <form action="<?= base_url('rak/simpan'); ?>" method="post">
                    <?= csrf_field(); ?>
                    
                    <div class="mb-3">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-layer-group me-1 text-primary"></i> Nama Rak</label>
                        <input type="text" name="nama_rak" class="form-control" placeholder="Contoh: Novel, Komik, Majalah, Sains..." required autocomplete="off" style="border-radius:10px;">
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-map-marker-alt me-1 text-primary"></i> Lokasi Rak Fisik</label>
                        <input type="text" name="lokasi" class="form-control" placeholder="Contoh: Lantai 1 - RK-01, Ruang Utama..." required autocomplete="off" style="border-radius:10px;">
                    </div>

                    <div class="d-flex justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('rak'); ?>" class="btn btn-light border px-4 py-2 rounded-3 text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;"><i class="fas fa-save me-1.5"></i> Simpan Rak</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
