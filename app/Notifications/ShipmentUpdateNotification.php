<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ShipmentUpdateNotification extends Notification
{
    use Queueable;

    public function __construct(
        public string $title,
        public string $message,
        public ?int $shipmentId = null,
        public ?string $shipmentNumber = null,
        public ?string $status = null
    ) {}

    /**
     * Notification delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Store notification data.
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'message' => $this->message,
            'shipment_id' => $this->shipmentId,
            'shipment_number' => $this->shipmentNumber,
            'status' => $this->status,
            'created_at' => now()->toDateTimeString(),
        ];
    }
}
