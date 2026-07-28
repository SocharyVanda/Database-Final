<x-layout title="WedPod — You're All Set">

    <section class="wp-confirmation-shell" style="background-image: url('{{ asset('images/hero.jpg') }}');">
        <div class="wp-confirmation-card">
            <div class="wp-complete-icon mx-auto" style="background: var(--wp-maroon);">
                <i class="bi bi-check-lg"></i>
            </div>
            <h2 class="mb-3" style="color: var(--wp-maroon-light);">You're All Set!</h2>
            <p class="text-muted mb-3">
                Your wedding journey has officially begun. We're honored to be part of your story.
            </p>

            <div class="wp-booking-ref">
                <div class="label">Booking Reference</div>
                <div class="value">{{ $booking->reference }}</div>
            </div>

            <p class="small mb-4" style="color: var(--wp-maroon-light);">
                A confirmation email will be sent to you soon.
            </p>

            <div class="d-flex justify-content-center gap-3 flex-wrap">
                <a href="{{ route('dashboard') }}" class="btn btn-wp-dark" style="width:auto; padding:.8rem 2rem;">
                    Go to Dashboard <i class="bi bi-arrow-right"></i>
                </a>
                <button type="button" class="btn" style="background: var(--wp-maroon); color:#fff; border-radius:6px; padding:.8rem 2rem;" onclick="window.print()">
                    <i class="bi bi-download"></i> Download Confirmation PDF
                </button>
            </div>
        </div>
    </section>

</x-layout>
