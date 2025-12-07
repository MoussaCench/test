<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Pagination\Paginator;
use Livewire\Livewire;
use App\Http\Livewire\Admin\Dashboard;
use App\Http\Livewire\Admin\ProductList;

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
        // Définir la locale en français
        App::setLocale('fr');
        
        // Configurer la pagination pour utiliser la vue tailwind personnalisée
        Paginator::defaultView('vendor.pagination.tailwind');
        Paginator::defaultSimpleView('vendor.pagination.simple-tailwind');
        
        // Enregistrer les composants Livewire avec des alias
        Livewire::component('admin.dashboard', Dashboard::class);
        Livewire::component('admin.product-list', ProductList::class);
    }
}
