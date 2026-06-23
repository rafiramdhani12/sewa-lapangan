<?php $data['title'] = 'Kelola Lapangan — Admin'; ?>
<?php require 'views/components/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0"><i class="bi bi-grid text-success"></i> Kelola Lapangan</h4>
    <a href="index.php?action=admin_lapangan_create" class="btn btn-success btn-sm">
        <i class="bi bi-plus-lg"></i> Tambah Lapangan
    </a>
</div>

<div class="card shadow-sm border-0">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Nama Lapangan</th>
                    <th>Tipe</th>
                    <th>Harga/Jam</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($data['lapangan'])): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada lapangan.</td></tr>
                <?php else: ?>
                <?php foreach ($data['lapangan'] as $i => $lap): ?>
                <tr>
                    <td><?= $i + 1 ?></td>
                    <td class="fw-semibold"><?= htmlspecialchars($lap['nama_lapangan']) ?></td>
                    <td><span class="badge bg-success"><?= htmlspecialchars($lap['tipe_lapangan']) ?></span></td>
                    <td>Rp <?= number_format($lap['harga_per_jam'], 0, ',', '.') ?></td>
                    <td class="text-muted small"><?= htmlspecialchars($lap['deskripsi'] ?? '-') ?></td>
                    <td>
                        <a href="index.php?action=admin_lapangan_edit&id=<?= $lap['id'] ?>"
                           class="btn btn-sm btn-warning me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="index.php?action=admin_lapangan_delete&id=<?= $lap['id'] ?>"
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Hapus lapangan ini?')">
                            <i class="bi bi-trash"></i>
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
