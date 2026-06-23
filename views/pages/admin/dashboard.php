<?php $data['title'] = 'Dashboard Admin — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-speedometer2 text-success"></i> Dashboard Admin</h4>
</div>

<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body text-center py-3">
                <i class="bi bi-calendar-check fs-2"></i>
                <h3 class="fw-bold mb-0"><?= $data['total_booking'] ?></h3>
                <small>Total Booking</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body text-center py-3">
                <i class="bi bi-hourglass-split fs-2"></i>
                <h3 class="fw-bold mb-0"><?= $data['total_pending'] ?></h3>
                <small>Menunggu Konfirmasi</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-info text-white">
            <div class="card-body text-center py-3">
                <i class="bi bi-grid fs-2"></i>
                <h3 class="fw-bold mb-0"><?= $data['total_lapangan'] ?></h3>
                <small>Total Lapangan</small>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body text-center py-3">
                <i class="bi bi-cash-coin fs-2"></i>
                <p class="fw-bold mb-0 fs-6">Rp <?= number_format($data['total_pendapatan'], 0, ',', '.') ?></p>
                <small>Total Pendapatan</small>
            </div>
        </div>
    </div>
</div>

<!-- Quick Links -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <a href="index.php?action=admin_bookings" class="btn btn-outline-success w-100 py-3">
            <i class="bi bi-card-checklist fs-4 d-block mb-1"></i> Kelola Booking
        </a>
    </div>
    <div class="col-md-3">
        <a href="index.php?action=admin_lapangan" class="btn btn-outline-info w-100 py-3">
            <i class="bi bi-grid fs-4 d-block mb-1"></i> Kelola Lapangan
        </a>
    </div>
    <div class="col-md-3">
        <a href="index.php?action=admin_laporan" class="btn btn-outline-primary w-100 py-3">
            <i class="bi bi-bar-chart fs-4 d-block mb-1"></i> Laporan
        </a>
    </div>
</div>

<!-- Recent Bookings -->
<div class="card shadow-sm border-0">
    <div class="card-header fw-semibold bg-light">
        <i class="bi bi-clock-history"></i> Booking Terbaru
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Customer</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['recent_bookings'] as $b): ?>
                <tr>
                    <td><?= htmlspecialchars($b['username']) ?></td>
                    <td><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                    <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                    <td>Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                    <td>
                        <?php $badges = ['pending'=>'warning text-dark','disetujui'=>'success','ditolak'=>'danger','selesai'=>'info']; ?>
                        <span class="badge bg-<?= $badges[$b['status']] ?? 'secondary' ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
