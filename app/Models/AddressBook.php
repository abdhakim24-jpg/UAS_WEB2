<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'contact_name', 'phone', 'full_address', 'latitude', 'longitude'])]
class AddressBook extends Model
{
    /** @use HasFactory<\Database\Factories\AddressBookFactory> */
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
