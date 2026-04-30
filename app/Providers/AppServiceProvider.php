<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\User;
// use Illuminate\Cache\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Resources\Json\JsonResource;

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
        RateLimiter::for('limit5', function (Request $request) {
            return Limit::perMinute(20)->by($request->user?->id ?: $request->ip());
        });
        JsonResource::withoutWrapping();
    }
}
