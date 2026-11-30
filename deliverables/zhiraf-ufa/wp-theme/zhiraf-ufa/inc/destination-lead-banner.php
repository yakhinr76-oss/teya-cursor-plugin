<?php
/**
 * Panoramic lead-banner backgrounds per destination landing.
 *
 * Drop final JPEG/WebP under assets/images/lead-banner/{slug}.jpg (16:9–2:1, ≥1920px wide).
 * See assets/images/lead-banner/README.md for Pexels queries and focal point.
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Per-slug banner art direction (file paths relative to assets/images/).
 *
 * @return array<string,array<string,mixed>>
 */
function zhiraf_ufa_destination_lead_banner_registry() {
	$registry = array(
		'tailand'    => array(
			'primary'          => 'lead-banner/tailand.jpg',
			'fallback'           => 'dest-thailand.jpg',
			'object_position'    => 'center 42%',
			'pexels_queries'     => array(
				'thailand beach sunset wide landscape',
				'phuket ocean horizon calm water',
				'tropical coastline dusk wide',
			),
		),
		'vietnam'    => array(
			'primary'          => 'lead-banner/vietnam.jpg',
			'fallback'           => 'dest-vietnam.jpg',
			'object_position'    => 'center 38%',
			'pexels_queries'     => array(
				'vietnam coast sunset wide view',
				'calm bay water sunset landscape',
				'tropical beach horizon evening',
			),
		),
		'kitaj'      => array(
			'primary'          => 'lead-banner/kitaj.jpg',
			'fallback'           => 'lead-sunset-sea.jpg',
			'object_position'    => 'center 45%',
			'pexels_queries'     => array(
				'tropical beach palm sunset wide',
				'calm sea bay horizon landscape',
				'coastal sunset warm light wide',
				'hainan sanya beach dusk wide',
			),
		),
		'oae'        => array(
			'primary'          => 'lead-banner/oae.jpg',
			'fallback'           => 'dest-uae.jpg',
			'object_position'    => 'center 55%',
			'pexels_queries'     => array(
				'desert sunset dunes wide landscape',
				'calm sea sunset horizon view',
				'warm coastal evening wide',
				'dubai beach dusk wide',
			),
		),
		'turciya'    => array(
			'primary'          => 'lead-banner/turciya.jpg',
			'fallback'           => 'dest-turkey.jpg',
			'object_position'    => 'center 40%',
			'pexels_queries'     => array(
				'mediterranean coast sunset wide',
				'calm turquoise sea horizon wide',
				'peaceful beach dusk landscape',
			),
		),
		'egipet'     => array(
			'primary'          => 'lead-banner/egipet.jpg',
			'fallback'           => 'dest-egypt.jpg',
			'object_position'    => 'center 45%',
			'pexels_queries'     => array(
				'red sea coast sunset wide',
				'calm ocean horizon evening wide',
				'peaceful beach dusk landscape',
			),
		),
		'maldivy'    => array(
			'primary'          => 'lead-banner/maldivy.jpg',
			'fallback'           => 'resort-maldivy-atoll-2.jpg',
			'object_position'    => 'center 48%',
			'pexels_queries'     => array(
				'maldives lagoon sunset wide',
				'calm ocean horizon warm light wide',
				'tropical atoll dusk landscape',
			),
		),
		'sejshely'   => array(
			'primary'          => 'lead-banner/sejshely.jpg',
			'fallback'           => 'lead-sunset-sea.jpg',
			'object_position'    => 'center 42%',
			'pexels_queries'     => array(
				'seychelles beach sunset wide',
				'calm tropical ocean horizon wide',
				'peaceful beach dusk landscape',
			),
		),
		'indoneziya' => array(
			'primary'          => 'lead-banner/indoneziya.jpg',
			'fallback'           => 'lead-sunset-sea.jpg',
			'object_position'    => 'center 45%',
			'pexels_queries'     => array(
				'bali coast sunset wide landscape',
				'calm sea horizon tropical evening',
				'peaceful beach dusk landscape',
			),
		),
		'shri-lanka' => array(
			'primary'          => 'lead-banner/shri-lanka.jpg',
			'fallback'           => 'lead-sunset-sea.jpg',
			'object_position'    => 'center 40%',
			'pexels_queries'     => array(
				'sri lanka coast sunset wide',
				'calm ocean horizon evening wide',
				'tropical beach dusk landscape',
			),
		),
		'indiya'     => array(
			'primary'          => 'lead-banner/indiya.jpg',
			'fallback'           => 'lead-sunset-sea.jpg',
			'object_position'    => 'center 45%',
			'pexels_queries'     => array(
				'goa beach sunset wide landscape',
				'calm sea horizon warm evening',
				'peaceful beach dusk landscape',
			),
		),
		'uzbekistan' => array(
			'primary'          => 'lead-banner/uzbekistan.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 50%',
			'pexels_queries'     => array(
				'silk road desert sunset wide',
				'warm evening landscape wide horizon',
				'calm desert dunes dusk wide',
			),
		),
		'gruziya'    => array(
			'primary'          => 'lead-banner/gruziya.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 35%',
			'pexels_queries'     => array(
				'black sea coast sunset wide',
				'mountain lake calm evening wide',
				'peaceful landscape dusk wide',
			),
		),
		'armeniya'   => array(
			'primary'          => 'lead-banner/armeniya.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 40%',
			'pexels_queries'     => array(
				'armenia mountains sunset wide',
				'calm lake evening wide landscape',
				'warm hillside dusk wide',
			),
		),
		'rossiya'    => array(
			'primary'          => 'lead-banner/rossiya.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 50%',
			'pexels_queries'     => array(
				'russian lake sunset wide landscape',
				'calm forest lake evening wide',
				'peaceful nature dusk wide',
			),
		),
		'abkhaziya'  => array(
			'primary'          => 'lead-banner/abkhaziya.jpg',
			'fallback'           => 'dest-abkhazia.jpg',
			'object_position'    => 'center 45%',
			'pexels_queries'     => array(
				'black sea coast sunset wide',
				'calm bay water evening landscape',
				'peaceful beach dusk wide',
			),
		),
		'moskva'     => array(
			'primary'          => 'lead-banner/moskva.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 60%',
			'pexels_queries'     => array(
				'moscow river sunset wide skyline',
				'city skyline dusk wide calm',
				'urban sunset warm light wide',
			),
		),
		'sankt-peterburg' => array(
			'primary'          => 'lead-banner/sankt-peterburg.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 55%',
			'pexels_queries'     => array(
				'saint petersburg canal sunset wide',
				'neva river evening wide calm',
				'city waterfront dusk wide',
			),
		),
		'kaliningrad' => array(
			'primary'          => 'lead-banner/kaliningrad.jpg',
			'fallback'           => 'lead-banner/default.jpg',
			'object_position'    => 'center 45%',
			'pexels_queries'     => array(
				'baltic sea coast sunset wide',
				'calm beach dunes evening wide',
				'peaceful coastline dusk wide',
			),
		),
	);

	/**
	 * Adjust lead-banner registry (files, focal point, Pexels queries).
	 *
	 * @param array<string,array<string,mixed>> $registry Slug => config.
	 */
	return apply_filters( 'zhiraf_ufa_destination_lead_banner_registry', $registry );
}

/**
 * Universal fallback chain when slug has no dedicated lead-banner file yet.
 *
 * @return string[]
 */
function zhiraf_ufa_destination_lead_banner_global_fallbacks() {
	return array(
		'lead-banner/default.jpg',
		'lead-sunset-sea.jpg',
		'resort-maldivy-atoll-2.jpg',
	);
}

/**
 * Resolve panoramic banner image for a destination slug.
 *
 * @param string $dest_slug Landing slug (empty = global default only).
 * @return array{
 *   file:string,
 *   url:string,
 *   width:int,
 *   height:int,
 *   object_position:string,
 *   is_dedicated:bool,
 *   dest_slug:string,
 *   pexels_queries:string[]
 * }
 */
function zhiraf_ufa_destination_lead_banner_image( $dest_slug = '' ) {
	$slug     = sanitize_key( (string) $dest_slug );
	$registry = zhiraf_ufa_destination_lead_banner_registry();
	$row      = isset( $registry[ $slug ] ) ? $registry[ $slug ] : array();
	$focal    = ! empty( $row['object_position'] ) ? (string) $row['object_position'] : 'center 45%';
	$queries  = ! empty( $row['pexels_queries'] ) && is_array( $row['pexels_queries'] )
		? array_map( 'strval', $row['pexels_queries'] )
		: array(
			'calm ocean sunset horizon wide',
			'peaceful beach dusk landscape',
			'warm evening sea wide shot',
		);

	$candidates = array();
	if ( ! empty( $row['primary'] ) ) {
		$candidates[] = (string) $row['primary'];
	}
	if ( ! empty( $row['fallback'] ) ) {
		$candidates[] = (string) $row['fallback'];
	}
	foreach ( zhiraf_ufa_destination_lead_banner_global_fallbacks() as $path ) {
		$candidates[] = $path;
	}
	$candidates = array_values( array_unique( array_filter( $candidates ) ) );

	$chosen       = '';
	$is_dedicated = false;
	if ( function_exists( 'zhiraf_ufa_theme_image_exists' ) ) {
		foreach ( $candidates as $path ) {
			if ( ! zhiraf_ufa_theme_image_exists( $path ) ) {
				continue;
			}
			$chosen = $path;
			if ( ! empty( $row['primary'] ) && $path === (string) $row['primary'] ) {
				$is_dedicated = true;
			}
			break;
		}
	}

	$img = array(
		'url'    => '',
		'width'  => 1920,
		'height' => 1080,
	);
	if ( '' !== $chosen && function_exists( 'zhiraf_ufa_theme_image' ) ) {
		$img = zhiraf_ufa_theme_image( $chosen, '' );
	}

	return array(
		'file'             => $chosen,
		'url'              => (string) ( $img['url'] ?? '' ),
		'width'            => (int) ( $img['width'] ?? 1920 ),
		'height'           => (int) ( $img['height'] ?? 1080 ),
		'object_position'  => $focal,
		'is_dedicated'     => $is_dedicated,
		'dest_slug'        => $slug,
		'pexels_queries'   => $queries,
	);
}

/**
 * Back-compat helper (optional slug).
 *
 * @param string $dest_slug Destination slug.
 * @return array<string,mixed>
 */
function zhiraf_ufa_lead_atmosphere_image( $dest_slug = '' ) {
	$banner = zhiraf_ufa_destination_lead_banner_image( $dest_slug );
	return array(
		'file'             => $banner['file'],
		'url'              => $banner['url'],
		'width'            => $banner['width'],
		'height'           => $banner['height'],
		'is_placeholder'   => ! $banner['is_dedicated'],
		'object_position'  => $banner['object_position'],
	);
}