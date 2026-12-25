<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScreenSaleReceipt extends Model
{
    public const METHODS = ['Bank Transfer', 'UPI', 'Cheque', 'Cash'];

    public $timestamps = false;

    protected $fillable = ['amount_paise', 'kind', 'method', 'payment_date'];
}
