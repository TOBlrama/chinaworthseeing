<?php
/** Content and media for the Beijing food and culture guide. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'beijing',
    'title' => 'Taste & Experience the City',
    'subtitle' => 'Local Flavors and Everyday Culture',
    'hero' => [
        'file' => 'hero.webp',
        'small' => 'hero-small.webp',
        'width' => 1200,
        'height' => 750,
        'alt' => '',
    ],
    'sections' => [
        [
            'layout' => 'food',
            'carousel' => true,
            'title' => 'Food',
            'intro' => 'Try a classic Beijing breakfast, stop for a sweet snack or gather around a table for roast duck and a bubbling copper hot pot.',
            'items' => [
                [
                    'title' => 'Lvdagun',
                    'local_name' => '驴打滚',
                    'description' => 'A traditional Beijing snack made from glutinous rice, filled with sweet red bean paste and coated in roasted soybean flour. It has a soft, chewy texture and a mildly sweet, nutty flavor.',
                    'media' => [
                        'file' => 'lvdagun.webp', 'width' => 960, 'height' => 720,
                        'alt' => 'Soybean-dusted glutinous rice rolls on a patterned plate',
                        'credit' => ['ZhengZhou', 'https://commons.wikimedia.org/wiki/File:Lyu_Da_Gun.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
                [
                    'title' => 'Douzhi',
                    'local_name' => '豆汁',
                    'description' => 'A traditional Beijing drink made from fermented mung bean liquid. Known for its distinctive sour flavor, it is often enjoyed with crispy fried dough rings and pickled vegetables.',
                    'media' => [
                        'file' => 'douzhi.webp', 'width' => 1100, 'height' => 733,
                        'alt' => 'A bowl of douzhi beside a fried dough ring',
                        'credit' => ['N509FZ', 'https://commons.wikimedia.org/wiki/File:Douzhir_at_Huguosi_Snacks,_Beijing_(20180728170403).jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
                [
                    'title' => 'Peking Duck',
                    'local_name' => '北京烤鸭',
                    'description' => 'Beijing\'s iconic roasted duck, celebrated for its crispy skin and tender meat. It is traditionally served with thin pancakes, scallions, cucumber and sweet bean sauce.',
                    'media' => [
                        'file' => 'peking-duck.webp', 'width' => 960, 'height' => 640,
                        'alt' => 'A chef carving a glossy roast duck at the table',
                        'credit' => ['City Foodsters', 'https://commons.wikimedia.org/wiki/File:Peking_Duck,_2014_(01).jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
                    ],
                ],
                [
                    'title' => 'Beijing-Style Hot Pot',
                    'local_name' => '老北京涮羊肉',
                    'description' => 'A traditional dining experience featuring thinly sliced mutton cooked in a copper hot pot with clear broth and served with a rich sesame dipping sauce.',
                    'media' => [
                        'file' => 'hot-pot.webp', 'width' => 1100, 'height' => 825,
                        'alt' => 'Thin slices of mutton arranged on a serving plate for hot pot',
                        'credit' => ['ZhengZhou', 'https://commons.wikimedia.org/wiki/File:Instant-boiled_mutton_of_Beijing.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Spend an evening at the theater and see two traditions that have shaped Beijing’s performing arts.',
            'items' => [
                [
                    'title' => 'Peking Opera',
                    'local_name' => '京剧',
                    'description' => 'A traditional Chinese performing art combining singing, dialogue, stylized movements and elaborate costumes. Its distinctive facial makeup and theatrical storytelling offer a glimpse into China\'s cultural heritage.',
                    'media' => [
                        'file' => 'peking-opera.webp', 'width' => 1280, 'height' => 848,
                        'alt' => 'A Peking opera performer in embroidered armor and a red headdress poses at Shanghai’s Tianchan Theatre',
                        'credit' => ['陈文', 'https://commons.wikimedia.org/wiki/File:Li_Cunxiao_Peking_opera_1.jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
                    ],
                ],
                [
                    'title' => 'Xiangsheng — Chinese Crosstalk',
                    'local_name' => '相声',
                    'description' => 'A traditional form of Chinese comedy featuring witty dialogue, storytelling and wordplay. Closely associated with Beijing\'s everyday culture, it showcases the humor and linguistic creativity of northern China.',
                    'media' => [
                        'file' => 'xiangsheng.webp', 'width' => 960, 'height' => 679,
                        'alt' => 'Yang Guibao and Gu Xin performing xiangsheng in purple gowns at two microphones',
                        'credit' => ['Augoustoshai', 'https://commons.wikimedia.org/wiki/File:%E6%9D%82%E5%AD%A6%E5%94%B1144334.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
            ],
        ],
    ],
];
