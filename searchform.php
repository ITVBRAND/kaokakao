<?php
/**
 * Default search form
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_template_part(
	'template-parts/search',
	'form',
	array(
		'placeholder'       => __( 'Поиск', 'kaokakao' ),
		'context'           => 'site',
		'with_autocomplete' => false,
		'input_id'          => 'search-input-form',
	)
);
