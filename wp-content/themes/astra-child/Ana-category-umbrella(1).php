<?php
/*
Template Name: Ana category umbrella
Description: Custom page template for Ana category umbrella
*/
get_header();

?>

<style>

.elementor-element {
    --widgets-spacing-row: 0px !important;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  /* ── Zycus Brand Tokens (matches staging.zycus.com/merlin-agentic-sourcing) ── */
  --navy:        #001a5e;
  --navy-dark:   #00103a;
  --blue:        #0036B0;
  --blue-mid:    #2461db;
  --blue-hover:  #1a4fc4;
  --blue-pale:   #eef3ff;
  --teal:        #00f3ff;
  --teal-pale:   rgba(0,243,255,0.12);
  --grad:        linear-gradient(135deg, #2461db 0%, #00f3ff 100%);
  --grad-hero:   linear-gradient(135deg, #001a5e 0%, #00267d 60%, #002d8a 100%);
  --white:       #FFFFFF;
  --gray-bg:     #f4f6fb;
  --gray-line:   #e2e8f4;
  --text:        #0a1628;
  --text-2:      #2d2d2d;
  --text-3:      #2d2d2d;
  --font:        'Inter', -apple-system, sans-serif;
  --radius:      12px;
  --max:         1100px;

  /* Category accent colours */
  --product-accent: #0036B0;
  --service-accent: #00f3ff;
}

html { scroll-behavior: smooth; }
body { font-family: var(--font); color: var(--text); background: #fff; -webkit-font-smoothing: antialiased; }

/* ════════════════════════════════════
   NAV
════════════════════════════════════ */
/*nav {*/
/*  position: fixed; top: 0; left: 0; right: 0; z-index: 99;*/
/*  height: 60px;*/
/*  background: rgba(0, 26, 94, 0.96);*/
/*  backdrop-filter: blur(12px);*/
/*  -webkit-backdrop-filter: blur(12px);*/
/*  display: flex; align-items: center; justify-content: space-between;*/
/*  padding: 0 28px;*/
/*  border-bottom: 1px solid rgba(255,255,255,0.08);*/
/*}*/
/*.nav-brand {*/
/*  display: flex; align-items: center; gap: 0; text-decoration: none;*/
/*}*/
/*.nav-brand img {*/
/*  height: 26px; width: auto; display: block;*/
/*}*/
/*.nav-links { display: flex; gap: 4px; }*/
/*.nav-link {*/
/*  font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.5);*/
/*  text-decoration: none; padding: 6px 13px; border-radius: 6px;*/
/*  transition: color .15s, background .15s;*/
/*}*/
/*.nav-link:hover { color: #fff; background: rgba(255,255,255,0.07); }*/
/*.nav-link.on { color: rgba(255,255,255,0.9); }*/
/*.nav-demo {*/
/*  font-family: 'Inter', Sans-serif;*/
/*  font-size: 13px; font-weight: 500; line-height: 1em;*/
/*  color: #fff;*/
/*  background-color: transparent;*/
/*  border-style: solid; border-width: 2px; border-color: #fff;*/
/*  border-radius: 50px;*/
/*  padding: 11px 22px;*/
/*  text-decoration: none;*/
/*  transition: background-color .2s, color .2s;*/
/*}*/
/*.nav-demo:hover { background-color: #fff; color: #0035af; border-color: #fff; }*/

/* ════════════════════════════════════
   HERO
════════════════════════════════════ */
.hero {
  background: var(--grad-hero);
  padding: 128px 28px 80px;
  position: relative; overflow: hidden;
}
/* Subtle grid pattern like staging page */
.hero::before {
  content: '';
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.03) 1px, transparent 1px);
  background-size: 48px 48px;
  pointer-events: none;
}
.hero::after {
  content: '';
  position: absolute; bottom: 0; left: 0; right: 0; height: 1px;
  background: linear-gradient(90deg, transparent, rgba(0,243,255,0.4), transparent);
}
.hero-glow-l {
  position: absolute; top: -80px; left: -120px;
  width: 560px; height: 560px; border-radius: 50%;
  background: radial-gradient(circle, rgba(36,97,219,0.18) 0%, transparent 65%);
  pointer-events: none;
}
.hero-glow-r {
  position: absolute; bottom: -120px; right: -80px;
  width: 440px; height: 440px; border-radius: 50%;
  background: radial-gradient(circle, rgba(0,243,255,0.14) 0%, transparent 65%);
  pointer-events: none;
}
.hero-inner {
  max-width: var(--max); margin: 0 auto; position: relative; z-index: 1;
  display: grid; grid-template-columns: 1fr 1fr;
  gap: 64px; align-items: center;
}
.hero-pill {
  display: inline-flex; align-items: center; gap: 7px;
  font-size: 11px; font-weight: 700; letter-spacing: .9px; text-transform: uppercase;
  color: var(--teal);
  background: rgba(0,243,255,0.1); border: 1px solid rgba(0,243,255,0.25);
  padding: 5px 13px; border-radius: 100px; margin-bottom: 22px;
}
.hero h1 {
  font-size: clamp(28px, 3.2vw, 44px); font-weight: 700;
  color: #fff; line-height: 1.13; letter-spacing: -1.4px;
  margin-bottom: 20px;
}
.hero-desc {
  font-size: 15.5px; line-height: 1.78; color: rgba(255,255,255,0.55);
  margin-bottom: 16px; font-weight: 400;
}
.hero-ana-line {
  font-size: 15px; line-height: 1.65; font-weight: 500;
  color: rgba(255,255,255,0.85);
  border-left: 2px solid var(--teal);
  padding-left: 14px;
  margin-bottom: 36px !important;
}
.hero-ana-line strong { color: var(--teal); }

/* ── Hero CTA buttons ── */
.hero-ctas { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }

/* ── LIGHT BUTTON — on dark/navy backgrounds ── */
.btn-primary {
  display: inline-flex; align-items: center; gap: 8px;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px;
  font-weight: 500;
  line-height: 1em;
  color: #fff;
  border-style: solid;
  border-width: 2px;
  border-color: #fff;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .2s, color .2s, border-color .2s;
}
.btn-primary:hover {
  background-color: #fff;
  color: #0035af;
  border-color: #fff;
}

/* ── DARK BUTTON — on light/white backgrounds ── */
.btn-outline {
  display: inline-flex; align-items: center; gap: 8px;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px;
  font-weight: 500;
  line-height: 1em;
  color: #0035af;
  border-style: solid;
  border-width: 2px;
  border-color: #0036B0;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .2s, color .2s, border-color .2s;
}
.btn-outline:hover {
  background-color: #0035af;
  color: #fff;
  border-color: #0035af;
}

/* ── Hero Right — ANA Categories Panel ── */
.cat-panel {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px; overflow: hidden;
  backdrop-filter: blur(6px);
}
.cat-panel-header {
  padding: 16px 20px;
  border-bottom: 1px solid rgba(255,255,255,0.08);
  display: flex; align-items: center; justify-content: space-between;
}
.cat-panel-title { font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.75); }
.cat-panel-sub   { font-size: 11px; color: rgba(255,255,255,0.3); }
.cat-panel-rows  { padding: 8px 0; }
.cat-panel-row {
  display: flex; align-items: center; gap: 12px;
  padding: 11px 20px;
  border-bottom: 1px solid rgba(255,255,255,0.05);
  transition: background .15s;
}
.cat-panel-row:last-child { border-bottom: none; }
.cat-panel-row:hover { background: rgba(255,255,255,0.04); }
.cpr-icon { font-size: 16px; width: 20px; text-align: center; flex-shrink: 0;color:#fff; }
.cpr-name { font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.72); flex: 1; }
.cpr-saving {
  font-size: 12px; font-weight: 700;
  color: var(--teal); white-space: nowrap;
}
.cpr-bar-wrap {
  width: 56px; height: 4px;
  background: rgba(255,255,255,0.08); border-radius: 2px; overflow: hidden;
}
.cpr-bar { height: 100%; border-radius: 2px; background: var(--grad); opacity: 0.7; }
.cat-panel-footer {
  padding: 14px 20px;
  border-top: 1px solid rgba(255,255,255,0.08);
  display: flex; align-items: center; justify-content: space-between;
}
.cpf-label { font-size: 11px; color: rgba(255,255,255,0.3); }
.cpf-val   { font-size: 13px; font-weight: 700; color: #fff; }
.cpf-val span { color: var(--teal); }

/* ── HERO MOBILE ── */
@media (max-width: 860px) {
  .hero-inner { grid-template-columns: 1fr; gap: 40px; }
  .hero-right { display: none; }
}

/* ════════════════════════════════════
   LAYOUT
════════════════════════════════════ */
.wrap { max-width: var(--max); margin: 0 auto; padding: 0 24px; }

/* ════════════════════════════════════
   SECTION SWITCHER
════════════════════════════════════ */
.switcher {
  background: var(--gray-bg);
  border-bottom: 1px solid var(--gray-line);
  padding: 28px 24px;
  position: sticky; top: 60px; z-index: 50;
}
.switcher-inner {
  max-width: var(--max); margin: 0 auto;
  display: grid; grid-template-columns: 1fr 1fr; gap: 12px;
}
.sw-btn {
  display: flex; align-items: center; justify-content: space-between;
  padding: 18px 22px;
  border-radius: var(--radius);
  border: 2px solid var(--gray-line);
  cursor: pointer; text-decoration: none;
  background: #fff;
  transition: border-color .2s, box-shadow .2s, transform .15s;
}
.sw-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(0,26,94,0.09); }
.sw-btn.prod:hover  { border-color: rgba(0,54,176,0.3); }
.sw-btn.svc:hover   { border-color: rgba(36,97,219,0.3); }
.sw-btn.prod.active { border-color: var(--blue); background: var(--blue); }
.sw-btn.svc.active  { border-color: #00f3ff; background: #0036B0; }

.sw-left { display: flex; align-items: center; gap: 14px; }
.sw-icon {
  width: 40px; height: 40px; border-radius: 10px;
  display: flex; align-items: center; justify-content: center;
  font-size: 20px; flex-shrink: 0;
}
.sw-btn.prod .sw-icon { background: var(--blue-pale); }
.sw-btn.svc  .sw-icon { background: rgba(0,243,255,0.1); }
.sw-btn.prod.active .sw-icon { background: rgba(255,255,255,0.15); }
.sw-btn.svc.active  .sw-icon { background: rgba(255,255,255,0.15); }

.sw-label { font-size: 15px; font-weight: 700; color: var(--text); letter-spacing: -0.3px; }
.sw-sublabel { font-size: 12.5px; color: var(--text-3); margin-top: 2px; }
.sw-btn.active .sw-label    { color: #fff; }
.sw-btn.active .sw-sublabel { color: rgba(255,255,255,0.6); }
.sw-count {
  font-size: 22px; font-weight: 700; letter-spacing: -1px;
}
.sw-btn.prod .sw-count { color: rgba(0,54,176,0.3); }
.sw-btn.svc  .sw-count { color: rgba(36,97,219,0.3); }
.sw-btn.active .sw-count { color: rgba(255,255,255,0.3); }

/* ════════════════════════════════════
   CATEGORY SECTION
════════════════════════════════════ */
.cat-section { padding: 56px 0 72px; }
.cat-section + .cat-section { border-top: 2px solid var(--gray-line); }

.sec-eyebrow {
  font-size: 11px; font-weight: 700; letter-spacing: 1.2px; text-transform: uppercase;
  margin-bottom: 10px;
}
.sec-eyebrow.prod { color: var(--blue); }
.sec-eyebrow.svc  { color: #0036b0; }

.cat-section-title {
  font-size: clamp(22px, 2.4vw, 32px); font-weight: 700;
  letter-spacing: -0.8px; color: var(--text); margin-bottom: 10px;
}
.cat-section-desc {
  font-size: 15px; color: var(--text-2); line-height: 1.72;
  max-width: 600px; margin-bottom: 40px;
}

/* ════════════════════════════════════
   CATEGORY GRID
════════════════════════════════════ */
.cat-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px;
}

/* ════════════════════════════════════
   CATEGORY CARD
════════════════════════════════════ */
.cat-card {
  background: #fff;
  border: 1px solid var(--gray-line);
  border-radius: var(--radius);
  padding: 24px;
  cursor: pointer; text-decoration: none;
  display: flex; flex-direction: column;
  transition: border-color .2s, box-shadow .22s, transform .2s;
  position: relative; overflow: hidden;
}
.cat-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0; height: 3px;
  transform: scaleX(0); transform-origin: left;
  transition: transform .3s ease;
  border-radius: var(--radius) var(--radius) 0 0;
}
.product-card::before { background: linear-gradient(90deg, var(--blue), var(--blue-mid)); }
.service-card::before { background: linear-gradient(90deg, #2461db, #00f3ff); }

.cat-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 28px rgba(0,26,94,0.1);
}
.product-card:hover { border-color: rgba(0,54,176,0.22); }
.service-card:hover { border-color: rgba(36,97,219,0.22); }
.cat-card:hover::before { transform: scaleX(1); }

.card-icon { font-size: 26px; margin-bottom: 14px; line-height: 1; }
.card-title {
  font-size: 15px; font-weight: 700;
  color: var(--text); margin-bottom: 6px; letter-spacing: -0.2px;
  line-height: 1.3;
}
.card-includes {
  font-size: 12px; color: var(--text-3); line-height: 1.6;
  margin-bottom: 14px; flex: 1;
}
.card-problem {
  background: var(--gray-bg);
  border-radius: 8px;
  padding: 10px 12px;
  margin-bottom: 16px;
  display: flex; gap: 8px; align-items: flex-start;
}
.problem-dot {
  width: 6px; height: 6px; border-radius: 50%;
  background: #dc2626; flex-shrink: 0; margin-top: 5px;
}
.problem-text { font-size: 12px; color: var(--text-2); line-height: 1.55; }
.card-cta {
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 13px;
    font-weight: 600;
    margin-top: auto;
    min-height: 45px;
}
.product-card .card-cta { color: var(--blue); }
.service-card .card-cta { color: #0036B0; }
.cta-arrow {
  width: 18px; height: 18px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 10px;
  transition: transform .2s;
}
.product-card .cta-arrow { background: var(--blue-pale); color: var(--blue); }
.service-card .cta-arrow  { background: rgba(0,54,176,0.08); color: #0036B0; }
.cat-card:hover .cta-arrow { transform: translateX(3px); }

/* ── FEATURED card ── */
.cat-card.featured {
  background: var(--navy);
  border-color: rgba(255,255,255,0.08);
}
.cat-card.featured .card-title   { color: #fff; }
.cat-card.featured .card-includes { color: rgba(255,255,255,0.4); }
.cat-card.featured .card-problem  {
  background: rgba(255,255,255,0.05);
  border: 1px solid rgba(255,255,255,0.07);
}
.cat-card.featured .problem-text { color: rgba(255,255,255,0.55); }
.cat-card.featured:hover { border-color: rgba(36,97,219,0.4); }
.cat-card.featured.svc-feat:hover { border-color: rgba(36,97,219,0.4); }
.cat-card.featured .card-cta  { color: var(--teal); }
.cat-card.featured .cta-arrow { background: rgba(0,243,255,0.15); color: var(--teal); }
.featured-pill {
  display: inline-flex; align-items: center; gap: 5px;
  font-size: 10px; font-weight: 700; letter-spacing: .4px; text-transform: uppercase;
  background: rgba(0,243,255,0.12); border: 1px solid rgba(0,243,255,0.25);
  color: var(--teal); padding: 3px 9px; border-radius: 20px;
  margin-bottom: 12px;
}
.featured-pill-dot { width: 4px; height: 4px; border-radius: 50%; background: var(--teal); }

/* ════════════════════════════════════
   BOTTOM CTA
════════════════════════════════════ */
.bottom-cta {
  background: var(--navy);
  padding: 80px 24px;
  text-align: center;
  position: relative; overflow: hidden;
}
.bottom-cta::before {
  content: '';
  position: absolute; inset: 0;
  background-image:
    linear-gradient(rgba(255,255,255,0.025) 1px, transparent 1px),
    linear-gradient(90deg, rgba(255,255,255,0.025) 1px, transparent 1px);
  background-size: 48px 48px;
  pointer-events: none;
}
.bottom-cta::after {
  content: '';
  position: absolute; top: -120px; left: 50%; transform: translateX(-50%);
  width: 640px; height: 420px; border-radius: 50%;
  background: radial-gradient(circle, rgba(36,97,219,0.2) 0%, transparent 68%);
  pointer-events: none;
}
.bottom-cta-inner { position: relative; z-index: 1; }
.bottom-cta h2 {
  font-size: clamp(26px, 3vw, 38px); font-weight: 700;
  color: #fff; letter-spacing: -1px; margin-bottom: 14px;
}
.bottom-cta p {
  font-size: 15.5px; color: rgba(255,255,255,0.5);
  max-width: 480px; margin: 0 auto 40px; line-height: 1.72;
}
.cta-btns { display: flex; gap: 12px; justify-content: center; flex-wrap: wrap; }

/* Light buttons — used on dark/navy CTA section */
.btn-solid {
  display: inline-flex; align-items: center; justify-content: center;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px;
  font-weight: 500;
  line-height: 1em;
  color: #fff;
  border-style: solid;
  border-width: 2px;
  border-color: #fff;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .18s, color .18s;
}
.btn-solid:hover {
  background-color: #fff;
  color: #0035af;
  border-color: #fff;
}
.btn-line {
  display: inline-flex; align-items: center; justify-content: center;
  background-color: transparent;
  font-family: 'Inter', Sans-serif;
  font-size: 15px;
  font-weight: 500;
  line-height: 1em;
  color: #fff;
  border-style: solid;
  border-width: 2px;
  border-color: #fff;
  border-radius: 50px;
  padding: 17px 25px;
  text-decoration: none;
  transition: background-color .18s, color .18s;
}
.btn-line:hover {
  background-color: #fff;
  color: #0035af;
  border-color: #fff;
}

/* ════════════════════════════════════
   FOOTER
════════════════════════════════════ */
footer {
  background: var(--navy-dark); padding: 28px 24px; text-align: center;
  border-top: 1px solid rgba(255,255,255,0.06);
}
footer p { font-size: 13px; color: rgba(255,255,255,0.22); }
footer a { color: rgba(255,255,255,0.38); text-decoration: none; }

/* ════════════════════════════════════
   REVEAL ANIMATION
════════════════════════════════════ */
.reveal { opacity: 0; transform: translateY(16px); transition: opacity .45s ease, transform .45s ease; }
.reveal.in { opacity: 1; transform: none; }

/* ════════════════════════════════════
   RESPONSIVE — TABLET (iPad, ≥768px)
   Min 50% = 2 columns
════════════════════════════════════ */
body p[class]:not(.announcement-bar) {
  margin-bottom: 20px !important;
}
@media (min-width: 1201px) {
    p:not([class]) {
        margin-bottom: 0 !important;
    }
}
@media (max-width: 1024px) {
  .cat-grid { grid-template-columns: repeat(2, 1fr); }
}

/* ── iPad portrait & small tablets ── */
@media (max-width: 768px) {
  .switcher { top: 60px; padding: 20px 16px; }
  .switcher-inner { grid-template-columns: 1fr 1fr; gap: 10px; }
  .sw-btn { padding: 14px 16px; }
  .sw-label { font-size: 13px; }
  .sw-sublabel { font-size: 11px; }
  .sw-icon { width: 34px; height: 34px; font-size: 17px; }
  .sw-count { font-size: 18px; }

  .cat-grid { grid-template-columns: repeat(2, 1fr); gap: 12px; }
  .cat-section { padding: 40px 0 56px; }
  .cat-section-title { font-size: 22px; }

  nav { padding: 0 16px; }
  .nav-links { display: none; }
  .hero { padding: 96px 16px 60px; }
  .hero-inner { grid-template-columns: 1fr; gap: 0; }
  .hero-right { display: none; }
  .hero h1 { font-size: 28px; }
}

/* ── Mobile ── */
@media (max-width: 480px) {
  .cat-grid { grid-template-columns: 1fr; }
  .switcher-inner { grid-template-columns: 1fr; gap: 8px; }
  .hero-ctas { flex-direction: column; }
  .btn-primary, .btn-outline { width: 100%; justify-content: center; }
  .cta-btns { flex-direction: column; align-items: center; }
  .btn-solid, .btn-line { width: 100%; max-width: 320px; text-align: center; }
  .wrap { padding: 0 16px; }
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
</style>

<body>

<!-- ════════════════════════════════════
     NAV
════════════════════════════════════ -->
<!--<nav>-->
<!--  <a class="nav-brand" href="#">-->
<!--    <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus">-->
<!--  </a>-->
<!--  <div class="nav-links">-->
<!--    <a class="nav-link on" href="#">Categories</a>-->
<!--    <a class="nav-link" href="#">Solutions</a>-->
<!--    <a class="nav-link" href="#">Industries</a>-->
<!--    <a class="nav-link" href="#">Packages</a>-->
<!--  </div>-->
<!--  <a class="nav-demo" href="https://www.zycus.com/request-a-demo">Request Demo</a>-->
<!--</nav>-->

<!-- ════════════════════════════════════
     HERO
════════════════════════════════════ -->
<div class="hero">
  <div class="hero-glow-l"></div>
  <div class="hero-glow-r"></div>
  <div class="hero-inner">

    <div class="hero-left">
        <div class="breadcrumbana" aria-label="Breadcrumb">
  <a href="https://www.zycus.com/">Home</a>
  <span class="separator">›</span>
  <a href="https://www.zycus.com/solution/merlin-ana">Merlin ANA</a>
  <span class="separator">›</span>
  <span class="current">Categories</span>
</div>
      <div class="hero-pill">Merlin ANA — Tail Spend</div>
      <h1>Your team manages the big spend.<br>Tail spend hides in plain sight.</h1>
      <p class="hero-desc">Thousands of low-value purchases happen every month — MRO parts, facility services, freelance work, office supplies. Each one too small to prioritize. Collectively, millions in unrecovered savings.</p>
      <p class="hero-ana-line"><strong>Merlin ANA — Autonomous Negotiation Agent</strong> — negotiates every one of these categories automatically, within your guardrails.</p>
      <div class="hero-ctas">
        <a class="btn-primary" href="https://www.zycus.com/request-a-demo">See Merlin ANA in Action</a>
        <a class="btn-primary" href="https://www.zycus.com/solution/autonomous-negotiation-agents-datasheet">Download Brochure</a>
      </div>
    </div>

    <div class="hero-right">
      <div class="cat-panel">
        <div class="cat-panel-header">
          <span class="cat-panel-title">ANA handles 18 tail spend categories</span>
          <span class="cat-panel-sub">Avg. 12–15% savings</span>
        </div>
        <div class="cat-panel-rows">
          <div class="cat-panel-row">
            <span class="cpr-icon">🔧</span>
            <span class="cpr-name">MRO</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:90%"></div></div>
            <span class="cpr-saving">Up to 15%</span>
          </div>
          <div class="cat-panel-row">
            <span class="cpr-icon">🏢</span>
            <span class="cpr-name">Facilities Management</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:85%"></div></div>
            <span class="cpr-saving">Up to 20%</span>
          </div>
          <div class="cat-panel-row">
            <span class="cpr-icon">📋</span>
            <span class="cpr-name">Professional Services</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:75%"></div></div>
            <span class="cpr-saving">Up to 15%</span>
          </div>
          <div class="cat-panel-row">
            <span class="cpr-icon">📎</span>
            <span class="cpr-name">Office Supplies</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:70%"></div></div>
            <span class="cpr-saving">Up to 12%</span>
          </div>
          <div class="cat-panel-row">
            <span class="cpr-icon">🚚</span>
            <span class="cpr-name">Logistics &amp; Courier</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:65%"></div></div>
            <span class="cpr-saving">Up to 10%</span>
          </div>
          <div class="cat-panel-row">
            <span class="cpr-icon">👥</span>
            <span class="cpr-name">Staffing &amp; Temp Labour</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:80%"></div></div>
            <span class="cpr-saving">Up to 18%</span>
          </div>
          <div class="cat-panel-row" style="opacity:0.45;">
            <span class="cpr-icon">＋</span>
            <span class="cpr-name">12 more categories</span>
            <div class="cpr-bar-wrap"><div class="cpr-bar" style="width:60%"></div></div>
            <span class="cpr-saving">Scroll ↓</span>
          </div>
        </div>
        <div class="cat-panel-footer">
          <span class="cpf-label">Enterprises using ANA</span>
          <span class="cpf-val">50<span>+</span> managing $2B<span>+</span> in tail spend</span>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- ════════════════════════════════════
     SECTION SWITCHER
════════════════════════════════════ -->
<div class="switcher">
  <div class="switcher-inner">
    <a class="sw-btn prod active" href="#products" onclick="setActive(this)">
      <div class="sw-left">
        <div class="sw-icon">📦</div>
        <div>
          <div class="sw-label">Product Categories</div>
          <div class="sw-sublabel">Physical goods — MRO, supplies, consumables</div>
        </div>
      </div>
      <div class="sw-count">9</div>
    </a>
    <a class="sw-btn svc" href="#services" onclick="setActive(this)">
      <div class="sw-left">
        <div class="sw-icon">📋</div>
        <div>
          <div class="sw-label">Service Categories</div>
          <div class="sw-sublabel">Engagements — consulting, FM, staffing, logistics</div>
        </div>
      </div>
      <div class="sw-count">9</div>
    </a>
  </div>
</div>

<!-- ════════════════════════════════════
     PRODUCT CATEGORIES
════════════════════════════════════ -->
<div id="products">
<section class="cat-section">
  <div class="wrap">
    <div class="sec-eyebrow prod">Product Categories</div>
    <h2 class="cat-section-title">Physical goods your team buys every day — without procurement</h2>
    <p class="cat-section-desc">These categories generate thousands of low-value transactions monthly. Each purchase feels too small to manage. Collectively, they represent your biggest untapped savings opportunity.</p>

    <div class="cat-grid">

      <!-- 1. MRO -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana/categories/mro">
        <div class="card-icon">🔧</div>
        <div class="card-title">MRO — Maintenance, Repair &amp; Operations</div>
        <div class="card-includes">Hand tools, spare parts, electrical supplies, plumbing materials, safety consumables, lubricants</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Equipment failures force reactive purchasing at 30–50% emergency premiums. Same parts, wildly different prices across sites.</span>
        </div>
        <div class="card-cta">See how ANA handles MRO <div class="cta-arrow">→</div></div>
      </a>

      <!-- 2. Office Supplies -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana/categories/officesupplies">
        <div class="card-icon">📎</div>
        <div class="card-title">Office &amp; Administrative Supplies</div>
        <div class="card-includes">Stationery, printer supplies, toner, paper, folders, office equipment, desk accessories</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Every department orders independently through Amazon Business cards — bypassing procurement with zero volume leverage.</span>
        </div>
        <div class="card-cta">See how ANA handles Office Supplies <div class="cta-arrow">→</div></div>
      </a>

      <!-- 3. IT Accessories -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">💻</div>
        <div class="card-title">IT &amp; Technology Accessories</div>
        <div class="card-includes">USB cables, keyboards, mice, headsets, adapters, docking stations, monitors</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">IT teams order on-demand from 10+ suppliers. Consumer pricing instead of negotiated enterprise rates.</span>
        </div>
        <div class="card-cta">See how ANA handles IT Accessories <div class="cta-arrow">→</div></div>
      </a>

      <!-- 4. Facilities Consumables -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🧹</div>
        <div class="card-title">Facilities &amp; Janitorial Consumables</div>
        <div class="card-includes">Cleaning chemicals, paper towels, trash bags, restroom supplies, floor care products</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Facility managers order from "their guy" at each location. Auto-delivery contracts renew without competitive rebidding.</span>
        </div>
        <div class="card-cta">See how ANA handles Facilities Consumables <div class="cta-arrow">→</div></div>
      </a>

      <!-- 5. Packaging -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">📦</div>
        <div class="card-title">Packaging &amp; Shipping Materials</div>
        <div class="card-includes">Corrugated boxes, bubble wrap, packing tape, labels, pallets, stretch film</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Warehouses order locally for speed. Different specs across sites. Volume discounts missed. Emergency orders at 2× cost.</span>
        </div>
        <div class="card-cta">See how ANA handles Packaging Spend <div class="cta-arrow">→</div></div>
      </a>

      <!-- 6. Marketing Materials -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🎁</div>
        <div class="card-title">Marketing &amp; Promotional Items</div>
        <div class="card-includes">Branded merchandise, trade show giveaways, banners, signage, event materials</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Marketing teams source directly with agencies. Last-minute event needs mean no RFPs for sub-$10K orders.</span>
        </div>
        <div class="card-cta">See how ANA handles Marketing Materials <div class="cta-arrow">→</div></div>
      </a>

      <!-- 7. Breakroom -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">☕</div>
        <div class="card-title">Breakroom &amp; Pantry Supplies</div>
        <div class="card-includes">Coffee, tea, snacks, water, paper cups, utensils, breakroom essentials</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Office managers use auto-delivery subscriptions with no competitive bidding. Different suppliers per location.</span>
        </div>
        <div class="card-cta">See how ANA handles Breakroom Supplies <div class="cta-arrow">→</div></div>
      </a>

      <!-- 8. Fleet Consumables -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🚗</div>
        <div class="card-title">Automotive / Fleet Consumables</div>
        <div class="card-includes">Oil filters, air filters, fluids, batteries, small parts, vehicle cleaning products</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Fleet managers use local auto parts stores. Emergency breakdowns force premium pricing. No fleet-wide contracts.</span>
        </div>
        <div class="card-cta">See how ANA handles Fleet Consumables <div class="cta-arrow">→</div></div>
      </a>

      <!-- 9. Lab & Safety -->
      <a class="cat-card product-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🔬</div>
        <div class="card-title">Lab &amp; Safety Consumables</div>
        <div class="card-includes">Gloves, lab coats, testing materials, PPE, first aid supplies, safety glasses</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Lab managers order directly from scientific suppliers. Compliance urgency overrides cost negotiation.</span>
        </div>
        <div class="card-cta">See how ANA handles Lab Supplies <div class="cta-arrow">→</div></div>
      </a>

    </div>
  </div>
</section>
</div>

<!-- ════════════════════════════════════
     SERVICE CATEGORIES
════════════════════════════════════ -->
<div id="services">
<section class="cat-section">
  <div class="wrap">
    <div class="sec-eyebrow svc">Service Categories</div>
    <h2 class="cat-section-title">Services your teams engage without ever asking procurement</h2>
    <p class="cat-section-desc">No SKUs, no catalog pricing, no RFQs — just an email to a preferred vendor and a rate card accepted at face value. ANA brings competitive structure to every one of these engagements.</p>

    <div class="cat-grid">

      <!-- 1. Professional Services -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">📋</div>
        <div class="card-title">Professional &amp; Freelance Services</div>
        <div class="card-includes">Ad-hoc design work, copywriting, consulting assignments, freelance engagements</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Business teams engage freelancers directly on Upwork or Fiverr. No rate benchmarking. No contract templates.</span>
        </div>
        <div class="card-cta">See how ANA handles Professional Services <div class="cta-arrow">→</div></div>
      </a>

      <!-- 2. Marketing Services -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">📱</div>
        <div class="card-title">Marketing Services</div>
        <div class="card-includes">Social media management, content creation, digital ad campaigns, creative support</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Marketing hires agencies without procurement involvement. Rate cards vary wildly. Scope creep is standard.</span>
        </div>
        <div class="card-cta">See how ANA handles Marketing Services <div class="cta-arrow">→</div></div>
      </a>

      <!-- 3. Facility Services -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🏢</div>
        <div class="card-title">Facility Services</div>
        <div class="card-includes">HVAC repairs, cleaning services, pest control, landscaping, building maintenance</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Contracts auto-renew annually without negotiation. 40% lack documented strategies. Quiet 5–10% annual price escalation.</span>
        </div>
        <div class="card-cta">See how ANA handles Facility Services <div class="cta-arrow">→</div></div>
      </a>

      <!-- 4. IT Services -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">💻</div>
        <div class="card-title">IT Services</div>
        <div class="card-includes">Hourly tech support, small development tasks, hardware setup, system administration</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">IT managers engage contractors directly at posted hourly rates. No volume discounts. No negotiated caps.</span>
        </div>
        <div class="card-cta">See how ANA handles IT Services <div class="cta-arrow">→</div></div>
      </a>

      <!-- 5. Logistics -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🚚</div>
        <div class="card-title">Logistics &amp; Courier</div>
        <div class="card-includes">One-time courier services, local transport, expedited shipping, same-day delivery</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Operations teams use whoever's fastest. Premium pricing for urgency. No preferred carrier agreements for ad-hoc needs.</span>
        </div>
        <div class="card-cta">See how ANA handles Logistics <div class="cta-arrow">→</div></div>
      </a>

      <!-- 6. Training -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🎓</div>
        <div class="card-title">Training &amp; Workshops</div>
        <div class="card-includes">Online training sessions, skill workshops, professional development, certifications</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">HR and department heads book training directly. Same courses purchased at different prices across business units.</span>
        </div>
        <div class="card-cta">See how ANA handles Training <div class="cta-arrow">→</div></div>
      </a>

      <!-- 7. Staffing -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">👥</div>
        <div class="card-title">HR &amp; Staffing (Low Value)</div>
        <div class="card-includes">Temp staff for short assignments, one-off recruitment support, contract workers</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Managers use staffing agencies without rate negotiation. Markup percentages vary 40–80% for identical roles.</span>
        </div>
        <div class="card-cta">See how ANA handles Staffing <div class="cta-arrow">→</div></div>
      </a>

      <!-- 8. Events -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🎉</div>
        <div class="card-title">Events &amp; Hospitality</div>
        <div class="card-includes">Venue support, catering for small events, AV rental, event coordination</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Last-minute event needs bypass procurement. No master service agreements. Premium pricing for urgency.</span>
        </div>
        <div class="card-cta">See how ANA handles Events <div class="cta-arrow">→</div></div>
      </a>

      <!-- 9. Print & Creative -->
      <a class="cat-card service-card reveal" href="https://www.zycus.com/solution/merlin-ana">
        <div class="card-icon">🖨️</div>
        <div class="card-title">Print &amp; Creative Services</div>
        <div class="card-includes">Printing brochures, basic graphic design, presentation decks, small creative projects</div>
        <div class="card-problem">
          <div class="problem-dot"></div>
          <span class="problem-text">Teams use local print shops or online services. No volume consolidation. Rush fees add 30–50% without negotiation.</span>
        </div>
        <div class="card-cta">See how ANA handles Print Services <div class="cta-arrow">→</div></div>
      </a>

    </div>
  </div>
</section>
</div>

<!-- ════════════════════════════════════
     BOTTOM CTA
════════════════════════════════════ -->
<div class="bottom-cta" id="cta">
  <div class="bottom-cta-inner">
    <h2>Every category. One autonomous agent.</h2>
    <p>ANA handles MRO, Facilities, Services, and every other tail spend category — within your guardrails, without adding headcount.</p>
    <div class="cta-btns">
      <a class="btn-solid" href="https://www.zycus.com/request-a-demo">Start Your 15-Day Pilot</a>
      <a class="btn-line"  href="https://www.zycus.com/request-a-demo">Talk to an Expert</a>
    </div>
  </div>
</div>

<footer>
  <p>© 2026 Zycus Inc. — <a href="/privacy-policy">Privacy Policy</a> · <a href="/terms-of-use">Terms of Use</a></p>
</footer>

<script>
  function setActive(btn) {
    document.querySelectorAll('.sw-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
  }

  // Auto-highlight switcher on scroll
  window.addEventListener('scroll', () => {
    const mid = window.scrollY + window.innerHeight / 2;
    const prodTop = document.getElementById('products').offsetTop;
    const svcTop  = document.getElementById('services').offsetTop;
    const btns = document.querySelectorAll('.sw-btn');
    if (mid >= svcTop) {
      btns[0].classList.remove('active'); btns[1].classList.add('active');
    } else if (mid >= prodTop) {
      btns[1].classList.remove('active'); btns[0].classList.add('active');
    }
  }, { passive: true });

  // Reveal on scroll
  const io = new IntersectionObserver(entries => {
    entries.forEach((e, i) => {
      if (e.isIntersecting) {
        setTimeout(() => e.target.classList.add('in'), i * 60);
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.08 });
  document.querySelectorAll('.reveal').forEach(el => io.observe(el));
</script>

</body>
</html>
<?php
get_footer(); // This includes the footer.php file
?>