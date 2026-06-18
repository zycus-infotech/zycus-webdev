<?php
/*
Template Name: Use Cases - Punchout
Description: Custom page template for Zycus Use Cases
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Order from a punchout | Zycus Use Cases</title>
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
    --green: #00F3FF;
    --green-soft: #d9fbfd;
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
  body { font-family: 'Inter', system-ui, sans-serif; background: var(--white); color: var(--text); line-height: 1.6; -webkit-font-smoothing: antialiased; overflow-x: hidden; }
  .container { max-width: 1240px; margin: 0 auto; padding: 0 32px; }
  .container-narrow { max-width: 880px; margin: 0 auto; padding: 0 32px; }

  /* === NAV === */
  nav.topbar { position: sticky; top: 0; z-index: 100; background: rgba(255,255,255,0.92); backdrop-filter: blur(14px); border-bottom: 1px solid var(--grey-200); }
  .nav-inner { max-width: 1240px; margin: 0 auto; padding: 18px 32px; display: flex; align-items: center; justify-content: space-between; gap: 24px; }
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

  /* === HERO WRAPPER (premium brand-wash gradient: white left → teal mint right) === */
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
    padding: 36px 0 64px;
    background: transparent;
    position: relative;
  }
  .hero-inner { position: relative; z-index: 2; }

  .hero-grid {
    display: grid;
    grid-template-columns: 1.05fr 1fr;
    gap: 30px;
    align-items: center;
  }

  /* === CURVED S-FLOW (5 NODES) === */
  .hero-flow { position: relative; height: 580px; width: 100%; }
  .hero-flow svg { position: absolute; inset: 0; width: 100%; height: 100%; }
  .flow-node {
    position: absolute;
    display: flex; align-items: center; gap: 10px;
    background: var(--white);
    border-radius: 9999px;
    padding: 6px 18px 6px 6px;
    transition: all 0.25s ease;
    animation: flow-fade-in 0.7s ease backwards;
    white-space: nowrap;
    text-decoration: none;
    cursor: pointer;
  }
  .flow-node:hover {
    transform: translateY(-2px) scale(1.03);
    border-color: var(--teal) !important;
    box-shadow: var(--shadow-teal);
  }
  .flow-node:hover .flow-node-num {
    background: var(--teal);
    color: var(--navy);
    border-color: var(--teal);
  }
  .flow-node:hover .flow-node-label { color: var(--navy); font-weight: 500; }
  .flow-node.active {
    border: 1.5px solid var(--teal);
    box-shadow: 0 6px 20px rgba(0,243,255,0.20);
  }
  .flow-node.dim {
    border: 1.5px solid var(--grey-200);
    box-shadow: 0 2px 8px rgba(0,26,94,0.04);
  }
  .flow-node-num {
    width: 30px; height: 30px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Inter', system-ui, sans-serif;
    font-weight: 500; font-size: 14px;
    flex-shrink: 0;
  }
  .flow-node.active .flow-node-num {
    background: var(--teal); color: var(--navy);
  }
  .flow-node.dim .flow-node-num {
    background: var(--white);
    border: 1.5px solid var(--grey-200);
    color: var(--text-muted);
  }
  .flow-node-label { font-size: 13px; line-height: 1.3; }
  .flow-node.active .flow-node-label { color: var(--navy); font-weight: 500; }
  .flow-node.dim .flow-node-label { color: var(--text-muted); font-weight: 500; }

  .flow-node-1 { top: 10px; left: 8%; animation-delay: 0.1s; }
  .flow-node-2 { top: 130px; right: 0; animation-delay: 0.25s; }
  .flow-node-3 { top: 250px; left: 4%; animation-delay: 0.4s; }
  .flow-node-4 { top: 370px; right: 0; animation-delay: 0.55s; }
  .flow-node-5 { top: 510px; left: 8%; animation-delay: 0.7s; }

  @keyframes flow-fade-in {
    from { opacity: 0; transform: translateY(8px); }
    to { opacity: 1; transform: translateY(0); }
  }

  .hero-eyebrow {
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
  .hero-eyebrow .dot {
    width: 6px; height: 6px;
    background: var(--teal); border-radius: 50%;
    box-shadow: 0 0 10px var(--teal);
  }
  h1.hero-title {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 56px; font-weight: 500;
    line-height: 1.05; letter-spacing: -0.035em;
    color: #0e2356;
    max-width: 600px;
    margin-bottom: 22px;
        text-transform: inherit;
  }
  .hero-title .accent { color: var(--blue); font-style: italic; font-weight: 500; }
  .powered-by {
    display: inline-flex; align-items: center; gap: 8px;
    padding: 6px 14px;
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 9999px;
    font-size: 12px; font-weight: 500;
    color: var(--text-muted);
    margin-bottom: 22px;
  }
  .powered-by strong { color: var(--navy); font-weight: 600; }
  .powered-by .merlin-icon {
    width: 18px; height: 18px;
    border-radius: 50%;
    background: var(--gradient-brand);
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 10px; font-weight: 500;
  }
  .hero-sub {
    font-size: 19px; color: var(--text-muted);
    max-width: 640px; line-height: 1.6;
    padding-bottom: 30px;
  }
  .elementor-kit-24369 h2 {
    text-transform: inherit;
}
  .hero-ctas { display: flex; gap: 14px; align-items: center; flex-wrap: wrap; }

  /* === BUTTONS — pill radius === */
  .btn-primary {
    background: transparent; color: var(--navy);
    padding: 13px 28px; border-radius: 9999px;
    font-weight: 500; font-size: 14px;
    border: 1.5px solid #2461db;
    cursor: pointer; transition: all 0.25s;
    display: inline-flex; align-items: center; justify-content: center;
    font-family: inherit;
    text-decoration: none;
  }
  .btn-primary:hover {
    background: var(--blue); color: var(--white);
    border-color: var(--blue);
    transform: translateY(-2px);
    box-shadow: 0 12px 28px rgba(0,54,176,0.30);
  }
  .btn-secondary {
    background: transparent; color: var(--navy);
    padding: 15px 28px; border-radius: 9999px;
    font-weight: 500; font-size: 14px;
    border: 1.5px solid var(--grey-300);
    cursor: pointer; transition: all 0.25s;
    font-family: inherit;
  }
  .btn-secondary:hover { border-color: var(--blue); background: var(--blue); color: var(--white); }

  /* === SECTION === */
  section { padding: 48px 0; }
  section.alt-bg { background: var(--grey-50); }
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
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 38px; font-weight: 500;
    line-height: 1.15; letter-spacing: -0.025em;
    color: var(--navy); margin-bottom: 18px;
  }
  .section-title .accent { color: var(--blue); font-style: italic; font-weight: 600; }
  .section-sub { font-size: 17px; color: var(--text-muted); max-width: 600px; }

  /* === STEPS === */
  .step {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 56px;
    align-items: center;
    margin-bottom: 100px;
    scroll-margin-top: 90px;
  }
  .step:last-child { margin-bottom: 0; }
  .step.reverse { direction: rtl; }
  .step.reverse > * { direction: ltr; }
  .step-text { padding: 16px 0; }
  .step-num {
    display: inline-flex; align-items: center; gap: 12px;
    margin-bottom: 18px;
  }
  .step-num-circle {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: var(--teal);
    color: var(--navy);
    display: flex; align-items: center; justify-content: center;
    font-family: 'Inter', system-ui, sans-serif;
    font-weight: 500; font-size: 16px;
    box-shadow: 0 4px 12px rgba(0,243,255,0.35);
  }
  .step-num-label {
    font-size: 11px; font-weight: 600;
    color: var(--blue);
    letter-spacing: 1.5px; text-transform: uppercase;
  }
  .step-title {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 30px; font-weight: 500;
    line-height: 1.2; letter-spacing: -0.02em;
    color: var(--navy);
    margin-bottom: 14px;
  }
  .step-title .accent { color: var(--blue); font-style: italic; font-weight: 500; }
  .step-desc { font-size: 15.5px; color: var(--text-muted); line-height: 1.65; margin-bottom: 18px; }
  .step-bullets { list-style: none; }
  .step-bullets li { padding: 6px 0 6px 26px; position: relative; font-size: 14.5px; color: var(--navy); }
  .step-bullets li::before {
    content: '';
    position: absolute; left: 0; top: 12px;
    width: 16px; height: 16px;
    background: var(--teal-soft);
    border-radius: 50%;
  }
  .step-bullets li::after {
    content: '✓';
    position: absolute; left: 4px; top: 11px;
    color: #0036b0;
    font-size: 10px; font-weight: 700;
  }

  /* === MOCK SCREEN === */
  .mock-screen {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 16px;
    box-shadow: var(--shadow-lg);
    overflow: hidden;
    position: relative;
  }
  .mock-screen::before {
    content: '';
    position: absolute;
    top: -2px; left: 20px; right: 20px;
    height: 4px;
    background: var(--teal);
    border-radius: 0 0 4px 4px;
    opacity: 0;
    transition: opacity 0.3s;
  }
  .mock-screen:hover::before { opacity: 1; }
  .mock-titlebar {
    background: var(--grey-50);
    padding: 10px 16px;
    border-bottom: 1px solid var(--grey-200);
    display: flex; align-items: center; gap: 10px;
  }
  .mock-dots { display: flex; gap: 6px; }
  .mock-dots span { width: 10px; height: 10px; border-radius: 50%; background: var(--grey-300); }
  .mock-dots span:nth-child(1) { background: #FF5F57; }
  .mock-dots span:nth-child(2) { background: #FEBC2E; }
  .mock-dots span:nth-child(3) { background: #28C840; }
  .mock-url {
    flex: 1;
    background: var(--white);
    border-radius: 9999px;
    padding: 4px 12px;
    font-size: 11px;
    color: var(--text-muted);
    border: 1px solid var(--grey-200);
    display: flex; align-items: center; gap: 6px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .mock-url::before { content: '🔒'; font-size: 9px; }

  /* === MERLIN CHAT === */
  .merlin-chat {
    background: var(--white);
    padding: 24px;
    min-height: 380px;
    display: flex; flex-direction: column;
    gap: 14px;
  }
  .merlin-header {
    display: flex; align-items: center; gap: 10px;
    padding-bottom: 14px;
    margin-bottom: 6px;
    border-bottom: 1px solid var(--grey-200);
  }
  .merlin-flow-name { font-weight: 600; font-size: 14px; color: var(--navy); }

  .chat-bubble-user {
    align-self: flex-end;
    max-width: 75%;
    background: var(--purple-soft);
    color: var(--navy);
    padding: 10px 16px;
    border-radius: 16px 16px 4px 16px;
    font-size: 13.5px;
    display: flex; align-items: center; gap: 10px;
  }
  .chat-bubble-user .time { font-size: 11px; color: var(--text-muted); }

  .chat-bubble-merlin {
    align-self: flex-start;
    max-width: 88%;
    display: flex; gap: 10px; align-items: flex-start;
  }
  .merlin-avatar {
    flex-shrink: 0;
    width: 28px; height: 28px;
    border-radius: 50%;
    background: var(--gradient-brand);
    display: flex; align-items: center; justify-content: center;
    color: white; font-size: 11px; font-weight: 700;
    box-shadow: 0 2px 8px rgba(36,97,219,0.32);
  }
  .chat-bubble-content {
    background: var(--grey-50);
    border: 1px solid var(--grey-200);
    padding: 14px 16px;
    border-radius: 4px 16px 16px 16px;
    font-size: 13px;
    color: var(--navy);
    line-height: 1.55;
    flex: 1;
  }
  .chat-bubble-content .ck { color: var(--teal-deep); margin-right: 4px; }
  .chat-bubble-content strong { font-weight: 700; }

  .chat-input-mock {
    margin-top: auto;
    border: 1.5px solid var(--teal);
    border-radius: 9999px;
    padding: 10px 18px;
    display: flex; align-items: center; gap: 10px;
    box-shadow: 0 4px 16px rgba(0,243,255,0.18);
  }
  .chat-input-mock-text { flex: 1; font-size: 13px; color: var(--text-muted); }
  .chat-input-mock-send {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: var(--gradient-brand);
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 14px;
    flex-shrink: 0;
  }

  /* === ORDER SUMMARY BLOCK (inside chat) === */
  .order-summary-block {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 8px;
    padding: 14px 16px;
    margin: 12px 0;
  }
  .summary-row {
    display: flex; gap: 8px;
    font-size: 12.5px;
    padding: 4px 0;
    color: var(--navy);
  }
  .summary-row .label { color: var(--text-muted); min-width: 86px; }
  .summary-row .ck { color: var(--teal-deep); font-weight: 700; }

  /* === SUPPLIER / PUNCHOUT SUGGEST MOCK === */
  .supplier-suggest {
    margin-top: 12px;
    display: flex; flex-direction: column; gap: 8px;
  }
  .ps-card {
    border: 1px solid var(--grey-200);
    background: var(--white);
    border-radius: 10px;
    padding: 12px;
    display: flex; align-items: center; gap: 12px;
    flex-wrap: wrap;
  }
  .ps-card.best {
    border: 1.5px solid var(--teal);
    background: var(--teal-tint);
  }
  .ps-logo {
    width: 44px; height: 44px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 11px;
    letter-spacing: 0.5px;
    flex-shrink: 0;
    color: white;
  }
  .ps-info { flex: 1; min-width: 130px; }
  .ps-name { font-weight: 700; font-size: 13px; color: var(--navy); margin-bottom: 2px; }
  .ps-meta { font-size: 11px; color: var(--text-muted); }
  .ps-tag {
    background: var(--teal); color: var(--navy);
    font-size: 9px; font-weight: 700;
    padding: 2px 6px; border-radius: 9999px;
    margin-left: 4px;
  }
  .ps-action {
    background: transparent;
    color: var(--navy);
    border: 1px solid var(--navy);
    font-size: 11px; font-weight: 700;
    padding: 6px 12px; border-radius: 9999px;
    transition: all 0.2s;
  }
  .ps-card:hover .ps-action { background: var(--blue); color: var(--white); border-color: var(--blue); }
  .ps-action.alt { border: none; color: var(--text-muted); }

  /* === SUPPLIER SHOP MOCK (step 3) === */
  .shop-mock { padding: 16px; background: var(--white); }
  .shop-bar {
    display: flex; align-items: center; justify-content: space-between;
    padding: 10px 12px;
    background: #232F3E;
    border-radius: 8px;
    margin-bottom: 12px;
  }
  .shop-bar-brand { color: white; font-weight: 800; font-size: 14px; letter-spacing: 0.5px; }
  .shop-bar-brand span { color: #FF9900; font-size: 11px; }
  .shop-bar-pill {
    background: white; color: #232F3E;
    font-size: 10px; font-weight: 700;
    padding: 3px 8px; border-radius: 9999px;
  }
  .shop-line {
    border: 1px solid var(--grey-200);
    border-radius: 8px;
    padding: 10px;
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 8px;
  }
  .shop-line-thumb {
    width: 38px; height: 38px;
    background: var(--grey-50);
    border-radius: 6px;
    display: flex; align-items: center; justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .shop-line-info { flex: 1; }
  .shop-line-title { font-size: 12px; font-weight: 700; color: var(--navy); }
  .shop-line-price { font-size: 10.5px; color: var(--text-muted); }
  .shop-line-price strong { color: var(--teal-deep); }
  .shop-line-cart {
    background: var(--teal-tint); color: var(--teal-deep);
    font-size: 11px; font-weight: 700;
    padding: 5px 10px; border-radius: 9999px;
  }
  .shop-footer {
    margin-top: 12px;
    padding: 10px 12px;
    background: var(--grey-50);
    border-radius: 8px;
    display: flex; align-items: center; justify-content: space-between;
  }
  .shop-footer-sub { font-size: 11px; color: var(--text-muted); }
  .shop-footer-total { font-size: 16px; font-weight: 800; color: var(--navy); }
  .shop-footer-btn {
    background: transparent; color: var(--navy);
    border: 1.5px solid var(--navy);
    font-size: 12px; font-weight: 700;
    padding: 8px 14px; border-radius: 9999px;
  }

  /* === POLICY ALERT === */
  .policy-alert {
    background: var(--amber-soft);
    border: 1px solid #FCD34D;
    border-radius: 8px;
    padding: 12px 14px;
    margin-top: 10px;
    display: flex; gap: 12px;
    font-size: 12.5px;
  }
  .policy-alert-icon { color: var(--amber); font-size: 16px; flex-shrink: 0; }
  .policy-alert strong { color: var(--navy); font-weight: 700; }
  .policy-alert.success {
    background: var(--teal-tint);
    border: 1px solid rgba(0,243,255,0.35);
  }
  .policy-alert.success .policy-alert-icon { color: var(--teal-deep); }

  /* === PR CONFIRM === */
  .pr-confirm-mock { background: var(--white); padding: 24px; overflow-x: auto; }
  .pr-confirm-table {
    width: 100%; border-collapse: collapse;
    font-size: 13px; margin-bottom: 20px;
    min-width: 380px;
  }
  .pr-confirm-table th {
    background: var(--teal-tint);
    color: var(--navy);
    text-align: left; padding: 10px 14px;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.5px; text-transform: uppercase;
    border-bottom: 1px solid rgba(0,243,255,0.35);
  }
  .pr-confirm-table th:first-child { border-radius: 8px 0 0 0; }
  .pr-confirm-table th:last-child { border-radius: 0 8px 0 0; }
  .pr-confirm-table td {
    padding: 12px 14px;
    border-bottom: 1px solid var(--grey-200);
    color: var(--navy); vertical-align: top;
  }
  .pr-confirm-table tr:last-child td { border-bottom: none; }
  .pr-confirm-table td.label { color: var(--text-muted); font-weight: 500; }
  .pr-confirm-table td strong { font-weight: 700; }
  .pr-summary-box {
    background: var(--grey-50);
    border: 1px solid var(--grey-200);
    border-radius: 10px;
    padding: 16px 18px;
    font-size: 13px;
  }
  .pr-summary-box h4 {
    font-size: 13px; font-weight: 700;
    color: var(--navy); margin-bottom: 10px;
    display: flex; align-items: center; gap: 6px;
  }
  .pr-summary-box ul { list-style: none; }
  .pr-summary-box li { padding: 4px 0; color: var(--navy); }
  .pr-summary-box li strong { font-weight: 600; color: var(--text-muted); margin-right: 6px; }
  .checkout-link {
    display: inline-flex; align-items: center; justify-content: center;
    margin-top: 14px;
    padding: 10px 20px;
    background: transparent;
    color: #0036b0;
    border: 1.5px solid #0035af;
    border-radius: 9999px;
    font-weight: 700; font-size: 13px;
    text-decoration: none;
    transition: all 0.2s;
  }

  /* === PUNCHOUT PROVIDERS GRID === */
  .provider-grid {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 14px; max-width: 980px;
    margin-top: 40px;
  }
  .provider-card {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 14px;
    padding: 22px 24px;
    display: flex; align-items: center; gap: 18px;
    transition: all 0.3s;
  }
  .provider-card:hover { border-color: var(--teal); box-shadow: var(--shadow-md); transform: translateY(-2px); }
  .provider-logo {
    width: 56px; height: 56px;
    border-radius: 8px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 800; font-size: 13px;
    letter-spacing: 0.5px; flex-shrink: 0;
    text-align: center; line-height: 1.1;
    color: white;
  }
  .provider-name { font-weight: 700; font-size: 14px; color: var(--navy); margin-bottom: 2px; }
  .provider-desc { font-size: 11.5px; color: var(--text-muted); }
  .provider-note { margin-top: 24px; font-size: 13px; color: var(--text-muted); }

  /* === OUTCOMES === */
  .outcomes {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
  }
  .outcome {
    background: linear-gradient(135deg, var(--navy-deepest) 0%, var(--navy) 100%);
    color: var(--white);
    padding: 32px 28px;
    border-radius: 16px;
    position: relative;
    overflow: hidden;
  }
  .outcome::before {
    content: '';
    position: absolute;
    top: -100px; right: -100px;
    width: 200px; height: 200px;
    background: radial-gradient(circle, rgba(0,243,255,0.25) 0%, transparent 60%);
  }
  .outcome-num {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 48px; font-weight: 600;
    line-height: 1;
    background: linear-gradient(135deg, var(--teal) 0%, var(--white) 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 14px;
    position: relative; z-index: 2;
  }
  .outcome-label {
    font-size: 14.5px;
    color: rgba(255,255,255,0.85);
    line-height: 1.45;
    position: relative; z-index: 2;
  }

  /* === RELATED === */
  .related-grid {
    display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px;
    margin-top: 32px;
  }
  .related-tile {
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 14px;
    padding: 22px;
    text-decoration: none;
    color: inherit;
    transition: all 0.3s;
    display: flex; flex-direction: column;
    position: relative;
    overflow: hidden;
    cursor: pointer;
  }
  .related-tile::before {
    content: ''; position: absolute; top: 0; left: 0;
    width: 100%; height: 3px;
    background: var(--teal);
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.3s;
  }
  .related-tile:hover { border-color: var(--teal); transform: translateY(-3px); box-shadow: var(--shadow-md); }
  .related-tile:hover::before { transform: scaleX(1); }
  .related-tag {
    font-size: 10px; font-weight: 600;
    color: var(--blue);
    letter-spacing: 1.2px; text-transform: uppercase;
    margin-bottom: 8px;
  }
  .related-title {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 17px; font-weight: 500;
    color: var(--navy); margin-bottom: 12px;
    letter-spacing: -0.01em;
  }
  .related-arrow {
    color: var(--navy); font-size: 12px; font-weight: 500;
    margin-top: auto;
    display: flex; align-items: center;
    transition: color 0.2s;
  }
  .related-tile:hover .related-arrow { color: var(--blue); }

  /* === FINAL CTA === */
  .final-cta {
    background: linear-gradient(135deg, var(--navy-deepest) 0%, #2461db 100%);
    color: var(--white);
    padding: 70px 60px;
    border-radius: 24px;
    text-align: center;
    margin: 80px 0;
    position: relative;
    overflow: hidden;
  }
  .final-cta::before {
    content: ''; position: absolute; inset: 0;
    background-image: linear-gradient(rgba(0,243,255,0.05) 1px, transparent 1px), linear-gradient(90deg, rgba(0,243,255,0.05) 1px, transparent 1px);
    background-size: 48px 48px;
    -webkit-mask: radial-gradient(ellipse at center, black 0%, transparent 70%);
    mask: radial-gradient(ellipse at center, black 0%, transparent 70%);
  }
  .final-cta-inner { position: relative; z-index: 2; }
  .final-cta h2 {
    font-family: 'Inter', system-ui, sans-serif;
    font-size: 36px; font-weight: 700;
    letter-spacing: -0.025em; line-height: 1.2;
    max-width: 640px; margin: 0 auto 16px;color: var(--white);
  }
  .final-cta h2 .accent { color: var(--teal); font-style: italic; font-weight: 700; }
  .final-cta p { font-size: 16px; color: rgba(255,255,255,0.75); max-width: 520px; margin: 0 auto 30px; padding-bottom:20px; }
  .final-cta-buttons { display: inline-flex; gap: 12px; flex-wrap: wrap; justify-content: center; }
  .btn-teal {
    background: transparent; color: var(--white);
    padding: 15px 32px; border-radius: 9999px;
    font-weight: 700; font-size: 14px;
    border: 1.5px solid var(--white);
    cursor: pointer;
    display: inline-flex; align-items: center; justify-content: center;
    font-family: inherit; transition: all 0.25s;
    text-decoration: none;
  }
  .btn-teal:hover {
    transform: translateY(-2px);
    background: #ffffff00;
    color: var(--white);
    border-color: #ffffff;
    box-shadow: 0 12px 28px rgba(0,54,176,0.40);
  }
  .btn-ghost {
    background: transparent; color: var(--white);
    padding: 15px 32px; border-radius: 9999px;
    font-weight: 500; font-size: 14px;
    border: 1.5px solid rgba(255,255,255,0.30);
    cursor: pointer; font-family: inherit; transition: all 0.25s;
  }
  .btn-ghost:hover { background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.55); }

  footer { border-top: 1px solid var(--grey-200); padding: 32px 0; background: var(--grey-50); }
  .footer-inner {
    max-width: 1240px; margin: 0 auto; padding: 0 32px;
    display: flex;
    justify-content: center;
    color: var(--text-muted); font-size: 13px;
    gap: 16px; flex-wrap: wrap;
  }

  /* Reveal */
  .reveal { opacity: 0; transform: translateY(20px); transition: all 0.7s cubic-bezier(0.4, 0, 0.2, 1); }
  .reveal.visible { opacity: 1; transform: translateY(0); }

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
  @media (max-width: 1024px) {
    .container, .container-narrow { padding: 0 24px; }
    .nav-inner { padding: 16px 24px; }
    .nav-links { gap: 24px; }
    h1.hero-title { font-size: 46px; }
    .section-title { font-size: 32px; }
    .step { gap: 40px; margin-bottom: 80px; }
    .hero-grid { gap: 40px; }
    .hero-flow { height: 540px; }
    .final-cta { padding: 56px 40px; }
  }

  @media (max-width: 880px) {
    .nav-links { display: none; }
    .nav-toggle { display: flex; }
    .hero { padding: 28px 0 48px; }
    h1.hero-title { font-size: 40px; }
    .hero-sub { font-size: 17px; margin-bottom: 28px; }
    .hero-grid { grid-template-columns: 1fr; gap: 32px; }
    .hero-flow { height: 500px; max-width: 420px; margin: 0 auto; }
    .step { grid-template-columns: 1fr; gap: 32px; margin-bottom: 64px; }
    .step.reverse { direction: ltr; }
    .step-text { padding: 0; order: 1; }
    .step .mock-screen { order: 2; }
    section { padding: 64px 0; }
    .section-title { font-size: 28px; }
    .section-sub { font-size: 16px; }
    .provider-grid { grid-template-columns: repeat(2, 1fr); }
    .outcomes { grid-template-columns: repeat(2, 1fr); }
    .outcomes .outcome:last-child { grid-column: 1 / -1; }
    .related-grid { grid-template-columns: repeat(2, 1fr); }
    .related-grid .related-tile:last-child { grid-column: 1 / -1; }
    .final-cta { padding: 56px 32px; margin: 56px 0; }
    .final-cta h2 { font-size: 30px; }
  }

  @media (max-width: 640px) {
    .container, .container-narrow { padding: 0 20px; }
    .nav-inner { padding: 14px 20px; }
    .logo img { height: 26px; }
    .breadcrumb { padding: 85px 0 0; }
    .crumb-link { font-size: 12px; }
    .hero { padding: 24px 0 40px; }
    .hero-eyebrow { font-size: 10px; padding: 6px 12px; letter-spacing: 1.2px; }
    h1.hero-title { font-size: 32px; line-height: 1.1; }
    .hero-sub { font-size: 15.5px; }
    .powered-by { font-size: 11px; }
    .hero-ctas { width: 100%; }
    .btn-primary, .btn-secondary { width: 100%; justify-content: center; padding: 14px 20px; font-size: 13.5px; }
    .hero-flow { height: 460px; max-width: 100%; }
    .flow-node { padding: 5px 14px 5px 5px; gap: 8px; }
    .flow-node-num { width: 26px; height: 26px; font-size: 12px; }
    .flow-node-label { font-size: 11.5px; }
    .flow-node-1 { top: 6px; left: 4%; }
    .flow-node-2 { top: 110px; right: 0; }
    .flow-node-3 { top: 215px; left: 0%; }
    .flow-node-4 { top: 310px; right: 2%; }
    .flow-node-5 { top: 410px; left: 4%; }
    section { padding: 48px 0; }
    .section-title { font-size: 24px; }
    .section-sub { font-size: 15px; }
    .step { gap: 24px; margin-bottom: 48px; }
    .step-title { font-size: 24px; }
    .step-desc { font-size: 14.5px; }
    .step-num-circle { width: 32px; height: 32px; font-size: 14px; }
    .merlin-chat { padding: 18px; min-height: auto; }
    .chat-bubble-user, .chat-bubble-merlin { max-width: 92%; }
    .chat-bubble-content { padding: 12px 14px; font-size: 12.5px; }
    .shop-mock { padding: 14px; }
    .pr-confirm-mock { padding: 16px; }
    .pr-confirm-table { font-size: 12px; min-width: 320px; }
    .pr-confirm-table th, .pr-confirm-table td { padding: 10px 10px; }
    .provider-grid { grid-template-columns: 1fr; gap: 12px; }
    .outcomes { grid-template-columns: 1fr; gap: 14px; }
    .outcomes .outcome:last-child { grid-column: auto; }
    .outcome { padding: 28px 24px; }
    .outcome-num { font-size: 40px; }
    .outcome-label { font-size: 14px; }
    .related-grid { grid-template-columns: 1fr; gap: 12px; }
    .related-grid .related-tile:last-child { grid-column: auto; }
    .related-tile { padding: 20px; }
    .related-title { font-size: 16px; }
    .final-cta { padding: 44px 24px; margin: 48px 0; border-radius: 18px; }
    .final-cta h2 { font-size: 24px; }
    .final-cta p { font-size: 14.5px; }
    .btn-teal, .btn-ghost { width: 100%; justify-content: center; }
    .final-cta-buttons { width: 100%; }
    .footer-inner { flex-direction: column; align-items: flex-start; gap: 6px; }
    .crumb-nav { font-size: 12px; gap: 6px; }
    .footer-inner { text-align: center; }
  }

  @media (max-width: 380px) {
    .container, .container-narrow { padding: 0 16px; }
    h1.hero-title { font-size: 27px; }
    .section-title { font-size: 22px; }
    .step-title { font-size: 21px; }
    .hero-flow { height: 420px; }
    .flow-node-1 { top: 4px; }
    .flow-node-2 { top: 95px; }
    .flow-node-3 { top: 185px; }
    .flow-node-4 { top: 270px; }
    .flow-node-5 { top: 365px; }
    .flow-node-label { font-size: 11px; }
    .footer-inner { text-align: center; }
    .chat-bubble-user, .chat-bubble-merlin { max-width: 100%; }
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
        <a href="https://staging.zycus.com/use-cases/" class="crumb-link">Use Cases</a>
        <span class="crumb-sep">›</span>
        <span class="crumb-current">Order from a punchout</span>
      </nav>
    </div>
  </div>

  <!-- HERO -->
  <section class="hero">
    <div class="container hero-inner">
      <div class="hero-grid">
        <div class="hero-content">
          <div class="hero-eyebrow">
            <span class="dot"></span>
            Use case · Buy
          </div>
          <h1 class="hero-title">
            Order from a punchout,<br/>
            <span class="accent">shop where you already do.</span>
          </h1>
          <div class="powered-by">
            <span class="merlin-icon">M</span>
            Powered by <strong>Zycus Merlin Intake</strong>
          </div>
          <p class="hero-sub">
            Shop on Amazon, CDW, Grainger, and the other suppliers your team already knows - without leaving your procurement workflow. Merlin Agentic AI Platform handles the routing, policy check, and PO - turning punchout procurement into a single conversation.
          </p>
          <div class="hero-ctas">
            <a class="btn-primary" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
          </div>
        </div>

        <div class="hero-flow" aria-label="Process flow: 5 steps from request to PO">
          <svg viewBox="0 0 400 580" preserveAspectRatio="xMidYMid meet" xmlns="http://www.w3.org/2000/svg">
            <path d="M 70 30 Q 380 80 70 200 Q -240 320 360 380 Q 560 440 70 520"
                  fill="none"
                  stroke="#00F3FF"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-dasharray="6 6"
                  opacity="0.55"/>
          </svg>

          <a class="flow-node flow-node-1 active" href="#step-1">
            <div class="flow-node-num">1</div>
            <div class="flow-node-label">Type what you need</div>
          </a>
          <a class="flow-node flow-node-2 dim" href="#step-2">
            <div class="flow-node-num">2</div>
            <div class="flow-node-label">AI picks the punchout</div>
          </a>
          <a class="flow-node flow-node-3 dim" href="#step-3">
            <div class="flow-node-num">3</div>
            <div class="flow-node-label">Shop on the supplier site</div>
          </a>
          <a class="flow-node flow-node-4 dim" href="#step-4">
            <div class="flow-node-num">4</div>
            <div class="flow-node-label">Cart returns automatically</div>
          </a>
          <a class="flow-node flow-node-5 dim" href="#step-5">
            <div class="flow-node-num">5</div>
            <div class="flow-node-label">Policy check & PO</div>
          </a>
        </div>
      </div>
    </div>
  </section>

</div>

<!-- HOW IT WORKS -->
<section class="alt-bg">
  <div class="container">
    <div class="reveal" style="margin-bottom: 64px;">
      <div class="section-eye">How it works</div>
      <h2 class="section-title">From request to PO, <span class="accent">without leaving Zycus.</span></h2>
      <p class="section-sub">Open Zycus Merlin Intake inside MS Teams, Slack, or the web. Type what you need. Agentic AI handles the rest.</p>
    </div>

    <!-- STEP 1 -->
    <div class="step reveal" id="step-1">
      <div class="step-text">
        <div class="step-num">
          <div class="step-num-circle">1</div>
          <span class="step-num-label">Step one</span>
        </div>
        <h3 class="step-title">Type what you need - <span class="accent">in plain English.</span></h3>
        <p class="step-desc">No need to remember which supplier sells what. No catalog hunting. Just describe the purchase in Zycus Merlin Intake - MS Teams, Slack, or the web - and let Agentic AI figure out where to shop.</p>
        <ul class="step-bullets">
          <li>Conversational entry - just type the request</li>
          <li>AI knows which punchout suppliers carry what</li>
          <li>Works inside the tools you already use</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="merlin-chat">
          <div class="merlin-header">
            <span class="merlin-flow-name">Merlin Intake</span>
          </div>
          <div style="text-align: center; padding: 20px 0; color: var(--text-muted); font-size: 13px;">
            <div style="font-family: 'Inter', system-ui, sans-serif; font-size: 22px; color: var(--navy); margin-bottom: 6px;">How can Merlin Intake help you today?</div>
          </div>
          <div class="chat-input-mock" style="margin-top: 0;">
            <div class="chat-input-mock-text">I need 6 wireless mice and a keyboard for the new hires</div>
            <div class="chat-input-mock-send">→</div>
          </div>
          <div style="margin-top: 18px;">
            <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 8px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">Common punchout shops</div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
              <div style="background: var(--grey-50); border: 1px solid var(--grey-200); border-radius: 8px; padding: 10px; font-size: 11px; color: var(--navy);">
                <div style="font-weight: 700; margin-bottom: 2px;">Amazon</div>
                <div style="color: var(--text-muted); font-size: 10px;">General supplies</div>
              </div>
              <div style="background: var(--grey-50); border: 1px solid var(--grey-200); border-radius: 8px; padding: 10px; font-size: 11px; color: var(--navy);">
                <div style="font-weight: 700; margin-bottom: 2px;">CDW</div>
                <div style="color: var(--text-muted); font-size: 10px;">IT &amp; electronics</div>
              </div>
              <div style="background: var(--grey-50); border: 1px solid var(--grey-200); border-radius: 8px; padding: 10px; font-size: 11px; color: var(--navy);">
                <div style="font-weight: 700; margin-bottom: 2px;">Grainger</div>
                <div style="color: var(--text-muted); font-size: 10px;">MRO &amp; industrial</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- STEP 2 -->
    <div class="step reverse reveal" id="step-2">
      <div class="step-text">
        <div class="step-num">
          <div class="step-num-circle">2</div>
          <span class="step-num-label">Step two</span>
        </div>
        <h3 class="step-title">Skip the supplier hunt - <span class="accent">AI picks the right shop.</span></h3>
        <p class="step-desc">Agentic AI matches your request to the right punchout supplier - Amazon Business, CDW, Grainger, Office Depot, Fastenal, or HD Supply - based on category, your contracted rates, and prior purchase patterns.</p>
        <ul class="step-bullets">
          <li>AI knows which supplier carries what - and at what rate</li>
          <li>Contracted rates honoured automatically</li>
          <li>Smart matching across your full punchout network</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="merlin-chat">
          <div class="chat-bubble-user">
            I need 6 wireless mice and a keyboard for the new hires <span class="time">15:02</span>
          </div>
          <div class="chat-bubble-merlin">
            <div class="merlin-avatar">M</div>
            <div class="chat-bubble-content">
              IT accessories - best match is your <strong>Amazon Business</strong> punchout. Contracted rates applied:
              <div class="supplier-suggest">
                <div class="ps-card best">
                  <div class="ps-logo" style="background: #232F3E;">amazon</div>
                  <div class="ps-info">
                    <div class="ps-name">Amazon Business <span class="ps-tag">Best fit</span></div>
                    <div class="ps-meta">General supplies &amp; tech · Contracted rates active</div>
                  </div>
                  <span class="ps-action">Open shop</span>
                </div>
                <div class="ps-card">
                  <div class="ps-logo" style="background: #CC0000;">CDW</div>
                  <div class="ps-info">
                    <div class="ps-name">CDW</div>
                    <div class="ps-meta">Alternative - IT &amp; electronics</div>
                  </div>
                  <span class="ps-action alt">Alternative</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- STEP 3 -->
    <div class="step reveal" id="step-3">
      <div class="step-text">
        <div class="step-num">
          <div class="step-num-circle">3</div>
          <span class="step-num-label">Step three</span>
        </div>
        <h3 class="step-title">Shop where you already do - <span class="accent">on the supplier site.</span></h3>
        <p class="step-desc">One click opens the supplier's shop inside your Zycus session. You browse and add items just like you would on the public site - same UX your team already knows. Contracted pricing is enforced behind the scenes.</p>
        <ul class="step-bullets">
          <li>Familiar consumer-grade shopping experience</li>
          <li>Contracted rates applied automatically - no off-contract spend</li>
          <li>OCI / cXML - works with every major punchout supplier</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">business.amazon.com · via Zycus session</div>
        </div>
        <div class="shop-mock">
          <div class="shop-bar">
            <div class="shop-bar-brand">amazon <span>business</span></div>
            <div class="shop-bar-pill">Punchout session active</div>
          </div>
          <div class="shop-line">
            <div class="shop-line-thumb">🖱</div>
            <div class="shop-line-info">
              <div class="shop-line-title">Logitech MX Master 3S</div>
              <div class="shop-line-price">List $99 · <strong>Your rate $79</strong></div>
            </div>
            <div class="shop-line-cart">In cart · 6</div>
          </div>
          <div class="shop-line">
            <div class="shop-line-thumb">⌨</div>
            <div class="shop-line-info">
              <div class="shop-line-title">Logitech MX Keys S</div>
              <div class="shop-line-price">List $119 · <strong>Your rate $95</strong></div>
            </div>
            <div class="shop-line-cart">In cart · 1</div>
          </div>
          <div class="shop-footer">
            <div>
              <div class="shop-footer-sub">Cart subtotal · contracted rates</div>
              <div class="shop-footer-total">$569.00</div>
            </div>
            <div class="shop-footer-btn">Return cart →</div>
          </div>
        </div>
      </div>
    </div>

    <!-- STEP 4 -->
    <div class="step reverse reveal" id="step-4">
      <div class="step-text">
        <div class="step-num">
          <div class="step-num-circle">4</div>
          <span class="step-num-label">Step four</span>
        </div>
        <h3 class="step-title">Cart returns to Zycus - <span class="accent">automatically.</span></h3>
        <p class="step-desc">When you click "Return cart," every line item, price, and supplier detail flows back into Zycus pre-filled. No re-entering items. No copy-paste from email quotes. Zero manual work.</p>
        <ul class="step-bullets">
          <li>Every line item, SKU, and price returned automatically</li>
          <li>Supplier data and contract reference attached</li>
          <li>Cart locked at contracted rate - no surprise pricing</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="merlin-chat">
          <div class="chat-bubble-merlin">
            <div class="merlin-avatar">M</div>
            <div class="chat-bubble-content">
              <strong>Cart returned from Amazon Business.</strong> All line items captured:
              <div class="order-summary-block">
                <div class="summary-row"><span class="ck">✓</span><span class="label">Item 1:</span> Logitech MX Master 3S · 6 units · $79 each</div>
                <div class="summary-row"><span class="ck">✓</span><span class="label">Item 2:</span> Logitech MX Keys S · 1 unit · $95</div>
                <div class="summary-row"><span class="ck">✓</span><span class="label">Subtotal:</span> <strong>$569.00 USD</strong></div>
                <div class="summary-row"><span class="ck">✓</span><span class="label">Supplier:</span> Amazon Business (Operational · Contracted)</div>
                <div class="summary-row"><span class="ck">✓</span><span class="label">Source:</span> Punchout · OCI session</div>
              </div>
              <div class="policy-alert success">
                <span class="policy-alert-icon">✓</span>
                <div><strong>Cart locked at contracted rate.</strong> Running policy check next.</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- STEP 5 -->
    <div class="step reveal" id="step-5">
      <div class="step-text">
        <div class="step-num">
          <div class="step-num-circle">5</div>
          <span class="step-num-label">Step five</span>
        </div>
        <h3 class="step-title">Policy passes, PR is ready - <span class="accent">PO follows automatically.</span></h3>
        <p class="step-desc">Agentic AI runs the policy check, gets the approval if needed, and generates the PR with full supplier and SKU detail. One click submits for PO - and Amazon Business gets the order without anyone touching another tool.</p>
        <ul class="step-bullets">
          <li>Policy check and routing happen in the background</li>
          <li>PR auto-populated from the punchout cart - no manual entry</li>
          <li>PO transmitted to supplier through your usual channel</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="pr-confirm-mock">
          <table class="pr-confirm-table">
            <thead>
              <tr><th>#</th><th>Field</th><th>Value</th></tr>
            </thead>
            <tbody>
              <tr><td class="label">1</td><td class="label">PR Number</td><td><strong>OU_1-001/PR/203147</strong></td></tr>
              <tr><td class="label">2</td><td class="label">PR Name</td><td>IT accessories – New hire kits (7 items)</td></tr>
              <tr><td class="label">3</td><td class="label">Status</td><td><span style="color:#0036b0; font-weight: 700;">● Approved · PO Issued</span></td></tr>
              <tr><td class="label">4</td><td class="label">Source</td><td>Punchout · Amazon Business</td></tr>
              <tr><td class="label">5</td><td class="label">Cycle time</td><td>11 minutes · request to PO</td></tr>
            </tbody>
          </table>
          <div class="pr-summary-box">
            <h4>🛒 Order Summary</h4>
            <ul>
              <li><strong>Items:</strong> 6× Logitech MX Master 3S, 1× MX Keys S</li>
              <li><strong>Total value:</strong> $569.00 USD</li>
              <li><strong>Supplier:</strong> Amazon Business (Operational · Contracted)</li>
              <li><strong>Savings vs list price:</strong> $144 (20%)</li>
              <li><strong>PO transmitted:</strong> Amazon Business order portal · ETA 3 days</li>
            </ul>
            <span class="checkout-link">View PO &amp; tracking</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- PUNCHOUT PROVIDERS -->
<section>
  <div class="container">
    <div class="reveal" style="margin-bottom: 8px;">
      <div class="section-eye">Connected punchout suppliers</div>
      <h2 class="section-title">Shop the suppliers <span class="accent">your team already knows.</span></h2>
      <p class="section-sub">Zycus connects to every major punchout supplier - OCI, cXML, hosted catalog - so your team buys at contracted rates without changing the way they shop.</p>
    </div>

    <div class="provider-grid reveal">
      <div class="provider-card">
        <div class="provider-logo" style="background: #232F3E;">amazon</div>
        <div>
          <div class="provider-name">Amazon Business</div>
          <div class="provider-desc">General supplies, office, tech</div>
        </div>
      </div>
      <div class="provider-card">
        <div class="provider-logo" style="background: #CC0000; font-size: 15px;">CDW</div>
        <div>
          <div class="provider-name">CDW</div>
          <div class="provider-desc">IT, electronics, software</div>
        </div>
      </div>
      <div class="provider-card">
        <div class="provider-logo" style="background: #0078D7; font-size: 12px; font-style: italic;">Fastenal</div>
        <div>
          <div class="provider-name">Fastenal</div>
          <div class="provider-desc">Industrial, MRO, fasteners</div>
        </div>
      </div>
      <div class="provider-card">
        <div class="provider-logo" style="background: #000000; font-size: 12px;">GRAINGER</div>
        <div>
          <div class="provider-name">Grainger</div>
          <div class="provider-desc">MRO, safety, industrial</div>
        </div>
      </div>
      <div class="provider-card">
        <div class="provider-logo" style="background: #1A1A1A; color: #FFCC00; font-size: 12px;">HD SUPPLY</div>
        <div>
          <div class="provider-name">HD Supply</div>
          <div class="provider-desc">Facilities, MRO, maintenance</div>
        </div>
      </div>
      <div class="provider-card">
        <div class="provider-logo" style="background: #CC0000; font-size: 11px;">Office<br/>DEPOT</div>
        <div>
          <div class="provider-name">Office Depot</div>
          <div class="provider-desc">Office supplies, furniture</div>
        </div>
      </div>
    </div>

    <div class="provider-note reveal">
      Plus 200+ more suppliers via OCI, cXML, and hosted catalog connections.
    </div>
  </div>
</section>

<!-- OUTCOMES -->
<section>
  <div class="container">
    <div class="reveal">
      <div class="section-eye">What you get</div>
      <h2 class="section-title">Punchout buying that <span class="accent">stays on contract.</span></h2>
      <p class="section-sub">When the shopping experience is familiar, the rates are contracted, and the PR writes itself - your team uses the system instead of going around it.</p>
    </div>

    <div class="outcomes reveal">
      <div class="outcome">
        <div class="outcome-num">10–20%</div>
        <div class="outcome-label">Savings vs list price through contracted punchout rates.</div>
      </div>
      <div class="outcome">
        <div class="outcome-num">5×</div>
        <div class="outcome-label">More tail spend captured on-contract instead of off-platform.</div>
      </div>
      <div class="outcome">
        <div class="outcome-num">Zero</div>
        <div class="outcome-label">Manual line-item entry - every cart flows back automatically.</div>
      </div>
    </div>
  </div>
</section>

<!-- RELATED -->
<section>
  <div class="container">
    <div class="reveal">
      <div class="section-eye">Related use cases</div>
      <h2 class="section-title">Other procurement jobs <span class="accent">Zycus Merlin Intake handles.</span></h2>
    </div>

    <div class="related-grid reveal">
      <a class="related-tile" href="/use-cases/order-from-catalog">
        <div class="related-tag">Buy</div>
        <div class="related-title">Order from the catalog</div>
        <div class="related-arrow">See use case</div>
      </a>
      <a class="related-tile" href="/use-cases/non-catalog-procurement">
        <div class="related-tag">Buy</div>
        <div class="related-title">Buy something not on the catalog</div>
        <div class="related-arrow">See use case</div>
      </a>
      <a class="related-tile" href="/use-cases/contract-creation">
        <div class="related-tag">Suppliers</div>
        <div class="related-title">Onboard a new supplier</div>
        <div class="related-arrow">See use case</div>
      </a>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section style="padding-top: 0;">
  <div class="container">
    <div class="final-cta reveal">
      <div class="final-cta-inner">
        <h2>See <span class="accent">Zycus Merlin Intake</span> in action.</h2>
        <p>30 minutes. Tailored to your S2P stack. Watch how Merlin Agentic AI Platform handles punchout orders, catalog buys, contracts, and more.</p>
        <div class="final-cta-buttons">
          <a class="btn-teal" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!--<footer><div class="footer-inner"><div>© 2026 Zycus Inc. All Rights Reserved.<a href="https://staging.zycus.com/privacy-policy"> Privacy Policy</a></div></div></footer>-->

<script>
  // Reveal animations on scroll
  const obs = new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add('visible'); obs.unobserve(e.target); }}), { threshold: 0.1 });
  document.querySelectorAll('.reveal').forEach(el => obs.observe(el));

  // Scroll-spy: highlight the flow node matching the step currently in view
  const flowNodes = document.querySelectorAll('.flow-node');
  const stepSections = document.querySelectorAll('[id^="step-"]');
  const setActive = (id) => {
    flowNodes.forEach(n => {
      const isActive = n.getAttribute('href') === '#' + id;
      n.classList.toggle('active', isActive);
      n.classList.toggle('dim', !isActive);
    });
  };
  const spy = new IntersectionObserver(es => {
    es.forEach(e => { if (e.isIntersecting) setActive(e.target.id); });
  }, { rootMargin: '-30% 0px -55% 0px' });
  stepSections.forEach(s => spy.observe(s));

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