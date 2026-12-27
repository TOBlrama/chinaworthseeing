<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 points from OpenStreetMap. The third village pin marks the village itself.
return [
    'ticket-office' => [
        'name' => 'Longji Main Ticket Office',
        'pin' => ['Heping · Scenic area entrance', 25.7274429, 110.0675046],
        'address' => 'Longji Rice Terraces Scenic Area Ticket Office, near the G321 junction, Longji Town, Longsheng County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市龙胜各族自治县龙脊镇龙脊梯田风景名胜区售票处（和平入口）',
        'transport' => [
            ['Public transport', 'Take a coach from Guilin Qintan Passenger Station (琴潭汽车客运站) to Longsheng (龙胜), then change to a village-bound minibus. Ask whether it stops at the ticket office and continues to your village.'],
            ['Onward travel', 'The ticket office is at the road entrance. Allow extra time for the mountain drive to your village. On busy dates, follow staff instructions about transfers and parking.'],
        ],
    ],
    'pingan' => [
        'name' => 'Ping’an Zhuang Village',
        'pin' => ['Village car park', 25.7558682, 110.1249531],
        'address' => 'Ping’an Village Car Park, Longji Town, Longsheng County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市龙胜各族自治县龙脊镇平安村平安寨停车场',
        'transport' => [
            ['Public transport', 'At Longsheng Bus Station, ask for the minibus to Ping’an (平安). Check the return time before boarding. From the village car park, follow the steps up through the houses.'],
            ['Local shuttle', 'A separately priced sightseeing shuttle serves the Nine Dragons and Five Tigers side when running. The Seven Stars viewpoint still involves walking.'],
        ],
    ],
    'dazhai' => [
        'name' => 'Jinkeng Dazhai',
        'pin' => ['Dazhai car park · Cable car', 25.8076783, 110.1583095],
        'address' => 'Jinkeng Dazhai Car Park, Hedai Road, Longji Town, Longsheng County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市龙胜各族自治县龙脊镇和大线金坑大寨停车场',
        'transport' => [
            ['Public transport', 'Look for a direct coach from Guilin to Dazhai (大寨), or change at Longsheng Bus Station for a Dazhai minibus. The direct trip from Guilin Railway Station takes about 2½ hours by road. Confirm both pickup and return when booking.'],
            ['At the car park', 'Follow signs to the cable car for Golden Buddha Peak. Ask your guesthouse about a pickup if you are staying uphill in Tiantouzhai (田头寨).'],
        ],
        'summary' => ['tickets' => 'Optional cable car to Golden Buddha Peak'],
        'tickets' => [
            'prices' => [
                'title' => 'Golden Buddha Peak cable car', 'columns' => ['Ticket', 'Adult price'],
                'rows' => [['Round trip', 'Around CNY 100']],
                'notes' => ['Guangxi’s tourism department advertised CNY 98 for the October 2026 holiday. Current listings vary by date and seller. Check whether your order is cable car only or includes scenic area admission.'],
            ],
            'notes' => ['On the Trip.com listing, select the Golden Buddha Peak round-trip cableway product or the separate admission and cableway bundle.'],
        ],
    ],
    'ancient-village' => [
        'name' => 'Longji Ancient Zhuang Village',
        'pin' => ['Longji Village · Historic lanes', 25.7487797, 110.1091272],
        'address' => 'Longji Ancient Zhuang Village, Longji Village, Longji Town, Longsheng County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市龙胜各族自治县龙脊镇龙脊村龙脊古壮寨停车场',
        'transport' => [
            ['From the main gate', 'Arrange a local transfer or ask staff about the service to Guzhuangzhai (古壮寨). A rural route to the village car park was proposed in December 2026. Confirm whether it is operating before relying on it.'],
            ['At the village', 'Ask your driver for the Ancient Zhuang Village car park. The map marks Longji Village above the road. The lanes and terraces are best explored on foot.'],
        ],
    ],
];
