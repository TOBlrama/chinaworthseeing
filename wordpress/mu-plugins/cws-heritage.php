<?php
/**
 * Plugin Name: CWS History & Heritage
 * Description: Links to existing attraction guides using the shared Flavors gallery.
 */
defined('ABSPATH') || exit;

function cws_heritage_categories() {
    return [
        'palaces' => __('Palaces & Gardens', 'cws'),
        'walls' => __('Walls & Forts', 'cws'),
        'archaeology' => __('Archaeology', 'cws'),
        'temples' => __('Temples & Mosques', 'cws'),
        'streets' => __('Historic Streets', 'cws'),
    ];
}

add_shortcode('cws_heritage', static function () {
    if (!is_page('history-heritage') || post_password_required()) { return ''; }
    $items = get_post_meta(get_queried_object_id(), '_cws_heritage', true);
    if (!$items || !function_exists('cws_experience_grid')) { return ''; }
    return cws_experience_grid($items, cws_heritage_categories(),
        __('Explore China’s past through imperial palaces, ancient tombs and the canals of old Suzhou.', 'cws'),
        __('No places match both filters. Try another city or category.', 'cws'),
        __('%d place', 'cws'), __('%d places', 'cws'),
        ['Beijing', 'Shanghai', 'Xi’an', 'Guilin', 'Hangzhou', 'Suzhou']);
});
