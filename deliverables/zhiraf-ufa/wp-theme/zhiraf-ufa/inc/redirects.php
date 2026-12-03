<?php
/**
 * Legacy URL redirects from zhiraf-ufa.ru structure.
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once __DIR__ . '/legacy-attachments.php';

/**
 * Retired PHP resort landings → parent country (JSON v2 index only).
 *
 * @return array<string,string> Request path => target path (relative).
 */
function zhiraf_ufa_retired_resort_landing_redirects() {
	return array(
		'/tour/kitaj/sanya/'           => '/tour/kitaj/',
		'/tour/turciya/kemer/'         => '/tour/turciya/',
		'/tour/turciya/alanya/'        => '/tour/turciya/',
		'/tour/turciya/side/'          => '/tour/turciya/',
		'/tour/turciya/belek/'         => '/tour/turciya/',
		'/tour/egipet/makadi-bay/'     => '/tour/egipet/',
		'/tour/egipet/sahl-hasheesh/'  => '/tour/egipet/',
	);
}

/**
 * 301 map for old paths (inventory: deliverables/zhiraf-ufa/zhiraf-ufa-prod-legacy-redirects.csv).
 *
 * @return array<string,string> Request path => target path (relative).
 */
function zhiraf_ufa_legacy_redirect_map() {
	return array_merge(
		array(
		'/kontacty'                    => '/kontakty/',
		'/kontacty/'                   => '/kontakty/',
		'/rasskazy'                    => '/blog/',
		'/rasskazy/'                   => '/blog/',
		'/politika-konfidenczialnosti' => '/politika-konfidenczialnosti/',
		'/category/bez-rubriki'        => '/blog/',
		'/category/bez-rubriki/'       => '/blog/',
		// English misspelling → canonical resort slug.
		'/tour/egipet/hurghada'        => '/tour/egipet/hurgada/',
		'/tour/egipet/hurghada/'       => '/tour/egipet/hurgada/',
		'/tour/egypt'                  => '/tour/egipet/',
		'/tour/egypt/'                 => '/tour/egipet/',
		'/tour/egipt'                  => '/tour/egipet/',
		'/tour/egipt/'                 => '/tour/egipet/',
		// zhiraf-ufa.ru inventory 19.10.2026 (migration/url_map.csv).
		'/tour/turkey'                 => '/tour/turciya/',
		'/tour/uae'                    => '/tour/oae/',
		'/tour/tur-2'                  => '/tour/',
		'/tip/plyazhnyj-tur'           => '/tour/',
		'/tip/ekskursii'               => '/tour/',
		'/author/admin'                => '/blog/',
		),
		zhiraf_ufa_retired_resort_landing_redirects()
	);
}

/**
 * Run redirects on template_redirect.
 */
function zhiraf_ufa_maybe_legacy_redirect() {
	if ( is_admin() ) {
		return;
	}
	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_parse_url( wp_unslash( $_SERVER['REQUEST_URI'] ), PHP_URL_PATH ) : '';
	if ( ! is_string( $request ) ) {
		return;
	}
	$request = untrailingslashit( $request );
	$map     = zhiraf_ufa_legacy_redirect_map();
	foreach ( $map as $from => $to ) {
		$from_norm = untrailingslashit( $from );
		if ( untrailingslashit( $to ) === $from_norm ) {
			continue; // Canonical slash is handled by WordPress; self-redirect caused an infinite 301 loop.
		}
		if ( $request === $from_norm || $request . '/' === $from ) {
			wp_safe_redirect( home_url( $to ), 301 );
			exit;
		}
	}

	// Old media attachment pages: only when nothing exists at that URL on the new site.
	if ( is_404() ) {
		$attachment_id = isset( $_GET['attachment_id'] ) ? absint( $_GET['attachment_id'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		if ( $attachment_id || in_array( urldecode( $request ), zhiraf_ufa_legacy_attachment_paths(), true ) ) {
			wp_safe_redirect( home_url( '/' ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'zhiraf_ufa_maybe_legacy_redirect', 0 );
