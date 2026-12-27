<?php
if (!defined('ABSPATH')) { exit; }

$centre = [
    'name' => 'Suzhou City Centre', 'label' => 'Guanqian Street', 'kind' => 'entry',
    'lat' => 31.31353, 'lon' => 120.62220,
];

// Amap arrival coordinates converted from GCJ-02 to WGS84 for OpenStreetMap.
$entrance = ['Daytime ticket checkpoint', 31.325511, 120.626258];
$ticket_office = ['West ticket office', 31.325236, 120.625375];

return [
    'city' => 'Suzhou',
    'country' => 'China',
    'name' => 'Humble Administrator’s Garden',
    'chinese_name' => '拙政园',
    'category' => 'Classical garden · Timed admission',
    'subtitle' => 'Cross covered bridges and follow lotus ponds through Suzhou’s largest classical garden.',
    'hero_image' => ['hero.jpg', 'Dark-tiled garden halls beyond a broad pond of lotus leaves in Suzhou', 1920, 1061],
    'facts' => [
        ['Attraction', 'Classical garden · UNESCO World Heritage'],
        ['Allow', '2–3 hours for a classic visit'],
        ['Admission', 'CNY 70–80 for daytime entry'],
    ],
    'headings' => [
        'overview' => 'Discover the Humble Administrator’s Garden',
        'highlights' => 'What to See Inside',
    ],
    'overview' => [
        'In the lanes of Suzhou’s old town, a garden wall conceals an unexpectedly broad stretch of water. The Humble Administrator’s Garden began as a private retreat for Wang Xianchen, a retired Ming dynasty official, in the early sixteenth century. Later owners reshaped it, and today it forms part of UNESCO’s Classical Gardens of Suzhou World Heritage Site.',
        'Start in the open East Garden, then follow the paths towards the lotus ponds at the centre. A covered bridge brings you close to the water. A pavilion across the pond looks quite different when you reach the other bank. The West Garden closes in again with tighter corridors and more ornate halls. Pause at a lattice window or doorway along the way. What you can see through the frame is as much a part of the design as what lies beyond it.',
    ],
    'overview_image' => ['overview.jpg', 'Lotus leaves fill the central pond below willows, Jianshan Tower and the Lotus Breeze Pavilion', 1200, 900],
    'overview_caption' => 'The Central Garden opens around water, with covered walks and pavilions on either side.',
    'highlights' => require __DIR__ . '/humble-administrators-garden/highlights.php',
    'origin' => $centre,
    'locations' => [
        'day-entrance' => [
            'name' => 'Humble Administrator’s Garden',
            'pin' => $entrance,
            'address' => '178 Dongbei Street, Gusu District, Suzhou, Jiangsu 215001, China',
            'chinese_address' => '江苏省苏州市姑苏区东北街178号 拙政园检票口',
            'transport' => [
                ['Metro Line 6', 'Get off at Zhuozhengyuan Subo (拙政园苏博), signed for the garden and Suzhou Museum. Use Exit 1, then follow Dongbei Street east to the daytime ticket checkpoint. Allow roughly 10 minutes on foot.'],
                ['From Suzhou Railway Station', 'Take Metro Line 2 towards Qihe to Pinghelu (平河路), then change to Line 6 towards Sangtiandao for Zhuozhengyuan Subo. Suzhou North Railway Station is a separate station farther from the old town.'],
                ['Taxi and ride-hailing', 'Show the Chinese address for the daytime checkpoint. On busy days, follow local traffic directions and allow time to walk from the drop-off point.'],
            ],
        ],
        'west-ticket-office' => [
            'name' => 'Garden Ticket Office',
            'pin' => $ticket_office,
            'address' => 'West Ticket Office, 178 Dongbei Street, Gusu District, Suzhou, Jiangsu 215001, China',
            'chinese_address' => '江苏省苏州市姑苏区东北街178号 拙政园西售票处',
            'transport' => [
                ['Metro Line 6', 'From Zhuozhengyuan Subo (拙政园苏博), use Exit 1 and walk east along Dongbei Street. Look for the west ticket office signs before the daytime checkpoint.'],
                ['Tickets and assistance', 'Bring your passport to the staffed window if you need help with a booking or want to ask about available same-day slots. Once you have a ticket, follow the signs to the daytime checkpoint.'],
            ],
        ],
    ],
    'shared_map' => [
        'regional' => true,
        'compact_padding_y' => 88,
        'points' => [
            ['name' => 'Guanqian Street', 'label' => 'City centre'] + $centre,
            ['name' => 'Garden entrance', 'label' => 'Daytime ticket checkpoint', 'kind' => 'attraction', 'lat' => $entrance[1], 'lon' => $entrance[2]],
            ['name' => 'West ticket office', 'label' => 'Staffed ticket window', 'kind' => 'entry', 'lat' => $ticket_office[1], 'lon' => $ticket_office[2]],
            ['name' => 'Zhuozhengyuan Subo', 'label' => 'Metro Line 6', 'kind' => 'station', 'lat' => 31.32462, 'lon' => 120.62298],
        ],
    ],
    'best_time' => [
        ['Best Weather', 'April–May and October–November are usually comfortable for walking. Spring brings fresh foliage and flowers. Summer brings lotus colour, heat and humidity, with rainy spells in early summer. Winter is chilly and the garden has a more open, quieter look.'],
        ['Fewest Crowds', 'Try a weekday in December or January outside the Lunar New Year break. A rainy weekday in June can also be quieter, although the stone paths get slick.'],
        ['Peak Periods', 'Book ahead for the Labour Day break, National Day Golden Week and Lunar New Year, which can fall in January or February. Spring weekends and the summer lotus season can also draw crowds.'],
        ['Best Time of Day', 'Take the first available slot for soft light and more room on the central bridges. If the morning slots are full, try mid-afternoon and leave enough time for the West Garden before closing.'],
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
        ['Essential Visit', '1–1½ hours', 'Head for the central pond and make a short loop past the Hall of Distant Fragrance and Little Flying Rainbow Bridge.'],
        ['Classic Visit', '2–3 hours', 'Walk through the East Garden, circle the main lotus pond and continue into the West Garden for its halls and covered corridors.'],
        ['In-depth Visit', '3–4 hours', 'Take in all three gardens at an unhurried pace. Leave time for the smaller courtyards and revisit the main pond as the light changes.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Season or session', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['Day garden · Mar–Oct', '07:30', '17:00', '17:30'],
            ['Day garden · Nov–Feb', '07:30', '16:30', '17:00'],
            ['Zhuozheng Wenya evening visit', '18:30', '21:00', '22:00'],
        ],
        'notes' => [
            'The daytime garden opens daily. The Gardens Bureau lists an 18:00 close during Qingming, Labour Day, Mid-Autumn and National Day breaks. Holiday and lotus-season hours can change. Follow the entry time on your booking and check the operator’s notice for the day.',
            'The evening programme has a separate ticket. It is usually closed on Mondays except on statutory holidays. Use the times on your evening booking for the session you choose.',
        ],
    ],
    'tickets' => [
        'status' => 'official',
        'prices' => [
            'title' => 'Daytime Garden Admission',
            'columns' => ['Ticket', 'Season or eligibility', 'Price'],
            'rows' => [
                ['Standard adult', 'Apr–May and Jul–Oct', 'CNY 80'],
                ['Standard adult', 'Jan–Mar, Jun and Nov–Dec', 'CNY 70'],
                ['Concession', 'Eligible children, students and older visitors', 'CNY 35–40'],
            ],
            'notes' => [
                'Zhuozheng Wenya (拙政问雅) is sold separately. Suzhou’s tourism bureau lists adult prices of CNY 198 on weekdays and CNY 228 on weekends and holidays. Check the current offer through the 拙政问雅服务号 WeChat account or at the evening service hall, 201 Dongbei Street (姑苏区东北街201号). Reserve in advance.',
                'Guided tours and canal-boat packages are sold separately.',
            ],
        ],
        'notes' => [
            'Book a named time slot up to seven days ahead. Same-day slots depend on availability. On Jun Dao Suzhou, choose the day ticket labelled “Passport”. The interface is mainly in Chinese. Bring the original passport and booking confirmation.',
            'Trip.com is a third-party option in English. Choose the daytime adult ticket for non-mainland Chinese residents.',
            'Ask the staffed window about same-day slots, or call +86 512 6757 6116 for garden enquiries and to confirm which documents qualify for concessions or free child admission.',
        ],
        'links' => [
            ['type' => 'official', 'label' => 'Book Official Tickets', 'url' => 'https://m.cloud.sz-trip.com/ScenicDetail?fromsource=share&id=5442'],
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/humble-administrator-s-garden-82473/'],
        ],
    ],
    'tips' => [
        ['✓', 'Passport and confirmation', 'Keep your original passport and timed-entry confirmation handy. If you booked a concession, bring the supporting documents.'],
        ['↗', 'Steps and accessibility', 'Stone thresholds and small bridges interrupt some paths. Follow signs for accessible routes and toilets, or ask staff for a route that suits your mobility.'],
        ['☀', 'Footwear and weather', 'Wear shoes with grip. Steps and paving can be slippery in the rain. Stay back from the pond edges, especially with children.'],
        ['ℹ', 'English signs', 'Look for bilingual panels at the main halls. English-guided packages are available through booking platforms. Check the language when you reserve.'],
        ['◎', 'Photography', 'Step aside on narrow bridges and covered walks when stopping for a photo. Leave drones at home.'],
        ['¥', 'Paying at the garden', 'Suzhou reports that the garden accepts international cards at staffed points of sale. Ask which cards the ticket window accepts. Online payment options depend on the platform.'],
    ],
    'last_verified' => '2026-12-23',
    'sources' => require __DIR__ . '/humble-administrators-garden/sources.php',
    'photo_credits' => require __DIR__ . '/humble-administrators-garden/photo-credits.php',
];
