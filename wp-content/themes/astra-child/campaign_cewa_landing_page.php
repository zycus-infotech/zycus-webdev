<?php
/*
Template Name: CEWA Campaign 
Description: Custom page template for the CEWA × Zycus ANZ Fireside Chat Webinar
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
<!--<title>CEWA's Digital Transformation Journey | Fireside Chat | Zycus ANZ</title>-->
<!--<meta name="description" content="ANZ-exclusive fireside chat with Peter Davis (CEWA) and Julie Tonkin (Zycus). 25 June 2026 · 11 AM AEST. 45 min unscripted conversation + 15 min live Q&A on Agentic AI in procurement. Free.">-->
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
    margin-top: 6px!important;
        text-transform: inherit;
}
#gform_confirmation_message_455{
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

.gchoice_455_31_1{
    display: flex;
    column-gap: 9px;
}
#field_455_31 { border: none; }
#field_455_31 legend{ display: none!important; }

/* ── BUTTONS ── */
.btn {
  display:inline-flex; align-items:center; gap:8px;
  font-family:var(--f) !important; font-size:15px !important;
  font-weight:500 !important; line-height:1em !important;
  border-radius:50px !important; padding:13px 25px !important;
  cursor:pointer; text-decoration:none;
  border-style:solid !important; border-width:2px !important;
  transition:background-color 0.2s, color 0.2s, border-color 0.2s;
  letter-spacing:0.01em;
}
.btn-primary {
  background-color: transparent !important;
  color: #0035af !important; border-color: #0036B0 !important;
}
.btn-primary:hover {
  background-color: #0035af !important;
  color: #fff !important; border-color: #0035af !important;
}
.btn-light {
  background-color: transparent !important;
  color: #fff !important; border-color: #fff !important;
}
.btn-light:hover {
  background-color: #fff !important;
  color: #0035af !important; border-color: #fff !important;
}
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
#nav { position:fixed; top:0; left:0; right:0; z-index:1000; transition:all 0.3s; border-bottom:1px solid transparent; background: #012261; padding: 10px;}
#nav.sc { background:rgba(0,26,94,0.97); backdrop-filter:blur(20px) saturate(180%); border-bottom-color:rgba(255,255,255,0.08); }
.ni { display:flex; align-items:center; justify-content:space-between; height:68px; max-width:1160px; margin:0 auto; padding:0 28px; }
.nl img { height:28px; }
.nn { display:flex; align-items:center; gap:28px; list-style:none; padding-top: 7px; }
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

/* ── HERO (dark) ── */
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

/* ── HERO SPLIT LAYOUT (70/30) ── */
.hsplit {     display: grid;
    grid-template-columns: 66% 29%;
    gap: 30px;
    align-items: start;
    align-content: start;
    justify-content: start;    padding-top: 50px; }
.hleft { min-width:0; }
.hright { min-width:0; }

/* Speaker cards in hero (right side) */
.hsp-wrap { display:flex; flex-direction:column; gap:16px; }
.hsp-label {
  font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase;
  color:var(--z-teal); margin-bottom:4px;
  display:flex; align-items:center; gap:8px;
}
.hsp-label::before { content:""; width:6px; height:6px; border-radius:50%; background:var(--z-teal); flex-shrink:0; }
.hsp-card {
  background:rgba(255,255,255,0.06);
  border:1px solid rgba(255,255,255,0.15);
  border-radius:14px; padding:18px;
  display:flex; align-items:center; gap:14px;
  transition:background 0.25s, border-color 0.25s, transform 0.25s;
  position:relative; overflow:hidden;
}
.hsp-card::before {
  content:""; position:absolute; left:0; top:0; bottom:0; width:3px;
  background:var(--z-gradh);
}
.hsp-card:hover {
  background:rgba(21,193,159,0.08);
  border-color:rgba(0,243,255,0.35);
  transform:translateX(2px);
}
.hsp-avatar {
  width:60px; height:60px; border-radius:50%;
  background:linear-gradient(135deg,#0035af,#0062cc);
  border:2px solid rgba(0,243,255,0.3);
  flex-shrink:0; overflow:hidden;
  display:flex; align-items:center; justify-content:center;
}
.hsp-avatar img { width:100%; height:100%; object-fit:cover; border-radius:50%; }
.hsp-info { min-width:0; flex:1; }
.hsp-name { font-size:15px; font-weight:700; color:#fff; line-height:1.25; margin-bottom:2px; }
.hsp-role { font-size:12px; font-weight:500; color:var(--z-teal); line-height:1.35; margin-bottom:2px; }
.hsp-org { font-size:11px; font-weight:400; color:rgba(255,255,255,0.7); line-height:1.35; }
.hsp-vs {
  text-align:center; font-size:11px; font-weight:700; letter-spacing:0.2em;
  color:rgba(255,255,255,0.5); text-transform:uppercase;
  display:flex; align-items:center; gap:10px; margin:-4px 0;
}
.hsp-vs::before, .hsp-vs::after {
  content:""; flex:1; height:1px; background:rgba(255,255,255,0.12);
}

.hbadge { display:inline-flex; align-items:center; gap:10px; background:rgba(255,191,63,0.1); border:1px solid #00f3ff; border-radius:100px; padding:7px 18px 7px 11px; font-size:13px; font-weight:600; color:#00f3ff; letter-spacing:0.03em; margin-bottom:22px; }
.hbdot { width:7px; height:7px; border-radius:50%; background:var(--z-amber); animation:pulse 2.2s infinite; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.45;transform:scale(1.5)} }
h1.hh { font-size:52px; font-weight:600; line-height:1.07; margin-bottom:18px; letter-spacing:-0.02em; color:#fff; }
.h-sub { font-size:clamp(17px,1.8vw,20px); font-weight:500; color:#00f3ff; margin-bottom:22px; line-height:1.4; }
.ibanner { display:inline-flex; align-items:center; gap:14px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.2); border-radius:12px; padding:20px 20px; margin-bottom:28px; max-width:810px; }
.ib-lbl { font-size:12px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--z-teal); margin-bottom:2px; }
.ib-txt { font-size:18px; font-weight:600; color:#fff; }
.ib-ico { font-size:34px; flex-shrink:0; }
.ib-org { font-size:12px; font-weight:500; color:rgba(255,255,255,0.55); margin-top:4px; }
.hd { font-size:14px; font-weight:400; color:rgba(255,255,255,0.80); line-height:1.6; margin-bottom:28px; }
.hctas { display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:28px; }

/* Event details row — single timezone, 4 attributes */
.edrow { display:grid; grid-template-columns:repeat(4,1fr); gap:12px; }
.edc { background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.12); border-radius:12px; padding:14px 16px; position:relative; overflow:hidden; transition:border-color 0.25s,background 0.25s; }
.edc::before { content:""; position:absolute; top:0; left:0; right:0; height:2px; background:var(--z-gradh); }
.edc:hover { border-color:rgba(21,193,159,0.4); background:rgba(21,193,159,0.06); }
.edr { font-size: 10px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: var(--z-teal); display: flex; flex-direction: row; gap: 6px; }
.edt { font-size:13px; font-weight:600; color:#fff; margin-top:4px; }

/* ── STATS (dark — fireside-specific) ── */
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

/* "What You'll Hear" list — right side of about */
.hearlist { display:flex; flex-direction:column; gap:14px; }
.hearitem { background:#fff; border:1px solid var(--z-border); border-radius:14px; padding:20px 24px; position:relative; overflow:hidden; transition:border-color 0.3s, box-shadow 0.3s; box-shadow:0 2px 12px rgba(0,53,175,0.06); display:flex; align-items:flex-start; gap:16px; }
.hearitem:hover { border-color:rgba(0,53,175,0.3); box-shadow:0 8px 28px rgba(0,53,175,0.1); }
.hearitem-strip { position:absolute; left:0; top:0; bottom:0; width:3px; background:var(--z-gradh); border-radius:14px 0 0 14px; }
.hearitem-num { font-size:22px; font-weight:800; color:#0035af; line-height:1; flex-shrink:0; min-width:32px; }
.hearitem-text { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.6; }
.hearitem-text strong { color:var(--z-text); font-weight:600; }

/* ── WHY ATTEND (light alt bg) ── */
#why { background:var(--z-bg-alt); }
.wgrid { display:grid; grid-template-columns:repeat(2,1fr); gap:20px; }
.wcard { background:#fff; border:1px solid var(--z-border); border-radius:18px; padding:30px; position:relative; overflow:hidden; transition:all 0.3s; }
.wcard:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 10px 32px rgba(0,53,175,0.09); }
.wcard::after { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); opacity:0; transition:opacity 0.3s; border-radius:18px 18px 0 0; }
.wcard:hover::after { opacity:1; }
.wicon { width:48px; height:48px; border-radius:12px; background:linear-gradient(135deg,rgba(0,53,175,0.1),rgba(21,193,159,0.08)); border:1px solid var(--z-border-b); display:flex; align-items:center; justify-content:center; font-size:22px; margin-bottom:16px; }
.wtitle { font-size:18px; font-weight:600; margin-bottom:9px; color:var(--z-text); }
.wbody { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.72; }

/* ── FORMAT BREAKDOWN (white — replaces full agenda) ── */
#format { background:var(--z-bg); }
.fbgrid { display:grid; grid-template-columns:1fr 1fr; gap:24px; max-width:920px; margin:40px auto 0; }
.fbcard { background:#fff; border:1px solid var(--z-border); border-radius:18px; padding:36px 32px; text-align:center; position:relative; overflow:hidden; transition:all 0.3s; }
.fbcard:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 10px 32px rgba(0,53,175,0.09); }
.fbcard::before { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); }
.fbnum { font-size:72px; font-weight:800; line-height:1; color:#0035af; margin-bottom:8px; background:var(--z-grad); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }
.fbunit { font-size:13px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--z-text-muted); margin-bottom:14px; }
.fbtitle { font-size:20px; font-weight:700; margin-bottom:8px; color:var(--z-text); }
.fbdesc { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.65; }

/* ── SPEAKERS (light alt bg) ── */
#speakers { background:var(--z-bg-alt); }
.spgrid-two { display:grid; grid-template-columns:repeat(2,1fr); gap:24px; max-width:880px; margin:40px auto 0; }
.spcard-lg { background:#fff; border:1px solid #00d8f64f; border-radius:18px; padding:25px; transition:all 0.3s; }
.spcard-lg:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 8px 24px rgba(0,53,175,0.08); }
.sphead { display:flex; align-items:center; gap:18px; margin-bottom:5px; padding-bottom:5px; }
.avatar-lg { width:80px; height:80px; border-radius:50%; background:linear-gradient(135deg,#0035af,#0062cc); border:2px solid var(--z-border-b); display:flex; align-items:center; justify-content:center; font-size:24px; font-weight:800; color:#fff; overflow:hidden; flex-shrink:0; }
.avatar-lg img { width:100%; height:100%; object-fit:cover;border-radius:50%; }
.spn-lg { font-size:20px; font-weight:700; margin-bottom:3px; color:var(--z-text); }
.spr-lg { font-size:13px; font-weight:600; color:#0035af; margin-bottom:2px; }
.spc-lg { font-size:13px; font-weight:400; color:var(--z-text-muted); }
.spbio { font-size:14px; font-weight:400; color:var(--z-text-mid); line-height:1.7; }

/* ── QUOTE BAND (dark — Julie's pull quote, replaces the assessment band) ── */
#quote {
  background:linear-gradient(134deg, #001a5e 27%, #0035af 54%, #00f3ff 100%);
  border-top:1px solid rgba(21,193,159,0.2); border-bottom:1px solid rgba(21,193,159,0.2);
  position:relative; overflow:hidden;
}
#quote::before { content:""; position:absolute; right:-220px; top:-220px; width:640px; height:640px; border-radius:50%; background:radial-gradient(circle,rgba(21,193,159,0.1) 0%,transparent 65%); }
.qwrap { position:relative; z-index:2; max-width:840px; margin:0 auto; text-align:center; }
.qmark { font-size:80px; line-height:1; color:#00f3ff; font-family:Georgia,serif; margin-bottom:-10px; }
.qtext { font-size:clamp(20px,2.4vw,28px); font-weight:500; line-height:1.4; color:#fff; font-style:italic; margin-bottom:24px; }
.qcite { font-size:14px; font-weight:600; color:#00f3ff; letter-spacing:0.08em; text-transform:uppercase; }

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
  width:100%; padding:9px 14px; border-radius:50px;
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
.gform_wrapper.gravity-theme .gform_button,
.gform_wrapper.gravity-theme input[type=submit] {
  display:flex; align-items:center; justify-content:center; width:100%;
  font-family:var(--f) !important; font-size:15px !important; font-weight:500 !important;
  padding:10px 25px !important; border-radius:50px !important; cursor:pointer;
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

/* ── FOOTER (dark) ── */
#footer { background:#001a5e; border-top:1px solid rgba(255,255,255,0.08); padding:40px 0 28px; }
.ftop { display:flex; justify-content:space-between; align-items:flex-start; gap:36px; margin-bottom:36px; flex-wrap:wrap; }
.flogo img { height:24px; margin-bottom:8px; }
.ftagline { font-size:12px; font-weight:400; color:var(--z-muted-d); max-width:240px; }
.fcol h4 { font-size:11px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:var(--z-muted-d); margin-bottom:14px; }
.fcol ul { list-style:none; display:flex; flex-direction:column; gap:8px; }
.fcol a { font-size:14px; font-weight:400; color:rgba(255,255,255,0.6); transition:color 0.2s; }
.fcol a:hover { color:#fff; }
.fbot { border-top:1px solid rgba(255,255,255,0.08); padding-top:20px; display:flex; justify-content:space-between; align-items:center; font-size:12px; color:var(--z-muted-d); flex-wrap:wrap; gap:8px; }
.fbot a { color:var(--z-muted-d); transition:color 0.2s; }
.fbot a:hover { color:#fff; }
.flinks { display:flex; gap:16px; }

/* ── RESPONSIVE ── */
@media(max-width:1024px){
  .hsplit { grid-template-columns:1fr; gap:36px; }
  .hright { max-width:520px; }
  h1.hh { font-size:44px; }
}
@media(max-width:960px){
  .agrid,.rgrid { grid-template-columns:1fr; gap:40px; }
  .sgrid { grid-template-columns:repeat(2,1fr); }
  .si:nth-child(2){border-right:none;}
  .si:nth-child(3){border-top:1px solid rgba(255,255,255,0.12);}
  .edrow { grid-template-columns:repeat(2,1fr); }
  .wgrid { grid-template-columns:1fr; }
  .fbgrid { grid-template-columns:1fr; }
  .spgrid-two { grid-template-columns:1fr; }
  .nn,.nav-reg { display:none; }
  .hbg { display:flex; }
}
@media(max-width:600px){
 .fcol{ width: 48%; margin-bottom: 20px; font-size:14px ; }
 .ftagline { font-size: 14px; }
 .fcol h4 { font-size: 13px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; color: #ffff; margin-bottom: 14px; }
 .ftop { gap:10px; }
  .section { padding:48px 0; }
  .sgrid { grid-template-columns:1fr 1fr; }
  .edrow { grid-template-columns:1fr; }
  h1.hh { font-size:32px; }
  .pco-lbl { font-size: 10px; font-weight: 700; width: 100%; letter-spacing: 0.1em; text-transform: uppercase; color: var(--z-text-muted); }
  .sphead { flex-direction:column; align-items:flex-start; gap:14px; }
  .hsp-card { padding:14px; }
  .hsp-avatar { width:52px; height:52px; }
  .hsp-name { font-size:14px; }
  #hero { padding-top: 15px;}
  .h-sub {
    font-size: 16px;}
    .si {
    padding: 6px 6px;}
}

.gform_validation_container,.gform_hidden,li.gfield.gfield_visibility_hidden { display:none !important; visibility:hidden !important; position:absolute !important; left:-9000px !important; }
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
      <li><a href="#why">Why Attend</a></li>
      <li><a href="#format">Format</a></li>
      <li><a href="#speakers">Speakers</a></li>
      <li><a href="#register">Register</a></li>
    </ul>
    <a href="#register" class="btn btn-light nav-reg">Register Now</a>
    <div class="hbg" id="hbg" onclick="toggleMenu()"><span></span><span></span><span></span></div>
  </div>
</nav>
<div class="mob" id="mob">
  <ul>
    <li><a href="#about" onclick="toggleMenu()">About</a></li>
    <li><a href="#why" onclick="toggleMenu()">Why Attend</a></li>
    <li><a href="#format" onclick="toggleMenu()">Format</a></li>
    <li><a href="#speakers" onclick="toggleMenu()">Speakers</a></li>
    <li><a href="#register" onclick="toggleMenu()">Register</a></li>
  </ul>
  <div class="mob-cta"><a href="#register" class="btn btn-light" onclick="toggleMenu()">Register Now</a></div>
</div>

<!-- HERO -->
<section id="hero">
  <div class="hgrid"></div><div class="hga"></div><div class="hgb"></div>
  <div class="container">
    <div class="hc fu">
      <div class="hsplit">
        <!-- LEFT 70% -->
        <div class="hleft">
          <div class="hbadge"><span class="hbdot"></span>ANZ Exclusive · Virtual Fireside Chat </div>
          <h1 class="hh">CEWA's Digital Transformation Journey</h1>
          <p class="h-sub">How Agentic AI is Reshaping Procurement in ANZ — A Candid Practitioner Conversation</p>
          <p class="hd">ANZ procurement leaders are navigating a pivotal moment — pressure to deliver more with less, technology decisions with long-term consequences, and growing expectations around AI adoption. But most of what's available is either global case studies or vendor-led pitches. This is different. Peter Davis, Team Leader Procurement &amp; Contracts at Catholic Education Western Australia, joins Julie Tonkin, Regional VP at Zycus, for an unfiltered conversation about what it actually took to transform procurement at a large, complex ANZ organisation — and how Agentic AI is now reshaping the function from the inside out.</p>
          <!--<div class="hctas">-->
          <!--  <a href="#register" class="btn btn-light btn-lg">Register Free</a>-->
          <!--</div>-->
          <div class="edrow">
            <div class="edc"><div class="edr">📅 Date</div><div class="edt">25 June 2026</div></div>
            <div class="edc"><div class="edr">🕐 Time</div><div class="edt">11:00 AM AEST</div></div>
            <div class="edc"><div class="edr">⏱️ Duration</div><div class="edt">60 Minutes</div></div>
            <div class="edc"><div class="edr">💻 Format</div><div class="edt">Virtual </div></div>
          </div>
        </div>

        <!-- RIGHT 30% — Speakers -->
        <div class="hright">
          <div class="hsp-wrap">
            <div class="hsp-label">In Conversation</div>
            <div class="hsp-card">
              <div class="hsp-avatar"><img src="https://media.zycus.com/wp-content/uploads/2026/05/21122220/Peter-Davis-CEWA.png" alt="Peter Davis"></div>
              <div class="hsp-info">
                <div class="hsp-name">Peter Davis</div>
                <div class="hsp-role">Team Leader, Procurement &amp; Contracts</div>
                <div class="hsp-org">Catholic Education Western Australia</div>
              </div>
            </div>
            <div class="hsp-vs">With</div>
            <div class="hsp-card">
              <div class="hsp-avatar"><img src="https://media.zycus.com/wp-content/uploads/2026/05/19134929/Julie-Tonkin.webp" alt="Julie Tonkin"></div>
              <div class="hsp-info">
                <div class="hsp-name">Julie Tonkin</div>
                <div class="hsp-role">Regional Vice President, ANZ</div>
                <div class="hsp-org">Zycus</div>
              </div>
            </div>
            <div class="hctas">
            <a href="#register" class="btn btn-light btn-lg">Reserve Your Seat</a>
          </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS / EVENT TENETS -->
<div id="stats">
  <div class="container">
    <div class="sgrid">
      <div class="si"><div class="sn">45</div><div class="sl">Minute Fireside Chat</div><div class="ss">Unscripted · Practitioner-led</div></div>
      <div class="si"><div class="sn">15</div><div class="sl">Minute Live Q&amp;A</div><div class="ss">Your questions, answered directly</div></div>
      <div class="si"><div class="sn">1</div><div class="sl">Real Customer Story</div><div class="ss">CEWA — Zycus ANZ customer</div></div>
      <div class="si"><div class="sn">100%</div><div class="sl">ANZ Focused</div><div class="ss">Context built for your region</div></div>
    </div>
  </div>
</div>

<!-- ABOUT -->
<section id="about" class="section">
  <div class="container">
    <div class="agrid">
      <div class="fu">
        <span class="sec-tag">About this Webinar</span>
        <h2 class="ah">The Real Story Behind <span class="g">CEWA's Procurement Transformation</span></h2>
        <p class="ap">If you're a procurement leader evaluating your own digital transformation path, this is the practitioner perspective you've been looking for — not a polished case study, not a vendor pitch. A candid conversation between two leaders who have been at the coalface of procurement transformation in ANZ.</p>
        <div class="aq"><p>"The shift to Agentic AI isn't just about technology — it's about fundamentally rethinking how procurement creates value. CEWA's journey shows what's possible when you combine the right platform with a clear transformation vision."</p><cite>— Julie Tonkin, Regional Vice President, Zycus ANZ</cite></div>
        <div class="chips"><span class="chip">ANZ Exclusive</span><span class="chip">Practitioner-Led</span></div>
      </div>
      <div class="hearlist fu">
        <div class="hearitem">
          <div class="hearitem-strip"></div>
          <div class="hearitem-num">01</div>
          <div class="hearitem-text"><strong>Building the internal case for digital transformation.</strong> What convinced CEWA's leadership and what didn't — and the framing that finally landed.</div>
        </div>
        <div class="hearitem">
          <div class="hearitem-strip"></div>
          <div class="hearitem-num">02</div>
          <div class="hearitem-text"><strong>The technology selection process.</strong> What CEWA evaluated, the criteria that actually mattered in an ANZ context, and why Zycus was selected.</div>
        </div>
        <div class="hearitem">
          <div class="hearitem-strip"></div>
          <div class="hearitem-num">03</div>
          <div class="hearitem-text"><strong>The real challenges of implementation.</strong> Change management in a complex, mission-driven organisation — what went smoothly and what didn't.</div>
        </div>
        <div class="hearitem">
          <div class="hearitem-strip"></div>
          <div class="hearitem-num">04</div>
          <div class="hearitem-text"><strong>How Agentic AI is being applied today.</strong> What autonomous procurement workflows actually look like in practice at CEWA — beyond the buzzwords.</div>
        </div>
        <div class="hearitem">
          <div class="hearitem-strip"></div>
          <div class="hearitem-num">05</div>
          <div class="hearitem-text"><strong>The tangible outcomes.</strong> Real results on savings, cycle times, compliance, and team capacity — with the numbers behind them.</div>
        </div>
        <div class="hearitem">
          <div class="hearitem-strip"></div>
          <div class="hearitem-num">06</div>
          <div class="hearitem-text"><strong>What Peter would do differently.</strong> The honest hindsight — and his advice for ANZ peers starting their own transformation journeys.</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WHY ATTEND -->
<section id="why" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">Why Attend</div><h2 class="sec-title">Built for ANZ Procurement Leaders</h2><p class="sec-sub">Not theory. Not vendor positioning. A practitioner-led conversation grounded in the realities of the ANZ procurement environment.</p></div>
    <div class="wgrid">
      <div class="wcard fu"><div class="wicon">🎯</div><div class="wtitle">Real-World, Not Theoretical</div><p class="wbody">Hear from a practitioner who has lived CEWA's transformation end-to-end — not a consultant describing what should happen in theory, and not a vendor selling a future state.</p></div>
      <div class="wcard fu"><div class="wicon">🌏</div><div class="wtitle">ANZ Context, Not Global Generics</div><p class="wbody">Education sector. Australian procurement environment. ANZ regulatory and stakeholder landscape. This is built for your world — not borrowed from a US or EMEA case study.</p></div>
      <div class="wcard fu"><div class="wicon">🤖</div><div class="wtitle">Agentic AI Through a Practitioner Lens</div><p class="wbody">Not a product demo. A live conversation about where AI is actually delivering value inside a real ANZ procurement function — and where the limits are.</p></div>
      <div class="wcard fu"><div class="wicon">🙋</div><div class="wtitle">Ask Questions You Can't Ask Vendors</div><p class="wbody">15 minutes of live Q&amp;A with a peer who has no vendor agenda. Ask what you really want to know about transformation, AI, change management, or vendor selection.</p></div>
      <div class="wcard fu"><div class="wicon">📋</div><div class="wtitle">Walk Away with a Framework</div><p class="wbody">Actionable takeaways you can apply to your own transformation roadmap — not a brochure, a blueprint. From business case framing to phased rollout to AI adoption.</p></div>
      <div class="wcard fu"><div class="wicon">⏱️</div><div class="wtitle">Efficient Format for Busy Leaders</div><p class="wbody">60 minutes. No fluff. Maximum value for your time — and on-demand access available post-event so you can revisit any moment or share with your team.</p></div>
    </div>
  </div>
</section>

<!-- FORMAT BREAKDOWN -->
<section id="format" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">Event Format</div><h2 class="sec-title">60 Minutes. Two Parts. Zero Fluff.</h2><p class="sec-sub">A focused fireside conversation followed by direct audience Q&amp;A. Designed to fit a busy procurement leader's calendar.</p></div>
    <div class="fbgrid">
      <div class="fbcard fu">
        <div class="fbnum">45</div>
        <div class="fbunit">Minutes</div>
        <div class="fbtitle">Fireside Chat</div>
        <div class="fbdesc">Unscripted conversation between Peter Davis (CEWA) and Julie Tonkin (Zycus). Six themes — from business case to AI adoption to honest hindsight. No slides. No scripts.</div>
      </div>
      <div class="fbcard fu">
        <div class="fbnum">15</div>
        <div class="fbunit">Minutes</div>
        <div class="fbtitle">Live Audience Q&amp;A</div>
        <div class="fbdesc">Direct questions to Peter from fellow ANZ procurement leaders. No vendor filter, no curated questions. The peer-to-peer perspective you can't get anywhere else.</div>
      </div>
    </div>
  </div>
</section>

<!-- SPEAKERS -->
<section id="speakers" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">Your Speakers</div><h2 class="sec-title">A Practitioner. A Partner.<br><span class="g">No Slides. No Scripts.</span></h2><p class="sec-sub">Two leaders who have been at the coalface of procurement transformation in ANZ — in conversation about what's actually working.</p></div>
    <div class="spgrid-two">
      <div class="spcard-lg fu">
        <div class="sphead">
          <div class="avatar-lg"><img src="https://media.zycus.com/wp-content/uploads/2026/05/21122220/Peter-Davis-CEWA.png" alt="Peter Davis"></div>
          <div>
            <div class="spn-lg">Peter Davis</div>
            <div class="spr-lg">Team Leader, Procurement &amp; Contracts</div>
            <div class="spc-lg">Catholic Education Western Australia (CEWA)</div>
          </div>
        </div>
      </div>
      <div class="spcard-lg fu">
        <div class="sphead">
          <div class="avatar-lg"><img src="https://media.zycus.com/wp-content/uploads/2026/05/19134929/Julie-Tonkin.webp" alt="Julie Tonkin"></div>
          <div>
            <div class="spn-lg">Julie Tonkin</div>
            <div class="spr-lg">Regional Vice President, ANZ</div>
            <div class="spc-lg">Zycus</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- REGISTER -->
<section id="register" class="section">
  <div class="container">
    <div class="rgrid">
      <div class="fu">
        <div class="eyebrow">Registration</div>
        <h2 class="rh">Reserve Your Spot at <span class="g">an ANZ-Exclusive Conversation</span></h2>
        <div class="rperks">
          <div class="rperk"><div class="rpdot">✓</div>45-minute unscripted fireside chat with a real ANZ procurement practitioner</div>
          <div class="rperk"><div class="rpdot">✓</div>15 minutes of live, peer-to-peer audience Q&amp;A — no vendor filter</div>
          <div class="rperk"><div class="rpdot">✓</div>Inside view of CEWA's end-to-end digital transformation journey</div>
          <div class="rperk"><div class="rpdot">✓</div>Practical perspective on how Agentic AI is being applied in real ANZ procurement workflows today</div>
          <div class="rperk"><div class="rpdot">✓</div>An honest take on what worked, what didn't, and what Peter would do differently</div>
          <div class="rperk"><div class="rpdot">✓</div>On-demand replay within 48 hours of the live session</div>
        </div>
        <div class="pcos">
          <span class="pco-lbl">Featuring</span>
          <span class="pco-badge">CEWA</span>
          <span class="pco-badge">Zycus</span>
        </div>
      </div>
      <div class="fu">
        <div class="fcard">
          <h3>Register Your Seat</h3>
          <p class="fsub">Takes 60 seconds · Instant confirmation · Limited live spots</p>
           <?php echo do_shortcode('[gravityforms id="455" ajax="true"]'); ?>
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
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Is this webinar free to attend?<span class="faqchev">▾</span></button><div class="faqa">Yes — completely free to register and attend. No demo request, trial sign-up, or credit card required.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">What time is the session in my timezone?<span class="faqchev">▾</span></button><div class="faqa">The webinar runs at 11:00 AM AEST on 25 June 2026. That is 11:00 AM Sydney/Melbourne/Brisbane time, 9:00 AM Perth (AWST), and 1:00 PM Auckland (NZST). You will receive a calendar invite with the correct join link on registration.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Who should attend?<span class="faqchev">▾</span></button><div class="faqa">CPOs, Procurement Directors and Managers, Heads of Sourcing, Procurement Operations and Transformation leaders, CFOs influencing procurement technology decisions, and any senior leader evaluating digital transformation in procurement across the ANZ region.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Will the session be available on demand?<span class="faqchev">▾</span></button><div class="faqa">Yes. The recording will be available for on-demand replay within 48 hours of the live session. Registered attendees receive the replay link by email automatically — even if you can't make the live time, register to get the recording.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">How is this different from a product demo or webinar?<span class="faqchev">▾</span></button><div class="faqa">This is a practitioner-led fireside chat, not a product demo. Peter Davis from CEWA shares his real experience of transforming procurement — what worked, what didn't, what he'd do differently. There are no slides, no scripted product positioning, and a full 15 minutes for direct audience Q&amp;A.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Can I submit questions in advance?<span class="faqchev">▾</span></button><div class="faqa">Yes. After registering, you will receive a confirmation email with the option to submit questions in advance. We prioritise advance-submitted questions during the live Q&amp;A.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Is this only relevant to the education sector?<span class="faqchev">▾</span></button><div class="faqa">No. While CEWA operates in the education sector, the themes — building the internal case, vendor selection, change management, AI adoption in procurement — are universal to any complex, mission-driven, mid-to-large enterprise in the ANZ region.</div></div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="footer">
  <div class="container">
    <div class="ftop">
      <div class="fcol"><div class="flogo"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus"></div><p class="ftagline">CEWA's Digital Transformation Journey · An ANZ-Exclusive Fireside Chat from Zycus</p></div>
      <div class="fcol"><h4>Event</h4><ul><li><a href="#about">About</a></li><li><a href="#why">Why Attend</a></li><li><a href="#format">Format</a></li><li><a href="#speakers">Speakers</a></li><li><a href="#register">Register Now</a></li></ul></div>
      <div class="fcol"><h4>Resources</h4><ul><li><a href="https://www.zycus.com/solution/merlin-agentic-ai-platform" target="_blank">Merlin Agentic AI Platform</a></li><li><a href="https://www.zycus.com" target="_blank">Zycus.com</a></li><li><a href="https://www.zycus.com/customer-stories" target="_blank">Customer Stories</a></li></ul></div>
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
      var field = document.getElementById("input_455_36");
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
// get_footer();
?>