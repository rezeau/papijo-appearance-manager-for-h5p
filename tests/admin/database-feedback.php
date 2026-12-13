<?php
/** Reuse the lightweight lifecycle/security checks; exercise real notice/page boundaries. */
require __DIR__ . '/lightweight-activation.php';
use Papijo\H5PThemerWordPress\Storage\Database_Eligibility;
use Papijo\H5PThemerWordPress\Profile\Profile_Storage_Admin;
use Papijo\H5PThemerWordPress\Storage\Owned\State_Storage_Admin;
$before=$checks;
foreach(array('sqlite-adapter','mysqli','routing','multisite') as $case) {
    $GLOBALS['wpdb']->is_mysql=$case!=='sqlite-adapter';$GLOBALS['test_mysqli']=$case!=='mysqli';
    $GLOBALS['db_servers']=$case==='routing'?array('private'):array();$GLOBALS['pjh5pwp_multisite']=$case==='multisite';
    notice_check(Database_Eligibility::reason()==='storage_environment_unsupported','Unsupported environment classified');
    foreach(array('plugins','settings_page_pjh5pwp-themes') as $screen) {
        $GLOBALS['pjh5pwp_screen']=$screen;$reads=$themes->reads+$state->reads+$profile->reads;
        $html=notice_html($diagnostic).notice_html($state_notice).notice_html($profile_notice);
        notice_check(substr_count($html,'pjh5pwp-storage-environment')===1 && strpos($html,'standard MySQL/MariaDB')!==false,'One accurate storage requirement notice');
        notice_check(strpos($html,'official H5P plugin')!==false,'Dependency notice retained');
        notice_check(strpos($html,'<form')===false && strpos($html,'Retry')===false && strpos($html,'Open appearance and storage setup')===false,'No ineffective setup action');
        notice_check($reads===$themes->reads+$state->reads+$profile->reads,'Unsupported notice does not inspect storage');
    }
    if($case!=='multisite'){
        $controller=new Papijo\H5PThemerWordPress\Admin\Admin_Controller(static function(){throw new RuntimeException('Unexpected page storage factory');});
        $_SERVER['REQUEST_METHOD']='POST';ob_start();$controller->load();$controller->render();$body=ob_get_clean();
        notice_check($body==='', 'Unsupported page exposes no storage editing/setup forms');
    }
    foreach(array(Profile_Storage_Admin::class,State_Storage_Admin::class) as $class) {
        $called=false;$admin=new $class(static function() use (&$called) {$called=true;throw new RuntimeException('Unexpected setup factory');});
        $_SERVER['REQUEST_METHOD']='POST';$_POST=array($class::NONCE=>wp_create_nonce($class::ACTION));
        try{$admin->retry();throw new RuntimeException('Missing refusal');}catch(Boundary_Stop $stop){notice_check($stop->status===($case==='multisite'?403:409),'Unsupported setup refused');}
        notice_check(!$called,'Unsupported setup rejected before factory');
    }
}
$GLOBALS['pjh5pwp_multisite']=false;$GLOBALS['wpdb']->is_mysql=true;$GLOBALS['test_mysqli']=true;$GLOBALS['db_servers']=array();
$GLOBALS['pjh5pwp_screen']='settings_page_pjh5pwp-themes';
foreach(array(Profile_Storage_Admin::class,State_Storage_Admin::class) as $class) {
    $admin=new $class(static function(){throw new RuntimeException('SECRET credentials');});
    $html=notice_html($admin);
    notice_check(strpos($html,'could not be verified')!==false && strpos($html,'Retry')!==false && strpos($html,'SECRET')===false,'Temporary failure sanitized and retryable');
    notice_check(strpos($html,'storage-environment')===false,'Temporary failure is not unsupported');
}
notice_check(wpdb::$opens===0,'No private connection in feedback checks');
echo 'PASS database feedback: '.($checks-$before)." assertions.\n";
