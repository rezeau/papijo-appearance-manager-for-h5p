<?php
/** Focused lifecycle boundaries; no WordPress bootstrap, database or filesystem writes. */
define('WP_DEBUG',true);
define('WP_DEBUG_DISPLAY',true);
require __DIR__ . '/notices.php';
use Papijo\H5PThemerWordPress\Plugin;
use Papijo\H5PThemerWordPress\Profile\Profile_Storage_Admin;
use Papijo\H5PThemerWordPress\Storage\Owned\State_Storage_Admin;

final class Boundary_Stop extends RuntimeException { public $status; public function __construct($status) { $this->status=$status; } }
function wp_die($message,$title='',$args=array()) { throw new Boundary_Stop($args['response']); }
function wp_safe_redirect($url,$status) { notice_check(strpos($url,'https://fixture.invalid/wp-admin/')===0,'Local setup redirect'); throw new Boundary_Stop($status); }
function wp_unslash($value) { return stripslashes($value); }
function sanitize_text_field($value) { return strip_tags($value); }
function wp_verify_nonce($value,$action) { return $value===wp_create_nonce($action); }

$before=$checks;
$policy=new ReflectionProperty(Plugin::class,'policy'); $policy->setAccessible(true);
$original=$policy->getValue(Plugin::instance());
$policy->setValue(Plugin::instance(),new class { public function evaluate() { throw new RuntimeException('Activation evaluated compatibility'); } });
foreach(array(false,true) as $multisite) {
    $GLOBALS['pjh5pwp_multisite']=$multisite;
    foreach(array(false,true) as $network) {
        $reads=$themes->reads+$state->reads+$profile->reads;
        ob_start(); $result=call_user_func($GLOBALS['pjh5pwp_activations'][PJH5PWP_FILE],$network); $output=ob_get_clean();
        notice_check($result['outcome']==='not_attempted' && $output==='','Activation inert and silent');
        notice_check($reads===$themes->reads+$state->reads+$profile->reads,'Activation does not inspect storage');
        foreach(array('profile_installation') as $property) {
            $prop=new ReflectionProperty(Plugin::class,$property);$prop->setAccessible(true);
            notice_check($prop->getValue(Plugin::instance())===null,'Activation never constructs Profile installation');
        }
    }
}
$policy->setValue(Plugin::instance(),$original);$GLOBALS['pjh5pwp_multisite']=false;
foreach(array('plugins','plugins-network') as $screen) {
    $GLOBALS['pjh5pwp_screen']=$screen;
    foreach(array(array(),array(Profile_Storage_Admin::RESULT=>'ready',State_Storage_Admin::RESULT=>'unknown')) as $query) {
        $_GET=$query;$reads=$themes->reads+$state->reads+$profile->reads;
        $html=notice_html($diagnostic).notice_html($state_notice).notice_html($profile_notice);
        notice_check($reads===$themes->reads+$state->reads+$profile->reads,'Landing/result URLs never inspect storage');
        notice_check(strpos($html,'Open appearance and storage setup')!==false && strpos($html,'<form')===false,'Landing exposes setup navigation without retry forms');
    }
}
foreach(array(Profile_Storage_Admin::class,State_Storage_Admin::class) as $class) {
    $calls=0;
    $service=new class {
        public $installs=0;
        public function status() { return array('state'=>'absent','errors'=>array()); }
        public function ensure_installed() { ++$this->installs; return array('state'=>'ready','errors'=>array()); }
    };
    $admin=new $class(static function() use (&$calls,$service) { ++$calls; return $service; });$admin->register();
    $GLOBALS['pjh5pwp_screen']='settings_page_pjh5pwp-themes';$_GET=array();
    $html=notice_html($admin);
    notice_check(strpos($html,'<form method="post"')!==false && strpos($html,$class::NONCE)!==false,'Setup page retains nonce-bearing POST form');
    notice_check(isset($GLOBALS['pjh5pwp_hooks']['admin_post_'.$class::ACTION]) && !isset($GLOBALS['pjh5pwp_hooks']['admin_post_nopriv_'.$class::ACTION]),'Authenticated setup route only');
    foreach(array('capability','multisite','method','missing','array','sanitized','invalid','valid') as $case) {
        $GLOBALS['pjh5pwp_can_manage']=$case!=='capability';$GLOBALS['pjh5pwp_multisite']=$case==='multisite';
        $_SERVER['REQUEST_METHOD']=$case==='method'?'GET':'POST';
        $_POST=array($class::NONCE=>wp_create_nonce($class::ACTION));
        if($case==='missing'){$_POST=array();}
        if($case==='array'){$_POST[$class::NONCE]=array('bad');}
        if($case==='sanitized'){$_POST[$class::NONCE]='<b>'.wp_create_nonce($class::ACTION).'</b>';}
        if($case==='invalid'){$_POST[$class::NONCE]='bad';}
        $old=$calls;
        try{$admin->retry();throw new RuntimeException('Missing setup response');}catch(Boundary_Stop $stop){
            notice_check($stop->status===($case==='valid'?303:($case==='method'?405:403)),'Setup boundary response: '.$case);
        }
        notice_check($calls===$old+($case==='valid'?1:0),'Denied setup never reaches factory');
    }
    notice_check($service->installs===1,'Only authorized POST installs');
}
notice_check(wpdb::$opens===0,'No private database constructor reached');
notice_check($saved_options===$GLOBALS['pjh5pwp_options'],'Lifecycle preserves saved options');
echo 'PASS lightweight activation/landing/setup: '.($checks-$before)." assertions.\n";
