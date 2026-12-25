<?php
/** Isolated coordinator and request tests. No database or WordPress writes. */
namespace Papijo\H5PThemerWordPress\Storage { class Database_Eligibility { static function reason(){return $GLOBALS['eligible']?'':'unsupported';} } }
namespace {
require __DIR__.'/../../includes/Admin/class-initialization.php';
require __DIR__.'/../../includes/Admin/class-initialization-panel.php';
require __DIR__.'/../../includes/Admin/class-admin-service.php';
use Papijo\H5PThemerWordPress\Admin\Initialization;
use Papijo\H5PThemerWordPress\Admin\Initialization_Panel;
function current_user_can($c){return $GLOBALS['allowed'];} function is_multisite(){return $GLOBALS['multi'];}
function sanitize_text_field($s){return strip_tags($s);} function wp_verify_nonce($s,$a){return $s==='valid'&&$a===Initialization_Panel::NONCE;}
function __($s,$d=''){return $s;} function esc_html($s){return htmlspecialchars($s);} function esc_attr($s){return htmlspecialchars($s);} function esc_url($s){return $s;} function wp_create_nonce($a){return 'valid';}
$checks=0; function check($v){global $checks; ++$checks;if(!$v){throw new RuntimeException('Check '.$checks);}}
class Service {
 public $state; public $failure=null; public $writes=0; public $payload='existing library without bundled theme'; public $key;
 function __construct($s,$k){$this->state=$s;$this->key=$k;}
 function status(){ $GLOBALS['events'][]=$this->key.':read';return array('state'=>$this->state,'errors'=>array(),'outcome'=>'not_attempted'); }
 function ensure_installed(){return $this->initialize();}
 function initialize(){++$this->writes;$GLOBALS['events'][]=$this->key.':write';if($this->failure){return array('state'=>$this->failure,'errors'=>array(),'outcome'=>$this->failure==='unknown'?'unknown':'not_committed');}$this->state='ready';return $this->status();}
}
function fixture($states){$GLOBALS['events']=array();$s=array();foreach($states as $i=>$v){$s[]=new Service($v,(string)$i);}return array(new Initialization(...$s),$s);}
for($mask=0;$mask<8;++$mask){$states=array();for($i=0;$i<3;++$i){$states[]=($mask&(1<<$i))?'ready':'absent';}list($c,$s)=fixture($states);check($c->initialize()['result']==='ready');$order=array_values(array_filter($GLOBALS['events'],function($x){return strpos($x,':write')!==false;}));$expected=array();foreach($s as $i=>$v){check($v->writes===($states[$i]==='absent'?1:0));if($states[$i]==='absent'){$expected[]=$i.':write';}}check($order===$expected);$before=array_map(function($v){return array($v->writes,$v->payload);},$s);check($c->initialize()['result']==='ready');check($before===array_map(function($v){return array($v->writes,$v->payload);},$s));}
foreach(array('failed','unknown') as $failure){for($i=0;$i<3;++$i){list($c,$s)=fixture(array('absent','absent','absent'));$s[$i]->failure=$failure;check($c->initialize()['result']===$failure);for($j=$i+1;$j<3;++$j){check($s[$j]->writes===0);}$s[$i]->failure=null;check($c->initialize()['result']==='ready');for($j=0;$j<$i;++$j){check($s[$j]->writes===1);}}}
foreach(array('incompatible','legacy_unsupported','unavailable','unknown') as $blocked){foreach(array(0,1,2) as $i){$states=array('ready','absent','absent');$states[$i]=$blocked;list($c,$s)=fixture($states);check($c->initialize()['result']==='blocked');check(array_sum(array_map(function($v){return $v->writes;},$s))===0);}}
$GLOBALS['allowed']=true;$GLOBALS['multi']=false;$GLOBALS['eligible']=true;$_SERVER['REQUEST_METHOD']='POST';
$post=array('pjh5pwp_op'=>'initialize_appearance','setup_nonce'=>'valid','setup_complete'=>'1');
foreach(array('get','unauthorized','multisite','ineligible','nonce','truncated','extra','array') as $case){list($c,$s)=fixture(array('absent','absent','absent'));$p=$post;if($case==='get'){$_SERVER['REQUEST_METHOD']='GET';}if($case==='unauthorized'){$GLOBALS['allowed']=false;}if($case==='multisite'){$GLOBALS['multi']=true;}if($case==='ineligible'){$GLOBALS['eligible']=false;}if($case==='nonce'){$p['setup_nonce']='forged';}if($case==='truncated'){unset($p['setup_complete']);}if($case==='extra'){$p['extra']='1';}if($case==='array'){$p['setup_nonce']=array();}check(Initialization_Panel::submit($p,$c)===(in_array($case,array('nonce','truncated','extra','array'),true)?'request':'blocked'));check($GLOBALS['events']===array());$_SERVER['REQUEST_METHOD']='POST';$GLOBALS['allowed']=true;$GLOBALS['multi']=false;$GLOBALS['eligible']=true;}
list($c,$s)=fixture(array('absent','absent','absent'));check(Initialization_Panel::submit($post,$c)==='ready');
list($c,$s)=fixture(array('absent','absent','absent'));
$html=Initialization_Panel::render($c->status(),'/', 'ready');check(strpos($html,'Initialize Appearance Manager')!==false);check(strpos($html,'Appearance Manager initialized.')===false);
$s[0]->state='ready';check(strpos(Initialization_Panel::render($c->status(),'/'),'Complete initialization')!==false);
check(strpos(Initialization_Panel::render($c->status(),'/', 'unknown'),'Retry initialization')!==false);
$c->initialize();check(strpos(Initialization_Panel::render($c->status(),'/'),'<form')===false);
define('ABSPATH', __DIR__.'/');
require __DIR__.'/../../includes/class-plugin.php';
check(\Papijo\H5PThemerWordPress\Plugin::activate()['outcome']==='not_attempted');
$root=dirname(__DIR__,2);
$boot=file_get_contents($root.'/includes/class-plugin.php');
check(strpos($boot,'new \\Papijo\\H5PThemerWordPress\\Profile\\Profile_Storage_Admin')===false);
check(strpos($boot,'new \\Papijo\\H5PThemerWordPress\\Storage\\Owned\\State_Storage_Admin')===false);
// No H5P class is loaded in this test: authorized setup above still succeeds.
check(!class_exists('H5P_Plugin',false));
echo "Initialization: $checks focused assertions PASS\n";
}
