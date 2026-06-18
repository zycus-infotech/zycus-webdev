<?php
/**
 * Template Name: Compare Agentic AI S2P Comparison
 */
get_header();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agentic AI in Procurement: S2P Platform Comparison | Zycus</title>
<meta name="description" content="How does Zycus Merlin Agentic AI compare to legacy S2P platforms, ERP-embedded procurement, and configurable suites? Independent comparison across 12 agentic AI dimensions.">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet"/>
<?php wp_head(); ?>
<style>
:root{
  --blue:#1a3ed4;
  --blue-dark:#0f2bb5;
  --blue-mid:#1e47e8;
  --blue-light:#2a5af5;
  --teal:#00c8a0;
  --teal2:#17d4ac;
  --green:#22c55e;
  --red:#ef4444;
  --navy:#0a1f6b;
  --white:#fff;
  --off:#f0f4ff;
  --grey:#f5f7fc;
  --border:#e2e8f4;
  --text:#0d1b3e;
  --muted:#4a5578;
  --light-blue:#b8caff;
  --transition:all .18s ease;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
html{scroll-behavior:smooth;}
body{font-family:'Inter',sans-serif;background:var(--white);color:var(--text);line-height:1.6;-webkit-font-smoothing:antialiased;}

/* BREADCRUMB on hero */
.bc{padding:35px 0 0;position:relative;z-index:2;}
.bc-inner{max-width:1200px;margin:0 auto;padding:60px 40px 10px;display:flex;align-items:center;gap:6px;font-size:11px;font-weight:600;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.5);flex-wrap:wrap;}
.bc-inner a{color:rgba(255,255,255,.55);text-decoration:none;}
.bc-inner a:hover{color:var(--white);}
.bc-sep{opacity:.4;}

/* HERO */
.hero{
  background:#1535cc;
  background-image:
    radial-gradient(ellipse 100% 80% at 80% 20%,#2a5af5 0%,transparent 55%),
    radial-gradient(ellipse 60% 60% at 20% 90%,#0f2bb5 0%,transparent 50%),
    radial-gradient(ellipse 40% 40% at 90% 80%,#1a3ed4 0%,transparent 40%);
  padding:0 0 60px;position:relative;overflow:hidden;
}
.hero::before{
  content:'';position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);
  background-size:48px 48px;pointer-events:none;
}
.hero-inner{max-width:1200px;margin:0 auto;padding:20px 40px 0;position:relative;z-index:1;}
.hero-left{max-width:760px;}
.hero h1{font-family:'Inter',sans-serif;font-size:58px;font-weight:800;line-height:1.0;color:var(--white);padding-bottom:10px;letter-spacing:0;text-transform:capitalize;}
.hero h1 span,.hero h1 em{display:block;font-style:italic;font-weight:800;color:var(--light-blue);}
.hero-desc{font-size:16px;color:rgba(255,255,255,.72);line-height:1.65;margin:20px 0 28px;font-weight:400;max-width:640px;}
.hero-desc strong{color:rgba(255,255,255,.92);font-weight:500;}
.hero-ctarow{display:flex;gap:14px;flex-wrap:wrap;align-items:center;}
.cta-solid{display:inline-flex;align-items:center;gap:8px;
  padding:13px 24px;
  background:#ffffff;
  color:var(--blue);
  font-family:'Inter',sans-serif;
  font-size:14px;font-weight:600;
  border-radius:100px;
  border:2px solid var(--blue);
  cursor:pointer;text-decoration:none;
  transition:var(--transition);
}
.elementor-kit-24369 h2{text-transform:inherit;}
.cta-solid:hover{background:#0136af;color:#ffffff;border:2px solid #ffffff;}
.cta-ghost{background:transparent;border:2px solid rgba(255,255,255,.35);color:var(--white);font-size:15px;font-weight:700;padding:13px 28px;border-radius:50px;text-decoration:none;transition:border-color .15s,background .15s;}
.cta-ghost:hover{border-color:rgba(255,255,255,.7);background:rgba(255,255,255,.08);color:white;}
.hero-sub-badge{font-size:28px;font-weight:700;color:rgba(255,255,255,.80);letter-spacing:-.02em;margin-bottom:0;margin-top:10px;line-height:1.2;}
.hero-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(0,200,160,.18);border:1px solid rgba(0,200,160,.35);color:#00F3FF;font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:5px 14px;border-radius:100px;margin-bottom:16px;}

/* SECTIONS */
.inner{max-width:1200px;margin:0 auto;padding:0 40px;}
.sec-label{display:flex;align-items:center;gap:10px;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);padding-bottom:12px;}
.sec-label-bar{width:28px;height:2px;background:#2575fc;border-radius:1px;flex-shrink:0;}
.sec-title{font-family:'Inter',serif;font-size:35px;color:#1a2140;line-height:1.2;letter-spacing:-.3px;padding-bottom:10px;font-weight:600;}
.sec-title em{font-style:italic;color:var(--blue);}
.sec-sub{font-size:16px;color:var(--muted);max-width:580px;line-height:1.65;padding-bottom:28px;}

/* ── COMPARISON SECTION ── */
.cmp-sec{background:var(--white);padding:72px 0;border-bottom:1px solid var(--border);}

/* CATEGORY FILTER TABS */
.filter-bar{
  display:flex;gap:8px;flex-wrap:wrap;padding-bottom:25px;
  border-bottom:2px solid var(--border);padding-bottom:10px;
}
.filter-tab{
  font-family:'Inter',sans-serif;font-size:13px;font-weight:500;color:var(--muted);
  padding:10px 18px;cursor:pointer;border:none;background:none;
  border-bottom:3px solid transparent;padding-bottom:-2px;
  transition:all .18s;white-space:nowrap;
}
.filter-tab:hover{color:var(--navy);}
.filter-tab.active{color:var(--navy);font-weight:600;border-bottom-color:var(--blue);}

/* COMPARISON TABLE */
.tscroll{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:12px;border:1px solid var(--border);box-shadow:0 2px 12px rgba(26,62,212,.06);}
.ctable{width:100%;border-collapse:collapse;min-width:900px;}
.ctable thead tr{background:var(--navy);}
.ctable thead th{padding:14px 18px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.7);text-align:left;border-right:1px solid rgba(255,255,255,.08);vertical-align:top;}
.ctable thead th:last-child{border-right:none;}
.ctable thead th:first-child{color:rgba(255,255,255,.6);min-width:200px;border-right:1px solid rgba(255,255,255,.12);}
.ctable thead th.zc{color:#00F3FF;background:rgba(0,200,160,.12);}
.th-vendor-label{display:block;font-size:10px;font-weight:400;opacity:.7;margin-top:3px;letter-spacing:.04em;text-transform:none;}
.ctable tbody tr{border-bottom:1px solid var(--border);}
.ctable tbody tr:nth-child(even){background:#fafbff;}
.ctable tbody tr:last-child{border-bottom:none;}
.ctable tbody tr:hover td{background:#f0f4ff;}
.ctable tbody tr:hover td.zc{background:#e6f9f0;}
.ctable td{padding:13px 18px;text-align:left;vertical-align:top;border-right:1px solid var(--border);font-size:13px;color:var(--muted);line-height:1.5;}
.ctable td:last-child{border-right:none;}
.ctable td.dim{color:var(--text);font-weight:600;min-width:160px;background:var(--white)!important;}
.ctable tbody tr:nth-child(even) td.dim{background:#fafbff!important;}
.ctable td.zc{background:rgba(0,200,160,.05);border-right:1px solid rgba(0,200,160,.15);color:var(--text);font-weight:500;}
.ctable tbody tr:nth-child(even) td.zc{background:rgba(0,200,160,.07);}
.ctable td small{display:block;margin-top:5px;font-size:11.5px;color:var(--muted);font-weight:400;line-height:1.5;}
.ctable td.zc small{color:var(--muted);}

/* category section row */
.cgrow td{background:#eef2ff!important;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--navy)!important;padding:8px 18px;border-bottom:1px solid var(--border);}

/* status pills */
.ynat{color:#16a34a;font-weight:700;display:inline-flex;align-items:center;gap:5px;font-size:13px;}
.ynat::before{content:'\2705';font-size:13px;}
.part{color:#d97706;font-weight:700;display:inline-flex;align-items:center;gap:5px;font-size:13px;}
.part::before{content:'\26A0';font-size:13px;}
.xno{color:#dc2626;font-weight:700;display:inline-flex;align-items:center;gap:5px;font-size:13px;}
.xno::before{content:'\274C';font-size:12px;}

.tleg{display:flex;align-items:center;gap:20px;margin-top:14px;flex-wrap:wrap;}
.tli{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);}

.table-scroll-hint{display:none;font-size:11px;color:var(--muted);text-align:center;padding:10px 0 0;font-style:italic;}
.table-scroll-hint::before{content:'\2190 ';color:var(--blue);}
.table-scroll-hint::after{content:' \2192';color:var(--blue);}

/* HIDDEN CATEGORY PANELS */
.category-panel{display:none;}
.category-panel.active{display:block;animation:fi .18s ease;}
@keyframes fi{from{opacity:0;transform:translateY(5px)}to{opacity:1;transform:none}}

/* ── AGENTS SECTION ── */
.agents-sec{background:var(--grey);padding:72px 0;border-bottom:1px solid var(--border);}
.agents-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;}
.agent-card{
  background:var(--white);border:1px solid var(--border);border-radius:12px;
  padding:22px 20px;position:relative;overflow:hidden;
  transition:box-shadow .2s,transform .2s,border-color .2s;cursor:pointer;
}
.agent-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--teal));}
.agent-card:hover{box-shadow:0 8px 28px rgba(26,62,212,.12);transform:translateY(-3px);border-color:var(--blue);}
.agent-card a{text-decoration:none;color:inherit;display:block;height:100%;}
.agent-card.featured::after{
  content:'Zycus Native';position:absolute;top:3px;right:16px;
  background:var(--blue);color:#fff;font-size:11px;font-weight:700;
  letter-spacing:.06em;padding:3px 10px;border-radius:0 0 6px 6px;
}
footer { border-top: 1px solid var(--grey-200); padding: 32px 0; background: var(--grey-50); }
  .footer-inner {
    max-width: 1240px; margin: 0 auto; padding: 0 32px;
    display: flex;
    justify-content: center;
    color: var(--text-muted); font-size: 13px;
    gap: 16px; flex-wrap: wrap;
  }
  
.agent-icon{
  width:40px;height:40px;border-radius:10px;background:#eff3ff;
  display:flex;align-items:center;justify-content:center;font-size:18px;
  padding-bottom:12px;margin-top:6px;
}
.agent-name{font-size:14px;font-weight:700;color:var(--navy);padding-bottom:6px;}
.agent-desc{font-size:12.5px;color:var(--muted);line-height:1.55;padding-bottom:12px;}
.agent-card:hover .agent-name{color:var(--blue);}
.learn-more{display:inline-flex;align-items:center;gap:5px;font-size:12px;font-weight:600;color:var(--blue);opacity:0;transition:opacity .2s;}
.agent-card:hover .learn-more{opacity:1;}

/* ── VALUE PROPS ── */
.value-sec{background:var(--white);padding:72px 0;border-bottom:1px solid var(--border);}
.value-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px;}
.value-card{
  border:1px solid var(--border);border-radius:12px;padding:22px 20px;
  background:var(--white);position:relative;overflow:hidden;
  transition:box-shadow .18s,transform .18s;
}
.value-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--teal));}
.value-card:hover{box-shadow:0 8px 24px rgba(26,62,212,.10);transform:translateY(-2px);}
.vc-icon{
  width:38px;height:38px;background:#eff3ff;border-radius:8px;
  display:flex;align-items:center;justify-content:center;font-size:18px;
  padding-bottom:12px;
}
.vc-title{font-size:14px;font-weight:700;color:var(--navy);padding-bottom:6px;line-height:1.35;}
.vc-body{font-size:12.5px;color:var(--muted);line-height:1.6;}

/* ── ANALYST RECOGNITION ── */
.analyst-sec{background:#eef2f7;padding:56px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);}
.analyst-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:28px;}
.analyst-card{
  background:var(--white);border:1px solid #dde3f0;border-radius:14px;
  padding:28px 24px;display:flex;flex-direction:column;align-items:center;
  text-align:center;gap:10px;box-shadow:0 1px 4px rgba(26,62,212,.05);
}
.analyst-pill{background:#2575fc;color:var(--white);font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:5px 16px;border-radius:100px;padding-bottom:4px;}
.analyst-name{font-weight:900;line-height:1;letter-spacing:-.01em;}
.gartner-name{font-size:32px;color:var(--navy);}
.forrester-name{font-size:22px;color:var(--text);letter-spacing:.02em;font-weight:700;}
.idc-name{font-size:30px;color:var(--text);font-weight:800;letter-spacing:-.02em;}
.analyst-report-type{font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#2575fc;}
.analyst-report-desc{font-size:14px;color:var(--muted);line-height:1.45;}

/* ── LEAD CAPTURE ── */
.lead-sec{
  background:#1535cc;
  background-image:radial-gradient(ellipse 70% 100% at 100% 50%,#2a5af5,transparent);
  padding:72px 0;
}
.lead-inner{max-width:1100px;margin:0 auto;padding:0 40px;display:grid;grid-template-columns:1fr 420px;gap:56px;align-items:center;}
.lead-sec .sec-label{color:#00F3FF;}
.lead-sec .sec-label-bar{background:#00F3FF;}
.lead-sec .sec-title{color:var(--white);}
.lead-sec .sec-title em{color:#00F3FF;}
.lead-sec p.lead-sub{font-size:15px;color:rgba(255,255,255,.65);line-height:1.65;margin-bottom:0;}
.lead-bullets{margin-top:24px;display:flex;flex-direction:column;gap:10px;}
.lead-bullet{display:flex;align-items:center;gap:10px;font-size:13px;color:rgba(255,255,255,.85);}
.lead-bullet::before{content:'\2714';color:#00F3FF;font-size:12px;flex-shrink:0;font-weight:900;}
.lead-form{background:var(--white);border-radius:14px;padding:32px 28px;box-shadow:0 8px 32px rgba(0,0,0,.18);}
.lead-form h3{font-family:'Inter',sans-serif;font-size:20px;font-weight:700;color:var(--navy);padding-bottom:6px;}
.lead-form p.form-helper{font-size:13px;color:var(--muted);padding-bottom:22px;}

/* GRAVITY FORMS */
.lead-form .gform_wrapper{margin:0!important;}
.lead-form .gform_wrapper form{margin:0!important;}
.lead-form .gform_wrapper .gform_heading{display:none!important;}
.lead-form .gform_wrapper .gform_fields{display:grid!important;grid-template-columns:1fr 1fr;gap:12px!important;grid-row-gap:12px!important;}
.lead-form .gform_wrapper .gfield{margin:0!important;padding:0!important;grid-column:span 1;}
.lead-form .gform_wrapper .gfield--width-full,
.lead-form .gform_wrapper .gfield.full-width{grid-column:1 / -1;}
.lead-form .gform_wrapper .gfield_label{font-size:11px!important;font-weight:600!important;color:var(--muted)!important;letter-spacing:.3px!important;padding-bottom:5px!important;font-family:'Inter',sans-serif!important;}
.lead-form .gform_wrapper .gfield_required{color:var(--blue)!important;}
.lead-form .gform_wrapper input[type="text"],
.lead-form .gform_wrapper input[type="email"],
.lead-form .gform_wrapper input[type="tel"],
.lead-form .gform_wrapper input[type="url"],
.lead-form .gform_wrapper select,
.lead-form .gform_wrapper textarea{
  border:1px solid var(--border)!important;border-radius:6px!important;
  padding:9px 12px!important;font-size:13px!important;font-family:'Inter',sans-serif!important;
  color:var(--text)!important;background:var(--white)!important;
  transition:border-color .18s!important;outline:none!important;
  width:100%!important;box-shadow:none!important;line-height:1.4!important;
}
.lead-form .gform_wrapper input:focus,
.lead-form .gform_wrapper select:focus,
.lead-form .gform_wrapper textarea:focus{
  border-color:var(--blue)!important;box-shadow:0 0 0 3px rgba(26,62,212,.12)!important;
}
.lead-form .gform_wrapper .gform_footer{padding:0!important;margin:14px 0 0 0!important;}
.lead-form .gform_wrapper .gform_button{
  width:100%!important;background:var(--blue)!important;color:var(--white)!important;
  font-family:'Inter',sans-serif!important;font-size:14px!important;font-weight:600!important;
  padding:13px!important;border:none!important;border-radius:50px!important;cursor:pointer!important;
  transition:background .18s!important;letter-spacing:.2px!important;
}
.lead-form .gform_wrapper .gform_button:hover{background:var(--blue-dark)!important;}
.lead-form .gform_wrapper .validation_message,
.lead-form .gform_wrapper .gfield_validation_message{
  font-size:11px!important;color:var(--red)!important;margin-top:4px!important;
  padding:0!important;background:none!important;border:none!important;
}
.lead-form .gform_wrapper .gform_validation_errors{
  background:#FEF2F2!important;border:1px solid #FECACA!important;border-radius:6px!important;
  padding:10px 12px!important;padding-bottom:14px!important;font-size:12px!important;
}
.lead-form .gform_confirmation_message{
  font-size:14px!important;color:var(--text)!important;line-height:1.6!important;
  padding:16px!important;background:#e6f9f0!important;border-radius:8px!important;
  border-left:3px solid var(--teal)!important;
}
.lead-form-legal{font-size:10px;color:var(--muted);margin-top:12px;line-height:1.5;}

/* ─────────────────────────────────────────────────
   RESPONSIVE BREAKPOINTS — 1024 / 768 / 640 / 380
   ───────────────────────────────────────────────── */

/* LARGE TABLET (≤1024px) */
@media(max-width:1024px){
  .bc-inner{padding:60px 32px 10px;}
  .hero-inner{padding:20px 32px 0;}
  .hero{padding-bottom:48px;}
  .hero h1{font-size:46px;}
  .hero-sub-badge{font-size:24px;}

  .inner{padding:0 32px;}
  .sec-title{font-size:30px;}

  .cmp-sec,.agents-sec,.value-sec,.lead-sec,.analyst-sec{padding-top:56px;padding-bottom:56px;}

  .agents-grid{grid-template-columns:repeat(2,1fr);}
  .value-grid{grid-template-columns:repeat(2,1fr);}
  .analyst-grid{grid-template-columns:repeat(2,1fr);}

  .lead-inner{grid-template-columns:1fr;gap:40px;padding:0 32px;}
}

/* TABLET — SINGLE COLUMN FOR ALL CARDS (≤768px) */
@media(max-width:768px){
  .bc-inner{padding:50px 24px 8px;}
  .hero-inner{padding:14px 24px 0;}
  .hero{padding-bottom:40px;}
  .hero h1{font-size:38px;}
  .hero-sub-badge{font-size:20px;}
  .hero-desc{font-size:15px;margin:16px 0 22px;}

  .inner{padding:0 24px;}
  .sec-title{font-size:26px;}

  .agents-grid{grid-template-columns:1fr!important;gap:14px;}
  .value-grid{grid-template-columns:1fr!important;gap:14px;}
  .analyst-grid{grid-template-columns:1fr!important;gap:14px!important;}

  /* Filter tabs — horizontal scroll */
  .filter-bar{flex-wrap:nowrap;overflow-x:auto;-webkit-overflow-scrolling:touch;scrollbar-width:none;}
  .filter-bar::-webkit-scrollbar{display:none;}
  .filter-tab{flex-shrink:0;}

  .cmp-sec,.agents-sec,.value-sec,.lead-sec,.analyst-sec{padding-top:48px;padding-bottom:48px;}

  .analyst-card{padding:22px 18px;}
  .gartner-name{font-size:28px;}
  .idc-name{font-size:26px;}
  .forrester-name{font-size:20px;}

  .lead-inner{padding:0 24px;}
}

/* MOBILE (≤640px) */
@media(max-width:640px){
  /* Breadcrumb */
  .bc-inner{padding:46px 16px 6px;font-size:10px;gap:4px;}

  /* Hero */
  .hero{padding-bottom:36px;}
  .hero-inner{padding:10px 16px 0;}
  .hero-badge{font-size:11px;padding:4px 12px;padding-bottom:14px;}
  .hero h1{font-size:30px;line-height:1.05;padding-bottom:8px;}
  .hero-sub-badge{font-size:17px;margin-top:8px;line-height:1.3;}
  .hero-desc{font-size:14px;line-height:1.6;margin:14px 0 20px;}

  .hero-ctarow{flex-direction:column;align-items:stretch;width:100%;gap:10px;}
  .cta-solid,.cta-ghost{justify-content:center;text-align:center;width:100%;padding:13px 20px;font-size:14px;}

  /* Inner */
  .inner{padding:0 16px;}
  .sec-title{font-size:22px;}
  .sec-sub{font-size:14px;}
  .sec-label{font-size:10px;}

  /* Filter tabs */
  .filter-bar{gap:4px;padding-bottom:18px;}
  .filter-tab{font-size:12px;padding:9px 12px;}

  /* Comparison table */
  .table-scroll-hint{display:block;}
  .ctable{min-width:760px;}
  .ctable thead th{padding:12px 14px;font-size:10px;}
  .ctable thead th:first-child{min-width:160px;}
  .ctable td{padding:11px 14px;font-size:12px;}
  .ctable td.dim{font-size:12px;min-width:140px;}
  .cgrow td{padding:7px 14px;font-size:9.5px;}
  .ctable td small{font-size:11px;}
  .tleg{gap:14px;margin-top:12px;}

  /* Sections */
  .cmp-sec,.agents-sec,.value-sec,.analyst-sec{padding-top:40px;padding-bottom:40px;}

  .analyst-card{padding:24px 20px;}

  /* Lead */
  .lead-sec{padding:48px 0;}
  .lead-inner{padding:0 16px;gap:28px;}
  .lead-form{padding:24px 20px;}
  .lead-form h3{font-size:18px;}
  .lead-form p.form-helper{font-size:12px;padding-bottom:18px;}
  .lead-form .gform_wrapper .gform_fields{grid-template-columns:1fr!important;}
}

/* SMALL MOBILE (≤380px) */
@media(max-width:380px){
  .bc-inner{padding-left:14px;padding-right:14px;}
  .hero-inner{padding-left:14px;padding-right:14px;}
  .inner{padding-left:14px;padding-right:14px;}
  .lead-inner{padding-left:14px;padding-right:14px;}

  .hero h1{font-size:26px;}
  .hero-sub-badge{font-size:15px;}
  .sec-title{font-size:20px;}
}
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
  <nav class="bc"><div class="bc-inner"><a href="https://www.zycus.com/">Home</a><span class="bc-sep">&#x203A;</span><a href="/compare">Compare</a><span class="bc-sep">&#x203A;</span><span>Agentic AI S2P</span></div></nav>
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-badge">Agentic AI Procurement Software</div>
      <h1>The #1 Agentic AI<br>Procurement<br><span>Solution</span></h1>
      <!--<p class="hero-sub-badge">Zycus Merlin vs Legacy S2P, ERP-embedded, &amp; Point Tools</p>-->
      <p class="hero-desc">Every S2P vendor is marketing AI agents in 2026. But most are automating tasks with a new label  not running autonomous, outcome-driven procurement workflows. This guide cuts through the noise so you can evaluate what actually matters.</p>
      <div class="hero-ctarow" style="margin-top:18px;">
        <a href="#compare" class="cta-solid">Compare Platforms</a>
        <a href="#agents" class="cta-ghost">See Merlin Agents &#x2193;</a>
      </div>
    </div>
  </div>
</section>

<!-- COMPARISON SECTION -->
<section class="cmp-sec" id="compare">
  <div class="inner">
    <div class="sec-label"><span class="sec-label-bar"></span>Platform Comparison</div>
    <h2 class="sec-title">Zycus Merlin Agentic AI vs. <em>The Other S2P Vendors</em></h2>
    <p class="sec-sub">Six evaluation parameters. Three competitor categories. See how Zycus stacks up across what actually matters in agentic AI procurement.</p>

    <!-- PARAMETER TABS -->
    <div class="filter-bar">
      <button class="filter-tab active" onclick="showCategory('all', event)">All</button>
      <button class="filter-tab" onclick="showCategory('arch', event)">AI Architecture</button>
      <button class="filter-tab" onclick="showCategory('agents', event)">Agentic Maturity</button>
      <button class="filter-tab" onclick="showCategory('data', event)">Data</button>
      <button class="filter-tab" onclick="showCategory('nlp', event)">Natural Language &amp; UX</button>
      <button class="filter-tab" onclick="showCategory('gov', event)">Governance &amp; Security</button>
      <button class="filter-tab" onclick="showCategory('pricing', event)">Pricing</button>
    </div>

    <!-- TAB: ALL -->
    <div class="category-panel active" id="panel-all">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">Parameter</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr class="cgrow"><td colspan="5">AI Architecture</td></tr>
            <tr>
              <td class="dim">Agent design model</td>
              <td class="zc"><span class="ynat">Purpose-built agentic</span><small>Designed to plan, decide, and execute  not retrofitted onto a workflow engine</small></td>
              <td><span class="part">Retrofitted AI</span><small>AI layer added on top of multi-module architecture assembled through acquisitions</small></td>
              <td><span class="xno">ERP-first, procurement second</span><small>AI priorities follow the broader ERP roadmap</small></td>
              <td><span class="part">Modern stack, narrow scope</span><small>Cloud-native but designed for one function, not end-to-end S2P</small></td>
            </tr>
            <tr>
              <td class="dim">Multi-agent orchestration</td>
              <td class="zc"><span class="ynat">Native across S2P</span><small>Agents hand off across intake &#x2192; sourcing &#x2192; contracts &#x2192; AP on one data model</small></td>
              <td><span class="part">Limited by module fragmentation</span><small>Cross-module coordination still maturing across acquired product lines</small></td>
              <td><span class="part">Within ERP stack only</span><small>Procurement orchestration outside ERP stack is limited</small></td>
              <td><span class="xno">No cross-functional orchestration</span><small>Cannot orchestrate beyond their designed function</small></td>
            </tr>
            <tr>
              <td class="dim">ERP agnosticism</td>
              <td class="zc"><span class="ynat">Fully agnostic</span><small>Full AI performance with SAP, Oracle, Dynamics, Workday</small></td>
              <td><span class="ynat">Generally agnostic</span><small>Pre-built connectors for major ERP platforms</small></td>
              <td><span class="xno">ERP-tethered</span><small>Non-SAP/Oracle buyers face degraded performance</small></td>
              <td><span class="part">Connector-dependent</span><small>Requires integration to pass data downstream</small></td>
            </tr>

            <tr class="cgrow"><td colspan="5">Agentic Maturity</td></tr>
            <tr>
              <td class="dim">Autonomous execution vs. assisted recommendations</td>
              <td class="zc"><span class="ynat">Agents execute decisions</span><small>ANA negotiates, Intake routes, AP matches  without human approval at every step</small></td>
              <td><span class="part">Mostly recommendations</span><small>AI surfaces suggestions; execution requires human approval</small></td>
              <td><span class="part">Rules-based automation</span><small>Workflow automation with AI-assisted guidance  not autonomous decisions</small></td>
              <td><span class="part">Autonomous within one function</span><small>Acts within scope; hands off to humans at the boundary</small></td>
            </tr>
            <tr>
              <td class="dim">S2P stage coverage</td>
              <td class="zc"><span class="ynat">Intake, Sourcing, Negotiation, Contracts, AP, Analytics</span><small>All in production  no gaps</small></td>
              <td><span class="part">Selective coverage</span><small>Varies across acquired product lines</small></td>
              <td><span class="part">Finance-weighted</span><small>AP and invoice strongest; sourcing agents limited outside ERP-native environments</small></td>
              <td><span class="xno">One function only</span><small>Full coverage requires multiple point tools</small></td>
            </tr>
            <tr>
              <td class="dim">Autonomous negotiation</td>
              <td class="zc"><span class="ynat">In production</span><small>Merlin ANA negotiates tail spend  live with enterprise customers</small></td>
              <td><span class="part">Announced, not validated</span><small>Autonomous sourcing announced; enterprise-scale validation pending</small></td>
              <td><span class="xno">Not a designed use case</span><small>Built for compliance, not negotiation autonomy</small></td>
              <td><span class="part">Niche only</span><small>Some tail-spend tools offer it  no cross-category coverage</small></td>
            </tr>

            <tr class="cgrow"><td colspan="5">Data</td></tr>
            <tr>
              <td class="dim">Unified data model</td>
              <td class="zc"><span class="ynat">Single schema  intake to pay</span><small>Agents reason with full context  spend, contracts, suppliers, risk in one model</small></td>
              <td><span class="part">Fragmented across modules</span><small>AI context limited by what middleware can stitch together</small></td>
              <td><span class="part">ERP-unified, procurement-fragmented</span><small>Supplier risk and contract metadata often lives outside the ERP</small></td>
              <td><span class="xno">Siloed by design</span><small>Context gaps emerge at every function boundary</small></td>
            </tr>
            <tr>
              <td class="dim">Real-time cross-S2P data access</td>
              <td class="zc"><span class="ynat">Native  no middleware latency</span><small>Agents query live data across all S2P functions in a single call</small></td>
              <td><span class="part">Delayed in some modules</span><small>Data sync adds latency across acquired modules</small></td>
              <td><span class="part">Real-time within ERP scope</span><small>ERP data excellent; adjacent procurement data requires connectors</small></td>
              <td><span class="xno">Within their function only</span><small>No visibility into broader procurement context</small></td>
            </tr>

            <tr class="cgrow"><td colspan="5">Natural Language &amp; UX</td></tr>
            <tr>
              <td class="dim">Conversational interface</td>
              <td class="zc"><span class="ynat">Across all S2P functions</span><small>Plain language queries across spend, contracts, suppliers, risk  from any channel</small></td>
              <td><span class="part">Copilot in select modules</span><small>NLP inconsistent across acquired product lines</small></td>
              <td><span class="part">ERP copilot  finance-first UX</span><small>Tied to ERP UI; not designed for business requestors</small></td>
              <td><span class="part">Excellent  but only in their lane</span><small>Polished NLP within their function; ends at their boundary</small></td>
            </tr>
            <tr>
              <td class="dim">Zero-friction intake</td>
              <td class="zc"><span class="ynat">Native Teams / Slack  no portal</span><small>Plain language request &#x2192; routed, compliant procurement action</small></td>
              <td><span class="part">Guided buying reduces friction</span><small>Form-free intake not yet standard across the platform</small></td>
              <td><span class="xno">Form-heavy requisition flows</span><small>ERP approval hierarchies are deeply embedded by design</small></td>
              <td><span class="ynat">Yes  their core use case</span><small>Excellent intake UX; doesn't connect to execution agents downstream</small></td>
            </tr>

            <tr class="cgrow"><td colspan="5">Governance &amp; Security</td></tr>
            <tr>
              <td class="dim">Policy enforcement at agent level</td>
              <td class="zc"><span class="ynat">Guardrails at the point of action</span><small>Spend thresholds and approval rules enforced when the agent acts  not just at the UI</small></td>
              <td><span class="part">Workflow-level controls</span><small>Policy in workflow engine; not always native to AI agent decisions</small></td>
              <td><span class="ynat">ERP-grade compliance</span><small>Mature approval controls  strongest for finance-driven compliance</small></td>
              <td><span class="part">Entry-point enforcement only</span><small>No downstream compliance visibility once handed off</small></td>
            </tr>
            <tr>
              <td class="dim">Data security</td>
              <td class="zc"><span class="ynat">SOC 2 Type II, ISO 27001, Azure OpenAI</span><small>No procurement data used to train external LLMs</small></td>
              <td><span class="ynat">Enterprise-grade</span><small>SOC 2, ISO 27001 standard across major platforms</small></td>
              <td><span class="ynat">ERP-grade  battle-tested</span><small>SAP / Oracle security among the most mature in enterprise software</small></td>
              <td><span class="part">Varies significantly</span><small>Due diligence required  maturity ranges widely</small></td>
            </tr>

            <tr class="cgrow"><td colspan="5">Pricing</td></tr>
            <tr>
              <td class="dim">AI included vs. add-on</td>
              <td class="zc"><span class="ynat">Included  no separate AI licensing</span><small>Merlin agents part of the platform  not token-based upsells</small></td>
              <td><span class="xno">Add-on / token-based</span><small>Forrester flags token-based AI pricing as a transparency concern</small></td>
              <td><span class="xno">Separate licensing required</span><small>SAP Joule / Oracle AI require additional fees on top of ERP + procurement module</small></td>
              <td><span class="part">Included  within narrow scope</span><small>Full coverage requires multiple tools, each with its own cost</small></td>
            </tr>
            <tr>
              <td class="dim">Total cost of ownership</td>
              <td class="zc"><span class="ynat">Single platform  no integration tax</span><small>One contract, one data model, one support relationship</small></td>
              <td><span class="part">Module-based complexity</span><small>Cost scales with modules activated; acquired lines may carry separate contracts</small></td>
              <td><span class="xno">Highest TCO in the category</span><small>ERP + module + AI license + implementation  cost compounds significantly</small></td>
              <td><span class="part">Low entry, high expansion cost</span><small>Coverage gaps compound integration and licensing costs across tools</small></td>
            </tr>
            <tr>
              <td class="dim">Pricing flexibility (Gartner Peer Insights VoC 2025)</td>
              <td class="zc"><span class="ynat">4.5 / 5</span></td>
              <td><span class="part">Varies</span></td>
              <td><span class="xno">SAP: 3.8 / 5  lowest in cohort</span></td>
              <td><span class="part">Varies</span></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
      <div class="tleg">
        <div class="tli"><span class="ynat">Native / Yes</span></div>
        <div class="tli"><span class="part">Partial / Emerging</span></div>
        <div class="tli"><span class="xno">Not available / Separate</span></div>
      </div>
    </div>

    <!-- TAB: AI ARCHITECTURE -->
    <div class="category-panel" id="panel-arch">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">What to evaluate</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dim">How was the AI built?</td>
              <td class="zc"><span class="ynat">Purpose-built agentic</span><small>Designed from scratch to plan, decide, and execute procurement actions  not retrofitted onto an existing workflow engine</small></td>
              <td><span class="part">Retrofitted AI</span><small>AI layer added on top of a multi-module architecture assembled through acquisitions  agents can only reason across what the data model unifies</small></td>
              <td><span class="xno">ERP-first, procurement second</span><small>AI priorities follow the broader ERP roadmap  procurement is one module among many</small></td>
              <td><span class="part">Modern stack, narrow scope</span><small>Often cloud-native and well-engineered  but designed for one function, not end-to-end S2P orchestration</small></td>
            </tr>
            <tr>
              <td class="dim">Can agents coordinate across S2P?</td>
              <td class="zc"><span class="ynat">Native multi-agent orchestration</span><small>Merlin agents hand off across intake &#x2192; sourcing &#x2192; contracts &#x2192; AP on one platform and one data model</small></td>
              <td><span class="part">Limited by module fragmentation</span><small>Cross-module orchestration still maturing; agent coordination depends on how well acquired modules have been integrated</small></td>
              <td><span class="part">Within ERP stack only</span><small>Agents work well inside the ERP  procurement-specific orchestration outside that stack is limited</small></td>
              <td><span class="xno">No cross-functional orchestration</span><small>Point solutions cannot orchestrate beyond their designed function by architecture</small></td>
            </tr>
            <tr>
              <td class="dim">Does it work with any ERP?</td>
              <td class="zc"><span class="ynat">Fully ERP-agnostic</span><small>Full AI performance with SAP, Oracle, Dynamics, Workday  no ERP dependency</small></td>
              <td><span class="ynat">Generally agnostic</span><small>Works across ERP environments; pre-built connectors for major platforms</small></td>
              <td><span class="xno">ERP-tethered</span><small>Full value requires same-stack ERP  non-SAP/Oracle buyers face degraded performance and integration overhead</small></td>
              <td><span class="part">Connector-dependent</span><small>Requires integration with ERP or S2P suite to pass data downstream; integration quality varies</small></td>
            </tr>
            <tr>
              <td class="dim">Platform stability</td>
              <td class="zc"><span class="ynat">Stable, single codebase</span><small>No active migration  built as one product, no stitching required</small></td>
              <td><span class="part">Migration in progress</span><small>Several legacy S2P vendors managing active platform consolidations post-acquisition  assess transition risk before committing</small></td>
              <td><span class="part">Architecture modernization underway</span><small>SAP BTP migration completing through 2026; full agentic capability dependent on completion</small></td>
              <td><span class="ynat">Stable within scope</span><small>Simpler architecture  but stability of a narrow tool doesn't mitigate the risk of integration with your broader stack</small></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
    </div>

    <!-- TAB: AGENTIC MATURITY -->
    <div class="category-panel" id="panel-agents">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">What to evaluate</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dim">Autonomous execution vs. assisted recommendations</td>
              <td class="zc"><span class="ynat">Agents execute decisions</span><small>Merlin ANA negotiates, Merlin Intake routes, Merlin AP matches invoices  without waiting for human approval at every step</small></td>
              <td><span class="part">Mostly recommendations</span><small>AI surfaces suggestions and flags exceptions; human approval still required for most execution steps</small></td>
              <td><span class="part">Rules-based automation</span><small>Workflow automation with AI-assisted guidance  not autonomous decision-making in a procurement context</small></td>
              <td><span class="part">Autonomous within one function</span><small>Can act without human input inside their scope  but hand off to humans at the boundary of their function</small></td>
            </tr>
            <tr>
              <td class="dim">Which S2P stages have live agents?</td>
              <td class="zc"><span class="ynat">Intake, Sourcing, Negotiation, Contracts, AP, Analytics</span><small>All named agents in production  no gaps, no "coming soon"</small></td>
              <td><span class="part">Selective coverage</span><small>Agents available in some modules; coverage varies across acquired product lines and release timelines</small></td>
              <td><span class="part">Finance-weighted</span><small>AP, invoice, and spend compliance strongest; sourcing and contract agents limited outside ERP-native environments</small></td>
              <td><span class="xno">One function only</span><small>Full S2P coverage requires buying, integrating, and managing multiple point tools  each with its own contract and support model</small></td>
            </tr>
            <tr>
              <td class="dim">Can agents negotiate autonomously?</td>
              <td class="zc"><span class="ynat">Yes  in production</span><small>Merlin ANA autonomously negotiates price, payment terms, and discounts for tail spend  live with named enterprise customers</small></td>
              <td><span class="part">Announced, not yet validated</span><small>Autonomous sourcing agents announced; independent negotiation without human approval not yet validated at enterprise scale</small></td>
              <td><span class="xno">Not a designed use case</span><small>ERP procurement is built for compliance and spend control  autonomous negotiation is outside scope</small></td>
              <td><span class="part">Niche only</span><small>Some tail-spend point tools offer automated negotiation  but no coverage beyond their single category</small></td>
            </tr>
            <tr>
              <td class="dim">Time to value</td>
              <td class="zc"><span class="ynat">Deploy, don't build</span><small>Named agents pre-built and in production  no custom development cycles required to get to live use</small></td>
              <td><span class="part">Moderate  configuration required</span><small>Platform depth means significant setup; AI features still maturing across recently acquired modules</small></td>
              <td><span class="xno">Long</span><small>Architecture modernization timelines, ERP customization, and implementation services extend time to live agentic capability</small></td>
              <td><span class="ynat">Fast  within their function</span><small>Quick to deploy for their specific use case; the clock resets when you add the next tool</small></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
    </div>

    <!-- TAB: DATA -->
    <div class="category-panel" id="panel-data">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">What to evaluate</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dim">Is procurement data unified in one model?</td>
              <td class="zc"><span class="ynat">Single schema  intake to pay</span><small>Spend, contracts, suppliers, risk, and intake data in one model  agents reason with full context, not fragments</small></td>
              <td><span class="part">Fragmented across modules</span><small>Acquired modules carry different schemas; AI context is limited by what middleware can stitch together</small></td>
              <td><span class="part">ERP-unified, procurement-fragmented</span><small>Financial data is unified inside the ERP  procurement-specific data like supplier risk and contract metadata often lives elsewhere</small></td>
              <td><span class="xno">Siloed by design</span><small>Each tool holds a narrow data slice  context gaps emerge at every function boundary</small></td>
            </tr>
            <tr>
              <td class="dim">Can agents access data in real time?</td>
              <td class="zc"><span class="ynat">Yes  no middleware latency</span><small>Agents query live spend, contract, supplier, and risk data in a single call  no sync delays</small></td>
              <td><span class="part">Delayed in some modules</span><small>Data sync across acquired modules adds latency; real-time cross-module intelligence depends on integration maturity</small></td>
              <td><span class="part">Real-time within ERP scope</span><small>ERP transaction data is excellent; procurement-adjacent data requires external connectors with their own refresh cycles</small></td>
              <td><span class="xno">Only within their function</span><small>Real-time data access is limited to their narrow domain  no visibility into broader procurement context</small></td>
            </tr>
            <tr>
              <td class="dim">Is supplier and market intelligence built in?</td>
              <td class="zc"><span class="ynat">Natively embedded</span><small>Supplier risk, performance, and market intelligence enriched within the Merlin data layer  no third-party connector required</small></td>
              <td><span class="ynat">Available via network</span><small>Community intelligence and supplier data sourced from broad customer network  a genuine strength</small></td>
              <td><span class="part">Requires external integration</span><small>Third-party supplier data connectors needed; not natively embedded in procurement workflows</small></td>
              <td><span class="part">Varies significantly</span><small>Some intake and supplier tools include enrichment; depth and quality vary widely by vendor</small></td>
            </tr>
            <tr>
              <td class="dim">Can data support autonomous decisions?</td>
              <td class="zc"><span class="ynat">Yes  agents reason with full S2P context</span><small>Because all data is in one model, agents can make decisions that account for spend history, contract terms, supplier risk, and policy  simultaneously</small></td>
              <td><span class="part">Partially  depends on module</span><small>Autonomous decisions are only as good as the data available per module; fragmentation limits cross-functional reasoning</small></td>
              <td><span class="part">Within ERP boundary only</span><small>Agents can make decisions on ERP-held data well; procurement decisions requiring external context require integration</small></td>
              <td><span class="xno">Scoped decisions only</span><small>Agents can only reason within their data slice  autonomous decisions that require cross-functional context are out of reach</small></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
    </div>

    <!-- TAB: NLP & UX -->
    <div class="category-panel" id="panel-nlp">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">What to evaluate</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dim">Can users interact in plain language?</td>
              <td class="zc"><span class="ynat">Across all S2P functions</span><small>Ask about spend, contracts, suppliers, or risk in plain language  from any channel, across the full procurement lifecycle</small></td>
              <td><span class="part">Copilot in select modules</span><small>NLP available in some workflows; consistency across acquired modules varies  not a unified conversational experience</small></td>
              <td><span class="part">ERP copilot experience</span><small>SAP Joule / Oracle AI available  but tied to ERP UI and designed primarily for finance users, not business requestors</small></td>
              <td><span class="part">Excellent  but only in their lane</span><small>Many intake and niche tools offer polished NLP experiences within their function; the experience ends at their boundary</small></td>
            </tr>
            <tr>
              <td class="dim">Does it work inside Teams and Slack?</td>
              <td class="zc"><span class="ynat">Native  full S2P from your collaboration tool</span><small>Merlin works inside Teams and Slack  no portal login, no context switch, procurement happens where work already happens</small></td>
              <td><span class="part">Available via connector</span><small>Integrations exist; experience quality varies by module and integration maturity</small></td>
              <td><span class="xno">Not a design priority</span><small>ERP procurement UX is built for finance users inside the ERP system  collaboration tool integration is not a focus</small></td>
              <td><span class="ynat">Often native  within their scope</span><small>Many intake point tools are Teams/Slack-first by design  but coverage stops where their function ends</small></td>
            </tr>
            <tr>
              <td class="dim">Can a requestor raise a need without filling in forms?</td>
              <td class="zc"><span class="ynat">Zero forms, zero portal</span><small>Merlin Intake converts a plain language request into a routed, compliant procurement action  no forms, no portal login required</small></td>
              <td><span class="part">Improving  guided buying reduces friction</span><small>Form-light UX available in some modules; fully conversational, form-free intake not yet standard across the platform</small></td>
              <td><span class="xno">Form-heavy by design</span><small>ERP requisition workflows require structured input; approval hierarchies are deeply embedded in ERP architecture</small></td>
              <td><span class="ynat">Yes  this is their core use case</span><small>Intake simplification is exactly why these tools exist; the gap is that they hand off to humans after intake, not to execution agents</small></td>
            </tr>
            <tr>
              <td class="dim">Is the UX consistent across procurement functions?</td>
              <td class="zc"><span class="ynat">One interface, all functions</span><small>Same conversational experience whether you're checking a contract, querying spend, or raising a request</small></td>
              <td><span class="part">Inconsistent across modules</span><small>UX quality varies across acquired product lines  some modules feel modern, others carry legacy interface debt</small></td>
              <td><span class="xno">ERP-grade  not business-user-grade</span><small>Consistent within the ERP  but designed for power users and finance teams, not the average business requestor</small></td>
              <td><span class="xno">Different tool per function</span><small>Each point solution has its own UX  procurement users navigate multiple interfaces to complete end-to-end tasks</small></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
    </div>

    <!-- TAB: GOVERNANCE & SECURITY -->
    <div class="category-panel" id="panel-gov">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">What to evaluate</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dim">Are policies enforced at the agent decision layer?</td>
              <td class="zc"><span class="ynat">Yes  guardrails at the point of action</span><small>Spend thresholds, approval requirements, supplier diversity rules enforced when the agent acts  not just at the UI</small></td>
              <td><span class="part">Workflow-level enforcement</span><small>Policies embedded in workflow engine; AI agents don't always carry policy context natively across all modules</small></td>
              <td><span class="ynat">ERP-grade compliance</span><small>Mature approval and compliance controls; policies enforced through ERP hierarchy  strongest for finance-driven compliance</small></td>
              <td><span class="part">Entry-point enforcement only</span><small>Policy checks happen at intake or within their narrow function  no downstream compliance visibility once handed off</small></td>
            </tr>
            <tr>
              <td class="dim">Can humans override agents at any point?</td>
              <td class="zc"><span class="ynat">Always  full audit trail included</span><small>Every agent action logged; human override available at any decision step  autonomy with complete accountability</small></td>
              <td><span class="part">Partial  varies by module</span><small>Override capability inconsistent across acquired product lines; control tower features on roadmap for some vendors</small></td>
              <td><span class="ynat">Yes  ERP-grade audit</span><small>Full audit trail within ERP; procurement actions logged as standard ERP financial transactions</small></td>
              <td><span class="part">Within their function only</span><small>Override and audit available inside their scope  no visibility into downstream execution beyond their boundary</small></td>
            </tr>
            <tr>
              <td class="dim">What are the data security certifications?</td>
              <td class="zc"><span class="ynat">SOC 2 Type II, ISO 27001, Azure OpenAI</span><small>Data residency options available; procurement data is not used to train external LLMs</small></td>
              <td><span class="ynat">Enterprise-grade</span><small>SOC 2, ISO 27001 standard across major legacy S2P platforms  mature security posture</small></td>
              <td><span class="ynat">ERP-grade  battle-tested at scale</span><small>SAP and Oracle security frameworks are among the most mature in enterprise software</small></td>
              <td><span class="part">Varies significantly by vendor</span><small>Security maturity ranges widely; enterprise procurement requirements may not always be met  due diligence required</small></td>
            </tr>
            <tr>
              <td class="dim">Is compliance coverage end-to-end?</td>
              <td class="zc"><span class="ynat">Intake to pay  continuous</span><small>Compliance doesn't stop at intake or contract signature; Merlin monitors obligations and flags violations throughout execution</small></td>
              <td><span class="part">Module-dependent</span><small>Compliance coverage strong in some modules; gaps appear at boundaries between acquired products</small></td>
              <td><span class="ynat">Strong within ERP scope</span><small>End-to-end compliance excellent within the ERP financial chain  weakens outside that boundary</small></td>
              <td><span class="xno">Function-scoped only</span><small>Compliance visibility ends where their function ends  no coverage of what happens downstream</small></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
    </div>

    <!-- TAB: PRICING -->
    <div class="category-panel" id="panel-pricing">
      <div class="tscroll">
        <table class="ctable">
          <thead>
            <tr>
              <th style="width:220px">What to evaluate</th>
              <th class="zc">Zycus Merlin<span class="th-vendor-label">AI-Native S2P Suite</span></th>
              <th>Legacy S2P Suites<span class="th-vendor-label">Legacy multi-module S2P platforms</span></th>
              <th>Legacy ERP Procurement<span class="th-vendor-label">Procurement inside ERP suites</span></th>
              <th>Point Solutions<span class="th-vendor-label">Intake-only / niche tools</span></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="dim">Is AI included, or an add-on?</td>
              <td class="zc"><span class="ynat">Included  no separate AI licensing</span><small>Merlin AI agents are part of the platform  not token-based upsells, not separately licensed modules</small></td>
              <td><span class="xno">Add-on / token-based</span><small>Forrester flags token-based AI pricing as a transparency concern; AI modules typically priced separately from the core platform</small></td>
              <td><span class="xno">Separate licensing required</span><small>SAP Joule and Oracle AI Agents require additional licensing on top of ERP subscription and procurement module fees</small></td>
              <td><span class="part">Included  within their narrow scope</span><small>AI is usually bundled  but full procurement coverage requires multiple tools, each with its own cost and contract</small></td>
            </tr>
            <tr>
              <td class="dim">What does total cost of ownership look like?</td>
              <td class="zc"><span class="ynat">Single platform  no integration tax</span><small>One contract, one data model, one support relationship  no cost of stitching modules or managing vendor proliferation</small></td>
              <td><span class="part">Module-based complexity</span><small>Pricing scales with the number of modules activated; acquired product lines may carry separate contracts</small></td>
              <td><span class="xno">Highest TCO in the category</span><small>ERP license + procurement module + AI license + implementation services + ongoing customization  cost compounds significantly</small></td>
              <td><span class="part">Low entry, high expansion cost</span><small>Affordable to start  but achieving full procurement coverage through point solutions compounds integration, maintenance, and licensing costs</small></td>
            </tr>
            <tr>
              <td class="dim">Pricing flexibility (Gartner Peer Insights VoC 2025)</td>
              <td class="zc"><span class="ynat">4.5 / 5</span></td>
              <td><span class="part">Varies  limited public transparency</span></td>
              <td><span class="xno">SAP: 3.8 / 5  lowest in cohort</span></td>
              <td><span class="part">Varies by vendor</span></td>
            </tr>
            <tr>
              <td class="dim">Willingness to Recommend (Gartner Peer Insights VoC 2025)</td>
              <td class="zc"><span class="ynat">95%</span></td>
              <td><span class="part">Varies</span></td>
              <td><span class="xno">SAP: 59% &middot; Oracle: 83%</span></td>
              <td><span class="part">Varies</span></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="table-scroll-hint">Swipe to see all columns</div>
    </div>

  </div>
</section>

<!-- AGENTS SECTION -->
<section class="agents-sec" id="agents">
  <div class="inner">
    <div class="sec-label"><span class="sec-label-bar"></span>Merlin Agentic Platform</div>
    <h2 class="sec-title">What <em>Genuinely Agentic</em> Looks Like</h2>
    <p class="sec-sub">Zycus Merlin agents don't surface alerts. They take action  from intake routing to autonomous tail spend negotiation  across a single data model.</p>

    <div class="agents-grid">

      <div class="agent-card featured">
        <a href="/solution/intake-management" title="Merlin Intake">
          <div class="agent-icon">&#x1F4E5;</div>
          <div class="agent-name">Merlin Intake</div>
          <div class="agent-desc">Turns any procurement request into a routed, compliant action  inside Microsoft Teams or Slack. Zero forms. Zero friction.</div>
          <span class="learn-more">Learn more &#x2192;</span>
        </a>
      </div>

      <div class="agent-card featured">
        <a href="/solution/merlin-agentic-ai-platform" title="Merlin Agentic Sourcing">
          <div class="agent-icon">&#x1F50D;</div>
          <div class="agent-name">Merlin Agentic Sourcing (MAS)</div>
          <div class="agent-desc">Runs sourcing events autonomously  supplier identification, RFx creation, bid analysis, and award recommendations without manual orchestration.</div>
          <span class="learn-more">Learn more &#x2192;</span>
        </a>
      </div>

      <div class="agent-card featured">
        <a href="/solution/merlin-ana" title="Merlin Autonomous Negotiation Agent">
          <div class="agent-icon">&#x1F91D;</div>
          <div class="agent-name">Merlin Autonomous Negotiation Agent (ANA)</div>
          <div class="agent-desc">Negotiates price, payment terms, discounts, and warranties across tail spend  autonomously. Every transaction. No manual touch.</div>
          <span class="learn-more">Learn more &#x2192;</span>
        </a>
      </div>

      <div class="agent-card featured">
        <a href="#" title="Merlin Analytics Agent">
          <div class="agent-icon">&#x1F4CA;</div>
          <div class="agent-name">Merlin Analytics Agent</div>
          <div class="agent-desc">Conversational spend intelligence. Ask in plain language. Get real-time answers across spend, supplier, contract, and risk data.</div>
          <span class="learn-more">Learn more &#x2192;</span>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- VALUE PROPS -->
<section class="value-sec">
  <div class="inner">
    <div class="sec-label"><span class="sec-label-bar"></span>Why Zycus</div>
    <h2 class="sec-title">Four Reasons Buyers Choose <em>Merlin</em></h2>
    <p class="sec-sub">Beyond feature checklists  the architecture decisions that compound over time.</p>

    <div class="value-grid">
      <div class="value-card">
        <div class="vc-icon">&#x1F3D7;</div>
        <div class="vc-title">Intake-to-Outcomes, Not Just S2P</div>
        <div class="vc-body">Zycus's I2O model connects how work enters procurement to how outcomes are delivered  with agentic AI orchestrating every step between. Gartner's 2026 MQ specifically cites this investment.</div>
      </div>
      <div class="value-card">
        <div class="vc-icon">&#x26A1;</div>
        <div class="vc-title">Agents in Production Today</div>
        <div class="vc-body">While most vendors are announcing agents, Zycus has named agents live with enterprise customers  including autonomous tail spend negotiation via Merlin ANA. Not a roadmap item.</div>
      </div>
      <div class="value-card">
        <div class="vc-icon">&#x1F512;</div>
        <div class="vc-title">Governance Built In</div>
        <div class="vc-body">Human override, policy guardrails, and full audit trails are native to the Merlin platform  not retrofit compliance. Autonomy without governance just creates new risk.</div>
      </div>
      <div class="value-card">
        <div class="vc-icon">&#x1F4D0;</div>
        <div class="vc-title">ERP-Agnostic by Design</div>
        <div class="vc-body">Full AI performance regardless of your ERP. No penalties for running Dynamics, Oracle, or Workday. Agents work on procurement data  not ERP adjacency.</div>
      </div>
    </div>
  </div>
</section>

<!-- ANALYST RECOGNITION -->
<section class="analyst-sec">
  <div class="inner">
    <div class="sec-label"><span class="sec-label-bar"></span>Recognised by Leading Analysts</div>
    <div class="analyst-grid">

      <div class="analyst-card">
        <div class="analyst-pill">Leader</div>
        <div class="analyst-name gartner-name">Gartner.</div>
        <div class="analyst-report-type">Magic Quadrant</div>
        <div class="analyst-report-desc">Source-to-Pay Suites 2026</div>
      </div>

      <div class="analyst-card">
        <div class="analyst-pill">Leader</div>
        <div class="analyst-name forrester-name">FORRESTER<sup>&#174;</sup></div>
        <div class="analyst-report-type">Wave</div>
        <div class="analyst-report-desc">Supplier Value Management Platform 2025</div>
      </div>

      <div class="analyst-card">
        <div class="analyst-pill">Leader</div>
        <div class="analyst-name idc-name">&#x2261;IDC</div>
        <div class="analyst-report-type">Market Scape</div>
        <div class="analyst-report-desc">AI-Enabled Source-to-Pay 2025</div>
      </div>

      <div class="analyst-card">
        <div class="analyst-pill">Leader</div>
        <div class="analyst-name gartner-name">Gartner.</div>
        <div class="analyst-report-type">Customer&#x2019;s Choice</div>
        <div class="analyst-report-desc">&#x201C;Voice of the Customer&#x201D; for Source-to-Pay Suites 2025</div>
      </div>

    </div>
  </div>
</section>

<!-- LEAD CAPTURE -->
<section class="lead-sec">
  <div class="lead-inner">
    <div>
      <div class="sec-label"><span class="sec-label-bar"></span>Get the Full Picture</div>
      <h2 class="sec-title">See How Zycus Merlin <em>Compares</em> to Your Current Stack</h2>
      <p class="lead-sub">Get the full vendor comparison delivered to your inbox  with detailed scoring, named vendor analysis, and a buyer's checklist for evaluating agentic AI procurement platforms.</p>
      <div class="lead-bullets">
        <div class="lead-bullet">12 evaluation parameters across 6 categories</div>
        <div class="lead-bullet">Named vendor scoring &amp; analyst citations</div>
        <div class="lead-bullet">Buyer's checklist for agentic AI procurement</div>
      </div>
    </div>
    <div class="lead-form">
      <h3>Get the Analysis</h3>
      <p class="form-helper">Complete below and receive the full vendor comparison.</p>
      <?php echo do_shortcode('[gravityform id="421" title="false" description="false" ajax="true"]'); ?>
      <p class="lead-form-legal">By submitting, you agree to Zycus's privacy policy. We will not share your data with third parties. You may unsubscribe at any time.</p>
    </div>
  </div>
</section>

<footer><div class="footer-inner"><div><strong>Disclaimer:</strong></br> Comparison based on Zycus analysis of publicly available product information, vendor materials, and industry commentary as of May, 2026. Capabilities of third-party platforms may have changed since publication. All third-party product names, trademarks, and brand names are the property of their respective owners and are used for identification and comparison purposes only; their use does not imply affiliation with or endorsement by those parties. Provided for informational purposes only.</div> </div>
</footer>


<script>
function showCategory(cat, e){
  document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));
  if(e&&e.currentTarget){e.currentTarget.classList.add('active');}
  document.querySelectorAll('.category-panel').forEach(p=>p.classList.remove('active'));
  document.getElementById('panel-'+cat).classList.add('active');
}
</script>
<?php get_footer(); ?>