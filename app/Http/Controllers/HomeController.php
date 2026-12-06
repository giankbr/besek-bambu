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
                ->orderBy('sort_order')
                ->take(4)
                ->get(),
            'reviews' => Review::orderBy('sort_order')->get(),
            'galleryItems' => GalleryItem::orderBy('sort_order')->get(),
        ]);
    }
}
