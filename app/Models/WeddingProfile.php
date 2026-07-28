<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WeddingProfile extends Model
{
    protected $fillable = [
        'user_id',
        'partner_one_name',
        'partner_two_name',
        'planned_year',
        'expected_guests',
        'layout_priority',
        'vibe_preference',
        'selected_listing_id',
        'style_tags',
        'adult_guests',
        'children_guests',
        'vip_guests',
        'budget_min',
        'budget_max',
        'current_step',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'style_tags' => 'array',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function selectedListing(): BelongsTo
    {
        return $this->belongsTo(Listing::class, 'selected_listing_id');
    }
}
