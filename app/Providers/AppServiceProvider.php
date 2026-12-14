<?php

namespace App\Providers;

use App\View\Composers\FooterComposer;
use Illuminate\Support\Facades\Gate;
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

        Gate::define('manage-legal', fn ($user) => $user->canEditLegal());
        Gate::define('publish-legal', fn ($user) => $user->canPublishLegal());
    }
}
