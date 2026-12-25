<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RentalEntry extends Model
{
    protected $fillable = [
        'date', 'name', 'shop_name', 'number', 'address', 'product',
        'quantity', 'status', 'remarks', 'rent',
    ];

    protected $casts = ['rent' => 'decimal:2'];
}
