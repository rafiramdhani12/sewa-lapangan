<?php $data['title'] = 'Upload Bukti Bayar — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-warning text-dark fw-semibold">
                <i class="bi bi-upload"></i> Upload Bukti Pembayaran
            </div>
            <div class="card-body p-4">
                <?php if ($data['booking']): ?>
                <div class="alert alert-success small mb-4">
                    <i class="bi bi-check-circle-fill"></i>
                    Booking <strong>#<?= $data['booking']['id'] ?></strong> berhasil dibuat!
                    Silakan transfer ke rekening kami dan upload buktinya di bawah.
                </div>

                <div class="mb-4 p-3 bg-light rounded">
                    <p class="mb-1"><strong>Lapangan:</strong> <?= htmlspecialchars($data['booking']['nama_lapangan']) ?></p>
                    <p class="mb-1"><strong>Tanggal:</strong> <?= date('d M Y', strtotime($data['booking']['tanggal'])) ?></p>
                    <p class="mb-1"><strong>Jam:</strong> <?= $data['booking']['jam_mulai'] ?> – <?= $data['booking']['jam_selesai'] ?></p>
                    <p class="mb-0 fw-bold text-success">
                        Total: Rp <?= number_format($data['booking']['total_harga'], 0, ',', '.') ?>
                    </p>
                </div>

                <form method="POST" action="index.php?action=booking_upload" enctype="multipart/form-data">
                    <input type="hidden" name="booking_id" value="<?= $data['booking']['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">File Bukti Transfer</label>
                        <input type="file" name="bukti" class="form-control" accept=".jpg,.jpeg,.png" required>
                        <div class="form-text">Format: JPG/PNG, Maks. 2MB</div>
                    </div>
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-warning fw-semibold">
                            <i class="bi bi-upload"></i> Upload Sekarang
                        </button>
                        <a href="index.php?action=booking_history" class="btn btn-outline-secondary">
                            Upload Nanti (Lihat Riwayat)
                        </a>
                    </div>
                </form>
                <?php else: ?>
                <div class="alert alert-danger">Booking tidak ditemukan.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
