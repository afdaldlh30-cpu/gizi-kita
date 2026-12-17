<?php

namespace App\Providers;

use App\Models\Food;
use App\Policies\UserFoodPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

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
        Gate::policy(Food::class, UserFoodPolicy::class);

        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers()->symbols());
    }
}
