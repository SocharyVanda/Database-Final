<?php

namespace App\Http\Controllers;

use App\Models\GuestBookEntry;
use App\Models\User;
use Illuminate\Http\Request;

class GuestBookController extends Controller
{
    /**
     * "Wrap up" screen — the QR code guests scan at the venue to leave a
     * digital guestbook message.
     */
    public function index(Request $request)
    {
        return view('pages.dashboard.guest-qr', [
            'user' => $request->user(),
            'entryCount' => $request->user()->guestBookEntries()->count(),
        ]);
    }

    /**
     * Digital guest book — the collected entries table.
     */
    public function entries(Request $request)
    {
        $entries = $request->user()->guestBookEntries()->latest('scanned_at')->get();

        return view('pages.dashboard.guest-book', [
            'entries' => $entries,
            'totalGuests' => $entries->sum('guest_count'),
            'totalComments' => $entries->whereNotNull('comment')->count(),
            'totalScanned' => $entries->count(),
        ]);
    }

    public function exportCsv(Request $request)
    {
        $entries = $request->user()->guestBookEntries()->latest('scanned_at')->get();

        $callback = function () use ($entries) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Guest ID', 'Guest Name', 'Guests', 'Comment', 'Scanned At']);
            foreach ($entries as $entry) {
                fputcsv($out, [
                    $entry->id,
                    $entry->guest_name,
                    $entry->guest_count,
                    $entry->comment,
                    optional($entry->scanned_at)->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="guest-book.csv"',
        ]);
    }

    /**
     * Public scan endpoint — the link/QR guests actually visit at the venue.
     */
    public function showScanForm(User $user)
    {
        return view('pages.guestbook-scan', ['host' => $user]);
    }

    public function submitScan(Request $request, User $user)
    {
        $data = $request->validate([
            'guest_name' => 'required|string|max:255',
            'guest_count' => 'required|integer|min:1|max:20',
            'comment' => 'nullable|string|max:500',
        ]);

        GuestBookEntry::create([
            'user_id' => $user->id,
            'guest_name' => $data['guest_name'],
            'guest_count' => $data['guest_count'],
            'comment' => $data['comment'] ?? null,
            'scanned_at' => now(),
        ]);

        return back()->with('success', 'Thanks — your message has been added to the guestbook!');
    }
}
