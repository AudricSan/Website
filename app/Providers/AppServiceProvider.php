<?php

namespace App\Providers;

use App\Support\OverridableFileLoader;
use App\Support\SiteData;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->extend('translation.loader', fn ($loader, $app) => new OverridableFileLoader($app['files'], $loader->paths()));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $contact = SiteData::read('site');

        if (is_string($contact['contact_email'] ?? null) && $contact['contact_email'] !== '') {
            config(['site.contact_email' => $contact['contact_email']]);
        }

        if (is_array($contact['profiles'] ?? null)) {
            config(['site.profiles' => $contact['profiles']]);
        }
    }
}
