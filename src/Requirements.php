<?php
/**
 * Environment gate.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks;

defined( 'ABSPATH' ) || exit;

/**
 * Verifies the runtime meets the plugin's minimums before anything else loads.
 *
 * Loaded manually — it runs before the autoloader is available.
 */
final class Requirements {

	/**
	 * Checks PHP and WordPress versions, surfacing an admin notice on failure.
	 *
	 * @param string $file        Main plugin file.
	 * @param string $minimum_php Minimum PHP version.
	 * @param string $minimum_wp  Minimum WordPress version.
	 * @return bool True when the plugin may load.
	 */
	public static function are_met( string $file, string $minimum_php, string $minimum_wp ): bool {
		$failures = array();

		if ( version_compare( PHP_VERSION, $minimum_php, '<' ) ) {
			$failures[] = sprintf(
				/* translators: 1: required PHP version, 2: current PHP version */
				__( 'PHP %1$s or newer is required. This site runs PHP %2$s.', 'solo-blocks' ),
				$minimum_php,
				PHP_VERSION
			);
		}

		if ( version_compare( get_bloginfo( 'version' ), $minimum_wp, '<' ) ) {
			$failures[] = sprintf(
				/* translators: 1: required WordPress version, 2: current WordPress version */
				__( 'WordPress %1$s or newer is required. This site runs WordPress %2$s.', 'solo-blocks' ),
				$minimum_wp,
				get_bloginfo( 'version' )
			);
		}

		if ( ! $failures ) {
			return true;
		}

		add_action(
			'admin_notices',
			static function () use ( $failures ): void {
				if ( ! current_user_can( 'activate_plugins' ) ) {
					return;
				}

				printf(
					'<div class="notice notice-error"><p><strong>%s</strong> %s</p></div>',
					esc_html__( 'Solo Blocks is inactive.', 'solo-blocks' ),
					esc_html( implode( ' ', $failures ) )
				);
			}
		);

		add_action(
			'admin_init',
			static function () use ( $file ): void {
				deactivate_plugins( plugin_basename( $file ) );
			}
		);

		return false;
	}
}
