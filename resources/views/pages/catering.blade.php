<x-layout title="WedPod — Catering">

    <x-hero
        image="{{ asset('images/catering-hero.jpg') }}"
        subtitle="Crafting culinary experiences for life's finest moments."
        button-text="Start Booking"
        :button-url="route('catering.show', 8)" />

    <x-quote-banner
        bg="maroon"
        text="Enhancing your organization's reputation, one perfect plate at a time." />

    <x-image-grid
        bg="cream"
        title="Catering"
        :columns="2"
        img-height="380px"
        :view-more-url="route('catering.show', 8)"
        :images="[
            ['src' => asset('images/catering-1.jpg'), 'alt' => 'Buffet spread under pendant lighting'],
            ['src' => asset('images/catering-2.jpg'), 'alt' => 'Reception buffet under string lights'],
            ['src' => asset('images/catering-3.jpg'), 'alt' => 'Pasta and side dishes close-up'],
            ['src' => asset('images/catering-4.jpg'), 'alt' => 'Pasta and side dishes close-up'],
        ]" />

    <x-image-grid
        bg="maroon"
        title="Asian"
        :columns="2"
        img-height="380px"
        :view-more-url="route('catering.show', 8)"
        :images="[
            ['src' => asset('images/catering-asian-1.jpg'), 'alt' => 'Traditional woven-basket food display'],
            ['src' => asset('images/catering-asian-2.jpg'), 'alt' => 'Elegant buffet with floral centerpieces'],
            ['src' => asset('images/catering-asian-3.jpg'), 'alt' => 'Charcuterie and appetizer platter'],
            ['src' => asset('images/catering-asian-4.jpg'), 'alt' => 'Elegant buffet with floral centerpieces'],
        ]" />

    <x-rating-section heading="Rating" />

</x-layout>
