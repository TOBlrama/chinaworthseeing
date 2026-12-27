<?php
namespace CWS\Members;
defined('ABSPATH') || exit;

use InvalidArgumentException as Invalid;

function post(string $key): string {
    return request_value($_POST, $key);
}

// Restrict returns to local public paths. Never copy arbitrary query strings into links.
function return_path(string $value): string {
    $path = wp_parse_url($value, PHP_URL_PATH);
    if (!is_string($path) || !preg_match('~^/(?:[a-z0-9_-]+/)*$~iD', $path)
        || preg_match('~^/(?:wp-|login/|register/|my-account/|forgot-password/|reset-password/)~i', $path)) {
        return '';
    }
    $base = trailingslashit(wp_parse_url(home_url('/'), PHP_URL_PATH));
    if (!str_starts_with($path, $base) || str_starts_with($value, '//')
        || (wp_parse_url($value, PHP_URL_HOST) && !str_starts_with($value, home_url('/')))) {
        return '';
    }
    return $path;
}

function action_key(string $slug): string {
    $key = 'cws_form_' . $slug;
    if (!is_user_logged_in()) {
        $cookie = 'cws_form_' . COOKIEHASH;
        $seed = request_value($_COOKIE, $cookie);
        if (!preg_match('/^[a-f0-9]{48}$/D', $seed)) {
            $seed = bin2hex(random_bytes(24));
            setcookie($cookie, $seed, ['path' => COOKIEPATH ?: '/', 'secure' => is_ssl(),
                'httponly' => true, 'samesite' => 'Lax']);
        }
        $key .= '_' . $seed;
    }
    return $key;
}

function rate_key(string $kind, string $value): string {
    return 'cws_limit_' . hash_hmac('sha256', $kind . ':' . strtolower($value), wp_salt('nonce'));
}

function limited(string $kind, string $value, int $limit): bool {
    $key = rate_key($kind, $value);
    $count = (int) get_transient($key);
    if ($count >= $limit) {
        return true;
    }
    set_transient($key, $count + 1, 15 * MINUTE_IN_SECONDS);
    return false;
}

function throttle(string $purpose, string $email, int $perAddress, int $perSource): void {
    if (limited($purpose . '_source', $_SERVER['REMOTE_ADDR'] ?? '', $perSource)
        || limited($purpose, $email, $perAddress)) {
        throw new Invalid('Too many attempts. Please try again in 15 minutes.');
    }
}

// Cover the core login form as well. Limit only failed attempts, including unknown names.
add_filter('authenticate', static function ($result, $login, $password) {
    if (!$login || !$password) {
        return $result;
    }
    $source = rate_key('failed_source', $_SERVER['REMOTE_ADDR'] ?? '');
    $account = rate_key('failed', $login);
    if ((int) get_transient($source) >= 40 || (int) get_transient($account) >= 8) {
        return new \WP_Error('cws_limit', 'Too many attempts. Please try again in 15 minutes.');
    }
    if (is_wp_error($result)) {
        limited('failed_source', $_SERVER['REMOTE_ADDR'] ?? '', 40);
        limited('failed', $login, 8);
    } elseif ($result instanceof \WP_User) {
        delete_transient($account);
    }
    return $result;
}, 100, 3);

add_filter('retrieve_password_notification_email', static function ($email, $key, $login, $user) {
    if (member($user)) {
        $url = route('reset-password', ['key' => $key, 'login' => $login]);
        $email['subject'] = 'Reset your ChinaWorthSeeing password';
        $email['message'] = "To set a new password, open this link:\n\n$url\n\nIf you did not request a reset, ignore this email.";
    }
    return $email;
}, 10, 4);

function display_name(): string {
    $value = trim(sanitize_text_field(post('display_name')));
    if ($value === '' || wp_html_excerpt($value, 50) !== $value) {
        throw new Invalid('Enter a display name of up to 50 characters.');
    }
    return $value;
}

function password_minimum(string $slug): int {
    return in_array($slug, ['register', 'my-account'], true) ? 8 : 12;
}

function password(string $slug): string {
    $minimum = password_minimum($slug);
    $p = post('password');
    if ($p !== post('confirm')) {
        throw new Invalid('The passwords do not match.');
    }
    if (strlen($p) > 256 || trim($p) !== $p || !preg_match('/^.{' . $minimum . ',}$/usD', $p)
        || !preg_match('/\p{L}/u', $p) || !preg_match('/[^\p{L}\s]/u', $p)
        || count(array_unique(str_split($p))) < 5) {
        throw new Invalid("Use at least $minimum characters, mixing letters with numbers or symbols. Avoid repeated characters and spaces at the ends.");
    }
    return $p;
}

function handle_request(string $slug): array {
    $user = wp_get_current_user();
    $back = return_path(request_value($_GET, 'from'));
    $args = $back ? ['from' => $back] : [];
    if ($slug === 'my-account' && !$user->exists()) {
        go(route('login'));
    }
    if ($slug !== 'my-account' && $user->exists()) {
        go(route('my-account'));
    }
    $notices = [
        'registered' => 'Account created. Please log in.',
        'updated' => 'Your profile has been saved.',
        'changed' => 'Password updated. Please log in again.',
        'sent' => is_file(WPMU_PLUGIN_DIR . '/cws-local-demo-safety.php')
            ? 'This local demo blocks outgoing emails. No reset email was sent.'
            : 'If this address is registered, check your inbox for a reset link. If it does not arrive, contact us.',
    ];
    $state = [
        'action' => action_key($slug), 'args' => $args, 'error' => '',
        'notice' => $notices[request_value($_GET, 'notice')] ?? '',
    ];
    try {
        if ($slug === 'reset-password') {
            // Exchange the native link for an HttpOnly, path-restricted session cookie
            // before rendering any theme assets or submitting the new password.
            $cookie = 'cws_reset_' . COOKIEHASH;
            $opts = ['path' => wp_parse_url(route($slug), PHP_URL_PATH), 'secure' => is_ssl(),
                'httponly' => true, 'samesite' => 'Lax'];
            if (isset($_GET['key'], $_GET['login']) && $_SERVER['REQUEST_METHOD'] === 'GET') {
                $key = request_value($_GET, 'key');
                $login = request_value($_GET, 'login');
                if (strlen($key) > 128 || strlen($login) > 60 || str_contains($login, ':')) {
                    throw new Invalid('Invalid reset link.');
                }
                setcookie($cookie, $login . ':' . $key, $opts);
                go(route($slug));
            }
            [$login, $key] = array_pad(explode(':', request_value($_COOKIE, $cookie), 2), 2, '');
            $target = check_password_reset_key($key, $login);
            if (!member($target) || disabled($target)) {
                setcookie($cookie, '', $opts);
                throw new Invalid('This reset link is invalid or has expired. Request a new link.');
            }
            $state['action'] .= '_' . $key;
        }
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $state;
        }
        if (!wp_verify_nonce(post('cws_token'), $state['action'])) {
            throw new Invalid('Your form has expired. Refresh the page and try again.');
        }
        if (in_array($slug, ['register', 'login', 'forgot-password'], true)) {
            $email = trim(post('email'));
            if (!is_email($email) || strlen($email) > 100) {
                throw new Invalid('Enter a valid email address.');
            }
        }
        switch ($slug) {
            case 'register':
                throttle('register', $email, 6, 20);
                $name = display_name();
                $secret = password($slug);
                if (email_exists($email)) {
                    throw new Invalid('This email is already registered. Log in or reset your password.');
                }
                $id = wp_insert_user([
                    'user_login' => 'traveller_' . bin2hex(random_bytes(12)),
                    'user_email' => $email, 'display_name' => wp_slash($name),
                    'nickname' => wp_slash($name), 'user_pass' => $secret, 'role' => 'subscriber',
                    'locale' => 'en_US', 'show_admin_bar_front' => 'false',
                ]);
                if (is_wp_error($id)) {
                    throw new Invalid('Unable to create an account. Try another email or log in.');
                }
                go(route('login', ['notice' => 'registered'] + $args));
            case 'login':
                if (post('password') === '' || strlen(post('password')) > 4096) {
                    throw new Invalid('Enter your password.');
                }
                $signed = wp_signon(['user_login' => $email, 'user_password' => post('password'),
                    'remember' => (bool) post('remember')], is_ssl());
                if (is_wp_error($signed)) {
                    throw new Invalid($signed->get_error_code() === 'cws_limit'
                        ? 'Too many attempts. Please try again in 15 minutes.'
                        : 'Unable to log in. Check your email and password or contact us.');
                }
                go($back ?: route('my-account'));
            case 'forgot-password':
                throttle('forgot', $email, 3, 12);
                $target = get_user_by('email', $email);
                if (member($target) && !disabled($target)) {
                    retrieve_password($email);
                }
                go(route('forgot-password', ['notice' => 'sent']));
            case 'reset-password':
                reset_password($target, password($slug));
                setcookie($cookie, '', $opts);
                go(route('login', ['notice' => 'changed']));
            case 'my-account':
                if (post('operation') === 'logout') {
                    wp_logout();
                    go(home_url('/'));
                }
                if (!member($user) || disabled($user)) {
                    throw new Invalid('Use your WordPress profile to manage staff details.');
                }
                if (post('operation') === 'profile') {
                    update_profile($user);
                    go(route('my-account', ['notice' => 'updated']));
                }
                if (post('operation') === 'password') {
                    throttle('change', (string) $user->ID, 8, 40);
                    if (!wp_check_password(post('current'), $user->user_pass, $user->ID)) {
                        throw new Invalid('Your current password is incorrect.');
                    }
                    $next = password($slug);
                    if ($next === post('current')) {
                        throw new Invalid('Choose a different new password.');
                    }
                    reset_password($user, $next);
                    wp_clear_auth_cookie();
                    go(route('login', ['notice' => 'changed']));
                }
                throw new Invalid('Invalid request.');
        }
    } catch (Invalid $error) {
        $state['error'] = $error->getMessage();
        $state['notice'] = '';
    }
    return $state;
}
