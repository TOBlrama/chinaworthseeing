<?php
/** Update the existing green accent in the active theme and enquiry form settings. Back up first. */
if ( ! defined( 'ABSPATH' ) || ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit;
}

$current_css = wp_get_custom_css();
$updated_css = preg_replace(
	array( '~#315f52(?![0-9a-f])~i', '~(rgba?\(\s*)49\s*,\s*95\s*,\s*82(?=\s*[,\)])~i' ),
	array( '#244761', '${1}36, 71, 97' ),
	$current_css,
	-1,
	$replacements
);
if ( null === $updated_css ) {
	WP_CLI::error( 'Could not prepare the theme CSS update.' );
}

$updated_fields = null;
if ( function_exists( 'wpFluent' ) ) {
	$form = wpFluent()->table( 'fluentform_forms' )->where( 'title', 'ChinaWorthSeeing Trip Enquiry' )->first();
	if ( $form ) {
		$fields = json_decode( $form->form_fields );
		if ( JSON_ERROR_NONE !== json_last_error() ) {
			WP_CLI::error( 'Could not read the enquiry form settings.' );
		}
		$settings = $fields->submitButton->settings ?? null;
		if ( '#315f52' === strtolower( $settings->background_color ?? '' ) ) {
			$settings->background_color = '#244761';
			$updated_fields = wp_json_encode( $fields, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );
			if ( false === $updated_fields ) {
				WP_CLI::error( 'Could not encode the enquiry form settings.' );
			}
		}
	}
}

if ( $updated_css !== $current_css ) {
	$result = wp_update_custom_css_post( $updated_css, array( 'stylesheet' => get_stylesheet() ) );
	if ( is_wp_error( $result ) ) {
		WP_CLI::error( $result->get_error_message() );
	}
}

if ( null !== $updated_fields ) {
	$count = wpFluent()->table( 'fluentform_forms' )->where( 'id', $form->id )
		->where( 'form_fields', $form->form_fields )->update( array( 'form_fields' => $updated_fields ) );
	if ( 1 !== (int) $count ) {
		WP_CLI::error( 'The enquiry form settings changed before the accent update.' );
	}
}

WP_CLI::success( sprintf( 'Updated %d theme color values. Enquiry button settings updated: %s.', $replacements, null === $updated_fields ? 'no' : 'yes' ) );
