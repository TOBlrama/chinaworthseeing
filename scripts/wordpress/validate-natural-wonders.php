<?php
/** Read-only. Render the gallery and actual source templates, including seasonal anchors. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$render = static function ($page) {
    global $wp_query, $wp_the_query;
    if (!$page || $page->post_status !== 'publish' || $page->post_password) {
        WP_CLI::error('Unexpected unpublished or protected page.');
    }
    $wp_query = $wp_the_query = new WP_Query(['page_id' => $page->ID, 'post_type' => 'page']);
    $wp_query->the_post();
    ob_start();
    get_template_part('template-parts/content/content', 'page');
    return ob_get_clean();
};
$gallery = get_page_by_path('experiences/natural-wonders');
$html = $render($gallery);
$items = get_post_meta($gallery->ID, '_cws_nature', true);
$rules = json_decode(file_get_contents(WPMU_PLUGIN_DIR . '/assets/natural-wonders.json'), true, 512, JSON_THROW_ON_ERROR);
if (!$items || array_keys($items) !== array_keys($rules) || get_post_meta($gallery->ID, '_cws_content_status', true) !== 'complete'
    || str_contains($html, '<figure class="post-thumbnail"') || substr_count($html, 'class="cws-food-card"') !== count($rules)
    || substr_count($html, 'data-filter=') !== 2 || substr_count($html, '<img ') < count($rules)) {
    WP_CLI::error('Unexpected Natural Wonders page, order or card count.');
}
$months = [];
$anchors = 0;
foreach ($items as $key => $item) {
    $target = get_post($item['target']);
    $url = get_permalink($target);
    $path = "destinations/$key";
    $rule = $rules[$key];
    if (isset($rule[2])) {
        [$month, $city] = explode('/', $key);
        $path = "explore-china/$month";
        $id = 'nature-' . $city;
        $url .= '#' . $id;
        $months[$month] ??= $render($target);
        $source = $months[$month];
        $photo = wp_get_attachment_image_url($item['image'], 'large');
        if (substr_count($source, 'id="' . $id . '"') !== 1 || $item['title'] !== $rule[2] || $item['zh'] !== $rule[3]
            || !str_contains($html, ucfirst($month) . ' guide') || !$photo || !str_contains($html, esc_url($photo))) {
            WP_CLI::error("Check anchor or media: $key");
        }
        ++$anchors;
    } else {
        $source = $render($target);
        if (!str_contains($source, esc_html($item['zh'])) || !str_contains($html, '/assets/' . $item['image'])) {
            WP_CLI::error("Check attraction guide or image: $key");
        }
    }
    if (get_page_uri($target) !== $path || $item['category'] !== $rule[0] || $item['description'] !== $rule[1]
        || substr_count($html, 'href="' . esc_url($url) . '"') !== 1 || !str_contains($html, esc_html($item['zh']))
        || !str_contains($html, esc_url($item['credit'][1])) || !str_contains($html, esc_url($item['credit'][3]))) {
        WP_CLI::error("Check source link, card or photo credit: $key");
    }
}
WP_CLI::success(count($items) . " cards, $anchors seasonal anchors, guides and photo credits verified.");
