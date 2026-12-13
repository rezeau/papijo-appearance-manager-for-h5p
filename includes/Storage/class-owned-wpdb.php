<?php
/** Lazily loaded only inside WordPress, when an explicit storage operation runs. */
namespace Papijo\H5PThemerWordPress\Storage;

if ( ! class_exists( 'wpdb', false ) ) { return; }

/**
 * A private session avoids joining/committing another plugin's transaction.
 * Disable WordPress's fatal connection-error page; callers receive diagnostics.
 * @license GPL-3.0-or-later
 */
final class Owned_WPDB extends \wpdb {
	private $connect_attempted = false;
	private $usable = true;
	private $session;
	private $diagnosing = false;
	private $server_error = 0;
	/** Suppress wpdb output before parent bootstrap; PHP warnings become constant failures. */
	public function __construct( $user, $password, $database, $host ) {
		$this->session = new \stdClass();
		$this->suppress_errors( true );
		// phpcs:ignore PluginCheck.CodeAnalysis.PHPErrorReporting.DirectErrorReportingCall, WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting -- Read the caller mask without changing it so finally can restore it after bootstrap failures.
		$reporting = error_reporting();
		// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_set_error_handler -- Intercept sensitive constructor warnings/notices as constant failures; finally restores the previous handler.
		set_error_handler( static function () { throw new Storage_Exception( 'storage_read_failed' ); }, E_WARNING | E_NOTICE | E_USER_WARNING | E_USER_NOTICE );
		try {
			parent::__construct( $user, $password, $database, $host );
			if ( ! $this->ready || ! empty( $this->last_error ) ) { throw new Storage_Exception( 'storage_read_failed' ); }
		}
		catch ( \Throwable $error ) {
			try { $this->close(); } catch ( \Throwable $ignored ) {}
			throw new Storage_Exception( 'storage_read_failed' );
		// phpcs:ignore PluginCheck.CodeAnalysis.PHPErrorReporting.DirectErrorReportingCall, WordPress.PHP.DevelopmentFunctions.prevent_path_disclosure_error_reporting -- Restore only the captured caller mask if bootstrap or cleanup changed it; do not select a new reporting policy.
		} finally { restore_error_handler(); error_reporting( $reporting ); }
	}
	/** Exactly one connection attempt for this object, including bootstrap. */
	public function db_connect( $allow_bail = true ) {
		if ( $this->connect_attempted ) { $this->usable = false; return false; }
		$this->connect_attempted = true;
		return parent::db_connect( false );
	}
	public function check_connection( $allow_bail = true ) {
		$this->usable = false;
		return false;
	}
	/** Opaque operation-local token, never a MySQL thread ID or a liveness probe. */
	public function session_token() { return $this->usable ? $this->session : null; }
	/** All queries are single-attempt, including reads, locks and diagnostics. */
	public function query_once( $query ) { return $this->query( $query ); }
	public function query( $query ) {
		if ( ! $this->usable ) { $this->server_error = 0; $this->last_error = 'storage_read_failed'; return false; }
		if ( $this->diagnosing ) { return parent::query( $query ); }
		$this->server_error = 0;
		$before = $this->num_queries;
		try { $result = parent::query( $query ); }
		catch ( \Throwable $error ) { $this->usable = false; throw new Storage_Exception( 'storage_read_failed' ); }
		if ( $result !== false ) { return $result; }
		// Client-side rejection, filtering or a lost session cannot supply server diagnostics.
		if ( ! $this->usable || $this->num_queries !== $before + 1 || $this->last_query !== $query ) {
			$this->usable = false; $this->last_error = 'storage_read_failed'; return false;
		}
		// Capture immediately, before callers or any further SQL can clear the error area.
		$saved = array();
		foreach ( array( 'last_error', 'last_query', 'last_result', 'num_rows', 'rows_affected', 'insert_id' ) as $key ) { $saved[$key] = $this->$key; }
		$this->diagnosing = true;
		try {
			$rows = parent::get_results( 'SHOW ERRORS LIMIT 2', 'ARRAY_A' );
			if ( $this->usable && $this->num_queries === $before + 2 && $this->last_query === 'SHOW ERRORS LIMIT 2' && ! $this->last_error && is_array( $rows ) && count( $rows ) === 1 &&
				isset( $rows[0]['Level'], $rows[0]['Code'] ) && $rows[0]['Level'] === 'Error' &&
				preg_match( '/\A[1-9][0-9]{0,4}\z/', (string) $rows[0]['Code'] ) && (int) $rows[0]['Code'] <= 65535 ) {
				$this->server_error = (int) $rows[0]['Code'];
			}
		} catch ( \Throwable $ignored ) { $this->server_error = 0; }
		finally {
			$this->diagnosing = false;
			foreach ( $saved as $key => $value ) { $this->$key = $value; }
			if ( ! $this->last_error ) { $this->last_error = 'storage_read_failed'; }
		}
		if ( in_array( $this->server_error, array( 0, 2006, 2013, 2055 ), true ) ) { $this->usable = false; }
		return false;
	}
	/** Cached server code for the immediately preceding failed statement, or zero. */
	public function error_number() { return $this->server_error; }
	public function bail( $message, $error_code = '500' ) {
		try { $this->close(); } catch ( \Throwable $ignored ) { /* Preserve a constant diagnostic. */ }
		throw new Storage_Exception( 'storage_read_failed' );
	}
	public function close() {
		$this->usable = false;
		// wpdb::prepare() registers this session's own placeholder filter.
		remove_filter( 'query', array( $this, 'remove_placeholder_escape' ), 0 );
		return parent::close();
	}
}
