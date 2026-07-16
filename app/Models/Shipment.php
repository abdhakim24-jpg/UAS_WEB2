<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['tracking_number', 'sender_id', 'receiver_id', 'origin_branch_id', 'service_id', 'weight_kg', 'total_cost', 'current_status', 'has_insurance', 'insurance_value'])]
class Shipment extends Model
{
    /** @use HasFactory<\Database\Factories\ShipmentFactory> */
    use HasFactory;

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    public function receiverAddressBook()
    {
        // assuming receiver has an address book
        // we can fetch the first one for the map if there's no direct relation to a specific address book
        // but wait, is it related to a specific address? In task 6 I used string for receiver_name? No, receiver_id is user.
        return $this->hasOne(AddressBook::class, 'user_id', 'receiver_id')->latestOfMany();
    }

    public function originBranch()
    {
        return $this->belongsTo(Branch::class, 'origin_branch_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function trackingHistories()
    {
        return $this->hasMany(TrackingHistory::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function complaints()
    {
        return $this->hasMany(Complaint::class);
    }
}
