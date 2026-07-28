<x-layout title="WedPod — Booking Summary">

    <section class="wp-booking-shell">
        <div class="container" style="max-width: 720px;">
            <a href="{{ route('booking.summary') }}" class="text-reset mb-4 d-inline-block"><i class="bi bi-arrow-left"></i></a>

            <div class="wp-stepper">
                <div class="step done"><span class="dot"></span>Selected Venue</div>
                <span class="line"></span>
                <div class="step done"><span class="dot"></span>Booked Venue</div>
                <span class="line"></span>
                <div class="step active"><span class="dot"></span>Booking Summary</div>
                <span class="line"></span>
                <div class="step"><span class="dot"></span>Payment Process</div>
            </div>

            <div class="wp-review-card-box">
                <div class="head">Summary</div>
                <div class="body">
                    @foreach ($cart['items'] as $item)
                        <div class="wp-review-line">
                            <span>{{ $item['name'] }}</span>
                            <span>${{ number_format($item['price'], 2) }}</span>
                        </div>
                    @endforeach

                    <hr>
                    <div class="wp-review-line fw-bold fs-5">
                        <span>Total</span>
                        <span style="color: var(--wp-maroon-light);">${{ number_format($total, 2) }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-2 small text-muted mt-3">
                        <i class="bi bi-shield-check"></i>
                        <div>
                            <strong>Secure Booking Guarantee</strong><br>
                            Encrypted &amp; Protected
                        </div>
                        <div class="ms-auto text-end">
                            By proceeding, you agree to WedPod's
                            <a href="#" class="wp-link-accent">Terms of Service</a> and
                            <a href="#" class="wp-link-accent">Venue Cancellation Policy</a>.
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-4 mt-3 small text-muted">
                        <span><i class="bi bi-question-circle"></i> Need Help?</span>
                        <span onclick="window.print()" style="cursor:pointer;"><i class="bi bi-printer"></i> Print Summary</span>
                    </div>

                    <a href="{{ route('booking.checkout') }}" class="btn mt-4 w-100" style="background: var(--wp-green-dark); color:#fff; border-radius:8px; padding:.9rem;">
                        Continue <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <style>
        .wp-stepper .step.done .dot { background: var(--wp-green-dark); border-color: var(--wp-green-dark); }
    </style>

</x-layout>
