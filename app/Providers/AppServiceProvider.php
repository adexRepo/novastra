<?php

namespace App\Providers;

use App\Services\CompanySettings;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(CompanySettings::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('admin-login', function (Request $request): Limit {
            $username = Str::lower(trim((string) $request->input('username')));

            return Limit::perMinutes(5, 10)
                ->by(($username ?: 'unknown').'|'.$request->ip())
                ->response(function (Request $request, array $headers) {
                    return response()->view('errors.429', [
                        'retryAfterSeconds' => (int) ($headers['Retry-After'] ?? 300),
                        'returnUrl' => route('admin.login'),
                        'returnLabel' => 'Kembali ke login admin',
                    ], 429, $headers);
                });
        });

        View::composer('*', function ($view): void {
            $view->with('companySettings', app(CompanySettings::class)->all());
        });
    }
}
