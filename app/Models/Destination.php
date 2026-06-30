<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Destination extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'description', 'location', 'region', 'latitude', 'longitude',
        'best_time_to_visit', 'entry_fee', 'opening_hours', 'featured', 'rating_avg', 'highlights'
    ];

    protected $casts = [
        'featured' => 'boolean',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'entry_fee' => 'decimal:2',
    ];

    public function images()
    {
        return $this->hasMany(DestinationImage::class);
    }

    public function primaryImage()
    {
        return $this->hasOne(DestinationImage::class)->where('is_primary', true);
    }

    public function tourPackages()
    {
        return $this->hasMany(TourPackage::class);
    }

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function favoritedByUsers()
    {
        return $this->belongsToMany(User::class, 'favorites');
    }
}
