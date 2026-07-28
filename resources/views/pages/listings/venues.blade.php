<x-layout title="WedPod — Search Venues">

    <section class="wp-search-hero">
        <div class="container">
            <form method="GET" action="{{ route('venues.index') }}" class="wp-search-box mb-4">
                <i class="bi bi-search text-muted"></i>
                <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search venues by name…">
                <button type="submit" class="btn btn-wp-primary btn-sm">Search</button>
            </form>
        </div>
    </section>

    <section class="wp-browse-shell">
        <div class="container">

            @if ($hasFilters)
                {{-- ============= FILTERED VENUE (list) LAYOUT ============= --}}
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <div>
                        <span class="fw-semibold">{{ $venues->count() }}</span> venues found
                        @if(!empty($filters['q']))
                            for <span style="color: var(--wp-maroon);">"{{ $filters['q'] }}"</span>
                        @endif
                    </div>
                </div>

                <div class="mb-4">
                    @if(!empty($filters['type']))
                        <span class="wp-filter-chip">{{ $filters['type'] }}</span>
                    @endif
                    @if(!empty($filters['price']))
                        <span class="wp-filter-chip">{{ str_replace('_', ' ', $filters['price']) }}</span>
                    @endif
                    @if(!empty($filters['date']))
                        <span class="wp-filter-chip">{{ $filters['date'] }}</span>
                    @endif
                    <a href="{{ route('venues.index') }}" class="wp-filter-chip clear">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                </div>

                @forelse ($venues as $v)
                    <a href="{{ route('venues.show', $v) }}" class="wp-list-row text-decoration-none text-reset">
                        <img src="{{ asset($v->hero_image) }}" alt="{{ $v->name }}">
                        <div class="info">
                            <div class="fw-semibold font-serif">{{ $v->name }}</div>
                            <div class="text-muted small">{{ $v->type }} · Up to {{ $v->capacity }} guests</div>
                        </div>
                        <div class="price">${{ number_format($v->price) }}</div>
                    </a>
                @empty
                @endforelse

                @if ($venues->isEmpty())
                    <div class="wp-empty-state">
                        <div class="wp-empty-icon"><i class="bi bi-emoji-frown"></i></div>
                        <h3 class="font-serif mb-3">No Venue Found</h3>
                        <p class="text-muted mb-4">
                            We couldn't find venues matching
                            "{{ $filters['q'] ?? $filters['type'] ?? 'your search' }}" in your selected criteria. Try:
                        </p>
                        <div class="d-flex justify-content-center gap-2 flex-wrap mb-4">
                            <span class="wp-filter-chip">Widen Date Range</span>
                            <span class="wp-filter-chip">"Ballroom"</span>
                            <span class="wp-filter-chip">Outdoor Venue</span>
                        </div>
                        <a href="{{ route('venues.index') }}" class="btn btn-wp-dark" style="width:auto; padding:.8rem 2rem;">
                            Browse All Venues
                        </a>
                    </div>
                @endif

            @else
                {{-- ============= SEARCH VENUE (grid + sidebar filter) ============= --}}
                <div class="row g-4">
                    <div class="col-lg-3">
                        <form method="GET" action="{{ route('venues.index') }}" class="wp-filter-panel">
                            <label class="section-label">Type</label>
                            @foreach (['All' => 'All Venues'] + $types->mapWithKeys(fn($t) => [$t => $t])->toArray() as $val => $label)
                                <button type="submit" name="type" value="{{ $val === 'All' ? '' : $val }}"
                                        class="wp-filter-option @if(($filters['type'] ?? '') === $val || (empty($filters['type']) && $val === 'All')) active @endif">
                                    {{ $label }}
                                </button>
                            @endforeach

                            <label class="section-label">Price</label>
                            <button type="submit" name="price" value="under_2k" class="wp-filter-option">Under $2k</button>
                            <button type="submit" name="price" value="2k_5k" class="wp-filter-option">$2k – $5k</button>
                            <button type="submit" name="price" value="5k_plus" class="wp-filter-option">$5k+</button>

                            <label class="section-label">Date Available</label>
                            <input type="date" name="date" class="wp-input" value="{{ $filters['date'] ?? '' }}">

                            <button type="submit" class="btn btn-wp-dark mt-3">Filter</button>
                        </form>
                    </div>

                    <div class="col-lg-9">
                        <div class="wp-pill-tabs">
                            <a href="{{ route('venues.index') }}" class="wp-pill-tab active">All</a>
                            @foreach ($types as $t)
                                <a href="{{ route('venues.index', ['type' => $t]) }}" class="wp-pill-tab">{{ $t }}</a>
                            @endforeach
                        </div>

                        <div class="row g-4">
                            @foreach ($venues as $v)
                                <div class="col-md-6">
                                    <a href="{{ route('venues.show', $v) }}" class="text-decoration-none text-reset">
                                        <div class="wp-venue-result-card">
                                            <img src="{{ asset($v->hero_image) }}" alt="{{ $v->name }}">
                                            <div class="wp-venue-result-body">
                                                <div class="fw-semibold font-serif">{{ $v->name }}</div>
                                                <div class="text-muted small mb-1">{{ $v->type }} - {{ $v->capacity }} cap</div>
                                                <div class="price">${{ number_format($v->price) }}</div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

        </div>
    </section>

</x-layout>
