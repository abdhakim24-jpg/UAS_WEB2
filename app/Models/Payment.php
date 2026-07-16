<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['shipment_id', 'promo_id', 'amount_paid', 'payment_method', 'status', 'is_cod', 'cod_collected_by', 'is_reconciled'])]
class Payment extends Model
{
    /** @use HasFactory<\Database\Factories\PaymentFactory> */
    use HasFactory;

    public function shipment()
    {
        return $this->belongsTo(Shipment::class);
    }

    public function promo()
    {
        return $this->belongsTo(Promo::class);
    }

    public function collectedBy()
    {
        return $this->belongsTo(User::class, 'cod_collected_by');
    }
}
