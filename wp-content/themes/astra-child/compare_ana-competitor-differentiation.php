<?php
/*
Template Name: Compare Tail Spend Solutions
Description: Custom page template for Compare Tail Spend Solutions
*/
get_header();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width,initial-scale=1.0"/>
<title>Compare Tail Spend Solutions | Merlin ANA by Zycus</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=DM+Serif+Display:ital@0;1&display=swap" rel="stylesheet"/>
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
/* grid texture */
.hero::before{
  content:'';position:absolute;inset:0;
  background-image:
    linear-gradient(rgba(255,255,255,.04) 1px,transparent 1px),
    linear-gradient(90deg,rgba(255,255,255,.04) 1px,transparent 1px);
  background-size:48px 48px;pointer-events:none;
}
.hero-inner{max-width:1200px;margin:0 auto;padding:20px 40px 0;position:relative;z-index:1;}
.hero-left{max-width:680px;}
.hero-right{padding-top:8px;}
.hero h1{font-size:58px;font-weight:800;line-height:1.0;color:var(--white);margin-bottom:10px;letter-spacing:.0em;text-transform: capitalize;}
.hero h1 span{display:block;font-style:italic;font-weight:800;color:var(--light-blue);}
.hero-desc{font-size:16px;color:rgba(255,255,255,.72);line-height:1.65;margin:20px 0 28px;font-weight:400;}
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
.elementor-kit-24369 h2 {
    text-transform: inherit;
}

.cta-solid:hover{background:#0136af;color:#ffffff;border:2px solid #ffffff;}
.cta-ghost{background:transparent;border:2px solid rgba(255,255,255,.35);color:var(--white);font-size:15px;font-weight:700;padding:13px 28px;border-radius:50px;text-decoration:none;transition:border-color .15s,background .15s;}
.cta-ghost:hover{border-color:rgba(255,255,255,.7);background:rgba(255,255,255,.08);color:white;}
.hero-sub-badge{font-size:28px;font-weight:700;color:rgba(255,255,255,.80);letter-spacing:-.02em;margin-bottom:0;margin-top:10px;line-height:1.2;}
.hero-badge{display:inline-flex;align-items:center;gap:6px;background:rgba(0,200,160,.18);border:1px solid rgba(0,200,160,.35);color:#00F3FF;font-size:12px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:5px 14px;border-radius:100px;margin-bottom:16px;}



.sol-unified{background:var(--grey);border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:0 2px 16px rgba(26,62,212,.06);}
.sol-top{display:grid;grid-template-columns:1fr 260px;background:#1535cc;background-image:radial-gradient(ellipse 80% 100% at 0% 50%,rgba(42,90,245,.4),transparent);}
.sol-top-left{padding:28px 32px;}
.sol-top-right{border-left:1px solid rgba(255,255,255,.10);background:rgba(255,255,255,.10);padding:28px 28px;display:flex;flex-direction:column;justify-content:center;gap:14px;}
.sol-caps{display:grid;grid-template-columns:repeat(6,1fr);}
.sol-cap{display:flex;flex-direction:column;align-items:flex-start;gap:6px;padding:18px 16px;border-right:1px solid var(--border);border-top:1px solid var(--border);}
.sol-cap:last-child{border-right:none;}
.sol-cap-icon{font-size:20px;}
.sol-cap-t{font-size:11px;font-weight:700;color:var(--navy);line-height:1.35;}
.sol-cap-b{font-size:11px;color:var(--muted);line-height:1.45;}

/* SOLUTION SECTION */
.sol-sec{background:var(--white);padding:48px 0;border-bottom:1px solid var(--border);}
.inner{max-width:1200px;margin:0 auto;padding:0 40px;}
.sec-label{display:flex;align-items:center;gap:10px;font-size:11px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);margin-bottom:12px;}
.sec-label-bar{width:28px;height:2px;background:#2575fc;border-radius:1px;flex-shrink:0;}
.sec-title{    font-family: 'Inter', serif;
    font-size: 35px;
    color: #1a2140;
    line-height: 1.2;
    letter-spacing: -0.3px;
    padding-bottom: 10px;
    font-weight: 600;}
.sec-title em{font-style:italic;color:var(--blue);}
.sec-sub{font-size:16px;color:var(--muted);max-width:580px;line-height:1.65;margin-bottom:28px;}

/* ANA banner */
.ana-banner{border-radius:14px;overflow:hidden;display:grid;grid-template-columns:1fr 260px;border:1px solid var(--border);margin-bottom:48px;box-shadow:0 2px 16px rgba(26,62,212,.07);}
.sol-unified .cap-card:hover{background:rgba(255,255,255,.7);}
.ana-left{
  background:#1535cc;
  background-image:radial-gradient(ellipse 80% 100% at 0% 50%,rgba(42,90,245,.4),transparent);
  padding:26px 32px;
}
.ana-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(0,200,160,.15);border:1px solid rgba(0,200,160,.3);border-radius:5px;padding:4px 11px;font-size:10px;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:#00F3FF;margin-bottom:12px;}
.ana-title{font-size:19px;font-weight:800;color:var(--white);line-height:1.25;margin-bottom:8px;letter-spacing:-.01em;}
.ana-title em{font-style:italic;color:var(--teal2);}
.ana-desc{font-size:13px;color:rgba(255,255,255,.62);line-height:1.65;max-width:460px;}
.ana-right{background:var(--off);border-left:1px solid var(--border);padding:20px 24px;display:flex;flex-direction:column;justify-content:center;gap:12px;}
.astat{padding-bottom:14px;border-bottom:1px solid rgba(255,255,255,.15);}
.astat:last-child{padding-bottom:0;border-bottom:none;}
.astat-n{font-size:26px;font-weight:800;color:var(--white);line-height:1;margin-bottom:3px;letter-spacing:-.02em;}
.astat-l{font-size:11px;color:rgba(255,255,255,.65);line-height:1.45;}

/* capability cards */
.cap-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
.cap-card{border:1px solid var(--border);border-radius:12px;padding:18px 16px;background:var(--white);position:relative;overflow:hidden;transition:box-shadow .18s,transform .18s;}
.cap-card:hover{box-shadow:0 8px 24px rgba(26,62,212,.10);transform:translateY(-2px);}
.cap-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--blue),var(--teal));}
.cap-ico{width:30px;height:30px;background:#eff3ff;border-radius:7px;display:flex;align-items:center;justify-content:center;font-size:15px;margin-bottom:10px;}
.cap-t{font-size:12px;font-weight:700;color:var(--navy);margin-bottom:4px;}
.cap-b{font-size:11px;color:var(--muted);line-height:1.5;}

/* QUOTES */
.quotes-sec{background:var(--grey);border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:60px 0;}
.qgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px;}
.qcard{background:var(--white);border:1px solid var(--border);border-radius:12px;padding:26px 24px;display:flex;flex-direction:column;gap:14px;box-shadow:0 1px 4px rgba(26,62,212,.05);}
.qmark{font-family:'Inter',sans-serif ;font-size:40px;color:var(--blue);line-height:.75;opacity:.35;}
.qtext{font-size:13px;color:var(--text);line-height:1.68;flex:1;font-style:italic;}
.qline{border-top:1px solid var(--border);padding-top:12px;}
.qname{font-size:13px;font-weight:700;color:var(--navy);}
.qrole{font-size:11px;color:var(--muted);margin-top:2px;}

/* COMPARISON TABLE SECTION */
.cmp-sec{background:var(--white);padding:72px 0;border-bottom:1px solid var(--border);}
.cmp-header{margin-bottom:36px;}

.tscroll{overflow-x:auto;-webkit-overflow-scrolling:touch;border-radius:12px;border:1px solid var(--border);box-shadow:0 2px 12px rgba(26,62,212,.06);}
.ctable{width:100%;border-collapse:collapse;min-width:820px;}
.ctable thead tr{background:var(--navy);}
.ctable thead th{padding:14px 18px;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;color:rgba(255,255,255,.7);text-align:center;border-right:1px solid rgba(255,255,255,.08);}
.ctable thead th:first-child{text-align:left;color:rgba(255,255,255,.6);min-width:220px;border-right:1px solid rgba(255,255,255,.12);}
.ctable thead th.zc{color:#00F3FF;background:rgba(0,200,160,.12);}
.ctable tbody tr{border-bottom:1px solid var(--border);}
.ctable tbody tr:nth-child(even){background:#fafbff;}
.ctable tbody tr:last-child{border-bottom:none;}
.ctable tbody tr:hover td{background:#f0f4ff;}
.ctable td{padding:12px 18px;text-align:center;vertical-align:middle;border-right:1px solid var(--border);font-size:13px;}
.ctable td:last-child{border-right:none;}
.ctable td:first-child{text-align:left;color:var(--text);font-weight:500;border-right:1px solid var(--border);}
.ctable td.zc{background:rgba(0,200,160,.04);border-right:1px solid rgba(0,200,160,.15);}
.cgrow td{background:#eef2ff!important;font-size:10px;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:var(--navy)!important;text-align:left!important;padding:8px 18px;border-bottom:1px solid var(--border);}
/* cell values — match screenshot style */
.ynat{color:#16a34a;font-weight:600;display:inline-flex;align-items:center;gap:5px;}
.ynat::before{content:'\2705';font-size:13px;}
.xno{color:#dc2626;font-weight:500;display:inline-flex;align-items:center;gap:4px;font-size:12px;}
.part{color:#d97706;font-weight:500;display:inline-flex;align-items:center;gap:4px;font-size:12px;}
.ynat{color:#16a34a;font-weight:600;display:inline-flex;align-items:center;gap:4px;font-size:12px;}
.xno::before{content:'\274C';font-size:12px;}
.part{color:#d97706;font-weight:500;display:inline-flex;align-items:center;gap:5px;}
.part::before{content:'\26A0';font-size:12px;}
.tleg{display:flex;align-items:center;gap:20px;margin-top:14px;flex-wrap:wrap;}
.tli{display:flex;align-items:center;gap:6px;font-size:12px;color:var(--muted);}

/* Mobile scroll hint for comparison table */
.table-scroll-hint{
  display:none;
  font-size:11px;
  color:var(--muted);
  text-align:center;
  padding:10px 0 0;
  font-style:italic;
}
.table-scroll-hint::before{content:'\2190 ';color:var(--blue);}
.table-scroll-hint::after{content:' \2192';color:var(--blue);}
  footer { border-top: 1px solid var(--grey-200); padding: 32px 0; background: var(--grey-50); }
  .footer-inner {
    max-width: 1240px; margin: 0 auto; padding: 0 32px;
    display: flex;
    justify-content: center;
    color: var(--text-muted); font-size: 13px;
    gap: 16px; flex-wrap: wrap;
  }


/* H2H */
.h2h-sec{background:var(--grey);padding:72px 0;border-bottom:1px solid var(--border);}
.tabrow{display:flex;border-bottom:1px solid var(--border);margin-bottom:32px;overflow-x:auto;gap:0;}
.tbtn{padding:12px 22px;border:none;background:none;font-family:'Inter',sans-serif;font-size:13px;font-weight:600;color:var(--muted);cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-1px;white-space:nowrap;transition:color .15s,border-color .15s;}
.tbtn:hover{color:var(--navy);}
.tbtn.active{color:var(--navy);border-bottom-color:var(--blue);}
.tp{display:none;}
.tp.active{display:block;animation:fi .18s ease;}
@keyframes fi{from{opacity:0;transform:translateY(5px)}to{opacity:1;transform:none}}
.hcard{background:var(--white);border:1px solid var(--border);border-radius:14px;overflow:hidden;box-shadow:0 2px 12px rgba(26,62,212,.06);}
.hhead{
  background:#1535cc;
  background-image:radial-gradient(ellipse 60% 100% at 100% 50%,rgba(42,90,245,.35),transparent);
  padding:28px 32px;display:flex;align-items:flex-start;justify-content:space-between;gap:28px;
}
.hvs{display:flex;align-items:center;gap:10px;margin-bottom:12px;}
.hba{background:rgba(0,200,160,.18);border:1px solid rgba(0,200,160,.35);color:#00F3FF;font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:3px 9px;border-radius:4px;}
.hbc{background:rgba(239,68,68,.15);border:1px solid rgba(239,68,68,.25);color:#fca5a5;font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:3px 9px;border-radius:4px;}
.hvs-sep{font-size:10px;font-weight:700;color:rgba(255,255,255,.3);letter-spacing:.1em;}
.hhl{font-size:21px;font-weight:800;color:var(--white);line-height:1.25;margin-bottom:8px;letter-spacing:-.01em;}
.hhl em{font-style:italic;color:var(--teal2);}
.hdesc{font-size:13px;color:rgba(255,255,255,.58);line-height:1.65;max-width:500px;}
.hpills{display:flex;flex-direction:column;gap:7px;flex-shrink:0;min-width:170px;padding-top:2px;}
.hpill{background:rgba(0,200,160,.10);border:1px solid rgba(0,200,160,.2);border-radius:5px;padding:7px 12px;font-size:11px;font-weight:600;color:#00F3FF;display:flex;align-items:center;gap:5px;}
.hpill::before{content:'\2713';font-weight:900;}
.hbody{padding:24px 32px;display:flex;flex-direction:column;gap:22px;}
.htable{width:100%;border-collapse:collapse;font-size:13px;border-radius:8px;overflow:hidden;border:1px solid var(--border);}
.htable thead tr{background:var(--navy);}
.htable th{padding:10px 15px;font-size:11px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:rgba(255,255,255,.65);text-align:center;}
.htable th:first-child{text-align:left;min-width:260px;}
.htable th:last-child{color:#00F3FF;}
.htable tbody tr{border-bottom:1px solid var(--border);}
.htable tbody tr:nth-child(even){background:#fafbff;}
.htable tbody tr:last-child{border-bottom:none;}
.htable td{padding:10px 15px;vertical-align:middle;text-align:center;}
.htable td:first-child{text-align:left;color:var(--text);font-weight:500;}
.wgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;}
.wc{background:var(--grey);border:1px solid var(--border);border-radius:10px;padding:16px;}
.wn{font-size:10px;font-weight:800;color:var(--blue);letter-spacing:.1em;margin-bottom:5px;}
.wt{font-size:12px;font-weight:700;color:var(--navy);margin-bottom:4px;line-height:1.35;}
.wb{font-size:11px;color:var(--muted);line-height:1.55;}

/* ANALYST BAR */
.abar{background:var(--navy);padding:40px 0;}
.abar-inner{max-width:1200px;margin:0 auto;padding:0 40px;display:flex;align-items:center;gap:40px;flex-wrap:wrap;}
.abar-lbl{flex-shrink:0;}
.albl-t{font-size:10px;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.38);margin-bottom:4px;}
.albl-m{font-size:18px;font-weight:700;color:var(--white);}
.asep{width:1px;height:44px;background:rgba(255,255,255,.12);flex-shrink:0;}
.abadges{display:flex;gap:14px;flex-wrap:wrap;flex:1;}
.ab{background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.09);border-radius:8px;padding:12px 16px;min-width:165px;}
.ab-f{font-size:10px;font-weight:700;color:#00F3FF;letter-spacing:.06em;margin-bottom:3px;}
.ab-r{font-size:12px;font-weight:600;color:var(--white);line-height:1.3;}
.ab-y{font-size:10px;color:rgba(255,255,255,.3);margin-top:3px;}


/* ANALYST SECTION */
.analyst-sec{background:#eef2f7;padding:56px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);}
.analyst-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:28px;}
.analyst-card{background:var(--white);border:1px solid #dde3f0;border-radius:14px;padding:28px 24px;display:flex;flex-direction:column;align-items:center;text-align:center;gap:10px;box-shadow:0 1px 4px rgba(26,62,212,.05);}
.analyst-pill{background:#2575fc;color:var(--white);font-size:11px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;padding:5px 16px;border-radius:100px;margin-bottom:4px;}
.analyst-name{font-weight:900;line-height:1;letter-spacing:-.01em;}
.gartner-name{font-size:32px;color:var(--navy);}
.forrester-name{font-size:22px;color:var(--text);letter-spacing:.02em;font-weight:700;}
.idc-name{font-size:30px;color:var(--text);font-weight:800;letter-spacing:-.02em;}
.analyst-report-type{font-size:12px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:#2575fc;}
.analyst-report-desc{font-size:14px;color:var(--muted);line-height:1.45;}

/* FIT */
.fit-sec{background:var(--white);border-bottom:1px solid var(--border);padding:72px 0;}
.fgrid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;}
.fc{border:1px solid var(--border);border-radius:12px;padding:22px 20px;display:flex;gap:14px;align-items:flex-start;transition:box-shadow .18s;}
.fc:hover{box-shadow:0 6px 20px rgba(26,62,212,.09);}
.fi{width:38px;height:38px;flex-shrink:0;background:#eff3ff;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:18px;}
.ft{font-size:13px;font-weight:700;color:var(--navy);margin-bottom:4px;}
.fb{font-size:12px;color:var(--muted);line-height:1.55;}

/* CTA */
.cta-sec{
  background:#1535cc;
  background-image:radial-gradient(ellipse 70% 100% at 100% 50%,#2a5af5,transparent);
  padding:72px 0;
}
.cta-inner{max-width:1200px;margin:0 auto;padding:0 40px;display:grid;grid-template-columns:1fr auto;gap:48px;align-items:center;}
.cta-l h2{font-size:36px;font-weight:800;color:var(--white);line-height:1.2;margin-bottom:10px;letter-spacing:-.01em;}
.cta-l h2 em{font-style:italic;color:#00F3FF;}
.cta-l p{font-size:15px;color:rgba(255,255,255,.65);max-width:440px;line-height:1.65;}
.cta-r{display:flex;flex-direction:column;gap:10px;align-items:flex-end;}

/* ─────────────────────────────────────────────────
   RESPONSIVE BREAKPOINTS
   ── 1024px: large tablet / small desktop
   ── 768px:  tablet portrait
   ── 640px:  mobile (single column enforced)
   ── 380px:  small mobile fine-tuning
   ───────────────────────────────────────────────── */

/* ── LARGE TABLET (≤1024px) ── */
@media(max-width:1024px){
  .bc-inner{padding:60px 32px 10px;}
  .hero-inner{padding:20px 32px 0;}
  .hero{padding-bottom:48px;}
  .hero h1{font-size:46px;}
  .hero-sub-badge{font-size:24px;}

  .inner{padding:0 32px;}
  .sec-title{font-size:30px;}

  .sol-sec{padding:40px 0;}
  .cmp-sec,.sol-sec,.fit-sec,.h2h-sec,.cta-sec,.analyst-sec{padding-top:56px;padding-bottom:56px;}

  /* Solution top — stack stats below */
  .sol-top{grid-template-columns:1fr;}
  .sol-top-right{
    border-left:none;
    border-top:1px solid rgba(255,255,255,.10);
    flex-direction:row;
    flex-wrap:wrap;
    gap:20px;
  }
  .astat{
    flex:1;
    min-width:140px;
    padding-bottom:0;
    border-bottom:none;
  }

  /* Capabilities — 6 to 3 cols */
  .sol-caps{grid-template-columns:repeat(3,1fr);}
  .sol-cap:nth-child(3n){border-right:none;}
  .sol-cap:nth-child(n+4){border-top:1px solid var(--border);}

  /* ANA banner — stack */
  .ana-banner{grid-template-columns:1fr;}
  .ana-right{border-left:none;border-top:1px solid var(--border);}

  /* Other grids — 2 cols at this breakpoint */
  .cap-grid{grid-template-columns:repeat(2,1fr);}
  .qgrid{grid-template-columns:repeat(2,1fr);}
  .fgrid{grid-template-columns:repeat(2,1fr);}
  .wgrid{grid-template-columns:repeat(2,1fr);}
  .analyst-grid{grid-template-columns:repeat(2,1fr);}

  /* CTA stack */
  .cta-inner{
    grid-template-columns:1fr;
    gap:24px;
    padding:0 32px;
  }
  .cta-r{
    align-items:flex-start;
    flex-direction:row;
    flex-wrap:wrap;
  }
  .cta-l h2{font-size:30px;}

  /* H2H card */
  .hhead{flex-direction:column;}
  .hpills{flex-direction:row;flex-wrap:wrap;min-width:auto;}

  /* Analyst bar */
  .abar-inner{padding:0 32px;}
}

/* ── TABLET / MOBILE — SINGLE COLUMN FOR ALL CARDS (≤768px) ── */
@media(max-width:768px){
  .bc-inner{padding:50px 24px 8px;}
  .hero-inner{padding:14px 24px 0;}
  .hero{padding-bottom:40px;}
  .hero h1{font-size:38px;}
  .hero-sub-badge{font-size:20px;}
  .hero-desc{font-size:15px;margin:16px 0 22px;}

  .inner{padding:0 24px;}
  .sec-title{font-size:26px;}

  /* ALL CARD GRIDS — single column from tablet down */
  .sol-caps{grid-template-columns:1fr !important;}
  .sol-cap{
    border-right:none !important;
    border-top:1px solid var(--border) !important;
    padding:18px 22px;
  }
  .cap-grid{grid-template-columns:1fr !important;}
  .qgrid{grid-template-columns:1fr !important;}
  .fgrid{grid-template-columns:1fr !important;}
  .wgrid{grid-template-columns:1fr !important;}
  .analyst-grid{grid-template-columns:1fr !important;}

  /* Stats — keep horizontal flex but tighten */
  .sol-top-right{padding:22px 24px;gap:14px;}
  .astat-n{font-size:22px;}

  .cmp-sec,.sol-sec,.fit-sec,.h2h-sec,.cta-sec,.analyst-sec{padding-top:48px;padding-bottom:48px;}

  /* Analyst section */
  .analyst-card{padding:22px 18px;}
  .gartner-name{font-size:28px;}
  .idc-name{font-size:26px;}
  .forrester-name{font-size:20px;}

  /* CTA */
  .cta-inner{padding:0 24px;}
  .cta-l h2{font-size:26px;}
  .abar-inner{padding:0 24px;}
}

/* ── MOBILE — SINGLE COLUMN ENFORCED (≤640px) ── */
@media(max-width:640px){
  /* Breadcrumb */
  .bc-inner{
    padding:46px 16px 6px;
    font-size:10px;
    gap:4px;
  }

  /* Hero */
  .hero{padding-bottom:36px;}
  .hero-inner{padding:10px 16px 0;}
  .hero-badge{font-size:11px;padding:4px 12px;margin-bottom:14px;}
  .hero h1{font-size:30px;line-height:1.05;margin-bottom:8px;}
  .hero-sub-badge{font-size:17px;margin-top:8px;line-height:1.3;}
  .hero-desc{font-size:14px;line-height:1.6;margin:14px 0 20px;}

  /* Hero CTA buttons — full width, stacked */
  .hero-ctarow{
    flex-direction:column;
    align-items:stretch;
    width:100%;
    gap:10px;
  }
  .cta-solid,.cta-ghost{
    justify-content:center;
    text-align:center;
    width:100%;
    padding:13px 20px;
    font-size:14px;
  }

  /* Inner */
  .inner{padding:0 16px;}
  .sec-title{font-size:22px;}
  .sec-sub{font-size:14px;}
  .sec-label{font-size:10px;}

  /* Solution top */
  .sol-top-left{padding:22px 20px;}
  .ana-title{font-size:17px;}
  .ana-desc{font-size:12.5px;}

  /* Stats — single column */
  .sol-top-right{
    flex-direction:column;
    align-items:stretch;
    padding:20px;
    gap:16px;
  }
  .astat{
    min-width:0;
    width:100%;
    padding-bottom:14px;
    border-bottom:1px solid rgba(255,255,255,.15);
  }
  .astat:last-child{padding-bottom:0;border-bottom:none;}

  /* Capabilities — already 1 col from 768px, just refine padding */
  .sol-cap{padding:16px 20px;}

  /* Analyst grid gap tweak */
  .analyst-grid{gap:12px;}

  /* Comparison table — show scroll hint */
  .table-scroll-hint{display:block;}
  .ctable{min-width:760px;}
  .ctable thead th{padding:12px 14px;font-size:10px;}
  .ctable thead th:first-child{min-width:180px;}
  .ctable td{padding:11px 14px;font-size:12px;}
  .cgrow td{padding:7px 14px;font-size:9.5px;}
  .tleg{gap:14px;margin-top:12px;}

  /* Sections */
  .cmp-sec,.sol-sec,.fit-sec,.h2h-sec,.cta-sec,.analyst-sec{
    padding-top:40px;
    padding-bottom:40px;
  }

  /* Analyst card */
  .analyst-card{padding:24px 20px;}

  /* CTA section */
  .cta-sec{padding:48px 0;}
  .cta-inner{
    padding:0 16px;
    gap:20px;
  }
  .cta-l h2{font-size:24px;}
  .cta-l p{font-size:14px;}
  .cta-r{
    flex-direction:column;
    align-items:stretch;
    width:100%;
    gap:10px;
  }
  /* CTA solid in dark CTA section reads better as primary */
  .cta-r .cta-solid,.cta-r .cta-ghost{
    width:100%;
    justify-content:center;
    text-align:center;
  }

  /* Tab buttons (if used) */
  .tbtn{font-size:12px;padding:9px 12px;}

  /* H2H card */
  .hhead{padding:22px 20px;gap:16px;}
  .hbody{padding:20px;}
  .hhl{font-size:18px;}
  .hpill{font-size:10px;padding:6px 10px;}

  /* Analyst bar */
  .abar{padding:32px 0;}
  .abar-inner{padding:0 16px;gap:20px;flex-direction:column;align-items:flex-start;}
  .asep{display:none;}
}

/* ── SMALL MOBILE (≤380px) ── */
@media(max-width:380px){
  .bc-inner{padding-left:14px;padding-right:14px;}
  .hero-inner{padding-left:14px;padding-right:14px;}
  .inner{padding-left:14px;padding-right:14px;}
  .cta-inner{padding-left:14px;padding-right:14px;}

  .hero h1{font-size:26px;}
  .hero-sub-badge{font-size:15px;}
  .sec-title{font-size:20px;}
  .cta-l h2{font-size:21px;}
  .astat-n{font-size:20px;}
  .gartner-name{font-size:24px;}
  .idc-name{font-size:22px;}
  .forrester-name{font-size:18px;}
}
</style>
</head>
<body>

<!-- HERO -->
<section class="hero">
  <nav class="bc"><div class="bc-inner"><a href="https://www.zycus.com/">Home</a><span class="bc-sep">&#x203A;</span><a href="/compare">Compare</a><span class="bc-sep">&#x203A;</span><span>Tail Spend Solutions</span></div></nav>
  <div class="hero-inner">
    <div class="hero-left">
      <div class="hero-badge">Tail Spend Solution Analysis</div>
      <h1>The #1 Agentic AI Solution<br>for Procurement<br><span>Tail Spend</span></h1>
      <p class="hero-sub-badge">Zycus Merlin ANA vs Other Tail Spend Management Tools</p>
      <p class="hero-desc">Tail spend is too scattered to negotiate manually  Zycus Merlin ANA (Autonomous Negotiation Agent) changes that, autonomously handling price, terms, and discounts across every low-value transaction within your defined guardrails.</p>
      <div class="hero-ctarow" style="margin-top:18px;">
        <a href="https://staging.zycus.com/request-a-demo" class="cta-solid">Request a Demo</a>
        <a href="#comparison" class="cta-ghost">See Comparison &#x2193;</a>
      </div>
    </div>
  </div>
</section>

<!-- MERLIN ANA SOLUTION -->
<section class="sol-sec">
  <div class="inner">
    <div class="sec-label"><span class="sec-label-bar"></span>The Solution</div>
    <div class="sol-unified">
      <div class="sol-top">
        <div class="sol-top-left">
          <div class="ana-tag">&#x2756; Merlin ANA</div>
          <div class="ana-title">Autonomous Negotiation Agent</div>
          <p class="ana-desc">Zycus Merlin ANA is purpose-built for tail spend  automating the full tactical sourcing process from PR to award. It negotiates price, payment terms, warranties, and discounts autonomously, handling high-volume, low-value tail spend within guardrails and reclaiming millions in value your team never had time to capture.</p>
        </div>
        <div class="sol-top-right">
          <div class="astat"><div class="astat-n">3&#x2013;5%</div><div class="astat-l">Average Savings on Tail Spend</div></div>
          <div class="astat"><div class="astat-n">72%</div><div class="astat-l">Faster Cycle Time, RFQ to Award</div></div>
          <div class="astat"><div class="astat-n">100%</div><div class="astat-l">Compliant — AI Operates Within Guardrails</div></div>
        </div>
      </div>
      <div class="sol-caps">
        <div class="sol-cap"><div class="sol-cap-icon">&#x26A1;</div><div class="sol-cap-t">Price &amp; Non-Price Negotiation</div><div class="sol-cap-b">Negotiates price, terms, warranties, and discounts simultaneously</div></div>
        <div class="sol-cap"><div class="sol-cap-icon">&#x1F9E0;</div><div class="sol-cap-t">Adaptive, Context-Aware Strategy</div><div class="sol-cap-b">Adjusts negotiation tactics using real-time market data and supplier behavior</div></div>
        <div class="sol-cap"><div class="sol-cap-icon">&#x1F6E1;</div><div class="sol-cap-t">Guardrail-First Governance</div><div class="sol-cap-b">Every negotiation runs within your defined thresholds and approval rules</div></div>
        <div class="sol-cap"><div class="sol-cap-icon">&#x1F30D;</div><div class="sol-cap-t">Multi-Geography Scale</div><div class="sol-cap-b">Operates across categories, geographies, and supplier tiers simultaneously</div></div>
        <div class="sol-cap"><div class="sol-cap-icon">&#x1F4C4;</div><div class="sol-cap-t">Real-Time Audit Trail</div><div class="sol-cap-b">Every accepted price, rejected quote, and supplier action logged automatically</div></div>
        <div class="sol-cap"><div class="sol-cap-icon">&#x1F504;</div><div class="sol-cap-t">End-to-End Automation</div><div class="sol-cap-b">From supplier engagement to award  zero manual touch required</div></div>
      </div>
    </div>
  </div>
</section>



<!-- FULL COMPARISON TABLE -->
<section class="cmp-sec" id="comparison">
  <div class="inner">
    <div class="sec-label"><span class="sec-label-bar"></span>Head-to-Head Comparison</div>
    <h2 class="sec-title">Zycus Merlin ANA vs. Alternatives</h2>
    <div class="tscroll">
      <table class="ctable">
        <thead><tr>
          <th>Capability</th>
          <th class="zc">Merlin ANA</th>
          <th>Fairmarkit</th><th>Pactum</th><th>Globality</th><th>Simfoni</th><th>Keelvar</th>
        </tr></thead>
        
        <tbody>
          <!-- CORE NEGOTIATION -->
          <tr class="cgrow"><td colspan="7">Core Negotiation</td></tr>
          <tr>
            <td>Fully autonomous price negotiation (no human required)</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial  bid competition, limited iterative negotiation</span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="part">Partial  bid optimization, not conversational</span></td>
          </tr>
          <tr>
            <td>Negotiates non-price parameters (payment terms, warranties, discounts)</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="xno"></span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
          </tr>
          <tr>
            <td>Handles unstructured, ad-hoc spend without pre-defined templates</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="part">Partial  requires scoping</span></td>
            <td><span class="xno"></span></td>
            <td><span class="part">Partial  stronger on structured categories</span></td>
          </tr>
          <tr>
            <td>Agentic multi-agent workflow (intake &#x2192; negotiation &#x2192; contract &#x2192; PO &#x2192; AP)</td>
            <td class="zc"><span class="ynat">Native  same platform</span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
          </tr>

          <!-- INTAKE & WORKFLOW -->
          <tr class="cgrow"><td colspan="7">Intake &amp; Workflow</td></tr>
          <tr>
            <td>Procurement intake (Teams / Slack / conversational)</td>
            <td class="zc"><span class="ynat">Native</span></td>
            <td><span class="part">Partial  Intake module available</span></td>
            <td><span class="xno"></span></td>
            <td><span class="part">Partial  Glo conversational intake</span></td>
            <td><span class="xno"></span></td>
            <td><span class="part">Partial  Kai handles intake routing</span></td>
          </tr>
          <tr>
            <td>Policy-based routing &amp; compliance enforcement</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
          </tr>
          <tr>
            <td>Human-in-the-middle guardrails &amp; approval controls</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="ynat">Yes</span></td>
          </tr>

          <!-- PLATFORM & INTEGRATION -->
          <tr class="cgrow"><td colspan="7">Platform &amp; Integration</td></tr>
          <tr>
            <td>Native S2P suite - negotiation outcome flows to contract, PO &amp; AP without integration</td>
            <td class="zc"><span class="ynat">Native  same platform</span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"> </span></td>
            <td><span class="xno"> </span></td>
          </tr>
          <tr>
            <td>Spend analytics &amp; classification</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="xno"></span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="ynat">Yes  core strength</span></td>
            <td><span class="xno"></span></td>
          </tr>
          <tr>
            <td>Supplier risk integration (D&amp;B, third-party risk data)</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="xno"></span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="xno"></span></td>
            <td><span class="xno"></span></td>
          </tr>

          <!-- GOVERNANCE & COMPLIANCE -->
          <tr class="cgrow"><td colspan="7">Governance &amp; Compliance</td></tr>
          <tr>
            <td>Real-time negotiation audit trail</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
          </tr>
          <tr>
            <td>EMEA / APAC governance &amp; ethics controls</td>
            <td class="zc"><span class="ynat">Yes</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
            <td><span class="part">Partial</span></td>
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
</section>



<!-- ANALYST BAR -->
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



<!-- CTA -->
<section class="cta-sec">
  <div class="cta-inner">
    <div class="cta-l"><h2>Start negotiating your tail spend <em>automatically.</em></h2><p>See how Merlin ANA handles the spend your team never has time for  autonomously, at scale, within your guardrails.</p></div>
    <div class="cta-r"><a href="https://staging.zycus.com/request-a-demo" class="cta-solid">Request a Demo</a><a href="https://staging.zycus.com/solution/merlin-ana" class="cta-ghost">See Merlin ANA in Action</a></div>
  </div>
</section>


<footer><div class="footer-inner"><div><strong>Disclaimer:</strong></br> Comparison based on Zycus analysis of publicly available product information, vendor materials, and industry commentary as of May, 2026. Capabilities of third-party platforms may have changed since publication. All third-party product names, trademarks, and brand names are the property of their respective owners and are used for identification and comparison purposes only; their use does not imply affiliation with or endorsement by those parties. Provided for informational purposes only.</div> </div></footer>
<script>
function sw(e,id){document.querySelectorAll('.tbtn').forEach(b=>b.classList.remove('active'));document.querySelectorAll('.tp').forEach(p=>p.classList.remove('active'));e.currentTarget.classList.add('active');document.getElementById('tab-'+id).classList.add('active');}
</script>
<?php get_footer(); ?>
