<?php
/**
 * Plugin Name: CWS City Taste & Experience
 * Description: Data-driven food and culture guides for city detail pages.
 */
if (!defined('ABSPATH')) { exit; }

/**
 * A city can opt in with assets/city-taste/{city}.php and a published
 * destinations/{city}/food-culture page.
 */
function cws_city_taste_guide() {
    if (!is_page() || post_password_required(get_queried_object())) {
        return null;
    }

    $path = get_page_uri(get_queried_object());
    if (!preg_match('~^destinations/([a-z0-9-]+)/food-culture$~D', $path, $route)) {
        return null;
    }

    $file = __DIR__ . '/assets/city-taste/' . $route[1] . '.php';
    return is_file($file) ? require $file : null;
}

add_action('wp_enqueue_scripts', static function () {
    $guide = cws_city_taste_guide();
    if (!$guide) {
        return;
    }

    $style = '/assets/cws-city-taste.css';
    wp_enqueue_style('cws-city-taste', WPMU_PLUGIN_URL . $style, [], filemtime(__DIR__ . $style));

    if (in_array(true, array_column($guide['sections'], 'carousel'), true)) {
        $script = '/assets/cws-city-taste.js';
        wp_enqueue_script('cws-city-taste', WPMU_PLUGIN_URL . $script, [], filemtime(__DIR__ . $script), true);
    }
});

add_filter('body_class', static function ($classes) {
    if (cws_city_taste_guide()) {
        $classes[] = 'cws-city-taste-page';
    }
    return $classes;
});

add_filter('document_title_parts', static function ($parts) {
    $guide = cws_city_taste_guide();
    if ($guide) {
        $parts['title'] = $guide['title'];
    }
    return $parts;
});

// Varia checks this URL before rendering the page's entry footer.
add_filter('get_edit_post_link', static function ($link, $post_id) {
    if (!is_admin() && in_the_loop() && is_main_query()
        && $post_id === get_queried_object_id() && cws_city_taste_guide()) {
        return null;
    }
    return $link;
}, 10, 2);

/**
 * Images use bundled assets or a URL. A video accepts a native media URL,
 * an image poster, and optional WebVTT tracks with src, srclang and label.
 */
function cws_city_taste_media(array $media, $asset_url, $hero = false) {
    // A city may leave a media slot blank until a matching asset is cleared.
    if (!$media) {
        return;
    }

    $src = $media['url'] ?? $asset_url . $media['file'];
    if (!empty($media['video'])) { ?>
        <video controls playsinline preload="none" poster="<?php echo esc_url($src); ?>" src="<?php echo esc_url($media['video']); ?>" aria-label="<?php echo esc_attr($media['alt']); ?>">
            <?php foreach ($media['captions'] ?? [] as $track) : ?>
                <track kind="captions" src="<?php echo esc_url($track['src']); ?>" srclang="<?php echo esc_attr($track['srclang']); ?>" label="<?php echo esc_attr($track['label']); ?>">
            <?php endforeach; ?>
            <a href="<?php echo esc_url($media['video']); ?>"><?php esc_html_e('Open video', 'cws'); ?></a>
        </video>
        <?php return;
    } ?>
    <img src="<?php echo esc_url($src); ?>" draggable="false"
        <?php if ($hero && isset($media['small'])) : ?>
            srcset="<?php echo esc_url($asset_url . $media['small']); ?> 760w, <?php echo esc_url($src); ?> <?php echo esc_attr($media['width']); ?>w"
            sizes="100vw"
        <?php endif; ?>
        width="<?php echo esc_attr($media['width']); ?>" height="<?php echo esc_attr($media['height']); ?>"
        alt="<?php echo esc_attr($media['alt']); ?>"
        <?php echo $hero ? 'loading="eager" fetchpriority="high"' : 'loading="lazy" decoding="async"'; ?>>
    <?php
}

function cws_city_taste_section_header(array $section, $heading_id) { ?>
    <header class="cws-taste-section-header">
        <h2 id="<?php echo esc_attr($heading_id); ?>"><?php echo esc_html($section['title']); ?></h2>
        <p><?php echo esc_html($section['intro']); ?></p>
    </header>
    <?php
}

function cws_city_taste_items(array $items, $asset_url) {
    foreach ($items as $item) :
        $anchor = apply_filters('cws_taste_item_anchor', '', $item); ?>
        <article class="cws-taste-item"<?php if ($anchor) : ?> id="<?php echo esc_attr($anchor); ?>"<?php endif; ?>>
            <figure>
                <div class="cws-taste-media">
                    <?php cws_city_taste_media($item['media'], $asset_url); ?>
                </div>
            </figure>
            <div class="cws-taste-item-copy">
                <h3><?php echo esc_html($item['title']); ?> <span lang="zh-Hans"><?php echo esc_html($item['local_name']); ?></span></h3>
                <p><?php echo esc_html($item['description']); ?></p>
            </div>
        </article>
    <?php endforeach;
}

function cws_city_taste_photo_credits(array $sections) {
    $credits = [];
    foreach ($sections as $section) {
        foreach ($section['items'] as $item) {
            if (isset($item['media']['credit'])) {
                $credits[] = [$item['title'], $item['media']['credit']];
            }
        }
    }
    if (!$credits) {
        return;
    }
    ?>
    <details class="cws-taste-wrap cws-taste-credits">
        <summary><?php esc_html_e('Photo credits', 'cws'); ?></summary>
        <ul>
            <?php foreach ($credits as [$title, $credit]) : ?>
                <?php [$author, $source] = $credit; ?>
                <li>
                    <a href="<?php echo esc_url($source); ?>"><?php echo esc_html($title); ?></a>
                    · <?php echo esc_html($author); ?>
                    <?php if (isset($credit[2], $credit[3])) : ?>
                        · <a href="<?php echo esc_url($credit[3]); ?>"><?php echo esc_html($credit[2]); ?></a>
                    <?php endif; ?>
                    · <?php esc_html_e('Resized and cropped in layout', 'cws'); ?>
                </li>
            <?php endforeach; ?>
        </ul>
    </details>
    <?php
}

function cws_city_taste_section(array $section, $asset_url) {
    $layout = $section['layout'];
    $heading_id = 'cws-taste-heading-' . $layout;
    $viewport_id = 'cws-taste-viewport-' . $layout;
    $carousel = !empty($section['carousel']);
    $section_class = $carousel ? 'cws-taste-carousel' : 'cws-taste-wrap';
    ?>
    <section class="<?php echo esc_attr("cws-taste-section cws-taste-{$layout} {$section_class}"); ?>"
        aria-labelledby="<?php echo esc_attr($heading_id); ?>"<?php if ($carousel) : ?> data-taste-carousel<?php endif; ?>>
        <?php if ($carousel) : ?>
            <div class="cws-taste-viewport" id="<?php echo esc_attr($viewport_id); ?>" role="group"
                aria-labelledby="<?php echo esc_attr($heading_id); ?>" tabindex="0" data-taste-viewport>
                <div class="cws-taste-items">
                    <?php cws_city_taste_section_header($section, $heading_id); ?>
                    <?php cws_city_taste_items($section['items'], $asset_url); ?>
                </div>
            </div>
            <div class="cws-taste-controls" data-taste-controls hidden>
                <button type="button" data-taste-direction="-1" aria-controls="<?php echo esc_attr($viewport_id); ?>"
                    aria-label="<?php echo esc_attr(sprintf(__('Previous in %s', 'cws'), $section['title'])); ?>">←</button>
                <button type="button" data-taste-direction="1" aria-controls="<?php echo esc_attr($viewport_id); ?>"
                    aria-label="<?php echo esc_attr(sprintf(__('Next in %s', 'cws'), $section['title'])); ?>">→</button>
            </div>
        <?php else : ?>
            <?php cws_city_taste_section_header($section, $heading_id); ?>
            <div class="cws-taste-items">
                <?php cws_city_taste_items($section['items'], $asset_url); ?>
            </div>
        <?php endif; ?>
    </section>
    <?php
}

add_filter('the_content', static function ($content) {
    if (is_admin() || !in_the_loop() || !is_main_query() || get_the_ID() !== get_queried_object_id()) {
        return $content;
    }

    $guide = cws_city_taste_guide();
    if (!$guide) {
        return $content;
    }

    $parent = wp_get_post_parent_id(get_queried_object_id());
    $asset_url = WPMU_PLUGIN_URL . '/assets/city-taste/' . $guide['city'] . '/';

    ob_start(); ?>
    <div class="cws-city-taste">
        <header class="cws-taste-hero">
            <?php cws_city_taste_media($guide['hero'], $asset_url, true); ?>
            <div class="cws-taste-wrap cws-taste-hero-inner">
                <nav class="cws-taste-breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'cws'); ?>">
                    <ol>
                        <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'cws'); ?></a></li>
                        <li><a href="<?php echo esc_url(get_permalink($parent)); ?>"><?php echo esc_html(get_the_title($parent)); ?></a></li>
                        <li aria-current="page"><?php echo esc_html($guide['title']); ?></li>
                    </ol>
                </nav>
                <div class="cws-taste-hero-copy">
                    <h1><?php echo esc_html($guide['title']); ?></h1>
                    <p><?php echo esc_html($guide['subtitle']); ?></p>
                </div>
            </div>
        </header>

        <?php foreach ($guide['sections'] as $section) {
            cws_city_taste_section($section, $asset_url);
        }
        cws_city_taste_photo_credits($guide['sections']); ?>
    </div>
    <?php return ob_get_clean();
}, 20);
