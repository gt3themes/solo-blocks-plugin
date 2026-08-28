<?php
/**
 * Class loading.
 *
 * Prefers Composer's optimised classmap when the plugin was built with it, and
 * falls back to a minimal PSR-4 loader so a source checkout runs without
 * `composer install`.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

defined( 'ABSPATH' ) || exit;

$soloblocks_composer = dirname( __DIR__ ) . '/vendor/autoload.php';

if ( is_readable( $soloblocks_composer ) ) {
	require_once $soloblocks_composer;

	return;
}

spl_autoload_register(
	static function ( string $class_name ): void {
		$prefix = 'SoloBlocks\\';

		if ( ! str_starts_with( $class_name, $prefix ) ) {
			return;
		}

		$relative = substr( $class_name, strlen( $prefix ) );
		$path     = __DIR__ . '/' . str_replace( '\\', '/', $relative ) . '.php';

		if ( is_readable( $path ) ) {
			require_once $path;
		}
	}
);
