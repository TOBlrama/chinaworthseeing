<?php
if (!defined('ABSPATH')) { exit; }

$map_points = [
    ['Meridian Gate (午门)', 'South entrance only', 'entry', 39.91250, 116.39111],
    ['Gate of Divine Prowess (神武门)', 'North exit', 'exit', 39.92094, 116.39042],
    ['East Prosperity Gate (东华门)', 'East exit', 'exit', 39.91372, 116.39521],
    ['Forbidden City (故宫)', 'Palace complex', 'attraction', 39.91583, 116.39083],
    ['Tian’anmen East (天安门东)', 'Metro · Line 1', 'station', 39.90633, 116.39492],
    ['Tian’anmen West (天安门西)', 'Metro · Line 1', 'station', 39.90597, 116.38516],
    ['Wangfujing (王府井)', 'Metro · Lines 1 and 8', 'station', 39.90695, 116.40528],
];

return [
    'city' => 'Beijing',
    'country' => 'China',
    'name' => 'Forbidden City',
    'title' => 'The Forbidden City',
    'chinese_name' => '故宫',
    'category' => 'Imperial palace and museum',
    'subtitle' => 'Walk the courtyards, halls and gardens of the palace that shaped imperial Beijing.',
    'hero_image' => ['hero.jpg', 'Golden roofs and the north gate of the Forbidden City seen from Jingshan Park', 1920, 1080],
    'facts' => [
        ['Attraction', 'Imperial palace and museum'],
        ['Allow', '3–4 hours for a classic visit'],
        ['Admission', 'Book ahead with your passport'],
    ],
    'headings' => ['overview' => 'Discover the Forbidden City', 'highlights' => 'What to See Inside'],
    'overview' => [
        'From the first broad courtyard, you can read the palace in the way it opens up before you. Stone bridges give way to marble terraces and great ceremonial halls, then the spaces grow smaller and quieter as you reach the former imperial residences. Built under the Ming dynasty and used by the Qing, the Forbidden City was both the seat of government and a home for the imperial household.',
        'Today the Palace Museum preserves the complex and displays objects once used at court. It forms the Beijing part of a UNESCO World Heritage site. Look up at the glazed roof tiles, then linger over a carved balustrade or a painted beam. Those details help make sense of the scale, ceremony and daily life behind the walls.',
    ],
    'overview_image' => ['corner-tower.jpg', 'A Forbidden City corner tower and its reflection across the palace moat', 1050, 787],
    'overview_caption' => 'A corner tower overlooks the moat that surrounds the palace.',
    'highlights' => [
        [
            'name' => 'Hall of Supreme Harmony',
            'chinese_name' => '太和殿',
            'image' => ['supreme-harmony.jpg', 'The Hall of Supreme Harmony above its three-tiered marble terrace', 950, 602],
            'description' => 'The largest ceremonial hall dominates the Outer Court from a three-tiered marble terrace. Pause in the courtyard for the full view, then look up at the roof ornaments. Grand state ceremonies once brought officials here to pay their respects to the emperor.',
        ],
        [
            'name' => 'Hall of Central Harmony',
            'chinese_name' => '中和殿',
            'image' => ['central-harmony.jpg', 'The square Hall of Central Harmony with its gilded roof finial', 950, 633],
            'description' => 'This compact square hall sits between the two larger ceremonial buildings. The emperor used it to prepare before appearing at state rituals. Its proportions and gilded roof finial are easiest to appreciate from the space between the halls.',
        ],
        [
            'name' => 'Hall of Preserving Harmony',
            'chinese_name' => '保和殿',
            'image' => ['preserving-harmony.jpg', 'The Hall of Preserving Harmony with red columns and a golden roof', 950, 633],
            'description' => 'The last of the three Outer Court halls hosted imperial banquets and, in the Qing dynasty, the final stage of the civil service examinations. Look behind the hall for the immense marble ramp carved with dragons among clouds.',
        ],
        [
            'name' => 'Palace of Heavenly Purity',
            'chinese_name' => '乾清宫',
            'image' => ['heavenly-purity.jpg', 'The Palace of Heavenly Purity facing its Inner Court courtyard', 950, 488],
            'description' => 'Once the emperor’s residence and later a place for official audiences, this palace introduces the more intimate scale of the Inner Court. From the designated viewing area, look for the inscribed plaque above the throne if sightlines permit.',
        ],
        [
            'name' => 'Imperial Garden',
            'chinese_name' => '御花园',
            'image' => ['imperial-garden.jpg', 'The Pavilion of Myriad Springtimes in the Imperial Garden', 950, 712],
            'description' => 'Near the north end of the palace, the Imperial Garden brings together old cypresses, ornamental rockwork and small pavilions. Take time to look down at the pebble paths and up at the elaborate rooflines before continuing toward the north exit.',
        ],
        [
            'name' => 'Treasure Gallery',
            'chinese_name' => '珍宝馆',
            'image' => ['treasure-interior.jpg', 'Stone Drum Exhibition Hall in the Palace of Tranquil Longevity section', 950, 634],
            'description' => 'Head to the northeast sector for imperial jade, goldwork and other court objects displayed around the Palace of Tranquil Longevity. The same ticket also covers the Stone Drum Gallery and the Qing Imperial Opera gallery in this part of the complex.',
            'admission' => 'Separate CNY 10 ticket',
        ],
    ],
    'highlights_note' => 'Historic halls are typically viewed from courtyards or designated doorways. Follow signs for detours: the museum announced restoration of the Gate of Supreme Harmony from 3 August 2026.',
    'origin' => require __DIR__ . '/_centre.php',
    'locations' => [[
        'pin' => ['Meridian Gate · South entrance', $map_points[0][3], $map_points[0][4]],
        'address' => 'The Palace Museum, 4 Jingshan Qianjie, Dongcheng District, Beijing 100009, China',
        'chinese_address' => '北京市东城区景山前街4号 故宫博物院（参观入口：午门）',
        'transport' => [
            ['Public transport', 'Take Line 1 to Tian’anmen East or West and follow signs toward Duanmen and Wumen. If you booked the museum only, use East or West Tongzihe Road beside the moat. From Wangfujing (Line 1 or 8), approach via Dong’anmen Street and East Tongzihe Road. Allow extra time for security and pedestrian diversions.'],
            ['Visitor entrance', 'Enter at the Meridian Gate (Wumen), on the south side. Bring the original passport used for your booking.'],
            ['Taxi & ride-hailing', 'Show the driver 午门 and ask for the nearest permitted pedestrian drop-off. Traffic controls can leave a walk to the entrance.'],
            ['Exits', 'Leave at the Gate of Divine Prowess (Shenwumen) to the north, opposite Jingshan Park, or the East Prosperity Gate (Donghuamen).'],
        ],
        'map' => [
            'points' => array_map(static function (array $point) {
                [$name, $label, $kind, $lat, $lon] = $point;
                return compact('name', 'label', 'kind', 'lat', 'lon');
            }, $map_points),
        ],
    ]],
    'best_time' => [
        ['Best Weather', 'April–May and September–October are generally comfortable for outdoor walking.'],
        ['Fewest Crowds', 'Try a weekday in November or December, or a winter weekday outside holiday periods.'],
        ['Peak Periods', 'Expect heavier demand around Lunar New Year, early May, July–August and National Day Golden Week in early October.'],
        ['Best Time of Day', 'Choose a weekday morning slot and allow time for the security queue before opening.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'moderate'], ['Mar', 'low'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'low'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', 'About 2 hours', 'Follow the central axis from the Meridian Gate through the ceremonial halls to the Imperial Garden.'],
        ['Classic Visit', '3–4 hours', 'Add a side court or one ticketed gallery to the central route, with time for photos and a break.'],
        ['In-depth Visit', '5–6 hours', 'Allow most of a day for side courts, both ticketed galleries and exhibitions open on your date.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Season', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['Peak · Apr 1–Oct 31', '08:30', '16:00', '17:00'],
            ['Off season · Nov 1–Mar 31', '08:30', '15:30', '16:30'],
        ],
        'notes' => [
            'Usually open Tuesday–Sunday. Mondays may open on national holidays. Chinese New Year’s Eve is an exception in the museum’s published schedule. Check museum notices for your date.',
        ],
    ],
    'tickets' => [
        'status' => 'official',
        'prices' => [
            'title' => 'Admission per visitor',
            'columns' => ['Ticket', 'Price'],
            'rows' => [
                ['Adult · Apr 1–Oct 31', 'CNY 60'],
                ['Adult · Nov 1–Mar 31', 'CNY 40'],
                ['Treasure Gallery add-on', 'CNY 10'],
                ['Gallery of Clocks add-on', 'CNY 10'],
            ],
            'notes' => [
                'Visitors aged 60 and over qualify for half-price admission with valid ID. Eligible students aged 18 or over may qualify for CNY 20 with proof of study. Free under-18 admission under the nationality rule applies to eligible Chinese citizens and foreign permanent residents of China. Check the museum’s policy for exemptions and proof before reserving.',
            ],
        ],
        'notes' => [
            'Book in advance. Tickets go on sale seven days before the visit at 20:00 Beijing time. All tickets are sold in advance.',
            'The official site has an English interface. Sign in by email verification, enter your passport number and bring the same original passport to the gate.',
            'The official checkout lists international bank cards, WeChat Pay and Alipay. It also lists a request for on-site payment tied to an advance booking. Contact the museum if you need help with payment or passport entry.',
        ],
        'links' => [
            ['type' => 'official', 'label' => 'Book Official Tickets', 'url' => 'https://bookingticket.dpm.org.cn/'],
        ],
        'email' => 'bookingticket@dpm.org.cn',
    ],
    'tips' => [
        ['✓', 'Passport & identification', 'Keep the original passport used for your booking handy at the ticket check.'],
        ['¥', 'Payment', 'The official booking site lists international bank card and WeChat Pay or Alipay options.'],
        ['♫', 'English audio guides', 'Ask for an English audio guide at the rental desk and check where to return it before leaving.'],
        ['♿︎', 'Accessibility', 'Use the accessible lane at the Meridian Gate. Ask staff for the step-free route around stairs and uneven paving.'],
        ['✓', 'Security checks', 'Expect a bag check. Visitors without bags may use the no-bag lane when available.'],
        ['↧', 'Luggage storage', 'Store large luggage at the Visitor Service Center west of Duanmen Square before joining the Meridian Gate queue.'],
        ['◉', 'Photography', 'Inside galleries, put away flash, tripods and selfie sticks. Follow signs and staff instructions.'],
        ['☕︎', 'Food & drinks', 'Dining and drink stops are marked on the museum’s service map. Eat outside exhibition halls.'],
        ['☀', 'Weather & clothing', 'Wear shoes suited to uneven paving. Bring sun protection in summer and warm layers for exposed winter courtyards.'],
        ['ℹ', 'Visitor facilities', 'The museum’s service map marks toilets, baby-care rooms and first aid.'],
    ],
    'sources' => [
        ['Palace Museum · opening hours, prices, visitor trails and service map', 'https://intl.dpm.org.cn/visit.html'],
        ['Palace Museum · official English ticket portal and booking conditions', 'https://bookingticket.dpm.org.cn/'],
        ['Palace Museum · current booking rules and pedestrian access (Chinese)', 'https://www.dpm.org.cn/subject_booking/index.html'],
        ['Palace Museum · transport and visitor services (Chinese)', 'https://www.dpm.org.cn/Visit.html'],
        ['Palace Museum · visitor conduct, photography and security (Chinese)', 'https://www.dpm.org.cn/singles_detail/259831.html'],
        ['Palace Museum · accessible routes and visitor services', 'https://intl.dpm.org.cn/news/detail/98243.html'],
        ['Palace Museum · palace history and architecture', 'https://intl.dpm.org.cn/about_us/126.html'],
        ['Palace Museum · Treasure Gallery access', 'https://intl.dpm.org.cn/galleries/details/319.html'],
        ['Palace Museum · Gate of Supreme Harmony restoration', 'https://intl.dpm.org.cn/news/detail/148654.html'],
        ['Palace Museum · gallery and restoration notices', 'https://intl.dpm.org.cn/exhibition/whats_on'],
        ['UNESCO · Imperial Palaces of the Ming and Qing Dynasties', 'https://whc.unesco.org/en/list/439/'],
        ['China Bound · Beijing weather and travel seasons', 'https://www.chinabound.cn/s/202607/20/WS6a5dc7b6498e23165e0710c5/best-time-to-visit.html'],
        ['TravelChinaGuide · Forbidden City seasonal crowd context', 'https://www.travelchinaguide.com/attraction/beijing/forbidden-city/faq.htm'],
    ],
    'last_verified' => '2026-12-11',
    'photo_credits' => require __DIR__ . '/forbidden-city/photo-credits.php',
];
