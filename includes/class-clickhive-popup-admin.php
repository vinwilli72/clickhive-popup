<?php
defined( 'ABSPATH' ) || exit;

/** WP Admin > ClickHive Popup dashboard (Hummingbird-style). */
class ClickHivePopup_Admin {

	const SLUG = 'clickhive-popup';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'assets' ) );
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( CLICKHIVE_POPUP_FILE ), array( __CLASS__, 'action_link' ) );
	}

	public static function menu() {
		$icon = 'data:image/svg+xml;base64,' . base64_encode( self::menu_icon() );
		add_menu_page( __( 'ClickHive Popup', 'clickhive-popup' ), __( 'ClickHive Popup', 'clickhive-popup' ), 'manage_options', self::SLUG, array( __CLASS__, 'render' ), $icon, 59 );
	}

	public static function action_link( $links ) {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'admin.php?page=' . self::SLUG ) ) . '">' . esc_html__( 'Dashboard', 'clickhive-popup' ) . '</a>' );
		return $links;
	}

	public static function assets( $hook ) {
		if ( 'toplevel_page_' . self::SLUG !== $hook ) {
			return;
		}
		wp_enqueue_style( 'clickhive-popup-admin', CLICKHIVE_POPUP_URL . 'assets/css/clickhive-popup-admin.css', array(), CLICKHIVE_POPUP_VERSION );
		wp_enqueue_script( 'clickhive-popup-admin', CLICKHIVE_POPUP_URL . 'assets/js/clickhive-popup-admin.js', array(), CLICKHIVE_POPUP_VERSION, true );
		wp_localize_script( 'clickhive-popup-admin', 'chpAdmin', array(
			'root'  => esc_url_raw( rest_url( 'clickhive-popup/v1/' ) ),
			'nonce' => wp_create_nonce( 'wp_rest' ),
			'i18n'  => array(
				'confirmReset' => __( 'Reset all popup stats? This cannot be undone.', 'clickhive-popup' ),
				'saved'        => __( 'Saved', 'clickhive-popup' ),
				'error'        => __( 'Could not save. Please reload and try again.', 'clickhive-popup' ),
			),
		) );
	}

	/* ---------- REST (admins only) ---------- */

	public static function register_routes() {
		$can = function () { return current_user_can( 'manage_options' ); };
		register_rest_route( 'clickhive-popup/v1', '/settings', array(
			'methods'             => 'POST',
			'permission_callback' => $can,
			'callback'            => function ( WP_REST_Request $r ) {
				$ok = ClickHivePopup_Settings::set( (string) $r->get_param( 'key' ), rest_sanitize_boolean( $r->get_param( 'value' ) ) );
				return new WP_REST_Response( array( 'ok' => $ok, 'settings' => ClickHivePopup_Settings::all() ), $ok ? 200 : 400 );
			},
		) );
		register_rest_route( 'clickhive-popup/v1', '/reset', array(
			'methods'             => 'POST',
			'permission_callback' => $can,
			'callback'            => function () {
				return new WP_REST_Response( array( 'ok' => ClickHivePopup_Stats::reset() ), 200 );
			},
		) );
	}

	/* ---------- Page ---------- */

	public static function render() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$ranges = array( 7 => __( '7 days', 'clickhive-popup' ), 30 => __( '30 days', 'clickhive-popup' ), 0 => __( 'All time', 'clickhive-popup' ) );
		$range  = isset( $_GET['range'] ) ? absint( $_GET['range'] ) : 30; // phpcs:ignore WordPress.Security.NonceVerification
		$range  = array_key_exists( $range, $ranges ) ? $range : 30;
		$data   = ClickHivePopup_Stats::summary( $range );
		$t      = $data['totals'];
		$set    = ClickHivePopup_Settings::all();
		$base   = admin_url( 'admin.php?page=' . self::SLUG );
		$rate_w = max( 0, min( 100, $t['rate'] * 2 ) ); // 50% conversion fills the bar.
		$tone   = function ( $rate, $good, $ok ) { return $rate >= $good ? 'good' : ( $rate >= $ok ? 'ok' : 'low' ); };
		?>
		<div class="chp-wrap">
			<header class="chp-header">
				<div class="chp-brand">
					<span class="chp-logo"><?php echo self::svg( 'hive', '#fff' ); // phpcs:ignore ?></span>
					<span class="chp-brand-text"><strong>ClickHive Popup</strong><small><?php echo esc_html( 'v' . CLICKHIVE_POPUP_VERSION ); ?> · ClickHive Marketing</small></span>
				</div>
				<a class="chp-header-link" href="https://clickhivemarketing.com" target="_blank" rel="noopener">clickhivemarketing.com</a>
			</header>

			<?php if ( ! $set['enabled'] ) : ?>
				<div class="chp-notice"><?php esc_html_e( 'Popups are switched off. No popup will open on the site until you turn "Popups" back on below.', 'clickhive-popup' ); ?></div>
			<?php endif; ?>

			<section class="chp-summary">
				<div class="chp-summary-head">
					<h2><?php esc_html_e( 'Popup summary', 'clickhive-popup' ); ?></h2>
					<div class="chp-summary-actions">
						<button type="button" class="chp-btn-ghost" data-chp-reset><?php echo self::svg( 'reset', 'currentColor' ); // phpcs:ignore ?> <?php esc_html_e( 'Reset stats', 'clickhive-popup' ); ?></button>
						<nav class="chp-seg" aria-label="<?php esc_attr_e( 'Date range', 'clickhive-popup' ); ?>">
							<?php foreach ( $ranges as $k => $label ) : ?>
								<a class="<?php echo $k === $range ? 'is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'range', $k, $base ) ); ?>"><?php echo esc_html( $label ); ?></a>
							<?php endforeach; ?>
						</nav>
					</div>
				</div>
				<div class="chp-summary-body">
					<div class="chp-score">
						<div class="chp-score-top">
							<span class="chp-score-label"><?php esc_html_e( 'Signup rate', 'clickhive-popup' ); ?> <i class="chp-tip" title="<?php esc_attr_e( 'Signups divided by popup views.', 'clickhive-popup' ); ?>">i</i></span>
							<span class="chp-score-num"><?php echo esc_html( $t['rate'] ); ?><small>%</small></span>
						</div>
						<div class="chp-bar"><span style="width:<?php echo esc_attr( $rate_w ); ?>%"></span></div>
						<div class="chp-score-meta">
							<span><?php echo self::svg( 'clock', 'currentColor' ); // phpcs:ignore ?> <?php echo esc_html( $range ? sprintf( __( 'Last %d days', 'clickhive-popup' ), $range ) : __( 'All time', 'clickhive-popup' ) ); ?></span>
							<span><?php echo esc_html( sprintf( _n( '%d popup tracked', '%d popups tracked', $t['popups'], 'clickhive-popup' ), $t['popups'] ) ); ?></span>
						</div>
						<p class="chp-score-hint">
							<?php
							echo $set['tracking']
								? esc_html__( 'Counts update as visitors see, close and sign up through your popups.', 'clickhive-popup' )
								: esc_html__( 'Signup Tracking is off, so new activity is not being counted.', 'clickhive-popup' );
							?>
						</p>
					</div>
					<div class="chp-metrics">
						<?php
						$metrics = array(
							array( __( 'Views', 'clickhive-popup' ), number_format_i18n( $t['views'] ), 'neutral', __( 'Times a popup opened.', 'clickhive-popup' ) ),
							array( __( 'Signups', 'clickhive-popup' ), number_format_i18n( $t['signups'] ), $t['signups'] ? 'good' : 'neutral', __( 'Valid form submissions inside a popup.', 'clickhive-popup' ) ),
							array( __( 'Closes', 'clickhive-popup' ), number_format_i18n( $t['closes'] ), 'neutral', __( 'Times a visitor closed a popup.', 'clickhive-popup' ) ),
							array( __( 'Close rate', 'clickhive-popup' ), $t['close_rate'] . '%', $t['views'] ? ( $t['close_rate'] > 80 ? 'low' : ( $t['close_rate'] > 60 ? 'ok' : 'good' ) ) : 'neutral', __( 'Closes divided by views. Lower is better.', 'clickhive-popup' ) ),
							array( __( 'Views today', 'clickhive-popup' ), number_format_i18n( $t['views_today'] ), 'neutral', '' ),
							array( __( 'Signups today', 'clickhive-popup' ), number_format_i18n( $t['signups_today'] ), $t['signups_today'] ? 'good' : 'neutral', '' ),
						);
						foreach ( $metrics as $m ) :
							?>
							<div class="chp-metric">
								<span class="chp-metric-label"><?php echo esc_html( $m[0] ); ?><?php if ( $m[3] ) : ?> <i class="chp-tip" title="<?php echo esc_attr( $m[3] ); ?>">i</i><?php endif; ?></span>
								<span class="chp-pill chp-pill--<?php echo esc_attr( $m[2] ); ?>"><?php echo esc_html( $m[1] ); ?></span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</section>

			<section class="chp-panel">
				<h3><?php esc_html_e( 'Popups', 'clickhive-popup' ); ?></h3>
				<?php if ( ! $data['rows'] ) : ?>
					<div class="chp-empty">
						<?php echo self::svg( 'popup', '#c9a227' ); // phpcs:ignore ?>
						<p><strong><?php esc_html_e( 'No popup activity yet', 'clickhive-popup' ); ?></strong><br><?php esc_html_e( 'Add a ClickHive Popup element in Cornerstone. It appears here after its first view. Visits by logged-in editors are not counted while "Exclude Team Visits" is on.', 'clickhive-popup' ); ?></p>
					</div>
				<?php else : ?>
					<table class="chp-table">
						<thead><tr>
							<th><?php esc_html_e( 'Popup ID', 'clickhive-popup' ); ?></th>
							<th><?php esc_html_e( 'Views', 'clickhive-popup' ); ?></th>
							<th><?php esc_html_e( 'Signups', 'clickhive-popup' ); ?></th>
							<th><?php esc_html_e( 'Signup rate', 'clickhive-popup' ); ?></th>
							<th><?php esc_html_e( 'Closes', 'clickhive-popup' ); ?></th>
							<th><?php esc_html_e( 'Last activity', 'clickhive-popup' ); ?></th>
						</tr></thead>
						<tbody>
						<?php foreach ( $data['rows'] as $r ) : ?>
							<tr>
								<td><code><?php echo esc_html( $r['popup_id'] ); ?></code></td>
								<td><?php echo esc_html( number_format_i18n( $r['views'] ) ); ?></td>
								<td><?php echo esc_html( number_format_i18n( $r['signups'] ) ); ?></td>
								<td><span class="chp-pill chp-pill--<?php echo esc_attr( $r['views'] ? $tone( $r['rate'], 5, 2 ) : 'neutral' ); ?>"><?php echo esc_html( $r['rate'] ); ?>%</span></td>
								<td><?php echo esc_html( number_format_i18n( $r['closes'] ) ); ?></td>
								<td><?php echo esc_html( mysql2date( get_option( 'date_format' ), $r['last_day'] ) ); ?></td>
							</tr>
						<?php endforeach; ?>
						</tbody>
					</table>
				<?php endif; ?>
			</section>

			<section class="chp-cards">
				<?php foreach ( ClickHivePopup_Settings::cards() as $key => $card ) : ?>
					<article class="chp-card<?php echo $set[ $key ] ? ' is-on' : ''; ?>">
						<div class="chp-card-head">
							<span class="chp-card-icon"><?php echo self::svg( $card['icon'], '#1d2327' ); // phpcs:ignore ?></span>
							<div class="chp-card-title">
								<h4><?php echo esc_html( $card['title'] ); ?></h4>
								<div class="chp-tags"><span><?php esc_html_e( 'Applies to', 'clickhive-popup' ); ?></span><?php foreach ( $card['tags'] as $tag ) : ?><b><?php echo esc_html( $tag ); ?></b><?php endforeach; ?></div>
							</div>
							<label class="chp-switch">
								<input type="checkbox" data-chp-setting="<?php echo esc_attr( $key ); ?>" <?php checked( $set[ $key ] ); ?>>
								<span aria-hidden="true"></span>
								<em class="screen-reader-text"><?php echo esc_html( $card['title'] ); ?></em>
							</label>
						</div>
						<div class="chp-card-art"><?php echo self::art( $card['icon'] ); // phpcs:ignore ?></div>
						<p class="chp-card-desc"><?php echo esc_html( $card['desc'] ); ?></p>
						<div class="chp-card-status" data-chp-status><?php echo $set[ $key ] ? esc_html__( 'On', 'clickhive-popup' ) : esc_html__( 'Off', 'clickhive-popup' ); ?></div>
					</article>
				<?php endforeach; ?>
			</section>

			<p class="chp-foot"><?php esc_html_e( 'Triggers, design, cookies and targeting for each popup are set on the element in Cornerstone (Settings tab).', 'clickhive-popup' ); ?></p>
		</div>
		<?php
	}

	/* ---------- Icons & illustrations (inline SVG, no external assets) ---------- */

	/**
	 * Admin menu icon. WordPress only draws data-URI SVGs that declare the SVG
	 * namespace, and it recolours "fill" (hover/active states), so this is a
	 * filled shape: a hexagon ring with a small hexagon in the centre.
	 */
	public static function menu_icon() {
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" width="20" height="20">'
			. '<path fill="#a7aaad" fill-rule="evenodd" d="M10 1l7.8 4.5v9L10 19l-7.8-4.5v-9zM10 3.3L4.2 6.65v6.7L10 16.7l5.8-3.35v-6.7z"/>'
			. '<path fill="#a7aaad" d="M10 6.6l2.95 1.7v3.4L10 13.4l-2.95-1.7V8.3z"/>'
			. '</svg>';
	}

	public static function svg( $name, $color = 'currentColor' ) {
		$c     = esc_attr( $color );
		$paths = array(
			'hive'   => '<path d="M12 2.5l7.8 4.5v9L12 20.5 4.2 16V7z" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linejoin="round"/><path d="M12 8.2l3.3 1.9v3.8L12 15.8l-3.3-1.9v-3.8z" fill="' . $c . '"/>',
			'reset'  => '<path d="M4 12a8 8 0 1 0 2.4-5.7M4 4v4h4" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
			'clock'  => '<circle cx="12" cy="12" r="8.5" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M12 7.5V12l3 2" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round"/>',
			'popup'  => '<rect x="3.5" y="5" width="17" height="14" rx="2" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M7 10h10M7 14h6" stroke="' . $c . '" stroke-width="2" stroke-linecap="round"/>',
			'chart'  => '<path d="M4 20V10M10 20V4M16 20v-7M22 20H2" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round"/>',
			'team'   => '<circle cx="9" cy="8" r="3.2" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M3 19c.8-3.4 3.2-5 6-5s5.2 1.6 6 5" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round"/><path d="M16 5.5a3 3 0 0 1 0 5.6M18 14.5c1.6.7 2.6 2.2 3 4.5" fill="none" stroke="' . $c . '" stroke-width="2" stroke-linecap="round"/>',
			'member' => '<rect x="5" y="10" width="14" height="10" rx="2" fill="none" stroke="' . $c . '" stroke-width="2"/><path d="M8.5 10V7.5a3.5 3.5 0 0 1 7 0V10" fill="none" stroke="' . $c . '" stroke-width="2"/>',
		);
		$inner = isset( $paths[ $name ] ) ? $paths[ $name ] : '';
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">' . $inner . '</svg>';
	}

	private static function art( $name ) {
		$frame = '<rect x="40" y="18" width="160" height="104" rx="8" fill="#fff" stroke="#e2e4e7"/><circle cx="52" cy="28" r="2.5" fill="#dcdcde"/><circle cx="60" cy="28" r="2.5" fill="#dcdcde"/><circle cx="68" cy="28" r="2.5" fill="#dcdcde"/>';
		switch ( $name ) {
			case 'popup':
				$body = $frame . '<rect x="52" y="40" width="136" height="70" rx="4" fill="#f0f0f1"/><rect x="78" y="46" width="84" height="58" rx="6" fill="#fff" stroke="#e7b94a" stroke-width="1.5"/><rect x="86" y="56" width="44" height="6" rx="3" fill="#2a2a25"/><rect x="86" y="68" width="68" height="5" rx="2.5" fill="#dcdcde"/><rect x="86" y="84" width="68" height="10" rx="5" fill="#96dd7e"/><path d="M152 51l5 5m0-5l-5 5" stroke="#077d95" stroke-width="1.6" stroke-linecap="round"/>';
				break;
			case 'chart':
				$body = $frame . '<rect x="62" y="84" width="16" height="26" rx="3" fill="#f3d48a"/><rect x="88" y="66" width="16" height="44" rx="3" fill="#e7b94a"/><rect x="114" y="74" width="16" height="36" rx="3" fill="#f3d48a"/><rect x="140" y="52" width="16" height="58" rx="3" fill="#c98a0b"/><rect x="166" y="62" width="16" height="48" rx="3" fill="#e7b94a"/><path d="M56 110h132" stroke="#dcdcde"/>';
				break;
			case 'team':
				$body = $frame . '<circle cx="96" cy="66" r="12" fill="#f0f0f1" stroke="#c3c4c7"/><path d="M76 104c3-12 11-17 20-17s17 5 20 17" fill="#f0f0f1" stroke="#c3c4c7"/><circle cx="144" cy="70" r="10" fill="#f0f0f1" stroke="#c3c4c7"/><path d="M128 104c2-10 9-14 16-14s14 4 16 14" fill="#f0f0f1" stroke="#c3c4c7"/><circle cx="160" cy="52" r="11" fill="#fff" stroke="#d63638" stroke-width="2"/><path d="M152.5 59.5l15-15" stroke="#d63638" stroke-width="2"/>';
				break;
			case 'member':
			default:
				$body = $frame . '<rect x="52" y="40" width="136" height="70" rx="4" fill="#f0f0f1"/><rect x="100" y="60" width="40" height="32" rx="6" fill="#fff" stroke="#c3c4c7"/><path d="M110 60v-6a10 10 0 0 1 20 0v6" fill="none" stroke="#c3c4c7" stroke-width="2"/><circle cx="120" cy="76" r="4" fill="#e7b94a"/><rect x="62" y="48" width="22" height="22" rx="11" fill="#fff" stroke="#c3c4c7"/><path d="M68 59l3 3 6-6" fill="none" stroke="#00a32a" stroke-width="2" stroke-linecap="round"/>';
		}
		return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 240 140" role="img" aria-hidden="true">' . $body . '</svg>';
	}
}
