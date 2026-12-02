<?php
$activeNav   = $activeNav ?? 'beranda';
$keyword     = $keyword ?? '';
$cartCount   = (int) ($cartCount ?? 0);
$currentUser = $currentUser ?? null;

$dashboardUrl = '/';
$dashboardLabel = 'Profil';
if ($currentUser !== null) {
    if ($currentUser['role'] === 'admin') {
        $dashboardUrl   = site_url('admin');
        $dashboardLabel = 'Dashboard Admin';
    } elseif ($currentUser['role'] === 'operator') {
        $dashboardUrl   = site_url('operator');
        $dashboardLabel = 'Dashboard Operator';
    } else {
        $dashboardUrl   = site_url('akun');
        $dashboardLabel = 'Profil Saya';
    }
}
?>
<div class="se-topbar py-2">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span>Selamat datang di <strong>ShopEase Online Store</strong> · Harga transparan dalam Rupiah (IDR)</span>
        <span class="d-none d-md-inline">Sistem Autentikasi CodeIgniter 4 · Customer, Operator &amp; Admin</span>
    </div>
</div>

<header class="sticky-top se-navbar">
    <nav class="navbar navbar-expand-lg py-2" aria-label="Navigasi utama ShopEase">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-dark" href="<?= site_url('/') ?>">
                <span class="se-brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                        <line x1="3" y1="6" x2="21" y2="6"/>
                        <path d="M16 10a4 4 0 0 1-8 0"/>
                    </svg>
                </span>
                <span class="d-flex flex-column lh-1">
                    <span class="fs-5 tracking-tight">ShopEase</span>
                    <small class="text-muted fw-normal" style="font-size: 0.7rem;">Online Store</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#shopeaseNavbar" aria-controls="shopeaseNavbar" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="shopeaseNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $activeNav === 'beranda' ? 'active' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link <?= $activeNav === 'katalog' ? 'active' : '' ?>" href="<?= site_url('katalog') ?>">Katalog</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="<?= site_url('/') ?>#kategori">Kategori</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link se-nav-link" href="<?= site_url('/') ?>#produk-unggulan">Unggulan</a>
                    </li>
                </ul>

                <form class="d-flex me-lg-3 my-2 my-lg-0" role="search" action="<?= site_url('katalog') ?>" method="get">
                    <div class="input-group input-group-sm">
                        <label for="navbar-search" class="visually-hidden">Cari produk</label>
                        <input id="navbar-search" type="search" name="q" value="<?= esc($keyword) ?>" class="form-control se-search-input" placeholder="Cari produk ShopEase..." aria-label="Cari produk">
                        <button class="btn btn-se-primary px-3" type="submit">Cari</button>
                    </div>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    <a href="<?= site_url('keranjang') ?>" class="btn btn-outline-secondary btn-sm position-relative d-inline-flex align-items-center gap-1 <?= $activeNav === 'keranjang' ? 'active' : '' ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                        <span>Keranjang</span>
                        <?php if ($cartCount > 0): ?>
                            <span class="badge rounded-pill text-bg-success"><?= esc($cartCount) ?></span>
                        <?php endif; ?>
                    </a>

                    <?php if ($currentUser !== null): ?>
                        <a href="<?= esc($dashboardUrl) ?>" class="btn btn-se-outline btn-sm d-inline-flex align-items-center gap-1 <?= in_array($activeNav, ['admin', 'operator', 'akun'], true) ? 'active' : '' ?>">
                            <span><?= esc($dashboardLabel) ?></span>
                            <span class="badge text-bg-success text-uppercase"><?= esc($currentUser['role']) ?></span>
                        </a>
                        <form action="<?= site_url('logout') ?>" method="post" class="d-inline m-0">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-danger btn-sm">Logout</button>
                        </form>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-se-outline btn-sm <?= $activeNav === 'login' ? 'active' : '' ?>">Login</a>
                        <a href="<?= site_url('register') ?>" class="btn btn-se-primary btn-sm <?= $activeNav === 'register' ? 'active' : '' ?>">Registrasi</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>
