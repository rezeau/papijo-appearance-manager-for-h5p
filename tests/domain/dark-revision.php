<?php
/** Focused D1B contracts; no WordPress bootstrap, database or browser. */
define('ABSPATH', __DIR__ . '/');
require dirname(__DIR__, 2) . '/includes/theme-domain.php';
require dirname(__DIR__, 2) . '/includes/theme-transfer.php';
require dirname(__DIR__, 2) . '/includes/Runtime/class-css-serializer.php';
require dirname(__DIR__, 2) . '/includes/Runtime/class-appearance-service.php';
require dirname(__DIR__, 2) . '/includes/Anonymous/class-public-appearance.php';
use Papijo\H5PThemerWordPress\Theme\Preset_Catalog;
use Papijo\H5PThemerWordPress\Theme\Palette_Resolver;
use Papijo\H5PThemerWordPress\Theme\Theme_Operations;
use Papijo\H5PThemerWordPress\Publication\Publication_Policy;
use Papijo\H5PThemerWordPress\Transfer\Theme_JSON;
use Papijo\H5PThemerWordPress\Storage\Schema;
use Papijo\H5PThemerWordPress\Anonymous\Public_Appearance;
use Papijo\H5PThemerWordPress\Runtime\CSS_Serializer;
$c = new Preset_Catalog(); $r = new Palette_Resolver(); $o = new Theme_Operations(); $checks = 0;
function check($ok) { global $checks; ++$checks; if (!$ok) { throw new RuntimeException('Assertion ' . $checks); } }
$old = array('kind'=>'builtin', 'id'=>'dark', 'version'=>Preset_Catalog::VERSION);
$historic = $c->get('dark', Preset_Catalog::VERSION)['data'];
$current = $r->resolve($old)['data'];
$overrides = (require dirname(__DIR__,2).'/presets/appearance-manager-dark-1.php')['colors'];
check($current['version'] === Preset_Catalog::DARK_VERSION);
check($current['colors'] === array_replace($historic['colors'], $overrides));
check(count($c->all()['data']) === 5);
foreach (array('daylight','lavender','mint','sunset') as $id) { check($c->all()['data'][$id] === $c->get($id,Preset_Catalog::VERSION)['data']); }
check($c->get('mint',Preset_Catalog::DARK_VERSION)['errors'] !== array());
check($c->get('dark','unknown')['errors'] !== array());
check($r->resolve(array_replace($old,array('version'=>'unknown')))['errors'] !== array());
$d = array('schema_version'=>2,'id'=>'existing','label'=>'Existing','density'=>'small','base_preset'=>array('id'=>'dark','version'=>Preset_Catalog::VERSION),'colors'=>array());
foreach (array(array(),$overrides,array('--h5p-theme-background'=>'#123456')) as $colors) {
 $d['colors']=$colors; $defs=array('existing'=>$d); $ref=array('kind'=>'custom','id'=>'existing');
 $resolved=$r->resolve($ref,$defs)['data'];
 check($resolved['colors'] === array_replace($historic['colors'],$colors));
 check(!array_key_exists('density',$resolved));
 $copy=$o->duplicate($ref,'copy','Copy',$defs)['data'];
 check($copy['base_preset']===$d['base_preset'] && $copy['colors']===$colors && $copy['density']==='small');
 $state=Schema::initial(); $state['definitions']=$defs;
 $json=(new Theme_JSON())->export($state,array('existing'));
 check(!$json['errors']); $parsed=(new Theme_JSON())->parse($json['data']);
 check(!$parsed['errors'] && $parsed['data'][0]['base_preset']===$d['base_preset'] && $parsed['data'][0]['colors']==$colors);
}
foreach (array($o->duplicate($old,'new_dark','New'),$o->create_from_default($old,'new_dark','New')) as $result) {
 check(!$result['errors']); check($result['data']['base_preset']['version']===Preset_Catalog::DARK_VERSION); check($result['data']['colors']===array());
}
$new=$o->duplicate($old,'new_dark','New')['data'];
$state=Schema::initial(); $state['definitions']=array('new_dark'=>$new);
$wire=(new Theme_JSON())->export($state,array('new_dark'));
check(!$wire['errors']);
check((new Theme_JSON())->parse($wire['data'])['data'][0]['base_preset']['version']===Preset_Catalog::DARK_VERSION);
check($o->with_overrides($d,array('--h5p-theme-background'=>''))['data']['base_preset']===$d['base_preset']);
$state=Schema::initial(); $state['settings']['default_theme']=$old; $p=new Publication_Policy();
foreach(array('site_default','builtin:dark') as $token) { check($p->resolve_learner($token,$old,array(),$state['publication'])['data']['colors']===$current['colors']); }
$admit=static function(){ return array('future_runtime_permitted'=>true,'runtime_suspended'=>false,'blockers'=>array()); };
$public=new Public_Appearance(static function() use($state){return $state;},$admit);
foreach(array('site_default','builtin:dark') as $token) {
 $result=$public->resolve($token,'original'); check(!$result['errors']);
 check($result['appearance']['theme']['kind']==='effective' && $result['appearance']['theme']['id']===null && $result['appearance']['theme']['version']===null);
 check($result['appearance']['density']===array('selection'=>'original','preserve_native'=>true));
 check(strpos($result['appearance']['color_declarations'],'--h5p-theme-alternative-dark:#6b6b6b;')!==false);
}
$css=(new CSS_Serializer())->serialize($current); check(!$css['errors']);
if (in_array('--json',$argv,true)) { echo json_encode(array('css'=>$css['data'],'checks'=>$checks)); }
else { echo "Dark revision: $checks focused assertions passed.\n"; }
