<x-wizard-shell
    :step="2"
    :prevUrl="route('wizard.step', 1)"
    formId="wizardForm"
    continueLabel="Continue"
>
    <form id="wizardForm" method="POST" action="{{ route('wizard.step.store', 2) }}">
        @csrf
        <input type="hidden" name="selected_listing_id" id="selectedListingId" value="{{ old('selected_listing_id', $profile->selected_listing_id) }}">

        <div class="row g-4">
            <div class="col-lg-5">
                <h2 class="font-serif" style="color: var(--wp-maroon);">The Guest List</h2>
                <p class="text-muted mb-4">
                    Whether an intimate elopement or a grand gala, your guest count defines the soul and scale of your wedding day.
                </p>

                <div class="wp-guestlist-panel">
                    <div class="wp-slider-block on-dark">
                        <div class="slider-label">
                            <span>Expected Attendance</span>
                            <span id="attendanceValue">{{ old('expected_guests', $profile->expected_guests ?? 120) }}</span>
                        </div>
                        <input type="range" min="10" max="500" step="10"
                               name="expected_guests"
                               value="{{ old('expected_guests', $profile->expected_guests ?? 120) }}"
                               oninput="document.getElementById('attendanceValue').textContent = this.value">
                        <div class="d-flex justify-content-between small opacity-75">
                            <span>10</span>
                            <span>500+</span>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-6">
                            <label class="small opacity-75 d-block mb-1">Layout Priority</label>
                            <select name="layout_priority" class="wp-input">
                                @foreach (['Formal Seated', 'Casual Lounge', 'Mixed Standing'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('layout_priority', $profile->layout_priority) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="small opacity-75 d-block mb-1">Vibe</label>
                            <select name="vibe_preference" class="wp-input">
                                @foreach (['Balanced Social', 'Intimate & Quiet', 'High Energy'] as $opt)
                                    <option value="{{ $opt }}" @selected(old('vibe_preference', $profile->vibe_preference) === $opt)>{{ $opt }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="wp-venue-matches">
                    <h4 class="font-serif mb-4" style="color: var(--wp-green-dark);">Curated Venue Matches</h4>

                    @foreach ($matches as $match)
                        <div class="wp-venue-match-item">
                            <img src="{{ asset($match->hero_image) }}" class="wp-venue-match-thumb" alt="{{ $match->name }}">
                            <div class="wp-venue-match-info">
                                <div class="fw-semibold">{{ $match->name }}</div>
                                <div class="text-muted small">Up to {{ $match->capacity }} guests</div>
                            </div>
                            <button type="button"
                                    class="btn-wp-select js-select-venue"
                                    data-id="{{ $match->id }}"
                                    onclick="selectVenue(this)">
                                <span class="select-label">+ Select</span>
                            </button>
                        </div>
                    @endforeach

                    <p class="small text-muted mt-3 mb-0">
                        Matches are based on your guest count and are fully optional — you can also browse the
                        <a href="{{ route('venues.index') }}" class="wp-link-accent">full venue directory</a> later.
                    </p>
                </div>
            </div>
        </div>
    </form>

    <script>
        function selectVenue(btn) {
            const id = btn.dataset.id;
            const hidden = document.getElementById('selectedListingId');
            const isSame = hidden.value == id;
            hidden.value = isSame ? '' : id;

            document.querySelectorAll('.js-select-venue').forEach(function (b) {
                b.querySelector('.select-label').textContent = '+ Select';
                b.classList.remove('active-select');
            });

            if (!isSame) {
                btn.querySelector('.select-label').textContent = '✓ Selected';
            }
        }

        @if ($profile->selected_listing_id)
            document.addEventListener('DOMContentLoaded', function () {
                const btn = document.querySelector('.js-select-venue[data-id="{{ $profile->selected_listing_id }}"]');
                if (btn) btn.querySelector('.select-label').textContent = '✓ Selected';
            });
        @endif
    </script>
</x-wizard-shell>
