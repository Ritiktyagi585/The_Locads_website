<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryScreen extends Model
{
    public const STATUSES = ['available' => 'Available Stock', 'sold' => 'Sales (Sold)', 'outreach' => 'Outreach (Ads)', 'rental' => 'Rental', 'active' => 'Active', 'need_repair' => 'Need Repair'];

    protected $fillable = ['product_id', 'serial_number', 'unit', 'product_size', 'status', 'stock_line_id', 'allocated_to', 'allocation_date', 'release_date', 'location', 'handling', 'remarks'];

    protected $casts = ['allocation_date' => 'date', 'release_date' => 'date'];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function movements()
    {
        return $this->hasMany(InventoryMovement::class);
    }

    public function stockLine()
    {
        return $this->belongsTo(InventoryStockLine::class, 'stock_line_id');
    }

    public function getCodeAttribute(): string
    {
        return 'SCR-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }
}
