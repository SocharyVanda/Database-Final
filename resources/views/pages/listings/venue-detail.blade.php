<x-layout :title="'WedPod — ' . $listing->name">

    <header class="wp-detail-hero" style="background-image: url('{{ asset($listing->hero_image) }}');">
        <div class="container wp-detail-hero-content">
            <h1 class="font-script mb-1" style="font-size: 2.6rem;">{{ $listing->name }}</h1>
            <p class="mb-0">{{ $listing->subtitle }}</p>
        </div>
    </header>

    <section class="wp-detail-header">
        <div class="container d-flex justify-content-between align-items-start flex-wrap gap-3">
            <div>
                <h3 class="font-serif mb-1">{{ $listing->name }}</h3>
                <div class="text-muted small mb-2">
                    <span class="wp-stars"><i class="bi bi-star-fill"></i></span>
                    {{ number_format($listing->rating, 1) }} · {{ $listing->reviews_count }} reviews · Up to {{ $listing->capacity }} guests
                </div>
                <div>
                    @foreach ($listing->tags ?? [] as $tag)
                        <span class="wp-detail-tag">{{ $tag }}</span>
                    @endforeach
                </div>
            </div>
            <div class="text-end">
                <div class="wp-detail-price">${{ number_format($listing->price) }}</div>
                <div class="small text-muted">/event</div>
            </div>
        </div>
    </section>

    @if (!empty($listing->gallery))
        <section class="py-5" style="background: var(--wp-cream);">
            <div class="container">
                <h4 class="font-serif mb-4">Map Out Your Dream Layout</h4>
                <div class="row g-3">
                    @foreach ($listing->gallery as $img)
                        <div class="col-md-{{ (int) (12 / count($listing->gallery)) }}">
                            <div class="wp-grid-card" style="height: 320px;">
                                <img src="{{ asset($img) }}" alt="{{ $listing->name }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (!empty($listing->feature_cards))
        <x-image-grid
            bg="maroon"
            title="Space For All Your Guests"
            :columns="2"
            :images="collect($listing->feature_cards)->map(fn($c) => ['src' => asset($c['image']), 'caption' => $c['title']])->toArray()"
            imgHeight="230px"
        />
    @endif

    @if (!empty($listing->menu_options))
        <section class="py-5" style="background: var(--wp-cream);">
            <div class="container">
                <h4 class="font-serif mb-4">Accommodations For Your Cherished Guests</h4>
                <div class="row g-4">
                    @foreach ($listing->menu_options as $room)
                        <div class="col-md-6">
                            <div class="wp-room-card">
                                <img src="{{ asset($room['image'] ?? $listing->hero_image) }}" alt="{{ $room['name'] }}">
                                <div class="wp-room-card-caption">
                                    <div class="fw-semibold font-serif">{{ $room['name'] }}</div>
                                    <div class="small">{{ $room['note'] ?? '' }}</div>
                                    <div class="price">${{ number_format($room['price']) }} / {{ $room['unit'] ?? 'night' }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="py-5" style="background: var(--wp-maroon); color: var(--wp-white);">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4 wp-detail-review-summary">
                    <div class="score">{{ number_format($listing->rating, 1) }}</div>
                    <div class="wp-stars mb-3"><i class="bi bi-star-fill"></i> {{ $listing->reviews_count }} Reviews</div>
                    @foreach ([5,4,3,2,1] as $n)
                        <div class="wp-review-bar-row">
                            <span>{{ $n }}★</span>
                            <div class="bar"><span style="width: {{ $n === 5 ? 80 : ($n === 4 ? 40 : 10) }}%;"></span></div>
                        </div>
                    @endforeach
                    <a href="#" class="d-inline-block mt-3 small text-decoration-underline" style="color: var(--wp-white);">Read Our Reviews</a>
                </div>

                <div class="col-lg-8">
                    <h4 class="font-serif mb-4">Love Stories From Real Couples</h4>
                    <div class="wp-mini-review">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>Chary</strong>
                            <span class="wp-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                        </div>
                        <p class="mb-0 small text-muted">The venue was absolutely breathtaking. Every detail was managed with such elegance — our guests are still talking about it.</p>
                    </div>
                    <div class="wp-mini-review">
                        <div class="d-flex justify-content-between mb-1">
                            <strong>Vinchhou</strong>
                            <span class="wp-stars"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></span>
                        </div>
                        <p class="mb-0 small text-muted">Flawless from start to finish. The team went above and beyond. Highly recommend for any couple looking for luxury.</p>
                    </div>

                    <h5 class="font-serif mt-4 mb-3">Drop Us Your Review</h5>
                    <div class="wp-stars mb-3" style="font-size: 1.4rem;">
                        <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                    </div>
                    <textarea class="wp-input" rows="3" placeholder="Enter your feedback" style="color:#2a2a2a;"></textarea>
                </div>
            </div>
        </div>
    </section>

    <div class="wp-detail-actions">
        <div class="container d-flex gap-3">
            @auth
                <form method="POST" action="{{ route('booking.select', $listing) }}">
                    @csrf
                    <button type="submit" class="btn btn-wp-primary" style="padding:.8rem 2rem;">Book This Venue</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-wp-primary" style="padding:.8rem 2rem;">Log In to Book</a>
            @endauth
            <button type="button" class="btn btn-wp-outline-dark" style="padding:.8rem 2rem;">
                <i class="bi bi-heart"></i> Save
            </button>
        </div>
    </div>

</x-layout>
