<?php
/** @package Papijo\H5PThemerWordPress @license GPL-3.0-or-later */
namespace Papijo\H5PThemerWordPress\Theme;

/** Immutable, pinned data. Callers receive arrays by value, never references. */
final class Preset_Catalog {
	const VERSION = 'moodle-478fed30d2a4';
	const DARK_VERSION = 'appearance-manager-dark-1';

	/** Current choices; explicit revisions remain exact historical data. */
	public function all( $version = null ) {
		if ( null === $version ) {
			$catalog = $this->all( self::VERSION );
			$catalog['data']['dark'] = $this->get( 'dark', self::DARK_VERSION )['data'];
			return $catalog;
		}
		if ( self::VERSION !== $version ) {
			return array( 'data' => null, 'errors' => array( 'unknown_preset_version' ) );
		}
		static $catalog;
		if ( null === $catalog ) {
			$catalog = require dirname( __DIR__, 2 ) . '/presets/moodle-478fed30d2a4.php';
		}
		return array( 'data' => $catalog, 'errors' => array() );
	}

	public function get( $id, $version ) {
		if ( self::DARK_VERSION === $version ) {
			if ( 'dark' !== $id ) {
				return array( 'data' => null, 'errors' => array( 'unknown_preset_id' ) );
			}
			$preset = $this->get( 'dark', self::VERSION );
			$revision = require dirname( __DIR__, 2 ) . '/presets/appearance-manager-dark-1.php';
			$preset['data']['version'] = self::DARK_VERSION;
			$preset['data']['colors'] = array_replace( $preset['data']['colors'], $revision['colors'] );
			$preset['data']['provenance']['adaptation'] = $revision['provenance'];
			return $preset;
		}
		$catalog = $this->all( $version );
		if ( $catalog['errors'] ) {
			return $catalog;
		}
		if ( ! is_string( $id ) || ! array_key_exists( $id, $catalog['data'] ) ) {
			return array( 'data' => null, 'errors' => array( 'unknown_preset_id' ) );
		}
		return array( 'data' => $catalog['data'][ $id ], 'errors' => array() );
	}

	public function current( $id ) {
		return $this->get( $id, 'dark' === $id ? self::DARK_VERSION : self::VERSION );
	}
}
