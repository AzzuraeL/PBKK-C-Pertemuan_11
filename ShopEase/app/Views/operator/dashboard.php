<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <span class="badge text-bg-primary-subtle text-primary border border-primary-subtle mb-2">Role: Operator</span>
                <h1 class="h2 fw-bold mb-1">Dashboard Operator ShopEase</h1>
                <p class="text-muted mb-0">
                    Halo, <strong><?= esc($currentUser['name'] ?? 'Operator') ?></strong> (<?= esc($currentUser['email'] ?? '') ?>). Pantau kesiapan stok etalase harian.
                </p>
            </div>
            <div class="d-flex gap-2">
                <a href="<?= site_url('katalog') ?>" class="btn btn-se-outline">Buka Katalog</a>
                <a href="<?= site_url('akun') ?>" class="btn btn-outline-secondary">Profil Saya</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Total Produk Aktif</div>
                        <div class="h3 fw-bold mb-0"><?= esc($totalProducts) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Perlu Pantauan Stok (&le; 15)</div>
                        <div class="h3 fw-bold text-warning mb-0"><?= esc(count($lowStockProducts)) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border rounded-4 h-100 shadow-sm">
                    <div class="card-body">
                        <div class="small text-muted mb-1">Total Pelanggan Terdaftar</div>
                        <div class="h3 fw-bold text-success mb-0"><?= esc($roleCounts['customer']) ?></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border rounded-4 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 fw-bold mb-0">Antrean Pantauan Stok Produk</h2>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Produk</th>
                            <th>Kategori</th>
                            <th>Stok Tersisa</th>
                            <th>Terjual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lowStockProducts as $product): ?>
                            <tr>
                                <td class="fw-semibold"><?= esc($product['name']) ?></td>
                                <td><?= esc($product['category_name']) ?></td>
                                <td><span class="badge text-bg-warning"><?= esc($product['stock']) ?> unit</span></td>
                                <td><?= esc($product['sold']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
