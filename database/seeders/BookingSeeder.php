<?php

namespace Database\Seeders;

use App\Models\Booking;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bookings = [
            // 1. Zsolnay Cultural Quarter Art Walk (capacity: 10)
            // Fully booked
            ['event_id' => 1, 'user_id' => 1, 'spots' => 2],
            ['event_id' => 1, 'user_id' => 2, 'spots' => 2],
            ['event_id' => 1, 'user_id' => 3, 'spots' => 2],
            ['event_id' => 1, 'user_id' => 4, 'spots' => 2],
            ['event_id' => 1, 'user_id' => 5, 'spots' => 2],

            // 2. Friday Night Board Game Social (capacity: 50)
            // Partially booked
            ['event_id' => 2, 'user_id' => 2, 'spots' => 1],
            ['event_id' => 2, 'user_id' => 3, 'spots' => 3],
            ['event_id' => 2, 'user_id' => 6, 'spots' => 2],
            ['event_id' => 2, 'user_id' => 7, 'spots' => 1],

            // 3. Spring Photography Workshop (capacity: 25)
            // Partially booked
            ['event_id' => 3, 'user_id' => 1, 'spots' => 2],
            ['event_id' => 3, 'user_id' => 8, 'spots' => 2],
            ['event_id' => 3, 'user_id' => 9, 'spots' => 1],

            // 4. Local Indie Music Night (capacity: 180)
            // No bookings

            // 5. Sunday Pottery and Coffee (capacity: 20)
            // Almost fully booked
            ['event_id' => 5, 'user_id' => 2, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 3, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 4, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 5, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 6, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 7, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 8, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 9, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 10, 'spots' => 2],
            ['event_id' => 5, 'user_id' => 11, 'spots' => 2],

            // 6. Mecsek Weekend Hiking Meetup (unlimited capacity)
            ['event_id' => 6, 'user_id' => 1, 'spots' => 1],
            ['event_id' => 6, 'user_id' => 3, 'spots' => 2],
            ['event_id' => 6, 'user_id' => 5, 'spots' => 1],
            ['event_id' => 6, 'user_id' => 7, 'spots' => 3],
            ['event_id' => 6, 'user_id' => 12, 'spots' => 2],

            // 7. Mecsek Sunrise Trail Run (capacity: 45)
            // Few bookings
            ['event_id' => 7, 'user_id' => 4, 'spots' => 1],
            ['event_id' => 7, 'user_id' => 8, 'spots' => 1],

            // 8. Craft Beer Tasting Evening (capacity: 60)
            // Partially booked
            ['event_id' => 8, 'user_id' => 2, 'spots' => 2],
            ['event_id' => 8, 'user_id' => 5, 'spots' => 2],
            ['event_id' => 8, 'user_id' => 10, 'spots' => 1],
            ['event_id' => 8, 'user_id' => 13, 'spots' => 3],

            // 9. Pécs Street Food Festival (capacity: 300)
            // No bookings

            // 10. Watercolor Painting for Beginners (capacity: 18)
            // Fully booked
            ['event_id' => 10, 'user_id' => 1, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 2, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 3, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 4, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 5, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 6, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 7, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 8, 'spots' => 2],
            ['event_id' => 10, 'user_id' => 9, 'spots' => 2],

            // 11. Pub Quiz Championship (capacity: 80)
            ['event_id' => 11, 'user_id' => 3, 'spots' => 4],
            ['event_id' => 11, 'user_id' => 4, 'spots' => 3],
            ['event_id' => 11, 'user_id' => 5, 'spots' => 2],

            // 12. Spring Yoga in the Park (capacity: 30)
            // No bookings

            // 13. Retro Arcade Night (capacity: 75)
            ['event_id' => 13, 'user_id' => 6, 'spots' => 2],
            ['event_id' => 13, 'user_id' => 7, 'spots' => 1],
            ['event_id' => 13, 'user_id' => 11, 'spots' => 3],

            // 14. Spring Wine Tasting in Villány (capacity: 40)
            ['event_id' => 14, 'user_id' => 8, 'spots' => 2],
            ['event_id' => 14, 'user_id' => 9, 'spots' => 2],
            ['event_id' => 14, 'user_id' => 10, 'spots' => 1],

            // 15. Sunday Vinyl Record Market (capacity: 120)
            ['event_id' => 15, 'user_id' => 11, 'spots' => 1],

            // 16. Nature and Birdwatching Walk (capacity: 22)
            ['event_id' => 16, 'user_id' => 12, 'spots' => 2],
            ['event_id' => 16, 'user_id' => 13, 'spots' => 1],
            ['event_id' => 16, 'user_id' => 14, 'spots' => 2],

            // 17. Autumn Hiking Adventure (capacity: 18)
            // No bookings
        ];

        foreach ($bookings as $booking) {
            Booking::create($booking);
        }
    }
}
