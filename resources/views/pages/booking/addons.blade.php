<x-layout title="WedPod — Add-Ons &amp; Extras">

    <section class="wp-booking-shell">
        <div class="container">
            <p class="small text-uppercase mb-1" style="color: var(--wp-maroon-light); letter-spacing: .5px;">Elevate Your Day</p>
            <h2 class="font-serif mb-2">Boutique Add-Ons &amp; Curated Extras</h2>
            <p class="text-muted mb-4" style="max-width: 620px;">
                Transform your celebration into a sensory masterpiece with our hand-selected luxury services.
            </p>

            <div class="row g-4">
                <div class="col-lg-8">
                    @forelse ($catalogue as $item)
                        <div class="wp-addon-card">
                            <span class="wp-addon-badge">{{ $item['badge'] }}</span>
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}">
                            <div class="body">
                                <div>
                                    <h6 class="font-serif mb-1">{{ $item['name'] }}</h6>
                                    <p class="small text-muted mb-2">{{ $item['description'] }}</p>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="fw-semibold">${{ number_format($item['price'], 2) }} / {{ $item['unit'] }}</span>
                                    <form method="POST" action="{{ route('booking.addons.add') }}">
                                        @csrf
                                        <input type="hidden" name="name" value="{{ $item['name'] }}">
                                        <input type="hidden" name="description" value="{{ $item['description'] }}">
                                        <input type="hidden" name="image" value="{{ $item['image'] }}">
                                        <input type="hidden" name="price" value="{{ $item['price'] }}">
                                        <input type="hidden" name="unit" value="{{ $item['unit'] }}">
                                        <button type="submit" class="btn btn-sm" style="background: var(--wp-green-dark); color:#fff; border-radius:6px; padding:.4rem 1rem;">
                                            + Add
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted">No add-ons available right now — continue to your booking summary.</p>
                    @endforelse

                    <div class="text-center mt-3">
                        <a href="{{ route('booking.summary') }}" class="text-danger text-decoration-underline small">See More</a>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="wp-cart-panel">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="font-serif mb-0">Review Extras</h6>
                            <i class="bi bi-cart3"></i>
                        </div>
                        <p class="small text-muted mb-3">Your selected luxury upgrades</p>

                        @if (empty($cart['items']))
                            <div class="wp-cart-empty">
                                <i class="bi bi-bag fs-3 d-block mb-2"></i>
                                Select an item to begin tailoring your unforgettable day.
                            </div>
                        @else
                            @foreach ($cart['items'] as $index => $item)
                                <div class="wp-summary-line-item">
                                    <img src="{{ asset($item['image'] ?? $listing_hero ?? 'images/hero.jpg') }}" alt="">
                                    <div class="flex-grow-1">
                                        <div class="small fw-semibold">{{ $item['name'] }}</div>
                                        <div class="small text-muted">{{ ucfirst($item['kind']) }}</div>
                                    </div>
                                    <div class="price">${{ number_format($item['price'], 2) }}</div>
                                    @if ($item['kind'] !== 'package')
                                        <form method="POST" action="{{ route('booking.addons.remove', $index) }}">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm text-muted border-0"><i class="bi bi-x-lg"></i></button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        @endif

                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <span class="text-muted">Subtotal</span>
                            <span class="fw-bold">${{ number_format($total, 2) }}</span>
                        </div>
                        <a href="{{ route('booking.summary') }}" class="btn btn-wp-dark d-block text-center">Proceed to Review</a>
                        <p class="small text-muted mt-2 mb-0 text-center">Prices exclude applicable local taxes and service fees.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-layout>
