<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreenSale extends Model
{
    public const ALLOCATIONS = ['sales' => 'Sales'];
    public const ORDER_STATUSES = ['Processing', 'Completed', 'Cancelled'];

    protected $fillable = [
        'product_id', 'sales_lead_id', 'customer', 'quantity', 'unit_price_paise', 'total_paise',
        'paid_paise', 'sale_date', 'invoice_date', 'customer_name', 'contact_number', 'address', 'company_name', 'product_description', 'screen_size', 'sale_type', 'remarks', 'allocation', 'invoice_number', 'request_token', 'order_status', 'salesman_id', 'salesman_name',
    ];

    protected $casts = ['sale_date' => 'date', 'invoice_date' => 'date', 'total_paise' => 'integer', 'paid_paise' => 'integer'];

    public function product()
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    public function salesLead()
    {
        return $this->belongsTo(SalesLead::class, 'sales_lead_id');
    }

    public function salesman()
    {
        return $this->belongsTo(User::class, 'salesman_id');
    }

    public function receipts()
    {
        return $this->hasMany(ScreenSaleReceipt::class);
    }

    public function getSalesmanDisplayNameAttribute(): ?string
    {
        return $this->salesman_name ?? $this->salesman?->name;
    }

    public function getOrderNumberAttribute(): string
    {
        return 'SL-'.str_pad((string) $this->id, 4, '0', STR_PAD_LEFT);
    }

    public function getReceiptNumberAttribute(): ?string
    {
        return $this->receipt_kind === 'payment' || $this->receipt_kind === 'refund'
            ? 'REC-'.str_pad((string) $this->receipt_id, 4, '0', STR_PAD_LEFT)
            : null;
    }

    public function getPaymentRowAmountAttribute(): int
    {
        return (int) ($this->receipt_amount ?? ($this->total_paise - $this->paid_paise));
    }

    public function getPaymentRowStatusAttribute(): string
    {
        return match (true) {
            $this->receipt_kind === 'refund' => 'Refunded',
            $this->order_status === 'Cancelled' => 'Cancelled',
            default => $this->payment_status,
        };
    }

    public function getPaymentStatusAttribute(): string
    {
        return match (true) {
            $this->paid_paise >= $this->total_paise => 'Paid',
            $this->paid_paise > 0 => 'Partial',
            default => 'Pending',
        };
    }

    public function getOrderStatusAttribute(?string $value): string
    {
        return $value ?? ($this->payment_status === 'Paid' ? 'Completed' : 'Processing');
    }

    public function scopeActive($query)
    {
        return $query->where(fn ($status) => $status->whereNull('order_status')->orWhere('order_status', '!=', 'Cancelled'));
    }

    public static function money(int $paise): string
    {
        if ($paise < 0) {
            return '-'.self::money(-$paise);
        }
        $rupees = (string) intdiv($paise, 100);
        $grouped = preg_replace('/\B(?=(?:\d{2})*\d{3}$)/', ',', $rupees);
        $fraction = $paise % 100;

        return '₹'.$grouped.($fraction ? '.'.str_pad((string) $fraction, 2, '0', STR_PAD_LEFT) : '');
    }
}
