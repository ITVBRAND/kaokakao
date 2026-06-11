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
 * Role slug for site owners (capabilities mirror administrator).
 */
define( 'KAOKAKAO_SITE_OWNER_ROLE', 'site_owner' );

/**
 * Register "Владелец сайта" role based on administrator capabilities.
 */
function kaokakao_register_site_owner_role() {
	$admin_role = get_role( 'administrator' );
	if ( ! $admin_role ) {
		return;
	}

	if ( get_role( KAOKAKAO_SITE_OWNER_ROLE ) ) {
		return;
	}

	add_role(
		KAOKAKAO_SITE_OWNER_ROLE,
		__( 'Владелец сайта', 'kaokakao' ),
		$admin_role->capabilities
	);
}
add_action( 'init', 'kaokakao_register_site_owner_role' );

/**
 * Whether the current user has the site owner role.
 *
 * @return bool
 */
function kaokakao_is_site_owner() {
	$user = wp_get_current_user();

	return $user instanceof WP_User
		&& in_array( KAOKAKAO_SITE_OWNER_ROLE, (array) $user->roles, true );
}

/**
 * Admin menu pages hidden from site owners.
 *
 * @return string[]
 */
function kaokakao_get_site_owner_hidden_menu_pages() {
	return array(
		'edit.php',                              // Записи.
		'upload.php',                            // Медиафайлы.
		'edit-comments.php',                     // Комментарии.
		'themes.php',                            // Внешний вид.
		'plugins.php',                           // Плагины.
		'users.php',                             // Пользователи.
		'tools.php',                             // Инструменты.
		'edit.php?post_type=acf-field-group',    // ACF (5+).
		'acf',                                   // ACF (legacy top-level menu).
	);
}

/**
 * Hide selected admin menus for site owners; trim menus for other non-admins.
 */
function kaokakao_remove_admin_menus() {
	if ( kaokakao_is_site_owner() ) {
		foreach ( kaokakao_get_site_owner_hidden_menu_pages() as $menu_slug ) {
			remove_menu_page( $menu_slug );
		}

		return;
	}

	if ( current_user_can( 'manage_options' ) ) {
		return;
	}

	remove_menu_page( 'edit.php' );
	remove_menu_page( 'upload.php' );
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'themes.php' );
}
add_action( 'admin_menu', 'kaokakao_remove_admin_menus', 999 );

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
