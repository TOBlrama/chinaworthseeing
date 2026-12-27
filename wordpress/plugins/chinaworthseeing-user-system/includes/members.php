<?php
namespace CWS\Members;
defined('ABSPATH') || exit;

const EVENTS = [
    'register' => '注册', 'login' => '登录', 'logout' => '退出',
    'profile' => '修改资料', 'password' => '更新密码',
    'disable' => '停用账户', 'enable' => '恢复账户',
];

function table(): string {
    global $wpdb;
    return $wpdb->prefix . 'cws_member_events';
}

function install(): void {
    global $wpdb;
    foreach (ROUTES as $slug => $title) {
        if (get_page_by_path($slug)) {
            wp_die(esc_html("Existing page conflicts with /$slug/. Resolve the route before activation."));
        }
    }
    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    $table = table();
    dbDelta("CREATE TABLE $table (
        id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
        user_id bigint(20) unsigned NOT NULL,
        actor_id bigint(20) unsigned NOT NULL,
        event varchar(24) NOT NULL,
        occurred_at bigint(20) unsigned NOT NULL,
        PRIMARY KEY  (id),
        KEY member_time (user_id,occurred_at),
        KEY event_time (event,occurred_at),
        KEY recorded (occurred_at)
    ) " . $wpdb->get_charset_collate() . ';');
    if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $wpdb->esc_like($table))) !== $table) {
        wp_die('Member log storage unavailable.');
    }
    if (!wp_next_scheduled('cws_member_retention')) {
        wp_schedule_event(time() + DAY_IN_SECONDS, 'daily', 'cws_member_retention');
    }
}

add_action('cws_member_retention', static function () {
    global $wpdb;
    $wpdb->query($wpdb->prepare('DELETE FROM ' . table() . ' WHERE occurred_at < %d', time() - 30 * DAY_IN_SECONDS));
});

function member($user): bool {
    return $user instanceof \WP_User && array_values($user->roles) === ['subscriber']
        && !user_can($user, 'manage_options') && !user_can($user, 'edit_users') && !is_super_admin($user->ID);
}

function disabled($user): bool {
    return member($user) && get_user_meta($user->ID, '_cws_disabled', true) === '1';
}

function record($user, string $event, int $actor = 0): void {
    global $wpdb;
    if (!member($user) || !isset(EVENTS[$event])) {
        return;
    }
    $now = time();
    if ($event === 'login') {
        update_user_meta($user->ID, '_cws_last_login', $now);
    }
    if (!$wpdb->insert(table(), ['user_id' => $user->ID, 'actor_id' => $actor ?: $user->ID,
        'event' => $event, 'occurred_at' => $now], ['%d', '%d', '%s', '%d'])) {
        error_log('CWS: activity storage unavailable.');
    }
}

add_action('user_register', static fn($id) => record(get_userdata($id), 'register'));
add_action('wp_login', static fn($login, $user) => record($user, 'login'), 10, 2);
add_action('wp_logout', static fn($id) => record(get_userdata($id), 'logout'));
add_action('profile_update', static function ($id, $old) {
    $user = get_userdata($id);
    if ($user && ($old->display_name !== $user->display_name || $old->user_email !== $user->user_email)) {
        record($user, 'profile', get_current_user_id());
    }
}, 10, 2);
add_action('after_password_reset', static function ($user) {
    if (member($user)) {
        \WP_Session_Tokens::get_instance($user->ID)->destroy_all();
        record($user, 'password');
    }
});
add_action('deleted_user', static function ($id) {
    global $wpdb;
    $wpdb->delete(table(), ['user_id' => $id], ['%d']);
});

add_filter('authenticate', static function ($user) {
    if (disabled($user)) {
        return new \WP_Error('cws_disabled', 'Sign in is unavailable. Please contact us.');
    }
    return $user;
}, PHP_INT_MAX);
add_filter('determine_current_user', static function ($id) {
    return $id && disabled(get_userdata($id)) ? 0 : $id;
}, PHP_INT_MAX);
add_filter('allow_password_reset', static fn($allowed, $id) => disabled(get_userdata($id)) ? false : $allowed, 10, 2);
add_filter('wp_is_application_passwords_available_for_user', static fn($ok, $user) => !member($user) && $ok, 10, 2);
add_filter('show_admin_bar', static fn($show) => !member(wp_get_current_user()) && $show);
add_action('admin_init', static function () {
    if (!wp_doing_ajax() && !wp_doing_cron() && member(wp_get_current_user())) {
        go(route('my-account'));
    }
});
add_filter('login_redirect', static fn($url, $requested, $user) => member($user) ? route('my-account') : $url, 10, 3);
add_filter('rest_pre_dispatch', static function ($response, $server, $request) {
    // Subscribers use the limited profile form, never the unrestricted native edit route.
    if (member(wp_get_current_user()) && preg_match('~^/wp/v2/users(?:/|$)~', $request->get_route())) {
        return new \WP_Error('cws_restricted', 'Use My Account.', ['status' => 403]);
    }
    return $response;
}, 10, 3);

function avatar(\WP_User $user): string {
    $data = get_user_meta($user->ID, '_cws_avatar', true);
    $initial = wp_html_excerpt($user->display_name, 1) ?: '?';
    $content = $data && is_string($data)
        ? '<img alt="" src="data:image/jpeg;base64,' . esc_attr($data) . '">'
        : esc_html(strtoupper($initial));
    return '<span class="cwsu-avatar" aria-hidden="true">' . $content . '</span>';
}

// Re-encode just the square thumbnail. No public upload, original image or EXIF stored.
function thumbnail(array $file): string {
    $path = $file['tmp_name'] ?? '';
    if (($file['error'] ?? 1) !== UPLOAD_ERR_OK || !is_string($path) || !is_uploaded_file($path)
        || filesize($path) > 2 * MB_IN_BYTES || !function_exists('imagecreatefromstring')) {
        throw new \InvalidArgumentException('Choose a JPEG or PNG file up to 2 MB.');
    }
    $info = wp_getimagesize($path);
    if (!$info || !in_array($info[2], [IMAGETYPE_PNG, IMAGETYPE_JPEG], true)
        || max($info[0], $info[1]) > 4096 || $info[0] * $info[1] > 8000000) {
        throw new \InvalidArgumentException('Use a JPEG or PNG up to 8 megapixels and 4096 pixels per side.');
    }
    $image = @imagecreatefromstring(file_get_contents($path));
    if (!$image) {
        throw new \InvalidArgumentException('The image could not be read.');
    }
    $size = min($info[0], $info[1]);
    $edge = min(384, $size);
    $square = imagecreatetruecolor($edge, $edge);
    imagefill($square, 0, 0, imagecolorallocate($square, 255, 255, 255));
    imagecopyresampled($square, $image, 0, 0, intdiv($info[0]-$size, 2), intdiv($info[1]-$size, 2), $edge, $edge, $size, $size);
    ob_start();
    imagejpeg($square, null, 87);
    $bytes = ob_get_clean();
    if (!$bytes) {
        throw new \InvalidArgumentException('Unable to save the picture.');
    }
    return base64_encode($bytes);
}
