<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class shipment_item extends Model
{
    use HasFactory;
    public function car()
    {
        return $this->belongsTo(cars_info::class);
    }
    // public function shippment()
    // {
    //     return $this->belongsTo(shipment_data::class);
    // }
}
