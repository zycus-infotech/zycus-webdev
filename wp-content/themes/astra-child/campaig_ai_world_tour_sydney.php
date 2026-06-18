<?php
/*
Template Name: AI World Tour-Sydney
Description: Custom page template for Sydney
*/

/* Force GF scripts on page load — form is always in DOM */
gravity_form_enqueue_scripts( 427, true );
gravity_form_enqueue_scripts( 427, true );


get_header();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>AI World Tour 2026 | Luxembourg Edition | Zycus</title>
<meta name="description" content="Join procurement leaders at Le Royal Hotels &amp; Resorts, Luxembourg on 02 June 2026 for an evening of expert perspectives, live demos, and peer discussion on Agentic AI in procurement." />
<link rel="preconnect" href="https://fonts.googleapis.com" />
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
<style>
  :root {
    --bg-deep: rgba(0, 0, 0, 0.97);
    --bg-page: #000000;
    --bg-overlay: rgba(0, 0, 0, 0.97);
    --bg-card: #16171d;
    --bg-card-hover: #1c1d25;
    --border-card: #2a2b35;
    --border-soft: rgba(255, 255, 255, 0.07);
    --accent-orange: #FFBF3F;
    --accent-orange-hover: #f0ad2a;
    --accent-orange-dim: rgba(232, 168, 76, 0.15);
    --accent-warm: rgba(200, 110, 20, 0.6);
    --text-primary: #ffffff;
    --text-secondary: #c9cad3;
    --text-muted: #8a8b95;
    --text-faint: #5c5d67;
    --timeline-line: #ffedda21;
    --max-width: 1200px;
  }

  *, *::before, *::after {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  html { scroll-behavior: smooth; }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    background: var(--bg-page);
    color: var(--text-primary);
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
  }
  h1, h2, h3 {
    font-family: "Helvetica Neue" !important;
    font-weight: 600;
}

  img { max-width: 100%; height: auto; display: block; }
  a { color: inherit; text-decoration: none; }
  ul { list-style: none; }

  .container {
    max-width: var(--max-width);
    margin: 0 auto;
    padding: 0 24px;
  }

  /* ───── HEADER / NAV ───── */
  .site-header {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(13, 14, 18, 0.85);
    backdrop-filter: blur(12px);
    border-bottom: 1px solid var(--border-soft);
  }

  .header-inner {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 24px;
    max-width: var(--max-width);
    margin: 0 auto;
  }

  .header-logo img {
    height: 32px;
    width: auto;
  }

  .edition-tag {
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.15em;
    text-transform: uppercase;
    color: var(--accent-orange);
  }

  .main-nav ul {
    display: flex;
    gap: 28px;
  }

  .main-nav a {
    font-size: 14px;
    font-weight: 500;
    color: var(--text-secondary);
    transition: color 0.2s;
  }

  .main-nav a:hover { color: var(--accent-orange); }

  .nav-toggle {
    display: none;
    background: none;
    border: none;
    color: var(--text-primary);
    font-size: 24px;
    cursor: pointer;
  }

  /* ───── HERO ───── */
  .hero {
    position: relative;
    padding: 80px 0 60px;
    text-align: center;
    overflow: hidden;
    isolation: isolate;
  }

  /* Background video — fills entire hero, behind content */
  .hero-video-wrap {
    position: absolute;
    inset: 0;
    z-index: -2;
    overflow: hidden;
  }

  .hero-video-wrap video {
    position: absolute;
    top: 50%;
    left: 50%;
    min-width: 100%;
    min-height: 100%;
    width: auto;
    height: auto;
    transform: translate(-50%, -50%);
    object-fit: cover;
  }

  /* Dark overlay on top of the video (97% black to match #000000F7) */
  .hero-video-overlay {
    position: absolute;
    inset: 0;
    z-index: -1;
    background: rgba(0, 0, 0, 0.78);
    background: linear-gradient(
      to bottom,
      rgba(0, 0, 0, 0.72) 0%,
      rgba(0, 0, 0, 0.82) 60%,
      rgba(0, 0, 0, 0.97) 100%
    );
    pointer-events: none;
  }

  .hero::before {
    content: '';
    position: absolute;
    top: -10%;
    left: 50%;
    transform: translateX(-50%);
    width: 80%;
    height: 600px;
    background: radial-gradient(ellipse, rgba(200, 90, 10, 0.18) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
  }

  .hero > .container { position: relative; z-index: 1; }

  .hero-eyebrow {
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--accent-orange);
    margin-bottom: 20px;
  }

  .hero h1 {
    font-size: clamp(32px, 5vw, 56px);
    font-weight: 700;
    line-height: 1.1;
    letter-spacing: -0.02em;
    margin-bottom: 24px;
    max-width: 900px;
    margin-left: auto;
    margin-right: auto;
    color: white;
  }
  

  .hero-subtitle {
    font-size: 17px;
    color: var(--text-secondary);
    max-width: 720px;
    margin: 0 auto 36px;
  }

  .hero-meta {
    display: flex;
    justify-content: center;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px 28px;
    margin-bottom: 40px;
    font-size: 15px;
    color: var(--text-secondary);
  }
.elementor-kit-24369 h2 {
    text-transform: inherit;
}
  .hero-meta span {
    display: inline-flex;
    align-items: center;
    gap: 8px;
  }
  #new_zycus_header,
div#new_zycus_header,
.ekit-template-content-footer { display: none !important; }

  .hero-meta svg {
    width: 18px;
    height: 18px;
    stroke: var(--accent-orange);
    fill: none;
  }

  .cohost {
    font-size: 14px;
    color: var(--text-muted);
    margin-bottom: 24px;
  }

  .cohost strong {
    color: var(--text-primary);
    font-weight: 600;
  }

  /* ───── BUTTONS ───── */
  .btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 14px 32px;
    border-radius: 50px;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 0.01em;
    cursor: pointer;
    transition: all 0.2s ease;
    border: 2px solid transparent;
  }

  .btn-primary {
    background: var(--accent-orange);
    color: #0a0a0a;
    border-color: var(--accent-orange);
  }

  .btn-primary:hover {
    background: var(--accent-orange-hover);
    border-color: var(--accent-orange-hover);
    transform: translateY(-1px);
  }

  .btn-outline {
    background: transparent;
    color: var(--accent-orange);
    border-color: var(--accent-orange);
  }

  .btn-outline:hover {
    background: var(--accent-orange);
    color: #0a0a0a;
  }

  /* ───── SECTION BASE ───── */
  section {
    padding: 80px 0;
    scroll-margin-top: 80px;
    background: #080808;
  }

  .section-header {
    text-align: center;
    margin-bottom: 48px;
  }

  .section-label {
    display: inline-block;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.2em;
    text-transform: uppercase;
    color: var(--accent-orange);
    margin-bottom: 12px;
  }

  .section-header h2 {
    font-size: clamp(28px, 3.5vw, 40px);
    font-weight: 700;
    line-height: 1.2;
    letter-spacing: -0.02em;
    margin-bottom: 12px;
    color: #ffffff;
  }

  .section-header p {
    color: var(--text-secondary);
    font-size: 16px;
    max-width: 640px;
    margin: 0 auto;
  }

  /* ───── REGISTER FORM (HERO + BOTTOM) ───── */
  .register-card {
    background: #16171d2e;
    border: 1px solid var(--border-soft);
    border-radius: 16px;
    padding: 32px;
    max-width: 480px;
    margin: 0 auto;
  }

  .register-card label {
    display: none;
 
  }

  .register-card input[type="email"],
  .register-card input[type="text"] {
    width: 100%;
    padding: 14px 16px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid var(--border-card);
    border-radius: 8px;
    color: var(--text-primary);
    font-size: 15px;
    font-family: inherit;
    margin-bottom: 16px;
    transition: border-color 0.2s;
  }

  .register-card input[type="email"]:focus,
  .register-card input[type="text"]:focus {
    outline: none;
    border-color: var(--accent-orange);
  }

  .register-card .btn {
    width: 100%;
    justify-content: center;
  }

  .register-card .form-note {
    text-align: center;
    font-size: 13px;
    color: var(--text-muted);
    margin-top: 12px;
  }

  .visually-hidden {
    position: absolute;
    width: 1px;
    height: 1px;
    padding: 0;
    margin: -1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    border: 0;
  }

  /* ───── OVERVIEW ───── */
  .overview {
    background: var(--bg-deep);
  }

  .overview-text {
    text-align: center;
    font-size: 17px;
    color: var(--text-secondary);
    max-width: 720px;
    margin: 0 auto 16px;
  }

  .overview-meta {
    text-align: center;
    color: var(--accent-orange);
    font-weight: 600;
    font-size: 15px;
  }

  /* ───── AGENDA / TIMELINE ───── */
  .timeline {
    position: relative;
    padding-left: 44px;
    max-width: 820px;
    margin: 0 auto;
  }

  .timeline::before {
    content: '';
    position: absolute;
    left: 11px;
    top: 20px;
    bottom: 12px;
    width: 1.5px;
    background: var(--timeline-line);
    z-index: 0;
  }

  .timeline-item {
    position: relative;
    margin-bottom: 20px;
  }

  .timeline-dot {
    position: absolute;
    left: -44px;
    top: 24px;
    width: 18px;
    height: 18px;
    border-radius: 50%;
    border: 2px solid var(--accent-orange);
    background: transparent;
    z-index: 2;
    transition: all 0.3s ease;
  }

  .timeline-item:hover .timeline-dot {
    background: var(--accent-orange);
    box-shadow: 0 0 12px rgba(232, 168, 76, 0.4);
  }

  .agenda-card {
    background: var(--bg-card);
    border: 1px solid var(--border-card);
    border-radius: 10px;
    padding: 16px 20px;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }

  .agenda-card:hover {
    background: var(--bg-card-hover);
    border-color: rgba(212, 148, 58, 0.3);
    transform: translateX(4px);
  }

  .time-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    color: var(--accent-orange);
    font-size: 14px;
    font-weight: 500;
    margin-bottom: 8px;
  }

  .time-badge svg {
    width: 15px;
    height: 15px;
    stroke: var(--accent-orange);
    fill: none;
  }

  .agenda-card h3 {
    font-size: 17px;
    font-weight: 600;
    color: var(--text-primary);
    line-height: 1.4;
    margin-bottom: 8px;
  }

  .agenda-card p {
    color: var(--text-secondary);
    font-size: 15px;
    line-height: 1.6;
  }

  /* ───── SPEAKERS ───── */
  .speakers {
    background: var(--bg-deep);
  }

  .speakers-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 24px;
  }

  .speaker-card {
    background: var(--bg-card);
    border: 1px solid var(--border-card);
    border-radius: 14px;
    padding: 24px;
    text-align: center;
    transition: all 0.3s ease;
  }

  .speaker-card:hover {
    background: var(--bg-card-hover);
    border-color: rgba(212, 148, 58, 0.3);
    transform: translateY(-4px);
  }

  .speaker-photo {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    margin: 0 auto 16px;
    overflow: hidden;
    border: 2px solid var(--accent-orange-dim);
  }

  .speaker-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .speaker-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 6px;
    color: #ffffff;
  }

  .speaker-role {
    font-size: 13px;
    color: var(--text-secondary);
    margin-bottom: 4px;
    line-height: 1.4;
  }

  .speaker-org {
    font-size: 13px;
    color: var(--accent-orange);
    font-weight: 600;
    margin-bottom: 14px;
  }

  .speaker-social a {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.06);
    transition: background 0.2s;
  }

  .speaker-social a:hover {
    background: var(--accent-orange);
  }

  .speaker-social svg {
    width: 14px;
    height: 14px;
    fill: var(--text-secondary);
    transition: fill 0.2s;
  }

  .speaker-social a:hover svg {
    fill: #0a0a0a;
  }

  /* ───── READINESS ASSESSMENT ───── */
  .readiness-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 80px;
    align-items: center;
  }

  .readiness-left {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .readiness-left h2 {
    font-size: clamp(28px, 3.5vw, 40px);
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.02em;
  }

  .readiness-left p {
    font-size: 15px;
    line-height: 1.75;
    color: var(--text-secondary);
    max-width: 480px;
  }

  .readiness-card {
    background: var(--bg-card);
    border: 1px solid var(--border-soft);
    border-radius: 16px;
    padding: 44px 40px;
    text-align: center;
  }

  .icon-wrap {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    background: rgba(180, 100, 10, 0.25);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 24px;
  }

  .icon-wrap svg {
    width: 36px;
    height: 36px;
    stroke: var(--accent-orange);
    fill: none;
  }

  .readiness-card h3 {
    font-size: 22px;
    font-weight: 800;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
  }

  .readiness-subtitle {
    font-size: 13px;
    color: rgba(255, 255, 255, 0.4);
    margin-bottom: 32px;
  }

  .steps {
    display: flex;
    flex-direction: column;
    gap: 18px;
    text-align: left;
  }

  .step {
    display: flex;
    align-items: center;
    gap: 16px;
  }

  .step-num {
    flex-shrink: 0;
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: rgba(180, 100, 10, 0.3);
    border: 1.5px solid rgba(255, 191, 63, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    color: var(--accent-orange);
  }

  .step-text {
    font-size: 14px;
    color: rgba(255, 255, 255, 0.75);
    line-height: 1.5;
    font-weight: 500;
  }

  /* ───── DIAGNOSTIC GRID ───── */
  .diagnostic-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 24px;
  }

  .diagnostic-card {
    background: var(--bg-card);
    border: 1px solid var(--border-card);
    border-radius: 14px;
    padding: 28px 24px;
    text-align: center;
    transition: all 0.3s ease;
  }

  .diagnostic-card:hover {
    border-color: rgba(212, 148, 58, 0.3);
    transform: translateY(-4px);
  }

  .diagnostic-card img {
    width: 80px;
    height: 80px;
    margin: 0 auto 16px;
    object-fit: contain;
  }

  .diagnostic-card h3 {
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 8px;
  }

  .diagnostic-card p {
    font-size: 14px;
    color: var(--text-secondary);
    line-height: 1.5;
  }

  /* ───── PERKS PILLS BANNER ───── */
  .perks-banner {
    position: relative;
    max-width: 900px;
    margin: 0 auto;
    border: 1.5px solid var(--accent-warm);
    border-radius: 18px;
    padding: 36px 40px;
    overflow: hidden;
    background: #12100e;
  }

  .perks-banner::before {
    content: '';
    position: absolute;
    top: -20%;
    right: -10%;
    width: 55%;
    height: 140%;
    background: radial-gradient(ellipse, rgba(200, 90, 10, 0.22) 0%, transparent 70%);
    pointer-events: none;
    z-index: 0;
  }

  .perks-banner > * { position: relative; z-index: 1; }

  .perks-title {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 20px;
    font-weight: 700;
    margin-bottom: 24px;
  }

  .pills {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin-bottom: 24px;
  }

  .pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    border: 1.5px solid var(--accent-warm);
    border-radius: 50px;
    padding: 10px 18px;
    color: var(--accent-orange);
    font-size: 13.5px;
    font-weight: 600;
    white-space: nowrap;
  }

  .pill svg {
    width: 16px;
    height: 16px;
    stroke: var(--accent-orange);
    fill: none;
  }

  .perks-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    font-size: 13px;
    font-weight: 600;
    color: var(--accent-orange);
  }

  .dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--accent-orange);
  }

  /* ───── REFER ───── */
  .refer {
    background: var(--bg-deep);
  }

  .refer-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
  }

  .refer-left h2 {
    font-size: clamp(28px, 3.5vw, 40px);
    font-weight: 700;
    margin-bottom: 16px;
    line-height: 1.2;
  }

  .refer-left p {
    color: var(--text-secondary);
    margin-bottom: 24px;
  }

  .refer-benefits {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-top: 24px;
  }

  .refer-benefit {
    display: flex;
    align-items: center;
    gap: 12px;
  }

  .refer-benefit img {
    width: 48px;
    height: 48px;
    flex-shrink: 0;
  }

  .refer-benefit h4 {
    font-size: 15px;
    font-weight: 700;
    margin-bottom: 2px;
  }

  .refer-benefit p {
    font-size: 13px;
    color: var(--text-muted);
    margin: 0;
  }

  /* ───── OTHER EVENTS ───── */
  .events-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
  }

  .event-card {
    background: var(--bg-card);
    border: 1px solid var(--border-card);
    border-radius: 12px;
    padding: 24px;
    transition: all 0.3s ease;
  }

  .event-card:hover {
    border-color: rgba(212, 148, 58, 0.3);
    transform: translateY(-2px);
  }

  .event-card h3 {
    font-size: 18px;
    font-weight: 700;
    margin-bottom: 12px;
  }

  .event-card ul {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .event-card li {
    font-size: 14px;
    color: var(--text-secondary);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .event-card li::before {
    content: '';
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--accent-orange);
    flex-shrink: 0;
  }

  /* ───── FOOTER ───── */
  .site-footer {
    background: #07080b;
    border-top: 1px solid var(--border-soft);
    padding: 32px 0;
    text-align: center;
    font-size: 14px;
    color: var(--text-muted);
  }

  .site-footer a {
    color: var(--accent-orange);
  }

  .site-footer a:hover { text-decoration: underline; }

  /* ───── RESPONSIVE ───── */
  @media (max-width: 900px) {
    .readiness-grid,
    .refer-grid {
      grid-template-columns: 1fr;
      gap: 48px;
    }

    .nav-toggle { display: block; }

    .main-nav {
      display: none;
      position: absolute;
      top: 100%;
      left: 0;
      right: 0;
      background: var(--bg-page);
      border-bottom: 1px solid var(--border-soft);
      padding: 16px 24px;
    }

    .main-nav.is-open { display: block; }

    .main-nav ul {
      flex-direction: column;
      gap: 16px;
    }
  }

  @media (max-width: 600px) {
    section { padding: 60px 0; }
    .hero { padding: 60px 0 40px; }
    .timeline { padding-left: 36px; }
    .timeline::before { left: 9px; }
    .timeline-dot { left: -36px; width: 16px; height: 16px; top: 22px; }
    .agenda-card { padding: 14px 16px; }
    .readiness-card { padding: 32px 24px; }
    .perks-banner { padding: 28px 24px; }
    .refer-benefits { grid-template-columns: 1fr; }
    .edition-tag { display: none; }
  }
</style>
</head>
<body>

<!-- ═══════════ HEADER ═══════════ -->
<header class="site-header">
  <div class="header-inner">
    <a href="#" class="header-logo">
      <img src="https://www.zycus.com/wp-content/uploads/2025/11/ZYCUS-logo-white.png" alt="Zycus" />
    </a>
    <span class="edition-tag">AI World Tour 2026 · Luxembourg</span>
    <button class="nav-toggle" aria-label="Toggle menu" aria-expanded="false">☰</button>
    <nav class="main-nav" aria-label="Primary">
      <ul>
        <li><a href="#overview">Overview</a></li>
        <li><a href="#agenda">Agenda</a></li>
        <li><a href="#speakers">Speakers</a></li>
        <li><a href="#refer">Refer a Colleague</a></li>
        <li><a href="#register">Register</a></li>
      </ul>
    </nav>
  </div>
</header>

<!-- ═══════════ HERO ═══════════ -->
<section class="hero" id="register">
  <!-- Background video (Luxembourg city centre drone shot) -->
  <div class="hero-video-wrap" aria-hidden="true">
    <video
      autoplay
      muted
      loop
      playsinline
      preload="auto"
      poster=""
    >
      <source
        src="https://media.zycus.com/wp-content/uploads/2026/03/24090648/drone-shot-of-luxembourg-city-centre-municipal-bui-2025-12-17-16-28-49-utc.mov"
        type="video/quicktime"
      />
      <source
        src="https://media.zycus.com/wp-content/uploads/2026/03/24090648/drone-shot-of-luxembourg-city-centre-municipal-bui-2025-12-17-16-28-49-utc.mov"
        type="video/mp4"
      />
    </video>
  </div>
  <div class="hero-video-overlay" aria-hidden="true"></div>

  <div class="container">
    <div class="hero-eyebrow">AI World Tour 2026 — Luxembourg Edition</div>
    <h1>Agentic AI in Procurement: From Insight to Action</h1>
    <p class="hero-subtitle">
      Join procurement leaders for an evening of expert perspectives, live demonstrations,
      and peer discussion on how AI is reshaping the function.
    </p>

    <p class="cohost">Co-hosted by <strong>Zycus</strong> and <strong>EY</strong></p>

    <div class="hero-meta">
      <span>
        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
          <circle cx="12" cy="10" r="3"></circle>
        </svg>
        Le Royal Hotels &amp; Resorts
      </span>
      <span>
        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
        </svg>
        02 June 2026
      </span>
      <span>
        <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        16:00 – 20:00 CEST
      </span>
    </div>

    <!-- Registration form -->
    <form class="register-card" id="gform_366" action="https://www.zycus.com/wp-admin/post.php?post=261120&amp;action=elementor" enctype="multipart/form-data" method="post" novalidate>
      <label class="visually-hidden" for="input_366_27">LinkedIn</label>
      <input id="input_366_27" autocomplete="new-password" name="input_27" type="text" value="" tabindex="-1" aria-hidden="true" style="display:none" />

      <label for="input_366_16">Business Email <span aria-hidden="true">*</span></label>
      <input id="input_366_16" name="input_16" type="email" placeholder="Enter your business email" required aria-required="true" />

      <input id="input_366_21" name="input_21" type="hidden" value="zycus-website-procurement_ai_world_tour_2026_luxembourg-campaign-frm" />
      <input id="input_366_22" name="input_22" type="hidden" value="https://www.zycus.com/campaigns/luxembourg-procurement-ai-world-tour-thank-you" />
      <input id="input_366_26" name="input_26" type="hidden" value="https://www.zycus.com/wp-admin/post.php?post=261120&amp;action=elementor" />
      <input name="gform_submission_method" type="hidden" value="postback" />
      <input name="is_submit_366" type="hidden" value="1" />
      <input name="gform_submit" type="hidden" value="366" />

      <button type="submit" class="btn btn-primary" id="gform_submit_button_366">Reserve Your Seat</button>
      <p class="form-note">Seats are limited — RSVP required</p>
    </form>
  </div>
</section>

<!-- ═══════════ OVERVIEW ═══════════ -->
<section class="overview" id="overview">
  <div class="container">
    <div class="section-header">
      <span class="section-label">The Evening</span>
      <h2>Where AI in Procurement Comes to Life</h2>
    </div>
    <p class="overview-text">
      The data is the foundation. The evening is where it becomes a conversation
      with peers who run procurement at scale.
    </p>
    <p class="overview-meta">02 June 2026 · Le Royal Hotels &amp; Resorts</p>
  </div>
</section>

<!-- ═══════════ AGENDA ═══════════ -->
<section class="agenda" id="agenda">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Agenda</span>
      <h2>An Evening Designed for Procurement Leaders</h2>
      <p>Curated sessions, peer-led roundtables, and a networking dinner.</p>
    </div>

    <div class="timeline">
      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            16:00 – 16:30
          </div>
          <h3>Registration &amp; Welcome Drinks</h3>
          <p>Arrive, check in, and enjoy a welcome drink as you connect with fellow attendees.</p>
        </div>
      </article>

      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            16:30 – 16:45
          </div>
          <h3>Thought Leader Keynote: Global Survey</h3>
          <p>Insights from a procurement thought leader, highlighting key trends and strategic priorities across the Benelux region.</p>
        </div>
      </article>

      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            16:45 – 17:00
          </div>
          <h3>Zycus Keynote: Agentic AI in Procurement</h3>
          <p>Discover how Agentic AI is transforming procurement with autonomous decision-making, intelligent negotiation, and end-to-end process automation.</p>
        </div>
      </article>

      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            17:00 – 17:15
          </div>
          <h3>Solution Spotlight: Meet Merlin AI</h3>
          <p>A hands-on look at Merlin AI — Zycus's intelligent procurement platform powering autonomous workflows and smarter sourcing decisions.</p>
        </div>
      </article>

      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            17:15 – 17:25
          </div>
          <h3>Refreshment Break</h3>
          <p>A short pause to network and refresh before the roundtable workshop begins.</p>
        </div>
      </article>

      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            17:25 – 18:00
          </div>
          <h3>Roundtable Workshop</h3>
          <p>Interactive, peer-led discussions on the biggest challenges and opportunities in procurement.</p>
        </div>
      </article>

      <article class="timeline-item">
        <span class="timeline-dot"></span>
        <div class="agenda-card">
          <div class="time-badge">
            <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
            18:00 – 20:00
          </div>
          <h3>Networking Dinner &amp; Drinks</h3>
          <p>An evening of fine dining, drinks, and meaningful connections at Le Royal Hotels &amp; Resorts.</p>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ═══════════ SPEAKERS ═══════════ -->
<section class="speakers" id="speakers">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Speakers</span>
      <h2>Meet Your Speakers</h2>
      <p>Industry leaders shaping the future of AI in procurement.</p>
    </div>

    <div class="speakers-grid">
      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/John-1.png" alt="John Woodcock" />
        </div>
        <h3>John Woodcock</h3>
        <p class="speaker-role">Vice President, EMEA</p>
        <p class="speaker-org">Zycus</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/john-woodcock216/" aria-label="John Woodcock on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>

      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/Raoul.png" alt="Raoul Groening" />
        </div>
        <h3>Raoul Groening</h3>
        <p class="speaker-role">Lecturer in Procurement</p>
        <p class="speaker-org">Kalaidos University</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/groening/" aria-label="Raoul Groening on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>

      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/Caroline.png" alt="Caroline Lacocque" />
        </div>
        <h3>Caroline Lacocque</h3>
        <p class="speaker-role">Regional Vice President, EMEA</p>
        <p class="speaker-org">Zycus</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/caroline-lacocque/" aria-label="Caroline Lacocque on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>

      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/Marco.png" alt="Marco Liebig" />
        </div>
        <h3>Marco Liebig</h3>
        <p class="speaker-role">Manager Procurement</p>
        <p class="speaker-org">Cargolux Airlines</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/marco-liebig-78ab74167/" aria-label="Marco Liebig on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>

      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/Tritz.png" alt="Matthieu Tritz" />
        </div>
        <h3>Matthieu Tritz</h3>
        <p class="speaker-role">Director Procurement and Administration</p>
        <p class="speaker-org">Cargolux Airlines</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/matthieu-tritz-28848460/" aria-label="Matthieu Tritz on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>

      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/Varun.png" alt="Varun Kukreja" />
        </div>
        <h3>Varun Kukreja</h3>
        <p class="speaker-role">Associate Director, Solutions Engineering</p>
        <p class="speaker-org">Zycus</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/kukrejavarun/" aria-label="Varun Kukreja on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>

      <article class="speaker-card">
        <div class="speaker-photo">
          <img src="https://www.zycus.com/wp-content/uploads/2026/04/Davide.png" alt="Davide Lombardi" />
        </div>
        <h3>Davide Lombardi</h3>
        <p class="speaker-role">Procurement Lead</p>
        <p class="speaker-org">Ernst &amp; Young</p>
        <div class="speaker-social">
          <a href="https://www.linkedin.com/in/davidelombardi1993/" aria-label="Davide Lombardi on LinkedIn" target="_blank" rel="noopener">
            <svg viewBox="0 0 24 24"><path d="M19 0h-14c-2.76 0-5 2.24-5 5v14c0 2.76 2.24 5 5 5h14c2.76 0 5-2.24 5-5v-14c0-2.76-2.24-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.27c-.97 0-1.75-.79-1.75-1.76s.78-1.76 1.75-1.76 1.75.79 1.75 1.76-.78 1.76-1.75 1.76zm13.5 12.27h-3v-5.6c0-1.34-.03-3.07-1.87-3.07-1.87 0-2.16 1.46-2.16 2.97v5.7h-3v-11h2.88v1.5h.04c.4-.76 1.38-1.56 2.84-1.56 3.04 0 3.6 2 3.6 4.59v6.47z"/></svg>
          </a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ═══════════ READINESS ASSESSMENT ═══════════ -->
<section class="readiness">
  <div class="container">
    <div class="readiness-grid">
      <div class="readiness-left">
        <span class="section-label">Know Before You Arrive</span>
        <h2>Where Does Your Organisation Actually Stand?</h2>
        <p>
          Most procurement leaders know AI is moving fast. Few know exactly where their
          organisation sits on the maturity curve. Take our 5-minute Agentic AI Readiness
          Assessment — built on the Hackett Index framework — and walk into the room
          already knowing your score.
        </p>
        <a href="/resources/tool/agentic-ai-procurement-readiness-assessment" class="btn btn-outline">
          Take the Free Self-Assessment
        </a>
      </div>

      <div class="readiness-card">
        <div class="icon-wrap">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"></circle>
            <circle cx="12" cy="12" r="6"></circle>
            <circle cx="12" cy="12" r="2"></circle>
          </svg>
        </div>
        <h3>Agentic AI Readiness Check</h3>
        <p class="readiness-subtitle">5 minutes · Free · Hackett Index Framework</p>

        <div class="steps">
          <div class="step">
            <span class="step-num">1</span>
            <span class="step-text">Answer questions mapped to the Hackett framework</span>
          </div>
          <div class="step">
            <span class="step-num">2</span>
            <span class="step-text">Get your maturity score across key AI dimensions</span>
          </div>
          <div class="step">
            <span class="step-num">3</span>
            <span class="step-text">Walk in knowing your position in the room</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ DIAGNOSTIC GRID ═══════════ -->
<section class="diagnostic" style="background: var(--bg-deep);">
  <div class="container">
    <div class="section-header">
      <span class="section-label">What You'll Get</span>
      <h2>How You'll Know Where You Stand</h2>
    </div>

    <div class="diagnostic-grid">
      <article class="diagnostic-card">
        <img src="https://www.zycus.com/wp-content/uploads/2026/02/Learn.webp" alt="" />
        <h3>The Adoption Index</h3>
        <p>The first real benchmark of Agentic AI maturity in procurement.</p>
      </article>

      <article class="diagnostic-card">
        <img src="https://www.zycus.com/wp-content/uploads/2026/02/share.webp" alt="" />
        <h3>Your Diagnostic</h3>
        <p>A clear, objective view of where your organisation stands today.</p>
      </article>

      <article class="diagnostic-card">
        <img src="https://www.zycus.com/wp-content/uploads/2026/02/Network.webp" alt="" />
        <h3>Your Position vs. Peers</h3>
        <p>Understand how you compare to other procurement leaders.</p>
      </article>

      <article class="diagnostic-card">
        <img src="https://www.zycus.com/wp-content/uploads/2026/03/growth_icon.png" alt="" />
        <h3>Your Path Forward</h3>
        <p>A focused view of what it takes to become Agentic-first.</p>
      </article>
    </div>
  </div>
</section>

<!-- ═══════════ PERKS BANNER ═══════════ -->
<section class="perks-section">
  <div class="container">
    <div class="perks-banner">
      <div class="perks-title">
        <span aria-hidden="true">⭐</span>
        <span>A Great Evening — On Us</span>
      </div>

      <div class="pills">
        <span class="pill">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M5 12l4-4M5 12l4 4"></path></svg>
          Bolt Coupons
        </span>
        <span class="pill">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v6m0 0a4 4 0 0 0 4 4h2v8H6v-8h2a4 4 0 0 0 4-4z"></path></svg>
          Cocktails &amp; Bites
        </span>
        <span class="pill">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
          Le Royal Hotels &amp; Resorts
        </span>
        <span class="pill">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg>
          Hackett Report
        </span>
        <span class="pill">
          <svg viewBox="0 0 24 24" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2l2.4 7.4H22l-6.2 4.5 2.4 7.4L12 16.8l-6.2 4.5 2.4-7.4L2 9.4h7.6z"></path></svg>
          Expert Insights
        </span>
      </div>

      <div class="perks-footer">
        <span class="dot"></span>
        <span>Limited seats · Invite-only</span>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════ REFER A COLLEAGUE ═══════════ -->
<section class="refer" id="refer">
  <div class="container">
    <div class="refer-grid">
      <div class="refer-left">
        <span class="section-label">Refer a Colleague</span>
        <h2>Know Someone in Procurement Who Should Attend?</h2>
        <p>Share this exclusive event with colleagues who would benefit from AI procurement insights and networking.</p>

        <div class="refer-benefits">
          <div class="refer-benefit">
            <img src="https://www.zycus.com/wp-content/uploads/2026/02/Learn.webp" alt="" />
            <div>
              <h4>Learn</h4>
              <p>AI procurement insights</p>
            </div>
          </div>
          <div class="refer-benefit">
            <img src="https://www.zycus.com/wp-content/uploads/2026/02/share.webp" alt="" />
            <div>
              <h4>Share</h4>
              <p>Peer-led discussions</p>
            </div>
          </div>
          <div class="refer-benefit">
            <img src="https://www.zycus.com/wp-content/uploads/2026/02/Network.webp" alt="" />
            <div>
              <h4>Network</h4>
              <p>Connect with leaders</p>
            </div>
          </div>
          <div class="refer-benefit">
            <img src="https://www.zycus.com/wp-content/uploads/2026/02/Unwind.webp" alt="" />
            <div>
              <h4>Unwind</h4>
              <p>Dinner &amp; cocktails</p>
            </div>
          </div>
        </div>
      </div>

      <form class="register-card" id="gform_335" action="https://www.zycus.com/wp-admin/post.php?post=261120&amp;action=elementor" enctype="multipart/form-data" method="post" novalidate>
        <label class="visually-hidden" for="input_335_27">URL</label>
        <input id="input_335_27" autocomplete="new-password" name="input_27" type="text" value="" tabindex="-1" aria-hidden="true" style="display:none" />

        <label for="input_335_16">Colleague's Business Email <span aria-hidden="true">*</span></label>
        <input id="input_335_16" name="input_16" type="email" placeholder="Their business email" required aria-required="true" />

        <input id="input_335_26" name="input_26" type="hidden" value="https://www.zycus.com/wp-admin/post.php?post=261120&amp;action=elementor" />
        <input name="gform_submission_method" type="hidden" value="postback" />
        <input name="is_submit_335" type="hidden" value="1" />
        <input name="gform_submit" type="hidden" value="335" />

        <button type="submit" class="btn btn-primary" id="gform_submit_button_335">➣ Send Invite</button>
        <p class="form-note">We'll email them a personal invitation</p>
      </form>
    </div>
  </div>
</section>

<!-- ═══════════ OTHER EVENTS ═══════════ -->
<section class="other-events">
  <div class="container">
    <div class="section-header">
      <span class="section-label">More Cities</span>
      <h2>Other AI World Tour Events</h2>
      <p>Join us across the globe</p>
    </div>

    <div class="events-grid">
      <article class="event-card">
        <h3>Munich</h3>
        <ul>
          <li>7 May 2026</li>
          <li>EY Office, Munich</li>
        </ul>
      </article>
      <article class="event-card">
        <h3>Amsterdam</h3>
        <ul>
          <li>28 May 2026</li>
          <li>Amstel Hotel</li>
        </ul>
      </article>
      <article class="event-card" style="border-color: var(--accent-orange);">
        <h3>Luxembourg</h3>
        <ul>
          <li>2 June 2026</li>
          <li>Le Royal Hotels &amp; Resorts</li>
        </ul>
      </article>
      <article class="event-card">
        <h3>London</h3>
        <ul>
          <li>4 June 2026</li>
          <li>EY Office, London</li>
        </ul>
      </article>
    </div>
  </div>
</section>

<!-- ═══════════ FINAL CTA — RESERVE YOUR SEAT (Gravity Form 427) ═══════════ -->
<section class="final-cta" id="reserve" style="background: var(--bg-deep); padding: 100px 0;">
  <div class="container">
    <div class="section-header">
      <span class="section-label">Reserve Your Seat</span>
      <h2>Don't Miss the Conversation</h2>
      <p>Limited seats. By invitation only. Secure your spot for the Luxembourg edition.</p>
    </div>

    <form class="register-card" id="gform_427" action="https://www.zycus.com/wp-admin/post.php?post=261120&amp;action=elementor" enctype="multipart/form-data" method="post" novalidate data-formid="427">
      <!-- Honeypot -->
      <label class="visually-hidden" for="input_427_27">LinkedIn</label>
      <input id="input_427_27" autocomplete="new-password" name="input_27" type="text" value="" tabindex="-1" aria-hidden="true" style="display:none" />

      <label for="input_427_16">Business Email <span aria-hidden="true">*</span></label>
      <input id="input_427_16" class="large" name="input_16" type="email" placeholder="Enter your business email" required aria-required="true" />

      <!-- Hidden tracking / routing fields -->
      <input id="input_427_18" name="input_18" type="hidden" value="" />
      <input id="input_427_20" name="input_20" type="hidden" value="" />
      <input id="input_427_19" name="input_19" type="hidden" value="" />
      <input id="input_427_21" name="input_21" type="hidden" value="zycus-website-procurement_ai_world_tour_2026_luxembourg-final_cta-frm" />
      <input id="input_427_22" name="input_22" type="hidden" value="https://www.zycus.com/campaigns/luxembourg-procurement-ai-world-tour-thank-you" />
      <input id="input_427_26" name="input_26" type="hidden" value="https://www.zycus.com/wp-admin/post.php?post=261120&amp;action=elementor" />

      <!-- Gravity Forms machinery -->
      <input name="gform_submission_method" type="hidden" value="postback" data-js="gform_submission_method_427" />
      <input id="gform_theme_427" name="gform_theme" type="hidden" value="gravity-theme" data-js="gform_theme_427" />
      <input id="gform_style_settings_427" name="gform_style_settings" type="hidden" value="[]" data-js="gform_style_settings_427" />
      <input name="is_submit_427" type="hidden" value="1" />
      <input name="gform_submit" type="hidden" value="427" />
      <input name="gform_unique_id" type="hidden" value="" />
      <input id="gform_target_page_number_427" name="gform_target_page_number_427" type="hidden" value="0" autocomplete="off" />
      <input id="gform_source_page_number_427" name="gform_source_page_number_427" type="hidden" value="1" autocomplete="off" />
      <input name="gform_field_values" type="hidden" value="" />

      <button type="submit" class="btn btn-primary" id="gform_submit_button_427">Reserve Your Seat</button>
      <p class="form-note">Seats are limited — RSVP required</p>
    </form>
  </div>
</section>

<!-- ═══════════ FOOTER ═══════════ -->
<footer class="site-footer">
  <div class="container">
    © 2026 AI World Tour. All rights reserved. ·
    <a href="https://www.zycus.com/privacy-policy">Privacy Policy</a>
  </div>
</footer>

<script>
  // Mobile nav toggle
  document.querySelector('.nav-toggle').addEventListener('click', function () {
    var nav = document.querySelector('.main-nav');
    var open = nav.classList.toggle('is-open');
    this.setAttribute('aria-expanded', open);
  });

  // Close mobile nav on link click
  document.querySelectorAll('.main-nav a').forEach(function (link) {
    link.addEventListener('click', function () {
      document.querySelector('.main-nav').classList.remove('is-open');
    });
  });
</script>

</body>
</html>