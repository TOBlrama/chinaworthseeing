<?php
/** Install the native guide routes for five new city overviews after backing up the site. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

$cities = ['xian', 'guilin', 'hangzhou', 'suzhou', 'guangzhou'];
$pending = [];

foreach ($cities as $slug) {
    $path = 'destinations/' . $slug;
    $parent = get_page_by_path($path, OBJECT, 'page');
    $overview_file = WPMU_PLUGIN_DIR . '/assets/city-overview/' . $slug . '.php';
    $taste_file = WPMU_PLUGIN_DIR . '/assets/city-taste/' . $slug . '.php';
    if (!$parent || $parent->post_status !== 'publish' || $parent->post_password) {
        WP_CLI::error('Missing public destination: ' . $path);
    }
    if (!is_file($overview_file) || !is_file($taste_file)) {
        WP_CLI::error('Synchronise the city data files first: ' . $slug);
    }

    $city = require $overview_file;
    $guides = $city['guides'];
    $guides['food-culture'] = [
        'title' => $city['name'] . ' Food & Culture',
        'copy' => [$city['taste_intro']],
    ];

    foreach ($guides as $guide_slug => $guide) {
        $page = get_page_by_path($path . '/' . $guide_slug, OBJECT, 'page');
        if ($page && ($page->post_status !== 'publish' || $page->post_password)) {
            WP_CLI::error('Existing guide is unpublished or password-protected: ' . $path . '/' . $guide_slug);
        }
        if ($page) {
            WP_CLI::log('Kept existing guide: ' . $path . '/' . $guide_slug);
            continue;
        }
        $pending[] = [$parent, $city['name'], $guide_slug, $guide];
    }
}

$paragraph = static function ($html) {
    return '<!-- wp:paragraph --><p>' . $html . '</p><!-- /wp:paragraph -->';
};
foreach ($pending as [$parent, $city_name, $slug, $guide]) {
    $blocks = [];
    foreach ($guide['copy'] as $copy) {
        $blocks[] = $paragraph(esc_html($copy));
    }
    if (isset($guide['source'])) {
        $blocks[] = $paragraph('<a href="' . esc_url($guide['source']) . '">Visitor information</a>');
    }
    if (isset($guide['credit'])) {
        [$author, $source, $license, $license_url] = $guide['credit'];
        $blocks[] = $paragraph(sprintf(
            'Overview photo by %s. <a href="%s">Original photo</a> · <a href="%s">%s</a> · Resized and cropped in layout.',
            esc_html($author),
            esc_url($source),
            esc_url($license_url),
            esc_html($license)
        ));
    }
    $parent_url = wp_make_link_relative(get_permalink($parent));
    $blocks[] = $paragraph('<a href="' . esc_url($parent_url) . '">← Back to ' . esc_html($city_name) . '</a>');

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
    WP_CLI::log('Created guide: ' . $parent->post_name . '/' . $slug . ' (' . $id . ')');
}
