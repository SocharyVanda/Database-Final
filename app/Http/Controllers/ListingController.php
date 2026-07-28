<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    /**
     * Venue search / browse page. Renders as a card grid by default
     * ("Search Venue"), switches to a filtered list layout once the
     * person applies a filter or search term ("Filtered Venue"), and
     * falls back to the empty state ("No Venue Found") with zero matches.
     */
    public function venues(Request $request)
    {
        $query = Listing::category('venue');

        $filters = $request->only(['q', 'type', 'price', 'date']);
        $hasFilters = collect($filters)->filter()->isNotEmpty();

        if (! empty($filters['q'])) {
            $query->where('name', 'like', '%' . $filters['q'] . '%');
        }

        if (! empty($filters['type']) && $filters['type'] !== 'All') {
            $query->where('type', $filters['type']);
        }

        if (! empty($filters['price'])) {
            match ($filters['price']) {
                'under_2k' => $query->where('price', '<', 2000),
                '2k_5k' => $query->whereBetween('price', [2000, 5000]),
                '5k_plus' => $query->where('price', '>', 5000),
                default => null,
            };
        }

        $venues = $query->orderByDesc('featured')->orderBy('price')->get();

        return view('pages.listings.venues', [
            'venues' => $venues,
            'filters' => $filters,
            'hasFilters' => $hasFilters,
            'types' => Listing::category('venue')->distinct()->pluck('type'),
        ]);
    }

    public function venueDetail(Listing $listing)
    {
        abort_unless($listing->category === 'venue', 404);

        return view('pages.listings.venue-detail', ['listing' => $listing]);
    }

    public function cateringDetail(Listing $listing)
    {
        abort_unless($listing->category === 'catering', 404);

        return view('pages.listings.catering-detail', ['listing' => $listing]);
    }

    public function boothDetail(Listing $listing)
    {
        abort_unless($listing->category === 'booth', 404);

        return view('pages.listings.booth-detail', ['listing' => $listing]);
    }
}
