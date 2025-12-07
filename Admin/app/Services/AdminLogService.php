<?php

namespace App\Services;

use App\Models\AdminActionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminLogService
{
    /**
     * Logger une action admin
     */
    public static function log(
        string $actionType,
        string $resourceType,
        ?int $resourceId = null,
        ?string $resourceName = null,
        ?string $description = null,
        ?array $changes = null,
        ?Request $request = null
    ): void {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return;
        }

        $admin = Auth::user();
        $request = $request ?? request();

        // Obtenir l'IP et le user agent
        $ipAddress = $request->ip();
        $userAgent = $request->userAgent();

        // Obtenir la localisation
        $location = self::getLocation($ipAddress);

        AdminActionLog::create([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'action_type' => $actionType,
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'resource_name' => $resourceName,
            'description' => $description,
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent,
            'location' => $location,
            'changes' => $changes,
        ]);
    }

    /**
     * Obtenir la localisation à partir de l'IP
     */
    private static function getLocation(string $ipAddress): string
    {
        // Si c'est localhost, retourner Localhost
        if ($ipAddress === '127.0.0.1' || $ipAddress === '::1') {
            return 'Localhost';
        }

        try {
            $response = @file_get_contents("http://ip-api.com/json/{$ipAddress}?fields=city,country,regionName");
            if ($response) {
                $data = json_decode($response, true);
                if (isset($data['city']) && isset($data['country'])) {
                    $location = $data['city'];
                    if (isset($data['regionName']) && $data['regionName'] !== $data['city']) {
                        $location .= ', ' . $data['regionName'];
                    }
                    $location .= ', ' . $data['country'];
                    return $location;
                }
            }
        } catch (\Exception $e) {
            // Ignorer les erreurs
        }

        return 'Localisation inconnue';
    }

    /**
     * Logger la création d'un produit
     */
    public static function logProductCreated($product, ?Request $request = null): void
    {
        self::log(
            'create',
            'product',
            $product->id,
            $product->name,
            "Création du produit \"{$product->name}\"",
            null,
            $request
        );
    }

    /**
     * Logger la mise à jour d'un produit
     */
    public static function logProductUpdated($product, array $changes, ?Request $request = null): void
    {
        self::log(
            'update',
            'product',
            $product->id,
            $product->name,
            "Modification du produit \"{$product->name}\"",
            $changes,
            $request
        );
    }

    /**
     * Logger la suppression d'un produit
     */
    public static function logProductDeleted($product, ?Request $request = null): void
    {
        self::log(
            'delete',
            'product',
            $product->id,
            $product->name,
            "Suppression du produit \"{$product->name}\"",
            null,
            $request
        );
    }

    /**
     * Logger l'approbation d'un produit
     */
    public static function logProductApproved($product, ?Request $request = null): void
    {
        self::log(
            'approve',
            'product',
            $product->id,
            $product->name,
            "Approbation du produit \"{$product->name}\"",
            null,
            $request
        );
    }

    /**
     * Logger le rejet d'un produit
     */
    public static function logProductRejected($product, ?Request $request = null): void
    {
        self::log(
            'reject',
            'product',
            $product->id,
            $product->name,
            "Rejet du produit \"{$product->name}\"",
            null,
            $request
        );
    }

    /**
     * Logger la création d'un client
     */
    public static function logCustomerCreated($customer, ?Request $request = null): void
    {
        self::log(
            'create',
            'customer',
            $customer->id,
            $customer->name,
            "Création du client \"{$customer->name}\"",
            null,
            $request
        );
    }

    /**
     * Logger la mise à jour d'un client
     */
    public static function logCustomerUpdated($customer, array $changes, ?Request $request = null): void
    {
        self::log(
            'update',
            'customer',
            $customer->id,
            $customer->name,
            "Modification du client \"{$customer->name}\"",
            $changes,
            $request
        );
    }

    /**
     * Logger la suppression d'un client
     */
    public static function logCustomerDeleted($customer, ?Request $request = null): void
    {
        self::log(
            'delete',
            'customer',
            $customer->id,
            $customer->name,
            "Suppression du client \"{$customer->name}\"",
            null,
            $request
        );
    }

    /**
     * Logger la mise à jour du statut d'une commande
     */
    public static function logOrderStatusUpdated($order, string $oldStatus, string $newStatus, ?Request $request = null): void
    {
        self::log(
            'update',
            'order',
            $order->id,
            "Commande #{$order->order_number}",
            "Changement de statut de la commande #{$order->order_number} : {$oldStatus} → {$newStatus}",
            ['old_status' => $oldStatus, 'new_status' => $newStatus],
            $request
        );
    }
}


