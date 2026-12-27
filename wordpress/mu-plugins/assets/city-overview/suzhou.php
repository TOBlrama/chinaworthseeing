<?php
/** Suzhou overview, itinerary and native attraction guide data. */
if (!defined('ABSPATH')) { exit; }

$garden_credit = ['xiquinhosilva', 'https://commons.wikimedia.org/wiki/File:Humble_Administrator_Garden_48244-Suzhou_(49171762172).jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'];
$pingjiang_credit = ['AlexHe34', 'https://commons.wikimedia.org/wiki/File:River-Pingjiang-Road.JPG', 'CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0/'];
$nets_credit = ['xiquinhosilva', 'https://commons.wikimedia.org/wiki/File:Master_of_the_Nets_Garden_Suzhou.jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'];

return [
    'name' => 'Suzhou',
    'hero_alt' => 'Water, garden pavilions and trees in a classical Suzhou garden',
    'tagline' => 'Classical gardens, canal-side lanes and the sound of Pingtan.',
    'intro' => 'Spend the morning in a classical garden and follow the old city’s canals for lunch. In the afternoon, choose a smaller garden or take a seat for Pingtan, Suzhou’s tradition of musical storytelling.',
    'facts' => ['Gardens & traditional arts', 'Canal walks & slow visits', 'Choose two gardens at most', 'Check garden ticket arrangements'],
    'highlights' => [
        ['humble-administrators-garden', 'Humble Administrator’s Garden', 'Walk around ponds and pavilions in one of Suzhou’s best-known gardens.'],
        ['pingjiang-road', 'Pingjiang Road', 'Follow the canal past footbridges, narrow lanes and whitewashed houses.'],
        ['master-of-the-nets-garden', 'Master of the Nets Garden', 'See how courtyards, windows and a pond make a compact garden feel spacious.'],
    ],
    'highlight_details' => [
        'humble-administrators-garden' => [
            'credit' => ['Humble Administrator’s Garden photo', ...$garden_credit],
        ],
        'pingjiang-road' => [
            'credit' => ['Pingjiang Road photo', ...$pingjiang_credit],
        ],
        'master-of-the-nets-garden' => [
            'credit' => ['Master of the Nets Garden photo', ...$nets_credit],
        ],
    ],
    'highlights_note' => 'Open a guide for a short introduction and tips for your visit.',
    'day' => 'Day 1 · Gardens & canal lanes',
    'stops' => [
        [
            'Morning',
            '09:00–10:45',
            'Humble Administrator’s Garden',
            'Begin with the pond, covered corridors and framed views of this classical garden.',
            [120.62473, 31.32647],
        ],
        [
            'Lunch break',
            '10:45–13:15',
            'Pingjiang Road',
            'Follow the canal south and stop for noodles or a snack in the old city.',
            [120.62969, 31.314928],
        ],
        [
            'Early afternoon',
            '13:15–14:15',
            'Twin Pagodas',
            'Pause near Dinghui Temple Lane to see the two brick pagodas.',
            [120.629561, 31.308888],
        ],
        [
            'Afternoon',
            '14:15–16:30',
            'Master of the Nets Garden',
            'End in an intimate garden of courtyards, halls and a central pond.',
            [120.62979, 31.30041],
        ],
    ],
    'map' => [
        'file' => '/assets/city-overview/suzhou/day-one-map.webp',
        'bounds' => [120.604, 31.294, 120.646, 31.33],
        'legs' => [
            [
                [120.625007, 31.325079],
                [120.627742, 31.325661],
                [120.628005, 31.322742],
            ],
            [
                [120.630848, 31.310996],
                [120.630355, 31.310808],
                [120.630832, 31.309818],
            ],
            [
                [120.629604, 31.308434],
                [120.627909, 31.308269],
                [120.628451, 31.301316],
                [120.630226, 31.301169],
            ],
        ],
        'alt' => 'Map of central Suzhou showing the Humble Administrator’s Garden, Pingjiang Road, the Twin Pagodas and Master of the Nets Garden.',
        'disclaimer' => 'The dotted line shows the order of stops. Use a map app for walking directions.',
        'credit' => ['https://www.openstreetmap.org/copyright', '© OpenStreetMap contributors'],
    ],
    'route_note' => 'This walk stays inside the old city. Reserve the morning for the larger garden and check access before adding any evening programme.',
    'route_source' => 'https://english.suzhou.gov.cn/szsenglish/lty/201911/7f48ca0c35f8494582ca05b34c8f36e8.shtml',
    'checked' => '8 December 2026',
    'taste_intro' => 'Sit down for Suzhou noodles or try a sweet pastry, then listen to Pingtan or see the fine stitching of Su embroidery.',
    'practical' => [
        'arrival' => 'Check which Suzhou railway station your train uses before arranging a transfer.',
        'transport' => 'Walk between old-city stops and take the Metro for longer journeys.',
        'planning' => 'Check garden admission and performance schedules before setting out.',
    ],
    'next' => [
        'hangzhou' => 'Hangzhou',
        'shanghai' => 'Shanghai',
        'xian' => 'Xi’an',
    ],
    'media' => [
        'hero' => '/assets/city-overview/suzhou/hero.webp',
        'humble-administrators-garden' => '/assets/city-overview/suzhou/humble-administrators-garden.webp',
        'pingjiang-road' => '/assets/city-overview/suzhou/pingjiang-road.webp',
        'master-of-the-nets-garden' => '/assets/city-overview/suzhou/master-of-nets-garden.webp',
        'food-culture' => '/assets/city-taste/suzhou/hero.webp',
        'icon-arrival' => '/assets/city-overview/icons/arrival.png',
        'icon-transport' => '/assets/city-overview/icons/transport.png',
        'icon-planning' => '/assets/city-overview/icons/planning.png',
    ],
    'guides' => [
        'humble-administrators-garden' => [
            'title' => 'Humble Administrator’s Garden',
            'copy' => ['Water links the garden’s islands, pavilions and covered walks. Give yourself time to pause at windows and doorways, where the garden is framed as a sequence of views.', 'Start early if you want a slower visit and check admission arrangements before travelling.'],
            'source' => 'https://english.suzhou.gov.cn/szsenglish/sjwhyclm/201611/0e774293426145f6b4b00d3a5717c6df.shtml',
            'credit' => $garden_credit,
        ],
        'pingjiang-road' => [
            'title' => 'Pingjiang Road',
            'copy' => ['Pingjiang Road follows a canal in the historic centre. Take time to notice the small bridges and side lanes between teahouses and food stalls.', 'The main lane can be busy. Choose a short canal-side stretch and keep residential entrances clear when stopping for photos.'],
            'source' => 'https://english.suzhou.gov.cn/szsenglish/zglswhmjlm/201611/1ebe6f6827e14a10aabd5c9109e96e26.shtml',
            'credit' => $pingjiang_credit,
        ],
        'master-of-the-nets-garden' => [
            'title' => 'Master of the Nets Garden',
            'copy' => ['This garden is smaller than the Humble Administrator’s Garden. Its rooms and covered walks lead around a pond, offering different views of the same space.', 'Allow time to look through the latticework and across the pond. Check the programme separately if you are interested in an evening visit.'],
            'source' => 'https://english.suzhou.gov.cn/szsenglish/szyllm/201611/31518b2557e840f6a173f39cff436912.shtml',
            'credit' => $nets_credit,
        ],
    ],
];
