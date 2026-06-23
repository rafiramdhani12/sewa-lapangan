<?php $data['title'] = 'Cek Ketersediaan — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<h4 class="fw-bold mb-4"><i class="bi bi-calendar-week text-success"></i> Cek Ketersediaan Lapangan</h4>

<!-- Filter Form -->
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="index.php" class="row g-3 align-items-end">
            <input type="hidden" name="action" value="booking">
            <div class="col-md-4">
                <label class="form-label fw-semibold">Pilih Lapangan</label>
                <select name="lapangan_id" class="form-select" required>
                    <option value="">-- Pilih Lapangan --</option>
                    <?php foreach ($data['lapangan'] as $lap): ?>
                    <option value="<?= $lap['id'] ?>"
                        <?= (isset($data['selected_lapangan']) && $data['selected_lapangan']['id'] == $lap['id']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($lap['nama_lapangan']) ?> — Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?>/jam
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" class="form-control"
                       value="<?= htmlspecialchars($data['selected_tanggal'] ?? '') ?>"
                       min="<?= date('Y-m-d') ?>" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-success w-100">
                    <i class="bi bi-search"></i> Cek Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Slot Jadwal -->
<?php if (isset($data['selected_lapangan'])): ?>
<div class="card shadow-sm border-0">
    <div class="card-header bg-success text-white fw-semibold">
        Jadwal Lapangan: <?= htmlspecialchars($data['selected_lapangan']['nama_lapangan']) ?>
        — <?= date('d M Y', strtotime($data['selected_tanggal'])) ?>
    </div>
    <div class="card-body">
        <?php
        // Generate slot jam 07:00 - 23:00 per 1 jam
        $slots = [];
        for ($h = 7; $h < 23; $h++) {
            $start = sprintf('%02d:00', $h);
            $end   = sprintf('%02d:00', $h + 1);
            $taken = false;
            foreach ($data['booked_slots'] as $booked) {
                if ($booked['jam_mulai'] <= $start && $booked['jam_selesai'] >= $end) {
                    $taken = true;
                    break;
                }
            }
            $slots[] = ['start' => $start, 'end' => $end, 'taken' => $taken];
        }
        ?>
        <div class="row g-2">
            <?php foreach ($slots as $slot): ?>
            <div class="col-6 col-md-3 col-lg-2">
                <?php if ($slot['taken']): ?>
                <div class="btn btn-danger w-100 disabled py-2">
                    <i class="bi bi-lock-fill"></i><br>
                    <small><?= $slot['start'] ?> - <?= $slot['end'] ?></small>
                </div>
                <?php else: ?>
                <a href="index.php?action=booking_create&lapangan_id=<?= $data['selected_lapangan']['id'] ?>&tanggal=<?= $data['selected_tanggal'] ?>&jam_mulai=<?= $slot['start'] ?>&jam_selesai=<?= $slot['end'] ?>"
                   class="btn btn-outline-success w-100 py-2">
                    <i class="bi bi-check-circle"></i><br>
                    <small><?= $slot['start'] ?> - <?= $slot['end'] ?></small>
                </a>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-3 d-flex gap-3">
            <span><span class="badge bg-success">■</span> Tersedia</span>
            <span><span class="badge bg-danger">■</span> Sudah Dipesan</span>
        </div>
    </div>
</div>
<?php endif; ?>

<?php require 'views/components/footer.php'; ?>
