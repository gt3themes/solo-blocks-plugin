<?php
/**
 * Block registration.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks\Blocks;

use SoloBlocks\Contracts\Service;
use SoloBlocks\Plugin;
use WP_Block_Type;
use WP_Block_Type_Registry;

defined( 'ABSPATH' ) || exit;

/**
 * Registers every built block in one pass.
 *
 * Blocks are discovered from the build manifest that `wp-scripts build
 * --blocks-manifest` emits, so WordPress reads and parses a single PHP file
 * instead of one `block.json` per block.
 *
 * A block becomes server-rendered simply by shipping a `render.php` next to its
 * `block.json` — there is no separate PHP class hierarchy. Everything else is a
 * static block whose behaviour lives in an Interactivity API store.
 */
final class Registry implements Service {

	private const string BUILD_DIR = 'build';
	private const string MANIFEST  = 'build/blocks-manifest.php';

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
		add_action( 'init', $this->register_blocks( ... ) );
		add_action( 'init', $this->register_translations( ... ), 20 );
	}

	/**
	 * Registers all blocks from the build manifest.
	 */
	public function register_blocks(): void {
		$manifest = $this->plugin->path( self::MANIFEST );

		if ( ! is_readable( $manifest ) ) {
			$this->warn_about_missing_build();

			return;
		}

		wp_register_block_types_from_metadata_collection(
			$this->plugin->path( self::BUILD_DIR ),
			$manifest
		);

		/**
		 * Fires once every bundled block has been registered.
		 *
		 * @since 2.0.0
		 *
		 * @param Registry $registry Block registry.
		 */
		do_action( 'solo_blocks_registered', $this );
	}

	/**
	 * Points editor scripts at the plugin's own translation files.
	 *
	 * Block metadata strings are translated by WordPress automatically; strings
	 * inside the editor bundles are not.
	 */
	public function register_translations(): void {
		foreach ( $this->get_block_types() as $block_type ) {
			foreach ( (array) $block_type->editor_script_handles as $handle ) {
				wp_set_script_translations(
					$handle,
					Plugin::TEXT_DOMAIN,
					$this->plugin->path( 'languages' )
				);
			}
		}
	}

	/**
	 * Returns every registered block type belonging to this plugin.
	 *
	 * @return array<string, WP_Block_Type>
	 */
	public function get_block_types(): array {
		$prefix = Plugin::BLOCK_NAMESPACE . '/';

		return array_filter(
			WP_Block_Type_Registry::get_instance()->get_all_registered(),
			static fn ( string $name ): bool => str_starts_with( $name, $prefix ),
			ARRAY_FILTER_USE_KEY
		);
	}

	/**
	 * Tells an administrator that the plugin was installed without its build output.
	 */
	private function warn_about_missing_build(): void {
		add_action(
			'admin_notices',
			static function (): void {
				if ( ! current_user_can( 'activate_plugins' ) ) {
					return;
				}

				printf(
					'<div class="notice notice-error"><p><strong>%s</strong> %s <code>npm install &amp;&amp; npm run build</code></p></div>',
					esc_html__( 'Solo Blocks has no compiled blocks.', 'solo-blocks' ),
					esc_html__( 'Build the plugin before using it:', 'solo-blocks' )
				);
			}
		);
	}
}
