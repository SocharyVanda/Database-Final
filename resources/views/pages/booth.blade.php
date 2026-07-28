<x-layout title="WedPod — Booth">

    <x-hero
        image="{{ asset('images/booth-hero.jpg') }}"
        subtitle="Turning a few square feet into a massive brand statement."
        button-text="Start Booking"
        :button-url="route('booth.show', 10)"
        height="65vh" />

    {{-- Food station feature (image left, text right) --}}
    <section class="wp-feature-split">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div style="height: 420px;">
                        <img src="{{ asset('images/booth-food-station.jpg') }}" alt="Tiered food station display">
                    </div>
                </div>
                <div class="col-lg-7">
                    <p class="mb-4">
                        Give your guests something to savor. This station comes with setup, serving staff,
                        and a menu you can customize to match your wedding theme. Add it to your plan and
                        it'll be reflected in your total cost alongside your venue and other selections.
                    </p>
                    <a href="{{ route('booth.show', 10) }}" class="btn" style="background: var(--wp-green); color: #fff; padding: .6rem 1.6rem; border-radius: 4px;">
                        See more
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Photobooth feature (heading, then two alternating image+text rows) --}}
    <section class="wp-feature-split pt-0">
        <div class="container">
            <h2 class="font-serif mb-5">Photobooth</h2>

            <div class="row align-items-center g-5 mb-5">
                <div class="col-lg-5">
                    <div style="height: 320px;">
                        <img src="{{ asset('images/booth-photostrip-couple.jpg') }}" alt="Couple with photobooth strip prints">
                    </div>
                </div>
                <div class="col-lg-7">
                    <p class="mb-0">
                        Capture every smile, hug, and happy tear. Browse our photo booth styles and add
                        instant memories to your big day.
                    </p>
                </div>
            </div>

            <div class="row align-items-center g-5">
                <div class="col-lg-7 order-lg-1">
                    <p class="mb-0">
                        Classic instant prints your guests can take home — perfect for a timeless, candid feel.
                    </p>
                </div>
                <div class="col-lg-5 order-lg-2">
                    <div style="height: 320px;">
                        <img src="{{ asset('images/booth-photostrip-pearls.jpg') }}" alt="Wedding photo booth strip with pearl detail">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Bordered bottom gallery --}}
    <section class="wp-feature-split pt-0">
        <div class="container">
            <div class="wp-gallery-frame">
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="wp-grid-card" style="height: 170px;">
                                    <img src="{{ asset('images/booth-drinks.jpg') }}" alt="Signature drinks station">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="wp-grid-card" style="height: 240px;">
                                    <img src="{{ asset('images/booth-sandwiches.jpg') }}" alt="Boxed sandwich display">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="wp-grid-card" style="height: 150px;">
                                    <img src="{{ asset('images/booth-snacks.jpg') }}" alt="Snack cups on tray">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="row g-4">
                            <div class="col-12">
                                <div class="wp-grid-card" style="height: 260px;">
                                    <img src="{{ asset('images/booth-setup.jpg') }}" alt="Booth catering table setup">
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="wp-grid-card" style="height: 300px;">
                                    <img src="{{ asset('images/booth-sliders.jpg') }}" alt="Slider and fries cart">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-end mt-4">
                    <a href="{{ route('booth.show', 10) }}" class="view-all">View more</a>
                </div>
            </div>
        </div>
    </section>

</x-layout>
