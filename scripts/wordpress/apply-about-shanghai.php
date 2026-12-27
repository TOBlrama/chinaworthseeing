<?php
/** Install the V2 editorial layouts into the two existing pages. Back up first. */
if (!defined('ABSPATH') || !defined('WP_CLI') || !WP_CLI) { exit; }

$pages = [];
foreach (['about', 'destinations/shanghai', 'destinations', 'contact', 'destinations/beijing',
          'plan-your-trip/first-time-in-china'] as $path) {
    $page = get_page_by_path($path, OBJECT, 'page');
    if (!$page || $page->post_status !== 'publish') {
        WP_CLI::error('Missing published page: ' . $path);
    }
    $pages[$path] = $page;
}
$url = static function ($path) use ($pages) {
    return esc_url(wp_make_link_relative(get_permalink($pages[$path])));
};
$photo = static function ($file, $alt, $caption) {
    $uploads = wp_get_upload_dir();
    $id = attachment_url_to_postid($uploads['baseurl'] . '/2026/08/' . $file . '.webp');
    if (!$id) { return; }
    echo '<figure class="cws-ed-photo">' . wp_get_attachment_image($id, 'large', false, [
        'alt' => $alt, 'sizes' => '(max-width: 760px) 92vw, 52vw',
    ]) . '<figcaption>' . esc_html($caption) . '</figcaption></figure>';
};

ob_start(); ?>
<div class="cws-ed">
[cws_about_navigation]
<section class="cws-ed-cover">
<div><p class="cws-ed-label">About ChinaWorthSeeing</p>
<h1>A closer look at China</h1>
<p class="cws-ed-lead">A list of sights tells you what you could see. A travel plan helps you decide where to spend the morning, where to stop for lunch and what can wait until tomorrow.</p>
<p>I’m Yixiang Sheng, the person behind ChinaWorthSeeing. I’m based in China and help international travellers turn the places they’re curious about into a route they can follow.</p></div>
<?php $photo('05-suzhou-garden', 'A view into a garden in Suzhou', 'Suzhou · Jiangsu'); ?>
</section>
<section class="cws-ed-section"><h2>What goes into your plan</h2>
<div class="cws-ed-columns">
<article><h3>Your interests</h3><p>Tell me your dates, who’s travelling and one thing you’d love to make time for. A long lunch or an afternoon in a garden is as good a starting point as a famous sight.</p></article>
<article><h3>Your daily route</h3><p>Your itinerary puts visits in order, with overnight stops, ways to travel between them and space for breaks. You can see which stops belong together before you commit to a booking.</p></article>
<article><h3>Your reservations</h3><p>You book your own transport, stays and tickets. Use the links in your itinerary or book through a channel you already know.</p></article>
</div></section>
<section class="cws-ed-section cws-ed-reading"><div><p class="cws-ed-label">From the Beijing guide</p><h2>From palace courtyards to the lakes</h2></div>
<div><p>Spend the morning inside the Forbidden City. After the north gate, climb Jingshan for a view back over the roofs you’ve just walked beneath. Then head to Shichahai for lunch and leave the afternoon open for the hutong lanes beside the lakes.</p><a href="<?php echo $url('destinations/beijing'); ?>#beijing-itinerary">Read the Beijing day itinerary →</a></div></section>
<section class="cws-ed-end"><div><h2>Tell me about your trip</h2><p>Start with your travel dates and the place you most want to see.</p></div><a class="cws-ed-cta" href="<?php echo $url('contact'); ?>">Start Planning</a></section>
</div>
<?php $content['about'] = ob_get_clean();

ob_start(); ?>
<div class="cws-ed">
<section class="cws-ed-cover"><div><p class="cws-ed-label"><a href="<?php echo $url('destinations'); ?>">Places to go</a> / City guide</p>
<h1>Shanghai</h1><p class="cws-ed-lead">Stand on the Bund and you can see two versions of Shanghai at once. Stone façades line the promenade behind you. Across the Huangpu River, the towers of Pudong rise above the barges.</p>
<nav class="cws-ed-jumps" aria-label="Shanghai guide sections"><a href="#neighbourhoods">Choose a neighbourhood</a><a href="#shanghai-day">Plan your day</a><a href="#prepare">Before you go</a></nav></div>
<?php $photo('07-shanghai-skyline', 'Shanghai skyline across the Huangpu River', 'Shanghai · Huangpu River'); ?></section>
<section class="cws-ed-section" id="neighbourhoods"><h2>Where to spend your time</h2><div class="cws-ed-columns">
<article><h3>The Bund</h3><p>Start here for the skyline. Follow the riverfront on foot, then turn around to take in the clock tower and the old banking buildings along Zhongshan East 1st Road.</p></article>
<article><h3>The Old City</h3><p>Choose the streets around Yuyuan for a lunch stop and a look at the pavilions by the zigzag bridge. The bazaar and Yu Garden are separate places. Allow extra time if you want to visit the garden itself.</p></article>
<article><h3>Former French Concession</h3><p>Choose this area for a slower walk. Around Wukang Road, plane trees shade brick apartment buildings and cafés. Pick a short stretch, then linger over the details above the shopfronts.</p></article>
</div></section>
<section class="cws-ed-section cws-ed-reading" id="shanghai-day"><div><p class="cws-ed-label">A first day on foot</p><h2>From the Old City to the river</h2><p>Keep this day on the west bank. You’ll have the Pudong skyline in view when you reach the water.</p></div>
<ol class="cws-ed-stops">
<li><span>Morning</span><h3>Walk the streets around Yuyuan</h3><p>Begin by the zigzag bridge. If gardens are your main interest, give Yu Garden the morning and keep lunch nearby.</p></li>
<li><span>Lunch</span><h3>Pause for xiaolongbao</h3><p>Look for a dumpling shop in the Old City. Lift a soup dumpling gently onto your spoon and let the broth cool before taking a bite.</p></li>
<li><span>Late afternoon</span><h3>Finish on the Bund</h3><p>Head towards the river and walk north along the promenade. For a shorter day, finish when you find a view you like. For an evening stop, stay to watch the river change colour.</p></li>
</ol></section>
<section class="cws-ed-section cws-ed-reading" id="prepare"><h2>Before you go</h2><div><p><mark>Planning tip</mark> Save the Chinese names for Yuyuan (豫园) and the Bund (外滩) in your map app. If you add a stop in Pudong, plot the river crossing before choosing a dinner spot.</p>
<p class="cws-ed-jumps"><a href="<?php echo $url('plan-your-trip/first-time-in-china'); ?>">First-time visitor guide →</a></p></div></section>
<section class="cws-ed-end"><div><h2>Make Shanghai part of your trip</h2><p>Share how many days you have and where you’d like to go next.</p></div><a class="cws-ed-cta" href="<?php echo $url('contact'); ?>">Start Planning</a></section>
</div>
<?php $content['destinations/shanghai'] = ob_get_clean();

foreach ($content as $path => $html) {
    $blocks = "<!-- wp:html -->\n" . trim($html) . "\n<!-- /wp:html -->";
    if ($pages[$path]->post_content === $blocks) { continue; }
    $result = wp_update_post(wp_slash(['ID' => $pages[$path]->ID, 'post_content' => $blocks]), true);
    if (is_wp_error($result)) { WP_CLI::error($result->get_error_message()); }
    WP_CLI::log('Updated ' . $path);
}
