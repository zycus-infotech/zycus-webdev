<?php
/*
Template Name: Compare - Zycus vs SAP Ariba
Description: Head-to-head competitive compare page for Zycus vs SAP Ariba on Agentic AI
*/
get_header();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Zycus vs SAP Ariba: Which Platform Leads on Agentic AI? | Zycus Compare</title>
<meta name="description" content="Head-to-head comparison of Zycus and SAP Ariba on Agentic AI, autonomous negotiation, ERP flexibility, and time-to-value. See where each platform fits in 2026." />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    --blue: #1a3ed4;
    --blue-deep: #1535cc;
    --blue-mid: #2461db;
    --teal: #00F3FF;
    --teal-soft: #d6f7ee;
    --navy: #0a1f6b;
    --navy-deep: #061452;
    --white: #ffffff;
    --grey-50: #f7f9fc;
    --grey-100: #eef2f8;
    --grey-200: #dde4ef;
    --grey-300: #c6d0e0;
    --grey-500: #6b7689;
    --grey-700: #3d4659;
    --text: #0a1f6b;
    --text-muted: #5a6478;
    --amber: #f59e0b;
    --amber-soft: #fef3c7;
    --red-soft: #fee2e2;
    --red: #dc2626;
    --shadow-sm: 0 1px 3px rgba(10,31,107,0.06);
    --shadow-md: 0 4px 16px rgba(10,31,107,0.08);
    --shadow-lg: 0 16px 48px rgba(10,31,107,0.12);
  }
  html { scroll-behavior: smooth; }
  body {
    font-family: 'Inter', sans-serif;
    background: var(--white);
    color: var(--text);
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
    overflow-x: hidden;
  }
  .container { max-width: 1240px; margin: 0 auto; padding: 0 32px; }
  .container-narrow { max-width: 980px; margin: 0 auto; padding: 0 32px; }

  /* === HERO === */
  .hero {
    background:
      radial-gradient(ellipse at 75% 30%, rgba(0,200,160,0.18) 0%, transparent 55%),
      linear-gradient(135deg, #1535cc 0%, #061452 100%);
    color: var(--white);
    padding: 110px 0 96px;
    position: relative;
    overflow: hidden;
  }
  ol, ul {
    margin: 0 0 1.5em 1em;
}
  .hero::before {
    content: '';
    position: absolute; inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 56px 56px;
    -webkit-mask: radial-gradient(ellipse at center, black 0%, transparent 75%);
    mask: radial-gradient(ellipse at center, black 0%, transparent 75%);
    pointer-events: none;
  }
  .hero-inner { position: relative; z-index: 2; }
.elementor-kit-24369 h2 {
    text-transform: inherit;
}
  .breadcrumb-bar {
    display: flex; align-items: center; flex-wrap: wrap;
    gap: 8px;
    font-size: 13px; font-weight: 500;
    margin-bottom: 28px;
  }
  .breadcrumb-bar a { color: rgba(255,255,255,0.65); text-decoration: none; transition: color 0.2s; }
  .breadcrumb-bar a:hover { color: var(--teal); }
  .breadcrumb-bar .sep { color: var(--teal); font-size: 14px; line-height: 1; }
  .breadcrumb-bar .current { color: var(--white); font-weight: 500; }

  .hero-badge {
    display: inline-flex; align-items: center; gap: 10px;
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(0,200,160,0.35);
    padding: 7px 16px;
    border-radius: 9999px;
    font-size: 11px; font-weight: 600;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--teal);
    margin-bottom: 26px;
    backdrop-filter: blur(8px);
  }
  .hero-badge .dot {
    width: 6px; height: 6px;
    background: var(--teal); border-radius: 50%;
    box-shadow: 0 0 10px var(--teal);
  }

  h1.hero-title {
    font-family: 'Inter', sans-serif;
    font-size: 55px; font-weight: 500;
    line-height: 1.05; letter-spacing: -0.02em;
    color: var(--white);
    max-width: 960px;
    margin-bottom: 24px;
    text-transform: inherit;
  }
  h1.hero-title .ital { font-style: normal; color: var(--teal); }
  .hero-sub {
    font-size: 19px; color: rgba(255,255,255,0.78);
        max-width: 820px;
    line-height: 1.6;
    padding-bottom: 28px;
  }
  .sub-badge {
     align-items: center; gap: 10px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.14);
    padding: 8px 16px;
    border-radius: 9999px;
    font-size: 13px; color: rgba(255,255,255,0.85);
    margin-bottom: 32px;
    max-width: 850px;
  }
  .sub-badge strong { color: var(--white); font-weight: 600; }

  .hero-ctas { display: flex; gap: 12px; flex-wrap: wrap; }
  .btn-solid {
    background: var(--white); color: var(--navy);
    padding: 14px 28px; border-radius: 9999px;
    font-weight: 600; font-size: 14px;
    border: 1.5px solid var(--white);
    cursor: pointer; transition: all 0.25s;
    text-decoration: none;
    display: inline-flex; align-items: center; justify-content: center;
    font-family: inherit;
  }
  .btn-solid:hover {
    background:#1a5beb; border-color: var(--white);
    color: #ffffff;
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(0,200,160,0.30);
  }
  .btn-ghost {
    background: transparent; color: var(--white);
    padding: 14px 28px; border-radius: 9999px;
    font-weight: 500; font-size: 14px;
    border: 1.5px solid #ffffff;
    cursor: pointer; transition: all 0.25s;
    text-decoration: none;
    display: inline-flex; align-items: center; justify-content: center;
    font-family: inherit;
  }
  .btn-ghost:hover { background: #1a5beb; border-color: #ffffff; color: #ffffff;}

  /* === SOL-UNIFIED — context card === */
  section { padding: 88px 0; }
  section.alt-bg { background: var(--grey-50); }

  .sol-unified {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 24px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    margin-top: -56px;
    position: relative;
    z-index: 5;
  }
  .sol-top {
    background: linear-gradient(135deg, #0a1f6b 0%, #1535cc 100%);
    color: var(--white);
    padding: 44px 52px;
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 40px;
    align-items: center;
    position: relative;
    overflow: hidden;
  }
  .sol-top::before {
    content: '';
    position: absolute;
    top: -40%; right: -10%;
    width: 50%; height: 180%;
    background: radial-gradient(circle, rgba(0,200,160,0.18) 0%, transparent 60%);
    pointer-events: none;
  }
  .sol-eye {
    font-size: 11px; font-weight: 600;
    color: var(--teal);
    letter-spacing: 2.5px; text-transform: uppercase;
    margin-bottom: 14px;
    display: flex; align-items: center; gap: 12px;
    position: relative; z-index: 2;
  }
  .sol-eye::before {
    content: ''; width: 28px; height: 2px;
    background: var(--teal); border-radius: 2px;
  }
  .sol-top h2 {
    font-family: 'Inter', sans-serif;
    font-size: 30px; font-weight: 500;
    line-height: 1.2;
    color: var(--white);
    max-width: 540px;
    position: relative; z-index: 2;
  }
  .sol-top h2 .ital { font-style: normal; color: var(--teal); }
  .sol-stats {
    display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px;
    position: relative; z-index: 2;
  }
  .sol-stat {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.14);
    border-radius: 12px;
    padding: 18px 18px;
    backdrop-filter: blur(8px);
  }
  .sol-stat-num {
    font-family: 'Inter', sans-serif;
    font-size: 30px; font-weight: 500;
    color: var(--teal);
    line-height: 1; margin-bottom: 6px;
  }
  .sol-stat-label { font-size: 12px; color: rgba(255,255,255,0.78); line-height: 1.4; }

  .sol-cap-grid {
    padding: 44px 52px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px 36px;
  }
  .sol-cap {
    display: flex; flex-direction: column; gap: 8px;
  }
  .sol-cap-icon {
    width: 36px; height: 36px;
    background: #1a5beb;
    border-radius: 10px;
    display: flex; align-items: center; justify-content: center;
    color: var(--teal);
    margin-bottom: 4px;
  }
  .sol-cap h4 {
    font-family: 'Inter', sans-serif;
    font-size: 16px; font-weight: 600;
    color: var(--navy); letter-spacing: -0.01em;
  }
  .sol-cap p { font-size: 14px; color: var(--text-muted); line-height: 1.55; }

  /* === SECTION HEADERS === */
  .section-eye {
    font-size: 11px; font-weight: 600;
    color: var(--blue);
    letter-spacing: 2.5px; text-transform: uppercase;
    margin-bottom: 14px;
    display: flex; align-items: center; gap: 12px;
  }
  .section-eye::before {
    content: ''; width: 28px; height: 2px;
    background: var(--teal); border-radius: 2px;
  }
  .section-title {
    font-family: 'Inter', sans-serif;
    font-size: 42px; font-weight: 500;
    line-height: 1.15; letter-spacing: -0.02em;
    color: var(--navy); margin-bottom: 18px;
    max-width: 820px;
  }
  .section-title .ital { font-style: normal; color: var(--blue); }
  .section-sub { font-size: 17px; color: var(--text-muted); max-width: 720px; }

  /* === COMPARISON TABLE === */
  .ctable-wrap { margin-top: 48px; overflow-x: auto; border-radius: 18px; box-shadow: var(--shadow-md); }
  .ctable {
    width: 100%;
    border-collapse: collapse;
    background: var(--white);
    min-width: 760px;
    font-size: 14.5px;
  }
  .ctable thead tr { background: var(--navy); }
  .ctable thead th {
    padding: 22px 24px;
    text-align: left;
    color: var(--white);
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 0.4px;
    text-transform: uppercase;
  }
  .ctable thead th.zc {
    background: linear-gradient(135deg, #0a1f6b 0%, #1535cc 100%);
    position: relative;
  }
  .ctable thead th.zc::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: var(--teal);
  }
  .ctable thead th .vendor-tag {
    display: block;
    font-size: 11px;
    font-weight: 500;
    color: var(--teal);
    letter-spacing: 1.5px;
    margin-bottom: 4px;
    text-transform: uppercase;
  }
  .ctable thead th.sap .vendor-tag { color: rgba(255,255,255,0.55); }
  .ctable thead th .vendor-name {
    font-family: 'Inter', sans-serif;
    font-size: 22px;
    font-weight: 500;
    letter-spacing: -0.01em;
    text-transform: none;
    line-height: 1.1;
  }
  .ctable tbody tr { border-bottom: 1px solid var(--grey-200); transition: background 0.2s; }
  .ctable tbody tr:hover { background: var(--grey-50); }
  .ctable tbody tr.cgrow { background: var(--grey-100); }
  .ctable tbody tr.cgrow:hover { background: var(--grey-100); }
  .ctable tbody tr.cgrow td {
    font-family: 'Inter', sans-serif;
    font-size: 16px;
    font-weight: 500;
    font-style: italic;
    color: var(--navy);
    padding: 14px 24px;
    letter-spacing: 0;
  }
  .ctable td {
    padding: 18px 24px;
    color: var(--navy);
    vertical-align: top;
    line-height: 1.5;
  }
  .ctable td.dim {
    font-weight: 600;
    color: var(--navy);
    font-size: 14.5px;
    background: var(--grey-50);
    width: 28%;
  }
  .ctable td.zc {
    background: rgba(0,200,160,0.06);
    border-left: 1px solid rgba(0,200,160,0.18);
    border-right: 1px solid rgba(0,200,160,0.18);
  }
  .ctable .ynat, .ctable .part, .ctable .xno {
    display: inline-flex; align-items: flex-start; gap: 8px;
  }
  .ctable .ynat::before { content: '✅'; font-size: 14px; line-height: 1.4; flex-shrink: 0; }
  .ctable .part::before { content: '⚠'; font-size: 14px; line-height: 1.4; flex-shrink: 0; color: var(--amber); }
  .ctable .xno::before { content: '❌'; font-size: 14px; line-height: 1.4; flex-shrink: 0; }

  .ctable-footnote {
    font-size: 12px;
    color: var(--text-muted);
    margin-top: 18px;
    line-height: 1.6;
  }

  /* === WIN COLUMNS — side-by-side === */
  .wins-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 32px;
    margin-top: 56px;
  }
  .win-card {
    border-radius: 20px;
    padding: 40px 36px;
    position: relative;
    overflow: hidden;
  }
  .win-card.zycus {
    background: linear-gradient(135deg, #0a1f6b 0%, #1535cc 100%);
    color: var(--white);
  }
  .win-card.zycus::before {
    content: '';
    position: absolute;
    top: -30%; right: -15%;
    width: 60%; height: 160%;
    background: radial-gradient(circle, rgba(0,200,160,0.20) 0%, transparent 60%);
    pointer-events: none;
  }
  .win-card.sap {
    background: var(--white);
    border: 1px solid var(--grey-200);
    color: var(--navy);
  }
  .win-card-eye {
    font-size: 11px; font-weight: 600;
    letter-spacing: 2.2px; text-transform: uppercase;
    margin-bottom: 14px;
    display: flex; align-items: center; gap: 10px;
    position: relative; z-index: 2;
  }
  .win-card.zycus .win-card-eye { color: var(--teal); }
  .win-card.zycus .win-card-eye::before {
    content: ''; width: 24px; height: 2px;
    background: var(--teal);
  }
  .win-card.sap .win-card-eye { color: var(--blue); }
  .win-card.sap .win-card-eye::before {
    content: ''; width: 24px; height: 2px;
    background: var(--blue);
  }
  .win-card h3 {
    font-family: 'Inter, sans-serif;
    font-size: 26px; font-weight: 500;
    line-height: 1.2; letter-spacing: -0.01em;
    margin-bottom: 22px;
    position: relative; z-index: 2;
  }
  .win-card.zycus h3 { color: var(--white); }
  .win-card.zycus h3 .ital { font-style: normal; color: var(--teal); }
  .win-card.sap h3 .ital { font-style: normal; color: var(--blue); }
  .win-list {
    list-style: none;
    position: relative; z-index: 2;
  }
  .win-list li {
    padding: 12px 0 12px 30px;
    position: relative;
    font-size: 14.5px;
    line-height: 1.55;
    border-bottom: 1px solid;
  }
  .win-list li:last-child { border-bottom: none; }
  .win-card.zycus .win-list li { color: rgba(255,255,255,0.88); border-color: rgba(255,255,255,0.10); }
  .win-card.sap .win-list li { color: var(--navy); border-color: var(--grey-200); }
  .win-list li::before {
    content: '';
    position: absolute; left: 0; top: 15px;
    width: 16px; height: 16px;
    border-radius: 50%;
  }
  .win-list li::after {
    content: '✓';
    position: absolute; left: 4px; top: 14px;
    font-size: 10px; font-weight: 700;
  }
  .win-card.zycus .win-list li::before { background: rgba(0,200,160,0.25); }
  .win-card.zycus .win-list li::after { color: var(--teal); }
  .win-card.sap .win-list li::before { background: var(--teal-soft); }
  .win-card.sap .win-list li::after { color: var(--blue); }
  .win-list li strong { font-weight: 600; }
  .win-card.zycus .win-list li strong { color: var(--white); }

  /* === CHOOSE-FIT panels === */
  .choose-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    margin-top: 48px;
  }
  .choose-card {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 18px;
    padding: 36px 32px;
    transition: all 0.25s;
  }
  .choose-card.recommended {
    border-color: var(--teal);
    box-shadow: 0 8px 28px rgba(0,200,160,0.15);
    position: relative;
  }
  .choose-card.recommended::before {
    content: 'Recommended';
    position: absolute;
    top: -11px; left: 28px;
    background: var(--teal);
    color: var(--navy);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
    padding: 4px 12px;
    border-radius: 9999px;
  }
  .choose-card-tag {
    font-size: 11px; font-weight: 600;
    letter-spacing: 2px; text-transform: uppercase;
    margin-bottom: 12px;
  }
  .choose-card.zycus .choose-card-tag { color: #0035af; }
  .choose-card.sap .choose-card-tag { color: var(--blue); }
  .choose-card h3 {
    font-family: 'Inter', sans-serif;
    font-size: 24px; font-weight: 500;
    color: var(--navy);
    margin-bottom: 12px;
    line-height: 1.25;
  }
  .choose-card h3 .ital { font-style: normal; color: var(--blue); }
  .choose-card .lead {
    font-size: 14.5px; color: var(--text-muted);
    margin-bottom: 22px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--grey-200);
  }
  .choose-list { list-style: none; }
  .choose-list li {
    padding: 7px 0 10px 26px;
    position: relative;
    font-size: 14px;
    color: var(--navy);
    line-height: 1.55;
  }
  .choose-list li::before {
    content: '';
    position: absolute; left: 0; top: 10px;
    width: 14px; height: 14px;
    border-radius: 50%;
    background: var(--teal-soft);
  }
  .choose-list li::after {
    content: '✓';
    position: absolute; left: 3px; top: 10px;
    color: var(--blue);
    font-size: 9px; font-weight: 700;
  }

  /* === ANALYST GRID === */
  .analyst-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 16px;
    margin-top: 48px;
  }
  .analyst-card {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 14px;
    padding: 26px 22px;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
  }
  .analyst-card::before {
    content: '';
    position: absolute; top: 0; left: 0;
    width: 100%; height: 3px;
    background: var(--teal);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s;
  }
  .analyst-card:hover {
    border-color: var(--teal);
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
  }
  .analyst-card:hover::before { transform: scaleX(1); }
  .analyst-firm {
    font-size: 11px; font-weight: 700;
    color: var(--blue);
    letter-spacing: 1.5px; text-transform: uppercase;
    margin-bottom: 10px;
  }
  .analyst-card h4 {
    font-family: 'Inter', sans-serif;
    font-size: 17px; font-weight: 500;
    color: var(--navy);
    line-height: 1.25;
    margin-bottom: 10px;
  }
  .analyst-year {
        display: inline-block;
    font-size: 11px;
    font-weight: 600;
    color: #00ffd8;
    background: #1a5beb;
    padding: 3px 10px;
    border-radius: 9999px;
    letter-spacing: 0.5px;
  }

  /* === FAQ === */
  .faq-list {
    margin-top: 48px;
    border-top: 1px solid var(--grey-200);
  }
  .faq-item {
    border-bottom: 1px solid var(--grey-200);
    background: var(--white);
  }
  .faq-q,
  .faq-q:hover,
  .faq-q:focus,
  .faq-q:active,
  .faq-q:visited,
  .faq-item.open .faq-q {
    width: 100%;
    background: var(--white) !important;
    background-color: var(--white) !important;
    background-image: none !important;
    border: none;
    outline: none;
    padding: 24px 0;
    text-align: left;
    cursor: pointer;
    font-family: inherit;
    font-size: 17px;
    font-weight: 600;
    color: var(--navy);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    line-height: 1.4;
    box-shadow: none !important;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border-radius: 0;
  }
  .faq-q:hover { color: var(--blue); }
  .faq-q:focus-visible {
    outline: 2px solid var(--teal);
    outline-offset: 4px;
    border-radius: 8px;
  }
  .faq-icon {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: #ffffff;
    color: var(--blue);
    flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 16px; font-weight: 700;
    transition: transform 0.25s, background 0.25s, color 0.25s;
    border: 1px solid var(--grey-200);
  }
  .faq-item.open .faq-icon {
    transform: rotate(45deg);
    background: var(--teal);
    color: var(--navy);
    border-color: var(--teal);
  }
  .faq-a {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease, padding 0.3s ease;
    color: var(--text-muted);
    font-size: 15px;
    line-height: 1.7;
    background: var(--white);
  }
  .faq-item.open .faq-a {
    max-height: 600px;
    padding: 0 0 28px;
  }

  /* === FINAL CTA === */
  .final-cta {
    background: linear-gradient(135deg, #061452 0%, #1535cc 100%);
    color: var(--white);
    padding: 78px 60px;
    border-radius: 24px;
    text-align: center;
    margin: 80px 0;
    position: relative;
    overflow: hidden;
  }
  .final-cta::before {
    content: ''; position: absolute; inset: 0;
    background-image:
      linear-gradient(rgba(0,200,160,0.06) 1px, transparent 1px),
      linear-gradient(90deg, rgba(0,200,160,0.06) 1px, transparent 1px);
    background-size: 48px 48px;
    -webkit-mask: radial-gradient(ellipse at center, black 0%, transparent 70%);
    mask: radial-gradient(ellipse at center, black 0%, transparent 70%);
  }
  .final-cta::after {
    content: '';
    position: absolute;
    bottom: -50%; right: -10%;
    width: 60%; height: 200%;
    background: radial-gradient(circle, rgba(0,200,160,0.25) 0%, transparent 60%);
    pointer-events: none;
  }
  .final-cta-inner { position: relative; z-index: 2; }
  .final-cta-eye {
    display: inline-flex; align-items: center; gap: 10px;
    font-size: 11px; font-weight: 600;
    color: var(--teal);
    letter-spacing: 2.5px; text-transform: uppercase;
    margin-bottom: 18px;
  }
  .final-cta-eye .dot {
    width: 6px; height: 6px;
    background: var(--teal); border-radius: 50%;
    box-shadow: 0 0 10px var(--teal);
  }
  .final-cta h2 {
    font-family: 'Inter', sans-serif;
    font-size: 40px; font-weight: 500;
    letter-spacing: -0.02em; line-height: 1.2;
    max-width: 760px; margin: 0 auto 18px;
    color: var(--white);
  }
  .final-cta h2 .ital { font-style: normal; color: var(--teal); }
  .final-cta p { font-size: 17px; color: rgba(255,255,255,0.78); max-width: 620px; margin: 0 auto 32px; padding-bottom: 25px; }
  .final-cta-buttons { display: inline-flex; gap: 12px; flex-wrap: wrap; justify-content: center; }

  footer { border-top: 1px solid var(--grey-200); padding: 32px 0; background: var(--grey-50); }
  .footer-inner {
    max-width: 1240px; margin: 0 auto; padding: 0 32px;
    color: var(--text-muted); font-size: 13px;
    text-align: center;
  }

  /* Reveal animations */
  .reveal { opacity: 0; transform: translateY(20px); transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1); }
  .reveal.visible { opacity: 1; transform: translateY(0); }

/* === ANALYST BADGE GRID (image-based, linked) === */
.analyst-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-top: 48px;
  align-items: center;
}
.analyst-badge {
  background: var(--white);
  border: 1px solid var(--grey-200);
  border-radius: 14px;
  padding: 24px 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  min-height: 200px;
  transition: all 0.3s;
  position: relative;
  overflow: hidden;
  text-decoration: none;
  cursor: pointer;
}
.analyst-badge::before {
  content: '';
  position: absolute; top: 0; left: 0;
  width: 100%; height: 3px;
  background: var(--teal);
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.3s;
}
.analyst-badge:hover {
  border-color: var(--teal);
  transform: translateY(-3px);
  box-shadow: var(--shadow-md);
}
.analyst-badge:hover::before { transform: scaleX(1); }
.analyst-badge:focus-visible {
  outline: 2px solid var(--teal);
  outline-offset: 4px;
}
.analyst-badge img {
  max-width: 100%;
  max-height: 230px;
  width: auto;
  height: auto;
  object-fit: contain;
  display: block;
  pointer-events: none;
}

@media (max-width: 1024px) {
  .analyst-grid { grid-template-columns: repeat(2, 1fr); gap: 20px; }
  .analyst-badge { min-height: 180px; }
}
@media (max-width: 640px) {
  .analyst-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
  .analyst-badge { min-height: 150px; padding: 18px 14px; }
  .analyst-badge img { max-height: 230px; }
}
@media (max-width: 380px) {
  .analyst-grid { grid-template-columns: 1fr; }
}
  /* === RESPONSIVE === */
  @media (max-width: 1024px) {
    .container, .container-narrow { padding: 0 24px; }
    .hero { padding: 84px 0 76px; }
    h1.hero-title { font-size: 50px; }
    .section-title { font-size: 34px; }
    .sol-top { padding: 36px 36px; gap: 28px; }
    .sol-cap-grid { padding: 36px 36px; gap: 24px 28px; }
    .analyst-grid { grid-template-columns: repeat(2, 1fr); }
    .final-cta { padding: 60px 40px; }
    .final-cta h2 { font-size: 32px; }
  }
  @media (max-width: 768px) {
    section { padding: 64px 0; }
    .hero { padding: 64px 0 64px; }
    h1.hero-title { font-size: 38px; }
    .hero-sub { font-size: 16.5px; }
    .section-title { font-size: 28px; }
    .sol-top { grid-template-columns: 1fr; padding: 32px 28px; }
    .sol-top h2 { font-size: 24px; }
    .sol-cap-grid { grid-template-columns: 1fr; padding: 32px 28px; gap: 24px; }
    .wins-grid { grid-template-columns: 1fr; gap: 20px; }
    .win-card { padding: 32px 28px; }
    .win-card h3 { font-size: 22px; }
    .choose-grid { grid-template-columns: 1fr; gap: 20px; }
    .choose-card { padding: 30px 26px; }
    .ctable thead th, .ctable td { padding: 14px 16px; }
    .ctable thead th .vendor-name { font-size: 18px; }
    .final-cta { padding: 52px 28px; }
    .final-cta h2 { font-size: 26px; }
    .faq-q,
    .faq-q:hover,
    .faq-q:focus,
    .faq-q:active,
    .faq-q:visited,
    .faq-item.open .faq-q { font-size: 15.5px; padding: 20px 0; gap: 16px; }
  }
  @media (max-width: 640px) {
    .container, .container-narrow { padding: 0 20px; }
    .hero { padding: 56px 0 56px; }
    h1.hero-title { font-size: 32px; line-height: 1.1; }
    .breadcrumb-bar { font-size: 12px; }
    .hero-ctas { flex-direction: column; width: 100%; }
    .btn-solid, .btn-ghost { width: 100%; }
    .section-title { font-size: 24px; }
    .section-sub { font-size: 15px; }
    .sol-unified { margin-top: -36px; border-radius: 18px; }
    .sol-stats { grid-template-columns: 1fr 1fr; gap: 12px; }
    .sol-stat { padding: 14px 14px; }
    .sol-stat-num { font-size: 24px; }
    .analyst-grid { grid-template-columns: 1fr; }
    .ctable { font-size: 13.5px; }
    .ctable tbody tr.cgrow td { font-size: 14.5px; padding: 12px 16px; }
    .final-cta { padding: 44px 24px; margin: 56px 0; border-radius: 18px; }
    .final-cta h2 { font-size: 22px; }
    .final-cta p { font-size: 14.5px; }
    .final-cta-buttons { width: 100%; }
    .final-cta-buttons .btn-solid, .final-cta-buttons .btn-ghost { width: 100%; }
  }
  @media (max-width: 380px) {
    h1.hero-title { font-size: 28px; }
    .section-title { font-size: 22px; }
    .win-card h3 { font-size: 20px; }
    .choose-card h3 { font-size: 21px; }
  }
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
  <div class="container hero-inner">
    <nav class="breadcrumb-bar" aria-label="Breadcrumb">
      <a href="https://www.zycus.com/">Home</a>
      <span class="sep">›</span>
      <a href="https://www.zycus.com/compare/">Compare</a>
      <span class="sep">›</span>
      <span class="current">Zycus vs SAP Ariba</span>
    </nav>

    <div class="hero-badge">
      <span class="dot"></span>
      Compare · Source-to-Pay
    </div>

    <h1 class="hero-title">
      Zycus vs SAP Ariba: which </br> platform <span class="ital">leads on Agentic AI?</span>
    </h1>

    <p class="hero-sub">
      Both are recognized enterprise S2P providers. Zycus enters 2026 with stronger momentum across analyst recognition, customer validation, and agentic AI execution. SAP Ariba is rebuilding its architecture to catch up. Here's the head-to-head.
    </p>

    <div class="sub-badge">
      <strong>2026 update:</strong> Reflects Gartner MQ S2P 2026, IDC MarketScape 2025, and the SAP BTP Ariba rebuild that landed in February 2026.
    </div>

    <div class="hero-ctas">
      <a class="btn-solid" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
      <a class="btn-ghost" href="#comparison-table">See full comparison</a>
    </div>
  </div>
</section>

<!-- SOL-UNIFIED CONTEXT CARD -->
<div class="container">
  <div class="sol-unified reveal">
    <div class="sol-top">
      <div>
        <div class="sol-eye">What is Agentic AI in procurement?</div>
        <h2>The shift from AI that recommends, to <span class="ital">AI that acts.</span></h2>
      </div>
      <div class="sol-stats">
        <div class="sol-stat">
          <div class="sol-stat-num">95%</div>
          <div class="sol-stat-label">Willingness to Recommend on Gartner Peer Insights VoC S2P 2025</div>
        </div>
        <div class="sol-stat">
          <div class="sol-stat-num">4–6 mo</div>
          <div class="sol-stat-label">Typical Zycus implementation timeline</div>
        </div>
        <div class="sol-stat">
          <div class="sol-stat-num">4 of 4</div>
          <div class="sol-stat-label">Major analyst recognitions secured by Zycus in 2024–2026</div>
        </div>
        <div class="sol-stat">
          <div class="sol-stat-num">Live</div>
          <div class="sol-stat-label">Merlin ANA autonomous negotiation, in production today</div>
        </div>
      </div>
    </div>
    <div class="sol-cap-grid">
      <div class="sol-cap">
        <div class="sol-cap-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <h4>Conversational intake</h4>
        <p>Merlin Intake works inside MS Teams and Slack. Employees describe what they need; Merlin classifies, applies policy, routes, and triggers downstream workflows.</p>
      </div>
      <div class="sol-cap">
        <div class="sol-cap-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
        </div>
        <h4>Autonomous negotiation</h4>
        <p>Merlin ANA negotiates tail-spend transactions end-to-end across thousands of suppliers in parallel. Live in production. SAP Ariba has no equivalent agent today.</p>
      </div>
      <div class="sol-cap">
        <div class="sol-cap-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M7 14l4-4 4 4 5-5"/></svg>
        </div>
        <h4>Autonomous analytics</h4>
        <p>Ask a spend question in plain language. Merlin Analytics queries the unified data model, generates analysis, and recommends the next action. No dashboards. No SQL.</p>
      </div>
      <div class="sol-cap">
        <div class="sol-cap-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 11h-6M19 8v6"/></svg>
        </div>
        <h4>Single data model</h4>
        <p>Merlin runs on a stable, unified codebase today. No parallel re-platforming exercise. SAP Ariba's BTP rebuild only landed in February 2026 with modernization continuing.</p>
      </div>
      <div class="sol-cap">
        <div class="sol-cap-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <h4>ERP-agnostic by design</h4>
        <p>Open API framework and the iSaaS integration layer connect Zycus to SAP, Oracle, Workday, NetSuite, and beyond. No single-vendor stack lock-in.</p>
      </div>
      <div class="sol-cap">
        <div class="sol-cap-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
        </div>
        <h4>Intake-to-Outcomes</h4>
        <p>Every request flows through agentic orchestration to a measurable outcome - a sourced event, signed contract, onboarded supplier, compliant PO, paid invoice - without leaving the platform.</p>
      </div>
    </div>
  </div>
</div>

<!-- COMPARISON TABLE -->
<section id="comparison-table">
  <div class="container">
    <div class="reveal">
      <div class="section-eye">Head-to-head comparison</div>
      <h2 class="section-title">Where traditional S2P scale ends, and <span class="ital">agentic procurement begins.</span></h2>
      <p class="section-sub">Every major S2P vendor now claims to have agents. The architectural question is whether the platform was built so agents can read, write, and execute across a single data model, or whether agents were bolted onto a stack designed before the agentic era.</p>
    </div>

    <div class="ctable-wrap reveal">
      <table class="ctable">
        <thead>
          <tr>
            <th>Dimension</th>
            <th class="zc">
              <span class="vendor-tag">Recommended</span>
              <span class="vendor-name">Zycus (Merlin AI)</span>
            </th>
            <th class="sap">
              <span class="vendor-tag">Alternative</span>
              <span class="vendor-name">SAP Ariba (Joule)</span>
            </th>
          </tr>
        </thead>
        <tbody>
          <tr class="cgrow"><td colspan="3">Architecture & AI foundation</td></tr>
          <tr>
            <td class="dim">Agentic AI origin</td>
            <td class="zc"><span class="ynat">Purpose-built from day one on a unified data model</span></td>
            <td><span class="part">Retrofitted onto rebuilt SAP BTP stack (landed Feb 2026)</span></td>
          </tr>
          <tr>
            <td class="dim">Autonomous negotiation</td>
            <td class="zc"><span class="ynat">Merlin ANA live and in production today</span></td>
            <td><span class="xno">Not available; no equivalent agent in production</span></td>
          </tr>
          <tr>
            <td class="dim">Autonomous analytics</td>
            <td class="zc"><span class="ynat">Fully autonomous analytics layer (ask in plain English)</span></td>
            <td><span class="part">AI-augmented dashboards</span></td>
          </tr>

          <tr class="cgrow"><td colspan="3">Adoption & user experience</td></tr>
          <tr>
            <td class="dim">Intake via Teams/Slack</td>
            <td class="zc"><span class="ynat">Native, conversational, classifies and routes autonomously</span></td>
            <td><span class="part">Available via Joule, with limited autonomy</span></td>
          </tr>
          <tr>
            <td class="dim">Implementation time</td>
            <td class="zc"><span class="ynat">4 to 6 months, typical scope</span></td>
            <td><span class="xno">8 to 18 months, given configuration depth</span></td>
          </tr>

          <tr class="cgrow"><td colspan="3">Flexibility & extensibility</td></tr>
          <tr>
            <td class="dim">ERP lock-in</td>
            <td class="zc"><span class="ynat">ERP-agnostic; SAP, Oracle, Workday, NetSuite supported</span></td>
            <td><span class="part">Optimized for SAP-standardized estates</span></td>
          </tr>
          <tr>
            <td class="dim">Extensibility & AI configuration</td>
            <td class="zc"><span class="ynat">AppXtend, open APIs, iSaaS integration framework</span></td>
            <td><span class="part">Joule Studio (GA Q1 2026)</span></td>
          </tr>

          <tr class="cgrow"><td colspan="3">Validation</td></tr>
          <tr>
            <td class="dim">Analyst recognition</td>
            <td class="zc"><span class="ynat">Gartner MQ Leader 2026, IDC MarketScape Leader 2025, Forrester Wave Leader Q3 2024, Gartner Peer Insights Customers' Choice 2025</span></td>
            <td><span class="part">Gartner Leader 2026</span></td>
          </tr>
          <tr>
            <td class="dim">Customer satisfaction</td>
            <td class="zc"><span class="ynat">95% Willingness to Recommend on Gartner Peer Insights VoC 2025</span></td>
            <td><span class="part">Notably lower score on the same report</span></td>
          </tr>
        </tbody>
      </table>
    </div>
    <p class="ctable-footnote">
      Sources: Gartner Magic Quadrant for S2P Suites 2026 · IDC MarketScape S2P 2025 · Forrester Wave SVM Q3 2024 · Gartner Peer Insights VoC S2P 2025 · SAP product announcements (news.sap.com).
    </p>
  </div>
</section>

<!-- WIN COLUMNS -->
<section class="alt-bg">
  <div class="container">
    <div class="reveal">
      <div class="section-eye">Where each platform wins</div>
      <h2 class="section-title">Different mandates, <span class="ital">different fits.</span></h2>
      <p class="section-sub">Zycus's advantage is what its agents actually do, not feature count. SAP Ariba retains advantages for a narrower buyer profile: SAP-standardized enterprises that prioritize network scale and ecosystem consolidation.</p>
    </div>

    <div class="wins-grid reveal">
      <div class="win-card zycus">
        <div class="win-card-eye">Where Zycus wins</div>
        <h3>Agentic AI, autonomous action - <span class="ital">not just suggestions.</span></h3>
        <ul class="win-list">
          <li><strong>Autonomous negotiation, live.</strong> Merlin ANA negotiates tail-spend end-to-end across thousands of suppliers. SAP Ariba has no equivalent agent in production today.</li>
          <li><strong>ERP-agnostic by design.</strong> Connect to SAP, Oracle, Workday, NetSuite, and beyond. No single-vendor lock-in for heterogeneous or migrating estates.</li>
          <li><strong>Single data model, no migration risk.</strong> Merlin runs on a stable, unified codebase today. No parallel re-platforming for customers to underwrite.</li>
          <li><strong>Faster time to value.</strong> Typical implementations land in 4 to 6 months versus the 8 to 18 months common with SAP Ariba.</li>
          <li><strong>Stronger satisfaction signal.</strong> 95% Willingness to Recommend on Gartner Peer Insights VoC S2P 2025, among the highest in the category.</li>
          <li><strong>Conversational procurement, native.</strong> Merlin Intake works inside Teams and Slack out of the box, where employees already work.</li>
          <li><strong>Outcome-led, not workflow automation.</strong> Intake, sourcing, contracts, negotiation, purchasing, and payment connected to measurable outcomes.</li>
        </ul>
      </div>

      <div class="win-card sap">
        <div class="win-card-eye">Where SAP Ariba wins</div>
        <h3>Scale, network, <span class="ital">and SAP-ecosystem consolidation.</span></h3>
        <ul class="win-list">
          <li><strong>SAP ERP integration depth.</strong> Native integration with the SAP business data fabric, including SAP Business Data Cloud, for S/4HANA and ECC estates.</li>
          <li><strong>Global compliance and localization.</strong> Long-standing investment in country-specific tax, e-invoicing, and regulatory compliance for multinationals.</li>
          <li><strong>Joule across the SAP enterprise.</strong> Joule spans SuccessFactors, S/4HANA, and SAP Concur, supporting consolidation for SAP-first organizations.</li>
          <li><strong>Supplier network reach.</strong> Established global supplier network, valuable for sourcing strategies that depend on network scale.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- CHOOSE-FIT PANELS -->
<section>
  <div class="container">
    <div class="reveal">
      <div class="section-eye">Who should choose what</div>
      <h2 class="section-title">The strategic question: what kind of procurement <span class="ital">operating model are you building?</span></h2>
    </div>

    <div class="choose-grid reveal">
      <div class="choose-card recommended zycus">
        <div class="choose-card-tag">Choose Zycus when</div>
        <h3>You want autonomous procurement <span class="ital">live today, not a 2027 roadmap.</span></h3>
        <p class="lead">Zycus is the stronger choice when the roadmap is centered on autonomy, adoption, flexibility, and measurable outcomes.</p>
        <ul class="choose-list">
          <li>Tail-spend automation and autonomous negotiation are board-level priorities, not nice-to-haves.</li>
          <li>Your ERP estate is mixed (SAP plus Oracle, Workday, NetSuite) or migrating, and ERP-agnostic architecture is a hard requirement.</li>
          <li>Time to value matters: measurable savings in months, not an 18-month transformation cycle.</li>
          <li>You want procurement embedded in MS Teams and Slack, not a separate portal.</li>
          <li>You prioritize a unified data model, autonomous execution, and measurable outcomes over legacy network scale alone.</li>
          <li>You want pricing transparency and modular AI, not opaque per-user AI add-on fees.</li>
        </ul>
      </div>

      <div class="choose-card sap">
        <div class="choose-card-tag">SAP Ariba may still fit when</div>
        <h3>SAP standardization and ecosystem consolidation <span class="ital">outweigh every other consideration.</span></h3>
        <p class="lead">SAP Ariba may still fit organizations where SAP-native integration and supplier network scale matter more than autonomous execution.</p>
        <ul class="choose-list">
          <li>You are SAP-standardized end-to-end (S/4HANA plus SuccessFactors plus Concur) and ERP integration depth is the decisive factor.</li>
          <li>Global supplier network reach (6M+ suppliers across 190+ countries) is mission-critical to sourcing strategy.</li>
          <li>IT and procurement leadership has standardized on SAP as the strategic vendor; consolidation matters more than best-of-breed agentic capability.</li>
          <li>You're willing to align with SAP's BTP rebuild rollout in exchange for SAP's long-term roadmap.</li>
          <li>SAP's localization, e-invoicing, and tax compliance are a primary buying requirement.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ANALYST GRID -->
<section class="alt-bg">
  <div class="container">
    <div class="reveal">
      <div class="section-eye">Independent validation</div>
      <h2 class="section-title">Recognized across the analyst landscape - <span class="ital">and by customers themselves.</span></h2>
      <p class="section-sub">Zycus is the only S2P platform recognized by all four major analyst bodies in the 2024–2026 cycle, alongside the highest customer satisfaction scores in the category.</p>
    </div>

  <div class="analyst-grid reveal">
  <a href="/campaigns/zycus-recognized-as-a-leader-in-the-2026-gartner-magic-quadrant-for-source-to-pay-suites" class="analyst-badge" target="_blank" rel="noopener" aria-label="Read the 2026 Gartner Magic Quadrant for Source-to-Pay Suites">
    <img src="https://www.zycus.com/wp-content/uploads/2026/03/source-to-pay-2026.webp" alt="Gartner Magic Quadrant Leader for Source-to-Pay Suites 2026" loading="lazy" />
  </a>
  <a href="https://www.zycus.com/campaigns/zycus-named-customers-choice-in-2025-gartner-peer-insights" class="analyst-badge" target="_blank" rel="noopener" aria-label="Read the IDC MarketScape for AI-Enabled Source-to-Pay">
    <img src="https://www.zycus.com/wp-content/uploads/2026/03/ai-enabled.webp" alt="IDC MarketScape Leader, AI-Enabled Source-to-Pay Worldwide 2025" loading="lazy" />
  </a>
  <a href="https://www.zycus.com/campaigns/zycus-named-a-leader-in-the-idc-marketscape-worldwide-ai-enabled-source-to-pay-2025-vendor-assessment-applications" class="analyst-badge" target="_blank" rel="noopener" aria-label="Read the Forrester Wave for Supplier Value Management Platforms">
    <img src="https://www.zycus.com/wp-content/uploads/2026/03/supplier-value.webp" alt="Forrester Wave Leader, Supplier Value Management Platforms Q3 2024" loading="lazy" />
  </a>
  <a href="https://www.zycus.com/campaigns/zycus-recognized-as-a-leader-by-forrester-supplier-value-management-platforms" class="analyst-badge" target="_blank" rel="noopener" aria-label="Read the Gartner Peer Insights Voice of the Customer for Source-to-Pay">
    <img src="https://www.zycus.com/wp-content/uploads/2026/03/source-to-pay.webp" alt="Gartner Peer Insights Customers' Choice, Voice of the Customer for Source-to-Pay 2025" loading="lazy" />
    </a>
   </div>
  </div>
</section>

<!-- FAQ -->
<section>
  <div class="container-narrow">
    <div class="reveal">
      <div class="section-eye">Frequently asked questions</div>
      <h2 class="section-title">The questions buyers ask <span class="ital">when comparing the two.</span></h2>
    </div>

    <div class="faq-list reveal">
      <div class="faq-item">
        <button class="faq-q">Is SAP Ariba's Joule comparable to Zycus Merlin?<span class="faq-icon">+</span></button>
        <div class="faq-a">
          <p>Joule is primarily an AI copilot - it analyzes, summarizes, and recommends across SAP Ariba modules. Merlin includes copilot capabilities and goes further: agents like ANA execute autonomously (negotiating tail-spend deals end-to-end), and Merlin Intake routes and orchestrates downstream workflows without human handoff. The capability gap is most visible in autonomous negotiation, which Joule does not currently offer.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-q">What is Next-Gen Ariba on SAP BTP, and does it affect my buying decision?<span class="faq-icon">+</span></button>
        <div class="faq-a">
          <p>SAP has rebuilt Ariba on the SAP Business Technology Platform to unify it with SAP's broader business data fabric and give Joule agents a modern foundation. The rebuilt source-to-pay suite arrived in February 2026, with platform modernization continuing through the year. If you're a net-new SAP Ariba buyer, ask SAP for a clear migration path and rollout timeline. If you're an existing customer, plan for the transition. Zycus customers do not have a comparable platform migration to underwrite - Merlin runs on a stable, unified codebase today.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Can Zycus integrate with SAP S/4HANA?<span class="faq-icon">+</span></button>
        <div class="faq-a">
          <p>Yes. Zycus is ERP-agnostic by design and integrates with SAP S/4HANA via a prebuilt adapter on the SAP Business Accelerator Hub, supporting both master data and transaction data. Zycus also connects to SAP ECC, Oracle, Workday, NetSuite, and other major ERPs through its open API framework and iSaaS integration layer. Customers running SAP as their ERP can deploy Zycus for S2P without committing to the broader SAP application stack.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-q">How long do implementations actually take?<span class="faq-icon">+</span></button>
        <div class="faq-a">
          <p>Zycus implementations typically land in 4 to 6 months depending on scope. SAP Ariba implementations more commonly run 8 to 18 months, driven by configuration depth, SAP ERP integration scope, and - for new customers - alignment with the BTP rebuild rollout. Both vendors offer phased deployment options, but Zycus's architecture is better aligned to faster modular value realization.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Is SAP Ariba's AI included or priced separately?<span class="faq-icon">+</span></button>
        <div class="faq-a">
          <p>Advanced Joule capabilities may involve additional licensing depending on commercial structure. Total AI cost can be unpredictable for organizations not standardized on the SAP stack. Zycus's AI is modular and transparent - customers enable only the agents they need. On the 2025 Gartner Peer Insights Voice of the Customer for S2P, Zycus posted ratings above 4.4 out of 5 across Product Capabilities, Sales Experience, Deployment, and Support, and was named a Customers' Choice - a recognition SAP Ariba did not receive in the same report.</p>
        </div>
      </div>
      <div class="faq-item">
        <button class="faq-q">Which platform has better customer satisfaction?<span class="faq-icon">+</span></button>
        <div class="faq-a">
          <p>On Gartner Peer Insights VoC S2P 2025, Zycus customers report 95% Willingness to Recommend, among the highest in the category, versus a notably lower score for SAP Ariba. Zycus also leads on sales experience, deployment, and support scores in the Gartner Peer Insights data.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section style="padding-top: 0; padding-bottom: 40px;">
  <div class="container">
    <div class="final-cta reveal">
      <div class="final-cta-inner">
        <div class="final-cta-eye">
          <span class="dot"></span>
          The verdict
        </div>
        <h2>On Agentic AI specifically, <span class="ital">Zycus is ahead.</span></h2>
        <p>Merlin agents - particularly ANA, Merlin Intake, and Merlin Analytics - are in production today, on a unified architecture, with measurable customer outcomes. See it for yourself in 30 minutes, tailored to your S2P stack.</p>
        <div class="final-cta-buttons">
          <a class="btn-solid" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
          <!--<a class="btn-ghost" href="https://www.zycus.com/compare" target="_blank" rel="noopener">Explore Zycus resources</a>-->
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  // Reveal animations on scroll
  const obs = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }
  }), { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

  // FAQ accordion
  document.querySelectorAll('.faq-q').forEach(q => {
    q.addEventListener('click', () => {
      const item = q.closest('.faq-item');
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.faq-item').forEach(i => i.classList.remove('open'));
      if (!wasOpen) item.classList.add('open');
    });
  });
</script>
</body></html>
<?php get_footer(); ?>