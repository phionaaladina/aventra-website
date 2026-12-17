<?php

namespace App\Providers;

use App\Cms\Blueprints;
use App\Models\Page;
use App\Notifications\AdminPasswordReset;
use Filament\Auth\Notifications\ResetPassword;
use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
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
        // The admin "Forgot password?" email goes out straight away instead of waiting in the queue
        $this->app->bind(ResetPassword::class, AdminPasswordReset::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sites served over https (the live aventraug.com and the test copy): make every generated link and
        // asset use it, even when the host's proxy talks to the app over plain http
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }

        // "php artisan optimize" also makes the light copies of any new photos
        $this->optimizes(optimize: 'photos:optimise', key: 'photos');

        // A test copy must never email the office or real clients (the automated tests fake email themselves)
        if (! $this->app->isProduction() && ! $this->app->runningUnitTests()) {
            $this->keepTestCopyEmailsAway();
        }

        // Each page view (named after its slug, e.g. "home") gets its editable content as $page
        $pageViews = array_values(array_diff(array_keys(Blueprints::all()), [Page::SITE]));

        View::composer($pageViews, fn ($view) => $view->with('page', Page::forSlug($view->name())));

        // Site-wide settings (contact details, footer, shared sections) for the layout and every partial
        View::composer(['layouts.*', 'partials.*', 'sections.*', 'components.*'], fn ($view) => $view->with('site', Page::site()));
    }

    /**
     * Outside the live site, every email goes only to MAIL_TEST_RECIPIENT (or, without one, only to the log),
     * and its subject starts with "[TEST]".
     */
    public function keepTestCopyEmailsAway(): void
    {
        $testRecipient = config('mail.test_recipient');

        if (filled($testRecipient)) {
            Mail::alwaysTo($testRecipient);
        } else {
            config(['mail.default' => 'log']);
        }

        Event::listen(MessageSending::class, function (MessageSending $event): void {
            $event->message->subject('[TEST] '.$event->message->getSubject());
        });
    }
}
