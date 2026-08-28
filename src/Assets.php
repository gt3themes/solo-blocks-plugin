<?php
/**
 * Shared asset registration.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks;

use SoloBlocks\Contracts\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Registers the two bundles every block shares.
 *
 * Blocks never enqueue these directly. The build declares them as externals, so
 * each block's generated `.asset.php` already lists whichever one it uses, and
 * WordPress loads it as an ordinary dependency — once per page, however many
 * blocks are on it.
 *
 * `solo-blocks-editor` is a classic script (the editor is not module-based yet).
 * `@solo-blocks/interactivity` is a script module, loaded natively by the browser
 * and only on pages that actually contain an interactive block.
 */
final class Assets implements Service {

	public const string EDITOR_HANDLE = 'solo-blocks-editor';
	public const string MODULE_ID     = '@solo-blocks/interactivity';

	/**
	 * Constructor.
	 *
	 * @param Plugin $plugin Plugin container.
	 */
	public function __construct( private readonly Plugin $plugin ) {}

	/**
	 * Binds the service to WordPress.
	 */
	public function register(): void {
		// Priority 5: blocks register on `init` at the default priority and their
		// dependencies must already exist by then.
		add_action( 'init', $this->register_assets( ... ), 5 );
	}

	/**
	 * Registers the shared editor script and the shared interactivity module.
	 */
	public function register_assets(): void {
		$editor = $this->asset( 'build/editor.asset.php' );

		if ( null !== $editor ) {
			wp_register_script(
				self::EDITOR_HANDLE,
				$this->plugin->url( 'build/editor.js' ),
				$editor['dependencies'],
				$editor['version'],
				array( 'in_footer' => true )
			);

			wp_set_script_translations(
				self::EDITOR_HANDLE,
				Plugin::TEXT_DOMAIN,
				$this->plugin->path( 'languages' )
			);
		}


		$interactivity = $this->asset( 'build/modules/interactivity.asset.php' );

		if ( null !== $interactivity ) {
			wp_register_script_module(
				self::MODULE_ID,
				$this->plugin->url( 'build/modules/interactivity.js' ),
				$interactivity['dependencies'],
				$interactivity['version']
			);
		}
	}

	/**
	 * Reads a generated asset manifest.
	 *
	 * @param string $relative Path to the `.asset.php` file, relative to the plugin root.
	 * @return array{dependencies: array<int, string|array<string, mixed>>, version: string}|null
	 */
	private function asset( string $relative ): ?array {
		$path = $this->plugin->path( $relative );

		if ( ! is_readable( $path ) ) {
			return null;
		}

		$asset = require $path;

		if ( ! is_array( $asset ) ) {
			return null;
		}

		return array(
			'dependencies' => (array) ( $asset['dependencies'] ?? array() ),
			'version'      => (string) ( $asset['version'] ?? Plugin::VERSION ),
		);
	}
}
