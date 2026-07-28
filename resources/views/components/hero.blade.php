@props([
    'image',
    'subtitle',
    'buttonText' => 'Start Booking',
    'buttonUrl' => '#',
    'height' => '85vh',
])

<header class="wp-hero" style="background-image: url('{{ $image }}'); min-height: {{ $height }};">
    <div class="wp-hero-content">
        <h1 class="font-script wp-hero-title mb-2">WedPod</h1>
        <h2 class="font-serif wp-hero-sub mb-4">{{ $subtitle }}</h2>
        @if($buttonText)
            <a href="{{ $buttonUrl }}" class="btn btn-wp-primary">{{ $buttonText }}</a>
        @endif
    </div>
</header>
