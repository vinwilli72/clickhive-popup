<?php
defined( 'ABSPATH' ) || exit;

/**
 * Daily aggregate counters per popup: views, closes, signups.
 * One row per (day, popup). No visitor data, IPs or cookies are stored.
 */
class ClickHivePopup_Stats {

	const DB_VERSION = '1';
	const EVENTS     = array( 'view' => 'views', 'close' => 'closes', 'signup' => 'signups' );

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'clickhive_popup_stats';
	}

	public static function install() {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';
		$table   = self::table();
		$charset = $wpdb->get_charset_collate();
		dbDelta( "CREATE TABLE {$table} (
			day date NOT NULL,
			popup_id varchar(64) NOT NULL,
			views bigint(20) unsigned NOT NULL DEFAULT 0,
			closes bigint(20) unsigned NOT NULL DEFAULT 0,
			signups bigint(20) unsigned NOT NULL DEFAULT 0,
			PRIMARY KEY  (day,popup_id)
		) {$charset};" );
		update_option( 'clickhive_popup_db_version', self::DB_VERSION, false );
	}

	/** Creates the table after an update too (activation hooks don't run on plugin updates). */
	public static function maybe_install() {
		if ( get_option( 'clickhive_popup_db_version' ) !== self::DB_VERSION ) {
			self::install();
		}
	}

	public static function record( $popup_id, $event ) {
		global $wpdb;
		if ( ! isset( self::EVENTS[ $event ] ) ) {
			return false;
		}
		$col   = self::EVENTS[ $event ];
		$table = self::table();
		$day   = current_time( 'Y-m-d' );
		// Atomic upsert: safe under concurrent requests.
		return false !== $wpdb->query( $wpdb->prepare(
			"INSERT INTO {$table} (day, popup_id, {$col}) VALUES (%s, %s, 1)
			 ON DUPLICATE KEY UPDATE {$col} = {$col} + 1",
			$day,
			$popup_id
		) );
	}

	/** Totals and per-popup rows for the last $days days (0 = all time). */
	public static function summary( $days = 30 ) {
		global $wpdb;
		$table = self::table();
		$where = '';
		if ( $days > 0 ) {
			$since = gmdate( 'Y-m-d', strtotime( current_time( 'Y-m-d' ) . ' -' . ( (int) $days - 1 ) . ' days' ) );
			$where = $wpdb->prepare( 'WHERE day >= %s', $since );
		}
		$rows = $wpdb->get_results(
			"SELECT popup_id, SUM(views) AS views, SUM(closes) AS closes, SUM(signups) AS signups, MAX(day) AS last_day
			 FROM {$table} {$where} GROUP BY popup_id ORDER BY views DESC",
			ARRAY_A
		);
		$rows   = is_array( $rows ) ? $rows : array();
		$totals = array( 'views' => 0, 'closes' => 0, 'signups' => 0 );
		foreach ( $rows as &$r ) {
			foreach ( $totals as $k => $_ ) {
				$r[ $k ]       = (int) $r[ $k ];
				$totals[ $k ] += $r[ $k ];
			}
			$r['rate'] = $r['views'] ? round( $r['signups'] / $r['views'] * 100, 1 ) : 0;
		}
		unset( $r );
		$totals['rate']       = $totals['views'] ? round( $totals['signups'] / $totals['views'] * 100, 1 ) : 0;
		$totals['close_rate'] = $totals['views'] ? round( $totals['closes'] / $totals['views'] * 100, 1 ) : 0;
		$totals['popups']     = count( $rows );

		$today = $wpdb->get_row( $wpdb->prepare(
			"SELECT SUM(views) AS views, SUM(signups) AS signups FROM {$table} WHERE day = %s",
			current_time( 'Y-m-d' )
		), ARRAY_A );
		$totals['views_today']   = (int) ( $today['views'] ?? 0 );
		$totals['signups_today'] = (int) ( $today['signups'] ?? 0 );

		return array( 'totals' => $totals, 'rows' => $rows );
	}

	public static function reset() {
		global $wpdb;
		return false !== $wpdb->query( 'DELETE FROM ' . self::table() ); // DELETE: works where TRUNCATE privilege is missing.
	}

	/* ---------- Abuse limits (the tracking address is public) ---------- */

	/** Browsers send Origin (or Referer) with these requests. Other sites and simple scripts don't match. */
	private static function from_this_site( WP_REST_Request $req ) {
		$from = $req->get_header( 'origin' );
		$from = $from ? $from : $req->get_header( 'referer' );
		$host = $from ? wp_parse_url( $from, PHP_URL_HOST ) : '';
		return $host && strtolower( $host ) === strtolower( (string) wp_parse_url( home_url(), PHP_URL_HOST ) );
	}

	/** Up to 60 events a minute per address. Only a salted hash is kept, for one minute. */
	private static function too_many() {
		$limit = (int) apply_filters( 'clickhive_popup_track_limit', 60 );
		$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
		$key   = 'chp_rl_' . substr( wp_hash( $ip . '|' . floor( time() / MINUTE_IN_SECONDS ) ), 0, 20 );
		$count = (int) get_transient( $key );
		if ( $count >= $limit ) {
			return true;
		}
		set_transient( $key, $count + 1, MINUTE_IN_SECONDS );
		return false;
	}

	/** Made-up popup IDs can't fill the table: at most 100 different popups a day. */
	private static function too_many_popups( $popup_id ) {
		global $wpdb;
		$table = self::table();
		$day   = current_time( 'Y-m-d' );
		$known = $wpdb->get_var( $wpdb->prepare( "SELECT 1 FROM {$table} WHERE day = %s AND popup_id = %s", $day, $popup_id ) );
		if ( $known ) {
			return false;
		}
		return (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$table} WHERE day = %s", $day ) ) >= 100;
	}

	/* ---------- REST ---------- */

	public static function register_routes() {
		// Public, because popups run on cached pages for anonymous visitors.
		register_rest_route( 'clickhive-popup/v1', '/track', array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => array( __CLASS__, 'rest_track' ),
			'args'                => array(
				'id'    => array( 'type' => 'string', 'required' => true ),
				'event' => array( 'type' => 'string', 'required' => true ),
			),
		) );
	}

	public static function rest_track( WP_REST_Request $req ) {
		$id    = (string) $req->get_param( 'id' );
		$event = (string) $req->get_param( 'event' );
		if ( ! preg_match( '/^[A-Za-z0-9_-]{1,64}$/', $id ) || ! isset( self::EVENTS[ $event ] ) ) {
			return new WP_REST_Response( array( 'ok' => false ), 400 );
		}
		if ( ! ClickHivePopup_Settings::get( 'tracking' ) ) {
			return new WP_REST_Response( array( 'ok' => true, 'skipped' => 'tracking off' ), 200 );
		}
		if ( ! self::from_this_site( $req ) ) {
			return new WP_REST_Response( array( 'ok' => false ), 403 );
		}
		if ( self::too_many() || self::too_many_popups( $id ) ) {
			return new WP_REST_Response( array( 'ok' => false ), 429 );
		}
		self::record( $id, $event );
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}
}
