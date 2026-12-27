<?php
if (!defined('ABSPATH')) { exit; }

// One arrival per map pin. The cruise landing has no separate admission.
return [
    'mopanshan' => [
        'name' => 'Mopanshan Pier',
        'pin' => ['Three-star cruise · Bus stop', 25.1514226, 110.4261566],
        'address' => 'Mopanshan Passenger Terminal, Guimo Road, Lingchuan County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市灵川县桂磨路磨盘山客运港（三星游船）',
        'transport' => [
            ['Public transport', 'Book the dedicated pier bus to Mopanshan (磨盘山). In central Guilin, board at Shizijie (十字街) by the bookshop footbridge, at the stop used by bus 100. Check the pickup time on your reservation.'],
            ['By taxi', 'Show the terminal name to the driver. Allow time to walk from the drop-off point to the ticket hall before boarding.'],
        ],
        'summary' => ['hours' => 'Three-star departures', 'tickets' => 'Three-star cruise to Yangshuo · CNY 215'],
        'schedule' => [['Pier hours', '08:30–11:30'], ['Usual departures', '09:00, 09:30, 10:00, 12:05']],
        'timing' => 'The later sailing runs only on selected dates. Check your boarding time before arranging transport. The pier hours shown here are from the daily notice, not a final boarding time.',
        'prices' => [['Scenic area', 'CNY 54'], ['Boat seat', 'CNY 161'], ['Adult total', 'CNY 215']],
        'extras' => 'A boxed lunch costs CNY 30 extra. Transfers are separate. Child, student and senior discounts may apply to the CNY 54 scenic area fee. Check eligibility and proof of age when booking.',
        'booking' => 'Reserve at least a day ahead. On Trip.com, choose the three-star sailing, date, transfer and meal option. Sign-in may be required. Passport acceptance for this option is unconfirmed.',
        'product' => 'three',
    ],
    'zhujiang' => [
        'name' => 'Zhujiang Pier',
        'pin' => ['Four-star cruise · Ticket office', 25.1300752, 110.4287984],
        'address' => 'Zhujiang Passenger Terminal, off Zhujiang Road, Yanshan District, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市雁山区竹江客运港票务中心（竹江路东侧，四星游船）',
        'transport' => [
            ['Public transport', 'The dedicated pier bus calls at Guilin Railway Station (桂林站) and Shizijie (十字街). Reserve a seat to Zhujiang (竹江). Check the departure and pickup point when booking.'],
            ['Hotel pickup', 'If your order includes a transfer, check the meeting time with the operator. A cruise ticket on its own does not cover the drive to the pier.'],
        ],
        'summary' => ['hours' => 'Four-star departures', 'tickets' => 'Four-star cruise to Yangshuo · CNY 360'],
        'schedule' => [['Pier hours', '08:00–10:00'], ['Usual departures', '08:50, 09:20, 09:50, 10:20']],
        'timing' => 'Scheduled departures vary with demand. Your ticket gives the sailing to plan around. Collect any paper ticket and complete boarding checks before departure.',
        'prices' => [['Scenic area', 'CNY 54'], ['Boat seat', 'CNY 306'], ['Adult total', 'CNY 360']],
        'extras' => 'Four-star boats follow the same scenic stretch with more space on board. Check meal and shuttle arrangements for the fare you select.',
        'booking' => 'Reserve at least a day ahead. On Trip.com, the four-star “Cruise Ticket Only” option offers Passport under ID type. Bring the same passport and check where to collect the ticket.',
        'product' => 'four',
    ],
    'yangdi' => [
        'name' => 'Yangdi Pier',
        'pin' => ['One-way raft to Xingping', 24.9943696, 110.4487965],
        'address' => 'Yangdi Raft Pier, Li River Scenic Area, Yangdi Township, Yangshuo County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市阳朔县杨堤乡漓江景区杨堤排筏码头',
        'transport' => [
            ['Public transport', 'From Yangshuo, take the coach to Yangdi (杨堤) via Putao (葡萄). At Yangdi bus station, follow signs down to the raft pier. Check the last connection before setting off.'],
            ['After the ride', 'The full downstream trip ends at Chaobanshan near Xingping. Plan onward travel from there if you leave a vehicle in Yangdi.'],
        ],
        'summary' => ['hours' => 'Downstream raft sales', 'tickets' => 'Electric raft to Chaobanshan · CNY 255'],
        'schedule' => [['Raft pier', '08:00–17:00'], ['Sales to Xingping', '08:00–16:30']],
        'timing' => 'Allow 80–100 minutes on the water for the 14 km trip. Sales for this route end before the pier closes and may finish earlier if seats sell out.',
        'prices' => [['Scenic area', 'CNY 30'], ['Electric raft', 'CNY 225'], ['Adult total', 'CNY 255']],
        'extras' => 'Per person, one way. Up to four people share a raft. The cheaper Yangdi to Mashan trip ends short of Xingping.',
        'booking' => 'Select Yangdi Pier and check that the destination is Xingping Chaobanshan. Trip.com lists several routes together. Confirm the check-in point and passport requirements before paying. Pier enquiries +86 191 2609 5606.',
        'product' => 'rafts',
    ],
    'chaobanshan' => [
        'name' => 'Chaobanshan Pier',
        'pin' => ['Xingping · Short raft trip', 24.9257063, 110.515638],
        'address' => 'Chaobanshan Raft Pier, Li River Scenic Area, Xingping Town, Yangshuo County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市阳朔县兴坪镇漓江景区朝板山排筏码头',
        'transport' => [
            ['Public transport', 'From Yangshuo Railway Station (阳朔站), take the shuttle towards Xingping Pier (兴坪码头). From Yangshuo town, take bus 802 towards Xingping.'],
            ['Ticket collection', 'Check your voucher first. Some orders require collection at the visitor centre. A sightseeing shuttle links the Xingping raft ticket office and Chaobanshan. The map marks the boarding pier.'],
        ],
        'summary' => ['hours' => 'Xingping raft departures', 'tickets' => 'Electric raft to Nine Horse Fresco Hill and back · CNY 140'],
        'schedule' => [['Raft pier', '08:00–17:30'], ['Short trip sales', '08:00–17:00']],
        'timing' => 'Allow about 50 minutes on the water. The operator calls the turnaround Mashan. Trip.com lists a 16:30 cutoff. Follow the earlier deadline on your voucher and allow time for the shuttle.',
        'prices' => [['Scenic area', 'CNY 15'], ['Electric raft', 'CNY 125'], ['Adult total', 'CNY 140']],
        'extras' => 'Per person for the short return trip. Check whether your ticket includes the sightseeing shuttle. A one-way ride upstream to Yangdi is a separate product.',
        'booking' => 'On Trip.com, select Xingping Chaobanshan Pier and confirm the return route. Sign-in may be required. Passport acceptance is unconfirmed. Pier enquiries +86 773 677 9990.',
        'product' => 'rafts',
    ],
    'xingping' => [
        'name' => 'Xingping Old Town',
        'pin' => ['Bus station · River walk', 24.9207464, 110.527704],
        'address' => 'Xingping Tourist Bus Station, Xingping Town, Yangshuo County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市阳朔县兴坪镇兴坪旅游客运站',
        'transport' => [
            ['Public transport', 'Take the coach from Yangshuo town to Xingping (兴坪). If arriving by high-speed train, get off at Yangshuo Railway Station and ask for the shuttle to Xingping.'],
            ['On foot', 'Walk west through the old streets to the river, then upstream towards Chaobanshan for views of the peaks on the CNY 20 note.'],
        ],
        'summary' => ['tickets' => 'Public river walk · Free'],
        'tickets' => [
            'status' => 'free_open',
            'notes' => ['You can walk the public streets and riverbank without a boat ticket. Visit in daylight and respect any riverside closures. Private photo setups, shuttles and boat rides cost extra.'],
        ],
    ],
    'longtoushan' => [
        'name' => 'Longtoushan Pier',
        'pin' => ['Yangshuo · Cruise arrival', 24.7874314, 110.4971151],
        'address' => 'Longtoushan Pier, Yangshuo Town, Yangshuo County, Guilin, Guangxi, China',
        'chinese_address' => '广西桂林市阳朔县阳朔镇龙头山码头',
        'transport' => [
            ['On arrival', 'The scenic area lists this landing for both cruise classes. Confirm the day’s landing with the crew before arranging a pickup.'],
            ['Public transport', 'Local buses 803 and 808 serve the pier area. For a return to Guilin, check coach connections from Yangshuo bus station. The high-speed railway station is near Xingping, outside Yangshuo town.'],
        ],
    ],
];
