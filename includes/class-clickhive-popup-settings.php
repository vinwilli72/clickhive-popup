<?php
defined( 'ABSPATH' ) || exit;

/**
 * Site-wide switches shown as cards on the dashboard.
 * Per-popup behaviour still lives in the Cornerstone Inspector.
 */
class ClickHivePopup_Settings {

	const OPTION = 'clickhive_popup_settings';

	public static function defaults() {
		return array(
			'enabled'        => true,  // Master switch: off = no popup opens anywhere.
			'tracking'       => true,  // Count views, closes and signups.
			'skip_staff'     => true,  // Don't count visits by logged-in editors/admins.
			'hide_logged_in' => false, // Never show popups to logged-in users (members).
		);
	}

	/** Labels and copy for the dashboard cards. */
	public static function cards() {
		return array(
			'enabled'        => array(
				'title' => __( 'Popups', 'clickhive-popup' ),
				'tags'  => array( __( 'All popups', 'clickhive-popup' ) ),
				'desc'  => __( 'Master switch. Turn off to stop every popup from opening, without editing pages.', 'clickhive-popup' ),
				'icon'  => 'popup',
			),
			'tracking'       => array(
				'title' => __( 'Signup Tracking', 'clickhive-popup' ),
				'tags'  => array( __( 'Views', 'clickhive-popup' ), __( 'Signups', 'clickhive-popup' ) ),
				'desc'  => __( 'Count popup views, closes and signups for this dashboard. No personal data is stored.', 'clickhive-popup' ),
				'icon'  => 'chart',
			),
			'skip_staff'     => array(
				'title' => __( 'Exclude Team Visits', 'clickhive-popup' ),
				'tags'  => array( __( 'Editors', 'clickhive-popup' ), __( 'Admins', 'clickhive-popup' ) ),
				'desc'  => __( 'Keep your own testing out of the numbers: logged-in editors and admins are not counted.', 'clickhive-popup' ),
				'icon'  => 'team',
			),
			'hide_logged_in' => array(
				'title' => __( 'Hide for Members', 'clickhive-popup' ),
				'tags'  => array( __( 'Logged-in users', 'clickhive-popup' ) ),
				'desc'  => __( 'Never show popups to logged-in visitors, so paying members are not offered a free signup.', 'clickhive-popup' ),
				'icon'  => 'member',
			),
		);
	}

	public static function all() {
		$saved = get_option( self::OPTION, array() );
		$saved = is_array( $saved ) ? $saved : array();
		$out   = array();
		foreach ( self::defaults() as $key => $default ) {
			$out[ $key ] = array_key_exists( $key, $saved ) ? (bool) $saved[ $key ] : $default;
		}
		return $out;
	}

	public static function get( $key ) {
		$all = self::all();
		return isset( $all[ $key ] ) ? $all[ $key ] : false;
	}

	public static function set( $key, $value ) {
		if ( ! array_key_exists( $key, self::defaults() ) ) {
			return false;
		}
		$all         = self::all();
		$all[ $key ] = (bool) $value;
		update_option( self::OPTION, $all, false );
		return true;
	}

	/** Should this visitor's events be counted? Evaluated on uncached (logged-in) pages too. */
	public static function count_this_visitor() {
		if ( ! self::get( 'tracking' ) ) {
			return false;
		}
		if ( self::get( 'skip_staff' ) && is_user_logged_in() && current_user_can( 'edit_posts' ) ) {
			return false;
		}
		return true;
	}
}
