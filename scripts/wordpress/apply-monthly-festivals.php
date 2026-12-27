<?php
/** Fill the twelve existing monthly festival slots from the reviewed calendar. Back up first. */
if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once __DIR__ . '/lib/monthly-guide-entry.php';

$data_path = __DIR__ . '/data/monthly-festivals.json';
if ( ! is_readable( $data_path ) || ! function_exists( 'cws_explore_months' ) ) {
	WP_CLI::error( 'The festival dataset and Explore Navigation plugin are required.' );
}

$data = json_decode( file_get_contents( $data_path ), true, 512, JSON_THROW_ON_ERROR );
$year = $data['year'] ?? null;
$entries = $data['months'] ?? array();
$months = cws_explore_months();
if ( ! is_int( $year ) || ! is_array( $entries ) || array_keys( $entries ) !== array_keys( $months ) ) {
	WP_CLI::error( 'The dataset must specify a year and contain all twelve months in calendar order.' );
}

$find_slot = static function ( $block ) {
	if ( 'core/html' === $block['blockName'] ) {
		return str_starts_with( trim( $block['innerHTML'] ), '<!-- cws-month-festivals -->' );
	}
	$children = $block['innerBlocks'];
	return 'core/group' === $block['blockName']
		&& 'cws-month-section' === ( $block['attrs']['className'] ?? '' )
		&& 2 === count( $children )
		&& 'core/heading' === $children[0]['blockName']
		&& 'Festivals & Events' === html_entity_decode( wp_strip_all_tags( $children[0]['innerHTML'] ) )
		&& 'core/paragraph' === $children[1]['blockName']
		&& 'cws-month-copy' === ( $children[1]['attrs']['className'] ?? '' )
		&& '' === trim( wp_strip_all_tags( $children[1]['innerHTML'] ) );
};

$valid_date = static function ( $date ) {
	if ( ! is_string( $date ) || ! preg_match( '/^([0-9]{4})-([0-9]{2})-([0-9]{2})$/', $date, $parts ) ) {
		return false;
	}
	return checkdate( (int) $parts[2], (int) $parts[3], (int) $parts[1] );
};

$resolve_image = static function ( $row ) {
	$slug = $row['image'];
	if ( ! $slug ) {
		return 0;
	}
	if ( empty( $row['imageAlt'] ) ) {
		WP_CLI::error( 'Expected alt text for ' . $slug );
	}
	$ids = get_posts( array(
		'name'        => $slug,
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	if ( $ids ) {
		$id = $ids[0];
		if ( ! wp_attachment_is_image( $id ) || ! is_readable( get_attached_file( $id ) ) ) {
			WP_CLI::error( 'Existing festival attachment needs review: ' . $slug );
		}
		return $id;
	}
	$credit = $row['imageCredit'] ?? null;
	if ( 'cws-festival-photo-' . $row['id'] !== $slug || sanitize_title( $slug ) !== $slug
		|| empty( $credit['title'] ) || empty( $credit['artist'] ) || empty( $credit['license'] )
		|| empty( $credit['origin'] ) || empty( $credit['changes'] ) ) {
		WP_CLI::error( 'Expected a reviewed festival photo and source record for ' . $slug );
	}
	$filename = $slug . '.webp';
	$asset = dirname( __DIR__, 2 ) . '/assets/monthly-festival-photos/' . $filename;
	if ( ! is_readable( $asset ) ) {
		WP_CLI::error( 'Missing reviewed festival photo: ' . $filename );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$temp = wp_tempnam( $filename );
	if ( ! $temp || ! copy( $asset, $temp ) ) {
		if ( $temp ) {
			wp_delete_file( $temp );
		}
		WP_CLI::error( 'Could not stage festival photo: ' . $filename );
	}
	$id = media_handle_sideload(
		array( 'name' => $filename, 'tmp_name' => $temp ),
		0,
		null,
		array(
			'post_name'    => $slug,
			'post_title'   => $row['name'] . ' photo',
			'post_content' => implode( "\n", array( $credit['title'], $credit['artist'], $credit['license'], $credit['licenseUrl'], $credit['origin'], $credit['changes'] ) ),
		)
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $temp );
		WP_CLI::error( $filename . ': ' . $id->get_error_message() );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $row['imageAlt'] ) );
	WP_CLI::log( 'Imported ' . $filename );
	return $id;
};

$marker = '<!-- cws-month-festivals -->';
$updates = array();
$seen = array();
$month_number = 0;
foreach ( $months as $slug => $label ) {
	++$month_number;
	$month_prefix = sprintf( '%04d-%02d-', $year, $month_number );
	$rows = $entries[ $slug ];
	if ( ! is_array( $rows ) || ! array_is_list( $rows ) || count( $rows ) > 2 ) {
		WP_CLI::error( 'Expected zero to two festival entries in ' . $slug );
	}

	$articles = array();
	$types = array();
	foreach ( $rows as $index => $row ) {
		$id = $row['id'];
		$type = $row['type'];
		$start = $row['startDate'];
		$end = $row['endDate'];
		if ( ! $id || isset( $seen[ $id ] ) || $slug !== $row['month'] || $year !== $row['year']
			|| $index + 1 !== $row['order'] || isset( $types[ $type ] )
			|| ! in_array( $type, array( 'national-festival', 'local-event' ), true )
			|| ( 'national-festival' === $type && 0 !== $index )
			|| empty( $row['name'] ) || $row['name'] !== $row['imageCaption']
			|| empty( $row['description'] ) || empty( $row['dateDisplay'] ) || empty( $row['location'] ) || empty( $row['sourceUrls'] )
			|| ! in_array( $row['dateType'], array( 'fixed', 'lunar', 'solar-term', 'annual' ), true )
			|| ( 'lunar' === $row['dateType'] && empty( $row['lunarDate'] ) )
			|| ( 'annual' !== $row['dateType'] && null === $start )
			|| ( null !== $start && ! $valid_date( $start ) )
			|| ( null !== $end && ( null === $start || ! $valid_date( $end ) || $end < $start ) )
			|| ( null !== $start && ( $start > $month_prefix . '31' || ( $end ?? $start ) < $month_prefix . '01' ) ) ) {
			WP_CLI::error( sprintf( 'Invalid or repeated festival in %s, entry %d.', $slug, $index + 1 ) );
		}
		$seen[ $id ] = true;
		$types[ $type ] = true;

		$articles[] = cws_render_monthly_guide_entry(
			sprintf( '%d. %s', $row['order'], $row['name'] ),
			$row,
			array(
				__( 'When:', 'cws' ) => $row['dateDisplay'],
				__( 'Where:', 'cws' ) => $row['location'],
			),
			$resolve_image( $row ),
			true
		);
	}

	$page = get_page_by_path( 'explore-china/' . $slug, OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status || $page->post_password ) {
		WP_CLI::error( 'Existing monthly page required: ' . $slug );
	}
	$blocks = parse_blocks( $page->post_content );
	$guides = array_filter( $blocks, static function ( $block ) {
		return 'core/group' === $block['blockName']
			&& 'cws-monthly-guide' === ( $block['attrs']['className'] ?? '' );
	} );
	if ( 1 !== count( $guides ) ) {
		WP_CLI::error( 'Expected one monthly guide block: ' . $slug );
	}

	$guide_index = array_key_first( $guides );
	$sections = &$blocks[ $guide_index ]['innerBlocks'];
	$slots = array_filter( $sections, $find_slot );
	if ( 1 !== count( $slots ) ) {
		WP_CLI::error( 'Expected one festival section: ' . $slug );
	}

	$html = "\n" . $marker . "\n";
	if ( $articles ) {
		$heading = esc_html( sprintf( __( 'Festivals & Events in %s', 'cws' ), $label ) );
		$html .= '<section class="cws-month-section cws-month-festivals" aria-labelledby="cws-month-festivals-heading">' . "\n"
			. '<h2 id="cws-month-festivals-heading" class="wp-block-heading">' . $heading . "</h2>\n"
			. implode( "\n", $articles ) . "\n</section>\n";
	}
	$sections[ array_key_first( $slots ) ] = array(
		'blockName'    => 'core/html',
		'attrs'        => array(),
		'innerBlocks'  => array(),
		'innerHTML'    => $html,
		'innerContent' => array( $html ),
	);
	unset( $sections );

	$content = serialize_blocks( $blocks );
	if ( $page->post_content !== $content ) {
		$updates[ $slug ] = array( 'ID' => $page->ID, 'post_content' => $content );
	}
}

foreach ( $updates as $slug => $update ) {
	$result = wp_update_post( wp_slash( $update ), true );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $slug . ': ' . $result->get_error_message() );
	}
	WP_CLI::log( 'Updated explore-china/' . $slug );
}
WP_CLI::success( sprintf( 'Reviewed %d festival entries for %d. Updated %d monthly pages.', count( $seen ), $year, count( $updates ) ) );
