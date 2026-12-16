<?php

use App\Http\Controllers\BugReportController;
use App\Http\Controllers\PortfolioItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SiteContentController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', [PortfolioItemController::class, 'publicIndex'])->name('home');
Route::get('/portfolio/{portfolioItem}', [PortfolioItemController::class, 'publicShow'])->name('portfolio.show');

// Authenticated admin area (/admin/*)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('dashboard', fn () => view('dashboard'))->middleware('verified')->name('dashboard');

    // Profile Management
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Portfolio Management
    Route::resource('portfolio', PortfolioItemController::class)->names('portfolio')->except('show');

    // Bug Report Management
    Route::resource('bugs', BugReportController::class)->names('bugs')->except('show');

    // Project Management
    Route::resource('projects', ProjectController::class);

    // Site Content Management (CMS)
    Route::get('site-contents', [SiteContentController::class, 'edit'])->name('site-contents.edit');
    Route::put('site-contents', [SiteContentController::class, 'update'])->name('site-contents.update');
});

// Legacy URLs: keep the old paths working with clean redirects
Route::redirect('/dashboard', '/admin/dashboard');
Route::redirect('/profile', '/admin/profile');

require __DIR__.'/auth.php';
