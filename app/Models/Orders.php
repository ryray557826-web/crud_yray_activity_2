<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orders extends Model
{
    protected $table = 'salon_orders';

    protected $fillable = [
        'customer_name',
        'service_id',
        'employee_id',
        'service_name',
        'price',
        'duration',
        'order_date',
        'status'
    ];

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}