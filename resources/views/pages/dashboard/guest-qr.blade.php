<x-dashboard-shell title="WedPod — Guest List" active="guests">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div class="wp-dash-search d-flex align-items-center gap-2">
            <i class="bi bi-search text-muted"></i>
            <input type="text" class="form-control form-control-sm border-0 bg-transparent" placeholder="Search guest">
        </div>
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('images/dashboard-avatar.jpg') }}" class="rounded-circle" style="width:40px; height:40px; object-fit:cover;" alt="{{ $user->name }}">
            <div>
                <div class="fw-semibold small">{{ strtoupper($user->name) }}</div>
                <div class="text-muted" style="font-size: 0.7rem;">{{ $user->email }}</div>
            </div>
        </div>
    </div>

    <h2 class="font-serif mb-4">Guest List</h2>

    <div class="text-center">
        <span class="wp-qr-tag">Scan at the Venue</span>

        <div class="wp-qr-card">
            <div class="wp-qr-image">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=220x220&color=16332a&bgcolor=f2ede4&data={{ urlencode(route('guestbook.scan', $user)) }}"
                     alt="Digital guestbook QR code" style="width:100%;">
            </div>
            <p class="small text-muted mt-3 mb-0">
                Guests can scan this code at the venue to enter their digital guestbook message.
            </p>
        </div>

        <div class="wp-qr-actions">
            <a href="javascript:window.print()" class="action text-reset text-decoration-none">
                <i class="bi bi-printer"></i> Print
            </a>
            <a href="mailto:?subject=Our%20WedPod%20Guestbook&body={{ urlencode(route('guestbook.scan', $user)) }}" class="action text-reset text-decoration-none">
                <i class="bi bi-envelope"></i> Email
            </a>
            <button type="button" class="action border-0 bg-transparent"
                    onclick="navigator.clipboard.writeText('{{ route('guestbook.scan', $user) }}'); this.querySelector('span').textContent='Copied!';">
                <i class="bi bi-link-45deg"></i> <span>Copy Link</span>
            </button>
        </div>

        <p class="text-muted small">
            {{ $entryCount }} guest{{ $entryCount === 1 ? '' : 's' }} have left a message so far.
        </p>

        <div class="d-flex justify-content-center gap-3 mt-3">
            <a href="{{ route('dashboard') }}" class="btn btn-wp-outline-dark" style="width:auto; padding:.7rem 1.75rem;">Save Progress</a>
            <a href="{{ route('guestbook.entries') }}" class="btn btn-wp-dark" style="width:auto; padding:.7rem 1.75rem;">Continue</a>
        </div>
    </div>

</x-dashboard-shell>
