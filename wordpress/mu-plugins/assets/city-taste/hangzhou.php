<?php
/** Hangzhou food, culture and media. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'hangzhou',
    'title' => 'Taste & Experience the City',
    'subtitle' => 'Local Flavors and Everyday Culture',
    'hero' => [
        'file' => 'hero-dingsheng.webp',
        'small' => 'hero-dingsheng-small.webp',
        'width' => 1200,
        'height' => 750,
        'alt' => '',
    ],
    'sections' => [
        [
            'layout' => 'food',
            'carousel' => true,
            'title' => 'Food',
            'intro' => 'Try a steamed rice cake or a bowl of lotus root pudding, then sit down for slow-braised Dongpo pork or shrimp cooked with Longjing tea.',
            'items' => [
                [
                    'title' => 'Dingsheng Cake',
                    'local_name' => '定胜糕',
                    'description' => 'This steamed rice-flour cake is gently sweet and often has a red-bean centre. Its name is associated with good wishes for success.',
                    'media' => [
                        'file' => 'dingsheng-cake.webp',
                        'width' => 1200,
                        'height' => 792,
                        'alt' => 'Pink Dingsheng rice cakes with embossed characters served beside a cup of tea',
                        'credit' => ['Dat Viet Tour', 'https://datviettour.com.vn/tin-tuc/trai-nghiem-gi-thu-vi-khi-di-du-lich-hang-chau-trung-quoc'],
                    ],
                ],
                [
                    'title' => 'West Lake Lotus Root Pudding',
                    'local_name' => '西湖藕粉',
                    'description' => 'A traditional Hangzhou delicacy made from lotus root starch. Mixed with hot water, it forms a smooth, translucent pudding with a delicate sweetness, often topped with dried osmanthus flowers.',
                    'media' => [
                        'file' => 'west-lake-lotus-root-pudding.webp',
                        'width' => 1000,
                        'height' => 1200,
                        'alt' => 'Two bowls of translucent lotus root pudding topped with osmanthus flowers',
                    ],
                ],
                [
                    'title' => 'Dongpo Pork',
                    'local_name' => '东坡肉',
                    'description' => 'Thick cubes of pork belly are braised slowly with soy and rice wine until tender. The rich, lightly sweet sauce is especially good over plain rice.',
                    'media' => [
                        'file' => 'dongpo-pork-braised.webp',
                        'width' => 992,
                        'height' => 1072,
                        'alt' => 'A piece of braised Dongpo pork belly in a dark sauce with scallion garnish',
                    ],
                ],
                [
                    'title' => 'Longjing Shrimp',
                    'local_name' => '龙井虾仁',
                    'description' => 'Shelled shrimp are cooked with Longjing green tea. The tea lends a delicate aroma to the sweet shrimp without a heavy sauce.',
                    'media' => [
                        'file' => 'longjing-shrimp.webp',
                        'width' => 900,
                        'height' => 1200,
                        'alt' => 'Longjing shrimp flecked with tea leaves at Zhi Wei Guan in Hangzhou',
                        'credit' => ['Gu0427', 'https://commons.wikimedia.org/wiki/File:Zhi_Wei_Guan,_Longjing_Shrimps.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Taste Hangzhou’s Longjing green tea and take a traditional wooden rowboat across West Lake.',
            'items' => [
                [
                    'title' => 'Longjing Tea',
                    'local_name' => '龙井茶',
                    'description' => 'Flat green leaves are shaped during pan-firing, which brings out a toasted aroma. Visit the tea museum or taste a cup near the gardens and watch the leaves open in the glass.',
                    'media' => [
                        'file' => 'longjing-tea.webp',
                        'width' => 500,
                        'height' => 375,
                        'alt' => 'Terraced tea plants in Longjing, Hangzhou',
                        'credit' => ['Wishva de Silva', 'https://commons.wikimedia.org/wiki/File:Tea_plantations_in_Longjing,_Hangzhou.jpg', 'CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0/'],
                    ],
                ],
                [
                    'title' => 'Traditional West Lake Boat Ride',
                    'local_name' => '西湖手划船',
                    'description' => 'Glide across West Lake in a traditional wooden rowboat, passing ancient stone bridges and willow-lined shores while enjoying the peaceful charm of Hangzhou.',
                    'media' => [
                        'file' => 'west-lake-rowboat.webp',
                        'width' => 1200,
                        'height' => 796,
                        'alt' => 'A wooden rowboat on West Lake with a pavilion and willow trees behind it',
                    ],
                ],
            ],
        ],
    ],
];
