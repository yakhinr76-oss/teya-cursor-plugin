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

if ( empty( $reviews ) ) {
	return;
}
?>
<section class="section section--home-reviews bg-sand" id="customer-reviews">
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

		<div class="home-reviews__grid">
			<?php foreach ( $reviews as $review ) : ?>
				<article class="home-reviews__card reveal">
					<header class="home-reviews__card-head">
						<h3 class="home-reviews__author"><?php echo esc_html( $review['author'] ); ?></h3>
						<div class="home-reviews__meta">
							<span class="home-reviews__stars" aria-label="<?php echo esc_attr( sprintf( /* translators: %d star rating */ __( 'Оценка %d из 5', 'zhiraf-ufa' ), (int) $review['rating'] ) ); ?>">
								<?php echo esc_html( zhiraf_ufa_review_stars_text( (int) $review['rating'] ) ); ?>
							</span>
							<time class="home-reviews__date" datetime=""><?php echo esc_html( $review['date'] ); ?></time>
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

					<blockquote class="home-reviews__quote">
						<p><?php echo esc_html( $review['text'] ); ?></p>
					</blockquote>

					<p class="home-reviews__source">
						<a href="<?php echo esc_url( $review['source_url'] ); ?>" target="_blank" rel="noopener noreferrer" data-track="review_<?php echo esc_attr( $review['source'] ); ?>">
							<?php echo esc_html( $review['source_label'] ); ?>
						</a>
					</p>
				</article>
			<?php endforeach; ?>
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