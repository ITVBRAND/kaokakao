<?php
/**
 * Search form with autocomplete
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$placeholder = isset( $args['placeholder'] ) ? $args['placeholder'] : __( 'Поиск', 'kaokakao' );
$context     = isset( $args['context'] ) ? $args['context'] : 'site';
$wrap_class  = isset( $args['wrap_class'] ) ? $args['wrap_class'] : '';
$input_id    = isset( $args['input_id'] ) ? $args['input_id'] : 'search-input';
$autocomplete_id = isset( $args['autocomplete_id'] ) ? $args['autocomplete_id'] : 'searchAutocomplete';
$with_autocomplete = ! isset( $args['with_autocomplete'] ) || $args['with_autocomplete'];
?>
<form
	role="search"
	method="get"
	action="<?php echo esc_url( home_url( '/' ) ); ?>"
	class="search-form <?php echo esc_attr( $wrap_class ); ?>"
	<?php echo $with_autocomplete ? 'data-search-context="' . esc_attr( $context ) . '"' : ''; ?>
>
	<?php if ( 'product' === $context ) : ?>
		<input type="hidden" name="post_type" value="product">
	<?php endif; ?>

	<div class="search-wrap">
		<label class="screen-reader-text" for="<?php echo esc_attr( $input_id ); ?>">
			<?php echo esc_html( $placeholder ); ?>
		</label>

		<input
			type="search"
			id="<?php echo esc_attr( $input_id ); ?>"
			class="search-input button"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php echo esc_attr( $placeholder ); ?>"
			autocomplete="off"
		>

		<button type="submit" class="search-btn" aria-label="<?php esc_attr_e( 'Искать', 'kaokakao' ); ?>">
			<img
				src="<?php echo esc_url( get_template_directory_uri() . '/assets/icons/search.svg' ); ?>"
				alt=""
				class="search-btn__image"
			>
		</button>
	</div>

	<?php if ( $with_autocomplete ) : ?>
		<div id="<?php echo esc_attr( $autocomplete_id ); ?>" class="search-autocomplete" hidden>
			<div class="search-autocomplete__loading" data-search-loading hidden>
				<span class="search-autocomplete__spinner"></span>
				<span><?php esc_html_e( 'Поиск...', 'kaokakao' ); ?></span>
			</div>
			<div class="search-autocomplete__results" data-search-results></div>
			<p class="search-autocomplete__empty" data-search-empty hidden>
				<?php esc_html_e( 'Ничего не найдено', 'kaokakao' ); ?>
			</p>
		</div>
	<?php endif; ?>
</form>
