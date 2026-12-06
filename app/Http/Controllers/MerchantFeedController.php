<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

/**
 * Google Merchant Center product feed (RSS 2.0 with the g: namespace).
 * Register the URL /feeds/google-merchant.xml as a scheduled fetch in
 * Merchant Center to list products in Google's free Shopping results.
 */
class MerchantFeedController extends Controller
{
    public function google(): Response
    {
        $body = Cache::remember('feed.google-merchant.xml', now()->addMinutes(30), function () {
            $products = Product::query()
                ->where('is_active', true)
                ->with(['category', 'images'])
                ->orderBy('sort_order')
                ->get()
                ->filter(fn (Product $product) => (float) $product->price > 0
                    && seo_product_schema_images($product) !== []);

            return view('feeds.google-merchant', [
                'products' => $products,
                'brand' => store_name(),
            ])->render();
        });

        return response($body, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
