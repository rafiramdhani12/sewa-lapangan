<?php
$isEdit = isset($data['lapangan']) && $data['lapangan'];
$data['title'] = ($isEdit ? 'Edit' : 'Tambah') . ' Lapangan — Admin';
$action = $isEdit ? 'admin_lapangan_edit' : 'admin_lapangan_create';
?>
<?php require 'views/components/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow border-0">
            <div class="card-header bg-success text-white fw-semibold">
                <i class="bi bi-<?= $isEdit ? 'pencil' : 'plus-lg' ?>"></i>
                <?= $isEdit ? 'Edit' : 'Tambah' ?> Lapangan
            </div>
            <div class="card-body p-4">
                <form method="POST" action="index.php?action=<?= $action ?>">
                    <?php if ($isEdit): ?>
                    <input type="hidden" name="id" value="<?= $data['lapangan']['id'] ?>">
                    <?php endif; ?>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lapangan</label>
                        <input type="text" name="nama_lapangan" class="form-control"
                               value="<?= htmlspecialchars($data['lapangan']['nama_lapangan'] ?? '') ?>"
                               placeholder="cth: Lapangan A" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tipe Lapangan</label>
                        <select name="tipe_lapangan" class="form-select" required>
                            <option value="">-- Pilih Tipe --</option>
                            <?php
                            $tipes = ['Rumput Sintetis', 'Vinyl', 'Parket', 'Semen'];
                            foreach ($tipes as $t):
                                $selected = (isset($data['lapangan']['tipe_lapangan']) && $data['lapangan']['tipe_lapangan'] === $t) ? 'selected' : '';
                            ?>
                            <option value="<?= $t ?>" <?= $selected ?>><?= $t ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Harga per Jam (Rp)</label>
                        <input type="number" name="harga_per_jam" class="form-control"
                               value="<?= htmlspecialchars($data['lapangan']['harga_per_jam'] ?? '') ?>"
                               placeholder="cth: 100000" min="0" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Deskripsi</label>
                        <textarea name="deskripsi" class="form-control" rows="3"
                                  placeholder="Deskripsi singkat lapangan..."><?= htmlspecialchars($data['lapangan']['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success fw-semibold">
                            <i class="bi bi-save"></i> <?= $isEdit ? 'Simpan Perubahan' : 'Tambah Lapangan' ?>
                        </button>
                        <a href="index.php?action=admin_lapangan" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
