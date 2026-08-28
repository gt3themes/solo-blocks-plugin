<?php
/**
 * Plugin Name:       Solo Blocks
 * Plugin URI:        https://soloblocks.com/
 * Description:       Custom blocks for the WordPress block editor, built on the Interactivity API.
 * Version:           2.0.0
 * Requires at least: 7.1
 * Requires PHP:      8.3
 * Author:            SoloBlocks
 * Author URI:        https://soloblocks.com/
 * License:           GPL-3.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       solo-blocks
 * Domain Path:       /languages
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks;

defined( 'ABSPATH' ) || exit;

/**
 * Minimum supported environment. Anything older is refused outright rather than
 * degraded — this plugin targets PHP 8.3+, WordPress 7.1+ and evergreen browsers.
 */
const MINIMUM_PHP = '8.3';
const MINIMUM_WP  = '7.1';

require_once __DIR__ . '/src/Requirements.php';

if ( ! Requirements::are_met( __FILE__, MINIMUM_PHP, MINIMUM_WP ) ) {
	return;
}

require_once __DIR__ . '/src/autoload.php';

Plugin::boot( __FILE__ );
