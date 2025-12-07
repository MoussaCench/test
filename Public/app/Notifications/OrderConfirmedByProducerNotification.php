<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderConfirmedByProducerNotification extends Notification
{
    use Queueable;

    protected $order;
    protected $producerName;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order, $producerName)
    {
        $this->order = $order;
        $this->producerName = $producerName;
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
        
        return (new MailMessage)
            ->subject('Commande confirmée - ' . $order->order_number)
            ->greeting('Bonjour ' . $order->customer_name . ' !')
            ->line('Votre commande a été confirmée par le producteur.')
            ->line('**Numéro de commande :** ' . $order->order_number)
            ->line('**Producteur :** ' . $this->producerName)
            ->line('**Date de confirmation :** ' . now()->format('d/m/Y à H:i'))
            ->line('Votre commande est maintenant en cours de préparation.')
            ->line('Vous serez informé dès que votre commande sera prête pour la livraison.')
            ->action('Voir ma commande', url(route('public.customer.order.show', $order->id)))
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
            'producer_name' => $this->producerName,
        ];
    }
}




