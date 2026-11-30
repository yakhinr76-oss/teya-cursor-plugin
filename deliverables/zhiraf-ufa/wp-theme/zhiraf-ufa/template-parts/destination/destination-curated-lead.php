<?php
/**
 * Curated destination — bottom lead form (phone + messenger) on a calm shell.
 *
 * @package Zhiraf_Ufa
 * @var array $args { dest: array, dest_slug: string }.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dest      = isset( $args['dest'] ) && is_array( $args['dest'] ) ? $args['dest'] : array();
$dest_slug = ! empty( $args['dest_slug'] ) ? sanitize_key( (string) $args['dest_slug'] ) : '';
if ( '' === $dest_slug || empty( $dest ) ) {
	return;
}

$from_city = function_exists( 'zhiraf_ufa_destination_departure_genitive' )
	? zhiraf_ufa_destination_departure_genitive( $dest )
	: 'Уфы';
$bg        = function_exists( 'zhiraf_ufa_lead_atmosphere_image' ) ? zhiraf_ufa_lead_atmosphere_image() : array();
?>
<section class="section dest-landing-cta dest-landing-cta--personal" id="dest-lead">
	<div class="container container--narrow">
		<div class="dest-landing-cta__shell">
			<?php if ( ! empty( $bg['url'] ) ) : ?>
				<img
					class="dest-landing-cta__photo"
					src="<?php echo esc_url( (string) $bg['url'] ); ?>"
					alt=""
					width="<?php echo esc_attr( (string) ( ! empty( $bg['width'] ) ? (int) $bg['width'] : 1600 ) ); ?>"
					height="<?php echo esc_attr( (string) ( ! empty( $bg['height'] ) ? (int) $bg['height'] : 900 ) ); ?>"
					loading="lazy"
					decoding="async"
				/>
			<?php endif; ?>
			<div class="dest-landing-cta__veil" aria-hidden="true"></div>
			<div class="dest-landing-cta__content">
				<h2><?php esc_html_e( 'Нужно обсудить поездку?', 'zhiraf-ufa' ); ?></h2>
				<p class="dest-landing-cta__lead">
					<?php
					$cta_lead = ! empty( $dest['cta_lead'] ) ? $dest['cta_lead'] : __( 'Оставьте контакты — перезвоним в рабочее время и предложим 2–4 варианта под ваш бюджет.', 'zhiraf-ufa' );
					echo esc_html( $cta_lead );
					?>
				</p>
				<?php
				$dest_name_cta = ! empty( $dest['name'] ) ? (string) $dest['name'] : $dest_slug;
				$cta_message   = sprintf(
					/* translators: 1: destination name, 2: departure city in genitive */
					__( 'Здравствуйте! Помогите выбрать отель по направлению «%1$s» — вылет из %2$s, даты и состав в сообщении.', 'zhiraf-ufa' ),
					$dest_name_cta,
					$from_city
				);
				?>
				<div class="unified-lead-form-panel">
					<?php
					if ( function_exists( 'zhiraf_ufa_render_unified_lead_form' ) ) {
						zhiraf_ufa_render_unified_lead_form(
							array(
								'form_context'        => 'dest-' . $dest_slug,
								'consent_id'          => 'dest-lead-' . $dest_slug,
								'messenger_variant'   => 'quiz',
								'message'             => $cta_message,
								'message_placeholder' => ! empty( $dest['cta_message_placeholder'] ) ? (string) $dest['cta_message_placeholder'] : __( 'Даты, состав, бюджет', 'zhiraf-ufa' ),
								'tour'                => ! empty( $dest['quiz_prefill'] ) ? (string) $dest['quiz_prefill'] : '',
								'destination'         => $dest_name_cta,
								'destination_slug'    => $dest_slug,
								'lead_tour_attr'      => true,
								'express_pick'        => '',
								'show_expert'         => true,
								'departure_from'      => $from_city,
							)
						);
					}
					?>
				</div>
				<p class="dest-landing-cta__alt">
					<button type="button" class="btn btn--outline btn--sm" data-quiz-open data-quiz-prefill="<?php echo esc_attr( $dest['quiz_prefill'] ?? '' ); ?>">
						<?php esc_html_e( 'Или пройти квиз', 'zhiraf-ufa' ); ?></button>
				</p>
				<p class="dest-landing-cta__meta">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На главную', 'zhiraf-ufa' ); ?></a>
					<span aria-hidden="true"> · </span>
					<a href="<?php echo esc_url( home_url( '/kontakty/' ) ); ?>"><?php esc_html_e( 'Контакты', 'zhiraf-ufa' ); ?></a>
					<span aria-hidden="true"> · </span>
					<a href="tel:+79018105018" data-track="phone"><?php esc_html_e( '+7 901 810-50-18', 'zhiraf-ufa' ); ?></a>
				</p>
			</div>
		</div>
	</div>
</section>
