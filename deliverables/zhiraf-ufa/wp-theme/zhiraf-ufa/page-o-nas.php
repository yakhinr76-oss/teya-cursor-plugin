<?php
/**
 * Template Name: О нас
 * Template Post Type: page
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zh_map_url = zhiraf_ufa_office_map_url();
$zh_wa      = zhiraf_ufa_brand_whatsapp_url();
$zh_wa_dir  = zhiraf_ufa_whatsapp_url_with_text(
	$zh_wa,
	__( 'Здравствуйте! Хочу задать вопрос руководителю турагентства «Жираф».', 'zhiraf-ufa' )
);

get_header();
?>
<main id="primary" class="site-main site-main--about">
	<section class="page-hero page-hero--editorial">
		<div class="container">
			<h1><?php esc_html_e( 'О турфирме «Жираф» — команда, которая превращает отдых в настоящее приключение', 'zhiraf-ufa' ); ?></h1>
			<p class="lead"><?php echo esc_html( zhiraf_ufa_about_page_lead() ); ?></p>
		</div>
	</section>

	<section class="section section--about-trust" aria-label="<?php esc_attr_e( 'Проверяемые факты об агентстве', 'zhiraf-ufa' ); ?>">
		<div class="container">
			<div class="about-trust-metrics about-trust-metrics--duo reveal">
				<?php foreach ( zhiraf_ufa_about_trust_metrics() as $metric ) : ?>
					<div class="about-trust-metric">
						<span class="about-trust-metric__value"><?php echo esc_html( $metric['value'] ); ?></span>
						<span class="about-trust-metric__label"><?php echo esc_html( $metric['label'] ); ?></span>
						<?php if ( ! empty( $metric['detail'] ) ) : ?>
							<p class="about-trust-metric__detail"><?php echo esc_html( $metric['detail'] ); ?></p>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="about-office-gallery reveal">
				<?php foreach ( zhiraf_ufa_about_office_gallery() as $slot ) : ?>
					<?php
					$file              = ! empty( $slot['file'] ) ? (string) $slot['file'] : '';
					$caption           = ! empty( $slot['caption'] ) ? (string) $slot['caption'] : '';
					$placeholder_title = ! empty( $slot['placeholder_title'] ) ? (string) $slot['placeholder_title'] : __( 'Офис турагентства «Жираф» в Уфе', 'zhiraf-ufa' );
					$has_img           = '' !== $file && zhiraf_ufa_theme_image_exists( $file );
					?>
					<figure class="about-office-slot">
						<div class="about-office-slot__media">
							<?php if ( $has_img ) : ?>
								<?php zhiraf_ufa_img( $file, $caption, 'about-office-slot__img', true ); ?>
							<?php else : ?>
								<div class="about-office-slot__placeholder">
									<strong><?php echo esc_html( $placeholder_title ); ?></strong>
									<p><?php echo esc_html( $caption ); ?></p>
									<a class="btn btn--outline btn--sm" href="<?php echo esc_url( $zh_map_url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Маршрут в Яндекс Картах', 'zhiraf-ufa' ); ?></a>
								</div>
							<?php endif; ?>
						</div>
						<?php if ( $has_img && '' !== $caption ) : ?>
							<figcaption class="about-office-slot__caption"><?php echo esc_html( $caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section section--sand">
		<div class="container container--narrow prose about-story-sections reveal">
			<h2><?php esc_html_e( 'Как всё началось', 'zhiraf-ufa' ); ?></h2>
			<p><?php esc_html_e( 'Турфирма «Жираф» открылась в апреле 2011 года благодаря дуэту — Зульфии и Ксении. Они хотели уйти от однообразных массовых путёвок и создать нечто большее: туры с душой, индивидуальный подход, комфорт и эмоции, которые остаются с вами надолго. А в 2014 году идею подхватили Лия, Алина и Рафаэль — для них «Жираф» стал не просто работой, а настоящим семейным бизнесом. Объединив опыт, заботу и любовь к путешествиям, команда превратила турагентство в тёплую и надёжную компанию, где каждый турист — как гость в доме.', 'zhiraf-ufa' ); ?></p>

			<h2><?php esc_html_e( 'Наша миссия', 'zhiraf-ufa' ); ?></h2>
			<p><?php esc_html_e( 'Мы создаём путешествия, которые вдохновляют. Наша миссия — открывать мир по-новому, формировать уникальные маршруты и заботиться о каждом туристе. Мы подбираем туры и путёвки с учётом целей, бюджета и ожиданий. Работая только с проверенными туроператорами, мы обеспечиваем надёжность и удовольствие от каждого этапа поездки.', 'zhiraf-ufa' ); ?></p>

			<h2><?php esc_html_e( 'Наша цель', 'zhiraf-ufa' ); ?></h2>
			<p><?php esc_html_e( 'Внедрять высокий стандарт сервиса в сфере туризма. Мы развиваем устойчивый подход к путешествиям — с заботой об экологии, культуре и людях. Для нас важно, чтобы каждый турист чувствовал себя уверенно и безопасно на отдыхе, независимо от направления.', 'zhiraf-ufa' ); ?></p>
		</div>
	</section>

	<section class="section" id="about-team">
		<div class="container">
			<div class="section-head reveal">
				<h2 class="section-title"><?php esc_html_e( 'Наша команда', 'zhiraf-ufa' ); ?></h2>
				<p class="lead"><?php esc_html_e( 'За турагентством «Жираф» стоит настоящая команда, которая любит своё дело и знает, что делает каждое путешествие особенным.', 'zhiraf-ufa' ); ?></p>
			</div>
			<div class="about-team-grid about-team-grid--quad">
				<?php
				foreach ( zhiraf_ufa_about_page_team_roster() as $member ) {
					get_template_part( 'template-parts/about/team', 'card', array( 'member' => $member ) );
				}
				?>
			</div>
		</div>
	</section>

	<section class="section bg-milky">
		<div class="container container--narrow">
			<div class="section-head reveal">
				<h2 class="section-title"><?php esc_html_e( 'Частые вопросы о работе агентства', 'zhiraf-ufa' ); ?></h2>
			</div>
			<div class="faq-home__list">
				<?php foreach ( zhiraf_ufa_about_faq_items() as $item ) : ?>
					<details class="faq-home__item">
						<summary class="faq-home__question"><?php echo esc_html( $item['q'] ); ?></summary>
						<div class="faq-home__answer">
							<p><?php echo esc_html( $item['a'] ); ?></p>
						</div>
					</details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="section cta-strip">
		<div class="container cta-strip__inner">
			<div class="cta-strip__content">
				<h2><?php esc_html_e( 'Готовы доверить организацию отпуска профессионалам?', 'zhiraf-ufa' ); ?></h2>
				<p><?php esc_html_e( 'Подберём 2–4 проверенных варианта с вылетом из Уфы — или ответим на вопросы лично, в мессенджере или в офисе на Гагарина.', 'zhiraf-ufa' ); ?></p>
			</div>
			<div class="cta-strip__actions cta-strip__actions--about">
				<button type="button" class="btn btn--primary btn--lg" data-quiz-open><?php esc_html_e( 'Подобрать тур', 'zhiraf-ufa' ); ?></button>
				<a href="<?php echo esc_url( home_url( '/tour/' ) ); ?>" class="btn btn--outline btn--lg"><?php esc_html_e( 'Выбрать направление', 'zhiraf-ufa' ); ?></a>
				<?php if ( '' !== $zh_wa_dir ) : ?>
					<a href="<?php echo esc_url( $zh_wa_dir ); ?>" class="btn btn--outline btn--lg" target="_blank" rel="noopener noreferrer" data-track="messenger" data-channel="whatsapp"><?php esc_html_e( 'Вопрос руководителю в WhatsApp', 'zhiraf-ufa' ); ?></a>
				<?php endif; ?>
				<a href="<?php echo esc_url( home_url( '/kontakty/' ) ); ?>" class="btn btn--outline btn--lg"><?php esc_html_e( 'Приехать в офис на Гагарина', 'zhiraf-ufa' ); ?></a>
			</div>
		</div>
	</section>

	<?php
	while ( have_posts() ) {
		the_post();
		if ( get_the_content() ) {
			echo '<section class="section"><div class="container prose">';
			the_content();
			echo '</div></section>';
		}
	}
	?>
</main>
<?php
get_footer();