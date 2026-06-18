<?php
/*
Template Name: eBook 90 Days
Description: Custom page template for eBook Days
*/
// get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Newly Promoted in Procurement? Claim the Forrester Playbook | Zycus</title>
<meta name="description" content="New CPO, VP, or Director? Forrester surveyed 261 procurement leaders to map the first 90 days. Free download — our way of saying congratulations.">
<link rel="canonical" href="https://www.zycus.com/campaigns/the-new-cpo-reality-first-90-days">

  <meta charset="<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="Newly Promoted in Procurement? Claim the Forrester Playbook" />
  <meta property="og:description" content="A gift for the newly promoted. 261 procurement leaders, 13 pages of Forrester research." />
  <meta property="og:url" content="<?php echo esc_url( get_permalink() ); ?>" />
  <meta property="og:image" content="https://media.zycus.com/wp-content/uploads/2026/05/04131153/New-Project.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="627" />
  <meta property="og:site_name" content="Zycus" /> 

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Article",
  "headline": "The New CPO Reality: First 90 Days",
  "description": "Forrester Opportunity Snapshot commissioned by Zycus. Survey of 261 procurement leaders.",
  "author": { "@type": "Organization", "name": "Forrester Consulting" },
  "publisher": {
    "@type": "Organization",
    "name": "Zycus",
    "logo": { "@type": "ImageObject", "url": "https://www.zycus.com/assets/zycus-logo.png" }
  },
  "datePublished": "2026-04-30",
  "image": "https://media.zycus.com/wp-content/uploads/2026/05/04131153/New-Project.jpg"
}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

<style>
  /* ==================================================================
     V3 — Built on Zycus brand colors extracted from the live LP.
     Goal: dignified celebration framing at brand-grade execution finesse.
  ================================================================== */

  :root {
    /* Brand colors (sampled from live Zycus LP) */
    --navy-900:   #0035af;   /* Primary navy — headlines, CTAs */
    --navy-800:   #002C79;   /* Headline alternate */
    --navy-700:   #003EA3;   /* Deep gradient stop */
    --blue-600:   #025EB3;   /* Mid gradient */
    --blue-500:   #0185C3;   /* Light gradient stop */
    --blue-400:   #2EB1E5;   /* Accent / hover */

    /* Celebration accent — warm contrast against navy/blue */
    --gold-500:   #f5a623;
    --gold-300:   #f5a623;
    --gold-50:    #f5a623;

    /* Neutrals */
    --ink-900:    #0A1530;
    --ink-700:    #2D3855;
    --ink-500:    #5C6783;
    --ink-300:    #8E97AE;
    --line:       #E2E6F0;
    --bg:         #FFFFFF;
    --bg-soft:    #F4F6FB;
    --bg-mute:    #EFEFEF;

    /* Type scale */
    --fs-display: clamp(2.4rem, 4.8vw, 4rem);
    --fs-h2:      clamp(1.8rem, 2.8vw, 2.5rem);
    --fs-h3:      1.25rem;
    --fs-body:    1.0625rem;
    --fs-small:   0.875rem;
    --fs-micro:   0.75rem;

    /* Shadows */
    --shadow-sm:  0 2px 8px rgba(2, 24, 95, 0.06);
    --shadow-md:  0 8px 24px rgba(2, 24, 95, 0.08);
    --shadow-lg:  0 24px 64px rgba(2, 24, 95, 0.18);
    --shadow-book: 24px 32px 64px rgba(2, 24, 95, 0.28),
                   -8px 0 0 rgba(255,255,255,0.2) inset;
  }

  * { box-sizing: border-box; }
  html { scroll-behavior: smooth; }
  body {
    margin: 0;
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
    color: var(--ink-700);
    line-height: 1.55;
    background: var(--bg);
    font-size: var(--fs-body);
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
  }
  a { color: var(--navy-700); text-decoration: none; }
  ::selection { background: var(--navy-900); color: #fff; }

  /* ============== TOP BAR ====================================== */
  .topbar {
    background: #fff;
    border-bottom: 1px solid var(--line);
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
    backdrop-filter: saturate(1.4) blur(10px);
    background: rgba(255,255,255,0.92);
  }
  .logo {
    font-weight: 900;
    font-size: 1.5rem;
    letter-spacing: -0.5px;
    color: var(--navy-900);
  }
  .crumbs {
    font-size: var(--fs-small);
    color: var(--ink-500);
    letter-spacing: 0.2px;
  }
  .crumbs strong { color: var(--navy-900); font-weight: 600; }

  /* ============== HERO ========================================= */
  .hero {
    position: relative;
    background:
      radial-gradient(1200px 600px at 80% 30%, rgba(46, 177, 229, 0.08), transparent 60%),
      radial-gradient(900px 500px at 10% 90%, rgba(212, 166, 70, 0.06), transparent 50%),
      linear-gradient(180deg, #FAFBFE 0%, #FFFFFF 100%);
    padding: 56px 40px 140px;
    overflow: hidden;
  }
  /* Subtle gold rule across hero top */
  .hero::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, transparent, var(--gold-500) 30%, var(--gold-500) 70%, transparent);
    opacity: 0.5;
  }

  .hero-grid {
    max-width: 1240px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.05fr 1fr;
    gap: 80px;
    align-items: center;
    min-height: 620px;
  }

  /* Left: Copy + form below */
  .hero-left .eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 8px 16px;
    background: rgba(2, 24, 95, 0.04);
    border: 1px solid rgba(2, 24, 95, 0.08);
    border-radius: 999px;
    color: var(--navy-900);
    font-size: var(--fs-micro);
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    margin-bottom: 28px;
  }
  .eyebrow .dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: var(--gold-500);
    flex-shrink: 0;
  }

  h1.hero-title {
    font-family: 'Inter', sans-serif;
    font-size: var(--fs-display);
    font-weight: 700;
    line-height: 1.05;
    letter-spacing: -1.6px;
    color: var(--navy-900);
    margin: 0 0 24px;
  }
  h1.hero-title .accent {
    background: linear-gradient(180deg, transparent 64%, #f5a623 64%);
    padding: 0 6px;
    color: var(--navy-900);
  }

  .hero-sub {
    font-size: 1.1875rem;
    line-height: 1.5;
    color: var(--ink-500);
    margin: 0 0 32px;
    max-width: 540px;
    padding-bottom:10px;
  }

  .trust-row {
    display: flex;
    flex-wrap: wrap;
    gap: 17px;
    padding: 16px 0;
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    font-size: var(--fs-small);
    color: var(--ink-500);
  }
  .trust-row strong { color: var(--navy-900); font-weight: 700; }
  .trust-row .sep { color: var(--ink-300); }

  /* Right: Book composition */
  .hero-right {
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100%;
  }

  .book-stage {
    position: relative;
    width: 380px;
    aspect-ratio: 4 / 5;
    perspective: 1400px;
  }

  /* Glow halo behind the book */
  .book-stage::before {
    content: "";
    position: absolute;
    inset: -40px;
    background: radial-gradient(ellipse at center, rgba(46, 177, 229, 0.18), transparent 65%);
    filter: blur(20px);
    z-index: 0;
  }

  .book {
    position: relative;
    width: 100%;
    height: 100%;
    background:
      linear-gradient(135deg, var(--navy-700) 0%, var(--blue-600) 50%, var(--blue-500) 100%);
    border-radius: 4px 14px 14px 4px;
    box-shadow: var(--shadow-book);
    color: #fff;
    padding: 44px 36px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transform: rotateY(-12deg) rotateX(2deg);
    overflow: hidden;
    z-index: 1;
    transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1);
  }
  .book:hover {
    transform: rotateY(-6deg) rotateX(0deg);
  }
  /* Gloss highlight */
  .book::after {
    content: "";
    position: absolute;
    inset: 0;
    background:
      linear-gradient(115deg, rgba(255,255,255,0.18) 0%, transparent 30%, transparent 70%, rgba(255,255,255,0.06) 100%),
      radial-gradient(circle at 75% 30%, rgba(255,255,255,0.12) 0%, transparent 50%);
    pointer-events: none;
  }
  /* Page edge — left side */
  .book::before {
    content: "";
    position: absolute;
    left: -2px;
    top: 8px;
    bottom: 8px;
    width: 6px;
    background: linear-gradient(90deg, rgba(255,255,255,0.3), rgba(255,255,255,0.05));
    border-radius: 2px 0 0 2px;
  }
  .book-eyebrow {
    font-size: 0.7rem;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    opacity: 0.85;
    font-weight: 600;
    padding-top:25px;
  }
  .book-title {
    font-size: 1.875rem;
    font-weight: 900;
    line-height: 1.1;
    letter-spacing: -0.6px;
    margin-top: 18px;
  }
  .book-sub {
    font-size: 0.875rem;
    opacity: 0.85;
    margin-top: 14px;
    line-height: 1.4;
  }
  .book-foot {
    font-size: 0.65rem;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    opacity: 0.7;
  }
  .book-foot strong {
    display: block;
    font-size: 1rem;
    letter-spacing: 0;
    text-transform: none;
    opacity: 1;
    margin-top: 4px;
    font-weight: 700;
  }

  /* Gift ribbon */
  .ribbon {
    position: absolute;
    top: 20px;
    right: -18px;
    transform: rotate(8deg);
    background: linear-gradient(135deg, #f5a623 0%, #b8862a 100%);
    color: #fff;
    padding: 10px 28px;
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: 2px;
    text-transform: uppercase;
    box-shadow: 0 8px 24px rgba(184, 134, 42, 0.4), 0 0 0 1px rgba(255,255,255,0.1) inset;
    z-index: 10;
    border-radius: 2px;
  }
  .ribbon::after {
    content: "";
    position: absolute;
    top: 100%;
    right: 0;
    border-style: solid;
    border-width: 8px 8px 0 0;
    border-color: #6b4d18 transparent transparent transparent;
  }

  /* ============== FORM CARD (overlapping hero bottom) ============ */
  .form-section {
    max-width: 1240px;
    margin: -80px auto 0;
    padding: 0 40px;
    position: relative;
    z-index: 5;
  }
  .form-card {
    background: #fff;
    border-radius: 20px;
    padding: 48px;
    box-shadow: var(--shadow-lg);
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 56px;
    align-items: start;
    position: relative;
    overflow: hidden;
  }
  /* Gold accent line top of card */
  .form-card::before {
    content: "";
    position: absolute;
    top: 0;
    left: 48px;
    right: 48px;
    height: 3px;
    background: linear-gradient(90deg, var(--navy-900), var(--gold-500), var(--navy-900));
    border-radius: 0 0 3px 3px;
  }

  .form-intro h2 {
    font-size: 1.875rem;
    font-weight: 700;
    color: var(--navy-900);
    margin: 0 0 16px;
    letter-spacing: -0.6px;
    line-height: 1.15;
  }
  .form-intro p {
    color: var(--ink-500);
    margin: 0 0 24px;
    font-size: 1rem;
  }
  .form-intro .checklist {
    list-style: none;
    padding: 0;
    margin: 24px 0 0;
  }
  .form-intro .checklist li {
    padding: 10px 0 10px 32px;
    position: relative;
    font-size: 0.9375rem;
    color: var(--ink-700);
    line-height: 1.45;
  }
  .form-intro .checklist li::before {
    content: "";
    position: absolute;
    left: 0;
    top: 12px;
    width: 18px;
    height: 18px;
    background: var(--navy-900);
    border-radius: 50%;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path d='M3 8l3 3 7-7' stroke='white' stroke-width='2' fill='none' stroke-linecap='round' stroke-linejoin='round'/></svg>");
    background-position: center;
    background-repeat: no-repeat;
    background-size: 70%;
  }

  .form-fields h3 {
    font-size: 1.125rem;
    font-weight: 700;
    color: var(--navy-900);
    margin: 0 0 4px;
  }
  .form-fields .form-meta {
    font-size: var(--fs-small);
    color: var(--ink-500);
    margin: 0 0 24px;
  }

  .field {
    margin-bottom: 14px;
  }
  .field label {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--ink-700);
    margin-bottom: 6px;
    letter-spacing: 0.3px;
    text-transform: uppercase;
  }
  .field input {
    width: 100%;
    padding: 14px 16px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    font-size: 1rem;
    font-family: inherit;
    color: var(--ink-900);
    transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
    background: #fff;
  }
  .field input:focus {
    outline: none;
    border-color: var(--navy-900);
    box-shadow: 0 0 0 3px rgba(2, 24, 95, 0.12);
  }
  .field input::placeholder { color: var(--ink-300); }

  /* Promotion type micro-question */
  .promo-q {
    margin-top: 18px;
    padding: 18px;
    background: var(--bg-soft);
    border-radius: 12px;
    border: 1px solid var(--line);
  }
  .promo-q-label {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--navy-900);
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 14px;
  }
  .radio-group { display: flex; flex-direction: column; gap: 8px; }
  .radio-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    font-size: 0.9rem;
    cursor: pointer;
    color: var(--ink-700);
    padding: 4px 0;
  }
  .radio-row input[type="radio"] {
    margin-top: 3px;
    accent-color: var(--navy-900);
  }
  .radio-row:hover { color: var(--navy-900); }

  .consent {
    margin: 18px 0 22px;
    display: flex;
    gap: 10px;
    align-items: flex-start;
    font-size: 0.85rem;
    color: var(--ink-500);
    line-height: 1.5;
  }
  .consent input { margin-top: 3px; accent-color: var(--navy-900); flex-shrink: 0; }
  .consent a { color: var(--navy-700); text-decoration: underline; }

  .cta-primary {
    width: 100%;
    padding: 18px 24px;
    background: var(--navy-900);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 1.0625rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    font-family: inherit;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    box-shadow: 0 4px 16px rgba(2, 24, 95, 0.25);
    letter-spacing: 0.2px;
  }
  .cta-primary:hover {
    background: var(--navy-800);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(2, 24, 95, 0.32);
  }
  .cta-primary .arrow {
    transition: transform 0.2s;
    display: inline-block;
  }
  .cta-primary:hover .arrow { transform: translateX(4px); }

  .micro-trust {
    text-align: center;
    font-size: 0.85rem;
    color: var(--ink-300);
    margin-top: 14px;
    font-style: italic;
    letter-spacing: 0.2px;
  }

  /* ============== GRAVITY FORMS — brand override ================ */
  /* Keep field styles consistent with the visual design above */
  .form-fields .gform_wrapper,
  .form-card-mini .gform_wrapper { margin: 0; }

  .form-fields .gform_wrapper .gfield,
  .form-card-mini .gform_wrapper .gfield { margin-bottom: 14px; }

  .form-fields .gform_wrapper .gfield_label,
  .form-card-mini .gform_wrapper .gfield_label {
    display: block;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--ink-700);
    margin-bottom: 6px;
    letter-spacing: 0.3px;
    text-transform: uppercase;
  }

  .form-fields .gform_wrapper input[type="text"],
  .form-fields .gform_wrapper input[type="email"],
  .form-fields .gform_wrapper input[type="tel"],
  .form-fields .gform_wrapper select,
  .form-fields .gform_wrapper textarea,
  .form-card-mini .gform_wrapper input[type="text"],
  .form-card-mini .gform_wrapper input[type="email"],
  .form-card-mini .gform_wrapper input[type="tel"],
  .form-card-mini .gform_wrapper select,
  .form-card-mini .gform_wrapper textarea {
    width: 100%;
    padding: 14px 16px;
    border: 1.5px solid var(--line);
    border-radius: 10px;
    font-size: 1rem;
    font-family: inherit;
    color: var(--ink-900);
    background: #fff;
    transition: border-color 0.18s, box-shadow 0.18s, background 0.18s;
  }
  .form-fields .gform_wrapper input:focus,
  .form-fields .gform_wrapper select:focus,
  .form-fields .gform_wrapper textarea:focus,
  .form-card-mini .gform_wrapper input:focus,
  .form-card-mini .gform_wrapper select:focus,
  .form-card-mini .gform_wrapper textarea:focus {
    outline: none;
    border-color: var(--navy-900);
    box-shadow: 0 0 0 3px rgba(2, 24, 95, 0.12);
  }

  .form-fields .gform_wrapper .gform_footer,
  .form-card-mini .gform_wrapper .gform_footer {
    padding: 0;
    margin: 18px 0 0;
  }
  .form-fields .gform_wrapper .gform_button,
  .form-card-mini .gform_wrapper .gform_button {
    width: 100%;
    padding: 18px 24px;
    background: var(--navy-900);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 1.0625rem;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s, box-shadow 0.2s;
    font-family: inherit;
    box-shadow: 0 4px 16px rgba(2, 24, 95, 0.25);
    letter-spacing: 0.2px;
  }
  .form-fields .gform_wrapper .gform_button:hover,
  .form-card-mini .gform_wrapper .gform_button:hover {
    background: var(--navy-800);
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(2, 24, 95, 0.32);
  }

  .form-fields .gform_wrapper .gfield_required { color: var(--gold-500); }
  .form-fields .gform_wrapper .validation_message,
  .form-card-mini .gform_wrapper .validation_message {
    color: #c0392b;
    font-size: 0.8125rem;
    margin-top: 4px;
  }

  /* ============== STAT BAND =================================== */
  .stat-band {
    background: var(--navy-900);
    background-image:
      radial-gradient(800px 400px at 20% 30%, rgba(46, 177, 229, 0.12), transparent 60%),
      radial-gradient(600px 300px at 90% 70%, rgba(212, 166, 70, 0.08), transparent 50%);
    color: #fff;
    padding: 88px 40px;
    margin-top: 96px;
    position: relative;
    overflow: hidden;
  }
  .stat-band::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(212,166,70,0.5), transparent);
  }
  .stat-band-inner {
    max-width: 1240px;
    margin: 0 auto;
  }
  .stat-band .lede {
    text-align: center;
    max-width: 720px;
    margin: 0 auto 56px;
  }
  .stat-band .lede .small-cap {
    color: var(--gold-300);
    font-size: 0.85rem;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 16px;
    display: block;
  }
  .stat-band .lede h2 {
    font-size: clamp(1.75rem, 3vw, 2.4rem);
    font-weight: 700;
    margin: 0 0 16px;
    letter-spacing: -0.8px;
    line-height: 1.15;
    color: #fff;
  }
  .stat-band .lede p {
    font-size: 1.0625rem;
    color: rgba(255,255,255,0.75);
    margin: 0;
    line-height: 1.55;
  }

  .stat-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 0;
    border-radius: 20px;
    overflow: hidden;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.08);
  }
  .stat {
    padding: 40px 32px;
    text-align: left;
    border-right: 1px solid rgba(255,255,255,0.08);
    position: relative;
  }
  .stat:last-child { border-right: none; }
  .stat .num {
    font-size: 3.75rem;
    font-weight: 900;
    line-height: 1;
    letter-spacing: -3px;
    color: #fff;
    background: linear-gradient(135deg, #fff 0%, #fff 100%);
    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
    margin-bottom: 16px;
  }
  .stat .label {
    font-size: 0.875rem;
    color: rgba(255,255,255,0.85);
    line-height: 1.45;
    font-weight: 500;
  }

  /* ============== BODY SECTIONS =============================== */
  section.body-section {
    max-width: 880px;
    margin: 0 auto;
    padding: 96px 40px;
  }
  section.body-section .lede-eyebrow {
    color: var(--gold-500);
    font-size: 0.85rem;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 16px;
  }
  .lede-eyebrow {
    color: var(--gold-500);
    font-size: 0.85rem;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    font-weight: 700;
    margin-bottom: 16px;
  }
  section.body-section h2 {
    font-size: var(--fs-h2);
    font-weight: 700;
    color: var(--navy-900);
    margin: 0 0 24px;
    letter-spacing: -0.8px;
    line-height: 1.15;
  }
  section.body-section p {
    font-size: 1.0625rem;
    line-height: 1.65;
    color: var(--ink-700);
    margin: 0 0 16px;
  }

  /* Inside-the-report value list */
  ul.value-list {
    list-style: none;
    padding: 0;
    margin: 32px 0 0;
    display: grid;
    gap: 16px;
  }
  ul.value-list li {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    padding: 24px 24px 24px 64px;
    position: relative;
    transition: border-color 0.2s, transform 0.2s, box-shadow 0.2s;
  }
  ul.value-list li:hover {
    border-color: var(--navy-700);
    transform: translateX(4px);
    box-shadow: var(--shadow-md);
  }
  ul.value-list li::before {
    content: "";
    position: absolute;
    left: 24px;
    top: 26px;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--navy-900);
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'><path d='M3 8l3 3 7-7' stroke='white' stroke-width='2' fill='none' stroke-linecap='round' stroke-linejoin='round'/></svg>");
    background-position: center;
    background-repeat: no-repeat;
    background-size: 60%;
  }
  ul.value-list strong {
    color: var(--navy-900);
    font-weight: 700;
    display: block;
    margin-bottom: 4px;
    font-size: 1.0625rem;
  }
  ul.value-list span {
    font-size: 0.9375rem;
    color: var(--ink-500);
    line-height: 1.55;
  }

  /* Pull quote */
  .pull-quote {
    background: linear-gradient(135deg, var(--bg-soft) 0%, #fff 100%);
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    padding: 88px 40px;
  }
  .pull-quote-inner {
    max-width: 880px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 80px 1fr;
    gap: 32px;
    align-items: start;
  }
  .pull-quote .qmark {
    font-family: 'Georgia', serif;
    font-size: 7rem;
    color: var(--gold-500);
    line-height: 0.8;
    font-weight: 700;
  }
  .pull-quote .q-content {
    border-left: 3px solid var(--navy-900);
    padding-left: 32px;
  }
  .pull-quote .intro-line {
    font-size: 0.85rem;
    color: var(--gold-500);
    letter-spacing: 2px;
    text-transform: uppercase;
    margin-bottom: 16px;
    font-weight: 700;
  }
  .pull-quote blockquote {
    font-size: clamp(1.4rem, 2.4vw, 1.875rem);
    line-height: 1.4;
    font-weight: 600;
    color: var(--navy-900);
    margin: 0 0 24px;
    letter-spacing: -0.4px;
    font-style: italic;
     border-left:none;
     padding: 0px;
  }
  .pull-quote cite {
    font-size: var(--fs-small);
    color: var(--ink-500);
    font-style: normal;
    font-weight: 600;
  }

  /* Audience cards */
  .audience-section { background: var(--bg-soft); }
  .audience-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-top: 40px;
  }
  .audience-card {
    background: #fff;
    border-radius: 16px;
    padding: 32px;
    border: 1px solid var(--line);
    transition: transform 0.2s, box-shadow 0.2s;
    position: relative;
    overflow: hidden;
  }
  .audience-card::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--navy-900), var(--gold-500));
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.3s;
  }
  .audience-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
  }
  .audience-card:hover::before { transform: scaleX(1); }
  .audience-card .num-badge {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: var(--navy-900);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 20px;
  }
  .audience-card h3 {
    font-size: 1.125rem;
    color: var(--navy-900);
    margin: 0 0 12px;
    font-weight: 700;
    letter-spacing: -0.2px;
  }
  .audience-card p {
    font-size: 0.9375rem;
    line-height: 1.6;
    color: var(--ink-500);
    margin: 0;
  }

  /* FAQ */
  .faq-grid { margin-top: 32px; }
  details.faq {
    border-bottom: 1px solid var(--line);
    padding: 24px 0;
  }
  details.faq:first-of-type { border-top: 1px solid var(--line); }
  details.faq summary {
    cursor: pointer;
    font-weight: 700;
    font-size: 1.0625rem;
    color: #000000;
    list-style: none;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: color 0.15s;
  }
  details.faq summary:hover { color:#2575fc; }
  details.faq summary::-webkit-details-marker { display: none; }
  details.faq summary::after {
    content: "+";
    color: var(--navy-900);
    font-size: 1.5rem;
    font-weight: 300;
    transition: transform 0.25s;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: var(--bg-soft);
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-left: 16px;
  }
  details.faq[open] summary::after { transform: rotate(45deg); }
  details.faq p {
    margin: 16px 0 0;
    font-size: 1rem;
    color: var(--ink-500);
    line-height: 1.65;
  }

  /* Bottom CTA — full-width navy band */
  .bottom-cta {
    background: var(--navy-900);
    background-image:
      radial-gradient(900px 500px at 25% 30%, rgba(46, 177, 229, 0.18), transparent 60%),
      radial-gradient(700px 400px at 90% 80%, rgba(212, 166, 70, 0.10), transparent 50%);
    color: #fff;
    padding: 96px 40px;
    position: relative;
    overflow: hidden;
  }
  .bottom-cta::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, var(--gold-500), transparent);
  }
  .bottom-cta-inner {
    max-width: 1100px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1.1fr 1fr;
    gap: 64px;
    align-items: center;
  }
  .bottom-cta .lede-eyebrow { color: var(--gold-300); }
  .bottom-cta h2 {
    font-size: clamp(2rem, 3.5vw, 2.75rem);
    font-weight: 700;
    margin: 0 0 20px;
    line-height: 1.1;
    letter-spacing: -1px;
    color: #fff;
  }
  .bottom-cta p {
    font-size: 1.0625rem;
    color: rgba(255,255,255,0.8);
    margin: 0 0 24px;
    line-height: 1.6;
  }
  .bottom-cta .trust-line {
    font-size: 0.8125rem;
    color: rgba(255,255,255,0.6);
    padding-top: 20px;
    border-top: 1px solid rgba(255,255,255,0.15);
    margin-top: 24px;
    line-height: 1.5;
  }
  .bottom-cta .form-card-mini {
    background: #fff;
    color: var(--ink-700);
    padding: 36px;
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(0,0,0,0.4);
  }
  .bottom-cta .form-card-mini h3 {
    color: var(--navy-900);
    font-size: 1.25rem;
    font-weight: 700;
    margin: 0 0 4px;
  }
  .bottom-cta .form-card-mini .form-meta {
    color: var(--ink-500);
    font-size: 0.875rem;
    margin-bottom: 20px;
  }

  /* Share block */
  .share-block {
    max-width: 880px;
    margin: 0 auto;
    padding: 88px 40px;
    text-align: center;
    color: #f5a623;
  }
  .share-block h2 {
    font-size: clamp(1.75rem, 2.8vw, 2.25rem);
    color: var(--navy-900);
    margin: 0 0 20px;
    font-weight: 700;
    letter-spacing: -0.6px;
  }
  .share-block p {
    font-size: 1.0625rem;
    color: var(--ink-500);
    margin: 0 auto 36px;
    max-width: 640px;
    line-height: 1.6;
    padding-bottom: 20px;
  }
  .share-buttons {
    display: flex;
    gap: 16px;
    justify-content: center;
    flex-wrap: wrap;
  }
  .share-btn {
    background: #fff;
    border: 1.5px solid var(--line);
    color: var(--navy-900);
    padding: 14px 24px;
    border-radius: 10px;
    font-size: 0.9375rem;
    font-weight: 600;
    cursor: pointer;
    transition: border-color 0.18s, transform 0.18s, box-shadow 0.18s;
    display: inline-flex;
    align-items: center;
    gap: 10px;
  }
  .share-btn:hover {
    border-color: var(--navy-900);
    transform: translateY(-2px);
    box-shadow: var(--shadow-md);
  }
  .share-btn .icon {
    width: 20px;
    height: 20px;
    background: var(--navy-900);
    color: #fff;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.7rem;
    font-weight: 700;
  }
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
  
  /* Related */
  .related {
    background: var(--bg-soft);
    padding: 88px 40px;
  }
  .related-inner {
    max-width: 1100px;
    margin: 0 auto;
  }
  .related h2 {
    font-size: clamp(1.5rem, 2.4vw, 2rem);
    color: var(--navy-900);
    margin: 0 0 32px;
    font-weight: 700;
    letter-spacing: -0.4px;
  }
  .related-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .related-card {
    background: #fff;
    border-radius: 14px;
    padding: 28px;
    border: 1px solid var(--line);
    text-decoration: none;
    color: inherit;
    display: block;
    transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
  }
  
  /* Remove default Gravity Forms fieldset border around radio/checkbox groups */
.gform_wrapper fieldset,
.gform_wrapper .gfield fieldset,
.gform_wrapper .ginput_container_radio,
.gform_wrapper .ginput_container_checkbox {
  border: 0 !important;
  padding: 0 !important;
  margin: 0 !important;
}

/* The "THIS PROMOTION IS…" label is the fieldset's <legend> — restyle so it sits flush, not floating on the border */
.gform_wrapper fieldset legend.gfield_label {
  padding: 0 !important;
  margin-bottom: 10px !important;
  float: none !important;
  width: auto !important;
  display: block;
  font-size: 0.85rem !important;
  font-weight: 700 !important;
  color: var(--navy-900) !important;
  letter-spacing: 0.5px !important;
  text-transform: uppercase !important;
}

/* Spacing between radio/checkbox options */
.gform_wrapper .gfield_radio .gchoice,
.gform_wrapper .gfield_checkbox .gchoice {
  margin-bottom: 8px;
  display: flex;
  align-items: flex-start;
  gap: 10px;
}

/* The radio/checkbox inputs themselves — match brand */
.gform_wrapper .gfield_radio input[type="radio"],
.gform_wrapper .gfield_checkbox input[type="checkbox"] {
  accent-color: var(--navy-900);
  margin-top: 3px;
  flex-shrink: 0;
}

/* Labels next to options — sane sizing */
.gform_wrapper .gfield_radio label,
.gform_wrapper .gfield_checkbox label {
  font-size: 0.9rem !important;
  font-weight: 400 !important;
  color: var(--ink-700) !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
  cursor: pointer;
  line-height: 1.4;
}
  .related-card:hover {
    transform: translateY(-3px);
    box-shadow: var(--shadow-md);
    border-color: var(--navy-700);
  }
  .related-card .tag {
    font-size: 0.7rem;
    color: var(--gold-500);
    font-weight: 700;
    letter-spacing: 1.8px;
    text-transform: uppercase;
  }
  .related-card h4 {
    font-size: 1.0625rem;
    margin: 12px 0 10px;
    color: var(--navy-900);
    line-height: 1.35;
    font-weight: 700;
  }
  .related-card p {
    font-size: 0.875rem;
    color: var(--ink-500);
    margin: 0;
  }
  
  /* Hide Gravity Forms honeypot field (anti-spam validation field) */
.gform_wrapper .gform_validation_container,
.gform_wrapper .gfield_visibility_hidden {
  position: absolute !important;
  left: -9000px !important;
  top: -9000px !important;
  width: 1px !important;
  height: 1px !important;
  overflow: hidden !important;
}

  footer.site-foot {
    background: var(--navy-900);
    color: rgba(255,255,255,0.55);
    padding: 32px 40px;
    text-align: center;
    font-size: 0.85rem;
    line-height: 1.6;
  }
  footer.site-foot a { color: rgba(255,255,255,0.8); }

  /* ============== RESPONSIVE ================================== */
 /* ---------- LARGE TABLET / SMALL DESKTOP (1024px and below) ---------- */
@media (max-width: 1024px) {
  .hero { padding: 48px 32px 120px; }
  .hero-grid { gap: 56px; min-height: 0; }
  .book-stage { width: 320px; }

  .form-section { padding: 0 32px; }
  .form-card { padding: 40px; gap: 40px; }
  .form-card::before { left: 40px; right: 40px; }

  .stat-band { padding: 72px 32px; }
  .stat .num { font-size: 3rem; letter-spacing: -2px; }
  .stat { padding: 32px 24px; }

  .audience-grid { gap: 16px; }
  .audience-card { padding: 28px; }

  .bottom-cta-inner { gap: 48px; }
  .related-grid { gap: 20px; }

  .topbar { padding: 16px 32px; }
}

/* ---------- TABLET (980px and below) ---------- */
@media (max-width: 980px) {
  .hero { padding: 40px 24px 110px; }
  .hero-grid { grid-template-columns: 1fr; gap: 48px; text-align: left; }
  .hero-right { order: -1; }
  .hero-sub { max-width: 100%; }

  .book-stage { width: 280px; }
  .book { padding: 36px 28px; transform: rotateY(-8deg) rotateX(1deg); }
  .book-title { font-size: 1.625rem; }
  .book-sub { font-size: 0.8125rem; }

  .form-section { margin-top: -64px; padding: 0 24px; }
  .form-card { grid-template-columns: 1fr; gap: 36px; padding: 36px; }
  .form-card::before { left: 36px; right: 36px; }

  .stat-band { padding: 64px 24px; margin-top: 72px; }
  .stat-grid { grid-template-columns: repeat(2, 1fr); }
  .stat { border-bottom: 1px solid rgba(255,255,255,0.08); padding: 32px 24px; }
  .stat:nth-child(2) { border-right: none; }
  .stat:nth-child(3), .stat:nth-child(4) { border-bottom: none; }
  .stat .num { font-size: 2.75rem; }

  section.body-section { padding: 72px 24px; }
  .audience-section > div { padding: 72px 24px !important; }
  .audience-grid { grid-template-columns: repeat(2, 1fr); }
  .audience-grid .audience-card:nth-child(3) {
    grid-column: 1 / -1;
    max-width: calc(50% - 8px);
  }

  .pull-quote { padding: 64px 24px; }

  .bottom-cta { padding: 72px 24px; }
  .bottom-cta-inner { grid-template-columns: 1fr; gap: 40px; }
  .bottom-cta .form-card-mini { padding: 32px; }

  .share-block { padding: 64px 24px; }

  .related { padding: 64px 24px; }
  .related-grid { grid-template-columns: repeat(2, 1fr); }
  .related-grid .related-card:nth-child(3) {
    grid-column: 1 / -1;
  }

  .topbar { padding: 14px 24px; }
}

/* ---------- LARGE MOBILE / SMALL TABLET (768px and below) ---------- */
@media (max-width: 768px) {
  :root {
    --fs-display: clamp(2rem, 7vw, 2.6rem);
    --fs-h2: clamp(1.5rem, 5vw, 2rem);
  }

  .hero { padding: 32px 20px 88px; }
  .hero-grid { gap: 40px; }
  .hero-left .eyebrow { font-size: 0.65rem; padding: 7px 14px; gap: 8px; margin-bottom: 20px; }
  h1.hero-title { letter-spacing: -1px; margin-bottom: 18px; }
  .hero-sub { font-size: 1rem; margin-bottom: 24px; }

  .trust-row {
    gap: 10px 14px;
    font-size: 0.8125rem;
    padding: 14px 0;
  }
  .trust-row .sep { display: none; }

  .book-stage { width: 240px; }
  .book { padding: 32px 22px; border-radius: 4px 12px 12px 4px; }
  .book-eyebrow { font-size: 0.65rem; letter-spacing: 2px; padding-top: 16px; }
  .book-title { font-size: 1.375rem; margin-top: 14px; }
  .book-sub { font-size: 0.75rem; margin-top: 10px; }
  .book-foot { font-size: 0.6rem; }
  .book-foot strong { font-size: 0.875rem; }
  .ribbon {
    top: 14px;
    right: -14px;
    padding: 8px 22px;
    font-size: 0.625rem;
    letter-spacing: 1.5px;
  }

  .form-section { margin-top: -48px; padding: 0 20px; }
  .form-card { padding: 28px 24px; gap: 28px; border-radius: 16px; }
  .form-card::before { left: 28px; right: 28px; }
  .form-intro h2 { font-size: 1.5rem; }
  .form-intro p { font-size: 0.9375rem; }
  .form-intro .checklist li {
    padding: 8px 0 8px 28px;
    font-size: 0.875rem;
  }
  .form-intro .checklist li::before { width: 16px; height: 16px; top: 11px; }

  .stat-band { padding: 56px 20px; margin-top: 56px; }
  .stat-band .lede { margin-bottom: 40px; }
  .stat-band .lede .small-cap { font-size: 0.75rem; letter-spacing: 2px; }
  .stat-band .lede h2 { font-size: 1.5rem; letter-spacing: -0.4px; }
  .stat-band .lede p { font-size: 0.9375rem; }
  .stat { padding: 28px 20px; }
  .stat .num { font-size: 2.25rem; margin-bottom: 12px; }
  .stat .label { font-size: 0.8125rem; }

  section.body-section { padding: 56px 20px; }
  section.body-section h2 { letter-spacing: -0.4px; }
  section.body-section p { font-size: 1rem; }

  ul.value-list { gap: 12px; margin-top: 24px; }
  ul.value-list li {
    padding: 20px 20px 20px 56px;
    border-radius: 12px;
  }
  ul.value-list li:hover { transform: none; }
  ul.value-list li::before { left: 20px; top: 22px; width: 22px; height: 22px; }
  ul.value-list strong { font-size: 1rem; }
  ul.value-list span { font-size: 0.875rem; }

  .pull-quote { padding: 56px 20px; }
  .pull-quote-inner { grid-template-columns: 1fr; gap: 12px; }
  .pull-quote .qmark { font-size: 4.5rem; }
  .pull-quote .q-content { padding-left: 20px; }
  .pull-quote blockquote { font-size: 1.25rem; }

  .audience-section > div { padding: 56px 20px !important; }
  .audience-grid { grid-template-columns: 1fr; gap: 16px; }
  .audience-grid .audience-card:nth-child(3) {
    grid-column: auto;
    max-width: 100%;
  }
  .audience-card { padding: 24px; }
  .audience-card .num-badge { width: 32px; height: 32px; font-size: 0.9375rem; margin-bottom: 16px; }
  .audience-card h3 { font-size: 1.0625rem; }
  .audience-card p { font-size: 0.875rem; }

  details.faq { padding: 20px 0; }
  details.faq summary { font-size: 1rem; }
  details.faq summary::after { width: 28px; height: 28px; font-size: 1.25rem; }
  details.faq p { font-size: 0.9375rem; }

  .bottom-cta { padding: 56px 20px; }
  .bottom-cta-inner { gap: 32px; }
  .bottom-cta h2 { letter-spacing: -0.6px; }
  .bottom-cta p { font-size: 1rem; }
  .bottom-cta .form-card-mini { padding: 28px 24px; border-radius: 14px; }
  .bottom-cta .form-card-mini h3 { font-size: 1.125rem; }

  .share-block { padding: 56px 20px; }
  .share-block h2 { letter-spacing: -0.4px; }
  .share-block p { font-size: 1rem; padding-bottom: 4px; }
  .share-buttons { flex-direction: column; gap: 12px; }
  .share-btn {
    justify-content: center;
    width: 100%;
    padding: 14px 20px;
  }

  .related { padding: 56px 20px; }
  .related h2 { margin-bottom: 24px; }
  .related-grid { grid-template-columns: 1fr; gap: 16px; }
  .related-grid .related-card:nth-child(3) { grid-column: auto; }
  .related-card { padding: 24px; }

  .topbar { padding: 12px 20px; }
  .crumbs { display: none; }
  .logo-img { height: 24px; }

  footer.site-foot { padding: 24px 20px; font-size: 0.8125rem; }

  /* Form fields tighter on mobile */
  .form-fields .gform_wrapper input[type="text"],
  .form-fields .gform_wrapper input[type="email"],
  .form-fields .gform_wrapper input[type="tel"],
  .form-fields .gform_wrapper select,
  .form-fields .gform_wrapper textarea,
  .form-card-mini .gform_wrapper input[type="text"],
  .form-card-mini .gform_wrapper input[type="email"],
  .form-card-mini .gform_wrapper input[type="tel"],
  .form-card-mini .gform_wrapper select,
  .form-card-mini .gform_wrapper textarea {
    padding: 12px 14px;
    font-size: 0.9375rem;
  }
  .form-fields .gform_wrapper .gform_button,
  .form-card-mini .gform_wrapper .gform_button {
    padding: 16px 20px;
    font-size: 1rem;
  }
  .field input { padding: 12px 14px; font-size: 0.9375rem; }
  .cta-primary { padding: 16px 20px; font-size: 1rem; }
}

/* ---------- SMALL MOBILE (480px and below) ---------- */
@media (max-width: 480px) {
  :root {
    --fs-display: clamp(1.75rem, 8vw, 2.25rem);
    --fs-h2: clamp(1.375rem, 6vw, 1.75rem);
  }

  .hero { padding: 24px 16px 72px; }
  .hero-grid { gap: 32px; }
  .hero-left .eyebrow {
    flex-wrap: wrap;
    font-size: 0.6rem;
    letter-spacing: 1.4px;
    padding: 6px 60px;
  }
  h1.hero-title { line-height: 1.1; }
  .hero-sub { font-size: 0.9375rem; line-height: 1.55; }

  .trust-row {
    flex-direction: column;
    gap: 8px;
    align-items: flex-start;
    font-size: 0.8125rem;
    padding: 12px 0;
  }

  .book-stage { width: 210px; }
  .book {
    padding: 37px 11px;
    transform: rotateY(-6deg);
    border-radius: 4px 10px 10px 4px;
  }
  .book-eyebrow { font-size: 0.6rem; padding-top: 8px; }
  .book-title { font-size: 1.125rem; margin-top: 10px; letter-spacing: -0.3px; }
  .book-sub { font-size: 0.6875rem; margin-top: 8px; }
  .ribbon {
    top: 10px;
    right: -10px;
    padding: 6px 18px;
    font-size: 0.55rem;
  }

  .form-section { margin-top: -40px; padding: 0 16px; }
  .form-card { padding: 24px 20px; gap: 24px; border-radius: 14px; }
  .form-card::before { left: 24px; right: 24px; }
  .form-intro h2 { font-size: 1.25rem; line-height: 1.2; }
  .form-fields h3 { font-size: 1.0625rem; }

  .stat-band { padding: 48px 16px; }
  .stat-grid { grid-template-columns: 1fr; }
  .stat {
    border-right: none;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding: 24px 20px;
  }
  .stat:last-child { border-bottom: none; }
  .stat .num { font-size: 2rem; margin-bottom: 8px; }

  section.body-section { padding: 48px 16px; }
  ul.value-list li { padding: 18px 18px 18px 52px; }
  ul.value-list li::before { left: 18px; top: 20px; width: 20px; height: 20px; }

  .pull-quote { padding: 48px 16px; }
  .pull-quote .qmark { font-size: 4rem; }
  .pull-quote blockquote { font-size: 1.125rem; line-height: 1.45; }

  .audience-section > div { padding: 48px 16px !important; }
  .audience-card { padding: 22px 20px; }

  details.faq summary { font-size: 0.9375rem; gap: 12px; }
  details.faq summary::after { width: 26px; height: 26px; font-size: 1.125rem; margin-left: 12px; }

  .bottom-cta { padding: 48px 16px; }
  .bottom-cta .form-card-mini { padding: 24px 20px; }

  .share-block { padding: 48px 16px; }
  .related { padding: 48px 16px; }
  .related-card { padding: 20px; }

  .topbar { padding: 10px 16px; }
  .logo-img { height: 22px; }
}

/* ---------- VERY SMALL MOBILE (380px and below) ---------- */
@media (max-width: 380px) {
  .hero { padding: 20px 14px 64px; }
  h1.hero-title { font-size: 1.625rem; }
  .book-stage { width: 200px; }
  .book-title { font-size: 1rem; }
  .form-card { padding: 20px 16px; }
  .form-card::before { left: 20px; right: 20px; }
  .stat-band { padding: 40px 14px; }
  section.body-section { padding: 40px 14px; }
  .pull-quote { padding: 40px 14px; }
  .bottom-cta { padding: 40px 14px; }
  .share-block { padding: 40px 14px; }
  .related { padding: 40px 14px; }
}
</style>
<?php wp_head(); ?>
</head>
<body>

<!-- TOP BAR -->
<header class="topbar">
  <a href="<?php echo esc_url(home_url('/')); ?>" class="logo" aria-label="Zycus">
    <img class="logo-img" src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo.webp" alt="Zycus">
  </a>
  <div class="crumbs">Knowledge Hub  <strong>/</strong>  For Procurement Leaders</div>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-grid">

    <!-- LEFT: Eyebrow + headline + sub + trust -->
    <div class="hero-left">
      <div class="eyebrow">
        <span class="dot"></span>
        A Gift From Zycus
        <span class="dot"></span>
        Forrester Study
      </div>
      <h1 class="hero-title">You Earned the Title.<br>Now <span class="accent">Claim the Playbook.</span></h1>
      <p class="hero-sub">Just stepped into your first CPO seat? Promoted to VP? Made Director this quarter? Your next 90 days set the tone for everything that follows. Forrester surveyed 261 procurement leaders to map exactly what works. Consider this our way of saying congratulations.</p>
      <div class="trust-row">
        <span><strong>261</strong> Procurement Leaders</span>
        <span class="sep">·</span>
        <span><strong>147</strong> CPOs Surveyed</span>
        <span class="sep">·</span>
        <span><strong>22</strong> Industries</span>
        <span class="sep">·</span>
        <span>Global · 2026</span>
      </div>
    </div>

    <!-- RIGHT: Book composition -->
    <div class="hero-right">
      <div class="book-stage">
        <div class="ribbon">For You</div>
        <div class="book" aria-label="Forrester study book cover">
          <div class="book-eyebrow">Forrester Opportunity Snapshot</div>
          <div>
            <div class="book-title">The New CPO Reality: First 90 Days</div>
            <div class="book-sub">Insights for the modern CPO to navigate their first 90 days in the AI era</div>
          </div>
          <div class="book-foot">
            Commissioned by
            <strong>Zycus</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FORM CARD - overlapping hero bottom -->
<section class="form-section">
  <div class="form-card">
    <!-- Form intro / what you get -->
    <div class="form-intro">
      <h2>Your new-role briefing pack.</h2>
      <p>13 pages of independent Forrester research, free for newly promoted procurement leaders.</p>
      <ul class="checklist">
        <li>The 30-60-90 framework from 261 surveyed leaders</li>
        <li>The 5 mandates rewriting the CPO role</li>
        <li>Where agentic AI is already deployed at scale</li>
        <li>The 6 KPIs that earn CFO trust on day one</li>
      </ul>
    </div>

    <!-- Form fields -->
    <div class="form-fields">
      <h3>Claim Your Copy</h3>
      <div class="form-meta">Two minutes. Instant download.</div>

      <?php echo do_shortcode('[gravityform id="423" title="false" description="false" ajax="true"]'); ?>

      <div class="micro-trust">Instant download  ·  No spam  ·  We celebrated quietly so you can read in peace.</div>
    </div>
  </div>
</section>

<!-- STAT BAND -->
<section class="stat-band">
  <div class="stat-band-inner">
    <div class="lede">
      <span class="small-cap">Why we're sending the playbook, not just a card</span>
      <h2>261 procurement leaders. The quiet parts of the job.</h2>
      <p>What they told Forrester about their own functions — the parts that don't make it into the LinkedIn announcement post. Read this before your first board update.</p>
    </div>
    <div class="stat-grid">
      <div class="stat">
        <div class="num">67%</div>
        <div class="label">of CPOs say procurement is too slow</div>
      </div>
      <div class="stat">
        <div class="num">68%</div>
        <div class="label">inherit fragmented or outdated tech</div>
      </div>
      <div class="stat">
        <div class="num">29%</div>
        <div class="label">feel their team is AI-ready</div>
      </div>
      <div class="stat">
        <div class="num">61%</div>
        <div class="label">face change resistance from teams</div>
      </div>
    </div>
  </div>
</section>

<!-- INSIDE THE REPORT -->
<section class="body-section">
  <div class="lede-eyebrow">What's inside</div>
  <h2>Every number a newly promoted procurement leader needs.</h2>
  <p>Built from Forrester's Q1 2026 survey of 261 procurement leaders, including 80 in their first six months in a new role. Here's what you're unwrapping:</p>

  <ul class="value-list">
    <li>
      <strong>The 30-60-90 framework</strong>
      <span>The exact actions high-performing new leaders take in each phase, ranked by how many of 261 surveyed CPOs prioritized each move.</span>
    </li>
    <li>
      <strong>The 5 mandates rewriting your role</strong>
      <span>From cost controller to AI strategy owner, supplier ecosystem architect, and enterprise risk manager. The job description has changed; this is the new one.</span>
    </li>
    <li>
      <strong>Where agentic AI is actually working</strong>
      <span>The three procurement workflows where 38–48% of organizations have deployed AI at scale — and the readiness gap most leaders walk into blind.</span>
    </li>
    <li>
      <strong>The 6 KPIs that earn CFO trust on day one</strong>
      <span>The metrics replacing "savings against last-paid-price" in modern procurement scorecards. Take these to your first 1:1.</span>
    </li>
    <li>
      <strong>The technology bar that's now non-negotiable</strong>
      <span>What 1-in-3 leaders require from their stack: human-in-the-loop checkpoints, configurable autonomy, S2P/ERP integration. Useful when IT asks what you actually need.</span>
    </li>
    <li>
      <strong>Direct quotes from peers who walked this path</strong>
      <span>CPOs and CFOs across financial services, manufacturing, transportation, and fintech. Anonymized, but candid.</span>
    </li>
  </ul>
</section>

<!-- PULL QUOTE -->
<div class="pull-quote">
  <div class="pull-quote-inner">
    <div class="qmark">"</div>
    <div class="q-content">
      <div class="intro-line">Advice from a peer who's done this before</div>
      <blockquote>Focus on the basics first. Don't get distracted by fancy tools. Get the data right, define the process, then let AI amplify it.</blockquote>
      <cite>— CFO, Manufacturing &amp; Materials, Germany. As interviewed by Forrester for this study.</cite>
    </div>
  </div>
</div>

<!-- AUDIENCE -->
<section class="audience-section">
  <div style="max-width: 1100px; margin: 0 auto; padding: 96px 40px;">
    <div class="lede-eyebrow">Who this is for</div>
    <h2 style="font-size: var(--fs-h2); font-weight: 700; color: var(--navy-900); margin: 0 0 20px; letter-spacing: -0.8px; line-height: 1.15;">If you've just stepped up, this is for you.</h2>
    <p style="font-size: 1.0625rem; line-height: 1.65; color: var(--ink-500); margin: 0 0 16px; max-width: 720px;">Promotions in procurement come in different shapes. The playbook adapts.</p>
    <div class="audience-grid">
      <div class="audience-card">
        <div class="num-badge">1</div>
        <h3>Newly Appointed CPOs</h3>
        <p>First time in the corner office. Mid-listening-tour. First board update is approaching. The team is watching what you do in the first quarter. The 30-60-90 framework is your cheat sheet.</p>
      </div>
      <div class="audience-card">
        <div class="num-badge">2</div>
        <h3>Newly Promoted VPs &amp; Directors</h3>
        <p>Stepped up from Director to VP, or Manager to Director. More category scope, more headcount, a bigger seat at cross-functional tables. The mandates section maps which capabilities matter at the new altitude.</p>
      </div>
      <div class="audience-card">
        <div class="num-badge">3</div>
        <h3>Lateral Hires Joining a New Company</h3>
        <p>New role, new org, new political map. Your first 90 days here are different from a promotion inside a familiar company — the diagnostic phase matters more, and the credibility moves are higher-stakes.</p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="body-section">
  <div class="lede-eyebrow">Quick questions</div>
  <h2>A few things before you claim it.</h2>

  <div class="faq-grid">
    <details class="faq">
      <summary>Why are you giving this away?</summary>
      <p>Because the procurement leaders we want to work with someday are the ones who are great at the job today. Helping you nail the first 90 days is a long-term play. The study is independent Forrester research — not a sales pitch dressed up as one.</p>
    </details>

    <details class="faq">
      <summary>Will Zycus sales call me?</summary>
      <p>Not unless you ask. You'll get the study and an occasional procurement-insight email. Sales outreach is opt-in only.</p>
    </details>

    <details class="faq">
      <summary>How fresh is the data?</summary>
      <p>The survey ran in January–February 2026 and was published in April 2026. It's the most current dataset on procurement leadership transitions and agentic AI adoption available right now.</p>
    </details>

    <details class="faq">
      <summary>I'm a Manager, not a Director or above. Should I still read it?</summary>
      <p>Absolutely. The 30-60-90 framework, the new-mandate map, and the AI deployment data apply at any altitude. If your next promotion is on the horizon, this is the briefing pack you want already in your bookmarks.</p>
    </details>

    <details class="faq">
      <summary>Do I need to be a Zycus customer?</summary>
      <p>No. Independent Forrester research, applies regardless of your current procurement stack.</p>
    </details>
  </div>
</section>

<!-- BOTTOM CTA -->
<section class="bottom-cta">
  <div class="bottom-cta-inner">
    <div>
      <div class="lede-eyebrow">One last thing</div>
      <h2>You earned access. Claim it before you go.</h2>
      <p>261 procurement leaders. 13 pages. The 30-60-90 framework, the AI readiness benchmarks, and the executive quotes that don't make it into press releases.</p>
      <div class="trust-line">Used by procurement leaders at Fortune 500 companies. Recognized by Gartner for the 4th consecutive year for Procure-to-Pay Suites.</div>
    </div>

    <div class="form-card-mini">
      <h3>Send Me the Playbook</h3>
      <div class="form-meta">Same study. Same instant access.</div>

      <?php echo do_shortcode('[gravityform id="424" title="false" description="false" ajax="true"]'); ?>

      <div class="micro-trust">Instant download  ·  No spam</div>
    </div>
  </div>
</section>

<!-- SHARE BLOCK -->
<section class="share-block">
  <div class="lede-eyebrow" style="text-align: center;">PAY IT FORWARD</div>
  <h2>Know someone else who just got promoted?</h2>
  <p>Procurement is small. Leaders moving up usually do it within a few months of each other. If a peer just stepped into a CPO, VP, or Director seat — send them the playbook. The study stays free, and the LinkedIn humblebrag is on us.</p>
  <div class="share-buttons">
    <a href="https://www.linkedin.com/sharing/share-offsite/?url=https://staging.zycus.com/campaigns/the-new-cpo-reality-first-90-days?utm_source=linkedin&utm_medium=share&utm_campaign=cpo-90-days"
       class="share-btn"
       target="_blank"
       rel="noopener noreferrer">
      <span class="icon">in</span> Share on LinkedIn
    </a>
    <a href="mailto:?subject=Saw%20you%20got%20the%20promotion%20%E2%80%94%20this%20helped%20me&body=Congrats%20on%20the%20new%20role.%0A%0AForrester%20surveyed%20261%20procurement%20leaders%20to%20map%20what%20actually%20works%20in%20the%20first%2090%20days%20of%20a%20new%20CPO%2FVP%2FDirector%20role.%2030-60-90%20framework%2C%20the%205%20mandates%20rewriting%20the%20job%2C%20and%20the%20KPIs%20that%20earn%20CFO%20trust%20on%20day%20one.%20Worth%2010%20minutes.%0A%0Ahttps%3A%2F%2Fwww.zycus.com%2Fcampaigns%2Fthe-new-cpo-reality-first-90-days%3Futm_source%3Demail%26utm_medium%3Dshare%26utm_campaign%3Dcpo-90-days"
       class="share-btn">
      <span class="icon">@</span> Email a Colleague
    </a>
    <a href="#"
       class="share-btn copy-link-btn"
       data-copy-url="https://staging.zycus.com/campaigns/the-new-cpo-reality-first-90-days?utm_source=copy&utm_medium=share&utm_campaign=cpo-90-days">
      <span class="icon">↗</span> <span class="label">Copy Link</span>
    </a>
  </div>
</section>

<!-- RELATED -->
<section class="related">
  <div class="related-inner">
    <h2>Keep Reading</h2>
    <div class="related-grid">
      <a class="related-card" href="/blog/agentic-ai/forrester-agentic-ai-procurement-cpo-survey">
        <div class="tag">AI in Procurement</div>
        <h4>Agentic AI in Procurement: What 261 CPOs Just Told Forrester</h4>
        <p>The AI deployment data, by use case.</p>
      </a>
      <a class="related-card" href="/blog/agentic-ai/forrester-why-procurement-too-slow-cpo-fix">
        <div class="tag">Procurement Operations</div>
        <h4>Why 67% of CPOs Say Procurement Is Too Slow</h4>
        <p>The speed-of-execution playbook.</p>
      </a>
      <a class="related-card" href="/blog/procurement-leaders/from-cost-center-to-strategic-engine-the-cpo-role">
        <div class="tag">Procurement Leadership</div>
        <h4>From Cost Center to Strategic Engine: The CPO Role in 2026</h4>
        <p>The 5 mandates rewriting the role.</p>
      </a>
    </div>
  </div>
</section>
<script>
  document.querySelectorAll('.copy-link-btn').forEach(function(btn) {
    btn.addEventListener('click', function(e) {
      e.preventDefault();
      var url = btn.getAttribute('data-copy-url');
      var label = btn.querySelector('.label');
      var original = label.textContent;
      var done = function() {
        label.textContent = 'Link copied';
        setTimeout(function() { label.textContent = original; }, 2000);
      };
      if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(url).then(done).catch(function() {
          fallbackCopy(url, done);
        });
      } else {
        fallbackCopy(url, done);
      }
    });
  });
  function fallbackCopy(text, done) {
    var ta = document.createElement('textarea');
    ta.value = text;
    ta.style.position = 'fixed';
    ta.style.opacity = '0';
    document.body.appendChild(ta);
    ta.select();
    try { document.execCommand('copy'); done(); } catch(_) {}
    document.body.removeChild(ta);
  }
</script>
<footer class="site-foot">
  © 2026 Zycus Inc. All rights reserved. | <a href="/privacy-policy">Privacy Policy </a>
  <p> Forrester® is trademarks of Forrester Research, Inc. The Opportunity Snapshot referenced was commissioned by Zycus and conducted by Forrester Consulting in April 2026.</p>
</footer>
<?php wp_footer(); ?>
</body>
</html>