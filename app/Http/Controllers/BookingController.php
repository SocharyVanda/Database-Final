<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class BookingController extends Controller
{
    protected const CART_KEY = 'wp_booking_cart';

    public const TIMESLOTS = [
        'morning' => ['label' => 'Morning · 08:00 – 12:00', 'price' => 2800],
        'afternoon' => ['label' => 'Afternoon · 13:00 – 17:00', 'price' => 2800],
        'full_day' => ['label' => 'Full Day · 08:00 – 23:00', 'price' => 6500],
    ];

    protected function cart(Request $request): array
    {
        return $request->session()->get(self::CART_KEY, [
            'listing_id' => null,
            'listing_category' => null,
            'items' => [],
            'event_date' => null,
            'timeslot' => null,
        ]);
    }

    protected function saveCart(Request $request, array $cart): void
    {
        $request->session()->put(self::CART_KEY, $cart);
    }

    protected function requireCart(Request $request): array
    {
        $cart = $this->cart($request);
        abort_unless($cart['listing_id'], 404, 'Start by choosing a venue, caterer, or booth to book.');

        return $cart;
    }

    protected function cartTotal(array $cart): float
    {
        return collect($cart['items'])->sum('price');
    }

    /**
     * Step 0 — "Book This Venue / Package" from a detail page starts a
     * fresh cart with that listing as the headline package item.
     */
    public function selectListing(Request $request, Listing $listing)
    {
        $unit = $listing->price_unit === 'hour' ? 'hour' : 'day';

        $cart = [
            'listing_id' => $listing->id,
            'listing_category' => $listing->category,
            'items' => [
                [
                    'name' => $listing->name,
                    'description' => $listing->subtitle,
                    'image' => $listing->hero_image,
                    'price' => (float) $listing->price,
                    'unit' => $unit,
                    'kind' => 'package',
                ],
            ],
            'event_date' => null,
            'timeslot' => null,
        ];

        $this->saveCart($request, $cart);

        return redirect()->route('booking.date-time');
    }

    /**
     * Step 1 — Date & Time Picker.
     */
    public function dateTime(Request $request)
    {
        $cart = $this->requireCart($request);
        $listing = Listing::find($cart['listing_id']);

        return view('pages.booking.date-time', [
            'listing' => $listing,
            'cart' => $cart,
            'slots' => self::TIMESLOTS,
        ]);
    }

    public function storeDateTime(Request $request)
    {
        $data = $request->validate([
            'event_date' => ['required', 'date'],
            'timeslot' => ['required', 'in:morning,afternoon,full_day'],
        ]);

        $cart = $this->requireCart($request);
        $cart['event_date'] = $data['event_date'];
        $cart['timeslot'] = $data['timeslot'];
        $this->saveCart($request, $cart);

        return redirect()->route('booking.addons');
    }

    /**
     * Step 2 — Add-Ons & Extras.
     */
    public function addons(Request $request)
    {
        $cart = $this->requireCart($request);

        // Curated upsells pulled from every listing's feature/menu catalogue,
        // excluding the primary package already in the cart.
        $catalogue = collect();

        Listing::where('id', '!=', $cart['listing_id'])->get()->each(function (Listing $listing) use ($catalogue) {
            foreach (($listing->feature_cards ?? []) as $card) {
                if (! isset($card['price'])) {
                    continue;
                }
                $catalogue->push([
                    'name' => $card['title'],
                    'description' => $listing->name . ' · premium upgrade',
                    'image' => $card['image'] ?? $listing->hero_image,
                    'price' => (float) $card['price'],
                    'unit' => $card['unit'] ?? 'item',
                    'badge' => 'Premium Choice',
                ]);
            }
            foreach (($listing->menu_options ?? []) as $option) {
                $catalogue->push([
                    'name' => $option['name'] . ' — ' . $listing->name,
                    'description' => $listing->description ? Str::limit($listing->description, 90) : null,
                    'image' => $option['image'] ?? $listing->hero_image,
                    'price' => (float) $option['price'],
                    'unit' => $option['unit'] ?? 'item',
                    'badge' => 'Top Selection',
                ]);
            }
        });

        return view('pages.booking.addons', [
            'cart' => $cart,
            'catalogue' => $catalogue->take(8),
            'total' => $this->cartTotal($cart),
        ]);
    }

    public function addAddon(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
            'price' => 'required|numeric',
            'unit' => 'nullable|string',
        ]);

        $cart = $this->requireCart($request);
        $data['kind'] = 'addon';
        $data['unit'] = $data['unit'] ?? 'item';
        $cart['items'][] = $data;
        $this->saveCart($request, $cart);

        return back()->with('success', "{$data['name']} added to your booking.");
    }

    public function removeItem(Request $request, int $index)
    {
        $cart = $this->requireCart($request);

        if (isset($cart['items'][$index]) && $cart['items'][$index]['kind'] !== 'package') {
            $removed = $cart['items'][$index]['name'];
            unset($cart['items'][$index]);
            $cart['items'] = array_values($cart['items']);
            $this->saveCart($request, $cart);

            return back()->with('success', "{$removed} removed from your booking.");
        }

        return back();
    }

    /**
     * Step 3 — Booking Summary (full line-item review).
     */
    public function summary(Request $request)
    {
        $cart = $this->requireCart($request);
        $listing = Listing::find($cart['listing_id']);

        return view('pages.booking.summary', [
            'listing' => $listing,
            'cart' => $cart,
            'total' => $this->cartTotal($cart),
        ]);
    }

    /**
     * Step 4 — Booking Summary 2 (condensed stepper review).
     */
    public function review(Request $request)
    {
        $cart = $this->requireCart($request);

        return view('pages.booking.review', [
            'cart' => $cart,
            'total' => $this->cartTotal($cart),
        ]);
    }

    /**
     * Step 5 — Checkout / payment.
     */
    public function checkout(Request $request)
    {
        $cart = $this->requireCart($request);

        return view('pages.booking.checkout', [
            'cart' => $cart,
            'total' => $this->cartTotal($cart),
        ]);
    }

    public function pay(Request $request)
    {
        $data = $request->validate([
            'card_name' => 'required|string|max:255',
            'card_number' => 'required|string|min:12|max:19',
            'expiry' => 'required|string',
            'cvc' => 'required|string|min:3|max:4',
        ]);

        $cart = $this->requireCart($request);
        $total = $this->cartTotal($cart);

        $booking = Booking::create([
            'user_id' => $request->user()->id,
            'listing_id' => $cart['listing_id'],
            'reference' => 'WP-' . strtoupper(Str::random(6)),
            'event_date' => $cart['event_date'],
            'timeslot' => $cart['timeslot'],
            'subtotal' => $total,
            'total' => $total,
            'status' => 'pending_payment',
            'payment_method' => 'Card •••• ' . substr(preg_replace('/\D/', '', $data['card_number']), -4),
        ]);

        foreach ($cart['items'] as $item) {
            BookingItem::create([
                'booking_id' => $booking->id,
                'name' => $item['name'],
                'description' => $item['description'] ?? null,
                'image' => $item['image'] ?? null,
                'price' => $item['price'],
                'price_unit' => $item['unit'] ?? 'day',
                'kind' => $item['kind'] ?? 'addon',
            ]);
        }

        // Deterministic simulated gateway: a card number ending in an odd
        // digit "declines" so the fail path is easy to demo on purpose,
        // e.g. 4412 8890 1234 (ends in 4 → success) vs ...1235 (ends in 5 → fail).
        $digits = preg_replace('/\D/', '', $data['card_number']);
        $lastDigit = (int) substr($digits, -1);
        $success = $lastDigit % 2 === 0;

        $request->session()->put('wp_last_booking', $booking->id);

        if ($success) {
            $booking->update([
                'status' => 'paid',
                'transaction_id' => 'A-' . str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT),
                'paid_at' => now(),
            ]);
            $request->session()->forget(self::CART_KEY);

            return redirect()->route('booking.success');
        }

        $booking->update(['status' => 'failed']);

        return redirect()->route('booking.fail');
    }

    public function success(Request $request)
    {
        $booking = Booking::with('items')->find($request->session()->get('wp_last_booking'));
        abort_unless($booking && $booking->status === 'paid', 404);

        return view('pages.booking.success', ['booking' => $booking]);
    }

    public function fail(Request $request)
    {
        $booking = Booking::find($request->session()->get('wp_last_booking'));
        abort_unless($booking && $booking->status === 'failed', 404);

        return view('pages.booking.fail', ['booking' => $booking]);
    }

    public function confirmation(Request $request)
    {
        $booking = Booking::with('items', 'listing')->find($request->session()->get('wp_last_booking'));
        abort_unless($booking && $booking->status === 'paid', 404);

        return view('pages.booking.confirmation', ['booking' => $booking]);
    }
}
