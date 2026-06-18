<?php
/*
Template Name:  Palo Alto Page
Description: Custom page template for Palo Alto Page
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

<link rel="stylesheet" href="<?php echo get_stylesheet_directory_uri(); ?>/zycus_lp/palo-toronto.css">

<?php
?>

<style>
/* ========== RESET & BASE ========== */
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; font-size: 16px; }
body {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  background: #001229;
  color: #e0e8f0;
  line-height: 1.7;
  overflow-x: hidden;
  -webkit-font-smoothing: antialiased;
}

/* ========== CSS VARIABLES ========== */
:root {
  --navy: #003DA5;
  --dark-navy: #002D72;
  --deepest: #001229;
  --teal: #00C7B1;
  --teal-dim: rgba(0,199,177,0.15);
  --cyan: #00C1D5;
  --sky: #00AFD7;
  --blue-mid: #0095C8;
  --blue-deep: #0067B9;
  --green: #2DC84D;
  --amber: #FFBF3F;
  --purple: #6244BB;
  --white: #FFFFFF;
  --off-white: #f0f4f8;
  --text-muted: #a8bdd0;
  --card-bg: rgba(0,45,114,0.25);
  --card-border: rgba(0,199,177,0.12);
  --glow: 0 0 40px rgba(0,199,177,0.08);
  --section-pad: clamp(60px, 8vw, 120px);
  --container: 1140px;
}

/* ========== UTILITY ========== */
.container { max-width: var(--container); margin: 0 auto; padding: 0 24px; }
.sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0); }

/* (light theme removed — all-dark layout) */

/* ========== ANIMATED BACKGROUND PARTICLES ========== */
.particles {
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  pointer-events: none; z-index: 0; overflow: hidden;
}
.particle {
  position: absolute; border-radius: 50%;
  background: radial-gradient(circle, rgba(0,199,177,0.12) 0%, transparent 70%);
  animation: float-particle linear infinite;
}
.particle:nth-child(1) { width: 400px; height: 400px; top: 10%; left: -5%; animation-duration: 25s; }
.particle:nth-child(2) { width: 300px; height: 300px; top: 50%; right: -8%; animation-duration: 30s; animation-delay: -5s; }
.particle:nth-child(3) { width: 500px; height: 500px; bottom: -10%; left: 30%; animation-duration: 35s; animation-delay: -10s; background: radial-gradient(circle, rgba(0,103,185,0.08) 0%, transparent 70%); }
.particle:nth-child(4) { width: 250px; height: 250px; top: 30%; left: 60%; animation-duration: 20s; animation-delay: -3s; }
.particle:nth-child(5) { width: 350px; height: 350px; top: 70%; left: 10%; animation-duration: 28s; animation-delay: -8s; background: radial-gradient(circle, rgba(98,68,187,0.06) 0%, transparent 70%); }

@keyframes float-particle {
  0%, 100% { transform: translate(0, 0) scale(1); opacity: 0.4; }
  25% { transform: translate(30px, -50px) scale(1.1); opacity: 0.7; }
  50% { transform: translate(-20px, -30px) scale(0.95); opacity: 0.5; }
  75% { transform: translate(40px, 20px) scale(1.05); opacity: 0.6; }
}

/* ========== GEOMETRIC GRID OVERLAY ========== */
body::before {
  content: '';
  position: fixed; top: 0; left: 0; width: 100%; height: 100%;
  background-image:
    linear-gradient(rgba(0,199,177,0.03) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,199,177,0.03) 1px, transparent 1px);
  background-size: 80px 80px;
  pointer-events: none; z-index: 0;
}

/* ========== SCROLL ANIMATIONS ========== */
.reveal {
  opacity: 0; transform: translateY(40px);
  transition: opacity 0.8s cubic-bezier(0.16, 1, 0.3, 1), transform 0.8s cubic-bezier(0.16, 1, 0.3, 1);
}
.reveal.visible { opacity: 1; transform: translateY(0); }
.reveal-delay-1 { transition-delay: 0.1s; }
.reveal-delay-2 { transition-delay: 0.2s; }
.reveal-delay-3 { transition-delay: 0.3s; }
.reveal-delay-4 { transition-delay: 0.4s; }
.reveal-delay-5 { transition-delay: 0.5s; }

/* ========== NAVIGATION ========== */
.nav {
  position: fixed; top: 0; left: 0; width: 100%; z-index: 1000;
  background: rgba(0,18,41,0.85);
  backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid rgba(0,199,177,0.08);
  transition: all 0.3s ease;
}
.nav.scrolled { background: rgba(0,18,41,0.95); box-shadow: 0 4px 30px rgba(0,0,0,0.3); }
.nav-inner {
  max-width: var(--container); margin: 0 auto; padding: 0 24px;
  display: flex; align-items: center; justify-content: space-between; height: 64px;
}
.nav-logo img { height: 28px; }
.nav-links { display: flex; gap: 32px; list-style: none; }
.nav-links a {
  color: var(--text-muted); text-decoration: none; font-size: 13px;
  font-weight: 500; letter-spacing: 0.5px; text-transform: uppercase;
  transition: color 0.3s; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
}
.nav-links a:hover { color: var(--teal); }
.nav-cta {
  background: var(--teal); color: var(--deepest); padding: 10px 24px;
  border-radius: 6px; text-decoration: none; font-weight: 700;
  font-size: 13px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  letter-spacing: 0.5px; text-transform: uppercase;
  transition: all 0.3s; border: none; cursor: pointer;
}
.nav-cta:hover { background: #00e0c6; transform: translateY(-1px); box-shadow: 0 4px 20px rgba(0,199,177,0.3); }
.nav-mobile-toggle { display: none; background: none; border: none; cursor: pointer; padding: 8px; }
.nav-mobile-toggle span {
  display: block; width: 24px; height: 2px; background: var(--white);
  margin: 5px 0; transition: all 0.3s; border-radius: 2px;
}

/* ========== HERO ========== */
.hero {
  position: relative; min-height: 100vh; display: flex; align-items: center;
  padding: 120px 0 80px; overflow: hidden; z-index: 1;
}
.hero-video-wrap {
  position: absolute; top: 0; left: 0; width: 100%; height: 100%;
  z-index: 0; overflow: hidden;
}
.hero-video-wrap video {
  position: absolute; top: 0; left: 0;
  width: 100%; height: 100%; object-fit: cover;
  filter: brightness(0.60) saturate(1.15);
  opacity: 0; transition: opacity 1.8s ease-in-out;
}
.hero-video-wrap video.active { opacity: 1; }
.hero-video-wrap::after {
  content: ''; position: absolute; inset: 0;
  background:
    linear-gradient(to bottom, rgba(0,18,41,0.5) 0%, rgba(0,18,41,0.2) 35%, rgba(0,18,41,0.55) 75%, rgba(0,18,41,1) 100%),
    radial-gradient(ellipse 80% 60% at 20% 50%, rgba(0,61,165,0.25) 0%, transparent 60%),
    radial-gradient(ellipse 60% 50% at 80% 30%, rgba(0,199,177,0.08) 0%, transparent 50%);
  z-index: 1;
}
/* Gradient fallback if video doesn't load */
.hero::before {
  content: ''; position: absolute; top: 0; left: 0; width: 100%; height: 100%;
  background:
    radial-gradient(ellipse 80% 60% at 20% 50%, rgba(0,61,165,0.3) 0%, transparent 60%),
    radial-gradient(ellipse 60% 50% at 80% 30%, rgba(0,199,177,0.12) 0%, transparent 50%),
    radial-gradient(ellipse 50% 40% at 50% 80%, rgba(98,68,187,0.08) 0%, transparent 50%);
  z-index: -1;
}
.hero-content { position: relative; z-index: 2; text-align: center; max-width: 900px; margin: 0 auto; }

/* Large PALO ALTO watermark behind hero content */
.hero-location-watermark {
  position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: clamp(6rem, 14vw, 14rem); font-weight: 900;
  letter-spacing: -4px; text-transform: uppercase;
  color: transparent;
  -webkit-text-stroke: 1px rgba(0,199,177,0.06);
  white-space: nowrap; z-index: 1; pointer-events: none;
  user-select: none;
  animation: watermark-drift 20s ease-in-out infinite;
}
@keyframes watermark-drift {
  0%, 100% { transform: translate(-50%, -50%) scale(1); opacity: 1; }
  50% { transform: translate(-50%, -52%) scale(1.02); opacity: 0.7; }
}

/* Location callout between headline and subheadline */
.hero-location-callout {
  display: inline-flex; align-items: center; gap: 12px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: clamp(1.1rem, 2.5vw, 1.6rem); font-weight: 500;
  letter-spacing: 6px; text-transform: uppercase;
  color: rgba(0,199,177,0.85);
  margin-bottom: 20px;
}
.hero-location-callout .loc-dot {
  width: 8px; height: 8px; background: var(--teal); border-radius: 50%;
  box-shadow: 0 0 12px rgba(0,199,177,0.5);
  animation: pulse-dot 2s infinite;
}

/* $0 price tag */
.price-tag {
  display: inline-flex; align-items: center; gap: 6px;
  background: rgba(0,199,177,0.12); border: 1px solid rgba(0,199,177,0.3);
  border-radius: 6px 0 0 6px; padding: 16px 0 16px 20px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 28px; font-weight: 800; color: var(--teal);
  letter-spacing: -1px; line-height: 1;
}
.price-tag-label {
  font-size: 11px; font-weight: 600; letter-spacing: 0.5px;
  color: rgba(0,199,177,0.7); text-transform: uppercase;
  line-height: 1.3; text-align: left;
}
.btn-primary-wrap {
  display: inline-flex; align-items: stretch; border-radius: 8px;
  overflow: hidden; transition: all 0.3s;
}
.btn-primary-wrap:hover { transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,199,177,0.25); }
.btn-primary-wrap .btn-primary { border-radius: 0 8px 8px 0; margin: 0; }
.btn-primary-wrap .btn-primary:hover { transform: none; box-shadow: none; }

/* Divider line for visual rhythm */
.hero-divider {
  width: 60px; height: 1px; margin: 0 auto 28px;
  background: linear-gradient(90deg, transparent, rgba(0,199,177,0.4), transparent);
}

.hero-tour-badge {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(0,199,177,0.1); border: 1px solid rgba(0,199,177,0.25);
  border-radius: 100px; padding: 8px 20px; margin-bottom: 32px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; font-weight: 600;
  letter-spacing: 1.5px; text-transform: uppercase; color: var(--teal);
}
.hero-tour-badge .dot { width: 6px; height: 6px; background: var(--teal); border-radius: 50%; animation: pulse-dot 2s infinite; }
@keyframes pulse-dot { 0%, 100% { opacity: 1; } 50% { opacity: 0.3; } }

.hero h1 {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: clamp(2.5rem, 5.5vw, 4.2rem);
  font-weight: 700; line-height: 1.08; letter-spacing: -2px;
  color: var(--white); margin-bottom: 24px;
}
.hero h1 .gradient-text {
  background: linear-gradient(135deg, var(--teal) 0%, var(--cyan) 40%, var(--sky) 70%, var(--teal) 100%);
  background-size: 200% auto;
  -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent;
  animation: gradient-shift 4s ease infinite;
}
@keyframes gradient-shift { 0%, 100% { background-position: 0% center; } 50% { background-position: 200% center; } }

.hero-sub {
  font-size: clamp(1.05rem, 2vw, 1.25rem); color: rgba(224,232,240,0.85);
  max-width: 640px; margin: 0 auto 40px; line-height: 1.8; font-weight: 400;
}
.hero-meta {
  display: flex; flex-wrap: wrap; justify-content: center; gap: 32px;
  margin-bottom: 48px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
}
.hero-meta-item {
  display: flex; align-items: center; gap: 8px;
  font-size: 14px; color: rgba(255,255,255,0.7); font-weight: 500;
}
.hero-meta-item svg { width: 18px; height: 18px; stroke: var(--teal); fill: none; stroke-width: 2; }

.hero-cta-group { display: flex; gap: 16px; justify-content: center; flex-wrap: wrap; margin-bottom: 48px; }
.btn-primary {
  display: inline-flex; align-items: center; gap: 8px;
  background: var(--teal); color: var(--deepest); padding: 16px 36px;
  border-radius: 8px; text-decoration: none; font-weight: 700;
  font-size: 15px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  letter-spacing: 0.5px; transition: all 0.3s; border: none; cursor: pointer;
}
.btn-primary:hover { background: #00e0c6; transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,199,177,0.25); }
.btn-secondary {
  display: inline-flex; align-items: center; gap: 8px;
  background: transparent; color: var(--white); padding: 16px 36px;
  border-radius: 8px; text-decoration: none; font-weight: 600;
  font-size: 15px; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  border: 1px solid rgba(255,255,255,0.2); transition: all 0.3s; cursor: pointer;
}
.btn-secondary:hover { border-color: var(--teal); color: var(--teal); transform: translateY(-2px); }

/* Seat Counter */
.seat-counter {
  display: inline-flex; align-items: center; gap: 12px;
  background: rgba(255,191,63,0.08); border: 1px solid rgba(255,191,63,0.2);
  border-radius: 100px; padding: 12px 24px;
}
.seat-counter .pulse-ring {
  width: 10px; height: 10px; background: var(--amber); border-radius: 50%;
  position: relative;
}
.seat-counter .pulse-ring::after {
  content: ''; position: absolute; top: -4px; left: -4px;
  width: 18px; height: 18px; border-radius: 50%;
  border: 2px solid var(--amber); animation: ring-pulse 2s infinite;
}
@keyframes ring-pulse { 0% { transform: scale(1); opacity: 0.8; } 100% { transform: scale(1.8); opacity: 0; } }
.seat-counter-text { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 600; color: var(--amber); }
.seat-counter-text .seat-num { font-size: 20px; font-weight: 800; }

/* Hero venue peek */
.hero-venue-peek {
  margin-top: 60px; position: relative; max-width: 800px; margin-left: auto; margin-right: auto;
  border-radius: 16px; overflow: hidden; border: 1px solid rgba(0,199,177,0.12);
}
.venue-peek-inner {
  height: 220px;
  background: linear-gradient(135deg, rgba(0,61,165,0.4) 0%, rgba(0,45,114,0.6) 50%, rgba(0,18,41,0.8) 100%);
  display: flex; align-items: center; justify-content: center; position: relative;
}
.venue-peek-inner::before {
  content: ''; position: absolute; inset: 0;
  background: repeating-linear-gradient(45deg, transparent, transparent 20px, rgba(0,199,177,0.03) 20px, rgba(0,199,177,0.03) 40px);
}
.venue-peek-content { text-align: center; z-index: 1; }
.venue-peek-content .icon-venue {
  width: 48px; height: 48px; margin: 0 auto 12px;
  stroke: var(--teal); fill: none; stroke-width: 1.5; opacity: 0.7;
}
.venue-peek-content p { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; color: var(--text-muted); font-weight: 500; letter-spacing: 1px; text-transform: uppercase; }
.venue-peek-content .reveal-tag { font-size: 12px; color: var(--teal); margin-top: 4px; letter-spacing: 0; text-transform: none; font-style: italic; }
.venue-peek-blur {
  position: absolute; inset: 0;
  backdrop-filter: blur(3px); -webkit-backdrop-filter: blur(3px);
}

/* ========== SECTION HEADERS ========== */
.section-label {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase; color: var(--teal);
  margin-bottom: 16px;
}
.section-title {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: clamp(1.8rem, 3.5vw, 2.8rem);
  font-weight: 700; color: var(--white); line-height: 1.12;
  letter-spacing: -1px; margin-bottom: 20px;
}
.section-desc {
  font-size: 1.05rem; color: var(--text-muted); max-width: 600px;
  line-height: 1.8; font-weight: 400;
}
.section-desc.centered { margin-left: auto; margin-right: auto; text-align: center; }

/* ========== SOCIAL PROOF TICKER ========== */
/* ========== DATA / RESEARCH SECTION ========== */
.research {
  padding: var(--section-pad) 0; position: relative; z-index: 1;
  background: #f5f7fa;
}
.research .section-label { color: var(--teal); }
.research .section-title { color: var(--navy); }
.research .section-title .title-light { color: #8fa3b8; font-weight: 700; }
.research .section-desc { color: #4a5e75; }

/* Three value-prop cards */
.research-cards {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px;
  margin-top: 48px;
}
.research-card {
  background: #fff; border-radius: 14px; padding: 36px 32px 32px;
  box-shadow: 0 2px 20px rgba(0,30,80,0.06);
  display: flex; flex-direction: column; position: relative; overflow: hidden;
  transition: transform 0.3s, box-shadow 0.3s;
}
.research-card:hover { transform: translateY(-4px); box-shadow: 0 8px 32px rgba(0,30,80,0.10); }

/* Top accent line */
.research-card::before {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
}
.research-card:nth-child(1)::before { background: linear-gradient(90deg, var(--navy), var(--teal)); }
.research-card:nth-child(2)::before { background: linear-gradient(90deg, var(--teal), var(--cyan)); }
.research-card:nth-child(3)::before { background: linear-gradient(90deg, var(--cyan), var(--navy)); }

/* Badge */
.rc-badge {
  display: inline-block; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 10px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase;
  padding: 5px 12px; border-radius: 4px; margin-bottom: 16px; width: fit-content;
}
.rc-badge--research { color: var(--teal); background: rgba(0,199,177,0.1); }
.rc-badge--invite { color: var(--navy); background: rgba(0,61,165,0.08); }
.rc-badge--action { color: var(--navy); background: rgba(0,61,165,0.08); }

.research-card h3 {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 20px; font-weight: 800; color: var(--navy); line-height: 1.3; margin-bottom: 14px;
}
.research-card p {
  font-size: 14px; color: #4a5e75; line-height: 1.7; flex: 1;
}

/* Bottom stat */
.rc-stat {
  display: flex; align-items: baseline; gap: 10px;
  margin-top: 24px; padding-top: 20px; border-top: 1px solid #e8ecf2;
}
.rc-stat-number {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 2.2rem; font-weight: 900; color: var(--navy); line-height: 1;
}
.rc-stat-label {
  font-size: 12px; color: #8fa3b8; line-height: 1.4;
}

/* ========== SPEAKERS ========== */
.speakers {
  padding: var(--section-pad) 0; position: relative; z-index: 1;
  background: linear-gradient(180deg, transparent 0%, rgba(0,45,114,0.08) 50%, transparent 100%);
}
/* Speakers — full-width 4-col row */
.speakers-grid {
  display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-top: 32px;
}
.section-divider {
  display: flex; align-items: center; gap: 16px; margin: 56px 0 32px;
}
.section-divider::before, .section-divider::after {
  content: ''; flex: 1; height: 1px;
  background: linear-gradient(90deg, transparent, rgba(255,191,63,0.2), transparent);
}
.section-divider-label {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 11px; font-weight: 800; letter-spacing: 2.5px; text-transform: uppercase;
  color: var(--amber); white-space: nowrap;
}
/* Peers — 3-col compact grid */
.peers-grid {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px;
}
.peer-card {
  display: flex; align-items: center; gap: 14px;
  background: rgba(255,191,63,0.04); border: 1px solid rgba(255,191,63,0.1);
  border-radius: 12px; padding: 14px 18px; transition: all 0.3s;
}
.peer-card:hover { border-color: rgba(255,191,63,0.25); background: rgba(255,191,63,0.07); transform: translateY(-2px); }
.peer-avatar-placeholder {
  width: 40px; height: 40px; min-width: 40px; border-radius: 50%;
  background: linear-gradient(135deg, rgba(98,68,187,0.3), rgba(255,191,63,0.15));
  border: 2px solid rgba(255,191,63,0.2);
  display: flex; align-items: center; justify-content: center;
}
.peer-avatar-placeholder svg { width: 18px; height: 18px; stroke: rgba(255,191,63,0.5); fill: none; stroke-width: 1.5; }
.peer-info { flex: 1; min-width: 0; }
.peer-title { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 13px; font-weight: 700; color: var(--white); margin-bottom: 2px; }
.peer-company { font-size: 11px; color: rgba(255,191,63,0.6); font-weight: 500; }
.peer-status { font-size: 9px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: rgba(0,199,177,0.7); white-space: nowrap; }
.peer-card.peer-hidden { display: none; }
.peers-toggle {
  display: inline-flex; align-items: center; gap: 6px; margin-top: 18px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 12px; font-weight: 700; letter-spacing: 0.5px; color: var(--amber);
  background: none; border: 1px solid rgba(255,191,63,0.2); border-radius: 8px;
  padding: 8px 18px; cursor: pointer; transition: all 0.3s;
}
.peers-toggle:hover { background: rgba(255,191,63,0.08); border-color: rgba(255,191,63,0.35); }
.peers-toggle svg { width: 14px; height: 14px; stroke: currentColor; fill: none; stroke-width: 2; transition: transform 0.3s; }
.peers-toggle.expanded svg { transform: rotate(180deg); }

/* ---- Speaker & Peer Cards ---- */
.speaker-card {
  background: var(--card-bg); border: 1px solid var(--card-border);
  border-radius: 16px; padding: 28px 20px 24px; text-align: center;
  transition: all 0.4s; position: relative;
}
.speaker-card:hover { transform: translateY(-6px); box-shadow: var(--glow); border-color: rgba(0,199,177,0.25); }
.speaker-card.featured {
  border-color: rgba(255,191,63,0.3);
  background: linear-gradient(135deg, rgba(0,45,114,0.35) 0%, rgba(98,68,187,0.12) 100%);
}
.speaker-card.featured::after {
  content: 'FEATURED'; position: absolute; top: 16px; right: 16px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 9px; font-weight: 800;
  letter-spacing: 1.5px; color: var(--amber); background: rgba(255,191,63,0.12);
  padding: 4px 10px; border-radius: 4px; border: 1px solid rgba(255,191,63,0.2);
}
.speaker-avatar {
  width: 80px; height: 80px; border-radius: 50%; margin: 0 auto 16px;
  border: 2px solid rgba(0,199,177,0.2); overflow: hidden;
  display: flex; align-items: center; justify-content: center;
  background: linear-gradient(135deg, rgba(0,61,165,0.4), rgba(0,199,177,0.15));
}
.speaker-avatar.mystery {
  border-color: rgba(255,191,63,0.3);
  background: linear-gradient(135deg, rgba(98,68,187,0.3), rgba(255,191,63,0.1));
}
.speaker-avatar svg { width: 40px; height: 40px; stroke: rgba(255,255,255,0.3); fill: none; stroke-width: 1.5; }
.speaker-avatar.mystery svg { stroke: rgba(255,191,63,0.5); }
.speaker-name { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 16px; font-weight: 700; color: var(--white); margin-bottom: 4px; }
.speaker-role { font-size: 13px; color: var(--teal); font-weight: 600; margin-bottom: 4px; }
.speaker-company { font-size: 12px; color: var(--text-muted); }
.speaker-linkedin {
  display: inline-flex; align-items: center; gap: 6px; margin-top: 12px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 11px; font-weight: 600;
  color: rgba(255,255,255,0.4); text-decoration: none; transition: color 0.3s;
}
.speaker-linkedin:hover { color: var(--teal); }
.speaker-linkedin svg { width: 14px; height: 14px; fill: currentColor; }
.hero-speaker-chip:hover { border-color: rgba(0,199,177,0.35) !important; background: rgba(0,45,114,0.5) !important; }

/* Attendee Logo Strip */
.attendee-preview { margin-top: 64px; }
.attendee-badges {
  display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; margin-top: 28px;
}
.attendee-badge {
  background: rgba(0,45,114,0.3); border: 1px solid rgba(0,199,177,0.1);
  border-radius: 8px; padding: 10px 18px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; font-weight: 600;
  color: rgba(255,255,255,0.5); transition: all 0.3s;
}
.attendee-badge:hover { border-color: rgba(0,199,177,0.25); color: rgba(255,255,255,0.7); }
.testimonial-block {
  max-width: 600px; margin: 48px auto 0; text-align: center;
  background: rgba(0,45,114,0.15); border-left: 3px solid var(--teal);
  border-radius: 0 12px 12px 0; padding: 28px 36px;
}
.testimonial-block blockquote {
  font-size: 1.1rem; font-style: italic; color: rgba(255,255,255,0.75);
  line-height: 1.7; margin-bottom: 12px;
}
.testimonial-block cite { font-size: 13px; color: var(--teal); font-style: normal; font-weight: 600; }

/* ========== VENUE & EXPERIENCE ========== */
.experience {
  padding: var(--section-pad) 0; position: relative; z-index: 1;
}
/* ========== AGENDA ========== */
.agenda {
  padding: var(--section-pad) 0; position: relative; z-index: 1;
  background: linear-gradient(180deg, transparent 0%, rgba(0,45,114,0.08) 50%, transparent 100%);
}
.agenda-header { text-align: center; margin-bottom: 16px; }
.no-ppt-badge {
  display: inline-flex; align-items: center; gap: 8px;
  background: rgba(45,200,77,0.08); border: 1px solid rgba(45,200,77,0.2);
  border-radius: 100px; padding: 10px 22px; margin: 24px auto 48px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px; font-weight: 700;
  letter-spacing: 1px; text-transform: uppercase; color: var(--green);
}
.no-ppt-badge svg { width: 16px; height: 16px; stroke: var(--green); fill: none; stroke-width: 2; }

.timeline { max-width: 700px; margin: 0 auto; position: relative; }
.timeline::before {
  content: ''; position: absolute; left: 28px; top: 0; bottom: 0;
  width: 2px; background: linear-gradient(to bottom, var(--teal), rgba(0,199,177,0.1));
}
.timeline-item {
  display: flex; gap: 32px; margin-bottom: 40px; position: relative;
  align-items: flex-start;
}
.timeline-dot {
  width: 58px; min-width: 58px; height: 58px; border-radius: 50%;
  background: var(--card-bg); border: 2px solid rgba(0,199,177,0.3);
  display: flex; align-items: center; justify-content: center;
  position: relative; z-index: 2;
}
.timeline-dot svg { width: 24px; height: 24px; stroke: var(--teal); fill: none; stroke-width: 1.5; }
.timeline-content { padding-top: 6px; }
.timeline-time {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 13px; font-weight: 700;
  color: var(--teal); margin-bottom: 4px; letter-spacing: 0.5px;
}
.timeline-title {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 700;
  color: var(--white); margin-bottom: 6px; line-height: 1.3;
}
.timeline-desc { font-size: 14px; color: var(--text-muted); line-height: 1.6; }

/* ========== REGISTRATION ========== */
.registration {
  padding: var(--section-pad) 0; position: relative; z-index: 1;
}
.reg-wrapper {
  display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center;
}
.reg-left { }
.reg-urgency {
  display: flex; flex-direction: column; gap: 24px; margin-top: 40px;
}
.urgency-item {
  display: flex; align-items: center; gap: 12px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 600;
}
.urgency-item svg { width: 20px; min-width: 20px; height: 20px; stroke: var(--amber); fill: none; stroke-width: 2; }
.urgency-item .amber { color: var(--amber); }
.urgency-item .teal { color: var(--teal); }

.reg-form-card {
  background: linear-gradient(135deg, rgba(0,45,114,0.35) 0%, rgba(0,18,41,0.9) 100%);
  border: 1px solid rgba(0,199,177,0.15);
  border-radius: 20px; padding: 48px; position: relative; overflow: hidden;
}
.reg-form-card::before {
  content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
  background: linear-gradient(90deg, var(--teal), var(--cyan), var(--sky), var(--teal));
  background-size: 200% auto; animation: gradient-shift 3s linear infinite;
}
.reg-form-title {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 22px; font-weight: 800;
  color: var(--white); margin-bottom: 8px;
}
.reg-form-subtitle { font-size: 14px; color: var(--text-muted); margin-bottom: 32px; }
.form-group { margin-bottom: 20px; }
.form-group label {
  display: block; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 12px;
  font-weight: 600; color: rgba(255,255,255,0.6); margin-bottom: 6px;
  letter-spacing: 0.5px; text-transform: uppercase;
}
.form-group input, .form-group select {
  width: 100%; padding: 14px 16px; border-radius: 8px;
  background: rgba(0,18,41,0.6); border: 1px solid rgba(0,199,177,0.15);
  color: var(--white); font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px;
  transition: all 0.3s; outline: none; appearance: none;
}
.form-group select {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2300C7B1' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 16px center; padding-right: 44px;
}
.form-group input::placeholder { color: rgba(255,255,255,0.25); }
.form-group input:focus, .form-group select:focus {
  border-color: var(--teal);
  box-shadow: 0 0 0 3px rgba(0,199,177,0.1), 0 0 20px rgba(0,199,177,0.05);
}
.form-group input.error { border-color: #ff4757; }
.form-error { font-size: 12px; color: #ff4757; margin-top: 4px; display: none; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.form-submit {
  width: 100%; padding: 16px; margin-top: 8px;
  background: var(--teal); color: var(--deepest); border: none; border-radius: 8px;
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; font-size: 15px; font-weight: 800;
  letter-spacing: 0.5px; cursor: pointer; transition: all 0.3s;
}
.form-submit:hover { background: #00e0c6; transform: translateY(-2px); box-shadow: 0 8px 30px rgba(0,199,177,0.25); }
.form-submit:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
.form-notes {
  display: flex; flex-direction: column; gap: 8px; margin-top: 20px;
}
.form-note {
  display: flex; align-items: center; gap: 8px; font-size: 12px; color: var(--text-muted);
}
.form-note svg { width: 14px; min-width: 14px; height: 14px; stroke: var(--teal); fill: none; stroke-width: 2; }

/* ========== FLOATING CTA ========== */
.floating-cta {
  position: fixed; bottom: 24px; right: 24px; z-index: 999;
  opacity: 0; transform: translateY(20px); pointer-events: none;
  transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
}
.floating-cta.visible { opacity: 1; transform: translateY(0); pointer-events: all; }
.floating-cta a {
  display: flex; align-items: center; gap: 8px;
  background: var(--teal); color: var(--deepest); padding: 14px 28px;
  border-radius: 100px; text-decoration: none; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 13px; font-weight: 800; letter-spacing: 0.5px;
  box-shadow: 0 8px 30px rgba(0,199,177,0.3), 0 0 60px rgba(0,199,177,0.1);
  transition: all 0.3s;
}
.floating-cta a:hover { background: #00e0c6; transform: translateY(-2px); box-shadow: 0 12px 40px rgba(0,199,177,0.4); }
.floating-cta a svg { width: 16px; height: 16px; stroke: var(--deepest); fill: none; stroke-width: 2.5; }

/* ========== FOOTER ========== */
.footer {
  padding: 48px 0; border-top: 1px solid rgba(0,199,177,0.08);
  position: relative; z-index: 1;
}
.footer-inner {
  display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;
}
.footer-logo img { height: 24px; opacity: 0.5; }
.footer-text { font-size: 12px; color: rgba(255,255,255,0.4); }
.footer-links { display: flex; gap: 20px; }
.footer-links a { font-size: 12px; color: rgba(255,255,255,0.5); text-decoration: none; transition: color 0.3s; }
.footer-links a:hover { color: var(--teal); }

/* ========== RESPONSIVE ========== */
@media (max-width: 1024px) {
  .speakers-grid { grid-template-columns: repeat(2, 1fr); }
  .peers-grid { grid-template-columns: repeat(2, 1fr); }
  .reg-wrapper { grid-template-columns: 1fr; gap: 40px; }
  .research-cards { grid-template-columns: 1fr 1fr; }
  .research-cards .research-card:nth-child(3) { grid-column: 1 / -1; max-width: 50%; margin: 0 auto; }
}
@media (max-width: 768px) {
  .nav-links { display: none; }
  .nav-mobile-toggle { display: block; }
  .nav-links.open {
    display: flex; flex-direction: column; position: absolute;
    top: 64px; left: 0; right: 0; background: rgba(0,18,41,0.98);
    padding: 24px; gap: 20px; border-bottom: 1px solid rgba(0,199,177,0.1);
  }
  .hero-meta { flex-direction: column; gap: 12px; align-items: center; }
  .speakers-grid { grid-template-columns: repeat(2, 1fr); gap: 14px; }
  .peers-grid { grid-template-columns: 1fr; }
  .research-cards { grid-template-columns: 1fr; }
  .research-cards .research-card:nth-child(3) { max-width: 100%; }
  .form-row { grid-template-columns: 1fr; }
  .attendee-badges { gap: 8px; }
  .attendee-badge { font-size: 11px; padding: 8px 14px; }
  .timeline-item { gap: 20px; }
  .hero-speakers { gap: 12px !important; margin-top: 32px !important; }
  .hero-speaker-chip { padding: 6px 14px 6px 6px !important; }
  .floating-cta { bottom: 16px; right: 16px; left: 16px; }
  .floating-cta a { width: 100%; justify-content: center; }
}
@media (max-width: 480px) {
  .speakers-grid { grid-template-columns: 1fr; max-width: 320px; margin-left: auto; margin-right: auto; }
  .peers-grid { grid-template-columns: 1fr; }
  .research-cards { grid-template-columns: 1fr; }
  .reg-form-card { padding: 32px 24px; }
}
</style>
</head>
<body>

<!-- Animated Particles Background -->
<div class="particles">
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>
  <div class="particle"></div>
</div>

<!-- ========== NAVIGATION ========== -->
<nav class="nav" id="nav">
  <div class="nav-inner">
    <a href="#" class="nav-logo">
      <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" loading="lazy">
    </a>
    <ul class="nav-links" id="navLinks">
      <li><a href="#research">The Data</a></li>
      <li><a href="#speakers">Speakers</a></li>
      <li><a href="#experience">Experience</a></li>
      <li><a href="#agenda">Agenda</a></li>
      <li><a href="#room">Who's Coming</a></li>
    </ul>
    <a href="#register" class="nav-cta">Reserve Your Seat</a>
    <button class="nav-mobile-toggle" id="navToggle" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>

<!-- ========== HERO ========== -->
<section class="hero" id="hero">
  <!-- Rotating video montage — crossfades between 4 clips (all Pexels, free license) -->
  <div class="hero-video-wrap" id="videoWrap">
    <!-- Clip 1: Golden Gate Bridge aerial drone — iconic California landmark -->
    <video class="hero-vid active" autoplay muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/14623516/4k-footage-4k-resolution-4k-video-bay-bridge-14623516.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/14623516/14623516-uhd_2560_1440_30fps.mp4" type="video/mp4">
    </video>
    <!-- Clip 2: Venice Beach drone at sunset — colorful California coast with palm trees -->
    <video class="hero-vid" muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/14461280/pexels-photo-14461280.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/14461280/14461280-uhd_2560_1440_30fps.mp4" type="video/mp4">
    </video>
    <!-- Clip 3: Thought leader presenting at conference — speaker on stage with senior audience -->
    <video class="hero-vid" muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/8244250/pexels-photo-8244250.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/8244250/8244250-uhd_2560_1440_25fps.mp4" type="video/mp4">
    </video>
    <!-- Clip 4: Sophisticated wine tasting & networking — cocktails and conversation -->
    <video class="hero-vid" muted loop playsinline preload="auto"
      poster="https://images.pexels.com/videos/8764592/pexels-photo-8764592.jpeg?auto=compress&cs=tinysrgb&w=1920">
      <source src="https://videos.pexels.com/video-files/8764592/8764592-uhd_2560_1440_25fps.mp4" type="video/mp4">
    </video>
  </div>
  <!-- Large PALO ALTO watermark -->
  <div class="hero-location-watermark" aria-hidden="true">PALO ALTO</div>

  <div class="container">
    <div class="hero-content">
      <div class="hero-tour-badge reveal">
        <span class="dot"></span>
        Procurement AI World Tour 2026
      </div>
      <div class="hero-location-callout reveal reveal-delay-1">
        <span class="loc-dot"></span> University Club, Palo Alto
      </div>
      <h1 class="reveal reveal-delay-1">
        Agentic AI in Procurement:<br><span class="gradient-text">From Insights to Action</span>
      </h1>
      <p class="hero-sub reveal reveal-delay-2">
        Join procurement leaders for an evening of expert perspectives, live demonstrations, and peer discussion on how AI is reshaping the function.
      </p>
      <div class="hero-divider reveal reveal-delay-2"></div>
      <!-- Speaker chips — visible above the fold -->
      <div class="hero-speakers reveal reveal-delay-3" style="display:flex; justify-content:center; gap:20px; flex-wrap:wrap; margin-bottom:28px;">
        <a href="https://www.linkedin.com/in/arthur-raguette/" target="_blank" rel="noopener" class="hero-speaker-chip" style="display:flex; align-items:center; gap:10px; background:rgba(0,45,114,0.35); border:1px solid rgba(0,199,177,0.15); border-radius:100px; padding:8px 20px 8px 8px; text-decoration:none; transition:all 0.3s;">
          <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,rgba(0,61,165,0.5),rgba(0,199,177,0.2)); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img src="https://www.zycus.com/wp-content/uploads/2024/10/arthur-1.webp" alt="Arthur Raguette" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<svg width=20 height=20 viewBox=\'0 0 24 24\' fill=none stroke=rgba(255,255,255,0.5) stroke-width=1.5><path d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/><circle cx=12 cy=7 r=4/></svg>'">
          </div>
          <div>
            <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:13px; font-weight:700; color:#fff;">Arthur Raguette</div>
            <div style="font-size:11px; color:var(--teal); font-weight:500;">Chief Evangelist, Procurement AI, Zycus</div>
          </div>
        </a>
        <a href="https://www.linkedin.com/in/alexabradley/" target="_blank" rel="noopener" class="hero-speaker-chip" style="display:flex; align-items:center; gap:10px; background:rgba(0,45,114,0.35); border:1px solid rgba(0,199,177,0.15); border-radius:100px; padding:8px 20px 8px 8px; text-decoration:none; transition:all 0.3s;">
          <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,rgba(0,61,165,0.5),rgba(0,199,177,0.2)); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053513/Alex.jpg" alt="Alexa Bradley" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<svg width=20 height=20 viewBox=\'0 0 24 24\' fill=none stroke=rgba(255,255,255,0.5) stroke-width=1.5><path d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/><circle cx=12 cy=7 r=4/></svg>'">
          </div>
          <div>
            <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:13px; font-weight:700; color:#fff;">Alexa Bradley</div>
            <div style="font-size:11px; color:var(--teal); font-weight:500;">VP Sales, Zycus</div>
          </div>
        </a>
        <a href="#speakers" class="hero-speaker-chip" style="display:flex; align-items:center; gap:10px; background:rgba(0,45,114,0.35); border:1px solid rgba(0,199,177,0.15); border-radius:100px; padding:8px 20px 8px 8px; text-decoration:none; transition:all 0.3s;">
          <div style="width:40px; height:40px; border-radius:50%; background:linear-gradient(135deg,rgba(0,61,165,0.5),rgba(0,199,177,0.2)); display:flex; align-items:center; justify-content:center; overflow:hidden;">
            <img src="https://www.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" style="width:100%; height:100%; object-fit:cover;" onerror="this.style.display='none'; this.parentElement.innerHTML='<svg width=20 height=20 viewBox=\'0 0 24 24\' fill=none stroke=rgba(255,255,255,0.5) stroke-width=1.5><path d=\'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2\'/><circle cx=12 cy=7 r=4/></svg>'">
          </div>
          <div>
            <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:13px; font-weight:700; color:#fff;">Ronit Wadhwa</div>
            <div style="font-size:11px; color:var(--teal); font-weight:500;">Sr. Solution Architect, Zycus</div>
          </div>
        </a>
      </div>

      <div class="hero-meta reveal reveal-delay-4">
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          June 30, 2026
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
          4:00 &ndash; 7:00 PM PDT
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          University Club, Palo Alto
        </div>
        <div class="hero-meta-item">
          <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          Invite Only &middot; RSVP
        </div>
      </div>

      <div class="hero-divider reveal reveal-delay-4"></div>
      <!-- CTA group with $0 price anchor -->
      <div class="hero-cta-group reveal reveal-delay-5" style="margin-bottom:28px;">
        <div class="btn-primary-wrap">
          <div class="price-tag">
            $0
            <div class="price-tag-label">Free<br>Event</div>
          </div>
          <a href="#register" class="btn-primary">
            Reserve Your Seat
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
          </a>
        </div>
        <a href="#agenda" class="btn-secondary">See the Agenda</a>
      </div>

      <!-- Free perks — compact, below CTA -->
      <div class="reveal reveal-delay-5" style="display:flex; justify-content:center; gap:24px; flex-wrap:wrap;">
        <div style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:12px; font-weight:500; color:rgba(255,255,255,0.5); letter-spacing:0.5px;">
          Uber Vouchers &middot; Cocktails &amp; Dinner &middot; Hackett Report Take-Home
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== SPEAKERS & PEERS ========== -->
<section class="speakers" id="speakers">
  <div class="container">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">The Room</span>
      <h2 class="section-title">Who You'll Be In The Room With</h2>
      <p class="section-desc centered">Not keynotes. Not lectures. A curated room of practitioners and thought leaders who will challenge your assumptions and keep the conversation honest.</p>
    </div>

    <!-- Speakers — full-width row -->
    <div class="speakers-grid reveal">
      <div class="speaker-card featured">
        <div class="speaker-avatar" style="background:transparent;">
          <img src="https://www.zycus.com/wp-content/uploads/2024/10/arthur-1.webp" alt="Arthur Raguette" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        <div class="speaker-name">Arthur Raguette</div>
        <div class="speaker-role">Chief Evangelist, Procurement AI, Zycus</div>
        <a href="https://www.linkedin.com/in/arthur-raguette/" target="_blank" rel="noopener" class="speaker-linkedin"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>LinkedIn</a>
      </div>
      <div class="speaker-card">
        <div class="speaker-avatar" style="background:transparent;">
          <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053513/Alex.jpg" alt="Alexa Bradley" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        <div class="speaker-name">Alexa Bradley</div>
        <div class="speaker-role">VP Sales</div>
        <div class="speaker-company">Zycus</div>
        <a href="https://www.linkedin.com/in/alexabradley/" target="_blank" rel="noopener" class="speaker-linkedin"><svg viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>LinkedIn</a>
      </div>
      <div class="speaker-card">
        <div class="speaker-avatar" style="background:transparent;">
          <img src="https://www.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        </div>
        <div class="speaker-name">Ronit Wadhwa</div>
        <div class="speaker-role">Senior Solution Architect</div>
        <div class="speaker-company">Zycus</div>
      </div>
      <div class="speaker-card">
        <div class="speaker-avatar mystery">
          <svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div class="speaker-name" style="color:var(--amber);">To Be Announced</div>
        <div class="speaker-role" style="color:rgba(255,191,63,0.6);">Guest Industry Speaker</div>
        <div class="speaker-company" style="color:var(--text-muted);">Reveal coming soon</div>
      </div>
    </div>

    <!-- Divider -->
    <div class="section-divider reveal">
      <span class="section-divider-label">Peers Already Confirmed</span>
    </div>

    <!-- Peers — 3-column compact grid -->
    <div class="reveal">
      <div class="peers-grid">
        <div class="peer-card">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">Chief Procurement Officer</div>
            <div class="peer-company">Fortune 100 Technology Conglomerate</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">SVP, Procurement Transformation</div>
            <div class="peer-company">$30B Global Financial Services Firm</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">VP, Strategic Sourcing &amp; AI</div>
            <div class="peer-company">Fortune 500 Healthcare Leader</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">Head of Procurement &amp; Supply Chain</div>
            <div class="peer-company">Series E AI Infrastructure Unicorn</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">Director, Indirect Procurement</div>
            <div class="peer-company">$12B Advanced Manufacturing Corp</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden">
          <div class="peer-avatar-placeholder"><svg viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="peer-info">
            <div class="peer-title">CPO</div>
            <div class="peer-company">PE-backed Portfolio Company (SaaS)</div>
          </div>
          <div class="peer-status">Confirmed</div>
        </div>
        <div class="peer-card peer-hidden" style="border-style:dashed; background:transparent;">
          <div class="peer-avatar-placeholder" style="border-style:dashed; background:rgba(0,199,177,0.05); border-color:rgba(0,199,177,0.2);">
            <svg viewBox="0 0 24 24" style="stroke:rgba(0,199,177,0.5);"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
          </div>
          <div class="peer-info">
            <div class="peer-title" style="color:var(--teal);">Your Seat</div>
            <div class="peer-company" style="color:rgba(0,199,177,0.5);">Will you be in the room?</div>
          </div>
          <a href="#register" style="font-size:11px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:var(--teal); text-decoration:none; white-space:nowrap;">RSVP &rarr;</a>
        </div>
      </div>
      <div style="text-align:center;">
        <button class="peers-toggle" id="peersToggle" onclick="togglePeers()">
          <span>See 4 more</span>
          <svg viewBox="0 0 24 24"><polyline points="6 9 12 15 18 9"/></svg>
        </button>
      </div>
    </div>

  </div>
</section>

<!-- ========== RESEARCH + VALUE PROPS ========== -->
<section class="research" id="research">
  <div class="container">
    <div class="reveal" style="text-align:center;">
      <span class="section-label">The Palo Alto Briefing</span>
      <h2 class="section-title">An Executive Briefing.<br><span class="title-light">Not a Conference.</span></h2>
      <p class="section-desc centered">A curated, invite-only evening for senior procurement leaders &mdash; anchored by the new Hackett Group Agentic AI in Procurement Adoption Index 2026, the only primary research benchmarking how procurement organizations are navigating the shift to autonomous AI workflows.</p>
    </div>

    <div class="research-cards reveal">
      <!-- Card 1: Research -->
      <div class="research-card">
        <span class="rc-badge rc-badge--research">Anchored in Research</span>
        <h3>The Hackett Index, Interpreted Live</h3>
        <p>The new Hackett Group Agentic AI Adoption Index 2026 &mdash; 200+ procurement organizations benchmarked. The Hackett Group walks the room through what the data actually means for organizations like yours.</p>
        <div class="rc-stat">
          <div class="rc-stat-number">200+</div>
          <div class="rc-stat-label">organizations<br>benchmarked</div>
        </div>
      </div>

      <!-- Card 2: Invite-Only -->
      <div class="research-card">
        <span class="rc-badge rc-badge--invite">Invite-Only</span>
        <h3>A Closed Room of Peers</h3>
        <p>Not a webinar. Not a conference. A curated session with CPOs, VPs, and senior procurement leaders who run real organizations at scale &mdash; engineered for candid peer dialogue.</p>
        <div class="rc-stat">
          <div class="rc-stat-number">30</div>
          <div class="rc-stat-label">senior procurement<br>leaders only</div>
        </div>
      </div>

      <!-- Card 3: Actionable -->
      <div class="research-card">
        <span class="rc-badge rc-badge--action">Actionable</span>
        <h3>Walk Out With Your Benchmark</h3>
        <p>Know exactly where your organization sits on the Agentic AI maturity curve. Leave with a physical copy of the Hackett Index 2026 and a clear read on what to do next.</p>
        <div class="rc-stat">
          <div class="rc-stat-number">86%</div>
          <div class="rc-stat-label">of CPOs ready for<br>autonomous AI agents</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== AGENDA ========== -->
<section class="agenda" id="agenda">
  <div class="container">
    <div class="agenda-header reveal">
      <span class="section-label">The Run of Show</span>
      <h2 class="section-title">Procurement's AI Playbook Starts Here.</h2>
      <p class="section-desc centered">Three hours engineered for senior leaders &mdash; no filler, no pitch decks, just the conversations that shape what comes next.</p>
    </div>
    <div class="timeline">
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">4:00 PM</div>
          <div class="timeline-title">Walk In, Grab a Drink, Meet Your Peers</div>
          <div class="timeline-desc">Arrive to craft cocktails and curated introductions. No lanyards, no awkward milling &mdash; we handle the intros.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">4:15 PM</div>
          <div class="timeline-title">Why We're Here (And Why Now)</div>
          <div class="timeline-desc">The procurement AI landscape just shifted. A fast framing of what's changed, what's at stake, and what the next 18 months look like.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">4:30 PM</div>
          <div class="timeline-title">The Data Nobody's Talking About</div>
          <div class="timeline-desc">The Hackett Index deep-dive. 200+ organizations benchmarked. Where's the real adoption? Where are the gaps? Numbers, not narratives.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">5:00 PM</div>
          <div class="timeline-title">See It Work &mdash; Live</div>
          <div class="timeline-desc">Zycus Merlin AI in action. No slides. No scripted demo. Real scenarios, real-time. Bring your skepticism &mdash; we prefer it.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">5:30 PM</div>
          <div class="timeline-title">Your Turn &mdash; The Real Conversation</div>
          <div class="timeline-desc">Peer roundtable. No moderators running a script. You drive the topics. AI governance, change management, autonomous agents &mdash; whatever's keeping you up at night.</div>
        </div>
      </div>
      <div class="timeline-item reveal">
        <div class="timeline-dot">
          <svg viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        </div>
        <div class="timeline-content">
          <div class="timeline-time">6:15 PM</div>
          <div class="timeline-title">Cocktails, Connections, and What's Next</div>
          <div class="timeline-desc">The best conversations happen after the formal ones end. Open bar, chef's bites, and the venue's signature experience. Stay as long as you like.</div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ========== REGISTRATION ========== -->
<section class="registration" id="register">
  <div class="container">
    <div class="reg-wrapper">
      <div class="reg-left reveal">
        <span class="section-label">Reserve Your Seat</span>
        <h2 class="section-title">This Is Your Invitation</h2>
        <p class="section-desc">We're not trying to fill a ballroom. We're assembling the right people for one evening of real conversation about procurement AI &mdash; in one of Silicon Valley's most remarkable private venues.</p>

        <div class="reg-urgency">
          <div class="urgency-item">
            <svg viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            <span class="amber">30 seats only &mdash; curated for senior procurement leaders</span>
          </div>
          <div class="urgency-item">
            <svg viewBox="0 0 24 24"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            <span class="teal">$0 to attend &mdash; Hackett Index report included</span>
          </div>
          <div class="urgency-item">
            <svg viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <span>CPOs from Fortune 500s already confirmed</span>
          </div>
        </div>
      </div>

      <div class="reg-form-card reveal reveal-delay-2">
        <div class="reg-form-title">Claim Your Seat</div>
        <div class="reg-form-subtitle">June 30, 2026 &middot; 4:00 &ndash; 7:00 PM PDT &middot; University Club, Palo Alto</div>
        <div class="zycus-form">
                                               <?php echo do_shortcode('[gravityform id="464" title="false" description="false" ajax="true"]'); ?>
</div>
        <div class="form-notes">
          <div class="form-note">
            <svg viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
            You'll receive a calendar invite within 24 hours
          </div>
          <div class="form-note">
            <svg viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
            By invitation. Your data stays with Zycus.
          </div>
        </div>

        <!-- Success State (hidden by default) -->
        <div id="formSuccess" style="display:none; text-align:center; padding:40px 0;">
          <svg width="56" height="56" viewBox="0 0 24 24" fill="none" stroke="#00C7B1" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
          <h3 style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; color:#fff; margin:16px 0 8px; font-size:20px; font-weight:800;">You're In.</h3>
          <p style="color:#8fa3b8; font-size:14px; line-height:1.6;">Check your inbox for a calendar invite within 24 hours.<br>We'll share the venue details the week of June 10.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ========== FLOATING CTA ========== -->
<div class="floating-cta" id="floatingCta">
  <a href="#register">
    Reserve Your Seat
    <svg viewBox="0 0 24 24"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
  </a>
</div>

<!-- ========== WORLD TOUR CITIES ========== -->
<style>
.tour-section {
  padding: 80px 0 90px; position: relative; z-index: 1;
  background: linear-gradient(180deg, var(--deepest) 0%, rgba(0,45,114,0.15) 50%, var(--deepest) 100%);
  border-top: 1px solid rgba(0,199,177,0.08);
}
.tour-grid {
  display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;
  max-width: 1060px; margin: 0 auto;
}
.tour-card {
  position: relative; border-radius: 16px; overflow: hidden;
  min-height: 220px; display: flex; flex-direction: column;
  justify-content: flex-end; padding: 24px;
  transition: transform 0.4s, box-shadow 0.4s; cursor: default;
}
.tour-card:hover { transform: translateY(-5px); box-shadow: 0 12px 40px rgba(0,0,0,0.4); }
/* Background image layer */
.tour-card-bg {
  position: absolute; inset: 0; z-index: 0;
  background-size: cover; background-position: center;
  background-color: var(--dark-navy);
}
/* Gradient overlay */
.tour-card-bg::after {
  content: ''; position: absolute; inset: 0;
  background: linear-gradient(to top, rgba(0,18,41,0.92) 0%, rgba(0,18,41,0.55) 40%, rgba(0,18,41,0.25) 100%);
}
/* Completed cards — desaturated */
.tour-card.completed .tour-card-bg { filter: grayscale(0.5) brightness(0.7); }
.tour-card.completed { opacity: 0.65; }
.tour-card.completed:hover { opacity: 0.85; }
/* Active card — glowing border */
.tour-card.active {
  border: 2px solid rgba(0,199,177,0.5);
  box-shadow: 0 0 30px rgba(0,199,177,0.12), 0 8px 32px rgba(0,0,0,0.3);
}
.tour-card.active:hover { box-shadow: 0 0 40px rgba(0,199,177,0.2), 0 12px 40px rgba(0,0,0,0.4); }
/* Upcoming cards */
.tour-card.upcoming { border: 1px solid rgba(0,199,177,0.12); }

.tour-card-content { position: relative; z-index: 1; }
.tour-city {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 22px; font-weight: 900; color: #fff; margin-bottom: 4px;
}
.tour-card.active .tour-city { color: var(--teal); }
.tour-date {
  font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 13px; font-weight: 500; color: rgba(255,255,255,0.8); margin-bottom: 8px;
}
.tour-status {
  display: inline-block; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
  font-size: 10px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase;
  padding: 4px 10px; border-radius: 4px;
}
.tour-status--done { color: var(--teal); background: rgba(0,199,177,0.12); }
.tour-status--here { color: var(--deepest); background: var(--teal); }
.tour-status--soon { color: var(--amber); background: rgba(255,191,63,0.12); }

@media (max-width: 768px) {
  .tour-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 480px) {
  .tour-grid { grid-template-columns: 1fr; max-width: 360px; }
  .tour-card { min-height: 180px; }
}
</style>

<section class="tour-section">
  <div class="container">
    <div class="reveal" style="text-align:center; margin-bottom:48px;">
      <span class="section-label">AI World Tour 2026</span>
      <h2 style="font-family:'Helvetica Neue',Helvetica,Arial,sans-serif; font-size:clamp(1.6rem,3vw,2.4rem); font-weight:900; color:#fff; letter-spacing:-0.5px;">Join Us Across the Globe</h2>
    </div>
    <div class="tour-grid reveal">

      <!-- Chicago — completed -->
      <div class="tour-card completed">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1494522855154-9297ac14b55f?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Chicago</div>
          <div class="tour-date">Mar 2026</div>
          <span class="tour-status tour-status--done">Completed</span>
        </div>
      </div>

      <!-- Boston — completed -->
      <div class="tour-card completed">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1558642452-9d2a7deb7f62?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Boston</div>
          <div class="tour-date">Apr 2026</div>
          <span class="tour-status tour-status--done">Completed</span>
        </div>
      </div>

      <!-- Charlotte — completed -->
      <div class="tour-card completed">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1560184897-ae75f418493e?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Charlotte</div>
          <div class="tour-date">May 19, 2026</div>
          <span class="tour-status tour-status--done">Completed</span>
        </div>
      </div>

      <!-- Amsterdam — upcoming -->
      <div class="tour-card upcoming">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1512470876-1d03be809328?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Amsterdam</div>
          <div class="tour-date">May 28, 2026</div>
          <span class="tour-status tour-status--soon">EMEA</span>
        </div>
      </div>

      <!-- Toronto — upcoming -->
      <div class="tour-card upcoming">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1517935706615-2717063c2225?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Toronto</div>
          <div class="tour-date">Jun 25, 2026</div>
          <span class="tour-status tour-status--soon">Coming Soon</span>
        </div>
      </div>

      <!-- Palo Alto — YOU ARE HERE -->
      <div class="tour-card active">
        <div class="tour-card-bg" style="background-image:url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=600&q=80');"></div>
        <div class="tour-card-content">
          <div class="tour-city">Palo Alto</div>
          <div class="tour-date">Jun 30, 2026</div>
          <span class="tour-status tour-status--here">You Are Here</span>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ========== FOOTER ========== -->
<footer class="footer">
  <div class="container">
    <div class="footer-inner">
      <div class="footer-logo">
        <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" loading="lazy">
      </div>
      <div class="footer-text">&copy; 2026 Zycus Inc. All rights reserved. &middot; Deep Value Procurement AI</div>
      <div class="footer-links">
        <a href="https://www.zycus.com/privacy-policy" target="_blank" rel="noopener">Privacy Policy</a>
        <a href="https://www.zycus.com" target="_blank" rel="noopener">zycus.com</a>
      </div>
    </div>
  </div>
</footer>

<!-- ========== JAVASCRIPT ========== -->
<script>
// ---- Peers toggle ----
function togglePeers() {
  const hidden = document.querySelectorAll('.peer-card.peer-hidden');
  const btn = document.getElementById('peersToggle');
  const isExpanded = btn.classList.contains('expanded');
  hidden.forEach(c => c.style.display = isExpanded ? 'none' : 'flex');
  btn.classList.toggle('expanded');
  btn.querySelector('span').textContent = isExpanded ? 'See 4 more' : 'Show less';
}

(function() {
  'use strict';

  // ---- Intersection Observer for scroll animations ----
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
        revealObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.reveal').forEach(el => revealObserver.observe(el));

  // ---- Sticky nav background on scroll ----
  const nav = document.getElementById('nav');
  let lastScroll = 0;
  window.addEventListener('scroll', () => {
    const y = window.scrollY;
    if (y > 80) {
      nav.classList.add('scrolled');
    } else {
      nav.classList.remove('scrolled');
    }
    lastScroll = y;
  }, { passive: true });

  // ---- Mobile nav toggle ----
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.getElementById('navLinks');
  if (navToggle) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
    });
  }
  // Close mobile nav on link click
  navLinks.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => navLinks.classList.remove('open'));
  });

  // ---- Floating CTA visibility ----
  const floatingCta = document.getElementById('floatingCta');
  const hero = document.getElementById('hero');
  const regSection = document.getElementById('register');

  const floatObserver = new IntersectionObserver((entries) => {
    // Show floating CTA when hero is NOT visible
    const heroVisible = entries.find(e => e.target === hero);
    if (heroVisible) {
      if (heroVisible.isIntersecting) {
        floatingCta.classList.remove('visible');
      } else {
        floatingCta.classList.add('visible');
      }
    }
  }, { threshold: 0.1 });

  if (hero) floatObserver.observe(hero);

  // Hide floating CTA when registration section is visible
  const regObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        floatingCta.classList.remove('visible');
      }
    });
  }, { threshold: 0.3 });

  if (regSection) regObserver.observe(regSection);

  // ---- Form validation ----
  const form = document.getElementById('regForm');
  const submitBtn = document.getElementById('submitBtn');
  const formSuccess = document.getElementById('formSuccess');

  if (form) {
    form.addEventListener('submit', function(e) {
      e.preventDefault();
      let valid = true;

      // Full Name
      const name = document.getElementById('fullName');
      const nameError = document.getElementById('nameError');
      if (!name.value.trim() || name.value.trim().length < 2) {
        name.classList.add('error');
        nameError.style.display = 'block';
        valid = false;
      } else {
        name.classList.remove('error');
        nameError.style.display = 'none';
      }

      // Work Email
      const email = document.getElementById('workEmail');
      const emailError = document.getElementById('emailError');
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      const freeEmails = ['gmail.com','yahoo.com','hotmail.com','outlook.com','aol.com','icloud.com','mail.com'];
      const domain = email.value.split('@')[1];
      if (!emailRegex.test(email.value) || (domain && freeEmails.includes(domain.toLowerCase()))) {
        email.classList.add('error');
        emailError.style.display = 'block';
        emailError.textContent = domain && freeEmails.includes(domain.toLowerCase()) ? 'Please use your work email' : 'Please enter a valid work email';
        valid = false;
      } else {
        email.classList.remove('error');
        emailError.style.display = 'none';
      }

      // Company
      const company = document.getElementById('company');
      const companyError = document.getElementById('companyError');
      if (!company.value.trim()) {
        company.classList.add('error');
        companyError.style.display = 'block';
        valid = false;
      } else {
        company.classList.remove('error');
        companyError.style.display = 'none';
      }

      if (valid) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Confirming...';
        // Simulate submission
        setTimeout(() => {
          form.style.display = 'none';
          formSuccess.style.display = 'block';
        }, 1200);
      }
    });

    // Clear error on input
    form.querySelectorAll('input, select').forEach(input => {
      input.addEventListener('input', () => {
        input.classList.remove('error');
        const errorEl = input.parentElement.querySelector('.form-error');
        if (errorEl) errorEl.style.display = 'none';
      });
    });
  }

  // ---- Video montage crossfade rotation ----
  const heroVids = document.querySelectorAll('.hero-vid');
  let currentVid = 0;
  const VID_DISPLAY_TIME = 6000; // 6 seconds per clip

  if (heroVids.length > 1) {
    // Start playing all videos (muted, so autoplay is allowed)
    heroVids.forEach(v => { v.play().catch(() => {}); });

    setInterval(() => {
      heroVids[currentVid].classList.remove('active');
      currentVid = (currentVid + 1) % heroVids.length;
      heroVids[currentVid].classList.add('active');
    }, VID_DISPLAY_TIME);
  }

  // ---- Smooth scroll for anchor links ----
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
      const target = document.querySelector(this.getAttribute('href'));
      if (target) {
        e.preventDefault();
        const offset = nav.offsetHeight + 16;
        const top = target.getBoundingClientRect().top + window.scrollY - offset;
        window.scrollTo({ top, behavior: 'smooth' });
      }
    });
  });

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