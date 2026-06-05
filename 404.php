<?php
/**
 * 404 template
 *
 * @package kaokakao
 */

get_header();
?>
<main id="primary" class="site-main">
	<section class="error-404 not-found">
		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Страница не найдена', 'kaokakao' ); ?></h1>
		</header>
		<div class="page-content">
			<p><?php esc_html_e( 'Запрашиваемая страница не существует или была перемещена.', 'kaokakao' ); ?></p>
			<?php get_search_form(); ?>
			<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На главную', 'kaokakao' ); ?></a></p>
		</div>
	</section>
</main>
<?php
get_footer();
