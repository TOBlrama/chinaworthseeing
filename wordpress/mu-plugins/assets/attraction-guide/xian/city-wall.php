<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 landmarks for the four main gates. A gate can have several ticket desks.
$centre = ['name' => 'Xi’an City Centre', 'label' => 'Bell Tower', 'lat' => 34.26101, 'lon' => 108.94234];
$gates = [
    'south' => [
        'name' => 'Yongning Gate (South)',
        'pin' => ['South plaza or South Street · Line 2', 34.25310, 108.94232],
        'address' => 'Yongning Gate, 2 South Street, Beilin District, Xi’an, Shaanxi, China',
        'chinese_address' => '陕西省西安市碑林区南大街2号西安城墙永宁门（南门）',
        'transport' => [
            ['South entrance', 'Take Metro Line 2 to Yongningmen (永宁门). From Exit A1 or D1, walk north along the central approach for about five minutes to the south plaza.'],
            ['North entrance', 'Coming on foot from the Bell Tower? Follow South Street towards the wall. The north entrance faces the old city. If you book online, match the entrance to your approach.'],
        ],
    ],
    'east' => [
        'name' => 'Changle Gate (East)',
        'pin' => ['East Street · Line 6', 34.26085, 108.96647],
        'address' => 'Changle Gate, East Street at Huancheng East Road, Xincheng District, Xi’an, Shaanxi, China',
        'chinese_address' => '陕西省西安市新城区东大街与环城东路交会处西安城墙长乐门（东门）',
        'transport' => [
            ['Public transport', 'From Zhonglou (Bell Tower), take Metro Line 6 towards Fangzhicheng. Get off at Changlemen (长乐门) and follow the signs for the East Gate. Look for the wall entrance marked 登城口 near the end of East Street.'],
        ],
    ],
    'west' => [
        'name' => 'Anding Gate (West)',
        'pin' => ['West Street · Line 6', 34.26099, 108.92046],
        'address' => 'Anding Gate, West Street at Huancheng West Road, Lianhu District, Xi’an, Shaanxi, China',
        'chinese_address' => '陕西省西安市莲湖区西大街与环城西路交会处西安城墙安定门（西门）',
        'transport' => [
            ['Public transport', 'Take Metro Line 6 west from Zhonglou to Andingmen (安定门). Follow the station signs towards the West Gate, then look for the visitor entrance at the western end of West Street.'],
        ],
    ],
    'north' => [
        'name' => 'Anyuan Gate (North)',
        'pin' => ['North Street · Line 2', 34.27757, 108.94263],
        'address' => 'Anyuan Gate, North Street at Huancheng North Road, Xincheng District, Xi’an, Shaanxi, China',
        'chinese_address' => '陕西省西安市新城区北大街与环城北路交会处西安城墙安远门（北门）',
        'transport' => [
            ['Public transport', 'Take Metro Line 2 to Anyuanmen (安远门), two stops north of Zhonglou. Walk south towards the wall and follow the signs for the North Gate ticket office.'],
        ],
    ],
];
$points = [$centre];
foreach ($gates as $gate) {
    [$label, $lat, $lon] = $gate['pin'];
    $points[] = ['name' => $gate['name'], 'label' => $label, 'kind' => 'entry', 'lat' => $lat, 'lon' => $lon];
}

return [
    'city' => 'Xi’an', 'country' => 'China',
    'name' => 'Xi’an City Wall', 'chinese_name' => '西安城墙',
    'category' => 'Historic city wall', 'attraction_type' => 'single_attraction',
    'subtitle' => 'Walk above the old streets of Xi’an as the last light catches the tiled roofs.',
    'hero_image' => ['hero.jpg', 'Red columns and sweeping tiled roofs of Yongning Gate above the grey brick wall in Xi’an', 1920, 1280],
    'facts' => [
        ['Attraction', 'Ming dynasty city wall'],
        ['Allow', '2–3 hours for a first visit'],
        ['Admission', 'CNY 54 per adult · Bike hire extra'],
    ],
    'headings' => ['overview' => 'Discover Xi’an City Wall', 'highlights' => 'What to See'],
    'overview' => [
        'Stand above South Street and look north. The road runs straight towards the Bell Tower, where the four main streets of the old city meet. Turn around and you can see the moat, a ribbon of trees and the high buildings beyond.',
        'In the 1370s, builders of the Ming dynasty extended the walls of an earlier imperial city. The broad earthen ramparts were later faced with grey brick. Today their 13.74 km circuit still gives central Xi’an its distinctive rectangular shape.',
        'Even a short walk changes the view. At one tower you can look down into a gate courtyard. A little farther along, the rooftops are close enough to pick out individual tiles.',
    ],
    'overview_image' => ['overview.jpg', 'A bus passing beneath the brick arches of Xi’an City Wall beside a tree-lined street', 960, 640],
    'overview_caption' => 'Traffic passes through the arches while pedestrians follow the wall above.',
    'highlights_intro' => 'For a first visit, start at Yongning Gate. Leave time to see the wall from the water’s edge as well as from the top.',
    'highlights' => [
        [
            'name' => 'Yongning Gate', 'chinese_name' => '永宁门（南门）',
            'image' => ['archery-tower.jpg', 'The tiled tower at Yongning Gate with lanterns and flags on the parapet', 960, 640],
            'description' => 'Approach from the south plaza for a view across the moat. Once on the wall, look down between the towers to see how a series of enclosed courtyards separates the bridge from South Street.',
        ],
        [
            'name' => 'The Rampart Walk', 'chinese_name' => '城墙步道',
            'image' => ['ramparts.jpg', 'Visitors walking past red lanterns and a tower on the paved wall top', 960, 636],
            'description' => 'Walk east from the South Gate towards Wenchang Gate. Pause beside the inner parapet for views over the roofs, then cross the broad paved path to see the tree-lined moat below.',
        ],
        [
            'name' => 'The Gate Towers', 'chinese_name' => '城楼',
            'image' => ['gate-tower.jpg', 'A wooden gate tower with three tiers of upturned eaves above a brick courtyard', 960, 720],
            'description' => 'At a main gate, step back along the wall until you can see the full sweep of the eaves. From the side, the red timber galleries stand out against the solid brickwork below.',
        ],
        [
            'name' => 'The Moat & Park', 'chinese_name' => '护城河与环城公园',
            'image' => ['moat.jpg', 'The moat beside a corner of the wall with modern Xi’an buildings across the water', 960, 720],
            'description' => 'Save this walk for after you come down. From the waterside paths, the towers rise above the trees and you can see the full height of the walls. The public park paths are free to explore.',
        ],
        [
            'name' => 'Sunset on the Wall', 'chinese_name' => '城墙日落',
            'image' => ['sunset.jpg', 'Visitors on the broad brick walkway as the sun sets behind the Xi’an skyline', 960, 720],
            'description' => 'On a clear afternoon, find a stretch with an open view west. Stay in one place for a few minutes as long shadows cross the paving and the outlines of distant buildings soften.',
        ],
        [
            'name' => 'South Gate by Night', 'chinese_name' => '南门夜景',
            'image' => ['evening.jpg', 'Lights along the evening approach to Yongning Gate reflected on the paving', 960, 720],
            'description' => 'From the plaza, look back along the illuminated approach towards Yongning Gate. The view changes again during the seasonal lantern festival, when displays can bring larger crowds and temporary changes to the walking route.',
        ],
    ],
    'highlights_note' => 'Access update · 16 December 2026. Lantern festival preparations have restricted the U-shaped section on top of Yongning Gate since 2 December. Check the signed route before starting a walk or hiring a bike.',
    'origin' => $centre,
    'locations' => $gates,
    'shared_map' => ['points' => $points, 'regional' => true],
    'transport_note' => 'The pins mark the four main gates. Distances run in a straight line from the Bell Tower. At street level, follow signs for your booked entrance.',
    'best_time' => [
        ['Best Weather', 'March to May and September to November suit longer walks. In summer the brick surface heats up quickly. On cold winter days, try the warmer hours around noon.'],
        ['Fewest Crowds', 'Try a weekday morning in late autumn or winter, away from the lantern festival. The first hour after opening is a good time for a quiet walk.'],
        ['Peak Periods', 'Expect queues at the South Gate during Chinese New Year, the early May holiday and National Day week in October. Summer evenings and weekends also draw visitors.'],
        ['Best Time of Day', 'Arrive about an hour before sunset to see the rooflines in daylight and the gate lights afterwards. Check which exit will still be open.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'moderate'], ['Feb', 'high'], ['Mar', 'moderate'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'low'], ['Dec', 'low'],
        ],
        'description' => 'The lantern festival can shift the winter peak between January and February, especially around Yongning Gate.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '45–60 minutes', 'Explore the South Gate courtyards and walk to the next tower and back along an open stretch.'],
        ['Classic Visit', '2–3 hours', 'Walk east from Yongning Gate, pause at the towers and descend at an open gate. Allow time for a stroll beside the moat.'],
        ['In-depth Visit', '3–4 hours', 'When the full circuit is open, allow 2–3 hours to cycle it with photo stops. Add time for bike collection, return and a walk at street level.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Gate', 'Opens', 'Open until'],
        'rows' => [
            ['Yongning · South', '08:00', '22:00'],
            ['Changle · East', '08:00', '20:00'],
            ['Anding · West', '08:00', '20:00'],
            ['Anyuan · North', '08:00', '20:00'],
        ],
        'notes' => [
            'These are the usual daily gate hours. Yongning lists last entry at 22:00. The other gates may stop admissions earlier and still allow exits.',
            'Check your dated ticket for the final entry time. Festival preparations, holiday events and weather can change access. Bike hire and returns follow separate schedules.',
        ],
    ],
    'tickets' => [
        'status' => 'on_site',
        'prices' => [
            'title' => 'Admission and bike hire',
            'columns' => ['Ticket or rental', 'Price'],
            'rows' => [
                ['Standard adult', 'CNY 54'],
                ['Eligible concession', 'CNY 27'],
                ['Single bike · 3 hours', 'CNY 45'],
                ['Tandem · 3 hours', 'CNY 90'],
            ],
            'notes' => [
                'Children aged 7–18 and eligible full-time students may qualify for half price. Children aged six or younger and visitors aged 65 or over may qualify for free entry. Bring proof of age or student status and confirm eligibility at the desk.',
                'Bike prices are per bicycle. Allow for a refundable deposit and possible overtime fees. Moat cruises and special performances are sold separately.',
            ],
        ],
        'notes' => [
            'International visitors can buy tickets at a staffed gate counter with their original passport, subject to availability. For busy dates, reserve ahead through the official WeChat mini program 西安城墙景区.',
            'If you book online with a passport, take it and the order details to the ticket counter for a paper entry voucher. Staff can explain alternatives to facial verification.',
            'Trip.com offers third-party booking in English. Choose the city wall admission ticket, select your gate and date, then use Passport under ID type. At Yongning Gate, check whether you need the north or south entrance.',
        ],
        'links' => [
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/xi-an-city-wall-75686/'],
        ],
    ],
    'tips' => [
        ['✓', 'Choosing a gate', 'The north entrance to Yongning Gate faces the old city. Anyuan Gate is on the opposite side of town. Check the gate name before you book.'],
        ['¥', 'Payment', 'Gate counters accept overseas bank cards. Carry some renminbi in case your card does not work.'],
        ['↗', 'Steps & surfaces', 'Expect steps and uneven paving. If you need a step-free route, check access with the gate staff before buying a ticket.'],
        ['☀', 'Sun & wind', 'Shade is limited on the wall. Bring water and a hat in summer and a windproof layer for winter evenings.'],
        ['◷', 'Returning a bike', 'Ask where and when to return your bike before setting off. Allow extra time if part of the route is closed.'],
        ['◉', 'Photography', 'Step clear of passing bicycles before stopping for a photo. The public paths beside the moat give you room to frame the whole wall.'],
    ],
    'last_verified' => '2026-12-16',
    'sources' => require __DIR__ . '/city-wall/sources.php',
    'photo_credits' => require __DIR__ . '/city-wall/photo-credits.php',
];
