<?php

use App\Http\Controllers\Admin\FooterNavController;
use App\Http\Controllers\Admin\FooterSettingsController;
use App\Http\Controllers\Admin\InsightAdminController;
use App\Http\Controllers\Admin\NewsletterAdminController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\NewsletterController;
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

Route::view('/legal/cookie-policy', 'legal.cookie-policy')->name('legal.cookie-policy');
Route::view('/legal/disclaimer', 'legal.disclaimer')->name('legal.disclaimer');
Route::view('/legal/data-protection', 'legal.data-protection')->name('legal.data-protection');
Route::view('/legal/acceptable-use', 'legal.acceptable-use')->name('legal.acceptable-use');
Route::view('/legal/intellectual-property', 'legal.intellectual-property')->name('legal.intellectual-property');
Route::view('/legal/accessibility', 'legal.accessibility')->name('legal.accessibility');
Route::view('/legal/corporate-governance', 'legal.corporate-governance')->name('legal.corporate-governance');

Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/{post}', [InsightController::class, 'show'])->name('insights.show');

Route::post('/partnership-enquiries', [PartnershipEnquiryController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('partnership-enquiries.store');

Route::post('/newsletter', [NewsletterController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('newsletter.subscribe');

Route::view('/newsletter/unsubscribe', 'newsletter.unsubscribe')->name('newsletter.unsubscribe.form');
Route::post('/newsletter/unsubscribe', [NewsletterController::class, 'unsubscribeRequest'])
    ->middleware('throttle:5,1')
    ->name('newsletter.unsubscribe.request');
Route::get('/newsletter/unsubscribe/{subscriber}', [NewsletterController::class, 'confirmUnsubscribe'])
    ->middleware('signed')
    ->name('newsletter.unsubscribe.confirm');
Route::post('/newsletter/unsubscribe/{subscriber}', [NewsletterController::class, 'unsubscribe'])
    ->middleware('signed')
    ->name('newsletter.unsubscribe');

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

    Route::get('dashboard/footer', [FooterSettingsController::class, 'edit'])->name('dashboard.footer.edit');
    Route::put('dashboard/footer', [FooterSettingsController::class, 'update'])->name('dashboard.footer.update');

    Route::get('dashboard/footer/navigation', [FooterNavController::class, 'index'])->name('dashboard.footer.nav.index');
    Route::post('dashboard/footer/navigation/groups', [FooterNavController::class, 'storeGroup'])->name('dashboard.footer.nav.groups.store');
    Route::put('dashboard/footer/navigation/groups/{group}', [FooterNavController::class, 'updateGroup'])->name('dashboard.footer.nav.groups.update');
    Route::delete('dashboard/footer/navigation/groups/{group}', [FooterNavController::class, 'destroyGroup'])->name('dashboard.footer.nav.groups.destroy');
    Route::post('dashboard/footer/navigation/links', [FooterNavController::class, 'storeLink'])->name('dashboard.footer.nav.links.store');
    Route::put('dashboard/footer/navigation/links/{link}', [FooterNavController::class, 'updateLink'])->name('dashboard.footer.nav.links.update');
    Route::delete('dashboard/footer/navigation/links/{link}', [FooterNavController::class, 'destroyLink'])->name('dashboard.footer.nav.links.destroy');

    Route::get('dashboard/footer/subscribers', [NewsletterAdminController::class, 'index'])->name('dashboard.footer.subscribers.index');
    Route::delete('dashboard/footer/subscribers/{subscriber}', [NewsletterAdminController::class, 'destroy'])->name('dashboard.footer.subscribers.destroy');
});
