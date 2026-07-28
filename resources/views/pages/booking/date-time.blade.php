@php
    $today = now();
    $selectedDate = old('event_date', $cart['event_date']);
@endphp

<x-layout title="WedPod — Pick a Date">

    <section class="wp-booking-shell">
        <div class="container">
            <div class="small text-muted mb-2">
                <a href="{{ route('venues.index') }}" class="text-reset">Venues</a> ›
                <a href="{{ route('venues.show', $listing) }}" class="text-reset">{{ $listing->name }}</a>
            </div>

            <div class="row g-4">
                <div class="col-lg-5">
                    <h2 class="font-serif">{{ $listing->name }}</h2>
                    <div class="wp-stars mb-2"><i class="bi bi-star-fill"></i> {{ number_format($listing->rating, 1) }} ({{ $listing->reviews_count }} Reviews)</div>
                    <div class="text-muted mb-3"><i class="bi bi-geo-alt"></i> {{ $listing->location }}</div>

                    <div class="wp-grid-card mb-3" style="height: 220px;">
                        <img src="{{ asset($listing->hero_image) }}" alt="{{ $listing->name }}">
                    </div>

                    <div class="row g-2 mb-3">
                        @foreach (array_slice($listing->gallery ?? [], 0, 2) as $img)
                            <div class="col-6">
                                <div class="wp-grid-card" style="height: 110px;">
                                    <img src="{{ asset($img) }}" alt="">
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <h6 class="font-serif">About the Space</h6>
                    <p class="text-muted small">{{ $listing->description }}</p>

                    <div class="d-flex gap-3 small text-muted">
                        <span><i class="bi bi-people"></i> {{ $listing->capacity }} Guests</span>
                        <span><i class="bi bi-shield-check"></i> Full License</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <form method="POST" action="{{ route('booking.date-time.store') }}" class="wp-datetime-panel" id="dateTimeForm">
                        @csrf
                        <h4 class="font-serif mb-4" style="color: var(--wp-white);">Pick a date</h4>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="calendar-box">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <i class="bi bi-chevron-left"></i>
                                        <strong>{{ $today->format('F Y') }}</strong>
                                        <i class="bi bi-chevron-right"></i>
                                    </div>
                                    <div class="wp-calendar-grid">
                                        @foreach (['Su','Mo','Tu','We','Th','Fr','Sa'] as $d)
                                            <div class="dow">{{ $d }}</div>
                                        @endforeach

                                        @php
                                            $start = $today->copy()->startOfMonth();
                                            $offset = (int) $start->format('w');
                                            $daysInMonth = (int) $today->copy()->endOfMonth()->format('d');
                                        @endphp

                                        @for ($i = 0; $i < $offset; $i++)
                                            <div class="day muted"></div>
                                        @endfor

                                        @for ($d = 1; $d <= $daysInMonth; $d++)
                                            @php $dateStr = $today->copy()->startOfMonth()->addDays($d - 1)->format('Y-m-d'); @endphp
                                            <label class="day @if($selectedDate === $dateStr) selected @endif" style="cursor:pointer;">
                                                <input type="radio" name="event_date" value="{{ $dateStr }}" class="d-none"
                                                       onclick="document.querySelectorAll('.day').forEach(x=>x.classList.remove('selected')); this.closest('.day').classList.add('selected');"
                                                       @checked($selectedDate === $dateStr)>
                                                {{ $d }}
                                            </label>
                                        @endfor
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="mb-3" style="color: var(--wp-white);">Available Slots</h6>
                                @foreach ($slots as $key => $slot)
                                    <label class="wp-slot-card d-block mb-2 @if(($cart['timeslot'] ?? null) === $key) selected @endif" style="cursor:pointer;">
                                        <input type="radio" name="timeslot" value="{{ $key }}" class="d-none js-slot"
                                               @checked(old('timeslot', $cart['timeslot']) === $key)
                                               onclick="document.querySelectorAll('.wp-slot-card').forEach(x=>x.classList.remove('selected')); this.closest('.wp-slot-card').classList.add('selected');">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="label">{{ $slot['label'] }}</span>
                                            <span class="price">${{ number_format($slot['price']) }}</span>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <hr style="border-color: rgba(255,255,255,.2);" class="my-4">

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="small opacity-75">SELECTED DATE</div>
                                <div class="fw-semibold">{{ $selectedDate ? \Carbon\Carbon::parse($selectedDate)->format('l, d M Y') : 'Choose a date' }}</div>
                            </div>
                            <div class="text-end">
                                <div class="small opacity-75">ESTIMATED TOTAL</div>
                                <div class="fs-4 fw-bold">${{ number_format($listing->price) }}</div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-wp-outline-dark w-100 mt-4">Confirm Booking</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

</x-layout>
