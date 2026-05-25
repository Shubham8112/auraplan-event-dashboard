<?php

namespace Database\Seeders;

use App\Models\Vendor;
use Illuminate\Database\Seeder;

class VendorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $vendors = [
            // VENUES
            [
                'name' => 'The Ritz Crystal Ballroom',
                'type' => 'Venue',
                'location' => 'Downtown',
                'price_level' => '$$$$',
                'min_price' => 15000.00,
                'rating' => 4.9,
                'contact_email' => 'events@ritzcrystal.com',
                'contact_phone' => '+1 (555) 101-2020',
                'description' => 'A breathtaking luxury ballroom featuring grand crystal chandeliers, marble floors, and majestic ceiling heights in the heart of Downtown.',
            ],
            [
                'name' => 'Azure Cove Ocean Resort',
                'type' => 'Venue',
                'location' => 'Coastal',
                'price_level' => '$$$$',
                'min_price' => 20000.00,
                'rating' => 4.8,
                'contact_email' => 'sales@azurecove.com',
                'contact_phone' => '+1 (555) 321-4567',
                'description' => 'Stunning oceanfront terrace and glass pavilion. Perfect for a premium seaside sunset wedding ceremony and elegant reception.',
            ],
            [
                'name' => 'Whispering Oaks Estate',
                'type' => 'Venue',
                'location' => 'Wine Country',
                'price_level' => '$$$',
                'min_price' => 8500.00,
                'rating' => 4.7,
                'contact_email' => 'info@whisperingoaks.com',
                'contact_phone' => '+1 (555) 987-6543',
                'description' => 'A rustic yet elegant vineyard estate surrounded by 100-year-old oak trees, rolling hills, and world-class wine cellars.',
            ],
            [
                'name' => 'Secret Garden Pavilions',
                'type' => 'Venue',
                'location' => 'Garden',
                'price_level' => '$$',
                'min_price' => 4500.00,
                'rating' => 4.6,
                'contact_email' => 'bookings@secretgarden.org',
                'contact_phone' => '+1 (555) 246-8101',
                'description' => 'Charming botanical sanctuaries with paved pathways, cascading wisteria, water features, and a heated glass conservatory.',
            ],
            [
                'name' => 'Alpine Crest Lodge',
                'type' => 'Venue',
                'location' => 'Mountain',
                'price_level' => '$$$',
                'min_price' => 7000.00,
                'rating' => 4.8,
                'contact_email' => 'events@alpinecrest.com',
                'contact_phone' => '+1 (555) 432-1098',
                'description' => 'A majestic timber lodge perched on a mountain ridge, offering panoramic snow-capped views and double-sided stone fireplaces.',
            ],

            // CATERING
            [
                'name' => 'Epicurean Gastronomy',
                'type' => 'Catering',
                'location' => 'Downtown',
                'price_level' => '$$$$',
                'min_price' => 120.00, // per person, represented as min_price for single unit
                'rating' => 4.9,
                'contact_email' => 'chef@epicureangastro.com',
                'contact_phone' => '+1 (555) 777-8899',
                'description' => 'Michelin-starred catering providing bespoke 5-course tasting menus, interactive food stations, and luxury mixology experiences.',
            ],
            [
                'name' => 'Coastline Seafood & Grill',
                'type' => 'Catering',
                'location' => 'Coastal',
                'price_level' => '$$$',
                'min_price' => 75.00,
                'rating' => 4.7,
                'contact_email' => 'catering@coastlinegrill.com',
                'contact_phone' => '+1 (555) 111-2222',
                'description' => 'Specializing in fresh, sustainable sea-to-table cuisine, oyster shucking bars, and casual gourmet beachside woodfires.',
            ],
            [
                'name' => 'Harvest & Vine Caterers',
                'type' => 'Catering',
                'location' => 'Wine Country',
                'price_level' => '$$',
                'min_price' => 50.00,
                'rating' => 4.5,
                'contact_email' => 'hello@harvestandvine.net',
                'contact_phone' => '+1 (555) 444-5555',
                'description' => 'Organic, locally sourced farm-to-table menus expertly paired with premium local wines and handcrafted cocktails.',
            ],

            // PHOTOGRAPHY
            [
                'name' => 'Golden Hour Film & Photo',
                'type' => 'Photography',
                'location' => 'Coastal',
                'price_level' => '$$$',
                'min_price' => 3800.00,
                'rating' => 4.9,
                'contact_email' => 'bookings@goldenhour.co',
                'contact_phone' => '+1 (555) 555-0199',
                'description' => 'Capturing editorial-style, cinematic, and emotional wedding stories utilizing natural golden light and luxury drone footage.',
            ],
            [
                'name' => 'Studio Noir Fine Art',
                'type' => 'Photography',
                'location' => 'Downtown',
                'price_level' => '$$$$',
                'min_price' => 5500.00,
                'rating' => 5.0,
                'contact_email' => 'art@studionoir.com',
                'contact_phone' => '+1 (555) 666-0202',
                'description' => 'High-fashion editorial photography for the discerning couple. Exclusive black-and-white print catalog and high-end digital galleries.',
            ],
            [
                'name' => 'Meadow Wood Photo & Video',
                'type' => 'Photography',
                'location' => 'Garden',
                'price_level' => '$$',
                'min_price' => 2200.00,
                'rating' => 4.6,
                'contact_email' => 'info@meadowwoodphoto.com',
                'contact_phone' => '+1 (555) 888-0244',
                'description' => 'Candid, warm, and romantic storytelling. Packages include comprehensive day-of coverage and beautiful hardbound linen albums.',
            ],

            // FLORISTS
            [
                'name' => 'Bloom & Botanical Studio',
                'type' => 'Florist',
                'location' => 'Garden',
                'price_level' => '$$$',
                'min_price' => 2500.00,
                'rating' => 4.8,
                'contact_email' => 'design@bloombotanical.com',
                'contact_phone' => '+1 (555) 333-0444',
                'description' => 'Specializing in lush, architectural floral installations, suspended ceilings, and highly romantic bridal bouquets.',
            ],
            [
                'name' => 'Wildflower Boho Florals',
                'type' => 'Florist',
                'location' => 'Mountain',
                'price_level' => '$$',
                'min_price' => 1500.00,
                'rating' => 4.6,
                'contact_email' => 'wildflowers@mountainboho.com',
                'contact_phone' => '+1 (555) 123-9876',
                'description' => 'Organic, untamed flower arrangements combining dried palms, pampas grass, and vibrant native mountain blooms.',
            ],

            // MUSIC & ENTERTAINMENT
            [
                'name' => 'Vanderbilt Symphony Quartet',
                'type' => 'Music/DJ',
                'location' => 'Downtown',
                'price_level' => '$$$',
                'min_price' => 3000.00,
                'rating' => 4.9,
                'contact_email' => 'music@vanderbiltstring.com',
                'contact_phone' => '+1 (555) 999-8877',
                'description' => 'Elite classical and contemporary string quartet composed of conservatory graduates. Adds timeless luxury to ceremonies.',
            ],
            [
                'name' => 'Pulse Entertainment Group',
                'type' => 'Music/DJ',
                'location' => 'Coastal',
                'price_level' => '$$',
                'min_price' => 1800.00,
                'rating' => 4.7,
                'contact_email' => 'info@pulseparty.com',
                'contact_phone' => '+1 (555) 808-4433',
                'description' => 'Award-winning DJs, luxury intelligent light show setups, customized playlists, and high-energy master of ceremonies.',
            ],
            [
                'name' => 'The Gold Coast Swing Band',
                'type' => 'Music/DJ',
                'location' => 'Wine Country',
                'price_level' => '$$$$',
                'min_price' => 8000.00,
                'rating' => 5.0,
                'contact_email' => 'booking@goldcoastswing.com',
                'contact_phone' => '+1 (555) 234-5678',
                'description' => 'A premier 10-piece live jazz, swing, and modern pop band. Complete with a sensational brass section and two lead vocalists.',
            ],

            // PLANNERS
            [
                'name' => 'Grace & Glamour Events',
                'type' => 'Planners',
                'location' => 'Wine Country',
                'price_level' => '$$$$',
                'min_price' => 6000.00,
                'rating' => 4.9,
                'contact_email' => 'grace@graceglamour.com',
                'contact_phone' => '+1 (555) 789-0123',
                'description' => 'High-end full-service planning and luxury design coordination for unforgettable destination weddings and multi-day celebrations.',
            ]
        ];

        foreach ($vendors as $vendor) {
            Vendor::create($vendor);
        }
    }
}
