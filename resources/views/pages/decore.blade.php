<x-layout title="WedPod — Decorating">

    <x-hero
        image="{{ asset('images/decore-hero.jpg') }}"
        subtitle="Your wedding should tell the story of who you are, and be a collection of what you love."
        button-text="Start Booking"
        button-url="#"
        height="70vh" />

    <x-split-gallery
        bg="green"
        title="Recommended Venues"
        main-side="right"
        view-more-url="#"
        main-image="{{ asset('images/decore-lanterns.jpg') }}"
        :sub-images="[
            ['src' => asset('images/decore-table-setting.jpg'), 'alt' => 'Elegant red table setting'],
            ['src' => asset('images/decore-aisle.jpg'), 'alt' => 'Floral-lined ceremony aisle'],
        ]" />

    {{-- Trendy Vibe: uniform 3x2 grid, no captions, no view-more --}}
    <section class="wp-grid-section wp-bg-cream">
        <div class="container">
            <h2 class="font-serif text-center mb-5">Trendy Vibe</h2>
            <div class="row g-3">
                @foreach ([
                    ['src' => 'trendy-1.jpg', 'alt' => 'Traditional courtyard ceremony'],
                    ['src' => 'trendy-2.jpg', 'alt' => 'Candlelit reception seating'],
                    ['src' => 'trendy-3.jpg', 'alt' => 'Outdoor staircase ceremony'],
                    ['src' => 'trendy-4.jpg', 'alt' => 'String-lit garden reception'],
                    ['src' => 'trendy-5.jpg', 'alt' => 'Breakfast-at-Tiffany themed table'],
                    ['src' => 'trendy-6.jpg', 'alt' => 'Illuminated ballroom pool reception'],
                ] as $img)
                    <div class="col-6 col-md-4">
                        <div class="wp-grid-card" style="height: 180px;">
                            <img src="{{ asset('images/' . $img['src']) }}" alt="{{ $img['alt'] }}">
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Three simple steps + quick scheduler --}}
    <section class="wp-steps-section">
        <div class="container">
            <h2 class="font-serif text-center mb-5">Book Your Event in three Simple Steps</h2>

            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="wp-step-card" style="background-image: url('{{ asset('images/step-1.jpg') }}');">
                        <div class="wp-step-label">01 Select your vibe</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="wp-step-card" style="background-image: url('{{ asset('images/step-2.jpg') }}');">
                        <div class="wp-step-label">02 Customize your Experience</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="wp-step-card" style="background-image: url('{{ asset('images/step-3.jpg') }}');">
                        <div class="wp-step-label">03 Lock it in</div>
                    </div>
                </div>
            </div>

            <p class="text-center mb-4">Ready to get started? Use our quick scheduler to check your date.</p>

            <form class="wp-booking-bar d-flex flex-column flex-md-row align-items-stretch gap-2" method="GET" action="#">
                <select name="event_type" class="form-select">
                    <option value="">Select Event Type</option>
                    <option value="wedding">Wedding</option>
                    <option value="engagement">Engagement</option>
                    <option value="reception">Reception</option>
                </select>
                <input type="date" name="event_date" class="form-control" placeholder="Select Date">
                <input type="number" name="guest_count" min="1" class="form-control" placeholder="Guest Count">
                <button type="submit" class="btn btn-check-availability px-4">
                    Check Availability <i class="bi bi-arrow-right"></i>
                </button>
            </form>
        </div>
    </section>

    {{-- Professional Booth Style Photos carousel --}}
    <section class="wp-booth-carousel">
        <div class="container">
            <h2 class="font-serif text-center mb-5">Professional Booth Style Photos</h2>

            <div class="d-flex align-items-center gap-3">
                <div class="row g-4 flex-grow-1">
                    @foreach ([
                        ['img' => 'booth-1.jpg', 'name' => 'The Rosewood', 'meta' => 'Ballroom · 200 cap', 'price' => '$2,800'],
                        ['img' => 'booth-2.jpg', 'name' => 'The Rosewood', 'meta' => 'Ballroom · 200 cap', 'price' => '$2,800'],
                    ] as $card)
                        <div class="col-md-6">
                            <div class="wp-booth-card">
                                <img src="{{ asset('images/' . $card['img']) }}" alt="{{ $card['name'] }}">
                                <div class="wp-booth-card-body">
                                    <div class="fw-semibold font-serif">{{ $card['name'] }}</div>
                                    <div class="small text-muted">{{ $card['meta'] }}</div>
                                    <div class="price">{{ $card['price'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button class="wp-carousel-arrow flex-shrink-0" aria-label="Next">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <p class="font-script text-center mt-5 mb-0" style="font-size: 1.5rem;">"Make your event memorable with us"</p>
        </div>
    </section>

    <x-rating-section heading="Rating" />

</x-layout>
