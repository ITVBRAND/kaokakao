<?php
/**
 * Slider Sertificate
 *
 * @package kaokakao
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="sert-container">
	<div class="sert-swiper">
		<div class="swiper-wrapper">
			<?php if ( have_rows( 'repeater_sertificate', 'options' ) ) : ?>
				<?php
				while ( have_rows( 'repeater_sertificate', 'options' ) ) :
					the_row();

					$sertificate_img  = get_sub_field( 'sertificate_img' );
					$sertificate_name = get_sub_field( 'sertificate_name' );
					$sertificate_url  = is_array( $sertificate_img ) ? ( $sertificate_img['url'] ?? '' ) : $sertificate_img;

					if ( empty( $sertificate_url ) ) {
						continue;
					}
					?>
					<div class="sert-slide swiper-slide">
						<a
							href="<?php echo esc_url( $sertificate_url ); ?>"
							data-fancybox="sertificate-gallery"
							<?php if ( $sertificate_name ) : ?>
								data-caption="<?php echo esc_attr( $sertificate_name ); ?>"
							<?php endif; ?>
						>
							<img src="<?php echo esc_url( $sertificate_url ); ?>" alt="<?php echo esc_attr( $sertificate_name ); ?>">
						</a>
						<?php if ( $sertificate_name ) : ?>
							<p class="subtitle black"><?php echo esc_html( $sertificate_name ); ?></p>
						<?php endif; ?>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>
		<div class="sert-button-next"></div>
		<div class="sert-button-prev"></div>
	</div>
</div>
