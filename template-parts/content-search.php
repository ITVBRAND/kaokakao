<?php
/**
 * Search result item
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_type_label = kaokakao_get_search_post_type_label( get_post_type() );
?>
<article <?php post_class( 'search-item fade-up' ); ?>>
	<a href="<?php the_permalink(); ?>" class="search-item__link">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="search-item__thumbnail">
				<?php the_post_thumbnail( 'medium' ); ?>
			</div>
		<?php endif; ?>
		<div class="search-item__content">
			<div class="search-item__header">
				<h2 class="search-item__title heading-h6 black">
					<?php the_title(); ?>
				</h2>
				<?php if ( $post_type_label ) : ?>
					<span class="search-item__type caption terkot">
						<?php echo esc_html( $post_type_label ); ?>
					</span>
				<?php endif; ?>
			</div>
			<?php if ( has_excerpt() || get_the_content() ) : ?>
				<p class="search-item__excerpt body gray">
					<?php echo esc_html( wp_trim_words( get_the_excerpt(), 30, '...' ) ); ?>
				</p>
			<?php endif; ?>
		</div>
	</a>
</article>
