<?php
defined( 'ABSPATH' ) || exit;

/**
 * Wrapper around YahnisElsts/plugin-update-checker (v5.7).
 * Sites update from the clickhive-popup.zip attached to each GitHub release.
 * Optional overrides in wp-config.php (never commit tokens):
 *   CLICKHIVE_POPUP_UPDATE_SOURCE  another repository, or false to turn updates off
 *   CLICKHIVE_POPUP_UPDATE_TOKEN   read-only GitHub token (private repo)
 *   CLICKHIVE_POPUP_UPDATE_BRANCH  e.g. main
 */
class ClickHivePopup_Update_Checker {

	const SOURCE = 'https://github.com/vinwilli72/clickhive-popup/';

	public static function init() {
		$source = defined( 'CLICKHIVE_POPUP_UPDATE_SOURCE' ) ? CLICKHIVE_POPUP_UPDATE_SOURCE : self::SOURCE;
		$lib = CLICKHIVE_POPUP_DIR . 'plugin-update-checker/plugin-update-checker.php';
		if ( ! $source || ! file_exists( $lib ) ) {
			return; // Missing config must never break the site.
		}
		try {
			require_once $lib;
			$checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
				$source,
				CLICKHIVE_POPUP_FILE,
				'clickhive-popup'
			);
			if ( defined( 'CLICKHIVE_POPUP_UPDATE_BRANCH' ) && CLICKHIVE_POPUP_UPDATE_BRANCH ) {
				$checker->setBranch( CLICKHIVE_POPUP_UPDATE_BRANCH );
			}
			if ( defined( 'CLICKHIVE_POPUP_UPDATE_TOKEN' ) && CLICKHIVE_POPUP_UPDATE_TOKEN ) {
				$checker->setAuthentication( CLICKHIVE_POPUP_UPDATE_TOKEN );
			}
			if ( method_exists( $checker, 'getVcsApi' ) ) {
				$checker->getVcsApi()->enableReleaseAssets( '/clickhive-popup\.zip($|[?&#])/i' );
			}
		} catch ( \Throwable $e ) {
			// Silent on purpose: never print or log credentials.
		}
	}
}
