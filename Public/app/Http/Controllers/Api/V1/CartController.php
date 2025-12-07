<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CartController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $cartId = Str::uuid()->toString();
        $sessionToken = $request->header('X-Session-Token') ?? Str::random(40);

        $cart = Cart::create([
            'session_token' => $sessionToken,
            'user_id' => $request->user()?->id,
            'items' => $request->items,
            'expires_at' => now()->addDays(7),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Panier créé',
            'data' => [
                'cart_id' => $cart->id,
                'session_token' => $cart->session_token,
                'cart' => $cart,
            ],
        ], 201);
    }

    public function show($cartId)
    {
        $cart = Cart::findOrFail($cartId);

        return response()->json([
            'status' => 'success',
            'data' => [
                'cart' => $cart,
            ],
        ]);
    }

    public function update(Request $request, $cartId)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::findOrFail($cartId);
        $cart->update(['items' => $request->items]);

        return response()->json([
            'status' => 'success',
            'message' => 'Panier mis à jour',
            'data' => [
                'cart' => $cart,
            ],
        ]);
    }

    public function destroy($cartId)
    {
        $cart = Cart::findOrFail($cartId);
        $cart->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Panier supprimé',
        ]);
    }
}








