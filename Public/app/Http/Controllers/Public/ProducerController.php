<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Notifications\OrderConfirmedByProducerNotification;
use App\Notifications\OrderRejectedByProducerNotification;
use App\Notifications\OrderPreparingNotification;
use App\Notifications\OrderDeliveredNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;

class ProducerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isProducer()) {
                return redirect()->route('public.home')
                    ->with('error', 'Accès réservé aux producteurs.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $user = Auth::user();
        $products = Product::where('producer_id', $user->id)->count();
        $activeProducts = Product::where('producer_id', $user->id)
            ->where('is_active', true)
            ->where('status', 'published')
            ->count();
        // Compter les produits en attente (pending) OU rejetés (rejected) OU avec modifications en attente OU modifications rejetées
        $pendingProducts = Product::where('producer_id', $user->id)
            ->where(function($query) {
                $query->where('status', 'pending')
                      ->orWhere('status', 'rejected')
                      ->orWhere('has_pending_changes', true)
                      ->orWhere('modification_rejected', true);
            })
            ->count();
        
        // Commandes récentes pour les produits du producteur
        $recentOrders = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->latest()
        ->take(5)
        ->get();
        
        // Compter les commandes en attente de confirmation/rejet
        $pendingOrdersCount = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->where('status', 'new')
        ->count();

        return view('public.producer.dashboard', compact('products', 'activeProducts', 'pendingProducts', 'recentOrders', 'pendingOrdersCount'));
    }

    public function products(Request $request)
    {
        $user = Auth::user();
        
        $query = Product::where('producer_id', $user->id)
            ->with(['category']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $status = $request->status;
            if ($status === 'published') {
                $query->where('status', 'published')->where('is_approved', true)->where('has_pending_changes', false);
            } elseif ($status === 'pending') {
                $query->where(function($q) {
                    $q->where('status', 'pending')
                      ->orWhere('is_approved', false)
                      ->orWhere('has_pending_changes', true);
                });
            } elseif ($status === 'rejected') {
                // Inclure les produits rejetés (ajouts rejetés) ET les modifications rejetées
                $query->where(function($q) {
                    $q->where('status', 'rejected')
                      ->orWhere('modification_rejected', true);
                });
            }
        }

        // Filtrage par catégorie
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $products = $query->latest()->paginate(15)->withQueryString();
        $categories = \App\Models\Category::where('is_active', true)->get();

        if ($request->ajax() || $request->has('ajax')) {
            return view('public.producer.products-table', compact('products'))->render();
        }

        return view('public.producer.products', compact('products', 'categories'));
    }

    public function productCreate()
    {
        return view('public.producer.product-create');
    }

    public function productStore(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'unit' => 'required|string|in:kg,sac,pièce,litre',
            'origine' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'images' => 'required|array|min:1|max:5',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'category_id.required' => 'La catégorie est obligatoire.',
            'category_id.exists' => 'La catégorie sélectionnée n\'existe pas.',
            'description.required' => 'La description est obligatoire.',
            'price.required' => 'Le prix est obligatoire.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix doit être supérieur ou égal à 0.',
            'unit.required' => 'L\'unité est obligatoire.',
            'unit.in' => 'L\'unité doit être kg, sac, pièce ou litre.',
            'origine.required' => 'L\'origine est obligatoire.',
            'origine.max' => 'L\'origine ne doit pas dépasser 255 caractères.',
            'stock.required' => 'Le stock est obligatoire.',
            'stock.integer' => 'Le stock doit être un nombre entier.',
            'stock.min' => 'Le stock doit être supérieur ou égal à 0.',
            'images.required' => 'Au moins une image est obligatoire.',
            'images.array' => 'Les images doivent être un tableau.',
            'images.min' => 'Vous devez télécharger au moins une image.',
            'images.max' => 'Vous ne pouvez pas télécharger plus de 5 images.',
            'images.*.required' => 'Chaque image est obligatoire.',
            'images.*.image' => 'Chaque fichier doit être une image.',
            'images.*.mimes' => 'Les images doivent être au format JPEG, PNG, JPG ou WEBP.',
            'images.*.max' => 'Chaque image ne doit pas dépasser 3 Mo.',
        ]);

        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = Storage::url($path);
            }
        }

        // Générer un nom basé sur la description (premiers mots)
        $name = \Str::limit($validated['description'], 50, '');

        $product = Product::create([
            'producer_id' => $user->id,
            'category_id' => $validated['category_id'],
            'name' => $name,
            'slug' => \Str::slug($name) . '-' . time(),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'unit' => $validated['unit'],
            'origine' => $validated['origine'],
            'stock' => $validated['stock'],
            'images' => $images,
            'status' => 'pending', // En attente de validation admin
            'is_active' => true,
            'is_approved' => false,
        ]);

        return redirect()->route('public.producer.products')
            ->with('success', 'Produit créé avec succès ! Il sera visible après validation par l\'administrateur.');
    }

    public function productEdit($id)
    {
        $user = Auth::user();
        $product = Product::where('producer_id', $user->id)->findOrFail($id);
        $categories = \App\Models\Category::where('is_active', true)->get();

        return view('public.producer.product-edit', compact('product', 'categories'));
    }

    public function productUpdate(Request $request, $id)
    {
        $user = Auth::user();
        $product = Product::where('producer_id', $user->id)->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'short_description' => 'nullable|string|max:500',
            'long_description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $images = $product->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = Storage::url($path);
            }
        }

        // Si le produit est déjà publié, on sauvegarde les modifications en attente
        // et on garde l'ancienne version visible
        if ($product->status === 'published' && $product->is_approved) {
            // Sauvegarder les nouvelles valeurs dans pending_data
            $pendingData = [
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => \Str::slug($validated['name']) . '-' . $product->id,
                'short_description' => $validated['short_description'] ?? null,
                'long_description' => $validated['long_description'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'unit' => $validated['unit'],
                'images' => $images,
            ];

            // Mettre à jour seulement les champs pending, pas les champs principaux
            $product->update([
                'pending_data' => $pendingData,
                'has_pending_changes' => true,
                // On garde le statut 'published' pour que le produit reste visible
                // On met is_approved à false pour indiquer qu'il y a des modifications
                'is_approved' => false,
                'modification_rejected' => false, // Réinitialiser le flag si nouvelle modification
            ]);

            return redirect()->route('public.producer.products')
                ->with('success', 'Modifications enregistrées ! Elles seront visibles après validation par l\'administrateur. Le produit reste visible avec l\'ancienne version.');
        } else {
            // Si le produit n'est pas encore publié, on met à jour directement
            $product->update([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => \Str::slug($validated['name']) . '-' . $product->id,
                'short_description' => $validated['short_description'] ?? null,
                'long_description' => $validated['long_description'] ?? null,
                'price' => $validated['price'],
                'stock' => $validated['stock'],
                'unit' => $validated['unit'],
                'images' => $images,
                'status' => 'pending',
                'has_pending_changes' => false,
                'pending_data' => null,
            ]);

            return redirect()->route('public.producer.products')
                ->with('success', 'Produit mis à jour avec succès !');
        }
    }

    public function orders(Request $request)
    {
        $user = Auth::user();
        
        $query = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->with(['orderItems.product', 'client']);

        // Recherche
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('customer_name', 'like', "%{$search}%")
                  ->orWhere('customer_email', 'like', "%{$search}%")
                  ->orWhere('customer_phone', 'like', "%{$search}%");
            });
        }

        // Filtrage par statut
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtrage par date
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        if ($request->ajax() || $request->has('ajax')) {
            return view('public.producer.orders-list', compact('orders'))->render();
        }

        return view('public.producer.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $user = Auth::user();
        
        $order = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->with(['orderItems.product', 'orderItems.product.category', 'client'])
        ->findOrFail($id);

        return view('public.producer.order-show', compact('order'));
    }

    public function confirmOrder(Request $request, $id)
    {
        $user = Auth::user();
        
        $order = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->with(['orderItems.product', 'client'])
        ->findOrFail($id);

        // Vérifier que la commande est en statut 'new'
        if ($order->status !== 'new') {
            return redirect()->back()
                ->with('error', 'Cette commande ne peut plus être confirmée.');
        }

        // Décrémenter le stock pour les produits de ce producteur
        foreach ($order->orderItems as $item) {
            if ($item->product && $item->product->producer_id == $user->id) {
                // Vérifier que le stock est suffisant
                if ($item->product->stock < $item->quantity) {
                    return redirect()->back()
                        ->with('error', 'Stock insuffisant pour le produit "' . $item->product->name . '". Stock disponible: ' . $item->product->stock);
                }
                // Décrémenter le stock
                $item->product->decrement('stock', $item->quantity);
            }
        }

        // Mettre à jour le statut de la commande
        $order->update([
            'status' => 'confirmed'
        ]);

        // Envoyer un email au client
        try {
            $client = $order->client ?? User::where('email', $order->customer_email)->first();
            if ($client) {
                $client->notify(new OrderConfirmedByProducerNotification($order, $user->name));
            } elseif ($order->customer_email) {
                // Si le client n'existe pas, envoyer la notification directement à l'email
                Notification::route('mail', $order->customer_email)
                    ->notify(new OrderConfirmedByProducerNotification($order, $user->name));
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email confirmation: ' . $e->getMessage());
        }

        return redirect()->back()
            ->with('success', 'Commande confirmée avec succès. Le client a été notifié par email.');
    }

    public function rejectOrder(Request $request, $id)
    {
        $user = Auth::user();
        
        $request->validate([
            'reason' => 'nullable|string|max:500',
        ]);

        $order = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->with(['orderItems.product', 'client'])
        ->findOrFail($id);

        // Vérifier que la commande est en statut 'new'
        if ($order->status !== 'new') {
            return redirect()->back()
                ->with('error', 'Cette commande ne peut plus être rejetée.');
        }

        // Mettre à jour le statut de la commande
        $order->update([
            'status' => 'cancelled'
        ]);

        // Envoyer un email au client
        try {
            $client = $order->client ?? User::where('email', $order->customer_email)->first();
            if ($client) {
                $client->notify(new OrderRejectedByProducerNotification($order, $user->name, $request->reason));
            } elseif ($order->customer_email) {
                // Si le client n'existe pas, envoyer la notification directement à l'email
                Notification::route('mail', $order->customer_email)
                    ->notify(new OrderRejectedByProducerNotification($order, $user->name, $request->reason));
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email rejet: ' . $e->getMessage());
        }

        return redirect()->back()
            ->with('success', 'Commande rejetée. Le client a été notifié par email.');
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $user = Auth::user();
        
        $request->validate([
            'status' => 'required|in:preparing,delivered',
        ]);

        $order = Order::whereHas('orderItems.product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->with(['orderItems.product', 'client'])
        ->findOrFail($id);

        // Vérifier que la commande est dans un statut valide pour la transition
        $validTransitions = [
            'confirmed' => ['preparing'],
            'preparing' => ['delivered'],
        ];

        if (!isset($validTransitions[$order->status]) || !in_array($request->status, $validTransitions[$order->status])) {
            return redirect()->back()
                ->with('error', 'Cette transition de statut n\'est pas autorisée.');
        }

        // Mettre à jour le statut
        $order->update([
            'status' => $request->status
        ]);

        // Envoyer un email au client selon le nouveau statut
        try {
            $client = $order->client ?? User::where('email', $order->customer_email)->first();
            
            if ($request->status === 'preparing') {
                if ($client) {
                    $client->notify(new OrderPreparingNotification($order, $user->name));
                } elseif ($order->customer_email) {
                    Notification::route('mail', $order->customer_email)
                        ->notify(new OrderPreparingNotification($order, $user->name));
                }
            } elseif ($request->status === 'delivered') {
                if ($client) {
                    $client->notify(new OrderDeliveredNotification($order, $user->name));
                } elseif ($order->customer_email) {
                    Notification::route('mail', $order->customer_email)
                        ->notify(new OrderDeliveredNotification($order, $user->name));
                }
            }
        } catch (\Exception $e) {
            \Log::error('Erreur envoi email changement statut: ' . $e->getMessage());
        }

        $statusMessages = [
            'preparing' => 'Commande mise en préparation. Le client a été notifié par email.',
            'delivered' => 'Commande marquée comme livrée. Le client a été notifié par email.',
        ];

        return redirect()->back()
            ->with('success', $statusMessages[$request->status]);
    }

    public function sales()
    {
        $user = Auth::user();
        
        $sales = OrderItem::whereHas('product', function($query) use ($user) {
            $query->where('producer_id', $user->id);
        })
        ->with(['product', 'order'])
        ->latest()
        ->paginate(20);

        return view('public.producer.sales', compact('sales'));
    }
}


