<?php
/**
 * Public page views must not plant an empty hotel-catalog marker.
 * Cron must ignore that marker and download hotelsJson.
 *
 * php scripts/test_bg_catalog_cache.php
 */

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}
if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
	define( 'HOUR_IN_SECONDS', 3600 );
}
if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
}
if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 86400 );
}

$GLOBALS['zhiraf_options']   = array();
$GLOBALS['zhiraf_transients'] = array();
$GLOBALS['zhiraf_doing_cron'] = false;
$GLOBALS['zhiraf_remote_gets'] = 0;

function get_option( $name, $default = false ) {
	return $GLOBALS['zhiraf_options'][ $name ] ?? $default;
}
function update_option( $name, $value ) {
	$GLOBALS['zhiraf_options'][ $name ] = $value;
	return true;
}
function delete_option( $name ) {
	unset( $GLOBALS['zhiraf_options'][ $name ] );
	return true;
}
function get_transient( $name ) {
	return $GLOBALS['zhiraf_transients'][ $name ] ?? false;
}
function set_transient( $name, $value, $expiration = 0 ) {
	unset( $expiration );
	$GLOBALS['zhiraf_transients'][ $name ] = $value;
	return true;
}
function delete_transient( $name ) {
	unset( $GLOBALS['zhiraf_transients'][ $name ] );
	return true;
}
function add_action( ...$args ) {
	unset( $args );
	return true;
}
function add_filter( ...$args ) {
	unset( $args );
	return true;
}
function apply_filters( $hook, $value ) {
	unset( $hook );
	return $value;
}
function wp_doing_cron() {
	return (bool) $GLOBALS['zhiraf_doing_cron'];
}
function is_admin() {
	return false;
}
function sanitize_key( $key ) {
	return strtolower( (string) $key );
}
function wp_unslash( $value ) {
	return $value;
}
function wp_json_encode( $data, $options = 0, $depth = 512 ) {
	return json_encode( $data, $options, $depth );
}
function is_wp_error( $thing ) {
	unset( $thing );
	return false;
}
function wp_remote_retrieve_response_code( $response ) {
	return (int) ( $response['response']['code'] ?? 0 );
}
function wp_remote_retrieve_body( $response ) {
	return (string) ( $response['body'] ?? '' );
}
function wp_remote_retrieve_headers( $response ) {
	unset( $response );
	return array();
}
function wp_parse_args( $args, $defaults = array() ) {
	return array_merge( $defaults, is_array( $args ) ? $args : array() );
}
function wp_remote_get( $url, $args = array() ) {
	unset( $url, $args );
	$GLOBALS['zhiraf_remote_gets']++;
	$body = wp_json_encode(
		array(
			array(
				'key'   => '99',
				'name'  => 'Live Hotel',
				'stars' => '5',
			),
		)
	);
	return array(
		'response' => array( 'code' => 200 ),
		'body'     => $body,
		'cookies'  => array(),
	);
}

$GLOBALS['zhiraf_options']['zhiraf_bg_session_cookies'] = array(
	'cookies' => array( 'A1' => 'session' ),
);

require dirname( __DIR__ ) . '/deliverables/zhiraf-ufa/wp-theme/zhiraf-ufa/inc/bg-api.php';

$failed = 0;

/**
 * @param bool   $ok Condition.
 * @param string $message Label.
 */
function zhiraf_cat_assert( $ok, $message ) {
	global $failed;
	if ( $ok ) {
		echo "ok  {$message}\n";
		return;
	}
	echo "FAIL {$message}\n";
	++$failed;
}

$engine = Zhiraf_BG_Price_Engine::get_instance();
$marker = Zhiraf_BG_Price_Engine::HOTEL_CATALOG_EMPTY_MARKER;
$key    = 'zhiraf_bg_hotel_catalog_v2';
$backup = array(
	'42' => array(
		'name'  => 'Backup Hotel',
		'stars' => '4',
	),
);
$GLOBALS['zhiraf_options']['zhiraf_bg_hotel_catalog_v2_backup'] = $backup;

Zhiraf_BG_Price_Engine::$hotel_catalog = null;
$GLOBALS['zhiraf_doing_cron']           = false;
$loaded                                 = $engine->load_hotel_catalog();
zhiraf_cat_assert( isset( $loaded['42'] ), 'public miss uses backup catalog' );
zhiraf_cat_assert( ! isset( $GLOBALS['zhiraf_transients'][ $key ] ), 'public miss does not write a transient' );
zhiraf_cat_assert( 0 === $GLOBALS['zhiraf_remote_gets'], 'public miss does not call hotelsJson' );

Zhiraf_BG_Price_Engine::$hotel_catalog = null;
$GLOBALS['zhiraf_transients'][ $key ]  = array( $marker => 1 );
$loaded                                = $engine->load_hotel_catalog();
zhiraf_cat_assert( isset( $loaded['42'] ), 'public view ignores empty-catalog marker' );
zhiraf_cat_assert(
	isset( $GLOBALS['zhiraf_transients'][ $key ][ $marker ] ),
	'public view leaves the marker for cron'
);
zhiraf_cat_assert( 0 === $GLOBALS['zhiraf_remote_gets'], 'public view with marker does not call hotelsJson' );

Zhiraf_BG_Price_Engine::$hotel_catalog = null;
$GLOBALS['zhiraf_doing_cron']           = true;
$loaded                                 = $engine->load_hotel_catalog();
zhiraf_cat_assert( isset( $loaded['99'] ) && 'Live Hotel' === $loaded['99']['name'], 'cron refetches over the empty marker' );
zhiraf_cat_assert( empty( $GLOBALS['zhiraf_transients'][ $key ][ $marker ] ), 'cron replaces the empty marker' );
zhiraf_cat_assert( 1 === $GLOBALS['zhiraf_remote_gets'], 'cron calls hotelsJson once' );

$GLOBALS['zhiraf_options']['zhiraf_bg_login'] = 'login';
$GLOBALS['zhiraf_options']['zhiraf_bg_pwd']   = 'pwd';
$GLOBALS['zhiraf_transients']['zhiraf_bg_tours_data'] = array( 'destinations' => array( 'turciya' => array( array( 'price_rur' => 111 ) ) ) );
Zhiraf_BG_Price_Engine::$hotel_catalog = array();
$empty_sync                            = $engine->sync_all_prices();
zhiraf_cat_assert( 'catalog_empty' === ( $empty_sync['source'] ?? '' ), 'empty catalog aborts sync' );
zhiraf_cat_assert(
	111 === (int) ( $GLOBALS['zhiraf_transients']['zhiraf_bg_tours_data']['destinations']['turciya'][0]['price_rur'] ?? 0 ),
	'aborted sync keeps the previous price bundle'
);

exit( $failed > 0 ? 1 : 0 );
