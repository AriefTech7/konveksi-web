<?php

namespace App\Providers;

use App\Models\customer as Customer;
use App\Models\Faq;
use App\Models\katalog as Katalog;
use App\Models\katalog_bahan as KatalogBahan;
use App\Models\kategori_produk as KategoriProduk;
use App\Models\KategoriKeuangan;
use App\Models\Order;
use App\Models\portfolio as Portfolio;
use App\Models\RequestPesanan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use App\Observers\OrderObserver;
use App\Observers\TransaksiKeuanganObserver;
use App\Policies\CustomerPolicy;
use App\Policies\FaqPolicy;
use App\Policies\KatalogBahanPolicy;
use App\Policies\KatalogPolicy;
use App\Policies\KategoriKeuanganPolicy;
use App\Policies\KategoriProdukPolicy;
use App\Policies\OrderPolicy;
use App\Policies\PortfolioPolicy;
use App\Policies\RequestPesananPolicy;
use App\Policies\TransaksiKeuanganPolicy;
use App\Services\WhatsappLinkService;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Support\Facades\Gate;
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
        View::composer('layouts.footer', function (ViewContract $view): void {
            $view->with('whatsappPhoneNumber', app(WhatsappLinkService::class)->phoneNumber());
        });

        Gate::before(fn (User $user): ?bool => $user->isAdmin() ? true : null);
        Gate::policy(Customer::class, CustomerPolicy::class);
        Gate::policy(Katalog::class, KatalogPolicy::class);
        Gate::policy(KategoriProduk::class, KategoriProdukPolicy::class);
        Gate::policy(KatalogBahan::class, KatalogBahanPolicy::class);
        Gate::policy(Portfolio::class, PortfolioPolicy::class);
        Gate::policy(Faq::class, FaqPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(RequestPesanan::class, RequestPesananPolicy::class);
        Gate::policy(TransaksiKeuangan::class, TransaksiKeuanganPolicy::class);
        Gate::policy(KategoriKeuangan::class, KategoriKeuanganPolicy::class);
        TransaksiKeuangan::observe(TransaksiKeuanganObserver::class);
        Order::observe(OrderObserver::class);
        Gate::define('approve-order-quote', fn (User $user): bool => $user->isAdmin());
        Gate::define('verify-order-payment', fn (User $user): bool => $user->isAdmin());
        Gate::define('cancel-quoted-order', fn (User $user): bool => $user->isAdmin());
    }
}
