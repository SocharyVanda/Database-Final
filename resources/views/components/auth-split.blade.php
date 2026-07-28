@props([
    'image',
    'imagePosition' => 'left', // left | right
    'title' => 'WedPod',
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

<div class="wp-auth-wrap">
    @if($imagePosition === 'left')
        <div class="wp-auth-image" style="background-image: url('{{ $image }}');"></div>
    @endif

    <div class="wp-auth-panel">
        <div class="wp-auth-panel-inner">
            {{ $slot }}
        </div>

        <a href="{{ route('home') }}" class="wp-back-home">
            <i class="bi bi-arrow-left"></i> Back to Homepage
        </a>
    </div>

    @if($imagePosition === 'right')
        <div class="wp-auth-image" style="background-image: url('{{ $image }}');"></div>
    @endif
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>