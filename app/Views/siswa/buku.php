<?= $this->extend('layout/main'); ?>

<?= $this->section('styles'); ?>
<style>
    .search-panel {
        background: #ffffff;
        border-radius: 18px;
        padding: 1.25rem 1.5rem;
        border: 1px solid rgba(226, 232, 240, 0.8);
        box-shadow: 0 4px 20px -4px rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
    }

    .search-input-group {
        position: relative;
        flex: 1;
        display: flex;
        align-items: center;
    }

    .search-input-group > i.input-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        font-size: 0.95rem;
        pointer-events: none;
    }

    .search-input-group input {
        width: 100%;
        padding: 0.65rem 3rem 0.65rem 2.6rem;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        color: #0f172a;
    }

    .search-input-group input:focus {
        outline: none;
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
    }

    .btn-voice-search {
        position: absolute;
        right: 8px;
        background: transparent;
        border: none;
        color: #64748b;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
    }

    .btn-voice-search:hover {
        color: #4f46e5;
        background: #eeebff;
    }

    .btn-voice-search.listening {
        color: white;
        background: #ef4444;
        animation: pulseVoice 1.5s infinite;
    }

    @keyframes pulseVoice {
        0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
        100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
    }

    .book-cover-box {
        width: 40px;
        height: 52px;
        border-radius: 8px;
        background: linear-gradient(135deg, #4f46e5 0%, #312e81 100%);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(79, 70, 229, 0.2);
    }

    .rak-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        padding: 0.3rem 0.7rem;
        font-size: 0.76rem;
        font-weight: 600;
    }
</style>
<?= $this->endSection(); ?>

<?= $this->section('content'); ?>
<!-- ── SEARCH BAR PANEL ── -->
<div class="search-panel">
    <form action="" method="get" id="searchForm" class="row g-2 align-items-center">
        <div class="col-lg-8 col-md-7">
            <div class="search-input-group">
                <i class="fas fa-search input-icon"></i>
                <input type="text" name="keyword" id="keywordInput" placeholder="Cari judul buku, nama penulis, atau kategori..." value="<?= esc($keyword ?? ''); ?>">
                <button type="button" id="btn-voice" title="Pencarian dengan Suara" class="btn-voice-search">
                    <i class="fas fa-microphone"></i>
                </button>
            </div>
        </div>
        <div class="col-lg-4 col-md-5 d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 w-100 fw-medium shadow-sm" style="background:#4f46e5; border-color:#4f46e5;">
                <i class="fas fa-search me-1.5"></i> Cari Buku
            </button>
            <?php if (!empty($keyword)): ?>
                <a href="<?= base_url('siswa/buku'); ?>" class="btn btn-light border px-3 py-2 rounded-3 text-secondary d-flex align-items-center">
                    <i class="fas fa-rotate-left me-1"></i> Reset
                </a>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- ── LIST OF BOOKS CARD ── -->
<div class="custom-card mb-4">
    <div class="custom-card-header">
        <div class="card-title-main">
            <i class="fas fa-book-bookmark text-primary"></i>
            <span>Daftar Koleksi Buku Perpustakaan</span>
            <span class="badge bg-light text-secondary border px-2 py-1 ms-1" style="font-size:0.75rem;">
                <?= count($daftar_buku); ?> Judul Ditemukan
            </span>
        </div>
        <?php if (!empty($keyword)): ?>
            <span class="text-muted small">
                Menampilkan hasil untuk: <strong>"<?= esc($keyword); ?>"</strong>
            </span>
        <?php endif; ?>
    </div>

    <div class="table-responsive">
        <table class="table mb-0 align-middle">
            <thead>
                <tr>
                    <th style="width: 45px;" class="text-center">No</th>
                    <th>Informasi Buku</th>
                    <th>Penulis</th>
                    <th>Lokasi Rak</th>
                    <th class="text-center">Stok</th>
                    <th>Status</th>
                    <th class="text-center" style="width: 170px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($daftar_buku)): ?>
                    <?php foreach ($daftar_buku as $index => $b): 
                        $isHot = ($index % 5 == 0);
                    ?>
                        <tr>
                            <td class="text-muted text-center" style="font-size:0.8rem;"><?= $index + 1; ?></td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="book-cover-box">
                                        <i class="fas fa-book"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight:700; color:#0f172a; line-height:1.3; font-size:0.92rem;">
                                            <?= esc($b['judul_buku']); ?>
                                        </div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <?php if (!empty($b['genre'])): ?>
                                                <span class="badge bg-light text-secondary border" style="font-size:0.7rem; font-weight:600;">
                                                    <?= esc($b['genre']); ?>
                                                </span>
                                            <?php endif; ?>
                                            <?php if ($isHot): ?>
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle" style="font-size:0.65rem; font-weight:700;">
                                                    <i class="fas fa-fire me-1"></i>POPULER
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="text-dark fw-medium"><?= esc($b['penulis'] ?: '-'); ?></span>
                            </td>
                            <td>
                                <span class="rak-pill">
                                    <i class="fas fa-layer-group text-primary"></i>
                                    <?= esc($b['nama_rak'] ?: 'Umum'); ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="fw-bold <?= $b['stok'] > 0 ? 'text-dark' : 'text-danger'; ?>">
                                    <?= (int)$b['stok']; ?>
                                </span>
                                <small class="text-muted">eks</small>
                            </td>
                            <td>
                                <?php if ($b['stok'] > 0): ?>
                                    <span class="badge-status badge-tersedia">
                                        <i class="fas fa-circle-check"></i> Tersedia
                                    </span>
                                <?php else: ?>
                                    <span class="badge-status badge-habis">
                                        <i class="fas fa-circle-xmark"></i> Habis
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center align-items-center gap-2">
                                    <button type="button" class="btn btn-sm btn-light border text-primary px-2.5 py-1 rounded-pill" onclick="showDetail(<?= (int)$b['id_buku']; ?>)" title="Detail Buku" style="font-size:0.78rem;">
                                        <i class="fas fa-info-circle me-1"></i> Detail
                                    </button>
                                    <?php if ($b['stok'] > 0): ?>
                                        <form action="<?= base_url('siswa/pinjam'); ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin mengajukan peminjaman buku: &quot;<?= esc($b['judul_buku']); ?>&quot;?')" class="m-0">
                                            <?= csrf_field(); ?>
                                            <input type="hidden" name="id_buku" value="<?= $b['id_buku']; ?>">
                                            <button type="submit" class="btn btn-sm btn-primary px-2.5 py-1 rounded-pill shadow-xs" style="background:#4f46e5; border-color:#4f46e5; font-size:0.78rem;">
                                                <i class="fas fa-hand-holding-heart me-1"></i> Pinjam
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-light border text-muted px-2.5 py-1 rounded-pill" disabled style="font-size:0.78rem;">
                                            <i class="fas fa-ban me-1"></i> Habis
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7">
                            <div class="empty-state">
                                <i class="fas fa-magnifying-glass d-block"></i>
                                <h6>Koleksi Buku Tidak Ditemukan</h6>
                                <p>Tidak ditemukan buku yang cocok dengan kata kunci pencarian Anda.</p>
                                <a href="<?= base_url('siswa/buku'); ?>" class="btn btn-sm btn-outline-primary mt-3 px-3 py-1.5 rounded-pill">
                                    <i class="fas fa-rotate-left me-1"></i> Tampilkan Semua Koleksi
                                </a>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ── MODAL DETAIL BUKU ── -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #312e81 100%); padding: 1.25rem 1.75rem;">
                <h5 class="modal-title fw-bold fs-6">
                    <i class="fas fa-book-open me-2 text-warning"></i>Detail Informasi Buku
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" style="background:#f8fafc;">
                <div class="text-center mb-3">
                    <div style="width:68px; height:68px; border-radius:18px; background:linear-gradient(135deg, #eeebff, #dbeafe); color:#4f46e5; display:flex; align-items:center; justify-content:center; margin:0 auto 0.85rem; font-size:1.75rem; box-shadow:0 8px 16px rgba(79, 70, 229, 0.15);">
                        <i class="fas fa-book"></i>
                    </div>
                    <h5 id="detJudul" class="fw-bold text-dark mb-1" style="font-size:1.15rem;">-</h5>
                    <div class="badge bg-light text-secondary border px-2.5 py-1">
                        <i class="fas fa-barcode me-1 text-primary"></i>ISBN: <span id="detIsbn">-</span>
                    </div>
                </div>

                <div class="bg-white rounded-3 p-3 border mb-3">
                    <table class="table table-sm table-borderless mb-0" style="font-size:0.85rem;">
                        <tr><td style="width: 120px;" class="text-muted"><i class="fas fa-user-pen me-2 text-primary"></i>Penulis</td><td id="detPenulis" class="fw-semibold text-dark">-</td></tr>
                        <tr><td class="text-muted"><i class="fas fa-building me-2 text-primary"></i>Penerbit</td><td id="detPenerbit" class="fw-semibold text-dark">-</td></tr>
                        <tr><td class="text-muted"><i class="fas fa-calendar-alt me-2 text-primary"></i>Tahun Terbit</td><td id="detTahun" class="fw-semibold text-dark">-</td></tr>
                        <tr><td class="text-muted"><i class="fas fa-tags me-2 text-primary"></i>Kategori/Genre</td><td id="detGenre" class="fw-semibold text-dark">-</td></tr>
                        <tr><td class="text-muted"><i class="fas fa-layer-group me-2 text-primary"></i>Lokasi Rak</td><td id="detRak" class="fw-semibold text-dark">-</td></tr>
                        <tr><td class="text-muted"><i class="fas fa-boxes-stacked me-2 text-primary"></i>Sisa Stok</td><td><span id="detStok" class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">-</span></td></tr>
                    </table>
                </div>

                <div>
                    <div class="text-muted mb-1 fw-semibold" style="font-size:0.8rem;">
                        <i class="fas fa-align-left me-1 text-primary"></i>Sinopsis / Deskripsi:
                    </div>
                    <div id="detSinopsis" class="p-3 bg-white rounded-3 border" style="font-size:0.84rem; color:#475569; min-height:80px; line-height:1.5;">
                        -
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white border-top px-4 py-2.5">
                <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

<?= $this->section('scripts'); ?>
<script>
    // Voice Search
    const btnVoice = document.getElementById('btn-voice');
    const keywordInput = document.getElementById('keywordInput');
    const searchForm = document.getElementById('searchForm');

    if ('webkitSpeechRecognition' in window) {
        const recognition = new webkitSpeechRecognition();
        recognition.continuous = false;
        recognition.interimResults = false;
        recognition.lang = 'id-ID';

        btnVoice.addEventListener('click', function() {
            recognition.start();
        });

        recognition.onstart = function() {
            btnVoice.classList.add('listening');
            btnVoice.innerHTML = '<i class="fas fa-microphone-alt"></i>';
            keywordInput.placeholder = "Mendengarkan suara Anda...";
        };

        recognition.onresult = function(event) {
            const transcript = event.results[0][0].transcript;
            keywordInput.value = transcript;
            searchForm.submit();
        };

        recognition.onerror = function(event) {
            console.error(event.error);
            stopListening();
            alert('Gagal mendengarkan suara. Pastikan izin mikrofon telah aktif.');
        };

        recognition.onend = function() {
            stopListening();
        };

        function stopListening() {
            btnVoice.classList.remove('listening');
            btnVoice.innerHTML = '<i class="fas fa-microphone"></i>';
            keywordInput.placeholder = "Cari judul buku, nama penulis, atau kategori...";
        }
    } else {
        btnVoice.style.display = 'none';
    }

    // Show Detail Modal
    function showDetail(id) {
        fetch('<?= base_url('buku/detail') ?>/' + id)
        .then(response => response.json())
        .then(data => {
            if (data.error) {
                alert(data.error);
                return;
            }
            document.getElementById('detJudul').innerText = data.judul_buku || '-';
            document.getElementById('detIsbn').innerText = data.isbn || '-';
            document.getElementById('detPenulis').innerText = data.penulis || '-';
            document.getElementById('detPenerbit').innerText = data.penerbit || '-';
            document.getElementById('detTahun').innerText = data.tahun_terbit || '-';
            document.getElementById('detGenre').innerText = data.genre || '-';
            document.getElementById('detRak').innerText = data.nama_rak + (data.lokasi_rak ? ' (' + data.lokasi_rak + ')' : '');
            document.getElementById('detStok').innerText = (data.stok || 0) + ' pcs';
            document.getElementById('detSinopsis').innerText = data.sinopsis || 'Tidak ada sinopsis tersedia untuk buku ini.';
            
            new bootstrap.Modal(document.getElementById('detailModal')).show();
        })
        .catch(err => {
            console.error(err);
            alert('Gagal memuat rincian data buku.');
        });
    }
</script>
<?= $this->endSection(); ?>
