<?php
/*
Template Name: Cost Advantage Calculator
Description: Custom page template for Cost Advantage Calculator
*/
get_header(); // This includes the header.php file
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Cost Advantage Calculator · Zycus × Hackett</title>
<meta name="description" content="A 90-second diagnostic that converts your reported procurement savings into the figure your CFO will actually credit.">

<!-- Font: Inter (Zycus brand standard) -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- jsPDF — client-side PDF generation for "Download Report" -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<style>
/* ============================================================
   DESIGN TOKENS — The Procurement Terminal
   ============================================================ */
:root {
  /* Palette */
  --ink: #0A1124;
  --ink-deep: #050912;
  --ink-soft: #1A2238;
  --navy: #002D72;
  --deep-blue: #003DA5;
  --teal: #00f3ff;
  --teal-glow: #00f3ff;
  --teal-dark: #1a5beb;
  --amber: #F59E0B;
  --amber-dark: #B45309;
  --crimson: #DC2626;
  --crimson-soft: #FEE2E2;
  --purple: #6244BB;

  --paper: #FAFAF7;
  --paper-tint: #F4F2EC;
  --line: #E8E5DC;
  --line-soft: #F0EDE5;
  --rule: #D4D0C3;
  --body: #1F2937;
  --body-soft: #4B5563;
  --muted: #6B7280;
  --whisper: #9CA3AF;

  --bg-teal: #E5F9F6;
  --bg-amber: #FEF3C7;
  --bg-navy: #E6EAF3;

  /* Zycus brand (buttons) */
  --zy-navy: #001a5e;
  --zy-blue: #0036B0;
  --zy-blue-mid: #2461db;
  --zy-teal: #0035af;
  --zy-teal-dark: ##0036b0;
  --btn-radius: 999px;

  /* Typography — Inter (Zycus brand standard) */
  --font-display: "Inter", sans-serif;
  --font-body: "Inter", sans-serif;
  --font-mono: "Inter", sans-serif;

  /* Motion */
  --ease-out: cubic-bezier(0.16, 1, 0.3, 1);
  --ease-in-out: cubic-bezier(0.65, 0, 0.35, 1);
  --ease-spring: cubic-bezier(0.34, 1.56, 0.64, 1);

  /* Rhythm */
  --rule-width: min(1240px, calc(100vw - 48px));
}

* { box-sizing: border-box; margin: 0; padding: 0; }

html { scroll-behavior: smooth; }

body {
  font-family: var(--font-body);
  font-weight: 400;
  font-size: 16px;
  line-height: 1.6;
  color: var(--body);
  background: var(--paper);
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
  overflow-x: hidden;
}
body.cas-modal-open { overflow: hidden; }

::selection { background: var(--teal); color: var(--ink); }

a { color: inherit; text-decoration: none; }

/* ============================================================
   NAV
   ============================================================ */
.nav {
  position: fixed;
  top: 0; left: 0; right: 0;
  z-index: 100;
  padding: 18px 0;
  background: linear-gradient(to bottom, rgba(5,9,18,0.95), rgba(5,9,18,0.7) 70%, transparent);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  transition: background 0.3s var(--ease-out);
}
.nav.is-scrolled {
  background: rgba(250,250,247,0.95);
  border-bottom: 1px solid var(--line);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
}
.nav-inner {
  width: var(--rule-width);
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
}
.nav-brand {
  display: flex;
  align-items: center;
  gap: 14px;
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  font-weight: 500;
  color: white;
  transition: color 0.3s var(--ease-out);
}
.nav.is-scrolled .nav-brand { color: var(--ink); }
.nav-logo {
  width: 32px; height: 32px;
  background: var(--teal);
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-family: var(--font-display);
  font-weight: 700;
  font-size: 16px;
  color: var(--ink);
  border-radius: 4px;
  transition: transform 0.3s var(--ease-out);
}
.nav-brand:hover .nav-logo { transform: rotate(-6deg); }
.nav-partner { opacity: 0.6; font-weight: 400; letter-spacing: 0.14em; }
.nav-meta {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.7);
  transition: color 0.3s var(--ease-out);
}
.nav.is-scrolled .nav-meta { color: var(--muted); }
.nav-meta b { color: var(--teal); font-weight: 600; }
.nav.is-scrolled .nav-meta b { color: var(--teal-dark); }

/* ============================================================
   HERO — Dark cinematic
   ============================================================ */
.hero {
  position: relative;
  min-height: 100vh;
  background: var(--ink-deep);
  color: white;
  overflow: hidden;
  display: flex;
  align-items: center;
  padding: 120px 0 80px;
}
.hero-image {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(180deg, rgba(5,9,18,0.55) 0%, rgba(5,9,18,0.75) 60%, rgba(5,9,18,0.98) 100%),
    url("https://images.unsplash.com/photo-1494412519320-aa613dfb7738?auto=format&fit=crop&w=2400&q=80");
  background-size: cover;
  background-position: center;
  opacity: 0;
  animation: hero-fade 1.6s var(--ease-out) 0.1s forwards;
}
@keyframes hero-fade { to { opacity: 1; } }
.hero-grid {
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,199,177,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,199,177,0.04) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}
.hero-noise {
  position: absolute;
  inset: 0;
  opacity: 0.04;
  mix-blend-mode: overlay;
  background-image: url("data:image/svg+xml;utf8,<svg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'><filter id='n'><feTurbulence baseFrequency='0.9' numOctaves='3'/></filter><rect width='100%25' height='100%25' filter='url(%23n)'/></svg>");
  pointer-events: none;
}
.hero-glow {
  position: absolute;
  top: 30%;
  right: -10%;
  width: 600px;
  height: 600px;
  background: radial-gradient(circle, rgba(0,199,177,0.18), transparent 70%);
  filter: blur(60px);
  pointer-events: none;
  animation: glow-drift 12s ease-in-out infinite;
}
@keyframes glow-drift {
  0%, 100% { transform: translate(0, 0) scale(1); }
  50% { transform: translate(-40px, 30px) scale(1.1); }
}

.hero-inner {
  position: relative;
  z-index: 2;
  width: var(--rule-width);
  margin: 0 auto;
  display: grid;
  grid-template-columns: 1.4fr 1fr;
  gap: 80px;
  align-items: center;
  padding: 0px 30px;
}
@media (max-width: 960px) {
  .hero-inner { grid-template-columns: 1fr; gap: 60px; }
}

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--teal-glow);
  font-weight: 500;
  margin-bottom: 32px;
  opacity: 0;
  animation: fade-up 0.9s var(--ease-out) 0.4s forwards;
}
.hero-eyebrow::before {
  content: "";
  display: inline-block;
  width: 32px;
  height: 1px;
  background: var(--teal-glow);
}

.hero-title {
  font-family: var(--font-display);
   text-transform: inherit;
  font-weight: 500;
  font-size: 60px;
  line-height: 0.98;
  letter-spacing: -0.025em;
  color: white;
  font-variation-settings: "opsz" 144, "SOFT" 0;
  margin-bottom: 32px;
  opacity: 0;
  animation: fade-up 1.1s var(--ease-out) 0.5s forwards;
}
.hero-title em {
  font-style: italic;
  font-weight: 400;
  color: var(--teal-glow);
  font-variation-settings: "opsz" 144, "SOFT" 100;
  position: relative;
  display: inline-block;
}
.hero-title em::after {
  content: "";
  position: absolute;
  left: 0; right: 0;
  bottom: 0.08em;
  height: 1px;
  background: var(--teal-glow);
  opacity: 0.4;
}

.hero-sub {
  font-family: var(--font-body);
  font-weight: 300;
  font-size: clamp(17px, 1.6vw, 21px);
  line-height: 1.55;
  color: rgba(255,255,255,0.78);
  max-width: 580px;
  padding-bottom: 40px;
  opacity: 0;
  animation: fade-up 1.1s var(--ease-out) 0.7s forwards;
}

.hero-actions {
  display: flex;
  align-items: center;
  gap: 28px;
  opacity: 0;
  animation: fade-up 1.1s var(--ease-out) 0.9s forwards;
}
.btn-primary {
  display: inline-flex;
  align-items: center;
  gap: 14px;
  padding: 16px 32px;
  background:#15c19f00;
  color: white;
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 15px;
  letter-spacing: 0.01em;
  border: none;
  border-radius: var(--btn-radius);
  cursor: pointer;
  position: relative;
  overflow: hidden;
  transition: all 0.3s var(--ease-out);
      border: 2px solid white;
}
.btn-primary:hover {
  background:#0035af;
  color:#ffffff;
  transform: translateY(-1px);
  box-shadow: 0 12px 32px rgba(21,193,159,0.32);
  border: 2px solid #0035af;
}
.btn-primary svg { transition: transform 0.3s var(--ease-out); }
.btn-primary:hover svg { transform: translateX(4px); }

.hero-meta {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.5);
  display: flex;
  gap: 16px;
  align-items: center;
}
.hero-meta::before { content: "·"; }

/* Hero right: data visualization concept */
.hero-viz {
  position: relative;
  opacity: 0;
  animation: viz-in 1.4s var(--ease-out) 1.0s forwards;
}
@keyframes viz-in {
  from { opacity: 0; transform: translateX(20px) scale(0.96); }
  to   { opacity: 1; transform: translateX(0) scale(1); }
}
.viz-label {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.4);
  margin-bottom: 16px;
}
.viz-card {
  position: relative;
  background: rgba(255,255,255,0.03);
  border: 1px solid rgba(255,255,255,0.08);
  border-radius: 4px;
  padding: 32px 28px;
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
}
.viz-card::before {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 4px;
  padding: 1px;
  background: linear-gradient(135deg, rgba(0,199,177,0.5), transparent 50%);
  mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
  mask-composite: exclude;
  -webkit-mask-composite: xor;
  pointer-events: none;
}

.viz-row { margin-bottom: 18px; }
.viz-row:last-child { margin-bottom: 0; }
.viz-row-label {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  margin-bottom: 8px;
}
.viz-row-key {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.55);
  font-weight: 500;
}
.viz-row-value {
  font-family: var(--font-mono);
  font-size: 18px;
  font-weight: 500;
  color: white;
  letter-spacing: -0.01em;
}
.viz-row-value.teal { color: var(--teal-glow); }
.viz-row-value.amber { color: var(--amber); }
.viz-bar {
  height: 6px;
  background: rgba(255,255,255,0.06);
  border-radius: 1px;
  overflow: hidden;
  position: relative;
}
.viz-bar-fill {
  height: 100%;
  background: linear-gradient(90deg, var(--teal-dark), var(--teal-glow));
  border-radius: 1px;
  transform-origin: left;
  animation: bar-draw 1.6s var(--ease-out) 1.4s both;
}
.viz-bar-fill.amber {
  background: linear-gradient(90deg, var(--amber-dark), var(--amber));
  animation-delay: 1.8s;
}
@keyframes bar-draw {
  from { transform: scaleX(0); }
  to   { transform: scaleX(var(--bar-w, 1)); }
}

.viz-divider {
  height: 1px;
  background: rgba(255,255,255,0.06);
  margin: 22px -28px;
}
.viz-footer {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.4);
  text-align: center;
}

.hero-scroll {
  position: absolute;
  bottom: 32px;
  left: 50%;
  transform: translateX(-50%);
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: rgba(255,255,255,0.4);
  opacity: 0;
  animation: fade-in 1s var(--ease-out) 1.6s forwards;
}
.hero-scroll-line {
  display: block;
  width: 1px;
  height: 28px;
  background: linear-gradient(180deg, rgba(255,255,255,0.4), transparent);
  margin: 8px auto 0;
  animation: scroll-pulse 2s ease-in-out infinite;
}
@keyframes scroll-pulse {
  0%, 100% { opacity: 0.4; }
  50% { opacity: 1; }
}

@keyframes fade-up {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}
@keyframes fade-in {
  to { opacity: 1; }
}

/* ============================================================
   STAT STRIP — between hero and diagnostic
   ============================================================ */
.stat-strip {
  background: var(--ink);
  color: white;
  padding: 64px 0;
  position: relative;
  overflow: hidden;
}
.stat-strip::before {
  content: "";
  position: absolute;
  inset: 0;
  background-image:
    radial-gradient(ellipse at 20% 0%, rgba(0,199,177,0.08), transparent 50%),
    radial-gradient(ellipse at 80% 100%, rgba(98,68,187,0.08), transparent 50%);
  pointer-events: none;
}
.stat-strip-inner {
  position: relative;
  width: var(--rule-width);
  margin: 0 auto;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 56px;
  align-items: start;
      padding: 0px 30px;
}
@media (max-width: 760px) {
  .stat-strip-inner { grid-template-columns: 1fr; gap: 40px; }
}
.stat {
  position: relative;
  padding-left: 24px;
  border-left: 1px solid rgba(255,255,255,0.12);
}
.stat-num {
  font-family: var(--font-display);
  font-weight: 350;
  font-size: clamp(56px, 6vw, 88px);
  line-height: 0.95;
  color: var(--teal-glow);
  font-variation-settings: "opsz" 144;
  letter-spacing: -0.04em;
  display: flex;
  align-items: baseline;
  gap: 4px;
}
.stat-num .unit {
  font-family: var(--font-mono);
  font-size: 0.28em;
  font-weight: 500;
  color: rgba(255,255,255,0.5);
  letter-spacing: 0;
  margin-left: 2px;
}
.stat-num .approx { font-size: 0.5em; color: rgba(255,255,255,0.4); margin-right: 4px; }
.stat-label {
  font-family: var(--font-body);
  font-weight: 400;
  font-size: 14px;
  line-height: 1.5;
  color: rgba(255,255,255,0.7);
  margin-top: 16px;
  max-width: 280px;
}
.stat-source {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: rgb(255 255 255 / 49%);
  margin-top: 12px;
}
.elementor-kit-24369 h2 {
    text-transform: inherit;
}

/* ============================================================
   DIAGNOSTIC SECTION — Light analytical interior
   ============================================================ */
.section { padding: 120px 0; position: relative; }
.section-inner { width: var(--rule-width); margin: 0 auto; }
.section-head {
  text-align: center;
  margin-bottom: 80px;
}
.section-eyebrow {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--teal-dark);
  font-weight: 500;
  margin-bottom: 24px;
}
.section-title {
  font-family: var(--font-display);
  font-weight: 600;
  font-size: clamp(36px, 4.5vw, 60px);
  line-height: 1.05;
  letter-spacing: -0.02em;
  color: var(--ink);
  font-variation-settings: "opsz" 144;
  max-width: 820px;
  margin: 0 auto 24px;
}
.section-title em {
  font-style: normal;
  font-weight: 400;
  color: var(--teal-dark);
  font-variation-settings: "opsz" 144, "SOFT" 100;
}
.section-desc {
  font-size: 17px;
  font-weight: 300;
  color: var(--body-soft);
  max-width: 640px;
  margin: 0 auto;
  line-height: 1.6;
}

/* Step progress */
.step-progress {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 16px;
  margin-bottom: 56px;
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
}
.step-progress-item {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  color: var(--whisper);
  transition: color 0.3s var(--ease-out);
}
.step-progress-item.is-active { color: var(--ink); font-weight: 600; }
.step-progress-item.is-done { color: var(--teal-dark); }
.step-progress-dot {
  width: 8px; height: 8px;
  border-radius: 50%;
  background: var(--rule);
  transition: all 0.3s var(--ease-out);
}
.step-progress-item.is-active .step-progress-dot {
  background: var(--ink);
  box-shadow: 0 0 0 4px rgba(10,17,36,0.08);
}
.step-progress-item.is-done .step-progress-dot { background: var(--teal-dark); }
.step-progress-line {
  width: 32px;
  height: 1px;
  background: var(--rule);
}

/* Step container */
.step {
  max-width: 920px;
  margin: 0 auto;
  background: white;
  border: 1px solid var(--line);
  border-radius: 8px;
  padding: 56px;
  box-shadow:
    0 1px 2px rgba(10,17,36,0.04),
    0 24px 60px rgba(10,17,36,0.06);
  transition: opacity 0.4s var(--ease-out), transform 0.4s var(--ease-out);
}
.step.is-hidden { display: none; }
.step.is-entering { animation: step-in 0.5s var(--ease-out) both; }
@keyframes step-in {
  from { opacity: 0; transform: translateY(16px); }
  to   { opacity: 1; transform: translateY(0); }
}
@media (max-width: 760px) {
  .step { padding: 32px 24px; }
}
.step-num {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 12px;
}
.step-title {
  font-family: var(--font-display);
  font-weight: 320;
  font-size: clamp(28px, 3vw, 40px);
  line-height: 1.1;
  letter-spacing: -0.02em;
  color: var(--ink);
  margin-bottom: 16px;
  font-variation-settings: "opsz" 144;
}
.step-desc {
  font-size: 16px;
  color: var(--body-soft);
  line-height: 1.6;
  margin-bottom: 40px;
  max-width: 640px;
}

/* Industry picker */
.industry-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
  gap: 12px;
}
.industry-card {
  position: relative;
  background: var(--paper);
  border: 1px solid var(--line);
  border-radius: 6px;
  padding: 24px 20px;
  cursor: pointer;
  transition: all 0.25s var(--ease-out);
  text-align: left;
  font-family: inherit;
}
.industry-card:hover {
  border-color: var(--teal-dark);
  background: white;
  transform: translateY(-2px);
  box-shadow: 0 8px 24px rgba(10,17,36,0.06);
}
.industry-card.is-active {
  background: var(--ink);
  border-color: var(--ink);
  color: white;
}
.industry-card.is-active .industry-name { color: white; }
.industry-card.is-active .industry-sub { color: rgba(255,255,255,0.65); }
.industry-card.is-active .industry-icon { stroke: var(--teal-glow); }
.industry-icon {
  width: 28px; height: 28px;
  stroke: var(--body-soft);
  fill: none;
  stroke-width: 1.5;
  margin-bottom: 16px;
  transition: stroke 0.25s var(--ease-out);
}
.industry-card:hover .industry-icon { stroke: var(--teal-dark); }
.industry-name {
  font-family: var(--font-body);
  font-weight: 500;
  font-size: 14px;
  line-height: 1.3;
  color: var(--ink);
  margin-bottom: 6px;
  transition: color 0.25s var(--ease-out);
}
.industry-sub {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--muted);
  transition: color 0.25s var(--ease-out);
}

/* Spend input */
.field-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 32px;
  margin-bottom: 32px;
}
@media (max-width: 640px) {
  .field-row { grid-template-columns: 1fr; gap: 24px; }
}
.field {
  display: flex;
  flex-direction: column;
}
.field-label {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 16px;
}
.field-label-text {
  font-family: var(--font-body);
  font-weight: 500;
  font-size: 13px;
  letter-spacing: 0.04em;
  color: var(--ink);
}
.field-value {
  font-family: var(--font-mono);
  font-weight: 500;
  font-size: 24px;
  color: var(--ink);
  letter-spacing: -0.01em;
}
.field-value-sub {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.08em;
  color: var(--muted);
  margin-left: 6px;
  text-transform: uppercase;
  font-weight: 400;
}
.slider-wrap {
  position: relative;
  padding: 14px 0;
}
.slider {
  -webkit-appearance: none;
  appearance: none;
  width: 100%;
  height: 2px;
  background: var(--rule);
  outline: none;
  border-radius: 1px;
}
.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  appearance: none;
  width: 22px; height: 22px;
  background: var(--ink);
  border-radius: 50%;
  cursor: pointer;
  transition: all 0.2s var(--ease-out);
  border: 4px solid white;
  box-shadow: 0 2px 8px rgba(10,17,36,0.15);
}
.slider::-webkit-slider-thumb:hover {
  transform: scale(1.15);
  background: var(--teal-dark);
}
.slider::-moz-range-thumb {
  width: 22px; height: 22px;
  background: var(--ink);
  border-radius: 50%;
  cursor: pointer;
  border: 4px solid white;
  box-shadow: 0 2px 8px rgba(10,17,36,0.15);
}
.slider-ticks {
  display: flex;
  justify-content: space-between;
  margin-top: 14px;
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.08em;
  color: var(--muted);
}

/* Mix sliders + live bar */
.mix-section {
  background: var(--paper-tint);
  border: 1px solid var(--line);
  border-radius: 6px;
  padding: 32px;
  margin-top: 32px;
}
.mix-section-head {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 24px;
}
.mix-section-title {
  font-family: var(--font-body);
  font-weight: 500;
  font-size: 14px;
  color: var(--ink);
}
.mix-section-sub {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--muted);
}
.mix-bar {
  display: flex;
  height: 12px;
  width: 100%;
  background: var(--rule);
  border-radius: 2px;
  overflow: hidden;
  margin-bottom: 28px;
}
.mix-bar-segment {
  height: 100%;
  transition: width 0.4s var(--ease-out);
  position: relative;
}
.mix-bar-segment.hard { background: var(--ink); }
.mix-bar-segment.negotiated { background: var(--deep-blue); }
.mix-bar-segment.avoidance { background: var(--amber); }
.mix-bar-segment.process { background: var(--whisper); }
.mix-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 24px 32px;
}
@media (max-width: 640px) { .mix-grid { grid-template-columns: 1fr; } }
.mix-field-label {
  display: flex;
  justify-content: space-between;
  align-items: baseline;
  margin-bottom: 10px;
}
.mix-field-name {
  font-family: var(--font-body);
  font-size: 13px;
  font-weight: 500;
  color: var(--ink);
  display: flex;
  align-items: center;
  gap: 8px;
}
.mix-field-dot {
  width: 8px; height: 8px;
  border-radius: 2px;
}
.mix-field-dot.hard { background: var(--ink); }
.mix-field-dot.negotiated { background: var(--deep-blue); }
.mix-field-dot.avoidance { background: var(--amber); }
.mix-field-dot.process { background: var(--whisper); }
.mix-field-value {
  font-family: var(--font-mono);
  font-weight: 500;
  font-size: 14px;
  color: var(--ink);
}
.mix-realization {
  margin-top: 28px;
  padding-top: 24px;
  border-top: 1px solid var(--line);
  display: flex;
  justify-content: space-between;
  align-items: baseline;
}
.mix-realization-label {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--muted);
}
.mix-realization-value {
  font-family: var(--font-display);
  font-weight: 320;
  font-size: 32px;
  color: var(--teal-dark);
  letter-spacing: -0.02em;
}

/* Baseline integrity radio */
.baseline-section { margin-top: 32px; }
.baseline-section-head {
  font-family: var(--font-body);
  font-size: 14px;
  font-weight: 500;
  color: var(--ink);
  margin-bottom: 12px;
}
.baseline-section-sub {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 16px;
}
.baseline-options {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 10px;
}
@media (max-width: 640px) { .baseline-options { grid-template-columns: 1fr; } }
.baseline-option {
  position: relative;
  cursor: pointer;
  padding: 18px 20px;
  background: var(--paper);
  border: 1px solid var(--line);
  border-radius: 6px;
  transition: all 0.2s var(--ease-out);
}
.baseline-option:hover {
  border-color: var(--teal-dark);
  background: white;
}
.baseline-option.is-active {
  background: var(--ink);
  border-color: var(--ink);
}
.baseline-option.is-active .baseline-opt-name { color: white; }
.baseline-option.is-active .baseline-opt-desc { color: rgba(255,255,255,0.65); }
.baseline-option.is-active .baseline-opt-delta { color: var(--teal-glow); }
.baseline-option input { position: absolute; opacity: 0; pointer-events: none; }
.baseline-opt-name {
  font-family: var(--font-body);
  font-weight: 500;
  font-size: 13px;
  color: var(--ink);
  margin-bottom: 4px;
}
.baseline-opt-desc {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.08em;
  color: var(--muted);
  margin-bottom: 8px;
  text-transform: uppercase;
}
.baseline-opt-delta {
  font-family: var(--font-mono);
  font-size: 11px;
  color: var(--teal-dark);
  font-weight: 500;
}

/* Stance picker */
.stance-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 12px;
}
@media (max-width: 640px) { .stance-grid { grid-template-columns: 1fr; } }
.stance-card {
  cursor: pointer;
  text-align: left;
  background: var(--paper);
  border: 1px solid var(--line);
  border-radius: 6px;
  padding: 32px 28px;
  transition: all 0.25s var(--ease-out);
  font-family: inherit;
  position: relative;
  overflow: hidden;
}
.stance-card::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg, rgba(0,199,177,0.05), transparent 60%);
  opacity: 0;
  transition: opacity 0.25s var(--ease-out);
}
.stance-card:hover { background: #c7d2dd; border-color: var(--teal-dark); transform: translateY(-2px); }
.stance-card:hover::before { opacity: 1; }
.stance-card.is-active {
  background: var(--ink);
  border-color: var(--ink);
  color: white;
}
.stance-card.is-active::before {
  background: linear-gradient(135deg, rgba(0,199,177,0.15), transparent 70%);
  opacity: 1;
}
.stance-card-num {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 12px;
  position: relative;
}
.stance-card.is-active .stance-card-num { color: var(--teal-glow); }
.stance-card-title {
  font-family: var(--font-display);
  font-weight: 380;
  font-size: 22px;
  line-height: 1.2;
  color: var(--ink);
  margin-bottom: 12px;
  position: relative;
  font-variation-settings: "opsz" 24;
}
.stance-card.is-active .stance-card-title { color: white; }
.stance-card-desc {
  font-size: 13px;
  line-height: 1.55;
  color: var(--body-soft);
  position: relative;
}
.stance-card.is-active .stance-card-desc { color: rgba(255,255,255,0.7); }

/* Step navigation */
.step-actions {
  margin-top: 40px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding-top: 32px;
  border-top: 1px solid var(--line);
}
.btn-secondary {
  font-family: var(--font-body);
  font-size: 12px;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: var(--zy-blue);
  font-weight: 600;
  background: none;
  border: none;
  cursor: pointer;
  padding: 12px 4px;
  transition: color 0.2s var(--ease-out);
}
.btn-secondary:hover { color: var(--zy-navy); }
.btn-next {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  padding: 14px 30px;
  background: var(--zy-navy);
  color: white;
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 14px;
  letter-spacing: 0.02em;
  border: none;
  border-radius: var(--btn-radius);
  cursor: pointer;
  transition: all 0.25s var(--ease-out);
}
.btn-next:hover {
  background: var(--zy-blue);
  transform: translateX(2px);
  box-shadow: 0 8px 24px rgba(0,54,176,0.28);
  color:white!important;
}
.btn-next svg { transition: transform 0.25s var(--ease-out); }
.btn-next:hover svg { transform: translateX(3px); }
.btn-submit {
  background: var(--zy-teal);
  padding: 16px 38px;
  font-size: 15px;
  font-weight: 700;
}
.btn-submit:hover { background:#1a5beb; box-shadow: 0 8px 24px rgba(21,193,159,0.32); }
.btn-submit:disabled {
  background: var(--rule);
  color: var(--whisper);
  cursor: not-allowed;
  transform: none;
  box-shadow: none;
}
.btn-submit:disabled:hover { background: var(--rule); transform: none; box-shadow: none; }

/* ============================================================
   RESULT — gauge, flow, table, actions
   ============================================================ */
.output {
  display: none;
  background: var(--paper);
  position: relative;
}
.output.is-revealed { display: block; }
.output-bg {
  position: absolute;
  inset: 0;
  background-image:
    radial-gradient(ellipse at 30% 0%, rgba(0,199,177,0.06), transparent 50%),
    radial-gradient(ellipse at 70% 100%, rgba(0,61,165,0.04), transparent 50%);
  pointer-events: none;
}

.result-head { text-align: center; margin-bottom: 60px; position: relative; z-index: 1; }
.result-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 12px;
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--teal-dark);
  font-weight: 500;
  margin-bottom: 20px;
}
.result-eyebrow::before {
  content: "";
  width: 8px; height: 8px;
  background: var(--teal-dark);
  border-radius: 50%;
  animation: pulse 2s ease-in-out infinite;
}
@keyframes pulse {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.5; transform: scale(0.85); }
}
.result-title {
  font-family: var(--font-display);
  font-weight: 320;
  font-size: clamp(40px, 5vw, 64px);
  line-height: 1.05;
  letter-spacing: -0.02em;
  color: var(--ink);
  font-variation-settings: "opsz" 144;
}

/* Hero number card */
.hon-card {
  position: relative;
  background: white;
  border: 1px solid var(--line);
  border-radius: 8px;
  padding: 64px 56px;
  text-align: center;
  margin-bottom: 32px;
  box-shadow: 0 24px 80px rgba(10,17,36,0.08);
  overflow: hidden;
}
.hon-card::before {
  content: "";
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 1px;
  background: linear-gradient(90deg, transparent, var(--amber), transparent);
}
.hon-label {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--amber-dark);
  font-weight: 500;
  margin-bottom: 12px;
}
.hon-value {
  font-family: var(--font-display);
  font-weight: 320;
  font-size: clamp(80px, 11vw, 160px);
  line-height: 0.9;
  letter-spacing: -0.04em;
  color: var(--amber-dark);
  font-variation-settings: "opsz" 144;
  display: inline-block;
  position: relative;
}
.hon-meta {
  margin-top: 28px;
  font-family: var(--font-mono);
  font-size: 12px;
  letter-spacing: 0.06em;
  color: var(--muted);
}
.hon-meta b { color: var(--ink); }
.hon-meta .ci-label { color: var(--amber-dark); font-weight: 600; }
.hon-narrative {
  margin-top: 24px;
  font-family: var(--font-body);
  font-size: 18px;
  font-weight: 300;
  color: var(--body);
  max-width: 620px;
  margin-left: auto;
  margin-right: auto;
  line-height: 1.55;
}
.hon-narrative b { color: var(--ink); font-weight: 500; font-family: var(--font-mono); font-size: 17px; }

/* Warning callouts */
.callout {
  display: none;
  margin-top: 28px;
  padding: 18px 22px;
  border-radius: 4px;
  text-align: left;
  max-width: 640px;
  margin-left: auto;
  margin-right: auto;
  font-size: 13.5px;
  line-height: 1.55;
}
.callout.is-shown { display: block; }
.callout-red {
  background: #FEF2F2;
  border-left: 3px solid var(--crimson);
}
.callout-amber {
  background: #FFF7ED;
  border-left: 3px solid var(--amber-dark);
}
.callout-purple {
  background: #FAF5FF;
  border-left: 3px solid var(--purple);
}
.callout-label {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  font-weight: 600;
  display: block;
  margin-bottom: 6px;
}
.callout-red .callout-label { color: var(--crimson); }
.callout-amber .callout-label { color: var(--amber-dark); }
.callout-purple .callout-label { color: var(--purple); }

/* Flow visualization */
.flow-viz {
  background: white;
  border: 1px solid var(--line);
  border-radius: 8px;
  padding: 48px 40px;
  margin-bottom: 32px;
}
.flow-viz-head {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--muted);
  margin-bottom: 32px;
  font-weight: 500;
}

/* Score gauge + band card */
.score-row {
  display: grid;
  grid-template-columns: 360px 1fr;
  gap: 56px;
  align-items: start;
  background: white;
  border: 1px solid var(--line);
  border-radius: 8px;
  padding: 56px 48px;
  margin-bottom: 32px;
  box-shadow: 0 12px 40px rgba(10,17,36,0.06);
}
@media (max-width: 760px) {
  .score-row { grid-template-columns: 1fr; gap: 32px; padding: 40px 28px; }
}
.score-gauge-wrap {
  position: relative;
  display: flex;
  flex-direction: column;
  align-items: center;
}
.score-gauge {
  width: 280px; height: 280px;
  position: relative;
}
.score-gauge svg {
  width: 100%; height: 100%;
  transform: rotate(-90deg);
}
.score-gauge-track { stroke: var(--line); }
.score-gauge-fill {
  stroke: var(--teal-dark);
  transition: stroke-dashoffset 1.4s var(--ease-out);
}
.score-gauge.is-trap .score-gauge-fill { stroke: var(--crimson); }
.score-gauge.is-mixed .score-gauge-fill { stroke: var(--amber); }
.score-gauge.is-ready .score-gauge-fill { stroke: var(--teal-dark); }
.score-gauge.is-leader .score-gauge-fill { stroke: var(--deep-blue); }
.score-gauge-inner {
  position: absolute;
  inset: 0;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
}
.score-value {
  font-family: var(--font-display);
  font-weight: 300;
  font-size: 80px;
  color: var(--ink);
  letter-spacing: -0.03em;
  line-height: 1;
  font-variation-settings: "opsz" 144;
}
.score-of {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.18em;
  color: var(--muted);
  margin-top: 8px;
  text-transform: uppercase;
}
.score-info {
  padding-top: 8px;
}
.pills-row {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin-bottom: 20px;
}
.pill {
  font-family: var(--font-mono);
  font-size: 10px;
  font-weight: 600;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  padding: 6px 12px;
  border-radius: 2px;
}
.pill-band { background: var(--bg-teal); color: var(--teal-dark); }
.pill-band.is-trap { background: var(--crimson-soft); color: var(--crimson); }
.pill-band.is-mixed { background: var(--bg-amber); color: var(--amber-dark); }
.pill-band.is-leader { background: var(--bg-navy); color: var(--navy); }
.pill-cap { background: #FEE2E2; color: var(--crimson); display: none; }
.pill-cap.is-shown { display: inline-block; }
.pill-completeness { display: none; }
.pill-completeness.is-shown { display: inline-block; }
.pill-completeness.is-under { background: #FEF3C7; color: var(--amber-dark); }
.pill-completeness.is-below { background: #FEF9C3; color: #A16207; }
.pill-completeness.is-above { background: #DBEAFE; color: #1D4ED8; }
.pill-completeness.is-high { background: #FEE2E2; color: var(--crimson); }

.score-headline {
  font-family: var(--font-display);
  font-weight: 380;
  font-size: 26px;
  line-height: 1.2;
  color: var(--ink);
  margin-bottom: 14px;
  font-variation-settings: "opsz" 36;
  letter-spacing: -0.01em;
}
.score-blurb {
  font-size: 15px;
  line-height: 1.6;
  color: var(--body-soft);
  margin-bottom: 14px;
}
.completeness-context {
  font-size: 13px;
  font-style: italic;
  color: var(--muted);
  margin-bottom: 18px;
  display: none;
}
.completeness-context.is-shown { display: block; }
.score-coaching {
  margin-top: 20px;
  padding: 18px 22px;
  background: var(--paper-tint);
  border-left: 3px solid var(--teal-dark);
  border-radius: 4px;
}
.score-coaching-label {
  display: block;
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: var(--ink);
  font-weight: 600;
  margin-bottom: 8px;
}
.score-coaching-text {
  font-size: 14px;
  line-height: 1.6;
  color: var(--body);
}

/* Result table */
.result-table {
  background: white;
  border: 1px solid var(--line);
  border-radius: 8px;
  overflow: hidden;
  margin-bottom: 32px;
}
.result-row {
  display: grid;
  grid-template-columns: 2fr 1.5fr 2.5fr;
  align-items: center;
  padding: 22px 32px;
  border-bottom: 1px solid var(--line);
}
.result-row:last-child { border-bottom: none; }
.result-row.is-header {
  background: var(--paper-tint);
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.18em;
  text-transform: uppercase;
  color: var(--muted);
  padding: 14px 32px;
  font-weight: 600;
}
.result-row.is-highlight {
  background: linear-gradient(90deg, #FFFBEB, transparent);
}
.result-label {
  font-family: var(--font-body);
  font-size: 15px;
  font-weight: 500;
  color: var(--ink);
}
.result-value {
  font-family: var(--font-mono);
  font-size: 19px;
  font-weight: 500;
  color: var(--ink);
  letter-spacing: -0.01em;
}
.result-row.is-highlight .result-value { color: var(--amber-dark); }
.result-source {
  font-size: 12.5px;
  color: var(--muted);
  font-family: var(--font-mono);
  letter-spacing: 0.02em;
}
.result-source sup {
  color: var(--teal-dark);
  font-weight: 600;
  cursor: help;
}

/* Action cards */
.actions-section {
  margin-top: 56px;
  position: relative;
}
.actions-head {
  display: flex;
  align-items: baseline;
  justify-content: space-between;
  margin-bottom: 32px;
  padding-bottom: 20px;
  border-bottom: 1px solid var(--line);
}
.actions-title {
  font-family: var(--font-display);
  font-weight: 380;
  font-size: 28px;
  line-height: 1.2;
  color: var(--ink);
  font-variation-settings: "opsz" 36;
  letter-spacing: -0.01em;
}
.actions-sub {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--muted);
}
.actions-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 18px;
}
@media (max-width: 760px) { .actions-grid { grid-template-columns: 1fr; } }
.action-card {
  background: white;
  border: 1px solid var(--line);
  border-radius: 6px;
  padding: 28px;
  position: relative;
  overflow: hidden;
  transition: all 0.25s var(--ease-out);
}
.action-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 40px rgba(10,17,36,0.08);
  border-color: var(--teal-dark);
}
.action-num {
  font-family: var(--font-display);
  font-weight: 380;
  font-size: 48px;
  line-height: 1;
  color: var(--line);
  margin-bottom: 14px;
  font-variation-settings: "opsz" 144;
}
.action-impact {
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.14em;
  text-transform: uppercase;
  color: var(--teal-dark);
  font-weight: 600;
  margin-bottom: 12px;
}
.action-impact.is-credibility { color: var(--amber-dark); }
.action-impact .impact-val {
  font-size: 22px;
  letter-spacing: -0.01em;
  text-transform: none;
  display: block;
  margin-top: 4px;
  color: var(--ink);
  font-weight: 500;
}
.action-title {
  font-family: var(--font-body);
  font-size: 14.5px;
  font-weight: 400;
  line-height: 1.5;
  color: var(--ink);
  margin-bottom: 18px;
}
.action-cap {
  padding-top: 14px;
  border-top: 1px solid var(--line);
  font-family: var(--font-mono);
  font-size: 10.5px;
  letter-spacing: 0.06em;
  color: var(--muted);
  text-transform: uppercase;
}

/* CTA strip */
.cta-strip {
    margin-top: 80px;
    background: linear-gradient(45deg, #0035af, #0b296d);
    color: white;
    padding: 56px 48px;
    border-radius: 8px;
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
    overflow: hidden;
}
.cta-strip::before {
  content: "";
  position: absolute;
  inset: 0;
  background:
    radial-gradient(ellipse at 100% 0%, rgba(0,199,177,0.15), transparent 60%);
}
@media (max-width: 760px) { .cta-strip { grid-template-columns: 1fr; padding: 40px 28px; } }
.cta-title {
  font-family: var(--font-display);
  font-weight: 350;
  font-size: 32px;
  line-height: 1.15;
  letter-spacing: -0.015em;
  font-variation-settings: "opsz" 64;
  position: relative;
  color: white;
}
.cta-title em { font-style: italic; color: var(--teal-glow); }
.cta-sub {
  margin-top: 12px;
  font-size: 14px;
  color: rgba(255,255,255,0.65);
  position: relative;
}
.cta-actions {
  display: flex;
  flex-direction: column;
  gap: 12px;
  position: relative;
}
.cta-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  padding: 18px 28px;
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 14px;
  letter-spacing: 0.02em;
  border: none;
  border-radius: var(--btn-radius);
  cursor: pointer;
  transition: all 0.25s var(--ease-out);
}
.cta-btn-primary {
     background: #fffffff5;
    color: #0036b0;
}
.cta-btn-primary:hover { background: #0036b0;
    transform: translateY(-1px);
    box-shadow: 0 12px 32px rgba(21, 193, 159, 0.32);
    color: white;
    border: 2px solid white; }
.cta-btn-secondary {
  background: transparent;
  color: white;
  border:1px solid rgb(255 255 255 / 74%);
}
.cta-btn-secondary:hover {  background: #0036b0;
    transform: translateY(-1px);
    box-shadow: 0 12px 32px rgba(21, 193, 159, 0.32);
    color: white;
    border: 2px solid white; }

/* Methodology footer */
.methodology-strip {
  background: var(--ink-deep);
  color: rgba(255,255,255,0.7);
  padding: 80px 0 40px;
  font-size: 13px;
  line-height: 1.7;
}
.methodology-inner {
  width: var(--rule-width);
  margin: 0 auto;
  padding: 0px 30px;
}
.method-head {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--teal-glow);
  margin-bottom: 24px;
  font-weight: 500;
}
.method-body { max-width: 920px; }
.method-body b { color: white; font-weight: 500; }
.method-body a { color: var(--teal-glow); border-bottom: 1px solid rgba(77,255,230,0.3); }
.method-footer {
  margin-top: 56px;
  padding-top: 32px;
  border-top: 1px solid rgba(255,255,255,0.08);
  display: flex;
  justify-content: space-between;
  font-family: var(--font-mono);
  font-size: 11px;
  letter-spacing: 0.08em;
  color: rgba(255,255,255,0.4);
}
.method-footer-links a { color: rgba(255,255,255,0.5); margin-left: 24px; }
.method-footer-links a:hover { color: white; }

/* Insufficient state */
.is-insufficient .hon-value,
.is-insufficient .hon-narrative,
.is-insufficient .hon-meta { color: var(--whisper); }
.is-insufficient .score-gauge-fill { stroke: var(--whisper) !important; }
.is-insufficient .score-value { color: var(--whisper); }

/* ============================================================
   GRAVITY FORM 441 — POPUP MODAL (opened by "Generate diagnostic")
   ============================================================ */
.cas-modal-overlay {
  position: fixed;
  inset: 0;
  z-index: 1000;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 24px;
  background: rgba(5,9,18,0.72);
  backdrop-filter: blur(6px);
  -webkit-backdrop-filter: blur(6px);
}
.cas-modal-overlay.is-open {
  display: flex;
  animation: cas-overlay-in 0.3s var(--ease-out) both;
}
@keyframes cas-overlay-in {
  from { opacity: 0; }
  to   { opacity: 1; }
}
.cas-modal {
  position: relative;
  width: 100%;
  max-width: 520px;
  max-height: 90vh;
  overflow-y: auto;
  background: white;
  border-radius: 14px;
  padding: 40px 38px 36px;
  box-shadow: 0 40px 120px rgba(5,9,18,0.5);
  animation: cas-modal-in 0.4s var(--ease-spring) both;
}
@keyframes cas-modal-in {
  from { opacity: 0; transform: translateY(24px) scale(0.96); }
  to   { opacity: 1; transform: translateY(0) scale(1); }
}
.cas-modal-close {
    display:none;
  /*position: absolute;*/
  /*top: 14px;*/
  /*right: 14px;*/
  /*width: 38px;*/
  /*height: 38px;*/
  /*display: inline-flex;*/
  /*align-items: center;*/
  /*justify-content: center;*/
  /*border: 1px solid var(--line);*/
  /*background: #ffffff;*/
  /*border-radius: 50%;*/
  /*cursor: pointer;*/
  /*color: var(--ink);*/
  /* Sit above the Gravity Forms AJAX spinner, which otherwise covers it */
  /*z-index: 20;*/
  /*box-shadow: 0 2px 8px rgba(10,17,36,0.10);*/
  /*transition: background 0.2s var(--ease-out), color 0.2s var(--ease-out), transform 0.2s var(--ease-out);*/
}
.cas-modal-close:hover {
  background: var(--ink);
  color: white;
  transform: rotate(90deg);
}
.cas-modal-close svg { display: block; }
.cas-modal-eyebrow {
  font-family: var(--font-mono);
  font-size: 10px;
  letter-spacing: 0.22em;
  text-transform: uppercase;
  color: var(--teal-dark);
  font-weight: 600;
  margin-bottom: 10px;
}
.cas-modal-head {
  font-family: var(--font-display);
  font-weight: 600;
  font-size: 22px;
  line-height: 1.2;
  color: var(--ink);
  margin-bottom: 8px;
  letter-spacing: -0.01em;
}
.cas-modal-sub {
  font-size: 13.5px;
  color: var(--body-soft);
  line-height: 1.55;
  margin-bottom: 26px;
}
.cas-modal-form .gform_wrapper { margin: 0 !important; }

/* Gravity Forms AJAX spinner — by default GF drops this next to the submit
   button, but in a tight modal it can land in the top-right and cover the
   close button. Pin it just below the form, centered, clear of the corner. */
.cas-modal-form .gform_ajax_spinner {
  display: block !important;
  position: static !important;
  margin: 14px auto 0 !important;
  width: 22px !important;
  height: 22px !important;
}

/* Style native Gravity Forms inputs to match the Zycus brand */
.cas-modal-form input[type="text"],
.cas-modal-form input[type="email"],
.cas-modal-form input[type="tel"],
.cas-modal-form input[type="url"],
.cas-modal-form input[type="number"],
.cas-modal-form select,
.cas-modal-form textarea {
  font-family: var(--font-body) !important;
  font-size: 14px !important;
  padding: 12px 14px !important;
  border: 1px solid var(--line) !important;
  border-radius: 8px !important;
  background: white !important;
  color: var(--body) !important;
  width: 100% !important;
  transition: border-color 0.2s var(--ease-out), box-shadow 0.2s var(--ease-out);
}
.cas-modal-form input:focus,
.cas-modal-form select:focus,
.cas-modal-form textarea:focus {
  outline: none !important;
  border-color: var(--zy-blue) !important;
  box-shadow: 0 0 0 3px rgba(0,54,176,0.12) !important;
}
.cas-modal-form label,
.cas-modal-form .gfield_label {
  font-family: var(--font-body) !important;
  font-size: 13px !important;
  font-weight: 500 !important;
  color: var(--ink) !important;
}
.cas-modal-form .gform_button,
.cas-modal-form input[type="submit"] {
  font-family: var(--font-body) !important;
  font-weight: 700 !important;
  font-size: 14px !important;
  background: var(--zy-teal) !important;
  color: white !important;
  border: none !important;
  border-radius: var(--btn-radius) !important;
  padding: 14px 32px !important;
  cursor: pointer;
  transition: background 0.2s var(--ease-out), box-shadow 0.2s var(--ease-out) !important;
}
.cas-modal-form .gform_button:hover,
.cas-modal-form input[type="submit"]:hover {
  background:#0035af !important;
}
.cas-modal-hint {
  font-family: var(--font-body);
  font-size: 11.5px;
  color: var(--muted);
  margin-top: 16px;
  text-align: center;
}

/* ============================================================
   RESPONSIVE — Tablet + Mobile
   ============================================================ */
@media (max-width: 1024px) {
  :root { --rule-width: min(960px, calc(100vw - 40px)); }
  .section { padding: 96px 0; }
  .hero { padding: 110px 0 70px; }
  .score-row { grid-template-columns: 1fr; gap: 36px; }
  .cta-strip { grid-template-columns: 1fr; gap: 32px; }
  .actions-grid { grid-template-columns: repeat(2, 1fr); }
  .stat-strip-inner { gap: 40px; }
}

@media (max-width: 768px) {
  :root { --rule-width: calc(100vw - 32px); }
  body { font-size: 15px; }
  .nav { padding: 14px 0; }
  .nav-inner { gap: 14px; }
  .nav-meta { display: none; }
  .section { padding: 72px 0; }
  .section-head { margin-bottom: 48px; }
  .hero { padding: 100px 0 60px; min-height: auto; }
  .hero-inner { gap: 44px; }
  .hero-actions { flex-direction: column; align-items: flex-start; gap: 18px; }
  .hero-meta { font-size: 10px; }
  .stat-strip { padding: 48px 0; }
  .stat-strip-inner { grid-template-columns: 1fr; gap: 32px; }
  .stat { padding-left: 18px; }
  .step { padding: 32px 22px; }
  .step-progress { gap: 8px; margin-bottom: 40px; flex-wrap: wrap; }
  .step-progress-line { width: 18px; }
  .industry-grid { grid-template-columns: repeat(2, 1fr); }
  .field-row { grid-template-columns: 1fr; gap: 22px; }
  .mix-grid { grid-template-columns: 1fr; }
  .mix-section { padding: 24px 20px; }
  .baseline-options { grid-template-columns: 1fr; }
  .stance-grid { grid-template-columns: 1fr; }
  .step-actions { flex-direction: column-reverse; align-items: stretch; gap: 12px; }
  .step-actions .btn-next,
  .step-actions .btn-submit { justify-content: center; width: 100%; }
  .step-actions .btn-secondary { text-align: center; width: 100%; }
  .hon-card { padding: 44px 26px; }
  .flow-viz { padding: 32px 22px; }
  .result-row {
    grid-template-columns: 1fr;
    gap: 6px;
    padding: 18px 20px;
  }
  .result-row.is-header { display: none; }
  .result-value { text-align: left !important; padding-right: 0 !important; font-size: 22px; }
  .result-source { padding-left: 0 !important; }
  .actions-grid { grid-template-columns: 1fr; }
  .actions-head { flex-direction: column; align-items: flex-start; gap: 8px; }
  .cta-strip { padding: 36px 24px; }
  .cta-actions { width: 100%; }
  .cta-btn { width: 100%; }
  .cas-modal { padding: 34px 24px 30px; }
  .method-footer { flex-direction: column; gap: 14px; }
  .method-footer-links a { margin-left: 0; margin-right: 20px; }
}

@media (max-width: 420px) {
  .industry-grid { grid-template-columns: 1fr; }
  .hero-title { font-size: clamp(38px, 11vw, 52px); }
  .step { padding: 26px 16px; }
  .hon-value { font-size: clamp(60px, 18vw, 96px); }
  .score-gauge { width: 220px; height: 220px; }
}

</style>
</head>
<body>

<!-- =================== NAV =================== -->
<!--<nav class="nav" id="nav">-->
<!--  <div class="nav-inner">-->
<!--    <a href="#" class="nav-brand">-->
<!--      <span class="nav-logo">Z</span>-->
<!--      <span>ZYCUS</span>-->
<!--      <span class="nav-partner">× THE HACKETT GROUP</span>-->
<!--    </a>-->
<!--    <div class="nav-meta">-->
<!--      INTERACTIVE DIAGNOSTIC · <b>v0.4.1</b> · TOOL 1 OF 3-->
<!--    </div>-->
<!--  </div>-->
<!--</nav>-->

<!-- =================== HERO =================== -->
<section class="hero" id="hero">
  <div class="hero-image"></div>
  <div class="hero-grid"></div>
  <div class="hero-noise"></div>
  <div class="hero-glow"></div>

  <div class="hero-inner">
    <div>
      <div class="hero-eyebrow">The Cost Advantage Score · Tool 01</div>
      <h1 class="hero-title">
        Procurement reports savings.<br>
        Finance counts <em>cash.</em>
      </h1>
      <p class="hero-sub">
        A 90-second diagnostic that converts your reported procurement savings into the figure your CFO will actually credit — with a calibrated confidence interval and a one-page snapshot you can forward without editing.
      </p>
      <div class="hero-actions">
        <button class="btn-primary" onclick="document.getElementById('diagnostic').scrollIntoView({behavior:'smooth'})">
          Begin diagnostic </button>
        <div class="hero-meta">
          90s · 3 inputs · No login · Results private
        </div>
      </div>
    </div>

    <div class="hero-viz">
      <div class="viz-label">Diagnostic preview</div>
      <div class="viz-card">
        <div class="viz-row">
          <div class="viz-row-label">
            <span class="viz-row-key">Reported savings</span>
            <span class="viz-row-value">$240M</span>
          </div>
          <div class="viz-bar">
            <div class="viz-bar-fill" style="--bar-w:1"></div>
          </div>
        </div>
        <div class="viz-row">
          <div class="viz-row-label">
            <span class="viz-row-key">Realized in P&amp;L</span>
            <span class="viz-row-value teal">$106M</span>
          </div>
          <div class="viz-bar">
            <div class="viz-bar-fill" style="--bar-w:0.44"></div>
          </div>
        </div>
        <div class="viz-divider"></div>
        <div class="viz-row">
          <div class="viz-row-label">
            <span class="viz-row-key">Vaporized — non-cash</span>
            <span class="viz-row-value amber">$134M</span>
          </div>
          <div class="viz-bar">
            <div class="viz-bar-fill amber" style="--bar-w:0.56"></div>
          </div>
        </div>
        <div class="viz-divider"></div>
        <div class="viz-footer">Realization rate · 44% · ±15% CI</div>
      </div>
    </div>
  </div>

  <div class="hero-scroll">
    Scroll to begin
    <span class="hero-scroll-line"></span>
  </div>
</section>

<!-- =================== STAT STRIP =================== -->
<section class="stat-strip">
  <div class="stat-strip-inner">
    <div class="stat">
      <div class="stat-num"><span class="approx">~</span><span data-count="60">60</span><span class="unit">%</span></div>
      <div class="stat-label">Of procurement's reported savings vaporize before reaching the P&amp;L</div>
      <div class="stat-source">Bain & Company, savings realization research</div>
    </div>
    <div class="stat">
      <div class="stat-num"><span data-count="11">11</span><span class="unit">%</span></div>
      <div class="stat-label">Average contract value-gap from non-compliance and leakage in 2025</div>
      <div class="stat-source">WorldCC, 2025 contract value-gap study</div>
    </div>
    <div class="stat">
      <div class="stat-num">±<span data-count="15">15</span><span class="unit">%</span></div>
      <div class="stat-label">Calibrated confidence interval framing every diagnostic output</div>
      <div class="stat-source">Methodology v1.0 · zycus.com/methodology</div>
    </div>
  </div>
</section>

<!-- =================== DIAGNOSTIC =================== -->
<section class="section" id="diagnostic">
  <div class="section-inner">
    <div class="section-head">
      <div class="section-eyebrow">The Diagnostic · Three inputs</div>
      <h2 class="section-title">What's <em>actually</em> reaching your P&amp;L?</h2>
      <p class="section-desc">
        We'll apply industry-typical realization rates from Hackett, McKinsey, and WorldCC research to convert your reported figure into the realized portion that survives finance scrutiny.
      </p>
    </div>

    <!-- Progress indicator -->
    <div class="step-progress">
      <div class="step-progress-item is-active" data-step="1">
        <span class="step-progress-dot"></span>
        <span>01 · Industry</span>
      </div>
      <span class="step-progress-line"></span>
      <div class="step-progress-item" data-step="2">
        <span class="step-progress-dot"></span>
        <span>02 · Savings</span>
      </div>
      <span class="step-progress-line"></span>
      <div class="step-progress-item" data-step="3">
        <span class="step-progress-dot"></span>
        <span>03 · Posture</span>
      </div>
    </div>

    <!-- STEP 1: Industry -->
    <div class="step" id="step-1">
      <div class="step-num">STEP 01 / 03</div>
      <h3 class="step-title">Which industry are you in?</h3>
      <p class="step-desc">We'll preload industry-typical spend profile, lever yields, and benchmark medians. You can override the mix later.</p>

      <div class="field-row" style="grid-template-columns: 1fr; margin-bottom: 32px;">
        <div class="field">
          <div class="field-label">
            <span class="field-label-text">Annual managed spend</span>
            <span class="field-value">$<span id="spend-display">1.2</span><span class="field-value-sub" id="spend-unit">B</span></span>
          </div>
          <div class="slider-wrap">
            <input type="range" min="100" max="50000" value="1200" step="100" class="slider" id="spend" oninput="updateSpend()">
          </div>
          <div class="slider-ticks">
            <span>$100M</span><span>$1B</span><span>$5B</span><span>$15B</span><span>$50B+</span>
          </div>
        </div>
      </div>

      <div class="industry-grid" id="industry-grid"></div>

      <div class="step-actions" style="justify-content: flex-end;">
        <button class="btn-next" onclick="goToStep(2)">
          Continue
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 8h10M8 3l5 5-5 5"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- STEP 2: Savings + Mix + Baseline -->
    <div class="step is-hidden" id="step-2">
      <div class="step-num">STEP 02 / 03</div>
      <h3 class="step-title">What did you report?</h3>
      <p class="step-desc" id="step2-desc">Two numbers from your latest QBR or board pack. We'll apply industry-typical weights to estimate the realized figure — override the mix below if you have your team's actual breakdown.</p>

      <div class="field-row">
        <div class="field">
          <div class="field-label">
            <span class="field-label-text">Claimed annual savings</span>
            <span class="field-value">$<span id="reported-display">48</span><span class="field-value-sub">M</span></span>
          </div>
          <div class="slider-wrap">
            <input type="range" min="1" max="500" value="48" class="slider" id="reported" oninput="updateReported()">
          </div>
          <div class="slider-ticks">
            <span>$1M</span><span>$100M</span><span>$200M</span><span>$300M</span><span>$500M+</span>
          </div>
        </div>

        <div class="field">
          <div class="field-label">
            <span class="field-label-text">As % of managed spend</span>
            <span class="field-value"><span id="rate-display">4.0</span><span class="field-value-sub">%</span></span>
          </div>
          <div class="slider-wrap">
            <input type="range" min="0" max="15" value="4" step="0.1" class="slider" id="savings-rate" oninput="updateRate()">
          </div>
          <div class="slider-ticks">
            <span>0%</span><span>4%</span><span>8%</span><span>12%</span><span>15%+</span>
          </div>
        </div>
      </div>

      <!-- Mix sliders + live bar -->
      <div class="mix-section">
        <div class="mix-section-head">
          <span class="mix-section-title">Savings composition</span>
          <span class="mix-section-sub">Override industry defaults</span>
        </div>

        <div class="mix-bar" id="mix-bar">
          <div class="mix-bar-segment hard" id="mb-hard" style="width:15%"></div>
          <div class="mix-bar-segment negotiated" id="mb-negotiated" style="width:35%"></div>
          <div class="mix-bar-segment avoidance" id="mb-avoidance" style="width:30%"></div>
          <div class="mix-bar-segment process" id="mb-process" style="width:20%"></div>
        </div>

        <div class="mix-grid">
          <div>
            <div class="mix-field-label">
              <span class="mix-field-name"><span class="mix-field-dot hard"></span>Hard cost reduction</span>
              <span class="mix-field-value"><span id="mix-hard-val">15</span>%</span>
            </div>
            <input type="range" min="0" max="100" value="15" class="slider" id="mix-hard" oninput="updateMix()">
          </div>
          <div>
            <div class="mix-field-label">
              <span class="mix-field-name"><span class="mix-field-dot negotiated"></span>Negotiated</span>
              <span class="mix-field-value"><span id="mix-negotiated-val">35</span>%</span>
            </div>
            <input type="range" min="0" max="100" value="35" class="slider" id="mix-negotiated" oninput="updateMix()">
          </div>
          <div>
            <div class="mix-field-label">
              <span class="mix-field-name"><span class="mix-field-dot avoidance"></span>Cost avoidance</span>
              <span class="mix-field-value"><span id="mix-avoidance-val">30</span>%</span>
            </div>
            <input type="range" min="0" max="100" value="30" class="slider" id="mix-avoidance" oninput="updateMix()">
          </div>
          <div>
            <div class="mix-field-label">
              <span class="mix-field-name"><span class="mix-field-dot process"></span>Process / efficiency</span>
              <span class="mix-field-value"><span id="mix-process-val">20</span>%</span>
            </div>
            <input type="range" min="0" max="100" value="20" class="slider" id="mix-process" oninput="updateMix()">
          </div>
        </div>

        <div class="mix-realization">
          <span class="mix-realization-label">Blended realization rate</span>
          <span class="mix-realization-value"><span id="live-rr">32</span>%</span>
        </div>
      </div>

      <!-- Baseline integrity -->
      <div class="baseline-section">
        <div class="baseline-section-head">How was this baseline validated?</div>
        <div class="baseline-section-sub">Affects scoring credibility ±8 points · widens confidence interval if self-cert</div>
        <div class="baseline-options" id="baseline-options">
          <label class="baseline-option" data-value="self">
            <input type="radio" name="baselineIntegrity" value="self" onchange="updateBaseline('self')">
            <div class="baseline-opt-name">Procurement self-cert</div>
            <div class="baseline-opt-desc">Internal calc only</div>
            <div class="baseline-opt-delta">Score −8 · CI ×1.20</div>
          </label>
          <label class="baseline-option is-active" data-value="fpa">
            <input type="radio" name="baselineIntegrity" value="fpa" checked onchange="updateBaseline('fpa')">
            <div class="baseline-opt-name">FP&amp;A validated</div>
            <div class="baseline-opt-desc">Finance signed off</div>
            <div class="baseline-opt-delta">Score baseline · CI standard</div>
          </label>
          <label class="baseline-option" data-value="external">
            <input type="radio" name="baselineIntegrity" value="external" onchange="updateBaseline('external')">
            <div class="baseline-opt-name">Externally audited</div>
            <div class="baseline-opt-desc">Third-party verified</div>
            <div class="baseline-opt-delta">Score +5 · CI ×0.85</div>
          </label>
        </div>
      </div>

      <div class="step-actions">
        <button class="btn-secondary" onclick="goToStep(1)">← Back to industry</button>
        <button class="btn-next" onclick="goToStep(3)">
          Continue
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 8h10M8 3l5 5-5 5"/>
          </svg>
        </button>
      </div>
    </div>

    <!-- STEP 3: Stance -->
    <div class="step is-hidden" id="step-3">
      <div class="step-num">STEP 03 / 03</div>
      <h3 class="step-title">Where is your AI investment pointed?</h3>
      <p class="step-desc">This shifts the action list toward where your team is actually working. The score reflects how well your stance is being credited.</p>

      <div class="stance-grid">
        <button class="stance-card" data-stance="efficiency" onclick="setStance('efficiency')">
          <div class="stance-card-num">01</div>
          <div class="stance-card-title">Workflow efficiency</div>
          <div class="stance-card-desc">Speed, automation, FTE leverage. AI pointed at how fast the team executes.</div>
        </button>
        <button class="stance-card is-active" data-stance="mixed" onclick="setStance('mixed')">
          <div class="stance-card-num">02</div>
          <div class="stance-card-title">Mixed posture</div>
          <div class="stance-card-desc">Some efficiency, some margin capture. The most common posture today.</div>
        </button>
        <button class="stance-card" data-stance="advantage" onclick="setStance('advantage')">
          <div class="stance-card-num">03</div>
          <div class="stance-card-title">Cost advantage</div>
          <div class="stance-card-desc">AI pointed at margin: rate arbitrage, leakage detection, autonomous negotiation.</div>
        </button>
      </div>

      <div class="step-actions">
        <button class="btn-secondary" onclick="goToStep(2)">← Back to savings</button>
        <button class="btn-next btn-submit" id="btn-generate" onclick="openDiagnosticModal()">
          Generate diagnostic
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 8h10M8 3l5 5-5 5"/>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- =================== GRAVITY FORM 441 — POPUP MODAL =================== -->
<div class="cas-modal-overlay" id="cas-modal-overlay">
  <div class="cas-modal" role="dialog" aria-modal="true" aria-labelledby="cas-modal-head">
    <button class="cas-modal-close" id="cas-modal-close" aria-label="Close" onclick="closeDiagnosticModal()">
      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M3 3l10 10M13 3L3 13"/>
      </svg>
    </button>

    <div class="cas-modal-eyebrow">One last step</div>
    <h3 class="cas-modal-head" id="cas-modal-head">Where should we send your diagnostic?</h3>
    <p class="cas-modal-sub">Tell us where to send the results so we can tailor the benchmark context. Your results stay private — submitting unlocks your full diagnostic.</p>

    <div class="cas-modal-form" id="cas-modal-form">
      <?php
        // Render Gravity Form 441 here. A custom Page Template's literal HTML
        // is NOT run through the_content filter, so a bare [gravityform] shortcode
        // would print as plain text. do_shortcode() forces WordPress to parse it.
        if ( function_exists( 'do_shortcode' ) ) {
          echo do_shortcode( '[gravityform id="441" title="false" description="false" ajax="true"]' );
        } else {
          echo '<p>Form unavailable. Please contact us directly.</p>';
        }
      ?>
    </div>

    <div class="cas-modal-hint">Submit the form above and your results will appear automatically.</div>
  </div>
</div>

<!-- =================== RESULT =================== -->
<section class="section output" id="output">
  <div class="output-bg"></div>
  <div class="section-inner" style="position: relative; z-index: 1;">

    <div class="result-head">
      <div class="result-eyebrow">Your result</div>
      <h2 class="result-title">Where your savings story lands.</h2>
    </div>

    <!-- Hero number -->
    <div class="hon-card" id="hon-card">
      <div class="hon-label">Vaporized — savings reported but not realized in the P&amp;L</div>
      <div class="hon-value" id="hon-value">$0M</div>
      <div class="hon-meta">
        <span class="ci-label" id="ci-label">±15%</span> confidence interval · range <b class="mono" id="hon-range">$0M – $0M</b>
      </div>
      <p class="hon-narrative">
        Of <b id="hon-reported">$0M</b> reported, only <b id="hon-realized">$0M</b> survives the realization-rate test.
      </p>

      <!-- Warnings -->
      <div class="callout callout-red" id="cal-inflated-hard">
        <span class="callout-label">⚠ Reported claim well above APQC norms</span>
        <span id="cal-inflated-text"></span>
      </div>
      <div class="callout callout-amber" id="cal-inflated-soft">
        <span class="callout-label">⚠ Reported claim above APQC norms</span>
        <span id="cal-inflated-soft-text"></span>
      </div>
      <div class="callout callout-amber" id="cal-overflow">
        <span class="callout-label">⚠ Modeled gap exceeds defensible range</span>
        <span id="cal-overflow-text"></span>
      </div>
      <div class="callout callout-purple" id="cal-mixshape">
        <span class="callout-label">⚠ Hard-cost mix exceeds industry capacity</span>
        <span id="cal-mixshape-text"></span>
      </div>
    </div>

    <!-- Score gauge + band -->
    <div class="score-row" id="score-row">
      <div class="score-gauge-wrap">
        <div class="score-gauge" id="score-gauge">
          <svg viewBox="0 0 200 200">
            <circle cx="100" cy="100" r="88" fill="none" stroke-width="6" class="score-gauge-track"/>
            <circle cx="100" cy="100" r="88" fill="none" stroke-width="6" class="score-gauge-fill"
              stroke-dasharray="553" stroke-dashoffset="553" stroke-linecap="round" id="gauge-fill"/>
          </svg>
          <div class="score-gauge-inner">
            <div class="score-value" id="score-value">—</div>
            <div class="score-of">of 100</div>
          </div>
        </div>
      </div>

      <div class="score-info">
        <div class="pills-row">
          <span class="pill pill-band" id="pill-band">—</span>
          <span class="pill pill-cap" id="pill-cap">Score Capped @ 59</span>
          <span class="pill pill-completeness" id="pill-completeness">—</span>
        </div>
        <h3 class="score-headline" id="score-headline">—</h3>
        <p class="score-blurb" id="score-blurb">—</p>
        <p class="completeness-context" id="completeness-context">—</p>
        <div class="score-coaching">
          <span class="score-coaching-label">What this means for your team</span>
          <span class="score-coaching-text" id="score-coaching-text">—</span>
        </div>
      </div>
    </div>

    <!-- Result table -->
    <div class="result-table">
      <div class="result-row is-header">
        <span>Metric</span>
        <span style="text-align:right;padding-right:24px">Your figure</span>
        <span style="padding-left:8px">Source / context</span>
      </div>
      <div class="result-row">
        <span class="result-label">Reported</span>
        <span class="result-value" id="rt-reported" style="text-align:right;padding-right:24px">$0M</span>
        <span class="result-source" style="padding-left:8px">Your input</span>
      </div>
      <div class="result-row">
        <span class="result-label">Realized</span>
        <span class="result-value" id="rt-realized" style="text-align:right;padding-right:24px">$0M</span>
        <span class="result-source" style="padding-left:8px">Reported × blended realization rate</span>
      </div>
      <div class="result-row is-highlight">
        <span class="result-label">Vaporized</span>
        <span class="result-value" id="rt-vaporized" style="text-align:right;padding-right:24px">$0M</span>
        <span class="result-source" style="padding-left:8px">Bain<sup title="Bain & Company savings realization research">¹</sup> · WorldCC<sup title="WorldCC 2025 contract value-gap study">²</sup></span>
      </div>
      <div class="result-row">
        <span class="result-label">Industry median (vaporized)</span>
        <span class="result-value" id="rt-median" style="text-align:right;padding-right:24px">$0M</span>
        <span class="result-source" style="padding-left:8px">Hackett vertical benchmark</span>
      </div>
    </div>

    <!-- Action cards -->
    <div class="actions-section">
      <div class="actions-head">
        <div class="actions-title">What changes the number</div>
        <div class="actions-sub">Three actions · Sequenced highest-impact first</div>
      </div>
      <div class="actions-grid" id="actions-grid"></div>
    </div>

    <!-- CTA -->
    <div class="cta-strip">
      <div>
        <h3 class="cta-title">Send this to your <em>CFO.</em></h3>
        <p class="cta-sub">A one-page PDF report with the figures, the methodology, and the action list — formatted so it can be forwarded without editing.</p>
      </div>
      <div class="cta-actions">
        <button class="cta-btn cta-btn-primary" id="btn-download-report" onclick="downloadReport()">
          Download Report
        </button>
        <a href="/request-a-demo" class="cta-btn cta-btn-secondary">
          Talk to a Zycus advisor
        </a>
      </div>
    </div>
  </div>
</section>

<!-- =================== METHODOLOGY FOOTER =================== -->
<footer class="methodology-strip" id="methodology">
  <div class="methodology-inner">
    <div class="method-head">Research basis · Methodology v1.0</div>
    <div class="method-body">
      Realization rates triangulated from <b>Bain &amp; Company</b> (savings realization research), <b>Bain × Efficio</b> (negotiated savings leakage), <b>CAPS Research</b> (cost avoidance crediting), <b>McKinsey P2P</b> (process savings yield), and <b>WorldCC 2025</b> (contract value-gap data). Industry-median benchmarks from Hackett vertical reports. Methodology v1.0 available at <a href="https://zycus.com/methodology">zycus.com/methodology</a>. Every output frames a <b>±15% confidence interval</b>, dynamically widened when baseline integrity or mix-shape plausibility flags trigger.
    </div>
    <div class="method-footer">
      <div>Built by Zycus in partnership with The Hackett Group · v0.4.1 · For diagnostic use only</div>
      <!--<div class="method-footer-links">-->
      <!--  <a href="#methodology">Full methodology</a>-->
      <!--  <a href="#">Privacy</a>-->
      <!--  <a href="#">Contact</a>-->
      <!--</div>-->
    </div>
  </div>
</footer>


<script>
/* ============================================================
   STATE (preserved from v0.3.8 — engine signature unchanged)
   ============================================================ */
const state = {
  spend: 1200,
  industry: "manufacturing",
  reported: 48,
  rate: 4.0,
  mix: { hard: 15, negotiated: 35, avoidance: 30, process: 20 },
  stance: "mixed",
  baselineIntegrity: "fpa",
  drillOpen: false,
  weights: { realization: 0.60, capture: 0.40 },
};

const INDUSTRY_NAMES = {
  manufacturing: "Manufacturing", cpg: "Consumer Goods",
  pharma: "Pharma & Life Sci", financial: "Financial Services",
  retail: "Retail", energy: "Energy & Utilities",
  tech: "Technology", healthcare: "Healthcare", other: "Other"
};

const INDUSTRY_SUBS = {
  manufacturing: "Industrial · Direct mat-heavy", cpg: "CPG · High freight share",
  pharma: "Regulated · Services-heavy", financial: "Services · IT-heavy",
  retail: "High freight · Margin-thin", energy: "Commodity-driven",
  tech: "SaaS · IT-heavy", healthcare: "Regulated services", other: "Cross-industry"
};

/* Industry icons (SVG path data) — clean line-icon style */
const INDUSTRY_ICONS = {
  manufacturing: "M3 21V9l9-6 9 6v12M9 21V13h6v8",
  cpg: "M5 4h14l-1 16H6L5 4zM5 4l1-2h12l1 2M9 9v4M15 9v4",
  pharma: "M9 3h6v6h-6zM6 9h12v12H6zM12 13v4M10 15h4",
  financial: "M3 21h18M5 21V8l7-5 7 5v13M9 12v5M15 12v5",
  retail: "M3 7h18l-2 13H5L3 7zM8 7V5a4 4 0 018 0v2",
  energy: "M13 2L4 14h7l-1 8 9-12h-7l1-8z",
  tech: "M4 5h16v10H4zM10 19h4M8 19h8M2 9h2M20 9h2",
  healthcare: "M19 14c1.5 0 3-1.5 3-3s-1.5-3-3-3c-1.4 0-2.9 1-3 2-0.1-1-1.6-2-3-2-1.5 0-3 1.5-3 3 0 3 4 5 6 7M3 12h6M6 9v6",
  other: "M3 12l9-9 9 9M5 10v10h14V10M9 21V14h6v7"
};

/* ============================================================
   ENGINE CONFIG (inline JSON, loaded synchronously)
   ============================================================ */
</script>

<script type="application/json" id="cas-engine-config">
{
  "version": "1.0.0",
  "lastUpdated": "2026-05-12",
  "owner": "methodology@zycus.com",
  "realizationRates": { "hard": 0.80, "negotiated": 0.475, "avoidance": 0.25, "process": 0.15 },
  "leverYields": { "freight": 0.05, "rawMaterial": 0.025, "indirectLeakage": 0.05, "tailConsolidation": 0.115, "compliance": 0.03 },
  "bandThresholds": { "leader": 80, "ready": 60, "mixed": 30 },
  "stanceCapture": { "efficiency": 0.40, "mixed": 0.55, "advantage": 0.75 },
  "ciSpread": 0.15,
  "vaporizationCapPct": 0.05,
  "vaporizationCapAbsoluteMusd": 150,
  "scaleDecayThreshold": 1000,
  "inflatedClaimsWarnSoft": 0.08,
  "inflatedClaimsWarnHard": 0.10,
  "stanceCaptureBaseline": 0.40,
  "stanceClampThreshold": 0.40,
  "inflatedClaimsScoreCapHard": 59,
  "mixShapeToleranceFactor": 1.20,
  "baselineIntegrityScoreDelta": { "self": -8, "fpa": 0, "external": 5 },
  "ciCompoundFactors": { "baselineSelf": 1.20, "baselineExternal": 0.85, "mixShapeImplausible": 1.25 },
  "industryDefaults": {
    "manufacturing": { "mix": { "hard": 15, "negotiated": 35, "avoidance": 30, "process": 20 }, "rate": 6.5 },
    "cpg": { "mix": { "hard": 18, "negotiated": 38, "avoidance": 28, "process": 16 }, "rate": 7.0 },
    "pharma": { "mix": { "hard": 12, "negotiated": 30, "avoidance": 35, "process": 23 }, "rate": 5.5 },
    "financial": { "mix": { "hard": 8, "negotiated": 25, "avoidance": 40, "process": 27 }, "rate": 4.5 },
    "retail": { "mix": { "hard": 20, "negotiated": 40, "avoidance": 25, "process": 15 }, "rate": 5.0 },
    "energy": { "mix": { "hard": 14, "negotiated": 33, "avoidance": 32, "process": 21 }, "rate": 6.0 },
    "tech": { "mix": { "hard": 10, "negotiated": 28, "avoidance": 38, "process": 24 }, "rate": 4.0 },
    "healthcare": { "mix": { "hard": 15, "negotiated": 30, "avoidance": 33, "process": 22 }, "rate": 5.5 },
    "other": { "mix": { "hard": 14, "negotiated": 32, "avoidance": 32, "process": 22 }, "rate": 5.5 }
  },
  "industryProfiles": {
    "manufacturing": { "directMaterials": 0.34, "logistics": 0.11, "indirectMRO": 0.18, "services": 0.14, "it": 0.14, "tail": 0.09 },
    "cpg": { "directMaterials": 0.38, "logistics": 0.13, "indirectMRO": 0.15, "services": 0.12, "it": 0.12, "tail": 0.10 },
    "pharma": { "directMaterials": 0.22, "logistics": 0.06, "indirectMRO": 0.12, "services": 0.30, "it": 0.20, "tail": 0.10 },
    "financial": { "directMaterials": 0.04, "logistics": 0.02, "indirectMRO": 0.08, "services": 0.40, "it": 0.34, "tail": 0.12 },
    "retail": { "directMaterials": 0.42, "logistics": 0.16, "indirectMRO": 0.10, "services": 0.10, "it": 0.10, "tail": 0.12 },
    "energy": { "directMaterials": 0.30, "logistics": 0.10, "indirectMRO": 0.20, "services": 0.20, "it": 0.13, "tail": 0.07 },
    "tech": { "directMaterials": 0.10, "logistics": 0.04, "indirectMRO": 0.10, "services": 0.30, "it": 0.36, "tail": 0.10 },
    "healthcare": { "directMaterials": 0.30, "logistics": 0.06, "indirectMRO": 0.14, "services": 0.22, "it": 0.18, "tail": 0.10 },
    "other": { "directMaterials": 0.25, "logistics": 0.10, "indirectMRO": 0.15, "services": 0.20, "it": 0.20, "tail": 0.10 }
  },
  "industryMedianRealization": {
    "manufacturing": 0.36, "cpg": 0.40, "pharma": 0.34, "financial": 0.30,
    "retail": 0.42, "energy": 0.37, "tech": 0.32, "healthcare": 0.36, "other": 0.36
  },
  "currentCaptureMatrix": {
    "manufacturing": { "freight": 0.25, "rawMaterial": 0.30, "indirectLeakage": 0.18, "tailConsolidation": 0.20, "compliance": 0.15 },
    "cpg": { "freight": 0.30, "rawMaterial": 0.32, "indirectLeakage": 0.20, "tailConsolidation": 0.25, "compliance": 0.15 },
    "pharma": { "freight": 0.20, "rawMaterial": 0.25, "indirectLeakage": 0.22, "tailConsolidation": 0.18, "compliance": 0.20 },
    "financial": { "freight": 0.05, "rawMaterial": 0.10, "indirectLeakage": 0.30, "tailConsolidation": 0.22, "compliance": 0.25 },
    "retail": { "freight": 0.40, "rawMaterial": 0.35, "indirectLeakage": 0.18, "tailConsolidation": 0.20, "compliance": 0.15 },
    "energy": { "freight": 0.25, "rawMaterial": 0.30, "indirectLeakage": 0.20, "tailConsolidation": 0.18, "compliance": 0.20 },
    "tech": { "freight": 0.05, "rawMaterial": 0.10, "indirectLeakage": 0.28, "tailConsolidation": 0.25, "compliance": 0.20 },
    "healthcare": { "freight": 0.12, "rawMaterial": 0.20, "indirectLeakage": 0.20, "tailConsolidation": 0.18, "compliance": 0.22 },
    "other": { "freight": 0.20, "rawMaterial": 0.22, "indirectLeakage": 0.20, "tailConsolidation": 0.20, "compliance": 0.18 }
  }
}
</script>

<script>
/* ============================================================
   CONFIG LOADER (preserved from v0.3.8)
   ============================================================ */
let CAS_CONFIG = null;
try {
  CAS_CONFIG = JSON.parse(document.getElementById("cas-engine-config").textContent);
} catch (e) {
  console.error("[CAS] Config load failed:", e);
}

const RR = CAS_CONFIG.realizationRates;
const LEVERS = CAS_CONFIG.leverYields;
const PROFILES = CAS_CONFIG.industryProfiles;
const INDUSTRY_MEDIAN_RR = CAS_CONFIG.industryMedianRealization;
const STANCE_CAPTURE = CAS_CONFIG.stanceCapture;
const CURRENT_CAPTURE = CAS_CONFIG.currentCaptureMatrix;
const INDUSTRY_DEFAULTS = CAS_CONFIG.industryDefaults;
const BAND_THRESHOLDS = CAS_CONFIG.bandThresholds;
const CI_SPREAD = CAS_CONFIG.ciSpread;
const VAPORIZATION_CAP_PCT = CAS_CONFIG.vaporizationCapPct;
const VAPORIZATION_CAP_ABSOLUTE = CAS_CONFIG.vaporizationCapAbsoluteMusd || 150;
const SCALE_DECAY_THRESHOLD = CAS_CONFIG.scaleDecayThreshold;
const INFLATED_WARN_SOFT = CAS_CONFIG.inflatedClaimsWarnSoft || 0.08;
const INFLATED_WARN_HARD = CAS_CONFIG.inflatedClaimsWarnHard || 0.10;
const STANCE_CAPTURE_BASELINE = CAS_CONFIG.stanceCaptureBaseline || 0.40;
const STANCE_CLAMP_THRESHOLD = CAS_CONFIG.stanceClampThreshold || 0.40;
const INFLATED_SCORE_CAP_HARD = CAS_CONFIG.inflatedClaimsScoreCapHard || 59;
const MIX_SHAPE_TOLERANCE = CAS_CONFIG.mixShapeToleranceFactor || 1.20;
const BASELINE_SCORE_DELTA = CAS_CONFIG.baselineIntegrityScoreDelta || { self: -8, fpa: 0, external: 5 };
const CI_COMPOUND_FACTORS = CAS_CONFIG.ciCompoundFactors || { baselineSelf: 1.20, baselineExternal: 0.85, mixShapeImplausible: 1.25 };

/* Formatters */
const fmtMoney = (n) => {
  if (n == null || isNaN(n)) return "$0M";
  if (n >= 1000) return "$" + (n / 1000).toFixed(1) + "B";
  return "$" + Math.round(n) + "M";
};
const fmt = (n) => Math.round(n);
const pct = (n) => (n * 100).toFixed(1) + "%";

/* ============================================================
   ENGINE — calculate() verbatim from v0.3.8 (with FP-epsilon fix from harness run)
   ============================================================ */
function calculate() {
  const stance = state.stance || "mixed";
  const baselineIntegrity = state.baselineIntegrity || "fpa";
  const industry = state.industry || "other";

  const total = Math.max(state.spend || 0, 1);
  const reported = Math.max(state.reported || 0, 0);

  // Normalize mix
  const rawMix = state.mix || { hard: 25, negotiated: 25, avoidance: 25, process: 25 };
  const mixSum = (rawMix.hard||0) + (rawMix.negotiated||0) + (rawMix.avoidance||0) + (rawMix.process||0);
  let workingMix;
  if (mixSum < 1) {
    const def = INDUSTRY_DEFAULTS[industry] || INDUSTRY_DEFAULTS.other;
    workingMix = { ...def.mix };
  } else {
    const factor = 100 / mixSum;
    workingMix = {
      hard: (rawMix.hard||0) * factor,
      negotiated: (rawMix.negotiated||0) * factor,
      avoidance: (rawMix.avoidance||0) * factor,
      process: (rawMix.process||0) * factor,
    };
  }

  const profile = PROFILES[industry] || PROFILES.other;

  // Mix-shape plausibility (with FP epsilon from harness run)
  const hardCapableShare = profile.directMaterials + profile.logistics + 0.5 * profile.indirectMRO;
  const plausibilityCeilingPct = hardCapableShare * MIX_SHAPE_TOLERANCE * 100;
  const FP_EPSILON = 1e-9;
  const mixShapeImplausible = workingMix.hard > plausibilityCeilingPct + FP_EPSILON;
  const hardExcessPct = mixShapeImplausible ? (workingMix.hard - plausibilityCeilingPct) : 0;

  // CI compound (early so vaporization bounds use it)
  let ciMultiplier = 1.0;
  if (baselineIntegrity === "self") ciMultiplier *= CI_COMPOUND_FACTORS.baselineSelf;
  else if (baselineIntegrity === "external") ciMultiplier *= CI_COMPOUND_FACTORS.baselineExternal;
  if (mixShapeImplausible) ciMultiplier *= CI_COMPOUND_FACTORS.mixShapeImplausible;
  const effectiveCI = CI_SPREAD * ciMultiplier;
  const ciCompoundActive = ciMultiplier !== 1.0;

  // Effective mix
  const effectiveMix = {
    hard: workingMix.hard - hardExcessPct,
    negotiated: workingMix.negotiated + hardExcessPct,
    avoidance: workingMix.avoidance,
    process: workingMix.process,
  };

  const realizationRate =
    (effectiveMix.hard/100) * RR.hard +
    (effectiveMix.negotiated/100) * RR.negotiated +
    (effectiveMix.avoidance/100) * RR.avoidance +
    (effectiveMix.process/100) * RR.process;

  const realized = reported * realizationRate;
  const vaporizedRaw = reported - realized;

  // Vaporization cap
  const vaporizationCapPctVal = total * VAPORIZATION_CAP_PCT;
  const vaporizationCap = Math.min(vaporizationCapPctVal, VAPORIZATION_CAP_ABSOLUTE);
  const vaporized = Math.max(0, Math.min(vaporizedRaw, vaporizationCap));
  const vaporizedOverflow = Math.max(0, vaporizedRaw - vaporizationCap);
  const vaporizedOverflowTriggered = vaporizedOverflow > 0;
  const vaporizationCapBindingConstraint =
    vaporizationCapPctVal <= VAPORIZATION_CAP_ABSOLUTE ? "percentage" : "absolute";

  const realizedLower = realized * (1 - effectiveCI);
  const realizedUpper = realized * (1 + effectiveCI);
  const vaporizedLower = vaporized * (1 - effectiveCI);
  const vaporizedUpper = vaporized * (1 + effectiveCI);

  // Industry median for benchmark row
  const industryMedianRR = INDUSTRY_MEDIAN_RR[industry] || 0.35;
  const industryMedianVaporized = Math.min(reported * (1 - industryMedianRR), vaporizationCap);

  // Scale decay
  const scaleAdjuster = Math.min(1, Math.sqrt(SCALE_DECAY_THRESHOLD / total));

  // Stance asymmetric clamp
  const stanceCaptureRaw = STANCE_CAPTURE[stance] != null ? STANCE_CAPTURE[stance] : 0.55;
  const stancePremium = Math.max(0, stanceCaptureRaw - STANCE_CAPTURE_BASELINE);
  const stanceClampMultiplier = Math.min(1, Math.pow(realizationRate / STANCE_CLAMP_THRESHOLD, 2));
  const captureRate = STANCE_CAPTURE_BASELINE + stancePremium * stanceClampMultiplier;

  let wR = state.weights.realization, wC = state.weights.capture;
  if (wR + wC < 0.01) { wR = 0.60; wC = 0.40; }

  const rawScore = Math.min(100, Math.max(0, Math.round(100 * (wR * (realizationRate / 0.80) + wC * captureRate))));

  const reportedAsPctOfSpend = total > 0 ? reported / total : 0;
  const insufficientInput = reportedAsPctOfSpend < 0.005;

  const inflatedClaimsWarnSoft = reportedAsPctOfSpend >= INFLATED_WARN_SOFT && reportedAsPctOfSpend < INFLATED_WARN_HARD;
  const inflatedClaimsWarnHard = reportedAsPctOfSpend >= INFLATED_WARN_HARD;

  let scoreAfterInflatedCap = rawScore;
  const inflatedScoreCapApplied = inflatedClaimsWarnHard && rawScore > INFLATED_SCORE_CAP_HARD;
  if (inflatedScoreCapApplied) scoreAfterInflatedCap = INFLATED_SCORE_CAP_HARD;

  const baselineDelta = (BASELINE_SCORE_DELTA[baselineIntegrity] !== undefined) ? BASELINE_SCORE_DELTA[baselineIntegrity] : 0;
  const score = Math.min(100, Math.max(0, scoreAfterInflatedCap + baselineDelta));

  // Band
  let band, bandClass, headline, blurb, coaching;
  const T = BAND_THRESHOLDS;
  if (insufficientInput) {
    band = "Insufficient input"; bandClass = "is-insufficient";
    headline = "Add a savings figure to receive your diagnostic.";
    blurb = "The calculator needs at least one savings figure to assess how much survives the realization-rate test. Enter the figure your team reported last fiscal year — even a directional estimate.";
    coaching = "Once you enter a figure, the diagnostic will surface the realized portion, the vaporized portion, and the three highest-impact actions for your spend profile and stance.";
  } else if (score < T.mixed) {
    band = "Efficiency Trap"; bandClass = "is-trap";
    headline = "Your savings story isn't surviving the P&L test.";
    blurb = "Most of your reported savings vaporize before reaching the operating budget. Your AI is pointed at workflow efficiency, not margin.";
    coaching = "The credibility conversation with finance is winnable, but order of operations matters. Lead with the realization-rate framework — it lets you concede the gap honestly before pivoting to the opportunity. A useful frame for the board: \"Our savings program is real; our reporting framework is what needs to catch up.\"";
  } else if (score < T.ready) {
    band = "Mixed Posture"; bandClass = "is-mixed";
    headline = "Real impact landing, with material upside still ahead.";
    blurb = "You've earned credibility on the savings figures finance accepts. The next horizon is shifting AI from efficiency capture to margin capture.";
    coaching = "You're past the trust-building stage with finance — your team has earned the right to a harder conversation. The shift now is from defending realization to investing in capture: where the next dollar of AI budget should compound margin, not just streamline workflow.";
  } else if (score < T.leader) {
    band = "Cost Advantage Ready"; bandClass = "is-ready";
    headline = "Strong realization discipline. Early arbitrage capture underway.";
    blurb = "Your savings narrative is finance-grade and your AI is starting to touch the right levers. The path from ready to leader is execution depth on the items below.";
    coaching = "You're already operating at a level most peers don't reach. The work ahead is less about new initiatives and more about turning early experiments into systematic capture — moving from \"we ran a freight-arbitrage pilot\" to \"freight arbitrage is core to how we run the function.\"";
  } else {
    band = "Cost Advantage Leader"; bandClass = "is-leader";
    headline = "Margin capture is institutional. The next horizon is scale.";
    blurb = "Your function is operating at the frontier — AI is pointed at margin, realization is finance-grade, and the diagnostic struggles to find a lever you haven't deployed.";
    coaching = "You've earned the credibility to define what the category looks like next. The frame for the board: \"We've moved past procurement-as-cost-center to procurement-as-margin-engine; the next chapter is exporting this operating model across the enterprise.\"";
  }

  // Completeness ratio
  const industryDefault = INDUSTRY_DEFAULTS[industry] || INDUSTRY_DEFAULTS.other;
  const industryTypicalRatePct = (industryDefault.rate || 5.5) / 100;
  const completenessRatio = industryTypicalRatePct > 0 ? reportedAsPctOfSpend / industryTypicalRatePct : 0;
  let completenessBand, completenessCopy;
  if (completenessRatio < 0.5) {
    completenessBand = "under";
    completenessCopy = "Significantly under-reported — industry-typical firms of your size report roughly " + (industryTypicalRatePct*100).toFixed(1) + "% of spend in savings. Your team may be sandbagging.";
  } else if (completenessRatio < 0.8) {
    completenessBand = "below";
    completenessCopy = "Below industry-typical — a typical firm in your industry reports " + (industryTypicalRatePct*100).toFixed(1) + "% of spend. Worth investigating whether methodology is conservative.";
  } else if (completenessRatio <= 1.2) {
    completenessBand = "aligned";
    completenessCopy = "Aligned with industry norms (~" + (industryTypicalRatePct*100).toFixed(1) + "% typical).";
  } else if (completenessRatio <= 1.5) {
    completenessBand = "above";
    completenessCopy = "Above industry-typical — worth confirming methodology with finance.";
  } else {
    completenessBand = "high";
    completenessCopy = "Significantly above industry norms — see inflated-claims warning.";
  }

  // Levers (used by buildActions)
  const cap = CURRENT_CAPTURE[industry] || CURRENT_CAPTURE.other;
  const grossLevers = {
    freight: profile.logistics * LEVERS.freight * total * scaleAdjuster,
    rawMaterial: profile.directMaterials * LEVERS.rawMaterial * total * scaleAdjuster,
    indirectLeakage: profile.indirectMRO * LEVERS.indirectLeakage * total * scaleAdjuster,
    tailConsolidation: profile.tail * LEVERS.tailConsolidation * total * scaleAdjuster,
    compliance: profile.services * LEVERS.compliance * total * scaleAdjuster,
  };
  const leverValues = {
    freight: grossLevers.freight * (1 - cap.freight),
    rawMaterial: grossLevers.rawMaterial * (1 - cap.rawMaterial),
    indirectLeakage: grossLevers.indirectLeakage * (1 - cap.indirectLeakage),
    tailConsolidation: grossLevers.tailConsolidation * (1 - cap.tailConsolidation),
    compliance: grossLevers.compliance * (1 - cap.compliance),
  };

  if (insufficientInput) {
    return {
      reported, realized: 0, vaporized: 0, vaporizedRaw: 0,
      vaporizedOverflow: 0, vaporizedOverflowTriggered: false, vaporizationCapBindingConstraint: "n/a",
      realizedLower: 0, realizedUpper: 0, vaporizedLower: 0, vaporizedUpper: 0,
      industryMedianVaporized: 0, realizationRate, effectiveMix,
      rawScore: null, scoreAfterInflatedCap: null, score: null,
      band, bandClass, headline, blurb, coaching, insufficientInput: true,
      inflatedClaimsWarnSoft: false, inflatedClaimsWarnHard: false, inflatedScoreCapApplied: false,
      reportedAsPctOfSpend, mixShapeImplausible: false, hardExcessPct: 0,
      baselineDelta: 0, baselineIntegrity, effectiveCI: CI_SPREAD, ciMultiplier: 1.0, ciCompoundActive: false,
      completenessRatio: 0, completenessBand: "n/a", completenessCopy: "",
      leverValues: {}, grossLevers: {}, scaleAdjuster,
    };
  }

  return {
    reported, realized, vaporized, vaporizedRaw,
    vaporizedOverflow, vaporizedOverflowTriggered, vaporizationCapBindingConstraint,
    realizedLower, realizedUpper, vaporizedLower, vaporizedUpper,
    industryMedianVaporized, realizationRate, effectiveMix,
    rawScore, scoreAfterInflatedCap, score,
    band, bandClass, headline, blurb, coaching, insufficientInput: false,
    inflatedClaimsWarnSoft, inflatedClaimsWarnHard, inflatedScoreCapApplied,
    reportedAsPctOfSpend, mixShapeImplausible, hardExcessPct,
    baselineDelta, baselineIntegrity, effectiveCI, ciMultiplier, ciCompoundActive,
    completenessRatio, completenessBand, completenessCopy,
    leverValues, grossLevers, scaleAdjuster,
  };
}

function buildActions(levers, rr, stance) {
  const actions = [];
  if (rr < 0.40) {
    actions.push({
      title: "Re-baseline savings methodology with finance using the realization-rate framework above.",
      capability: "Methodology · Foundational",
      impact: "Credibility win", isCredibility: true,
    });
  }
  const leverActions = [
    { title: "Automate contract compliance recovery across your top 200 rebate-bearing contracts.", capability: "Merlin Pay", impact: levers.compliance },
    { title: "Deploy indirect rate-leakage detection on professional services and IT.", capability: "Merlin ANA", impact: levers.indirectLeakage },
    { title: "Consolidate tail spend via autonomous negotiation on sub-$50K transactions.", capability: "Merlin Sourcing", impact: levers.tailConsolidation },
  ];
  if (stance === "advantage") {
    leverActions.push({ title: "Extend AI coverage to freight rate arbitrage on top 40 lanes.", capability: "Merlin Agentic Platform", impact: levers.freight });
  }
  leverActions.sort((a, b) => b.impact - a.impact);
  while (actions.length < 3 && leverActions.length) actions.push(leverActions.shift());
  return actions.slice(0, 3);
}

/* ============================================================
   UI HANDLERS
   ============================================================ */

// Build industry grid
function buildIndustryGrid() {
  const grid = document.getElementById("industry-grid");
  if (!grid) return;
  const industries = ["manufacturing", "cpg", "pharma", "financial", "retail", "energy", "tech", "healthcare", "other"];
  grid.innerHTML = industries.map(key => `
    <button class="industry-card ${key === state.industry ? 'is-active' : ''}" data-industry="${key}" onclick="setIndustry('${key}')">
      <svg class="industry-icon" viewBox="0 0 24 24">
        <path d="${INDUSTRY_ICONS[key]}"/>
      </svg>
      <div class="industry-name">${INDUSTRY_NAMES[key]}</div>
      <div class="industry-sub">${INDUSTRY_SUBS[key]}</div>
    </button>
  `).join('');
}

function setIndustry(industry) {
  state.industry = industry;
  document.querySelectorAll(".industry-card").forEach(c => {
    c.classList.toggle("is-active", c.dataset.industry === industry);
  });
  // Apply industry defaults to mix
  const d = INDUSTRY_DEFAULTS[industry] || INDUSTRY_DEFAULTS.other;
  state.mix = { ...d.mix };
  state.rate = d.rate;
  // Sync mix sliders
  ["hard","negotiated","avoidance","process"].forEach(k => {
    const el = document.getElementById("mix-" + k);
    if (el) el.value = state.mix[k];
    const lab = document.getElementById("mix-" + k + "-val");
    if (lab) lab.textContent = Math.round(state.mix[k]);
  });
  // Sync rate slider
  const rateEl = document.getElementById("savings-rate");
  if (rateEl) rateEl.value = d.rate;
  const rateDisp = document.getElementById("rate-display");
  if (rateDisp) rateDisp.textContent = d.rate.toFixed(1);
  updateMixBar();
}

function updateSpend() {
  const el = document.getElementById("spend");
  state.spend = parseFloat(el.value);
  const disp = document.getElementById("spend-display");
  const unit = document.getElementById("spend-unit");
  if (state.spend >= 1000) {
    disp.textContent = (state.spend / 1000).toFixed(1);
    unit.textContent = "B";
  } else {
    disp.textContent = state.spend;
    unit.textContent = "M";
  }
  // Sync reported to rate
  const newReported = state.spend * state.rate / 100;
  state.reported = Math.min(newReported, 500);
  const repEl = document.getElementById("reported");
  if (repEl) {
    repEl.value = state.reported;
    document.getElementById("reported-display").textContent = Math.round(state.reported);
  }
}

function updateReported() {
  const el = document.getElementById("reported");
  state.reported = parseFloat(el.value);
  document.getElementById("reported-display").textContent = Math.round(state.reported);
  // Sync rate
  if (state.spend > 0) {
    state.rate = (state.reported / state.spend) * 100;
    const rateEl = document.getElementById("savings-rate");
    if (rateEl) rateEl.value = Math.min(state.rate, 15);
    document.getElementById("rate-display").textContent = state.rate.toFixed(1);
  }
}

function updateRate() {
  const el = document.getElementById("savings-rate");
  state.rate = parseFloat(el.value);
  document.getElementById("rate-display").textContent = state.rate.toFixed(1);
  // Sync reported
  state.reported = state.spend * state.rate / 100;
  state.reported = Math.min(state.reported, 500);
  const repEl = document.getElementById("reported");
  if (repEl) {
    repEl.value = state.reported;
    document.getElementById("reported-display").textContent = Math.round(state.reported);
  }
}

function updateMix() {
  ["hard","negotiated","avoidance","process"].forEach(k => {
    const el = document.getElementById("mix-" + k);
    state.mix[k] = parseFloat(el.value);
    document.getElementById("mix-" + k + "-val").textContent = Math.round(state.mix[k]);
  });
  updateMixBar();
}

function updateMixBar() {
  const sum = state.mix.hard + state.mix.negotiated + state.mix.avoidance + state.mix.process;
  const norm = sum > 0 ? 100/sum : 1;
  ["hard","negotiated","avoidance","process"].forEach(k => {
    const el = document.getElementById("mb-" + k);
    if (el) el.style.width = (state.mix[k] * norm) + "%";
  });
  // Live realization rate
  const rr = (state.mix.hard/100)*0.80 + (state.mix.negotiated/100)*0.475 + (state.mix.avoidance/100)*0.25 + (state.mix.process/100)*0.15;
  const liveEl = document.getElementById("live-rr");
  if (liveEl) liveEl.textContent = Math.round(rr*100);
}

function setStance(s) {
  state.stance = s;
  document.querySelectorAll(".stance-card").forEach(c => c.classList.toggle("is-active", c.dataset.stance === s));
}

function updateBaseline(value) {
  state.baselineIntegrity = value;
  document.querySelectorAll(".baseline-option").forEach(opt => {
    opt.classList.toggle("is-active", opt.dataset.value === value);
  });
}

function goToStep(n) {
  // Update progress indicator
  document.querySelectorAll(".step-progress-item").forEach(item => {
    const step = parseInt(item.dataset.step);
    item.classList.toggle("is-active", step === n);
    item.classList.toggle("is-done", step < n);
  });
  // Hide all steps
  for (let i = 1; i <= 3; i++) {
    const el = document.getElementById("step-" + i);
    if (el) {
      el.classList.add("is-hidden");
      el.classList.remove("is-entering");
    }
  }
  // Show target step with animation
  const target = document.getElementById("step-" + n);
  target.classList.remove("is-hidden");
  // Force reflow to restart animation
  void target.offsetWidth;
  target.classList.add("is-entering");
  // Scroll to top of section
  document.getElementById("diagnostic").scrollIntoView({ behavior: "smooth", block: "start" });
  // On step 2, ensure values are synced
  if (n === 2) { updateMixBar(); }
}

/* ============================================================
   REVEAL — new animated result rendering
   ============================================================ */
function animateCount(el, target, duration = 1200, suffix = "", isCurrency = false) {
  const start = 0;
  const startTime = performance.now();
  function frame(now) {
    const elapsed = now - startTime;
    const progress = Math.min(elapsed / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    const val = start + (target - start) * eased;
    if (isCurrency) {
      el.textContent = fmtMoney(val);
    } else {
      el.textContent = Math.round(val) + suffix;
    }
    if (progress < 1) requestAnimationFrame(frame);
    else {
      if (isCurrency) el.textContent = fmtMoney(target);
      else el.textContent = Math.round(target) + suffix;
    }
  }
  requestAnimationFrame(frame);
}

function reveal() {
  const r = calculate();

  // Hide steps + progress, show output
  for (let i = 1; i <= 3; i++) {
    const el = document.getElementById("step-" + i);
    if (el) el.classList.add("is-hidden");
  }
  document.querySelector(".step-progress").style.display = "none";
  document.querySelector(".section-head").style.display = "none";
  document.getElementById("output").classList.add("is-revealed");

  // Scroll to result
  setTimeout(() => {
    document.querySelector(".result-head").scrollIntoView({ behavior: "smooth", block: "start" });
  }, 100);

  // Hero number
  const honCard = document.getElementById("hon-card");
  const honValue = document.getElementById("hon-value");
  if (r.insufficientInput) {
    honCard.classList.add("is-insufficient");
    honValue.textContent = "—";
    document.getElementById("hon-range").textContent = "Enter a savings figure";
    document.getElementById("hon-reported").textContent = "$0M";
    document.getElementById("hon-realized").textContent = "$0M";
  } else {
    honCard.classList.remove("is-insufficient");
    animateCount(honValue, r.vaporized, 1400, "", true);
    document.getElementById("hon-range").textContent = fmtMoney(r.vaporizedLower) + " – " + fmtMoney(r.vaporizedUpper);
    document.getElementById("hon-reported").textContent = fmtMoney(r.reported);
    document.getElementById("hon-realized").textContent = fmtMoney(r.realized);
  }

  // CI label
  const ciLabel = document.getElementById("ci-label");
  ciLabel.textContent = "±" + (r.effectiveCI * 100).toFixed(0) + "%";

  // Warnings
  const warnSetup = [
    ["cal-inflated-hard", r.inflatedClaimsWarnHard, () => {
      const pct = (r.reportedAsPctOfSpend * 100).toFixed(1);
      document.getElementById("cal-inflated-text").innerHTML =
        `Your reported figure represents <b>${pct}%</b> of managed spend — above APQC's 95th percentile for defensible savings programs (which cluster at 2–5% of spend). The score is hard-capped at 59 to preserve credibility; the input warrants methodology review with finance.`;
    }],
    ["cal-inflated-soft", r.inflatedClaimsWarnSoft, () => {
      const pct = (r.reportedAsPctOfSpend * 100).toFixed(1);
      document.getElementById("cal-inflated-soft-text").innerHTML =
        `Your reported figure represents <b>${pct}%</b> of managed spend — above APQC's 5% median for defensible programs. Worth confirming methodology before forwarding.`;
    }],
    ["cal-overflow", r.vaporizedOverflowTriggered, () => {
      const constraint = r.vaporizationCapBindingConstraint === "absolute" ? "absolute $150M ceiling" : "5% of spend per APQC";
      document.getElementById("cal-overflow-text").innerHTML =
        `Additional modeled gap of <b>${fmtMoney(r.vaporizedOverflow)}</b> exceeds the defensible-display range. Cap binds at the ${constraint}; full modeled figure preserved in methodology log.`;
    }],
    ["cal-mixshape", r.mixShapeImplausible && !r.insufficientInput, () => {
      const userHard = state.mix.hard;
      const profile = PROFILES[state.industry] || PROFILES.other;
      const hardCapable = ((profile.directMaterials + profile.logistics + 0.5*profile.indirectMRO) * 100).toFixed(0);
      document.getElementById("cal-mixshape-text").innerHTML =
        `Your claimed <b>${Math.round(userHard)}%</b> hard-cost mix exceeds spend-profile capacity for your industry (<b>~${hardCapable}%</b>). The excess <b>${r.hardExcessPct.toFixed(0)} pts</b> has been redistributed to negotiated; score reflects this recalibration.`;
    }],
  ];
  warnSetup.forEach(([id, active, setup]) => {
    const el = document.getElementById(id);
    if (active) { setup(); el.classList.add("is-shown"); }
    else { el.classList.remove("is-shown"); }
  });

  // Score gauge
  const gauge = document.getElementById("score-gauge");
  const fill = document.getElementById("gauge-fill");
  gauge.className = "score-gauge " + (r.bandClass || "");
  if (r.score == null) {
    document.getElementById("score-value").textContent = "—";
    fill.style.strokeDashoffset = "553";
  } else {
    // Animate score number
    const scoreEl = document.getElementById("score-value");
    animateCount(scoreEl, r.score, 1400);
    // Animate gauge fill
    const circumference = 553; // 2π × 88
    const offset = circumference * (1 - r.score / 100);
    setTimeout(() => { fill.style.strokeDashoffset = offset; }, 100);
  }

  // Pills
  const pillBand = document.getElementById("pill-band");
  pillBand.textContent = r.band;
  pillBand.className = "pill pill-band " + (r.bandClass || "");

  const pillCap = document.getElementById("pill-cap");
  pillCap.classList.toggle("is-shown", r.inflatedScoreCapApplied);

  const pillComp = document.getElementById("pill-completeness");
  if (!r.insufficientInput && r.completenessBand && r.completenessBand !== "aligned" && r.completenessBand !== "n/a") {
    const labels = { under: "Under-Reported", below: "Below Industry", above: "Above Industry", high: "Significantly Above" };
    pillComp.textContent = labels[r.completenessBand] || r.completenessBand;
    pillComp.className = "pill pill-completeness is-shown is-" + r.completenessBand;
  } else {
    pillComp.classList.remove("is-shown");
  }

  document.getElementById("score-headline").textContent = r.headline;
  document.getElementById("score-blurb").textContent = r.blurb;
  document.getElementById("score-coaching-text").textContent = r.coaching;

  const compCtx = document.getElementById("completeness-context");
  if (!r.insufficientInput && r.completenessCopy && r.completenessBand !== "aligned") {
    compCtx.textContent = r.completenessCopy;
    compCtx.classList.add("is-shown");
  } else {
    compCtx.classList.remove("is-shown");
  }

  // Table
  document.getElementById("rt-reported").textContent = fmtMoney(r.reported);
  document.getElementById("rt-realized").textContent = fmtMoney(r.realized);
  document.getElementById("rt-vaporized").textContent = fmtMoney(r.vaporized);
  document.getElementById("rt-median").textContent = fmtMoney(r.industryMedianVaporized);

  // Actions
  const actions = buildActions(r.leverValues, r.realizationRate, state.stance);
  const grid = document.getElementById("actions-grid");
  grid.innerHTML = actions.map((a, i) => `
    <div class="action-card">
      <div class="action-num">${String(i+1).padStart(2, '0')}</div>
      <div class="action-impact ${a.isCredibility ? 'is-credibility' : ''}">
        ${a.isCredibility ? 'Foundational' : 'Annual impact'}
        <span class="impact-val">${a.isCredibility ? a.impact : fmtMoney(a.impact)}</span>
      </div>
      <div class="action-title">${a.title}</div>
      <div class="action-cap">${a.capability}</div>
    </div>
  `).join('');
}

/* ============================================================
   GRAVITY FORM 441 POPUP MODAL
   ============================================================
   Flow:
     1. "Generate diagnostic" button  -> openDiagnosticModal()
     2. User fills + submits GF 441   -> gform_confirmation_loaded (AJAX)
                                         or MutationObserver fallback
     3. On confirmed submit           -> closeDiagnosticModal() + reveal()
   ============================================================ */
let casModalGfBound = false;

function openDiagnosticModal() {
  const overlay = document.getElementById("cas-modal-overlay");
  if (!overlay) { reveal(); return; } // safety fallback
  overlay.classList.add("is-open");
  document.body.classList.add("cas-modal-open");
  bindGfConfirmation();
}

function closeDiagnosticModal() {
  const overlay = document.getElementById("cas-modal-overlay");
  if (overlay) overlay.classList.remove("is-open");
  document.body.classList.remove("cas-modal-open");
}

// Called once GF 441 confirms a successful submission.
function handleGfSubmitted() {
  closeDiagnosticModal();
  // small delay so the overlay finishes fading before results scroll in
  setTimeout(reveal, 250);
}

// Bind every available GF confirmation hook. Safe to call more than once.
function bindGfConfirmation() {
  if (casModalGfBound) return;
  casModalGfBound = true;

  // 1. Gravity Forms AJAX confirmation event (preferred path).
  if (typeof jQuery !== "undefined") {
    jQuery(document).on("gform_confirmation_loaded", function (event, formId) {
      if (parseInt(formId, 10) === 441) handleGfSubmitted();
    });
  }

  // 2. Fallback: watch the form wrapper for a confirmation node appearing
  //    (covers non-AJAX submits or themes where the jQuery event doesn't fire).
  const formWrap = document.getElementById("cas-modal-form");
  if (formWrap) {
    const obs = new MutationObserver(() => {
      if (formWrap.querySelector(".gform_confirmation_message, .gform_confirmation_wrapper")) {
        obs.disconnect();
        handleGfSubmitted();
      }
    });
    obs.observe(formWrap, { childList: true, subtree: true });
  }
}

// Manual unlock hook — if neither GF hook fires in your environment,
// you can call window.unlockDiagnostic() from the GF confirmation setting.
window.unlockDiagnostic = handleGfSubmitted;

// Close modal on overlay click (outside the card) or Escape key.
document.addEventListener("DOMContentLoaded", () => {
  const overlay = document.getElementById("cas-modal-overlay");
  if (overlay) {
    overlay.addEventListener("click", (e) => {
      if (e.target === overlay) closeDiagnosticModal();
    });
  }
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") closeDiagnosticModal();
  });
});

window.openDiagnosticModal = openDiagnosticModal;
window.closeDiagnosticModal = closeDiagnosticModal;

/* ============================================================
   DOWNLOAD REPORT — generates a one-page PDF from the diagnostic
   ============================================================
   Replaces the old "Email me the snapshot" flow. No email field,
   no validation, no custom events — clicking the button builds a
   PDF client-side (jsPDF) from the same calculate() engine the
   page uses, then downloads it directly.
   ============================================================ */
function downloadReport() {
  if (!window.jspdf || !window.jspdf.jsPDF) {
    // jsPDF library failed to load — fall back to the browser print dialog.
    window.print();
    return;
  }

  const r = (window.calculate ? window.calculate() : null);
  if (!r) return;

  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ unit: "pt", format: "a4" });
  const pageW = doc.internal.pageSize.getWidth();
  const M = 48; // margin
  let y = 0;

  const NAVY = [0, 26, 94];
  const BLUE = [0, 54, 176];
  const AMBER = [180, 83, 9];
  const INK = [10, 17, 36];
  const MUTED = [107, 114, 128];

  const industryName = (window.INDUSTRY_NAMES && window.INDUSTRY_NAMES[state.industry]) || state.industry;
  const money = (n) => fmtMoney(n);

  // Header band
  doc.setFillColor(NAVY[0], NAVY[1], NAVY[2]);
  doc.rect(0, 0, pageW, 96, "F");
  doc.setTextColor(255, 255, 255);
  doc.setFont("helvetica", "bold");
  doc.setFontSize(18);
  doc.text("Cost Advantage Diagnostic", M, 46);
  doc.setFont("helvetica", "normal");
  doc.setFontSize(10);
  doc.setTextColor(200, 210, 235);
  doc.text("Zycus  \u00d7  The Hackett Group   \u00b7   Methodology v1.0", M, 66);
  doc.setFontSize(9);
  doc.text(new Date().toLocaleDateString(), pageW - M, 46, { align: "right" });
  y = 132;

  if (r.insufficientInput) {
    doc.setTextColor(INK[0], INK[1], INK[2]);
    doc.setFont("helvetica", "normal");
    doc.setFontSize(12);
    doc.text("Add a savings figure to generate your diagnostic.", M, y);
    doc.save("Cost-Advantage-Diagnostic.pdf");
    return;
  }

  // Inputs line
  doc.setTextColor(MUTED[0], MUTED[1], MUTED[2]);
  doc.setFont("helvetica", "normal");
  doc.setFontSize(9);
  doc.text(
    "INDUSTRY: " + String(industryName).toUpperCase() +
    "   \u00b7   MANAGED SPEND: " + money(state.spend) +
    "   \u00b7   STANCE: " + String(state.stance).toUpperCase() +
    "   \u00b7   BASELINE: " + String(state.baselineIntegrity).toUpperCase(),
    M, y
  );
  y += 28;

  // Hero number — vaporized
  doc.setTextColor(AMBER[0], AMBER[1], AMBER[2]);
  doc.setFont("helvetica", "bold");
  doc.setFontSize(11);
  doc.text("VAPORIZED \u2014 REPORTED BUT NOT REALIZED IN THE P&L", M, y);
  y += 38;
  doc.setFontSize(46);
  doc.text(money(r.vaporized), M, y);
  y += 22;
  doc.setFont("helvetica", "normal");
  doc.setFontSize(10);
  doc.setTextColor(MUTED[0], MUTED[1], MUTED[2]);
  doc.text(
    "\u00b1" + (r.effectiveCI * 100).toFixed(0) + "% confidence interval  \u00b7  range " +
    money(r.vaporizedLower) + " \u2013 " + money(r.vaporizedUpper),
    M, y
  );
  y += 18;
  doc.text(
    "Of " + money(r.reported) + " reported, " + money(r.realized) + " survives the realization-rate test.",
    M, y
  );
  y += 34;

  // Divider
  doc.setDrawColor(225, 222, 212);
  doc.line(M, y, pageW - M, y);
  y += 28;

  // Score + band
  doc.setTextColor(BLUE[0], BLUE[1], BLUE[2]);
  doc.setFont("helvetica", "bold");
  doc.setFontSize(11);
  doc.text("COST ADVANTAGE SCORE", M, y);
  y += 32;
  doc.setTextColor(INK[0], INK[1], INK[2]);
  doc.setFontSize(40);
  doc.text(String(r.score) + " / 100", M, y);
  y += 22;
  doc.setFontSize(13);
  doc.text(r.band, M, y);
  y += 20;
  doc.setFont("helvetica", "normal");
  doc.setFontSize(11);
  doc.setTextColor(60, 70, 90);
  doc.text(doc.splitTextToSize(r.headline, pageW - M * 2), M, y);
  y += 18;
  doc.setFontSize(10);
  doc.setTextColor(MUTED[0], MUTED[1], MUTED[2]);
  const blurbLines = doc.splitTextToSize(r.blurb, pageW - M * 2);
  doc.text(blurbLines, M, y);
  y += blurbLines.length * 13 + 16;

  // Figures table
  doc.setDrawColor(225, 222, 212);
  doc.line(M, y, pageW - M, y);
  y += 24;
  doc.setFont("helvetica", "bold");
  doc.setFontSize(11);
  doc.setTextColor(INK[0], INK[1], INK[2]);
  doc.text("THE FIGURES", M, y);
  y += 22;

  const rows = [
    ["Reported", money(r.reported), "Your input"],
    ["Realized", money(r.realized), "Reported \u00d7 blended realization rate"],
    ["Vaporized", money(r.vaporized), "Bain \u00b7 WorldCC research"],
    ["Industry median (vaporized)", money(r.industryMedianVaporized), "Hackett vertical benchmark"],
  ];
  doc.setFont("helvetica", "normal");
  doc.setFontSize(10);
  rows.forEach((row) => {
    doc.setTextColor(INK[0], INK[1], INK[2]);
    doc.text(row[0], M, y);
    doc.setFont("helvetica", "bold");
    doc.text(row[1], M + 230, y);
    doc.setFont("helvetica", "normal");
    doc.setTextColor(MUTED[0], MUTED[1], MUTED[2]);
    doc.text(row[2], M + 330, y);
    y += 20;
  });
  y += 12;

  // Actions
  doc.setDrawColor(225, 222, 212);
  doc.line(M, y, pageW - M, y);
  y += 24;
  doc.setFont("helvetica", "bold");
  doc.setFontSize(11);
  doc.setTextColor(INK[0], INK[1], INK[2]);
  doc.text("WHAT CHANGES THE NUMBER", M, y);
  y += 22;

  const actions = buildActions(r.leverValues, r.realizationRate, state.stance);
  actions.forEach((a, i) => {
    doc.setFont("helvetica", "bold");
    doc.setFontSize(10);
    doc.setTextColor(BLUE[0], BLUE[1], BLUE[2]);
    const impactLabel = a.isCredibility ? a.impact : money(a.impact) + " annual impact";
    doc.text(String(i + 1).padStart(2, "0") + "  \u00b7  " + impactLabel, M, y);
    y += 15;
    doc.setFont("helvetica", "normal");
    doc.setTextColor(60, 70, 90);
    const titleLines = doc.splitTextToSize(a.title, pageW - M * 2);
    doc.text(titleLines, M, y);
    y += titleLines.length * 13;
    doc.setTextColor(MUTED[0], MUTED[1], MUTED[2]);
    doc.setFontSize(9);
    doc.text(a.capability, M, y);
    y += 22;
  });

  // Footer
  const footY = doc.internal.pageSize.getHeight() - 40;
  doc.setDrawColor(225, 222, 212);
  doc.line(M, footY - 14, pageW - M, footY - 14);
  doc.setFont("helvetica", "normal");
  doc.setFontSize(8);
  doc.setTextColor(MUTED[0], MUTED[1], MUTED[2]);
  doc.text(
    "Built by Zycus in partnership with The Hackett Group  \u00b7  For diagnostic use only  \u00b7  zycus.com/methodology",
    M, footY
  );

  doc.save("Cost-Advantage-Diagnostic.pdf");
}
window.downloadReport = downloadReport;

/* ============================================================
   PAGE INIT
   ============================================================ */
// Expose for debugging / external triggers
window.state = state;
window.calculate = calculate;
window.reveal = reveal;
window.goToStep = goToStep;
window.INDUSTRY_NAMES = INDUSTRY_NAMES;

document.addEventListener("DOMContentLoaded", () => {
  buildIndustryGrid();
  updateSpend();
  updateMixBar();

  // Nav scroll behavior
  const nav = document.getElementById("nav");
  if (nav) {
    window.addEventListener("scroll", () => {
      const heroBottom = document.getElementById("hero").offsetHeight - 80;
      nav.classList.toggle("is-scrolled", window.scrollY > heroBottom);
    });
  }

  // Animate stat counters when stat-strip enters view
  const statObserver = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.querySelectorAll("[data-count]").forEach(el => {
          const target = parseFloat(el.dataset.count);
          animateCount(el, target, 1600);
        });
        statObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.4 });
  const strip = document.querySelector(".stat-strip");
  if (strip) statObserver.observe(strip);

  // Pre-bind the GF confirmation hooks so a fast submit isn't missed.
  bindGfConfirmation();
});
</script>

</body>
</html>
<?php get_footer(); ?>