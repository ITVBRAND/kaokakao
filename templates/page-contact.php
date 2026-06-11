<?php
    /**
     * Template Name: "Шаблон Контакты"
     * Description: Шаблон для пользовательской страницы
     *
     * @package kaokakao
     */

    $policy_url    = home_url( '/policy/' );
    $marketing_url = home_url( '/rassilkiy/' );

    $allowed_form_link = array(
        'a' => array(
            'href'   => array(),
            'class'  => array(),
            'target' => array(),
            'rel'    => array(),
        ),
    );

    $contact_cards = array();

    if ( kaokakao_acf_available() && have_rows( 'repeater_email', 'options' ) ) {
        while ( have_rows( 'repeater_email', 'options' ) ) {
            the_row();
            $email = get_sub_field( 'repeater_email_link', 'options' );
            if ( empty( $email ) ) {
                continue;
            }
            $contact_cards[] = array(
                'type'  => 'email',
                'value' => $email,
                'copy'  => $email,
                'href'  => 'mailto:' . antispambot( $email ),
            );
        }
    }

    if ( kaokakao_acf_available() && have_rows( 'repeater_tel', 'options' ) ) {
        while ( have_rows( 'repeater_tel', 'options' ) ) {
            the_row();
            $phone_raw = get_sub_field( 'repeater_tel_phone' );
            if ( empty( $phone_raw ) ) {
                continue;
            }
            $phone_tel = preg_replace( '/[^\d+]/', '', (string) $phone_raw );
            $contact_cards[] = array(
                'type'  => 'phone',
                'value' => $phone_raw,
                'copy'  => $phone_raw,
                'href'  => 'tel:' . $phone_tel,
            );
        }
    }

    if ( kaokakao_acf_available() && have_rows( 'repeater_social', 'options' ) ) {
        while ( have_rows( 'repeater_social', 'options' ) ) {
            the_row();
            $social_link = get_sub_field( 'repeater_social_link', 'options' );
            $social_icon = get_sub_field( 'repeater_social_icon', 'options' );
            if ( empty( $social_link ) ) {
                continue;
            }
            $social_url  = is_array( $social_link ) ? ( $social_link['url'] ?? '' ) : $social_link;
            $social_text = is_array( $social_link ) && ! empty( $social_link['title'] ) ? $social_link['title'] : wp_parse_url( $social_url, PHP_URL_HOST );
            if ( empty( $social_text ) ) {
                $social_text = __( 'Соцсеть', 'kaokakao' );
            }
		$contact_cards[] = array(
			'type'  => 'social',
			'value' => $social_text,
			'href'  => $social_url,
			'copy'  => $social_url,
			'icon'  => is_array( $social_icon ) ? ( $social_icon['url'] ?? '' ) : $social_icon,
		);
        }
    }

    if ( kaokakao_acf_available() && have_rows( 'group_adress', 'options' ) ) {
        while ( have_rows( 'group_adress', 'options' ) ) {
            the_row();
            $address_title = get_sub_field( 'group_adress_title', 'options' );
            $address_link  = get_sub_field( 'group_adress_link', 'options' );
            if ( empty( $address_title ) ) {
                continue;
            }
            $address_url = is_array( $address_link ) ? ( $address_link['url'] ?? '' ) : $address_link;
            $contact_cards[] = array(
                'type'  => 'address',
                'value' => $address_title,
                'href'  => $address_url,
            );
        }
    }

    $map_src = 'https://yandex.ru/map-widget/v1/?ll=39.737184%2C47.241371&mode=search&oid=1314610946&ol=biz&z=16';

    if ( kaokakao_acf_available() && have_rows( 'group_adress', 'options' ) ) {
        while ( have_rows( 'group_adress', 'options' ) ) {
            the_row();
            $map_link = get_sub_field( 'group_adress_link', 'options' );
            $map_url  = is_array( $map_link ) ? ( $map_link['url'] ?? '' ) : $map_link;
            if ( ! empty( $map_url ) && false !== strpos( $map_url, 'map-widget' ) ) {
                $map_src = $map_url;
                break;
            }
        }
    }
?>
<?php get_header(); ?>

<main class="contact">
	<div class="container">
		<section class="contact-section">
			<h1 class="contact-title heading-h2 black fade-up">
				<?php the_title(); ?>
			</h1>

			<div class="contact-grid">
				<?php if ( ! empty( $contact_cards ) ) : ?>
					<div class="contact-cards fade-up">
						<?php foreach ( $contact_cards as $card ) : ?>
							<article class="contact-card">
								<div class="contact-card__head">
									<div class="contact-card__icon contact-card__icon--<?php echo esc_attr( $card['type'] ); ?>">
										<?php if ( 'social' === $card['type'] && ! empty( $card['icon'] ) ) : ?>
											<img src="<?php echo esc_url( $card['icon'] ); ?>" alt="" class="contact-card__icon-image" width="20" height="20">
										<?php elseif ( 'phone' === $card['type'] ) : ?>
											<img src="<?php echo kaokakao_asset_url( '/assets/icons/phone.svg' ); ?>" alt="" class="contact-card__icon-image" width="20" height="20">
										<?php endif; ?>
									</div>

									<?php if ( ! empty( $card['copy'] ) ) : ?>
										<button
											type="button"
											class="contact-card__action contact-card__action--copy"
											data-copy="<?php echo esc_attr( $card['copy'] ); ?>"
											aria-label="<?php esc_attr_e( 'Скопировать', 'kaokakao' ); ?>"
										>
											<svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
												<rect x="5" y="5" width="9" height="9" rx="1.5" stroke="currentColor" stroke-width="1.2"/>
												<path d="M4 11H3.5C2.67 11 2 10.33 2 9.5V3.5C2 2.67 2.67 2 3.5 2H9.5C10.33 2 11 2.67 11 3.5V4" stroke="currentColor" stroke-width="1.2"/>
											</svg>
										</button>
									<?php endif; ?>
								</div>

								<?php if ( ! empty( $card['href'] ) && empty( $card['copy'] ) ) : ?>
									<a href="<?php echo esc_url( $card['href'] ); ?>" class="contact-card__value body black" target="_blank" rel="noopener noreferrer">
										<?php echo esc_html( $card['value'] ); ?>
									</a>
								<?php elseif ( ! empty( $card['href'] ) ) : ?>
									<a href="<?php echo esc_url( $card['href'] ); ?>" class="contact-card__value body black">
										<?php echo esc_html( $card['value'] ); ?>
									</a>
								<?php else : ?>
									<p class="contact-card__value body black">
										<?php echo esc_html( $card['value'] ); ?>
									</p>
								<?php endif; ?>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="contact-form-wrap fade-up">
					<form class="global-form contact-form" data-kaokakao-form novalidate>
						<div class="contact-form__field global-form__item">
							<label class="contact-form__label body gray" for="contact-form-name">
								<?php esc_html_e( 'Ваше имя', 'kaokakao' ); ?>
							</label>
							<input
								class="global-form__input contact-form__input body black"
								type="text"
								id="contact-form-name"
								name="name"
								autocomplete="name"
								placeholder="<?php esc_attr_e( 'Иван Иванов', 'kaokakao' ); ?>"
							>
							<span class="error-name error-input caption-small"></span>
						</div>

						<div class="contact-form__field global-form__item">
							<label class="contact-form__label body gray" for="contact-form-phone">
								<?php esc_html_e( 'Ваш телефон', 'kaokakao' ); ?>
							</label>
							<input
								class="global-form__input contact-form__input body black"
								type="tel"
								id="contact-form-phone"
								name="phone"
								autocomplete="tel"
								placeholder="+7 (800) 000-00-00"
							>
							<span class="error-phone error-input caption-small"></span>
						</div>

						<div class="contact-form__field global-form__item">
							<label class="contact-form__label body gray" for="contact-form-email">
								<?php esc_html_e( 'E-mail', 'kaokakao' ); ?>
							</label>
							<input
								class="global-form__input contact-form__input body black"
								type="email"
								id="contact-form-email"
								name="email"
								autocomplete="email"
								placeholder="username@example.ru"
							>
							<span class="error-email error-input caption-small"></span>
						</div>

						<div class="contact-form__field global-form__item">
							<label class="contact-form__label body gray" for="contact-form-message">
								<?php esc_html_e( 'Ваше сообщение', 'kaokakao' ); ?>
							</label>
							<textarea
								class="global-form__input contact-form__textarea body black"
								id="contact-form-message"
								name="message"
								rows="4"
								placeholder="<?php esc_attr_e( 'Введите ваше сообщение', 'kaokakao' ); ?>"
							></textarea>
						</div>

						<div class="contact-form__checkboxes">
							<div class="contact-form__field global-form__item">
								<label class="global-form__label contact-form__checkbox-label body black">
									<input class="global-form__checkbox contact-form__checkbox" type="checkbox" name="agree_marketing" value="1">
									<span class="contact-form__checkbox-text">
										<?php
										printf(
											wp_kses(
												__( 'Согласен на получение <a href="%s" class="privacy-link black" target="_blank" rel="noopener noreferrer">информационных и рекламных материалов</a>', 'kaokakao' ),
												$allowed_form_link
											),
											esc_url( $marketing_url )
										);
										?>
									</span>
								</label>
							</div>

							<div class="contact-form__field global-form__item">
								<label class="global-form__label contact-form__checkbox-label body black">
									<input class="global-form__checkbox contact-form__checkbox" type="checkbox" name="agree_privacy" value="1">
									<span class="contact-form__checkbox-text">
										<?php
										printf(
											wp_kses(
												__( 'Я ознакомлен(а) с <a href="%s" class="privacy-link black" target="_blank" rel="noopener noreferrer">Политикой обработки персональных данных</a> и даю согласие на обработку моих персональных данных', 'kaokakao' ),
												$allowed_form_link
											),
											esc_url( $policy_url )
										);
										?>
									</span>
								</label>
								<span class="error-agree error-input caption-small"></span>
							</div>
						</div>

						<input type="hidden" name="form_source" value="contact">
						<input type="hidden" name="product_name" value="">
						<input type="hidden" name="botcheck" value="">

						<div class="contact-form__message" data-form-message hidden></div>

						<button type="submit" class="btn button terkot-button contact-form__submit" data-form-submit>
							<?php esc_html_e( 'Отправить', 'kaokakao' ); ?>
						</button>
					</form>
				</div>
			</div>
		</section>
        <section class="contact-map-section">
            <iframe
                class="contact-map"
                src="<?php echo esc_url( $map_src ); ?>"
                allowfullscreen="true"
                title="<?php esc_attr_e( 'Карта', 'kaokakao' ); ?>"
            ></iframe>
        </section>
	</div>

	<div class="contact-copy-toast" role="status" aria-live="polite" hidden>
		<?php esc_html_e( 'Скопировано в буфер обмена', 'kaokakao' ); ?>
	</div>
</main>

<?php get_footer(); ?>
