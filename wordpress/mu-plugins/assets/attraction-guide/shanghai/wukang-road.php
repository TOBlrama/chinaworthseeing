<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 street junctions. People’s Square is only a distance reference.
$locations = [
    'wukang-mansion' => [
        'name' => 'Wukang Mansion',
        'pin' => ['South end at Middle Huaihai Road', 31.205829, 121.433268],
        'address' => 'Wukang Mansion, 1850 Middle Huaihai Road at Wukang Road, Xuhui District, Shanghai, China',
        'chinese_address' => '上海市徐汇区淮海中路1850号 武康大楼（武康路口）',
        'transport' => [
            ['Public transport', 'Take Metro Line 10 or 11 to Jiaotong University (交通大学). From Exit 7, follow Middle Huaihai Road northeast for about 5 minutes to the narrow end of the red-brick building.'],
            ['Walking route', 'Turn north onto Wukang Road. Follow the long brick façade on your right, then continue towards Ferguson Lane.'],
        ],
    ],
    'anfu-road' => [
        'name' => 'Anfu Road Junction',
        'pin' => ['Near the north end of Wukang Road', 31.214947, 121.435431],
        'address' => 'Junction of Anfu Road and Wukang Road, Xuhui District, Shanghai, China',
        'chinese_address' => '上海市徐汇区武康路与安福路交叉口',
        'transport' => [
            ['Public transport', 'Take Metro Line 1 or 7 to Changshu Road (常熟路). From Exit 8, walk north along Changshu Road, turn left onto Anfu Road and follow it west to Wukang Road. Allow about 15 minutes on foot.'],
            ['Walking route', 'Turn left onto Wukang Road for a southbound walk. Continue past the junction with Hunan Road and finish at Wukang Mansion.'],
        ],
    ],
];
$points = [];
foreach ($locations as $place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = ['name' => $place['name'], 'kind' => 'attraction', 'label' => $label, 'lat' => $lat, 'lon' => $lon];
}
$points[] = ['name' => 'Jiaotong University (交通大学站)', 'label' => 'Metro · Lines 10 and 11 · Exit 7', 'kind' => 'station', 'lat' => 31.204572, 'lon' => 121.430589];
$points[] = ['name' => 'Changshu Road (常熟路站)', 'label' => 'Metro · Lines 1 and 7 · Exit 8', 'kind' => 'station', 'lat' => 31.215897, 'lon' => 121.444092];

return [
    'city' => 'Shanghai',
    'country' => 'China',
    'name' => 'Wukang Road',
    'chinese_name' => '武康路',
    'category' => 'Open public attraction',
    'subtitle' => 'Walk beneath plane trees from Wukang Mansion to Xuhui’s garden houses.',
    'hero_image' => ['hero.jpg', 'Warm afternoon light on the curved brick corner of Wukang Mansion in Shanghai', 1920, 720],
    'facts' => [
        ['Attraction', 'Historic residential street'],
        ['Allow', '1–1½ hours for a classic walk'],
        ['Admission', 'Free · No reservation required'],
    ],
    'headings' => ['overview' => 'Discover Wukang Road'],
    'overview' => [
        'From across Middle Huaihai Road, Wukang Mansion looks like a ship heading straight into the junction. Walk around its narrow end and the building seems to change shape. A long row of arches leads you into a quieter street where plane trees meet overhead.',
        'This part of Xuhui once lay within Shanghai’s French Concession, a district formerly administered by France. In the 1920s and 1930s, architects fitted apartment blocks into tight corners between garden houses. You can still see how they used the space. At Hunan Road, a whole building seems scarcely wider than its front door. Farther along, look above the garden walls for tiled roofs, brick chimneys and a balcony small enough for just one person.',
    ],
    'overview_image' => ['overview.jpg', 'Plane trees arch over a low row of houses and the pavement on Wukang Road', 1280, 960],
    'overview_caption' => 'In summer the plane trees form a canopy over the road.',
    'highlights' => [
        [
            'name' => 'Wukang Mansion', 'chinese_name' => '武康大楼',
            'image' => ['arcade.jpg', 'Stone arches below the red-brick flats along the Wukang Road side of Wukang Mansion', 960, 720],
            'description' => 'Architect László Hudec designed the Normandie Apartments, completed in 1924. After seeing the famous corner, follow the arches along Wukang Road and look up at the projecting balconies. The flats above the shops are private homes.',
        ],
        [
            'name' => 'No. 393 Wukang Road', 'chinese_name' => '武康路393号',
            'image' => ['no-393.jpg', 'Pale masonry and projecting windows above the boundary wall of No. 393 Wukang Road', 960, 720],
            'description' => 'Look above the wall at No. 393 for the bands of pale masonry that frame the windows. The house grew in stages, with an Art Deco extension added in 1933. The tourist information centre has a separate address at 393-A.',
        ],
        [
            'name' => 'Ferguson Lane', 'chinese_name' => '武康庭',
            'image' => ['ferguson-lane.jpg', 'A paved courtyard beside the red-brick villa at No. 376 Wukang Road', 960, 720],
            'description' => 'At No. 376, step off the pavement into the courtyard when the complex is open. A red-brick garden villa sits among cafés and shops. Pause here for coffee and a closer look at the steep roof and brickwork.',
        ],
        [
            'name' => 'Midan Apartments', 'chinese_name' => '密丹公寓',
            'image' => ['midan.jpg', 'The narrow five-storey façade of Midan Apartments at the Hunan Road junction', 960, 640],
            'description' => 'On the northeast corner of Hunan Road, compare this five-storey apartment block with the much larger wedge of Wukang Mansion. Walk a few steps around the corner to see how the rooms fit into the triangular plot.',
        ],
        [
            'name' => 'Romeo’s Balcony', 'chinese_name' => '罗密欧阳台',
            'image' => ['romeo-balcony.jpg', 'A curved iron balcony below an arched window and red roof tiles at No. 210', 960, 640],
            'description' => 'Look for the tiny curved balcony at No. 210. Shanghai writer Chen Danyan recounts how a friend imagined Romeo climbing up to it. You can see the ironwork and arched window from the opposite pavement.',
        ],
        [
            'name' => 'No. 99 Wukang Road', 'chinese_name' => '武康路99号',
            'image' => ['no-99.jpg', 'The upper storey and brick chimney of the garden house behind the green gate at No. 99', 960, 638],
            'description' => 'A steep tiled roof, exposed timber and tall brick chimneys give this garden house the look of an English country villa. In winter, when the plane trees are bare, the roofline is especially easy to trace from the street.',
        ],
    ],
    'origin' => [
        'name' => 'Shanghai City Centre', 'label' => 'People’s Square', 'kind' => 'entry',
        'lat' => 31.23108, 'lon' => 121.47040,
    ],
    'locations' => $locations,
    'shared_map' => ['regional' => true, 'points' => $points],
    'best_time' => [
        ['Best Weather', 'April and May bring fresh leaves and mild days. October and November are comfortable for walking. Expect rain in early summer and humid afternoons in July and August.'],
        ['Fewest Crowds', 'Try a winter weekday outside Chinese New Year. The side of the mansion facing Wukang Road usually offers more room than the busy corner.'],
        ['Peak Periods', 'Weekend afternoons, Chinese New Year, the May Day holiday and October’s National Day break draw crowds to the junction. Allow extra time during the summer school holidays.'],
        ['Best Time of Day', 'Start early for clear views across the junction. Late afternoon brings warm light to the brickwork, especially when the plane trees start to lose their leaves.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'moderate'], ['Aug', 'moderate'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'high'], ['Dec', 'moderate'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '20–30 minutes', 'See Wukang Mansion from across the junction, then walk past No. 393 to Ferguson Lane.'],
        ['Classic Visit', '1–1½ hours', 'Follow the street north to Anfu Road, pausing at Hunan Road, Romeo’s Balcony and the garden houses.'],
        ['In-depth Visit', '2–3 hours', 'Add a courtyard café stop and follow Anfu Road east past its shops and bakeries towards Changshu Road station.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Area', 'Access'],
        'rows' => [
            ['Public street', 'Open throughout the day and night. There are no gates or last admission times.'],
            ['Private homes', 'View from the pavement. Residential entrances and staircases are private.'],
            ['Cafés, shops & galleries', 'Each venue sets its own hours. Check before making a special trip.'],
        ],
    ],
    'tickets' => [
        'status' => 'free_open',
        'notes' => [
            'Join the walk at any junction. You can walk the street without booking or showing a passport.',
            'Food, drinks and guided walks cost extra. Check individual exhibitions for admission fees or booking requirements.',
        ],
    ],
    'tips' => [
        ['↗', 'Walking distance', 'Wukang Road runs for about 1.2 km. Allow extra walking time between the street and your Metro station.'],
        ['◉', 'Photography', 'For the ship-shaped view, stand on the pavement across Middle Huaihai Road. Keep crossings clear and stay out of traffic.'],
        ['ℹ', 'Visitor information', 'Look for the tourist information centre at 393-A Wukang Road for displays about the historic houses of Xuhui.'],
        ['✓', 'Residential streets', 'Leave gateways clear for neighbours and avoid photographing people through windows or garden gates.'],
        ['☀', 'Weather & clothing', 'The canopy shades much of the walk in summer. Carry water and a folding umbrella for sudden showers.'],
        ['↧', 'Finding your way', 'Save the Chinese name of your starting point. The two junctions are about a kilometre apart, so agree on one before meeting friends.'],
    ],
    'last_verified' => '2026-12-15',
    'sources' => require __DIR__ . '/wukang-road/sources.php',
    'photo_credits' => require __DIR__ . '/wukang-road/photo-credits.php',
];
