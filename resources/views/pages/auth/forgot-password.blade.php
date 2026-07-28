<x-centered-card
    title="WedPod — Forgot Password"
    image="{{ asset('images/auth-forgot-password.jpg') }}"
    card-style="green">

    <h2 class="mb-3">Forgot Password?</h2>
    <p class="mb-4" style="opacity:.85;">Enter your email address and we'll send you a link to reset your password.</p>

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4 text-start">
            <label for="email" class="wp-form-label text-uppercase" style="color: var(--wp-cream); letter-spacing: .5px;">
                Email Address
            </label>
            <input type="email" id="email" name="email" class="wp-input" placeholder="name@example.com" required>
        </div>

        <button type="submit" class="btn-wp-dark mb-3" style="background: rgba(255,255,255,.15); border: 1px solid rgba(255,255,255,.3);">
            Send Reset Link
        </button>
    </form>

    <a href="{{ route('login') }}" class="d-inline-flex align-items-center gap-2 text-decoration-none" style="color: var(--wp-cream);">
        <i class="bi bi-arrow-left"></i> Back to Login
    </a>

</x-centered-card>