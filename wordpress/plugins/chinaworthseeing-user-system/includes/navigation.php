<?php
namespace CWS\Members;
defined('ABSPATH') || exit;

add_action('wp_enqueue_scripts', static function () {
    asset('navigation');
    asset('navigation', true);
});

function icon(string $type): string {
    $paths = [
        'person' => '<circle cx="10" cy="7" r="4"/><path d="M2 21v-2a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v2"/>',
        'register' => '<circle cx="9" cy="7" r="4"/><path d="M2 21v-2a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v2M19 7v6m-3-3h6"/>',
        'logout' => '<path d="M10 3H4v18h6m-1-9h13m-5-5 5 5-5 5"/>',
    ];
    return '<svg width="19" height="19" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">' . $paths[$type] . '</svg>';
}

function logout_form(): void {
    ?>
    <form method="post" action="<?php echo esc_url(route('my-account')); ?>">
        <input type="hidden" name="operation" value="logout">
        <input type="hidden" name="cws_token" value="<?php echo esc_attr(wp_create_nonce(action_key('my-account'))); ?>">
        <button type="submit"><?php echo icon('logout'); ?> Sign Out</button>
    </form>
    <?php
}

add_filter('walker_nav_menu_start_el', static function ($output, $item, $depth, $args) {
    if ($depth || ($args->theme_location ?? '') !== 'menu-1' || !in_array('cws-nav-standard', $item->classes, true)
        || untrailingslashit($item->url) !== home_url('/contact')) {
        return $output;
    }
    $user = wp_get_current_user();
    $from = return_path($_SERVER['REQUEST_URI'] ?? '');
    $params = $from ? ['from' => $from] : [];
    $target = $user->exists() ? route('my-account') : route('login', $params);
    ob_start();
    ?>
    <div class="cwsu-menu">
        <a class="cwsu-trigger" href="<?php echo esc_url($target); ?>">
            <?php if ($user->exists()) : ?>
                <?php echo avatar($user); ?><span class="cwsu-name"><?php echo esc_html($user->display_name); ?></span>
            <?php else : ?>Login<?php endif; ?>
        </a>
        <button type="button" class="cwsu-toggle" aria-label="Account menu" aria-expanded="false" aria-controls="cwsu-options"></button>
        <div class="cwsu-options" id="cwsu-options" inert>
            <?php if ($user->exists()) : ?>
                <a href="<?php echo esc_url($target); ?>"><?php echo icon('person'); ?> My Account</a>
                <?php logout_form(); ?>
            <?php else : ?>
                <a href="<?php echo esc_url($target); ?>"><?php echo icon('person'); ?> Log In</a>
                <a href="<?php echo esc_url(route('register', $params)); ?>"><?php echo icon('register'); ?> Register</a>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}, 30, 4);

add_filter('the_privacy_policy_link', static function ($html) {
    if (is_admin() || !did_action('get_footer')) {
        return $html;
    }
    return '<a class="cwsu-contact" href="' . esc_url(home_url('/contact/')) . '">Contact</a> ' . $html;
});
