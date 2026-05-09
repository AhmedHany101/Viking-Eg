<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class cars_info extends Model
{
    use HasFactory;
    public function immediatelyOrders()
    {
        return $this->hasMany(Immediately_orders::class, 'car_id')->select('car_id');
    }

    public function vRoomOrders()
    {
        return $this->hasMany(v_room_order::class, 'car_id')->select('car_id');
    }

    public function orders()
    {
        return $this->immediatelyOrders()->union($this->vRoomOrders());
    }
}
