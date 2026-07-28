@props([
    'bg' => 'green',        // cream | green | maroon
    'eyebrow' => null,
    'title' => null,
    'intro' => null,
    'viewMoreUrl' => null,
    'mainSide' => 'left',    // left | right — which side the tall image sits on
    'mainImage',
    'mainCaption' => null,
    'subImages' => [],       // exactly 2: [['src'=>'','alt'=>''], ...]
])

<section class="wp-split-gallery wp-bg-{{ $bg }}">
    <div class="container">
        @if($title || $intro)
            <div class="row align-items-end mb-4">
                <div class="col-lg-8">
                    @if($eyebrow)
                        <p class="text-uppercase small mb-2" style="letter-spacing:1px; opacity:.7;">{{ $eyebrow }}</p>
                    @endif
                    @if($title)
                        <h2 class="font-serif mb-3">{{ $title }}</h2>
                    @endif
                    @if($intro)
                        <p class="mb-0" style="max-width:520px; opacity:.85;">{{ $intro }}</p>
                    @endif
                </div>
                @if($viewMoreUrl)
                    <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                        <a href="{{ $viewMoreUrl }}" class="view-all">View more</a>
                    </div>
                @endif
            </div>
        @endif

        <div class="row g-4">
            @if($mainSide === 'left')
                <div class="col-lg-5">
                    <div class="wp-grid-card" style="height: 560px;">
                        <img src="{{ $mainImage }}" alt="">
                        @if($mainCaption)
                            <div class="wp-grid-caption">{{ $mainCaption }}</div>
                        @endif
                    </div>
                </div>
            @endif

            <div class="col-lg-7">
                <div class="row g-4 h-100">
                    @foreach ($subImages as $sub)
                        <div class="col-12">
                            <div class="wp-grid-card" style="height: 265px;">
                                <img src="{{ $sub['src'] }}" alt="{{ $sub['alt'] ?? '' }}">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if($mainSide === 'right')
                <div class="col-lg-5">
                    <div class="wp-grid-card" style="height: 560px;">
                        <img src="{{ $mainImage }}" alt="">
                        @if($mainCaption)
                            <div class="wp-grid-caption">{{ $mainCaption }}</div>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        @if(!$title && !$intro && $viewMoreUrl)
            <div class="text-end mt-4">
                <a href="{{ $viewMoreUrl }}" class="view-all">View more</a>
            </div>
        @endif
    </div>
</section>
