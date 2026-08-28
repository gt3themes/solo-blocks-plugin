<?php
/**
 * Plugin container.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks;

use SoloBlocks\Blocks\Category;
use SoloBlocks\Blocks\Registry;
use SoloBlocks\Contracts\Service;
use SoloBlocks\Media\SvgSupport;
use SoloBlocks\Styles\StyleRepository;

defined( 'ABSPATH' ) || exit;

/**
 * Wires the plugin together: paths, services, and the single boot entry point.
 */
final class Plugin {

	public const string VERSION         = '2.0.0';
	public const string TEXT_DOMAIN     = 'solo-blocks';
	public const string BLOCK_NAMESPACE = 'sb';

	/**
	 * The booted instance.
	 *
	 * @var self|null
	 */
	private static ?self $instance = null;

	/**
	 * Shared instances, keyed by class name. Holds both hooked services and the
	 * plain collaborators they and the block render files depend on.
	 *
	 * @var array<class-string, object>
	 */
	private array $instances = array();

	/**
	 * Constructor. Use {@see self::boot()} rather than calling this directly.
	 *
	 * @param string $file Absolute path to the main plugin file.
	 * @param string $path Absolute path to the plugin directory, with trailing slash.
	 * @param string $url  Public URL of the plugin directory, with trailing slash.
	 */
	private function __construct(
		public readonly string $file,
		public readonly string $path,
		public readonly string $url,
	) {}

	/**
	 * Boots the plugin. Safe to call more than once; later calls are no-ops.
	 *
	 * @param string $file Absolute path to the main plugin file.
	 */
	public static function boot( string $file ): self {
		if ( self::$instance instanceof self ) {
			return self::$instance;
		}

		self::$instance = new self(
			$file,
			plugin_dir_path( $file ),
			plugin_dir_url( $file ),
		);

		self::$instance->register_services();

		return self::$instance;
	}

	/**
	 * Returns the booted instance.
	 *
	 * @throws \RuntimeException When called before boot().
	 */
	public static function instance(): self {
		if ( ! self::$instance instanceof self ) {
			throw new \RuntimeException( 'Solo Blocks has not been booted yet.' );
		}

		return self::$instance;
	}

	/**
	 * Resolves a shared instance, constructing it on first use.
	 *
	 * Every collaborator takes the plugin container as its only constructor
	 * argument, which keeps resolution to one line and avoids a DI container the
	 * size of this plugin does not need.
	 *
	 * @template T of object
	 * @phpstan-param class-string<T> $class_name
	 * @phpstan-return T
	 *
	 * @param string $class_name Class name.
	 * @return object Shared instance.
	 */
	public function get( string $class_name ): object {
		return $this->instances[ $class_name ] ??= $this->make( $class_name );
	}

	/**
	 * Constructs a collaborator, handing it the container only if it asks for one.
	 *
	 * @param class-string $class_name Class name.
	 */
	private function make( string $class_name ): object {
		$constructor = ( new \ReflectionClass( $class_name ) )->getConstructor();

		if ( null === $constructor || 0 === $constructor->getNumberOfParameters() ) {
			return new $class_name();
		}

		return new $class_name( $this );
	}

	/**
	 * Absolute path inside the plugin directory.
	 *
	 * @param string $relative Path relative to the plugin root, without a leading slash.
	 */
	public function path( string $relative = '' ): string {
		return $this->path . ltrim( $relative, '/' );
	}

	/**
	 * Public URL inside the plugin directory.
	 *
	 * @param string $relative Path relative to the plugin root, without a leading slash.
	 */
	public function url( string $relative = '' ): string {
		return $this->url . ltrim( $relative, '/' );
	}

	/**
	 * Instantiates and registers every service.
	 */
	private function register_services(): void {
		/**
		 * Filters the list of service classes the plugin boots.
		 *
		 * @since 2.0.0
		 *
		 * @param array<int, class-string<Service>> $services Service class names.
		 */
		$classes = apply_filters(
			'solo_blocks_services',
			array(
				Assets::class,
				Category::class,
				StyleRepository::class,
				Registry::class,
				SvgSupport::class,
			)
		);

		foreach ( $classes as $class_name ) {
			if ( ! is_subclass_of( $class_name, Service::class ) ) {
				continue;
			}

			$this->get( $class_name )->register();
		}
	}
}
