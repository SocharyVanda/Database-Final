<x-layout title="WedPod — Payment Successful">

    <section class="wp-result-shell">
        <div class="container text-center" style="max-width: 520px;">
            <a href="{{ route('booking.checkout') }}" class="d-inline-block mb-4 text-reset"><i class="bi bi-arrow-left"></i></a>

            <div class="wp-result-icon-success mx-auto mb-4">
                <i class="bi bi-check-lg"></i>
            </div>
            <h2 class="font-serif mb-4">Payment Successful!</h2>

            <div class="wp-receipt-card mb-4">
                <div class="wp-receipt-row"><span class="text-muted">Transaction ID</span><span class="fw-semibold">{{ $booking->transaction_id }}</span></div>
                <div class="wp-receipt-row"><span class="text-muted">Date &amp; Time</span><span class="fw-semibold">{{ $booking->paid_at->format('M j, Y, g:i A') }}</span></div>
                <div class="wp-receipt-row"><span class="text-muted">Payment Method</span><span class="fw-semibold">{{ $booking->payment_method }}</span></div>
                <div class="wp-receipt-row"><span class="text-muted">Venue</span><span class="fw-semibold">{{ $booking->listing->name ?? 'Wedding Package' }}</span></div>
            </div>

            <div class="mb-2 text-muted">Amount Transferred</div>
            <div class="fs-2 fw-bold mb-4">${{ number_format($booking->total, 2) }}</div>

            <div class="d-flex flex-column gap-3 align-items-center">
                <button type="button" class="btn" style="background: var(--wp-green-dark); color:#fff; border-radius:8px; padding:.8rem 2rem; width:auto;" onclick="window.print()">
                    <i class="bi bi-download"></i> Download Receipt
                </button>
                <a href="{{ route('booking.confirmation') }}" class="btn" style="background: var(--wp-maroon); color:#fff; border-radius:8px; padding:.8rem 2rem; width:auto;">
                    View Booking Confirmation
                </a>
                <a href="{{ route('dashboard') }}" class="text-muted small">Back to dashboard</a>
            </div>
        </div>
    </section>

</x-layout>
