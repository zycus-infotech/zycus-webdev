<?php
/*
Template Name: Use Cases - Create NDA
Description: Custom page template for Zycus Use Cases
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Create an NDA | Zycus Use Cases</title>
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
    gap: 40px;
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

  /* === GUIDED FORM MOCK === */
  .guided-form-block {
    margin-top: 12px;
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 8px;
    padding: 14px;
  }
  .guided-row {
    display: grid; grid-template-columns: 110px 1fr;
    gap: 10px; padding: 8px 0;
    border-bottom: 1px dashed var(--grey-200);
    align-items: center; font-size: 12.5px;
  }
  .guided-row:last-child { border-bottom: none; }
  .guided-row .gr-label {
    color: var(--text-muted); font-weight: 600;
    font-size: 11px; text-transform: uppercase; letter-spacing: 0.5px;
  }
  .guided-row .gr-value { color: var(--navy); }
  .guided-row .gr-input {
    background: var(--grey-50); border: 1px solid var(--grey-200);
    border-radius: 6px; padding: 6px 10px;
    color: var(--navy); font-size: 12px;
  }
  .guided-row .gr-pill {
    display: inline-block;
    background: var(--teal-tint); color: var(--teal-deep);
    font-size: 10px; font-weight: 700;
    padding: 3px 9px; border-radius: 9999px;
  }
  .ai-hint {
    display: inline-flex; align-items: center; gap: 6px;
    font-size: 11px; color: var(--purple);
    font-weight: 600; margin-top: 8px;
  }
  .ai-hint::before { content: '✨'; }

  /* === SUPPLIER / DRAFT SUGGEST MOCK === */
  .supplier-suggest {
    margin-top: 10px;
    background: var(--white);
    border: 1px solid var(--grey-200);
    border-radius: 8px;
    overflow: hidden;
  }
  .ss-header {
    background: var(--teal-tint);
    padding: 8px 14px;
    font-size: 10px; font-weight: 700;
    color: var(--teal-deep);
    letter-spacing: 1px; text-transform: uppercase;
  }
  .ss-row {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px;
    border-bottom: 1px solid var(--grey-200);
    cursor: pointer; transition: background 0.2s;
    flex-wrap: wrap;
  }
  .ss-row:last-child { border-bottom: none; }
  .ss-row:hover { background: var(--grey-50); }
  .ss-rank {
    width: 22px; height: 22px;
    border-radius: 50%;
    background: var(--navy); color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 700;
    flex-shrink: 0;
  }
  .ss-rank.flag { background: var(--amber); }
  .ss-info { flex: 1; min-width: 140px; }
  .ss-name { font-weight: 700; color: var(--navy); font-size: 13px; }
  .ss-meta { font-size: 11px; color: var(--text-muted); margin-top: 2px; }
  .ss-status {
    display: inline-flex; align-items: center; gap: 4px;
    font-size: 10px; font-weight: 700;
    padding: 3px 9px; border-radius: 9999px;
  }
  .ss-status.op { background: var(--teal-tint); color: var(--teal-deep); }
  .ss-status.new { background: var(--amber-soft); color: var(--amber); }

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

  /* Variant: streamlined / success alert (teal-tinted) */
  .policy-alert.success {
    background: var(--teal-tint);
    border: 1px solid rgba(0,243,255,0.35);
  }
  .policy-alert.success .policy-alert-icon { color: var(--teal-deep); }

  /* === CONTRACT CONFIRM === */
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
    /*cursor: pointer;*/
  }
  /*.checkout-link:hover { background: #0036b0; color: var(--white); border-color: var(--white); transform: translateY(-1px); }*/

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
    max-width: 640px; margin: 0 auto 16px;    color: white;
  }
  .final-cta h2 .accent { color: var(--teal); font-style: italic; font-weight: 700; }
  .final-cta p { font-size: 16px; color: rgba(255,255,255,0.75); max-width: 520px; margin: 0 auto 30px; padding-bottom:20px;}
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
  .elementor-kit-24369 h2 {
    text-transform: inherit;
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
    .hero-sub { font-size: 17px; padding-bottom: 20px; }
    .hero-grid { grid-template-columns: 1fr; gap: 32px; }
    .hero-flow { height: 500px; max-width: 420px; margin: 0 auto; }
    .step { grid-template-columns: 1fr; gap: 32px; margin-bottom: 64px; }
    .step.reverse { direction: ltr; }
    .step-text { padding: 0; order: 1; }
    .step .mock-screen { order: 2; }
    section { padding: 64px 0; }
    .section-title { font-size: 28px; }
    .section-sub { font-size: 16px; }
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
    .guided-row { grid-template-columns: 90px 1fr; font-size: 12px; }
    .ss-row { gap: 8px; padding: 10px 12px; }
    .ss-name { font-size: 12.5px; }
    .pr-confirm-mock { padding: 16px; }
    .pr-confirm-table { font-size: 12px; min-width: 320px; }
    .pr-confirm-table th, .pr-confirm-table td { padding: 10px 10px; }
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
        <span class="crumb-current">Create an NDA</span>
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
            Use case · Contracts & NDAs
          </div>
          <h1 class="hero-title">
            Get an NDA signed,<br/>
            <span class="accent">in minutes.</span>
          </h1>
          <div class="powered-by">
            <span class="merlin-icon">M</span>
            Powered by <strong>Zycus Merlin Intake</strong>
          </div>
          <p class="hero-sub">
            Type who you need to sign with. Merlin Agentic AI Platform generates the NDA from your pre-approved templates, sends it for e-signature, and stores the executed copy - turning NDA procurement into a 5-minute conversation.
          </p>
          <div class="hero-ctas">
            <a class="btn-primary" href="https://www.zycus.com/request-a-demo" target="_blank" rel="noopener">Book a Demo</a>
          </div>
        </div>

        <div class="hero-flow" aria-label="Process flow: 5 steps from request to signed NDA">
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
            <div class="flow-node-label">Type who you need</div>
          </a>
          <a class="flow-node flow-node-2 dim" href="#step-2">
            <div class="flow-node-num">2</div>
            <div class="flow-node-label">AI captures the details</div>
          </a>
          <a class="flow-node flow-node-3 dim" href="#step-3">
            <div class="flow-node-num">3</div>
            <div class="flow-node-label">NDA generated instantly</div>
          </a>
          <a class="flow-node flow-node-4 dim" href="#step-4">
            <div class="flow-node-num">4</div>
            <div class="flow-node-label">Sent for e-signature</div>
          </a>
          <a class="flow-node flow-node-5 dim" href="#step-5">
            <div class="flow-node-num">5</div>
            <div class="flow-node-label">Signed & stored</div>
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
      <h2 class="section-title">From request to signed NDA, <span class="accent">in 5 minutes flat.</span></h2>
      <p class="section-sub">Open Zycus Merlin Intake inside MS Teams, Slack, or the web. Type what you need. Agentic AI handles the rest.</p>
    </div>

    <!-- STEP 1 -->
    <div class="step reveal" id="step-1">
      <div class="step-text">
        <div class="step-num">
          <div class="step-num-circle">1</div>
          <span class="step-num-label">Step one</span>
        </div>
        <h3 class="step-title">Skip the legal queue - <span class="accent">just say who.</span></h3>
        <p class="step-desc">No more emailing legal. No more "what NDA template should I use?" Open Zycus Merlin Intake inside MS Teams, Slack, or the web - and just say who you need an NDA with.</p>
        <ul class="step-bullets">
          <li>Conversational entry - just type the request</li>
          <li>Works for any NDA type: mutual, one-way, employment, partner</li>
          <li>Zero training. Zero forms. Zero friction.</li>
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
            <div class="chat-input-mock-text">I need a mutual NDA with Globex for an upcoming partnership discussion</div>
            <div class="chat-input-mock-send">→</div>
          </div>
          <div style="margin-top: 18px;">
            <div style="font-size: 11px; color: var(--text-muted); margin-bottom: 8px; font-weight: 600; letter-spacing: 0.5px; text-transform: uppercase;">Common NDA types</div>
            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px;">
              <div style="background: var(--grey-50); border: 1px solid var(--grey-200); border-radius: 8px; padding: 10px; font-size: 11px; color: var(--navy);">
                <div style="font-weight: 700; margin-bottom: 2px;">Mutual</div>
                <div style="color: var(--text-muted); font-size: 10px;">Both parties</div>
              </div>
              <div style="background: var(--grey-50); border: 1px solid var(--grey-200); border-radius: 8px; padding: 10px; font-size: 11px; color: var(--navy);">
                <div style="font-weight: 700; margin-bottom: 2px;">One-way</div>
                <div style="color: var(--text-muted); font-size: 10px;">Single discloser</div>
              </div>
              <div style="background: var(--grey-50); border: 1px solid var(--grey-200); border-radius: 8px; padding: 10px; font-size: 11px; color: var(--navy);">
                <div style="font-weight: 700; margin-bottom: 2px;">Partner</div>
                <div style="color: var(--text-muted); font-size: 10px;">Strategic alliance</div>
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
        <h3 class="step-title">Skip the form-filling - <span class="accent">AI captures it all.</span></h3>
        <p class="step-desc">Agentic AI extracts the counterparty, NDA type, and purpose from your message. It pre-fills your company info, signatory, and jurisdiction from your profile. You just confirm who's signing on the other side.</p>
        <ul class="step-bullets">
          <li>AI extracts counterparty, type, and purpose from your message</li>
          <li>Your details - signatory, jurisdiction, term - auto-filled</li>
          <li>Just one input from you: the counterparty signatory</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="merlin-chat">
          <div class="chat-bubble-user">
            I need a mutual NDA with Globex for an upcoming partnership discussion <span class="time">15:02</span>
          </div>
          <div class="chat-bubble-merlin">
            <div class="merlin-avatar">M</div>
            <div class="chat-bubble-content">
              Got it - <strong>Mutual NDA</strong> with <strong>Globex</strong>. Here's what I've drafted:
              <div class="guided-form-block">
                <div class="guided-row">
                  <span class="gr-label">Type</span>
                  <span class="gr-value"><span class="gr-pill">NDA · Mutual</span></span>
                </div>
                <div class="guided-row">
                  <span class="gr-label">Purpose</span>
                  <span class="gr-value">Partnership discussion <span style="color: var(--text-muted); font-size: 11px;">· extracted</span></span>
                </div>
                <div class="guided-row">
                  <span class="gr-label">Template</span>
                  <span class="gr-value">NDA-Mutual-v2.1 <span style="color: var(--text-muted); font-size: 11px;">· auto-selected</span></span>
                </div>
                <div class="guided-row">
                  <span class="gr-label">Your signatory</span>
                  <span class="gr-value">You · VP Strategy <span style="color: var(--text-muted); font-size: 11px;">· auto-filled</span></span>
                </div>
                <div class="guided-row">
                  <span class="gr-label">Globex signatory</span>
                  <span class="gr-value"><span class="gr-input">Who's signing for Globex?</span></span>
                </div>
              </div>
              <div class="ai-hint">Just confirm the Globex signatory and I'll generate the NDA instantly.</div>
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
        <h3 class="step-title">NDA generated - <span class="accent">no legal review needed.</span></h3>
        <p class="step-desc">Agentic AI generates the NDA from your pre-approved template library. Standard NDAs ship instantly - no legal review required. Non-standard requests (unusual term, modified clauses) get auto-flagged for review.</p>
        <ul class="step-bullets">
          <li>Standard NDAs generated and ready to send - instantly</li>
          <li>Non-standard requests flagged for legal review only when needed</li>
          <li>Pre-approved templates managed by your legal team</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="merlin-chat">
          <div class="chat-bubble-user">Sarah Lin, Head of Partnerships at Globex <span class="time">15:03</span></div>
          <div class="chat-bubble-merlin">
            <div class="merlin-avatar">M</div>
            <div class="chat-bubble-content">
              Done. <strong>NDA-2026-0247</strong> generated in 8 seconds:
              <div class="supplier-suggest">
                <div class="ss-header">NDA · Mutual · Globex partnership</div>
                <div class="ss-row">
                  <div class="ss-rank">✓</div>
                  <div class="ss-info">
                    <div class="ss-name">Standard mutual NDA template</div>
                    <div class="ss-meta">NDA-Mutual-v2.1 · pre-approved by Legal</div>
                  </div>
                  <span class="ss-status op">● Applied</span>
                </div>
                <div class="ss-row">
                  <div class="ss-rank">✓</div>
                  <div class="ss-info">
                    <div class="ss-name">2-year term, US jurisdiction</div>
                    <div class="ss-meta">Standard terms · within policy</div>
                  </div>
                  <span class="ss-status op">● Applied</span>
                </div>
                <div class="ss-row">
                  <div class="ss-rank">✓</div>
                  <div class="ss-info">
                    <div class="ss-name">No legal review required</div>
                    <div class="ss-meta">Standard NDA · skip-review enabled</div>
                  </div>
                  <span class="ss-status op">● Cleared</span>
                </div>
              </div>
            </div>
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
        <h3 class="step-title">One-click send - <span class="accent">straight to signature.</span></h3>
        <p class="step-desc">Standard NDAs skip internal review and go straight to both signatories for e-signature. Both parties sign in their email or in MS Teams. Status tracked in real time. No follow-ups needed.</p>
        <ul class="step-bullets">
          <li>One-click send to both signatories at once</li>
          <li>Sign in email, MS Teams, or Slack - wherever they are</li>
          <li>Real-time signature status - no chasing</li>
        </ul>
      </div>
      <div class="mock-screen">
        <div class="mock-titlebar">
          <div class="mock-dots"><span></span><span></span><span></span></div>
          <div class="mock-url">merlinintake.zycus.com</div>
        </div>
        <div class="merlin-chat">
          <div class="chat-bubble-user">Send it. <span class="time">15:04</span></div>
          <div class="chat-bubble-merlin">
            <div class="merlin-avatar">M</div>
            <div class="chat-bubble-content">
              <strong>Sent for signature...</strong>
              <div class="policy-alert success">
                <span class="policy-alert-icon">✓</span>
                <div>
                  <strong>No internal review needed.</strong> Sent directly to <strong>you</strong> and <strong>Sarah Lin (Globex)</strong> for e-signature. Both parties can sign in email, MS Teams, or Slack.
                </div>
              </div>
              <div style="margin-top: 12px; font-size: 12.5px;">
                <span style="color:#2461db; font-weight: 700;">✓ Sent</span> · 2 signatories · ETA <strong>under 1 hour</strong>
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
        <h3 class="step-title">Get it signed - <span class="accent">and instantly searchable.</span></h3>
        <p class="step-desc">Once both parties sign, Agentic AI archives the executed NDA in your iContract repository, links it to the counterparty record, and makes it instantly searchable - so you'll never lose another NDA.</p>
        <ul class="step-bullets">
          <li>Auto-archived in your contract repository the moment it's signed</li>
          <li>Linked to the counterparty record for full visibility</li>
          <li>Searchable by counterparty, signatory, date, or purpose</li>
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
              <tr><td class="label">1</td><td class="label">NDA ID</td><td><strong>NDA-2026-0247</strong></td></tr>
              <tr><td class="label">2</td><td class="label">Title</td><td>Mutual NDA · Globex Partnership</td></tr>
              <tr><td class="label">3</td><td class="label">Status</td><td><span style="color:#0036b0; font-weight: 700;">● Signed · Active</span></td></tr>
              <tr><td class="label">4</td><td class="label">Signed in</td><td>47 minutes (request to fully signed)</td></tr>
              <tr><td class="label">5</td><td class="label">Expires</td><td>04-05-2028 (2-year term)</td></tr>
            </tbody>
          </table>
          <div class="pr-summary-box">
            <h4>📄 NDA Summary</h4>
            <ul>
              <li><strong>Type:</strong> Mutual confidentiality</li>
              <li><strong>Counterparty:</strong> Globex (Sarah Lin, Head of Partnerships)</li>
              <li><strong>Purpose:</strong> Partnership discussion</li>
              <li><strong>Term:</strong> 2 years from execution</li>
              <li><strong>Jurisdiction:</strong> Delaware, USA</li>
            </ul>
            <a class="checkout-link">Open in iContract</a>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- OUTCOMES -->
<section>
  <div class="container">
    <div class="reveal">
      <div class="section-eye">What you get</div>
      <h2 class="section-title">NDAs that take <span class="accent">minutes, not days.</span></h2>
      <p class="section-sub">When the template is pre-approved, the form fills itself, and standard NDAs skip Legal review - getting an NDA signed stops being a multi-day chore.</p>
    </div>

    <div class="outcomes reveal">
      <div class="outcome">
        <div class="outcome-num">95%+</div>
        <div class="outcome-label">Faster from request to signed NDA - minutes, not days.</div>
      </div>
      <div class="outcome">
        <div class="outcome-num">90%+</div>
        <div class="outcome-label">Of NDAs go through self-service - Legal only sees exceptions.</div>
      </div>
      <div class="outcome">
        <div class="outcome-num">100%</div>
        <div class="outcome-label">Of NDAs archived and searchable - never lose one again.</div>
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
      <a class="related-tile" href="/use-cases/contract-creation/">
        <div class="related-tag">Contracts & NDAs</div>
        <div class="related-title">Create a new contract</div>
        <div class="related-arrow">See use case</div>
      </a>
      <a class="related-tile" href="/use-cases/contract-amendment">
        <div class="related-tag">Contracts & NDAs</div>
        <div class="related-title">Amend an existing contract</div>
        <div class="related-arrow">See use case</div>
      </a>
      <a class="related-tile" href="/use-cases/contract-renewal">
        <div class="related-tag">Contracts & NDAs</div>
        <div class="related-title">Renew a contract</div>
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
        <p>30 minutes. Tailored to your S2P stack. Watch how Merlin Agentic AI Platform handles NDAs, contracts, supplier onboarding, and more.</p>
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