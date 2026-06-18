<?php
/*
Template Name: Negotiation Debt Calculator
Description: Custom page template for the Zycus Negotiation Debt Calculator with Gravity Form 422 gate
*/

/**
 * CRITICAL: Enqueue Gravity Forms scripts BEFORE get_header().
 * Required when the form is inside a hidden modal — without this,
 * GF assets won't load and the form will render empty.
 */
if ( function_exists( 'gravity_form_enqueue_scripts' ) ) {
    gravity_form_enqueue_scripts( 422, true );
}

get_header();
?>

<style>
/* ═══ ROOT-SCOPED STYLES (no <html>/<head>/<body> — get_header already emitted those) ═══ */
#ndc-app *{box-sizing:border-box;margin:0;padding:0}
#ndc-app .svg{ height;100px;}
#ndc-app .card .svg{ height;100px;}
#ndc-app{font-family:'DM Sans',system-ui,sans-serif;background:#060B18;-webkit-font-smoothing:antialiased;overflow-x:hidden;min-height:100vh}
body.modal-open{overflow:hidden}

/* Pull DM Sans + Space Mono — using @import inside style is fine, but link tag in body is invalid */
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600;700;800;900&family=Space+Mono:wght@400;700&display=swap');

/* ═══ KEYFRAMES ═══ */
@keyframes float{0%,100%{transform:translateY(0)}50%{transform:translateY(-20px)}}
@keyframes slideUp{from{opacity:0;transform:translateY(40px)}to{opacity:1;transform:translateY(0)}}
@keyframes slideDown{from{opacity:0;transform:translateY(-20px)}to{opacity:1;transform:translateY(0)}}
@keyframes slideIn{from{opacity:0;transform:translateX(-30px)}to{opacity:1;transform:translateX(0)}}
@keyframes slideInR{from{opacity:0;transform:translateX(30px)}to{opacity:1;transform:translateX(0)}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
@keyframes scaleIn{from{opacity:0;transform:scale(0.92)}to{opacity:1;transform:scale(1)}}
@keyframes countUp{from{opacity:0;transform:translateY(20px) scale(0.95)}to{opacity:1;transform:translateY(0) scale(1)}}
@keyframes glow{0%,100%{box-shadow:0 0 20px rgba(21,193,159,0.2)}50%{box-shadow:0 0 50px rgba(21,193,159,0.4)}}
@keyframes spin{to{transform:rotate(360deg)}}
@keyframes dash{to{stroke-dashoffset:0}}
@keyframes pulseRing{0%{transform:scale(1);opacity:0.4}100%{transform:scale(2.5);opacity:0}}
@keyframes orb1{0%{transform:translate(0,0) scale(1)}33%{transform:translate(100px,-60px) scale(1.2)}66%{transform:translate(-60px,80px) scale(0.8)}100%{transform:translate(0,0) scale(1)}}
@keyframes orb2{0%{transform:translate(0,0)}33%{transform:translate(-80px,50px)}66%{transform:translate(50px,-70px)}100%{transform:translate(0,0)}}
@keyframes gridPulse{0%,100%{opacity:0.03}50%{opacity:0.08}}
@keyframes dotFloat{0%,100%{transform:translateY(0);opacity:0.3}50%{transform:translateY(-30px);opacity:0.8}}
@keyframes barGrow{from{transform:scaleX(0)}to{transform:scaleX(1)}}
@keyframes numberTick{from{opacity:0;transform:translateY(8px)}to{opacity:1;transform:translateY(0)}}
@keyframes modalFadeIn{from{opacity:0}to{opacity:1}}
@keyframes modalSlideUp{from{opacity:0;transform:translateY(40px) scale(0.96)}to{opacity:1;transform:translateY(0) scale(1)}}

#ndc-app .au{animation:slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;opacity:0}
#ndc-app .ad{animation:slideDown 0.6s cubic-bezier(0.16,1,0.3,1) forwards;opacity:0}
#ndc-app .ai{animation:slideIn 0.6s cubic-bezier(0.16,1,0.3,1) forwards;opacity:0}
#ndc-app .air{animation:slideInR 0.6s cubic-bezier(0.16,1,0.3,1) forwards;opacity:0}
#ndc-app .af{animation:fadeIn 0.8s ease forwards;opacity:0}
#ndc-app .as{animation:scaleIn 0.5s cubic-bezier(0.16,1,0.3,1) forwards;opacity:0}
#ndc-app .ac{animation:countUp 1s cubic-bezier(0.16,1,0.3,1) forwards;opacity:0}
#ndc-app .d1{animation-delay:.1s}
#ndc-app .d2{animation-delay:.2s}
#ndc-app .d3{animation-delay:.3s}
#ndc-app .d4{animation-delay:.4s}
#ndc-app .d5{animation-delay:.5s}
#ndc-app .d6{animation-delay:.6s}
#ndc-app .d7{animation-delay:.7s}
#ndc-app .d8{animation-delay:.8s}
#ndc-app .d9{animation-delay:.9s}
#ndc-app .d10{animation-delay:1s}

/* ═══ BACKGROUNDS ═══ */
#ndc-app .orb{position:absolute;border-radius:50%;filter:blur(100px);pointer-events:none}
#ndc-app .orb-1{width:600px;height:600px;background:radial-gradient(circle,rgba(21,193,159,0.18),transparent 70%);top:-150px;right:-150px;animation:orb1 22s ease-in-out infinite}
#ndc-app .orb-2{width:500px;height:500px;background:radial-gradient(circle,rgba(0,61,165,0.30),transparent 70%);bottom:-100px;left:-150px;animation:orb2 28s ease-in-out infinite}
#ndc-app .orb-3{width:350px;height:350px;background:radial-gradient(circle,rgba(0,149,200,0.22),transparent 70%);top:35%;left:25%;animation:orb1 18s ease-in-out infinite reverse}

#ndc-app .dot-grid{position:absolute;inset:0;background-image:radial-gradient(rgba(255,255,255,0.10) 1px,transparent 1px);background-size:40px 40px;animation:gridPulse 6s ease-in-out infinite;pointer-events:none}

/* ═══ CARDS ═══ */
#ndc-app .card{background:#fff;border:1px solid rgba(0,0,0,0.06);border-radius:20px;padding:24px;box-shadow:0 1px 3px rgba(0,0,0,0.03);transition:all 0.3s}
#ndc-app .card:hover{box-shadow:0 8px 30px rgba(0,0,0,0.06);transform:translateY(-2px)}
#ndc-app .card-accent{border-left:4px solid}
#ndc-app .glass{background:rgba(255,255,255,0.04);backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);border:1px solid rgba(255,255,255,0.08);border-radius:20px}

/* ═══ INPUTS ═══ */
#ndc-app input[type=range]{-webkit-appearance:none;appearance:none;height:6px;border-radius:50px;outline:none;cursor:pointer;transition:all 0.3s}
#ndc-app input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;height:22px;width:22px;border-radius:50%;background:#003DA5;cursor:pointer;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,61,165,0.4);transition:all 0.2s}
#ndc-app input[type=range]::-webkit-slider-thumb:hover{transform:scale(1.2);box-shadow:0 4px 16px rgba(0,61,165,0.5)}
#ndc-app input[type=range]::-webkit-slider-thumb:active{transform:scale(0.95)}
#ndc-app select{-webkit-appearance:none;appearance:none;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60' fill='%23003DA5' viewBox='0 0 24 24'%3E%3Cpath d='M7 10l5 5 5-5H7z'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:right 16px center;background-size:20px 20px;transition:all 0.3s;font-size:16px;padding-right:48px !important;cursor:pointer}
#ndc-app select:hover{border-color:#003DA5 !important;background-color:#fff !important}
#ndc-app select:focus{border-color:#003DA5 !important;box-shadow:0 0 0 3px rgba(0,61,165,0.12)}

/* Band cards */
#ndc-app .band-card{transition:all 0.25s cubic-bezier(0.16,1,0.3,1);cursor:pointer;position:relative;overflow:hidden}
#ndc-app .band-card:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,0.06)}
#ndc-app .band-card::after{content:'';position:absolute;inset:0;background:linear-gradient(135deg,transparent 60%,rgba(0,61,165,0.03));pointer-events:none;opacity:0;transition:opacity 0.3s}
#ndc-app .band-card:hover::after{opacity:1}

/* ═══ BUTTONS — Zycus Brand, all 50px radius ═══ */
#ndc-app .btn-p{transition:all 0.3s cubic-bezier(0.16,1,0.3,1);cursor:pointer;border:none;position:relative;overflow:hidden;border-radius:50px !important;font-family:'DM Sans',system-ui,sans-serif}
#ndc-app .btn-p:hover{transform:translateY(-3px);box-shadow:0 12px 40px rgba(0,61,165,0.4)}
#ndc-app .btn-p:active{transform:translateY(0) scale(0.98)}
#ndc-app .btn-g{transition:all 0.3s;cursor:pointer;border:none;border-radius:50px !important;font-family:'DM Sans',system-ui,sans-serif}
#ndc-app .btn-g:hover{background:rgba(255,255,255,0.08) !important}

/* Hero CTA: outlined, fills on hover (no muddy blue glow on transparent button) */
#ndc-app .btn-hero-outline{
  background:transparent !important;
  border:2px solid rgba(255,255,255,0.95) !important;
  color:#fff !important;
  transition:all 0.3s cubic-bezier(0.16,1,0.3,1) !important;
}
#ndc-app .btn-hero-outline:hover{
  background:rgba(255,255,255,1) !important;
  color:#003DA5 !important;
  transform:translateY(-3px) !important;
  box-shadow:0 12px 40px rgba(255,255,255,0.25) !important;
}

#ndc-app button{border-radius:50px}

/* Loading */
#ndc-app .ld-ring{width:140px;height:140px;position:relative}
#ndc-app .ld-ring svg{animation:spin 2.5s linear infinite}
#ndc-app .ld-ring .tk{stroke:rgba(255,255,255,0.06);fill:none;stroke-width:3}
#ndc-app .ld-ring .pg{stroke:#15c19f;fill:none;stroke-width:3;stroke-linecap:round;stroke-dasharray:350;stroke-dashoffset:350;animation:dash 3s ease-in-out forwards}

/* Stat numbers */
#ndc-app .sn{font-family:'Space Mono','DM Sans',monospace;letter-spacing:-0.03em}

/* Scrollbar (page-level) */
#ndc-app::-webkit-scrollbar{width:5px}
#ndc-app::-webkit-scrollbar-track{background:transparent}
#ndc-app::-webkit-scrollbar-thumb{background:rgba(255,255,255,0.08);border-radius:50px}
#ndc-app::-webkit-scrollbar-thumb:hover{background:rgba(255,255,255,0.15)}

/* Quiz live counter */
#ndc-app .live-counter{position:fixed;top:50%;right:24px;transform:translateY(-50%);z-index:40;pointer-events:none}
@media(max-width:1100px){#ndc-app .live-counter{display:none}}

/* Floating particles */
#ndc-app .particle{position:absolute;width:4px;height:4px;border-radius:50%;background:rgba(21,193,159,0.5);pointer-events:none}

/* Boot fallback */
#ndc-boot-fallback{
  position:fixed;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;
  background:#060B18;color:#fff;text-align:center;padding:24px;z-index:1;
}
#ndc-boot-fallback .ndc-boot-spinner{
  width:48px;height:48px;border:3px solid rgba(255,255,255,0.1);border-top-color:#15c19f;border-radius:50%;
  animation:spin 1s linear infinite;margin-bottom:18px;
}
#ndc-boot-fallback h2{font-size:18px;font-weight:700;margin-bottom:6px;color:rgba(255,255,255,0.9)}
#ndc-boot-fallback p{font-size:13px;color:rgba(255,255,255,0.4)}

/* ═══════════════════════════════════════════════════
   GRAVITY FORM MODAL — popup gate (mobile-friendly)
   ═══════════════════════════════════════════════════ */
.gf-modal-overlay{
  position:fixed;
  inset:0;
  z-index:999999;
  background:#0e285f;
  backdrop-filter:blur(12px);
  -webkit-backdrop-filter:blur(12px);
  display:none;
  align-items:flex-start;
  justify-content:center;
  padding:24px;
  overflow-y:auto;
  -webkit-overflow-scrolling:touch;
}
.gf-modal-overlay.active{
  display:flex;
  animation:modalFadeIn 0.3s ease forwards;
}
.gf-modal{
  position:relative;
  width:100%;
  max-width:480px;
  margin:auto;
  background:#0C1425;
  border:1px solid rgba(255,255,255,0.08);
  border-radius:24px;
  padding:40px 32px;
  box-shadow:0 30px 80px rgba(0,0,0,0.6);
  animation:modalSlideUp 0.4s cubic-bezier(0.16,1,0.3,1) forwards;
}
.gf-modal-close{
  position:absolute;
  top:14px;
  right:14px;
  width:36px;
  height:36px;
  border-radius:50%;
  background:rgba(255,255,255,0.08);
  border:1px solid rgba(255,255,255,0.12);
  color:#fff;
  cursor:pointer;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:18px;
  line-height:1;
  transition:all 0.25s;
  z-index:2;
}
.gf-modal-close:hover{background:rgba(255,255,255,0.15);transform:rotate(90deg)}
.gf-modal-icon{font-size:44px;text-align:center;margin-bottom:14px}
.gf-modal-title{font-size:24px;font-weight:900;color:#fff;text-align:center;letter-spacing:-0.01em}
.gf-modal-sub{font-size:13px;color:rgba(255,255,255,0.5);margin-top:8px;text-align:center;padding-bottom:25px;line-height:1.5}

/* Gravity Form styling inside modal — Zycus brand */
.gf-modal .gform_wrapper{margin:0 !important}
.gf-modal .gform_wrapper form{margin:0 !important}
.gf-modal .gform_heading{display:none !important}
.gf-modal .gform_body ul.gform_fields,
.gf-modal .gform_wrapper .gform_fields{
  display:flex !important;
  flex-direction:column !important;
  gap:14px !important;
  list-style:none !important;
  padding:0 !important;
  margin:0 !important;
}
.gf-modal .gfield{
  width:100% !important;
  padding:0 !important;
  margin:0 !important;
  list-style:none !important;
}
.gf-modal .gfield_label,
.gf-modal .gform_wrapper label.gfield_label{
  display:block !important;
  font-size:11px !important;
  font-weight:700 !important;
  color:rgba(255,255,255,0.4) !important;
  text-transform:uppercase !important;
  letter-spacing:0.1em !important;
  margin-bottom:6px !important;
  padding:0 !important;
}
.gf-modal .gfield_required{color:#15c19f !important;margin-left:3px}
.gf-modal input[type="text"],
.gf-modal input[type="email"],
.gf-modal input[type="tel"],
.gf-modal input[type="url"],
.gf-modal input[type="number"],
.gf-modal textarea,
.gf-modal select{
  width:100% !important;
  padding:14px 18px !important;
  border-radius:12px !important;
  font-size:16px !important;
  background:rgba(255,255,255,0.05) !important;
  border:1px solid rgba(255,255,255,0.08) !important;
  color:#fff !important;
  outline:none !important;
  font-family:'DM Sans',system-ui,sans-serif !important;
  box-shadow:none !important;
  transition:all 0.25s !important;
  -webkit-appearance:none;
  appearance:none;
}
.gf-modal input::placeholder,
.gf-modal textarea::placeholder{color:rgba(255,255,255,0.3) !important}
.gf-modal input:focus,
.gf-modal textarea:focus,
.gf-modal select:focus{
  border-color:#15c19f !important;
  background:rgba(255,255,255,0.08) !important;
  box-shadow:0 0 0 3px rgba(21,193,159,0.15) !important;
}
.gf-modal select option{background:#0C1425;color:#fff}

/* Submit button */
.gf-modal .gform_footer{margin-top:24px !important;padding:0 !important}
.gf-modal .gform_footer input[type="submit"],
.gf-modal .gform_button,
.gf-modal input.gform_button{
  width:100% !important;
  padding:16px 24px !important;
  border-radius:50px !important;
  font-size:15px !important;
  font-weight:700 !important;
  background:linear-gradient(135deg,#003DA5,#0095C8) !important;
  color:#fff !important;
  border:none !important;
  cursor:pointer !important;
  transition:all 0.3s !important;
  font-family:'DM Sans',system-ui,sans-serif !important;
  letter-spacing:0.01em !important;
  box-shadow:0 8px 24px rgba(0,61,165,0.35) !important;
  -webkit-appearance:none;
  appearance:none;
}
.gf-modal .gform_footer input[type="submit"]:hover{
  transform:translateY(-2px) !important;
  box-shadow:0 12px 32px rgba(0,61,165,0.45) !important;
}

.gf-modal .gfield_error input,
.gf-modal .gfield_error textarea,
.gf-modal .gfield_error select{
  border-color:#EF4444 !important;
  background:rgba(239,68,68,0.06) !important;
}
.gf-modal .validation_message,
.gf-modal .gfield_validation_message,
.gf-modal .gform_validation_errors{
  color:#FCA5A5 !important;
  background:rgba(239,68,68,0.08) !important;
  border:1px solid rgba(239,68,68,0.2) !important;
  border-radius:10px !important;
  font-size:12px !important;
  padding:10px 14px !important;
  margin-top:6px !important;
}
.gf-modal .gform_confirmation_message{
  color:#fff !important;
  text-align:center !important;
  padding:14px !important;
  font-size:14px !important;
}

/* Hide GF honeypot field */
.gf-modal .gform_validation_container,
.gf-modal li.gform_validation_container,
.gf-modal .gform_validation_container input,
.gf-modal .gform_validation_container label{
  display:none !important;
  visibility:hidden !important;
  height:0 !important;
  overflow:hidden !important;
  position:absolute !important;
  left:-9999px !important;
}

.gf-modal-privacy{
  font-size:11px;
  color:rgba(255,255,255,0.3);
  text-align:center;
  margin-top:18px;
  line-height:1.5;
}
.gf-modal-privacy a{color:#15c19f;text-decoration:none}
.gf-modal-privacy a:hover{text-decoration:underline}

/* ═══════════════════════════════════════════════════
   RESPONSIVE
   ═══════════════════════════════════════════════════ */
@media (max-width: 1024px){
  #ndc-app .live-counter{display:none}
}

@media (max-width: 768px){
  .gf-modal-overlay{padding:0;align-items:stretch}
  .gf-modal{
    max-width:100%;
    min-height:100vh;
    border-radius:0;
    margin:0;
    padding:60px 20px 40px;
    border:none;
    display:flex;
    flex-direction:column;
    justify-content:center;
  }
  .gf-modal-close{top:20px;right:20px;width:40px;height:40px}
  .gf-modal-icon{font-size:38px}
  .gf-modal-title{font-size:21px}
  .gf-modal-sub{font-size:13px}

  #ndc-app .landing-hero h1{font-size:32px !important}
  #ndc-app .landing-hero p{font-size:15px !important}
  #ndc-app .landing-cta{padding:18px 36px !important;font-size:15px !important;width:100% !important;max-width:340px}
  #ndc-app .landing-stats{flex-direction:column !important;gap:1px !important;width:100%;max-width:340px}
  #ndc-app .landing-stats > div{width:100% !important;border-left:none !important;border-top:1px solid rgba(255,255,255,0.06)}
  #ndc-app .landing-stats > div:first-child{border-top:none}

  #ndc-app .wizard-container{padding:24px 16px !important}
  #ndc-app .wizard-card{padding:20px !important}
  #ndc-app .wizard-step-icon{width:48px !important;height:48px !important;font-size:24px !important}
  #ndc-app .wizard-step-title{font-size:22px !important}
  #ndc-app .wizard-nav{flex-direction:column-reverse;gap:10px}
  #ndc-app .wizard-nav button{width:100%}

  #ndc-app .results-debt{font-size:48px !important}
  #ndc-app .results-debt-sub{font-size:15px !important}
  #ndc-app .results-grid-4{grid-template-columns:repeat(2,1fr) !important;gap:10px !important}
  #ndc-app .results-roi-grid{grid-template-columns:repeat(3,1fr) !important;gap:8px !important}
  #ndc-app .results-cta-buttons{flex-direction:column !important;width:100%}
  #ndc-app .results-cta-buttons button{width:100% !important;max-width:340px;margin:0 auto}
  #ndc-app .results-cta-card{padding:36px 20px !important}
  #ndc-app .results-cta-card h3{font-size:21px !important}
  #ndc-app .results-resolution-row{flex-direction:column !important;align-items:flex-start !important;gap:10px !important}
  #ndc-app .results-resolution-row > span:last-child{align-self:flex-end}

  #ndc-app .waterfall-label{width:90px !important;font-size:11px !important}
  #ndc-app .waterfall-value{width:60px !important;font-size:11px !important}

  #ndc-app .method-grid{grid-template-columns:1fr !important}

  #ndc-app .landing-trust-strip{padding:0 12px}
  #ndc-app .landing-trust-strip span{font-size:11px !important;padding:5px 10px !important}
}

@media (max-width: 480px){
  #ndc-app .landing-hero h1{font-size:28px !important}
  #ndc-app .results-debt{font-size:40px !important}
  #ndc-app .results-grid-4{grid-template-columns:1fr !important}
  #ndc-app .results-roi-grid{grid-template-columns:1fr !important}
  .gf-modal{padding:50px 16px 32px}
  #ndc-app .wizard-card{padding:16px !important}
  #ndc-app .band-card-mobile{padding:12px !important}
}
</style>

<!-- ═══ GRAVITY FORM MODAL ═══ -->
<div id="gfModalOverlay" class="gf-modal-overlay" role="dialog" aria-modal="true" aria-labelledby="gfModalTitle">
  <div class="gf-modal">
    <button type="button" class="gf-modal-close" id="gfModalClose" aria-label="Close">×</button>
    <div class="gf-modal-icon">📊</div>
    <h2 id="gfModalTitle" class="gf-modal-title">Your results are ready</h2>
    <p class="gf-modal-sub">Enter your details to unlock your full diagnostic report.</p>
    <?php
    /**
     * Render Gravity Form 422 with proper guards.
     * Falls back to clear error messages so the issue is visible during development.
     */
    if ( ! class_exists( 'GFForms' ) ) {
        echo '<div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:16px;color:#FCA5A5;font-size:13px;text-align:center;">⚠️ Gravity Forms plugin is not active. Please activate it from the WordPress admin.</div>';
    } elseif ( class_exists( 'GFAPI' ) && ! GFAPI::form_id_exists( 422 ) ) {
        echo '<div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:16px;color:#FCA5A5;font-size:13px;text-align:center;">⚠️ Gravity Form ID <strong>422</strong> does not exist.<br>Please verify the form ID in <strong>WordPress Admin → Forms</strong>.</div>';
    } else {
        // Render form 422 — params: form_id, display_title, display_description, display_inactive, field_values, ajax
        gravity_form( 422, false, false, false, null, true );
    }
    ?>
    <p class="gf-modal-privacy">By submitting, you agree to receive communications from Zycus. <a href="https://www.zycus.com/privacy-policy/" target="_blank" rel="noopener">Privacy Policy</a></p>
  </div>
</div>

<!-- ═══ APP ROOT ═══ -->
<div id="ndc-app">
  <noscript>
    <div style="padding:60px 24px;text-align:center;color:#fff;background:#060B18;min-height:100vh">
      <h2 style="font-size:24px;margin-bottom:12px">JavaScript Required</h2>
      <p style="color:rgba(255,255,255,0.5)">Please enable JavaScript to use the Negotiation Debt Calculator.</p>
    </div>
  </noscript>
  <div id="root">
    <div id="ndc-boot-fallback">
      <div class="ndc-boot-spinner"></div>
      <h2>Loading Negotiation Debt Calculator</h2>
      <p>Preparing your diagnostic…</p>
    </div>
  </div>
</div>

<!-- ═══ React (production builds) + Babel ═══ -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.2.0/umd/react.production.min.js" crossorigin></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.2.0/umd/react-dom.production.min.js" crossorigin></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/babel-standalone/7.23.9/babel.min.js"></script>

<script type="text/babel" data-presets="env,react">
const {useState,useEffect,useRef,useCallback,useMemo}=React;

// ═══ ENGINE (v2.0 — adds Advance Payment Disbursement + APD risk premium) ═══
const C={teal:"#15c19f",tealDark:"#00A896",tealLight:"#E6FAF7",deepBlue:"#003DA5",blueMid:"#2461db",sky:"#0095C8",navy:"#001a5e",navyDark:"#060B18",navyLight:"#0C1425",amber:"#FFBF3F",purple:"#6244BB",green:"#10B981",lime:"#84CC16",amberTier:"#F59E0B",red:"#EF4444",g50:"#F8FAFC",g100:"#F1F5F9",g200:"#E2E8F0",g400:"#94A3B8",g600:"#64748B",white:"#FFFFFF"};
const IND={tech_saas:{label:"Technology / SaaS",esc:0.065,sav:0.12,mav:0.22,ar:0.55,dpo:48,rs:0.18},manufacturing:{label:"Manufacturing",esc:0.035,sav:0.05,mav:0.18,ar:0.40,dpo:55,rs:0.08},healthcare:{label:"Healthcare & Life Sciences",esc:0.03,sav:0.045,mav:0.25,ar:0.45,dpo:62,rs:0.10},retail_cpg:{label:"Retail & CPG",esc:0.04,sav:0.06,mav:0.30,ar:0.35,dpo:45,rs:0.12},financial:{label:"Financial Services",esc:0.035,sav:0.055,mav:0.28,ar:0.50,dpo:38,rs:0.14},energy:{label:"Energy & Utilities",esc:0.05,sav:0.05,mav:0.15,ar:0.30,dpo:75,rs:0.06},government:{label:"Government / Public Sector",esc:0.025,sav:0.035,mav:0.12,ar:0.25,dpo:90,rs:0.05},professional:{label:"Professional Services",esc:0.045,sav:0.065,mav:0.20,ar:0.48,dpo:52,rs:0.13}};
const PERC={tech_saas:{p10:14.5,p25:17.1,p50:19.7,p75:22.4,p90:25.1},manufacturing:{p10:8.9,p25:10.9,p50:13.1,p75:15.4,p90:17.5},healthcare:{p10:9.8,p25:11.6,p50:13.8,p75:15.9,p90:18.1},retail_cpg:{p10:10.2,p25:12.4,p50:14.6,p75:16.9,p90:19.2},financial:{p10:8.4,p25:10.4,p50:12.5,p75:14.8,p90:17.0},energy:{p10:7.2,p25:8.9,p50:10.8,p75:12.9,p90:15.1},government:{p10:5.1,p25:6.5,p50:8.2,p75:10.1,p90:12.0},professional:{p10:10.6,p25:12.8,p50:15.1,p75:17.6,p90:20.0}};
const REG_DAMP={tech_saas:{cd:1.00,rd:1.00,vol:1.00},manufacturing:{cd:0.95,rd:1.00,vol:1.00},healthcare:{cd:0.65,rd:0.70,vol:0.75},retail_cpg:{cd:1.00,rd:1.00,vol:1.00},financial:{cd:0.75,rd:0.80,vol:0.85},energy:{cd:0.55,rd:0.60,vol:0.60},government:{cd:0.40,rd:0.50,vol:0.45},professional:{cd:1.00,rd:1.00,vol:1.00}};
const DPO_MAP={"Advance — monthly prepay":-15,"Advance — quarterly prepay":-45,"Advance — annual prepay":-180,"Milestone (on delivery)":0,"Net 15":15,"Net 30":30,"Net 45":45,"Net 60":60,"Net 90":90};
const getTier=p=>p<3?{l:"OPTIMIZED",c:C.green,bg:"rgba(16,185,129,0.08)"}:p<8?{l:"EMERGING",c:C.lime,bg:"rgba(132,204,22,0.08)"}:p<12?{l:"ELEVATED",c:C.amberTier,bg:"rgba(245,158,11,0.08)"}:{l:"CRITICAL",c:C.red,bg:"rgba(239,68,68,0.08)"};
const fmt=n=>n>=1e9?`$${(n/1e9).toFixed(1)}B`:n>=1e6?`$${(n/1e6).toFixed(1)}M`:n>=1e3?`$${(n/1e3).toFixed(0)}K`:`$${n.toFixed(0)}`;
const fP=n=>`${n.toFixed(1)}%`;

function calc(inp){const S=inp.spend,ind=IND[inp.industry]||IND.tech_saas,damp=REG_DAMP[inp.industry]||REG_DAMP.tech_saas,u=inp.benchmarkLevel/100,e=inp.escalation/100;const PED_raw=S*(Math.pow(1+e,inp.duration)-1)*u,PED_ceiling=S*0.15,PED=Math.min(PED_raw,PED_ceiling),PED_capped=PED_raw>PED_ceiling;const RD=S*(inp.autoRenew/100)*ind.rs*damp.rd,hs=inp.historicalSavings/100,SLD=S*Math.max(0,0.10-hs)*0.50,dpBase=DPO_MAP[inp.paymentTerms]||30,advPct=inp.advancePct/100,advanceDays=dpBase<=0?dpBase:-30,creditDays=dpBase>0?dpBase:ind.dpo,dpC=advPct*advanceDays+(1-advPct)*creditDays,WC=Math.max(0,S*((ind.dpo-dpC)/365)*0.09),advDays=Math.abs(Math.min(0,dpC)),APD=S*advPct*(advDays/365)*0.03,VOL=S*(1-inp.volumeCapture/100)*0.03*damp.vol,REB=S*(inp.rebateApplicable/100)*0.15*(inp.rebateTracking/100),TOD=WC+VOL+REB+APD,CD=S*(inp.maverickSpend/100)*0.18*damp.cd;const rawTOTAL=PED+RD+SLD+TOD+CD,softCap=S*0.25,hardCeil=S*0.35;let TOTAL=rawTOTAL,capped=false;if(rawTOTAL>softCap){capped=true;const excess=rawTOTAL-softCap;TOTAL=Math.min(softCap+(hardCeil-softCap)*(1-Math.exp(-excess/softCap)),hardCeil)}const pct=(TOTAL/S)*100,rawPct=(rawTOTAL/S)*100,g=0.03,yr1=TOTAL,yr2=yr1*(1+g),yr3=yr2*(1+g),cum3=yr1*((Math.pow(1+g,3)-1)/g),npv3=yr1/1.09+yr2/Math.pow(1.09,2)+yr3/Math.pow(1.09,3);const fq=[inp.spendQ,inp.escalationQ,inp.durationQ,inp.benchmarkLevelQ,inp.autoRenewQ,inp.historicalSavingsQ,inp.reviewedQ,inp.formalTrackingQ,inp.termsImplementedQ,inp.industryQ,inp.paymentTermsQ,inp.advancePctQ,inp.volumeCaptureQ,inp.rebateTrackingQ,inp.rebateApplicableQ,inp.maverickSpendQ,inp.auditFreqQ,inp.slaEnforcedQ],conf=fq.reduce((a,q)=>a+q,0)/fq.length,activeCount=fq.filter(q=>q>0).length;const pc=PERC[inp.industry]||PERC.tech_saas,pBands=[{p:10,v:pc.p10},{p:25,v:pc.p25},{p:50,v:pc.p50},{p:75,v:pc.p75},{p:90,v:pc.p90}];let percRank=95;if(pct<=pBands[0].v)percRank=5;else if(pct>=pBands[4].v)percRank=95;else{for(let i=0;i<pBands.length-1;i++){if(pct>=pBands[i].v&&pct<pBands[i+1].v){percRank=pBands[i].p+(pct-pBands[i].v)/(pBands[i+1].v-pBands[i].v)*(pBands[i+1].p-pBands[i].p);break}}}percRank=Math.round(percRank);const ms=[inp.autoRenew/100,1-inp.reviewed/100,1-inp.volumeCapture/100,inp.maverickSpend/50,inp.rebateTracking/30,inp.slaEnforced?0:1,inp.benchmarkLevel/70],mA2=ms.reduce((a,v)=>a+v,0)/ms.length,mV=ms.reduce((a,v)=>a+Math.pow(v-mA2,2),0)/ms.length,inconsistent=mV>0.08,displayMode=conf<0.25?"tagged":conf<0.50?"tagged":"full";return{PED,RD,SLD,TOD,CD,WC,VOL,REB,APD,TOTAL,pct,rawPct,capped,yr1,yr2,yr3,cum3,npv3,conf,u,activeCount,percRank,inconsistent,PED_capped,PED_raw,displayMode,bd:[{n:"Price Erosion",v:PED,c:C.deepBlue,r:0.25},{n:"Renewal",v:RD,c:C.sky,r:0.35},{n:"Savings Leakage",v:SLD,c:C.teal,r:0.30},{n:"Terms Optimization",v:TOD,c:C.purple,r:0.25},{n:"Compliance",v:CD,c:C.amber,r:0.35}],comp:[{y:"Year 1",dn:yr1,ta:yr1*0.70},{y:"Year 2",dn:yr1+yr2,ta:yr1*0.70+yr2*0.50},{y:"Year 3",dn:cum3,ta:yr1*0.70+yr2*0.50+yr3*0.35}],pm:[{n:"Price Erosion",di:PED,urg:inp.benchmarkLevel>50?70:inp.benchmarkLevel>20?40:15,c:C.deepBlue},{n:"Renewal",di:RD,urg:100-inp.reviewed,c:C.sky},{n:"Savings Leakage",di:SLD,urg:inp.formalTracking?25:65,c:C.teal},{n:"Terms Opt.",di:TOD,urg:inp.rebateTracking>20?60:inp.rebateTracking>8?35:15,c:C.purple},{n:"Compliance",di:CD,urg:inp.slaEnforced?20:75,c:C.amber}]}}

// ═══ BANDS ═══
const BANDS={autoRenew:{label:"How many of your contracts auto-renew without active renegotiation?",tip:"Think about your last renewal cycle.",opts:[{l:"Nearly all are renegotiated",d:"Proactive renewal management",v:10},{l:"Most are renegotiated",d:"Strong discipline with some stragglers",v:25},{l:"About half get reviewed",d:"Core managed, tail rolls over",v:50},{l:"Few get renegotiated",d:"Only top-tier get attention",v:70},{l:"Almost none — they just roll over",d:"Renewals on autopilot",v:85}]},historicalSavings:{label:"When your team does renegotiate, how much do they typically save?",tip:"Think about your last 5 successful renegotiations.",opts:[{l:"Minimal — under 3%",d:"Suppliers hold firm",v:2},{l:"Moderate — around 5%",d:"Typical mid-market",v:5},{l:"Strong — around 8%",d:"Skilled negotiators",v:8},{l:"Exceptional — 12%+",d:"World-class capability",v:12}]},reviewed:{label:"How many contracts get a proper review before renewal?",tip:"Best-in-class: 90%+.",opts:[{l:"Almost none",d:"Renewals sneak up on us",v:10},{l:"Some — maybe a quarter",d:"We catch the big ones",v:25},{l:"About half",d:"Hit or miss",v:50},{l:"Most — 75%+",d:"Structured calendar",v:78},{l:"Nearly all — 90%+",d:"Disciplined lifecycle",v:92}]},termsImplemented:{label:"How well are negotiated terms actually enforced?",tip:"The gap between paper and practice.",opts:[{l:"Very few stick",d:"Enforcement is weak",v:30},{l:"Some are enforced",d:"Key terms hold, details slip",v:50},{l:"Most are enforced",d:"Good compliance",v:72},{l:"Nearly all enforced",d:"Tight governance",v:90}]},volumeCapture:{label:"How well do you capture available volume discounts?",tip:"Tier pricing, consolidated purchasing, rebate thresholds.",opts:[{l:"We miss most",d:"Fragmented buying",v:20},{l:"We capture some",d:"Aware but inconsistent",v:40},{l:"We capture most",d:"Active management",v:65},{l:"Nearly all",d:"Centralized optimization",v:88}]},maverickSpend:{label:"How much purchasing happens outside negotiated contracts?",tip:"APQC best: <5%. Typical: 20–40%.",opts:[{l:"Very little",d:"Strong guided buying",v:8},{l:"Some — indirect",d:"Direct managed, indirect less so",v:18},{l:"Significant",d:"Known problem",v:28},{l:"Pervasive",d:"Limited control",v:40}]},benchmarkLevel:{label:"How well do you benchmark escalation clauses against market indices?",tip:"Systematic benchmarking saves 2–4% per contract.",opts:[{l:"Not benchmarked at all",d:"Accept clauses as-is",v:70},{l:"Key contracts only",d:"Top suppliers get checks",v:45},{l:"Most categories",d:"Active monitoring",v:25},{l:"Systematically across portfolio",d:"Every escalation verified",v:10}]},rebateTracking:{label:"How well do you track and claim rebate entitlements?",tip:"Unenforced rebates are among the largest hidden leaks.",opts:[{l:"Not tracked at all",d:"Rarely know or claim",v:30},{l:"Some categories",d:"Key suppliers, ad hoc",v:20},{l:"Most categories",d:"Active management",v:10},{l:"Systematically tracked",d:"Full recovery program",v:3}]},rebateApplicable:{label:"Does your category mix include volume-eligible suppliers?",tip:"Services-heavy orgs have fewer rebate-eligible contracts.",opts:[{l:"Mostly services",d:"Few volume contracts",v:15},{l:"Mix of goods & services",d:"Some eligible",v:50},{l:"Mostly goods/licenses",d:"Many volume clauses",v:85},{l:"Heavy materials",d:"Majority eligible",v:100}]},advancePct:{label:"What share of your spend has any advance or prepay component?",tip:"Advance payments deploy cash before value arrives — a working-capital drag and counterparty risk. Mixed portfolios are common.",opts:[{l:"None — all on credit terms",d:"Standard Net 15–90 across portfolio",v:0},{l:"Small — under 15%",d:"A few retainers or deposit-based contracts",v:10},{l:"Moderate — around 30%",d:"Construction, consulting, or SaaS prepay",v:30},{l:"Significant — around 50%",d:"Major capital projects or annual licenses",v:50},{l:"Most — 70%+ paid in advance",d:"Advance-heavy procurement model",v:75}]}};
const RESMAP=[{d:"Price Erosion",cap:"Merlin ANA",act:"Automated price benchmarking",c:C.deepBlue},{d:"Renewal",cap:"Merlin ANA",act:"Pre-renewal autonomous renegotiation",c:C.sky},{d:"Savings Leakage",cap:"Intake + Data Core",act:"Closed-loop savings tracking",c:C.teal},{d:"Terms Optimization",cap:"Agentic Sourcing",act:"Market-benchmarked terms & rebates",c:C.purple},{d:"Compliance",cap:"AP SmartDesk",act:"Guided buying & monitoring",c:C.amber}];
const BENCH=[{m:"Post-Signature Leakage",l:"11%",s:"WorldCC 2026"},{m:"SLD Benchmark",l:"10%",s:"APQC"},{m:"SLD Coefficient",l:"50%",s:"Ardent Partners"},{m:"Renewal Sensitivity",l:"0.05–0.18",s:"WorldCC+Hackett"},{m:"Maverick Premium",l:"18%",s:"Zycus/Hackett"},{m:"WACC",l:"9%",s:"HBS 2023"},{m:"PED Model",l:"Compound",s:"BLS CPI"},{m:"PED Ceiling",l:"15%",s:"BLS PPI"},{m:"APD Risk Premium",l:"3%",s:"Atradius/Coface/HBS"},{m:"Sanity Cap",l:"25%/35%",s:"WorldCC P99"},{m:"DPO",l:"38–90",s:"Research v2.1"},{m:"Reg. Damp (Gov)",l:"0.40–0.50",s:"FAR Pt 15"},{m:"Reg. Damp (HC)",l:"0.65–0.75",s:"Stark/AKS"},{m:"Reg. Damp (Energy)",l:"0.55–0.60",s:"FERC/PUC"},{m:"Confidence Gates",l:"50%/75%",s:"NN/g UX"}];

// ═══ PARTICLES ═══
function Particles({count=30}){const particles=useMemo(()=>Array.from({length:count},(_,i)=>({id:i,x:Math.random()*100,y:Math.random()*100,size:Math.random()*3+1,dur:Math.random()*8+6,delay:Math.random()*5})),[count]);
return<>{particles.map(p=><div key={p.id} className="particle" style={{left:`${p.x}%`,top:`${p.y}%`,width:p.size,height:p.size,opacity:0.2+Math.random()*0.3,animation:`dotFloat ${p.dur}s ease-in-out ${p.delay}s infinite`}}/>)}</>}

// ═══ COMPONENTS ═══
function Band({bk,value,onChange,onI}){const cfg=BANDS[bk];if(!cfg)return null;const si=cfg.opts.reduce((bi,o,i,a)=>Math.abs(o.v-value)<Math.abs(a[bi].v-value)?i:bi,0);
return<div style={{marginBottom:28}}><div style={{fontSize:15,fontWeight:700,color:"#1E293B",marginBottom:6,lineHeight:1.4}}>{cfg.label}</div>{cfg.tip&&<div style={{fontSize:12,color:"#64748B",marginBottom:14}}>{cfg.tip}</div>}<div style={{display:"flex",flexDirection:"column",gap:10}}>{cfg.opts.map((o,i)=>{const sel=i===si;return<button type="button" key={i} className="band-card band-card-mobile" onClick={()=>{onChange(o.v);onI&&onI()}} style={{width:"100%",textAlign:"left",padding:"14px 16px",borderRadius:14,border:`2px solid ${sel?"#003DA5":"#E2E8F0"}`,background:sel?"linear-gradient(135deg,#EEF4FF,#F0FDFA)":"#fff",display:"flex",alignItems:"center",justifyContent:"space-between",gap:10}}><div style={{display:"flex",alignItems:"center",gap:14,flex:1,minWidth:0}}><div style={{width:20,height:20,borderRadius:"50%",border:`2px solid ${sel?"#003DA5":"#CBD5E1"}`,display:"flex",alignItems:"center",justifyContent:"center",transition:"all 0.3s",flexShrink:0}}>{sel&&<div style={{width:10,height:10,borderRadius:"50%",background:"#003DA5"}}/>}</div><div style={{minWidth:0}}><div style={{fontSize:14,fontWeight:sel?700:500,color:sel?"#0F172A":"#475569"}}>{o.l}</div><div style={{fontSize:11,color:"#94A3B8",marginTop:2}}>{o.d}</div></div></div>{sel&&<span className="sn" style={{fontSize:12,fontWeight:700,background:"linear-gradient(135deg,#003DA5,#0095C8)",color:"#fff",padding:"4px 10px",borderRadius:50,boxShadow:"0 2px 8px rgba(0,61,165,0.3)",flexShrink:0}}>{o.v}%</span>}</button>})}</div></div>}
function Sl({label,value,onChange,min,max,step=1,sfx="%",tip,onI}){const pct=((value-min)/(max-min))*100;return<div style={{marginBottom:28}}><div style={{display:"flex",justifyContent:"space-between",alignItems:"baseline",marginBottom:8}}><span style={{fontSize:15,fontWeight:700,color:"#1E293B"}}>{label}</span><span className="sn" style={{fontSize:22,fontWeight:800,color:C.deepBlue}}>{value}{sfx}</span></div>{tip&&<div style={{fontSize:12,color:"#64748B",marginBottom:10}}>{tip}</div>}<input type="range" min={min} max={max} step={step} value={value} onChange={e=>{onChange(parseFloat(e.target.value));onI&&onI()}} style={{width:"100%",background:`linear-gradient(to right,#003DA5 ${pct}%,#E2E8F0 ${pct}%)`}}/><div style={{display:"flex",justifyContent:"space-between",fontSize:11,color:"#94A3B8",marginTop:6}}><span>{min}{sfx}</span><span>{max}{sfx}</span></div></div>}
function Tg({label,value,onChange,tip,onI}){return<div style={{marginBottom:28}}><div style={{fontSize:15,fontWeight:700,color:"#1E293B"}}>{label}</div>{tip&&<div style={{fontSize:12,color:"#64748B",marginTop:4,marginBottom:10}}>{tip}</div>}<div style={{display:"flex",gap:10,marginTop:8}}>{[true,false].map(v=><button type="button" key={String(v)} onClick={()=>{onChange(v);onI&&onI()}} style={{padding:"10px 24px",borderRadius:50,fontSize:14,fontWeight:600,background:value===v?"linear-gradient(135deg,#003DA5,#0036B0)":"#F1F5F9",color:value===v?"#fff":"#64748B",border:`2px solid ${value===v?"#003DA5":"#E2E8F0"}`,cursor:"pointer",transition:"all 0.3s",boxShadow:value===v?"0 4px 12px rgba(0,61,165,0.3)":"none"}}>{v?"Yes":"No"}</button>)}</div></div>}
function Dr({label,value,onChange,options,tip,onI}){return<div style={{marginBottom:28}}><div style={{fontSize:15,fontWeight:700,color:"#1E293B"}}>{label}</div>{tip&&<div style={{fontSize:12,color:"#64748B",marginTop:4,marginBottom:10}}>{tip}</div>}<select value={value} onChange={e=>{onChange(e.target.value);onI&&onI()}} style={{width:"100%",marginTop:8,padding:"14px 18px",borderRadius:12,fontSize:16,fontWeight:500,background:"#F8FAFC",border:"2px solid #E2E8F0",color:"#0F172A",outline:"none",cursor:"pointer"}}>{options.map(o=><option key={o.value||o} value={o.value||o}>{o.label||o}</option>)}</select></div>}
function SpSl({value,onChange,onI}){
  // Smooth logarithmic slider: $50M to $10000M ($10B), continuous values
  const minV=50,maxV=10000;
  const logMin=Math.log(minV),logMax=Math.log(maxV);
  const sliderToValue=(s)=>Math.round(Math.exp(logMin+(s/1000)*(logMax-logMin)));
  const valueToSlider=(v)=>{const clamped=Math.max(minV,Math.min(maxV,v));return ((Math.log(clamped)-logMin)/(logMax-logMin))*1000};
  const sliderPos=valueToSlider(value);
  const pct=(sliderPos/1000)*100;
  const handleSlider=e=>{const newVal=sliderToValue(parseFloat(e.target.value));onChange(newVal);onI&&onI()};
  const handleInput=e=>{const v=parseFloat(e.target.value)||0;const clamped=Math.max(minV,Math.min(maxV,v));onChange(clamped);onI&&onI()};
  return<div style={{marginBottom:28}}>
    <div style={{display:"flex",justifyContent:"space-between",alignItems:"baseline",marginBottom:8,gap:10,flexWrap:"wrap"}}>
      <span style={{fontSize:15,fontWeight:700,color:"#1E293B"}}>Total Annual Procurement Spend</span>
      <span className="sn" style={{fontSize:24,fontWeight:800,background:"linear-gradient(135deg,#003DA5,#0095C8)",WebkitBackgroundClip:"text",WebkitTextFillColor:"transparent"}}>{fmt(value*1e6)}</span>
    </div>
    <div style={{fontSize:12,color:"#64748B",marginBottom:14}}>Your organization's total addressable procurement spend.</div>
    <input type="range" min={0} max={1000} step={1} value={sliderPos} onChange={handleSlider} style={{width:"100%",background:`linear-gradient(to right,#003DA5 ${pct}%,#E2E8F0 ${pct}%)`}}/>
    <div style={{display:"flex",justifyContent:"space-between",fontSize:11,color:"#94A3B8",marginTop:6}}><span>$50M</span><span>$10B</span></div>
    <div style={{display:"flex",alignItems:"center",gap:10,marginTop:14,padding:"10px 14px",background:"#F8FAFC",border:"1px solid #E2E8F0",borderRadius:12}}>
      <span style={{fontSize:11,fontWeight:700,color:"#64748B",textTransform:"uppercase",letterSpacing:"0.06em"}}>Or enter:</span>
      <span style={{fontSize:14,fontWeight:700,color:"#003DA5"}}>$</span>
      <input type="number" min={minV} max={maxV} step={1} value={value} onChange={handleInput} style={{flex:1,padding:"8px 12px",border:"1px solid #E2E8F0",borderRadius:8,fontSize:14,fontWeight:600,color:"#0F172A",background:"#fff",outline:"none",fontFamily:"'Space Mono', 'DM Sans', monospace"}}/>
      <span style={{fontSize:13,fontWeight:600,color:"#64748B"}}>M</span>
    </div>
  </div>
}

// ═══ CHARTS ═══
function WaterfallChart({data}){const mx=Math.max(...data.map(d=>d.v));const sorted=[...data].sort((a,b)=>b.v-a.v);return<div style={{marginTop:8}}>{sorted.map((d,i)=>{const pct=mx>0?(d.v/mx)*100:0;return<div key={i} className="ai" style={{animationDelay:`${0.2+i*0.12}s`,display:"flex",alignItems:"center",gap:12,marginBottom:14}}><div className="waterfall-label" style={{width:130,fontSize:13,fontWeight:700,color:"#1E293B",textAlign:"right",flexShrink:0}}>{d.n}</div><div style={{flex:1,position:"relative",height:32,background:"#F1F5F9",borderRadius:50,overflow:"hidden",minWidth:0}}><div style={{position:"absolute",left:0,top:0,height:"100%",width:`${pct}%`,background:`linear-gradient(90deg,${d.c},${d.c}CC)`,borderRadius:50,transformOrigin:"left",animation:`barGrow 0.8s ${0.3+i*0.15}s cubic-bezier(0.16,1,0.3,1) forwards`,transform:"scaleX(0)"}}/></div><div className="sn waterfall-value" style={{width:80,fontSize:13,fontWeight:700,color:d.c,textAlign:"right",flexShrink:0}}>{fmt(d.v)}</div></div>})}</div>}
function ProjChart({data}){const mx=Math.max(...data.map(d=>Math.max(d.dn,d.ta)));return<div style={{display:"flex",gap:16,justifyContent:"center",marginTop:12,flexWrap:"wrap"}}>{data.map((d,i)=>{const dnH=(d.dn/mx)*160;const taH=(d.ta/mx)*160;return<div key={i} className="as" style={{animationDelay:`${0.3+i*0.15}s`,textAlign:"center",flex:1,maxWidth:160,minWidth:90}}><div style={{display:"flex",gap:8,justifyContent:"center",alignItems:"flex-end",height:180,marginBottom:12}}><div style={{width:36,borderRadius:"8px 8px 0 0",background:`linear-gradient(180deg,${C.red},${C.red}AA)`,height:dnH,animation:`barGrow 0.8s ${0.4+i*0.2}s cubic-bezier(0.16,1,0.3,1) forwards`,transform:"scaleY(0)",transformOrigin:"bottom"}}><div className="sn" style={{fontSize:10,fontWeight:700,color:C.red,textAlign:"center",marginTop:-18}}>{fmt(d.dn)}</div></div><div style={{width:36,borderRadius:"8px 8px 0 0",background:`linear-gradient(180deg,${C.teal},${C.teal}AA)`,height:taH,animation:`barGrow 0.8s ${0.5+i*0.2}s cubic-bezier(0.16,1,0.3,1) forwards`,transform:"scaleY(0)",transformOrigin:"bottom"}}><div className="sn" style={{fontSize:10,fontWeight:700,color:C.teal,textAlign:"center",marginTop:-18}}>{fmt(d.ta)}</div></div></div><div style={{fontSize:13,fontWeight:700,color:"#1E293B"}}>{d.y}</div></div>})}</div>}
function Gauge({pct}){const tier=getTier(pct);const capped=Math.min(pct,25);const angle=(capped/25)*180;const r=65,cx=80,cy=75;const tiers=[{max:3,c:C.green},{max:8,c:C.lime},{max:12,c:C.amberTier},{max:25,c:C.red}];const nA=Math.PI*(180-angle)/180;const nx=cx+(r-5)*Math.cos(nA),ny=cy-(r-5)*Math.sin(nA);
return<div style={{textAlign:"center",display:"flex",alignItems:"center",justifyContent:"center"}}><svg viewBox="0 0 160 95" style={{width:"100%",maxWidth:240,height:180,display:"block"}}>{tiers.map((t,i)=>{const sp=i===0?0:tiers[i-1].max;const a1=(sp/25)*180,a2=(t.max/25)*180;const r1=Math.PI*(180-a1)/180,r2=Math.PI*(180-a2)/180;return<path key={i} d={`M ${cx+r*Math.cos(r1)} ${cy-r*Math.sin(r1)} A ${r} ${r} 0 0 1 ${cx+r*Math.cos(r2)} ${cy-r*Math.sin(r2)}`} fill="none" stroke={t.c} strokeWidth={10} opacity={0.25}/>})}<line x1={cx} y1={cy} x2={nx} y2={ny} stroke={tier.c} strokeWidth={3} strokeLinecap="round"><animate attributeName="x2" from={cx} to={nx} dur="1.2s" fill="freeze"/><animate attributeName="y2" from={cy} to={ny} dur="1.2s" fill="freeze"/></line><circle cx={cx} cy={cy} r={4} fill={tier.c}/><text x={cx} y={cy+16} textAnchor="middle" fontSize={11} fontWeight={800} fill={tier.c} fontFamily="DM Sans">{tier.l}</text></svg></div>}

// ═══ MAIN APP ═══
function App(){
  const[screen,setScreen]=useState("landing");
  const[step,setStep]=useState(1);
  const[animDebt,setAnimDebt]=useState(0);
  const[showRes,setShowRes]=useState(false);
  const[roi,setRoi]=useState(30);
  const[showMeth,setShowMeth]=useState(false);
  const[loadMsg,setLoadMsg]=useState(0);
  const[loadError,setLoadError]=useState(false);
  const[inp,setInp]=useState({spend:500,industry:"tech_saas",escalation:3,duration:3,benchmarkLevel:70,autoRenew:40,historicalSavings:5,reviewed:45,formalTracking:false,termsImplemented:70,paymentTerms:"Net 30",advancePct:0,volumeCapture:60,rebateTracking:30,rebateApplicable:50,maverickSpend:25,auditFreq:"Annually",slaEnforced:false,spendQ:0,escalationQ:0,durationQ:0,benchmarkLevelQ:0,autoRenewQ:0,historicalSavingsQ:0,reviewedQ:0,formalTrackingQ:0,termsImplementedQ:0,industryQ:0,paymentTermsQ:0,advancePctQ:0,volumeCaptureQ:0,rebateTrackingQ:0,rebateApplicableQ:0,maverickSpendQ:0,auditFreqQ:0,slaEnforcedQ:0});
  const s=k=>v=>setInp(p=>({...p,[k]:v}));
  const mS=k=>()=>setInp(p=>({...p,[k+"Q"]:0.5}));
  const mA=k=>()=>setInp(p=>({...p,[k+"Q"]:1.0}));

  useEffect(()=>{if(inp.industryQ>0){const ind=IND[inp.industry];if(ind)setInp(p=>({...p,...(p.escalationQ===0?{escalation:+(ind.esc*100).toFixed(1)}:{}),...(p.autoRenewQ===0?{autoRenew:+(ind.ar*100).toFixed(0)}:{}),...(p.historicalSavingsQ===0?{historicalSavings:+(ind.sav*100).toFixed(1)}:{}),...(p.maverickSpendQ===0?{maverickSpend:+(ind.mav*100).toFixed(0)}:{})}))}},[inp.industry]);

  // Scroll to top whenever step or screen changes
  useEffect(()=>{try{window.scrollTo({top:0,behavior:"smooth"})}catch(e){window.scrollTo(0,0)}},[step,screen]);

  useEffect(()=>{const isAdv=inp.paymentTerms.startsWith("Advance")||inp.paymentTerms.startsWith("Milestone");if(isAdv&&inp.advancePct===0&&inp.advancePctQ===0){setInp(p=>({...p,advancePct:30}))}},[inp.paymentTerms]);

  const res=calc({...inp,spend:inp.spend*1e6});

  // ═══ Open GF modal when reaching gate (or skip if already submitted this session) ═══
  useEffect(()=>{
    if(screen==="gate"){
      // Helper that advances from gate -> loading -> results
      const advance = ()=>{
        setScreen("loading");
        setTimeout(()=>setScreen("results"),3500);
      };
      window.__advanceFromGate = advance;

      // ⚡ If the user has ALREADY submitted the gate form in this session,
      // skip the modal entirely. The GF AJAX form is replaced with a
      // confirmation message after first submit and cannot be reused.
      let alreadyPassed = false;
      try {
        alreadyPassed = sessionStorage.getItem('ndc_gate_passed') === '1';
      } catch(e) { /* sessionStorage blocked — fall through to modal */ }

      if(alreadyPassed){
        advance();
        return;
      }

      // Otherwise, open the gate modal as usual
      if(window.GFModal && typeof window.GFModal.open === "function"){
        window.GFModal.open();
      }
    }
  },[screen]);

  // ═══ FIX #3: Listen for cancellation, return user to wizard ═══
  useEffect(()=>{
    const onCancel=()=>{
      if(screen==="gate") setScreen("wizard");
    };
    window.addEventListener('gfModalCancelled',onCancel);
    return ()=>window.removeEventListener('gfModalCancelled',onCancel);
  },[screen]);

  useEffect(()=>{if(screen==="results"&&!showRes){setShowRes(true);const tgt=res.TOTAL;const t0=Date.now();const anim=()=>{const p=Math.min((Date.now()-t0)/2500,1);setAnimDebt(tgt*(1-Math.pow(1-p,3)));if(p<1)requestAnimationFrame(anim)};requestAnimationFrame(anim)}},[screen]);

  // ═══ FIX #18: Loading timeout safety ═══
  useEffect(()=>{
    if(screen==="loading"){
      setLoadError(false);
      let i=0;
      const iv=setInterval(()=>{i++;if(i<4)setLoadMsg(i);else clearInterval(iv)},800);
      return()=>clearInterval(iv);
    }
  },[screen]);

  const tier=getTier(res.pct);
  const perc=PERC[inp.industry]||PERC.tech_saas;
  const CM=3.0909;
  const cd={background:"#fff",border:"1px solid rgba(0,0,0,0.06)",borderRadius:20,padding:24,boxShadow:"0 1px 3px rgba(0,0,0,0.03)"};

  // ─── LANDING ───
  if(screen==="landing")return<div style={{minHeight:"100vh",background:"linear-gradient(135deg, #001a5e 0%, #0036B0 50%, #003DA5 100%)",position:"relative",overflow:"hidden"}}><div className="dot-grid"/><div className="orb orb-1"/><div className="orb orb-2"/><div className="orb orb-3"/><Particles count={40}/><div className="landing-hero" style={{position:"relative",zIndex:1,display:"flex",flexDirection:"column",alignItems:"center",justifyContent:"center",minHeight:"100vh",padding:"60px 24px",textAlign:"center"}}>
    <div className="af d1" style={{background:"rgba(21,193,159,0.12)",border:"1px solid rgba(21,193,159,0.30)",padding:"8px 24px",borderRadius:50,fontSize:11,fontWeight:700,letterSpacing:"0.14em",textTransform:"uppercase",color:"#00F3FF",margin:28}}>Interactive Diagnostic</div>
    <h1 className="au d2" style={{fontSize:"clamp(28px,6vw,60px)",fontWeight:900,color:"#fff",lineHeight:1.08,marginBottom:24,letterSpacing:"-0.03em",maxWidth:700}}>How Much Is Your Organization Losing to <span style={{background:"linear-gradient(135deg,#00F3FF,#00F3FF,#00F3FF)",WebkitBackgroundClip:"text",WebkitTextFillColor:"transparent"}}>Negotiation Debt?</span></h1>
    <p className="af d3" style={{fontSize:17,color:"rgba(255,255,255,0.7)",maxWidth:520,marginBottom:40,lineHeight:1.7}}>Contracts leak an average of 11% of their value post-signature. This 3-minute diagnostic quantifies the hidden debt across five dimensions.</p>
    <div className="landing-stats au d4" style={{display:"flex",gap:1,marginBottom:48}}>
      {[{n:"11%",l:"Value Leaked",c:"#15c19f"},{n:"20%+",l:"Savings Lost",c:"#0095C8"},{n:"8.6%",l:"Avg Erosion",c:"#FFBF3F"}].map((x,i)=><div key={x.n} className="as" style={{animationDelay:`${0.5+i*0.15}s`,padding:"20px 32px",background:"rgba(255,255,255,0.05)",borderLeft:i>0?"1px solid rgba(255,255,255,0.10)":"none"}}>
        <div className="sn" style={{fontSize:32,fontWeight:900,color:x.c}}>{x.n}</div>
        <div style={{fontSize:12,color:"rgba(255,255,255,0.65)",marginTop:4,fontWeight:500}}>{x.l}</div>
      </div>)}
    </div>
    <button type="button" className="btn-p btn-hero-outline landing-cta au d7" onClick={()=>setScreen("wizard")} style={{padding:"20px 45px",fontSize:16,fontWeight:700,opacity:0}}>Calculate Your Negotiation Debt </button>
    <div className="af d8 landing-trust-strip" style={{marginTop:40,textAlign:"center",maxWidth:900}}>
      <p style={{fontSize:10,fontWeight:600,color:"rgba(255,255,255,0.45)",textTransform:"uppercase",letterSpacing:"0.18em",marginBottom:16}}>Methodology backed by research from</p>
      <div style={{display:"flex",alignItems:"center",justifyContent:"center",gap:8,flexWrap:"wrap"}}>
        {["McKinsey & Company","Gartner","Hackett Group","WorldCC","APQC","Forrester","IDC","Deloitte","Harvard Business School","Bain & Company"].map((name,i)=>
          <span key={i} className="af" style={{animationDelay:`${0.9+i*0.06}s`,fontSize:12,fontWeight:600,color:"rgba(255,255,255,0.55)",padding:"6px 14px",borderRadius:50,border:"1px solid rgba(255,255,255,0.12)",background:"rgba(255,255,255,0.04)",letterSpacing:"0.02em",transition:"all 0.3s",cursor:"default",display:"inline-block"}}
            onMouseEnter={e=>{e.target.style.color="rgba(0,243,255,0.95)";e.target.style.borderColor="rgba(0,243,255,0.4)";e.target.style.background="rgba(0,243,255,0.08)"}}
            onMouseLeave={e=>{e.target.style.color="rgba(255,255,255,0.55)";e.target.style.borderColor="rgba(255,255,255,0.12)";e.target.style.background="rgba(255,255,255,0.04)"}}
          >{name}</span>
        )}
      </div>
      <p style={{fontSize:10,color:"rgba(255,255,255,0.35)",marginTop:14,letterSpacing:"0.04em"}}>17 locked benchmarks · 14 primary sources · Peer-validated methodology</p>
    </div>
  </div></div>;

  // ─── WIZARD ───
  if(screen==="wizard"){const steps=[{t:"Price Erosion",ic:"📈",d:"Unchallenged price escalations compound silently.",clr:C.deepBlue},{t:"Renewal Debt",ic:"🔄",d:"Contracts auto-renewing lock in outdated pricing.",clr:C.sky},{t:"Savings Leakage",ic:"💸",d:"Gap between negotiated and realized savings.",clr:C.teal},{t:"Terms Optimization",ic:"⚖️",d:"Suboptimal terms and unenforced rebates.",clr:C.purple},{t:"Compliance Debt",ic:"🛡️",d:"Off-contract spend erodes value.",clr:C.amber}];const sc=steps[step-1];const prog=(step/5)*100;
  return<div style={{minHeight:"100vh",background:"linear-gradient(180deg,#F7F9FC 0%,#EEF2F7 100%)",position:"relative"}}>
    {/* Live counter sidebar */}
    <div className="live-counter air d3">
      <div style={{background:"rgba(255,255,255,0.95)",backdropFilter:"blur(12px)",borderRadius:20,padding:20,boxShadow:"0 8px 40px rgba(0,0,0,0.08)",border:"1px solid rgba(0,0,0,0.04)",width:180}}>
        <div style={{fontSize:10,fontWeight:700,color:"#94A3B8",textTransform:"uppercase",letterSpacing:"0.1em",marginBottom:8}}>Running Total</div>
        <div className="sn" style={{fontSize:24,fontWeight:900,background:`linear-gradient(135deg,${sc.clr},${sc.clr}CC)`,WebkitBackgroundClip:"text",WebkitTextFillColor:"transparent"}}>{fmt(res.TOTAL)}</div>
        <div style={{fontSize:11,color:"#94A3B8",marginTop:4}}>{fP(res.pct)} of spend</div>
        <div style={{height:1,background:"#F1F5F9",margin:"12px 0"}}/>
        <div style={{display:"flex",flexDirection:"column",gap:6}}>{res.bd.map((b,i)=><div key={i} style={{display:"flex",justifyContent:"space-between",alignItems:"center"}}><div style={{display:"flex",alignItems:"center",gap:6}}><div style={{width:6,height:6,borderRadius:"50%",background:b.c}}/><span style={{fontSize:10,color:"#64748B"}}>{b.n.split(" ")[0]}</span></div><span className="sn" style={{fontSize:10,fontWeight:700,color:b.c}}>{fmt(b.v)}</span></div>)}</div>
      </div>
    </div>
    {/* Top bar — symmetrical padding restored */}
    <div style={{position:"sticky",top:"25px",zIndex:50,background:"rgba(247,249,252,0.92)",backdropFilter:"blur(16px)",borderBottom:"1px solid rgba(0,0,0,0.04)",padding:"60px 20px 10px 10px"}}>
      <div style={{maxWidth:660,margin:"0 auto",display:"flex",justifyContent:"space-between",alignItems:"center",gap:16}}>
        <div style={{display:"flex",gap:6}}>{[1,2,3,4,5].map(i=><div key={i} style={{width:i===step?40:10,height:10,borderRadius:50,background:i<step?"#15c19f":i===step?`linear-gradient(90deg,${sc.clr},${sc.clr}99)`:"#E2E8F0",transition:"all 0.5s cubic-bezier(0.16,1,0.3,1)",boxShadow:i===step?`0 2px 8px ${sc.clr}40`:"none"}}/>)}</div>
        <div style={{display:"flex",alignItems:"center",gap:10}}><span style={{fontSize:11,fontWeight:700,color:"#94A3B8"}}>Step {step}/5</span><span className="sn" style={{fontSize:13,fontWeight:700,color:sc.clr}}>{Math.round(prog)}%</span></div>
      </div>
    </div>
    <div className="wizard-container" style={{maxWidth:660,margin:"0 auto",padding:"40px 24px"}}>
      <div className="au" key={step}>
        <div style={{display:"flex",alignItems:"center",gap:16,marginBottom:24}}>
          <div className="wizard-step-icon" style={{width:56,height:56,borderRadius:16,background:sc.clr+"12",display:"flex",alignItems:"center",justifyContent:"center",fontSize:28,flexShrink:0}}>{sc.ic}</div>
          <div><h2 className="wizard-step-title" style={{fontSize:26,fontWeight:900,color:"#0F172A",letterSpacing:"-0.01em"}}>{sc.t}</h2><p style={{fontSize:13,color:"#64748B",marginTop:2}}>{sc.d}</p></div>
        </div>
      </div>
      <div className="wizard-card af" key={`f-${step}`} style={{animationDelay:"0.15s",...cd,marginBottom:32,padding:32,borderLeft:`4px solid ${sc.clr}`}}>
        {step===1&&<><SpSl value={inp.spend} onChange={s("spend")} onI={mS("spend")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Dr label="Industry" value={inp.industry} onChange={s("industry")} options={Object.entries(IND).map(([k,v])=>({value:k,label:v.label}))} tip="Sets industry defaults." onI={mA("industry")}/><Sl label="Price Escalation Clause" value={inp.escalation} onChange={s("escalation")} min={0} max={10} step={0.5} tip="Typical CPI-linked annual increase." onI={mS("escalation")}/><Dr label="Contract Duration" value={inp.duration} onChange={v=>s("duration")(parseInt(v))} options={[{value:1,label:"1 year"},{value:2,label:"2 years"},{value:3,label:"3 years"},{value:4,label:"4 years"},{value:5,label:"5 years"}]} tip="Typical term length." onI={mA("duration")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="benchmarkLevel" value={inp.benchmarkLevel} onChange={s("benchmarkLevel")} onI={mA("benchmarkLevel")}/></>}
        {step===2&&<><Band bk="autoRenew" value={inp.autoRenew} onChange={s("autoRenew")} onI={mA("autoRenew")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="historicalSavings" value={inp.historicalSavings} onChange={s("historicalSavings")} onI={mA("historicalSavings")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="reviewed" value={inp.reviewed} onChange={s("reviewed")} onI={mA("reviewed")}/></>}
        {step===3&&<><Tg label="Formal Savings Tracking?" value={inp.formalTracking} onChange={s("formalTracking")} tip="System to track realized vs. negotiated savings." onI={mA("formalTracking")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="termsImplemented" value={inp.termsImplemented} onChange={s("termsImplemented")} onI={mA("termsImplemented")}/></>}
        {step===4&&<><Dr label="Payment Terms" value={inp.paymentTerms} onChange={s("paymentTerms")} options={["Advance — monthly prepay","Advance — quarterly prepay","Advance — annual prepay","Milestone (on delivery)","Net 15","Net 30","Net 45","Net 60","Net 90"]} tip={`Industry DPO benchmark for ${IND[inp.industry]?.label}: ${IND[inp.industry]?.dpo} days.`} onI={mA("paymentTerms")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="advancePct" value={inp.advancePct} onChange={s("advancePct")} onI={mA("advancePct")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="volumeCapture" value={inp.volumeCapture} onChange={s("volumeCapture")} onI={mA("volumeCapture")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="rebateApplicable" value={inp.rebateApplicable} onChange={s("rebateApplicable")} onI={mA("rebateApplicable")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Band bk="rebateTracking" value={inp.rebateTracking} onChange={s("rebateTracking")} onI={mA("rebateTracking")}/></>}
        {step===5&&<><Band bk="maverickSpend" value={inp.maverickSpend} onChange={s("maverickSpend")} onI={mA("maverickSpend")}/><div style={{height:1,background:"#F1F5F9",margin:"20px 0"}}/><Dr label="Compliance Audit Frequency" value={inp.auditFreq} onChange={s("auditFreq")} options={["Quarterly","Semi-Annually","Annually","Never"]} tip="How often contracts are audited." onI={mA("auditFreq")}/><Tg label="SLA Penalties Enforced?" value={inp.slaEnforced} onChange={s("slaEnforced")} tip="Whether poor performance triggers penalties." onI={mA("slaEnforced")}/></>}
      </div>
      <div className="wizard-nav" style={{display:"flex",justifyContent:"space-between",gap:10}}>
        <button type="button" className="btn-g" onClick={()=>step>1?setStep(step-1):setScreen("landing")} style={{padding:"14px 28px",fontSize:14,fontWeight:600,background:"#F1F5F9",color:"#64748B"}}>← Back</button>
        <button type="button" className="btn-p" onClick={()=>step<5?setStep(step+1):setScreen("gate")} style={{padding:"14px 36px",fontSize:14,fontWeight:700,background:"linear-gradient(135deg,#003DA5,#0095C8)",color:"#fff"}}>{step<5?"Continue →":"See Results →"}</button>
      </div>
    </div></div>}

  // ─── GATE ───
  if(screen==="gate")return<div style={{minHeight:"100vh",background:"#060B18",position:"relative",overflow:"hidden"}}><div className="dot-grid"/><div className="orb orb-1"/><div className="orb orb-2"/><Particles count={20}/></div>;

  // ─── LOADING ───
  if(screen==="loading"){const msgs=["Analyzing 5 debt dimensions","Cross-referencing benchmarks","Applying regulatory context","Generating diagnostic"];
  return<div style={{minHeight:"100vh",display:"flex",flexDirection:"column",alignItems:"center",justifyContent:"center",background:"#060B18",position:"relative",overflow:"hidden",padding:24}}><div className="dot-grid"/><div className="orb orb-1" style={{opacity:0.5}}/><Particles count={25}/><div style={{position:"relative",zIndex:1,textAlign:"center"}}><div className="ld-ring" style={{margin:"0 auto 40px"}}><svg viewBox="0 0 120 120"><circle className="tk" cx="60" cy="60" r="55"/><circle className="pg" cx="60" cy="60" r="55"/></svg><div style={{position:"absolute",top:"50%",left:"50%",transform:"translate(-50%,-50%)"}}><div className="sn" style={{fontSize:24,fontWeight:900,color:C.teal}}>{Math.min(Math.round((loadMsg+1)/4*100),100)}%</div></div></div>{msgs.map((m,i)=><div key={i} className="af" style={{animationDelay:`${i*0.8}s`,display:"flex",alignItems:"center",justifyContent:"center",gap:10,marginBottom:10,transition:"all 0.5s"}}><div style={{width:20,height:20,borderRadius:"50%",background:i<=loadMsg?C.teal:"rgba(255,255,255,0.06)",display:"flex",alignItems:"center",justifyContent:"center",fontSize:10,color:"#fff",transition:"all 0.5s"}}>{i<=loadMsg?"✓":"○"}</div><span style={{fontSize:14,color:i<=loadMsg?"rgba(255,255,255,0.7)":"rgba(255,255,255,0.2)",fontWeight:i<=loadMsg?600:400,transition:"all 0.5s"}}>{m}</span></div>)}</div></div>}

  // ─── RESULTS ───
  if(screen==="results"){
    if(res.activeCount<5)return<div style={{minHeight:"100vh",display:"flex",alignItems:"center",justifyContent:"center",background:"linear-gradient(180deg,#F7F9FC,#EEF2F7)",padding:24}}><div className="as" style={{maxWidth:480,textAlign:"center",...cd,padding:48}}><div style={{fontSize:56,marginBottom:20}}>📊</div><h2 style={{fontSize:24,fontWeight:900,color:"#0F172A",marginBottom:12}}>More Inputs Needed</h2><p style={{fontSize:15,color:"#64748B",marginBottom:24}}>You've answered {res.activeCount} of 17. Need 5+.</p><button type="button" className="btn-p" onClick={()=>{setScreen("wizard");setStep(1)}} style={{padding:"14px 36px",fontSize:15,fontWeight:700,background:"linear-gradient(135deg,#003DA5,#1a5beb)",color:"#fff"}}>← Back</button></div></div>;
    const cl=res.conf>0.75?{t:"HIGH",c:C.green,r:"±15%"}:res.conf>0.5?{t:"MEDIUM",c:C.amberTier,r:"±25%"}:{t:"LOW",c:C.red,r:"±40%"};
    let pr=res.percRank<=10?"Top 10%":res.percRank<=25?"Top 25%":res.percRank<=50?"Above Median":res.percRank<=75?"Below Median":"Bottom 25%";
    const ps=`Your debt of ${fP(res.pct)} places you at the ${res.percRank}${res.percRank%10===1&&res.percRank!==11?'st':res.percRank%10===2&&res.percRank!==12?'nd':res.percRank%10===3&&res.percRank!==13?'rd':'th'} percentile of ${IND[inp.industry]?.label} peers.`;
    const wR=res.bd.reduce((a,b)=>a+b.v*b.r,0),roiR=wR*(roi/100),payD=Math.round(500000/(roiR/365)),sorted=[...res.bd].sort((a,b)=>b.v-a.v);

    // ═══ Generate & download a branded HTML report ═══
    const downloadReport = () => {
      const date = new Date().toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' });
      const fileDate = new Date().toISOString().slice(0, 10);
      const industryLabel = IND[inp.industry]?.label || 'Unknown';
      const breakdownBars = (() => {
        const mx = Math.max(...sorted.map(d => d.v));
        return sorted.map(d => {
          const pct = mx > 0 ? (d.v / mx) * 100 : 0;
          return `<div class="bar-row"><div class="bar-label">${d.n}</div><div class="bar-track"><div class="bar-fill" style="width:${pct}%;background:linear-gradient(90deg,${d.c},${d.c}CC);"></div></div><div class="bar-value" style="color:${d.c};">${fmt(d.v)}</div></div>`;
        }).join('');
      })();
      const projectionRows = res.comp.map(d => `<tr><td><strong>${d.y}</strong></td><td class="numeric" style="color:#EF4444;">${fmt(d.dn)}</td><td class="numeric" style="color:#15c19f;">${fmt(d.ta)}</td><td class="numeric" style="color:#003DA5;">${fmt(d.dn - d.ta)}</td></tr>`).join('');
      const resolutionRows = RESMAP.map(r => {
        const dv = res.bd.find(b => b.n === r.d)?.v || 0;
        return `<div class="resolution-row" style="border-left-color:${r.c};"><div><div class="res-name">${r.d} <span style="font-weight:600;color:${r.c};font-size:12px;">· ${fmt(dv)}</span></div><div class="res-action">${r.act}</div></div><div class="res-product" style="color:${r.c};border-color:${r.c}40;background:${r.c}08;">${r.cap}</div></div>`;
      }).join('');

      const html = `<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Negotiation Debt Diagnostic Report — Zycus</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Helvetica Neue',sans-serif;color:#0F172A;line-height:1.6;background:#F8FAFC;padding:40px 20px}
.container{max-width:900px;margin:0 auto;background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.08)}
.report-header{background:linear-gradient(135deg,#001a5e 0%,#003DA5 100%);color:#fff;padding:50px 50px 40px}
.brand-row{display:flex;justify-content:space-between;align-items:center;margin-bottom:30px;padding-bottom:20px;border-bottom:1px solid rgba(255,255,255,0.15)}
.brand{font-size:18px;font-weight:800;letter-spacing:0.04em}
.report-date{font-size:13px;color:rgba(255,255,255,0.7)}
.report-eyebrow{color:#15c19f;font-size:12px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;margin-bottom:12px}
.report-title{font-size:36px;font-weight:900;letter-spacing:-0.02em;line-height:1.1;margin-bottom:12px}
.report-subtitle{font-size:15px;color:rgba(255,255,255,0.7);max-width:600px}
.hero-stat{background:#060B18;color:#fff;padding:50px;text-align:center}
.hero-eyebrow{font-size:12px;font-weight:700;color:#15c19f;text-transform:uppercase;letter-spacing:0.16em;margin-bottom:12px}
.hero-debt{font-size:64px;font-weight:900;background:linear-gradient(135deg,#15c19f,#0095C8);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;letter-spacing:-0.03em;line-height:1;margin-bottom:12px}
.hero-pct{font-size:18px;color:rgba(255,255,255,0.65);margin-bottom:20px}
.tier-badge{display:inline-block;padding:8px 22px;border-radius:50px;font-size:13px;font-weight:700;letter-spacing:0.04em}
section{padding:40px 50px;border-top:1px solid #F1F5F9}
.section-eyebrow{color:#003DA5;font-size:11px;font-weight:700;letter-spacing:0.14em;text-transform:uppercase;margin-bottom:8px}
.section-title{font-size:24px;font-weight:800;color:#0F172A;margin-bottom:8px;letter-spacing:-0.01em}
.section-sub{font-size:14px;color:#64748B;margin-bottom:24px}
.metrics-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:14px}
.metrics-grid-3{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.metric-card{border:1px solid #E2E8F0;border-radius:12px;padding:20px;background:#F8FAFC}
.metric-label{font-size:11px;color:#94A3B8;text-transform:uppercase;letter-spacing:0.08em;font-weight:700;margin-bottom:8px}
.metric-value{font-size:24px;font-weight:900;color:#003DA5;margin-bottom:4px}
.metric-sub{font-size:12px;color:#64748B}
table{width:100%;border-collapse:collapse;background:#fff;border:1px solid #E2E8F0;border-radius:12px;overflow:hidden}
thead{background:#F1F5F9}
th,td{text-align:left;padding:14px 18px;font-size:13px;border-bottom:1px solid #E2E8F0}
th{font-weight:700;color:#475569;font-size:11px;text-transform:uppercase;letter-spacing:0.06em}
tbody tr:last-child td{border-bottom:none}
td.numeric{text-align:right;font-weight:700}
.bar-row{display:grid;grid-template-columns:160px 1fr 100px;gap:12px;align-items:center;margin-bottom:12px}
.bar-label{font-size:13px;font-weight:700;color:#1E293B}
.bar-track{height:28px;background:#F1F5F9;border-radius:50px;overflow:hidden;position:relative}
.bar-fill{height:100%;border-radius:50px}
.bar-value{font-size:13px;font-weight:700;text-align:right}
.resolution-row{display:grid;grid-template-columns:1fr auto;gap:16px;padding:16px 20px;border-radius:12px;background:#F8FAFC;margin-bottom:10px;border-left:4px solid;align-items:center}
.res-name{font-size:14px;font-weight:700;color:#0F172A}
.res-action{font-size:12px;color:#64748B;margin-top:2px}
.res-product{font-size:11px;font-weight:700;padding:6px 14px;border-radius:50px;border:1px solid;white-space:nowrap}
.inputs-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:10px}
.input-row{display:flex;justify-content:space-between;padding:10px 14px;background:#F8FAFC;border-radius:8px;font-size:13px;gap:10px}
.input-key{color:#64748B}
.input-val{font-weight:700;color:#0F172A;text-align:right}
.cta-section{background:linear-gradient(135deg,#001a5e,#0036B0);color:#fff;text-align:center;padding:50px}
.cta-section h2{font-size:28px;margin-bottom:12px;font-weight:900;letter-spacing:-0.01em}
.cta-section p{color:rgba(255,255,255,0.7);margin-bottom:24px;max-width:480px;margin-left:auto;margin-right:auto}
.cta-btn{display:inline-block;background:linear-gradient(135deg,#15c19f,#00A896);color:#fff;padding:14px 36px;border-radius:50px;text-decoration:none;font-weight:700;font-size:14px;box-shadow:0 8px 24px rgba(21,193,159,0.35)}
footer{padding:30px 50px;text-align:center;background:#F8FAFC;color:#94A3B8;font-size:11px;line-height:1.7;border-top:1px solid #E2E8F0}
.totals-row{margin-top:16px;padding-top:16px;border-top:1px solid #F1F5F9;display:flex;justify-content:space-between;font-size:14px;font-weight:700}
@media print{
  body{padding:0;background:#fff}
  .container{box-shadow:none;border-radius:0;max-width:100%}
  section,.report-header,.hero-stat,.cta-section{page-break-inside:avoid}
  .cta-section{display:none}
}
@media (max-width:640px){
  body{padding:20px 12px}
  .report-header,section,.hero-stat,.cta-section,footer{padding-left:24px;padding-right:24px}
  .report-title{font-size:26px}
  .hero-debt{font-size:44px}
  .metrics-grid,.metrics-grid-3,.inputs-grid{grid-template-columns:1fr}
  .bar-row{grid-template-columns:100px 1fr 70px;gap:8px}
  .bar-label,.bar-value{font-size:11px}
  .resolution-row{grid-template-columns:1fr;gap:8px}
}
</style>
</head>
<body>
<div class="container">
  <header class="report-header">
    <div class="brand-row">
      <div class="brand">ZYCUS</div>
      <div class="report-date">${date}</div>
    </div>
    <div class="report-eyebrow">Negotiation Debt Diagnostic</div>
    <h1 class="report-title">Your Negotiation Debt Report</h1>
    <p class="report-subtitle">${industryLabel} · Annual Spend ${fmt(inp.spend * 1e6)}</p>
  </header>

  <div class="hero-stat">
    <div class="hero-eyebrow">Total Negotiation Debt</div>
    <div class="hero-debt">${fmt(res.TOTAL)}</div>
    <div class="hero-pct">${fP(res.pct)} of annual spend</div>
    <span class="tier-badge" style="background:${tier.bg};color:${tier.c};border:1px solid ${tier.c}40;">${tier.l}</span>
  </div>

  <section>
    <div class="section-eyebrow">Key Metrics</div>
    <h2 class="section-title">At a Glance</h2>
    <div class="metrics-grid">
      <div class="metric-card">
        <div class="metric-label">3-Year NPV</div>
        <div class="metric-value">${fmt(res.npv3)}</div>
        <div class="metric-sub">at 9% WACC</div>
      </div>
      <div class="metric-card">
        <div class="metric-label">Confidence Level</div>
        <div class="metric-value" style="color:${cl.c};">${cl.t}</div>
        <div class="metric-sub">${Math.round(res.conf*100)}% data quality · ${cl.r}</div>
      </div>
      <div class="metric-card">
        <div class="metric-label">Industry Rank</div>
        <div class="metric-value">${pr}</div>
        <div class="metric-sub">${res.percRank}th percentile of ${industryLabel} peers</div>
      </div>
      <div class="metric-card">
        <div class="metric-label">Maturity Tier</div>
        <div class="metric-value" style="color:${tier.c};">${tier.l}</div>
        <div class="metric-sub">${fP(res.pct)} of annual spend</div>
      </div>
    </div>
  </section>

  <section>
    <div class="section-eyebrow">Debt Breakdown</div>
    <h2 class="section-title">Where Value Is Leaking</h2>
    <p class="section-sub">Ranked by dollar impact across five dimensions.</p>
    ${breakdownBars}
    <div class="totals-row">
      <span>Total</span>
      <span style="color:${tier.c};">${fmt(res.TOTAL)}</span>
    </div>
  </section>

  <section>
    <div class="section-eyebrow">3-Year Projection</div>
    <h2 class="section-title">The Cost of Inaction</h2>
    <p class="section-sub">Compounding losses if today's debt isn't addressed.</p>
    <table>
      <thead>
        <tr>
          <th>Year</th>
          <th style="text-align:right;">Do Nothing</th>
          <th style="text-align:right;">Take Action</th>
          <th style="text-align:right;">Recovery</th>
        </tr>
      </thead>
      <tbody>${projectionRows}</tbody>
    </table>
  </section>

  <section>
    <div class="section-eyebrow">ROI of Action</div>
    <h2 class="section-title">Recoverable Value</h2>
    <p class="section-sub">Recovery model addressing ${roi}% of negotiation debt.</p>
    <div class="metrics-grid-3">
      <div class="metric-card">
        <div class="metric-label">Year 1 Recovery</div>
        <div class="metric-value" style="color:#15c19f;">${fmt(roiR)}</div>
      </div>
      <div class="metric-card">
        <div class="metric-label">3-Year Recovery</div>
        <div class="metric-value">${fmt(roiR * CM)}</div>
      </div>
      <div class="metric-card">
        <div class="metric-label">Payback Period</div>
        <div class="metric-value">${Math.min(payD, 365)} days</div>
      </div>
    </div>
  </section>

  <section>
    <div class="section-eyebrow">Resolution Map</div>
    <h2 class="section-title">How Merlin Resolves Each Dimension</h2>
    <p class="section-sub">Zycus capabilities mapped to your debt drivers.</p>
    ${resolutionRows}
  </section>

  <section>
    <div class="section-eyebrow">Your Inputs</div>
    <h2 class="section-title">Assessment Parameters</h2>
    <div class="inputs-grid">
      <div class="input-row"><span class="input-key">Industry</span><span class="input-val">${industryLabel}</span></div>
      <div class="input-row"><span class="input-key">Annual Spend</span><span class="input-val">${fmt(inp.spend * 1e6)}</span></div>
      <div class="input-row"><span class="input-key">Price Escalation</span><span class="input-val">${inp.escalation}%</span></div>
      <div class="input-row"><span class="input-key">Contract Duration</span><span class="input-val">${inp.duration} year${inp.duration > 1 ? 's' : ''}</span></div>
      <div class="input-row"><span class="input-key">Benchmarking Level</span><span class="input-val">${inp.benchmarkLevel}%</span></div>
      <div class="input-row"><span class="input-key">Auto-Renewal Rate</span><span class="input-val">${inp.autoRenew}%</span></div>
      <div class="input-row"><span class="input-key">Historical Savings</span><span class="input-val">${inp.historicalSavings}%</span></div>
      <div class="input-row"><span class="input-key">Pre-Renewal Reviews</span><span class="input-val">${inp.reviewed}%</span></div>
      <div class="input-row"><span class="input-key">Formal Tracking</span><span class="input-val">${inp.formalTracking ? 'Yes' : 'No'}</span></div>
      <div class="input-row"><span class="input-key">Terms Enforcement</span><span class="input-val">${inp.termsImplemented}%</span></div>
      <div class="input-row"><span class="input-key">Payment Terms</span><span class="input-val">${inp.paymentTerms}</span></div>
      <div class="input-row"><span class="input-key">Advance/Prepay Share</span><span class="input-val">${inp.advancePct}%</span></div>
      <div class="input-row"><span class="input-key">Volume Capture</span><span class="input-val">${inp.volumeCapture}%</span></div>
      <div class="input-row"><span class="input-key">Rebate Eligibility</span><span class="input-val">${inp.rebateApplicable}%</span></div>
      <div class="input-row"><span class="input-key">Rebate Tracking</span><span class="input-val">${inp.rebateTracking}%</span></div>
      <div class="input-row"><span class="input-key">Maverick Spend</span><span class="input-val">${inp.maverickSpend}%</span></div>
      <div class="input-row"><span class="input-key">Audit Frequency</span><span class="input-val">${inp.auditFreq}</span></div>
      <div class="input-row"><span class="input-key">SLA Penalties</span><span class="input-val">${inp.slaEnforced ? 'Enforced' : 'Not Enforced'}</span></div>
    </div>
  </section>

  <div class="cta-section">
    <h2>Ready to Retire Your Negotiation Debt?</h2>
    <p>Talk to Zycus about how Merlin Agentic AI can recover ${fmt(roiR * CM)} over 3 years.</p>
    <a href="https://www.zycus.com/request-a-demo" class="cta-btn">Book ANA Walkthrough →</a>
  </div>

  <footer>
    <p><strong>Generated by Zycus Negotiation Debt Calculator</strong> · ${date}</p>
    <p style="margin-top:6px;">Directional estimates based on industry benchmarks (WorldCC, Ardent Partners, Hackett, APQC). Not financial advice.</p>
    <p style="margin-top:6px;">© Zycus Inc. All rights reserved.</p>
  </footer>
</div>
</body>
</html>`;

      const blob = new Blob([html], { type: 'text/html;charset=utf-8' });
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = `Zycus-Negotiation-Debt-Report-${fileDate}.html`;
      document.body.appendChild(a);
      a.click();
      document.body.removeChild(a);
      setTimeout(() => URL.revokeObjectURL(url), 1000);
    };

    return<div style={{minHeight:"100vh",paddingBottom:60,background:"linear-gradient(180deg,#060B18 0%,#0C1425 420px,#F7F9FC 421px,#EEF2F7 100%)"}}>
    <div style={{padding:"52px 24px 60px",textAlign:"center",position:"relative",overflow:"hidden"}}><div className="dot-grid" style={{opacity:0.5}}/><div className="orb orb-1" style={{opacity:0.4}}/><div className="orb orb-3" style={{opacity:0.3}}/><Particles count={15}/><div style={{position:"relative",zIndex:1}}>
      <p className="af d1" style={{fontSize:11,fontWeight:700,color:C.teal,textTransform:"uppercase",letterSpacing:"0.16em",marginBottom:12}}>Your Negotiation Debt Score</p>
      {res.displayMode==="blur"?<div><h1 className="ac d2 sn results-debt" style={{fontSize:68,fontWeight:900,color:"#fff",filter:"blur(16px)",userSelect:"none"}}>{fmt(animDebt)}</h1><p style={{fontSize:15,color:C.amberTier}}>Estimated: {fmt(res.TOTAL*0.7)} – {fmt(res.TOTAL*1.3)}</p></div>:res.displayMode==="tagged"?<div><h1 className="ac d2 sn results-debt" style={{fontSize:68,fontWeight:900,color:"#fff"}}>{fmt(animDebt)}</h1><div className="as d3" style={{display:"inline-block",background:"rgba(245,158,11,0.12)",border:"1px solid rgba(245,158,11,0.25)",color:C.amberTier,padding:"6px 18px",borderRadius:50,fontSize:11,fontWeight:700,marginBottom:8}}>LOW CONFIDENCE</div></div>:<div><h1 className="ac d2 sn results-debt" style={{fontSize:68,fontWeight:900,color:"#fff",letterSpacing:"-0.03em"}}>{fmt(animDebt)}</h1><p className="af d3 results-debt-sub" style={{fontSize:18,fontWeight:600,color:"rgba(255,255,255,0.55)",marginBottom:16}}>{fP(res.pct)} of annual spend</p></div>}
      <div className="as d4" style={{display:"inline-flex",alignItems:"center",gap:10,padding:"10px 22px",borderRadius:50,background:tier.bg,border:`1px solid ${tier.c}25`}}><div style={{width:8,height:8,borderRadius:"50%",background:tier.c,boxShadow:`0 0 16px ${tier.c}`,position:"relative"}}><div style={{position:"absolute",inset:-4,borderRadius:"50%",border:`2px solid ${tier.c}`,animation:"pulseRing 2s ease-out infinite"}}/></div><span style={{fontSize:13,fontWeight:700,color:tier.c}}>{tier.l}</span></div>
    </div></div>

    <div style={{maxWidth:1080,margin:"0 auto",padding:"0 24px"}}>
    {res.capped&&<div className="au" style={{...cd,borderLeft:`4px solid ${C.amberTier}`,marginBottom:14,display:"flex",alignItems:"center",gap:14}}><span style={{fontSize:22}}>⚠️</span><div><div style={{fontSize:13,fontWeight:700,color:"#92400E"}}>Capped at {fP(res.pct)} (raw: {fP(res.rawPct)})</div><div style={{fontSize:12,color:"#A16207",marginTop:2}}>Log compression above 25%. Ceiling: 35%.</div></div></div>}
    {/* FIX #4: Restored "Review" button */}
    {res.inconsistent&&<div className="au d1" style={{...cd,borderLeft:"4px solid #F59E0B",marginBottom:14,display:"flex",alignItems:"center",justifyContent:"space-between",gap:14,flexWrap:"wrap"}}><div style={{display:"flex",alignItems:"center",gap:14}}><span style={{fontSize:22}}>⚠️</span><div><div style={{fontWeight:700,color:"#92400E"}}>Mixed Maturity</div><div style={{fontSize:12,color:"#A16207",marginTop:2}}>Strong + weak signals detected.</div></div></div><button type="button" className="btn-p" onClick={()=>{setScreen("wizard");setStep(1)}} style={{padding:"8px 20px",background:"#F59E0B",color:"#fff",fontSize:12,fontWeight:700,flexShrink:0}}>Review</button></div>}
    {(inp.industry==="government"||inp.industry==="healthcare"||inp.industry==="energy"||inp.industry==="financial")&&<div className="au d2" style={{...cd,borderLeft:`4px solid ${C.green}`,marginBottom:14,display:"flex",alignItems:"center",gap:14}}><span style={{fontSize:22}}>⚖️</span><div><div style={{fontWeight:700,color:"#166534"}}>Regulatory Dampening</div><div style={{fontSize:12,color:"#15803D",marginTop:2}}>{IND[inp.industry]?.label} — adjusted per {inp.industry==="government"?"FAR Part 15":inp.industry==="healthcare"?"Stark/AKS":inp.industry==="energy"?"FERC/PUC":"OCC 2023"}.</div></div></div>}
    {res.APD>0&&<div className="au d3" style={{...cd,borderLeft:"4px solid #0EA5E9",marginBottom:14,display:"flex",alignItems:"center",gap:14}}><span style={{fontSize:22}}>💳</span><div><div style={{fontWeight:700,color:"#0369A1"}}>Advance Payment Risk: {fmt(res.APD)}</div><div style={{fontSize:12,color:"#0284C7",marginTop:2}}>3% counterparty + delivery risk on advance-deployed capital. Sources: Atradius, Coface, HBS.</div></div></div>}

    <div className="results-grid-4" style={{display:"grid",gridTemplateColumns:"repeat(4,1fr)",gap:14,marginBottom:20}}>
      <div className="as d2 card card-accent" style={{borderLeftColor:tier.c,display:"flex",flexDirection:"column"}}><div style={{fontSize:10,fontWeight:700,color:"#94A3B8",textTransform:"uppercase",letterSpacing:"0.08em",marginBottom:10}}>Maturity</div><div style={{flex:1,display:"flex",alignItems:"center",justifyContent:"center",minHeight:120}}><Gauge pct={res.pct}/></div></div>
      <div className="as d3 card card-accent" style={{borderLeftColor:cl.c,display:"flex",flexDirection:"column"}}><div style={{fontSize:10,fontWeight:700,color:"#94A3B8",textTransform:"uppercase",letterSpacing:"0.08em",marginBottom:12}}>Confidence</div><div style={{flex:1,display:"flex",flexDirection:"column",alignItems:"center",justifyContent:"center",gap:8}}><div className="sn" style={{fontSize:42,fontWeight:900,color:cl.c,lineHeight:1}}>{Math.round(res.conf*100)}%</div><div style={{fontSize:18,fontWeight:800,color:cl.c,letterSpacing:"0.04em"}}>{cl.t}</div><div style={{fontSize:11,color:"#94A3B8",fontWeight:600}}>{cl.r}</div></div></div>
      <div className="as d4 card card-accent" style={{borderLeftColor:C.deepBlue,display:"flex",flexDirection:"column"}}><div style={{fontSize:10,fontWeight:700,color:"#94A3B8",textTransform:"uppercase",letterSpacing:"0.08em",marginBottom:12}}>3-Year NPV</div><div style={{flex:1,display:"flex",flexDirection:"column",alignItems:"center",justifyContent:"center",gap:6}}><div className="sn" style={{fontSize:38,fontWeight:900,background:"linear-gradient(135deg,#003DA5,#0095C8)",WebkitBackgroundClip:"text",WebkitTextFillColor:"transparent",letterSpacing:"-0.03em",lineHeight:1}}>{fmt(res.npv3)}</div><div style={{fontSize:11,color:"#94A3B8",fontWeight:600}}>At 9% WACC</div></div></div>
      <div className="as d5 card card-accent" style={{borderLeftColor:C.sky,display:"flex",flexDirection:"column"}}><div style={{fontSize:10,fontWeight:700,color:"#94A3B8",textTransform:"uppercase",letterSpacing:"0.08em",marginBottom:10}}>Industry Rank</div><div style={{flex:1,display:"flex",flexDirection:"column",justifyContent:"space-between",gap:8}}><div><div style={{fontSize:20,fontWeight:900,color:"#0F172A",letterSpacing:"-0.01em"}}>{pr}</div><div style={{fontSize:11,color:C.deepBlue,fontWeight:600,fontStyle:"italic",marginTop:6,lineHeight:1.4}}>{ps}</div></div><div style={{position:"relative",height:10,borderRadius:50,display:"flex",overflow:"hidden"}}>{[{w:10,c:C.green},{w:15,c:C.lime},{w:25,c:C.amberTier},{w:25,c:"#F97316"},{w:25,c:C.red}].map((sg,i)=><div key={i} style={{width:`${sg.w}%`,background:sg.c,opacity:0.45}}/>)}<div style={{position:"absolute",left:`${Math.min(Math.max(res.percRank,2),98)}%`,top:-2,width:4,height:14,background:"#0F172A",borderRadius:2,transform:"translateX(-50%)",boxShadow:"0 0 8px rgba(0,0,0,0.2)"}}/></div></div></div>
    </div>

    <div className="au d3 card" style={{marginBottom:20}}><div style={{display:"flex",justifyContent:"space-between",alignItems:"baseline",marginBottom:20,gap:10,flexWrap:"wrap"}}><div><div style={{fontSize:20,fontWeight:900,color:"#0F172A"}}>Debt Breakdown</div><div style={{fontSize:12,color:"#64748B",marginTop:2}}>Ranked by dollar impact</div></div><div className="sn" style={{fontSize:13,fontWeight:700,color:"#94A3B8"}}>Total: {fmt(res.TOTAL)}</div></div><WaterfallChart data={sorted.map(d=>({n:d.n,v:d.v,c:d.c}))}/></div>

    <div className="au d4 card" style={{marginBottom:20}}><div style={{fontSize:20,fontWeight:900,color:"#0F172A",marginBottom:4}}>3-Year Projection</div><div style={{fontSize:12,color:"#64748B",marginBottom:16}}>Gap = Cost of Inaction</div><ProjChart data={res.comp}/><div style={{display:"flex",gap:20,justifyContent:"center",marginTop:16,flexWrap:"wrap"}}><div style={{display:"flex",alignItems:"center",gap:8}}><div style={{width:12,height:12,borderRadius:3,background:C.red}}/><span style={{fontSize:12,fontWeight:600,color:"#64748B"}}>Do Nothing</span></div><div style={{display:"flex",alignItems:"center",gap:8}}><div style={{width:12,height:12,borderRadius:3,background:C.teal}}/><span style={{fontSize:12,fontWeight:600,color:"#64748B"}}>Take Action</span></div></div></div>

    <div className="au d5 card" style={{marginBottom:20}}><div style={{fontSize:20,fontWeight:900,color:"#0F172A",marginBottom:16}}>ROI of Action</div><div style={{display:"flex",justifyContent:"space-between",alignItems:"baseline",marginBottom:10,gap:10,flexWrap:"wrap"}}><span style={{fontSize:14,fontWeight:600,color:"#0F172A"}}>Address {roi}% of recoverable debt</span><span className="sn" style={{fontSize:28,fontWeight:900,color:C.teal}}>{fmt(roiR)}</span></div><input type="range" min={10} max={80} step={5} value={roi} onChange={e=>setRoi(parseInt(e.target.value))} style={{width:"100%",background:`linear-gradient(to right,#003DA5 ${((roi-10)/70)*100}%,#E2E8F0 ${((roi-10)/70)*100}%)`}}/><div className="results-roi-grid" style={{display:"grid",gridTemplateColumns:"repeat(3,1fr)",gap:14,marginTop:20}}>{[{l:"Year 1",v:fmt(roiR)},{l:"3-Year",v:fmt(roiR*CM)},{l:"Payback",v:`${Math.min(payD,365)}d`}].map(m=><div key={m.l} className="card-accent" style={{textAlign:"center",padding:18,borderRadius:16,background:"linear-gradient(135deg,#F0FDF9,#F7FDFB)",borderLeftColor:C.teal,borderLeftWidth:3,borderLeftStyle:"solid"}}><div className="sn" style={{fontSize:24,fontWeight:900,color:C.deepBlue}}>{m.v}</div><div style={{fontSize:11,fontWeight:600,color:"#64748B",marginTop:4}}>{m.l}</div></div>)}</div></div>

    <div className="au d6 card" style={{marginBottom:20}}><div style={{fontSize:20,fontWeight:900,color:"#0F172A",marginBottom:16}}>Merlin Resolution Map</div>{RESMAP.map((r,i)=>{const dv=res.bd.find(b=>b.n===r.d)?.v||0;return<div key={i} className="ai results-resolution-row" style={{animationDelay:`${0.7+i*0.1}s`,display:"flex",alignItems:"center",gap:16,padding:16,borderRadius:14,background:"#F8FAFC",marginBottom:10,borderLeft:`4px solid ${r.c}`,transition:"all 0.3s"}}><div style={{flex:1,minWidth:0}}><div style={{display:"flex",alignItems:"center",gap:10,marginBottom:3,flexWrap:"wrap"}}><span style={{fontSize:14,fontWeight:700,color:"#0F172A"}}>{r.d}</span><span className="sn" style={{fontSize:12,fontWeight:700,padding:"3px 10px",borderRadius:50,background:`${r.c}10`,color:r.c}}>{fmt(dv)}</span></div><div style={{fontSize:12,color:"#64748B"}}>{r.act}</div></div><span style={{fontSize:11,fontWeight:700,padding:"8px 14px",borderRadius:50,background:`${r.c}08`,color:r.c,whiteSpace:"nowrap",border:`1px solid ${r.c}20`}}>{r.cap}</span></div>})}</div>

    <div className="au d7 card" style={{padding:0,overflow:"hidden",marginBottom:20,borderRadius:20}}><button type="button" onClick={()=>setShowMeth(!showMeth)} style={{width:"100%",display:"flex",alignItems:"center",justifyContent:"space-between",padding:24,background:"none",border:"none",cursor:"pointer",textAlign:"left",borderRadius:0}}><div><div style={{fontSize:15,fontWeight:900,color:"#0F172A"}}>Methodology & Transparency</div><div style={{fontSize:12,color:"#64748B",marginTop:2}}>Locked defaults, sources, applied values</div></div><span style={{fontSize:18,color:"#94A3B8",transform:showMeth?"rotate(180deg)":"none",transition:"transform 0.3s"}}>▼</span></button>{showMeth&&<div className="af" style={{padding:"0 24px 24px",borderTop:"1px solid #F1F5F9"}}><div className="method-grid" style={{display:"grid",gridTemplateColumns:"repeat(2,1fr)",gap:8,marginTop:16}}>{BENCH.map((b,i)=><div key={i} style={{padding:12,borderRadius:10,background:"#F8FAFC",border:"1px solid #F1F5F9"}}><div style={{fontSize:11,fontWeight:700,color:"#0F172A"}}>{b.m}</div><div style={{display:"flex",justifyContent:"space-between",marginTop:4,gap:4,flexWrap:"wrap"}}><span className="sn" style={{fontSize:13,fontWeight:800,color:C.deepBlue}}>{b.l}</span><span style={{fontSize:10,color:"#94A3B8"}}>{b.s}</span></div></div>)}</div></div>}</div>

    <div className="results-cta-card as d8" style={{borderRadius:24,padding:52,textAlign:"center",background:"#060B18",position:"relative",overflow:"hidden",marginTop:20}}><div className="dot-grid"/><div className="orb orb-1" style={{opacity:0.3}}/><Particles count={10}/><div style={{position:"relative",zIndex:1}}><h3 style={{fontSize:26,fontWeight:900,color:"#fff",marginBottom:12}}>Ready to Retire Your Negotiation Debt?</h3><p style={{fontSize:14,color:"rgba(255,255,255,0.4)",maxWidth:480,margin:"0 auto 32px"}}>Top: {sorted[0]?.n} ({fmt(sorted[0]?.v)})</p><div className="results-cta-buttons" style={{display:"flex",gap:14,justifyContent:"center",flexWrap:"wrap"}}><button type="button" className="btn-p" onClick={()=>window.open("https://www.zycus.com/request-a-demo","_blank","noopener,noreferrer")} style={{padding:"16px 40px",fontSize:14,fontWeight:700,background:"linear-gradient(135deg,#003DA5,#0095C8)",color:"#fff"}}>Book ANA Walkthrough</button><button type="button" className="btn-g" onClick={downloadReport} style={{padding:"16px 40px",fontSize:14,fontWeight:700,background:"rgba(255,255,255,0.05)",color:"#fff",border:"1px solid rgba(255,255,255,1)"}}>Download Report</button></div></div></div>
    <p style={{fontSize:11,textAlign:"center",color:"#94A3B8",marginTop:28}}>Directional estimates based on industry benchmarks. Not financial advice.</p>
    </div></div>}
  return null;
}

ReactDOM.createRoot(document.getElementById('root')).render(React.createElement(App));
</script>

<!-- ═══ MODAL CONTROLLER + GRAVITY FORM HOOK ═══ -->
<script>
(function(){
  // Modal controller — exposed to React
  window.GFModal = {
    isOpen: false,
    open: function(){
      var overlay = document.getElementById('gfModalOverlay');
      if(!overlay) return;
      overlay.classList.add('active');
      document.body.classList.add('modal-open');
      this.isOpen = true;
      void overlay.offsetWidth;

      // Re-initialize Gravity Form when modal opens — handles the case where
      // GF skipped init because the form was hidden at page load
      try {
        if (typeof window.gformInitDatepicker === 'function') {
          window.gformInitDatepicker();
        }
        if (window.jQuery && window.gform && typeof window.gform.initializeOnLoaded === 'function') {
          // Re-trigger GF's initialization for any forms in the modal
          window.jQuery(overlay).find('form[id^="gform_"]').each(function(){
            var formId = (this.id || '').replace('gform_','');
            if (formId && window.jQuery(document).trigger) {
              window.jQuery(document).trigger('gform_post_render', [parseInt(formId, 10), 1]);
            }
          });
        }
      } catch(e) { /* no-op — never block modal open */ }

      setTimeout(function(){
        overlay.scrollTop = 0;
        var modal = overlay.querySelector('.gf-modal');
        if(modal) modal.scrollTop = 0;
        if(window.innerWidth > 768){
          var firstInput = overlay.querySelector('input:not([type="hidden"]), select, textarea');
          if(firstInput) firstInput.focus();
        }
      }, 80);
    },
    close: function(){
      var overlay = document.getElementById('gfModalOverlay');
      if(!overlay) return;
      overlay.classList.remove('active');
      document.body.classList.remove('modal-open');
      this.isOpen = false;
    }
  };

  // FIX #17: Combined click delegation (was previously two separate listeners)
  document.addEventListener('click', function(e){
    if(!e.target) return;
    var isClose = e.target.id === 'gfModalClose' || (e.target.closest && e.target.closest('#gfModalClose'));
    var isBackdrop = e.target.id === 'gfModalOverlay';
    if(isClose || isBackdrop){
      window.GFModal.close();
      window.dispatchEvent(new CustomEvent('gfModalCancelled'));
    }
  });

  document.addEventListener('keydown', function(e){
    if(e.key === 'Escape' && window.GFModal.isOpen){
      window.GFModal.close();
      window.dispatchEvent(new CustomEvent('gfModalCancelled'));
    }
  });

  // Gravity Form 422 confirmation handler
  function bindGFHandler(){
    if(typeof jQuery === 'undefined'){
      setTimeout(bindGFHandler, 200);
      return;
    }
    jQuery(document).on('gform_confirmation_loaded', function(event, formId){
      if(formId == 422 && window.GFModal.isOpen){
        // ⚡ Mark gate as passed for this browser session — prevents the
        // "empty modal" issue if user goes back to wizard and returns.
        try { sessionStorage.setItem('ndc_gate_passed', '1'); } catch(e){}
        window.GFModal.close();
        if(typeof window.__advanceFromGate === 'function'){
          window.__advanceFromGate();
        }
      }
    });
  }
  bindGFHandler();
})();
</script>

<?php get_footer(); ?>