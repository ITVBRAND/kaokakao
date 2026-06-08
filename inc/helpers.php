<?php
/**
 * Theme helpers.
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitized post_type from query string.
 *
 * @return string
 */
function kaokakao_get_request_post_type() {
	if ( ! isset( $_GET['post_type'] ) ) {
		return '';
	}

	return sanitize_key( wp_unslash( $_GET['post_type'] ) );
}

/**
 * Client IP for rate limiting.
 *
 * @return string
 */
function kaokakao_get_client_ip() {
	if ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
		$parts = explode( ',', sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) );
		return trim( $parts[0] );
	}

	if ( ! empty( $_SERVER['REMOTE_ADDR'] ) ) {
		return sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
	}

	return '';
}

/**
 * Theme asset URL with escaping.
 *
 * @param string $relative_path Path relative to theme root.
 * @return string
 */
function kaokakao_asset_url( $relative_path ) {
	return esc_url( get_template_directory_uri() . $relative_path );
}

/**
 * Whether ACF is available.
 *
 * @return bool
 */
function kaokakao_acf_available() {
	return function_exists( 'get_field' ) && function_exists( 'have_rows' );
}

/**
 * Escaped ACF field value.
 *
 * @param string $field   Field name.
 * @param mixed  $post_id Post ID or 'options'.
 * @param string $context html|url|attr|email|raw.
 * @return string
 */
function kaokakao_get_acf( $field, $post_id = false, $context = 'html' ) {
	if ( ! kaokakao_acf_available() ) {
		return '';
	}

	$value = get_field( $field, $post_id );

	if ( is_array( $value ) && isset( $value['url'] ) ) {
		$value = $value['url'];
	}

	if ( null === $value || '' === $value ) {
		return '';
	}

	switch ( $context ) {
		case 'url':
			return esc_url( (string) $value );
		case 'attr':
			return esc_attr( (string) $value );
		case 'email':
			return esc_attr( antispambot( (string) $value ) );
		case 'raw':
			return (string) $value;
		default:
			return esc_html( (string) $value );
	}
}

/**
 * Escaped ACF sub field value.
 *
 * @param string $field   Sub field name.
 * @param mixed  $post_id Post ID or 'options'.
 * @param string $context html|url|attr|email|raw.
 * @return string
 */
function kaokakao_get_acf_sub( $field, $post_id = false, $context = 'html' ) {
	if ( ! function_exists( 'get_sub_field' ) ) {
		return '';
	}

	$value = get_sub_field( $field, $post_id );

	if ( is_array( $value ) && isset( $value['url'] ) ) {
		$value = $value['url'];
	}

	if ( null === $value || '' === $value ) {
		return '';
	}

	switch ( $context ) {
		case 'url':
			return esc_url( (string) $value );
		case 'attr':
			return esc_attr( (string) $value );
		case 'email':
			return esc_attr( antispambot( (string) $value ) );
		case 'raw':
			return (string) $value;
		default:
			return esc_html( (string) $value );
	}
}

/**
 * Pages that need scroll/typography animation scripts.
 *
 * @return bool
 */
function kaokakao_needs_animation_scripts() {
	return ! is_admin();
}
