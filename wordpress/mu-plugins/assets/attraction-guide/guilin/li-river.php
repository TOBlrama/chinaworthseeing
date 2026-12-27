<?php
if (!defined('ABSPATH')) { exit; }

$sources = require __DIR__ . '/li-river/sources.php';
$places = require __DIR__ . '/li-river/locations.php';
$centre = ['name' => 'Guilin City Centre', 'label' => 'Guilin Central Square', 'kind' => 'attraction', 'lat' => 25.2777605, 'lon' => 110.2913224];
$points = [$centre];

foreach ($places as &$place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = [
        'name' => $place['name'], 'label' => $label, 'kind' => 'entry',
        'lat' => $lat, 'lon' => $lon,
    ];

    // Only the four departure piers sell the journeys described below.
    if (empty($place['product'])) {
        continue;
    }
    $place['hours'] = [
        'title' => 'Local time in Guilin', 'columns' => ['Service', 'Time'],
        'rows' => $place['schedule'], 'notes' => [$place['timing']],
    ];
    $place['tickets'] = [
        'status' => 'third_party',
        'prices' => [
            'title' => 'Adult fare per person', 'columns' => ['Ticket', 'Price'],
            'rows' => $place['prices'], 'notes' => [$place['extras']],
        ],
        'notes' => [$place['booking']],
        'links' => [[
            'type' => 'third_party', 'label' => 'Book on Trip.com',
            'url' => $sources[$place['product']][1],
        ]],
    ];
}
unset($place);

return [
    'city' => 'Guilin', 'country' => 'China',
    'name' => 'Li River', 'chinese_name' => '漓江',
    'attraction_type' => 'linear_scenic_area',
    'category' => 'River and karst landscape',
    'subtitle' => 'Follow the bends of the Li between limestone peaks and bamboo groves from Guilin to Yangshuo.',
    'hero_image' => ['hero.jpg', 'Warm light over the winding Li River and layers of misty limestone peaks', 1920, 974],
    'facts' => [
        ['Attraction', 'River and karst landscape'],
        ['Allow', 'About 4 hours on the cruise'],
        ['Admission', 'Free river walk · Paid boat trips'],
    ],
    'headings' => ['overview' => 'Discover the Li River', 'highlights' => 'What to See Along the River'],
    'overview' => [
        'From the deck of a boat heading south from Guilin, the hills sometimes seem to close across the river. Then the boat rounds a bend and a whole new valley opens up. Rainwater has slowly dissolved the limestone here, leaving steep towers of rock rising above fields and villages. Geologists call this landscape karst.',
        'Near Xingping, one group of peaks may look familiar even on a first visit to China. Turn over a 20 yuan note to see why. A cruise to Yangshuo takes you past the scene in a few minutes. Walk along the bank from Xingping and you can stay to watch the shadows move across the cliffs.',
    ],
    'overview_image' => ['overview.jpg', 'Boats following a bend of the Li River between green karst hills', 1350, 658],
    'overview_caption' => 'The view changes with each turn of the river south of Guilin.',
    'highlights' => [
        [
            'name' => 'Guilin to Yangshuo Cruise', 'chinese_name' => '漓江精华游',
            'image' => ['cruise.jpg', 'Passengers on the open deck of a Li River cruise boat looking towards the hills', 960, 640],
            'description' => 'For the longest stretch of scenery, take a morning boat from Guilin. Step out on deck as you approach Yangdi, where the cliffs rise almost straight from the water. Look back occasionally to see the peaks line up behind the boat.',
            'admission' => 'One-way cruise ticket required',
        ],
        [
            'name' => 'Rafting from Yangdi', 'chinese_name' => '杨堤排筏',
            'image' => ['rafts.jpg', 'Small covered motor rafts beside bamboo on the Li River', 960, 720],
            'description' => 'On a four-seat motor raft you sit close enough to the water to see the wake curl away from the bow. Choose the downstream route to Xingping for a closer look at the bamboo-lined banks and sheer rock faces.',
            'admission' => 'Separate ticket · Age and height limits apply',
        ],
        [
            'name' => 'Nine Horse Fresco Hill', 'chinese_name' => '九马画山',
            'image' => ['nine-horses.jpg', 'Pale streaks and dark patches on the limestone face of Nine Horse Fresco Hill', 768, 1024],
            'description' => 'Look for a broad cliff streaked with patches of white and grey. Local tradition invites you to count nine horses in the markings. The short raft trip from Chaobanshan turns back here, giving you a second chance to spot them.',
        ],
        [
            'name' => 'The 20 Yuan View', 'chinese_name' => '二十元人民币背景图',
            'image' => ['banknote.jpg', 'A 20 yuan banknote held up against the river and peaks near Xingping', 960, 640],
            'description' => 'Bring a paper note on the walk upstream from Xingping. Try lining up the tallest peak on the note with the skyline across the river. A few steps along the bank can change the spacing between the hills.',
        ],
        [
            'name' => 'Xingping Old Street', 'chinese_name' => '兴坪老街',
            'image' => ['old-street.jpg', 'Traditional shopfronts on a narrow street in Xingping Old Town', 600, 800],
            'description' => 'Between the bus station and the river, take the slower route through the old town. Look up above the shopfronts for tiled roofs and timber façades, then follow the lane down towards the boats.',
        ],
        [
            'name' => 'Xingping at Dusk', 'chinese_name' => '兴坪江畔',
            'image' => ['dusk.jpg', 'Lights on moored boats at dusk on the Xingping waterfront', 960, 509],
            'description' => 'If you stay overnight, return to the waterfront as the last boats tie up. The hills lose their colour one by one, and the first lights on the boats cast long reflections across the water.',
        ],
    ],
    'highlights_note' => 'The through cruise continues to Yangshuo. Plan a separate visit if you want to walk through Xingping or board a raft.',
    'origin' => $centre,
    'locations' => $places,
    'shared_map' => ['points' => $points, 'regional' => true],
    'transport_note' => 'Distances are straight lines from Guilin Central Square. The roads and river wind between the hills. Check the pier on your ticket before setting out.',
    'best_time' => [
        ['Best Weather', 'September and October often bring clear views and less rain. For mist between the peaks, try March or April. Heavy rain in late spring and early summer can disrupt sailings.'],
        ['Fewest Crowds', 'Try a weekday in December or January outside Chinese New Year. The air can feel chilly on the open deck and low water may affect the route.'],
        ['Peak Periods', 'Cruise seats are in demand around Chinese New Year, the early May holiday, July and August school holidays and the first week of October.'],
        ['Best Time of Day', 'Walk the Xingping riverbank early for softer light and fewer people at the banknote view. For a cruise, plan your morning around the boarding time.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'description' => 'Spring mist draws photographers to Xingping. Weekend queues at the raft piers can build even when the river walk feels quiet. Chinese New Year falls in January or February.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '2–3 hours in Xingping', 'Walk through the old town to the banknote view. For the short return raft trip, add about an hour on the water plus time for tickets and transfers.'],
        ['Classic Visit', 'A full day from Guilin', 'Allow about 4 hours aboard the one-way cruise. Leave the rest of the day for the trip to the pier, a walk in Yangshuo and the return journey by road.'],
        ['In-depth Visit', '2 days with an overnight stay', 'Cruise to Yangshuo on day one, then continue to Xingping for dusk. Walk the riverbank the next morning or take a short raft trip.'],
    ],
    'ticket_note' => 'The public riverbank at Xingping is free. For boats and rafts, book through the official WeChat account 漓江售票处 or use the Trip.com listings below. Cruise sales usually open seven days ahead. Holiday dates can differ. For help with a foreign passport, call +86 191 6771 1091.',
    'tips' => [
        ['✓', 'Passport & booking', 'Use the name on your passport and carry the original. Confirm passport entry and payment options with the seller before booking. Trip.com packages may cost more than the published fares.'],
        ['◷', 'Pier hours', 'Each pier keeps its own hours. The times above reflect the 22 December 2026 operating notice. Check the live pier status under Sources and your ticket for the day’s boarding deadline.'],
        ['☂', 'River conditions', 'High or low water can change the route or suspend departures. Recheck before leaving for the pier and keep your onward travel flexible.'],
        ['↕', 'Raft eligibility', 'The operator excludes children under 7 or under 1.2 m tall and passengers aged 70 or over. Trip.com lists different child limits. Confirm eligibility with the pier before paying.'],
        ['+', 'Health & mobility', 'The raft operator also excludes pregnant passengers and people with limited mobility, high blood pressure or cardiovascular conditions. Ask about boarding access before choosing a cruise.'],
        ['!', 'On the raft', 'Wear your life jacket and stay seated throughout. The operator bars phones and cameras on board. Arrange safekeeping before you join the queue and take photos from shore.'],
    ],
    'last_verified' => '2026-12-22',
    'sources' => $sources,
    'photo_credits' => require __DIR__ . '/li-river/photo-credits.php',
];
