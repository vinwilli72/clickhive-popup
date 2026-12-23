<?php
defined( 'ABSPATH' ) || exit;

/**
 * Server-side display conditions.
 * Logic: INCLUDE rules are OR'ed (empty = whole site). AUDIENCE filters
 * (login state, roles, cart) are AND'ed on top. EXCLUDE rules always win.
 * Note: with full-page caching, user/cart-based conditions are evaluated at cache time.
 */
class ClickHivePopup_Conditions {

	public static function to_list( $v ) {
		$a = is_array( $v ) ? $v : explode( ',', (string) $v );
		return array_values( array_filter( array_map( 'trim', array_map( 'strval', $a ) ), 'strlen' ) );
	}

	public static function rule_choices() {
		return array(
			'all'          => __( 'Entire website', 'clickhive-popup' ),
			'home'         => __( 'Homepage', 'clickhive-popup' ),
			'pages'        => __( 'All pages', 'clickhive-popup' ),
			'posts'        => __( 'All posts', 'clickhive-popup' ),
			'archives'     => __( 'Archives', 'clickhive-popup' ),
			'search'       => __( 'Search results', 'clickhive-popup' ),
			'404'          => __( '404 page', 'clickhive-popup' ),
			'woo_product'  => __( 'WooCommerce products', 'clickhive-popup' ),
			'woo_category' => __( 'WooCommerce product categories', 'clickhive-popup' ),
			'woo_cart'     => __( 'WooCommerce cart', 'clickhive-popup' ),
			'woo_checkout' => __( 'WooCommerce checkout', 'clickhive-popup' ),
		);
	}

	private static function rule( $r ) {
		switch ( $r ) {
			case 'all':          return true;
			case 'home':         return is_front_page() || is_home();
			case 'pages':        return is_page();
			case 'posts':        return is_singular( 'post' );
			case 'archives':     return is_archive();
			case 'search':       return is_search();
			case '404':          return is_404();
			case 'woo_product':  return function_exists( 'is_product' ) && is_product();
			case 'woo_category': return function_exists( 'is_product_category' ) && is_product_category();
			case 'woo_cart':     return function_exists( 'is_cart' ) && is_cart();
			case 'woo_checkout': return function_exists( 'is_checkout' ) && is_checkout();
		}
		return false;
	}

	private static function ids_match( $ids ) {
		$ids = array_map( 'absint', $ids );
		$cur = (int) get_queried_object_id();
		return $cur && in_array( $cur, $ids, true );
	}

	private static function terms_match( $slugs ) {
		if ( ! $slugs ) {
			return false;
		}
		if ( is_singular() ) {
			$post = get_queried_object();
			if ( ! $post instanceof WP_Post ) {
				return false;
			}
			foreach ( get_object_taxonomies( $post->post_type ) as $tax ) {
				if ( has_term( $slugs, $tax, $post ) ) {
					return true;
				}
			}
			return false;
		}
		$obj = get_queried_object();
		return $obj instanceof WP_Term && in_array( $obj->slug, $slugs, true );
	}

	public static function passes( $d ) {
		// Include group (OR).
		$inc   = self::to_list( isset( $d['cond_include'] ) ? $d['cond_include'] : '' );
		$ids   = self::to_list( isset( $d['cond_ids'] ) ? $d['cond_ids'] : '' );
		$types = self::to_list( isset( $d['cond_types'] ) ? $d['cond_types'] : '' );
		$terms = self::to_list( isset( $d['cond_terms'] ) ? $d['cond_terms'] : '' );

		$has_rules = $inc || $ids || $types || $terms;
		$ok = ! $has_rules;
		if ( $has_rules ) {
			foreach ( $inc as $r ) {
				if ( self::rule( $r ) ) { $ok = true; break; }
			}
			if ( ! $ok && $ids && self::ids_match( $ids ) ) { $ok = true; }
			if ( ! $ok && $types && is_singular( array_map( 'sanitize_key', $types ) ) ) { $ok = true; }
			if ( ! $ok && $terms && self::terms_match( array_map( 'sanitize_title', $terms ) ) ) { $ok = true; }
		}
		if ( ! $ok ) {
			return false;
		}

		// Exclude (wins).
		foreach ( self::to_list( isset( $d['cond_exclude'] ) ? $d['cond_exclude'] : '' ) as $r ) {
			if ( self::rule( $r ) ) { return false; }
		}
		$ex_ids = self::to_list( isset( $d['cond_exclude_ids'] ) ? $d['cond_exclude_ids'] : '' );
		if ( $ex_ids && self::ids_match( $ex_ids ) ) { return false; }

		// Audience (AND).
		$login = isset( $d['cond_login'] ) ? $d['cond_login'] : 'any';
		if ( 'in' === $login && ! is_user_logged_in() ) { return false; }
		if ( 'out' === $login && is_user_logged_in() ) { return false; }

		$roles = array_map( 'sanitize_key', self::to_list( isset( $d['cond_roles'] ) ? $d['cond_roles'] : '' ) );
		if ( $roles ) {
			$user = wp_get_current_user();
			if ( ! $user || ! array_intersect( $roles, (array) $user->roles ) ) { return false; }
		}

		$cart = isset( $d['cond_cart'] ) ? $d['cond_cart'] : 'any';
		if ( in_array( $cart, array( 'has', 'empty' ), true ) ) {
			if ( ! function_exists( 'WC' ) || ! WC() || ! WC()->cart ) { return false; }
			$empty = WC()->cart->is_empty();
			if ( 'has' === $cart && $empty ) { return false; }
			if ( 'empty' === $cart && ! $empty ) { return false; }
		}
		return true;
	}
}
