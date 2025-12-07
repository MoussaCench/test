<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProducerController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LoginLogController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ProfileController;
use Illuminate\Support\Facades\Auth;

// Route racine - redirige vers le dashboard
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

// Routes d'authentification
Route::get('/login', function () {
    return view('admin.login');
})->name('login')->middleware('guest');

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // Logger la connexion
        try {
            $user = Auth::user();
            $ipAddress = $request->ip();
            $userAgent = $request->userAgent();
            
            // Obtenir la localisation
            $location = 'Localhost';
            if ($ipAddress !== '127.0.0.1' && $ipAddress !== '::1') {
                try {
                    $response = @file_get_contents("http://ip-api.com/json/{$ipAddress}?fields=city,country");
                    if ($response) {
                        $data = json_decode($response, true);
                        if (isset($data['city']) && isset($data['country'])) {
                            $location = $data['city'] . ', ' . $data['country'];
                        }
                    }
                } catch (\Exception $e) {
                    // Ignorer
                }
            }
            
            \App\Models\LoginLog::create([
                'user_id' => $user->id,
                'email' => $user->email,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'location' => $location,
                'status' => 'success',
                'logged_in_at' => now(),
            ]);
        } catch (\Exception $e) {
            // Ignorer les erreurs de log
        }
        
        return redirect()->intended(route('admin.dashboard'));
    }

    // Logger la tentative échouée
    try {
        \App\Models\LoginLog::create([
            'user_id' => null,
            'email' => $request->email,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'location' => 'Localhost',
            'status' => 'failed',
            'failure_reason' => 'Identifiants incorrects',
            'logged_in_at' => now(),
        ]);
    } catch (\Exception $e) {
        // Ignorer
    }

    return back()->withErrors([
        'email' => 'Les identifiants fournis ne correspondent pas à nos enregistrements.',
    ]);
})->name('login.post');

Route::post('/logout', function (\Illuminate\Http\Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Réinitialisation de mot de passe
Route::get('/mot-de-passe-oublie', [\App\Http\Controllers\Admin\PasswordResetController::class, 'showRequestForm'])->name('admin.password.request');
Route::post('/mot-de-passe-oublie', [\App\Http\Controllers\Admin\PasswordResetController::class, 'sendResetLink'])->name('admin.password.email');
Route::get('/reinitialiser-mot-de-passe/{token}', [\App\Http\Controllers\Admin\PasswordResetController::class, 'showResetForm'])->name('admin.password.reset');
Route::post('/reinitialiser-mot-de-passe', [\App\Http\Controllers\Admin\PasswordResetController::class, 'reset'])->name('admin.password.update');

// Routes protégées admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Produits
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::post('/products/{id}/approve', [ProductController::class, 'approve'])->name('products.approve');
    Route::post('/products/{id}/reject', [ProductController::class, 'reject'])->name('products.reject');
    
    // Producteurs
    Route::resource('producers', ProducerController::class);
    Route::get('/producers/{id}/show', [ProducerController::class, 'show'])->name('producers.show');
    
    // Commandes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    
    // Catégories
    Route::resource('categories', CategoryController::class);
    
    // Clients
    Route::resource('customers', CustomerController::class);
    Route::get('/customers/{id}/show', [CustomerController::class, 'show'])->name('customers.show');
    
    // Administrateurs (super admin seulement)
    Route::middleware('superadmin')->group(function () {
        Route::resource('admins', AdminController::class);
        Route::get('/login-logs', [LoginLogController::class, 'index'])->name('login-logs.index');
        Route::get('/logs', [\App\Http\Controllers\Admin\AdminLogController::class, 'index'])->name('logs.index');
    });
    
    // Paramètres
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
});
