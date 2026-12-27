<?php
/** Render the image, editorial copy and practical details shared by the monthly guides. */
function cws_render_monthly_guide_entry( $title, $entry, $facts, $attachment_id = 0, $is_festival = false ) {
	$paragraphs = explode( "\n\n", $entry['description'] );
	$caption = $entry['imageCaption'];
	$image_alt = $entry['imageAlt'] ?? '';
	$credit = $entry['imageCredit'] ?? null;
	$image = $attachment_id ? wp_get_attachment_image_src( $attachment_id, 'large' ) : false;

	ob_start();
	?>
<article class="<?php echo $is_festival ? 'cws-month-festival' : 'cws-month-destination'; ?> cws-month-destination--filled">
	<h3 class="cws-month-destination-title"><?php echo esc_html( $title ); ?></h3>
	<div class="cws-month-destination-body">
		<figure class="cws-month-destination-figure">
			<?php if ( $image ) : ?>
			<div class="cws-month-destination-photo"><img src="<?php echo esc_url( wp_make_link_relative( $image[0] ) ); ?>" class="wp-image-<?php echo (int) $attachment_id; ?>" width="<?php echo (int) $image[1]; ?>" height="<?php echo (int) $image[2]; ?>" alt="<?php echo esc_attr( $image_alt ); ?>" sizes="(max-width: 760px) 90vw, (max-width: 1322px) 42vw, 520px" loading="lazy" decoding="async"></div>
			<?php else : ?>
			<div class="cws-month-media cws-month-destination-photo" aria-hidden="true"></div>
			<?php endif; ?>
			<figcaption><?php echo esc_html( $caption ); ?></figcaption>
		</figure>
		<div class="cws-month-description">
			<?php foreach ( $paragraphs as $paragraph ) : ?>
			<p class="cws-month-travel-copy"><?php echo esc_html( $paragraph ); ?></p>
			<?php endforeach; ?>
			<dl class="<?php echo $is_festival ? 'cws-month-festival-details' : 'cws-month-climate'; ?>">
<?php foreach ( $facts as $label => $value ) : ?>
				<div><dt><?php echo esc_html( $label ); ?></dt> <dd><?php echo esc_html( $value ); ?></dd></div>
<?php endforeach; ?>
			</dl>
		</div>
	</div>
	<?php if ( $image && $credit ) : ?>
	<details class="cws-month-photo-credit">
		<summary><?php esc_html_e( 'Photo credit', 'cws' ); ?></summary>
		<p><a href="<?php echo esc_url( $credit['origin'] ); ?>"><?php echo esc_html( $credit['title'] ); ?></a> · <?php echo esc_html( $credit['artist'] ); ?> · <?php if ( $credit['licenseUrl'] ) : ?><a href="<?php echo esc_url( $credit['licenseUrl'] ); ?>"><?php echo esc_html( $credit['license'] ); ?></a><?php else : ?><?php echo esc_html( $credit['license'] ); ?><?php endif; ?> · <?php echo esc_html( $credit['changes'] ); ?></p>
	</details>
	<?php endif; ?>
</article>
	<?php
	return trim( ob_get_clean() );
}
