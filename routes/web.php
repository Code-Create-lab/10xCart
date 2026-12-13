<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\Admin\VisitorController;
use App\Http\Controllers\EngagementCountController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\VisitCountController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home.index')->name('home');

// Portfolio for clients: shared by link only (not linked from the site, noindex). Content: config/work.php
Route::view('/work', 'pages.work.index')->name('work');

// Legal pages, linked from the footer and the cookie banner (config/site.php → legal)
Route::view('/privacy-policy', 'pages.legal.privacy')->name('privacy');
Route::view('/terms', 'pages.legal.terms')->name('terms');

// Quote form (top of the home page) and contact form
Route::post('/contact', [LeadController::class, 'store'])
    ->name('lead.store');

// A fresh CSRF token for the lead forms. Current browsers pass Laravel's CSRF check through their Sec-Fetch-Site header,
// but older ones (e.g. iPhones on iOS 15) need the token, which expires with the session. When such a browser is refused
// with 419 because the page stayed open too long, 10xcart.js fetches a token here and sends the form once more.
Route::get('/csrf-token', fn () => response()->json(['token' => csrf_token()])->header('Cache-Control', 'no-store'))
    ->name('csrf-token');

// Visitor tracking beacon: stores nothing unless analytics cookies were accepted
// (CSRF-exempt in bootstrap/app.php because navigator.sendBeacon cannot send the token)
Route::post('/t', [TrackingController::class, 'store'])
    ->name('track');

// Anonymous visit counter (admin dashboard → "All visits"): sent when a visit starts, with or without cookie
// consent. Stores only daily totals, never an IP address, cookie or ID (CSRF-exempt like "t")
Route::post('/c', [VisitCountController::class, 'store'])
    ->name('count');

// Anonymous engagement counter (admin dashboard → "All visits: scroll depth" etc.): scroll depth, sections, time on
// the page and contact taps, with or without cookie consent. Stores only daily totals (CSRF-exempt like "t")
Route::post('/e', [EngagementCountController::class, 'store'])
    ->name('engagement');

/*
| Admin panel (/admin). Create a login with: php artisan admin:create you@example.com
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'create'])->name('login');
        Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::get('/visitors', [VisitorController::class, 'index'])->name('visitors.index');
        Route::get('/visitors/{visitor}', [VisitorController::class, 'show'])->name('visitors.show');
        Route::get('/leads', [AdminLeadController::class, 'index'])->name('leads.index');
        Route::get('/leads/{lead}', [AdminLeadController::class, 'show'])->name('leads.show');
    });
});
