<?php
/**
 * Plugin Name: CWS First Time in China
 * Description: Layout for the WordPress-managed first visit guide.
 */
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    if (!is_page() || post_password_required() || !get_post_meta(get_queried_object_id(), '_cws_first_time', true)) {
        return;
    }
    $css = '/assets/cws-first-time.css';
    wp_enqueue_style('cws-first-time', WPMU_PLUGIN_URL . $css, [], filemtime(__DIR__ . $css));
    add_filter('body_class', static function ($classes) {
        $classes[] = 'cws-first-time';
        return $classes;
    });
    // The lead supplies the H1. Leave the title in menus and the browser tab alone.
    add_filter('the_title', static function ($title, $id) {
        return in_the_loop() && is_main_query() && (int) $id === get_queried_object_id() ? '' : $title;
    }, 20, 2);
    add_filter('has_post_thumbnail', static function ($has_image, $post) {
        return in_the_loop() && is_main_query() && (get_post($post)->ID ?? 0) === get_queried_object_id()
            ? false : $has_image;
    }, 10, 2);
}, 100);
