<?php

/* Подключение стилей/скриптов с версионированием по времени изменения файла */

function kaokakao_get_asset_version($relative_path) {
	$absolute = get_template_directory() . $relative_path;
	if ( file_exists( $absolute ) ) {
		return filemtime( $absolute );
	}
	return defined( 'KAOKAKAO_VERSION' ) ? KAOKAKAO_VERSION : '1.0.0';
}

function kaokakao_enqueue_gsap() {
	wp_enqueue_script(
		'gsap-script',
		'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/gsap.min.js',
		array(),
		kaokakao_get_asset_version( '/assets/scripts/gsap.js' ),
		true
	);
}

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
					return $theme_uri . '/assets/icons/' . $icon;
				},
				$logo_icons
			),
		)
	);
}

function enqueue_global_styles_and_scripts() {

    /*styles*/

	wp_enqueue_style(
		'global-styles',
		get_template_directory_uri() . '/assets/styles/global.css',
		array(),
		kaokakao_get_asset_version( '/assets/styles/global.css' )
	);

    /*scripts*/

	wp_enqueue_script(
		'header-script',
		get_template_directory_uri() . '/assets/scripts/header.js',
		array(),
		kaokakao_get_asset_version( '/assets/scripts/header.js' ),
		true
	);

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

//Основные стили и скрипты для страниц
function enqueue_styles_for_templates() {

    // Главная
	if (is_page_template('templates/page-main.php')) {

		/*styles*/

		wp_enqueue_style(
			'swiper-style',
			'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/swiper.css' )
		);

		wp_enqueue_style(
			'home-style',
			get_template_directory_uri() . '/assets/styles/home.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/home.css' )
		);

		/*scripts*/

		wp_enqueue_script(
			'swiper-script',
			'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/swiper.js' ),
			true
		);

		wp_enqueue_script(
			'hero-script',
			get_template_directory_uri() . '/assets/scripts/hero.js',
			array( 'swiper-script' ),
			kaokakao_get_asset_version( '/assets/scripts/hero.js' ),
			true
		);

		wp_enqueue_script(
			'sertSwiper-script',
			get_template_directory_uri() . '/assets/scripts/sertSwiper.js',
			array( 'swiper-script' ),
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

	// О компании
	if (is_page_template('templates/page-about.php')) {

		/*styles*/

		wp_enqueue_style(
			'swiper-style',
			'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/swiper.css' )
		);

		wp_enqueue_style(
			'about-style',
			get_template_directory_uri() . '/assets/styles/about.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/about.css' )
		);

		/*scripts*/

		kaokakao_enqueue_gsap();

		wp_enqueue_script(
			'flip-script',
			'https://cdn.jsdelivr.net/npm/gsap@3.14.1/dist/Flip.min.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/flip.js' ),
			true
		);

		wp_enqueue_script(
			'swiper-script',
			'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/swiper.js' ),
			true
		);

		wp_enqueue_script(
			'sertSwiper-script',
			get_template_directory_uri() . '/assets/scripts/sertSwiper.js',
			array( 'swiper-script' ),
			kaokakao_get_asset_version( '/assets/scripts/sertSwiper.js' ),
			true
		);

		kaokakao_enqueue_clients_section_scripts();

	}

	// Партнерам
	if (is_page_template('templates/page-partners.php')) {

		/*styles*/

		wp_enqueue_style(
			'partners-style',
			get_template_directory_uri() . '/assets/styles/partners.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/partners.css' )
		);

	}

	// Блог
	if (is_archive('blog')) {

		/*styles*/

		wp_enqueue_style(
			'blog-style',
			get_template_directory_uri() . '/assets/styles/archive-case.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/archive-case.css' )
		);

		/*scripts*/

		wp_enqueue_script(
			'smartwidgets-script',
			'https://res.smartwidgets.ru/app.js',
			array(),
			kaokakao_get_asset_version( '/assets/scripts/smartwidgets.js' ),
			true
		);

	}

	// Пост
	if (is_singular('blog')) {

		/*styles*/

		wp_enqueue_style(
			'blog-style',
			get_template_directory_uri() . '/assets/styles/single-case.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/single-case.css' )
		);

	}

	// Магазин и поиск товаров
	if ( ( function_exists( 'is_shop' ) && is_shop() )
		|| ( function_exists( 'is_product_category' ) && is_product_category() )
		|| ( is_search() && isset( $_GET['post_type'] ) && 'product' === $_GET['post_type'] )
	) {
		wp_enqueue_style(
			'archive-product',
			get_template_directory_uri() . '/assets/styles/archive-product.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/archive-product.css' )
		);
	}

	// Страница результатов поиска
	if ( is_search() ) {
		wp_enqueue_style(
			'search-style',
			get_template_directory_uri() . '/assets/styles/search.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/search.css' )
		);
	}

	// Продукт
	if ( function_exists('is_product') && is_product() ) {

		wp_enqueue_style('swiper-style-product', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], null);
		wp_enqueue_script('swiper-product', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);

		wp_enqueue_style('fancybox-style-product', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.css', [], null);
		wp_enqueue_script('fancybox-product', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox/fancybox.umd.js', [], null, true);

		wp_enqueue_style(
			'archive-product-style',
			get_template_directory_uri() . '/assets/styles/archive-product.css',
			array(),
			kaokakao_get_asset_version( '/assets/styles/archive-product.css' )
		);
		wp_enqueue_style('product-style', get_template_directory_uri() . '/assets/styles/single-product.css', ['archive-product-style'], kaokakao_get_asset_version('/styles/single-product.css'));
		wp_enqueue_script('singleProduct-js', get_template_directory_uri() . '/assets/scripts/singleProduct.js', ['swiper-product','fancybox-product'], kaokakao_get_asset_version('/scripts/singleProduct.js'), true);
	}

}

add_action( 'wp_enqueue_scripts', 'enqueue_global_styles_and_scripts' );
add_action( 'wp_enqueue_scripts', 'enqueue_styles_for_templates' );