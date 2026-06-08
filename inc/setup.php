<?php
/**
 * Theme setup: image sizes, plugin checks.
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom image sizes.
 */
function kaokakao_register_image_sizes() {
	add_image_size( 'kaokakao-product-card', 400, 400, true );
	add_image_size( 'kaokakao-blog-card', 600, 400, true );
}
add_action( 'after_setup_theme', 'kaokakao_register_image_sizes' );

/**
 * Admin notice when core plugin is missing.
 */
function kaokakao_core_plugin_notice() {
	if ( defined( 'KAOKAKAO_CORE_VERSION' ) || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	printf(
		'<div class="notice notice-warning"><p>%s</p></div>',
		esc_html__(
			'Тема kaokakao: активируйте плагин «Kao Kakao Core» для работы блога.',
			'kaokakao'
		)
	);
}
add_action( 'admin_notices', 'kaokakao_core_plugin_notice' );
