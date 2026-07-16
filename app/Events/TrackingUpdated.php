<?php

namespace App\Events;

use App\Models\Shipment;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TrackingUpdated
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $shipment;
    public $trackingStatus;
    public $location;

    /**
     * Create a new event instance.
     */
    public function __construct(Shipment $shipment, $trackingStatus, $location)
    {
        $this->shipment = $shipment;
        $this->trackingStatus = $trackingStatus;
        $this->location = $location;
    }
}
