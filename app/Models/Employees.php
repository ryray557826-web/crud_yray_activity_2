<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employees extends Model
{
    protected $table = 'salon_employee';

    protected $fillable = [
        'employee_name',
        'position',
        'status'
    ];
}
