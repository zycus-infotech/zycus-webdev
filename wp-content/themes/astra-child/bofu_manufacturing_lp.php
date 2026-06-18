<?php
/*
Template Name: BOFU MFG LP
Description: Custom page template for BOFU Manufacturing Landing Page 2026
*/

get_header();

/* Force Gravity Forms scripts */
gravity_form_enqueue_scripts(358, true);
gravity_form_enqueue_scripts(360, true);
gravity_form_enqueue_scripts(361, true);
?>
 <style>
 <style>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;500;600;700;800&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;1,9..40,300&display=swap" rel="stylesheet">
</style>
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --navy: #002D72;
    --blue: #0036B0;
    --teal: #00C7B1;
    --green: #2DC84D;
    --dark: #060D1A;
    --dark2: #0B1525;
    --dark3: #111D30;
    --mid: #1A2B45;
    --light: #F0F4FA;
    --white: #ffffff;
    --muted: rgba(255,255,255,0.55);
    --muted2: rgba(255,255,255,0.25);
    --text-dark: #1A2038;
    --text-mid: #3D4E6B;
    --text-light: #6B7A99;
    --border: rgba(255,255,255,0.08);
    --border-light: rgba(0,54,176,0.12);
    --transition: 0.35s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'Inter', sans-serif;
    background: var(--white);
    color: var(--text-dark);
    line-height: 1.6;
    overflow-x: hidden;
  }

  /* ─────────────────────────────────────────
     MODAL — transform:scale approach
     ──────────────────────────────────────────
     The overlay is ALWAYS display:flex so GF JS
     fully initializes all 3 forms on page load.
     Hidden state = opacity:0 + scale(0.92) + pointer-events:none
     Active state = opacity:1 + scale(1)
     NO display:none / visibility:hidden / z-index tricks
     that break gform.handleButtonClick binding.
  ───────────────────────────────────────── */
  .gf-modal-overlay {
    display: flex;
    position: fixed;
    inset: 0;
    z-index: 99999;
    background: rgba(6, 13, 26, 0.82);
    backdrop-filter: blur(6px);
    -webkit-backdrop-filter: blur(6px);
    align-items: center;
    justify-content: center;
    padding: 24px;
    /* Hidden via opacity + pointer-events — GF JS still has full DOM access */
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.25s ease;
  }

  .gf-modal-overlay.active {
    opacity: 1;
    pointer-events: all;
  }
    .page-id-257344.c-dot.active { background: #0546d9; width: 28px; }
.new_zyucs_designs .ekit-template-content-footer {

    display: none;
}
.ytmVideoInfoHost {
    display: none;
}

  .gf-modal-overlay .gf-modal {
    transform: translateY(20px) scale(0.96);
    transition: transform 0.3s cubic-bezier(0.25, 0.46, 0.45, 0.94);
  }

  .gf-modal-overlay.active .gf-modal {
    transform: translateY(0) scale(1);
  }

  .gf-modal {
    background: #ffffff;
    border-radius: 20px;
    padding: 48px 44px 44px;
    max-width: 560px;
    width: 100%;
    position: relative;
    box-shadow: 0 32px 80px rgba(0,0,0,0.45);
    max-height: 90vh;
    overflow-y: auto;
  }

  .gf-modal-close {
    position: absolute;
    top: 18px; right: 18px;
    width: 36px; height: 36px;
    border-radius: 50%;
    background: #f0f4fa;
    border: none;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    color: #3D4E6B;
    transition: background 0.2s, color 0.2s;
    line-height: 1;
    z-index: 10;
  }
  .gf-modal-close:hover { background: #e2e8f5; color: #1A2038; }

  .gf-modal-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    padding-bottom: 14px;
  }
  .gf-modal-eyebrow-line { width: 24px; height: 2px; background: var(--teal); border-radius: 2px; }
  .gf-modal-eyebrow span {
    font-size: 13px; font-weight: 700;
    letter-spacing: 0.10em;
    color: var(--teal);
  }

  .gf-modal h3 {
    font-family: 'Inter', sans-serif;
    font-size: 1.5rem; font-weight: 700;
    color: var(--text-dark);
    line-height: 1.25; padding-bottom: 6px;
  }

  .gf-modal-sub {
    font-size: 14px; color: var(--text-light);
    line-height: 1.6; padding-bottom: 15px;
  }

  /* ── Gravity Forms overrides inside modal ── */
  .gf-modal .gform_wrapper { margin: 0 !important; padding: 0 !important; }

  .gf-modal .gform_wrapper input[type="text"],
  .gf-modal .gform_wrapper input[type="email"],
  .gf-modal .gform_wrapper input[type="tel"],
  .gf-modal .gform_wrapper select,
  .gf-modal .gform_wrapper textarea {
    width: 100% !important;
    border: 1.5px solid #dde3f0 !important;
    border-radius: 8px !important;
    padding: 11px 14px !important;
    font-size: 14px !important;
    font-family: 'Inter', sans-serif !important;
    color: var(--text-dark) !important;
    background: #fafbff !important;
    transition: border-color 0.2s !important;
    box-shadow: none !important;
  }

  .gf-modal .gform_wrapper input:focus,
  .gf-modal .gform_wrapper select:focus,
  .gf-modal .gform_wrapper textarea:focus {
    border-color: var(--teal) !important;
    outline: none !important;
    background: #ffffff !important;
  }

  .gf-modal .gform_wrapper .gfield_label {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: var(--text-dark) !important;
    padding-bottom: 6px !important;
    font-family: 'Inter', sans-serif !important;
  }

  .gf-modal .gform_wrapper .gfield { padding-bottom: 18px !important; }

  .gf-modal .gform_wrapper .gform_footer,
  .gf-modal .gform_wrapper .gform_page_footer {
    padding: 0 !important; margin-top: 8px !important;
  }

  .gf-modal .gform_wrapper input[type="submit"],
  .gf-modal .gform_wrapper button[type="submit"] {
    width: 100% !important;
    padding: 14px 28px !important;
    background: #ffffff !important;
    color:#0035af !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    border-radius: 100px !important;
    border: solid 2px  #0035af;
    cursor: pointer !important;
    transition: background 0.25s, box-shadow 0.25s, transform 0.2s !important;
    letter-spacing: 0.01em !important;
  }

  .gf-modal .gform_wrapper input[type="submit"]:hover,
  .gf-modal .gform_wrapper button[type="submit"]:hover {
   background: #0376ff !important;
    color: #ffffff !important;
    box-shadow: 0 8px 24px rgba(0,199,177,0.32) !important;
    transform: translateY(-1px) !important;
  }

  .gf-modal .gform_confirmation_message {
    text-align: center;
    padding: 24px 0 8px;
    font-size: 15px;
    color: var(--text-dark);
    font-weight: 500;
  }

  /* ── Honeypot: visually hidden but readable by GF JS ── */
  .gf-modal .gform_wrapper .gform_validation_container,
  .gf-modal .gform_wrapper li.gfield.gform_validation_container {
    position: absolute !important;
    left: -9999px !important;
    top: -9999px !important;
    height: 1px !important;
    width: 1px !important;
    overflow: hidden !important;
    opacity: 0 !important;
    pointer-events: none !important;
    /* NO display:none or visibility:hidden — GF JS must be able to read this */
  }
  .gf-modal .gform_wrapper .gform_validation_container input {
    width: 1px !important;
    height: 1px !important;
    padding: 0 !important;
    border: none !important;
    background: transparent !important;
  }

  /* prevent body scroll when modal open */
  body.modal-open { overflow: hidden; }

  /* Loading spinner while form fetches */
  .gf-form-loading {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 48px 0 32px;
    gap: 14px;
  }
  .gf-spinner {
    width: 36px; height: 36px;
    border: 3px solid #e8effe;
    border-top-color: var(--teal);
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
  }
  .gf-form-loading span {
    font-size: 13px; color: var(--text-light); font-weight: 500;
  }
  @keyframes spin { to { transform: rotate(360deg); } }

  /* Error state */
  .gf-form-error {
    padding: 24px 0;
    text-align: center;
    font-size: 14px;
    color: #e53e3e;
  }

  /* ─── HERO ─── */
  .hero {
    position: relative;
    /*min-height: 100vh;*/
    background: var(--dark);
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .hero-bg {
    position: absolute;
    inset: 0;
    z-index: 0;
    overflow: hidden;
  }

  .hero-bg video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
  }

  .hero-bg::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
      linear-gradient(135deg, rgba(0,45,114,0.85) 0%, rgba(6,13,26,0.7) 50%, rgba(0,199,177,0.08) 100%),
      linear-gradient(to bottom, transparent 60%, var(--dark) 100%);
    z-index: 1;
  }

  .hero-grid {
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(0,199,177,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0,199,177,0.04) 1px, transparent 1px);
    background-size: 60px 60px;
    z-index: 1;
    animation: gridDrift 20s linear infinite;
  }

  @keyframes gridDrift { from { transform: translateY(0); } to { transform: translateY(60px); } }

  .hero-content {
    position: relative;
    z-index: 2;
    flex: 1;
    max-width: 1280px;
    margin: 0 auto;
    width: 100%;
    padding: 0 48px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding-top: 100px;
    padding-bottom: 80px;
  }

  .eyebrow {
    display: flex;
    align-items: center;
    gap: 10px;
    padding-bottom: 28px;
    animation: fadeUp 0.7s both;
  }
  .eyebrow-line { width: 36px; height: 2px; background: var(--teal); border-radius: 2px; }
  .eyebrow span {
    font-family: 'Inter', sans-serif;
    font-size: 13px; font-weight: 500;
    letter-spacing: 0.12em;
    color: #00f3ff;
  }

  .hero h1 {
    font-family: 'Inter', sans-serif;
    font-size: 65px; font-weight: 700;
    line-height: 1.08;
    color: var(--white);
    max-width: 1000px;
    animation: fadeUp 0.7s 0.1s both;
    text-transform: initial;
  }

  .hero h1 em {
    background: #00f3ff;
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    font-style: normal;
    text-transform: initial;
  }

  .hero-sub {
    font-size: 1.125rem;
    line-height: 1.75rem;
    color: rgba(255,255,255,0.87);
    max-width: 600px;
    margin-top: 20px;
    font-weight: 300;
    animation: fadeUp 0.7s 0.2s both;
  }

  .hero-ctas {
    display: flex;
    gap: 16px;
    margin-top: 36px;
    flex-wrap: wrap;
    animation: fadeUp 0.7s 0.3s both;
  }

  .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 15px 28px;
    background: #00f3ff;
    color: #000000!important;
    font-family: 'Inter', sans-serif;
    font-size: 15px; font-weight: 600;
    border-radius: 100px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    transition: var(--transition);
    white-space: nowrap;
  }
  .btn-primary:hover {
   background: #00e5d300;
    transform: translateY(-2px);
    box-shadow: 0 12px 32px rgba(0, 199, 177, 0.35);
    color: #ffffff !important;
    border: 2px solid white;
  }

  .btn-secondary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 15px 28px;
    background:#ffffff !important;
    color:#0035af !important;
    font-family: 'Inter', sans-serif;
    font-size: 15px; font-weight: 500;
    border-radius: 100px;
    border: 1px solid rgb(255 255 255);
    cursor: pointer;
    text-decoration: none;
    transition: var(--transition);
    backdrop-filter: blur(8px);
    white-space: nowrap;
  }
  .btn-secondary:hover {     background: #ffffff00 !important;
    transform: translateY(-2px);
    color: #ffffff !important;
    border: 2px solid white;  }

  .hero-stats {
    display: flex;
    gap: 48px;
    margin-top: 64px;
    flex-wrap: wrap;
    animation: fadeUp 0.7s 0.4s both;
  }

  .hero-stat strong {
    display: block;
    font-family: 'Inter', sans-serif;
    font-size: clamp(28px, 4vw, 42px);
    font-weight: 700;
    color: var(--white);
    line-height: 1;
  }
  .hero-stat span {
    font-size: 13px;
    color: var(--muted);
    letter-spacing: 0.05em;
    margin-top: 4px;
    display: block;
  }

  /* ─── TICKER BAR ─── */
  .ticker-bar {
    position: relative;
    z-index: 2;
    background: #ffffff;
    border-top: 1px solid var(--border);
    border-bottom: 1px solid var(--border);
    padding: 10px 0;
    overflow: hidden;
    backdrop-filter: blur(8px);
  }

  .ticker-track {
    display: flex;
    align-items: center;
    gap: 56px;
    animation: ticker 30s linear infinite;
    width: max-content;
  }
  .ticker-track:hover { animation-play-state: paused; }
  @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }

  .ticker-item {
    display: flex;
    align-items: center;
    flex-shrink: 0;
    opacity: 0.95;
    transition: opacity 0.3s;
  }
  .ticker-item:hover { opacity: 0.85; }
  .ticker-item img { height: auto; width: auto; max-width: 140px; object-fit: contain; display: block; }
  .ticker-sep { width: 4px; height: 4px; border-radius: 50%; background: rgba(0,0,0,0.15); flex-shrink: 0; }

  section { position: relative; }
  .section-inner { max-width: 1280px; margin: 0 auto; padding: 0 48px; }
  .section-label { display: flex; align-items: center; gap: 10px; padding-bottom: 20px; }
  .section-label-line { width: 28px; height: 2px; background: var(--teal); border-radius: 2px; }
  .section-label span { font-size: 12px; font-weight: 600; letter-spacing: 0.14em; color: var(--teal); }

  .section-title {
    font-family: 'Inter', sans-serif;
    font-size: 2rem; font-weight: 600;
    line-height: 1.12;
    text-transform: initial;
  }
  cite, dfn, em, i { font-style: normal; }
  .section-title em {
    font-family: Helvetica;
    background: linear-gradient(135deg, #2461db, #15c19f);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }
  .section-title.dark { color: var(--white); }

  /* ── CAROUSEL ── */
  .analyst-carousel-section {
    background: linear-gradient(134deg, #001a5e 27%, #0035af 54%, #00f3ff 100%);
    padding: 5rem 5%;
    display: flex;
    flex-direction: column;
    align-items: center;
    overflow: hidden;
  }

  .analyst-carousel-label {
    display: inline-flex;
    align-items: center;
    gap: .6rem;
    font-family: 'Inter', sans-serif;
    font-size: .72rem;
    letter-spacing: .14em;
    text-transform: uppercase;
    color: #06faff;
    padding-bottom: .75rem;
    font-weight: 500;
  }
  .analyst-carousel-label::before { content: ''; width: 18px; height: 2px; background: #06faff; border-radius: 2px; }

  .analyst-carousel-title {
    font-family: 'Inter', sans-serif;
    font-size: clamp(1.5rem, 3vw, 2.25rem);
    font-weight: 700;
    color: #ffffff;
    text-align: center;
    padding-bottom: 3rem;
    line-height: 1.15;
  }
div#new_zycus_header 
{
    display: none;
}
  .carousel-stage {
    position: relative;
    width: 100%;
    max-width: 860px;
    height: 250px;
    perspective: 1200px;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .c-card {
    position: absolute;
    width: 260px;
    border-radius: 16px;
    overflow: hidden;
    cursor: pointer;
    transition: transform .55s cubic-bezier(.4,0,.2,1), opacity .55s ease, box-shadow .55s ease, filter .55s ease;
    user-select: none;
    will-change: transform, opacity;
  }
  .c-card img { width: 100%; height: 100%; object-fit: cover; display: block; border-radius: 16px; }

  .c-card[data-pos="0"] {
    transform: translateX(0) scale(1) rotateY(0deg) translateZ(60px);
    opacity: 1;
    box-shadow: 0 28px 80px rgba(5,70,217,.35), 0 8px 24px rgba(0,0,0,.2);
    z-index: 10;
    filter: none;
  }
  .c-card[data-pos="1"] {
    transform: translateX(220px) scale(.78) rotateY(-22deg) translateZ(0px);
    opacity: .75; box-shadow: 0 8px 32px rgba(0,0,0,.15);
    z-index: 5; filter: brightness(.85) saturate(.7);
  }
  .c-card[data-pos="2"] {
    transform: translateX(360px) scale(.62) rotateY(-30deg) translateZ(-40px);
    opacity: .5; box-shadow: 0 4px 16px rgba(0,0,0,.12);
    z-index: 3; filter: brightness(.7) saturate(.5);
  }
  .c-card[data-pos="-1"], .c-card[data-pos="3"] {
    transform: translateX(-220px) scale(.78) rotateY(22deg) translateZ(0px);
    opacity: .75; box-shadow: 0 8px 32px rgba(0,0,0,.15);
    z-index: 5; filter: brightness(.85) saturate(.7);
  }
  .c-card[data-pos="-2"] {
    transform: translateX(-360px) scale(.62) rotateY(30deg) translateZ(-40px);
    opacity: .5; box-shadow: 0 4px 16px rgba(0,0,0,.12);
    z-index: 3; filter: brightness(.7) saturate(.5);
  }

  .carousel-dots {
    display: flex; gap: .6rem;
    margin-top: 2.5rem;
    align-items: center; justify-content: center;
  }
  .c-dot {
    width: 10px; height: 10px;
    border-radius: 5px;
    background: #c8d4f0;
    border: none; cursor: pointer;
    transition: background .3s, width .3s;
    padding: 0;
  }
  .c-dot.active { background: #0546d9; width: 28px; }

  .carousel-cta {
    margin-top: 2rem;
    background: #ffffff;
    color: #0d4baf;
    font-family: 'Inter', sans-serif;
    font-size: .95rem; font-weight: 700;
    padding: .95rem 2.25rem;
    border-radius: 50px;
    border: none; cursor: pointer;
    display: inline-block;
    text-decoration: none;
    box-shadow: 0 6px 24px rgba(59,130,246,0.4);
    transition: transform .2s, box-shadow .2s, background .2s;
    letter-spacing: .01em;
  }
  .carousel-cta:hover {
    background: #3b82f6;
    transform: translateY(-2px);
    box-shadow: 0 10px 32px rgba(59,130,246,0.5);
    text-decoration: none;
    color: #fff;
  }

  /* CHALLENGES */
  .challenges { padding: 70px 0; background: var(--white); }
  .challenges-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 16px; margin-top: 56px;
  }
  .challenge-card {
    background: #ffffffbf;
    border: 1px solid var(--border-light);
    border-radius: 14px;
    padding: 28px 22px;
    text-align: center;
    transition: var(--transition);
    transform-origin: center center;
    will-change: transform;
  }
  .challenge-card:hover {
    background: #f0f4faab;
    border-color: rgba(0,54,176,0.25);
    transform: scale(0.96) !important;
    box-shadow: 0 8px 20px rgba(0,54,176,0.06);
  }
  .challenge-icon {
    width: 48px; height: 48px;
    border-radius: 12px;
    margin: 0 auto 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 41px;
  }
  .challenge-title { font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 700; color: var(--text-dark); padding-bottom: 8px; line-height: 1.3; }
  .challenge-desc { font-size: 13px; color: var(--text-light); line-height: 1.55; }

  /* ACHIEVEMENTS */
  .achievements { padding: 80px 0; background: linear-gradient(134deg, #3d72ff54 27%, #0035af36 54%, #00f3ff54 100%); }
  .achievements-grid { display: grid; grid-template-columns: repeat(4, 2fr); gap: 18px; margin-top: 48px; }
  .achievement-card {
    background: var(--white);
    border-radius: 16px;
    padding: 20px 20px;
    text-align: center;
    box-shadow: 0 4px 24px rgba(0,54,176,0.06);
    transition: var(--transition);
    transform-origin: center center;
    will-change: transform;
  }
  .achievement-card:hover { transform: scale(0.96) !important; box-shadow: 0 8px 24px rgba(0,54,176,0.10); }
  .achievement-num {
    font-family: 'Inter', sans-serif;
    font-size: 2.5rem; font-weight: 700;
    background: linear-gradient(135deg, var(--blue) 0%, var(--teal) 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1; padding-bottom: 10px;
  }
  .achievement-label { font-size: 14px; color: var(--text-light); font-weight: 400; }

  /* CASE STUDIES */
  .case-studies { padding: 70px 0; background: var(--white); }
 .case-top-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 24px;
  margin-top: 56px;
  align-items: stretch; /* both columns same height */
}

.case-visual-block {
  background: #000000;
  border: 1px solid var(--border-light);
  border-radius: 9px;
  overflow: hidden;
  display: flex;
  flex-direction: column;
  min-height: 0;
  height: 100%; /* stretch to full column height */
}

.case-visual-block > div {
  flex: 1;           /* fill remaining height */
  position: relative;
  min-height: 0;
  padding-top: 0 !important;
}

.case-visual-block iframe {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: none;
  display: block;
}
/* Case cards side-by-side below the video */
.case-stack {
  display: flex;
  flex-direction: row;
  gap: 16px;
}
@media (max-width: 640px) {
  .case-stack {
    flex-direction: column;
  }
}
.case-stack .case-card {
  flex: 1;
}
  .case-stack { display: flex; flex-direction: column; gap: 7px; }
  .case-card {
    background: #ffffff;
    border: 1px solid var(--border-light);
    border-radius: 9px;
    padding: 14px;
    transition: var(--transition);
    display: flex; flex-direction: column; gap: 6px;
    transform-origin: center center;
    will-change: transform;
  }
  .case-card:hover {
    border-color: rgba(0,54,176,0.2);
    box-shadow: 0 8px 24px rgba(0,54,176,0.07);
    transform: scale(0.97) !important;
  }
  .case-org { font-size: 11px; font-weight: 700; letter-spacing: 0.14em; color: #1a5beb; }
  .case-title { font-family: 'Inter', sans-serif; font-size: 18px; font-weight: 600; color: var(--text-dark); line-height: 1.3; }
  .case-row { display: flex; flex-direction: column; gap: 8px; }
  .case-row p { font-size: 14px; color: var(--text-mid); line-height: 1.3; }
  .case-row strong { color: var(--text-dark); }
  .view-link { display: inline-flex; align-items: center; gap: 6px; font-size: 14px; font-weight: 600; color: var(--blue); text-decoration: none; margin-top: auto; transition: gap 0.2s; }
  .view-link:hover { gap: 10px; }

  .case-full-card {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 40px;
    background: #ffffff;
    border: 1px solid var(--border-light);
    border-radius: 16px;
    padding: 15px 30px;
    margin-top: 22px;
    transition: border-color 0.35s, box-shadow 0.35s, transform 0.35s;
    align-items: center;
    transform-origin: center center;
    will-change: transform;
  }
  .case-full-card:hover {
    border-color: rgba(0,54,176,0.2);
    box-shadow: 0 8px 24px rgba(0,54,176,0.07);
    transform: scale(0.98) !important;
  }
  .case-full-left { display: flex; flex-direction: column; gap: 12px; }
  .case-full-desc { font-size: 14px; color: var(--text-mid); line-height: 1.6; }
  .case-full-right { display: flex; flex-direction: column; gap: 12px; }

  /* BUSINESS CASE */
  .business-case { padding: 70px 0; background: linear-gradient(180deg, #F7F9FF 0%, #EEF2FF 100%); }
  .biz-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; margin-top: 56px; }
  .biz-card {
    background: var(--white);
    border: 1px solid var(--border-light);
    border-radius: 16px;
    padding: 36px 28px;
    text-align: center;
    display: flex; flex-direction: column; align-items: center; gap: 16px;
    transition: var(--transition);
    transform-origin: center center;
    will-change: transform;
  }
  .biz-card:hover {
    border-color: rgba(0,54,176,0.2);
    transform: scale(0.96) !important;
    box-shadow: 0 8px 24px rgba(0,54,176,0.08);
    border-top: 5px solid #2575fc;
  }
  .biz-icon {
    width: 56px; height: 56px;
    background: linear-gradient(135deg, rgba(0,54,176,0.08) 0%, rgba(0,199,177,0.08) 100%);
    border-radius: 14px;
    display: flex; align-items: center; justify-content: center; font-size: 26px;
  }
  .biz-title { font-family: 'Inter', sans-serif; font-size: 18px; font-weight: 700; color: var(--text-dark); line-height: 1.3; }
  .biz-desc { font-size: 14px; color: var(--text-light); line-height: 1.6; }
  .btn-outline {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 13px 24px;
    background: transparent;
    color: var(--blue);
    font-family: 'Inter', sans-serif;
    font-size: 14px; font-weight: 600;
    border-radius: 100px;
    border: 2px solid var(--blue);
    cursor: pointer; text-decoration: none;
    transition: var(--transition);
    margin-top: auto;
  }
  .btn-outline:hover { background: var(--blue); color: var(--white); }

  /* SECURITY */
  .security { padding: 70px 0; background: #ffffff; }
  .security .section-title { color: #14181f; }
  .security-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 56px; }
  .security-card {
    background: rgba(255,255,255,0.04);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 32px 24px;
    text-align: center;
    transition: var(--transition);
    box-shadow: 0 16px 40px rgba(0,54,176,0.08);
    border-color: rgba(0,54,176,0.2);
    transform-origin: center center;
    will-change: transform;
  }
  .security-card:hover { background: rgba(255,255,255,0.07); border-color: rgba(0,199,177,0.25); transform: scale(0.96) !important; }
  .security-icon { font-size: 38px; padding-bottom: 16px; display: block; }
  .security-title { font-family: 'Inter', sans-serif; font-size: 16px; font-weight: 700; color: #13171e; padding-bottom: 10px; line-height: 1.3; }
  .security-desc { font-size: 13px; color: #5e636b; line-height: 1.6; }

  /* TIMELINE */
  .timeline-section { padding: 50px 0; background: var(--white); }
  .timeline-dots-row {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 20px; margin-top: 56px;
    position: relative;
  }
  .timeline-dots-row::before {
    content: '';
    position: absolute;
    top: 20px;
    left: calc(12.5% + 10px);
    right: calc(12.5% + 10px);
    height: 2px;
    background: linear-gradient(90deg, var(--teal), var(--blue));
    z-index: 0;
  }
  .timeline-dot-wrap { display: flex; justify-content: center; position: relative; z-index: 1; }
  .timeline {
    display: grid; grid-template-columns: repeat(4, 1fr);
    gap: 20px; margin-top: 16px; position: relative;
  }
  .timeline-step {
    padding: 24px 20px;
    position: relative; z-index: 1;
    background: var(--white);
    border: 1px solid var(--border-light);
    border-radius: 16px;
    box-shadow: 0 4px 20px rgba(0,54,176,0.06);
    display: flex; flex-direction: column; align-items: center;
    transition: var(--transition);
    transform-origin: center center;
    will-change: transform;
  }
  .timeline-step:hover { border-color: rgba(0,54,176,0.22); box-shadow: 0 8px 28px rgba(0,54,176,0.10); transform: translateY(-4px); }
  .timeline-dot {
    width: 40px; height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--teal), var(--blue));
    display: flex; align-items: center; justify-content: center;
    font-family: 'Inter', sans-serif;
    font-size: 14px; font-weight: 700;
    color: var(--white);
    box-shadow: 0 0 0 6px rgba(0,199,177,0.12);
  }
  .timeline-dot.timeline-dot--mid {
    background: linear-gradient(135deg, #aac0e8, var(--blue));
    box-shadow: 0 0 0 6px rgba(0,54,176,0.08);
  }
  .timeline-week { font-size: 14px; font-weight: 700; letter-spacing: 0.11em; color: var(--teal); text-align: center; padding-bottom: 10px; margin-top: 16px; }
  .timeline-week--mid { color: var(--blue); }
  .timeline-title { font-family: 'Inter', sans-serif; font-size: 17px; font-weight: 700; color: var(--text-dark); text-align: center; padding-bottom: 8px; line-height: 1.3; }
  .timeline-desc { font-size: 13px; color: var(--text-light); text-align: center; line-height: 1.6; }

  /* CTA */
  .cta-section {
    padding: 60px 0;
    background:linear-gradient(134deg, #001a5e 27%, #0035af 54%, #00f3ff 100%);
    position: relative;
    overflow: hidden;
    text-align: center;
  }
  .achievements-grid {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 18px;
  margin-top: 48px;
}

.achievement-card {
  flex: 0 0 calc(25% - 14px);  /* 4 per row */
  min-width: 200px;
}
  .cta-section::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
      radial-gradient(circle at 20% 50%, rgba(0,199,177,0.12) 0%, transparent 50%),
      radial-gradient(circle at 80% 50%, rgba(0,54,176,0.2) 0%, transparent 50%);
  }
  .cta-section .section-inner { position: relative; z-index: 1; }
  .cta-label { display: inline-block; font-size: 12px; font-weight: 700; letter-spacing: 0.16em; color: var(--teal); padding-bottom: 20px; }
  .cta-title { font-family: 'Inter', sans-serif; font-size: clamp(32px, 5vw, 48px); font-weight: 700; color: var(--white); line-height: 1.1; padding-bottom: 16px; }
  .cta-sub { font-size: 17px; color: var(--muted); max-width: 480px; margin: 0 auto 40px; font-weight: 300;padding-bottom: 20px; }

  /* ANIMATIONS */
  @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
  .reveal { opacity: 0; transform: translateY(32px); transition: opacity 0.7s ease, transform 0.7s ease; }
  .reveal.visible { opacity: 1; transform: translateY(0); }
  .stagger > * { opacity: 0; transform: translateY(24px); transition: opacity 0.6s ease, transform 0.6s ease; }
  .stagger.visible > *:nth-child(1) { opacity: 1; transform: none; transition-delay: 0s; }
  .stagger.visible > *:nth-child(2) { opacity: 1; transform: none; transition-delay: 0.1s; }
  .stagger.visible > *:nth-child(3) { opacity: 1; transform: none; transition-delay: 0.2s; }
  .stagger.visible > *:nth-child(4) { opacity: 1; transform: none; transition-delay: 0.3s; }
  .stagger.visible > *:nth-child(5) { opacity: 1; transform: none; transition-delay: 0.4s; }
   .stagger.visible > *:nth-child(6) { opacity: 1; transform: none; transition-delay: 0.4s; }
    .stagger.visible > *:nth-child(7) { opacity: 1; transform: none; transition-delay: 0.4s; }

  /* RESPONSIVE */
 /* RESPONSIVE */
@media (max-width: 1024px) {
  .section-inner { padding: 0 32px; }
  .hero-content { padding: 80px 32px 60px; }
  .hero h1 { font-size: 48px; }
  .challenges-grid { grid-template-columns: repeat(3, 1fr); }
  .achievements-grid { grid-template-columns: repeat(2, 1fr); }
  .security-grid { grid-template-columns: repeat(2, 1fr); }
  .biz-grid { grid-template-columns: repeat(2, 1fr); }
  .timeline-dots-row { grid-template-columns: repeat(2, 1fr); }
  .timeline-dots-row::before { display: none; }
  .timeline { grid-template-columns: repeat(2, 1fr); gap: 16px; }
}

@media (max-width: 768px) {
  /* Base */
  .section-inner { padding: 0 20px; }

  /* Hero */
  .hero-content {
    padding: 80px 20px 40px;
    align-items: flex-start;
  }
  .hero h1 { font-size: 34px; line-height: 1.15; max-width: 100%; }
  .hero-sub { font-size: 15px; margin-top: 14px; }
  .hero-ctas {
    flex-direction: column;
    align-items: stretch;
    gap: 12px;
    margin-top: 24px;
  }
  .hero-ctas .btn-primary,
  .hero-ctas .btn-secondary {
    text-align: center;
    justify-content: center;
    width: 100%;
    font-size: 14px;
    padding: 13px 20px;
  }
  .hero-stats {
    gap: 20px;
    margin-top: 36px;
    flex-wrap: wrap;
  }
  .hero-stat strong { font-size: 28px; }
  .hero-stat span { font-size: 12px; }

  /* Ticker */
  .ticker-bar { padding: 8px 0; }
  .ticker-item img { max-width: 90px; }

  /* Section titles */
  .section-title { font-size: 1.9rem; }
  .analyst-carousel-title { font-size: 1.4rem; padding-bottom: 2rem; }

  /* Carousel */
  .analyst-carousel-section { padding: 3rem 20px; }
  .carousel-stage { height: 300px; perspective: 900px; }
  .c-card { width: 190px; }
  .c-card[data-pos="0"]  { transform: translateX(0) scale(1) rotateY(0deg) translateZ(50px); }
  .c-card[data-pos="1"]  { transform: translateX(155px) scale(.72) rotateY(-20deg) translateZ(0); }
  .c-card[data-pos="2"]  { transform: translateX(260px) scale(.56) rotateY(-28deg) translateZ(-30px); opacity:.35; }
  .c-card[data-pos="-1"] { transform: translateX(-155px) scale(.72) rotateY(20deg) translateZ(0); }
  .c-card[data-pos="-2"] { transform: translateX(-260px) scale(.56) rotateY(28deg) translateZ(-30px); opacity:.35; }
  .carousel-cta { font-size: .85rem; padding: .85rem 1.6rem; }

  /* Challenges */
  .challenges { padding: 48px 0; }
  .challenges-grid {
    grid-template-columns: repeat(4, 1fr);
    gap: 12px;
    margin-top: 32px;
  }
  .challenge-card { padding: 22px 16px; }
  .challenge-icon { font-size: 32px; width: 40px; height: 40px; }
  .challenge-title { font-size: 14px; }
  .challenge-desc { font-size: 12px; }

  /* Achievements */
  .achievements { padding: 48px 0; }
  .achievements-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-top: 32px;
  }
  .achievement-card { padding: 20px 16px; }
  .achievement-num { font-size: 2rem; }
  .achievement-label { font-size: 13px; }

  /* Case Studies */
  .case-studies { padding: 48px 0; }
  .case-top-row {
    grid-template-columns: 1fr;
    gap: 16px;
    margin-top: 32px;
  }
  .case-visual-block { min-height: 240px; }
  .case-stack { gap: 12px; }
  .case-card { padding: 16px; }
  .case-title { font-size: 17px; }
  .case-full-card {
    grid-template-columns: 1fr;
    gap: 16px;
    padding: 20px;
    margin-top: 16px;
  }

  /* Business Case */
  .business-case { padding: 48px 0; }
  .biz-grid {
    grid-template-columns: 1fr;
    gap: 16px;
    margin-top: 32px;
  }
  .biz-card { padding: 28px 20px; }

  /* Security */
  .security { padding: 48px 0; }
  .security-grid {
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-top: 32px;
  }
  .security-card { padding: 24px 16px; }
  .security-title { font-size: 14px; }
  .security-desc { font-size: 12px; }

  /* Timeline */
  .timeline-section { padding: 48px 0; }
  .timeline-dots-row {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-top: 32px;
  }
  .timeline {
    grid-template-columns: repeat(2, 1fr);
    gap: 12px;
    margin-top: 12px;
  }
  .timeline-step { padding: 18px 14px; }
  .timeline-title { font-size: 15px; }
  .timeline-desc { font-size: 12px; }

  /* CTA */
  .cta-section { padding: 48px 0; }
  .cta-title { font-size: 26px; }
  .cta-sub { font-size: 15px; }
  .cta-section .btn-primary {
    width: 100%;
    justify-content: center;
    max-width: 320px;
  }

  /* Modal */
  .gf-modal {
    padding: 36px 20px 28px;
    border-radius: 16px;
    max-height: 92vh;
  }
  .gf-modal h3 { font-size: 1.25rem; }
  .gf-modal-sub { font-size: 13px; }
}

@media (max-width: 480px) {
  /* Hero */
  .hero h1 { font-size: 28px; }
  .hero-sub { font-size: 14px; }
  .hero-stats { gap: 16px; }
  .hero-stat strong { font-size: 24px; }

  /* Grids → single column */
  .challenges-grid { grid-template-columns: 1fr; gap: 10px; }
  .achievements-grid { grid-template-columns: 1fr; }
  .security-grid { grid-template-columns: 1fr; }
  .timeline-dots-row { grid-template-columns: 1fr; }
  .timeline { grid-template-columns: 1fr; }

  /* Section title */
  .section-title { font-size: 1.6rem; }

  /* Carousel */
  .carousel-stage { height: 260px; }
  .c-card { width: 155px; }
  .c-card[data-pos="1"]  { transform: translateX(120px) scale(.68) rotateY(-18deg); }
  .c-card[data-pos="2"]  { transform: translateX(200px) scale(.52) rotateY(-26deg); opacity:.25; }
  .c-card[data-pos="-1"] { transform: translateX(-120px) scale(.68) rotateY(18deg); }
  .c-card[data-pos="-2"] { transform: translateX(-200px) scale(.52) rotateY(26deg); opacity:.25; }

  /* Case visual */
  .case-visual-block { min-height: 200px; }
}
</style>

<!-- ─── MODAL: Schedule Executive ROI Consultation (Form 358) ─── -->
<div class="gf-modal-overlay" id="modal-roi" role="dialog" aria-modal="true" aria-labelledby="modal-roi-title">
  <div class="gf-modal">
    <button class="gf-modal-close" onclick="closeModal('modal-roi')" aria-label="Close">&times;</button>
    <div class="gf-modal-eyebrow">
      <div class="gf-modal-eyebrow-line"></div>
      <span>Executive Session</span>
    </div>
    <h3 id="modal-roi-title">Schedule Your Executive ROI Consultation</h3>
    <p class="gf-modal-sub">Speak with a Zycus manufacturing specialist to quantify your procurement transformation opportunity.</p>
    <?php echo do_shortcode('[gravityforms id="358" title="false" description="false" ajax="true"]'); ?>
  </div>
</div>

<!-- ─── MODAL: Peer manufacturing Reference Call (Form 361) ─── -->
<div class="gf-modal-overlay" id="modal-reference" role="dialog" aria-modal="true" aria-labelledby="modal-reference-title">
  <div class="gf-modal">
    <button class="gf-modal-close" onclick="closeModal('modal-reference')" aria-label="Close">&times;</button>
    <div class="gf-modal-eyebrow">
      <div class="gf-modal-eyebrow-line"></div>
      <span>Peer Reference</span>
    </div>
    <h3 id="modal-reference-title">Request a Peer manufacturing Reference Call</h3>
    <p class="gf-modal-sub">Connect directly with manufacturing leaders who have transformed procurement with Zycus.</p>
    <?php echo do_shortcode('[gravityforms id="361" title="false" description="false" ajax="true"]'); ?>
  </div>
</div>

<!-- ─── MODAL: Download manufacturing Business Case (Form 360) ─── -->
<div class="gf-modal-overlay" id="modal-download" role="dialog" aria-modal="true" aria-labelledby="modal-download-title">
  <div class="gf-modal">
    <button class="gf-modal-close" onclick="closeModal('modal-download')" aria-label="Close">&times;</button>
    <div class="gf-modal-eyebrow">
      <div class="gf-modal-eyebrow-line"></div>
      <span>Free Resource</span>
    </div>
    <h3 id="modal-download-title">Download the manufacturing Business Case</h3>
    <p class="gf-modal-sub">Get the CFO-ready framework for building your procurement transformation business case.</p>
    <?php echo do_shortcode('[gravityforms id="360" title="false" description="false" ajax="true"]'); ?>
  </div>
</div>

<!-- HERO -->
<section class="hero" id="hero">
  <div class="hero-bg">
    <video autoplay muted loop playsinline preload="auto">
      <source src="https://media.zycus.com/wp-content/uploads/2026/04/03103024/manufacturing-engineer-working-at-plant-2025-12-17-13-26-32-utc-1.mp4" type="video/mp4">
    </video>
  </div>
  <div class="hero-grid"></div>
  <div class="hero-content">
    <div class="eyebrow">
      <div class="eyebrow-line"></div>
      <span>Built for You</span>
    </div>
    <h1>Wepa, Deacero, and Curtiss Wright  <em>Are Winning with Agentic AI in Procurement</em></h1>
    <p class="hero-sub">Unify sourcing, suppliers, and procurement workflows across plants with Zycus to drive efficiency and maintain production continuity.</p>
    <div class="hero-ctas">
      <button class="btn-primary" onclick="openModal('modal-roi')">Schedule Executive ROI Consultation </button>
      <button class="btn-secondary" onclick="openModal('modal-download')"> Download Manufacturing Business Case</button>
    </div>
    <div class="hero-stats">
      <div class="hero-stat"><strong>$1T+</strong><span>Spend Analyzed</span></div>
      <div class="hero-stat"><strong>65,000+</strong><span>Enterprise Users</span></div>
      <div class="hero-stat"><strong>60+</strong><span>Global Markets</span></div>
    </div>
  </div>
  <div class="ticker-bar">
    <div class="ticker-track" aria-hidden="true">
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/curtiss-wright.png" alt="AmeriHealth"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/deacero.png" alt="BDO"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/holt-cat.png" alt="Broadridge"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/lazboy.png" alt="ING"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2025/02/Customer-logo6.png" alt="REST"></div>
      <div class="ticker-sep"></div>
       <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2025/02/Customer-logo2.png" alt="AmeriHealth"></div>
      <div class="ticker-sep"></div>
      <!-- Duplicate for seamless loop -->
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/curtiss-wright.png" alt="AmeriHealth"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/deacero.png" alt="BDO"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/holt-cat.png" alt="Broadridge"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/lazboy.png" alt="ING"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2025/02/Customer-logo6.png" alt="REST"></div>
      <div class="ticker-sep"></div>
       <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2025/02/Customer-logo2.png" alt="AmeriHealth"></div>
      <div class="ticker-sep"></div>
      <!-- Triplicate for seamless loop -->
     <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/curtiss-wright.png" alt="AmeriHealth"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/deacero.png" alt="BDO"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/holt-cat.png" alt="Broadridge"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2023/03/lazboy.png" alt="ING"></div>
      <div class="ticker-sep"></div>
      <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2025/02/Customer-logo6.png" alt="REST"></div>
      <div class="ticker-sep"></div>
       <div class="ticker-item"><img src="https://staging.zycus.com/wp-content/uploads/2025/02/Customer-logo2.png" alt="AmeriHealth"></div>
      <div class="ticker-sep"></div>
    </div>
  </div>
</section>

<!-- ANALYST CAROUSEL -->
<section class="analyst-carousel-section" id="analyst-awards">
  <div class="analyst-carousel-label">Industry Recognition</div>
  <h2 class="analyst-carousel-title">Recognized by the World's Leading Analysts</h2>
  <div class="carousel-stage" id="carouselStage">
    <div class="c-card" data-title="Gartner Magic Quadrant™" data-subtitle="Leader for Source-to-Pay Suites 2026">
      <img src="https://media.zycus.com/wp-content/uploads/2026/03/12072800/gartner-mq-DQKI1bc6.png" alt="Gartner Magic Quadrant Leader 2026" loading="lazy" />
    </div>
    <div class="c-card" data-title="IDC MarketScape" data-subtitle="Leader — AI-Enabled Source-to-Pay">
      <img src="https://media.zycus.com/wp-content/uploads/2026/03/12072807/idc-leader-B_nie8pM.png" alt="IDC MarketScape Leader" loading="lazy" />
    </div>
    <div class="c-card" data-title="Gartner Peer Insights" data-subtitle="Customers' Choice 2025">
      <img src="https://media.zycus.com/wp-content/uploads/2026/03/12072753/gartner-peer-BwhgJgQa.png" alt="Gartner Peer Insights Customers Choice 2025" loading="lazy" />
    </div>
    <div class="c-card" data-title="Forrester Wave™" data-subtitle="Leader — Supplier Value Management">
      <img src="https://media.zycus.com/wp-content/uploads/2026/03/12072804/forrester-wave-D1b_6KTc.png" alt="Forrester Wave Leader" loading="lazy" />
    </div>
  </div>
  <div class="carousel-dots" id="carouselDots"></div>
  <a href="/campaigns/zycus-recognized-as-a-leader-in-the-2026-gartner-magic-quadrant-for-source-to-pay-suites" class="carousel-cta" id="carouselCta">Download GMQ 2026 Report</a>
</section>

<!-- CHALLENGES -->
<section class="challenges" id="challenges">
  <div class="section-inner">
    <div class="reveal" style="text-align:center; max-width:1100px; margin:0 auto;">
      <h2 class="section-title">Why Manufacturing Procurement Is <em>Under Pressure</em></h2>
    </div>
    <div class="challenges-grid stagger">
      <div class="challenge-card"><div class="challenge-icon">&#128737;</div><div class="challenge-title">Supply Chain Volatility</div><div class="challenge-desc"> Siloes drive inefficiency</div></div>
      <div class="challenge-card"><div class="challenge-icon">&#128279;</div><div class="challenge-title">Fragmented Procurement</div><div class="challenge-desc">Siloes drive inefficiency</div></div>
      <div class="challenge-card"><div class="challenge-icon">&#128201;</div><div class="challenge-title">Limited Supplier Visibility</div><div class="challenge-desc">Blind spots increase risk</div></div>
      <div class="challenge-card"><div class="challenge-icon">&#127758;</div><div class="challenge-title">Manual Workflows</div><div class="challenge-desc">Slow processes, more errors</div></div>
      <div class="challenge-card"><div class="challenge-icon">&#9889;</div><div class="challenge-title">Cost &amp; Margin Pressure</div><div class="challenge-desc">Costs demand smarter sourcing</div></div>
    </div>
  </div>
</section>

<!-- ACHIEVEMENTS -->
<section class="achievements" id="achievements">
  <div class="section-inner">
    <div class="reveal" style="text-align:center;">
      <h2 class="section-title">What Global Enterprises <em>Achieve with Zycus</em></h2>
    </div>
    <div class="achievements-grid stagger">
      <div class="achievement-card"><div class="achievement-num">$1T+</div><div class="achievement-label">Annual Spend Analyzed</div></div>
      <div class="achievement-card"><div class="achievement-num">65,000+</div><div class="achievement-label">Enterprise Users</div></div>
      <div class="achievement-card"><div class="achievement-num">5,00,000+</div><div class="achievement-label">Contracts Digitized</div></div>
      <div class="achievement-card"><div class="achievement-num">60+</div><div class="achievement-label">Global Business Units</div></div>
      <div class="achievement-card"><div class="achievement-num">3M+</div><div class="achievement-label">Deals Handled,</div></div>
      <div class="achievement-card"><div class="achievement-num">30%</div><div class="achievement-label">Faster Onboarding</div></div>
      <div class="achievement-card"><div class="achievement-num">25%</div><div class="achievement-label">Fewer Supplier Risks</div></div>
    </div>
  </div>
</section>

<!-- CASE STUDIES -->
<section class="case-studies" id="case-studies">
  <div class="section-inner">
    <div class="reveal" style="text-align:center; max-width:1100px; margin:0 auto;">
      <h2 class="section-title">Manufacturing  Transformation <em>in Action</em></h2>
    </div>
    <div class="case-top-row stagger">
      <!-- USE this -->
<div class="case-visual-block">
<div id="video-wrapper" style="position:relative; width:100%; padding-top:56.25%; cursor:pointer; background:#000;">
  
  <!-- Custom thumbnail image -->
  <img 
    id="video-thumb"
    src="https://media.zycus.com/wp-content/uploads/2026/04/06105250/hqdefault.jpg"
    style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:cover;"
    alt="Ivan Edgar - DeAcero Testimonial"
  />

  <!-- Play button overlay -->
  <div id="play-btn" style="position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:68px; height:48px; background:#ff0000; border-radius:12px; display:flex; align-items:center; justify-content:center;">
    <svg viewBox="0 0 24 24" width="28" height="28" fill="white"><polygon points="5,3 19,12 5,21"/></svg>
  </div>

</div>

<script>
document.getElementById('video-wrapper').addEventListener('click', function() {
  this.innerHTML = '<iframe style="position:absolute;top:0;left:0;width:100%;height:100%;" src="https://www.youtube.com/embed/qCCbfDQBO7Y?si=GT7EM6HO4fMqIDLs&autoplay=1&modestbranding=1&rel=0" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>';
  this.style.cursor = 'default';
});
</script>
</div>
      <div class="case-stack">
        <div class="case-card">
            <div class="case-org">Howden</div>
          <div class="case-title">Supercharges Supplier Management &amp; Contracting Processes With Zycus</div>
          <div class="case-row">
            <p><strong>Challenge:</strong> Manual processes led to delays, poor visibility, and inefficiencies.</p>
            <p><strong>Outcome:</strong> Zycus enabled end-to-end digitization, driving efficiency, transparency, and control.</p>
          </div>
          <a href="/view-customers/customers/success-story/howden-supercharges-supplier-management-contracting-processes-with-zycus" class="view-link">View Testimonial Video &rarr;</a>
        </div>
        <div class="case-card">
            <div class="case-org">Leading Conveyor Belt Manufacturer</div>
          <div class="case-title">Leading Manufacturer in Netherlands Tightens Up Procurement With Zycus </div>
          <div class="case-row">
            <p><strong>Challenge:</strong> Manual, fragmented procurement caused delays, low visibility, and weak control. </p>
            <p><strong>Outcome:</strong> Zycus digitized sourcing and contracting, improving speed, visibility, compliance, and efficiency. </p>
          </div>
          <a href="/view-customers/customers/success-story/a-leading-conveyor-belt-manufacturer-in-netherlands-tightens-procurement-with-zycus" class="view-link">View Case Study &rarr;</a>
        </div>
      </div>
    </div>
    <div class="case-full-card reveal">
      <div class="case-full-left">
        <div class="case-org">Global Electronics Manufacturing Company</div>
        <div class="case-title">Transforming Procurement at a Global Electronics Manufacturing Company </div>
        <p><strong>Challenge:</strong> Fragmented systems and low visibility slowed procurement</p>
      </div>
      <div class="case-full-right">
        <p><strong>Outcome:</strong> Zycus centralized procurement, improving visibility, compliance, and efficiency</p>
        <a href="/view-customers/customers/success-story/transforming-procurement-at-a-global-electronics-manufacturing-company" class="view-link" style="margin-top:8px;">View Case Study &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- BUSINESS CASE -->
<section class="business-case" id="business-case">
  <div class="section-inner">
    <div class="reveal" style="text-align:center; max-width:1100px; margin:0 auto;">
      <h2 class="section-title">Build Your Manufacturing <em>Procurement Business Case</em></h2>
    </div>
    <div class="biz-grid stagger">
      <div class="biz-card">
        <div class="biz-icon">&#129518;</div>
        <div class="biz-title">Custom ROI Modeling Session</div>
        <div class="biz-desc">Quantify savings, adoption, and cycle-time improvements tailored to your Manufacturing environment.</div>
        <button class="btn-outline" onclick="openModal('modal-roi')">Book ROI Workshop</button>
      </div>
      <div class="biz-card">
        <div class="biz-icon">&#128188;</div>
        <div class="biz-title">CFO-Ready Executive Business Case</div>
        <div class="biz-desc">Receive a board-level presentation aligned to cost-to-income and compliance impact.</div>
        <button class="btn-outline" onclick="openModal('modal-download')">Request Business Case</button>
      </div>
      <div class="biz-card">
        <div class="biz-icon">&#128222;</div>
        <div class="biz-title">Peer Manufacturing Reference Call</div>
        <div class="biz-desc">Speak directly with manufacturing leaders who transformed procurement with Zycus.</div>
        <button class="btn-outline" onclick="openModal('modal-reference')">Request Reference</button>
      </div>
    </div>
  </div>
</section>

<!-- SECURITY -->
<section class="security" id="security">
  <div class="section-inner">
    <div class="reveal" style="text-align:center; max-width:1000px; margin:0 auto;">
      <h2 class="section-title dark">A Controlled, <em>Secure Transformation</em></h2>
    </div>
    <div class="security-grid stagger">
      <div class="security-card"><span class="security-icon">&#128274;</span><div class="security-title">Phased Rollout Model</div><div class="security-desc">Controlled deployment reducing organizational risk</div></div>
      <div class="security-card"><span class="security-icon">&#127963;</span><div class="security-title">Enterprise-Grade Security</div><div class="security-desc">SOC 2, ISO 27001 certified architecture</div></div>
      <div class="security-card"><span class="security-icon">&#127760;</span><div class="security-title">Global Data Residency</div><div class="security-desc">Full compliance with regional data sovereignty</div></div>
      <div class="security-card"><span class="security-icon">&#129302;</span><div class="security-title">AI Governance &amp; Auditability</div><div class="security-desc">Transparent AI decisions with full audit trails</div></div>
    </div>
  </div>
</section>

<!-- TIMELINE -->
<section class="timeline-section" id="timeline">
  <div class="section-inner">
    <div class="reveal" style="text-align:center; max-width:1100px; margin:0 auto;">
      <h2 class="section-title">Your Path to <em>Procurement Acceleration</em></h2>
    </div>
    <div class="timeline-dots-row">
      <div class="timeline-dot-wrap"><div class="timeline-dot">1</div></div>
      <div class="timeline-dot-wrap"><div class="timeline-dot">2</div></div>
      <div class="timeline-dot-wrap"><div class="timeline-dot timeline-dot--mid">3</div></div>
      <div class="timeline-dot-wrap"><div class="timeline-dot timeline-dot--mid">4</div></div>
    </div>
    <div class="timeline stagger">
      <div class="timeline-step"><div class="timeline-week">Week 1</div><div class="timeline-title">Executive Discovery</div><div class="timeline-desc">Align on procurement priorities and transformation goals</div></div>
      <div class="timeline-step"><div class="timeline-week">Weeks 2&ndash;3</div><div class="timeline-title">ROI Modeling</div><div class="timeline-desc">Quantify savings potential across your manufacturing ecosystem</div></div>
      <div class="timeline-step"><div class="timeline-week timeline-week--mid">Week 4</div><div class="timeline-title">Board-Level Business Case</div><div class="timeline-desc">CFO-ready presentation with compliance impact analysis</div></div>
      <div class="timeline-step"><div class="timeline-week timeline-week--mid">Weeks 6&ndash;8</div><div class="timeline-title">Controlled Pilot Deployment</div><div class="timeline-desc">Phased rollout with measurable success criteria</div></div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section" id="cta">
  <div class="section-inner">
    <span class="cta-label">Get Started</span>
    <h2 class="cta-title">Ready to transform procurement?</h2>
    <button class="btn-primary" style="margin:0 auto;" onclick="openModal('modal-roi')">Transform Now</button>
  </div>
</section>
 <!-- FOOTER -->
 <!-- <footer class="footer">-->
 <!--   <div class="footer-inner">-->
 <!--     <div class="footer-brand">-->
 <!--       <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" style="height:auto;width:150px;display:block;filter:brightness(0) invert(1);" />-->
 <!--       <div class="footer-tagline">Agentic AI in Procurement</div>-->
 <!--     </div>-->
 <!--     <div class="footer-links">-->
 <!--       <a href="/privacy-policy">Privacy Policy</a>-->
 <!--       <a href="/terms-of-use">Terms of Use</a>-->
 <!--       <a href="https://www.zycus.com">zycus.com</a>-->
 <!--       <a href="/contact-us">Contact Us</a>-->
 <!--     </div>-->
 <!--   </div>-->
 <!-- </footer>-->

<script>
/* ══════════════════════════════════════════════════
   MODAL LOGIC — transform approach
   ──────────────────────────────────────────────────
   All 3 GF forms are rendered in the DOM on page
   load inside always-display:flex overlays.
   GF fully initializes all handlers including
   gform.handleButtonClick before any modal opens.
   Toggling .active changes opacity + transform only.
══════════════════════════════════════════════════ */
function openModal(id) {
  var overlay = document.getElementById(id);
  if (!overlay) return;
  document.querySelectorAll('.gf-modal-overlay.active').forEach(function(el) {
    if (el.id !== id) el.classList.remove('active');
  });
  overlay.classList.add('active');
  document.body.classList.add('modal-open');
  setTimeout(function() {
    var first = overlay.querySelector('input:not([type="hidden"]), select, textarea');
    if (first) first.focus();
  }, 300);
}

function closeModal(id) {
  var el = document.getElementById(id);
  if (el) el.classList.remove('active');
  document.body.classList.remove('modal-open');
}

document.querySelectorAll('.gf-modal-overlay').forEach(function(overlay) {
  overlay.addEventListener('click', function(e) {
    if (e.target === overlay) closeModal(overlay.id);
  });
});

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.gf-modal-overlay.active').forEach(function(el) {
      closeModal(el.id);
    });
  }
});

/* ══════════════════════════════════════════════════
   SCROLL REVEAL
══════════════════════════════════════════════════ */
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) entry.target.classList.add('visible');
  });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal, .stagger').forEach(el => observer.observe(el));

/* ══════════════════════════════════════════════════
   COUNTER ANIMATION
══════════════════════════════════════════════════ */
function animateCounter(el, prefix, target, midSuffix, trailSuffix) {
  const duration = 1800, start = performance.now();
  function update(time) {
    const p    = Math.min((time - start) / duration, 1);
    const ease = 1 - Math.pow(1 - p, 3);
    const val  = Math.round(target * ease);
    el.textContent = prefix + val + midSuffix + trailSuffix;
    if (p < 1) requestAnimationFrame(update);
  }
  requestAnimationFrame(update);
}
const counterObs = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    entry.target.querySelectorAll('.achievement-num').forEach(num => {
      const text  = num.textContent.trim();
      const match = text.match(/^(\$?)(\d+(?:\.\d+)?)([A-Za-z,]*)(\+?)$/);
      if (!match) return;
      animateCounter(num, match[1], parseFloat(match[2]), match[3], match[4]);
    });
    counterObs.unobserve(entry.target);
  });
}, { threshold: 0.4 });
document.querySelectorAll('.achievements-grid').forEach(el => counterObs.observe(el));
</script>

<script>
/* ══════════════════════════════════════════════════
   ANALYST BADGE CAROUSEL
══════════════════════════════════════════════════ */
(function () {
  const stage   = document.getElementById('carouselStage');
  const dotsEl  = document.getElementById('carouselDots');
  const ctaEl   = document.getElementById('carouselCta');
  const cards   = Array.from(stage.querySelectorAll('.c-card'));
  const total   = cards.length;
  let active    = 0;
  let autoTimer = null;

  const ctaData = [
    { label: 'Download GMQ 2026 Report',              href: '/campaigns/zycus-recognized-as-a-leader-in-the-2026-gartner-magic-quadrant-for-source-to-pay-suites' },
    { label: 'Download IDC MarketScape Report',       href: '/campaigns/zycus-named-a-leader-in-the-idc-marketscape-worldwide-ai-enabled-procure-to-pay-2025-vendor-assessment-applications' },
    { label: 'Download Gartner Peer Insights Review', href: '/campaigns/zycus-named-customers-choice-in-2025-gartner-peer-insights' },
    { label: 'Download Forrester Wave™ Report',       href: '/campaigns/zycus-recognized-as-a-leader-by-forrester-supplier-value-management-platforms' },
  ];

  cards.forEach((_, i) => {
    const btn = document.createElement('button');
    btn.className = 'c-dot' + (i === 0 ? ' active' : '');
    btn.setAttribute('aria-label', 'Go to slide ' + (i + 1));
    btn.addEventListener('click', () => goTo(i));
    dotsEl.appendChild(btn);
  });

  function render() {
    const dots = dotsEl.querySelectorAll('.c-dot');
    cards.forEach((card, i) => {
      let pos = i - active;
      if (pos >  Math.floor(total / 2)) pos -= total;
      if (pos < -Math.floor(total / 2)) pos += total;
      card.removeAttribute('data-pos');
      if      (pos ===  0) card.setAttribute('data-pos', '0');
      else if (pos ===  1) card.setAttribute('data-pos', '1');
      else if (pos ===  2) card.setAttribute('data-pos', '2');
      else if (pos === -1) card.setAttribute('data-pos', '-1');
      else if (pos <= -2)  card.setAttribute('data-pos', '-2');
      else                 card.setAttribute('data-pos', '2');
      card.onclick = (pos !== 0) ? () => goTo(i) : null;
    });
    dots.forEach((d, i) => d.classList.toggle('active', i === active));
    ctaEl.textContent = ctaData[active].label;
    ctaEl.href        = ctaData[active].href;
  }

  function goTo(idx) { active = ((idx % total) + total) % total; render(); resetAuto(); }
  function next()    { goTo(active + 1); }
  function startAuto()  { autoTimer = setInterval(next, 3500); }
  function resetAuto()  { clearInterval(autoTimer); startAuto(); }

  let startX = 0;
  stage.addEventListener('pointerdown', e => { startX = e.clientX; });
  stage.addEventListener('pointerup',   e => {
    const dx = e.clientX - startX;
    if (Math.abs(dx) > 40) { dx < 0 ? goTo(active + 1) : goTo(active - 1); }
  });

  document.addEventListener('keydown', e => {
    if (e.key === 'ArrowRight') goTo(active + 1);
    if (e.key === 'ArrowLeft')  goTo(active - 1);
  });

  render();
  startAuto();
})();
</script>

<?php get_footer(); ?>