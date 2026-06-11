<?php
/**
 * Header
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
	<?php wp_body_open(); ?>

	<header class="header">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-logo fade-up">
			<img src="<?php echo kaokakao_asset_url( '/assets/images/logo.svg' ); ?>" alt="<?php esc_attr_e( 'Логотип', 'kaokakao' ); ?>" class="header-logo-image">
		</a>
		<nav class="header-nav">
			<?php if ( kaokakao_acf_available() && have_rows( 'repeater_menu', 'options' ) ) : ?>
				<?php while ( have_rows( 'repeater_menu', 'options' ) ) : the_row(); ?>
					<a href="<?php echo kaokakao_get_acf_sub( 'repeater_menu_link', 'options', 'url' ); ?>" class="header-link link black fade-up">
						<?php echo kaokakao_get_acf_sub( 'repeater_menu_title', 'options' ); ?>
					</a>
				<?php endwhile; ?>
			<?php endif; ?>
		</nav>
		<div class="header-dropdown fade-up">
			<p class="header-dropdown__title link black">
				<?php echo kaokakao_get_acf( 'preview_tel', 'options' ); ?>
			</p>
			<div class="header-dropdown__modal">
				<div class="header-dropdown__list">
					<?php if ( kaokakao_acf_available() && have_rows( 'repeater_tel', 'options' ) ) : ?>
						<?php while ( have_rows( 'repeater_tel', 'options' ) ) : the_row(); ?>
							<?php
							$phone_raw = get_sub_field( 'repeater_tel_phone' );
							$phone_tel = preg_replace( '/[^\d+]/', '', (string) $phone_raw );
							?>
							<div class="header-dropdown__item">
								<p class="header-dropdown__item title heading-h6 gray">
									<?php echo kaokakao_get_acf_sub( 'repeater_tel_title', 'options' ); ?>
								</p>
								<a href="tel:<?php echo esc_attr( $phone_tel ); ?>" class="header-dropdown__item body black">
									<?php echo kaokakao_get_acf_sub( 'repeater_tel_phone', 'options' ); ?>
								</a>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>

					<?php if ( kaokakao_acf_available() && have_rows( 'repeater_email', 'options' ) ) : ?>
						<?php while ( have_rows( 'repeater_email', 'options' ) ) : the_row(); ?>
							<div class="header-dropdown__item">
								<p class="header-dropdown__item title heading-h6 gray">
									<?php echo kaokakao_get_acf_sub( 'repeater_email_title', 'options' ); ?>
								</p>
								<a href="mailto:<?php echo kaokakao_get_acf_sub( 'repeater_email_link', 'options', 'email' ); ?>" class="header-dropdown__item body black">
									<?php echo kaokakao_get_acf_sub( 'repeater_email_link', 'options' ); ?>
								</a>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>

					<?php if ( kaokakao_acf_available() && have_rows( 'group_adress', 'options' ) ) : ?>
						<?php while ( have_rows( 'group_adress', 'options' ) ) : the_row(); ?>
							<div class="header-dropdown__item">
								<p class="header-dropdown__item title heading-h6 gray">
									<?php esc_html_e( 'Адрес:', 'kaokakao' ); ?>
								</p>
								<a href="<?php echo kaokakao_get_acf_sub( 'group_adress_link', 'options', 'url' ); ?>" class="header-dropdown__item body black" target="_blank" rel="noopener noreferrer">
									<?php echo kaokakao_get_acf_sub( 'group_adress_title', 'options' ); ?>
								</a>
							</div>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
				<div class="header-dropdown__social">
					<p class="dropdown-social__title heading-h6 gray">
						<?php esc_html_e( 'Мы в соц. сетях:', 'kaokakao' ); ?>
					</p>
					<div class="dropdown-social__list">
						<?php if ( kaokakao_acf_available() && have_rows( 'repeater_social', 'options' ) ) : ?>
							<?php while ( have_rows( 'repeater_social', 'options' ) ) : the_row(); ?>
								<a href="<?php echo kaokakao_get_acf_sub( 'repeater_social_link', 'options', 'url' ); ?>" class="dropdown-social__item" rel="noopener noreferrer">
									<img src="<?php echo kaokakao_get_acf_sub( 'repeater_social_icon', 'options', 'url' ); ?>" alt="<?php esc_attr_e( 'Соцсеть', 'kaokakao' ); ?>" class="dropdown-social__item-image">
								</a>
							<?php endwhile; ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<button type="button" class="header-burger__btn" aria-label="<?php esc_attr_e( 'Открыть меню', 'kaokakao' ); ?>">
			<img src="<?php echo kaokakao_asset_url( '/assets/icons/burger.svg' ); ?>" alt="" class="header-burger__btn-image">
		</button>
	</header>

	<div class="burger-modal">
		<div class="burger-header">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="header-logo">
				<img src="<?php echo kaokakao_asset_url( '/assets/images/logo.svg' ); ?>" alt="<?php esc_attr_e( 'Логотип', 'kaokakao' ); ?>" class="header-logo-image">
			</a>
			<button type="button" class="burger-close" aria-label="<?php esc_attr_e( 'Закрыть меню', 'kaokakao' ); ?>">
				<img src="<?php echo kaokakao_asset_url( '/assets/icons/close.svg' ); ?>" alt="" class="burger-close__image">
			</button>
		</div>
		<div class="burger-content">

			<?php
				get_template_part(
					'template-parts/search',
					'form',
					array(
						'placeholder'       => 'Поиск по каталогу',
						'context'           => 'product',
						'wrap_class'        => 'catalog-search',
						'input_id'          => 'catalog-search-input',
						'autocomplete_id'   => 'catalogSearchAutocomplete',
					)
				);
			?>

			<nav class="burger-nav">
				<?php if ( kaokakao_acf_available() && have_rows( 'repeater_menu', 'options' ) ) : ?>
					<?php while ( have_rows( 'repeater_menu', 'options' ) ) : the_row(); ?>
						<a href="<?php echo kaokakao_get_acf_sub( 'repeater_menu_link', 'options', 'url' ); ?>" class="burger-nav__link link black">
							<?php echo kaokakao_get_acf_sub( 'repeater_menu_title', 'options' ); ?>
						</a>
					<?php endwhile; ?>
				<?php endif; ?>
			</nav>
			<div class="burger__list">
				<?php if ( kaokakao_acf_available() && have_rows( 'repeater_tel', 'options' ) ) : ?>
					<?php while ( have_rows( 'repeater_tel', 'options' ) ) : the_row(); ?>
						<?php
						$phone_raw = get_sub_field( 'repeater_tel_phone' );
						$phone_tel = preg_replace( '/[^\d+]/', '', (string) $phone_raw );
						?>
						<div class="header-dropdown__item">
							<p class="header-dropdown__item title heading-h6 white">
								<?php echo kaokakao_get_acf_sub( 'repeater_tel_title', 'options' ); ?>
							</p>
							<a href="tel:<?php echo esc_attr( $phone_tel ); ?>" class="header-dropdown__item body white">
								<?php echo kaokakao_get_acf_sub( 'repeater_tel_phone', 'options' ); ?>
							</a>
						</div>
					<?php endwhile; ?>
				<?php endif; ?>

				<?php if ( kaokakao_acf_available() && have_rows( 'repeater_email', 'options' ) ) : ?>
					<?php while ( have_rows( 'repeater_email', 'options' ) ) : the_row(); ?>
						<div class="header-dropdown__item">
							<p class="header-dropdown__item title heading-h6 white">
								<?php echo kaokakao_get_acf_sub( 'repeater_email_title', 'options' ); ?>
							</p>
							<a href="mailto:<?php echo kaokakao_get_acf_sub( 'repeater_email_link', 'options', 'email' ); ?>" class="header-dropdown__item body white">
								<?php echo kaokakao_get_acf_sub( 'repeater_email_link', 'options' ); ?>
							</a>
						</div>
					<?php endwhile; ?>
				<?php endif; ?>

				<?php if ( kaokakao_acf_available() && have_rows( 'group_adress', 'options' ) ) : ?>
					<?php while ( have_rows( 'group_adress', 'options' ) ) : the_row(); ?>
						<div class="header-dropdown__item">
							<p class="header-dropdown__item title heading-h6 white">
								<?php esc_html_e( 'Адрес:', 'kaokakao' ); ?>
							</p>
							<a href="<?php echo kaokakao_get_acf_sub( 'group_adress_link', 'options', 'url' ); ?>" class="header-dropdown__item body white" target="_blank" rel="noopener noreferrer">
								<?php echo kaokakao_get_acf_sub( 'group_adress_title', 'options' ); ?>
							</a>
						</div>
					<?php endwhile; ?>
				<?php endif; ?>
			</div>
			<div class="burger__social">
				<p class="dropdown-social__title heading-h6 white">
					<?php esc_html_e( 'Мы в соц. сетях:', 'kaokakao' ); ?>
				</p>
				<div class="dropdown-social__list">
					<?php if ( kaokakao_acf_available() && have_rows( 'repeater_social', 'options' ) ) : ?>
						<?php while ( have_rows( 'repeater_social', 'options' ) ) : the_row(); ?>
							<a href="<?php echo kaokakao_get_acf_sub( 'repeater_social_link', 'options', 'url' ); ?>" class="burger-social__item" rel="noopener noreferrer">
								<img src="<?php echo kaokakao_get_acf_sub( 'repeater_social_icon_two', 'options', 'url' ); ?>" alt="<?php esc_attr_e( 'Соцсеть', 'kaokakao' ); ?>" class="burger-item__image">
							</a>
						<?php endwhile; ?>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
