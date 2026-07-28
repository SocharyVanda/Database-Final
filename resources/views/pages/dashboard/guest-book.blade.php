<x-dashboard-shell title="WedPod — Guest List" active="guests">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="wp-dash-search d-flex align-items-center gap-2">
            <i class="bi bi-search text-muted"></i>
            <input type="text" class="form-control form-control-sm border-0 bg-transparent" placeholder="Search guest">
        </div>
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light rounded-circle" style="width:40px; height:40px;"><i class="bi bi-bell"></i></button>
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('images/dashboard-avatar.jpg') }}" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;" alt="">
                <div>
                    <div class="fw-semibold small">{{ strtoupper(auth()->user()->name) }}</div>
                    <div class="text-muted" style="font-size: 0.7rem;">{{ auth()->user()->email }}</div>
                </div>
            </div>
        </div>
    </div>

    <h2 class="font-serif mb-4">Guest List</h2>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="wp-dash-stat accent">
                <span class="small opacity-75">Total Guests</span>
                <div class="stat-figure">{{ $totalGuests }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="wp-dash-stat">
                <span class="small opacity-75">Total Comments</span>
                <div class="stat-figure">{{ $totalComments }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="wp-dash-stat">
                <span class="small opacity-75">Total Scanned</span>
                <div class="stat-figure">{{ $totalScanned }}</div>
            </div>
        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-3">
        <a href="{{ route('guestbook.export') }}" class="btn btn-wp-outline-dark btn-sm"><i class="bi bi-filetype-csv"></i> Export CSV</a>
        <button type="button" class="btn btn-sm" style="background: var(--wp-green-dark); color:#fff; border-radius:6px;" onclick="window.print()">
            <i class="bi bi-printer"></i> Export PDF
        </button>
    </div>

    <div class="wp-dash-panel">
        @if ($entries->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-people fs-1 text-muted d-block mb-3"></i>
                <h5 class="font-serif">No guests yet</h5>
                <p class="text-muted small mb-3">
                    Share your <a href="{{ route('guestbook.qr') }}">digital guestbook QR code</a> at the venue to start collecting messages.
                </p>
            </div>
        @else
            <div class="table-responsive">
                <table class="wp-guestbook-table">
                    <thead>
                        <tr>
                            <th>Guest ID</th>
                            <th>Guest Name</th>
                            <th>Guests</th>
                            <th>Scanned At</th>
                            <th>Comments</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($entries as $entry)
                            <tr>
                                <td>{{ str_pad($entry->id, 2, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $entry->guest_name }}</td>
                                <td>{{ $entry->guest_count }} Guest{{ $entry->guest_count === 1 ? '' : 's' }}</td>
                                <td>{{ optional($entry->scanned_at)->format('H:i m/d/Y') }}</td>
                                <td>
                                    @if ($entry->comment)
                                        <span class="wp-comment-pill">{{ $entry->comment }}</span>
                                    @else
                                        <span class="text-muted small">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</x-dashboard-shell>
