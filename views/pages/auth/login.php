<?php $data['title'] = 'Login — FutsalApp'; ?>
<?php require 'views/components/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0">
            <div class="card-body p-4">
                <h4 class="fw-bold mb-1"><i class="bi bi-box-arrow-in-right text-success"></i> Login</h4>
                <p class="text-muted small mb-4">Masuk ke akun FutsalApp kamu</p>
                <form method="POST" action="index.php?action=login">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control"
                               placeholder="email@example.com" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control"
                               placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>
                </form>
                <hr>
                <p class="text-center mb-0 small">
                    Belum punya akun?
                    <a href="index.php?action=register" class="text-success fw-semibold">Daftar di sini</a>
                </p>
            </div>
        </div>
    </div>
</div>

<?php require 'views/components/footer.php'; ?>
