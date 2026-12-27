<?php
if (!defined('ABSPATH')) { exit; }

$index = 0;
$labels = $guide['headings'] ?? [];
$places = $guide['locations'] ?? [];
$grouped = !empty($guide['shared_map']);
$highlights = $guide['highlights'] ?? array_filter($places, static function ($place) {
    return !empty($place['experience']);
});
$hours = $grouped ? array_filter(array_column($places, 'hours')) : [];
$admissions = $grouped ? array_filter(array_column($places, 'tickets')) : [];
?>
<div class="cws-bj cws-ag">
    <nav class="cws-bj-wrap cws-ag-breadcrumb" aria-label="<?php esc_attr_e('Breadcrumb', 'cws'); ?>">
        <ol>
            <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'cws'); ?></a></li>
            <li><a href="<?php echo esc_url($city_url); ?>"><?php echo esc_html($guide['city']); ?></a></li>
            <li aria-current="page"><?php echo esc_html($guide['name']); ?></li>
        </ol>
    </nav>

    <header class="cws-bj-hero cws-ag-hero">
        <?php if (!empty($guide['hero_image'])) : ?>
            <div class="cws-bj-hero-media"><?php cws_attraction_photo($guide['hero_image'], $guide, true); ?></div>
        <?php endif; ?>
        <div class="cws-bj-wrap">
            <p class="cws-bj-kicker"><span lang="zh-Hans"><?php echo esc_html($guide['chinese_name']); ?></span> · <?php echo esc_html(($guide['region'] ?? $guide['city']) . ', ' . $guide['country']); ?></p>
            <h1><?php echo esc_html($guide['title'] ?? $guide['name']); ?></h1>
            <?php if (!empty($guide['subtitle'])) : ?><p><?php echo esc_html($guide['subtitle']); ?></p><?php endif; ?>
        </div>
    </header>

    <?php if (!empty($guide['facts'])) : ?>
        <div class="cws-bj-wrap cws-ag-facts">
            <?php cws_attraction_details($guide['facts']); ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($guide['overview'])) : ?>
        <section class="cws-bj-wrap cws-bj-section cws-ag-section" aria-labelledby="discover">
            <div class="cws-ag-split">
                <div>
                    <?php cws_attraction_heading('discover', $labels['overview'] ?? __('Discover', 'cws'), $index); ?>
                    <?php foreach ($guide['overview'] as $paragraph) : ?><p><?php echo esc_html($paragraph); ?></p><?php endforeach; ?>
                </div>
                <?php if (!empty($guide['overview_image'])) : ?>
                    <figure class="cws-ag-editorial-photo">
                        <?php cws_attraction_photo($guide['overview_image'], $guide); ?>
                        <?php if (!empty($guide['overview_caption'])) : ?><figcaption><?php echo esc_html($guide['overview_caption']); ?></figcaption><?php endif; ?>
                    </figure>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($highlights) : ?>
        <section class="cws-bj-wrap cws-bj-section cws-ag-section" aria-labelledby="highlights">
            <?php cws_attraction_heading('highlights', $labels['highlights'] ?? __('What to See', 'cws'), $index); ?>
            <?php if (!empty($guide['highlights_intro'])) : ?><p><?php echo esc_html($guide['highlights_intro']); ?></p><?php endif; ?>
            <div class="cws-ag-highlights">
                <?php foreach ($highlights as $highlight) : ?>
                    <article class="cws-ag-card">
                        <?php if (!empty($highlight['image'])) : ?>
                            <div class="cws-bj-image"><?php cws_attraction_photo($highlight['image'], $guide); ?></div>
                        <?php endif; ?>
                        <div class="cws-ag-card-copy">
                            <h3><?php echo esc_html($highlight['name']); ?></h3>
                            <?php if (!empty($highlight['chinese_name'])) : ?><p class="cws-ag-local-name" lang="zh-Hans"><?php echo esc_html($highlight['chinese_name']); ?></p><?php endif; ?>
                            <?php if (!empty($highlight['experience'])) : ?><p class="cws-ag-experience"><?php echo esc_html($highlight['experience']); ?></p><?php endif; ?>
                            <p><?php echo esc_html($highlight['description']); ?></p>
                            <?php if (!empty($highlight['details'])) { cws_attraction_details($highlight['details']); } ?>
                            <?php if (!empty($highlight['admission'])) : ?><p class="cws-ag-admission"><?php echo esc_html($highlight['admission']); ?></p><?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <?php if (!empty($guide['highlights_note'])) : ?><p class="cws-ag-note"><?php echo esc_html($guide['highlights_note']); ?></p><?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (!empty($guide['locations'])) : ?>
        <section class="cws-ag-band" aria-labelledby="getting-there">
            <div class="cws-bj-wrap cws-bj-section">
                <?php cws_attraction_heading('getting-there', __('Location & Getting There', 'cws'), $index); ?>
                <?php cws_attraction_locations($guide); ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($guide['best_time']) || !empty($guide['crowds'])) : ?>
        <section class="cws-bj-wrap cws-bj-section cws-ag-section" aria-labelledby="best-time">
            <?php cws_attraction_heading('best-time', __('Best Time to Visit', 'cws'), $index); ?>
            <?php if (!empty($guide['best_time'])) : ?>
                <div class="cws-ag-season"><?php cws_attraction_details($guide['best_time']); ?></div>
            <?php endif; ?>
            <?php if (!empty($guide['crowds'])) { cws_attraction_crowds($guide['crowds']); } ?>
        </section>
    <?php endif; ?>

    <?php if (!empty($guide['duration']) || !empty($guide['hours']) || $hours) : ?>
        <section class="cws-bj-wrap cws-bj-section cws-ag-section" aria-labelledby="planning">
            <?php cws_attraction_heading('planning', __('Planning Your Visit', 'cws'), $index); ?>
            <div class="<?php echo !empty($guide['duration']) && (!empty($guide['hours']) || $hours) ? 'cws-ag-split' : ''; ?>">
                <?php if (!empty($guide['duration'])) { cws_attraction_durations($guide['duration']); } ?>
                <?php if (!empty($guide['hours'])) : ?><div><?php cws_attraction_table($guide['hours']); ?></div><?php endif; ?>
                <?php if ($hours) : ?>
                    <div><h3><?php esc_html_e('Opening Hours', 'cws'); ?></h3>
                        <?php cws_attraction_places($places, 'hours'); ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($guide['tickets']) || $admissions) : ?>
        <section class="cws-ag-band cws-ag-ticket-band" aria-labelledby="tickets">
            <div class="cws-bj-wrap cws-bj-section">
                <?php cws_attraction_heading('tickets', __('Tickets & Admission', 'cws'), $index); ?>
                <?php if (!empty($guide['ticket_note'])) : ?><p><?php echo esc_html($guide['ticket_note']); ?></p><?php endif; ?>
                <?php if (!empty($guide['tickets'])) { cws_attraction_tickets($guide['tickets']); } ?>
                <?php if ($admissions) { cws_attraction_places($places, 'tickets'); } ?>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($guide['tips'])) : ?>
        <section class="cws-bj-wrap cws-bj-section cws-ag-section" aria-labelledby="tips">
            <?php cws_attraction_heading('tips', __('Good to Know Before You Go', 'cws'), $index); ?>
            <ul class="cws-ag-tips">
                <?php foreach ($guide['tips'] as [$icon, $label, $description]) : ?>
                    <li>
                        <span aria-hidden="true" class="cws-ag-tip-icon"><?php echo esc_html($icon); ?></span>
                        <div><h3><?php echo esc_html($label); ?></h3><p><?php echo esc_html($description); ?></p></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <footer class="cws-bj-wrap cws-ag-footer">
        <?php if (!empty($guide['last_verified'])) : ?>
            <p><?php esc_html_e('Visitor information verified', 'cws'); ?> <time datetime="<?php echo esc_attr($guide['last_verified']); ?>"><?php echo esc_html(gmdate('j F Y', strtotime($guide['last_verified'] . ' UTC'))); ?></time></p>
        <?php endif; ?>
        <?php if (!empty($guide['sources']) || !empty($guide['photo_credits'])) : ?>
            <details>
                <summary><?php esc_html_e('Sources and photo credits', 'cws'); ?></summary>
                <?php if (!empty($guide['sources'])) : ?>
                    <ul>
                        <?php foreach ($guide['sources'] as [$label, $url]) : ?>
                            <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if (!empty($guide['photo_credits'])) : ?>
                    <ul>
                        <?php foreach ($guide['photo_credits'] as [$label, $author, $url, $license, $license_url]) : ?>
                            <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a> · <?php echo esc_html($author); ?> · <a href="<?php echo esc_url($license_url); ?>"><?php echo esc_html($license); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                    <p><?php esc_html_e('Photos were resized for the web and may be cropped in the layout.', 'cws'); ?></p>
                <?php endif; ?>
            </details>
        <?php endif; ?>
        <a class="cws-bj-guide-link" href="<?php echo esc_url($city_url); ?>"><span aria-hidden="true">←</span> <?php echo esc_html(sprintf(__('Back to %s', 'cws'), $guide['city'])); ?></a>
    </footer>
</div>
