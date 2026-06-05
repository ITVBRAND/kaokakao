<?php

function remove_admin_menus() {
    // Скрывает пункт "Записи"
    remove_menu_page( 'edit.php' );
    
    // Скрывает пункт "Медиафайлы"
    remove_menu_page( 'upload.php' );
    
    // Скрывает пункт "Комментарии"
    remove_menu_page( 'edit-comments.php' );
    
    // Скрывает пункт "Внешний вид"
    remove_menu_page( 'themes.php' );
}
add_action( 'admin_menu', 'remove_admin_menus' );

/**
 * Страницы магазина с кастомной вёрсткой темы (архив, таксономии, карточка товара).
 *
 * @return bool
 */
function is_woocommerce_theme_storefront() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}

	if ( is_shop() || is_product() || is_product_taxonomy() ) {
		return true;
	}

	if ( is_search() && isset( $_GET['post_type'] ) && $_GET['post_type'] === 'product' ) {
		return true;
	}

	return false;
}

/**
 * Отключаем встроенные стили WooCommerce на storefront-страницах.
 *
 * @param array $styles Handles стилей WooCommerce.
 * @return array
 */
function disable_woocommerce_default_styles( $styles ) {
	if ( is_woocommerce_theme_storefront() ) {
		return array();
	}

	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'disable_woocommerce_default_styles' );

/**
 * Снимаем оставшиеся стили WooCommerce (блоки, inline), если они подключились отдельно.
 */
function dequeue_woocommerce_default_styles() {
	if ( ! is_woocommerce_theme_storefront() ) {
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
add_action( 'wp_enqueue_scripts', 'dequeue_woocommerce_default_styles', 99 );