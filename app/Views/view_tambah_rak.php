<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Rak - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?= base_url('/'); ?>">SIPERPUS MTs Islamiyah</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Form Tambah Rak Baru</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('rak/simpan'); ?>" method="post">
                            <div class="mb-3">
                                <label class="form-label">Nama Rak</label>
                                <input type="text" name="nama_rak" class="form-control" placeholder="Misal: IPA atau Sejarah" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lokasi Rak</label>
                                <input type="text" name="lokasi" class="form-control" placeholder="Misal: Lantai 1, Baris A" required>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="<?= base_url('/'); ?>" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-primary">Simpan Rak</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>