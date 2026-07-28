@props([
    'title' => 'WedPod — Dashboard',
    'active' => 'dashboard', // dashboard | guests
])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body>

@include('partials.flash-toast')

<div class="wp-dashboard">

    {{-- ============================ SIDEBAR ============================ --}}
    <aside class="wp-dash-sidebar d-flex flex-column">
        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="{{ route('home') }}" class="text-reset"><i class="bi bi-arrow-left"></i></a>
            <a href="{{ route('home') }}" class="font-script brand-script text-decoration-none">WedPod</a>
        </div>

        <h6>Menu</h6>
        <a href="{{ route('dashboard') }}" @class(['fw-semibold' => $active === 'dashboard'])><i class="bi bi-calendar3"></i> Calendar</a>
        <a href="{{ route('guestbook.qr') }}" @class(['fw-semibold' => $active === 'guests'])><i class="bi bi-people"></i> Guest List</a>
        <a href="{{ route('account') }}"><i class="bi bi-credit-card"></i> Payment</a>

        <h6>General</h6>
        <a href="#"><i class="bi bi-question-circle"></i> Help</a>
        <a href="#"><i class="bi bi-gear"></i> Setting</a>
        <a href="#"><i class="bi bi-info-circle"></i> About Us</a>

        <div class="mt-auto pt-4">
            <button type="button"
                    class="btn w-100 text-start d-flex align-items-center gap-2"
                    style="background: rgba(214, 92, 92, 0.15); color: #e08a8a; border: none; border-radius: 8px; padding: .65rem 1rem;"
                    data-bs-toggle="modal" data-bs-target="#logoutModal">
                <i class="bi bi-box-arrow-right"></i> Log out
            </button>
        </div>
    </aside>

    {{-- ============================ MAIN ============================ --}}
    <main class="wp-dash-main">
        {{ $slot }}
    </main>
</div>

{{-- ============================ LOGOUT MODAL ============================ --}}
<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content wp-modal-content">
            <div class="modal-body text-center py-4">
                <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>

                <div class="wp-logout-icon mx-auto">
                    <i class="bi bi-box-arrow-right"></i>
                </div>

                <h4 class="font-serif mb-3" style="color: var(--wp-green-dark);">Confirm Logout</h4>
                <p class="text-muted mb-4">
                    Are you sure you want to log out of your WedPod dashboard? You will need to
                    re-authenticate to access your planning data.
                </p>

                <div class="d-flex gap-3 justify-content-center">
                    <button type="button" class="btn btn-wp-outline-dark px-4" data-bs-dismiss="modal">
                        No, Stay Logged In
                    </button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn px-4" style="background: var(--wp-maroon); color:#fff; border:none; border-radius:6px;">
                            Yes, Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
