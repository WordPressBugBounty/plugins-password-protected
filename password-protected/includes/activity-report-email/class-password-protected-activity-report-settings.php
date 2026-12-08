<?php
/**
 * Class Password Protected Activity Report Settings
 *
 * @package Password_Protected
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'Password_protected_Activity_Report_Settings' ) ) {
	class Password_protected_Activity_Report_Settings {
		private static $instance;

		private function __construct() {
			add_action( 'admin_init', array( $this, 'update_database' ), -1 );
			add_action( 'admin_init', array( $this, 'settings_fields' ), 10 );
			add_action( 'password_protected_subtab_activity-report_content', array( $this, 'activity_report' ) );
			add_action( 'password_protected_subtab_activity_logs_content', array( $this, 'activity_logs_admin' ) );
			add_action( 'load-toplevel_page_password-protected', array( $this, 'maybe_register_activity_logs_screen_option' ) );

            add_action( 'password_protected_register_activity_logging', array( $this, 'register_default_activity_logging' ), 10 );
            add_action( 'plugins_loaded', array( $this, 'dispatch_activity_logging_registration' ), 20 );
			if ( self::is_activity_report_enabled() ) {

				require_once PASSWORD_PROTECTED_DIR . 'includes/activity-report-email/class-password-protected-send-email-notification.php';
			}
		}

		public function update_database() {
			$plugin_updated = get_option( 'password_protected_1.5_update_database', false );
			if ( ! $plugin_updated ) {
				global $wpdb;
				$table_name      = $wpdb->prefix . 'pp_activity_logs';
				$charset_collate = $wpdb->get_charset_collate();
				if ( ! function_exists( 'maybe_create_table' ) ) {
					require_once ABSPATH . 'wp-admin/includes/upgrade.php';
				}

				$sql = 'CREATE TABLE `' . $table_name . '` (
					`id`         MEDIUMINT ( 9 )  NOT NULL AUTO_INCREMENT,
					`ip`         VARCHAR   ( 55 ) NOT NULL,
					`browser`    TEXT             NOT NULL,
					`status`     TINYTEXT         NOT NULL,
					`created_at` VARCHAR   ( 55 ) NOT NULL,
					PRIMARY KEY ( `id` )
				) ' . $charset_collate . ';';

			maybe_create_table( $table_name, $sql );
			update_option( 'password_protected_1.5_update_database', true );
		}

            $database_updated = get_option( 'pp_activity_logs_db_updated' );
            if ( ! $database_updated ) {
                if ( ! function_exists( 'maybe_add_column' ) ) {
                    require_once( ABSPATH . 'wp-admin/includes/upgrade.php' );
                }

                global $wpdb;
                $table_name      = $wpdb->prefix . 'pp_activity_logs';
                $used_password_col = maybe_add_column(
                    $table_name,
                    'used_password',
                    'ALTER TABLE ' . $table_name . ' ADD `used_password` VARCHAR ( 255 ) NULL AFTER `status`'
                );
                $password_id_col   = maybe_add_column(
                    $table_name,
                    'password_id',
                    'ALTER TABLE ' . $table_name . ' ADD `password_id` VARCHAR( 255 ) NULL AFTER `id`'
                );
                $object_type_col   = maybe_add_column(
                    $table_name,
                    'object_type',
                    'ALTER TABLE ' . $table_name . ' ADD `object_type` VARCHAR( 255 ) NULL AFTER `status`'
                );

                if ( $used_password_col && $password_id_col && $object_type_col ) {
                    update_option( 'pp_activity_logs_db_updated', true );
                }
            }
	}

		public function settings_fields() {
			register_setting(
				'password_protected_activity_report',
				'password_protected_activity_report_enable',
				array(
					'sanitize_callback' => array( $this, 'sanitize_report_fields' ),
				)
			);

			add_settings_section(
				'password_protected_activity_report',
				__( 'Password Activity Report via Email', 'password-protected' ),
				'__return_null',
				'admin.php?page=password-protected&tab=activity-report',
				array()
			);

			add_settings_field(
				'password_protected_activity_report',
				__( 'Enable Activity Report', 'password-protected' ),
				array( $this, 'activity_report_field_callback' ),
				'admin.php?page=password-protected&tab=activity-report',
				'password_protected_activity_report',
				array(
					'label_for' => 'password_protected_activity_report',
				)
			);
		}

		public function sanitize_report_fields( $fields ) {
			return ( ! empty( $fields ) && 'yes' === $fields ) ? 'yes' : 'no';
		}

		public function activity_report_field_callback( $args ) {
			echo '<div class="pp-toggle-wrapper">
				<input id="' . esc_attr( $args['label_for'] ) . '" value="yes" name="password_protected_activity_report_enable" type="checkbox" ' . checked( get_option( 'password_protected_activity_report_enable', 'no' ), 'yes', false ) . ' />
				<label for="' . esc_attr( $args['label_for'] ) . '" class="pp-toggle">
					<span class="pp-toggle-slider"></span>
				</label>
			</div>
			<p class="description">
				<label for="' . esc_attr( $args['label_for'] ) . '">
					' . esc_html__( 'Enable this option to receive weekly activity report on your email.', 'password-protected' ) . '
				</label>
			</p>';
		}

		public function add_activity_report_tab( $tabs ) {
			$tabs['activity-report'] = __( 'Activity Report', 'password-protected' );
			return $tabs;
		}

		public function activity_report() {
			echo '<form action="options.php" method="post" enctype="multipart/form-data">';

				settings_fields( 'password_protected_activity_report' );
				do_settings_sections( 'admin.php?page=password-protected&tab=activity-report' );

				submit_button();

			echo '</form>';
		}

		/**
		 * Activity logs list table (Free); defer to Pro when the extension is active.
		 */
		public function activity_logs_admin() {
			if ( ! current_user_can( 'manage_options' ) ) {
				return;
			}

			if ( ! function_exists( 'is_plugin_active' ) ) {
				require_once ABSPATH . 'wp-admin/includes/plugin.php';
			}

			if ( is_plugin_active( 'password-protected-pro/password-protected-pro.php' ) ) {
				return;
			}

			require_once PASSWORD_PROTECTED_DIR . 'includes/activity-report-email/class-password-protected-activity-logs.php';
			require_once PASSWORD_PROTECTED_DIR . 'includes/activity-report-email/class-password-protected-activity-logs-list-table.php';
			Password_Protected_Activity_Logs_List_Table::display_table();
		}

		/**
		 * Per-page screen option on the activity logs sub-tab.
		 */
		public function maybe_register_activity_logs_screen_option() {
			// phpcs:disable WordPress.Security.NonceVerification.Recommended -- Admin screen bootstrap.
			if ( ! isset( $_GET['page'], $_GET['tab'], $_GET['sub-tab'] ) ) {
				return;
			}

			if ( 'password-protected' !== sanitize_text_field( wp_unslash( $_GET['page'] ) ) ) {
				return;
			}

			if ( 'logs' !== sanitize_text_field( wp_unslash( $_GET['tab'] ) ) ) {
				return;
			}

			if ( 'activity_logs' !== sanitize_text_field( wp_unslash( $_GET['sub-tab'] ) ) ) {
				return;
			}
			// phpcs:enable WordPress.Security.NonceVerification.Recommended

			require_once PASSWORD_PROTECTED_DIR . 'includes/activity-report-email/class-password-protected-activity-logs-list-table.php';
			Password_Protected_Activity_Logs_List_Table::register_screen_option();
		}

		/**
		 * Dispatch activity logging registration after all plugins have loaded.
		 *
		 * @return void
		 */
		public function dispatch_activity_logging_registration() {
			/**
			 * Fires when activity report login logging should be registered.
			 *
			 * @since 2.8.5
			 */
			do_action( 'password_protected_register_activity_logging' );
		}

		/**
		 * Register default Free activity report login logging hooks.
		 *
		 * @return void
		 */
		public function register_default_activity_logging() {
			require_once PASSWORD_PROTECTED_DIR . 'includes/activity-report-email/class-password-protected-activity-logs.php';

			add_action( 'password_protected_success_login_attempt', array( $this, 'success_attempt' ), 10, 3 );
			add_action( 'password_protected_failure_login_attempt', array( $this, 'failure_attempt' ), 10, 3 );
			add_action( 'password_protected_after_login_form', array( $this, 'login_enqueue_scripts' ) );
			add_action( 'password_protected_below_password_field', array( $this, 'add_new_field_after_password_field' ) );
		}

		public function success_attempt( $form_type, $password, $password_id ) {
			$this->log_password_attempt( "Success", $form_type, $password, $password_id );
		}

		public function failure_attempt( $form_type, $password, $password_id ) {
			$this->log_password_attempt( "Failure", $form_type, $password, $password_id );
		}

		public function login_enqueue_scripts() {
		global $Password_Protected;
		wp_enqueue_script( 'password-protected-detect', PASSWORD_PROTECTED_URL . 'assets/js/detect.min.js', array( 'jquery' ), $Password_Protected->version, true );
		wp_enqueue_script( 'password-protected-compatibility', PASSWORD_PROTECTED_URL . 'assets/js/compatibility.js', array( 'password-protected-detect' ), $Password_Protected->version, true );
	}

		public function add_new_field_after_password_field() {
			echo '<input type="hidden" name="password_protected_user_agent" value="" />';
		}

	private function log_password_attempt( $success_or_failure, $form_type, $password, $password_id ) {
		$log = $this->prepare_entry_log();
		$IP      = isset( $log['IP'] ) ? $log['IP'] : '';
		$browser = isset( $log['browser'] ) ? $log['browser'] : '';

		Password_Protected_Activity_Logs::add_item(
			array(
				'ip'            => $IP,
				'browser'       => $browser,
				'status'        => $success_or_failure,
				'created_at'    => current_time( "timestamp" ),
				'password_id'   => $password_id,
				'object_type'   => $form_type,
				'used_password' => is_string( $password ) ? $password : '',
			)
		);
	}

		private function prepare_entry_log() {
			$IP      = self::get_client_ip();
			$browser = self::get_browser();
			return compact( 'IP', 'browser' );
		}

	public static function get_client_ip() {
		// Delegate to the canonical trusted-proxy-aware resolver (SEC-003).
		if ( function_exists( 'pp_resolve_client_ip' ) ) {
			return pp_resolve_client_ip();
		}

		// Fallback if transient-functions.php is not loaded.
		$ipaddress = 'UNKNOWN';
		$keys      = array(
			'HTTP_CLIENT_IP',
			'HTTP_X_FORWARDED_FOR',
			'HTTP_X_FORWARDED',
			'HTTP_FORWARDED_FOR',
			'HTTP_FORWARDED',
			'REMOTE_ADDR',
		);

		foreach ( $keys as $key ) {
			if ( isset( $_SERVER[ $key ] ) ) {
				$ipaddress = sanitize_text_field( wp_unslash( $_SERVER[ $key ] ) );
				break;
			}
		}

		if ( '::1' === $ipaddress ) {
			$ipaddress = '127.0.1.6';
		}

		return $ipaddress;
	}

		public static function get_browser() {
			// phpcs:disable WordPress.Security.NonceVerification.Missing
			if ( ! empty( $_POST['password_protected_user_agent'] ) ) {
				$from_post = sanitize_text_field( wp_unslash( $_POST['password_protected_user_agent'] ) );
				if ( '' !== $from_post && 'UNKNOWN' !== $from_post ) {
					return $from_post;
				}
			}
			// phpcs:enable

			// Fallback when JS detect did not fill the hidden field (common on failed attempts).
			if ( ! empty( $_SERVER['HTTP_USER_AGENT'] ) ) {
				$ua = sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) );
				$parsed = self::parse_browser_from_ua( $ua );
				if ( '' !== $parsed ) {
					return $parsed;
				}
			}

			return 'UNKNOWN';
		}

		/**
		 * Lightweight UA → browser label for activity logs.
		 *
		 * @param string $ua User-Agent string.
		 * @return string
		 */
		private static function parse_browser_from_ua( $ua ) {
			$ua_l = strtolower( $ua );
			$name = 'Unknown';

			if ( false !== strpos( $ua_l, 'edg/' ) || false !== strpos( $ua_l, 'edge/' ) ) {
				$name = 'Edge';
			} elseif ( false !== strpos( $ua_l, 'opr/' ) || false !== strpos( $ua_l, 'opera' ) ) {
				$name = 'Opera';
			} elseif ( false !== strpos( $ua_l, 'chrome/' ) && false === strpos( $ua_l, 'edg/' ) ) {
				$name = 'Chrome';
			} elseif ( false !== strpos( $ua_l, 'safari/' ) && false === strpos( $ua_l, 'chrome/' ) ) {
				$name = 'Safari';
			} elseif ( false !== strpos( $ua_l, 'firefox/' ) ) {
				$name = 'Firefox';
			}

			$os = 'Unknown';
			if ( false !== strpos( $ua_l, 'windows' ) ) {
				$os = 'Windows';
			} elseif ( false !== strpos( $ua_l, 'android' ) ) {
				$os = 'Android';
			} elseif ( false !== strpos( $ua_l, 'iphone' ) || false !== strpos( $ua_l, 'ipad' ) ) {
				$os = 'iOS';
			} elseif ( false !== strpos( $ua_l, 'mac os' ) || false !== strpos( $ua_l, 'macintosh' ) ) {
				$os = 'macOS';
			} elseif ( false !== strpos( $ua_l, 'linux' ) ) {
				$os = 'Linux';
			}

			$device = 'desktop';
			if ( false !== strpos( $ua_l, 'mobile' ) || false !== strpos( $ua_l, 'android' ) || false !== strpos( $ua_l, 'iphone' ) ) {
				$device = 'mobile';
			} elseif ( false !== strpos( $ua_l, 'ipad' ) || false !== strpos( $ua_l, 'tablet' ) ) {
				$device = 'tablet';
			}

			return trim( $name . ' ' . $os . ' ' . $device );
		}

		public static function is_activity_report_enabled() {
			return 'yes' === get_option( 'password_protected_activity_report_enable', 'no' );
		}

		public static function get_report_interval() {
			$interval = apply_filters( 'password_protected_activity_report_interval', 7 );
			if ( ! $interval ) {
				$interval = 7;
			}

			$day_into_seconds = 60*60*24;
			return $day_into_seconds * $interval;
		}

		public static function get_instance() {
			if ( is_null( self::$instance ) ) {
				self::$instance = new self();
			}

			return self::$instance;
		}
	}
}

Password_protected_Activity_Report_Settings::get_instance();
