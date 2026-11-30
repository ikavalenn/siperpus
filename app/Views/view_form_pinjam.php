<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .book-details {
        background: #f8fafc;
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.5rem;
        border: 1px solid #e2e8f0;
    }
    .book-details i {
        font-size: 1.75rem;
        color: #4f46e5;
    }
    .student-preview-card {
        background: #f5f3ff;
        border: 1.5px dashed #818cf8;
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1rem;
        display: none;
        align-items: center;
        gap: 0.85rem;
    }
    .sp-avatar {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #4f46e5;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-6 col-md-8">
        <div class="custom-card">
            <div class="custom-card-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); padding: 1.25rem 1.75rem;">
                <div>
                    <h5 class="fw-bold mb-1 text-white"><i class="fas fa-hand-holding-heart me-2 text-warning"></i>Formulir Peminjaman Buku</h5>
                    <p class="mb-0 text-white-50 small">Catat transaksi peminjaman buku perpustakaan untuk siswa</p>
                </div>
            </div>
            <div class="p-4">
                <div class="book-details">
                    <i class="fas fa-book"></i>
                    <div>
                        <div class="text-muted small fw-medium" style="font-size:0.75rem;">Buku yang Dipinjam:</div>
                        <div class="fw-bold text-dark" style="font-size:1.05rem;"><?= esc($buku['judul_buku']); ?></div>
                    </div>
                </div>

                <form action="<?= base_url('peminjaman/simpan'); ?>" method="post">
                    <?= csrf_field(); ?>
                    <input type="hidden" name="id_buku" value="<?= esc($buku['id_buku']); ?>">
                    <input type="hidden" name="nama_siswa" id="nama_siswa" required>
                    <input type="hidden" name="kelas" id="kelas" required>

                    <div class="mb-4">
                        <label class="form-label text-dark fw-medium" style="font-size:0.85rem;"><i class="fas fa-user-graduate me-1 text-primary"></i> Pilih Siswa Peminjam</label>
                        <select name="id_user" id="id_user" class="form-select" required style="border-radius:10px; height:44px;">
                            <option value="">-- Pilih Siswa Terdaftar --</option>
                            <?php foreach ($siswa as $s): ?>
                                <option value="<?= esc($s['id_user']); ?>" data-nama="<?= esc($s['nama_lengkap']); ?>" data-kelas="<?= esc($s['kelas']); ?>">
                                    <?= esc($s['nama_lengkap']); ?> (Kelas: <?= esc($s['kelas']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <!-- Student Preview Panel -->
                        <div class="student-preview-card" id="studentPreview">
                            <div class="sp-avatar" id="spAvatar">U</div>
                            <div>
                                <div class="fw-bold text-dark" id="spName" style="font-size:0.92rem;">-</div>
                                <div class="text-muted small" id="spClass" style="font-size:0.78rem;">-</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between gap-2 pt-3 border-top">
                        <a href="<?= base_url('buku/rak/' . $buku['id_rak']); ?>" class="btn btn-light border px-4 py-2 rounded-3 text-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5;"><i class="fas fa-check me-1.5"></i> Konfirmasi Pinjam</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    document.getElementById('id_user').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const preview = document.getElementById('studentPreview');
        const nameField = document.getElementById('nama_siswa');
        const classField = document.getElementById('kelas');
        
        if (selectedOption.value) {
            const nama = selectedOption.getAttribute('data-nama') || '';
            const kelas = selectedOption.getAttribute('data-kelas') || '';
            
            nameField.value = nama;
            classField.value = kelas;
            
            document.getElementById('spName').textContent = nama;
            document.getElementById('spClass').textContent = 'Kelas: ' + kelas;
            document.getElementById('spAvatar').textContent = nama.charAt(0).toUpperCase();
            preview.style.display = 'flex';
        } else {
            nameField.value = '';
            classField.value = '';
            preview.style.display = 'none';
        }
    });
</script>
<?= $this->endSection(); ?>
