<?php
/**
 * Plugin Name: CWS Entry & Visa
 * Description: Navigation for the WordPress-managed entry guides.
 */
defined('ABSPATH') || exit;

function cws_entry_page() {
    if (!is_page()) {
        return null;
    }
    $page = get_queried_object();
    return get_post_meta($page->ID, '_cws_entry_guide', true) ? $page : null;
}

add_action('wp_enqueue_scripts', static function () {
    $page = cws_entry_page();
    if (!$page) {
        return;
    }
    $css = '/assets/cws-entry-visa.css';
    wp_enqueue_style('cws-entry-visa', WPMU_PLUGIN_URL . $css, [], filemtime(__DIR__ . $css));
    add_filter('body_class', static function ($classes) use ($page) {
        $classes[] = 'cws-entry';
        $classes[] = get_post_meta($page->ID, '_cws_entry_guide', true) === 'index'
            ? 'cws-entry-index' : 'cws-entry-detail';
        return $classes;
    });
});

// Varia omits the whole edit-only footer when the main page has no edit URL.
add_filter('get_edit_post_link', static function ($link, $id) {
    if (!is_admin() && !doing_action('admin_bar_menu') && in_the_loop() && is_main_query()
        && $id === get_queried_object_id() && cws_entry_page()) {
        return null;
    }
    return $link;
}, 10, 2);

// Read the first paragraph directly, without recursively rendering child shortcodes.
function cws_entry_summary($page) {
    foreach (parse_blocks($page->post_content) as $block) {
        if ($block['blockName'] === 'core/paragraph') {
            return wp_strip_all_tags($block['innerHTML']);
        }
    }
    return '';
}

add_shortcode('cws_entry_guides', static function () {
    $page = cws_entry_page();
    if (!$page || post_password_required($page)) {
        return '';
    }
    $index = get_post_meta($page->ID, '_cws_entry_guide', true) === 'index';
    $parent = $index ? $page : get_post($page->post_parent);
    if (!$parent || $parent->post_status !== 'publish' || $parent->post_password) {
        return '';
    }
    $guides = get_posts([
        'post_type' => 'page', 'post_parent' => $parent->ID, 'post_status' => 'publish',
        'has_password' => false, 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC',
        'meta_key' => '_cws_entry_guide', 'meta_value' => 'detail',
    ]);
    ob_start();
    if ($index) : ?>
        <nav class="cws-index-page cws-entry-topics" aria-label="<?php echo esc_attr(get_the_title($parent)); ?>">
            <div class="cws-index-page__grid">
                <?php foreach ($guides as $i => $guide) : ?>
                    <a class="cws-index-card" href="<?php echo esc_url(get_permalink($guide)); ?>">
                        <span class="cws-entry-number" aria-hidden="true"><?php printf('%02d', $i + 1); ?> <span>→</span></span>
                        <h2 class="cws-index-card__title"><?php echo esc_html(get_the_title($guide)); ?></h2>
                        <p class="cws-index-card__copy"><?php echo esc_html(cws_entry_summary($guide)); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </nav>
    <?php else : ?>
        <nav class="cws-entry-related" aria-label="<?php echo esc_attr(get_the_title($parent)); ?>">
            <a href="<?php echo esc_url(get_permalink($parent)); ?>"><span aria-hidden="true">← </span><?php echo esc_html(get_the_title($parent)); ?></a>
            <?php foreach ($guides as $guide) :
                if ($page->ID === $guide->ID) { continue; } ?>
                <a href="<?php echo esc_url(get_permalink($guide)); ?>"><?php echo esc_html(get_the_title($guide)); ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif;
    return ob_get_clean();
});
