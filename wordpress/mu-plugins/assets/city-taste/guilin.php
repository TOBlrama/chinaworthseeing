<?php
/** Guilin food, culture and media. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'guilin',
    'title' => 'Taste & Experience the City',
    'subtitle' => 'Local Flavors and Everyday Culture',
    'hero' => [
        'file' => 'hero.jpg',
        'small' => 'hero-small.jpg',
        'width' => 1200,
        'height' => 750,
        'alt' => '',
    ],
    'sections' => [
        [
            'layout' => 'food',
            'carousel' => true,
            'title' => 'Food',
            'intro' => 'Try rice noodles for breakfast, sip Gongcheng oil tea, and leave room for Yangshuo beer fish or Lipu taro with pork belly.',
            'items' => [
                [
                    'title' => 'Guilin Rice Noodles',
                    'local_name' => '桂林米粉',
                    'description' => 'Round rice noodles are dressed with a savoury braising sauce and often topped with sliced meat and crunchy soybeans. Add pickles or chilli to taste.',
                    'media' => [
                        'file' => 'rice-noodles.jpg',
                        'width' => 500,
                        'height' => 375,
                        'alt' => 'A bowl of Guilin rice noodles',
                        'credit' => ['gigijin', 'https://commons.wikimedia.org/wiki/File:%E6%A1%82%E6%9E%97%E7%B1%B3%E7%B2%89(Guilin_Rice_Noodle_).jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Gongcheng Oil Tea',
                    'local_name' => '恭城油茶',
                    'description' => 'A traditional tea-based drink from Gongcheng, made by pounding tea leaves with ginger and other ingredients. Savory, fragrant, and distinctive, it offers a unique taste of local Guangxi food culture.',
                    'media' => [
                        'file' => 'gongcheng-oil-tea.jpg',
                        'width' => 320,
                        'height' => 240,
                        'alt' => 'A pot of Gongcheng oil tea surrounded by ginger, tea leaves, and crunchy toppings',
                        'credit' => ['Guilin Culture and Tourism guide on Tongcheng Travel', 'https://www.ly.com/scenery/zhuanti/guilin2022PC'],
                    ],
                ],
                [
                    'title' => 'Yangshuo Beer Fish',
                    'local_name' => '阳朔啤酒鱼',
                    'description' => 'Local cooks simmer fish in beer with tomatoes, peppers and aromatics. The sauce is tangy and savoury, and whole fish usually come with bones.',
                    'media' => [
                        'file' => 'beer-fish.jpg',
                        'width' => 1200,
                        'height' => 900,
                        'alt' => 'Whole beer-braised fish with vegetables in Yangshuo',
                        'credit' => ['Filipe Fortes', 'https://commons.wikimedia.org/wiki/File:Pijiu_Yu_(Beer_fish)_(253141965).jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Lipu Taro with Pork Belly',
                    'local_name' => '荔浦芋扣肉',
                    'description' => 'A classic Guangxi dish made with layers of pork belly and Lipu taro, steamed until rich and tender. The taro absorbs the savory juices of the meat, creating a soft and flavorful texture.',
                    'media' => [
                        'file' => 'lipu-taro-pork-belly.jpg',
                        'width' => 372,
                        'height' => 380,
                        'alt' => 'A platter of layered Lipu taro and pork belly with a glossy sauce and chopped scallions',
                        'credit' => ['Guilin Culture and Tourism guide on Tongcheng Travel', 'https://www.ly.com/scenery/zhuanti/guilin2022PC'],
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Set aside time in Yangshuo for an outdoor show after dark or a bamboo raft ride among the karst hills.',
            'items' => [
                [
                    'title' => 'Impression Liu Sanjie',
                    'local_name' => '印象·刘三姐',
                    'description' => 'A spectacular nighttime performance set against the natural landscape of Guilin. With mountains, water, music, and folk culture as its stage, it offers a memorable glimpse into the region’s artistic spirit.',
                    'media' => [
                        'file' => 'liu-sanjie.jpg',
                        'width' => 960,
                        'height' => 643,
                        'alt' => 'Performers and coloured lights on the river during Impression Liu Sanjie',
                        'credit' => ['nekonoir', 'https://commons.wikimedia.org/wiki/File:China_-_Impression_Liu_Sanjie.jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Yulong River Bamboo Rafting',
                    'local_name' => '遇龙河竹筏漂流',
                    'description' => 'Drift along the Yulong River on a traditional bamboo raft, surrounded by karst peaks, green fields, and peaceful countryside scenery. It is one of the most relaxing and iconic experiences in Yangshuo.',
                    'media' => [
                        'file' => 'yulong-river-bamboo-rafting.jpg',
                        'width' => 960,
                        'height' => 638,
                        'alt' => 'Bamboo rafts on the Yulong River between karst peaks near Yangshuo',
                        'credit' => ['Jakub Hałun', 'https://commons.wikimedia.org/wiki/File:20090502_Yangshuo_Yulong_River_6125.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
            ],
        ],
    ],
];
