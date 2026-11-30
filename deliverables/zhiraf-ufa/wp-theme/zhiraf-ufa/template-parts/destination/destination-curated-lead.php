<?php
/**
 * Destination landing — compact bottom lead banner.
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
$bg        = function_exists( 'zhiraf_ufa_destination_lead_banner_image' )
	? zhiraf_ufa_destination_lead_banner_image( $dest_slug )
	: array();
$focal     = ! empty( $bg['object_position'] ) ? (string) $bg['object_position'] : 'center 45%';
$shell_style = '--lead-banner-focal: ' . $focal . ';';
$dest_name = ! empty( $dest['name'] ) ? (string) $dest['name'] : $dest_slug;
$heading   = ! empty( $dest['cta_banner_title'] )
	? (string) $dest['cta_banner_title']
	: sprintf(
		/* translators: 1: destination name, 2: departure city in genitive */
		__( 'Подберём тур в %1$s из %2$s под ваш бюджет и даты', 'zhiraf-ufa' ),
		$dest_name,
		$from_city
	);
$cta_message = sprintf(
	/* translators: 1: destination name, 2: departure city in genitive */
	__( 'Заявка с посадочной: направление «%1$s», вылет из %2$s. Связаться по указанному контакту.', 'zhiraf-ufa' ),
	$dest_name,
	$from_city
);
?>
<section class="section dest-landing-cta dest-landing-cta--personal dest-landing-cta--banner" id="dest-lead">
	<div class="container">
		<div class="dest-landing-cta__shell" style="<?php echo esc_attr( $shell_style ); ?>">
			<?php if ( ! empty( $bg['url'] ) ) : ?>
				<img
					class="dest-landing-cta__photo"
					src="<?php echo esc_url( (string) $bg['url'] ); ?>"
					alt=""
					width="<?php echo esc_attr( (string) ( ! empty( $bg['width'] ) ? (int) $bg['width'] : 1920 ) ); ?>"
					height="<?php echo esc_attr( (string) ( ! empty( $bg['height'] ) ? (int) $bg['height'] : 1080 ) ); ?>"
					loading="lazy"
					decoding="async"
				/>
			<?php endif; ?>
			<div class="dest-landing-cta__veil" aria-hidden="true"></div>
			<div class="dest-landing-cta__content dest-landing-cta__content--banner">
				<h2 class="dest-landing-cta__title"><?php echo esc_html( $heading ); ?></h2>
				<?php
				if ( function_exists( 'zhiraf_ufa_render_unified_lead_form' ) ) {
					zhiraf_ufa_render_unified_lead_form(
						array(
							'layout'            => 'banner',
							'form_context'      => 'dest-' . $dest_slug,
							'consent_id'        => 'dest-lead-' . $dest_slug,
							'message'           => $cta_message,
							'tour'              => ! empty( $dest['quiz_prefill'] ) ? (string) $dest['quiz_prefill'] : '',
							'destination'       => $dest_name,
							'destination_slug'  => $dest_slug,
							'lead_tour_attr'    => true,
							'express_pick'      => '',
							'submit_label'      => __( 'Подобрать тур', 'zhiraf-ufa' ),
						)
					);
				}
				?>
			</div>
		</div>
	</div>
</section>