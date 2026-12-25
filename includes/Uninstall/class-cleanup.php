<?php
/** Isolated, allowlisted uninstall operations. @license GPL-3.0-or-later */
namespace Papijo\H5PThemerWordPress\Uninstall;

defined('ABSPATH') || exit;

require_once dirname(__DIR__) . '/Storage/class-storage-exception.php';
require_once dirname(__DIR__) . '/Storage/class-wordpress-connections.php';

use Papijo\H5PThemerWordPress\Storage\Database_Eligibility;
use Papijo\H5PThemerWordPress\Storage\WordPress_Connections;

final class Cleanup {
    const CONSENT = 'pjh5pwp_delete_data_on_uninstall';
    const OPTIONS = array('pjh5pwp_theme_library', 'pjh5pwp_role_permissions', 'pjh5pwp_allow_anonymous_appearance');
    const META = array('pjh5pwp_allow_theme', 'pjh5pwp_allow_density', 'pjh5pwp_theme', 'pjh5pwp_density');
    const LEGACY = array('papijo-h5p-themer-wordpress/papijo-h5p-themer-wordpress.php', 'papijo-h5p-themer/papijo-h5p-themer.php');
    private $factory;
    private $db;
    private $session;
    public function __construct(?callable $factory = null) { $this->factory = $factory; }
    private function fail() { throw new \RuntimeException('appearance_cleanup_incomplete'); }
    private function pinned() { if (!$this->session || $this->db->session_token() !== $this->session) { $this->fail(); } }
    private function rows($sql) {
        $this->pinned();
        $rows = $this->db->get_results($sql, 'ARRAY_A');
        $this->pinned();
        if (!is_array($rows) || $this->db->last_error) { $this->fail(); }
        return $rows;
    }
    private function write($sql) {
        $this->pinned();
        $result = $this->db->query_once($sql);
        $this->pinned();
        if ($result === false || $this->db->last_error) { $this->fail(); }
    }
    private function identifier($name) {
        if (!is_string($name) || !preg_match('/\A[A-Za-z0-9_]+\z/', $name) || strlen($name) > 64) { $this->fail(); }
        return $name;
    }
    private function exists($table) {
        $rows = $this->rows($this->db->prepare('SHOW TABLE STATUS WHERE Name = %s', $table));
        if (count($rows) > 1) { $this->fail(); }
        if ($rows) { return $rows[0]; }
        // Empty metadata is not proof of absence. Only server error 1146 is.
        $this->pinned();
        $probe = $this->db->query_once("SELECT 1 FROM `$table` LIMIT 0");
        $this->pinned();
        if ($probe !== false || $this->db->error_number() !== 1146) { $this->fail(); }
        return null;
    }
    private function structure($table, $expected, $indexes, $owned) {
        $status = $this->exists($table);
        if ($status === null) { if (!$owned) { $this->fail(); } return false; }
        if (!in_array($status['Engine'] ?? '', $owned ? array('InnoDB') : array('InnoDB','MyISAM'), true)) { $this->fail(); }
        if ($this->rows($this->db->prepare('SHOW TRIGGERS WHERE `Table` = %s', $table))) { $this->fail(); }
        $columns = $this->rows("SHOW FULL COLUMNS FROM `$table`");
        if (count($columns) !== count($expected)) { $this->fail(); }
        foreach ($columns as $c) {
            $name = $c['Field'] ?? '';
            $type = strtolower($c['Type'] ?? '');
            if ($name !== 'state_key') { $type = preg_replace('/\([0-9]+\)/', '', $type); }
            if (!isset($expected[$name]) || $type !== $expected[$name][0] || ($c['Null'] ?? '') !== $expected[$name][1] || ($c['Extra'] ?? '') !== $expected[$name][2] || ($owned && ($c['Default'] ?? null) !== null)) { $this->fail(); }
            unset($expected[$name]);
        }
        if ($expected) { $this->fail(); }
        $found = array();
        foreach ($this->rows("SHOW INDEX FROM `$table`") as $i) {
            $name = $i['Key_name'] ?? '';
            if (!isset($indexes[$name]) || isset($found[$name]) || ($i['Column_name'] ?? '') !== $indexes[$name][0] || (string)($i['Non_unique'] ?? '') !== $indexes[$name][1] || (string)($i['Seq_in_index'] ?? '') !== '1' || ($i['Index_type'] ?? '') !== 'BTREE' || (($owned || $name !== 'meta_key') && ($i['Sub_part'] ?? null) !== null) || ($name === 'meta_key' && ($i['Sub_part'] ?? null) !== null && (string)$i['Sub_part'] !== '191')) { $this->fail(); }
            $found[$name] = true;
        }
        if (count($found) !== count($indexes)) { $this->fail(); }
        return true;
    }
    private function option($table, $key) {
        return $this->rows($this->db->prepare("SELECT option_value FROM `$table` WHERE BINARY option_name = %s", $key));
    }
    private function absent($table, $column, $keys) {
        foreach ($keys as $key) {
            if ($this->rows($this->db->prepare("SELECT 1 FROM `$table` WHERE BINARY `$column` = %s LIMIT 1", $key))) { $this->fail(); }
        }
    }
    public function run() {
        // A missing, filtered, malformed or unreadable preference never authorizes erasure.
        try { if (get_option(self::CONSENT, false) !== '1') { return; } }
        catch (\Throwable $error) { return; }
        Database_Eligibility::require_supported();
        global $wpdb;
        $prefix = $this->identifier($wpdb->prefix);
        $profile = $this->identifier($prefix . 'pjh5pwp_profiles');
        $state = $this->identifier($prefix . 'pjh5pwp_state');
        $options = $this->identifier($wpdb->options);
        $meta = $this->identifier($wpdb->usermeta);
        if ($options !== $prefix . 'options' || $meta !== $prefix . 'usermeta') { $this->fail(); }
        list($this->db) = $this->factory ? call_user_func($this->factory) : (new WordPress_Connections())->open();
        $this->session = $this->db->session_token();
        $users = array();
        $started = false;
        try {
            $auto = $this->rows('SELECT @@session.autocommit AS active');
            if (count($auto) !== 1 || (string)($auto[0]['active'] ?? '') !== '1') { $this->fail(); }
            // Validate shared targets too; no foreign triggers or cascading relationships.
            $this->structure($options, array('option_id'=>array('bigint unsigned','NO','auto_increment'),'option_name'=>array('varchar','NO',''),'option_value'=>array('longtext','NO',''),'autoload'=>array('varchar','NO','')), array('PRIMARY'=>array('option_id','0'),'option_name'=>array('option_name','0'),'autoload'=>array('autoload','1')), false);
            // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key, WordPress.DB.SlowDBQuery.slow_db_query_meta_value -- These arrays describe required columns/indexes for SHOW metadata verification, not a WordPress metadata-query filter. Exact-key orphan cleanup remains separate.
            $this->structure($meta, array('umeta_id'=>array('bigint unsigned','NO','auto_increment'),'user_id'=>array('bigint unsigned','NO',''),'meta_key'=>array('varchar','YES',''),'meta_value'=>array('longtext','YES','')), array('PRIMARY'=>array('umeta_id','0'),'user_id'=>array('user_id','1'),'meta_key'=>array('meta_key','1')), false);
            $consent = $this->option($options, self::CONSENT);
            if (count($consent) !== 1 || $consent[0]['option_value'] !== '1') { return; }
            $active = $this->option($options, 'active_plugins');
            if (count($active) !== 1) { $this->fail(); }
            $plugins = @unserialize($active[0]['option_value'], array('allowed_classes'=>false));
            if (!is_array($plugins)) { $this->fail(); }
            foreach ($plugins as $plugin) { if (!is_string($plugin) || in_array($plugin, self::LEGACY, true)) { $this->fail(); } }
            $has_profile = $this->structure($profile, array('user_id'=>array('bigint unsigned','NO',''),'schema_version'=>array('int unsigned','NO',''),'revision'=>array('bigint unsigned','NO',''),'state'=>array('longblob','NO','')), array('PRIMARY'=>array('user_id','0')), true);
            $has_state = $this->structure($state, array('record_id'=>array('bigint unsigned','NO','auto_increment'),'state_key'=>array('varbinary(32)','NO',''),'schema_version'=>array('int unsigned','NO',''),'revision'=>array('bigint unsigned','NO',''),'payload'=>array('longblob','NO','')), array('PRIMARY'=>array('record_id','0'),'state_key'=>array('state_key','0')), true);
            foreach (array($profile,$state,$meta,$options) as $table) {
                if ($this->rows($this->db->prepare('SELECT TABLE_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE (TABLE_SCHEMA = DATABASE() AND TABLE_NAME = %s AND REFERENCED_TABLE_NAME IS NOT NULL) OR (REFERENCED_TABLE_SCHEMA = DATABASE() AND REFERENCED_TABLE_NAME = %s)', $table, $table))) { $this->fail(); }
            }
            foreach (self::OPTIONS as $key) { $this->option($options,$key); }
            $users = array();
            foreach (self::META as $key) {
                foreach ($this->rows($this->db->prepare("SELECT DISTINCT user_id FROM `$meta` WHERE BINARY meta_key = %s", $key)) as $row) { $users[(string)$row['user_id']] = true; }
            }
            $started = true;
            if ($has_profile) { $this->write("DROP TABLE `$profile`"); }
            if ($has_state) { $this->write("DROP TABLE `$state`"); }
            foreach (self::META as $key) { $this->write($this->db->prepare("DELETE FROM `$meta` WHERE BINARY meta_key = %s",$key)); }
            foreach (self::OPTIONS as $key) { $this->write($this->db->prepare("DELETE FROM `$options` WHERE BINARY option_name = %s",$key)); }
            if ($this->exists($profile) !== null || $this->exists($state) !== null) { $this->fail(); }
            $this->absent($meta,'meta_key',self::META);
            $this->absent($options,'option_name',self::OPTIONS);
            foreach (array_keys($users) as $id) { wp_cache_delete($id,'user_meta'); }
            foreach (array_merge(self::OPTIONS,array('alloptions','notoptions')) as $key) { wp_cache_delete($key,'options'); }
            $this->write($this->db->prepare("DELETE FROM `$options` WHERE BINARY option_name = %s AND BINARY option_value = %s",self::CONSENT,'1'));
            $this->absent($options,'option_name',array(self::CONSENT));
            foreach (array(self::CONSENT,'alloptions','notoptions') as $key) { wp_cache_delete($key,'options'); }
        } finally {
            try {
                // Invalidate even after a partially completed or uncertain operation.
                if ($started) {
                    foreach (array_keys($users) as $id) { wp_cache_delete($id,'user_meta'); }
                    foreach (array_merge(self::OPTIONS,array(self::CONSENT,'alloptions','notoptions')) as $key) { wp_cache_delete($key,'options'); }
                }
            } finally { $this->db->close(); }
        }
    }
    public static function abort() {
        $message = __('Appearance Manager cleanup was not completed. Plugin deletion has been stopped. Some data may already have been removed. Correct the database or compatibility problem and explicitly retry deletion; the cleanup preference is retained wherever possible.', 'papijo-appearance-manager-for-h5p');
        // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Core deletion entry points already verified their nonce and delete_plugins capability; this reads only the failure-response format selector.
        $action = isset($_REQUEST['action']) && is_string($_REQUEST['action']) ? sanitize_text_field(wp_unslash($_REQUEST['action'])) : '';
        if (wp_doing_ajax() && $action === 'delete-plugin') {
            // phpcs:ignore WordPress.Security.NonceVerification.Missing -- Core wp_ajax_delete_plugin verified the updates nonce and delete_plugins capability before uninstall; slug is only sanitized JSON response context.
            $slug = isset($_POST['slug']) && is_string($_POST['slug']) ? sanitize_key(wp_unslash($_POST['slug'])) : '';
            wp_send_json_error(array('delete'=>'plugin','slug'=>$slug,'plugin'=>WP_UNINSTALL_PLUGIN,'errorCode'=>'appearance_cleanup_incomplete','errorMessage'=>$message));
            exit;
        }
        wp_die(esc_html($message), esc_html__('Appearance Manager cleanup incomplete', 'papijo-appearance-manager-for-h5p'), array('response'=>500,'back_link'=>true));
        exit;
    }
}
