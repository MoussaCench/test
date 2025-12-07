<?php

namespace App\Http\Livewire\Public;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;
use App\Models\Category;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $categoryFilter = '';
    public $sortBy = 'latest';
    public $limit = null;

    public function addToCart($productId)
    {
        // Empêcher les producteurs d'ajouter au panier
        if (auth()->check() && auth()->user()->isProducer()) {
            session()->flash('error', 'Les producteurs ne peuvent pas ajouter de produits au panier.');
            return;
        }

        $product = Product::find($productId);
        
        if (!$product || $product->stock <= 0) {
            session()->flash('error', 'Produit non disponible');
            return;
        }

        $cart = session('cart', []);
        
        // Vérifier si le produit est déjà dans le panier
        $found = false;
        foreach ($cart as $key => $item) {
            if ($item['product_id'] == $productId) {
                $cart[$key]['quantity'] += 1;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $cart[] = [
                'product_id' => $productId,
                'quantity' => 1,
            ];
        }
        
        session(['cart' => $cart]);
        $this->dispatch('cart-updated');
        session()->flash('message', 'Produit ajouté au panier !');
    }

    protected $queryString = [
        'search' => ['except' => ''],
        'categoryFilter' => ['except' => ''],
        'sortBy' => ['except' => 'latest'],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::where('status', 'published')
            ->where('is_active', true)
            ->with(['category', 'producer']);

        if ($this->search) {
            $query->where(function($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->categoryFilter) {
            $query->where('category_id', $this->categoryFilter);
        }

        switch ($this->sortBy) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            default:
                $query->latest();
        }

        $perPage = $this->limit ?? 12;
        $products = $query->paginate($perPage);
        $categories = Category::where('is_active', true)->get();

        return view('livewire.public.product-list', [
            'products' => $products,
            'categories' => $categories,
        ]);
    }
}

