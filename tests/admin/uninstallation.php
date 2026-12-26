<?php
/** Focused isolated preference tests; never connects to WordPress or a database. */
namespace Papijo\H5PThemerWordPress\Admin {
    function get_option($key, $default = false) {
        if ($GLOBALS['option_read_failure'] ?? false) { throw new \RuntimeException('unreadable'); }
        return $GLOBALS['options'][$key] ?? $default;
    }
    function update_option($key, $value, $autoload) { throw new \RuntimeException('Unexpected option write'); }
}
namespace {
    if (PHP_SAPI !== 'cli') { exit; }
    error_reporting(E_ALL);
    set_error_handler(static function($severity,$message,$file,$line){throw new \ErrorException($message,0,$severity,$file,$line);});
    define('ABSPATH', dirname(__DIR__) . '/');
    define('WP_CONTENT_DIR', __DIR__);
    foreach (array('DB_USER'=>'test','DB_PASSWORD'=>'','DB_NAME'=>'isolated','DB_HOST'=>'localhost') as $key=>$value) { define($key,$value); }
    class wpdb {}
    $GLOBALS['wpdb'] = new wpdb();
    function get_current_blog_id() { return 1; }
    require __DIR__ . '/eligibility-functions.php';
    require dirname(__DIR__,2) . '/includes/theme-domain.php';
    require dirname(__DIR__,2) . '/includes/wordpress-storage.php';
    require dirname(__DIR__,2) . '/includes/administration.php';
    require __DIR__ . '/wordpress-doubles.php';
    $checks = 0;
    function check($value,$message) { global $checks; ++$checks; if (!$value) { throw new \RuntimeException($message); } }

    $GLOBALS['writes']=array();
    $store=new class implements \Papijo\H5PThemerWordPress\Storage\Snapshot_Store {public function read(){throw new \RuntimeException('Unexpected read');} public function compare_and_swap($r,array $next){throw new \RuntimeException('Unexpected write');}};
    $service=new \Papijo\H5PThemerWordPress\Admin\Admin_Service($store);
    $controller=new \Papijo\H5PThemerWordPress\Admin\Admin_Controller(static function()use($service){return $service;});
    $_SERVER['REQUEST_METHOD']='POST';$_POST=array('pjh5pwp_op'=>'uninstallation_preference','uninstallation_nonce'=>'old','delete_data'=>'1','uninstallation_complete'=>'1');$controller->load();
    $errors=new \ReflectionProperty($controller,'errors');$errors->setAccessible(true);check($errors->getValue($controller)===array('malformed_submission'),'Obsolete POST rejected before storage reads/writes');
    check(!class_exists('Papijo\\H5PThemerWordPress\\Admin\\Uninstallation_Preference',false),'Preference class not loaded');
    $role_store=new class {public function read(){throw new \RuntimeException('State unavailable');}};
    $roles=new \Papijo\H5PThemerWordPress\Role\Role_Service($role_store);
    $status=new class {function status(){return array('state'=>'unavailable','errors'=>array('owned_state_installation_required'));}};
    $_GET=array();$controller=new \Papijo\H5PThemerWordPress\Admin\Admin_Controller(static function()use($status){return $status;},$roles);
    ob_start();$controller->render();$html=ob_get_clean();check(strpos($html,'uninstallation_nonce')===false&&strpos($html,'<h2>Uninstallation</h2>')===false,'No preference UI');
    require_once dirname(__DIR__,2).'/includes/class-plugin.php';check(\Papijo\H5PThemerWordPress\Plugin::activate()['outcome']==='not_attempted','Activation remains inert');
    echo "Automatic uninstall administration: $checks assertions passed; no database.\n";
}
