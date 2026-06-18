<?php
/*
Template Name: Use Cases - Hub
Description: Custom page template for Zycus Use Cases hub/listing
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Use Cases | Zycus</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  :root {
    /* === ZYCUS BRAND COLORS === */
    --navy: #0e2356;
    --navy-deepest: #001142;
    --navy-soft: #0a2470;
    --blue: #0036B0;
    --blue-mid: #2461db;
    --teal: #00F3FF;
    --teal-deep: #00C4CC;
    --teal-soft: #d9fbfd;
    --teal-tint: #ecfeff;
    --purple: #6B5BFF;
    --purple-soft: #EFE9FF;
    --amber: #F59E0B;
    --amber-soft: #FEF3C7;
    --white: #FFFFFF;
    --grey-50: #FAFBFC;
    --grey-100: #F4F6F9;
    --grey-200: #E6EAF0;
    --grey-300: #CDD4DF;
    --grey-500: #6B7689;
    --grey-700: #3D4659;
    --text: #001a5e;
    --text-muted: #5A6478;
    --shadow-sm: 0 1px 3px rgba(0,26,94,0.06);
    --shadow-md: 0 4px 16px rgba(0,26,94,0.08);
    --shadow-lg: 0 16px 48px rgba(0,26,94,0.10);
    --shadow-teal: 0 8px 24px rgba(0,243,255,0.22);
    --gradient-brand: linear-gradient(135deg, #2461db, #00F3FF);
  }
  html { scroll-behavior: smooth; }
  body { font-family: 'Inter', system-ui, sans-serif; background: var(--grey-50); color: var(--text); line-height: 1.6; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
  .container { max-width: 1320px; margin: 0 auto; padding: 0 32px; }

  /* === NAV === */
  nav.topbar { position: sticky; top: 0; z-index: 100; background: rgba(255,255,255,0.92); backdrop-filter: blur(14px); border-bottom: 1px solid var(--grey-200); }
  .nav-inner { max-width: 1320px; margin: 0 auto; padding: 18px 32px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
  .logo {
    display: inline-flex; align-items: center;
    text-decoration: none;
    line-height: 0;
  }
  .logo img {
    height: 32px;
    width: auto;
    display: block;
  }
  .nav-links { display: flex; gap: 36px; font-size: 14px; font-weight: 500; }
  .nav-links a { color: var(--grey-700); text-decoration: none; padding: 6px 0; position: relative; }
  .nav-links a.active { color: var(--navy); }
  .nav-links a.active::after { content: ''; position: absolute; bottom: -22px; left: 0; right: 0; height: 3px; background: var(--teal); border-radius: 2px; }
  .btn-cta-nav {
    background: transparent; color: #0036b0;
    padding: 11px 22px; border-radius: 9999px;
    font-weight: 500; font-size: 13px;
    border: 1.5px solid #0035af;
    cursor: pointer; font-family: inherit; transition: all 0.2s;
    white-space: nowrap;
    text-decoration: none;
    display: inline-flex; align-items: center; justify-content: center;
  }
  .btn-cta-nav:hover { background: var(--blue); color: var(--white); border-color: var(--blue); transform: translateY(-1px); }
  .nav-toggle {
    display: none;
    background: transparent; border: none;
    width: 40px; height: 40px;
    cursor: pointer;
    color: #0036b0;
    align-items: center; justify-content: center;
    border-radius: 9999px;
  }
  .nav-toggle:hover { background: var(--grey-100); }

  /* === HERO WRAPPER (premium brand-wash gradient: blue glow + teal glow + diagonal) === */
  .hero-wrap {
    background: linear-gradient(110deg, #ffffff 0%, #ffffff 35%, #f4faf9 60%, #d8efeb 85%, #b8e3dc 100%);
    position: relative;
    overflow: hidden;
  }
  /* Soft blue glow radiating from the top-left corner */
  .hero-wrap::before {
    content: '';
    position: absolute;
    top: -30%; left: -10%;
    width: 55%; height: 160%;
    background: radial-gradient(circle, rgba(36,97,219,0.05) 0%, transparent 60%);
    pointer-events: none;
    z-index: 0;
  }
  /* Soft teal glow from bottom-right + dotted texture overlay */
  .hero-wrap::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
      radial-gradient(ellipse at 92% 105%, rgba(0,196,204,0.28) 0%, transparent 55%),
      radial-gradient(circle, rgba(0,54,176,0.12) 1px, transparent 1.5px);
    background-size: auto, 14px 14px;
    pointer-events: none;
    z-index: 0;
  }
  /* Make sure breadcrumb and hero sit above the glow layers */
  .hero-wrap > * { position: relative; z-index: 2; }

  /* === BREADCRUMB === */
  .breadcrumb {
    padding: 100px 0 0;
    background: transparent;
    position: relative;
    z-index: 2;
  }
  .crumb-nav {
    display: flex; align-items: center; flex-wrap: wrap;
    gap: 8px;
    font-size: 13px; font-weight: 500;
    position: relative;
    z-index: 2;
  }
  .crumb-link {
    color: var(--text-muted);
    text-decoration: none;
    transition: color 0.2s;
  }
  .crumb-link:hover { color: var(--blue); }
  .crumb-sep {
    color: #00c4cc;
    font-size: 14px;
    line-height: 1;
    user-select: none;
  }
  .crumb-current {
    color: var(--navy);
    font-weight: 500;
  }

  /* === HERO === */
  .hero {
    padding: 36px 0 56px;
    background: transparent;
    position: relative;
  }
  .hero-inner { position: relative; z-index: 2; }
  .eyebrow {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 7px 14px;
    background: rgba(255,255,255,0.85);
    border: 1px solid rgba(0,243,255,0.30);
    border-radius: 9999px;
    font-size: 11px; font-weight: 500;
    color: #2461db;
    letter-spacing: 1.5px; text-transform: uppercase;
    margin-bottom: 22px;
    backdrop-filter: blur(8px);
  }
  .pulse-dot {
    width: 7px; height: 7px;
    background: var(--teal); border-radius: 50%;
    box-shadow: 0 0 10px var(--teal);
    animation: pulse 2s infinite;
  }
  @keyframes pulse {
    0% { box-shadow: 0 0 0 0 rgba(0,243,255,0.6); }
    70% { box-shadow: 0 0 0 10px rgba(0,243,255,0); }
    100% { box-shadow: 0 0 0 0 rgba(0,243,255,0); }
  }
  h1.hero-title {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 52px; font-weight: 500;
    line-height: 1.25; letter-spacing: -0.035em;
    color: #0e2356;
    max-width: 880px;
    margin-bottom: 16px;
    text-transform: inherit;
  }
  ol, ul {
    margin: 0 0 1.5em 0em;
}
  h1.hero-title .accent { color: var(--blue); font-weight: 500; }
  .hero-sub { font-size: 17px; color: var(--text-muted); max-width: 640px; line-height: 1.6; }

  /* === HERO TWO-COLUMN GRID === */
  .hero-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 40px;
    align-items: center;  }
  .hero-content { min-width: 0; }

  /* === FLOATING USE CASE TILES (right column) === */
  .hero-tiles {
    position: relative;
    height: 420px;
    width: 100%;
  }
  .tile {
    position: absolute;
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 14px;
    padding: 16px 18px;
    width: 230px;
    box-shadow: 0 8px 24px rgba(14,35,86,0.08);
    transition: all 0.25s ease;
    text-decoration: none;
    cursor: pointer;
    animation: tile-fade-in 0.7s ease backwards;
  }
  .tile:hover {
    transform: translateY(-3px) rotate(0deg) !important;
    box-shadow: 0 16px 40px rgba(14,35,86,0.14);
    border-color: var(--teal);
  }
  .tile-tag {
    font-size: 10px;
    font-weight: 700;
    color: var(--teal-deep);
    letter-spacing: 1.2px;
    text-transform: uppercase;
    margin-bottom: 6px;
  }
  .tile-title {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 16px;
    font-weight: 500;
    color: var(--navy);
    line-height: 1.25;
    letter-spacing: -0.01em;
  }
  .tile.featured {
    border: 1.5px solid var(--teal);
    box-shadow: 0 12px 32px rgba(0,243,255,0.20);
  }
  .tile-1 { left: 4%;  top: 2%;  transform: rotate(-3deg); animation-delay: 0.05s; }
  .tile-2 { right: 0;  top: 18%; transform: rotate(2deg);  animation-delay: 0.18s; }
  .tile-3 { left: 10%; top: 38%; transform: rotate(1deg);  animation-delay: 0.31s; }
  .tile-4 { right: 4%; top: 55%; transform: rotate(-2deg); animation-delay: 0.44s; }
  .tile-5 { left: 0%;  top: 75%; transform: rotate(3deg);  animation-delay: 0.57s; }

  @keyframes tile-fade-in {
    from { opacity: 0; transform: translateY(12px) rotate(0deg); }
  }

  /* === LAYOUT WITH SIDEBAR === */
  .main-section { padding: 40px 0 80px; }
  .layout-grid {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 48px;
    align-items: flex-start;
  }

  /* === SIDEBAR === */
  .sidebar {
    position: sticky;
    top: 100px;
    padding: 8px 0;
  }
  .side-eye {
    font-size: 10px; font-weight: 700;
    color: var(--text-muted);
    letter-spacing: 1.8px; text-transform: uppercase;
    margin-bottom: 14px;
    padding-left: 14px;
  }
  .side-list { list-style: none; }
  .side-link {
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 14px;
    color: var(--text-muted);
    text-decoration: none;
    font-size: 13.5px;
    font-weight: 500;
    border-left: 2px solid transparent;
    transition: all 0.2s;
    cursor: pointer;
    border-radius: 0 8px 8px 0;
  }
  .side-link:hover { color: var(--navy); background: var(--grey-100); }
  .side-link.active {
    color: var(--navy);
    border-left-color: var(--teal);
    background: var(--teal-tint);
    font-weight: 600;
  }
  .side-count {
    font-size: 11px; color: var(--text-muted);
    padding: 2px 9px;
    background: var(--grey-100);
    border-radius: 9999px;
    font-weight: 600;
    transition: all 0.2s;
  }
  .side-link.active .side-count { background: var(--white); color: var(--teal-deep); }
  .side-link:hover .side-count { background: var(--white); }

  /* === CLUSTER GRID === */
  .cluster-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
  }

  .cluster-panel {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 18px;
    padding: 26px;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
    scroll-margin-top: 100px;
  }
  .cluster-panel::before {
    content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
    background: var(--teal);
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.3s;
  }
  .cluster-panel:hover { border-color: var(--teal); box-shadow: var(--shadow-lg); transform: translateY(-2px); }
  .cluster-panel:hover::before { transform: scaleX(1); }

  .panel-header {
    padding-bottom: 16px;
    border-bottom: 1px solid var(--grey-200);
    margin-bottom: 14px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }
  .panel-tag {
    display: inline-block;
    font-size: 10px; font-weight: 600;
    color: var(--blue);
    letter-spacing: 1.5px; text-transform: uppercase;
    margin-bottom: 6px;
  }
  .panel-want {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 21px; font-weight: 500;
    color: var(--navy); letter-spacing: -0.015em;
    line-height: 1.2;
  }
  .panel-want .accent { color: var(--blue); font-style: italic; font-weight: 500; }
  .panel-count {
    font-size: 11px; font-weight: 500;
    color: var(--text-muted);
    padding: 4px 10px;
    background: var(--grey-50);
    border: 1px solid var(--grey-200);
    border-radius: 9999px;
    flex-shrink: 0;
    white-space: nowrap;
  }

  .panel-list { list-style: none; }
  .panel-row {
    display: flex; align-items: center; gap: 14px;
    padding: 12px 10px;
    margin: 0 -10px;
    border-bottom: 1px dashed var(--grey-200);
    text-decoration: none;
    color: inherit;
    transition: all 0.2s;
    cursor: pointer;
    border-radius: 8px;
  }
  .panel-row:last-child { border-bottom: none; }
  .panel-row:hover { background: var(--teal-tint); padding-left: 14px; }

  .panel-row-icon {
    width: 32px; height: 32px;
    border-radius: 8px;
    background: var(--teal-soft);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
    transition: all 0.2s;
  }
  .panel-row:hover .panel-row-icon { background: var(--teal); }
  .panel-row-icon svg { width: 16px; height: 16px; stroke: var(--teal-deep); transition: stroke 0.2s; }
  .panel-row:hover .panel-row-icon svg { stroke: var(--navy); }

  .panel-row-text { flex: 1; min-width: 0; }
  .panel-row-title {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 15px; font-weight: 500;
    color: var(--navy); line-height: 1.25;
  }
  .panel-row-meta { font-size: 11.5px; color: var(--text-muted); margin-top: 2px; }
  .panel-row-arrow {
    color: var(--text-muted);
    flex-shrink: 0;
    transition: all 0.2s;
  }
  .panel-row:hover .panel-row-arrow { color: var(--blue); transform: translateX(4px); }

  /* Foundational panel - full width */
  .cluster-panel.foundational {
    grid-column: 1 / -1;
    background: linear-gradient(135deg, var(--teal-tint) 0%, var(--white) 100%);
    border-color: rgba(0,243,255,0.30);
  }
  .cluster-panel.foundational .panel-row-icon { background: var(--teal); }
  .cluster-panel.foundational .panel-row-icon svg { stroke: var(--navy); }

  /* === BOTTOM CTA (matches use case page final-cta style) === */
  .bottom-cta {
    margin-top: 56px;
    background: linear-gradient(135deg, var(--navy-deepest) 0%, #2461db 100%);
    color: var(--white);
    padding: 60px 56px;
    border-radius: 24px;
    text-align: center;
    position: relative;
    overflow: hidden;
  }
  .bottom-cta::before {
    content: ''; position: absolute; inset: 0;
    background-image: linear-gradient(rgba(0,243,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(0,243,255,0.05) 1px, transparent 1px);
    background-size: 48px 48px;
    -webkit-mask: radial-gradient(ellipse at center, black 0%, transparent 70%);
    mask: radial-gradient(ellipse at center, black 0%, transparent 70%);
  }
  .bottom-cta-inner { position: relative; z-index: 2; }
  .bl-eye {
    font-size: 11px; font-weight: 700;
    color: var(--teal);
    letter-spacing: 2.5px; text-transform: uppercase;
    margin-bottom: 14px;
  }
  .bl-quote {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 28px; font-weight: 600;
    letter-spacing: -0.025em; line-height: 1.25;
    max-width: 640px; margin: 0 auto 28px;
  }
  .bl-quote .accent { color: var(--teal); font-style: italic; font-weight: 600; }
  .bottom-cta-buttons { display: inline-flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
  .btn-teal {
    background: transparent; color: var(--white);
    padding: 14px 28px; border-radius: 9999px;
    font-weight: 700; font-size: 14px;
    border: 1.5px solid #ffffff;
    cursor: pointer;
    display: inline-flex; align-items: center; justify-content: center;
    font-family: inherit; transition: all 0.25s;
    text-decoration: none;
  }
  .btn-teal:hover {
    transform: translateY(-2px);
    border-color: #ffffff;
    box-shadow: 0 12px 28px rgba(0,54,176,0.40);
    color: var(--white);
  }
  .btn-ghost {
    background: transparent; color: var(--white);
    padding: 14px 28px; border-radius: 9999px;
    font-weight: 500; font-size: 14px;
    border: 1.5px solid rgba(255,255,255,0.30);
    cursor: pointer;
    display: inline-flex; align-items: center; justify-content: center;
    font-family: inherit; transition: all 0.25s;
    text-decoration: none;
  }
  .btn-ghost:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.55); }

  footer { border-top: 1px solid var(--grey-200); padding: 32px 0; background: var(--grey-50); }
  .footer-inner {
    max-width: 1320px; margin: 0 auto; padding: 0 32px;
    display: flex;
    justify-content: center;
    color: var(--text-muted); font-size: 13px;
    gap: 16px; flex-wrap: wrap;
  }

  /* === MOBILE NAV DRAWER === */
  .mobile-nav {
    position: fixed;
    top: 0; right: 0; bottom: 0;
    width: min(320px, 88vw);
    background: var(--white);
    box-shadow: -8px 0 32px rgba(0,26,94,0.15);
    z-index: 200;
    transform: translateX(100%);
    transition: transform 0.3s ease;
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 20px;
  }
  .mobile-nav.open { transform: translateX(0); }
  .mobile-nav-overlay {
    position: fixed; inset: 0;
    background: rgba(0,26,94,0.4);
    z-index: 150;
    opacity: 0; pointer-events: none;
    transition: opacity 0.3s ease;
  }
  .mobile-nav-overlay.open { opacity: 1; pointer-events: auto; }
  .mobile-nav-close {
    align-self: flex-end;
    width: 40px; height: 40px;
    background: var(--grey-100); border: none;
    border-radius: 50%;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    color: var(--navy);
  }
  .mobile-nav-links { display: flex; flex-direction: column; gap: 4px; margin-top: 12px; }
  .mobile-nav-links a {
    padding: 14px 16px;
    border-radius: 12px;
    color: var(--navy);
    text-decoration: none;
    font-weight: 500;
    font-size: 15px;
    transition: background 0.2s;
  }
  .mobile-nav-links a:hover, .mobile-nav-links a.active {
    background: var(--teal-tint);
    color: var(--navy);
  }
  .mobile-nav-cta {
    margin-top: auto;
    background: transparent; color: var(--navy);
    padding: 14px 24px;
    border-radius: 9999px;
    font-weight: 700; font-size: 14px;
    border: 1.5px solid var(--navy);
    cursor: pointer;
    text-align: center;
    font-family: inherit;
    transition: all 0.2s;
    text-decoration: none;
    display: block;
  }
  .mobile-nav-cta:hover { background: var(--blue); color: var(--white); border-color: var(--blue); }

  /* ===========================================
     RESPONSIVE BREAKPOINTS
     =========================================== */
  @media (max-width: 1100px) {
    .cluster-grid { grid-template-columns: 1fr; }
    .hero-grid { grid-template-columns: 1fr; gap: 40px; }
    .hero-tiles { height: 380px; max-width: 460px; margin: 0 auto; }
  }

  @media (max-width: 1024px) {
    .container { padding: 0 24px; }
    .nav-inner { padding: 16px 24px; }
    .nav-links { gap: 24px; }
    h1.hero-title { font-size: 44px; }
    .layout-grid { gap: 36px; }
    .bottom-cta { padding: 48px 36px; }
  }

  @media (max-width: 900px) {
    .layout-grid { grid-template-columns: 1fr; gap: 28px; }
    .sidebar { position: static; padding: 0 0 24px; border-bottom: 1px solid var(--grey-200); }
    .side-list {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .side-eye { padding-left: 0; }
    .side-link {
      width: 100%;
      border-left: none;
      border: 1px solid var(--grey-200);
      border-radius: 9999px;
      padding: 12px 18px;
      justify-content: space-between;
    }
    .side-link.active { border-color: var(--teal); background: var(--teal-tint); }
    h1.hero-title { font-size: 36px; }
    .tile { width: 200px; }
    .tile-2, .tile-4 { right: -4%; }
  }

  @media (max-width: 880px) {
    .nav-links { display: none; }
    .nav-toggle { display: flex; }
  }

  @media (max-width: 640px) {
    .container { padding: 0 20px; }
    .nav-inner { padding: 14px 20px; }
    .logo img { height: 26px; }
    .breadcrumb { padding: 95px 0 0; }
    .crumb-link { font-size: 12px; }
    .crumb-nav { font-size: 12px; gap: 6px; }
    .hero { padding: 24px 0 36px; }
    .hero-tiles { display: none; }
    .hero-grid { gap: 0; }
    .eyebrow { font-size: 10px; padding: 6px 12px; letter-spacing: 1.2px; }
    h1.hero-title { font-size: 30px; line-height: 1.1; }
    .hero-sub { font-size: 15.5px; }
    .main-section { padding: 32px 0 64px; }
    .cluster-panel { padding: 22px; border-radius: 14px; }
    .panel-want { font-size: 19px; }
    .panel-row-title { font-size: 14.5px; }
    .panel-row { padding: 11px 8px; }
    .panel-row:hover { padding-left: 12px; }
    .bottom-cta { padding: 40px 24px; border-radius: 18px; margin-top: 40px; }
    .bl-quote { font-size: 22px; }
    .btn-teal, .btn-ghost { width: 100%; justify-content: center; }
    .bottom-cta-buttons { width: 100%; }
    .footer-inner { flex-direction: column; align-items: center; gap: 6px; text-align: center; }
  }

  @media (max-width: 380px) {
    .container { padding: 0 16px; }
    h1.hero-title { font-size: 26px; }
    .panel-want { font-size: 17px; }
    .footer-inner { text-align: center; }
  }
</style>
</head>
<body>

<!--<nav class="topbar">-->
<!--  <div class="nav-inner">-->
<!--    <div style="display: flex; align-items: center; gap: 56px;">-->
<!--      <a class="logo" href="#">-->
<!--        <img src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo-190x38.webp" alt="Zycus" />-->
<!--      </a>-->
<!--      <div class="nav-links">-->
<!--        <a href="#">Platform</a><a href="#">Solutions</a><a href="#" class="active">Use cases</a><a href="#">Industries</a><a href="#">Resources</a>-->
<!--      </div>-->
<!--    </div>-->
<!--    <div style="display: flex; align-items: center; gap: 12px;">-->
<!--      <a class="btn-cta-nav" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>-->
<!--      <button class="nav-toggle" id="navToggle" aria-label="Open menu">-->
<!--        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 6h18M3 12h18M3 18h18"/></svg>-->
<!--      </button>-->
<!--    </div>-->
<!--  </div>-->
<!--</nav>-->

<!-- Mobile Nav Drawer -->
<div class="mobile-nav-overlay" id="mobileNavOverlay"></div>
<aside class="mobile-nav" id="mobileNav">
  <button class="mobile-nav-close" id="navClose" aria-label="Close menu">
    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6L6 18M6 6l12 12"/></svg>
  </button>
  <div class="mobile-nav-links">
    <a href="#">Platform</a>
    <a href="#">Solutions</a>
    <a href="#" class="active">Use cases</a>
    <a href="#">Industries</a>
    <a href="#">Resources</a>
  </div>
  <a class="mobile-nav-cta" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
</aside>

<!-- Breadcrumb + Hero share one continuous gradient -->
<div class="hero-wrap">

  <!-- Breadcrumb -->
  <div class="breadcrumb">
    <div class="container">
      <nav class="crumb-nav" aria-label="Breadcrumb">
        <a href="https://staging.zycus.com/" class="crumb-link">Home</a>
        <span class="crumb-sep">›</span>
        <span class="crumb-current">Use Cases</span>
      </nav>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-grid">

        <div class="hero-content">
          <div class="eyebrow"><span class="pulse-dot"></span> Procurement use cases</div>
          <h1 class="hero-title">
            Every procurement use case,</br> from Intake-to-Outcomes, </br>
            <span class="accent">on one Agentic AI platform</span>
          </h1>
          <p class="hero-sub">Find the use case that matches your team's priority - and see exactly how it works.</p>
        </div>

        <div class="hero-tiles" aria-label="Featured procurement use cases">
          <a class="tile tile-1" href="#buy">
            <div class="tile-tag">Buy</div>
            <div class="tile-title">Order from the catalog</div>
          </a>
          <a class="tile tile-2 featured" href="#contracts">
            <div class="tile-tag">Contracts & NDAs</div>
            <div class="tile-title">Create a new contract</div>
          </a>
          <a class="tile tile-3" href="#sourcing">
            <div class="tile-tag">Sourcing</div>
            <div class="tile-title">Raise a sourcing request</div>
          </a>
          <a class="tile tile-4" href="#suppliers">
            <div class="tile-tag">Suppliers</div>
            <div class="tile-title">Onboard a new supplier</div>
          </a>
          <a class="tile tile-5" href="#tail">
            <div class="tile-tag">Tail Spend</div>
            <div class="tile-title">Negotiate MRO &amp; services spend</div>
          </a>
        </div>

      </div>
    </div>
  </section>

</div>

<section class="main-section">
  <div class="container">
    <div class="layout-grid">

      <!-- SIDEBAR -->
      <aside class="sidebar">
        <div class="side-eye">What do you want to do?</div>
        <ul class="side-list">
          <li><a class="side-link active" href="#buy">I want to buy <span class="side-count">2</span></a></li>
          <li><a class="side-link" href="#contracts">Handle a contract <span class="side-count">4</span></a></li>
          <li><a class="side-link" href="#sourcing">Source something <span class="side-count">1</span></a></li>
          <li><a class="side-link" href="#suppliers">Manage a supplier <span class="side-count">2</span></a></li>
          <li><a class="side-link" href="#invoices">Handle an invoice <span class="side-count">1</span></a></li>
          <li><a class="side-link" href="#tail">Save on tail spend <span class="side-count">1</span></a></li>
          <!--<li><a class="side-link" href="#foundational">Understand AI <span class="side-count">1</span></a></li>-->
        </ul>
      </aside>

      <!-- CONTENT -->
      <div class="content">

        <div class="cluster-grid">

          <!-- BUY -->
          <div class="cluster-panel" id="buy">
            <div class="panel-header">
              <div>
                <div class="panel-tag">Buy</div>
                <div class="panel-want">I want to <span class="accent">buy something</span></div>
              </div>
              <div class="panel-count">2 use cases</div>
            </div>
            <div class="panel-list">
              <a class="panel-row" href="/use-cases/order-from-catalog">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h2l3.6 12.6a2 2 0 0 0 2 1.4h7.7a2 2 0 0 0 2-1.6L21 7H6"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Order from the catalog</div>
                  <div class="panel-row-meta">Pre-negotiated · few clicks</div>
                </div>
                
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="/use-cases/order-from-punchout">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Order from a Punchout</div>
                  <div class="panel-row-meta">Amazon,CDW, Grainger & More</div>
                </div>
                
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="/use-cases/non-catalog-procurement">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M9 13h6M9 17h4"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Buy something not on the catalog</div>
                  <div class="panel-row-meta">Guided fields · auto-routing</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </div>
          </div>

          <!-- CONTRACTS -->
          <div class="cluster-panel" id="contracts">
            <div class="panel-header">
              <div>
                <div class="panel-tag">Contracts & NDAs</div>
                <div class="panel-want">I want to <span class="accent">handle a contract</span></div>
              </div>
              <div class="panel-count">4 use cases</div>
            </div>
            <div class="panel-list">
              <a class="panel-row" href="/use-cases/contract-creation">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Create a new contract</div>
                  <div class="panel-row-meta">From request · AI drafting</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="/use-cases/bult-contract-review">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Bulk contract review</div>
                  <div class="panel-row-meta">Review 1000s of contracts at once</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="/use-cases/contract-renewal">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4z"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Amend an existing contract</div>
                  <div class="panel-row-meta">Track changes · audit trail</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="/use-cases/contract-renewal">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Renew a contract</div>
                  <div class="panel-row-meta">Never miss expiry</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="/use-cases/nda-creation">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M7 8h10M7 12h6"/><circle cx="17" cy="14" r="3"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Create an NDA</div>
                  <div class="panel-row-meta">Self-service · approved templates</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </div>
          </div>

          <!-- SOURCING -->
          <div class="cluster-panel" id="sourcing">
            <div class="panel-header">
              <div>
                <div class="panel-tag">Sourcing</div>
                <div class="panel-want">I want to <span class="accent">source something</span></div>
              </div>
              <div class="panel-count">1 use case</div>
            </div>
            <div class="panel-list">
              <a class="panel-row" href="/use-cases/sourcing-request">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Raise a sourcing request</div>
                  <div class="panel-row-meta">Auto-routed · AI-guided event</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </div>
          </div>

          <!-- SUPPLIERS -->
          <div class="cluster-panel" id="suppliers">
            <div class="panel-header">
              <div>
                <div class="panel-tag">Suppliers</div>
                <div class="panel-want">I want to <span class="accent">manage a supplier</span></div>
              </div>
              <div class="panel-count">2 use cases</div>
            </div>
            <div class="panel-list">
              <a class="panel-row" href="#">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Onboard a new supplier</div>
                  <div class="panel-row-meta">5 days, not 6 weeks</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
              <a class="panel-row" href="#">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="m17 8 5 5M22 8l-5 5"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Terminate a supplier</div>
                  <div class="panel-row-meta">Compliant offboarding</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </div>
          </div>

          <!-- INVOICES -->
          <div class="cluster-panel" id="invoices">
            <div class="panel-header">
              <div>
                <div class="panel-tag">Invoices</div>
                <div class="panel-want">I want to <span class="accent">handle an invoice</span></div>
              </div>
              <div class="panel-count">1 use case</div>
            </div>
            <div class="panel-list">
              <a class="panel-row" href="#">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Pay a supplier invoice</div>
                  <div class="panel-row-meta">3-way matched · touchless</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </div>
          </div>

          <!-- TAIL SPEND -->
          <div class="cluster-panel" id="tail">
            <div class="panel-header">
              <div>
                <div class="panel-tag">Tail Spend</div>
                <div class="panel-want">I want to <span class="accent">save on tail spend</span></div>
              </div>
              <div class="panel-count">1 use case</div>
            </div>
            <div class="panel-list">
              <a class="panel-row" href="#">
                <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4"/><circle cx="12" cy="12" r="3"/></svg></div>
                <div class="panel-row-text">
                  <div class="panel-row-title">Negotiate MRO & services tail spend</div>
                  <div class="panel-row-meta">Up to 18% savings · automatic</div>
                </div>
                <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
              </a>
            </div>
          </div>

          <!-- FOUNDATIONAL -->
          <!--<div class="cluster-panel foundational" id="foundational">-->
          <!--  <div class="panel-header">-->
          <!--    <div>-->
          <!--      <div class="panel-tag">Foundational</div>-->
          <!--      <div class="panel-want">I want to <span class="accent">understand Agentic AI</span></div>-->
          <!--    </div>-->
          <!--    <div class="panel-count">1 guide</div>-->
          <!--  </div>-->
          <!--  <div class="panel-list">-->
          <!--    <a class="panel-row" href="https://staging.zycus.com/use-cases/agentic-ai-procurement-guide/">-->
          <!--      <div class="panel-row-icon"><svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8V4H8M16 8h4v4M8 16H4v-4M16 16h4v4h-4M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z"/><circle cx="12" cy="12" r="2"/></svg></div>-->
          <!--      <div class="panel-row-text">-->
          <!--        <div class="panel-row-title">Agentic AI use cases in procurement</div>-->
          <!--        <div class="panel-row-meta">12 min read · the foundational guide</div>-->
          <!--      </div>-->
          <!--      <svg class="panel-row-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14M13 6l6 6-6 6"/></svg>-->
          <!--    </a>-->
          <!--  </div>-->
          <!--</div>-->

        </div>

      

      </div>
    </div>
      <div class="bottom-cta">
          <div class="bottom-cta-inner">
            <div class="bl-eye">Don't see your use case?</div>
            <div class="bl-quote">Tell us the procurement job you need to solve. <span class="accent">We'll show you.</span></div>
            <div class="bottom-cta-buttons">
              <a class="btn-teal" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
              <a class="btn-teal" href="https://www.zycus.com/customers/" target="_blank" rel="noopener">Browse customer stories</a>
            </div>
          </div>
        </div>
  </div>
</section>

<!--<footer><div class="footer-inner"><div>© 2026 Zycus Inc. All Rights Reserved.<a href="https://staging.zycus.com/privacy-policy"> Privacy Policy</a></div></div></footer>-->

<script>
  // Scroll-spy: sync sidebar active state to panel in view
  const links = document.querySelectorAll('.side-link');
  const panels = document.querySelectorAll('.cluster-panel');
  const obs = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        const id = e.target.id;
        links.forEach(l => l.classList.toggle('active', l.getAttribute('href') === '#' + id));
      }
    });
  }, { rootMargin: '-100px 0px -55% 0px' });
  panels.forEach(p => obs.observe(p));

  // Mobile nav drawer
  const navToggle = document.getElementById('navToggle');
  const navClose = document.getElementById('navClose');
  const mobileNav = document.getElementById('mobileNav');
  const overlay = document.getElementById('mobileNavOverlay');
  const openNav = () => { mobileNav.classList.add('open'); overlay.classList.add('open'); document.body.style.overflow = 'hidden'; };
  const closeNav = () => { mobileNav.classList.remove('open'); overlay.classList.remove('open'); document.body.style.overflow = ''; };
  navToggle?.addEventListener('click', openNav);
  navClose?.addEventListener('click', closeNav);
  overlay?.addEventListener('click', closeNav);
  document.querySelectorAll('.mobile-nav-links a').forEach(a => a.addEventListener('click', closeNav));
</script>
</body></html>
<?php get_footer(); ?>
