<?php
/** Factory for private, short-lived WordPress database sessions. */
namespace Papijo\H5PThemerWordPress\Storage;

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-database-eligibility.php';

/** @license GPL-3.0-or-later */
final class WordPress_Connections {
	private $blog;
	public function open() {
		Database_Eligibility::require_supported();
		$blog = get_current_blog_id();
		if ( null !== $this->blog && $this->blog !== $blog ) { throw new Storage_Exception( 'storage_environment_unsupported' ); }
		$this->blog = $blog;
		require_once __DIR__ . '/class-owned-wpdb.php';
		try { $db = new Owned_WPDB( DB_USER, DB_PASSWORD, DB_NAME, DB_HOST ); }
		catch ( \Throwable $error ) { throw new Storage_Exception( 'storage_read_failed' ); }
		$db->suppress_errors( true );
		if ( ! $db->ready ) { $db->close(); throw new Storage_Exception( 'storage_read_failed' ); }
		return array( $db, $GLOBALS['wpdb']->options );
	}
}
