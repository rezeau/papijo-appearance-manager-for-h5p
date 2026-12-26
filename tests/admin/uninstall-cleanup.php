<?php
/** Isolated SQL/session and real WordPress control-flow fixtures. No live database. */
if (PHP_SAPI !== 'cli') { exit; }
error_reporting(E_ALL);
set_error_handler(static function($n,$m,$f,$l){throw new ErrorException($m,0,$n,$f,$l);});
define('ABSPATH', __DIR__ . '/'); define('WP_CONTENT_DIR',__DIR__);
foreach (array('DB_USER'=>'test','DB_PASSWORD'=>'','DB_NAME'=>'fixture','DB_HOST'=>'localhost') as $k=>$v) { define($k,$v); }
class wpdb { public $is_mysql=true; public $prefix='wp_'; public $options='wp_options'; public $usermeta='wp_usermeta'; }
class Unsupported_DB extends wpdb {}
$wpdb=new wpdb();
function is_multisite(){return $GLOBALS['multi'] ?? false;}
function get_current_blog_id(){return 1;}
function get_option($key,$default=false){if($key==='uninstall_plugins'){return array();}throw new RuntimeException('Cleanup must not read an Options API consent gate');}
function wp_cache_delete($key,$group){$GLOBALS['cache'][]=array($key,$group);return false; /* A miss is normal. */}
function __($s,$d=null){return $s;}
function esc_html($s){return htmlspecialchars($s,ENT_QUOTES);}
function esc_html__($s,$d){return esc_html($s);}
function wp_doing_ajax(){return $GLOBALS['ajax']??false;}
function sanitize_key($s){return preg_replace('/[^a-z0-9_-]/','',$s);}
class Terminated extends RuntimeException {}
function wp_die($message,$title='',$args=array()){$GLOBALS['failure']=$message;throw new Terminated();}
function wp_send_json_error($data){$GLOBALS['failure']=$data;throw new Terminated();}
require __DIR__.'/eligibility-functions.php';
require dirname(__DIR__,2).'/includes/Uninstall/class-cleanup.php';
use Papijo\H5PThemerWordPress\Uninstall\Cleanup;
class Fixture {
    public $last_error=''; public $error=0; public $session; public $tables; public $options; public $meta; public $log=array(); public $fail=0; public $uncertain=false; public $writes=0; public $unsafe='';
    public function __construct(){
        $this->session=new stdClass();
        $this->tables=array(
            'wp_pjh5pwp_profiles'=>array('user_id'=>'bigint unsigned','schema_version'=>'int unsigned','revision'=>'bigint unsigned','state'=>'longblob'),
            'wp_pjh5pwp_state'=>array('record_id'=>'bigint unsigned','state_key'=>'varbinary(32)','schema_version'=>'int unsigned','revision'=>'bigint unsigned','payload'=>'longblob'),
            'wp_options'=>array('option_id'=>'bigint unsigned','option_name'=>'varchar(191)','option_value'=>'longtext','autoload'=>'varchar(20)'),
            'wp_usermeta'=>array('umeta_id'=>'bigint unsigned','user_id'=>'bigint unsigned','meta_key'=>'varchar(255)','meta_value'=>'longtext'));
        $this->options=array_fill_keys(Cleanup::OPTIONS,'malformed legacy payload');$this->options[Cleanup::LEGACY_CLEANUP_OPTION]='1';$this->options['active_plugins']=serialize(array('foreign/plugin.php'));$this->options['foreign']='sentinel';
        $this->meta=array_fill_keys(Cleanup::META,'orphan sentinel');$this->meta['foreign']='sentinel';
    }
    public function session_token(){return $this->session;}
    public function close(){}
    public function error_number(){return $this->error;}
    public function prepare($sql,...$args){foreach($args as $v){$sql=preg_replace('/%s/',"'".str_replace("'","''",$v)."'",$sql,1);}return $sql;}
    public function get_results($sql,$mode){
        $this->last_error='';$this->error=0;
        preg_match('/`(wp_[a-z0-9_]+)`/',$sql,$m);$table=$m[1]??'';
        preg_match_all("/'([^']*)'/",$sql,$matches);$args=$matches[1];
        if(strpos($sql,'@@session.autocommit')!==false){return array(array('active'=>'1'));}
        if(strpos($sql,'SHOW TABLE STATUS')===0){return isset($this->tables[$args[0]])?array(array('Engine'=>$this->unsafe==='engine'?'MyISAM':'InnoDB')):array();}
        if(strpos($sql,'SHOW TRIGGERS')===0){return $this->unsafe==='trigger'?array(array('Trigger'=>'foreign')):array();}
        if(strpos($sql,'information_schema')!==false){return $this->unsafe==='fk'?array(array('TABLE_NAME'=>'foreign')):array();}
        if(strpos($sql,'SHOW FULL COLUMNS')===0){$rows=array();foreach($this->tables[$table] as $k=>$v){$rows[]=array('Field'=>$k,'Type'=>$v,'Null'=>in_array($k,array('meta_key','meta_value'),true)?'YES':'NO','Extra'=>in_array($k,array('option_id','umeta_id','record_id'),true)?'auto_increment':'');}return $rows;}
        if(strpos($sql,'SHOW INDEX')===0){
            $map=array('wp_options'=>array('PRIMARY'=>'option_id','option_name'=>'option_name','autoload'=>'autoload'),'wp_usermeta'=>array('PRIMARY'=>'umeta_id','user_id'=>'user_id','meta_key'=>'meta_key'),'wp_pjh5pwp_profiles'=>array('PRIMARY'=>'user_id'),'wp_pjh5pwp_state'=>array('PRIMARY'=>'record_id','state_key'=>'state_key'));
            $rows=array();foreach($map[$table] as $k=>$v){$rows[]=array('Key_name'=>$k,'Column_name'=>$v,'Non_unique'=>in_array($k,array('autoload','user_id','meta_key'),true)?1:0,'Seq_in_index'=>1,'Index_type'=>'BTREE','Sub_part'=>null);}return $rows;
        }
        if(strpos($sql,'SELECT DISTINCT user_id')===0){return isset($this->meta[$args[0]])?array(array('user_id'=>'999999')):array();}
        if(strpos($sql,'SELECT option_value')===0){return isset($this->options[$args[0]])?array(array('option_value'=>$this->options[$args[0]])):array();}
        if(strpos($sql,'SELECT 1 FROM')===0){$values=$table==='wp_options'?$this->options:$this->meta;return isset($values[$args[0]])?array(array('1'=>1)):array();}
        throw new RuntimeException('Unexpected SQL: '.$sql);
    }
    public function query_once($sql){
        $this->last_error='';$this->error=0;
        preg_match('/`(wp_[a-z0-9_]+)`/',$sql,$m);$table=$m[1];
        if(strpos($sql,'SELECT 1')===0){$this->last_error='missing';$this->error=1146;return false;}
        $this->log[]=$sql;++$this->writes;
        if($this->writes===$this->fail && !$this->uncertain){$this->last_error='denied';return false;}
        if(strpos($sql,'DROP TABLE')===0){unset($this->tables[$table]);}
        else {preg_match("/= '([^']+)'/",$sql,$k);if($table==='wp_options'){unset($this->options[$k[1]]);}else{unset($this->meta[$k[1]]);}}
        if($this->writes===$this->fail){$this->session=null;return false;}
        return 1;
    }
}
$checks=0;
function check($ok,$msg){global $checks;++$checks;if(!$ok){throw new RuntimeException($msg);}}
function run_fixture($db){$db->session=new stdClass();(new Cleanup(static function()use($db){return array($db);}))->run();}
foreach(array(null,'0','1','01','yes','b:0;','a:0:{}') as $value){$db=new Fixture();if($value===null){unset($db->options[Cleanup::LEGACY_CLEANUP_OPTION]);}else{$db->options[Cleanup::LEGACY_CLEANUP_OPTION]=$value;}run_fixture($db);check(!isset($db->tables['wp_pjh5pwp_state'])&&!isset($db->tables['wp_pjh5pwp_profiles']),'Automatic cleanup for every obsolete preference value');check(!isset($db->options[Cleanup::LEGACY_CLEANUP_OPTION]),'Obsolete option removed regardless of value');}
$db=new Fixture();$db->options['pjh5pwp_theme_library_extra']='keep';$db->meta['pjh5pwp_theme_extra']='keep';$db->meta['PJH5PWP_THEME']='keep';$db->options['PJH5PWP_DELETE_DATA_ON_UNINSTALL']='keep';run_fixture($db);check(isset($db->options['pjh5pwp_theme_library_extra'],$db->meta['pjh5pwp_theme_extra'],$db->meta['PJH5PWP_THEME'],$db->options['PJH5PWP_DELETE_DATA_ON_UNINSTALL']),'Similar keys preserved');
foreach(array('full','none','profile','state','legacy') as $kind){
    $db=new Fixture();if(in_array($kind,array('none','legacy','state'),true)){unset($db->tables['wp_pjh5pwp_profiles']);}if(in_array($kind,array('none','legacy','profile'),true)){unset($db->tables['wp_pjh5pwp_state']);}
    if($kind==='none'){$db->options=array(Cleanup::LEGACY_CLEANUP_OPTION=>'1','active_plugins'=>serialize(array()),'foreign'=>'sentinel');$db->meta=array('foreign'=>'sentinel');}
    run_fixture($db);check(!isset($db->options[Cleanup::LEGACY_CLEANUP_OPTION]),'Legacy option removed last');check($db->options['foreign']==='sentinel'&&$db->meta===array('foreign'=>'sentinel'),'Unrelated data preserved');check(strpos(end($db->log),Cleanup::LEGACY_CLEANUP_OPTION)!==false,'Legacy target deleted last');
}
foreach(array('engine','trigger','fk','schema','legacy') as $unsafe){$db=new Fixture();$db->unsafe=$unsafe;if($unsafe==='schema'){$db->tables['wp_pjh5pwp_state']['foreign']='text';}if($unsafe==='legacy'){$db->options['active_plugins']=serialize(Cleanup::LEGACY);} $multi=$unsafe==='multisite';try{run_fixture($db);check(false,'Must refuse');}catch(RuntimeException $e){check(!$db->log,'Preflight refusal without writes');}$multi=false;}
foreach(array(false,true) as $unknown){foreach(range(1,10) as $step){$db=new Fixture();$db->fail=$step;$db->uncertain=$unknown;try{run_fixture($db);check(false,'Must stop');}catch(RuntimeException $e){check($db->writes===$step,'No later operation');}$db->fail=0;unset($db->options[Cleanup::LEGACY_CLEANUP_OPTION]);run_fixture($db);check(!isset($db->options[Cleanup::LEGACY_CLEANUP_OPTION]),'Explicit retry completes');}}
foreach(array('routing','sqlite-adapter','substituted','multisite') as $environment){foreach(array(false,true) as $hasData){$db=new Fixture();if(!$hasData){unset($db->tables['wp_pjh5pwp_state'],$db->tables['wp_pjh5pwp_profiles']);$db->options=array('active_plugins'=>serialize(array()),'foreign'=>'sentinel');$db->meta=array('foreign'=>'sentinel');}$oldWpdb=$GLOBALS['wpdb'];if($environment==='routing'){$GLOBALS['db_servers']=array('unsupported');}elseif($environment==='sqlite-adapter'){$GLOBALS['wpdb']->is_mysql=false;}elseif($environment==='multisite'){$GLOBALS['multi']=true;}else{$GLOBALS['wpdb']=new Unsupported_DB();}$priorTables=$db->tables;$priorOptions=$db->options;$priorMeta=$db->meta;$called=false;try{(new Cleanup(static function()use(&$called,$db){$called=true;return array($db);}))->run();check(!$called&&!$db->log&&$db->tables===$priorTables&&$db->options===$priorOptions&&$db->meta===$priorMeta,'Unsupported skips all database operations, whether data exists or not');}catch(RuntimeException $e){throw $e;}$GLOBALS['multi']=false;$GLOBALS['db_servers']=array();$GLOBALS['wpdb']=$oldWpdb;$GLOBALS['wpdb']->is_mysql=true;}}
$savedWpdb=$GLOBALS['wpdb'];$GLOBALS['wpdb']=null;$called=false;
try{(new Cleanup(static function()use(&$called){$called=true;throw new RuntimeException('Unexpected factory');}))->run();check(false,'Uncertain blocks deletion');}catch(RuntimeException $e){check(!$called&&$e->getMessage()==='appearance_cleanup_incomplete','Uncertain fails closed before connecting');}$GLOBALS['wpdb']=$savedWpdb;
$called=false;try{(new Cleanup(static function()use(&$called){$called=true;throw new RuntimeException('supported_connection_failure');}))->run();check(false,'Operational failure must not skip');}catch(RuntimeException $e){check($called&&$e->getMessage()==='supported_connection_failure','Supported connection failures propagate unchanged');}
echo "Cleanup fixtures: $checks assertions passed; no database.\n";

// Execute the actual local WordPress functions, with filesystem and request doubles.
// Optional source directory argument makes this test portable; never boots WordPress.
$core=$argv[1]??null;
if(!$core){
    define('WP_UNINSTALL_PLUGIN','papijo-appearance-manager-for-h5p/papijo-appearance-manager-for-h5p.php');
    $before=$checks;
    foreach(array(array('delete-plugin',"appearance\\-manager",true),array(array('delete-plugin'),'appearance',false),array('delete-plugin',array('appearance'),true),array('other','appearance',false)) as $case){
        $GLOBALS['ajax']=true;$_REQUEST=array('action'=>$case[0]);$_POST=array('slug'=>$case[1]);
        try{Cleanup::abort();check(false,'Must terminate');}catch(Terminated $e){
            check(is_array($GLOBALS['failure'])===$case[2],'Correct AJAX or HTML failure response');
            if($case[2]){check($GLOBALS['failure']['slug']===(is_string($case[1])?'appearance-manager':''),'Slug safely normalized');}
        }
    }
    echo 'Abort response normalization: '.($checks-$before)." assertions passed; no database.\n";
    exit;
}
function extract_function($path,$name){$tokens=token_get_all(file_get_contents($path));$capture=false;$body='';$depth=0;$opened=false;foreach($tokens as $i=>$token){if(is_array($token)&&$token[0]===T_FUNCTION){$j=$i+1;while(is_array($tokens[$j])&&$tokens[$j][0]===T_WHITESPACE){++$j;}if(is_array($tokens[$j])&&$tokens[$j][1]===$name){$capture=true;}}if(!$capture){continue;}$text=is_array($token)?$token[1]:$token;$body.=$text;if($token==='{' || (is_array($token) && in_array($token[0],array(T_CURLY_OPEN,T_DOLLAR_OPEN_CURLY_BRACES),true))){$opened=true;++$depth;}if($token==='}'&&--$depth===0&&$opened){eval($body);return;}}throw new RuntimeException('Function missing');}
define('WP_PLUGIN_DIR',dirname(__DIR__,3));
$plugin_file=basename(dirname(__DIR__,2)).'/papijo-appearance-manager-for-h5p.php';
function plugin_basename($p){return $p;}
function wp_register_plugin_realpath($p){}
function is_uninstallable_plugin($p){return true;}
function wp_nonce_url($u,$a){return $u;}
function request_filesystem_credentials($u){return array();}
function WP_Filesystem($c){return true;}
function is_wp_error($v){return false;}
function trailingslashit($p){return rtrim($p,'/').'/';}
function wp_get_installed_translations($t){return array();}
function do_action(...$a){}
function get_site_transient($k){return false;}
function update_option(...$a){throw new RuntimeException('Unexpected core option write');}
function check_ajax_referer($a){}
function sanitize_text_field($s){return $s;}
function wp_unslash($s){return $s;}
function current_user_can($c){return true;}
function validate_file($p){return 0;}
function get_plugin_data($p){return array('Name'=>'Appearance Manager');}
function is_plugin_active($p){return false;}
function wp_send_json_success($data){throw new RuntimeException('Unexpected success');}
$wp_filesystem=new class {public $errors;public $deleted=false;public function wp_plugins_dir(){return WP_PLUGIN_DIR;}public function delete(...$a){$this->deleted=true;return true;}};
extract_function($core.'/wp-admin/includes/plugin.php','uninstall_plugin');
extract_function($core.'/wp-admin/includes/plugin.php','delete_plugins');
extract_function($core.'/wp-admin/includes/ajax-actions.php','wp_ajax_delete_plugin');
// Force eligibility refusal: entry point must terminate before actual core reaches delete().
$multi=false;$wpdb=null; // Uncertain context must stop core deletion, unlike positively unsupported.
foreach(array(($argv[2]??'html')==='ajax') as $ajax){$_REQUEST['action']='delete-plugin';$_POST['slug']='appearance-manager';$_POST['plugin']=$plugin_file;try{if($ajax){wp_ajax_delete_plugin();}else{delete_plugins(array($plugin_file));}check(false,'Must terminate');}catch(Terminated $e){check(!$wp_filesystem->deleted,'Actual core never deletes files');check($ajax?isset($failure['errorMessage']):strpos($failure,'Plugin deletion has been stopped')!==false,'Clear failure response');}
}
echo "Actual WordPress uninstall/delete failure propagation: passed.\n";



