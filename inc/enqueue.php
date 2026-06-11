<?php
/**
 * Enqueue scripts and styles.
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Asset version by filemtime.
 *
 * @param string $relative_path Path relative to theme directory.
 * @return int|string
 */
function kaokakao_get_asset_version( $relative_path ) {
	$absolute = get_template_directory() . $relative_path;
	if ( file_exists( $absolute ) ) {
		return filemtime( $absolute );
	}

	return defined( 'KAOKAKAO_VERSION' ) ? KAOKAKAO_VERSION : '1.0.0';
}

/**
 * Add crossorigin to external CDN scripts.
 *
 * @param string $tag    Script tag.
 * @param string $handle Handle.
 * @param string $src    Source URL.
 * @return string
 */
function kaokakao_external_script_loader_tag( $tag, $handle, $src ) {
	$external_handles = array(
		'gsap-script',
		'flip-script',
		'swiper-script',
		'fancybox-script',
		'smartwidgets-script',
	);

	if ( in_array( $handle, $external_handles, true ) && false !== strpos( $src, '://' ) ) {
		if ( false === strpos( $tag, 'crossorigin' ) ) {
			$tag = str_replace( ' src=', ' crossorigin="anonymous" src=', $tag );
		}
	}

	return $tag;
}
add_filter( 'script_loader_tag', 'kaokakao_external_script_loader_tag', 10, 3 );

/**
 * Enqueue GSAP.
 */
function kaokakao_enqueue_gsap() {
	wp_enqueue_script(
		'gsap-script',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js',
		array(),
		'3.14.1',
		true
	);
}

/**
 * Enqueue Fancybox.
 */
function kaokakao_enqueue_fancybox() {
	wp_enqueue_style(
		'fancybox-style',
		'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.css',
		array(),
		'5.0.0'
	);

	wp_enqueue_script(
		'fancybox-script',
		'https://cdn.jsdelivr.net/npm/@fancyapps/ui@5.0/dist/fancybox/fancybox.umd.js',
		array(),
		'5.0.0',
		true
	);
}

/**
 * Enqueue Swiper bundle (unified v12).
 */
function kaokakao_enqueue_swiper() {
	wp_enqueue_style(
		'swiper-style',
		'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
		array(),
		'12.0.0'
	);

	wp_enqueue_script(
		'swiper-script',
		'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
		array(),
		'12.0.0',
		true
	);
}

/**
 * Client logos section scripts.
 */
function kaokakao_enqueue_clients_section_scripts() {
	kaokakao_enqueue_gsap();

	wp_enqueue_script(
		'map-script',
		get_template_directory_uri() . '/assets/scripts/map.js',
		array( 'gsap-script' ),
		kaokakao_get_asset_version( '/assets/scripts/map.js' ),
		true
	);

	wp_enqueue_script(
		'infinityScroll-script',
		get_template_directory_uri() . '/assets/scripts/infinityScroll.js',
		array(),
		kaokakao_get_asset_version( '/assets/scripts/infinityScroll.js' ),
		true
	);

	$logo_icons = array(
		'tfn.svg',
		'sber.svg',
		'v.svg',
		'ryd.svg',
		'rostelecom.svg',
		'o.svg',
		'megafon.svg',
		'halva.svg',
		'apteka.svg',
	);
	$theme_uri = get_template_directory_uri();

	wp_localize_script(
		'infinityScroll-script',
		'kaokakaoLogoScroll',
		array(
			'logos' => array_map(
				static function ( $icon ) use ( $theme_uri ) {
					return esc_url( $theme_uri . '/assets/icons/' . $icon );
				},
				$logo_icons
			),
		)
	);
}

/**
 * Global styles and scripts.
 */
function kaokakao_enqueue_global_styles_and_scripts() {
	wp_enqueue_style(
		'global-styles',
		get_template_directory_uri() . '/assets/styles/global.css',
		array(),
		kaokakao_get_asset_version( '/assets/styles/global.css' )
	);

	wp_enqueue_script(
		'header-script',
		get_template_directory_uri() . '/assets/scripts/header.js',
		array(),
		kaokakao_get_asset_version( '/assets/scripts/header.js' ),
		true
	);

	if ( kaokakao_needs_animation_scripts() ) {
		wp_enqueue_script(
			'animation-script',
			get_template_directory_uri() . '/assets/scripts/animation.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/animation.js' ),
			true
		);

		wp_enqueue_script(
			'textWalker-script',
			get_template_directory_uri() . '/assets/scripts/textWalker.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/textWalker.js' ),
			true
		);
	}

	wp_enqueue_script(
		'searchAutocomplete-script',
		get_template_directory_uri() . '/assets/scripts/searchAutocomplete.js',
		array(),
		kaokakao_get_asset_version( '/assets/scripts/searchAutocomplete.js' ),
		true
	);

	wp_localize_script(
		'searchAutocomplete-script',
		'kaokakaoSearch',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'kaokakao_search_nonce' ),
		)
	);

	wp_enqueue_style(
		'form-style',
		get_template_directory_uri() . '/assets/styles/form.css',
		array( 'global-styles' ),
		kaokakao_get_asset_version( '/assets/styles/form.css' )
	);

	wp_enqueue_script(
		'form-script',
		get_template_directory_uri() . '/assets/scripts/form.js',
		array(),
		kaokakao_get_asset_version( '/assets/scripts/form.js' ),
		true
	);

	wp_localize_script(
		'form-script',
		'kaokakaoForm',
		array(
			'ajaxurl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'kaokakao_form_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'kaokakao_enqueue_global_styles_and_scripts' );

/**
 * Template-specific assets.
 */
function kaokakao_enqueue_styles_for_templates() {
	if ( is_page_template( 'templates/page-main.php' ) ) {
		kaokakao_enqueue_swiper();

		wp_enqueue_style(
			'home-style',
			get_template_directory_uri() . '/assets/styles/home.css',
			array( 'swiper-style' ),
			kaokakao_get_asset_version( '/assets/styles/home.css' )
		);

		wp_enqueue_script(
			'hero-script',
			get_template_directory_uri() . '/assets/scripts/hero.js',
			array( 'swiper-script' ),
			kaokakao_get_asset_version( '/assets/scripts/hero.js' ),
			true
		);

		kaokakao_enqueue_fancybox();

		wp_enqueue_script(
			'sertSwiper-script',
			get_template_directory_uri() . '/assets/scripts/sertSwiper.js',
			array( 'swiper-script', 'fancybox-script' ),
			kaokakao_get_asset_version( '/assets/scripts/sertSwiper.js' ),
			true
		);

		wp_enqueue_script(
			'homeStarterPack-script',
			get_template_directory_uri() . '/assets/scripts/homeStarterPack.js',
			array( 'swiper-script' ),
			kaokakao_get_asset_version( '/assets/scripts/homeStarterPack.js' ),
			true
		);

		wp_enqueue_script(
			'homeCaseSwiper-script',
			get_template_directory_uri() . '/assets/scripts/homeCaseSwiper.js',
			array( 'swiper-script' ),
			kaokakao_get_asset_version( '/assets/scripts/homeCaseSwiper.js' ),
			true
		);

		kaokakao_enqueue_clients_section_scripts();
	}

	if ( is_page_template( 'templates/page-about.php' ) ) {
		kaokakao_enqueue_swiper();

		wp_enqueue_style(
			'about-style',
			get_template_directory_uri() . '/assets/styles/about.css',
			array( 'swiper-style' ),
			kaokakao_get_asset_version( '/assets/styles/about.css' )
		);

		kaokakao_enqueue_gsap();

		wp_enqueue_script(
			'flip-script',
			'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/Flip.min.js',
			array( 'gsap-script' ),
			'3.14.1',
			true
		);

		kaokakao_enqueue_fancybox();

		wp_enqueue_script(
			'sertSwiper-script',
			get_template_directory_uri() . '/assets/scripts/sertSwiper.js',
			array( 'swiper-script', 'fancybox-script' ),
			kaokakao_get_asset_version( '/assets/scripts/sertSwiper.js' ),
			true
		);

		kaokakao_enqueue_clients_section_scripts();
	}

	if ( is_page_template( 'templates/page-partners.php' ) ) {
		wp_enqueue_style(
			'partners-style',
			get_template_directory_uri() . '/assets/styles/partners.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/partners.css' )
		);
	}

	if ( is_page_template( 'templates/page-payment.php' ) ) {
		wp_enqueue_style(
			'payment-style',
			get_template_directory_uri() . '/assets/styles/payment.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/payment.css' )
		);
	}

	if ( is_page_template( 'templates/page-contact.php' ) ) {
		wp_enqueue_style(
			'contact-style',
			get_template_directory_uri() . '/assets/styles/contact.css',
			array( 'global-styles', 'form-style' ),
			kaokakao_get_asset_version( '/assets/styles/contact.css' )
		);

		wp_enqueue_script(
			'contact-script',
			get_template_directory_uri() . '/assets/scripts/contact.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/contact.js' ),
			true
		);
	}

	if ( is_post_type_archive( 'blog' ) || is_tax( 'blog_category' ) ) {
		wp_enqueue_style(
			'blog-style',
			get_template_directory_uri() . '/assets/styles/archive-case.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/archive-case.css' )
		);

	}

	if ( is_singular( 'blog' ) ) {
		wp_enqueue_style(
			'blog-style',
			get_template_directory_uri() . '/assets/styles/single-case.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/single-case.css' )
		);
	}

	if ( ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_category' ) && is_product_category() )
		|| ( is_search() && 'product' === kaokakao_get_request_post_type() )
	) {
		wp_enqueue_style(
			'archive-product',
			get_template_directory_uri() . '/assets/styles/archive-product.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/archive-product.css' )
		);
	}

	if ( is_search() ) {
		wp_enqueue_style(
			'search-style',
			get_template_directory_uri() . '/assets/styles/search.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/search.css' )
		);
	}

	if ( function_exists( 'is_product' ) && is_product() ) {
		kaokakao_enqueue_swiper();

		kaokakao_enqueue_fancybox();

		wp_enqueue_style(
			'archive-product-style',
			get_template_directory_uri() . '/assets/styles/archive-product.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/archive-product.css' )
		);

		wp_enqueue_style(
			'product-style',
			get_template_directory_uri() . '/assets/styles/single-product.css',
			array( 'archive-product-style', 'swiper-style', 'fancybox-style' ),
			kaokakao_get_asset_version( '/assets/styles/single-product.css' )
		);

		wp_enqueue_script(
			'singleProduct-js',
			get_template_directory_uri() . '/assets/scripts/singleProduct.js',
			array( 'swiper-script', 'fancybox-script' ),
			kaokakao_get_asset_version( '/assets/scripts/singleProduct.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'kaokakao_enqueue_styles_for_templates' );
