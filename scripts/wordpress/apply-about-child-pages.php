<?php
/** Create the About guides, or pass refresh-meaningful-experiences to update only that guide. Back up first. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

$refresh_experiences = ($args ?? []) === ['refresh-meaningful-experiences'];
if (!empty($args) && !$refresh_experiences) {
    WP_CLI::error('Unknown argument. Use refresh-meaningful-experiences to update the existing guide.');
}

if (!shortcode_exists('cws_about_navigation')) {
    WP_CLI::error('Install the updated CWS Editorial Pages plugin first.');
}

$pages = [];
foreach (['about', 'contact', 'destinations/beijing', 'destinations/shanghai'] as $path) {
    $page = get_page_by_path($path, OBJECT, 'page');
    if (!$page || $page->post_status !== 'publish' || $page->post_password) {
        WP_CLI::error('Missing accessible published page: ' . $path);
    }
    $pages[$path] = $page;
}
$about = $pages['about'];
$wrap = '<div class="cws-ed">';
$nav = '[cws_about_navigation]';
$about_content = $about->post_content;
$wrap_position = strpos($about_content, $wrap);
if ($wrap_position === false) {
    WP_CLI::error('The About page needs its V2 editorial layout.');
}
if (!str_contains($about_content, $nav)) {
    $about_content = substr_replace($about_content, "\n" . $nav, $wrap_position + strlen($wrap), 0);
}

$titles = [
    'responsible-travel' => 'Responsible Travel',
    'meaningful-experiences' => 'Meaningful Experiences',
];
$existing = [];
foreach ($titles as $slug => $title) {
    $page = get_page_by_path('about/' . $slug, OBJECT, 'page');
    if ($page && ($page->post_status !== 'publish' || $page->post_password
        || !str_contains($page->post_content, $nav))) {
        WP_CLI::error('Existing page needs review: about/' . $slug);
    }
    $existing[$slug] = $page;
}

$url = static function ($path) use ($pages) {
    return esc_url(wp_make_link_relative(get_permalink($pages[$path])));
};
$photo = static function ($slug, $alt, $caption, $wide = false) {
    $ids = get_posts([
        'name' => $slug,
        'post_type' => 'attachment',
        'post_status' => 'inherit',
        'numberposts' => 1,
        'fields' => 'ids',
    ]);
    if (!$ids) { return; }
    $image = wp_get_attachment_image($ids[0], $wide ? 'full' : 'large', false, [
        'alt' => $alt,
        'sizes' => $wide ? '(max-width: 1322px) 90vw, 1190px' : '(max-width: 760px) 90vw, 50vw',
    ]);
    if ($image) {
        echo '<figure class="cws-ed-photo">' . $image . '<figcaption>' . esc_html($caption) . '</figcaption></figure>';
    }
};

ob_start(); ?>
<div class="cws-ed">
[cws_about_navigation]
<section class="cws-ed-cover">
    <div>
        <h1 class="cws-ed-about-title">Responsible Travel</h1>
        <p class="cws-ed-lead">A few choices shape how you experience China and how your visit feels to the people who live there. Start with the pace of your trip, where you spend your money and how you share the places you visit.</p>
    </div>
    <?php $photo('03-guilin-karst', 'Karst hills rising above the landscape in Guilin', 'Guilin · Guangxi'); ?>
</section>

<section class="cws-ed-section" aria-labelledby="travel-responsibly">
    <h2 id="travel-responsibly">How You Can Travel Responsibly</h2>
    <div class="cws-ed-columns">
        <article>
            <h3>Give each place more time</h3>
            <p>Try one fewer city and spend the extra night somewhere you want to get to know. Compare rail and air travel door to door, including the time it takes to get to and from each station or airport.</p>
        </article>
        <article>
            <h3>Spend with local businesses</h3>
            <p>Set aside a meal for a neighbourhood restaurant or buy a small souvenir directly from its maker. If a market stall is busy, come back when the seller has time to show you what they make.</p>
        </article>
        <article>
            <h3>Share streets thoughtfully</h3>
            <p>Ask before photographing people, leave room around doorways and follow signs in temples, gardens and parks. On a hutong walk, remember that the lane is also someone’s way home.</p>
        </article>
    </div>
</section>

<section class="cws-ed-section" aria-labelledby="why-travel">
    <h2 id="why-travel">Why Travel with ChinaWorthSeeing?</h2>
    <div class="cws-ed-columns cws-ed-benefits">
        <article>
            <h3>A plan shaped around you</h3>
            <p>Build the route around your dates, interests and pace. Decide early which stops deserve a whole morning and where you’d like a shorter visit.</p>
        </article>
        <article>
            <h3>A perspective from China</h3>
            <p>Get context on which sights fit together, how to connect cities and where to leave room for the unfamiliar parts of a first visit.</p>
        </article>
        <article>
            <h3>Guides you can follow</h3>
            <p>See how visits, walks and meal breaks fit into a day you can explore on your own.</p>
            <p><a href="<?php echo $url('destinations/beijing'); ?>#beijing-itinerary">See the Beijing day itinerary →</a></p>
        </article>
        <article>
            <h3>Control of your bookings</h3>
            <p>Use the links in your plan or choose your own booking channels. You decide when and where to reserve transport, stays and tickets.</p>
        </article>
    </div>
</section>

<section class="cws-ed-end">
    <div><h2>Plan a trip at your pace</h2><p>Tell us where you want to go and what you’d like more time for.</p></div>
    <a class="cws-ed-cta" href="<?php echo $url('contact'); ?>">Start Planning</a>
</section>
</div>
<?php $content['responsible-travel'] = ob_get_clean();

ob_start(); ?>
<div class="cws-ed">
[cws_about_navigation]
<section class="cws-ed-experience-hero">
    <div class="cws-ed-reading">
        <h1 class="cws-ed-about-title">Meaningful Experiences</h1>
        <div>
            <p class="cws-ed-lead">Look back over a palace from the hill behind it. Sit down for the dish you’ve been curious about. Leave enough time to see what’s around the next corner.</p>
            <nav class="cws-ed-jumps" aria-label="Meaningful Experiences sections">
                <a href="#plan-your-experiences">Trip ideas</a>
                <a href="#example-itineraries">Example itineraries</a>
            </nav>
        </div>
    </div>
    <?php $photo('01-great-wall', 'The Great Wall following the ridgeline', 'The Great Wall', true); ?>
</section>

<section class="cws-ed-section" id="plan-your-experiences">
    <h2>Build your trip around what you care about</h2>
    <p>The places you visit, where you wake up and what you know about a place all change how a day feels. Start with one decision in each.</p>
    <div class="cws-ed-columns">
        <article>
            <h3>Give one experience the morning</h3>
            <p>Pick something you’d want time to look at properly. If it’s the Forbidden City, keep the morning for its courtyards and save the afternoon for a walk nearby. If it’s food, plan lunch in a neighbourhood you’d enjoy exploring on foot.</p>
        </article>
        <article>
            <h3>Stay where your day begins</h3>
            <p>Pin the first stop on your map before choosing a hotel area. In Shanghai, compare somewhere near the Old City for a walk-first day with a stay near a metro station if you’ll be crossing the river often.</p>
        </article>
        <article>
            <h3>Find out what you’re looking at</h3>
            <p>Learn one detail before you go. On the Bund, look for the old customs house and its clock tower. Then compare its stone façade with the skyline across the Huangpu. Two buildings can give a whole walk a focus.</p>
        </article>
    </div>
</section>

<section class="cws-ed-section" id="example-itineraries">
    <h2>Two days to build from</h2>
    <div class="cws-ed-experience-routes">
        <article>
            <?php $photo('02-forbidden-city', 'Palace roofs and courtyards in Beijing’s Forbidden City', 'Forbidden City · Beijing'); ?>
            <h3>See the palace from a second angle</h3>
            <p>Inside the Forbidden City, notice how the courtyards open up as you move along the central axis. From Jingshan, look back over the palace roofs and see how those spaces fit together. Then head towards Shichahai for lunch and a walk beside the lakes.</p>
            <p><a href="<?php echo $url('destinations/beijing'); ?>#beijing-itinerary">Follow the Beijing day itinerary →</a></p>
        </article>
        <article>
            <?php $photo('07-shanghai-skyline', 'The Shanghai skyline seen from across the Huangpu River', 'Huangpu River · Shanghai'); ?>
            <h3>Make lunch part of the walk</h3>
            <p>Spend the morning around Yuyuan, pause for xiaolongbao in the Old City, then walk to the Bund. From the riverfront you can look from the older buildings behind you to the towers across the water, all in the same afternoon.</p>
            <p><a href="<?php echo $url('destinations/shanghai'); ?>#shanghai-day">Follow the Old City to Bund walk →</a></p>
        </article>
    </div>
</section>

<section class="cws-ed-end">
    <div><h2>Make room for what interests you</h2><p>Tell us which places, meals or walks you’d like to build your days around.</p></div>
    <a class="cws-ed-cta" href="<?php echo $url('contact'); ?>">Start Planning</a>
</section>
</div>
<?php $content['meaningful-experiences'] = ob_get_clean();

if ($refresh_experiences) {
    $page = $existing['meaningful-experiences'];
    if (!$page) { WP_CLI::error('The existing Meaningful Experiences guide was not found.'); }

    $blocks = "<!-- wp:html -->\n" . trim($content['meaningful-experiences']) . "\n<!-- /wp:html -->";
    if ($page->post_content !== $blocks) {
        $result = wp_update_post(wp_slash(['ID' => $page->ID, 'post_content' => $blocks]), true);
        if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
        WP_CLI::log('Updated about/meaningful-experiences');
    }
    return;
}

foreach ($titles as $slug => $title) {
    if ($existing[$slug]) { continue; }

    $result = wp_insert_post(wp_slash([
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_parent' => $about->ID,
        'post_author' => $about->post_author,
        'post_title' => $title,
        'post_name' => $slug,
        'post_content' => "<!-- wp:html -->\n" . trim($content[$slug]) . "\n<!-- /wp:html -->",
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ]), true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
    WP_CLI::log('Created about/' . $slug);
}

if ($about_content !== $about->post_content) {
    $result = wp_update_post(wp_slash(['ID' => $about->ID, 'post_content' => $about_content]), true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
    WP_CLI::log('Added section navigation to About.');
}
