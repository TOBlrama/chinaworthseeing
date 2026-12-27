<?php
/** Read-only check of the current History & Heritage page and its destination links. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$gallery = get_page_by_path('experiences/history-heritage');
if (!$gallery || $gallery->post_status !== 'publish' || $gallery->post_password
    || get_post_meta($gallery->ID, '_cws_content_status', true) !== 'complete') {
    WP_CLI::error('Expected a published, completed gallery.');
}
$items = get_post_meta($gallery->ID, '_cws_heritage', true);
$rules = json_decode(file_get_contents(WPMU_PLUGIN_DIR . '/assets/heritage.json'), true, 512, JSON_THROW_ON_ERROR);
if (!$items || array_keys($items) !== array_keys($rules)) { WP_CLI::error('Check gallery order and sync.'); }
global $wp_query, $wp_the_query;
$wp_query = $wp_the_query = new WP_Query(['page_id' => $gallery->ID, 'post_type' => 'page']);
$wp_query->the_post();
ob_start();
get_template_part('template-parts/content/content', 'page');
$html = ob_get_clean();
if (str_contains($html, '<figure class="post-thumbnail"') || substr_count($html, 'class="cws-food-card"') !== count($rules)
    || substr_count($html, 'data-filter=') !== 2) {
    WP_CLI::error('Unexpected gallery layout or card count.');
}
foreach ($items as $path => $item) {
    $target = get_post($item['target']);
    $image = 'heritage/' . str_replace('/', '-', $path) . '.webp';
    if (!$target || $target->post_status !== 'publish' || $target->post_password
        || get_page_uri($target) !== "destinations/$path" || $item['category'] !== $rules[$path][0]
        || $item['description'] !== $rules[$path][1] || $item['image'] !== $image
        || substr_count($html, 'href="' . esc_url(get_permalink($target)) . '"') !== 1
        || !str_contains($html, '/assets/' . $image) || !str_contains($html, esc_html($item['zh']))
        || !str_contains($html, esc_url($item['credit'][1])) || !str_contains($html, esc_url($item['credit'][3]))) {
        WP_CLI::error("Check card and photo credit: $path");
    }
}
WP_CLI::success(count($items) . ' published places, guide links, photos and credits verified.');
