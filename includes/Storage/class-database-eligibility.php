<?php
/** Local, read-only eligibility checks. Never opens a connection or issues SQL.
 * @license GPL-3.0-or-later
 */
namespace Papijo\H5PThemerWordPress\Storage;

final class Database_Eligibility {
    /** Configuration classification only: never opens a connection or probes storage. */
    public static function assess() {
        try {
            $unsupported = array(); $uncertain = array();
            if (!function_exists('is_multisite') || !function_exists('get_current_blog_id')) {
                return self::assessment('uncertain', array('wordpress_context_unavailable'));
            }
            if (is_multisite()) { $unsupported[] = 'multisite'; }
            if (!isset($GLOBALS['wpdb']) || !is_object($GLOBALS['wpdb'])) {
                $uncertain[] = 'database_context_unavailable';
            } elseif (get_class($GLOBALS['wpdb']) !== 'wpdb') { $unsupported[] = 'nonstandard_database_adapter'; }
            $engines = array();
            foreach (array('DB_ENGINE', 'DATABASE_TYPE') as $marker) {
                if (!defined($marker)) { continue; }
                $value = constant($marker);
                if (!is_string($value) || trim($value) === '') { $uncertain[] = 'database_marker_invalid'; continue; }
                $value = strtolower($value);
                if (in_array($value,array('mysql','mariadb'),true)) { $engines[] = 'mysql'; }
                elseif (in_array($value,array('sqlite','sqlite3','pgsql','postgres','postgresql','mssql','sqlsrv'),true)) {
                    $engines[] = in_array($value,array('sqlite','sqlite3'),true) ? 'sqlite' : $value;
                    $unsupported[] = 'database_engine_unsupported';
                } else { $uncertain[] = 'database_marker_unrecognized'; }
            }
            $sqlite = defined('SQLITE_DB_DROPIN_VERSION') || defined('SQLITE_DRIVER_VERSION');
            $non_mysql = isset($GLOBALS['wpdb']->is_mysql) && false === $GLOBALS['wpdb']->is_mysql;
            foreach (array('SQLITE_DB_DROPIN_VERSION','SQLITE_DRIVER_VERSION') as $marker) {
                if (defined($marker)) {
                    $value = constant($marker);
                    if (!((is_string($value) && trim($value) !== '') || (is_int($value) && $value > 0))) { $uncertain[] = 'sqlite_marker_invalid'; }
                }
            }
            if ($sqlite) { $unsupported[] = 'sqlite_driver'; }
            if ($non_mysql) { $unsupported[] = 'non_mysql_adapter'; }
            if (count(array_unique($engines)) > 1 || (in_array('mysql',$engines,true) && ($sqlite || $non_mysql)) || ($sqlite && $engines && !in_array('sqlite',$engines,true))) {
                $uncertain[] = 'database_configuration_conflict';
            }
            if (!defined('WP_CONTENT_DIR') || !is_string(WP_CONTENT_DIR)) { $uncertain[] = 'content_directory_unavailable'; }
            elseif (file_exists(WP_CONTENT_DIR . '/db.php')) { $unsupported[] = 'database_dropin'; }
            if (!empty($GLOBALS['db_servers'])) {
                if (is_array($GLOBALS['db_servers'])) { $unsupported[] = 'database_routing'; }
                else { $uncertain[] = 'database_routing_invalid'; }
            }
            if (!extension_loaded('mysqli')) { $unsupported[] = 'mysqli_unavailable'; }
            foreach (array('DB_USER', 'DB_PASSWORD', 'DB_NAME', 'DB_HOST') as $name) {
                if (!defined($name) || !is_string(constant($name))) { $uncertain[] = 'connection_configuration_incomplete'; }
            }
            // Empty passwords and anonymous MySQL users remain valid.
            if (defined('DB_NAME') && is_string(DB_NAME) && trim(DB_NAME) === '') { $uncertain[] = 'database_name_empty'; }
            if (defined('DB_HOST') && is_string(DB_HOST)) {
                if (trim(DB_HOST) === '') { $uncertain[] = 'database_host_empty'; }
                if (stripos(ltrim(DB_HOST), 'p:') === 0) { $unsupported[] = 'persistent_connection'; }
            }
            if (defined('WP_SETUP_CONFIG')) { $uncertain[] = 'wordpress_setup_incomplete'; }
            // Ambiguity takes precedence over any unsupported indication; never silently skip it.
            if ($uncertain) { return self::assessment('uncertain', $uncertain); }
            return $unsupported ? self::assessment('unsupported', $unsupported) : self::assessment('supported', array('standard_mysql_environment'));
        } catch (\Throwable $error) { return self::assessment('uncertain', array('eligibility_assessment_failed')); }
    }
    private static function assessment($status, array $reasons) {
        $reasons = array_values(array_unique($reasons));
        return array('status'=>$status, 'reason'=>$reasons[0], 'reasons'=>$reasons);
    }
    /** Preserve the existing generic external diagnostic for every non-supported outcome. */
    public static function reason() {
        return self::assess()['status'] === 'supported' ? '' : 'storage_environment_unsupported';
    }
    public static function require_supported() {
        if (self::reason() !== '') { throw new Storage_Exception('storage_environment_unsupported'); }
    }
    public static function message() {
        return __('Appearance Manager cannot set up storage with this site\'s current database configuration. Please ask your hosting provider or site administrator to check the plugin\'s database requirements.', 'papijo-appearance-manager-for-h5p');
    }
}
