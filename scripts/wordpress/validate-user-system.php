<?php
/** Read-only Studio smoke check. Never print identifiers, mail contents or sessions. */
defined('WP_CLI') && WP_CLI || exit;
if (!function_exists('CWS\\Members\\table')) {
    WP_CLI::error('ChinaWorthSeeing User System is not active.');
}
global $wpdb;
$table = \CWS\Members\table();
$columns = $wpdb->get_col("SHOW COLUMNS FROM $table");
$events = $wpdb->get_col("SELECT DISTINCT event FROM $table");
$roles = count_users()['avail_roles'];
$checks = [
    'schema' => !array_diff(['id', 'user_id', 'actor_id', 'event', 'occurred_at'], $columns),
    'activity_types' => !array_diff($events, array_keys(\CWS\Members\EVENTS)),
    'retention' => (bool) wp_next_scheduled('cws_member_retention'),
    'subscriber_baseline' => !get_role('subscriber')->has_cap('edit_users')
        && !get_role('subscriber')->has_cap('manage_options'),
    'admin_preserved' => !empty($roles['administrator']),
    'restricted_return' => \CWS\Members\return_path('https://example.invalid/elsewhere/') === ''
        && \CWS\Members\return_path('//example.invalid/') === '',
    'page_conflicts' => !array_filter(array_keys(\CWS\Members\ROUTES), 'get_page_by_path'),
    'contact' => (bool) get_page_by_path('contact'),
    'password_minimum' => \CWS\Members\password_minimum('register') === 8
        && \CWS\Members\password_minimum('my-account') === 8
        && \CWS\Members\password_minimum('reset-password') === 12,
    'profile_options' => isset(\CWS\Members\countries()['GB']) && count(\CWS\Members\INTERESTS) === 10,
    'thumbnail_support' => function_exists('imagecreatefromstring') && function_exists('imagejpeg'),
];
WP_CLI::line(wp_json_encode([
    'checks' => $checks, 'subscribers' => $roles['subscriber'] ?? 0,
    'observed_events' => array_values(array_intersect(array_keys(\CWS\Members\EVENTS), $events)),
], JSON_PRETTY_PRINT));
if (in_array(false, $checks, true)) {
    WP_CLI::error('Review the failed checks.');
}
