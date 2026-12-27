<?php
/**
 * Plugin Name: ChinaWorthSeeing Explore Navigation
 * Description: Adds accessible mega-menu and mobile accordion behavior to the native Primary Navigation menu.
 * Version: 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		$colors = '/assets/cws-site-surfaces.css';
		wp_enqueue_style( 'cws-site-surfaces', WPMU_PLUGIN_URL . $colors, array(), (string) filemtime( WPMU_PLUGIN_DIR . $colors ) );

		$styles = '/assets/cws-monthly-guides.css';
		if ( is_file( WPMU_PLUGIN_DIR . $styles ) ) {
			wp_enqueue_style( 'cws-monthly-guides', WPMU_PLUGIN_URL . $styles, array(), (string) filemtime( WPMU_PLUGIN_DIR . $styles ) );
		}

		$relative_path = 'assets/cws-explore-navigation.js';
		$file_path     = WPMU_PLUGIN_DIR . '/' . $relative_path;

		if ( ! file_exists( $file_path ) ) {
			return;
		}

		wp_enqueue_script(
			'cws-explore-navigation',
			WPMU_PLUGIN_URL . '/' . $relative_path,
			array(),
			(string) filemtime( $file_path ),
			true
		);

		wp_script_add_data( 'cws-explore-navigation', 'strategy', 'defer' );
	}
);

/** English guide labels are independent of the WordPress administration language. */
function cws_explore_months() {
	$slugs = array( 'january', 'february', 'march', 'april', 'may', 'june',
		'july', 'august', 'september', 'october', 'november', 'december' );
	$months = array();
	foreach ( $slugs as $slug ) {
		$months[ $slug ] = ucfirst( $slug );
	}
	// Translated guides can override the labels without changing the URL keys.
	return apply_filters( 'cws_explore_month_labels', $months );
}

function cws_is_monthly_guide() {
	if ( ! is_page() ) {
		return false;
	}
	$page = get_queried_object();
	return isset( cws_explore_months()[ $page->post_name ] )
		&& get_page_uri( $page ) === 'explore-china/' . $page->post_name;
}

// Varia checks the edit URL before rendering its edit-only page footer.
add_filter( 'get_edit_post_link', static function ( $link, $id ) {
	if ( ! is_admin() && ! doing_action( 'admin_bar_menu' ) && in_the_loop() && is_main_query()
		&& $id === get_queried_object_id() && cws_is_monthly_guide() ) {
		return null;
	}
	return $link;
}, 10, 2 );

add_filter( 'body_class', static function ( $classes ) {
	if ( cws_is_monthly_guide() && ! post_password_required( get_queried_object() ) ) {
		$classes[] = 'cws-monthly-page';
	}
	return $classes;
} );

// The hierarchical attachment rule can match the former Guangzhou city URL.
add_action( 'template_redirect', static function () {
	global $wp;
	if ( ! is_page() && preg_match( '~^destinations/guangzhou(?:/|$)~', $wp->request ?? '' ) ) {
		$directory = get_page_by_path( 'destinations' );
		if ( $directory && get_post_meta( $directory->ID, '_cws_destination_url_parent', true ) ) {
			set_query_var( 'attachment', '' );
			$GLOBALS['wp_query']->set_404();
			status_header( 404 );
			nocache_headers();
			remove_action( 'template_redirect', 'redirect_canonical' );
		}
	}
}, 1 );

// Give the existing guide section a layout class while keeping the saved blocks intact.
add_filter( 'render_block_core/group', static function ( $content, $block ) {
	if ( 'cws-month-section' !== ( $block['attrs']['className'] ?? '' ) ) {
		return $content;
	}

	foreach ( $block['innerBlocks'] as $child ) {
		if ( 'core/shortcode' === $child['blockName'] && has_shortcode( $child['innerHTML'], 'cws_month_navigation' ) ) {
			$tags = new WP_HTML_Tag_Processor( $content );
			if ( $tags->next_tag( array( 'class_name' => 'cws-month-section' ) ) ) {
				$tags->add_class( 'cws-month-links' );
			}
			return $tags->get_updated_html();
		}
	}

	return $content;
}, 10, 2 );

add_shortcode( 'cws_month_navigation', static function () {
	$explore = get_page_by_path( 'explore-china', OBJECT, 'page' );
	if ( ! $explore ) {
		return '';
	}

	$pages = array();
	foreach ( get_pages( array( 'parent' => $explore->ID, 'post_status' => 'publish' ) ) as $page ) {
		if ( ! $page->post_password ) {
			$pages[ $page->post_name ] = $page;
		}
	}
	$months = array_intersect_key( cws_explore_months(), $pages );
	if ( ! $months ) {
		return '';
	}

	$current_id = get_queried_object_id();
	$current_month = get_post_field( 'post_name', $current_id );
	$source_url = isset( $months[ $current_month ] ) && $pages[ $current_month ]->ID === $current_id
		&& function_exists( 'cws_monthly_photo_sources_url' ) ? cws_monthly_photo_sources_url() : '';
	ob_start(); ?>
	<nav class="cws-month-switcher" aria-label="<?php echo esc_attr__( 'Ideas by Month', 'cws' ); ?>">
		<ul>
			<?php foreach ( $months as $slug => $label ) :
				$photo = function_exists( 'cws_monthly_hero_photo' ) ? cws_monthly_hero_photo( $slug ) : array();
				$urls = $photo['urls'] ?? array();
				$thumbnail = reset( $urls );
				?>
				<li>
					<a href="<?php echo esc_url( get_permalink( $pages[ $slug ] ) ); ?>"<?php if ( $pages[ $slug ]->ID === $current_id ) : ?> aria-current="page"<?php endif; ?>>
						<span class="cws-month-switcher__media" style="<?php echo esc_attr( '--month-card-focus:' . ( $photo['imagePosition'] ?? '50% 50%' ) ); ?>">
							<?php if ( $thumbnail ) : ?>
								<img src="<?php echo esc_url( $thumbnail ); ?>" alt="" loading="lazy" decoding="async">
							<?php endif; ?>
							<span class="cws-month-switcher__cue" aria-hidden="true"><?php esc_html_e( 'View details', 'cws' ); ?></span>
						</span>
						<span class="cws-month-switcher__label"><?php echo esc_html( $label ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</nav>
	<?php if ( $source_url ) : ?>
		<a class="cws-month-source-link" href="<?php echo esc_url( $source_url . '#' . $current_month ); ?>"><?php esc_html_e( 'Photo sources', 'cws' ); ?></a>
	<?php endif; ?>
	<?php
	return ob_get_clean();
} );

add_filter(
	'the_title',
	static function ( $title, $post_id ) {
		if (
			! is_admin()
			&& is_page( 'explore-china' )
			&& in_the_loop()
			&& is_main_query()
			&& (int) get_queried_object_id() === (int) $post_id
		) {
			return '';
		}

		return $title;
	},
	20,
	2
);

add_filter(
	'walker_nav_menu_start_el',
	static function ( $item_output, $item, $depth, $args ) {
		$classes = isset( $item->classes ) && is_array( $item->classes ) ? $item->classes : array();

		if (
			in_array( 'cws-mega-menu', $classes, true )
			|| in_array( 'cws-mega-group', $classes, true )
		) {
			return sprintf(
				'%1$s<span class="cws-nav-label">%2$s</span>%3$s',
				isset( $args->before ) ? $args->before : '',
				esc_html( $item->title ),
				isset( $args->after ) ? $args->after : ''
			);
		}

		if ( ! in_array( 'cws-mega-featured', $classes, true ) ) {
			return $item_output;
		}

		$page_id = 'page' === $item->object ? (int) $item->object_id : 0;
		$page    = $page_id ? get_post( $page_id ) : null;
		$image   = $page_id
			? get_the_post_thumbnail(
				$page_id,
				'medium_large',
				array(
					'class'    => 'cws-mega-featured__image',
					'loading'  => 'lazy',
					'decoding' => 'async',
				)
			)
			: '';
		$excerpt = $page ? trim( (string) $page->post_excerpt ) : '';

		if ( ! $image || ! $page ) {
			return $item_output;
		}

		return sprintf(
			'%1$s<a href="%2$s" class="cws-mega-featured__link"><span class="cws-mega-featured__eyebrow">Featured</span><span class="cws-mega-featured__media">%3$s</span><span class="cws-mega-featured__title">%4$s</span><span class="cws-mega-featured__copy">%5$s</span><span class="cws-mega-featured__action">Start here <span aria-hidden="true">→</span></span></a>%6$s',
			isset( $args->before ) ? $args->before : '',
			esc_url( $item->url ),
			$image,
			esc_html( $item->title ),
			esc_html( $excerpt ),
			isset( $args->after ) ? $args->after : ''
		);
	},
	10,
	4
);
