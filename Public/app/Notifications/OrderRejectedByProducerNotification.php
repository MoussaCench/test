<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class OrderRejectedByProducerNotification extends Notification
{
    use Queueable;

    protected $order;
    protected $producerName;
    protected $reason;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order, $producerName, $reason = null)
    {
        $this->order = $order;
        $this->producerName = $producerName;
        $this->reason = $reason;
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
        
        $mail = (new MailMessage)
            ->subject('Commande rejetée - ' . $order->order_number)
            ->greeting('Bonjour ' . $order->customer_name . ' !')
            ->line('Nous regrettons de vous informer que votre commande a été rejetée par le producteur.')
            ->line('**Numéro de commande :** ' . $order->order_number)
            ->line('**Producteur :** ' . $this->producerName)
            ->line('**Date :** ' . now()->format('d/m/Y à H:i'));
        
        if ($this->reason) {
            $mail->line('**Raison :** ' . $this->reason);
        }
        
        $mail->line('Si vous avez des questions, n\'hésitez pas à nous contacter.')
            ->action('Nous contacter', url(route('public.contact')))
            ->salutation('Cordialement, L\'équipe Senrecolte');
        
        return $mail;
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
            'reason' => $this->reason,
        ];
    }
}




