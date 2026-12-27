<?php
/** Retire the two planning placeholders. Back up first. Pass "apply" to write. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$published = static function ( $path ) {
	$page = get_page_by_path( $path, OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status ) {
		WP_CLI::error( 'Expected a published page at ' . $path );
	}
	return $page;
};
$plan = $published( 'plan-your-trip' );
$hub = $published( 'explore-china' );
$shanghai = $published( 'destinations/shanghai' );
$menu_id = get_nav_menu_locations()['menu-1'] ?? 0;
$menu = array();
foreach ( wp_get_nav_menu_items( $menu_id ) ?: array() as $item ) {
	$menu[ get_post_meta( $item->ID, '_cws_nav_key', true ) ] = $item;
}
if ( ! isset( $menu['group-plan'] ) || (int) $menu['group-plan']->object_id !== $plan->ID ) {
	WP_CLI::error( 'Unexpected Plan Your Trip menu.' );
}

// Match whole native blocks, leaving all surrounding markup byte-for-byte intact.
$remove = static function ( $content, $class, $path ) {
	$blocks = parse_blocks( $content );
	while ( $blocks ) {
		$block = array_pop( $blocks );
		if ( ( $block['attrs']['className'] ?? '' ) === $class ) {
			$html = serialize_block( $block );
			if ( false !== strpos( $html, $path ) && 1 === substr_count( $content, $html ) && 1 === substr_count( $content, $path ) ) {
				return str_replace( $html, '', $content );
			}
		}
		array_push( $blocks, ...$block['innerBlocks'] );
	}
	WP_CLI::error( 'Expected one ' . $class . ' for ' . $path );
};

$changes = array( $plan->ID => $plan->post_content, $hub->ID => $hub->post_content );
$drafts = array();
foreach ( array( 'when-to-visit', 'getting-around' ) as $slug ) {
	$path = 'plan-your-trip/' . $slug;
	$page = $published( $path );
	$item = $menu[ 'guide-' . $slug ] ?? null;
	if ( ! $item || (int) $item->menu_item_parent !== $menu['group-plan']->ID || (int) $item->object_id !== $page->ID
		|| 'placeholder' !== get_post_meta( $page->ID, '_cws_content_status', true )
		|| get_pages( array( 'parent' => $page->ID ) ) ) {
		WP_CLI::error( 'Review page and menu before retiring ' . $path );
	}
	$drafts[] = $item->ID;
	$drafts[] = $page->ID;
	$changes[ $plan->ID ] = $remove( $changes[ $plan->ID ], 'cws-index-card', '/' . $path . '/' );
	$changes[ $hub->ID ] = $remove( $changes[ $hub->ID ], 'cws-explore-planning__link', '/' . $path . '/' );
}
$changes[ $shanghai->ID ] = str_replace(
	'<a href="/plan-your-trip/getting-around/">Getting around China →</a>', '', $shanghai->post_content, $count
);
if ( 1 !== $count ) {
	WP_CLI::error( 'Review Shanghai guide links.' );
}
foreach ( get_posts( array( 'post_type' => array( 'page', 'post' ), 'post_status' => 'publish', 'numberposts' => -1 ) ) as $post ) {
	if ( preg_match( '~plan-your-trip/(when-to-visit|getting-around)~', $changes[ $post->ID ] ?? $post->post_content ) ) {
		WP_CLI::error( 'Additional link in post ' . $post->ID );
	}
}
if ( array( 'apply' ) !== $args ) {
	WP_CLI::success( 'Preflight only. Three pages to edit, two menu items and two pages to draft.' );
	return;
}
foreach ( $changes as $id => $content ) {
	$result = wp_update_post( wp_slash( array( 'ID' => $id, 'post_content' => $content ) ), true );
	if ( is_wp_error( $result ) || get_post( $id )->post_content !== $content ) {
		WP_CLI::error( 'Check saved content for page ' . $id );
	}
}
foreach ( $drafts as $id ) {
	$result = wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ), true );
	if ( is_wp_error( $result ) || 'draft' !== get_post_status( $id ) ) {
		WP_CLI::error( 'Check draft status for ' . $id );
	}
}
WP_CLI::success( 'Removed planning links and drafted ' . implode( ', ', $drafts ) );
