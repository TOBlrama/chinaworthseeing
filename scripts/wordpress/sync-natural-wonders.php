<?php
/** studio wp eval-file <script> [apply]. Preview by default, back up before applying. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$base = WPMU_PLUGIN_DIR . '/assets/';
$rules = json_decode(file_get_contents($base . 'natural-wonders.json'), true, 512, JSON_THROW_ON_ERROR);
$gallery = get_page_by_path('experiences/natural-wonders');
if (!$rules || !$gallery || $gallery->post_status !== 'publish' || $gallery->post_password
    || !shortcode_exists('cws_nature') || !function_exists('cws_experience_grid')
    || !defined('CWS_MONTHLY_PHOTO_CREDIT') || !function_exists('cws_attraction_definition')) {
    WP_CLI::error('Check the existing Natural Wonders page, gallery modules, monthly credits and attraction guides.');
}
$installed = has_shortcode($gallery->post_content, 'cws_nature');
$original = 'Discover the landscapes that make China unlike anywhere else. Our detailed guide is still being prepared. '
    . 'If you are planning a trip now, tell us what you have in mind and we can help you think through the options.';
if (!$installed && (get_post_meta($gallery->ID, '_cws_content_status', true) !== 'placeholder'
    || !str_contains($gallery->post_content, 'cws-managed-explore-architecture-v1')
    || wp_strip_all_tags($gallery->post_content, true) !== $original)) {
    WP_CLI::error('Existing edits detected. Preserve the page and add [cws_nature] manually.');
}

$plain = static fn($s) => trim(html_entity_decode(wp_strip_all_tags($s), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
$categories = cws_nature_categories();
$months = cws_explore_months();
$items = [];
foreach ($rules as $key => $rule) {
    [$category, $description] = $rule;
    if (!preg_match('~^([a-z-]+)/([a-z-]+)$~D', $key, $parts) || !$description || !isset($categories[$category])) {
        WP_CLI::error("Invalid rule for $key");
    }
    $month = isset($months[$parts[1]]) ? $parts[1] : '';
    $uri = $month ? "explore-china/$month" : "destinations/$key";
    $page = get_page_by_path($uri);
    if (!$page || $page->post_status !== 'publish' || $page->post_password) {
        WP_CLI::error("Missing published source: $uri");
    }
    $extra = [];
    if ($month) {
        // Check the attraction wording, image and credit within the same city section.
        if (count($rule) !== 5) { WP_CLI::error("Missing seasonal metadata: $key"); }
        [, , $title, $zh, $phrase] = $rule;
        preg_match_all('~<article class="cws-month-destination [^"]+">\s*<h3[^>]*>\d+\. ([^,<]+),[^<]+</h3>(.*?)</article>~su',
            $page->post_content, $matches, PREG_SET_ORDER);
        $sections = array_values(array_filter($matches, static fn($m) => sanitize_title($m[1]) === $parts[2]));
        if (count($sections) !== 1) { WP_CLI::error("Missing or ambiguous city: $key"); }
        [, $city, $body] = $sections[0];
        preg_match_all('~<p class="cws-month-travel-copy">(.*?)</p>~su', $body, $paragraphs);
        if (!str_contains($plain(implode(' ', $paragraphs[1])), $phrase)
            || !preg_match('~class="wp-image-(\d+)"~', $body, $media)
            || !preg_match(CWS_MONTHLY_PHOTO_CREDIT, $body, $photo)
            || !preg_match('~href="([^"]+)"~', $photo[4], $license)) {
            WP_CLI::error("Check seasonal copy, image and credit: $key");
        }
        $image = (int) $media[1];
        if (!wp_attachment_is_image($image) || !is_file(get_attached_file($image))) {
            WP_CLI::error("Missing media: $key");
        }
        $credit = array_map($plain, [$photo[3], $photo[1], $photo[4], $license[1]]);
        $photo_title = $plain($photo[2]);
        $extra = ['month' => $month, 'anchor' => 'nature-' . $parts[2]];
    } else {
        $guide = cws_attraction_definition($uri);
        $image = 'natural-wonders/' . str_replace('/', '-', $key) . '.webp';
        $size = wp_getimagesize($base . $image);
        if (!$guide || $guide['hero_image'][0] !== 'hero.jpg' || !$size || $size[0] * 2 !== $size[1] * 3) {
            WP_CLI::error("Check attraction and thumbnail: $key");
        }
        $city = $guide['city'];
        $title = $guide['name'];
        $zh = $guide['chinese_name'];
        $credit = $guide['photo_credits'][0];
        $photo_title = preg_replace('/^Hero · /u', '', array_shift($credit));
        $extra['converted'] = true;
    }
    if (!$title || !$zh || !$city || !$photo_title || count(array_filter($credit)) !== 4) {
        WP_CLI::error("Missing name or photo attribution: $key");
    }
    $items[$key] = compact('category', 'description', 'image', 'title', 'zh', 'credit', 'photo_title')
        + ['places' => [$city], 'target' => $page->ID] + $extra;
    WP_CLI::log("$title → $uri" . ($month ? '#' . $extra['anchor'] : ''));
}
WP_CLI::log('Gallery ' . $gallery->ID . ' · ' . count($items) . ' places');
if (($args[0] ?? '') !== 'apply') {
    WP_CLI::success('Preview only. No changes.');
    return;
}
update_post_meta($gallery->ID, '_cws_nature', wp_slash($items));
if (get_post_meta($gallery->ID, '_cws_nature', true) !== $items) { WP_CLI::error('Index read-back failed.'); }
if (!$installed) {
    $result = wp_update_post([
        'ID' => $gallery->ID, 'post_content' => '<!-- wp:shortcode -->[cws_nature]<!-- /wp:shortcode -->',
    ], true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
}
update_post_meta($gallery->ID, '_cws_content_status', 'complete');
WP_CLI::success('Natural Wonders synchronized.');
