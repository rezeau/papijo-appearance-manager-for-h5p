<?php
/** Focused pre-connection factory/status/setup checks in isolated subprocesses. No DB. */
if (PHP_SAPI !== 'cli') { exit; }
$cases=array('mysql','mariadb','socket','ipv6','empty-password','missing-mysqli','sqlite','legacy-sqlite','sqlite-marker','substituted','dropin','routing','multisite','persistent','missing-config','invalid-config','empty-host','missing-context','missing-content','missing-wpdb','malformed-marker','unknown-marker','marker-conflict','sqlite-conflict','unsupported-malformed','setup-incomplete','assessment-exception','malformed-sqlite-marker','malformed-routing');
if (!isset($argv[1])) {
    foreach($cases as $case) {
        $p=proc_open(array(PHP_BINARY,'-n',__FILE__,$case),array(0=>array('pipe','r'),1=>array('pipe','w'),2=>array('pipe','w')),$pipes);
        fclose($pipes[0]);$out=stream_get_contents($pipes[1]);$err=stream_get_contents($pipes[2]);fclose($pipes[1]);fclose($pipes[2]);
        if(proc_close($p)!==0){throw new RuntimeException($case.': '.$out.$err);}
        echo $out;
    } exit;
}
require dirname(__DIR__).'/admin/eligibility-functions.php';
$case=$argv[1];define('ABSPATH',__DIR__);if($case!=='missing-content'){define('WP_CONTENT_DIR',$case==='dropin'?__DIR__.'/eligibility-dropin':__DIR__);}
define('WP_DEBUG',true);define('WP_DEBUG_DISPLAY',true);
if($case!=='missing-context'){function is_multisite(){if($GLOBALS['case']==='assessment-exception'){throw new RuntimeException('fixture failure');}return $GLOBALS['case']==='multisite';}function get_current_blog_id(){return 1;}}
function remove_filter(){return true;}
class wpdb {
    public $is_mysql=true,$ready=false,$options='wp_options',$prefix='wp_',$usermeta='wp_usermeta';public static $opens=0;
    public function __construct(...$args){++self::$opens;throw new RuntimeException('SECRET unreachable connection');}
    public function suppress_errors($value){return false;}public function close(){return true;}
}
class Substituted_DB extends wpdb {}
$GLOBALS['wpdb']=(new ReflectionClass($case==='substituted'?'Substituted_DB':'wpdb'))->newInstanceWithoutConstructor();
$GLOBALS['test_mysqli']=$case!=='missing-mysqli';$GLOBALS['db_servers']=$case==='routing'?array('server'):array();
$config=array('DB_USER'=>'test','DB_PASSWORD'=>'','DB_NAME'=>'test','DB_HOST'=>'localhost');
if($case==='socket'){$config['DB_HOST']='localhost:/tmp/mysql.sock';}
if($case==='ipv6'){$config['DB_HOST']='[::1]:3306';}
if($case==='persistent'){$config['DB_HOST']='P:localhost';}
if($case==='empty-host'){$config['DB_HOST']=' ';}
if(in_array($case,array('invalid-config','unsupported-malformed'),true)){$config['DB_NAME']=array('bad');}
foreach($config as $key=>$value){if($case!=='missing-config'||$key!=='DB_HOST'){define($key,$value);}}
if($case==='sqlite'){define('DB_ENGINE','sqlite');}
if($case==='legacy-sqlite'){define('DATABASE_TYPE','sqlite');}
if($case==='sqlite-marker'){define('SQLITE_DRIVER_VERSION','test');}
if($case==='mariadb'){define('DB_ENGINE','MariaDB');}
if($case==='malformed-sqlite-marker'){define('SQLITE_DRIVER_VERSION',false);}
if($case==='malformed-routing'){$GLOBALS['db_servers']='bad';}
if($case==='missing-wpdb'){unset($GLOBALS['wpdb']);}
if($case==='malformed-marker'){define('DB_ENGINE',array('mysql'));}
if($case==='unknown-marker'){define('DB_ENGINE','unrecognized');}
if($case==='marker-conflict'){define('DB_ENGINE','sqlite');define('DATABASE_TYPE','mysql');}
if($case==='sqlite-conflict'){define('DB_ENGINE','mysql');define('SQLITE_DRIVER_VERSION','fixture');}
if($case==='unsupported-malformed'){define('SQLITE_DRIVER_VERSION','fixture');}
if($case==='setup-incomplete'){define('WP_SETUP_CONFIG',true);}
require dirname(__DIR__,2).'/includes/Storage/class-storage-exception.php';
require dirname(__DIR__,2).'/includes/Storage/class-wordpress-connections.php';
require dirname(__DIR__,2).'/includes/Profile/class-profile-store.php';
require dirname(__DIR__,2).'/includes/Profile/class-profile-installation.php';
require dirname(__DIR__,2).'/includes/Storage/Owned/class-state-connections.php';
require dirname(__DIR__,2).'/includes/Storage/Owned/class-state-installation.php';
use Papijo\H5PThemerWordPress\Storage\Database_Eligibility;
$supported=in_array($case,array('mysql','mariadb','socket','ipv6','empty-password'),true);
$uncertain=in_array($case,array('missing-config','invalid-config','empty-host','missing-context','missing-content','missing-wpdb','malformed-marker','unknown-marker','marker-conflict','sqlite-conflict','unsupported-malformed','setup-incomplete','assessment-exception','malformed-sqlite-marker','malformed-routing'),true);
$assessment=Database_Eligibility::assess();
if($assessment['status']!==($supported?'supported':($uncertain?'uncertain':'unsupported'))||!is_string($assessment['reason'])||!$assessment['reason']){throw new RuntimeException('Structured assessment mismatch');}
try{Database_Eligibility::require_supported();if(!$supported){throw new RuntimeException('Admission mismatch');}}catch(Papijo\H5PThemerWordPress\Storage\Storage_Exception $e){if($supported||$e->getMessage()!=='storage_environment_unsupported'){throw $e;}}
if((Database_Eligibility::reason()==='')!==$supported){throw new RuntimeException('Eligibility mismatch');}
$profile=new Papijo\H5PThemerWordPress\Profile\Profile_Installation(new Papijo\H5PThemerWordPress\Profile\Profile_Store());
$state=new Papijo\H5PThemerWordPress\Storage\Owned\State_Installation();
set_error_handler(static function(){throw new RuntimeException('Unexpected warning');});
foreach(array($profile,$state) as $service){foreach(array('status','ensure_installed') as $operation){
    ob_start();$result=$service->$operation();$output=ob_get_clean();
    $code=$service===$profile?($supported?'profile_database_failed':'profile_environment_unsupported'):($supported?'storage_read_failed':'storage_environment_unsupported');
    if($result['state']!=='unavailable'||$result['errors']!==array($code)||$output!==''){throw new RuntimeException('Incorrect sanitized result');}
}}
if(wpdb::$opens!==($supported?4:0)){throw new RuntimeException('Construction count mismatch');}
echo 'PASS eligibility '.$case.' ['.$assessment['status'].':'.$assessment['reason'].']'." (status/setup, both stores).\n";
