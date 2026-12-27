<?php
if (!defined('ABSPATH')) { exit; }

$directory = __DIR__ . '/longji-rice-terraces';
$places = require $directory . '/locations.php';
$centre = ['name' => 'Guilin City Centre', 'label' => 'Guilin Central Square', 'kind' => 'attraction', 'lat' => 25.2777605, 'lon' => 110.2913224];
// Keep the map focused on arrival points. The city centre remains the distance reference.
$points = [];
foreach ($places as $place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = ['name' => $place['name'], 'label' => $label, 'kind' => 'entry', 'lat' => $lat, 'lon' => $lon];
}

return [
    'city' => 'Guilin', 'country' => 'China', 'region' => 'Longsheng, Guilin',
    'name' => 'Longji Rice Terraces', 'chinese_name' => '龙脊梯田',
    'attraction_type' => 'multi_area_scenic_attraction',
    'category' => 'Rice terraces and mountain villages',
    'subtitle' => 'Walk from hillside villages to fields that turn from silver to green to gold with the rice season.',
    'hero_image' => ['hero.jpg', 'Curving rice terraces filled with water on a mountainside in Longsheng', 1920, 1134],
    'facts' => [
        ['Attraction', 'Rice terraces and mountain villages'],
        ['Allow', 'A day trip or an overnight stay'],
        ['Admission', 'CNY 80 adult scenic area pass'],
    ],
    'headings' => ['overview' => 'Discover the Longji Rice Terraces', 'highlights' => 'Which Area Should You Visit?'],
    'overview' => [
        'In the mountains of Longsheng, generations of Zhuang and Yao farmers carved narrow fields into steep slopes. Small channels guide water from one level to the next, tracing curves around the hillside. In late spring, the terraces hold reflections of the sky. Green shoots fill them in summer, then the rice turns gold ahead of harvest.',
        'The terraces belong to a living farming landscape recognised by the UN Food and Agriculture Organization. In Ping’an, stone steps lead past timber houses to two hilltop viewpoints. In Jinkeng, broad slopes rise above the Red Yao village of Dazhai. Give one village most of your day and walk slowly enough to see how the houses, footpaths and fields fit together.',
    ],
    'overview_image' => ['overview.jpg', 'Flooded rice terraces reflecting pale light below a cluster of houses in Longsheng', 1280, 900],
    'overview_caption' => 'Before the rice fills in, water picks out the narrow curves of each terrace.',
    'highlights_intro' => 'Choose one main area for a day trip. The viewpoints sit on different slopes, with winding roads between the villages.',
    'highlights' => [
        [
            'name' => 'Ping’an Zhuang Village', 'chinese_name' => '平安壮寨',
            'image' => ['pingan.jpg', 'Terraces and wooden houses at Ping’an with hazy hills beyond', 960, 640],
            'description' => 'Climb through the houses to Seven Stars and the Moon, where small mounds ring a curved terrace. Follow the path towards Nine Dragons and Five Tigers for a longer view over the ridges. This is a good first stop if you want two viewpoints in one walk.',
            'admission' => 'Scenic area pass · Local shuttle costs extra',
        ],
        [
            'name' => 'Jinkeng Dazhai', 'chinese_name' => '金坑大寨',
            'image' => ['jinkeng.jpg', 'A broad view over the terraced slopes of Jinkeng in Longsheng', 960, 640],
            'description' => 'Start from Dazhai for the Thousand-Layer Terraces or stay closer to Xishan Shaoyue for sunrise. The cable car from the valley reaches Golden Buddha Peak, where you can see the terraces spread across the whole slope. Leave time for the return to the car park.',
            'admission' => 'Scenic area pass · Cable car costs extra',
        ],
        [
            'name' => 'Zhuang Village Architecture', 'chinese_name' => '壮族吊脚楼',
            'image' => ['zhuang-houses.jpg', 'Traditional timber buildings in a Zhuang village in the Longji terrace area', 960, 640],
            'description' => 'Visit Longji Ancient Zhuang Village to see how timber houses fit onto steep ground. Walk the old stone lanes between the buildings, then climb towards a terrace viewpoint. Give residents room to pass and ask before stepping inside a house.',
            'admission' => 'Ancient Zhuang Village is included in the scenic area pass',
        ],
        [
            'name' => 'Huangluo Red Yao Village', 'chinese_name' => '黄洛红瑶寨',
            'image' => ['huangluo.jpg', 'Timber houses beside the river at Huangluo Red Yao Village', 960, 640],
            'description' => 'Stop beside the river on the way to Ping’an to see Red Yao timber houses from the valley floor. Huangluo is known for its hair traditions, and a separately ticketed performance introduces them to visitors. Allow extra time if you plan to stop.',
            'admission' => 'Check performance tickets separately',
        ],
    ],
    'origin' => $centre,
    'locations' => $places,
    'shared_map' => ['regional' => true, 'points' => $points],
    'transport_note' => 'Distances are straight lines from Guilin Central Square. Allow about 2–3 hours each way by road from central Guilin, depending on the village, traffic and connections. The ancient village pin marks the village; use the Chinese address for the car park.',
    'best_time' => [
        ['Best Weather', 'September to October often offers cooler walking weather and ripening rice. Check harvest dates by village. For pools reflecting the sky, check flooding dates in late spring. Summer is greener, hotter and wetter.'],
        ['Fewest Crowds', 'Try a winter weekday outside Lunar New Year. You can still see the outline of the fields after harvest. For a quieter warm-season walk, try the Ancient Zhuang Village early.'],
        ['Peak Periods', 'Allow time for queues in early May and during the national holiday in early October. School holidays in July and August and harvest weekends also bring more visitors.'],
        ['Best Time of Day', 'Stay overnight for sunrise or early mist. On a day trip, pick a morning transfer and leave daylight for the walk back to the car park.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'low'], ['Mar', 'low'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'high'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'description' => 'October harvest-season weekends can be especially busy at Ping’an’s viewpoints and the Dazhai cable car. Lunar New Year can bring a brief rise in January or February.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '2–3 hours on site · Full day from Guilin', 'Pick one village. Do the Ping’an viewpoints or ride up to Golden Buddha Peak. Allow road time and make sure you can get back to your pickup point.'],
        ['Classic Visit', '3–5 hours on site · Full day from Guilin', 'Choose one main cluster and add a longer terrace walk and lunch. Ask the driver or guesthouse about the last ride and allow extra time on holidays.'],
        ['In-depth Visit', '2 days with an overnight stay', 'Visit Ping’an and Jinkeng over two days, with sunrise near your guesthouse. Add the Ancient Zhuang Village if you have a transfer that can stop there.'],
    ],
    'hours' => [
        'title' => 'Opening Hours', 'columns' => ['Area or service', 'Local time'],
        'rows' => [
            ['Scenic area access', 'Listed as open all day'],
            ['Jinkeng cable car', 'Usually about 08:30–17:30'],
        ],
        'notes' => [
            'Walk village paths in daylight. Gate staff, village shuttles and the Dazhai cable car keep their own hours. Confirm the last uphill and downhill rides directly. Published hours can change after heavy rain or during holidays.',
        ],
    ],
    'ticket_note' => 'One scenic area pass covers Ping’an, Jinkeng Dazhai and Longji Ancient Zhuang Village. Keep it for checks between areas. Village shuttles, parking, performances and the Dazhai cable car can cost extra.',
    'tickets' => [
        'status' => 'third_party',
        'prices' => [
            'title' => 'Scenic area pass', 'columns' => ['Ticket', 'Price'],
            'rows' => [['Standard adult', 'CNY 80'], ['Eligible concession', 'CNY 40']],
            'notes' => ['Child, student and senior concessions depend on the seller and proof of eligibility. A CNY 10 insurance and cleaning charge may still apply to visitors eligible for free entry. Confirm concessions, re-entry and ticket validity at the counter.'],
        ],
        'notes' => [
            'The main gate has a ticket counter. Bring your original passport. For peak dates, book ahead or ask the scenic area on +86 773 758 3188 about tickets for foreign visitors.',
            'Trip.com is a third-party site with English listings for admission, cable car and transfer packages. Passport acceptance and international card payment for the selected product still need confirmation.',
        ],
        'links' => [[
            'type' => 'third_party', 'label' => 'Book on Trip.com',
            'url' => 'https://www.trip.com/things-to-do/attraction/longji-rice-terraces-10558732/',
        ]],
    ],
    'tips' => [
        ['✓', 'Passport & admission', 'Carry the original passport used to book. Keep the pass handy if you visit a second village.'],
        ['↧', 'Steps & accessibility', 'Village streets include steep steps and uneven paving. The cable car cuts out one climb at Dazhai. Ask about steps and boarding access before committing to a route.'],
        ['☂', 'Rain & footwear', 'Bring shoes with grip and a light rain layer. Wait for local advice if heavy rain affects roads or paths. Stay on established trails.'],
        ['◉', 'Working fields', 'Use the public paths and viewpoints. The narrow banks belong to working farms. Ask before photographing residents up close.'],
        ['↗', 'Last ride back', 'Save your driver’s number and the Chinese name of the correct car park. If you’re staying overnight, ask about the walk or transfer to your room.'],
        ['♦', 'Food & water', 'Bring water on the longer climbs. Guesthouses and restaurants in the villages serve local dishes such as rice cooked in bamboo.'],
    ],
    'last_verified' => '2026-12-22',
    'sources' => require $directory . '/sources.php',
    'photo_credits' => require $directory . '/photo-credits.php',
];
