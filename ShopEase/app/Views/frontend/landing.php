<?php

use App\Libraries\StorefrontCatalog;

/** @var list<array<string, mixed>> $categories */
/** @var list<array<string, mixed>> $featuredProducts */
/** @var array<string, mixed>|null $spotlightProduct */
/** @var list<array<string, string>> $valueProps */
/** @var list<array<string, string>> $orderSteps */
/** @var list<array<string, string>> $orderStatuses */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<!-- Hero & Banner Section -->
<section class="se-hero py-5">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <span class="se-hero-pill mb-3">
                    <span>ShopEase Online Store</span>
                    <span>·</span>
                    <span>Katalog Terpusat &amp; Transparan</span>
                </span>
                <h1 class="display-5 fw-bold lh-sm mb-3">
                    Belanja Kebutuhan Harian Lebih Mudah, Cepat, dan Terpercaya
                </h1>
                <p class="lead text-muted mb-4">
                    Jelajahi katalog produk aktif dengan informasi harga dan stok yang konsisten, kelola keranjang belanja Anda, unggah bukti pembayaran manual, dan pantau status pengiriman hingga pesanan tiba.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= site_url('katalog') ?>" class="btn btn-se-primary btn-lg px-4">
                        Jelajahi Katalog
                    </a>
                    <a href="#produk-unggulan" class="btn btn-se-outline btn-lg px-4">
                        Lihat Produk Unggulan
                    </a>
                </div>

                <div class="row g-3 pt-2">
                    <div class="col-6 col-sm-4">
                        <div class="se-stat-box">
                            <div class="fw-bold fs-4 text-success"><?= esc($totalActiveItems ?? count($featuredProducts)) ?>+</div>
                            <div class="small text-muted">Produk Aktif Siap Kirim</div>
                        </div>
                    </div>
                    <div class="col-6 col-sm-4">
                        <div class="se-stat-box">
                            <div class="fw-bold fs-4 text-success"><?= esc(count($categories)) ?></div>
                            <div class="small text-muted">Kategori Pilihan</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-4">
                        <div class="se-stat-box">
                            <div class="fw-bold fs-4 text-success">100%</div>
                            <div class="small text-muted">Harga Server Terverifikasi</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <?php if ($spotlightProduct !== null): ?>
                    <div class="se-hero-spotlight p-4">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge text-bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                                Sorotan Hari Ini
                            </span>
                            <span class="small text-muted fw-medium">
                                Stok: <?= esc($spotlightProduct['stock']) ?> unit
                            </span>
                        </div>

                        <a href="<?= site_url('produk/' . $spotlightProduct['slug']) ?>" class="d-block bg-light rounded-4 overflow-hidden mb-3">
                            <img src="<?= base_url($spotlightProduct['image']) ?>" alt="<?= esc($spotlightProduct['name']) ?>" class="img-fluid w-100" style="aspect-ratio: 4/3; object-fit: cover;">
                        </a>

                        <div class="small text-success fw-semibold mb-1"><?= esc($spotlightProduct['category_name']) ?></div>
                        <h2 class="h5 fw-bold mb-2">
                            <a href="<?= site_url('produk/' . $spotlightProduct['slug']) ?>" class="text-decoration-none text-dark">
                                <?= esc($spotlightProduct['name']) ?>
                            </a>
                        </h2>
                        <p class="small text-muted mb-3"><?= esc($spotlightProduct['description']) ?></p>

                        <div class="d-flex justify-content-between align-items-center gap-2 pt-2 border-top">
                            <div>
                                <div class="se-price-current fs-5"><?= esc(StorefrontCatalog::formatRupiah($spotlightProduct['price'])) ?></div>
                                <?php if (! empty($spotlightProduct['original_price'])): ?>
                                    <div class="se-price-old"><?= esc(StorefrontCatalog::formatRupiah($spotlightProduct['original_price'])) ?></div>
                                <?php endif; ?>
                            </div>
                            <a href="<?= site_url('produk/' . $spotlightProduct['slug']) ?>" class="btn btn-se-primary">
                                Cek Produk
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Section -->
<section id="kategori" class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
            <div>
                <span class="text-success fw-semibold small text-uppercase">Kategori Produk</span>
                <h2 class="h3 fw-bold mb-1">Pilih Sesuai Kebutuhan Anda</h2>
                <p class="text-muted mb-0">Temukan produk terkurasi dari berbagai kategori aktif ShopEase.</p>
            </div>
            <a href="<?= site_url('katalog') ?>" class="btn btn-se-outline btn-sm align-self-start align-self-md-auto">
                Semua Kategori
            </a>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
            <?php foreach ($categories as $category): ?>
                <div class="col">
                    <a href="<?= site_url('kategori/' . $category['slug']) ?>" class="se-category-card p-3 p-md-4 d-flex align-items-start gap-3 h-100">
                        <span class="se-category-icon flex-shrink-0" style="background-color: <?= esc($category['accent']) ?>15; color: <?= esc($category['accent']) ?>;">
                            <?= view('frontend/_partials/icon', ['icon' => $category['icon']]) ?>
                        </span>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <h3 class="h6 fw-bold mb-0"><?= esc($category['name']) ?></h3>
                                <span class="badge rounded-pill text-bg-light border text-dark">
                                    <?= esc($category['product_count']) ?> produk
                                </span>
                            </div>
                            <p class="small text-muted mb-0"><?= esc($category['description']) ?></p>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Produk Unggulan Section -->
<section id="produk-unggulan" class="py-5 bg-white border-top border-bottom">
    <div class="container">
        <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end mb-4 gap-3">
            <div>
                <span class="text-success fw-semibold small text-uppercase">Katalog Pilihan</span>
                <h2 class="h3 fw-bold mb-1">Produk Unggulan ShopEase</h2>
                <p class="text-muted mb-0">Hanya produk berstatus aktif dengan stok terverifikasi yang ditampilkan kepada pelanggan.</p>
            </div>

            <div class="d-flex flex-wrap gap-2" role="group" aria-label="Filter kategori produk unggulan">
                <button type="button" class="se-filter-pill active" data-category-filter="all">Semua</button>
                <?php foreach ($categories as $category): ?>
                    <button type="button" class="se-filter-pill" data-category-filter="<?= esc($category['slug']) ?>">
                        <?= esc($category['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($featuredProducts as $product): ?>
                <?= view('frontend/_partials/product_card', ['product' => $product]) ?>
            <?php endforeach; ?>
        </div>

        <div id="landing-filter-empty" class="alert alert-light border text-center mt-4 d-none">
            Belum ada produk unggulan pada kategori tersebut. <a href="<?= site_url('katalog') ?>" class="fw-semibold text-success">Lihat seluruh katalog</a>.
        </div>

        <div class="text-center mt-4 pt-2">
            <a href="<?= site_url('katalog') ?>" class="btn btn-se-primary px-4">
                Buka Katalog Lengkap &amp; Pencarian
            </a>
        </div>
    </div>
</section>

<!-- Promo Banner & Keunggulan -->
<section class="py-5">
    <div class="container">
        <div class="se-promo-banner p-4 p-lg-5 mb-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge bg-warning text-dark fw-semibold mb-2">Promo Pelanggan Baru</span>
                    <h2 class="h2 fw-bold mb-2">Belanja Terstruktur dari Keranjang hingga Nomor Resi</h2>
                    <p class="mb-0 text-white-50">
                        Daftar akun pelanggan untuk menyimpan alamat pengiriman, melakukan checkout dengan validasi stok otomatis, mengunggah bukti pembayaran, dan melacak riwayat pesanan Anda.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                        <a href="<?= site_url('register') ?>" class="btn btn-light fw-semibold px-4">Daftar Sekarang</a>
                        <a href="<?= site_url('login') ?>" class="btn btn-outline-light fw-semibold px-4">Masuk</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach ($valueProps as $prop): ?>
                <div class="col">
                    <div class="se-step-card p-4 h-100">
                        <span class="se-category-icon mb-3" style="background-color: #e9f5ef; color: #0f5132;">
                            <?= view('frontend/_partials/icon', ['icon' => $prop['icon']]) ?>
                        </span>
                        <h3 class="h6 fw-bold mb-2"><?= esc($prop['title']) ?></h3>
                        <p class="small text-muted mb-0"><?= esc($prop['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Cara Belanja & Status Transaksi -->
<section id="cara-belanja" class="py-5 bg-white border-top">
    <div class="container">
        <div class="text-center mx-auto mb-5" style="max-width: 660px;">
            <span class="text-success fw-semibold small text-uppercase">Alur Pelanggan</span>
            <h2 class="h3 fw-bold mb-2">Cara Belanja di ShopEase</h2>
            <p class="text-muted mb-0">
                Setiap pesanan melewati tahapan status pembayaran dan status pemenuhan yang terpisah agar proses verifikasi hingga pengiriman tetap akurat.
            </p>
        </div>

        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4 mb-5">
            <?php foreach ($orderSteps as $step): ?>
                <div class="col">
                    <div class="se-step-card p-4 h-100">
                        <span class="se-step-num mb-3"><?= esc($step['step']) ?></span>
                        <h3 class="h6 fw-bold mb-2"><?= esc($step['title']) ?></h3>
                        <p class="small text-muted mb-0"><?= esc($step['description']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="p-4 rounded-4 border bg-light">
            <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                <div>
                    <h3 class="h6 fw-bold mb-1">Alur Status Pesanan ShopEase</h3>
                    <p class="small text-muted mb-0">Pemantauan status pesanan real-time dari pembayaran hingga diterima pelanggan:</p>
                </div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <?php foreach ($orderStatuses as $idx => $status): ?>
                        <span class="se-status-chip">
                            <?= esc($status['label']) ?>
                        </span>
                        <?php if ($idx < count($orderStatuses) - 1): ?>
                            <span class="text-muted fw-bold" aria-hidden="true">&rarr;</span>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
