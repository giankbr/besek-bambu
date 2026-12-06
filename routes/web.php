<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\LegacyRedirectController;
use App\Http\Controllers\MerchantFeedController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\ShippingController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WishlistController;
use App\Http\Middleware\SetLocale;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:newsletter')
    ->name('newsletter.subscribe');

Route::get('/lang/{locale}', function (string $locale) {
    if (! in_array($locale, SetLocale::SUPPORTED, true)) {
        return redirect()->route('home');
    }

    session(['locale' => $locale]);

    return redirect()->to(localized_switch_target($locale));
})->name('locale.switch');

Route::redirect('/index.php', '/', 301);
Route::redirect('/kontak', '/contact', 301);
Route::redirect('/toko', '/shop', 301);
Route::redirect('/about-us', '/about', 301);
Route::redirect('/privacy-policy', '/kebijakan-privasi', 301);
Route::redirect('/terms-of-service', '/syarat-ketentuan', 301);
Route::redirect('/sitemap_index.xml', '/sitemap.xml', 301);
Route::redirect('/sitemap-index.xml', '/sitemap.xml', 301);

Route::get('/product/{slug}', [LegacyRedirectController::class, 'product'])
    ->where('slug', '.*')
    ->name('legacy.product');
Route::get('/produk/{slug}', [LegacyRedirectController::class, 'product'])
    ->where('slug', '.*')
    ->name('legacy.produk');
Route::get('/category/{slug}', [LegacyRedirectController::class, 'category'])
    ->where('slug', '[a-z0-9\-]+')
    ->name('legacy.category');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/feeds/google-merchant.xml', [MerchantFeedController::class, 'google'])->name('feeds.google-merchant');
Route::get('/sitemap-static.xml', [SitemapController::class, 'staticChunk'])->name('sitemap.static');
Route::get('/sitemap-blog.xml', [SitemapController::class, 'blogChunk'])->name('sitemap.blog');
Route::get('/sitemap-products-{page}.xml', [SitemapController::class, 'productChunk'])
    ->whereNumber('page')
    ->name('sitemap.products');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/grosir', [PageController::class, 'wholesale'])->name('wholesale');
Route::redirect('/wholesale', '/grosir', 301);
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::get('/kebijakan-privasi', [PageController::class, 'privacy'])->name('privacy');
Route::get('/syarat-ketentuan', [PageController::class, 'terms'])->name('terms');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'contactSubmit'])
    ->middleware('throttle:contact')
    ->name('contact.submit');

Route::redirect('/products', '/shop', 301);
Route::redirect('/products/', '/shop', 301);

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/products/{slug}', [ShopController::class, 'show'])->name('shop.product');
Route::get('/categories/{category:slug}', [ShopController::class, 'category'])->name('shop.category');

Route::get('/cart', [CartController::class, 'show'])->name('cart.show');
Route::middleware('throttle:cart')->group(function () {
    Route::post('/cart', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{key}', [CartController::class, 'update'])->where('key', '[0-9]+(-[0-9]+)?')->name('cart.update');
    Route::delete('/cart/{key}', [CartController::class, 'destroy'])->where('key', '[0-9]+(-[0-9]+)?')->name('cart.destroy');
    Route::post('/cart/coupon', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
    Route::delete('/cart/coupon', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
});

Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
Route::post('/checkout', [CheckoutController::class, 'store'])
    ->middleware('throttle:checkout')
    ->name('checkout.store');
Route::get('/checkout/{order}/confirmation', [CheckoutController::class, 'confirmation'])
    ->middleware('order.access')
    ->name('checkout.confirmation');

Route::prefix('shipping')->name('shipping.')->middleware('throttle:shipping')->group(function () {
    Route::get('destinations', [ShippingController::class, 'searchDestinations'])->name('destinations');
    Route::post('resolve-destination', [ShippingController::class, 'resolveDestination'])->name('resolveDestination');
    Route::get('wilayah/provinces', [ShippingController::class, 'provinces'])->name('wilayah.provinces');
    Route::get('wilayah/regencies/{provinceCode}', [ShippingController::class, 'regencies'])->name('wilayah.regencies');
    Route::get('wilayah/districts/{regencyCode}', [ShippingController::class, 'districts'])->name('wilayah.districts');
    Route::get('wilayah/villages/{districtCode}', [ShippingController::class, 'villages'])->name('wilayah.villages');
    Route::post('cost', [ShippingController::class, 'cost'])->name('cost');
});

Route::get('/payment/{order}', [PaymentController::class, 'pay'])
    ->middleware('order.access')
    ->name('payment.pay');
Route::post('/payment/notification', [PaymentController::class, 'notification'])
    ->middleware('throttle:payment-notification')
    ->name('payment.notification');

Route::middleware(['auth'])->group(function () {
    Route::get('/account', [AccountController::class, 'index'])->name('account.index');
    Route::get('/account/profile', [AccountController::class, 'profile'])->name('account.profile');
    Route::patch('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::get('/account/orders', [AccountController::class, 'orders'])->name('account.orders');
    Route::get('/account/orders/{order}', [AccountController::class, 'show'])->name('account.orders.show');
    Route::get('/account/orders/{order}/track', [AccountController::class, 'track'])->name('account.orders.track');
    Route::get('/account/orders/{order}/invoice', [InvoiceController::class, 'show'])->name('account.orders.invoice');
    Route::post('/account/orders/{order}/cancel', [AccountController::class, 'cancel'])->name('account.orders.cancel');

    Route::post('/products/{product:slug}/reviews', [ProductReviewController::class, 'store'])
        ->middleware('throttle:reviews')
        ->name('reviews.store');

    if (config('features.wishlist')) {
        Route::get('/account/wishlist', [WishlistController::class, 'index'])->name('account.wishlist');
        Route::post('/wishlist/{product:slug}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    }
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard')->middleware('admin');

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::redirect('/', '/admin/products');

        Route::prefix('products')->name('products.')->group(function () {
            Route::livewire('/', 'pages::admin.products.index')->name('index');
            Route::livewire('create', 'pages::admin.products.create')->name('create');
            Route::livewire('import', 'pages::admin.products.import')->name('import');
            Route::livewire('{product}/edit', 'pages::admin.products.edit')->name('edit');
        });

        Route::prefix('categories')->name('categories.')->group(function () {
            Route::livewire('/', 'pages::admin.categories.index')->name('index');
            Route::livewire('create', 'pages::admin.categories.create')->name('create');
            Route::livewire('{category}/edit', 'pages::admin.categories.edit')->name('edit');
        });

        Route::prefix('orders')->name('orders.')->group(function () {
            Route::livewire('/', 'pages::admin.orders.index')->name('index');
            Route::livewire('create', 'pages::admin.orders.create')->name('create');
            Route::livewire('{order}', 'pages::admin.orders.show')->name('show');
        });

        Route::prefix('reviews')->name('reviews.')->group(function () {
            Route::livewire('/', 'pages::admin.reviews.index')->name('index');
        });

        Route::prefix('gallery')->name('gallery.')->group(function () {
            Route::livewire('/', 'pages::admin.gallery.index')->name('index');
            Route::livewire('create', 'pages::admin.gallery.create')->name('create');
            Route::livewire('{item}/edit', 'pages::admin.gallery.edit')->name('edit');
        });

        Route::prefix('blog-posts')->name('blog-posts.')->group(function () {
            Route::livewire('/', 'pages::admin.blog-posts.index')->name('index');
            Route::livewire('create', 'pages::admin.blog-posts.create')->name('create');
            Route::livewire('{post}/edit', 'pages::admin.blog-posts.edit')->name('edit');
        });

        Route::prefix('messages')->name('messages.')->group(function () {
            Route::livewire('/', 'pages::admin.messages.index')->name('index');
        });

        Route::prefix('newsletter-subscribers')->name('newsletter-subscribers.')->group(function () {
            Route::livewire('/', 'pages::admin.newsletter-subscribers.index')->name('index');
        });

        Route::prefix('coupons')->name('coupons.')->group(function () {
            Route::livewire('/', 'pages::admin.coupons.index')->name('index');
            Route::livewire('create', 'pages::admin.coupons.create')->name('create');
            Route::livewire('{coupon}/edit', 'pages::admin.coupons.edit')->name('edit');
        });

        Route::prefix('users')->name('users.')->group(function () {
            Route::livewire('/', 'pages::admin.users.index')->name('index');
            Route::livewire('create', 'pages::admin.users.create')->name('create');
            Route::livewire('{user}/edit', 'pages::admin.users.edit')->name('edit');
        });

        Route::prefix('customers')->name('customers.')->group(function () {
            Route::livewire('/', 'pages::admin.customers.index')->name('index');
            Route::livewire('show', 'pages::admin.customers.show')->name('show');
        });

        Route::prefix('reports')->name('reports.')->group(function () {
            Route::livewire('/', 'pages::admin.reports.index')->name('index');
        });

        Route::prefix('settings')->name('settings.')->group(function () {
            Route::livewire('/', 'pages::admin.settings.index')->name('index');
        });

        Route::prefix('activity-log')->name('activity-log.')->group(function () {
            Route::livewire('/', 'pages::admin.activity-log.index')->name('index');
        });

        Route::prefix('media')->name('media.')->group(function () {
            Route::livewire('/', 'pages::admin.media.index')->name('index');
        });
    });
});

require __DIR__.'/settings.php';
