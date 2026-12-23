<?php
defined( 'ABSPATH' ) || exit;

class ClickHivePopup_Cornerstone {

	public static function is_available() {
		return function_exists( 'cs_register_element' );
	}

	public static function maybe_notice() {
		if ( self::is_available() || ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		echo '<div class="notice notice-warning"><p>' . esc_html__( 'ClickHive Popup requires Themeco Cornerstone (or Pro/X) to be active.', 'clickhive-popup' ) . '</p></div>';
	}

	public static function register_assets() {
		wp_register_style( 'clickhive-popup-frontend', CLICKHIVE_POPUP_URL . 'assets/css/clickhive-popup-frontend.css', array(), CLICKHIVE_POPUP_VERSION );
		wp_register_script( 'clickhive-popup-frontend', CLICKHIVE_POPUP_URL . 'assets/js/clickhive-popup-frontend.js', array(), CLICKHIVE_POPUP_VERSION, true );
		wp_register_script( 'clickhive-popup-editor', CLICKHIVE_POPUP_URL . 'assets/js/clickhive-popup-editor.js', array(), CLICKHIVE_POPUP_VERSION, true );

		// Element markup can be served from Cornerstone's cache, which would skip any enqueue done in render().
		// The assets are tiny (~12 KB), so load them on the public site. Return false to restrict.
		if ( ! is_admin() && apply_filters( 'clickhive_popup_load_assets_everywhere', true ) ) {
			wp_enqueue_style( 'clickhive-popup-frontend' );
			wp_enqueue_script( 'clickhive-popup-frontend' );
		}

		// Dashboard counters. On cached pages "count" is the anonymous-visitor value,
		// which is correct: logged-in staff are normally served uncached pages.
		wp_localize_script( 'clickhive-popup-frontend', 'chpTrack', array(
			'url'   => esc_url_raw( rest_url( 'clickhive-popup/v1/track' ) ),
			'count' => class_exists( 'ClickHivePopup_Settings' ) ? ClickHivePopup_Settings::count_this_visitor() : false,
		) );
	}

	/** Ensure the stylesheet exists when Cornerstone builds its preview iframe. */
	public static function enqueue_preview_assets() {
		if ( ! wp_style_is( 'clickhive-popup-frontend', 'registered' ) ) {
			self::register_assets();
		}
		wp_enqueue_style( 'clickhive-popup-frontend' );
		wp_enqueue_script( 'clickhive-popup-editor' );
	}

	public static function register() {
		if ( ! self::is_available() ) {
			return;
		}
		require_once CLICKHIVE_POPUP_DIR . 'elements/clickhive-popup.php';
		clickhive_popup_register_element();
	}
}
