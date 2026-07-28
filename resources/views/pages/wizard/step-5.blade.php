<x-wizard-shell
    :step="5"
    :prevUrl="route('wizard.step', 4)"
    :showFooterNav="false"
>
    <div class="wp-complete-box">
        <div class="wp-complete-icon">
            <i class="bi bi-check-lg"></i>
        </div>
        <h2 class="mb-3">Your Profile is all set.</h2>
        <p class="text-muted mb-0">
            Your wedding journey has officially begun. We're honored to be part of your story.
        </p>
    </div>

    <div class="wp-wizard-nav">
        <a href="{{ route('wizard.step', 4) }}" class="prev-step"><i class="bi bi-arrow-left"></i> Previous Step</a>

        <div class="d-flex gap-2">
            <a href="{{ route('home') }}" class="btn btn-wp-outline-dark" style="width:auto;">
                Go to Home <i class="bi bi-arrow-right"></i>
            </a>
            <form method="POST" action="{{ route('wizard.step.store', 5) }}">
                @csrf
                <button type="submit" class="btn btn-wp-dark" style="width:auto; padding:.7rem 1.75rem;">
                    Continue to dashboard
                </button>
            </form>
        </div>
    </div>
</x-wizard-shell>
