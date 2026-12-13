<?php
require __DIR__.'/notices.php';
$before=$checks;$GLOBALS['pjh5pwp_screen']='settings_page_pjh5pwp-themes';
foreach(array(array($profile_notice,$profile,'Profile',Papijo\H5PThemerWordPress\Profile\Profile_Storage_Admin::RESULT),array($state_notice,$state,'State',Papijo\H5PThemerWordPress\Storage\Owned\State_Storage_Admin::RESULT)) as $case){
 list($renderer,$storage,$kind,$key)=$case;$storage->state='absent';$_GET=array();
 $html=notice_html($renderer);notice_check(strpos($html,'Set up '.$kind.' storage')!==false&&strpos($html,'Retry '.$kind.' storage setup')===false,'Fresh setup label');
 foreach(array('failed','unknown') as $failure){$_GET=array($key=>$failure);$html=notice_html($renderer);notice_check(strpos($html,'Retry '.$kind.' storage setup')!==false&&(strpos($html,'could not be confirmed')!==false||strpos($html,'did not complete')!==false),'Previous failure remains actionable');}
 $_GET=array();$storage->state='unavailable';notice_check(strpos(notice_html($renderer),'Retry '.$kind.' storage setup')!==false,'Unavailable storage retains retry');
}
$html=$view->render(array('state'=>'owned_state_installation_required','data'=>null,'errors'=>array('owned_state_installation_required')));
notice_check(strpos($html,'notice-error')===false,'No duplicate red missing-State message');
$html=$view->render(array('state'=>'failed','data'=>null,'errors'=>array('storage_write_failed')));
notice_check(strpos($html,'notice-error')!==false,'Other actionable errors retained');
notice_check(strpos(Papijo\H5PThemerWordPress\Admin\Admin_Messages::text('owned_state_installation_required'),'Plugins or Themes')===false,'Obsolete route removed');
echo 'PASS first-install messages: '.($checks-$before)." assertions.\n";
