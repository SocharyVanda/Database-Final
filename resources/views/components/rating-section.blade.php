@props([
    'heading' => 'Rating',
    'reviews' => [],
])

@php
    $defaultReviews = [
        [
            'name' => 'Jessica Chen',
            'age' => '33 years old',
            'avatar' => 'reviewer-1.jpg',
            'text' => 'Amazing with responsibility, great work with clean food and very very tasty',
            'stars' => 4,
            'col' => 'col-md-6',
        ],
        [
            'name' => 'Nat',
            'age' => '26 years old',
            'avatar' => 'reviewer-2.jpg',
            'text' => 'The food is good and Yummy!',
            'stars' => 4,
            'col' => 'col-md-6',
        ],
        [
            'name' => 'Emmy liu',
            'age' => '33 years old',
            'avatar' => 'reviewer-3.jpg',
            'text' => 'From venue selection to photography and catering, everything was organized in one place, which saved me a lot of time and stress. The booking process was smooth, and the vendor profiles provided all the details I needed to make informed decisions. I highly recommend this website to any couple looking for a hassle-free wedding planning experience.',
            'stars' => 4,
            'col' => 'col-12',
        ],
    ];

    $reviewList = count($reviews) ? $reviews : $defaultReviews;
@endphp

<section class="wp-reviews">
    <div class="container">
        <h2 class="font-script mb-5" style="font-size: 3rem;">{{ $heading }}</h2>

        <div class="row g-4">
            @foreach ($reviewList as $review)
                <div class="{{ $review['col'] }}">
                    <div class="wp-review-card d-flex flex-column">
                        <div class="d-flex align-items-center mb-3">
                            <img src="{{ asset('images/' . $review['avatar']) }}" class="wp-review-avatar me-3" alt="{{ $review['name'] }}">
                            <div>
                                <div class="fw-semibold font-serif">{{ $review['name'] }}</div>
                                <div class="small text-muted">{{ $review['age'] }}</div>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-end flex-grow-1">
                            <p class="mb-0 me-3">{{ $review['text'] }}</p>
                            <div class="wp-stars text-nowrap">
                                @for ($i = 0; $i < $review['stars']; $i++)
                                    <i class="bi bi-star-fill"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
