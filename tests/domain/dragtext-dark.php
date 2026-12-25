<?php
/** Focused D1C flag/privacy contracts, in memory only. */
ob_start(); require __DIR__.'/dark-revision.php'; ob_end_clean();
$before=$checks;
$state=\Papijo\H5PThemerWordPress\Storage\Schema::initial();
$old=array('kind'=>'builtin','id'=>'dark','version'=>\Papijo\H5PThemerWordPress\Theme\Preset_Catalog::VERSION);
foreach(array($old,array('kind'=>'builtin','id'=>'mint','version'=>\Papijo\H5PThemerWordPress\Theme\Preset_Catalog::VERSION),null,array('kind'=>'custom','id'=>'dark_enhanced')) as $selection) {
 $d['id']='dark_enhanced'; $d['label']='Dark Enhanced'; $d['colors']=$overrides;
 $state['definitions']=array('dark_enhanced'=>$d); $state['settings']['default_theme']=$selection;
 $state['publication']['themes']['builtin:dark']=false;
 $public=new \Papijo\H5PThemerWordPress\Anonymous\Public_Appearance(static function() use($state){return $state;},$admit);
 $result=$public->resolve('site_default','original');
 check(!$result['errors']);
 check($result['appearance']['dragtext_dark_idle']===($selection===$old));
 check($result['appearance']['theme']===array('source'=>'global','kind'=>'effective','id'=>null,'version'=>null));
 check(!in_array('builtin:dark',array_column($result['catalog']['themes'],'value'),true));
}
$service=new \Papijo\H5PThemerWordPress\Runtime\Appearance_Service(static function(){return array();},static function(){throw new RuntimeException();});
check($service->describe(0)['admission']['permitted']===false);
check(!($service->describe(0)['dragtext_dark_idle']??false));
echo 'DragText server: '.($checks-$before).' focused assertions passed.'.PHP_EOL;
