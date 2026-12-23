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
		self::record( $id, $event );
		return new WP_REST_Response( array( 'ok' => true ), 200 );
	}
}
