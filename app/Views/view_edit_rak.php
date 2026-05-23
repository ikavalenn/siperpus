<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Rak - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0">Edit Data Rak</h5>
                    </div>
                    <div class="card-body">
                        <form action="<?= base_url('rak/update'); ?>" method="post">
                            <input type="hidden" name="id_rak" value="<?= $rak['id_rak']; ?>">

                            <div class="mb-3">
                                <label class="form-label">Nama Rak</label>
                                <input type="text" name="nama_rak" class="form-control" value="<?= $rak['nama_rak']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Lokasi Rak</label>
                                <input type="text" name="lokasi" class="form-control" value="<?= $rak['lokasi']; ?>" required>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="<?= base_url('/'); ?>" class="btn btn-secondary">Batal</a>
                                <button type="submit" class="btn btn-warning">Update Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>