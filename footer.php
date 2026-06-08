<?php
/**
 * Footer
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$product_categories = array();
if ( function_exists( 'wc_get_page_id' ) ) {
	$product_categories = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'orderby'    => 'menu_order',
			'order'      => 'ASC',
			'number'     => 6,
		)
	);
	if ( is_wp_error( $product_categories ) ) {
		$product_categories = array();
	}
}
?>

<footer class="footer">
	<div class="footer-content">
		<div class="container">
			<div class="footer-content-wrap">
				<div class="footer-contact">
					<h4 class="footer-contact__title heading-h5 black fade-up">
						<?php esc_html_e( 'Контакты', 'kaokakao' ); ?>
					</h4>
					<nav class="footer-nav">
						<?php if ( kaokakao_acf_available() && have_rows( 'group_adress', 'options' ) ) : ?>
							<?php while ( have_rows( 'group_adress', 'options' ) ) : the_row(); ?>
								<a href="<?php echo kaokakao_get_acf_sub( 'group_adress_link', 'options', 'url' ); ?>" class="footer-nav__link link black fade-up" target="_blank" rel="noopener noreferrer">
									<?php echo kaokakao_get_acf_sub( 'group_adress_title', 'options' ); ?>
								</a>
							<?php endwhile; ?>
						<?php endif; ?>

						<?php if ( kaokakao_acf_available() && have_rows( 'repeater_tel', 'options' ) ) : ?>
							<?php while ( have_rows( 'repeater_tel', 'options' ) ) : the_row(); ?>
								<?php
								$phone_raw = get_sub_field( 'repeater_tel_phone' );
								$phone_tel = preg_replace( '/[^\d+]/', '', (string) $phone_raw );
								?>
								<a href="tel:<?php echo esc_attr( $phone_tel ); ?>" class="footer-nav__link link black fade-up">
									<?php echo kaokakao_get_acf_sub( 'repeater_tel_phone', 'options' ); ?>
								</a>
							<?php endwhile; ?>
						<?php endif; ?>

						<?php if ( kaokakao_acf_available() && have_rows( 'repeater_email', 'options' ) ) : ?>
							<?php while ( have_rows( 'repeater_email', 'options' ) ) : the_row(); ?>
								<a href="mailto:<?php echo kaokakao_get_acf_sub( 'repeater_email_link', 'options', 'email' ); ?>" class="footer-nav__link link black fade-up">
									<?php echo kaokakao_get_acf_sub( 'repeater_email_link', 'options' ); ?>
								</a>
							<?php endwhile; ?>
						<?php endif; ?>
					</nav>
					<div class="footer-social">
						<p class="dropdown-social__title heading-h6 black fade-up">
							<?php esc_html_e( 'Мы в соц. сетях:', 'kaokakao' ); ?>
						</p>
						<div class="dropdown-social__list">
							<?php if ( kaokakao_acf_available() && have_rows( 'repeater_social', 'options' ) ) : ?>
								<?php while ( have_rows( 'repeater_social', 'options' ) ) : the_row(); ?>
									<a href="<?php echo kaokakao_get_acf_sub( 'repeater_social_link', 'options', 'url' ); ?>" class="dropdown-social__item footer-social__item fade-up" rel="noopener noreferrer">
										<img src="<?php echo kaokakao_get_acf_sub( 'repeater_social_icon', 'options', 'url' ); ?>" alt="<?php esc_attr_e( 'Соцсеть', 'kaokakao' ); ?>" class="dropdown-social__item-image">
									</a>
								<?php endwhile; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="footer-menu">
					<div class="footer-menu__wrap">
						<h4 class="footer-menu__title heading-h5 black fade-up">
							<?php esc_html_e( 'Каталог', 'kaokakao' ); ?>
						</h4>
						<nav class="footer-nav">
							<?php if ( ! empty( $product_categories ) ) : ?>
								<?php foreach ( $product_categories as $category ) : ?>
									<a href="<?php echo esc_url( get_term_link( $category ) ); ?>" class="footer-nav__link link black fade-up">
										<?php echo esc_html( $category->name ); ?>
									</a>
								<?php endforeach; ?>
							<?php elseif ( function_exists( 'wc_get_page_permalink' ) ) : ?>
								<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="footer-nav__link link black fade-up">
									<?php esc_html_e( 'Все товары', 'kaokakao' ); ?>
								</a>
							<?php endif; ?>
						</nav>
					</div>
					<div class="footer-menu__wrap">
						<h4 class="footer-menu__title heading-h5 black fade-up">
							<?php esc_html_e( 'О нас', 'kaokakao' ); ?>
						</h4>
						<nav class="footer-nav">
							<a href="<?php echo esc_url( home_url( '/about/' ) ); ?>" class="footer-nav__link link black fade-up">
								<?php esc_html_e( 'История бренда', 'kaokakao' ); ?>
							</a>
							<?php if ( post_type_exists( 'blog' ) ) : ?>
								<a href="<?php echo esc_url( get_post_type_archive_link( 'blog' ) ); ?>" class="footer-nav__link link black fade-up">
									<?php esc_html_e( 'Блог', 'kaokakao' ); ?>
								</a>
							<?php endif; ?>
							<a href="<?php echo esc_url( home_url( '/partners/' ) ); ?>" class="footer-nav__link link black fade-up">
								<?php esc_html_e( 'Партнёрам', 'kaokakao' ); ?>
							</a>
						</nav>
					</div>
					<div class="footer-menu__wrap">
						<h4 class="footer-menu__title heading-h5 black fade-up">
							<?php esc_html_e( 'Документация', 'kaokakao' ); ?>
						</h4>
						<nav class="footer-nav">
							<a href="<?php echo esc_url( home_url( '/policy/' ) ); ?>" class="footer-nav__link link black fade-up">
								<?php esc_html_e( 'Политика конфиденциальности', 'kaokakao' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" class="footer-nav__link link black fade-up">
								<?php esc_html_e( 'Согласие на обработку персональных данных', 'kaokakao' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/cookies/' ) ); ?>" class="footer-nav__link link black fade-up">
								<?php esc_html_e( 'Согласие на куки', 'kaokakao' ); ?>
							</a>
							<a href="<?php echo esc_url( home_url( '/rassilkiy/' ) ); ?>" class="footer-nav__link link black fade-up">
								<?php esc_html_e( 'Согласие на рассылку', 'kaokakao' ); ?>
							</a>
						</nav>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="footer-bottom">
		<div class="container">
			<div class="footer-bottom-wrap">
				<img src="<?php echo kaokakao_asset_url( '/assets/icons/footer-logo.svg' ); ?>" alt="<?php esc_attr_e( 'Логотип', 'kaokakao' ); ?>" class="footer-bottom__image fade-up">
				<div class="footer-bottom__nav">
					<p class="footer-bottom__text body black fade-up">
						<?php esc_html_e( '2026 Copyright © Каокакао все права защищены', 'kaokakao' ); ?><br>
						<a class="black" href="https://vbrand.ru" rel="noopener noreferrer"><?php esc_html_e( 'Сайт разработан V-Brand', 'kaokakao' ); ?></a>
					</p>
					<p class="footer-bottom__text body black fade-up">
						<?php esc_html_e( 'ООО "Као-Какао"', 'kaokakao' ); ?><br>
						<?php esc_html_e( 'ИНН 616110611415', 'kaokakao' ); ?><br>
						<?php esc_html_e( 'ОГРНИП 315619600033641', 'kaokakao' ); ?>
					</p>
					<p class="footer-bottom__text body black fade-up">
						<?php esc_html_e( 'Регистрационный номер 17439/61 от 21.05.2025.', 'kaokakao' ); ?>
					</p>
				</div>
			</div>
		</div>
	</div>
</footer>

<?php get_template_part( 'template-parts/global-form' ); ?>

<?php wp_footer(); ?>
</body>
</html>
