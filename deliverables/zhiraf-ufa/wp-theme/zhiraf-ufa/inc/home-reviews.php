<?php
/**
 * Real customer reviews for the homepage (Yandex Maps + Google Maps sources).
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Profile URLs for review platforms.
 *
 * @return array{yandex:string,google:string}
 */
function zhiraf_ufa_reviews_platform_urls() {
	return array(
		'yandex' => 'https://yandex.ru/maps/org/zhiraf/169745231648/',
		'google' => 'https://www.google.com/maps/place/%D0%A2%D1%83%D1%80%D1%8B+%D0%B8%D0%B7+%D0%A3%D1%84%D1%8B+%7C+%D0%96%D0%B8%D1%80%D0%B0%D1%84/@54.7424685,55.9595316,17z/data=!4m6!3m5!1s0x43d93a23fdaa4457:0x6796648523a7d8fd!8m2!3d54.7424685!4d55.9595316!16s/g/1hd_06v95',
	);
}

/**
 * Google aggregate rating (allowed on site per brief; Yandex aggregate must not be shown).
 *
 * @return array{value:float,label:string}
 */
function zhiraf_ufa_google_reviews_aggregate() {
	return array(
		'value' => 4.7,
		'label' => __( '10 отзывов в Google', 'zhiraf-ufa' ),
	);
}

/**
 * Accessible star string (U+2605).
 *
 * @param int $rating 1–5.
 * @param int $max    Max stars.
 * @return string
 */
function zhiraf_ufa_review_stars_text( $rating, $max = 5 ) {
	$rating = max( 0, min( (int) $max, (int) $rating ) );
	$empty  = max( 0, (int) $max - $rating );
	return str_repeat( '★', $rating ) . str_repeat( '☆', $empty );
}

/**
 * Word-boundary preview so a clamped review never ends mid-word.
 *
 * @param string $text  Full review.
 * @param int    $limit Character budget for the collapsed line.
 * @return array{short:string,truncated:bool}
 */
function zhiraf_ufa_review_text_preview( $text, $limit = 220 ) {
	$text  = trim( (string) $text );
	$flat  = preg_replace( '/\s+/u', ' ', $text );
	$flat  = is_string( $flat ) ? trim( $flat ) : $text;
	$limit = max( 80, (int) $limit );

	$length = function_exists( 'mb_strlen' ) ? mb_strlen( $flat, 'UTF-8' ) : strlen( $flat );
	if ( $length <= $limit ) {
		return array(
			'short'     => $flat,
			'truncated' => false,
		);
	}

	$cut = function_exists( 'mb_substr' ) ? mb_substr( $flat, 0, $limit, 'UTF-8' ) : substr( $flat, 0, $limit );
	$pos = function_exists( 'mb_strrpos' ) ? mb_strrpos( $cut, ' ', 0, 'UTF-8' ) : strrpos( $cut, ' ' );
	if ( false !== $pos && $pos > 60 ) {
		$cut = function_exists( 'mb_substr' ) ? mb_substr( $cut, 0, $pos, 'UTF-8' ) : substr( $cut, 0, $pos );
	}
	$cut = rtrim( $cut, " \t.,;:!?-—…" );

	return array(
		'short'     => $cut,
		'truncated' => true,
	);
}

/**
 * Whether this request renders the customer reviews block.
 *
 * @return bool
 */
function zhiraf_ufa_page_shows_customer_reviews() {
	if ( function_exists( 'is_front_page' ) && is_front_page() ) {
		return true;
	}
	if ( function_exists( 'zhiraf_ufa_is_destination_landing_page' ) && function_exists( 'get_queried_object' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post && zhiraf_ufa_is_destination_landing_page( $post ) ) {
			return true;
		}
	}

	return false;
}

/**
 * Attach Google 4.7 and the visible reviews to the existing TravelAgency node.
 *
 * Does not emit a second Organization. Review.itemReviewed points at #organization.
 *
 * @param array<string,mixed> $data JSON-LD graph from zhiraf_ufa_json_ld().
 * @return array<string,mixed>
 */
function zhiraf_ufa_attach_reviews_schema( array $data ) {
	if ( ! zhiraf_ufa_page_shows_customer_reviews() || empty( $data['@graph'] ) || ! is_array( $data['@graph'] ) ) {
		return $data;
	}

	$agg           = zhiraf_ufa_google_reviews_aggregate();
	$org_id        = '';
	$agency_index  = null;
	foreach ( $data['@graph'] as $index => $node ) {
		if ( ! is_array( $node ) || empty( $node['@type'] ) || 'TravelAgency' !== $node['@type'] ) {
			continue;
		}
		$agency_index = (int) $index;
		$org_id = ! empty( $node['@id'] ) ? (string) $node['@id'] : '';
		$data['@graph'][ $agency_index ]['aggregateRating'] = array(
			'@type'       => 'AggregateRating',
			'ratingValue' => number_format( (float) $agg['value'], 1, '.', '' ),
			'reviewCount' => '10',
			'bestRating'  => '5',
			'worstRating' => '1',
		);
		break;
	}

	if ( '' === $org_id ) {
		return $data;
	}

	$nested_reviews = array();
	foreach ( zhiraf_ufa_home_reviews() as $review ) {
		$nested_reviews[] = array(
			'@type'        => 'Review',
			'author'       => array(
				'@type' => 'Person',
				'name'  => (string) $review['author'],
			),
			'reviewBody'   => (string) $review['text'],
			'reviewRating' => array(
				'@type'       => 'Rating',
				'ratingValue' => (string) (int) $review['rating'],
				'bestRating'  => '5',
				'worstRating' => '1',
			),
		);
	}

	if ( ! empty( $nested_reviews ) && null !== $agency_index ) {
		$data['@graph'][ $agency_index ]['review'] = $nested_reviews;
	}

	return $data;
}

/**
 * Eight real reviews from provided screenshots (texts verbatim).
 *
 * @return array<int,array<string,mixed>>
 */
function zhiraf_ufa_home_reviews() {
	$urls = zhiraf_ufa_reviews_platform_urls();

	return array(
		array(
			'source'     => 'yandex',
			'author'     => 'Дина Аверина',
			'date'       => '24 ноября 2021',
			'rating'     => 5,
			'image'      => 'reviews/yandex-review-1.webp',
			'source_url' => $urls['yandex'],
			'source_label' => __( 'Отзыв на Яндекс Картах', 'zhiraf-ufa' ),
			'text'       => 'Несколько раз летала через турфирму Жираф, в Дубай, Египет, мои поездки прошли отлично. Менеджер Юсупова Альфия была на связи в режиме 24/7 и ещё до поездки я знала про предложенные отели всю возможную информацию. Отели в которых я останавливалась были очень комфортными. Турфирма Жираф работает по прямым договорам со всеми тур операторами и выбор большой, по очень хорошей стоимости. Рекомендую',
		),
		array(
			'source'     => 'yandex',
			'author'     => 'Mila Karimova',
			'date'       => '17 апреля 2022',
			'rating'     => 5,
			'image'      => 'reviews/yandex-review-2.webp',
			'source_url' => $urls['yandex'],
			'source_label' => __( 'Отзыв на Яндекс Картах', 'zhiraf-ufa' ),
			'text'       => "Ездим с Жирафом каждый год, и всегда в восторге, в первую очередь от людей, сотрудников и их отношения. Особенную благодарность хотим выразить Юсуповой Альфие, всегда помогает нам выбрать лучший отель, а также всегда идёт навстречу и помогает решить любые вопросы, возникающие в поездках.\nОднозначно рекомендуем и будем ездить с Жирафом ещё ❤️",
		),
		array(
			'source'     => 'yandex',
			'author'     => 'Razorbladeltd R.',
			'date'       => '5 июня 2019',
			'rating'     => 5,
			'image'      => 'reviews/yandex-review-3.webp',
			'source_url' => $urls['yandex'],
			'source_label' => __( 'Отзыв на Яндекс Картах', 'zhiraf-ufa' ),
			'text'       => 'С 19.05.2019 - 29.05.2019 отдыхали (в двоем) через фирму Жираф в Турции г.Мармарис. Путевку нам организовала Юсупова Альфия (очень ей благодарен), подобрав отель Green Nature Resort & Spa 5*. Все ранее оговоренное оказалось чистой правдой ( верилось с трудом т.к. цена казалась смешной 42750 руб с чел. и это за 5-ку!!!), отель был прекрасен. Единственная особенность отеля это расположение в зеленой черте города (но нас об этом сразу предупреждали поэтому проблем не было, много гуляли и даже не поправились хотя кормили как на "убой")) ) . Очень поразила забота Альфии о нашем отдыхе,по прибытию писала в Ватсап спрашивала все ли нравиться? обычно турагенты забывают о твоем существовании после продажи путевки. Н.р. прошлые турфирмы часто забывали известить о готовности ваучеров и билетов, а в Жирафе напротив оповещение идет и через смс и лично от туроператора (что очень радует). Документы могут присылать на почту (для меня очень удобно!) и даже возможен подбор тура дистанционно (звучит конечно странно но многие другие турфирмы и слышать не хотят про переписку в ватсап, только личное появление в офисе заставляет их видеть в Вас клиента). Внимательность и честность вот за что я люблю Фирму Жираф!',
		),
		array(
			'source'     => 'yandex',
			'author'     => 'Алена С.',
			'date'       => '5 июня 2019',
			'rating'     => 4,
			'image'      => 'reviews/yandex-review-4.webp',
			'source_url' => $urls['yandex'],
			'source_label' => __( 'Отзыв на Яндекс Картах', 'zhiraf-ufa' ),
			'text'       => 'По рекомендациям знакомых выбрали именно это турагенство, внушающее больше доверия. Горящие туры из Уфы можно заказать здесь по приемлемым ценам. Мы выбрали тур во Вьетнам, и не пожалели ни сколько! Отдохнули на славу, привезли оттуда очень много подарков и сувениров. Благодарим менеджеров турфирмы Альфию и Татьяну за помощь по подбору тура и сопровождение. Желаю турагенству Жираф дальнейшего успеха и процветания!',
		),
		array(
			'source'     => 'google',
			'author'     => 'Адель Гаттарова',
			'date'       => '7 лет назад',
			'rating'     => 5,
			'image'      => 'reviews/google-review-1.webp',
			'source_url' => $urls['google'],
			'source_label' => __( 'Отзыв в Google', 'zhiraf-ufa' ),
			'text'       => 'Это мое первое путешествие. Пролистывая Инстаграм, обнаружила рекламу агентства Жираф @zhiraf_ufa , зашла на их страничку, чтобы посмотреть на горящие туры из Уфы. Сравнила цены, посоветовалась с друзьями и решила отдохнуть в Турции. Пришла в агентство, со мной с самого начала и до моего возвращения в Уфу занималась опытный менеджер Зульфия- можно сказать, эксперт турбизнеса. Вот она и предложила удобный для меня вариант. Это мой первый отдых в этой стране, море – сказка, сервис на высоте, а питание в отеле удивило разнообразием морских блюд-глаза разбегались. Спасибо турфирме Жираф за то, что настояли выбрать именно этот отель, теперь только к вам.',
		),
		array(
			'source'     => 'google',
			'author'     => 'razorblade ltd',
			'date'       => '7 лет назад',
			'rating'     => 5,
			'image'      => 'reviews/google-review-2.webp',
			'source_url' => $urls['google'],
			'source_label' => __( 'Отзыв в Google', 'zhiraf-ufa' ),
			'text'       => 'С 19.05.2019 - 29.05.2019 отдыхали (в двоем) через фирму Жираф в Турции г.Мармарис. Путевку нам организовала Юсупова Альфия (очень ей благодарен), подобрав отель Green Nature Resort & Spa 5*. Все ранее оговоренное оказалось чистой правдой ( верилось с трудом т.к. цена казалась смешной 42750 руб с чел. и это за 5-ку!!!), отель был прекрасен. Единственная особенность отеля это расположение в зеленой черте города (но нас об этом сразу предупреждали поэтому проблем не было, много гуляли и даже не поправились хотя кормили как на "убой") ) . Очень поразила забота Альфии о нашем отдыхе,по прибытию писала в Ватсап спрашивала все ли нравиться? Обычно турагенты забывают о твоем существовании после продажи путевки. Н.р. прошлые турфирмы часто забывали известить о готовности ваучеров и билетов, а в Жирафе напротив оповещение идет и через смс и лично от туроператора (что очень радует). Документы могут присылать на почту (для меня очень удобно!) и даже воозможен подбор тура дистанционно (звучит конечно странно но многие другие турфирмы и слышать не хотят про переписку в ватсап, только личное появление в офисе заставляет их видеть в Вас клиента). Внимательность и честность вот за что я люблю Фирму Жираф! p.s. не удивляйтесь если увидите такой же отзыв на яндексе, просто мне так понравилось путешествие ,что решил оставить сразу 2 отзыва, надеюсь что они будут кому-то полезны!!!',
		),
		array(
			'source'     => 'google',
			'author'     => 'Mila Karimova',
			'date'       => '5 лет назад',
			'rating'     => 5,
			'image'      => 'reviews/google-review-3.webp',
			'source_url' => $urls['google'],
			'source_label' => __( 'Отзыв в Google', 'zhiraf-ufa' ),
			'text'       => 'С Жирафом сотрудничаем уже давно, несколько лет, все туры покупаем только через них. Очень внимательно относятся к туристам, особенную благодарность хотим выразить Альфие за помощь и сопровождение на протяжении всего отпуска. Удобно, что можно оплатить картой. После оплаты все очень прозрачно - в личном кабинете на сайте туроператора можете смотреть статус вашего тура, скачать документы. Обязательно вернемся еще, ждем когда откроют больше стран =)',
		),
		array(
			'source'     => 'google',
			'author'     => 'Эльдар Ямалетдинов',
			'date'       => '7 лет назад',
			'rating'     => 4,
			'image'      => 'reviews/google-review-4.webp',
			'source_url' => $urls['google'],
			'source_label' => __( 'Отзыв в Google', 'zhiraf-ufa' ),
			'text'       => 'Весна, пора брать путешествовать, искал горящие туры из Уфы, знакомый подсказал про турфирму "Жираф". Подборкой тура со мной занималась менеджер Зульфия, рассматривали много вариантов в приоритете горящие, семья большая 4 человека. Нам подобрали хороший тур на 2 недели по хорошей цене, в Мармарис, отель нам понравился 5 звезд все включено. Путешествие нам очень понравилось, будем сотрудничать в и будущем.',
		),
	);
}