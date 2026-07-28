<x-auth-split
    title="WedPod — Reset Password"
    image="{{ asset('images/auth-update-password.jpg') }}"
    image-position="left">

    <h1 class="font-serif wp-auth-title mb-2">Welcome back</h1>
    <p class="wp-auth-sub mb-4">Please enter your credentials to access your portal.</p>

    <form method="POST" action="{{ route('password.update') }}" class="mt-5">
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? '' }}">

        <div class="mb-3">
            <label for="email" class="wp-form-label">Email Address</label>
            <input type="email" id="email" name="email" class="wp-input" placeholder="name@example.com"
                   value="{{ $email ?? old('email') }}" required>
        </div>

        <div class="mb-3">
            <label for="password" class="wp-form-label">Reset Password</label>
            <div class="wp-input-group">
                <input type="password" id="password" name="password" class="wp-input" placeholder="••••••••" required>
                <button type="button" class="wp-input-toggle" aria-label="Show password" onclick="wpTogglePw('password', this)">
                    <i class="bi bi-eye"></i>
                </button>
            </div>
        </div>

        <div class="mb-4">
            <label for="password_confirmation" class="wp-form-label">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="wp-input" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn-wp-dark">SIGN IN</button>
    </form>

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