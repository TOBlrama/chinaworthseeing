<?php
/** Content and media for the Shanghai food and culture guide. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'shanghai',
    'title' => 'Taste & Experience the City',
    'subtitle' => 'Local Flavors and Everyday Culture',
    'hero' => [
        'file' => 'hero.webp', 'small' => 'hero-small.webp',
        'width' => 1200, 'height' => 750, 'alt' => '',
    ],
    'sections' => [
        [
            'layout' => 'food',
            'carousel' => true,
            'title' => 'Food',
            'intro' => 'Try a fried pork chop with rice cakes, pick up a pan-fried bun or pause for a bowl of scallion oil noodles or Shanghai-style borscht.',
            'items' => [
                [
                    'title' => 'Fried Pork Chop with Rice Cakes',
                    'local_name' => '排骨年糕',
                    'description' => 'Xian De Lai (鲜得来) is known for this Shanghai snack. A lightly battered fried pork chop comes with chewy glutinous rice cakes and a sweet-savoury sauce.',
                    'media' => [
                        'file' => 'pork-chop-rice-cakes.webp', 'width' => 960, 'height' => 720,
                        'alt' => 'Fried pork chop and glutinous rice cakes from Xian De Lai in Shanghai',
                        'credit' => ['Shwangtianyuan', 'https://commons.wikimedia.org/wiki/File:Xiandelai_Pork_chop_with_Nian_gao-20240106.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
                [
                    'title' => 'Shengjian',
                    'local_name' => '生煎馒头',
                    'description' => 'Pan-fried pork buns with soft tops, golden bases and a juicy centre. Often topped with sesame and scallions, they make a satisfying Shanghai breakfast.',
                    'media' => [
                        'file' => 'shengjian.webp', 'width' => 1200, 'height' => 797,
                        'alt' => 'Shanghai pan-fried buns with sesame and scallions',
                        'credit' => ['INABA Tomoaki', 'https://commons.wikimedia.org/wiki/File:ShengJianBaoShanghaiChina.jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Scallion Oil Noodles',
                    'local_name' => '葱油拌面',
                    'description' => 'Thin noodles tossed with fragrant scallion oil and soy sauce. The fried scallions bring a little crunch. This simple noodle-shop staple makes an easy lunch.',
                    'media' => [
                        'file' => 'noodles.webp', 'width' => 500, 'height' => 375,
                        'alt' => 'Shanghai noodles tossed in scallion oil and soy sauce',
                        'credit' => ['HanWei Huang', 'https://commons.wikimedia.org/wiki/File:Shanghai_oil_noodle.jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Shanghai-Style Borscht',
                    'local_name' => '罗宋汤',
                    'description' => 'Tomatoes give this sweet-tangy soup its red colour. Often simmered with beef and vegetables, luosong tang is a classic of Shanghai’s old-school Western restaurants.',
                    'media' => [
                        'file' => 'borscht.webp', 'width' => 960, 'height' => 720,
                        'alt' => 'A bowl of Shanghai-style borscht at Deda Western Restaurant',
                        'credit' => ['Livelikerw', 'https://commons.wikimedia.org/wiki/File:Shanghai_Russian_Soup.jpg', 'CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0/'],
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Hear Shanghainese on stage, then see the city from a shared bike beside the Huangpu River.',
            'items' => [
                [
                    'title' => 'Shanghai Opera',
                    'local_name' => '沪剧',
                    'description' => 'Known as Huju, this local opera is sung in Shanghainese. The form is known for dramas about ordinary life. Check the programme for a synopsis or surtitles before choosing a performance.',
                    'media' => [
                        'file' => 'opera.webp', 'width' => 1024, 'height' => 683,
                        'alt' => 'Two Huju performers on stage in Thunderstorm',
                        'credit' => ['陈文', 'https://commons.wikimedia.org/wiki/File:Thunderstorm_Shanghai_opera_2.jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
                    ],
                ],
                [
                    'title' => 'Cycling by the Bund',
                    'local_name' => '外滩骑行',
                    'description' => 'Hop on a shared bike near the Bund and explore at your own pace. Pause for views of the Huangpu River and Pudong’s skyline.',
                    'media' => [
                        'file' => 'bund-cycling.webp', 'width' => 1148, 'height' => 1000,
                        'alt' => 'A yellow shared bike by the Huangpu River with the Pudong skyline across the water',
                        'credit' => ['Chris Zhou', 'https://www.pexels.com/photo/skyline-view-from-shanghai-s-bund-with-tower-37964610/', 'Pexels License', 'https://www.pexels.com/license/'],
                    ],
                ],
            ],
        ],
    ],
];
