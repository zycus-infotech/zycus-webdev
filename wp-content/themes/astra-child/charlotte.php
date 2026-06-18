<?php
/**
 * Template Name: AI World Tour 2026 — Charlotte
 */
// get_header();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI World Tour 2026 | Charlotte Edition | Zycus</title>
<meta name="description" content="Join procurement leaders in Charlotte for an evening of expert perspectives, live demonstrations, and peer discussion on how AI is reshaping the function.">

<!-- Inter font -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<?php wp_head(); ?>

<style>
  :root {
    /* Brand */
    --teal: #06CAD6;
    --teal-bright: #1AD9C3;
    --teal-deep: #00A896;
    --navy: #003DA5;
    --navy-deep: #002B7A;
    --navy-rich: #001E5C;
    --ink: #0A0E1A;

    /* Neutrals */
    --white: #FFFFFF;
    --off-white: #FBFBFD;
    --muted: #6E7482;
    --subtle: #AEB4BF;
    --hairline: rgba(10, 14, 26, 0.08);
    --hairline-strong: rgba(10, 14, 26, 0.14);

    /* Shadows */
    --shadow-xs: 0 1px 2px rgba(10, 14, 26, 0.04);
    --shadow-sm: 0 4px 16px rgba(10, 14, 26, 0.06);
    --shadow-md: 0 12px 32px rgba(10, 14, 26, 0.08);
    --shadow-lg: 0 32px 64px -12px rgba(10, 14, 26, 0.18);
    --shadow-glass: 0 20px 60px -10px rgba(0, 43, 122, 0.3);
    --shadow-navy: 0 8px 28px -8px rgba(0, 61, 165, 0.3);

    /* Motion */
    --ease: cubic-bezier(0.16, 1, 0.3, 1);
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }
  *::selection { background: var(--teal); color: var(--ink); }
  html { scroll-behavior: smooth; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }
  body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    font-size: 16px;
    line-height: 1.5;
    color: var(--ink);
    background: var(--white);
    overflow-x: hidden;
  }
  img { max-width: 100%; display: block; }
  a { color: inherit; text-decoration: none; }
  button, input, select, textarea { font-family: inherit; }

  .wrap { max-width: 1240px; margin: 0 auto; padding: 0 32px; }

  /* =========================
     TYPOGRAPHY
     ========================= */
  .eyebrow {
    font-size: 11.5px; font-weight: 700;
    letter-spacing: 0.16em; text-transform: uppercase;
    color: var(--teal-deep);
  }
  h1, h2, h3, h4 {
    letter-spacing: -0.025em;
    color: var(--ink);
    font-weight: 500;
  }
  h1 { font-weight: 300; letter-spacing: -0.035em; }

  /* =========================
     LOGO
     ========================= */
  .logo {
    display: inline-flex; align-items: center;
    line-height: 0;
  }
  .logo-img {
    height: 28px; width: auto;
    display: block;
  }
  .logo-img.footer-logo { height: 24px; }
  .logo-img.hosted-logo { height: 16px; }

  /* =========================
     NAV (glass)
     ========================= */
  .nav {
    position: fixed; top: 0; left: 0; right: 0; z-index: 100;
    background: rgba(10, 14, 26, 0.55);
    backdrop-filter: saturate(180%) blur(28px);
    -webkit-backdrop-filter: saturate(180%) blur(28px);
    border-bottom: 1px solid rgba(255, 255, 255, 0.06);
  }
  .nav-inner {
    max-width: 1240px; margin: 0 auto;
    padding: 14px 32px;
    display: flex; align-items: center; justify-content: space-between; gap: 32px;
  }
  .nav-links {
    display: flex; gap: 36px; list-style: none;
    font-size: 14px; font-weight: 400;
  }
  .nav-links a {
    color: rgba(255, 255, 255, 0.72);
    transition: color 0.25s var(--ease);
    position: relative; padding: 4px 0;
  }
  .nav-links a::after {
    content: ''; position: absolute; left: 0; right: 0; bottom: -2px;
    height: 1px; background: var(--teal);
    transform: scaleX(0); transform-origin: left;
    transition: transform 0.3s var(--ease);
  }
  .nav-links a:hover { color: var(--white); }
  .nav-links a:hover::after { transform: scaleX(1); }
  .nav-cta {
    background: var(--white); color: var(--ink);
    padding: 8px 18px; border-radius: 100px;
    font-weight: 500; font-size: 13.5px;
    transition: transform 0.25s var(--ease), background 0.25s var(--ease);
    letter-spacing: -0.01em;
    white-space: nowrap;
  }
  .nav-cta:hover { background: var(--teal); transform: translateY(-1px); }

  /* =========================
     HERO — TWO-COLUMN GLASSMORPHIC
     ========================= */
  .hero {
    position: relative; min-height: 88vh;
    padding: 96px 0 56px;
    color: var(--white); overflow: hidden;
    isolation: isolate;
    display: flex; align-items: center;
    background: linear-gradient(180deg, #15171c 0%, #0a0c10 60%, #030506 100%);
  }
  .hero-img {
    position: absolute; inset: 0; z-index: -2;
    width: 100%; height: 100%;
    object-fit: cover;
    object-position: center 65%;
    filter: brightness(0.7) saturate(0.92) contrast(1.05);
  }
  .hero-overlay {
    position: absolute; inset: 0; z-index: -1;
    background: url('https://media.zycus.com/wp-content/uploads/2026/04/27140442/banner.jpg') center center / cover no-repeat;    opacity: 0.39;
  }
  .hero::before {
    content: ''; position: absolute; z-index: -1;
    width: 720px; height: 480px; border-radius: 50%;
    background: radial-gradient(ellipse, rgba(0, 199, 177, 0.16) 0%, transparent 60%);
    bottom: -240px; left: -120px;
    filter: blur(40px);
  }
  
    div#new_zycus_header {
                display: none;
    }
    .new_zyucs_designs .ekit-template-content-footer{
         display: none;
    }

  .hero-inner {
    max-width: 1200px; margin: 0 auto;
    padding: 32px 32px;
    width: 100%;
    display: grid;
    grid-template-columns: 1.05fr 0.95fr;
    gap: 64px;
    align-items: center;
    position: relative;
  }
  .hero-left { display: flex; flex-direction: column; align-items: flex-start; }
  .hero-right { display: flex; }

  .hero-label {
    display: inline-flex; align-items: center; gap: 9px;
    font-size: 11px; font-weight: 500;
    letter-spacing: 0.18em; text-transform: uppercase;
    color: rgba(255, 255, 255, 0.88);
    padding: 7px 14px;
    background: rgba(255, 255, 255, 0.07);
    backdrop-filter: saturate(180%) blur(20px);
    -webkit-backdrop-filter: saturate(180%) blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 100px;
    margin-bottom: 26px;
  }
  .hero-label::before {
    content: ''; width: 5px; height: 5px; border-radius: 50%;
    background: var(--teal); box-shadow: 0 0 8px var(--teal);
  }

  .hero h1 {
    font-size: clamp(34px, 4.4vw, 54px);
    line-height: 1.05;
    letter-spacing: -0.04em;
    margin-bottom: 18px;
    color: var(--white);
    font-weight: 300;
    max-width: 620px;
    text-align: left;
  }
  .hero h1 .line { display: block; }
  .hero h1 .thin { font-weight: 300; color: rgba(255, 255, 255, 0.92); }
  .hero h1 .accent {
    background: linear-gradient(135deg, var(--teal-bright), var(--teal));
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 500;
  }

  .hero-lede {
    font-size: 17px; line-height: 1.55;
    font-weight: 400;
    color: rgba(255, 255, 255, 0.82);
    max-width: 540px;
    margin: 0 0 28px;
    letter-spacing: -0.012em;
    text-align: left;
  }

  .hero-feature {
    width: 100%;
    max-width: 560px;
    margin: 0 0 28px;
    padding: 18px 22px 18px 20px;
    background:
      linear-gradient(135deg, rgba(0, 70, 165, 0.30) 0%, rgba(8, 10, 14, 0.55) 100%);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-left: 3px solid var(--teal);
    border-radius: 14px;
    backdrop-filter: saturate(200%) blur(28px);
    -webkit-backdrop-filter: saturate(200%) blur(28px);
    box-shadow:
      0 16px 48px -16px rgba(0, 0, 0, 0.6),
      inset 0 1px 0 rgba(255, 255, 255, 0.1);
  }
  .hero-feature-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--teal-bright);
    margin-bottom: 8px;
  }
  .hero-feature-eyebrow::before {
    content: '';
    width: 18px; height: 1.5px;
    background: var(--teal);
    border-radius: 2px;
  }
  .hero-feature-title {
    font-size: 15px; font-weight: 600;
    color: var(--white);
    line-height: 1.35;
    letter-spacing: -0.012em;
    margin-bottom: 6px;
  }
  .hero-feature-desc {
    font-size: 13px; line-height: 1.5;
    color: rgba(255, 255, 255, 0.7);
    letter-spacing: -0.005em;
    margin-bottom: 10px;
  }
  .hero-feature-attribution {
    font-size: 11px; font-weight: 500;
    letter-spacing: 0.04em;
    color: rgba(255, 255, 255, 0.55);
  }
  .hero-feature-attribution strong {
    color: rgba(255, 255, 255, 0.88);
    font-weight: 600;
    letter-spacing: -0.005em;
  }

  .venue-map-link {
    display: inline-flex; align-items: center; justify-content: center;
    width: 18px; height: 18px;
    margin-left: 6px;
    color: var(--teal-bright);
    opacity: 0.75;
    transition: opacity 0.2s var(--ease), transform 0.2s var(--ease);
    vertical-align: -3px;
  }
  .venue-map-link:hover {
    opacity: 1;
    transform: translateY(-1px);
  }
  .venue-map-link svg { width: 14px; height: 14px; }

  .hosted {
    display: inline-flex; align-items: center; gap: 12px;
    padding: 8px 18px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 100px;
    margin-bottom: 28px;
    backdrop-filter: saturate(180%) blur(20px);
    -webkit-backdrop-filter: saturate(180%) blur(20px);
  }
  .hosted-label {
    font-size: 10px; font-weight: 500;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: rgba(255, 255, 255, 0.5);
  }
  .hosted-brand {
    display: inline-flex; align-items: center;
    line-height: 0;
  }

  .hero-benefits {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    width: 100%;
    max-width: 560px;
    margin: 0 0 28px;
    padding: 14px 4px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
  }
  .hero-benefit {
    display: flex; align-items: center; gap: 10px;
  }
  .hero-benefit-icon {
    width: 26px; height: 26px;
    border-radius: 7px;
    background: rgba(6, 202, 214, 0.12);
    border: 1px solid rgba(6, 202, 214, 0.28);
    display: grid; place-items: center;
    flex-shrink: 0;
  }
  .hero-benefit-icon svg {
    width: 13px; height: 13px;
    color: var(--teal-bright);
    stroke-width: 1.8;
  }
  .hero-benefit-text {
    font-size: 12px;
    font-weight: 600;
    color: rgba(255, 255, 255, 0.92);
    letter-spacing: -0.01em;
    line-height: 1.25;
  }

  .hero-cta {
    display: flex; align-items: center; gap: 8px;
    width: 100%; max-width: 460px;
    background:
      linear-gradient(160deg, rgba(0, 40, 110, 0.18) 0%, rgba(0, 25, 75, 0.12) 100%);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 100px;
    padding: 5px 5px 5px 20px;
    backdrop-filter: saturate(200%) blur(28px);
    -webkit-backdrop-filter: saturate(200%) blur(28px);
    box-shadow:
      0 14px 40px -10px rgba(0, 0, 0, 0.5),
      inset 0 1px 0 rgba(255, 255, 255, 0.1);
  }
  .hero-cta input {
    flex: 1; background: transparent;
    border: none; outline: none;
    color: var(--white); font-size: 14px;
    padding: 10px 4px; letter-spacing: -0.01em;
    min-width: 0;
  }
  .hero-cta input::placeholder { color: rgba(255, 255, 255, 0.5); }
  .hero-cta button {
    flex-shrink: 0;
    background: var(--teal); color: var(--ink);
    border: none; padding: 11px 20px; border-radius: 100px;
    font-weight: 700; font-size: 13.5px;
    cursor: pointer;
    transition: all 0.25s var(--ease);
    letter-spacing: -0.01em;
    display: inline-flex; align-items: center; gap: 6px;
    white-space: nowrap;
  }
  .hero-cta button:hover {
    background: var(--teal-bright);
    box-shadow: 0 8px 22px -4px rgba(0, 199, 177, 0.5);
  }
  .hero-cta button svg { transition: transform 0.3s var(--ease); }
  .hero-cta button:hover svg { transform: translateX(3px); }
  .hero-cta-note {
    font-size: 11.5px; color: rgba(255, 255, 255, 0.55);
    margin-top: 14px;
    display: inline-flex; align-items: center; gap: 7px;
    letter-spacing: 0.01em;
  }
  .hero-cta-note::before {
    content: ''; width: 5px; height: 5px; border-radius: 50%;
    background: var(--teal); box-shadow: 0 0 8px var(--teal);
    animation: pulse 2s var(--ease) infinite;
  }
  @keyframes pulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.6; transform: scale(1.3); }
  }

  /* =========================
     RIGHT-COLUMN GLASS CARD
     ========================= */
  .hero-card {
    width: 100%;
    background:
      linear-gradient(160deg, rgba(0, 70, 165, 0.48) 0%, rgba(0, 50, 130, 0.34) 100%);
    border: 1px solid rgba(255, 255, 255, 0.18);
    border-radius: 24px;
    padding: 32px 32px 28px;
    backdrop-filter: saturate(220%) blur(40px);
    -webkit-backdrop-filter: saturate(220%) blur(40px);
    box-shadow:
      0 32px 80px -20px rgba(0, 35, 105, 0.65),
      inset 0 1px 0 rgba(255, 255, 255, 0.18);
    position: relative;
  }
  .hero-card::before {
    content: '';
    position: absolute;
    top: 0; left: 24px; right: 24px;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
  }

  .hero-card-header {
    display: flex; justify-content: space-between; align-items: center;
    padding-bottom: 18px;
    margin-bottom: 22px;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    flex-wrap: wrap;
    gap: 12px;
  }
  .hero-card-eyebrow {
    font-size: 10px; font-weight: 600;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: var(--teal-bright);
  }
  .hero-card-status {
    font-size: 10.5px; font-weight: 500;
    letter-spacing: 0.04em;
    color: rgba(255, 255, 255, 0.6);
    display: inline-flex; align-items: center; gap: 6px;
  }
  .hero-card-status::before {
    content: ''; width: 5px; height: 5px; border-radius: 50%;
    background: var(--teal); box-shadow: 0 0 8px var(--teal);
  }

  .hero-card-meta {
    display: flex; flex-direction: column; gap: 14px;
    margin-bottom: 24px;
  }
  .hero-card-meta .meta-item { display: flex; align-items: center; gap: 12px; }
  .hero-card-meta .meta-icon {
    width: 18px; height: 18px;
    display: grid; place-items: center; flex-shrink: 0;
  }
  .hero-card-meta .meta-icon svg {
    width: 16px; height: 16px;
    color: var(--teal-bright);
    stroke-width: 1.6;
  }
  .hero-card-meta .meta-text { text-align: left; }
  .hero-card-meta .meta-text .primary {
    font-size: 14px; font-weight: 600; color: var(--white);
    letter-spacing: -0.012em; line-height: 1.3;
  }
  .hero-card-meta .meta-text .secondary {
    font-size: 12px; color: rgba(255, 255, 255, 0.58);
    margin-top: 2px; letter-spacing: -0.005em;
  }

  .hero-card-speakers-label {
    font-size: 10px; font-weight: 600;
    letter-spacing: 0.2em; text-transform: uppercase;
    color: rgba(255, 255, 255, 0.45);
    margin-bottom: 14px;
  }
  .speaker-mini-row {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
  }
  .speaker-mini {
    display: flex; flex-direction: column; align-items: center;
    text-align: center;
  }
  .speaker-mini-avatar {
    width: 84px; height: 84px; border-radius: 50%;
    background: linear-gradient(135deg, rgba(6, 202, 214, 0.92) 0%, rgba(0, 61, 165, 0.92) 100%);
    display: grid; place-items: center;
    color: var(--white); font-weight: 500; font-size: 19px;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 24px rgba(0, 30, 90, 0.55);
    margin-bottom: 12px;
    letter-spacing: -0.01em;
  }
  .speaker-mini-name {
    font-size: 13.5px; font-weight: 600;
    color: rgba(255, 255, 255, 0.94); line-height: 1.25;
    letter-spacing: -0.01em;
  }
  .speaker-mini-role {
    font-size: 12px; color: rgba(255, 255, 255, 0.55);
    line-height: 1.3; margin-top: 3px;
    letter-spacing: -0.005em;
  }

  .hero-perks {
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
  }
  .hero-perks-label {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.16em; text-transform: uppercase;
    color: var(--teal-bright);
    margin-bottom: 12px;
  }
  .hero-perks-label svg {
    width: 13px; height: 13px;
    color: var(--teal-bright);
  }
  .hero-perks-pills {
    display: flex; flex-wrap: wrap; gap: 8px;
  }
  .hero-perk-pill {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 7px 13px;
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 100px;
    font-size: 12.5px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.92);
    letter-spacing: -0.005em;
    transition: background 0.2s var(--ease), border-color 0.2s var(--ease);
  }
  .hero-perk-pill:hover {
    background: rgba(255, 255, 255, 0.1);
    border-color: rgba(255, 255, 255, 0.24);
  }
  .hero-perk-pill svg {
    width: 13px; height: 13px;
    color: var(--teal-bright);
    flex-shrink: 0;
    stroke-width: 1.8;
  }

    /* =========================
     SECTIONS — CENTERED DEFAULT
     ========================= */
  section.band { padding: 76px 0; position: relative; }
  .section-head {
    max-width: 760px; margin: 0 auto 48px; text-align: center;
  }
  .section-head .eyebrow { margin-bottom: 18px; display: inline-block; }
  .section-head h2 {
    font-size: clamp(28px, 4vw, 50px);
    line-height: 1.08;
    font-weight: 500;
    color: var(--navy-deep);
    margin-bottom: 20px;
    letter-spacing: -0.035em;
  }
  .section-head h2 .light { font-weight: 300; color: var(--ink); opacity: 0.55; }
  .section-head h2 .accent { color: var(--navy); font-weight: 500; }
  .section-head .lede {
    font-size: 18px; line-height: 1.55;
    color: var(--muted);
    font-weight: 400;
    letter-spacing: -0.01em;
    max-width: 640px; margin: 0 auto;
  }

  .eyebrow-mark {
    display: inline-flex; align-items: center; gap: 12px;
  }
  .eyebrow-mark::before,
  .eyebrow-mark::after {
    content: ''; width: 24px; height: 1.5px;
    background: linear-gradient(90deg, var(--navy), var(--teal));
    border-radius: 2px;
  }
  .eyebrow-mark::after {
    background: linear-gradient(90deg, var(--teal), var(--navy));
  }

  /* =========================
     BRIEFING — three-up differentiator cards
     ========================= */
  .briefing-band {
    background: var(--white);
    padding: 72px 0 56px;
  }
  .briefing-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    max-width: 1080px; margin: 0 auto;
  }
  .briefing-card {
    background: var(--white);
    border: 1px solid var(--hairline);
    border-radius: 18px;
    padding: 32px 28px 28px;
    position: relative;
    transition: transform 0.4s var(--ease), box-shadow 0.4s var(--ease), border-color 0.4s var(--ease);
    overflow: hidden;
    display: flex; flex-direction: column;
  }
  .briefing-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 48px -16px rgba(0, 30, 90, 0.18);
    border-color: rgba(0, 199, 177, 0.35);
  }
  .briefing-card::before {
    content: '';
    position: absolute; top: 0; left: 24px; right: 24px; height: 2px;
    background: linear-gradient(90deg, var(--teal), var(--navy));
    border-radius: 2px;
    opacity: 0.7;
  }
  .briefing-tag {
    display: inline-block;
    font-size: 10px; font-weight: 700;
    letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--teal-deep);
    background: rgba(0, 199, 177, 0.09);
    padding: 4px 10px; border-radius: 100px;
    margin-bottom: 16px;
    align-self: flex-start;
  }
  .briefing-card h3 {
    font-size: 19px; font-weight: 600;
    color: var(--navy-deep);
    line-height: 1.25;
    letter-spacing: -0.022em;
    margin-bottom: 10px;
  }
  .briefing-card p {
    font-size: 14px; line-height: 1.55;
    color: var(--muted);
    letter-spacing: -0.005em;
    margin-bottom: 22px;
    flex-grow: 1;
  }
  .briefing-stat {
    display: flex; align-items: baseline; gap: 10px;
    padding-top: 18px;
    border-top: 1px solid var(--hairline);
    margin-top: auto;
  }
  .briefing-stat-num {
    font-size: 28px; font-weight: 600;
    color: var(--navy);
    letter-spacing: -0.035em;
    line-height: 1;
  }
  .briefing-stat-label {
    font-size: 12px; color: var(--muted);
    line-height: 1.35;
    letter-spacing: -0.005em;
  }

  /* =========================
     STATS — by the numbers
     ========================= */
  .stats-band {
    padding: 72px 0 64px;
    background: linear-gradient(180deg, var(--ink) 0%, var(--navy-rich) 100%);
    color: var(--white);
    position: relative; overflow: hidden;
  }
  .stats-band::before {
    content: ''; position: absolute; top: -20%; left: -10%;
    width: 50%; aspect-ratio: 1; border-radius: 50%;
    background: radial-gradient(circle, rgba(0, 199, 177, 0.14) 0%, transparent 55%);
    filter: blur(50px);
  }
  .stats-band::after {
    content: ''; position: absolute; bottom: -30%; right: -10%;
    width: 50%; aspect-ratio: 1; border-radius: 50%;
    background: radial-gradient(circle, rgba(0, 61, 165, 0.18) 0%, transparent 55%);
    filter: blur(50px);
  }
  .stats-band .section-head { margin-bottom: 18px; }
  .stats-band .section-head h2 { color: var(--white); }
  .stats-band .section-head h2 .light { color: rgba(255, 255, 255, 0.5); }
  .stats-band .section-head .lede { color: rgba(255, 255, 255, 0.7); max-width: 680px; }
  .stats-band .eyebrow { color: var(--teal); }
  .stats-band .eyebrow-mark::before,
  .stats-band .eyebrow-mark::after {
    background: linear-gradient(90deg, var(--teal), rgba(255,255,255,0.3));
  }
  .stats-band .eyebrow-mark::after {
    background: linear-gradient(90deg, rgba(255,255,255,0.3), var(--teal));
  }
  .stats-attribution {
    text-align: center;
    font-size: 11.5px; font-weight: 500;
    letter-spacing: 0.06em;
    color: rgba(255, 255, 255, 0.45);
    margin-bottom: 36px;
    text-transform: uppercase;
    padding: 0 16px;
  }
  .stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    max-width: 1080px; margin: 0 auto;
    position: relative; z-index: 2;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
  }
  .stat-cell {
    padding: 36px 28px;
    text-align: left;
    border-right: 1px solid rgba(255, 255, 255, 0.08);
    position: relative;
  }
  .stat-cell:last-child { border-right: none; }
  .stat-num {
    font-size: clamp(36px, 4vw, 54px);
    font-weight: 600;
    line-height: 1;
    letter-spacing: -0.04em;
    margin-bottom: 14px;
    background: linear-gradient(135deg, var(--teal-bright), var(--teal));
    -webkit-background-clip: text; background-clip: text;
    -webkit-text-fill-color: transparent;
  }
  .stat-headline {
    font-size: 14px; font-weight: 600;
    color: var(--white);
    letter-spacing: -0.012em;
    line-height: 1.3;
    margin-bottom: 4px;
  }
  .stat-sub {
    font-size: 12.5px; line-height: 1.45;
    color: rgba(255, 255, 255, 0.55);
    letter-spacing: -0.005em;
  }
  .stats-takeaway {
    text-align: center;
    margin-top: 32px;
    font-size: 14.5px;
    color: rgba(255, 255, 255, 0.78);
    max-width: 640px;
    margin-left: auto; margin-right: auto;
    line-height: 1.55;
    letter-spacing: -0.01em;
    padding: 0 16px;
  }
  .stats-takeaway strong {
    color: var(--white);
    font-weight: 600;
  }

.speaker-mini-avatar img { width:100%; height:100%; object-fit: cover; display: block; border-radius: 50%;}
  /* =========================
     PERKS STRIP
     ========================= */
  .perks-band {
    background: var(--off-white);
    padding: 56px 0;
    border-bottom: 1px solid var(--hairline);
  }
  .perks-inner {
    max-width: 1080px; margin: 0 auto;
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 48px; align-items: center;
  }
  .perks-headline .eyebrow {
    display: inline-block;
    margin-bottom: 8px;
  }
  .perks-headline h3 {
    font-size: 22px; font-weight: 500;
    color: var(--navy-deep);
    line-height: 1.2;
    letter-spacing: -0.03em;
  }
  .perks-headline h3 .light { font-weight: 300; color: var(--ink); opacity: 0.55; }
  .perks-list {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
  }
  .perk-item {
    display: flex; flex-direction: column; gap: 6px;
    padding-left: 16px;
    border-left: 2px solid var(--teal);
  }
  .perk-label {
    font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.16em; text-transform: uppercase;
    color: var(--teal-deep);
  }
  .perk-name {
    font-size: 14px; font-weight: 600;
    color: var(--navy-deep);
    letter-spacing: -0.012em;
    line-height: 1.3;
  }

  /* =========================
     AGENDA
     ========================= */
  .agenda-band { background: var(--off-white); }
  .agenda-loc {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 9px 16px;
    background: var(--white);
    border: 1px solid var(--hairline);
    border-radius: 100px;
    font-size: 13.5px; font-weight: 500;
    color: var(--navy-deep); letter-spacing: -0.01em;
    margin: 0 auto 48px;
    box-shadow: var(--shadow-xs);
    flex-wrap: wrap;
    justify-content: center;
    text-align: center;
  }
  .agenda-loc-wrap { text-align: center; padding: 0 16px; }
  .agenda-loc svg { width: 14px; height: 14px; color: var(--teal-deep); flex-shrink: 0; }

  .agenda-list {
    max-width: 880px; margin: 0 auto;
    display: flex; flex-direction: column;
    gap: 8px;
  }
  .agenda-row {
    display: grid;
    grid-template-columns: 110px 1fr;
    gap: 32px; align-items: flex-start;
    padding: 22px 24px;
    background: var(--white);
    border: 1px solid var(--hairline);
    border-radius: 14px;
    transition: transform 0.3s var(--ease), border-color 0.3s var(--ease), box-shadow 0.3s var(--ease);
  }
  .agenda-row:hover {
    transform: translateX(4px);
    border-color: rgba(0, 199, 177, 0.4);
    box-shadow: 0 12px 28px -12px rgba(0, 30, 90, 0.12);
  }
  .agenda-time {
    font-size: 13px; font-weight: 700;
    color: var(--navy);
    font-variant-numeric: tabular-nums;
    letter-spacing: -0.005em;
    padding-top: 2px;
  }
  .agenda-content h4 {
    font-size: 16.5px; font-weight: 600;
    color: var(--navy-deep);
    margin-bottom: 6px;
    letter-spacing: -0.018em;
    line-height: 1.3;
  }
  .agenda-content p {
    font-size: 13.5px; color: var(--muted);
    line-height: 1.5;
    margin-bottom: 8px;
    max-width: 580px;
  }
  .agenda-tag {
    display: inline-block;
    font-size: 9.5px; font-weight: 700;
    letter-spacing: 0.12em; text-transform: uppercase;
    color: var(--teal-deep);
    background: rgba(0, 199, 177, 0.1);
    padding: 3px 8px; border-radius: 100px;
    margin-left: 8px;
    vertical-align: middle;
  }
  .agenda-speaker-line {
    display: inline-flex; align-items: center; gap: 8px;
    font-size: 12px;
    color: var(--navy);
    margin-top: 2px;
    flex-wrap: wrap;
  }
  .agenda-speaker-line::before {
    content: '';
    width: 5px; height: 5px; border-radius: 50%;
    background: var(--teal);
    flex-shrink: 0;
  }
  .agenda-speaker-line strong {
    font-weight: 700;
    color: var(--navy-deep);
    letter-spacing: -0.005em;
  }
  .agenda-speaker-line .role {
    color: var(--muted);
    font-weight: 400;
  }
  .agenda-speaker-line .speaker-link {
    color: var(--navy-deep);
    text-decoration: none;
    border-bottom: 1px solid rgba(0, 43, 122, 0.2);
    transition: color 0.2s var(--ease), border-color 0.2s var(--ease);
  }
  .agenda-speaker-line .speaker-link:hover {
    color: var(--teal-deep);
    border-bottom-color: var(--teal);
  }

  /* =========================
     BEFORE YOU ARRIVE
     ========================= */
  .bya-band {
    padding: 72px 0;
    background: linear-gradient(180deg, var(--ink) 0%, var(--navy-rich) 100%);
    color: var(--white); position: relative; overflow: hidden;
  }
  .bya-band::before {
    content: ''; position: absolute; top: -30%; right: -10%;
    width: 50%; aspect-ratio: 1; border-radius: 50%;
    background: radial-gradient(circle, rgba(0, 199, 177, 0.16) 0%, transparent 55%);
    filter: blur(50px);
  }
  .bya-band::after {
    content: ''; position: absolute; bottom: -40%; left: -15%;
    width: 60%; aspect-ratio: 1; border-radius: 50%;
    background: radial-gradient(circle, rgba(0, 61, 165, 0.18) 0%, transparent 55%);
    filter: blur(50px);
  }
  .bya-band .section-head { margin-bottom: 40px; }
  .bya-band .section-head h2 { color: var(--white); }
  .bya-band .section-head h2 .light { color: rgba(255, 255, 255, 0.5); }
  .bya-band .section-head .lede { color: rgba(255, 255, 255, 0.7); }
  .bya-band .eyebrow { color: var(--teal); }
  .bya-band .eyebrow-mark::before,
  .bya-band .eyebrow-mark::after {
    background: linear-gradient(90deg, var(--teal), rgba(255,255,255,0.3));
  }
  .bya-band .eyebrow-mark::after {
    background: linear-gradient(90deg, rgba(255,255,255,0.3), var(--teal));
  }

  .bya-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
    position: relative; z-index: 2;
    max-width: 1080px; margin: 0 auto;
  }
  .bya-card {
    background: rgba(255, 255, 255, 0.04);
    backdrop-filter: saturate(180%) blur(30px);
    -webkit-backdrop-filter: saturate(180%) blur(30px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    padding: 32px 30px;
    display: flex; flex-direction: column;
  }
  .bya-card-eyebrow {
    font-size: 10.5px; font-weight: 700;
    letter-spacing: 0.18em; text-transform: uppercase;
    color: var(--teal-bright);
    margin-bottom: 12px;
  }
  .bya-card h3 {
    font-size: 22px; font-weight: 500;
    color: var(--white);
    margin-bottom: 10px;
    letter-spacing: -0.025em;
    line-height: 1.2;
  }
  .bya-card h3 .light { font-weight: 300; color: rgba(255, 255, 255, 0.55); }
  .bya-card p {
    font-size: 14px; line-height: 1.55;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 20px;
    letter-spacing: -0.005em;
  }
  .bya-card-meta {
    font-size: 11.5px; font-weight: 500;
    color: rgba(255, 255, 255, 0.5);
    margin-bottom: 16px;
    letter-spacing: 0.04em;
  }
  .bya-card .btn { margin-top: auto; align-self: flex-start; }

  /* =========================
     BUTTONS
     ========================= */
  .btn {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 12px 24px; border-radius: 100px;
    font-weight: 600; font-size: 14px;
    letter-spacing: -0.01em;
    transition: all 0.3s var(--ease);
    cursor: pointer; border: none;
  }
  .btn-teal {
    background: var(--teal); color: var(--ink);
    box-shadow: 0 8px 24px -6px rgba(0, 199, 177, 0.5);
    font-weight: 700;
  }
  .btn-teal:hover {
    background: var(--teal-bright);
    transform: translateY(-2px);
    box-shadow: 0 14px 32px -6px rgba(0, 199, 177, 0.6);
  }
  .btn-navy {
    background: var(--navy); color: var(--white);
    font-weight: 500;
    box-shadow: var(--shadow-navy);
  }
  .btn-navy:hover {
    background: var(--navy-deep);
    transform: translateY(-2px);
    box-shadow: 0 14px 32px -6px rgba(0, 61, 165, 0.5);
  }
  .btn-teal-outline {
    background: transparent;
    color: var(--teal-bright);
    border: 1px solid rgba(0, 199, 177, 0.5);
    font-weight: 600;
  }
  .btn-teal-outline:hover {
    background: rgba(0, 199, 177, 0.12);
    border-color: var(--teal);
    color: var(--white);
    transform: translateY(-2px);
  }
  .btn-arrow { transition: transform 0.3s var(--ease); }
  .btn:hover .btn-arrow { transform: translateX(4px); }

  /* =========================
     FULL REGISTRATION
     ========================= */
  .full-reg-band {
    background: linear-gradient(180deg, #050811 0%, var(--ink) 100%);
    color: var(--white);
    position: relative; overflow: hidden;
  }
  .full-reg-band::before {
    content: ''; position: absolute; top: -20%; left: 50%;
    transform: translateX(-50%);
    width: 80%; aspect-ratio: 1.6; border-radius: 50%;
    background: radial-gradient(ellipse, rgba(0, 61, 165, 0.22) 0%, transparent 55%);
    filter: blur(40px);
  }
  .full-reg-band .section-head h2 { color: var(--white); }
  .full-reg-band .section-head h2 .light { color: rgba(255, 255, 255, 0.5); }
  .full-reg-band .section-head .lede { color: rgba(255, 255, 255, 0.72); }
  .full-reg-band .eyebrow { color: var(--teal); }
  .full-reg-band .eyebrow-mark::before,
  .full-reg-band .eyebrow-mark::after {
    background: linear-gradient(90deg, var(--teal), rgba(255,255,255,0.3));
  }
  .full-reg-band .eyebrow-mark::after {
    background: linear-gradient(90deg, rgba(255,255,255,0.3), var(--teal));
  }

  .reg-summary {
    display: flex; justify-content: center; gap: 48px; flex-wrap: wrap;
    margin: 0 auto 40px;
    padding: 20px 16px;
    border-top: 1px solid rgba(255, 255, 255, 0.12);
    border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    max-width: 720px;
  }
  .reg-summary .meta-item { display: flex; align-items: center; gap: 12px; }
  .reg-summary .meta-icon {
    width: 18px; height: 18px;
    display: grid; place-items: center; flex-shrink: 0;
  }
  .reg-summary .meta-icon svg {
    width: 16px; height: 16px;
    color: var(--teal-bright);
    stroke-width: 1.6;
  }
  .reg-summary .meta-text { text-align: left; }
  .reg-summary .meta-text .primary {
    font-size: 14px; font-weight: 600; color: var(--white);
    letter-spacing: -0.012em; line-height: 1.3;
  }
  .reg-summary .meta-text .secondary {
    font-size: 12px; margin-top: 2px;
    color: rgba(255, 255, 255, 0.55);
  }

  .full-form {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: saturate(180%) blur(30px);
    -webkit-backdrop-filter: saturate(180%) blur(30px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    border-radius: 24px;
    padding: 44px 40px;
    max-width: 560px; margin: 0 auto;
    position: relative; z-index: 2;
    text-align: left;
  }
  .full-form h3 {
    font-size: 22px; font-weight: 500;
    color: var(--white);
    letter-spacing: -0.025em;
    margin-bottom: 5px; text-align: center;
  }
  .full-form-sub {
    font-size: 13px; color: rgba(255, 255, 255, 0.6);
    padding-bottom: 28px; text-align: center;
  }
  .fineprint {
    font-size: 11.5px; color: rgba(255, 255, 255, 0.5);
    margin-top: 16px; line-height: 1.55; text-align: center;
  }

  /* =========================
     GRAVITY FORMS DARK GLASS OVERRIDES
     ========================= */
  .full-form .gform_wrapper {
    margin: 0 !important;
    font-family: 'Inter', sans-serif !important;
  }
  .full-form .gform_wrapper form { margin: 0; }
  .full-form .gform_wrapper .gform_heading { display: none !important; }

  /* Validation container / honeypot hide */
  .full-form .gform_wrapper .gform_validation_container,
  .full-form .gform_wrapper .gfield_visibility_hidden,
  .full-form .gform_wrapper .gform_validation_container.gfield {
    display: none !important;
    position: absolute !important;
    left: -9000px !important;
  }

  /* Field grid - 2 column layout */
  .full-form .gform_wrapper .gform_fields {
    display: grid !important;
    grid-template-columns: 1fr 1fr;
    gap: 14px !important;
    list-style: none !important;
    padding: 0 !important;
    margin: 0 !important;
  }
  .full-form .gform_wrapper .gfield {
    grid-column: span 2;
    margin: 0 !important;
    padding: 0 !important;
    width: 100% !important;
    max-width: 100% !important;
  }
  .full-form .gform_wrapper .gfield.gf_left_half,
  .full-form .gform_wrapper .gfield.gf_right_half,
  .full-form .gform_wrapper .gfield--width-half {
    grid-column: span 1;
  }

  /* Labels */
  .full-form .gform_wrapper .gfield_label {
    color: rgba(255, 255, 255, 0.85) !important;
    font-size: 12.5px !important;
    font-weight: 500 !important;
    letter-spacing: -0.005em !important;
    margin-bottom: 6px !important;
    font-family: 'Inter', sans-serif !important;
  }
  .full-form .gform_wrapper .gfield_required {
    color: var(--teal-bright) !important;
    margin-left: 2px;
  }
  .full-form .gform_wrapper .gfield_description {
    color: rgba(255, 255, 255, 0.5) !important;
    font-size: 11.5px !important;
    padding-top: 4px !important;
  }

  /* Inputs */
  .full-form .gform_wrapper input[type="text"],
  .full-form .gform_wrapper input[type="email"],
  .full-form .gform_wrapper input[type="tel"],
  .full-form .gform_wrapper input[type="url"],
  .full-form .gform_wrapper input[type="number"],
  .full-form .gform_wrapper select,
  .full-form .gform_wrapper textarea {
    width: 100% !important;
    padding: 14px 16px !important;
    background: rgba(255, 255, 255, 0.06) !important;
    border: 1px solid rgba(255, 255, 255, 0.14) !important;
    border-radius: 10px !important;
    color: var(--white) !important;
    font-size: 14.5px !important;
    font-family: 'Inter', sans-serif !important;
    letter-spacing: -0.01em !important;
    transition: all 0.25s var(--ease) !important;
    line-height: 1.4 !important;
    box-shadow: none !important;
  }
  .full-form .gform_wrapper input::placeholder,
  .full-form .gform_wrapper textarea::placeholder {
    color: rgba(255, 255, 255, 0.55) !important;
    font-weight: 400 !important;
  }
  .full-form .gform_wrapper input:focus,
  .full-form .gform_wrapper select:focus,
  .full-form .gform_wrapper textarea:focus {
    outline: none !important;
    background: rgba(255, 255, 255, 0.10) !important;
    border-color: rgba(6, 202, 214, 0.5) !important;
    box-shadow: 0 0 0 3px rgba(6, 202, 214, 0.15) !important;
  }

  /* Select dropdown */
  .full-form .gform_wrapper select {
    appearance: none;
    -webkit-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8' fill='none'%3E%3Cpath d='M1 1.5L6 6.5L11 1.5' stroke='%23ffffff' stroke-opacity='0.6' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E") !important;
    background-repeat: no-repeat !important;
    background-position: right 16px center !important;
    padding-right: 42px !important;
  }
  .full-form .gform_wrapper select option {
    background: var(--ink);
    color: var(--white);
  }

  /* Checkbox/Radio */
  .full-form .gform_wrapper .gfield_checkbox label,
  .full-form .gform_wrapper .gfield_radio label,
  .full-form .gform_wrapper .gchoice label {
    color: rgba(255, 255, 255, 0.7) !important;
    font-size: 12.5px !important;
    line-height: 1.5 !important;
    letter-spacing: -0.005em !important;
    font-weight: 400 !important;
    cursor: pointer;
  }
  .full-form .gform_wrapper input[type="checkbox"],
  .full-form .gform_wrapper input[type="radio"] {
    accent-color: var(--teal);
    margin-right: 8px;
  }

  /* Submit button */
  .full-form .gform_wrapper .gform_footer {
    padding: 12px 0 0 0 !important;
    margin: 0 !important;
  }
  .full-form .gform_wrapper .gform_button {
    width: 100% !important;
    background: var(--teal) !important;
    color: var(--ink) !important;
    padding: 14px !important;
    border-radius: 10px !important;
    border: none !important;
    font-weight: 700 !important;
    font-size: 15px !important;
    cursor: pointer;
    transition: all 0.25s var(--ease) !important;
    letter-spacing: -0.01em !important;
    font-family: 'Inter', sans-serif !important;
  }
  .full-form .gform_wrapper .gform_button:hover {
    background: var(--teal-bright) !important;
    box-shadow: 0 10px 28px -6px rgba(0, 199, 177, 0.5) !important;
    transform: translateY(-1px);
  }

  /* Validation messages */
  .full-form .gform_wrapper .gform_validation_errors,
  .full-form .gform_wrapper .validation_message,
  .full-form .gform_wrapper .gfield_validation_message {
    background: rgba(255, 90, 90, 0.08) !important;
    border: 1px solid rgba(255, 90, 90, 0.3) !important;
    border-radius: 8px !important;
    color: #ff9a9a !important;
    font-size: 12.5px !important;
    padding: 10px 14px !important;
    margin-top: 6px !important;
  }
  .full-form .gform_wrapper .gform_validation_errors {
    margin-bottom: 18px !important;
  }
  .full-form .gform_wrapper .gform_validation_errors h2 {
    color: #ff9a9a !important;
    font-size: 13px !important;
    font-weight: 600 !important;
  }
  .full-form .gform_wrapper .gfield_error input,
  .full-form .gform_wrapper .gfield_error select,
  .full-form .gform_wrapper .gfield_error textarea {
    border-color: rgba(255, 90, 90, 0.5) !important;
  }

  /* Confirmation */
  .full-form .gform_confirmation_wrapper,
  .full-form .gform_confirmation_message {
    background: rgba(6, 202, 214, 0.08);
    border: 1px solid rgba(6, 202, 214, 0.25);
    border-radius: 12px;
    padding: 20px;
    color: var(--white);
    font-size: 14.5px;
    line-height: 1.55;
    text-align: center;
  }

  /* Spinner */
  .full-form .gform_wrapper .gform_ajax_spinner {
    margin-left: 12px;
    vertical-align: middle;
  }

  /* =========================
     FOOTER
     ========================= */
  footer {
    background: var(--ink);
    color: rgba(255, 255, 255, 0.5);
    padding: 40px 0;
    border-top: 1px solid rgba(255, 255, 255, 0.06);
    font-size: 13px;
  }
  .footer-inner {
    display: flex; justify-content: space-between; align-items: center;
    flex-wrap: wrap; gap: 24px;
  }
  .footer-links { display: flex; gap: 32px; flex-wrap: wrap; }
  .footer-links a { transition: color 0.25s var(--ease); }
  .footer-links a:hover { color: var(--teal); }

  /* =========================
     FADE IN
     ========================= */
  .fade-up { opacity: 0; transform: translateY(24px); transition: opacity 0.8s var(--ease), transform 0.8s var(--ease); }
  .fade-up.in { opacity: 1; transform: none; }

  /* =========================
     RESPONSIVE — TABLET (≤1024px)
     ========================= */
  @media (max-width: 1024px) {
    .wrap { padding: 0 28px; }
    .nav-inner { padding: 12px 24px; gap: 24px; }
    .nav-links { gap: 28px; }

    .hero { padding: 84px 0 48px; min-height: auto; }
    .hero-inner {
      padding: 24px;
      grid-template-columns: 1fr;
      gap: 40px;
      max-width: 720px;
    }
    .hero-card { padding: 28px 26px 24px; }

    section.band { padding: 64px 0; }
    .briefing-band { padding: 60px 0 48px; }
    .stats-band { padding: 60px 0 52px; }
    .bya-band { padding: 60px 0; }
    .perks-band { padding: 48px 0; }
    .section-head { margin-bottom: 40px; }

    .briefing-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      max-width: 760px;
    }
    .briefing-card:last-child {
      grid-column: span 2;
      max-width: 380px;
      justify-self: center;
    }

    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .stat-cell { padding: 32px 24px; }
    .stat-cell:nth-child(2) { border-right: none; }
    .stat-cell:nth-child(1),
    .stat-cell:nth-child(2) {
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .perks-inner { grid-template-columns: 1fr; gap: 28px; text-align: center; }
    .perks-headline h3 { text-align: center; }
    .perks-list { grid-template-columns: repeat(4, 1fr); }

    .bya-grid { grid-template-columns: 1fr; gap: 20px; max-width: 580px; }

    .agenda-row {
      grid-template-columns: 100px 1fr;
      gap: 24px;
      padding: 20px;
    }
  }

  /* =========================
     RESPONSIVE — SMALL TABLET (≤768px)
     ========================= */
  @media (max-width: 768px) {
    .wrap { padding: 0 22px; }
    .nav-inner { padding: 12px 22px; gap: 16px; }
    .nav-links { display: none; }

    .hero { padding: 76px 0 40px; }
    .hero-inner { padding: 20px; gap: 32px; }
    .hero h1 { font-size: clamp(30px, 6vw, 42px); }
    .hero-feature { padding: 16px 18px; }
    .hero-feature-title { font-size: 14px; }
    .hero-feature-desc { font-size: 12.5px; }

    .briefing-grid {
      grid-template-columns: 1fr;
      gap: 16px;
      max-width: 480px;
    }
    .briefing-card:last-child {
      grid-column: auto;
      max-width: none;
      justify-self: stretch;
    }
    .briefing-card { padding: 28px 24px 24px; }

    .perks-list { grid-template-columns: repeat(2, 1fr); gap: 18px; }

    .agenda-row {
      grid-template-columns: 1fr;
      gap: 8px;
      padding: 20px;
    }
    .agenda-time {
      font-size: 11.5px;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: var(--teal-deep);
    }

    .bya-card { padding: 28px 24px; }

    .full-form { padding: 32px 26px; }
    .full-form .gform_wrapper .gform_fields {
      grid-template-columns: 1fr !important;
      gap: 14px !important;
    }
    .full-form .gform_wrapper .gfield,
    .full-form .gform_wrapper .gfield.gf_left_half,
    .full-form .gform_wrapper .gfield.gf_right_half,
    .full-form .gform_wrapper .gfield--width-half {
      grid-column: span 1;
    }

    .reg-summary { gap: 24px; }
  }

  /* =========================
     RESPONSIVE — MOBILE (≤600px)
     ========================= */
  @media (max-width: 600px) {
    .wrap { padding: 0 18px; }
    .nav-inner { padding: 10px 18px; }
    .logo-img { height: 24px; }
    .nav-cta { padding: 7px 14px; font-size: 12.5px; }

    .hero { padding: 70px 0 36px; }
    .hero-inner { padding: 16px; gap: 28px; }
    .hero-label {
      font-size: 10px;
      padding: 6px 12px;
      letter-spacing: 0.14em;
      margin-bottom: 20px;
    }
    .hero h1 {
      font-size: 30px;
      letter-spacing: -0.035em;
      line-height: 1.08;
      margin-bottom: 16px;
    }
    .hero h1 .line { display: block; }
    .hero-lede { font-size: 15px; }

    .hero-feature {
      padding: 16px;
      max-width: 100%;
    }
    .hero-feature-eyebrow {
      font-size: 9.5px;
      letter-spacing: 0.16em;
    }
    .hero-feature-title { font-size: 13.5px; line-height: 1.4; }
    .hero-feature-desc { font-size: 12px; }
    .hero-feature-attribution { font-size: 10.5px; }

    .hero-benefits {
      grid-template-columns: 1fr;
      gap: 12px;
      max-width: 100%;
      padding: 14px 0;
    }
    .hero-benefit-text { font-size: 12.5px; }

    .hero-cta {
      flex-direction: column;
      padding: 10px;
      border-radius: 18px;
      gap: 8px;
      max-width: 100%;
    }
    .hero-cta input {
      width: 100%;
      padding: 12px;
      text-align: center;
    }
    .hero-cta button {
      width: 100%;
      justify-content: center;
      padding: 12px 20px;
    }

    .hero-card {
      padding: 22px 20px 20px;
      border-radius: 20px;
    }
    .hero-card-header {
      flex-direction: column;
      align-items: flex-start;
      gap: 8px;
      padding-bottom: 14px;
      margin-bottom: 18px;
    }
    .speaker-mini-row { gap: 10px; }
    .speaker-mini-avatar {
      width: 64px;
      height: 64px;
      font-size: 16px;
      margin-bottom: 8px;
    }
    .speaker-mini-name { font-size: 12px; }
    .speaker-mini-role { font-size: 11px; }
    .hero-perks-pills { gap: 6px; }
    .hero-perk-pill {
      padding: 6px 11px;
      font-size: 11.5px;
    }

    section.band { padding: 52px 0; }
    .briefing-band { padding: 48px 0 36px; }
    .stats-band { padding: 52px 0 40px; }
    .bya-band { padding: 52px 0; }
    .perks-band { padding: 40px 0; }
    .full-reg-band { padding: 56px 0; }

    .section-head { margin-bottom: 32px; }
    .section-head h2 { font-size: clamp(26px, 7vw, 34px); margin-bottom: 14px; }
    .section-head .lede { font-size: 15.5px; }

    .briefing-card {
      padding: 26px 22px 22px;
      border-radius: 14px;
    }
    .briefing-card h3 { font-size: 17.5px; }
    .briefing-card p { font-size: 13.5px; margin-bottom: 18px; }
    .briefing-stat-num { font-size: 26px; }

    .stats-grid { grid-template-columns: 1fr; }
    .stat-cell {
      border-right: none;
      border-bottom: 1px solid rgba(255, 255, 255, 0.08);
      padding: 26px 20px;
    }
    .stat-cell:last-child { border-bottom: none; }
    .stat-num { font-size: 38px; margin-bottom: 10px; }
    .stat-headline { font-size: 13.5px; }
    .stat-sub { font-size: 12px; }
    .stats-takeaway { font-size: 13.5px; margin-top: 24px; }

    .perks-list { grid-template-columns: 1fr; gap: 14px; }
    .perks-headline h3 { font-size: 20px; }
    .perk-item { padding-left: 14px; }

    .agenda-loc {
      font-size: 12.5px;
      padding: 8px 14px;
      margin-bottom: 32px;
    }
    .agenda-row {
      padding: 18px 16px;
      border-radius: 12px;
    }
    .agenda-row:hover { transform: none; }
    .agenda-content h4 { font-size: 15.5px; }
    .agenda-content p { font-size: 13px; }
    .agenda-tag {
      display: inline-block;
      margin-left: 0;
      margin-top: 6px;
      vertical-align: baseline;
    }
    .agenda-speaker-line { font-size: 11.5px; }

    .bya-card {
      padding: 24px 20px;
      border-radius: 16px;
    }
    .bya-card h3 { font-size: 19px; }
    .bya-card p { font-size: 13.5px; }
    .bya-card .btn {
      width: 100%;
      justify-content: center;
      padding: 12px 20px;
    }

    .reg-summary {
      gap: 16px;
      flex-direction: column;
      align-items: flex-start;
      padding: 18px 0;
      max-width: 100%;
    }
    .reg-summary .meta-item { width: 100%; }
    .full-form {
      padding: 26px 20px;
      border-radius: 18px;
    }
    .full-form h3 { font-size: 19px; }
    .full-form-sub { font-size: 12.5px; margin-bottom: 22px; }
    .full-form .gform_wrapper input,
    .full-form .gform_wrapper select,
    .full-form .gform_wrapper textarea {
      padding: 12px 14px !important;
      font-size: 14px !important;
    }
    .full-form .gform_wrapper .gform_button {
      padding: 13px !important;
      font-size: 14.5px !important;
    }

    footer { padding: 32px 0; }
    .footer-inner {
      flex-direction: column;
      text-align: center;
      gap: 18px;
    }
    .footer-links { gap: 22px; justify-content: center; }
  }

  /* =========================
     RESPONSIVE — SMALL MOBILE (≤380px)
     ========================= */
  @media (max-width: 380px) {
    .wrap { padding: 0 14px; }
    .hero h1 { font-size: 26px; }
    .nav-inner { padding: 10px 14px; gap: 12px; }
    .logo-img { height: 22px; }
    .nav-cta { padding: 6px 12px; font-size: 12px; }
    .hero-card { padding: 20px 16px 18px; }
    .speaker-mini-avatar { width: 56px; height: 56px; font-size: 14px; }
    .stat-num { font-size: 34px; }
    .briefing-card h3 { font-size: 16.5px; }
    .full-form { padding: 22px 16px; }
  }
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav">
  <div class="nav-inner">
    <a href="#" class="logo" aria-label="Zycus"><img class="logo-img" src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus"></a>
    <ul class="nav-links">
      <li><a href="#briefing">Briefing</a></li>
      <li><a href="#research">Research</a></li>
      <li><a href="#agenda">Agenda</a></li>
      <li><a href="#refer">Before You Arrive</a></li>
    </ul>
    <a href="#register" class="nav-cta">Reserve Seat</a>
  </div>
</nav>

<!-- HERO -->
<header class="hero" id="overview">
  <div class="hero-overlay"></div>

  <div class="hero-inner">
    <!-- LEFT COLUMN -->
    <div class="hero-left">
      <span class="hero-label">AI World Tour 2026 · Charlotte</span>

      <h1>
        <span class="line thin">Agentic AI in Procurement.</span>
        <span class="line accent">From Insights to Action.</span>
      </h1>

      <div class="hero-feature">
        <div class="hero-feature-eyebrow">Featuring · The New Benchmark</div>
        <div class="hero-feature-title">The Agentic AI in Procurement Adoption Index 2026</div>
        <div class="hero-feature-desc">200+ procurement organizations benchmarked. The reference point for where Agentic AI in procurement actually stands today — and the lens through which every conversation in the room will unfold.</div>
        <div class="hero-feature-attribution">Joint research by <strong>The Hackett Group &amp; Zycus</strong></div>
      </div>

      <div class="hero-benefits">
        <div class="hero-benefit">
          <div class="hero-benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          </div>
          <div class="hero-benefit-text">Get the Report</div>
        </div>
        <div class="hero-benefit">
          <div class="hero-benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
          </div>
          <div class="hero-benefit-text">Real-Time Diagnostic</div>
        </div>
        <div class="hero-benefit">
          <div class="hero-benefit-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="3 6 9 3 15 6 21 3 21 18 15 21 9 18 3 21 3 6"/><line x1="9" y1="3" x2="9" y2="18"/><line x1="15" y1="6" x2="15" y2="21"/></svg>
          </div>
          <div class="hero-benefit-text">Personalised Roadmap</div>
        </div>
      </div>
      <div class="hero-cta">
        <input type="email" placeholder="Enter work email to register" id="heroEmail">
        <button onclick="scrollToReg()">
          Register Now
          <svg width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M8 3l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
      </div>
      <div class="hero-cta-note">Seats are limited — RSVP required</div>
    </div>

    <!-- RIGHT COLUMN — GLASS CARD -->
    <div class="hero-right">
      <div class="hero-card">
        <div class="hero-card-header">
          <span class="hero-card-eyebrow">Event Details</span>
          <span class="hero-card-status">By invitation</span>
        </div>

        <div class="hero-card-meta">
          <div class="meta-item">
            <div class="meta-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            </div>
            <div class="meta-text">
              <div class="primary">19 May 2026</div>
              <div class="secondary">4:00 – 7:00 PM EDT</div>
            </div>
          </div>
          <div class="meta-item">
            <div class="meta-icon">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
            </div>
            <div class="meta-text">
              <div class="primary">The Ritz-Carlton, Charlotte<a class="venue-map-link" href="#venue-map" aria-label="View on map"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></a></div>
              <div class="secondary">Charlotte, NC</div>
            </div>
          </div>
        </div>

        <div class="hero-card-speakers-label">Speakers</div>
        <div class="speaker-mini-row">
          <div class="speaker-mini">
            <div class="speaker-mini-avatar">
              <img src="https://www.zycus.com/wp-content/uploads/2024/10/arthur-1.webp" alt="Arthur Raguette" loading="lazy">
            </div>
            <div class="speaker-mini-name">Arthur Raguette</div>
            <div class="speaker-mini-role">Chief Evangelist, Procurement AI, Zycus</div>
          </div>
          <div class="speaker-mini">
            <div class="speaker-mini-avatar">
              <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053513/Alex.jpg" alt="Alexa Bradley" loading="lazy">
            </div>
            <div class="speaker-mini-name">Alexa Bradley</div>
            <div class="speaker-mini-role">VP Sales, Zycus</div>
          </div>
          <div class="speaker-mini">
            <div class="speaker-mini-avatar">
              <img src="https://www.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" loading="lazy">
            </div>
            <div class="speaker-mini-name">Ronit Wadhwa</div>
            <div class="speaker-mini-role">Senior Solution Architect, Zycus</div>
          </div>
        </div>

        <div class="hero-perks">
          <div class="hero-perks-label">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
            A Great Evening — On Us
          </div>
          <div class="hero-perks-pills">
            <span class="hero-perk-pill">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 16H9m10 0h3v-3.15a1 1 0 0 0-.84-.99L16 11l-2.7-3.6a1 1 0 0 0-.8-.4H5.24a2 2 0 0 0-1.8 1.1l-.8 1.63A6 6 0 0 0 2 12.42V16h2"/><circle cx="6.5" cy="16.5" r="2.5"/><circle cx="16.5" cy="16.5" r="2.5"/></svg>
              Uber Vouchers
            </span>
            <span class="hero-perk-pill">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>
              Cocktails &amp; Bites
            </span>
            <span class="hero-perk-pill">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
              Hackett Report
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>

<!-- BRIEFING -->
<section class="band briefing-band" id="briefing">
  <div class="wrap">
    <div class="section-head fade-up">
      <span class="eyebrow eyebrow-mark">The Charlotte Briefing</span>
      <h2>An Executive Briefing.<br><span class="light">Not a Conference.</span></h2>
      <p class="lede">
        A curated, invite-only evening for senior procurement leaders — anchored by
        the new Hackett Group Agentic AI in Procurement Adoption Index 2026, the only
        primary research benchmarking how procurement organizations are navigating
        the shift to autonomous AI workflows.
      </p>
    </div>

    <div class="briefing-grid">
      <div class="briefing-card fade-up">
        <span class="briefing-tag">Anchored in Research</span>
        <h3>The Hackett Index, Interpreted Live</h3>
        <p>
          The new Hackett Group Agentic AI Adoption Index 2026 — 200+ procurement
          organizations benchmarked. The Hackett Group walks the room through what
          the data actually means for organizations like yours.
        </p>
        <div class="briefing-stat">
          <div class="briefing-stat-num">200+</div>
          <div class="briefing-stat-label">organizations<br>benchmarked</div>
        </div>
      </div>

      <div class="briefing-card fade-up">
        <span class="briefing-tag">Invite-Only</span>
        <h3>A Closed Room of Peers</h3>
        <p>
          Not a webinar. Not a conference. A curated session with CPOs, VPs, and
          senior procurement leaders who run real organizations at scale —
          engineered for candid peer dialogue.
        </p>
        <div class="briefing-stat">
          <div class="briefing-stat-num">30</div>
          <div class="briefing-stat-label">senior procurement<br>leaders only</div>
        </div>
      </div>

      <div class="briefing-card fade-up">
        <span class="briefing-tag">Actionable</span>
        <h3>Walk Out With Your Benchmark</h3>
        <p>
          Know exactly where your organization sits on the Agentic AI maturity
          curve. Leave with a physical copy of the Hackett Index 2026 and a clear
          read on what to do next.
        </p>
        <div class="briefing-stat">
          <div class="briefing-stat-num">86%</div>
          <div class="briefing-stat-label">of CPOs ready for<br>autonomous AI agents</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STATS -->
<section class="band stats-band" id="research">
  <div class="wrap">
    <div class="section-head fade-up">
      <span class="eyebrow eyebrow-mark">The Research</span>
      <h2>Agentic AI is already<br>rewriting <span class="light">procurement.</span></h2>
      <p class="lede">
        The gap between leaders and laggards is wider than anyone expected — and
        growing fast. The numbers below are the foundation of the Charlotte
        conversation.
      </p>
    </div>

    <div class="stats-attribution fade-up">
      Source · The Hackett Group Agentic AI in Procurement Adoption Index 2026 · 200+ organizations
    </div>

    <div class="stats-grid fade-up">
      <div class="stat-cell">
        <div class="stat-num">86%</div>
        <div class="stat-headline">Ready to Let AI Negotiate</div>
        <div class="stat-sub">CPOs open to autonomous tail-spend agents</div>
      </div>
      <div class="stat-cell">
        <div class="stat-num">&lt;50%</div>
        <div class="stat-headline">Confident in Governance</div>
        <div class="stat-sub">CPOs who can monitor &amp; control autonomous workflows</div>
      </div>
      <div class="stat-cell">
        <div class="stat-num">3%</div>
        <div class="stat-headline">Managing Tail Spend Today</div>
        <div class="stat-sub">The intent-action gap is enormous</div>
      </div>
      <div class="stat-cell">
        <div class="stat-num">12%</div>
        <div class="stat-headline">Budget Shift Incoming</div>
        <div class="stat-sub">Of tech spend moving to Agentic AI in 3 years</div>
      </div>
    </div>

    <p class="stats-takeaway fade-up">
      Every attendee receives the <strong>full Hackett Index report</strong> as a
      take-home — your reference point long after the evening ends.
    </p>
  </div>
</section>

<!-- PERKS STRIP -->
<section class="perks-band">
  <div class="wrap">
    <div class="perks-inner fade-up">
      <div class="perks-headline">
        <span class="eyebrow eyebrow-mark">The Evening</span>
        <h3>A great evening,<br><span class="light">on us.</span></h3>
      </div>
      <div class="perks-list">
        <div class="perk-item">
          <span class="perk-label">Transit</span>
          <span class="perk-name">Uber Vouchers</span>
        </div>
        <div class="perk-item">
          <span class="perk-label">Dining</span>
          <span class="perk-name">Cocktails &amp; Hors d'oeuvres</span>
        </div>
        <div class="perk-item">
          <span class="perk-label">Take-Home</span>
          <span class="perk-name">Hackett Index 2026</span>
        </div>
        <div class="perk-item">
          <span class="perk-label">Experience</span>
          <span class="perk-name">Curated Peer Roundtable</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- AGENDA -->
<section class="band agenda-band" id="agenda">
  <div class="wrap">
    <div class="section-head fade-up">
      <span class="eyebrow eyebrow-mark">The Evening</span>
      <h2>Where research<br><span class="light">comes to life.</span></h2>
      <p class="lede">
        The data is the foundation. The evening is where it becomes a conversation
        with peers who run procurement at scale.
      </p>
    </div>

    <div class="agenda-loc-wrap fade-up">
      <div class="agenda-loc">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        19 May 2026 · The Ritz-Carlton, Charlotte, NC<a class="venue-map-link" href="#venue-map" aria-label="View on map"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></a>
      </div>
    </div>

    <div class="agenda-list">
      <div class="agenda-row fade-up">
        <div class="agenda-time">4:00 PM</div>
        <div class="agenda-content">
          <h4>Arrivals &amp; Networking</h4>
          <p>Welcome drinks, coffee, and peer connections before the briefing begins.</p>
        </div>
      </div>

      <div class="agenda-row fade-up">
        <div class="agenda-time">4:15 PM</div>
        <div class="agenda-content">
          <h4>Welcome &amp; Setting the Stage</h4>
          <p>Why the Hackett Index changes the conversation on Agentic AI in procurement — and what to listen for tonight.</p>
          <span class="agenda-speaker-line"><strong><a class="speaker-link" href="https://www.linkedin.com/in/arthur-raguette/" target="_blank" rel="noopener">Arthur Raguette</a></strong> <span class="role">· Vice President, Zycus</span></span>
        </div>
      </div>

      <div class="agenda-row fade-up">
        <div class="agenda-time">4:30 PM</div>
        <div class="agenda-content">
          <h4>Keynote — The Hackett Index<span class="agenda-tag">Anchor Session</span></h4>
          <p>What the new benchmark tells us about where procurement actually stands on Agentic AI — and the gap between leaders and laggards.</p>
          <span class="agenda-speaker-line"><strong><a class="speaker-link" href="https://www.linkedin.com/in/arthur-raguette/" target="_blank" rel="noopener">Arthur Raguette</a></strong> &amp; <strong><a class="speaker-link" href="https://www.linkedin.com/in/alexabradley/" target="_blank" rel="noopener">Alexa Bradley</a></strong> <span class="role">· Zycus</span></span>
        </div>
      </div>

      <div class="agenda-row fade-up">
        <div class="agenda-time">5:15 PM</div>
        <div class="agenda-content">
          <h4>Live Zycus Demo</h4>
          <p>Merlin Intake · Autonomous Negotiation Agents · Real use cases, no slides.</p>
          <span class="agenda-speaker-line"><strong>Ronit Wadhwa</strong> <span class="role">· Senior Solution Architect, Zycus</span></span>
        </div>
      </div>

      <div class="agenda-row fade-up">
        <div class="agenda-time">5:45 PM</div>
        <div class="agenda-content">
          <h4>Interactive Roundtable</h4>
          <p>Closed-room peer discussion on governance, use case prioritization, and the path from S2P to Intake-to-Outcome.</p>
          <span class="agenda-speaker-line"><strong>All Attendees</strong> <span class="role">· Moderated</span></span>
        </div>
      </div>

      <div class="agenda-row fade-up">
        <div class="agenda-time">6:30 PM</div>
        <div class="agenda-content">
          <h4>Cocktails &amp; Networking</h4>
          <p>Handcrafted cocktails, hors d'oeuvres, and peer connections to close the evening.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- BEFORE YOU ARRIVE -->
<section class="band bya-band" id="refer">
  <div class="wrap">
    <div class="section-head fade-up">
      <span class="eyebrow eyebrow-mark">Before You Arrive</span>
      <h2>Walk in <span class="light">already prepared.</span></h2>
      <p class="lede">
        Two ways to make the evening count more — for yourself, and for the
        peers you'd want alongside you.
      </p>
    </div>

    <div class="bya-grid">
      <div class="bya-card fade-up">
        <div class="bya-card-eyebrow">Self-Assessment</div>
        <h3>Where does your organization <span class="light">actually stand?</span></h3>
        <div class="bya-card-meta">5 min · Free · Hackett Index Framework</div>
        <p>
          Take our Agentic AI Readiness Assessment — built on the Hackett Index
          framework — and walk into the room already knowing your score.
        </p>
        <a href="https://www.zycus.com/resources/tool/agentic-ai-procurement-readiness-assessment"
           class="btn btn-teal" target="_blank" rel="noopener">
          Take the Assessment
          <svg class="btn-arrow" width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M8 3l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>

      <div class="bya-card fade-up">
        <div class="bya-card-eyebrow">Refer a Colleague</div>
        <h3>Know someone who'd <span class="light">get value from this?</span></h3>
        <div class="bya-card-meta">Limited Seats · By Invitation</div>
        <p>
          The conversations in the room are only as good as the people in it.
          If there's a procurement peer you'd want alongside you, send them an invite.
        </p>
        <a href="#register" class="btn btn-teal-outline">
          Refer a Colleague
          <svg class="btn-arrow" width="14" height="14" viewBox="0 0 16 16" fill="none"><path d="M3 8h10M8 3l5 5-5 5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FULL REGISTRATION — GRAVITY FORM 420 -->
<section class="band full-reg-band" id="register">
  <div class="wrap">
    <div class="section-head fade-up">
      <span class="eyebrow eyebrow-mark">Register</span>
      <h2>Reserve your seat<br><span class="light">for Charlotte.</span></h2>
      <p class="lede">
        A limited-seat evening with procurement leaders.
        Complete the form to confirm your place.
      </p>
    </div>

    <div class="reg-summary fade-up">
      <div class="meta-item">
        <div class="meta-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
        </div>
        <div class="meta-text">
          <div class="primary">19 May 2026 · 4:00 – 7:00 PM EDT</div>
          <div class="secondary" style="color: rgba(255,255,255,0.55);">Tuesday evening</div>
        </div>
      </div>
      <div class="meta-item">
        <div class="meta-icon">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
        </div>
        <div class="meta-text">
          <div class="primary">The Ritz-Carlton, Charlotte<a class="venue-map-link" href="#venue-map" aria-label="View on map"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg></a></div>
          <div class="secondary" style="color: rgba(255,255,255,0.55);">Charlotte, NC</div>
        </div>
      </div>
    </div>

    <div class="full-form fade-up">
      <h3>Complete your registration</h3>
      <p class="full-form-sub">All fields required unless marked optional.</p>

      <?php echo do_shortcode('[gravityform id="420" title="false" description="false" ajax="true"]'); ?>

      <p class="fineprint">By registering you agree to receive event communications from Zycus. You can unsubscribe at any time.</p>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="wrap footer-inner">
    <a href="#" class="logo" aria-label="Zycus"><img class="logo-img footer-logo" src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus"></a>
    <div class="footer-links">
      <a href="https://www.zycus.com/privacy-policy" target="_blank" rel="noopener">Privacy</a>
      <a href="https://www.zycus.com/terms-of-use" target="_blank" rel="noopener">Terms</a>
      <a href="https://www.zycus.com" target="_blank" rel="noopener">zycus.com</a>
    </div>
    <div>© 2026 Zycus Inc.</div>
  </div>
</footer>

<script>
  // Fade up on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('in');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
  document.querySelectorAll('.fade-up').forEach(el => observer.observe(el));

  // Hero email -> scroll to register and prefill GF email field
  function scrollToReg() {
    const email = document.getElementById('heroEmail').value;
    document.getElementById('register').scrollIntoView({ behavior: 'smooth' });
    if (email) {
      // Wait for scroll to complete, then attempt to prefill GF email field
      setTimeout(() => {
        const gfForm = document.querySelector('#register .gform_wrapper form');
        if (gfForm) {
          // Look for the first email input inside GF
          const emailInput = gfForm.querySelector('input[type="email"]');
          if (emailInput) {
            emailInput.value = email;
            emailInput.dispatchEvent(new Event('input', { bubbles: true }));
            emailInput.dispatchEvent(new Event('change', { bubbles: true }));
          }
        }
      }, 700);
    }
  }
</script>

<?php wp_footer(); ?>
</body>
</html>
