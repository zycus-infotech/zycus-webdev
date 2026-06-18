<?php
/*
Template Name: Procurement Future Fund
Description: Custom page template for the Procurement Future Fund
*/
// get_header();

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
<!--<title>CEWA's Digital Transformation Journey | Fireside Chat | Zycus ANZ</title>-->
<!--<meta name="description" content="ANZ-exclusive fireside chat with Peter Davis (CEWA) and Julie Tonkin (Zycus). 25 June 2026 · 11 AM AEST. 45 min unscripted conversation + 15 min live Q&A on Agentic AI in procurement. Free.">-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

<style>
/* ========== Design tokens (from src/styles.css) ========== */
:root {
  --radius: 0.875rem;
  --background: oklch(0.04 0.01 260);
  --foreground: oklch(0.98 0.005 260);
  --card: oklch(0.08 0.015 260);
  --card-foreground: oklch(0.98 0.005 260);
  --primary: oklch(0.72 0.18 145);
  --secondary: oklch(0.14 0.015 260);
  --muted: oklch(0.14 0.015 260);
  --muted-foreground: oklch(0.65 0.015 260);
  --accent: oklch(0.14 0.015 260);
  --border: oklch(0.18 0.015 260);
  --input: oklch(0.16 0.015 260);
  --ring: oklch(0.72 0.18 145);
  --surface: oklch(0.07 0.015 260);
  --ink: oklch(0.04 0.01 260);
  --lime: oklch(0.88 0.21 125);
  --acid: oklch(0.85 0.2 110);
  --violet-glow: oklch(0.62 0.22 295);
  --magenta: oklch(0.65 0.26 340);
  --cyan-glow: oklch(0.78 0.13 220);
  --amber-accent: oklch(0.82 0.17 80);
  --grad-aurora:
    radial-gradient(60% 80% at 20% 10%, oklch(0.62 0.22 295 / .55), transparent 60%),
    radial-gradient(50% 60% at 90% 20%, oklch(0.78 0.13 220 / .45), transparent 60%),
    radial-gradient(70% 90% at 50% 100%, oklch(0.88 0.21 125 / .35), transparent 60%);
  --font-display: "Geist", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
  --font-serif: "Instrument Serif", "Times New Roman", serif;
}
 
/* ========== Reset ========== */
*, *::before, *::after { box-sizing: border-box; border-color: var(--border); }
html, body { margin: 0; padding: 0; }
html { scroll-behavior: smooth; }
body {
  background: var(--background);
  color: var(--foreground);
  font-family: var(--font-display);
  font-feature-settings: "cv02", "cv03", "cv04", "cv11";
  line-height: 1.6;
  -webkit-font-smoothing: antialiased;
  overflow-x: hidden;
}
h1, h2, h3, h4 { letter-spacing: -0.02em; line-height: 1.1; margin: 0; font-weight: 500; }
p, ul, ol { margin: 0; }
ul { padding: 0; list-style: none; }
a { color: inherit; text-decoration: none; }
button { font: inherit; cursor: pointer; border: none; background: none; color: inherit; }
img, svg, video { display: block; max-width: 100%; }
input, textarea, select { font: inherit; color: inherit; }
 
/* ========== Utility helpers (hand-written, not from tailwind build) ========== */
.font-serif { font-family: var(--font-serif); font-style: italic; font-weight: 400; letter-spacing: -0.02em; }
.italic { font-style: italic; }
 
.container { max-width: 1400px; margin: 0 auto; padding: 0 24px; }
@media (min-width: 1024px) { .container { padding: 0 40px; } }
 
.relative { position: relative; }
.absolute { position: absolute; }
.fixed { position: fixed; }
.inset-0 { inset: 0; }
 
/* ========== Grain overlay ========== */
.grain-overlay {
  position: fixed; inset: 0; z-index: 60; pointer-events: none;
  opacity: 0.09; mix-blend-mode: overlay;
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='220' height='220'><filter id='n'><feTurbulence type='fractalNoise' baseFrequency='0.85' numOctaves='2' stitchTiles='stitch'/></filter><rect width='100%25' height='100%25' filter='url(%23n)' opacity='0.65'/></svg>");
}
 
/* ========== Magnetic cursor (desktop only) ========== */
@media (hover: hover) and (pointer: fine) {
  .magnetic-cursor-on, .magnetic-cursor-on * { cursor: none !important; }
}
.cursor-ring {
  position: fixed; top: 0; left: 0; z-index: 70; pointer-events: none;
  width: 28px; height: 28px; margin-left: -14px; margin-top: -14px;
  border: 1.5px solid var(--lime); border-radius: 9999px;
  transition: width .25s ease, height .25s ease, margin .25s ease, background-color .25s ease, opacity .2s ease;
  mix-blend-mode: difference;
  backdrop-filter: invert(1);
}
.cursor-ring.is-hover {
  width: 56px; height: 56px; margin-left: -28px; margin-top: -28px;
  background: color-mix(in oklab, var(--lime) 18%, transparent);
}
.cursor-dot {
  position: fixed; top: 0; left: 0; z-index: 71; pointer-events: none;
  width: 4px; height: 4px; margin-left: -2px; margin-top: -2px;
  background: var(--lime); border-radius: 9999px;
  box-shadow: 0 0 12px var(--lime);
}
 
/* ========== Animations ========== */
@keyframes fade-up {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}
@keyframes marquee {
  from { transform: translateX(0); }
  to   { transform: translateX(-33.3333%); }
}
@keyframes blob {
  0%, 100% { transform: translate(0,0) scale(1); }
  33% { transform: translate(30px,-40px) scale(1.1); }
  66% { transform: translate(-20px,20px) scale(0.95); }
}
@keyframes caret-blink {
  0%, 100% { opacity: 1; }
  50% { opacity: 0; }
}
@keyframes ping {
  75%, 100% { transform: scale(2); opacity: 0; }
}
@keyframes pulse-soft {
  0%, 100% { opacity: 1; }
  50% { opacity: .5; }
}
@property --angle { syntax: "<angle>"; initial-value: 0deg; inherits: false; }
@keyframes spin-border { to { --angle: 360deg; } }
@keyframes apply-pulse {
  0%, 100% { box-shadow: 0 0 0 0 color-mix(in oklab, var(--lime) 55%, transparent), 0 0 40px -8px var(--lime); }
  50%      { box-shadow: 0 0 0 10px color-mix(in oklab, var(--lime) 0%, transparent), 0 0 60px -4px var(--lime); }
}
 
.animate-blob { animation: blob 14s ease-in-out infinite; }
.animate-marquee { animation: marquee 38s linear infinite; }
.animate-caret-blink { animation: caret-blink 1s steps(1) infinite; }
.animate-ping { animation: ping 1s cubic-bezier(0,0,0.2,1) infinite; }
.animate-pulse-soft { animation: pulse-soft 2s ease-in-out infinite; }
.apply-pulse { animation: apply-pulse 2.4s ease-in-out infinite; }
 
/* Reveal-on-scroll */
.reveal {
  opacity: 0;
  transform: translateY(24px);
  transition: opacity 0.7s ease-out, transform 0.7s ease-out;
}
.reveal.is-visible { opacity: 1; transform: translateY(0); }
 
/* ========== Nav ========== */
.nav {
  position: fixed; top: 0; left: 0; right: 0; z-index: 50;
  transition: background-color .5s ease, backdrop-filter .5s ease, border-color .5s ease;
  background: transparent;
  border-bottom: 1px solid transparent;
}
.nav.scrolled {
  background: color-mix(in oklab, var(--background) 70%, transparent);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border-bottom: 1px solid color-mix(in oklab, var(--border) 60%, transparent);
}
.nav-inner {
  max-width: 1400px; margin: 0 auto; padding: 0 24px;
  height: 64px; display: flex; align-items: center; justify-content: space-between;
}
@media (min-width: 1024px) { .nav-inner { padding: 0 40px; } }
 
.brand { display: inline-flex; align-items: center; gap: 10px; }
.brand-mark {
  position: relative; display: inline-flex; align-items: center; justify-content: center;
  height: 28px; width: 28px; border-radius: 6px;
  background: var(--lime); color: var(--ink);
  font-size: 12px; font-weight: 900; letter-spacing: -0.02em;
}
.brand-mark::after {
  content: ""; position: absolute; inset: 0; border-radius: 6px;
  outline: 1px solid color-mix(in oklab, var(--lime) 40%, transparent);
  filter: blur(8px);
}
.brand-name { font-size: 13px; font-weight: 500; color: color-mix(in oklab, var(--foreground) 90%, transparent); }
.brand-tag {
  display: none; font-size: 10px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.18em; color: color-mix(in oklab, var(--foreground) 40%, transparent);
  margin-left: 8px;
}
@media (min-width: 640px) { .brand-tag { display: inline-flex; } }
 
.nav-actions { display: flex; align-items: center; gap: 8px; }
.nav-link {
  display: none; font-size: 13px; padding: 8px 12px;
  color: color-mix(in oklab, var(--foreground) 70%, transparent);
  transition: color .2s ease;
}
.nav-link:hover { color: var(--foreground); }
@media (min-width: 768px) { .nav-link { display: inline-flex; } }
 
.btn-pill {
  display: inline-flex; align-items: center; gap: 6px;
  border-radius: 9999px; padding: 8px 16px;
  background: var(--foreground); color: var(--background);
  font-size: 13px; font-weight: 500;
  transition: background .2s ease, color .2s ease, transform .2s ease;
  white-space: nowrap;
}
.btn-pill:hover { background: var(--lime); color: var(--ink); }
.btn-pill svg { width: 14px; height: 14px; }
 
/* ========== Hero ========== */
.hero {
  position: relative; width: 100%; overflow: hidden;
  padding: 96px 0 56px;
}
@media (min-width: 1024px) { .hero { padding: 112px 0 80px; } }
 
.hero-bg-video {
  position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 0;
}
.hero-overlay-dark {
  position: absolute; inset: 0; z-index: 1;
  background: linear-gradient(to bottom,
    color-mix(in oklab, var(--background) 55%, transparent),
    color-mix(in oklab, var(--background) 65%, transparent),
    var(--background));
}
.hero-overlay-aurora {
  position: absolute; inset: 0; z-index: 1; opacity: .6; mix-blend-mode: screen;
  background: var(--grad-aurora);
}
.hero-overlay-vignette {
  position: absolute; inset: 0; z-index: 1;
  background: radial-gradient(ellipse at center, transparent 30%, oklch(0.04 0.01 260) 90%);
}
.hero-grid-lines {
  position: absolute; inset: 0; z-index: 1; opacity: 0.06;
  background-image:
    linear-gradient(to right, oklch(1 0 0/.5) 1px, transparent 1px),
    linear-gradient(to bottom, oklch(1 0 0/.5) 1px, transparent 1px);
  background-size: 80px 80px;
}
.hero-content { position: relative; z-index: 10; }
 
.pill-badge {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  background: color-mix(in oklab, var(--foreground) 6%, transparent);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid color-mix(in oklab, var(--foreground) 15%, transparent);
  padding: 6px 14px;
}
.pill-dot {
  position: relative; display: inline-flex; height: 6px; width: 6px;
}
.pill-dot::before {
  content: ""; position: absolute; inset: 0; border-radius: 9999px;
  background: var(--lime); opacity: 0.7;
  animation: ping 1s cubic-bezier(0,0,0.2,1) infinite;
}
.pill-dot::after {
  content: ""; position: relative; display: inline-flex;
  width: 6px; height: 6px; border-radius: 9999px; background: var(--lime);
}
.pill-text {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.2em;
  color: color-mix(in oklab, var(--foreground) 80%, transparent);
}
 
.hero h1 {
  margin-top: 24px;
  font-size: clamp(3rem, 8vw, 6.25rem);
  font-weight: 500; line-height: 0.95;
  letter-spacing: -0.035em; color: var(--foreground);
  max-width: 14ch;
}
.hero-gradient-text {
  background: linear-gradient(to right, var(--lime), var(--cyan-glow), var(--violet-glow));
  -webkit-background-clip: text; background-clip: text;
  -webkit-text-fill-color: transparent; color: transparent;
  font-family: var(--font-serif); font-style: italic; font-weight: 400;
}
 
.hero-h2 {
  margin-top: 24px;
  font-size: clamp(1.25rem, 2.2vw, 1.75rem);
  line-height: 1.3; letter-spacing: -0.01em;
  color: color-mix(in oklab, var(--foreground) 85%, transparent);
  max-width: 44ch; font-weight: 300;
}
.hero-h3 {
  margin-top: 20px;
  font-size: clamp(1.5rem, 3vw, 2.25rem);
  line-height: 1.15; letter-spacing: -0.01em;
  color: var(--foreground); max-width: 22ch; font-weight: 500;
}
.hero-h3 .accent { font-family: var(--font-serif); font-style: italic; color: var(--lime); }
.hero-sub {
  margin-top: 12px;
  font-size: clamp(1rem, 1.2vw, 1.125rem);
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
  max-width: 48ch;
}
.hero-sub .agentic-wrap {
  position: relative; display: inline-block;
  color: color-mix(in oklab, var(--foreground) 90%, transparent);
  font-weight: 500;
}
.hero-sub .caret {
  display: inline-block; width: 2px; height: 0.95em;
  background: var(--lime); margin-left: 2px;
  vertical-align: -0.15em;
  animation: caret-blink 1s steps(1) infinite;
}
.hero-sub .spots { color: var(--lime); font-weight: 500; }
 
.hero-cta-row { margin-top: 32px; display: flex; flex-wrap: wrap; align-items: center; gap: 12px; }
 
.btn-primary {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  background: var(--lime); color: var(--ink);
  padding: 14px 24px;
  font-size: 14px; font-weight: 600;
  transition: transform .2s ease;
}
.btn-primary svg { width: 16px; height: 16px; transition: transform .2s ease; }
.btn-primary:hover svg { transform: translateX(4px); }
 
.btn-ghost {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  background: color-mix(in oklab, var(--foreground) 6%, transparent);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid color-mix(in oklab, var(--foreground) 15%, transparent);
  color: var(--foreground);
  padding: 14px 20px;
  font-size: 14px; font-weight: 500;
  transition: background .2s ease;
}
.btn-ghost:hover { background: color-mix(in oklab, var(--foreground) 10%, transparent); }
.btn-ghost svg { width: 14px; height: 14px; }
 
/* Proof bar */
.proof-bar {
  margin-top: 48px;
  border-radius: 16px;
  border: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  background: color-mix(in oklab, var(--background) 50%, transparent);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  padding: 6px;
}
@media (min-width: 1024px) { .proof-bar { margin-top: 64px; } }
.proof-grid {
  display: grid; grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 768px) {
  .proof-grid { grid-template-columns: repeat(4, 1fr); }
}
.proof-cell {
  padding: 16px 20px;
  border-top: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
}
.proof-cell:nth-child(-n+2) { border-top: 0; }
@media (min-width: 768px) {
  .proof-cell { border-top: 0; border-left: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent); }
  .proof-cell:nth-child(1) { border-left: 0; }
}
.proof-value {
  font-size: clamp(1.5rem, 2.4vw, 1.875rem);
  font-weight: 600; letter-spacing: -0.02em; color: var(--foreground);
}
.proof-label {
  margin-top: 4px;
  font-size: 11px; text-transform: uppercase; letter-spacing: 0.18em;
  color: color-mix(in oklab, var(--foreground) 90%, transparent);
  font-weight: 500;
}
.proof-foot {
  padding: 4px 20px 12px;
  font-size: 11px;
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
}
 
/* ========== Marquee section ========== */
.marquee-section {
  border-top: 1px solid var(--border);
  border-bottom: 1px solid var(--border);
  background: var(--surface);
  padding: 20px 0;
  overflow: hidden;
}
.marquee-head {
  font-size: clamp(1rem, 1.2vw, 1.125rem);
  color: color-mix(in oklab, var(--foreground) 90%, transparent);
  margin-bottom: 12px;
}
.marquee-head .lime { color: var(--lime); font-weight: 500; }
.marquee-head .muted { color: color-mix(in oklab, var(--foreground) 55%, transparent); }
.marquee-track {
  display: flex; flex-wrap: nowrap; white-space: nowrap;
  animation: marquee 38s linear infinite;
  width: max-content;
}
.marquee-item {
  margin: 0 36px;
  display: inline-flex; align-items: center; gap: 10px;
  font-size: clamp(1.125rem, 1.5vw, 1.25rem);
  font-weight: 500; letter-spacing: -0.01em;
  color: color-mix(in oklab, var(--foreground) 85%, transparent);
}
.marquee-item svg { width: 16px; height: 16px; color: var(--lime); }
 
/* ========== Why (figuring it out alone) ========== */
.why-section {
  position: relative; isolation: isolate; overflow: hidden;
  background: var(--ink);
  padding: 32px 0 40px;
}
@media (min-width: 1024px) { .why-section { padding: 40px 0 56px; } }
.why-aurora {
  pointer-events: none; position: absolute; inset: 0;
  background: var(--grad-aurora); opacity: 0.4; mix-blend-mode: screen;
}
.why-vignette {
  pointer-events: none; position: absolute; inset: 0;
  background: radial-gradient(ellipse at center, transparent 40%, oklch(0.04 0.01 260) 92%);
}
.why-blob-1 {
  pointer-events: none; position: absolute; left: -160px; top: 33%;
  height: 36rem; width: 36rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--magenta) 25%, transparent);
  filter: blur(140px);
  animation: blob 14s ease-in-out infinite;
}
.why-blob-2 {
  pointer-events: none; position: absolute; right: -160px; bottom: 0;
  height: 36rem; width: 36rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--cyan-glow) 25%, transparent);
  filter: blur(140px);
  animation: blob 14s ease-in-out infinite;
  animation-delay: 4s;
}
.kicker-pill {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  border: 1px solid color-mix(in oklab, var(--foreground) 15%, transparent);
  background: color-mix(in oklab, var(--foreground) 4%, transparent);
  padding: 4px 12px;
}
.kicker-dot { height: 4px; width: 4px; border-radius: 9999px; background: var(--lime); }
.kicker-text {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 70%, transparent);
}
 
.why-marquee-wrap {
  position: relative; margin-top: 20px; overflow: hidden;
  padding: 24px 0;
}
@media (min-width: 1024px) { .why-marquee-wrap { margin-top: 24px; padding: 40px 0; } }
.why-marquee {
  display: flex; flex-wrap: nowrap; white-space: nowrap;
  animation: marquee 38s linear infinite;
  width: max-content;
  will-change: transform;
}
.why-word {
  margin: 0 24px;
  display: inline-flex; align-items: baseline; gap: 24px;
  font-size: 18vw; line-height: 0.88; letter-spacing: -0.05em;
  font-weight: 500;
  -webkit-text-stroke: 1.5px oklch(0.98 0.005 260 / 0.45);
  color: transparent;
}
@media (min-width: 1024px) { .why-word { font-size: 15vw; } }
.why-word .accent {
  font-family: var(--font-serif); font-style: italic;
  -webkit-text-stroke: 0; color: var(--lime);
}
.why-word .dot {
  display: inline-block; height: 16px; width: 16px;
  border-radius: 9999px; background: var(--lime);
  transform: translateY(-0.6em);
  -webkit-text-stroke: 0;
}
.until-now {
  position: absolute; inset: 0;
  display: flex; align-items: center; justify-content: center;
  pointer-events: none;
}
.until-now-card {
  transform: rotate(-4deg);
  border-radius: 6px;
  border: 2px solid var(--lime);
  background: color-mix(in oklab, var(--ink) 75%, transparent);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  padding: 10px 24px;
  box-shadow: 0 0 80px -10px var(--lime);
}
.until-now-card span {
  font-family: var(--font-serif); font-style: italic;
  color: var(--lime);
  font-size: 1.875rem; letter-spacing: -0.01em;
}
@media (min-width: 1024px) { .until-now-card span { font-size: 2.25rem; } }
 
/* ========== Peer Spotlight ========== */
.peer-section {
  position: relative; isolation: isolate; overflow: hidden;
  border-top: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  border-bottom: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  background: linear-gradient(to bottom,
    oklch(0.10 0.04 280),
    oklch(0.08 0.03 260),
    var(--background));
  padding: 56px 0 80px;
}
@media (min-width: 1024px) { .peer-section { padding: 80px 0 80px; } }
.peer-grid {
  pointer-events: none; position: absolute; inset: 0; opacity: 0.07;
  background-image:
    linear-gradient(to right, oklch(1 0 0/.6) 1px, transparent 1px),
    linear-gradient(to bottom, oklch(1 0 0/.6) 1px, transparent 1px);
  background-size: 48px 48px;
}
.peer-glow-center {
  pointer-events: none; position: absolute;
  left: 50%; top: 50%; transform: translate(-50%, -50%);
  height: 20rem; width: 80%; border-radius: 9999px;
  background: color-mix(in oklab, var(--lime) 6%, transparent);
  filter: blur(120px);
}
.peer-top-line {
  pointer-events: none; position: absolute; inset-inline: 0; top: 0; height: 1px;
  background: linear-gradient(to right, transparent, color-mix(in oklab, var(--lime) 40%, transparent), transparent);
}
.peer-bottom-line {
  pointer-events: none; position: absolute; inset-inline: 0; bottom: 0; height: 1px;
  background: linear-gradient(to right, transparent, color-mix(in oklab, var(--cyan-glow) 40%, transparent), transparent);
}
.peer-head {
  position: relative; max-width: 1600px; margin: 0 auto;
  padding: 0 24px; margin-bottom: 32px;
}
@media (min-width: 1024px) {
  .peer-head { padding: 0 40px; margin-bottom: 40px; }
}
.peer-stage {
  position: relative; max-width: 1600px; margin: 0 auto;
  padding: 0 24px;
}
@media (min-width: 1024px) { .peer-stage { padding: 0 40px; } }
 
.peer-row {
  display: flex; flex-wrap: nowrap; align-items: baseline;
  gap: 16px; line-height: 1.0; white-space: nowrap; overflow: hidden;
}
@media (min-width: 1024px) { .peer-row { gap: 24px; } }
.peer-f {
  color: var(--foreground); display: inline-block;
  font-size: clamp(1.875rem, 6vw, 4.5rem);
  font-weight: 500; letter-spacing: -0.03em;
  animation: fade-up 0.55s ease-out both;
}
.peer-has, .peer-g {
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
  font-weight: 300;
  font-size: clamp(1.25rem, 3vw, 2.25rem);
}
.peer-g { display: inline-block; animation: fade-up 0.55s ease-out both; animation-delay: 0.08s; }
.peer-final-procurement {
  color: var(--lime);
  font-size: clamp(2.25rem, 7vw, 5.5rem);
  font-weight: 500; letter-spacing: -0.035em; line-height: 1.0;
  animation: fade-up 0.7s ease-out both;
}
.peer-strike {
  text-decoration: line-through;
  text-decoration-color: var(--magenta);
  text-decoration-thickness: 3px;
  color: color-mix(in oklab, var(--foreground) 50%, transparent);
}
.peer-until {
  font-size: clamp(1.5rem, 3vw, 2.25rem);
  font-family: var(--font-serif); font-style: italic;
  color: var(--foreground); letter-spacing: -0.01em;
  animation: fade-up 0.7s ease-out both;
  animation-delay: 0.35s;
}
.peer-dots { margin-top: 24px; display: flex; align-items: center; gap: 8px; }
.peer-dots .d {
  height: 3px; border-radius: 9999px;
  transition: all .5s ease;
  width: 20px; background: color-mix(in oklab, var(--foreground) 15%, transparent);
}
.peer-dots .d.active { width: 40px; background: var(--lime); }
 
/* ========== Why content ========== */
.whycontent-section {
  position: relative; isolation: isolate; overflow: hidden;
  background: var(--background);
  padding: 64px 0;
}
@media (min-width: 1024px) { .whycontent-section { padding: 96px 0; } }
.whycontent-blob-1 {
  pointer-events: none; position: absolute; top: -128px; left: 25%;
  height: 26rem; width: 26rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--lime) 10%, transparent);
  filter: blur(140px);
}
.whycontent-blob-2 {
  pointer-events: none; position: absolute; bottom: -128px; right: 25%;
  height: 26rem; width: 26rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--cyan-glow) 10%, transparent);
  filter: blur(140px);
}
.whycontent-grid-lines {
  pointer-events: none; position: absolute; inset: 0; opacity: 0.04;
  background-image:
    linear-gradient(to right, oklch(1 0 0/.6) 1px, transparent 1px),
    linear-gradient(to bottom, oklch(1 0 0/.6) 1px, transparent 1px);
  background-size: 64px 64px;
}
.whycontent-grid {
  margin-top: 32px;
  display: grid; grid-template-columns: 1fr;
  gap: 40px;
}
@media (min-width: 1024px) {
  .whycontent-grid {
    margin-top: 40px;
    grid-template-columns: 7fr 5fr;
    gap: 56px;
    align-items: start;
  }
}
.whycontent-quote { position: relative; }
.whycontent-quote::before {
  content: "“"; position: absolute; top: -32px; left: -12px;
  font-family: var(--font-serif);
  font-size: clamp(4.5rem, 8vw, 6rem);
  line-height: 1; color: color-mix(in oklab, var(--lime) 40%, transparent);
  user-select: none;
}
.whycontent-quote p {
  position: relative;
  font-size: clamp(1.875rem, 4vw, 3.4rem);
  line-height: 1.1; letter-spacing: -0.025em;
  font-weight: 500; color: var(--foreground);
}
.whycontent-quote .lime { font-family: var(--font-serif); font-style: italic; color: var(--lime); }
.whycontent-quote .dim { color: color-mix(in oklab, var(--foreground) 80%, transparent); }
.whycontent-side p {
  font-size: clamp(0.9375rem, 1vw, 1rem);
  color: color-mix(in oklab, var(--foreground) 70%, transparent);
  line-height: 1.7;
}
.whycontent-side ul { margin-top: 28px; display: flex; flex-direction: column; gap: 20px; }
.whycontent-side li { display: flex; align-items: flex-start; gap: 16px; }
.whycontent-side .bullet {
  display: inline-flex; align-items: center; justify-content: center;
  height: 1.625em; flex-shrink: 0;
}
.whycontent-side .bullet span {
  height: 8px; width: 8px; border-radius: 9999px;
}
.whycontent-side .text {
  font-size: 15px;
  color: color-mix(in oklab, var(--foreground) 85%, transparent);
  line-height: 1.7;
}
 
/* ========== Section head ========== */
.section-head { max-width: 768px; }
.section-head h2 {
  margin-top: 20px;
  font-size: clamp(2.25rem, 5vw, 3.75rem);
  line-height: 1.0; letter-spacing: -0.03em;
  font-weight: 500; color: var(--foreground);
}
.section-head .sub {
  margin-top: 20px;
  font-size: 1.125rem;
  color: color-mix(in oklab, var(--foreground) 65%, transparent);
  line-height: 1.7; max-width: 42rem;
}
 
/* ========== What we are doing (typewriter) ========== */
.what-section {
  position: relative; isolation: isolate; overflow: hidden;
  background: var(--surface);
  padding: 40px 0 64px;
}
@media (min-width: 1024px) { .what-section { padding: 56px 0 80px; } }
.what-grid-lines {
  pointer-events: none; position: absolute; inset: 0; opacity: 0.05;
  background-image:
    linear-gradient(to right, oklch(1 0 0/.6) 1px, transparent 1px),
    linear-gradient(to bottom, oklch(1 0 0/.6) 1px, transparent 1px);
  background-size: 64px 64px;
}
.what-blob {
  pointer-events: none; position: absolute; top: -128px;
  left: 50%; transform: translateX(-50%);
  height: 28rem; width: 60rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--lime) 10%, transparent);
  filter: blur(120px);
}
 
.typerows {
  margin-top: 40px;
  border-top: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  border-bottom: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
}
@media (min-width: 1024px) { .typerows { margin-top: 56px; } }
.typerow {
  position: relative; padding: 24px 0;
  display: flex; align-items: baseline; gap: 20px;
  transition: background .2s ease;
  border-top: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
}
.typerow:first-child { border-top: 0; }
@media (min-width: 1024px) {
  .typerow { padding: 36px 0; gap: 28px; }
}
.typerow:hover { background: color-mix(in oklab, var(--foreground) 2%, transparent); }
.typerow .accent-dot {
  height: 10px; width: 10px; border-radius: 9999px; flex-shrink: 0;
  transform: translateY(-0.4em);
}
.typerow p {
  flex: 1;
  font-size: clamp(2rem, 5.2vw, 4.4rem);
  font-weight: 500; line-height: 1.0; letter-spacing: -0.04em;
  min-height: 1.1em;
}
.typerow .caret {
  display: inline-block; width: 0.08em; height: 0.9em; margin-left: 4px;
  vertical-align: baseline; transform: translateY(0.1em);
}
 
.facts-bar {
  margin-top: 40px;
  border-radius: 16px;
  border: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  background: color-mix(in oklab, var(--card) 60%, transparent);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  overflow: hidden;
}
@media (min-width: 1024px) { .facts-bar { margin-top: 56px; } }
.facts-grid {
  display: grid; grid-template-columns: repeat(2, 1fr);
}
@media (min-width: 1024px) { .facts-grid { grid-template-columns: repeat(4, 1fr); } }
.fact-cell {
  position: relative; overflow: hidden;
  padding: 24px;
  border-top: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
}
.fact-cell:nth-child(-n+2) { border-top: 0; }
@media (min-width: 1024px) {
  .fact-cell { padding: 28px; border-top: 0; border-left: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent); }
  .fact-cell:nth-child(1) { border-left: 0; }
}
.fact-cell::before {
  content: ""; position: absolute; top: -56px; right: -56px;
  width: 128px; height: 128px; border-radius: 9999px;
  filter: blur(48px); opacity: 0.25;
  transition: opacity .3s ease;
  background: var(--c);
}
.fact-cell:hover::before { opacity: 0.6; }
.fact-label {
  position: relative;
  font-size: 10px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.24em;
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
}
.fact-value {
  position: relative; margin-top: 12px;
  font-size: clamp(1.5rem, 2vw, 1.7rem);
  font-weight: 600; letter-spacing: -0.02em; color: var(--foreground); line-height: 1.2;
}
.fact-rule {
  position: relative; margin-top: 16px;
  height: 2px; width: 32px; border-radius: 9999px;
  background: var(--c);
}
 
/* ========== How it works ========== */
.how-section {
  position: relative; isolation: isolate; overflow: hidden;
  padding: 40px 0 80px;
}
@media (min-width: 1024px) { .how-section { padding: 56px 0 112px; } }
.how-grid-lines {
  pointer-events: none; position: absolute; inset: 0; opacity: 0.04;
  background-image:
    linear-gradient(to right, oklch(1 0 0/.6) 1px, transparent 1px),
    linear-gradient(to bottom, oklch(1 0 0/.6) 1px, transparent 1px);
  background-size: 80px 80px;
}
.how-blob-1 {
  pointer-events: none; position: absolute; top: -96px; left: -96px;
  height: 26rem; width: 26rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--cyan-glow) 10%, transparent);
  filter: blur(120px);
}
.how-blob-2 {
  pointer-events: none; position: absolute; bottom: -96px; right: -96px;
  height: 26rem; width: 26rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--violet-glow) 10%, transparent);
  filter: blur(120px);
}
.steps-grid {
  margin-top: 40px;
  display: grid; gap: 12px;
  grid-template-columns: 1fr;
  position: relative;
}
@media (min-width: 1024px) { .steps-grid { margin-top: 56px; } }
@media (min-width: 640px) { .steps-grid { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .steps-grid { grid-template-columns: repeat(4, 1fr); } }
.steps-thread {
  pointer-events: none; display: none;
  position: absolute; top: 52px; left: 12.5%; right: 12.5%; height: 1px;
  background: linear-gradient(to right,
    color-mix(in oklab, var(--lime) 30%, transparent),
    color-mix(in oklab, var(--violet-glow) 30%, transparent),
    color-mix(in oklab, var(--magenta) 30%, transparent));
}
@media (min-width: 1024px) { .steps-thread { display: block; } }
.step-card {
  position: relative; overflow: hidden;
  border-radius: 16px;
  border: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  background: color-mix(in oklab, var(--card) 80%, transparent);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
  padding: 28px; height: 100%;
  transition: transform .3s ease, box-shadow .3s ease;
}
.step-card::before {
  content: ""; position: absolute; top: -64px; right: -64px;
  width: 128px; height: 128px; border-radius: 9999px;
  filter: blur(48px); opacity: 0.3;
  background: var(--c);
  transition: opacity .3s ease;
}
.step-card:hover { transform: translateY(-4px); box-shadow: 0 20px 60px -20px var(--c); }
.step-card:hover::before { opacity: 0.7; }
.step-head {
  position: relative;
  display: flex; align-items: center; justify-content: space-between;
}
.step-head .left { display: inline-flex; align-items: center; gap: 8px; }
.step-head .dot {
  height: 6px; width: 6px; border-radius: 9999px;
  background: var(--c); box-shadow: 0 0 14px var(--c);
}
.step-head .label {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
}
.step-head .arrow {
  display: inline-flex; align-items: center; justify-content: center;
  height: 28px; width: 28px; border-radius: 9999px;
  border: 1px solid color-mix(in oklab, var(--c) 50%, transparent);
  color: var(--c);
}
.step-head .arrow svg { width: 14px; height: 14px; }
.step-name {
  position: relative; margin-top: 32px;
  font-size: 1.5rem; font-weight: 500; letter-spacing: -0.02em;
  color: var(--c);
}
.step-body {
  position: relative; margin-top: 12px;
  font-size: 15px; color: color-mix(in oklab, var(--foreground) 70%, transparent);
  line-height: 1.7;
}
.step-rule {
  position: relative; margin-top: 24px;
  height: 2px; width: 40px; border-radius: 9999px;
  background: var(--c);
}
 
/* ========== Who can apply ========== */
.who-section {
  position: relative; background: var(--surface);
  padding: 48px 0 64px;
}
@media (min-width: 1024px) { .who-section { padding: 64px 0; } }
.who-grid {
  margin-top: 56px;
  display: grid; gap: 16px;
  grid-template-columns: 1fr;
}
@media (min-width: 1024px) { .who-grid { grid-template-columns: repeat(2, 1fr); } }
.who-card-yes {
  border-radius: 16px;
  border: 1px solid color-mix(in oklab, var(--lime) 30%, transparent);
  background: linear-gradient(to bottom right, color-mix(in oklab, var(--lime) 8%, transparent), transparent);
  padding: 28px;
  height: 100%;
}
@media (min-width: 1024px) { .who-card-yes { padding: 36px; } }
.who-card-no {
  border-radius: 16px;
  border: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent);
  background: var(--card);
  padding: 28px;
  height: 100%;
}
@media (min-width: 1024px) { .who-card-no { padding: 36px; } }
.who-label-yes {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em; color: var(--lime);
}
.who-label-no {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em; color: color-mix(in oklab, var(--foreground) 55%, transparent);
}
.who-list { margin-top: 28px; display: flex; flex-direction: column; gap: 20px; }
.who-list li { display: flex; gap: 16px; }
.who-num {
  font-weight: 500; font-size: 14px; padding-top: 2px;
  width: 28px; flex-shrink: 0;
}
.who-card-yes .who-num { color: var(--lime); }
.who-card-no .who-num { color: color-mix(in oklab, var(--foreground) 40%, transparent); }
.who-text { font-size: 15px; line-height: 1.7; }
.who-card-yes .who-text { color: color-mix(in oklab, var(--foreground) 85%, transparent); }
.who-card-no .who-text { color: color-mix(in oklab, var(--foreground) 80%, transparent); }
 
/* ========== FAQ ========== */
.faq-section { position: relative; padding: 48px 0; }
@media (min-width: 1024px) { .faq-section { padding: 64px 0; } }
.faq-grid {
  margin-top: 48px;
  display: grid; gap: 48px 40px;
  grid-template-columns: 1fr;
}
@media (min-width: 1024px) { .faq-grid { grid-template-columns: repeat(2, 1fr); } }
.faq-group h3 {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em; color: var(--lime);
}
.faq-accordion { margin-top: 12px; }
.faq-item { border-bottom: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent); }
.faq-trigger {
  width: 100%; display: flex; align-items: center; justify-content: space-between;
  text-align: left; padding: 20px 0;
  font-size: 16px; font-weight: 500;
  color: var(--foreground);
  transition: color .2s ease;
}
.faq-trigger:hover { color: var(--lime); }
.faq-trigger svg {
  width: 16px; height: 16px;
  color: color-mix(in oklab, var(--foreground) 60%, transparent);
  transition: transform .25s ease;
  flex-shrink: 0;
}
.faq-trigger[aria-expanded="true"] svg { transform: rotate(180deg); }
.faq-content {
  max-height: 0; overflow: hidden;
  transition: max-height .35s ease;
}
.faq-content-inner {
  padding: 0 0 20px;
  font-size: 15px;
  color: color-mix(in oklab, var(--foreground) 65%, transparent);
  line-height: 1.7;
}
 
/* ========== Apply form ========== */
.apply-section {
  position: relative; isolation: isolate; overflow: hidden;
  background: var(--surface);
  padding: 80px 0;
}
@media (min-width: 1024px) { .apply-section { padding: 112px 0; } }
.apply-grid-lines {
  pointer-events: none; position: absolute; inset: 0; opacity: 0.05;
  background-image:
    linear-gradient(to right, oklch(1 0 0/.6) 1px, transparent 1px),
    linear-gradient(to bottom, oklch(1 0 0/.6) 1px, transparent 1px);
  background-size: 64px 64px;
}
.apply-blob-1 {
  pointer-events: none; position: absolute; top: -128px; left: -128px;
  height: 28rem; width: 28rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--lime) 10%, transparent);
  filter: blur(120px);
}
.apply-blob-2 {
  pointer-events: none; position: absolute; bottom: -128px; right: -128px;
  height: 28rem; width: 28rem; border-radius: 9999px;
  background: color-mix(in oklab, var(--violet-glow) 10%, transparent);
  filter: blur(120px);
}
.apply-inner { position: relative; max-width: 1100px; margin: 0 auto; padding: 0 24px; }
@media (min-width: 1024px) { .apply-inner { padding: 0 40px; } }
 
.apply-card-wrap {
  position: relative;
  margin-top: 48px;
  border-radius: 24px;
  padding: 1.5px;
  background: conic-gradient(from var(--angle, 0deg), var(--lime), var(--cyan-glow), var(--violet-glow), var(--lime));
  box-shadow: 0 40px 140px -40px color-mix(in oklab, var(--lime) 35%, transparent);
  animation: spin-border 12s linear infinite;
}
@media (min-width: 1024px) { .apply-card-wrap { margin-top: 56px; } }
.apply-card {
  position: relative;
  border-radius: calc(24px - 1.5px);
  background: color-mix(in oklab, var(--card) 85%, transparent);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  padding: 24px;
}
@media (min-width: 640px) { .apply-card { padding: 36px; } }
@media (min-width: 1024px) { .apply-card { padding: 48px; } }
.apply-top-line {
  pointer-events: none; position: absolute; top: -1px; left: 40px; right: 40px; height: 1px;
  background: linear-gradient(to right, transparent, var(--lime), transparent);
}
.apply-head {
  display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
  gap: 12px; margin-bottom: 32px;
}
.apply-head h3 {
  font-size: clamp(1.5rem, 2.4vw, 1.875rem);
  font-weight: 500; letter-spacing: -0.01em;
}
.spots-pill {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  background: color-mix(in oklab, var(--lime) 15%, transparent);
  border: 1px solid color-mix(in oklab, var(--lime) 30%, transparent);
  padding: 4px 12px;
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.18em; color: var(--lime);
}
 
/* ============================================================
   GRAVITY FORMS — restyled to match the Procurement Futures Fund
   design language (dark, lime accent, glassy inputs, pill submit).
   Selectors are scoped to #formContainer so we don't leak styles.
   Includes overrides for both classic and GF 2.5+ markup.
   ============================================================ */
 
/* Reset & container ------------------------------------------------ */
#formContainer .gform_wrapper,
#formContainer .gform_wrapper.gravity-theme,
#formContainer .gform_wrapper.gravity-theme form,
#formContainer .gform_wrapper form {
  margin: 0;
  padding: 0;
  background: transparent;
  color: var(--foreground);
  font-family: var(--font-display);
  font-size: 15px;
  line-height: 1.6;
}
 
#formContainer .gform_heading,
#formContainer .gform_title,
#formContainer .gform_description { display: none; }
 
#formContainer .gform_required_legend { display: none; }
 
/* Field row layout — 2-column grid, mirrors the original Lovable design */
#formContainer .gform_wrapper .gform_fields,
#formContainer .gform_wrapper.gravity-theme .gform_fields {
  display: grid;
  grid-template-columns: 1fr;
  gap: 16px !important;
  grid-row-gap: 16px !important;
  grid-column-gap: 16px !important;
  margin: 0;
  padding: 0;
  list-style: none;
}
@media (min-width: 640px) {
  #formContainer .gform_wrapper .gform_fields,
  #formContainer .gform_wrapper.gravity-theme .gform_fields {
    grid-template-columns: repeat(2, 1fr);
  }
}
 
/* Individual field cell */
#formContainer .gform_wrapper .gfield,
#formContainer .gform_wrapper.gravity-theme .gfield {
  margin: 0 !important;
  padding: 0 !important;
  width: 100%;
  max-width: 100%;
  list-style: none;
  background: transparent;
  border: 0;
}
 
/* Honeypot — keep hidden */
#formContainer .gform_validation_container,
#formContainer .gfield_visibility_hidden { display: none !important; }
 
/* Field width helpers (Gravity Forms 2.5+ uses these classes) */
#formContainer .gfield--width-full,
#formContainer .gfield.gf_full,
#formContainer .gfield.field-full {
  grid-column: 1 / -1;
}
#formContainer .gfield--width-half,
#formContainer .gfield.gf_left_half,
#formContainer .gfield.gf_right_half {
  grid-column: span 1;
}
 
/* Force textarea-containing rows to span full width */
#formContainer .gfield:has(textarea) { grid-column: 1 / -1; }
 
/* Labels — uppercase, tracked-out, muted (matches existing .field label) */
#formContainer .gform_wrapper .gfield_label,
#formContainer .gform_wrapper.gravity-theme .gfield_label {
  display: block;
  font-size: 11px;
  font-weight: 500;
  text-transform: uppercase;
  letter-spacing: 0.18em;
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
  margin: 0 0 8px 0;
  padding: 0;
  line-height: 1.4;
}
 
/* Required indicator — lime asterisk */
#formContainer .gfield_required,
#formContainer .gfield_required_text,
#formContainer .gfield_required_asterisk {
  color: var(--lime) !important;
  font-weight: 500;
  margin-left: 4px;
  text-decoration: none;
}
 
/* Field description (sub-text under label) */
#formContainer .gfield_description,
#formContainer .ginput_counter {
  font-size: 11px;
  color: color-mix(in oklab, var(--foreground) 50%, transparent);
  margin-top: 6px;
  padding: 0;
}
 
/* Input container reset */
#formContainer .ginput_container,
#formContainer .ginput_container_text,
#formContainer .ginput_container_email,
#formContainer .ginput_container_number,
#formContainer .ginput_container_textarea,
#formContainer .ginput_container_select,
#formContainer .ginput_container_phone,
#formContainer .ginput_container_date,
#formContainer .ginput_container_website,
#formContainer .ginput_container_name {
  margin: 0;
  padding: 0;
}
 
/* The actual input controls — mirrors .field input/textarea exactly */
#formContainer input[type="text"],
#formContainer input[type="email"],
#formContainer input[type="url"],
#formContainer input[type="number"],
#formContainer input[type="tel"],
#formContainer input[type="password"],
#formContainer input[type="search"],
#formContainer input[type="date"],
#formContainer input[type="month"],
#formContainer input[type="time"],
#formContainer input[type="week"],
#formContainer textarea,
#formContainer select {
  width: 100% !important;
  max-width: 100% !important;
  border-radius: 12px !important;
  background: color-mix(in oklab, var(--foreground) 4%, transparent) !important;
  border: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent) !important;
  padding: 12px 16px !important;
  font-size: 15px !important;
  font-family: var(--font-display) !important;
  color: var(--foreground) !important;
  outline: none !important;
  box-shadow: none !important;
  transition: border-color .2s ease, background-color .2s ease, box-shadow .2s ease;
  -webkit-appearance: none;
  appearance: none;
  line-height: 1.5;
  height: auto;
  min-height: 0;
}
 
#formContainer textarea {
  resize: vertical;
  min-height: 120px;
  line-height: 1.6;
}
 
/* Placeholders */
#formContainer input::placeholder,
#formContainer textarea::placeholder,
#formContainer select::placeholder {
  color: color-mix(in oklab, var(--foreground) 35%, transparent) !important;
  opacity: 1;
}
 
/* Focus state — lime border + slightly brighter bg */
#formContainer input:focus,
#formContainer textarea:focus,
#formContainer select:focus {
  border-color: color-mix(in oklab, var(--lime) 50%, transparent) !important;
  background: color-mix(in oklab, var(--foreground) 6%, transparent) !important;
  box-shadow: 0 0 0 3px color-mix(in oklab, var(--lime) 12%, transparent) !important;
}
 
/* Browser autofill — keep dark theme */
#formContainer input:-webkit-autofill,
#formContainer textarea:-webkit-autofill,
#formContainer select:-webkit-autofill {
  -webkit-text-fill-color: var(--foreground) !important;
  -webkit-box-shadow: 0 0 0 1000px color-mix(in oklab, var(--card) 95%, transparent) inset !important;
  caret-color: var(--foreground);
  transition: background-color 5000s ease-in-out 0s;
}
 
/* Select dropdown — custom caret */
#formContainer select {
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a3e635' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>") !important;
  background-repeat: no-repeat !important;
  background-position: right 16px center !important;
  background-size: 16px !important;
  padding-right: 44px !important;
}
#formContainer select option {
  background: var(--card);
  color: var(--foreground);
}
 
/* Number input — hide native spinners on Firefox + WebKit */
#formContainer input[type="number"] { -moz-appearance: textfield; }
#formContainer input[type="number"]::-webkit-outer-spin-button,
#formContainer input[type="number"]::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }
 
/* Name composite (first/last) — let GF lay it out in two sub-columns */
#formContainer .ginput_complex,
#formContainer .ginput_complex.ginput_container {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
#formContainer .ginput_complex .name_first,
#formContainer .ginput_complex .name_last,
#formContainer .ginput_complex .ginput_full,
#formContainer .ginput_complex .ginput_left,
#formContainer .ginput_complex .ginput_right {
  width: 100% !important;
  padding: 0 !important;
}
#formContainer .ginput_complex label {
  font-size: 10px !important;
  text-transform: uppercase;
  letter-spacing: 0.18em;
  color: color-mix(in oklab, var(--foreground) 45%, transparent) !important;
  margin-top: 6px;
}
 
/* Checkbox / radio — restyle for dark theme */
#formContainer .gfield_checkbox,
#formContainer .gfield_radio {
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin: 0;
  padding: 0;
}
#formContainer .gfield_checkbox li,
#formContainer .gfield_radio li,
#formContainer .gchoice {
  display: flex !important;
  align-items: flex-start;
  gap: 10px;
  margin: 0 !important;
  padding: 0 !important;
  list-style: none;
  background: transparent;
}
#formContainer .gfield_checkbox input[type="checkbox"],
#formContainer .gfield_radio input[type="radio"],
#formContainer input[type="checkbox"],
#formContainer input[type="radio"] {
  -webkit-appearance: none;
  appearance: none;
  width: 18px !important;
  height: 18px !important;
  margin: 2px 0 0 0 !important;
  padding: 0 !important;
  background: color-mix(in oklab, var(--foreground) 4%, transparent) !important;
  border: 1px solid color-mix(in oklab, var(--foreground) 25%, transparent) !important;
  cursor: pointer;
  flex-shrink: 0;
  transition: background .2s ease, border-color .2s ease;
}
#formContainer input[type="checkbox"] { border-radius: 4px !important; }
#formContainer input[type="radio"] { border-radius: 9999px !important; }
#formContainer input[type="checkbox"]:checked,
#formContainer input[type="radio"]:checked {
  background: var(--lime) !important;
  border-color: var(--lime) !important;
}
#formContainer input[type="checkbox"]:checked::after {
  content: ""; display: block;
  width: 5px; height: 9px;
  border: solid var(--ink); border-width: 0 2px 2px 0;
  transform: rotate(45deg) translate(1px, -1px);
  margin: 1px auto 0;
}
#formContainer input[type="radio"]:checked::after {
  content: ""; display: block;
  width: 6px; height: 6px;
  border-radius: 9999px;
  background: var(--ink);
  margin: 5px auto 0;
}
#formContainer .gfield_checkbox label,
#formContainer .gfield_radio label,
#formContainer .gchoice label {
  font-size: 14px !important;
  font-weight: 400 !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
  color: color-mix(in oklab, var(--foreground) 85%, transparent) !important;
  margin: 0 !important;
  cursor: pointer;
  line-height: 1.5;
}
 
/* Consent / GDPR checkbox */
#formContainer .ginput_container_consent {
  display: flex; align-items: flex-start; gap: 10px;
}
#formContainer .ginput_container_consent label {
  font-size: 13px !important;
  color: color-mix(in oklab, var(--foreground) 70%, transparent) !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
}
 
/* Validation — errors */
#formContainer .gfield_error,
#formContainer .gfield.gfield_error {
  background: transparent !important;
  border: 0 !important;
  padding: 0 !important;
}
#formContainer .gfield_error input,
#formContainer .gfield_error textarea,
#formContainer .gfield_error select {
  border-color: color-mix(in oklab, var(--magenta) 60%, transparent) !important;
  background: color-mix(in oklab, var(--magenta) 6%, transparent) !important;
}
#formContainer .gfield_validation_message,
#formContainer .validation_message,
#formContainer .gfield_error .gfield_label {
  color: color-mix(in oklab, var(--magenta) 85%, var(--foreground)) !important;
}
#formContainer .gfield_validation_message {
  font-size: 12px;
  margin-top: 6px;
  padding: 0;
  background: transparent;
  border: 0;
}
#formContainer .gform_validation_errors,
#formContainer .validation_error {
  background: color-mix(in oklab, var(--magenta) 10%, transparent) !important;
  border: 1px solid color-mix(in oklab, var(--magenta) 40%, transparent) !important;
  color: color-mix(in oklab, var(--magenta) 90%, var(--foreground)) !important;
  border-radius: 12px !important;
  padding: 14px 18px !important;
  margin-bottom: 20px !important;
  font-size: 14px !important;
  font-weight: 500 !important;
}
#formContainer .gform_validation_errors > h2,
#formContainer .gform_validation_errors .gform_submission_error {
  color: inherit !important;
  font-size: 14px !important;
  font-weight: 500 !important;
  margin: 0 !important;
  padding: 0 !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
}
 
/* Submit / footer area — flex with helper text on the left */
#formContainer .gform_footer,
#formContainer .gform_wrapper .gform_footer,
#formContainer .gform_wrapper.gravity-theme .gform_footer {
  grid-column: 1 / -1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-end;
  gap: 16px;
  margin: 24px 0 0 0 !important;
  padding: 8px 0 0 0 !important;
  border: 0;
}
@media (min-width: 640px) {
  #formContainer .gform_footer {
    flex-direction: row;
    justify-content: space-between;
  }
}
 
/* Helper line — injected via JS before the submit button */
#formContainer .apply-helper {
  font-size: 12px;
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
  text-align: center;
  order: 1;
  flex: 1;
}
@media (min-width: 640px) {
  #formContainer .apply-helper { text-align: left; order: 0; }
}
 
/* Submit button — pill, lime, glow (mirrors original .btn-submit) */
#formContainer .gform_button,
#formContainer input[type="submit"].gform_button,
#formContainer .gform_wrapper .gform_button {
  display: inline-flex !important;
  align-items: center !important;
  justify-content: center !important;
  gap: 8px;
  border-radius: 9999px !important;
  background: var(--lime) !important;
  color: var(--ink) !important;
  padding: 14px 28px !important;
  font-size: 14px !important;
  font-weight: 600 !important;
  font-family: var(--font-display) !important;
  letter-spacing: 0 !important;
  text-transform: none !important;
  border: 0 !important;
  box-shadow: 0 0 60px -8px var(--lime) !important;
  transition: box-shadow .3s ease, transform .2s ease, opacity .2s ease !important;
  cursor: pointer;
  width: auto !important;
  min-width: 0;
  height: auto;
  line-height: 1;
  order: 2;
  -webkit-appearance: none;
  appearance: none;
}
#formContainer .gform_button:hover {
  box-shadow: 0 0 80px -2px var(--lime) !important;
}
#formContainer .gform_button:active { transform: translateY(1px); }
#formContainer .gform_button:disabled,
#formContainer .gform_button[disabled] { opacity: 0.6; cursor: not-allowed; }
 
/* AJAX spinner — recolor to lime */
#formContainer .gform_ajax_spinner {
  margin-left: 12px;
  width: 16px; height: 16px;
  filter: hue-rotate(80deg) saturate(2) brightness(1.4);
  vertical-align: middle;
}
 
/* Confirmation message (after submit) — mirror .success-box */
#formContainer .gform_confirmation_wrapper,
#formContainer .gform_confirmation_message,
#formContainer .gform_confirmation_message_463 {
  border-radius: 16px !important;
  border: 1px solid color-mix(in oklab, var(--lime) 30%, transparent) !important;
  background: color-mix(in oklab, var(--lime) 6%, transparent) !important;
  padding: 32px !important;
  text-align: center !important;
  color: color-mix(in oklab, var(--foreground) 80%, transparent) !important;
  font-size: 15px !important;
  line-height: 1.6 !important;
}
#formContainer .gform_confirmation_message h1,
#formContainer .gform_confirmation_message h2,
#formContainer .gform_confirmation_message h3,
#formContainer .gform_confirmation_message strong {
  color: var(--lime) !important;
  font-weight: 500 !important;
  font-size: 1.5rem !important;
  letter-spacing: -0.01em !important;
  margin: 0 0 8px 0 !important;
}
 
/* Page progress bar (multi-page forms) */
#formContainer .gf_progressbar_wrapper {
  margin: 0 0 24px 0;
}
#formContainer .gf_progressbar {
  background: color-mix(in oklab, var(--foreground) 6%, transparent) !important;
  border: 1px solid color-mix(in oklab, var(--foreground) 10%, transparent) !important;
  border-radius: 9999px !important;
  height: 6px !important;
  overflow: hidden;
}
#formContainer .gf_progressbar_percentage {
  background: var(--lime) !important;
  height: 100% !important;
  border-radius: 9999px !important;
  color: transparent !important;
}
#formContainer .gf_progressbar_title {
  font-size: 11px !important;
  text-transform: uppercase;
  letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 55%, transparent) !important;
  margin-bottom: 8px !important;
}
 
/* Previous-page button (multi-page) — ghost style */
#formContainer .gform_previous_button {
  display: inline-flex !important;
  align-items: center !important;
  border-radius: 9999px !important;
  background: color-mix(in oklab, var(--foreground) 6%, transparent) !important;
  border: 1px solid color-mix(in oklab, var(--foreground) 15%, transparent) !important;
  color: var(--foreground) !important;
  padding: 14px 24px !important;
  font-size: 14px !important;
  font-weight: 500 !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
}
 
/* File upload */
#formContainer .ginput_container_fileupload input[type="file"] {
  background: color-mix(in oklab, var(--foreground) 4%, transparent) !important;
  border: 1px dashed color-mix(in oklab, var(--foreground) 20%, transparent) !important;
  border-radius: 12px !important;
  padding: 14px 16px !important;
  color: color-mix(in oklab, var(--foreground) 70%, transparent) !important;
  font-size: 13px !important;
}
 
/* Hide GF heading/legend constructs that don't belong inside our card */
#formContainer .gform_required_legend,
#formContainer legend.gfield_label { padding-top: 0; }
 
/* Strip any legacy GF margin between fields the framework injects */
#formContainer .gform_wrapper ul.gform_fields li.gfield {
  margin-bottom: 0 !important;
  padding-right: 0 !important;
}
 
/* GF wraps inputs in a span we want to behave block-level */
#formContainer .ginput_container input,
#formContainer .ginput_container textarea,
#formContainer .ginput_container select {
  display: block;
}
 
/* GF 2.5+ Theme Framework — drop any inherited padding/background on rows */
#formContainer .gform-theme--foundation,
#formContainer .gform-theme--framework { background: transparent !important; }
 
/* ========== Final CTA ========== */
.final-section {
  position: relative; overflow: hidden;
  padding: 96px 0;
}
@media (min-width: 1024px) { .final-section { padding: 144px 0; } }
.final-video {
  position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.3;
}
.final-aurora {
  position: absolute; inset: 0; background: var(--grad-aurora);
  opacity: 0.8; mix-blend-mode: screen;
}
.final-dark {
  position: absolute; inset: 0;
  background: linear-gradient(to bottom,
    color-mix(in oklab, var(--background) 70%, transparent),
    color-mix(in oklab, var(--background) 60%, transparent),
    var(--background));
}
.final-inner {
  position: relative; max-width: 1100px; margin: 0 auto;
  padding: 0 24px; text-align: center;
}
@media (min-width: 1024px) { .final-inner { padding: 0 40px; } }
.final-pill {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  border: 1px solid color-mix(in oklab, var(--foreground) 15%, transparent);
  background: color-mix(in oklab, var(--foreground) 6%, transparent);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  padding: 6px 14px;
}
.final-pill svg { width: 12px; height: 12px; color: var(--lime); }
.final-pill span {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 80%, transparent);
}
.final-h2 {
  margin-top: 24px;
  font-size: clamp(3rem, 6vw, 4.5rem);
  font-weight: 500; line-height: 0.98; letter-spacing: -0.03em;
}
.final-h2 .accent {
  font-family: var(--font-serif); font-style: italic;
  background: linear-gradient(to right, var(--lime), var(--cyan-glow), var(--violet-glow));
  -webkit-background-clip: text; background-clip: text;
  -webkit-text-fill-color: transparent; color: transparent;
}
.final-p {
  margin-top: 24px;
  font-size: clamp(1.125rem, 1.4vw, 1.25rem);
  color: color-mix(in oklab, var(--foreground) 70%, transparent);
  max-width: 36rem; margin-left: auto; margin-right: auto; line-height: 1.7;
}
.final-cta-row {
  margin-top: 40px;
  display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 12px;
}
@media (min-width: 640px) { .final-cta-row { flex-direction: row; } }
.final-cta-row .note {
  font-size: 12px; text-transform: uppercase; letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 55%, transparent);
}
 
/* btn-submit (used outside the GF form on the Final CTA) */
.btn-submit {
  display: inline-flex; align-items: center; gap: 8px;
  border-radius: 9999px;
  background: var(--lime); color: var(--ink);
  padding: 14px 28px;
  font-size: 14px; font-weight: 600;
  box-shadow: 0 0 60px -8px var(--lime);
  transition: box-shadow .3s ease;
}
.btn-submit:hover { box-shadow: 0 0 80px -2px var(--lime); }
.btn-submit svg { width: 16px; height: 16px; transition: transform .2s ease; }
.btn-submit:hover svg { transform: translateX(4px); }
 
/* ========== Footer ========== */
.site-footer {
  background: var(--background);
  border-top: 1px solid var(--border);
}
.footer-grid {
  max-width: 1400px; margin: 0 auto; padding: 56px 24px;
  display: grid; gap: 40px;
  grid-template-columns: 1fr;
}
@media (min-width: 1024px) { .footer-grid { padding: 56px 40px; } }
@media (min-width: 768px) {
  .footer-grid { grid-template-columns: 6fr 3fr 3fr; }
}
.footer-tagline {
  margin-top: 20px;
  font-size: clamp(1.5rem, 2vw, 1.875rem);
  font-weight: 500; letter-spacing: -0.01em;
  max-width: 28rem; line-height: 1.25;
}
.footer-fy {
  margin-top: 12px;
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 50%, transparent);
}
.footer-h4 {
  font-size: 11px; font-weight: 500; text-transform: uppercase;
  letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 50%, transparent);
}
.footer-nav { margin-top: 20px; display: flex; flex-direction: column; gap: 12px; font-size: 14px; }
.footer-nav a {
  color: color-mix(in oklab, var(--foreground) 80%, transparent);
  transition: color .2s ease;
}
.footer-nav a:hover { color: var(--lime); }
.footer-email {
  display: inline-block; margin-top: 20px; font-size: 14px;
  color: color-mix(in oklab, var(--foreground) 80%, transparent);
  transition: color .2s ease;
}
.footer-email:hover { color: var(--lime); }
.footer-band { border-top: 1px solid var(--border); }
.footer-band-inner {
  max-width: 1400px; margin: 0 auto; padding: 20px 24px;
  display: flex; align-items: center; justify-content: space-between;
  font-size: 11px; text-transform: uppercase; letter-spacing: 0.22em;
  color: color-mix(in oklab, var(--foreground) 45%, transparent);
  flex-wrap: wrap; gap: 12px;
}
@media (min-width: 1024px) { .footer-band-inner { padding: 20px 40px; } }
 
/* ========== Mobile sticky CTA ========== */
.mobile-cta {
  display: block;
  position: fixed; bottom: 0; left: 0; right: 0; z-index: 50;
  background: color-mix(in oklab, var(--background) 95%, transparent);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border-top: 1px solid var(--border);
  padding: 12px;
  padding-bottom: calc(12px + env(safe-area-inset-bottom, 0px));
}
@media (min-width: 768px) { .mobile-cta { display: none; } }
.mobile-cta a {
  display: flex; align-items: center; justify-content: center; gap: 8px;
  width: 100%; border-radius: 9999px;
  background: var(--lime); color: var(--ink);
  padding: 14px 20px;
  font-size: 14px; font-weight: 600;
}
.mobile-cta a svg { width: 16px; height: 16px; }
 
/* Small helpers */
.sr-only {
  position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px;
  overflow: hidden; clip: rect(0,0,0,0); white-space: nowrap; border: 0;
}
#formContainer .ginput_container_date .gfield_date_format,
#formContainer .ginput_container_date + .gfield_description.instruction,
#formContainer .gfield--type-date .gform-field-label--type-sub,
#formContainer .gfield--type-date .gfield_description,
#formContainer .gfield--type-date .ginput_container_date .screen-reader-text,
#formContainer .ginput_container_date label.screen-reader-text,
#formContainer .ginput_container_date .ui-helper-hidden-accessible {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0,0,0,0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}
 
/* Some GF versions render the hint as a sibling div with this class */
#formContainer .gfield--type-date .gform-field-label--type-sub,
#formContainer .gfield_date_format_string {
  display: none !important;
}
 
 
/* ---------- 2. HIDE "TnC (Required)" LABEL on the consent field ----------
   The consent field's main label often duplicates the checkbox text. Hide it.
   This targets ANY field whose CSS class contains "hide-label" OR any
   consent-type field. Add the CSS Class `gf-hide-label` to your TnC field
   in the GF editor for the cleanest match. */
#formContainer .gfield--type-consent > .gfield_label,
#formContainer .gfield.gf-hide-label > .gfield_label,
#formContainer .gfield.hide-label > .gfield_label,
#formContainer .ginput_container_consent > label.gfield_label {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0,0,0,0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}
 
 
/* ---------- 3. jQuery UI DATEPICKER STYLING ----------
   IMPORTANT: jQuery UI appends #ui-datepicker-div to document.body,
   so these selectors are NOT scoped to #formContainer. */
 
#ui-datepicker-div {
  /* layout */
  background: oklch(0.08 0.015 260) !important;            /* var(--card) */
  background: color-mix(in oklab, oklch(0.08 0.015 260) 96%, transparent) !important;
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
  border: 1px solid color-mix(in oklab, oklch(0.98 0.005 260) 12%, transparent) !important;
  border-radius: 12px !important;
  padding: 14px !important;
  font-family: "Geist", ui-sans-serif, system-ui, -apple-system, "Segoe UI", Roboto, sans-serif !important;
  color: oklch(0.98 0.005 260) !important;
  box-shadow: 0 30px 80px -20px rgba(0,0,0,.6), 0 0 60px -10px color-mix(in oklab, oklch(0.88 0.21 125) 25%, transparent) !important;
  z-index: 9999 !important;
  width: 100px !important;
  min-width: 280px;
  display: none;
}
 
/* Header (Prev / Month-Year / Next) */
#ui-datepicker-div .ui-datepicker-header {
  background: transparent !important;
  border: 0 !important;
  padding: 0 0 12px 0 !important;
  position: relative !important;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 8px;
}
 
#ui-datepicker-div .ui-datepicker-title {
  font-size: 14px !important;
  font-weight: 500 !important;
  color: oklch(0.98 0.005 260) !important;
  letter-spacing: -0.01em;
  display: flex;
  gap: 8px;
  flex: 1;
  justify-content: center;
  margin: 0 !important;
  line-height: 1.4 !important;
}
 
#ui-datepicker-div .ui-datepicker-title select {
  background: color-mix(in oklab, oklch(0.98 0.005 260) 4%, transparent) !important;
  border: 1px solid color-mix(in oklab, oklch(0.98 0.005 260) 12%, transparent) !important;
  border-radius: 8px !important;
  color: oklch(0.98 0.005 260) !important;
  padding: 4px 24px 4px 10px !important;
  font-size: 13px !important;
  font-family: inherit !important;
  cursor: pointer;
  outline: none;
  -webkit-appearance: none;
  appearance: none;
  background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%23a3e635' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>") !important;
  background-repeat: no-repeat !important;
  background-position: right 6px center !important;
  background-size: 12px !important;
  height: auto !important;
  min-height: 0 !important;
  box-shadow: none !important;
}
#ui-datepicker-div .ui-datepicker-title select option {
  background: oklch(0.08 0.015 260);
  color: oklch(0.98 0.005 260);
}
#ui-datepicker-div .ui-datepicker-title select:focus {
  border-color: color-mix(in oklab, oklch(0.88 0.21 125) 50%, transparent) !important;
}
 
/* Prev / Next buttons — replace text with proper chevrons */
#ui-datepicker-div .ui-datepicker-prev,
#ui-datepicker-div .ui-datepicker-next {
  position: static !important;
  top: auto !important; left: auto !important; right: auto !important;
  width: 28px !important; height: 28px !important;
  display: inline-flex !important;
  align-items: center; justify-content: center;
  border-radius: 8px !important;
  background: color-mix(in oklab, oklch(0.98 0.005 260) 6%, transparent) !important;
  border: 1px solid color-mix(in oklab, oklch(0.98 0.005 260) 12%, transparent) !important;
  cursor: pointer !important;
  transition: background .2s ease, border-color .2s ease;
  text-indent: -9999px;          /* hide "Prev"/"Next" text labels */
  overflow: hidden;
}
#ui-datepicker-div .ui-datepicker-prev:hover,
#ui-datepicker-div .ui-datepicker-next:hover {
  background: color-mix(in oklab, oklch(0.88 0.21 125) 18%, transparent) !important;
  border-color: color-mix(in oklab, oklch(0.88 0.21 125) 40%, transparent) !important;
}
#ui-datepicker-div .ui-datepicker-prev::before,
#ui-datepicker-div .ui-datepicker-next::before {
  content: "";
  position: absolute;
  text-indent: 0;
  width: 8px; height: 8px;
  border-top: 2px solid oklch(0.88 0.21 125);
  border-right: 2px solid oklch(0.88 0.21 125);
}
#ui-datepicker-div .ui-datepicker-prev::before {
  transform: rotate(-135deg);
  margin-left: 4px;
}
#ui-datepicker-div .ui-datepicker-next::before {
  transform: rotate(45deg);
  margin-right: 4px;
}
/* Hide the default jQuery UI icon span inside the buttons */
#ui-datepicker-div .ui-datepicker-prev .ui-icon,
#ui-datepicker-div .ui-datepicker-next .ui-icon {
  display: none !important;
}
 
/* Disabled state */
#ui-datepicker-div .ui-datepicker-prev.ui-state-disabled,
#ui-datepicker-div .ui-datepicker-next.ui-state-disabled {
  opacity: 0.35;
  pointer-events: none;
}
 
/* Day-of-week header row */
#ui-datepicker-div .ui-datepicker-calendar {
  width: 100% !important;
  border-collapse: separate !important;
  border-spacing: 4px !important;
  table-layout: fixed !important;
  margin: 0 !important;
}
#ui-datepicker-div .ui-datepicker-calendar thead th {
  font-size: 10px !important;
  font-weight: 500 !important;
  text-transform: uppercase;
  letter-spacing: 0.14em;
  color: color-mix(in oklab, oklch(0.98 0.005 260) 50%, transparent) !important;
  padding: 6px 0 !important;
  background: transparent !important;
  border: 0 !important;
  text-align: center;
}
 
/* Date cells */
#ui-datepicker-div .ui-datepicker-calendar td {
  padding: 0 !important;
  border: 0 !important;
  background: transparent !important;
  text-align: center;
}
#ui-datepicker-div .ui-datepicker-calendar td a,
#ui-datepicker-div .ui-datepicker-calendar td span {
  display: inline-flex !important;
  align-items: center;
  justify-content: center;
  width: 32px; height: 32px;
  padding: 0 !important;
  margin: 0 !important;
  border-radius: 8px !important;
  background: color-mix(in oklab, oklch(0.98 0.005 260) 3%, transparent) !important;
  border: 1px solid transparent !important;
  color: oklch(0.98 0.005 260) !important;
  font-size: 13px !important;
  font-weight: 400 !important;
  text-decoration: none !important;
  text-align: center !important;
  cursor: pointer;
  transition: background .15s ease, border-color .15s ease, color .15s ease;
  line-height: 1 !important;
}
#ui-datepicker-div .ui-datepicker-calendar td a:hover {
  background: color-mix(in oklab, oklch(0.88 0.21 125) 18%, transparent) !important;
  border-color: color-mix(in oklab, oklch(0.88 0.21 125) 40%, transparent) !important;
  color: oklch(0.88 0.21 125) !important;
}
 
/* Days from previous/next month (faded) */
#ui-datepicker-div .ui-datepicker-other-month a,
#ui-datepicker-div .ui-datepicker-other-month span,
#ui-datepicker-div .ui-datepicker-unselectable span {
  background: transparent !important;
  color: color-mix(in oklab, oklch(0.98 0.005 260) 25%, transparent) !important;
  cursor: default;
}
 
/* Today highlight */
#ui-datepicker-div .ui-datepicker-today a,
#ui-datepicker-div .ui-datepicker-today span,
#ui-datepicker-div .ui-state-highlight {
  background: color-mix(in oklab, oklch(0.88 0.21 125) 12%, transparent) !important;
  border-color: color-mix(in oklab, oklch(0.88 0.21 125) 40%, transparent) !important;
  color: oklch(0.88 0.21 125) !important;
  font-weight: 500 !important;
}
 
/* Selected / active state */
#ui-datepicker-div .ui-state-active,
#ui-datepicker-div .ui-datepicker-calendar td a.ui-state-active {
  background: oklch(0.88 0.21 125) !important;
  border-color: oklch(0.88 0.21 125) !important;
  color: oklch(0.04 0.01 260) !important;
  font-weight: 600 !important;
  box-shadow: 0 0 18px -2px color-mix(in oklab, oklch(0.88 0.21 125) 70%, transparent) !important;
}
 
/* Kill stray jQuery-UI focus outlines */
#ui-datepicker-div *:focus { outline: none !important; }
 
/* Mobile — slightly smaller cells */
@media (max-width: 480px) {
  #ui-datepicker-div { padding: 12px !important; min-width: 260px; }
  #ui-datepicker-div .ui-datepicker-calendar td a,
  #ui-datepicker-div .ui-datepicker-calendar td span {
    width: 30px; height: 30px; font-size: 12px !important;
  }
}
/* Replace "(Required)" text with a lime asterisk */
#formContainer .gfield_required {
  color: var(--lime) !important;
  font-weight: 500;
  margin-left: 4px;
  font-size: inherit;
}

/* Hide the literal "(Required)" / "Required" text but keep it for screen readers */
#formContainer .gfield_required .gfield_required_text,
#formContainer .gfield_required > span:not(.gfield_required_asterisk) {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0,0,0,0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}

/* Inject the asterisk visually */
#formContainer .gfield_required::before {
  content: "*";
  color: var(--lime);
  font-weight: 600;
  margin-right: 2px;
}

/* If GF already outputs its own asterisk span, show it and hide our pseudo */
#formContainer .gfield_required:has(.gfield_required_asterisk)::before {
  content: none;
}
#formContainer .gfield_required_asterisk {
  color: var(--lime) !important;
  font-weight: 600;
  font-size: inherit;
}
</style>
</head>
<body>

<div class="grain-overlay" aria-hidden="true"></div>

<!-- ============ NAV ============ -->
<header class="nav" id="nav">
  <div class="nav-inner">
    <a href="#top" class="brand">
      <span class="brand-mark">Z</span>
      <span class="brand-name">Procurement Futures Fund</span>
      <span class="brand-tag">A Zycus Program</span>
    </a>
    <div class="nav-actions">
      <a href="#how" class="nav-link">How it works</a>
      <a href="#faq" class="nav-link">FAQ</a>
      <a href="#apply" class="btn-pill" data-magnetic>
        Apply now
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
      </a>
    </div>
  </div>
</header>

<!-- ============ HERO ============ -->
<section id="top" class="hero">
  <video class="hero-bg-video" autoplay muted loop playsinline preload="auto" aria-hidden="true">
    <source src="https://videos.pexels.com/video-files/3129957/3129957-uhd_3840_2160_25fps.mp4" type="video/mp4">
    <source src="https://videos.pexels.com/video-files/2887463/2887463-uhd_2560_1440_24fps.mp4" type="video/mp4">
  </video>
  <div class="hero-overlay-dark"></div>
  <div class="hero-overlay-aurora"></div>
  <div class="hero-overlay-vignette"></div>
  <div class="hero-grid-lines"></div>

  <div class="container hero-content">
    <div class="reveal">
      <div class="pill-badge">
        <span class="pill-dot"></span>
        <span class="pill-text">Now open · Worldwide · FY26-27</span>
      </div>
    </div>

    <h1 class="reveal" data-delay="120">
      The Procurement
      <span class="hero-gradient-text">Futures</span>
      Fund.
    </h1>

    <h2 class="hero-h2 reveal" data-delay="240">
      Built for the people doing the work.
    </h2>

    <div class="reveal" data-delay="320">
      <h3 class="hero-h3">
        Choose your course. <span class="accent">We fund the leap.</span>
      </h3>
      <p class="hero-sub">
        Up to €1,000 (or local equivalent) toward any
        <span class="agentic-wrap"><span class="font-serif">Agentic AI</span><span class="caret" aria-hidden="true"></span></span>
        course. Your pick, your provider, your pace. <span class="spots">100 spots only.</span>
      </p>
    </div>

    <div class="reveal" data-delay="360">
      <div class="hero-cta-row">
        <a href="#apply" class="btn-primary apply-pulse" data-magnetic>
          Apply now
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <a href="#how" class="btn-ghost">
          <svg viewBox="0 0 24 24" fill="currentColor"><polygon points="5 3 19 12 5 21 5 3"/></svg>
          How it works
        </a>
      </div>
    </div>

    <div class="reveal" data-delay="520">
      <div class="proof-bar">
        <div class="proof-grid">
          <div class="proof-cell">
            <div class="proof-value">€1,000</div>
            <div class="proof-label">Max grant — or local equivalent</div>
          </div>
          <div class="proof-cell">
            <div class="proof-value">50%</div>
            <div class="proof-label">Of any course fee</div>
          </div>
          <div class="proof-cell">
            <div class="proof-value">100</div>
            <div class="proof-label">Spots only — first come</div>
          </div>
          <div class="proof-cell">
            <div class="proof-value">8+ yrs</div>
            <div class="proof-label">Experience needed</div>
          </div>
        </div>
        <p class="proof-foot">Paid in your local currency at the prevailing rate — USD, GBP, INR, BRL, AED and more.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ PROVIDER MARQUEE ============ -->
<section class="marquee-section">
  <div class="container">
    <p class="marquee-head">
      <span class="lime">Any of these count</span><span class="muted"> </span><span class="font-serif">and any provider we haven't listed.</span>
    </p>
  </div>
  <div class="marquee-track" id="providerMarquee"></div>
</section>

<!-- ============ WHY (figuring it out alone) ============ -->
<section class="why-section">
  <div class="why-aurora"></div>
  <div class="why-vignette"></div>
  <div class="why-blob-1"></div>
  <div class="why-blob-2"></div>

  <div class="container relative">
    <div class="reveal">
      <div class="kicker-pill">
        <span class="kicker-dot"></span>
        <span class="kicker-text">Why this exists</span>
      </div>
    </div>
  </div>

  <div class="why-marquee-wrap">
    <div class="why-marquee" id="whyMarquee"></div>
    <div class="until-now">
      <div class="reveal" data-delay="200">
        <div class="until-now-card">
          <span>Until now.</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ PEER SPOTLIGHT (flipping peers) ============ -->
<section class="peer-section">
  <div class="peer-grid"></div>
  <div class="peer-glow-center"></div>
  <div class="peer-top-line"></div>
  <div class="peer-bottom-line"></div>

  <div class="peer-head">
    <div class="reveal">
      <div class="kicker-pill">
        <span class="kicker-dot animate-pulse-soft"></span>
        <span class="kicker-text">Every other function has its thing</span>
      </div>
    </div>
  </div>

  <div class="peer-stage">
    <div id="peerFlipper">
      <div class="peer-row" id="peerCycle">
        <span class="peer-f" id="peerF">Sales</span>
        <span class="peer-has">has</span>
        <span class="peer-g" id="peerG">enablement teams.</span>
      </div>
      <div class="peer-row" id="peerFinal" style="display:none;">
        <span class="peer-final-procurement">Procurement</span>
        <span class="peer-has">has</span>
        <span class="peer-has"><span class="peer-strike">nothing.</span></span>
        <span class="peer-until">Until this fund.</span>
      </div>
    </div>
    <div class="peer-dots" id="peerDots">
      <span class="d"></span><span class="d"></span><span class="d"></span><span class="d"></span>
    </div>
  </div>
</section>

<!-- ============ WHY CONTENT ============ -->
<section class="whycontent-section">
  <div class="whycontent-blob-1"></div>
  <div class="whycontent-blob-2"></div>
  <div class="whycontent-grid-lines"></div>

  <div class="container relative">
    <div class="reveal">
      <div class="kicker-pill">
        <span class="kicker-dot"></span>
        <span class="kicker-text">Why this fund exists</span>
      </div>
    </div>

    <div class="whycontent-grid">
      <div class="reveal">
        <blockquote class="whycontent-quote">
          <p>
            The best procurement teams of <span class="lime">2030</span> are being built right now. <span class="dim">You need to be part of that.</span>
          </p>
        </blockquote>
      </div>
      <div class="reveal whycontent-side" data-delay="140">
        <p>
          Agentic AI, the systems that plan, decide, and act on their own, is moving procurement from transactional workflows to continuous, intelligent orchestration. Skills need to catch up.
        </p>
        <ul>
          <li>
            <span class="bullet"><span style="background-color:var(--lime); box-shadow:0 0 14px var(--lime);"></span></span>
            <span class="text">Autonomous negotiation agents are already closing supplier contracts without human intervention.</span>
          </li>
          <li>
            <span class="bullet"><span style="background-color:var(--cyan-glow); box-shadow:0 0 14px var(--cyan-glow);"></span></span>
            <span class="text">Intake to outcome workflows are being compressed from weeks to hours.</span>
          </li>
          <li>
            <span class="bullet"><span style="background-color:var(--violet-glow); box-shadow:0 0 14px var(--violet-glow);"></span></span>
            <span class="text">Leaders who understand agentic systems will define the next era, not react to it.</span>
          </li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- ============ WHAT WE ARE DOING (typewriter) ============ -->
<section class="what-section">
  <div class="what-grid-lines"></div>
  <div class="what-blob"></div>

  <div class="container relative">
    <div class="section-head">
      <div class="reveal">
        <div class="kicker-pill">
          <span class="kicker-dot"></span>
          <span class="kicker-text">What we are doing</span>
        </div>
      </div>
      <div class="reveal" data-delay="120">
        <h2>The whole program in three lines.</h2>
      </div>
    </div>

    <div class="typerows" id="typeRows"></div>

    <div class="reveal" data-delay="400">
      <div class="facts-bar">
        <div class="facts-grid">
          <div class="fact-cell" style="--c:var(--lime);">
            <p class="fact-label">Up to</p>
            <p class="fact-value">€1,000</p>
            <div class="fact-rule"></div>
          </div>
          <div class="fact-cell" style="--c:var(--cyan-glow);">
            <p class="fact-label">Experience</p>
            <p class="fact-value">8+ years</p>
            <div class="fact-rule"></div>
          </div>
          <div class="fact-cell" style="--c:var(--violet-glow);">
            <p class="fact-label">Providers</p>
            <p class="fact-value">CIPS / NEVI / ISM / any</p>
            <div class="fact-rule"></div>
          </div>
          <div class="fact-cell" style="--c:var(--magenta);">
            <p class="fact-label">Spots</p>
            <p class="fact-value">100 only</p>
            <div class="fact-rule"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ HOW IT WORKS ============ -->
<section id="how" class="how-section">
  <div class="how-grid-lines"></div>
  <div class="how-blob-1"></div>
  <div class="how-blob-2"></div>

  <div class="container relative">
    <div class="section-head">
      <div class="reveal">
        <div class="kicker-pill">
          <span class="kicker-dot"></span>
          <span class="kicker-text">How it works</span>
        </div>
      </div>
      <div class="reveal" data-delay="120">
        <h2>Four moves and you are in.</h2>
      </div>
    </div>

    <div class="steps-grid">
      <div class="steps-thread"></div>
      <div class="reveal">
        <div class="step-card" style="--c:var(--lime);">
          <div class="step-head">
            <span class="left"><span class="dot"></span><span class="label">Step 01</span></span>
            <span class="arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
          </div>
          <h3 class="step-name">Apply</h3>
          <p class="step-body">Pick a course, anywhere. Tell us about it in a 4-minute form.</p>
          <div class="step-rule"></div>
        </div>
      </div>
      <div class="reveal" data-delay="100">
        <div class="step-card" style="--c:var(--cyan-glow);">
          <div class="step-head">
            <span class="left"><span class="dot"></span><span class="label">Step 02</span></span>
            <span class="arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
          </div>
          <h3 class="step-name">Qualify</h3>
          <p class="step-body">8+ years in procurement is the only criterion.</p>
          <div class="step-rule"></div>
        </div>
      </div>
      <div class="reveal" data-delay="200">
        <div class="step-card" style="--c:var(--violet-glow);">
          <div class="step-head">
            <span class="left"><span class="dot"></span><span class="label">Step 03</span></span>
            <span class="arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
          </div>
          <h3 class="step-name">Complete</h3>
          <p class="step-body">You take it. You finish it. On your own steam.</p>
          <div class="step-rule"></div>
        </div>
      </div>
      <div class="reveal" data-delay="300">
        <div class="step-card" style="--c:var(--magenta);">
          <div class="step-head">
            <span class="left"><span class="dot"></span><span class="label">Step 04</span></span>
            <span class="arrow"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg></span>
          </div>
          <h3 class="step-name">Reimburse</h3>
          <p class="step-body">Half the fee lands back in your account.</p>
          <div class="step-rule"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ WHO CAN APPLY ============ -->
<section class="who-section">
  <div class="container">
    <div class="section-head">
      <div class="reveal">
        <div class="kicker-pill">
          <span class="kicker-dot"></span>
          <span class="kicker-text">Who can apply</span>
        </div>
      </div>
      <div class="reveal" data-delay="120">
        <h2>Built for procurement, by people who get it.</h2>
      </div>
    </div>
    <div class="who-grid">
      <div class="reveal">
        <div class="who-card-yes">
          <p class="who-label-yes">You are in if</p>
          <ul class="who-list">
            <li><span class="who-num">01</span><span class="who-text">8+ years in procurement, sourcing, contracts or purchasing</span></li>
            <li><span class="who-num">02</span><span class="who-text">Your organisation does $500M+ in annual revenue (smaller — case by case)</span></li>
            <li><span class="who-num">03</span><span class="who-text">You want to learn something on Agentic AI that makes you better</span></li>
            <li><span class="who-num">04</span><span class="who-text">You can pick a course, online or in person, from any provider you trust</span></li>
          </ul>
        </div>
      </div>
      <div class="reveal" data-delay="120">
        <div class="who-card-no">
          <p class="who-label-no">Sit this one out if</p>
          <ul class="who-list">
            <li><span class="who-num">01</span><span class="who-text">You work for a procurement software vendor (this is for buyers, not sellers)</span></li>
            <li><span class="who-num">02</span><span class="who-text">You are looking for a Zycus sales conversation (this program is the opposite)</span></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section id="faq" class="faq-section">
  <div class="container">
    <div class="section-head">
      <div class="reveal">
        <div class="kicker-pill">
          <span class="kicker-dot"></span>
          <span class="kicker-text">FAQ</span>
        </div>
      </div>
      <div class="reveal" data-delay="120">
        <h2>Everything you might want to ask.</h2>
      </div>
    </div>
    <div class="faq-grid" id="faqGrid"></div>
  </div>
</section>

<!-- ============ APPLY ============ -->
<section id="apply" class="apply-section">
  <div class="apply-grid-lines"></div>
  <div class="apply-blob-1"></div>
  <div class="apply-blob-2"></div>

  <div class="apply-inner">
    <div class="section-head">
      <div class="reveal">
        <div class="kicker-pill">
          <span class="kicker-dot"></span>
          <span class="kicker-text">Apply now</span>
        </div>
      </div>
      <div class="reveal" data-delay="120">
        <h2>Claim your seat in the Fund.</h2>
      </div>
      <div class="reveal" data-delay="220">
        <p class="sub">Fill it once. We review every quarter and respond within four weeks. 100 spots only.</p>
      </div>
    </div>

    <div class="reveal" data-delay="200">
      <div class="apply-card-wrap">
        <div class="apply-card">
          <div class="apply-top-line"></div>
          <div class="apply-head">
            <h3>Application form</h3>
            <span class="spots-pill">
              <span class="pill-dot"></span>
              100 spots only
            </span>
          </div>
          <div id="formContainer">
            <?php echo do_shortcode('[gravityforms id="463" ajax="true"]'); ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ FINAL CTA ============ -->
<section id="ready" class="final-section">
  <video class="final-video" autoplay muted loop playsinline aria-hidden="true">
    <source src="https://videos.pexels.com/video-files/3129957/3129957-uhd_3840_2160_25fps.mp4" type="video/mp4">
    <source src="https://videos.pexels.com/video-files/2887463/2887463-uhd_2560_1440_24fps.mp4" type="video/mp4">
  </video>
  <div class="final-aurora"></div>
  <div class="final-dark"></div>

  <div class="final-inner">
    <div class="reveal">
      <div class="final-pill">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
        <span>Open now</span>
      </div>
    </div>
    <div class="reveal" data-delay="140">
      <h2 class="final-h2">Ready to <span class="accent">back yourself?</span></h2>
    </div>
    <div class="reveal" data-delay="260">
      <p class="final-p">Applications open continuously. Reviewed every quarter. Decided by a juried committee of your peers.</p>
    </div>
    <div class="reveal" data-delay="360">
      <div class="final-cta-row">
        <a href="#apply" class="btn-submit" data-magnetic>
          Apply now
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
        </a>
        <span class="note">Takes 4 minutes · Reply within 4 weeks</span>
      </div>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
  <div class="footer-grid">
    <div>
      <div class="brand">
        <span class="brand-mark">Z</span>
        <span class="brand-name">Zycus</span>
      </div>
      <p class="footer-tagline">The Procurement Futures Fund is a global program by Zycus.</p>
      <p class="footer-fy">FY26-27</p>
    </div>
    <div>
      <h4 class="footer-h4">Navigate</h4>
      <ul class="footer-nav">
        <li><a href="#how">How it works</a></li>
        <li><a href="#faq">FAQ</a></li>
        <li><a href="#apply">Apply now</a></li>
      </ul>
    </div>
    <div>
      <h4 class="footer-h4">Questions?</h4>
      <a href="mailto:marketing@zycus.com" class="footer-email">marketing@zycus.com</a>
    </div>
  </div>
  <div class="footer-band">
    <div class="footer-band-inner">
      <span>© 2026 Zycus Inc.</span>
      <span>No pitch · No strings · No payback</span>
    </div>
  </div>
</footer>

<!-- ============ MOBILE STICKY CTA ============ -->
<div class="mobile-cta">
  <a href="#apply">
    Apply now
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
  </a>
</div>

<!-- ============ Magnetic cursor (created via JS, desktop-only) ============ -->

<script>
(function () {
  'use strict';
 
  // ----- Reveal on scroll -----
  const reveals = document.querySelectorAll('.reveal');
  const revealObs = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const delay = parseInt(el.dataset.delay || '0', 10);
        setTimeout(() => el.classList.add('is-visible'), delay);
        revealObs.unobserve(el);
      }
    });
  }, { threshold: 0.12 });
  reveals.forEach((el) => revealObs.observe(el));
 
  // ----- Nav scroll state -----
  const nav = document.getElementById('nav');
  const onScroll = () => {
    if (window.scrollY > 8) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });
 
  // ----- Provider marquee -----
  const providers = [
    "Coursera", "Udemy", "edX", "MIT xPRO", "Stanford Online",
    "Wharton Online", "DeepLearning.AI", "Andrew Ng", "Google Cloud",
    "Reforge", "Maven", "CIPS", "NEVI", "ISM", "IACCM", "APICS",
    "LinkedIn Learning", "Pluralsight", "O'Reilly", "Harvard Online",
  ];
  const sparkSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/></svg>';
  const providerMarquee = document.getElementById('providerMarquee');
  const tripled = providers.concat(providers).concat(providers);
  providerMarquee.innerHTML = tripled.map((p) =>
    '<span class="marquee-item">' + sparkSvg + p + '</span>'
  ).join('');
 
  // ----- Why marquee (Figuring it out alone.) -----
  const whyMarquee = document.getElementById('whyMarquee');
  let whyHtml = '';
  for (let i = 0; i < 6; i++) {
    whyHtml +=
      '<span class="why-word">' +
        'Figuring&nbsp;it&nbsp;out ' +
        '<span class="accent">alone.</span>' +
        '<span class="dot"></span>' +
      '</span>';
  }
  whyMarquee.innerHTML = whyHtml;
 
  // ----- Flipping peers -----
  const peers = [
    { f: "Sales",       g: "enablement teams." },
    { f: "Marketing",   g: "academies." },
    { f: "Finance",     g: "the CFA." },
    { f: "Engineering", g: "every conference on Earth." },
  ];
  const peerCycle = document.getElementById('peerCycle');
  const peerFinal = document.getElementById('peerFinal');
  const peerF = document.getElementById('peerF');
  const peerG = document.getElementById('peerG');
  const peerDots = document.getElementById('peerDots').children;
  let peerIdx = 0;
  let peerPhase = 'cycling'; // 'cycling' | 'final'
 
  function setPeerDots() {
    for (let k = 0; k < peerDots.length; k++) {
      if (peerPhase === 'final' || k <= peerIdx) peerDots[k].classList.add('active');
      else peerDots[k].classList.remove('active');
    }
  }
  function showCycle() {
    peerCycle.style.display = '';
    peerFinal.style.display = 'none';
    peerF.textContent = peers[peerIdx].f;
    peerG.textContent = peers[peerIdx].g;
    // restart animation
    peerF.style.animation = 'none'; peerG.style.animation = 'none';
    void peerF.offsetWidth; void peerG.offsetWidth;
    peerF.style.animation = 'fade-up 0.55s ease-out both';
    peerG.style.animation = 'fade-up 0.55s ease-out both';
    peerG.style.animationDelay = '0.08s';
    setPeerDots();
  }
  function showFinal() {
    peerCycle.style.display = 'none';
    peerFinal.style.display = '';
    setPeerDots();
  }
  function tickPeers() {
    if (peerPhase === 'cycling') {
      if (peerIdx >= peers.length - 1) {
        setTimeout(() => { peerPhase = 'final'; showFinal(); setTimeout(tickPeers, 5500); }, 1800);
      } else {
        setTimeout(() => { peerIdx += 1; showCycle(); tickPeers(); }, 1800);
      }
    } else {
      peerPhase = 'cycling'; peerIdx = 0; showCycle(); tickPeers();
    }
  }
  // Kick off when in view
  const peerSection = document.querySelector('.peer-section');
  const peerStartObs = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) {
        showCycle();
        setTimeout(tickPeers, 1800);
        peerStartObs.disconnect();
      }
    });
  }, { threshold: 0.3 });
  peerStartObs.observe(peerSection);
 
  // ----- Typewriter rows -----
  const typeRowsData = [
    { t: "Any course on Agentic AI in procurement.", accent: "var(--cyan-glow)" },
    { t: "Any provider in the world.",               accent: "var(--violet-glow)" },
    { t: "Half the bill is on us.",                  accent: "var(--lime)", italic: true },
  ];
  const typeRowsEl = document.getElementById('typeRows');
  typeRowsEl.innerHTML = typeRowsData.map((row, i) => {
    return ''+
      '<div class="typerow" data-row="'+i+'">' +
        '<span class="accent-dot" style="background-color:'+row.accent+'; box-shadow:0 0 28px '+row.accent+';"></span>' +
        '<p style="color:'+row.accent+';">' +
          '<span class="type-text'+(row.italic ? ' font-serif' : '')+'" data-target="'+row.t.replace(/"/g, '&quot;')+'"></span>' +
          '<span class="caret type-caret" style="background-color:'+row.accent+'; animation: caret-blink 0.9s steps(2) infinite;"></span>' +
        '</p>' +
      '</div>';
  }).join('');
 
  const SPEED = 28, GAP = 280;
  let typeStarted = false;
  function startTyping() {
    if (typeStarted) return; typeStarted = true;
    let acc = 0;
    typeRowsData.forEach((row, idx) => {
      const startDelay = acc;
      acc += row.t.length * SPEED + GAP;
      setTimeout(() => {
        const rowEl = typeRowsEl.querySelector('[data-row="'+idx+'"]');
        const textEl = rowEl.querySelector('.type-text');
        const caretEl = rowEl.querySelector('.type-caret');
        let i = 0;
        const target = row.t;
        const id = setInterval(() => {
          i += 1;
          textEl.textContent = target.slice(0, i);
          if (i >= target.length) {
            clearInterval(id);
            caretEl.style.opacity = '0';
          }
        }, SPEED);
      }, startDelay);
    });
  }
  const typeObs = new IntersectionObserver((entries) => {
    entries.forEach((e) => {
      if (e.isIntersecting) { startTyping(); typeObs.disconnect(); }
    });
  }, { threshold: 0.25 });
  typeObs.observe(typeRowsEl);
 
  // ----- FAQ -----
  const faqGroups = [
    { title: "Eligibility", items: [
      ["Who can apply?", "Anyone with 8+ years in procurement, sourcing, contracts or purchasing, working at an organisation with $500M+ in annual revenue."],
      ["What if my company is smaller?", "You are still welcome to apply and will be reviewed case by case."],
      ["Do I need to be at a director or CPO level?", "No. Seniority does not matter, only experience."],
      ["Why are procurement software vendor employees not eligible?", "Because the Fund is built for the buyers of procurement technology, not the sellers."],
    ]},
    { title: "Money", items: [
      ["How much does the Fund cover?", "Half the course fee, with a hard cap of €1,000 per person or local equivalent."],
      ["What if my course costs more than €2,000?", "You can absolutely take it. The cap stays at €1,000 and you cover the rest."],
      ["Do I get the money before or after the course?", "After. You pay first, complete the course, send us the certificate, and we reimburse."],
      ["Is the grant taxable?", "That depends on your country and your employer. Please check with a local tax advisor."],
    ]},
    { title: "Process", items: [
      ["How do I apply?", "Fill the form on this page and tell us which course you plan to take."],
      ["Is there a deadline?", "No. Applications are open continuously and reviewed every quarter."],
      ["How long does the review take?", "We respond within four weeks of your application."],
      ["Who decides who gets the grant?", "A juried committee of procurement leaders, not Zycus sales or marketing."],
    ]},
    { title: "What we expect back", items: [
      ["Do I have to use Zycus software?", "No. Not now, not ever."],
      ["Do I have to attend Zycus events?", "No, though we would love to see you at one."],
      ["Will my name be made public?", "Only if you say yes when you apply, and you can change your mind later."],
      ["Do I owe Zycus anything?", "Nothing at all, which is the entire point of this program."],
    ]},
  ];
  const chevronSvg = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>';
  const faqGrid = document.getElementById('faqGrid');
  faqGrid.innerHTML = faqGroups.map((group) => {
    const items = group.items.map(([q, a], i) => {
      const id = (group.title + '-' + i).toLowerCase().replace(/\s+/g, '-');
      return ''+
        '<div class="faq-item">' +
          '<button class="faq-trigger" aria-expanded="false" aria-controls="'+id+'">' +
            '<span>'+q+'</span>' + chevronSvg +
          '</button>' +
          '<div class="faq-content" id="'+id+'"><div class="faq-content-inner">'+a+'</div></div>' +
        '</div>';
    }).join('');
    return '<div class="reveal faq-group"><div><h3>'+group.title+'</h3><div class="faq-accordion">'+items+'</div></div></div>';
  }).join('');
  // Re-observe the newly added reveals
  faqGrid.querySelectorAll('.reveal').forEach((el) => revealObs.observe(el));
 
  // FAQ accordion (single-collapsible per group)
  faqGrid.addEventListener('click', (e) => {
    const trigger = e.target.closest('.faq-trigger'); if (!trigger) return;
    const expanded = trigger.getAttribute('aria-expanded') === 'true';
    // collapse siblings in same group
    const group = trigger.closest('.faq-accordion');
    group.querySelectorAll('.faq-trigger').forEach((t) => {
      t.setAttribute('aria-expanded', 'false');
      const c = document.getElementById(t.getAttribute('aria-controls'));
      if (c) c.style.maxHeight = '0px';
    });
    if (!expanded) {
      trigger.setAttribute('aria-expanded', 'true');
      const content = document.getElementById(trigger.getAttribute('aria-controls'));
      if (content) content.style.maxHeight = content.scrollHeight + 'px';
    }
  });
 
  // ----- Gravity Forms enhancement -----
  // 1. Inject "No spam..." helper line next to the submit button
  // 2. Re-inject after every AJAX re-render (validation errors, next page, etc.)
  function enhanceGravityForm() {
    const wrappers = document.querySelectorAll('#formContainer .gform_wrapper');
    wrappers.forEach((wrap) => {
      const footer = wrap.querySelector('.gform_footer');
      if (!footer) return;
      // Avoid duplicating
      if (!footer.querySelector('.apply-helper')) {
        const helper = document.createElement('p');
        helper.className = 'apply-helper';
        helper.textContent = 'No spam. No sales follow-ups. Decisions by a juried peer committee.';
        footer.insertBefore(helper, footer.firstChild);
      }
      // Tag the submit button with data-magnetic so the cursor expands on hover
      const btn = footer.querySelector('.gform_button, input[type="submit"]');
      if (btn && !btn.hasAttribute('data-magnetic')) btn.setAttribute('data-magnetic', '');
    });
  }
  enhanceGravityForm();
  // Gravity Forms fires this jQuery event after AJAX validation/page re-renders
  if (window.jQuery) {
    jQuery(document).on('gform_post_render', function () { enhanceGravityForm(); });
  } else {
    // Fallback: observe formContainer for DOM mutations
    const fc = document.getElementById('formContainer');
    if (fc) {
      new MutationObserver(() => enhanceGravityForm()).observe(fc, { childList: true, subtree: true });
    }
  }
 
  // ----- Magnetic cursor (desktop only) -----
  /*const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  if (fine) {
    const ring = document.createElement('div'); ring.className = 'cursor-ring'; ring.setAttribute('aria-hidden', 'true');
    const dot  = document.createElement('div'); dot.className  = 'cursor-dot';  dot.setAttribute('aria-hidden', 'true');
    document.body.appendChild(ring); document.body.appendChild(dot);
    document.documentElement.classList.add('magnetic-cursor-on');
 
    let mx = window.innerWidth/2, my = window.innerHeight/2;
    let rx = mx, ry = my;
    let hover = null;
 
    window.addEventListener('mousemove', (e) => {
      mx = e.clientX; my = e.clientY;
      dot.style.transform = 'translate3d('+mx+'px,'+my+'px,0)';
      if (hover && hover.isConnected) {
        const r = hover.getBoundingClientRect();
        const cx = r.left + r.width/2, cy = r.top + r.height/2;
        const dx = (mx - cx) * 0.25, dy = (my - cy) * 0.25;
        hover.style.transform = 'translate3d('+dx+'px,'+dy+'px,0)';
      }
    }, { passive: true });
 
    function tick() {
      rx += (mx - rx) * 0.18;
      ry += (my - ry) * 0.18;
      ring.style.transform = 'translate3d('+rx+'px,'+ry+'px,0)';
      requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);
 
    document.addEventListener('mouseover', (e) => {
      const t = e.target.closest('[data-magnetic], a, button'); if (!t) return;
      hover = t.matches('[data-magnetic]') ? t : null;
      ring.classList.add('is-hover');
    });
    document.addEventListener('mouseout', (e) => {
      const t = e.target.closest('[data-magnetic], a, button'); if (!t) return;
      if (hover) { hover.style.transform = ''; hover = null; }
      ring.classList.remove('is-hover');
    });
  }*/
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
// get_footer();
?>