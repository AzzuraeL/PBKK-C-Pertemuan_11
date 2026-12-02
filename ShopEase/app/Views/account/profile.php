<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card border rounded-4 shadow-sm">
                    <div class="card-header bg-white py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h1 class="h4 fw-bold mb-0">Profil &amp; Session Akun</h1>
                            <small class="text-muted">Informasi akun terautentikasi dari tabel users</small>
                        </div>
                        <span class="badge text-bg-success text-uppercase">Role: <?= esc($account['role'] ?? ($currentUser['role'] ?? 'customer')) ?></span>
                    </div>
                    <div class="card-body p-4">
                        <dl class="row mb-4">
                            <dt class="col-sm-4 text-muted">ID Pengguna</dt>
                            <dd class="col-sm-8 fw-semibold">#<?= esc($account['id_user'] ?? ($currentUser['id'] ?? '-')) ?></dd>

                            <dt class="col-sm-4 text-muted">Nama Lengkap</dt>
                            <dd class="col-sm-8 fw-semibold"><?= esc($account['name'] ?? ($currentUser['name'] ?? '-')) ?></dd>

                            <dt class="col-sm-4 text-muted">Email</dt>
                            <dd class="col-sm-8"><?= esc($account['email'] ?? ($currentUser['email'] ?? '-')) ?></dd>

                            <dt class="col-sm-4 text-muted">Nomor Telepon</dt>
                            <dd class="col-sm-8"><?= esc(($account['phone'] ?? '') !== '' ? $account['phone'] : '-') ?></dd>

                            <dt class="col-sm-4 text-muted">Alamat</dt>
                            <dd class="col-sm-8"><?= esc(($account['address'] ?? '') !== '' ? $account['address'] : '-') ?></dd>

                            <dt class="col-sm-4 text-muted">Waktu Registrasi</dt>
                            <dd class="col-sm-8 mb-0"><?= esc($account['created_at'] ?? '-') ?></dd>
                        </dl>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="<?= site_url('/') ?>" class="btn btn-se-primary">Kembali ke Beranda</a>
                            <a href="<?= site_url('katalog') ?>" class="btn btn-se-outline">Jelajahi Katalog</a>
                            <form action="<?= site_url('logout') ?>" method="post" class="d-inline ms-auto">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-outline-danger">Logout</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
