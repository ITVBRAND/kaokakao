<?php
/**
 * Global modal contact form
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$privacy_url   = home_url( '/privacy/' );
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
?>
<div class="form-modal" id="global-form-modal" aria-hidden="true">
	<div class="form-modal__overlay" data-form-close></div>
	<div class="form-modal__dialog" role="dialog" aria-modal="true" aria-labelledby="form-modal-title">
		<button type="button" class="form-modal__close" data-form-close aria-label="<?php esc_attr_e( 'Закрыть', 'kaokakao' ); ?>">
			<img src="<?php echo kaokakao_asset_url( '/assets/icons/close.svg' ); ?>" alt="" width="24" height="24">
		</button>

		<h2 class="form-modal__title heading-h5 black" id="form-modal-title" data-form-title-default>
			<?php esc_html_e( 'Оставить заявку', 'kaokakao' ); ?>
		</h2>

		<form class="global-form form-modal__form" id="global-contact-form" data-kaokakao-form novalidate>
			<div class="form-modal__field global-form__item">
				<label class="form-modal__label body black" for="global-form-name"><?php esc_html_e( 'ФИО', 'kaokakao' ); ?></label>
				<input
					class="global-form__input form-modal__input body black"
					type="text"
					id="global-form-name"
					name="name"
					autocomplete="name"
					placeholder="<?php esc_attr_e( 'Виктория', 'kaokakao' ); ?>"
				>
				<span class="error-name error-input caption-small"></span>
			</div>

			<div class="form-modal__field global-form__item">
				<label class="form-modal__label body black" for="global-form-phone"><?php esc_html_e( 'Телефон', 'kaokakao' ); ?></label>
				<input
					class="global-form__input form-modal__input body black"
					type="tel"
					id="global-form-phone"
					name="phone"
					autocomplete="tel"
					placeholder="+7 928 147 28-10"
				>
				<span class="error-phone error-input caption-small"></span>
			</div>

			<div class="form-modal__field global-form__item">
				<label class="form-modal__label body black" for="global-form-email"><?php esc_html_e( 'E-mail', 'kaokakao' ); ?></label>
				<input
					class="global-form__input form-modal__input body black"
					type="email"
					id="global-form-email"
					name="email"
					autocomplete="email"
					placeholder="example@mail.ru"
				>
				<span class="error-email error-input caption-small"></span>
			</div>

			<div class="form-modal__checkboxes">
				<div class="form-modal__field global-form__item">
					<label class="global-form__label form-modal__checkbox-label body black">
						<input class="global-form__checkbox form-modal__checkbox" type="checkbox" name="agree_marketing" value="1">
						<span class="form-modal__checkbox-text">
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

				<div class="form-modal__field global-form__item">
					<label class="global-form__label form-modal__checkbox-label body black">
						<input class="global-form__checkbox form-modal__checkbox" type="checkbox" name="agree_privacy" value="1">
						<span class="form-modal__checkbox-text">
							<?php
							printf(
								wp_kses(
									__( 'С <a href="%s" class="privacy-link black" target="_blank" rel="noopener noreferrer">политикой обработки персональных данных</a> ознакомлен и согласен', 'kaokakao' ),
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

			<input type="hidden" name="form_source" value="">
			<input type="hidden" name="product_name" value="">
			<input type="hidden" name="botcheck" value="">

			<div class="form-modal__message" data-form-message hidden></div>

			<button type="submit" class="btn button terkot-button form-modal__submit" data-form-submit>
				<?php esc_html_e( 'Подтвердить', 'kaokakao' ); ?>
			</button>
		</form>
	</div>
</div>
