<?php

use App\Libraries\StorefrontCatalog;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\FeatureTestTrait;

/**
 * @internal
 */
final class LandingPageTest extends CIUnitTestCase
{
    use FeatureTestTrait;

    public function testLandingPageRendersAllPrdSectionsAndHidesInactiveItems(): void
    {
        $result = $this->get('/');

        $result->assertOK();
        $result->assertSee('ShopEase');
        $result->assertSee('Belanja Kebutuhan Harian Lebih Mudah, Cepat, dan Terpercaya');
        $result->assertSee('Produk Unggulan ShopEase');
        $result->assertSee('Pilih Sesuai Kebutuhan Anda');
        $result->assertSee('Cara Belanja di ShopEase');
        $result->assertSee('Elektronik &amp; Gadget');
        $result->assertSee('Headphone Nirkabel SoundPure S2');
        $result->assertSee('Rp 485.000');

        // BR-002: inactive category and product must not be visible on public landing page
        $result->assertDontSee('Arsip Musiman');
        $result->assertDontSee('Dispenser Sabun Otomatis (Nonaktif)');
    }

    public function testCatalogSearchFilterAndSortingWork(): void
    {
        $result = $this->get('/katalog?q=Kopi&sort=termurah');

        $result->assertOK();
        $result->assertSee('Biji Kopi Arabika Gayo Pilihan 250g');
        $result->assertDontSee('Headphone Nirkabel SoundPure S2');
        $result->assertDontSee('Dispenser Sabun Otomatis (Nonaktif)');
    }

    public function testCategoryRouteFiltersValidCategory(): void
    {
        $valid = $this->get('/kategori/elektronik-gadget');
        $valid->assertOK();
        $valid->assertSee('Elektronik &amp; Gadget');
        $valid->assertSee('Keyboard Mekanikal Ringkas K68');
        $valid->assertDontSee('Biji Kopi Arabika Gayo Pilihan 250g');
    }

    public function testInactiveCategoryThrows404(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('/kategori/arsip-musiman');
    }

    public function testProductDetailShowsActiveProduct(): void
    {
        $valid = $this->get('/produk/headphone-nirkabel-soundpure-s2');
        $valid->assertOK();
        $valid->assertSee('Headphone Nirkabel SoundPure S2');
        $valid->assertSee('Rp 485.000');
        $valid->assertSee('Tambah ke Keranjang');
    }

    public function testInactiveProductDetailThrows404(): void
    {
        $this->expectException(PageNotFoundException::class);
        $this->get('/produk/dispenser-sabun-otomatis-nonaktif');
    }

    public function testCartAndAuthPagesAreAccessible(): void
    {
        $this->get('/keranjang')->assertOK();
        $this->get('/login')->assertOK();
        $this->get('/register')->assertOK();
    }

    public function testAddToCartRespectsStockBoundaries(): void
    {
        $tooMany = $this->withSession([])->post('/keranjang/tambah', [
            csrf_token() => csrf_hash(),
            'slug'       => 'jam-tangan-analog-klasik-chrono',
            'quantity'   => 999,
        ]);
        $tooMany->assertRedirect();
        $this->assertArrayNotHasKey('jam-tangan-analog-klasik-chrono', session('shopease_cart') ?? []);

        $valid = $this->withSession([])->post('/keranjang/tambah', [
            csrf_token() => csrf_hash(),
            'slug'       => 'headphone-nirkabel-soundpure-s2',
            'quantity'   => 2,
        ]);
        $valid->assertRedirect();
        $this->assertSame(2, session('shopease_cart')['headphone-nirkabel-soundpure-s2'] ?? null);

        $cartPage = $this->withSession(['shopease_cart' => ['headphone-nirkabel-soundpure-s2' => 2]])->get('/keranjang');
        $cartPage->assertOK();
        $cartPage->assertSee(StorefrontCatalog::formatRupiah(485000 * 2));
    }
}
