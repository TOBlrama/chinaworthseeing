<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 arrival points. The park's postal address and the suggested gate differ.
$points = array_map(static function (array $row) {
    [$name, $label, $kind, $lat, $lon] = $row;
    return compact('name', 'label', 'kind', 'lat', 'lon');
}, [
    ['East Palace Gate (东宫门)', 'Main entrance · lakeside route', 'entry', 39.9966755, 116.2755965],
    ['North Palace Gate (北宫门)', 'Suzhou Street entrance', 'entry', 40.0009937, 116.268051],
    ['New Palace Gate (新建宫门)', 'East Causeway exit', 'exit', 39.9896694, 116.2738739],
    ['Summer Palace (颐和园)', 'Tower of Buddhist Incense · inside the park', 'attraction', 39.9980562, 116.2679373],
    ['Beigongmen (北宫门站)', 'Metro · Line 4', 'station', 40.001161, 116.2713357],
    ['Xiyuan (西苑站)', 'Metro · Lines 4 and 16', 'station', 39.9966984, 116.2855319],
]);

return [
    'city' => 'Beijing',
    'country' => 'China',
    'name' => 'Summer Palace',
    'chinese_name' => '颐和园',
    'category' => 'Imperial garden',
    'subtitle' => 'Follow a painted walkway along Kunming Lake, then climb Longevity Hill for a view across the imperial gardens.',
    'hero_image' => ['hero.jpg', 'The Tower of Buddhist Incense rising above the wooded slopes of Longevity Hill', 1920, 892],
    'facts' => [
        ['Attraction', 'Qing dynasty imperial garden'],
        ['Allow', '3–4 hours for a classic walk'],
        ['Admission', 'CNY 20–30 for the park'],
    ],
    'headings' => ['overview' => 'Discover the Summer Palace', 'highlights' => 'What to See Inside'],
    'overview' => [
        'A few steps along the shore can change the whole view. A willow frames a distant bridge, a painted beam draws your eye up the hill, and a boat slips between the two. At the Summer Palace, these shifts in perspective are part of the garden’s design.',
        'In 1750, the Qianlong Emperor began a grand new garden here. Workers enlarged Kunming Lake and used the excavated earth to shape Longevity Hill. The Qing court came here to escape the summer heat and conduct affairs of state. Rebuilt after the destruction of 1860, the garden became a UNESCO World Heritage site in 1998. Take the path uphill to see how its temples, halls and causeways fit together, then return to the water at a slower pace.',
    ],
    'overview_image' => ['overview.jpg', 'Golden tiled roofs stepping down towards Kunming Lake from the Tower of Buddhist Incense', 1050, 641],
    'overview_caption' => 'From Longevity Hill, the palace roofs lead the eye down to Kunming Lake.',
    'highlights' => [
        [
            'name' => 'Kunming Lake', 'chinese_name' => '昆明湖',
            'image' => ['kunming-lake.jpg', 'Two brightly painted dragon boats passing on Kunming Lake', 950, 514],
            'description' => 'Follow the eastern shore for a wide view of the pavilions on Longevity Hill. In boating season, a ferry gives you a moving view of the shoreline. From land, watch for a boat crossing the reflection of the tower.',
            'admission' => 'Seasonal boats cost extra',
        ],
        [
            'name' => 'Tower of Buddhist Incense', 'chinese_name' => '佛香阁',
            'image' => ['buddhist-incense.jpg', 'The tiered roofs of the octagonal Tower of Buddhist Incense above its stone terrace', 950, 633],
            'description' => 'Built as a place of Buddhist worship, this octagonal Qing tower stands on a high stone terrace. Take the steep stairs in stages. From the terrace, you can trace the causeways across the lake below.',
            'admission' => 'CNY 10 or included in the combined ticket',
        ],
        [
            'name' => 'Long Corridor', 'chinese_name' => '长廊',
            'image' => ['long-corridor.jpg', 'Painted ceiling panels and red columns along the covered Long Corridor', 1270, 952],
            'description' => 'For 728 metres along the northern shore, a covered walkway links one garden scene to the next. Look up between the red columns for painted landscapes, flowers and episodes from Chinese stories on the beams.',
        ],
        [
            'name' => 'Seventeen-Arch Bridge', 'chinese_name' => '十七孔桥',
            'image' => ['seventeen-arch-bridge.jpg', 'The white stone arches of the Seventeen-Arch Bridge above frozen Kunming Lake', 950, 533],
            'description' => 'Cross the stone bridge from the East Causeway to South Lake Island, pausing to compare the carved lions. On clear afternoons around the winter solstice, low sunlight shines through the arches. Photograph them from the shore before sunset.',
        ],
        [
            'name' => 'Marble Boat', 'chinese_name' => '石舫',
            'image' => ['marble-boat.jpg', 'The two-storey Marble Boat pavilion and its stone hull beside the lake', 950, 509],
            'description' => 'At the western end of the Long Corridor, a lakeside pavilion takes the shape of a boat. Its stone hull dates to 1755. Look for the European touches in the cabin rebuilt for the Qing court in the late nineteenth century.',
        ],
        [
            'name' => 'Suzhou Street', 'chinese_name' => '苏州街',
            'image' => ['suzhou-street.jpg', 'Canal-side shops and an arched stone bridge on Suzhou Street', 950, 712],
            'description' => 'Behind Longevity Hill, small shopfronts line a narrow canal. The Qing court recreated the market streets of the water towns south of the Yangtze here. Look for the restored painted woodwork from the path beside the water.',
            'admission' => 'CNY 10 or included in the combined ticket',
        ],
    ],
    'highlights_note' => 'Suzhou Street’s restoration was completed in 2026. It follows the inner attractions schedule below, including the usual Monday closure.',
    'origin' => require __DIR__ . '/_centre.php',
    'locations' => [[
        'pin' => ['East Palace Gate · Main entrance', $points[0]['lat'], $points[0]['lon']],
        'address' => 'Summer Palace, 19 Xinjiangongmen Road, Haidian District, Beijing, China',
        'chinese_address' => '北京市海淀区新建宫门路19号 颐和园（推荐入口：东宫门）',
        'map' => ['points' => $points],
        'transport' => [
            ['Public transport', 'Take Line 4 or 16 to Xiyuan and walk west for about 10 minutes to the East Palace Gate. For the North Palace Gate, take Line 4 to Beigongmen and follow signs west.'],
            ['Visitor entrance', 'Start at the East Palace Gate (Donggongmen) for the palace halls, Kunming Lake and the Long Corridor. The North Palace Gate is closer to Suzhou Street. Expect stairs if you cross Longevity Hill.'],
            ['Taxi & ride-hailing', 'Show the driver 东宫门 as well as the street address. For the return trip, confirm your exit gate and walk to the permitted pickup area.'],
            ['Exits', 'After the Seventeen-Arch Bridge, leave by the New Palace Gate on the east side of the lake for buses 74, 374 and 437. For Line 4, head to the North Palace Gate.'],
        ],
    ]],
    'best_time' => [
        ['Best Weather', 'April–May bring spring flowers and mild lakeside walks. September–October offer cooler air and autumn colour. Summer brings lotus blooms, boat rides and heat. Winter is cold and boats stop.'],
        ['Fewest Crowds', 'Try a winter weekday outside Chinese New Year. The bridge can still draw photographers near sunset in December.'],
        ['Peak Periods', 'Expect more visitors on blossom weekends, at Qingming and Labour Day, during the July–August school break and over National Day Golden Week.'],
        ['Best Time of Day', 'Walk the shore early, then visit the inner attractions when they open. Leave time for the last ticket check if you arrive in the afternoon.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'low'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', 'About 2 hours', 'Short on time? Enter at East Palace Gate, see the court buildings and follow the lake through the Long Corridor to the Marble Boat.'],
        ['Classic Visit', '3–4 hours', 'For a first visit, add the climb to the Tower of Buddhist Incense. Pause on the terrace and walk back towards the eastern shore.'],
        ['In-depth Visit', '5–6 hours', 'Garden and history enthusiasts can start at Suzhou Street, cross the hill and explore the lakeside halls. In season, take a ferry from the Marble Boat to South Lake Island and walk back across the bridge.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Season', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['Park · Apr–Oct', '06:00', '19:00', '20:00'],
            ['Inner sites · Apr–Oct', '08:00', '17:30', '18:00'],
            ['Park · Nov–Mar', '06:30', '18:00', '19:00'],
            ['Inner sites · Nov–Mar', '08:30', '16:30', '17:00'],
        ],
        'notes' => [
            'The park opens daily. The tower, Suzhou Street, Garden of Virtue and Harmony and museum close on Mondays except selected major holidays.',
            'Winter boat suspension began on 2 November 2026. Check park notices for the spring restart. In season, scheduled boats generally run 08:30–17:30. Small boat rentals stop selling at 16:30 and finish at 17:30.',
        ],
    ],
    'tickets' => [
        'status' => 'official',
        'prices' => [
            'title' => 'Adult admission and extras',
            'columns' => ['Ticket', 'Price'],
            'rows' => [
                ['Park · Apr–Oct', 'CNY 30'],
                ['Park · Nov–Mar', 'CNY 20'],
                ['Combined · Apr–Oct', 'CNY 60'],
                ['Combined · Nov–Mar', 'CNY 50'],
                ['Tower of Buddhist Incense', 'CNY 10'],
                ['Suzhou Street', 'CNY 10'],
                ['Garden of Virtue and Harmony', 'CNY 5'],
                ['Summer Palace Museum', 'CNY 20'],
            ],
            'notes' => [
                'The combined ticket covers the park and all four inner sites. For a lakeside walk and just the tower, the park ticket plus CNY 10 costs less. Boats are separate.',
                'Children aged 6 or younger or up to 1.2 m tall enter free. International visitors aged 60 or over can enter the park free with a passport. Check eligibility for the inner sites separately.',
                'Half-price park, combined and inner tickets are available with qualifying ID. Eligible groups include full-time students through undergraduate level. Check the park’s rules for foreign minors and accepted proof.',
            ],
        ],
        'notes' => [
            'For official booking, select English on Visiting Beijing Parks and look for Summer Palace. The official WeChat account 畅游公园 offers named bookings 1–7 days ahead. Bring your QR code and the original passport used for the order.',
            'Online booking may require a mainland Chinese mobile number. You can also take your passport to a staffed gate window for help buying a ticket on arrival. English enquiries are available on +86 10 6288 1144 from 08:30 to 17:00.',
            'Trip.com is a third-party option in English. Check the date, ticket inclusions and passport eligibility before payment.',
        ],
        'links' => [
            ['type' => 'official', 'label' => 'Book Official Tickets', 'url' => 'https://www.bjgyol.com.cn/buyTicket.html'],
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/summer-palace-75597/'],
        ],
    ],
    'tips' => [
        ['✓', 'Passport & identification', 'Enter each name as printed in the passport. Keep the original document handy and arrive within your ticket time slot.'],
        ['↗', 'Walking distance', 'The Long Corridor alone stretches 728 metres. Allow extra time for the hill stairs or a detour along the West Causeway.'],
        ['↧', 'Boat rides', 'In season the Marble Boat to South Lake Island ferry costs CNY 40 one way per person. Six-seat electric boats cost CNY 200 an hour plus a CNY 600 deposit. Wind or rain may stop service.'],
        ['♿︎', 'Accessibility', 'Choose the flatter lakeside paths to avoid the tower stairs. Limited wheelchair loans are available at the gates with a CNY 500 refundable deposit.'],
        ['☀', 'Weather & clothing', 'Wear comfortable shoes and bring water. Pack a hat for summer and an extra layer against the winter wind off the lake.'],
        ['¥', 'Payment methods', 'Staffed service windows accept RMB cash and cards including Visa and Mastercard. WeChat Pay and Alipay can link eligible overseas cards. Online card acceptance varies.'],
        ['◉', 'Photography', 'Try morning reflections from the East Causeway or late light on the bridge. Keep the narrow covered walkways clear.'],
        ['☕︎', 'Food & drinks', 'Look for refreshments near Zhichun Pavilion or plan a seated meal at Tingliguan. Bring drinking water for longer walks.'],
        ['ℹ', 'Visitor facilities', 'Ask at the East Palace Gate visitor centre for a park map, toilet locations and advice on routes with fewer stairs.'],
    ],
    'sources' => [
        ['Summer Palace · garden history, opening times, fees and boat routes', 'https://www.summerpalace.net.cn/en/index.html'],
        ['Summer Palace · seasonal schedules, transport and tickets (Chinese)', 'https://www.summerpalace.net.cn/visit.html'],
        ['Summer Palace · 2026 winter boat suspension', 'https://www.summerpalace.net.cn/noticelist/detail/2000666.html'],
        ['Summer Palace · discounts, exemptions and proof of eligibility', 'https://www.summerpalace.net.cn/en/index/detail/739.html?_isa=1'],
        ['Summer Palace · wheelchair loans', 'https://www.summerpalace.net.cn/single/detail/508.html'],
        ['Beijing · restoration of Suzhou Street', 'https://www.beijing.gov.cn/fuwu/bmfw/sy/jrts/202611/t20261120_4953648.html'],
        ['UNESCO · Summer Palace, an Imperial Garden in Beijing', 'https://whc.unesco.org/en/list/880'],
        ['Visit Beijing · architecture, Kunming Lake and walking routes', 'https://english.visitbeijing.com.cn/article/47OOq2TkK8M'],
        ['Visit Beijing · garden highlights', 'https://english.visitbeijing.com.cn/article/47OO3WgQ7uh'],
        ['Visit Beijing · dining and visitor services', 'https://s.visitbeijing.com.cn/attraction/101407'],
        ['Visit Beijing · gate and transit connections', 'https://english.visitbeijing.com.cn/article/47OLMv5gRLc'],
        ['TravelChinaGuide · suggested routes, seasons and duration', 'https://www.travelchinaguide.com/cityguides/beijing/summer.htm'],
        ['Beijing · official park ticketing guide for foreign visitors', 'https://english.beijing.gov.cn/quickguideservices/purchaseparktickets/'],
        ['Beijing 12345 · phone and passport requirements', 'https://english.beijing.gov.cn/12345hotline/faqs/all/202506/t20250620_4117980.html'],
        ['Beijing 12345 · ticket windows and card payments', 'https://english.beijing.gov.cn/12345hotline/faqs/all/202507/t20250722_4155052.html'],
        ['Beijing · international cards and mobile payments', 'https://english.beijing.gov.cn/consuminginbeijing/howtobuy/202307/t20230725_3206931.html'],
        ['Beijing · Spring Festival park visits', 'https://yllhj.beijing.gov.cn/ztxx/lhysh/jj/202604/t20260420_4596616.shtml'],
        ['Beijing · Qingming garden crowds', 'https://www.beijing.gov.cn/fuwu/bmfw/sy/jrts/202604/t20260405_4574824.html'],
        ['Haidian · summer visitor peaks', 'https://gaj.beijing.gov.cn/xxfb/fjjx/202607/t20260721_4775479.html'],
        ['Beijing · National Day travel report', 'https://jtw.beijing.gov.cn/zfzd/xxgk/zfxx/202610/t20261009_4894553.html'],
        ['Beijing Parks · sunset at the bridge', 'https://gygl.beijing.gov.cn/xxgk/xxgk_gyxx/202312/t20231201_3336230.html'],
        ['Beijing Municipal Administration Center of Parks · booking rules', 'https://www.bjgyol.com.cn/notice.html'],
    ],
    'last_verified' => '2026-12-14',
    'photo_credits' => require __DIR__ . '/summer-palace/photo-credits.php',
];
