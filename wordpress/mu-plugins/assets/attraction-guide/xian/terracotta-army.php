<?php
if (!defined('ABSPATH')) { exit; }

$centre = ['name' => 'Xi’an City Centre', 'label' => 'Bell Tower', 'lat' => 34.26101, 'lon' => 108.94234];
$entrance = ['name' => 'Terracotta Army', 'label' => 'Ticket office near the North Gate', 'kind' => 'entry', 'lat' => 34.39001, 'lon' => 109.27834];

return [
    'city' => 'Xi’an', 'country' => 'China',
    'name' => 'Terracotta Army', 'chinese_name' => '秦始皇兵马俑',
    'category' => 'Archaeological museum', 'attraction_type' => 'single_attraction',
    'subtitle' => 'Follow the ranks of clay soldiers east of Xi’an, then look closer at the faces in the crowd.',
    'hero_image' => ['hero.jpg', 'Life-size terracotta soldiers in parallel trenches between earthen walls in Pit 1', 1800, 1200],
    'facts' => [
        ['Attraction', 'Archaeological museum in Lintong'],
        ['Allow', '2–3 hours for the three pits'],
        ['Admission', 'CNY 120 per adult · Reserve ahead'],
    ],
    'headings' => ['overview' => 'Discover the Terracotta Army', 'highlights' => 'What to See Inside'],
    'overview' => [
        'From the front of Pit 1, the first thing you notice is the rhythm of the rows. Walk along the side and the formation gives way to individual faces. One soldier has a neatly trimmed moustache, another a heavy brow and a knot of hair pulled to one side.',
        'More than 2,000 years ago, craftspeople made these figures to guard Qin Shi Huang, the first emperor to unite China, in the afterlife. Farmers digging a well in 1974 uncovered the first clues to the army buried here.',
        'The three pits form part of a much larger UNESCO World Heritage site. Across the fields at Lishan Garden, a wooded mound marks the emperor’s tomb. The same ticket takes you to both places.',
    ],
    'overview_image' => ['overview.jpg', 'Profile of a terracotta warrior with a topknot and a neatly shaped moustache', 1200, 800],
    'overview_caption' => 'A closer look at the hair and facial features of a soldier in Pit 1.',
    'highlights' => [
        [
            'name' => 'Pit 1', 'chinese_name' => '一号坑',
            'image' => ['pit-one.jpg', 'Long rows of excavated figures under the vaulted roof of Pit 1', 960, 638],
            'description' => 'Start at the front rail for a view down the longest hall. Pick out a group of horses among the soldiers, then follow its row into the distance to see how the earthen partitions divide the formation.',
        ],
        [
            'name' => 'Restoration Area', 'chinese_name' => '一号坑文物修复区',
            'image' => ['restoration.jpg', 'Partly reassembled terracotta figures standing apart in the restoration area', 960, 636],
            'description' => 'At the far end of Pit 1, look for figures in different stages of repair. The gaps and seams show how many fragments it can take to rebuild a single figure. What you can see changes as work progresses.',
        ],
        [
            'name' => 'Pit 3', 'chinese_name' => '三号坑',
            'image' => ['pit-three.jpg', 'Two lines of terracotta figures facing each other in a narrow chamber in Pit 3', 960, 640],
            'description' => 'In the smallest hall, figures face each other across narrow passages. Look for the space for a chariot between the two wings. This unusual arrangement led archaeologists to interpret the pit as a command post.',
        ],
        [
            'name' => 'Pit 2', 'chinese_name' => '二号坑',
            'image' => ['pit-two.jpg', 'Earth ridges and partially excavated chambers beneath the walkways of Pit 2', 960, 720],
            'description' => 'Much of this L-shaped pit still lies under earth. Use the layout diagram to trace the separate groups of archers, horses and chariots, then look back across the ridges to see where each group stood.',
        ],
        [
            'name' => 'Bronze Chariots', 'chinese_name' => '丽山园·铜车马博物馆',
            'image' => ['bronze-chariot.jpg', 'Four bronze horses harnessed to a canopied carriage on display at Lishan Garden', 960, 636],
            'description' => 'Take the free shuttle to Lishan Garden to see the bronze carriages found beside the burial mound. Made at about half life size, they preserve details as fine as the little fittings that join the horses’ harnesses.',
        ],
        [
            'name' => 'The Burial Mound', 'chinese_name' => '丽山园·秦始皇陵封土',
            'image' => ['burial-mound.jpg', 'Tree-covered burial mound rising behind the lawns of the mausoleum park', 960, 720],
            'description' => 'From the paths in Lishan Garden, look across the lawns towards the wooded rise. This is the centre of the burial complex. You can see the mound from outside, but the underground tomb is closed to visitors.',
        ],
    ],
    'highlights_note' => 'Finish the three pits before leaving the museum. The last two stops are at Lishan Garden, which has its own ticket check.',
    'origin' => $centre,
    'locations' => [
        'north-gate' => [
            'name' => $entrance['name'],
            'pin' => [$entrance['label'], $entrance['lat'], $entrance['lon']],
            'address' => 'North Gate, Terracotta Warriors and Horses Museum, Qinling North Road, Lintong District, Xi’an, Shaanxi, China',
            'chinese_address' => '陕西省西安市临潼区秦陵北路秦始皇兵马俑博物馆北门',
            'drive' => 'about 1 hour',
            'transport' => [
                ['Metro & bus', 'Allow about 1½ hours each way. From Zhonglou (Bell Tower), take Line 2 one stop north to Beidajie. Change to Line 1 for Fangzhicheng, then Line 9 towards Qinlingxi. Get off at Huaqingchi (华清池) and leave by Exit C.'],
                ['From the station', 'Walk about 200 m to the Huaqingchi bus stop. Take Lintong bus 602 to Qin Bingmayong (秦兵马俑) and follow signs to the North Gate.'],
                ['Taxi', 'Show the driver the North Gate address above. Asking for the emperor’s mausoleum alone may take you to Lishan Garden first. Allow extra time in holiday traffic.'],
                ['Free shuttle to Lishan Garden', 'After leaving the pits, follow signs for the shuttle at the museum car park. Keep your passport ready for the next ticket check. Confirm the last return bus with staff before setting off.'],
            ],
        ],
    ],
    'shared_map' => ['regional' => true, 'points' => [
        $centre,
        ['name' => 'Huaqingchi (华清池)', 'label' => 'Metro Line 9 · Change for bus 602', 'lat' => 34.36785, 'lon' => 109.20761],
        $entrance,
        ['name' => 'Lishan Garden', 'label' => 'Burial mound · Landmark only', 'lat' => 34.38138, 'lon' => 109.25383],
    ]],
    'transport_note' => 'Use the ticket office pin for the North Gate approach. The mound marks the second site, not a vehicle drop-off point.',
    'best_time' => [
        ['Best Weather', 'March to May and September to October are mild enough for the outdoor walk between halls and the paths at Lishan Garden. Summer queues can be hot even though the pits are covered.'],
        ['Fewest Crowds', 'Choose a midweek morning from November to February, outside Chinese New Year. Bring a warm layer for the wait at the gate.'],
        ['Peak Periods', 'Expect busy railings at weekends, over Chinese New Year, in early May and October, and during the July and August school holidays.'],
        ['Best Time of Day', 'Aim for the first entry slot. You’ll have time to see the pits before the busiest part of the day and reach the second site before its last admission.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'low'], ['Dec', 'low'],
        ],
        'description' => 'Chinese New Year can bring a sharp rise in visitors in either January or February.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '1½ hours', 'Spend most of your time in Pit 1, then take a short look at Pits 3 and 2. Stay on the museum side.'],
        ['Classic Visit', '2–3 hours', 'Walk the length of Pit 1, pause at the restoration area and compare the layouts of all three pits at an easier pace.'],
        ['In-depth Visit', '4–5 hours', 'Include the shuttle and at least 1½ hours at Lishan Garden for the bronze carriages and the walk around the grounds.'],
        ['From central Xi’an', 'Add 2–3 hours', 'The times above are on site. Add the round trip by car or public transport, plus time for queues. Set aside most of a day for both sites.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Season', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['16 Mar–15 Nov', '08:30', '17:00', '18:30'],
            ['16 Nov–15 Mar', '08:30', '16:30', '18:00'],
        ],
        'notes' => [
            'Open daily. Arrive 30 minutes before your reserved slot. The museum checks tickets again at Lishan Garden, so allow time for the transfer before last entry.',
            'Holiday hours can change. Check the museum’s latest notice and your ticket before travelling.',
        ],
    ],
    'tickets' => [
        'status' => 'official',
        'prices' => [
            'title' => 'Admission and extras',
            'columns' => ['Ticket or service', 'Price per person'],
            'rows' => [
                ['Adult · Both sites', 'CNY 120'],
                ['Eligible student', 'CNY 60'],
                ['Shuttle between sites', 'Free'],
                ['Optional cart · Museum', 'CNY 5'],
                ['Optional cart · Lishan Garden', 'CNY 15'],
            ],
            'notes' => [
                'One ticket covers the pits and Lishan Garden on the same day. Guided tours and transport from Xi’an cost extra.',
                'The student rate requires qualifying full-time study in China up to undergraduate level and a valid student ID. Check eligibility before choosing a discount.',
                'The museum’s English guidance lists free entry for children from outside mainland China up to 1.4 m tall with a parent. Reserve ahead and confirm eligibility for your child when booking.',
            ],
        ],
        'notes' => [
            'Reserve a timed ticket online for each visitor using the name and number on their passport. Check the live calendar for available dates. Slots can sell out, so book before travelling to Lintong.',
            'The official site accepts passport details and may ask you to complete a verification step in Chinese. You can also use the museum’s WeChat account 秦始皇帝陵博物院. For booking help, call +86 29 8139 9127.',
            'Trip.com is a third-party option in English. Look for the adult ticket for non-mainland Chinese residents. Check the ID and payment options before paying. Some listings cover only the bus ride.',
        ],
        'links' => [
            ['type' => 'official', 'label' => 'Book Official Tickets', 'url' => 'https://bmy.albatrip.cn/pc/index.html?orgId=382e8c2221654eaa965cafaaabe3cd88'],
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/emperor-qinshihuang-s-mausoleum-site-museum-75682/'],
        ],
    ],
    'tips' => [
        ['✓', 'Passport checks', 'Bring the original passport used for the booking. Keep it with you for all three checks across the two sites.'],
        ['↗', 'Walking route', 'The North Gate is entrance only. Agree on a meeting place near the exit if your group plans to split up.'],
        ['♿︎', 'Wheelchairs & pushchairs', 'Ask at the visitor centre just west of the ticket checkpoint on the north plaza. Check availability on arrival.'],
        ['▣', 'Luggage storage', 'Free storage for screened bags is east of the ticket hall, behind the large screen. Keep valuables, electronics and documents with you.'],
        ['☀', 'What to wear', 'Wear comfortable shoes for the long galleries and take a hat for the open paths and shuttle queues.'],
        ['+', 'First aid', 'After the second ticket check, look for the visitor centre on the south side of the square in front of Pit 1.'],
    ],
    'last_verified' => '2026-12-15',
    'sources' => require __DIR__ . '/terracotta-army/sources.php',
    'photo_credits' => require __DIR__ . '/terracotta-army/photo-credits.php',
];
