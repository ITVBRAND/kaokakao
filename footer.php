<?php
/**
 * Footer
 *
 * @package kaokakao
 */
?>

<footer class="footer">
	<div class="footer-content">
		<div class="container">
			<div class="footer-content-wrap">
				<div class="footer-contact">
					<h4 class="footer-contact__title heading-h5 black fade-up">
						Контакты
					</h4>
					<nav class="footer-nav">
						<?php if( have_rows('group_adress', 'options') ): ?>
							<?php while( have_rows('group_adress', 'options') ): the_row(); ?>
								<a href="<?php the_sub_field('group_adress_link', 'options');?>" class="footer-nav__link link black fade-up">
									<?php the_sub_field('group_adress_title', 'options');?>
								</a>
							<?php endwhile; ?>
						<?php endif; ?>

						<?php if( have_rows('repeater_tel', 'options') ): ?>
                    		<?php while( have_rows('repeater_tel', 'options') ): the_row(); ?>
								<?php
									$phone_raw = get_sub_field('repeater_tel_phone');
									$phone_tel = preg_replace('/[^\d+]/', '', (string) $phone_raw);
								?>
									<a href="tel:<?php echo esc_attr($phone_tel); ?>" class="footer-nav__link link black fade-up">
										<?php the_sub_field('repeater_tel_phone', 'options');?>
									</a>
							<?php endwhile; ?>
						<?php endif; ?>

						<?php if( have_rows('repeater_email', 'options') ): ?>
							<?php while( have_rows('repeater_email', 'options') ): the_row(); ?>
								<a href="mailto:<?php the_sub_field('repeater_email_link', 'options');?>" class="footer-nav__link link black fade-up">
									<?php the_sub_field('repeater_email_link', 'options');?>
								</a>
							<?php endwhile; ?>
						<?php endif; ?>

					</nav>
					<div class="footer-social">
						<p class="dropdown-social__title heading-h6 black fade-up">
							Мы в соц. сетях:
						</p>
						<div class="dropdown-social__list">
							<?php if( have_rows('repeater_social', 'options') ): ?>
								<?php while( have_rows('repeater_social', 'options') ): the_row(); ?>
									<a href="<?php the_sub_field('repeater_social_link', 'options');?>" class="dropdown-social__item footer-social__item fade-up">
										<img src="<?php the_sub_field('repeater_social_icon', 'options');?>" alt="instagram" class="dropdown-social__item-image">
									</a>
								<?php endwhile; ?>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="footer-menu">
					<div class="footer-menu__wrap">
						<h4 class="footer-menu__title heading-h5 black fade-up">
							Каталог
						</h4>
						<nav class="footer-nav">
							<a href="#" class="footer-nav__link link black fade-up">
								Шоколад порционный
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Шоколад с полиграфией
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Шоколадные наборы
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Шоколадные наборы
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Сахар
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Леденцы
							</a>
						</nav>
					</div>
					<div class="footer-menu__wrap">
						<h4 class="footer-menu__title heading-h5 black fade-up">
							О нас
						</h4>
						<nav class="footer-nav">
							<a href="#" class="footer-nav__link link black fade-up">
								История бренда
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Блог
							</a>
							<a href="#" class="footer-nav__link link black fade-up">
								Услуги
							</a>
						</nav>
					</div>
					<div class="footer-menu__wrap">
						<h4 class="footer-menu__title heading-h5 black fade-up">
							Документация
						</h4>
						<nav class="footer-nav">
							<a href="/policy/" class="footer-nav__link link black fade-up">
								Политика конфиденциальности
							</a>
							<a href="/privacy/" class="footer-nav__link link black fade-up">
								Согласие на обработку персональных данных
							</a>
							<a href="/cookies/" class="footer-nav__link link black fade-up">
								Согласие на куки
							</a>
							<a href="/rassilkiy/" class="footer-nav__link link black fade-up">
								Согласие на рассылку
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
				<img src="<?php echo get_template_directory_uri(); ?>/assets/icons/footer-logo.svg" alt="footer-logo" class="footer-bottom__image  fade-up">
				<div class="footer-bottom__nav">
					<p class="footer-bottom__text body black fade-up">
						2026 Copyright &copy; Каокакао все права защищены<br>
						<a class="black" href="https//:vbrand.ru">Сайт разработан V-Brand</a>
					</p>
					<p class="footer-bottom__text body black fade-up">
						ООО "Као-Какао"<br>
						ИНН 616110611415<br>
						ОГРНИП 315619600033641
					</p>
					<p class="footer-bottom__text body black fade-up">
						Регистрационный номер 17439/61 от 21.05.2025.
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
