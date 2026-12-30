<?php
/**
 * Marketing sidebar panels.
 *
 * @package Password_Protected
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PP_Marketing_Sidebar
 */
class PP_Marketing_Sidebar {

	/**
	 * Constructor — wire sidebar output.
	 */
	public function __construct() {
		add_action( 'password_protected_sidebar', array( $this, 'render_all' ), 5 );
	}

	/**
	 * URL for a marketing icon SVG.
	 *
	 * @param string $name Icon basename without extension.
	 * @return string
	 */
	private function icon_url( $name ) {
		return PASSWORD_PROTECTED_URL . 'assets/images/marketing/icons/' . $name . '.svg';
	}

	/**
	 * Render all sidebar cards.
	 *
	 * @return void
	 */
	public function render_all() {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended
		$tab = isset( $_GET['tab'] ) ? sanitize_text_field( wp_unslash( $_GET['tab'] ) ) : 'general';

		$this->render_quick_access( 'getpro' === $tab );
		$this->render_caching_help();
		$this->render_post_smtp();
	}

	/**
	 * Quick Access links card.
	 *
	 * @param bool $active_get_pro Whether Get Pro tab is active.
	 * @return void
	 */
	public function render_quick_access( $active_get_pro = false ) {
		$show_get_pro = (bool) apply_filters( 'password_protected_show_banner', true );
		$get_pro_url  = add_query_arg(
			array(
				'page' => 'password-protected',
				'tab'  => 'getpro',
			),
			admin_url( 'admin.php' )
		);

		$links = array(
			array(
				'label' => __( 'Open Support Ticket', 'password-protected' ),
				'url'   => 'https://objectsws.atlassian.net/servicedesk/customer/portal/18',
				'icon'  => 'qa-lifebuoy',
			),
			array(
				'label' => __( 'Help Center', 'password-protected' ),
				'url'   => 'https://passwordprotectedwp.com/documentation/',
				'icon'  => 'qa-book',
			),
			array(
				'label' => __( 'Join our Community', 'password-protected' ),
				'url'   => 'https://www.facebook.com/passwordprotectedwp',
				'icon'  => 'qa-users',
			),
			array(
				'label' => __( 'Leave Us a Review', 'password-protected' ),
				'url'   => 'https://wordpress.org/support/plugin/password-protected/reviews/#new-post',
				'icon'  => 'qa-star',
			),
		);

		?>
		<div class="pp-marketing-sidebar pp-marketing-sidebar--quick">
			<h3 class="pp-marketing-sidebar__title"><?php esc_html_e( 'Quick Access', 'password-protected' ); ?></h3>
			<p class="pp-marketing-sidebar__subtitle"><?php esc_html_e( 'Help, docs and support in one place', 'password-protected' ); ?></p>
			<ul class="pp-marketing-sidebar__links">
				<?php if ( $show_get_pro ) : ?>
					<li>
						<a class="pp-marketing-sidebar__row pp-marketing-sidebar__row--get-pro<?php echo $active_get_pro ? ' is-active' : ''; ?>" href="<?php echo esc_url( $get_pro_url ); ?>">
							<img class="pp-marketing-sidebar__row-icon" src="<?php echo esc_url( $this->icon_url( 'qa-crown' ) ); ?>" alt="" width="16" height="16" aria-hidden="true" />
							<span><?php esc_html_e( 'Get Premium', 'password-protected' ); ?></span>
						</a>
					</li>
				<?php endif; ?>
				<?php foreach ( $links as $link ) : ?>
					<li>
						<a class="pp-marketing-sidebar__row" href="<?php echo esc_url( $link['url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<img class="pp-marketing-sidebar__row-icon" src="<?php echo esc_url( $this->icon_url( $link['icon'] ) ); ?>" alt="" width="16" height="16" aria-hidden="true" />
							<span><?php echo esc_html( $link['label'] ); ?></span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
		<?php
	}

	/**
	 * Caching help card with cookie name copy chip.
	 *
	 * @return void
	 */
	public function render_caching_help() {
		global $Password_Protected;

		$cookie_name = $Password_Protected instanceof Password_Protected
			? $Password_Protected->cookie_name()
			: apply_filters( 'password_protected_cookie_name', get_current_blog_id() . '_password_protected_auth' );

		?>
		<div class="pp-marketing-sidebar pp-marketing-sidebar--cache">
			<div class="pp-marketing-sidebar__title-row">
				<img class="pp-marketing-sidebar__row-icon" src="<?php echo esc_url( $this->icon_url( 'ui-database-zap' ) ); ?>" alt="" width="16" height="16" aria-hidden="true" />
				<h3 class="pp-marketing-sidebar__title pp-marketing-sidebar__title--inline"><?php esc_html_e( 'Having issues with caching?', 'password-protected' ); ?></h3>
			</div>
			<p class="pp-marketing-sidebar__text">
				<?php esc_html_e( 'Exclude this cookie from your cache so the password screen works.', 'password-protected' ); ?>
			</p>
			<button type="button" class="pp-marketing-sidebar__cookie pp-marketing-copy" data-pp-copy-target="pp-marketing-cookie-name" aria-label="<?php esc_attr_e( 'Copy cookie name', 'password-protected' ); ?>">
				<code class="pp-marketing-sidebar__cookie-value" id="pp-marketing-cookie-name"><?php echo esc_html( $cookie_name ); ?></code>
				<img class="pp-marketing-sidebar__copy-icon" src="<?php echo esc_url( $this->icon_url( 'ui-copy' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
			</button>
			<a class="pp-marketing-sidebar__docs" href="<?php echo esc_url( PP_Promo_Registry::URL_SIDEBAR_CACHING_DOCS ); ?>" target="_blank" rel="noopener noreferrer">
				<span><?php esc_html_e( 'Documentation', 'password-protected' ); ?></span>
				<img src="<?php echo esc_url( $this->icon_url( 'ui-external-link' ) ); ?>" alt="" width="13" height="13" aria-hidden="true" />
			</a>
		</div>
		<?php
	}

	/**
	 * Post SMTP recommendation card — Figma states: missing / installing / inactive / active.
	 *
	 * @return void
	 */
	public function render_post_smtp() {
		if ( ! PP_Post_SMTP::user_can_manage() || PP_Post_SMTP::is_dismissed() ) {
			return;
		}

		$state = PP_Post_SMTP::get_state();

		// Active installs can miss manage_postman_smtp after AJAX activate — repair before linking.
		if ( 'active' === $state ) {
			PP_Post_SMTP::ensure_admin_capability();
		}

		$admin_url   = PP_Post_SMTP::get_admin_url();
		$badge_class = 'pp-marketing-sidebar__post-smtp-badge';
		$badge_text  = __( 'Free plugin', 'password-protected' );
		$desc        = __( 'Make sure password requests and access emails reach the inbox.', 'password-protected' );

		if ( 'inactive' === $state ) {
			$badge_class .= ' is-installed';
			$badge_text   = __( 'Installed', 'password-protected' );
			$desc         = __( 'Post SMTP is installed. Activate it to send password emails reliably.', 'password-protected' );
		} elseif ( 'active' === $state ) {
			$badge_class .= ' is-active';
			$badge_text   = __( 'Active', 'password-protected' );
			$desc         = __( 'Password requests and access emails are sent through Post SMTP.', 'password-protected' );
		}
		?>
		<div class="pp-marketing-sidebar pp-marketing-sidebar--post-smtp" data-pp-post-smtp-state="<?php echo esc_attr( $state ); ?>">
			<div class="pp-marketing-sidebar__post-smtp-head">
				<img class="pp-marketing-sidebar__post-smtp-logo" src="<?php echo esc_url( $this->icon_url( 'post-smtp-logo' ) ); ?>" alt="<?php esc_attr_e( 'Post SMTP', 'password-protected' ); ?>" width="126" height="28" />
				<span class="<?php echo esc_attr( $badge_class ); ?>"><?php echo esc_html( $badge_text ); ?></span>
			</div>
			<p class="pp-marketing-sidebar__text pp-marketing-sidebar__post-smtp-desc"><?php echo esc_html( $desc ); ?></p>
			<?php if ( 'active' === $state ) : ?>
				<a class="pp-marketing-post-smtp-install pp-marketing-post-smtp-cta" href="<?php echo esc_url( $admin_url ); ?>">
					<img src="<?php echo esc_url( $this->icon_url( 'btn-arrow-right' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
					<span><?php esc_html_e( 'Go to Post SMTP', 'password-protected' ); ?></span>
				</a>
			<?php else : ?>
				<button type="button" class="pp-marketing-post-smtp-install" data-pp-post-smtp-install>
					<img class="pp-marketing-post-smtp-icon--default" src="<?php echo esc_url( $this->icon_url( 'inactive' === $state ? 'btn-power' : 'download' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
					<img class="pp-marketing-post-smtp-icon--loading" src="<?php echo esc_url( $this->icon_url( 'btn-loader' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
					<span><?php echo 'inactive' === $state ? esc_html__( 'Activate', 'password-protected' ) : esc_html__( 'Install & Activate', 'password-protected' ); ?></span>
				</button>
			<?php endif; ?>
		</div>
		<?php
	}
}
