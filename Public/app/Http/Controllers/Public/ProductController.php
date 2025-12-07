<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        return view('public.products.index');
    }

    public function show($slug)
    {
        return view('public.products.show', compact('slug'));
    }

    public function cart()
    {
        return view('public.cart');
    }

    public function cartCount()
    {
        $cart = session('cart', []);
        $count = count($cart);
        $total = 0;
        
        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $total += $product->price * $item['quantity'];
            }
        }
        
        return response()->json([
            'count' => $count,
            'total' => $total
        ]);
    }
}

