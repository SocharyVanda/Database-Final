@php
    $addonItems = collect($cart['items'])->reject(fn($i) => $i['kind'] === 'package');
@endphp

<x-layout title="WedPod — Review Your Wedding Journey">

    <section class="wp-booking-shell">
        <div class="container" style="max-width: 760px;">
            <a href="{{ route('venues.show', $listing) }}" class="small text-danger text-decoration-none">&larr; Back to Venue Details</a>
            <h2 class="font-serif mt-2 mb-2">Review Your Wedding Journey</h2>
            <p class="text-muted mb-4">
                Every detail has been curated to match your vision. Please review your selection before securing your date.
            </p>

            <div class="wp-summary-block">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Wedding Venue</h5>
                    <a href="{{ route('booking.date-time') }}" class="edit-link">Edit Selection</a>
                </div>

                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="wp-grid-card" style="height: 120px;">
                            <img src="{{ asset($listing->hero_image) }}" alt="{{ $listing->name }}">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="fw-semibold">{{ $listing->name }}</div>
                        <div class="small text-muted">DATE &amp; TIME</div>
                        <div class="small">
                            {{ $cart['event_date'] ? \Carbon\Carbon::parse($cart['event_date'])->format('l, F j, Y') : '—' }}
                            @if($cart['timeslot']) &middot; {{ \App\Http\Controllers\BookingController::TIMESLOTS[$cart['timeslot']]['label'] ?? '' }} @endif
                        </div>
                        <div class="small text-muted mt-2">GUEST CAPACITY</div>
                        <div class="small">Up to {{ $listing->capacity }} Guests</div>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <div class="price fs-5">${{ number_format($listing->price) }} <span class="small text-muted">/ day</span></div>
                    </div>
                </div>
            </div>

            @if ($addonItems->isNotEmpty())
                <div class="wp-summary-block">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0">Others</h5>
                    </div>

                    @foreach ($addonItems as $index => $item)
                        <div class="wp-summary-line-item">
                            <img src="{{ asset($item['image'] ?? $listing->hero_image) }}" alt="">
                            <div class="flex-grow-1">
                                <div class="fw-semibold">{{ $item['name'] }}</div>
                                <div class="small text-muted">{{ $item['description'] ?? '' }}</div>
                            </div>
                            <div class="price">${{ number_format($item['price'], 2) }} / {{ $item['unit'] }}</div>
                            <a href="{{ route('booking.addons') }}" class="edit-link me-2">Edit Selection</a>
                            <form method="POST" action="{{ route('booking.addons.remove', $index) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm text-muted border-0"><i class="bi bi-x-lg"></i></button>
                            </form>
                        </div>
                    @endforeach

                    <div class="text-center mt-3">
                        <a href="{{ route('booking.addons') }}" class="btn btn-wp-outline-dark btn-sm">+ Browse More Enhancements</a>
                    </div>
                </div>
            @endif

            <div class="text-end">
                <a href="{{ route('booking.review') }}" class="btn" style="background: var(--wp-maroon); color:#fff; border-radius:6px; padding:.8rem 2rem;">
                    Checkout
                </a>
            </div>
        </div>
    </section>

</x-layout>
