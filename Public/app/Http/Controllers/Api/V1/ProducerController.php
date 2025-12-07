<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ProducerController extends Controller
{
    public function index()
    {
        $producers = User::where('role', 'producer')
            ->where('is_active', true)
            ->with('producerProfile')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'producers' => $producers,
            ],
        ]);
    }

    public function show($id)
    {
        $producer = User::where('role', 'producer')
            ->where('is_active', true)
            ->with(['producerProfile', 'products' => function($query) {
                $query->where('status', 'published')
                      ->where('is_active', true)
                      ->latest();
            }])
            ->findOrFail($id);

        return response()->json([
            'status' => 'success',
            'data' => [
                'producer' => $producer,
            ],
        ]);
    }
}








