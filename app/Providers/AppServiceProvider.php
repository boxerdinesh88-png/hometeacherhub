<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Events\Login;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        // Used by routes: middleware('can:admin')
        Gate::define('admin', fn (User $user) => $user->isAdmin() && $user->isStaff());
        Gate::define('staff', fn (User $user) => $user->isStaff());

        // "teachers.list" and the like come from the staff member's roles.
        Gate::before(fn (User $user, string $ability) => str_contains($ability, '.') ? $user->allowed($ability) : null);

        // Feeds the Recent Logins page.
        Event::listen(Login::class, fn (Login $e) => $e->user->forceFill(['last_login_at' => now()])->saveQuietly());
    }
}
