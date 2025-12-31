<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'telepon',
        'total',
        'method_bayar',
        'status',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
}
