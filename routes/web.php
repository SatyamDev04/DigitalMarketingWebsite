<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ─── Public Routes ───────────────────────────────────────────────────────────

Route::get('/', [HomeController::class, 'index'])->name('home');

// Static pages
Route::prefix('')->name('page.')->group(function () {
    Route::get('/about',                [PageController::class, 'about'])->name('about');
    Route::get('/services',             [PageController::class, 'services'])->name('services');
    Route::get('/privacy-policy',       [PageController::class, 'privacy'])->name('privacy');
    Route::get('/terms-conditions',     [PageController::class, 'terms'])->name('terms');
    Route::get('/disclaimer',           [PageController::class, 'disclaimer'])->name('disclaimer');
    Route::get('/refund-policy',        [PageController::class, 'refund'])->name('refund');
    Route::get('/cancellation-policy',  [PageController::class, 'cancellation'])->name('cancellation');
    Route::get('/service-delivery',     [PageController::class, 'delivery'])->name('delivery');
    Route::get('/cookie-policy',        [PageController::class, 'cookie'])->name('cookie');
});

// Contact
Route::get('/contact',    [ContactController::class, 'show'])->name('contact');
Route::post('/contact',   [ContactController::class, 'store'])->name('contact.store');

// Newsletter
Route::post('/newsletter/subscribe', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');

// Blog
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/',         [BlogController::class, 'index'])->name('index');
    Route::get('/{slug}',   [BlogController::class, 'show'])->name('show');
});

// ─── Admin Routes (Protected) ─────────────────────────────────────────────────

Route::prefix('admin')->name('admin.')->middleware(['auth.admin'])->group(function () {
    Route::get('/',             [AdminController::class, 'dashboard'])->name('dashboard');

    // Leads
    Route::get('/leads',        [AdminController::class, 'leads'])->name('leads');
    Route::delete('/leads/{id}',[AdminController::class, 'deleteLead'])->name('leads.delete');

    // Blog CRUD
    Route::get('/posts',            [AdminController::class, 'posts'])->name('posts');
    Route::get('/posts/create',     [AdminController::class, 'createPost'])->name('posts.create');
    Route::post('/posts',           [AdminController::class, 'storePost'])->name('posts.store');
    Route::get('/posts/{id}/edit',  [AdminController::class, 'editPost'])->name('posts.edit');
    Route::put('/posts/{id}',       [AdminController::class, 'updatePost'])->name('posts.update');
    Route::delete('/posts/{id}',    [AdminController::class, 'deletePost'])->name('posts.delete');
});

// Admin Auth
Route::get('/admin/login',  [AdminController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout',[AdminController::class, 'logout'])->name('admin.logout');

// Sitemap
Route::get('/sitemap.xml', [HomeController::class, 'sitemap'])->name('sitemap');
