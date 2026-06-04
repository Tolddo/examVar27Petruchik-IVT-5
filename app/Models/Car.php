<?php

namespace App\Models;

use Database\Factories\CarFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'brand',
    'model',
    'manufacture_year',
    'vin',
    'registration_number',
    'daily_price',
    'status',
])]
class Car extends Model
{
    /** @use HasFactory<CarFactory> */
    use HasFactory;
}
