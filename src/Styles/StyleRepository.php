<?php
/**
 * Dynamic style collection.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks\Styles;

use SoloBlocks\Contracts\Service;
use WP_HTML_Tag_Processor;
use WP_Style_Engine_CSS_Rules_Store;

defined( 'ABSPATH' ) || exit;

/**
 * Collects CSS produced while server-rendered blocks render, and prints it once.
 *
 * Most styling never reaches this class: block supports are handled by WordPress
 * itself, and static blocks write CSS custom properties onto their own wrapper in
 * `save()`. What is left — rules a block can only resolve on the server — is
 * funnelled through the Style Engine here, so declarations are sanitised, preset
 * references expand to theme custom properties, and identical rules collapse
 * into one.
 *
 * Everything lands in a single named Style Engine store. The store is flushed
 * late in `wp_head` for markup rendered before the head closed (block themes,
 * template parts) and early in `wp_footer` for everything after it; each rule
 * prints at most once.
 */
final class StyleRepository implements Service {

	private const string CONTEXT = 'solo-blocks';

	/**
	 * Hashes of stylesheets already written to the page.
	 *
	 * @var array<string, true>
	 */
	private array $printed = array();

	/**
	 * Binds the service to WordPress.
	 */
	public function register(): void {
		add_action( 'wp_head', $this->flush( ... ), 100 );
		add_action( 'wp_footer', $this->flush( ... ), 0 );
	}

	/**
	 * Adds a rule expressed as block-style data.
	 *
	 * Values pass through the Style Engine, so preset references such as
	 * `var:preset|spacing|40` resolve to the theme's custom properties.
	 *
	 * @param string               $selector     CSS selector.
	 * @param array<string, mixed> $block_styles Block style data, e.g. `array( 'spacing' => array( 'padding' => ... ) )`.
	 * @param string|null          $at_rule      Optional wrapping at-rule, e.g. `@container (min-width: 48rem)`.
	 */
	public function add( string $selector, array $block_styles, ?string $at_rule = null ): void {
		if ( array() === $block_styles ) {
			return;
		}

		$parsed = wp_style_engine_get_styles( $block_styles );

		$this->add_declarations( $selector, $parsed['declarations'] ?? array(), $at_rule );
	}

	/**
	 * Adds a rule from literal declarations, for properties the Style Engine has
	 * no schema for — custom properties, hover states, and the like.
	 *
	 * @param string               $selector     CSS selector.
	 * @param array<string, mixed> $declarations Property/value pairs. Empty and non-scalar values are dropped.
	 * @param string|null          $at_rule      Optional wrapping at-rule.
	 */
	public function add_declarations( string $selector, array $declarations, ?string $at_rule = null ): void {
		$declarations = array_filter(
			$declarations,
			static fn ( mixed $value ): bool => is_scalar( $value ) && '' !== trim( (string) $value )
		);

		if ( '' === trim( $selector ) || array() === $declarations ) {
			return;
		}

		// Stored in the context; the compiled return value is intentionally discarded.
		wp_style_engine_get_stylesheet_from_css_rules(
			array(
				array(
					'selector'     => $selector,
					'declarations' => array_map( strval( ... ), $declarations ),
					'rules_group'  => $at_rule ?? '',
				),
			),
			array( 'context' => self::CONTEXT )
		);
	}

	/**
	 * Prints everything collected so far, then empties the store.
	 *
	 * Draining matters: `wp_head` and `wp_footer` both flush, and without it the
	 * footer pass would reprint every rule the head pass already emitted.
	 */
	public function flush(): void {
		$css = trim(
			wp_style_engine_get_stylesheet_from_context(
				self::CONTEXT,
				array(
					'optimize' => true,
					'prettify' => false,
				)
			)
		);

		$this->drain();

		if ( '' === $css ) {
			return;
		}

		$hash = md5( $css );

		if ( isset( $this->printed[ $hash ] ) ) {
			return;
		}

		$this->printed[ $hash ] = true;

		$processor = new WP_HTML_Tag_Processor( '<style></style>' );
		$processor->next_tag();
		$processor->set_modifiable_text( $css );

		echo $processor->get_updated_html() . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped by the HTML API.
	}

	/**
	 * Empties this plugin's Style Engine store, leaving every other store alone.
	 */
	private function drain(): void {
		$store = WP_Style_Engine_CSS_Rules_Store::get_store( self::CONTEXT );

		foreach ( array_keys( $store->get_all_rules() ) as $key ) {
			$store->remove_rule( (string) $key );
		}
	}
}
