<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Notifications\OrderPlacedNotification;
use App\Notifications\OrderReceivedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct()
    {
        // Vérifier que les producteurs ne peuvent pas passer de commandes
        $this->middleware(function ($request, $next) {
            if (Auth::check() && Auth::user()->isProducer()) {
                return redirect()->route('public.home')
                    ->with('error', 'Les producteurs ne peuvent pas passer de commandes.');
            }
            return $next($request);
        });
    }

    public function checkout()
    {
        // Vérification supplémentaire pour les producteurs
        if (Auth::check() && Auth::user()->isProducer()) {
            return redirect()->route('public.home')
                ->with('error', 'Les producteurs ne peuvent pas passer de commandes.');
        }

        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('public.cart')
                ->with('error', 'Votre panier est vide.');
        }

        $products = [];
        $total = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product && $product->stock >= $item['quantity']) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
                $total += $product->price * $item['quantity'];
            }
        }

        if (empty($products)) {
            return redirect()->route('public.cart')
                ->with('error', 'Aucun produit valide dans votre panier.');
        }

        return view('public.orders.checkout', compact('products', 'total'));
    }

    public function store(Request $request)
    {
        // Vérification que l'utilisateur n'est pas un producteur
        if (Auth::check() && Auth::user()->isProducer()) {
            return redirect()->route('public.home')
                ->with('error', 'Les producteurs ne peuvent pas passer de commandes.');
        }

        $cart = session('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('public.cart')
                ->with('error', 'Votre panier est vide.');
        }

        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string|max:500',
            'delivery_region' => 'required|in:Dakar,Regions',
            'delivery_city' => 'required|string|max:255',
            'delivery_address' => 'required|string|max:500',
            'payment_method' => 'required|in:cod',
            'notes' => 'nullable|string|max:1000',
        ], [
            'customer_name.required' => 'Le nom est obligatoire.',
            'customer_email.required' => 'L\'email est obligatoire.',
            'customer_email.email' => 'L\'email doit être une adresse email valide.',
            'customer_phone.required' => 'Le numéro de téléphone est obligatoire.',
            'customer_address.required' => 'L\'adresse est obligatoire.',
            'delivery_region.required' => 'La région de livraison est obligatoire.',
            'delivery_region.in' => 'La région de livraison doit être Dakar ou Régions.',
            'delivery_city.required' => 'La ville de livraison est obligatoire.',
            'delivery_address.required' => 'L\'adresse de livraison est obligatoire.',
            'payment_method.required' => 'Le mode de paiement est obligatoire.',
            'payment_method.in' => 'Le mode de paiement doit être "Paiement à la livraison".',
        ]);

        $products = [];
        $total = 0;

        foreach ($cart as $item) {
            $product = Product::find($item['product_id']);
            if ($product && $product->stock >= $item['quantity']) {
                $products[] = [
                    'product' => $product,
                    'quantity' => $item['quantity'],
                ];
                $total += $product->price * $item['quantity'];
            }
        }

        if (empty($products)) {
            return redirect()->route('public.cart')
                ->with('error', 'Aucun produit valide dans votre panier.');
        }

        // Créer la commande (client_id peut être null si l'utilisateur n'est pas connecté)
        $order = Order::create([
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'client_id' => Auth::id(), // null si non connecté
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'shipping_address' => [
                'region' => $validated['delivery_region'],
                'city' => $validated['delivery_city'],
                'address' => $validated['delivery_address'],
            ],
            'status' => 'new',
            'total' => $total,
            'total_amount' => $total,
            'payment_method' => $validated['payment_method'],
            'notes' => $validated['notes'] ?? null,
        ]);

        // Créer les items de commande
        foreach ($products as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product']->id,
                'quantity' => $item['quantity'],
                'price' => $item['product']->price,
                'subtotal' => $item['product']->price * $item['quantity'],
            ]);

            // Le stock sera décrémenté uniquement lorsque le producteur confirmera la commande
        }

        // Vider le panier
        session()->forget('cart');

        // Envoyer l'email de confirmation au client
        try {
            if (Auth::check()) {
                // Si l'utilisateur est connecté, utiliser la notification standard
                $client = Auth::user();
                $client->notify(new OrderPlacedNotification($order));
            } elseif ($order->customer_email) {
                // Si l'utilisateur n'est pas connecté mais a fourni un email, envoyer directement
                Notification::route('mail', $order->customer_email)
                    ->notify(new OrderPlacedNotification($order));
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email client: ' . $e->getMessage());
        }

        // Envoyer un email à chaque producteur concerné
        try {
            $producers = [];
            foreach ($order->orderItems as $item) {
                if ($item->product && $item->product->producer) {
                    $producerId = $item->product->producer->id;
                    if (!isset($producers[$producerId])) {
                        $producers[$producerId] = [
                            'producer' => $item->product->producer,
                            'items' => collect([])
                        ];
                    }
                    $producers[$producerId]['items']->push($item);
                }
            }

            foreach ($producers as $producerData) {
                $producer = $producerData['producer'];
                $producerItems = $producerData['items'];
                $producer->notify(new OrderReceivedNotification($order, $producerItems));
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email producteur: ' . $e->getMessage());
        }

        return redirect()->route('public.orders.success', $order->id)
            ->with('success', 'Commande passée avec succès !');
    }

    public function success($id)
    {
        // Permettre l'accès à la page de succès même sans connexion
        // Vérifier que la commande existe et correspond (soit par client_id, soit par order_number)
        $order = Order::with(['orderItems.product'])
            ->findOrFail($id);
        
        // Si l'utilisateur est connecté, vérifier que c'est sa commande
        if (Auth::check() && $order->client_id !== Auth::id()) {
            abort(403, 'Accès non autorisé.');
        }

        return view('public.orders.success', compact('order'));
    }
}

