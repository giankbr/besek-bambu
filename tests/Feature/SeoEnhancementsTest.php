<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoEnhancementsTest extends TestCase
{
    use RefreshDatabase;

    public function test_products_url_redirects_to_shop(): void
    {
        $this->get('/products')
            ->assertRedirect('/shop');

        $this->get('/products/')
            ->assertRedirect('/shop');
    }

    public function test_homepage_outputs_linked_schema_graph(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('"@graph"', false);
        $response->assertSee('"@type":"Organization"', false);
        $response->assertSee('"@type":"WebSite"', false);
        $response->assertSee('"@type":"WebPage"', false);
        $response->assertSee('"alternateName"', false);
        $response->assertSee('Besek Bambu', false);
    }

    public function test_homepage_lists_products_as_item_list_schema(): void
    {
        Product::create([
            'name' => 'Besek Test Schema',
            'slug' => 'besek-test-schema',
            'icon' => '🧺',
            'price' => 100000,
            'stock' => 5,
            'rating' => 5,
            'color_class' => 'p-1',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('"@type":"ItemList"', false);
        $response->assertSee('Besek Test Schema', false);
        $response->assertSee(route('shop.product', 'besek-test-schema'), false);
        $response->assertDontSee('"@type":"Product"', false);
    }

    public function test_product_page_schema_includes_merchant_listing_fields(): void
    {
        Product::create([
            'name' => 'Besek Test Schema',
            'slug' => 'besek-test-schema',
            'icon' => '🧺',
            'price' => 100000,
            'stock' => 5,
            'rating' => 5,
            'color_class' => 'p-1',
            'is_active' => true,
            'sort_order' => 0,
        ]);

        $response = $this->get('/products/besek-test-schema');

        $response->assertOk();
        $response->assertSee('"@type":"Product"', false);
        $response->assertSee('"shippingDetails"', false);
        $response->assertSee('"hasMerchantReturnPolicy"', false);
    }

    public function test_shop_page_targets_besek_bambu_keywords(): void
    {
        $response = $this->get('/shop');

        $response->assertOk();
        $response->assertSee('<h1', false);
        $response->assertSee('Produk Besek Bambu', false);
        $response->assertSee('Jelajahi katalog besek bambu handmade berbagai ukuran', false);
        $response->assertSee('"@type":"ItemList"', false);
    }

    public function test_meta_title_does_not_double_encode_ampersands(): void
    {
        config(['app.name' => 'Besek Bambu']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertDontSee('&amp;amp;', false);
        $response->assertSee('Hantaran, Hampers &amp; Kemasan Anyaman', false);
    }

    public function test_shop_and_category_pages_show_guide_with_faq_schema(): void
    {
        $category = Category::create(['title' => '16×16', 'slug' => '16x16', 'sort_order' => 0]);

        Product::create([
            'name' => 'Besek Guide Test 16x16',
            'slug' => 'besek-guide-test-16x16',
            'icon' => '🧺',
            'price' => 50000,
            'stock' => 5,
            'rating' => 5,
            'color_class' => 'p-1',
            'is_active' => true,
            'sort_order' => 0,
            'category_id' => $category->id,
        ]);

        $shop = $this->get('/shop');
        $shop->assertOk();
        $shop->assertSee('"@type":"FAQPage"', false);
        $shop->assertSee('Pertanyaan umum');

        $categoryPage = $this->get('/categories/16x16');
        $categoryPage->assertOk();
        $categoryPage->assertSee('"@type":"FAQPage"', false);
        $categoryPage->assertSee('Tentang besek bambu 16×16');
        $categoryPage->assertSee('nasi kotak porsi biasa');
    }
}
