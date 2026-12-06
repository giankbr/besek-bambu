<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Review;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'products' => Product::query()
                ->with(['category', 'images', 'approvedReviews.user'])
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'categories' => Category::query()
                ->withCount(['products' => fn ($q) => $q->where('is_active', true)])
                ->with(['products' => fn ($q) => $q->where('is_active', true)->whereNotNull('image_url')->orderBy('sort_order')])
                ->orderBy('sort_order')
                ->get()
                ->filter(fn (Category $c) => $c->products_count > 0)
                ->take(4)
                ->each(function (Category $c) {
                    // Prefer a real product photo over the category's own image.
                    $c->cover_image = optional($c->products->first())->image_url ?: $c->image_url;
                })
                ->values(),
            'reviews' => Review::orderBy('sort_order')->get(),
            'galleryItems' => GalleryItem::orderBy('sort_order')->get(),
        ]);
    }
}
