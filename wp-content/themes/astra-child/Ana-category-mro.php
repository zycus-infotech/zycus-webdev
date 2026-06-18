<?php
/*
Template Name: Ana category mro
Description: Custom page template for Ana category mro
*/
get_header();

?>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
 
 .elementor-element {
    --widgets-spacing-row: -1px !important;
}
:root {
  --navy:        #001a5e;
  --navy-dark:   #00103a;
  --navy-mid:    #00267d;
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
 
/* ── NAV ── */
/*nav {*/
/*  position: fixed; top: 0; left: 0; right: 0; z-index: 99;*/
/*  height: 56px;*/
/*  background: rgba(0,26,94,0.96); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px);*/
/*  display: flex; align-items: center; justify-content: space-between;*/
/*  padding: 0 24px;*/
/*  border-bottom: 1px solid rgba(255,255,255,0.07);*/
/*}*/
/*.nav-brand { display: flex; align-items: center; text-decoration: none; }*/
/*.nav-cats { display: flex; gap: 4px; }*/
/*.nav-cat {*/
/*  font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.45);*/
/*  text-decoration: none; padding: 5px 12px; border-radius: 6px;*/
/*  transition: color .15s, background .15s;*/
/*}*/
/*.nav-cat:hover { color: #fff; background: rgba(255,255,255,0.06); }*/
/*.nav-cat.on { color: #fff; }*/
/*.nav-demo {*/
/*  font-family: 'Inter', Sans-serif;*/
/*  font-size: 13px; font-weight: 500; line-height: 1em;*/
/*  color: #fff;*/
/*  background-color: transparent;*/
/*  border-style: solid; border-width: 2px; border-color: #fff;*/
/*  border-radius: 50px;*/
/*  padding: 10px 20px;*/
/*  text-decoration: none;*/
/*  transition: background-color .18s, color .18s;*/
/*}*/
/*.nav-demo:hover { background-color: #fff; color: #0035af; border-color: #fff; }*/
 
/* ── LAYOUT ── */
.wrap { max-width: var(--max); margin: 0 auto; padding: 0 24px; }
section { padding: 80px 0; }
 
/* ── HERO ── */
.hero {
  background: linear-gradient(135deg, #001a5e 0%, #00267d 60%, #002d8a 100%);
  padding: 130px 24px 80px;
  position: relative; overflow: hidden;
}
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
  background-size: 48px 48px;
  pointer-events: none;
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
  border-radius: 16px;
  overflow: hidden;
  backdrop-filter: blur(4px);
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
.panel-meta-row { display: flex; justify-content: space-between; align-items: center; }
.panel-meta-label { font-size: 11px; color: rgba(255,255,255,0.35); }
.panel-meta-val   { font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.75); }
.panel-meta-val.teal { color: var(--teal); }
 
.panel-bids { padding: 14px 18px; display: flex; flex-direction: column; gap: 10px; }
.bid-row {
  display: flex; align-items: center; gap: 10px;
  opacity: 0; transform: translateX(8px);
  transition: opacity .4s ease, transform .4s ease;
}
.bid-row.show { opacity: 1; transform: none; }
.bid-supplier {
  font-size: 12px; font-weight: 500; color: rgba(255,255,255,0.6);
  width: 110px; flex-shrink: 0; white-space: nowrap; overflow: hidden;
  text-overflow: ellipsis;
}
.bid-bar-wrap {
  flex: 1; height: 6px; background: rgba(255,255,255,0.07); border-radius: 3px; overflow: hidden;
}
.bid-bar {
  height: 100%; border-radius: 3px;
  background: rgba(36,97,219,0.6);
  width: 0%; transition: width 1s ease;
}
.bid-bar.winner { background: var(--teal); }
.bid-price {
  font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.8);
  min-width: 52px; text-align: right;
}
.bid-price.struck {
  text-decoration: line-through;
  color: rgba(255,255,255,0.3);
  font-weight: 400;
}
.bid-tag {
  font-size: 10px; font-weight: 700; letter-spacing: .3px;
  padding: 2px 7px; border-radius: 4px; white-space: nowrap; flex-shrink: 0;
}
.bid-tag.neg  { background: rgba(36,97,219,0.2); color: #7EB0FF; }
.bid-tag.win  { background: rgba(0,243,255,0.12); color: var(--teal); }
.bid-tag.wait { background: rgba(255,255,255,0.07); color: rgba(255,255,255,0.3); }
 
.panel-status {
  margin: 0 18px 14px;
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.07);
  border-radius: 8px;
  padding: 12px 14px;
  display: flex; align-items: center; gap: 10px;
  min-height: 44px;
}
.status-icon { font-size: 14px; flex-shrink: 0; }
.status-text { font-size: 12px; color: rgba(255,255,255,0.5); line-height: 1.4; }
.status-text strong { color: rgba(255,255,255,0.85); }
 
.panel-footer {
  padding: 12px 18px;
  border-top: 1px solid rgba(255,255,255,0.06);
  display: flex; justify-content: space-between; align-items: center;
}
.panel-footer-stat { text-align: center; }
.pfs-num  { font-size: 17px; font-weight: 700; color: #fff; letter-spacing: -0.5px; }
.pfs-num span { color: var(--teal); }
.pfs-label { font-size: 10px; color: rgba(255,255,255,0.35); margin-top: 1px; }
body p[class]:not(.announcement-bar) {
  margin-bottom: 20px !important;
}
@media (min-width: 1201px) {
    p:not([class]) {
        margin-bottom: 0 !important;
    }
}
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
  color: rgba(255,255,255,0.55); max-width: 540px; margin-bottom: 36px !important;
}
.hero-cta {
  display: inline-flex; align-items: center; gap: 8px;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px; font-weight: 500; line-height: 1em;
  color: #fff;
  border-style: solid; border-width: 2px; border-color: #fff;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .18s, color .18s;
}
.hero-cta:hover { background-color: #fff; color: #0035af; border-color: #fff; }
.hero-cta svg { width: 16px; height: 16px; }
 
/* ── SECTION LABELS ── */
.sec-label {
  font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;
  color: var(--blue); margin-bottom: 12px;
}
.sec-title {
  font-size: clamp(26px, 3vw, 38px); font-weight: 700;
  letter-spacing: -1px; line-height: 1.15; color: var(--text);
  margin-bottom: 14px;
}
.sec-body {
  font-size: 16px; line-height: 1.75; color: var(--text-2);
  max-width: 660px; margin-bottom: 56px;
}
 
/* ── CHALLENGE SECTION ── */
.challenge { background: var(--gray-bg); }
.challenge-lead {
  background: #fff; border: 1px solid var(--gray-line);
  border-radius: var(--radius); padding: 32px 36px; margin-bottom: 40px;
}
.challenge-lead p { font-size: 16px; line-height: 1.8; color: var(--text-2); }
.challenge-lead strong { color: var(--text); font-weight: 600; }
.challenge-cards {
  display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px;
}
.chal-card {
  background: #fff; border: 1px solid var(--gray-line); border-radius: var(--radius);
  padding: 28px 32px;
  transition: border-color .2s, box-shadow .2s;
}
.chal-card:hover {
  border-color: rgba(0,54,176,0.2);
  box-shadow: 0 4px 20px rgba(0,54,176,0.06);
}
.chal-icon { font-size: 24px; margin-bottom: 14px; }
.chal-card h3 { font-size: 16px; font-weight: 600; margin-bottom: 10px; letter-spacing: -0.2px; }
.chal-card p { font-size: 14px; color: var(--text-2); line-height: 1.65; }
.chal-cost {
  margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--gray-line);
  display: flex; gap: 8px; align-items: flex-start;
}
.cost-label {
  font-size: 11px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
  color: #fff; background: #E04444; padding: 2px 8px; border-radius: 4px;
  white-space: nowrap; flex-shrink: 0; margin-top: 1px;
}
.cost-text { font-size: 13px; color: var(--text-3); line-height: 1.5; }
 
/* ── INTRODUCING ANA ── */
.ana-intro { background: #fff; }
.ana-headline {
  font-size: clamp(26px, 3vw, 38px); font-weight: 700;
  letter-spacing: -1px; line-height: 1.15;
  color: var(--text); margin-bottom: 14px; max-width: 680px;
}
.ana-sub {
  font-size: 16px; line-height: 1.75; color: var(--text-2);
  max-width: 620px; margin-bottom: 56px;
}
.ana-sub strong { color: var(--text); }
 
.sol-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.sol-card {
  border: 1px solid var(--gray-line); border-radius: var(--radius);
  padding: 32px; background: #fff;
  transition: border-color .2s, box-shadow .2s;
}
.sol-card:hover {
  border-color: rgba(0,54,176,0.2);
  box-shadow: 0 4px 24px rgba(0,54,176,0.07);
}
.sol-card.featured {
  background: var(--navy); border-color: rgba(255,255,255,0.08);
  grid-column: 1 / -1;
}
.sol-num {
  display: inline-flex; align-items: center; justify-content: center;
  width: 28px; height: 28px; border-radius: 7px;
  background: var(--blue-pale); color: var(--blue); border-radius: 7px;
  font-size: 12px; font-weight: 700; margin-bottom: 16px;
}
.sol-card.featured .sol-num { background: rgba(36,97,219,0.3); color: #7EB0FF; }
.sol-card h3 { font-size: 17px; font-weight: 600; margin-bottom: 10px; letter-spacing: -0.2px; }
.sol-card.featured h3 { color: #fff; }
.sol-card p { font-size: 14px; color: var(--text-2); line-height: 1.7; }
.sol-card.featured p { color: rgba(255,255,255,0.6); }
 
/* featured 3-col sub-grid */
.feat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 32px; }
.feat-item h4 { font-size: 14px; font-weight: 600; color: #fff; margin-bottom: 8px; }
.feat-item p  { font-size: 13px; color: rgba(255,255,255,0.5); line-height: 1.65; }
 
/* ── BUILT FOR MRO ── */
.mro-specific { background: var(--gray-bg); }
.spec-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.spec-card {
  background: #fff; border: 1px solid var(--gray-line); border-radius: var(--radius);
  padding: 28px 32px; display: flex; gap: 20px; align-items: flex-start;
}
.spec-num {
  font-size: 28px; font-weight: 700; color: var(--blue);
  line-height: 1; flex-shrink: 0; letter-spacing: -1px; padding-top: 2px;
  min-width: 36px;
}
.spec-card h3 { font-size: 16px; font-weight: 600; margin-bottom: 8px; letter-spacing: -0.2px; }
.spec-card p { font-size: 14px; color: var(--text-2); line-height: 1.65; }
 
/* ── METRICS ── */
.metrics { background: linear-gradient(135deg, #001a5e 0%, #00267d 100%); position: relative; overflow: hidden; }
.metrics .sec-label { color: var(--teal); }
.metrics .sec-title { color: #fff; }
.metrics .sec-body { color: rgba(255,255,255,0.45); margin-bottom: 48px; }
.metrics-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1px; }
.metric-block {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.08);
  padding: 40px 32px;
  text-align: center;
  border-radius: 0;
}
.metrics-row .metric-block:first-child { border-radius: var(--radius) 0 0 var(--radius); }
.metrics-row .metric-block:last-child  { border-radius: 0 var(--radius) var(--radius) 0; }
.metric-icon { font-size: 24px; margin-bottom: 16px; }
.metric-num {
  font-size: 52px; font-weight: 700; color: #fff;
  letter-spacing: -2px; line-height: 1; margin-bottom: 10px;
}
.metric-num span { color: var(--teal); }
.metric-label { font-size: 14px; color: rgba(255,255,255,0.45); line-height: 1.5; }
 
/* ── CTA ── */
.cta-section { background: #f4f6fb; }
.cta-box {
  background: linear-gradient(135deg, #001a5e 0%, #00267d 100%);
  border-radius: 20px; padding: 64px;
  text-align: center; position: relative; overflow: hidden;
}
.cta-box::before {
  content: '';
  position: absolute; top: -80px; left: 50%; transform: translateX(-50%);
  width: 500px; height: 300px; border-radius: 50%;
  background: radial-gradient(circle, rgba(36,97,219,0.28) 0%, transparent 70%);
  pointer-events: none;
}
.cta-box h2 {
  font-size: clamp(28px, 3vw, 40px); font-weight: 700; color: #fff;
  letter-spacing: -1px; margin-bottom: 40px; position: relative;
}
.trust-list {
  display: flex; flex-direction: column; gap: 12px;
  max-width: 440px; margin: 0 auto 48px; text-align: left; position: relative;
}
.trust-item { display: flex; align-items: flex-start; gap: 10px; }
.trust-tick { color: var(--teal); font-size: 15px; flex-shrink: 0; margin-top: 1px; }
.trust-item span { font-size: 15px; color: rgba(255,255,255,0.7); line-height: 1.5; }
.cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; position: relative; }
.btn-solid {
  display: inline-flex; align-items: center; justify-content: center;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px; font-weight: 500; line-height: 1em;
  color: #fff;
  border-style: solid; border-width: 2px; border-color: #fff;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .18s, color .18s;
}
.btn-solid:hover { background-color: #fff; color: #0035af; border-color: #fff; }
.btn-line {
  display: inline-flex; align-items: center; justify-content: center;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px; font-weight: 500; line-height: 1em;
  color: #fff;
  border-style: solid; border-width: 2px; border-color: #fff;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .18s, color .18s;
}
.btn-line:hover { background-color: #fff; color: #0035af; border-color: #fff; }
 
/* ── DIVIDER ── */
.section-sep {
  height: 1px; background: var(--gray-line);
  max-width: var(--max); margin: 0 auto;
}
 
/* ── FOOTER ── */
footer {
  background: #00103a; padding: 32px 24px; text-align: center;
  border-top: 1px solid rgba(255,255,255,0.06);
}
footer p { font-size: 13px; color: rgba(255,255,255,0.25); }
footer a { color: rgba(255,255,255,0.35); text-decoration: none; }
 
/* ── PR TO AWARD JOURNEY ── */
.journey {
  margin-bottom: 56px;
}
.journey-label {
  font-size: 11px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase;
  color: var(--text-3); margin-bottom: 20px;
}
.journey-track {
  display: grid;
  grid-template-columns: repeat(7, 1fr);
  position: relative;
}
/* connecting line behind the steps */
.journey-track::before {
  content: '';
  position: absolute;
  top: 22px; left: calc(100% / 14); right: calc(100% / 14);
  height: 2px;
  background: linear-gradient(90deg, var(--blue) 0%, rgba(0,54,176,0.15) 100%);
  z-index: 0;
}
.j-step {
  display: flex; flex-direction: column; align-items: center;
  text-align: center; padding: 0 6px; position: relative; z-index: 1;
  cursor: default;
}
.j-dot {
  width: 44px; height: 44px; border-radius: 50%;
  background: #fff;
  border: 2px solid var(--gray-line);
  display: flex; align-items: center; justify-content: center;
  margin-bottom: 14px;
  transition: border-color .2s, background .2s, transform .2s;
  font-size: 13px; font-weight: 700; color: var(--text-3);
  flex-shrink: 0;
}
.j-step:hover .j-dot {
  border-color: var(--blue);
  background: var(--blue-pale);
  color: var(--blue);
  transform: scale(1.1);
}
.j-step.active .j-dot {
  background: var(--blue);
  border-color: var(--blue);
  color: #fff;
}
/* end caps — PR and Award get special treatment */
.j-step:first-child .j-dot { border-color: var(--blue); background: var(--blue); color: #fff; }
.j-step:last-child .j-dot  { border-color: var(--blue); background: linear-gradient(135deg, #2461db, #00f3ff); color: #fff; }
.j-step h4 {
  font-size: 12px; font-weight: 600; color: var(--text);
  margin-bottom: 5px; line-height: 1.3;
}
.j-step p {
  font-size: 11px; color: var(--text-3); line-height: 1.5;
}
/* detail panel that expands on hover */
.journey-detail {
  margin-top: 24px;
  background: linear-gradient(135deg, #001a5e, #00267d);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: var(--radius);
  padding: 20px 28px;
  display: flex; align-items: flex-start; gap: 16px;
  min-height: 72px;
  transition: opacity .25s;
}
.jd-step-tag {
  font-size: 11px; font-weight: 700; letter-spacing: .5px; text-transform: uppercase;
  color: var(--teal); white-space: nowrap; padding-top: 1px; flex-shrink: 0;
}
.jd-divider { width: 1px; background: rgba(255,255,255,0.1); align-self: stretch; flex-shrink: 0; }
.jd-text { font-size: 14px; color: rgba(255,255,255,0.65); line-height: 1.65; }
.jd-text strong { color: #fff; font-weight: 600; }
 
@media (max-width: 800px) {
  .journey-track { grid-template-columns: 1fr; gap: 0; }
  .journey-track::before { display: none; }
  .j-step {
        flex-direction: row;
        text-align: left;
        gap: 21px;
        padding: 12px 0;
        align-items: center;
    }
  .j-step h4 { margin-bottom: 3px; }
  .j-dot { flex-shrink: 0; margin-bottom: 0; }
  .journey-detail { flex-direction: column; gap: 8px; }
}
 
/* ── FADE IN ── */
.reveal { opacity: 0; transform: translateY(18px); transition: opacity .5s ease, transform .5s ease; }
.reveal.in { opacity: 1; transform: none; }
 
/* ── RESPONSIVE ── */
@media (max-width: 800px) {
  .challenge-cards, .sol-grid, .spec-grid { grid-template-columns: 1fr; }
  .sol-card.featured { grid-column: auto; }
  .feat-grid { grid-template-columns: 1fr; }
  .metrics-row { grid-template-columns: 1fr; }
  .metrics-row .metric-block:first-child,
  .metrics-row .metric-block:last-child { border-radius: var(--radius); }
  .cta-box { padding: 40px 24px; }
  .nav-cats { display: none; }
}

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
<!--<nav>-->
<!--  <a class="nav-brand" href="#"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" style="height:26px;width:auto;display:block;"></a>-->
<!--  <div class="nav-cats">-->
<!--    <a class="nav-cat on" href="#">MRO</a>-->
<!--    <a class="nav-cat" href="#">Facilities</a>-->
<!--    <a class="nav-cat" href="#">Services &amp; SOW</a>-->
<!--  </div>-->
<!--  <a class="nav-demo" href="https://www.zycus.com/request-a-demo">Book a Demo</a>-->
<!--</nav>-->
 
<!-- ── 1. HERO ── -->
<div class="hero">
  <div class="hero-glow"></div>
  <div class="hero-inner">
 
    <!-- LEFT: copy -->
    <div class="hero-left">
        <div class="breadcrumbana" aria-label="Breadcrumb">
  <a href="https://www.zycus.com/">Home</a>
  <span class="separator">›</span>
  <a href="https://www.zycus.com/solution/merlin-ana">Merlin ANA</a>
  <span class="separator">›</span>
  <a href="https://www.zycus.com/solution/merlin-ana/categories">Categories</a>
  <span class="separator">›</span>
  <span class="current">MRO</span>
</div>
      <div class="hero-pill"><span></span>MRO Tail Spend</div>
      <h1>Stop Losing Millions on MRO Tail Spend</h1>
      <p class="hero-desc">Zycus ANA autonomously negotiates unmanaged MRO tail spend—within your procurement guardrails—to help you unlock millions in savings.</p>
      <a class="hero-cta" href="https://www.zycus.com/request-a-demo">
        See ANA in Action
        
      </a>
    </div>
 
    <!-- RIGHT: live negotiation panel -->
    <div class="hero-right">
      <div class="ana-panel">
 
        <!-- header -->
        <div class="panel-header">
          <span class="panel-header-title">ANA · Active Negotiation</span>
          <div class="live-badge"><div class="live-dot"></div>Live</div>
        </div>
 
        <!-- purchase meta -->
        <div class="panel-meta">
          <div class="panel-meta-row" style="margin-bottom:6px;">
            <span class="panel-meta-label">Item</span>
            <span class="panel-meta-val">Hydraulic Bearing Sets × 48</span>
          </div>
          <div class="panel-meta-row" style="margin-bottom:6px;">
            <span class="panel-meta-label">Category</span>
            <span class="panel-meta-val">MRO — Industrial Components</span>
          </div>
          <div class="panel-meta-row">
            <span class="panel-meta-label">Budget</span>
            <span class="panel-meta-val">$12,400</span>
          </div>
        </div>
 
        <!-- supplier bids -->
        <div class="panel-bids">
          <div class="bid-row" id="bid-0">
            <span class="bid-supplier">Grainger Inc.</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-0"></div></div>
            <span class="bid-price struck" id="price-0">$11,800</span>
            <span class="bid-tag neg" id="tag-0">Negotiating</span>
          </div>
          <div class="bid-row" id="bid-1">
            <span class="bid-supplier">MSC Industrial</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-1"></div></div>
            <span class="bid-price" id="price-1">$10,640</span>
            <span class="bid-tag win" id="tag-1">Best Value</span>
          </div>
          <div class="bid-row" id="bid-2">
            <span class="bid-supplier">Fastenal Supply</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-2"></div></div>
            <span class="bid-price" id="price-2">$11,250</span>
            <span class="bid-tag neg" id="tag-2">Round 2</span>
          </div>
          <div class="bid-row" id="bid-3">
            <span class="bid-supplier">W.W. Grainger Alt.</span>
            <div class="bid-bar-wrap"><div class="bid-bar" id="bar-3"></div></div>
            <span class="bid-price" id="price-3">$12,100</span>
            <span class="bid-tag wait" id="tag-3">Pending</span>
          </div>
        </div>
 
        <!-- status message -->
        <div class="panel-status">
          <span class="status-icon" id="status-icon">⚡</span>
          <span class="status-text" id="status-text"><strong>Round 2 underway.</strong> ANA countered Grainger at $10,980. MSC holding best position — delivery in 3 days, net-30 terms locked.</span>
        </div>
 
        <!-- footer stats -->
        <div class="panel-footer">
          <div class="panel-footer-stat">
            <div class="pfs-num" id="saving-pct">14<span>%</span></div>
            <div class="pfs-label">Saving vs. budget</div>
          </div>
          <div class="panel-footer-stat">
            <div class="pfs-num">4</div>
            <div class="pfs-label">Suppliers competing</div>
          </div>
          <div class="panel-footer-stat">
            <div class="pfs-num">2</div>
            <div class="pfs-label">Rounds complete</div>
          </div>
          <div class="panel-footer-stat">
            <div class="pfs-num" id="time-saved">0<span>h</span></div>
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
    <h2 class="sec-title">Why MRO is Your Hidden Cost Drain</h2>
 
    <div class="challenge-lead reveal">
      <p>Maintenance, Repair, and Operations (MRO) covers everything that keeps your facilities running—spare parts, consumables, tools, safety equipment, and facility supplies. They typically <strong>constitute 10–20% of your total spend.</strong></p>
      <br>
      <p>The problem? While your procurement team focuses on strategic sourcing, thousands of MRO transactions go overlooked, unnegotiated, and costing you <strong>way more than it should.</strong> These are called tail spend in MRO—bearings, gloves, filters, lubricants—and none get negotiated.</p>
      
      <p class="ctablock"><a class="drkcta" href="https://www.zycus.com/blog/procurement-technology/transforming-mro-procurement-for-operational-excellence">
        Read more</a></p>
    </div>
 
    <div class="challenge-cards">
 
      <div class="chal-card reveal">
        <div class="chal-icon">🔧</div>
        <h3>Manual Negotiation Doesn't Scale</h3>
        <p>MRO generates thousands of low-value transactions—far more than teams can handle manually.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">Most MRO purchases go unnegotiated and overlooked</span>
        </div>
      </div>
 
      <div class="chal-card reveal">
        <div class="chal-icon">🏭</div>
        <h3>Decentralized Buying Across Locations</h3>
        <p>Plants and sites often source independently from preferred local suppliers.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">Same item, different prices. No volume leverage.</span>
        </div>
      </div>
 
      <div class="chal-card reveal">
        <div class="chal-icon">⚠️</div>
        <h3>Emergency-Driven Purchasing</h3>
        <p>Equipment failures force reactive purchases. Need it NOW, not after a 3-week RFQ.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">Higher prices, expedited costs, and reduced negotiation.</span>
        </div>
      </div>
 
      <div class="chal-card reveal">
        <div class="chal-icon">🛡️</div>
        <h3>Compliance Blind Spots</h3>
        <p>Urgent, decentralized MRO buying bypasses standard procurement controls.</p>
        <div class="chal-cost">
          <span class="cost-label">The Cost</span>
          <span class="cost-text">Policy violations, supplier risk exposure, and limited audit visibility.</span>
        </div>
      </div>
 
    </div>
  </div>
</section>
 
<!-- ── 3. INTRODUCING ANA ── -->
<section class="ana-intro">
  <div class="wrap">
    <div class="sec-label">Introducing ANA</div>
    <h2 class="ana-headline">Autonomous Negotiation Agents: Built for MRO Tail Spend</h2>
    <p class="ana-sub">What if every MRO purchase was negotiated for best price, fastest delivery, optimal terms—<strong>without adding a single headcount?</strong><br><br><strong>That's Merlin ANA.</strong> Autonomous negotiation agents work in concert to find the right suppliers and negotiate competitively—all within your procurement policies and compliance guardrails.</p>
 
    <!-- PR TO AWARD JOURNEY -->
    <div class="journey reveal">
      <div class="journey-label">How it works — PR to Award</div>
 
      <div class="journey-track" id="journey">
 
        <div class="j-step" data-index="0"
          data-tag="Step 1 — PR Raised"
          data-detail="A <strong>maintenance requisition</strong> is raised — by a technician, a plant manager, or automatically from your ERP. This is the starting signal. ANA picks it up instantly, classifies it as MRO tail spend, and kicks off the autonomous flow.">
          <div class="j-dot">PR</div>
          <h4>PR Raised</h4>
          <p>Requisition submitted or auto-detected</p>
        </div>
 
        <div class="j-step" data-index="1"
          data-tag="Step 2 — Opportunity Detected"
          data-detail="ANA's <strong>Opportunity Detection Agent</strong> scans the PR against your spend thresholds, category rules, and contract triggers. It confirms the item is eligible for autonomous negotiation — even for emergency buys, a fast-track flow activates immediately.">
          <div class="j-dot">01</div>
          <h4>Opportunity Detected</h4>
          <p>ANA confirms eligibility for negotiation</p>
        </div>
 
        <div class="j-step" data-index="2"
          data-tag="Step 3 — Sourcing Event Created"
          data-detail="The <strong>Event Creation Agent</strong> auto-builds a sourcing event from the PR — enriched with item specifications, historical pricing benchmarks, and market comparables. What used to take a buyer hours is done in seconds.">
          <div class="j-dot">02</div>
          <h4>Sourcing Event Created</h4>
          <p>RFQ auto-built with specs &amp; benchmarks</p>
        </div>
 
        <div class="j-step" data-index="3"
          data-tag="Step 4 — Suppliers Identified"
          data-detail="The <strong>Supplier Recommendation Agent</strong> shortlists the best-fit MRO vendors — evaluated on pricing history, availability, compliance credentials, and past performance. Internal approved suppliers are prioritized; external discovery fills the gaps.">
          <div class="j-dot">03</div>
          <h4>Suppliers Identified</h4>
          <p>Best-fit vendors shortlisted &amp; invited</p>
        </div>
 
        <div class="j-step" data-index="4"
          data-tag="Step 5 — Bids Collected"
          data-detail="The <strong>Bid Collection Agent</strong> sends RFQs to all shortlisted suppliers simultaneously, collects responses, normalizes them for fair comparison, and automatically follows up with non-responsive vendors — no manual chasing required.">
          <div class="j-dot">04</div>
          <h4>Bids Collected</h4>
          <p>RFQs sent, responses normalized</p>
        </div>
 
        <div class="j-step" data-index="5"
          data-tag="Step 6 — Autonomous Negotiation"
          data-detail="The <strong>Autonomous Negotiation Agent</strong> conducts multi-round negotiations — adapting its strategy per supplier response. It negotiates across price, lead time, payment terms, and minimum order quantities simultaneously. No human manages back-and-forth.">
          <div class="j-dot">05</div>
          <h4>Autonomous Negotiation</h4>
          <p>Multi-round, multi-parameter negotiation</p>
        </div>
 
        <div class="j-step" data-index="6"
          data-tag="Step 7 — Award &amp; PO Created"
          data-detail="The <strong>Award Agent</strong> scores all bids across every parameter, selects the optimal supplier, and the <strong>PR Sync Agent</strong> pushes the award back to your ERP — creating the PO with zero manual steps. Full audit trail captured throughout.">
          <div class="j-dot">PO</div>
          <h4>Award &amp; PO Created</h4>
          <p>Best supplier selected, PO synced to ERP</p>
        </div>
 
      </div>
 
      <div class="journey-detail" id="journey-detail">
        <span class="jd-step-tag" id="jd-tag">Step 1 — PR Raised</span>
        <div class="jd-divider"></div>
        <p class="jd-text" id="jd-text">A <strong>maintenance requisition</strong> is raised — by a technician, a plant manager, or automatically from your ERP. This is the starting signal. ANA picks it up instantly, classifies it as MRO tail spend, and kicks off the autonomous flow.</p>
      </div>
    </div>
 
    <div class="sol-grid">
 
      <div class="sol-card reveal">
        <div class="sol-num">01</div>
        <h3>Intelligent Supplier Recommendation</h3>
        <p>ANA identifies the right MRO suppliers for every request by evaluating pricing history, availability, past performance, and compliance—pulling from internal suppliers as well as a broad external supplier ecosystem. Faster sourcing decisions without relying on local workarounds.</p>
      </div>
 
      <div class="sol-card reveal">
        <div class="sol-num">02</div>
        <h3>Autonomous Negotiation</h3>
        <p>ANA negotiates MRO purchases across multiple rounds in real time, responding dynamically to supplier bids and counteroffers. It secures the best commercial outcome without slowing urgent purchases.</p>
      </div>
 
      <!-- Featured full-width card -->
      <div class="sol-card featured reveal">
        <div class="sol-num">03</div>
        <h3>Beyond Price — Multi-Parameter Optimization</h3>
        <p>MRO decisions aren't just about price. ANA considers non-pricing factors—payment terms, lead times, warranties, and more—ensuring the best operational and commercial outcome, not just the lowest number.</p>
        <div class="feat-grid">
          <div class="feat-item">
            <h4>Guardrail-Driven Autonomy</h4>
            <p>Operates only within your approved suppliers, spend thresholds, and category rules—with full audit visibility at every step.</p>
          </div>
          <div class="feat-item">
            <h4>Human-in-the-Loop Control</h4>
            <p>Teams can monitor progress, intervene at any point, or switch between full and guided autonomy—complete control is always yours.</p>
          </div>
          <div class="feat-item">
            <h4>Continuous Learning</h4>
            <p>Every negotiation improves the next. ANA adapts its strategies based on supplier behavior, market trends, and your category rules.</p>
          </div>
        </div>
      </div>
    
    </div>
    <p class="ctablock textctr"><a class="drkcta" href="https://www.zycus.com/solution/autonomous-negotiation-agents-datasheet">
        Download Merlin ANA Datasheet </a></p>
  </div>
</section>
 
<!-- ── 4. BUILT FOR MRO COMPLEXITY ── -->
<section class="mro-specific">
  <div class="wrap">
    <div class="sec-label">Built for MRO</div>
    <h2 class="sec-title">Built Specifically for MRO Complexity</h2>
    <p class="sec-body">General-purpose procurement tools break down in MRO. ANA is purpose-built for the urgency, fragmentation, and operational risk that define maintenance procurement.</p>
 
    <div class="spec-grid">
 
      <div class="spec-card reveal">
        <div class="spec-num">1</div>
        <div>
          <h3>Urgency-First Design</h3>
          <p>MRO emergencies don't wait for RFQs. ANA negotiates pre-approved expedite options, so urgency doesn't mean premium pricing.</p>
        </div>
      </div>
 
      <div class="spec-card reveal">
        <div class="spec-num">2</div>
        <div>
          <h3>Multi-Site Intelligence</h3>
          <p>Operates consistently across plants and regions, bringing volume leverage and standardization without slowing local operations.</p>
        </div>
      </div>
 
      <div class="spec-card reveal">
        <div class="spec-num">3</div>
        <div>
          <h3>Spot Buy Ready</h3>
          <p>Handles non-catalogue items, custom requests, and one-off purchases as easily as repeat orders—no item code required.</p>
        </div>
      </div>
 
      <div class="spec-card reveal">
        <div class="spec-num">4</div>
        <div>
          <h3>Risk-Aware Autonomy</h3>
          <p>Some low-value MRO purchases carry high operational risk. ANA applies autonomy where it's safe and escalates when complexity demands human judgment.</p>
        </div>
      </div>
 
    </div>
  </div>
</section>
 
<!-- ── 5. METRICS ── -->
<section class="metrics">
  <div class="wrap">
    <div class="sec-label">Impact</div>
    <h2 class="sec-title">Impact That Matters for MRO Procurement</h2>
    <p class="sec-body">Real numbers from live deployments across 50+ enterprises managing $2B+ in tail spend.</p>
    <div class="metrics-row">
      <div class="metric-block reveal">
        <div class="metric-icon">💰</div>
        <div class="metric-num">$3–5<span>M</span></div>
        <div class="metric-label">Average Cost Savings<br>per deployment</div>
      </div>
      <div class="metric-block reveal">
        <div class="metric-icon">⚡</div>
        <div class="metric-num">+2–3<span>%</span></div>
        <div class="metric-label">Tail Spend Savings<br>on every negotiated transaction</div>
      </div>
      <div class="metric-block reveal">
        <div class="metric-icon">✅</div>
        <div class="metric-num">100<span>%</span></div>
        <div class="metric-label">Built-in Compliance<br>every purchase, every time</div>
      </div>
    </div>
  </div>
</section>
 
<!-- ── 6. CTA ── -->
<section class="cta-section" id="cta">
  <div class="wrap">
    <div class="cta-box">
      <h2>Stop Leaving Millions on the Table</h2>
      <div class="trust-list">
        <div class="trust-item"><span class="trust-tick">✓</span><span>Trusted by 50+ enterprises managing $2B+ in tail spend</span></div>
        <div class="trust-item"><span class="trust-tick">✓</span><span>SOC2 &amp; ISO certified | Enterprise-grade security</span></div>
        <div class="trust-item"><span class="trust-tick">✓</span><span>Integrates with SAP, Oracle, Workday, Coupa, Ariba</span></div>
        <div class="trust-item"><span class="trust-tick">✓</span><span>15-day pilot program — risk-free results</span></div>
      </div>
      <div class="cta-btns">
        <a class="btn-solid" href="https://www.zycus.com/request-a-demo">Start Your 15-Day Pilot</a>
        <a class="btn-line"  href="https://www.zycus.com/request-a-demo">Talk to an Expert</a>
      </div>
    </div>
  </div>
</section>
 
<script>
  // ── Hero panel animation ──
  const panelStates = [
    {
      icon: '🔍',
      text: '<strong>Scanning 4 suppliers.</strong> RFQ sent. Awaiting bids for Hydraulic Bearing Sets × 48.',
      bars: [0, 0, 0, 0],
      prices: ['$11,800','$10,640','$11,250','$12,100'],
      tags: ['wait','wait','wait','wait'],
      tagLabels: ['Invited','Invited','Invited','Invited'],
      struck: [], savePct: '0',
    },
    {
      icon: '📥',
      text: '<strong>Bids received.</strong> MSC Industrial leads at $10,640. ANA initiating negotiation rounds.',
      bars: [88, 80, 85, 92],
      prices: ['$11,800','$10,640','$11,250','$12,100'],
      tags: ['neg','win','neg','wait'],
      tagLabels: ['Negotiating','Best Value','Round 1','Pending'],
      struck: [], savePct: '9',
    },
    {
      icon: '⚡',
      text: '<strong>Round 2 underway.</strong> ANA countered Grainger at $10,980. MSC holding — 3-day delivery, net-30 locked.',
      bars: [83, 80, 85, 92],
      prices: ['$10,980','$10,640','$11,250','$12,100'],
      tags: ['neg','win','neg','wait'],
      tagLabels: ['Negotiating','Best Value','Round 2','Pending'],
      struck: [0], savePct: '14',
    },
    {
      icon: '✅',
      text: '<strong>Award complete.</strong> MSC Industrial selected — $10,640, 3-day delivery, net-30. PO syncing to ERP.',
      bars: [83, 80, 85, 92],
      prices: ['$10,980','$10,640','$11,250','$12,100'],
      tags: ['wait','win','wait','wait'],
      tagLabels: ['Declined','Awarded','Declined','Declined'],
      struck: [0, 2, 3], savePct: '14',
    },
  ];
 
  function applyPanelState(s) {
    document.getElementById('status-icon').textContent = s.icon;
    document.getElementById('status-text').innerHTML   = s.text;
    document.getElementById('saving-pct').innerHTML    = s.savePct + '<span>%</span>';
    s.prices.forEach((p, i) => {
      const el = document.getElementById('price-' + i);
      el.textContent = p;
      el.classList.toggle('struck', s.struck.includes(i));
    });
    s.tags.forEach((t, i) => {
      const el = document.getElementById('tag-' + i);
      el.className = 'bid-tag ' + t;
      el.textContent = s.tagLabels[i];
    });
    s.bars.forEach((w, i) => {
      const bar = document.getElementById('bar-' + i);
      bar.style.width = w + '%';
      bar.className = 'bid-bar' + (i === 1 ? ' winner' : '');
    });
  }
 
  function runPanelLoop() {
    applyPanelState(panelStates[0]);
    [0,1,2,3].forEach(i => {
      const b = document.getElementById('bar-' + i);
      if (b) b.style.width = '0%';
      setTimeout(() => {
        const row = document.getElementById('bid-' + i);
        if (row) row.classList.add('show');
      }, 300 + i * 180);
    });
    setTimeout(() => applyPanelState(panelStates[1]), 2000);
    setTimeout(() => applyPanelState(panelStates[2]), 4800);
    setTimeout(() => applyPanelState(panelStates[3]), 7800);
    setTimeout(runPanelLoop, 12000);
  }
 
  window.addEventListener('load', runPanelLoop);
</script>
 
<script>
  // Journey step hover / click interaction
  const steps   = document.querySelectorAll('.j-step');
  const tagEl   = document.getElementById('jd-tag');
  const textEl  = document.getElementById('jd-text');
  const detail  = document.getElementById('journey-detail');
 
  function activate(step) {
    steps.forEach(s => s.classList.remove('active'));
    step.classList.add('active');
    tagEl.textContent  = step.dataset.tag;
    textEl.innerHTML   = step.dataset.detail;
    detail.style.opacity = '0';
    requestAnimationFrame(() => {
      detail.style.transition = 'opacity .2s';
      detail.style.opacity = '1';
    });
  }
 
  steps.forEach(step => {
    step.addEventListener('mouseenter', () => activate(step));
    step.addEventListener('click',      () => activate(step));
  });
 
  // activate first step on load
  steps[0].classList.add('active');
</script>
 
<script>
  const io = new IntersectionObserver(entries => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('in'), i * 80);
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>

<?php
get_footer(); // This includes the footer.php file
?>