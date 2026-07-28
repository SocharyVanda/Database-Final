<x-layout title="WedPod — My Account">

    <section class="py-5" style="background: var(--wp-cream); min-height: 80vh;">
        <div class="container" style="max-width: 640px; padding-top: 3rem;">

            <div class="text-center mb-4">
                <div class="wp-complete-icon" style="background: var(--wp-green);">
                    <i class="bi bi-check-lg"></i>
                </div>
                <h1 class="font-serif" style="color: var(--wp-green-dark);">You're successfully logged in</h1>
                <p class="text-muted">Welcome back to your WedPod account.</p>
            </div>

            <div class="wp-venue-matches mb-4">
                <h6 class="text-uppercase small mb-3" style="letter-spacing:1px; color:#8c8474;">Account Details</h6>

                <div class="wp-venue-match-item">
                    <div class="wp-venue-match-info">
                        <div class="small text-muted">Name</div>
                        <div class="fw-semibold">{{ auth()->user()->name ?? 'Evelyn Thorne' }}</div>
                    </div>
                </div>

                <div class="wp-venue-match-item">
                    <div class="wp-venue-match-info">
                        <div class="small text-muted">Email</div>
                        <div class="fw-semibold">{{ auth()->user()->email ?? 'evelyn@wedpod.com' }}</div>
                    </div>
                </div>

                <div class="wp-venue-match-item">
                    <div class="wp-venue-match-info">
                        <div class="small text-muted">Member since</div>
                        <div class="fw-semibold">
                            {{ optional(auth()->user()->created_at ?? null)->format('F Y') ?? date('F Y') }}
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                <a href="{{ route('dashboard') }}" class="btn btn-wp-outline-dark flex-fill text-center">
                    Go to Dashboard
                </a>

                <form method="POST" action="{{ route('logout') }}" class="flex-fill">
                    @csrf
                    <button type="submit" class="btn w-100" style="background: var(--wp-maroon); color: #fff; border: none; border-radius: 6px; padding: .7rem 1.5rem;">
                        Log Out
                    </button>
                </form>
            </div>

        </div>
    </section>

</x-layout>