<?php
/*
Template Name: The Hidden Profit
Description: Custom page template for The Hidden Profit
*/
get_header();
gravity_form_enqueue_scripts(354, true);
?>

<html lang="en"><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
  
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com/">
  <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin="">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./Zycus Webinar _ The Hidden Profit Leak in Industrial Manufacturing Procurement_files/all.min.css">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --z-blue:       #0035af;
      --z-blue-dark:  #001a5e;
      --z-teal:       #00F3FF;
      --z-amber:      #FFBF3F;
      --z-white:      #FFFFFF;
      --z-bg:         #ffffff;
      --z-bg-alt:     #f4f7fd;
      --z-bg-card:    #ffffff;
      --z-text:       #0d1a35;
      --z-text-mid:   #2d2d2d;
      --z-text-muted: #2d2d2d;
      --z-border:     #dce6f7;
      --z-border-b:   rgba(0,53,175,0.18);
      --z-body-d:     rgba(255,255,255,0.80);
      --z-muted-d:    rgba(255,255,255,0.50);
      --z-border-d:   rgba(255,255,255,0.10);
      --f:            'Inter', sans-serif;
      --sec:          96px;
      --sec-tight:    64px;
      --z-grad:       linear-gradient(135deg, #0035af 0%, #0062cc 50%, #00F3FF 100%);
      --z-gradh:      linear-gradient(90deg,  #0035af 0%, #0055cc 55%, #00F3FF 100%);

      /* Structural */
      --radius-sm: 8px;
      --radius-md: 14px;
      --radius-lg: 20px;
      --shadow-sm: 0 2px 12px rgba(0,26,94,0.08);
      --shadow-md: 0 8px 32px rgba(0,26,94,0.14);
      --shadow-lg: 0 20px 60px rgba(0,26,94,0.18);

      /* Teal glow utility */
      --teal-glow:   rgba(0,243,255,0.10);
      --teal-border: rgba(0,243,255,0.25);
    }

    html { scroll-behavior: smooth; }

    body {
      font-family: 'Inter', sans-serif;
      background: var(--z-bg);
      color: var(--z-text-mid);
      line-height: 1.6;
      -webkit-font-smoothing: antialiased;
    }

    /* ── NAV ── */
    .topbar {
      position: sticky;
      top: 0;
      z-index: 100;
      background: url(https://media.zycus.com/wp-content/uploads/2026/03/30125631/i20them-hq-scaled.webp);
      border-bottom: 1px solid rgba(0,243,255,0.15);
      padding: 0 220px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 70px;
    }
    .topbar-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .logo-mark {
      width: 36px;
      height: 36px;
      background: linear-gradient(135deg, var(--z-teal) 0%, #008f80 100%);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: 800;
      font-size: 18px;
      color: var(--z-blue-dark);
      letter-spacing: -1px;
    }
    .logo-text {
      font-size: 20px;
      font-weight: 700;
      color: var(--z-white);
      letter-spacing: -0.3px;
    }
    .elementor-kit-24369 h2 {
    text-transform: initial;
}
    .topbar-cta {
      display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: var(--f) !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    border-radius: 50px !important;
    padding: 17px 25px !important;
    color: #ffffff !important;
    cursor: pointer;
    text-decoration: none;
    border-style: solid !important;
    border-width: 2px !important;
    transition: background-color 0.2s, color 0.2s, border-color 0.2s;
    letter-spacing: 0.01em;
    }
    .topbar-cta:hover {
     background-color: #fff !important;
    color: #0035af !important;
    border-color: #fff !important;
    }

    /* ── HERO ── */
    .hero {
      background: var(--z-grad);
      position: relative;
      overflow: hidden;
       padding: 110px 48px;
    background-color: var(--navy);
    background-image: url(https://media.zycus.com/wp-content/uploads/2026/03/30125631/i20them-hq-scaled.webp);
    background-size: cover;
    background-position: left top;
    background-repeat: no-repeat;
    position: relative;
    }
    
    body:not(.rtl) .elementor-174880 .elementor-element.elementor-element-cda9178 {
    left: 0px;
    display: none;
}
    .hero::before {
      content: '';
      position: absolute;
      top: -200px;
      right: -200px;
      width: 700px;
      height: 700px;
      background: radial-gradient(circle, rgba(0,243,255,0.18) 0%, transparent 65%);
      pointer-events: none;
    }
    .hero::after {
      content: '';
      position: absolute;
      bottom: -150px;
      left: -100px;
      width: 500px;
      height: 500px;
      background: radial-gradient(circle, rgba(0,243,255,0.12) 0%, transparent 65%);
      pointer-events: none;
    }
    .hero-inner {
      max-width: 1250px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: 1fr 400px;
      gap: 60px;
      align-items: center;
      position: relative;
      z-index: 1;
    }
    .hero-eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: rgba(0,243,255,0.12);
      border: 1px solid rgba(0,243,255,0.3);
      border-radius: 100px;
      padding: 6px 16px;
      font-size: 12px;
      font-weight: 700;
      color: var(--z-teal);
      letter-spacing: 1.5px;
      text-transform: uppercase;
      margin-bottom: 24px;
    }
    .hero-eyebrow .dot { width: 6px; height: 6px; background: var(--z-teal); border-radius: 50%; }
    .hero-headline {
      font-size: 47px;
      font-weight: 800;
      color: var(--z-white);
      line-height: 1.12;
      letter-spacing: 0px;
      padding-bottom: 18px;
    }
    .hero-headline span { color: var(--z-teal); }
    .hero-subheadline {
      font-size: 19px;
      font-weight: 500;
      color: var(--z-body-d);
      padding-bottom: 28px;
      line-height: 1.55;
      max-width: 600px;
    }
    .hero-meta {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      padding-bottom: 36px;
    }
    .hero-meta-item {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 14px;
      color: var(--z-body-d);
      font-weight: 500;
    }
    .hero-meta-item i { color: var(--z-teal); font-size: 15px; }
    .hero-meta-highlight {
      background: rgba(0,243,255,0.15);
      border: 1px solid rgba(0,243,255,0.35);
      border-radius: 6px;
      padding: 6px 14px;
      font-size: 15px;
      font-weight: 700;
      color: #ffffff !important;
    }
    .hero-meta-highlight i { color: var(--z-teal); }
    .hero-ctas { display: flex; align-items: center; gap: 18px; flex-wrap: wrap; }
    .btn-primary {
        display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: var(--f) !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    border-radius: 50px !important;
    padding: 17px 25px !important;
    cursor: pointer;
    color: #ffffff !important;
    text-decoration: none;
    border-style: solid !important;
    border-width: 2px !important;
    transition: background-color 0.2s, color 0.2s, border-color 0.2s;
    letter-spacing: 0.01em;
    }
    .btn-primary:hover {
      background-color: #fff !important;
    color: #0035af !important;
    border-color: #fff !important;
    }
    .gfield_checkbox label {
      color: #ffffff;
    }
    /* Hero registration card */
   .hero-card {
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(0,243,255,0.25);
  border-radius: var(--radius-lg);
  padding: 36px 32px;
  backdrop-filter: blur(12px);
  scroll-margin-top: 80px;
   }
    .hero-card-title {
      font-size: 18px;
      font-weight: 800;
      color: var(--z-white);
      padding-bottom: 6px;
      margin-top: 30px;
    }
    .hero-card-subtitle {
      font-size: 13px;
      color: var(--z-muted-d);
      padding-bottom: 26px;
    }

    /* ── Gravity Form overrides inside hero card ── */
    .hero-card .gform_wrapper {
      margin: 0 !important;
    }
    .hero-card .gform_body .gfield {
      padding-bottom: 14px !important;
      padding: 0 !important;
    }
    .hero-card .gform_body .gfield label.gfield_label {
      display: none !important;
    }
    .hero-card .gform_body input[type="text"],
    .hero-card .gform_body input[type="email"],
    .hero-card .gform_body input[type="tel"],
    .hero-card .gform_body select {
      width: 100% !important;
      background: rgba(255,255,255,0.06) !important;
      border: 1px solid rgba(255,255,255,0.12) !important;
      border-radius: 8px !important;
      padding: 12px 16px !important;
      font-size: 14px !important;
      color: var(--z-white) !important;
      font-family: 'Inter', sans-serif !important;
      outline: none !important;
      transition: border-color 0.2s !important;
      appearance: none !important;
      box-shadow: none !important;
    }
    .hero-card .gform_body input[type="text"]::placeholder,
    .hero-card .gform_body input[type="email"]::placeholder,
    .hero-card .gform_body input[type="tel"]::placeholder {
      color: rgba(255,255,255,0.35) !important;
    }
    .hero-card .gform_body input[type="text"]:focus,
    .hero-card .gform_body input[type="email"]:focus,
    .hero-card .gform_body input[type="tel"]:focus,
    .hero-card .gform_body select:focus {
      border-color: var(--z-teal) !important;
    }
    .hero-card .gform_body select {
      color: rgba(255,255,255,0.5) !important;
    }
    .hero-card .gform_body select option {
      background: var(--z-blue-dark) !important;
      color: var(--z-white) !important;
    }
    /* Two-column layout for name row and job/phone row */
    .hero-card .gform_body .gfield--width-half {
      width: calc(100% - 6px) !important;
      display: inline-block !important;
      vertical-align: top !important;
    }
    .hero-card .gform_body .gfield--width-half:nth-child(odd) {
      margin-right: 12px !important;
    }
    /* Submit button */
    .hero-card .gform_footer,
    .hero-card .gform_page_footer {
      padding: 0 !important;
      margin: 0 !important;
    }
    .hero-card .gform_button,
    .hero-card input[type="submit"] {
     display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: var(--f) !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    border-radius: 50px !important;
    padding: 17px 25px !important;
    cursor: pointer;
    color: #ffffff !important;
    text-decoration: none;
    border-style: solid !important;
    border: 2px solid white !important;
    transition: background-color 0.2s, color 0.2s, border-color 0.2s;
    letter-spacing: 0.01em;
    }
    .hero-card .gform_button:hover,
    .hero-card input[type="submit"]:hover {
          background-color: #fff !important;
    color: #0035af !important;
    border-color: #fff !important;
    }
    /* Validation errors */
    .hero-card .gfield_error input,
    .hero-card .gfield_error select {
      border-color: #ff6b6b !important;
    }
    .hero-card .validation_message {
      color: #ff9999 !important;
      font-size: 11px !important;
      margin-top: 4px !important;
    }
    .hero-card .gform_confirmation_message {
      color: var(--z-teal) !important;
      font-size: 15px !important;
      font-weight: 600 !important;
      text-align: center !important;
      padding: 20px 0 !important;
    }

    /* ── STAT STRIP ── */
    .stat-strip {
      background: var(--z-blue-dark);
      border-top: 1px solid rgba(0,243,255,0.1);
      border-bottom: 1px solid rgba(0,243,255,0.1);
      padding: 36px 40px;
    }
    .stat-strip-inner {
      max-width: 1160px;
      margin: 0 auto;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 32px;
    }
    .stat-item {
      text-align: center;
      position: relative;
    }
    .stat-item:not(:last-child)::after {
      content: '';
      position: absolute;
      right: 0;
      top: 10%;
      height: 80%;
      width: 1px;
      background: rgba(0,243,255,0.15);
    }
    .stat-number {
      font-size: 36px;
      font-weight: 700;
      color: var(--z-teal);
      letter-spacing: 0px;
      line-height: 1;
      padding-bottom: 6px;
    }
    .stat-label {
      font-size: 14px;
      color: rgb(255 255 255 / 67%);
      line-height: 1.4;
      font-weight: 500;
    }

    /* ── SECTION GENERIC ── */
    section { padding: 70px 40px; }
    .section-inner { max-width: 1160px; margin: 0 auto; }
    .section-label {
      font-size: 12px;
      font-weight: 700;
      color: #0035af;
      letter-spacing: 2px;
      text-transform: uppercase;
      padding-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .section-label::before {
      content: '';
      display: inline-block;
      width: 24px;
      height: 2px;
      background:#3abdeb;
      border-radius: 2px;
    }
    h1, .entry-content h1 {
      text-transform: initial;
    }
    div#new_zycus_header > .elementor-element {
      display: none;
      margin: auto;
    }
    .section-title {
      font-size: 38px;
      font-weight: 800;
      color: var(--z-text);
      letter-spacing: -1px;
      line-height: 1.18;
      padding-bottom: 16px;
      text-transform: initial;
    }
    .section-title span { color: var(--z-blue); }
    .section-lead {
      font-size: 17px;
      color: var(--z-text-muted);
      line-height: 1.65;
      max-width: 680px;
      padding-bottom: 20px;
    }
.new_zyucs_designs .ekit-template-content-footer .elementor > .elementor-element {
 
    display: none;
}
    /* ── WHY NOW ── */
    .why-now { background: var(--z-bg-alt); }
    .why-now-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
      margin-top: 48px;
    }
    .why-card {
      background: var(--z-bg-card);
      border: 1px solid var(--z-border);
      border-radius: var(--radius-md);
      padding: 32px 28px;
      transition: all 0.25s;
      position: relative;
      overflow: hidden;
    }
    .why-card::before {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--z-teal), transparent);
      opacity: 0;
      transition: opacity 0.25s;
    }
    .why-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: var(--z-border-b); }
    .why-card:hover::before { opacity: 1; }
    .why-card-icon {
      width: 48px;
      height: 48px;
      background: var(--teal-glow);
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 20px;
      color: var(--z-teal);
      padding-bottom: 20px;
    }
    .why-card-title {
      font-size: 16px;
      font-weight: 700;
      color: var(--z-text);
      padding-bottom: 10px;
    }
    .why-card-text {
      font-size: 14px;
      color: var(--z-text-muted);
      line-height: 1.65;
    }

    /* ── PAIN POINTS ── */
    .pain-section { background: var(--z-bg); }
    .pain-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }
    .pain-card {
      background: linear-gradient(145deg, var(--z-bg-alt) 0%, var(--z-bg) 100%);
      border: 1px solid var(--z-border);
      border-radius: var(--radius-md);
      padding: 32px 28px;
      transition: all 0.25s;
    }
    .pain-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-sm); }
    .pain-card-number {
      font-size: 11px;
      font-weight: 800;
      color: var(--z-teal);
      letter-spacing: 2px;
      text-transform: uppercase;
      padding-bottom: 14px;
    }
    .pain-card-headline {
      font-size: 16px;
      font-weight: 700;
      color: var(--z-text);
      padding-bottom: 10px;
      line-height: 1.4;
    }
    .pain-card-body {
      font-size: 14px;
      color: var(--z-text-muted);
      line-height: 1.65;
    }
    .pain-card-last {
      grid-column: 1 / -1;
      display: flex;
      align-items: center;
      gap: 32px;
      background: linear-gradient(135deg, var(--z-blue-dark) 0%, var(--z-blue-dark) 100%);
      color: var(--z-white);
      padding: 32px 36px;
    }
    .pain-card-last .pain-card-headline { color: var(--z-white); }
    .pain-card-last .pain-card-body { color: var(--z-muted-d); }
    .pain-card-last .pain-icon-big {
      font-size: 48px;
      color: var(--z-teal);
      flex-shrink: 0;
    }

    /* ── SPEAKER STRIP ── */
    .speakers-strip {
      background: var(--z-bg-alt);
      border-bottom: 1px solid var(--z-border);
      padding: 28px 40px !important;
    }
    .speakers-strip-inner {
      display: flex;
      align-items: center;
      gap: 32px;
      flex-wrap: wrap;
    }
    .speakers-strip-label {
      font-size: 11px;
      font-weight: 800;
      text-transform: uppercase;
      letter-spacing: 0.1em;
      color: var(--z-text-muted);
      white-space: nowrap;
      padding-right: 24px;
      border-right: 1px solid var(--z-border);
    }
    .speakers-strip-grid {
      display: flex;
      gap: 32px;
      flex-wrap: wrap;
    }
    .speaker-strip-card {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .speaker-strip-photo {
      width: 52px;
      height: 52px;
      border-radius: 50%;
      background: linear-gradient(135deg, #c8d8f0 0%, #a0b8d8 100%);
      border: 2px solid var(--z-teal);
      flex-shrink: 0;
      object-fit: cover;
      display: block;
    }
    .speaker-strip-name {
      font-size: 14px;
      font-weight: 700;
      color: var(--z-text);
      line-height: 1.3;
    }
    .speaker-strip-title {
      font-size: 12px;
      color: var(--z-text-muted);
      line-height: 1.3;
    }
    .speaker-strip-company {
      font-size: 11px;
      font-weight: 700;
      color: var(--z-blue);
      margin-top: 2px;
    }
    .speaker-strip-blurb {
      font-size: 12px;
      color: var(--z-text-muted);
      line-height: 1.5;
      margin-top: 6px;
      max-width: 260px;
    }

    /* ── WHAT YOU'LL SEE ── */
    .learn-section { background: #ffffff; }
    .learn-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 40px;
      align-items: start;
    }
    .learn-list-title {
      font-size: 22px;
      font-weight: 800;
      color: var(--z-text);
      padding-bottom: 28px;
      letter-spacing: -0.3px;
    }
    .learn-item {
      display: flex;
      gap: 16px;
      padding-bottom: 22px;
      align-items: flex-start;
    }
    .learn-check {
      flex-shrink: 0;
      width: 24px;
      height: 24px;
      background: #ffffff;
      border: 1px solid #3abdeb;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color:#3abdeb;
      margin-top: 1px;
    }
    .learn-text {
      font-size: 15px;
      color: var(--z-text-mid);
      line-height: 1.6;
    }
    .learn-text strong { color: var(--z-text); font-weight: 700; }

    /* Product feature cards */
    .feature-card {
      background: var(--z-bg-card);
      border: 1px solid var(--z-border);
      border-radius: var(--radius-md);
      padding: 32px 28px;
      margin-bottom: 24px;
      position: relative;
      overflow: hidden;
      transition: all 0.25s;
    }
    ol, ul {
    margin: 0 0 1.5em 1em;
}
    .feature-card:hover { box-shadow: var(--shadow-md); border-color: var(--z-border-b); }
    .feature-card-accent {
      position: absolute;
      top: 0;
      left: 0;
      bottom: 0;
      width: 4px;
      background: var(--z-teal);
      border-radius: 2px 0 0 2px;
    }
    .feature-card-tag {
      display: inline-block;
      background: var(--teal-glow);
      border: 1px solid rgba(0,243,255,0.3);
      color: var(--z-blue);
      font-size: 11px;
      font-weight: 700;
      padding: 4px 10px;
      border-radius: 4px;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      margin-bottom: 12px;
    }
    .feature-card-title {
      font-size: 18px;
      font-weight: 800;
      color: var(--z-text);
      padding-bottom: 10px;
    }
    .feature-card-body {
      font-size: 14px;
      color: var(--z-text-muted);
      line-height: 1.65;
      padding-bottom: 16px;
    }
    .feature-bullets { list-style: none; }
    .feature-bullets li {
      font-size: 13px;
      color: var(--z-text-mid);
      padding: 5px 0;
      display: flex;
      align-items: flex-start;
      gap: 8px;
    }
    .feature-bullets li::before {
      content: '→';
      color: #00a4e4;
      font-weight: 700;
      flex-shrink: 0;
      margin-top: 1px;
    }

    /* ── AGENDA ── */
    .agenda-section { background: var(--z-bg); }
    .agenda-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 16px;
    }
    .agenda-item {
      display: flex;
      gap: 20px;
      background: var(--z-bg-alt);
      border: 1px solid var(--z-border);
      border-radius: var(--radius-sm);
      padding: 22px 24px;
      align-items: flex-start;
      transition: all 0.2s;
    }
    .agenda-item:hover { border-color: var(--z-border-b); background: var(--z-bg); }
    .agenda-time {
      flex-shrink: 0;
      background: var(--teal-glow);
      border: 1px solid rgba(0,243,255,0.3);
      border-radius: 6px;
      padding: 6px 12px;
      font-size: 12px;
      font-weight: 800;
      color: var(--z-blue);
      white-space: nowrap;
    }
    .agenda-content-title {
      font-size: 14px;
      font-weight: 700;
      color: var(--z-text);
      padding-bottom: 4px;
    }
    .agenda-content-body {
      font-size: 13px;
      color: var(--z-text-muted);
      line-height: 1.5;
    }
    .agenda-highlight {
      background: linear-gradient(135deg, var(--z-blue-dark) 0%, var(--z-blue-dark) 100%);
      border-color: rgba(0,243,255,0.2);
    }
    .agenda-highlight .agenda-content-title { color: var(--z-white); }
    .agenda-highlight .agenda-content-body { color: var(--z-muted-d); }

    /* ── SPEAKERS ── */
    .speakers-section { background: var(--z-bg-alt); }
    .speakers-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 32px;
      max-width: 800px;
    }
    .speaker-card {
      background: var(--z-bg-card);
      border: 1px solid var(--z-border);
      border-radius: var(--radius-md);
      padding: 32px 28px;
      display: flex;
      gap: 22px;
      align-items: flex-start;
      transition: all 0.25s;
    }
    .speaker-card:hover { box-shadow: var(--shadow-md); border-color: var(--z-border-b); transform: translateY(-2px); }
    .speaker-avatar {
      flex-shrink: 0;
      width: 64px;
      height: 64px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--z-blue-dark) 0%, var(--z-blue) 100%);
      border: 2.5px solid var(--z-teal);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 22px;
      font-weight: 800;
      color: var(--z-teal);
    }
    .speaker-info {}
    .speaker-name {
      font-size: 17px;
      font-weight: 800;
      color: var(--z-text);
      padding-bottom: 4px;
    }
    .speaker-title {
      font-size: 13px;
      color: var(--z-blue);
      font-weight: 600;
      padding-bottom: 10px;
    }
    .speaker-bio {
      font-size: 13px;
      color: var(--z-text-muted);
      line-height: 1.6;
    }

    /* ── WHO SHOULD ATTEND ── */
    .audience-section { background:#f4f7fd; }
    .audience-chips {
      display: flex;
      flex-wrap: wrap;
      gap: 14px;
      margin-top: 36px;
    }
    .audience-chip {
      display: flex;
      align-items: center;
      gap: 10px;
      background:#ffffff;
      border: 1px solid var(--z-border);
      border-radius: 100px;
      padding: 12px 22px;
      font-size: 14px;
      font-weight: 600;
      color: var(--z-text);
      transition: all 0.2s;
    }
    .audience-chip:hover {    border-color: #2575fc;
    background: #edf1f9;
    color: var(--z-text); }
    .audience-chip i { color: var(--z-blue); font-size: 16px; }

    /* ── BOTTOM CTA ── */
    .cta-section {
      background: var(--z-grad);
      position: relative;
      overflow: hidden;
      padding: 100px 40px;
      text-align: center;
    }
    .cta-section::before {
      content: '';
      position: absolute;
      top: -200px;
      left: 50%;
      transform: translateX(-50%);
      width: 800px;
      height: 600px;
      background: radial-gradient(ellipse at center, rgba(0,243,255,0.08) 0%, transparent 65%);
    }
    .cta-inner { max-width: 680px; margin: 0 auto; position: relative; z-index: 1; }
    .cta-headline {
      font-size: 42px;
      font-weight: 800;
      color: var(--z-white);
      letter-spacing: -1.2px;
      line-height: 1.15;
      padding-bottom: 20px;
    }
    .cta-headline span { color: var(--z-teal); }
    .cta-sub {
      font-size: 17px;
      color: var(--z-body-d);
      padding-bottom: 44px;
      line-height: 1.6;
    }
    .cta-buttons { display: flex; justify-content: center; align-items: center; gap: 20px; flex-wrap: wrap; }
    .cta-detail {
      margin-top: 28px;
      font-size: 13px;
      color: rgb(255 255 255 / 80%);
    }
    .cta-detail span { color: var(--z-teal); font-weight: 600; }

    /* ── FOOTER ── */
    .footer {
      background: #000d2e;
      padding: 40px;
      border-top: 1px solid rgba(0,243,255,0.08);
    }
    .footer-inner {
      max-width: 1160px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 20px;
    }
    .footer-brand {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .footer-tagline {
      font-size: 13px;
      color: var(--z-muted-d);
    }
    .footer-links {
      display: flex;
      gap: 24px;
      flex-wrap: wrap;
    }
    .footer-links a {
      font-size: 13px;
      color: rgba(255,255,255,0.4);
      text-decoration: none;
      transition: color 0.2s;
    }
    .footer-links a:hover { color: var(--z-teal); }

    /* ── RESPONSIVE ── */
    @media (max-width: 1024px) {
      .hero-inner { grid-template-columns: 1fr; }
      .hero-card { max-width: 500px; }
      .stat-strip-inner { grid-template-columns: repeat(2, 1fr); }
      .stat-item::after { display: none; }
      .flow-steps { grid-template-columns: repeat(3, 1fr); }
      .flow-track-line { display: none; }
      .pain-card-last { flex-direction: column; }
    }
    @media (max-width: 768px) {
      .topbar { padding: 0 20px; }
      .topbar .topbar-cta { font-size: 12px; padding: 8px 16px; }
      .hero { padding: 60px 20px 60px; }
      .hero-headline { font-size: 34px; }
      .hero-subheadline { font-size: 16px; }
      section { padding: 60px 20px; }
      .section-title { font-size: 28px; }
      .why-now-grid { grid-template-columns: 1fr; }
      .pain-grid { grid-template-columns: 1fr; }
      .pain-card-last { grid-column: 1; }
      .flow-steps { grid-template-columns: 1fr 1fr; }
      .learn-grid { grid-template-columns: 1fr; }
      .agenda-grid { grid-template-columns: 1fr; }
      .speakers-grid { grid-template-columns: 1fr; }
      .cta-headline { font-size: 30px; }
      .footer-inner { flex-direction: column; align-items: flex-start; }
      .hero-card .gform_body .gfield--width-half {
        width: 100% !important;
        display: block !important;
        margin-right: 0 !important;
      }
       .stat-number
      {
              font-size: 24px;
      }
      .stat-label {
    font-size: 11px;
    }
    }
  </style>
</head>
<body>

  <!-- NAV -->
  <nav class="topbar">
    <a href="https://www.zycus.com" class="topbar-logo-link" aria-label="Zycus home"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" style="height:auto;width:140px;display:block;" /></a>
    <a href="#register" class="topbar-cta">Register Now</a>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-inner">
      <div class="hero-left">
        <div class="hero-eyebrow">
          <span class="dot"></span>
          Agentic AI in Procurement
        </div>
        <h1 class="hero-headline">
          How Industrial Manufacturers </br>Win Back Margin with<span> Agentic AI</span>
        </h1>
        <p class="hero-subheadline">
          From S2P to Intake to Outcome </br> for Mid-Market Industrial Equipment Manufacturers
        </p>
        <div class="hero-meta">
          <div class="hero-meta-item hero-meta-highlight">
            <i class="fas fa-calendar-alt"></i>
            May 7, 2026
          </div>
          <div class="hero-meta-item hero-meta-highlight">
            <i class="fas fa-clock"></i>
            11:00 AM ET
          </div>
          <div class="hero-meta-item">
            <i class="fas fa-video"></i>
            Live Webinar
          </div>
          <div class="hero-meta-item">
            <i class="fas fa-hourglass-half"></i>
            60 Minutes
          </div>
        </div>
        <div class="hero-ctas">
          <a href="#register" class="btn-primary">
            Register Now
          </a>
        </div>
      </div>

      <!-- REGISTRATION CARD — Gravity Form 354 -->
      <div class="hero-card" id="register">
        <div class="hero-card-title">Save Your Seat</div>
        <div class="hero-card-subtitle">Reserve your spot for this live session</div>
        <?php echo do_shortcode('[gravityform id="354" title="false" description="false" ajax="true"]'); ?>
      </div>
    </div>
  </section>

  <!-- SPEAKERS -->
  <section class="speakers-strip">
    <div class="section-inner speakers-strip-inner">
      <div class="speakers-strip-label">Your Presenters</div>
      <div class="speakers-strip-grid">
        <div class="speaker-strip-card">
          <img class="speaker-strip-photo" src="https://staging.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" />
          <div class="speaker-strip-info">
            <div class="speaker-strip-name">Ronit Wadhwa</div>
            <div class="speaker-strip-title">Senior Solution Architect</div>
            <div class="speaker-strip-company">Zycus</div>
            <div class="speaker-strip-blurb">Helps procurement teams translate operational complexity into scalable AI-driven workflows. Deep focus on intake management and agentic AI in industrial environments.</div>
          </div>
        </div>
        <div class="speaker-strip-card">
          <img class="speaker-strip-photo" src="https://staging.zycus.com/wp-content/uploads/2025/08/michael.webp" alt="Michael McCarthy" />
          <div class="speaker-strip-info">
            <div class="speaker-strip-name">Michael McCarthy</div>
            <div class="speaker-strip-title">VP Sales</div>
            <div class="speaker-strip-company">Zycus</div>
            <div class="speaker-strip-blurb">Partners with mid-market CPOs and CFOs to modernize sourcing and spend control. Focused on helping industrial manufacturers build the case for agentic AI in procurement.</div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- STAT STRIP -->
  <div class="stat-strip">
    <div class="stat-strip-inner">
      <div class="stat-item">
        <div class="stat-number">15–25%</div>
        <div class="stat-label">of total company spend is indirect — often unmanaged</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">12–18%</div>
        <div class="stat-label">average savings available in indirect procurement categories</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">40–60%</div>
        <div class="stat-label">of indirect purchases bypass procurement entirely</div>
      </div>
      <div class="stat-item">
        <div class="stat-number">6–9 mo.</div>
        <div class="stat-label">typical payback period for procurement transformation</div>
      </div>
    </div>
  </div>

  <!-- WHY NOW + THE PROBLEM -->
  <section class="why-now">
    <div class="section-inner">
      <div class="section-label">The Problem &amp; Why This Webinar</div>
      <h2 class="section-title">Direct Spend Is Managed.<br>
        <span>Indirect Spend Is Where Margin Disappears.</span>
      </h2>
      <p class="section-lead">
        Industrial equipment manufacturers invest heavily in managing direct materials. But MRO, facilities, services, safety, IT, and tail-spend categories remain fragmented and ungoverned — a structural problem that most S2P platforms were never built to fix.
      </p>
      <div class="why-now-grid">
        <div class="why-card">
          <div class="why-card-title">Fragmented Intake</div>
          <div class="why-card-text">Requests arrive via email, spreadsheets, and calls. Procurement enters too late to shape the outcome — then spends hours chasing approvals instead of driving value.</div>
        </div>
        <div class="why-card">
          <div class="why-card-title">No Spend Visibility Across Plants</div>
          <div class="why-card-text">Indirect spend hides in P-cards, local POs, and blanket agreements. Nobody has a clean cross-plant picture until it shows up as an invoice variance.</div>
        </div>
        <div class="why-card">
          <div class="why-card-title">Emergency Purchase Culture</div>
          <div class="why-card-text">When production stops, nobody questions the price. Emergency buys carry 40–100% premiums and can represent 15–25% of MRO spend when left unmanaged.</div>
        </div>
        <div class="why-card">
          <div class="why-card-title">Off-Contract Buying</div>
          <div class="why-card-text">When buying through approved channels is harder than going direct, teams bypass procurement. Every off-contract purchase erodes negotiated savings and leverage.</div>
        </div>
        <div class="why-card">
          <div class="why-card-title">Tail Spend Unmanaged</div>
          <div class="why-card-text">Thousands of sub-$10K purchases consume 80% of procurement's admin time, leaving no bandwidth for high-value category strategy or leverage-building.</div>
        </div>
        <div class="why-card">
          <div class="why-card-title">Weak Negotiation Leverage</div>
          <div class="why-card-text">Fragmented buys, single-plant orders, and reactive sourcing eliminate the cross-location leverage a consolidated procurement function should exercise.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- WHAT YOU'LL SEE -->
  <section class="learn-section">
    <div class="section-inner">
      <div class="section-label">Live Demo Agenda</div>
      <h2 class="section-title">What You'll See<br><span>in This Live Session</span></h2>
      <div class="learn-grid">
        <div>
          <div class="learn-list-title">In 60 minutes, you'll see how to:</div>
          <div class="learn-item">
            <div class="learn-check"><i class="fas fa-check"></i></div>
            <div class="learn-text"><strong>Uncover hidden indirect spend leakage</strong> across plants, categories, and suppliers in industrial equipment manufacturing</div>
          </div>
          <div class="learn-item">
            <div class="learn-check"><i class="fas fa-check"></i></div>
            <div class="learn-text"><strong>Eliminate fragmented intake</strong> and give procurement a single, structured front door that plants actually use</div>
          </div>
          <div class="learn-item">
            <div class="learn-check"><i class="fas fa-check"></i></div>
            <div class="learn-text"><strong>Reduce off-contract buying</strong> by making the compliant path easier than any workaround</div>
          </div>
          <div class="learn-item">
            <div class="learn-check"><i class="fas fa-check"></i></div>
            <div class="learn-text"><strong>Automate tail-spend sourcing and negotiation</strong> with Merlin Autonomous Negotiation Agent — no human hours required</div>
          </div>
          <div class="learn-item">
            <div class="learn-check"><i class="fas fa-check"></i></div>
            <div class="learn-text"><strong>Move from S2P thinking to intake-to-outcome operating</strong> — and what that means for your CPO, CFO, and COO</div>
          </div>
          <div class="learn-item">
            <div class="learn-check"><i class="fas fa-check"></i></div>
            <div class="learn-text"><strong>Build the business case</strong> for agentic AI in procurement for a mid-market industrial manufacturer</div>
          </div>
        </div>
        <div>
          <div class="feature-card">
            <div class="feature-card-accent"></div>
            <div class="feature-card-tag">Live Demo — Product 1</div>
            <div class="feature-card-title">Merlin Intake Management</div>
            <div class="feature-card-body">The single front door for all procurement requests. Captures need, enforces policy, routes intelligently, and gives procurement visibility from the first touchpoint — before anything goes off-contract.</div>
            <ul class="feature-bullets">
              <li>Guided, business-friendly request capture</li>
              <li>AI-powered policy routing and approval workflows</li>
              <li>Preferred supplier visibility at point of request</li>
              <li>100% spend visibility from intake, not after the fact</li>
            </ul>
          </div>
          <div class="feature-card">
            <div class="feature-card-accent"></div>
            <div class="feature-card-tag">Live Demo — Product 2</div>
            <div class="feature-card-title">Merlin Autonomous Negotiation Agent</div>
            <div class="feature-card-body">The AI agent that handles tail-spend sourcing and negotiation at scale — 24/7, without human intervention. Engages multiple suppliers, runs competitive processes, and delivers faster outcomes.</div>
            <ul class="feature-bullets">
              <li>Autonomous RFQ, negotiation, and award for tail spend</li>
              <li>12–18% savings on low-value, high-volume categories</li>
              <li>Frees team capacity for strategic procurement work</li>
              <li>Guardrail-based governance — AI acts, humans control</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- WHO SHOULD ATTEND -->
  <section class="audience-section">
    <div class="section-inner">
      <div class="section-label">Who Should Attend</div>
      <h2 class="section-title">Built for Mid-Market <br><span> Procurement and Finance Leaders</span></h2>
      <p class="section-lead" style="margin-bottom: 0;">
        This session is designed for leaders in industrial equipment manufacturing who are responsible for procurement efficiency, spend control, and finance outcomes.
      </p>
      <div class="audience-chips">
        <div class="audience-chip"><i class="fas fa-user-tie"></i> Chief Procurement Officers</div>
        <div class="audience-chip"><i class="fas fa-user-cog"></i> Heads of Procurement</div>
        <div class="audience-chip"><i class="fas fa-chart-pie"></i> VP / Director Procurement</div>
        <div class="audience-chip"><i class="fas fa-dollar-sign"></i> CFOs and Finance Leaders</div>
        <div class="audience-chip"><i class="fas fa-industry"></i> Operations Leaders</div>
        <div class="audience-chip"><i class="fas fa-cogs"></i> Procurement Transformation Leads</div>
        <div class="audience-chip"><i class="fas fa-search-dollar"></i> Sourcing Managers</div>
        <div class="audience-chip"><i class="fas fa-wrench"></i> Plant / Facilities Procurement</div>
      </div>
    </div>
  </section>

  <!-- BOTTOM CTA -->
  <section class="cta-section">
    <div class="cta-inner">
      <div class="section-label" style="justify-content: center; color: var(--z-teal);">Don't Miss This Live Session</div>
      <h2 class="cta-headline">Stop Managing Procurement <br> as a Series of <span> Delays</span></h2>
      <p class="cta-sub">
        If your team is still chasing requests, reacting to emergencies, and spending hours on tactical negotiations — this session shows you a better model. See Agentic AI in Procurement in action, built for industrial equipment manufacturers.
      </p>
      <div class="cta-buttons">
        <a href="#register" class="btn-primary" style="font-size: 16px; padding: 18px 40px;">
          Register Now
        </a>
      </div>
      <div class="cta-detail">
        May 7, 2026 | 11:00 AM ET | 60 Minutes
      </div>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-inner">
      <div class="footer-brand">
        <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" style="height:auto;width:150px;display:block;filter:brightness(0) invert(1);" />
        <div class="footer-tagline">Agentic AI in Procurement</div>
      </div>
      <div class="footer-links">
        <a href="/privacy-policy">Privacy Policy</a>
        <a href="/terms-of-use">Terms of Use</a>
        <a href="https://www.zycus.com">zycus.com</a>
        <a href="/contact-us">Contact Us</a>
      </div>
    </div>
  </footer>

<?php get_footer(); ?>