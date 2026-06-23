<?php $data['title'] = 'Kelola Booking — Admin'; ?>
<?php require 'views/components/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-card-checklist text-success"></i> Kelola Booking</h4>
    <a href="index.php?action=admin_dashboard" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success text-white">
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Lapangan</th>
                    <th>Tanggal & Jam</th>
                    <th>Total</th>
                    <th>Bukti Bayar</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['bookings'])): ?>
                <tr><td colspan="8" class="text-center text-muted py-4">Belum ada booking.</td></tr>
                <?php else: ?>
                <?php foreach ($data['bookings'] as $i => $b): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <strong><?= htmlspecialchars($b['username']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($b['email']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($b['nama_lapangan']) ?></td>
                    <td>
                        <?= date('d M Y', strtotime($b['tanggal'])) ?><br>
                        <small><?= $b['jam_mulai'] ?> – <?= $b['jam_selesai'] ?></small>
                    </td>
                    <td class="fw-semibold">Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($b['bukti_pembayaran']): ?>
                        <a href="public/uploads/<?= htmlspecialchars($b['bukti_pembayaran']) ?>"
                           target="_blank" class="btn btn-sm btn-outline-info">
                            <i class="bi bi-image"></i> Lihat
                        </a>
                        <?php else: ?>
                        <span class="text-muted small">Belum upload</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php $badges = ['pending'=>'warning text-dark','disetujui'=>'success','ditolak'=>'danger','selesai'=>'info']; ?>
                        <span class="badge bg-<?= $badges[$b['status']] ?? 'secondary' ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                    <td>
                        <?php if ($b['status'] === 'pending'): ?>
                        <a href="index.php?action=admin_booking_approve&id=<?= $b['id'] ?>"
                           class="btn btn-sm btn-success me-1"
                           onclick="return confirm('Setujui booking ini?')">
                            <i class="bi bi-check-lg"></i>
                        </a>
                        <a href="index.php?action=admin_booking_reject&id=<?= $b['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Tolak booking ini?')">
                            <i class="bi bi-x-lg"></i>
                        </a>
                        <?php elseif ($b['status'] === 'disetujui'): ?>
                        <a href="index.php?action=admin_booking_approve&id=<?= $b['id'] ?>"
                           class="btn btn-sm btn-info"
                           onclick="return confirm('Tandai sebagai selesai?')">
                            <i class="bi bi-flag-fill"></i> Selesai
                        </a>
                        <?php else: ?>
                        <span class="text-muted small">—</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
