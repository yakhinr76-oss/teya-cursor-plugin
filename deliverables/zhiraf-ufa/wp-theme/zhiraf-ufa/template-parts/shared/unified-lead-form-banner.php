<?php
/**
 * Compact destination banner: one contact field + submit (no messenger / textarea UI).
 *
 * @package Zhiraf_Ufa
 * @var array $args See zhiraf_ufa_render_unified_lead_form().
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$form_context      = ! empty( $args['form_context'] ) ? sanitize_key( (string) $args['form_context'] ) : 'lead';
$consent_id        = ! empty( $args['consent_id'] ) ? sanitize_key( (string) $args['consent_id'] ) : $form_context;
$message           = isset( $args['message'] ) ? (string) $args['message'] : '';
$tour              = isset( $args['tour'] ) ? (string) $args['tour'] : '';
$destination       = isset( $args['destination'] ) ? (string) $args['destination'] : '';
$destination_slug  = isset( $args['destination_slug'] ) ? (string) $args['destination_slug'] : '';
$uon_hotel_id      = isset( $args['uon_hotel_id'] ) ? (string) $args['uon_hotel_id'] : '';
$express_pick      = isset( $args['express_pick'] ) ? (string) $args['express_pick'] : '';
$lead_tour_attr    = ! empty( $args['lead_tour_attr'] );
$submit_label      = ! empty( $args['submit_label'] ) ? (string) $args['submit_label'] : __( 'Подобрать тур', 'zhiraf-ufa' );
$privacy_url       = home_url( '/politika-konfidenczialnosti/' );
$contact_placeholder = ! empty( $args['contact_placeholder'] )
	? (string) $args['contact_placeholder']
	: __( 'Телефон или Telegram', 'zhiraf-ufa' );
?>
<form
	class="zhiraf-form unified-lead-form unified-lead-form--banner"
	data-action="zhiraf_lead"
	data-form-context="<?php echo esc_attr( $form_context ); ?>"
	data-messenger-variant="quiz"
>
	<input type="hidden" name="phone_only" value="1" />
	<input type="hidden" name="contact_channel" value="WhatsApp" />
	<input type="hidden" name="name" value="<?php echo esc_attr( __( 'Гость сайта', 'zhiraf-ufa' ) ); ?>" />
	<input type="hidden" name="consent_pd" value="1" />
	<input type="hidden" name="message" value="<?php echo esc_attr( $message ); ?>" />

	<div class="unified-lead-form__banner-row">
		<label class="unified-lead-form__banner-field">
			<span class="screen-reader-text"><?php esc_html_e( 'Телефон или Telegram', 'zhiraf-ufa' ); ?></span>
			<input
				type="tel"
				name="phone"
				placeholder="<?php echo esc_attr( $contact_placeholder ); ?>"
				required
				class="form-input unified-lead-form__phone unified-lead-form__banner-input"
				autocomplete="tel"
				inputmode="tel"
				data-phone-mask
			/>
		</label>
		<button type="submit" class="btn btn--primary rounded-xl unified-lead-form__banner-submit">
			<?php echo esc_html( $submit_label ); ?>
		</button>
	</div>

	<div class="zhiraf-hp" aria-hidden="true">
		<input type="hidden" name="tour" value="<?php echo esc_attr( $tour ); ?>"<?php echo $lead_tour_attr ? ' data-lead-tour' : ''; ?> />
		<?php if ( '' !== $destination ) : ?>
			<input type="hidden" name="destination" value="<?php echo esc_attr( $destination ); ?>" />
		<?php endif; ?>
		<?php if ( '' !== $destination_slug ) : ?>
			<input type="hidden" name="destination_slug" value="<?php echo esc_attr( $destination_slug ); ?>" />
		<?php endif; ?>
		<input type="hidden" name="uon_hotel_id" value="<?php echo esc_attr( $uon_hotel_id ); ?>" />
		<input type="hidden" name="express_pick" value="<?php echo esc_attr( $express_pick ); ?>" data-lead-express />
		<label class="screen-reader-text"><?php esc_html_e( 'Не заполняйте', 'zhiraf-ufa' ); ?>
			<input type="text" name="zhiraf_hp" value="" tabindex="-1" autocomplete="off" />
		</label>
	</div>

	<p class="unified-lead-form__banner-note" role="note">
		<?php esc_html_e( 'Ответит специалист по направлению за 15 минут', 'zhiraf-ufa' ); ?>
		<span aria-hidden="true"> • </span>
		<?php
		printf(
			wp_kses(
				/* translators: %s: privacy policy URL */
				__( 'Нажимая кнопку, вы соглашаетесь с <a href="%s" target="_blank" rel="noopener noreferrer">политикой конфиденциальности</a>', 'zhiraf-ufa' ),
				array(
					'a' => array(
						'href'   => array(),
						'target' => array(),
						'rel'    => array(),
					),
				)
			),
			esc_url( $privacy_url )
		);
		?>
	</p>

	<p class="form-status unified-lead-form__status" role="status" aria-live="polite"></p>
</form>