<?php

namespace App\Notifications;

use App\Models\SOSAlert;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class SOSAlertNotification extends Notification
{
    use Queueable;

    public function __construct(
        public SOSAlert $sosAlert,
        public ?string $judul = null,
        public ?string $pesan = null,
    ) {
    }

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        $pelapor = $this->sosAlert->user?->name ?? 'Pengguna';

        return [
            'sos_alert_id' => $this->sosAlert->id,
            'judul' => $this->judul ?? "SOS Darurat: {$this->sosAlert->lokasi}",
            'pesan' => $this->pesan ?? trim("{$pelapor} mengirim sinyal SOS dari {$this->sosAlert->lokasi}. ".($this->sosAlert->pesan ?? '')),
            'lokasi' => $this->sosAlert->lokasi,
            'status' => $this->sosAlert->status,
            'sender_id' => $this->sosAlert->user_id,
        ];
    }
}
