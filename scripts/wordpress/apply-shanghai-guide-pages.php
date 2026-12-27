<?php
/** Create the four native Shanghai guide pages after backing up the target site. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

$path = 'destinations/shanghai';
$parent = get_page_by_path($path, OBJECT, 'page');
if (!$parent || $parent->post_status !== 'publish' || $parent->post_password) {
    WP_CLI::error('Published Shanghai overview not found.');
}

$guides = [
    'yu-garden' => [
        'title' => 'Yu Garden',
        'copy' => [
            'Yu Garden is a classical Chinese garden in Shanghai’s Old City. Allow time for its rockeries, ponds and pavilions. The surrounding bazaar has its own lanes, food stalls and the Nine-Turn Bridge.',
            'Start with the garden, then stop for lunch in the bazaar. Check garden admission and opening days before setting out.',
        ],
        'source' => 'https://www.meet-in-shanghai.net/en/huangpu-district/yu-garden-182016/',
        'credit' => ['Güldem Üstün', 'China_(Shanghai)_Beautiful_bridge_in_the_Yu_Garden_(40496691402).jpg', 'CC BY 2.0', 'https://creativecommons.org/licenses/by/2.0/'],
    ],
    'the-bund' => [
        'title' => 'The Bund',
        'copy' => [
            'The Bund runs along the west bank of the Huangpu River. Look across to Pudong’s skyline, then turn back towards the historic waterfront buildings and the Customs House clock tower.',
            'Walk north along the promenade towards Chen Yi Square. East Nanjing Road leads inland from the square towards shops and the Metro.',
        ],
        'source' => 'https://english.shanghai.gov.cn/en-FAQs-StudyinShanghai/20251124/9f1658ae899240d19c52784bddfed782.html',
        'credit' => ['钉钉', 'The_Bund_1.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
    ],
    'wukang-road' => [
        'title' => 'Wukang Road',
        'copy' => [
            'Wukang Road is a tree-lined street in Xuhui, in the former French Concession. Start at the wedge-shaped Wukang Mansion and walk north past historic houses and cafés.',
            'Allow time to look up at the façades and stop for coffee. Many of the historic buildings are homes, so enjoy them from the pavement.',
        ],
        'source' => 'https://english.shanghai.gov.cn/en-CityTour/20260521/4b118b5779a0485595391c90cc457747.html',
        'credit' => ['钉钉', 'Wukang_Mansion_1.jpg', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0/'],
    ],
    'food-culture' => [
        'title' => 'Shanghai Food & Culture',
        'copy' => ['Discover Shanghai through local dishes, Shanghai opera and a bike ride by the Huangpu River.'],
    ],
];

$existing = [];
foreach ($guides as $slug => $guide) {
    $page = get_page_by_path("$path/$slug", OBJECT, 'page');
    if ($page && ($page->post_status !== 'publish' || $page->post_password)) {
        WP_CLI::error('Existing guide is unpublished or password-protected: ' . $slug);
    }
    $existing[$slug] = $page;
}

$paragraph = static function ($html) {
    return '<!-- wp:paragraph --><p>' . $html . '</p><!-- /wp:paragraph -->';
};
$parent_url = esc_url(wp_make_link_relative(get_permalink($parent)));
foreach ($guides as $slug => $guide) {
    if ($existing[$slug]) {
        WP_CLI::log('Kept existing guide: ' . $slug);
        continue;
    }

    $blocks = array_map(static function ($copy) use ($paragraph) {
        return $paragraph(esc_html($copy));
    }, $guide['copy']);
    if (isset($guide['source'], $guide['credit'])) {
        [$author, $file, $license, $license_url] = $guide['credit'];
        $blocks[] = $paragraph('<a href="' . esc_url($guide['source']) . '">Official visitor information</a>');
        $blocks[] = $paragraph(sprintf(
            'Overview photo by %s. <a href="%s">Original photo</a> · <a href="%s">%s</a> · Resized and cropped.',
            esc_html($author),
            esc_url('https://commons.wikimedia.org/wiki/File:' . rawurlencode($file)),
            esc_url($license_url),
            esc_html($license)
        ));
    }
    $blocks[] = $paragraph('<a href="' . $parent_url . '">← Back to Shanghai</a>');

    $id = wp_insert_post(wp_slash([
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_parent' => $parent->ID,
        'post_name' => $slug,
        'post_title' => $guide['title'],
        'post_content' => implode("\n", $blocks),
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ]), true);
    if (is_wp_error($id)) {
        WP_CLI::error($id->get_error_message());
    }
    WP_CLI::log('Created guide: ' . $slug . ' (' . $id . ')');
}
