<?php
/**
 * Marketing module bootstrap.
 *
 * @package Password_Protected
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PP_Marketing
 */
class PP_Marketing {

	/**
	 * @var PP_Marketing_Sidebar|null
	 */
	protected static $sidebar = null;

	/**
	 * Bootstrap marketing UI.
	 *
	 * @return void
	 */
	public static function init() {
		require_once PASSWORD_PROTECTED_DIR . 'admin/marketing/class-pp-promo-registry.php';
		require_once PASSWORD_PROTECTED_DIR . 'admin/marketing/class-pp-promo-screen.php';
		require_once PASSWORD_PROTECTED_DIR . 'admin/marketing/class-pp-post-smtp.php';
		require_once PASSWORD_PROTECTED_DIR . 'admin/marketing/class-pp-marketing-sidebar.php';

		// Sidebar + Post SMTP stay available when Pro is active.
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'enqueue_assets' ), 20 );
		PP_Post_SMTP::init();
		self::$sidebar = new PP_Marketing_Sidebar();

		// Free promo screens / mirrored Pro tabs only when upsell banner is allowed.
		if ( apply_filters( 'password_protected_show_banner', true ) ) {
			add_filter( 'password_protected_setting_tabs', array( __CLASS__, 'extend_setting_tabs' ), 10 );
			self::register_promo_hooks();
		}
	}

	/**
	 * Add Pro tab structure (mirrors Pro without help/getpro top nav).
	 *
	 * @param array<string, array<string, mixed>> $tabs Existing tabs.
	 * @return array<string, array<string, mixed>>
	 */
	public static function extend_setting_tabs( $tabs ) {
		// Figma order: Exclude → Protected Page Content → Bypass URL → Cache Issue → Custom Error Message.
		if ( isset( $tabs['advanced'] ) ) {
			$existing_advanced = isset( $tabs['advanced']['sub-tabs'] ) && is_array( $tabs['advanced']['sub-tabs'] )
				? $tabs['advanced']['sub-tabs']
				: array();

			$tabs['advanced']['sub-tabs'] = array_merge(
				array(
					'exclude-from-protection' => array(
						'title' => __( 'Exclude From Protection', 'password-protected' ),
						'slug'  => 'exclude-from-protection',
					),
				),
				array_intersect_key(
					$existing_advanced,
					array( 'password-protected-page-description' => true )
				),
				array(
					'bypass-url' => array(
						'title' => __( 'Bypass URL', 'password-protected' ),
						'slug'  => 'bypass-url',
					),
				),
				array_intersect_key(
					$existing_advanced,
					array( 'cache-issue' => true )
				),
				array(
					'custom-error-message' => array(
						'title' => __( 'Custom Error Message', 'password-protected' ),
						'slug'  => 'custom-error-message',
					),
				)
			);
		}

		// Figma order: Whitelist → Captcha → WP-Admin Protection → Attempt Limitation.
		if ( isset( $tabs['security'] ) ) {
			$existing_security = isset( $tabs['security']['sub-tabs'] ) && is_array( $tabs['security']['sub-tabs'] )
				? $tabs['security']['sub-tabs']
				: array();

			$tabs['security']['sub-tabs'] = array_merge(
				array(
					'whitelist-user-role' => array(
						'title' => __( 'Whitelist User Role', 'password-protected' ),
						'slug'  => 'whitelist-user-role',
					),
				),
				array_intersect_key(
					$existing_security,
					array( 'all-captchas' => true )
				),
				array(
					'wp-admin-protection' => array(
						'title' => __( 'WP-Admin Protection', 'password-protected' ),
						'slug'  => 'wp-admin-protection',
					),
					'attempt-limitation'  => array(
						'title' => __( 'Attempt Limitation', 'password-protected' ),
						'slug'  => 'attempt-limitation',
					),
				)
			);
		}

		$manage_passwords = array(
			'title'    => __( 'Multiple Passwords', 'password-protected' ),
			'slug'     => 'manage_passwords',
			'icon'     => 'dashicons-lock',
			'sub-tabs' => array(
				'manage-passwords'        => array(
					'title' => __( 'Manage Passwords', 'password-protected' ),
					'slug'  => 'manage-passwords',
				),
				'expiration-usage-limits' => array(
					'title' => __( 'Expiration & Usage Limits', 'password-protected' ),
					'slug'  => 'expiration-usage-limits',
				),
			),
		);

		$content_protection = array(
			'title'    => __( 'Content Protection', 'password-protected' ),
			'slug'     => 'content-protection',
			'icon'     => 'dashicons-shield',
			'sub-tabs' => array(
				'posts-pages'          => array(
					'title' => __( 'Posts & Pages', 'password-protected' ),
					'slug'  => 'posts-pages',
				),
				'post-type-protection' => array(
					'title' => __( 'Post Type Protection', 'password-protected' ),
					'slug'  => 'post-type-protection',
				),
				'taxonomy-protection'  => array(
					'title' => __( 'Taxonomy Protection', 'password-protected' ),
					'slug'  => 'taxonomy-protection',
				),
				'partial-content'      => array(
					'title' => __( 'Partial Content Protection', 'password-protected' ),
					'slug'  => 'partial-content',
				),
			),
		);

		$integrations = array(
			'title'    => __( 'Integrations', 'password-protected' ),
			'slug'     => 'integrations',
			'icon'     => 'dashicons-admin-plugins',
			'sub-tabs' => array(
				'woocommerce'   => array(
					'title' => __( 'WooCommerce', 'password-protected' ),
					'slug'  => 'woocommerce',
				),
				'gravity-forms' => array(
					'title' => __( 'Gravity Forms', 'password-protected' ),
					'slug'  => 'gravity-forms',
				),
			),
		);

		$protected_screen = array(
			'title' => __( 'Customize', 'password-protected' ),
			'slug'  => 'protected-screen',
			'icon'  => 'dashicons-art',
		);

		$request_password = array(
			'title' => __( 'Password Request', 'password-protected' ),
			'slug'  => 'request-password',
			'icon'  => 'dashicons-email-alt',
		);

		$getpro = array(
			'title'         => __( 'Get Premium', 'password-protected' ),
			'slug'          => 'getpro',
			'icon'          => 'dashicons-superhero-alt',
			'hide_from_nav' => true,
		);

		// Figma top-tab order: General, Advanced, Multiple Passwords, Integrations,
		// Content Protection, Security, Logs, Customize, Password Request.
		$ordered = array();
		foreach ( array( 'general', 'advanced' ) as $key ) {
			if ( isset( $tabs[ $key ] ) ) {
				$ordered[ $key ] = $tabs[ $key ];
			}
		}
		$ordered['manage_passwords']    = $manage_passwords;
		$ordered['integrations']        = $integrations;
		$ordered['content-protection']  = $content_protection;
		foreach ( array( 'security', 'logs' ) as $key ) {
			if ( isset( $tabs[ $key ] ) ) {
				$ordered[ $key ] = $tabs[ $key ];
			}
		}
		$ordered['protected-screen'] = $protected_screen;
		$ordered['request-password'] = $request_password;
		$ordered['getpro']           = $getpro;

		foreach ( $tabs as $key => $tab ) {
			if ( ! isset( $ordered[ $key ] ) ) {
				$ordered[ $key ] = $tab;
			}
		}

		return $ordered;
	}

	/**
	 * Register content hooks for promo screens.
	 *
	 * @return void
	 */
	public static function register_promo_hooks() {
		foreach ( PP_Promo_Registry::get_features() as $feature ) {
			if ( empty( $feature['type'] ) || 'promo' !== $feature['type'] ) {
				continue;
			}

			$tab     = isset( $feature['tab'] ) ? $feature['tab'] : '';
			$sub_tab = isset( $feature['sub_tab'] ) ? $feature['sub_tab'] : null;

			if ( empty( $tab ) ) {
				continue;
			}

			if ( null === $sub_tab || '' === $sub_tab ) {
				add_action(
					'password_protected_tab_' . $tab . '_content',
					static function () use ( $feature ) {
						if ( 'getpro' === $feature['tab'] ) {
							PP_Promo_Screen::render_get_pro_banner();
						} else {
							PP_Promo_Screen::render( $feature );
						}
					}
				);
				continue;
			}

			add_action(
				'password_protected_subtab_' . $sub_tab . '_content',
				static function () use ( $feature ) {
					PP_Promo_Screen::render( $feature );
				}
			);
		}
	}

	/**
	 * Enqueue marketing CSS/JS on plugin admin screens.
	 *
	 * @param string $hook Page hook.
	 * @return void
	 */
	public static function enqueue_assets( $hook ) {
		if ( 'settings_page_password-protected' !== $hook && 'toplevel_page_password-protected' !== $hook ) {
			return;
		}

		global $Password_Protected;

		$marketing_css = PASSWORD_PROTECTED_DIR . 'assets/css/marketing.css';
		$marketing_js  = PASSWORD_PROTECTED_DIR . 'assets/js/marketing.js';

		wp_enqueue_style(
			'password-protected-marketing',
			PASSWORD_PROTECTED_URL . 'assets/css/marketing.css',
			array( 'password-protected-page-script' ),
			(string) ( file_exists( $marketing_css ) ? filemtime( $marketing_css ) : $Password_Protected->version )
		);

		wp_enqueue_script(
			'password-protected-marketing',
			PASSWORD_PROTECTED_URL . 'assets/js/marketing.js',
			array( 'jquery' ),
			(string) ( file_exists( $marketing_js ) ? filemtime( $marketing_js ) : $Password_Protected->version ),
			true
		);

		wp_localize_script(
			'password-protected-marketing',
			'ppMarketing',
			array(
				'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
				'nonce'           => wp_create_nonce( 'pp_post_smtp' ),
				'iconsBase'       => PASSWORD_PROTECTED_URL . 'assets/images/marketing/icons/',
				'postSmtpAdminUrl'=> class_exists( 'PP_Post_SMTP', false ) ? PP_Post_SMTP::get_admin_url() : admin_url( 'admin.php?page=postman' ),
				'i18n'            => array(
					'copied'         => __( 'Copied!', 'password-protected' ),
					'copyFailed'     => __( 'Could not copy.', 'password-protected' ),
					'installing'     => __( 'Installing…', 'password-protected' ),
					'activating'     => __( 'Activating…', 'password-protected' ),
					'installError'   => __( 'Something went wrong. Try again.', 'password-protected' ),
					'goToPostSmtp'   => __( 'Go to Post SMTP', 'password-protected' ),
					'activeDesc'     => __( 'Password requests and access emails are sent through Post SMTP.', 'password-protected' ),
					'activeBadge'    => __( 'Active', 'password-protected' ),
					'enlarge'        => __( 'Enlarge screenshot', 'password-protected' ),
					'close'          => __( 'Close', 'password-protected' ),
					'prev'           => __( 'Previous screenshot', 'password-protected' ),
					'next'           => __( 'Next screenshot', 'password-protected' ),
				),
			)
		);
	}

	/**
	 * Redirect URL after login inline Pro row for General settings.
	 *
	 * @return void
	 */
	public static function render_general_redirect_pro_row() {
		if ( ! apply_filters( 'password_protected_show_banner', true ) ) {
			return;
		}

		echo '<table class="form-table pp-promo-general-extras" role="presentation"><tbody>';
		PP_Promo_Screen::render_inline_pro_row(
			array(
				'label'       => __( 'Redirect URL after login', 'password-protected' ),
				'placeholder' => __( 'Send visitors to a page after login', 'password-protected' ),
				'description' => __( 'Enter the page visitors land on after they log in.', 'password-protected' ),
				'upgrade_url' => PP_Promo_Registry::URL_REDIRECT_AFTER_LOGIN_UPGRADE,
				'layout'      => 'bar',
			)
		);
		echo '</tbody></table>';
	}
}