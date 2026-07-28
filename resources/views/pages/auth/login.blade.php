<x-auth-split
    title="WedPod — Sign In"
    image="{{ asset('images/auth-login.jpg') }}"
    image-position="left">

    <h1 class="font-serif wp-auth-title mb-2">Welcome back</h1>
    <p class="wp-auth-sub mb-4">Please enter your credentials to access your portal.</p>

    <form method="POST" action="{{ route('login.attempt') ?? '#' }}" class="mt-5">
        @csrf

        @error('email')
            <div class="alert alert-danger py-2 small mb-3">{{ $message }}</div>
        @enderror

        <div class="mb-3">
            <label for="email" class="wp-form-label">Email Address</label>
            <input type="email" id="email" name="email" class="wp-input" placeholder="name@example.com"
                   value="{{ old('email') }}" required>
        </div>

        <div class="mb-4">
            <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="wp-form-label mb-0">Password</label>
                <a href="{{ route('password.forgot') ?? '#' }}" class="wp-link-accent">Forgot Password?</a>
            </div>
            <div class="wp-input-group">
                <input type="password" id="password" name="password" class="wp-input" placeholder="••••••••" required>
                <button type="button" class="wp-input-toggle" aria-label="Show password" onclick="wpTogglePw('password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
            <label class="form-check-label small" for="remember">Remember me</label>
        </div>

        <button type="submit" class="btn-wp-dark">SIGN IN</button>
    </form>

    <div class="wp-divider-text">OR CONTINUE WITH</div>

    <div class="wp-social-row mb-4">
        <a href="#" class="wp-social-btn"><i class="bi bi-google" style="color:#DB4437;"></i></a>
        <a href="#" class="wp-social-btn"><i class="bi bi-facebook" style="color:#1877F2;"></i></a>
        <a href="#" class="wp-social-btn"><i class="bi bi-apple"></i></a>
    </div>

    <p class="text-center small mb-0">
        New to WedPod? <a href="{{ route('register') ?? '#' }}" class="fw-semibold text-reset">Create an account</a>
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