<?php
/**
 * Plugin Name: CWS City Overview
 * Description: Shared destination overview and day itinerary for configured cities.
 */
if (!defined('ABSPATH')) { exit; }

function cws_city_overview_definition($post) {
    $path = get_page_uri($post);
    if (!preg_match('~^destinations/([a-z0-9-]+)$~D', $path, $match)) {
        return null;
    }

    $slug = $match[1];
    $meta_key = $slug === 'beijing' ? '_cws_beijing_preview_disabled' : '_cws_city_overview_disabled';
    $file = __DIR__ . '/assets/city-overview/' . $slug . '.php';
    if (!is_file($file)) {
        return null;
    }

    return [$slug, $file, $meta_key];
}

function cws_city_overview() {
    if (!is_page() || post_password_required(get_queried_object())) {
        return null;
    }
    $definition = cws_city_overview_definition(get_queried_object());
    if (!$definition) {
        return null;
    }
    [$slug, $file, $meta_key] = $definition;
    if (get_post_meta(get_queried_object_id(), $meta_key, true) === '1') {
        return null;
    }

    return ['slug' => $slug] + (require $file);
}

add_action('add_meta_boxes_page', function ($post) {
    $definition = cws_city_overview_definition($post);
    if (!$definition) { return; }
    [, , $meta_key] = $definition;
    add_meta_box('cws-beijing-preview', $post->post_title . ' 页面显示方式', function ($post) use ($meta_key) {
        wp_nonce_field('cws_beijing_preview', 'cws_beijing_preview_nonce');
        echo '<p>当前设计草图使用独立模板。勾选下方选项并更新页面后，网站将显示编辑器中的正文。</p>';
        echo '<label><input type="checkbox" name="cws_beijing_preview_disabled" value="1" ';
        checked(get_post_meta($post->ID, $meta_key, true), '1');
        echo '> 使用编辑器正文（关闭设计草图）</label>';
    }, 'page', 'side');
});
add_action('save_post_page', function ($post_id, $post) {
    if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)
        || !current_user_can('edit_post', $post_id)
        || !isset($_POST['cws_beijing_preview_nonce'])
        || !is_string($_POST['cws_beijing_preview_nonce'])
        || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['cws_beijing_preview_nonce'])), 'cws_beijing_preview')) { return; }
    $definition = cws_city_overview_definition($post);
    if (!$definition) { return; }
    [, , $meta_key] = $definition;
    update_post_meta($post_id, $meta_key,
        isset($_POST['cws_beijing_preview_disabled']) && $_POST['cws_beijing_preview_disabled'] === '1' ? '1' : '0');
}, 10, 2);
function cws_city_overview_media(array $city, $name, $label) {
    $uploads = wp_upload_dir();
    foreach (['webp', 'jpg', 'png'] as $ext) {
        $file = '/cws-city-images/' . $city['slug'] . '/' . $name . '.' . $ext;
        if (is_file($uploads['basedir'] . $file)) {
            $url = $uploads['baseurl'] . $file . '?v=' . filemtime($uploads['basedir'] . $file);
            break;
        }
    }
    if (!isset($url) && isset($city['media'][$name])) {
        $url = WPMU_PLUGIN_URL . $city['media'][$name];
    }
    if (!isset($url)) {
        return '<span class="cws-bj-placeholder">' . esc_html($label) . '<small>Image coming soon</small></span>';
    }
    $loading = $name === 'hero' ? 'loading="eager" fetchpriority="high"' : 'loading="lazy"';
    return '<img ' . $loading . ' src="' . esc_url($url) . '" alt="' . esc_attr($label) . '">';
}

function cws_city_overview_guide_url(array $city, $slug) {
    $path = 'destinations/' . $city['slug'] . '/' . $slug;
    $page = get_page_by_path($path, OBJECT, 'page');
    return $page ? get_permalink($page) : home_url('/' . $path . '/');
}

/** Beijing's illustration uses percentages. A geographic map uses [lon, lat]. */
function cws_city_map_position(array $point, array $map) {
    if (!isset($map['bounds'])) {
        return $point;
    }

    [$west, $south, $east, $north] = $map['bounds'];
    return [
        round(($point[0] - $west) * 100 / ($east - $west), 3),
        round(($north - $point[1]) * 100 / ($north - $south), 3),
    ];
}

add_action('wp_enqueue_scripts', function () {
    if (cws_city_overview()) {
        wp_enqueue_script('cws-beijing-itinerary', WPMU_PLUGIN_URL . '/assets/cws-beijing-itinerary.js', [], filemtime(__DIR__ . '/assets/cws-beijing-itinerary.js'), true);
        wp_enqueue_style('cws-beijing', WPMU_PLUGIN_URL . '/assets/cws-beijing-overview.css', [], filemtime(__DIR__ . '/assets/cws-beijing-overview.css'));
    }
});

add_filter('body_class', function ($classes) {
    if (cws_city_overview()) {
        $classes[] = 'cws-beijing-preview';
    }
    return $classes;
});

// Varia renders an edit-only footer when the current page has an edit URL.
add_filter('get_edit_post_link', static function ($link, $post_id) {
    if (!is_admin() && !doing_action('admin_bar_menu') && in_the_loop() && is_main_query()
        && $post_id === get_queried_object_id() && cws_city_overview()) {
        return null;
    }
    return $link;
}, 10, 2);

add_filter('the_content', function ($content) {
    if (is_admin() || !in_the_loop() || !is_main_query() || get_the_ID() !== get_queried_object_id()) {
        return $content;
    }
    $city = cws_city_overview();
    if (!$city) {
        return $content;
    }

    $stops = $city['stops'];
    $map = $city['map'];
    $pin_positions = array_map(static function ($stop) use ($map) {
        return cws_city_map_position($stop[4], $map);
    }, $stops);
    $route = $map['points'] ?? [];
    if (!$route) {
        foreach ($stops as $i => $stop) {
            array_push($route, ...($map['legs'][$i - 1] ?? []));
            $route[] = $stop[4];
        }
    }
    $route_points = array_map(static function ($point) use ($map) {
        return implode(',', cws_city_map_position($point, $map));
    }, $route);
    $group_route_visual = in_array($city['slug'], ['xian', 'hangzhou', 'suzhou'], true);

    ob_start(); ?>
<div class="cws-bj">
    <section class="cws-bj-hero">
        <div class="cws-bj-hero-media"><?php echo cws_city_overview_media($city, 'hero', $city['hero_alt']); ?></div>
        <div class="cws-bj-wrap">
            <p class="cws-bj-kicker">EXPLORE CHINA / <?php echo esc_html(strtoupper($city['name'])); ?></p>
            <h1>Discover <?php echo esc_html($city['name']); ?></h1>
            <p><?php echo esc_html($city['tagline']); ?></p>
            <a class="cws-bj-button" href="#<?php echo esc_attr($city['slug']); ?>-highlights">Explore highlights</a> <a class="cws-bj-button secondary" href="#<?php echo esc_attr($city['slug']); ?>-itinerary">Explore the itinerary</a>
        </div>
    </section>

    <section class="cws-bj-wrap cws-bj-section">
        <p class="cws-bj-kicker">01 / GET TO KNOW THE CITY</p>
        <h2>A first look at <?php echo esc_html($city['name']); ?></h2>
        <p><?php echo esc_html($city['intro']); ?></p>
        <div class="cws-bj-facts">
            <div><strong>Best for</strong><?php echo esc_html($city['facts'][0]); ?></div>
            <div><strong>Travel style</strong><?php echo esc_html($city['facts'][1]); ?></div>
            <div><strong>Planning tip</strong><?php echo esc_html($city['facts'][2]); ?></div>
            <div><strong>Before you go</strong><?php echo esc_html($city['facts'][3]); ?></div>
        </div>
    </section>

    <section id="<?php echo esc_attr($city['slug']); ?>-highlights" class="cws-bj-wrap cws-bj-section">
        <?php if (isset($city['legacy_anchors']['highlights'])) : ?>
            <span id="<?php echo esc_attr($city['legacy_anchors']['highlights']); ?>"></span>
        <?php endif; ?>
        <p class="cws-bj-kicker">02 / HIGHLIGHTS</p>
        <h2>Places and experiences</h2>
        <p>A few starting points for exploring the city.</p>
        <div class="cws-bj-grid">
            <?php foreach ($city['highlights'] as [$slug, $title, $description]) :
                $details = $city['highlight_details'][$slug] ?? [];
                $requires_guide = !empty($details['requires_attraction_guide']);
                if (empty($city['attraction_guide_links']) && !$requires_guide) {
                    $url = cws_city_overview_guide_url($city, $slug);
                } else {
                    $path = 'destinations/' . $city['slug'] . '/' . $slug;
                    $guide = function_exists('cws_attraction_definition') ? cws_attraction_definition($path) : null;
                    $page = $guide ? get_page_by_path($path, OBJECT, 'page') : null;
                    $url = $page && $page->post_status === 'publish' && !$page->post_password ? get_permalink($page) : null;
                }
                ?>
                <article class="cws-bj-card">
                    <?php if ($url) : ?>
                        <a class="cws-bj-card-link" href="<?php echo esc_url($url); ?>">
                    <?php elseif ($requires_guide) : ?>
                        <div class="cws-bj-card-link">
                    <?php endif; ?>
                    <div class="cws-bj-image"><?php echo cws_city_overview_media($city, $slug, $details['alt'] ?? $title); ?></div>
                    <div class="cws-bj-card-copy">
                        <h3><?php echo esc_html($title); ?><?php if (!empty($details['chinese_name'])) : ?> <small class="cws-bj-card-local-name" lang="zh-Hans"><?php echo esc_html($details['chinese_name']); ?></small><?php endif; ?></h3>
                        <p><?php echo esc_html($description); ?></p>
                    </div>
                    <?php if ($url) : ?></a><?php elseif ($requires_guide) : ?></div><?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
        <?php if (!empty($city['highlights_note'])) : ?><p class="cws-bj-note"><?php echo esc_html($city['highlights_note']); ?></p><?php endif; ?>
        <?php foreach ($city['highlight_details'] ?? [] as $details) :
            if (empty($details['credit'])) { continue; }
            [$label, $author, $source, $license, $license_url] = $details['credit'];
            ?>
            <p class="cws-bj-note"><a href="<?php echo esc_url($source); ?>"><?php echo esc_html($label); ?></a> · <?php echo esc_html($author); ?> · <a href="<?php echo esc_url($license_url); ?>"><?php echo esc_html($license); ?></a> · resized and cropped for web</p>
        <?php endforeach; ?>
    </section>

    <section id="<?php echo esc_attr($city['slug']); ?>-itinerary" class="cws-bj-band cws-bj-itinerary">
        <div class="cws-bj-section cws-bj-itinerary-wrap">
            <?php if (isset($city['legacy_anchors']['itinerary'])) : ?>
                <span id="<?php echo esc_attr($city['legacy_anchors']['itinerary']); ?>"></span>
            <?php endif; ?>
            <div class="cws-bj-route" data-itinerary>
                <div class="cws-bj-route-plan">
                    <header class="cws-bj-route-header">
                        <p class="cws-bj-kicker">03 / PLAN YOUR DAYS</p>
                        <h2>A day in the city</h2>
                        <p><?php echo esc_html($city['day']); ?></p>
                    </header>
                    <div class="cws-bj-stops">
                        <?php foreach ($stops as $i => [$period, $time, $title, $description]) : ?>
                            <button type="button" class="cws-bj-stop" data-stop="<?php echo esc_attr($i); ?>" aria-pressed="false">
                                <span class="cws-bj-stop-number"><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span><span><span class="cws-bj-stop-period"><?php echo esc_html($period); ?></span><span class="cws-bj-stop-time"><?php echo esc_html($time); ?></span><strong><?php echo esc_html($title); ?></strong><span class="cws-bj-stop-description"><?php echo esc_html($description); ?></span></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php if ($group_route_visual) : ?>
                <div class="cws-bj-route-visual">
                <?php endif; ?>
                <div class="cws-bj-route-map">
                    <img src="<?php echo esc_url(WPMU_PLUGIN_URL . $map['file']); ?>" width="1254" height="1254" loading="lazy" alt="<?php echo esc_attr($map['alt']); ?>">
                    <svg class="cws-bj-route-line" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true"><polyline points="<?php echo esc_attr(implode(' ', $route_points)); ?>" /></svg>
                    <?php foreach ($stops as $i => $stop) : ?>
                        <button type="button" class="cws-bj-pin" data-stop="<?php echo esc_attr($i); ?>" style="left:<?php echo esc_attr($pin_positions[$i][0]); ?>%;top:<?php echo esc_attr($pin_positions[$i][1]); ?>%" aria-label="<?php echo esc_attr(($i + 1) . '. ' . $stop[2]); ?>" aria-pressed="false"><span><?php echo esc_html(sprintf('%02d', $i + 1)); ?></span></button>
                    <?php endforeach; ?>
                </div>
                <div class="cws-bj-route-details">
                    <?php if ($group_route_visual) : ?>
                    <div class="cws-bj-route-captions">
                        <?php foreach ($stops as [, , $title, $description]) : ?>
                            <div class="cws-bj-route-caption" aria-hidden="true">
                                <strong><?php echo esc_html($title); ?></strong><span><?php echo esc_html($description); ?></span>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    <div class="cws-bj-route-caption" aria-live="polite">
                        <strong data-route-title><?php echo esc_html($stops[0][2]); ?></strong><span data-route-description><?php echo esc_html($stops[0][3]); ?></span>
                    </div>
                    <?php if ($group_route_visual) : ?>
                    </div>
                    <?php endif; ?>
                    <p class="cws-bj-route-disclaimer"><?php echo esc_html($map['disclaimer']); ?><?php if (isset($map['credit'])) : ?> <a href="<?php echo esc_url($map['credit'][0]); ?>"><?php echo esc_html($map['credit'][1]); ?></a>.<?php endif; ?></p>
                </div>
                <?php if ($group_route_visual) : ?>
                </div>
                <?php endif; ?>
            </div>
            <p class="cws-bj-note"><?php echo esc_html($city['route_note']); ?> <a href="<?php echo esc_url($city['route_source']); ?>">Check official visitor information</a>. Checked <?php echo esc_html($city['checked']); ?>.</p>
        </div>
    </section>

    <section class="cws-bj-wrap cws-bj-section">
        <p class="cws-bj-kicker">04 / FOOD & CULTURE</p>
        <h2>Taste and experience the city</h2>
        <?php $taste_url = cws_city_overview_guide_url($city, 'food-culture'); ?>
        <div class="cws-bj-split">
            <a class="cws-bj-image cws-bj-food" href="<?php echo esc_url($taste_url); ?>" aria-label="Explore <?php echo esc_attr($city['name']); ?> food and culture"><?php echo cws_city_overview_media($city, 'food-culture', $city['name'] . ' food and culture'); ?></a>
            <div>
                <h3>Local flavours and everyday culture</h3>
                <p><?php echo esc_html($city['taste_intro']); ?></p>
                <a class="cws-bj-guide-link" href="<?php echo esc_url($taste_url); ?>"><span>Explore food &amp; culture</span><span class="cws-bj-guide-arrow" aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    <section class="cws-bj-wrap cws-bj-section">
        <?php if (isset($city['legacy_anchors']['practical'])) : ?>
            <span id="<?php echo esc_attr($city['legacy_anchors']['practical']); ?>"></span>
        <?php endif; ?>
        <p class="cws-bj-kicker">05 / PRACTICAL INFORMATION</p>
        <h2>Plan a smoother visit</h2>
        <div class="cws-bj-grid">
            <?php foreach (['arrival' => 'Getting here', 'transport' => 'Getting around', 'planning' => 'Before you go'] as $key => $title) : ?>
                <article class="cws-bj-card cws-bj-card-copy">
                    <div class="cws-bj-icon" aria-hidden="true"><?php echo cws_city_overview_media($city, 'icon-' . $key, ''); ?></div>
                    <h3><?php echo esc_html($title); ?></h3>
                    <p><?php echo esc_html($city['practical'][$key]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="cws-bj-band">
        <div class="cws-bj-wrap cws-bj-section">
            <p class="cws-bj-kicker">06 / KEEP EXPLORING</p>
            <h2>Where will you go next?</h2>
            <div class="cws-bj-links">
                <?php foreach ($city['next'] as $slug => $label) :
                    $pages = get_posts(['post_type' => 'page', 'name' => $slug, 'numberposts' => 1]);
                    if ($pages) : ?>
                        <a href="<?php echo esc_url(get_permalink($pages[0])); ?>"><?php echo esc_html($label); ?> →</a>
                    <?php endif;
                endforeach; ?>
            </div>
            <p>Have a question about your trip?</p>
            <a class="cws-bj-button" href="<?php echo esc_url(home_url('/contact/')); ?>">Get in touch</a>
        </div>
    </section>
</div>
<?php
    return ob_get_clean();
}, 20);
