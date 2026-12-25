<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InventoryMovement extends Model
{
    public $timestamps = false;

    protected $fillable = ['from_status', 'to_status', 'recorded_at'];

    protected $casts = ['recorded_at' => 'datetime'];

    public function screen()
    {
        return $this->belongsTo(InventoryScreen::class, 'inventory_screen_id');
    }
}
