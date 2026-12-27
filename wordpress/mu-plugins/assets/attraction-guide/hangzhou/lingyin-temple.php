<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 pins. The primary arrival is the bus terminus by the scenic area approach.
$centre = [
    'name' => 'Hangzhou City Centre', 'label' => 'Wulin Square', 'kind' => 'entry',
    'lat' => 30.27337, 'lon' => 120.15857,
];
$arrival = [
    'name' => 'Lingyin Temple',
    'pin' => ['Lingyin Bus Terminus · Scenic area approach', 30.24456, 120.10337],
    'address' => 'Lingyin Temple, 1 Fayun Lane off Lingyin Road, Xihu District, Hangzhou, Zhejiang, China',
    'chinese_address' => '浙江省杭州市西湖区灵隐路法云弄1号 灵隐寺（从灵隐飞来峰景区入口入园）',
    'transport' => [
        ['Metro and bus', 'Take Metro Line 3 or 10 to Huanglong Sports Center (黄龙体育中心). Leave by Exit C and take bus 278M from Huanglong Sports Center West (黄龙体育中心西) towards Lingyin.'],
        ['From Hangzhou Railway Station', 'From Chengzhan (城站), take bus 7 to Lingyin Bus Terminus (灵隐公交总站). This route starts near Hangzhou Railway Station. From Hangzhou East, use the metro and transfer to a Lingyin bus.'],
        ['Visitor entrance', 'From the bus terminus, follow signs for Lingyin Feilai Peak (灵隐飞来峰) and the outdoor reservation checkpoint near Shengjing Plaza (生境广场). Have your original passport and confirmation ready before continuing towards the temple.'],
        ['Taxi and ride-hailing', 'Traffic controls can require a bus transfer from Xixi Road No. 608 or Xiaoyawu. Check the day’s access rules before requesting a drop-off at the scenic area.'],
    ],
];
$points = [
    ['name' => 'Wulin Square', 'label' => 'City centre'] + $centre,
    ['name' => 'Lingyin Bus Terminus', 'label' => 'Visitor arrival', 'kind' => 'entry', 'lat' => $arrival['pin'][1], 'lon' => $arrival['pin'][2]],
    ['name' => 'Lingyin Temple', 'label' => 'Temple halls', 'kind' => 'attraction', 'lat' => 30.24280, 'lon' => 120.09680],
    ['name' => 'Huanglong Sports Center', 'label' => 'Metro 3 / 10 · Bus transfer', 'kind' => 'station', 'lat' => 30.27043, 'lon' => 120.12514],
];

return [
    'city' => 'Hangzhou',
    'country' => 'China',
    'name' => 'Lingyin Temple',
    'chinese_name' => '灵隐寺',
    'category' => 'Buddhist temple · Timed admission',
    'subtitle' => 'Follow a wooded valley from centuries-old cliff carvings to the courtyards of a working Buddhist monastery.',
    'hero_image' => ['hero.jpg', 'Stone steps lead to the red and yellow Medicine Buddha Hall at Lingyin Temple', 1800, 1200],
    'facts' => [
        ['Attraction', 'Buddhist temple & rock carvings'],
        ['Allow', '2–3 hours on site'],
        ['Admission', 'Free · Advance reservation required'],
    ],
    'headings' => ['overview' => 'Discover Lingyin Temple'],
    'overview' => [
        'West of Hangzhou’s lakeshore, a wooded valley holds one of the city’s oldest Buddhist monasteries. Tradition dates Lingyin’s founding to the fourth century and credits an Indian monk named Huili. The temple was rebuilt and enlarged many times. Its oldest surviving stone pagodas and scripture pillars belong to a much earlier chapter than the halls visitors see today.',
        'Start across the stream at Feilai Peak, where Buddhist figures look out from limestone niches. Then follow the temple’s central axis uphill, from its yellow entrance hall to the great Buddha in the Mahavira Hall. The sound of worship in the courtyards and the quieter paths towards Yongfu Temple give very different impressions of the same valley.',
    ],
    'overview_image' => ['overview.jpg', 'Yellow entry wall with black calligraphy under trees at Lingyin in Hangzhou', 1200, 800],
    'overview_caption' => 'Temple buildings and cliff carvings share the same wooded valley west of West Lake.',
    'highlights' => require __DIR__ . '/lingyin-temple/highlights.php',
    'origin' => $centre,
    'locations' => ['lingyin' => $arrival],
    'shared_map' => ['regional' => true, 'compact_padding_y' => 138, 'points' => $points],
    'best_time' => [
        ['Best Weather', 'Spring and autumn are comfortable for the outdoor paths. Late October and November bring autumn colour to the valley. Summer is humid with frequent rain in early summer. In winter, the shaded paths can feel cold and damp.'],
        ['Fewest Crowds', 'Try an early weekday in the cooler months, outside New Year holidays and major temple events. Reserve the morning slot and start at Feilai Peak.'],
        ['Peak Periods', 'Plan ahead for Lunar New Year and temple ceremonies, the Labour Day break, summer school holidays and National Day Golden Week. Spring and autumn weekends can fill quickly.'],
        ['Best Time of Day', 'Start near opening for room to stop at the carvings and time to add an uphill detour. On warm days, the morning slot also avoids the afternoon heat.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'moderate'], ['Feb', 'high'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'low'], ['Jul', 'moderate'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'moderate'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '1½–2 hours', 'See the streamside carvings and walk through the main lower courtyards to the Mahavira Hall.'],
        ['Classic Visit', '2–3 hours', 'Make time for the grottoes, the central temple halls and the stone pagodas along the way.'],
        ['In-depth Visit', '3–4 hours', 'Add the wooded uphill walk to Yongfu Temple. Consider Taoguang Temple if the paths are open and you have time for more steps.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Area', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['Feilai Peak scenic area', '07:30', '17:00', '17:30'],
            ['Lingyin Temple', '07:30', '17:30', '18:00'],
        ],
        'notes' => [
            'Allow time for the outer scenic-area check before 17:00 and follow the entry window on your reservation. These are regular hours. Check temple notices for Lunar New Year and special services, and confirm access to the uphill temples on the day.',
        ],
    ],
    'tickets' => [
        'status' => 'free_reserved',
        'prices' => [
            'title' => 'Admission',
            'columns' => ['Covered by one reservation', 'Price'],
            'rows' => [
                ['Feilai Peak & Lingyin Temple', 'Free'],
                ['Yongfu & Taoguang temples', 'Free'],
            ],
        ],
        'notes' => [
            'In WeChat or Alipay, search for 杭州灵隐飞来峰 (Hangzhou Lingyin Feilai Peak). Choose a date and a morning (07:30–12:00) or afternoon (12:00–17:00) slot. Follow the entry window in your confirmation.',
            'New slots open at 08:00 Hangzhou time seven days before the visit. Reserve at least one day ahead.',
            'The official rules accept foreign passports. Use the name and number on your passport, then bring that original passport and your confirmation to the scenic-area checkpoint. The official notice lists exemptions including visitors aged 70 and over. Call +86 571 8796 9691 to confirm which documents apply to your case.',
            'If your slot is full, use the waitlist in the same mini-program by 20:00 on the day before your visit. Travel after you receive confirmation. General same-day and walk-up registration are unavailable.',
        ],
    ],
    'tips' => [
        ['✓', 'Original passport', 'Keep the original document used for the booking and the mini-program confirmation handy at the outer checkpoint.'],
        ['↗', 'Steps and paths', 'Expect thresholds and stone stairs between halls. Yongfu and Taoguang add uphill stretches. Allow more time after rain.'],
        ['☀', 'Weather and footwear', 'Wear shoes with grip for damp limestone and steps, and bring a light layer for shade in the valley.'],
        ['◉', 'Temple etiquette', 'Keep your voice low in the halls and follow posted photography rules. Give worshippers space at the entrances and altars.'],
        ['ℹ', 'Incense', 'The temple provides three sticks of incense. Use the designated places and leave personal incense or candles outside.'],
        ['↧', 'Visitor services', 'The Feilai Peak visitor service centres provide luggage storage, visitor assistance and lost-and-found services.'],
    ],
    'last_verified' => '2026-12-22',
    'sources' => require __DIR__ . '/lingyin-temple/sources.php',
    'photo_credits' => require __DIR__ . '/lingyin-temple/photo-credits.php',
];
