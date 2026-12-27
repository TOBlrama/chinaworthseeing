<?php
/**
 * Plugin Name: CWS Attraction Guide
 * Description: Renders data-backed guides on published destination child pages.
 */
if (!defined('ABSPATH')) { exit; }

/** The directory mirrors public city and attraction slugs. */
function cws_attraction_definition($path) {
    static $definitions = [];
    if (!preg_match('~^destinations/([a-z0-9-]+)/([a-z0-9-]+)$~D', $path, $parts)) {
        return null;
    }
    if (!array_key_exists($path, $definitions)) {
        [, $city, $slug] = $parts;
        $file = __DIR__ . "/assets/attraction-guide/$city/$slug.php";
        $definitions[$path] = is_file($file)
            ? ['slug' => $slug, 'city_slug' => $city, 'asset_path' => "/assets/attraction-guide/$city/$slug/"] + require $file
            : null;
    }
    return $definitions[$path];
}

function cws_attraction_current() {
    if (!is_page() || post_password_required(get_queried_object())) {
        return null;
    }
    return cws_attraction_definition(get_page_uri(get_queried_object()));
}

// WordPress does not redirect old slugs for hierarchical pages.
add_action('template_redirect', static function () {
    global $wp;
    $moved = [
        'destinations/hangzhou/longjing-village' => 'destinations/hangzhou/longjing-tea-village',
        'destinations/suzhou/master-of-nets-garden' => 'destinations/suzhou/master-of-the-nets-garden',
    ];
    if (!is_404() || !isset($moved[$wp->request])) {
        return;
    }
    $page = get_page_by_path($moved[$wp->request], OBJECT, 'page');
    if ($page && $page->post_status === 'publish' && $page->post_password === '') {
        wp_safe_redirect(get_permalink($page), 301);
        exit;
    }
}, 9);

add_action('wp_enqueue_scripts', function () {
    $guide = cws_attraction_current();
    if (!$guide) {
        return;
    }
    foreach (['cws-beijing-overview', 'cws-attraction-guide'] as $style) {
        $file = "/assets/$style.css";
        wp_enqueue_style($style, WPMU_PLUGIN_URL . $file, [], filemtime(__DIR__ . $file));
    }
    $dependencies = [];
    if (!empty($guide['shared_map']) || array_filter(array_column($guide['locations'] ?? [], 'map'))) {
        $leaflet = WPMU_PLUGIN_URL . '/assets/vendor/leaflet/leaflet';
        wp_enqueue_style('cws-leaflet', $leaflet . '.css', [], '1.9.4');
        wp_register_script('cws-leaflet', $leaflet . '.js', [], '1.9.4', true);
        $dependencies[] = 'cws-leaflet';
    }
    $file = '/assets/cws-attraction-guide.js';
    wp_enqueue_script('cws-attraction-guide', WPMU_PLUGIN_URL . $file, $dependencies, filemtime(__DIR__ . $file), true);
});

add_filter('body_class', function ($classes) {
    if (cws_attraction_current()) {
        $classes[] = 'cws-attraction-page';
    }
    return $classes;
});

// Varia checks this URL before emitting its edit-only page footer.
// Leave dashboard URLs, secondary loops and the admin toolbar intact.
add_filter('get_edit_post_link', static function ($link, $post_id) {
    if (!is_admin() && !doing_action('admin_bar_menu') && in_the_loop() && is_main_query()
        && $post_id === get_queried_object_id() && cws_attraction_current()) {
        return null;
    }
    return $link;
}, 10, 2);

add_filter('the_content', function ($content) {
    if (is_admin() || !in_the_loop() || !is_main_query() || get_the_ID() !== get_queried_object_id()) {
        return $content;
    }
    $guide = cws_attraction_current();
    if (!$guide) {
        return $content;
    }
    $city_url = get_permalink(wp_get_post_parent_id(get_queried_object_id()));
    require_once __DIR__ . '/assets/attraction-guide/components.php';
    ob_start();
    require __DIR__ . '/assets/attraction-guide/template.php';
    return ob_get_clean();
}, 20);
