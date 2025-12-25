<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'category',
        'price_per_day',
        'availability',
        'image',
        'description',
        'year',
    ];

    protected $casts = [
        'availability' => 'boolean',
        'price_per_day' => 'decimal:2',
    ];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function images()
    {
        return $this->hasMany(CarImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(CarImage::class)->where('is_primary', true);
    }

    public function specification()
    {
        return $this->hasOne(CarSpecification::class);
    }

    public function favoritedBy()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }

    public function getAverageRatingAttribute()
    {
        return $this->reviews()->avg('rating') ?? 0;
    }

    public function getRentalCountAttribute()
    {
        return $this->rentals()->count();
    }

    public function scopeAvailable($query)
    {
        return $query->where('availability', true);
    }

    public function scopeNewCars($query)
    {
        return $query->where('created_at', '>=', now()->subMonth());
    }

    public function scopeMostRented($query)
    {
        return $query->withCount('rentals')->orderBy('rentals_count', 'desc');
    }
}
