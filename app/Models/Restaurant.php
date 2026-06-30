<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Restaurant extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'location', 'cuisine_type', 'description', 'price_range',
        'opening_hours', 'phone', 'email', 'latitude', 'longitude', 'featured'
    ];

    protected $casts = [
        'featured' => 'boolean',
    ];

    public function reviews()
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    public function menuItems()
    {
        return $this->hasMany(RestaurantMenuItem::class)->orderBy('sort_order');
    }
}
