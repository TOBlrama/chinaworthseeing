<?php
if (!defined('ABSPATH')) { exit; }

function cws_attraction_photo(array $image, array $guide, $eager = false) {
    [$file, $alt, $width, $height] = $image;
    ?>
    <img src="<?php echo esc_url(WPMU_PLUGIN_URL . $guide['asset_path'] . $file); ?>"
        alt="<?php echo esc_attr($alt); ?>" width="<?php echo (int) $width; ?>" height="<?php echo (int) $height; ?>"
        <?php echo $eager ? 'fetchpriority="high"' : 'loading="lazy"'; ?>>
    <?php
}

function cws_attraction_heading($id, $label, &$index) {
    ?>
    <header class="cws-ag-heading">
        <p class="cws-bj-kicker" aria-hidden="true"><?php echo esc_html(sprintf('%02d', ++$index)); ?></p>
        <h2 id="<?php echo esc_attr($id); ?>"><?php echo esc_html($label); ?></h2>
    </header>
    <?php
}

function cws_attraction_details(array $items) {
    ?>
    <dl class="cws-ag-details">
        <?php foreach ($items as [$label, $value]) : ?>
            <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div>
        <?php endforeach; ?>
    </dl>
    <?php
}

function cws_attraction_table(array $table) {
    ?>
    <table class="cws-ag-table">
        <caption><?php echo esc_html($table['title']); ?></caption>
        <thead><tr><?php foreach ($table['columns'] as $column) : ?>
            <th scope="col"><?php echo esc_html($column); ?></th>
        <?php endforeach; ?></tr></thead>
        <tbody><?php foreach ($table['rows'] as $row) : ?>
            <tr>
                <th scope="row"><?php echo esc_html($row[0]); ?></th>
                <?php foreach (array_slice($row, 1) as $value) : ?><td><?php echo esc_html($value); ?></td><?php endforeach; ?>
            </tr>
        <?php endforeach; ?></tbody>
    </table>
    <?php foreach ($table['notes'] ?? [] as $note) : ?><p><?php echo esc_html($note); ?></p><?php endforeach; ?>
    <?php
}

function cws_attraction_booking(array $tickets) {
    if (empty($tickets['status']) && empty($tickets['notes']) && empty($tickets['links']) && empty($tickets['email'])) {
        return;
    }
    $states = [
        'official' => __('Official Online Booking', 'cws'),
        'third_party' => __('Third-party Online Booking', 'cws'),
        'on_site' => __('On-site Ticket Purchase', 'cws'),
        'free_reserved' => __('Free Admission — Reservation Required', 'cws'),
        'free_open' => __('Free Admission — No Reservation Required', 'cws'),
        'unavailable' => __('Booking Information Unavailable', 'cws'),
    ];
    ?>
    <div class="cws-ag-booking">
        <?php if (isset($states[$tickets['status'] ?? ''])) : ?>
            <p class="cws-bj-kicker"><?php echo esc_html($states[$tickets['status']]); ?></p>
        <?php endif; ?>
        <?php foreach ($tickets['notes'] ?? [] as $note) : ?><p><?php echo esc_html($note); ?></p><?php endforeach; ?>
        <?php foreach ($tickets['links'] ?? [] as $link) : ?>
            <?php if (!empty($link['url'])) : ?>
                <a class="cws-bj-button <?php echo $link['type'] === 'third_party' ? 'secondary' : ''; ?>"
                    href="<?php echo esc_url($link['url']); ?>" target="_blank" rel="noopener">
                    <?php echo esc_html($link['label']); ?> <span aria-hidden="true">↗</span>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if (!empty($tickets['email'])) : ?>
            <p><a href="<?php echo esc_url('mailto:' . $tickets['email']); ?>"><?php echo esc_html($tickets['email']); ?></a></p>
        <?php endif; ?>
    </div>
    <?php
}

function cws_attraction_locations(array $guide) {
    $places = $guide['locations'];
    $origin = $guide['origin'] ?? null;
    $map = $guide['shared_map'] ?? reset($places)['map'] ?? null;
    ?>
    <div class="cws-ag-location">
        <?php if ($origin) : ?>
            <div class="cws-ag-stop">
                <strong><?php echo esc_html($origin['name']); ?></strong>
                <span><?php echo esc_html($origin['label']); ?></span>
            </div>
        <?php endif; ?>
        <?php foreach ($places as $id => $place) : ?>
            <details class="cws-ag-arrival" id="<?php echo esc_attr('transport-' . $id); ?>">
                <summary class="cws-ag-stop">
                    <strong><?php echo esc_html($place['name'] ?? $guide['name']); ?></strong>
                    <span><?php echo esc_html($place['pin'][0] ?? ''); ?></span>
                </summary>
                <?php cws_attraction_location($place, $origin); ?>
            </details>
        <?php endforeach; ?>
        <?php if ($map) { cws_attraction_map($map, $guide['transport_note'] ?? ''); } ?>
    </div>
    <?php
}

function cws_attraction_location(array $location, ?array $origin) {
    $transport = $location['transport'] ?? [];
    if ($origin && !empty($location['pin'])) {
        // Great-circle distance to the arrival pin, not the postal address.
        [, $lat, $lon] = $location['pin'];
        $a = sin(deg2rad($lat - $origin['lat']) / 2) ** 2
            + cos(deg2rad($origin['lat'])) * cos(deg2rad($lat)) * sin(deg2rad($lon - $origin['lon']) / 2) ** 2;
        $km = 12742 * asin(sqrt($a));
        $distance = sprintf(__('%s km straight line', 'cws'), round($km, $km < 10 ? 1 : 0));
        if (!empty($location['drive'])) {
            $distance .= ' · ' . sprintf(__('%s by car', 'cws'), $location['drive']);
        }
        array_unshift($transport, [sprintf(__('From %s', 'cws'), $origin['label']), $distance]);
    }
    ?>
    <div class="cws-ag-arrival-body">
        <?php if (!empty($location['address'])) : ?><p><strong><?php echo esc_html($location['address']); ?></strong></p><?php endif; ?>
        <?php if (!empty($location['chinese_address'])) : ?>
            <p lang="zh-Hans"><?php echo esc_html($location['chinese_address']); ?></p>
            <div class="cws-ag-copy">
                <button hidden class="cws-bj-button secondary" type="button" data-address="<?php echo esc_attr($location['chinese_address']); ?>"
                    data-success="<?php esc_attr_e('Chinese address copied.', 'cws'); ?>"
                    data-failure="<?php esc_attr_e('Select and copy the Chinese address above.', 'cws'); ?>">
                    <?php esc_html_e('Copy Chinese Address', 'cws'); ?>
                </button>
                <span role="status"></span>
            </div>
        <?php endif; ?>
        <?php if ($transport) { cws_attraction_details($transport); } ?>
    </div>
    <?php
}

function cws_attraction_map(array $map, $note) {
    ?>
    <details class="cws-ag-map-details">
        <summary class="cws-ag-stop"><strong><?php esc_html_e('Explore the interactive map', 'cws'); ?></strong></summary>
        <div <?php if (!empty($map['regional'])) : ?>data-regional-map<?php endif; ?> data-attraction-map="<?php echo esc_attr(wp_json_encode($map['points'])); ?>"<?php if (isset($map['padding_y'])) : ?> data-map-padding-y="<?php echo (int) $map['padding_y']; ?>"<?php endif; ?><?php if (isset($map['compact_padding_y'])) : ?> data-map-compact-padding-y="<?php echo (int) $map['compact_padding_y']; ?>"<?php endif; ?>
            data-map-unavailable="<?php esc_attr_e('The map could not load. Expand a location above for its address and public transport options.', 'cws'); ?>">
            <p role="status"></p>
            <noscript><?php esc_html_e('Enable JavaScript for the map, or expand a location above for travel information.', 'cws'); ?></noscript>
        </div>
        <?php if ($note) : ?><p class="cws-ag-note"><?php echo esc_html($note); ?></p><?php endif; ?>
    </details>
    <?php
}

function cws_attraction_crowds(array $crowds) {
    $levels = [
        'low' => __('Low', 'cws'),
        'moderate' => __('Moderate', 'cws'),
        'high' => __('High', 'cws'),
    ];
    ?>
    <figure class="cws-ag-crowds<?php echo !empty($crowds['lift']) ? ' cws-ag-lift' : ''; ?>">
        <h3><?php esc_html_e('Crowd Levels', 'cws'); ?></h3>
        <ol>
            <?php foreach ($crowds['months'] as $item) :
                [$month, $level] = $item; ?>
                <li><div class="cws-ag-<?php echo esc_attr($level); ?>"><strong><?php echo esc_html($month); ?></strong><span><?php echo esc_html($item[2] ?? $levels[$level]); ?></span></div></li>
            <?php endforeach; ?>
        </ol>
        <figcaption>
            <?php if (!empty($crowds['description'])) : ?><?php echo esc_html($crowds['description']); ?><br><?php endif; ?>
            <?php echo esc_html($crowds['note']); ?>
        </figcaption>
    </figure>
    <?php
}

function cws_attraction_durations(array $durations) {
    ?>
    <div>
        <h3><?php esc_html_e('Recommended Visit Duration', 'cws'); ?></h3>
        <dl class="cws-ag-details">
            <?php foreach ($durations as [$name, $time, $description]) : ?>
                <div><dt><?php echo esc_html($name); ?> <span><?php echo esc_html($time); ?></span></dt><dd><?php echo esc_html($description); ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
    <?php
}

function cws_attraction_tickets(array $tickets) {
    ?>
    <div class="<?php echo empty($tickets['prices']) ? '' : 'cws-ag-split'; ?>">
        <?php if (!empty($tickets['prices'])) : ?><div><?php cws_attraction_table($tickets['prices']); ?></div><?php endif; ?>
        <?php cws_attraction_booking($tickets); ?>
    </div>
    <?php
}

/** Keep each destination's information together in the data, grouped by task for readers. */
function cws_attraction_places(array $places, $field) {
    foreach ($places as $id => $place) {
        if (empty($place[$field])) {
            continue;
        }
        ?>
        <details class="cws-ag-place" id="<?php echo esc_attr($field . '-' . $id); ?>">
            <summary>
                <?php echo esc_html($place['name']); ?>
                <?php if (!empty($place['summary'][$field])) : ?><span><?php echo esc_html($place['summary'][$field]); ?></span><?php endif; ?>
            </summary>
            <?php if ($field === 'hours') : ?>
                <?php cws_attraction_table($place['hours']); ?>
            <?php elseif ($field === 'tickets') : ?>
                <?php cws_attraction_tickets($place['tickets']); ?>
            <?php endif; ?>
        </details>
        <?php
    }
}
