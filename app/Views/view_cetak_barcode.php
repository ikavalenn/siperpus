<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Barcode Buku - <?= htmlspecialchars($rak['nama_rak']) ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8fafc;
            font-family: 'Inter', sans-serif;
            margin: 0;
            padding: 2rem;
            color: #1e293b;
        }
        
        .controls {
            text-align: center;
            margin-bottom: 2rem;
        }

        .btn {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }
        
        .btn-secondary {
            background: #64748b;
        }

        .page {
            background: white;
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 15mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            grid-auto-rows: min-content;
            gap: 15mm 10mm;
            box-sizing: border-box;
        }

        .barcode-label {
            border: 1px dashed #cbd5e1;
            padding: 10px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            border-radius: 8px;
            break-inside: avoid;
        }

        .barcode-label img {
            width: 100px;
            height: 100px;
            margin-bottom: 8px;
        }

        .book-title {
            font-size: 0.85rem;
            font-weight: 700;
            margin: 0 0 4px 0;
            line-height: 1.2;
            overflow: hidden;
            text-overflow: ellipsis;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
        }

        .book-isbn {
            font-size: 0.75rem;
            color: #475569;
            margin: 0 0 4px 0;
        }
        
        .book-id {
            font-size: 0.7rem;
            background: #f1f5f9;
            padding: 2px 6px;
            border-radius: 4px;
            margin: 0;
            color: #64748b;
        }

        @media print {
            body { background: white; padding: 0; margin: 0; }
            .controls { display: none; }
            .page { box-shadow: none; width: 100%; height: auto; padding: 0; }
            .barcode-label { border-color: #000; }
        }
    </style>
</head>
<body>

    <div class="controls">
        <button class="btn" onclick="window.print()"><i class="fas fa-print"></i> Cetak Label</button>
        <a href="<?= base_url('buku/rak/' . $rak['id_rak']) ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="page">
        <?php foreach($buku as $b): ?>
        <div class="barcode-label">
            <!-- Generate QR Code via API QRServer. URL as data -->
            <?php $qr_data = urlencode(base_url('qr/buku/' . $b['id_buku'])); ?>
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=100x100&data=<?= $qr_data ?>" alt="QR Code">
            
            <p class="book-title"><?= htmlspecialchars($b['judul_buku']) ?></p>
            <p class="book-isbn">ISBN: <?= htmlspecialchars($b['isbn'] ?: '-') ?></p>
            <p class="book-id">#ID-<?= str_pad($b['id_buku'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
