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
 * Max form submissions per IP per hour.
 *
 * @return int
 */
function kaokakao_get_form_rate_limit() {
	return (int) apply_filters( 'kaokakao_form_rate_limit', 5 );
}

/**
 * Email recipient for form submissions.
 *
 * @return string
 */
function kaokakao_get_form_recipient() {
	$recipient = '';

	if ( defined( 'KAOKAKAO_FORM_RECIPIENT' ) && KAOKAKAO_FORM_RECIPIENT ) {
		$recipient = KAOKAKAO_FORM_RECIPIENT;
	} elseif ( kaokakao_acf_available() ) {
		$acf_email = get_field( 'form_recipient_email', 'options' );
		if ( ! empty( $acf_email ) && is_email( $acf_email ) ) {
			$recipient = $acf_email;
		} elseif ( have_rows( 'repeater_email', 'options' ) ) {
			while ( have_rows( 'repeater_email', 'options' ) ) {
				the_row();
				$first_email = get_sub_field( 'repeater_email_link', 'options' );
				if ( ! empty( $first_email ) && is_email( $first_email ) ) {
					$recipient = $first_email;
					break;
				}
			}
		}
	}

	if ( empty( $recipient ) ) {
		$recipient = get_option( 'admin_email' );
	}

	return apply_filters( 'kaokakao_form_recipient', $recipient );
}

/**
 * Human-readable source labels.
 *
 * @param string $source Source key.
 * @return string
 */
function kaokakao_get_form_source_label( $source ) {
	$labels = array(
		'hero'         => __( 'Главная — баннер', 'kaokakao' ),
		'starter-pack' => __( 'Главная — стартовый набор', 'kaokakao' ),
		'cta'          => __( 'Блок «Остались вопросы?»', 'kaokakao' ),
		'contact'      => __( 'Страница контактов', 'kaokakao' ),
		'product'      => __( 'Страница товара', 'kaokakao' ),
	);

	$label = isset( $labels[ $source ] ) ? $labels[ $source ] : $source;

	return apply_filters( 'kaokakao_form_source_label', $label, $source );
}

/**
 * Validate form fields.
 *
 * @param string $name  Name.
 * @param string $phone Phone.
 * @param string $email Email.
 * @param bool   $agree_privacy Privacy consent.
 * @return array
 */
function kaokakao_validate_form_fields( $name, $phone, $email, $agree_privacy ) {
	$errors = array();

	if ( empty( $name ) ) {
		$errors['name'] = __( 'ФИО обязательно для заполнения', 'kaokakao' );
	} elseif ( preg_match( '/[a-zA-Z]/', $name ) ) {
		$errors['name'] = __( 'ФИО не должно содержать латинские буквы', 'kaokakao' );
	} elseif ( ! preg_match( '/^[а-яА-ЯёЁ\s\-]+$/u', $name ) ) {
		$errors['name'] = __( 'Используйте только кириллицу, пробелы и дефисы', 'kaokakao' );
	}

	if ( empty( $phone ) ) {
		$errors['phone'] = __( 'Номер телефона обязателен', 'kaokakao' );
	} elseif ( ! preg_match( '/^\+7 \d{3} \d{3} \d{2}-\d{2}$/', $phone ) ) {
		$errors['phone'] = __( 'Формат: +7 800 555 35-55', 'kaokakao' );
	}

	if ( empty( $email ) || ! is_email( $email ) ) {
		$errors['email'] = __( 'Введите корректный email', 'kaokakao' );
	}

	if ( ! $agree_privacy ) {
		$errors['agree'] = __( 'Необходимо согласие на обработку персональных данных', 'kaokakao' );
	}

	return apply_filters( 'kaokakao_form_validation_errors', $errors, compact( 'name', 'phone', 'email', 'agree_privacy' ) );
}

/**
 * Check hourly rate limit for form submissions.
 *
 * @return true|WP_Error
 */
function kaokakao_check_form_rate_limit() {
	$ip = kaokakao_get_client_ip();
	if ( empty( $ip ) ) {
		return true;
	}

	$cache_key = 'kaokakao_form_rate_' . md5( $ip );
	$count     = (int) get_transient( $cache_key );
	$limit     = kaokakao_get_form_rate_limit();

	if ( $count >= $limit ) {
		return new WP_Error(
			'rate_limit',
			__( 'Превышен лимит заявок. Попробуйте через час.', 'kaokakao' )
		);
	}

	return true;
}

/**
 * Increment hourly submission counter after successful send.
 */
function kaokakao_increment_form_rate_limit() {
	$ip = kaokakao_get_client_ip();
	if ( empty( $ip ) ) {
		return;
	}

	$cache_key = 'kaokakao_form_rate_' . md5( $ip );
	$count     = (int) get_transient( $cache_key );

	set_transient( $cache_key, $count + 1, HOUR_IN_SECONDS );
}

/**
 * AJAX form submission handler.
 */
function kaokakao_ajax_submit_form() {
	check_ajax_referer( 'kaokakao_form_nonce', 'nonce' );

	if ( ! empty( $_POST['botcheck'] ) ) {
		wp_send_json_error( array( 'message' => __( 'Ошибка отправки.', 'kaokakao' ) ) );
	}

	$name            = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone           = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email           = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$agree_marketing = ! empty( $_POST['agree_marketing'] );
	$agree_privacy   = ! empty( $_POST['agree_privacy'] );
	$form_source     = isset( $_POST['form_source'] ) ? sanitize_key( wp_unslash( $_POST['form_source'] ) ) : '';
	$product_name    = isset( $_POST['product_name'] ) ? sanitize_text_field( wp_unslash( $_POST['product_name'] ) ) : '';
	$message         = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	$errors = kaokakao_validate_form_fields( $name, $phone, $email, $agree_privacy );

	if ( ! empty( $errors ) ) {
		wp_send_json_error( array( 'errors' => $errors ) );
	}

	$rate_check = kaokakao_check_form_rate_limit();
	if ( is_wp_error( $rate_check ) ) {
		wp_send_json_error( array( 'message' => $rate_check->get_error_message() ) );
	}

	$recipient = kaokakao_get_form_recipient();
	$subject   = sprintf(
		/* translators: %s: site name */
		__( 'Заявка с сайта %s', 'kaokakao' ),
		get_bloginfo( 'name' )
	);

	$source_label = kaokakao_get_form_source_label( $form_source );

	$body_lines = array(
		__( 'Новая заявка с сайта', 'kaokakao' ),
		'',
		__( 'ФИО:', 'kaokakao' ) . ' ' . $name,
		__( 'Телефон:', 'kaokakao' ) . ' ' . $phone,
		__( 'Email:', 'kaokakao' ) . ' ' . $email,
		__( 'Источник:', 'kaokakao' ) . ' ' . $source_label,
	);

	if ( $product_name ) {
		$body_lines[] = __( 'Товар:', 'kaokakao' ) . ' ' . $product_name;
	}

	if ( $message ) {
		$body_lines[] = __( 'Сообщение:', 'kaokakao' ) . ' ' . $message;
	}

	$body_lines[] = __( 'Согласие на рассылку:', 'kaokakao' ) . ' ' . ( $agree_marketing ? __( 'Да', 'kaokakao' ) : __( 'Нет', 'kaokakao' ) );
	$body_lines[] = __( 'Согласие на обработку ПД: Да', 'kaokakao' );
	$body_lines[] = '';
	$body_lines[] = __( 'Страница:', 'kaokakao' ) . ' ' . ( isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '' );
	$body_lines[] = __( 'Дата:', 'kaokakao' ) . ' ' . wp_date( 'd.m.Y H:i' );

	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

	if ( is_email( $email ) ) {
		$safe_name = preg_replace( '/[\r\n]/', '', $name );
		$headers[] = 'Reply-To: ' . $safe_name . ' <' . $email . '>';
	}

	$sent = wp_mail( $recipient, $subject, implode( "\n", $body_lines ), $headers );

	if ( ! $sent ) {
		wp_send_json_error( array( 'message' => __( 'Не удалось отправить заявку. Попробуйте позже.', 'kaokakao' ) ) );
	}

	kaokakao_increment_form_rate_limit();

	wp_send_json_success(
		array(
			'message' => __( 'Заявка успешно отправлена! Менеджер свяжется с вами в ближайшее время.', 'kaokakao' ),
		)
	);
}
add_action( 'wp_ajax_kaokakao_submit_form', 'kaokakao_ajax_submit_form' );
add_action( 'wp_ajax_nopriv_kaokakao_submit_form', 'kaokakao_ajax_submit_form' );
