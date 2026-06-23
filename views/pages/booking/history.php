<?php $data['title'] = 'Riwayat Booking — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<h4 class="fw-bold mb-4"><i class="bi bi-clock-history text-success"></i> Riwayat Pemesanan</h4>

<?php if (empty($data['history'])): ?>
    <div class="alert alert-info">
        Kamu belum punya booking. <a href="index.php?action=booking">Booking sekarang!</a>
    </div>
<?php else: ?>
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Lapangan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Total</th>
                    <th>Bukti</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['history'] as $i => $b): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td>
                        <strong><?= htmlspecialchars($b['nama_lapangan']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($b['tipe_lapangan']) ?></small>
                    </td>
                    <td><?= date('d M Y', strtotime($b['tanggal'])) ?></td>
                    <td><?= $b['jam_mulai'] ?> – <?= $b['jam_selesai'] ?></td>
                    <td class="fw-semibold text-success">Rp <?= number_format($b['total_harga'], 0, ',', '.') ?></td>
                    <td>
                        <?php if ($b['bukti_pembayaran']): ?>
                            <a href="public/uploads/<?= htmlspecialchars($b['bukti_pembayaran']) ?>"
                               target="_blank" class="btn btn-sm btn-outline-info">
                                <i class="bi bi-image"></i> Lihat
                            </a>
                        <?php else: ?>
                            <a href="index.php?action=booking_upload&id=<?= $b['id'] ?>"
                               class="btn btn-sm btn-warning">
                                <i class="bi bi-upload"></i> Upload
                            </a>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php
                        $badges = [
                            'pending'   => 'warning text-dark',
                            'disetujui' => 'success',
                            'ditolak'   => 'danger',
                            'selesai'   => 'info',
                        ];
                        $badge = $badges[$b['status']] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $badge ?>">
                            <?= ucfirst($b['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require 'views/components/footer.php'; ?>
