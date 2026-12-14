<?php

namespace App\Providers;

use App\Models\Policy;
use App\Models\Post;
use App\Models\User;
use App\Notifications\PageReadyForIndexing;
use App\Services\Seo\SitemapBuilder;
use App\View\Composers\FooterComposer;
use App\View\Composers\SeoComposer;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('components.site.footer', FooterComposer::class);
        View::composer('components.site-layout', SeoComposer::class);

        Gate::define('manage-legal', fn ($user) => $user->canEditLegal());
        Gate::define('publish-legal', fn ($user) => $user->canPublishLegal());
        Gate::define('manage-media', fn ($user) => $user->canEditLegal());
        Gate::define('manage-enquiries', fn ($user) => $user->isAdmin() || $user->role === 'enquiry_manager');

        // Keep the sitemap current whenever publishable content changes.
        $invalidate = fn () => SitemapBuilder::flushCache();
        Post::saved($invalidate);
        Post::deleted($invalidate);
        Policy::saved($invalidate);
        Policy::deleted($invalidate);

        // Notify SEO administrators when content becomes publicly indexable.
        Post::updated(function (Post $post) {
            if ($post->wasChanged('published_at') && $post->published_at) {
                static::notifySeoAdmins($post->title, route('insights.show', $post));
            }
        });
        Policy::updated(function (Policy $policy) {
            if ($policy->wasChanged('status') && $policy->status === Policy::STATUS_PUBLISHED) {
                static::notifySeoAdmins($policy->title, $policy->url());
            }
        });
    }

    private static function notifySeoAdmins(string $label, string $url): void
    {
        try {
            $admins = User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new PageReadyForIndexing($label, $url));
            }
        } catch (\Throwable) {
            // Notification failures must never break a publish action.
        }
    }
}
