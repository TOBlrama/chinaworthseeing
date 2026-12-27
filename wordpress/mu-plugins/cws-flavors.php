<?php
/**
 * Plugin Name: CWS Flavors of China
 * Description: Published food index, filters and links into the original guides.
 */
defined('ABSPATH') || exit;

function cws_flavors_gallery() {
    return is_page('flavours-of-china') && has_shortcode(get_queried_object()->post_content, 'cws_flavors');
}

function cws_flavors_anchors() {
    if (!is_page() || post_password_required(get_queried_object())) { return []; }
    return get_option('cws_flavors_anchors', [])[get_queried_object_id()] ?? [];
}

add_filter('cws_taste_item_anchor', static function ($anchor, $item) {
    $id = cws_flavors_anchors()['cards'][$item['local_name']] ?? '';
    return $id ? 'food-' . $id : $anchor;
}, 10, 2);

// Add anchors only in visible prose, after the existing guide templates have rendered.
// A single paragraph may describe several dishes. Never rewrite attributes or credits.
add_filter('the_content', static function ($html) {
    if (is_admin() || !in_the_loop() || !is_main_query() || get_the_ID() !== get_queried_object_id()) { return $html; }
    $phrases = cws_flavors_anchors()['phrases'] ?? [];
    if (!$phrases) { return $html; }
    $monthly = cws_is_monthly_guide();
    return preg_replace_callback('~<(p|dd)(\s[^>]*)?>([^<>]+)</\1>~u', static function ($m) use (&$phrases, $monthly) {
        if (!$phrases || ($monthly && !str_contains($m[2], 'cws-month-travel-copy'))) { return $m[0]; }
        $copy = $m[3];
        foreach ($phrases as $phrase => $id) {
            $position = stripos($copy, $phrase);
            if ($position === false) { continue; }
            $marked = '<span class="cws-food-mention" id="food-' . esc_attr($id) . '">'
                . substr($copy, $position, strlen($phrase)) . '</span>';
            $copy = substr_replace($copy, $marked, $position, strlen($phrase));
            unset($phrases[$phrase]);
        }
        return "<$m[1]$m[2]>$copy</$m[1]>";
    }, $html) ?? $html;
}, 90);

function cws_experience_gallery() {
    if (cws_flavors_gallery()) { return true; }
    if (!is_page(['history-heritage', 'natural-wonders'])) { return false; }
    $tag = is_page('natural-wonders') ? 'cws_nature' : 'cws_heritage';
    return has_shortcode(get_queried_object()->post_content, $tag);
}

add_action('wp_enqueue_scripts', static function () {
    if (!cws_experience_gallery() && !cws_flavors_anchors()) { return; }
    $asset = '/assets/cws-flavors';
    wp_enqueue_style('cws-flavors', WPMU_PLUGIN_URL . $asset . '.css', [], filemtime(__DIR__ . $asset . '.css'));
    wp_enqueue_script('cws-flavors', WPMU_PLUGIN_URL . $asset . '.js', [], filemtime(__DIR__ . $asset . '.js'), true);
    if (cws_experience_gallery()) {
        add_filter('body_class', static function ($classes) {
            $classes[] = 'cws-flavors-page';
            if (is_page('history-heritage')) { $classes[] = 'cws-heritage-page'; }
            if (is_page('natural-wonders')) { $classes[] = 'cws-nature-page'; }
            return $classes;
        });
    }
});

// Keep the featured photo available for the rest of the site without rendering a banner.
add_filter('varia_can_show_post_thumbnail', static function ($show) {
    return cws_experience_gallery() && get_the_ID() === get_queried_object_id() ? false : $show;
});

// Varia checks the link before emitting its edit-only footer.
add_filter('get_edit_post_link', static function ($link, $id) {
    if (!is_admin() && !doing_action('admin_bar_menu') && in_the_loop() && is_main_query()
        && $id === get_queried_object_id() && cws_experience_gallery()) { return null; }
    return $link;
}, 10, 2);

function cws_experience_image($item) {
    $image = $item['image'];
    if (is_int($image)) {
        return wp_get_attachment_image($image, 'large', false, [
            'loading' => 'lazy', 'decoding' => 'async', 'alt' => '',
            'sizes' => '(max-width: 640px) 90vw, (max-width: 980px) 44vw, 380px',
        ]);
    }
    if (!$image || !is_file(__DIR__ . '/assets/' . $image)) { return ''; }
    return '<img loading="lazy" decoding="async" alt="" src="' . esc_url(WPMU_PLUGIN_URL . '/assets/' . $image) . '">';
}

function cws_experience_filter($name, $title, $all, $choices) { ?>
    <div class="cws-food-group" role="group" aria-label="<?php echo esc_attr($title); ?>" data-filter="<?php echo esc_attr($name); ?>">
        <span class="cws-food-label"><?php echo esc_html($title); ?></span>
        <div class="cws-food-choices">
            <button type="button" value="" aria-pressed="true"><?php echo esc_html($all); ?></button>
            <?php foreach ($choices as $key => $label) : ?>
                <button type="button" value="<?php echo esc_attr($key); ?>" aria-pressed="false"><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>
    </div>
<?php }

add_shortcode('cws_flavors', static function () {
    if (!cws_flavors_gallery() || post_password_required()) { return ''; }
    $foods = get_post_meta(get_queried_object_id(), '_cws_flavors', true);
    if (!$foods) { return ''; }
    $categories = [
        'dish' => __('Signature Dishes', 'cws'), 'snack' => __('Street Food & Snacks', 'cws'),
        'rice' => __('Noodles & Rice', 'cws'), 'dessert' => __('Desserts', 'cws'), 'drinks' => __('Drinks', 'cws'),
    ];
    return cws_experience_grid($foods, $categories,
        __('From traditional street snacks to signature regional dishes, discover the diverse flavors that make Chinese cuisine so distinctive.', 'cws'),
        __('No dishes match both filters. Try another city or category.', 'cws'),
        __('%d result', 'cws'), __('%d results', 'cws'));
});

// Experience cards can link to a whole guide or a specific section within it.
function cws_experience_grid($items, $categories, $lead, $empty, $one, $many, $city_order = []) {
    $cities = $links = $credits = $used = [];
    $targets = array_unique(array_column($items, 'target'));
    foreach (get_posts(['post_type' => 'page', 'post__in' => $targets, 'numberposts' => -1,
        'post_status' => 'publish', 'has_password' => false]) as $page) {
        $links[$page->ID] = get_permalink($page);
    }
    $photos = $missing = [];
    foreach ($items as $item) {
        if (empty($links[$item['target']])) { continue; }
        foreach ($item['places'] as $place) { $cities[sanitize_title($place)] = $place; }
        $used[$item['category']] = true;
        if ($item['image']) { $photos[] = $item; } else { $missing[] = $item; }
    }
    if ($city_order) {
        $order = array_combine(array_map('sanitize_title', $city_order), $city_order);
        $cities = array_intersect_key($order, $cities) + $cities;
    }
    // Keep the six-city opening, then distribute the unillustrated records through the grid.
    $cards = array_splice($photos, 0, 6);
    while ($photos || $missing) {
        if ($photos) { $cards[] = array_shift($photos); }
        if ($missing) { $cards[] = array_shift($missing); }
        if (count($photos) > count($missing)) { $cards[] = array_shift($photos); }
    }
    ob_start(); ?>
    <div class="cws-flavors" data-one="<?php echo esc_attr($one); ?>" data-many="<?php echo esc_attr($many); ?>">
        <p class="cws-food-lead"><?php echo esc_html($lead); ?></p>
        <div class="cws-food-filters" hidden>
            <?php cws_experience_filter('city', __('Filter by City', 'cws'), __('All Cities', 'cws'), $cities); ?>
            <?php cws_experience_filter('category', __('Filter by Category', 'cws'), __('All Categories', 'cws'), array_intersect_key($categories, $used)); ?>
            <div class="cws-food-actions">
                <span role="status" aria-live="polite"></span>
                <button type="button" data-reset><?php esc_html_e('Reset Filters', 'cws'); ?></button>
            </div>
        </div>
        <div class="cws-food-empty" hidden>
            <p><?php echo esc_html($empty); ?></p>
            <button type="button" data-reset><?php esc_html_e('Reset Filters', 'cws'); ?></button>
        </div>
        <div class="cws-food-grid">
            <?php foreach ($cards as $item) :
                $image = cws_experience_image($item);
                if ($image && $item['credit']) { $credits[] = $item; } ?>
                <a class="cws-food-card" href="<?php echo esc_url($links[$item['target']] . (isset($item['anchor']) ? '#' . $item['anchor'] : '')); ?>"
                    data-city="<?php echo esc_attr(implode(' ', array_map('sanitize_title', $item['places']))); ?>"
                    data-category="<?php echo esc_attr($item['category']); ?>">
                    <span class="cws-food-photo" aria-hidden="true">
                        <?php if ($image) { echo $image; } else { ?>
                            <svg viewBox="0 0 80 80" width="72" height="72" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                <path d="M11 39h58a29 26 0 0 1-58 0ZM28 67h24M32 33c-9-8 7-11 0-19M43 33c-9-8 7-11 0-19M54 33c-9-8 7-11 0-19"/>
                            </svg>
                        <?php } ?>
                    </span>
                    <div class="cws-food-copy">
                        <span class="cws-food-place"><?php
                            echo esc_html(implode(' · ', $item['places']));
                            if (!empty($item['source_label'])) { echo ' · ' . esc_html($item['source_label']); }
                        ?></span>
                        <h2><?php echo esc_html($item['title']); ?></h2>
                        <span lang="zh-Hans"><?php echo esc_html($item['zh']); ?></span>
                        <p><?php echo esc_html($item['description']); ?></p>
                        <span class="cws-food-arrow" aria-hidden="true">↗</span>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
        <?php if ($credits) : ?>
            <details class="cws-food-credits">
                <summary><?php esc_html_e('Photo credits', 'cws'); ?></summary>
                <ul>
                <?php foreach ($credits as $item) :
                    $credit = $item['credit']; ?>
                    <li><?php if (!empty($item['photo_title'])) : ?>
                            <?php echo esc_html($item['title']); ?> · <a href="<?php echo esc_url($credit[1]); ?>"><?php echo esc_html($item['photo_title']); ?></a>
                        <?php else : ?>
                            <a href="<?php echo esc_url($credit[1]); ?>"><?php echo esc_html($item['title']); ?></a>
                        <?php endif; ?>
                        · <?php echo esc_html($credit[0]); ?>
                        <?php if (!empty($credit[3])) : ?> · <a href="<?php echo esc_url($credit[3]); ?>"><?php echo esc_html($credit[2]); ?></a><?php endif; ?>
                        <?php if (!empty($item['month'])) : ?>
                            · <?php esc_html_e('Converted to WebP and cropped to 3:2 in layout.', 'cws'); ?>
                        <?php elseif (!empty($item['converted']) || !empty($item['photo_title'])) : ?>
                            · <?php esc_html_e('Cropped to 3:2 and converted to WebP under the same terms.', 'cws'); ?>
                            <?php echo esc_html($item['photo_note'] ?? ''); ?>
                        <?php else : ?>
                            · <?php esc_html_e('Resized and cropped in layout', 'cws'); ?>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
                </ul>
            </details>
        <?php endif; ?>
    </div>
    <?php return ob_get_clean();
}
