<?php
/** Create missing Beijing guide placeholders. Back up the target site first. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }
$parent = get_page_by_path('destinations/beijing', OBJECT, 'page');
if (!$parent || $parent->post_status !== 'publish') {
    throw new RuntimeException('Published Beijing overview not found.');
}
$guides = [
    'forbidden-city' => 'Forbidden City',
    'great-wall' => 'The Great Wall',
    'food-culture' => 'Beijing Food & Culture',
];
// Check all existing destinations before creating anything; preserve editor content.
foreach ($guides as $slug => $title) {
    $existing = get_page_by_path('destinations/beijing/'.$slug, OBJECT, 'page');
    if ($existing && $existing->post_status !== 'publish') {
        throw new RuntimeException('Existing guide is not published: '.$slug);
    }
}
foreach ($guides as $slug => $title) {
    $page = get_page_by_path('destinations/beijing/'.$slug, OBJECT, 'page');
    if ($page) { echo 'Kept existing guide: '.$slug.PHP_EOL; continue; }
    $content = '<!-- wp:paragraph --><p>This guide is being prepared. Explore the Beijing overview while we put together the details.</p><!-- /wp:paragraph -->';
    $content .= '<!-- wp:paragraph --><p><a href="'.esc_url(get_permalink($parent)).'">← Back to Beijing</a></p><!-- /wp:paragraph -->';
    $id = wp_insert_post([
        'post_type' => 'page', 'post_status' => 'publish', 'post_parent' => $parent->ID,
        'post_name' => $slug, 'post_title' => $title, 'post_content' => $content,
        'comment_status' => 'closed', 'ping_status' => 'closed',
    ], true);
    if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
    update_post_meta($id, '_cws_content_status', 'placeholder');
    echo 'Created guide: '.$slug.' ('.$id.')'.PHP_EOL;
}
