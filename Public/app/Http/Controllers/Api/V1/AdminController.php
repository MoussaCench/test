<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\AdminAction;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function pendingProducts()
    {
        $products = Product::where('status', 'pending')
            ->with(['category', 'producer'])
            ->latest()
            ->paginate(15);

        return response()->json([
            'status' => 'success',
            'data' => [
                'products' => $products->items(),
                'meta' => [
                    'current_page' => $products->currentPage(),
                    'last_page' => $products->lastPage(),
                    'total' => $products->total(),
                ],
            ],
        ]);
    }

    public function approveProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $product->update([
            'status' => 'published',
            'is_approved' => true,
        ]);

        // Logger l'action admin
        AdminAction::create([
            'actor_id' => $request->user()->id,
            'action_type' => 'product_approved',
            'actionable_type' => Product::class,
            'actionable_id' => $product->id,
            'meta' => ['reason' => $request->reason ?? null],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Produit approuvé',
            'data' => [
                'product' => $product->load(['category', 'producer']),
            ],
        ]);
    }

    public function rejectProduct(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string',
        ]);

        $product = Product::findOrFail($id);
        $product->update([
            'status' => 'rejected',
            'is_approved' => false,
        ]);

        // Logger l'action admin
        AdminAction::create([
            'actor_id' => $request->user()->id,
            'action_type' => 'product_rejected',
            'actionable_type' => Product::class,
            'actionable_id' => $product->id,
            'meta' => ['reason' => $request->reason],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Produit rejeté',
            'data' => [
                'product' => $product->load(['category', 'producer']),
            ],
        ]);
    }

    public function orders(Request $request)
    {
        $orders = Order::with(['items.product', 'client'])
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

    public function logAction(Request $request)
    {
        $request->validate([
            'action_type' => 'required|string',
            'actionable_type' => 'nullable|string',
            'actionable_id' => 'nullable|integer',
            'meta' => 'nullable|array',
        ]);

        $action = AdminAction::create([
            'actor_id' => $request->user()->id,
            'action_type' => $request->action_type,
            'actionable_type' => $request->actionable_type,
            'actionable_id' => $request->actionable_id,
            'meta' => $request->meta ?? [],
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Action enregistrée',
            'data' => [
                'action' => $action,
            ],
        ], 201);
    }
}








