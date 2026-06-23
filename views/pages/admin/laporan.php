<?php $data['title'] = 'Laporan Pendapatan — Admin'; ?>
<?php require 'views/components/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-bar-chart text-success"></i> Laporan Pendapatan</h4>
    <a href="index.php?action=admin_dashboard" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Dashboard
    </a>
</div>

<!-- Filter -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="d-flex gap-2 align-items-center">
            <input type="hidden" name="action" value="admin_laporan">
            <label class="fw-semibold mb-0">Filter:</label>
            <?php foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan'] as $val => $label): ?>
            <button type="submit" name="filter" value="<?= $val ?>"
                    class="btn btn-<?= $data['filter'] === $val ? 'success' : 'outline-success' ?> btn-sm">
                <?= $label ?>
            </button>
            <?php endforeach; ?>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th>Periode</th>
                    <th>Jumlah Booking</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['laporan'])): ?>
                <tr><td colspan="3" class="text-center text-muted py-4">Belum ada data pendapatan.</td></tr>
                <?php else: ?>
                <?php
                $grandTotal = 0;
                foreach ($data['laporan'] as $row):
                    $grandTotal += $row['total_pendapatan'];
                ?>
                <tr>
                    <td class="fw-semibold"><?= htmlspecialchars($row['periode']) ?></td>
                    <td>
                        <span class="badge bg-success"><?= $row['total_booking'] ?></span> booking
                    </td>
                    <td class="fw-bold text-success">
                        Rp <?= number_format($row['total_pendapatan'], 0, ',', '.') ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                <tr class="table-success fw-bold">
                    <td colspan="2">Grand Total</td>
                    <td>Rp <?= number_format($grandTotal, 0, ',', '.') ?></td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
