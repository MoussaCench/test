<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isCustomer()) {
                return redirect()->route('public.home')
                    ->with('error', 'Accès réservé aux clients.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Récupérer toutes les commandes pour les statistiques
        $allOrders = Order::where('client_id', $user->id)->get();
        
        // Récupérer les 5 dernières commandes avec leurs items
        $recentOrders = Order::where('client_id', $user->id)
            ->with(['orderItems.product'])
            ->latest()
            ->take(5)
            ->get();

        return view('public.customer.dashboard', [
            'orders' => $recentOrders,
            'allOrders' => $allOrders
        ]);
    }

    public function orders(Request $request)
    {
        $user = Auth::user();
        
        $query = Order::where('client_id', $user->id)
            ->with(['orderItems.product', 'orderItems.product.category']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        if ($request->ajax() || $request->has('ajax')) {
            return view('public.customer.orders-list', compact('orders'))->render();
        }

        return view('public.customer.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $user = Auth::user();
        $order = Order::where('client_id', $user->id)
            ->with(['orderItems.product', 'orderItems.product.category', 'orderItems.product.producer'])
            ->findOrFail($id);

        return view('public.customer.order-show', compact('order'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('public.customer.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
        ], [
            'name.required' => 'Le nom est obligatoire.',
            'email.required' => 'L\'email est obligatoire.',
            'email.email' => 'L\'email doit être une adresse email valide.',
            'email.unique' => 'Cet email est déjà utilisé.',
            'phone.required' => 'Le numéro de téléphone est obligatoire.',
        ]);

        $user->update($validated);

        return redirect()->route('public.customer.profile')
            ->with('success', 'Profil mis à jour avec succès.');
    }
}

