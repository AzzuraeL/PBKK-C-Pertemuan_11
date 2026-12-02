<?php

use App\Libraries\StorefrontCatalog;

/** @var array<string, mixed> $product */
/** @var list<array<string, mixed>> $relatedProducts */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-4 py-lg-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb small">
                <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-decoration-none text-success">Beranda</a></li>
                <li class="breadcrumb-item"><a href="<?= site_url('kategori/' . $product['category_slug']) ?>" class="text-decoration-none text-success"><?= esc($product['category_name']) ?></a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= esc($product['name']) ?></li>
            </ol>
        </nav>

        <div class="bg-white border rounded-4 p-4 p-lg-5 mb-5">
            <div class="row g-4 g-lg-5 align-items-center">
                <div class="col-lg-6">
                    <div class="bg-light rounded-4 overflow-hidden border">
                        <img src="<?= base_url($product['image']) ?>" alt="<?= esc($product['name']) ?>" class="img-fluid w-100" style="aspect-ratio: 4/3; object-fit: cover;">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                        <a href="<?= site_url('kategori/' . $product['category_slug']) ?>" class="badge text-bg-success-subtle text-success border border-success-subtle text-decoration-none px-3 py-2">
                            <?= esc($product['category_name']) ?>
                        </a>
                        <?php if (! empty($product['badge'])): ?>
                            <span class="badge text-bg-dark px-3 py-2"><?= esc($product['badge']) ?></span>
                        <?php endif; ?>
                    </div>

                    <h1 class="h2 fw-bold mb-2"><?= esc($product['name']) ?></h1>

                    <div class="d-flex align-items-center gap-3 small text-muted mb-3">
                        <span>★ <?= esc(number_format((float) $product['rating'], 1)) ?> Penilaian</span>
                        <span>·</span>
                        <span>Terjual <?= esc($product['sold']) ?> unit</span>
                        <span>·</span>
                        <span class="text-success fw-semibold">Stok: <?= esc($product['stock']) ?></span>
                    </div>

                    <div class="p-3 rounded-3 bg-light border mb-4">
                        <div class="d-flex align-items-baseline gap-2">
                            <span class="fs-2 fw-bold text-success"><?= esc(StorefrontCatalog::formatRupiah($product['price'])) ?></span>
                            <?php if (! empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
                                <span class="se-price-old fs-6"><?= esc(StorefrontCatalog::formatRupiah($product['original_price'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">Harga snapshot terkunci di server saat transaksi checkout dibuat.</small>
                    </div>

                    <p class="text-muted mb-4"><?= esc($product['description']) ?></p>

                    <form action="<?= site_url('keranjang/tambah') ?>" method="post" class="d-flex flex-wrap align-items-end gap-3">
                        <?= csrf_field() ?>
                        <input type="hidden" name="slug" value="<?= esc($product['slug']) ?>">

                        <div data-qty-stepper>
                            <label for="detail-qty" class="form-label small fw-semibold">Kuantitas</label>
                            <div class="input-group" style="width: 145px;">
                                <button class="btn btn-outline-secondary" type="button" data-qty-minus aria-label="Kurangi jumlah">-</button>
                                <input id="detail-qty" type="number" name="quantity" class="form-control text-center" value="1" min="1" max="<?= esc($product['stock']) ?>" required>
                                <button class="btn btn-outline-secondary" type="button" data-qty-plus aria-label="Tambah jumlah">+</button>
                            </div>
                        </div>

                        <div class="flex-grow-1 d-grid">
                            <button type="submit" class="btn btn-se-primary btn-lg" <?= (int) $product['stock'] < 1 ? 'disabled' : '' ?>>
                                Tambah ke Keranjang
                            </button>
                        </div>
                    </form>

                    <div class="mt-4 pt-3 border-top small text-muted">
                        Catatan PRD: Checkout akhir memerlukan akun pelanggan terautentikasi (BR-001).
                    </div>
                </div>
            </div>
        </div>

        <?php if (! empty($relatedProducts)): ?>
            <div>
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h4 fw-bold mb-0">Produk Terkait Lainnya</h2>
                    <a href="<?= site_url('katalog') ?>" class="btn btn-se-outline btn-sm">Lihat Semua</a>
                </div>
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
                    <?php foreach ($relatedProducts as $related): ?>
                        <?= view('frontend/_partials/product_card', ['product' => $related]) ?>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
