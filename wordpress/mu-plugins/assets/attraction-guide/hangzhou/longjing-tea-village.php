<?php
if (!defined('ABSPATH')) { exit; }

$locations = [
    'longjing-village' => [
        'name' => 'Longjing Tea Village',
        'pin' => ['Longjing Village bus stop', 30.220442, 120.101838],
        'address' => 'Longjing Village bus stop, Longjing Road, Xihu District, Hangzhou, Zhejiang',
        'chinese_address' => '浙江省杭州市西湖区龙井路龙井村公交站',
        'transport' => [
            ['Public Transport', 'From Yuewang Road (岳王路), take bus 27B when it is running and get off at Longjing Village (龙井村). On regular bus 27, get off at Longjing Teahouse (龙井茶室) and walk about 1 km to the village. Check the route and return departure before setting off.'],
            ['Taxi', 'Show the driver the village bus stop address. Ask to be dropped on the public road near the stop. Scenic-area traffic controls can change drop-off points on busy days.'],
        ],
    ],
    'tea-museum' => [
        'name' => 'China National Tea Museum',
        'pin' => ['Longjing Branch · Bus terminus', 30.222368, 120.109512],
        'address' => 'China National Tea Museum, Longjing Branch, 268 Wengjiashan, Xihu District, Hangzhou, Zhejiang',
        'chinese_address' => '浙江省杭州市西湖区翁家山268号中国茶叶博物馆龙井馆区',
        'transport' => [
            ['Public Transport', 'Take regular bus 27 towards Tea Museum Longjing Terminus (茶博龙井总站) and get off at the last stop. Follow signs to the Longjing Branch (龙井馆区). The Shuangfeng Branch at 88 Longjing Road is a separate site.'],
        ],
    ],
];

$points = [];
foreach ($locations as $place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = ['name' => $place['name'], 'label' => $label, 'kind' => 'attraction', 'lat' => $lat, 'lon' => $lon];
}
$points[] = [
    'name' => 'Longjing Teahouse stop', 'label' => 'Bus 27 · 龙井茶室', 'kind' => 'station',
    'lat' => 30.223622, 'lon' => 120.107061,
];

return [
    'city' => 'Hangzhou',
    'country' => 'China',
    'name' => 'Longjing Tea Village',
    'chinese_name' => '龙井村',
    'category' => 'Open public attraction',
    'subtitle' => 'Follow lanes between hillside tea gardens and linger over a glass of Hangzhou’s Dragon Well green tea.',
    'hero_image' => ['hero.jpg', 'White houses in Longjing Village between green tea terraces and wooded hills', 2240, 1493],
    'facts' => [
        ['Attraction', 'Working tea village'],
        ['Allow', '2–3 hours for a classic visit'],
        ['Admission', 'Public lanes free · No reservation'],
    ],
    'headings' => ['overview' => 'Discover Longjing Tea Village'],
    'overview' => [
        'In the hills southwest of West Lake, the houses of Longjing Village sit below terraces of neatly clipped tea bushes. Tea has been grown here for centuries, and the village takes its name from Longjing, or Dragon Well, a spring in the surrounding hills. The local green tea is pan-fired to give the leaves their flat shape and gently toasted aroma.',
        'Start with a walk through the village lanes, where gaps between the houses open onto the tea slopes. In spring, you may see pickers at work on the terraces. Stop for a glass of tea and watch the leaves unfurl. If you have another hour, the nearby Longjing branch of the China National Tea Museum traces how tea travelled from China and took on different rituals around the world.',
    ],
    'overview_image' => ['overview.jpg', 'A hillside path between a bamboo grove and tea bushes near Dragon Well', 500, 375],
    'overview_caption' => 'Bamboo and tea bushes meet on the slopes near Dragon Well.',
    'highlights' => [
        [
            'name' => 'Longjing Tea Terraces', 'chinese_name' => '龙井茶园',
            'image' => ['terraces.jpg', 'Rows of tea bushes on a terraced slope in Longjing', 500, 312],
            'description' => 'Follow the village lanes to where they meet the tea gardens and look up at the rows curving across the slopes. In spring you may catch the harvest in progress. View the terraces from public paths and leave the working rows clear for growers.',
        ],
        [
            'name' => 'Village Lanes', 'chinese_name' => '龙井村',
            'image' => ['village.jpg', 'A stone inscribed with Longjing Wencha beside the tree-lined road into Longjing Village', 1200, 800],
            'description' => 'Look for the stone that reads 龙井问茶 on the tree-lined approach, then give yourself time to wander the lanes. Small teahouses and homes sit close to the road. Keep an eye out for passing vehicles and ask before entering a courtyard.',
        ],
        [
            'name' => 'Dragon Well Tea Tasting', 'chinese_name' => '龙井茶品茗',
            'image' => ['tasting.jpg', 'Flat Longjing tea leaves opening as they steep in a glass', 960, 640],
            'description' => 'Order a glass of Longjing at a village teahouse and watch the flat leaves open in the water. Ask about the growing area and harvest if you want to compare teas. Confirm the price of a glass or tasting before ordering, especially if you also plan to buy loose leaves.',
            'admission' => 'Tea and organised tastings are charged separately by each business.',
        ],
    ],
    'locations' => $locations,
    'shared_map' => ['regional' => true, 'compact_padding_y' => 152, 'points' => $points],
    'best_time' => [
        ['Best Weather', 'Late March and April bring fresh growth and the spring tea harvest, though picking dates depend on the year and tea variety. October and November usually suit longer walks. Summer is hot and humid with periods of rain, and winter mornings can be chilly in the hills.'],
        ['Fewest Crowds', 'Try a weekday morning in December or January outside public holidays. For a spring visit, choose a weekday away from Qingming.'],
        ['Peak Periods', 'Expect more visitors on spring harvest weekends, around Qingming in early April and during the Labour Day and National Day holidays. The summer school break and Lunar New Year can also bring busier days.'],
        ['Best Time of Day', 'Start in the morning for cooler paths and time to look around before lunch. For the museum, leave enough time to walk uphill and visit the galleries before closing.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'high'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'moderate'], ['Aug', 'moderate'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '1–1½ hours', 'Walk the central village lanes and pause where they open onto the tea gardens.'],
        ['Classic Visit', '2–3 hours', 'Add a walk along the public paths at the edge of the terraces and stop for a glass of Longjing tea.'],
        ['In-depth Visit', '3–4 hours', 'Combine the village and a tea stop with the World Tea Culture galleries and hillside grounds at the museum’s Longjing Branch.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Area', 'Access'],
        'rows' => [
            ['Public village lanes', 'There is no shared opening or last admission time for the public lanes. Plan your walk in daylight.'],
            ['China National Tea Museum, Longjing Branch', '09:00–16:30. Closed Tuesdays except on public holidays. Ask the museum about last admission if you plan to arrive late.'],
            ['Teahouses & experiences', 'Hours and availability vary by business. Confirm ahead for a tea-making or picking session.'],
        ],
        'notes' => ['Suggested visit times exclude travel from central Hangzhou. Check the museum’s latest notice for holiday arrangements.'],
    ],
    'tickets' => [
        'status' => 'free_open',
        'notes' => [
            'Walk the public village lanes without a ticket or reservation. Private tea gardens and paid experiences set their own access rules and prices.',
            'General admission to the museum’s Longjing Branch is free. Individual visitors can walk in after security screening without advance booking. Capacity controls may apply at peak times. For groups or special sessions, contact the museum at +86 571 8796 9161.',
        ],
    ],
    'tips' => [
        ['↗', 'Walking and terrain', 'Expect sloped lanes and steps on hillside walks. If steps are difficult, keep to the village roads and check access at the museum before visiting.'],
        ['☀', 'Weather & clothing', 'Wear shoes with grip for damp stone paths. Carry water and sun protection in summer and a light rain layer in spring.'],
        ['✓', 'Working tea gardens', 'Stay on public paths. Ask before photographing workers up close or joining a picking session.'],
        ['◉', 'Ordering tea', 'Check whether the quoted price covers a glass, a tasting or tea to take home. For loose tea, ask about the origin, harvest and price by weight.'],
        ['ℹ', 'Return transport', 'Check the last bus from your chosen stop and allow extra time for road traffic on weekends and public holidays.'],
    ],
    'last_verified' => '2026-12-23',
    'sources' => require __DIR__ . '/longjing-tea-village/sources.php',
    'photo_credits' => require __DIR__ . '/longjing-tea-village/photo-credits.php',
];
