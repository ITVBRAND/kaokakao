<?php
/**
 * Main template
 *
 * @package kaokakao
 */

get_header();
?>
<main id="primary" class="site-main container">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
			<header class="page-header">
				<?php the_title( '<h1 class="page-title">', '</h1>' ); ?>
			</header>

			<?php if ( is_page() ) : ?>
				<?php
				$children = get_pages(
					array(
						'parent'      => get_the_ID(),
						'sort_column' => 'menu_order,post_title',
						'sort_order'  => 'ASC',
					)
				);
				if ( $children ) :
					?>
					<nav class="page-children" aria-label="<?php esc_attr_e( 'Дочерние страницы', 'kaokakao' ); ?>">
						<ul class="page-children__list">
							<?php foreach ( $children as $child ) : ?>
								<li class="page-children__item">
									<a class="page-children__link" href="<?php echo esc_url( get_permalink( $child->ID ) ); ?>">
										<?php echo esc_html( get_the_title( $child->ID ) ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</nav>
				<?php endif; ?>
			<?php endif; ?>

			<div class="page-content entry-content">
				<?php
				the_content();

				wp_link_pages(
					array(
						'before' => '<nav class="page-links">' . esc_html__( 'Страницы:', 'kaokakao' ) . ' ',
						'after'  => '</nav>',
					)
				);
				?>
			</div>
		</article>
		<?php
	endwhile;
	?>
</main>
<?php
get_footer();
