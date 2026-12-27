<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 visitor arrival points. The ticket office and Metro guidance are listed separately.
return [
    'hubin' => [
        'name' => 'Hubin Lakefront',
        'pin' => ['East shore · Lakeside Third Park', 30.256004, 120.157122],
        'address' => 'Lakeside Third Park, Hubin Road at Pinghai Road, Shangcheng District, Hangzhou, Zhejiang, China',
        'chinese_address' => '浙江省杭州市上城区湖滨路与平海路交汇处 湖滨三公园',
        'transport' => [
            ['Public transport', 'Take Metro Line 1 to Longxiangqiao (龙翔桥). Walk west along Pinghai Road towards the water for about five minutes. Line 1 also runs from Hangzhou East Railway Station to Longxiangqiao without a change.'],
            ['Boat departure', 'Follow the shore north to Fifth Park Pier (五公园码头), 41 Hubin Road, for the island-landing service. Check the departure pier on your ticket or ask at the counter.'],
        ],
        'summary' => ['tickets' => 'Island-landing cruises'],
        'tickets' => [
            'status' => 'third_party',
            'prices' => [
                'title' => 'Island-landing boat to Three Pools Mirroring the Moon',
                'columns' => ['Round trip', 'Adult fare'],
                'rows' => [
                    ['Standard leisure boat', 'CNY 55'],
                    ['Luxury, painted or electric boat', 'CNY 70'],
                ],
                'notes' => ['Published pier fares include CNY 20 island admission. The operator lists half fare for children from 1.2 to 1.5 m. Check which boats and return piers are available that day.'],
            ],
            'notes' => [
                'Ask at the pier ticket office for the island-landing service (上岛游). Fifth Park Pier lists +86 571 8702 8153 for enquiries. Trip.com sells a luxury boat ticket with island entry and may require sign-in. Check the boarding pier and return options on your chosen ticket.',
            ],
            'links' => [
                ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/west-lake-cruise-boats-13253197/'],
            ],
        ],
    ],
    'broken-bridge' => [
        'name' => 'Broken Bridge',
        'pin' => ['North shore · Bai Causeway', 30.26056, 120.14676],
        'address' => 'Broken Bridge, east end of Bai Causeway by Beishan Street, Xihu District, Hangzhou, Zhejiang, China',
        'chinese_address' => '浙江省杭州市西湖区北山街 白堤东端（断桥残雪）',
        'transport' => [
            ['Public transport', 'Take Metro Line 1 or 2 to Fengqi Road (凤起路). Walk west along Fengqi Road towards the lake, then follow the shore west along Beishan Street to Broken Bridge. Allow about 20–25 minutes on foot.'],
            ['Walking route', 'Cross Broken Bridge onto Bai Causeway and continue towards Gushan. For a shorter walk, start from Hubin and turn back at the bridge.'],
        ],
    ],
    'leifeng-pagoda' => [
        'name' => 'Leifeng Pagoda',
        'pin' => ['South shore · Nanshan Road approach', 30.23278, 120.14502],
        'address' => 'Leifeng Pagoda Scenic Area entrance, 15 Nanshan Road, Xihu District, Hangzhou, Zhejiang, China',
        'chinese_address' => '浙江省杭州市西湖区南山路15号 雷峰塔景区入口',
        'transport' => [
            ['Public transport', 'From the Longxiangqiao area, take bus 4 towards the south shore and get off at Jingsi (净寺). Follow signs to the pagoda entrance on Nanshan Road opposite Jingci Temple. Check the stop list before boarding.'],
            ['On foot', 'From Changqiao Park, follow Nanshan Road west to the signed visitor entrance. The fenced attraction has its own ticket gate.'],
        ],
        'summary' => ['tickets' => 'Separate tower admission'],
        'tickets' => [
            'prices' => [
                'title' => 'Leifeng Pagoda tickets',
                'columns' => ['Admission', 'Price'],
                'rows' => [
                    ['Standard adult', 'CNY 40'],
                ],
                'notes' => ['Discounted and free tickets have separate eligibility rules. Ask the venue what proof it accepts for your ticket type.'],
            ],
            'notes' => [
                'West Lake Tourism (西湖旅游) lists pagoda tickets in its WeChat Scenic Area Tickets menu. If you are travelling on a foreign passport, ask the ticket office about same-day admission or call +86 571 8798 2111 before visiting. Passport acceptance in the official WeChat flow and payment options have yet to be confirmed.',
                'Trip.com lists combination tickets, including Leifeng Pagoda with Yue Fei Temple. Sign in to see the booking requirements for your chosen product.',
            ],
            'links' => [
                ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/leifeng-tower-75764/'],
            ],
        ],
    ],
];
