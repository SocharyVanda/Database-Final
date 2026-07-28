@props([
    'bg' => 'cream',       // cream | green | maroon
    'title' => null,
    'images' => [],         // [['src' => '', 'caption' => null, 'alt' => ''], ...]
    'columns' => 2,
    'viewMoreUrl' => null,
    'imgHeight' => '360px',
])

<section class="wp-grid-section wp-bg-{{ $bg }}">
    <div class="container">
        @if($title)
            <h2 class="font-serif mb-5">{{ $title }}</h2>
        @endif

        <div class="row g-4">
            @foreach ($images as $image)
                <div class="col-md-{{ (int) (12 / $columns) }}">
                    <div class="wp-grid-card" style="height: {{ $imgHeight }};">
                        <img src="{{ $image['src'] }}" alt="{{ $image['alt'] ?? '' }}">
                        @if(!empty($image['caption']))
                            <div class="wp-grid-caption">{{ $image['caption'] }}</div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        @if($viewMoreUrl)
            <div class="text-end mt-4">
                <a href="{{ $viewMoreUrl }}" class="view-all">View more</a>
            </div>
        @endif
    </div>
</section>
