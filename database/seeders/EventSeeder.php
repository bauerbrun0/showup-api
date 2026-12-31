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
            'description' => 'Join us for a memorable group hiking adventure through the beautiful Mecsek hills! Whether you\'re an experienced hiker or simply someone who enjoys spending time outdoors, this is a great opportunity to explore nature, discover scenic trails, and meet like-minded people along the way.

We\'ll spend the day walking through the picturesque landscapes of the Mecsek, enjoying peaceful forest paths, rolling hills, and breathtaking viewpoints. The route will take us through a variety of natural surroundings, with plenty of opportunities to stop, take photos, appreciate the scenery, and simply enjoy being away from the noise and rush of everyday life.

This isn\'t a race or a competition, so there\'s no need to rush. We\'ll keep a comfortable, relaxed pace that allows everyone to enjoy the experience. We\'ll take several breaks along the way, including stops at scenic locations where we can catch our breath, admire the surroundings, and share a few conversations. The goal is to enjoy the journey just as much as the destination.

One of the highlights of the day will be a picnic break in a beautiful spot along the route. Bring something tasty to eat and drink, find a comfortable place to sit, and enjoy a well-deserved rest surrounded by nature. It\'s also a perfect opportunity to get to know the other participants, exchange stories, and make some new connections.

And that\'s really what this hike is all about: enjoying the outdoors together. Whether you come with friends or join on your own, you\'ll be welcomed into the group. You don\'t need to know anyone beforehand or have any particular expectations. Just bring a positive attitude, a little curiosity, and a willingness to spend a few hours exploring.

What to expect: A scenic group hike through the Mecsek hills, beautiful forest trails, natural landscapes, panoramic viewpoints, a relaxed walking pace, regular breaks, plenty of opportunities to take photos, and a picnic break to recharge and spend some time together. Most importantly, expect a friendly and welcoming atmosphere where you can meet new people and enjoy a refreshing day outdoors.

What to bring: Comfortable hiking shoes suitable for forest trails and uneven terrain, weather-appropriate clothing, enough water to stay hydrated, some snacks or a packed lunch for our picnic break, and a small backpack to carry your belongings. Sunscreen, a hat, or a rain jacket might also come in handy depending on the weather.

Please arrive on time so we can start the hike together. Make sure you\'re comfortable walking for an extended period and bring everything you need to enjoy the day. The exact route and walking conditions may depend on the weather and trail conditions, but we\'ll aim to make the experience enjoyable for everyone.

Most importantly, don\'t worry if you\'re coming alone! Group hikes are a wonderful way to meet people naturally, without the pressure of formal introductions or planned activities. Conversations tend to happen along the trail, during breaks, and over lunch.

So, if you\'re looking for a reason to get outside, discover more of the Mecsek, enjoy a relaxed hike, or simply spend a nice day with friendly people, we\'d love to have you join us.

Lace up your hiking boots, pack your picnic, and come along for a day of fresh air, beautiful views, good conversations, and new experiences. See you on the trail!',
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

        Event::create([
            'title' => 'Autumn Hiking Adventure',
            'description' => 'Join us for a guided hike through the beautiful Mecsek hills, explore scenic forest trails, discover local wildlife, and enjoy the autumn colors.',
            'location' => 'Tettye, Pécs',
            'start' => '2025-10-12 09:00:00',
            'end' => '2025-10-12 13:00:00',
            'capacity' => 18,
            'user_id' => $aliceUserId,
        ]);
    }
}
