<?php

use App\Http\Controllers\BugReportController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PortfolioItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SiteContentController;
use App\Http\Controllers\SiteLinkController;
use App\Http\Controllers\TimelineEntryController;
use App\Http\Middleware\TrackPageView;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PortfolioItemController::class, 'publicIndex'])->middleware(TrackPageView::class)->name('home');
Route::get('/portfolio/{portfolioItem}', [PortfolioItemController::class, 'publicShow'])->middleware(TrackPageView::class)->name('portfolio.show');
Route::get('/sitemap.xml', [PortfolioItemController::class, 'sitemap'])->name('sitemap');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

// Authenticated admin area (/admin/*)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->middleware('verified')->name('dashboard');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Portfolio Management
    Route::resource('portfolio', PortfolioItemController::class)->names('portfolio')->except('show');

    // Bug Report Management
    Route::resource('bugs', BugReportController::class)->names('bugs')->except('show');

    // Timeline Management
    Route::resource('timeline', TimelineEntryController::class)->names('timeline')->except('show');

    // Contact Inbox
    Route::resource('messages', ContactMessageController::class)->names('messages')->only(['index', 'show', 'destroy']);
    Route::patch('messages/{message}/read', [ContactMessageController::class, 'markRead'])->name('messages.read');

    // Project Management
    Route::resource('projects', ProjectController::class);

    // Site Content Management (CMS)
    Route::get('site-contents', [SiteContentController::class, 'edit'])->name('site-contents.edit');
    Route::put('site-contents', [SiteContentController::class, 'update'])->name('site-contents.update');

    // Site Links Management
    Route::resource('links', SiteLinkController::class)->names('links')->except('show');
});

// Legacy URLs: keep the old paths working with clean redirects
Route::redirect('/dashboard', '/admin/dashboard');
Route::redirect('/profile', '/admin/profile');

require __DIR__.'/auth.php';
