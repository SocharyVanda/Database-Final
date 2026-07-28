<x-layout :title="'WedPod — ' . $listing->name">

    <header class="wp-detail-hero" style="background-image: url('{{ asset($listing->hero_image) }}'); background-color:#8a6d1f;">
        <div class="container wp-detail-hero-content">
            <h1 class="font-script mb-1" style="font-size: 2.6rem;">{{ $listing->name }}</h1>
            <div class="wp-stars mb-1"><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i></div>
            <p class="mb-0">{{ $listing->subtitle }}</p>
        </div>
    </header>

    @if (!empty($listing->menu_options))
        <section class="py-5" style="background: var(--wp-cream);">
            <div class="container">
                <h4 class="font-serif mb-4">Explore Our Booth Setup Options</h4>
                <div class="row g-4">
                    @foreach ($listing->menu_options as $booth)
                        <div class="col-md-4">
                            <div class="wp-booth-card">
                                <img src="{{ asset($booth['image']) }}" alt="{{ $booth['name'] }}">
                                <div class="wp-booth-card-body text-center">
                                    <div class="fw-semibold font-serif">{{ $booth['name'] }}</div>
                                    <div class="price">${{ number_format($booth['price']) }} / {{ $booth['unit'] }}</div>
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
            <h4 class="font-serif text-center mb-4">Select Your Dream Editing Filter</h4>

            <div class="wp-preset-preview mb-4">
                <div class="swatch" style="background-image: url('{{ asset($listing->hero_image) }}');"></div>
                <div class="info">
                    <div class="d-flex justify-content-between align-items-center small text-muted mb-1">
                        <i class="bi bi-chevron-left"></i>
                        <span>4 of 5 presets</span>
                        <i class="bi bi-chevron-right"></i>
                    </div>
                    <div class="fw-semibold">The Grand Ballroom preset</div>
                    <div class="wp-preset-swatches">
                        <span style="background: var(--wp-maroon);"></span>
                        <span style="background: #1a1a1a;"></span>
                        <span style="background: var(--wp-green);"></span>
                        <span style="background: #c9a24b;"></span>
                        <span style="background: #eee;"></span>
                    </div>
                </div>
            </div>

            @if (!empty($listing->gallery))
                <h5 class="text-center mb-3">See the Final Shots</h5>
                <div class="row g-3">
                    @foreach ($listing->gallery as $img)
                        <div class="col-md-4">
                            <div class="wp-grid-card" style="height: 220px;">
                                <img src="{{ asset($img) }}" alt="">
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @if (!empty($listing->feature_cards))
        <section class="py-5" style="background: var(--wp-cream);">
            <div class="container">
                <h4 class="font-serif mb-4">Enhance Your Special Event Package</h4>
                <div class="row g-4">
                    @foreach ($listing->feature_cards as $extra)
                        <div class="col-md-4">
                            <div class="wp-menu-card">
                                <img src="{{ asset($extra['image']) }}" alt="{{ $extra['title'] }}">
                                <div class="body">
                                    <div class="fw-semibold font-serif">{{ $extra['title'] }}</div>
                                    <div class="price">+ ${{ $extra['price'] }} / {{ $extra['unit'] }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <div class="wp-detail-actions">
        <div class="container d-flex gap-3">
            @auth
                <form method="POST" action="{{ route('booking.select', $listing) }}">
                    @csrf
                    <button type="submit" class="btn btn-wp-primary" style="padding:.8rem 2rem;">Book This Package</button>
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
