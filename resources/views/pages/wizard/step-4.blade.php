@php
    $adults = old('adult_guests', $profile->adult_guests ?? 80);
    $children = old('children_guests', $profile->children_guests ?? 12);
    $vips = old('vip_guests', $profile->vip_guests ?? 15);
@endphp

<x-wizard-shell
    :step="4"
    :prevUrl="route('wizard.step', 3)"
    formId="wizardForm"
    continueLabel="Continue"
>
    <form id="wizardForm" method="POST" action="{{ route('wizard.step.store', 4) }}">
        @csrf
        <div class="row g-4">
            <div class="col-lg-7">
                <h5 class="font-serif mb-2">Vibe &amp; Aesthetic</h5>
                <p class="text-muted mb-4">Choose the visual style that speaks to your wedding vision. You can select multiple.</p>

                <div class="wp-slider-block">
                    <div class="slider-label"><span>Adult Guests</span><span id="adultsVal">{{ $adults }}</span></div>
                    <input type="range" min="0" max="400" name="adult_guests" value="{{ $adults }}"
                           oninput="document.getElementById('adultsVal').textContent = this.value; recalcBudget();">
                </div>

                <div class="wp-slider-block">
                    <div class="slider-label"><span>Children</span><span id="childrenVal">{{ $children }}</span></div>
                    <input type="range" min="0" max="100" name="children_guests" value="{{ $children }}"
                           oninput="document.getElementById('childrenVal').textContent = this.value; recalcBudget();">
                </div>

                <div class="wp-slider-block">
                    <div class="slider-label"><span>VIPs &amp; Inner Circle</span><span id="vipsVal">{{ $vips }}</span></div>
                    <input type="range" min="0" max="60" name="vip_guests" value="{{ $vips }}"
                           oninput="document.getElementById('vipsVal').textContent = this.value; recalcBudget();">
                </div>

                <div class="wp-budget-box mt-4">
                    <div class="eyebrow" style="color:#8c8474;">
                        <i class="bi bi-graph-up-arrow"></i> Live Budget Projection
                    </div>
                    <div class="wp-budget-figure">
                        $<span id="budgetMin">{{ number_format($adults * 385 + $children * 385 + $vips * 385) }}</span>
                        – $<span id="budgetMax">{{ number_format($adults * 558 + $children * 558 + $vips * 558) }}</span>
                    </div>
                    <p class="text-muted small mb-3">
                        Estimated based on a <span id="totalGuestsLabel">{{ $adults + $children + $vips }}</span>
                        person guest list for a premium Cambodian destination wedding.
                    </p>
                    <button type="button" class="btn btn-wp-outline-dark w-100" onclick="window.print()">
                        <i class="bi bi-download"></i> Download Detailed Projection
                    </button>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="wp-vibe-photo">
                    <img src="{{ asset('images/street-2.jpg') }}" alt="Wedding couple">
                </div>
            </div>
        </div>
    </form>

    <script>
        function recalcBudget() {
            const adults = parseInt(document.querySelector('[name=adult_guests]').value, 10);
            const children = parseInt(document.querySelector('[name=children_guests]').value, 10);
            const vips = parseInt(document.querySelector('[name=vip_guests]').value, 10);
            const total = adults + children + vips;
            document.getElementById('totalGuestsLabel').textContent = total;
            document.getElementById('budgetMin').textContent = (total * 385).toLocaleString();
            document.getElementById('budgetMax').textContent = (total * 558).toLocaleString();
        }
    </script>
</x-wizard-shell>
