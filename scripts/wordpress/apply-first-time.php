<?php
/** One-time guide install. Back up first. With no argument, only check the proposed changes. */
if (!defined('WP_CLI') || !WP_CLI) { exit; }

$published = static function ($path) {
    $page = get_page_by_path($path, OBJECT, 'page');
    if (!$page || $page->post_status !== 'publish' || $page->post_password) {
        WP_CLI::error('Check published page: ' . $path);
    }
    return $page;
};
$first = $published('plan-your-trip/first-time-in-china');
$pay = $published('plan-your-trip/payments-apps');
$plan = $published('plan-your-trip');
$hub = $published('explore-china');
if (get_post_meta($first->ID, '_cws_first_time', true)) {
    WP_CLI::success('Already installed. Preserving current editorial content.');
    return;
}
if (get_post_meta($first->ID, '_cws_content_status', true) !== 'placeholder' ||
    !str_contains($first->post_content, 'Our detailed guide is still being prepared.') ||
    !str_contains($first->post_content, 'cws-managed-explore-architecture-v1') ||
    !in_array($pay->post_title, ['Payments & Apps', 'Payments'], true)) {
    WP_CLI::error('Unexpected guide state. Check for editorial changes.');
}

$media = [
    'bund' => 'mu-plugins/assets/city-taste/shanghai/bund-cycling.webp',
    'wx' => 'plugins/cws-payments-v2/wechat.jpg',
    'ali' => 'plugins/cws-payments-v2/alipay.jpg',
    'amap' => 'mu-plugins/assets/first-time/amap.jpg',
    'didi' => 'mu-plugins/assets/first-time/didi.jpg',
    'meituan' => 'mu-plugins/assets/first-time/meituan.jpg',
];
$urls = ['@payments@' => esc_url(wp_make_link_relative(get_permalink($pay)))];
foreach ($media as $key => $file) {
    if (!is_file(WP_CONTENT_DIR . '/' . $file)) {
        WP_CLI::error('Missing media: ' . $file);
    }
    $urls["@$key@"] = esc_url(wp_make_link_relative(content_url($file)));
}
foreach (['cws-first-time.php', 'assets/cws-first-time.css'] as $file) {
    if (!is_file(WPMU_PLUGIN_DIR . '/' . $file)) {
        WP_CLI::error('Install the first visit layout before updating the page.');
    }
}

// Store each section as a separate WordPress Custom HTML block. No runtime preview dependency.
$blocks = <<<'BLOCKS'
<!-- wp:html -->
<section class="lead">
<figure><img src="@bund@" width="1148" height="1000" fetchpriority="high" alt="A visitor with a yellow bicycle takes a photograph beside the Huangpu River.">
<figcaption><span>The Bund, Shanghai &nbsp;/&nbsp; <span lang="zh-Hans">上海外滩</span></span><a href="https://www.pexels.com/photo/skyline-view-from-shanghai-s-bund-with-tower-37964610/">Photo by Chris Zhou</a></figcaption>
</figure>

<div class="intro">
<h1>First time in China</h1>
<h2>Mobile data</h2>
<p>Before you fly, compare roaming rates with a travel eSIM for mainland China. Check that your phone supports eSIM.</p>
<p>Prefer a local SIM? Take your passport to a China Mobile, China Unicom or China Telecom shop.</p>
</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section aria-labelledby="apps-heading">
<div class="sectionhead"><h2 id="apps-heading">Five useful apps</h2><a href="@payments@">Payments →</a></div>
<ul class="apps">
<li><div class="app"><img src="@wx@" alt="" width="54" height="54"><span><strong>WeChat</strong><small lang="zh-Hans">微信</small></span></div><p>Chat with your guide or pay with WeChat Pay.</p></li>
<li><div class="app"><img src="@ali@" alt="" width="54" height="54"><span><strong>Alipay</strong><small lang="zh-Hans">支付宝</small></span></div><p>Scan a QR code or show yours to pay.</p></li>
<li><div class="app"><img src="@amap@" alt="" width="54" height="54"><span><strong>AMap</strong><small lang="zh-Hans">高德地图</small></span></div><p>Find walking routes and metro connections.</p></li>
<li><div class="app"><img src="@didi@" alt="" width="54" height="54"><span><strong>DiDi China</strong><small lang="zh-Hans">滴滴出行</small></span></div><p>Book a ride and check your pickup point.</p></li>
<li><div class="app"><img src="@meituan@" alt="" width="54" height="54"><span><strong>Meituan</strong><small lang="zh-Hans">美团外卖</small></span></div><p>Order food and check where your hotel accepts deliveries.</p></li>

</ul>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<section aria-labelledby="daily-heading">
<div class="sectionhead"><h2 id="daily-heading">Everyday life</h2></div>
<div class="daily">
<article><h3>Tipping</h3><p>Tips are usually unnecessary at restaurants and hotels. Check the bill for a service charge.</p></article>
<article><h3>Public toilets</h3><p>Search for <b lang="zh-Hans">公厕</b> in AMap to find the nearest public toilet. Carry a small pack of tissues.</p></article>
<article><h3>Plugs and sockets</h3><p>Look for Type A (flat pins), C (round) or I (angled). Some European plugs need an adapter. Check your charger supports 220 V, 50 Hz.</p></article>
<article><h3>Speaking English</h3><p>Don’t count on English outside tourist areas. Save a screenshot of your hotel’s name and address in Chinese for your driver.</p></article>
</div>
</section>
<!-- /wp:html -->

<!-- wp:html -->
<details class="sources"><summary>Sources and photo credit</summary>
<p>Shanghai Municipal Government · <a href="https://english.shanghai.gov.cn/en-Individuals-MobileandInternet-Mobilephone/20260813/cb62ccf29651428f995a92255cd3291a.html">Mobile services</a> · <a href="https://english.shanghai.gov.cn/en-FAQs-LivinginShanghai/20231214/6e73c9e64a174827beeb9b588af1255d.html">Tipping</a> · <a href="https://english.shanghai.gov.cn/en-Individuals-Tourism-TouristServices/20260918/bc8f6f2a776f4790a00a5ea79d139870.html">Finding public toilets</a></p>
<p>Electrical Safety First · <a href="https://www.electricalsafetyfirst.org.uk/safety-advice/travel-advice/china/">Travel adaptors for China</a> · Checked 25 December 2026.</p>
<p><a href="https://www.pexels.com/photo/skyline-view-from-shanghai-s-bund-with-tower-37964610/">The Bund</a> by Chris Zhou, <a href="https://www.pexels.com/license/">Pexels</a>. App icons from the Apple App Store.</p>
</details>
<!-- /wp:html -->
BLOCKS;
$content = strtr($blocks, $urls);
if (preg_match('/@[a-z]+@/', $content) || serialize_blocks(parse_blocks($content)) !== $content) {
    WP_CLI::error('Check guide blocks and image URLs.');
}

$changes = [
    $first->ID => [
        'post_content' => $content,
        'post_excerpt' => 'Mobile data, five useful apps and everyday tips for your first visit to China.',
        'meta_input' => ['_cws_first_time' => '1', '_cws_content_status' => 'complete'],
    ],
];
$old = 'Prepare for the payment and app setup international visitors commonly need.';
$new = 'Learn how to pay in China and check fees and transaction limits.';
$changes[$pay->ID] = ['post_title' => 'Payments'];
if ($pay->post_excerpt === $old) {
    $changes[$pay->ID]['post_excerpt'] = $new;
}
if (get_post_meta($pay->ID, '_cws_content_status', true) === 'placeholder' && str_contains($pay->post_content, $old)) {
    $changes[$pay->ID]['post_content'] = str_replace($old, $new, $pay->post_content);
}
foreach ([$hub, $plan] as $page) {
    $updated = str_replace('Payments &amp; Apps', 'Payments', $page->post_content, $matches);
    if ($matches > 1 || !str_contains($updated, '/plan-your-trip/payments-apps/') ||
        !preg_match('~payments-apps/">(?:<span>)?Payments</~', $updated)) {
        WP_CLI::error('Review payment link on ' . $page->post_title);
    }
    $updated = str_replace($old, $new, $updated);
    if ($updated !== $page->post_content) {
        $changes[$page->ID] = ['post_content' => $updated];
    }
}
$menu = get_nav_menu_locations()['menu-1'] ?? 0;
$matched = 0;
foreach (wp_get_nav_menu_items($menu) ?: [] as $item) {
    if ($item->object === 'page' && (int) $item->object_id === $pay->ID) {
        ++$matched;
        // A blank navigation label inherits the page title.
        $label = get_post_field('post_title', $item->ID, 'raw');
        if (in_array($label, ['Payments & Apps', 'Payments and Apps'], true)) {
            $changes[$item->ID] = ['post_title' => ''];
        } elseif ($label !== '' && $label !== 'Payments') {
            WP_CLI::error('Unexpected custom menu label.');
        }
    }
}
if ($matched !== 1) { WP_CLI::error('Check the primary payment menu entry.'); }
if ($args !== ['apply']) {
    WP_CLI::success('Preflight only. Update IDs: ' . implode(', ', array_keys($changes)));
    return;
}
foreach ($changes as $id => $fields) {
    $result = wp_update_post(wp_slash(['ID' => $id] + $fields), true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
    foreach ($fields as $key => $value) {
        if ($key !== 'meta_input' && get_post_field($key, $id, 'raw') !== $value) {
            WP_CLI::error("Check saved $key on $id.");
        }
    }
}
WP_CLI::success('Updated the first visit guide and payment labels. Both permalinks preserved.');
