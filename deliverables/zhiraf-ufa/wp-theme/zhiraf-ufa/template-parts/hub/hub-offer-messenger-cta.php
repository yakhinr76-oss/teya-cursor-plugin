<?php
/**
 * Hub / destination — messenger picker + deep link (no form fields).
 *
 * @package Zhiraf_Ufa
 * @var array $args {
 *   @type string               $lead             One-line explainer.
 *   @type string               $messenger_label  Picker legend.
 *   @type array<string,string> $messenger_urls   whatsapp|telegram|max URLs.
 *   @type string               $messenger_prefill Plain text for clipboard.
 *   @type bool                 $compact          Tighter spacing.
 *   @type string               $extra_class
 * }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$lead              = ! empty( $args['lead'] ) ? (string) $args['lead'] : '';
$messenger_label   = ! empty( $args['messenger_label'] ) ? (string) $args['messenger_label'] : __( 'Куда написать:', 'zhiraf-ufa' );
$messenger_urls    = ! empty( $args['messenger_urls'] ) && is_array( $args['messenger_urls'] ) ? $args['messenger_urls'] : array();
$messenger_prefill = isset( $args['messenger_prefill'] ) ? (string) $args['messenger_prefill'] : '';
$compact           = ! empty( $args['compact'] );
$extra_class       = ! empty( $args['extra_class'] ) ? (string) $args['extra_class'] : '';
$default_href      = ! empty( $messenger_urls['whatsapp'] ) ? (string) $messenger_urls['whatsapp'] : '';
$wrap_class        = trim(
	'hub-offer-messenger-cta'
	. ( $compact ? ' hub-offer-messenger-cta--compact' : '' )
	. ( '' !== $extra_class ? ' ' . $extra_class : '' )
);
$btn_class         = $compact ? 'btn btn--primary btn--block rounded-xl hub-offer-messenger-cta__go' : 'btn btn--primary btn--lg btn--block rounded-xl hub-offer-messenger-cta__go';
?>
<div
	class="<?php echo esc_attr( $wrap_class ); ?>"
	data-hub-messenger-cta
	data-messenger-prefill="<?php echo esc_attr( $messenger_prefill ); ?>"
	data-messenger-urls="<?php echo esc_attr( wp_json_encode( $messenger_urls, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) ); ?>"
>
	<?php if ( '' !== $lead ) : ?>
		<p class="hub-offer-messenger-cta__lead"><?php echo esc_html( $lead ); ?></p>
	<?php endif; ?>

	<?php
	if ( function_exists( 'zhiraf_ufa_render_messenger_picker' ) ) {
		zhiraf_ufa_render_messenger_picker(
			array(
				'name'    => 'hub_messenger',
				'default' => 'WhatsApp',
				'label'   => $messenger_label,
			)
		);
	}
	?>

	<a
		class="<?php echo esc_attr( $btn_class ); ?>"
		data-hub-messenger-go
		href="<?php echo esc_url( $default_href ); ?>"
		target="_blank"
		rel="noopener noreferrer"
		data-track="messenger"
	>
		<?php esc_html_e( 'Написать в WhatsApp →', 'zhiraf-ufa' ); ?>
	</a>
	<p class="hub-offer-messenger-cta__toast" data-hub-messenger-toast role="status" aria-live="polite"></p>
</div>