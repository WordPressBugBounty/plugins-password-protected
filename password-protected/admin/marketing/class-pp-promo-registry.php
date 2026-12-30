<?php
/**
 * Promo feature registry and UTM URL helpers.
 *
 * @package Password_Protected
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PP_Promo_Registry
 */
class PP_Promo_Registry {

	const URL_GET_PRO_UPGRADE = 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=get-pro_upgrade-button';

	const URL_SUBMENU_GET_PRO = 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=get-pro_menu-button';

	const URL_SIDEBAR_CACHING_DOCS = 'https://passwordprotectedwp.com/docs/free/how-to-fix-the-cache-issue-with-password-protection/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=sidebar_caching-documentation';

	const URL_REDIRECT_AFTER_LOGIN_UPGRADE = 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=redirect-after-login_upgrade-button';

	const URL_HCAPTCHA_UPGRADE = 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=hcaptcha_upgrade-button';

	const URL_TURNSTILE_UPGRADE = 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=turnstile_upgrade-button';

	/**
	 * Build pricing URL with utm_content.
	 *
	 * @param string $utm_content UTM content token (without full query).
	 * @return string
	 */
	public static function get_upgrade_url( $utm_content ) {
		return 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=' . rawurlencode( $utm_content );
	}

	/**
	 * All promo features keyed by id.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function get_features() {
		$features = array(
			'exclude_content'     => array(
				'id'              => 'exclude_content',
				'title'           => __( 'Exclude Pages, Posts & Products', 'password-protected' ),
				'tab'             => 'advanced',
				'sub_tab'         => 'exclude-from-protection',
				'icon'            => 'dashicons-hidden',
				'feature_icon'     => 'feature-globe',
				'heading'         => __( 'Exclude content from sitewide protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Exclude pages like Contact or Pricing', 'password-protected' ),
					__( 'Share single blog posts publicly', 'password-protected' ),
					__( 'Exclude whole post types at once', 'password-protected' ),
					__( 'Keep search and archive pages public', 'password-protected' ),
					__( 'Hide protected content from search', 'password-protected' ),
					__( 'Pick content from dropdowns, no code', 'password-protected' ),
				),
				'screenshot_dir'  => '01-Exclude-Pages-Posts-Products',
				'screenshot_captions' => array(
					__( 'Advanced › Exclude From Protection: Contact and Pricing stay public', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=exclude-content_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/exclude-pages-posts-and-post-types/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=exclude-content_documentation',
				'type'            => 'promo',
			),
			'bypass_links'        => array(
				'id'              => 'bypass_links',
				'title'           => __( 'Secure Bypass Links', 'password-protected' ),
				'tab'             => 'advanced',
				'sub_tab'         => 'bypass-url',
				'icon'            => 'dashicons-admin-links',
				'feature_icon'     => 'feature-link',
				'heading'         => __( 'Bypass link features', 'password-protected' ),
				'bullets'         => array(
					__( 'Bypass link for any password', 'password-protected' ),
					__( 'Links for pages, posts and products', 'password-protected' ),
					__( 'One master link for the whole site', 'password-protected' ),
					__( 'Copy links from the passwords table', 'password-protected' ),
					__( 'Links expire with their password', 'password-protected' ),
					__( 'Share access without sharing passwords', 'password-protected' ),
				),
				'screenshot_dir'  => '02-Secure-Bypass-Links',
				'screenshot_captions' => array(
					__( 'Advanced › Bypass URL: one link for the whole site', 'password-protected' ),
					__( 'Bypass URL column in the passwords table', 'password-protected' ),
					__( 'Enable Bypass URL when you add a password', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=bypass-links_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/bypass-url/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=bypass-links_documentation',
				'type'            => 'promo',
			),
			'unlimited_passwords' => array(
				'id'              => 'unlimited_passwords',
				'title'           => __( 'Manage Unlimited Passwords', 'password-protected' ),
				'tab'             => 'manage_passwords',
				'sub_tab'         => 'manage-passwords',
				'icon'            => 'dashicons-lock',
				'feature_icon'     => 'feature-key-round',
				'heading'         => __( 'Multiple password management', 'password-protected' ),
				'bullets'         => array(
					__( 'Unlimited passwords for the site', 'password-protected' ),
					__( 'One-click password generator on pages', 'password-protected' ),
					__( 'Uses, expiry and status in one table', 'password-protected' ),
					__( 'Deactivate one password, keep others working', 'password-protected' ),
					__( 'Redirect each password after login', 'password-protected' ),
					__( 'Bulk import and export via CSV', 'password-protected' ),
				),
				'screenshot_dir'  => '03-Manage-Unlimited-Passwords',
				'screenshot_captions' => array(
					__( 'All passwords with uses, expiry, status and shortcode', 'password-protected' ),
					__( 'Add New Password: usage limit, expiry, status, redirect', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=unlimited-passwords_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/manage-multiple-websites/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=unlimited-passwords_documentation',
				'type'            => 'promo',
			),
			'expiration_usage'    => array(
				'id'              => 'expiration_usage',
				'title'           => __( 'Password Expiration & Usage Limits', 'password-protected' ),
				'tab'             => 'manage_passwords',
				'sub_tab'         => 'expiration-usage-limits',
				'icon'            => 'dashicons-clock',
				'feature_icon'     => 'feature-timer',
				'heading'         => __( 'Password expiry and usage limits', 'password-protected' ),
				'bullets'         => array(
					__( 'Set an expiry date per password', 'password-protected' ),
					__( 'Limit uses per password', 'password-protected' ),
					__( 'Create single-use, one-time passwords', 'password-protected' ),
					__( 'See uses left for every password', 'password-protected' ),
				),
				'screenshot_dir'  => '04-Password-Expiration-Usage-Limits',
				'screenshot_captions' => array(
					__( 'Usage Limit and Password Expiry on each password', 'password-protected' ),
					__( 'Uses and expiry for every password', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=expiration-usage-limits_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/manage-multiple-websites/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=unlimited-passwords_documentation',
				'type'            => 'promo',
			),
			'specific_posts_pages' => array(
				'id'              => 'specific_posts_pages',
				'title'           => __( 'Protect Specific Posts & Pages', 'password-protected' ),
				'tab'             => 'content-protection',
				'sub_tab'         => 'posts-pages',
				'icon'            => 'dashicons-admin-page',
				'feature_icon'     => 'feature-file-lock',
				'heading'         => __( 'Page and post password protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Protect from the Pages or Posts list', 'password-protected' ),
					__( 'See locked items at a glance', 'password-protected' ),
					__( 'Enable protection inside the editor', 'password-protected' ),
					__( 'Separate passwords for each page', 'password-protected' ),
					__( 'Usage limit, expiry and bypass link', 'password-protected' ),
					__( 'Bulk import passwords via CSV', 'password-protected' ),
				),
				'screenshot_dir'  => '05-Protect-Specific-Posts-Pages',
				'screenshot_captions' => array(
					__( 'Password Protection column in the Pages list', 'password-protected' ),
					__( 'Manage passwords for one page', 'password-protected' ),
					__( 'Visitors see the password form on that page', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=specific-posts-pages_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/post-and-page-protection/password-protect-pages-from-pages-list/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=specific-posts-pages_documentation',
				'type'            => 'promo',
			),
			'custom_post_types'   => array(
				'id'              => 'custom_post_types',
				'title'           => __( 'Protect Custom Post Types', 'password-protected' ),
				'tab'             => 'content-protection',
				'sub_tab'         => 'post-type-protection',
				'icon'            => 'dashicons-admin-post',
				'feature_icon'     => 'feature-layers',
				'heading'         => __( 'Custom post type protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Protect any registered post type', 'password-protected' ),
					__( 'Global mode locks every item, new ones too', 'password-protected' ),
					__( 'Individual mode protects items one by one', 'password-protected' ),
					__( 'Passwords with limits and expiry per item', 'password-protected' ),
				),
				'screenshot_dir'  => '06-Protect-Custom-Post-Types',
				'screenshot_captions' => array(
					__( 'Post Type Protection: Global or Individual per post type', 'password-protected' ),
					__( 'Individual mode adds Protect to each item', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=custom-post-types_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/post-and-page-protection/how-to-secure-all-posts-and-pages/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=custom-post-types_documentation',
				'type'            => 'promo',
			),
			'categories_taxonomies' => array(
				'id'              => 'categories_taxonomies',
				'title'           => __( 'Protect Categories & Taxonomies', 'password-protected' ),
				'tab'             => 'content-protection',
				'sub_tab'         => 'taxonomy-protection',
				'icon'            => 'dashicons-category',
				'feature_icon'     => 'feature-tag',
				'heading'         => __( 'Category and taxonomy protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Lock categories and tags', 'password-protected' ),
					__( 'Posts in a locked category stay protected', 'password-protected' ),
					__( 'Set passwords on the Categories screen', 'password-protected' ),
					__( 'Usage limits and expiry per password', 'password-protected' ),
					__( 'Bypass links for protected categories', 'password-protected' ),
					__( 'Keep other categories public', 'password-protected' ),
				),
				'screenshot_dir'  => '07-Protect-Categories-Taxonomies',
				'screenshot_captions' => array(
					__( 'Taxonomy Protection: choose categories and tags', 'password-protected' ),
					__( 'Category passwords with usage limit, expiry and bypass', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=categories-taxonomies_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/password-protect-individual-posts/how-to-secure-a-category-or-taxonomy/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=categories-taxonomies_documentation',
				'type'            => 'promo',
			),
			'partial_content'     => array(
				'id'              => 'partial_content',
				'title'           => __( 'Partial Content Protection', 'password-protected' ),
				'tab'             => 'content-protection',
				'sub_tab'         => 'partial-content',
				'icon'            => 'dashicons-editor-break',
				'feature_icon'     => 'feature-blocks',
				'heading'         => __( 'Partial content protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Lock sections with a shortcode', 'password-protected' ),
					__( 'Blocks for Gutenberg, Elementor, Beaver Builder', 'password-protected' ),
					__( 'Keep teaser text public', 'password-protected' ),
					__( 'Different passwords per section', 'password-protected' ),
					__( 'Inline form keeps your page design', 'password-protected' ),
				),
				'screenshot_dir'  => '08-Partial-Content-Protection',
				'screenshot_captions' => array(
					__( 'Content Protection › Partial Content Protection', 'password-protected' ),
					__( 'Locked section with public text above it', 'password-protected' ),
					__( 'The section after the right password', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=partial-content_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/partial-content-protection/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=partial-content_documentation',
				'type'            => 'promo',
			),
			'whitelist_roles'     => array(
				'id'              => 'whitelist_roles',
				'title'           => __( 'Whitelist User Roles', 'password-protected' ),
				'tab'             => 'security',
				'sub_tab'         => 'whitelist-user-role',
				'icon'            => 'dashicons-groups',
				'feature_icon'     => 'feature-users',
				'heading'         => __( 'Role-based access', 'password-protected' ),
				'bullets'         => array(
					__( 'Whitelist any role, including custom roles', 'password-protected' ),
					__( 'Whitelisted users skip the password', 'password-protected' ),
					__( 'Other visitors still see the lock screen', 'password-protected' ),
					__( 'Optional link to the WordPress login', 'password-protected' ),
				),
				'screenshot_dir'  => '10-Whitelist-User-Roles',
				'screenshot_captions' => array(
					__( 'Security › Whitelist User Role', 'password-protected' ),
					__( 'Your login link text on the password screen', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=whitelist-user-roles_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/whitelist-specific-user-roles/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=whitelist-user-roles_documentation',
				'type'            => 'promo',
			),
			'wp_admin_protection' => array(
				'id'              => 'wp_admin_protection',
				'title'           => __( 'Protect WordPress Login Page', 'password-protected' ),
				'tab'             => 'security',
				'sub_tab'         => 'wp-admin-protection',
				'icon'            => 'dashicons-shield',
				'feature_icon'     => 'feature-log-in',
				'heading'         => __( 'wp-admin login protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Extra password before wp-login.php', 'password-protected' ),
					__( 'Turn it on with one toggle', 'password-protected' ),
					__( 'Remember Me for a set number of days', 'password-protected' ),
					__( 'Optional Forgot Password recovery email', 'password-protected' ),
				),
				'screenshot_dir'  => '11-Protect-WordPress-Login-Page',
				'screenshot_captions' => array(
					__( 'Security › WP-Admin Protection', 'password-protected' ),
					__( 'Extra password before the login form', 'password-protected' ),
					__( 'Password recovery by email', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=wp-admin-protection_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/password-protect-wp-admin/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=wp-admin-protection_documentation',
				'type'            => 'promo',
			),
			'limit_login_attempts' => array(
				'id'              => 'limit_login_attempts',
				'title'           => __( 'Limit Login Attempts', 'password-protected' ),
				'tab'             => 'security',
				'sub_tab'         => 'attempt-limitation',
				'icon'            => 'dashicons-dismiss',
				'feature_icon'     => 'feature-shield-alert',
				'heading'         => __( 'Brute-force protection', 'password-protected' ),
				'bullets'         => array(
					__( 'Set maximum wrong password attempts', 'password-protected' ),
					__( 'Custom lockout time in minutes', 'password-protected' ),
					__( 'Blocked attempts recorded in Activity Logs', 'password-protected' ),
					__( 'Pairs with hCaptcha or Turnstile', 'password-protected' ),
				),
				'screenshot_dir'  => '12-Limit-Login-Attempts',
				'screenshot_captions' => array(
					__( 'Security › Attempt Limitation: attempts and lockout time', 'password-protected' ),
					__( 'Lockout message after too many wrong passwords', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=limit-login-attempts_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/limit-password-attempts-and-lockdown-time/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=limit-login-attempts_documentation',
				'type'            => 'promo',
			),
			'lock_screen'         => array(
				'id'              => 'lock_screen',
				'title'           => __( 'Lock Screen Customization', 'password-protected' ),
				'tab'             => 'protected-screen',
				'sub_tab'         => null,
				'icon'            => 'dashicons-art',
				'feature_icon'     => 'feature-palette',
				'heading'         => __( 'Password page customization', 'password-protected' ),
				'bullets'         => array(
					__( 'Upload your logo and set its size', 'password-protected' ),
					__( 'Background color or image', 'password-protected' ),
					__( 'Style labels, fields and buttons', 'password-protected' ),
					__( 'Live preview in the Customizer', 'password-protected' ),
				),
				'screenshot_dir'  => '14-Lock-Screen-Customization',
				'screenshot_captions' => array(
					__( 'Password Protected panel in the Customizer', 'password-protected' ),
					__( 'Button Styles with live preview', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=lock-screen-customizer_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/customize-your-password-protected-screen/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=lock-screen-customizer_documentation',
				'type'            => 'promo',
			),
			'woocommerce'         => array(
				'id'              => 'woocommerce',
				'title'           => __( 'WooCommerce Integration', 'password-protected' ),
				'tab'             => 'integrations',
				'sub_tab'         => 'woocommerce',
				'icon'            => 'dashicons-cart',
				'feature_icon'     => 'feature-shopping-cart',
				'heading'         => __( 'Sell protected content with WooCommerce', 'password-protected' ),
				'bullets'         => array(
					__( 'Link products to protected pages', 'password-protected' ),
					__( 'Password generated after each purchase', 'password-protected' ),
					__( 'Access details in the order email', 'password-protected' ),
					__( 'Usage limit and expiry per purchase', 'password-protected' ),
					__( 'Sell timed access with variable products', 'password-protected' ),
					__( 'Choose which order status sends access', 'password-protected' ),
				),
				'screenshot_dir'  => '15-WooCommerce-Integration',
				'screenshot_captions' => array(
					__( 'Integrations: turn on WooCommerce', 'password-protected' ),
					__( 'Link a product to a protected page', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=woocommerce-integration_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/integrations/woocommerce/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=woocommerce-integration_documentation',
				'type'            => 'promo',
			),
			'gravity_forms'       => array(
				'id'              => 'gravity_forms',
				'title'           => __( 'Gravity Forms Integration', 'password-protected' ),
				'tab'             => 'integrations',
				'sub_tab'         => 'gravity-forms',
				'icon'            => 'dashicons-feedback',
				'feature_icon'     => 'feature-clipboard-list',
				'heading'         => __( 'Gated content with Gravity Forms', 'password-protected' ),
				'bullets'         => array(
					__( 'Show content after form submission', 'password-protected' ),
					__( 'Email a bypass link after submission', 'password-protected' ),
					__( 'Collect leads before granting access', 'password-protected' ),
					__( 'Charge for access with payment add-ons', 'password-protected' ),
				),
				'screenshot_dir'  => '16-Gravity-Forms-Integration',
				'screenshot_captions' => array(
					__( 'Password Protected settings in a Gravity Form', 'password-protected' ),
					__( 'Form that grants access to protected content', 'password-protected' ),
					__( 'Integrations: turn on Gravity Forms', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=gravity-forms-integration_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/integrations/gravity-forms/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=gravity-forms-integration_documentation',
				'type'            => 'promo',
			),
			'password_request'    => array(
				'id'              => 'password_request',
				'title'           => __( 'Password Access Request', 'password-protected' ),
				'tab'             => 'request-password',
				'sub_tab'         => null,
				'icon'            => 'dashicons-email-alt',
				'feature_icon'     => 'feature-mail',
				'heading'         => __( 'Password request workflow', 'password-protected' ),
				'bullets'         => array(
					__( 'Request for password link on the lock screen', 'password-protected' ),
					__( 'Email validation before each request', 'password-protected' ),
					__( 'Approve or reject from one table', 'password-protected' ),
					__( 'Password emailed on approval', 'password-protected' ),
					__( 'Resend the password email anytime', 'password-protected' ),
					__( 'Edit link text and email templates', 'password-protected' ),
				),
				'screenshot_dir'  => '17-Password-Access-Request',
				'screenshot_captions' => array(
					__( 'Password Request settings: link and form labels', 'password-protected' ),
					__( 'Visitor request form with email validation', 'password-protected' ),
					__( 'Approve or reject requests', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=password-access-request_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/request-access-password/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=password-access-request_documentation',
				'type'            => 'promo',
			),
			'custom_error'        => array(
				'id'              => 'custom_error',
				'title'           => __( 'Custom Error Message', 'password-protected' ),
				'tab'             => 'advanced',
				'sub_tab'         => 'custom-error-message',
				'icon'            => 'dashicons-warning',
				'feature_icon'     => 'feature-message-warning',
				'heading'         => __( 'Your message for expired passwords', 'password-protected' ),
				'bullets'         => array(
					__( 'Your own text for expired passwords', 'password-protected' ),
					__( 'Same message when a usage limit is reached', 'password-protected' ),
					__( 'Shown right on the password screen', 'password-protected' ),
					__( 'Tell visitors how to get a new password', 'password-protected' ),
				),
				'screenshot_dir'  => '18-Custom-Error-Message',
				'screenshot_captions' => array(
					__( 'Advanced › Custom Error Message', 'password-protected' ),
					__( 'Your message on the password screen', 'password-protected' ),
				),
				'upgrade_url'     => 'https://passwordprotectedwp.com/pricing/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=upgrade&utm_content=custom-error-message_upgrade-button',
				'docs_url'        => 'https://passwordprotectedwp.com/docs/pro/?utm_source=plugin&utm_medium=in-plugin&utm_campaign=docs&utm_content=custom-error-message_documentation',
				'type'            => 'promo',
			),
			'getpro'              => array(
				'id'               => 'getpro',
				'title'            => __( 'Get Premium', 'password-protected' ),
				'tab'              => 'getpro',
				'sub_tab'          => null,
				'icon'             => 'dashicons-superhero-alt',
				'heading'          => __( 'More ways to protect and manage access to your WordPress site', 'password-protected' ),
				'bullets'          => array(),
				'banner_features'  => array(
					array(
						'title'       => __( 'Multiple Passwords', 'password-protected' ),
						'description' => __( 'A separate password for each person or group', 'password-protected' ),
					),
					array(
						'title'       => __( 'Post and page protection', 'password-protected' ),
						'description' => __( 'Lock any post or page in one click', 'password-protected' ),
					),
					array(
						'title'       => __( 'Multisite support', 'password-protected' ),
						'description' => __( 'Protect every site on your network', 'password-protected' ),
					),
					array(
						'title'       => __( 'WooCommerce integrations', 'password-protected' ),
						'description' => __( 'Sell access to pages and posts', 'password-protected' ),
					),
					array(
						'title'       => __( 'Unlimited passwords', 'password-protected' ),
						'description' => __( 'No limit on the number of passwords', 'password-protected' ),
					),
					array(
						'title'       => __( 'Password expiry and usage limits', 'password-protected' ),
						'description' => __( 'Time-limited access for any password', 'password-protected' ),
					),
					array(
						'title'       => __( 'Multiple form builder support', 'password-protected' ),
						'description' => __( 'Gravity Forms and Gutena Forms', 'password-protected' ),
					),
					array(
						'title'       => __( 'Page builder support', 'password-protected' ),
						'description' => __( 'Elementor, Gutenberg and Beaver Builder', 'password-protected' ),
					),
				),
				'screenshot_dir'   => '',
				'upgrade_url'      => self::URL_GET_PRO_UPGRADE,
				'docs_url'         => '',
				'type'             => 'promo',
			),
		);

		/**
		 * Filter registered in-plugin promo features.
		 *
		 * @param array<string, array<string, mixed>> $features Features keyed by id.
		 */
		return apply_filters( 'pp_promo_registry_features', $features );
	}

	/**
	 * Single feature by id.
	 *
	 * @param string $id Feature id.
	 * @return array<string, mixed>|null
	 */
	public static function get_feature( $id ) {
		$features = self::get_features();
		return isset( $features[ $id ] ) ? $features[ $id ] : null;
	}

	/**
	 * Resolve promo feature for tab navigation.
	 *
	 * @param string $tab     Tab slug.
	 * @param string $sub_tab Sub-tab slug (optional).
	 * @return array<string, mixed>|null
	 */
	public static function get_feature_for_tab( $tab, $sub_tab = '' ) {
		foreach ( self::get_features() as $feature ) {
			if ( empty( $feature['tab'] ) || $feature['tab'] !== $tab ) {
				continue;
			}

			$feature_sub = isset( $feature['sub_tab'] ) ? $feature['sub_tab'] : null;

			if ( null === $feature_sub || '' === $feature_sub ) {
				if ( '' === $sub_tab ) {
					return $feature;
				}
				continue;
			}

			if ( (string) $feature_sub === (string) $sub_tab ) {
				return $feature;
			}
		}

		return null;
	}
}