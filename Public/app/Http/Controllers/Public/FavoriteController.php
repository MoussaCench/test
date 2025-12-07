<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    /**
     * Afficher la page des favoris
     */
    public function index()
    {
        $favoriteIds = session('favorites', []);
        
        if (!empty($favoriteIds)) {
            $favorites = Product::whereIn('id', $favoriteIds)
                ->where('is_active', true)
                ->where('is_approved', true)
                ->where('status', 'published')
                ->with(['category', 'producer'])
                ->get();
        } else {
            // Retourner une collection vide au lieu d'un tableau
            $favorites = collect();
        }

        return view('public.favorites.index', compact('favorites'));
    }

    /**
     * Ajouter un produit aux favoris
     */
    public function add($productId)
    {
        $product = Product::findOrFail($productId);
        
        $favorites = session('favorites', []);
        
        if (!in_array($productId, $favorites)) {
            $favorites[] = $productId;
            session(['favorites' => $favorites]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Produit ajouté aux favoris',
            'count' => count($favorites)
        ]);
    }

    /**
     * Retirer un produit des favoris
     */
    public function remove($productId)
    {
        $favorites = session('favorites', []);
        
        $favorites = array_values(array_filter($favorites, function($id) use ($productId) {
            return $id != $productId;
        }));
        
        session(['favorites' => $favorites]);

        return response()->json([
            'success' => true,
            'message' => 'Produit retiré des favoris',
            'count' => count($favorites)
        ]);
    }

    /**
     * Toggle favoris (ajouter/retirer)
     */
    public function toggle($productId)
    {
        $product = Product::findOrFail($productId);
        
        $favorites = session('favorites', []);
        
        if (in_array($productId, $favorites)) {
            // Retirer
            $favorites = array_values(array_filter($favorites, function($id) use ($productId) {
                return $id != $productId;
            }));
            $added = false;
        } else {
            // Ajouter
            $favorites[] = $productId;
            $added = true;
        }
        
        session(['favorites' => $favorites]);

        return response()->json([
            'success' => true,
            'added' => $added,
            'message' => $added ? 'Produit ajouté aux favoris' : 'Produit retiré des favoris',
            'count' => count($favorites)
        ]);
    }

    /**
     * Vérifier si un produit est en favoris
     */
    public function check($productId)
    {
        $favorites = session('favorites', []);
        $isFavorite = in_array($productId, $favorites);

        return response()->json([
            'is_favorite' => $isFavorite
        ]);
    }
}

