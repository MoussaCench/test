<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\ProductController;
use App\Http\Controllers\Public\AuthController;
use App\Http\Controllers\Public\OrderController;
use App\Http\Controllers\Public\CustomerController;
use App\Http\Controllers\Public\ProducerController;
use Illuminate\Http\Request;

// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('public.home');
Route::get('/catalogue', [ProductController::class, 'index'])->name('public.products.index');
Route::get('/produit/{slug}', [ProductController::class, 'show'])->name('public.products.show');
Route::get('/panier', [ProductController::class, 'cart'])->name('public.cart');
Route::get('/api/cart/count', [ProductController::class, 'cartCount'])->name('public.cart.count');
Route::get('/a-propos', function () {
    return view('public.about');
})->name('public.about');
Route::get('/contact', [\App\Http\Controllers\Public\ContactController::class, 'show'])->name('public.contact');
Route::post('/contact', [\App\Http\Controllers\Public\ContactController::class, 'send'])->name('public.contact.send');
Route::get('/producteurs', function () {
    return view('public.producers');
})->name('public.producers');

// Favoris
Route::get('/favoris', [\App\Http\Controllers\Public\FavoriteController::class, 'index'])->name('public.favorites.index');
Route::post('/favoris/{productId}/toggle', [\App\Http\Controllers\Public\FavoriteController::class, 'toggle'])->name('public.favorites.toggle');
Route::get('/favoris/{productId}/check', [\App\Http\Controllers\Public\FavoriteController::class, 'check'])->name('public.favorites.check');

// Authentification
Route::get('/connexion', [AuthController::class, 'showLogin'])->name('public.login');
Route::post('/connexion', [AuthController::class, 'login'])->name('public.login.post');
Route::get('/inscription', [AuthController::class, 'showRegister'])->name('public.register');
Route::post('/inscription', [AuthController::class, 'register'])->name('public.register.post');
Route::post('/deconnexion', [AuthController::class, 'logout'])->name('public.logout');

// Vérification d'email
Route::get('/email/verify', function () {
    return view('public.auth.verify-email');
})->middleware('auth')->name('verification.notice');

Route::get('/email/verify/{id}/{hash}', function (Request $request, $id, $hash) {
    $user = \App\Models\User::findOrFail($id);
    
    // Vérifier le hash
    if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
        abort(403, 'Lien de vérification invalide.');
    }
    
    // Vérifier la signature
    if (!$request->hasValidSignature()) {
        abort(403, 'Lien de vérification expiré ou invalide.');
    }
    
    // Vérifier si déjà vérifié
    if ($user->hasVerifiedEmail()) {
        return redirect()->route('public.login')->with('info', 'Votre email est déjà vérifié. Vous pouvez vous connecter.');
    }
    
    // Marquer comme vérifié
    $user->markEmailAsVerified();
    
    return redirect()->route('public.login')->with('success', 'Votre email a été vérifié avec succès ! Vous pouvez maintenant vous connecter.');
})->middleware(['signed'])->name('verification.verify');

Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('success', 'Un nouveau lien de vérification a été envoyé à votre adresse email.');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');

// Réinitialisation de mot de passe
Route::get('/mot-de-passe-oublie', [AuthController::class, 'showForgotPassword'])->name('public.password.request');
Route::post('/mot-de-passe-oublie', [AuthController::class, 'sendResetLink'])->name('public.password.email');
Route::get('/reinitialiser-mot-de-passe/{token}', [AuthController::class, 'showResetPassword'])->name('public.password.reset');
Route::post('/reinitialiser-mot-de-passe', [AuthController::class, 'resetPassword'])->name('public.password.update');

// Commandes (accessibles sans authentification)
Route::get('/commande/checkout', [OrderController::class, 'checkout'])->name('public.orders.checkout');
Route::post('/commande', [OrderController::class, 'store'])->name('public.orders.store');
Route::get('/commande/{id}/success', [OrderController::class, 'success'])->name('public.orders.success');

// Espace Client
Route::middleware('auth')->prefix('client')->name('public.customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/commandes', [CustomerController::class, 'orders'])->name('orders');
    Route::get('/commande/{id}', [CustomerController::class, 'orderShow'])->name('order.show');
    Route::get('/profil', [CustomerController::class, 'profile'])->name('profile');
    Route::put('/profil', [CustomerController::class, 'profileUpdate'])->name('profile.update');
});

// Espace Producteur
Route::middleware('auth')->prefix('producteur')->name('public.producer.')->group(function () {
    Route::get('/dashboard', [ProducerController::class, 'dashboard'])->name('dashboard');
    Route::get('/produits', [ProducerController::class, 'products'])->name('products');
    Route::get('/produit/creer', [ProducerController::class, 'productCreate'])->name('product.create');
    Route::post('/produit', [ProducerController::class, 'productStore'])->name('product.store');
    Route::get('/produit/{id}/modifier', [ProducerController::class, 'productEdit'])->name('product.edit');
    Route::put('/produit/{id}', [ProducerController::class, 'productUpdate'])->name('product.update');
    Route::get('/commandes', [ProducerController::class, 'orders'])->name('orders');
    Route::get('/commande/{id}', [ProducerController::class, 'orderShow'])->name('order.show');
    Route::post('/commande/{id}/confirmer', [ProducerController::class, 'confirmOrder'])->name('order.confirm');
    Route::post('/commande/{id}/rejeter', [ProducerController::class, 'rejectOrder'])->name('order.reject');
    Route::post('/commande/{id}/statut', [ProducerController::class, 'updateOrderStatus'])->name('order.update-status');
    Route::get('/ventes', [ProducerController::class, 'sales'])->name('sales');
});

// Compte utilisateur (accessible à tous les utilisateurs connectés)
Route::middleware('auth')->prefix('mon-compte')->name('public.account.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Public\AccountController::class, 'index'])->name('index');
    Route::put('/profil', [\App\Http\Controllers\Public\AccountController::class, 'updateProfile'])->name('profile.update');
    Route::put('/mot-de-passe', [\App\Http\Controllers\Public\AccountController::class, 'updatePassword'])->name('password.update');
});

