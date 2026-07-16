<?php

namespace App\Listeners;

use App\Events\TrackingUpdated;
use App\Mail\TrackingMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class SendTrackingNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(TrackingUpdated $event): void
    {
        $shipment = $event->shipment;
        
        // Ensure shipment has receiver and they have an email
        if ($shipment->receiver && $shipment->receiver->email) {
            Mail::to($shipment->receiver->email)
                ->send(new TrackingMail($shipment, $event->trackingStatus, $event->location));
        }

        // Optional: also send to sender
        if ($shipment->sender && $shipment->sender->email && $shipment->sender->email !== $shipment->receiver->email) {
            Mail::to($shipment->sender->email)
                ->send(new TrackingMail($shipment, $event->trackingStatus, $event->location));
        }
    }
}
