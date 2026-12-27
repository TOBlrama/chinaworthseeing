<?php
/** Read-only verification of the published index and the actual theme templates. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$check = static function ($pass, $message) {
    if (!$pass) { WP_CLI::error($message); }
};
$gallery = get_page_by_path('experiences/flavours-of-china');
$control = get_page_by_path('plan-your-trip');
$check($gallery && $control, 'Check gallery and control page.');
$index = get_post_meta($gallery->ID, '_cws_flavors', true);
$anchors = get_option('cws_flavors_anchors');
$check($index && $anchors, 'Run sync-flavors.php first.');
$admins = get_users(['role' => 'administrator', 'fields' => 'ID', 'number' => 1]);
$check($admins, 'No administrator available for edit checks.');
wp_set_current_user((int) $admins[0]);

global $wp_query, $wp_the_query;
$count = 0;
foreach ([$gallery->ID, $control->ID, ...array_keys($anchors)] as $id) {
    $wp_query = $wp_the_query = new WP_Query(['page_id' => $id, 'post_type' => 'page', 'post_status' => 'publish']);
    $check($wp_query->have_posts() && get_edit_post_link($id), "Missing page or edit URL: $id");
    $wp_query->the_post();
    ob_start();
    get_template_part('template-parts/content/content', 'page');
    $html = ob_get_clean();
    $wp_query->have_posts();
    $check(get_edit_post_link($id), "Missing edit URL after loop: $id");
    if ($id === $gallery->ID || $id === $control->ID) {
        $footer = str_contains($html, 'entry-footer') || str_contains($html, 'post-edit-link');
        $check($footer === ($id === $control->ID), "Incorrect edit footer: $id");
    }
    if ($id === $gallery->ID) {
        $check(!str_contains($html, '<figure class="post-thumbnail"'), 'Unexpected banner');
        $check(substr_count($html, 'class="cws-food-card"') === count($index), 'Unexpected card count');
        $photos = json_decode(file_get_contents(WPMU_PLUGIN_DIR . '/assets/flavor-photos/credits.json'), true);
        $check($photos && !array_diff_key($photos, $index), 'Check supplementary photo IDs.');
        foreach ($photos as $key => $photo) {
            $food = $index[$key];
            $file = "flavor-photos/$key.webp";
            $size = wp_getimagesize(WPMU_PLUGIN_DIR . '/assets/' . $file);
            $check($food['image'] === $file && $size && [$size[0], $size[1]] === $photo['dimensions']
                && $size[0] * 2 === $size[1] * 3 && str_contains($html, '/assets/' . $file), "Check photo: $key");
            $check($food['credit'] === [$photo['author'], $photo['source'], $photo['license'], $photo['link']]
                && str_contains($html, esc_url($photo['source'])) && str_contains($html, esc_url($photo['link']))
                && str_contains($html, esc_html($photo['title'])), "Check attribution: $key");
        }
        foreach ($index as $key => $food) {
            $check($key === $food['id'] && $food['anchor'] === 'food-' . $key, "Check identity: $key");
            $url = get_permalink($food['target']) . '#' . $food['anchor'];
            $check(substr_count($html, 'href="' . esc_url($url) . '"') === 1, "Check destination: $url");
            $check(isset($food['sources'][$food['target']]), "Missing primary source: $key");
            foreach ($food['sources'] as $source => $kind) {
                $post = get_post($source);
                $check($post && $post->post_status === 'publish' && !$post->post_password, "Check source: $source");
                if ($kind === 'photo') { continue; }
                $group = $kind === 'card' ? 'cards' : 'phrases';
                $check(in_array($key, $anchors[$source][$group] ?? [], true), "Missing anchor mapping: $source / $key");
            }
        }
    }
    foreach ($anchors[$id] ?? [] as $group) {
        foreach ($group as $key) {
            $check(substr_count($html, 'id="food-' . $key . '"') === 1, "Missing or duplicate anchor: $id / $key");
            ++$count;
        }
    }
}
WP_CLI::success(count($index) . " cards, $count source anchors, edit links and control page verified.");
