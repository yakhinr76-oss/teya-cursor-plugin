<?php
/**
 * Yoast SEO integration: robots.txt, sitemap index, schema de-duplication.
 *
 * @package Zhiraf_Ufa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Own robots.txt entirely on production (prevents Yoast # START YOAST BLOCK append).
 *
 * @param string $output Robots.txt built so far.
 * @param bool   $public blog_public.
 * @return string
 */
function zhiraf_ufa_robots_txt_without_yoast_duplicates( $output, $public ) {
	unset( $output );

	return zhiraf_ufa_robots_txt( '', $public );
}
add_filter( 'robots_txt', 'zhiraf_ufa_robots_txt_without_yoast_duplicates', PHP_INT_MAX, 2 );

/**
 * Ensure virtual /tour/* sitemap appears in Yoast sitemap_index.xml (GSC discovery).
 *
 * @param array<int,array<string,string>> $links Index links.
 * @return array<int,array<string,string>>
 */
function zhiraf_ufa_yoast_sitemap_index_links( $links ) {
	if ( ! is_array( $links ) ) {
		$links = array();
	}

	$loc = home_url( '/tour-landings-sitemap.xml' );
	foreach ( $links as $link ) {
		if ( is_array( $link ) && ! empty( $link['loc'] ) && $link['loc'] === $loc ) {
			return $links;
		}
	}

	$links[] = array(
		'loc'     => $loc,
		'lastmod' => gmdate( 'c' ),
	);

	return $links;
}
add_filter( 'wpseo_sitemap_index_links', 'zhiraf_ufa_yoast_sitemap_index_links' );

/**
 * Drop author and category Yoast sitemaps (theme policy: noindex taxonomies / no author URLs).
 *
 * @param bool   $exclude   Whether taxonomy is excluded.
 * @param string $taxonomy  Taxonomy name.
 * @return bool
 */
function zhiraf_ufa_yoast_exclude_taxonomy_sitemaps( $exclude, $taxonomy ) {
	unset( $exclude );
	return in_array( (string) $taxonomy, array( 'category', 'post_tag' ), true );
}
add_filter( 'wpseo_sitemap_exclude_taxonomy', 'zhiraf_ufa_yoast_exclude_taxonomy_sitemaps', 10, 2 );

/**
 * @return bool
 */
function zhiraf_ufa_yoast_exclude_author_sitemap() {
	return true;
}
add_filter( 'wpseo_sitemap_exclude_author', 'zhiraf_ufa_yoast_exclude_author_sitemap' );

/**
 * Tour landings already live in tour-landings-sitemap.xml — drop duplicates from page-sitemap.xml.
 *
 * @param array<int,int> $excluded_ids Post IDs Yoast already excludes.
 * @return array<int,int>
 */
function zhiraf_ufa_yoast_exclude_tour_landing_page_ids( $excluded_ids ) {
	if ( ! is_array( $excluded_ids ) ) {
		$excluded_ids = array();
	}
	if ( ! function_exists( 'zhiraf_ufa_yoast_excluded_tour_landing_page_ids' ) ) {
		return $excluded_ids;
	}

	return array_values( array_unique( array_merge( $excluded_ids, zhiraf_ufa_yoast_excluded_tour_landing_page_ids() ) ) );
}
add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', 'zhiraf_ufa_yoast_exclude_tour_landing_page_ids' );

/**
 * Single canonical via Yoast when the plugin is active (theme defers its own link tag).
 *
 * @param string $canonical URL from Yoast.
 * @return string|false
 */
function zhiraf_ufa_yoast_canonical_url( $canonical ) {
	if ( ! function_exists( 'zhiraf_ufa_canonical_url_for_request' ) ) {
		return $canonical;
	}
	$url = zhiraf_ufa_canonical_url_for_request();
	if ( '' === $url ) {
		return $canonical;
	}
	$public = function_exists( 'zhiraf_ufa_canonical_public_url' )
		? zhiraf_ufa_canonical_public_url( $url )
		: $url;

	return $public ?: $canonical;
}
add_filter( 'wpseo_canonical', 'zhiraf_ufa_yoast_canonical_url', 99 );

/**
 * Blog pagination and category archives: noindex, follow (Yoast robots string).
 *
 * @param string $robots Robots directives.
 * @return string
 */
function zhiraf_ufa_yoast_robots_directives( $robots ) {
	if ( function_exists( 'zhiraf_ufa_request_is_noindex_follow' ) && zhiraf_ufa_request_is_noindex_follow() ) {
		return 'noindex, follow';
	}

	return $robots;
}
add_filter( 'wpseo_robots', 'zhiraf_ufa_yoast_robots_directives', 99 );

/**
 * Core wp_robots API — keep pagination/category archives aligned when Yoast is off.
 *
 * @param array<string,bool|string> $robots Robots directives.
 * @return array<string,bool|string>
 */
function zhiraf_ufa_wp_robots_noindex_archives( $robots ) {
	if ( function_exists( 'zhiraf_ufa_request_is_noindex_follow' ) && zhiraf_ufa_request_is_noindex_follow() ) {
		$robots['noindex'] = true;
		unset( $robots['index'] );
		$robots['follow']  = true;
		unset( $robots['nofollow'] );
	}

	return $robots;
}
add_filter( 'wp_robots', 'zhiraf_ufa_wp_robots_noindex_archives', 20 );

/**
 * Homepage: theme outputs BreadcrumbList only when needed; skip Yoast breadcrumb (fixes Unnamed item).
 *
 * @param bool $is_needed Whether breadcrumb schema is emitted.
 * @return bool
 */
function zhiraf_ufa_yoast_schema_needs_breadcrumb( $is_needed ) {
	if ( is_front_page() ) {
		return false;
	}

	return (bool) $is_needed;
}
add_filter( 'wpseo_schema_needs_breadcrumb', 'zhiraf_ufa_yoast_schema_needs_breadcrumb' );

/**
 * Avoid duplicate Organization/Review JSON-LD on pages where the theme prints TravelAgency + reviews.
 *
 * @param array<int,mixed>            $pieces Graph pieces.
 * @param string                      $context Schema context.
 * @return array<int,mixed>
 */
function zhiraf_ufa_yoast_schema_graph_pieces( $pieces, $context ) {
	unset( $context );

	if ( ! function_exists( 'zhiraf_ufa_page_shows_customer_reviews' ) || ! zhiraf_ufa_page_shows_customer_reviews() ) {
		return $pieces;
	}

	$drop = array(
		'Yoast\WP\SEO\Generators\Schema\Organization',
		'Yoast\WP\SEO\Generators\Schema\WebSite',
		'Yoast\WP\SEO\Generators\Schema\Article',
	);

	$filtered = array();
	foreach ( $pieces as $piece ) {
		if ( is_object( $piece ) && in_array( get_class( $piece ), $drop, true ) ) {
			continue;
		}
		$filtered[] = $piece;
	}

	return $filtered;
}
add_filter( 'wpseo_schema_graph_pieces', 'zhiraf_ufa_yoast_schema_graph_pieces', 20, 2 );

/**
 * Blog posts: drop duplicate «из Уфы» when Yoast title template also adds a departure suffix.
 *
 * @param string $title SEO title from Yoast.
 * @return string
 */
function zhiraf_ufa_wpseo_post_title( $title ) {
	if ( ! is_singular( 'post' ) ) {
		return $title;
	}

	$post_title = wp_strip_all_tags( get_the_title() );
	if ( '' === $post_title ) {
		return $title;
	}

	if ( preg_match( '/из\s+уфы/ui', $post_title ) ) {
		return $post_title . ' | «Жираф»';
	}

	return $title;
}
add_filter( 'wpseo_title', 'zhiraf_ufa_wpseo_post_title', 30 );

/**
 * Fallback document title when Yoast is inactive.
 *
 * @param string $title Document title.
 * @return string
 */
function zhiraf_ufa_post_document_title_dedupe( $title ) {
	if ( class_exists( 'WPSEO_Options', false ) ) {
		return $title;
	}

	return zhiraf_ufa_wpseo_post_title( $title );
}
add_filter( 'pre_get_document_title', 'zhiraf_ufa_post_document_title_dedupe', 100 );