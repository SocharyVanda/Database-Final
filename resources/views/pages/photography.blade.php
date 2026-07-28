<x-layout title="WedPod — Photography">

    <x-hero
        image="{{ asset('images/photography-hero.jpg') }}"
        subtitle="Capturing each moments forever."
        button-text="Start Booking"
        button-url="#" />

    {{-- Recommended venue based on vibe and budget: staggered gallery, every card has a caption --}}
    <section class="wp-grid-section wp-bg-cream">
        <div class="container">
            <h2 class="font-serif mb-5">Recommended venue based on vibe and budget</h2>

            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="wp-caption-card light" style="height: 520px;">
                        <div class="wp-caption-media" style="background-image: url('{{ asset('images/photo-vibe-1.jpg') }}');"></div>
                        <div class="wp-caption-text">
                            A harmonious synthesis of splendor - traditional Khmer ornaments and a lush garden.
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="wp-caption-card dark" style="height: 520px;">
                        <div class="wp-caption-media" style="background-image: url('{{ asset('images/photo-vibe-2.jpg') }}');"></div>
                        <div class="wp-caption-text">
                            A harmonious synthesis of splendor - traditional Khmer ornaments and a lush garden.
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row g-4">
                        <div class="col-12">
                            <div class="wp-caption-card dark" style="height: 240px;">
                                <div class="wp-caption-media" style="background-image: url('{{ asset('images/photo-vibe-3.jpg') }}');"></div>
                                <div class="wp-caption-text">
                                    A harmonious synthesis of splendor - traditional Khmer ornaments and a lush garden.
                                </div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="wp-caption-card dark" style="height: 240px;">
                                <div class="wp-caption-media" style="background-image: url('{{ asset('images/photo-vibe-4.jpg') }}');"></div>
                                <div class="wp-caption-text">
                                    A harmonious synthesis of splendor - traditional Khmer ornaments and a lush garden.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-image-grid
        bg="green"
        title="Street Photography"
        :columns="2"
        img-height="320px"
        view-more-url="#"
        :images="[
            ['src' => asset('images/street-1.jpg'), 'alt' => 'Couple kissing on a neon-lit street'],
            ['src' => asset('images/street-2.jpg'), 'alt' => 'Busy neon-signed street at night'],
            ['src' => asset('images/street-3.jpg'), 'alt' => 'Couple seated at a small diner table'],
            ['src' => asset('images/street-4.jpg'), 'alt' => 'Illuminated night market storefront'],
        ]" />

    <x-rating-section heading="Rating" />

</x-layout>
