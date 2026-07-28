@props(['text', 'bg' => 'cream'])

<section class="wp-quote-banner wp-quote-{{ $bg }}">
    <div class="container text-center">
        <p class="font-script wp-quote-text mb-0">&quot;{{ $text }}&quot;</p>
    </div>
</section>
