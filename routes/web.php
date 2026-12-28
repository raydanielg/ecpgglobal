<?php

use App\Http\Controllers\Admin\AdminSearchController;
use App\Http\Controllers\Admin\AnalyticsAdminController;
use App\Http\Controllers\Admin\AuditAdminController;
use App\Http\Controllers\Admin\BackupAdminController;
use App\Http\Controllers\Admin\CommunicationsAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnquiryAdminController;
use App\Http\Controllers\Admin\FooterNavController;
use App\Http\Controllers\Admin\FooterSettingsController;
use App\Http\Controllers\Admin\InsightAdminController;
use App\Http\Controllers\Admin\LaunchCenterController;
use App\Http\Controllers\Admin\LegalAdminController;
use App\Http\Controllers\Admin\MediaLibraryController;
use App\Http\Controllers\Admin\NetworkAdminController;
use App\Http\Controllers\Admin\NewsletterAdminController;
use App\Http\Controllers\Admin\SecurityAdminController;
use App\Http\Controllers\Admin\SettingsAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\AnalyticsEventController;
use App\Http\Controllers\IndexNowKeyController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PartnershipEnquiryController;
use App\Http\Controllers\PolicyController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('/{indexNowKey}.txt', IndexNowKeyController::class)
    ->where('indexNowKey', '[0-9a-f]{32}')
    ->name('indexnow.key');

Route::view('/', 'welcome')->name('home');
Route::view('/about', 'about')->name('about');
Route::view('/business', 'business')->name('business');
Route::view('/solutions', 'solutions')->name('solutions');
Route::view('/infrastructure', 'infrastructure')->name('infrastructure');
Route::view('/network', 'network')->name('network');
Route::view('/partnerships', 'partnerships')->name('partnerships');
Route::view('/partnerships/cargo-agents', 'cargo-agents')->name('cargo-agents');
Route::view('/portal', 'portal')->name('portal');
Route::redirect('/opportunities', '/partnerships', 301)->name('opportunities');
Route::redirect('/cargo-agents', '/partnerships/cargo-agents', 301);
Route::view('/contact', 'contact')->name('contact');

/*
|--------------------------------------------------------------------------
| Legal & Corporate Policies Center
|--------------------------------------------------------------------------
*/
Route::get('/legal', [PolicyController::class, 'index'])->name('legal.index');

foreach ([
    'terms-of-use' => 'terms',
    'privacy-policy' => 'privacy-policy',
    'cookie-policy' => 'legal.cookie-policy',
    'disclaimer' => 'legal.disclaimer',
    'data-protection' => 'legal.data-protection',
    'acceptable-use' => 'legal.acceptable-use',
    'intellectual-property' => 'legal.intellectual-property',
    'accessibility' => 'legal.accessibility',
    'governance' => 'legal.corporate-governance',
] as $path => $name) {
    Route::get('/'.$path, [PolicyController::class, 'show'])
        ->defaults('slug', $path)
        ->name($name);
}

Route::get('/policy/{slug}/pdf', [PolicyController::class, 'pdf'])->name('legal.pdf');

// Fallback for policies created in the admin with non-standard slugs
Route::get('/policies/{slug}', [PolicyController::class, 'show'])->name('legal.policy');

// Redirects from legacy paths
Route::redirect('/terms', '/terms-of-use', 301);
Route::redirect('/legal/terms', '/terms-of-use', 301);
Route::redirect('/legal/terms-of-use', '/terms-of-use', 301);
Route::redirect('/legal/privacy-policy', '/privacy-policy', 301);
Route::redirect('/legal/cookie-policy', '/cookie-policy', 301);
Route::redirect('/legal/disclaimer', '/disclaimer', 301);
Route::redirect('/legal/data-protection', '/data-protection', 301);
Route::redirect('/legal/acceptable-use', '/acceptable-use', 301);
Route::redirect('/legal/intellectual-property', '/intellectual-property', 301);
Route::redirect('/legal/accessibility', '/accessibility', 301);
Route::redirect('/legal/corporate-governance', '/governance', 301);
Route::redirect('/legal/governance', '/governance', 301);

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

// First-party consent-gated analytics beacon — no auth, IP-free, throttled.
Route::post('/analytics/track', [AnalyticsEventController::class, 'store'])
    ->middleware('throttle:120,1')
    ->name('analytics.track');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('dashboard/search', [AdminSearchController::class, 'index'])->name('dashboard.search');
    Route::view('dashboard/pages', 'admin.pages.index')->name('dashboard.pages.index');
    Route::resource('dashboard/network', NetworkAdminController::class)
        ->except('show')
        ->names('dashboard.network')
        ->parameters(['network' => 'location']);
    Route::get('dashboard/analytics', [AnalyticsAdminController::class, 'index'])->middleware('can:view-analytics')->name('dashboard.analytics.index');
    Route::get('dashboard/analytics/export', [AnalyticsAdminController::class, 'export'])->middleware('can:view-analytics')->name('dashboard.analytics.export');
    Route::get('dashboard/communications', [CommunicationsAdminController::class, 'index'])->name('dashboard.communications.index');

    /*
    |--------------------------------------------------------------------------
    | Super Admin — Users, Security, Audit, Settings, Backups
    |--------------------------------------------------------------------------
    */
    Route::middleware('can:manage-users')->group(function () {
        Route::resource('dashboard/users', UserAdminController::class)->names('dashboard.users')->except('show');
        Route::post('dashboard/users/{user}/suspend', [UserAdminController::class, 'suspend'])
            ->middleware('password.confirm')->name('dashboard.users.suspend');
        Route::post('dashboard/users/{user}/reactivate', [UserAdminController::class, 'reactivate'])->name('dashboard.users.reactivate');
    });
    Route::middleware('can:view-security')->group(function () {
        Route::get('dashboard/security', [SecurityAdminController::class, 'index'])->name('dashboard.security.index');
        Route::post('dashboard/security/{user}/revoke-sessions', [SecurityAdminController::class, 'revokeSessions'])->name('dashboard.security.revoke-sessions');
    });
    Route::get('dashboard/audit', [AuditAdminController::class, 'index'])->middleware('can:view-audit')->name('dashboard.audit.index');
    Route::middleware('can:manage-settings')->group(function () {
        Route::get('dashboard/settings', [SettingsAdminController::class, 'index'])->name('dashboard.settings.index');
        Route::put('dashboard/settings', [SettingsAdminController::class, 'update'])->name('dashboard.settings.update');
    });
    Route::middleware('can:manage-backups')->group(function () {
        Route::get('dashboard/backups', [BackupAdminController::class, 'index'])->name('dashboard.backups.index');
        Route::post('dashboard/backups', [BackupAdminController::class, 'store'])->name('dashboard.backups.store');
        Route::delete('dashboard/backups/{file}', [BackupAdminController::class, 'destroy'])->name('dashboard.backups.destroy');
    });

    Route::resource('dashboard/insights', InsightAdminController::class)
        ->except('show')
        ->names('dashboard.insights')
        ->parameters(['insights' => 'post']);

    Route::get('dashboard/legal', [LegalAdminController::class, 'index'])->name('dashboard.legal.index');
    Route::get('dashboard/legal/audit', [LegalAdminController::class, 'audit'])->name('dashboard.legal.audit');
    Route::get('dashboard/legal/create', [LegalAdminController::class, 'create'])->name('dashboard.legal.create');
    Route::post('dashboard/legal', [LegalAdminController::class, 'store'])->name('dashboard.legal.store');
    Route::get('dashboard/legal/{policy}', [LegalAdminController::class, 'edit'])->name('dashboard.legal.edit');
    Route::put('dashboard/legal/{policy}', [LegalAdminController::class, 'update'])->name('dashboard.legal.update');
    Route::delete('dashboard/legal/{policy}', [LegalAdminController::class, 'destroy'])->name('dashboard.legal.destroy');
    Route::post('dashboard/legal/{policy}/publish', [LegalAdminController::class, 'publish'])->name('dashboard.legal.publish');
    Route::post('dashboard/legal/{policy}/unpublish', [LegalAdminController::class, 'unpublish'])->name('dashboard.legal.unpublish');
    Route::get('dashboard/legal/{policy}/preview', [LegalAdminController::class, 'preview'])->name('dashboard.legal.preview');
    Route::get('dashboard/legal/{policy}/revisions', [LegalAdminController::class, 'revisions'])->name('dashboard.legal.revisions');
    Route::post('dashboard/legal/{policy}/revisions/{revision}/restore', [LegalAdminController::class, 'restoreRevision'])->name('dashboard.legal.revisions.restore');
    Route::get('dashboard/legal/{policy}/pdf', [LegalAdminController::class, 'pdf'])->name('dashboard.legal.pdf');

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

    Route::get('dashboard/media', [MediaLibraryController::class, 'index'])->name('dashboard.media.index');
    Route::get('dashboard/media/{asset}/edit', [MediaLibraryController::class, 'edit'])->name('dashboard.media.edit');
    Route::put('dashboard/media/{asset}', [MediaLibraryController::class, 'update'])->name('dashboard.media.update');
    Route::post('dashboard/media/{asset}/approve', [MediaLibraryController::class, 'approve'])->name('dashboard.media.approve');
    Route::post('dashboard/media/{asset}/reject', [MediaLibraryController::class, 'reject'])->name('dashboard.media.reject');
    Route::post('dashboard/media/{asset}/replace', [MediaLibraryController::class, 'replace'])->name('dashboard.media.replace');

    Route::get('dashboard/enquiries', [EnquiryAdminController::class, 'index'])->name('dashboard.enquiries.index');
    Route::get('dashboard/enquiries/export', [EnquiryAdminController::class, 'export'])->name('dashboard.enquiries.export');
    Route::get('dashboard/enquiries/{enquiry}', [EnquiryAdminController::class, 'show'])->name('dashboard.enquiries.show');
    Route::put('dashboard/enquiries/{enquiry}', [EnquiryAdminController::class, 'update'])->name('dashboard.enquiries.update');

    /*
    |--------------------------------------------------------------------------
    | Website Launch & Google Indexing Center
    |--------------------------------------------------------------------------
    */
    Route::get('dashboard/launch', [LaunchCenterController::class, 'index'])->name('dashboard.launch.index');
    Route::put('dashboard/launch/domain', [LaunchCenterController::class, 'updateDomain'])->name('dashboard.launch.domain');
    Route::put('dashboard/launch/verification', [LaunchCenterController::class, 'updateVerification'])->name('dashboard.launch.verification');
    Route::post('dashboard/launch/service-account', [LaunchCenterController::class, 'uploadServiceAccount'])->name('dashboard.launch.service-account');
    Route::delete('dashboard/launch/service-account', [LaunchCenterController::class, 'deleteServiceAccount'])->name('dashboard.launch.service-account.delete');
    Route::post('dashboard/launch/gsc/refresh', [LaunchCenterController::class, 'refreshGsc'])->name('dashboard.launch.gsc.refresh');
    Route::post('dashboard/launch/gsc/submit-sitemap', [LaunchCenterController::class, 'submitSitemap'])->name('dashboard.launch.gsc.submit-sitemap');
    Route::post('dashboard/launch/inspect', [LaunchCenterController::class, 'inspectUrl'])->name('dashboard.launch.inspect');
    Route::post('dashboard/launch/audit', [LaunchCenterController::class, 'runAudit'])->name('dashboard.launch.audit');
    Route::post('dashboard/launch/indexnow', [LaunchCenterController::class, 'submitIndexNow'])->name('dashboard.launch.indexnow');
    Route::post('dashboard/launch/infra', [LaunchCenterController::class, 'refreshInfra'])->name('dashboard.launch.infra');
    Route::post('dashboard/launch/checks', [LaunchCenterController::class, 'runChecks'])->name('dashboard.launch.checks');
    Route::post('dashboard/launch/checks/{item}/confirm', [LaunchCenterController::class, 'confirmItem'])->name('dashboard.launch.checks.confirm');
    Route::post('dashboard/launch/checks/{item}/unconfirm', [LaunchCenterController::class, 'unconfirmItem'])->name('dashboard.launch.checks.unconfirm');
    Route::post('dashboard/launch/robots', [LaunchCenterController::class, 'writeRobots'])->name('dashboard.launch.robots');
    Route::post('dashboard/launch/notify', [LaunchCenterController::class, 'notifyAdmins'])->name('dashboard.launch.notify');
});
