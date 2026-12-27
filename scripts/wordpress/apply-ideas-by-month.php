<?php
/** Create the twelve monthly layout pages and add the Explore China menu group. Back up first. */
if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

if ( ! function_exists( 'cws_explore_months' ) || ! shortcode_exists( 'cws_month_navigation' ) ) {
	WP_CLI::error( 'Install the updated CWS Explore Navigation plugin first.' );
}

$explore = get_page_by_path( 'explore-china', OBJECT, 'page' );
if ( ! $explore || 'publish' !== $explore->post_status || $explore->post_password ) {
	WP_CLI::error( 'The published Explore China page is required.' );
}

$locations = get_nav_menu_locations();
$menu = wp_get_nav_menu_object( $locations['menu-1'] ?? 0 );
if ( ! $menu ) {
	WP_CLI::error( 'No WordPress menu is assigned to Primary Navigation.' );
}

$items = wp_get_nav_menu_items( $menu->term_id, array( 'post_status' => 'any' ) );
$explore_item = 0;
$items_by_key = array();
foreach ( $items ?: array() as $item ) {
	if ( 'page' === $item->object && (int) $item->object_id === $explore->ID
		&& in_array( 'cws-mega-menu', $item->classes, true ) && 'publish' === $item->post_status ) {
		$explore_item = $item->ID;
	}
	$key = get_post_meta( $item->ID, '_cws_nav_key', true );
	if ( $key ) {
		$items_by_key[ $key ] = $item;
	}
}
if ( ! $explore_item ) {
	WP_CLI::error( 'The Explore China mega menu is missing from Primary Navigation.' );
}
foreach ( array( 'group-places', 'group-experiences', 'group-plan' ) as $key ) {
	if ( ! isset( $items_by_key[ $key ] ) || (int) $items_by_key[ $key ]->menu_item_parent !== $explore_item ) {
		WP_CLI::error( 'Missing Explore China menu group: ' . $key );
	}
}

$months = cws_explore_months();
$pages = array();
foreach ( $months as $slug => $label ) {
	$page = get_page_by_path( 'explore-china/' . $slug, OBJECT, 'page' );
	if ( $page && ( 'publish' !== $page->post_status || $page->post_password ) ) {
		WP_CLI::error( 'Existing monthly page needs review: explore-china/' . $slug );
	}
	$pages[ $slug ] = $page;
}

$group = static function ( $class, $children ) {
	$attrs = wp_json_encode( array( 'className' => $class ) );
	return "\n<!-- wp:group " . $attrs . ' --><div class="wp-block-group ' . esc_attr( $class ) . '">' .
		$children . "</div><!-- /wp:group -->\n";
};
$heading = static function ( $label ) {
	return '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $label ) . '</h2><!-- /wp:heading -->';
};
$empty_paragraph = '<!-- wp:paragraph {"className":"cws-month-copy"} --><p class="cws-month-copy"></p><!-- /wp:paragraph -->';
$destination = $group( 'cws-month-destination',
	$group( 'cws-month-media', '' ) . $group( 'cws-month-description', $empty_paragraph )
);

foreach ( $months as $slug => $label ) {
	if ( $pages[ $slug ] ) {
		continue;
	}

	$title = sprintf( __( 'China in %s', 'cws' ), $label );
	$hero = $group( 'cws-month-section cws-month-hero',
		'<!-- wp:paragraph {"className":"cws-month-label"} --><p class="cws-month-label">' . esc_html__( 'Ideas by Month', 'cws' ) . '</p><!-- /wp:paragraph -->' .
		'<!-- wp:heading {"level":1} --><h1 class="wp-block-heading">' . esc_html( $title ) . '</h1><!-- /wp:heading -->' .
		$group( 'cws-month-media cws-month-media--hero', '' )
	);
	$overview = $group( 'cws-month-section cws-month-overview',
		$group( 'cws-month-introduction', $empty_paragraph ) .
		$group( 'cws-month-aside', $heading( __( 'Plan Your Trip', 'cws' ) ) . $empty_paragraph )
	);
	$destinations = $group( 'cws-month-section',
		$heading( __( 'Where to Go', 'cws' ) ) . str_repeat( $destination, 4 )
	);
	$events = $group( 'cws-month-section',
		$heading( __( 'Festivals & Events', 'cws' ) ) . $empty_paragraph
	);
	$links = $group( 'cws-month-section',
		$heading( __( 'More Ideas by Month', 'cws' ) ) . '<!-- wp:shortcode -->[cws_month_navigation]<!-- /wp:shortcode -->'
	);

	$id = wp_insert_post( wp_slash( array(
		'post_type' => 'page',
		'post_status' => 'publish',
		'post_parent' => $explore->ID,
		'post_author' => $explore->post_author,
		'post_name' => $slug,
		'post_title' => $title,
		'post_content' => $group( 'cws-monthly-guide', $hero . $overview . $destinations . $events . $links ),
		'comment_status' => 'closed',
		'ping_status' => 'closed',
		'meta_input' => array( '_cws_content_status' => 'placeholder' ),
	) ), true );
	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}
	$pages[ $slug ] = get_post( $id );
	WP_CLI::log( 'Created explore-china/' . $slug );
}

$add_item = static function ( $key, $args ) use ( $menu, $items_by_key ) {
	if ( isset( $items_by_key[ $key ] ) ) {
		return $items_by_key[ $key ]->ID;
	}
	$result = wp_update_nav_menu_item( $menu->term_id, 0, $args + array( 'menu-item-status' => 'publish' ) );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	update_post_meta( $result, '_cws_nav_key', $key );
	WP_CLI::log( 'Added menu item: ' . $key );
	return $result;
};

$month_group = $add_item( 'group-ideas-by-month', array(
	'menu-item-title' => __( 'Ideas by Month', 'cws' ),
	'menu-item-type' => 'custom',
	'menu-item-url' => '#',
	'menu-item-parent-id' => $explore_item,
	'menu-item-classes' => 'cws-mega-group cws-mega-group--months',
) );

foreach ( $months as $slug => $label ) {
	$add_item( 'month-' . $slug, array(
		'menu-item-title' => $label,
		'menu-item-type' => 'post_type',
		'menu-item-object' => 'page',
		'menu-item-object-id' => $pages[ $slug ]->ID,
		'menu-item-parent-id' => $month_group,
	) );
}

// Move the native menu items so the visual, keyboard, and mobile orders agree.
$group_ids = array(
	$items_by_key['group-places']->ID,
	$month_group,
	$items_by_key['group-experiences']->ID,
	$items_by_key['group-plan']->ID,
);
$positions = array_map( static function ( $id ) {
	return (int) get_post_field( 'menu_order', $id );
}, $group_ids );
$ordered_positions = $positions;
sort( $ordered_positions, SORT_NUMERIC );
foreach ( $group_ids as $index => $id ) {
	if ( $positions[ $index ] === $ordered_positions[ $index ] ) {
		continue;
	}
	$result = wp_update_post( array( 'ID' => $id, 'menu_order' => $ordered_positions[ $index ] ), true );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
}
if ( $positions !== $ordered_positions ) {
	WP_CLI::log( 'Ordered the four Explore China menu groups.' );
}

$featured = $items_by_key['featured-first-time'] ?? null;
if ( $featured && (int) $featured->menu_item_parent === $explore_item
	&& in_array( 'cws-mega-featured', $featured->classes, true ) ) {
	if ( ! wp_delete_post( $featured->ID, true ) ) {
		WP_CLI::error( 'Could not remove the Featured menu card.' );
	}
	WP_CLI::log( 'Removed the Featured menu card.' );
}
