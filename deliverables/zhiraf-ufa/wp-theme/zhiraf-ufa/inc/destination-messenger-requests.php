<?php
/**
 * Prefill-тексты мгновенного запроса в мессенджер со страниц направлений.
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Направление в винительном падеже для фразы «поездку в …» / «тур в …».
 *
 * @param string              $slug Destination slug.
 * @param array<string,mixed> $dest Landing row.
 */
function zhiraf_ufa_destination_messenger_accusative( $slug, $dest = array() ) {
	$slug = sanitize_key( (string) $slug );
	$map  = array(
		'turciya'         => __( 'Турцию', 'zhiraf-ufa' ),
		'oae'             => __( 'ОАЭ', 'zhiraf-ufa' ),
		'egipet'          => __( 'Египет', 'zhiraf-ufa' ),
		'tailand'         => __( 'Таиланд', 'zhiraf-ufa' ),
		'maldivy'         => __( 'Мальдивы', 'zhiraf-ufa' ),
		'sejshely'        => __( 'Сейшелы', 'zhiraf-ufa' ),
		'vietnam'         => __( 'Вьетнам', 'zhiraf-ufa' ),
		'shri-lanka'      => __( 'Шри-Ланку', 'zhiraf-ufa' ),
		'indoneziya'      => __( 'Индонезию', 'zhiraf-ufa' ),
		'indiya'          => __( 'Индию', 'zhiraf-ufa' ),
		'rossiya'         => __( 'Россию', 'zhiraf-ufa' ),
		'abkhaziya'       => __( 'Абхазию', 'zhiraf-ufa' ),
		'kitaj'           => __( 'Китай', 'zhiraf-ufa' ),
		'uzbekistan'      => __( 'Узбекистан', 'zhiraf-ufa' ),
		'gruziya'         => __( 'Грузию', 'zhiraf-ufa' ),
		'armeniya'        => __( 'Армению', 'zhiraf-ufa' ),
		'moskva'          => __( 'Москву', 'zhiraf-ufa' ),
		'sankt-peterburg' => __( 'Санкт-Петербург', 'zhiraf-ufa' ),
		'kaliningrad'     => __( 'Калининград', 'zhiraf-ufa' ),
	);

	if ( isset( $map[ $slug ] ) ) {
		return $map[ $slug ];
	}

	if ( ! empty( $dest['name'] ) ) {
		return (string) $dest['name'];
	}

	return $slug;
}

/**
 * Готовый текст запроса для мессенджера по странице направления.
 *
 * @param string              $slug     Destination slug.
 * @param array<string,mixed> $dest     Landing data.
 * @param string              $override Optional override (карточка отеля и т.д.).
 */
function zhiraf_ufa_destination_messenger_request_text( $slug, $dest = array(), $override = '' ) {
	$override = trim( (string) $override );
	if ( '' !== $override ) {
		return $override;
	}

	$slug = sanitize_key( (string) $slug );
	$from = function_exists( 'zhiraf_ufa_destination_departure_genitive' )
		? zhiraf_ufa_destination_departure_genitive( $dest )
		: __( 'Уфы', 'zhiraf-ufa' );

	$custom = array(
		'turciya' => __( 'Здравствуйте! Хочу подобрать тур в Турцию с вылетом из Уфы. Подскажите, пожалуйста, варианты отелей и дат — состав и бюджет уточню здесь в переписке.', 'zhiraf-ufa' ),
		'oae'     => __( 'Здравствуйте! Интересует отдых в ОАЭ с вылетом из Уфы. Помогите выбрать отель и даты — готов обсудить состав семьи и бюджет в этом чате.', 'zhiraf-ufa' ),
		'egipet'  => __( 'Здравствуйте! Планирую отдых в Египте с вылетом из Уфы. Подскажите подходящие отели у моря и ориентиры по цене на наши даты.', 'zhiraf-ufa' ),
		'tailand' => __( 'Здравствуйте! Хочу поехать в Таиланд с вылетом из Уфы. Подскажите проверенные отели и перелёты — детали по составу и бюджету напишу в ответ.', 'zhiraf-ufa' ),
		'maldivy' => __( 'Здравствуйте! Мечтаем о Мальдивах с вылетом из Уфы. Помогите подобрать отель и трансфер — даты и бюджет обсудим здесь.', 'zhiraf-ufa' ),
		'vietnam' => __( 'Здравствуйте! Рассматриваем Вьетнам с вылетом из Уфы. Подскажите, пожалуйста, курорт и отель под семейный отдых — уточню даты в этом чате.', 'zhiraf-ufa' ),
		'gruziya' => __( 'Здравствуйте! Нужна программа поездки в Грузию с вылетом из Уфы. Пришлите, пожалуйста, варианты по дням и цене — маршрут и даты допишу в переписке.', 'zhiraf-ufa' ),
		'uzbekistan' => __( 'Здравствуйте! Интересует экскурсионная поездка в Узбекистан с вылетом из Уфы. Подскажите программу по городам и ориентир по стоимости.', 'zhiraf-ufa' ),
	);

	if ( isset( $custom[ $slug ] ) ) {
		return $custom[ $slug ];
	}

	if ( function_exists( 'zhiraf_ufa_excursion_landing_slugs' ) && in_array( $slug, zhiraf_ufa_excursion_landing_slugs(), true ) ) {
		$where = zhiraf_ufa_destination_messenger_accusative( $slug, $dest );
		return sprintf(
			/* translators: 1: destination accusative, 2: departure city genitive */
			__( 'Здравствуйте! Нужна программа экскурсионного тура в %1$s с вылетом из %2$s. Подскажите варианты по дням и цене — даты и состав уточню в этом чате.', 'zhiraf-ufa' ),
			$where,
			$from
		);
	}

	$where = zhiraf_ufa_destination_messenger_accusative( $slug, $dest );

	return sprintf(
		/* translators: 1: destination accusative, 2: departure city genitive */
		__( 'Здравствуйте! Хочу подобрать тур в %1$s с вылетом из %2$s. Подскажите, пожалуйста, отели и даты — состав и бюджет напишу здесь в переписке.', 'zhiraf-ufa' ),
		$where,
		$from
	);
}