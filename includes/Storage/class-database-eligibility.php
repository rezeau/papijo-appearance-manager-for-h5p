<?php
/** Local, read-only eligibility checks. Never opens a connection or issues SQL.
 * @license GPL-3.0-or-later
 */
namespace Papijo\H5PThemerWordPress\Storage;

final class Database_Eligibility {
    /** Constant diagnostic or empty string; eligibility is not connectivity/readiness. */
    public static function reason() {
        if (!function_exists('is_multisite') || is_multisite() || !function_exists('get_current_blog_id')) { return 'storage_environment_unsupported'; }
        if (!isset($GLOBALS['wpdb']) || !is_object($GLOBALS['wpdb']) || get_class($GLOBALS['wpdb']) !== 'wpdb') { return 'storage_environment_unsupported'; }
        foreach (array('DB_ENGINE', 'DATABASE_TYPE') as $marker) {
            if (defined($marker) && (!is_string(constant($marker)) || !in_array(strtolower(constant($marker)), array('mysql', 'mariadb'), true))) { return 'storage_environment_unsupported'; }
        }
        if (defined('SQLITE_DB_DROPIN_VERSION') || defined('SQLITE_DRIVER_VERSION') || (isset($GLOBALS['wpdb']->is_mysql) && false === $GLOBALS['wpdb']->is_mysql)) { return 'storage_environment_unsupported'; }
        // Independent connections cannot reproduce unknown drop-in routing/credentials.
        if (!defined('WP_CONTENT_DIR') || file_exists(WP_CONTENT_DIR . '/db.php') || !empty($GLOBALS['db_servers'])) { return 'storage_environment_unsupported'; }
        if (!extension_loaded('mysqli')) { return 'storage_environment_unsupported'; }
        foreach (array('DB_USER', 'DB_PASSWORD', 'DB_NAME', 'DB_HOST') as $name) {
            if (!defined($name) || !is_string(constant($name))) { return 'storage_environment_unsupported'; }
        }
        // Empty passwords and anonymous MySQL users are valid connection settings.
        if (trim(DB_NAME) === '' || trim(DB_HOST) === '' || stripos(ltrim(DB_HOST), 'p:') === 0 || defined('WP_SETUP_CONFIG')) { return 'storage_environment_unsupported'; }
        return '';
    }
    public static function require_supported() {
        if (self::reason() !== '') { throw new Storage_Exception('storage_environment_unsupported'); }
    }
    public static function message() {
        return __('Storage is unavailable in this database environment. It requires single-site WordPress with standard MySQL/MariaDB wpdb, mysqli, nonpersistent connection settings and no database drop-in or routing. The plugin-owned tables require InnoDB. Check these requirements with your host; existing data is preserved.', 'papijo-appearance-manager-for-h5p');
    }
}
