<?php

use App\Http\Controllers\PartnershipEnquiryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::view('/privacy-policy', 'privacy')->name('privacy-policy');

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
});
