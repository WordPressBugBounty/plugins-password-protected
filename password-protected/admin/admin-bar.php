<?php

/**
 * @package     Password Protected
 * @subpackage  Admin Bar
 *
 * Adds an indicator in the admin if Password Protection is enabled.
 */

namespace Password_Protected;

if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

add_action( 'plugins_loaded', array( 'Password_Protected\Admin_Bar', 'load' ), 15 );

class Admin_Bar {

	/**
	 * Load
	 *
	 * @internal  Private. Called via `plugins_loaded` actions.
	 */
	public static function load() {

		add_action( 'wp_enqueue_scripts', array( self::class, 'enqueue_dashicons' ) );
		add_action( 'wp_head', array( self::class, 'styles' ) );
		add_action( 'admin_head', array( self::class, 'styles' ) );
		add_action( 'wp_before_admin_bar_render', array( self::class, 'toolbar_item' ) );

	}

	/**
	 * Ensure Dashicons load on the front end when the admin bar is visible.
	 *
	 * @return void
	 */
	public static function enqueue_dashicons() {

		if ( ! is_admin() && self::allow_current_user() && is_admin_bar_showing() ) {
			wp_enqueue_style( 'dashicons' );
		}

	}

	/**
	 * Toolbar Item
	 *
	 * @internal  Private. Called via `wp_before_admin_bar_render` actions.
	 */
	public static function toolbar_item() {

		global $wp_admin_bar;

		if ( ! self::allow_current_user() || ! $wp_admin_bar instanceof \WP_Admin_Bar ) {
			return;
		}

		$enabled   = self::is_enabled();
		$dashicon  = $enabled ? 'dashicons-lock' : 'dashicons-unlock';
		$title_text = self::get_toolbar_item_title();

		$node = array(
			'id'    => 'password_protected',
			'title' => '<span class="ab-icon ' . esc_attr( $dashicon ) . '" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html( $title_text ) . '</span>',
			'href'  => self::get_toolbar_item_url(),
			'meta'  => array(
				'title' => $title_text,
			),
		);

		// WordPress 7.2+: prefer registered SVG icon when available.
		if ( function_exists( 'wp_is_valid_icon_name' ) ) {
			$svg_icon = $enabled ? 'core-admin/lock' : 'core-admin/unlock';
			if ( wp_is_valid_icon_name( $svg_icon ) ) {
				$node['icon'] = $svg_icon;
			}
		}

		$wp_admin_bar->add_menu( $node );

	}

	/**
	 * Get Toolbar Item URL
	 *
	 * @return  string
	 */
	private static function get_toolbar_item_url() {

		if ( current_user_can( 'manage_options' ) ) {
			return admin_url( 'options-general.php?page=password-protected' );
		}

		return '';

	}

	/**
	 * Get Toolbar Item Title
	 *
	 * @return  string
	 */
	private static function get_toolbar_item_title() {

		if ( self::is_enabled() ) {
			return __( 'Password Protection is enabled.', 'password-protected' );
		}

		return __( 'Password Protection is disabled.', 'password-protected' );

	}

	/**
	 * Styles
	 *
	 * @internal  Private. Called via `wp_head` and `admin_head` actions.
	 */
	public static function styles() {

		if ( self::allow_current_user() ) {

			$background = self::is_enabled() ? '#46b450' : 'transparent';

			?>
			<style type="text/css">
			#wp-admin-bar-password_protected {
				background-color: <?php echo esc_attr( $background ); ?> !important;
			}
			#wp-admin-bar-password_protected > .ab-item {
				color: #fff !important;
			}
			/*
			 * Color both ::before (Dashicons, WP ≤ 7.1) and the element/SVG
			 * (WordPress 7.2+ admin-bar icons) so the indicator stays visible.
			 */
			#wp-admin-bar-password_protected > .ab-item .ab-icon,
			#wp-admin-bar-password_protected > .ab-item .ab-icon:before,
			#wp-admin-bar-password_protected > .ab-item .ab-icon svg {
				color: #fff !important;
				fill: currentColor;
			}
			#wp-admin-bar-password_protected > .ab-item .ab-icon:before {
				font: normal 20px/1 dashicons !important;
				top: 2px;
				margin-right: 0;
				speak: never;
				-webkit-font-smoothing: antialiased;
				-moz-osx-font-smoothing: grayscale;
			}
			#wp-admin-bar-password_protected > .ab-item .ab-icon.dashicons-lock:before {
				content: "\f160";
			}
			#wp-admin-bar-password_protected > .ab-item .ab-icon.dashicons-unlock:before {
				content: "\f528";
			}
			#wp-admin-bar-password_protected:hover > .ab-item {
				background-color: <?php echo esc_attr( $background ); ?> !important;
				color: #fff !important;
			}
			</style>
			<?php

		}

	}

	/**
	 * Allow Current User
	 *
	 * @return  boolean
	 */
	private static function allow_current_user() {

		return is_user_logged_in();

	}

	/**
	 * Is Enabled
	 *
	 * @return  boolean
	 */
	private static function is_enabled() {

		return (bool) get_option( 'password_protected_status' );

	}

}
