<?php

namespace App\Providers;

use App\Models\Page;
use App\Models\Setting;
use App\View\Composers\FrontendLayoutComposer;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;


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
        Paginator::useBootstrapFive();
        
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }
        
        View::composer('*', function ($view) {
            // Error views must render even when the database is unavailable.
            if (str_starts_with($view->name(), 'errors.') || str_starts_with($view->name(), 'errors::')) {
                return;
            }

            $view->with('globalSetting', Setting::query()->first());
        });

        foreach (Page::WEBSITE_ROUTES as $slug => $page) {
            View::composer('frontend.pages.'.$page, function ($view) use ($slug) {
                $managedPage = Page::query()->where('slug', $slug)->first();
                $view->with('managedPage', $managedPage);

                if ($slug !== 'home') {
                    $heading = trim((string) $managedPage?->title);
                    $view->with('heroHeading', $heading === '' ? [] : preg_split('/\s+(?=\S+(?:\s+\S+)?$)/u', $heading, 2));
                }
            });
        }

        View::composer('layout.frontend', FrontendLayoutComposer::class);
    }
}
