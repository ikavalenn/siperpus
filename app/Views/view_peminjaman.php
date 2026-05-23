<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Peminjaman - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="<?= base_url('/'); ?>">
                <i class="fas fa-book-reader me-2"></i>SIPERPUS MTs Islamiyah
            </a>
        </div>
    </nav>

    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-exchange-alt me-2"></i>Data Transaksi Peminjaman Buku
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tgl Kembali</th>
                                <th>Status</th>
                                <th class="text-center pe-3">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($daftar_pinjam)) : ?>
                                <?php foreach ($daftar_pinjam as $index => $p) : ?>
                                <tr>
                                    <td class="ps-3"><?= $index + 1; ?></td>
                                    <td><strong><?= $p['nama_siswa']; ?></strong></td>
                                    <td><span class="badge bg-info text-dark"><?= $p['kelas']; ?></span></td>
                                    <td><?= $p['judul_buku']; ?></td>
                                    
                                    <td>
                                        <?= (!empty($p['tgl_pinjam']) && $p['tgl_pinjam'] != '0000-00-00') 
                                            ? date('d M Y', strtotime($p['tgl_pinjam'])) 
                                            : '<span class="text-muted small">-</span>'; ?>
                                    </td>

                                    <td>
                                        <?= (!empty($p['tgl_kembali']) && $p['tgl_kembali'] != '0000-00-00') 
                                            ? date('d M Y', strtotime($p['tgl_kembali'])) 
                                            : '<span class="text-muted small">-</span>'; ?>
                                    </td>

                                    <td>
                                        <?php if ($p['status'] == 'Dipinjam') : ?>
                                            <span class="badge bg-warning text-dark">Dipinjam</span>
                                        <?php else : ?>
                                            <span class="badge bg-success">Kembali</span>
                                        <?php endif; ?>
                                    </td>

                                    <td class="text-center pe-3">
                                        <?php if ($p['status'] == 'Dipinjam') : ?>
                                            <a href="<?= base_url('peminjaman/kembalikan/' . $p['id_pinjam']); ?>" 
                                               class="btn btn-sm btn-success shadow-sm"
                                               onclick="return confirm('Konfirmasi pengembalian buku?')">
                                               <i class="fas fa-undo me-1"></i> Kembalikan
                                            </a>
                                        <?php else : ?>
                                            <span class="text-muted small"><i class="fas fa-check-circle text-success"></i> Selesai</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <i class="fas fa-folder-open fa-2x mb-2"></i><br>
                                        Belum ada transaksi peminjaman.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer bg-white py-3">
                <div class="row align-items-center">
                    <div class="col-6 small text-muted">
                        SIPERPUS &copy; 2026 - Informatika UNPAM
                    </div>
                    <div class="col-6 text-end">
                        <a href="<?= base_url('/'); ?>" class="btn btn-secondary btn-sm shadow-sm">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>