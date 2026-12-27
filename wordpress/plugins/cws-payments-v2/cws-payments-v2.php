<?php
/**
 * Plugin Name: ChinaWorthSeeing – Payments V2
 * Description: Shows the V2 travel guide on Payments. Select a different matching page under Settings → CWS Payments if needed. Original content stays intact.
 * Version: 2.0.2
 * Requires PHP: 7.4
 */
namespace ChinaWorthSeeing\PaymentGuide;
defined('ABSPATH') || exit;

function matches_page() {
    if (is_admin() || !is_page() || is_feed() || is_embed() || is_preview() || post_password_required()) {
        return false;
    }
    $page = get_queried_object();
    if (!($page instanceof \WP_Post)) {
        return false;
    }
    $id = absint(get_option('cws_v2_payment_page', 0));
    if ($id) {
        return $id === (int) $page->ID;
    }
    $title = strtolower(trim(html_entity_decode($page->post_title, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    return in_array($page->post_name, ['payments-and-apps', 'payments-apps'], true)
        || in_array($title, ['payments and apps', 'payments & apps'], true);
}

add_action('admin_menu', function () {
    add_options_page('CWS Payments', 'CWS Payments', 'manage_options', 'cws-payments-v2', function () {
        if (!current_user_can('manage_options')) {
            return;
        }
        echo '<div class="wrap"><h1>ChinaWorthSeeing · Payments</h1><form method="post" action="options.php">';
        settings_fields('cws_payments_v2');
        echo '<p><label for="cws_v2_payment_page">选择显示 V2 的页面</label></p>';
        wp_dropdown_pages([
            'name' => 'cws_v2_payment_page',
            'show_option_none' => '自动匹配 Payments',
            'option_none_value' => '0',
            'selected' => absint(get_option('cws_v2_payment_page', 0)),
            'post_status' => ['publish', 'private', 'draft'],
        ]);
        echo '<p>选择指定页面后仅替换该页面的前台展示。停用插件即可恢复原页面。</p>';
        submit_button();
        echo '</form></div>';
    });
});
add_action('admin_init', function () {
    register_setting('cws_payments_v2', 'cws_v2_payment_page', ['type' => 'integer', 'sanitize_callback' => 'absint', 'default' => 0]);
});

add_filter('template_include', function ($template) {
    if (!matches_page()) {
        return $template;
    }
    add_action('wp_enqueue_scripts', function () {
        wp_enqueue_style('cws-payments-v2', plugins_url('guide.css', __FILE__), [], '2.0.1');
        wp_enqueue_script('cws-payments-v2', plugins_url('converter.js', __FILE__), [], '2.0.0', true);
    }, 100);
    return __DIR__ . '/guide.php';
}, 99);
