<?php $data['title'] = 'Daftar Lapangan — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-grid-fill text-success"></i> Daftar Lapangan</h4>
</div>

<div class="row g-4">
    <?php if (empty($data['lapangan'])): ?>
        <div class="col-12">
            <div class="alert alert-info">Belum ada lapangan terdaftar.</div>
        </div>
    <?php else: ?>
        <?php foreach ($data['lapangan'] as $lap): ?>
        <div class="col-md-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <h5 class="card-title fw-bold mb-0"><?= htmlspecialchars($lap['nama_lapangan']) ?></h5>
                        <span class="badge bg-success"><?= htmlspecialchars($lap['tipe_lapangan']) ?></span>
                    </div>
                    <p class="text-muted small"><?= htmlspecialchars($lap['deskripsi'] ?? 'Tidak ada deskripsi.') ?></p>
                    <p class="fw-bold text-success fs-5">
                        Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?> / jam
                    </p>
                    <?php if (isLoggedIn()): ?>
                    <a href="index.php?action=booking&lapangan_id=<?= $lap['id'] ?>"
                       class="btn btn-success w-100">
                        <i class="bi bi-calendar-plus"></i> Pesan
                    </a>
                    <?php else: ?>
                    <a href="index.php?action=login" class="btn btn-outline-success w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Login untuk Booking
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require 'views/components/footer.php'; ?>
