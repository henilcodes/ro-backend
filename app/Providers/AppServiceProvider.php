<?php

namespace App\Providers;

use Filament\Facades\Filament;
use Filament\Support\Assets\Css;
use Filament\Support\Facades\FilamentAsset;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('web', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();
            return Limit::perMinute(50)->by($key);
        });

        // Public read API used by the React frontend.
        RateLimiter::for('api', fn (Request $request) => Limit::perMinute(120)->by($request->ip()));

        // Form submissions (contact, booking, newsletter): stop spam bursts.
        RateLimiter::for('api-forms', fn (Request $request) => [
            Limit::perMinute(5)->by($request->ip()),
            Limit::perDay(50)->by($request->ip()),
        ]);

        Filament::registerRenderHook(
            'panels::auth.login.form.after',
            fn() => view('filament.pages.auth.login-page')
        );
        FilamentAsset::register([
            Css::make('style', __DIR__ . '/../../resources/css/app.css'),
        ]);
    }
}
