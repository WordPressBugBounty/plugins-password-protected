<?php
/**
 * Compatibility functions
 *
 * @package Password Protected
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'password_protected_cookie' ) ) {
	function password_protected_cookie( $case, $args = array() ) {
		$type = get_option( 'password_protected_use_transient', 'default' );
		$k    = false;
		switch ( $case ) {
			case 'set':
				switch ( $type ) {
					case 'something-else':
						
						do_action(
							'password_protected_setting_set_cookie',
							$args['name'],
							$args['data'],
							$args['secure'],
							$args['expire']
						);
						$k = true;
						break;
					case 'transient':
						
						pp_set_transient( $args['name'], $args['data'], $args['expire'] );
						$k = true;
						break;
					case 'default':
					default:
						setcookie( $args['name'], $args['data'], $args['expire'], COOKIEPATH, COOKIE_DOMAIN, $args['secure'], true );
						if ( COOKIEPATH != SITECOOKIEPATH ) {
							setcookie( $args['name'], $args['data'], $args['expire'], SITECOOKIEPATH, COOKIE_DOMAIN, $args['secure'], true );
						}
						$k = true;
						break;
				}
				break;
			case 'delete':
				switch ( $type ) {
					case 'something-else':
						do_action( 'password_protected_setting_delete_cookie', $args['name'] );
						$k = true;
						break;
					
					case 'transient':
						pp_delete_transient( $args['name'] );
						$k = true;
						break;
					
					case 'default':
					default:
						setcookie( $args['name'], ' ', current_time( 'timestamp' ) - 31536000, COOKIEPATH, COOKIE_DOMAIN );
						setcookie( $args['name'], ' ', current_time( 'timestamp' ) - 31536000, SITECOOKIEPATH, COOKIE_DOMAIN );
						$k = true;
						break;
				}
				break;
			case 'get':
			default:
				switch ( $type ) {
					case 'transient':
						$k = pp_get_transient( $args['name'] );
						break;
					case 'something-else':
						$k = apply_filters( 'password_protected_setting_get_cookie', null, $args['name'] );
						break;
					case 'default':
					default:
						if ( isset( $_COOKIE[ $args['name'] ] ) && ! empty( $_COOKIE[ $args['name'] ] ) ) {
							$k = sanitize_text_field( wp_unslash( $_COOKIE[ $args['name'] ] ) );
						}
						break;
				}
				break;
		}
		
		return $k;
	}
}

if ( ! function_exists( 'pp__page_cache_query_arg' ) ) {
	/**
	 * Query argument name used to bust full-page caches.
	 *
	 * @return string
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__page_cache_query_arg() {
		/**
		 * Filters the query argument name for page-cache busting.
		 *
		 * @param string $arg Query argument name.
		 */
		return apply_filters( 'password_protected_page_cache_query_arg', 'password-protected-cache' );
	}
}

if ( ! function_exists( 'pp__generate_page_cache_buster_value' ) ) {
	/**
	 * Generate a dynamic value for the page-cache query argument.
	 *
	 * @return string
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__generate_page_cache_buster_value() {
		return (string) ( wp_rand( 0, 99999 ) + time() );
	}
}

if ( ! function_exists( 'pp__request_has_page_cache_buster' ) ) {
	/**
	 * Whether the current request includes a page-cache buster query arg.
	 *
	 * @return bool
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__request_has_page_cache_buster() {
		$key = pp__page_cache_query_arg();
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Cache-buster presence check only.
		if ( ! isset( $_GET[ $key ] ) ) {
			return false;
		}

		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Cache-buster presence check only.
		$value = sanitize_text_field( wp_unslash( $_GET[ $key ] ) );

		return '' !== $value;
	}
}

if ( ! function_exists( 'pp__url_has_page_cache_buster' ) ) {
	/**
	 * Whether a URL already contains the page-cache buster query argument.
	 *
	 * @param string $url URL to inspect.
	 * @return bool
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__url_has_page_cache_buster( $url ) {
		if ( ! is_string( $url ) || '' === $url ) {
			return false;
		}

		$parsed = wp_parse_url( $url );
		if ( empty( $parsed['query'] ) ) {
			return false;
		}

		$query_vars = array();
		wp_parse_str( $parsed['query'], $query_vars );
		$key        = pp__page_cache_query_arg();

		return isset( $query_vars[ $key ] ) && '' !== (string) $query_vars[ $key ];
	}
}

if ( ! function_exists( 'pp__get_current_request_url' ) ) {
	/**
	 * Build the full URL for the current front-end request.
	 *
	 * @return string
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__get_current_request_url() {
		if ( ! isset( $_SERVER['HTTP_HOST'], $_SERVER['REQUEST_URI'] ) ) {
			return '';
		}

		return esc_url_raw(
			( is_ssl() ? 'https://' : 'http://' ) . sanitize_text_field( wp_unslash( $_SERVER['HTTP_HOST'] ) ) . wp_unslash( $_SERVER['REQUEST_URI'] )
		);
	}
}

if ( ! function_exists( 'pp__add_dynamic_arg' ) ) {
	/**
	 * Append a dynamic query argument to bust full-page caches when enabled.
	 *
	 * @param string $url URL to modify.
	 * @return string
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__add_dynamic_arg( $url ) {
		$is_enabled = get_option( 'pp_enable_dynamic_args', false );
		if ( 'yes' !== $is_enabled ) {
			return $url;
		}

		if ( ! is_string( $url ) ) {
			return $url;
		}

		if ( pp__url_has_page_cache_buster( $url ) ) {
			return $url;
		}

		return add_query_arg(
			pp__page_cache_query_arg(),
			pp__generate_page_cache_buster_value(),
			$url
		);
	}
}

if ( ! function_exists( 'pp__maybe_redirect_for_page_cache' ) ) {
	/**
	 * Redirect first visits to the same URL with a cache-busting query argument.
	 *
	 * @return void
	 */
	// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedFunctionFound -- Legacy public API used by Pro.
	function pp__maybe_redirect_for_page_cache() {
		$is_enabled = get_option( 'pp_enable_dynamic_args', false );
		if ( 'yes' !== $is_enabled ) {
			return;
		}

		if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
			return;
		}

		if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
			return;
		}

		if ( is_customize_preview() ) {
			return;
		}

		$request_method = isset( $_SERVER['REQUEST_METHOD'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_METHOD'] ) ) : '';
		if ( 'POST' === $request_method ) {
			return;
		}

		if ( pp__request_has_page_cache_buster() ) {
			return;
		}

		global $Password_Protected;

		if ( ! isset( $Password_Protected ) || ! is_object( $Password_Protected ) ) {
			return;
		}

		$show_login = apply_filters( 'password_protected_show_login', $Password_Protected->is_active() );
		if ( $Password_Protected->is_user_logged_in() ) {
			$show_login = false;
		}

		if ( ! $show_login ) {
			return;
		}

		$target = pp__get_current_request_url();
		if ( empty( $target ) ) {
			return;
		}

		$target = pp__add_dynamic_arg( $target );
		if ( empty( $target ) || $target === pp__get_current_request_url() ) {
			return;
		}

		nocache_headers();
		$Password_Protected->safe_redirect( $target );
		exit;
	}
}

if ( ! function_exists( 'pp__normalize_redirect_to' ) ) {
	/**
	 * Normalize a redirect target to a validated absolute URL.
	 *
	 * @param string $url      Raw URL or path.
	 * @param string $fallback Fallback when invalid.
	 * @return string
	 */
	function pp__normalize_redirect_to( $url, $fallback = '' ) {
		if ( ! is_string( $url ) || '' === $url ) {
			return $fallback;
		}

		$url = trim( wp_unslash( $url ) );

		if ( '/' === substr( $url, 0, 1 ) && '//' !== substr( $url, 0, 2 ) ) {
			$url = home_url( $url );
		}

		$normalized = esc_url_raw( $url, array( 'http', 'https' ) );

		if ( empty( $normalized ) ) {
			return $fallback;
		}

		return $normalized;
	}
}

if ( ! function_exists( 'pp__get_redirect_to_from_request' ) ) {
	/**
	 * Read redirect_to from the request (single decode, validated).
	 *
	 * @param string $fallback Fallback when missing or invalid.
	 * @return string
	 */
	function pp__get_redirect_to_from_request( $fallback = '' ) {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Redirect target from login flow query args.
		if ( ! isset( $_REQUEST['redirect_to'] ) ) {
			return $fallback;
		}

		$raw = wp_unslash( $_REQUEST['redirect_to'] );
		if ( ! is_string( $raw ) || '' === $raw ) {
			return $fallback;
		}

		$decoded = rawurldecode( $raw );
		if ( str_contains( $decoded, '%3A' ) || str_contains( $decoded, '%2F' ) ) {
			$maybe = rawurldecode( $decoded );
			if ( is_string( $maybe ) && '' !== $maybe ) {
				$decoded = $maybe;
			}
		}

		return pp__normalize_redirect_to( $decoded, $fallback );
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
	}
}

if ( ! function_exists( 'pp__resolve_login_redirect_target' ) ) {
	/**
	 * Resolve final redirect target, unwrapping nested site-lock redirect_to chains.
	 *
	 * @param string $fallback Default destination (e.g. admin_url()).
	 * @return string
	 */
	function pp__resolve_login_redirect_target( $fallback = '' ) {
		if ( '' === $fallback ) {
			$fallback = admin_url();
		}

		$target   = pp__get_redirect_to_from_request( '' );
		$attempts = 0;

		while ( $target && $attempts < 5 ) {
			++$attempts;
			if ( ! str_contains( $target, 'password-protected=login' ) ) {
				break;
			}

			$query = wp_parse_url( $target, PHP_URL_QUERY );
			if ( empty( $query ) ) {
				$target = '';
				break;
			}

			parse_str( $query, $args );
			if ( empty( $args['redirect_to'] ) ) {
				$target = '';
				break;
			}

			$target = pp__normalize_redirect_to( $args['redirect_to'], '' );
		}

		if ( empty( $target ) ) {
			return $fallback;
		}

		return $target;
	}
}

if ( ! function_exists( 'pp__strip_site_lock_query_args' ) ) {
	/**
	 * Remove password-protected login-screen args from a URL (for post-login redirect_to).
	 *
	 * @param string $url URL to clean.
	 * @return string
	 */
	function pp__strip_site_lock_query_args( $url ) {
		if ( ! is_string( $url ) || '' === $url ) {
			return $url;
		}

		$clean = remove_query_arg( array( 'password-protected' ), $url );

		if ( str_contains( $clean, 'password-protected=login' ) ) {
			return pp__resolve_login_redirect_target( home_url( '/' ) );
		}

		return pp__normalize_redirect_to( $clean, home_url( '/' ) );
	}
}
