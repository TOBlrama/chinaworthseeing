<?php
/** Xi’an food, culture and media. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'xian',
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
            'intro' => 'Try a filled flatbread and a plate of cool noodles, then sit down for a hearty bowl of paomo or hand-stretched biangbiang noodles.',
            'items' => [
                [
                    'title' => 'Roujiamo',
                    'local_name' => '肉夹馍',
                    'description' => 'Chopped braised meat is tucked into a griddled wheat bun. Pork versions are common in Xi’an, while some Muslim Quarter stalls use beef or lamb.',
                    'media' => [
                        'file' => 'roujiamo.webp',
                        'width' => 640,
                        'height' => 424,
                        'alt' => 'Two wheat buns filled with chopped meat',
                        'credit' => ['P. Xie', 'https://commons.wikimedia.org/wiki/File:Roujiamo-cn.jpg', 'CC BY-SA 3.0', 'https://creativecommons.org/licenses/by-sa/3.0/'],
                    ],
                ],
                [
                    'title' => 'Liangpi',
                    'local_name' => '凉皮',
                    'description' => 'Cool ribbons of wheat or rice starch come with cucumber, vinegar and chilli oil. Some versions add pieces of spongy wheat gluten to soak up the dressing.',
                    'media' => [
                        'file' => 'liangpi.webp',
                        'width' => 900,
                        'height' => 1200,
                        'alt' => 'Two bowls of cold liangpi noodles with shredded cucumber',
                        'credit' => ['Mischa.sweety', 'https://commons.wikimedia.org/wiki/File:Liangpi.JPG', 'Public domain', 'https://creativecommons.org/publicdomain/mark/1.0/'],
                    ],
                ],
                [
                    'title' => 'Lamb Paomo',
                    'local_name' => '羊肉泡馍',
                    'description' => 'Tear a dense wheat flatbread into pieces and let them soak in a rich lamb broth. Pickled garlic and chilli can be served on the side.',
                    'media' => [
                        'file' => 'paomo.webp',
                        'width' => 960,
                        'height' => 640,
                        'alt' => 'A bowl of Xi’an lamb paomo with torn flatbread',
                        'credit' => ['Sandykkzk', 'https://commons.wikimedia.org/wiki/File:%E7%BE%8A%E8%82%89%E6%B3%A1%E9%A6%8D%EF%BC%88xi%E2%80%99an%EF%BC%89.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
                [
                    'title' => 'Biangbiang Noodles',
                    'local_name' => 'Biangbiang面',
                    'description' => 'Wide wheat noodles are stretched by hand and dressed with hot oil, chilli and aromatics. Mix the bowl well so each ribbon picks up the seasoning.',
                    'media' => [
                        'file' => 'biangbiang.webp',
                        'width' => 500,
                        'height' => 667,
                        'alt' => 'Wide biangbiang noodles with a chilli dressing',
                        'credit' => ['momo', 'https://commons.wikimedia.org/wiki/File:Biang_Biang_Noodles_(8661289994).jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Look behind a shadow-puppet screen or make your own miniature Terracotta Warrior from clay.',
            'items' => [
                [
                    'title' => 'Shaanxi Shadow Puppetry',
                    'local_name' => '陕西皮影戏',
                    'description' => 'Painted figures are moved behind a lit screen to tell stories through silhouettes, song and percussion. Look for a short demonstration in the old city’s courtyard venues.',
                    'media' => [
                        'file' => 'shadow-puppetry.webp',
                        'width' => 960,
                        'height' => 640,
                        'alt' => 'A Xi’an artisan demonstrates a traditional shadow puppet',
                        'credit' => ['Mitch Altman', 'https://commons.wikimedia.org/wiki/File:Xi%27an,_Jun-2017_(34753926330).jpg', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0/'],
                    ],
                ],
                [
                    'title' => 'Terracotta Warrior Making',
                    'local_name' => '兵马俑制作体验',
                    'description' => 'Create your own miniature Terracotta Warrior using traditional clay moulds. Discover ancient Chinese craftsmanship and take home a unique handmade souvenir from Xi’an.',
                    'media' => [
                        'file' => 'terracotta-warrior-making.webp',
                        'width' => 1200,
                        'height' => 853,
                        'alt' => 'Two workshop participants shaping a clay figure by hand',
                        'credit' => ['Cai Xinyi / Xinhua', 'https://news.hsw.cn/system/2026/0214/1909131.shtml'],
                    ],
                ],
            ],
        ],
    ],
];
