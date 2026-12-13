<?php
/** Focused owned-session and SQL-diagnostics faults; no network/database. */
define('WP_DEBUG',true);define('WP_DEBUG_DISPLAY',true);
require dirname(__DIR__,2).'/includes/Storage/class-storage-exception.php';
function remove_filter(){return true;}
class wpdb {
 public $ready=false,$last_error='',$last_query='',$last_result=array(),$num_queries=0,$num_rows=0,$rows_affected=0,$insert_id=0;
 public $mode='',$log=array(),$connections=0,$diag=array();
 public function suppress_errors($value){}
 public function __construct(...$args){$this->db_connect();}
 public function db_connect($b=true){++$this->connections;$this->ready=true;return true;}
 public function check_connection($b=true){$this->db_connect();return true;}
 public function close(){return true;}
 public function query($sql){
  $this->log[]=$sql;$this->last_error='';$this->last_result=array();
  if($this->mode==='filtered' && strpos($sql,'SHOW ERRORS')!==0){return false;}
  ++$this->num_queries;$this->last_query=$sql;
  if(strpos($sql,'SHOW ERRORS')===0){
   if($this->mode==='diagnostic-loss'){if($this->check_connection()){return $this->query($sql);}return false;}
   if($this->mode==='diagnostic-throw'){throw new RuntimeException('SECRET');}
   $this->last_result=$this->diag;return count($this->diag);
  }
  if($this->mode==='loss'){if($this->check_connection()){return $this->query($sql);}return false;}
  if($this->mode==='throw'){throw new RuntimeException('SECRET');}
  if($this->mode!==''){$this->last_error='PRIVATE failed statement';return false;}
  return 1;
 }
 public function get_results($sql,$format){$this->query($sql);return $this->last_result;}
}
require dirname(__DIR__,2).'/includes/Storage/class-owned-wpdb.php';
use Papijo\H5PThemerWordPress\Storage\Owned_WPDB;
$checks=0;function expect($ok,$msg){global $checks;++$checks;if(!$ok){throw new RuntimeException($msg);}}
function fresh(){return new Owned_WPDB('u','p','d','h');}
$db=fresh();$token=$db->session_token();expect(is_object($token)&&$db->connections===1,'Initial connection allowed');
expect($db->query('SELECT 1')===1 && $db->session_token()===$token,'Ordinary query retains token');
expect(!$db->db_connect() && $db->connections===1 && $db->session_token()===null,'Explicit reconnection rejected');
$count=count($db->log);expect($db->query('UPDATE private SET x=1')===false&&count($db->log)===$count,'Poisoned session cannot execute further SQL');
$db=fresh();$db->mode='loss';expect($db->query('UPDATE private SET x=1')===false,'Lost write returns failure');expect($db->log===array('UPDATE private SET x=1')&&$db->connections===1&&$db->session_token()===null,'Core retry path cannot reconnect or replay');
foreach(array(1146,1062,1142,1205) as $code){
 $db=fresh();$token=$db->session_token();$db->mode='server';$db->diag=array(array('Level'=>'Error','Code'=>(string)$code,'Message'=>'PRIVATE'));
 expect($db->query('FAILED STATEMENT')===false && $db->error_number()===$code,'Precise server code');
 expect($db->log===array('FAILED STATEMENT','SHOW ERRORS LIMIT 2'),'Diagnostics immediately follow failure');
 expect($db->last_query==='FAILED STATEMENT'&&$db->last_error==='PRIVATE failed statement'&&$db->session_token()===$token,'Original observation restored and session retained');
 $db->mode='';expect($db->query('SELECT 1')===1&&$db->error_number()===0,'Successful query clears cached error');
}
foreach(array('missing','multiple','bad-code','wrong-level','diagnostic-loss','diagnostic-throw','filtered','transport') as $case){
 $db=fresh();$db->mode=$case;$row=array('Level'=>'Error','Code'=>'1146');
 $db->diag=$case==='multiple'?array($row,$row):($case==='missing'?array():array($row));
 if($case==='bad-code'){$db->diag[0]['Code']='1146garbage';}
 if($case==='wrong-level'){$db->diag[0]['Level']='Warning';}
 if($case==='transport'){$db->diag[0]['Code']='2013';}
 expect($db->query('FAILED STATEMENT')===false&&$db->session_token()===null,'Ambiguous/lost diagnostics invalidate session: '.$case);
 expect($db->error_number()!==1146,'Unconfirmed absence cannot authorize CREATE');
}
$db=fresh();$db->close();expect($db->session_token()===null,'Close invalidates token');
echo 'PASS owned session: '.$checks." assertions; no DB.\n";
