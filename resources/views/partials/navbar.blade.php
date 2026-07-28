<nav class="navbar navbar-expand-lg wp-navbar">
    <div class="container">
        <a class="navbar-brand font-script brand-script" href="{{ route('home') }}">WedPod</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#wpNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="wpNav">
            <ul class="navbar-nav gap-lg-4 align-items-lg-center">
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Sign Up</a></li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('account') }}">Account</a></li>
                @endguest

                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('venues.index') }}">Explore</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('venues.index') }}">Search</a></li>

                @auth
                    <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('account') }}">Profile</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>