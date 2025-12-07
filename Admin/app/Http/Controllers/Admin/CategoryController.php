<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AdminLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
    }

    public function index(Request $request)
    {
        $query = Category::query();

        // Recherche
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%");
        }

        $categories = $query->latest()->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        $category = Category::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => $request->has('is_active'),
        ]);

        // Logger l'action
        AdminLogService::log(
            'create',
            'category',
            $category->id,
            $category->name,
            "Création de la catégorie \"{$category->name}\"",
            null,
            $request
        );

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie créée avec succès.');
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'is_active' => 'boolean',
        ], [
            'name.required' => 'Le nom de la catégorie est obligatoire.',
            'name.unique' => 'Cette catégorie existe déjà.',
        ]);

        // Sauvegarder les anciennes valeurs
        $oldValues = $category->only(['name', 'is_active']);

        $category->update([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']),
            'is_active' => $request->has('is_active'),
        ]);

        // Calculer les changements
        $changes = [];
        foreach ($oldValues as $key => $oldValue) {
            $newValue = $key === 'is_active' ? $request->has('is_active') : $validated[$key];
            if ($newValue != $oldValue) {
                $changes[$key] = ['old' => $oldValue, 'new' => $newValue];
            }
        }

        // Logger l'action
        AdminLogService::log(
            'update',
            'category',
            $category->id,
            $category->name,
            "Modification de la catégorie \"{$category->name}\"",
            $changes,
            $request
        );

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        
        // Vérifier si la catégorie a des produits
        if ($category->products()->count() > 0) {
            return back()->with('error', 'Impossible de supprimer cette catégorie car elle contient des produits.');
        }

        // Logger l'action avant la suppression
        AdminLogService::log(
            'delete',
            'category',
            $category->id,
            $category->name,
            "Suppression de la catégorie \"{$category->name}\"",
            null,
            request()
        );

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Catégorie supprimée avec succès.');
    }
}
