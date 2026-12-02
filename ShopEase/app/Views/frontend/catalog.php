<?php
/** @var list<array<string, mixed>> $categories */
/** @var list<array<string, mixed>> $products */
/** @var array<string, mixed>|null $activeCategory */
/** @var string $selectedCategory */
/** @var string $keyword */
/** @var string $sort */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-4 bg-white border-bottom">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-2">
            <ol class="breadcrumb small mb-0">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none text-success">Beranda</a></li>
                <li class="breadcrumb-item active" aria-current="page">
                    <?= $activeCategory !== null ? esc($activeCategory['name']) : 'Katalog Produk' ?>
                </li>
            </ol>
        </nav>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <h1 class="h3 fw-bold mb-1">
                    <?= $activeCategory !== null ? esc($activeCategory['name']) : 'Katalog Produk ShopEase' ?>
                </h1>
                <p class="text-muted small mb-0">
                    <?= $activeCategory !== null ? esc($activeCategory['description']) : 'Cari produk aktif, saring kategori, dan urutkan harga sesuai kebutuhan Anda.' ?>
                </p>
            </div>
            <span class="badge text-bg-light border text-dark px-3 py-2">
                Menampilkan <?= esc(count($products)) ?> produk aktif
            </span>
        </div>
    </div>
</section>

<section class="py-4 py-lg-5">
    <div class="container">
        <form action="<?= site_url('katalog') ?>" method="get" class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label for="catalog-q" class="form-label small fw-semibold">Kata Kunci Produk</label>
                        <input id="catalog-q" type="search" name="q" value="<?= esc($keyword) ?>" class="form-control" placeholder="Contoh: Headphone, Kopi, Ransel...">
                    </div>
                    <div class="col-md-3">
                        <label for="catalog-cat" class="form-label small fw-semibold">Kategori</label>
                        <select id="catalog-cat" name="kategori" class="form-select">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= esc($category['slug']) ?>" <?= $selectedCategory === $category['slug'] ? 'selected' : '' ?>>
                                    <?= esc($category['name']) ?> (<?= esc($category['product_count']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="catalog-sort" class="form-label small fw-semibold">Urutkan</label>
                        <select id="catalog-sort" name="sort" class="form-select">
                            <option value="" <?= $sort === '' ? 'selected' : '' ?>>Terbaru</option>
                            <option value="terlaris" <?= $sort === 'terlaris' ? 'selected' : '' ?>>Terlaris</option>
                            <option value="termurah" <?= $sort === 'termurah' ? 'selected' : '' ?>>Harga Termurah</option>
                            <option value="termahal" <?= $sort === 'termahal' ? 'selected' : '' ?>>Harga Termahal</option>
                        </select>
                    </div>
                    <div class="col-md-2 d-grid">
                        <button type="submit" class="btn btn-se-primary">Terapkan</button>
                    </div>
                </div>
            </div>
        </form>

        <?php if (empty($products)): ?>
            <div class="bg-white border rounded-4 p-5 text-center">
                <h2 class="h5 fw-bold mb-2">Produk Tidak Ditemukan</h2>
                <p class="text-muted mb-3">Tidak ada produk aktif yang cocok dengan pencarian atau kategori yang dipilih.</p>
                <a href="<?= site_url('katalog') ?>" class="btn btn-se-outline">Reset Filter</a>
            </div>
        <?php else: ?>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                <?php foreach ($products as $product): ?>
                    <?= view('frontend/_partials/product_card', ['product' => $product]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
