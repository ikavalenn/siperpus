<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjam Buku - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="card shadow col-md-6 mx-auto">
            <div class="card-header bg-primary text-white"><h5>Form Peminjaman</h5></div>
            <div class="card-body">
                <p>Buku: <strong><?= $buku['judul_buku']; ?></strong></p>
                <form action="<?= base_url('peminjaman/simpan'); ?>" method="post">
                    <input type="hidden" name="id_buku" value="<?= $buku['id_buku']; ?>">
                    <div class="mb-3">
                        <label>Nama Siswa Peminjam</label>
                        <input type="text" name="nama_siswa" class="form-control" required placeholder="Masukkan nama lengkap siswa">
                    </div>
                    <div class="form-group">
                        <label>Kelas</label>
                        <select name="kelas" class="form-control" required>
                            <option value="">-- Pilih Kelas --</option>
                            <option value="VII-A">7AB-Al Bantani</option>
                            <option value="VII-B">8IB-Ibnu Batutah</option>
                            <option value="VIII-A">8IS-Ibnu Sina</option>
                            <option value="VIII-B">9AR-Ar Razi</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success">Konfirmasi Pinjam</button>
                    <a href="<?= base_url('buku/rak/'.$buku['id_rak']); ?>" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</body>
</html>