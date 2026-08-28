<?php
/**
 * Block category.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks\Blocks;

use SoloBlocks\Contracts\Service;

defined( 'ABSPATH' ) || exit;

/**
 * Adds the plugin's own category to the block inserter.
 */
final class Category implements Service {

	public const string SLUG = 'solo-blocks';

	/**
	 * Binds the service to WordPress.
	 */
	public function register(): void {
		add_filter( 'block_categories_all', $this->add_category( ... ) );
	}

	/**
	 * Inserts the category directly after core's "design" category.
	 *
	 * @param array<int, array{slug: string, title: string, icon?: string|null}> $categories Registered categories.
	 * @return array<int, array{slug: string, title: string, icon?: string|null}>
	 */
	public function add_category( array $categories ): array {
		$slugs    = array_column( $categories, 'slug' );
		$position = array_search( 'design', $slugs, true );
		$position = false === $position ? 0 : $position + 1;

		array_splice(
			$categories,
			$position,
			0,
			array(
				array(
					'slug'  => self::SLUG,
					'title' => __( 'Solo Blocks', 'solo-blocks' ),
					'icon'  => null,
				),
			)
		);

		return $categories;
	}
}
