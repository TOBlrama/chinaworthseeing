<?php
if (!defined('ABSPATH')) { exit; }

// WGS84. These are landmarks along a public walk, with no single entrance.
$centre = [
    'name' => 'Shanghai City Centre', 'label' => 'People’s Square', 'kind' => 'entry',
    'lat' => 31.23108, 'lon' => 121.47040,
];
$locations = [
    'chen-yi-square' => [
        'name' => 'Chen Yi Square',
        'pin' => ['East end of Nanjing Road', 31.24103, 121.48596],
        'address' => 'Chen Yi Square, East Nanjing Road at Zhongshan East 1st Road, Huangpu District, Shanghai, China',
        'chinese_address' => '上海市黄浦区中山东一路南京东路口 外滩陈毅广场',
        'transport' => [
            ['Public transport', 'Take Metro Line 2 or 10 to East Nanjing Road (南京东路). Walk east along the pedestrian street past the Peace Hotel to the river. Allow about 10 minutes from the station.'],
            ['On foot', 'From People’s Square, follow East Nanjing Road all the way to the Bund. Meet by the statue of Chen Yi on the river side of the road.'],
        ],
    ],
    'waibaidu-bridge' => [
        'name' => 'Waibaidu Bridge',
        'pin' => ['Northern end of the Bund', 31.24531, 121.48574],
        'address' => 'Waibaidu Bridge over Suzhou Creek, north end of Zhongshan East 1st Road, Huangpu District, Shanghai, China',
        'chinese_address' => '上海市黄浦区中山东一路北端 外白渡桥南堍（近黄浦公园）',
        'transport' => [
            ['Public transport', 'Take Metro Line 2 or 10 to East Nanjing Road (南京东路). Walk east to Chen Yi Square, then turn left and follow Zhongshan East 1st Road north past Huangpu Park to the bridge.'],
            ['Walking route', 'Start on the south bank of Suzhou Creek for a southbound walk along the Bund. Keep the Huangpu River on your left.'],
        ],
    ],
];
$points = [$centre];
foreach ($locations as $place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = ['name' => $place['name'], 'kind' => 'attraction', 'label' => $label, 'lat' => $lat, 'lon' => $lon];
}
$points[] = ['name' => 'East Nanjing Road (南京东路站)', 'label' => 'Metro · Lines 2 and 10', 'kind' => 'station', 'lat' => 31.23912, 'lon' => 121.47923];
$points[] = ['name' => 'Customs House (海关大楼)', 'label' => 'Clock tower', 'kind' => 'attraction', 'lat' => 31.23864, 'lon' => 121.48564];

return [
    'city' => 'Shanghai',
    'country' => 'China',
    'name' => 'The Bund',
    'chinese_name' => '外滩',
    'category' => 'Open public attraction',
    'subtitle' => 'Walk between the stone façades of old Shanghai and the glass towers across the Huangpu River.',
    'hero_image' => ['hero.jpg', 'The illuminated Customs House and neighbouring buildings reflected in the Huangpu River at night', 1920, 1280],
    'facts' => [
        ['Attraction', 'Historic riverfront promenade'],
        ['Allow', '1–2 hours for a classic walk'],
        ['Admission', 'Free · No reservation required'],
    ],
    'headings' => ['overview' => 'Discover the Bund'],
    'overview' => [
        'Stand at the water’s edge and watch a barge pass beneath the towers of Pudong. Turn around and you can read an earlier chapter of Shanghai’s trading history in a row of stone buildings. When the city opened to international trade in the nineteenth century, banks, shipping firms and trading houses set up offices here on the west bank of the Huangpu.',
        'Today the river still sets the pace. Early walkers have room to linger at the railings, while evening brings families and photographers out to catch the lights. Follow the bend in the river north to Waibaidu Bridge, where the narrower waters of Suzhou Creek join the Huangpu.',
    ],
    'overview_image' => ['overview.jpg', 'The curving Bund waterfront across the Huangpu River, seen from Shanghai Tower', 1152, 768],
    'overview_caption' => 'Seen from Pudong, the Bund traces the curve of the west bank.',
    'highlights' => [
        [
            'name' => 'Riverside Promenade', 'chinese_name' => '外滩滨江步道',
            'image' => ['promenade.jpg', 'The broad riverside walk with railings and historic buildings along the Bund', 960, 577],
            'description' => 'Start near East Yan’an Road and walk north with the river on your right. The raised walkway gives you enough distance to see the rooflines across the road, from small cupolas to the broad dome of the former HSBC Building.',
        ],
        [
            'name' => 'Customs House', 'chinese_name' => '海关大楼',
            'image' => ['customs-house.jpg', 'The domed former HSBC Building beside the Customs House clock tower', 960, 640],
            'description' => 'Look for the tall clock tower at No. 13 and the columns of the former bank next door at No. 12. From the promenade you can frame the two buildings together without stepping into the road.',
        ],
        [
            'name' => 'Peace Hotel', 'chinese_name' => '和平饭店',
            'image' => ['peace-hotel.jpg', 'The green pyramidal roof of the Peace Hotel beside the Bank of China Building at night', 960, 600],
            'description' => 'A green copper pyramid marks the corner where East Nanjing Road meets the Bund. Walk to Chen Yi Square for a clear view of the roof above the trees, then look back down the busy shopping street.',
        ],
        [
            'name' => 'Lujiazui Skyline', 'chinese_name' => '陆家嘴天际线',
            'image' => ['lujiazui.jpg', 'The Oriental Pearl Tower and Shanghai Tower across the Huangpu River in Lujiazui', 960, 640],
            'description' => 'Face east across the river to pick out the spheres of the Oriental Pearl Tower and the twisting outline of Shanghai Tower. Walk a little farther along the railing to see the space between the towers change.',
        ],
        [
            'name' => 'Waibaidu Bridge', 'chinese_name' => '外白渡桥',
            'image' => ['waibaidu-bridge.jpg', 'Steel trusses of Waibaidu Bridge spanning Suzhou Creek at dusk', 960, 640],
            'description' => 'At the northern end of the walk, follow the steel lattice of Garden Bridge, as it is also known, across Suzhou Creek. Look upstream for a quieter stretch of water, then back towards the wide Huangpu.',
        ],
        [
            'name' => 'The Bund After Dark', 'chinese_name' => '外滩夜景',
            'image' => ['evening.jpg', 'Evening visitors along the curved promenade below the lit façades of the Bund', 960, 640],
            'description' => 'Return along the waterfront as the daylight fades. From the bend in the promenade you can see the warm lights along the old bank buildings and the reflections breaking up in the wake of passing boats.',
        ],
    ],
    'origin' => $centre,
    'locations' => $locations,
    'shared_map' => ['regional' => true, 'points' => $points],
    'best_time' => [
        ['Best Weather', 'April–May and October–November are comfortable for walking. Persistent rain is common from mid-June to early July. Summer is hot and humid, and winter winds can feel sharp by the water.'],
        ['Fewest Crowds', 'Try an early weekday morning in winter, outside the New Year holidays. Even on a busy day, the railings tend to be quieter before breakfast.'],
        ['Peak Periods', 'Expect crowds on weekend evenings, at Chinese New Year, over the Labour Day holiday, during the July–August school break and in National Day Golden Week in early October.'],
        ['Best Time of Day', 'Come before sunset to see the stonework in daylight and stay through twilight for the skyline. For a quieter walk and light on the historic façades, choose the morning.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '30–45 minutes', 'Start at Chen Yi Square, take in the skyline and walk south to the Customs House.'],
        ['Classic Visit', '1–2 hours', 'Walk the 1.5 km from East Yan’an Road to Waibaidu Bridge, stopping for the clock tower, Peace Hotel and river views.'],
        ['In-depth Visit', '2–3 hours', 'Walk the full waterfront, explore the mouth of Suzhou Creek and retrace your favourite stretch at twilight.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Area', 'Access'],
        'rows' => [
            ['Public promenade', 'Normally open 24 hours daily. There is no last admission.'],
            ['Waterfront lighting', 'Lighting hours vary by season and event. You can walk here even when the lights are off.'],
            ['Buildings & boats', 'Individual venues and river services keep their own schedules.'],
        ],
        'notes' => ['Holiday crowds and special events can bring temporary walking routes and Metro closures. Check local notices before setting out.'],
    ],
    'tickets' => [
        'status' => 'free_open',
        'notes' => [
            'You can join the public promenade anywhere along the route. No ticket or passport booking is needed for the walk.',
            'Huangpu River cruises require a separate ticket. Check the departure pier and sailing time with the operator. Access to historic buildings depends on the venue.',
        ],
    ],
    'tips' => [
        ['↗', 'Walking distance', 'Allow for the walk back to the Metro as well as the 1.5 km waterfront. Chen Yi Square is a convenient place to shorten the route.'],
        ['☀', 'Weather & clothing', 'Bring water and sun protection in summer. In winter, pack an extra layer for the wind along the exposed riverfront.'],
        ['◉', 'Photography', 'For a wider view, move away from the steps at Chen Yi Square. Keep the path clear while you wait for a boat to cross the frame.'],
        ['↧', 'Crossing the river', 'For a daytime crossing to Pudong, look for the Dongjin pedestrian ferry at East Jinling Road. Check the last sailing before planning your return.'],
        ['ℹ', 'Visitor facilities', 'Look for public toilets along the promenade or in the shopping centres on East Nanjing Road.'],
        ['✓', 'Getting back', 'On major holidays, trains may skip East Nanjing Road. Check station notices and allow time to walk west towards People’s Square.'],
    ],
    'last_verified' => '2026-12-15',
    'sources' => require __DIR__ . '/the-bund/sources.php',
    'photo_credits' => require __DIR__ . '/the-bund/photo-credits.php',
];
