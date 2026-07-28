<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\GuestBookController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\WizardController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Marketing pages
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('landing'))->name('home');
Route::get('/venue', fn () => view('pages.venue'))->name('venue');
Route::get('/photography', fn () => view('pages.photography'))->name('photography');
Route::get('/decorating', fn () => view('pages.decore'))->name('decorating');
Route::get('/catering', fn () => view('pages.catering'))->name('catering');
Route::get('/booth', fn () => view('pages.booth'))->name('booth');

Route::post('/newsletter/subscribe', function (\Illuminate\Http\Request $request) {
    $request->validate(['email' => 'required|email']);
    return back()->with('success', 'Thanks for subscribing!');
})->name('newsletter.subscribe');

/*
|--------------------------------------------------------------------------
| Venue / catering / booth browsing + detail pages (public)
|--------------------------------------------------------------------------
*/
Route::get('/venues', [ListingController::class, 'venues'])->name('venues.index');
Route::get('/venues/{listing}', [ListingController::class, 'venueDetail'])->name('venues.show');
Route::get('/catering/{listing}', [ListingController::class, 'cateringDetail'])->name('catering.show');
Route::get('/booth/{listing}', [ListingController::class, 'boothDetail'])->name('booth.show');

/*
|--------------------------------------------------------------------------
| Digital guest book — public scan link (no login required for guests)
|--------------------------------------------------------------------------
*/
Route::get('/guestbook/{user}', [GuestBookController::class, 'showScanForm'])->name('guestbook.scan');
Route::post('/guestbook/{user}', [GuestBookController::class, 'submitScan'])->name('guestbook.submit');

/*
|--------------------------------------------------------------------------
| Auth: only reachable when NOT logged in
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

    Route::get('/forgot-password/sent', [AuthController::class, 'showCheckEmail'])->name('password.check-email');
    Route::post('/forgot-password/resend', [AuthController::class, 'resend'])->name('password.resend');

    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Everything below requires an authenticated account
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /*
    |------------------------------------------------------------------
    | Profile setup wizard
    |------------------------------------------------------------------
    */
    Route::get('/profile-setup/{step}', [WizardController::class, 'show'])
        ->whereNumber('step')->name('wizard.step');
    Route::post('/profile-setup/{step}', [WizardController::class, 'update'])
        ->whereNumber('step')->name('wizard.step.store');

    /*
    |------------------------------------------------------------------
    | Account + Dashboard
    |------------------------------------------------------------------
    */
    Route::get('/account', fn () => view('pages.account'))->name('account');
    Route::get('/dashboard', fn () => view('pages.dashboard'))->name('dashboard');

    /*
    |------------------------------------------------------------------
    | Digital guest book
    |------------------------------------------------------------------
    */
    Route::get('/dashboard/guest-list', [GuestBookController::class, 'index'])->name('guestbook.qr');
    Route::get('/dashboard/guest-list/entries', [GuestBookController::class, 'entries'])->name('guestbook.entries');
    Route::get('/dashboard/guest-list/export', [GuestBookController::class, 'exportCsv'])->name('guestbook.export');

    /*
    |------------------------------------------------------------------
    | Booking flow: pick a listing → date/time → add-ons → summary →
    | checkout → payment result → confirmation
    |------------------------------------------------------------------
    */
    Route::post('/booking/select/{listing}', [BookingController::class, 'selectListing'])->name('booking.select');

    Route::get('/booking/date-time', [BookingController::class, 'dateTime'])->name('booking.date-time');
    Route::post('/booking/date-time', [BookingController::class, 'storeDateTime'])->name('booking.date-time.store');

    Route::get('/booking/addons', [BookingController::class, 'addons'])->name('booking.addons');
    Route::post('/booking/addons', [BookingController::class, 'addAddon'])->name('booking.addons.add');
    Route::delete('/booking/addons/{index}', [BookingController::class, 'removeItem'])->name('booking.addons.remove');

    Route::get('/booking/summary', [BookingController::class, 'summary'])->name('booking.summary');
    Route::get('/booking/review', [BookingController::class, 'review'])->name('booking.review');

    Route::get('/booking/checkout', [BookingController::class, 'checkout'])->name('booking.checkout');
    Route::post('/booking/checkout', [BookingController::class, 'pay'])->name('booking.pay');

    Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');
    Route::get('/booking/fail', [BookingController::class, 'fail'])->name('booking.fail');
    Route::get('/booking/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');
});
