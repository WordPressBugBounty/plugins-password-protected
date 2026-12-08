<?php
/**
 * Post SMTP sidebar install / activate AJAX handler.
 *
 * @package Password_Protected
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PP_Post_SMTP
 */
class PP_Post_SMTP {

	const USER_META_DISMISS = 'pp_marketing_post_smtp_dismissed';
	const PLUGIN_FILE       = 'post-smtp/postman-smtp.php';

	/**
	 * Register hooks.
	 *
	 * @return void
	 */
	public static function init() {
		add_action( 'wp_ajax_pp_post_smtp_install', array( __CLASS__, 'ajax_install' ) );
		add_action( 'wp_ajax_pp_post_smtp_dismiss', array( __CLASS__, 'ajax_dismiss' ) );
	}

	/**
	 * Whether the current user may install plugins.
	 *
	 * @return bool
	 */
	public static function user_can_manage() {
		if ( is_multisite() && ! is_main_site() ) {
			return false;
		}

		return current_user_can( 'install_plugins' ) && current_user_can( 'activate_plugins' );
	}

	/**
	 * Plugin state: missing, inactive, active.
	 *
	 * @return string
	 */
	public static function get_state() {
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		if ( self::is_active() ) {
			return 'active';
		}

		$plugins = get_plugins();
		if ( isset( $plugins[ self::PLUGIN_FILE ] ) ) {
			return 'inactive';
		}

		return 'missing';
	}

	/**
	 * @return bool
	 */
	public static function is_active() {
		return is_plugin_active( self::PLUGIN_FILE );
	}

	/**
	 * @return bool
	 */
	public static function is_dismissed() {
		return (bool) get_user_meta( get_current_user_id(), self::USER_META_DISMISS, true );
	}

	/**
	 * Best Post SMTP admin URL (wizard on fresh activate, else dashboard).
	 *
	 * @return string
	 */
	public static function get_admin_url() {
		// Fresh activate / first-run wizard (Post SMTP sets this option on activation).
		if ( get_option( 'post_smtp_activation_redirect' ) ) {
			return admin_url( 'admin.php?page=postman/configuration_wizard' );
		}

		// Prefer dashboard when the menu capability is available.
		if ( current_user_can( 'manage_postman_smtp' ) || current_user_can( 'manage_options' ) ) {
			return admin_url( 'admin.php?page=postman' );
		}

		return admin_url( 'plugins.php' );
	}

	/**
	 * Post SMTP only registers its admin UI for users with manage_postman_smtp.
	 * AJAX activate can leave role caps / current-user cache stale — ensure both.
	 *
	 * @return void
	 */
	public static function ensure_admin_capability() {
		$caps = array( 'manage_postman_smtp', 'manage_postman_logs' );

		$role = get_role( 'administrator' );
		if ( $role ) {
			foreach ( $caps as $cap ) {
				if ( ! $role->has_cap( $cap ) ) {
					$role->add_cap( $cap );
				}
			}
		}

		$user = wp_get_current_user();
		if ( $user && $user->exists() ) {
			foreach ( $caps as $cap ) {
				if ( ! $user->has_cap( $cap ) ) {
					$user->add_cap( $cap );
				}
			}
			clean_user_cache( $user->ID );
		}
	}

	/**
	 * Install and activate Post SMTP.
	 *
	 * @return void
	 */
	public static function ajax_install() {
		check_ajax_referer( 'pp_post_smtp', 'nonce' );

		if ( ! self::user_can_manage() ) {
			wp_send_json_error( array( 'message' => __( 'Sorry, you are not allowed to install plugins.', 'password-protected' ) ), 403 );
		}

		if ( self::is_active() ) {
			self::ensure_admin_capability();
			wp_send_json_success(
				array(
					'state'     => 'active',
					'admin_url' => self::get_admin_url(),
				)
			);
		}

		if ( ! function_exists( 'plugins_api' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin-install.php';
		}
		if ( ! class_exists( 'Plugin_Upgrader' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
		}
		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		$plugins = get_plugins();
		if ( isset( $plugins[ self::PLUGIN_FILE ] ) ) {
			$activated = activate_plugin( self::PLUGIN_FILE, '', false, true );
			if ( is_wp_error( $activated ) ) {
				wp_send_json_error( array( 'message' => $activated->get_error_message() ) );
			}
			self::ensure_admin_capability();
			wp_send_json_success(
				array(
					'state'     => 'active',
					'admin_url' => self::get_admin_url(),
				)
			);
		}

		if ( ! isset( $plugins[ self::PLUGIN_FILE ] ) ) {
			$api = plugins_api(
				'plugin_information',
				array(
					'slug'   => 'post-smtp',
					'fields' => array(
						'sections' => false,
					),
				)
			);

			if ( is_wp_error( $api ) ) {
				wp_send_json_error( array( 'message' => $api->get_error_message() ) );
			}

			$upgrader  = new Plugin_Upgrader( new WP_Ajax_Upgrader_Skin() );
			$installed = $upgrader->install( $api->download_link );

			if ( is_wp_error( $installed ) ) {
				wp_send_json_error( array( 'message' => $installed->get_error_message() ) );
			}

			if ( ! $installed ) {
				wp_send_json_error( array( 'message' => __( 'Installation failed.', 'password-protected' ) ) );
			}
		}

		$activated = activate_plugin( self::PLUGIN_FILE, '', false, true );

		if ( is_wp_error( $activated ) ) {
			wp_send_json_error( array( 'message' => $activated->get_error_message() ) );
		}

		self::ensure_admin_capability();
		wp_send_json_success(
			array(
				'state'     => 'active',
				'admin_url' => self::get_admin_url(),
			)
		);
	}

	/**
	 * Dismiss Post SMTP card for current user.
	 *
	 * @return void
	 */
	public static function ajax_dismiss() {
		check_ajax_referer( 'pp_post_smtp', 'nonce' );

		if ( ! is_user_logged_in() ) {
			wp_send_json_error( array( 'message' => __( 'Not logged in.', 'password-protected' ) ), 403 );
		}

		update_user_meta( get_current_user_id(), self::USER_META_DISMISS, 1 );

		wp_send_json_success();
	}
}