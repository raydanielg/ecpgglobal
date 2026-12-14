<?php

use App\Http\Controllers\Admin\InsightAdminController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PartnershipEnquiryController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/solutions', 'solutions')->name('solutions');
Route::view('/infrastructure', 'infrastructure')->name('infrastructure');
Route::view('/partnerships', 'partnerships')->name('partnerships');
Route::view('/contact', 'contact')->name('contact');
Route::view('/privacy-policy', 'privacy')->name('privacy-policy');
Route::view('/terms', 'terms')->name('terms');

Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/{post}', [InsightController::class, 'show'])->name('insights.show');

Route::post('/partnership-enquiries', [PartnershipEnquiryController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('partnership-enquiries.store');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::resource('dashboard/insights', InsightAdminController::class)
        ->except('show')
        ->names('dashboard.insights')
        ->parameters(['insights' => 'post']);
});
