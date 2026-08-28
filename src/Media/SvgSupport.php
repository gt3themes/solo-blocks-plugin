<?php
/**
 * SVG upload support.
 *
 * @package SoloBlocks
 */

declare( strict_types=1 );

namespace SoloBlocks\Media;

use SoloBlocks\Contracts\Service;
use SoloBlocks\Plugin;

defined( 'ABSPATH' ) || exit;

/**
 * Allows SVG uploads, sanitising every file on the way in.
 *
 * Off by default. WordPress refuses SVG for a good reason: it is an executable
 * document format, and an upload form that accepts one hands every contributor a
 * stored-XSS primitive. Switching it on therefore takes a deliberate opt-in, and
 * even then it is limited to users trusted with unfiltered markup, with the file
 * rewritten through {@see SvgSanitizer} before it is stored.
 */
final class SvgSupport implements Service {

	private const string MIME_TYPE = 'image/svg+xml';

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
		if ( ! $this->is_enabled() ) {
			return;
		}

		add_filter( 'upload_mimes', $this->allow_mime_type( ... ) );
		add_filter( 'wp_check_filetype_and_ext', $this->check_filetype( ... ), 10, 4 );
		add_filter( 'wp_handle_upload_prefilter', $this->sanitize_upload( ... ) );
		add_filter( 'wp_generate_attachment_metadata', $this->add_dimensions( ... ), 10, 2 );
	}

	/**
	 * Whether SVG uploads are enabled for the current user.
	 */
	private function is_enabled(): bool {
		/**
		 * Filters whether SVG uploads are accepted.
		 *
		 * Enabling this permits an executable document format into the media
		 * library. Every accepted file is sanitised first, but the capability
		 * gate below is the more important half of the protection — keep it.
		 *
		 * @since 2.0.0
		 *
		 * @param bool $enabled Whether SVG uploads are allowed. Default false.
		 */
		return (bool) apply_filters( 'solo_blocks_allow_svg_uploads', false );
	}

	/**
	 * Adds the SVG mime type for users trusted with unfiltered markup.
	 *
	 * @param array<string, string> $mimes Allowed mime types keyed by extension pattern.
	 * @return array<string, string>
	 */
	public function allow_mime_type( array $mimes ): array {
		if ( ! current_user_can( 'unfiltered_html' ) ) {
			return $mimes;
		}

		$mimes['svg'] = self::MIME_TYPE;

		return $mimes;
	}

	/**
	 * Stops WordPress's real-mime sniffing from rejecting a valid SVG.
	 *
	 * @param array{ext: string|false, type: string|false, proper_filename: string|false} $checked  Detected values.
	 * @param string                                                                      $file     Full path to the file.
	 * @param string                                                                      $filename Filename.
	 * @param array<string, string>|null                                                  $mimes    Allowed mime types.
	 * @return array{ext: string|false, type: string|false, proper_filename: string|false}
	 */
	public function check_filetype( array $checked, string $file, string $filename, ?array $mimes ): array {
		if ( ! str_ends_with( strtolower( $filename ), '.svg' ) ) {
			return $checked;
		}

		if ( ! current_user_can( 'unfiltered_html' ) ) {
			return $checked;
		}

		$checked['ext']  = 'svg';
		$checked['type'] = self::MIME_TYPE;

		return $checked;
	}

	/**
	 * Sanitises an uploaded SVG in place, rejecting anything unparseable.
	 *
	 * @param array{name: string, type: string, tmp_name: string, error: int, size: int, sb_error?: string} $file Upload data.
	 * @return array{name: string, type: string, tmp_name: string, error: int|string, size: int}
	 */
	public function sanitize_upload( array $file ): array {
		if ( self::MIME_TYPE !== $file['type'] ) {
			return $file;
		}

		if ( ! current_user_can( 'unfiltered_html' ) ) {
			$file['error'] = __( 'You are not allowed to upload SVG files.', 'solo-blocks' );

			return $file;
		}

		$contents = file_get_contents( $file['tmp_name'] ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Reading the just-uploaded temp file.

		if ( false === $contents ) {
			$file['error'] = __( 'The uploaded SVG file could not be read.', 'solo-blocks' );

			return $file;
		}

		$sanitized = $this->plugin->get( SvgSanitizer::class )->sanitize( $contents );

		if ( null === $sanitized ) {
			$file['error'] = __( 'The uploaded SVG file could not be sanitised and was rejected.', 'solo-blocks' );

			return $file;
		}

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_file_put_contents -- Writing back the temp file before WordPress moves it.
		if ( false === file_put_contents( $file['tmp_name'], $sanitized ) ) {
			$file['error'] = __( 'The sanitised SVG file could not be written.', 'solo-blocks' );
		}

		return $file;
	}

	/**
	 * Gives SVG attachments the dimensions the media library expects.
	 *
	 * Without this an SVG reports 0×0 and renders as a hairline in the grid.
	 *
	 * @param array<string, mixed> $metadata      Attachment metadata.
	 * @param int                  $attachment_id Attachment ID.
	 * @return array<string, mixed>
	 */
	public function add_dimensions( array $metadata, int $attachment_id ): array {
		if ( self::MIME_TYPE !== get_post_mime_type( $attachment_id ) ) {
			return $metadata;
		}

		$path = get_attached_file( $attachment_id );

		if ( ! is_string( $path ) || ! is_readable( $path ) ) {
			return $metadata;
		}

		$contents = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- Local, already-sanitised attachment.

		if ( false === $contents ) {
			return $metadata;
		}

		$dimensions = $this->measure( $contents );

		if ( null === $dimensions ) {
			return $metadata;
		}

		$metadata['width']  = $dimensions['width'];
		$metadata['height'] = $dimensions['height'];

		return $metadata;
	}

	/**
	 * Reads an SVG's intrinsic size from `width`/`height`, falling back to `viewBox`.
	 *
	 * @param string $svg Sanitised SVG markup.
	 * @return array{width: int, height: int}|null
	 */
	private function measure( string $svg ): ?array {
		$previous = libxml_use_internal_errors( true );

		$xml = simplexml_load_string( $svg, 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );

		libxml_clear_errors();
		libxml_use_internal_errors( $previous );

		if ( false === $xml ) {
			return null;
		}

		$attributes = $xml->attributes();

		if ( null === $attributes ) {
			return null;
		}

		$width  = (int) round( (float) ( $attributes->width ?? 0 ) );
		$height = (int) round( (float) ( $attributes->height ?? 0 ) );

		if ( $width > 0 && $height > 0 ) {
			return array(
				'width'  => $width,
				'height' => $height,
			);
		}

		$view_box = (string) ( $attributes->viewBox ?? '' );
		$parts    = preg_split( '/[\s,]+/', trim( $view_box ), -1, PREG_SPLIT_NO_EMPTY );

		if ( ! is_array( $parts ) ) {
			return null;
		}

		if ( 4 !== count( $parts ) ) {
			return null;
		}

		$width  = (int) round( (float) $parts[2] );
		$height = (int) round( (float) $parts[3] );

		if ( $width <= 0 || $height <= 0 ) {
			return null;
		}

		return array(
			'width'  => $width,
			'height' => $height,
		);
	}
}
