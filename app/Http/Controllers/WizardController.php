<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use App\Models\WeddingProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WizardController extends Controller
{
    /**
     * The visual style options offered on Step 3. Kept as a simple static
     * catalogue rather than a DB table since it's presentation data only.
     */
    public static function styleOptions(): array
    {
        return [
            ['key' => 'bohemian', 'title' => 'Bohemian Chic', 'desc' => 'Free-spirited, artistic, airy', 'image' => 'images/trendy-1.jpg'],
            ['key' => 'classic', 'title' => 'Classic Elegant', 'desc' => 'Timeless, formal, refined', 'image' => 'images/trendy-2.jpg'],
            ['key' => 'rustic', 'title' => 'Rustic Charm', 'desc' => 'Warm, natural, relaxed', 'image' => 'images/trendy-3.jpg'],
            ['key' => 'modern', 'title' => 'Modern Minimalist', 'desc' => 'Clean lines, understated luxury', 'image' => 'images/trendy-4.jpg'],
            ['key' => 'garden', 'title' => 'Garden Romance', 'desc' => 'Lush, floral, soft palettes', 'image' => 'images/trendy-5.jpg'],
            ['key' => 'glam', 'title' => 'Modern Glam', 'desc' => 'Bold, glamorous, statement lighting', 'image' => 'images/trendy-6.jpg'],
        ];
    }

    protected function profileFor(Request $request): WeddingProfile
    {
        return WeddingProfile::firstOrCreate(
            ['user_id' => $request->user()->id],
            ['current_step' => 1]
        );
    }

    /**
     * Show a given wizard step, redirecting back to whatever step the user
     * still has left to finish if they try to skip ahead.
     */
    public function show(Request $request, int $step)
    {
        abort_unless($step >= 1 && $step <= 5, 404);

        $profile = $this->profileFor($request);

        if ($step > $profile->current_step) {
            return redirect()->route('wizard.step', $profile->current_step);
        }

        $data = [
            'profile' => $profile,
            'step' => $step,
        ];

        if ($step === 2) {
            $data['matches'] = Listing::category('venue')
                ->orderByDesc('featured')
                ->orderBy('price')
                ->take(3)
                ->get();
        }

        if ($step === 3) {
            $data['styles'] = self::styleOptions();
        }

        return view("pages.wizard.step-{$step}", $data);
    }

    public function update(Request $request, int $step)
    {
        abort_unless($step >= 1 && $step <= 5, 404);

        $profile = $this->profileFor($request);

        switch ($step) {
            case 1:
                $data = $request->validate([
                    'partner_one_name' => ['required', 'string', 'max:255'],
                    'partner_two_name' => ['required', 'string', 'max:255'],
                    'planned_year' => ['required', 'digits:4'],
                ]);
                $profile->fill($data);
                break;

            case 2:
                $data = $request->validate([
                    'expected_guests' => ['required', 'integer', 'min:10', 'max:1000'],
                    'layout_priority' => ['required', 'string', 'max:255'],
                    'vibe_preference' => ['required', 'string', 'max:255'],
                    'selected_listing_id' => ['nullable', 'exists:listings,id'],
                ]);
                $profile->fill($data);
                break;

            case 3:
                $data = $request->validate([
                    'style_tags' => ['required', 'array', 'min:1'],
                    'style_tags.*' => ['string'],
                ]);
                $profile->style_tags = $data['style_tags'];
                break;

            case 4:
                $data = $request->validate([
                    'adult_guests' => ['required', 'integer', 'min:0'],
                    'children_guests' => ['required', 'integer', 'min:0'],
                    'vip_guests' => ['required', 'integer', 'min:0'],
                ]);
                $profile->fill($data);
                $total = $data['adult_guests'] + $data['children_guests'] + $data['vip_guests'];
                $profile->budget_min = $total * 385;
                $profile->budget_max = $total * 558;
                break;

            case 5:
                $profile->completed_at = now();
                break;
        }

        $profile->current_step = max($profile->current_step, min($step + 1, 5));
        $profile->save();

        if ($step < 5) {
            return redirect()->route('wizard.step', $step + 1);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Your wedding profile is all set — welcome to your dashboard!');
    }
}
