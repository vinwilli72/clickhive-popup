<?php
/**
 * Plugin Name: ClickHive Popup
 * Plugin URI: https://clickhivemarketing.com
 * Description: Popup element for the Themeco Cornerstone / Pro builder. Build the popup content (including Cornerstone forms) visually; triggers, cookies and targeting live in the Inspector.
 * Version: 1.6.0
 * Author: ClickHive Marketing
 * Author URI: https://clickhivemarketing.com
 * Text Domain: clickhive-popup
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPLv2 or later
 * Update URI: https://github.com/vinwilli72/clickhive-popup
 */

defined( 'ABSPATH' ) || exit;

define( 'CLICKHIVE_POPUP_VERSION', '1.6.0' );
define( 'CLICKHIVE_POPUP_FILE', __FILE__ );
define( 'CLICKHIVE_POPUP_DIR', plugin_dir_path( __FILE__ ) );
define( 'CLICKHIVE_POPUP_URL', plugin_dir_url( __FILE__ ) );

/*
 * Updates come from published releases on GitHub (see the update checker class).
 * These optional wp-config.php constants override that. Never put credentials
 * in this file: anything here ships inside every ZIP.
 *
 *   define( 'CLICKHIVE_POPUP_UPDATE_SOURCE', 'https://github.com/<owner>/clickhive-popup/' );
 *   define( 'CLICKHIVE_POPUP_UPDATE_BRANCH', 'main' );
 *   define( 'CLICKHIVE_POPUP_UPDATE_TOKEN', '<read-only token, private repos only>' );
 */

require_once CLICKHIVE_POPUP_DIR . 'includes/class-clickhive-popup-update-checker.php';
require_once CLICKHIVE_POPUP_DIR . 'includes/class-clickhive-popup-conditions.php';
require_once CLICKHIVE_POPUP_DIR . 'includes/class-clickhive-popup-cornerstone.php';
require_once CLICKHIVE_POPUP_DIR . 'includes/class-clickhive-popup-settings.php';
require_once CLICKHIVE_POPUP_DIR . 'includes/class-clickhive-popup-stats.php';
require_once CLICKHIVE_POPUP_DIR . 'includes/class-clickhive-popup-admin.php';

register_activation_hook( __FILE__, array( 'ClickHivePopup_Stats', 'install' ) );
add_action( 'plugins_loaded', array( 'ClickHivePopup_Stats', 'maybe_install' ) );
add_action( 'rest_api_init', array( 'ClickHivePopup_Stats', 'register_routes' ) );
if ( is_admin() ) {
	ClickHivePopup_Admin::init();
} else {
	add_action( 'rest_api_init', array( 'ClickHivePopup_Admin', 'register_routes' ) );
}

ClickHivePopup_Update_Checker::init();

add_action( 'cs_register_elements', array( 'ClickHivePopup_Cornerstone', 'register' ) );
add_action( 'wp_enqueue_scripts', array( 'ClickHivePopup_Cornerstone', 'register_assets' ) );
add_action( 'cs_before_preview_frame', array( 'ClickHivePopup_Cornerstone', 'enqueue_preview_assets' ) );
add_action( 'admin_notices', array( 'ClickHivePopup_Cornerstone', 'maybe_notice' ) );
