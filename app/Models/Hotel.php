<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Hotel extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'location', 'description', 'price_per_night', 'stars',
        'amenities', 'phone', 'email', 'website', 'latitude', 'longitude', 'featured'
    ];

    protected $casts = [
        'price_per_night' => 'decimal:2',
        'featured' => 'boolean',
        'stars' => 'integer',
    ];

    public function hotelBookings()
    {
        return $this->hasMany(HotelBooking::class);
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }
}
