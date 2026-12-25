<?php
namespace Papijo\H5PThemerWordPress\Compatibility { class Runtime_Policy { function evaluate(){return array('blockers'=>array('h5p_missing'));} } }
namespace Papijo\H5PThemerWordPress\Storage { class Database_Eligibility {static function reason(){return $GLOBALS['eligible']?'':'unsupported';} static function message(){return 'Database compatibility warning';}} }
namespace Papijo\H5PThemerWordPress\Admin { class Admin_Controller {const SLUG='pjh5pwp-themes';} }
namespace {
define('ABSPATH',__DIR__);define('PJH5PWP_FILE','/plugin/papijo-appearance-manager-for-h5p.php');
function __($s,$d){return $s;} function plugin_basename($p){return basename($p);} function add_filter($hook,$callback){$GLOBALS['hook']=$hook;}
function current_user_can($c){return $GLOBALS['allowed'];} function is_multisite(){return $GLOBALS['multi'];} function is_network_admin(){return false;}
function admin_url($p){return '/wp-admin/'.$p;} function esc_url($s){return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');} function esc_html__($s,$d){if($d!=='papijo-appearance-manager-for-h5p'){throw new \Exception('domain');}return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');} function esc_html($s){return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');} function get_current_screen(){return (object)array('base'=>'plugins');}
require __DIR__.'/../../includes/Admin/class-diagnostic-notices.php';
$n=new \Papijo\H5PThemerWordPress\Admin\Diagnostic_Notices(new \Papijo\H5PThemerWordPress\Compatibility\Runtime_Policy());
$checks=0;function check($v){global $checks;++$checks;if(!$v){throw new \Exception('Check '.$checks);}}
$GLOBALS['allowed']=true;$GLOBALS['multi']=false;$GLOBALS['eligible']=true;
$links=$n->action_links(array('deactivate'=>'existing'));check(count($links)===2);check(strpos($links['pjh5pwp_setup'],'Appearance Manager — Setup &amp; settings')!==false);check(strpos($links['pjh5pwp_setup'],'/wp-admin/admin.php?page=pjh5pwp-themes')!==false);check($n->action_links($links)===$links);check(strpos($GLOBALS['hook'],'plugin_action_links_')===0);
foreach(array('allowed','multi','eligible') as $key){$GLOBALS[$key]=!$GLOBALS[$key];check($n->action_links(array('existing'))===array('existing'));$GLOBALS[$key]=!$GLOBALS[$key];}
ob_start();$n->render();$html=ob_get_clean();check(strpos($html,'Install or restore')!==false);check(strpos($html,'For first installation')===false);check(strpos($html,'pjh5pwp-storage-access')===false);
$GLOBALS['eligible']=false;ob_start();$n->render();$html=ob_get_clean();check(strpos($html,'Database compatibility warning')!==false);
echo "Plugin action link: $checks focused assertions PASS; no WordPress bootstrap or database.\n";
}
