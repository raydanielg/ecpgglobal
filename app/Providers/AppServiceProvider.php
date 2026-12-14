<?php

namespace App\Providers;

use App\Models\EmailLog;
use App\Models\Policy;
use App\Models\Post;
use App\Models\SecurityEvent;
use App\Models\User;
use App\Notifications\PageReadyForIndexing;
use App\Services\Seo\SitemapBuilder;
use App\View\Composers\FooterComposer;
use App\View\Composers\SeoComposer;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Mail\Events\MessageSent;
use Illuminate\Support\Facades\Event;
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
        Gate::define('export-enquiries', fn ($user) => $user->isAdmin());
        Gate::define('manage-users', fn ($user) => $user->canManageUsers());
        Gate::define('manage-settings', fn ($user) => $user->canManageSettings());
        Gate::define('manage-backups', fn ($user) => $user->isSuperAdmin());
        Gate::define('view-security', fn ($user) => $user->isAdmin());
        Gate::define('view-audit', fn ($user) => $user->canViewAudit());
        Gate::define('view-analytics', fn ($user) => $user->isAdmin());
        Gate::define('view-dashboard', fn ($user) => $user->canViewDashboard());

        static::registerAuthEventLogging();
        static::registerMailLogging();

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

    /**
     * Record authentication activity into the security event trail.
     */
    private static function registerAuthEventLogging(): void
    {
        Event::listen(Login::class, function (Login $event) {
            try {
                $user = $event->user;
                if ($user instanceof User) {
                    $user->forceFill(['last_login_at' => now()])->saveQuietly();
                }
                SecurityEvent::create([
                    'user_id' => $user?->getAuthIdentifier(),
                    'type' => SecurityEvent::TYPE_LOGIN,
                    'email' => $user?->email,
                    'ip' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 255),
                    'result' => 'success',
                ]);
            } catch (\Throwable) {
            }
        });

        Event::listen(Failed::class, function (Failed $event) {
            try {
                SecurityEvent::create([
                    'user_id' => $event->user?->getAuthIdentifier(),
                    'type' => SecurityEvent::TYPE_LOGIN_FAILED,
                    'email' => $event->credentials['email'] ?? null,
                    'ip' => request()->ip(),
                    'user_agent' => substr((string) request()->userAgent(), 0, 255),
                    'result' => 'failed',
                ]);
            } catch (\Throwable) {
            }
        });

        Event::listen(Logout::class, function (Logout $event) {
            try {
                SecurityEvent::create([
                    'user_id' => $event->user?->getAuthIdentifier(),
                    'type' => SecurityEvent::TYPE_LOGOUT,
                    'email' => $event->user?->email,
                    'ip' => request()->ip(),
                    'result' => 'success',
                ]);
            } catch (\Throwable) {
            }
        });
    }

    /**
     * Keep a delivery trail of outgoing mail without storing bodies.
     */
    private static function registerMailLogging(): void
    {
        Event::listen(MessageSent::class, function (MessageSent $event) {
            try {
                $to = collect($event->message->getTo() ?? [])->keys()->implode(', ');
                EmailLog::create([
                    'to' => $to ?: 'unknown',
                    'subject' => $event->message->getSubject() ?? '',
                    'status' => 'sent',
                ]);
            } catch (\Throwable) {
            }
        });
    }

    private static function notifySeoAdmins(string $label, string $url): void
    {
        try {
            $admins = User::whereIn('role', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new PageReadyForIndexing($label, $url));
            }
        } catch (\Throwable) {
            // Notification failures must never break a publish action.
        }
    }
}
