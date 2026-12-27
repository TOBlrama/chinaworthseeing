<?php
/** Check the installed guides and render Varia's page template as an editor. No writes. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

$root = 'plan-your-trip/entry-visa';
$slugs = ['', 'visa-free-entry', 'tourist-visa', '240-hour-visa-free-transit',
    'airport-transit', 'china-arrival-card', 'customs-entry-regulations'];
$admins = get_users(['role' => 'administrator', 'fields' => 'ID', 'number' => 1]);
if (!$admins) { WP_CLI::error('No administrator available for the edit-link check.'); }
wp_set_current_user((int) $admins[0]);

$check = static function ($ok, $message) {
    if (!$ok) { WP_CLI::error($message); }
};
global $wp_query, $wp_the_query;
$urls = [];
foreach (array_merge($slugs, [null]) as $slug) {
    $control = is_null($slug);
    $path = $control ? 'plan-your-trip' : rtrim("$root/$slug", '/');
    $page = get_page_by_path($path, OBJECT, 'page');
    $check($page && $page->post_status === 'publish' && !$page->post_password, "Missing public page $path");
    $wp_the_query = $wp_query = new WP_Query(['page_id' => $page->ID, 'post_type' => 'page']);
    $check(get_edit_post_link($page->ID), "Cannot edit $path outside loop");
    $wp_query->the_post();
    ob_start();
    get_template_part('template-parts/content/content', 'page');
    $html = ob_get_clean();
    $has_footer = str_contains($html, 'entry-footer') || str_contains($html, 'post-edit-link');
    $check($has_footer === $control, "Incorrect edit footer state on $path");
    $wp_query->have_posts();
    $check(get_edit_post_link($page->ID), "Missing edit URL after loop on $path");
    if ($control) { continue; }

    $check(get_post_meta($page->ID, '_cws_content_status', true) === 'complete', "Check status on $path");
    foreach (['Sources', 'Official Links', 'Last Verified Date', 'cws-entry-lead'] as $needle) {
        $check(str_contains($html, $needle), "Missing $needle on $path");
    }
    $check(!preg_match('/still being prepared|coming soon|\[cws_entry_guides\]|placeholder/i', $html), "Unfinished copy on $path");
    $check(substr_count($html, 'href="' . get_permalink(get_page_by_path($root))) === 6, "Check navigation on $path");
    preg_match_all('~href="(https://[^"]+)"~', $html, $matches);
    $urls = array_merge($urls, $matches[1]);
    WP_CLI::log("$path OK");
}
WP_CLI::success('Guide navigation, metadata, edit links and control page OK. HTTPS links: ' . count(array_unique($urls)));
