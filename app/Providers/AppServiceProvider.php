<?php

namespace App\Providers;

use App\Cms\Blueprints;
use App\Models\Page;
use Illuminate\Support\Facades\URL;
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
        // The live site is served over https (aventraug.com); make every generated link and asset use it,
        // even when the host's proxy talks to the app over plain http
        if ($this->app->isProduction()) {
            URL::forceScheme('https');
        }

        // Each page view (named after its slug, e.g. "home") gets its editable content as $page
        $pageViews = array_values(array_diff(array_keys(Blueprints::all()), [Page::SITE]));

        View::composer($pageViews, fn ($view) => $view->with('page', Page::forSlug($view->name())));

        // Site-wide settings (contact details, footer, shared sections) for the layout and every partial
        View::composer(['layouts.*', 'partials.*', 'sections.*', 'components.*'], fn ($view) => $view->with('site', Page::site()));
    }
}
