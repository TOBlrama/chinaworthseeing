<?php
/** Convert the original monthly sidebars to editable, centered introductions. Back up first. */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$recommendations = array(
	'january'   => 'ChinaWorthSeeing recommends four destinations for a January trip to China. Spend an evening among Harbin’s illuminated ice sculptures or head south for a sunny walk along the beaches of Sanya.',
	'february'  => 'For February, ChinaWorthSeeing has selected four destinations in southern China. Look for fields of yellow rapeseed flowers near Qujing or spend a few quiet days on the coast of Wanning.',
	'march'     => 'ChinaWorthSeeing recommends four places to see spring arrive in China in March. Walk beneath cherry blossoms in Wuhan or follow country lanes through the golden fields around Wuyuan.',
	'april'     => 'For an April visit to China, ChinaWorthSeeing recommends four destinations where spring is in full bloom. Explore the peony gardens of Luoyang or stroll beneath the willows along West Lake in Hangzhou.',
	'may'       => 'ChinaWorthSeeing has chosen four destinations for a May holiday in China. Wander through Suzhou’s classical gardens or follow the mountain trails of Zhangjiajie as mist drifts between the sandstone peaks.',
	'june'      => 'For June, ChinaWorthSeeing recommends four places to enjoy early summer in China. Visit the lavender fields near Yining or take a seaside walk along Qingdao’s coast.',
	'july'      => 'ChinaWorthSeeing recommends four destinations for a July getaway in China. Explore the open grasslands of Hulunbuir or spend a summer afternoon beside the lakes at Chengde’s Mountain Resort.',
	'august'    => 'For an August trip to China, ChinaWorthSeeing has selected four destinations for time outdoors. Spend a day on the beaches of Weihai or explore the forested mountains around Enshi.',
	'september' => 'ChinaWorthSeeing recommends four places to visit in China in September. Catch the first autumn colours in the forests around Arxan or explore the dunes of Dunhuang as the summer heat eases.',
	'october'   => 'For October, ChinaWorthSeeing has chosen four destinations that showcase autumn in China. See colourful forests reflected in the lakes of Jiuzhaigou or walk the Great Wall near Beijing in the cooler autumn air.',
	'november'  => 'ChinaWorthSeeing recommends four destinations for a November visit to China. Discover villages shaded by golden ginkgo trees near Tengchong or follow Nanjing’s tree-lined avenues into the autumn hills.',
	'december'  => 'For December, ChinaWorthSeeing recommends four destinations for a winter holiday in China. Take to the ski slopes near Zhangjiakou or enjoy a mild afternoon exploring the historic streets of Haikou.',
);

// Replace only the original two-column group, preserving all surrounding block markup.
$updates = array();
foreach ( $recommendations as $slug => $copy ) {
	$page = get_page_by_path( 'explore-china/' . $slug, OBJECT, 'page' );
	if ( ! $page || 'publish' !== $page->post_status || $page->post_password ) {
		WP_CLI::error( 'Check the monthly page for ' . $slug );
	}
	$guide = parse_blocks( trim( $page->post_content ) )[0];
	$overview = $guide['innerBlocks'][1] ?? array();
	$class = $overview['attrs']['className'] ?? '';
	if ( 'cws-month-overview' === $class ) {
		continue;
	}
	if ( 'cws-month-section cws-month-overview' !== $class ) {
		WP_CLI::error( 'Unexpected monthly layout for ' . $slug );
	}

	$old = serialize_block( $overview );
	$text = trim( wp_strip_all_tags( $old ) );
	if ( ! in_array( $text, array( 'Plan Your Trip', 'Plan Your Trip' . $copy ), true )
		|| 1 !== substr_count( $page->post_content, $old ) ) {
		WP_CLI::error( 'Review existing introduction before replacing ' . $slug );
	}

	$title = sprintf( 'Where to Travel in China in %s', ucfirst( $slug ) );
	$intro = '<!-- wp:group {"className":"cws-month-overview"} --><div class="wp-block-group cws-month-overview">';
	$intro .= '<!-- wp:heading --><h2 class="wp-block-heading">' . esc_html( $title ) . '</h2><!-- /wp:heading -->';
	foreach ( explode( '. ', $copy, 2 ) as $sentence ) {
		$intro .= '<!-- wp:paragraph --><p>' . esc_html( rtrim( $sentence, '.' ) . '.' ) . '</p><!-- /wp:paragraph -->';
	}
	$intro .= '</div><!-- /wp:group -->';
	$updates[ $slug ] = array(
		'ID'           => $page->ID,
		'post_content' => str_replace( $old, $intro, $page->post_content ),
	);
}

foreach ( $updates as $slug => $update ) {
	$result = wp_update_post( wp_slash( $update ), true );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
	WP_CLI::log( 'Updated explore-china/' . $slug );
}
WP_CLI::success( count( $updates ) . ' monthly introductions updated.' );
