<?php
/*
Template Name: Tail Spend Saving Calculator
Description: Custom page template for Tail Spend Saving Calculator
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Merlin ANA Calculator — Strict Test Simulator</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600;700&family=DM+Sans:wght@400;500;600;700&display=swap');
:root {
  --bg: #0c1220; --surface: #131c2e; --card: #1a2540; --border: #243354;
  --text: #e2e8f0; --muted: #6b7fa3; --accent: #02c39a; --warn: #f0b429;
  --fail: #e27d60; --pass: #02c39a; --skip: #7b8fa8;
}
* { margin:0; padding:0; box-sizing:border-box; }
body { background:var(--bg); color:var(--text); font-family:'DM Sans',sans-serif; overflow-x:hidden; }
.sim-header { padding:140px 50px 50px 50px; border-bottom:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; }
.sim-header h1 { font-size:22px; font-weight:700; letter-spacing:-0.5px; }
.sim-header h1 span { color:#003da5 }
.sim-header .meta { font-family:'JetBrains Mono',monospace; font-size:11px; color:var(--muted); }
.sim-upload { padding:60px 32px; text-align:center; }
.sim-upload-box { max-width:560px; margin:0 auto; border:2px dashed var(--border); border-radius:16px; padding:48px 32px; cursor:pointer; transition:all .2s; position:relative; }
.sim-upload-box:hover { border-color:var(--accent); background:rgba(2,195,154,.03); }
.sim-upload-box.dragover { border-color:var(--accent); background:rgba(2,195,154,.06); }
.sim-upload-box .icon { font-size:48px; margin-bottom:16px; }
.sim-upload-box h2 { font-size:18px; font-weight:700; margin-bottom:8px; }
.sim-upload-box p { font-size:13px; color:var(--muted); line-height:1.6; }
.sim-upload-box input[type=file] { position:absolute; inset:0; opacity:0; cursor:pointer; }
.sim-file-info { margin-top:20px; font-family:'JetBrains Mono',monospace; font-size:12px; color:var(--accent); line-height:1.8; }
.sim-controls { padding:16px 32px; display:flex; gap:12px; flex-wrap:wrap; align-items:center; border-bottom:1px solid var(--border); }
.sim-btn { font-family:'DM Sans',sans-serif; font-size:13px; font-weight:600; padding:8px 20px; border:none; border-radius:6px; cursor:pointer; transition:all .15s; }
.sim-btn--primary { background:var(--accent); color:#0a1628; }
.sim-btn--primary:hover { filter:brightness(1.15); }
.sim-btn--secondary { background:var(--card); color:var(--text); border:1px solid var(--border); }
.sim-btn--secondary:hover { border-color:var(--accent); }
.sim-btn--reset { background:var(--fail); color:#fff; }
.sim-scoreboard { display:flex; gap:16px; margin-left:auto; }
.sim-score { font-family:'JetBrains Mono',monospace; font-size:13px; padding:6px 14px; border-radius:6px; }
.sim-score--pass { background:rgba(2,195,154,.12); color:var(--pass); }
.sim-score--fail { background:rgba(226,125,96,.12); color:var(--fail); }
.sim-score--skip { background:rgba(123,143,168,.12); color:var(--skip); }
.sim-body { padding:24px 32px; max-height:calc(100vh - 150px); overflow-y:auto; }
.sim-section { margin-bottom:28px; }
.sim-section-title { font-size:14px; font-weight:700; color:var(--accent); text-transform:uppercase; letter-spacing:1px; margin-bottom:12px; display:flex; align-items:center; gap:8px; }
.sim-section-title .count { font-family:'JetBrains Mono',monospace; font-size:11px; color:var(--muted); font-weight:400; }
.sim-grid { display:grid; grid-template-columns:repeat(auto-fill, minmax(420px, 1fr)); gap:10px; }
.sim-test { background:var(--card); border:1px solid var(--border); border-radius:8px; padding:12px 14px; font-size:12px; display:flex; gap:10px; }
.sim-test--pass { border-left:3px solid var(--pass); }
.sim-test--fail { border-left:3px solid var(--fail); background:rgba(226,125,96,.04); }
.sim-test .badge { font-size:16px; flex-shrink:0; width:24px; text-align:center; }
.sim-test .body { flex:1; min-width:0; }
.sim-test .name { font-weight:600; color:var(--text); margin-bottom:3px; }
.sim-test .detail { font-family:'JetBrains Mono',monospace; font-size:10.5px; color:var(--muted); line-height:1.5; word-break:break-all; }
.sim-matrix { width:100%; border-collapse:collapse; font-size:11px; font-family:'JetBrains Mono',monospace; }
.sim-matrix th { text-align:left; padding:6px 8px; color:var(--accent); font-weight:600; border-bottom:1px solid var(--border); position:sticky; top:0; background:var(--bg); }
.sim-matrix td { padding:5px 8px; border-bottom:1px solid rgba(255,255,255,.03); color:var(--text); }
.sim-matrix tr:hover td { background:rgba(2,195,154,.04); }
.sim-matrix .num { text-align:right; }
.sim-matrix .ind { color:var(--muted); max-width:140px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
.sim-hidden { display:none; }
.sim-patch-note { font-size:11px; color:var(--warn); font-family:'JetBrains Mono',monospace; }
.sim-mode { display:inline-block; background:#ffd986; color:#fff; font-size:10px; font-weight:700; padding:2px 8px; border-radius:4px; letter-spacing:0.5px; margin-left:12px; }
.sim-fail-report { background:rgba(226,125,96,.06); border:1px solid var(--fail); border-radius:12px; padding:20px 24px; margin-bottom:28px; }
.sim-fail-report h2 { font-size:16px; font-weight:700; color:var(--fail); margin-bottom:16px; }
.sim-fail-item { background:var(--card); border:1px solid var(--border); border-left:4px solid var(--fail); border-radius:8px; padding:14px 16px; margin-bottom:10px; }
.sim-fail-item:last-child { margin-bottom:0; }
.sim-fail-item .fail-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; }
.sim-fail-item .fail-name { font-size:13px; font-weight:700; color:var(--text); }
.sim-fail-item .fail-section { font-family:'JetBrains Mono',monospace; font-size:10px; color:var(--muted); background:rgba(255,255,255,.05); padding:2px 8px; border-radius:4px; text-transform:uppercase; }
.sim-fail-item .fail-detail { font-family:'JetBrains Mono',monospace; font-size:11.5px; color:var(--fail); line-height:1.6; margin-top:4px; }
.sim-fail-item .fail-explain { font-size:12px; color:var(--muted); line-height:1.6; margin-top:8px; padding-top:8px; border-top:1px solid rgba(255,255,255,.05); }
.sim-fail-summary { display:flex; gap:16px; flex-wrap:wrap; margin-bottom:16px; }
.sim-fail-summary .chip { font-family:'JetBrains Mono',monospace; font-size:11px; padding:4px 10px; border-radius:6px; background:rgba(226,125,96,.1); color:var(--fail); }
@media (max-width: 768px) {
.sim-header {
    padding: 80px 20px 20px 20px;
    border-bottom: 1px solid var(--border);
    display: flex;
    justify-content: space-between;
    align-items: center !important;
    flex-wrap: wrap;
    gap: 8px;
    text-align: center;
}}

</style>
</head>
<body>
<div class="sim-header">
  <h1>Merlin ANA <span>Test Simulator</span> <span class="sim-mode">STRICT MODE</span></h1>
  <div class="meta" id="sim-meta">No file loaded · Tests against latest spec (all 12 issues)</div>
</div>
<div id="phase-upload" class="sim-upload">
  <div class="sim-upload-box" id="upload-box">
    <input type="file" id="file-input" accept=".html,.htm">
    <div class="icon">📂</div>
    <h2>Upload Calculator File</h2>
    <p>Drop <strong>any version</strong> of the Merlin ANA Calculator .html file here.<br>
    <strong>Strict mode:</strong> Every test runs against the latest spec. Missing features = FAIL, not skip.</p>
  </div>
  <div class="sim-file-info" id="file-info"></div>
</div>
<div id="phase-test" class="sim-hidden">
  <div class="sim-controls">
    <button class="sim-btn sim-btn--primary" onclick="runAll()">▶ Run All Tests</button>
    <button class="sim-btn sim-btn--secondary" onclick="showFailures()" id="btn-failures" style="display:none">🔴 Failure Report</button>
    <button class="sim-btn sim-btn--secondary" onclick="runSection('features')">Feature Audit</button>
    <button class="sim-btn sim-btn--secondary" onclick="runSection('accuracy')">Accuracy</button>
    <button class="sim-btn sim-btn--secondary" onclick="runSection('edge')">Edge Cases</button>
    <button class="sim-btn sim-btn--secondary" onclick="runSection('matrix')">22×3 Matrix</button>
    <button class="sim-btn sim-btn--reset" onclick="resetFile()">✕ Load Different File</button>
    <div class="sim-scoreboard">
      <div class="sim-score sim-score--pass" id="score-pass">✓ 0</div>
      <div class="sim-score sim-score--fail" id="score-fail">✗ 0</div>
    </div>
  </div>
  <div class="sim-body" id="sim-body">
    <div style="text-align:center;padding:60px;color:var(--muted);">Click <strong>Run All Tests</strong> to begin</div>
  </div>
</div>
<div id="merlin-ana-calculator" style="display:none;"></div>
<script>
(function() {
  'use strict';
  var loadedFileName = '', calcScriptEl = null, patchApplied = false, rawJS = '';

  // ── UPLOAD ──
  var uploadBox = document.getElementById('upload-box');
  var fileInput = document.getElementById('file-input');
  var fileInfo = document.getElementById('file-info');
  uploadBox.addEventListener('dragover', function(e) { e.preventDefault(); uploadBox.classList.add('dragover'); });
  uploadBox.addEventListener('dragleave', function() { uploadBox.classList.remove('dragover'); });
  uploadBox.addEventListener('drop', function(e) { e.preventDefault(); uploadBox.classList.remove('dragover'); if (e.dataTransfer.files.length) handleFile(e.dataTransfer.files[0]); });
  fileInput.addEventListener('change', function() { if (fileInput.files.length) handleFile(fileInput.files[0]); });

  function handleFile(file) {
    if (!file.name.match(/\.html?$/i)) { fileInfo.textContent = '❌ Please upload an .html file'; fileInfo.style.color='var(--fail)'; return; }
    loadedFileName = file.name;
    fileInfo.textContent = '⏳ Loading...'; fileInfo.style.color='var(--warn)';
    var reader = new FileReader();
    reader.onload = function(e) { injectCalculator(e.target.result, file.name, file.size); };
    reader.readAsText(file);
  }

  // ── PATCH: inject setState/getResults if missing ──
  function patchJS(js) {
    patchApplied = false;
    if (js.indexOf('setState') !== -1 && js.indexOf('getResults') !== -1) return js;

    // Strategy 1: Replace minimal API
    var pat1 = /window\.MerlinANACalculator\s*=\s*\{\s*init\s*:\s*init\s*,\s*version\s*:\s*VERSION\s*\}\s*;/;
    if (pat1.test(js)) {
      js = js.replace(pat1,
        'window.MerlinANACalculator = { init:init, version:VERSION,\n' +
        '  setState:function(s){Object.keys(s).forEach(function(k){state[k]=s[k];});try{render();}catch(e){}},\n' +
        '  getResults:function(){return calculate(state);}\n};');
      patchApplied = true; return js;
    }
    // Strategy 2: Append to existing API object
    var pat2 = /window\.MerlinANACalculator\s*=\s*\{[^}]*\}\s*;/;
    var m = js.match(pat2);
    if (m) {
      var patched = m[0].replace(/\}\s*;$/, ',\n  setState:function(s){Object.keys(s).forEach(function(k){state[k]=s[k];});try{render();}catch(e){}},\n  getResults:function(){return calculate(state);}\n};');
      js = js.replace(m[0], patched);
      patchApplied = true; return js;
    }
    // Strategy 3: Inject before IIFE close
    var idx = js.lastIndexOf('})();');
    if (idx !== -1) {
      js = js.substring(0, idx) +
        '\nwindow.MerlinANACalculator={init:init,version:typeof VERSION!=="undefined"?VERSION:"?",\n' +
        '  setState:function(s){Object.keys(s).forEach(function(k){state[k]=s[k];});try{render();}catch(e){}},\n' +
        '  getResults:function(){return calculate(state);}\n};\n' + js.substring(idx);
      patchApplied = true; return js;
    }
    return js;
  }

  function injectCalculator(html, name, size) {
    var match = html.match(/<script>([\s\S]*?)<\/script>/);
    if (!match) { fileInfo.textContent='❌ No <script> block found'; fileInfo.style.color='var(--fail)'; return; }
    rawJS = match[1];
    var js = patchJS(rawJS);
    if (calcScriptEl) { calcScriptEl.remove(); calcScriptEl = null; }
    document.getElementById('merlin-ana-calculator').innerHTML = '';
    window.MerlinANACalculator = undefined;
    try { calcScriptEl = document.createElement('script'); calcScriptEl.textContent = js; document.body.appendChild(calcScriptEl); }
    catch(err) { fileInfo.textContent='❌ Script failed: '+err.message; fileInfo.style.color='var(--fail)'; return; }
    if (!window.MerlinANACalculator || !window.MerlinANACalculator.setState || !window.MerlinANACalculator.getResults) {
      fileInfo.textContent='❌ Could not establish API — file may not be a Merlin ANA calculator'; fileInfo.style.color='var(--fail)'; return;
    }
    // Verify API works
    try { window.MerlinANACalculator.setState({totalSpend:100}); var t=window.MerlinANACalculator.getResults(); if(!t||t.tailSpend===undefined) throw new Error('bad'); }
    catch(err) { fileInfo.textContent='❌ API test failed: '+err.message; fileInfo.style.color='var(--fail)'; return; }

    var ver = window.MerlinANACalculator.version || '?';
    var infoHTML = '✅ <strong>'+name+'</strong> loaded · v'+ver+' · '+(size/1024).toFixed(1)+' KB';
    if (patchApplied) infoHTML += '<br><span class="sim-patch-note">⚙ API patched for testing (setState/getResults injected)</span>';
    infoHTML += '<br>Mode: <strong style="color:var(--fail)">STRICT</strong> — all tests run against latest spec. Missing features = FAIL.';
    fileInfo.innerHTML = infoHTML; fileInfo.style.color='var(--accent)';
    document.getElementById('sim-meta').textContent = name+' · v'+ver+(patchApplied?' (patched)':'')+' · STRICT';
    document.getElementById('phase-upload').classList.add('sim-hidden');
    document.getElementById('phase-test').classList.remove('sim-hidden');
  }

  window.resetFile = function() {
    if (calcScriptEl) { calcScriptEl.remove(); calcScriptEl=null; }
    document.getElementById('merlin-ana-calculator').innerHTML='';
    window.MerlinANACalculator=undefined; loadedFileName=''; rawJS=''; fileInput.value=''; fileInfo.textContent=''; patchApplied=false;
    document.getElementById('sim-meta').textContent='No file loaded';
    document.getElementById('phase-upload').classList.remove('sim-hidden');
    document.getElementById('phase-test').classList.add('sim-hidden');
    resetResults();
  };

  // ── TEST FRAMEWORK ──
  var results = {pass:0,fail:0,tests:[]}, matrixData = [];
  function assert(name, section, fn) {
    try { var r=fn(); if(r.pass){results.pass++;results.tests.push({name:name,section:section,status:'pass',detail:r.detail||''});}
    else{results.fail++;results.tests.push({name:name,section:section,status:'fail',detail:r.detail||'Failed'});} }
    catch(e){results.fail++;results.tests.push({name:name,section:section,status:'fail',detail:'EXCEPTION: '+e.message});}
  }
  function near(a,b,tol){return Math.abs(a-b)<=(tol||0.01);}
  function nearPct(a,b,pct){if(b===0)return a===0;return Math.abs(a-b)/Math.abs(b)<=(pct||0.01);}
  function fmt$(v){return '$'+Math.round(v).toLocaleString();}
  function fmtPct(v){return v.toFixed(3)+'%';}
  function getCalc(ov) {
    var b={totalSpend:500,industry:'manufacturing',scenario:'mid',geography:'us',currentSavingsRate:2,
      laborRealization:'attrition',dpoOverride:null,cocOverride:null,
      categories:{marketing:10,facilities:26,office:8,packaging:18,tempLabor:18,it:8,other:12}};
    if(ov)Object.keys(ov).forEach(function(k){b[k]=ov[k];});
    window.MerlinANACalculator.setState(b);
    return window.MerlinANACalculator.getResults();
  }

  // ═══════════════════════════════════════════════════════════
  // SECTION 0: FEATURE PRESENCE AUDIT
  // Tests whether the file has all required features from Issues #1–12
  // ═══════════════════════════════════════════════════════════
  function runFeatures() {
    assert('#1 netAISavings removed','features',function(){
      return {pass: rawJS.indexOf('netAISavings:')  === -1, detail: rawJS.indexOf('netAISavings:') !== -1 ? 'FOUND netAISavings: in return object — still has legacy variable' : 'Removed ✓'};
    });
    assert('#2 No "$2,000 flat" in comments','features',function(){
      return {pass: rawJS.indexOf('2,000 flat') === -1 && rawJS.indexOf('2000 flat') === -1, detail: rawJS.indexOf('2,000 flat') !== -1 ? 'FOUND stale "$2,000 flat" comment' : 'Clean ✓'};
    });
    assert('#2 Version string says v3.1 (not v3.0)','features',function(){
      return {pass: rawJS.indexOf('Widget v3.0') === -1, detail: rawJS.indexOf('Widget v3.0') !== -1 ? 'FOUND "Widget v3.0" — should be v3.1' : 'Clean ✓'};
    });
    assert('#3 grossAISavings removed from return','features',function(){
      return {pass: rawJS.indexOf('grossAISavings:') === -1, detail: rawJS.indexOf('grossAISavings:') !== -1 ? 'FOUND grossAISavings: in return — legacy variable still present' : 'Removed ✓'};
    });
    assert('#3 No old global formula in UI strings','features',function(){
      return {pass: rawJS.indexOf('Addressable Spend × AI Gross Rate × Supplier Acceptance Rate') === -1, detail: rawJS.indexOf('Addressable Spend') !== -1 ? 'FOUND old formula text in UI' : 'Clean ✓'};
    });
    assert('#5 P&L haircut exists (grossToPLHaircut)','features',function(){
      return {pass: rawJS.indexOf('grossToPLHaircut') !== -1, detail: rawJS.indexOf('grossToPLHaircut') === -1 ? 'MISSING — P&L haircut not implemented' : 'Present ✓'};
    });
    assert('#5 Haircut values 50/35/20','features',function(){
      return {pass: rawJS.indexOf('grossToPLHaircut: 0.50') !== -1 && rawJS.indexOf('grossToPLHaircut: 0.35') !== -1 && rawJS.indexOf('grossToPLHaircut: 0.20') !== -1,
        detail: 'Checking 0.50/0.35/0.20 in scenarioParams'};
    });
    assert('#5 Benchmark chart has section headings','features',function(){
      return {pass: rawJS.indexOf('Industry Benchmarks (Research-Based)') !== -1, detail: rawJS.indexOf('Industry Benchmarks') === -1 ? 'MISSING — benchmark not restructured into sections' : 'Present ✓'};
    });
    assert('#6 Pillar cards have value-type tags','features',function(){
      var has = rawJS.indexOf('· P&L') !== -1 && rawJS.indexOf('· Productivity') !== -1 && rawJS.indexOf('· Cash Flow') !== -1;
      return {pass: has, detail: !has ? 'MISSING — pillar cards lack P&L/Productivity/Cash Flow tags' : 'Present ✓'};
    });
    assert('#6 Primary card has P&L breakdown','features',function(){
      return {pass: rawJS.indexOf('P&L impact:') !== -1, detail: rawJS.indexOf('P&L impact:') === -1 ? 'MISSING — primary card lacks component breakdown' : 'Present ✓'};
    });
    assert('#7 Labor realization selector exists','features',function(){
      return {pass: rawJS.indexOf('laborRealizationOptions') !== -1 && rawJS.indexOf('laborRealization') !== -1,
        detail: rawJS.indexOf('laborRealizationOptions') === -1 ? 'MISSING — no labor realization feature' : 'Present ✓'};
    });
    assert('#7 Default realization is attrition (60%)','features',function(){
      return {pass: rawJS.indexOf("laborRealization: 'attrition'") !== -1, detail: rawJS.indexOf("'attrition'") === -1 ? 'MISSING — default not set to attrition' : 'Present ✓'};
    });
    assert('#8 DPO override exists','features',function(){
      return {pass: rawJS.indexOf('dpoOverride') !== -1, detail: rawJS.indexOf('dpoOverride') === -1 ? 'MISSING — no DPO override control' : 'Present ✓'};
    });
    assert('#8 CoC override exists','features',function(){
      return {pass: rawJS.indexOf('cocOverride') !== -1, detail: rawJS.indexOf('cocOverride') === -1 ? 'MISSING — no CoC override control' : 'Present ✓'};
    });
    assert('#8 "supplementary" removed','features',function(){
      // Only fail if it's in a UI string, not a comment
      var inString = rawJS.match(/'[^']*supplementary[^']*'/);
      return {pass: !inString, detail: inString ? 'FOUND "supplementary" in UI string — should say "Balance-sheet benefit"' : 'Clean ✓'};
    });
    assert('#9 approx() formatter exists','features',function(){
      return {pass: rawJS.indexOf('function approx') !== -1, detail: rawJS.indexOf('function approx') === -1 ? 'MISSING — category values show false precision' : 'Present ✓'};
    });
    assert('#9 Confidence disclaimer promoted','features',function(){
      return {pass: rawJS.indexOf('benchmark-based estimates') !== -1 && rawJS.indexOf('Low–Medium confidence') !== -1,
        detail: 'Checking for promoted disclaimer with confidence level'};
    });
    assert('#10 No "Set 1 B" / "Set 2 B" in UI strings','features',function(){
      // Check string literals only (between quotes), not comments
      var uiLeak = rawJS.match(/'[^'\n]*Set [12] B[^'\n]*'/);
      return {pass: !uiLeak, detail: uiLeak ? 'FOUND internal ref in UI: '+uiLeak[0].substring(0,60) : 'Clean ✓'};
    });
    assert('#10 No "Guide v4.0 aligned" in UI','features',function(){
      return {pass: rawJS.indexOf('Guide v4.0 aligned') === -1, detail: rawJS.indexOf('Guide v4.0 aligned') !== -1 ? 'FOUND — should be "Methodology v4.0" or removed' : 'Clean ✓'};
    });
    assert('#11 Input validation on Calculate','features',function(){
      return {pass: rawJS.indexOf('totalSpend <= 0') !== -1 || rawJS.indexOf('totalSpend < 1') !== -1,
        detail: rawJS.indexOf('totalSpend <= 0') === -1 ? 'MISSING — no input validation before calculation' : 'Present ✓'};
    });
    assert('#11 Copy/export capability','features',function(){
      return {pass: rawJS.indexOf('copySummary') !== -1 || rawJS.indexOf('clipboard') !== -1,
        detail: rawJS.indexOf('copySummary') === -1 ? 'MISSING — no export/copy functionality' : 'Present ✓'};
    });
    assert('#11 Error boundary (safeRender)','features',function(){
      return {pass: rawJS.indexOf('safeRender') !== -1 || rawJS.indexOf('try') !== -1 && rawJS.indexOf('render()') !== -1,
        detail: rawJS.indexOf('safeRender') === -1 ? 'MISSING — no error boundary wrapping render' : 'Present ✓'};
    });
    assert('#11 Expanded API (setState+getResults native)','features',function(){
      return {pass: !patchApplied, detail: patchApplied ? 'FAIL — API was patched by simulator; file lacks native setState/getResults' : 'Native API ✓'};
    });
    assert('#11 Accessibility (aria attributes)','features',function(){
      return {pass: rawJS.indexOf('aria-') !== -1, detail: rawJS.indexOf('aria-') === -1 ? 'MISSING — zero accessibility attributes' : 'Present ✓'};
    });
    assert('#12 No "Walmart/Pactum validated"','features',function(){
      return {pass: rawJS.indexOf('Walmart/Pactum validated') === -1, detail: rawJS.indexOf('Walmart/Pactum validated') !== -1 ? 'FOUND — overclaims validation' : 'Clean ✓'};
    });
    assert('#12 No "Substantially aligned"','features',function(){
      return {pass: rawJS.indexOf('Substantially aligned') === -1, detail: rawJS.indexOf('Substantially aligned') !== -1 ? 'FOUND — stale alignment claim' : 'Clean ✓'};
    });
    assert('#12 No "Phase 2 items pending"','features',function(){
      return {pass: rawJS.indexOf('Phase 2 items pending') === -1, detail: rawJS.indexOf('Phase 2 items pending') !== -1 ? 'FOUND — stale pending claim' : 'Clean ✓'};
    });
    assert('#12 No "Guide v4.0" in UI strings','features',function(){
      // OK in comments and MODEL_VERSION constant, not in user-visible strings
      var uiHit = rawJS.match(/'[^'\n]*Guide v4\.0[^'\n]*'/);
      return {pass: !uiHit, detail: uiHit ? 'FOUND in UI string: '+uiHit[0].substring(0,60) : 'Clean ✓ (only in comments/constants)'};
    });
    assert('Category normalization (catNorm)','features',function(){
      return {pass: rawJS.indexOf('catNorm') !== -1, detail: rawJS.indexOf('catNorm') === -1 ? 'MISSING — categories not normalized to 100%' : 'Present ✓'};
    });
    assert('Complexity multiplier in calculate()','features',function(){
      return {pass: rawJS.indexOf('addressability / preset.complexityMultiplier') !== -1 || rawJS.indexOf('addressability/preset.complexityMultiplier') !== -1,
        detail: 'Checking complexity applied to addressable'};
    });
    assert('Per-category AI (totalCatAI)','features',function(){
      return {pass: rawJS.indexOf('totalCatAI') !== -1, detail: rawJS.indexOf('totalCatAI') === -1 ? 'MISSING — still using old global AI path' : 'Present ✓'};
    });
    assert('WC base = tailSpend (not addressable)','features',function(){
      var correct = rawJS.indexOf('tailSpend * (') !== -1 && (rawJS.indexOf('dpoExtensionDays') !== -1 || rawJS.indexOf('wcDpo') !== -1);
      return {pass: correct, detail: 'Checking WC formula uses tailSpend as base'};
    });
  }

  // ═══════════════════════════════════════════════════════════
  // ACCURACY — strict against latest spec
  // ═══════════════════════════════════════════════════════════
  function runAccuracy() {
    var r=getCalc({}), eT=500e6*0.16, eA=eT*0.75/1.10;
    assert('Tail spend = $500M × 16%','accuracy',function(){return{pass:near(r.tailSpend,eT,1),detail:'Exp: '+fmt$(eT)+' Got: '+fmt$(r.tailSpend)};});
    assert('Addressable = tail × 0.75 / 1.10 (w/ complexity)','accuracy',function(){return{pass:near(r.addressable,eA,1),detail:'Exp: '+fmt$(eA)+' Got: '+fmt$(r.addressable)};});
    assert('Maverick = tail × 18% × 15% × 60%','accuracy',function(){var e=eT*0.18*0.15*0.60;return{pass:near(r.maverickRecovery,e,1),detail:'Exp: '+fmt$(e)+' Got: '+fmt$(r.maverickRecovery)};});
    assert('Tx count = addressable / $2,000','accuracy',function(){var e=Math.round(eA/2000);return{pass:r.txCount===e,detail:'Exp: '+e+' Got: '+r.txCount};});
    assert('FTE = txCount × 1.8 / 2080','accuracy',function(){var e=(Math.round(eA/2000)*1.8)/2080;return{pass:nearPct(r.fteSaved,e,0.001),detail:'Exp: '+e.toFixed(2)+' Got: '+r.fteSaved.toFixed(2)};});
    assert('Labor = FTE × $105K × 60% realization','accuracy',function(){var e=r.fteSaved*105000*0.60;return{pass:nearPct(r.laborSavings,e,0.01),detail:'Exp: '+fmt$(e)+' Got: '+fmt$(r.laborSavings)};});
    assert('WC = tail × (7/365) × 9%','accuracy',function(){var e=eT*(7/365)*0.09;return{pass:near(r.wcBenefit,e,1),detail:'Exp: '+fmt$(e)+' Got: '+fmt$(r.wcBenefit)};});
    assert('Category spend sums to tail','accuracy',function(){var s=r.catResults.reduce(function(a,c){return a+c.spend;},0);return{pass:nearPct(s,eT,0.001),detail:'Sum: '+fmt$(s)+' Tail: '+fmt$(eT)};});
    assert('totalCatAI = Σ(aiUplift)','accuracy',function(){var s=r.catResults.reduce(function(a,c){return a+c.aiUplift;},0);return{pass:near(s,r.totalCatAI,1),detail:'Sum: '+fmt$(s)+' totalCatAI: '+fmt$(r.totalCatAI)};});
    assert('Per-cat AI: facilities','accuracy',function(){
      var f=r.catResults.find(function(c){return c.key==='facilities';});
      if(!f)return{pass:false,detail:'Not found'};
      var e=f.spend*0.60*0.025*0.62*(1-0.35);
      return{pass:nearPct(f.aiUplift,e,0.01),detail:'Exp: '+fmt$(e)+' Got: '+fmt$(f.aiUplift)};
    });
    assert('Y2 AI = 75% of Y1','accuracy',function(){var ratio=r.year.y2.ai/r.year.y1.ai;return{pass:near(ratio,0.75,0.001),detail:(ratio*100).toFixed(1)+'%'};});
    assert('Y3 AI = 60% of Y1','accuracy',function(){var ratio=r.year.y3.ai/r.year.y1.ai;return{pass:near(ratio,0.60,0.001),detail:(ratio*100).toFixed(1)+'%'};});
    assert('Labor no erosion','accuracy',function(){return{pass:r.year.y2.labor===r.year.y1.labor,detail:'Y1: '+fmt$(r.year.y1.labor)+' Y2: '+fmt$(r.year.y2.labor)};});
    assert('WC no erosion','accuracy',function(){return{pass:r.year.y3.wc===r.year.y1.wc,detail:'Y1: '+fmt$(r.year.y1.wc)+' Y3: '+fmt$(r.year.y3.wc)};});
    assert('Total = AI+Mav+Labor+WC','accuracy',function(){var y=r.year.y1,s=y.ai+y.maverick+y.labor+y.wc;return{pass:near(s,r.total(y),1),detail:'Sum: '+fmt$(s)+' Total: '+fmt$(r.total(y))};});
    assert('P&L haircut = 35% (moderate)','accuracy',function(){return{pass:r.sp&&near(r.sp.grossToPLHaircut,0.35,0.001),detail:r.sp?(r.sp.grossToPLHaircut*100)+'%':'sp missing'};});
    assert('effRate = totalCatAI/tail×100','accuracy',function(){var e=r.totalCatAI/r.tailSpend*100;return{pass:near(r.effRate,e,0.01),detail:'Exp: '+fmtPct(e)+' Got: '+fmtPct(r.effRate)};});
    assert('Conservative accept=45%','accuracy',function(){var r2=getCalc({scenario:'low'});return{pass:near(r2.sp.acceptanceRate,0.45,0.001),detail:(r2.sp.acceptanceRate*100)+'%'};});
    assert('Optimistic accept=72%','accuracy',function(){var r2=getCalc({scenario:'high'});return{pass:near(r2.sp.acceptanceRate,0.72,0.001),detail:(r2.sp.acceptanceRate*100)+'%'};});
    assert('Conservative haircut=50%','accuracy',function(){var r2=getCalc({scenario:'low'});return{pass:r2.sp&&near(r2.sp.grossToPLHaircut,0.50,0.001),detail:r2.sp?(r2.sp.grossToPLHaircut*100)+'%':'missing'};});
    assert('Optimistic haircut=20%','accuracy',function(){var r2=getCalc({scenario:'high'});return{pass:r2.sp&&near(r2.sp.grossToPLHaircut,0.20,0.001),detail:r2.sp?(r2.sp.grossToPLHaircut*100)+'%':'missing'};});

    // ── GAP 1: Labor realization math numerically verified ──
    assert('Labor attrition: savings = capacity × 0.60','accuracy',function(){
      var r2=getCalc({laborRealization:'attrition'});
      var expected=r2.laborCapacityFull*0.60;
      return{pass:near(r2.laborSavings,expected,1),detail:'Got '+fmt$(r2.laborSavings)+' Exp '+fmt$(expected)};
    });
    assert('Labor full: savings = capacity × 1.00','accuracy',function(){
      var r2=getCalc({laborRealization:'full'});
      var expected=r2.laborCapacityFull*1.00;
      return{pass:near(r2.laborSavings,expected,1),detail:'Got '+fmt$(r2.laborSavings)+' Exp '+fmt$(expected)};
    });
    assert('Labor redeploy: savings = capacity × 0.25','accuracy',function(){
      var r2=getCalc({laborRealization:'redeploy'});
      var expected=r2.laborCapacityFull*0.25;
      return{pass:near(r2.laborSavings,expected,1),detail:'Got '+fmt$(r2.laborSavings)+' Exp '+fmt$(expected)};
    });
    assert('Changing laborRealization recomputes total','accuracy',function(){
      var rFull=getCalc({laborRealization:'full'});
      var rRedeploy=getCalc({laborRealization:'redeploy'});
      return{pass:rFull.laborSavings > rRedeploy.laborSavings * 3.5,detail:'Full: '+fmt$(rFull.laborSavings)+' Redeploy: '+fmt$(rRedeploy.laborSavings)};
    });

    // ── GAP 2: DPO/CoC override propagation ──
    assert('DPO override=10 changes wcBenefit','accuracy',function(){
      var r0=getCalc({dpoOverride:null});
      var r1=getCalc({dpoOverride:10});
      var expected=r1.tailSpend*(10/365)*r1.wcCoc;
      return{pass:near(r1.wcBenefit,expected,1)&&r1.wcBenefit!==r0.wcBenefit,detail:'dpo=10: '+fmt$(r1.wcBenefit)+' default: '+fmt$(r0.wcBenefit)+' expected: '+fmt$(expected)};
    });
    assert('CoC override=0.12 changes wcBenefit','accuracy',function(){
      var r0=getCalc({cocOverride:null});
      var r1=getCalc({cocOverride:0.12});
      var expected=r1.tailSpend*(r1.wcDpo/365)*0.12;
      return{pass:near(r1.wcBenefit,expected,1)&&r1.wcCoc===0.12,detail:'coc=12%: '+fmt$(r1.wcBenefit)+' default: '+fmt$(r0.wcBenefit)};
    });
    assert('Both DPO+CoC override together','accuracy',function(){
      var r1=getCalc({dpoOverride:5,cocOverride:0.07});
      var expected=r1.tailSpend*(5/365)*0.07;
      return{pass:near(r1.wcBenefit,expected,1),detail:'Got: '+fmt$(r1.wcBenefit)+' Exp: '+fmt$(expected)};
    });

    // ── GAP 3: All 6 geographies FTE cost ──
    var geoExpected={us:105000,uk:99000,europe:70000,india:25000,singapore:80000,other:65000};
    Object.keys(geoExpected).forEach(function(geo){
      assert('Geography '+geo+' FTE=$'+geoExpected[geo],'accuracy',function(){
        var r2=getCalc({geography:geo});
        return{pass:r2.fteCost===geoExpected[geo],detail:'Got: $'+r2.fteCost+' Exp: $'+geoExpected[geo]};
      });
    });
    assert('Geography scales labor proportionally','accuracy',function(){
      var rUS=getCalc({geography:'us'});
      var rIN=getCalc({geography:'india'});
      var ratio=rIN.laborSavings/rUS.laborSavings;
      var expectedRatio=25000/105000;
      return{pass:nearPct(ratio,expectedRatio,0.01),detail:'India/US ratio: '+(ratio*100).toFixed(1)+'% Exp: '+(expectedRatio*100).toFixed(1)+'%'};
    });

    // ── GAP 6: Multi-industry accuracy vectors ──
    // Healthcare + Conservative + $200M
    assert('Healthcare/low/$200M accuracy','accuracy',function(){
      var r2=getCalc({industry:'healthcare',scenario:'low',totalSpend:200});
      var eTail=200e6*0.20; // healthcare low tail=20%
      var eAddr=eTail*0.55/1.30; // addr=55%, complexity=1.30
      return{pass:near(r2.tailSpend,eTail,1)&&near(r2.addressable,eAddr,1),
        detail:'Tail: '+fmt$(r2.tailSpend)+' (exp '+fmt$(eTail)+') Addr: '+fmt$(r2.addressable)+' (exp '+fmt$(eAddr)+')'};
    });
    // Public Sector + Optimistic + $1B
    assert('PublicSector/high/$1B accuracy','accuracy',function(){
      var r2=getCalc({industry:'public_sector',scenario:'high',totalSpend:1000});
      var eTail=1000e6*0.44; // public sector high=44%
      var eAddr=eTail*0.55/1.30;
      return{pass:near(r2.tailSpend,eTail,1)&&near(r2.addressable,eAddr,1),
        detail:'Tail: '+fmt$(r2.tailSpend)+' (exp '+fmt$(eTail)+') Addr: '+fmt$(r2.addressable)+' (exp '+fmt$(eAddr)+')'};
    });
    // Financial Services + Moderate + $300M (WC must be 0)
    assert('FinServ/mid/$300M WC=0 in accuracy','accuracy',function(){
      var r2=getCalc({industry:'financial',scenario:'mid',totalSpend:300});
      return{pass:r2.wcBenefit===0&&r2.tailSpend>0,detail:'WC: '+fmt$(r2.wcBenefit)+' Tail: '+fmt$(r2.tailSpend)};
    });
    // Technology + Moderate + $750M
    assert('Tech/mid/$750M accuracy','accuracy',function(){
      var r2=getCalc({industry:'technology',scenario:'mid',totalSpend:750});
      var eTail=750e6*0.21;
      var eAddr=eTail*0.75/1.20;
      return{pass:near(r2.tailSpend,eTail,1)&&near(r2.addressable,eAddr,1),
        detail:'Tail: '+fmt$(r2.tailSpend)+' (exp '+fmt$(eTail)+') Addr: '+fmt$(r2.addressable)+' (exp '+fmt$(eAddr)+')'};
    });
  }

  // ═══════════════════════════════════════════════════════════
  // EDGE CASES — strict
  // ═══════════════════════════════════════════════════════════
  function runEdge() {
    assert('Zero spend → total=0','edge',function(){var r=getCalc({totalSpend:0}),t=r.total(r.year.y1);return{pass:t===0,detail:'Total: '+fmt$(t)};});
    assert('$1M → non-negative','edge',function(){var r=getCalc({totalSpend:1}),t=r.total(r.year.y1);return{pass:t>=0,detail:fmt$(t)};});
    assert('$50B → no overflow','edge',function(){var r=getCalc({totalSpend:50000}),t=r.total(r.year.y1);return{pass:isFinite(t)&&t>0,detail:fmt$(t)};});
    assert('Financial Services WC=0','edge',function(){var r=getCalc({industry:'financial'});return{pass:r.wcBenefit===0,detail:fmt$(r.wcBenefit)};});
    assert('Insurance WC=0','edge',function(){var r=getCalc({industry:'insurance'});return{pass:r.wcBenefit===0,detail:fmt$(r.wcBenefit)};});
    assert('DPO override=0 → WC=0','edge',function(){var r=getCalc({dpoOverride:0});return{pass:r.wcBenefit===0,detail:fmt$(r.wcBenefit)};});
    assert('CoC override=5%','edge',function(){var r=getCalc({cocOverride:0.05});return{pass:near(r.wcCoc,0.05,0.001),detail:r.wcCoc?(r.wcCoc*100)+'%':'wcCoc missing'};});
    assert('Labor full=100%','edge',function(){var r=getCalc({laborRealization:'full'});return{pass:r.laborRealizationFactor&&near(r.laborRealizationFactor,1.0,0.001),detail:''+(r.laborRealizationFactor||'missing')};});
    assert('Labor redeploy=25%','edge',function(){var r=getCalc({laborRealization:'redeploy'});return{pass:r.laborRealizationFactor&&near(r.laborRealizationFactor,0.25,0.001),detail:''+(r.laborRealizationFactor||'missing')};});
    assert('All cats 0 → AI=0','edge',function(){var r=getCalc({categories:{marketing:0,facilities:0,office:0,packaging:0,tempLabor:0,it:0,other:0}});return{pass:r.totalCatAI===0,detail:fmt$(r.totalCatAI)};});
    assert('Cat 110% normalizes to 100%','edge',function(){var r=getCalc({categories:{marketing:20,facilities:30,office:10,packaging:20,tempLabor:15,it:10,other:5}});var s=r.catResults.reduce(function(a,c){return a+c.spend;},0);return{pass:nearPct(s,r.tailSpend,0.001),detail:'Sum: '+fmt$(s)+' Tail: '+fmt$(r.tailSpend)};});
    assert('India FTE=$25K','edge',function(){var r=getCalc({geography:'india'});return{pass:r.fteCost===25000,detail:'$'+(r.fteCost||'missing')};});
    assert('netAISavings NOT in results','edge',function(){var r=getCalc({});return{pass:r.netAISavings===undefined,detail:r.netAISavings!==undefined?'STILL EXISTS':'Removed ✓'};});
    assert('grossAISavings NOT in results','edge',function(){var r=getCalc({});return{pass:r.grossAISavings===undefined,detail:r.grossAISavings!==undefined?'STILL EXISTS':'Removed ✓'};});
    assert('laborCapacityFull in results','edge',function(){var r=getCalc({});return{pass:r.laborCapacityFull!==undefined&&r.laborCapacityFull>0,detail:r.laborCapacityFull?fmt$(r.laborCapacityFull):'MISSING'};});
    assert('wcDpo + wcCoc in results','edge',function(){var r=getCalc({});return{pass:r.wcDpo!==undefined&&r.wcCoc!==undefined,detail:'wcDpo: '+(r.wcDpo||'missing')+' wcCoc: '+(r.wcCoc||'missing')};});
    assert('fteCost in results','edge',function(){var r=getCalc({});return{pass:r.fteCost!==undefined&&r.fteCost>0,detail:'$'+(r.fteCost||'missing')};});

    // ── GAP 4: Benchmark status bands ──
    assert('bStatus=Top Quartile when effRate high','edge',function(){
      // Use optimistic + high-benchmark industry to get high effRate
      var r2=getCalc({scenario:'high',industry:'chemicals',totalSpend:500});
      var isTop=r2.effRate>=r2.preset.benchmark.high;
      return{pass:(isTop&&r2.bStatus==='Top Quartile')||(!isTop),
        detail:'effRate: '+fmtPct(r2.effRate)+' bench.high: '+r2.preset.benchmark.high+'% bStatus: '+r2.bStatus};
    });
    assert('bStatus=Below Average when effRate very low','edge',function(){
      // Conservative + healthcare (high complexity, low addressability) should produce low effRate
      var r2=getCalc({scenario:'low',industry:'healthcare',totalSpend:500});
      var isBelowLow=r2.effRate<r2.preset.benchmark.low;
      return{pass:isBelowLow?r2.bStatus==='Below Average':true,
        detail:'effRate: '+fmtPct(r2.effRate)+' bench.low: '+r2.preset.benchmark.low+'% bStatus: '+r2.bStatus};
    });
    assert('bStatus uses correct 4-band logic','edge',function(){
      var r2=getCalc({});
      var valid=['Top Quartile','Above Average','Industry Average','Below Average'];
      return{pass:valid.indexOf(r2.bStatus)!==-1,detail:'bStatus: "'+r2.bStatus+'" (must be one of 4 valid values)'};
    });
    assert('bStatus matches effRate vs preset benchmarks','edge',function(){
      var r2=getCalc({});
      var expected=r2.effRate>=r2.preset.benchmark.high?'Top Quartile':r2.effRate>=r2.preset.benchmark.mid?'Above Average':r2.effRate>=r2.preset.benchmark.low?'Industry Average':'Below Average';
      return{pass:r2.bStatus===expected,detail:'effRate: '+fmtPct(r2.effRate)+' Expected: '+expected+' Got: '+r2.bStatus};
    });

    // ── GAP 5: Production API functional tests ──
    assert('API setState() does not throw','edge',function(){
      try{window.MerlinANACalculator.setState({totalSpend:250});return{pass:true,detail:'setState OK'};}
      catch(e){return{pass:false,detail:'THREW: '+e.message};}
    });
    assert('API getResults() returns valid object','edge',function(){
      try{
        var r2=window.MerlinANACalculator.getResults();
        var hasKeys=r2&&r2.tailSpend!==undefined&&r2.year!==undefined&&r2.total!==undefined;
        return{pass:hasKeys,detail:hasKeys?'Valid result object':'Missing expected keys'};
      }catch(e){return{pass:false,detail:'THREW: '+e.message};}
    });
    assert('API copySummary exists and callable','edge',function(){
      if(!window.MerlinANACalculator.copySummary)return{pass:false,detail:'copySummary not on API'};
      try{var result=window.MerlinANACalculator.copySummary();return{pass:true,detail:'copySummary returned: '+(typeof result)};}
      catch(e){return{pass:false,detail:'THREW: '+e.message};}
    });
    assert('API version is a string','edge',function(){
      var v=window.MerlinANACalculator.version;
      return{pass:typeof v==='string'&&v.length>0,detail:'version: "'+v+'"'};
    });
  }

  // ═══════════════════════════════════════════════════════════
  // MATRIX
  // ═══════════════════════════════════════════════════════════
  function runMatrix() {
    var inds=['agriculture','mining','oil_gas','utilities','construction','manufacturing','automotive','aerospace','chemicals','pharma','consumer_staples','retail','wholesale','transportation','telecom','technology','financial','insurance','real_estate','healthcare','professional','public_sector'];
    var scs=['low','mid','high'];
    inds.forEach(function(ind){scs.forEach(function(sc){
      try{var r=getCalc({industry:ind,scenario:sc,totalSpend:500}),y1=r.year.y1,t=r.total(y1);
        matrixData.push({industry:r.preset.name,scenario:r.sp.label,tailSpend:r.tailSpend,addressable:r.addressable,ai:y1.ai,maverick:y1.maverick,labor:y1.labor,wc:y1.wc,total:t,effRate:r.effRate||0,bStatus:r.bStatus||'N/A',wcApplicable:r.preset.wcApplicable});
        assert(ind+'/'+sc+' total≥0','matrix',function(){return{pass:t>=0&&isFinite(t),detail:fmt$(t)};});
        assert(ind+'/'+sc+' AI≥0','matrix',function(){return{pass:y1.ai>=0,detail:fmt$(y1.ai)};});
        assert(ind+'/'+sc+' WC gate','matrix',function(){if(!r.preset.wcApplicable)return{pass:y1.wc===0,detail:'Excluded'};return{pass:y1.wc>0,detail:fmt$(y1.wc)};});
      }catch(e){assert(ind+'/'+sc+' CRASH','matrix',function(){return{pass:false,detail:'EXCEPTION: '+e.message};});}
    });});
  }

  // ═══════════════════════════════════════════════════════════
  // RENDERING
  // ═══════════════════════════════════════════════════════════
  // ── Issue explanations for failure report ──
  var issueExplain = {
    '#1': 'netAISavings is a legacy variable from the old global AI formula. It was replaced by totalCatAI during the refactor to per-category AI logic. If it still exists in the return object, it can cause a ReferenceError at runtime.',
    '#2': 'Header comments claim "$2,000 flat all scenarios" but code uses scenario-based values ($2,500/$2,000/$1,500). The version docblock may also say v3.0 when the actual version is v3.1.',
    '#3': 'grossAISavings was the old global formula variable. The engine now uses totalCatAI from per-category calculations. The old formula text in UI strings misleads buyers doing back-of-napkin verification.',
    '#5': 'The benchmark chart should separate industry benchmarks (research-based) from calculator output and user-reported baseline. The current savings slider needs a defined denominator. Status tag should scope to AI component only.',
    '#6': 'Pillar cards should have value-type tags (P&L / Productivity / Cash Flow). The primary card should show a mini-breakdown so buyers can see what the total is composed of.',
    '#7': 'Labor value assumes 100% realization by default. Most organizations follow attrition (60%) or redeployment (25%) paths. A selector and default of 60% is needed.',
    '#8': 'Working capital DPO and Cost of Capital are locked to the scenario. Users need independent overrides. The WC card should show the full formula chain and explain "supplementary" clearly.',
    '#9': 'Category-level dollar values show false precision ($27,300 vs ~$27K) from benchmark-derived estimates with Low-Medium confidence. An approx() formatter and promoted disclaimer are needed.',
    '#10': 'Internal references like "Set 2 B(1,2)", "Set 1 Block 2", and "Guide v4.0 aligned" are developer shorthand that confuse buyers and make the tool look like a dev build.',
    '#11': 'Production hardening: input validation, export/copy capability, error boundary, accessibility attributes, expanded API (setState/getResults), and analytics hooks.',
    '#12': '"Walmart/Pactum validated" overclaims external validation. "Substantially aligned...Phase 2 items pending" is stale. These should use sourcing language, not validation language.'
  };

  function getIssueNum(name) {
    var m = name.match(/#(\d+)/);
    return m ? '#' + m[1] : null;
  }

  function renderResults(section) {
    var body=document.getElementById('sim-body'); body.innerHTML='';
    var secs={}; results.tests.forEach(function(t){ if(section&&t.section!==section)return; if(!secs[t.section])secs[t.section]=[]; secs[t.section].push(t); });
    var labels={features:'🔎 Feature Presence Audit (Issues #1–12)',accuracy:'🔬 Calculation Accuracy',edge:'⚡ Edge Cases & Regression',matrix:'🏭 22×3 Industry Matrix'};

    // Show/hide failure report button
    var failBtn = document.getElementById('btn-failures');
    if (results.fail > 0) { failBtn.style.display = ''; failBtn.textContent = '🔴 Failure Report (' + results.fail + ')'; }
    else { failBtn.style.display = 'none'; }

    ['features','accuracy','edge'].forEach(function(sec){
      if(section&&sec!==section)return; if(!secs[sec])return;
      var div=document.createElement('div'); div.className='sim-section';
      var ts=secs[sec],p=ts.filter(function(t){return t.status==='pass';}).length,f=ts.filter(function(t){return t.status==='fail';}).length;
      div.innerHTML='<div class="sim-section-title">'+(labels[sec]||sec)+' <span class="count">'+p+' pass · '+f+' fail / '+ts.length+' total</span></div>';
      var g=document.createElement('div'); g.className='sim-grid';
      ts.forEach(function(t){var b=t.status==='pass'?'✅':'❌';var c=document.createElement('div');c.className='sim-test sim-test--'+t.status;c.innerHTML='<div class="badge">'+b+'</div><div class="body"><div class="name">'+t.name+'</div><div class="detail">'+t.detail+'</div></div>';g.appendChild(c);});
      div.appendChild(g); body.appendChild(div);
    });
    if((!section||section==='matrix')&&matrixData.length>0){
      var div=document.createElement('div');div.className='sim-section';var mt=secs['matrix']||[],mf=mt.filter(function(t){return t.status==='fail';}).length;
      div.innerHTML='<div class="sim-section-title">'+labels.matrix+' <span class="count">'+matrixData.length+' combos · '+mf+' failures</span></div>';
      var tw=document.createElement('div');tw.style.cssText='overflow-x:auto;max-height:500px;overflow-y:auto;border:1px solid var(--border);border-radius:8px;';
      var h='<table class="sim-matrix"><thead><tr><th>Industry</th><th>Scenario</th><th class="num">Tail</th><th class="num">Addr</th><th class="num">AI</th><th class="num">Mav</th><th class="num">Labor</th><th class="num">WC</th><th class="num">Total</th><th class="num">Rate</th><th>Status</th></tr></thead><tbody>';
      matrixData.forEach(function(row){h+='<tr><td class="ind">'+row.industry+'</td><td>'+row.scenario+'</td><td class="num">'+fmt$(row.tailSpend)+'</td><td class="num">'+fmt$(row.addressable)+'</td><td class="num">'+fmt$(row.ai)+'</td><td class="num">'+fmt$(row.maverick)+'</td><td class="num">'+fmt$(row.labor)+'</td><td class="num">'+(row.wcApplicable?fmt$(row.wc):'N/A')+'</td><td class="num" style="font-weight:700;color:var(--accent)">'+fmt$(row.total)+'</td><td class="num">'+fmtPct(row.effRate)+'</td><td>'+row.bStatus+'</td></tr>';});
      h+='</tbody></table>';tw.innerHTML=h;div.appendChild(tw);body.appendChild(div);
    }
    document.getElementById('score-pass').textContent='✓ '+results.pass;
    document.getElementById('score-fail').textContent='✗ '+results.fail;
    document.getElementById('sim-meta').textContent=loadedFileName+' · '+results.tests.length+' tests · '+results.pass+' pass · '+results.fail+' fail · '+new Date().toLocaleTimeString();
  }

  // ═══════════════════════════════════════════════════════════
  // FAILURE REPORT — detailed view of all failures
  // ═══════════════════════════════════════════════════════════
  window.showFailures = function() {
    var body = document.getElementById('sim-body');
    body.innerHTML = '';

    var failures = results.tests.filter(function(t) { return t.status === 'fail'; });
    if (failures.length === 0) {
      body.innerHTML = '<div style="text-align:center;padding:60px;color:var(--accent);font-size:16px;font-weight:700;">✅ All tests passed — no failures to report</div>';
      return;
    }

    // Group failures by section
    var bySec = {};
    failures.forEach(function(t) {
      if (!bySec[t.section]) bySec[t.section] = [];
      bySec[t.section].push(t);
    });

    // Group failures by issue number
    var byIssue = {};
    failures.forEach(function(t) {
      var num = getIssueNum(t.name) || 'other';
      if (!byIssue[num]) byIssue[num] = [];
      byIssue[num].push(t);
    });

    var report = document.createElement('div');
    report.className = 'sim-fail-report';

    // Header
    report.innerHTML = '<h2>❌ Failure Report — ' + failures.length + ' of ' + results.tests.length + ' tests failed</h2>';

    // Summary chips
    var summaryDiv = document.createElement('div');
    summaryDiv.className = 'sim-fail-summary';
    var secLabels = { features: 'Feature Audit', accuracy: 'Accuracy', edge: 'Edge Cases', matrix: 'Matrix' };
    Object.keys(bySec).forEach(function(sec) {
      var chip = document.createElement('span');
      chip.className = 'chip';
      chip.textContent = (secLabels[sec] || sec) + ': ' + bySec[sec].length + ' failed';
      summaryDiv.appendChild(chip);
    });
    report.appendChild(summaryDiv);

    // Issue-grouped breakdown
    var issueOrder = ['#1','#2','#3','#5','#6','#7','#8','#9','#10','#11','#12','other'];
    issueOrder.forEach(function(issNum) {
      if (!byIssue[issNum]) return;
      var items = byIssue[issNum];

      // Issue group header
      var groupDiv = document.createElement('div');
      groupDiv.style.cssText = 'margin-top:20px;margin-bottom:10px;';
      if (issNum !== 'other') {
        groupDiv.innerHTML = '<div style="font-size:13px;font-weight:700;color:var(--warn);margin-bottom:4px;">Issue ' + issNum + ' — ' + items.length + ' failure' + (items.length > 1 ? 's' : '') + '</div>';
        if (issueExplain[issNum]) {
          groupDiv.innerHTML += '<div style="font-size:11px;color:var(--muted);line-height:1.5;margin-bottom:8px;">' + issueExplain[issNum] + '</div>';
        }
      } else {
        groupDiv.innerHTML = '<div style="font-size:13px;font-weight:700;color:var(--warn);margin-bottom:4px;">Other Failures — ' + items.length + '</div>';
      }
      report.appendChild(groupDiv);

      // Individual failure cards
      items.forEach(function(t) {
        var item = document.createElement('div');
        item.className = 'sim-fail-item';
        item.innerHTML =
          '<div class="fail-header">' +
            '<div class="fail-name">❌ ' + t.name + '</div>' +
            '<div class="fail-section">' + t.section + '</div>' +
          '</div>' +
          '<div class="fail-detail">' + t.detail + '</div>';
        report.appendChild(item);
      });
    });

    body.appendChild(report);

    // Back button
    var backBtn = document.createElement('button');
    backBtn.className = 'sim-btn sim-btn--secondary';
    backBtn.style.marginTop = '16px';
    backBtn.textContent = '← Back to Full Results';
    backBtn.addEventListener('click', function() { renderResults(); });
    body.appendChild(backBtn);
  };
  function resetResults(){results={pass:0,fail:0,tests:[]};matrixData=[];}
  window.runAll=function(){resetResults();runFeatures();runAccuracy();runEdge();runMatrix();renderResults();};
  window.runSection=function(s){resetResults();if(s==='features')runFeatures();else if(s==='accuracy')runAccuracy();else if(s==='edge')runEdge();else if(s==='matrix')runMatrix();renderResults(s);};
})();
</script>
</body>
</html>



<?php
get_footer(); // This includes the footer.php file
?>
