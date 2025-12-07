<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProducerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'company_name',
        'bio',
        'address',
        'city',
        'country',
        'latitude',
        'longitude',
        'documents',
    ];

    protected $casts = [
        'documents' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}








