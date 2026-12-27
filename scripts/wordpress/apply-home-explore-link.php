<?php
/** Point the homepage Explore China button to the city carousel. Back up first. */
if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$home = get_post( (int) get_option( 'page_on_front' ) );
$target = '#explore-china-city-by-city';
$button = '~<a class="cws-button cws-button--ghost" href="([^"]+)">Explore China</a>~';

if ( ! $home || 'publish' !== $home->post_status
	|| ! str_contains( $home->post_content, 'id="' . substr( $target, 1 ) . '"' )
	|| 1 !== preg_match_all( $button, $home->post_content, $links, PREG_SET_ORDER | PREG_OFFSET_CAPTURE ) ) {
	WP_CLI::error( 'Expected the homepage hero button and city carousel anchor.' );
}

list( $href, $offset ) = $links[0][1];
if ( $target === $href ) {
	WP_CLI::success( 'The homepage button already links to the city carousel.' );
	return;
}

$hub_path = wp_parse_url( home_url( '/explore-china/' ), PHP_URL_PATH );
if ( $hub_path !== wp_parse_url( $href, PHP_URL_PATH ) ) {
	WP_CLI::error( 'The current Explore China button does not link to the expected hub.' );
}

$content = substr_replace( $home->post_content, $target, $offset, strlen( $href ) );
$result = wp_update_post( wp_slash( array( 'ID' => $home->ID, 'post_content' => $content ) ), true );
if ( is_wp_error( $result ) ) {
	WP_CLI::error( $result->get_error_message() );
}
WP_CLI::success( 'The homepage Explore China button links to the city carousel.' );
