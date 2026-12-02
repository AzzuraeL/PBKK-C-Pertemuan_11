<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="badge text-bg-success-subtle text-success border border-success-subtle mb-2">Role: Administrator</span>
                <h1 class="h2 fw-bold mb-1">Dashboard Admin ShopEase</h1>
                <p class="text-muted mb-0">
                    Selamat datang, <strong><?= esc($currentUser['name'] ?? 'Admin') ?></strong> (<?= esc($currentUser['email'] ?? '') ?>).
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('/') ?>" class="btn btn-se-outline">Lihat Etalase</a>
                <a href="<?= site_url('akun') ?>" class="btn btn-outline-secondary">Profil Saya</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-6 col-lg-3">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Total Pengguna</div>
                        <div class="h3 fw-bold mb-0"><?= esc($roleCounts['total']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Akun Customer</div>
                        <div class="h3 fw-bold text-success mb-0"><?= esc($roleCounts['customer']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Akun Operator &amp; Admin</div>
                        <div class="h3 fw-bold text-primary mb-0"><?= esc($roleCounts['operator'] + $roleCounts['admin']) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-lg-3">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Produk &amp; Kategori Aktif</div>
                        <div class="h3 fw-bold mb-0"><?= esc($totalProducts) ?> / <?= esc($totalCategories) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border rounded-4 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h2 class="h5 fw-bold mb-0">Daftar Pengguna Terdaftar (db_shopease.users)</h2>
                <span class="small text-muted">Password tersimpan sebagai hash terenkripsi</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Telepon</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user): ?>
                            <?php
                            $badgeClass = match ($user['role']) {
                                'admin'    => 'text-bg-danger',
                                'operator' => 'text-bg-primary',
                                default    => 'text-bg-success',
                            };
                            ?>
                            <tr>
                                <td>#<?= esc($user['id_user']) ?></td>
                                <td class="fw-semibold"><?= esc($user['name']) ?></td>
                                <td><?= esc($user['email']) ?></td>
                                <td><span class="badge <?= $badgeClass ?> text-uppercase"><?= esc($user['role']) ?></span></td>
                                <td><?= esc($user['phone'] ?: '-') ?></td>
                                <td class="small text-muted"><?= esc($user['created_at'] ?: '-') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
