<?php
/**
 * SVG sanitisation.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks\Media;

use DOMAttr;
use DOMDocument;
use DOMElement;

defined( 'ABSPATH' ) || exit;

/**
 * Strips everything scriptable out of an SVG document.
 *
 * This is an allow-list: an element or attribute survives only if it appears in
 * the tables below. That is deliberately stricter than a deny-list, which has to
 * be right about every attack it has never seen — an SVG is a full XML document
 * that can carry scripts, external references, and entity expansions.
 */
final class SvgSanitizer {

	/**
	 * Elements permitted in a sanitised document.
	 *
	 * @var array<int, string>
	 */
	private const array ALLOWED_ELEMENTS = array(
		'svg',
		'g',
		'defs',
		'symbol',
		'use',
		'title',
		'desc',
		'path',
		'rect',
		'circle',
		'ellipse',
		'line',
		'polyline',
		'polygon',
		'text',
		'tspan',
		'textpath',
		'lineargradient',
		'radialgradient',
		'stop',
		'clippath',
		'mask',
		'pattern',
		'marker',
		'style',
	);

	/**
	 * Attribute names permitted on any allowed element.
	 *
	 * @var array<int, string>
	 */
	private const array ALLOWED_ATTRIBUTES = array(
		'id',
		'class',
		'style',
		'd',
		'fill',
		'fill-opacity',
		'fill-rule',
		'stroke',
		'stroke-width',
		'stroke-linecap',
		'stroke-linejoin',
		'stroke-dasharray',
		'stroke-dashoffset',
		'stroke-opacity',
		'stroke-miterlimit',
		'opacity',
		'transform',
		'viewbox',
		'width',
		'height',
		'x',
		'y',
		'x1',
		'y1',
		'x2',
		'y2',
		'cx',
		'cy',
		'r',
		'rx',
		'ry',
		'points',
		'offset',
		'stop-color',
		'stop-opacity',
		'gradientunits',
		'gradienttransform',
		'spreadmethod',
		'patternunits',
		'patterncontenrunits',
		'clip-path',
		'clip-rule',
		'mask',
		'marker-start',
		'marker-mid',
		'marker-end',
		'preserveaspectratio',
		'xmlns',
		'xmlns:xlink',
		'version',
		'font-family',
		'font-size',
		'font-weight',
		'font-style',
		'text-anchor',
		'dominant-baseline',
		'letter-spacing',
		'aria-hidden',
		'aria-label',
		'aria-labelledby',
		'role',
		'focusable',
	);

	/**
	 * Attributes that hold a reference and therefore need value checking.
	 *
	 * @var array<int, string>
	 */
	private const array REFERENCE_ATTRIBUTES = array( 'href', 'xlink:href', 'fill', 'stroke', 'clip-path', 'mask', 'style' );

	/**
	 * Sanitises an SVG document.
	 *
	 * @param string $svg Raw file contents.
	 * @return string|null Sanitised markup, or null when the input is not usable SVG.
	 */
	public function sanitize( string $svg ): ?string {
		if ( '' === trim( $svg ) ) {
			return null;
		}

		// A DOCTYPE is the entry point for entity-expansion and XXE payloads.
		if ( preg_match( '/<!(?:DOCTYPE|ENTITY)/i', $svg ) ) {
			return null;
		}

		$previous = libxml_use_internal_errors( true );

		$document                      = new DOMDocument();
		$document->preserveWhiteSpace  = false;
		$document->strictErrorChecking = false;

		// LIBXML_NONET blocks network access; entity substitution is left off.
		$loaded = $document->loadXML( $svg, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );

		libxml_clear_errors();
		libxml_use_internal_errors( $previous );

		if ( ! $loaded || ! $document->documentElement instanceof DOMElement ) {
			return null;
		}

		if ( 'svg' !== strtolower( $document->documentElement->nodeName ) ) {
			return null;
		}

		$this->clean( $document->documentElement );

		$result = $document->saveXML( $document->documentElement );

		return is_string( $result ) ? $result : null;
	}

	/**
	 * Recursively removes disallowed nodes and attributes.
	 *
	 * @param DOMElement $element Element to clean.
	 */
	private function clean( DOMElement $element ): void {
		// Iterate over a snapshot: removing nodes mutates the live child list.
		foreach ( iterator_to_array( $element->childNodes ) as $child ) {
			if ( $child instanceof DOMElement ) {
				if ( ! in_array( strtolower( $child->nodeName ), self::ALLOWED_ELEMENTS, true ) ) {
					$element->removeChild( $child );

					continue;
				}

				$this->clean( $child );

				continue;
			}

			// Processing instructions can carry stylesheets that execute script.
			if ( XML_PI_NODE === $child->nodeType ) {
				$element->removeChild( $child );
			}
		}

		$this->clean_attributes( $element );
	}

	/**
	 * Removes disallowed and dangerous attributes from a single element.
	 *
	 * @param DOMElement $element Element to clean.
	 */
	private function clean_attributes( DOMElement $element ): void {
		foreach ( iterator_to_array( $element->attributes ) as $attribute ) {
			if ( ! $attribute instanceof DOMAttr ) {
				continue;
			}

			$name  = strtolower( $attribute->nodeName );
			$value = $attribute->nodeValue ?? '';

			// Every event handler, without needing to enumerate them.
			if ( str_starts_with( $name, 'on' ) ) {
				$element->removeAttributeNode( $attribute );

				continue;
			}

			$is_reference = in_array( $name, self::REFERENCE_ATTRIBUTES, true );

			if ( ! $is_reference && ! in_array( $name, self::ALLOWED_ATTRIBUTES, true ) ) {
				$element->removeAttributeNode( $attribute );

				continue;
			}

			if ( $is_reference && ! $this->is_safe_reference( $value ) ) {
				$element->removeAttributeNode( $attribute );
			}
		}
	}

	/**
	 * Decides whether a reference value is safe to keep.
	 *
	 * Only same-document fragments and plain colour or keyword values survive;
	 * anything pointing off-document is dropped, which also removes `javascript:`
	 * and `data:` payloads without having to recognise their many encodings.
	 *
	 * @param string $value Attribute value.
	 */
	private function is_safe_reference( string $value ): bool {
		$normalised = strtolower( preg_replace( '/\s+/', '', $value ) ?? $value );

		if ( str_contains( $normalised, 'javascript:' ) || str_contains( $normalised, 'data:' ) ) {
			return false;
		}

		if ( preg_match( '/url\((?![\'"]?#)/i', $normalised ) ) {
			return false;
		}

		if ( str_starts_with( $normalised, 'http:' ) || str_starts_with( $normalised, 'https:' ) || str_starts_with( $normalised, '//' ) ) {
			return false;
		}

		return true;
	}
}
