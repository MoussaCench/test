<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'producer_id',
        'name',
        'slug',
        'description',
        'short_description',
        'long_description',
        'price',
        'unit',
        'stock',
        'images',
        'whatsapp_number',
        'is_approved',
        'is_active',
        'status',
        'views',
        'pending_data',
        'has_pending_changes',
        'modification_rejected',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'images' => 'array',
        'is_approved' => 'boolean',
        'is_active' => 'boolean',
        'status' => 'string',
        'views' => 'integer',
        'pending_data' => 'array',
        'has_pending_changes' => 'boolean',
        'modification_rejected' => 'boolean',
    ];

    /**
     * Get normalized image URLs
     */
    public function getImageUrlsAttribute()
    {
        if (!$this->images || !is_array($this->images)) {
            return [];
        }

        return array_map(function ($image) {
            return $this->normalizeImagePath($image);
        }, $this->images);
    }

    /**
     * Normalize image path to be accessible
     */
    private function normalizeImagePath($path)
    {
        if (!$path) {
            return null;
        }

        // Si c'est déjà une URL complète (http:// ou https://), la retourner
        if (filter_var($path, FILTER_VALIDATE_URL) && (str_starts_with($path, 'http://') || str_starts_with($path, 'https://'))) {
            return $path;
        }

        // Extraire le chemin relatif
        $relativePath = null;
        
        // Si le chemin commence par /storage/ ou storage/
        if (str_starts_with($path, '/storage/')) {
            $relativePath = str_replace('/storage/', '', $path);
        } elseif (str_starts_with($path, 'storage/')) {
            $relativePath = str_replace('storage/', '', $path);
        } else {
            // Enlever les slashes initiaux
            $relativePath = ltrim($path, '/');
        }
        
        if (!$relativePath) {
            // Si pas de chemin relatif, essayer avec asset()
            return asset($path);
        }
        
        // Vérifier dans Public storage (où les images sont généralement stockées)
        $publicStoragePath = base_path('../Public/storage/app/public/' . $relativePath);
        $publicExists = file_exists($publicStoragePath);
        
        // Vérifier dans Admin storage
        $adminStoragePath = storage_path('app/public/' . $relativePath);
        $adminExists = file_exists($adminStoragePath);
        
        // URL de l'application Public (par défaut 127.0.0.1:8001 car c'est le port utilisé pour Public)
        // L'admin est généralement sur 8000, Public sur 8001
        $publicUrl = env('PUBLIC_APP_URL', 'http://127.0.0.1:8001');
        
        // Si le fichier existe dans Public storage, utiliser l'URL de Public
        if ($publicExists) {
            return rtrim($publicUrl, '/') . '/storage/' . $relativePath;
        }
        
        // Si le fichier existe dans Admin storage
        if ($adminExists) {
            return url('storage/' . $relativePath);
        }

        // Si le fichier n'existe pas, essayer quand même avec l'URL de Public
        // car les images sont généralement stockées là
        return rtrim($publicUrl, '/') . '/storage/' . $relativePath;
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function producer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'producer_id');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}

