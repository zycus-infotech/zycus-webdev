<?php
/*
Template Name: End-To-End P2P Platform
Description: Custom page template for displaying the PEP Trend Report
*/
get_header(); // This includes the header.php file
?>

<!-- GA4 (replace G-XXXXXXX with your tracking ID) -->


<style>
:root{
  --blue-288:#002D72; --blue-293:#003DA5; --blue-639:#0095C8; --teal-3265:#00C7B1;
  --green:#10b981; --orange:#f59e0b; --red:#ef4444;
  --bg:#f7f9fc; --text:#0b1220; --muted:#5b6b86; --border:rgba(0,0,0,.08);
  --shadow:0 14px 40px rgba(0,0,0,.12); --radius:18px; --container:1180px;
}
*{box-sizing:border-box; margin:0; padding:0}
html,body{margin:0; padding:0}
body{font-family:"Open Sans",system-ui,-apple-system,Segoe UI,Roboto,Helvetica,Arial,sans-serif;color:var(--text);background:var(--bg);line-height:1.6}
a{color:var(--blue-293);text-decoration:none}
.container{max-width:var(--container);margin:0 auto;padding:0 20px}

/* HERO */
.hero{background:#fff;padding:40px 0 60px;position:relative;overflow:hidden}
.hero::before{content:'';position:absolute;top:0;right:0;width:50%;height:100%;background:linear-gradient(135deg,rgba(0,199,177,.03),rgba(0,61,165,.05));z-index:0}
.hero-wrap{display:grid;grid-template-columns:1.15fr 1fr;gap:50px;align-items:start;position:relative;z-index:1}

/* Badges & Trust Signals */
.badge{display:inline-flex;gap:8px;align-items:center;font-weight:800;font-size:13px;color:var(--blue-293);
  background:linear-gradient(135deg,rgba(0,199,177,.12),rgba(0,61,165,.12));padding:7px 14px;border-radius:999px;margin-bottom:12px;border:1px solid rgba(0,61,165,.15)}
.badge-icon{width:16px;height:16px;border-radius:4px;background:linear-gradient(135deg,var(--teal-3265),var(--blue-639))}

/* Headlines */
h1{font-size:clamp(42px,5.5vw,62px);line-height:1.1;margin:.3em 0 .25em;font-weight:900;letter-spacing:-.02em;color:#0a1628}
.h1-accent{background:linear-gradient(90deg,var(--blue-293),var(--blue-639) 50%,var(--teal-3265));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;display:inline-block}
.subhead{font-size:21px;color:#2d4461;line-height:1.5;margin:0 0 20px;font-weight:400}
.subhead strong{font-weight:700;color:#1a2f4d}

/* Trust Line */
.trust-line{display:flex;align-items:center;gap:16px;margin:18px 0 24px;flex-wrap:wrap}
.trust-item{display:flex;align-items:center;gap:8px;font-size:15px;font-weight:700;color:#1e3a5f}
.star{color:#f59e0b}
.checkmark{color:var(--green);font-weight:900}

/* Pain Points */
.pain-points{background:linear-gradient(135deg,#fff5f5,#fef2f2);border:1px solid rgba(239,68,68,.15);border-radius:14px;padding:18px 20px;margin:24px 0}
.pain-points h3{font-size:16px;font-weight:800;color:#991b1b;margin:0 0 10px;display:flex;align-items:center;gap:8px}
.pain-list{display:grid;gap:8px;list-style:none}
.pain-list li{display:flex;align-items:start;gap:10px;color:#7f1d1d;font-size:15px;font-weight:600}
.pain-list li::before{content:'✗';color:var(--red);font-weight:900;margin-top:2px}

/* Benefits */
.benefits{display:grid;gap:12px;margin:26px 0}
.benefit{display:flex;align-items:start;gap:12px;background:#fff;border:1px solid var(--border);border-radius:12px;padding:14px 16px;transition:all .2s}
.benefit:hover{box-shadow:0 8px 20px rgba(0,61,165,.08);transform:translateX(4px)}
.benefit-icon{width:28px;height:28px;border-radius:8px;background:linear-gradient(135deg,var(--green),var(--teal-3265));display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;flex-shrink:0;margin-top:2px}
.benefit-text{flex:1}
.benefit-text strong{display:block;font-size:16px;font-weight:800;color:#1a2f4d;margin-bottom:2px}
.benefit-text span{font-size:14px;color:var(--muted)}

/* FORM CARD */
.card{background:#fff;border:2px solid var(--blue-293);border-radius:var(--radius);box-shadow:0 20px 50px rgba(0,61,165,.15);padding:26px;position:sticky;top:20px}
.card-header{text-align:center;margin-bottom:20px}
.card h3{font-size:24px;margin:0 0 8px;font-weight:900;color:#0a1628}
.card-value{font-size:15px;color:var(--muted);margin:0 0 6px}
.card-rating{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;color:#1e3a5f;background:linear-gradient(135deg,rgba(245,158,11,.1),rgba(16,185,129,.1));padding:6px 12px;border-radius:999px;margin-top:8px}

/* Form Fields */
.field{display:grid;gap:7px;margin:16px 0}
.field label{font-size:13px;font-weight:800;color:#1e3a5f;text-transform:uppercase;letter-spacing:.03em}
.field label .required{color:var(--red)}
.input{border:2px solid #e1e8f0;border-radius:12px;padding:13px 16px;font-size:15px;outline:none;transition:all .2s;font-family:inherit;width:100%}
.input:focus{border-color:var(--blue-639);box-shadow:0 0 0 4px rgba(0,149,200,.12)}
select.input{appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath fill='%23003DA5' d='M6 8L0 0h12z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 14px center;padding-right:40px}

/* CTA Buttons */
.btn{appearance:none;border:0;cursor:pointer;font-weight:800;font-size:16px;border-radius:14px;padding:16px 28px;transition:all .15s;width:100%;display:inline-flex;align-items:center;justify-content:center;gap:10px;font-family:inherit}
.btn:active{transform:translateY(1px)}
.btn-primary{background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;box-shadow:0 12px 28px rgba(0,61,165,.3);margin-top:6px}
.btn-primary:hover{box-shadow:0 16px 36px rgba(0,61,165,.38);transform:translateY(-2px)}
.btn-secondary{background:#fff;border:2px solid var(--blue-293);color:var(--blue-293);margin-top:10px}
.btn-secondary:hover{background:rgba(0,61,165,.04)}

.helper{font-size:12px;color:var(--muted);margin-top:10px;text-align:center;line-height:1.5}
.helper a{color:var(--blue-293);text-decoration:underline}

/* LOGOS */
.logostrip{background:#fff;border-top:1px solid var(--border);border-bottom:1px solid var(--border);padding:24px 0}
.logos-header{text-align:center;font-size:13px;font-weight:800;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin-bottom:16px}
.logos{display:flex;gap:42px;align-items:center;justify-content:center;flex-wrap:wrap}
.logos img{height:32px;max-width:140px;object-fit:contain;filter:grayscale(100%) contrast(.7) opacity(.85);transition:all .3s}
.logos img:hover{filter:grayscale(0%) contrast(1) opacity(1)}

/* Sections */
section{padding:70px 0}
.section-title{font-size:clamp(32px,4vw,44px);font-weight:900;margin:0 0 14px;color:#0a1628}
.section-sub{color:var(--muted);font-size:18px;max-width:740px;margin-bottom:32px}

/* Stats Grid */
.stats{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;margin:40px 0}
.stat{background:#fff;border:1px solid var(--border);border-radius:16px;padding:24px;text-align:center;transition:all .2s}
.stat:hover{box-shadow:0 12px 30px rgba(0,61,165,.1);transform:translateY(-4px)}
.stat-number{font-size:42px;font-weight:900;background:linear-gradient(135deg,var(--blue-293),var(--teal-3265));-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;display:block;margin-bottom:6px}
.stat-label{font-size:15px;color:var(--muted);font-weight:600}

/* Features Grid */
.features{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:40px}
.feature{background:#fff;border:1px solid var(--border);border-radius:16px;padding:26px;transition:all .2s}
.feature:hover{box-shadow:0 12px 30px rgba(0,61,165,.1);transform:translateY(-4px)}
.feature-icon{width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,var(--teal-3265),var(--blue-639));box-shadow:0 8px 20px rgba(0,149,200,.25);margin-bottom:16px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:24px;font-weight:900}
.feature h4{margin:0 0 8px;font-size:19px;font-weight:800;color:#1a2f4d}
.feature p{margin:0;color:var(--muted);font-size:15px;line-height:1.6}

/* Comparison Table */
.comparison{background:#fff;border:1px solid var(--border);border-radius:18px;overflow:hidden;margin-top:40px}
.comparison-header{background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;padding:20px 30px;text-align:center}
.comparison-header h3{font-size:24px;margin:0;font-weight:900; color:#ffffff}
.comparison-table{display:grid;grid-template-columns:1fr 1fr 1fr;border-top:1px solid var(--border)}
.comparison-col{padding:24px;border-right:1px solid var(--border)}
.comparison-col:last-child{border-right:0}
.comparison-col.highlight{background:linear-gradient(135deg,rgba(0,199,177,.05),rgba(0,61,165,.05))}
.col-header{font-size:18px;font-weight:800;text-align:center;margin-bottom:20px;color:#1a2f4d}
.comparison-row{padding:12px 0;border-bottom:1px solid rgba(0,0,0,.04);font-size:15px;color:#2d4461;min-height:50px;display:flex;align-items:center}
.comparison-row:last-child{border-bottom:0}
.check{color:var(--green);font-weight:900;font-size:18px}
.cross{color:var(--red);font-weight:900;font-size:18px}

/* Case Study */
.case{background:#fff;border:2px solid var(--border);border-radius:20px;padding:40px;display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:center;margin-top:40px}
.case-content h3{font-size:28px;font-weight:900;margin:0 0 12px;color:#0a1628}
.case-quote{font-size:18px;font-style:italic;color:#2d4461;margin:16px 0;line-height:1.6;padding-left:20px;border-left:4px solid var(--blue-639)}
.case-author{font-size:14px;font-weight:700;color:#1e3a5f;margin-top:8px}
.case-kpis{display:grid;gap:14px;margin-top:20px}
.kpi{display:flex;align-items:center;gap:12px;background:linear-gradient(135deg,rgba(16,185,129,.1),rgba(0,199,177,.1));border:1px solid rgba(16,185,129,.2);border-radius:12px;padding:14px 18px}
.kpi-icon{font-size:24px}
.kpi-text{flex:1}
.kpi-number{font-size:24px;font-weight:900;color:var(--green);display:block}
.kpi-label{font-size:13px;color:#065f46;font-weight:600}

/* CTA Section */
.cta-section{background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;border-radius:20px;padding:60px 40px;text-align:center;margin-top:60px}
.cta-section h2{font-size:42px;margin:0 0 16px;font-weight:900;color:#fff}
.cta-section p{font-size:20px;opacity:.95;margin-bottom:32px}
.cta-buttons{display:flex;gap:16px;justify-content:center;flex-wrap:wrap}
.btn-white{background:#fff;color:var(--blue-293);border:0;box-shadow:0 12px 28px rgba(0,0,0,.2)}
.btn-white:hover{transform:translateY(-3px);box-shadow:0 16px 36px rgba(0,0,0,.3)}
.btn-outline-white{background:transparent;border:2px solid #fff;color:#fff}
.btn-outline-white:hover{background:rgba(255,255,255,.1)}

/* Footer */
footer{padding:40px 0;color:#4b5a73;border-top:1px solid var(--border);margin-top:60px}
.foot{display:flex;align-items:flex-start;justify-content:space-between;gap:40px;flex-wrap:wrap}
.brand{display:flex;align-items:center;gap:12px;font-weight:900;font-size:20px;color:var(--blue-293)}
.brand-dot{width:20px;height:20px;border-radius:6px;background:linear-gradient(135deg,var(--teal-3265),var(--blue-293))}
.foot-links{display:flex;gap:24px;flex-wrap:wrap}
.foot-links a{color:#4b5a73;font-size:14px;font-weight:600}
.foot-links a:hover{color:var(--blue-293)}
.small{max-width:820px;font-size:12px;color:#6b7a8f;line-height:1.6;margin-top:20px}

/* Floating CTA Bar */
.floating-cta{position:fixed;top:0;left:0;right:0;z-index:1000;background:linear-gradient(135deg,var(--blue-293),var(--blue-639));box-shadow:0 4px 20px rgba(0,0,0,.2);padding:12px 0;transform:translateY(-100%);transition:transform .3s ease;display:none}
.floating-cta.visible{display:block;transform:translateY(0)}
.floating-cta-content{max-width:var(--container);margin:0 auto;padding:0 20px;display:flex;align-items:center;justify-content:space-between;gap:20px}
.floating-cta-text{color:#fff;font-size:16px;font-weight:700}
.floating-cta-text span{opacity:.9;font-size:14px;font-weight:400;margin-left:8px}
.floating-cta-buttons{display:flex;gap:12px}
.floating-cta-buttons .btn{padding:10px 24px;font-size:14px;white-space:nowrap}
.btn-white-sm{background:#fff;color:var(--blue-293);border:0;box-shadow:0 4px 12px rgba(0,0,0,.2);font-weight:800;border-radius:10px}
.btn-white-sm:hover{transform:translateY(-1px);box-shadow:0 6px 16px rgba(0,0,0,.3)}
.btn-outline-white-sm{background:transparent;border:2px solid #fff;color:#fff;font-weight:800;border-radius:10px}
.btn-outline-white-sm:hover{background:rgba(255,255,255,.15)}

/* EBOOK RESOURCES SECTION */
.resources-section{background:#fff;padding:70px 0}
.resources-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:32px;margin-top:40px}
.resource-card{background:#fff;border:2px solid var(--border);border-radius:var(--radius);padding:30px;transition:all .3s;position:relative;overflow:hidden}
.resource-card::before{content:'';position:absolute;top:0;left:0;right:0;height:6px;background:linear-gradient(90deg,var(--teal-3265),var(--blue-639))}
.resource-card:hover{transform:translateY(-4px);box-shadow:0 20px 40px rgba(0,61,165,.12);border-color:var(--blue-639)}
.resource-icon{width:64px;height:64px;background:linear-gradient(135deg,rgba(0,199,177,.1),rgba(0,149,200,.1));border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:32px;margin-bottom:20px}
.resource-card h3{font-size:22px;font-weight:900;color:#0a1628;margin:0 0 12px}
.resource-card p{color:var(--muted);font-size:15px;line-height:1.6;margin:0 0 20px}
.resource-meta{display:flex;gap:16px;margin:16px 0;flex-wrap:wrap}
.resource-tag{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;color:var(--blue-293);background:rgba(0,149,200,.08);padding:6px 12px;border-radius:6px}
.btn-download{background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;border:0;border-radius:12px;padding:14px 24px;font-size:15px;font-weight:800;cursor:pointer;transition:all .2s;display:inline-flex;align-items:center;gap:10px;margin-top:10px}
.btn-download:hover{transform:translateY(-2px);box-shadow:0 12px 24px rgba(0,61,165,.25)}
.resources-trust{text-align:center;margin-top:30px;font-size:15px;color:var(--muted);font-weight:600}
.resources-trust strong{color:var(--blue-293)}

/* MODAL STYLES */
.modal-overlay{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,.6);backdrop-filter:blur(4px);z-index:9999;align-items:center;justify-content:center}
.modal-overlay.active{display:flex}
.modal-content{background:#fff;border-radius:20px;max-width:480px;width:90%;max-height:90vh;overflow-y:auto;box-shadow:0 30px 60px rgba(0,0,0,.3);animation:modalSlideUp .3s ease-out;position:relative}
@keyframes modalSlideUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
.modal-header{background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;padding:30px;border-radius:20px 20px 0 0;position:relative}
.modal-header h3{font-size:24px;margin:0 0 8px;font-weight:900}
.modal-header p{font-size:14px;margin:0;opacity:.95}
.modal-close{position:absolute;top:20px;right:20px;background:rgba(255,255,255,.2);border:0;color:#fff;font-size:24px;width:36px;height:36px;border-radius:50%;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:all .2s;line-height:1}
.modal-close:hover{background:rgba(255,255,255,.3);transform:scale(1.1)}
.modal-body{padding:30px}
.modal-field{margin-bottom:20px}
.modal-field label{display:block;font-size:13px;font-weight:800;color:#1e3a5f;text-transform:uppercase;letter-spacing:.03em;margin-bottom:8px}
.modal-field label .required{color:var(--red)}
.modal-field input{width:100%;border:2px solid #e1e8f0;border-radius:12px;padding:13px 16px;font-size:15px;font-family:inherit;outline:none;transition:all .2s}
.modal-field input:focus{border-color:var(--blue-639);box-shadow:0 0 0 4px rgba(0,149,200,.12)}
.btn-modal-submit{width:100%;background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;border:0;border-radius:12px;padding:16px;font-size:16px;font-weight:800;cursor:pointer;transition:all .2s}
.btn-modal-submit:hover{transform:translateY(-2px);box-shadow:0 12px 24px rgba(0,61,165,.25)}
.modal-footer{font-size:12px;color:var(--muted);text-align:center;margin-top:16px;line-height:1.6}

/* Mobile Responsive */
@media (max-width:1024px){
  .hero-wrap{grid-template-columns:1fr;gap:30px}
  .card{position:static;margin-top:30px}
  .stats{grid-template-columns:repeat(2,1fr)}
  .features{grid-template-columns:1fr}
  .resources-grid{grid-template-columns:1fr}
  .case{grid-template-columns:1fr}
  .comparison-table{grid-template-columns:1fr}
  .comparison-col{border-right:0;border-bottom:1px solid var(--border)}
  .comparison-col:last-child{border-bottom:0}
  .foot{flex-direction:column}
  .floating-cta-content{flex-direction:column;text-align:center;gap:12px}
  .floating-cta-text span{display:block;margin:4px 0 0 0}
  .floating-cta-buttons{width:100%;flex-direction:column}
  .floating-cta-buttons .btn{width:100%}
}
@media (max-width:640px){
  h1{font-size:36px}
  .stats{grid-template-columns:1fr}
  .trust-line{flex-direction:column;align-items:flex-start;gap:10px}
  .floating-cta-buttons .btn{font-size:13px;padding:8px 16px}
}

/* Footer */
footer{padding:40px 0;color:#4b5a73;border-top:1px solid var(--border);margin-top:60px}
.foot{display:flex;align-items:flex-start;justify-content:space-between;gap:40px;flex-wrap:wrap}
.brand{display:flex;align-items:center;gap:12px;font-weight:900;font-size:20px;color:var(--blue-293)}
.brand-dot{width:20px;height:20px;border-radius:6px;background:linear-gradient(135deg,var(--teal-3265),var(--blue-293))}
.foot-links{display:flex;gap:24px;flex-wrap:wrap}
.foot-links a{color:#4b5a73;font-size:14px;font-weight:600}
.foot-links a:hover{color:var(--blue-293)}
.small{max-width:820px;font-size:12px;color:#6b7a8f;line-height:1.6;margin-top:20px}

/* Floating CTA */
.float-cta{position:fixed;right:20px;bottom:20px;z-index:999;display:none}
.float-cta.visible{display:block;animation:slideIn .3s ease}
@keyframes slideIn{from{transform:translateX(120px);opacity:0}to{transform:translateX(0);opacity:1}}

/* Mobile Responsive */
@media (max-width:1024px){
  .hero-wrap{grid-template-columns:1fr;gap:30px}
  .card{position:static;margin-top:30px}
  .stats{grid-template-columns:repeat(2,1fr)}
  .features{grid-template-columns:1fr}
  .steps{grid-template-columns:1fr}
  .steps::before{display:none}
  .case{grid-template-columns:1fr}
  .comparison-table{grid-template-columns:1fr}
  .comparison-col{border-right:0;border-bottom:1px solid var(--border)}
  .comparison-col:last-child{border-bottom:0}
  .foot{flex-direction:column}
}
@media (max-width: 768px) {
  .comparison-cards {
    grid-template-columns: 1fr;
  }
 .card {
    background: #fff;
    border: 2px solid var(--blue-293);
    border-radius: var(--radius);
    box-shadow: 0 20px 50px rgba(0, 61, 165, .15);
    padding: 10px;
    position: sticky;
    top: 20px;
}
}
@media (max-width:640px){
  h1{font-size:36px}
  .stats{grid-template-columns:1fr}
  .trust-line{flex-direction:column;align-items:flex-start;gap:10px}
}

/* Calculator Specific Styles */
.calc-question{animation:fadeIn .4s ease}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}
@keyframes pulse{0%,100%{box-shadow:0 20px 50px rgba(0,61,165,.15)}50%{box-shadow:0 20px 50px rgba(0,199,177,.3)}}

/* Slider Styling */
input[type="range"]{-webkit-appearance:none;appearance:none}
input[type="range"]::-webkit-slider-thumb{-webkit-appearance:none;appearance:none;width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--blue-293),var(--teal-3265));cursor:pointer;box-shadow:0 4px 12px rgba(0,61,165,.3);transition:transform .2s}
input[type="range"]::-webkit-slider-thumb:hover{transform:scale(1.1)}
input[type="range"]::-moz-range-thumb{width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,var(--blue-293),var(--teal-3265));cursor:pointer;border:0;box-shadow:0 4px 12px rgba(0,61,165,.3);transition:transform .2s}
input[type="range"]::-moz-range-thumb:hover{transform:scale(1.1)}

/* Print Styles */
@media print{
  header,.logostrip,#roiCalculator .calculator-card,#roiCalculator .calculator-header,.float-cta{display:none !important}
  #resultsSection{display:block !important;page-break-inside:avoid}
}

#new_zycus_header {
 
    display: none;
}

.new_zyucs_designs .ekit-template-content-footer .elementor > .elementor-element {
    --border-radius: 0px;
    max-width: 1920px;
    margin-inline: auto;
    display: none;
}

</style>


<!-- HEADER WITH LOGO -->
<div style="background:#fff;border-bottom:1px solid var(--border);padding:20px 0;">
  <div class="container" style="text-align:center;">
    <img src="https://media.zycus.com/wp-content/uploads/2025/01/06131731/zycus-ai-logo.webp" alt="Zycus - Deep Value Procurement AI" style="height:50px;">
  </div>
</div>

<!-- HERO SECTION -->
<header class="hero">
  <div class="container hero-wrap">
    <!-- LEFT COLUMN: Value Prop -->
    <div>
      <div class="badge">
        <div class="badge-icon"></div>
        <span>Complete Procure-to-Pay Platform • AI-Powered</span>
      </div>
      
      <h1>Complete <span class="h1-accent">Procure-to-Pay Platform</span> for Mid-Market Teams</h1>
      
      <p class="subhead">
        Stop juggling fragmented procurement and AP tools. Zycus delivers complete procure-to-pay automation—from purchase order creation to invoice payment—in <strong>one unified platform</strong>.
      </p>
      
      <p class="subhead" style="margin-top:8px;">
        Real-time tracking, automated approvals, 3-way matching, and complete spend visibility. All without the enterprise complexity or price tag.
      </p>

      <!-- Trust Signals -->
      <div class="trust-line">
        <div class="trust-item">
          <span class="star">⭐⭐⭐⭐⭐</span>
          <span>4.6/5 on Gartner Peer Insights (156 reviews)</span>
        </div>
        <div class="trust-item">
          <span class="checkmark">✓</span>
          <span>12-16 Week Implementation</span>
        </div>
      </div>
    </div>
    
    <aside class="card" id="leadForm" style="">
      <div class="card-header">
        <h3><center>Calculate Your P2P ROI</center></h3>
        <p class="card-value">See your potential savings with complete P2P automation.</p>
        <!--<div class="card-rating">
          <span class="star">⭐</span>
          <span>4.6/5 on Gartner Peer Insights (156 reviews)</span>
        </div> -->
      </div>
               <?php echo do_shortcode('[gravityform id="275" title="false" description="false" ajax="true" ajax="true"]'); ?>
       

        <p class="helper">
          
          <small style="font-size:11px;opacity:.8">ROI Assessment unlocks after form submission</small>
        </p>
       <form id="apForm" action="https://www.zycus.com/knowledge-hub/view-kh/research-report/2025-purchase-to-pay-trends-hackett-group" method="POST" style="display:none;">
       
        <input type="hidden" name="form_type" value="ap_automation_roi">
        <input type="hidden" name="page_url" id="page_url" value="file:///C:/Users/k.abhishek/Downloads/P2P_Landing_Page_With_Calculator.html">
        <input type="hidden" name="utm_source" id="utm_source">
        <input type="hidden" name="utm_medium" id="utm_medium">
        <input type="hidden" name="utm_campaign" id="utm_campaign">
        <input type="hidden" name="utm_term" id="utm_term">
        <input type="hidden" name="utm_content" id="utm_content">

        
        <div class="field">
          <label for="email">Work Email <span class="required">*</span></label>
          <input id="email" name="email" class="input" type="email" placeholder="name@company.com" required="" pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}">
        </div>

        
        <div class="field">
          <label for="company_size">Company Size <span class="required">*</span></label>
          <select id="company_size" name="company_size" class="input" required="">
            <option value="">Select company size</option>
            <option value="1-50">1-50 employees</option>
            <option value="51-200">51-200 employees</option>
            <option value="201-500">201-500 employees</option>
            <option value="501-1000">501-1,000 employees</option>
            <option value="1000+">1,000+ employees</option>
          </select>
        </div>

        
        <div class="field">
          <label for="invoice_volume">Monthly Invoice Volume <span class="required">*</span></label>
          <select id="invoice_volume" name="invoice_volume" class="input" required="">
            <option value="">Select invoice volume</option>
            <option value="&lt;100">Less than 100</option>
            <option value="100-500">100-500 invoices</option>
            <option value="501-1000">501-1,000 invoices</option>
            <option value="1001-5000">1,001-5,000 invoices</option>
            <option value="5000+">5,000+ invoices</option>
          </select>
        </div>

        
        <button type="submit" class="btn btn-primary" id="primaryCTA">
          <span>Download P2P Trend Report</span>
          <span>→</span>
        </button>

        
    <button type="button" class="btn btn-secondary" id="roiCalculatorCTA">
          <span>💰</span>
          <span>Get Free ROI Assessment</span>
        </button>

        <p class="helper">
          Instant download. Research report from The Hackett Group.<br>
          <small style="font-size:11px;opacity:.8">ROI Assessment unlocks after form submission</small>
        </p>
      </form>
    </aside>
  </div>
</header>

<!-- ROI CALCULATOR SECTION (Hidden until form submission) -->
<section id="roiCalculator" style="display:none;background:#fff;padding:60px 0">
  <div class="container">
    <div class="calculator-header" style="text-align:center;max-width:700px;margin:0 auto 40px">
      <div style="display:inline-flex;align-items:center;gap:8px;background:linear-gradient(135deg,rgba(16,185,129,.1),rgba(0,199,177,.1));padding:8px 16px;border-radius:999px;margin-bottom:16px">
        <span style="font-size:20px">✅</span>
        <span style="font-size:14px;font-weight:800;color:var(--green)">FORM SUBMITTED - CALCULATOR UNLOCKED</span>
      </div>
      <h2 style="font-size:clamp(32px,4vw,42px);font-weight:900;margin:0 0 12px;color:#0a1628">Calculate Your P2P Savings</h2>
      <p style="font-size:18px;color:var(--muted)">Answer 5 quick questions to see your potential time and cost savings</p>
    </div>

    <!-- Calculator Card -->
    <div class="calculator-card" style="max-width:800px;margin:0 auto;background:#fff;border:2px solid var(--border);border-radius:var(--radius);box-shadow:var(--shadow);overflow:hidden">
      
      <!-- Progress Bar -->
      <div class="calc-progress" style="padding:24px 40px;background:linear-gradient(135deg,rgba(0,61,165,.03),rgba(0,199,177,.03));border-bottom:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;margin-bottom:8px">
          <span style="font-size:13px;font-weight:800;color:var(--muted);text-transform:uppercase">Question <span id="currentStep">1</span> of 5</span>
          <span style="font-size:13px;font-weight:700;color:var(--blue-293)" id="progressPercent">20%</span>
        </div>
        <div style="height:6px;background:#e5e9f0;border-radius:999px;overflow:hidden">
          <div id="progressBar" style="height:100%;width:20%;background:linear-gradient(90deg,var(--blue-293),var(--teal-3265));border-radius:999px;transition:width .3s ease"></div>
        </div>
      </div>

      <!-- Questions Container -->
      <div style="padding:40px">
        
        <!-- Question 1: PO Volume -->
        <div class="calc-question active" id="q1">
          <h3 style="font-size:22px;font-weight:800;margin:0 0 8px;color:#0a1628">How many Purchase Orders do you create per month?</h3>
          <p style="font-size:15px;color:var(--muted);margin:0 0 30px">Include all POs regardless of value</p>
          <div style="margin:30px 0">
            <div style="font-size:36px;font-weight:900;color:var(--blue-293);text-align:center;margin-bottom:20px"><span id="poValue">100</span> POs/month</div>
            <input type="range" id="poSlider" min="10" max="1000" value="100" step="10" style="width:100%;height:8px;border-radius:999px;background:#e5e9f0;outline:none;-webkit-appearance:none">
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:13px;color:var(--muted);font-weight:600">
              <span>10</span>
              <span>1,000+</span>
            </div>
          </div>
        </div>

        <!-- Question 2: Invoice Volume -->
        <div class="calc-question" id="q2" style="display:none">
          <h3 style="font-size:22px;font-weight:800;margin:0 0 8px;color:#0a1628">How many invoices do you process per month?</h3>
          <p style="font-size:15px;color:var(--muted);margin:0 0 30px">All invoice types: paper, email, EDI, etc.</p>
          <div style="margin:30px 0">
            <div style="font-size:36px;font-weight:900;color:var(--blue-293);text-align:center;margin-bottom:20px"><span id="invoiceValue">250</span> invoices/month</div>
            <input type="range" id="invoiceSlider" min="20" max="2000" value="250" step="10" style="width:100%;height:8px;border-radius:999px;background:#e5e9f0;outline:none;-webkit-appearance:none">
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:13px;color:var(--muted);font-weight:600">
              <span>20</span>
              <span>2,000+</span>
            </div>
          </div>
        </div>

        <!-- Question 3: Team Size -->
        <div class="calc-question" id="q3" style="display:none">
          <h3 style="font-size:22px;font-weight:800;margin:0 0 8px;color:#0a1628">How many people work on procurement and AP?</h3>
          <p style="font-size:15px;color:var(--muted);margin:0 0 30px">Full-time equivalents (FTEs) handling purchasing and invoice processing</p>
          <div style="margin:30px 0">
            <select id="teamSize" style="width:100%;border:2px solid #e1e8f0;border-radius:12px;padding:16px;font-size:16px;font-family:inherit">
              <option value="1">1-2 people</option>
              <option value="3" selected="">3-5 people</option>
              <option value="7">6-10 people</option>
              <option value="12">11-15 people</option>
              <option value="20">15+ people</option>
            </select>
          </div>
        </div>

        <!-- Question 4: Approval Time -->
        <div class="calc-question" id="q4" style="display:none">
          <h3 style="font-size:22px;font-weight:800;margin:0 0 8px;color:#0a1628">How long does a typical PO approval take?</h3>
          <p style="font-size:15px;color:var(--muted);margin:0 0 30px">From request to final approval</p>
          <div style="margin:30px 0">
            <select id="approvalTime" style="width:100%;border:2px solid #e1e8f0;border-radius:12px;padding:16px;font-size:16px;font-family:inherit">
              <option value="0.5">Same day (&lt; 4 hours)</option>
              <option value="1.5">1-2 days</option>
              <option value="4" selected="">3-5 days</option>
              <option value="7">6-7 days</option>
              <option value="10">1-2 weeks</option>
              <option value="15">2+ weeks</option>
            </select>
          </div>
        </div>

        <!-- Question 5: Manual % -->
        <div class="calc-question" id="q5" style="display:none">
          <h3 style="font-size:22px;font-weight:800;margin:0 0 8px;color:#0a1628">What % of your processes are still manual?</h3>
          <p style="font-size:15px;color:var(--muted);margin:0 0 30px">Paper forms, email approvals, manual data entry, spreadsheets</p>
          <div style="margin:30px 0">
            <div style="font-size:36px;font-weight:900;color:var(--blue-293);text-align:center;margin-bottom:20px"><span id="manualValue">70</span>% Manual</div>
            <input type="range" id="manualSlider" min="0" max="100" value="70" step="5" style="width:100%;height:8px;border-radius:999px;background:#e5e9f0;outline:none;-webkit-appearance:none">
            <div style="display:flex;justify-content:space-between;margin-top:8px;font-size:13px;color:var(--muted);font-weight:600">
              <span>0% (Fully Automated)</span>
              <span>100% (All Manual)</span>
            </div>
          </div>
        </div>

        <!-- Navigation Buttons -->
        <div style="display:flex;gap:12px;margin-top:40px">
          <button id="prevBtn" style="display:none;flex:1;background:#fff;border:2px solid var(--blue-293);color:var(--blue-293);padding:14px 24px;border-radius:12px;font-weight:800;font-size:16px;cursor:pointer">
            ← Previous
          </button>
          <button id="nextBtn" style="flex:1;background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;border:0;padding:16px 24px;border-radius:12px;font-weight:800;font-size:16px;cursor:pointer;box-shadow:0 8px 20px rgba(0,61,165,.25)">
            Next →
          </button>
          <button id="calculateBtn" style="display:none;flex:1;background:linear-gradient(135deg,var(--green),var(--teal-3265));color:#fff;border:0;padding:16px 24px;border-radius:12px;font-weight:800;font-size:16px;cursor:pointer;box-shadow:0 8px 20px rgba(16,185,129,.25)">
            Calculate My Savings 💰
          </button>
        </div>
      </div>
    </div>

    <!-- Results Section (Hidden until calculated) -->
    <div id="resultsSection" style="display:none;max-width:900px;margin:60px auto 0">
      <div style="text-align:center;margin-bottom:40px">
        <h2 style="font-size:clamp(32px,4vw,42px);font-weight:900;margin:0 0 12px;color:#0a1628">Your Estimated P2P Savings</h2>
        <p style="font-size:18px;color:var(--muted)">Based on industry benchmarks and your inputs</p>
      </div>

      <!-- Big Savings Numbers -->
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:40px">
        <div style="background:linear-gradient(135deg,rgba(16,185,129,.1),rgba(0,199,177,.1));border:2px solid rgba(16,185,129,.2);border-radius:16px;padding:30px;text-align:center">
          <div style="font-size:14px;font-weight:800;color:#065f46;margin-bottom:8px;text-transform:uppercase">Annual Cost Savings</div>
          <div style="font-size:clamp(36px,5vw,48px);font-weight:900;color:var(--green);margin:8px 0" id="costSavings">$0</div>
          <div style="font-size:13px;color:#047857;font-weight:600">Process cost reduction + efficiency gains</div>
        </div>
        
        <div style="background:linear-gradient(135deg,rgba(0,149,200,.1),rgba(0,199,177,.1));border:2px solid rgba(0,149,200,.2);border-radius:16px;padding:30px;text-align:center">
          <div style="font-size:14px;font-weight:800;color:#075985;margin-bottom:8px;text-transform:uppercase">Time Saved Per Year</div>
          <div style="font-size:clamp(36px,5vw,48px);font-weight:900;color:var(--blue-639);margin:8px 0" id="timeSavings">0</div>
          <div style="font-size:13px;color:#0369a1;font-weight:600">Hours freed for strategic work</div>
        </div>
        
        <div style="background:linear-gradient(135deg,rgba(245,158,11,.1),rgba(251,191,36,.1));border:2px solid rgba(245,158,11,.2);border-radius:16px;padding:30px;text-align:center">
          <div style="font-size:14px;font-weight:800;color:#92400e;margin-bottom:8px;text-transform:uppercase">ROI Timeline</div>
          <div style="font-size:clamp(36px,5vw,48px);font-weight:900;color:var(--orange);margin:8px 0" id="roiTimeline">0</div>
          <div style="font-size:13px;color:#b45309;font-weight:600">Months to full payback</div>
        </div>
      </div>

      <!-- Savings Breakdown -->
      <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:32px;margin-bottom:40px">
        <h3 style="font-size:20px;font-weight:800;margin:0 0 24px;color:#0a1628">Where Your Savings Come From</h3>
        <div style="display:grid;gap:16px" id="savingsBreakdown">
          <!-- Will be populated by JS -->
        </div>
      </div>

      <!-- Methodology Note -->
      <div style="background:linear-gradient(135deg,rgba(0,61,165,.03),rgba(0,199,177,.03));border:1px solid rgba(0,61,165,.1);border-radius:12px;padding:24px;margin-bottom:40px">
        <div style="display:flex;gap:12px;align-items:start">
          <span style="font-size:20px">📊</span>
          <div>
            <div style="font-weight:700;color:#1e3a5f;margin-bottom:6px">How We Calculate This</div>
            <div style="font-size:14px;color:var(--muted);line-height:1.6">
              Estimates based on industry benchmarks from APQC, Ardent Partners, and Paystream Advisors. 
              We use conservative processing costs: <strong>$75-150/PO</strong> and <strong>$12-25/invoice</strong> for manual processes, 
              with automation reducing these by 60-75%. Actual savings vary based on your specific costs and implementation approach.
            </div>
          </div>
        </div>
      </div>

      <!-- CTA Section -->
      <div style="background:linear-gradient(135deg,var(--blue-293),var(--blue-639));border-radius:20px;padding:50px 40px;text-align:center;color:#fff">
        <h3 style="font-size:32px;font-weight:900;margin:0 0 16px;color:#fff">Want to Validate These Numbers?</h3>
        <p style="font-size:18px;opacity:.95;margin:0 0 28px;max-width:600px;margin-left:auto;margin-right:auto">
          Talk to a P2P expert who can review your specific situation and show you how leading mid-market teams are achieving these results.
        </p>
        <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap">
          <a href="https://www.zycus.com/contact" style="display:inline-flex;align-items:center;gap:10px;background:#fff;color:var(--blue-293);padding:16px 32px;border-radius:12px;font-weight:800;font-size:16px;text-decoration:none;box-shadow:0 8px 20px rgba(0,0,0,.2)">
            <span>📅</span>
            <span>Talk to P2P Expert</span>
          </a>
          <button onclick="window.print()" style="display:inline-flex;align-items:center;gap:10px;background:transparent;border:2px solid #fff;color:#fff;padding:16px 32px;border-radius:12px;font-weight:800;font-size:16px;cursor:pointer">
            <span>🖨️</span>
            <span>Print Results</span>
          </button>
        </div>
        <p style="font-size:14px;opacity:.85;margin-top:24px">
          ✓ No pushy sales pitch  ✓ Free consultation  ✓ See real customer results
        </p>
      </div>
    </div>
    <div style="margin:30px auto !Important;text-align:center;">
     <a href="https://www.zycus.com/knowledge-hub/view-kh/research-report/2025-purchase-to-pay-trends-hackett-group?utm_source=GA&utm_medium=search-ads&utm_campaign=MOFU_US_MM_Nov%2B2025" target="_blank" style="text-decoration: none;">
    <button type="button" class="btn btn-secondary" style="max-width:370px;">
        <span>Download P2P Trend Report</span>
        <span>→</span>
    </button>
</a>

        </div>
  </div>
</section>

 
<div class="logostrip">
  <div class="container">
   
    <?php echo do_shortcode('[elementor-template id="240191"]'); ?>
   <!--  <p class="logos-header">Trusted by Leading Organizations</p><br>
    <div class="logos">
      <img src="https://media.zycus.com/wp-content/uploads/2025/10/30052521/Spirent.webp" alt="Spirent" height="32">
      <img src="https://media.zycus.com/wp-content/uploads/2025/11/03101315/New-Project-3.webp" alt="inotiv" height="32">
      <img src="https://media.zycus.com/wp-content/uploads/2025/11/03101313/New-Project-2.webp" alt="GBT" height="32">
      <img src="https://media.zycus.com/wp-content/uploads/2025/11/03101316/New-Project-5.webp" alt="Benchmark" height="32">
      <img src="https://media.zycus.com/wp-content/uploads/2025/11/03101315/New-Project-4.webp" alt="Graebel" height="32">
      <img src="https://media.zycus.com/wp-content/uploads/2025/10/30052959/Bunge.webp" alt="Bunge Loders Croklaan" height="32">
    </div> --!>
  </div>
</div>

<!-- WHY P2P SECTION (NEW - EDUCATION) -->
<section style="background:#fff;">
  <div class="container">
    <h2 class="section-title">Why One Complete P2P Platform Beats Multiple Tools</h2>
    <p class="section-sub">Point solutions create integration headaches and visibility gaps. Complete P2P connects every step.</p>
    
    <!-- Comparison -->
    <div class="comparison">
      <div class="comparison-header">
        <h3>Fragmented Tools vs. Complete P2P Platform</h3>
      </div>
      <div class="comparison-table">
        <!-- Column 1: Capability -->
        <div class="comparison-col">
          <div class="col-header">Capability</div>
          <div class="comparison-row"><strong>Purchase requisitions</strong></div>
          <div class="comparison-row"><strong>PO creation &amp; automation</strong></div>
          <div class="comparison-row"><strong>Approval workflow automation</strong></div>
          <div class="comparison-row"><strong>Supplier management</strong></div>
          <div class="comparison-row"><strong>Goods receipt tracking</strong></div>
          <div class="comparison-row"><strong>Invoice processing</strong></div>
          <div class="comparison-row"><strong>3-way match automation</strong></div>
          <div class="comparison-row"><strong>Payment processing</strong></div>
          <div class="comparison-row"><strong>End-to-end visibility</strong></div>
          <div class="comparison-row"><strong>One unified database</strong></div>
        </div>

        <!-- Column 2: Point Solutions -->
        <div class="comparison-col">
          <div class="col-header">Multiple Point Solutions</div>
          <div class="comparison-row"><span class="check">✓</span> Separate tool</div>
          <div class="comparison-row"><span class="check">✓</span> Another tool</div>
          <div class="comparison-row"><span class="cross">✗</span> Manual via email</div>
          <div class="comparison-row"><span class="cross">✗</span> In spreadsheets</div>
          <div class="comparison-row"><span class="cross">✗</span> Manual tracking</div>
          <div class="comparison-row"><span class="check">✓</span> Yet another tool</div>
          <div class="comparison-row"><span class="cross">✗</span> Error-prone</div>
          <div class="comparison-row"><span class="check">✓</span> And another</div>
          <div class="comparison-row"><span class="cross">✗</span> Fragmented data</div>
          <div class="comparison-row"><span class="cross">✗</span> Multiple systems</div>
        </div>

        <!-- Column 3: Zycus P2P -->
        <div class="comparison-col highlight">
          <div class="col-header">Zycus Complete P2P ✨</div>
          <div class="comparison-row"><span class="check">✓</span> Included</div>
          <div class="comparison-row"><span class="check">✓</span> Automated</div>
          <div class="comparison-row"><span class="check">✓</span> Smart routing</div>
          <div class="comparison-row"><span class="check">✓</span> Integrated portal</div>
          <div class="comparison-row"><span class="check">✓</span> Real-time tracking</div>
          <div class="comparison-row"><span class="check">✓</span> AI-powered OCR</div>
          <div class="comparison-row"><span class="check">✓</span> 100% automated</div>
          <div class="comparison-row"><span class="check">✓</span> Seamless workflow</div>
          <div class="comparison-row"><span class="check">✓</span> Complete transparency</div>
          <div class="comparison-row"><span class="check">✓</span> Single source of truth</div>
        </div>
      </div>
    </div>

    <!-- Stats -->
    <div class="stats">
      <div class="stat">
        <span class="stat-number">65%</span>
        <p class="stat-label">Faster PO-to-Payment Cycles</p>
      </div>
      <div class="stat">
        <span class="stat-number">98%</span>
        <p class="stat-label">Automated 3-Way Matching</p>
      </div>
      <div class="stat">
        <span class="stat-number">100%</span>
        <p class="stat-label">Spend Visibility Across P2P</p>
      </div>
      <div class="stat">
        <span class="stat-number">4-6</span>
        <p class="stat-label">Months to Full ROI</p>
      </div>
    </div>
  </div>
</section>

<!-- FEATURES SECTION -->
<section style="background:var(--bg);">
  <div class="container">
    <h2 class="section-title">Complete P2P Platform Features</h2>
    <p class="section-sub">Everything you need from requisition to payment in one unified system</p>
    
    <div class="features">
      <div class="feature">
        <div class="feature-icon">🤖</div>
        <h4>AI-Powered Intake</h4>
        <p>Merlin AI routes and validates every purchase request. Enforces policies automatically. No maverick spend.</p>
      </div>

      <div class="feature">
        <div class="feature-icon">📋</div>
        <h4>Smart Requisition Management</h4>
        <p>Employee self-service portal with catalog management, policy enforcement, and auto-approval for compliant requests</p>
      </div>

      <div class="feature">
        <div class="feature-icon">🤖</div>
        <h4>Purchase Order Automation</h4>
        <p>Auto-generate POs from approved requisitions with vendor details, pricing, and terms pre-populated</p>
      </div>

      <div class="feature">
        <div class="feature-icon">⚡</div>
        <h4>Dynamic Approval Workflows</h4>
        <p>Configurable routing based on amount, category, department, or any business rule—approvals in minutes, not days</p>
      </div>

      <div class="feature">
        <div class="feature-icon">📊</div>
        <h4>Real-Time Procurement Tracking</h4>
        <p>Track every purchase from request through delivery—see status, approvers, pending actions, and spend commitments</p>
      </div>

      <div class="feature">
        <div class="feature-icon">🤝</div>
        <h4>Supplier Collaboration Portal</h4>
        <p>Self-service for vendors to confirm POs, submit invoices, and track payments—reducing back-and-forth by 80%</p>
      </div>

      <div class="feature">
        <div class="feature-icon">✅</div>
        <h4>Goods Receipt Management</h4>
        <p>Mobile-enabled receiving with automatic PO matching and exception flagging for discrepancies</p>
      </div>

      <div class="feature">
        <div class="feature-icon">🧠</div>
        <h4>AI-Powered Invoice Processing</h4>
        <p>OCR extracts invoice data with 99%+ accuracy, auto-matches to POs and receipts, routes exceptions intelligently</p>
      </div>

      <div class="feature">
        <div class="feature-icon">🔄</div>
        <h4>Automated 3-Way Matching</h4>
        <p>PO + Receipt + Invoice auto-reconciliation with configurable tolerance rules and exception workflows</p>
      </div>

      <div class="feature">
        <div class="feature-icon">💰</div>
        <h4>Payment Optimization</h4>
        <p>Early payment discounts captured, duplicate payment prevention, and seamless ERP integration</p>
      </div>

      <div class="feature">
        <div class="feature-icon">📈</div>
        <h4>Complete Spend Analytics</h4>
        <p>Dashboard visibility into spend by category, supplier, department—identify savings opportunities instantly</p>
      </div>

      <div class="feature">
        <div class="feature-icon">🔒</div>
        <h4>Compliance &amp; Control</h4>
        <p>Policy enforcement at every step, audit trails, segregation of duties, and fraud detection built in</p>
      </div>

      <div class="feature">
        <div class="feature-icon">🔌</div>
        <h4>Seamless ERP Integration</h4>
        <p>Pre-built connectors for SAP, Oracle, NetSuite, Microsoft Dynamics—sync in real-time</p>
      </div>
    </div>
  </div>
</section>

<!-- FREE RESOURCES SECTION -->
<section class="resources-section">
  <div class="container">
    <h2 class="section-title">Free P2P Resources</h2>
    <p class="section-sub">Get expert insights and frameworks to optimize your procure-to-pay process</p>
    
    <div class="resources-grid">
      <!-- Resource 1: Hackett P2P Trends Report -->
      <div class="resource-card">
        <div class="resource-icon">📊</div>
        <h3>2025 P2P Trends Report</h3>
        <p>Industry benchmarks and emerging trends from The Hackett Group. See how leading organizations are transforming their procure-to-pay operations with AI and automation.</p>
        
        <div class="resource-meta">
          <span class="resource-tag">
            <span>📄</span>
            <span>PDF Report</span>
          </span>
          <span class="resource-tag">
            <span>⏱️</span>
            <span>15 min read</span>
          </span>
        </div>
        
      <button class="btn-download" 
        onclick="window.open('https://www.zycus.com/knowledge-hub/research-report/2025-purchase-to-pay-trends-hackett-group', '_blank')">
  <span>📥</span>
  <span>Download Free Report</span>
</button>
      </div>

      <!-- Resource 2: KPI Framework -->
      <div class="resource-card">
        <div class="resource-icon">📈</div>
        <h3>Mid-Market P2P KPI Framework</h3>
        <p>Comprehensive guide with 20+ KPIs to measure and improve your P2P performance. Includes calculation methods, industry benchmarks, and improvement strategies.</p>
        
        <div class="resource-meta">
          <span class="resource-tag">
            <span>📄</span>
            <span>PDF Guide</span>
          </span>
          <span class="resource-tag">
            <span>⏱️</span>
            <span>10 min read</span>
          </span>
        </div>
        
        <button class="btn-download" onclick="window.open('https://www.zycus.com/knowledge-hub/whitepapers/procurement-kpis-for-mid-market', '_blank')">
          <span>📥</span>
          <span>Download Free Guide</span>
        </button>
      </div>
    </div>

    <p class="resources-trust">
      <strong>Join 2,000+ procurement leaders</strong> who downloaded these resources
    </p>
  </div>
</section>

<!-- EBOOK DOWNLOAD MODAL -->
<div class="modal-overlay" id="ebookModal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="modalTitle">Download Your Free Resource</h3>
      <p id="modalDescription">Enter your email to get instant access</p>
      <button class="modal-close" onclick="closeEbookModal()">×</button>
    </div>
    <div class="modal-body">
      <form id="ebookForm" onsubmit="handleEbookDownload(event)">
        <input type="hidden" id="resource_type" name="resource_type" value="">
        <input type="hidden" id="ebook_page_url" name="page_url" value="">
        <input type="hidden" id="ebook_utm_source" name="utm_source" value="">
        <input type="hidden" id="ebook_utm_medium" name="utm_medium" value="">
        <input type="hidden" id="ebook_utm_campaign" name="utm_campaign" value="">
        
        <div class="modal-field">
          <label for="ebook_email">Email Address <span class="required">*</span></label>
          <input type="email" id="ebook_email" name="email" placeholder="your.email@company.com" required="">
        </div>
        
        <button type="submit" class="btn-modal-submit">
          <span>📥 Download Now</span>
        </button>
        
        <p class="modal-footer">
          We respect your privacy. No spam, ever. Unsubscribe anytime.<br>
          By downloading, you agree to receive helpful procurement insights (about 2 emails/month).
        </p>
      </form>
    </div>
  </div>
</div>

<!-- CASE STUDY SECTION -->
<section style="background:#fff">
  <div class="container">
    <h2 class="section-title">Real Results: How Spirent Transformed P2P </h2>
    <p class="section-sub">Global communications tech company streamlined procurement and AP in one platform</p>
    <div class="case">
      <div class="case-content">
        <h3>Spirent Communications Success Story</h3>
        
        <blockquote class="case-quote">
          "Moving to Zycus gave us complete control over our procure-to-pay process across all regions. The visibility and automation transformed how we work—procurement and AP are finally in sync.""
        </blockquote>
        
        <p class="case-author">—Procurement Leader, Spirent Communications</p>
        
        <!-- Video Player Section -->
       <div data-dyntube-key="nRQwEyAHRkOMwv3KaTAJCg"></div>
        
        <a href="https://www.zycus.com/customers/success-story/spirent-procurement-ap-functions-streamlined-with-zycus?utm_source=GA&utm_medium=search-ads&utm_campaign=MOFU_US_MM_Nov%2B2025" class="btn btn-primary" style="width:auto;margin-top:20px">Read Full Case Study →</a>
      </div>

      <div class="case-kpis">
        <div class="kpi">
          <span class="kpi-icon">⚡</span>
          <div class="kpi-text">
            <span class="kpi-number">43%</span>
            <span class="kpi-label">Faster PR-PO Cycles</span>
          </div>
        </div>

        <div class="kpi">
          <span class="kpi-icon">📊</span>
          <div class="kpi-text">
            <span class="kpi-number">53%</span>
            <span class="kpi-label">Invoice Time Cut</span>
          </div>
        </div>

        <div class="kpi">
          <span class="kpi-icon">✓</span>
          <div class="kpi-text">
            <span class="kpi-number">98%</span>
            <span class="kpi-label">User Adoption Rate</span>
          </div>
        </div>

        <div class="kpi">
          <span class="kpi-icon">⭐</span>
          <div class="kpi-text">
            <span class="kpi-number">9.2/10</span>
            <span class="kpi-label">Customer Satisfaction</span>
          </div>
        </div>

        <div class="kpi">
          <span class="kpi-icon">📈</span>
          <div class="kpi-text">
            <span class="kpi-number">36%</span>
            <span class="kpi-label">PR Approval Speed</span>
          </div>
        </div>

        <div class="kpi">
          <span class="kpi-icon">💰</span>
          <div class="kpi-text">
            <span class="kpi-number">27%</span>
            <span class="kpi-label">Cycle Time Drop</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- IMPLEMENTATION SECTION -->
<section style="background:var(--bg);">
  <div class="container">
    <h2 class="section-title">How We Implement Complete P2P</h2>
    <p class="section-sub">Proven methodology that gets you live in 12-16 weeks</p>
    
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:24px;margin-top:40px">
      <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:28px">
        <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--blue-293),var(--blue-639));color:#fff;font-size:28px;font-weight:900;display:flex;align-items:center;justify-content:center;margin-bottom:16px">1</div>
        <h4 style="font-size:18px;font-weight:800;margin:0 0 8px;color:#1a2f4d">Discovery &amp; Design</h4>
        <p style="color:var(--muted);font-size:15px;margin:0;line-height:1.6">Map your current P2P process, identify pain points, configure workflows</p>
        <p style="margin-top:12px;font-size:13px;font-weight:700;color:var(--blue-293)">Weeks 1-3</p>
      </div>

      <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:28px">
        <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--blue-639),var(--teal-3265));color:#fff;font-size:28px;font-weight:900;display:flex;align-items:center;justify-content:center;margin-bottom:16px">2</div>
        <h4 style="font-size:18px;font-weight:800;margin:0 0 8px;color:#1a2f4d">Build &amp; Configure</h4>
        <p style="color:var(--muted);font-size:15px;margin:0;line-height:1.6">Set up approvals, catalogs, supplier data, ERP integration, and testing</p>
        <p style="margin-top:12px;font-size:13px;font-weight:700;color:var(--blue-293)">Weeks 4-10</p>
      </div>

      <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:28px">
        <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--teal-3265),var(--green));color:#fff;font-size:28px;font-weight:900;display:flex;align-items:center;justify-content:center;margin-bottom:16px">3</div>
        <h4 style="font-size:18px;font-weight:800;margin:0 0 8px;color:#1a2f4d">Training &amp; Go-Live</h4>
        <p style="color:var(--muted);font-size:15px;margin:0;line-height:1.6">User training, pilot with key stakeholders, phased rollout by department</p>
        <p style="margin-top:12px;font-size:13px;font-weight:700;color:var(--blue-293)">Weeks 11-14</p>
      </div>

      <div style="background:#fff;border:1px solid var(--border);border-radius:16px;padding:28px">
        <div style="width:56px;height:56px;border-radius:12px;background:linear-gradient(135deg,var(--green),var(--blue-293));color:#fff;font-size:28px;font-weight:900;display:flex;align-items:center;justify-content:center;margin-bottom:16px">4</div>
        <h4 style="font-size:18px;font-weight:800;margin:0 0 8px;color:#1a2f4d">Optimize &amp; Scale</h4>
        <p style="color:var(--muted);font-size:15px;margin:0;line-height:1.6">Performance monitoring, continuous improvement, feature expansion</p>
        <p style="margin-top:12px;font-size:13px;font-weight:700;color:var(--blue-293)">Weeks 15-16+</p>
      </div>
    </div>

    <div style="background:linear-gradient(135deg,rgba(0,199,177,.08),rgba(0,61,165,.08));border:1px solid rgba(0,61,165,.15);border-radius:16px;padding:28px;margin-top:40px;text-align:center">
      <p style="font-size:18px;color:#1a2f4d;font-weight:700;margin:0">
        <span style="font-size:28px;margin-right:8px">🎯</span>
        Average Implementation: <strong style="color:var(--blue-293)">14 weeks</strong> from kickoff to full adoption
      </p>
    </div>
  </div>
</section>

<!-- FINAL CTA SECTION -->
<section style="background:#fff;">
  <div class="container">
    <div class="cta-section">
      <h2>Ready to Transform Your Procure-to-Pay Process?</h2>
      <p>Join 200+ mid-market teams who automated their complete P2P cycle with Zycus</p>
      <br>
      <div class="cta-buttons">
        <a href="file:///C:/Users/k.abhishek/Downloads/Complete_P2P_Landing_Page_with_Ebook_Download__5__Updated.html#leadForm" class="btn btn-white" onclick="document.getElementById(&#39;leadForm&#39;).scrollIntoView({behavior:&#39;smooth&#39;})">
          <span>💰</span>
          <span>Calculate My ROI</span>
        </a>
        <a href="file:///C:/Users/k.abhishek/Downloads/Complete_P2P_Landing_Page_with_Ebook_Download__5__Updated.html#leadForm" class="btn btn-outline-white" onclick="document.getElementById(&#39;leadForm&#39;).scrollIntoView({behavior:&#39;smooth&#39;})">
          <span>📅</span>
          <span>Talk to P2P Expert</span>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <div class="container">
    <div class="foot">
      <div>
        <div class="brand">
          <div class="brand-dot"></div>
          <span>Zycus</span>
        </div>
      </div>
    </div>
    <p class="small">
      © 2025 Zycus Inc. All rights reserved. Zycus is a leading provider of AI-powered procurement software solutions for mid-market and enterprise organizations. Our complete procure-to-pay platform includes purchase order automation, approval workflows, procurement tracking, invoice processing, and complete spend visibility. Trusted by 200+ companies worldwide.
    </p>
  </div>
</footer>

<!-- FLOATING CTA (Shows on Scroll) 
<div class="float-cta" id="floatCTA">
  <a href="#leadForm" class="btn btn-primary">Download P2P Trend Report →</a>
</div> -->

<!-- JAVASCRIPT -->
<script>
// ============================================
// 1. UTM PARAMETER CAPTURE
// ============================================
(function captureUTMs() {
  const params = new URLSearchParams(window.location.search);
  const utmFields = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content'];
  
  utmFields.forEach(field => {
    const input = document.getElementById(field);
    if (input && params.get(field)) {
      input.value = params.get(field);
    }
  });

  // Capture page URL
  const pageUrlInput = document.getElementById('page_url');
  if (pageUrlInput) {
    pageUrlInput.value = window.location.href;
  }
})();

// ============================================
// 2. FORM VALIDATION & SUBMISSION
// ============================================
const form = document.getElementById('apForm');
const emailInput = document.getElementById('email');

form.addEventListener('submit', function(e) {
  e.preventDefault();
  
  // Validate email is business email (not personal)
  const email = emailInput.value.toLowerCase();
  const personalDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'aol.com'];
  const domain = email.split('@')[1];
  
  if (personalDomains.includes(domain)) {
    alert('Please use your work email address (not Gmail, Yahoo, etc.)');
    emailInput.focus();
    return;
  }

  // Track form submission
  if (window.gtag) {
    gtag('event', 'generate_lead', {
      'form_type': 'ap_automation_roi',
      'company_size': document.getElementById('company_size').value,
      'invoice_volume': document.getElementById('invoice_volume').value
    });
  }

  // Show ROI Calculator
  document.getElementById('roiCalculator').style.display = 'block';
  document.getElementById('roiCalculator').scrollIntoView({ behavior: 'smooth', block: 'start' });
  
  // In production, also submit form data to your backend:
  // form.submit();
});

// ROI Calculator CTA Button
const roiCTA = document.getElementById('roiCalculatorCTA');
roiCTA.addEventListener('click', function() {
  // Scroll to form
  document.getElementById('leadForm').scrollIntoView({ behavior: 'smooth' });
  
  // Highlight form briefly
  const formCard = document.getElementById('leadForm');
  formCard.style.animation = 'pulse 0.5s ease';
  setTimeout(() => formCard.style.animation = '', 500);
  
  // Track click
  if (window.gtag) {
    gtag('event', 'roi_calculator_cta_click', {
      'location': 'secondary_form_cta'
    });
  }
});

// ============================================
// ROI CALCULATOR LOGIC
// ============================================
let currentQuestion = 1;
const totalQuestions = 5;

// Slider value updates
document.getElementById('poSlider').addEventListener('input', function(e) {
  document.getElementById('poValue').textContent = e.target.value;
});

document.getElementById('invoiceSlider').addEventListener('input', function(e) {
  document.getElementById('invoiceValue').textContent = e.target.value;
});

document.getElementById('manualSlider').addEventListener('input', function(e) {
  document.getElementById('manualValue').textContent = e.target.value;
});

// Navigation buttons
document.getElementById('nextBtn').addEventListener('click', function() {
  if (currentQuestion < totalQuestions) {
    document.getElementById('q' + currentQuestion).style.display = 'none';
    currentQuestion++;
    document.getElementById('q' + currentQuestion).style.display = 'block';
    document.getElementById('q' + currentQuestion).classList.add('active');
    
    // Update progress
    const progress = (currentQuestion / totalQuestions) * 100;
    document.getElementById('progressBar').style.width = progress + '%';
    document.getElementById('progressPercent').textContent = progress + '%';
    document.getElementById('currentStep').textContent = currentQuestion;
    
    // Show/hide buttons
    document.getElementById('prevBtn').style.display = 'flex';
    if (currentQuestion === totalQuestions) {
      document.getElementById('nextBtn').style.display = 'none';
      document.getElementById('calculateBtn').style.display = 'flex';
    }
  }
});

document.getElementById('prevBtn').addEventListener('click', function() {
  if (currentQuestion > 1) {
    document.getElementById('q' + currentQuestion).style.display = 'none';
    currentQuestion--;
    document.getElementById('q' + currentQuestion).style.display = 'block';
    
    // Update progress
    const progress = (currentQuestion / totalQuestions) * 100;
    document.getElementById('progressBar').style.width = progress + '%';
    document.getElementById('progressPercent').textContent = progress + '%';
    document.getElementById('currentStep').textContent = currentQuestion;
    
    // Show/hide buttons
    if (currentQuestion === 1) {
      document.getElementById('prevBtn').style.display = 'none';
    }
    document.getElementById('nextBtn').style.display = 'flex';
    document.getElementById('calculateBtn').style.display = 'none';
  }
});

// Calculate button
document.getElementById('calculateBtn').addEventListener('click', function() {
  calculateROI();
});

function calculateROI() {
  // Get inputs
  const posPerMonth = parseInt(document.getElementById('poSlider').value);
  const invoicesPerMonth = parseInt(document.getElementById('invoiceSlider').value);
  const teamSize = parseInt(document.getElementById('teamSize').value);
  const approvalDays = parseFloat(document.getElementById('approvalTime').value);
  const manualPercent = parseInt(document.getElementById('manualSlider').value) / 100;
  
  // Calculate annual volumes
  const posPerYear = posPerMonth * 12;
  const invoicesPerYear = invoicesPerMonth * 12;
  
  // Cost calculations based on benchmarks
  // Adjust unit costs based on volume (higher volume = some existing efficiency)
  let manualPoCost, automatedPoCost, manualInvoiceCost, automatedInvoiceCost;
  
  if (posPerMonth < 100) {
    manualPoCost = 120; automatedPoCost = 35;
  } else if (posPerMonth < 300) {
    manualPoCost = 100; automatedPoCost = 30;
  } else {
    manualPoCost = 85; automatedPoCost = 28;
  }
  
  if (invoicesPerMonth < 200) {
    manualInvoiceCost = 22; automatedInvoiceCost = 6;
  } else if (invoicesPerMonth < 500) {
    manualInvoiceCost = 18; automatedInvoiceCost = 5;
  } else {
    manualInvoiceCost = 15; automatedInvoiceCost = 4;
  }
  
  // Apply manual % weighting (only savings on manual portion)
  const poProcessSavings = posPerYear * manualPercent * (manualPoCost - automatedPoCost);
  const invoiceProcessSavings = invoicesPerYear * manualPercent * (manualInvoiceCost - automatedInvoiceCost);
  
  // Time savings calculations
  const manualMinutesPerPo = 25;
  const automatedMinutesPerPo = 8;
  const manualMinutesPerInvoice = 18;
  const automatedMinutesPerInvoice = 5;
  
  const poTimeSavedHours = (posPerYear * manualPercent * (manualMinutesPerPo - automatedMinutesPerPo)) / 60;
  const invoiceTimeSavedHours = (invoicesPerYear * manualPercent * (manualMinutesPerInvoice - automatedMinutesPerInvoice)) / 60;
  const totalTimeSavedHours = Math.round(poTimeSavedHours + invoiceTimeSavedHours);
  
  // Labor cost savings (redeployable capacity)
  const hourlyRate = 55; // Mid-market average
  const laborSavings = totalTimeSavedHours * hourlyRate;
  
  // Early payment discount capture (conservative)
  const avgInvoiceValue = 2500;
  const totalSpend = invoicesPerYear * avgInvoiceValue;
  const earlyPaymentSavings = totalSpend * 0.015 * 0.3; // 1.5% discount on 30% of invoices
  
  // Error reduction savings
  const manualErrorRate = 0.10;
  const automatedErrorRate = 0.02;
  const errorReductionRate = manualErrorRate - automatedErrorRate;
  const costPerError = 50;
  const errorSavings = (posPerYear + invoicesPerYear) * manualPercent * errorReductionRate * costPerError;
  
  // Total savings
  const totalSavings = Math.round(poProcessSavings + invoiceProcessSavings + laborSavings + earlyPaymentSavings + errorSavings);
  
  // ROI timeline (assuming $50K implementation cost for mid-market)
  const implementationCost = 50000;
  const monthsToROI = Math.ceil((implementationCost / (totalSavings / 12)));
  
  // Display results
  document.getElementById('costSavings').textContent = '$' + totalSavings.toLocaleString();
  document.getElementById('timeSavings').textContent = totalTimeSavedHours.toLocaleString() + ' hours';
  document.getElementById('roiTimeline').textContent = monthsToROI + ' months';
  
  // Breakdown
  const breakdown = [
    {icon: '💰', label: 'PO Process Cost Reduction', value: Math.round(poProcessSavings)},
    {icon: '📄', label: 'Invoice Process Cost Reduction', value: Math.round(invoiceProcessSavings)},
    {icon: '⏰', label: 'Labor Cost Savings (Redeployable Time)', value: Math.round(laborSavings)},
    {icon: '🎯', label: 'Early Payment Discount Capture', value: Math.round(earlyPaymentSavings)},
    {icon: '✓', label: 'Error Reduction Savings', value: Math.round(errorSavings)}
  ];
  
  const breakdownHTML = breakdown.map(item => `
    <div style="display:flex;align-items:center;justify-content:space-between;padding:16px;background:linear-gradient(135deg,rgba(0,61,165,.02),rgba(0,199,177,.02));border:1px solid var(--border);border-radius:12px">
      <div style="display:flex;align-items:center;gap:12px">
        <span style="font-size:24px">${item.icon}</span>
        <span style="font-weight:700;color:#1e3a5f">${item.label}</span>
      </div>
      <span style="font-size:20px;font-weight:900;color:var(--green)">$${item.value.toLocaleString()}</span>
    </div>
  `).join('');
  
  document.getElementById('savingsBreakdown').innerHTML = breakdownHTML;
  
  // Show results, hide calculator
  document.getElementById('resultsSection').style.display = 'block';
  document.querySelector('.calculator-card').style.display = 'none';
  document.querySelector('.calculator-header').style.display = 'none';
  
  // Scroll to results
  document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
  
  // Track calculation
  if (window.gtag) {
    gtag('event', 'roi_calculated', {
      'total_savings': totalSavings,
      'time_saved_hours': totalTimeSavedHours,
      'pos_per_month': posPerMonth,
      'invoices_per_month': invoicesPerMonth
    });
  }
}

// ============================================
// 3. FLOATING CTA (Show on Scroll)
// ============================================
const floatCTA = document.getElementById('floatCTA');
const heroForm = document.getElementById('leadForm');

window.addEventListener('scroll', function() {
  const formRect = heroForm.getBoundingClientRect();
  const formIsVisible = formRect.top < window.innerHeight && formRect.bottom > 0;
  
  if (!formIsVisible && window.scrollY > 800) {
    floatCTA.classList.add('visible');
  } else {
    floatCTA.classList.remove('visible');
  }
});

// ============================================
// 4. SMOOTH SCROLL FOR ANCHOR LINKS
// ============================================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function(e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (target) {
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});

// ============================================
// 5. TRACK CTA CLICKS
// ============================================
document.querySelectorAll('a[href="#leadForm"], button').forEach(cta => {
  cta.addEventListener('click', function() {
    const ctaText = this.textContent.trim();
    if (window.gtag) {
      gtag('event', 'cta_click', {
        'cta_text': ctaText,
        'cta_location': this.closest('section')?.className || 'unknown'
      });
    }
  });
});

// ============================================
// 6. FORM FIELD TRACKING (Optional)
// ============================================
['company_size', 'invoice_volume'].forEach(fieldId => {
  const field = document.getElementById(fieldId);
  if (field) {
    field.addEventListener('change', function() {
      if (window.gtag) {
        gtag('event', 'form_field_completed', {
          'field_name': fieldId,
          'field_value': this.value
        });
      }
    });
  }
});

// ============================================
// 7. PAGE VIEW TRACKING
// ============================================
if (window.gtag) {
  gtag('event', 'page_view', {
    'page_title': document.title,
    'page_location': window.location.href
  });
}
jQuery(document).on('gform_confirmation_loaded', function(event, formId){
    if(formId == 275){ // Replace with your form ID
        document.getElementById('roiCalculator').style.display = 'block';
        document.getElementById('roiCalculator').scrollIntoView({ 
            behavior: 'smooth', 
            block: 'start' 
        });
    }
});

</script>
<script>
/*jQuery(document).ready(function($){
   

    // Listen for Gravity Forms confirmation
    $(document).on('gform_confirmation_loaded', function(event, formId){
       

        if(formId == 275){ // Replace with your form ID
            console.log("Your form 275 has been submitted! Showing ROI section.");
            $('#roiCalculator').fadeIn(); // Show the hidden section
        }
    });
});*/

jQuery(document).ready(function($){

    // Listen for Gravity Forms confirmation
    $(document).on('gform_confirmation_loaded', function(event, formId){

        if(formId == 275){ // Replace with your form ID
            //console.log("Your form 275 has been submitted! Showing ROI section.");

            // Show your hidden section
            $('#roiCalculator').fadeIn();

            // Add ?viewPDF=true to URL if not already present
            const currentUrl = window.location.href;

            if (!currentUrl.includes('viewPDF=true')) {
                const hasQuery = currentUrl.includes('?');
                const separator = hasQuery ? '&' : '?';
                const newUrl = currentUrl + separator + 'viewPDF=true';

                // Update URL without reloading the page
                window.history.replaceState(null, '', newUrl);

                //console.log("URL updated to include ?viewPDF=true");
            }
        }
    });
});


document.addEventListener("DOMContentLoaded", function() {
    const pdfUrl = "https://www.zycus.com/knowledge-hub/view-kh/research-report/2025-purchase-to-pay-trends-hackett-group?utm_source=GA&utm_medium=search-ads&utm_campaign=MOFU_US_MM_Nov%2B2025";
    const roiBtn = document.getElementById("roiCalculatorCTA");

    if (!roiBtn) return;

    roiBtn.addEventListener("click", function() {
        const params = new URLSearchParams(window.location.search);
        const viewPDF = params.get("viewPDF") === "true";

        if (viewPDF) {
            // Open PDF in a new tab
            window.open(pdfUrl, "_blank");
        } else {
            // Scroll to leadForm section
            const form = document.getElementById("leadForm");
            if (form) {
                form.scrollIntoView({ behavior: "smooth" });
            }
        }
    });
});



document.addEventListener("DOMContentLoaded", function() {
    const pdfUrl = "https://www.zycus.com/knowledge-hub/view-kh/research-report/2025-purchase-to-pay-trends-hackett-group?utm_source=GA&utm_medium=search-ads&utm_campaign=MOFU_US_MM_Nov%2B2025";
    const floatBtn = document.getElementById("floatCTA");

    if (!floatBtn) return;

    floatBtn.addEventListener("click", function() {
        const params = new URLSearchParams(window.location.search);
        const viewPDF = params.get("viewPDF") === "true";

        if (viewPDF) {
            // Open PDF in a new tab
            window.open(pdfUrl, "_blank");
        } else {
            // Scroll to leadForm section
            const form = document.getElementById("leadForm");
            if (form) {
                form.scrollIntoView({ behavior: "smooth" });
            }
        }
    });
});






</script>

<?php echo do_shortcode('[elementor-template id="241713"]'); ?>
<script>
document.addEventListener("DOMContentLoaded", function() {
  const button = document.querySelector("#scroll-button");
  if (!button) return;

  window.addEventListener("scroll", function() {
    if (window.scrollY > 900) {
      button.classList.add("visible");
    } else {
      button.classList.remove("visible");
    }
  });
});
</script>



<?php
get_footer(); // This includes the footer.php file
?>

