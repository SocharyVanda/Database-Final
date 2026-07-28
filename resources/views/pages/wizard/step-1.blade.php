<x-wizard-shell
    :step="1"
    :prevUrl="null"
    formId="wizardForm"
    continueLabel="Continue"
>
    <form id="wizardForm" method="POST" action="{{ route('wizard.step.store', 1) }}">
        @csrf
        <div class="wp-wizard-hero" style="background-image: url('{{ asset('images/venue-hero.jpg') }}');">
            <div class="row w-100 g-4 align-items-center">
                <div class="col-lg-5 wp-wizard-hero-copy">
                    <h1 class="font-script mb-3" style="font-size: 3.2rem;">WedPod</h1>
                    <p class="mb-0" style="max-width: 360px; opacity: .9;">
                        Whether an intimate elopement or a grand gala, your guest count defines the soul and scale of your wedding day.
                    </p>
                </div>

                <div class="col-lg-7">
                    <div class="wp-wizard-hero-card">
                        <h4 class="font-serif mb-4">Couple's Name</h4>

                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <label class="wp-form-label">Bride's Name</label>
                                <input type="text" name="partner_one_name" class="wp-input" placeholder="Evelyn Thorne"
                                       value="{{ old('partner_one_name', $profile->partner_one_name) }}" required>
                                @error('partner_one_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-sm-6">
                                <label class="wp-form-label">Groom's Name</label>
                                <input type="text" name="partner_two_name" class="wp-input" placeholder="Tom Ford"
                                       value="{{ old('partner_two_name', $profile->partner_two_name) }}" required>
                                @error('partner_two_name') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <h4 class="font-serif mb-3">Setting the Date</h4>
                        <label class="wp-form-label">Planned Year</label>
                        <select name="planned_year" class="wp-input" required>
                            @php $current = (int) date('Y'); @endphp
                            @for ($y = $current; $y <= $current + 3; $y++)
                                <option value="{{ $y }}" @selected(old('planned_year', $profile->planned_year) == $y)>{{ $y }}</option>
                            @endfor
                        </select>
                        @error('planned_year') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>
    </form>
</x-wizard-shell>
