<?php
/**
 * About page («О нас») trust blocks and team portrait helpers.
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Filenames that must not be used as team portraits (stock / misleading).
 *
 * @return string[]
 */
function zhiraf_ufa_team_stock_photo_denylist() {
	return apply_filters(
		'zhiraf_ufa_team_stock_photo_denylist',
		array(
			'office-ufa.jpg',
			'team-travel.jpg',
			'travel-passport.jpg',
		)
	);
}

/**
 * Whether a theme image file exists on disk.
 *
 * @param string $filename Basename in assets/images.
 */
function zhiraf_ufa_theme_image_exists( $filename ) {
	$filename = ltrim( (string) $filename, '/' );
	if ( '' === $filename ) {
		return false;
	}
	$path = ZHIRAF_UFA_DIR . '/assets/images/' . $filename;

	return is_readable( $path );
}

/**
 * Resolve portrait filename for a roster member (empty = show initials placeholder).
 *
 * @param array<string,mixed> $member Team member row.
 */
/**
 * Show «Кто подберёт ваш тур» block on the homepage.
 * Off by default until all team portraits are ready; full roster stays on /o-nas/.
 *
 * @return bool
 */
function zhiraf_ufa_show_home_team_teaser() {
	return (bool) apply_filters( 'zhiraf_ufa_show_home_team_teaser', false );
}

function zhiraf_ufa_team_member_portrait( $member ) {
	$file = ! empty( $member['image'] ) ? (string) $member['image'] : '';
	if ( '' === $file ) {
		return '';
	}
	if ( in_array( $file, zhiraf_ufa_team_stock_photo_denylist(), true ) ) {
		return '';
	}
	if ( ! zhiraf_ufa_theme_image_exists( $file ) ) {
		return '';
	}

	return $file;
}

/**
 * Initials for avatar placeholder (Cyrillic-friendly first grapheme).
 *
 * @param string $name Display name.
 */
function zhiraf_ufa_team_member_initials( $name ) {
	$name = trim( (string) $name );
	if ( '' === $name ) {
		return '?';
	}
	if ( function_exists( 'mb_substr' ) ) {
		return mb_strtoupper( mb_substr( $name, 0, 1, 'UTF-8' ), 'UTF-8' );
	}

	return strtoupper( substr( $name, 0, 1 ) );
}

/**
 * Full years since foundation (April 2011) in site timezone.
 */
function zhiraf_ufa_years_since_april_2011() {
	$tz    = wp_timezone();
	$start = new DateTimeImmutable( '2011-04-01', $tz );
	$now   = new DateTimeImmutable( 'now', $tz );

	return max( 0, (int) $start->diff( $now )->y );
}

/**
 * Russian plural form for «год / года / лет».
 *
 * @param int $n Year count.
 */
function zhiraf_ufa_ru_years_word( $n ) {
	$n       = abs( (int) $n );
	$mod10   = $n % 10;
	$mod100  = $n % 100;
	if ( $mod100 >= 11 && $mod100 <= 14 ) {
		return __( 'лет', 'zhiraf-ufa' );
	}
	if ( 1 === $mod10 ) {
		return __( 'год', 'zhiraf-ufa' );
	}
	if ( $mod10 >= 2 && $mod10 <= 4 ) {
		return __( 'года', 'zhiraf-ufa' );
	}

	return __( 'лет', 'zhiraf-ufa' );
}

/**
 * Lead paragraph for /o-nas/ with dynamic tenure.
 */
function zhiraf_ufa_about_page_lead() {
	$years = zhiraf_ufa_years_since_april_2011();
	if ( $years > 0 ) {
		$tenure = sprintf(
			/* translators: 1: number of years, 2: «год/года/лет» */
			__( 'уже %1$d %2$s', 'zhiraf-ufa' ),
			$years,
			zhiraf_ufa_ru_years_word( $years )
		);
	} else {
		$tenure = __( 'с апреля 2011 года', 'zhiraf-ufa' );
	}

	return sprintf(
		/* translators: %s: tenure phrase, e.g. «уже 15 лет» or «с апреля 2011 года» */
		__(
			'Мы — команда профессионалов, которые знают всё о путешествиях. Туристическое агентство «Жираф» %s помогает людям находить идеальные туры по России и за границу. Мы верим, что каждый заслуживает яркий, вдохновляющий и доступный отдых — и делаем всё, чтобы этот отдых стал реальностью.',
			'zhiraf-ufa'
		),
		$tenure
	);
}

/**
 * Team roster for «О нас» (story quotes from legacy site).
 *
 * @return array<int,array<string,mixed>>
 */
function zhiraf_ufa_about_page_team_roster() {
	return apply_filters(
		'zhiraf_ufa_about_page_team_roster',
		array(
			array(
				'name'             => __( 'Рафаэль', 'zhiraf-ufa' ),
				'role'             => __( 'Директор', 'zhiraf-ufa' ),
				'desc'             => __( 'Для меня важно, чтобы каждый турист чувствовал себя уверенно, а путешествие начиналось с улыбки — уже с первого звонка нам.', 'zhiraf-ufa' ),
				'desc_is_quote'    => true,
				'image'            => 'team-rafael.jpg',
				'whatsapp_prefill' => __( 'Здравствуйте! Хочу задать вопрос руководителю турагентства «Жираф».', 'zhiraf-ufa' ),
				'messenger_label'  => __( 'WhatsApp руководителю', 'zhiraf-ufa' ),
			),
			array(
				'name'            => __( 'Зульфия', 'zhiraf-ufa' ),
				'role'            => __( 'Основатель фирмы «Жираф», заместитель директора', 'zhiraf-ufa' ),
				'desc'            => __( 'Я подбираю туры так, как подбирала бы их для себя. Главное — понять человека и его мечту.', 'zhiraf-ufa' ),
				'desc_is_quote'   => true,
				'image'           => '',
				'hide_messengers' => true,
			),
			array(
				'name'            => __( 'Альфия', 'zhiraf-ufa' ),
				'role'            => __( 'Менеджер', 'zhiraf-ufa' ),
				'desc'            => __( 'Мне нравится, что мы создаём не просто туры, а эмоции. Каждый клиент — как друг, которого ждёшь с фото из отпуска.', 'zhiraf-ufa' ),
				'desc_is_quote'   => true,
				'image'           => '',
				'hide_messengers' => true,
			),
			array(
				'name'            => __( 'Гульнара', 'zhiraf-ufa' ),
				'role'            => __( 'Менеджер', 'zhiraf-ufa' ),
				'desc'            => __( 'Туризм — это не просто работа. Это способ дарить людям радость, даже когда за окном зима.', 'zhiraf-ufa' ),
				'desc_is_quote'   => true,
				'image'           => '',
				'hide_messengers' => true,
			),
		)
	);
}

/**
 * Trust metrics for the about page hero strip (verifiable only).
 *
 * @return array<int,array{value:string,label:string,detail?:string}>
 */
function zhiraf_ufa_about_trust_metrics() {
	$years = zhiraf_ufa_years_since_april_2011();
	$since = $years > 0
		? sprintf( '%d %s', $years, zhiraf_ufa_ru_years_word( $years ) )
		: '2011';

	return apply_filters(
		'zhiraf_ufa_about_trust_metrics',
		array(
			array(
				'value'  => $since,
				'label'  => __( 'на рынке Уфы', 'zhiraf-ufa' ),
				'detail' => __( 'Семейное агентство с апреля 2011 года', 'zhiraf-ufa' ),
			),
			array(
				'value'  => 'РТА 0012822',
				'label'  => __( 'реестр турагентств', 'zhiraf-ufa' ),
				'detail' => __( 'ООО «Жираф»', 'zhiraf-ufa' ),
			),
		)
	);
}

/**
 * Office / «живые» фото для блока «О нас» (положите файлы в assets/images).
 *
 * @return array<int,array{file:string,caption:string,slot:string}>
 */
function zhiraf_ufa_about_office_gallery() {
	return apply_filters(
		'zhiraf_ufa_about_office_gallery',
		array(
			array(
				'file'              => 'about-office-gagarin.jpg',
				'placeholder_title' => __( 'Офис на ул. Гагарина, 74/1', 'zhiraf-ufa' ),
				'caption'           => __( 'Офис 3 в Сипайлово — можно приехать: покажем договор, реестр РТА и подберём тур.', 'zhiraf-ufa' ),
				'slot'              => 'primary',
			),
			array(
				'file'              => 'about-office-gagarin-home.jpg',
				'placeholder_title' => __( 'Команда в офисе', 'zhiraf-ufa' ),
				'caption'           => __( 'Команда турагентства «Жираф» в офисе на ул. Гагарина, 74/1', 'zhiraf-ufa' ),
				'slot'              => 'secondary',
			),
		)
	);
}

/**
 * Brand WhatsApp URL (Customizer or default office line).
 */
function zhiraf_ufa_brand_whatsapp_url() {
	$url = trim( (string) get_theme_mod( 'zhiraf_whatsapp_url', '' ) );
	if ( '' !== $url ) {
		return $url;
	}

	return apply_filters( 'zhiraf_ufa_default_whatsapp_url', 'https://wa.me/79018105018' );
}

/**
 * Append URL-encoded prefill text to a WhatsApp deep link.
 *
 * @param string $base_url Theme mod or wa.me URL.
 * @param string $text     Prefill message.
 */
function zhiraf_ufa_whatsapp_url_with_text( $base_url, $text ) {
	$base_url = trim( (string) $base_url );
	$text     = trim( (string) $text );
	if ( '' === $base_url ) {
		return '';
	}
	if ( '' === $text ) {
		return $base_url;
	}

	$sep = ( false !== strpos( $base_url, '?' ) ) ? '&' : '?';

	return $base_url . $sep . 'text=' . rawurlencode( $text );
}

/**
 * Messenger URL for a team member (WhatsApp prefill or explicit URL).
 *
 * @param array<string,mixed> $member Roster row.
 */
function zhiraf_ufa_team_member_whatsapp_url( $member ) {
	if ( ! empty( $member['whatsapp_url'] ) ) {
		return (string) $member['whatsapp_url'];
	}
	$base = zhiraf_ufa_brand_whatsapp_url();
	if ( '' === $base ) {
		return '';
	}
	$prefill = ! empty( $member['whatsapp_prefill'] ) ? (string) $member['whatsapp_prefill'] : '';

	return zhiraf_ufa_whatsapp_url_with_text( $base, $prefill );
}

/**
 * Yandex Maps link for the Ufa office.
 */
function zhiraf_ufa_office_map_url() {
	return 'https://yandex.ru/maps/?text=' . rawurlencode( 'Уфа, улица Юрия Гагарина, 74/1' );
}
