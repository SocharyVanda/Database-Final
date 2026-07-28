@php $selected = old('style_tags', $profile->style_tags ?? []); @endphp

<x-wizard-shell
    :step="3"
    :prevUrl="route('wizard.step', 2)"
    formId="wizardForm"
    continueLabel="Continue"
>
    <form id="wizardForm" method="POST" action="{{ route('wizard.step.store', 3) }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="wp-vibe-shell">
                    <h1 class="font-script text-center mb-2" style="color: var(--wp-maroon);">Vibe</h1>
                    <h5 class="font-serif text-center mb-2">Vibe &amp; Aesthetic</h5>
                    <p class="text-muted text-center mb-4">
                        Choose the visual style that speaks to your wedding vision. You can select multiple.
                    </p>

                    @error('style_tags')
                        <div class="text-danger small text-center mb-3">{{ $message }}</div>
                    @enderror

                    <div class="row g-3">
                        @foreach ($styles as $style)
                            <div class="col-6">
                                <label class="wp-vibe-card d-block" style="cursor:pointer;">
                                    <input type="checkbox" name="style_tags[]" value="{{ $style['key'] }}"
                                           class="d-none js-vibe-check"
                                           @checked(in_array($style['key'], $selected))>
                                    <img src="{{ asset($style['image']) }}" alt="{{ $style['title'] }}">
                                    <div class="wp-vibe-card-caption">
                                        <div class="title">{{ $style['title'] }}</div>
                                        <div class="desc">{{ $style['desc'] }}</div>
                                    </div>
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <div class="text-end mt-3">
                        <button type="button" class="btn btn-wp-primary btn-sm" disabled>See more</button>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="wp-vibe-photo">
                    <img src="{{ asset('images/photo-vibe-1.jpg') }}" alt="Wedding style inspiration">
                    <div class="wp-vibe-photo-dots">
                        <span class="active"></span><span></span><span></span><span></span>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <style>
        .wp-vibe-card { position: relative; border: 3px solid transparent; border-radius: 10px; }
        .wp-vibe-card:has(.js-vibe-check:checked) { border-color: var(--wp-maroon); }
    </style>
</x-wizard-shell>
