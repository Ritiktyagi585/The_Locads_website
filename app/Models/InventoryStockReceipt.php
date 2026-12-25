<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryStockReceipt extends Model
{
    protected $table = 'inventory_stock_receipts';

    public $timestamps = false;

    protected $casts = [
        'purchase_date' => 'date',
        'received_date' => 'date',
    ];
}
