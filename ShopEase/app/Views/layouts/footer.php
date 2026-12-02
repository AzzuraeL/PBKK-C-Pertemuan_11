<footer class="se-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-secondary-subtle border-opacity-25">
            <div class="col-lg-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="se-brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                            <line x1="3" y1="6" x2="21" y2="6"/>
                        </svg>
                    </span>
                    <span class="fs-5 fw-bold text-white">ShopEase</span>
                </div>
                <p class="small mb-3">
                    Platform toko online berbasis CodeIgniter 4 untuk mengelola katalog terpusat, persediaan stok, keranjang belanja, verifikasi pembayaran manual, hingga pelacakan pengiriman.
                </p>
                <span class="badge text-bg-dark border border-secondary">Mata Uang: Rupiah (IDR)</span>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="text-white fw-semibold mb-3">Navigasi</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= site_url('/') ?>">Beranda</a></li>
                    <li><a href="<?= site_url('katalog') ?>">Katalog Produk</a></li>
                    <li><a href="<?= site_url('/') ?>#kategori">Kategori</a></li>
                    <li><a href="<?= site_url('/') ?>#produk-unggulan">Produk Unggulan</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Akun &amp; Transaksi</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="<?= site_url('keranjang') ?>">Keranjang Belanja</a></li>
                    <li><a href="<?= site_url('login') ?>">Masuk Customer / Admin</a></li>
                    <li><a href="<?= site_url('register') ?>">Daftar Akun Baru</a></li>
                    <li><a href="<?= site_url('/') ?>#cara-belanja">Alur Pemesanan</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-lg-3">
                <h6 class="text-white fw-semibold mb-3">Informasi Layanan</h6>
                <ul class="list-unstyled small d-grid gap-2 mb-0">
                    <li>Pembayaran: Transfer Bank Manual &amp; Verifikasi Admin</li>
                    <li>Pengiriman: Input Kurir &amp; Nomor Resi Terlacak</li>
                    <li>Jam Layanan: Senin – Sabtu, 08.00 – 17.00 WIB</li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center pt-3 small gap-2">
            <span>&copy; <?= date('Y') ?> ShopEase Online Store · Studi Kasus Web Framework CodeIgniter 4</span>
            <span>Arsitektur MVC · Bootstrap 5</span>
        </div>
    </div>
</footer>
