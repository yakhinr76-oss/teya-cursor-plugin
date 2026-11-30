<?php
/**
 * Homepage: real customer reviews (Yandex Maps + Google Maps).
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! function_exists( 'zhiraf_ufa_home_reviews' ) ) {
	return;
}

$reviews    = zhiraf_ufa_home_reviews();
$urls       = zhiraf_ufa_reviews_platform_urls();
$google_agg = function_exists( 'zhiraf_ufa_google_reviews_aggregate' ) ? zhiraf_ufa_google_reviews_aggregate() : null;
$context    = ! empty( $args['context'] ) ? sanitize_key( (string) $args['context'] ) : 'home';

if ( empty( $reviews ) ) {
	return;
}
?>
<section class="section section--home-reviews bg-sand<?php echo 'destination' === $context ? ' section--destination-reviews' : ''; ?>" id="customer-reviews">
	<div class="container">
		<div class="section-head home-reviews__head reveal">
			<h2 class="section-title"><?php esc_html_e( 'Отзывы клиентов', 'zhiraf-ufa' ); ?></h2>
			<p class="home-reviews__lead">
				<?php esc_html_e( 'Реальные отзывы с Яндекс Карт и Google — без редактуры и выдуманных оценок.', 'zhiraf-ufa' ); ?>
			</p>
			<?php if ( $google_agg ) : ?>
				<p class="home-reviews__google-aggregate">
					<span class="home-reviews__google-score">
						<?php
						echo esc_html(
							sprintf(
								/* translators: %s: rating value like 4,7 */
								__( '★ %s', 'zhiraf-ufa' ),
								number_format_i18n( (float) $google_agg['value'], 1 )
							)
						);
						?>
					</span>
					<span class="home-reviews__google-value"><?php echo esc_html( $google_agg['label'] ); ?></span>
				</p>
			<?php endif; ?>
		</div>

		<div class="home-reviews__carousel" data-reviews-carousel>
			<div
				class="home-reviews__viewport"
				tabindex="0"
				aria-roledescription="<?php echo esc_attr__( 'карусель', 'zhiraf-ufa' ); ?>"
				aria-label="<?php echo esc_attr__( 'Отзывы клиентов', 'zhiraf-ufa' ); ?>"
			>
				<div class="home-reviews__track">
			<?php foreach ( $reviews as $index => $review ) : ?>
				<?php
				$preview   = function_exists( 'zhiraf_ufa_review_text_preview' )
					? zhiraf_ufa_review_text_preview( (string) $review['text'] )
					: array(
						'short'     => (string) $review['text'],
						'truncated' => false,
					);
				$review_id = 'home-review-' . (int) $index;
				?>
				<article class="home-reviews__card reveal">
					<header class="home-reviews__card-head">
						<h3 class="home-reviews__author"><?php echo esc_html( $review['author'] ); ?></h3>
						<div class="home-reviews__meta">
							<span class="home-reviews__stars" aria-label="<?php echo esc_attr( sprintf( /* translators: %d star rating */ __( 'Оценка %d из 5', 'zhiraf-ufa' ), (int) $review['rating'] ) ); ?>">
								<?php echo esc_html( zhiraf_ufa_review_stars_text( (int) $review['rating'] ) ); ?>
							</span>
							<time class="home-reviews__date"><?php echo esc_html( $review['date'] ); ?></time>
						</div>
					</header>

					<figure class="home-reviews__shot">
						<?php
						zhiraf_ufa_img(
							$review['image'],
							sprintf(
								/* translators: %s: review author name */
								__( 'Скриншот отзыва: %s', 'zhiraf-ufa' ),
								$review['author']
							),
							'home-reviews__shot-img',
							true,
							false
						);
						?>
					</figure>

					<div class="home-reviews__clamp">
						<?php if ( ! empty( $preview['truncated'] ) ) : ?>
							<input class="home-reviews__expand" type="checkbox" id="<?php echo esc_attr( $review_id ); ?>" />
						<?php endif; ?>
						<blockquote class="home-reviews__quote">
							<p>
								<span class="home-reviews__text-short"><?php echo esc_html( (string) $preview['short'] ); ?><?php echo ! empty( $preview['truncated'] ) ? '…' : ''; ?></span>
								<?php if ( ! empty( $preview['truncated'] ) ) : ?>
									<span class="home-reviews__text-full"><?php echo esc_html( (string) $review['text'] ); ?></span>
								<?php endif; ?>
							</p>
						</blockquote>
						<?php if ( ! empty( $preview['truncated'] ) ) : ?>
							<label class="home-reviews__more" for="<?php echo esc_attr( $review_id ); ?>">
								<span class="home-reviews__more-open"><?php esc_html_e( 'Читать полностью', 'zhiraf-ufa' ); ?></span>
								<span class="home-reviews__more-close"><?php esc_html_e( 'Свернуть', 'zhiraf-ufa' ); ?></span>
							</label>
						<?php endif; ?>
					</div>

					<p class="home-reviews__source">
						<a href="<?php echo esc_url( $review['source_url'] ); ?>" target="_blank" rel="noopener noreferrer" data-track="review_<?php echo esc_attr( $review['source'] ); ?>">
							<?php echo esc_html( $review['source_label'] ); ?>
						</a>
					</p>
				</article>
			<?php endforeach; ?>
				</div>
			</div>
			<div class="home-reviews__controls">
				<button type="button" class="home-reviews__arrow home-reviews__arrow--prev" data-reviews-prev aria-label="<?php echo esc_attr__( 'Предыдущие отзывы', 'zhiraf-ufa' ); ?>">
					<?php echo zhiraf_ufa_lucide_icon( 'chevron-left', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<div class="home-reviews__dots" data-reviews-dots></div>
				<button type="button" class="home-reviews__arrow home-reviews__arrow--next" data-reviews-next aria-label="<?php echo esc_attr__( 'Следующие отзывы', 'zhiraf-ufa' ); ?>">
					<?php echo zhiraf_ufa_lucide_icon( 'chevron-right', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</div>

		<div class="home-reviews__actions reveal">
			<a class="btn btn--primary rounded-xl" href="<?php echo esc_url( $urls['yandex'] ); ?>" target="_blank" rel="noopener noreferrer" data-track="reviews_yandex_all">
				<?php esc_html_e( 'Все отзывы на Яндекс Картах', 'zhiraf-ufa' ); ?>
			</a>
			<a class="btn btn--outline rounded-xl" href="<?php echo esc_url( $urls['google'] ); ?>" target="_blank" rel="noopener noreferrer" data-track="reviews_google_all">
				<?php esc_html_e( 'Все отзывы в Google', 'zhiraf-ufa' ); ?>
			</a>
		</div>
	</div>
</section>