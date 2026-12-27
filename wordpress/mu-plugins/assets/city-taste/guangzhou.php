<?php
/** Guangzhou food, culture and media. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'guangzhou',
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
            'intro' => 'Share a basket of dumplings and some rice rolls at tea, then try gentle poached chicken or rice cooked in a clay pot.',
            'items' => [
                [
                    'title' => 'Shrimp Dumplings',
                    'local_name' => '虾饺',
                    'description' => 'Har gow wrap juicy shrimp in thin, translucent starch skins and are steamed in small baskets. The pleats and springy shrimp are a classic part of a dim sum meal.',
                    'media' => [
                        'file' => 'har-gow.webp',
                        'width' => 1200,
                        'height' => 675,
                        'alt' => 'Rabbit-shaped shrimp dumplings served in Liwan, Guangzhou',
                        'credit' => ['mmmmngai@rogers.com', 'https://commons.wikimedia.org/wiki/File:2018_%E5%BB%A3%E5%B7%9E_%E8%8D%94%E6%B9%BE_%E5%85%94%E4%BB%94%E9%A4%83.jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Cantonese Rice Rolls',
                    'local_name' => '肠粉',
                    'description' => 'Steamed sheets of rice batter wrap shrimp, beef or other fillings. The rolls are silky with a splash of soy sauce. Try the red-rice version for a crisp centre.',
                    'media' => [
                        'file' => 'rice-rolls.webp',
                        'width' => 1200,
                        'height' => 900,
                        'alt' => 'Red rice noodle rolls at Panxi Restaurant in Liwan, Guangzhou',
                        'credit' => ['MeiOLA 2290 WMENSZ', 'https://commons.wikimedia.org/wiki/File:GD_%E5%BB%A3%E6%9D%B1_Guangdong_%E5%BB%A3%E5%B7%9E_Guangzhou_%E8%8D%94%E7%81%A3%E5%8D%80_Liwan_%E9%BE%8D%E6%B4%A5%E8%A5%BF%E8%B7%AF_Longjin_West_Road_shop_%E6%B3%AE%E6%BA%AA%E9%85%92%E5%AE%B6_Pan_Xi_Restaurant_%E9%BB%9E%E5%BF%83_dim_sum_%E7%B4%85%E7%B1%B3%E8%85%B8%E7%B2%89%E5%8D%B7_red_rice_rolls_June_2025_R12S_06.jpg', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/'],
                    ],
                ],
                [
                    'title' => 'White-Cut Chicken',
                    'local_name' => '白切鸡',
                    'description' => 'Gently poached chicken is chopped and served with a ginger-scallion dip. The mild cooking keeps the meat tender and the flavour clean.',
                    'media' => [
                        'file' => 'white-cut-chicken.webp',
                        'width' => 1200,
                        'height' => 1194,
                        'alt' => 'Chopped poached chicken on a blue-rimmed plate with bowls of ginger-scallion dip',
                        'credit' => ['User-provided photo. Restaurant reference: MICHELIN Guide', 'https://guide.michelin.com/sg/zh_CN/guangdong-province/guangzhou/restaurant/wen-ji-yixinji'],
                    ],
                ],
                [
                    'title' => 'Claypot Rice',
                    'local_name' => '煲仔饭',
                    'description' => 'Rice is cooked in an earthenware pot under toppings such as cured sausage or chicken. Add seasoned soy sauce and scrape up the crisp layer at the bottom.',
                    'media' => [
                        'file' => 'claypot-rice.webp',
                        'width' => 1198,
                        'height' => 1200,
                        'alt' => 'Claypot rice topped with Chinese sausage, cured meats and sliced scallions',
                        'credit' => ['Chao Ji Claypot Rice (Liwan) / MICHELIN Guide', 'https://guide.michelin.com/us/en/guangdong-province/guangzhou/restaurant/chao-ji-claypot-rice-liwan'],
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Explore the music and stagecraft of Cantonese opera, then discover a winter tradition that fills the city with flowers.',
            'items' => [
                [
                    'title' => 'Cantonese Opera',
                    'local_name' => '粤剧',
                    'description' => 'The opera combines Cantonese singing, percussion and stylised movement. See costumes and stage objects at the Cantonese Opera Art Museum, and check programmes for a live performance.',
                    'media' => [
                        'file' => 'cantonese-opera-performance.webp',
                        'width' => 1200,
                        'height' => 793,
                        'alt' => 'Cantonese opera performers in red and pink costumes at the Hong Xiannu Grand Theatre in Guangzhou',
                        'credit' => ['Huang Zhouhui and Wen Yao / Yangcheng Evening News via Sina', 'https://k.sina.com.cn/article_5787187353_158f1789902001kmlz.html'],
                    ],
                ],
                [
                    'title' => 'Spring Festival Flower Markets',
                    'local_name' => '迎春花市',
                    'description' => 'Before Lunar New Year, browse shops and stalls selling blossoms and potted kumquat trees. The markets are seasonal, so check the dates if you want to see them.',
                    'media' => [
                        'file' => 'flower-markets.webp',
                        'width' => 1200,
                        'height' => 900,
                        'alt' => 'Stalls selling flowers at Guangzhou’s Spring Festival flower market',
                        'credit' => ['Yuyu', 'https://commons.wikimedia.org/wiki/File:CNY_Fair_Canton_2010.jpg', 'CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0/'],
                    ],
                ],
            ],
        ],
    ],
];
