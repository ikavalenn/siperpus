<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .profile-banner-card {
        background: #ffffff;
        border-radius: 20px;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .profile-hero-cover {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #4f46e5 100%);
        height: 140px;
        position: relative;
    }

    .profile-hero-cover::after {
        content: '';
        position: absolute;
        right: -30px;
        top: -30px;
        width: 180px;
        height: 180px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.12) 0%, transparent 70%);
    }

    .profile-user-bar {
        display: flex;
        align-items: flex-end;
        gap: 1.5rem;
        padding: 0 2.25rem;
        margin-top: -55px;
        position: relative;
        z-index: 2;
    }

    .profile-big-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
        object-fit: cover;
        background: #ffffff;
    }

    .profile-meta-info {
        padding-bottom: 0.75rem;
    }

    .profile-display-name {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.2;
    }

    .profile-role-sub {
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 500;
        margin-top: 4px;
    }

    .metric-item {
        background: #f8fafc;
        border-radius: 14px;
        padding: 1.1rem 1.25rem;
        text-align: center;
        border: 1px solid #f1f5f9;
        transition: all 0.2s ease;
    }

    .metric-item:hover {
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04);
    }

    .metric-num {
        font-size: 1.75rem;
        font-weight: 800;
        color: #4f46e5;
        line-height: 1.1;
    }

    .metric-txt {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        margin-top: 4px;
    }

    .form-heading {
        font-size: 0.85rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.6px;
        color: #0f172a;
        margin-bottom: 1.25rem;
        padding-bottom: 0.5rem;
        border-bottom: 2px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 8px;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<div class="profile-banner-card">
    <div class="profile-hero-cover"></div>
    <div class="profile-user-bar">
        <img src="https://ui-avatars.com/api/?name=<?= urlencode($user['nama_lengkap'] ?? 'Siswa'); ?>&background=4f46e5&color=fff&bold=true&size=200" alt="Avatar" class="profile-big-avatar">
        <div class="profile-meta-info">
            <h2 class="profile-display-name"><?= esc($user['nama_lengkap'] ?? 'Anggota Siswa'); ?></h2>
            <div class="profile-role-sub d-flex align-items-center gap-2">
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5 rounded-pill" style="font-size:0.75rem;">
                    <i class="fas fa-graduation-cap me-1"></i>Siswa
                </span>
                <span>&bull;</span>
                <span>Kelas: <strong><?= esc($user['kelas'] ?? '-'); ?></strong></span>
                <span>&bull;</span>
                <span class="text-muted">@<?= esc($user['username'] ?? '-'); ?></span>
            </div>
        </div>
    </div>

    <div class="p-4 pt-3">
        <!-- 3 Stat Metrics -->
        <div class="row g-3 mb-4 mt-2">
            <div class="col-md-4">
                <div class="metric-item">
                    <div class="metric-num"><?= (int)$total_pinjam; ?></div>
                    <div class="metric-txt">Total Peminjaman</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-item">
                    <div class="metric-num text-warning"><?= (int)$total_aktif; ?></div>
                    <div class="metric-txt">Sedang Dipinjam</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="metric-item">
                    <div class="metric-num text-success"><?= (int)$total_selesai; ?></div>
                    <div class="metric-txt">Peminjaman Selesai</div>
                </div>
            </div>
        </div>

        <!-- Edit Form -->
        <form action="<?= base_url('siswa/update_profil'); ?>" method="post">
            <?= csrf_field(); ?>

            <div class="form-heading">
                <i class="fas fa-user-gear text-primary"></i>
                <span>Data Pribadi Siswa</span>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Username (NIS/ID Akun)</label>
                    <input type="text" class="form-control bg-light border-0" value="<?= esc($user['username']); ?>" disabled readonly style="border-radius:10px;">
                    <small class="text-muted" style="font-size:0.75rem;">Username bersifat permanen dan tidak dapat diubah.</small>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Peran Sistem (Role)</label>
                    <input type="text" class="form-control bg-light border-0" value="Siswa MTs Islamiyah" disabled readonly style="border-radius:10px;">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Nama Lengkap Siswa</label>
                    <input type="text" class="form-control" name="nama_lengkap" value="<?= esc($user['nama_lengkap']); ?>" required style="border-radius:10px;">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Kelas</label>
                    <input type="text" class="form-control" name="kelas" value="<?= esc($user['kelas']); ?>" required style="border-radius:10px;">
                </div>
            </div>

            <div class="form-heading">
                <i class="fas fa-key text-primary"></i>
                <span>Keamanan & Password (Opsional)</span>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label text-dark fw-medium" style="font-size:0.85rem;">Password Baru</label>
                    <input type="password" class="form-control" name="password_baru" placeholder="Kosongkan jika tidak ingin mengubah password" style="border-radius:10px;">
                    <small class="text-muted" style="font-size:0.75rem;">Minimal 6 karakter dengan kombinasi huruf dan angka.</small>
                </div>
            </div>

            <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm" style="background:#4f46e5; border-color:#4f46e5; font-size:0.88rem; font-weight:600;">
                    <i class="fas fa-check me-1.5"></i> Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection(); ?>
