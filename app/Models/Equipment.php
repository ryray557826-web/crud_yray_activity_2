<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    protected $table ='salon_equipment';
    protected $fillable = [
        'equipment_name',
        'quantity',
        'price'
    ];
}
