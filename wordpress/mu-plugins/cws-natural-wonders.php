<?php
/**
 * Plugin Name: CWS Natural Wonders
 * Description: Landscape cards linking to published attraction guides and seasonal destination sections.
 */
defined('ABSPATH') || exit;

function cws_nature_categories() {
    return [
        'water' => __('Rivers & Lakes', 'cws'),
        'mountains' => __('Mountains & Canyons', 'cws'),
        'fields' => __('Fields & Grasslands', 'cws'),
        'coast' => __('Beaches & Bays', 'cws'),
        'forests' => __('Forests', 'cws'),
        'desert' => __('Desert', 'cws'),
    ];
}

// Monthly guides have numbered destination headings. Keep links stable when the order changes.
add_filter('render_block_core/html', static function ($html) {
    if (!str_contains($html, 'cws-month-destination-title') || !cws_is_monthly_guide()) { return $html; }
    return preg_replace_callback(
        '~(<article class="cws-month-destination [^"]+">\s*<h3 class="cws-month-destination-title")>(\d+\. ([^,<]+),)~u',
        static fn($match) => $match[1] . ' id="nature-' . esc_attr(sanitize_title($match[3])) . '">' . $match[2],
        $html
    ) ?? $html;
});

add_shortcode('cws_nature', static function () {
    if (!is_page('natural-wonders') || post_password_required()) { return ''; }
    $items = get_post_meta(get_queried_object_id(), '_cws_nature', true);
    if (!$items || !function_exists('cws_experience_grid')) { return ''; }
    foreach ($items as $key => $item) {
        if (isset($item['month'])) {
            // The guide slugs follow the English editorial language, independent of the dashboard locale.
            $items[$key]['source_label'] = sprintf(__('%s guide', 'cws'), ucfirst($item['month']));
        }
    }
    return cws_experience_grid($items, cws_nature_categories(),
        __('Follow the Li River between limestone peaks, walk through tea fields in Hangzhou or watch the light change on the dunes of Dunhuang.', 'cws'),
        __('No places match both filters. Try another city or category.', 'cws'),
        __('%d place', 'cws'), __('%d places', 'cws'),
        ['Guilin', 'Hangzhou', 'Zhangjiajie', 'Jiuzhaigou', 'Huangshan', 'Dunhuang']);
});
