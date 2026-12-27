<?php
if (!defined('ABSPATH')) { exit; }

$locations = require __DIR__ . '/west-lake/locations.php';
$points = [];
foreach ($locations as $place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = ['name' => $place['name'], 'label' => $label, 'kind' => 'attraction', 'lat' => $lat, 'lon' => $lon];
}

$points[] = [
    'name' => 'Longxiangqiao (龙翔桥站)', 'label' => 'Metro · Line 1', 'kind' => 'station',
    'lat' => 30.25694, 'lon' => 120.15951,
];

return [
    'city' => 'Hangzhou',
    'country' => 'China',
    'name' => 'West Lake',
    'chinese_name' => '西湖',
    'category' => 'Open public attraction',
    'subtitle' => 'Follow willow-lined causeways from Hangzhou’s waterfront to lotus gardens, stone bridges and a pagoda above the lake.',
    'hero_image' => ['hero.jpg', 'A willow frames Leifeng Pagoda and the wooded south shore of West Lake', 2240, 1260],
    'facts' => [
        ['Attraction', 'UNESCO cultural landscape'],
        ['Allow', 'Half a day for a classic walk'],
        ['Admission', 'Public lakeside free · No reservation'],
    ],
    'headings' => ['overview' => 'Discover West Lake'],
    'overview' => [
        'On West Lake’s eastern shore, Hangzhou’s busy streets give way to willows and open water. Follow the bank north and you’ll see how bridges, planted causeways and islands turn one lake into a series of smaller views. Generations of poets and painters celebrated these scenes, and the composition influenced gardens elsewhere in China and across East Asia. UNESCO inscribed the cultural landscape in 2011.',
        'Start at Broken Bridge to watch the city recede as you cross Bai Causeway. In summer, take a detour to the lotus ponds at Quyuan Garden. For a different view of the same landscape, ride a boat to Xiaoyingzhou Island or look back across the water from the south shore as Leifeng Pagoda comes into silhouette.',
    ],
    'overview_image' => ['overview.jpg', 'Bai Causeway and Broken Bridge beneath Baoshi Hill and Baochu Pagoda', 1280, 720],
    'overview_caption' => 'Bai Causeway separates the open lake from the waters below Baoshi Hill.',
    'highlights' => [
        [
            'name' => 'Broken Bridge & Bai Causeway', 'chinese_name' => '断桥与白堤',
            'image' => ['broken.jpg', 'Visitors on the stone arch of Broken Bridge above West Lake', 960, 640],
            'description' => 'Start at the northeastern end of the lake and cross the bridge associated with the Legend of the White Snake. Continue west along Bai Causeway towards Gushan for a view back towards Hangzhou. In spring, peach blossoms alternate with fresh green willows.',
        ],
        [
            'name' => 'Su Causeway', 'chinese_name' => '苏堤',
            'image' => ['su.jpg', 'Pedestrians walking Su Causeway between rows of trees at West Lake', 960, 720],
            'description' => 'Walk this 2.8 km crossing between the northwest and southwest shores. Six arched bridges interrupt the tree-lined path, giving you changing views across the water. Join from the north near Quyuan Garden, or start from the south by Flower Harbor.',
        ],
        [
            'name' => 'Quyuan Garden', 'chinese_name' => '曲院风荷',
            'image' => ['quyuan.jpg', 'A stone bridge beside a lotus pond in Quyuan Garden on West Lake', 960, 720],
            'description' => 'Duck into the ponds and paths near the northern end of Su Causeway. From the bridges you can look out over broad patches of lotus leaves. Visit on a summer morning for flowers and a cooler walk through the gardens.',
        ],
        [
            'name' => 'Three Pools Mirroring the Moon', 'chinese_name' => '三潭印月',
            'image' => ['pools.jpg', 'Small stone pagodas in West Lake seen from Xiaoyingzhou Island', 960, 638],
            'description' => 'Take a boat to Xiaoyingzhou and walk through its interior ponds to the southern edge. Look out for three small stone pagodas in the water, the scene pictured on the one-yuan banknote. Choose a boat ticket that includes island landing.',
            'admission' => 'Separate boat ticket with island admission.',
        ],
        [
            'name' => 'Leifeng Pagoda', 'chinese_name' => '雷峰塔',
            'image' => ['pagoda.jpg', 'Leifeng Pagoda above its stone terrace on the south shore of West Lake', 960, 720],
            'description' => 'Start with the old brick foundations below the rebuilt tower, then go up for a wide view of the lake and the hills. The tower stands above the south shore opposite Jingci Temple. Leave time to reach the entrance before last admission.',
            'admission' => 'Separate admission ticket.',
        ],
        [
            'name' => 'Changqiao Park', 'chinese_name' => '长桥公园',
            'image' => ['changqiao.jpg', 'Leifeng Pagoda above wooded hills across West Lake, seen from Changqiao Park', 960, 640],
            'description' => 'Pause here on the south-shore walk for a view of Leifeng Pagoda across the bay. The shoreline gives you room to compose the tower with water, trees and the hills behind it. Come before sunset if you want time to find a clear spot.',
        ],
    ],
    'locations' => $locations,
    'shared_map' => ['regional' => true, 'compact_padding_y' => 80, 'points' => $points],
    'best_time' => [
        ['Best Weather', 'Late March–April and October–November usually offer mild walking weather. Peach blossoms colour Bai Causeway in spring. Summer brings heat, humidity and lotus flowers, especially in late July and early August. Rain is more frequent in early summer, and winter can feel cold by the water.'],
        ['Fewest Crowds', 'Choose a weekday morning in December or January outside public holidays, or try the south end of Su Causeway before breakfast.'],
        ['Peak Periods', 'Expect queues for boats and busy paths around Broken Bridge on spring flower weekends, during the Labour Day holiday, in the summer school break and in National Day Golden Week. Chinese New Year can fall in January or February and brings a winter surge.'],
        ['Best Time of Day', 'Walk the causeways early for more space. Choose late afternoon for views from Changqiao Park, and check the last admission if you plan to go inside Leifeng Pagoda.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '1–2 hours', 'Start at Hubin, walk north to Broken Bridge and follow Bai Causeway towards Gushan.'],
        ['Classic Visit', '3–4 hours', 'Walk from Broken Bridge to Gushan and Quyuan Garden, then cross Su Causeway to the south shore. Allow time to stop on the bridges and in the gardens.'],
        ['In-depth Visit', '6–8 hours', 'Combine a north-shore walk with an island-landing boat, time at Leifeng Pagoda and a late-afternoon stop at Changqiao Park. Confirm your return pier before boarding.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Area', 'Access'],
        'rows' => [
            ['Public shore & causeways', 'The main public paths are normally open around the clock. There is no general last admission.'],
            ['Leifeng Pagoda', 'Opens at 08:00. 1 Nov–15 Mar: last admission 17:00, closes 17:30. 16 Mar–30 Apr: last admission 18:30, closes 19:00. 1 May–31 Oct: last admission 19:30, closes 20:00.'],
            ['Island-landing boats', 'Published ticket sales start at 08:00. They end at 16:00 (16 Nov–15 Feb), 16:30 (16 Feb–31 Mar and 1 Sep–15 Nov) or 17:00 (1 Apr–31 Aug).'],
        ],
        'notes' => ['Boat ticket office hours and departure times can differ. Confirm the last boat to and from the island at the pier. Weather and holiday arrangements can alter service.'],
    ],
    'tickets' => [
        'status' => 'free_open',
        'notes' => ['Walk the public lakefront and causeways without a ticket or reservation. Leifeng Pagoda and boats are separately priced.'],
    ],
    'tips' => [
        ['↗', 'Walking distance', 'Choose a section to walk. Even Su Causeway alone is 2.8 km, and the bridge ramps add effort.'],
        ['☀', 'Weather & clothing', 'Bring water and sun protection in summer. Wear shoes with grip on wet stone bridges.'],
        ['↧', 'Boat boarding', 'Ask what steps or gaps to expect at boarding if mobility is a concern. Keep your ticket and confirm which shore pier you can return to.'],
        ['✓', 'Identification', 'Carry your physical passport if you plan to buy a paid attraction ticket and use the same ID if a booking asks for it.'],
        ['◉', 'Photography', 'For a shore-level view of Leifeng Pagoda, stand back from the water at Changqiao Park and leave space for people on the path.'],
        ['ℹ', 'Weekends & holidays', 'Check local transport notices. Metro and walking are useful for the east shore when lake roads are busy.'],
    ],
    'last_verified' => '2026-12-22',
    'sources' => require __DIR__ . '/west-lake/sources.php',
    'photo_credits' => require __DIR__ . '/west-lake/photo-credits.php',
];
