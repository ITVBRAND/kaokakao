<?php
/**
 * Search results template
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$is_product_search = 'product' === kaokakao_get_request_post_type();
$search_page_class = $is_product_search ? 'container search-page search-page--products' : 'site-main search-page';
?>
<main id="primary" class="<?php echo esc_attr( $search_page_class ); ?>">
	<?php if ( have_posts() ) : ?>
		<header class="search-page__header">
			<h1 class="search-page__title heading-h1 black">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Результаты поиска: %s', 'kaokakao' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>

		<?php if ( $is_product_search ) : ?>
			<div class="search-page__products catalog-product">
				<div class="product-list">
					<?php
					while ( have_posts() ) :
						the_post();

						$product = function_exists( 'wc_get_product' ) ? wc_get_product( get_the_ID() ) : null;
						if ( ! $product ) {
							continue;
						}

						$image_id  = $product->get_image_id();
						$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'kaokakao-product-card' ) : wc_placeholder_img_src();

						$product_terms = get_the_terms( get_the_ID(), 'product_cat' );
						$category_name = ( ! empty( $product_terms ) && ! is_wp_error( $product_terms ) )
							? $product_terms[0]->name
							: '';

						if ( $product->is_type( 'variable' ) ) {
							$min_price = (float) $product->get_variation_price( 'min', true );
						} else {
							$min_price = (float) $product->get_price();
						}

						$min_price_display = wc_get_price_to_display(
							$product,
							array( 'price' => $min_price )
						);
						?>
						<a href="<?php the_permalink(); ?>" class="product-item fade-up">
							<div class="product-item__picture">
								<img
									src="<?php echo esc_url( $image_url ); ?>"
									alt="<?php the_title_attribute(); ?>"
									class="product-item__image"
									loading="lazy"
									decoding="async"
								>
							</div>
							<div class="product-item__info">
								<?php if ( $category_name ) : ?>
									<p class="product-item__category caption black">
										<?php echo esc_html( $category_name ); ?>
									</p>
								<?php endif; ?>
								<h3 class="product-item__title heading-h6 black">
									<?php the_title(); ?>
								</h3>
								<?php if ( $min_price > 0 ) : ?>
									<p class="product-item__price subtitle terkot">
										<?php esc_html_e( 'от', 'kaokakao' ); ?> <span><?php echo esc_html( wc_format_decimal( $min_price_display, wc_get_price_decimals() ) ); ?></span> ₽
									</p>
								<?php endif; ?>
							</div>
						</a>
					<?php endwhile; ?>
				</div>
				<div class="catalog-pagination">
					<?php
					the_posts_pagination(
						array(
							'prev_text' => '&larr;',
							'next_text' => '&rarr;',
						)
					);
					?>
				</div>
			</div>
		<?php else : ?>
			<div class="search-page__list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'search' );
				endwhile;
				?>
			</div>
			<div class="search-page__pagination catalog-pagination">
				<?php
				the_posts_pagination(
					array(
						'prev_text' => '&larr;',
						'next_text' => '&rarr;',
					)
				);
				?>
			</div>
		<?php endif; ?>
	<?php else : ?>
		<header class="search-page__header">
			<h1 class="search-page__title heading-h1 black">
				<?php
				printf(
					/* translators: %s: search query */
					esc_html__( 'Результаты поиска: %s', 'kaokakao' ),
					'<span>' . esc_html( get_search_query() ) . '</span>'
				);
				?>
			</h1>
		</header>
		<?php get_template_part( 'template-parts/content', 'none' ); ?>
	<?php endif; ?>
</main>
<?php
get_footer();
