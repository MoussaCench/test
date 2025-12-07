<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProducerProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::where('producer_id', $request->user()->id)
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string',
            'stock' => 'required|integer|min:0',
            'whatsapp_number' => 'nullable|string',
        ]);

        $product = Product::create([
            'producer_id' => $request->user()->id,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . Str::random(6),
            'description' => $validated['description'],
            'short_description' => $validated['short_description'] ?? null,
            'long_description' => $validated['long_description'] ?? null,
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'stock' => $validated['stock'],
            'whatsapp_number' => $validated['whatsapp_number'] ?? null,
            'status' => 'pending',
            'is_active' => true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Produit créé avec succès',
            'data' => [
                'product' => $product->load(['category', 'producer']),
            ],
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $product = Product::where('producer_id', $request->user()->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'category_id' => 'sometimes|exists:categories,id',
            'description' => 'sometimes|string',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ]);

        $product->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Produit mis à jour',
            'data' => [
                'product' => $product->load(['category', 'producer']),
            ],
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $product = Product::where('producer_id', $request->user()->id)->findOrFail($id);
        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Produit supprimé',
        ]);
    }

    public function orders(Request $request)
    {
        $producerId = $request->user()->id;
        
        $orders = Order::whereHas('items.product', function($query) use ($producerId) {
            $query->where('producer_id', $producerId);
        })
        ->with(['items.product', 'client'])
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

