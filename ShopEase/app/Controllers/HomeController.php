<?php

namespace App\Controllers;

use App\Libraries\StorefrontCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;

class HomeController extends BaseController
{
    /**
     * Render the public ShopEase landing page (PRD Section 10: Homepage).
     */
    public function index(): string
    {
        $keyword      = trim((string) $this->request->getGet('q'));
        $categorySlug = trim((string) $this->request->getGet('kategori'));
        $categories   = StorefrontCatalog::getActiveCategoriesWithCounts();

        $featuredProducts = ($keyword !== '' || $categorySlug !== '')
            ? StorefrontCatalog::filterProducts($keyword, $categorySlug)
            : StorefrontCatalog::getFeaturedProducts(8);

        $data = array_merge(
            $this->baseViewData('ShopEase — Toko Online Modern & Terpercaya', 'beranda', $keyword),
            [
                'categories'       => $categories,
                'featuredProducts' => $featuredProducts,
                'selectedCategory' => $categorySlug,
                'spotlightProduct' => StorefrontCatalog::getFeaturedProducts(1)[0] ?? null,
                'totalActiveItems' => count(StorefrontCatalog::getActiveProducts()),
                'valueProps'       => $this->getValuePropositions(),
                'orderSteps'       => $this->getOrderSteps(),
                'orderStatuses'    => $this->getOrderStatuses(),
            ]
        );

        return view('frontend/landing', $data);
    }

    /**
     * Render the searchable and filterable product catalog (PRD FR-008, FR-009).
     */
    public function catalog(): string
    {
        $keyword      = trim((string) $this->request->getGet('q'));
        $categorySlug = trim((string) $this->request->getGet('kategori'));
        $sort         = trim((string) $this->request->getGet('sort'));

        return $this->renderCatalogPage($keyword, $categorySlug, $sort, null);
    }

    /**
     * Render catalog filtered by category slug.
     */
    public function category(string $slug): string
    {
        $activeCategory = StorefrontCatalog::findCategoryBySlug($slug);
        if ($activeCategory === null) {
            throw PageNotFoundException::forPageNotFound('Kategori tidak ditemukan.');
        }

        $keyword = trim((string) $this->request->getGet('q'));
        $sort    = trim((string) $this->request->getGet('sort'));

        return $this->renderCatalogPage($keyword, $slug, $sort, $activeCategory);
    }

    /**
     * Render public product detail view (PRD FR-010).
     */
    public function detail(string $slug): string
    {
        $product = StorefrontCatalog::findActiveProductBySlug($slug);
        if ($product === null) {
            throw PageNotFoundException::forPageNotFound('Produk tidak ditemukan atau nonaktif.');
        }

        $data = array_merge(
            $this->baseViewData($product['name'] . ' — ShopEase', 'katalog'),
            [
                'product'         => $product,
                'relatedProducts' => StorefrontCatalog::getRelatedProducts($product, 4),
            ]
        );

        return view('frontend/product_detail', $data);
    }

    /**
     * Render shopping cart summary page (PRD FR-011, BR-005).
     */
    public function cart(): string
    {
        $cartSession = $this->getCartSession();
        $items       = [];
        $subtotal    = 0;

        foreach ($cartSession as $slug => $quantity) {
            $product = StorefrontCatalog::findActiveProductBySlug((string) $slug);
            if ($product === null) {
                continue;
            }

            $qty          = max(1, min((int) $quantity, (int) $product['stock']));
            $lineSubtotal = $product['price'] * $qty;
            $subtotal    += $lineSubtotal;

            $items[] = [
                'product'       => $product,
                'quantity'      => $qty,
                'line_subtotal' => $lineSubtotal,
            ];
        }

        $data = array_merge(
            $this->baseViewData('Keranjang Belanja — ShopEase', 'keranjang'),
            [
                'cartItems' => $items,
                'subtotal'  => $subtotal,
            ]
        );

        return view('frontend/cart', $data);
    }

    /**
     * Add an active product to the session cart while enforcing stock bounds (BR-002, BR-003).
     */
    public function addToCart(): RedirectResponse
    {
        $slug     = trim((string) $this->request->getPost('slug'));
        $quantity = (int) $this->request->getPost('quantity');
        $product  = StorefrontCatalog::findActiveProductBySlug($slug);

        if ($product === null) {
            return redirect()->back()->with('error', 'Produk tidak tersedia atau berstatus nonaktif.');
        }

        if ($quantity < 1 || $quantity > (int) $product['stock']) {
            return redirect()->back()->with(
                'error',
                'Kuantitas minimal 1 dan tidak boleh melebihi stok tersedia (' . $product['stock'] . ').'
            );
        }

        $cart          = $this->getCartSession();
        $nextQuantity  = ($cart[$slug] ?? 0) + $quantity;
        $cart[$slug]   = min($nextQuantity, (int) $product['stock']);
        session()->set('shopease_cart', $cart);

        return redirect()->back()->with(
            'success',
            $product['name'] . ' berhasil ditambahkan ke keranjang.'
        );
    }

    /**
     * Remove a product from the session cart.
     */
    public function removeFromCart(): RedirectResponse
    {
        $slug = trim((string) $this->request->getPost('slug'));
        $cart = $this->getCartSession();

        if (isset($cart[$slug])) {
            unset($cart[$slug]);
            session()->set('shopease_cart', $cart);
        }

        return redirect()->to(site_url('keranjang'))->with('success', 'Item telah dihapus dari keranjang.');
    }

    /**
     * Shared catalog renderer used by both /katalog and /kategori/{slug}.
     *
     * @param array<string, mixed>|null $activeCategory
     */
    private function renderCatalogPage(
        string $keyword,
        string $categorySlug,
        string $sort,
        ?array $activeCategory
    ): string {
        $categories = StorefrontCatalog::getActiveCategoriesWithCounts();
        $products   = StorefrontCatalog::filterProducts($keyword, $categorySlug, $sort);
        $title      = $activeCategory !== null
            ? $activeCategory['name'] . ' — Katalog ShopEase'
            : 'Katalog Produk — ShopEase';

        $data = array_merge(
            $this->baseViewData($title, 'katalog', $keyword),
            [
                'categories'       => $categories,
                'products'         => $products,
                'selectedCategory' => $categorySlug,
                'activeCategory'   => $activeCategory,
                'sort'             => $sort,
            ]
        );

        return view('frontend/catalog', $data);
    }

    /**
     * @return array<string, int>
     */
    private function getCartSession(): array
    {
        $cart = session()->get('shopease_cart');

        return is_array($cart) ? $cart : [];
    }

    /**
     * @return list<array<string, string>>
     */
    private function getValuePropositions(): array
    {
        return [
            [
                'icon'        => 'catalog',
                'title'       => 'Katalog & Stok Terpusat',
                'description' => 'Produk aktif dan jumlah stok tersaji real-time agar transaksi bebas ketidakpastian.',
            ],
            [
                'icon'        => 'shield',
                'title'       => 'Checkout Tervalidasi Server',
                'description' => 'Harga snapshot dan total pesanan dihitung ulang di sisi server untuk akurasi penuh.',
            ],
            [
                'icon'        => 'receipt',
                'title'       => 'Verifikasi Pembayaran Jelas',
                'description' => 'Unggah bukti transfer dengan status pembayaran terpisah dan tercatat rapi oleh admin.',
            ],
            [
                'icon'        => 'truck',
                'title'       => 'Pelacakan Kurir & Resi',
                'description' => 'Pantau progres pemenuhan pesanan dari diproses hingga nomor resi dikirimkan.',
            ],
        ];
    }

    /**
     * @return list<array<string, string>>
     */
    private function getOrderSteps(): array
    {
        return [
            [
                'step'        => '01',
                'title'       => 'Jelajahi Katalog',
                'description' => 'Cari produk unggulan atau saring kategori pilihan sesuai kebutuhan Anda.',
            ],
            [
                'step'        => '02',
                'title'       => 'Periksa Stok & Keranjang',
                'description' => 'Cek harga Rupiah, ketersediaan stok, lalu tambahkan item ke keranjang belanja.',
            ],
            [
                'step'        => '03',
                'title'       => 'Checkout & Unggah Bukti',
                'description' => 'Konfirmasi alamat pengiriman dan kirim bukti pembayaran manual dengan aman.',
            ],
            [
                'step'        => '04',
                'title'       => 'Lacak Hingga Selesai',
                'description' => 'Ikuti status verifikasi, pengemasan operator, nomor resi, hingga pesanan tiba.',
            ],
        ];
    }

    /**
     * @return list<array<string, string>>
     */
    private function getOrderStatuses(): array
    {
        return [
            ['code' => 'pending_payment', 'label' => 'Menunggu Bayar'],
            ['code' => 'waiting_verification', 'label' => 'Verifikasi'],
            ['code' => 'processing', 'label' => 'Diproses'],
            ['code' => 'shipped', 'label' => 'Dikirim'],
            ['code' => 'completed', 'label' => 'Selesai'],
        ];
    }
}
