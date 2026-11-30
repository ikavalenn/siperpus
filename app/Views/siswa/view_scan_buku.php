<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku - SIPERPUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #0f172a;
            --accent: #4f46e5;
            --accent-hover: #4338ca;
            --bg-main: #f8fafc;
            --card-shadow: 0 4px 20px -2px rgba(0, 0, 0, 0.05);
        }

        body {
            font-family: 'Outfit', 'Poppins', sans-serif;
            background: var(--bg-main);
            color: #334155;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }

        .scan-container {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            position: relative;
        }

        .scan-header {
            background: linear-gradient(135deg, var(--accent), #818cf8);
            padding: 2.5rem 2rem;
            text-align: center;
            color: white;
            position: relative;
        }

        .scan-header h4 {
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }

        .scan-header p {
            margin: 0;
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .book-icon-wrapper {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            color: var(--accent);
            margin: -40px auto 20px;
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.2);
            position: relative;
            z-index: 10;
        }

        .scan-body {
            padding: 0 2rem 2.5rem;
            text-align: center;
        }

        .book-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
            line-height: 1.3;
        }

        .book-author {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        .book-details {
            background: #f1f5f9;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .detail-item {
            flex: 1;
            min-width: 45%;
            text-align: left;
        }

        .detail-label {
            font-size: 0.75rem;
            color: #94a3b8;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 0.25rem;
        }

        .detail-value {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--primary);
        }

        .btn-pinjam {
            background: var(--accent);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem;
            width: 100%;
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .btn-pinjam:hover {
            background: var(--accent-hover);
            transform: translateY(-2px);
            box-shadow: 0 12px 25px rgba(79, 70, 229, 0.3);
        }

        .btn-pinjam:disabled {
            background: #cbd5e1;
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
        }

        .btn-cancel {
            display: block;
            margin-top: 1.25rem;
            color: #64748b;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.2s;
        }

        .btn-cancel:hover {
            color: var(--primary);
        }

        .stock-badge {
            display: inline-block;
            padding: 0.35rem 0.85rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        .stock-available { background: #d1fae5; color: #059669; }
        .stock-empty { background: #fee2e2; color: #dc2626; }
    </style>
</head>
<body>

    <div class="scan-container">
        <div class="scan-header">
            <h4>SIPERPUS</h4>
            <p>Sistem Informasi Perpustakaan</p>
        </div>
        
        <div class="book-icon-wrapper">
            <i class="fas fa-book-open"></i>
        </div>

        <div class="scan-body">
            <h2 class="book-title"><?= htmlspecialchars($buku['judul_buku']); ?></h2>
            <p class="book-author">Karya: <?= htmlspecialchars($buku['penulis'] ?? '-'); ?></p>

            <?php if($buku['stok'] > 0): ?>
                <div class="stock-badge stock-available"><i class="fas fa-check-circle me-1"></i> Tersedia (<?= $buku['stok'] ?> Buku)</div>
            <?php else: ?>
                <div class="stock-badge stock-empty"><i class="fas fa-times-circle me-1"></i> Stok Habis</div>
            <?php endif; ?>

            <div class="book-details">
                <div class="detail-item">
                    <div class="detail-label">Penerbit</div>
                    <div class="detail-value"><?= htmlspecialchars($buku['penerbit'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">ISBN</div>
                    <div class="detail-value"><?= htmlspecialchars($buku['isbn'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Lokasi Rak</div>
                    <div class="detail-value"><?= htmlspecialchars($rak['nama_rak'] ?? '-'); ?></div>
                </div>
                <div class="detail-item">
                    <div class="detail-label">Tahun</div>
                    <div class="detail-value"><?= htmlspecialchars($buku['tahun_terbit'] ?? '-'); ?></div>
                </div>
            </div>

            <form action="<?= base_url('siswa/pinjam') ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="id_buku" value="<?= $buku['id_buku'] ?>">
                
                <?php if($buku['stok'] > 0): ?>
                    <button type="submit" class="btn-pinjam">
                        <i class="fas fa-hand-holding-heart"></i> Ajukan Peminjaman
                    </button>
                <?php else: ?>
                    <button type="button" class="btn-pinjam" disabled>
                        <i class="fas fa-ban"></i> Tidak Dapat Dipinjam
                    </button>
                <?php endif; ?>
            </form>

            <a href="<?= base_url('siswa/dashboard') ?>" class="btn-cancel">Batal & Kembali ke Dashboard</a>
        </div>
    </div>

</body>
</html>
