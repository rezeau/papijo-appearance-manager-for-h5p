<?php
/** Focused isolated preference tests; never connects to WordPress or a database. */
namespace Papijo\H5PThemerWordPress\Admin {
    function get_option($key, $default = false) {
        if ($GLOBALS['option_read_failure'] ?? false) { throw new \RuntimeException('unreadable'); }
        return $GLOBALS['options'][$key] ?? $default;
    }
    function update_option($key, $value, $autoload) {
        if ($key !== Uninstallation_Preference::OPTION || $autoload !== false) { throw new \RuntimeException('Unexpected write'); }
        $GLOBALS['writes'][] = array($key, $value, $autoload);
        if ($GLOBALS['option_write_failure'] ?? false) { return false; }
        if (($GLOBALS['options'][$key] ?? null) === $value) { return false; }
        $GLOBALS['options'][$key] = $value; return true;
    }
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
    $p = new \Papijo\H5PThemerWordPress\Admin\Uninstallation_Preference();
    $key = $p::OPTION;
    $GLOBALS['options'] = array('pjh5pwp_allow_anonymous_appearance'=>'1','pjh5pwp_theme_library'=>'legacy sentinel','foreign'=>'unchanged');
    $baseline = $GLOBALS['options']; $GLOBALS['writes'] = array();
    check(!$p->enabled(), 'Absent disabled');
    $html = $p->render('https://example.test/?x="');
    check(strpos($html,' checked') === false, 'Default unchecked');
    check(strpos($html,'&quot;') !== false && strpos($html,'uninstallation_complete') !== false, 'Escaped complete form');
    foreach (array(true,1,'yes','01',array('1'),new \stdClass(),'0') as $bad) {
        $GLOBALS['options'][$key] = $bad; check(!$p->enabled(), 'Malformed disabled');
    }
    unset($GLOBALS['options'][$key]);
    $GLOBALS['option_read_failure'] = true; check(!$p->enabled(), 'Unreadable disabled'); $GLOBALS['option_read_failure'] = false;
    $post = array('pjh5pwp_op'=>'uninstallation_preference','uninstallation_nonce'=>wp_create_nonce('pjh5pwp_uninstallation_preference'),'delete_data'=>'1','uninstallation_complete'=>'1');
    $_SERVER['REQUEST_METHOD'] = 'POST';
    check($p->submit($post) === 'saved' && $p->enabled(), 'Enable persisted');
    check(strpos($p->render('/'),' checked') !== false, 'Enabled checked');
    check($p->submit($post) === 'saved', 'Unchanged save accepted');
    $post['delete_data'] = '0'; check($p->submit($post) === 'saved' && !$p->enabled(), 'Disable persisted');
    $count = count($GLOBALS['writes']);
    foreach (array('pjh5pwp_op','uninstallation_nonce','delete_data','uninstallation_complete') as $field) {
        $bad = $post; unset($bad[$field]); check($p->submit($bad) === 'invalid_submission', 'Missing field rejected');
        $bad = $post; $bad[$field] = array('1'); check($p->submit($bad) === 'invalid_submission', 'Array field rejected');
    }
    $bad=$post; $bad['extra']='1'; check($p->submit($bad)==='invalid_submission','Extra rejected');
    foreach (array('forged',wp_create_nonce('wrong'),' '.$post['uninstallation_nonce']) as $nonce) {
        $bad=$post; $bad['uninstallation_nonce']=$nonce; check($p->submit($bad)==='invalid_nonce','Forged nonce rejected');
    }
    $GLOBALS['pjh5pwp_test_cap']=false; check($p->submit($post)==='forbidden' && $p->render('/')==='','Unauthorized rejected'); $GLOBALS['pjh5pwp_test_cap']=true;
    $GLOBALS['pjh5pwp_test_multisite']=true; check($p->submit($post)==='forbidden' && $p->render('/')==='','Multisite rejected'); $GLOBALS['pjh5pwp_test_multisite']=false;
    $_SERVER['REQUEST_METHOD']='GET'; check($p->submit($post)==='invalid_submission','GET rejected');
    check(count($GLOBALS['writes'])===$count,'Rejected requests never write');
    $controller = new \Papijo\H5PThemerWordPress\Admin\Admin_Controller(static function(){throw new \RuntimeException('Theme storage must not be accessed');});
    $_POST=$post; $_POST['delete_data']='1'; $controller->load(); check(count($GLOBALS['writes'])===$count,'Controller GET never writes');
    $_SERVER['REQUEST_METHOD']='POST'; $controller->load(); check($p->enabled(),'Page POST independent of Theme/Profile initialization');
    $GLOBALS['option_write_failure']=true; check($p->submit($post)==='save_failed','Failed persistence reported'); $GLOBALS['option_write_failure']=false;
    unset($GLOBALS['options'][$key]); check($GLOBALS['options']===$baseline,'Existing data preserved');
    // Render a missing-State overview without opening either State or Profile storage.
    $role_store = new class { public function read(){throw new \RuntimeException('State unavailable');} };
    $roles = new \Papijo\H5PThemerWordPress\Role\Role_Service($role_store);
    $service = new class { public function status(){return array('state'=>'unavailable','errors'=>array('owned_state_installation_required'));} };
    $controller = new \Papijo\H5PThemerWordPress\Admin\Admin_Controller(static function() use ($service){return $service;},$roles);
    ob_start(); $controller->render(); $overview=ob_get_clean();
    check(strpos($overview,'<h2>Uninstallation</h2>') > strpos($overview,'<h2>Anonymous visitors</h2>'),'Section follows Anonymous visitors with unavailable State');
    echo "Uninstallation preference: $checks assertions passed; no database.\n";
}
