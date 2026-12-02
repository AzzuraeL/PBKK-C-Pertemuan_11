<?php

use App\Libraries\StorefrontCatalog;

/** @var list<array<string, mixed>> $cartItems */
/** @var int|float $subtotal */
?>
<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 fw-bold mb-1">Keranjang Belanja</h1>
                <p class="text-muted small mb-0">Subtotal item dan total transaksi dihitung ulang oleh server (BR-005).</p>
            </div>
            <a href="<?= site_url('katalog') ?>" class="btn btn-se-outline btn-sm">Lanjut Belanja</a>
        </div>

        <?php if (empty($cartItems)): ?>
            <div class="bg-white border rounded-4 p-5 text-center">
                <h2 class="h5 fw-bold mb-2">Keranjang Anda Masih Kosong</h2>
                <p class="text-muted mb-4">Jelajahi katalog produk unggulan ShopEase dan tambahkan barang pilihan Anda.</p>
                <a href="<?= site_url('katalog') ?>" class="btn btn-se-primary px-4">Mulai Belanja</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="bg-white border rounded-4 overflow-hidden">
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Produk</th>
                                        <th>Harga</th>
                                        <th>Qty</th>
                                        <th>Subtotal</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <?php $p = $item['product']; ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center gap-3">
                                                    <img src="<?= base_url($p['image']) ?>" alt="<?= esc($p['name']) ?>" class="rounded-3 border" style="width: 56px; height: 44px; object-fit: cover;">
                                                    <div>
                                                        <a href="<?= site_url('produk/' . $p['slug']) ?>" class="fw-semibold text-dark text-decoration-none d-block">
                                                            <?= esc($p['name']) ?>
                                                        </a>
                                                        <small class="text-muted">Stok tersedia: <?= esc($p['stock']) ?></small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= esc(StorefrontCatalog::formatRupiah($p['price'])) ?></td>
                                            <td><?= esc($item['quantity']) ?></td>
                                            <td class="fw-semibold text-success"><?= esc(StorefrontCatalog::formatRupiah($item['line_subtotal'])) ?></td>
                                            <td class="text-end">
                                                <form action="<?= site_url('keranjang/hapus') ?>" method="post">
                                                    <?= csrf_field() ?>
                                                    <input type="hidden" name="slug" value="<?= esc($p['slug']) ?>">
                                                    <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="bg-white border rounded-4 p-4">
                        <h2 class="h5 fw-bold mb-3">Ringkasan Belanja</h2>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal Produk</span>
                            <span class="fw-semibold"><?= esc(StorefrontCatalog::formatRupiah($subtotal)) ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
                            <span class="text-muted">Estimasi Ongkir</span>
                            <span class="text-muted">Dihitung saat checkout</span>
                        </div>
                        <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                            <span>Total Sementara</span>
                            <span class="text-success"><?= esc(StorefrontCatalog::formatRupiah($subtotal)) ?></span>
                        </div>
                        <a href="<?= site_url('login') ?>" class="btn btn-se-primary w-100 mb-2">
                            Masuk untuk Checkout
                        </a>
                        <small class="d-block text-muted text-center">
                            Sesuai BR-001, hanya customer yang login yang dapat melakukan checkout.
                        </small>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
