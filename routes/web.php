<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ModelController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VetrinoFotocameraController;
use App\Http\Controllers\OpsController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminServiceController;
use App\Http\Controllers\Admin\AdminBlogController;
use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminPricingController;

// Homepage
Route::get('/', [HomeController::class, 'index'])->name('home');

// Legacy URL redirects (vecchi URL pre-Laravel ora in 404 — conserva link equity)
Route::redirect('/licenza-immagini', '/', 301);
Route::redirect('/10', '/', 301);

// Service pages
Route::get('/servizi', [ServiceController::class, 'index'])->name('services.index');
Route::get('/servizi/{slug}', [ServiceController::class, 'show'])->name('services.show');

// Model-specific pages
Route::get('/modelli', [ModelController::class, 'index'])->name('models.index');
Route::get('/modelli/{slug}', [ModelController::class, 'show'])->name('models.show');

// Location pages
Route::get('/zone', [ZoneController::class, 'index'])->name('zones.index');
Route::get('/zone/{slug}', [ZoneController::class, 'show'])->name('zones.show');

// Static/content pages
Route::get('/contatti', [ContactController::class, 'index'])->name('contact');
Route::post('/contatti', [ContactController::class, 'store'])->name('contact.store');
Route::get('/chi-siamo', [PageController::class, 'about'])->name('about');
Route::get('/prezzi', [PageController::class, 'pricing'])->name('pricing');
Route::get('/preventivo', [PageController::class, 'quote'])->name('quote');
Route::post('/preventivo', [PageController::class, 'storeQuote'])->name('quote.store');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// SEO
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

// Vetrino fotocamera iPhone (sezione programmatica, prezzo unico 60€)
Route::get('/vetrino-fotocamera-iphone', [VetrinoFotocameraController::class, 'hub'])->name('vetrino-fotocamera.index');
Route::get('/vetrino-fotocamera-iphone/{slug}', [VetrinoFotocameraController::class, 'show'])->name('vetrino-fotocamera.show');

// Ops: reseed protetto da token in header (rate limited anti brute-force)
Route::post('/ops/vetrino-reseed', [OpsController::class, 'vetrinoReseed'])
    ->name('ops.vetrino-reseed')
    ->middleware('throttle:5,1');

// Admin panel
Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::resource('services', AdminServiceController::class);
    Route::resource('blog', AdminBlogController::class);
    Route::resource('reviews', AdminReviewController::class);
    Route::resource('contacts', AdminContactController::class)->only(['index', 'show', 'destroy']);
    Route::resource('pricing', AdminPricingController::class);
});

// Auth routes
require __DIR__.'/auth.php';
