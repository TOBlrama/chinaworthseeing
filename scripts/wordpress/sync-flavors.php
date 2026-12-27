<?php
/** studio wp --path <site> eval-file <absolute path> [apply]. Default is read-only. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$base = WPMU_PLUGIN_DIR . '/assets/';
$rules = require $base . 'flavors-data.php';
$pages = [];
foreach (get_posts(['post_type' => 'page', 'post_status' => 'publish', 'has_password' => false,
    'numberposts' => -1, 'orderby' => 'ID', 'order' => 'ASC']) as $page) {
    $pages[get_page_uri($page)] = $page;
}
$gallery = $pages['experiences/flavours-of-china'] ?? null;
if (!$gallery || !shortcode_exists('cws_flavors')) {
    WP_CLI::error('Install the MU module and check the original published gallery page.');
}
$installed = has_shortcode($gallery->post_content, 'cws_flavors');
if (!$installed && (get_post_meta($gallery->ID, '_cws_content_status', true) !== 'placeholder'
    || !str_contains($gallery->post_content, 'Our detailed guide is still being prepared.')
    || !str_contains($gallery->post_content, 'cws-managed-explore-architecture-v1'))) {
    WP_CLI::error('The gallery has editorial changes. Preserve them and add [cws_flavors] manually.');
}

$foods = $anchors = $aliases = [];
$add = static function ($id, $page, $kind, $match = '', $month = '') use (&$foods, &$anchors, $rules) {
    if (!isset($foods[$id])) { WP_CLI::error("Unknown food $id"); }
    $food = &$foods[$id];
    $priority = ['card' => 1, 'overview' => 2, 'month' => 3, 'other' => 4, 'photo' => 5][$kind];
    if ($month) {
        $food['months'][] = $month;
    }
    $food['sources'][$page->ID] = $kind;
    if ($kind === 'photo') { return; }
    $key = $kind === 'card' ? 'cards' : 'phrases';
    $anchors[$page->ID][$key][$match] = $id;
    if ($priority < ($food['rank'] ?? 6) ||
        ($priority === 3 && $food['rank'] === 3 && ($rules['preferred_month'][$id] ?? '') === $month)) {
        $food['rank'] = $priority;
        $food['target'] = $page->ID;
    }
};
$lookup = [];
foreach ($rules['cards'] as $id => $spec) {
    $lookup[$spec[0]] = $id;
    $aliases[$id] = $spec[2] ?? [];
}
foreach ($pages as $path => $page) {
    if (!preg_match('~^destinations/([a-z0-9-]+)/food-culture$~D', $path, $m)) { continue; }
    $city = $m[1];
    $parent = $pages["destinations/$city"] ?? null;
    if (!$parent || !is_file($base . "city-taste/$city.php")) { continue; }
    $guide = require $base . "city-taste/$city.php";
    foreach ($guide['sections'] as $section) {
        foreach ($section['items'] as $item) {
            $zh = $item['local_name'];
            $id = $lookup[$zh] ?? array_search($item['title'], array_column($foods, 'title', 'id'), true);
            if (!$id) {
                if ($section['layout'] === 'food') { WP_CLI::error("Classify new dish: $city / $zh"); }
                continue;
            }
            $media = $item['media'];
            $food = $foods[$id] ?? [
                'id' => $id, 'title' => $item['title'], 'zh' => $zh,
                'category' => $rules['cards'][$id][1], 'description' => $item['description'],
                'places' => [], 'months' => [], 'image' => empty($media['file']) ? '' : "city-taste/$city/" . $media['file'],
                'credit' => $media['credit'] ?? [],
            ];
            $food['places'][] = $parent->post_title;
            $foods[$id] = $food;
            $add($id, $page, 'card', $zh);
        }
    }
    $definition = cws_city_overview_definition($parent);
    if (!$definition || get_post_meta($parent->ID, $definition[2], true) === '1') { continue; }
    $overview = require $definition[1];
    foreach ($rules['overview'][$city] ?? [] as $id => $phrase) {
        if ($phrase === 'photo') {
            $add($id, $parent, 'photo');
        } elseif (stripos($overview['taste_intro'], $phrase) !== false) {
            $add($id, $parent, 'overview', $phrase);
        }
    }
}
foreach ($rules['prose'] as $id => [$title, $zh, $category, $places, $terms, $description]) {
    $foods[$id] = compact('id', 'title', 'zh', 'category', 'places', 'description') +
        ['months' => [], 'credit' => [], 'image' => ''];
    $aliases[$id] = $terms;
}
foreach ($rules['other'] as $path => $matches) {
    if (!isset($pages[$path])) { continue; }
    $page = $pages[$path];
    $text = $page->post_content;
    if ($definition = cws_attraction_definition($path)) {
        $text = wp_json_encode($definition);
    } elseif (str_ends_with($path, '/food-culture')) {
        $text = wp_json_encode(require $base . 'city-taste/' . get_post_field('post_name', $page->post_parent) . '.php');
    }
    foreach ($matches as $id => $phrase) {
        if (stripos($text, $phrase) === false) { WP_CLI::error("Check $path / $phrase"); }
        $add($id, $page, 'other', $phrase);
    }
}

// Match only the editorial paragraphs, never photo credits, alt text or month navigation.
foreach (cws_explore_months() as $slug => $label) {
    $page = $pages["explore-china/$slug"] ?? null;
    if (!$page || !str_contains($page->post_content, 'cws-monthly-guide')) {
        WP_CLI::error("Missing monthly guide: $slug");
    }
    preg_match_all('~<p class="cws-month-travel-copy">([^<]+)</p>~u', $page->post_content, $paragraphs);
    if (!$paragraphs[1]) { WP_CLI::error("Check monthly template: $slug"); }
    $text = implode("\n", $paragraphs[1]);
    $local = [];
    preg_match_all('~<article class="cws-month-destination [^"]+">\s*<h3[^>]*>\d+\. ([^,<]+).*?</h3>(.*?)</article>~su',
        $page->post_content, $articles, PREG_SET_ORDER);
    foreach ($articles as $article) {
        preg_match_all('~<p class="cws-month-travel-copy">([^<]+)</p>~u', $article[2], $copy);
        $local[$article[1]] = implode("\n", $copy[1]);
    }
    foreach ($foods as $id => $food) {
        $terms = array_merge([$food['title'], $food['zh']], $aliases[$id]);
        foreach ($terms as $index => $term) {
            $context = $text;
            if ($index >= 2 && in_array($id, $rules['local_aliases'], true)) {
                $context = implode("\n", array_intersect_key($local, array_flip($food['places'])));
            }
            if (!preg_match('~(?<![a-z])' . preg_quote($term, '~') . '(?![a-z])~iu', $context, $hit)) { continue; }
            $phrase = $hit[0] === 'and dumplings' ? 'dumplings' : $hit[0];
            if (substr_count(strtolower($text), strtolower($phrase)) > 1 && $context !== $text) {
                WP_CLI::error("Ambiguous regional reference: $slug / $phrase");
            }
            $add($id, $page, 'month', $phrase, $slug);
            break;
        }
    }
    WP_CLI::log($slug . ' ' . count($paragraphs[1]) . ' paragraphs, ' . count($anchors[$page->ID]['phrases'] ?? []) . ' foods');
}

// Reuse media IDs resolved by slug so a migrated site can build its own index.
foreach ($rules['media'] as $id => $slug) {
    $image = get_page_by_path($slug, OBJECT, 'attachment');
    if (!$image || !wp_attachment_is_image($image->ID)) { continue; }
    $foods[$id]['image'] = $image->ID;
    $foods[$id]['credit'] = [];
    foreach ($pages as $page) {
        if (!str_contains($page->post_content, 'wp-image-' . $image->ID . '"')) { continue; }
        if ($id === 'peking-duck') {
            $add($id, $page, 'photo');
        } elseif (preg_match('~wp-image-' . $image->ID . '".*?(<details class="cws-month-photo-credit">.*?</details>)~s', $page->post_content, $block)
            && preg_match(CWS_MONTHLY_PHOTO_CREDIT, $block[1], $credit)) {
            preg_match('~href="([^"]+)"~', $credit[4], $license);
            $foods[$id]['credit'] = [$credit[3], $credit[1], wp_strip_all_tags($credit[4]), $license[1] ?? ''];
        }
    }
}
$foods['xiaolongbao']['image'] = 'city-taste/shanghai/xiaolongbao.webp';
// Only the retained photo and its attribution are used. The retired guide is not a source.
if (is_file($base . 'city-taste/guangzhou.php')) {
    $dim = require $base . 'city-taste/guangzhou.php';
    foreach ($dim['sections'][0]['items'] as $item) {
        if (($item['media']['file'] ?? '') === 'har-gow.webp') {
            $foods['dim-sum']['image'] = 'city-taste/guangzhou/har-gow.webp';
            $foods['dim-sum']['credit'] = $item['media']['credit'];
        }
    }
}
$tea = 'attraction-guide/hangzhou/longjing-tea-village/';
if (is_file($base . $tea . 'photo-credits.php')) {
    foreach (require $base . $tea . 'photo-credits.php' as $credit) {
        if (str_contains($credit[2], 'Longjing_tea_4.jpg')) {
            $foods['longjing-tea']['image'] = $tea . 'tasting.jpg';
            $foods['longjing-tea']['credit'] = array_slice($credit, 1);
        }
    }
}

// Keep supplementary photos and their attribution together across offline rebuilds.
$photo_dir = 'flavor-photos/';
$manifest = $base . $photo_dir . 'credits.json';
if (!is_readable($manifest)) { WP_CLI::error('Missing food photo manifest.'); }
$photos = json_decode(file_get_contents($manifest), true);
if (!$photos || !is_array($photos)) { WP_CLI::error('Invalid food photo manifest.'); }
foreach ($photos as $id => $photo) {
    if (!isset($foods[$id]) || !preg_match('/^[a-z0-9-]+$/D', $id)) {
        WP_CLI::error("Unknown photo ID: $id");
    }
    foreach (['title', 'author', 'source', 'license', 'link'] as $field) {
        if (empty($photo[$field])) { WP_CLI::error("Missing $field for $id"); }
    }
    $file = $photo_dir . $id . '.webp';
    $size = wp_getimagesize($base . $file);
    if (!$size || $size[2] !== IMAGETYPE_WEBP || $size[0] * 2 !== $size[1] * 3
        || [$size[0], $size[1]] !== ($photo['dimensions'] ?? [])) {
        WP_CLI::error("Missing or invalid 3:2 photo: $file");
    }
    $foods[$id]['image'] = $file;
    $foods[$id]['credit'] = [$photo['author'], $photo['source'], $photo['license'], $photo['link']];
    $foods[$id]['photo_title'] = $photo['title'];
    $foods[$id]['photo_note'] = $photo['note'] ?? '';
}

$ordered = [];
$records = 0;
foreach (array_merge(array_keys($rules['cards']), array_keys($rules['prose'])) as $id) {
    $food = $foods[$id] ?? [];
    if (empty($food['target'])) { WP_CLI::error("Missing live source: $id"); }
    $words = count(preg_split('/\s+/u', trim($food['description'])));
    if ($words < 20 || $words > 35) { WP_CLI::error("Check $id description: $words words"); }
    if (is_string($food['image']) && !is_file($base . $food['image'])) {
        $food['image'] = '';
        $food['credit'] = [];
    }
    $food['places'] = array_values(array_unique($food['places']));
    $food['anchor'] = 'food-' . $id;
    $ordered[$id] = $food;
    $records += count($food['sources']);
    WP_CLI::log(wp_json_encode($food, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
}
WP_CLI::log("$records page-food pairs, " . count($ordered) . ' foods.');
if (($args[0] ?? '') !== 'apply') {
    WP_CLI::success('Preview only. No changes.');
    return;
}
if (!$installed) {
    $result = wp_update_post(wp_slash([
        'ID' => $gallery->ID, 'post_title' => 'Flavors of China', 'post_name' => $gallery->post_name,
        'post_content' => '<!-- wp:shortcode -->[cws_flavors]<!-- /wp:shortcode -->',
    ]), true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
    update_post_meta($gallery->ID, '_cws_content_status', 'complete');
}
update_option('cws_flavors_anchors', $anchors, false);
update_post_meta($gallery->ID, '_cws_flavors', wp_slash($ordered));
if (get_post_meta($gallery->ID, '_cws_flavors', true) !== $ordered || get_option('cws_flavors_anchors') !== $anchors) {
    WP_CLI::error('Stored data failed the read-back check.');
}
WP_CLI::success('Gallery and anchors synchronized.');
