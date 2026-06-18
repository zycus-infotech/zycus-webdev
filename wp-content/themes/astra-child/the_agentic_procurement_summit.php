<?php
/*
Template Name: Agentic Procurement Summit 2026
Description: Custom page template for Agentic Procurement Summit 2026
*/
// get_header();

?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
// Disable WordPress emoji — stops it converting emojis to <img> tags
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Capture wp_head and strip all CSS — keeps Rank Math meta intact
ob_start();
wp_head();
$head = ob_get_clean();

// Remove stylesheet link tags
$head = preg_replace('/<link[^>]+rel=["\']stylesheet["\'][^>]*\/?>/i', '', $head);
// Remove inline style blocks
$head = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $head);
// Remove emoji script tag specifically
$head = preg_replace('/<script[^>]*>.*?emoji.*?<\/script>/is', '', $head);

echo $head;
?>
<!--<title>The Agentic Procurement Summit 2026 | Zycus × The Hackett Group</title>-->
<!--<meta name="description" content="Join 3,000+ CPOs at The Agentic Procurement Summit 2026. The Hackett Group Agentic AI Adoption Index live reveal, Merlin platform demo, and your personal readiness score. Free. Global.">-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

<style>
/* ── Zycus Brand Tokens ── */
:root {
  --z-blue:       #0035af;
  --z-blue-dark:  #001a5e;
  --z-teal:       #00F3FF;
  --z-amber:      #FFBF3F;
  --z-white:      #FFFFFF;

  /* Light theme surfaces */
  --z-bg:         #ffffff;
  --z-bg-alt:     #f4f7fd;
  --z-bg-card:    #ffffff;

  /* Text */
  --z-text:       #0d1a35;
  --z-text-mid:   #2d2d2d;
  --z-text-muted: #2d2d2d;

  /* Borders */
  --z-border:     #dce6f7;
  --z-border-b:   rgba(0,53,175,0.18);

  /* Dark section text */
  --z-body-d:     rgba(255,255,255,0.80);
  --z-muted-d:    rgba(255,255,255,0.50);
  --z-border-d:   rgba(255,255,255,0.10);

  --f: 'Inter', sans-serif;
  --sec: 96px;
  --sec-tight: 64px;

  --z-grad:  linear-gradient(135deg, #0035af 0%, #0062cc 50%, #00F3FF 100%);
  --z-gradh: linear-gradient(90deg,  #0035af 0%, #0055cc 55%, #00F3FF 100%);
}

*, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
html { scroll-behavior:smooth; }
body {
  font-family: var(--f); font-weight:400;
  background: var(--z-bg); color: var(--z-text);
  font-size:16px; line-height:1.7;
  overflow-x:hidden; -webkit-font-smoothing:antialiased;
}
a { text-decoration:none; color:inherit; }
img { max-width:100%; display:block; }
.container { max-width:1160px; margin:0 auto; padding:0 28px; }
.section { padding:var(--sec) 0; }
.section--tight { padding:var(--sec-tight) 0; }
.g { background:var(--z-grad); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.gform_wrapper.gravity-theme .gfield label, .gform_wrapper.gravity-theme .gfield_label {
    
    margin-bottom: 5px !important;
    margin-top: 17px!important;
    
}
#gform_confirmation_message_389{
    background: linear-gradient(134deg, #001a5e 27%, #0035af 54%, #00f3ff 100%);
    border-radius: 10px;
    padding: 10px;
}
   div#new_zycus_header {
        padding-left: 0;
        padding-right: 0;
        display: none;
    }
    .new_zyucs_designs .ekit-template-content-footer {
    max-width: 100%;
    background-color: #F8F9FA;
    display: none;
}

.gchoice_389_31_1{
    display: flex;
    column-gap: 9px;
}
#field_389_31 {
    border: none;
}
#field_389_31 legend{
    display: none!important;
}
/* ── BUTTONS ── */
.btn {
  display:inline-flex; align-items:center; gap:8px;
  font-family:var(--f) !important; font-size:15px !important;
  font-weight:500 !important; line-height:1em !important;
  border-radius:50px !important; padding:17px 25px !important;
  cursor:pointer; text-decoration:none;
  border-style:solid !important; border-width:2px !important;
  transition:background-color 0.2s, color 0.2s, border-color 0.2s;
  letter-spacing:0.01em;
}
/* Dark button — on white/light bg */
.btn-primary {
  background-color: transparent !important;
  color: #0035af !important; border-color: #0036B0 !important;
}
.btn-primary:hover {
  background-color: #0035af !important;
  color: #fff !important; border-color: #0035af !important;
}
/* Light button — on dark/navy bg */
.btn-light {
  background-color: transparent !important;
  color: #fff !important; border-color: #fff !important;
}
.btn-light:hover {
  background-color: #fff !important;
  color: #0035af !important; border-color: #fff !important;
}
/* Amber */
.btn-amber {
  background:linear-gradient(135deg, var(--z-amber), #E8A000) !important;
  color:#001a5e !important; border-color:transparent !important; font-weight:700 !important;
}
.btn-amber:hover { transform:translateY(-2px); box-shadow:0 8px 24px rgba(255,191,63,0.38); }
.btn-lg { font-size:15px !important; padding:17px 32px !important; }

/* ── LABELS ── */
.eyebrow {
  display:inline-flex; align-items:center; gap:8px;
  font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase;
  color:#0035af; padding:6px 14px;
  border:1px solid rgba(0,53,175,0.2); border-radius:100px; margin-bottom:20px;
  background:rgba(0,53,175,0.06);
}
.eyebrow::before { content:""; width:6px; height:6px; border-radius:50%; background:#0035af; flex-shrink:0; }
/* eyebrow on dark sections */
.eyebrow-d {
  display:inline-flex; align-items:center; gap:8px;
  font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase;
  color:var(--z-teal); padding:6px 14px;
  border:1px solid rgba(21,193,159,0.3); border-radius:100px; margin-bottom:20px;
  background:rgba(21,193,159,0.07);
}
.eyebrow-d::before { content:""; width:6px; height:6px; border-radius:50%; background:var(--z-teal); flex-shrink:0; }
.sec-tag { font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase; color:#0035af; display:block; margin-bottom:10px; }
.sec-title { font-size:clamp(28px,3.2vw,42px); font-weight:700; line-height:1.15; margin-bottom:14px; color:var(--z-text); }
.sec-sub { font-size:17px; font-weight:400; color:var(--z-text-mid); max-width:580px; margin:0 auto; }
.sec-hdr { text-align:center; margin-bottom:40px; }
.fu { opacity:0; transform:translateY(24px); transition:opacity 0.6s ease, transform 0.6s ease; }
.fu.vis { opacity:1; transform:translateY(0); }

/* ── NAVBAR ── */
#nav { position:fixed; top:0; left:0; right:0; z-index:1000; transition:all 0.3s; border-bottom:1px solid transparent; background: #012261;
    padding: 10px;}
#nav.sc { background:rgba(0,26,94,0.97); backdrop-filter:blur(20px) saturate(180%); border-bottom-color:rgba(255,255,255,0.08); }
.ni { display:flex; align-items:center; justify-content:space-between; height:68px; max-width:1160px; margin:0 auto; padding:0 28px; }
.nl img { height:28px; }
.nn { display:flex; align-items:center; gap:28px; list-style:none;    padding-top: 7px; }
.nn a { font-size:14px; font-weight:400; color:rgba(255,255,255,0.75); transition:color 0.2s; }
.nn a:hover { color:#fff; }
.hbg { display:none; flex-direction:column; gap:5px; cursor:pointer; padding:4px; }
.hbg span { display:block; width:24px; height:2px; background:#fff; border-radius:2px; }
.mob { display:none; position:fixed; top:68px; left:0; right:0; bottom:0; background:rgba(0,26,94,0.98); backdrop-filter:blur(20px); z-index:999; padding:28px; flex-direction:column; }
.mob.open { display:flex; }
.mob ul { list-style:none; }
.mob ul li a { display:block; padding:16px 0; font-size:18px; font-weight:600; color:#fff; border-bottom:1px solid rgba(255,255,255,0.08); }
.mob-cta { margin-top:24px; }
.mob-cta .btn { width:100%; justify-content:center; }

/* ── HERO (dark — stays dark) ── */
#hero {
  min-height:100vh; position:relative; overflow:hidden;
  display:flex; align-items:center; padding-top:68px;
  background: #001a5e;
}
.hgrid {
  position:absolute; inset:0;
  background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);
  background-size:56px 56px;
  mask-image:radial-gradient(ellipse 120% 95% at 50% 0%,black 15%,transparent 72%);
}
.hga { position:absolute; width:700px; height:700px; border-radius:50%; background:radial-gradient(circle,rgba(21,193,159,0.12) 0%,transparent 68%); top:-250px; right:-150px; pointer-events:none; }
.hgb { position:absolute; width:500px; height:500px; border-radius:50%; background:radial-gradient(circle,rgba(0,26,94,0.4) 0%,transparent 68%); bottom:-100px; left:-150px; pointer-events:none; }
.hc { position:relative; z-index:2; padding:60px 0 48px; }
.hbadge { display:inline-flex; align-items:center; gap:10px; background:rgba(255,191,63,0.1); border:1px solid #00f3ff; border-radius:100px; padding:7px 18px 7px 12px; font-size:13px; font-weight:600; color:#00f3ff; letter-spacing:0.03em; margin-bottom:22px; }
.hbdot { width:7px; height:7px; border-radius:50%; background:var(--z-amber); animation:pulse 2.2s infinite; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.45;transform:scale(1.5)} }
h1.hh { font-size:clamp(36px,5vw,65px); font-weight:800; line-height:1.07; margin-bottom:18px; max-width:960px; letter-spacing:-0.02em; color:#fff; }
.ibanner { display:inline-flex; align-items:center; gap:14px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.2); border-radius:12px; padding:20px 20px; margin-bottom:28px; max-width:810px; }
.ib-lbl { font-size:12px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--z-teal); margin-bottom:2px; }
.ib-txt { font-size:18px; font-weight:600; color:#fff; }
.ib-ico { font-size:34px; flex-shrink:0; }
.hd { font-size:17px; font-weight:400; color:rgba(255,255,255,0.80); line-height:1.8; max-width:900px; margin-bottom:32px; }
.hctas { display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:32px; }
.tzrow { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; max-width:880px; }
.tzc { background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:18px 22px; position:relative; overflow:hidden; transition:border-color 0.25s,background 0.25s; }
.tzc::before { content:""; position:absolute; top:0; left:0; right:0; height:2px; background:var(--z-gradh); }
.tzc:hover { border-color:rgba(21,193,159,0.4); background:rgba(21,193,159,0.06); }
.tzr {
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--z-teal);
    display: flex;
    flex-direction: row;
    gap: 6px;
}
.wgrid img{width: 22px;}
.tzr img{
    width: 10px;
}
.tzt { font-size:14px; font-weight:600; color:#fff; margin-top:4px; }
.tzl { display:inline-flex; align-items:center; gap:5px; font-size:13px; font-weight:600; color:rgba(255,255,255,0.7); margin-top:10px; border-top:1px solid rgba(255,255,255,0.1); padding-top:10px; transition:color 0.2s; }
.tzl::after { content:"→"; }
.tzl:hover { color:#fff; }

/* ── LOGOS BAR (light) ── */
#logos { background:#fff; border-top:1px solid var(--z-border); border-bottom:1px solid var(--z-border); padding:36px 0; }
.logos-inner { display:flex; align-items:center; justify-content:center; flex-wrap:wrap; }
.logo-sep { width:1px; height:48px; background:var(--z-border); margin:0 20px; }
.logo-group { display:flex; flex-direction:column; align-items:center; gap:8px;  min-height: 87px; }
.logo-lbl { font-size:10px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--z-text-muted); }
.logo-img img { height:38px; width:auto; filter:brightness(0) saturate(100%) invert(14%) sepia(84%) saturate(1200%) hue-rotate(205deg); }
.logo-text { font-size:22px; font-weight:700; color:var(--z-text); letter-spacing:0.02em; }
.logo-sub-row { display:flex; gap:28px; align-items:center; }
.logo-partner-text { font-size:20px; font-weight:700; color:var(--z-text); }

/* ── KNOWLEDGE / INSTITUTIONAL PARTNERS (light section, dark tiles) ── */
#kpartners { background:#fff; border-bottom:1px solid var(--z-border); padding:44px 0 52px; }
.kp-inner { display:flex; align-items:flex-start; justify-content:center; flex-wrap:wrap; gap:72px; }
.kp-group { display:flex; flex-direction:column; align-items:center; gap:16px; }
.kp-lbl { font-size:10px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--z-text-muted); }
.kp-tiles { display:flex; align-items:center; justify-content:center; gap:16px; flex-wrap:wrap; }
.kp-tile { background:white; border-radius:10px; padding:18px 28px; display:flex; align-items:center; justify-content:center; min-height:86px; }
.kp-tile img { display:block; width:auto; }
.kp-tile--pss img { height:56px; }
.kp-tile--pasia img { height:68px; }
.kp-tile--sca { padding:0; overflow:hidden; }
.kp-tile--sca img { height:86px; border-radius:10px; }
.kp-sep { width:1px; align-self:stretch; background:var(--z-border); }

/* ── STATS (dark — stays dark) ── */
#stats { background:linear-gradient(135deg, #001a5e 0%, #0035af 100%); border-bottom:1px solid rgba(255,255,255,0.07); padding:40px 0; }
.sgrid { display:grid; grid-template-columns:repeat(4,1fr); }
.si { text-align:center; padding:14px 18px; border-right:1px solid rgba(255,255,255,0.12); }
.si:last-child { border-right:none; }
.sn { font-size:48px; font-weight:800; line-height:1; margin-bottom:5px; color:#fff; }
.sl { font-size:13px; font-weight:600; color:#fff; margin-bottom:3px; }
.ss { font-size:12px; font-weight:400; color:rgba(255,255,255,0.6); }

/* ── ABOUT (white) ── */
#about { background:var(--z-bg); }
.agrid { display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:start; }
.ah { font-size:clamp(26px,3.2vw,40px); font-weight:700; line-height:1.15; margin-bottom:18px; color:var(--z-text); }
.ap { font-size:16px; font-weight:400; color:var(--z-text-mid); line-height:1.8; margin-bottom:14px; }
.aq { background:rgba(0,53,175,0.05); border-left:3px solid #0035af; border-radius:0 12px 12px 0; padding:20px 24px; margin:22px 0; }
.aq p { font-style:italic; font-weight:400; color:var(--z-text); line-height:1.72; margin-bottom:8px; font-size:15px; }
.aq cite { font-size:12px; font-weight:700; color:#0035af; font-style:normal; }
.chips { display:flex; gap:10px; flex-wrap:wrap; }
.chip { background:rgba(0,53,175,0.05); border:1px solid var(--z-border-b); border-radius:8px; padding:6px 13px; font-size:12px; font-weight:600; color:#0035af; }
.scards { display:flex; flex-direction:column; gap:14px; }
.mstat { background:#fff; border:1px solid var(--z-border); border-radius:14px; padding:22px 28px; position:relative; overflow:hidden; transition:border-color 0.3s, box-shadow 0.3s; box-shadow:0 2px 12px rgba(0,53,175,0.06); }
.mstat:hover { border-color:rgba(0,53,175,0.3); box-shadow:0 8px 28px rgba(0,53,175,0.1); }
.mstat-glow { display:none; }
.mstat-strip { position:absolute; left:0; top:0; bottom:0; width:3px; background:var(--z-gradh); border-radius:14px 0 0 14px; }
.mn { font-size:50px; font-weight:800; line-height:1; margin-bottom:7px; color:#0035af; }
.ml { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.55; }
.ms { font-size:11px; font-weight:400; color:var(--z-text-muted); margin-top:6px; }

/* ── WHY ATTEND (light alt bg) ── */
#why { background:var(--z-bg-alt); }
.wgrid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; }
.wcard { background:#fff; border:1px solid var(--z-border); border-radius:18px; padding:30px; position:relative; overflow:hidden; transition:all 0.3s; }
.wcard:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 10px 32px rgba(0,53,175,0.09); }
.wcard::after { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); opacity:0; transition:opacity 0.3s; border-radius:18px 18px 0 0; }
.wcard:hover::after { opacity:1; }
.wicon { width:48px; height:48px; border-radius:12px; background:linear-gradient(135deg,rgba(0,53,175,0.1),rgba(21,193,159,0.08)); border:1px solid var(--z-border-b); display:flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:16px; }
.wtitle { font-size:18px; font-weight:600; margin-bottom:9px; color:var(--z-text); }
.wbody { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.72; margin-bottom:12px; min-height: 100px;}
.wtakeaways { margin-top:10px; border-top:1px solid var(--z-border); padding-top:12px; display:flex; flex-direction:column; gap:7px; }
.wta-lbl { font-size:10px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:#0035af; margin-bottom:5px; }
.wta { display:flex; align-items:flex-start; gap:7px; font-size:13px; font-weight:400; color:var(--z-text-mid); line-height:1.5; }
.wta::before { content:"→"; color:#0035af; font-weight:700; flex-shrink:0; margin-top:1px; }

/* ── AGENDA (white) ── */
#agenda { background:var(--z-bg); }
.tztabs { display:flex; background:var(--z-bg-alt); border:1px solid var(--z-border); border-radius:12px; padding:5px; width:fit-content; margin:0 auto 32px; }
.tztab { padding:10px 10px; border-radius:9px; font-size:13px; font-weight:600; cursor:pointer; color:var(--z-text-muted); transition:all 0.25s; border:none; background:none; font-family:var(--f); }
.tztab.active { background:var(--z-gradh); color:#fff; }
.tztab:hover:not(.active) { color:var(--z-text); }
.tabp { display:none; }
.tabp.active { display:block; }
.tmeta { font-size:14px; font-weight:600; color:#0035af; margin-bottom:20px; display:flex; align-items:center; gap:8px; }
.tmeta::before { content:"📅"; }
.alist { display:flex; flex-direction:column; }
.aitem { display:grid; grid-template-columns:120px 1fr; }
.aitem+.aitem { border-top:1px solid var(--z-border); }
.atime { padding:22px 16px 22px 0; font-size:13px; font-weight:700; color:#0035af; display:flex; align-items:flex-start; padding-top:24px; border-right:1px solid var(--z-border); flex-shrink:0; }
.abody { padding:20px 0 20px 26px; }
.abody.ac { background:rgba(0,53,175,0.03); border-radius:0 12px 12px 0; margin:3px 0; }
.atag { font-size:10px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:#0035af; margin-bottom:4px; }
.atag.demo { color:var(--z-amber); }
.atag.key  { color:#0035af; }
.atitle { font-size:16px; font-weight:600; color:var(--z-text); margin-bottom:4px; }
.aspk { font-size:13px; font-weight:400; font-style:italic; color:var(--z-text-mid); margin-bottom:7px; }
.adesc { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.65; }
.adur { display:inline-block; font-size:11px; font-weight:600; background:var(--z-bg-alt); border:1px solid var(--z-border); border-radius:100px; padding:2px 10px; color:var(--z-text-muted); margin-top:8px; }

/* ── ASSESSMENT (dark — stays dark) ── */
#assessment {
  background:linear-gradient(134deg, #001a5e 27%, #0035af 54%, #00f3ff 100%);
  border-top:1px solid rgba(21,193,159,0.2); border-bottom:1px solid rgba(21,193,159,0.2);
  position:relative; overflow:hidden;
}
#assessment::before { content:""; position:absolute; right:-220px; top:-220px; width:640px; height:640px; border-radius:50%; background:radial-gradient(circle,rgba(21,193,159,0.1) 0%,transparent 65%); }
.assgrid { display:flex; align-items:center; justify-content:space-between; gap:40px; position:relative; z-index:2; }
.assleft { flex:1; }
.assh { font-size:clamp(24px,2.8vw,36px); font-weight:700; line-height:1.2; margin-bottom:12px; color:#fff; }
.assp { font-size:15px; font-weight:400; color:var(--z-body-d); line-height:1.8; margin-bottom:20px; max-width:560px; }
.pills { display:flex; flex-wrap:wrap; gap:9px; margin-bottom:26px; }
.pill { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15); border-radius:100px; padding:5px 13px; font-size:13px; font-weight:500; color:#fff; }
.pill::before { content:"✓"; color:var(--z-teal); font-weight:700; }
.assr { background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); border-radius:18px; padding:30px; min-width:270px; text-align:center; flex-shrink:0; }
.ass-tag { font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--z-teal); margin-bottom:7px; }
.ass-big { font-size:72px; font-weight:800; line-height:1; color:var(--z-teal); margin-bottom:7px; }
.ass-sub { font-size:13px; font-weight:400; color:var(--z-muted-d); margin-bottom:20px; }

/* ── SPEAKERS (light alt bg) ── */
#speakers { background:var(--z-bg-alt); }
.spgrid { display:grid; grid-template-columns:repeat(auto-fill,minmax(210px,1fr)); gap:18px; margin-top:40px; }
.spcard { background:#fff; border:1px solid #00d8f64f; border-radius:18px; padding:24px 20px; text-align:center; transition:all 0.3s; }
.spcard:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,53,175,0.08); }
.avatar { width:80px; height:80px; border-radius:50%; margin:0 auto 13px; background:linear-gradient(135deg,#0035af,#0062cc); border:2px solid var(--z-border-b); display:flex; align-items:center; justify-content:center; font-size:24px; font-weight:800; color:#fff; overflow:hidden; }
.avatar img { width:100%; height:100%; object-fit:cover;border-radius:50%; }
.spn { font-size:15px; font-weight:700; margin-bottom:3px; color:var(--z-text); }
.spn a { color:#0035af; transition:color 0.2s; text-decoration:underline; }
.spn a:hover { color:#001a5e; }
.spr { font-size:12px; font-weight:400; color:#0035af; margin-bottom:3px; }
.spc { font-size:12px; font-weight:400; color:var(--z-text-muted); }
.spt { display:inline-block; margin-top:10px; background:rgba(0,53,175,0.07); border:1px solid var(--z-border-b); border-radius:100px; padding:3px 10px; font-size:11px; font-weight:600; color:#0035af; }
.tba { background:var(--z-bg-alt); border:1px dashed var(--z-border); display:flex; flex-direction:column; align-items:center; justify-content:center; }
.tba .spn { color:var(--z-text-muted); }
.tba-ic { font-size:28px; margin-bottom:10px; opacity:0.3; }

/* ── REGISTER (white) ── */
#register { background:var(--z-bg); position:relative; }
.rgrid { display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:start; }
.rh { font-size:clamp(26px,3vw,38px); font-weight:700; line-height:1.15; margin-bottom:14px; color:var(--z-text); }
.rp { font-size:15px; font-weight:400; color:var(--z-text-mid); margin-bottom:22px; line-height:1.8; }
.rperks { display:flex; flex-direction:column; gap:10px; margin-bottom:28px; }
.rperk { display:flex; align-items:flex-start; gap:10px; font-size:14px; font-weight:400; color:var(--z-text); }
.rpdot { width:18px; height:18px; border-radius:50%; background:#0035af; display:flex; align-items:center; justify-content:center; font-size:9px; flex-shrink:0; margin-top:3px; color:#fff; font-weight:700; }
.pcos { display:flex; align-items:center; gap:12px; padding-top:22px; border-top:1px solid var(--z-border); flex-wrap:wrap; }
.pco-lbl { font-size:10px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--z-text-muted); }
.pco-badge { background:rgba(0,53,175,0.06); border:1px solid var(--z-border-b); border-radius:8px; padding:6px 13px; font-size:13px; font-weight:600; color:#0035af; }

/* Form card */
.fcard {
  border:1px solid var(--z-border);
  border-radius:20px; padding:32px; position:relative; overflow:hidden;
  box-shadow:0 8px 40px rgba(0,53,175,0.08);
}
.fcard::before { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); border-radius:20px 20px 0 0; }
.fcard h3 { font-size:20px; font-weight:700;padding-bottom:5px; color:var(--z-text); }
.fsub { font-size:14px; font-weight:400; color:var(--z-text-muted); padding-bottom:20px; }

/* ── Gravity Forms (light) ── */
.gform_wrapper.gravity-theme { margin-top:0; position:relative; z-index:1; }
.gform_wrapper.gravity-theme .gform_fields { gap:13px; }
.gform_wrapper.gravity-theme .gfield label,
.gform_wrapper.gravity-theme .gfield_label { display:block; font-size:11px; font-weight:700; letter-spacing:0.07em; text-transform:uppercase; color:#0035af; margin-bottom:5px; }
.gform_wrapper.gravity-theme input:not([type=radio]):not([type=checkbox]):not([type=submit]):not([type=button]):not([type=image]):not([type=file]),
.gform_wrapper.gravity-theme select,
.gform_wrapper.gravity-theme textarea {
  width:100%; padding:11px 14px; border-radius:50px;
  border:1.5px solid var(--z-border-b);
  background:#f8faff; color:var(--z-text);
  font-family:var(--f); font-size:14px; font-weight:400;
  transition:border-color 0.2s,background 0.2s,box-shadow 0.2s; -webkit-appearance:none;
}
.gform_wrapper.gravity-theme input::placeholder { color:var(--z-text-muted); }
.gform_wrapper.gravity-theme select option { background:#fff; color:var(--z-text); }
.gform_wrapper.gravity-theme input:focus:not([type=radio]):not([type=checkbox]):not([type=submit]):not([type=button]):not([type=image]):not([type=file]),
.gform_wrapper.gravity-theme select:focus,
.gform_wrapper.gravity-theme textarea:focus { outline:none; border-color:#0035af; background:#fff; box-shadow:0 0 0 3px rgba(0,53,175,0.1); }
.gform_wrapper.gravity-theme .ginput_container_consent { display:flex; align-items:flex-start; gap:10px; margin-top:10px; }
.gform_wrapper.gravity-theme .ginput_container_consent input[type=checkbox] { accent-color:#0035af; width:16px; height:16px; margin-top:3px; flex-shrink:0; }
.gform_wrapper.gravity-theme .ginput_container_consent label { font-size:13px !important; font-weight:400 !important; letter-spacing:normal !important; text-transform:none !important; color:var(--z-text-mid) !important; line-height:1.5; }
.gform_wrapper.gravity-theme .gform_footer,
.gform_wrapper.gravity-theme .gform_page_footer { padding-top:20px; margin-top:0; }
/* GF submit — dark button on light card */
.gform_wrapper.gravity-theme .gform_button,
.gform_wrapper.gravity-theme input[type=submit] {
  display:flex; align-items:center; justify-content:center; width:100%;
  font-family:var(--f) !important; font-size:15px !important; font-weight:500 !important;
  padding:17px 25px !important; border-radius:50px !important; cursor:pointer;
  transition:all 0.25s; border:2px solid #0036B0 !important;
  background:transparent !important; color:#0035af !important;
  letter-spacing:0.03em; text-transform:none;
}
.gform_wrapper.gravity-theme .gform_button:hover,
.gform_wrapper.gravity-theme input[type=submit]:hover { background:#0035af !important; color:#fff !important; border-color:#0035af !important; }
.gform_wrapper.gravity-theme .validation_message,
.gform_wrapper.gravity-theme .gfield_validation_message { color:#d93025; font-size:12px; margin-top:4px; background:rgba(217,48,37,0.06); border-left:2px solid #d93025; padding:4px 8px; border-radius:0 4px 4px 0; }
.gform_wrapper.gravity-theme .gform_validation_errors { background:rgba(217,48,37,0.05); border:1px solid rgba(217,48,37,0.2); border-left:3px solid #d93025; border-radius:8px; padding:14px 18px; color:#d93025; font-size:14px; margin-bottom:16px; }
.gform_wrapper.gravity-theme .gform_confirmation_message { color:#0035af; font-size:15px; font-weight:600; text-align:center; padding:20px 0; background:rgba(0,53,175,0.05); border:1px solid var(--z-border-b); border-radius:12px; }
.gform_wrapper.gravity-theme .gf_progressbar { background:var(--z-border); border-radius:100px; height:6px; }
.gform_wrapper.gravity-theme .gf_progressbar_percentage { background:var(--z-gradh); border-radius:100px; height:6px; }
.gform_wrapper.gravity-theme .gfield_required { color:#0035af; }
.gf-privacy { font-size:11px; font-weight:400; color:var(--z-text-muted); text-align:center; margin-top:10px; }
.gf-privacy a { color:#0035af; transition:color 0.2s; }
.gf-privacy a:hover { color:#001a5e; }

/* ── FAQ (alt bg) ── */
#faq { background:var(--z-bg-alt); }
.faqlist { max-width:760px; margin:40px auto 0; }
.faqi { border-bottom:1px solid var(--z-border); }
.faqq { width:100%; text-align:left; background:none; border:none; color:var(--z-text); font-family:var(--f); font-size:16px; font-weight:600; padding:20px 0; cursor:pointer; display:flex; justify-content:space-between; align-items:center; gap:12px; transition:color 0.2s; }
.faqq:hover { color:#0035af; }
.faqchev { width:26px; height:26px; border-radius:50%; background:var(--z-border); display:flex; align-items:center; justify-content:center; font-size:12px; flex-shrink:0; transition:transform 0.3s,background 0.3s; color:var(--z-text-mid); }
.faqi.open .faqchev { transform:rotate(180deg); background:rgba(0,53,175,0.1); color:#0035af; }
.faqa { display:none; padding:0 0 20px; font-size:15px; font-weight:400; color:var(--z-text-mid); line-height:1.8; }
.faqi.open .faqa { display:block; }

/* ── FOOTER (dark — stays dark) ── */
#footer { background:#001a5e; border-top:1px solid rgba(255,255,255,0.08); padding:40px 0 28px; }
.ftop { display:flex; justify-content:space-between; align-items:flex-start; gap:36px; margin-bottom:36px; flex-wrap:wrap; }
.flogo img { height:24px; margin-bottom:8px; }
.ftagline { font-size:12px; font-weight:400; color:var(--z-muted-d); max-width:210px; }
.fcol h4 { font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--z-muted-d); margin-bottom:14px; }
.fcol ul { list-style:none; display:flex; flex-direction:column; gap:8px; }
.fcol a { font-size:14px; font-weight:400; color:rgba(255,255,255,0.6); transition:color 0.2s; }
.fcol a:hover { color:#fff; }
.fbot { border-top:1px solid rgba(255,255,255,0.08); padding-top:20px; display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--z-muted-d); flex-wrap:wrap; gap:8px; }
.fbot a { color:var(--z-muted-d); transition:color 0.2s; }
.fbot a:hover { color:#fff; }
.flinks { display:flex; gap:16px; }

/* ── RESPONSIVE ── */
@media(max-width:960px){
  .agrid,.rgrid { grid-template-columns:1fr; gap:40px; }
  .sgrid { grid-template-columns:repeat(2,1fr); }
  .si:nth-child(2){border-right:none;}
  .si:nth-child(3){border-top:1px solid rgba(255,255,255,0.12);}
  .tzrow { grid-template-columns:1fr; }
  .wgrid { grid-template-columns:1fr; }
  .assgrid { flex-direction:column; }
  .assr { min-width:unset; width:100%; }
  .nn,.nav-reg { display:none; }
  .hbg { display:flex; }
  .spgrid { grid-template-columns:repeat(2,1fr); }
  
  .logos-inner { gap:20px; }
  .logo-sep { display:none; }
}
@media(max-width:600px){
 .fcol{
     width: 48%;
     margin-bottom: 20px;
     font-size:14px ;
 }
 .ftagline {
    font-size: 14px;
    
    
}
.fcol h4 {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #ffff;
    margin-bottom: 14px;
}
 .ftop { gap:10px; }
  .section { padding:48px 0; }
  .sgrid { grid-template-columns:1fr 1fr; }
  .spgrid { grid-template-columns:1fr; }
  .tztabs { flex-wrap:wrap; }
  h1.hh { font-size:32px; }
  .tztab { padding:10px 3px; border-radius:9px; font-size:12px; font-weight:600; cursor:pointer; color:var(--z-text-muted); transition:all 0.25s; border:none; background:none; font-family:var(--f); }
  .pco-lbl {
    font-size: 10px;
    font-weight: 700;
    width: 100%;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--z-text-muted);
}
}

.gform_validation_container,.gform_hidden,li.gfield.gfield_visibility_hidden { display:none !important; visibility:hidden !important; position:absolute !important; left:-9000px !important; }
/* ── FEATURING DUO BLOCKS (added) ── */
.ibanner-duo { display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:28px; max-width:890px; }
.ibanner-duo .ibanner { margin-bottom:0; max-width:100%; }
.ib-org { font-size:12px; font-weight:500; color:rgba(255,255,255,0.55); margin-top:4px; }
@media(max-width:600px){ .ibanner-duo { grid-template-columns:1fr; } }

.gform_title { display:none; }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav id="nav">
  <div class="ni">
    <a href="#" class="nl"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus"></a>
    <ul class="nn">
      <li><a href="#about">About</a></li>
      <li><a href="#agenda">Agenda</a></li>
      <li><a href="#speakers">Speakers</a></li>
      <li><a href="#assessment">Readiness Score</a></li>
      <li><a href="#register">Register</a></li>
    </ul>
    <a href="#register" class="btn btn-light nav-reg">Register Free</a>
    <div class="hbg" id="hbg" onclick="toggleMenu()"><span></span><span></span><span></span></div>
  </div>
</nav>
<div class="mob" id="mob">
  <ul>
    <li><a href="#about" onclick="toggleMenu()">About</a></li>
    <li><a href="#agenda" onclick="toggleMenu()">Agenda</a></li>
    <li><a href="#speakers" onclick="toggleMenu()">Speakers</a></li>
    <li><a href="#assessment" onclick="toggleMenu()">Readiness Score</a></li>
    <li><a href="#register" onclick="toggleMenu()">Register</a></li>
  </ul>
  <div class="mob-cta"><a href="#register" class="btn btn-light" onclick="toggleMenu()">Register Free</a></div>
</div>

<!-- HERO -->
<section id="hero">
  <div class="hgrid"></div><div class="hga"></div><div class="hgb"></div>
  <div class="container">
    <div class="hc fu">
      <div class="hbadge"><span class="hbdot"></span>Complimentary Global Virtual Event · APAC · EMEA · Americas</div>
      <h1 class="hh">The Agentic AI Procurement Summit 2026; 13th May</h1>
      <div class="ibanner-duo">
        <div class="ibanner">
          <div class="ib-ico">📋</div>
          <div>
            <div class="ib-lbl">Featuring — First Public Reveal</div>
            <div class="ib-txt">Don't Delegate AI — Forrester Research Report Commissioned By Zycus</div>
            <div class="ib-org">Jeffrey Rajamani · Sr. Analyst, Forrester</div>
          </div>
        </div>
        <div class="ibanner">
          <div class="ib-ico">📊</div>
          <div>
            <div class="ib-lbl">Featuring — World Premiere</div>
            <div class="ib-txt">Agentic AI in Procurement Adoption Index 2026 — by The Hackett Group &amp; Zycus</div>
            <div class="ib-org">Chris Sawchuk · The Hackett Group</div>
          </div>
        </div>
      </div>
      <p class="hd">Join the World's First Agentic AI Procurement Virtual Summit. Featuring two landmark global research premieres — Forrester's <em>Don't Delegate AI</em> report and The Hackett Group's Agentic AI in Procurement Adoption Index 2026, built on 250+ global CPO surveys — alongside Zycus Founder &amp; CEO, global consultants, thought leaders and hands-on AI workshops. Leave with your personal readiness score benchmarked against global peers and a roadmap to go from nascent to evolved stage in Agentic AI adoption.</p>
      <div class="hctas">
        <a href="#register" class="btn btn-light btn-lg">Register Free</a>
        <a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment" target="_blank" class="btn btn-light btn-lg">Take Readiness Assessment</a>
      </div>
      <div class="tzrow">
        <div class="tzc"><div class="tzr">🌏 Asia Pacific</div><div class="tzt">13 May 2026 · 10 AM SGT/ 12 PM AEST Onwards</div><div class="tzr">Virtual</div><a href="#register" class="tzl">Register for APAC</a></div>
        <div class="tzc"><div class="tzr">🌍 EMEA &amp; India</div><div class="tzt">13 May 2026 · 11 AM CEST / 1:00 PM GST / 2:30 PM IST Onwards</div><div class="tzr">Virtual</div><a href="#register" class="tzl">Register for EMEA</a></div>
        <div class="tzc"><div class="tzr">🌎 Americas</div><div class="tzt">13 May 2026 · 11:00 AM ET Onwards</div><div class="tzr">Virtual</div><a href="#register" class="tzl">Register for Americas</a></div>
      </div>
    </div>
  </div>
</section>

<!-- LOGOS -->
<div id="logos">
  <div class="container">
    <div class="logos-inner">
      <div class="logo-group"><div class="logo-lbl">Hosted by</div><div class="logo-img"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus" style="height:38px;filter:brightness(0) saturate(100%) invert(14%) sepia(84%) saturate(1200%) hue-rotate(205deg);"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Research Partner</div><div class="logo-img"><img src="https://staging.zycus.com/wp-content/uploads/2025/10/Hackett-Grouplogo-lg.png.webp" onerror="this.outerHTML='<span style=&quot;font-size:16px;font-weight:700;color:#0035af&quot;>THE HACKETT GROUP</span>'" alt="The Hackett Group" style="height:62px;filter: none;"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Research Partner</div><div class="logo-img"><img src="https://staging.zycus.com/wp-content/uploads/2024/02/forrester_logo-1-1.webp" onerror="this.outerHTML='<span style=&quot;font-size:16px;font-weight:700;color:#0035af&quot;>Forrester</span>'" alt="The Hackett Group" style="height:56px;filter: none;"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Global Consultants</div><div class="logo-img"><img src="https://media.zycus.com/wp-content/uploads/2026/03/27110015/ernst-young-ey-logo.png" onerror="this.outerHTML='<span style=&quot;font-size:26px;font-weight:800;color:#FFD700&quot;>EY</span>'" alt="Zycus" style="height:48px;filter: none;"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Global Consultants</div><div class="logo-img"><img src="https://staging.zycus.com/wp-content/uploads/2025/10/ibm_PNG19658-scaled.png" onerror="this.outerHTML='<span style=&quot;font-size:26px;font-weight:800;color:#FFD700&quot;>IBM</span>'" alt="Zycus" style="height:48px;filter: none;"></div></div>
    </div>
  </div>
</div>
<!-- KNOWLEDGE / INSTITUTIONAL PARTNERS -->
<section id="kpartners">
  <div class="container">
    <div class="kp-inner">

      <div class="kp-group">
        <div class="kp-lbl">Knowledge Partners</div>
        <div class="kp-tiles">
          <div class="kp-tile kp-tile--pss"><img src="https://media.zycus.com/wp-content/uploads/2026/04/20134959/pss-logo.svg" alt="PSS — Procurement &amp; Sourcing Solutions" style="height:60px;"></div>
          <div class="kp-tile kp-tile--pasia"><img src="https://media.zycus.com/wp-content/uploads/2026/04/27064236/pasia.webp" alt="PASIA — Procurement &amp; Supply Chain Leaders in Asia" style="height:48px;"></div>
          <div class="kp-tile kp-tile--pasia"><img src="https://media.zycus.com/wp-content/uploads/2026/04/30144019/Logo-Blue-1.png" alt="PASIA — Procurement &amp; Supply Chain Leaders in Asia" style="height:48px;"></div>
        </div>
      </div>

      <div class="kp-sep"></div>

      <div class="kp-group">
        <div class="kp-lbl">Institutional Partner</div>
        <div class="kp-tiles">
          <div class="kp-tile kp-tile--sca"><img src="https://media.zycus.com/wp-content/uploads/2026/04/27064234/SCA.png" alt="Supply Chain Asia" style="height:66px;"></div>
        </div>
      </div>

    </div>
  </div>
</section>
<!-- STATS -->
<div id="stats">
  <div class="container">
    <div class="sgrid">
      <div class="si"><div class="sn">250+</div><div class="sl">CPOs Surveyed</div><div class="ss">Hackett Adoption Index 2026</div></div>
      <div class="si"><div class="sn">3,000+</div><div class="sl">Expected Attendees</div><div class="ss">APAC · EMEA · Americas</div></div>
      <div class="si"><div class="sn">10+</div><div class="sl">World-Class Speakers</div><div class="ss">Analysts · CPOs · Partners</div></div>
      <div class="si"><div class="sn">3+</div><div class="sl">Live Global Sessions</div><div class="ss">Same agenda · Your timezone</div></div>
    </div>
  </div>
</div>

<!-- ABOUT -->
<section id="about" class="section">
  <div class="container">
    <div class="agrid">
      <div class="fu">
        <span class="sec-tag">The Research · The Technology · The Benchmark</span>
        <h2 class="ah">Two Landmark Research Premieres. <span class="g">One Summit. Live. First Time.</span></h2>
        <p class="ap">The Summit brings together two landmark pieces of research — premiering publicly for the first time, on the same stage. Forrester's commissioned report <strong>Don't Delegate AI</strong> makes the case that AI strategy in procurement must be owned at the CPO level, not handed off to IT or vendors. The Hackett Group's <strong>Agentic AI in Procurement Adoption Index 2026</strong>, built on 250+ global CPO surveys, maps exactly where organizations stand on that journey today.</p>
        <p class="ap">Together, these two reports answer the two questions every procurement leader is asking: <em>What should I own?</em> and <em>Where does the market actually stand?</em> Presented live, in front of the procurement leaders who will act on them.</p>
        <p class="ap">You will see Merlin — Zycus's Agentic AI Platform — handle autonomous tail spend negotiations, orchestrate intake-to-pay workflows, and surface real-time spend intelligence. In a production-grade environment.</p>
        <div class="aq"><p>"AI will not reward organizations that automate blindly. It will reward those that design autonomy with intent — trusting machines to act, while humans decide the boundaries."</p><cite>— Aatish Dedhia, Founder &amp; CEO, Zycus</cite></div>
        <div class="chips"><span class="chip">In Partnership with The Hackett Group, Forrester and EY</span></div>
      </div>
      <div class="scards fu">
        <div class="mstat"><div class="mstat-strip"></div><div class="mstat-glow"></div><div class="mn">86%</div><div class="ml">of CPOs are likely or very likely to deploy AI agents for autonomous procurement decisions in the next 12 months</div><div class="ms">Hackett Agentic AI Adoption Index 2026</div></div>
        <div class="mstat"><div class="mstat-strip"></div><div class="mstat-glow"></div><div class="mn">58%</div><div class="ml">of procurement leaders expect Agentic AI to have a <strong>HIGH to VERY HIGH</strong> impact on their organization</div><div class="ms">Hackett Agentic AI Adoption Index 2026</div></div>
        <div class="mstat"><div class="mstat-strip"></div><div class="mstat-glow"></div><div class="mn">50%</div><div class="ml">of organizations are still only <strong>piloting</strong> agentic AI — while just 24% have it in production. The gap between pilot and scale is procurement's defining challenge.</div><div class="ms">Forrester · Don't Delegate AI Report</div></div>
        <div class="mstat"><div class="mstat-strip"></div><div class="mstat-glow"></div><div class="mn">64%</div><div class="ml">of procurement leaders are <strong>dissatisfied</strong> with their current tail spend management — the single biggest near-term Agentic AI ROI opportunity</div><div class="ms">Hackett Agentic AI in Procurement Adoption Index 2026</div></div>
      </div>
    </div>
  </div>
</section>

<!-- WHY ATTEND -->
<section id="why" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">Why Attend</div><h2 class="sec-title">What You Will Walk Away With</h2><p class="sec-sub">Not a product webinar. A research-anchored, peer-validated convening of procurement's most forward-thinking leaders — with tangible outcomes you can act on immediately.</p></div>
    <div class="wgrid">
      <div class="wcard fu"><div class="wicon">📋</div><div class="wtitle">Forrester: Don't Delegate AI — Research Premiere</div><p class="wbody">Jeffrey Rajamani from Forrester presents the <em>Don't Delegate AI</em> report — commissioned by Zycus — for the first time publicly. The data-backed case for why CPO-led AI ownership outperforms delegation to IT or vendors.</p><div class="wtakeaways"><div class="wta-lbl">You'll take away</div><div class="wta">Why only 15% of AI decision-makers report EBITDA lift — and what the others are doing wrong</div><div class="wta">The governance model Forrester recommends for procurement-led AI ownership</div><div class="wta">How to close the gap between pilot (50%) and production (24%)</div></div></div>
      <div class="wcard fu"><div class="wicon">📊</div><div class="wtitle">The Hackett Index. Live. World Premiere.</div><p class="wbody">Chris Sawchuk from The Hackett Group presents the Agentic AI in Procurement Adoption Index 2026 — publicly, for the first time. Benchmark your organization against 250+ global CPOs.</p><div class="wtakeaways"><div class="wta-lbl">You'll take away</div><div class="wta">Your organization's position on the Hackett Agentic AI maturity model</div><div class="wta">How peers are prioritizing use cases and managing governance risks</div><div class="wta">The top 5 process areas with highest expected ROI from Agentic AI</div></div></div>
      <div class="wcard fu"><div class="wicon">🏢</div><div class="wtitle">From Newbie to Mature: Enterprise AI Playbook</div><p class="wbody">EY bring enterprise-scale perspective on how organizations move from exploring Agentic AI to deploying it at scale across source-to-pay.</p><div class="wtakeaways"><div class="wta-lbl">You'll take away</div><div class="wta">A phased deployment roadmap — from pilot to production</div><div class="wta">Governance and human-oversight frameworks that work at scale</div><div class="wta">Change management and integration playbook for enterprise S2P</div></div></div>
      <div class="wcard fu"><div class="wicon">⚡</div><div class="wtitle">Merlin Platform Demo</div><p class="wbody">See Zycus's Merlin Agentic AI Platform tackle autonomous tail spend negotiations, intake orchestration, and spend analytics in a production-grade environment.</p><div class="wtakeaways"><div class="wta-lbl">You'll take away</div><div class="wta">A concrete view of what production-grade Agentic AI looks like in S2P</div><div class="wta">Use case scenarios directly mapped to your highest-ROI process areas</div><div class="wta">Understanding of human-override, audit trails &amp; policy guardrails</div></div></div>

    </div>
  </div>
</section>

<!-- AGENDA -->
<section id="agenda" class="section">
  <div class="container">
    <div class="sec-hdr fu">
      <div class="eyebrow">Event Agenda</div>
      <h2 class="sec-title">2.5 Hours. Research. Demo. Benchmark.</h2>
      <p class="sec-sub">All three timezone sessions run the same programme. Choose the window that fits your local time.</p>
    </div>
    <div class="fu" style="display:flex;justify-content:center;">
      <div class="tztabs">
        <button class="tztab active" onclick="switchTab(this,'apac')">🌏 Asia Pacific</button>
        <button class="tztab" onclick="switchTab(this,'emea')">🌍 EMEA &amp; India</button>
        <button class="tztab" onclick="switchTab(this,'amer')">🌎 Americas</button>
      </div>
    </div>

    <!-- APAC TAB -->
    <div class="tabp active" id="tab-apac">
      <div class="tmeta">13 May 2026 · 10:00 AM SGT &nbsp;|&nbsp; 12:00 PM AEST</div>
      <div class="alist">

        <div class="aitem">
          <div class="atime">10:00 AM SGT</div>
          <div class="abody">
            <div class="atag">Host Introduction</div>
            <div class="atitle">Setting the Stage</div>
            <div class="aspk">Arthur Raguette · VP Sales, Zycus</div>
            <div class="adesc">The host sets context for the Summit, walks through the agenda, and welcomes the first speaker to the stage.</div>
            <span class="adur">5 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">10:05 AM SGT</div>
          <div class="abody ac">
            <div class="atag key">Opening Keynote</div>
            <div class="atitle">The Agentic AI Imperative: Why 2026 Is Procurement's Most Consequential Inflection Point</div>
            <div class="aspk">Aatish Dedhia · Founder &amp; CEO, Zycus</div>
            <div class="adesc">Agentic AI is not coming — it is already in production. Aatish sets the scene for why 2026 marks a once-in-a-generation inflection point for procurement, what Zycus's 20+ years of building towards this moment makes possible, and why the leaders who act now will define the new benchmark.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">10:25 AM SGT</div>
          <div class="abody">
            <div class="atag key">Research Keynote · World Premiere</div>
            <div class="atitle">Agentic AI in Procurement Adoption Index 2026: What 250+ CPOs Are Telling Us</div>
            <div class="aspk">Chris Sawchuk · Principal Analyst, The Hackett Group</div>
            <div class="adesc">The first public presentation of the landmark Hackett Group Index — the most comprehensive study of Agentic AI adoption in procurement ever conducted. Where is the real ROI, where are the risks, and which use cases are being prioritized? Live data reveal benchmarked against 250+ global CPOs.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">10:50 AM SGT</div>
          <div class="abody ac">
            <div class="atag key">Research Session · First Public Reveal</div>
            <div class="atitle">Don't Delegate AI: What Forrester's Research Tells CPOs About Owning the AI Agenda</div>
            <div class="aspk">Jeffrey Rajamani · Senior Analyst, Forrester</div>
            <div class="adesc">The first public presentation of Forrester's <em>Don't Delegate AI</em> report — commissioned by Zycus. The data-backed case for why enterprises that hand AI strategy to IT or vendors face a measurable value gap, and what CPO-led AI ownership looks like in practice.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:15 AM SGT</div>
          <div class="abody ac">
            <div class="atag">Thought Leadership</div>
            <div class="atitle">Five Ways Procurement AI Fails — and the One Architecture That Doesn't</div>
            <div class="aspk">Omid Ghamami · President, PSCM</div>
            <div class="adesc">A practitioner-grounded analysis of the most common patterns of AI failure in procurement — from fragmented point solutions to governance gaps — and the single architectural principle that separates deployments that scale from those that stall.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:35 AM SGT</div>
          <div class="abody">
            <div class="atag">Partner Session · IBM × Zycus</div>
            <div class="atitle">Tailwind in Action: How IBM and Zycus Are Turning Tail Spend into the First Agentic AI Win</div>
            <div class="aspk">Kuntha Shilvanathan · Global Intelligent Procurement Operations Offering Leader, IBM</div>
            <div class="adesc">The first joint fireside from IBM and Zycus on <em>Tailwind</em> — the managed-services-plus-agentic-platform approach to tail spend. What's working across 120+ global clients, where autonomous execution ends and human-in-the-loop begins, and why tail spend is the most pragmatic starting point for CPOs operationalizing Agentic AI in the next 12–18 months.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:55 AM SGT</div>
          <div class="abody">
            <div class="atag">Platform Demo</div>
            <div class="atitle">Merlin Agentic Platform: Intake Orchestration, Autonomous Negotiation &amp; Agentic Sourcing</div>
            <div class="aspk">Devika Sanil · Zycus Pre-Sales Team</div>
            <div class="adesc">A live walkthrough of the Merlin Agentic Platform in a production-grade environment — intelligent intake orchestration, autonomous tail spend negotiation, and Agentic Sourcing. Includes human-in-the-loop controls, policy guardrails, and audit trail.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:20 PM SGT</div>
          <div class="abody ac">
            <div class="atag">Practitioner Panel</div>
            <div class="atitle">From Pilot to Production: What It Actually Takes to Deploy Agentic AI at Scale</div>
            <div class="aspk">Peter Scharbert (EY) · David Loseby · Opi Gahunia</div>
            <div class="adesc">Procurement leaders who have crossed from pilot to production share what Agentic AI deployment really looks like — the wins, the unexpected challenges, the stakeholder alignment plays, and the lessons no analyst report can fully capture.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:45 PM SGT</div>
          <div class="abody">
            <div class="atag">Live Benchmark Reveal</div>
            <div class="atitle">How Does Your Readiness Score Compare to 3,000+ Global Peers?</div>
            <div class="aspk">Zycus + The Hackett Group</div>
            <div class="adesc">Real-time aggregated readiness scores from the attending CPO cohort — revealed live against the Hackett Index benchmark. See where procurement leaders are strongest and weakest globally, and what to prioritize first.</div>
            <span class="adur">15 min</span>
          </div>
        </div>
            <div style="text-align:center;margin-top:28px;" class="fu">
              <a href="https://media.zycus.com/wp-content/uploads/2026/04/13060348/Zycus_APS2026_Agenda_APAC.pdf" class="btn btn-primary">Download Full Agenda PDF</a> </div>
       </div>
    </div>

    <!-- EMEA TAB -->
    <div class="tabp" id="tab-emea">
      <div class="tmeta">13 May 2026 · 11:00 AM CEST &nbsp;|&nbsp; 1:00 PM GST &nbsp;|&nbsp; 2:30 PM IST</div>
      <div class="alist">

        <div class="aitem">
          <div class="atime">11:00 AM CEST</div>
          <div class="abody">
            <div class="atag">Host Introduction</div>
            <div class="atitle">Setting the Stage</div>
            <div class="aspk">Arthur Raguette · VP Sales, Zycus</div>
            <div class="adesc">The host sets context for the Summit, walks through the agenda, and welcomes the first speaker to the stage.</div>
            <span class="adur">5 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:05 AM CEST</div>
          <div class="abody ac">
            <div class="atag key">Opening Keynote</div>
            <div class="atitle">The Agentic AI Imperative: Why 2026 Is Procurement's Most Consequential Inflection Point</div>
            <div class="aspk">Aatish Dedhia · Founder &amp; CEO, Zycus</div>
            <div class="adesc">Agentic AI is not coming — it is already in production. Aatish sets the scene for why 2026 marks a once-in-a-generation inflection point for procurement, what Zycus's 20+ years of building towards this moment makes possible, and why the leaders who act now will define the new benchmark.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:25 AM CEST</div>
          <div class="abody">
            <div class="atag key">Research Keynote · World Premiere</div>
            <div class="atitle">Agentic AI in Procurement Adoption Index 2026: What 250+ CPOs Are Telling Us</div>
            <div class="aspk">Chris Sawchuk · Principal Analyst, The Hackett Group</div>
            <div class="adesc">The first public presentation of the landmark Hackett Group Index — the most comprehensive study of Agentic AI adoption in procurement ever conducted. Where is the real ROI, where are the risks, and which use cases are being prioritized? Live data reveal benchmarked against 250+ global CPOs.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:50 AM CEST</div>
          <div class="abody ac">
            <div class="atag key">Research Session · First Public Reveal</div>
            <div class="atitle">Don't Delegate AI: What Forrester's Research Tells CPOs About Owning the AI Agenda</div>
            <div class="aspk">Jeffrey Rajamani · Senior Analyst, Forrester</div>
            <div class="adesc">The first public presentation of Forrester's <em>Don't Delegate AI</em> report — commissioned by Zycus. The data-backed case for why enterprises that hand AI strategy to IT or vendors face a measurable value gap, and what CPO-led AI ownership looks like in practice.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:15 PM CEST</div>
          <div class="abody ac">
            <div class="atag">Thought Leadership</div>
            <div class="atitle">Five Ways Procurement AI Fails — and the One Architecture That Doesn't</div>
            <div class="aspk">Omid Ghamami · President, PSCM</div>
            <div class="adesc">A practitioner-grounded analysis of the most common patterns of AI failure in procurement — from fragmented point solutions to governance gaps — and the single architectural principle that separates deployments that scale from those that stall.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:35 PM CEST</div>
          <div class="abody">
            <div class="atag">Partner Session · IBM × Zycus</div>
            <div class="atitle">Tailwind in Action: How IBM and Zycus Are Turning Tail Spend into the First Agentic AI Win</div>
            <div class="aspk">Kuntha Shilvanathan · Global Intelligent Procurement Operations Offering Leader, IBM</div>
            <div class="adesc">The first joint fireside from IBM and Zycus on <em>Tailwind</em> — the managed-services-plus-agentic-platform approach to tail spend. What's working across 120+ global clients, where autonomous execution ends and human-in-the-loop begins, and why tail spend is the most pragmatic starting point for CPOs operationalizing Agentic AI in the next 12–18 months.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:55 PM CEST</div>
          <div class="abody">
            <div class="atag">Platform Demo</div>
            <div class="atitle">Merlin Agentic Platform: Intake Orchestration, Autonomous Negotiation &amp; Agentic Sourcing</div>
            <div class="aspk">Devika Sanil · Zycus Pre-Sales Team</div>
            <div class="adesc">A live walkthrough of the Merlin Agentic Platform in a production-grade environment — intelligent intake orchestration, autonomous tail spend negotiation, and Agentic Sourcing. Includes human-in-the-loop controls, policy guardrails, and audit trail.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">1:20 PM CEST</div>
          <div class="abody ac">
            <div class="atag">Practitioner Panel</div>
            <div class="atitle">From Pilot to Production: What It Actually Takes to Deploy Agentic AI at Scale</div>
            <div class="aspk">Peter Scharbert (EY) · David Loseby · Opi Gahunia </div>
            <div class="adesc">Procurement leaders who have crossed from pilot to production share what Agentic AI deployment really looks like — the wins, the unexpected challenges, the stakeholder alignment plays, and the lessons no analyst report can fully capture.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">1:45 PM CEST</div>
          <div class="abody">
            <div class="atag">Live Benchmark Reveal</div>
            <div class="atitle">How Does Your Readiness Score Compare to 3,000+ Global Peers?</div>
            <div class="aspk">Zycus + The Hackett Group</div>
            <div class="adesc">Real-time aggregated readiness scores from the attending CPO cohort — revealed live against the Hackett Index benchmark. See where procurement leaders are strongest and weakest globally, and what to prioritize first.</div>
            <span class="adur">15 min</span>
          </div>
        </div>
          <div style="text-align:center;margin-top:28px;" class="fu">
            <a href="https://media.zycus.com/wp-content/uploads/2026/04/13060340/Zycus_APS2026_Agenda_EMEA.pdf" class="btn btn-primary">Download Full Agenda PDF</a>
          </div>
      </div>
    </div>

    <!-- AMERICAS TAB -->
    <div class="tabp" id="tab-amer">
      <div class="tmeta">13 May 2026 · 11:00 AM ET</div>
      <div class="alist">

        <div class="aitem">
          <div class="atime">11:00 AM ET</div>
          <div class="abody">
            <div class="atag">Host Introduction</div>
            <div class="atitle">Setting the Stage</div>
            <div class="aspk">Arthur Raguette · VP Sales, Zycus</div>
            <div class="adesc">The host sets context for the Summit, walks through the agenda, and welcomes the first speaker to the stage.</div>
            <span class="adur">5 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:05 AM ET</div>
          <div class="abody ac">
            <div class="atag key">Opening Keynote</div>
            <div class="atitle">The Agentic AI Imperative: Why 2026 Is Procurement's Most Consequential Inflection Point</div>
            <div class="aspk">Aatish Dedhia · Founder &amp; CEO, Zycus</div>
            <div class="adesc">Agentic AI is not coming — it is already in production. Aatish sets the scene for why 2026 marks a once-in-a-generation inflection point for procurement, what Zycus's 20+ years of building towards this moment makes possible, and why the leaders who act now will define the new benchmark.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:25 AM ET</div>
          <div class="abody">
            <div class="atag key">Research Keynote · World Premiere</div>
            <div class="atitle">Agentic AI in Procurement Adoption Index 2026: What 250+ CPOs Are Telling Us</div>
            <div class="aspk">Chris Sawchuk · Principal Analyst, The Hackett Group</div>
            <div class="adesc">The first public presentation of the landmark Hackett Group Index — the most comprehensive study of Agentic AI adoption in procurement ever conducted. Where is the real ROI, where are the risks, and which use cases are being prioritized? Live data reveal benchmarked against 250+ global CPOs.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">11:50 AM ET</div>
          <div class="abody ac">
            <div class="atag key">Research Session · First Public Reveal</div>
            <div class="atitle">Don't Delegate AI: What Forrester's Research Tells CPOs About Owning the AI Agenda</div>
            <div class="aspk">Jeffrey Rajamani · Senior Analyst, Forrester</div>
            <div class="adesc">The first public presentation of Forrester's <em>Don't Delegate AI</em> report — commissioned by Zycus. The data-backed case for why enterprises that hand AI strategy to IT or vendors face a measurable value gap, and what CPO-led AI ownership looks like in practice.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:15 PM ET</div>
          <div class="abody ac">
            <div class="atag">Thought Leadership</div>
            <div class="atitle">Five Ways Procurement AI Fails — and the One Architecture That Doesn't</div>
            <div class="aspk">Omid Ghamami · President, PSCM</div>
            <div class="adesc">A practitioner-grounded analysis of the most common patterns of AI failure in procurement — from fragmented point solutions to governance gaps — and the single architectural principle that separates deployments that scale from those that stall.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:35 PM ET</div>
          <div class="abody">
            <div class="atag">Partner Session · IBM × Zycus</div>
            <div class="atitle">Tailwind in Action: How IBM and Zycus Are Turning Tail Spend into the First Agentic AI Win</div>
            <div class="aspk">Kuntha Shilvanathan · Global Intelligent Procurement Operations Offering Leader, IBM</div>
            <div class="adesc">The first joint fireside from IBM and Zycus on <em>Tailwind</em> — the managed-services-plus-agentic-platform approach to tail spend. What's working across 120+ global clients, where autonomous execution ends and human-in-the-loop begins, and why tail spend is the most pragmatic starting point for CPOs operationalizing Agentic AI in the next 12–18 months.</div>
            <span class="adur">20 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">12:55 PM ET</div>
          <div class="abody">
            <div class="atag">Platform Demo</div>
            <div class="atitle">Merlin Agentic Platform: Intake Orchestration, Autonomous Negotiation &amp; Agentic Sourcing</div>
            <div class="aspk">Devika Sanil · Zycus Pre-Sales Team</div>
            <div class="adesc">A live walkthrough of the Merlin Agentic Platform in a production-grade environment — intelligent intake orchestration, autonomous tail spend negotiation, and Agentic Sourcing. Includes human-in-the-loop controls, policy guardrails, and audit trail.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">1:20 PM ET</div>
          <div class="abody ac">
            <div class="atag">Practitioner Panel</div>
            <div class="atitle">From Pilot to Production: What It Actually Takes to Deploy Agentic AI at Scale</div>
            <div class="aspk">Peter Scharbert (EY) · David Loseby · Opi Gahunia</div>
            <div class="adesc">Procurement leaders who have crossed from pilot to production share what Agentic AI deployment really looks like — the wins, the unexpected challenges, the stakeholder alignment plays, and the lessons no analyst report can fully capture.</div>
            <span class="adur">25 min</span>
          </div>
        </div>

        <div class="aitem">
          <div class="atime">1:45 PM ET</div>
          <div class="abody">
            <div class="atag">Live Benchmark Reveal</div>
            <div class="atitle">How Does Your Readiness Score Compare to 3,000+ Global Peers?</div>
            <div class="aspk">Zycus + The Hackett Group</div>
            <div class="adesc">Real-time aggregated readiness scores from the attending CPO cohort — revealed live against the Hackett Index benchmark. See where procurement leaders are strongest and weakest globally, and what to prioritize first.</div>
            <span class="adur">15 min</span>
          </div>
        </div>
             <div style="text-align:center;margin-top:28px;" class="fu">
            <a href="https://media.zycus.com/wp-content/uploads/2026/04/13060344/Zycus_APS2026_Agenda_Americas.pdf" class="btn btn-primary">Download Full Agenda PDF</a>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- ASSESSMENT -->
<section id="assessment" class="section--tight">
  <div class="container">
    <div class="assgrid fu">
      <div class="assleft">
        <div class="eyebrow-d">Free · 5 Minutes · Personalised Report</div>
        <h2 class="assh">Before the Summit:<br>Know Exactly <span style="color:#00f3ff">Where You Stand.</span></h2>
        <p class="assp">Take the free Agentic AI Procurement Readiness Assessment — developed with The Hackett Group — and receive a personalised report benchmarked against 250+ global CPOs. Bring your score to the Summit and see how you compare to 3,000+ fellow attendees in the Live Benchmark Reveal.</p>
        <div class="pills"><span class="pill">Takes 5 minutes</span><span class="pill">Completely free</span><span class="pill">Personalised report emailed within 24 hrs</span><span class="pill">Benchmarked against Hackett Index cohort</span></div>
        <a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment" target="_blank" class="btn btn-light btn-lg">Take the Assessment</a>
      </div>
      <div class="assr">
        <div class="ass-tag">Your Readiness Score</div>
        <div class="ass-big">?</div>
        <div class="ass-sub">Complete the assessment to discover where your organization stands</div>
        <a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment" target="_blank" class="btn btn-light" style="justify-content:center;">Get My Score</a>
      </div>
    </div>
  </div>
</section>

<!-- SPEAKERS -->
<section id="speakers" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">Speakers</div><h2 class="sec-title">Analysts. CPOs. Platform Builders.<br><span class="g">All in One Room.</span></h2></div>
    <div class="spgrid">
      <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2025/11/300aatish-new.png"></div><div class="spn">Aatish Dedhia</div><div class="spr">Founder &amp; CEO</div><div class="spc">Zycus</div><span class="spt">Opening Keynote</span></div>
       <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2025/02/jeffrey-rajamani-1-1.webp"></div><div class="spn">Jeffrey Rajamani</div><div class="spr">Senior Analyst, Strategic Sourcing & Procurement</div><div class="spc">Forrester</div><span class="spt">Research Keynote</span></div>
      <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2024/02/chris-sawchuk.webp"></div><div class="spn">Chris Sawchuk</div><div class="spr">Principal Executive Advisor</div><div class="spc">The Hackett Group</div><span class="spt">Research Keynote</span></div>
      <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2025/11/Peter-Scharbert.jpg"></div><div class="spn">Peter Scharbert</div><div class="spr">Partner</div><div class="spc">EY</div><span class="spt">Practitioner Panel</span></div>
     
     <div class="spcard fu"><div class="avatar"><img src="https://media.zycus.com/wp-content/uploads/2026/04/27070443/Kuntha.jpg"></div><div class="spn">Kuntha Chelvanathan</div><div class="spr">Global Intelligent Procurement Offerings Leader</div><div class="spc">IBM</div></div>
      <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2025/03/omid.webp"></div><div class="spn">Omid Ghamami</div><div class="spr">President</div><div class="spc">Procurement and Supply Chain Management Institute (PSCM)</div><span class="spt">Thought Leader</span></div>
       <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2025/03/David-Loseby.webp"></div><div class="spn">David Loseby</div><div class="spr">Professor of Research Impact in Supply Chain Management</div><div class="spc">Leeds University Business School</div><span class="spt">Practitioner Panel</span></div>
       
      <div class="spcard fu"><div class="avatar"><img src="https://media.zycus.com/wp-content/uploads/2026/04/10105649/opi.webp"></div><div class="spn">Opi Gahunia</div><div class="spr">Global Procurement & Transformation Leader</div><span class="spt">Practitioner Panel</span></div>
      
       <!--<div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2025/08/Shiv-1.webp"></div><div class="spn">Shiv Agarwal</div><div class="spr">Director - Product Management</div><div class="spc">Zycus</div><span class="spt">Platform Demo</span></div>-->
       
       <div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2026/02/devika.webp"></div><div class="spn">Devika Sanil</div><div class="spr">Pre-Sales Team</div><div class="spc">Zycus</div><span class="spt">Platform Demo</span></div>
       
       
       
       <div class="spcard fu"><div class="avatar"><img src="https://media.zycus.com/wp-content/uploads/2026/04/10112329/Arthur.webp"></div><div class="spn">Arthur Raguette</div><div class="spr">VP Sales</div><div class="spc">Zycus</div><span class="spt">Event Host</span></div>
      
      <!--<div class="spcard fu"><div class="avatar"><img src="/wp-content/uploads/2024/10/arthur-1.webp"></div><div class="spn">Arthur Raguette</div><div class="spr">VP - Sales</div><div class="spc">Zycus</div><span class="spt">Thought Leader</span></div>-->
      <!--<div class="spcard tba fu"><div class="tba-ic">👤</div><div class="spn">CPO · Global Enterprise</div><div class="spr">Influencer Session</div><div class="spc">To Be Announced</div></div>
      <div class="spcard tba fu"><div class="tba-ic">👤</div><div class="spn">CPO · Global Enterprise</div><div class="spr">Influencer Session</div><div class="spc">To Be Announced</div></div>
      <div class="spcard fu"><div class="avatar">MZ</div><div class="spn">Zycus Product Team</div><div class="spr">VP Product / Solutions</div><div class="spc">Zycus</div><span class="spt">Platform Demo</span></div>-->
      <div class="spcard tba fu"><div class="tba-ic">+</div><div class="spn">More Speakers</div><div class="spr">Follow Zycus on LinkedIn</div><div class="spc">Reveals weekly</div></div>
    </div>
  </div>
</section>

<!-- REGISTER -->
<section id="register" class="section">
  <div class="container">
    <div class="rgrid">
      <div class="fu">
        <div class="eyebrow">Free Registration</div>
        <h2 class="rh">Your Seat at the Summit That Defines <span class="g">Procurement's Next Era</span></h2>
        <p class="rp">3,000+ procurement leaders. The definitive Agentic AI research. A platform demo. And a readiness score benchmarked against the world's leading CPOs. The only thing missing is you.</p>
        <div class="rperks">
          <div class="rperk"><div class="rpdot">✓</div>First public reveal of Forrester's Don't Delegate AI report — and why CPO ownership of AI is non-negotiable</div>
          <div class="rperk"><div class="rpdot">✓</div>World premiere of the Hackett Group Agentic AI in Procurement Adoption Index 2026</div>
          <div class="rperk"><div class="rpdot">✓</div>Merlin Agentic Platform demo — autonomous negotiation, intake &amp; spend analytics</div>
          <div class="rperk"><div class="rpdot">✓</div>EY enterprise AI adoption playbook</div>
          <div class="rperk"><div class="rpdot">✓</div>Real world perspectives from procurement veterans and thought leaders</div>
          <div class="rperk"><div class="rpdot">✓</div>Live Benchmark Reveal — your score vs. global Hackett Index cohort</div>
          <div class="rperk"><div class="rpdot">✓</div>On-demand replay within 48 hours of the event</div>
          <div class="rperk"><div class="rpdot">✓</div>Virtual Office Hours with Zycus product experts post-event</div>
        </div>
        <div class="pcos">
          <span class="pco-lbl">In Partnership With</span>
          <span class="pco-badge">Forrester</span>
          <span class="pco-badge">The Hackett Group</span>
          <span class="pco-badge">EY</span>
        </div>
      </div>
      <div class="fu">
        <div class="fcard">
          <h3>Register Your Free Seat</h3>
          <p class="fsub">Takes 60 seconds · Instant confirmation · Choose your timezone</p>
           <?php echo do_shortcode('[gravityforms id="389" ajax="true"]'); ?>
          <p class="gf-privacy">By registering you agree to receive event communications from Zycus. Unsubscribe anytime. <a href="https://www.zycus.com/privacy-policy">Privacy Policy</a></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section id="faq" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">FAQ</div><h2 class="sec-title">Frequently Asked Questions</h2></div>
    <div class="faqlist">
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Is this event free to attend?<span class="faqchev">▾</span></button><div class="faqa">Yes — completely free to register and attend across all three timezone sessions. No demo request, trial sign-up, or credit card required.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Which timezone should I register for?<span class="faqchev">▾</span></button><div class="faqa">Register for the session closest to your local time. The full programme runs identically across APAC (10 AM SGT), EMEA &amp; India (11 AM CEST / 2:30 PM IST), and Americas (11 AM ET). You receive a calendar invite with your timezone-specific join link on registration.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Will sessions be available on demand after the event?<span class="faqchev">▾</span></button><div class="faqa">Yes. All recordings will be available for on-demand replay within 48 hours of the final Americas session. Registered attendees receive the replay link by email automatically.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">What is the Agentic AI Readiness Assessment?<span class="faqchev">▾</span></button><div class="faqa">A free, 5-minute benchmarking tool developed in partnership with The Hackett Group. It measures your organisation's readiness across five dimensions and produces a personalised report benchmarked against 250+ CPOs from the global Adoption Index cohort. Complete it before the Summit to participate in the Live Benchmark Reveal.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Who should attend this event?<span class="faqchev">▾</span></button><div class="faqa">CPOs, VP and Director-level procurement leaders, Procurement Operations, Digital Transformation and Technology leaders, CIOs, CFOs, and any senior leader who influences or manages procurement technology investment decisions.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">How is this different from a standard product webinar?<span class="faqchev">▾</span></button><div class="faqa">The Summit is built around two pieces of independent third-party research — Forrester's <em>Don't Delegate AI</em> report and The Hackett Group's Agentic AI Adoption Index 2026. These are the centrepiece. The Merlin demo exists to show specifically how the technology addresses the gaps the research identifies.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Will I be able to speak with Zycus experts after the event?<span class="faqchev">▾</span></button><div class="faqa">Yes. Virtual Office Hours with Zycus product and strategy experts are open post-event. Book a 30-minute session directly from the event platform after registration.</div></div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="footer">
  <div class="container">
    <div class="ftop">
      <div class="fcol"><div class="flogo"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus"></div><p class="ftagline">The Agentic Procurement Summit 2026 · Featuring Forrester &amp; The Hackett Group</p></div>
      <div class="fcol"><h4>Event</h4><ul><li><a href="#about">About</a></li><li><a href="#agenda">Agenda</a></li><li><a href="#speakers">Speakers</a></li><li><a href="#assessment">Readiness Assessment</a></li><li><a href="#register">Register Free</a></li></ul></div>
      <div class="fcol"><h4>Resources</h4><ul><li><a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment" target="_blank">Agentic AI Assessment</a></li><li><a href="https://www.zycus.com/solution/merlin-agentic-ai-platform" target="_blank">Merlin Platform</a></li><li><a href="https://www.zycus.com" target="_blank">Zycus.com</a></li><li><a href="https://www.thehackettgroup.com" target="_blank">The Hackett Group</a></li></ul></div>
      <div class="fcol"><h4>Connect</h4><ul><li><a href="https://www.linkedin.com/company/zycus" target="_blank">LinkedIn</a></li><li><a href="https://www.youtube.com/user/OfficialZycus" target="_blank">YouTube</a></li><li><a href="https://www.zycus.com/contact-us" target="_blank">Contact Zycus</a></li></ul></div>
    </div>
    <div class="fbot">
      <div>© 2026 Zycus Inc. All Rights Reserved.</div>
      <div class="flinks"><a href="https://www.zycus.com/privacy-policy">Privacy Policy</a><a href="https://www.zycus.com/terms-of-use">Terms of Use</a><a href="https://www.zycus.com/cookie-policy">Cookie Policy</a></div>
    </div>
  </div>
</footer>

<script>
window.addEventListener('scroll',()=>{ document.getElementById('nav').classList.toggle('sc',window.scrollY>20); });
function toggleMenu(){ document.getElementById('mob').classList.toggle('open'); }
function switchTab(btn,id){ document.querySelectorAll('.tztab').forEach(t=>t.classList.remove('active')); document.querySelectorAll('.tabp').forEach(p=>p.classList.remove('active')); btn.classList.add('active'); document.getElementById('tab-'+id).classList.add('active'); }
function toggleFaq(btn){ const item=btn.closest('.faqi'); const was=item.classList.contains('open'); document.querySelectorAll('.faqi.open').forEach(i=>i.classList.remove('open')); if(!was) item.classList.add('open'); }
const obs=new IntersectionObserver(entries=>{ entries.forEach(e=>{ if(e.isIntersecting){e.target.classList.add('vis');obs.unobserve(e.target);} }); },{threshold:0.08});
document.querySelectorAll('.fu').forEach(el=>obs.observe(el));
document.querySelectorAll('a[href^="#"]').forEach(a=>{ a.addEventListener('click',function(e){ const id=this.getAttribute('href'); if(id==='#') return; const el=document.querySelector(id); if(el){e.preventDefault();el.scrollIntoView({behavior:'smooth',block:'start'});} }); });
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  fetch("https://ipapi.co/json/")
    .then(res => res.json())
    .then(data => {
      var field = document.getElementById("input_389_36");
      if (field) field.value = data.country_name;
    })
    .catch(() => {});
});
</script>
<?php
ob_start();
wp_footer();
$footer = ob_get_clean();
// Keep only script tags, strip everything else
preg_match_all('/<script[\s\S]*?<\/script>/i', $footer, $matches);
echo implode("\n", $matches[0]);
?>
</body>
</html>
<?php
// get_footer(); // This includes the footer.php file
?>