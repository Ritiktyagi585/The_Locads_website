<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RentalOrder extends Model
{
    public const STATUS_LABELS = ['active' => 'Active', 'scheduled' => 'Scheduled', 'due' => 'Due for Return', 'overdue' => 'Overdue', 'completed' => 'Return', 'closed' => 'Close'];
    public const RETURN_STATUS_LABELS = ['returned' => 'Returned', 'in_progress' => 'In Progress', 'inspection' => 'Inspection'];
    public const RETURN_CONDITION_LABELS = ['ok' => 'OK', 'minor_issue' => 'With Minor Issue', 'defective' => 'Defective'];

    protected $fillable = ['product_id', 'product_size', 'sales_lead_id', 'customer', 'shop_name', 'phone_number', 'address', 'remarks', 'salesman_name', 'serial_number', 'starts_on', 'date_source_blank', 'due_on', 'returned_on', 'quantity', 'quantity_source', 'amount_paise', 'rent_source', 'status', 'return_condition', 'return_status'];

    protected $casts = ['starts_on' => 'date', 'due_on' => 'date', 'returned_on' => 'date', 'quantity' => 'integer', 'amount_paise' => 'integer'];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function salesLead()
    {
        return $this->belongsTo(SalesLead::class, 'sales_lead_id');
    }

    public function getRentalNumberAttribute(): string
    {
        return 'RN-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getReturnNumberAttribute(): string
    {
        return 'RT-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getRentalStatusAttribute(): string
    {
        $savedStatus = $this->getRawOriginal('status');
        if (is_string($savedStatus) && array_key_exists($savedStatus, self::STATUS_LABELS)) {
            return $savedStatus;
        }

        $today = now('Asia/Kolkata')->toDateString();

        return match (true) {
            $this->returned_on !== null => 'completed',
            $this->starts_on->toDateString() > $today => 'scheduled',
            $this->due_on->toDateString() < $today => 'overdue',
            $this->due_on->toDateString() <= now('Asia/Kolkata')->addDays(7)->toDateString() => 'due',
            default => 'active',
        };
    }

    public function scopeForStatus(Builder $query, string $status): Builder
    {
        $today = now('Asia/Kolkata')->startOfDay();

        return match ($status) {
            'completed' => $query->where(fn ($q) => $q->where('status', 'completed')->orWhere(fn ($legacy) => $legacy->whereNull('status')->whereNotNull('returned_on'))),
            'closed' => $query->where('status', 'closed'),
            'scheduled' => $query->where(fn ($q) => $q->where('status', 'scheduled')->orWhere(fn ($legacy) => $legacy->whereNull('status')->whereNull('returned_on')->where('starts_on', '>', $today->toDateString()))),
            'overdue' => $query->where(fn ($q) => $q->where('status', 'overdue')->orWhere(fn ($legacy) => $legacy->whereNull('status')->whereNull('returned_on')->where('due_on', '<', $today->toDateString()))),
            'active' => $query->where(fn ($q) => $q->where('status', 'active')->orWhere(fn ($legacy) => $legacy->whereNull('status')->whereNull('returned_on')->where('starts_on', '<=', $today->toDateString())->where('due_on', '>', $today->copy()->addDays(7)->toDateString()))),
            'due' => $query->where(fn ($q) => $q->where('status', 'due')->orWhere(fn ($legacy) => $legacy->whereNull('status')->whereNull('returned_on')->where('starts_on', '<=', $today->toDateString())->whereBetween('due_on', [$today->toDateString(), $today->copy()->addDays(7)->toDateString()]))),
            default => $query,
        };
    }
}
