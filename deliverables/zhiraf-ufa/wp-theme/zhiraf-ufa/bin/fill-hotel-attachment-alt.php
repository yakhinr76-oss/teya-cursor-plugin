#!/usr/bin/env php
<?php
/**
 * Fill empty _wp_attachment_image_alt for hotels CPT gallery attachments (staging/prod CLI).
 *
 * Usage:
 *   php scripts/zhiraf_fill_hotel_attachment_alt.php --path=/var/www/.../b2b-tour.ru
 *   php scripts/zhiraf_fill_hotel_attachment_alt.php --path=... --dry-run
 *   php scripts/zhiraf_fill_hotel_attachment_alt.php --path=... --backup-dir=$HOME/backups
 *
 * @package Zhiraf_Ufa
 */
declare( strict_types=1 );

if ( 'cli' !== PHP_SAPI ) {
	fwrite( STDERR, "CLI only.\n" );
	exit( 1 );
}

$opts = getopt( '', array( 'path:', 'dry-run', 'backup-dir:', 'help' ) );
if ( isset( $opts['help'] ) || empty( $opts['path'] ) ) {
	echo "Fill hotel attachment alt text where empty.\n";
	echo "  --path=WP_ROOT (required, must contain wp-load.php)\n";
	echo "  --backup-dir=   directory for postmeta SQL backup (default: WP_ROOT/../backups or ./backups)\n";
	echo "  --dry-run\n";
	exit( empty( $opts['path'] ) && ! isset( $opts['help'] ) ? 1 : 0 );
}

$wp_root = rtrim( (string) $opts['path'], '/' );
$wp_load = $wp_root . '/wp-load.php';
if ( ! is_readable( $wp_load ) ) {
	fwrite( STDERR, "wp-load.php not found under {$wp_root}\n" );
	exit( 1 );
}

require_once $wp_load;

$theme_inc = get_template_directory() . '/inc/cpt-hotels.php';
if ( ! is_readable( $theme_inc ) ) {
	fwrite( STDERR, "Theme cpt-hotels.php missing (activate zhiraf-ufa).\n" );
	exit( 1 );
}
require_once $theme_inc;

if ( ! function_exists( 'zhiraf_ufa_hotel_attachment_alt' ) ) {
	fwrite( STDERR, "zhiraf_ufa_hotel_attachment_alt() not loaded.\n" );
	exit( 1 );
}

$dry_run    = isset( $opts['dry-run'] );
$home       = getenv( 'HOME' ) ?: dirname( $wp_root, 2 );
$backup_dir = ! empty( $opts['backup-dir'] ) ? rtrim( (string) $opts['backup-dir'], '/' ) : $home . '/backups';
if ( ! is_dir( $backup_dir ) ) {
	if ( ! $dry_run && ! @mkdir( $backup_dir, 0755, true ) ) {
		fwrite( STDERR, "Cannot create backup dir: {$backup_dir}\n" );
		exit( 1 );
	}
}

$stamp        = gmdate( 'Ymd-His' );
$backup_file  = $backup_dir . '/wp_postmeta_attachment_alt_before_hotels-' . $stamp . '.sql';
$attachment_ids = array();
$seen         = array();

$hotels = get_posts(
	array(
		'post_type'      => 'hotels',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
	)
);

foreach ( $hotels as $hotel_id ) {
	$post = get_post( (int) $hotel_id );
	if ( ! $post instanceof WP_Post ) {
		continue;
	}
	$meta        = zhiraf_ufa_hotel_get_meta( $post->ID );
	$gallery_ids = ! empty( $meta['hotel_gallery_ids'] ) && is_array( $meta['hotel_gallery_ids'] )
		? array_map( 'intval', $meta['hotel_gallery_ids'] )
		: array();
	$thumb       = (int) get_post_thumbnail_id( $post->ID );
	if ( $thumb ) {
		$gallery_ids[] = $thumb;
	}
	$gallery_ids = array_values( array_unique( array_filter( $gallery_ids ) ) );
	$total       = count( $gallery_ids );
	$idx         = 0;
	foreach ( $gallery_ids as $aid ) {
		++$idx;
		if ( $aid <= 0 || isset( $seen[ $aid ] ) ) {
			continue;
		}
		$seen[ $aid ] = array(
			'hotel_id' => $post->ID,
			'index'    => $idx,
			'total'    => $total,
			'post'     => $post,
		);
	}
}

$total_hotel_photos = count( $seen );
$already_filled     = 0;
$to_fill            = 0;
$filled             = 0;
$examples           = array();
$pending            = array();

foreach ( $seen as $aid => $ctx ) {
	$current = trim( (string) get_post_meta( $aid, '_wp_attachment_image_alt', true ) );
	if ( '' !== $current ) {
		++$already_filled;
		continue;
	}
	/** @var WP_Post $hotel_post */
	$hotel_post = $ctx['post'];
	$new_alt    = zhiraf_ufa_hotel_attachment_alt( $aid, $hotel_post, (int) $ctx['index'], (int) $ctx['total'] );
	++$to_fill;
	if ( count( $examples ) < 5 && '' !== $new_alt ) {
		$examples[] = array( 'attachment_id' => $aid, 'alt' => $new_alt );
	}
	$pending[ $aid ] = $new_alt;
}

$backup_written = '';
if ( ! $dry_run && $to_fill > 0 ) {
	global $wpdb;
	$id_list = implode( ',', array_map( 'intval', array_keys( $seen ) ) );
	if ( '' !== $id_list ) {
		$rows = $wpdb->get_results(
			"SELECT * FROM {$wpdb->postmeta} WHERE meta_key = '_wp_attachment_image_alt' AND post_id IN ({$id_list})",
			ARRAY_A
		);
		$fp = fopen( $backup_file, 'wb' );
		if ( $fp ) {
			fwrite( $fp, "-- backup hotel attachment alt postmeta {$stamp}\n" );
			if ( is_array( $rows ) ) {
				foreach ( $rows as $row ) {
					$key = addslashes( (string) $row['meta_key'] );
					$val = addslashes( (string) $row['meta_value'] );
					fwrite(
						$fp,
						sprintf(
							"INSERT INTO `%s` (`meta_id`,`post_id`,`meta_key`,`meta_value`) VALUES (%d,%d,'%s','%s');\n",
							$wpdb->postmeta,
							(int) $row['meta_id'],
							(int) $row['post_id'],
							$key,
							$val
						)
					);
				}
			}
			fclose( $fp );
			$backup_written = $backup_file;
		}
	}
	foreach ( $pending as $aid => $new_alt ) {
		update_post_meta( (int) $aid, '_wp_attachment_image_alt', $new_alt );
		++$filled;
	}
}

echo json_encode(
	array(
		'hotels_cpt'            => count( $hotels ),
		'hotel_photo_attachments' => $total_hotel_photos,
		'already_had_alt'       => $already_filled,
		'empty_before'          => $to_fill,
		'filled'                => $dry_run ? 0 : $filled,
		'dry_run'               => $dry_run,
		'backup_file'           => $backup_written,
		'examples'              => $examples,
	),
	JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT
) . "\n";