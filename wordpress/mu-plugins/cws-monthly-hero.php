<?php
/**
 * Plugin Name: CWS Monthly Guide Hero
 * Description: Renders a shared, seasonal hero in the monthly guide's existing hero block.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Resolve the same local image variants for the hero and month navigation. */
function cws_monthly_hero_photo( $slug ) {
	static $photos = null;
	$asset_dir = '/assets/monthly-hero/';
	if ( null === $photos ) {
		$manifest = __DIR__ . $asset_dir . 'photos.json';
		$photos = is_readable( $manifest ) ? json_decode( file_get_contents( $manifest ), true ) : array();
		$photos = $photos ?? array();
	}

	$photo = $photos[ $slug ] ?? array();
	$photo['urls'] = array();
	foreach ( $photo['heroImage'] ?? array() as $width => $file ) {
		if ( is_file( __DIR__ . $asset_dir . $file ) ) {
			$photo['urls'][ $width ] = WPMU_PLUGIN_URL . $asset_dir . $file;
		}
	}
	ksort( $photo['urls'], SORT_NUMERIC );

	return $photo;
}

function cws_monthly_hero_context() {
	if ( ! is_page() || ! function_exists( 'cws_explore_months' ) ) {
		return null;
	}

	$page = get_queried_object();
	$months = cws_explore_months();
	if ( ! isset( $months[ $page->post_name ] ) || ! $page->post_parent
		|| post_password_required( $page ) || ! has_block( 'core/group', $page )
		|| ! str_contains( $page->post_content, 'cws-monthly-guide' )
		|| ! str_contains( $page->post_content, 'cws-month-hero' ) ) {
		return null;
	}

	$parent = get_post( $page->post_parent );
	if ( ! $parent || $parent->post_name !== 'explore-china' || $parent->post_parent ) {
		return null;
	}

	$month = $months[ $page->post_name ];
	return array(
		'slug'       => $page->post_name,
		'month'      => $month,
		'title'      => sprintf( __( 'China in %s', 'cws' ), $month ),
		'breadcrumb' => array(
			home_url( '/' )          => __( 'Home', 'cws' ),
			get_permalink( $parent ) => get_the_title( $parent ),
		),
	);
}

add_action( 'wp_enqueue_scripts', static function () {
	if ( ! cws_monthly_hero_context() ) {
		return;
	}

	$css = '/assets/cws-monthly-hero.css';
	$js  = '/assets/cws-monthly-hero.js';
	wp_enqueue_style( 'cws-monthly-hero', WPMU_PLUGIN_URL . $css, array( 'cws-monthly-guides' ), (string) filemtime( __DIR__ . $css ) );
	wp_enqueue_script( 'cws-monthly-hero', WPMU_PLUGIN_URL . $js, array(), (string) filemtime( __DIR__ . $js ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
} );

add_filter( 'render_block_core/group', static function ( $content, $block ) {
	$classes = explode( ' ', $block['attrs']['className'] ?? '' );
	if ( ! in_array( 'cws-month-hero', $classes, true ) || ! in_the_loop()
		|| ! is_main_query() || get_the_ID() !== get_queried_object_id() ) {
		return $content;
	}

	$context = cws_monthly_hero_context();
	if ( ! $context ) {
		return $content;
	}

	$photo = cws_monthly_hero_photo( $context['slug'] );
	$srcset = array();
	$src = end( $photo['urls'] );
	foreach ( $photo['urls'] as $width => $url ) {
		$srcset[] = $url . ' ' . (int) $width . 'w';
	}

	$position = $photo['imagePosition'] ?? '50% 50%';
	$mobile_position = $photo['mobileImagePosition'] ?? $position;
	$style = sprintf(
		'--month-hero-position:%s;--month-hero-mobile-position:%s;--month-hero-shade:%s',
		$position,
		$mobile_position,
		$photo['overlayOpacity'] ?? .25
	);

	ob_start();
	?>
	<section class="cws-month-hero alignfull" aria-labelledby="cws-month-hero-title" style="<?php echo esc_attr( $style ); ?>">
		<?php if ( $src ) : ?>
			<img class="cws-month-hero__image" src="<?php echo esc_url( $src ); ?>"
				srcset="<?php echo esc_attr( implode( ', ', $srcset ) ); ?>"
				sizes="(max-width: 760px) max(100vw, 74svh), (max-width: 1024px) max(100vw, 94svh), max(100vw, 104svh)"
				alt="<?php echo esc_attr( $photo['heroImageAlt'] ); ?>" loading="eager" fetchpriority="high" decoding="async">
		<?php endif; ?>
		<nav class="cws-month-hero__breadcrumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'cws' ); ?>">
			<ol>
				<?php foreach ( $context['breadcrumb'] as $url => $label ) : ?>
					<li><a href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a></li>
				<?php endforeach; ?>
				<li aria-current="page"><?php echo esc_html( $context['month'] ); ?></li>
			</ol>
		</nav>
		<h1 class="cws-month-hero__title" id="cws-month-hero-title"><?php echo esc_html( $context['title'] ); ?></h1>
	</section>
	<?php
	return trim( ob_get_clean() );
}, 10, 2 );
