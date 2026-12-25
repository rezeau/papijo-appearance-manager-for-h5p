/* Focused D1C runtime lifecycle checks. No browser or WordPress bootstrap. */
'use strict';
const assert = require('node:assert/strict');
const {fixture,flush} = require('./theme-controller.js');
const auth = require('../../assets/js/theme-controller.js');
const anon = require('../../assets/js/anonymous-controller.js');
const cp = require('node:child_process');
const data=JSON.parse(cp.execFileSync('php',['tests/domain/dark-revision.php','--json'],{encoding:'utf8'}));
let checks=0;
function ok(v){assert.ok(v);checks++;}
function prepare(f){
 const E=f.items[0].root.constructor;
 E.prototype.appendChild=function(n){return this.append(n);};
 for(const i of f.items){i.doc.createElement=tag=>new E(i.doc,tag);i.container.classes.add('h5p-drag-text');}
}
function appearance(enabled){return {admission:{permitted:true,reason:null},theme:enabled?{source:'global',kind:'builtin',id:'dark',version:'appearance-manager-dark-1'}:{source:'personal',kind:'custom',id:'dark_enhanced',version:null},dragtext_dark_idle:enabled,color_declarations:data.css,density:{selection:'original',preserve_native:true}};}
function body(req,enabled,isAnon){
 const a=appearance(enabled), b={version:1,request_id:req.id,refresh:{max_age_seconds:30,reuse:false},appearance:a};
 if(isAnon){a.theme={source:'global',kind:'effective',id:null,version:null};Object.assign(b,{audience:'anonymous',reload_required:false,reason:null,selection:{theme:'site_default',density:'original',theme_fallback:false},catalog:{themes:[{value:'site_default',label:'Site default'}],densities:['original','small','medium','large']},fallback_reason:null});}
 return b;
}
function styles(f){return f.items.map(i=>i.container.children.filter(n=>n.tag==='style'));}
async function answer(f,enabled,isAnon){await flush();const req=f.requests.at(-1);req.respond(body(req,enabled,isAnon));await flush();}
async function run(){
 const players=[{content_id:'10',embed:'div',library:'H5P.DragText 1.10'},{content_id:'11',embed:'iframe',library:'H5P.DragText 1.10'},{content_id:'12',embed:'div',library:'H5P.DragTextPapiJo 1.3'}];
 const f=fixture(players,{noStart:true});prepare(f);f.controller.start();await answer(f,true,false);
 ok(JSON.stringify(styles(f).map(s=>s.length))==='[1,1,0]');
 const css=styles(f)[0][0].textContent;
 for(const state of [':not(:hover)',':not(:focus)',':not(:focus-visible)',':not(:focus-within)',':not(.hover)',':not(.h5p-draggable--dropped)',':not(.h5p-drag-dropped)',':not(.h5p-draggable-correct)',':not(.h5p-draggable-wrong)',':not(.h5p-drag-draggable-correct)',':not(.h5p-drag-draggable-wrong)',':not(.ui-draggable-disabled)'])ok(css.includes(state));
 ok(css.includes('[aria-grabbed="false"]'));ok(css.endsWith('{color:var(--h5p-theme-text-primary);}'));ok(!css.includes('!important'));
 f.controller.refresh();await answer(f,false,false);ok(styles(f).every(s=>!s.length));
 f.controller.refresh();await answer(f,true,false);ok(styles(f)[0].length===1);
 f.controller.refresh();await flush();const req=f.requests.at(-1);req.respond({version:1,request_id:req.id,refresh:{max_age_seconds:30,reuse:false},appearance:{admission:{permitted:false,reason:'runtime_policy'},theme:null,color_declarations:'',density:null}});await flush();ok(styles(f).every(s=>!s.length));f.controller.stop();
 for(const embed of ['div','iframe']){
  const p={content_id:'10',embed,library:'H5P.DragText 1.10'},g=fixture([p],{noStart:true});prepare(g);
  const gate={version:1,page:'/lesson/',endpoint:g.manifest.endpoint,home:'https://fixture.test/',content_id:'10',nonce:'123456abcd',player:p};
  const controller=anon.create(g.win,g.manifest,gate,{request:()=>({theme:'site_default',density:'original'}),mount:()=>true,applied:()=>{},accept:()=>{},fail:()=>{},stop:()=>{}});ok(controller);controller.start();await answer(g,true,true);ok(styles(g)[0].length===1);
  controller.refresh();await answer(g,false,true);ok(styles(g)[0].length===0);
  controller.refresh();await answer(g,true,true);ok(styles(g)[0].length===1);controller.stop();ok(styles(g)[0].length===0);
 }
 for(const library of ['H5P.DragTextPapiJo 1.3','H5P.DragText 1.9']){
 const p={content_id:'10',embed:'div',library},g=fixture([p],{noStart:true});prepare(g);
 const gate={version:1,page:'/lesson/',endpoint:g.manifest.endpoint,home:'https://fixture.test/',content_id:'10',nonce:'123456abcd',player:p};
 const controller=anon.create(g.win,g.manifest,gate,{request:()=>({theme:'site_default',density:'original'}),mount:()=>true,applied:()=>{},accept:()=>{},fail:()=>{},stop:()=>{}});
 controller.start();await answer(g,true,true);ok(styles(g)[0].length===0);controller.stop();
}
 const bad=appearance(false);bad.dragtext_dark_idle=true;ok(auth.validate({version:1,request_id:'a'.repeat(32),refresh:{max_age_seconds:30,reuse:false},appearance:bad},'a'.repeat(32),0)===null);
 const invalidRequest={id:'a'.repeat(32)},pub=body(invalidRequest,true,true);pub.appearance.dragtext_dark_idle='true';
 ok(anon.validatePublic(pub,invalidRequest.id,0,{theme:'site_default',density:'original'})===null);
 console.log(`DragText Dark: ${checks} focused assertions passed.`);
}
run().catch(e=>{console.error(e);process.exitCode=1;});
