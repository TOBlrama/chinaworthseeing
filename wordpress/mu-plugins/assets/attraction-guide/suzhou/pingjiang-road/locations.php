<?php
if (!defined('ABSPATH')) { exit; }

// WGS84 walking arrival points read from the OpenStreetMap basemap.
// The boarding area is on the east bank about 50 m south of Baita East Road.
return [
    'south' => [
        'name' => 'Pingjiang Road South',
        'pin' => ['Ganjiang East Road junction', 31.31142, 120.63066],
        'address' => 'Pingjiang Road at Ganjiang East Road, Gusu District, Suzhou, Jiangsu, China',
        'chinese_address' => '江苏省苏州市姑苏区平江路与干将东路交叉口（平江路南口）',
        'transport' => [
            ['Metro Line 1', 'Use Exit 3 at Xiangmen (相门). Walk west along the north side of Ganjiang East Road for about 5 minutes, then turn north onto the canal-side street.'],
            ['From Suzhou Railway Station', 'Take Line 4 towards Tongli to Leqiao (乐桥). Change to Line 1 towards Zhongnan Street and get off at Xiangmen.'],
            ['Taxi and ride-hailing', 'Use the south approach at Ganjiang East Road as your destination. Continue into the historic street on foot.'],
        ],
    ],
    'xuanqiao-lane' => [
        'name' => 'Xuanqiao Lane',
        'pin' => ['Mid-route canal crossing', 31.31719, 120.62929],
        'address' => 'Xuanqiao Lane at Pingjiang Road, Gusu District, Suzhou, Jiangsu, China',
        'chinese_address' => '江苏省苏州市姑苏区平江路与悬桥巷交叉口',
        'transport' => [
            ['Metro Line 6', 'Leave Xuanqiaoxiang (悬桥巷) station by Exit 2. Follow Xuanqiao Lane east to the canal and cross the footbridge to Pingjiang Road. Allow about 8–10 minutes.'],
            ['On foot', 'Turn north for Baita East Road and the hand-rowed boat dock, or head south along the canal for Zhongzhangjia Lane and the museums.'],
        ],
    ],
    'baojili' => [
        'name' => 'Baojili Bridge Dock',
        'pin' => ['Hand-rowed boats near Baita East Road', 31.32066, 120.62846],
        'address' => 'Pingjiang Road, about 50 m south of Baita East Road, Gusu District, Suzhou, Jiangsu, China',
        'chinese_address' => '江苏省苏州市姑苏区平江路保吉利桥码头（白塔东路口往南约50米）',
        'transport' => [
            ['Metro Line 6', 'From Xuanqiaoxiang (悬桥巷) Exit 2, walk east to Pingjiang Road, then north along the canal towards Baita East Road. Look for the boarding area about 50 m before the junction.'],
            ['From the garden area', 'From the Humble Administrator’s Garden, join Pingjiang Road from Dongbei Street and follow the canal south. Cross Baita East Road to reach the dock.'],
        ],
    ],
];
