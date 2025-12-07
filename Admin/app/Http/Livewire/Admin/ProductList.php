<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;

class ProductList extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function approve($productId)
    {
        $product = Product::findOrFail($productId);
        $product->update(['is_approved' => true]);
        session()->flash('message', 'Produit approuvé avec succès !');
    }

    public function reject($productId)
    {
        $product = Product::findOrFail($productId);
        $product->update(['is_approved' => false, 'is_active' => false]);
        session()->flash('message', 'Produit rejeté.');
    }

    public function render()
    {
        $query = Product::with(['category', 'producer']);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->statusFilter === 'approved') {
            $query->where('is_approved', true);
        } elseif ($this->statusFilter === 'pending') {
            $query->where('is_approved', false);
        }

        $products = $query->latest()->paginate(15);

        return view('livewire.admin.product-list', [
            'products' => $products,
        ]);
    }
}








