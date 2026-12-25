<?php
/** Focused I1G presentation/feedback checks, memory-only. */
require __DIR__.'/initialization.php';
use Papijo\H5PThemerWordPress\Admin\Initialization_Panel as Panel;
use Papijo\H5PThemerWordPress\Admin\Initialization;
$start=$checks;
function part($state,$code='',$outcome='not_attempted'){return array('state'=>$state,'errors'=>$code===''?array():array($code),'outcome'=>$outcome);}
foreach(array('owned_state_schema_unsupported','profile_schema_unsupported') as $code){check(Panel::status_label('state',part('incompatible',$code))==='Incompatible');}
check(Panel::status_label('state',part('incompatible','malformed_storage'))==='Invalid stored data');
check(Panel::status_label('profile',part('unavailable','profile_database_failed'))==='Unable to verify');
check(Panel::status_label('theme',part('unknown','malformed_storage','unknown'))==='Unable to verify');
check(Panel::status_label('theme',part('storage_conflict','storage_conflict'))==='Temporarily unavailable');
check(Panel::feedback('profile','storage_write_failed')===array());check(Panel::feedback(array(),'profile_schema_unsupported')===array());check(Panel::feedback('state','SQL password')===array());
check(Panel::guidance('profile','profile_schema_unsupported')==='Existing Profile storage cannot be used by this version of Appearance Manager. User appearance preferences are currently unavailable. Please contact your site administrator or plugin support for assistance.');
check(Panel::guidance('state','owned_state_schema_unsupported')==='Existing State storage cannot be used by this version of Appearance Manager. Please contact your site administrator or plugin support for assistance.');
check(Panel::guidance('state','malformed_storage')==='Existing Theme data cannot be read correctly. Please contact your site administrator or plugin support for assistance. No automatic repair or reset has been attempted.');
$s=array('safe'=>false,'ready'=>false,'parts'=>array('state'=>part('ready'),'profile'=>part('incompatible','profile_schema_unsupported'),'theme'=>part('ready')));
$html=Panel::render($s,'/');check(strpos($html,'<form')===false);check(substr_count($html,'Existing Profile storage cannot')===1);check(strpos($html,'theme reference')===false);
check(strpos(Panel::render($s,'/','request'),'This setup request could not be verified')!==false);
$s['safe']=true;$s['parts']['profile']=part('absent');$html=Panel::render($s,'/');check(strpos($html,'Components marked Ready will be kept.')<strpos($html,'Complete initialization'));
$html=Panel::render($s,'/','failed',Panel::feedback('profile','profile_installation_denied'));check(strpos($html,'Profile storage could not be checked or set up.')!==false);check(strpos($html,'Retry initialization')!==false);
$s['safe']=false;$s['parts']['profile']=part('unavailable','profile_database_failed');$html=Panel::render($s,'/','failed',Panel::feedback('profile','profile_installation_denied'));check(substr_count($html,'Profile storage could not be checked or set up.')===1);
// A real write-time diagnostic survives a subsequent absent status.
$fault=new class {function status(){return part('absent');}function ensure_installed(){return part('failed','profile_installation_denied','not_committed');}};
$good=new class {function status(){return part('ready');}};
$c=new Initialization($good,$fault,$good);$f=array();check(Panel::submit($post,$c,$f)==='failed');check($f===array('component'=>'profile','code'=>'profile_installation_denied'));
$s['ready']=true;$html=Panel::render($s,'/','failed',$f);check(strpos($html,'Profile storage could not')===false);check(strpos($html,'<form')===false);
require __DIR__.'/../../includes/Admin/class-admin-view.php';
use Papijo\H5PThemerWordPress\Admin\Admin_View;
$theme=array('state'=>'ready','data'=>array('definitions'=>array('existing'=>array())));
check(Admin_View::saved_feedback_allowed($theme,'edit','custom:existing',array(),true));
check(Admin_View::saved_feedback_allowed($theme,'overview','',array(),true));
check(!Admin_View::saved_feedback_allowed(array('state'=>'incompatible'),'edit','custom:existing',array(),true));
check(!Admin_View::saved_feedback_allowed($theme,'edit','custom:missing',array(),true));
check(!Admin_View::saved_feedback_allowed($theme,'overview','',array('failure'),true));
check(!Admin_View::saved_feedback_allowed($theme,'edit','builtin:dark',array(),true));
echo 'I1G guidance/feedback: '.($checks-$start)." focused assertions PASS.\n";
