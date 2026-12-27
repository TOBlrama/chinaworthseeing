<?php
/** Run via studio wp eval-file. Read only unless called with apply after backup. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$base = WPMU_PLUGIN_DIR . '/assets/';
$rules = json_decode(file_get_contents($base . 'heritage.json'), true, 512, JSON_THROW_ON_ERROR);
$gallery = get_page_by_path('experiences/history-heritage');
if (!$rules || !$gallery || $gallery->post_status !== 'publish' || $gallery->post_password
    || !shortcode_exists('cws_heritage') || !function_exists('cws_experience_grid')) {
    WP_CLI::error('Check the original gallery page, MU modules and heritage.json.');
}
$installed = has_shortcode($gallery->post_content, 'cws_heritage');
if (!$installed && (get_post_meta($gallery->ID, '_cws_content_status', true) !== 'placeholder'
    || !str_contains($gallery->post_content, 'cws-managed-explore-architecture-v1')
    || !str_contains($gallery->post_content, 'Our detailed guide is still being prepared.')
    || count(array_filter(parse_blocks($gallery->post_content), static fn($block) => $block['blockName'])) !== 2)) {
    WP_CLI::error('Preserve existing edits. Add [cws_heritage] manually and retry.');
}

$items = [];
$categories = cws_heritage_categories();
foreach ($rules as $path => $rule) {
    [$category, $description] = $rule;
    if (!preg_match('~^[a-z0-9-]+/[a-z0-9-]+$~D', $path) || !isset($categories[$category]) || !$description) {
        WP_CLI::error("Invalid entry: $path");
    }
    $uri = "destinations/$path";
    $page = get_page_by_path($uri);
    // The Forbidden City and Great Wall templates replace legacy placeholder bodies.
    $guide = cws_attraction_definition($uri);
    if (!$page || $page->post_status !== 'publish' || $page->post_password
        || (!$guide && get_post_meta($page->ID, '_cws_content_status', true) === 'placeholder')) {
        WP_CLI::error("Missing or incomplete guide: $uri");
    }
    $image = 'heritage/' . str_replace('/', '-', $path) . '.webp';
    $size = wp_getimagesize($base . $image);
    if (!$size || $size[0] * 2 !== $size[1] * 3) { WP_CLI::error("Invalid thumbnail: $image"); }

    // The first photo credit in each attraction guide is for its hero image.
    $photo_title = '';
    if ($guide && !isset($rule[2]) && $guide['hero_image'][0] === 'hero.jpg') {
        $city = $guide['city'];
        $title = $guide['name'];
        $zh = $guide['chinese_name'];
        $credit = $guide['photo_credits'][0];
        $photo_title = preg_replace('/^Hero · /u', '', array_shift($credit));
    } elseif (!$guide && isset($rule[2]) && trim(wp_strip_all_tags($page->post_content))) {
        // Two older guides use the overview photo and its original attribution.
        [$city_slug, $slug] = explode('/', $path);
        $overview = require $base . "city-overview/$city_slug.php";
        $city = $overview['name'];
        $title = $page->post_title;
        $zh = $rule[2];
        $credit = $overview['guides'][$slug]['credit'];
        if ($overview['media'][$slug] !== "/assets/city-overview/$path.webp") {
            WP_CLI::error("Check overview photo for $path");
        }
    } else {
        WP_CLI::error("Guide format changed. Check photo and credit for $path.");
    }
    if (!$zh || !$title || !$city || count(array_filter($credit)) !== 4) {
        WP_CLI::error("Missing title, city or attribution: $path");
    }
    $items[$path] = compact('category', 'description', 'image', 'title', 'zh', 'credit', 'photo_title')
        + ['places' => [$city], 'target' => $page->ID, 'converted' => true];
    WP_CLI::log("$page->ID $city / $title / $category");
}
WP_CLI::log('Gallery ' . $gallery->ID . ' · ' . count($items) . ' places');
if (($args[0] ?? '') !== 'apply') {
    WP_CLI::success('Preview only. No changes.');
    return;
}
update_post_meta($gallery->ID, '_cws_heritage', wp_slash($items));
if (get_post_meta($gallery->ID, '_cws_heritage', true) !== $items) { WP_CLI::error('Index read-back failed.'); }
if (!$installed) {
    $result = wp_update_post([
        'ID' => $gallery->ID, 'post_content' => '<!-- wp:shortcode -->[cws_heritage]<!-- /wp:shortcode -->',
    ], true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
}
update_post_meta($gallery->ID, '_cws_content_status', 'complete');
WP_CLI::success('History & Heritage synchronized.');
