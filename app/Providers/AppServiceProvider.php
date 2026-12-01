<?php

namespace App\Providers;

use App\Models\Admin;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Blade;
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
        // @inr($amount) prints a rupee amount with Indian grouping, e.g. ₹1,05,000.
        Blade::directive('inr', fn (string $expression) => "<?php echo e(\\App\\Support\\Money::inr({$expression})); ?>");

        RedirectIfAuthenticated::redirectUsing(function ($request) {
            return $request->is('admin*') ? route('admin.dashboard') : route('home');
        });

        ResetPassword::createUrlUsing(function ($notifiable, string $token) {
            if ($notifiable instanceof Admin) {
                return route('admin.password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()]);
            }

            return url(route('password.reset', ['token' => $token, 'email' => $notifiable->getEmailForPasswordReset()], false));
        });
    }
}
