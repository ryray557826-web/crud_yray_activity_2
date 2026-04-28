<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $table = 'salon_service';

    protected $fillable = [
        'service_name',
        'price',
        'duration'
    ];}
