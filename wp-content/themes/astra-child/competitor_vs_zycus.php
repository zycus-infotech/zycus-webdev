<?php
/*
Template Name: Competitor Vs Zycus
Description: Custom page template for  Competitor Vs Zycus
*/
?>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
// Disable WordPress emoji — stops it converting emojis to <img> tags
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');

// Capture wp_head and strip all CSS — keeps Rank Math meta intact
ob_start();
wp_head();
$head = ob_get_clean();

// Remove stylesheet link tags
$head = preg_replace('/<link[^>]+rel=["\']stylesheet["\'][^>]*\/?>/i', '', $head);
// Remove inline style blocks
$head = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $head);
// Remove emoji script tag specifically
$head = preg_replace('/<script[^>]*>.*?emoji.*?<\/script>/is', '', $head);

echo $head;
?>
<!--<title>The Agentic Procurement Summit 2026 | Zycus × The Hackett Group</title>-->
<!--<meta name="description" content="Join 3,000+ CPOs at The Agentic Procurement Summit 2026. The Hackett Group Agentic AI Adoption Index live reveal, Merlin platform demo, and your personal readiness score. Free. Global.">-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

<style>
  /* ====================================================================
     ZYCUS BRAND THEME - TCO Landing Page
     Tokens & typography aligned with zycus.com (Inter, blue palette).
     Replaces the prior editorial dark + Fraunces theme.
     ==================================================================== */
  :root {
    /* Brand palette - verified against Zycus AP Automation / SaaS LP standards */
    --blue: #0036B0;
    --blue-dark: #001a5e;
    --blue-mid: #2461db;
    --blue-light: #4a78f0;
    --blue-xlight: #f0f4ff;
    --teal: #00f3ff;
    --teal-dark: #0e8e75;
    --navy: #001a5e;
    --ink: #0a0e1f;
    --dark: #060D1A;

    --text: #1a2236;
    --text-soft: #4a5468;
    --text-muted: #6b7588;
    --text-on-dark: #ffffff;
    --text-on-dark-soft: rgba(255,255,255,0.78);
    --text-on-dark-muted: rgba(255,255,255,0.55);

    --bg: #ffffff;
    --bg-soft: #f7f9fc;
    --bg-blue-soft: #f0f4ff;
    --bg-grad: linear-gradient(135deg, #001a5e 0%, #0036B0 55%, #2461db 100%);
    --bg-grad-soft: linear-gradient(135deg, #f0f4ff 0%, #ffffff 100%);

    --line: #e2e8f0;
    --line-strong: #cbd5e1;
    --line-on-dark: rgba(255,255,255,0.14);
    --line-on-dark-strong: rgba(255,255,255,0.28);

    --shadow-sm: 0 2px 8px rgba(10, 14, 31, 0.05);
    --shadow: 0 8px 24px rgba(10, 14, 31, 0.08);
    --shadow-lg: 0 24px 60px rgba(10, 14, 31, 0.14);
    --shadow-blue: 0 12px 32px rgba(0, 54, 176, 0.18);

    --radius: 8px;
    --radius-lg: 16px;
    --radius-pill: 50px;
  }

  * { margin: 0; padding: 0; box-sizing: border-box; }
  html { scroll-behavior: smooth; }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    font-size: 16px;
    line-height: 1.6;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    overflow-x: hidden;
  }

  /* Display headings - replaces Fraunces serif treatment with Zycus Inter bold */
  .display {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    letter-spacing: -0.025em;
    line-height: 1.05;
    color: var(--navy);
  }
  .display em {
    font-style: normal;
    color: var(--blue);
    font-weight: 600;
  }
  /* On dark backgrounds */
  .hero .display, .roi .display, .final-cta .display { color: var(--text-on-dark); }
  .hero .display em, .roi .display em, .final-cta .display em { color: var(--teal); }

  /* Mono / eyebrow labels - Inter uppercase tracked, replaces JetBrains Mono */
  .mono {
    font-family: 'Inter', sans-serif;
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
  }

  .container {
    max-width: 1240px;
    margin: 0 auto;
    padding: 0 32px;
  }

  /* ============ NAV ============ */
  nav {
    position: fixed;
    top: 0; left: 0; right: 0;
    z-index: 100;
    padding: 16px 32px;
    background: rgba(255, 255, 255, 0.92);
    backdrop-filter: blur(16px);
    border-bottom: 1px solid var(--line);
  }
  nav .inner {
    max-width: 1240px;
    margin: 0 auto;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .logo {
    display: inline-block;
    line-height: 0;
  }
  .logo img {
    height: 32px;
    width: auto;
    display: block;
  }
  footer .logo img {
    filter: brightness(0) invert(1);
  }
  nav ul {
    display: flex;
    gap: 32px;
    list-style: none;
    align-items: center;
  }
  nav a {
    color: var(--text-soft);
    text-decoration: none;
    font-size: 0.92rem;
    font-weight: 500;
    transition: color 0.2s;
  }
.trust-logo {
  max-height: 40px;
  width: auto;
  max-width: 140px;
  object-fit: contain;
  /* Optional: if your background is dark and logos need to invert */
  /* filter: brightness(0) invert(1); */
  /* Optional: grayscale-on-rest, color-on-hover treatment */
  /* filter: grayscale(100%); opacity: 0.75; transition: 0.3s; */
}
.trust-item:hover .trust-logo {
  /* filter: grayscale(0); opacity: 1; */
}
  .nav-cta {
    background:#ffffff00;
    color:#001a5e !important;
    padding: 10px 22px;
    border-radius: var(--radius-pill);
    font-weight: 600;
    transition: all 0.2s;
    border: solid 2px #0036b0;
  }
  .nav-cta:hover {
    background: var(--navy);
    color: var(--text-on-dark) !important;
    transform: translateY(-1px);
    box-shadow: var(--shadow-blue);
  }


  /* ============ BUTTONS ============ */
  .btn-primary {
    display: inline-block;
    background: transparent;
    color: var(--blue);
    padding: 10px 25px;
    border: 2px solid var(--blue);
    border-radius: var(--radius-pill);
    font-weight: 600;
    font-size: 0.98rem;
    text-decoration: none;
    transition: all 0.25s;
  }
  .btn-primary:hover {
    background: var(--blue);
    color: var(--text-on-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-blue);
  }
  .btn-secondary {
    display: inline-block;
    background: transparent;
    color: var(--blue);
    padding: 14px 32px;
    border: 2px solid var(--blue);
    border-radius: var(--radius-pill);
    font-weight: 600;
    font-size: 0.98rem;
    text-decoration: none;
    transition: all 0.25s;
  }
  .btn-secondary:hover {
    background: var(--blue);
    color: var(--text-on-dark);
    transform: translateY(-2px);
    box-shadow: var(--shadow-blue);
  }
  /* Button variants on dark backgrounds */
  .hero .btn-primary, .roi .btn-primary, .final-cta .btn-primary {
    display: inline-block;
    background: transparent;
    color:#ffffff;
    padding: 12px 25px;
    border: 2px solid #ffffff;
    border-radius: var(--radius-pill);
    font-weight: 600;
    font-size: 0.98rem;
    text-decoration: none;
    transition: all 0.25s;
  }
  .hero .btn-primary:hover, .roi .btn-primary:hover, .final-cta .btn-primary:hover {
  background: #ffffff;;
  color: #0036b0;
  transform: translateY(-2px);
  box-shadow: var(--shadow-blue);
  }
  .hero .btn-secondary, .roi .btn-secondary, .final-cta .btn-secondary {
    color: #0036b0;
    border-color: var(--text-on-dark-soft);
  }
  .hero .btn-secondary:hover, .roi .btn-secondary:hover, .final-cta .btn-secondary:hover {
    background: #0036b0;
    color: var(--blue);
    border-color: var(--text-on-dark);
  }

  /* ============ HERO ============ */
  .hero {
    background: var(--bg-grad);
    color: var(--text-on-dark);
    padding: 180px 0 100px;
    position: relative;
    overflow: hidden;
  }
  /* Background video - sits behind the gradient overlay & content */
  .hero-video {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    z-index: 0;
    pointer-events: none;
  }
  /* Dark blue overlay tints the video so white text stays legible.
     Heavier on the left (where copy sits), lighter on the right
     (where the cityscape / video motion remains visible). */
  .hero-video-tint {
    position: absolute;
    inset: 0;
    z-index: 1;
    background:
      linear-gradient(95deg,
        rgba(0,15,55,0.92) 0%,
        rgba(0,26,94,0.82) 30%,
        rgba(0,40,130,0.55) 65%,
        rgba(0,54,176,0.30) 100%),
      linear-gradient(180deg, rgba(0,10,40,0.30) 0%, rgba(0,10,40,0) 60%);
    pointer-events: none;
  }
  .hero::before {
    content: '';
    position: absolute;
    inset: 0;
    z-index: 2;
    background-image:
      linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 60px 60px;
    pointer-events: none;
  }
  .hero::after {
    content: '';
    position: absolute;
    top: -10%; right: -15%;
    z-index: 2;
    width: 700px; height: 700px;
    background: radial-gradient(circle, rgba(21,193,159,0.22), transparent 60%);
    pointer-events: none;
  }
  .hero .container { position: relative; z-index: 3; }
  /* Honor user's reduced-motion preference */
  @media (prefers-reduced-motion: reduce) {
    .hero-video { display: none; }
  }
  .hero-eyebrow {
    color: var(--teal);
    margin-bottom: 24px;
    display: inline-block;
  }
  .hero h1.display {
    font-size: 60px;
    margin-bottom: 28px;
    max-width: 900px;
  }
  .hero-sub {
    font-size: 1.18rem;
    color: var(--text-on-dark-soft);
    max-width: 720px;
    line-height: 1.6;
    margin-bottom: 40px;
  }
  .hero-ctas {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 80px;
  }
  .hero-meta {
    margin-top: 40px;
    padding-top: 36px;
    border-top: 1px solid var(--line-on-dark);
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 32px;
  }
  .meta-item .num {
    font-family: 'Inter', sans-serif;
    font-size: 2.6rem;
    font-weight: 600;
    color: var(--teal);
    line-height: 1;
    margin-bottom: 10px;
    letter-spacing: -0.02em;
  }
  .meta-item .label {
    font-size: 0.92rem;
    color: var(--text-on-dark-soft);
    line-height: 1.45;
  }
  .meta-item .source {
    display: inline-block;
    margin-top: 12px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--teal);
    text-decoration: none;
    border-bottom: 1px solid rgba(21,193,159,0.4);
    padding-bottom: 2px;
    transition: all 0.2s;
  }
  .meta-item .source:hover { color: var(--text-on-dark); border-color: var(--text-on-dark); }

  /* ============ SECTION SHARED ============ */
  section { padding: 110px 0; position: relative; }
  .section-eyebrow {
    color: var(--blue);
    margin-bottom: 18px;
    display: inline-block;
  }
  .section-title {
    font-size: 45px !important;
    margin-bottom: 28px;
    max-width: 900px;
  }
  /* Proof / video-section title needs wider container to stay on 2 lines */
  .section-title.proof-title {
    max-width: 1100px;
    font-size: clamp(1.9rem, 3.6vw, 3.1rem);
  }
  /* Eyebrows on dark gradient sections need the teal accent for visibility */
  .hero .section-eyebrow,
  .roi .section-eyebrow,
  .final-cta .section-eyebrow,
  .hero .hero-eyebrow {
    color: var(--teal);
  }

  /* ============ PAIN / HIDDEN BILL ============ */
  .pain {
    background: var(--bg-soft);
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
  }
  .pain-intro {
    max-width: 1000px;
    margin-bottom: 56px;
  }
  .pain-intro p {
    font-size: 1.1rem;
    color: var(--text-soft);
    line-height: 1.6;
  }
  .invoice-stack {
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-sm);
    overflow: hidden;
  }
  .invoice-row {
    display: grid;
    grid-template-columns: 240px 1fr;
    gap: 0;
    border-bottom: 1px solid var(--line);
    transition: background 0.2s;
  }
  .invoice-row:hover { background: var(--bg-blue-soft); }
  .invoice-row:last-child { border-bottom: none; }
  .invoice-tag {
    background: var(--navy);
    color: var(--text-on-dark);
    padding: 28px 24px;
    display: flex;
    flex-direction: column;
    gap: 8px;
    justify-content: center;
  }
  .tag-num {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    color: var(--teal);
  }
  .tag-label {
    font-size: 1.05rem;
    font-weight: 700;
    color: var(--text-on-dark);
  }
  .invoice-line {
    padding: 28px 32px;
    display: grid;
    grid-template-columns: 180px 1fr;
    gap: 24px;
    align-items: center;
  }
  .invoice-charge {
    border-right: 1px solid var(--line);
    padding-right: 20px;
  }
  .charge-amount {
    font-size: 1.6rem;
    font-weight: 600;
    color: var(--blue);
    line-height: 1;
    letter-spacing: -0.02em;
  }
  .charge-label {
    font-size: 0.78rem;
    color: var(--text-muted);
    margin-top: 6px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    font-weight: 600;
  }
  .invoice-pitch {
    color: var(--text-soft);
    font-size: 1rem;
    line-height: 1.55;
  }
  .invoice-total-row {
    background: linear-gradient(90deg, var(--blue-xlight) 0%, var(--bg) 100%);
    padding: 28px 32px;
    display: flex;
    align-items: center;
    gap: 28px;
    border-top: 2px solid var(--blue);
  }
  .total-tag {
    background: var(--blue);
    color: var(--text-on-dark);
    padding: 8px 18px;
    border-radius: var(--radius-pill);
    font-size: 0.75rem;
    font-weight: 700;
    letter-spacing: 0.14em;
  }
  .total-amount {
    font-size: 1.15rem;
    font-weight: 700;
    color: var(--navy);
  }
  .pain-quote {
    margin-top: 56px;
    padding: 40px 44px;
    background: var(--bg);
    border-left: 4px solid var(--blue);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
  }
  .pain-quote blockquote {
    font-size: 1.4rem;
    font-weight: 600;
    color: var(--navy);
    line-height: 1.45;
    margin-bottom: 22px;
  }
  .hashtag-row {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .hashtag-cross {
    font-weight: 700;
    color: var(--text-muted);
    text-decoration: line-through;
    font-size: 0.95rem;
  }
  .hashtag-arrow {
    font-size: 0.78rem;
    color: var(--text-muted);
    text-transform: uppercase;
    font-weight: 600;
    letter-spacing: 0.1em;
  }
  .hashtag-real {
    background: var(--blue);
    color: var(--text-on-dark);
    padding: 6px 16px;
    border-radius: var(--radius-pill);
    font-weight: 700;
    font-size: 0.9rem;
  }
  .pain-quote cite {
    font-style: normal;
    font-size: 0.82rem;
    color: var(--text-muted);
  }

  /* ============ RECEIPT - TCO ============ */
  .receipt { background: var(--bg); }
  .receipt-pair {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 28px;
    margin-top: 56px;
  }
  .receipt-card {
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    padding: 36px 36px 32px;
    box-shadow: var(--shadow-sm);
    transition: box-shadow 0.3s, transform 0.3s;
    position: relative;
  }
  .receipt-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); }
  .receipt-card.actual { border-top: 4px solid var(--text-muted); }
  .receipt-card.thought { border-top: 4px solid var(--blue); }
  .receipt-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 18px;
    margin-bottom: 18px;
    border-bottom: 1px solid var(--line);
  }
  .receipt-stamp-tag {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    color: var(--text-muted);
  }
  .receipt-card.thought .receipt-stamp-tag { color: var(--blue); }
  .stamp {
    background: var(--bg-soft);
    color: var(--text-soft);
    padding: 6px 14px;
    border-radius: var(--radius-pill);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
  }
  .receipt-card.thought .stamp { background: var(--blue-xlight); color: var(--blue); }
  .receipt-line {
    display: flex;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px dashed var(--line);
    font-size: 0.95rem;
    color: var(--text-soft);
  }
  .receipt-line .label { color: var(--text-soft); }
  .receipt-line .num { font-weight: 700; color: var(--navy); font-variant-numeric: tabular-nums; }
  .receipt-line .sub { display: block; color: var(--text-muted); font-size: 0.78rem; font-weight: 500; padding-bottom:10px; }
  .receipt-total {
    margin-top: 18px;
    padding-top: 18px;
    border-top: 2px solid var(--navy);
    display: flex;
    justify-content: space-between;
    align-items: baseline;
  }
  .receipt-total .label {
    font-size: 0.78rem;
    text-transform: uppercase;
    font-weight: 700;
    letter-spacing: 0.12em;
    color: var(--navy);
  }
  .receipt-total .num {
    font-size: 1.8rem;
    font-weight: 600;
    color: var(--navy);
    letter-spacing: -0.02em;
  }
  .receipt-card.thought .receipt-total .num { color: var(--blue); }
  .receipt-footer-tag {
    margin-top: 14px;
    font-size: 0.82rem;
    color: var(--text-muted);
  }
  .delta-pill {
    margin: 40px auto 0;
    background: var(--blue);
    color: var(--text-on-dark);
    padding: 18px 36px;
    border-radius: var(--radius-pill);
    text-align: center;
    max-width: 540px;
    font-weight: 700;
    font-size: 1.05rem;
    box-shadow: var(--shadow-blue);
  }
  .delta-note {
    text-align: center;
    margin-top: 14px;
    font-size: 0.85rem;
    color: var(--text-muted);
  }
  .muted { color: var(--text-muted); }

  /* ============ ROOT CAUSE ============ */
  .root-cause {
    background: var(--bg-blue-soft);
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
  }
  .root-cause .display { color: var(--navy); }

  /* Highlighter marker effect for emphasis on key sentences */
  .hl-marker {
    background: linear-gradient(180deg, transparent 60%, rgba(36, 97, 219, 0.22) 60%);
    color: var(--navy);
    font-weight: 600;
    padding: 0 2px;
    box-decoration-break: clone;
    -webkit-box-decoration-break: clone;
  }
  /* Dark-background variant - for hero, ROI, final CTA sections */
  .hl-marker-dark {
    background: linear-gradient(180deg, transparent 55%, rgba(21, 193, 159, 0.30) 55%);
    color: #fff;
    font-weight: 600;
    padding: 0 3px;
    box-decoration-break: clone;
    -webkit-box-decoration-break: clone;
  }
  .root-cause p {
    font-size: 1.15rem;
    color: var(--text-soft);
    line-height: 1.65;
    max-width: 820px;
    margin-bottom: 20px;
  }
  .root-cause em {
    font-style: normal;
    color: var(--blue);
    font-weight: 700;
  }
  .key {
    font-weight: 700;
    color: var(--navy);
  }

/* ── BOFU-style coverflow carousel (ported from BOFU Transport) ── */
.carousel-stage {
  position: relative;
  width: 100%;
  max-width: 860px;
  height: 250px;
  margin: 80px auto 0;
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
.c-dot.active { background: var(--blue); width: 28px; }
.carousel-cta {
  margin: 2rem auto 0;
  background: var(--blue);
  color: #ffffff;
  font-family: 'Inter', sans-serif;
  font-size: .95rem; font-weight: 700;
  padding: .95rem 2.25rem;
  border-radius: 50px;
  border: none; cursor: pointer;
  display: block;
  width: fit-content;
  text-decoration: none;
  box-shadow: 0 6px 24px rgba(0,54,176,0.3);
  transition: transform .2s, box-shadow .2s, background .2s;
  letter-spacing: .01em;
}
.carousel-cta:hover {
  background: var(--navy);
  transform: translateY(-2px);
  box-shadow: 0 10px 32px rgba(0,54,176,0.4);
  text-decoration: none;
  color: #fff;
}

/* Mobile carousel adjustments */
@media (max-width: 768px) {
  .carousel-stage { height: 300px; perspective: 900px; max-width: 100%; }
  .c-card { width: 190px; }
  .c-card[data-pos="0"]  { transform: translateX(0) scale(1) rotateY(0deg) translateZ(50px); }
  .c-card[data-pos="1"]  { transform: translateX(155px) scale(.72) rotateY(-20deg) translateZ(0); }
  .c-card[data-pos="2"]  { transform: translateX(260px) scale(.56) rotateY(-28deg) translateZ(-30px); opacity:.35; }
  .c-card[data-pos="-1"] { transform: translateX(-155px) scale(.72) rotateY(20deg) translateZ(0); }
  .c-card[data-pos="-2"] { transform: translateX(-260px) scale(.56) rotateY(28deg) translateZ(-30px); opacity:.35; }
  .carousel-cta { font-size: .85rem; padding: .85rem 1.6rem; }
}
@media (max-width: 480px) {
  .carousel-stage { height: 260px; }
  .c-card { width: 155px; }
  .c-card[data-pos="1"]  { transform: translateX(120px) scale(.68) rotateY(-18deg); }
  .c-card[data-pos="2"]  { transform: translateX(200px) scale(.52) rotateY(-26deg); opacity:.25; }
  .c-card[data-pos="-1"] { transform: translateX(-120px) scale(.68) rotateY(18deg); }
  .c-card[data-pos="-2"] { transform: translateX(-200px) scale(.52) rotateY(26deg); opacity:.25; }
}
  /* ============ TRUTH / NPS ============ */
  .truth { background: var(--bg); }
  .truth .container { text-align: center; }
  .truth-intro {
    max-width: 720px;
    margin: 24px auto 0;
    color: var(--text-soft);
    font-size: 1.05rem;
    line-height: 1.65;
    text-align: center;
  }
  .truth-mega {
    text-align: center;
    margin-bottom: 0;
  }
  .truth-hashtag-frame {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 20px;
    padding: 48px 56px;
    margin-bottom: 56px;
    background: var(--bg-soft);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    text-align: center;
    max-width: 920px;
  }
  .truth-hashtag-pair {
    display: flex;
    align-items: center;
    gap: 28px;
    flex-wrap: wrap;
    justify-content: center;
  }
  .truth-hash {
    font-size: 1.6rem;
    font-weight: 600;
    letter-spacing: -0.02em;
  }
  .truth-hash-loved { color: var(--blue); }
  .truth-hash-locked { color: var(--text-muted); text-decoration: line-through; }
  .truth-hash-vs {
    font-size: 0.82rem;
    text-transform: uppercase;
    color: var(--text-muted);
    font-weight: 700;
    letter-spacing: 0.12em;
  }
  .nps-board {
    display: grid;
    grid-template-columns: 1fr auto 1fr;
    gap: 0;
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    overflow: hidden;
    background: var(--bg);
    box-shadow: var(--shadow-sm);
    text-align: left; /* reset to allow per-card centering control */
  }
  .nps-card {
    padding: 44px 36px;
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
  }
  .nps-card.nps-loved { background: linear-gradient(135deg, var(--bg-blue-soft) 0%, var(--bg) 100%); }
  .nps-card.nps-locked { background: var(--bg-soft); }
  .nps-divider {
    width: 1px;
    background: var(--line);
  }
  .nps-card-tag {
    display: inline-block;
    padding: 6px 14px;
    border-radius: var(--radius-pill);
    font-size: 0.78rem;
    font-weight: 700;
    margin-bottom: 16px;
    letter-spacing: 0.04em;
  }
  .nps-loved .nps-card-tag { background: var(--blue); color: var(--text-on-dark); }
  .nps-locked .nps-card-tag { background: var(--text-muted); color: var(--text-on-dark); }
  .nps-card-who {
    font-size: 0.8rem;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    color: var(--text-muted);
    margin-bottom: 16px;
    font-weight: 600;
  }
  .nps-card-score {
    font-size: 4rem;
    font-weight: 600;
    line-height: 1;
    letter-spacing: -0.04em;
    margin-bottom: 18px;
  }
  .nps-loved .nps-card-score { color: var(--blue); }
  .nps-locked .nps-card-score { color: var(--text-muted); }
  .nps-card-meaning {
    font-size: 1rem;
    color: var(--text-soft);
    line-height: 1.55;
    max-width: 360px;
  }
  .nps-source-bar {
    margin-top: 28px;
    text-align: center;
    font-size: 0.85rem;
    color: var(--text-muted);
  }
  .nps-source-bar a { color: var(--blue); text-decoration: none; font-weight: 600; }
  .nps-source-bar a:hover { text-decoration: underline; }

  /* ============ PROOF ============ */
  .proof { background: var(--bg-soft); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
  .proof-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
    margin-top: 56px;
  }
  .proof-card {
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    padding: 32px 28px;
    box-shadow: var(--shadow-sm);
    transition: box-shadow 0.3s, transform 0.3s;
  }
  .proof-card:hover { box-shadow: var(--shadow-lg); transform: translateY(-4px); }
  .proof-card .stat {
    font-size: 2.2rem;
    font-weight: 600;
    color: var(--blue);
    line-height: 1;
    letter-spacing: -0.02em;
    margin-bottom: 8px;
  }
  .proof-card .stat-label {
    font-size: 0.78rem;
    color: var(--blue);
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.12em;
    margin-bottom: 16px;
  }
  .proof-card p {
    font-size: 0.96rem;
    color: var(--text-soft);
    line-height: 1.6;
  }

  /* ============ VIDEO SECTION ============ */
  .video-section { background: var(--bg); }
  .video-wrapper {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 48px;
    margin-top: 56px;
    align-items: center;
  }
  .video-side {}
  .video-embed {
    position: relative;
    aspect-ratio: 16/9;
    background: var(--navy);
    border-radius: var(--radius-lg);
    overflow: hidden;
    cursor: pointer;
    box-shadow: var(--shadow-lg);
  }
  .video-placeholder {
    position: absolute;
    inset: 0;
    background-color: var(--navy);
    background-size: cover;
    background-position: center;
    display: flex;
        background-repeat: no-repeat;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 20px;
    color: var(--text-on-dark);
  }
  /* Subtle scrim so the play button reads on any thumbnail */
  .video-placeholder::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(circle at center, rgba(0,15,55,0.45) 0%, rgba(0,15,55,0.20) 35%, transparent 65%);
    pointer-events: none;
  }
  .video-play {
    width: 88px; height: 88px;
    border-radius: 50%;
    background: var(--text-on-dark);
    color: var(--blue);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform 0.2s;
    box-shadow: 0 12px 40px rgba(0,15,55,0.35), 0 0 0 8px rgba(255,255,255,0.12);
    position: relative;
    z-index: 2;
  }
  .video-play::after {
    content: '';
    width: 0; height: 0;
    border-left: 22px solid var(--blue);
    border-top: 13px solid transparent;
    border-bottom: 13px solid transparent;
    margin-left: 6px; /* optical centering of triangle */
  }
  .video-embed:hover .video-play { transform: scale(1.08); }
  .video-caption {
    position: absolute;
    bottom: 16px;
    right: 16px;
    background: rgba(0,15,55,0.75);
    color: var(--text-on-dark);
    padding: 6px 14px;
    border-radius: var(--radius-pill);
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    backdrop-filter: blur(6px);
    z-index: 2;
  }
  .video-meta {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }
  .video-meta-item {
    padding: 16px 20px;
    background: var(--bg-soft);
    border-left: 3px solid var(--blue);
    border-radius: 0 var(--radius) var(--radius) 0;
    font-size: 0.95rem;
    color: var(--text-soft);
  }
  .video-meta-item strong { color: var(--navy); display: block; margin-bottom: 4px; }

  /* ============ CUSTOMER PROOF GRID ============ */
  .video-section { background: var(--bg); }
  .proof-block {
    margin-top: 56px;
    display: grid;
    grid-template-columns: 1.05fr 1fr;
    gap: 24px;
  }
  .proof-block .video-embed {
        width: 106%;
    height: auto;
    min-height: 360px;
    aspect-ratio: auto;
  }
  
  .proof-block .video-embed {
  aspect-ratio: 16 / 9;
  min-height: 0;
  height: auto;
  overflow: hidden;
}
.proof-block .video-embed .dyntube-frame {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  border: 0;
  display: block;
}
  .proof-stack {
        margin-left: 30px;
    display: flex;
    flex-direction: column;
    gap: 11px;
    width: 94%;
  }
  .proof-card-cs {
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    padding: 10px 20px;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .proof-card-cs:hover {
    border-color: var(--blue);
    box-shadow: var(--shadow);
    transform: translateY(-2px);
  }
  .proof-card-cs .pc-customer {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--blue);
  }
  .proof-card-cs .pc-title {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 18px;
    line-height: 1.25;
    letter-spacing: -0.01em;
    color: var(--navy);
    margin: 4px 0 0px;
  }
  .proof-card-cs .pc-row {
    font-size: 0.94rem;
    line-height: 1.55;
    color: var(--text-soft);
  }
  .proof-card-cs .pc-row strong {
    color: var(--navy);
    font-weight: 700;
  }
  .proof-card-cs .pc-link {
    margin-top: auto;
    padding-top: 0px;
    font-size: 0.88rem;
    font-weight: 700;
    color: var(--blue);
    text-decoration: none;
    align-self: flex-start;
  }
  .proof-card-cs .pc-link::after {
    content: ' \2192';
    transition: transform 0.2s;
    display: inline-block;
  }
  .proof-card-cs .pc-link:hover { color: var(--navy); }
  .proof-card-cs .pc-link:hover::after { transform: translateX(3px); }
  .proof-card-wide {
    grid-column: 1 / -1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    padding: 28px 36px;
  }
  .proof-card-wide .pc-left {
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .proof-card-wide .pc-right {
    display: flex;
    flex-direction: column;
    gap: 8px;
    justify-content: space-between;
  }

  @media (max-width: 900px) {
    .proof-block { grid-template-columns: 1fr; }
    .proof-block .video-embed { min-height: 280px; }
    .proof-card-wide { grid-template-columns: 1fr; padding: 24px 28px; }
  }

  /* ============ ANALYST CAROUSEL ============ */
  .analyst {
    background: var(--bg-soft);
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    overflow: hidden;
  }
  .analyst .section-title { color: var(--navy); max-width: 1100px; }
  .analyst-intro {
    max-width: 850px;
    color: var(--text-soft);
    font-size: 1.1rem;
    margin-bottom: 24px;
    line-height: 1.6;
  }

  .badge-stage {
    position: relative;
    margin: 80px auto 32px;
    height: 380px;
    perspective: 1400px;
    perspective-origin: 50% 50%;
  }
  .badge-track {
    position: relative;
    width: 100%;
    height: 100%;
    transform-style: preserve-3d;
  }
  .badge-card {
    position: absolute;
    top: 50%; left: 50%;
    width: 280px; height: 320px;
    margin: -160px 0 0 -140px;
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-lg);
    transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1),
                filter 0.7s ease;
    cursor: pointer;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 32px 24px;
    text-align: center;
    backface-visibility: hidden;
  }
  .badge-card[data-pos="center"]   { transform: translate3d(0, 0, 80px) rotateY(0); opacity: 1; z-index: 5; }
  .badge-card[data-pos="left-1"]   { transform: translate3d(-220px, 0, 0) rotateY(35deg) scale(0.82); opacity: 0.55; z-index: 4; filter: saturate(0.85); }
  .badge-card[data-pos="right-1"]  { transform: translate3d(220px, 0, 0) rotateY(-35deg) scale(0.82); opacity: 0.55; z-index: 4; filter: saturate(0.85); }
  .badge-card[data-pos="left-2"]   { transform: translate3d(-380px, 0, -120px) rotateY(45deg) scale(0.65); opacity: 0.22; z-index: 3; filter: saturate(0.6); }
  .badge-card[data-pos="right-2"]  { transform: translate3d(380px, 0, -120px) rotateY(-45deg) scale(0.65); opacity: 0.22; z-index: 3; filter: saturate(0.6); }
  .badge-card[data-pos="hidden"]   { transform: translate3d(0, 0, -300px) scale(0.4); opacity: 0; pointer-events: none; }

  .badge-firm {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    letter-spacing: -0.01em;
    font-size: 1.4rem;
    line-height: 1;
    margin-bottom: 6px;
  }
  .badge-firm sup { font-size: 0.55em; vertical-align: super; opacity: 0.7; margin-left: 2px; }
  .badge-product {
    font-size: 0.78rem;
    font-weight: 500;
    opacity: 0.85;
    margin-bottom: 28px;
    line-height: 1.4;
  }
  .badge-tier {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 2.4rem;
    line-height: 1;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    margin-bottom: 20px;
  }
  .badge-tier.small { font-size: 1.5rem; line-height: 1.1; }
  .badge-context {
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    opacity: 0.7;
    line-height: 1.4;
    max-width: 200px;
  }
  .badge-year {
    margin-top: 20px;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.18em;
    opacity: 0.6;
  }
  .badge-laurel {
    width: 64px; height: 4px;
    background: currentColor;
    opacity: 0.4;
    margin: 0 auto 18px;
    position: relative;
  }
  .badge-laurel::before, .badge-laurel::after {
    content: '';
    position: absolute;
    top: -6px;
    width: 16px; height: 16px;
    border: 2px solid currentColor;
    border-radius: 50%;
    background: transparent;
  }
  .badge-laurel::before { left: -8px; }
  .badge-laurel::after { right: -8px; }

  .badge-card.bc-gartner-mq {
    background: linear-gradient(155deg, var(--blue-mid) 0%, var(--blue) 50%, var(--navy) 100%);
    color: #fff;
  }
  .badge-card.bc-gartner-mq .badge-tier { color: #f5d684; }
  .badge-card.bc-idc {
    background: linear-gradient(160deg, #2a4365 0%, var(--navy) 100%);
    color: #fff;
  }
  .badge-card.bc-idc .badge-tier { color: #fff; }
  .badge-card.bc-peer {
    background: radial-gradient(circle at 50% 30%, #1a1a2e 0%, #0a0a1f 100%);
    color: #f5f7fa;
    border: 2px solid #d4a655;
  }
  .badge-card.bc-peer .badge-firm,
  .badge-card.bc-peer .badge-tier { color: #d4a655; }
  .badge-card.bc-peer .badge-laurel { color: #d4a655; }
  .badge-card.bc-forrester {
    background: linear-gradient(155deg, #d8e3ee 0%, #b9cad9 100%);
    color: var(--navy);
  }
  .badge-card.bc-forrester .badge-tier { color: var(--navy); }

  .badge-controls {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 28px;
    margin-top: 16px;
  }
  .badge-arrow {
    width: 44px; height: 44px;
    border-radius: 50%;
    border: 1px solid var(--line-strong);
    background: var(--bg);
    color: var(--blue);
    font-size: 1.2rem;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.25s ease;
    font-weight: 600;
  }
  .badge-arrow:hover {
    background: var(--blue);
    color: var(--text-on-dark);
    border-color: var(--blue);
    transform: translateY(-1px);
    box-shadow: var(--shadow-blue);
  }
  .badge-dots {
    display: flex;
    gap: 10px;
    align-items: center;
  }
  .badge-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--line-strong);
    border: none;
    cursor: pointer;
    padding: 0;
    transition: all 0.3s ease;
  }
  .badge-dot.active {
    width: 28px;
    border-radius: 4px;
    background: var(--blue);
  }

  .analyst-cta-row {
    margin-top: 56px;
    display: flex;
    justify-content: center;
    flex-direction: column;
    align-items: center;
    gap: 14px;
  }
  .analyst-cta-foot {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-muted);
  }

  /* ============ ADVANTAGE - 3 PILLARS ============ */
  .advantage {
    background: var(--bg);
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
  }
  .advantage-intro {
    max-width: 740px;
    margin-bottom: 56px;
  }
  .advantage-intro p {
    font-size: 1.1rem;
    color: var(--text-soft);
    line-height: 1.6;
  }
  .advantage-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
  }
  .advantage-card {
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    padding: 36px 32px 28px;
    box-shadow: var(--shadow-sm);
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
    gap: 18px;
  }
  .advantage-card:hover {
    box-shadow: var(--shadow-lg);
    transform: translateY(-4px);
    border-color: var(--blue);
  }
  .advantage-num {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--blue);
    display: flex;
    align-items: center;
    gap: 14px;
  }
  .advantage-num::before {
    content: '';
    width: 28px; height: 2px;
    background: var(--blue);
  }
  .advantage-card h3 {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 1.55rem;
    line-height: 1.2;
    letter-spacing: -0.02em;
    color: var(--navy);
  }
  .advantage-card h3 em {
    font-style: normal;
    color: var(--blue);
    font-weight: 600;
  }
  .advantage-card p {
    font-size: 0.96rem;
    line-height: 1.6;
    color: var(--text-soft);
  }
  .advantage-card .advantage-tieback {
    margin-top: auto;
    padding-top: 20px;
    border-top: 1px solid var(--line);
    font-size: 0.74rem;
    font-weight: 700;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--blue);
  }
  .advantage-card .advantage-tieback a {
    color: inherit;
    text-decoration: none;
    border-bottom: 1px solid var(--blue);
    padding-bottom: 1px;
  }
  .advantage-card .advantage-tieback a:hover { color:#0036b0; border-color: var(--teal); }

  /* ============ HEAD-TO-HEAD vs IVALUA ============ */
  .vs-ivalua {
    background: var(--bg-soft);
    border-top: 1px solid var(--line);
    border-bottom: 1px solid var(--line);
    position: relative;
  }
  .vs-ivalua p { color: var(--text-soft); }
  .arch-table {
    margin-top: 56px;
    background: var(--bg);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    overflow: hidden;
    box-shadow: var(--shadow-sm);
  }
  .arch-header-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    background: var(--navy);
    color: var(--text-on-dark);
  }
  .arch-moniker-head {}
  .arch-legacy-head, .arch-modern-head {
    padding: 24px 28px;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .arch-modern-head {
    background: var(--blue);
    border-left: 1px solid var(--line-on-dark);
  }
  .arch-tag {
    display: inline-block;
    padding: 4px 14px;
    border-radius: var(--radius-pill);
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    width: fit-content;
  }
   /* Hide GF anti-spam honeypot / validation field */
  .demo-form .gform_validation_container,
  .demo-form .gfield_visibility_hidden,
  .demo-form .gform_wrapper .gform_validation_container,
  .demo-form input[name*="gform_target_page_number"],
  .demo-form li.gform_validation_container {
    display: none !important;
    position: absolute !important;
    left: -9999px !important;
  }
  .legacy-tag { background: rgba(255,255,255,0.18); color: var(--text-on-dark); }
  .modern-tag { background: var(--teal); color: #000000; }
  .arch-headline {
    font-size: 0.92rem;
    color: var(--text-on-dark-soft);
    font-weight: 500;
  }
  .arch-headline strong {
    font-weight: 600;
    color: var(--text-on-dark);
    margin-left: 4px;
  }
  .arch-data-row {
    display: grid;
    grid-template-columns: 1fr 1fr 1fr;
    border-top: 1px solid var(--line);
  }
  .arch-data-row:nth-child(even) { background: var(--bg-soft); }
  .arch-moniker {
    padding: 22px 28px;
    font-weight: 600;
    color: var(--navy);
    font-size: 1rem;
    display: flex;
    align-items: center;
  }
  .arch-legacy, .arch-modern {
    padding: 22px 28px;
    display: flex;
    align-items: baseline;
    gap: 10px;
    border-left: 1px solid var(--line);
  }
  .arch-modern { background: var(--blue-xlight); }
  .arch-data-row:nth-child(even) .arch-modern { background: rgba(0,54,176,0.08); }
  .vs-score {
    font-family: 'Inter', sans-serif;
    font-size: 2.2rem;
    font-weight: 600;
    line-height: 1;
    letter-spacing: -0.02em;
  }
  .arch-modern .vs-score { color: var(--blue); }
  .arch-legacy .vs-score { color: #F58220; }
  .vs-score-meta {
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--text-muted);
  }

  /* ====== Legacy column theming - applies to ALL comparison tables.
     Deep navy header + orange accent column. Distinguishes the "legacy suite"
     side from the Zycus side (blue) in any vs-style comparison. ====== */
  .arch-legacy-head { background: #1B2C56; }
  .legacy-tag {
    background: #F58220;
    color: #fff;
  }
  .arch-legacy { background: rgba(245,130,32,0.05); }
  .arch-data-row:nth-child(even) .arch-legacy { background: rgba(245,130,32,0.10); }

  .vs-quotes {
    margin-top: 56px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 24px;
  }
  .vs-quote {
    background: var(--bg);
    border: 1px solid var(--line);
    border-left: 4px solid var(--blue);
    border-radius: var(--radius);
    padding: 32px 30px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    box-shadow: var(--shadow-sm);
  }
  .vs-quote p {
    font-size: 1.08rem;
    line-height: 1.5;
    color: var(--navy);
    font-weight: 500;
  }
  .vs-quote cite {
    font-style: normal;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--blue);
  }

  .vs-wins {
    margin-top: 64px;
    padding: 40px 0 16px;
    border-top: 1px solid var(--line);
  }
  .vs-wins-eyebrow {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--blue);
    margin-bottom: 24px;
  }
  .vs-wins-roster {
    display: flex;
    flex-wrap: wrap;
    align-items: baseline;
    gap: 20px 32px;
  }
  .vs-wins-roster .win {
    font-family: 'Inter', sans-serif;
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--navy);
    line-height: 1;
    letter-spacing: -0.02em;
    position: relative;
  }
  .vs-wins-roster .win-replaced::after {
    content: '*';
    color: var(--teal);
    margin-left: 2px;
    font-size: 1.1rem;
    vertical-align: super;
    line-height: 0;
  }
  .vs-wins-foot {
    margin-top: 18px;
    font-size: 0.82rem;
    color: var(--text-muted);
  }
  .vs-wins-foot strong { color: var(--teal); }

/* ====== TRUSTED BY logo strip — marquee loop ====== */
.trusted {
  background: var(--bg);
  padding: 56px 0 52px;
  border-bottom: 1px solid var(--line);
}
.trusted-eyebrow {
  font-size: 0.78rem;
  font-weight: 700;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--blue);
  margin-bottom: 32px;
  text-align: center;
}
/* Viewport mask — clips the moving track + soft fade edges */
.logo-marquee {
  position: relative;
  overflow: hidden;
  width: 100%;
  -webkit-mask-image: linear-gradient(90deg, transparent 0, #000 8%, #000 92%, transparent 100%);
          mask-image: linear-gradient(90deg, transparent 0, #000 8%, #000 92%, transparent 100%);
}
/* The moving track holds TWO identical sets of logos back-to-back.
   It scrolls left by exactly 50% — the moment set A fully exits,
   set B is in the same spot, so the loop is seamless. */
.logo-track {
  display: flex;
  flex-wrap: nowrap;
  width: max-content;
  animation: logo-scroll 38s linear infinite;
}
.logo-track:hover { animation-play-state: paused; }
@keyframes logo-scroll {
  from { transform: translateX(0); }
  to   { transform: translateX(-50%); }
}
.trust-item {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  height: 44px;
  flex: 0 0 auto;
  padding: 0 36px;
}
/* Separator dot between each logo item */
.trust-item + .trust-item::before {
  content: '';
  position: absolute;
  left: 0;
  top: 50%;
  transform: translateY(-50%);
  width: 4px;
  height: 4px;
  border-radius: 50%;
  background: var(--line-strong);
}
.trust-logo {
  height: 100%;
  max-height: 44px;
  width: auto;
  max-width: 160px;
  object-fit: contain;
  transition: filter 0.3s ease, opacity 0.3s ease;
}
.trust-item:hover .trust-logo {
  filter: grayscale(0%) opacity(1);
}
.trust-item.replaced::after {
  content: '*';
  position: absolute;
  top: -4px;
  right: 22px;
  color: var(--teal);
  font-size: 0.95rem;
  font-weight: 600;
  line-height: 1;
}
.trusted-foot {
  margin-top: 28px;
  text-align: center;
  font-size: 0.82rem;
  color: var(--text-muted);
}
.trusted-foot strong { color: var(--teal); }
@media (prefers-reduced-motion: reduce) {
  .logo-track { animation: none; }
  .logo-marquee {
    overflow-x: auto;
    -webkit-mask-image: none;
            mask-image: none;
  }
}
@media (max-width: 900px) {
  .trust-item { height: 36px; padding: 0 24px; }
  .trust-logo { max-height: 32px; max-width: 110px; }
  .logo-track { animation-duration: 28s; }
}

  .vs-pull {
    margin-top: 40px;
    padding: 32px 36px;
    border-left: 4px solid var(--blue);
    background: var(--bg);
    border-radius: 0 var(--radius) var(--radius) 0;
    box-shadow: var(--shadow);
  }
  .vs-pull p {
    font-size: 1.3rem;
    font-weight: 600;
    line-height: 1.4;
    color: var(--navy);
  }
  .vs-pull cite {
    display: block;
    margin-top: 14px;
    font-style: normal;
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--blue);
  }

  /* ============ ROI CTA ============ */
  .roi {
    background: var(--bg-grad);
    color: var(--text-on-dark);
    position: relative;
    overflow: hidden;
  }
  .roi::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 60px 60px;
    pointer-events: none;
  }
  .roi .container { position: relative; z-index: 2; }
  .roi-card {
    background: rgba(255, 255, 255, 0.06);
    border: 1px solid var(--line-on-dark);
    border-radius: var(--radius-lg);
    padding: 64px;
    display: grid;
    grid-template-columns: 1.3fr 1fr;
    gap: 56px;
    align-items: center;
    backdrop-filter: blur(10px);
  }
  .roi-side h2 {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 2.4rem;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--text-on-dark);
    margin-bottom: 24px;
  }
  .roi-side h2 em {
    font-style: normal;
    color: var(--teal);
  }
  .roi-side p {
    font-size: 1.05rem;
    color: var(--text-on-dark-soft);
    line-height: 1.6;
    margin-bottom: 24px;
  }
  .roi-features {
    list-style: none;
    margin-bottom: 32px;
  }
  .roi-features li {
    padding: 10px 0 10px 28px;
    color: var(--text-on-dark-soft);
    position: relative;
    font-size: 0.96rem;
  }
  .roi-features li::before {
    content: '✓';
    position: absolute;
    left: 0;
    color: var(--teal);
    font-weight: 600;
  }
  .roi-visual {
    text-align: center;
    padding: 32px;
    background: rgba(255, 255, 255, 0.06);
    border-radius: var(--radius-lg);
    border: 1px solid var(--line-on-dark);
  }
  .roi-big {
    font-family: 'Inter', sans-serif;
    font-size: 5.5rem;
    font-weight: 600;
    color: var(--teal);
    line-height: 1;
    letter-spacing: -0.04em;
    margin-bottom: 8px;
  }
  .roi-big-sub {
    font-size: 0.92rem;
    color: var(--text-on-dark-soft);
    margin-bottom: 28px;
    line-height: 1.45;
  }
  .roi-bullets {
    text-align: left;
    border-top: 1px solid var(--line-on-dark);
    padding-top: 20px;
  }
  .roi-bullet-line {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    font-size: 0.9rem;
    border-bottom: 1px dashed var(--line-on-dark);
    color: var(--text-on-dark-soft);
  }
  .roi-bullet-line:last-child { border-bottom: none; }
  .roi-bullet-line span:last-child {
    font-weight: 600;
    color: var(--teal);
  }

  /* ============ DEMO FORM ============ */
  .demo { background: var(--bg); }
  .demo-grid {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    gap: 56px;
    margin-top: 32px;
    align-items: start;
  }
  .demo-side h2 {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: 2.4rem;
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--navy);
    margin-bottom: 24px;
  }
  .demo-side h2 em { font-style: normal; color: var(--blue); }
  .demo-side p {
    color: var(--text-soft);
    margin-bottom: 28px;
    font-size: 1.05rem;
    line-height: 1.6;
  }
  .demo-list {
    list-style: none;
  }
  .demo-list li {
    padding: 12px 0 12px 28px;
    color: var(--text-soft);
    position: relative;
    font-size: 0.96rem;
    border-bottom: 1px solid var(--line);
  }
  .demo-list li::before {
    content: '→';
    position: absolute;
    left: 0;
    color: var(--blue);
    font-weight: 700;
  }
  .demo-form {
    background: var(--bg-soft);
    padding: 40px;
    border-radius: var(--radius-lg);
    border: 1px solid var(--line);
    box-shadow: var(--shadow-sm);
  }
  .form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
  }
  .form-field {
    margin-bottom: 18px;
  }
  .form-field label {
    display: block;
    font-size: 0.82rem;
    font-weight: 600;
    color: var(--navy);
    margin-bottom: 8px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
  }
  .form-field input,
  .form-field select,
  .form-field textarea {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid var(--line);
    border-radius: var(--radius);
    background: var(--bg);
    font-family: 'Inter', sans-serif;
    font-size: 0.95rem;
    color: var(--text);
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .form-field input:focus,
  .form-field select:focus,
  .form-field textarea:focus {
    outline: none;
    border-color: var(--blue);
    box-shadow: 0 0 0 3px rgba(0, 54, 176, 0.12);
  }
  .form-submit {
    width: 100%;
    padding: 16px 32px;
    background: var(--blue);
    color: var(--text-on-dark);
    border: none;
    border-radius: var(--radius-pill);
    font-family: 'Inter', sans-serif;
    font-size: 1rem;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.25s;
  }
  .form-submit:hover {
    background: var(--navy);
    transform: translateY(-2px);
    box-shadow: var(--shadow-blue);
  }
  .form-note {
    margin-top: 16px;
    font-size: 0.82rem;
    color: var(--text-muted);
    text-align: center;
  }

  /* ============ GRAVITY FORM OVERRIDES ============ */
  .demo-form .gform_wrapper {
        margin-top: 20 !important;
  }
  .demo-form .gform_wrapper .gform_fields {
    display: grid !important;
    grid-template-columns: 1fr 1fr;
    gap: 0 18px !important;
  }
  .demo-form .gform_wrapper .gfield {
    margin-bottom: 18px !important;
    padding: 0 !important;
    grid-column: span 2;
  }
  .demo-form .gform_wrapper .gfield.gfield--width-half {
    grid-column: span 1;
  }
  .demo-form .gform_wrapper .gfield_label {
    display: block !important;
    font-size: 0.82rem !important;
    font-weight: 600 !important;
    color: var(--navy) !important;
    margin-bottom: 8px !important;
    text-transform: uppercase !important;
    letter-spacing: 0.06em !important;
    font-family: 'Inter', sans-serif !important;
  }
  .demo-form .gform_wrapper input[type="text"],
  .demo-form .gform_wrapper input[type="email"],
  .demo-form .gform_wrapper input[type="tel"],
  .demo-form .gform_wrapper input[type="url"],
  .demo-form .gform_wrapper input[type="number"],
  .demo-form .gform_wrapper select,
  .demo-form .gform_wrapper textarea {
    width: 100% !important;
    padding: 12px 16px !important;
    border: 1px solid var(--line) !important;
    border-radius: var(--radius) !important;
    background: var(--bg) !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 0.95rem !important;
    color: var(--text) !important;
    transition: border-color 0.2s, box-shadow 0.2s !important;
    box-sizing: border-box !important;
  }
  .demo-form .gform_wrapper input:focus,
  .demo-form .gform_wrapper select:focus,
  .demo-form .gform_wrapper textarea:focus {
    outline: none !important;
    border-color: var(--blue) !important;
    box-shadow: 0 0 0 3px rgba(0, 54, 176, 0.12) !important;
  }
  .demo-form .gform_wrapper .gform_footer {
    padding: 0 !important;
    margin: 0 !important;
  }
  .demo-form .gform_wrapper .gform_button {
    width: 100% !important;
    padding: 16px 32px !important;
    background: var(--blue) !important;
    color: var(--text-on-dark) !important;
    border: none !important;
    border-radius: var(--radius-pill) !important;
    font-family: 'Inter', sans-serif !important;
    font-size: 1rem !important;
    font-weight: 700 !important;
    cursor: pointer !important;
    transition: all 0.25s !important;
  }
  .demo-form .gform_wrapper .gform_button:hover {
    background: var(--navy) !important;
    transform: translateY(-2px);
    box-shadow: var(--shadow-blue);
  }
  .demo-form .gform_wrapper .gfield_required {
    color: var(--blue) !important;
  }
  .demo-form .gform_wrapper .validation_message,
  .demo-form .gform_wrapper .gfield_validation_message {
    font-size: 0.82rem !important;
    color: #d33 !important;
    margin-top: 6px !important;
  }
  .demo-form .gform_wrapper .gform_validation_errors {
    background: #fff3f3 !important;
    border: 1px solid #f3c2c2 !important;
    border-radius: var(--radius) !important;
    padding: 14px 16px !important;
    margin-bottom: 18px !important;
  }
  .demo-form .gform_confirmation_message {
    padding: 24px;
    background: var(--bg);
    border-radius: var(--radius);
    border: 1px solid var(--line);
    color: var(--navy);
    font-weight: 600;
  }

  /* ============ FINAL CTA ============ */
  .final-cta {
    background: var(--bg-grad);
    color: var(--text-on-dark);
    position: relative;
    overflow: hidden;
    padding: 90px 0;
  }
  .final-cta::before {
    content: '';
    position: absolute;
    inset: 0;
    background-image:
      linear-gradient(rgba(255,255,255,0.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(255,255,255,0.04) 1px, transparent 1px);
    background-size: 60px 60px;
    pointer-events: none;
  }
  .final-cta-inner {
    text-align: center;
    position: relative;
    z-index: 2;
  }
  .final-cta-inner h2 {
    font-family: 'Inter', sans-serif;
    font-weight: 600;
    font-size: clamp(2rem, 4vw, 3rem);
    line-height: 1.1;
    letter-spacing: -0.02em;
    color: var(--text-on-dark);
    margin-bottom: 20px;
  }
  .final-cta-inner h2 em {
    font-style: normal;
    color: var(--teal);
  }
  .final-cta-inner p {
    color: var(--text-on-dark-soft);
    font-size: 1.1rem;
    margin-bottom: 32px;
    max-width: 640px;
    margin-left: auto;
    margin-right: auto;
  }

  /* ============ FOOTER ============ */
  footer {
    background: var(--ink);
    color: var(--text-on-dark-soft);
    padding: 64px 0 28px;
  }
  .footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1fr;
    gap: 48px;
    margin-bottom: 48px;
  }
  .footer-brand {
    color: var(--text-on-dark);
  }
  .footer-brand .logo {
    display: inline-block;
    margin-bottom: 16px;
  }
  .footer-brand p {
    font-size: 0.95rem;
    line-height: 1.6;
    color: var(--text-on-dark-muted);
  }
  .footer-col p {
    font-size: 0.9rem;
    line-height: 1.6;
    color: var(--text-on-dark-muted);
  }
  .footer-col .title {
    font-size: 0.78rem;
    font-weight: 700;
    letter-spacing: 0.14em;
    text-transform: uppercase;
    color: var(--text-on-dark);
    margin-bottom: 18px;
  }
  .footer-col ul { list-style: none; }
  .footer-col li {
    margin-bottom: 10px;
    font-size: 0.92rem;
  }
  .footer-col a {
    color: var(--text-on-dark-muted);
    text-decoration: none;
    transition: color 0.2s;
  }
  .footer-col a:hover { color: var(--text-on-dark); }
  .footer-bottom {
    border-top: 1px solid var(--line-on-dark);
    padding-top: 24px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
    font-size: 0.82rem;
    color: var(--text-on-dark-muted);
  }

  /* ============ RESPONSIVE ============ */
  @media (max-width: 900px) {
    .hero { padding: 140px 0 80px; }
    .hero h1.display { font-size: 2.4rem; }
    .hero-meta { grid-template-columns: 1fr; gap: 24px; }
    section { padding: 80px 0; }
    .invoice-row { grid-template-columns: 1fr; }
    .invoice-line { grid-template-columns: 1fr; padding: 24px; }
    .invoice-charge { border-right: none; border-bottom: 1px solid var(--line); padding-right: 0; padding-bottom: 16px; }
    .receipt-pair { grid-template-columns: 1fr; }
    .nps-board { grid-template-columns: 1fr; }
    .nps-divider { width: auto; height: 1px; }
    .nps-card-score { font-size: 50px; }
    .proof-grid { grid-template-columns: 1fr; }
    .video-wrapper { grid-template-columns: 1fr; }
    .roi-card { grid-template-columns: 1fr; padding: 36px; gap: 32px; }
    .roi-big { font-size: 4.5rem; }
    .demo-grid { grid-template-columns: 1fr; }
    .footer-grid { grid-template-columns: 1fr 1fr; }
    .form-row { grid-template-columns: 1fr; }
    .advantage-grid { grid-template-columns: 1fr; }
    .vs-quotes { grid-template-columns: 1fr; }
    .arch-header-row, .arch-data-row { grid-template-columns: 1fr 1fr 1fr; font-size: 0.85rem; }
    .arch-moniker, .arch-legacy, .arch-modern { padding: 16px 14px; }
    .vs-score { font-size: 1.6rem; }
    .vs-wins-roster .win { font-size: 1.2rem; }
    .vs-pull p { font-size: 1.1rem; }
    .badge-stage { height: 340px; }
    .badge-card { width: 240px; height: 280px; margin: -140px 0 0 -120px; padding: 24px 18px; }
    .badge-card[data-pos="left-1"]  { transform: translate3d(-160px, 0, 0) rotateY(30deg) scale(0.78); }
    .badge-card[data-pos="right-1"] { transform: translate3d(160px, 0, 0) rotateY(-30deg) scale(0.78); }
    .badge-card[data-pos="left-2"]  { transform: translate3d(-260px, 0, -100px) rotateY(40deg) scale(0.55); }
    .badge-card[data-pos="right-2"] { transform: translate3d(260px, 0, -100px) rotateY(-40deg) scale(0.55); }
    .badge-tier { font-size: 1.9rem; }
    .badge-firm { font-size: 1.15rem; }
    nav ul { display: none; }
    nav .nav-cta-li { display: block; }
    nav ul { display: flex; }
    nav ul li:not(.nav-cta-li) { display: none; }
  }

  /* Subtle entrance animations */
  .fade-up {
    opacity: 0;
    transform: translateY(20px);
    transition: opacity 0.6s ease, transform 0.6s ease;
  }
  .fade-up.visible {
    opacity: 1;
    transform: translateY(0);
  }
</style>
</head>
<body>

<nav>
  <div class="inner">
    <a href="#" class="logo"><img src="https://media.zycus.com/wp-content/uploads/2025/01/19092944/zycus-new-logo.webp" alt="Zycus"></a>
    <ul>
      <li><a href="#hidden-bill">The hidden bill</a></li>
      <li><a href="#root-cause">Why it happens</a></li>
      <li><a href="#truth">The retention myth</a></li>
      <li><a href="#advantage">The advantage</a></li>
      <li><a href="#analyst">Recognition</a></li>
      <li class="nav-cta-li"><a href="#demo" class="btn-primary">Run my TCO audit</a></li>
    </ul>
  </div>
</nav>

<!-- ============ HERO ============ -->
<header class="hero">
  <!-- ============================================================
       HERO BACKGROUND VIDEO
       This is a SAMPLE / PLACEHOLDER. Replace the first <source> below
       with your final asset (recommend: 1920x1080 H.264 MP4, ~8–15s loop,
       muted by default, ~3–6 MB max for performance).
       Multiple <source> tags act as fallbacks - the browser uses the
       first one that loads. If all fail, the CSS blue gradient + grid
       pattern remains as the visual fallback.
       ============================================================ -->
  <video class="hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true"
         poster="https://assets.mixkit.co/videos/49845/49845-thumb-720-0.jpg">
    <!-- 1. Primary: Aerial view of glass corporate buildings at night (Mixkit #49845, 720p, ~7MB) -->
    <source src="https://assets.mixkit.co/videos/49845/49845-720.mp4" type="video/mp4">
    <!-- 2. Backup: Side-by-side aerial view of a city at night (Mixkit #49846) -->
    <source src="https://assets.mixkit.co/videos/49846/49846-720.mp4" type="video/mp4">
    <!-- 3. Backup: Big city at night from an aerial shot (Mixkit #49878) -->
    <source src="https://assets.mixkit.co/videos/49878/49878-720.mp4" type="video/mp4">
  </video>
  <div class="hero-video-tint"></div>

  <div class="container">
    <div class="hero-eyebrow mono">Procurement &middot; True Cost of Ownership</div>
    <h1 class="display">
      The license was the bait.<br>
      The bill came <em>later.</em>
    </h1>
    <p class="hero-sub">
      Behind every <span class="hl-marker-dark">"highly configurable"</span> procurement platform sits a hidden bill.<br>
      And the years of integrator fees, paid release upgrades, custom-field change requests, and an AI roadmap your architecture won't actually let you reach.<br>
      Some procurement teams have already done the math. And walked.
    </p>
    <div class="hero-ctas">
      <a href="#demo" class="btn-primary">Audit my hidden bill</a>
      <a href="#root-cause" class="btn-primary">See the root cause</a>
    </div>

    <!--<div class="hero-meta">-->
    <!--  <div class="meta-item">-->
    <!--    <div class="num">3&times;</div>-->
    <!--    <div class="label">how much customers typically pay in services vs. licenses on legacy single-tenant platforms</div>-->
    <!--    <a href="#source-1" class="source">Source &rarr;</a>-->
    <!--  </div>-->
    <!--  <div class="meta-item">-->
    <!--    <div class="num">48%</div>-->
    <!--    <div class="label">of legacy TCO is the hidden bill: fees that weren't on the original proposal</div>-->
    <!--    <a href="#source-2" class="source">Source &rarr;</a>-->
    <!--  </div>-->
    <!--  <div class="meta-item">-->
    <!--    <div class="num">52 NPS</div>-->
    <!--    <div class="label">point gap between Zycus and the average legacy S2P incumbent</div>-->
    <!--    <a href="#source-3" class="source">Source &rarr;</a>-->
    <!--  </div>-->
    <!--</div>-->
  </div>
</header>

<!-- ============ TRUSTED-BY LOGO STRIP ============ -->
<!--
  PROTOTYPE NOTE: These are inline SVG wordmark placeholders.
  For production, replace each <svg class="trust-logo">...</svg> block with:
    <img src="https://media.zycus.com/wp-content/uploads/2026/05/selecta.svg" alt="Selecta" class="trust-logo">
  Real brand logos should be sourced from each customer's brand kit and uploaded to media.zycus.com.
  (Background: Clearbit Logo API was shut down by HubSpot on Dec 8, 2025.)
-->
<section class="trusted" id="trusted">
  <div class="container">
    <div class="trusted-eyebrow mono">Zycus customers &middot; recent wins</div>
    <div class="logo-marquee">
  <div class="logo-track">
    <!-- set A -->
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101354/Constellium-360.webp" alt="Constellium-360" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101357/Millicom-360.webp" alt="millicom" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/08113424/company-novo-nordisk-scaled.png" alt="Novo Nordisk" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101400/Proton-360.webp" alt="proton" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101403/PWC-360.webp" alt="PWC" loading="lazy" />
    </div>
    <div class="trust-item replaced">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101407/ST-eng-360.webp" alt="ST" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101354/Constellium-360.webp" alt="Constellium-360" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101357/Millicom-360.webp" alt="millicom" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/08113424/company-novo-nordisk-scaled.png" alt="Novo Nordisk" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101400/Proton-360.webp" alt="proton" loading="lazy" />
    </div>
    <div class="trust-item">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101403/PWC-360.webp" alt="PWC" loading="lazy" />
    </div>
    <div class="trust-item replaced">
      <img class="trust-logo" src="https://media.zycus.com/wp-content/uploads/2026/05/25101407/ST-eng-360.webp" alt="ST" loading="lazy" />
    </div>
  </div>
</div>
    <div class="trusted-foot"><strong>*</strong> Migrated from a competing legacy single-tenant suite.</div>
  </div>
</section>

<!-- ============ ANALYST RECOGNITION (carousel) ============ -->
<section class="analyst" id="analyst">
  <div class="container">
    <div class="mono section-eyebrow">Industry recognition</div>
    <h2 class="section-title display">
      Four reports.<br>
      Four <em>leadership positions.</em>
    </h2>
    <p class="analyst-intro">
      We could tell you we're better. The independent analysts and the customer community already have. Recognized by the world's leading research firms across Source-to-Pay, Supplier Value Management, and AI-enabled procurement.
    </p>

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
<div class="analyst-cta-foot" style="text-align:center;margin-top:14px;">No form wall &middot; Direct PDF</div>
  </div>
</section>

<!-- ============ PAIN: HIDDEN BILL ITEMS ============ -->
<section class="pain" id="hidden-bill">
  <div class="container">
    <div class="mono section-eyebrow">The hidden bill, line by line</div>
    <h2 class="section-title display">
      Four invoices nobody warned<br>
      you about at <em>contract signing.</em>
    </h2>
    <div class="pain-intro">
      <p>
        The original quote was clean. The reality, three years on, is not. Here's what shows up on the balance sheet that wasn't in the sales deck, consistently flagged by procurement leaders running legacy single-tenant platforms.
      </p>
    </div>

    <div class="invoice-stack">
      <div class="invoice-row">
        <div class="invoice-tag">
          <span class="tag-num">01</span>
          <span class="tag-label">The custom-field tax</span>
        </div>
        <div class="invoice-line">
          <div class="invoice-charge">
            <div class="charge-amount">+ SOW</div>
            <div class="charge-label">Per change request</div>
          </div>
          <p class="invoice-pitch">Every new field, every workflow tweak: another Statement of Work. "Low-code" quietly meant a lot of consultants.</p>
        </div>
      </div>

      <div class="invoice-row">
        <div class="invoice-tag">
          <span class="tag-num">02</span>
          <span class="tag-label">The release tax</span>
        </div>
        <div class="invoice-line">
          <div class="invoice-charge">
            <div class="charge-amount">2+ rel.</div>
            <div class="charge-label">Behind, and counting</div>
          </div>
          <p class="invoice-pitch">Single-tenant architectures don't auto-upgrade. You pay again for new functionality. Meanwhile AI cadence accelerates.</p>
        </div>
      </div>

      <div class="invoice-row">
        <div class="invoice-tag">
          <span class="tag-num">03</span>
          <span class="tag-label">The implementation tax</span>
        </div>
        <div class="invoice-line">
          <div class="invoice-charge">
            <div class="charge-amount">6&ndash;12 months</div>
            <div class="charge-label">vs. 3&ndash;6 months modern</div>
          </div>
          <p class="invoice-pitch">Half a year to a year longer to go live. Paid in consulting fees, delayed value, and CFO patience.</p>
        </div>
      </div>

      <div class="invoice-row">
        <div class="invoice-tag">
          <span class="tag-num">04</span>
          <span class="tag-label">The AI deferral tax</span>
        </div>
        <div class="invoice-line">
          <div class="invoice-charge">
            <div class="charge-amount">N / A</div>
            <div class="charge-label">Agents on legacy stack</div>
          </div>
          <p class="invoice-pitch">Customizations that felt bespoke are now the brake on AI. One analyst called retrofitting intake on legacy stacks "lipstick on a pig."</p>
        </div>
      </div>

      <div class="invoice-total-row">
        <div class="total-tag">TOTAL</div>
        <div class="total-amount">An invoice you keep paying. Quarter after quarter.</div>
      </div>
    </div>

    <div class="pain-quote">
      <blockquote>
        "Three years after go-live, we'd spent more on consultants than on licenses. And we still hadn't activated a single AI agent."
      </blockquote>
      <div class="hashtag-row">
        <span class="hashtag-cross">#LovedProcurement</span>
        <span class="hashtag-arrow">becomes</span>
        <span class="hashtag-real">#LockedProcurement</span>
      </div>
      <cite>Verbatim from a CPO running a competing single-tenant platform &middot; Source: Gartner Peer Insights, 2025. Not a Zycus customer.</cite>
    </div>
  </div>
</section>

<!-- ============ TCO RECEIPT - BEFORE vs AFTER ============ -->
<section class="receipt">
  <div class="container">
    <div class="mono section-eyebrow">A receipt that wasn't on the proposal</div>
    <h2 class="section-title display">
      What you <em>thought</em> you signed for.<br>
      What you <em>actually</em> pay.
    </h2>
    <p style="max-width: 720px; opacity: 0.7; font-size: 1.05rem; margin-bottom: 56px;">
      Two receipts. Same vendor. Same customer. Five years apart.
      The first is what was on the proposal. The second is what arrived in the mail.
    </p>

    <div class="receipt-pair">
      <!-- LEFT - what you thought -->
      <div class="receipt-card thought">
        <div class="receipt-stamp-tag">PROPOSAL &middot; DAY ZERO</div>
        <div class="receipt-header">
          <div class="title">Estimated Annual Investment</div>
          <div class="sub">As presented in the sales deck</div>
        </div>
        <div class="receipt-line"><span>Year 1 license &amp; subscription</span><span>$ 750K</span></div>
        <div class="receipt-line"><span>Implementation (one-off)</span><span>$ 400K</span></div>
        <div class="receipt-line"><span>Annual support &amp; maintenance</span><span>included</span></div>
        <div class="receipt-line muted"><span>&ndash;</span><span>&ndash;</span></div>
        <div class="receipt-line muted"><span>&ndash;</span><span>&ndash;</span></div>
        <div class="receipt-line muted"><span>&ndash;</span><span>&ndash;</span></div>
        <div class="receipt-line muted"><span>&ndash;</span><span>&ndash;</span></div>
        <div class="receipt-line muted"><span>&ndash;</span><span>&ndash;</span></div>
        <div class="receipt-total">
          <span>5-Yr planned spend</span>
          <span class="stamp">$ 4.15 M</span>
        </div>
        <div class="receipt-footer-tag">"Highly configurable. Low-code. Fast time-to-value."</div>
      </div>

      <!-- RIGHT - what you actually pay -->
      <div class="receipt-card actual">
        <div class="receipt-stamp-tag">REALITY &middot; YEAR FIVE</div>
        <div class="receipt-header">
          <div class="title">5-Year True Cost of Ownership</div>
          <div class="sub">Reconstructed from anonymized customer calls</div>
        </div>
        <div class="receipt-line"><span>Year 1 license &amp; subscription</span><span>$ 750K</span></div>
        <div class="receipt-line"><span>Years 2&ndash;5 subscription (4&times;)</span><span>$ 3.00 M</span></div>
        <div class="receipt-line"><span>Initial implementation (9&ndash;12 months)</span><span>$ 1.40 M</span></div>
        <div class="receipt-line surprise"><span>Custom-field change requests</span><span>+ $ 620K</span></div>
        <div class="receipt-line surprise"><span>Workflow modifications (SOWs)</span><span>+ $ 480K</span></div>
        <div class="receipt-line surprise"><span>Release upgrade fees</span><span>+ $ 310K</span></div>
        <div class="receipt-line surprise"><span>Integration patches &amp; rework</span><span>+ $ 290K</span></div>
        <div class="receipt-line surprise"><span>Internal IT support hours</span><span>+ $ 410K</span></div>
        <div class="receipt-total">
          <span>5-Yr actual spend</span>
          <span class="stamp">$ 7.26 M</span>
        </div>
        <div class="receipt-footer-tag">
          <span class="delta-pill">+ 75% over plan</span>
          <span class="delta-note">Hidden bill: ~ 48% of TCO</span>
        </div>
      </div>
    </div>

    <p style="margin-top: 40px; opacity: 0.55; font-size: 0.85rem; max-width: 760px; text-align: center; margin-left: auto; margin-right: auto;">
      Illustrative figures, anonymized from customer-call data. Actuals differ by deployment size and complexity. Run the TCO calculator below for a benchmark on your own contract.
    </p>

    <div style="margin-top: 28px; text-align: center;">
      <a href="https://www.zycus.com/resources/tool/total-cost-of-ownership-calculator" target="_blank" rel="noopener" class="btn-secondary">Open the TCO calculator</a>
    </div>
  </div>
</section>

<!-- ============ ROOT CAUSE: SINGLE-TENANT vs MULTI-TENANT ============ -->
<section class="root-cause" id="root-cause">
  <div class="container">
    <div class="mono section-eyebrow">Why this keeps happening</div>
    <h2 class="section-title display">
      It's not bad luck.<br>
      It's the <em>architecture.</em>
    </h2>
    <p style="max-width: 740px; opacity: 0.78; font-size: 1.1rem;">
      The hidden bill isn't a vendor problem. It's a structural problem. <span class="hl-marker">Legacy single-tenant procurement platforms were built before the cloud, before continuous delivery, and long before agentic AI.</span> Multi-tenant cloud platforms behave differently by design.
    </p>

    <div class="arch-table">
      <div class="arch-header-row">
        <div class="arch-moniker-head"></div>
        <div class="arch-legacy-head">
          <span class="arch-tag legacy-tag">LEGACY &middot; SINGLE-TENANT</span>
          <span class="arch-headline">Each customer runs their own copy</span>
        </div>
        <div class="arch-modern-head">
          <span class="arch-tag modern-tag">ZYCUS &middot; MULTI-TENANT CLOUD</span>
          <span class="arch-headline">One platform, all customers, continuously updated</span>
        </div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Upgrades</div>
        <div class="arch-legacy">Manual, customer-by-customer migration of customizations</div>
        <div class="arch-modern">Same release ships to every customer, same day, no extra fee</div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">New releases</div>
        <div class="arch-legacy">Often billed as a separate line item</div>
        <div class="arch-modern">Included in subscription. Always</div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">AI rollouts</div>
        <div class="arch-legacy">Re-fitted to each unique instance, if it can be at all</div>
        <div class="arch-modern">Agents go live in production across the whole customer base at once</div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Config changes</div>
        <div class="arch-legacy">Routed through the integrator with a SOW attached</div>
        <div class="arch-modern">Owned by the customer. No SOW for routine changes</div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Security framing</div>
        <div class="arch-legacy">Pitched as a "security feature," really a legacy architecture</div>
        <div class="arch-modern">Enterprise-grade isolation built at the platform layer, not the deployment model</div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Time-to-live</div>
        <div class="arch-legacy">6&ndash;12 months minimum</div>
        <div class="arch-modern">3&ndash;6 months with industry templates</div>
      </div>
    </div>
  </div>
</section>

<!-- ============ TRUTH BAR: #LovedProcurement vs #LockedProcurement ============ -->
<section class="truth" id="truth">
  <div class="container">
    <div class="truth-hashtag-frame">
      <div class="truth-hashtag-pair">
        <span class="truth-hash truth-hash-loved">#LovedProcurement</span>
        <span class="truth-hash-vs">vs</span>
        <span class="truth-hash truth-hash-locked">#LockedProcurement</span>
      </div>
      <h2 class="truth-mega display">
        High retention is not the same<br>
        as <em>happy customers.</em>
      </h2>
      <p class="truth-intro">
        Legacy procurement vendors love to celebrate 95%+ retention. What they don't celebrate is the economics underneath: years of consulting investment, custom-field debt, and integration sprawl that make leaving feel impossible. Retention is loyalty. Lock-in is a different beast. NPS is how you tell them apart.
      </p>
    </div>

    <div class="nps-board">
      <div class="nps-card nps-loved">
        <div class="nps-card-tag">#LovedProcurement</div>
        <div class="nps-card-who">Zycus &middot; NPS</div>
        <div class="nps-card-score">+30 to +45</div>
        <div class="nps-card-meaning">Customers actively recommend us. They stay because they want to.</div>
      </div>

      <div class="nps-divider"></div>

      <div class="nps-card nps-locked">
        <div class="nps-card-tag">#LockedProcurement</div>
        <div class="nps-card-who">Average legacy S2P incumbent &middot; NPS</div>
        <div class="nps-card-score">&minus; 22</div>
        <div class="nps-card-meaning">Customers stay because they can't afford to leave. Different thing entirely.</div>
      </div>
    </div>

    <div class="nps-source-bar">
      Source: aggregated industry NPS benchmarks &amp; verified peer review platforms.
      <a href="#nps-source">View methodology &rarr;</a>
    </div>
  </div>
</section>

<!-- ============ PROOF: MIGRATION & ESCAPE ============ -->
<section class="proof">
  <div class="container">
    <div class="mono section-eyebrow">Customers are doing the math</div>
    <h2 class="section-title display">
      The lock-in isn't <em>permanent.</em><br>
      Switching is <em>real.</em>
    </h2>
    <p style="max-width: 740px; opacity: 0.78; font-size: 1.1rem;">
      Three patterns we're seeing in 2026, not theoretical but live in customer conversations our team is having every week across Europe.
    </p>

    <div class="proof-grid">
      <div class="proof-card">
        <div class="stat">In-flight</div>
        <div class="stat-label">Live migration to Zycus</div>
        <p>Multi-billion-dollar telco group, mid-migration off a legacy single-tenant suite. The reasons: bulk limits, ERP gaps, contract rigidity.</p>
      </div>
      <div class="proof-card">
        <div class="stat">Active</div>
        <div class="stat-label">Latent churn signal</div>
        <p>Fortune 100 conglomerate, still on a legacy stack, in active talks with Zycus for negotiation agents, bid comparison, spend analytics.</p>
      </div>
      <div class="proof-card">
        <div class="stat">10&ndash;12 months</div>
        <div class="stat-label">Roadmap lead estimate</div>
        <p>40% of Zycus partners say our agentic AI is "10 to 12 months ahead" of legacy suites. The gap is widening.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ VIDEO TESTIMONIAL ============ -->
<section class="video-section">
  <div class="container">
    <div class="mono section-eyebrow">Customer voice &middot; Proof points</div>
    <h2 class="section-title display proof-title">
      Procurement teams who chose <em>Zycus.</em>
    </h2>

    <div class="proof-block">

      <!-- Featured video tile (left) -->
<div class="video-embed">
  <iframe class="dyntube-frame"
          src="https://videos.dyntube.com/iframes/cszo9SsBDkiZAP4CwNKxKg"
          title="Delta Air Lines Enhances Project Management & Gains Real Time Insights Across Procurement Functions Using Zycus' GenAI based Source-to-Pay Platform"
          allow="autoplay; fullscreen"
          webkitallowfullscreen
          mozallowfullscreen
          allowfullscreen
          frameborder="0"></iframe>
</div>
      <!-- Right column: stacked text cards -->
      <div class="proof-stack">

        <div class="proof-card-cs">
          <div class="pc-customer">Air Liquide</div>
          <div class="pc-title">Global procurement transformation, 7 years in</div>
          <div class="pc-row"><strong>Challenge:</strong> Fragmented spend, suppliers, and contracts</div>
          <div class="pc-row"><strong>Outcome:</strong> Single source of truth across spend, supplier, and contract repository. Renewed contract for two more years.</div>
          <a href="https://www.youtube.com/watch?v=ULvIDQcMCs0" target="_blank" rel="noopener" class="pc-link">View testimonial video</a>
        </div>

        <div class="proof-card-cs">
          <div class="pc-customer">Leading European BFSI Company</div>
          <div class="pc-title">End-to-End Source-to-Pay transformation</div>
          <div class="pc-row"><strong>Challenge:</strong> Legacy ERP and fragmented procurement</div>
          <div class="pc-row"><strong>Outcome:</strong> 25% higher compliance, 35% faster onboarding, 50% faster contracts.</div>
          <a href="https://www.zycus.com/view-customers/customers/success-story/a-leading-european-banking-and-financial-services-company-banks-on-zycus-s2p-suite-for-its-procurement-functions" target="_blank" rel="noopener" class="pc-link">View case study</a>
        </div>

      </div>

      <!-- Wide Selecta card spanning full width -->
      <div class="proof-card-cs proof-card-wide">
        <div class="pc-left">
          <div class="pc-customer">Selecta</div>
          <div class="pc-title">A multinational F&amp;B company</div>
          <div class="pc-row"><strong>Challenge:</strong> Fragmented, manual processes with low visibility</div>
        </div>
        <div class="pc-right">
          <div class="pc-row"><strong>Outcome:</strong> Automated, centralized contracts with better speed, visibility, and compliance</div>
          <a href="https://www.zycus.com/view-customers/customers/success-story/selecta-ag-transforms-contract-management" target="_blank" rel="noopener" class="pc-link">View case study</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============ THE ZYCUS ADVANTAGE - 3 PILLARS ============ -->
<section class="advantage" id="advantage">
  <div class="container">
    <div class="mono section-eyebrow">The Zycus advantage &middot; Three reasons</div>
    <h2 class="section-title display">
      Three places the <em>advantage</em><br>
      compounds.
    </h2>
    <div class="advantage-intro">
      <p>
        The scoreboard on the next section doesn't move by accident. It tracks three structural strengths a multi-tenant, AI-native suite delivers by design, while single-tenant platforms retrofit agents on top of consulting hours.
      </p>
    </div>

    <div class="advantage-grid">
      <div class="advantage-card">
        <div class="advantage-num">01 &middot; Advanced AI</div>
        <h3>Agents <em>live</em> in your category. Not on a roadmap.</h3>
        <p>
          Merlin agents ship pre-built against a multi-tenant core. No retrofit, no integrator runway, no waiting on the next release.
        </p>
        <div class="advantage-tieback">Answers <a href="#hidden-bill">tax #04: the AI deferral tax</a></div>
      </div>

      <div class="advantage-card">
        <div class="advantage-num">02 &middot; Unified Platform</div>
        <h3>One suite. One data model. One <em>contract.</em></h3>
        <p>
          End-to-end Source-to-Pay on one architecture. No stitching twelve vendors. No AI roadmap held hostage by your customizations.
        </p>
        <div class="advantage-tieback">Answers <a href="#hidden-bill">taxes #01 &amp; #03</a></div>
      </div>

      <div class="advantage-card">
        <div class="advantage-num">03 &middot; Proactive Support</div>
        <h3>A <em>52-point NPS gap</em> doesn't happen by accident.</h3>
        <p>
          Customer-centric support. A service organization not billing you to fix what shouldn't have broken. The renewal conversations tell you everything.
        </p>
        <div class="advantage-tieback">Reflected in the <a href="#analyst">recognition strip</a></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ HEAD-TO-HEAD vs IVALUA ============ -->
<section class="vs-ivalua" id="vs-ivalua">
  <div class="container">
    <div class="mono section-eyebrow">Head-to-head &middot; Zycus vs the legacy stack</div>
    <h2 class="section-title display">
      The category has <em>two names.</em><br>
      The scoreboard has <em>one.</em>
    </h2>
    <p style="max-width: 740px; opacity: 0.78; font-size: 1.1rem;">
      In The Forrester Wave&trade;: Supplier Value Management Platforms, Q3 2024, Zycus received the <strong style="color: var(--blue);">top score in the Strategy category</strong>, evaluated against 8 other vendors across 33 criteria. Below: where that strategic edge actually shows up.
    </p>

    <div class="arch-table vs-table">
      <div class="arch-header-row">
        <div class="arch-moniker-head"></div>
        <div class="arch-legacy-head">
          <span class="arch-tag legacy-tag">Legacy suite</span>
          <span class="arch-headline">Built before the cloud, retrofitting agents</span>
        </div>
        <div class="arch-modern-head">
          <span class="arch-tag modern-tag">ZYCUS</span>
          <span class="arch-headline">Top score, Strategy &middot; Forrester Wave SVM Q3 2024</span>
        </div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Forrester Strategy category</div>
        <div class="arch-legacy">Did not receive top score</div>
        <div class="arch-modern"><span class="vs-score">#1</span><span class="vs-score-meta">of 9 vendors</span></div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Highest-possible scores</div>
        <div class="arch-legacy">Fewer high-score criteria</div>
        <div class="arch-modern"><span class="vs-score">10</span><span class="vs-score-meta">criteria, incl. Vision &amp; Innovation</span></div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">AI architecture</div>
        <div class="arch-legacy">Single-tenant, agents bolted on</div>
        <div class="arch-modern">Multi-tenant, agentic by design</div>
      </div>

      <div class="arch-data-row">
        <div class="arch-moniker">Vision &amp; Innovation</div>
        <div class="arch-legacy">Roadmap throttled by per-tenant code</div>
        <div class="arch-modern">Highest-possible Forrester score</div>
      </div>
    </div>

    <div class="vs-quotes">
      <blockquote class="vs-quote">
        <p>"Zycus is a pioneer in S2P, offering unmatched AI-driven insights and an intuitive platform."</p>
        <cite>Forrester</cite>
      </blockquote>
      <blockquote class="vs-quote">
        <p>"Zycus excels in delivering large-scale, AI-driven procurement solutions tailored to diverse industries."</p>
        <cite>Gartner</cite>
      </blockquote>
    </div>

    <blockquote class="vs-pull">
      <p>"Zycus streamlined our procurement processes with unmatched automation and simplicity."</p>
      <cite>Selecta</cite>
    </blockquote>
  </div>
</section>

<!-- ============ ROI CALCULATOR CTA ============ -->
<section class="roi">
  <div class="container">
    <div class="roi-card">
      <div class="roi-side">
        <div class="mono section-eyebrow">5-minute self-service</div>
        <h2>
          Run the numbers.<br>
          On <em>your</em> contract.
        </h2>
        <p>
          Our TCO calculator is built specifically to surface the hidden bill on legacy single-tenant procurement contracts. Drop in your license fee, your headcount, your category mix, and your years remaining. Get back a 5-year true-cost view in under five minutes, with the math fully visible.
        </p>
        <ul class="roi-features">
          <li>Inputs run on your actuals, not vendor-supplied benchmarks</li>
          <li>Side-by-side: legacy single-tenant vs. multi-tenant Zycus model</li>
          <li>Exportable PDF for your CFO and Procurement Steering Committee</li>
          <li>No sales follow-up unless you tick the box</li>
        </ul>
        <a href="https://www.zycus.com/resources/tool/total-cost-of-ownership-calculator" target="_blank" rel="noopener" class="btn-primary">Open the TCO calculator</a>
      </div>

      <div class="roi-visual">
        <div class="roi-big">35%</div>
        <div class="roi-big-sub">Average 5-year TCO saving<br>vs. legacy single-tenant</div>

        <div class="roi-bullets">
          <div class="roi-bullet-line"><span>License &amp; subscription</span><span>−18%</span></div>
          <div class="roi-bullet-line"><span>Implementation &amp; integration</span><span>−42%</span></div>
          <div class="roi-bullet-line"><span>Change requests &amp; SOWs</span><span>−71%</span></div>
          <div class="roi-bullet-line"><span>Release upgrade fees</span><span>−100%</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ DEMO ============ -->
<section class="demo" id="demo">
  <div class="container">
    <div class="demo-grid">
      <div class="demo-side">
        <div class="mono section-eyebrow">Personalized session</div>
        <h2>
          30 minutes.<br>
          <em>Your contract.</em><br>
          A real number.
        </h2>
        <p>
          Book a session with our European team. Bring the executive summary of your current procurement contract (we'll redact whatever you'd prefer kept confidential) and we'll walk you through what your 5-year hidden bill looks like, and what swapping the architecture changes.
        </p>
        <ul class="demo-list">
          <li>Session run by a European Solutions Engineer</li>
          <li>5-year TCO benchmark on your actuals</li>
          <li>Walk-through of one Merlin agent live in your category</li>
          <li>Reference call with a customer mid-migration if relevant</li>
        </ul>
      </div>

      <div class="demo-form">
       <h3 style=" font-size: 20px; font-weight: 600;">Book your TCO audit</h3>
        <p class="demo-side p">Our European team responds within one business day.</p>

        <?php echo do_shortcode('[gravityform id="432" title="false" description="false" ajax="true"]'); ?>

      </div>
    </div>
  </div>
</section>

<!-- ============ FINAL CTA ============ -->
<section class="final-cta">
  <div class="final-cta-inner container">
    <h2 class="display">
      Stop paying for<br>
      <em>yesterday's</em> architecture.
    </h2>
    <p>
      Every quarter you spend on a legacy single-tenant platform is another invoice that could have funded the AI roadmap your CEO is asking about. The math, once you see it, is hard to unsee.
    </p>
    <a href="#demo" class="btn-primary">Run my hidden-bill audit</a>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <a href="#" class="logo"><img src="https://media.zycus.com/wp-content/uploads/2025/01/19092944/zycus-new-logo.webp" alt="Zycus"></a>
        <p>Multi-tenant agentic procurement. No hidden bill, no release tax, no SOW for every change.</p>
      </div>
      <div class="footer-col">
        <h4>Product</h4>
        <ul>
          <li><a href="#">Merlin Agentic</a></li>
          <li><a href="#">Source-to-Pay</a></li>
          <li><a href="#">Spend Analytics</a></li>
          <li><a href="#">Contract Management</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Resources</h4>
        <ul>
          <li><a href="#">Case studies</a></li>
          <li><a href="https://www.zycus.com/resources/tool/total-cost-of-ownership-calculator" target="_blank" rel="noopener">TCO calculator</a></li>
          <li><a href="#">Procurement AI guide</a></li>
          <li><a href="#">Webinars</a></li>
        </ul>
      </div>
      <div class="footer-col">
        <h4>Company</h4>
        <ul>
          <li><a href="#">About</a></li>
          <li><a href="#">Careers</a></li>
          <li><a href="#">Contact Europe</a></li>
          <li><a href="#">GDPR</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">
      <div>© 2026 Zycus Inc. All rights reserved.</div>
      <div>European offices: Paris &middot; London &middot; Frankfurt</div>
    </div>
  </div>
</footer>

<script>
  // Subtle fade-in on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(e => {
      if (e.isIntersecting) e.target.classList.add('visible');
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.pain-card, .proof-card, .meta-item, .nps-card, .invoice-row, .arch-data-row, .receipt-card, .advantage-card').forEach(el => {
    el.classList.add('fade-up');
    observer.observe(el);
  });

  // Analyst-recognition coverflow carousel
  (function () {
    const cards = Array.from(document.querySelectorAll('.badge-card'));
    const dots = Array.from(document.querySelectorAll('.badge-dot'));
    const prev = document.getElementById('badgePrev');
    const next = document.getElementById('badgeNext');
    if (!cards.length) return;

    let active = 2; // Gartner Peer Insights centered by default - reference layout
    let autoplayId = null;

    function layout() {
      const n = cards.length;
      cards.forEach((card, i) => {
        let diff = i - active;
        // shortest signed distance on a ring of length n
        if (diff > n / 2)  diff -= n;
        if (diff < -n / 2) diff += n;
        let pos = 'hidden';
        if (diff === 0)        pos = 'center';
        else if (diff === -1)  pos = 'left-1';
        else if (diff === 1)   pos = 'right-1';
        else if (diff === -2)  pos = 'left-2';
        else if (diff === 2)   pos = 'right-2';
        card.setAttribute('data-pos', pos);
      });
      dots.forEach((d, i) => d.classList.toggle('active', i === active));
    }

    function go(i) {
      active = (i + cards.length) % cards.length;
      layout();
    }

    prev.addEventListener('click', () => { go(active - 1); resetAuto(); });
    next.addEventListener('click', () => { go(active + 1); resetAuto(); });
    dots.forEach(d => d.addEventListener('click', () => { go(parseInt(d.dataset.go, 10)); resetAuto(); }));
    cards.forEach(c => c.addEventListener('click', () => {
      const i = parseInt(c.dataset.idx, 10);
      if (i !== active) { go(i); resetAuto(); }
    }));

    function startAuto() {
      autoplayId = setInterval(() => go(active + 1), 4500);
    }
    function resetAuto() {
      if (autoplayId) clearInterval(autoplayId);
      startAuto();
    }

    layout();
    // Start autoplay only once section is in view
    const stage = document.getElementById('badgeStage');
    const stageObs = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) { startAuto(); stageObs.disconnect(); }
      });
    }, { threshold: 0.3 });
    stageObs.observe(stage);

    // Pause on hover over the stage
    stage.addEventListener('mouseenter', () => { if (autoplayId) clearInterval(autoplayId); });
    stage.addEventListener('mouseleave', () => { resetAuto(); });
  })();
  
  /* ══════════════════════════════════════════════════
   ANALYST BADGE CAROUSEL (BOFU-style)
══════════════════════════════════════════════════ */
(function () {
  const stage   = document.getElementById('carouselStage');
  const dotsEl  = document.getElementById('carouselDots');
  const ctaEl   = document.getElementById('carouselCta');
  if (!stage || !dotsEl || !ctaEl) return;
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
<?php
ob_start();
wp_footer();
$footer = ob_get_clean();
// Keep only script tags, strip everything else
preg_match_all('/<script[\s\S]*?<\/script>/i', $footer, $matches);
echo implode("\n", $matches[0]);
?>
</body>
</html>
<?php
// get_footer(); // This includes the footer.php file
?>