<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card shadow-sm border rounded-4 overflow-hidden">
                    <div class="card-header bg-success text-white text-center p-4 border-0">
                        <h1 class="h3 fw-bold mb-1">ShopEase</h1>
                        <p class="mb-0 small opacity-75">Registrasi Akun Baru</p>
                    </div>
                    <div class="card-body p-4 p-md-5 bg-white">
                        <?php if (isset($validation)): ?>
                            <div class="alert alert-danger" role="alert">
                                <?= $validation->listErrors() ?>
                            </div>
                        <?php endif; ?>

                        <form action="<?= site_url('register') ?>" method="post">
                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label for="reg-name" class="form-label fw-semibold small">Nama Lengkap</label>
                                <input id="reg-name" type="text" name="name" class="form-control"
                                       value="<?= esc(set_value('name', old('name') ?? '')) ?>"
                                       placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label for="reg-email" class="form-label fw-semibold small">Email</label>
                                <input id="reg-email" type="email" name="email" class="form-control"
                                       value="<?= esc(set_value('email', old('email') ?? '')) ?>"
                                       placeholder="nama@email.com" required>
                            </div>

                            <div class="mb-3">
                                <label for="reg-phone" class="form-label fw-semibold small">Nomor Telepon</label>
                                <input id="reg-phone" type="text" name="phone" class="form-control"
                                       value="<?= esc(set_value('phone', old('phone') ?? '')) ?>"
                                       placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="mb-3">
                                <label for="reg-address" class="form-label fw-semibold small">Alamat</label>
                                <textarea id="reg-address" name="address" class="form-control"
                                          rows="2" placeholder="Masukkan alamat pengiriman"><?= esc(set_value('address', old('address') ?? '')) ?></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="reg-password" class="form-label fw-semibold small">Password</label>
                                <input id="reg-password" type="password" name="password" class="form-control"
                                       placeholder="Minimal 8 karakter" required>
                            </div>

                            <div class="mb-4">
                                <label for="reg-password-confirm" class="form-label fw-semibold small">Konfirmasi Password</label>
                                <input id="reg-password-confirm" type="password" name="password_confirm"
                                       class="form-control"
                                       placeholder="Ulangi password" required>
                            </div>

                            <button type="submit" class="btn btn-se-primary w-100 py-2">
                                Daftar Sekarang
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center small text-muted mb-0">
                            Sudah memiliki akun?
                            <a href="<?= site_url('login') ?>" class="text-success fw-semibold text-decoration-none">Login di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
