<?php

namespace Database\Seeders;

use App\Models\GuestBookEntry;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $demo = User::factory()->create([
            'name' => 'Sochary Ny',
            'email' => 'test@example.com',
        ]);

        $this->call(ListingSeeder::class);

        // A handful of demo guest-book scans so the dashboard / guest book
        // pages have something real to show for the demo account.
        collect([
            ['name' => 'Chary', 'count' => 3, 'comment' => 'Congrats sis!'],
            ['name' => 'Vinchhou', 'count' => 2, 'comment' => 'Wishing you a lifetime of happiness!'],
            ['name' => 'Marcus & Sarah Sterling', 'count' => 2, 'comment' => 'Beautiful ceremony, congrats!'],
            ['name' => 'Dara', 'count' => 4, 'comment' => 'So happy for you both!'],
        ])->each(function ($row) use ($demo) {
            GuestBookEntry::create([
                'user_id' => $demo->id,
                'guest_name' => $row['name'],
                'guest_count' => $row['count'],
                'comment' => $row['comment'],
                'scanned_at' => now()->subHours(random_int(1, 48)),
            ]);
        });
    }
}
