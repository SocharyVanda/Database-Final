<?php

namespace Database\Seeders;

use App\Models\Listing;
use Illuminate\Database\Seeder;

class ListingSeeder extends Seeder
{
    public function run(): void
    {
        // ---------------------------------------------------------------
        // VENUES
        // ---------------------------------------------------------------
        Listing::create([
            'category' => 'venue',
            'type' => 'Ballroom',
            'name' => 'The Rosewood Ballroom',
            'subtitle' => '5 Stars Ballroom · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 150,
            'price' => 2800,
            'price_unit' => 'event',
            'rating' => 4.9,
            'reviews_count' => 212,
            'hero_image' => 'images/venue-hero.jpg',
            'gallery' => ['images/venue-1.jpg', 'images/venue-2.jpg', 'images/venue-3.jpg'],
            'tags' => ['Ballroom', 'Room Blocks', 'Spa'],
            'feature_cards' => [
                ['title' => 'Bridal Suite', 'image' => 'images/venue-european-1.jpg'],
                ['title' => 'Valet Parking', 'image' => 'images/venue-european-2.jpg'],
                ['title' => 'In-House Catering', 'image' => 'images/catering-1.jpg'],
                ['title' => 'AV System', 'image' => 'images/venue-european-3.jpg'],
                ['title' => 'Outdoor Terrace', 'image' => 'images/venue-european-4.jpg'],
                ['title' => 'Spa & Pool', 'image' => 'images/venue-3.jpg'],
            ],
            'menu_options' => [
                ['name' => 'Deluxe Room', 'note' => '20 Rooms reserved for guests', 'price' => 200, 'unit' => 'night'],
                ['name' => 'Suite', 'note' => '3 Suites available', 'price' => 500, 'unit' => 'night'],
            ],
            'description' => 'An elegant five-star ballroom in the heart of Phnom Penh, pairing timeless architecture with modern comforts for a wedding day that feels effortless from arrival to last dance.',
            'featured' => true,
        ]);

        Listing::create([
            'category' => 'venue',
            'type' => 'Hotel',
            'name' => 'The Bilwin Hotel',
            'subtitle' => 'Ballroom · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 200,
            'price' => 3000,
            'price_unit' => 'event',
            'rating' => 4.8,
            'reviews_count' => 168,
            'hero_image' => 'images/venue-european-2.jpg',
            'gallery' => ['images/venue-european-2.jpg', 'images/venue-2.jpg'],
            'tags' => ['Ballroom', 'Hotel'],
            'description' => 'A grand hotel ballroom with panoramic terrace views, ideal for couples who want a destination-style celebration without leaving the city.',
        ]);

        Listing::create([
            'category' => 'venue',
            'type' => 'Garden',
            'name' => 'The Garden Jose',
            'subtitle' => 'Garden · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 100,
            'price' => 1200,
            'price_unit' => 'event',
            'rating' => 4.7,
            'reviews_count' => 96,
            'hero_image' => 'images/venue-asian-3.jpg',
            'gallery' => ['images/venue-asian-3.jpg', 'images/venue-asian-4.jpg'],
            'tags' => ['Garden', 'Outdoor'],
            'description' => 'A lush garden setting shaded by mature trees, perfect for an intimate outdoor ceremony followed by golden-hour portraits.',
        ]);

        Listing::create([
            'category' => 'venue',
            'type' => 'Ballroom',
            'name' => 'The Rosewood Ballroom II',
            'subtitle' => 'Ballroom · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 100,
            'price' => 1500,
            'price_unit' => 'event',
            'rating' => 4.6,
            'reviews_count' => 74,
            'hero_image' => 'images/venue-asian-1.jpg',
            'gallery' => ['images/venue-asian-1.jpg', 'images/venue-asian-2.jpg'],
            'tags' => ['Ballroom'],
            'description' => 'A more intimate sister ballroom for smaller guest counts, without compromising on the chandelier-lit elegance the venue is known for.',
        ]);

        Listing::create([
            'category' => 'venue',
            'type' => 'Garden',
            'name' => 'Garden at Elysian',
            'subtitle' => 'Garden · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 150,
            'price' => 1900,
            'price_unit' => 'event',
            'rating' => 4.8,
            'reviews_count' => 133,
            'hero_image' => 'images/venue-3.jpg',
            'gallery' => ['images/venue-3.jpg', 'images/venue-asian-4.jpg'],
            'tags' => ['Garden', 'Ballroom'],
            'description' => 'Manicured lawns and a floral pergola make this Elysian garden a favourite for couples dreaming of a romantic, plant-filled backdrop.',
        ]);

        Listing::create([
            'category' => 'venue',
            'type' => 'Hotel',
            'name' => 'Maison Doree Hotel',
            'subtitle' => '5 Stars Hotel · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 300,
            'price' => 4200,
            'price_unit' => 'event',
            'rating' => 4.9,
            'reviews_count' => 212,
            'hero_image' => 'images/venue-hero.jpg',
            'gallery' => [
                'images/venue-european-1.jpg',
                'images/venue-european-2.jpg',
                'images/venue-european-3.jpg',
                'images/venue-european-4.jpg',
            ],
            'tags' => ['Ballroom', 'Room Blocks', 'Spa'],
            'feature_cards' => [
                ['title' => 'Bridal Suite', 'image' => 'images/venue-european-1.jpg'],
                ['title' => 'Valet Parking', 'image' => 'images/venue-european-2.jpg'],
                ['title' => 'In-House Catering', 'image' => 'images/catering-2.jpg'],
                ['title' => 'AV System', 'image' => 'images/venue-european-3.jpg'],
                ['title' => 'Outdoor Terrace', 'image' => 'images/venue-european-4.jpg'],
                ['title' => 'Spa & Pool', 'image' => 'images/venue-2.jpg'],
            ],
            'menu_options' => [
                ['name' => 'Deluxe Room', 'note' => '20 Rooms reserved for guests', 'price' => 200, 'unit' => 'night'],
                ['name' => 'Suite', 'note' => '3 Suites available', 'price' => 500, 'unit' => 'night'],
            ],
            'description' => "La Belle Epoque at Maison Doree Grand is a five-star hotel venue offering grand ballrooms, bespoke room blocks, and a dedicated events team for weddings up to 300 guests.",
            'featured' => true,
        ]);

        Listing::create([
            'category' => 'venue',
            'type' => 'Manor',
            'name' => 'The Heritage Manor',
            'subtitle' => 'Manors · Cotswolds, UK',
            'location' => 'Cotswolds, UK',
            'capacity' => 150,
            'price' => 2800,
            'price_unit' => 'day',
            'rating' => 4.9,
            'reviews_count' => 128,
            'hero_image' => 'images/venue-european-4.jpg',
            'gallery' => ['images/venue-european-4.jpg', 'images/venue-european-1.jpg', 'images/venue-1.jpg'],
            'tags' => ['Manor', 'Countryside'],
            'description' => 'An 18th-century masterpiece set across 50 acres of private rolling hills. The Heritage Manor offers an intimate sanctuary for couples who appreciate fine architecture and the serene beauty of the British countryside.',
        ]);

        // ---------------------------------------------------------------
        // CATERING
        // ---------------------------------------------------------------
        Listing::create([
            'category' => 'catering',
            'type' => 'Restaurant',
            'name' => 'La Belle Epoque',
            'subtitle' => 'Fine Dining Restaurant · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 180,
            'price' => 3200,
            'price_unit' => 'event',
            'rating' => 5.0,
            'reviews_count' => 94,
            'hero_image' => 'images/catering-hero.jpg',
            'gallery' => ['images/catering-1.jpg', 'images/catering-2.jpg', 'images/catering-3.jpg', 'images/catering-4.jpg'],
            'tags' => ['Private Dining', 'French Cuisine', 'Halal'],
            'feature_cards' => [
                ['title' => 'Banquet: Up to 180', 'image' => 'images/catering-asian-1.jpg'],
                ['title' => 'Cocktail: Up to 250', 'image' => 'images/catering-asian-2.jpg'],
                ['title' => 'Private Room: 20 - 40', 'image' => 'images/catering-asian-3.jpg'],
                ['title' => 'Terrace: 60 Guests', 'image' => 'images/catering-asian-4.jpg'],
            ],
            'menu_options' => [
                ['name' => 'Set Menu A', 'image' => 'images/catering-1.jpg', 'price' => 10, 'unit' => 'person'],
                ['name' => 'Set Menu B', 'image' => 'images/catering-2.jpg', 'price' => 25, 'unit' => 'person'],
                ['name' => 'Set Menu C', 'image' => 'images/catering-3.jpg', 'price' => 30, 'unit' => 'person'],
            ],
            'description' => 'La Belle Epoque brings a refined French-inspired menu and impeccable service to your celebration, with flexible spaces for banquets, cocktail hours, and intimate private dinners.',
            'featured' => true,
        ]);

        Listing::create([
            'category' => 'catering',
            'type' => 'Restaurant',
            'name' => 'Golden Orchid Kitchen',
            'subtitle' => 'Asian Fusion · Phnom Penh',
            'location' => 'Phnom Penh',
            'capacity' => 220,
            'price' => 2400,
            'price_unit' => 'event',
            'rating' => 4.8,
            'reviews_count' => 61,
            'hero_image' => 'images/catering-asian-1.jpg',
            'gallery' => ['images/catering-asian-2.jpg', 'images/catering-asian-3.jpg', 'images/catering-asian-4.jpg'],
            'tags' => ['Buffet', 'Asian Fusion', 'Halal'],
            'menu_options' => [
                ['name' => 'Set Menu A', 'image' => 'images/catering-asian-1.jpg', 'price' => 12, 'unit' => 'person'],
                ['name' => 'Set Menu B', 'image' => 'images/catering-asian-2.jpg', 'price' => 22, 'unit' => 'person'],
            ],
            'description' => 'Vibrant Khmer and pan-Asian sharing plates, designed for lively receptions and multi-course wedding banquets alike.',
        ]);

        // ---------------------------------------------------------------
        // BOOTH
        // ---------------------------------------------------------------
        Listing::create([
            'category' => 'booth',
            'type' => 'Photo Booth',
            'name' => 'Blossom Booth Co.',
            'subtitle' => 'Photo Booth · Toul Kork, Phnom Penh',
            'location' => 'Toul Kork, Phnom Penh',
            'capacity' => null,
            'price' => 10,
            'price_unit' => 'hour',
            'rating' => 5.0,
            'reviews_count' => 58,
            'hero_image' => 'images/booth-hero.jpg',
            'gallery' => ['images/booth-setup.jpg', 'images/booth-photostrip-couple.jpg', 'images/booth-photostrip-pearls.jpg'],
            'tags' => ['Open Air', 'Vintage', 'Digital Props'],
            'menu_options' => [
                ['name' => 'Booth 1', 'image' => 'images/booth-setup.jpg', 'price' => 10, 'unit' => 'hour'],
                ['name' => 'Booth 2', 'image' => 'images/booth.jpg', 'price' => 20, 'unit' => 'hour'],
                ['name' => 'Booth 3', 'image' => 'images/booth-sliders.jpg', 'price' => 30, 'unit' => 'hour'],
            ],
            'feature_cards' => [
                ['title' => 'Frame Picture', 'image' => 'images/booth-photostrip-couple.jpg', 'price' => 2.5, 'unit' => 'frame'],
                ['title' => '100 Pages Book', 'image' => 'images/booth-photostrip-pearls.jpg', 'price' => 30, 'unit' => 'book'],
                ['title' => 'Digital Pictures', 'image' => 'images/booth-drinks.jpg', 'price' => 5, 'unit' => '10 pics'],
            ],
            'description' => 'Blossom Booth Co. brings a chic open-air photo booth with curated filters, instant prints, and a digital guestbook guests can scan on the spot.',
            'featured' => true,
        ]);
    }
}
