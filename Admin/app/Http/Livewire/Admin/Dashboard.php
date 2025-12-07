<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;

class Dashboard extends Component
{
    public function render()
    {
        $stats = [
            'total_products' => Product::count(),
            'active_products' => Product::where('status', 'published')->where('is_active', true)->count(),
            'pending_products' => Product::where('status', 'pending')->count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::whereIn('status', ['new', 'pending'])->count(),
            'total_producers' => User::where('role', 'producer')->count(),
            'verified_producers' => User::where('role', 'producer')->whereHas('producerProfile')->count(),
            'total_categories' => Category::count(),
        ];
        
        $recent_orders = Order::latest()->take(5)->get();
        $recent_products = Product::latest()->take(5)->get();
        
        return view('livewire.admin.dashboard', [
            'stats' => $stats,
            'recent_orders' => $recent_orders,
            'recent_products' => $recent_products,
        ]);
    }
}

