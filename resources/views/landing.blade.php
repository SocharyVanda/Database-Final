<x-layout title="WedPod — Make Your Wedding Day More Memorable">

{{-- ============================ HERO ============================ --}}
<header class="wp-hero" style="background-image: url('{{ asset('images/hero.jpg') }}');">
    <div class="wp-hero-content">
        <h1 class="font-script wp-hero-title mb-2">WedPod</h1>
        <h2 class="font-serif wp-hero-sub mb-3">make your wedding<br>day more memorable</h2>
        <p class="wp-hero-desc mb-4">
            Experience the pinnacle of boutique wedding planning with our curated collection of world-class
            venues and exclusive artisan services.
        </p>
        <div class="d-flex gap-3">
            <a href="#" class="btn btn-wp-primary">Start Planning</a>
            <a href="#" class="btn btn-wp-outline">Search for Venue</a>
        </div>
    </div>
</header>

{{-- ============================ SERVICES STRIP ============================ --}}
<section class="wp-services">
    <div class="container">
        <div class="row text-center g-4">
            @foreach ([
                ['icon' => 'bi-basket3', 'label' => 'Catering', 'route' => 'catering'],
                ['icon' => 'bi-flower1', 'label' => 'Decorating', 'route' => 'decorating'],
                ['icon' => 'bi-geo-alt', 'label' => 'Venue', 'route' => 'venue'],
                ['icon' => 'bi-camera', 'label' => 'Photography', 'route' => 'photography'],
                ['icon' => 'bi-easel', 'label' => 'Booth', 'route' => 'booth'],
            ] as $service)
                <div class="col-6 col-md-4 col-lg-2 mx-lg-auto">
                    <a href="{{ route($service['route']) }}" class="text-decoration-none text-reset">
                        <div class="wp-service-icon">
                            <i class="bi {{ $service['icon'] }}"></i>
                        </div>
                        <div class="font-serif">{{ $service['label'] }}</div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============================ TRENDING VENUES ============================ --}}
<section class="wp-trending">
    <div class="container">
        <div class="row align-items-end mb-4">
            <div class="col-lg-8">
                <p class="text-uppercase small mb-2" style="letter-spacing:1px; opacity:.7;">Explore</p>
                <h2 class="font-serif mb-3">Trending Wedding Venue</h2>
                <p class="mb-0" style="max-width:520px; opacity:.85;">
                    Each venue in our portfolio is hand-selected for its architectural significance,
                    impeccable service, and unique atmosphere.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="#" class="view-all">View All Venues</a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-5">
                <div class="wp-venue-card" style="height: 560px;">
                    <img src="{{ asset('images/venue-1.jpg') }}" alt="Traditional Khmer wedding venue">
                    <div class="wp-venue-caption">
                        A harmonious synthesis of splendor - traditional Khmer ornaments and a lush garden.
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="row g-4 h-100">
                    <div class="col-12">
                        <div class="wp-venue-card" style="height: 265px;">
                            <img src="{{ asset('images/venue-2.jpg') }}" alt="Elegant evening ceremony venue">
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="wp-venue-card" style="height: 265px;">
                            <img src="{{ asset('images/venue-3.jpg') }}" alt="Wedding celebration moment">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================ BOOTH BANNER ============================ --}}
<section class="py-5" style="background: var(--wp-cream);">
    <div class="container">
        <div class="wp-booth-banner" style="background-image: url('{{ asset('images/booth.jpg') }}');">
            <div class="wp-booth-banner-content">
                <p class="text-uppercase small mb-2" style="letter-spacing:1px; opacity:.8;">Your Journey Together</p>
                <h3 class="font-serif" style="font-size: 2.2rem; max-width: 420px;">
                    Checkout booth for your wedding
                </h3>
            </div>
        </div>
    </div>
</section>

{{-- ============================ HOW IT WORKS ============================ --}}
<section class="py-5" style="background: var(--wp-cream);">
    <div class="container py-4">
        <h2 class="font-serif text-center mb-5">How it works</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="wp-how-card">
                    <h5>Discovery</h5>
                    <p>Browse our curated portfolio of global venues and exclusive artisan partners to find your perfect aesthetic match.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="wp-how-card">
                    <h5>Curation</h5>
                    <p>Work with a dedicated concierge to tailor every detail, from floral architecture to bespoke culinary experiences.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="wp-how-card">
                    <h5>Execution</h5>
                    <p>Our on-site coordination team ensures every element is perfectly placed for a seamless, unforgettable celebration.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================ ABOUT US ============================ --}}
<section class="wp-about">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="font-script mb-4" style="font-size: 3rem;">About us</h2>
                <p>
                    Welcome to our wedding booking platform, where dream weddings become reality. We are
                    dedicated to simplifying the wedding planning journey by connecting couples with trusted
                    venues, photographers, caterers, decorators, entertainment providers, and other wedding
                    professionals — all in one convenient place.
                </p>
                <p>
                    We believe every love story deserves a beautiful beginning, and we're here to help create
                    the wedding experience you've always imagined.
                </p>
            </div>
            <div class="col-lg-6">
                <div style="height: 360px;">
                    <img src="{{ asset('images/about.jpg') }}" alt="Ornate wedding venue interior">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================ REVIEWS ============================ --}}
<section class="wp-reviews">
    <div class="container">
        <h2 class="font-script mb-5" style="font-size: 3rem;">Review</h2>

        <div class="row g-4">
            @foreach ([
                [
                    'name' => 'Jessica Chen',
                    'age' => '33 years old',
                    'avatar' => 'reviewer-1.jpg',
                    'text' => 'I had an amazing experience using this wedding booking website. The platform was easy to navigate, and I was able to find and compare multiple vendors within minutes.',
                    'stars' => 4,
                    'col' => 'col-md-6',
                ],
                [
                    'name' => 'Nat',
                    'age' => '26 years old',
                    'avatar' => 'reviewer-2.jpg',
                    'text' => 'I was able to find the things that I would love to help through this website. Highly recommend!!',
                    'stars' => 4,
                    'col' => 'col-md-6',
                ],
                [
                    'name' => 'Emmy Liu',
                    'age' => '33 years old',
                    'avatar' => 'reviewer-3.jpg',
                    'text' => 'From venue selection to photography and catering, everything was organized in one place, which saved me a lot of time and stress. The booking process was smooth, and the vendor profiles provided all the details I needed to make informed decisions. I highly recommend this website to any couple looking for a hassle-free wedding planning experience.',
                    'stars' => 4,
                    'col' => 'col-12',
                ],
            ] as $review)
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

</x-layout>