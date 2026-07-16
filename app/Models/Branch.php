<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['branch_name', 'branch_type', 'city', 'address'])]
class Branch extends Model
{
    /** @use HasFactory<\Database\Factories\BranchFactory> */
    use HasFactory;
    public function shipments()
    {
        return $this->hasMany(Shipment::class, 'origin_branch_id');
    }
}
