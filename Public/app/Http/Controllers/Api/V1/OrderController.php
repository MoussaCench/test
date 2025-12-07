<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|exists:carts,id',
            'shipping_address' => 'required|array',
            'phone' => 'required|string',
            'payment_method' => 'required|in:cod,mobile_money',
            'notes' => 'nullable|string',
        ]);

        $cart = Cart::findOrFail($request->cart_id);
        $user = $request->user();

        // Calculer le total
        $total = 0;
        foreach ($cart->items as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            $total += $product->price * $item['quantity'];
        }

        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'client_id' => $user?->id,
            'customer_name' => $user?->name ?? $request->customer_name,
            'customer_email' => $user?->email ?? $request->customer_email,
            'customer_phone' => $request->phone,
            'customer_address' => $request->shipping_address['address'] ?? null,
            'shipping_address' => $request->shipping_address,
            'status' => 'new',
            'total' => $total,
            'total_amount' => $total,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
        ]);

        // Créer les items de commande
        foreach ($cart->items as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'price' => $product->price,
                'subtotal' => $product->price * $item['quantity'],
            ]);
        }

        // Supprimer le panier
        $cart->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Commande créée avec succès',
            'data' => [
                'order' => $order->load('items.product'),
            ],
        ], 201);
    }

    public function show($id)
    {
        $order = Order::with(['items.product', 'client'])->findOrFail($id);
        
        // Vérifier les permissions
        $user = request()->user();
        if ($user && $user->role !== 'admin' && $order->client_id !== $user->id) {
            return response()->json([
                'status' => 'error',
                'message' => 'Accès refusé',
            ], 403);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'order' => $order,
            ],
        ]);
    }

    public function userOrders(Request $request, $userId)
    {
        $user = $request->user();
        
        if ($user->id != $userId && $user->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Accès refusé',
            ], 403);
        }

        $orders = Order::where('client_id', $userId)
            ->with('items.product')
            ->latest()
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'orders' => $orders->items(),
                'meta' => [
                    'current_page' => $orders->currentPage(),
                    'last_page' => $orders->lastPage(),
                    'total' => $orders->total(),
                ],
            ],
        ]);
    }
}








