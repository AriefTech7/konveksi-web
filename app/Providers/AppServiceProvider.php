<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Observers\OrderObserver;
use App\Observers\TransaksiKeuanganObserver;
use Illuminate\Support\Facades\Gate;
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
        Gate::before(fn (User $user): ?bool => $user->isSuperAdmin() ? true : null);
        TransaksiKeuangan::observe(TransaksiKeuanganObserver::class);
        Order::observe(OrderObserver::class);
        Gate::define('approve-order-quote', fn (User $user): bool => $user->isFinanceAdmin());
        Gate::define('verify-order-payment', fn (User $user): bool => $user->isFinanceAdmin());
        Gate::define('cancel-quoted-order', fn (User $user): bool => $user->isFinanceAdmin());
    }
}
