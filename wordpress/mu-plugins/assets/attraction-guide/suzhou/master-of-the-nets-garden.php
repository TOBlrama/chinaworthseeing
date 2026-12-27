<?php
if (!defined('ABSPATH')) { exit; }

$centre = [
    'name' => 'Suzhou City Centre', 'label' => 'Guanqian Street', 'kind' => 'entry',
    'lat' => 31.31353, 'lon' => 120.62220,
];

// Amap's south gate coordinates converted from GCJ-02 to WGS84.
$entrance = ['South entrance on Kuojiatou Lane', 31.299913, 120.629999];

return [
    'city' => 'Suzhou',
    'country' => 'China',
    'name' => 'Master of the Nets Garden',
    'chinese_name' => '网师园',
    'category' => 'Classical garden · Ticketed attraction',
    'subtitle' => 'Follow covered walks to a pond framed by pavilions and lattice windows.',
    'hero_image' => ['hero.jpg', 'A tiled pavilion, pale limestone and trees reflected in the Master of the Nets Garden pond', 1920, 927],
    'facts' => [
        ['Attraction', 'UNESCO-listed classical garden'],
        ['Allow', '60–90 minutes for a classic visit'],
        ['Admission', 'CNY 30–40 for daytime entry'],
    ],
    'headings' => [
        'overview' => 'Discover the Master of the Nets Garden',
        'highlights' => 'What to See Inside',
    ],
    'overview' => [
        'A narrow lane in Suzhou’s old town leads into a sequence of courtyards, reception rooms and covered walks. The Master of the Nets Garden began as a scholar’s retreat in the twelfth century. Its present layout owes much to an eighteenth-century rebuilding. Today it is part of UNESCO’s Classical Gardens of Suzhou World Heritage Site.',
        'The central pond comes into view gradually through windows and beneath tiled roofs. Walk around it slowly and watch how rocks, trees and reflections fill each opening differently. The old residence to the east has a more formal rhythm, while the tucked-away Late Spring Studio feels like a garden within the garden. Even on a short visit, the close spacing makes it easy to see how the designers used buildings and water to give a small site a surprising sense of depth.',
    ],
    'overview_image' => ['overview.jpg', 'Pale limestone, trees and a tiled garden hall grouped beside the central pond', 1200, 798],
    'overview_caption' => 'Eaves, trees and limestone rocks frame the pond from the surrounding walks.',
    'highlights' => require __DIR__ . '/master-of-the-nets-garden/highlights.php',
    'origin' => $centre,
    'locations' => [
        'south-entrance' => [
            'name' => 'Master of the Nets Garden',
            'pin' => $entrance,
            'address' => '11 Kuojiatou Lane, off Daichengqiao Road, Gusu District, Suzhou, Jiangsu 215006, China',
            'chinese_address' => '江苏省苏州市姑苏区阔家头巷11号 网师园南门',
            'transport' => [
                ['Metro Line 4', 'Use Exit 1 at Sanyuanfang (三元坊). Walk east along Shiquan Street, turn south onto Daichengqiao Road and then left into Kuojiatou Lane. Allow about 15 minutes on foot.'],
                ['From Suzhou Railway Station', 'Take Line 4 towards Tongli to Sanyuanfang. Suzhou North Railway Station is a separate station.'],
                ['Taxi and ride-hailing', 'Show the Chinese address for the south entrance. The last stretch is along a narrow lane off Daichengqiao Road.'],
            ],
        ],
    ],
    'shared_map' => [
        'regional' => true,
        'padding_y' => 86,
        'compact_padding_y' => 110,
        'points' => [
            ['name' => 'Guanqian Street', 'label' => 'City centre'] + $centre,
            ['name' => 'Garden entrance', 'label' => 'South gate', 'kind' => 'attraction', 'lat' => $entrance[1], 'lon' => $entrance[2]],
            ['name' => 'Sanyuanfang', 'label' => 'Metro Line 4', 'kind' => 'station', 'lat' => 31.30001, 'lon' => 120.61959],
        ],
    ],
    'best_time' => [
        ['Best Weather', 'Spring and autumn are generally comfortable for a garden walk. Look for magnolias in March and autumn colour in late November or early December. June can be rainy, midsummer is hot and humid, and winter is chilly.'],
        ['Fewest Crowds', 'Try a weekday in January outside Lunar New Year. A rainy June morning can also be quieter if you are comfortable walking on damp stone.'],
        ['Peak Periods', 'Expect more visitors around Lunar New Year, the Labour Day break and National Day Golden Week. The garden’s magnolia flowering and late-autumn colour can make even a weekday busy.'],
        ['Best Time of Day', 'Arrive near opening if you want room in the covered walks and soft light by the pond. For an evening performance, plan around a separate Night Garden time slot when the programme is running.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'high'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'low'], ['Jul', 'moderate'], ['Aug', 'moderate'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'moderate'],
        ],
        'note' => 'Estimated seasonal daytime crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '40–60 minutes', 'Walk through the main residence and circle the central pond.'],
        ['Classic Visit', '60–90 minutes', 'Add the Late Spring Studio and stop at several windows and pavilions for different views across the pond.'],
        ['In-depth Visit', '1½–2 hours', 'Revisit the pond from both banks and allow time for the quieter courtyards, inscriptions and carved details.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Season or session', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['Day garden · Mar–Oct', '07:30', '17:00', '17:30'],
            ['Day garden · Nov–Feb', '07:30', '16:30', '17:00'],
            ['Night Garden · 2026 Sun–Thu, except public holidays', '18:25', '20:55', '21:40'],
            ['Night Garden · 2026 Fri–Sat and public holidays', '18:25', '21:35', '22:20'],
        ],
        'notes' => [
            'The daytime garden normally opens daily. The Gardens Bureau lists a later 18:00 close during the Qingming, Labour Day, Mid-Autumn and National Day breaks. Check the garden’s notice for the day and follow the entry time on your booking.',
            'Night Garden is seasonal, usually from mid-March to mid-November. The evening rows show the published 2026 schedule for reference. The 2027 dates and times have yet to be confirmed. Check the programme before planning an evening visit.',
        ],
    ],
    'tickets' => [
        'status' => 'third_party',
        'prices' => [
            'title' => 'Daytime Garden Admission',
            'columns' => ['Ticket', 'Season or eligibility', 'Price'],
            'rows' => [
                ['Standard adult', 'Apr–May and Jul–Oct', 'CNY 40'],
                ['Standard adult', 'Jan–Mar, Jun and Nov–Dec', 'CNY 30'],
                ['Concession', 'Eligible children, students and older visitors', 'CNY 15–20'],
            ],
            'notes' => [
                'The official day-ticket terms list free admission for children aged 6 or under or 1.4 m or shorter. Ask the ticket office which documents it accepts for other concessions.',
                'Night Garden is a separate timed performance ticket. For the 2026 programme, the city listed CNY 120 and sold tickets only through the official 苏州园林旅游 WeChat account. Check there for the next season’s price and reservations. International checkout for the evening programme is unconfirmed.',
            ],
        ],
        'notes' => [
            'The official Jun Dao Suzhou day-ticket page is in Chinese and lists online booking up to seven days ahead. Its standard adult ticket uses a booking QR code and asks for a mobile number. Support for overseas phone numbers and payment cards is unconfirmed.',
            'On Trip.com, an English-language third-party site, the daytime adult ticket for non-mainland Chinese residents is listed for ages 18–59. Check the separate concession option if it applies to you. Guided tours are sold separately. Bring your original passport and booking confirmation.',
            'Ask the staffed ticket window about same-day availability. For garden enquiries, call +86 512 6529 3190.',
        ],
        'links' => [
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/master-of-nets-garden-10558597/'],
        ],
    ],
    'tips' => [
        ['✓', 'Passport and confirmation', 'Keep your original passport and ticket confirmation handy. Bring supporting documents if using a concession.'],
        ['↗', 'Steps and thresholds', 'Expect stone thresholds, narrow passages and steps on some routes. Ask staff about suitable alternatives if you need to avoid steps.'],
        ['☀', 'Shoes and weather', 'Wear shoes with grip on the stone paving, especially after rain. Bring water in summer and keep an eye on children near the pond.'],
        ['◎', 'Photography', 'Use the doorways and lattice windows to frame views. Step aside after taking a photo so others can pass along the covered walks.'],
    ],
    'last_verified' => '2026-12-24',
    'sources' => require __DIR__ . '/master-of-the-nets-garden/sources.php',
    'photo_credits' => require __DIR__ . '/master-of-the-nets-garden/photo-credits.php',
];
