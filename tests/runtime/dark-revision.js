/* D1B transport checks using the real PHP-resolved corrected palette. */
'use strict';
const assert = require('node:assert/strict');
const { execFileSync } = require('node:child_process');
const authenticated = require('../../assets/js/theme-controller.js');
const anonymous = require('../../assets/js/anonymous-controller.js');
const data = JSON.parse(execFileSync(process.env.PHP_BINARY || 'php', ['tests/domain/dark-revision.php', '--json'], { encoding: 'utf8' }));
const id = 'a'.repeat(32);
const appearance = { admission: { permitted: true, reason: null }, theme: { source: 'global', kind: 'builtin', id: 'dark', version: 'appearance-manager-dark-1' }, color_declarations: data.css, density: { selection: 'original', preserve_native: true } };
const base = { version: 1, request_id: id, refresh: { max_age_seconds: 30, reuse: false }, appearance };
const anon = { ...base, audience: 'anonymous', reload_required: false, reason: null, selection: { theme: 'builtin:dark', density: 'original', theme_fallback: false } };
let checks = 0;
for (const version of ['appearance-manager-dark-1', 'moodle-478fed30d2a4']) {
 appearance.theme.version = version;
 assert.ok(authenticated.validate(base, id, 0)); checks++;
 assert.ok(anonymous.validate(anon, id, 0)); checks++;
}
appearance.theme.version = 'appearance-manager-dark-1'; appearance.theme.id = 'mint';
assert.equal(authenticated.validate(base, id, 0), null); checks++;
assert.equal(anonymous.validate(anon, id, 0), null); checks++;
appearance.theme = { source: 'global', kind: 'effective', id: null, version: null };
const pub = { ...anon, catalog: { themes: [{value:'site_default',label:'Site default'},{value:'builtin:dark',label:'Dark'}], densities:['original','small','medium','large'] }, fallback_reason: null };
assert.ok(anonymous.validatePublic(pub, id, 0, {theme:'builtin:dark',density:'original'})); checks++;
console.log(`Dark revision: ${data.checks} PHP assertions and ${checks} runtime assertions passed.`);
