<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $table = 'cars';

    protected $fillable = [
        'car_name',
        'brand',
        'model',
        'plate_number',
        'price_per_day',
        'availability',
        'image'
    ];
}
