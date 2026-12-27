<?php
/**
 * Plugin Name: CWS Editorial Pages
 * Description: Editorial layouts and the About section navigation.
 */
if (!defined('ABSPATH')) { exit; }

function cws_is_about_page() {
    return is_page() && in_array(get_page_uri(get_queried_object()), [
        'about', 'about/responsible-travel', 'about/meaningful-experiences',
    ], true);
}

// Varia skips its edit-only footer when the page has no edit URL in the main loop.
add_filter('get_edit_post_link', static function ($link, $id) {
    if (!is_admin() && !doing_action('admin_bar_menu') && in_the_loop() && is_main_query()
        && $id === get_queried_object_id() && cws_is_about_page()) {
        return null;
    }
    return $link;
}, 10, 2);

add_action('wp_enqueue_scripts', static function () {
    $is_about = cws_is_about_page();
    if (!$is_about && function_exists('cws_city_overview') && cws_city_overview()) { return; }
    if ((!$is_about && !is_page('shanghai')) || post_password_required()
        || strpos(get_queried_object()->post_content, 'class="cws-ed"') === false) { return; }
    wp_enqueue_style('cws-editorial-pages', WPMU_PLUGIN_URL . '/assets/cws-editorial-pages.css',
        [], filemtime(__DIR__ . '/assets/cws-editorial-pages.css'));
    add_filter('body_class', static function ($classes) use ($is_about) {
        $classes[] = 'cws-editorial-page';
        if ($is_about) {
            $classes[] = 'cws-about-page';
        }
        return $classes;
    });
});

add_shortcode('cws_about_navigation', static function () {
    $about = get_page_by_path('about', OBJECT, 'page');
    if (!$about || $about->post_status !== 'publish') { return ''; }

    $pages = [$about];
    foreach (['responsible-travel', 'meaningful-experiences'] as $slug) {
        $page = get_page_by_path('about/' . $slug, OBJECT, 'page');
        if ($page && $page->post_status === 'publish' && !$page->post_password) {
            $pages[] = $page;
        }
    }
    if (count($pages) === 1) { return ''; }

    $current_id = get_queried_object_id();
    ob_start(); ?>
    <nav class="cws-ed-about-nav" aria-label="<?php echo esc_attr__('About section', 'cws'); ?>">
        <?php foreach ($pages as $page) : ?>
            <a href="<?php echo esc_url(get_permalink($page)); ?>"<?php if ($page->ID === $current_id) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html(get_the_title($page)); ?></a>
        <?php endforeach; ?>
    </nav>
    <?php return ob_get_clean();
});
