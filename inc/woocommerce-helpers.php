<?php
/**
 * WooCommerce helpers.
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Cached available variations for variable products.
 *
 * @param WC_Product $product Product object.
 * @return array
 */
function kaokakao_get_cached_available_variations( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_type( 'variable' ) ) {
		return array();
	}

	$product_id = $product->get_id();
	$cache_key  = 'kaokakao_variations_' . $product_id;
	$cached     = get_transient( $cache_key );

	if ( false !== $cached && is_array( $cached ) ) {
		return $cached;
	}

	$variations = $product->get_available_variations();
	set_transient( $cache_key, $variations, HOUR_IN_SECONDS );

	return $variations;
}

/**
 * Flush variation cache on product save.
 *
 * @param int $product_id Product ID.
 */
function kaokakao_flush_variation_cache( $product_id ) {
	delete_transient( 'kaokakao_variations_' . (int) $product_id );

	$product = wc_get_product( $product_id );
	if ( $product && $product->is_type( 'variable' ) ) {
		foreach ( $product->get_children() as $child_id ) {
			delete_transient( 'kaokakao_variations_' . (int) $child_id );
		}
	}
}
add_action( 'woocommerce_update_product', 'kaokakao_flush_variation_cache' );
add_action( 'woocommerce_delete_product', 'kaokakao_flush_variation_cache' );

/**
 * Sale discount badge text (e.g. "50%").
 *
 * @param WC_Product $product Product object.
 * @return string
 */
function kaokakao_get_product_sale_badge( $product ) {
	if ( ! $product instanceof WC_Product || ! $product->is_on_sale() ) {
		return '';
	}

	$regular_price = (float) $product->get_regular_price();
	$sale_price    = (float) $product->get_sale_price();

	if ( $product->is_type( 'variable' ) ) {
		$regular_price = (float) $product->get_variation_regular_price( 'min', true );
		$sale_price    = (float) $product->get_variation_sale_price( 'min', true );
	}

	if ( $regular_price <= 0 || $sale_price <= 0 || $sale_price >= $regular_price ) {
		return '';
	}

	return (string) round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 ) . '%';
}

/**
 * Whether product is marked as hit (WooCommerce featured).
 *
 * @param WC_Product $product Product object.
 * @return bool
 */
function kaokakao_product_is_hit( $product ) {
	return $product instanceof WC_Product && $product->is_featured();
}

/**
 * Product card badges: sale and hit.
 *
 * @param WC_Product $product Product object.
 */
function kaokakao_render_product_item_badges( $product ) {
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$sale_badge = kaokakao_get_product_sale_badge( $product );
	$is_hit     = kaokakao_product_is_hit( $product );

	if ( ! $sale_badge && ! $is_hit ) {
		return;
	}
	?>
	<div class="product-item__tabs">
		<?php if ( $sale_badge ) : ?>
			<div class="product-item__tab black caption">
				<?php echo esc_html( $sale_badge ); ?>
			</div>
		<?php endif; ?>
		<?php if ( $is_hit ) : ?>
			<div class="product-item__tab black caption">
				<?php esc_html_e( 'Хит', 'kaokakao' ); ?>
			</div>
		<?php endif; ?>
	</div>
	<?php
}
