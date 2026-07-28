@props([
    'step',                 // 1-5
    'totalSteps' => 5,
    'title' => 'WedPod — Profile Setup',
    'prevUrl' => null,
    'continueUrl' => null,
    'continueLabel' => 'Continue',
    'showFooterNav' => true,
    'formId' => null,       // if set, the Continue button submits this form id
])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Great+Vibes&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>
<body>

@include('partials.flash-toast')

<div class="wp-wizard-page">
    <div class="container">
        @include('partials.navbar-light')

        <div class="wp-step-meta">
            <span class="step-count">Step {{ str_pad($step, 2, '0', STR_PAD_LEFT) }} of {{ str_pad($totalSteps, 2, '0', STR_PAD_LEFT) }}</span>
            <span class="step-label">Profile Setup</span>
        </div>

        {{ $slot }}

        @if($showFooterNav)
            <div class="wp-wizard-nav">
                @if($prevUrl)
                    <a href="{{ $prevUrl }}" class="prev-step"><i class="bi bi-arrow-left"></i> Previous Step</a>
                @else
                    <span></span>
                @endif

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-wp-outline-dark" onclick="alert('Progress saved — you can pick up right where you left off.')">
                        Save Progress
                    </button>
                    @if($formId)
                        <button type="submit" form="{{ $formId }}" class="btn btn-wp-dark" style="width:auto; padding: .7rem 1.75rem;">
                            {{ $continueLabel }}
                        </button>
                    @else
                        <a href="{{ $continueUrl ?? '#' }}" class="btn btn-wp-dark" style="width:auto; padding: .7rem 1.75rem;">
                            {{ $continueLabel }}
                        </a>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>