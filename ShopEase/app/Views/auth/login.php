<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm border rounded-4 overflow-hidden">
                    <div class="card-header bg-success text-white text-center p-4 border-0">
                        <h1 class="h3 fw-bold mb-1">ShopEase</h1>
                        <p class="mb-0 small opacity-75">Login Pengguna</p>
                    </div>
                    <div class="card-body p-4 p-md-5 bg-white">
                        <?php if ($success = session()->getFlashdata('success')): ?>
                            <div class="alert alert-success" role="alert">
                                <?= esc($success) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($error = session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= esc($error) ?>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= $validation->listErrors() ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('login') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="login-email" class="form-label fw-semibold small">Email</label>
                                <input id="login-email" type="email" name="email" class="form-control"
                                       value="<?= esc(set_value('email', old('email') ?? '')) ?>"
                                       placeholder="Masukkan email" required>
                            </div>

                            <div class="mb-4">
                                <label for="login-password" class="form-label fw-semibold small">Password</label>
                                <input id="login-password" type="password" name="password"
                                       class="form-control"
                                       placeholder="Masukkan password" required>
                            </div>

                            <button type="submit" class="btn btn-se-primary w-100 py-2">
                                Login
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center small text-muted mb-0">
                            Belum memiliki akun?
                            <a href="<?= site_url('register') ?>" class="text-success fw-semibold text-decoration-none">Registrasi</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
