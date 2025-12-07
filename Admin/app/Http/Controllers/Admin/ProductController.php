<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Services\AdminLogService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = Product::with(['producer', 'category']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('producer', function($q) use ($search) {
                      $q->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par catégorie
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = \App\Models\Category::where('is_active', true)->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function show($id)
    {
        $product = Product::with(['producer', 'category'])
            ->findOrFail($id);

        return view('admin.products.show', compact('product'));
    }

    public function approve($id)
    {
        $product = Product::findOrFail($id);
        
        // Si le produit a des modifications en attente, les appliquer
        if ($product->has_pending_changes && $product->pending_data) {
            $pendingData = $product->pending_data;
            
            // Appliquer les modifications en attente
            $product->update([
                'category_id' => $pendingData['category_id'] ?? $product->category_id,
                'name' => $pendingData['name'] ?? $product->name,
                'slug' => $pendingData['slug'] ?? $product->slug,
                'short_description' => $pendingData['short_description'] ?? $product->short_description,
                'long_description' => $pendingData['long_description'] ?? $product->long_description,
                'price' => $pendingData['price'] ?? $product->price,
                'stock' => $pendingData['stock'] ?? $product->stock,
                'unit' => $pendingData['unit'] ?? $product->unit,
                'images' => $pendingData['images'] ?? $product->images,
                'status' => 'published',
                'is_approved' => true,
                'has_pending_changes' => false,
                'pending_data' => null,
                'modification_rejected' => false, // Réinitialiser le flag
            ]);

            // Logger l'action
            AdminLogService::logProductApproved($product, request());

            return back()->with('success', 'Modifications approuvées et appliquées. Le produit a été mis à jour.');
        } else {
            // Produit normal sans modifications en attente
            $product->update([
                'status' => 'published',
                'is_approved' => true,
            ]);

            // Logger l'action
            AdminLogService::logProductApproved($product, request());

            return back()->with('success', 'Produit approuvé et publié.');
        }
    }

    public function reject(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // Si le produit a des modifications en attente, les annuler
        if ($product->has_pending_changes && $product->pending_data) {
            // Annuler les modifications en attente et remettre le produit à son état précédent
            // Le produit reste publié (status='published') pour qu'il reste visible dans le catalogue
            // On garde is_approved à true pour indiquer que c'était une modification rejetée (pas un ajout)
            // On met modification_rejected à true pour identifier les modifications rejetées
            $product->update([
                'has_pending_changes' => false,
                'pending_data' => null,
                'status' => 'published', // Rester publié pour rester visible dans le catalogue
                'is_approved' => true, // Garder à true pour indiquer que c'était une modification (pas un ajout)
                'modification_rejected' => true, // Flag pour identifier les modifications rejetées
            ]);

            // Logger l'action
            AdminLogService::logProductRejected($product, $request);

            return back()->with('success', 'Modifications rejetées. Le produit reste visible dans le catalogue avec l\'ancienne version.');
        } else {
            // Produit normal sans modifications en attente - rejet complet (ajout rejeté)
            $product->update([
                'status' => 'rejected',
                'is_approved' => false,
            ]);

            // Logger l'action
            AdminLogService::logProductRejected($product, $request);

            return back()->with('success', 'Produit rejeté.');
        }
    }

    public function edit($id)
    {
        $product = Product::with(['producer', 'category'])
            ->findOrFail($id);
        $categories = \App\Models\Category::where('is_active', true)->get();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Sauvegarder les anciennes valeurs pour le log
        $oldValues = $product->only(['name', 'price', 'stock', 'status', 'is_active']);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'nullable|string',
            'short_description' => 'nullable|string|max:500',
            'long_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'origine' => 'nullable|string|max:255',
            'is_active' => 'boolean',
            'status' => 'required|in:pending,published,rejected',
        ]);

        // Générer un nouveau slug si le nom a changé
        if ($product->name !== $validated['name']) {
            $validated['slug'] = \Str::slug($validated['name']) . '-' . $product->id;
        }

        // Réinitialiser le flag modification_rejected si le produit est modifié par l'admin
        $validated['modification_rejected'] = false;

        $product->update($validated);

        // Calculer les changements pour le log
        $changes = [];
        foreach ($oldValues as $key => $oldValue) {
            if (isset($validated[$key]) && $validated[$key] != $oldValue) {
                $changes[$key] = [
                    'old' => $oldValue,
                    'new' => $validated[$key],
                ];
            }
        }

        // Logger l'action
        AdminLogService::logProductUpdated($product, $changes, $request);

        return redirect()->route('admin.products.show', $product->id)
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $productName = $product->name;
        
        // Supprimer les images du storage si nécessaire
        if ($product->images && is_array($product->images)) {
            foreach ($product->images as $image) {
                if ($image && str_contains($image, '/storage/')) {
                    $relativePath = str_replace('/storage/', '', $image);
                    $publicPath = base_path('../Public/storage/app/public/' . $relativePath);
                    $adminPath = storage_path('app/public/' . $relativePath);
                    
                    if (file_exists($publicPath)) {
                        @unlink($publicPath);
                    }
                    if (file_exists($adminPath)) {
                        @unlink($adminPath);
                    }
                }
            }
        }
        
        // Logger l'action avant la suppression
        AdminLogService::logProductDeleted($product, request());
        
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Le produit \"{$productName}\" a été supprimé avec succès.");
    }
}
