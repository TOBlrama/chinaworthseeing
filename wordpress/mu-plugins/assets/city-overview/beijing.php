<?php
/** Beijing overview content for the shared city template. */
if (!defined('ABSPATH')) { exit; }

return [
    'name' => 'Beijing',
    'hero_alt' => 'Beijing city panorama',
    'tagline' => 'Imperial landmarks, local life and a modern capital.',
    'intro' => 'Explore palace courtyards, walk through hutong neighbourhoods and discover a capital shaped by both its history and everyday life. Start with the places that interest you, then build a route at your own pace.',
    'facts' => ['History & cultural discovery', 'City walks & landmark visits', 'Allow time between sights', 'Check current reservations'],
    'highlights' => [
        ['forbidden-city', 'Forbidden City', 'Explore the architecture and stories of the imperial palace.'],
        ['great-wall', 'The Great Wall', 'Discover the landscape and history beyond the city.'],
        ['summer-palace', 'Summer Palace', 'Explore lakeside pavilions and wooded hills in Beijing’s imperial garden.'],
    ],
    'highlights_note' => '',
    'highlight_details' => [
        'summer-palace' => [
            'alt' => 'Longevity Hill and the Tower of Buddhist Incense seen across Kunming Lake',
            'credit' => require __DIR__ . '/beijing/summer-palace-credit.php',
        ],
    ],
    'attraction_guide_links' => true,
    'media' => ['summer-palace' => '/assets/city-overview/beijing/summer-palace.jpg'],
    'day' => 'Day 1 · Imperial Beijing & hutong life',
    'stops' => [
        ['Morning', '09:00–12:30', 'Forbidden City', 'Imperial courtyards and palace stories.', [52, 68]],
        ['Early afternoon', '12:30–13:30', 'Jingshan Park', 'Climb the hill for a panorama of the palace.', [53, 37]],
        ['Lunch break', '13:30–14:30', 'Shichahai area', 'Choose a meal and take a break near the lakes.', [50, 25]],
        ['Afternoon', '14:30–17:00', 'Hutongs & lakeside walk', 'Explore traditional lanes and the lakeshore at your own pace.', [29, 9]],
    ],
    'map' => [
        'file' => '/assets/beijing-day-one-map-v2.jpg',
        'alt' => 'Illustrated Beijing map: Forbidden City, Jingshan Park and Shichahai. Not to scale or for navigation.',
        'points' => [[52, 68], [52, 49], [53, 37], [50, 25], [51, 16], [43, 10], [38, 7], [29, 9]],
        'disclaimer' => 'Illustrated route order, not a walking route. Lunch and hutong markers indicate areas, not specific venues.',
    ],
    'route_note' => 'Suggested timings include transfers; allow extra time for queues and a late lunch. The Palace Museum requires advance booking and normally closes on Mondays (holiday exceptions apply).',
    'route_source' => 'https://intl.dpm.org.cn/visit.html',
    'checked' => '14 November 2026',
    'taste_intro' => 'Make time for a meal, a neighbourhood stroll and the small details between famous sights. Explore Beijing through its food and living traditions.',
    'practical' => [
        'arrival' => 'Plan your arrival and transfer to your accommodation.',
        'transport' => 'Compare transport options and allow time between stops.',
        'planning' => 'Check reservations and read our travel preparation guides.',
    ],
    'next' => ['shanghai' => 'Shanghai', 'xian' => 'Xi’an', 'guilin' => 'Guilin'],
];
