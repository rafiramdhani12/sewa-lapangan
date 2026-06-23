<?php $data['title'] = 'Beranda — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<!-- Hero -->
<div class="p-5 mb-4 bg-success text-white rounded-3 shadow">
    <div class="container-fluid py-3">
        <h1 class="display-5 fw-bold"><i class="bi bi-dribbble"></i> FutsalApp</h1>
        <p class="col-md-8 fs-4">Pesan lapangan futsal favoritmu kapan saja, di mana saja. Cek ketersediaan jadwal secara real-time!</p>
        <a href="index.php?action=booking" class="btn btn-light btn-lg me-2">
            <i class="bi bi-calendar-check"></i> Booking Sekarang
        </a>
        <a href="index.php?action=lapangan" class="btn btn-outline-light btn-lg">
            <i class="bi bi-grid"></i> Lihat Lapangan
        </a>
    </div>
</div>

<!-- Lapangan Tersedia -->
<h4 class="mb-3"><i class="bi bi-grid-fill text-success"></i> Lapangan Tersedia</h4>
<div class="row g-4">
    <?php if (empty($data['lapangan'])): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada lapangan yang tersedia.</div>
        </div>
    <?php else: ?>
        <?php foreach ($data['lapangan'] as $lap): ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-geo-alt-fill text-success"></i>
                            <?= htmlspecialchars($lap['nama_lapangan']) ?>
                        </h5>
                        <span class="badge bg-success"><?= htmlspecialchars($lap['tipe_lapangan']) ?></span>
                    </div>
                    <p class="text-muted small"><?= htmlspecialchars($lap['deskripsi'] ?? '-') ?></p>
                    <p class="fw-bold text-success fs-5 mb-3">
                        Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?> / jam
                    </p>
                    <a href="index.php?action=booking&lapangan_id=<?= $lap['id'] ?>"
                       class="btn btn-success w-100">
                        <i class="bi bi-calendar-plus"></i> Pesan Lapangan Ini
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require 'views/components/footer.php'; ?>
