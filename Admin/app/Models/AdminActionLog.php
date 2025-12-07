<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdminActionLog extends Model
{
    protected $fillable = [
        'admin_id',
        'admin_name',
        'action_type',
        'resource_type',
        'resource_id',
        'resource_name',
        'description',
        'ip_address',
        'user_agent',
        'location',
        'changes',
    ];

    protected $casts = [
        'changes' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Obtenir le libellé de l'action en français
     */
    public function getActionLabelAttribute(): string
    {
        return match($this->action_type) {
            'create' => 'Création',
            'update' => 'Modification',
            'delete' => 'Suppression',
            'approve' => 'Approbation',
            'reject' => 'Rejet',
            default => ucfirst($this->action_type),
        };
    }

    /**
     * Obtenir le libellé de la ressource en français
     */
    public function getResourceLabelAttribute(): string
    {
        return match($this->resource_type) {
            'product' => 'Produit',
            'customer' => 'Client',
            'order' => 'Commande',
            'category' => 'Catégorie',
            'admin' => 'Administrateur',
            default => ucfirst($this->resource_type),
        };
    }
}
