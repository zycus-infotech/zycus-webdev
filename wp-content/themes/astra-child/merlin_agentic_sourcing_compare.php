<?php
/*
Template Name: Compare Merlin Agentic Sourcing
Description: Custom page template for Merlin Agentic Sourcing comparison
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Compare Merlin Agentic Sourcing | Zycus</title>
<meta name="description" content="Merlin Agentic Sourcing (MAS) starts before the request is raised. Compare MAS against Keelvar, legacy S2P suites, legacy ERP procurement, and intake-only point solutions on the six dimensions that actually separate them.">

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
  :root {
    /* ===== ZYCUS BRAND COLORS ===== */
    --navy: #001a5e;          /* Zycus deep navy */
    --navy-deep: #001142;     /* Zycus deepest navy */
    --navy-soft: #0a2470;
    --blue: #0036B0;          /* Zycus blue */
    --blue-mid: #2461db;      /* Zycus mid blue */
    --teal: #00f3ff;          /* Updated teal */
    --teal-dark: #05a8b2;
    --teal-light: #e0fafd;
    --teal-soft: rgba(6,202,214,0.12);

    --ink: #001a5e;
    --ink-soft: #3A4A5E;
    --muted: #5B6478;
    --line: #E5E9EF;
    --line-soft: #F0F3F7;
    --bg: #FFFFFF;
    --bg-soft: #F7F9FC;
    --bg-deep: #F0F4FA;
    --good: #05a8b2;
    --partial: #C97A11;
    --weak: #B83A3A;
    --good-bg: #e0fafd;
    --partial-bg: #FFF1DC;
    --weak-bg: #FBE5E5;
  }

  * { box-sizing: border-box; margin: 0; padding: 0; }
  html { scroll-behavior: smooth; }

  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
    font-weight: 400;
    color: var(--ink);
    background: var(--bg);
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
  }

  h1, h2, h3, h4, h5 {
    font-family: 'Inter', sans-serif;
    color: var(--ink);
    line-height: 1.2;
    letter-spacing: -0.01em;
  }
  .elementor-kit-24369 h2 {
    text-transform: inherit;
  }

  .wrap { max-width: 1200px; margin: 0 auto; padding: 0 24px; }
  .wrap-narrow { max-width: 80%; margin: 0 auto; padding: 0 24px; }

  /* Eyebrow */
  .eyebrow {
    display: inline-block;
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.18em;
    text-transform: uppercase;
    color: #2575fc;
    padding: 7px 14px;
    background: #ebf2ff;
    border-radius: 9999px;
    margin-bottom: 24px;
  }

  /* CTA — pill shape */
  .cta {
    display: inline-block;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 15px;
    padding: 14px 23px;
    border-radius: 9999px;
    text-decoration: none;
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    cursor: pointer;
    border: 2px solid #ffffff;
    letter-spacing: 0.01em;
  }
  .cta-primary { background: #0036b0; color: #ffffff; }
  .cta-primary:hover {
    background: #0036b0;
    color: white;
    transform: translateY(-2px);
  }
  .cta-secondary {
    background: transparent;
    color: var(--blue);
    border: 2px solid #ffffff !important;
    padding: 12px 26px;
  }
  .cta-secondary:hover {
    background: var(--blue);
    color: white;
    transform: translateY(-2px);
  }

  /* ============================ HERO ============================ */
  .hero {
    background: linear-gradient(135deg, #0036b0 0%, #083395 100%);
    padding: 56px 0 90px;
    position: relative;
    overflow: hidden;
    color: white;
  }
  /* White grid pattern overlay */
  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,0.06) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.06) 1px, transparent 1px);
    background-size: 56px 56px;
    pointer-events: none;
  }
  /* Soft teal radial glow, top-right */
  .hero::after {
    content: '';
    position: absolute;
    top: -220px; right: -180px;
    width: 640px; height: 640px;
    background: radial-gradient(circle, rgba(6, 202, 214, 0.22) 0%, transparent 65%);
    border-radius: 50%;
    pointer-events: none;
  }

  /* ===== BREADCRUMB inside hero ===== */
  .breadcrumb {
    position: relative;
    z-index: 2;
    margin: 36px 0px;
  }
  .crumb-nav {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    font-size: 13px;
    font-weight: 500;
  }
  .crumb-link {
    color: rgba(255,255,255,0.65);
    text-decoration: none;
    transition: color 0.2s;
  }
  .crumb-link:hover { color: var(--teal); }
  .crumb-sep {
    color: var(--teal);
    font-size: 14px;
    line-height: 1;
    user-select: none;
  }
  .crumb-current {
    color: white;
    font-weight: 500;
  }

  .hero-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
    z-index: 1;
  }
  .hero .eyebrow {
    background: rgba(6, 202, 214, 0.18);
    color: #00f3ff;
  }
  .hero h1 {
    font-size: 52px;
    font-weight: 600;
    margin-bottom: 22px;
    letter-spacing: -0.025em;
    line-height: 1.15;
    color: white;
    text-transform: inherit;
  }
  .hero h1 em {
    font-style: normal;
    color: #00f3ff;
    font-weight: 600;
  }
  .hero p.lede {
    font-size: 18px;
    font-weight: 400;
    color: rgba(255,255,255,0.85);
    padding-bottom: 32px;
    max-width: 560px;
    line-height: 1.55;
  }
  .hero-ctas { display: flex; gap: 14px; flex-wrap: wrap; }
  .hero .cta-secondary {
    color: white;
    border-color: #ffffff;
  }
  .hero .cta-secondary:hover {
    background: white;
    color: var(--navy);
    border-color: white;
  }

  .hero-card {
    background: white;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 32px;
    box-shadow: 0 4px 24px rgba(0, 26, 94, 0.18);
  }
  .hero-card h3 {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 6px;
    color: var(--ink);
  }
  .hero-card p.sub {
    font-size: 14px;
    color: var(--muted);
    padding-bottom: 22px;
  }

  /* ===== GRAVITY FORM STYLING ===== */
  .hero-card .gform_wrapper { margin: 0; }
  .hero-card .gform_wrapper form { margin: 0; }
  .hero-card .gform_wrapper .gform_fields {
    display: grid;
    grid-template-columns: 1fr;
    gap: 12px;
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .hero-card .gform_wrapper .gfield { margin: 0; padding: 0; }
  .hero-card .gform_wrapper .gfield_label { display: none; }
  .hero-card .gform_wrapper .ginput_container input[type="text"],
  .hero-card .gform_wrapper .ginput_container input[type="email"],
  .hero-card .gform_wrapper .ginput_container input[type="tel"],
  .hero-card .gform_wrapper .ginput_container input[type="url"],
  .hero-card .gform_wrapper .ginput_container textarea,
  .hero-card .gform_wrapper .ginput_container select {
    width: 100%;
    padding: 12px 16px;
    border-radius: 9999px;
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    border: 1px solid #878787 !important;
    background: white;
    color: var(--ink);
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .hero-card .gform_wrapper .ginput_container textarea {
    border-radius: 18px;
    min-height: 90px;
    resize: vertical;
  }
  .hero-card .gform_wrapper .ginput_container input:focus,
  .hero-card .gform_wrapper .ginput_container textarea:focus,
  .hero-card .gform_wrapper .ginput_container select:focus {
    outline: none;
    border-color: var(--teal);
    box-shadow: 0 0 0 3px rgba(6, 202, 214, 0.15);
  }
  .hero-card .gform_wrapper .gfield_required {
    color: var(--weak);
    margin-left: 2px;
  }
  .hero-card .gform_wrapper .gform_footer {
    padding: 14px 0 0;
    margin: 0;
  }
  .hero-card .gform_wrapper .gform_button,
  .hero-card .gform_wrapper input[type="submit"] {
    width: 100%;
    padding: 13px 28px;
    border-radius: 9999px;
    background: var(--navy);
    color: white;
    border: none;
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.2s, transform 0.2s, box-shadow 0.2s;
    letter-spacing: 0.01em;
  }
  .hero-card .gform_wrapper .gform_button:hover,
  .hero-card .gform_wrapper input[type="submit"]:hover {
    background: var(--blue);
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(0, 26, 94, 0.25);
  }
  .hero-card .gform_wrapper .validation_message,
  .hero-card .gform_wrapper .gfield_validation_message,
  .hero-card .gform_wrapper .validation_error {
    color: var(--weak);
    font-size: 12px;
    margin-top: 4px;
    padding-left: 4px;
  }
  .hero-card .gform_wrapper .gform_confirmation_message {
    background: var(--teal-light);
    color: var(--ink);
    padding: 16px 20px;
    border-radius: 12px;
    border-left: 3px solid var(--teal);
    font-size: 14px;
    line-height: 1.6;
  }
  .hero-card .gform_wrapper .gform_required_legend {
    font-size: 11px;
    color: var(--muted);
    margin-bottom: 8px;
  }
  .hero-card .gform_wrapper .ginput_container_consent label,
  .hero-card .gform_wrapper .gfield--type-consent label,
  .hero-card .gform_wrapper .gfield_consent_description {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.5;
  }
  .hero-card .gform_wrapper .ginput_container_consent input[type="checkbox"] {
    margin-right: 6px;
    accent-color: var(--teal);
  }

  /* ============================ INTRO STRIP ============================ */
  .intro-strip {
    background: white;
    padding: 56px 0;
    border-bottom: 1px solid var(--line);
  }
  .intro-strip .wrap {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
    padding-left: 48px;
  }
  .intro-strip .wrap::before {
    content: '';
    position: absolute;
    left: 24px;
    top: 0;
    bottom: 0;
    width: 4px;
    background: var(--teal);
    border-radius: 2px;
  }
  .intro-strip h2 {
    color: var(--ink);
    font-size: 28px;
    font-weight: 600;
    line-height: 1.3;
  }
  .intro-strip h2 span { color: #2575fc; font-style: italic; font-weight: 600; }
  .intro-strip p {
    font-size: 16px;
    line-height: 1.65;
    color: var(--ink-soft);
    font-weight: 400;
  }

  /* ============================ SECTION DEFAULTS ============================ */
  section.s { padding: 90px 0; }
  section.s-alt { background: var(--bg-soft); }
  section.s-navy {
    background: linear-gradient(135deg, #04307b 0%, #0035af 100%);
    color: white;
    position: relative;
    overflow: hidden;
  }
  section.s-navy::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,0.05) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.05) 1px, transparent 1px);
    background-size: 56px 56px;
    pointer-events: none;
  }
  section.s-navy .wrap,
  section.s-navy .wrap-narrow {
    position: relative;
    z-index: 1;
  }
  section.s-navy .section-head h2 { color: white; }
  section.s-navy .section-head h2 em { color: var(--teal); }
  section.s-navy .section-head p { color: rgba(255,255,255,0.8); }
  section.s-navy .eyebrow {
    background: rgba(6, 202, 214, 0.18);
    color: var(--teal);
  }
  .section-head {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 56px;
  }
  .section-head h2 {
    font-size: 38px;
    font-weight: 600;
    padding-bottom: 16px;
    letter-spacing: -0.02em;
    line-height: 1.2;
  }
  .section-head h2 em {
    font-style: normal;
    color: var(--teal-dark);
  }
  .section-head p {
    font-size: 17px;
    color: var(--ink-soft);
    line-height: 1.55;
    font-weight: 400;
  }

  /* ============================ COMPARISON TABLE ============================ */
  .legend {
    display: flex;
    justify-content: center;
    gap: 24px;
    flex-wrap: wrap;
    margin-bottom: 28px;
    font-size: 13px;
    color: var(--ink-soft);
    font-weight: 500;
  }
  .legend span { display: inline-flex; align-items: center; gap: 6px; }
  .pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    font-size: 13px;
    font-weight: 700;
  }
  .pill-good { background: var(--good-bg); color: var(--good); }
  .pill-partial { background: var(--partial-bg); color: var(--partial); }
  .pill-weak { background: var(--weak-bg); color: var(--weak); }

  /* ===== TABS - scrollable on mobile ===== */
  .tabs-wrap {
    position: relative;
    margin-bottom: 32px;
    border-bottom: 1px solid var(--line);
  }
  .tabs {
    display: flex;
    justify-content: center;
    gap: 0;
    flex-wrap: wrap;
  }
  .tab {
    font-family: 'Inter', sans-serif;
    font-size: 14px;
    font-weight: 500;
    color: var(--ink-soft);
    padding: 14px 22px;
    background: transparent;
    border: none;
    border-bottom: 3px solid transparent;
    cursor: pointer;
    transition: color 0.2s, border-color 0.2s;
    margin-bottom: -1px;
    white-space: nowrap;
  }
  .tab:hover { color: #000000; background: #00f3ff; }
  .tab.active {
    color: #000000;
    border-bottom-color: var(--teal);
    font-weight: 600;
    background: #00f3ff;
  }

  .table-wrap {
    overflow-x: auto;
    border-radius: 12px;
    border: 1px solid var(--line);
    background: white;
    box-shadow: 0 4px 20px rgba(0, 26, 94, 0.06);
    -webkit-overflow-scrolling: touch;
  }
  .table-scroll-hint {
    display: none;
    text-align: center;
    font-size: 12px;
    color: var(--muted);
    margin-top: 12px;
    font-style: italic;
  }
  table.compare {
    width: 100%;
    border-collapse: collapse;
    min-width: 1080px;
    font-size: 14px;
  }
  table.compare th,
  table.compare td {
    padding: 16px 14px;
    text-align: left;
    vertical-align: top;
    border-bottom: 1px solid var(--line-soft);
  }
  table.compare thead th {
    background: var(--bg-deep);
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 13px;
    color: var(--ink);
    line-height: 1.4;
    border-bottom: 2px solid var(--navy);
    vertical-align: middle;
    text-align: center;
  }
  table.compare thead th.dim-col {
    text-align: left;
    background: var(--bg-deep);
    padding-left: 20px;
  }
  table.compare thead th .col-title {
    display: block;
    font-size: 13px;
    font-weight: 700;
    color: var(--ink);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    padding-bottom: 4px;
  }
  table.compare thead th .col-sub {
    display: block;
    font-size: 12px;
    color: var(--muted);
    font-weight: 400;
    text-transform: none;
    letter-spacing: 0;
  }
  table.compare thead th.merlin-col {
    background: var(--navy);
    color: white;
    position: relative;
  }
  table.compare thead th.merlin-col .col-title { color: white; }
  table.compare thead th.merlin-col .col-sub { color: rgba(255,255,255,0.75); }
  table.compare thead th.merlin-col::after {
    content: '';
    position: absolute;
    bottom: -2px;
    left: 0; right: 0;
    height: 2px;
    background: var(--teal);
  }
  table.compare tbody td.dim-cell {
    background: var(--bg-soft);
    font-weight: 600;
    color: var(--ink);
    width: 18%;
    padding-left: 20px;
    border-right: 1px solid var(--line);
  }
  table.compare tbody td.merlin-cell {
    background: rgba(6, 202, 214, 0.05);
    font-weight: 500;
    color: var(--ink);
    border-left: 2px solid var(--teal);
  }
  table.compare tbody td {
    color: var(--ink-soft);
    line-height: 1.5;
    font-weight: 400;
  }
  table.compare tbody tr:hover td:not(.dim-cell) {
    background: var(--bg-soft);
    transition: background 0.15s;
  }
  table.compare tbody tr:hover td.merlin-cell {
    background: rgba(6, 202, 214, 0.1);
  }
  table.compare .row-hidden { display: none; }

  /* ============================ FOUR COMPARISONS — CAROUSEL ============================ */
  .compare-carousel {
    position: relative;
    padding: 0 0 12px;
  }
  .compare-track {
    display: grid;
    grid-auto-flow: column;
    grid-auto-columns: calc(50% - 12px);
    gap: 24px;
    overflow-x: auto;
    scroll-snap-type: x mandatory;
    scroll-behavior: smooth;
    padding: 6px 4px 28px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: none;
  }
  .compare-track::-webkit-scrollbar { display: none; }
  .compare-card {
    scroll-snap-align: start;
    background: white;
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 30px 32px;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }
  .compare-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0;
    width: 100%;
    height: 3px;
    background: var(--teal);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.5s ease;
  }
  .compare-card:hover,
  .compare-card.is-active {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(0, 26, 94, 0.22);
    border-color: var(--teal);
  }
  .compare-card:hover::before,
  .compare-card.is-active::before { transform: scaleX(1); }

  /* Sequenced reveal — initial state */
  .compare-card .tag,
  .compare-card h3,
  .compare-card p,
  .compare-card .worked {
    opacity: 0;
    transform: translateY(8px);
    transition: opacity 0.5s ease, transform 0.5s ease;
  }
  .compare-card.is-revealed .tag {
    opacity: 1; transform: translateY(0);
    transition-delay: 0.05s;
  }
  .compare-card.is-revealed h3 {
    opacity: 1; transform: translateY(0);
    transition-delay: 0.15s;
  }
  .compare-card.is-revealed p {
    opacity: 1; transform: translateY(0);
    transition-delay: 0.35s;
  }
  .compare-card.is-revealed .worked {
    opacity: 1; transform: translateY(0);
    transition-delay: 0.6s;
  }

  .compare-card .tag {
    display: inline-block;
    font-family: 'Inter', sans-serif;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 14px;
  }
  .compare-card h3 {
    font-size: 22px;
    font-weight: 600;
    margin-bottom: 16px;
    line-height: 1.3;
    color: var(--ink);
  }
  .compare-card p {
    font-size: 15px;
    color: var(--ink-soft);
    line-height: 1.65;
    margin-bottom: 18px;
    font-weight: 400;
  }
  .compare-card .worked {
    background: var(--bg-soft);
    border-left: 3px solid var(--teal);
    padding: 14px 18px;
    border-radius: 0 8px 8px 0;
    font-size: 14px;
    color: var(--ink-soft);
    line-height: 1.6;
    font-style: italic;
    margin-top: auto;
  }
  .compare-card .worked strong {
    font-style: normal;
    color: var(--ink);
    font-weight: 600;
  }

  /* Carousel controls */
  .carousel-nav {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 24px;
    margin-top: 12px;
  }
  .carousel-arrow {
    width: 48px;
    height: 48px;
    border-radius: 9999px;
    background: white;
    border: 1px solid var(--line);
    color: var(--navy);
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    font-size: 20px;
    font-weight: 600;
  }
  .carousel-arrow:hover {
    background: var(--teal);
    color: var(--ink);
    border-color: var(--teal);
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(6, 202, 214, 0.35);
  }
  .carousel-arrow:disabled {
    opacity: 0.35;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
    background: white;
    color: var(--navy);
    border-color: var(--line);
  }
  .carousel-dots {
    display: flex;
    gap: 8px;
  }
  .carousel-dot {
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.35);
    border: none;
    cursor: pointer;
    padding: 0;
    transition: all 0.2s ease;
  }
  .carousel-dot.is-active {
    background: var(--teal);
    width: 24px;
    border-radius: 4px;
  }

  /* ============================ ANA NOTE ============================ */
  .ana-section { padding: 90px 0; }
  .ana-head {
    text-align: center;
    max-width: 760px;
    margin: 0 auto 36px;
  }
  .ana-head .eyebrow { margin: 20px 0px; }
  .ana-head h2 {
    font-size: 26px;
    font-weight: 500;
    line-height: 1.4;
    color: var(--ink);
  }
  .ana-head h2 em {
    font-style: italic;
    color: var(--blue);
    font-weight: 500;
  }
  .ana-body {
    background: white;
    border: 1px solid var(--line) !important;
    border-left: 4px solid #00f3ff !important;
    border-radius: 0 12px 12px 0;
    padding: 10px 20px;
    font-size: 16px;
    color: var(--ink-soft);
    line-height: 1.7;
    max-width: 980px;
    margin: 0 auto;
  }
  .ana-body p:not(:last-child) { margin-bottom: 16px; }
  .ana-body strong { color: var(--ink); font-weight: 600; }

  /* ============================ DIAGNOSTIC ============================ */
  .diagnostic-list {
    display: grid;
    gap: 16px;
    max-width: 920px;
    margin: 0 auto;
  }
  .diag {
    background: white;
    border: 1px solid var(--line);
    border-radius: 10px;
    padding: 24px 28px 24px 70px;
    position: relative;
    transition: all 0.25s ease;
  }
  .diag:hover {
    border-color: var(--teal);
    transform: translateX(4px);
    box-shadow: 0 6px 20px rgba(0, 26, 94, 0.08);
  }
  .diag .num {
    position: absolute;
    left: 20px;
    top: 22px;
    width: 38px;
    height: 38px;
    border-radius: 9999px;
    background: var(--navy);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Inter', sans-serif;
    font-weight: 700;
    font-size: 14px;
  }
  .diag .maps {
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #2575fc;
    margin-bottom: 6px;
  }
  .diag h4 {
    font-size: 17px;
    font-weight: 600;
    margin-bottom: 8px;
    color: var(--ink);
    line-height: 1.4;
  }
  .diag p {
    font-size: 14px;
    color: var(--ink-soft);
    line-height: 1.65;
    font-weight: 400;
  }

  /* ============================ PATTERNS ============================ */
  .pattern-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .pattern-card {
    background: white;
    border-radius: 12px;
    padding: 32px 28px;
    border: 1px solid var(--line) !important;
    transition: all 0.3s ease !important;
    display: flex;
    flex-direction: column;
  }
  .pattern-card:hover {
    background: linear-gradient(135deg, #0036b0 0%, #083395 100%);
    border-color: var(--navy);
    transform: translateY(-4px);
    box-shadow: 0 12px 32px rgba(0, 26, 94, 0.25);
  }
  .pattern-card:hover h4,
  .pattern-card:hover .pat-num,
  .pattern-card:hover .pat-row span:first-child {
    color: white;
  }
  .pattern-card:hover > p,
  .pattern-card:hover .pat-row span:last-child {
    color: rgba(255, 255, 255, 0.85);
  }
  .pattern-card:hover .pat-row {
    border-color: rgba(255, 255, 255, 0.2);
  }
  .pat-num {
    font-family: 'Inter', sans-serif;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: #2575fc;
    margin-bottom: 12px;
    transition: color 0.3s;
  }
  .pattern-card h4 {
    font-size: 21px;
    font-weight: 600;
    padding-bottom: 14px;
    line-height: 1.35;
    transition: color 0.3s;
  }
  .pattern-card > p {
    font-size: 15px;
    color: var(--ink-soft);
    line-height: 1.65;
    padding-bottom: 20px;
    flex-grow: 1;
    transition: color 0.3s;
    font-weight: 400;
  }
  .pat-row {
    display: flex;
    gap: 12px;
    padding: 10px 0;
    border-top: 1px solid #e5e9ef!important;
    font-size: 13px;
    transition: border-color 0.3s;
  }
  .pat-row span:first-child {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    color: var(--ink);
    min-width: 90px;
    transition: color 0.3s;
  }
  .pat-row span:last-child {
    color: var(--ink-soft);
    transition: color 0.3s;
  }

  /* ============================ VERDICT ============================ */
  .verdict-section {
    background: linear-gradient(135deg, #003da5 0%, #082a76 100%);
    color: white;
    padding: 90px 0;
    position: relative;
    overflow: hidden;
  }
  .verdict-section::before {
    content: '';
    position: absolute;
    top: -100px; right: -100px;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(6, 202, 214, 0.15) 0%, transparent 70%);
    border-radius: 50%;
  }
  .verdict-inner {
    position: relative;
    z-index: 1;
    text-align: center;
  }
  .verdict-section .eyebrow {
    background: rgba(6, 202, 214, 0.15);
    color: var(--teal);
  }
  .verdict-section h2 {
    color: white;
    font-size: 26px;
    font-weight: 500;
    line-height: 1.45;
    max-width: 880px;
    margin: 0 auto 28px;
  }
  .verdict-section h2 strong {
    font-weight: 700;
    color: var(--teal);
  }
  .verdict-section p {
    font-size: 17px;
    line-height: 1.7;
    opacity: 0.92;
    max-width: 800px;
    margin: 0 auto 40px;
    font-weight: 400;
    padding-bottom: 25px;
  }
  .verdict-closer {
    display: inline-block;
    font-family: 'Inter', sans-serif;
    font-size: 20px;
    font-weight: 500;
    font-style: italic;
    line-height: 1.5;
    color: white;
    max-width: 760px;
    padding: 26px 34px;
    border-left: 4px solid #00f3ff !important;
    background: rgba(255,255,255,0.05);
    border-radius: 0 8px 8px 0;
    text-align: left;
  }
  .verdict-closer em {
    font-style: italic;
    color: var(--teal);
    font-weight: 500;
  }

  /* ============================ FINAL CTA ============================ */
  .final-cta {
    padding: 100px 0;
    text-align: center;
    background: white;
  }
  .final-cta h2 {
    font-size: 40px;
    font-weight: 600;
    padding-bottom: 18px;
    letter-spacing: -0.02em;
    line-height: 1.2;
  }
  .final-cta p {
    font-size: 17px;
    color: var(--ink-soft);
    max-width: 640px;
    margin: 0 auto 36px;
    line-height: 1.55;
    font-weight: 400;
    padding-bottom: 25px;
  }
  .final-cta .ctas {
    display: flex;
    gap: 14px;
    justify-content: center;
    flex-wrap: wrap;
  }

  /* ============================ ANIMATIONS ============================ */
  .reveal {
    opacity: 0;
    transform: translateY(24px);
    transition: opacity 0.7s ease, transform 0.7s ease;
  }
  .reveal.in {
    opacity: 1;
    transform: translateY(0);
  }
  .reveal-stagger > * {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  .reveal-stagger.in > *:nth-child(1) { transition-delay: 0.05s; opacity: 1; transform: translateY(0); }
  .reveal-stagger.in > *:nth-child(2) { transition-delay: 0.15s; opacity: 1; transform: translateY(0); }
  .reveal-stagger.in > *:nth-child(3) { transition-delay: 0.25s; opacity: 1; transform: translateY(0); }
  .reveal-stagger.in > *:nth-child(4) { transition-delay: 0.35s; opacity: 1; transform: translateY(0); }
  .reveal-stagger.in > *:nth-child(5) { transition-delay: 0.45s; opacity: 1; transform: translateY(0); }
  .reveal-stagger.in > *:nth-child(6) { transition-delay: 0.55s; opacity: 1; transform: translateY(0); }

  /* ============================ RESPONSIVE ============================ */
  /* ===== Tablet (1024px) ===== */
  @media (max-width: 1024px) {
    .wrap, .wrap-narrow { padding: 0 28px; }
    .hero { padding: 48px 0 72px; }
    .hero-grid { gap: 40px; }
    .hero h1 { font-size: 42px; }
    .section-head h2 { font-size: 32px; }
    .pattern-grid { grid-template-columns: repeat(2, 1fr); }
    .pattern-card:nth-child(3) { grid-column: 1 / -1; max-width: 50%; margin: 0 auto; }
    section.s, .ana-section, .verdict-section, .final-cta { padding: 72px 0; }
    .intro-strip { padding: 44px 0; }
    .intro-strip h2 { font-size: 24px; }
    .diag { padding: 22px 24px 22px 68px; }
    .ana-body { padding: 24px 28px; }
    .verdict-section h2 { font-size: 24px; }
    .final-cta h2 { font-size: 34px; }
  }

  /* ===== Small tablet (980px) ===== */
  @media (max-width: 980px) {
    .hero-grid { grid-template-columns: 1fr; gap: 36px; }
    .hero h1 { font-size: 38px; }
    .hero p.lede { font-size: 17px; }
    .hero-card { max-width: 560px; }
    .intro-strip .wrap { grid-template-columns: 1fr; gap: 20px; padding-left: 40px; }
    .intro-strip .wrap::before { left: 24px; }
    .compare-track { grid-auto-columns: calc(100% - 8px); }
    .pattern-grid { grid-template-columns: 1fr; }
    .pattern-card:nth-child(3) { grid-column: auto; max-width: 100%; }
    .section-head h2 { font-size: 28px; }
    .final-cta h2 { font-size: 30px; }
    .verdict-section h2 { font-size: 22px; }
    .verdict-closer { font-size: 17px; padding: 22px 26px; }
    .ana-head h2 { font-size: 22px; }
    .wrap-narrow { max-width: 100%; }
  }

  /* ===== Mobile (768px) ===== */
  @media (max-width: 768px) {
    .wrap, .wrap-narrow { padding: 0 20px; }
    .hero { padding: 36px 0 56px; }
    .hero h1 { font-size: 32px; letter-spacing: -0.02em; }
    .hero p.lede { font-size: 16px; padding-bottom: 24px; }
    .breadcrumb {  margin-top: 60px; }
    .crumb-nav { font-size: 12px; gap: 6px; }
    .hero-ctas { width: 100%; }
    .hero-ctas .cta { flex: 1; min-width: 140px; text-align: center; padding: 13px 18px; font-size: 14px; }
    .hero-card { padding: 24px; }
    .intro-strip { padding: 40px 0; }
    .intro-strip .wrap { padding-left: 32px; gap: 16px; }
    .intro-strip .wrap::before { left: 20px; }
    .intro-strip h2 { font-size: 22px; }
    .intro-strip p { font-size: 15px; }
    section.s, .ana-section, .verdict-section, .final-cta { padding: 56px 0; }
    .section-head { margin-bottom: 40px; }
    .section-head h2 { font-size: 26px; }
    .section-head p { font-size: 15px; }
    .eyebrow { font-size: 9px; padding: 5px 10px; letter-spacing: 0.15em; }
    .wrap-narrow { max-width: 100%; }

    /* Tabs: horizontal scroll on mobile */
    .tabs-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }
    .tabs {
      flex-wrap: nowrap;
      justify-content: flex-start;
      min-width: max-content;
      padding-bottom: 10px;
    }
    .tabs-wrap::-webkit-scrollbar { height: 3px; }
    .tabs-wrap::-webkit-scrollbar-thumb { background: var(--line); border-radius: 2px; }
    .tab { padding: 12px 16px; font-size: 13px; }

    /* Table scroll hint visible on mobile */
    .table-scroll-hint { display: block; }

    .compare-card { padding: 24px; }
    .compare-card h3 { font-size: 19px; }
    .compare-card p { font-size: 14px; }
    .compare-card .worked { padding: 14px 16px; font-size: 13px; }

    .pattern-card { padding: 26px 22px; }
    .pattern-card h4 { font-size: 18px; }

    .diag { padding: 20px 20px 20px 64px; }
    .diag .num { left: 16px; top: 20px; width: 34px; height: 34px; font-size: 13px; }
    .diag h4 { font-size: 16px; }

    .ana-body { padding: 22px 24px; font-size: 15px; }
    .ana-head h2 { font-size: 20px; }

    .verdict-section h2 { font-size: 20px; }
    .verdict-section p { font-size: 16px; }
    .verdict-closer { font-size: 16px; padding: 20px 22px; }

    .final-cta h2 { font-size: 28px; }
    .final-cta p { font-size: 16px; }
    .final-cta .ctas .cta { width: 100%; text-align: center; }
  }

  /* ===== Small mobile (480px) ===== */
  @media (max-width: 480px) {
    .wrap, .wrap-narrow { padding: 0 16px; }
    .hero { padding: 28px 0 48px; }
    .hero h1 { font-size: 26px; line-height: 1.2; }
    .hero p.lede { font-size: 15px; }
    .breadcrumb {  margin: 60px 0px 0px 0px; }
    .hero-card { padding: 20px; }
    .hero-card h3 { font-size: 16px; }
    .hero-ctas { flex-direction: column; }
    .hero-ctas .cta { width: 100%; min-width: 0; }
    .wrap-narrow { max-width: 100%; }

    .intro-strip { padding: 32px 0; }
    .intro-strip .wrap { padding-left: 26px; }
    .intro-strip .wrap::before { left: 16px; }
    .intro-strip h2 { font-size: 19px; }
    .intro-strip p { font-size: 14px; }

    section.s, .ana-section, .verdict-section, .final-cta { padding: 48px 0; }
    .section-head h2 { font-size: 22px; }
    .section-head p { font-size: 14px; }

    .compare-card { padding: 20px; }
    .compare-card h3 { font-size: 17px; }
    .compare-card p { font-size: 13.5px; }
    .compare-card .worked { padding: 12px 14px; font-size: 12.5px; }

    .pattern-card { padding: 22px 20px; }
    .pattern-card h4 { font-size: 17px; }
    .pattern-card > p { font-size: 13.5px; }

    .diag { padding: 18px 16px 18px 56px; }
    .diag .num { left: 14px; top: 18px; width: 30px; height: 30px; font-size: 12px; }
    .diag h4 { font-size: 15px; }
    .diag p { font-size: 13.5px; }

    .ana-head h2 { font-size: 18px; }
    .ana-body { padding: 18px 20px; font-size: 14px; }

    .verdict-section h2 { font-size: 18px; }
    .verdict-section p { font-size: 15px; }
    .verdict-closer { font-size: 15px; padding: 18px 20px; }

    .final-cta h2 { font-size: 24px; }
    .final-cta p { font-size: 15px; }

    .tab { padding: 11px 14px; font-size: 12.5px; }
    .table-scroll-hint { font-size: 11px; }
    .carousel-arrow { width: 42px; height: 42px; font-size: 18px; }
    .carousel-nav { gap: 16px; }
  }
</style>
</head>
<body>

<!-- ============================ HERO ============================ -->
<section class="hero">
  <div class="wrap">

    <!-- ===== BREADCRUMB inside banner ===== -->
    <div class="breadcrumb">
      <nav class="crumb-nav" aria-label="Breadcrumb">
        <a href="/" class="crumb-link">Home</a>
        <span class="crumb-sep">›</span>
        <a href="/compare" class="crumb-link">Compare</a>
        <span class="crumb-sep">›</span>
        <span class="crumb-current">Merlin Agentic Sourcing</span>
      </nav>
    </div>

    <div class="hero-grid">
      <div>
        <span class="eyebrow reveal">Agentic Sourcing &middot; Vendor Analysis</span>
        <h1 class="reveal">Merlin Agentic Sourcing starts <em>before the request is raised.</em></h1>
        <p class="lede reveal">Most agentic sourcing tools start with a request, a form, or an event. Merlin Agentic Sourcing (MAS) starts with a business problem and decides what to do about it.</p>
        <div class="hero-ctas reveal">
          <a href="/request-a-demo" class="cta cta-secondary">Request a Demo</a>
          <a href="#matrix" class="cta cta-secondary">See the Full Comparison</a>
        </div>
      </div>
      <aside class="hero-card reveal">
        <h3>See how MAS stacks up</h3>
        <p class="sub">Get a personalised walkthrough on a real category &mdash; a renewal, a tariff exposure, a should-cost question.</p>

        <!-- ===== GRAVITY FORM 440 ===== -->
        <?php echo do_shortcode('[gravityform id="440" title="false" description="false" ajax="true"]'); ?>

      </aside>
    </div>
  </div>
</section>

<!-- ============================ INTRO STRIP ============================ -->
<section class="intro-strip">
  <div class="wrap">
    <h2>Three things are being called <span>"agentic sourcing."</span> They're not all doing the same work.</h2>
    <p>Intake-first tools have added AI to a request form. Point-vendor agents reason over their own slice of data. Autonomous negotiation has been extended past tail spend. This page draws the line between MAS and each of them &mdash; on the dimensions a buyer can actually evaluate.</p>
  </div>
</section>

<!-- ============================ MASTER MATRIX ============================ -->
<section class="s" id="matrix">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>The Full Comparison</h2>
      <p>Six dimensions. Four comparators. One phrase per cell.</p>
    </div>

    <div class="tabs-wrap reveal">
      <div class="tabs" role="tablist" aria-label="Filter by dimension">
        <button class="tab active" data-filter="all">All Dimensions</button>
        <button class="tab" data-filter="start">Starting Point</button>
        <button class="tab" data-filter="data">Data Surface</button>
        <button class="tab" data-filter="scope">Scope</button>
        <button class="tab" data-filter="action">Action Set</button>
        <button class="tab" data-filter="human">Human Role</button>
        <button class="tab" data-filter="delivery">Delivery Model</button>
      </div>
    </div>

    <div class="table-wrap reveal">
      <table class="compare">
        <thead>
          <tr>
            <th class="dim-col">Dimension</th>
            <th>
              <span class="col-title">Keelvar</span>
              <span class="col-sub">Agentic sourcing point solution</span>
            </th>
            <th>
              <span class="col-title">Legacy S2P Suites</span>
              <span class="col-sub">Legacy multi-module S2P suites</span>
            </th>
            <th>
              <span class="col-title">Legacy ERP Procurement</span>
              <span class="col-sub">Procurement inside ERP suites</span>
            </th>
            <th>
              <span class="col-title">Point Solutions</span>
              <span class="col-sub">Intake-only / niche tools</span>
            </th>
            <th class="merlin-col">
              <span class="col-title">Merlin Agentic Sourcing</span>
              <span class="col-sub">Strategic sourcing advisor</span>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr data-dim="start">
            <td class="dim-cell">Starting point</td>
            <td>A sourcing event the user wants to run</td>
            <td>A trigger inside the vendor's workflow</td>
            <td>An intake request inside the ERP</td>
            <td>A requisition someone has written</td>
            <td class="merlin-cell">A business problem in plain language</td>
          </tr>
          <tr data-dim="data">
            <td class="dim-cell">Data surface</td>
            <td>Bid data, supplier responses, scenario inputs</td>
            <td>One suite's data slice; uneven across modules</td>
            <td>ERP master data; procurement is a sub-system</td>
            <td>Form fields, routing rules, intake metadata</td>
            <td class="merlin-cell">Full S2P fabric + benchmarks + external market + MCP</td>
          </tr>
          <tr data-dim="scope">
            <td class="dim-cell">Scope</td>
            <td>Sourcing events at volume and complexity</td>
            <td>Whatever module the customer has licensed</td>
            <td>Procurement at parity with finance, HR, supply chain</td>
            <td>All requests, no analytical depth</td>
            <td class="merlin-cell">Strategic categories. High-value spend</td>
          </tr>
          <tr data-dim="action">
            <td class="dim-cell">Action set</td>
            <td>Run the event better &mdash; faster, optimised, automated</td>
            <td>Task-level AI features (summarise, draft, suggest)</td>
            <td>Bid analysis, supplier summary &mdash; inside the event</td>
            <td>Route, approve, escalate</td>
            <td class="merlin-cell">Run, renegotiate, consolidate, diversify, hold</td>
          </tr>
          <tr data-dim="human">
            <td class="dim-cell">Human role</td>
            <td>Sets the rules, approves the award</td>
            <td>Approves task-level AI outputs</td>
            <td>Approves at ERP workflow gates</td>
            <td>Approves at intake gates</td>
            <td class="merlin-cell">Approves the strategy, then each consequential decision</td>
          </tr>
          <tr data-dim="delivery">
            <td class="dim-cell">Delivery model</td>
            <td>Workflow. Real-time</td>
            <td>Workflow. Real-time</td>
            <td>Workflow. Real-time</td>
            <td>Workflow. Real-time</td>
            <td class="merlin-cell">Workflow. Real-time. Minutes</td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="table-scroll-hint">← Swipe to compare all columns →</p>
  </div>
</section>

<!-- ============================ FOUR COMPARISONS - CAROUSEL ============================ -->
<section class="s s-navy">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Four comparisons. Four different kinds of work.</h2>
      <p>Where MAS lines up against each comparator &mdash; and where it diverges.</p>
    </div>

    <div class="compare-carousel reveal">
      <div class="compare-track" id="compareTrack">

        <div class="compare-card" data-card="0">
          <span class="tag">vs. Keelvar &middot; Agentic sourcing point solution</span>
          <h3>Keelvar automates the event. MAS decides whether to run one.</h3>
          <p>Keelvar runs a sourcing event end-to-end once the user decides to source. MAS reasons one step earlier &mdash; over the full data fabric and the market beyond it &mdash; to recommend whether an event is even the right move.</p>
          <div class="worked"><strong>Worked example:</strong> An IT services contract auto-renews in 90 days with a 196% escalation flagged. Keelvar runs the event beautifully once you've decided to source. MAS first asks whether sourcing is the right move &mdash; or whether renegotiation fits better given the supplier alternates and the missing CPI cap.</div>
        </div>

        <div class="compare-card" data-card="1">
          <span class="tag">vs. Legacy S2P Suites &middot; GenAI-on-sourcing pattern</span>
          <h3>Legacy suites added AI to tasks. MAS reasons across the workflow.</h3>
          <p>Legacy S2P suites have layered AI onto discrete tasks &mdash; drafting an RFP, summarising a contract. Each task is faster; the workflow is unchanged. MAS reasons across the full S2P data fabric to recommend the right action.</p>
          <div class="worked"><strong>Worked example:</strong> An agent reasoning only on spend data can flag a 196% cost escalation. It cannot tell you the contract auto-renews in 90 days with no CPI cap, that two towers exceed market by 25&ndash;45%, and that three viable alternates score above 85. <strong>The intelligence is not the agent. The intelligence is what the agent can see.</strong></div>
        </div>

        <div class="compare-card" data-card="2">
          <span class="tag">vs. Legacy ERP Procurement &middot; Procurement-in-ERP pattern</span>
          <h3>ERP procurement is a module. MAS is procurement-native.</h3>
          <p>Procurement inside an ERP competes with finance, HR, and supply chain for engineering bandwidth. Agentic features here are task copilots layered onto events already decided on. MAS is built ground-up for procurement.</p>
          <div class="worked"><strong>Worked example:</strong> An ERP-resident bid analysis agent produces a structured comparison across unit price, shipping, payment terms, and lead times &mdash; once the event is live. MAS produces the upstream decision: <strong>should this be an event at all, given everything in the data fabric?</strong></div>
        </div>

        <div class="compare-card" data-card="3">
          <span class="tag">vs. Point Solutions &middot; Intake-only pattern</span>
          <h3>Intake tools digitise the request. MAS starts before the request is raised.</h3>
          <p>Intake-only tools automate the form, the routing, the approval &mdash; starting from a requisition someone has already drafted. MAS takes a business problem in plain language and decides whether to source at all.</p>
          <div class="worked"><strong>Worked example:</strong> "I need to renew our managed IT services contract &mdash; it auto-renews in 90 days." An intake tool routes that to procurement and starts a renewal workflow. MAS pulls the spend history, sees the 196% escalation, sees no CPI cap, sees three viable alternates, and asks whether the right move is renewal or hybrid re-tender. <strong>The difference isn't speed. It's what gets sourced.</strong></div>
        </div>

      </div>

      <div class="carousel-nav">
        <button class="carousel-arrow" id="compareLeft" aria-label="Previous comparison">&larr;</button>
        <div class="carousel-dots" id="compareDots">
          <button class="carousel-dot is-active" data-dot="0" aria-label="Show card 1"></button>
          <button class="carousel-dot" data-dot="1" aria-label="Show card 2"></button>
          <button class="carousel-dot" data-dot="2" aria-label="Show card 3"></button>
          <button class="carousel-dot" data-dot="3" aria-label="Show card 4"></button>
        </div>
        <button class="carousel-arrow" id="compareRight" aria-label="Next comparison">&rarr;</button>
      </div>

    </div>
  </div>
</section>

<!-- ============================ ANA NOTE ============================ -->
<section class="ana-section">
  <div class="wrap-narrow">
    <div class="ana-head reveal">
      <span class="eyebrow">How is this different from ANA</span>
      <h2>Merlin ANA is for tail spend. MAS is for the categories that matter most.</h2>
    </div>
    <div class="ana-body reveal">
      <p>Merlin ANA is the autonomous negotiation agent built for tail spend &mdash; triggered by a specific purchase request, optimised for volume, speed, and cost reduction at scale. No pre-analysis, because the spend type doesn't require it. Merlin Agentic Sourcing is built for strategic and high-value spend &mdash; triggered by a business problem or risk event, not a purchase request. <strong>Pre-analysis is the work.</strong></p></br>
      <p>A category manager has two situations on the same day. (1) Marketing needs 200 laptops next month &mdash; established supplier pool, run the negotiation, award. That's ANA. (2) A bundled IT services contract auto-renews in 90 days with a 196% escalation flagged. Not a purchase request, a business problem, requires a strategy before any event. That's MAS. <strong>Same category manager, same week. Different agents because different work.</strong></p>
    </div>
  </div>
</section>

<!-- ============================ DIAGNOSTIC ============================ -->
<section class="s s-navy">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Five questions for any vendor.</h2>
      <p>Each maps to one row of the matrix above. The answers place the vendor in the frame more reliably than any product demo.</p>
    </div>
    <div class="diagnostic-list reveal-stagger">

      <div class="diag">
        <span class="num">01</span>
        <div class="maps">Maps to: Starting Point</div>
        <h4>What triggers your agent? Walk me through the first interaction.</h4>
        <p>If the answer is "the user fills in this intake form" or "the user kicks off a workflow," the agent is positioned post-decision. MAS's answer is: the user describes a business problem in plain language and the agent decides what comes next.</p>
      </div>

      <div class="diag">
        <span class="num">02</span>
        <div class="maps">Maps to: Data Surface</div>
        <h4>What data does the agent actually reason over? Show me the data sources panel.</h4>
        <p>Single-data-surface agents will name one or two sources. Full-fabric agents will name S2P + benchmarks + external market intelligence + adjacent systems. The recommendation is only as good as what the agent can see.</p>
      </div>

      <div class="diag">
        <span class="num">03</span>
        <div class="maps">Maps to: Action Set</div>
        <h4>Show me an example where the agent's recommendation was "do not source."</h4>
        <p>Most agentic-sourcing tools cannot produce this output &mdash; their action set is "run an event, faster." MAS's recommendation set includes hold, renegotiate, consolidate, and diversify on equal footing with run-an-event.</p>
      </div>

      <div class="diag">
        <span class="num">04</span>
        <div class="maps">Maps to: Human Role</div>
        <h4>Where in the workflow is human approval explicit, and what happens if I disagree with the agent?</h4>
        <p>Governed autonomy is the difference between agentic AI and rogue AI. The agent should act decisively inside guardrails and route to the human at every consequential decision &mdash; with the user able to modify or override at every checkpoint.</p>
      </div>

      <div class="diag">
        <span class="num">05</span>
        <div class="maps">Maps to: Delivery Model</div>
        <h4>How long from the moment I describe the problem to the moment I have a ranked recommendation?</h4>
        <p>Workflow-class agents answer in minutes. Project-class engagements answer in weeks. If the answer is "days," the agent is doing project work without the project rigour.</p>
      </div>

    </div>
  </div>
</section>

<!-- ============================ PATTERNS ============================ -->
<section class="s">
  <div class="wrap">
    <div class="section-head reveal">
      <h2>Three patterns we see across competitive evaluations.</h2>
      <p>Three things vendors are calling agentic sourcing. And what they're actually doing.</p>
    </div>
    <div class="pattern-grid reveal-stagger">

      <div class="pattern-card">
        <div class="pat-num">Pattern 01</div>
        <h4>The intake-tool-rebranded-as-agentic pattern</h4>
        <p>Workflow-routing tools have added an LLM to the request form. The agent rephrases the user's description into a structured request and routes it.</p>
        <div class="pat-row"><span>Vendor claim:</span><span>Agentic sourcing</span></div>
        <div class="pat-row"><span>Tool actually:</span><span>Intake-with-AI</span></div>
        <div class="pat-row"><span>Diagnostic:</span><span>The starting point is still a request someone is trying to make.</span></div>
      </div>

      <div class="pattern-card">
        <div class="pat-num">Pattern 02</div>
        <h4>The GenAI-feature-bolted-onto-sourcing pattern</h4>
        <p>Established sourcing platforms have added generative AI to discrete tasks &mdash; drafting an RFP, summarising a contract, suggesting questions. Each task is faster. The workflow is unchanged.</p>
        <div class="pat-row"><span>Vendor claim:</span><span>Agentic</span></div>
        <div class="pat-row"><span>Tool actually:</span><span>Assistive AI on legacy sourcing</span></div>
        <div class="pat-row"><span>Diagnostic:</span><span>The human still initiates and progresses every step.</span></div>
      </div>

      <div class="pattern-card">
        <div class="pat-num">Pattern 03</div>
        <h4>The autonomous-negotiation-extended pattern</h4>
        <p>Vendors who have shipped autonomous negotiation on tail spend (Zycus included, with ANA) have a strong claim to agentic procurement. Some have positioned that same engine as a strategic-sourcing solution.</p>
        <div class="pat-row"><span>Vendor claim:</span><span>Strategic agentic sourcing</span></div>
        <div class="pat-row"><span>Tool actually:</span><span>Tail-spend automation</span></div>
        <div class="pat-row"><span>Diagnostic:</span><span>The agent has no pre-event analytical layer.</span></div>
      </div>

    </div>
  </div>
</section>

<!-- ============================ VERDICT ============================ -->
<section class="verdict-section">
  <div class="wrap-narrow verdict-inner">
    <span class="eyebrow reveal">The Bottom Line</span>
    <h2 class="reveal">Agentic sourcing is <strong>not</strong> an AI feature added to a request form. It is <strong>not</strong> an agent reasoning over one slice of data. It is <strong>not</strong> autonomous negotiation extended past its scope.</h2>
    <p class="reveal">Merlin Agentic Sourcing is a solution that takes a business problem in plain language, reasons over the full procurement data fabric and the market beyond it, and recommends the right action from the full strategic action set &mdash; with the human approving the strategy and every consequential decision inside it.</p>
    <div class="verdict-closer reveal">
      ANA gave procurement an agentic agent <em>on the tail.</em><br>
      MAS gives procurement an agentic agent <em>on the categories that matter most.</em>
    </div>
  </div>
</section>

<!-- ============================ FINAL CTA ============================ -->
<section class="final-cta" id="demo">
  <div class="wrap-narrow">
    <h2 class="reveal">Ready to see MAS on your categories?</h2>
    <p class="reveal">Bring a real category &mdash; a renewal, a tariff exposure, a should-cost question. We'll show you what MAS recommends, in minutes, in your workflow.</p>
    <div class="ctas reveal">
      <a href="/request-a-demo" class="cta cta-primary">Request a Demo</a>
      <!--<a href="#" class="cta cta-primary">Download the Analytical Brief</a>-->
    </div>
  </div>
</section>

<script>
  // ===== Tab filter for matrix =====
  const tabs = document.querySelectorAll('.tab');
  const rows = document.querySelectorAll('table.compare tbody tr');
  tabs.forEach(t => {
    t.addEventListener('click', () => {
      tabs.forEach(x => x.classList.remove('active'));
      t.classList.add('active');
      const f = t.dataset.filter;
      rows.forEach(r => {
        if (f === 'all' || r.dataset.dim === f) r.classList.remove('row-hidden');
        else r.classList.add('row-hidden');
      });
    });
  });

  // ===== Scroll reveal =====
  const io = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('in');
        io.unobserve(e.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
  document.querySelectorAll('.reveal, .reveal-stagger').forEach(el => io.observe(el));

  // ===== Comparison carousel =====
  (function() {
    const track = document.getElementById('compareTrack');
    if (!track) return;
    const cards = Array.from(track.querySelectorAll('.compare-card'));
    const dots = Array.from(document.querySelectorAll('#compareDots .carousel-dot'));
    const leftBtn = document.getElementById('compareLeft');
    const rightBtn = document.getElementById('compareRight');

    function getStep() {
      if (cards.length < 2) return cards[0].offsetWidth;
      return cards[1].offsetLeft - cards[0].offsetLeft;
    }

    function visibleIndex() {
      const step = getStep();
      return Math.round(track.scrollLeft / step);
    }

    function updateControls() {
      const idx = visibleIndex();
      dots.forEach((d, i) => d.classList.toggle('is-active', i === idx));
      const cardsPerView = Math.round(track.clientWidth / getStep());
      const maxIdx = Math.max(0, cards.length - cardsPerView);
      leftBtn.disabled = idx <= 0;
      rightBtn.disabled = idx >= maxIdx;
    }

    function scrollToIndex(i) {
      const step = getStep();
      track.scrollTo({ left: step * i, behavior: 'smooth' });
    }

    leftBtn.addEventListener('click', () => scrollToIndex(visibleIndex() - 1));
    rightBtn.addEventListener('click', () => scrollToIndex(visibleIndex() + 1));
    dots.forEach((d, i) => d.addEventListener('click', () => scrollToIndex(i)));
    track.addEventListener('scroll', () => {
      window.requestAnimationFrame(updateControls);
    });
    window.addEventListener('resize', updateControls);

    // Sequenced card reveal
    const cardIO = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('is-revealed');
        }
      });
    }, { root: track, threshold: 0.4 });
    cards.forEach(c => cardIO.observe(c));

    cards.forEach(c => {
      c.addEventListener('mouseenter', () => c.classList.add('is-revealed', 'is-active'));
      c.addEventListener('mouseleave', () => c.classList.remove('is-active'));
      c.addEventListener('click', () => c.classList.add('is-revealed'));
    });

    updateControls();
  })();
</script>

</body>
</html>
<?php get_footer(); ?>