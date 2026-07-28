<x-layout title="WedPod — Payment Failed">

    <section class="wp-result-shell justify-content-center align-items-center">
        <div class="container text-center" style="max-width: 520px;">
            <a href="{{ route('booking.checkout') }}" class="d-inline-block mb-4 text-reset"><i class="bi bi-arrow-left"></i></a>

            <div class="wp-result-icon-fail mx-auto mb-4">
                <i class="bi bi-exclamation-lg"></i>
            </div>
            <h2 class="mb-3" style="color: var(--wp-maroon-light);">Payment Fail</h2>
            <p class="text-muted mb-5">
                We're sorry but your transaction could not be processed.<br>
                Please check your card details or try a different payment method.
            </p>

            <div class="d-flex flex-column gap-3 align-items-center">
                <a href="{{ route('dashboard') }}" class="btn" style="background: var(--wp-maroon); color:#fff; border-radius:8px; padding:.8rem 2rem; width:auto;">
                    Back to dashboard
                </a>
                <a href="{{ route('booking.checkout') }}" class="btn" style="background: var(--wp-green-dark); color:#fff; border-radius:8px; padding:.8rem 2rem; width:auto;">
                    Change payment method
                </a>
            </div>
        </div>
    </section>

</x-layout>
