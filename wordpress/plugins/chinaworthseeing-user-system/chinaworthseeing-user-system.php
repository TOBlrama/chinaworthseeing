<?php
/**
 * Plugin Name: ChinaWorthSeeing User System
 * Description: Visitor accounts, navigation and member administration for ChinaWorthSeeing.
 * Version: 1.1.0
 * Requires PHP: 8.1
 */
namespace CWS\Members;
defined('ABSPATH') || exit;

const BASE = __DIR__;
const ENTRY = __FILE__;
const ROUTES = [
    'login' => 'Log In', 'register' => 'Register', 'my-account' => 'My Account',
    'forgot-password' => 'Forgot Password', 'reset-password' => 'Reset Password',
];

foreach (['members', 'profile', 'auth', 'navigation', 'admin'] as $module) {
    require_once BASE . "/includes/$module.php";
}

register_activation_hook(ENTRY, __NAMESPACE__ . '\install');
register_deactivation_hook(ENTRY, static function () {
    wp_clear_scheduled_hook('cws_member_retention');
});

function route(string $slug, array $args = []): string {
    return add_query_arg($args, home_url("/$slug/"));
}

function request_value(array $data, string $key): string {
    return isset($data[$key]) && is_string($data[$key]) ? wp_unslash($data[$key]) : '';
}

function go(string $url): never {
    wp_safe_redirect($url, 303);
    exit;
}

function asset(string $name, bool $js = false): void {
    $file = "assets/$name." . ($js ? 'js' : 'css');
    $url = plugins_url($file, ENTRY);
    $version = (string) filemtime(BASE . '/' . $file);
    if ($js) {
        wp_enqueue_script("cws-users-$name", $url, [], $version, true);
    } else {
        wp_enqueue_style("cws-users-$name", $url, [], $version);
    }
}

// Virtual routes leave no inactive shortcodes or page records behind.
add_action('template_redirect', static function () {
    global $wp, $wp_query;
    $slug = trim($wp->request, '/');
    if (is_user_logged_in()) {
        nocache_headers();
    }
    if (!isset(ROUTES[$slug]) || !is_404()) {
        return;
    }
    $wp_query->is_404 = false;
    status_header(200);
    nocache_headers();
    header('Referrer-Policy: no-referrer');
    header('X-Robots-Tag: noindex, nofollow');
    add_filter('pre_get_document_title', static fn() => ROUTES[$slug] . ' – ChinaWorthSeeing');
    add_filter('body_class', static fn($classes) => array_merge($classes, ['cws-account-page']));
    add_action('wp_enqueue_scripts', static function () use ($slug) {
        asset('account');
        asset('account', true);
        if ($slug === 'my-account' && member(wp_get_current_user())) {
            asset('profile');
        }
    });
    $state = handle_request($slug);
    require BASE . '/templates/account.php';
    exit;
}, 1);
