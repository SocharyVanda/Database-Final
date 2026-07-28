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
                <h4 class="font-serif mb-4">Glimpse Your Perfect Event Space</h4>
                <div class="row g-3">
                    @foreach ($listing->gallery as $img)
                        <div class="col-md-4">
                            <div class="wp-grid-card" style="height: 260px;">
                                <img src="{{ asset($img) }}" alt="{{ $listing->name }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (!empty($listing->menu_options))
        <section class="py-5" style="background: var(--wp-maroon); color: var(--wp-white);">
            <div class="container">
                <h4 class="font-serif mb-4">Preview Our Exquisite Culinary Creations</h4>
                <div class="row g-4">
                    @foreach ($listing->menu_options as $menu)
                        <div class="col-md-4">
                            <div class="wp-menu-card">
                                <img src="{{ asset($menu['image']) }}" alt="{{ $menu['name'] }}">
                                <div class="body">
                                    <div class="fw-semibold font-serif">{{ $menu['name'] }}</div>
                                    <div class="price">${{ number_format($menu['price']) }} / {{ $menu['unit'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if (!empty($listing->feature_cards))
        <x-image-grid
            bg="cream"
            title="Space For All Your Guests"
            :columns="2"
            :images="collect($listing->feature_cards)->map(fn($c) => ['src' => asset($c['image']), 'caption' => $c['title']])->toArray()"
            imgHeight="230px"
        />
    @endif

    <x-rating-section heading="Love Stories From Real Couples" />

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
