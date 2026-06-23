<?php $data['title'] = 'Register — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1"><i class="bi bi-person-plus text-success"></i> Daftar Akun</h4>
                <p class="text-muted small mb-4">Buat akun baru untuk mulai booking lapangan</p>
                <form method="POST" action="index.php?action=register">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control"
                               placeholder="username kamu" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="email@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="min. 8 karakter" required minlength="8">
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="confirm_password" class="form-control"
                               placeholder="ulangi password" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-person-check"></i> Daftar Sekarang
                    </button>
                </form>
                <hr>
                <p class="text-center mb-0 small">
                    Sudah punya akun?
                    <a href="index.php?action=login" class="text-success fw-semibold">Login di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
