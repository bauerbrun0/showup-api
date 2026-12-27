<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $aliceUserId = User::where('first_name', 'Alice')->value('id');
        $robertUserId = User::where('first_name', 'Robert')->value('id');

        Event::create([
            'title' => 'Zsolnay Cultural Quarter Art Walk',
            'description' => 'A guided afternoon exploring contemporary exhibitions, ceramic art, and the historic architecture of the Zsolnay Cultural Quarter.',
            'location' => 'Pécs',
            'start' => '2027-03-12 14:00:00',
            'end' => '2027-03-12 17:00:00',
            'capacity' => 10,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Friday Night Board Game Social',
            'description' => 'An open board game evening featuring strategy games, party games, and casual tables for newcomers and experienced players alike.',
            'location' => 'Pécs',
            'start' => '2027-03-12 18:00:00',
            'end' => '2027-03-12 23:00:00',
            'capacity' => 50,
            'user_id' => $robertUserId,
        ]);

        Event::create([
            'title' => 'Spring Photography Workshop',
            'description' => 'A hands-on photography workshop focused on natural light, street photography, and capturing the first signs of spring.',
            'location' => 'Tettye Park, Pécs',
            'start' => '2027-03-13 10:00:00',
            'end' => '2027-03-13 13:00:00',
            'capacity' => 25,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Local Indie Music Night',
            'description' => 'An evening of live performances from local indie bands and acoustic artists, with a mix of original songs and covers.',
            'location' => 'Pécs',
            'start' => '2027-03-13 19:00:00',
            'end' => '2027-03-13 23:30:00',
            'capacity' => 180,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Sunday Pottery and Coffee',
            'description' => 'A beginner-friendly pottery session where participants can shape and decorate their own ceramic pieces over coffee and pastries.',
            'location' => 'Pécs',
            'start' => '2027-03-14 10:00:00',
            'end' => '2027-03-14 13:00:00',
            'capacity' => 20,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Mecsek Weekend Hiking Meetup',
            'description' => 'A group hike through the Mecsek hills with scenic stops, a picnic break, and plenty of time to meet fellow outdoor enthusiasts.',
            'location' => 'Mecsek, Pécs',
            'start' => '2027-03-14 09:00:00',
            'end' => '2027-03-14 14:00:00',
            'capacity' => null,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Mecsek Sunrise Trail Run',
            'description' => 'A morning trail run through the Mecsek hills, with routes suitable for both beginners and experienced runners.',
            'location' => 'Mecsek, Pécs',
            'start' => '2027-03-20 07:00:00',
            'end' => '2027-03-20 10:00:00',
            'capacity' => 45,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Craft Beer Tasting Evening',
            'description' => 'Discover a selection of Hungarian craft beers, learn about brewing styles, and enjoy snacks paired with each tasting.',
            'location' => 'Belváros, Pécs',
            'start' => '2027-03-20 18:00:00',
            'end' => '2027-03-20 22:00:00',
            'capacity' => 60,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Pécs Street Food Festival',
            'description' => 'An outdoor food festival featuring local food trucks, Hungarian street food, international dishes, and live acoustic music.',
            'location' => 'Széchenyi tér, Pécs',
            'start' => '2027-03-21 11:00:00',
            'end' => '2027-03-21 20:00:00',
            'capacity' => 300,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Watercolor Painting for Beginners',
            'description' => 'Learn basic watercolor techniques and create a landscape painting with guidance from a local artist. All materials are provided.',
            'location' => 'Zsolnay Cultural Quarter, Pécs',
            'start' => '2027-03-22 16:00:00',
            'end' => '2027-03-22 19:00:00',
            'capacity' => 18,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Pub Quiz Championship',
            'description' => 'Gather your team for a competitive trivia night covering music, movies, history, geography, and general knowledge.',
            'location' => 'Király utca, Pécs',
            'start' => '2027-03-24 19:00:00',
            'end' => '2027-03-24 22:00:00',
            'capacity' => 80,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Spring Yoga in the Park',
            'description' => 'An outdoor yoga session combining gentle movement, breathing exercises, and relaxation. Participants should bring their own yoga mats.',
            'location' => 'Balokány Park, Pécs',
            'start' => '2027-03-25 09:00:00',
            'end' => '2027-03-25 11:00:00',
            'capacity' => 30,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Retro Arcade Night',
            'description' => 'A nostalgic gaming evening featuring classic arcade machines, retro consoles, and friendly high-score competitions.',
            'location' => 'Pécs',
            'start' => '2027-03-26 18:00:00',
            'end' => '2027-03-26 23:00:00',
            'capacity' => 75,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Spring Wine Tasting in Villány',
            'description' => 'Explore regional wines from the Villány wine district, with guided tastings, local cheese pairings, and a short introduction to winemaking.',
            'location' => 'Villány',
            'start' => '2027-03-27 15:00:00',
            'end' => '2027-03-27 19:00:00',
            'capacity' => 40,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Sunday Vinyl Record Market',
            'description' => 'Browse new and second-hand vinyl records, meet local collectors, and enjoy DJ sets spanning jazz, rock, and electronic music.',
            'location' => 'Pécs',
            'start' => '2027-03-28 10:00:00',
            'end' => '2027-03-28 16:00:00',
            'capacity' => 120,
            'user_id' => $aliceUserId,
        ]);

        Event::create([
            'title' => 'Nature and Birdwatching Walk',
            'description' => 'A guided walk through the local nature trails to observe spring bird species, learn about native wildlife, and practice nature photography.',
            'location' => 'Mecsek, Pécs',
            'start' => '2027-03-30 08:00:00',
            'end' => '2027-03-30 12:00:00',
            'capacity' => 22,
            'user_id' => $aliceUserId,
        ]);
    }
}
