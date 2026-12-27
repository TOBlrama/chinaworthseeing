<?php
/**
 * Plugin Name: CWS Monthly Photo Sources
 * Description: Collects the existing monthly guide photo credits in one source register.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Match the credit markup emitted by the monthly guide importers.
const CWS_MONTHLY_PHOTO_CREDIT = '~<details class="cws-month-photo-credit">\s*<summary>[^<]*</summary>\s*'
	. '<p><a href="([^"]+)">(.*?)</a> · (.*?) · (.*?) · (.*?)</p>\s*</details>~su';

add_filter( 'render_block_core/html', static function ( $html ) {
	if ( ! str_contains( $html, 'cws-month-photo-credit' ) || ! cws_monthly_hero_context() ) {
		return $html;
	}

	return preg_replace( CWS_MONTHLY_PHOTO_CREDIT, '', $html ) ?? $html;
} );

add_filter( 'query_vars', static function ( $vars ) {
	$vars[] = 'cws_photo_sources';
	return $vars;
} );

function cws_monthly_photo_sources_url() {
	$explore = get_page_by_path( 'explore-china', OBJECT, 'page' );
	return $explore ? add_query_arg( 'cws_photo_sources', '1', get_permalink( $explore ) ) : '';
}

/** The file description page stays available alongside Commons' original-file redirect. */
function cws_monthly_original_photo_url( $source ) {
	$parts = wp_parse_url( $source );
	$path = rawurldecode( $parts['path'] ?? '' );
	$prefix = '/wiki/File:';
	if ( ( $parts['host'] ?? '' ) !== 'commons.wikimedia.org' || ! str_starts_with( $path, $prefix ) ) {
		return $source;
	}
	return 'https://commons.wikimedia.org/wiki/Special:Redirect/file/' . rawurlencode( substr( $path, strlen( $prefix ) ) );
}

function cws_monthly_photo_source_rows( $page ) {
	$rows = array();
	$add = static function ( $credit, $placement, $changes ) use ( &$rows ) {
		$origin = $credit['origin'];
		if ( ! isset( $rows[ $origin ] ) ) {
			$rows[ $origin ] = $credit;
		}
		$rows[ $origin ]['uses'][] = array( $placement, $changes );
	};

	$photo = cws_monthly_hero_photo( $page->post_name );
	if ( $photo['urls'] && ! empty( $photo['credit'] ) ) {
		$add( $photo['credit'], __( 'Hero banner', 'cws' ), __( 'Resized, converted to WebP and cropped to fit the banner.', 'cws' ) );
	}

	$plain = static function ( $html ) {
		return trim( html_entity_decode( wp_strip_all_tags( $html ), ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
	};
	preg_match_all( '~<article class="cws-month-(destination|festival) cws-month-destination--filled">\s*<h3[^>]*>(.*?)</h3>(.*?)</article>~su',
		$page->post_content, $articles, PREG_SET_ORDER );
	foreach ( $articles as $article ) {
		if ( ! preg_match( CWS_MONTHLY_PHOTO_CREDIT, $article[3], $credit ) ) {
			continue;
		}

		preg_match( '~<a href="([^"]+)"~', $credit[4], $license_link );
		$section = 'festival' === $article[1] ? __( 'Festivals & Events', 'cws' ) : __( 'Where to Go', 'cws' );
		$add( array(
			'origin'     => $plain( $credit[1] ),
			'title'      => $plain( $credit[2] ),
			'artist'     => $plain( $credit[3] ),
			'license'    => $plain( $credit[4] ),
			'licenseUrl' => $plain( $license_link[1] ?? '' ),
		), $section . ' — ' . $plain( $article[2] ), $plain( $credit[5] ) );
	}

	return $rows;
}

add_action( 'template_redirect', static function () {
	if ( '1' !== get_query_var( 'cws_photo_sources' ) || ! is_page( 'explore-china' ) || post_password_required() ) {
		return;
	}

	$explore = get_queried_object();
	$pages = array();
	foreach ( get_pages( array( 'parent' => $explore->ID, 'post_status' => 'publish' ) ) as $page ) {
		if ( ! $page->post_password && str_contains( $page->post_content, 'cws-monthly-guide' ) ) {
			$pages[ $page->post_name ] = $page;
		}
	}
	$groups = array();
	foreach ( array_intersect_key( cws_explore_months(), $pages ) as $slug => $month ) {
		$rows = cws_monthly_photo_source_rows( $pages[ $slug ] );
		if ( $rows ) {
			$groups[ $slug ] = array( 'month' => $month, 'rows' => $rows );
		}
	}

	header( 'Content-Type: text/html; charset=UTF-8' );
	require __DIR__ . '/assets/monthly-photo-sources-table.php';
	exit;
}, 0 );
