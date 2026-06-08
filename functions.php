<?php
/**
 * kaokakao — functions and definitions
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'KAOKAKAO_VERSION' ) ) {
	define( 'KAOKAKAO_VERSION', '1.0.0' );
}

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/setup.php';
require_once get_template_directory() . '/inc/shadow-default.php';
require_once get_template_directory() . '/inc/enqueue.php';
require_once get_template_directory() . '/inc/search.php';
require_once get_template_directory() . '/inc/form.php';
require_once get_template_directory() . '/inc/woocommerce-helpers.php';

/**
 * Theme setup.
 */
function kaokakao_setup() {
	load_theme_textdomain( 'kaokakao', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Главное меню', 'kaokakao' ),
		)
	);
}
add_action( 'after_setup_theme', 'kaokakao_setup' );

/**
 * WooCommerce theme support.
 */
function kaokakao_woocommerce_support() {
	add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'kaokakao_woocommerce_support' );

/**
 * Flush rewrite rules after theme switch when core plugin is active.
 */
function kaokakao_after_switch_theme() {
	if ( function_exists( 'kaokakao_register_blog_rewrite_rules' ) ) {
		kaokakao_register_blog_rewrite_rules();
		flush_rewrite_rules();
	}
}
add_action( 'after_switch_theme', 'kaokakao_after_switch_theme' );

/**
 * Приводит значение атрибута вариации к value опции <select> (slug, а не название терма).
 *
 * @param string $attribute_name Имя атрибута из get_variation_attributes().
 * @param string $attr_value     Значение из данных вариации.
 * @param array  $options        Список допустимых option values.
 * @return string
 */
function kaokakao_normalize_variation_attr_value( $attribute_name, $attr_value, $options ) {
	if ( in_array( $attr_value, $options, true ) ) {
		return $attr_value;
	}

	if ( taxonomy_exists( $attribute_name ) ) {
		$term = get_term_by( 'name', $attr_value, $attribute_name );
		if ( ! $term ) {
			$term = get_term_by( 'slug', $attr_value, $attribute_name );
		}

		if ( $term instanceof WP_Term ) {
			if ( in_array( $term->slug, $options, true ) ) {
				return $term->slug;
			}

			foreach ( $options as $option ) {
				$opt_term = get_term_by( 'slug', $option, $attribute_name );
				if ( $opt_term instanceof WP_Term && (int) $opt_term->term_id === (int) $term->term_id ) {
					return $option;
				}
			}
		}
	}

	foreach ( $options as $option ) {
		if ( is_string( $option ) && is_string( $attr_value ) && strcasecmp( $option, $attr_value ) === 0 ) {
			return $option;
		}
	}

	return $attr_value;
}

/**
 * ID вариации для значения атрибута в выпадающем списке.
 *
 * @param array  $available_variations Результат get_available_variations().
 * @param string $attribute_name       Имя атрибута.
 * @param string $option               Значение option.
 * @param array  $options              Все option values атрибута.
 * @return int
 */
function kaokakao_find_variation_id_for_option( $available_variations, $attribute_name, $option, $options ) {
	$attr_key = wc_variation_attribute_name( $attribute_name );

	foreach ( $available_variations as $variation_data ) {
		if ( empty( $variation_data['attributes'][ $attr_key ] ) ) {
			continue;
		}

		$normalized = kaokakao_normalize_variation_attr_value(
			$attribute_name,
			$variation_data['attributes'][ $attr_key ],
			$options
		);

		if ( (string) $normalized === (string) $option ) {
			return (int) $variation_data['variation_id'];
		}
	}

	return 0;
}
