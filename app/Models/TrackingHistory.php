<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['shipment_id', 'updated_by', 'status', 'location', 'proof_of_delivery', 'recorded_at'])]
class TrackingHistory extends Model
{
    /** @use HasFactory<\Database\Factories\TrackingHistoryFactory> */
    use HasFactory;

    protected $casts = [
        'recorded_at' => 'datetime',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
