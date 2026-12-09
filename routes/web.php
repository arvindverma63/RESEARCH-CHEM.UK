<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

// Media Asset Resolver
Route::get('/airo-assets/{type}/{path}', [MediaController::class, 'resolve'])
    ->where('path', '.*');

// PWA Manifest & Service Worker Routes
Route::get('/manifest.webmanifest', function () {
    return response(file_get_contents(public_path('manifest.webmanifest')), 200, [
        'Content-Type' => 'application/manifest+json; charset=UTF-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
});

Route::get('/site.webmanifest', function () {
    return response(file_get_contents(public_path('site.webmanifest')), 200, [
        'Content-Type' => 'application/manifest+json; charset=UTF-8',
        'Cache-Control' => 'public, max-age=3600',
    ]);
});

Route::get('/sw.js', function () {
    return response(file_get_contents(public_path('sw.js')), 200, [
        'Content-Type' => 'application/javascript; charset=UTF-8',
        'Cache-Control' => 'no-cache, no-store, must-revalidate',
        'Service-Worker-Allowed' => '/',
    ]);
});

// 301 SEO Redirects (Must precede parameterized routes)
Route::redirect('/catalogue', '/peptide-vials', 301);
Route::redirect('/products', '/peptide-vials', 301);
Route::redirect('/peptides', '/peptide-vials', 301);
Route::redirect('/vials', '/peptide-vials', 301);
Route::redirect('/sarms', '/sarms-products', 301);
Route::redirect('/products/mk-677', '/products/mk-677-ibutamoren', 301);
Route::redirect('/products/mk677', '/products/mk-677-ibutamoren', 301);
Route::redirect('/products/mk-677-liquid-60ml', '/products/mk-677-ibutamoren', 301);
Route::redirect('/products/mk-677-liquid', '/products/mk-677-ibutamoren', 301);
Route::redirect('/products/mk-677-ibutamoren-60ml', '/products/mk-677-ibutamoren', 301);

// Main Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peptide-vials', [ProductController::class, 'peptides'])->name('peptides');
Route::get('/sarms-products', [ProductController::class, 'sarms'])->name('sarms');
Route::get('/pen-kits', [ProductController::class, 'penKits'])->name('pen-kits');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

Route::get('/faq', [FaqController::class, 'index'])->name('faq');
Route::get('/coa', [CoaController::class, 'index'])->name('coa');
Route::get('/about-compliance', [ComplianceController::class, 'index'])->name('compliance');
// Old URL: permanent redirect so existing links and search rankings carry over to /about-compliance.
Route::permanentRedirect('/compliance', '/about-compliance');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/contact/captcha', [ContactController::class, 'refreshCaptcha'])->name('contact.captcha');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{slug}/comments', [App\Http\Controllers\BlogCommentController::class, 'store'])->name('blog.comments.store');

Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::get('/order-confirmation', [CartController::class, 'orderConfirmation'])->name('order-confirmation');
Route::get('/checkout/success', [CartController::class, 'success'])->name('checkout.success');
Route::get('/checkout/cancel', [CartController::class, 'cancel'])->name('checkout.cancel');

// Legal & Policies
Route::get('/acceptable-use', fn() => app(LegalController::class)->show('acceptable-use'))->name('legal.acceptable-use');
Route::get('/cookie-policy', fn() => app(LegalController::class)->show('cookie-policy'))->name('legal.cookie-policy');
Route::get('/disclaimer', fn() => app(LegalController::class)->show('disclaimer'))->name('legal.disclaimer');
Route::get('/privacy-policy', fn() => app(LegalController::class)->show('privacy-policy'))->name('legal.privacy-policy');
Route::get('/refund-policy', fn() => app(LegalController::class)->show('refund-policy'))->name('legal.refund-policy');
Route::get('/shipping-policy', fn() => app(LegalController::class)->show('shipping-policy'))->name('legal.shipping-policy');
Route::get('/terms-conditions', fn() => app(LegalController::class)->show('terms-conditions'))->name('legal.terms-conditions');

// ── Admin Portal ──
Route::prefix('admin')->group(function () {
    // Guest Admin Auth
    Route::get('/login', [App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [App\Http\Controllers\Admin\AuthController::class, 'login'])->name('admin.login.submit');
    Route::post('/logout', [App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('admin.logout');

    // Authenticated Admin Area
    Route::middleware([App\Http\Middleware\AdminMiddleware::class])->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);

        // Orders Management
        Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])->name('admin.orders.index');
        Route::get('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'show'])->name('admin.orders.show');
        Route::post('/orders/{id}/status', [App\Http\Controllers\Admin\OrderController::class, 'updateStatus'])->name('admin.orders.status');
        Route::post('/orders/{id}/resend-mail', [App\Http\Controllers\Admin\OrderController::class, 'resendMail'])->name('admin.orders.resend-mail');
        Route::delete('/orders/{id}', [App\Http\Controllers\Admin\OrderController::class, 'destroy'])->name('admin.orders.destroy');

        // Leads & Inquiries Management
        Route::get('/leads', [App\Http\Controllers\Admin\LeadController::class, 'index'])->name('admin.leads.index');
        Route::get('/leads/{id}', [App\Http\Controllers\Admin\LeadController::class, 'show'])->name('admin.leads.show');
        Route::post('/leads/{id}/status', [App\Http\Controllers\Admin\LeadController::class, 'updateStatus'])->name('admin.leads.status');
        Route::delete('/leads/{id}', [App\Http\Controllers\Admin\LeadController::class, 'destroy'])->name('admin.leads.destroy');

        // Product Management
        Route::post('/products/{product}/toggle-stock', [App\Http\Controllers\Admin\ProductController::class, 'toggleStock'])->name('admin.products.toggle-stock');
        Route::post('/products/{product}/toggle-active', [App\Http\Controllers\Admin\ProductController::class, 'toggleActive'])->name('admin.products.toggle-active');
        Route::get('/products/{product}/preview', [App\Http\Controllers\Admin\ProductController::class, 'preview'])->name('admin.products.preview');
        Route::resource('products', App\Http\Controllers\Admin\ProductController::class, [
            'as' => 'admin',
        ]);

        // Blog Management
        Route::post('/blog-upload-image', [App\Http\Controllers\Admin\BlogPostController::class, 'uploadImage'])->name('admin.blog.upload-image');
        Route::resource('blog', App\Http\Controllers\Admin\BlogPostController::class, ['as' => 'admin']);
        Route::patch('/blog/{blog}/toggle', [App\Http\Controllers\Admin\BlogPostController::class, 'togglePublish'])->name('admin.blog.toggle');
        Route::get('/blog-comments', [App\Http\Controllers\Admin\BlogCommentController::class, 'index'])->name('admin.blog-comments.index');
        Route::patch('/blog-comments/{comment}/approve', [App\Http\Controllers\Admin\BlogCommentController::class, 'approve'])->name('admin.blog-comments.approve');
        Route::delete('/blog-comments/{comment}', [App\Http\Controllers\Admin\BlogCommentController::class, 'destroy'])->name('admin.blog-comments.destroy');

        // Settings & Credentials Management
        Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('admin.settings.index');
        Route::put('/settings/profile', [App\Http\Controllers\Admin\SettingController::class, 'updateProfile'])->name('admin.settings.profile');
        Route::put('/settings/password', [App\Http\Controllers\Admin\SettingController::class, 'updatePassword'])->name('admin.settings.password');
        Route::put('/settings/mail', [App\Http\Controllers\Admin\SettingController::class, 'updateMail'])->name('admin.settings.mail');
        Route::post('/settings/mail/test', [App\Http\Controllers\Admin\SettingController::class, 'sendTestMail'])->name('admin.settings.mail.test');
        Route::put('/settings/captcha', [App\Http\Controllers\Admin\SettingController::class, 'updateCaptcha'])->name('admin.settings.captcha');
        Route::put('/settings/sale', [App\Http\Controllers\Admin\SettingController::class, 'updateSale'])->name('admin.settings.sale');
    });
});

// Blog Cover Image Handler (bypasses Flysystem for shared-hosting compatibility)
Route::get('/blog-cover/{path}', function ($path) {
    // Sanitise — allow sub-paths like "blog/file.jpg" but block traversal
    $path = ltrim(str_replace('..', '', $path), '/');
    $locations = [
        storage_path('app/public/blog/' . basename($path)),
        storage_path('app/public/' . $path),
        public_path('assets/images/uploads/' . basename($path)),
    ];
    foreach ($locations as $file) {
        if (file_exists($file) && is_file($file)) {
            return response()->file($file, ['Cache-Control' => 'public, max-age=86400']);
        }
    }
    abort(404);
})->where('path', '.*');

// Uploaded Product Image Handler with Persistent Storage and Safe Fallback
Route::get('/assets/images/uploads/{filename}', function ($filename) {
    // 1. Check storage/app/public/uploads
    $storagePublic = storage_path('app/public/uploads/' . $filename);
    if (file_exists($storagePublic) && is_file($storagePublic)) {
        return response()->file($storagePublic, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    // 2. Check storage/app/uploads
    $storageApp = storage_path('app/uploads/' . $filename);
    if (file_exists($storageApp) && is_file($storageApp)) {
        return response()->file($storageApp, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    // 3. Check public/assets/images/uploads
    $publicUpload = public_path('assets/images/uploads/' . $filename);
    if (file_exists($publicUpload) && is_file($publicUpload)) {
        return response()->file($publicUpload, [
            'Cache-Control' => 'public, max-age=86400',
        ]);
    }

    // 4. Default high-res laboratory vial product shot fallback (never broken!)
    $defaultShot = public_path('assets/images/photorealistic-single-glass-research-via-ATRm5m.png');
    return response()->file($defaultShot, [
        'Cache-Control' => 'no-cache, private',
    ]);
})->where('filename', '.*');
