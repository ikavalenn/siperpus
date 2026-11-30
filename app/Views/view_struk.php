<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Peminjaman #<?= $pinjam['id_pinjam'] ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Courier Prime', monospace;
            display: flex;
            justify-content: center;
            padding: 2rem 1rem;
            margin: 0;
            color: #1e293b;
        }

        * { box-sizing: border-box; }
        
        .receipt-wrapper {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
        }

        .receipt-card {
            background: #fff;
            width: 100%;
            padding: 25px 25px 35px 25px; /* Extra bottom padding for zigzag */
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            border-bottom: none;
            position: relative;
            border-radius: 12px 12px 0 0;
        }

        /* Zigzag effect */
        .receipt-card::after {
            content: "";
            position: absolute;
            bottom: -12px;
            left: 0;
            width: 100%;
            height: 12px;
            background: linear-gradient(-45deg, transparent 8px, #fff 8px), linear-gradient(45deg, transparent 8px, #fff 8px);
            background-size: 16px 12px;
            background-repeat: repeat-x;
            background-position: left bottom;
            filter: drop-shadow(0 10px 10px rgba(0,0,0,0.03));
        }

        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px dashed #cbd5e1;
        }

        .receipt-logo {
            width: 50px;
            height: 50px;
            margin-bottom: 10px;
            object-fit: contain;
        }

        .receipt-title {
            font-weight: 700;
            font-size: 1.1rem;
            margin: 0 0 5px 0;
        }

        .receipt-subtitle {
            font-size: 0.8rem;
            color: #64748b;
            margin: 0;
            line-height: 1.4;
        }

        .receipt-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .receipt-row.bold {
            font-weight: 700;
        }

        .receipt-divider {
            border-bottom: 1px dashed #cbd5e1;
            margin: 15px 0;
        }

        .book-details {
            margin-bottom: 15px;
        }

        .book-title {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .book-meta {
            font-size: 0.8rem;
            color: #475569;
            padding-left: 10px;
            margin-bottom: 3px;
        }

        .receipt-footer {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 2px dashed #cbd5e1;
            font-size: 0.75rem;
            color: #64748b;
        }

        .status-badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 700;
            font-size: 0.8rem;
            margin-top: 10px;
        }

        .status-dipinjam { background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; }
        .status-kembali { background: #ecfdf5; color: #10b981; border: 1px solid #a7f3d0; }
        .status-pending { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
        .status-ditolak { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }

        .btn-print {
            display: block;
            width: 100%;
            background: #4f46e5;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 25px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-print:hover {
            background: #4338ca;
        }

        .btn-back {
            display: block;
            width: 100%;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #cbd5e1;
            padding: 10px;
            border-radius: 8px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            margin-top: 10px;
            cursor: pointer;
            text-align: center;
            text-decoration: none;
            transition: 0.2s;
        }

        .btn-back:hover {
            background: #e2e8f0;
        }

        @media print {
            body { background: white; padding: 0; }
            .receipt-card { box-shadow: none; border: none; max-width: 100%; padding: 0; }
            .receipt-card::after { display: none; }
            .btn-print, .btn-back { display: none; }
        }
    </style>
</head>
<body>

    <div class="receipt-wrapper">
        <div class="receipt-card">
            <div class="receipt-header">
                <img src="<?= base_url('img/logo_mts.png') ?>" alt="Logo" class="receipt-logo" onerror="this.style.display='none'">
                <div class="receipt-title">SIPERPUS MTs Islamiyah</div>
                <div class="receipt-subtitle">
                    Jl. Ki Hajar Dewantara No. 123<br>
                    Ciputat, Tangerang Selatan
                </div>
                
                <?php
                    $statusClass = 'status-pending';
                    if($pinjam['status'] == 'Dipinjam') $statusClass = 'status-dipinjam';
                    if($pinjam['status'] == 'Kembali') $statusClass = 'status-kembali';
                    if($pinjam['status'] == 'Ditolak') $statusClass = 'status-ditolak';
                ?>
                <div class="status-badge <?= $statusClass ?>">
                    STATUS: <?= strtoupper($pinjam['status']) ?>
                </div>
            </div>

            <div class="receipt-row">
                <span>No. Transaksi</span>
                <span class="bold">#TRX-<?= str_pad($pinjam['id_pinjam'], 5, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="receipt-row">
                <span>Tanggal</span>
                <span><?= date('d M Y H:i') ?></span>
            </div>
            <div class="receipt-row">
                <span>Kasir/Admin</span>
                <span>Sistem Siperpus</span>
            </div>

            <div class="receipt-divider"></div>

            <div class="receipt-row bold">
                <span>PEMINJAM</span>
            </div>
            <div class="receipt-row">
                <span>Nama</span>
                <span><?= htmlspecialchars($pinjam['nama_siswa']) ?></span>
            </div>
            <div class="receipt-row">
                <span>Kelas</span>
                <span><?= htmlspecialchars($pinjam['kelas']) ?></span>
            </div>

            <div class="receipt-divider"></div>

            <div class="receipt-row bold">
                <span>DETAIL BUKU</span>
            </div>
            <div class="book-details">
                <div class="book-title"><?= htmlspecialchars($pinjam['judul_buku']) ?></div>
                <div class="book-meta">Penulis : <?= htmlspecialchars($pinjam['penulis'] ?: '-') ?></div>
                <div class="book-meta">ISBN    : <?= htmlspecialchars($pinjam['isbn'] ?: '-') ?></div>
            </div>

            <div class="receipt-divider"></div>

            <div class="receipt-row">
                <span>Tgl Pinjam</span>
                <span><?= !empty($pinjam['tgl_pinjam']) ? date('d-m-Y', strtotime($pinjam['tgl_pinjam'])) : '-' ?></span>
            </div>
            <div class="receipt-row">
                <span>Tgl Kembali</span>
                <span><?= !empty($pinjam['tgl_kembali']) ? date('d-m-Y', strtotime($pinjam['tgl_kembali'])) : '-' ?></span>
            </div>
            
            <?php if($pinjam['status'] == 'Kembali'): ?>
            <div class="receipt-row">
                <span>Dikembalikan</span>
                <span><?= !empty($pinjam['tgl_realisasi']) ? date('d-m-Y', strtotime($pinjam['tgl_realisasi'])) : '-' ?></span>
            </div>
            <?php if($pinjam['denda'] > 0): ?>
            <div class="receipt-row bold" style="color: #dc2626; margin-top: 10px;">
                <span>DENDA</span>
                <span>Rp <?= number_format($pinjam['denda'], 0, ',', '.') ?></span>
            </div>
            <?php endif; ?>
            <?php endif; ?>

            <div class="receipt-footer">
                Tunjukkan struk ini kepada petugas<br>jika terjadi kendala sistem.<br><br>
                Terima kasih atas kunjungan Anda.<br>
                <strong>Harap kembalikan buku tepat waktu!</strong>
            </div>
        </div>

        <button class="btn-print" onclick="window.print()">
            <i class="fas fa-print"></i> Cetak Struk
        </button>
        <button class="btn-back" onclick="window.history.back()">
            Kembali
        </button>
    </div>

</body>
</html>
