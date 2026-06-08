<?php
/**
 * Template Name: "Шаблон Оплата/Доставка/Гарантия"
 * Description: Шаблон для пользовательской страницы
 *
 * @package kaokakao
 */

get_header();

while ( have_posts() ) :
	the_post();

	$current_page_id = get_the_ID();
	$parent_page_id  = wp_get_post_parent_id( $current_page_id );
	$nav_parent_id   = $parent_page_id ? $parent_page_id : $current_page_id;

	$child_pages = get_pages(
		array(
			'parent'      => $nav_parent_id,
			'sort_column' => 'menu_order,post_title',
			'sort_order'  => 'ASC',
		)
	);

	$nav_pages = array();
	if ( ! empty( $child_pages ) ) {
		$parent_page = get_post( $nav_parent_id );
		if ( $parent_page ) {
			$nav_pages[] = $parent_page;
		}
		$nav_pages = array_merge( $nav_pages, $child_pages );
	}

	$thumbnail_url = get_the_post_thumbnail_url( $current_page_id, 'full' );
	if ( ! $thumbnail_url && $parent_page_id ) {
		$thumbnail_url = get_the_post_thumbnail_url( $parent_page_id, 'full' );
	}
	?>

	<?php if ( $thumbnail_url ) : ?>
		<picture class="payment-picture">
			<img src="<?php echo esc_url( $thumbnail_url ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>" class="payment-image">
		</picture>
	<?php endif; ?>

	<main class="container">
		<div class="payment-wrap">
			<div class="payment-header">
				<h1 class="payment-title heading-h1 black fade-up">
					<?php the_title(); ?>
				</h1>

				<?php if ( ! empty( $nav_pages ) ) : ?>
					<aside class="payment-aside" aria-label="<?php esc_attr_e( 'Разделы', 'kaokakao' ); ?>">
						<?php foreach ( $nav_pages as $nav_page ) : ?>
							<a
								href="<?php echo esc_url( get_permalink( $nav_page->ID ) ); ?>"
								class="payment-aside__btn button btn border-button <?php echo (int) $current_page_id === (int) $nav_page->ID ? 'active' : ''; ?>"
							>
								<?php echo esc_html( get_the_title( $nav_page->ID ) ); ?>
							</a>
						<?php endforeach; ?>
					</aside>
				<?php endif; ?>

			</div>
			<div class="payment-content body black">
				<?php the_content(); ?>
			</div>
		</div>
	</main>

	<?php
endwhile;

get_footer();
