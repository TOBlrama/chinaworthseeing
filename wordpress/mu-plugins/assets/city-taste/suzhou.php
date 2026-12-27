<?php
/** Suzhou food, culture and media. */
if (!defined('ABSPATH')) { exit; }

return [
    'city' => 'suzhou',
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
            'intro' => 'Try a bowl of local noodles or a sweet pastry, then share a crisp fish dish or lightly cooked river shrimp.',
            'items' => [
                [
                    'title' => 'Suzhou-Style Noodles',
                    'local_name' => '苏式汤面',
                    'description' => 'Thin wheat noodles sit in a clear or soy-dark broth. Choose a topping such as braised meat and stir it through, or eat it a little at a time.',
                    'media' => [
                        'file' => 'suzhou-style-noodles.webp',
                        'width' => 1200,
                        'height' => 799,
                        'alt' => 'A bowl of thin Suzhou-style noodles in a dark red broth',
                        'credit' => ['Finnnnnn', 'https://commons.wikimedia.org/wiki/File:Su-style_Noodle_2.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
                    ],
                ],
                [
                    'title' => 'Plum Blossom Cake',
                    'local_name' => '梅花糕',
                    'description' => 'A sweet made in a flower-shaped mould. A soft wheat-batter shell surrounds a sweet filling, often red bean, and is best eaten while warm.',
                    'media' => [
                        'file' => 'plum-blossom-cake.webp',
                        'width' => 1024,
                        'height' => 681,
                        'alt' => 'A vendor lifts a sweet cake from a mould topped with small rice balls and dried fruit',
                    ],
                ],
                [
                    'title' => 'Squirrel-Shaped Mandarin Fish',
                    'local_name' => '松鼠桂鱼',
                    'description' => 'The cook scores and deep-fries the fish so its flesh fans out, then adds a glossy sweet-and-sour sauce. The crisp edges are the best part to share.',
                    'media' => [
                        'file' => 'squirrel-fish.webp',
                        'width' => 1200,
                        'height' => 900,
                        'alt' => 'Suzhou-style deep-fried mandarin fish in sweet-and-sour sauce',
                        'credit' => ['Chainwit.', 'https://commons.wikimedia.org/wiki/File:Suzhou_Squirrel_fish_%E6%9D%BE%E9%BC%A0%E9%B1%96%E9%AD%9A_-_img_01.jpg', 'CC BY 4.0', 'https://creativecommons.org/licenses/by/4.0/'],
                    ],
                ],
                [
                    'title' => 'Biluochun Shrimp',
                    'local_name' => '碧螺虾仁',
                    'description' => 'Peeled freshwater shrimp are cooked with Biluochun green tea. The light seasoning leaves room for the shrimp’s sweetness and the tea’s aroma.',
                    'media' => [
                        'file' => 'biluochun-shrimp.webp',
                        'width' => 1006,
                        'height' => 1124,
                        'alt' => 'Peeled shrimp garnished with tea leaves and ringed with sliced cucumber',
                    ],
                ],
            ],
        ],
        [
            'layout' => 'culture',
            'title' => 'Culture',
            'intro' => 'Hear Suzhou’s musical storytelling and see how embroidery turns silk thread into finely shaded pictures.',
            'items' => [
                [
                    'title' => 'Suzhou Pingtan',
                    'local_name' => '苏州评弹',
                    'description' => 'Singers and storytellers accompany themselves on string instruments such as the pipa and sanxian. A short teahouse performance lets you hear Suzhou speech, singing and instruments together.',
                    'media' => [
                        'file' => 'pingtan.webp',
                        'width' => 960,
                        'height' => 640,
                        'alt' => 'Two Pingtan performers with string instruments in a Suzhou teahouse',
                        'credit' => ['Chen Wen (univers-finder)', 'https://commons.wikimedia.org/wiki/File:Ballad_Singing_(23047533510).jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
                    ],
                ],
                [
                    'title' => 'Su Embroidery',
                    'local_name' => '苏绣',
                    'description' => 'Silk threads are split and layered to create fine detail and subtle shading. Visit an embroidery museum or a workshop in Zhenhu to look closely at the stitches.',
                    'media' => [
                        'file' => 'embroidery.webp',
                        'width' => 721,
                        'height' => 1200,
                        'alt' => 'Detail of an embroidered vase and flowers in a historical Su embroidery piece',
                        'credit' => ['Unknown embroiderer', 'https://commons.wikimedia.org/wiki/File:%E8%8B%8F%E7%BB%A3%E5%8D%9A%E5%8F%A4%E5%9B%BE%E9%95%9C%E7%89%87.jpg', 'Public domain', 'https://creativecommons.org/publicdomain/mark/1.0/'],
                    ],
                ],
            ],
        ],
    ],
];
