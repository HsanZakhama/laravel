<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CarSpecification extends Model
{
    use HasFactory;

    protected $fillable = [
        'car_id',
        'fuel_type',
        'engine',
        'power',
        'drivetrain',
        'transmission',
        'seats',
        'fuel_economy',
    ];

    public function car()
    {
        return $this->belongsTo(Car::class);
    }
}




