<?php
/** Focused compliance regressions; reuse memory-only preference/render fixtures. */
require __DIR__.'/uninstallation.php';
$start=$checks;
$method=new ReflectionMethod(\Papijo\H5PThemerWordPress\Admin\Admin_Controller::class,'feedback_parameter');$method->setAccessible(true);
foreach(array('ready'=>'ready','unknown'=>'unknown','<b>ready</b>'=>null," ready "=>null,"rea\\dy"=>null) as $raw=>$expected){$_GET=array('hint'=>$raw);check($method->invoke(null,'hint')===$expected,'Feedback normalization must not transform accepted bytes');}
foreach(array(array('ready'),42,null) as $raw){$_GET=array('hint'=>$raw);check($method->invoke(null,'hint')===null,'Non-string feedback rejected');}
$_GET=array('hint'=>'profile');$component=$method->invoke(null,'hint');$_GET=array('hint'=>'profile_schema_unsupported');$code=$method->invoke(null,'hint');
check(\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::feedback($component,$code)===array('component'=>'profile','code'=>'profile_schema_unsupported'),'Exact pair retained');
check(\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::feedback('profile','storage_write_failed')===array(),'Cross-component code rejected');
$part=array('state'=>'absent','errors'=>array(),'outcome'=>'not_attempted');$status=array('ready'=>false,'safe'=>true,'parts'=>array('state'=>$part,'profile'=>$part,'theme'=>$part));
$html=\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::render($status,'https://example.test/?x="');
check(strpos($html,'&quot;')!==false && strpos($html,'setup_nonce')!==false && strpos($html,'setup_complete')!==false && strpos($html,'<form')!==false,'Escaped setup HTML retains complete nonce-bearing form');

$oldDb=$GLOBALS['wpdb'];$GLOBALS['wpdb']=new stdClass();
$controller=new \Papijo\H5PThemerWordPress\Admin\Admin_Controller(static function(){throw new RuntimeException('Unexpected storage access');});
ob_start();$controller->render();$fallback=ob_get_clean();check(strpos($fallback,'uninstallation_nonce')!==false && strpos($fallback,'<form')!==false,'Unsupported environment retains trusted escaped uninstall form');$GLOBALS['wpdb']=$oldDb;
$service=new class {public $reads=0;function status(){++$this->reads;return array('state'=>'ready','errors'=>array(),'outcome'=>'not_attempted');}function ensure_installed(){throw new RuntimeException('Unexpected install');}function initialize(){throw new RuntimeException('Unexpected seed');}};
$setup=new \Papijo\H5PThemerWordPress\Admin\Initialization($service,$service,$service);
$form=array('pjh5pwp_op'=>'initialize_appearance','setup_nonce'=>wp_create_nonce(\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::NONCE),'setup_complete'=>'1');
foreach(array('GET','post',' POST','POST\\') as $methodName){$_SERVER['REQUEST_METHOD']=$methodName;$reads=$service->reads;check(\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::submit($form,$setup)==='blocked'&&$service->reads===$reads,'Exact POST method boundary');}
$_SERVER['REQUEST_METHOD']='POST';
foreach(array('missing','extra','nonce') as $case){$bad=$form;if($case==='missing'){unset($bad['setup_complete']);}elseif($case==='extra'){$bad['extra']='1';}else{$bad['setup_nonce']='forged';}$reads=$service->reads;check(\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::submit($bad,$setup)==='request'&&$service->reads===$reads,'Rejected request never inspects storage');}
check(\Papijo\H5PThemerWordPress\Admin\Initialization_Panel::submit($form,$setup)==='ready','Valid authorized ready replay performs no install writes');
echo 'Compliance feedback/rendering: '.($checks-$start)." assertions passed; no database.\n";
