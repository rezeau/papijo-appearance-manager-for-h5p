<?php
/** Owned wrapper constructor/bootstrap faults only; no WordPress startup/network/DB. */
define('WP_DEBUG',true);define('WP_DEBUG_DISPLAY',true);
require dirname(__DIR__,2).'/includes/Storage/class-storage-exception.php';
function remove_filter(){return true;}
class wpdb {
    public $ready=false,$suppressed=false,$last_error='';public static $closed=0;
    public function suppress_errors($value){$this->suppressed=$value;}
    public function __construct(...$args) {
        if(!$this->suppressed){echo 'SECRET';}
        $this->db_connect();
    }
    public function db_connect($allow_bail=true){
        $mode=$GLOBALS['mode'];
        if($mode==='warning'){trigger_error('SECRET credentials',E_USER_WARNING);}
        if($mode==='php-warning'){fopen(__DIR__.'/missing-private-bootstrap-fixture','r');}
        if($mode==='exception'||$mode==='cleanup-warning'){throw new RuntimeException('SECRET exception');}
        if($mode==='bail'){$this->bail('SECRET fatal');}
        if($mode==='reporting-warning'){error_reporting(0);trigger_error('SECRET bootstrap',E_USER_WARNING);}
        if($mode==='bootstrap-error'){$this->last_error='SECRET SQL bootstrap';}
        $this->ready=$mode!=='not-ready';return $this->ready;
    }
    public function close(){++self::$closed;if($GLOBALS['mode']==='cleanup-warning'){trigger_error('SECRET cleanup',E_USER_WARNING);}return true;}
}
require dirname(__DIR__,2).'/includes/Storage/class-owned-wpdb.php';
$checks=0;
foreach(array('warning','php-warning','exception','bail','not-ready','cleanup-warning','bootstrap-error','reporting-warning','success') as $mode){
    $seen=0;$handler=static function()use(&$seen){++$seen;return true;};set_error_handler($handler);
    $reporting=error_reporting();$display=ini_get('display_errors');$closed=wpdb::$closed;
    ob_start();$failure=null;
    try{$db=new Papijo\H5PThemerWordPress\Storage\Owned_WPDB('user','password','database','host');}
    catch(Papijo\H5PThemerWordPress\Storage\Storage_Exception $error){$failure=$error->getMessage();}
    $output=ob_get_clean();$restored=set_error_handler($handler);restore_error_handler();
    // External bootstrap changes now persist; the wrapper never reads or writes the mask.
    $expectedReporting=$mode==='reporting-warning'?0:$reporting;
    if($output!==''||$seen!==0||$restored!==$handler||error_reporting()!==$expectedReporting||ini_get('display_errors')!==$display||!WP_DEBUG||!WP_DEBUG_DISPLAY){throw new RuntimeException('Output/global handler/debug changed: '.$mode);}
    if($mode==='success'){if($failure!==null||!$db->ready||!$db->suppressed){throw new RuntimeException('Success mismatch');}$db->close();}
    elseif($failure!=='storage_read_failed'||wpdb::$closed===$closed){throw new RuntimeException('Unsanitized failure or missing cleanup: '.$mode);}
    restore_error_handler();error_reporting($reporting);$checks+=2; // Test isolation only.
}
echo 'PASS connection bootstrap: '.$checks." checks; WP_DEBUG enabled.\n";
