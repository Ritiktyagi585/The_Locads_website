<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesLead extends Model
{
    public const PRIORITIES = ['High', 'Medium', 'Low'];
    public const STAGES = ['New', 'Contacted', 'Call Back', 'Demo', 'Rental', 'Outreach', 'Close', 'Closed-Lost'];

    protected $fillable = [
        'lead_date', 'name', 'phone', 'city', 'first_call', 'first_call_date',
        'priority', 'stage', 'remarks', 'import_key',
        'company', 'source', 'platform', 'lead_type', 'campaign', 'assigned_to', 'assigned_name', 'created_by',
        'email', 'phone_country_code', 'product_interest', 'origin', 'referrer',
        'pincode', 'address', 'requirement_details', 'follow_up_date', 'follow_up_time',
    ];

    protected $casts = [
        'lead_date' => 'date',
        'first_call_date' => 'date',
        'follow_up_date' => 'date',
    ];

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function sales()
    {
        return $this->hasMany(ScreenSale::class, 'sales_lead_id');
    }

    public function rentals()
    {
        return $this->hasMany(RentalOrder::class, 'sales_lead_id');
    }
}
