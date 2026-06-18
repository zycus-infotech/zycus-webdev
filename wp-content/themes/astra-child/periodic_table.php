<?php
/*
Template Name: Periodic Table of Procurement
Description: Custom page template for The Periodic Table of Procurement
*/
get_header();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Periodic Table Of Procurement — Zycus | Deep Value Procurement AI</title>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
<style>
/* ============================================================
   PERIODIC TABLE OF PROCUREMENT — Zycus Brand Edition (Light)
   Elementor-compatible: all classes namespaced with ptop-
   Colours: Brand Manual 2024
   Primary:   #00C7B1 (teal) · #0095C8 (sky) · #003DA5 (deep)
   Secondary: #2DC84D (green) · #FFBF3F (amber) · #6244BB (purple)
   ============================================================ */

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --z-teal:    #00C7B1;
  --z-sky:     #0095C8;
  --z-deep:    #003DA5;
  --z-navy:    #002D72;
  --z-green:   #2DC84D;
  --z-amber:   #FFBF3F;
  --z-purple:  #6244BB;
  --z-bg:      #ffffff;
  --z-surface: #f7f9fc;
  --z-border:  #e4eaf3;
  --z-text:    #001233;
  --z-muted:   #5a6a85;
  --z-font:    'Open Sans', sans-serif;
}

.ptop-wrap {
  font-family: var(--z-font);
  background: var(--z-bg);
  color: var(--z-text);
  min-height: 100vh;
  overflow-x: hidden;
  position: relative;
}

/* ============================================================
   HEADER — deep navy band matching zycus.com style
   ============================================================ */
.ptop-header {
  position: relative;
  z-index: 1;
  text-align: center;
  padding: 150px 24px 44px;
  background:#0036b0;
  overflow: hidden;
}

/* Subtle diagonal grid on header */
.ptop-header::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,199,177,0.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,199,177,0.06) 1px, transparent 1px);
  background-size: 40px 40px;
  pointer-events: none;
}

/* Brand gradient top stripe */
.ptop-header::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  background: linear-gradient(90deg, var(--z-teal) 0%, var(--z-sky) 50%, var(--z-deep) 100%);
  z-index: 2;
}

.ptop-header-eyebrow {
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: var(--z-teal);
  margin-bottom: 18px;
  position: relative;
  z-index: 1;
}

.ptop-header h1 {
  font-size: clamp(28px, 4.5vw, 58px);
  font-weight: 800;
  line-height: 1.04;
  letter-spacing: -0.5px;
  color: #ffffff;
  margin-bottom: 14px;
  position: relative;
  z-index: 1;
}

.ptop-header h1 span {
  color: var(--z-teal);
}

.ptop-header-sub {
  font-size: 17px;
  font-weight: 400;
  color: rgb(255 255 255 / 70%);
  letter-spacing: 0.2px;
  position: relative;
  z-index: 1;
  margin-bottom: 0;
}

.ptop-header-intro {
  max-width: 800px;
  margin: 22px auto 0;
  position: relative;
  z-index: 1;
}

.ptop-header-intro p {
  font-size: 15px;
  font-weight: 400;
  line-height: 1.75;
  color: rgba(255,255,255,0.58);
}

/* ============================================================
   LEGEND / FILTER BAR
   ============================================================ */
.ptop-controls {
  position: sticky;
  top: 0;
  z-index: 100;
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  align-items: center;
  justify-content: center;
  padding: 14px 24px;
  background: #ffffff;
  border-bottom: 2px solid var(--z-border);
  box-shadow: 0 2px 12px rgba(0,30,80,0.07);
}

.ptop-legend-label {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--z-muted);
  margin-right: 4px;
}

.ptop-filter-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  font-family: var(--z-font);
  font-size: 12px;
  font-weight: 600;
  letter-spacing: 0.3px;
  padding: 7px 15px;
  border-radius: 100px;
  border: 1.5px solid var(--z-border);
  cursor: pointer;
  transition: all 0.18s ease;
  background: #ffffff;
  color: var(--z-muted);
  white-space: nowrap;
}
.ptop-filter-btn:hover {
  border-color: var(--z-navy);
  color: var(--z-navy);
  background: var(--z-surface);
}
.ptop-filter-btn.active {
  color: #ffffff;
  border-color: transparent;
  box-shadow: 0 2px 8px rgba(0,0,0,0.15);
}
.ptop-filter-btn[data-filter="all"].active  { background: var(--z-navy); }
.ptop-filter-btn[data-filter="s"].active    { background: var(--z-teal); }
.ptop-filter-btn[data-filter="d"].active    { background: var(--z-sky); }
.ptop-filter-btn[data-filter="p"].active    { background: var(--z-deep); }
.ptop-filter-btn[data-filter="f-value"].active { background: #d4940a; }
.ptop-filter-btn[data-filter="f-ai"].active { background: var(--z-purple); }

.ptop-filter-swatch {
  width: 10px;
  height: 10px;
  border-radius: 3px;
  flex-shrink: 0;
  display: inline-block;
}

/* ============================================================
   TABLE LAYOUT
   ============================================================ */
.ptop-table-outer {
  position: relative;
  z-index: 1;
  padding: 28px 14px 20px;
  overflow-x: auto;
  background: var(--z-surface);
}

.ptop-table-inner {
  min-width: 900px;
  max-width: 1400px;
  margin: 0 auto;
}

.ptop-period-row {
  display: grid;
  grid-template-columns: 86px repeat(18, 1fr);
  gap: 3px;
  margin-bottom: 3px;
}

.ptop-period-label {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  justify-content: center;
  padding-right: 8px;
}

.ptop-period-name {
  font-size: 8.5px;
  font-weight: 700;
  letter-spacing: 0.4px;
  text-transform: uppercase;
  color: var(--z-muted);
  text-align: right;
  line-height: 1.3;
}

/* ============================================================
   ELEMENT CARDS — Light mode
   ============================================================ */
.ptop-el {
  position: relative;
  aspect-ratio: 1 / 1.1;
  border-radius: 5px;
  border: 1.5px solid transparent;
  padding: 4px 5px 5px;
  cursor: pointer;
  transition: transform 0.18s ease, box-shadow 0.18s ease, opacity 0.2s ease;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  overflow: hidden;
  min-width: 0;
  background: #ffffff;
}

.ptop-el:hover {
  transform: translateY(-3px) scale(1.06);
  z-index: 10;
  box-shadow: 0 8px 24px rgba(0,30,80,0.14);
}

.ptop-el-num {
  font-size: 8px;
  font-weight: 600;
  line-height: 1;
  color: var(--z-muted);
  opacity: 0.7;
}

.ptop-el-sym {
  font-size: clamp(12px, 1.5vw, 19px);
  font-weight: 800;
  line-height: 1;
  text-align: center;
  letter-spacing: -0.3px;
}

.ptop-el-name {
  font-size: clamp(5.5px, 0.65vw, 8.5px);
  font-weight: 600;
  text-align: center;
  line-height: 1.2;
  color: var(--z-text);
  opacity: 0.8;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

/* s-block — Teal: Foundation & Entry */
.ptop-el.s-block {
  background: rgba(0,199,177,0.08);
  border-color: rgba(0,199,177,0.35);
}
.ptop-el.s-block .ptop-el-sym { color: #007a6b; }
.ptop-el.s-block:hover { border-color: var(--z-teal); box-shadow: 0 8px 24px rgba(0,199,177,0.25); }

/* d-block — Sky: Core Execution */
.ptop-el.d-block {
  background: rgba(0,149,200,0.08);
  border-color: rgba(0,149,200,0.3);
}
.ptop-el.d-block .ptop-el-sym { color: #005f8a; }
.ptop-el.d-block:hover { border-color: var(--z-sky); box-shadow: 0 8px 24px rgba(0,149,200,0.25); }

/* p-block — Deep Blue: Intelligence & Outcomes */
.ptop-el.p-block {
  background: rgba(0,61,165,0.07);
  border-color: rgba(0,61,165,0.28);
}
.ptop-el.p-block .ptop-el-sym { color: var(--z-deep); }
.ptop-el.p-block:hover { border-color: var(--z-deep); box-shadow: 0 8px 24px rgba(0,61,165,0.2); }

/* f-value — Amber: Value Levers */
.ptop-el.f-value {
  background: rgba(255,191,63,0.1);
  border-color: rgba(255,191,63,0.4);
}
.ptop-el.f-value .ptop-el-sym { color: #a06800; }
.ptop-el.f-value:hover { border-color: var(--z-amber); box-shadow: 0 8px 24px rgba(255,191,63,0.28); }

/* f-ai — Purple: Agentic AI */
.ptop-el.f-ai {
  background: rgba(98,68,187,0.08);
  border-color: rgba(98,68,187,0.3);
}
.ptop-el.f-ai .ptop-el-sym { color: var(--z-purple); }
.ptop-el.f-ai:hover { border-color: var(--z-purple); box-shadow: 0 8px 24px rgba(98,68,187,0.22); }

/* Empty / dimmed */
.ptop-el.empty {
  background: transparent;
  border-color: transparent;
  cursor: default;
  pointer-events: none;
}
.ptop-el.dimmed { opacity: 0.1; pointer-events: none; }

/* ============================================================
   F-BLOCK SECTION (Lanthanides + Actinides)
   ============================================================ */
.ptop-fblock-section {
  background: var(--z-surface);
  padding: 0 14px 28px;
}

.ptop-fblock-inner {
  min-width: 900px;
  max-width: 1400px;
  margin: 0 auto;
}

.ptop-fblock-label {
  display: grid;
  grid-template-columns: 86px 1fr;
  gap: 3px;
  align-items: center;
  margin-bottom: 2px;
}

.ptop-fblock-label-text {
  font-size: 8.5px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  text-align: right;
  padding-right: 8px;
  line-height: 1.4;
}
.ptop-fblock-label-text.value-color { color: #a06800; }
.ptop-fblock-label-text.ai-color    { color: var(--z-purple); }

.ptop-fblock-row {
  display: grid;
  grid-template-columns: 86px repeat(18, 1fr);
  gap: 3px;
  margin-bottom: 3px;
}

/* ============================================================
   FOOTER
   ============================================================ */
.ptop-footer {
  position: relative;
  z-index: 1;
  text-align: center;
  padding: 18px 24px 28px;
  font-size: 12px;
  font-weight: 500;
  color: var(--z-muted);
  border-top: 1px solid var(--z-border);
  background: #ffffff;
}
.ptop-footer a { color: var(--z-deep); text-decoration: none; font-weight: 600; }
.ptop-footer a:hover { color: var(--z-teal); }

/* ============================================================
   TOOLTIP
   ============================================================ */
.ptop-tooltip {
  position: fixed;
  background: var(--z-navy);
  border: 1px solid rgba(0,199,177,0.2);
  border-radius: 8px;
  padding: 10px 14px;
  font-size: 12px;
  max-width: 220px;
  pointer-events: none;
  z-index: 999;
  opacity: 0;
  transition: opacity 0.12s ease;
  box-shadow: 0 8px 24px rgba(0,0,0,0.2);
}
.ptop-tooltip.visible { opacity: 1; }
.ptop-tooltip-name {
  font-size: 13px;
  font-weight: 700;
  color: #ffffff;
  margin-bottom: 5px;
}
.ptop-tooltip-desc {
  font-size: 11px;
  font-weight: 400;
  color: rgba(255,255,255,0.65);
  line-height: 1.5;
}

/* ============================================================
   MODAL
   ============================================================ */
.ptop-modal-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0,20,60,0.55);
  backdrop-filter: blur(6px);
  z-index: 1000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.22s ease;
}
.ptop-modal-overlay.visible {
  opacity: 1;
  pointer-events: all;
}

.ptop-modal {
  background: #ffffff;
  border: 1px solid var(--z-border);
  border-radius: 14px;
  padding: 36px;
  max-width: 480px;
  width: 100%;
  position: relative;
  transform: translateY(18px) scale(0.97);
  transition: transform 0.22s ease;
  box-shadow: 0 32px 80px rgba(0,20,80,0.2);
}
.ptop-modal-overlay.visible .ptop-modal {
  transform: translateY(0) scale(1);
}
.ptop-modal::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  border-radius: 14px 14px 0 0;
  background: linear-gradient(90deg, var(--z-teal) 0%, var(--z-sky) 50%, var(--z-deep) 100%);
}

.ptop-modal-close {
  position: absolute;
  top: 16px; right: 16px;
  background: var(--z-surface);
  border: 1px solid var(--z-border);
  border-radius: 50%;
  width: 32px; height: 32px;
  cursor: pointer;
  color: var(--z-muted);
  font-size: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.15s, color 0.15s;
  font-family: monospace;
  line-height: 1;
}
.ptop-modal-close:hover { background: var(--z-border); color: var(--z-text); }

.ptop-modal-num {
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  color: var(--z-muted);
  margin-bottom: 8px;
}

.ptop-modal-sym {
  font-size: 60px;
  font-weight: 800;
  line-height: 1;
  margin-bottom: 6px;
}

.ptop-modal-name {
  font-size: 22px;
  font-weight: 700;
  color: var(--z-text);
  margin-bottom: 8px;
}

.ptop-modal-meta { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }

.ptop-modal-tag {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 0.8px;
  text-transform: uppercase;
  padding: 4px 10px;
  border-radius: 4px;
  border: 1.5px solid;
}

.ptop-modal-divider { height: 1px; background: var(--z-border); margin-bottom: 18px; }

.ptop-modal-desc-label {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  color: var(--z-muted);
  margin-bottom: 10px;
}

.ptop-modal-desc {
  font-size: 14px;
  font-weight: 400;
  line-height: 1.7;
  color: var(--z-muted);
}

.ptop-modal-stage-badge {
  margin-top: 18px;
  padding: 10px 14px;
  background: var(--z-surface);
  border-radius: 6px;
  border: 1px solid var(--z-border);
  font-size: 13px;
  color: var(--z-muted);
}
.ptop-modal-stage-badge span { color: var(--z-text); font-weight: 700; }

.ptop-modal-link {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  margin-top: 16px;
  padding: 11px 20px;
  border-radius: 6px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 1px;
  text-transform: uppercase;
  text-decoration: none;
  border: 1.5px solid;
  transition: opacity 0.18s, box-shadow 0.18s;
  width: 100%;
  justify-content: center;
}
.ptop-modal-link:hover { opacity: 0.85; box-shadow: 0 4px 16px rgba(0,0,0,0.12); }
.ptop-modal-link svg { width: 13px; height: 13px; flex-shrink: 0; }

@media (max-width: 768px) {
  .ptop-header h1 { font-size: 24px; }
  .ptop-modal { padding: 24px; }
  .ptop-modal-sym { font-size: 44px; }
  .ptop-modal-name { font-size: 18px; }
}
/* ============================================================
   CTA TRIGGER BAR
   ============================================================ */
.ptop-cta-bar {
  position: relative;
  background: var(--z-navy);
  border-top: 3px solid transparent;
  border-image: linear-gradient(90deg, var(--z-teal), var(--z-sky), var(--z-deep)) 1;
  padding: 60px 60px;
}

.ptop-cta-bar-inner {
  max-width: 1100px;
  margin: 0 auto;
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 24px;
  flex-wrap: wrap;
}

.ptop-cta-bar-eyebrow {
  font-size: 13px;
  font-weight: 500;
  letter-spacing: 1px;
  text-transform: uppercase;
  color: var(--z-teal);
  margin-bottom: 4px;
}

.ptop-cta-bar-heading {
  font-size: 22px;
  font-weight: 600;
  color: #ffffff;
  line-height: 1.3;
}

.ptop-cta-bar-btn {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: #00c7b100;
    color: #ffffff;
    border: solid 2px #fff;
  border-radius: 30px;
  font-family: var(--z-font);
  font-size: 15px;
  font-weight: 700;
  letter-spacing: 0.6px;
  padding: 18px 28px;
  cursor: pointer;
  white-space: nowrap;
  transition: opacity 0.18s ease, box-shadow 0.18s ease, transform 0.18s ease;
  flex-shrink: 0;
}

.ptop-cta-bar-btn svg {
  width: 16px;
  height: 16px;
  flex-shrink: 0;
}

.ptop-cta-bar-btn:hover {
     color: #ffffff;
    background-color: #0035af;
    border-color: #fff;
}

/* ============================================================
   CTA MODAL OVERLAY
   ============================================================ */
.ptop-cta-overlay {
  position: fixed;
  inset: 0;
  background: rgba(0, 15, 50, 0.72);
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  z-index: 2000;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 20px;
  opacity: 0;
  pointer-events: none;
  transition: opacity 0.25s ease;
}

.ptop-cta-overlay.visible {
  opacity: 1;
  pointer-events: all;
}

.ptop-cta-modal {
  background:#073d90;
  border: 1px solid rgba(255,255,255,0.1);
  border-radius: 16px;
  width: 100%;
  max-width: 750px;
  max-height: 90vh;
  overflow-y: auto;
  position: relative;
  transform: translateY(24px) scale(0.97);
  transition: transform 0.25s ease;
  box-shadow: 0 40px 100px rgba(0,10,40,0.55);
}

/* Top gradient stripe */
.ptop-cta-modal::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 4px;
  border-radius: 16px 16px 0 0;
  background: linear-gradient(90deg, var(--z-teal) 0%, var(--z-sky) 50%, var(--z-deep) 100%);
}

.ptop-cta-overlay.visible .ptop-cta-modal {
  transform: translateY(0) scale(1);
}

.ptop-cta-modal-close {
  position: absolute;
  top: 10px;
  right: 20px;
  width: 20px;
  height: 45px;
  border-radius: 50%;
  background: rgba(255,255,255,0.08);
  border: 1px solid rgba(255,255,255,0.12);
  color: rgba(255,255,255,0.6);
  font-size: 20px;
  font-family: monospace;
  line-height: 1;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: background 0.15s, color 0.15s;
  z-index: 2;
}

.ptop-cta-modal-close:hover {
  background: rgba(255,255,255,0.15);
  color: #ffffff;
}

/* ---- Two-column body ---- */
.ptop-cta-modal-body {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 0;
  min-height: 420px;
}

/* ---- Left panel ---- */
.ptop-cta-modal-left {
  padding: 52px 40px 48px;
  border-right: 1px solid rgba(255,255,255,0.08);
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  overflow: hidden;
}

/* Subtle grid on left panel */
.ptop-cta-modal-left::after {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,199,177,0.04) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,199,177,0.04) 1px, transparent 1px);
  background-size: 36px 36px;
  pointer-events: none;
}

.ptop-cta-eyebrow {
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  color: var(--z-teal);
  margin-bottom: 14px;
  position: relative;
  z-index: 1;
}

.ptop-cta-heading {
  font-size: clamp(22px, 2.4vw, 32px);
  font-weight: 800;
  line-height: 1.12;
  color: #ffffff;
  margin-bottom: 16px;
  letter-spacing: -0.4px;
  position: relative;
  z-index: 1;
}

.ptop-cta-heading span {
  color: var(--z-teal);
}

.ptop-cta-sub {
  font-size: 15px;
  font-weight: 400;
  line-height: 1.75;
  color: rgba(255,255,255,0.5);
  padding-bottom: 18px;
  position: relative;
  z-index: 1;
}

.ptop-cta-bullets {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 11px;
  position: relative;
  z-index: 1;
}

.ptop-cta-bullets li {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 13px;
  font-weight: 500;
  color: rgba(255,255,255,0.7);
  line-height: 1.4;
}

.ptop-cta-bullets li svg {
  width: 15px;
  height: 15px;
  flex-shrink: 0;
  color: var(--z-teal);
}

/* ---- Right panel — form ---- */
.ptop-cta-modal-right {
  padding: 52px 40px 48px;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.ptop-cta-form-wrap .gform_wrapper,
.ptop-cta-form-wrap .gform_wrapper * {
  font-family: var(--z-font) !important;
}

.ptop-cta-form-wrap .gfield_label {
  font-size: 11px !important;
  font-weight: 700 !important;
  letter-spacing: 0.6px !important;
  text-transform: uppercase !important;
  color: rgba(255,255,255,0.55) !important;
  margin-bottom: 6px !important;
}

.ptop-cta-form-wrap .ginput_container input,
.ptop-cta-form-wrap .ginput_container select,
.ptop-cta-form-wrap .ginput_container textarea {
  background: rgba(255,255,255,0.06) !important;
  border: 1.5px solid rgba(255,255,255,0.13) !important;
  border-radius: 6px !important;
  color: #ffffff !important;
  font-size: 14px !important;
  padding: 11px 14px !important;
  width: 100% !important;
  transition: border-color 0.18s ease, background 0.18s ease !important;
}

.ptop-cta-form-wrap .ginput_container input::placeholder,
.ptop-cta-form-wrap .ginput_container textarea::placeholder {
  color: rgba(255,255,255,0.28) !important;
}

.ptop-cta-form-wrap .ginput_container input:focus,
.ptop-cta-form-wrap .ginput_container select:focus,
.ptop-cta-form-wrap .ginput_container textarea:focus {
  outline: none !important;
  border-color: var(--z-teal) !important;
  background: rgba(0,199,177,0.07) !important;
}

.ptop-cta-form-wrap .gform_footer,
.ptop-cta-form-wrap .gform_page_footer {
  margin-top: 8px !important;
  padding-top: 0 !important;
}
ol, ul {
    margin: 0 0 1.5em 0em;
}
.ptop-cta-form-wrap input[type="submit"],
.ptop-cta-form-wrap button[type="submit"] {
     background: #eeeeee00 !important;
    color: #fff !important;
    border: 2px solid #ffffff !important;
    border-radius: 30px !important;
    font-family: var(--z-font) !important;
    font-size: 16px !important;
  font-size: 16px !important;
  font-weight: 700 !important;
  letter-spacing: 1px !important;
  text-transform: uppercase !important;
  padding: 16px 28px !important;
  cursor: pointer !important;
  width: 100% !important;
  transition: opacity 0.18s ease, box-shadow 0.18s ease !important;
}

.ptop-cta-form-wrap input[type="submit"]:hover,
.ptop-cta-form-wrap button[type="submit"]:hover {
  opacity: 0.87 !important;
  box-shadow: 0 6px 20px rgba(0,199,177,0.35) !important;
}

.ptop-cta-form-wrap .gform_validation_errors,
.ptop-cta-form-wrap .validation_message {
  color: #ffbf3f !important;
  font-size: 11px !important;
}

.ptop-cta-form-wrap .gform_confirmation_message {
  color: var(--z-teal) !important;
  font-size: 15px !important;
  font-weight: 600 !important;
  text-align: center !important;
  padding: 24px 0 !important;
  line-height: 1.6 !important;
}

/* ---- Responsive ---- */
@media (max-width: 700px) {
  .ptop-cta-modal-body {
    grid-template-columns: 1fr;
  }
  .ptop-cta-modal-left {
    border-right: none;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    padding: 40px 24px 32px;
  }
  .ptop-cta-modal-right {
    padding: 32px 24px 40px;
  }
  .ptop-cta-bar-inner {
    flex-direction: column;
    align-items: flex-start;
  }
  .ptop-cta-bar-btn {
    width: 100%;
    justify-content: center;
  }
}

</style>
</head>
<body>

<div class="ptop-wrap" id="ptop-root">

  <!-- Header -->
  <header class="ptop-header">
    <div class="ptop-header-eyebrow">Intake-To-Outcomes (I2O)</div>
    <h1>Periodic Table Of Procurement</h1>
    <div class="ptop-header-sub">118 elements. One complete capability map. Powered by Merlin Agentic AI.</div>
    <div class="ptop-header-intro">
      <p>Meet the first complete visual framework for modern procurement. The Periodic Table of Procurement organizes 118 capabilities into a clear, intuitive model that helps teams assess strengths, spot gaps, and see what world-class really looks like across the Intake-to-Outcomes journey.</p>
    </div>
  </header>

  <!-- Legend / Filter bar (no search) -->
  <div class="ptop-controls">
    <button class="ptop-filter-btn active" data-filter="all">All</button>
    <button class="ptop-filter-btn" data-filter="s">
      <span class="ptop-filter-swatch" style="background:#00C7B1;"></span>Foundation & Entry
    </button>
    <button class="ptop-filter-btn" data-filter="d">
      <span class="ptop-filter-swatch" style="background:#0095C8;"></span>Core Execution
    </button>
    <button class="ptop-filter-btn" data-filter="p">
      <span class="ptop-filter-swatch" style="background:#003DA5;"></span>Intelligence & Outcomes
    </button>
    <button class="ptop-filter-btn" data-filter="f-value">
      <span class="ptop-filter-swatch" style="background:#FFBF3F;"></span>Value Levers
    </button>
    <button class="ptop-filter-btn" data-filter="f-ai">
      <span class="ptop-filter-swatch" style="background:#6244BB;"></span>Agentic AI
    </button>
  </div>

  <!-- Table -->
  <div class="ptop-table-outer">
    <div class="ptop-table-inner">
      <div id="ptop-main-grid"></div>
    </div>
  </div>

  <!-- F-block section -->
  <div class="ptop-fblock-section">
    <div class="ptop-fblock-inner">

      <div class="ptop-fblock-label">
        <div class="ptop-fblock-label-text value-color">Value<br>Levers</div>
        <div></div>
      </div>
      <div class="ptop-fblock-row" id="ptop-lanthanide-row"></div>

      <div class="ptop-fblock-label" style="margin-top:4px;">
        <div class="ptop-fblock-label-text ai-color">Agentic AI</div>
        <div></div>
      </div>
      <div class="ptop-fblock-row" id="ptop-actinide-row"></div>

    </div>
  </div>
<!-- CTA Trigger Bar -->
<!--  <div class="ptop-cta-bar">-->
<!--    <div class="ptop-cta-bar-inner">-->
<!--      <div class="ptop-cta-bar-text">-->
<!--        <div class="ptop-cta-bar-eyebrow">Download</div>-->
<!--        <div class="ptop-cta-bar-heading">Get the Periodic Table of Procurement</div>-->
<!--      </div>-->
<!--      <button class="ptop-cta-bar-btn" id="ptop-cta-trigger">-->
<!--        Download Your Copy-->
        
<!--      </button>-->
<!--    </div>-->
<!--  </div>-->

  <!-- CTA Modal -->
  <!--<div class="ptop-cta-overlay" id="ptop-cta-overlay" role="dialog" aria-modal="true" aria-label="Download the Periodic Table of Procurement">-->
  <!--  <div class="ptop-cta-modal" id="ptop-cta-modal">-->
  <!--    <button class="ptop-cta-modal-close" id="ptop-cta-modal-close" aria-label="Close">&times;</button>-->
  <!--    <div class="ptop-cta-modal-body">-->
  <!--      <div class="ptop-cta-modal-left">-->
  <!--        <div class="ptop-cta-eyebrow"> Download</div>-->
  <!--        <h2 class="ptop-cta-heading">Get the <br><span>Periodic Table</span><br>of Procurement</h2>-->
  <!--        <p class="ptop-cta-sub">118 procurement capabilities. One complete visual framework.</p>-->
  <!--        <ul class="ptop-cta-bullets">-->
  <!--          <li>-->
  <!--            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>-->
  <!--            Full capability map across all 5 stages-->
  <!--          </li>-->
  <!--          <li>-->
  <!--            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>-->
  <!--            Agentic AI &amp; Value Levers highlighted-->
  <!--          </li>-->
  <!--          <li>-->
  <!--            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>-->
  <!--            Instant delivery — no waiting-->
  <!--          </li>-->
  <!--        </ul>-->
  <!--      </div>-->
  <!--      <div class="ptop-cta-modal-right">-->
  <!--        <div class="ptop-cta-form-wrap">-->
  <!--          <?php-->
  <!--            if ( function_exists( 'gravity_form_enqueue_scripts' ) ) {-->
  <!--              gravity_form_enqueue_scripts( 365, true );-->
  <!--            }-->
  <!--            if ( function_exists( 'gravity_form' ) ) {-->
  <!--              gravity_form( 365, false, false, false, null, true, 1 );-->
  <!--            }-->
  <!--          ?>-->
  <!--        </div>-->
  <!--      </div>-->
  <!--    </div>-->
  <!--  </div>-->
  <!--</div>-->

  <!-- Footer -->
  <!--<div class="ptop-footer">-->
  <!--  &copy; 2026 Zycus Inc. &nbsp;|&nbsp; <a href="https://www.zycus.com" target="_blank" rel="noopener">zycus.com</a> &nbsp;|&nbsp; Intake-to-Outcomes &middot; Powered by Merlin AI-->
  <!--</div>-->

</div>

<!-- Tooltip -->
<div class="ptop-tooltip" id="ptop-tooltip">
  <div class="ptop-tooltip-name" id="ptop-tooltip-name"></div>
  <div class="ptop-tooltip-desc" id="ptop-tooltip-desc"></div>
</div>

<!-- Modal -->
<div class="ptop-modal-overlay" id="ptop-modal-overlay">
  <div class="ptop-modal" id="ptop-modal">
    <button class="ptop-modal-close" id="ptop-modal-close">&times;</button>
    <div class="ptop-modal-num" id="ptop-modal-num"></div>
    <div class="ptop-modal-sym" id="ptop-modal-sym"></div>
    <div class="ptop-modal-name" id="ptop-modal-name"></div>
    <div class="ptop-modal-meta" id="ptop-modal-meta"></div>
    <div class="ptop-modal-divider"></div>
    <div class="ptop-modal-desc-label">What it does</div>
    <div class="ptop-modal-desc" id="ptop-modal-desc"></div>
    <div class="ptop-modal-stage-badge" id="ptop-modal-stage"></div>
    <div id="ptop-modal-link-wrap"></div>
  </div>
</div>

<script>
const ELEMENTS = [
  // Period 1 — Intake & Demand
  {n:1, sym:'In', name:'Intake Portal', period:1, stage:'Intake & Demand', block:'s', type:'Front Door', desc:'Single entry point for all procurement requests across the enterprise.', url:'https://www.zycus.com/glossary/what-is-intake-management'},
  {n:2, sym:'Dm', name:'Demand Capture', period:1, stage:'Intake & Demand', block:'s', type:'Front Door', desc:'Capture and structure demand from business users before it enters the procurement flow.', url:'https://www.zycus.com/glossary/demand-management'},
  {n:3, sym:'Pl', name:'Policy Engine', period:1, stage:'Intake & Demand', block:'p', type:'Intelligence', desc:'Automated policy enforcement and guidance at the moment of request.', url:'https://www.zycus.com/glossary/what-is-procurement-policy'},
  {n:4, sym:'Ct', name:'Category Taxonomy', period:1, stage:'Intake & Demand', block:'p', type:'Intelligence', desc:'Hierarchical category classification system for consistent spend visibility.', url:'https://www.zycus.com/glossary/what-is-category-management'},
  {n:5, sym:'Bg', name:'Budget Validation', period:1, stage:'Intake & Demand', block:'p', type:'Intelligence', desc:'Real-time budget check against available funds before any commitment is made.', url:'https://www.zycus.com/glossary/what-is-budget-management'},
  {n:6, sym:'Rf', name:'Smart Forms', period:1, stage:'Intake & Demand', block:'p', type:'Intelligence', desc:'Dynamic, context-aware request forms that adapt to spend category and business unit.', url:'https://www.zycus.com/blog/intake-management/smart-forms-in-procurement'},
  {n:7, sym:'Tr', name:'Triage & Routing', period:1, stage:'Intake & Demand', block:'p', type:'Intelligence', desc:'Intelligent routing to the right sourcing channel: catalog, PO, spot-buy, or full RFx.', url:'https://www.zycus.com/blog/intake-management/what-is-intake-process-comprehensive-guide'},
  {n:8, sym:'Au', name:'Authorization', period:1, stage:'Intake & Demand', block:'p', type:'Intelligence', desc:'Multi-level approval and authorization engine with delegation and escalation rules.', url:'https://www.zycus.com/glossary/wha-is-apporval'},

  // Period 2 — Strategic Sourcing
  {n:9, sym:'Sd', name:'Supplier Discovery', period:2, stage:'Strategic Sourcing', block:'s', type:'Foundation', desc:'AI-powered supplier identification and matching across global supplier databases.', url:'https://www.zycus.com/glossary/what-is-supplier-database'},
  {n:10, sym:'Mi', name:'Market Intelligence', period:2, stage:'Strategic Sourcing', block:'s', type:'Foundation', desc:'Market data, pricing trends, and benchmarks to inform sourcing strategy.', url:'https://www.zycus.com/glossary/what-is-ai-in-market-research'},
  {n:11, sym:'Sg', name:'Segmentation', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Category and supplier segmentation framework to prioritize sourcing effort.', url:'https://www.zycus.com/glossary/what-is-category-management-strategy'},
  {n:12, sym:'Qu', name:'Qualification', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Supplier pre-qualification and vetting against defined criteria.', url:'https://www.zycus.com/glossary/what-is-pre-qualification-questionnaire-pqq'},
  {n:13, sym:'Ri', name:'RFI Management', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Request for Information management to gather market capability data.', url:'https://www.zycus.com/glossary/request-for-information-rfi'},
  {n:14, sym:'Rp', name:'RFP Management', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Request for Proposal creation, distribution, and response management.', url:'https://www.zycus.com/glossary/request-for-proposal-rfp'},
  {n:15, sym:'Rq', name:'RFQ Management', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Request for Quotation and pricing collection from qualified suppliers.', url:'https://www.zycus.com/glossary/request-for-quotation-rfq'},
  {n:16, sym:'Ea', name:'eAuctions', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Online reverse and forward auction engine for competitive price discovery.', url:'https://www.zycus.com/glossary/what-is-reverse-auction'},
  {n:17, sym:'Bi', name:'Bid Analysis', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Multi-dimensional bid comparison and analysis across price, quality, and risk.', url:'https://www.zycus.com/glossary/what-is-bid-analysis'},
  {n:18, sym:'Ev', name:'Weighted Evaluation', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Weighted scoring and evaluation framework for consistent supplier selection.', url:'https://www.zycus.com/glossary/what-is-evaluation-criteria'},
  {n:19, sym:'Ng', name:'Negotiation Workbench', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Structured negotiation workspace with scenario modeling and outcome tracking.', url:'https://www.zycus.com/glossary/negotiation'},
  {n:20, sym:'Aw', name:'Award & Notification', period:2, stage:'Strategic Sourcing', block:'d', type:'Execution', desc:'Award decision management and automated supplier notification workflow.', url:'https://www.zycus.com/glossary/what-is-supplier-selection'},
  {n:21, sym:'Sm', name:'Scenario Modeling', period:2, stage:'Strategic Sourcing', block:'p', type:'Intelligence', desc:'What-if analysis and scenario comparison to stress-test sourcing decisions.', url:'https://www.zycus.com/blog/generative-ai/scenario-planning-and-simulation-in-procurement'},
  {n:22, sym:'Bn', name:'Price Benchmarking', period:2, stage:'Strategic Sourcing', block:'p', type:'Intelligence', desc:'Price benchmarking against external market data and historical baselines.', url:'https://www.zycus.com/glossary/what-is-procurement-benchmarking'},
  {n:23, sym:'Sp', name:'Spend Classification', period:2, stage:'Strategic Sourcing', block:'p', type:'Intelligence', desc:'AI-powered spend categorization for accurate category-level visibility.', url:'https://www.zycus.com/glossary/what-is-spend-analysis'},
  {n:24, sym:'Sk', name:'Stakeholder Collab.', period:2, stage:'Strategic Sourcing', block:'p', type:'Intelligence', desc:'Cross-functional collaboration workspace for sourcing decisions.', url:'https://www.zycus.com/glossary/what-is-stakeholder-management'},
  {n:25, sym:'Sa', name:'Sourcing Analytics', period:2, stage:'Strategic Sourcing', block:'p', type:'Intelligence', desc:'Sourcing performance dashboards: cycle time, savings rate, supplier diversity.', url:'https://www.zycus.com/glossary/what-is-sourcing-automation'},
  {n:26, sym:'To', name:'TCO Optimization', period:2, stage:'Strategic Sourcing', block:'p', type:'Intelligence', desc:'Total cost of ownership modeling across the full supply lifecycle.', url:'https://www.zycus.com/glossary/what-is-total-cost-of-ownership'},

  // Period 3 — Contract Lifecycle
  {n:27, sym:'Tp', name:'Contract Templates', period:3, stage:'Contract Lifecycle', block:'s', type:'Foundation', desc:'Pre-approved contract template library for fast, compliant contract creation.', url:'https://www.zycus.com/glossary/what-is-contract-templates'},
  {n:28, sym:'Cl', name:'Clause Library', period:3, stage:'Contract Lifecycle', block:'s', type:'Foundation', desc:'Standardized, pre-approved clause repository for consistent legal coverage.', url:'https://www.zycus.com/glossary/what-is-contract-clause'},
  {n:29, sym:'Ca', name:'Contract Authoring', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'AI-assisted contract drafting with clause recommendations and risk flagging.', url:'https://www.zycus.com/glossary/what-is-contract-authoring'},
  {n:30, sym:'Rd', name:'Redlining & Markup', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Collaborative redlining and version control across negotiating parties.', url:'https://www.zycus.com/glossary/what-is-contract-review'},
  {n:31, sym:'Cn', name:'Contract Negotiation', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Structured contract negotiation workflow with position tracking.', url:'https://www.zycus.com/glossary/what-is-contract-negotiation-automation'},
  {n:32, sym:'Ap', name:'Approval Workflows', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Multi-level contract approval routing with SLA-based escalation.', url:'https://www.zycus.com/glossary/what-is-approval-chain'},
  {n:33, sym:'Es', name:'eSignature', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Electronic signature integration for fast, legally binding contract execution.', url:'https://www.zycus.com/glossary/what-is-esignature'},
  {n:34, sym:'Cx', name:'Contract Execution', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Final contract execution, storage, and activation in the CLM repository.', url:'https://www.zycus.com/glossary/what-is-contract'},
  {n:35, sym:'Ob', name:'Obligation Tracking', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Automated obligation monitoring, alerts, and compliance tracking post-signature.', url:'https://www.zycus.com/glossary/what-is-compliance-tracking'},
  {n:36, sym:'Ml', name:'Milestone Management', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Contract milestone tracking, reminders, and delivery confirmation.', url:'https://www.zycus.com/glossary/what-is-contract-performance-management'},
  {n:37, sym:'Sl', name:'SLA Management', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Service level agreement monitoring with performance dashboards.', url:'https://www.zycus.com/glossary/what-is-service-level-agreement'},
  {n:38, sym:'Am', name:'Amendments & Changes', period:3, stage:'Contract Lifecycle', block:'d', type:'Execution', desc:'Contract amendment and change order management with full audit trail.', url:'https://www.zycus.com/glossary/what-is-change-order'},
  {n:39, sym:'Rn', name:'Renewal Management', period:3, stage:'Contract Lifecycle', block:'p', type:'Intelligence', desc:'Proactive renewal alerts, auto-renewal controls, and renegotiation workflows.', url:'https://www.zycus.com/blog/contract-management/contract-lifecycle-management-trends-clm-strategy-for-future'},
  {n:40, sym:'Cc', name:'Compliance Monitoring', period:3, stage:'Contract Lifecycle', block:'p', type:'Intelligence', desc:'Continuous contract compliance checks against policy and regulatory requirements.', url:'https://www.zycus.com/glossary/what-is-contract-compliance'},
  {n:41, sym:'Ra', name:'Contract Risk Alerts', period:3, stage:'Contract Lifecycle', block:'p', type:'Intelligence', desc:'AI-driven contract risk identification across the active portfolio.', url:'https://www.zycus.com/glossary/what-is-contract-risk'},
  {n:42, sym:'Cv', name:'Contract Visibility', period:3, stage:'Contract Lifecycle', block:'p', type:'Intelligence', desc:'Enterprise-wide contract portfolio view with status, value, and expiry tracking.', url:'https://www.zycus.com/glossary/what-is-contract-repository'},
  {n:43, sym:'Ce', name:'Contract Analytics', period:3, stage:'Contract Lifecycle', block:'p', type:'Intelligence', desc:'Contract performance analytics: cycle time, compliance rate, value leakage.', url:'https://www.zycus.com/glossary/what-is-contract-analytics'},
  {n:44, sym:'Ci', name:'Contract Intelligence', period:3, stage:'Contract Lifecycle', block:'p', type:'Intelligence', desc:'AI-extracted insights from the full contract corpus — obligations, risks, terms.', url:'https://www.zycus.com/blog/contract-management/contract-analytics-revolutionizing-contract-management'},

  // Period 4 — Procure-to-Pay
  {n:45, sym:'Rq', name:'Requisition', period:4, stage:'Procure-to-Pay', block:'s', type:'Foundation', desc:'Purchase requisition creation with business justification and budget linkage.', url:'https://www.zycus.com/glossary/purchase-requisition'},
  {n:46, sym:'Cg', name:'Catalog Management', period:4, stage:'Procure-to-Pay', block:'s', type:'Foundation', desc:'Punchout and hosted catalog management for guided, compliant purchasing.', url:'https://www.zycus.com/glossary/what-is-catalog-management'},
  {n:47, sym:'Pr', name:'Procurement Rules', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Business rules engine: spend thresholds, preferred suppliers, PO requirements.', url:'https://www.zycus.com/glossary/what-is-procurement-policy'},
  {n:48, sym:'Po', name:'Purchase Order', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'PO creation, dispatch, acknowledgment, and lifecycle tracking.', url:'https://www.zycus.com/glossary/purchase-order'},
  {n:49, sym:'Pc', name:'PO Compliance', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'PO compliance monitoring and maverick spend detection in real time.', url:'https://www.zycus.com/glossary/what-is-compliance-in-procurement'},
  {n:50, sym:'Gr', name:'Goods Receipt', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Goods and services receipt confirmation linked to PO and invoice matching.', url:'https://www.zycus.com/glossary/what-is-goods-received-note'},
  {n:51, sym:'Ic', name:'Invoice Capture', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'AI-powered invoice data extraction from PDF, EDI, email, and supplier portal.', url:'https://www.zycus.com/glossary/what-is-invoice-data-extraction'},
  {n:52, sym:'Im', name:'Invoice Matching', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Automated 2-way and 3-way invoice matching against PO and goods receipt.', url:'https://www.zycus.com/glossary/what-is-3-way-match'},
  {n:53, sym:'Ex', name:'Exception Handling', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Automated exception routing, resolution workflow, and escalation management.', url:'https://www.zycus.com/glossary/what-is-dispute-resolution'},
  {n:54, sym:'Py', name:'Payment Processing', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Payment scheduling, execution, and confirmation with ERP integration.', url:'https://www.zycus.com/glossary/what-is-procure-to-pay-p2p-software'},
  {n:55, sym:'Ds', name:'Dispute Resolution', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Invoice dispute management workflow with supplier communication tracking.', url:'https://www.zycus.com/glossary/what-is-dispute-resolution'},
  {n:56, sym:'Rc', name:'Reconciliation', period:4, stage:'Procure-to-Pay', block:'d', type:'Execution', desc:'Financial reconciliation and period-close support for AP and procurement.', url:'https://www.zycus.com/glossary/what-is-invoice-billing-reconciliation'},
  {n:57, sym:'Tx', name:'Tax Compliance', period:4, stage:'Procure-to-Pay', block:'p', type:'Intelligence', desc:'Tax calculation and compliance engine across jurisdictions and tax codes.', url:'https://www.zycus.com/blog/e-invoicing/tax-compliance-the-last-mile-of-e-invoicing'},
  {n:58, sym:'Dd', name:'Dynamic Discounting', period:4, stage:'Procure-to-Pay', block:'p', type:'Intelligence', desc:'Early payment discount optimization for working capital and supplier health.', url:'https://www.zycus.com/glossary/what-is-dynamic-discounting'},
  {n:59, sym:'Ig', name:'Integration Hub', period:4, stage:'Procure-to-Pay', block:'p', type:'Intelligence', desc:'ERP and enterprise system integration layer for seamless data exchange.', url:'https://www.zycus.com/glossary/what-is-erp-integration'},
  {n:60, sym:'Dq', name:'Data Quality Engine', period:4, stage:'Procure-to-Pay', block:'p', type:'Intelligence', desc:'Master data cleansing, deduplication, and enrichment across P2P.', url:'https://www.zycus.com/glossary/what-is-procurement-master-data-management'},
  {n:61, sym:'Pw', name:'P2P Workflows', period:4, stage:'Procure-to-Pay', block:'p', type:'Intelligence', desc:'Configurable P2P workflow orchestration across business units and geographies.', url:'https://www.zycus.com/glossary/what-is-workflow-automation'},
  {n:62, sym:'Pa', name:'P2P Analytics', period:4, stage:'Procure-to-Pay', block:'p', type:'Intelligence', desc:'P2P performance dashboards: touchless rate, cycle time, DPO, and exception rate.', url:'https://www.zycus.com/blog/procure-to-pay/procure-to-pay-analytics-definition-importance-examples'},

  // Period 5 — Supplier Management
  {n:63, sym:'On', name:'Supplier Onboarding', period:5, stage:'Supplier Management', block:'s', type:'Foundation', desc:'Guided supplier registration, onboarding, and data validation workflow.', url:'https://www.zycus.com/glossary/what-is-supplier-onboarding'},
  {n:64, sym:'Sp', name:'Supplier Portal', period:5, stage:'Supplier Management', block:'s', type:'Foundation', desc:'Self-service supplier collaboration portal for documents, orders, and invoices.', url:'https://www.zycus.com/glossary/supplier-portal'},
  {n:80, sym:'Pf', name:'Performance Mgmt', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Supplier performance evaluation framework with KPIs and review cycles.', url:'https://www.zycus.com/glossary/supplier-performance-management'},
  {n:81, sym:'Sc', name:'Supplier Scorecards', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Balanced scorecard for supplier assessment across quality, delivery, cost, risk.', url:'https://www.zycus.com/glossary/what-is-supplier-performance-scorecard'},
  {n:82, sym:'Rk', name:'Risk Intelligence', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Real-time supplier risk monitoring: financial, geopolitical, ESG, and cyber.', url:'https://www.zycus.com/glossary/what-is-supplier-risk-assessment'},
  {n:83, sym:'Dg', name:'Due Diligence', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Comprehensive supplier due diligence for onboarding and periodic review.', url:'https://www.zycus.com/blog/supplier-management/elevate-your-supplier-due-diligence'},
  {n:84, sym:'Dv', name:'Diversity & Inclusion', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Supplier diversity tracking, certification, and program management.', url:'https://www.zycus.com/glossary/what-is-procurement-supplier-diversity'},
  {n:85, sym:'Sn', name:'Sustainability', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'ESG and sustainability scoring, reporting, and supplier engagement programs.', url:'https://www.zycus.com/glossary/what-is-esg-in-procurement'},
  {n:86, sym:'Sr', name:'Supplier Records', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Master supplier data management: contacts, certifications, and history.', url:'https://www.zycus.com/glossary/what-is-supplier-master-data-model'},
  {n:87, sym:'Cf', name:'Certification Mgmt', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Supplier certification tracking with expiry alerts and renewal workflows.', url:'https://www.zycus.com/blog/supplier-management/supplier-vetting-101-best-practices-for-identifying-top-performers'},
  {n:88, sym:'Rm', name:'Relationship Mgmt', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Strategic supplier relationship programs for top-tier and critical suppliers.', url:'https://www.zycus.com/glossary/supplier-relationship-management'},
  {n:89, sym:'Cm', name:'Continuous Monitoring', period:5, stage:'Supplier Management', block:'d', type:'Execution', desc:'Ongoing supplier health monitoring with automated signal alerts.', url:'https://www.zycus.com/blog/supplier-management/ai-supplier-risk-prediction'},
  {n:90, sym:'Nt', name:'Network Intelligence', period:5, stage:'Supplier Management', block:'p', type:'Intelligence', desc:'Cross-network supplier insights drawn from the broader Zycus supplier ecosystem.', url:'https://www.zycus.com/glossary/what-is-supplier-network'},
  {n:91, sym:'Sv', name:'Supplier Value Index', period:5, stage:'Supplier Management', block:'p', type:'Intelligence', desc:'Composite supplier value scoring across performance, risk, and relationship.', url:'https://www.zycus.com/blog/supplier-management/supplier-value-management-platform'},
  {n:92, sym:'Ss', name:'Supplier Signals', period:5, stage:'Supplier Management', block:'p', type:'Intelligence', desc:'Early warning signal detection for supply disruption and financial distress.', url:'https://www.zycus.com/glossary/what-is-supplier-intelligence'},
  {n:93, sym:'Sg', name:'Segmentation Mgmt', period:5, stage:'Supplier Management', block:'p', type:'Intelligence', desc:'Dynamic supplier tier management based on spend, risk, and strategic value.', url:'https://www.zycus.com/glossary/what-is-supplier-rationalization'},
  {n:94, sym:'Sd', name:'Supplier Development', period:5, stage:'Supplier Management', block:'p', type:'Intelligence', desc:'Supplier capability improvement programs and joint development roadmaps.', url:'https://www.zycus.com/glossary/what-is-supplier-development-program'},
  {n:95, sym:'Si', name:'Supplier Intelligence', period:5, stage:'Supplier Management', block:'p', type:'Intelligence', desc:'AI-driven supplier insights platform aggregating internal and external data.', url:'https://www.zycus.com/glossary/what-is-supplier-intelligence'},

  // Period 6 — Governance & Value
  {n:96, sym:'Om', name:'Operating Model', period:6, stage:'Governance & Value', block:'s', type:'Foundation', desc:'Procurement operating model design: structure, roles, and governance framework.', url:'https://www.zycus.com/glossary/what-is-procurement-operating-model'},
  {n:97, sym:'Ml', name:'Maturity Assessment', period:6, stage:'Governance & Value', block:'s', type:'Foundation', desc:'Procurement maturity benchmarking against industry peers and best practice.', url:'https://www.zycus.com/blog/procurement-technology/ai-procurement-maturity-model'},
  {n:98, sym:'Gc', name:'Governance Councils', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Category and cross-functional governance council framework and cadences.', url:'https://www.zycus.com/glossary/what-is-governance-in-procurement'},
  {n:99, sym:'Bm', name:'Benchmarking', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Industry peer benchmarking for process performance and cost efficiency.', url:'https://www.zycus.com/glossary/what-is-procurement-benchmarking'},
  {n:100, sym:'Sh', name:'Stakeholder Mgmt', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Stakeholder engagement, alignment, and relationship management programs.', url:'https://www.zycus.com/glossary/what-is-stakeholder-management'},
  {n:101, sym:'St', name:'S2P Standardization', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Process standardization across all Source-to-Pay stages and business units.', url:'https://www.zycus.com/glossary/what-is-source-to-pay'},
  {n:102, sym:'Ad', name:'Adoption Tracking', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'User adoption measurement and change management for procurement tools.', url:'https://www.zycus.com/blog/procurement-technology/mastering-change-management-in-e-procurement-software-implementation-best-practices'},
  {n:103, sym:'Kb', name:'Knowledge Base', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Institutional knowledge repository for procurement decisions and category data.', url:'https://www.zycus.com/glossary/what-is-procurement-intelligence'},
  {n:104, sym:'Sw', name:'Spend Workflows', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Spend approval and control workflows with policy enforcement.', url:'https://www.zycus.com/glossary/what-is-spend-orchestration'},
  {n:105, sym:'Tc', name:'Total Cost of Own.', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Enterprise-wide total cost of ownership measurement framework.', url:'https://www.zycus.com/glossary/what-is-total-cost-of-ownership'},
  {n:106, sym:'Vr', name:'Value Realization', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Savings and value realization tracking from committed to delivered.', url:'https://www.zycus.com/glossary/financial-savings-management'},
  {n:107, sym:'Rv', name:'ROI Validation', period:6, stage:'Governance & Value', block:'d', type:'Execution', desc:'Procurement ROI measurement and validation for the CPO and CFO.', url:'https://www.zycus.com/blog/procurement-technology/procurement-ebitda-why-cfos-should-care'},
  {n:108, sym:'Cc', name:'Continuous Controls', period:6, stage:'Governance & Value', block:'p', type:'Intelligence', desc:'Automated compliance control monitoring across the full S2P process.', url:'https://www.zycus.com/glossary/what-is-compliance-risk-management'},
  {n:109, sym:'At', name:'Audit Trail', period:6, stage:'Governance & Value', block:'p', type:'Intelligence', desc:'Complete, immutable audit trail and documentation for all procurement actions.', url:'https://www.zycus.com/glossary/what-is-audit-trail'},
  {n:110, sym:'Cp', name:'Compliance Assurance', period:6, stage:'Governance & Value', block:'p', type:'Intelligence', desc:'Compliance posture assessment across policy, regulation, and contract terms.', url:'https://www.zycus.com/glossary/what-is-compliance-management'},
  {n:111, sym:'Rs', name:'Resilience Planning', period:6, stage:'Governance & Value', block:'p', type:'Intelligence', desc:'Supply chain resilience framework: scenario planning and stress testing.', url:'https://www.zycus.com/glossary/what-is-supply-chain-resilience'},
  {n:112, sym:'Ei', name:'Efficiency Index', period:6, stage:'Governance & Value', block:'p', type:'Intelligence', desc:'Procurement efficiency measurement: cost per PO, cycle time, and touchless rate.', url:'https://www.zycus.com/glossary/what-is-procurement-kpis'},
  {n:113, sym:'Oc', name:'Outcome Dashboards', period:6, stage:'Governance & Value', block:'p', type:'Intelligence', desc:'Executive outcome reporting: savings, compliance, risk, and value delivered.', url:'https://www.zycus.com/glossary/what-is-procurement-dashboard'},

  // Period 7 — Autonomous & Zero-Touch
  {n:114, sym:'Ax', name:'Auto. Execution', period:7, stage:'Autonomous & Zero-Touch', block:'s', type:'Foundation', desc:'Fully autonomous procurement execution — from intake signal to PO, no human touch required.', url:'https://www.zycus.com/blog/autonomous-procurement/year-zero-autonomous-procurement-ardent-partners'},
  {n:115, sym:'Zt', name:'Zero-Touch Processing', period:7, stage:'Autonomous & Zero-Touch', block:'s', type:'Foundation', desc:'End-to-end touchless processing for repeatable, low-risk procurement transactions.', url:'https://www.zycus.com/blog/procure-to-pay/touchless-procure-to-pay-guide'},
  {n:116, sym:'Or', name:'Outcome Orchestration', period:7, stage:'Autonomous & Zero-Touch', block:'d', type:'Execution', desc:'AI-orchestrated outcome delivery across the full I2O journey.', url:'https://www.zycus.com/blog/ai-agents/intake-to-outcomes-how-agentic-ai-is-transforming'},
  {n:117, sym:'Sg', name:'Signal Detection', period:7, stage:'Autonomous & Zero-Touch', block:'d', type:'Execution', desc:'Proactive signal detection and autonomous action before issues escalate.', url:'https://www.zycus.com/blog/artificial-intelligence/predictive-procurement-how-ai-anticipates-spend-risk'},
  {n:118, sym:'Ob', name:'Observability', period:7, stage:'Autonomous & Zero-Touch', block:'d', type:'Execution', desc:'Full system observability, transparency, and explainability for AI decisions.', url:'https://www.zycus.com/blog/procurement-technology/responsible-ai-in-procurement-cpo-roadmap'},
];

// Value Levers (Lanthanides)
const LANTHANIDES = [
  {n:65, sym:'Vm', name:'Value Mapping', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Map value levers to category strategies and business outcomes.', url:'https://www.zycus.com/glossary/procurement-value'},
  {n:66, sym:'Cb', name:'Cost Breakdown', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Should-cost modeling and cost decomposition for supplier negotiations.', url:'https://www.zycus.com/glossary/what-is-cost-breakdown-analysis'},
  {n:67, sym:'Sg', name:'Savings Governance', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Savings tracking, classification, and CFO sign-off framework.', url:'https://www.zycus.com/glossary/what-is-savings-tracking'},
  {n:68, sym:'Bp', name:'Budget Protection', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Ensure realized savings flow to the bottom line rather than being reabsorbed.', url:'https://www.zycus.com/glossary/what-is-budget-management'},
  {n:69, sym:'Nv', name:'Negotiation Value', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Track and capture value delivered through structured negotiation.', url:'https://www.zycus.com/glossary/what-is-zopa-negotiation'},
  {n:70, sym:'Tq', name:'Tail-Spend Qty', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Quantify and systematically address unmanaged tail spend.', url:'https://www.zycus.com/glossary/what-is-tail-spend'},
  {n:71, sym:'Vc', name:'Variance Control', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Budget vs. actual variance tracking at category and cost centre level.', url:'https://www.zycus.com/glossary/what-is-spend-forecasting'},
  {n:72, sym:'Im', name:'Impact Measurement', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Measure procurement impact on business outcomes beyond cost savings.', url:'https://www.zycus.com/glossary/what-is-procurement-kpis'},
  {n:73, sym:'Ue', name:'Unit Economics', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Per-unit cost and value analysis to drive category efficiency.', url:'https://www.zycus.com/glossary/what-is-economic-value-added'},
  {n:74, sym:'Oc', name:'Outcome Capture', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Capture non-financial value: risk reduction, speed, quality, and sustainability.', url:'https://www.zycus.com/glossary/what-is-procurement-value-proposition'},
  {n:75, sym:'Ef', name:'Efficiency Gains', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Measure and report process efficiency improvements across S2P.', url:'https://www.zycus.com/glossary/what-is-cost-of-efficiency'},
  {n:76, sym:'Sh', name:'Stakeholder Sat.', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Internal customer satisfaction scoring for procurement as a service.', url:'https://www.zycus.com/glossary/what-is-stakeholder-management'},
  {n:77, sym:'Av', name:'Avoidance Tracking', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Cost avoidance identification, quantification, and tracking.', url:'https://www.zycus.com/glossary/what-is-cost-avoidance'},
  {n:78, sym:'Pp', name:'Pipeline Protection', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Protect the savings pipeline from leakage between commitment and realisation.', url:'https://www.zycus.com/glossary/financial-savings-management'},
  {n:79, sym:'Rv', name:'ROI Validation', stage:'Cross-cutting', block:'f-value', type:'Value Lever', desc:'Validate and report procurement ROI to finance and executive leadership.', url:'https://www.zycus.com/blog/procurement-technology/procurement-ebitda-why-cfos-should-care'},
];

// Agentic AI (Actinides)
const ACTINIDES = [
  {n:103, sym:'Ag', name:'AI Agents', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Autonomous AI agents that execute procurement tasks end-to-end with minimal human input.', url:'https://www.zycus.com/glossary/what-are-ai-agents-in-procurement'},
  {n:104, sym:'Ll', name:'LLM Layer', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Large language model infrastructure powering natural language procurement interactions.', url:'https://www.zycus.com/glossary/what-is-large-language-model'},
  {n:105, sym:'Mc', name:'Multi-Agent Coord.', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Orchestration framework for coordinating multiple AI agents across the I2O journey.', url:'https://www.zycus.com/glossary/what-is-total-cost-of-ownership'},
  {n:106, sym:'Ir', name:'Intent Recognition', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Understand user and business intent from natural language inputs.', url:'https://www.zycus.com/glossary/financial-savings-management'},
  {n:107, sym:'Re', name:'AI Recommendations', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Proactive, context-aware AI-driven recommendations at every decision point.', url:'https://www.zycus.com/blog/procurement-technology/procurement-ebitda-why-cfos-should-care'},
  {n:108, sym:'Gd', name:'GenAI Drafting', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Generative AI for document creation: RFPs, contracts, summaries, and reports.', url:'https://www.zycus.com/glossary/what-is-generative-ai'},
  {n:109, sym:'Ks', name:'Knowledge Synthesis', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Cross-source knowledge aggregation for richer, faster procurement decisions.', url:'https://www.zycus.com/glossary/what-is-audit-trail'},
  {n:110, sym:'Pm', name:'Prompt Management', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Prompt engineering, management, and governance for enterprise AI consistency.', url:'https://www.zycus.com/glossary/what-is-compliance-management'},
  {n:111, sym:'Lm', name:'Learning Loops', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Continuous model improvement from human feedback and outcome data.', url:'https://www.zycus.com/blog/artificial-intelligence/point-agents-vs-agentic-workflows-hackett-2026'},
  {n:112, sym:'Cs', name:'Confidence Scoring', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'AI confidence levels surface uncertainty and trigger human review when needed.', url:'https://www.zycus.com/glossary/what-is-procurement-kpis'},
  {n:113, sym:'Gp', name:'Guardrail Policies', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'AI guardrails and boundary enforcement to keep agents within policy limits.', url:'https://www.zycus.com/glossary/what-is-procurement-dashboard'},
  {n:114, sym:'Ga', name:'Governance for AI', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'AI governance framework, oversight model, and accountability structure.', url:'https://www.zycus.com/blog/autonomous-procurement/year-zero-autonomous-procurement-ardent-partners'},
  {n:115, sym:'Sf', name:'Secure Foundations', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Security, data protection, and privacy infrastructure for enterprise AI.', url:'https://www.zycus.com/blog/procure-to-pay/touchless-procure-to-pay-guide'},
  {n:116, sym:'Rb', name:'Role-Based Visibility', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Permission-aware AI responses that surface only what each role should see.', url:'https://www.zycus.com/blog/ai-agents/intake-to-outcomes-how-agentic-ai-is-transforming'},
  {n:117, sym:'Ao', name:'Autonomous Outcomes', stage:'Cross-cutting', block:'f-ai', type:'Agentic AI', desc:'Self-driving outcome achievement — Merlin AI acts, not just recommends.', url:'https://www.zycus.com/blog/artificial-intelligence/predictive-procurement-how-ai-anticipates-spend-risk'},
];

// Period layout: [periodNum, stageName, [g1..g18 element numbers, null=empty]]
const PERIOD_LAYOUT = [
  [1, 'Intake &\nDemand',      [1,2,null,null,null,null,null,null,null,null,null,null,3,4,5,6,7,8]],
  [2, 'Strategic\nSourcing',   [9,10,11,12,13,14,15,16,17,18,19,20,21,22,23,24,25,26]],
  [3, 'Contract\nLifecycle',   [27,28,29,30,31,32,33,34,35,36,37,38,39,40,41,42,43,44]],
  [4, 'Procure-\nTo-Pay',      [45,46,47,48,49,50,51,52,53,54,55,56,57,58,59,60,61,62]],
  [5, 'Supplier\nMgmt',        [63,64,80,81,82,83,84,85,86,87,88,89,90,91,92,93,94,95]],
  [6, 'Governance\n& Value',   [96,97,98,99,100,101,102,103,104,105,106,107,108,109,110,111,112,113]],
  [7, 'Autonomous &\nZero-Touch',[114,115,116,117,118,null,null,null,null,null,null,null,null,null,null,null,null,null]],
];

/* ============================================================
   BLOCK COLOR MAP — Zycus brand palette
   ============================================================ */
const BLOCK_COLORS = {
  's':       { hex: '#00C7B1', label: 's-block · Foundation' },
  'd':       { hex: '#0095C8', label: 'd-block · Execution' },
  'p':       { hex: '#003DA5', label: 'p-block · Intelligence' },
  'f-value': { hex: '#FFBF3F', label: 'Value Lever' },
  'f-ai':    { hex: '#6244BB', label: 'Agentic AI' },
};

function blockClass(block) {
  if (block === 's') return 's-block';
  if (block === 'd') return 'd-block';
  if (block === 'p') return 'p-block';
  if (block === 'f-value') return 'f-value';
  if (block === 'f-ai') return 'f-ai';
  return '';
}

/* Build lookup — period elements take priority over f-block for same n */
const EL_MAP = {};
[...LANTHANIDES, ...ACTINIDES, ...ELEMENTS].forEach(e => { EL_MAP[e.n + '_' + e.block] = e; });
/* Simpler lookup by number for grid (periods only) */
const EL_BY_N = {};
ELEMENTS.forEach(e => { EL_BY_N[e.n] = e; });
LANTHANIDES.forEach(e => { EL_BY_N['L' + e.n] = e; });
ACTINIDES.forEach(e => { EL_BY_N['A' + e.n] = e; });

/* ============================================================
   RENDER ELEMENT CARD
   ============================================================ */
function renderCard(el) {
  const cls = blockClass(el.block);
  return `<div class="ptop-el ${cls}"
    data-n="${el.n}"
    data-block="${el.block}"
    data-name="${el.name.toLowerCase()}"
    data-stage="${(el.stage||'').toLowerCase()}"
    role="button" tabindex="0"
    aria-label="${el.name}: ${el.desc}">
    <div class="ptop-el-num">${el.n}</div>
    <div class="ptop-el-sym">${el.sym}</div>
    <div class="ptop-el-name">${el.name}</div>
  </div>`;
}

function renderEmpty() {
  return '<div class="ptop-el empty"></div>';
}

/* ============================================================
   RENDER MAIN GRID
   ============================================================ */
function renderMainGrid() {
  const grid = document.getElementById('ptop-main-grid');
  let html = '';
  PERIOD_LAYOUT.forEach(([pNum, pName, slots]) => {
    html += '<div class="ptop-period-row">';
    const lines = pName.split('\n');
    html += `<div class="ptop-period-label">
      <div class="ptop-period-name">${lines.join('<br>')}</div>
    </div>`;
    slots.forEach(elNum => {
      if (elNum === null) { html += renderEmpty(); }
      else {
        const el = EL_BY_N[elNum];
        html += el ? renderCard(el) : renderEmpty();
      }
    });
    html += '</div>';
  });
  grid.innerHTML = html;
}

/* ============================================================
   RENDER F-BLOCK ROWS
   ============================================================ */
function renderFblockRow(containerId, elements) {
  const container = document.getElementById(containerId);
  let html = '<div></div>';
  elements.forEach(el => { html += renderCard(el); });
  for (let i = elements.length; i < 18; i++) { html += renderEmpty(); }
  container.innerHTML = html;
}

/* ============================================================
   TOOLTIP
   ============================================================ */
const tooltip = document.getElementById('ptop-tooltip');
const ttName  = document.getElementById('ptop-tooltip-name');
const ttDesc  = document.getElementById('ptop-tooltip-desc');

function getElFromCard(card) {
  const n = parseInt(card.dataset.n);
  const block = card.dataset.block;
  if (block === 'f-value') return LANTHANIDES.find(e => e.n === n);
  if (block === 'f-ai')    return ACTINIDES.find(e => e.n === n);
  return EL_BY_N[n];
}

function showTooltip(card, event) {
  const data = getElFromCard(card);
  if (!data) return;
  ttName.textContent = data.name;
  ttDesc.textContent = data.desc;
  tooltip.classList.add('visible');
  positionTooltip(event);
}

function hideTooltip() { tooltip.classList.remove('visible'); }

function positionTooltip(event) {
  const tw = 210, th = 90;
  const vw = window.innerWidth, vh = window.innerHeight;
  let x = event.clientX + 14;
  let y = event.clientY + 14;
  if (x + tw > vw - 10) x = event.clientX - tw - 14;
  if (y + th > vh - 10) y = event.clientY - th - 14;
  tooltip.style.left = x + 'px';
  tooltip.style.top  = y + 'px';
}

document.addEventListener('mousemove', e => {
  if (tooltip.classList.contains('visible')) positionTooltip(e);
});

/* ============================================================
   MODAL
   ============================================================ */
function openModal(card) {
  const data = getElFromCard(card);
  if (!data) return;
  const bc    = BLOCK_COLORS[data.block] || {};
  const color = bc.hex || '#00C7B1';

  document.getElementById('ptop-modal-num').textContent  = 'Element ' + data.n;
  const symEl = document.getElementById('ptop-modal-sym');
  symEl.textContent  = data.sym;
  symEl.style.color  = color;
  document.getElementById('ptop-modal-name').textContent = data.name;
  document.getElementById('ptop-modal-desc').textContent = data.desc;

  document.getElementById('ptop-modal-meta').innerHTML = `
    <span class="ptop-modal-tag" style="color:${color};border-color:${color}44;">${bc.label || data.block}</span>
    <span class="ptop-modal-tag" style="color:rgba(255,255,255,0.4);border-color:rgba(255,255,255,0.1);">${data.type}</span>
  `;

  const stageEl = document.getElementById('ptop-modal-stage');
  stageEl.innerHTML = data.period
    ? `Period <span>${data.period}</span> &nbsp;&middot;&nbsp; Stage: <span>${data.stage}</span>`
    : `Cross-cutting &nbsp;&middot;&nbsp; <span>${data.stage}</span>`;

  const linkWrap = document.getElementById('ptop-modal-link-wrap');
  if (data.url) {
    linkWrap.innerHTML = `<a class="ptop-modal-link" href="${data.url}" target="_blank" rel="noopener"
      style="background:${color}18;color:${color};border-color:${color}50;">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
        <polyline points="15 3 21 3 21 9"/>
        <line x1="10" y1="14" x2="21" y2="3"/>
      </svg>
      Explore on zycus.com
    </a>`;
  } else {
    linkWrap.innerHTML = '';
  }

  var _overlay = document.getElementById('ptop-modal-overlay');
  if (_overlay) { _overlay.classList.add('visible'); document.body.style.overflow = 'hidden'; }
}

function closeModal() {
  var _overlay = document.getElementById('ptop-modal-overlay');
  if (_overlay) { _overlay.classList.remove('visible'); document.body.style.overflow = ''; }
}



/* ============================================================
   INIT — wrapped in DOMContentLoaded for Elementor compatibility
   ============================================================ */
document.addEventListener('DOMContentLoaded', function() {

  /* Render grid */
  renderMainGrid();
  renderFblockRow('ptop-lanthanide-row', LANTHANIDES);
  renderFblockRow('ptop-actinide-row',   ACTINIDES);

  /* Filter buttons */
  var activeFilter = 'all';

  function applyFilter() {
    document.querySelectorAll('.ptop-el:not(.empty)').forEach(function(card) {
      var block = card.dataset.block;
      var filterMatch = activeFilter === 'all' || block === activeFilter;
      card.classList.toggle('dimmed', !filterMatch);
    });
  }

  document.querySelectorAll('.ptop-filter-btn').forEach(function(btn) {
    btn.addEventListener('click', function() {
      document.querySelectorAll('.ptop-filter-btn').forEach(function(b) { b.classList.remove('active'); });
      btn.classList.add('active');
      activeFilter = btn.dataset.filter;
      applyFilter();
    });
  });

  /* Card click — open modal */
  var root = document.getElementById('ptop-root');
  if (root) {
    root.addEventListener('click', function(e) {
      var card = e.target.closest('.ptop-el:not(.empty)');
      if (card) openModal(card);
    });
    root.addEventListener('mouseenter', function(e) {
      var card = e.target.closest('.ptop-el:not(.empty)');
      if (card) showTooltip(card, e);
    }, true);
    root.addEventListener('mouseleave', function(e) {
      var card = e.target.closest('.ptop-el:not(.empty)');
      if (card) hideTooltip();
    }, true);
  }

  /* Modal close */
  var modalClose = document.getElementById('ptop-modal-close');
  var overlay    = document.getElementById('ptop-modal-overlay');
  if (modalClose) modalClose.addEventListener('click', closeModal);
  if (overlay)    overlay.addEventListener('click', function(e) { if (e.target === overlay) closeModal(); });
  document.addEventListener('keydown', function(e) { if (e.key === 'Escape') closeModal(); });

}); /* end DOMContentLoaded */

/* ============================================================
   CTA MODAL OPEN / CLOSE
   ============================================================ */
(function() {
  var ctaTrigger = document.getElementById('ptop-cta-trigger');
  var ctaOverlay = document.getElementById('ptop-cta-overlay');
  var ctaClose   = document.getElementById('ptop-cta-modal-close');
  var ctaModal   = document.getElementById('ptop-cta-modal');

  function openCta() {
    ctaOverlay.classList.add('visible');
    document.body.style.overflow = 'hidden';
    ctaModal.scrollTop = 0;
  }

  function closeCta() {
    ctaOverlay.classList.remove('visible');
    document.body.style.overflow = '';
  }

  if (ctaTrigger) ctaTrigger.addEventListener('click', openCta);
  if (ctaClose)   ctaClose.addEventListener('click', closeCta);
  if (ctaOverlay) {
    ctaOverlay.addEventListener('click', function(e) {
      if (e.target === ctaOverlay) closeCta();
    });
  }

  /* Esc key closes CTA modal too (won't conflict — checks both) */
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeCta();
  });
})();
</script>
</body>
</html>
<?php
get_footer();
?>