<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_producers' => User::where('role', 'producer')->count(),
            'total_products' => Product::count(),
            'pending_products' => Product::where('status', 'pending')->count(),
            'published_products' => Product::where('status', 'published')->where('is_approved', true)->count(),
            'total_orders' => Order::count(),
            'new_orders' => Order::where('status', 'new')->count(),
            'total_categories' => Category::count(),
        ];

        $recentOrders = Order::with(['orderItems.product', 'client'])
            ->latest()
            ->take(10)
            ->get();

        $pendingProducts = Product::where('status', 'pending')
            ->with(['producer', 'category'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentOrders', 'pendingProducts'));
    }
}


