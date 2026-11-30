<?php
/**
 * Visible GEO answer block (question H2 + body) in a sand shell.
 *
 * @package Zhiraf_Ufa
 * @var array $args { geo_answer: string }
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$geo_answer = isset( $args['geo_answer'] ) ? trim( (string) $args['geo_answer'] ) : '';
if ( '' === $geo_answer || ! function_exists( 'zhiraf_ufa_geo_answer_parts' ) ) {
	return;
}

$parts = zhiraf_ufa_geo_answer_parts( $geo_answer );
if ( '' === $parts['body'] && '' === $parts['title'] ) {
	return;
}
?>
<section class="section geo-answer-block">
	<div class="container container--narrow">
		<div class="geo-answer-block__shell">
			<svg class="geo-answer-block__route" viewBox="0 0 400 160" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
				<path d="M16 128C92 18 214 22 360 74" stroke="#1C1917" stroke-width="3" stroke-linecap="round"/>
				<path d="M346 64L374 76L346 88L354 76L346 64Z" fill="#1C1917"/>
			</svg>
			<?php if ( ! empty( $parts['title'] ) ) : ?>
				<h2 class="section-title geo-answer-block__title"><?php echo esc_html( $parts['title'] ); ?></h2>
			<?php endif; ?>
			<?php if ( '' !== $parts['body'] ) : ?>
				<div class="geo-answer-block__plate">
					<p class="geo-answer-block__text"><?php echo esc_html( $parts['body'] ); ?></p>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
