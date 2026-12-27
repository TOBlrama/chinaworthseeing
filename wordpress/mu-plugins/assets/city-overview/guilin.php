<?php
/** Guilin overview, itinerary and native attraction guide data. */
if (!defined('ABSPATH')) { exit; }

$longji_photo_credit = [
    'xiquinhosilva',
    'https://commons.wikimedia.org/wiki/File:Longsheng_rice_terraces_87921-Longsheng_(49040770666).jpg',
    'CC BY 2.0',
    'https://creativecommons.org/licenses/by/2.0/',
];

return [
    'name' => 'Guilin',
    'hero_alt' => 'Karst hills along the Li River in the Guilin region',
    'tagline' => 'Karst hills, lakeside paths and slow days by the river.',
    'intro' => 'Get to know downtown Guilin through its riverfront, lakes and limestone hills. Save the Li River cruise or a stay in Yangshuo for another day so you can enjoy the countryside without rushing.',
    'facts' => ['Karst scenery & riverside walks', 'City strolls & countryside days', 'Give Yangshuo a separate day', 'Check boat departure points'],
    'highlights' => [
        ['elephant-trunk-hill', 'Elephant Trunk Hill', 'Look for the rock arch that gives Guilin’s riverside landmark its name.'],
        ['li-river', 'The Li River', 'Set aside a separate day for the karst scenery towards Yangshuo.'],
        ['longji-rice-terraces', 'Longji Rice Terraces', 'Explore spectacular rice terraces carved into the mountains of Longsheng, where traditional ethnic minority villages and ever-changing seasonal landscapes offer a glimpse into rural China.'],
    ],
    'highlight_details' => [
        'longji-rice-terraces' => [
            'alt' => 'Water-filled rice terraces curving down a mountainside in Longsheng',
            'credit' => ['Longji Rice Terraces photo', ...$longji_photo_credit],
        ],
    ],
    'highlights_note' => 'Open a guide for a short introduction and tips for your visit.',
    'day' => 'Day 1 · Downtown lakes & the Li River',
    'stops' => [
        [
            'Morning',
            '09:00–10:30',
            'Elephant Trunk Hill',
            'Start at the river for a view of the limestone arch; explore the park at your own pace.',
            [110.291512, 25.270075],
        ],
        [
            'Late morning',
            '10:30–12:00',
            'Sun & Moon Pagodas',
            'Follow the shore of Shan Lake for views of the two pagodas.',
            [110.290166, 25.274062],
        ],
        [
            'Lunch break',
            '12:00–14:30',
            'Jingjiang Princes’ City',
            'Eat near the old-city lanes, then explore the former princely grounds.',
            [110.29455, 25.2845],
        ],
        [
            'Afternoon',
            '14:30–16:30',
            'Fubo Hill',
            'Finish by the Li River and climb only if the steps and weather suit you.',
            [110.29921, 25.286519],
        ],
    ],
    'map' => [
        'file' => '/assets/city-overview/guilin/day-one-map.webp',
        'bounds' => [110.28, 25.263, 110.307, 25.29],
        'legs' => [
            [
                [110.290825, 25.270778],
                [110.288497, 25.27087],
                [110.288647, 25.270812],
                [110.289372, 25.272752],
                [110.289012, 25.273737],
                [110.289254, 25.273863],
                [110.289747, 25.273514],
            ],
            [
                [110.290246, 25.273635],
                [110.290906, 25.27333],
                [110.291356, 25.273461],
                [110.292295, 25.274242],
                [110.292183, 25.274974],
                [110.293486, 25.278127],
                [110.294151, 25.282051],
                [110.296994, 25.281581],
                [110.296844, 25.281629],
                [110.297064, 25.282856],
                [110.294323, 25.283109],
            ],
            [
                [110.294323, 25.283109],
                [110.296367, 25.282876],
                [110.296683, 25.284544],
                [110.297692, 25.284554],
                [110.2987, 25.284258],
                [110.299215, 25.285825],
            ],
        ],
        'alt' => 'Map of downtown Guilin showing Elephant Trunk Hill, the Sun and Moon Pagodas, Jingjiang Princes’ City and Fubo Hill.',
        'disclaimer' => 'The dotted line shows the order of stops. Use a map app for walking directions.',
        'credit' => ['https://www.openstreetmap.org/copyright', '© OpenStreetMap contributors'],
    ],
    'route_note' => 'These stops are all in central Guilin. Leave the Li River cruise, Yangshuo and the Longji rice terraces for separate outings.',
    'route_source' => 'https://www.glljsh.com/en/page/aboutus.html',
    'checked' => '8 December 2026',
    'taste_intro' => 'Start with a bowl of Guilin rice noodles or Gongcheng oil tea, then head to Yangshuo for bamboo rafting or Impression Liu Sanjie.',
    'practical' => [
        'arrival' => 'Check transfers from Guilin Liangjiang Airport or your arrival railway station.',
        'transport' => 'Walk between central stops; plan a separate transfer to Yangshuo.',
        'planning' => 'Confirm the pier and onward transport before booking a Li River cruise.',
    ],
    'next' => [
        'xian' => 'Xi’an',
        'guangzhou' => 'Guangzhou',
        'shanghai' => 'Shanghai',
    ],
    'media' => [
        'hero' => '/assets/city-overview/guilin/hero.webp',
        'elephant-trunk-hill' => '/assets/city-overview/guilin/elephant-trunk-hill.webp',
        'li-river' => '/assets/city-overview/guilin/li-river.webp',
        'jingjiang-princes-city' => '/assets/city-overview/guilin/jingjiang-princes-city.webp',
        'longji-rice-terraces' => '/assets/city-overview/guilin/longji-rice-terraces.jpg',
        'food-culture' => '/assets/city-taste/guilin/hero.jpg',
        'icon-arrival' => '/assets/city-overview/icons/arrival.png',
        'icon-transport' => '/assets/city-overview/icons/transport.png',
        'icon-planning' => '/assets/city-overview/icons/planning.png',
    ],
    'guides' => [
        'elephant-trunk-hill' => [
            'title' => 'Elephant Trunk Hill',
            'copy' => ['At the meeting of the Peach Blossom and Li rivers, a limestone arch suggests an elephant lowering its trunk to the water. Start at river level for a view of the arch and the surrounding hills.', 'Keep the visit short if you want a relaxed city day. Pair it with a stroll by Shan Lake rather than trying to add a distant countryside stop.'],
            'source' => 'https://www.glljsh.com/en/page/aboutus.html',
            'credit' => ['Bernt Rostad', 'https://commons.wikimedia.org/wiki/File:ElephantTrunkHill.jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
        ],
        'li-river' => [
            'title' => 'The Li River',
            'copy' => ['A river journey towards Yangshuo passes wooded limestone peaks, villages and quieter bends in the river. An organised cruise is one way to see the scenery if you prefer to spend the day on the water.', 'Departure and arrival piers vary by cruise. Check the pier, the transfer from Guilin and your onward plan from Yangshuo before booking.'],
            'source' => 'https://www.greaterbay-airlines.com/cn/en_CN/travel-guide-for-spots/Guilin-travel-guide.html',
            'credit' => ['Huangdan2060', 'https://commons.wikimedia.org/wiki/File:Li_River_and_mountains_in_Yangshuo_County,_Guilin40.jpg', 'CC0', 'http://creativecommons.org/publicdomain/zero/1.0/deed.en'],
        ],
        'jingjiang-princes-city' => [
            'title' => 'Jingjiang Princes’ City',
            'copy' => ['Jingjiang Princes’ City is a historic walled compound around Solitary Beauty Peak. Walk the lower grounds for palace history and save the hill climb for a day with clear weather and time to spare.', 'Combine the visit with lunch around the old-city lanes nearby. Sturdy shoes are useful if you plan to climb the stone steps.'],
            'source' => 'https://www.travelchinaguide.com/attraction/guangxi/guilin/solitary.htm',
            'credit' => ['Wikimedia Commons contributor', 'https://commons.wikimedia.org/wiki/File:Jingjiang_Princes%27_City.jpg', 'Public domain', 'https://creativecommons.org/publicdomain/mark/1.0/'],
        ],
        'longji-rice-terraces' => [
            'title' => 'Longji Rice Terraces',
            'copy' => [
                'The Longji Rice Terraces (龙脊梯田) follow the contours of the mountains in Longsheng. Water catches the light between the curved banks before the young rice grows, and the fields change colour as the crop ripens.',
                'Set aside a day from Guilin for a village and its nearby viewpoints. Dazhai is a good starting point. Allow time to climb the paths between the houses and the terraces, and check your return transport before setting off.',
            ],
            'source' => 'https://tourism-villages.unwto.org/en/villages/dazhai/',
            'credit' => $longji_photo_credit,
        ],
    ],
];
