<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    protected $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $order = $this->order;
        
        // Construire la liste des articles
        $itemsList = [];
        foreach ($order->orderItems as $item) {
            $itemsList[] = '- ' . ($item->product->name ?? 'Produit') . ' × ' . $item->quantity . ' = ' . number_format($item->subtotal ?? ($item->price * $item->quantity), 0, ',', ' ') . ' FCFA';
        }
        $itemsText = implode("\n", $itemsList);
        
        // Construire l'adresse de livraison
        $shippingAddress = 'N/A';
        if ($order->shipping_address && is_array($order->shipping_address)) {
            $shippingAddress = $order->shipping_address['address'] . ', ' . $order->shipping_address['city'] . ', ' . $order->shipping_address['region'];
        } elseif ($order->customer_address) {
            $shippingAddress = $order->customer_address;
        }
        
        $mailMessage = (new MailMessage)
            ->subject('Confirmation de votre commande - ' . $order->order_number)
            ->greeting('Bonjour ' . $order->customer_name . ' !')
            ->line('Nous avons bien reçu votre commande et nous vous en remercions.')
            ->line('**Numéro de commande :** ' . $order->order_number)
            ->line('**Date :** ' . $order->created_at->format('d/m/Y à H:i'))
            ->line('**Total :** ' . number_format($order->total_amount ?? $order->total ?? 0, 0, ',', ' ') . ' FCFA')
            ->line('**Mode de paiement :** ' . ($order->payment_method == 'cod' ? 'Paiement à la livraison' : ucfirst($order->payment_method)))
            ->line('**Articles commandés :**')
            ->line($itemsText)
            ->line('**Adresse de livraison :**')
            ->line($shippingAddress)
            ->line('Nous vous tiendrons informé de l\'avancement de votre commande.');
        
        // Ajouter le lien seulement si l'utilisateur est connecté (a un client_id)
        if ($order->client_id) {
            $mailMessage->action('Voir ma commande', url(route('public.customer.order.show', $order->id)));
        } else {
            // Pour les non-connectés, encourager la connexion
            $mailMessage->line('**Conseil :** Créez un compte pour suivre vos commandes et garder les traces de vos achats.');
        }
        
        return $mailMessage->salutation('Cordialement, L\'équipe Senrecolte');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number,
        ];
    }
}

