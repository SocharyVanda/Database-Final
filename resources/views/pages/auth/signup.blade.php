<x-auth-split
    title="WedPod — Create an Account"
    image="{{ asset('images/auth-signup.jpg') }}"
    image-position="left">

    <h1 class="font-serif wp-auth-title mb-2">Join the Registry</h1>
    <p class="wp-auth-sub mb-4">Elevate your wedding planning experience today.</p>

    <div class="wp-divider-text">OR</div>

    <form method="POST" action="{{ route('register.store') }}" class="mt-4">
        @csrf

        @if ($errors->any())
            <div class="alert alert-danger py-2 small mb-3">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label for="name" class="wp-form-label">Username</label>
            <input type="text" id="name" name="name" class="wp-input" placeholder="Evelyn Thorne" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="email" class="wp-form-label">Email Address</label>
            <input type="email" id="email" name="email" class="wp-input" placeholder="evelyn@wedpod.com" value="{{ old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="wp-form-label">Password</label>
            <div class="wp-input-group">
                <input type="password" id="password" name="password" class="wp-input" placeholder="••••••••" required>
                <button type="button" class="wp-input-toggle" aria-label="Show password" onclick="wpTogglePw('password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="wp-form-label">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="wp-input" placeholder="••••••••" required>
        </div>

        <div class="mb-4">
            <label for="phone" class="wp-form-label">Phone Number</label>
            <input type="tel" id="phone" name="phone" class="wp-input" placeholder="(555) 123-4567" value="{{ old('phone') }}">
        </div>

        <button type="submit" class="btn-wp-dark mb-3">CREATE ACCOUNT</button>

        <p class="text-center small mb-0">
            Already have an account? <a href="{{ route('login') }}" class="wp-link-accent">Sign In</a>
        </p>
    </form>

    <p class="text-center text-muted mt-4" style="font-size: 0.75rem;">
        By joining WedPod, you agree to our <a href="#" class="text-reset">Terms of Service</a> and
        <a href="#" class="text-reset">Privacy Policy</a>.
    </p>

    <script>
    function wpTogglePw(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
    </script>

</x-auth-split>