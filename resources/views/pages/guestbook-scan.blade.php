<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WedPod — Sign the Guestbook</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body>

@include('partials.flash-toast')

<div class="wp-scan-shell">
    <div class="wp-scan-card text-center">
        <h1 class="font-script mb-2" style="color: var(--wp-green-dark); font-size: 2.6rem;">WedPod</h1>
        <h5 class="font-serif mb-1">{{ $host->name }}'s Digital Guestbook</h5>
        <p class="text-muted small mb-4">Leave a message the happy couple will treasure forever.</p>

        @if (session('success'))
            <div class="alert alert-success small">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('guestbook.submit', $host) }}" class="text-start">
            @csrf
            <label class="wp-form-label">Your Name</label>
            <input type="text" name="guest_name" class="wp-input mb-3" placeholder="Jane &amp; John Doe" required>

            <label class="wp-form-label">Number of Guests</label>
            <input type="number" name="guest_count" class="wp-input mb-3" value="1" min="1" max="20" required>

            <label class="wp-form-label">Your Message</label>
            <textarea name="comment" class="wp-input mb-4" rows="3" placeholder="Congrats sis!"></textarea>

            <button type="submit" class="btn btn-wp-dark">Sign the Guestbook</button>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
