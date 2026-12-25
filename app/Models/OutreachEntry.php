<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OutreachEntry extends Model
{
    protected $fillable = [
        'name', 'shop_name', 'number', 'address', 'product', 'quantity',
        'status', 'follow_up', 'follow_up_status',
    ];
}
