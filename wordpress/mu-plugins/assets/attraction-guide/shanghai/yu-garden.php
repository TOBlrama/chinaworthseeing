<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 gate nodes on the garden boundary. Both entrances share one daytime ticket.
$gates = [
    'south' => [
        'name' => 'Yu Garden South Gate',
        'pin' => ['Nine-Turn Bridge · Individual visitors', 31.2289393, 121.4873702],
        'address' => 'Yu Garden South Gate, 279 Yuyuan Old Street, Huangpu District, Shanghai, China',
        'chinese_address' => '上海市黄浦区豫园老街279号 豫园南门（九曲桥下桥口）',
        'transport' => [
            ['Public transport', 'Take Metro Line 10 or 14 to Yuyuan Garden (豫园站). Use Exit 1 on the Line 10 side or Exit 7 on the Line 14 side. Allow about 10 minutes to walk through the bazaar, longer on holidays.'],
            ['Finding the gate', 'Follow signs for the Nine-Turn Bridge (九曲桥). Cross the pond past the teahouse and look for the garden ticket office at the far end of the bridge. This gate takes individual visitors only.'],
        ],
    ],
    'north' => [
        'name' => 'Yu Garden North Gate',
        'pin' => ['Fuyou Road · Individuals and groups', 31.2297769, 121.4880144],
        'address' => 'Yu Garden North Gate, 168 Fuyou Road, Huangpu District, Shanghai, China',
        'chinese_address' => '上海市黄浦区福佑路168号 豫园北门',
        'transport' => [
            ['Public transport', 'Take Metro Line 10 or 14 to Yuyuan Garden (豫园站). Follow signs for Fuyou Road (福佑路) at Exit 3, then walk east along the street towards Gucheng Park. The gate is on your right.'],
            ['Taxi & ride-hailing', 'Use the Fuyou Road address for a street-side approach. The North Gate is convenient if you want to visit the garden before exploring the shopping lanes.'],
        ],
    ],
];
$points = [];
foreach ($gates as $gate) {
    [$label, $lat, $lon] = $gate['pin'];
    $points[] = ['name' => $gate['name'], 'label' => $label, 'kind' => 'entry', 'lat' => $lat, 'lon' => $lon];
}
$points[] = ['name' => 'Xiyuan Gate (西园门)', 'label' => 'Exit only', 'kind' => 'exit', 'lat' => 31.2284243, 'lon' => 121.4880200];
$points[] = ['name' => 'Yuyuan Garden (豫园站)', 'label' => 'Metro · Lines 10 and 14', 'kind' => 'station', 'lat' => 31.2314615, 'lon' => 121.4842395];

return [
    'city' => 'Shanghai',
    'country' => 'China',
    'name' => 'Yu Garden',
    'chinese_name' => '豫园',
    'category' => 'Classical Chinese garden',
    'subtitle' => 'Follow a dragon along a courtyard wall and find a mountain in the heart of Shanghai’s Old City.',
    'hero_image' => ['hero.jpg', 'Tingtao Tower and a covered waterside walkway reflected in Jiyu Pond at Yu Garden', 1920, 920],
    'facts' => [
        ['Attraction', 'Ming dynasty garden'],
        ['Allow', 'About 2 hours'],
        ['Admission', 'CNY 30–40 per adult'],
    ],
    'headings' => ['overview' => 'Discover Yu Garden', 'highlights' => 'What to See Inside'],
    'overview' => [
        'A doorway frames a tree. A few steps later, a tiled roof appears above the rocks and a pond opens up at your feet. The paths of Yu Garden reveal just enough of the next courtyard to draw you around the corner.',
        'Work began in 1559, when a Ming dynasty official named Pan Yunduan set out to create a retreat for his father in retirement. The name he chose, Yu, expresses a wish for peace and happiness.',
        'Today the lanes outside are full of shops and snack stalls. Once inside the garden, slow down at the windows and covered walks. Look back through the openings to see how the same stones, water and trees make a different picture on the way out.',
    ],
    'overview_image' => ['overview.jpg', 'A shaded pond edged by limestone, trees and a covered walkway inside Yu Garden', 1100, 733],
    'overview_caption' => 'A turn in the path brings the water right up to the edge of the walkway.',
    'highlights' => [
        [
            'name' => 'Sansui Hall', 'chinese_name' => '三穗堂',
            'image' => ['sansui-hall.jpg', 'Three calligraphy plaques hanging above one another in Sansui Hall', 960, 768],
            'description' => 'Look up at the three plaques hanging above the hall. The top one describes a landscape of mountains and woods in the city. Keep that idea in mind as you walk towards the rockery.',
        ],
        [
            'name' => 'Great Rockery', 'chinese_name' => '大假山',
            'image' => ['great-rockery.jpg', 'A small bridge, shaded pavilions and rocks across the pond at the Great Rockery', 960, 636],
            'description' => 'From the waterside railing, trace the ridges of this 14-metre hill built by the Ming garden designer Zhang Nanyang. The small pavilions among the trees give a sense of scale to its cliffs and ravines.',
        ],
        [
            'name' => 'Dragon Wall', 'chinese_name' => '穿云龙墙',
            'image' => ['dragon-wall.jpg', 'A sculpted dragon head above a white garden wall west of Dianchun Hall', 960, 638],
            'description' => 'Just west of Dianchun Hall, a dragon raises its head above the white wall. Follow the curve of its back and look closely at the scales. The craftsmen made them from overlapping roof tiles.',
        ],
        [
            'name' => 'Kuailou Pavilion', 'chinese_name' => '快楼',
            'image' => ['kuailou.jpg', 'Upturned eaves of Kuailou Pavilion above the pale rocks of Baoyun Rock', 960, 640],
            'description' => 'Southeast of Dianchun Hall, the upper floor of a pavilion rises out of Baoyun Rock. Look up from the path to see how its dark eaves echo the uneven outline of the pale stone below.',
        ],
        [
            'name' => 'Exquisite Jade Rock', 'chinese_name' => '玉玲珑',
            'image' => ['jade-rock.jpg', 'Holes and folds in the upright Exquisite Jade Rock against a tiled wall', 960, 653],
            'description' => 'Pan Yunduan chose the site of his study, Yuhua Hall, so he could admire this stone each day. Stand near the hall and look for the patches of sky and light visible through the rock.',
        ],
        [
            'name' => 'Ancient Opera Stage', 'chinese_name' => '古戏台',
            'image' => ['opera-stage.jpg', 'The tiled roof and carved beams of the opera stage in the Inner Garden courtyard', 960, 720],
            'description' => 'In the Inner Garden, step back across the courtyard for a view of the stage between two galleries. Then move closer to see the richly carved beams under the roof, where the woodwork also helps carry sound.',
        ],
    ],
    'origin' => ['name' => 'Shanghai City Centre', 'label' => 'People’s Square', 'lat' => 31.23108, 'lon' => 121.47040],
    'locations' => $gates,
    'shared_map' => ['points' => $points, 'regional' => true],
    'best_time' => [
        ['Best Weather', 'April and May bring fresh leaves and flowers. October and November are cooler, with autumn colour around the ponds. Expect persistent rain from mid-June into early July, humid summer afternoons and chilly winters.'],
        ['Fewest Crowds', 'Try a Tuesday to Friday morning in December or January outside the holidays. Leave extra time for the surrounding bazaar during the lantern festival.'],
        ['Peak Periods', 'Chinese New Year, the May holiday and early October’s Golden Week bring the longest queues. Summer school holidays can also be busy despite lower ticket prices.'],
        ['Best Time of Day', 'Arrive at 09:00 for softer light on the ponds and more room on the narrow bridges. For an afternoon visit, aim to enter by 14:30 so you have two hours before closing.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'high'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'description' => 'The Chinese New Year rush can fall in January or February. Weekend afternoons are often busier than weekday mornings.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', 'About 1 hour', 'From the South Gate, focus on Sansui Hall, the Great Rockery and the dragon wall near Dianchun Hall.'],
        ['Classic Visit', 'About 2 hours', 'Continue past Kuailou Pavilion to the Exquisite Jade Rock, then explore the Inner Garden and opera stage.'],
        ['In-depth Visit', 'Up to 3 hours', 'Pause at the pond railings, compare the dragons along the walls and study the carvings under the eaves. Allow extra time outside the garden for the bazaar.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Day', 'Opens', 'Last entry', 'Closes'],
        'rows' => [['Tue–Sun', '09:00', '16:00', '16:30']],
        'notes' => [
            'Closed on Mondays except Chinese statutory holidays. Check the garden’s announcements for the Chinese New Year schedule.',
            'The bazaar has its own hours. An evening visit to the shops does not give you access to the garden after closing.',
        ],
    ],
    'tickets' => [
        'status' => 'on_site',
        'prices' => [
            'title' => 'Daytime admission',
            'columns' => ['Season', 'Adult', 'Half price'],
            'rows' => [
                ['Apr–Jun and Sep–Nov', 'CNY 40', 'CNY 20'],
                ['Jul–Aug and Dec–Mar', 'CNY 30', 'CNY 15'],
            ],
            'notes' => [
                'Half price with valid proof for visitors aged 60 or over, ages 7–18 and eligible full-time students up to undergraduate level. Check overseas student ID eligibility at the window.',
                'Children aged 6 or under or up to 1.3 m tall enter free with an adult. For individual visits, each adult may accompany up to three children free of charge.',
            ],
        ],
        'notes' => [
            'Both gates have ticket windows. Bring your passport. For advance tickets, the garden’s official WeChat mini program is 上海豫园. If you cannot register there, use a ticket window or the English option below.',
            'Trip.com is a third-party seller. Choose the standard admission ticket, visit date and entry period. Select Passport and enter your details exactly as shown on your document.',
            'Guided tours, special night visits and City God Temple tickets are separate from standard garden admission.',
        ],
        'links' => [
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/yu-garden-75615/'],
        ],
    ],
    'tips' => [
        ['✓', 'Tickets & ID', 'Keep your original passport and booking voucher handy. Bring supporting documents if you plan to claim a concession.'],
        ['↗', 'Walking surfaces', 'Stone paths and bridges can be slippery after rain. Wear shoes with good grip and stay off the ornamental rocks.'],
        ['♿︎', 'Accessibility', 'Steps, slopes and uneven paving can make wheelchair or stroller access difficult. Ask gate staff about a suitable route before buying tickets.'],
        ['◉', 'Photography', 'Leave the flash off and keep doorways clear. The garden prohibits drones and restricts commercial photo shoots.'],
        ['▣', 'Luggage storage', 'The garden has no luggage storage service. Leave large bags at your hotel before visiting.'],
        ['ℹ', 'Visitor enquiries', 'For changes to access or opening days, contact the garden on +86 21 6326 0830. Follow posted detours during maintenance.'],
    ],
    'last_verified' => '2026-12-15',
    'sources' => require __DIR__ . '/yu-garden/sources.php',
    'photo_credits' => require __DIR__ . '/yu-garden/photo-credits.php',
];
