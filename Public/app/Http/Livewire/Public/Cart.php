<?php

namespace App\Http\Livewire\Public;

use Livewire\Component;
use App\Models\Product;

class Cart extends Component
{
    public $cartItems = [];
    public $total = 0;

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        $this->cartItems = session('cart', []);
        $this->calculateTotal();
    }

    public function calculateTotal()
    {
        $this->total = 0;
        foreach ($this->cartItems as $item) {
            $product = Product::find($item['product_id']);
            if ($product) {
                $this->total += $product->price * $item['quantity'];
            }
        }
    }

    public function removeItem($index)
    {
        $items = session('cart', []);
        unset($items[$index]);
        session(['cart' => array_values($items)]);
        $this->loadCart();
        session()->flash('message', 'Article retiré du panier');
    }

    public function updateQuantity($index, $quantity)
    {
        if ($quantity < 1) {
            $this->removeItem($index);
            return;
        }

        $items = session('cart', []);
        $items[$index]['quantity'] = $quantity;
        session(['cart' => $items]);
        $this->loadCart();
    }

    public function clearCart()
    {
        session(['cart' => []]);
        $this->loadCart();
        session()->flash('message', 'Panier vidé');
    }

    public function render()
    {
        $products = [];
        foreach ($this->cartItems as $item) {
            $product = Product::with(['category', 'producer'])->find($item['product_id']);
            if ($product) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
            }
        }

        return view('livewire.public.cart', [
            'products' => $products,
        ]);
    }
}

