<x-centered-card
    title="WedPod — Check Your Inbox"
    image="{{ asset('images/auth-password-sent.jpg') }}"
    card-style="cream"
    :show-wordmark="false">

    <div class="wp-icon-badge">
        <i class="bi bi-envelope-check"></i>
    </div>

    <h2 class="mb-3">Check Your Inbox</h2>
    <p class="mb-4" style="opacity:.85;">
        We've sent a password reset link to your email address. Please follow the instructions
        in the email to regain access to your account.
    </p>

    <a href="{{ route('login') }}" class="btn-wp-dark d-inline-block text-decoration-none mb-3">
        Return to Login
    </a>

    <hr class="my-3" style="opacity:.15;">

    <p class="mb-1" style="opacity:.75;">Didn't receive the email?</p>
    <form method="POST" action="{{ route('password.resend') }}" class="mb-4">
        @csrf
        <button type="submit" class="btn btn-link p-0 fw-semibold" style="color: var(--wp-maroon-light); text-decoration: underline;">
            RESEND EMAIL
        </button>
    </form>

    <p class="mb-0 small" style="opacity:.6;">&copy; {{ date('Y') }} WEDPOD. BOUTIQUE LUXURY.</p>

</x-centered-card>