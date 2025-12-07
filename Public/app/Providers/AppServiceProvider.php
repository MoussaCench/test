<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\App;
use Illuminate\Pagination\Paginator;
use Livewire\Livewire;
use App\Http\Livewire\Public\ProductList;
use App\Http\Livewire\Public\ProductDetail;
use App\Http\Livewire\Public\Cart;
use App\Services\PHPMailerService;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enregistrer le service PHPMailer
        $this->app->singleton(PHPMailerService::class, function ($app) {
            return new PHPMailerService();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Définir la locale en français
        App::setLocale('fr');
        
        // Configurer la pagination pour utiliser la vue tailwind personnalisée
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');
        
        // Enregistrer les composants Livewire avec des alias
        Livewire::component('public.product-list', ProductList::class);
        Livewire::component('public.product-detail', ProductDetail::class);
        Livewire::component('public.cart', Cart::class);
        
        // Forcer APP_URL pour les liens de vérification email (port 8002 pour Public)
        $currentUrl = config('app.url');
        if ($currentUrl === 'http://localhost' || str_contains($currentUrl, '127.0.0.1:8001') || str_contains($currentUrl, 'localhost:8001')) {
            config(['app.url' => 'http://127.0.0.1:8002']);
        }
        
        // S'assurer que l'URL est toujours sur le port 8002 pour Public
        if (str_contains($currentUrl, '8001')) {
            config(['app.url' => str_replace(':8001', ':8002', $currentUrl)]);
        }
    }
}
