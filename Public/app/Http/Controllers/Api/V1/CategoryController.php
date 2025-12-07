<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)
            ->withCount('products')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'categories' => $categories,
            ],
        ]);
    }

    public function show($id)
    {
        $category = Category::where('is_active', true)
            ->with(['products' => function($query) {
                $query->where('status', 'published')
                      ->where('is_active', true)
                      ->latest()
                      ->limit(10);
            }])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => [
                'category' => $category,
            ],
        ]);
    }
}








