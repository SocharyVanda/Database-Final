<x-layout title="WedPod — Finalize Your Booking">

    <section class="wp-booking-shell">
        <div class="container" style="max-width: 720px;">
            <a href="{{ route('booking.review') }}" class="text-reset mb-4 d-inline-block"><i class="bi bi-arrow-left"></i></a>

            <div class="wp-stepper">
                <div class="step done"><span class="dot"></span>Selected Venue</div>
                <span class="line"></span>
                <div class="step done"><span class="dot"></span>Booked Venue</div>
                <span class="line"></span>
                <div class="step done"><span class="dot"></span>Booking Summary</div>
                <span class="line"></span>
                <div class="step active"><span class="dot"></span>Payment Process</div>
            </div>

            <p class="text-uppercase small mb-4" style="color: #b08a4e; letter-spacing: .5px;">Finalize Your Booking</p>

            <form method="POST" action="{{ route('booking.pay') }}" class="wp-payment-card">
                @csrf
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="font-serif mb-0">Payment Method</h5>
                    <div class="d-flex gap-2">
                        <i class="bi bi-credit-card-2-front fs-5"></i>
                        <i class="bi bi-credit-card fs-5"></i>
                    </div>
                </div>

                <label class="wp-form-label">Name on card</label>
                <input type="text" name="card_name" class="wp-input mb-3" placeholder="Evelyn Thorne" required value="{{ old('card_name') }}">
                @error('card_name') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                <label class="wp-form-label">Card Number</label>
                <input type="text" name="card_number" class="wp-input mb-1" placeholder="4412 8890 1234" required
                       maxlength="19" value="{{ old('card_number') }}">
                <div class="small text-muted mb-3">
                    Tip: a number ending in an even digit simulates a successful payment; an odd digit simulates a decline.
                </div>
                @error('card_number') <div class="text-danger small mb-2">{{ $message }}</div> @enderror

                <div class="row g-3 mb-4">
                    <div class="col-6">
                        <label class="wp-form-label">Expiry Date</label>
                        <input type="text" name="expiry" class="wp-input" placeholder="MM/YY" required value="{{ old('expiry') }}">
                    </div>
                    <div class="col-6">
                        <label class="wp-form-label">CVC / CVV</label>
                        <input type="text" name="cvc" class="wp-input" placeholder="•••" maxlength="4" required value="{{ old('cvc') }}">
                    </div>
                </div>

                <div class="d-flex align-items-start gap-2 small text-muted p-3 mb-4" style="background: var(--wp-cream-dark); border-radius: 8px;">
                    <i class="bi bi-shield-lock"></i>
                    Payments are processed using bank-grade encryption. Your sensitive information is never stored on our servers.
                </div>

                <div class="d-flex gap-3">
                    <button type="submit" class="btn btn-wp-dark" style="width:auto; padding:.8rem 2rem;">
                        Pay ${{ number_format($total, 2) }}
                    </button>
                    <a href="{{ route('booking.review') }}" class="btn btn-wp-outline-dark" style="width:auto; padding:.8rem 2rem;">Cancel</a>
                </div>
            </form>
        </div>
    </section>

    <style>
        .wp-stepper .step.done .dot { background: var(--wp-green-dark); border-color: var(--wp-green-dark); }
    </style>

</x-layout>
