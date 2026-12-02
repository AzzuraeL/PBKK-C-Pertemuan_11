<?php

use App\Libraries\StorefrontCatalog;

/** @var array<string, mixed> $product */
?>
<div class="col" data-product-category="<?= esc($product['category_slug']) ?>">
    <article class="se-product-card h-100 d-flex flex-column">
        <a href="<?= site_url('produk/' . $product['slug']) ?>" class="se-product-thumb d-block text-decoration-none">
            <img src="<?= base_url($product['image']) ?>" alt="<?= esc($product['name']) ?>">
            <?php if (! empty($product['badge'])): ?>
                <span class="se-badge-promo"><?= esc($product['badge']) ?></span>
            <?php endif; ?>
        </a>

        <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-1 gap-2">
                <a href="<?= site_url('kategori/' . $product['category_slug']) ?>" class="text-decoration-none text-success fw-semibold small">
                    <?= esc($product['category_name']) ?>
                </a>
                <span class="small text-muted">★ <?= esc(number_format((float) $product['rating'], 1)) ?></span>
            </div>

            <h3 class="h6 fw-bold mb-2">
                <a href="<?= site_url('produk/' . $product['slug']) ?>" class="text-decoration-none text-dark stretched-link-title">
                    <?= esc($product['name']) ?>
                </a>
            </h3>

            <p class="small text-muted mb-3 flex-grow-1" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                <?= esc($product['description']) ?>
            </p>

            <div class="mb-3">
                <div class="d-flex align-items-baseline gap-2 flex-wrap">
                    <span class="se-price-current"><?= esc(StorefrontCatalog::formatRupiah($product['price'])) ?></span>
                    <?php if (! empty($product['original_price']) && $product['original_price'] > $product['price']): ?>
                        <span class="se-price-old"><?= esc(StorefrontCatalog::formatRupiah($product['original_price'])) ?></span>
                    <?php endif; ?>
                </div>
                <div class="small mt-1">
                    <?php if ((int) $product['stock'] > 10): ?>
                        <span class="text-success">Stok tersedia (<?= esc($product['stock']) ?>)</span>
                    <?php elseif ((int) $product['stock'] > 0): ?>
                        <span class="text-warning fw-semibold">Sisa <?= esc($product['stock']) ?> unit</span>
                    <?php else: ?>
                        <span class="text-danger fw-semibold">Stok habis</span>
                    <?php endif; ?>
                    <span class="text-muted"> · Terjual <?= esc($product['sold']) ?></span>
                </div>
            </div>

            <div class="d-flex gap-2 mt-auto">
                <a href="<?= site_url('produk/' . $product['slug']) ?>" class="btn btn-outline-secondary btn-sm flex-fill">Detail</a>
                <form action="<?= site_url('keranjang/tambah') ?>" method="post" class="flex-fill">
                    <?= csrf_field() ?>
                    <input type="hidden" name="slug" value="<?= esc($product['slug']) ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-se-primary btn-sm w-100" <?= (int) $product['stock'] < 1 ? 'disabled' : '' ?>>
                        + Keranjang
                    </button>
                </form>
            </div>
        </div>
    </article>
</div>
