<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 coordinates for the square and public entrances, separate from the service desks.
$centre = ['name' => 'Guilin City Centre', 'label' => 'Guilin Central Square', 'kind' => 'attraction', 'lat' => 25.2777605, 'lon' => 110.2913224];
$main = ['name' => 'Elephant Trunk Hill · Gate 1', 'label' => 'Visitor centre', 'kind' => 'entry', 'lat' => 25.2700804, 'lon' => 110.2898281];
$river = ['name' => 'Elephant Trunk Hill · Gate 3', 'label' => 'Fisherman’s Wharf', 'kind' => 'entry', 'lat' => 25.2743455, 'lon' => 110.2935568];

return [
    'city' => 'Guilin',
    'country' => 'China',
    'name' => 'Elephant Trunk Hill',
    'chinese_name' => '象鼻山',
    'attraction_type' => 'single_attraction',
    'category' => 'Limestone hill and riverside park',
    'subtitle' => 'Follow the Li River to the stone arch that gives Guilin’s elephant its trunk.',
    'hero_image' => ['hero.jpg', 'The limestone trunk of Elephant Trunk Hill and its reflection in the Li River', 1920, 1263],
    'facts' => [
        ['Attraction', 'Limestone hill and riverside park'],
        ['Allow', '1–2 hours for a first visit'],
        ['Admission', 'Free with a timed reservation'],
    ],
    'headings' => ['overview' => 'Discover Elephant Trunk Hill', 'highlights' => 'What to See Inside'],
    'overview' => [
        'Where the Peach Blossom River meets the Li, a wooded hill dips a long stone trunk into the water. From across the river you can trace the elephant’s back, head and trunk in a single glance. Walk closer and the shape gives way to a different picture. On a still day, the arch and its reflection make a full moon.',
        'People have come to admire this bend in the river since the Tang dynasty. Some left poems carved into the limestone around Water Moon Cave. Today the elephant is an emblem of Guilin. Give yourself time to see it from both sides of the water, then take the steps up through the trees to a small brick pagoda.',
    ],
    'overview_image' => ['overview.jpg', 'The wooded back and arched trunk of Elephant Trunk Hill seen across the water in Guilin', 1140, 855],
    'overview_caption' => 'The whole elephant comes into view from the opposite bank.',
    'highlights' => [
        [
            'name' => 'Love Island', 'chinese_name' => '爱情岛',
            'image' => ['bridge.jpg', 'An arched footbridge between tree-lined banks in Xiangshan Park', 960, 556],
            'description' => 'Take the footbridge to the island and follow the shore towards the hill. This is a good place to start with a camera. Leave a little water below the trunk in your frame to catch its reflection.',
        ],
        [
            'name' => 'Water Moon Cave', 'chinese_name' => '水月洞',
            'image' => ['water-moon.jpg', 'A view through Water Moon Cave at the foot of the limestone cliff', 960, 640],
            'description' => 'Look through the opening between the elephant’s trunk and its front legs. As you move along the bank, the arch frames a sliver of the far shore. A passing boat can break the circle of reflected light in seconds.',
        ],
        [
            'name' => 'Cliff Inscriptions', 'chinese_name' => '摩崖石刻',
            'image' => ['inscriptions.jpg', 'Chinese characters cut into a rock face near Water Moon Cave', 960, 720],
            'description' => 'Pause beside the rock face near the cave to look for rows of Chinese characters. Some of the inscriptions here date back to the Song dynasty. Follow the lines of calligraphy around the natural seams in the stone.',
        ],
        [
            'name' => 'Puxian Pagoda', 'chinese_name' => '普贤塔',
            'image' => ['pagoda.jpg', 'The weathered brickwork of Puxian Pagoda among trees on the summit', 960, 720],
            'description' => 'From the river, this Ming dynasty pagoda is a tiny point above the trees. Climb the stone steps to see its rounded brick body up close. The pagoda is solid, so the walk ends at its base.',
        ],
        [
            'name' => 'Elephant Sculptures', 'chinese_name' => '大象雕塑',
            'image' => ['elephants.jpg', 'Small elephant sculptures on the grass in front of a carved stone relief', 960, 573],
            'description' => 'Families can turn the garden walk into a search for smaller elephants. Look for the group of playful figures on the grass and compare their curved trunks with the much larger outline you saw across the river.',
        ],
        [
            'name' => 'Li River Views', 'chinese_name' => '漓江风光',
            'image' => ['river.jpg', 'A small covered raft on the Li River with green hills on the far bank', 960, 615],
            'description' => 'Turn away from the arch for a longer view along the river. Watch the small craft pass against layers of green hills. The riverside path gives you this view even if you have no plans to go out on the water.',
            'admission' => 'Boat and raft trips cost extra',
        ],
    ],
    'origin' => $centre,
    'locations' => [
        'gate-1' => [
            'name' => $main['name'],
            'pin' => ['Visitor centre on Minzhu Road', $main['lat'], $main['lon']],
            'address' => 'Gate 1, Xiangshan Park, beside the visitor centre at 52 Minzhu Road, Xiangshan District, Guilin, Guangxi, China',
            'chinese_address' => '广西桂林市象山区民主路52号象山公园1号门（两江四湖·象山景区游客中心旁）',
            'transport' => [
                ['Public transport', 'From Guilin Railway Station (桂林站), take bus 16 to Xiangshan Park (象山公园). Walk about 150 m to the visitor centre beside Gate 1. Allow about 25 minutes for the trip from the station.'],
                ['By taxi', 'Allow about 10 minutes from Guilin Railway Station in light traffic. Show the driver the Gate 1 address if you need the visitor centre.'],
            ],
        ],
        'gate-3' => [
            'name' => $river['name'],
            'pin' => ['Fisherman’s Wharf on Binjiang Road', $river['lat'], $river['lon']],
            'address' => 'Gate 3, Xiangshan Park, beside Fisherman’s Wharf, 1 Binjiang Road, Guilin, Guangxi, China',
            'chinese_address' => '广西桂林市滨江路1号象山公园3号门（渔人码头旁）',
            'transport' => [
                ['On foot', 'From Guilin Central Square, head towards Shan Lake, then follow Binjiang Road south along the Li River to Fisherman’s Wharf (渔人码头). Allow about 10–15 minutes on foot.'],
                ['Public transport', 'From Guilin North Railway Station (桂林北站), take bus 100 to Yangqiao (阳桥). Follow the south side of Shan Lake east to Binjiang Road and look for Gate 3 near the wharf.'],
            ],
        ],
    ],
    'shared_map' => ['points' => [$centre, $main, $river]],
    'best_time' => [
        ['Best Weather', 'September to November usually bring drier days and clearer views. Spring mist softens the hills, but rain picks up in late spring and early summer.'],
        ['Fewest Crowds', 'Try a winter weekday outside Chinese New Year. Bring a warm layer for the riverbank, especially on damp mornings.'],
        ['Peak Periods', 'Expect queues at Chinese New Year, over the May holiday, during the July and August school break and in the first week of October.'],
        ['Best Time of Day', 'Choose an early slot for a quieter view of the arch. In summer, climb before the heat builds up and save the shaded paths for later.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'description' => 'Chinese New Year can bring a sharp rise in visitors in January or February. Weekend queues often build at the riverside viewpoints.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', 'About 1 hour', 'Start at Gate 3 and follow the riverside path to the island for the classic view of the trunk and Water Moon Cave.'],
        ['Classic Visit', '1–2 hours', 'Visit the island, cross back to the foot of the hill and look for inscriptions near the cave. Add the climb to Puxian Pagoda if the steps are dry.'],
        ['In-depth Visit', '2–3 hours', 'Take the hill path at an easier pace, explore the gardens and return to the river to photograph the arch from another angle.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Daily', 'Opens', 'Last entry', 'Closes'],
        'rows' => [['Park', '07:00', '21:00', '21:30']],
        'notes' => [
            'Gate 1 closes at 18:00. Gate 2 is normally exit only until 19:00. Use Gate 3 for evening entry and for exit after 19:00.',
            'Trip.com lists 21:00 as closing time. The park’s notice allows half an hour after last entry to leave. Check the signs on arrival for holiday changes, high water or special events.',
        ],
    ],
    'tickets' => [
        'status' => 'free_reserved',
        'prices' => [
            'title' => 'Park admission and extras',
            'columns' => ['Visit', 'Price'],
            'rows' => [
                ['Elephant Trunk Hill', 'Free'],
                ['Boat and raft rides', 'Separate charge'],
                ['Guided tours', 'Separate charge'],
            ],
            'notes' => [
                'Reserve through the park’s official WeChat account up to seven days ahead. The three online time slots are 07:00–12:30, 12:30–18:00 and 18:00–21:00.',
                'You can also scan the code at the entrance for a same-day slot. Once a slot fills up, reservations close. Check availability before setting out on holidays.',
            ],
        ],
        'notes' => [
            'Use your passport name for the reservation. Save the QR code and arrive during your time slot. Bring your original passport.',
            'On Trip.com, a third-party site, choose “Free reservation ticket (Individual)”. The paid packages include other services or attractions.',
            'Trip.com may ask you to sign in. Foreign passport support is unconfirmed on both platforms. For help, call the visitor centre at +86 773 258 2112.',
        ],
        'links' => [
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/elephant-hill-scenic-area-90682/'],
        ],
    ],
    'tips' => [
        ['✓', 'Visitor assistance', 'For help with a reservation, try the visitor centre by Gate 1 between 07:00 and 18:00. Keep your booking code handy.'],
        ['↗', 'Steps and access', 'The summit route involves stairs. Stay by the river for the clearest view of the elephant without the climb.'],
        ['◉', 'Photography', 'For a complete reflection, wait for the wake of passing boats to settle. Keep the narrow paths clear for other visitors.'],
        ['☀', 'Rain and heat', 'Wear shoes with grip on the stone steps. Bring water and sun protection for the exposed sections of the bank.'],
        ['◇', 'River levels', 'Follow any closures along the water’s edge after heavy rain. Stay on marked paths even when the river looks calm.'],
        ['◷', 'Evening visits', 'Plan the hill walk for daylight. Check the exit signs before dusk, as the gate you came through may close early.'],
    ],
    'last_verified' => '2026-12-21',
    'sources' => require __DIR__ . '/elephant-trunk-hill/sources.php',
    'photo_credits' => require __DIR__ . '/elephant-trunk-hill/photo-credits.php',
];
