<?php
/*
Template Name: Agentic AI Webinar
Description: Custom page template for Zycus Use Cases hub/listing
*/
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

// Enqueue Gravity Forms scripts/styles for AJAX submission and confirmation handling
if (function_exists('gravity_form_enqueue_scripts')) {
    gravity_form_enqueue_scripts(443, true);
    gravity_form_enqueue_scripts(444, true);
    gravity_form_enqueue_scripts(445, true);
    gravity_form_enqueue_scripts(446, true);
    gravity_form_enqueue_scripts(447, true);
    gravity_form_enqueue_scripts(448, true);
    gravity_form_enqueue_scripts(452, true);
    gravity_form_enqueue_scripts(453, true);
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>The Agentic AI Procurement Summit 2026 — On-Demand | Zycus × The Hackett Group</title>
<meta name="description" content="Watch all 8 sessions from The Agentic AI Procurement Summit 2026 on demand. Forrester Don't Delegate AI premiere, Hackett Adoption Index, Merlin platform demo, EY + IBM sessions. Free access for procurement leaders.">

<!-- Open Graph -->
<meta property="og:title" content="The Agentic AI Procurement Summit 2026 — On-Demand">
<meta property="og:description" content="8 sessions. Two world-premiere research reports from Forrester & The Hackett Group. Watch on demand, free.">
<meta property="og:type" content="website">
<meta property="og:image" content="https://media.zycus.com/wp-content/uploads/aps-2026-ondemand-og.jpg">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

<!-- VideoObject Schema for all sessions - improves SEO/AEO/GEO -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "ItemList",
  "name": "Agentic AI Procurement Summit 2026 — On-Demand Sessions",
  "itemListElement": [
    {"@type":"VideoObject","name":"Setting the Stage","description":"Host introduction to the Agentic AI Procurement Summit 2026 by Arthur Raguette, VP Sales, Zycus.","thumbnailUrl":"https://media.zycus.com/aps2026/session-01-thumb.jpg","uploadDate":"2026-05-13","duration":"PT5M","contentUrl":"https://www.zycus.com/aps-2026-on-demand#session-01"},
    {"@type":"VideoObject","name":"The Agentic AI Imperative","description":"Opening keynote by Aatish Dedhia, Founder & CEO, Zycus, on why 2026 is procurement's most consequential inflection point.","thumbnailUrl":"https://media.zycus.com/aps2026/session-02-thumb.jpg","uploadDate":"2026-05-13","duration":"PT20M"},
    {"@type":"VideoObject","name":"Agentic AI in Procurement Adoption Index 2026","description":"World premiere of The Hackett Group's research on what 250+ CPOs are telling us about Agentic AI in procurement.","thumbnailUrl":"https://media.zycus.com/wp-content/uploads/2026/05/15100119/thumbnail.jpg","uploadDate":"2026-05-13","duration":"PT25M"},
    {"@type":"VideoObject","name":"Don't Delegate AI","description":"Forrester research premiere by Jeffrey Rajamani on why CPO ownership of AI outperforms delegation.","thumbnailUrl":"https://media.zycus.com/wp-content/uploads/2026/05/15100119/thumbnail.jpg","uploadDate":"2026-05-13","duration":"PT20M"}
  ]
}
</script>

<style>
/* ── Zycus Brand Tokens (matched to landing page) ── */
:root {
  --z-blue:       #0035af;
  --z-blue-dark:  #001a5e;
  --z-teal:       #00F3FF;
  --z-amber:      #FFBF3F;
  --z-white:      #FFFFFF;

  --z-bg:         #ffffff;
  --z-bg-alt:     #f4f7fd;
  --z-bg-card:    #ffffff;

  --z-text:       #0d1a35;
  --z-text-mid:   #2d2d2d;
  --z-text-muted: #2d2d2d;

  --z-border:     #dce6f7;
  --z-border-b:   rgba(0,53,175,0.18);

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
.container { max-width:1240px; margin:0 auto; padding:0 28px; }
.container-wide { max-width:1240px; margin:0 auto; padding:0 28px; }
.section { padding:var(--sec) 0; }
.section--tight { padding:var(--sec-tight) 0; }
.g { background:var(--z-grad); -webkit-background-clip:text; -webkit-text-fill-color:transparent; background-clip:text; }

/* hide stock Zycus header/footer when embedded in WP template */
div#new_zycus_header { padding-left: 0; padding-right: 0; display: none; }
.new_zyucs_designs .ekit-template-content-footer {
  max-width: 100%; background-color: #F8F9FA; display: none;
}

/* ── BUTTONS ── */
.btn {
  display:inline-flex; align-items:center; gap:8px;
  font-family:var(--f) !important; font-size:15px !important;
  font-weight:500 !important; line-height:1em !important;
  border-radius:50px !important; padding:17px 25px !important;
  cursor:pointer; text-decoration:none;
  border-style:solid !important; border-width:2px !important;
  transition:background-color 0.2s, color 0.2s, border-color 0.2s, transform 0.2s, box-shadow 0.2s;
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
.btn-solid {
  background:#0035af !important; color:#fff !important; border-color:#0035af !important;
}
.btn-solid:hover {
  background:#001a5e !important; border-color:#001a5e !important;
}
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
  border:1px solid rgba(0,243,255,0.3); border-radius:100px; margin-bottom:20px;
  background:rgba(0,243,255,0.07);
}
.eyebrow-d::before { content:""; width:6px; height:6px; border-radius:50%; background:var(--z-teal); flex-shrink:0; }
.sec-title { font-size:clamp(28px,3.2vw,42px); font-weight:700; line-height:1.15; margin-bottom:14px; color:var(--z-text); }
.sec-sub { font-size:17px; font-weight:400; color:var(--z-text-mid); max-width:640px; margin:0 auto; }
.sec-hdr { text-align:center; margin-bottom:40px; }
.fu { opacity:0; transform:translateY(24px); transition:opacity 0.6s ease, transform 0.6s ease; }
.fu.vis { opacity:1; transform:translateY(0); }

/* ── NAVBAR ── */
#nav { position:fixed; top:0; left:0; right:0; z-index:1000; transition:all 0.3s; border-bottom:1px solid transparent; background: #012261; padding: 10px; }
#nav.sc { background:rgba(0,26,94,0.97); backdrop-filter:blur(20px) saturate(180%); border-bottom-color:rgba(255,255,255,0.08); }
.ni { display:flex; align-items:center; justify-content:space-between; height:68px; max-width:1160px; margin:0 auto; padding:0 28px; }
.nl img { height:28px; }
.nn { display:flex; align-items:center; gap:28px; list-style:none; padding-top: 3px; }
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
  position:relative; overflow:hidden;
  display:flex; align-items:center; padding-top:108px; padding-bottom:72px;
  background: #001a5e;
}
.hgrid {
  position:absolute; inset:0;
  background-image:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);
  background-size:56px 56px;
  mask-image:radial-gradient(ellipse 120% 95% at 50% 0%,black 15%,transparent 72%);
}
.hga { position:absolute; width:700px; height:700px; border-radius:50%; background:radial-gradient(circle,rgba(0,243,255,0.12) 0%,transparent 68%); top:-250px; right:-150px; pointer-events:none; }
.hgb { position:absolute; width:500px; height:500px; border-radius:50%; background:radial-gradient(circle,rgba(0,26,94,0.4) 0%,transparent 68%); bottom:-100px; left:-150px; pointer-events:none; }
.hc { position:relative; z-index:2; }
.hgrid-content { display:grid; grid-template-columns: 1.2fr 1fr; gap:64px; align-items:center; }

.hbadge { display:inline-flex; align-items:center; gap:10px; background:rgba(0,243,255,0.08); border:1px solid #00f3ff; border-radius:100px; padding:7px 18px 7px 12px; font-size:13px; font-weight:600; color:#00f3ff; letter-spacing:0.03em; margin-bottom:22px; }
.hbdot { width:7px; height:7px; border-radius:50%; background:var(--z-teal); animation:pulse 2.2s infinite; }
@keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.45;transform:scale(1.5)} }

h1.hh { font-size:48px; font-weight:600; line-height:1.17; padding-bottom:18px; max-width:100%; letter-spacing:-0.01em; color:#fff; }
h1.hh em { font-style:normal; color:var(--z-teal); }
.hd { font-size:17px; font-weight:400; color:rgba(255,255,255,0.80); line-height:1.8; max-width:560px; margin-bottom:28px; }
.hctas { display:flex; align-items:center; gap:14px; flex-wrap:wrap; margin-bottom:28px; }

.h-meta { display:flex; flex-wrap:wrap; gap:24px; padding-top:24px; border-top:1px solid rgba(255,255,255,0.12); }
.h-metaitem { display:flex; flex-direction:column; gap:3px; }
.h-meta-num { font-size:24px; font-weight:800; color:#fff; line-height:1; }
.h-meta-lbl { font-size:11px; font-weight:600; letter-spacing:0.1em; text-transform:uppercase; color:rgba(255,255,255,0.6); }

/* Featured player in hero */
.hero-player {
  background:rgba(255,255,255,0.04); border:1px solid rgba(255,255,255,0.12);
  border-radius:18px; padding:14px; position:relative;
  box-shadow:0 24px 60px rgba(0,0,0,0.35);    margin-top: -100px;
}
.hero-player::before { content:""; position:absolute; top:0; left:0; right:0; height:12px; background:var(--z-gradh); border-radius:20px 30px 0 0; }
.hp-frame {
  position:relative; border-radius:12px; overflow:hidden; aspect-ratio:16/9;
  background:#000;
}
.hp-poster {
  position:absolute; inset:0; background-size:cover; background-position:center;
  background-image: linear-gradient(135deg, rgba(0,26,94,0.55), rgba(0,53,175,0.55)), url('https://media.zycus.com/wp-content/uploads/2026/05/18115249/agentic-ai.png');
  display:flex; align-items:center; justify-content:center;
  cursor:pointer; transition: filter 0.25s;
}
.hp-poster:hover { filter:brightness(1.08); }
.hp-play {
  width:50px; height:50px; border-radius:50%;
  background:rgba(0,243,255,0.92); display:flex; align-items:center; justify-content:center;
  box-shadow:0 12px 32px rgba(0,243,255,0.4);
  transition:transform 0.25s;
}
.hp-poster:hover .hp-play { transform:scale(1.07); }
.hp-play svg { width:34px; height:34px; fill:#001a5e; margin-left:5px; }
.hp-tag {
  position:absolute; top:14px; left:14px;
  background:rgba(0,26,94,0.85); color:var(--z-teal);
  font-size:10px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase;
  padding:5px 11px; border-radius:100px;
  border:1px solid rgba(0,243,255,0.4);
}
.hp-dur {
  position:absolute; bottom:14px; right:14px;
  background:rgba(0,0,0,0.7); color:#fff;
  font-size:12px; font-weight:600;
  padding:4px 10px; border-radius:6px;
}
.hp-meta { padding:14px 6px 4px; }
.hp-meta-tag { font-size:11px; font-weight:700; letter-spacing:0em; text-transform:uppercase; color:var(--z-teal); margin-bottom:6px; }
.hp-meta-title { font-size:18px; font-weight:700; color:#fff; line-height:1.3; margin-bottom:6px; }
.hp-meta-spk { font-size:13px; color:rgba(255,255,255,0.7); font-style:italic; }

/* ── LOGOS BAR ── */
#logos { background:#fff; border-top:1px solid var(--z-border); border-bottom:1px solid var(--z-border); padding:36px 0; }
.logos-inner { display:flex; align-items:flex-start; justify-content:center; flex-wrap:wrap; }
.logo-sep { width:1px; height:48px; background:var(--z-border); margin:0 48px; }
.logo-group { display:flex; flex-direction:column; align-items:center; gap:8px; }
.logo-lbl { font-size:10px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--z-text-muted); }
.logo-img img { height:33px; width:auto; }
.logo-text { font-size:22px; font-weight:700; color:var(--z-text); letter-spacing:0.02em; }

/* ── STATS (dark) ── */
#stats { background:linear-gradient(135deg, #001a5e 0%, #0035af 100%); border-bottom:1px solid rgba(255,255,255,0.07); padding:40px 0; }
.sgrid { display:grid; grid-template-columns:repeat(4,1fr); }
.si { text-align:center; padding:14px 18px; border-right:1px solid rgba(255,255,255,0.12); }
.si:last-child { border-right:none; }
.sn { font-size:48px; font-weight:800; line-height:1; margin-bottom:5px; color:#fff; }
.sl { font-size:13px; font-weight:600; color:#fff; margin-bottom:3px; }
.ss { font-size:12px; font-weight:400; color:rgba(255,255,255,0.6); }

/* ── FILTERS / TABS ── */
#sessions { background:var(--z-bg); }
.filter-bar {
  display:flex; align-items:center; justify-content:space-between;
  gap:16px; flex-wrap:wrap; margin-bottom:36px;
}
.fchips { display:flex; gap:8px; flex-wrap:wrap; background:var(--z-bg-alt); border:1px solid var(--z-border); border-radius:12px; padding:5px; }
.fchip {
  padding:9px 16px; border-radius:9px; font-size:13px; font-weight:600;
  cursor:pointer; color:var(--z-text-muted); background:none; border:none;
  font-family:var(--f); transition:all 0.25s; white-space:nowrap;
}
.fchip.active { background:var(--z-gradh); color:#fff; }
.fchip:hover:not(.active) { color:var(--z-text); }
.fcount {
  font-size:13px; color:var(--z-text-muted); font-weight:500;
}
.fcount strong { color:#0035af; font-weight:700; }

/* ── SESSION GRID ── */
.sessions-grid {
  display:grid; grid-template-columns:repeat(3, 1fr); gap:22px;
}
.scard {
  background:#fff; border:1px solid var(--z-border); border-radius:18px;
  overflow:hidden; transition:all 0.3s;
  display:flex; flex-direction:column;
  box-shadow:0 2px 12px rgba(0,53,175,0.04);
}
.scard:hover {
  border-color:rgba(0,53,175,0.3); transform:translateY(-4px);
  box-shadow:0 14px 36px rgba(0,53,175,0.12);
}
.s-thumb {
  position:relative; aspect-ratio:16/9; overflow:hidden;
  background:linear-gradient(135deg,#001a5e,#0035af);
  cursor:pointer;
}
.s-thumb-img {
  position:absolute; inset:0;
  background-size:cover; background-position:center;
  opacity:0.85; transition:opacity 0.25s, transform 0.5s;
}
.s-thumb:hover .s-thumb-img { opacity:1; transform:scale(1.04); }
.s-thumb-grid {
  position:absolute; inset:0;
  background-image:linear-gradient(rgba(255,255,255,0.05) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.05) 1px,transparent 1px);
  background-size:36px 36px;
  mask-image:radial-gradient(ellipse 120% 95% at 50% 0%,black 15%,transparent 72%);
}
.s-thumb-overlay {
  position:absolute; inset:0;
  /*background:linear-gradient(180deg, transparent 0%, transparent 50%, rgba(0,26,94,0.85) 100%);*/
}
.s-play {
  position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
  width:45px; height:45px; border-radius:50%;
  background:rgba(0,243,255,0.92);
  display:flex; align-items:center; justify-content:center;
  box-shadow:0 8px 24px rgba(0,243,255,0.4);
  transition:transform 0.25s;
}
.s-thumb:hover .s-play { transform:translate(-50%,-50%) scale(1.1); }
.s-play svg { width:24px; height:24px; fill:#001a5e; margin-left:3px; }
.s-tag {
  position:absolute; top:6px; right:12px;
  font-size:10px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase;
  padding:4px 9px; border-radius:100px;
  background:rgba(0,26,94,0.85); color:var(--z-teal);
  border:1px solid rgba(0,243,255,0.4);
}
.s-tag.demo { color:var(--z-amber); border-color:rgba(255,191,63,0.5); }
.s-tag.partner { color:#fff; border-color:rgba(255,255,255,0.4); }
.s-dur {
  position:absolute; bottom:3px; right:12px;
  background:rgb(37 99 235 / 77%); color:#fff;
  font-size:11px; font-weight:500;
  padding:3px 9px; border-radius:6px;
}
.s-body {
  padding:22px 22px 24px;
  display:flex; flex-direction:column; flex:1;
}
.s-title {
  font-size:16px; font-weight:700; color:var(--z-text);
  line-height:1.35; margin-bottom:8px;    min-height: 65px;
}
.s-spk {
  font-size:13px; color:#0035af; font-weight:500;
  margin-bottom:6px;
}
.s-org {
  font-size:12px; color:var(--z-text-muted); margin-bottom:14px;
}
/* ── Speaker block with avatar (matches reference image) ── */
.s-speaker {
  display:flex; align-items:center; gap:12px;
  margin-bottom:14px; padding-top:4px;
}
.s-avatar {
  width:42px; height:42px; border-radius:50%;
  flex-shrink:0; overflow:hidden;
  background:#0d1a35;
  border:2px solid var(--z-teal);
  display:flex; align-items:center; justify-content:center;
  font-size:13px; font-weight:700; color:var(--z-teal);
  letter-spacing:0.02em;
}
.s-avatar img {
  width:100%; height:100%; object-fit:cover; display:block;
}
.s-speaker-meta { display:flex; flex-direction:column; gap:2px; min-width:0; flex:1; }
.s-speaker-name {
  font-size:14px; font-weight:700; color:var(--z-text);
  line-height:1.3;
}
.s-speaker-org {
  font-size:12px; color:var(--z-text-muted);
  line-height:1.4;
}
/* Multi-speaker (panel) variant — stacked avatars */
.s-speaker.multi .s-avatar { margin-right:-10px; }
.s-speaker.multi .s-avatar:last-of-type { margin-right:8px; }
.s-desc {
  font-size:13px; color:var(--z-text-mid); line-height:1.6;
  margin-bottom:18px; flex:1;
}
.s-cta {
      display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 1.5px solid #0036b0 !important;
    color: #0036b0;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 20px;
    border-radius: 100px;
    cursor: pointer;
    transition: background 0.18s, color 0.18s;
    letter-spacing: 0.01em;
    inline-size: fit-content;
}
/*.s-cta::after { content:"→"; transition:transform 0.2s; }*/
 .s-cta:hover {     background: #0036b0;
    color: #ffffff;
    border: 1.5px solid #0036b0; } 
/*.s-cta:hover::after { transform:translateX(3px); }*/

/* Special card style for featured/keynote */
.scard.featured { border-color:rgba(0,243,255,0.4); }
.scard.featured::before { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); z-index:1; }

/* ── RESEARCH REPORT BAND ── */
#research {
  background:linear-gradient(134deg, #001a5e 27%, #0035af 54%, #00f3ff 100%);
  position:relative; overflow:hidden;
}
#research::before { content:""; position:absolute; right:-220px; top:-220px; width:640px; height:640px; border-radius:50%; background:radial-gradient(circle,rgba(0,243,255,0.1) 0%,transparent 65%); }
.rgrid2 { display:flex; align-items:center; justify-content:space-between; gap:40px; position:relative; z-index:2; }
.rleft { flex:1; }
.rh2 { font-size:clamp(24px,2.8vw,36px); font-weight:700; line-height:1.2; margin-bottom:14px; color:#fff; }
.rp2 { font-size:15px; font-weight:400; color:var(--z-body-d); line-height:1.8; margin-bottom:20px; max-width:560px; }
.rpills { display:flex; flex-wrap:wrap; gap:9px; margin-bottom:26px; }
.rpill { display:inline-flex; align-items:center; gap:6px; background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15); border-radius:100px; padding:5px 13px; font-size:13px; font-weight:500; color:#fff; }
.rpill::before { content:"✓"; color:var(--z-teal); font-weight:700; }
.rcard {
  background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.15);
  border-radius:18px; padding:30px; min-width:300px; max-width:340px;
  text-align:center; flex-shrink:0;
}
.rcover {
  width:170px; height:220px; margin:0 auto 18px;
  background:linear-gradient(160deg,#001a5e 0%,#0035af 60%,#00f3ff 100%);
  border-radius:10px; box-shadow:0 12px 32px rgba(0,0,0,0.3);
  display:flex; flex-direction:column; justify-content:space-between; padding:18px 16px;
  position:relative; overflow:hidden;
}
.rcover::after { content:""; position:absolute; top:0; right:0; bottom:0; left:0;
  background:linear-gradient(rgba(255,255,255,0.04) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.04) 1px,transparent 1px);
  background-size:24px 24px;
}
.rcover-tag { font-size:9px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--z-teal); position:relative; z-index:1; }
.rcover-h { font-size:14px; font-weight:700; color:#fff; line-height:1.25; position:relative; z-index:1; }
.rcover-foot { font-size:9px; color:rgba(255,255,255,0.7); font-weight:600; position:relative; z-index:1; letter-spacing:0.06em; }
.rcard h4 { font-size:18px; font-weight:700; color:#fff; margin-bottom:7px; }
.rcard p { font-size:13px; color:var(--z-body-d); margin-bottom:18px; line-height:1.6; }

/* Two research report cards side by side */
.research-2col { display:grid; grid-template-columns:1fr 1fr; gap:24px; position:relative; z-index:2; }
.rrcard {
  background:rgba(255,255,255,0.06); border:1px solid rgba(255,255,255,0.15);
  border-radius:18px; padding:34px 30px; display:flex; flex-direction:column;
  align-items:center; text-align:center;
}
.rrcard .rcover { margin-bottom:22px; }
.rr-coverimg {
  width:100%; max-width:420px; margin:0 auto 22px;
  border-radius:10px; overflow:hidden;
  box-shadow:0 14px 36px rgba(0,0,0,0.35);
  border:1px solid rgba(255,255,255,0.12);
  display:block;
}
.rr-coverimg img { width:100%; height:auto; display:block; }
.rr-tag { font-size:10px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:var(--z-teal); margin-bottom:8px; }
.rr-title { font-size:20px; font-weight:700; color:#fff; line-height:1.25; margin-bottom:8px; }
.rr-by { font-size:13px; font-weight:600; color:var(--z-body-d); margin-bottom:12px; }
.rr-desc { font-size:13px; color:var(--z-body-d); line-height:1.6; margin-bottom:20px; flex:1; }
.rrcard .btn { width:100%; justify-content:center;    inline-size: fit-content; }

/* ── RESOURCES GRID ── */
#resources { background:var(--z-bg-alt); }
.res-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:18px; margin-top:36px; }
.res-card {
  background:#fff; border:1px solid var(--z-border); border-radius:16px;
  padding:26px 24px; position:relative; transition:all 0.3s;
}
.res-card:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 10px 28px rgba(0,53,175,0.08); }
.res-card::after { content:""; position:absolute; top:0; left:0; right:0; height:10px; background:var(--z-gradh); opacity:0; transition:opacity 0.3s; border-radius:16px 16px 0 0; }
.res-card:hover::after { opacity:1; }
.res-icon {
  width:46px; height:46px; border-radius:10px;
  background:linear-gradient(135deg,rgba(0,53,175,0.1),rgba(0,243,255,0.08));
  border:1px solid var(--z-border-b);
  display:flex; align-items:center; justify-content:center;
  font-size:20px; margin-bottom:14px;
}
.res-tag { font-size:10px; font-weight:700; letter-spacing:0.12em; text-transform:uppercase; color:#0035af; margin-bottom:6px; }
.res-title { font-size:16px; font-weight:600; color:var(--z-text); margin-bottom:7px; line-height:1.3; }
.res-desc { font-size:13px; color:var(--z-text-mid); line-height:1.6; margin-bottom:14px;    min-height: 65px; }
.res-cta {   display: inline-flex;
    align-items: center;
    gap: 8px;
    background: transparent;
    border: 1.5px solid #0036b0 !important;
    color: #0036b0;
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 600;
    padding: 7px 20px;
    border-radius: 100px;
    cursor: pointer;
    transition: background 0.18s, color 0.18s;
    letter-spacing: 0.01em;
  
    inline-size: fit-content; }
/*.res-cta::after { content:"→"; transition:transform 0.2s; }*/
.res-cta:hover{     background: #0036b0;
    color: #ffffff;
    border: 1.5px solid #0036b0; }

/* ── NEXT-STEP CTA BAND ── */
#next-steps { background:#fff; }
.ns-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:18px; margin-top:36px; }
.ns-card {
  border:1px solid var(--z-border); border-radius:18px;
  padding:32px 28px; position:relative; transition:all 0.3s;
  background:#fff;
}
.ns-card:hover { border-color:rgba(0,53,175,0.3); transform:translateY(-3px); box-shadow:0 10px 28px rgba(0,53,175,0.09); }
.ns-card.dark {
  background:linear-gradient(135deg,#001a5e,#0035af); border-color:transparent; color:#fff;
}
.ns-card.dark .ns-title { color:#fff; }
.ns-card.dark .ns-desc { color:rgba(255,255,255,0.8); }
.ns-num {
  width:36px; height:36px; border-radius:50%;
  background:var(--z-teal); color:#001a5e;
  display:flex; align-items:center; justify-content:center;
  font-size:14px; font-weight:800; margin-bottom:16px;
}
.ns-card.dark .ns-num { background:var(--z-teal); color:#001a5e; }
.ns-title { font-size:19px; font-weight:700; color:var(--z-text); margin-bottom:9px; line-height:1.3; }
.ns-desc { font-size:14px; color:var(--z-text-mid); line-height:1.65; margin-bottom:18px; }

/* ── PARTNER BAND ── */
#partners-band { background:var(--z-bg-alt); padding:48px 0; border-top:1px solid var(--z-border); border-bottom:1px solid var(--z-border); }
.pb-hdr { text-align:center; margin-bottom:30px; }
.pb-eyebrow { font-size:11px; font-weight:700; letter-spacing:0.15em; text-transform:uppercase; color:var(--z-text-muted); margin-bottom:10px; }
.pb-title { font-size:24px; font-weight:700; color:var(--z-text); }
.pb-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
.pb-card {
  background:#fff; border:1px solid var(--z-border); border-radius:14px;
  padding:24px; text-align:center; transition:all 0.25s;
}
.pb-card:hover { border-color:rgba(0,53,175,0.3); box-shadow:0 6px 18px rgba(0,53,175,0.06); }
.pb-logo {
  height:42px; display:flex; align-items:center; justify-content:center; margin-bottom:14px;
}
.pb-logo img { height:32px; width:auto; }
.pb-logo .pb-txt { font-size:18px; font-weight:800; color:#0035af; letter-spacing:0.02em; }
.pb-role { font-size:11px; font-weight:700; letter-spacing:0.1em; text-transform:uppercase; color:var(--z-text-muted); margin-bottom:6px; }
.pb-desc { font-size:13px; color:var(--z-text-mid); line-height:1.55; }

/* ── FAQ ── */
#faq { background:var(--z-bg); }
.faqlist { max-width:760px; margin:40px auto 0; }
.faqi { border-bottom:1px solid var(--z-border); }
.faqq { width:100%; text-align:left; background:none; border:none; color:var(--z-text); font-family:var(--f); font-size:16px; font-weight:600; padding:20px 0; cursor:pointer; display:flex; justify-content:space-between; align-items:center; gap:12px; transition:color 0.2s; }
.faqq:hover { color:#0035af; }
.faqchev { width:26px; height:26px; border-radius:50%; background:var(--z-border); display:flex; align-items:center; justify-content:center; font-size:12px; flex-shrink:0; transition:transform 0.3s,background 0.3s; color:var(--z-text-mid); }
.faqi.open .faqchev { transform:rotate(180deg); background:rgba(0,53,175,0.1); color:#0035af; }
.faqa { display:none; padding:0 0 20px; font-size:15px; font-weight:400; color:var(--z-text-mid); line-height:1.8; }
.faqi.open .faqa { display:block; }

/* ── FOOTER ── */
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

/* ── GENERIC GATE MODAL (legacy — used only for downloads) ── */
.gate-overlay {
  position:fixed; inset:0; background:rgba(0,15,45,0.85); backdrop-filter:blur(6px);
  z-index:9999; display:none; align-items:center; justify-content:center;
  padding:24px; opacity:0; transition:opacity 0.25s;
}
.gate-overlay.open { display:flex; opacity:1; }
.gate-modal {
  background:#fff; border-radius:20px; max-width:520px; width:100%;
  padding:36px 36px 32px; position:relative;
  box-shadow:0 32px 80px rgba(0,0,0,0.4);
  max-height:90vh; overflow-y:auto;
}
.gate-modal::before { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); border-radius:20px 20px 0 0; }
.gate-close {
  position:absolute; top:14px; right:14px;
  width:32px; height:32px; border-radius:50%;
  background:var(--z-bg-alt); border:none; cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  font-size:18px; color:var(--z-text-mid);
  transition:background 0.2s, color 0.2s;
  z-index:2;
}
.gate-close:hover { background:#0035af; color:#fff; }
.gate-eyebrow { font-size:11px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:#0035af; margin-bottom:10px; }
.gate-title { font-size:22px; font-weight:700; color:var(--z-text); line-height:1.25; margin-bottom:8px; }
.gate-sub { font-size:14px; color:var(--z-text-mid); margin-bottom:22px; line-height:1.6; }
.gate-form { display:flex; flex-direction:column; gap:13px; }
.gate-form label { font-size:11px; font-weight:700; letter-spacing:0.07em; text-transform:uppercase; color:#0035af; margin-bottom:5px; display:block; }
.gate-form input, .gate-form select {
  width:100%; padding:11px 14px; border-radius:50px;
  border:1.5px solid var(--z-border-b);
  background:#f8faff; color:var(--z-text);
  font-family:var(--f); font-size:14px; font-weight:400;
  transition:border-color 0.2s, background 0.2s, box-shadow 0.2s;
  -webkit-appearance:none;
}
.gate-form input:focus, .gate-form select:focus {
  outline:none; border-color:#0035af; background:#fff;
  box-shadow:0 0 0 3px rgba(0,53,175,0.1);
}
.gate-row { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.gate-consent { display:flex; align-items:flex-start; gap:10px; margin-top:6px; }
.gate-consent input { width:16px; height:16px; margin-top:3px; accent-color:#0035af; flex-shrink:0; }
.gate-consent label { font-size:12px; color:var(--z-text-mid); letter-spacing:normal; text-transform:none; font-weight:400; line-height:1.5; }
.gate-submit {
  width:100%; padding:15px 25px !important; border-radius:50px;
  background:#0035af; color:#fff; border:2px solid #0035af;
  font-family:var(--f); font-size:15px; font-weight:500;
  cursor:pointer; transition:all 0.2s; margin-top:8px;
}
.gate-submit:hover { background:#001a5e; border-color:#001a5e; }
.gate-foot { font-size:11px; color:var(--z-text-muted); text-align:center; margin-top:14px; }
.gate-foot a { color:#0035af; }

/* ── GRAVITY FORMS MODAL (per-session gate) ── */
.gf-overlay {
  position:fixed; inset:0; background:rgba(0,15,45,0.85); backdrop-filter:blur(6px);
  z-index:9999; display:none; align-items:center; justify-content:center;
  padding:24px;
}
.gf-overlay.open { display:flex; }
.gf-modal {
  background:#fff; border-radius:20px; max-width:560px; width:100%;
  padding:36px 36px 32px; position:relative;
  box-shadow:0 32px 80px rgba(0,0,0,0.4);
  max-height:92vh; overflow-y:auto;
}
.gf-modal::before { content:""; position:absolute; top:0; left:0; right:0; height:3px; background:var(--z-gradh); border-radius:20px 20px 0 0; }
.gf-close {
  position:absolute; top:14px; right:14px;
  width:32px; height:32px; border-radius:50%;
  background:var(--z-bg-alt); border:none; cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  font-size:18px; color:var(--z-text-mid);
  transition:background 0.2s, color 0.2s;
  z-index:2;
}
.gf-close:hover { background:#0035af; color:#fff; }
.gf-eyebrow { font-size:11px; font-weight:700; letter-spacing:0.14em; text-transform:uppercase; color:#0035af; margin-bottom:10px; }
.gf-title { font-size:22px; font-weight:700; color:var(--z-text); line-height:1.25; margin-bottom:8px; }
.gf-sub { font-size:14px; color:var(--z-text-mid); margin-bottom:22px; line-height:1.6; }
.gf-thumb {
  width:100%; aspect-ratio:16/9; border-radius:12px; overflow:hidden;
  margin-bottom:18px; background:#001a5e;
}
.gf-thumb img { width:100%; height:100%; object-fit:cover; display:block; }
/* Hide inactive forms WITHOUT display:none so Gravity Forms can still initialize */
.gf-form-wrap {
  position:absolute;
  left:-99999px;
  top:-99999px;
  width:1px;
  height:1px;
  overflow:hidden;
  visibility:hidden;
  pointer-events:none;
}
.gf-form-wrap.active {
  position:static;
  left:auto;
  top:auto;
  width:auto;
  height:auto;
  overflow:visible;
  visibility:visible;
  pointer-events:auto;
}
/* Force GF wrapper visible when its parent is active — overrides any GF inline display:none */
.gf-form-wrap.active .gform_wrapper,
.gf-form-wrap.active form {
  display:block !important;
  visibility:visible !important;
  opacity:1 !important;
}

/* Inline Gravity Forms styling polish inside modal */
.gf-modal .gform_wrapper { margin:0; }
.gf-modal .gform_wrapper .gfield_label,
.gf-modal .gform_wrapper label.gfield_label {
  font-size:11px !important;
  font-weight:700 !important;
  letter-spacing:0.07em !important;
  text-transform:uppercase !important;
  color:#0035af !important;
  margin-bottom:5px !important;
  display:block !important;
}
.gf-modal .gform_wrapper input[type="text"],
.gf-modal .gform_wrapper input[type="email"],
.gf-modal .gform_wrapper input[type="tel"],
.gf-modal .gform_wrapper select,
.gf-modal .gform_wrapper textarea {
  width:100% !important;
  padding:11px 14px !important;
  border-radius:50px !important;
  border:1.5px solid var(--z-border-b) !important;
  background:#f8faff !important;
  color:var(--z-text) !important;
  font-family:var(--f) !important;
  font-size:14px !important;
  font-weight:400 !important;
  -webkit-appearance:none !important;
}
.gf-modal .gform_wrapper textarea { border-radius:14px !important; }
.gf-modal .gform_wrapper input:focus,
.gf-modal .gform_wrapper select:focus,
.gf-modal .gform_wrapper textarea:focus {
  outline:none !important;
  border-color:#0035af !important;
  background:#fff !important;
  box-shadow:0 0 0 3px rgba(0,53,175,0.1) !important;
}
.gf-modal .gform_wrapper .gform_footer { padding-top:8px !important; margin-top:8px !important; }
.gf-modal .gform_wrapper .gform_button {
  width:100% !important;
  padding:15px 25px !important;
  border-radius:50px !important;
  background:#0035af !important;
  color:#fff !important;
  border:2px solid #0035af !important;
  font-family:var(--f) !important;
  font-size:15px !important;
  font-weight:500 !important;
  cursor:pointer !important;
  transition:all 0.2s !important;
}
.gf-modal .gform_wrapper .gform_button:hover {
  background:#001a5e !important;
  border-color:#001a5e !important;
}
.gf-modal .gform_confirmation_message {
  font-size:15px; color:var(--z-text); padding:20px 0;
}

/* ── 2-COLUMN GF FIELD LAYOUT inside modal (reduces scroll) ── */
.gf-modal .gform_wrapper .gform_fields,
.gf-modal .gform_wrapper ul.gform_fields,
.gf-modal .gform_wrapper .gform_body ul,
.gf-modal .gform_wrapper form .gform_body ul {
  display:grid !important;
  grid-template-columns:1fr 1fr !important;
  gap:10px 14px !important;
  list-style:none !important;
  padding:0 !important;
  margin:0 !important;
}
.gf-modal .gform_wrapper .gfield,
.gf-modal .gform_wrapper li.gfield {
  margin:0 !important;
  padding:0 !important;
  width:auto !important;
  max-width:100% !important;
  list-style:none !important;
  background:transparent !important;
}
/* Full-width fields: email, textareas, consent checkboxes, GDPR, submit. */
.gf-modal .gform_wrapper .gfield--type-email,
.gf-modal .gform_wrapper .gfield--type-textarea,
.gf-modal .gform_wrapper .gfield--type-consent,
.gf-modal .gform_wrapper .gfield--type-checkbox,
.gf-modal .gform_wrapper .gfield--type-html,
.gf-modal .gform_wrapper .gfield--type-section,
.gf-modal .gform_wrapper .gfield--width-full,
.gf-modal .gform_wrapper .gfield.gf_full,
.gf-modal .gform_wrapper li[class*="gfield--type-email"],
.gf-modal .gform_wrapper li[class*="gfield--type-textarea"],
.gf-modal .gform_wrapper li[class*="gfield--type-consent"],
.gf-modal .gform_wrapper li[class*="gfield--type-checkbox"] {
  grid-column:1 / -1 !important;
}
/* Footer / submit row always full width */
.gf-modal .gform_wrapper .gform_footer {
  grid-column:1 / -1;
  padding-top:8px !important;
  margin-top:4px !important;
}
/* Hide GF honeypot from grid layout entirely */
.gf-modal .gform_validation_container,
.gf-modal .gform_wrapper .gform_validation_container,
.gf-modal li.gform_validation_container,
.gf-modal .gfield_visibility_hidden,
.gf-modal .gform_wrapper li[id*="validation_container"] {
  display:none !important;
  position:absolute !important;
  left:-99999px !important;
  visibility:hidden !important;
  height:0 !important;
  overflow:hidden !important;
  grid-column:auto !important;
}
/* Tighten label spacing inside columns */
.gf-modal .gform_wrapper .gfield_label {
  margin-bottom:4px !important;
}
.gf-modal .gform_wrapper .ginput_container {
  margin-top:0 !important;
}

/* Collapse to single column on small screens */
@media(max-width:560px){
  .gf-modal .gform_wrapper .gform_fields,
  .gf-modal .gform_wrapper ul.gform_fields,
  .gf-modal .gform_wrapper .gform_body ul,
  .gf-modal .gform_wrapper form .gform_body ul {
  grid-template-columns: 1fr !important;
  }
   h1.hh{     font-size: 29px;}
   .hero-player{     margin-top: 10px;}
   .h-meta{    gap: 15px;}
   .h-meta-lbl{font-size: 10px;}
   .logos-inner {   display: block;   align-items: center;}
   .ftagline{    max-width: 330px;}
}

/* ── VIDEO MODAL (for ungated/post-gate playback) ── */
.video-overlay {
  position:fixed; inset:0; background:rgba(0,15,45,0.92);
  z-index:9998; display:none; align-items:center; justify-content:center;
  padding:24px;
}
.video-overlay.open { display:flex; }
.video-modal {
  width:100%; max-width:1000px; position:relative;
}
.video-modal-frame {
  aspect-ratio:16/9; background:#000; border-radius:14px; overflow:hidden;
  position:relative;
}
.video-close {
  position:absolute; top:-44px; right:0;
  background:rgba(255,255,255,0.1); color:#fff; border:1px solid rgba(255,255,255,0.2);
  width:36px; height:36px; border-radius:50%; cursor:pointer;
  display:flex; align-items:center; justify-content:center;
  transition:background 0.2s;
}
.video-close:hover { background:rgba(255,255,255,0.2); }
.video-modal-info { color:#fff; margin-top:14px; }
.video-modal-info h4 { font-size:18px; margin-bottom:4px; }
.video-modal-info p { font-size:13px; color:rgba(255,255,255,0.6); }

/* ── RESPONSIVE ── */
@media(max-width:1024px){
.hero-player
{
    margin-top: 10px;
}
.hd{
  max-width: 800px;
}
}
@media(max-width:960px){
  :root { --sec:64px; --sec-tight:48px; }
  .hgrid-content { grid-template-columns:1fr; gap:36px; }
  .sgrid { grid-template-columns:repeat(2,1fr); }
  .si:nth-child(2){border-right:none;}
  .si:nth-child(3){border-top:1px solid rgba(255,255,255,0.12);}
  .sessions-grid { grid-template-columns:repeat(2,1fr); }
  .rgrid2 { flex-direction:column; }
  .research-2col { grid-template-columns:1fr; }
  .rcard { min-width:unset; max-width:unset; width:100%; }
  .res-grid { grid-template-columns:repeat(2,1fr); }
  .ns-grid { grid-template-columns:1fr; }
  .pb-grid { grid-template-columns:repeat(2,1fr); }
  .nn, .nav-reg { display:none; }
  .hbg { display:flex; }
  .logo-sep { margin: 0px; }
  .filter-bar { flex-direction:column; align-items:flex-start; }
  .fchips { width:100%; overflow-x:auto; flex-wrap:nowrap; }
  
}
@media(max-width:640px){
  .container { padding:0 20px; }
  .sessions-grid { grid-template-columns:1fr; }
  .res-grid { grid-template-columns:1fr; }
  .pb-grid { grid-template-columns:1fr; }
  .sgrid { grid-template-columns:1fr; }
  .si { border-right:none; border-bottom:1px solid rgba(255,255,255,0.12); }
  .si:last-child { border-bottom:none; }
  .gate-row { grid-template-columns:1fr; }
  .gate-modal, .gf-modal { padding:28px 22px; }
  .hctas { width:100%; }
  .hctas .btn { width:100%; justify-content:center; }
   h1.hh{     font-size: 29px;}
   .hero-player{     margin-top: 10px;}
   .h-meta{    gap: 15px;}
   .h-meta-lbl{font-size: 10px;}
   .logos-inner {   display: block;   align-items: center;}
   .ftagline{    max-width: 330px;}
    .logo-sep {
        padding: 0px;
    }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav id="nav">
  <div class="ni">
    <a href="https://www.zycus.com" class="nl"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus"></a>
    <ul class="nn">
      <li><a href="#sessions">Sessions</a></li>
      <li><a href="#research">Research</a></li>
      <li><a href="#resources">Resources</a></li>
      <li><a href="#next-steps">Next Steps</a></li>
      <li><a href="#faq">FAQ</a></li>
    </ul>
    <a href="#sessions" class="btn btn-light nav-reg">Watch Sessions</a>
    <div class="hbg" id="hbg" onclick="toggleMenu()"><span></span><span></span><span></span></div>
  </div>
</nav>
<div class="mob" id="mob">
  <ul>
    <li><a href="#sessions" onclick="toggleMenu()">Sessions</a></li>
    <li><a href="#research" onclick="toggleMenu()">Research</a></li>
    <li><a href="#resources" onclick="toggleMenu()">Resources</a></li>
    <li><a href="#next-steps" onclick="toggleMenu()">Next Steps</a></li>
    <li><a href="#faq" onclick="toggleMenu()">FAQ</a></li>
  </ul>
  <div class="mob-cta"><a href="#sessions" class="btn btn-light" onclick="toggleMenu()">Watch Sessions</a></div>
</div>

<!-- HERO -->
<section id="hero">
  <div class="hgrid"></div><div class="hga"></div><div class="hgb"></div>
  <div class="container">
    <div class="hc fu">
        <div class="hbadge"><span class="hbdot"></span>The Summit Ended. The Intelligence Keeps Going.</div>
          <h1 class="hh">Agentic AI Procurement Summit 2026. <em></br>8 Sessions. On demand.</em></br> Wherever you are.</h1>
      <div class="hgrid-content">
        <div>
          <!--<div class="hbadge"><span class="hbdot"></span>The Summit Ended. The Intelligence Keeps Going.</div>-->
          <!--<h1 class="hh">Agentic AI Procurement Summit 2026. <em>8 Sessions. On demand.</em> Wherever you are.</h1>-->
          <p class="hd">The Agentic AI Procurement Summit 2026 brought together the world's leading analysts, consultants, practitioners, thought leaders, and platform builders. Featuring two landmark global research premieres — Forrester's <em>Don't Delegate AI</em> report and The Hackett Group's <em>Agentic AI in Procurement Adoption Index 2026</em>, built on 250+ global CPO surveys — alongside Zycus Founder &amp; CEO. The summit focused on building a roadmap to go from nascent to evolved stage in Agentic AI adoption for every CPO in the room. Catch every session at your pace!</p>
          <div class="hctas">
            <a href="#sessions" class="btn btn-light btn-lg">Browse All Sessions</a>
            <a href="#research" class="btn btn-light btn-lg">Get the Research Reports</a>
          </div>
          <div class="h-meta">
            <div class="h-metaitem"><span class="h-meta-num">8</span><span class="h-meta-lbl">Sessions</span></div>
            <div class="h-metaitem"><span class="h-meta-num">12</span><span class="h-meta-lbl">Speakers</span></div>
            <div class="h-metaitem"><span class="h-meta-num">3h</span><span class="h-meta-lbl">Total Runtime</span></div>
            <div class="h-metaitem"><span class="h-meta-num">2</span><span class="h-meta-lbl">Research Premieres</span></div>
          </div>
        </div>
        <div>
          <div class="hero-player">
            <div class="hp-frame">
              <div class="hp-poster" onclick="openVideo('session-highlight','Summit Highlights — Every Big Moment in 3 Minutes','All speakers · Agentic AI Procurement Summit 2026')">
                <span class="hp-tag">▶ Featured · Highlight Reel</span>
                <div class="hp-play">
                  <svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                </div>
                <span class="hp-dur">3 min</span>
              </div>
            </div>
            <div class="hp-meta">
              <div class="hp-meta-tag">Every Big Moment in 3 Minutes - to - Every Big Moment in under 2 minutes</div>
              <div class="hp-meta-title">Summit Highlights — Every Big Moment in 3 Minutes</div>
              <div class="hp-meta-spk">All speakers · Agentic AI Procurement Summit 2026</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- LOGOS -->
<div id="logos">
  <div class="container">
    <div class="logos-inner">
      <div class="logo-group"><div class="logo-lbl">Hosted by</div><div class="logo-img"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus" style="filter:brightness(0) saturate(100%) invert(14%) sepia(84%) saturate(1200%) hue-rotate(205deg);"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Research Partner</div><div class="logo-img"><img src="https://staging.zycus.com/wp-content/uploads/2025/10/Hackett-Grouplogo-lg.png.webp" onerror="this.outerHTML='<span style=&quot;font-size:16px;font-weight:700;color:#0035af&quot;>THE HACKETT GROUP</span>'" alt="The Hackett Group" style="height:62px;"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Research Partner</div><div class="logo-img"><img src="https://staging.zycus.com/wp-content/uploads/2024/02/forrester_logo-1-1.webp" onerror="this.outerHTML='<span style=&quot;font-size:16px;font-weight:700;color:#0035af&quot;>Forrester</span>'" alt="The Hackett Group" style="height:50px;"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Global Consultants</div><div class="logo-img"><img src="https://media.zycus.com/wp-content/uploads/2026/03/27110015/ernst-young-ey-logo.png" onerror="this.outerHTML='<span style=&quot;font-size:26px;font-weight:800;color:#FFD700&quot;>EY</span>'" alt="EY" style="height:48px;"></div></div>
      <div class="logo-sep"></div>
      <div class="logo-group"><div class="logo-lbl">Global Consultant</div><div class="logo-text" style="font-size:22px;font-weight:800;color:#0035af;">IBM</div></div>
    </div>
  </div>
</div>

<!-- STATS -->
<section id="stats">
  <div class="container">
    <div class="sgrid">
      <div class="si"><div class="sn">1,500+</div><div class="sl">Procurement leaders attended</div><div class="ss">Across APAC, EMEA & Americas</div></div>
      <div class="si"><div class="sn">8</div><div class="sl">Sessions</div><div class="ss">3h total runtime, on demand</div></div>
      <div class="si"><div class="sn">12</div><div class="sl">Speakers</div><div class="ss">Analysts, consultants, practitioners, platform builders</div></div>
      <div class="si"><div class="sn">2</div><div class="sl">Research premieres</div><div class="ss">Forrester & The Hackett Group</div></div>
    </div>
  </div>
</section>

<!-- SESSIONS -->
<section id="sessions" class="section">
  <div class="container">
    <div class="sec-hdr fu">
      <div class="eyebrow">On-Demand Library</div>
      <h2 class="sec-title">Every session. Every speaker. <span class="g">At your pace.</span></h2>
      <p class="sec-sub">All sessions are available immediately. Watch the highlight reel and opening keynote without registration — full session videos are free to unlock.</p>
    </div>

    <div class="filter-bar fu">
      <div class="fchips">
        <button class="fchip active" data-filter="all" onclick="filterSessions(this,'all')">All Sessions</button>
        <button class="fchip" data-filter="keynote" onclick="filterSessions(this,'keynote')">Keynotes</button>
        <button class="fchip" data-filter="research" onclick="filterSessions(this,'research')">Research</button>
        <button class="fchip" data-filter="demo" onclick="filterSessions(this,'demo')">Demos</button>
        <button class="fchip" data-filter="partner" onclick="filterSessions(this,'partner')">Partner Sessions</button>
        <button class="fchip" data-filter="panel" onclick="filterSessions(this,'panel')">Panels</button>
      </div>
      <div class="fcount"><strong id="visibleCount">9</strong> of 9 sessions</div>
    </div>

    <div class="sessions-grid" id="sessionsGrid">

      <!-- SESSION 1: Setting the Stage (free) -->
      <div class="scard fu" data-cat="all">
        <div class="s-thumb" onclick="playSession('session-01','Setting the Stage','Arthur Raguette · VP Sales, Zycus', false)">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070012/Arthur.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag">Host Introduction</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">5 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Setting the Stage</div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2024/10/arthur-1.webp" alt="Arthur Raguette" onerror="this.parentNode.innerHTML='AR'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Arthur Raguette</div>
            <div class="s-speaker-org">VP Sales, Zycus</div>
          </div>
        </div>
          <div class="s-desc">The host sets context for the Summit, walks through the agenda, and welcomes the first speaker to the stage.</div>
          <span class="s-cta" onclick="playSession('session-01','Setting the Stage','Arthur Raguette · VP Sales, Zycus', false)">Watch Free</span>
        </div>
      </div>

      <!-- SESSION 2: Opening Keynote - Aatish (free) -->
      <div class="scard featured fu" data-cat="all keynote">
        <div class="s-thumb" onclick="playSession('session-02','The Agentic AI Imperative','Aatish Dedhia · Founder & CEO, Zycus', false)">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070005/Aathish.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag">Opening Keynote</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">20 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">The Agentic AI Imperative: Why 2026 Is Procurement's Most Consequential Inflection Point</div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2025/10/aatish-300.png" alt="Aatish Dedhia" onerror="this.parentNode.innerHTML='AD'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Aatish Dedhia</div>
            <div class="s-speaker-org">Founder &amp; CEO, Zycus</div>
          </div>
        </div>
          <div class="s-desc">Agentic AI is not coming — it is already in production. Aatish sets the scene for why 2026 marks a once-in-a-generation inflection point for procurement, and why the leaders who act now will define the new benchmark.</div>
          <span class="s-cta" onclick="playSession('session-02','The Agentic AI Imperative','Aatish Dedhia · Founder & CEO, Zycus', false)">Watch Free</span>
        </div>
      </div>

      <!-- SESSION 3: Hackett Research (GATED — GF 443) -->
      <div class="scard fu" data-cat="all keynote research">
        <div class="s-thumb" onclick="openGfGate('session-03', 443, 'Agentic AI in Procurement Adoption Index 2026', 'Chris Sawchuk · Principal Analyst, The Hackett Group')">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070015/Chris.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag">Research · World Premiere</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">25 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Agentic AI in Procurement Adoption Index 2026: What 250+ CPOs Are Telling Us</div>
         <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2024/02/chris-sawchuk.webp" alt="Chris Sawchuk" onerror="this.parentNode.innerHTML='CS'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Chris Sawchuk</div>
            <div class="s-speaker-org">Principal Analyst, The Hackett Group</div>
          </div>
        </div>
          <div class="s-desc">The world premiere of the Hackett Adoption Index. Benchmark your organization against 250+ global CPOs across the Hackett Agentic AI maturity model.</div>
          <span class="s-cta" onclick="openGfGate('session-03', 443, 'Agentic AI in Procurement Adoption Index 2026', 'Chris Sawchuk · Principal Analyst, The Hackett Group')">Unlock & Watch</span>
        </div>
      </div>

      <!-- SESSION 4: Forrester Research (GATED — GF 444) -->
      <div class="scard fu" data-cat="all keynote research">
        <div class="s-thumb" onclick="openGfGate('session-04', 444, 'Dont Delegate AI', 'Jeffrey Rajamani · Senior Analyst, Forrester')">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070027/Jefrry-Rajamani.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag">Research · Premiere</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">20 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Don't Delegate AI: What Forrester's Research Tells CPOs About Owning the AI Agenda</div>
       <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2025/10/jeffrey-300.png" alt="Jeffrey Rajamani" onerror="this.parentNode.innerHTML='JR'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Jeffrey Rajamani</div>
            <div class="s-speaker-org">Senior Analyst, Forrester</div>
          </div>
        </div>
          <div class="s-desc">Forrester's <em>Don't Delegate AI</em> report — commissioned by Zycus — makes the data-backed case for why CPO-led AI ownership outperforms delegation to IT or vendors.</div>
          <span class="s-cta" onclick="openGfGate('session-04', 444, 'Dont Delegate AI', 'Jeffrey Rajamani · Senior Analyst, Forrester')">Unlock & Watch</span>
        </div>
      </div>

      <!-- SESSION 5: Omid - 5 ways (GATED — GF 445) -->
      <div class="scard fu" data-cat="all keynote">
        <div class="s-thumb" onclick="openGfGate('session-05', 445, 'Five Ways Procurement AI Fails', 'Omid Ghamami · President, PSCM Institute')">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070036/OMi.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag">Thought Leader</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">20 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Five Ways Procurement AI Fails — and the One Architecture That Doesn't</div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2025/03/omid.webp" alt="Omid Ghamami" onerror="this.parentNode.innerHTML='OG'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Omid Ghamami</div>
            <div class="s-speaker-org">President, PSCM Institute</div>
          </div>
        </div>
          <div class="s-desc">A frank look at where procurement AI initiatives stall — point tools, bolt-ons, weak governance — and the platform-grade architecture that's actually delivering results.</div>
          <span class="s-cta" onclick="openGfGate('session-05', 445, 'Five Ways Procurement AI Fails', 'Omid Ghamami · President, PSCM Institute')">Unlock & Watch</span>
        </div>
      </div>

      <!-- SESSION 6: IBM Tailwind (GATED — GF 446) -->
      <div class="scard fu" data-cat="all partner">
        <div class="s-thumb" onclick="openGfGate('session-06', 446, 'Tailwind in Action', 'Kuntha Shilvanathan · Global Intelligent Procurement Operations Offering Leader, IBM')">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070031/kuntha.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag partner">Partner Session · IBM</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">20 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Tailwind in Action: How IBM and Zycus Are Turning Tail Spend into the First Agentic AI Win</div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2023/02/Kuntha.webp" alt="Kuntha Shilvanathan" onerror="this.parentNode.innerHTML='KS'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Kuntha Shilvanathan</div>
            <div class="s-speaker-org">Global Intelligent Procurement Operations Offering Leader, IBM</div>
          </div>
        </div>
          <div class="s-desc">Why tail spend is the highest-ROI first-deployment use case for Agentic AI, and how IBM and Zycus are operating it at scale today.</div>
          <span class="s-cta" onclick="openGfGate('session-06', 446, 'Tailwind in Action', 'Kuntha Shilvanathan · Global Intelligent Procurement Operations Offering Leader, IBM')">Unlock & Watch</span>
        </div>
      </div>

      <!-- SESSION 7: Merlin Demo (GATED — GF 447) -->
      <div class="scard fu" data-cat="all demo">
        <div class="s-thumb" onclick="openGfGate('session-07', 447, 'Merlin Agentic Platform', 'Devika Sanil · Pre-Sales, Zycus')">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070019/Devika.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag demo">Live Platform Demo</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">25 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Merlin Agentic Platform: Intake Orchestration, Autonomous Negotiation & Agentic Sourcing</div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2024/08/Devika.webp" alt="Devika Sanil" onerror="this.parentNode.innerHTML='DS'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Devika Sanil</div>
            <div class="s-speaker-org">Pre-Sales, Zycus</div>
          </div>
        </div>
          <div class="s-desc">A live walkthrough of Merlin in production — Intake orchestrating across the source-to-pay lifecycle, ANA running autonomous negotiations, and Agentic Sourcing in action.</div>
          <span class="s-cta" onclick="openGfGate('session-07', 447, 'Merlin Agentic Platform', 'Devika Sanil · Pre-Sales, Zycus')">Unlock & Watch</span>
        </div>
      </div>

      <!-- SESSION 8: EY Panel (GATED — GF 448) -->
      <div class="scard fu" data-cat="all partner panel">
        <div class="s-thumb" onclick="openGfGate('session-08', 448, 'From Pilot to Production', 'Peter Scharbert (EY) · David Loseby · Opi Gahunia')">
          <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18070009/Alexa.jpg');"></div>
          <div class="s-thumb-overlay"></div>
          <span class="s-tag partner">Partner Session · EY + Panel</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">25 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">From Pilot to Production: What It Actually Takes to Deploy Agentic AI at Scale</div>
        <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://media.zycus.com/wp-content/uploads/2026/04/02124000/Peter-Scharbert.jpg" alt="Peter Scharbert" onerror="this.parentNode.innerHTML='PS'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Peter Scharbert</div>
            <div class="s-speaker-org">Partner, EY </div>
          </div>
          </div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2025/03/David-Loseby.webp" alt="David Loseby" onerror="this.parentNode.innerHTML='DL'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">David Loseby </div>
            <div class="s-speaker-org">Advisor, CPO,EIC, Author & Speaker,  Leeds School of Business</div>
          </div>
          </div>
          <div class="s-speaker">
          <div class="s-avatar">
            <img src="https://media.zycus.com/wp-content/uploads/2026/04/10105649/opi.webp" alt="Opi Gahunia" onerror="this.parentNode.innerHTML='OG'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">Opi Gahunia</div>
            <div class="s-speaker-org">Global Procurement & Transformation Leader, Belden Inc</div>
          </div>
          </div>
          <div class="s-desc">Procurement leaders who have crossed from pilot to production share what Agentic AI deployment really looks like — the wins, the unexpected challenges, the stakeholder plays, and the lessons no analyst report fully captures.</div>
          <span class="s-cta" onclick="openGfGate('session-08', 448, 'From Pilot to Production', 'Peter Scharbert (EY) · David Loseby · Opi Gahunia')">Unlock & Watch</span>
        </div>
      </div>

      <!-- SESSION 9: Highlight reel (free) -->
      <div class="scard fu" data-cat="all">
        <div class="s-thumb" onclick="playSession('session-highlight','Summit Highlights','3-minute summit recap', false)">
        <div class="s-thumb-img" style="background-image:url('https://media.zycus.com/wp-content/uploads/2026/05/18115249/agentic-ai.png');"></div>
          <!--<div class="s-thumb-grid"></div>-->
          <div class="s-thumb-overlay"></div>
          <span class="s-tag">Highlight Reel</span>
          <div class="s-play"><svg viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg></div>
          <span class="s-dur">3 min</span>
        </div>
        <div class="s-body">
          <div class="s-title">Summit Highlights — Every Big Moment in 3 Minutes</div>
          <div class="s-speaker">
           <div class="s-avatar">
            <img src="https://www.zycus.com/wp-content/uploads/2025/01/Frame-1261152706-1.png" alt="AS" onerror="this.parentNode.innerHTML='AS'">
          </div>
          <div class="s-speaker-meta">
            <div class="s-speaker-name">All speakers</div>
            <div class="s-speaker-org">Agentic AI Procurement Summit 2026</div>
          </div>
          </div>
          <div class="s-desc">The fastest way to share the Summit with a colleague. Three minutes of the biggest data points, sharpest quotes, and most memorable moments from across all sessions.</div>
          <span class="s-cta" onclick="playSession('session-highlight','Summit Highlights','3-minute summit recap', false)">Watch Free</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- RESEARCH REPORT BAND -->
<section id="research" class="section--tight">
  <div class="container">
    <div class="sec-hdr fu">
      <div class="eyebrow-d">The Research</div>
      <h2 class="rh2" style="text-align:center;">Two landmark research premieres from the Summit</h2>
    </div>
    <div class="research-2col fu">

      <!-- Forrester report -->
      <div class="rrcard">
          <div class="rr-coverimg">
          <img src="https://media.zycus.com/wp-content/uploads/2026/05/15121404/forrester-report.jpg" alt="Forrester — Don't Delegate AI report cover">
        </div>
         <div class="rr-tag">Forrester Research</div>
        <div class="rr-title">Don't Delegate AI</div>
        <div class="rr-by">Forrester · Commissioned by Zycus</div>
        <div class="rr-desc">The data-backed case for why CPO-led AI ownership outperforms delegation to IT or vendors.</div>
        <a href="#" class="btn btn-light" onclick="openGate('forrester-report','Don\'t Delegate AI Report','Download the Forrester research report.'); return false;">Download the Report</a>
      </div>

      <!-- Hackett report -->
      <div class="rrcard">
          <div class="rr-coverimg">
          <img src="https://media.zycus.com/wp-content/uploads/2026/05/15121354/hackett.jpg" alt="hackett">
        </div>
        <div class="rr-tag">The Hackett Group</div>
        <div class="rr-title">Agentic AI in Procurement Adoption Index 2026</div>
        <div class="rr-by">The Hackett Group</div>
        <div class="rr-desc">Built on 250+ global CPO surveys. Benchmark your organization across the Hackett Agentic AI maturity model.</div>
        <a href="#" class="btn btn-light" onclick="openGate('hackett-report','Agentic AI in Procurement Adoption Index 2026','Download the Hackett Group research report.'); return false;">Download the Report</a>
      </div>

    </div>
  </div>
</section>

<!-- RESOURCES -->
<section id="resources" class="section">
  <div class="container">
    <div class="sec-hdr fu">
      <div class="eyebrow">Additional Resources</div>
      <h2 class="sec-title">More Than Just the Replays</h2>
      <p class="sec-sub">Slides, research, and deeper-dive assets to take the Summit insights from your inbox into your team.</p>
    </div>
    <div class="res-grid">
      <div class="res-card fu">
        <div class="res-icon">📊</div>
        <div class="res-tag">Slide Deck</div>
        <div class="res-title">Hackett Adoption Index — Full Slides</div>
        <div class="res-desc">Every slide from Chris Sawchuk's keynote, ready to share internally with your leadership team.</div>
        <span class="res-cta" onclick="openGfGate('hackett-slides', 452, 'Hackett Adoption Index — Full Slides', 'Every slide from Chris Sawchuk\'s keynote, ready to share internally.')">Download PDF</span>
      </div>
      <div class="res-card fu">
        <div class="res-icon">📋</div>
        <div class="res-tag">Forrester Research</div>
        <div class="res-title">Don't Delegate AI — Full Report</div>
        <div class="res-desc">The full Forrester research report commissioned by Zycus. The CPO playbook for owning the AI agenda.</div>
        <span class="res-cta" onclick="openGate('forrester-report','Don\'t Delegate AI Report','Download the Forrester research report.')">Download PDF</span>
      </div>
      <div class="res-card fu">
        <div class="res-icon">🎯</div>
        <div class="res-tag">Free Tool · 5 min</div>
        <div class="res-title">Agentic AI Readiness Assessment</div>
        <div class="res-desc">Benchmark your organization against 250+ CPOs from the Hackett Index cohort. Personalised report.</div>
        <a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment?utm_source=aps_2026_on_demand" target="_blank" class="res-cta">Take the Assessment</a>
      </div>
      <div class="res-card fu">
        <div class="res-icon">🎬</div>
        <div class="res-tag">Share with your team</div>
        <div class="res-title">Speaker Quote Cards</div>
        <div class="res-desc">30 quote cards from across the Summit, formatted for LinkedIn, Slack, and internal newsletters.</div>
        <span class="res-cta" onclick="openGfGate('quote-cards', 453, 'Speaker Quote Cards', '30 quote cards from across the Summit — formatted for LinkedIn, Slack, and internal newsletters.')">Download Pack</span>
      </div>
      <div class="res-card fu">
        <div class="res-icon">🌐</div>
        <div class="res-tag">Flagship Event</div>
        <div class="res-title">Horizon — The Global Procurement Series</div>
        <div class="res-desc">Zycus's flagship in-person event series for procurement leaders. ANZ · EU+UK · US · SEA — choose the edition closest to you.</div>
        <a href="https://horizon.zycus.com/2026/US/?utm_source=aps_2026_on_demand" target="_blank" class="res-cta">Explore Horizon</a>
      </div>
      <div class="res-card fu">
        <div class="res-icon">📅</div>
        <div class="res-tag">What's Next</div>
        <div class="res-title">Procurement AI World Tour</div>
        <div class="res-desc">Continue the conversation in person — Stockholm, Munich, Amsterdam, London, Paris, Bogotá and more.</div>
        <a href="https://www.zycus.com/procurement-ai-world-tour-zycus-global#upcoming-tour/?utm_source=aps_2026_on_demand" target="_blank" class="res-cta">See Tour Cities</a>
      </div>
    </div>
  </div>
</section>

<!-- NEXT STEPS -->
<section id="next-steps" class="section">
  <div class="container">
    <div class="sec-hdr fu">
      <div class="eyebrow">Take the Next Step</div>
      <h2 class="sec-title">From Watching to <span class="g">Doing</span></h2>
      <p class="sec-sub">The Summit was the convening. Here's how the leaders in the room are turning it into action.</p>
    </div>
    <div class="ns-grid">
      <div class="ns-card dark fu">
        <div class="ns-num">1</div>
        <div class="ns-title">Try Merlin Experience Centre at your own pace</div>
        <div class="ns-desc">A self-guided, hands-on environment to explore Merlin Intake, ANA, and the Agentic Sourcing modules — no scheduling needed. Just open and try.</div>
        <a href="https://www.zycus.com/merlin-experience-centre" target="_blank" class="btn btn-light">Open the Experience Centre</a>
      </div>
      <div class="ns-card fu">
        <div class="ns-num">2</div>
        <div class="ns-title">See Merlin in your environment</div>
        <div class="ns-desc">Book a 30-minute personalised walkthrough. We'll map the demo to your top three use cases — and your existing stack.</div>
        <a href="https://www.zycus.com/contact-us" class="btn btn-primary">Book a Merlin Demo</a>
      </div>
    </div>
  </div>
</section>

<!-- PARTNER BAND -->
<section id="partners-band">
  <div class="container">
    <div class="pb-hdr fu">
      <div class="pb-eyebrow">Made Possible With</div>
      <div class="pb-title">Our Featured Speakers From</div>
    </div>
    <div class="pb-grid">
      <div class="pb-card fu">
        <div class="pb-logo"><img src="https://staging.zycus.com/wp-content/uploads/2025/10/Hackett-Grouplogo-lg.png.webp" onerror="this.outerHTML='<span class=&quot;pb-txt&quot;>THE HACKETT GROUP</span>'" alt="The Hackett Group"></div>
        <div class="pb-role">Research Partner</div>
        <div class="pb-desc">Co-author of the Agentic AI in Procurement Adoption Index 2026.</div>
      </div>
      <div class="pb-card fu">
        <div class="pb-logo"><span class="pb-txt">FORRESTER</span></div>
        <div class="pb-role">Research Partner</div>
        <div class="pb-desc">Author of the commissioned <em>Don't Delegate AI</em> research report.</div>
      </div>
      <div class="pb-card fu">
        <div class="pb-logo"><img src="https://media.zycus.com/wp-content/uploads/2026/03/27110015/ernst-young-ey-logo.png" onerror="this.outerHTML='<span class=&quot;pb-txt&quot; style=&quot;color:#FFD700&quot;>EY</span>'" alt="EY"></div>
        <div class="pb-role">Global Consultants</div>
        <div class="pb-desc">Enterprise AI deployment playbook and field implementation perspectives.</div>
      </div>
      <div class="pb-card fu">
        <div class="pb-logo"><span class="pb-txt">IBM</span></div>
        <div class="pb-role">Global Consultant</div>
        <div class="pb-desc">Intelligent Procurement Operations and the agentic tail-spend reference architecture.</div>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section id="faq" class="section">
  <div class="container">
    <div class="sec-hdr fu"><div class="eyebrow">FAQ</div><h2 class="sec-title">Frequently Asked Questions</h2></div>
    <div class="faqlist">
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Do I need to have registered for the live Summit to watch on demand?<span class="faqchev">▾</span></button><div class="faqa">No. The on-demand library is open to everyone. Some sessions are watchable instantly; others ask for a short form so we can send you the slides and follow-up resources too. Registered live attendees get an automatic unlock link by email — check your inbox if you can't find it.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Is the on-demand access free?<span class="faqchev">▾</span></button><div class="faqa">Yes — completely free. The Summit was free to attend live, and the replays are free to watch on demand.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Why is some content gated behind a form?<span class="faqchev">▾</span></button><div class="faqa">The highlight reel and the opening keynote are open to watch without any form. The deeper research sessions ask for a few details so we can send the matching slides and the two research reports.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Can I share the sessions with my team?<span class="faqchev">▾</span></button><div class="faqa">Yes — please do. Share the page URL with colleagues. Each session page has its own direct link, and there's a quote card pack designed specifically for sharing on LinkedIn or in internal newsletters.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">How do I get the research reports?<span class="faqchev">▾</span></button><div class="faqa">Both reports are in the Research section above. Forrester's <em>Don't Delegate AI</em> makes the case for CPO ownership of the AI agenda. The Hackett Group's <em>Agentic AI in Procurement Adoption Index 2026</em>, built on 250+ global CPO surveys, lets you benchmark your organization's maturity. Each is available as a separate download.</div></div>
      <div class="faqi"><button class="faqq" onclick="toggleFaq(this)">Can I speak with a Zycus expert about what I saw?<span class="faqchev">▾</span></button><div class="faqa">Yes. Book a 30-minute personalised walkthrough from the Next Steps section above. We will tailor the conversation to the use cases you found most relevant in the sessions.</div></div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer id="footer">
  <div class="container">
    <div class="ftop">
      <div class="fcol"><div class="flogo"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" onerror="this.outerHTML='<span style=&quot;font-size:20px;font-weight:800;color:#fff;letter-spacing:0.05em&quot;>ZYCUS</span>'" alt="Zycus"></div><p class="ftagline">The Agentic AI Procurement Summit 2026 · On-Demand · Featuring Forrester, The Hackett Group, EY & IBM</p></div>
      <div class="fcol"><h4>On-Demand</h4><ul><li><a href="#sessions">All Sessions</a></li><li><a href="#research">Research Reports</a></li><li><a href="#resources">Resources</a></li><li><a href="#next-steps">Next Steps</a></li></ul></div>
      <div class="fcol"><h4>Zycus</h4><ul><li><a href="https://www.zycus.com/solution/merlin-agentic-ai-platform" target="_blank">Merlin Platform</a></li><li><a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment" target="_blank">Readiness Assessment</a></li><li><a href="https://www.zycus.com" target="_blank">Zycus.com</a></li><li><a href="https://www.zycus.com/procurement-ai-world-tour" target="_blank">AI World Tour</a></li></ul></div>
      <div class="fcol"><h4>Connect</h4><ul><li><a href="https://www.linkedin.com/company/zycus" target="_blank">LinkedIn</a></li><li><a href="https://www.youtube.com/user/OfficialZycus" target="_blank">YouTube</a></li><li><a href="https://www.zycus.com/contact-us" target="_blank">Contact Zycus</a></li></ul></div>
    </div>
    <div class="fbot">
      <div>© 2026 Zycus Inc. All Rights Reserved.</div>
      <div class="flinks"><a href="https://www.zycus.com/privacy-policy">Privacy Policy</a><a href="https://www.zycus.com/terms-of-use">Terms of Use</a><a href="https://www.zycus.com/cookie-policy">Cookie Policy</a></div>
    </div>
  </div>
</footer>

<!-- GENERIC GATE MODAL (legacy — for downloads) -->
<div class="gate-overlay" id="gateOverlay">
  <div class="gate-modal">
    <button class="gate-close" onclick="closeGate()">×</button>
    <div class="gate-eyebrow" id="gateEyebrow">Unlock</div>
    <h3 class="gate-title" id="gateTitle">Download</h3>
    <p class="gate-sub" id="gateSub">Tell us a little about you and we will send the asset.</p>
    <form class="gate-form" id="gateForm" onsubmit="submitGate(event)">
      <div class="gate-row">
        <div>
          <label>First Name *</label>
          <input type="text" name="firstName" required>
        </div>
        <div>
          <label>Last Name *</label>
          <input type="text" name="lastName" required>
        </div>
      </div>
      <div>
        <label>Work Email *</label>
        <input type="email" name="email" required>
      </div>
      <div class="gate-row">
        <div>
          <label>Company *</label>
          <input type="text" name="company" required>
        </div>
        <div>
          <label>Job Title *</label>
          <input type="text" name="title" required>
        </div>
      </div>
      <div class="gate-row">
        <div>
          <label>Country *</label>
          <select name="country" required>
            <option value="">Select country</option>
            <option>United States</option>
            <option>United Kingdom</option>
            <option>Germany</option>
            <option>France</option>
            <option>India</option>
            <option>Australia</option>
            <option>Singapore</option>
            <option>Other</option>
          </select>
        </div>
        <div>
          <label>Annual Spend Managed</label>
          <select name="spend">
            <option value="">Select range</option>
            <option>Under $100M</option>
            <option>$100M – $500M</option>
            <option>$500M – $1B</option>
            <option>$1B – $5B</option>
            <option>$5B+</option>
          </select>
        </div>
      </div>
      <div class="gate-consent">
        <input type="checkbox" id="consent" required>
        <label for="consent">I agree to receive event communications from Zycus. I can unsubscribe anytime. <a href="https://www.zycus.com/privacy-policy" target="_blank">Privacy Policy</a></label>
      </div>
      <button type="submit" class="gate-submit">Download</button>
      <p class="gate-foot">We will send the asset to your inbox shortly.</p>
    </form>
  </div>
</div>

<!-- GRAVITY FORMS GATE MODAL (per-session, GF 443-448 + downloads GF 452, 453) -->
<div class="gf-overlay" id="gfOverlay">
  <div class="gf-modal">
    <button class="gf-close" onclick="closeGfGate()">×</button>
    <div class="gf-eyebrow" id="gfEyebrow">Unlock Session</div>
    <h3 class="gf-title" id="gfTitle">Unlock Session</h3>
    <p class="gf-sub" id="gfSub">Tell us a little about you to access this session.</p>

    <!-- Each gated item has its own pre-rendered GF block (hidden by default via CSS positioning) -->
    <div class="gf-form-wrap" data-form-id="443">
      <?php if (function_exists('gravity_form')) { gravity_form(443, false, false, false, null, true, 1, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="444">
      <?php if (function_exists('gravity_form')) { gravity_form(444, false, false, false, null, true, 2, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="445">
      <?php if (function_exists('gravity_form')) { gravity_form(445, false, false, false, null, true, 3, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="446">
      <?php if (function_exists('gravity_form')) { gravity_form(446, false, false, false, null, true, 4, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="447">
      <?php if (function_exists('gravity_form')) { gravity_form(447, false, false, false, null, true, 5, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="448">
      <?php if (function_exists('gravity_form')) { gravity_form(448, false, false, false, null, true, 6, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="452">
      <?php if (function_exists('gravity_form')) { gravity_form(452, false, false, false, null, true, 7, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
    <div class="gf-form-wrap" data-form-id="453">
      <?php if (function_exists('gravity_form')) { gravity_form(453, false, false, false, null, true, 8, true); } else { echo '<p style="color:#c00;">Gravity Forms plugin not active.</p>'; } ?>
    </div>
  </div>
</div>

<!-- VIDEO MODAL (for ungated/post-gate playback) -->
<div class="video-overlay" id="videoOverlay" onclick="closeVideoOnBg(event)">
  <div class="video-modal">
    <button class="video-close" onclick="closeVideo()">×</button>
    <div class="video-modal-frame" id="videoFrame">
      <!-- Embedded video iframe injected here -->
    </div>
    <div class="video-modal-info">
      <h4 id="videoTitle"></h4>
      <p id="videoSpk"></p>
    </div>
  </div>
</div>

<script>
// Nav scroll
window.addEventListener('scroll',()=>{ document.getElementById('nav').classList.toggle('sc',window.scrollY>20); });
function toggleMenu(){ document.getElementById('mob').classList.toggle('open'); }

// FAQ toggle
function toggleFaq(btn){
  const item=btn.closest('.faqi');
  const was=item.classList.contains('open');
  document.querySelectorAll('.faqi.open').forEach(i=>i.classList.remove('open'));
  if(!was) item.classList.add('open');
}

// Fade-up IO
const obs=new IntersectionObserver(entries=>{
  entries.forEach(e=>{ if(e.isIntersecting){e.target.classList.add('vis');obs.unobserve(e.target);} });
},{threshold:0.08});
document.querySelectorAll('.fu').forEach(el=>obs.observe(el));

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a=>{
  a.addEventListener('click',function(e){
    const id=this.getAttribute('href');
    if(id==='#') return;
    const el=document.querySelector(id);
    if(el){ e.preventDefault(); el.scrollIntoView({behavior:'smooth',block:'start'}); }
  });
});

// Filter sessions
function filterSessions(btn, cat){
  document.querySelectorAll('.fchip').forEach(c=>c.classList.remove('active'));
  btn.classList.add('active');
  let visible = 0;
  document.querySelectorAll('.scard').forEach(card=>{
    const cats = (card.dataset.cat || '').split(/\s+/);
    const show = cats.includes(cat);
    card.style.display = show ? 'flex' : 'none';
    if (show) visible++;
  });
  document.getElementById('visibleCount').textContent = visible;
}

// ── Session video map (Dyntube iframes for sessions 1 & 2; placeholders for the rest) ──
// Format: full iframe URL. Dyntube: https://videos.dyntube.com/iframes/<token>
const SESSION_VIDEOS = {
  'session-01':        'https://videos.dyntube.com/iframes/ci7iwg7QxUqXja4ZRnJsRg',
  'session-02':        'https://videos.dyntube.com/iframes/T3IMJMxTUuucQOHh9jXA',
  'session-03':        'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
  'session-04':        'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
  'session-05':        'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
  'session-06':        'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
  'session-07':        'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
  'session-08':        'https://www.youtube.com/embed/dQw4w9WgXcQ?autoplay=1&rel=0',
  'session-highlight': 'https://videos.dyntube.com/iframes/lx11IWcr0ESVUFqcNXE2Og'
};

// ── Download-asset map (post-form-submission downloads for GF 452, 453, etc.) ──
// Replace these URLs with the real asset URLs once available.
const DOWNLOAD_ASSETS = {
  'hackett-slides': {
    url: 'https://media.zycus.com/wp-content/uploads/2026/05/hackett-adoption-index-2026-slides.pdf',
    filename: 'Hackett-Adoption-Index-2026-Slides.pdf'
  },
  'quote-cards': {
    url: 'https://media.zycus.com/wp-content/uploads/2026/05/aps2026-speaker-quote-cards.zip',
    filename: 'APS2026-Speaker-Quote-Cards.zip'
  }
};

// Per-item unlock state (sessionStorage) — used for both sessions and downloads
function isSessionUnlocked(itemId){
  try { return sessionStorage.getItem('aps2026_unlocked_' + itemId) === '1'; } catch(e){ return false; }
}
function setSessionUnlocked(itemId){
  try { sessionStorage.setItem('aps2026_unlocked_' + itemId, '1'); } catch(e){}
}

// Trigger a browser download for a given asset key (used post-form for GF 452, 453)
function triggerDownload(itemId){
  const asset = DOWNLOAD_ASSETS[itemId];
  if (!asset) return;
  const a = document.createElement('a');
  a.href = asset.url;
  a.download = asset.filename || '';
  a.target = '_blank';
  a.rel = 'noopener';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
}

let pendingPlay = null;

function playSession(sessionId, title, speakerLine, gated){
  // Free sessions or already-unlocked → straight to video
  if (!gated || isSessionUnlocked(sessionId)) {
    return openVideo(sessionId, title, speakerLine);
  }
  // Otherwise should not be reached (gated cards call openGfGate directly)
  pendingPlay = { sessionId, title, speakerLine };
}

function openVideo(sessionId, title, speakerLine){
  const frame = document.getElementById('videoFrame');
  const url = SESSION_VIDEOS[sessionId] || SESSION_VIDEOS['session-highlight'];

  // Dyntube iframes don't accept autoplay/rel params and use a different allow= set
  const isDyntube = url.indexOf('dyntube.com') !== -1;
  const allowAttr = isDyntube
    ? 'autoplay; fullscreen; picture-in-picture'
    : 'autoplay; encrypted-media; picture-in-picture';

  frame.innerHTML = '<iframe src="'+url+'" allow="'+allowAttr+'" allowfullscreen style="width:100%;height:100%;border:0;"></iframe>';
  document.getElementById('videoTitle').textContent = title;
  document.getElementById('videoSpk').textContent = speakerLine;
  document.getElementById('videoOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';

  if (window.dataLayer) {
    window.dataLayer.push({ event:'session_view', session_id:sessionId, session_title:title });
  }
}

function closeVideo(){
  document.getElementById('videoFrame').innerHTML = '';
  document.getElementById('videoOverlay').classList.remove('open');
  document.body.style.overflow = '';
}
function closeVideoOnBg(e){
  if (e.target.id === 'videoOverlay') closeVideo();
}

// Determine whether an itemId represents a download (vs a video session)
function isDownloadItem(itemId){
  return Object.prototype.hasOwnProperty.call(DOWNLOAD_ASSETS, itemId);
}

// ── Gravity Forms gate (works for both sessions AND downloads) ──
function openGfGate(itemId, formId, title, speakerLine){
  const isDownload = isDownloadItem(itemId);

  // If already unlocked, skip the form
  if (isSessionUnlocked(itemId)) {
    if (isDownload) {
      return triggerDownload(itemId);
    }
    return openVideo(itemId, title, speakerLine);
  }

  pendingPlay = { sessionId: itemId, title, speakerLine, formId, isDownload };

  // Adjust modal labels for download vs session
  const eyebrowEl = document.getElementById('gfEyebrow');
  const titleEl = document.getElementById('gfTitle');
  const subEl = document.getElementById('gfSub');

  if (isDownload) {
    eyebrowEl.textContent = 'Download';
    titleEl.textContent = 'Download: ' + title;
    subEl.textContent = (speakerLine || '') + ' — fill in a few details and we will start your download.';
  } else {
    eyebrowEl.textContent = 'Unlock Session';
    titleEl.textContent = 'Unlock: ' + title;
    subEl.textContent = speakerLine + ' — fill in a few details to unlock this session.';
  }

  // Show only the matching form, hide the others
  let foundWrap = null;
  document.querySelectorAll('.gf-form-wrap').forEach(w => {
    const match = String(w.dataset.formId) === String(formId);
    w.classList.toggle('active', match);
    if (match) foundWrap = w;
  });

  // Diagnostic: warn in console if the form didn't render
  if (foundWrap) {
    const hasForm = foundWrap.querySelector('form, .gform_wrapper');
    if (!hasForm) {
      console.warn('[APS2026] Gravity Form #' + formId + ' did not render in the page. Check that the form ID exists and is active in WP admin.');
    }
  } else {
    console.warn('[APS2026] No .gf-form-wrap found for form ID ' + formId);
  }

  document.getElementById('gfOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';

  // Tell GF to re-render the form (covers cases where conditional logic / GF JS was waiting)
  if (typeof window.jQuery !== 'undefined' && typeof window.gform !== 'undefined' && window.gform.doAction) {
    try {
      window.jQuery(document).trigger('gform_post_render', [formId, 1]);
    } catch(e) { /* no-op */ }
  }

  if (window.dataLayer) {
    window.dataLayer.push({
      event: 'aps2026_gate_open',
      session_id: itemId,
      gf_form_id: formId,
      asset_type: isDownload ? 'download' : 'video'
    });
  }
}

function closeGfGate(){
  document.getElementById('gfOverlay').classList.remove('open');
  document.body.style.overflow = '';
  pendingPlay = null;
}

// Listen for Gravity Forms AJAX confirmation → unlock + play / download
jQuery(document).on('gform_confirmation_loaded', function(event, formId){
  if (!pendingPlay) return;
  if (String(formId) !== String(pendingPlay.formId)) return;

  // Mark this item unlocked
  setSessionUnlocked(pendingPlay.sessionId);

  if (window.dataLayer) {
    window.dataLayer.push({
      event: 'aps2026_unlock',
      session_id: pendingPlay.sessionId,
      gf_form_id: formId,
      asset_type: pendingPlay.isDownload ? 'download' : 'video'
    });
  }

  const p = pendingPlay;
  // Brief delay so user sees the confirmation, then either play video or trigger download
  setTimeout(function(){
    closeGfGate();
    if (p.isDownload) {
      triggerDownload(p.sessionId);
    } else {
      openVideo(p.sessionId, p.title, p.speakerLine);
    }
  }, 1200);
});

// ── Legacy generic gate (still used for Forrester report + any non-GF downloads) ──
function openGate(id, title, sub){
  document.getElementById('gateEyebrow').textContent = 'Download';
  document.getElementById('gateTitle').textContent = title;
  document.getElementById('gateSub').textContent = sub;
  document.getElementById('gateOverlay').classList.add('open');
  document.body.style.overflow = 'hidden';
}
function closeGate(){
  document.getElementById('gateOverlay').classList.remove('open');
  document.body.style.overflow = '';
}
function submitGate(e){
  e.preventDefault();
  const form = e.target;
  const data = Object.fromEntries(new FormData(form).entries());
  // TODO: replace with real endpoint
  if (window.dataLayer) {
    window.dataLayer.push({ event:'aps2026_download', company:data.company, country:data.country });
  }
  closeGate();
  form.reset();
}

// ESC closes modals
document.addEventListener('keydown', e=>{
  if (e.key === 'Escape') {
    if (document.getElementById('videoOverlay').classList.contains('open')) closeVideo();
    if (document.getElementById('gateOverlay').classList.contains('open')) closeGate();
    if (document.getElementById('gfOverlay').classList.contains('open')) closeGfGate();
  }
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