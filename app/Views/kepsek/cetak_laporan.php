<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Sirkulasi - SIPERPUS</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            color: #000;
            background: #e2e8f0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
        }
        .page {
            background: #fff;
            width: 297mm;
            min-height: 210mm;
            padding: 20mm;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        
        .kop-surat {
            border-bottom: 3px solid #000;
            padding-bottom: 5px;
            margin-bottom: 20px;
            position: relative;
        }
        .kop-surat::after {
            content: '';
            display: block;
            border-bottom: 1px solid #000;
            margin-top: 2px;
            position: absolute;
            width: 100%;
            bottom: -4px;
        }
        .kop-content {
            position: relative;
            padding: 10px 0;
            width: 100%;
        }
        .logo-kiri {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            width: 100px;
            height: 100px;
            object-fit: contain;
        }
        .kop-teks {
            text-align: center;
            margin: 0;
            padding: 0 130px; /* Prevent text overlapping with logo */
        }
        .kop-teks h2 {
            margin: 0;
            font-size: 16pt;
            font-weight: normal;
        }
        .kop-teks h1 {
            margin: 2px 0;
            font-size: 20pt;
            font-weight: bold;
            text-transform: uppercase;
        }
        .kop-teks p {
            margin: 2px 0;
            font-size: 11pt;
        }
        
        .judul-laporan {
            text-align: center;
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
            text-decoration: underline;
        }
        .periode {
            text-align: center;
            font-size: 12pt;
            margin-bottom: 25px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
            font-size: 11pt;
        }
        table, th, td {
            border: 1px solid #000;
        }
        th, td {
            padding: 6px 8px;
            vertical-align: middle;
        }
        th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
            -webkit-print-color-adjust: exact;
            color-adjust: exact;
        }
        
        .ttd-area {
            width: 100%;
            margin-top: 40px;
            page-break-inside: avoid;
        }
        .ttd-box {
            float: right;
            width: 250px;
            text-align: left;
            font-size: 12pt;
        }
        .ttd-box p { margin: 2px 0; }
        .ttd-nama {
            margin-top: 70px;
            font-weight: bold;
            text-decoration: underline;
        }
        
        .no-print {
            text-align: center;
            margin-bottom: 20px;
            position: fixed;
            top: 20px;
            left: 20px;
        }
        .btn-print {
            background-color: #4f46e5;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            font-family: 'Poppins', sans-serif;
        }
        .btn-print:hover { background-color: #4338ca; }

        @media print {
            body { 
                background: none; 
                margin: 0; 
                padding: 0; 
                display: block;
            }
            .page {
                box-shadow: none;
                width: auto;
                min-height: auto;
                padding: 0;
            }
            @page { 
                size: A4 landscape;
                margin: 20mm; 
            }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">Cetak Dokumen Ini</button>
    </div>

    <div class="page">
        <div class="kop-surat">
            <div class="kop-content">
                <img class="logo-kiri" src="<?= base_url('img/logo_mts.png') ?>" alt="Logo MTs" onerror="this.style.display='none'">
                <div class="kop-teks">
                    <h2>KEMENTERIAN AGAMA REPUBLIK INDONESIA</h2>
                    <h1>MTS ISLAMIYAH CIPUTAT</h1>
                    <p>Jl. Ki Hajar Dewantara No. 123, Ciputat, Tangerang Selatan</p>
                    <p>Email: info@mtsislamiyah.sch.id | Telp: (021) 1234567</p>
                </div>
            </div>
        </div>

    <div class="judul-laporan">Laporan Sirkulasi Peminjaman Perpustakaan</div>
    
    <div class="periode">
        Periode: 
        <?php if(!empty($tgl_mulai) && !empty($tgl_selesai)): ?>
            <?= date('d F Y', strtotime($tgl_mulai)) ?> s/d <?= date('d F Y', strtotime($tgl_selesai)) ?>
        <?php else: ?>
            Keseluruhan
        <?php endif; ?>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Tgl Pinjam</th>
                <th>Tgl Kembali</th>
                <th>Nama Siswa (Kelas)</th>
                <th>Judul Buku</th>
                <th>Status</th>
                <th>Denda</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                $total_denda = 0;
                if(empty($laporan)): 
            ?>
                <tr>
                    <td colspan="7" style="text-align: center; padding: 20px;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            <?php else: ?>
                <?php foreach($laporan as $index => $p): 
                    $total_denda += $p['denda'];
                ?>
                <tr>
                    <td style="text-align: center;"><?= $index + 1 ?></td>
                    <td style="text-align: center;"><?= (!empty($p['tgl_pinjam'])) ? date('d-m-Y', strtotime($p['tgl_pinjam'])) : '-' ?></td>
                    <td style="text-align: center;"><?= (!empty($p['tgl_realisasi'])) ? date('d-m-Y', strtotime($p['tgl_realisasi'])) : '-' ?></td>
                    <td><?= htmlspecialchars($p['nama_siswa']) ?> (<?= htmlspecialchars($p['kelas']) ?>)</td>
                    <td><?= htmlspecialchars($p['judul_buku']) ?></td>
                    <td style="text-align: center;"><?= htmlspecialchars($p['status']) ?></td>
                    <td style="text-align: right;">Rp <?= number_format($p['denda'], 0, ',', '.') ?></td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
        <?php if(!empty($laporan)): ?>
        <tfoot>
            <tr>
                <td colspan="6" style="text-align: right; font-weight: bold;">TOTAL DENDA TERKUMPUL</td>
                <td style="text-align: right; font-weight: bold;">Rp <?= number_format($total_denda, 0, ',', '.') ?></td>
            </tr>
        </tfoot>
        <?php endif; ?>
    </table>

    <div class="ttd-area">
        <div class="ttd-box">
            <p>Ciputat, <?= date('d F Y') ?></p>
            <p>Kepala Madrasah,</p>
            <div class="ttd-nama">Aep Saepullah, S.Pd</div>
            <p>NIP. 19800101 200501 1 001</p>
        </div>
        <div style="clear: both;"></div>
    </div>
    </div> <!-- End .page -->

    <!-- Script auto-print (optional) -->
    <script>
        // window.onload = function() { window.print(); }
    </script>
</body>
</html>
