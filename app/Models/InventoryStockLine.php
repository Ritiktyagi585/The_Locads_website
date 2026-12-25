<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryStockLine extends Model
{
    protected $table = 'inventory_stock_lines';

    public $timestamps = false;

    public function receipt()
    {
        return $this->belongsTo(InventoryStockReceipt::class, 'receipt_id');
    }
}
