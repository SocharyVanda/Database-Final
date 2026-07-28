<x-dashboard-shell title="WedPod — Dashboard" active="dashboard">

    {{-- Topbar --}}
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="wp-dash-search d-flex align-items-center gap-2">
            <i class="bi bi-search text-muted"></i>
            <input type="text" class="form-control form-control-sm border-0 bg-transparent" placeholder="Search anything">
        </div>

        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light rounded-circle" style="width:40px; height:40px;">
                <i class="bi bi-bell"></i>
            </button>
            <button class="btn btn-light rounded-circle" style="width:40px; height:40px;">
                <i class="bi bi-search"></i>
            </button>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/dashboard-avatar.jpg') }}" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;" alt="{{ auth()->user()->name ?? 'Account' }}">
                <div>
                    <div class="fw-semibold small">{{ strtoupper(auth()->user()->name ?? 'Rochary') }}</div>
                    <div class="text-muted" style="font-size: 0.7rem;">Wedding planning dashboard</div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="font-serif mb-4">Your Dashboard</h2>

    @php
        $bookingsCount = auth()->user()->bookings()->count();
        $guestsCount = auth()->user()->guestBookEntries()->sum('guest_count');
    @endphp

    {{-- Stat cards --}}
    <div class="row g-3 mb-4">
        @foreach ([
            ['label' => 'Total Booking', 'value' => $bookingsCount, 'accent' => true],
            ['label' => 'Total Venue', 'value' => auth()->user()->bookings()->whereHas('listing', fn($q) => $q->where('category','venue'))->count(), 'accent' => false],
            ['label' => 'Total Cater', 'value' => auth()->user()->bookings()->whereHas('listing', fn($q) => $q->where('category','catering'))->count(), 'accent' => false],
            ['label' => 'Total Guests', 'value' => $guestsCount, 'accent' => false],
        ] as $stat)
            <div class="col-6 col-lg-3">
                <div class="wp-dash-stat {{ $stat['accent'] ? 'accent' : '' }}">
                    <div class="d-flex justify-content-between">
                        <span class="small opacity-75">{{ $stat['label'] }}</span>
                        <i class="bi bi-arrow-up-right-circle opacity-75"></i>
                    </div>
                    <div class="stat-figure">{{ $stat['value'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        {{-- Recent activity --}}
        <div class="col-lg-8">
            <div class="wp-dash-panel">
                <h5 class="font-serif mb-3">Recent activity</h5>

                <div class="d-flex justify-content-between text-muted small text-uppercase mb-2" style="letter-spacing:.5px;">
                    <span>Activity</span>
                    <span>Date</span>
                </div>

                @php
                    $activity = collect();
                    foreach (auth()->user()->bookings()->latest()->take(5)->get() as $b) {
                        $activity->push([
                            'icon' => 'bi-file-earmark-text',
                            'text' => ($b->status === 'paid' ? 'Payment processed: ' : 'Booking started: ') . ($b->listing->name ?? 'Wedding package'),
                            'status' => $b->status === 'paid' ? 'confirmed' : 'pending',
                            'time' => $b->created_at->diffForHumans(),
                        ]);
                    }
                    foreach (auth()->user()->guestBookEntries()->latest('scanned_at')->take(4)->get() as $g) {
                        $activity->push([
                            'icon' => 'bi-person-plus',
                            'text' => 'New guestbook message: ' . $g->guest_name,
                            'status' => 'confirmed',
                            'time' => optional($g->scanned_at)->diffForHumans(),
                        ]);
                    }
                @endphp

                @forelse ($activity->sortByDesc('time')->take(8) as $row)
                    <div class="wp-dash-activity-row">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi {{ $row['icon'] }} text-muted"></i>
                            <span>{{ $row['text'] }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <span class="wp-status-pill {{ $row['status'] }}">{{ strtoupper($row['status']) }}</span>
                            <span class="text-muted small" style="min-width: 90px; text-align:right;">{{ $row['time'] }}</span>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">No activity yet — once you book a venue or receive guestbook messages, they'll show up here.</p>
                @endforelse
            </div>
        </div>

        {{-- Upcoming timeline --}}
        <div class="col-lg-4">
            <div class="wp-dash-panel h-100">
                <h5 class="font-serif mb-4" style="color: var(--wp-maroon);">Upcoming Timeline</h5>

                @php $upcoming = auth()->user()->bookings()->whereNotNull('event_date')->where('event_date', '>=', now())->orderBy('event_date')->take(3)->get(); @endphp

                @forelse ($upcoming as $event)
                    <div class="wp-dash-timeline-item">
                        <div class="wp-dash-timeline-dot"></div>
                        <div>
                            <div class="fw-semibold font-serif">{{ $event->listing->name ?? 'Wedding event' }}</div>
                            <div class="text-muted small">{{ $event->timeslot }}</div>
                            <div class="text-muted small">{{ optional($event->event_date)->format('M j, Y') }}</div>
                        </div>
                    </div>
                @empty
                    <p class="text-muted small">Nothing on the calendar yet — book a venue to see it here.</p>
                @endforelse

                <div class="rounded-3 p-3 mt-3 text-center small" style="background: var(--wp-cream-dark);">
                    <a href="{{ route('guestbook.qr') }}" class="text-reset text-decoration-none">
                        <i class="bi bi-qr-code"></i> Generate your digital guestbook QR code &rarr;
                    </a>
                </div>
            </div>
        </div>
    </div>

</x-dashboard-shell>
