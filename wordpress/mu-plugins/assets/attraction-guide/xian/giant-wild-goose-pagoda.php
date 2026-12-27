<?php
if (!defined('ABSPATH')) { exit; }

$centre = ['name' => 'Xi’an City Centre', 'label' => 'Bell Tower', 'lat' => 34.26101, 'lon' => 108.94234];
$entrance = [
    'name' => 'Da Ci’en Temple',
    'label' => 'Ticket office',
    'kind' => 'entry',
    'lat' => 34.21810,
    'lon' => 108.95927,
];

return [
    'city' => 'Xi’an', 'country' => 'China',
    'name' => 'Giant Wild Goose Pagoda', 'chinese_name' => '大雁塔',
    'category' => 'Buddhist pagoda', 'attraction_type' => 'single_attraction',
    'subtitle' => 'Follow the journey of Buddhist texts from India to a seven-storey pagoda in Tang China.',
    'hero_image' => ['hero.jpg', 'Fountain jets frame the Giant Wild Goose Pagoda from the North Square in Xi’an', 1920, 850],
    'facts' => [
        ['Attraction', 'Buddhist pagoda and temple'],
        ['Allow', '1½–2 hours for a first visit'],
        ['Admission', 'CNY 10 for the temple · CNY 25 extra to climb'],
    ],
    'headings' => ['overview' => 'Discover Giant Wild Goose Pagoda', 'highlights' => 'What to See'],
    'overview' => [
        'From the South Square, look past the bronze figure of the monk Xuanzang. The brick tower rising above the roofs of Da Ci’en Temple was built to house the Buddhist texts and images he brought back from India.',
        'In 652, Xuanzang oversaw the construction of the first pagoda here. In the temple he worked with a team to translate Sanskrit texts into Chinese. The city, then called Chang’an, was a meeting place for scholars, pilgrims and merchants travelling the Silk Roads.',
        'Today the seven-storey pagoda forms part of a UNESCO World Heritage site along those routes. Walk around its square base and watch how the arches line up, one above another, as the brick walls taper towards the sky.',
    ],
    'overview_image' => ['overview.jpg', 'Giant Wild Goose Pagoda seen across a courtyard beside the painted galleries of Da Ci’en Temple', 960, 640],
    'overview_caption' => 'Inside Da Ci’en Temple, the galleries frame a view of the tower.',
    'highlights_intro' => 'The temple entrance faces South Square. If you arrive by metro at North Square, follow the paths around the temple wall to reach it.',
    'highlights' => [
        [
            'name' => 'Temple Courtyards', 'chinese_name' => '大慈恩寺',
            'image' => ['courtyard.jpg', 'Potted lotuses and clipped trees in front of a tiled hall at Da Ci’en Temple', 960, 640],
            'description' => 'Just inside the gate, slow down and look along the rows of halls. The painted beams and curved roof tiles are easiest to see from across a courtyard. Leave the central entrances clear for worshippers.',
        ],
        [
            'name' => 'Garden Paths', 'chinese_name' => '寺内园林',
            'image' => ['garden.jpg', 'A garden path edged with flowering shrubs below the pagoda', 960, 640],
            'description' => 'Turn off the main path for a closer view through the trees. As you round the corner, two faces of the pagoda come into view at once. In spring, flowering shrubs add colour below the brickwork.',
        ],
        [
            'name' => 'At the Base of the Pagoda', 'chinese_name' => '大雁塔塔基',
            'image' => ['brickwork.jpg', 'Recessed brick panels and arched openings above the entrance to the pagoda', 960, 1280],
            'description' => 'Look for the two stone tablets near the tower entrance. Their inscriptions record imperial praise for Xuanzang’s translations. Step back to see how shallow vertical lines in the brickwork echo the columns of a wooden hall.',
        ],
        [
            'name' => 'The Climb', 'chinese_name' => '登塔',
            'image' => ['view.jpg', 'View from the pagoda over South Square and the long avenue beyond in 2008', 960, 499],
            'description' => 'A separate ticket gives access to the narrow stairs. Pause at the arched windows to trace the avenues beyond the temple. This photograph shows the view in 2008, before much of the neighbourhood took its present shape.',
        ],
        [
            'name' => 'The Temple Skyline', 'chinese_name' => '大雁塔远眺',
            'image' => ['terrace.jpg', 'The pagoda above a red wall, seen from a broad stone stairway beside the temple', 960, 640],
            'description' => 'On the walk around the temple, follow the stone terraces away from the tower. From a distance you can pick out the seven tiers above the red wall and see the whole outline without climbing.',
        ],
        [
            'name' => 'North Square Fountains', 'chinese_name' => '大雁塔北广场',
            'image' => ['fountains.jpg', 'Rows of fountains and reflections leading towards the pagoda on North Square', 960, 640],
            'description' => 'Stand at the north end of the pools for a free view along the central axis. If you hope to see the musical fountains, check the day’s posted schedule before planning an evening around a show.',
        ],
    ],
    'origin' => $centre,
    'locations' => [
        'temple' => [
            'name' => $entrance['name'],
            'pin' => ['Ticket office on South Square', $entrance['lat'], $entrance['lon']],
            'address' => 'Da Ci’en Temple, South Square of Giant Wild Goose Pagoda, 1 Ci’en Road, Yanta District, Xi’an, Shaanxi, China',
            'chinese_address' => '陕西省西安市雁塔区慈恩路1号大慈恩寺山门（大雁塔南广场）',
            'transport' => [
                ['Public transport', 'Take Metro Line 3 or 4 to Dayanta (大雁塔). Use Exit B or C for North Square. Walk south around the temple grounds for about 10–15 minutes, following signs for South Square (南广场).'],
                ['Finding the entrance', 'Look for the statue of Xuanzang on South Square. The temple gate faces the statue. For a taxi, show the Chinese address above to reach the ticket office side.'],
            ],
        ],
    ],
    'shared_map' => ['points' => [$centre, $entrance]],
    'best_time' => [
        ['Best Weather', 'April, May, September and October are usually comfortable for walking between the two squares. Summer afternoons can be hot on the exposed paving.'],
        ['Fewest Crowds', 'Pick a weekday morning in November or December. Winter visits are quieter, but the temple stops admitting visitors earlier.'],
        ['Peak Periods', 'Spring Festival, the May holiday, summer school breaks and National Day week bring more visitors. Evening fountain shows draw crowds even after the temple closes.'],
        ['Best Time of Day', 'For the climb, book a morning slot and go to the tower first. For photographs from the squares, try the last hour of daylight.'],
    ],
    'crowds' => [
        'lift' => true,
        'months' => [
            ['Jan', 'low'], ['Feb', 'high'], ['Mar', 'moderate'], ['Apr', 'high'],
            ['May', 'high'], ['Jun', 'moderate'], ['Jul', 'high'], ['Aug', 'high'],
            ['Sep', 'moderate'], ['Oct', 'high'], ['Nov', 'low'], ['Dec', 'low'],
        ],
        'description' => 'The Spring Festival rush can fall in January or February. Weekend evenings are busiest around the fountains.',
        'note' => 'Estimated seasonal crowd levels. Actual visitor numbers may vary depending on public holidays, weather and special events.',
    ],
    'duration' => [
        ['Essential Visit', '30–45 minutes', 'See the statue and the tower from South Square, then walk around to the pools on North Square. Both viewpoints are free.'],
        ['Classic Visit', '1½–2 hours', 'Enter Da Ci’en Temple, explore the courtyards and walk around the base of the pagoda. Finish with a view from the square.'],
        ['In-depth Visit', '2–3 hours', 'Add the climb, with time to pause at the windows and read the inscriptions. Allow extra time if there is a queue at the tower.'],
    ],
    'hours' => [
        'title' => 'Opening Hours',
        'columns' => ['Da Ci’en Temple', 'Opens', 'Last entry', 'Closes'],
        'rows' => [
            ['1 Mar – 14 Oct', '08:30', '17:00', '18:00'],
            ['15 Oct – end of Feb', '08:30', '16:30', '17:30'],
        ],
        'notes' => [
            'The temple normally opens daily. Ticket sales end at last entry. Check your date for changes around holidays and religious events.',
            'The tower has its own ticket desk. Confirm the last climb there before exploring the gardens. Fountain shows follow a separate schedule.',
        ],
    ],
    'tickets' => [
        'prices' => [
            'title' => 'Temple entry and tower climb',
            'columns' => ['Visit', 'Price'],
            'rows' => [
                ['North and South Squares', 'Free'],
                ['Temple · adult', 'CNY 10'],
                ['Temple · eligible concession', 'CNY 5'],
                ['Tower climb · additional', 'CNY 25'],
            ],
            'notes' => [
                'The reduced temple rate covers ages 7–18 and qualifying full-time students. Children aged six or younger or up to 1.2 m tall and visitors aged 65 or over may qualify for free temple entry. Bring proof and check document requirements when reserving.',
                'Buy the optional climb ticket at the tower inside the temple. An adult visiting both pays CNY 35 at the listed rates.',
            ],
        ],
        'status' => 'third_party',
        'notes' => [
            'Choose a dated entry slot in the official WeChat mini program 西安市大慈恩寺. Check whether a reservation is needed for your concession. Passport support in the mini program is unconfirmed.',
            'Trip.com offers third-party booking in English. Select the Daci’en Temple admission ticket and choose Passport under ID type. Check the age limits before paying. The adult ticket covers temple entry only.',
            'Bring your original passport and booking QR code. Reserve before travelling, as same-day temple tickets at the gate are not guaranteed.',
        ],
        'links' => [
            ['type' => 'third_party', 'label' => 'Book on Trip.com', 'url' => 'https://www.trip.com/things-to-do/attraction/daci-en-temple-69154461/'],
        ],
    ],
    'tips' => [
        ['✓', 'Which pagoda?', 'Use 大雁塔 when searching for directions. Small Wild Goose Pagoda (小雁塔) is at a different temple.'],
        ['↗', 'Steps and access', 'The stairs inside the pagoda are steep and narrow. For a visit without the climb, enjoy the views from the squares.'],
        ['◉', 'Photography', 'Check signs before taking photographs inside halls. Ask permission before photographing people at prayer.'],
        ['☀', 'Weather', 'Carry water and a sun hat in summer. The open squares can feel windy on winter evenings.'],
        ['◷', 'Timing your visit', 'See the temple before an evening fountain show. By the time the lights come on, the last admission time may have passed.'],
        ['◇', 'Temple etiquette', 'Keep voices low in the courtyards and give ceremonies space. Follow staff directions if a hall is in use.'],
    ],
    'last_verified' => '2026-12-16',
    'sources' => require __DIR__ . '/giant-wild-goose-pagoda/sources.php',
    'photo_credits' => require __DIR__ . '/giant-wild-goose-pagoda/photo-credits.php',
];
