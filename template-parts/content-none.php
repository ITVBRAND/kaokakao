<?php
/**
 * No results template
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="search-empty">
	<p class="search-empty__text body black">
		<?php esc_html_e( 'По вашему запросу ничего не найдено. Попробуйте изменить формулировку.', 'kaokakao' ); ?>
	</p>
	<?php
	get_template_part(
		'template-parts/search',
		'form',
		array(
			'placeholder' => __( 'Поиск', 'kaokakao' ),
			'context'       => 'site',
			'input_id'      => 'search-input-none',
			'autocomplete_id' => 'searchAutocompleteNone',
		)
	);
	?>
</section>
