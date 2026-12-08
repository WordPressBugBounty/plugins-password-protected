<?php
/**
 * Promo screen and inline Pro row rendering.
 *
 * @package Password_Protected
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Class PP_Promo_Screen
 */
class PP_Promo_Screen {

	/**
	 * URL for a marketing icon SVG.
	 *
	 * @param string $name Icon basename without extension.
	 * @return string
	 */
	public static function icon_url( $name ) {
		return PASSWORD_PROTECTED_URL . 'assets/images/marketing/icons/' . $name . '.svg';
	}

	/**
	 * Render a full promo screen for a feature.
	 *
	 * @param array<string, mixed> $feature Feature definition.
	 * @return void
	 */
	public static function render( $feature ) {
		if ( empty( $feature['type'] ) || 'promo' !== $feature['type'] ) {
			return;
		}

		$title        = isset( $feature['title'] ) ? $feature['title'] : '';
		$heading      = isset( $feature['heading'] ) ? $feature['heading'] : '';
		$bullets      = isset( $feature['bullets'] ) && is_array( $feature['bullets'] ) ? $feature['bullets'] : array();
		$upgrade      = isset( $feature['upgrade_url'] ) ? $feature['upgrade_url'] : PP_Promo_Registry::URL_GET_PRO_UPGRADE;
		$docs         = isset( $feature['docs_url'] ) ? $feature['docs_url'] : '';
		$feature_icon = isset( $feature['feature_icon'] ) ? $feature['feature_icon'] : '';

		$screenshots = self::get_screenshot_urls( isset( $feature['screenshot_dir'] ) ? $feature['screenshot_dir'] : '' );
		$captions    = isset( $feature['screenshot_captions'] ) && is_array( $feature['screenshot_captions'] ) ? $feature['screenshot_captions'] : array();
		$total       = count( $screenshots );

		$gallery_payload = array();
		foreach ( $screenshots as $index => $url ) {
			$gallery_payload[] = array(
				'src'     => $url,
				'caption' => isset( $captions[ $index ] ) ? $captions[ $index ] : '',
			);
		}

		?>
		<div class="pp-promo-screen"<?php echo $gallery_payload ? ' data-pp-promo-gallery="' . esc_attr( wp_json_encode( $gallery_payload ) ) . '"' : ''; ?>>
			<div class="pp-promo-screen__feature-header">
				<?php if ( $feature_icon ) : ?>
					<span class="pp-promo-screen__feature-icon" aria-hidden="true">
						<img src="<?php echo esc_url( self::icon_url( $feature_icon ) ); ?>" alt="" width="24" height="24" />
					</span>
				<?php endif; ?>
				<h2 class="pp-promo-screen__title"><?php echo esc_html( $title ); ?></h2>
			</div>

			<div class="pp-promo-screen__divider" role="presentation"></div>

			<?php if ( $heading || ! empty( $bullets ) ) : ?>
				<div class="pp-promo-screen__key-points">
					<?php if ( $heading ) : ?>
						<h3 class="pp-promo-screen__section-heading"><?php echo esc_html( $heading ); ?></h3>
					<?php endif; ?>

					<?php if ( ! empty( $bullets ) ) : ?>
						<?php
						$bullet_rows = (int) ceil( count( $bullets ) / 2 );
						?>
						<div class="pp-promo-screen__bullets" style="--pp-bullet-rows: <?php echo esc_attr( (string) $bullet_rows ); ?>;">
							<?php foreach ( $bullets as $bullet ) : ?>
								<div class="pp-promo-screen__bullet">
									<img class="pp-promo-screen__check" src="<?php echo esc_url( self::icon_url( 'check' ) ); ?>" alt="" width="18" height="18" aria-hidden="true" />
									<span><?php echo esc_html( $bullet ); ?></span>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $screenshots ) ) : ?>
				<?php
				/*
				 * Figma gallery layouts:
				 * 1 shot  → full-width hero
				 * 2 shots → equal side-by-side pair
				 * 3 shots → equal 3-up row (Figma 28:3080)
				 * 4+      → full-width hero + side-by-side secondary row
				 */
				$gallery_layout = 'single';
				if ( 2 === $total ) {
					$gallery_layout = 'pair';
				} elseif ( 3 === $total ) {
					$gallery_layout = 'triple';
				} elseif ( $total >= 4 ) {
					$gallery_layout = 'hero-pair';
				}
				?>
				<div class="pp-promo-screen__gallery pp-promo-screen__gallery--<?php echo esc_attr( $gallery_layout ); ?>">
					<?php
					foreach ( $screenshots as $index => $url ) {
						$caption = isset( $captions[ $index ] ) ? $captions[ $index ] : '';
						if ( $caption ) {
							$display_cap = sprintf(
								/* translators: 1: current screenshot number, 2: total screenshots, 3: caption text */
								__( '%1$d / %2$d  ·  %3$s', 'password-protected' ),
								$index + 1,
								$total,
								$caption
							);
						} else {
							$display_cap = sprintf(
								/* translators: 1: current screenshot number, 2: total screenshots */
								__( '%1$d / %2$d', 'password-protected' ),
								$index + 1,
								$total
							);
						}

						if ( 'pair' === $gallery_layout || 'triple' === $gallery_layout ) {
							$shot_class = ( 'triple' === $gallery_layout )
								? 'pp-promo-screen__shot pp-promo-screen__shot--triple'
								: 'pp-promo-screen__shot pp-promo-screen__shot--pair';
							if ( 0 === $index ) {
								echo '<div class="pp-promo-screen__gallery-row">';
							}
						} elseif ( 'hero-pair' === $gallery_layout ) {
							$shot_class = ( 0 === $index )
								? 'pp-promo-screen__shot pp-promo-screen__shot--hero'
								: 'pp-promo-screen__shot pp-promo-screen__shot--secondary';
							if ( 1 === $index ) {
								echo '<div class="pp-promo-screen__gallery-row">';
							}
						} else {
							$shot_class = 'pp-promo-screen__shot pp-promo-screen__shot--hero';
						}

						?>
						<figure class="<?php echo esc_attr( $shot_class ); ?>">
							<button
								type="button"
								class="pp-promo-screen__shot-trigger"
								data-pp-promo-index="<?php echo esc_attr( (string) $index ); ?>"
								data-pp-promo-image="<?php echo esc_url( $url ); ?>"
								data-pp-promo-caption="<?php echo esc_attr( $caption ); ?>"
								aria-label="<?php echo esc_attr__( 'Click to enlarge', 'password-protected' ); ?>"
							>
								<span class="pp-promo-screen__shot-frame">
									<img src="<?php echo esc_url( $url ); ?>" alt="<?php echo esc_attr( $caption ? $caption : $title ); ?>" loading="lazy" />
									<span class="pp-promo-screen__magnify" aria-hidden="true">
										<img src="<?php echo esc_url( self::icon_url( 'magnify' ) ); ?>" alt="" width="18" height="18" />
									</span>
								</span>
							</button>
							<figcaption class="pp-promo-screen__shot-caption"><?php echo esc_html( $display_cap ); ?></figcaption>
						</figure>
						<?php

						$close_row = false;
						if ( in_array( $gallery_layout, array( 'pair', 'triple' ), true ) && $index === $total - 1 ) {
							$close_row = true;
						} elseif ( 'hero-pair' === $gallery_layout && $index > 0 && $index === $total - 1 ) {
							$close_row = true;
						}
						if ( $close_row ) {
							echo '</div>';
						}
					}
					?>
				</div>
			<?php endif; ?>

			<div class="pp-promo-screen__cta">
				<a class="pp-promo-btn pp-promo-btn--upgrade" href="<?php echo esc_url( $upgrade ); ?>" target="_blank" rel="noopener noreferrer">
					<img class="pp-promo-btn__icon" src="<?php echo esc_url( self::icon_url( 'crown' ) ); ?>" alt="" width="18" height="18" aria-hidden="true" />
					<?php esc_html_e( 'Upgrade to Pro', 'password-protected' ); ?>
				</a>
				<?php if ( $docs ) : ?>
					<a class="pp-promo-btn pp-promo-btn--docs" href="<?php echo esc_url( $docs ); ?>" target="_blank" rel="noopener noreferrer">
						<?php esc_html_e( 'Documentation', 'password-protected' ); ?>
						<img class="pp-promo-btn__icon" src="<?php echo esc_url( self::icon_url( 'external-link' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
					</a>
				<?php endif; ?>
			</div>
		</div>
		<?php
	}

	/**
	 * Asset URL under assets/images/marketing/getpro/.
	 *
	 * @param string $name File name with extension.
	 * @return string
	 */
	public static function getpro_asset_url( $name ) {
		return PASSWORD_PROTECTED_URL . 'assets/images/marketing/getpro/' . $name;
	}

	/**
	 * Get Pro tab / banner view.
	 *
	 * @return void
	 */
	public static function render_get_pro_banner() {
		$feature = PP_Promo_Registry::get_feature( 'getpro' );
		if ( ! $feature ) {
			return;
		}

		$upgrade = isset( $feature['upgrade_url'] ) ? $feature['upgrade_url'] : PP_Promo_Registry::URL_GET_PRO_UPGRADE;
		$items   = isset( $feature['banner_features'] ) && is_array( $feature['banner_features'] )
			? $feature['banner_features']
			: array();

		$lock = self::getpro_asset_url( 'lock.png' );

		// Figma grid is column-major: left column (0–2) then right column (3–5).
		$col1 = array();
		$col2 = array();
		foreach ( $items as $index => $item ) {
			if ( $index < 3 ) {
				$col1[] = $item;
			} else {
				$col2[] = $item;
			}
		}

		?>
		<div class="pp-promo-getpro">
			<div class="pp-promo-getpro__banner">
				<img class="pp-promo-getpro__waves" src="<?php echo esc_url( self::getpro_asset_url( 'banner-waves.png' ) ); ?>" alt="" aria-hidden="true" />
				<div class="pp-promo-getpro__header">
					<img class="pp-promo-getpro__crown" src="<?php echo esc_url( self::getpro_asset_url( 'crown.png' ) ); ?>" alt="" width="96" height="77" />
					<div class="pp-promo-getpro__header-text">
						<div class="pp-promo-getpro__eyebrow">
							<span><?php esc_html_e( 'Go further with', 'password-protected' ); ?></span>
							<span class="pp-promo-getpro__pro-tag"><?php esc_html_e( 'PRO', 'password-protected' ); ?></span>
						</div>
						<p class="pp-promo-getpro__brand"><?php esc_html_e( 'Password Protected', 'password-protected' ); ?></p>
					</div>
				</div>
				<p class="pp-promo-getpro__tagline">
					<?php esc_html_e( 'More ways to protect your WordPress site, beyond the settings tabs', 'password-protected' ); ?>
				</p>
				<div class="pp-promo-getpro__grid">
					<div class="pp-promo-getpro__col">
						<?php foreach ( $col1 as $item ) : ?>
							<div class="pp-promo-getpro__feature">
								<span class="pp-promo-getpro__feature-icon">
									<img src="<?php echo esc_url( $lock ); ?>" alt="" width="18" height="24" aria-hidden="true" />
								</span>
								<span class="pp-promo-getpro__feature-text">
									<span class="pp-promo-getpro__feature-title"><?php echo esc_html( $item['title'] ); ?></span>
									<span class="pp-promo-getpro__feature-desc"><?php echo esc_html( $item['description'] ); ?></span>
								</span>
							</div>
						<?php endforeach; ?>
					</div>
					<div class="pp-promo-getpro__col">
						<?php foreach ( $col2 as $item ) : ?>
							<div class="pp-promo-getpro__feature">
								<span class="pp-promo-getpro__feature-icon">
									<img src="<?php echo esc_url( $lock ); ?>" alt="" width="18" height="24" aria-hidden="true" />
								</span>
								<span class="pp-promo-getpro__feature-text">
									<span class="pp-promo-getpro__feature-title"><?php echo esc_html( $item['title'] ); ?></span>
									<span class="pp-promo-getpro__feature-desc"><?php echo esc_html( $item['description'] ); ?></span>
								</span>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="pp-promo-getpro__cta">
					<a class="pp-promo-btn pp-promo-btn--upgrade" href="<?php echo esc_url( $upgrade ); ?>" target="_blank" rel="noopener noreferrer">
						<img class="pp-promo-btn__icon" src="<?php echo esc_url( self::icon_url( 'crown' ) ); ?>" alt="" width="18" height="18" aria-hidden="true" />
						<?php esc_html_e( 'Upgrade to Pro', 'password-protected' ); ?>
					</a>
				</div>
			</div>
		</div>
		<?php
	}

	/**
	 * Lavender locked bar + Upgrade (Figma inline Pro options).
	 * For use inside a settings field <td> (label/PRO already in <th>).
	 *
	 * @param array<string, string> $args Bar arguments.
	 * @return void
	 */
	public static function render_inline_pro_bar( $args ) {
		$defaults = array(
			'placeholder' => '',
			'description' => '',
			'upgrade_url' => PP_Promo_Registry::URL_GET_PRO_UPGRADE,
		);

		$args = wp_parse_args( $args, $defaults );
		?>
		<div class="pp-promo-inline-row__bar">
			<span class="pp-promo-inline-row__bar-text"><?php echo esc_html( $args['placeholder'] ); ?></span>
			<a class="pp-promo-btn pp-promo-btn--upgrade pp-promo-btn--sm" href="<?php echo esc_url( $args['upgrade_url'] ); ?>" target="_blank" rel="noopener noreferrer">
				<img class="pp-promo-btn__icon" src="<?php echo esc_url( self::icon_url( 'crown' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
				<?php esc_html_e( 'Upgrade to Pro', 'password-protected' ); ?>
			</a>
		</div>
		<?php if ( $args['description'] ) : ?>
			<p class="description pp-promo-inline-row__hint"><?php echo esc_html( $args['description'] ); ?></p>
		<?php endif; ?>
		<?php
	}

	/**
	 * Inline Pro upsell row (General redirect, captcha providers).
	 *
	 * @param array<string, string> $args Row arguments.
	 * @return void
	 */
	public static function render_inline_pro_row( $args ) {
		$defaults = array(
			'label'       => '',
			'description' => '',
			'placeholder' => '',
			'upgrade_url' => PP_Promo_Registry::URL_GET_PRO_UPGRADE,
			'show_docs'   => false,
			'docs_url'    => '',
			'disabled'    => true,
			'input_type'  => 'text',
			'layout'      => 'default', // default | bar (Figma Captcha inline).
			'input_name'  => '',
			'input_id'    => '',
		);

		$args   = wp_parse_args( $args, $defaults );
		$is_bar = ( 'bar' === $args['layout'] );
		$row_class = $is_bar ? 'pp-promo-inline-row pp-promo-inline-row--bar' : 'pp-promo-inline-row';

		?>
		<tr class="<?php echo esc_attr( $row_class ); ?>">
			<th scope="row">
				<?php echo esc_html( $args['label'] ); ?>
				<span class="pp-promo-inline-row__badge"><?php esc_html_e( 'PRO', 'password-protected' ); ?></span>
			</th>
			<td>
				<?php if ( $is_bar ) : ?>
					<?php
					self::render_inline_pro_bar(
						array(
							'placeholder' => $args['placeholder'] ? $args['placeholder'] : $args['description'],
							'description' => $args['placeholder'] ? $args['description'] : '',
							'upgrade_url' => $args['upgrade_url'],
						)
					);
					?>
				<?php else : ?>
					<?php if ( $args['description'] ) : ?>
						<p class="description"><?php echo esc_html( $args['description'] ); ?></p>
					<?php endif; ?>

					<?php if ( 'radio' === $args['input_type'] ) : ?>
						<span class="pp-promo-inline-row__field">
							<input type="radio" disabled="disabled" id="<?php echo esc_attr( $args['input_id'] ); ?>" />
							<label for="<?php echo esc_attr( $args['input_id'] ); ?>"><?php echo esc_html( $args['label'] ); ?></label>
						</span>
					<?php else : ?>
						<input type="text" class="regular-text" disabled="disabled" id="<?php echo esc_attr( $args['input_id'] ); ?>" name="<?php echo esc_attr( $args['input_name'] ); ?>" placeholder="<?php echo esc_attr( $args['placeholder'] ? $args['placeholder'] : __( 'https://example.com/welcome', 'password-protected' ) ); ?>" />
					<?php endif; ?>

					<div class="pp-promo-inline-row__actions">
						<a class="pp-promo-btn pp-promo-btn--upgrade pp-promo-btn--sm" href="<?php echo esc_url( $args['upgrade_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							<img class="pp-promo-btn__icon" src="<?php echo esc_url( self::icon_url( 'crown' ) ); ?>" alt="" width="14" height="14" aria-hidden="true" />
							<?php esc_html_e( 'Upgrade to Pro', 'password-protected' ); ?>
						</a>
						<?php if ( $args['show_docs'] && $args['docs_url'] ) : ?>
							<a class="pp-promo-btn pp-promo-btn--docs pp-promo-btn--sm" href="<?php echo esc_url( $args['docs_url'] ); ?>" target="_blank" rel="noopener noreferrer">
								<?php esc_html_e( 'Documentation', 'password-protected' ); ?>
								<img class="pp-promo-btn__icon" src="<?php echo esc_url( self::icon_url( 'external-link' ) ); ?>" alt="" width="12" height="12" aria-hidden="true" />
							</a>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</td>
		</tr>
		<?php
	}

	/**
	 * Scan promo screenshot directory for numbered PNGs.
	 *
	 * @param string $dir Folder under assets/images/marketing/promo/.
	 * @return string[]
	 */
	public static function get_screenshot_urls( $dir ) {
		if ( empty( $dir ) ) {
			return array();
		}

		$base_path = PASSWORD_PROTECTED_DIR . 'assets/images/marketing/promo/' . $dir . '/';
		$base_url  = PASSWORD_PROTECTED_URL . 'assets/images/marketing/promo/' . $dir . '/';
		$urls      = array();

		for ( $i = 1; $i <= 12; $i++ ) {
			$filename = sprintf( '%02d.png', $i );
			if ( file_exists( $base_path . $filename ) ) {
				$urls[] = $base_url . $filename;
			}
		}

		return $urls;
	}

}
