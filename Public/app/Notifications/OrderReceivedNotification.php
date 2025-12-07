<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderReceivedNotification extends Notification
{
    use Queueable;

    protected $order;
    protected $producerProducts;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order, $producerProducts)
    {
        $this->order = $order;
        $this->producerProducts = $producerProducts;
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
        $producerItems = $this->producerProducts;
        $total = $producerItems->sum(function($item) {
            return ($item->subtotal ?? ($item->price * $item->quantity));
        });
        
        // Construire la liste des produits
        $itemsList = [];
        foreach ($producerItems as $item) {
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
        
        return (new MailMessage)
            ->subject('Nouvelle commande reçue - ' . $order->order_number)
            ->greeting('Bonjour ' . $notifiable->name . ' !')
            ->line('Vous avez reçu une nouvelle commande sur Senrecolte.')
            ->line('**Numéro de commande :** ' . $order->order_number)
            ->line('**Date :** ' . $order->created_at->format('d/m/Y à H:i'))
            ->line('**Vos produits commandés :**')
            ->line($itemsText)
            ->line('**Total de vos produits :** ' . number_format($total, 0, ',', ' ') . ' FCFA')
            ->line('**Informations client :**')
            ->line('Nom : ' . $order->customer_name)
            ->line('Email : ' . $order->customer_email)
            ->line('Téléphone : ' . $order->customer_phone)
            ->line('**Adresse de livraison :**')
            ->line($shippingAddress)
            ->line('**Mode de paiement :** ' . ($order->payment_method == 'cod' ? 'Paiement à la livraison' : ucfirst($order->payment_method)))
            ->action('Voir la commande', url(route('public.producer.order.show', $order->id)))
            ->salutation('Cordialement, L\'équipe Senrecolte');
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

