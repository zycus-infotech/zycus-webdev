<?php
/*
Template Name: Ana category Facilities and Janitorial
Description: Custom page template for Ana category Facilities and Janitorial
*/
get_header();

?>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
:root {
  --navy:        #001a5e;
  --navy-dark:   #00103a;
  --blue:        #0036B0;
  --blue-mid:    #2461db;
  --blue-hover:  #1a4fc4;
  --blue-pale:   #eef3ff;
  --teal:        #00f3ff;
  --white:       #FFFFFF;
  --gray-bg:     #f4f6fb;
  --gray-line:   #e2e8f4;
  --text:        #0a1628;
  --text-2:      #3a4b6e;
  --text-3:      #6b7a9e;
  --font:        'Inter', -apple-system, sans-serif;
  --grad:        linear-gradient(135deg, #2461db 0%, #00f3ff 100%);
  --radius:      12px;
  --max:         1080px;
}
 
html { scroll-behavior: smooth; }
body { font-family: var(--font); color: var(--text); background: #fff; -webkit-font-smoothing: antialiased; }

/* ── LAYOUT ── */
.wrap { max-width: var(--max); margin: 0 auto; padding: 0 24px; }
section { padding: 80px 0; }
 
/* ── HERO ── */
.hero {
  background: linear-gradient(135deg, #001a5e 0%, #00267d 60%, #002d8a 100%);
  padding: 100px 24px 80px;
  position: relative; overflow: hidden;
}
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
  background-size: 48px 48px;
  pointer-events: none; z-index: 0;
}
.hero-glow {
  position: absolute; top: -120px; right: -60px;
  width: 600px; height: 600px; border-radius: 50%;
  background: radial-gradient(circle, rgba(36,97,219,0.2) 0%, transparent 65%);
  pointer-events: none;
}
.hero-inner {
  max-width: var(--max); margin: 0 auto;
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 64px; align-items: center;
}
.hero-left { padding-top: 32px; }
 
/* ── HERO RIGHT PANEL ── */
.hero-right { position: relative; }
.ana-panel {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px; overflow: hidden;
}
.panel-header {
  background: rgba(255,255,255,0.06);
  border-bottom: 1px solid rgba(255,255,255,0.08);
  padding: 14px 18px;
  display: flex; align-items: center; gap: 10px;
}
.panel-header-title { font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.8); flex: 1; }
.live-badge {
  display: flex; align-items: center; gap: 5px;
  background: rgba(0,243,255,0.1); border: 1px solid rgba(0,243,255,0.25);
  padding: 3px 8px; border-radius: 20px;
  font-size: 10px; font-weight: 700; letter-spacing: .5px;
  color: var(--teal); text-transform: uppercase;
}
.live-dot {
  width: 5px; height: 5px; border-radius: 50%; background: var(--teal);
  animation: pulse 1.4s ease-in-out infinite;
}
@keyframes pulse { 0%,100% { opacity: 1; } 50% { opacity: .3; } }
.panel-meta {
  padding: 14px 18px 10px;
  border-bottom: 1px solid rgba(255,255,255,0.06);
}
.panel-meta-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; }
.panel-meta-row:last-child { margin-bottom: 0; }
.panel-meta-label { font-size: 11px; color: rgba(255,255,255,0.35); }
.panel-meta-val { font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.75); }
.panel-bids { padding: 14px 18px; display: flex; flex-direction: column; gap: 10px; }
.bid-row {
  display: flex; align-items: center; gap: 10px;
  opacity: 0; transform: translateX(8px);
  transition: opacity .4s ease, transform .4s ease;
}
.bid-row.show { opacity: 1; transform: none; }
.bid-supplier {
  font-size: 12px; font-weight: 500; color: rgba(255,255,255,0.6);
  width: 110px; flex-shrink: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.bid-bar-wrap { flex: 1; height: 6px; background: rgba(255,255,255,0.07); border-radius: 3px; overflow: hidden; }
.bid-bar { height: 100%; border-radius: 3px; background: rgba(36,97,219,0.6); width: 0%; transition: width 1s ease; }
.bid-bar.winner { background: var(--teal); }
.bid-price { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.8); min-width: 52px; text-align: right; }
.bid-price.struck { text-decoration: line-through; color: rgba(255,255,255,0.3); font-weight: 400; }
.bid-tag { font-size: 10px; font-weight: 700; letter-spacing: .3px; padding: 2px 7px; border-radius: 4px; white-space: nowrap; flex-shrink: 0; }
.bid-tag.neg  { background: rgba(36,97,219,0.2); color: #7EB0FF; }
.bid-tag.win  { background: rgba(0,243,255,0.12); color: var(--teal); }
.bid-tag.wait { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.3); }
.panel-status {
  margin: 0 18px 14px;
  background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.07);
  border-radius: 8px; padding: 12px 14px;
  display: flex; align-items: center; gap: 10px; min-height: 44px;
}
.status-icon { font-size: 14px; flex-shrink: 0; }
.status-text { font-size: 12px; color: rgba(255,255,255,0.5); line-height: 1.4; }
.status-text strong { color: rgba(255,255,255,0.85); }
.panel-footer {
  padding: 12px 18px; border-top: 1px solid rgba(255,255,255,0.06);
  display: flex; justify-content: space-between; align-items: center;
}
.panel-footer-stat { text-align: center; }
.pfs-num  { font-size: 17px; font-weight: 700; color: #fff; letter-spacing: -0.5px; }
.pfs-num span { color: var(--teal); }
.pfs-label { font-size: 10px; color: rgba(255,255,255,0.35); margin-top: 1px; }
 
@media (max-width: 860px) {
  .hero-inner { grid-template-columns: 1fr; gap: 48px; }
  .hero-left { padding-top: 16px; }
}
 
.hero-pill {
  display: inline-flex; align-items: center; gap: 7px;
  font-size: 11px; font-weight: 600; letter-spacing: .8px; text-transform: uppercase;
  color: var(--teal);
  background: rgba(0,243,255,0.1); border: 1px solid rgba(0,243,255,0.25);
  padding: 5px 12px; border-radius: 100px; margin-bottom: 28px;
}
.hero-pill span { width: 5px; height: 5px; border-radius: 50%; background: var(--teal); }
.hero h1 {
  font-size: clamp(34px, 4.5vw, 54px); font-weight: 700;
  color: #fff; line-height: 1.1; letter-spacing: -1.5px;
  max-width: 700px; margin-bottom: 20px;
}
.hero-desc {
  font-size: 17px; line-height: 1.7; font-weight: 400;
  color: rgba(255,255,255,0.55); max-width: 540px; margin-bottom: 36px;
}
.hero-cta {
  display: inline-flex; align-items: center; gap: 8px;
  background-color: transparent; color: #fff;
  font-family: 'Inter', Sans-serif;
  font-size: 15px; font-weight: 500; line-height: 1em; text-decoration: none;
  border-style: solid; border-width: 2px; border-color: #fff;
  border-radius: 50px; padding: 17px 25px;
  transition: background-color .18s, color .18s;
}
.hero-cta:hover { background-color: #fff; color: #0035af; border-color: #fff; }
.hero-cta svg { width: 16px; height: 16px; }
 
/* ── SECTION LABELS ── */
.sec-label { font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase; color: var(--blue); margin-bottom: 12px; }
.sec-title { font-size: clamp(26px, 3vw, 38px); font-weight: 700; letter-spacing: -1px; line-height: 1.15; color: var(--text); margin-bottom: 14px; }
.sec-body { font-size: 16px; line-height: 1.75; color: var(--text-2); max-width: 660px; margin-bottom: 56px; }
 
/* ── CHALLENGE ── */
.challenge { background: var(--gray-bg); }
.challenge-lead { background: #fff; border: 1px solid var(--gray-line); border-radius: var(--radius); padding: 32px 36px; margin-bottom: 40px; }
.challenge-lead p { font-size: 16px; line-height: 1.8; color: var(--text-2); }
.challenge-lead strong { color: var(--text); font-weight: 600; }
.challenge-cards { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.chal-card { background: #fff; border: 1px solid var(--gray-line); border-radius: var(--radius); padding: 28px 32px; transition: border-color .2s, box-shadow .2s; }
.chal-card:hover { border-color: rgba(0,54,176,0.2); box-shadow: 0 4px 20px rgba(0,54,176,0.06); }
.chal-icon { font-size: 24px; margin-bottom: 14px; }
.chal-card h3 { font-size: 16px; font-weight: 600; margin-bottom: 10px; letter-spacing: -0.2px; }
.chal-card p { font-size: 14px; color: var(--text-2); line-height: 1.65; }
.chal-cost { margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--gray-line); display: flex; gap: 8px; align-items: flex-start; }
.cost-label { font-size: 11px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: #fff; background: #E04444; padding: 2px 8px; border-radius: 4px; white-space: nowrap; flex-shrink: 0; margin-top: 1px; }
.cost-text { font-size: 13px; color: var(--text-3); line-height: 1.5; }
 
/* ── INTRODUCING ANA ── */
.ana-intro { background: #fff; }
.ana-headline { font-size: clamp(26px, 3vw, 38px); font-weight: 700; letter-spacing: -1px; line-height: 1.15; color: var(--text); margin-bottom: 14px; max-width: 680px; }
.ana-sub { font-size: 16px; line-height: 1.75; color: var(--text-2); max-width: 620px; margin-bottom: 56px; }
.ana-sub strong { color: var(--text); }
.sol-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.sol-card { border: 1px solid var(--gray-line); border-radius: var(--radius); padding: 32px; background: #fff; transition: border-color .2s, box-shadow .2s; }
.sol-card:hover { border-color: rgba(0,54,176,0.2); box-shadow: 0 4px 24px rgba(0,54,176,0.07); }
.sol-card.featured { background: var(--navy); border-color: rgba(255,255,255,0.08); grid-column: 1 / -1; }
.sol-num { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 7px; background: var(--blue-pale); color: var(--blue); font-size: 12px; font-weight: 700; margin-bottom: 16px; }
.sol-card.featured .sol-num { background: rgba(36,97,219,0.3); color: #7EB0FF; }
.sol-card h3 { font-size: 17px; font-weight: 600; margin-bottom: 10px; letter-spacing: -0.2px; }
.sol-card.featured h3 { color: #fff; }
.sol-card p { font-size: 14px; color: var(--text-2); line-height: 1.7; }
.sol-card.featured p { color: rgba(255,255,255,0.6); }
.feat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 32px; }
.feat-item h4 { font-size: 14px; font-weight: 600; color: #fff; margin-bottom: 8px; }
.feat-item p  { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.65; }
 
/* ── BUILT FOR CATEGORY ── */
.cat-specific { background: var(--gray-bg); }
.spec-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.spec-card { background: #fff; border: 1px solid var(--gray-line); border-radius: var(--radius); padding: 28px 32px; display: flex; gap: 20px; align-items: flex-start; }
.spec-num { font-size: 28px; font-weight: 700; color: var(--blue); line-height: 1; flex-shrink: 0; letter-spacing: -1px; padding-top: 2px; min-width: 36px; }
.spec-card h3 { font-size: 16px; font-weight: 600; margin-bottom: 8px; letter-spacing: -0.2px; }
.spec-card p { font-size: 14px; color: var(--text-2); line-height: 1.65; }
 
/* ── METRICS ── */
.metrics { background: linear-gradient(135deg, #001a5e 0%, #00267d 100%); position: relative; overflow: hidden; }
.metrics .sec-label { color: var(--teal); }
.metrics .sec-title { color: #fff; }
.metrics .sec-body { color: rgba(255,255,255,0.45); margin-bottom: 48px; }
.metrics-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; }
.metric-block { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); padding: 40px 32px; text-align: center; }
.metrics-row .metric-block:first-child { border-radius: var(--radius) 0 0 var(--radius); }
.metrics-row .metric-block:last-child  { border-radius: 0 var(--radius) var(--radius) 0; }
.metric-icon { font-size: 24px; margin-bottom: 16px; }
.metric-num { font-size: 52px; font-weight: 700; color: #fff; letter-spacing: -2px; line-height: 1; margin-bottom: 10px; }
.metric-num span { color: var(--teal); }
.metric-label { font-size: 14px; color: rgba(255,255,255,0.45); line-height: 1.5; }
 
/* ── CTA ── */
.cta-section { background: var(--gray-bg); }
.cta-box { background: linear-gradient(135deg, #001a5e 0%, #00267d 100%); border-radius: 20px; padding: 64px; text-align: center; position: relative; overflow: hidden; }
.cta-box::before { content: ''; position: absolute; top: -80px; left: 50%; transform: translateX(-50%); width: 500px; height: 300px; border-radius: 50%; background: radial-gradient(circle, rgba(36,97,219,0.28) 0%, transparent 70%); pointer-events: none; }
.cta-box h2 { font-size: clamp(28px, 3vw, 40px); font-weight: 700; color: #fff; letter-spacing: -1px; margin-bottom: 40px; position: relative; }
.trust-list { display: flex; flex-direction: column; gap: 12px; max-width: 440px; margin: 0 auto 48px; text-align: left; position: relative; }
.trust-item { display: flex; align-items: flex-start; gap: 10px; }
.trust-tick { color: var(--teal); font-size: 15px; flex-shrink: 0; margin-top: 1px; }
.trust-item span { font-size: 15px; color: rgba(255,255,255,0.7); line-height: 1.5; }
.cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; position: relative; }
.btn-solid {
  display: inline-flex; align-items: center; justify-content: center;
  background-color: transparent; font-family: 'Inter', Sans-serif;
  font-size: 15px; font-weight: 500; line-height: 1em; color: #fff;
  border-style: solid; border-width: 2px; border-color: #fff;
  border-radius: 50px; padding: 17px 25px;
  text-decoration: none; transition: background-color .18s, color .18s;
}
.btn-solid:hover { background-color: #fff; color: #0035af; border-color: #fff; }
.btn-line {
  display: inline-flex; align-items: center; justify-content: center;
  background-color: transparent; font-family: 'Inter', Sans-serif;
  font-size: 15px; font-weight: 500; line-height: 1em; color: #fff;
  border-style: solid; border-width: 2px; border-color: #fff;
  border-radius: 50px; padding: 17px 25px;
  text-decoration: none; transition: background-color .18s, color .18s;
}
.btn-line:hover { background-color: #fff; color: #0035af; border-color: #fff; }
 
/* ── FOOTER ── */
footer { background: #00103a; padding: 32px 24px; text-align: center; border-top: 1px solid rgba(255,255,255,0.06); }
footer p { font-size: 13px; color: rgba(255,255,255,0.25); }
footer a { color: rgba(255,255,255,0.35); text-decoration: none; }
 
/* ── PR TO AWARD JOURNEY ── */
.journey { margin-bottom: 56px; }
.journey-label { font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: var(--text-3); margin-bottom: 20px; }
.journey-track { display: grid; grid-template-columns: repeat(7, 1fr); position: relative; }
.journey-track::before { content: ''; position: absolute; top: 22px; left: calc(100% / 14); right: calc(100% / 14); height: 2px; background: linear-gradient(90deg, var(--blue) 0%, rgba(0,54,176,0.15) 100%); z-index: 0; }
.j-step { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 0 6px; position: relative; z-index: 1; cursor: default; }
.j-dot { width: 44px; height: 44px; border-radius: 50%; background: #fff; border: 2px solid var(--gray-line); display: flex; align-items: center; justify-content: center; margin-bottom: 14px; transition: border-color .2s, background .2s, transform .2s; font-size: 13px; font-weight: 700; color: var(--text-3); flex-shrink: 0; }
.j-step:hover .j-dot { border-color: var(--blue); background: var(--blue-pale); color: var(--blue); transform: scale(1.1); }
.j-step.active .j-dot { background: var(--blue); border-color: var(--blue); color: #fff; }
.j-step:first-child .j-dot { border-color: var(--blue); background: var(--blue); color: #fff; }
.j-step:last-child .j-dot  { border-color: var(--blue); background: linear-gradient(135deg, #2461db, #00f3ff); color: #fff; }
.j-step h4 { font-size: 12px; font-weight: 600; color: var(--text); margin-bottom: 5px; line-height: 1.3; }
.j-step p  { font-size: 11px; color: var(--text-3); line-height: 1.5; }
.journey-detail { margin-top: 24px; background: linear-gradient(135deg, #001a5e, #00267d); border: 1px solid rgba(255,255,255,0.08); border-radius: var(--radius); padding: 20px 28px; display: flex; align-items: flex-start; gap: 16px; min-height: 72px; transition: opacity .25s; }
.jd-step-tag { font-size: 11px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase; color: var(--teal); white-space: nowrap; padding-top: 1px; flex-shrink: 0; }
.jd-divider { width: 1px; background: rgba(255,255,255,0.1); align-self: stretch; flex-shrink: 0; }
.jd-text { font-size: 14px; color: rgba(255,255,255,0.65); line-height: 1.65; }
.jd-text strong { color: #fff; font-weight: 600; }
 
/* ── REVEAL ── */
.reveal { opacity: 0; transform: translateY(18px); transition: opacity .5s ease, transform .5s ease; }
.reveal.in { opacity: 1; transform: none; }

.breadcrumbana {
  font-family: 'Inter', sans-serif;
  font-size: 14px;
  padding: 16px 0;
  color: #555;
}
.breadcrumbana a {
  color: #fff;
  text-decoration: none;
  transition: color 0.2s;
}
.breadcrumbana a:hover {
  color: #00f3ff;
  text-decoration: underline;
}
.breadcrumbana .separator {
  margin: 0 8px;
  color: #999;
}
.breadcrumbana .current {
  color: #00f3ff;
  font-weight: 500;
}

body p[class]:not(.announcement-bar) {
  margin-bottom: 20px !important;
}
.elementor-element {
    --widgets-spacing-row: 0px !important;
}
.e-n-menu-item .elementor-element {
    --widgets-spacing-row: 15px !important;
}

body h1,body h2{
    text-transform: initial !important
}
/* ── RESPONSIVE ── */
@media (max-width: 860px) {
  .hero-inner { grid-template-columns: 1fr; gap: 40px; }
  .hero-right { display: none; }
}
@media (max-width: 800px) {
  .challenge-cards, .sol-grid, .spec-grid { grid-template-columns: repeat(2, 1fr); }
  .sol-card.featured { grid-column: 1 / -1; }
  .feat-grid { grid-template-columns: 1fr; }
  .metrics-row { grid-template-columns: 1fr; }
  .metrics-row .metric-block:first-child, .metrics-row .metric-block:last-child { border-radius: var(--radius); }
  .cta-box { padding: 40px 24px; }
  .nav-cats { display: none; }
  .journey-track { grid-template-columns: 1fr; gap: 0; }
  .journey-track::before { display: none; }
  .j-step {
        flex-direction: row;
        text-align: left;
        gap: 21px;
        padding: 12px 0;
        align-items: center;
    }
  .j-dot { flex-shrink: 0; margin-bottom: 0; }
  .journey-detail { flex-direction: column; gap: 8px; }
}
@media (max-width: 480px) {
  .challenge-cards, .sol-grid, .spec-grid { grid-template-columns: 1fr; }
  .cta-btns { flex-direction: column; align-items: center; }
  .btn-solid, .btn-line { width: 100%; max-width: 300px; }
  .wrap { padding: 0 16px; }
}

.drkcta {
    background-color: #0036B000 !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #0035af !important;
    border-style: solid !important;
    border-width: 2px 2px 2px 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px 50px 50px 50px !important;
    padding: 13px 18px 13px 18px !important;
}
.drkcta:hover {
    background-color: #0035af !important;
    font-family: "Inter", Sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #fff !important;
    border-style: solid !important;
    border-width: 2px 2px 2px 2px !important;
    border-color: #0036B0 !important;
    border-radius: 50px 50px 50px 50px !important;
    padding: 13px 18px 13px 18px !important;
}
.ctablock{
    margin-top: 30px !important;
}
.ctablock.textctr{text-align:center;}

</style>

<body>
 
<!-- NAV -->
 
<!-- ── 1. HERO ── -->
<div class="hero">
  <div class="hero-glow"></div>
  <div class="hero-inner">
 
    <div class="hero-left">
        <div class="breadcrumbana" aria-label="Breadcrumb">
  <a href="https://www.zycus.com/">Home</a>
  <span class="separator">›</span>
  <a href="https://www.zycus.com/solution/merlin-ana">Merlin ANA</a>
  <span class="separator">›</span>
  <a href="https://www.zycus.com/solution/merlin-ana/categories">Categories</a>
  <span class="separator">›</span>
  <span class="current">Facilities and Janitorial</span>
</div>
      <div class="hero-pill"><span></span>Facilities &amp; Janitorial Consumables</div>
      <h1>Your Janitorial Contracts Renew Every Year. Nobody Negotiates Them.</h1>
      <p class="hero-desc">Merlin ANA autonomously negotiates facilities consumables — cleaning chemicals, paper products, restroom supplies — within your procurement guardrails, breaking the cycle of auto-delivery contracts that quietly inflate costs year after year.</p>
      <a class="hero-cta" href="/request-a-demo">
        See ANA in Action
        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
      </a>
    </div>
 
    <div class="hero-right">
      <div class="ana-panel">
        <div class="panel-header">
          <span class="panel-header-title">ANA · Active Negotiation</span>
          <div class="live-badge"><div class="live-dot"></div>Live</div>
        </div>
        <div class="panel-meta">
          <div class="panel-meta-row"><span class="panel-meta-label">Item</span><span class="panel-meta-val">Janitorial Consumables Bundle — 12 sites</span></div>
          <div class="panel-meta-row"><span class="panel-meta-label">Category</span><span class="panel-meta-val">Facilities — Cleaning &amp; Restroom Supplies</span></div>
          <div class="panel-meta-row"><span class="panel-meta-label">Trigger</span><span class="panel-meta-val">12 auto-renewals intercepted, 90 days out</span></div>
        </div>
        <div class="panel-bids">
          <div class="bid-row" id="bid-0">
            <span class="bid-supplier">Grainger Facility</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-0"></div></div>
            <span class="bid-price struck" id="price-0">$4,320</span>
            <span class="bid-tag neg" id="tag-0">Negotiating</span>
          </div>
          <div class="bid-row" id="bid-1">
            <span class="bid-supplier">Waxie Sanitary</span>
            <div class="bid-bar-wrap"><div class="bid-bar bid-bar winner" id="bar-1"></div></div>
            <span class="bid-price" id="price-1">$3,696</span>
            <span class="bid-tag win" id="tag-1">Best Value</span>
          </div>
          <div class="bid-row" id="bid-2">
            <span class="bid-supplier">Diversey Supply</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-2"></div></div>
            <span class="bid-price" id="price-2">$3,900</span>
            <span class="bid-tag neg" id="tag-2">Round 2</span>
          </div>
          <div class="bid-row" id="bid-3">
            <span class="bid-supplier">Imperial Dade</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-3"></div></div>
            <span class="bid-price" id="price-3">$4,150</span>
            <span class="bid-tag wait" id="tag-3">Pending</span>
          </div>
        </div>
        <div class="panel-status">
          <span class="status-icon" id="status-icon">⚡</span>
          <span class="status-text" id="status-text"><strong>Volume consolidation unlocked.</strong> 8 department orders bundled. Waxie Sanitary leading at $3,696 — 14% below list price.</span>
        </div>
        <div class="panel-footer">
          <div class="panel-footer-stat">
            <div class="pfs-num" id="saving-pct">14<span>%</span></div>
            <div class="pfs-label">Below auto-renewal rate</div>
          </div>
          <div class="panel-footer-stat">
            <div class="pfs-num">4</div>
            <div class="pfs-label">Suppliers competing</div>
          </div>
          <div class="panel-footer-stat">
            <div class="pfs-num">12</div>
            <div class="pfs-label">Sites consolidated</div>
          </div>
          <div class="panel-footer-stat">
            <div class="pfs-num">0<span>h</span></div>
            <div class="pfs-label">Human effort</div>
          </div>
        </div>
      </div>
    </div>
 
  </div>
</div>
 
<!-- ── 2. THE CHALLENGE ── -->
<section class="challenge">
  <div class="wrap">
    <div class="sec-label">The Challenge</div>
    <h2 class="sec-title">Why Facilities Consumables Are Your Set-It-and-Forget-It Cost Trap</h2>
 
    <div class="challenge-lead reveal">
      <p>Facilities and janitorial consumables — cleaning chemicals, paper towels, trash bags, restroom supplies, floor care products — keep your buildings operational and presentable. Across offices, warehouses, retail locations, and facilities, they represent <strong>4–8% of your indirect spend.</strong></p>
      <br>
      <p>The problem? Facilities consumables operate on auto-pilot. Facility managers set up auto-delivery contracts with local distributors, renew them annually without review, and accept quiet 5–8% price increases as "industry standard." <strong>Procurement never sees these purchases because they're managed building-by-building, supplier-by-supplier.</strong></p>
    </div>
 
    <div class="challenge-cards">
      <div class="chal-card reveal">
        <div class="chal-icon">🔄</div>
        <h3>Auto-Delivery Contracts Renew Without Competition</h3>
        <p>Facility managers sign annual auto-delivery contracts with local janitorial distributors — then forget about them as shipments arrive automatically, year after year.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">5–10% annual price increases accepted without negotiation. Same supplier, same products, higher prices every year.</span>
        </div>
      </div>
 
      <div class="chal-card reveal">
        <div class="chal-icon">🏢</div>
        <h3>Every Location Uses "Their Distributor"</h3>
        <p>Chicago facility uses one janitorial supplier. Dallas uses a different one. Atlanta has their preferred vendor. Zero coordination, zero enterprise visibility.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">No enterprise volume leverage. Same cleaning chemical, different prices across 20 locations.</span>
        </div>
      </div>
 
      <div class="chal-card reveal">
        <div class="chal-icon">📦</div>
        <h3>Convenience Over Competition</h3>
        <p>Facility managers value relationship and reliability — ordering from distributors they trust without exploring alternatives or inviting any competitive pressure.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">Paying relationship premiums. No market benchmarking. Missing volume consolidation opportunities.</span>
        </div>
      </div>
 
      <div class="chal-card reveal">
        <div class="chal-icon">🚫</div>
        <h3>Procurement Has Zero Visibility</h3>
        <p>Facilities consumables are budgeted to facility operations, not procurement. Orders happen through standing contracts or P-cards — invisible to spend analysis.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">No cost control. No vendor management. Millions in unmanaged, unoptimized tail spend.</span>
        </div>
      </div>
    </div>
     <p class="ctablock textctr"><a class="drkcta" href="/solution/autonomous-negotiation-agents-datasheet">
        Download Merlin ANA Datasheet</a></p>
  </div>
</section>
 
<!-- ── 3. INTRODUCING ANA ── -->
<section class="ana-intro">
  <div class="wrap">
    <div class="sec-label">Introducing ANA</div>
    <h2 class="ana-headline">Autonomous Negotiation Agents: Built for Facilities Consumables Tail Spend</h2>
    <p class="ana-sub">What if every facilities consumable contract — cleaning chemicals, paper products, trash bags, restroom supplies — was automatically reviewed before renewal, competitively re-bid, and negotiated for volume pricing and service terms?<br><br><strong>That's Merlin ANA.</strong> Autonomous agents monitor facilities consumable contracts, engage qualified distributors 90 days before renewal, and negotiate competitively — all within your facility standards and compliance requirements.</p>
 
    <!-- PR TO AWARD JOURNEY -->
    <div class="journey reveal">
      <div class="journey-label">How it works — Request to Award</div>
      <div class="journey-track" id="journey">
 
        <div class="j-step" data-index="0"
          data-tag="Step 1 — Request Raised"
          data-detail="A facilities consumable contract renewal is detected — 90 days before expiration — or a new standing order request is submitted through Merlin Intake. ANA picks it up immediately, identifies all related contracts across other sites, and begins consolidating demand before triggering the competitive sourcing event.">
          <div class="j-dot">PR</div>
          <h4>Renewal Detected</h4>
          <p>Contract expiry flagged 90 days out</p>
        </div>
 
        <div class="j-step" data-index="1"
          data-tag="Step 2 — Demand Consolidation"
          data-detail="Before sending a single RFQ, ANA's <strong>Opportunity Detection Agent</strong> scans for similar requests across all departments and locations. A toner order from Finance gets bundled with similar requests from HR, Marketing, and Legal — creating volume leverage that no individual department could achieve alone.">
          <div class="j-dot">01</div>
          <h4>Demand Consolidated</h4>
          <p>Cross-department orders bundled</p>
        </div>
 
        <div class="j-step" data-index="2"
          data-tag="Step 3 — Sourcing Event Created"
          data-detail="The <strong>Event Creation Agent</strong> auto-builds a sourcing event from the consolidated demand — complete with item specs, quantity totals across locations, delivery requirements per site, and historical pricing benchmarks. What used to require a category manager takes seconds.">
          <div class="j-dot">02</div>
          <h4>Sourcing Event Created</h4>
          <p>RFQ built with consolidated volume</p>
        </div>
 
        <div class="j-step" data-index="3"
          data-tag="Step 4 — Suppliers Identified"
          data-detail="The <strong>Supplier Recommendation Agent</strong> shortlists qualified office supply vendors — national distributors, regional suppliers, and specialist providers — evaluated on pricing history, delivery capability, catalog breadth, and compliance credentials.">
          <div class="j-dot">03</div>
          <h4>Suppliers Identified</h4>
          <p>Qualified vendors shortlisted</p>
        </div>
 
        <div class="j-step" data-index="4"
          data-tag="Step 5 — Bids Collected"
          data-detail="The <strong>Bid Collection Agent</strong> sends RFQs simultaneously to all shortlisted suppliers, collects their responses, normalizes them for fair comparison across item specs and delivery terms, and chases non-responsive vendors — all without manual intervention.">
          <div class="j-dot">04</div>
          <h4>Bids Collected</h4>
          <p>RFQs sent, responses normalized</p>
        </div>
 
        <div class="j-step" data-index="5"
          data-tag="Step 6 — Autonomous Negotiation"
          data-detail="The <strong>Autonomous Negotiation Agent</strong> conducts multi-round negotiations — pushing on unit price, volume discounts, delivery frequency, minimum order quantities, and payment terms simultaneously. It uses consolidated demand as leverage, securing pricing no single department could achieve independently.">
          <div class="j-dot">05</div>
          <h4>Autonomous Negotiation</h4>
          <p>Volume leverage, multi-round negotiation</p>
        </div>
 
        <div class="j-step" data-index="6"
          data-tag="Step 7 — Award &amp; PO Created"
          data-detail="The <strong>Award Agent</strong> selects the best-value supplier, splits delivery to the relevant departments and locations, and the <strong>PR Sync Agent</strong> creates POs for each — syncing everything back to your ERP. Full audit trail. Zero manual steps.">
          <div class="j-dot">PO</div>
          <h4>Award &amp; PO Created</h4>
          <p>Split delivery, POs synced to ERP</p>
        </div>
 
      </div>
      <div class="journey-detail" id="journey-detail">
        <span class="jd-step-tag" id="jd-tag">Step 1 — Request Raised</span>
        <div class="jd-divider"></div>
        <p class="jd-text" id="jd-text">A facilities consumable contract renewal is detected — 90 days before expiration — or a new standing order request is submitted through Merlin Intake. ANA picks it up immediately, identifies all related contracts across other sites, and begins consolidating demand before triggering the competitive sourcing event.</p>
      </div>
    </div>
 
    <div class="sol-grid">
      <div class="sol-card reveal">
        <div class="sol-num">01</div>
        <h3>Intelligent Supplier Recommendation</h3>
        <p>ANA identifies the right janitorial suppliers for every facility by analyzing product quality specifications, delivery capabilities, geographic service coverage, and compliance certifications — matching requirements with distributors who offer competitive enterprise pricing, not just convenient local relationships.</p>
      </div>
 
      <div class="sol-card reveal">
        <div class="sol-num">02</div>
        <h3>Autonomous Negotiation</h3>
        <p>ANA negotiates facilities consumable contracts before auto-renewal — conducting multi-round competitive bidding for cleaning chemicals, paper products, and supplies. Even standing contracts benefit from automated renegotiation that facility managers would never have time to conduct manually.</p>
      </div>
 
      <div class="sol-card reveal">
        <div class="sol-num">03</div>
        <h3>Optimization Beyond Price</h3>
        <p>Facilities consumable decisions aren't just about unit cost. Merlin ANA considers delivery frequency, minimum order quantities, emergency restocking capabilities, eco-friendly product options, and payment terms — ensuring facilities get reliable supply at optimal total cost.</p>
      </div>
 
      <div class="sol-card reveal">
        <div class="sol-num">04</div>
        <h3>Guardrail-Driven Autonomy</h3>
        <p>ANA operates exclusively within your facility standards: approved product specifications, green cleaning requirements, safety compliance, preferred distributor frameworks, and budget authorities. Every contract follows your guardrails while breaking the auto-renewal cycle that allows costs to creep upward.</p>
      </div>
 
      <div class="sol-card featured reveal">
        <div class="sol-num">05</div>
        <h3>Human-in-the-Loop Control</h3>
        <p>ANA handles contract renegotiation autonomously while giving facility and procurement teams full visibility. Monitor upcoming renewals, review competitive bids, adjust product specifications, or intervene when facility-specific requirements demand customisation — without managing daily ordering.</p>
        <div class="feat-grid">
          <div class="feat-item">
            <h4>Renewal Calendar Visibility</h4>
            <p>See every upcoming facilities contract renewal in one view — 90, 60, and 30 days out — so nothing auto-renews without competitive review.</p>
          </div>
          <div class="feat-item">
            <h4>Adjustable Autonomy</h4>
            <p>Full autonomous renegotiation for standard consumables, guided mode for specialised facility requirements. You set the boundaries — the agentic AI executes within them.</p>
          </div>
          <div class="feat-item">
            <h4>Always in Control</h4>
            <p>Override, pause, or redirect any negotiation at any point. ANA augments your facility team — it never overrides their operational judgment.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
 
<!-- ── 4. BUILT FOR OFFICE SUPPLIES ── -->
<section class="cat-specific">
  <div class="wrap">
    <div class="sec-label">Built for Facilities</div>
    <h2 class="sec-title">Designed for Facilities Consumables Reality, Not Procurement Theory</h2>
    <p class="sec-body">Facilities consumables don't follow RFQ cycles. They're ordered on standing contracts, delivered automatically, and managed by facility operations — not procurement. ANA is built for this operational reality.</p>
 
    <div class="spec-grid">
      <div class="spec-card reveal">
        <div class="spec-num">1</div>
        <div>
          <h3>Breaks the Auto-Renewal Cycle</h3>
          <p>Instead of contracts quietly renewing year after year, ANA triggers competitive renegotiation 90 days before expiration — introducing market discipline to relationships that have operated without competitive pressure for years.</p>
        </div>
      </div>
 
      <div class="spec-card reveal">
        <div class="spec-num">2</div>
        <div>
          <h3>Consolidates Without Disrupting Operations</h3>
          <p>Facilities can't run out of paper towels or trash bags. ANA consolidates suppliers strategically — maintaining supply continuity while leveraging enterprise volume across locations to negotiate better terms.</p>
        </div>
      </div>
 
      <div class="spec-card reveal">
        <div class="spec-num">3</div>
        <div>
          <h3>Multi-Location Intelligence</h3>
          <p>Your Boston office orders cleaning chemicals at one price. Your Seattle office orders the same chemical at 25% more. ANA identifies these discrepancies and negotiates consistent enterprise pricing across all locations.</p>
        </div>
      </div>
 
      <div class="spec-card reveal">
        <div class="spec-num">4</div>
        <div>
          <h3>Balances Standardization With Local Needs</h3>
          <p>Some facilities need specialised cleaning products (healthcare-grade disinfectants, food-safe chemicals). Others can use standard consumables. ANA applies the right procurement strategy — standardising commodities while accommodating facility-specific requirements.</p>
        </div>
      </div>
    </div>
  </div>
</section>
 
<!-- ── 5. METRICS ── -->
<section class="metrics">
  <div class="wrap">
    <div class="sec-label">Impact</div>
    <h2 class="sec-title">The Real Impact of Managing Facilities Consumables Tail Spend</h2>
    <p class="sec-body">What happens when facilities consumable contracts stop auto-renewing and start facing competitive pressure — automatically, before every renewal.</p>
    <div class="metrics-row">
      <div class="metric-block reveal">
        <div class="metric-icon">💰</div>
        <div class="metric-num" style="font-size:36px;">$500K<span>–1.5M</span></div>
        <div class="metric-label">Average annual cost savings<br>on $4–8M facilities consumables spend</div>
      </div>
      <div class="metric-block reveal">
        <div class="metric-icon">⚡</div>
        <div class="metric-num">12–20<span>%</span></div>
        <div class="metric-label">Tail spend reduction<br>vs. auto-renewal baseline</div>
      </div>
      <div class="metric-block reveal">
        <div class="metric-icon">✅</div>
        <div class="metric-num">100<span>%</span></div>
        <div class="metric-label">Facility standards compliance<br>on every contract</div>
      </div>
    </div>
  </div>
</section>
 
<!-- ── 6. CTA ── -->
<section class="cta-section" id="cta">
  <div class="wrap">
    <div class="cta-box">
      <h2>Stop Auto-Renewing Janitorial Contracts at 5–10% Annual Increases</h2>
      <div class="trust-list">
        <div class="trust-item"><span class="trust-tick">✓</span><span>Trusted by 50+ enterprises managing $2B+ in tail spend</span></div>
        <div class="trust-item"><span class="trust-tick">✓</span><span>SOC2 &amp; ISO certified | Enterprise-grade security</span></div>
        <div class="trust-item"><span class="trust-tick">✓</span><span>Integrates with SAP, Oracle, Workday, Coupa, Ariba</span></div>
        <div class="trust-item"><span class="trust-tick">✓</span><span>15-day pilot program — risk-free results</span></div>
      </div>
      <div class="cta-btns">
        <a class="btn-solid" href="/request-a-demo">Start Your 15-Day Pilot</a>
        <a class="btn-line"  href="/request-a-demo">Talk to an Expert</a>
      </div>
    </div>
  </div>
</section>
 
 
<script>
  // ── Hero panel animation ──
  const panelStates = [
    {
      icon: '🔍', text: '<strong>12 auto-renewals detected.</strong> Contracts expiring in 90 days. ANA consolidating 12-site demand and sending RFQs.',
      bars: [0,0,0,0], prices: ['$84,200','$71,400','$74,800','$80,100'],
      tags: ['wait','wait','wait','wait'], tagLabels: ['Invited','Invited','Invited','Invited'],
      struck: [], savePct: '0',
    },
    {
      icon: '📥', text: '<strong>Bids received.</strong> Waxie Sanitary leads at $3,696. Volume consolidation working — 4 suppliers competing.',
      bars: [88,80,84,90], prices: ['$84,200','$71,400','$74,800','$80,100'],
      tags: ['neg','win','neg','wait'], tagLabels: ['Negotiating','Best Value','Round 1','Pending'],
      struck: [], savePct: '9',
    },
    {
      icon: '⚡', text: '<strong>Round 2 underway.</strong> ANA countered Staples at $3,950. Waxie Sanitary holding — next-day delivery, net-30 locked.',
      bars: [84,80,84,90], prices: ['$3,950','$71,400','$74,800','$80,100'],
      tags: ['neg','win','neg','wait'], tagLabels: ['Negotiating','Best Value','Round 2','Pending'],
      struck: [0], savePct: '14',
    },
    {
      icon: '✅', text: '<strong>Award complete.</strong> Waxie Sanitary selected — $3,696, next-day delivery to 8 locations, net-30. POs syncing.',
      bars: [84,80,84,90], prices: ['$3,950','$71,400','$74,800','$80,100'],
      tags: ['wait','win','wait','wait'], tagLabels: ['Declined','Awarded','Declined','Declined'],
      struck: [0,2,3], savePct: '14',
    },
  ];
 
  function applyPanelState(s) {
    document.getElementById('status-icon').textContent = s.icon;
    document.getElementById('status-text').innerHTML   = s.text;
    document.getElementById('saving-pct').innerHTML    = s.savePct + '<span>%</span>';
    s.prices.forEach((p,i) => {
      const el = document.getElementById('price-'+i);
      el.textContent = p; el.classList.toggle('struck', s.struck.includes(i));
    });
    s.tags.forEach((t,i) => {
      const el = document.getElementById('tag-'+i);
      el.className = 'bid-tag '+t; el.textContent = s.tagLabels[i];
    });
    s.bars.forEach((w,i) => {
      const bar = document.getElementById('bar-'+i);
      bar.style.width = w+'%';
      bar.className = 'bid-bar'+(i===1?' winner':'');
    });
  }
 
  function runPanelLoop() {
    applyPanelState(panelStates[0]);
    [0,1,2,3].forEach(i => {
      const b = document.getElementById('bar-'+i); if(b) b.style.width='0%';
      setTimeout(() => { const r = document.getElementById('bid-'+i); if(r) r.classList.add('show'); }, 300+i*180);
    });
    setTimeout(() => applyPanelState(panelStates[1]), 2000);
    setTimeout(() => applyPanelState(panelStates[2]), 4800);
    setTimeout(() => applyPanelState(panelStates[3]), 7800);
    setTimeout(runPanelLoop, 12000);
  }
  window.addEventListener('load', runPanelLoop);
</script>
 
<script>
  // Journey interaction
  const steps  = document.querySelectorAll('.j-step');
  const tagEl  = document.getElementById('jd-tag');
  const textEl = document.getElementById('jd-text');
  const detail = document.getElementById('journey-detail');
 
  function activate(step) {
    steps.forEach(s => s.classList.remove('active'));
    step.classList.add('active');
    tagEl.textContent = step.dataset.tag;
    textEl.innerHTML  = step.dataset.detail;
    detail.style.opacity = '0';
    requestAnimationFrame(() => { detail.style.transition='opacity .2s'; detail.style.opacity='1'; });
  }
  steps.forEach(step => {
    step.addEventListener('mouseenter', () => activate(step));
    step.addEventListener('click',      () => activate(step));
  });
  steps[0].classList.add('active');
</script>
 
<script>
  const io = new IntersectionObserver(entries => {
    entries.forEach((e,i) => {
      if(e.isIntersecting) { setTimeout(() => e.target.classList.add('in'), i*80); io.unobserve(e.target); }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>
<?php
get_footer(); // This includes the footer.php file
?>