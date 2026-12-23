<?php

namespace App\Notifications;

use App\Models\Broadcast;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class BroadcastNotification extends Notification
{
    use Queueable;

    public $broadcast;

    /**
     * Create a new notification instance.
     */
    public function __construct(Broadcast $broadcast)
    {
        $this->broadcast = $broadcast;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Menyimpan notifikasi ke tabel 'notifications' di database
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'broadcast_id' => $this->broadcast->id,
            'judul'        => $this->broadcast->judul,
            'pesan'        => $this->broadcast->pesan,
            'sender_id'    => $this->broadcast->sender_id,
            'target_roles' => $this->broadcast->target_roles,
        ];
    }
}