<?php
/** Fill the existing monthly destination slots from the reviewed content dataset. Back up first. */
if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

require_once __DIR__ . '/lib/monthly-guide-entry.php';

$data_path = __DIR__ . '/data/monthly-destinations.json';
if ( ! is_readable( $data_path ) || ! function_exists( 'cws_explore_months' ) ) {
	WP_CLI::error( 'The monthly destination dataset and Explore Navigation plugin are required.' );
}
$entries = json_decode( file_get_contents( $data_path ), true, 512, JSON_THROW_ON_ERROR );
$months = cws_explore_months();
if ( ! is_array( $entries ) || array_keys( $entries ) !== array_keys( $months ) ) {
	WP_CLI::error( 'The dataset must contain all twelve months in calendar order.' );
}

$resolve_attachment = static function ( $entry ) {
	if ( ! $entry['image'] ) {
		return 0;
	}
	$slug = $entry['image'];
	$ids = get_posts( array(
		'name'        => $slug,
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'numberposts' => 1,
		'fields'      => 'ids',
	) );
	if ( $ids && is_file( get_attached_file( $ids[0] ) ) ) {
		if ( ! empty( $entry['imageCredit'] ) && get_post_meta( $ids[0], '_wp_attachment_image_alt', true ) !== $entry['imageAlt'] ) {
			update_post_meta( $ids[0], '_wp_attachment_image_alt', wp_slash( $entry['imageAlt'] ) );
		}
		return $ids[0];
	}
	if ( empty( $entry['imageCredit'] ) ) {
		return 0;
	}
	if ( $ids || sanitize_title( $slug ) !== $slug ) {
		WP_CLI::error( 'Existing destination attachment needs review: ' . $slug );
	}

	$filename = $slug . '.webp';
	$asset = dirname( __DIR__, 2 ) . '/assets/monthly-destination-photos/' . $filename;
	if ( ! is_readable( $asset ) ) {
		WP_CLI::error( 'Missing reviewed destination photo: ' . $filename );
	}
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$credit = $entry['imageCredit'];
	$temp = wp_tempnam( $filename );
	if ( ! $temp || ! copy( $asset, $temp ) ) {
		WP_CLI::error( 'Could not stage destination photo: ' . $filename );
	}
	$id = media_handle_sideload(
		array( 'name' => $filename, 'tmp_name' => $temp ),
		0,
		null,
		array(
			'post_name'    => $slug,
			'post_title'   => $entry['city'] . ' destination photo',
			'post_content' => implode( "\n", array( $credit['title'], $credit['artist'], $credit['license'], $credit['licenseUrl'], $credit['origin'], $credit['changes'] ) ),
		)
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $temp );
		WP_CLI::error( $filename . ': ' . $id->get_error_message() );
	}
	update_post_meta( $id, '_wp_attachment_image_alt', wp_slash( $entry['imageAlt'] ) );
	WP_CLI::log( 'Imported ' . $filename );
	return $id;
};

$render = static function ( $entry, $month ) use ( $resolve_attachment ) {
	$city = $entry['city'];
	$title = sprintf( '%d. %s, %s', $entry['order'], $city, $entry['province'] );
	$temperature = __( 'To be confirmed', 'cws' );
	$precipitation = $temperature;
	if ( $entry['daytimeTemperature'] !== null ) {
		$temperature = str_replace( '-', '−', number_format( $entry['daytimeTemperature'], 1, '.', '' ) ) . ' °C';
	}
	if ( $entry['rainfall'] !== null ) {
		$precipitation = number_format( $entry['rainfall'], 1, '.', '' ) . ' mm';
		if ( 'total precipitation' === $entry['precipitationKind'] ) {
			$precipitation .= ' (' . __( 'total precipitation', 'cws' ) . ')';
		}
	}

	$attachment_id = $resolve_attachment( $entry );
	return cws_render_monthly_guide_entry(
		$title,
		$entry,
		array(
			__( 'Time difference:', 'cws' ) => $entry['timeDifference'],
			sprintf( __( '%s Temperature (Day):', 'cws' ), $month ) => $temperature,
			sprintf( __( '%s rainfall:', 'cws' ), $month ) => $precipitation,
		),
		$attachment_id
	);
};

$replace_slots = static function ( &$blocks, $articles, &$index ) use ( &$replace_slots ) {
	foreach ( $blocks as &$block ) {
		$is_placeholder = 'core/group' === $block['blockName']
			&& 'cws-month-destination' === ( $block['attrs']['className'] ?? '' );
		$is_article = 'core/html' === $block['blockName']
			&& str_starts_with( trim( $block['innerHTML'] ), '<article class="cws-month-destination cws-month-destination--filled">' );

		if ( $is_placeholder || $is_article ) {
			if ( ! isset( $articles[ $index ] ) ) {
				WP_CLI::error( 'More destination slots than workbook rows.' );
			}
			$html = "\n" . $articles[ $index++ ] . "\n";
			$block = array(
				'blockName'    => 'core/html',
				'attrs'        => array(),
				'innerBlocks'  => array(),
				'innerHTML'    => $html,
				'innerContent' => array( $html ),
			);
		} else {
			$replace_slots( $block['innerBlocks'], $articles, $index );
		}
	}
};

// Prepare every page before writing any content. Existing sections outside the destination slots are retained.
$updates = array();
foreach ( $months as $slug => $label ) {
	$page = get_page_by_path( 'explore-china/' . $slug, OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status || $page->post_password
		|| ! str_contains( $page->post_content, 'className":"cws-monthly-guide"' ) ) {
		WP_CLI::error( 'Existing monthly template required: ' . $slug );
	}
	$rows = $entries[ $slug ];
	if ( ! is_array( $rows ) || count( $rows ) !== 4 ) {
		WP_CLI::error( 'Expected four workbook rows: ' . $slug );
	}

	$articles = array();
	foreach ( $rows as $index => $row ) {
		if ( $slug !== $row['month'] || $index + 1 !== $row['order']
			|| ! $row['city'] || ! $row['province'] || ! trim( $row['description'] ) ) {
			WP_CLI::error( 'Invalid destination row in ' . $slug . ', entry ' . ( $index + 1 ) );
		}
		$articles[] = $render( $row, $label );
	}

	$blocks = parse_blocks( $page->post_content );
	$index = 0;
	$replace_slots( $blocks, $articles, $index );
	if ( 4 !== $index ) {
		WP_CLI::error( 'Expected four destination slots: ' . $slug );
	}
	$content = serialize_blocks( $blocks );
	if ( $page->post_content !== $content ) {
		$updates[ $slug ] = array( 'ID' => $page->ID, 'post_content' => $content );
	}
}

foreach ( $updates as $slug => $update ) {
	$result = wp_update_post( wp_slash( $update ), true );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	WP_CLI::log( 'Updated explore-china/' . $slug );
}
