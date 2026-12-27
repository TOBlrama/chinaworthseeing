<?php
/** Shanghai overview content for the shared city template. */
if (!defined('ABSPATH')) { exit; }

return [
    'name' => 'Shanghai',
    'hero_alt' => 'Pudong skyline across the Huangpu River in Shanghai',
    'tagline' => 'Classical gardens, leafy lanes and a skyline across the river.',
    'intro' => 'Walk from the rockeries of Yu Garden to the Bund, where stone façades face the towers of Pudong. Set aside another afternoon for the plane trees and old apartment buildings around Wukang Road.',
    'facts' => ['Architecture & local food', 'City walks & riverside views', 'Group stops on one riverbank', 'Check Yu Garden opening days'],
    'highlights' => [
        ['yu-garden', 'Yu Garden', 'Discover a classical garden of rockeries, ponds and pavilions in the Old City.'],
        ['the-bund', 'The Bund', 'Walk the Huangpu riverfront for historic façades and views across to Pudong.'],
        ['wukang-road', 'Wukang Road', 'Follow a tree-lined street past historic homes and the wedge-shaped Wukang Mansion.'],
    ],
    'highlights_note' => 'Open a guide for a short introduction and tips for your visit.',
    'legacy_anchors' => ['highlights' => 'neighbourhoods', 'itinerary' => 'shanghai-day', 'practical' => 'prepare'],
    'day' => 'Day 1 · Old Shanghai & the Bund',
    // WGS84 coordinates in longitude, latitude order.
    'stops' => [
        ['Morning', '09:30–11:30', 'Yu Garden', 'Give the garden time for its rockeries, courtyards and ponds.', [121.48775, 31.22892]],
        ['Lunch break', '11:30–13:15', 'Gucheng Park', 'Have lunch in the Old City, then pause in this small park between Yu Garden and the Bund.', [121.48944, 31.23050]],
        ['Early afternoon', '13:15–15:00', 'The Bund', 'Follow the promenade north to Chen Yi Square for a view of Pudong.', [121.48596, 31.24103]],
        ['Afternoon', '15:00–17:00', 'East Nanjing Road walk', 'Turn inland along the pedestrian shopping street. End near the Metro.', [121.480449, 31.239586]],
    ],
    'map' => [
        'file' => '/assets/city-overview/shanghai/day-one-map.webp',
        'bounds' => [121.475, 31.2255, 121.4965, 31.244],
        'legs' => [
            [],
            [[121.489552, 31.230904], [121.490024, 31.231234], [121.490899, 31.231972],
             [121.487535, 31.235101], [121.486189, 31.237348], [121.485958, 31.237967],
             [121.485588, 31.240917]],
            [[121.485309, 31.240894], [121.483228, 31.240449], [121.481785, 31.240031]],
        ],
        'alt' => 'Map of central Shanghai, showing Yu Garden, Gucheng Park, the Bund and East Nanjing Road on the west bank of the Huangpu River.',
        'disclaimer' => 'The dotted line shows the order of stops. Use a map app for walking directions.',
        'credit' => ['https://www.openstreetmap.org/copyright', '© OpenStreetMap contributors'],
    ],
    'route_note' => 'Allow time for a lunch queue and the riverfront crossings. Yu Garden and the surrounding bazaar have separate access. Check garden admission before you go.',
    'route_source' => 'https://www.meet-in-shanghai.net/en/huangpu-district/yu-garden-182016/',
    'checked' => '8 December 2026',
    'taste_intro' => 'Try fried pork chops with rice cakes or a bowl of Shanghai-style borscht, then catch some Shanghai opera or cycle along the Huangpu River.',
    'practical' => [
        'arrival' => 'Check whether you land at Pudong or Hongqiao before choosing your airport transfer.',
        'transport' => 'Use the Metro for longer trips and walk between nearby sights along the west bank.',
        'planning' => 'Save the Chinese names of your stops and check garden tickets and opening days.',
    ],
    'next' => ['beijing' => 'Beijing', 'xian' => 'Xi’an', 'guilin' => 'Guilin'],
    'media' => [
        'hero' => '/assets/city-overview/shanghai/hero.webp',
        'yu-garden' => '/assets/city-overview/shanghai/yu-garden.webp',
        'the-bund' => '/assets/city-overview/shanghai/the-bund.webp',
        'wukang-road' => '/assets/city-overview/shanghai/wukang-road.webp',
        'food-culture' => '/assets/city-taste/shanghai/shengjian.webp',
        'icon-arrival' => '/assets/city-overview/icons/arrival.png',
        'icon-transport' => '/assets/city-overview/icons/transport.png',
        'icon-planning' => '/assets/city-overview/icons/planning.png',
    ],
];
