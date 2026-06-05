<?php
/**
 * Global contact form: SMTP and AJAX handler
 *
 * SMTP constants (add to wp-config.php):
 * define( 'KAOKAKAO_SMTP_HOST', 'smtp.example.com' );
 * define( 'KAOKAKAO_SMTP_PORT', 587 );
 * define( 'KAOKAKAO_SMTP_USER', 'user@example.com' );
 * define( 'KAOKAKAO_SMTP_PASS', 'password' );
 * define( 'KAOKAKAO_SMTP_SECURE', 'tls' ); // tls or ssl
 * define( 'KAOKAKAO_SMTP_FROM', 'noreply@example.com' );
 * define( 'KAOKAKAO_SMTP_FROM_NAME', 'Каокакао' );
 * define( 'KAOKAKAO_FORM_RECIPIENT', 'manager@example.com' );
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure PHPMailer for SMTP when constants are defined.
 *
 * @param PHPMailer $phpmailer PHPMailer instance.
 */
function kaokakao_configure_smtp( $phpmailer ) {
	if ( ! defined( 'KAOKAKAO_SMTP_HOST' ) || ! KAOKAKAO_SMTP_HOST ) {
		return;
	}

	$phpmailer->isSMTP();
	$phpmailer->Host       = KAOKAKAO_SMTP_HOST;
	$phpmailer->SMTPAuth   = true;
	$phpmailer->Port       = defined( 'KAOKAKAO_SMTP_PORT' ) ? (int) KAOKAKAO_SMTP_PORT : 587;
	$phpmailer->Username   = defined( 'KAOKAKAO_SMTP_USER' ) ? KAOKAKAO_SMTP_USER : '';
	$phpmailer->Password   = defined( 'KAOKAKAO_SMTP_PASS' ) ? KAOKAKAO_SMTP_PASS : '';
	$phpmailer->SMTPSecure = defined( 'KAOKAKAO_SMTP_SECURE' ) ? KAOKAKAO_SMTP_SECURE : 'tls';

	$from_email = defined( 'KAOKAKAO_SMTP_FROM' ) ? KAOKAKAO_SMTP_FROM : ( defined( 'KAOKAKAO_SMTP_USER' ) ? KAOKAKAO_SMTP_USER : '' );
	$from_name  = defined( 'KAOKAKAO_SMTP_FROM_NAME' ) ? KAOKAKAO_SMTP_FROM_NAME : get_bloginfo( 'name' );

	if ( $from_email ) {
		$phpmailer->From     = $from_email;
		$phpmailer->FromName = $from_name;
	}
}
add_action( 'phpmailer_init', 'kaokakao_configure_smtp' );

/**
 * Email recipient for form submissions.
 *
 * @return string
 */
function kaokakao_get_form_recipient() {
	if ( defined( 'KAOKAKAO_FORM_RECIPIENT' ) && KAOKAKAO_FORM_RECIPIENT ) {
		return KAOKAKAO_FORM_RECIPIENT;
	}

	if ( function_exists( 'get_field' ) ) {
		$acf_email = get_field( 'form_recipient_email', 'options' );
		if ( ! empty( $acf_email ) && is_email( $acf_email ) ) {
			return $acf_email;
		}

		if ( have_rows( 'repeater_email', 'options' ) ) {
			while ( have_rows( 'repeater_email', 'options' ) ) {
				the_row();
				$first_email = get_sub_field( 'repeater_email_link', 'options' );
				if ( ! empty( $first_email ) && is_email( $first_email ) ) {
					return $first_email;
				}
			}
		}
	}

	return get_option( 'admin_email' );
}

/**
 * Human-readable source labels.
 *
 * @param string $source Source key.
 * @return string
 */
function kaokakao_get_form_source_label( $source ) {
	$labels = array(
		'hero'         => 'Главная — баннер',
		'starter-pack' => 'Главная — стартовый набор',
		'cta'          => 'Блок «Остались вопросы?»',
		'product'      => 'Страница товара',
	);

	return isset( $labels[ $source ] ) ? $labels[ $source ] : $source;
}

/**
 * AJAX form submission handler.
 */
function kaokakao_ajax_submit_form() {
	check_ajax_referer( 'kaokakao_form_nonce', 'nonce' );

	if ( ! empty( $_POST['botcheck'] ) ) {
		wp_send_json_error( array( 'message' => 'Ошибка отправки.' ) );
	}

	$name            = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone           = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$agree_marketing = ! empty( $_POST['agree_marketing'] );
	$agree_privacy   = ! empty( $_POST['agree_privacy'] );
	$form_source     = isset( $_POST['form_source'] ) ? sanitize_key( wp_unslash( $_POST['form_source'] ) ) : '';
	$product_name    = isset( $_POST['product_name'] ) ? sanitize_text_field( wp_unslash( $_POST['product_name'] ) ) : '';

	$errors = array();

	if ( empty( $name ) ) {
		$errors['name'] = 'ФИО обязательно для заполнения';
	} elseif ( preg_match( '/[a-zA-Z]/', $name ) ) {
		$errors['name'] = 'ФИО не должно содержать латинские буквы';
	} elseif ( ! preg_match( '/^[а-яА-ЯёЁ\s\-]+$/u', $name ) ) {
		$errors['name'] = 'Используйте только кириллицу, пробелы и дефисы';
	}

	if ( empty( $phone ) ) {
		$errors['phone'] = 'Номер телефона обязателен';
	} elseif ( ! preg_match( '/^\+7 \d{3} \d{3} \d{2}-\d{2}$/', $phone ) ) {
		$errors['phone'] = 'Формат: +7 800 555 35-55';
	}

	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['email'] = 'Введите корректный email';
	}

	if ( ! $agree_privacy ) {
		$errors['agree'] = 'Необходимо согласие на обработку персональных данных';
	}

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array( 'errors' => $errors ) );
	}

	$recipient = kaokakao_get_form_recipient();
	$subject   = sprintf( 'Заявка с сайта %s', get_bloginfo( 'name' ) );

	$source_label = kaokakao_get_form_source_label( $form_source );

	$body_lines = array(
		'Новая заявка с сайта',
		'',
		'ФИО: ' . $name,
		'Телефон: ' . $phone,
		'Email: ' . $email,
		'Источник: ' . $source_label,
	);

	if ( $product_name ) {
		$body_lines[] = 'Товар: ' . $product_name;
	}

	$body_lines[] = 'Согласие на рассылку: ' . ( $agree_marketing ? 'Да' : 'Нет' );
	$body_lines[] = 'Согласие на обработку ПД: Да';
	$body_lines[] = '';
	$body_lines[] = 'Страница: ' . ( isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '' );
	$body_lines[] = 'Дата: ' . wp_date( 'd.m.Y H:i' );

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	if ( is_email( $email ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
	}

	$sent = wp_mail( $recipient, $subject, implode( "\n", $body_lines ), $headers );

	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => 'Не удалось отправить заявку. Попробуйте позже.' ) );
	}

	wp_send_json_success( array( 'message' => 'Заявка успешно отправлена! Менеджер свяжется с вами в ближайшее время.' ) );
}
add_action( 'wp_ajax_kaokakao_submit_form', 'kaokakao_ajax_submit_form' );
add_action( 'wp_ajax_nopriv_kaokakao_submit_form', 'kaokakao_ajax_submit_form' );
