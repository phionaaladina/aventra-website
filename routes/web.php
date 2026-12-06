<?php

use App\Http\Controllers\DeployController;
use App\Http\Controllers\EnquiryController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\SitemapController;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/services', 'services')->name('services');
Route::view('/tour-packages', 'tours')->name('tours');
Route::view('/safaris', 'safaris')->name('safaris');
Route::view('/study-abroad', 'study-abroad')->name('study-abroad');
Route::view('/paid-hospitality-internships', 'internships')->name('internships');
Route::get('/paid-hospitality-internships/{programme}', [InternshipController::class, 'show'])->name('internships.show');
Route::view('/faqs', 'faqs')->name('faqs');
Route::view('/contact', 'contact')->name('contact');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

// The old Programs page was split between Study Abroad and Our Services
Route::permanentRedirect('/programs', '/study-abroad')->name('programs');

Route::post('/enquiries', [EnquiryController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('enquiries.store');

// Called by the GitHub deploy workflow; protected by the DEPLOY_TOKEN in .env instead of a CSRF token
Route::post('/deploy', DeployController::class)
    ->middleware('throttle:5,1')
    ->withoutMiddleware(PreventRequestForgery::class)
    ->name('deploy');
