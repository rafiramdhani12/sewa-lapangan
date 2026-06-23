<?php $data['title'] = 'Konfirmasi Booking — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white fw-semibold">
                <i class="bi bi-calendar-check"></i> Konfirmasi Booking
            </div>
            <div class="card-body p-4">
                <!-- Detail Booking -->
                <div class="table-responsive mb-4">
                    <table class="table table-borderless">
                        <tr>
                            <td class="text-muted">Lapangan</td>
                            <td class="fw-semibold"><?= htmlspecialchars($data['lapangan']['nama_lapangan']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tipe</td>
                            <td><?= htmlspecialchars($data['lapangan']['tipe_lapangan']) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Tanggal</td>
                            <td><?= date('d M Y', strtotime($data['tanggal'])) ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Jam</td>
                            <td><?= $data['jam_mulai'] ?> – <?= $data['jam_selesai'] ?></td>
                        </tr>
                        <tr>
                            <td class="text-muted">Harga/Jam</td>
                            <td>Rp <?= number_format($data['lapangan']['harga_per_jam'], 0, ',', '.') ?></td>
                        </tr>
                        <tr class="table-success">
                            <td class="fw-bold">Total Harga</td>
                            <td class="fw-bold text-success fs-5">
                                <?php
                                $start  = new DateTime($data['jam_mulai']);
                                $end    = new DateTime($data['jam_selesai']);
                                $durasi = ($end->getTimestamp() - $start->getTimestamp()) / 3600;
                                $total  = $durasi * $data['lapangan']['harga_per_jam'];
                                echo 'Rp ' . number_format($total, 0, ',', '.');
                                ?>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Form Submit -->
                <form method="POST" action="index.php?action=booking_create">
                    <input type="hidden" name="lapangan_id" value="<?= $data['lapangan']['id'] ?>">
                    <input type="hidden" name="tanggal"     value="<?= $data['tanggal'] ?>">
                    <input type="hidden" name="jam_mulai"   value="<?= $data['jam_mulai'] ?>">
                    <input type="hidden" name="jam_selesai" value="<?= $data['jam_selesai'] ?>">

                    <div class="alert alert-info small">
                        <i class="bi bi-info-circle-fill"></i>
                        Setelah booking dikonfirmasi, kamu perlu mengunggah <strong>bukti transfer</strong> ke rekening kami.
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success btn-lg fw-semibold">
                            <i class="bi bi-check-circle-fill"></i> Konfirmasi Booking
                        </button>
                        <a href="index.php?action=booking" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
