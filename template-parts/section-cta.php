<?php
/**
 * Cta section
 *
 * @package kaokakao
 */

$layout = isset( $args['layout'] ) ? $args['layout'] : 'inline';
$policy_url = home_url( '/policy/' );
?>

<section class="section cta-section">
    <div class="cta-wrap">
        <iframe
            class="cta-map"
            src="https://yandex.ru/map-widget/v1/?ll=39.737184%2C47.241371&mode=search&oid=1314610946&ol=biz&z=16"
            allowfullscreen="true"
            title="<?php esc_attr_e( 'Карта', 'kaokakao' ); ?>"
        ></iframe>
        <div class="cta-content">
            <article class="cta-article">
                <h2 class="cta-title heading-h3 white fade-up">
                    Остались вопросы?
                </h2>
                <p class="body cta-text white">
                    Если у вас остались вопросы, оставьте заявку и менеджер свяжется с вам в течение 15 минут.
                </p>
            </article>

            <?php if ( 'inline' === $layout ) : ?>
            <form class="global-form cta-form" data-kaokakao-form novalidate>
                <div class="global-form__item cta-form__item">
                    <input class="global-form__input cta-form__input body gray" type="text" name="name" placeholder="Ваше имя" autocomplete="name">
                    <span class="error-name error-input caption-small"></span>
                </div>
                <div class="global-form__item cta-form__item">
                    <input class="global-form__input cta-form__input body gray" type="email" name="email" placeholder="nickname@mail.ru" autocomplete="email">
                    <span class="error-email error-input caption-small"></span>
                </div>
                <div class="global-form__item cta-form__item">
                    <input class="global-form__input cta-form__input body gray" type="tel" name="phone" placeholder="+7 (800) 555 35-55" autocomplete="tel">
                    <span class="error-phone error-input caption-small"></span>
                </div>
                <div class="global-form__item cta-form__item">
                    <label class="global-form__label cta-form__label subtitle white">
                        <input class="global-form__checkbox cta-form__checkbox" type="checkbox" name="agree_marketing" value="1">
                        Согласен на получение информационных и рекламных материалов
                    </label>
                </div>
                <div class="global-form__item cta-form__item">
                    <label class="global-form__label cta-form__label subtitle white">
                        <input class="global-form__checkbox cta-form__checkbox" type="checkbox" name="agree_privacy" value="1">
                        С <a href="<?php echo esc_url( $policy_url ); ?>" class="privacy-link white" target="_blank" rel="noopener noreferrer">политикой обработки персональных данных</a> ознакомлен и согласен
                    </label>
                    <span class="error-agree error-input caption-small"></span>
                </div>
                <input type="hidden" name="form_source" value="cta">
                <input type="hidden" name="product_name" value="">
                <input type="hidden" name="botcheck" value="">
                <div class="cta-form__message" data-form-message hidden></div>
                <button type="submit" class="btn button green-button cta-form__btn" data-form-submit>Отправить</button>
            </form>
            <?php else : ?>
            <button
                type="button"
                class="btn button green-button cta-form__btn js-open-form"
                data-form-source="cta"
                data-form-title="Оставить заявку"
            >
                Оставить заявку
            </button>
            <?php endif; ?>
        </div>
    </div>
</section>
