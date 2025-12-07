<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        'origine',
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function producer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'producer_id');
    }
}

