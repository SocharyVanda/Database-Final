<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Listing extends Model
{
    protected $fillable = [
        'category',
        'type',
        'name',
        'subtitle',
        'location',
        'capacity',
        'price',
        'price_unit',
        'rating',
        'reviews_count',
        'hero_image',
        'gallery',
        'tags',
        'feature_cards',
        'menu_options',
        'description',
        'featured',
    ];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'tags' => 'array',
            'feature_cards' => 'array',
            'menu_options' => 'array',
            'featured' => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeCategory($query, string $category)
    {
        return $query->where('category', $category);
    }
}
