<?php
if (!defined('ABSPATH')) { exit; }

$verified = '2026-12-12';
$places = require __DIR__ . '/great-wall/locations.php';
$sources = require __DIR__ . '/great-wall/sources.php';
$centre = require __DIR__ . '/_centre.php';
$points = [$centre];

foreach ($places as $id => &$place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = [
        'name' => $place['name'], 'label' => $label, 'kind' => 'attraction',
        'lat' => $lat, 'lon' => $lon,
    ];
    $place['last_verified'] = $verified;
    $place['sources'] = array_intersect_key($sources, array_flip($place['sources']));
    $place['details'] = [
        ['Area', $place['region']], ['On site', $place['duration']], ['Best for', $place['suitable']],
        ['Walking', $place['difficulty']], ['Crowds', $place['crowds']],
    ];
    $place['summary'] = [
        'tickets' => implode(' · ', array_map(static function ($row) {
            return $row[0] . ' ' . $row[1];
        }, $place['prices'])),
    ];
    $place['transport'] = [
        ['Public transport', $place['public']],
        ['Taxi & private transfer', $place['transfer']],
    ];
    $place['hours'] = [
        'title' => 'Local time in Beijing', 'columns' => ['Season', 'Hours', 'Last entry'],
        'rows' => $place['hours'], 'notes' => [$place['notice']],
    ];
    $links = [];
    if (isset($place['official'])) {
        [$label, $url] = $place['official'];
        $links[] = ['type' => 'official', 'label' => $label, 'url' => $url];
    }
    $links[] = [
        'type' => 'third_party', 'label' => 'Book on Trip.com',
        'url' => 'https://www.trip.com/things-to-do/attraction/' . $place['trip'] . '/',
    ];
    $place['tickets'] = [
        'status' => $place['status'],
        'prices' => [
            'title' => 'Adult admission', 'columns' => ['Ticket', 'Price'],
            'rows' => $place['prices'], 'notes' => [$place['extras']],
        ],
        'notes' => [$place['booking']], 'links' => $links,
    ];
}
unset($place);

return [
    'city' => 'Beijing', 'country' => 'China', 'region' => 'Beijing & Surrounding Areas',
    'name' => 'The Great Wall', 'chinese_name' => '长城',
    'category' => 'History & Heritage', 'attraction_type' => 'multi_location',
    'subtitle' => 'Follow the ridgelines north of Beijing, from forested watchtowers to a wall that slips beneath a lake.',
    'hero_image' => ['hero.jpg', 'Late sunlight across the stone walkway and mountain ranges at Jinshanling', 1920, 1080],
    'facts' => [
        ['Attraction', 'History & Heritage'], ['Allow', 'Half a day to a full day'], ['Admission', 'Varies by section'],
    ],
    'headings' => ['overview' => 'Discover the Great Wall', 'highlights' => 'Which Section Should You Visit?'],
    'overview' => [
        'Look through a watchtower window and try to spot the next tower on the ridge. The gaps between them tell part of the story. Long before China’s first emperor linked earlier defences in the third century BC, rival states had built walls of their own. Over many centuries, successive dynasties extended, rebuilt and sometimes abandoned these lines to guard northern frontiers and control the mountain passes.',
        'Much of the brick and stone work around Beijing dates to the Ming dynasty. From a distance you see how closely the walls follow the land. Up close, you can trace the joints in a vaulted gateway. This network became a UNESCO World Heritage site in 1987. Today, a journey north from Beijing can take you to a fortified valley, a lakeshore or the high ridges of Hebei.',
    ],
    'overview_image' => ['overview.jpg', 'Mountain ridges framed by a stone opening in a Badaling watchtower', 1050, 1400],
    'overview_caption' => 'A watchtower at Badaling frames the next stretch of wall.',
    'highlights_intro' => 'Choose one section for the day. Compare the terrain and travel options below. The times on each card cover your visit on site.',
    'origin' => $centre,
    'locations' => $places,
    'shared_map' => ['points' => $points, 'regional' => true],
    'transport_note' => 'Distances are rounded straight lines from Tian’anmen Square to the marked arrival points. Road distances are longer. Driving times are one-way estimates from central Beijing and vary with traffic, holidays and weather. Save the Chinese address before leaving.',
    'best_time' => [
        ['Best Weather', 'April–May bring blossoms and mild walks. September–October favour ridge hikes and autumn photography. Summer is green, hot and rainy. Winter snow can leave steps icy.'],
        ['Fewest Crowds', 'Try a winter weekday outside the holidays. Jinshanling often feels quieter than Badaling, especially away from access points.'],
        ['Peak Periods', 'Expect weekend queues, Chinese New Year in January or February, Labour Day in May, July–August school holidays and National Day Golden Week in October.'],
        ['Best Time of Day', 'Start near opening for cooler steps and fewer groups. For late light, check last entry and the final descent before setting out.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'low'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels across popular Great Wall sections. Actual visitor numbers vary by location, public holidays, weather and special events.',
    ],
    'duration' => [
        ['Half-day visit', '5–6 hours total', 'Spend about 2 hours exploring the lower pass at Juyongguan. Allow another 3–4 hours for both drives from and back to central Beijing.'],
        ['Full-day visit', '7–9 hours total', 'Allow 3–5 hours at Mutianyu or Badaling, plus both drives, a meal and time for local transfers.'],
        ['Extended hike', '9–12 hours total', 'Set aside 4–5 hours at Jinshanling and the rest for road travel, breaks and transfers. Stay on open routes and agree on a return time.'],
    ],
    'ticket_note' => 'Each section sells its own tickets. Trip.com is a third-party service with English listings. Check that your chosen product accepts your passport before paying. Passport entry and overseas card payment at checkout remain unverified.',
    'tips' => [
        ['✓', 'Passport & identification', 'Match the booking name and number to your original passport and carry it to the gate.'],
        ['↗', 'Walking difficulty', 'Check the descent as you climb. Uneven steps can make the return slower than the outward walk.'],
        ['☀', 'Footwear & clothing', 'Choose shoes with grip. Pack sun protection in summer and windproof layers for exposed ridges.'],
        ['ℹ', 'Weather & safety', 'Check notices before departure. Heat, storms, snow, ice or strong winds can change access and ride schedules.'],
        ['♿︎', 'Accessibility', 'Ask the visitor centre about step-free routes and boarding assistance. A cable car can still leave stairs to reach the wall.'],
        ['↧', 'Cable cars & transport', 'Check the last ride down before boarding. A return ticket may only work with the same operator.'],
        ['☕︎', 'Food & drinks', 'Fill your water bottle and pick up snacks near the visitor area before a long climb. Carry out your litter.'],
        ['¥', 'Payment methods', 'Alipay and WeChat Pay can link eligible overseas cards. Carry a backup. Direct international card acceptance varies by seller.'],
        ['◉', 'Photography', 'Try soft morning light in spring or autumn. Keep steps clear and observe posted photography restrictions.'],
        ['✓', 'Protected areas', 'Follow marked paths and barriers. Stay off closed stretches, even if an unofficial trail appears to continue.'],
    ],
    'last_verified' => $verified, 'sources' => $sources,
    'photo_credits' => require __DIR__ . '/great-wall/photo-credits.php',
];
