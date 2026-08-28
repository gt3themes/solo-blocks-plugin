<?php
/**
 * Service contract.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks\Contracts;

defined( 'ABSPATH' ) || exit;

/**
 * A unit of plugin behaviour that binds itself to WordPress hooks.
 *
 * Services are constructed eagerly but must not do work in the constructor —
 * everything belongs in register(), which runs on `plugins_loaded`.
 */
interface Service {

	/**
	 * Binds the service to WordPress.
	 */
	public function register(): void;
}
