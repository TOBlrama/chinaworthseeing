<?php
/** Register one data-backed guide as a WordPress child page. Back up the site first. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

[$city, $slug] = array_pad($args ?? [], 2, '');
$path = "destinations/$city/$slug";
$guide = function_exists('cws_attraction_definition') ? cws_attraction_definition($path) : null;
if (!$guide) {
    WP_CLI::error('Provide the city and attraction slugs for an installed guide definition.');
}

$parent = get_page_by_path("destinations/$city", OBJECT, 'page');
if (!$parent || $parent->post_status !== 'publish') {
    WP_CLI::error('The parent city page must be published.');
}
$page = get_page_by_path($path, OBJECT, 'page');
if ($page) {
    if ($page->post_status !== 'publish' || $page->post_password !== '') {
        WP_CLI::error('The existing child page is private, protected or unpublished.');
    }
    WP_CLI::success('Using existing page ' . get_permalink($page));
    return;
}

$id = wp_insert_post([
    'post_type' => 'page',
    'post_status' => 'publish',
    'post_parent' => $parent->ID,
    'post_name' => $slug,
    'post_title' => $guide['name'],
    'post_content' => $guide['subtitle'] ?? '',
    'comment_status' => 'closed',
    'ping_status' => 'closed',
], true);
if (is_wp_error($id)) {
    WP_CLI::error($id->get_error_message());
}
WP_CLI::success('Created ' . get_permalink($id));
