# WedPod — Laravel + Blade + Bootstrap Wedding Planning App

A full-stack wedding planning site: marketing pages, authentication, a 5-step
profile setup wizard, venue/catering/booth browsing and detail pages, a
complete booking → checkout → payment flow, and a digital guestbook —
matching the original Figma mockups.

## What's in this build

Everything below was added on top of the existing marketing pages
(Landing, Venue, Photography, Decorating, Catering, Booth) and auth screens
(Login, Sign Up, Forgot/Reset Password) that were already in the project.

### Backend

- **Migrations**: `wedding_profiles`, `listings`, `bookings` + `booking_items`, `guest_book_entries`
- **Models**: `WeddingProfile`, `Listing`, `Booking`, `BookingItem`, `GuestBookEntry` (+ relations added to `User`)
- **Seeders**: `ListingSeeder` populates 10 real venues/caterers/booths using the existing `public/images` photos
- **Controllers**:
  - `AuthController` — login / register / logout / forgot-password / reset-password, each with a flash message
  - `WizardController` — the 5-step profile setup with server-side validation and progress-locking
  - `ListingController` — venue search/filter/no-results + venue/catering/booth detail pages
  - `BookingController` — select listing → date/time → add-ons → summary → review → checkout → simulated payment → confirmation
  - `GuestBookController` — QR/scan page, collected entries table, CSV export, and the public guest-facing scan form

### New pages (Blade views)

| Page | Route | Notes |
|---|---|---|
| Profile Setup Steps 1–5 | `/profile-setup/{1-5}` | Couple's name & date, guest list + curated venues, vibe/style picker, guest breakdown + live budget, completion |
| Search / Filtered Venues / No Result | `/venues` | Same route renders grid, filtered list, or empty state depending on query params |
| Venue Detail | `/venues/{id}` | |
| Restaurant (Catering) Detail | `/catering/{id}` | |
| Booth Styles Detail | `/booth/{id}` | |
| Date & Time Picker | `/booking/date-time` | |
| Add-Ons & Extras | `/booking/addons` | |
| Booking Summary | `/booking/summary` | |
| Booking Summary 2 (stepper) | `/booking/review` | |
| Checkout | `/booking/checkout` | |
| Payment Success / Fail | `/booking/success`, `/booking/fail` | |
| Booking Confirmation | `/booking/confirmation` | |
| Guestbook QR generator ("Wrap up") | `/dashboard/guest-list` | |
| Digital Guest Book | `/dashboard/guest-list/entries` | |
| Public guest scan form | `/guestbook/{user}` | no login required — this is the link the QR code points to |
| Logout confirmation modal | (already existed) | reused as the pattern for all "Frame 307" style confirmation dialogs |

### Login / signup feedback

Every auth action (login, register, logout, password reset) now flashes a
message that renders as a toast in the top-right corner on the very next
page (see `resources/views/partials/flash-toast.blade.php`, included in
every layout). Login and signup forms also now display validation errors
inline and retain previously entered values.

### Simulated payments

The checkout form doesn't call a real payment gateway. Instead, it
deterministically "declines" cards whose number ends in an **odd** digit and
"approves" cards ending in an **even** digit, so you can demo both the
success and failure paths on demand (the checkout page states this).

## Getting started

```bash
composer install
npm install && npm run build   # optional, only needed if you touch resources/js
cp .env.example .env           # already configured for SQLite in this build
php artisan key:generate       # if needed
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Visit `http://127.0.0.1:8000`. A demo account is seeded:
`test@example.com` / `password` — already has sample guestbook entries.

### Switching back to MySQL

The `.env` in this build uses `DB_CONNECTION=sqlite` so it runs anywhere
with zero setup. To use MySQL like the original project, set:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=wedpod
DB_USERNAME=root
DB_PASSWORD=
```

then re-run `php artisan migrate --seed`.

## Design system

All new pages reuse the existing `public/css/landing.css` design tokens
(`--wp-green`, `--wp-maroon`, `--wp-cream`, `font-serif` / `font-script`,
`btn-wp-dark`, `wp-input`, etc.) plus a new set of `wp-` prefixed classes
added for search/filter, listing detail, the booking flow, and the guest
book — so every new screen matches the look of the pages that already
existed.
