<?php
/**
 * Admin UI tweaks and WooCommerce style overrides.
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hide default admin menus for non-administrators.
 */
function kaokakao_remove_admin_menus() {
	if ( current_user_can( 'manage_options' ) ) {
		return;
	}

	remove_menu_page( 'edit.php' );
	remove_menu_page( 'upload.php' );
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'themes.php' );
}
add_action( 'admin_menu', 'kaokakao_remove_admin_menus' );

/**
 * Storefront pages with custom theme templates.
 *
 * @return bool
 */
function kaokakao_is_woocommerce_theme_storefront() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}

	if ( is_shop() || is_product() || is_product_taxonomy() ) {
		return true;
	}

	if ( is_search() && 'product' === kaokakao_get_request_post_type() ) {
		return true;
	}

	return false;
}

/**
 * Disable WooCommerce default styles on storefront pages.
 *
 * @param array $styles Style handles.
 * @return array
 */
function kaokakao_disable_woocommerce_default_styles( $styles ) {
	if ( kaokakao_is_woocommerce_theme_storefront() ) {
		return array();
	}

	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'kaokakao_disable_woocommerce_default_styles' );

/**
 * Dequeue remaining WooCommerce styles on storefront pages.
 */
function kaokakao_dequeue_woocommerce_default_styles() {
	if ( ! kaokakao_is_woocommerce_theme_storefront() ) {
		return;
	}

	$handles = array(
		'woocommerce-general',
		'woocommerce-layout',
		'woocommerce-smallscreen',
		'woocommerce-inline',
		'wc-blocks-style',
		'wc-blocks-vendors-style',
	);

	foreach ( $handles as $handle ) {
		wp_dequeue_style( $handle );
		wp_deregister_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'kaokakao_dequeue_woocommerce_default_styles', 99 );
