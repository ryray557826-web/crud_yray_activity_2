<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'salon_payments';

    protected $fillable = [
        'order_id',
        'amount',
        'payment_method',
        'transaction_id',
        'paid_at'
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }
}