<?php

namespace App\Http\Livewire\Public;

use Livewire\Component;
use App\Models\Product;

class ProductDetail extends Component
{
    public $product;
    public $quantity = 1;
    public $selectedImage = 0;

    public function mount($slug)
    {
        // Permettre au producteur de voir ses propres produits même s'ils ne sont pas publiés
        $query = Product::where('slug', $slug)
            ->with(['category', 'producer']);
        
        // Si l'utilisateur est connecté et est le producteur du produit, on ne filtre pas par statut
        if (auth()->check() && auth()->user()->isProducer()) {
            $query->where(function($q) {
                $q->where('status', 'published')
                  ->where('is_active', true)
                  ->orWhere('producer_id', auth()->id());
            });
        } else {
            // Pour les autres utilisateurs, seulement les produits publiés
            $query->where('status', 'published')
                  ->where('is_active', true);
        }
        
        $this->product = $query->firstOrFail();
        
        // Incrémenter les vues seulement si le produit est publié et actif
        if ($this->product->status === 'published' && $this->product->is_active) {
            $this->product->increment('views');
        }
    }

    public function incrementQuantity()
    {
        if ($this->quantity < $this->product->stock) {
            $this->quantity++;
        }
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        // Empêcher les producteurs d'ajouter au panier
        if (auth()->check() && auth()->user()->isProducer()) {
            session()->flash('error', 'Les producteurs ne peuvent pas ajouter de produits au panier.');
            return;
        }

        $cart = session('cart', []);
        
        // Vérifier si le produit est déjà dans le panier
        $found = false;
        foreach ($cart as $key => $item) {
            if ($item['product_id'] == $this->product->id) {
                $cart[$key]['quantity'] += $this->quantity;
                $found = true;
                break;
            }
        }
        
        if (!$found) {
            $cart[] = [
                'product_id' => $this->product->id,
                'quantity' => $this->quantity,
            ];
        }
        
        session(['cart' => $cart]);
        $this->dispatch('cart-updated');
        session()->flash('message', 'Produit ajouté au panier !');
    }


    public function render()
    {
        return view('livewire.public.product-detail');
    }
}

