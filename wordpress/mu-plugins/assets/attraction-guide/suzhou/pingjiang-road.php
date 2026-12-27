<?php
if (!defined('ABSPATH')) { exit; }

$centre = [
    'name' => 'Suzhou City Centre', 'label' => 'Guanqian Street', 'kind' => 'entry',
    'lat' => 31.31353, 'lon' => 120.62220,
];
$locations = require __DIR__ . '/pingjiang-road/locations.php';
$points = [['name' => 'Guanqian Street', 'label' => 'City centre'] + $centre];
foreach ($locations as $place) {
    [$label, $lat, $lon] = $place['pin'];
    $points[] = ['name' => $place['name'], 'label' => $label, 'kind' => 'attraction', 'lat' => $lat, 'lon' => $lon];
}
$points[] = ['name' => 'Xiangmen', 'label' => 'Metro Line 1', 'kind' => 'station', 'lat' => 31.31185, 'lon' => 120.63431];
$points[] = ['name' => 'Xuanqiaoxiang', 'label' => 'Metro Line 6', 'kind' => 'station', 'lat' => 31.31644, 'lon' => 120.62494];

return [
    'city' => 'Suzhou',
    'country' => 'China',
    'name' => 'Pingjiang Road',
    'chinese_name' => '平江路',
    'category' => 'Open public attraction',
    'subtitle' => 'Follow a canal through old Suzhou, past stone footbridges, waterside houses and lanes that lead to opera stages.',
    'hero_image' => ['hero.jpg', 'Whitewashed houses and a tree-lined path flank the green canal on Pingjiang Road', 1920, 1100],
    'facts' => [
        ['Attraction', 'Historic canal-side neighbourhood'],
        ['Allow', '1½–2 hours for a classic walk'],
        ['Admission', 'Free · No reservation required'],
    ],
    'headings' => [
        'overview' => 'Discover Pingjiang Road',
        'highlights' => 'Places to Explore',
    ],
    'overview' => [
        'Pingjiang Road runs beside a narrow canal through the northeast of Suzhou’s old city. The route is recognisable on a city map carved in 1229. Lanes and waterways run alongside one another, and short stone bridges link the two banks. From the path you can still see steps that lead directly down from houses to the water.',
        'The neighbourhood forms part of the Suzhou section of the Grand Canal World Heritage property. It is also a residential district. The main walk passes teahouses and snack shops, while lanes leading off it are quieter and narrower. Detour into Zhongzhangjia Lane to see two traditions that took root in the city. The Kunqu museum occupies an old merchants’ guild hall with a stage, and the Pingtan museum traces Suzhou’s style of storytelling and song.',
    ],
    'overview_image' => ['overview.jpg', 'Stone embankments, waterside houses and leafy footpaths beside the Pingjiang Canal', 1280, 720],
    'overview_caption' => 'The canal and street run in parallel, with bridges joining the lanes on either bank.',
    'highlights' => require __DIR__ . '/pingjiang-road/highlights.php',
    'origin' => $centre,
    'locations' => $locations,
    'shared_map' => ['regional' => true, 'compact_padding_y' => 132, 'points' => $points],
    'best_time' => [
        ['Best Weather', 'April–May and October–November are usually pleasant for walking. Early summer brings frequent rain. July and August are hot and humid, while winter is cool enough for a short walk followed by tea indoors.'],
        ['Fewest Crowds', 'Choose a winter weekday outside the Lunar New Year break. Early weekday mornings leave more room on the bridges and along the narrow waterside paths.'],
        ['Peak Periods', 'Expect more people during Lunar New Year, the Labour Day break and National Day Golden Week. Summer school holidays and weekend afternoons can also be busy, especially near the boat dock and teahouses.'],
        ['Best Time of Day', 'Come before the shops get busy for a quiet walk and clear views over the water. Arrive before the museums’ last entry for the exhibits, then stay until dusk for lights reflected in the canal.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'high'], ['Mar', 'moderate'], ['Apr', 'moderate'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'moderate'], ['Dec', 'low'],
        ],
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events. Lunar New Year can bring a peak in either January or February.',
    ],
    'duration' => [
        ['Essential Visit', '30–45 minutes', 'Start at Ganjiang East Road, walk to the canal bridges near Xuanqiao Lane and leave via the metro or retrace your steps.'],
        ['Classic Visit', '1½–2 hours', 'Walk from the south end to Baita East Road, with time for a side lane, a museum or a teahouse stop.'],
        ['In-depth Visit', '2½–4 hours', 'Visit both museums on Zhongzhangjia Lane and leave time for a boat ride or a Pingtan performance. Allow extra time for queues on busy days.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Area', 'Access'],
        'rows' => [
            ['Public street and canal-side lanes', 'Open 24 hours. There is no last admission.'],
            ['Kunqu and Pingtan museums', 'Tue–Sun 09:00–17:00. Last entry 16:30. Check holiday notices for changes.'],
            ['Hand-rowed canal boats', 'Published operating window 08:30–17:30. Confirm the last departure at the dock. Service can pause in bad weather.'],
            ['Teahouses, shops and performances', 'Hours and showtimes vary by venue.'],
        ],
        'notes' => [
            'The Kunqu Museum has published summer evening hours of 09:00–20:00, with last entry at 19:00, for 1 July to 31 August. Check the museum’s current notice before planning an evening visit.',
        ],
    ],
    'tickets' => [
        'status' => 'free_open',
        'prices' => [
            'title' => 'Optional Paid Experiences',
            'columns' => ['Experience', 'Price'],
            'rows' => [
                ['Shared hand-rowed boat', 'CNY 40 per person'],
                ['Pingtan or Kunqu performances', 'Set by the venue'],
            ],
            'notes' => ['The tourism centre lists about 40 minutes for the Baojili Bridge Dock loop. Ask at the dock about the next sailing, ticket availability and payment options.'],
        ],
        'notes' => [
            'Walk the public streets and bridges without a ticket, reservation or passport check.',
            'The Kunqu and Pingtan museum exhibits are free. The city lists walk-up admission. Check the museum’s notice for holiday hours.',
            'For live performances, check the venue’s showtimes and whether it requires a separate ticket.',
        ],
    ],
    'tips' => [
        ['↗', 'Walking distance', 'The road is about 1.6 km from Ganjiang East Road to Dongbei Street. The classic walk turns at Baita East Road. Allow extra time to cross bridges or explore the side lanes.'],
        ['✓', 'Residential lanes', 'Keep front doors and bridge crossings clear when taking photos. View homes from public lanes and enter courtyards only where visitors are invited.'],
        ['☀', 'Paving and steps', 'Wear shoes with grip. Some stone bridges have steps, and canal-side paving can be slippery after rain. Check boarding steps before choosing a boat trip.'],
        ['◉', 'Tea and storytelling', 'Pingtan is performed in the Suzhou dialect. You can enjoy the singing and strings without following every word. Ask whether a venue offers a short introduction in English.'],
        ['ℹ', 'Finding a toilet', 'Look for public toilet signs. Some neighbourhood businesses also display a sign reading 开放联盟 and allow visitors to use their toilets.'],
    ],
    'last_verified' => '2026-12-23',
    'sources' => require __DIR__ . '/pingjiang-road/sources.php',
    'photo_credits' => require __DIR__ . '/pingjiang-road/photo-credits.php',
];
