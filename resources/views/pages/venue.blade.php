<x-layout title="WedPod — Venues">

    <x-hero
        image="{{ asset('images/venue-hero.jpg') }}"
        subtitle="Where your dream event meets its perfect backdrop."
        button-text="Start Booking"
        :button-url="route('venues.index')" />

    <x-quote-banner
        bg="cream"
        text="Enhancing your organization's reputation, one perfect plate at a time." />

    <x-image-grid
        bg="maroon"
        title="European"
        :columns="2"
        img-height="380px"
        :view-more-url="route('venues.index')"
        :images="[
            ['src' => asset('images/venue-european-1.jpg'), 'alt' => 'Tented reception with long banquet tables'],
            ['src' => asset('images/venue-european-2.jpg'), 'alt' => 'Floral arch ceremony overlooking hills'],
            ['src' => asset('images/venue-european-3.jpg'), 'alt' => 'Ballroom reception with tiered cake'],
            ['src' => asset('images/venue-european-4.jpg'), 'alt' => 'Garden courtyard ceremony seating'],
        ]" />

    <x-image-grid
        bg="green"
        title="Asian"
        :columns="2"
        img-height="380px"
        :view-more-url="route('venues.index')"
        :images="[
            ['src' => asset('images/venue-asian-1.jpg'), 'alt' => 'Temple ruins evening ceremony aisle'],
            ['src' => asset('images/venue-asian-2.jpg'), 'alt' => 'Buffet reception with pendant lighting'],
            ['src' => asset('images/venue-asian-3.jpg'), 'alt' => 'Grand ballroom banquet with floral centerpiece'],
            ['src' => asset('images/venue-asian-4.jpg'), 'alt' => 'Floral arch ceremony overlooking hills'],
        ]" />

</x-layout>
