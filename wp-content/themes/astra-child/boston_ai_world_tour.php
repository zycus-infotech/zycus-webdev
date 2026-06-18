<?php
/*
Template Name: Boston
Description: Custom page template for Boston
*/

/* Force GF scripts on page load — form is always in DOM */
gravity_form_enqueue_scripts( 297, true );

/*
 * get_header() loads jQuery, wp_head(), and all WP/GF scripts.
 * Without it, GF's submit handler never binds — the button does nothing.
 * We hide the default WP header and footer with CSS below.
 */
 get_header();
?>

<title>Procurement AI World Tour – Boston | April 23, 2026</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,400&display=swap" rel="stylesheet"/>

<style>
/* ── Hide default WP header & footer ── */
.ast-search-box{
    display: none !important;
}
.elementor-location-popup{
    display: none !important;
}
#masthead,
#colophon,
header.site-header,
footer.site-footer,
#site-header,
#site-footer,
.site-header,
.site-footer,
#new_zycus_header,
div#new_zycus_header,
.ekit-template-content-footer { display: none !important; }

*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --navy:#0b1f3a;
  --navy-deep:#071428;
  --accent:#f5a623;
  --teal:#00b8a0;
  --white:#ffffff;
}
html{scroll-behavior:smooth}
body{
  font-family:'Inter',sans-serif;
  background:#0a101b;
  color:rgba(255,255,255,0.82);
  line-height:1.6;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
.wrap{max-width:1080px;margin:0 auto;padding:0 36px}
.tag{display:inline-block;font-size:11px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--accent);padding-bottom:10px;}
ol, ul {
    margin: 0.5em 0 1.5em 0em;
}
/* ── NAV ── */
nav.chi-nav{
  background:rgb(5 12 28);
  backdrop-filter:blur(18px);-webkit-backdrop-filter:blur(18px);
  border-bottom:1px solid rgba(255,255,255,0.06);
  padding:0 48px;height:62px;
  display:flex;align-items:center;justify-content:space-between;
  position:sticky;top:0;z-index:200;
}

#uc_ajax_search_elementor_54b3ab2.uc-ajax-search-wrapper {
    position: relative;
    display: none;
}

.logo-wrap{display:flex;align-items:center;}
.nav-links{display:flex;align-items:center;gap:28px;list-style:none;padding-top: 20px;}
.nav-links a{font-size:12.5px;font-weight:500;color:rgba(255,255,255,0.7);text-decoration:none;letter-spacing:.3px;transition:color .15s;}
.nav-links a:hover,.nav-links a.active{color:var(--white)}
.chi-nav-btn{background:var(--accent);color:var(--navy-deep);font-weight:800;font-size:12px;letter-spacing:.3px;padding:9px 22px;border-radius:30px;transition:opacity .15s;cursor:pointer;border:none;font-family:'Inter',sans-serif;}
.chi-nav-btn:hover{opacity:.88}
@media(max-width:860px){nav.chi-nav{padding:0 18px!important}.nav-links{display:none}}

/* ══════════════════════════════════════════
   MODAL
══════════════════════════════════════════ */
.gf-modal-overlay{
  display:flex;
  position:fixed;inset:0;
  z-index:99999;
  background:rgba(5,12,28,0.88);
  backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);
  align-items:center;justify-content:center;
  padding:20px;
  opacity:0;
  pointer-events:none;
  transition:opacity 0.25s ease;
}
.gf-modal-overlay.active{opacity:1;pointer-events:all;}
.gf-modal-overlay .gf-modal-box{
  transform:translateY(20px) scale(0.96);
  transition:transform 0.3s cubic-bezier(0.25,0.46,0.45,0.94);
}
.gf-modal-overlay.active .gf-modal-box{transform:translateY(0) scale(1);}
.gf-modal-box{
  background:#131e30;
  border:1px solid rgba(255,255,255,0.10);
  border-top:3px solid var(--accent);
  border-radius:16px;
  padding:36px 40px 32px;
  max-width:520px;width:100%;
  position:relative;
  box-shadow:0 24px 64px rgba(0,0,0,0.6);
  max-height:90vh;overflow-y:auto;
}
.gf-modal-close{position:absolute;top:16px;right:18px;background:none;border:none;color:rgba(255,255,255,0.45);font-size:22px;cursor:pointer;line-height:1;padding:4px 8px;border-radius:6px;transition:color .15s,background .15s;font-family:'Inter',sans-serif;}
.gf-modal-close:hover{color:#ffffff;background:rgba(255,255,255,0.08);}
.gf-modal-eyebrow{font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:var(--accent);padding-bottom:8px;}
.gf-modal-title{font-size:22px;font-weight:900;color:#ffffff;line-height:1.2;padding-bottom:6px;}
.gf-modal-sub{font-size:13px;color:rgba(255,255,255,0.52);padding-bottom:24px;line-height:1.6;}

/* GF field overrides */
.gf-modal-box .gform_wrapper input[type="text"],
.gf-modal-box .gform_wrapper input[type="email"],
.gf-modal-box .gform_wrapper input[type="tel"],
.gf-modal-box .gform_wrapper select,
.gf-modal-box .gform_wrapper textarea{
  background:rgba(255,255,255,0.07)!important;border:1px solid rgba(255,255,255,0.18)!important;
  border-radius:8px!important;color:#ffffff!important;font-family:'Inter',sans-serif!important;
  font-size:13px!important;padding:11px 16px!important;width:100%!important;
  box-sizing:border-box!important;outline:none!important;transition:border-color .2s!important;
}
.gf-modal-box .gform_wrapper input:focus,
.gf-modal-box .gform_wrapper select:focus,
.gf-modal-box .gform_wrapper textarea:focus{border-color:rgba(245,166,35,0.55)!important;}
.gf-modal-box .gform_wrapper input::placeholder,
.gf-modal-box .gform_wrapper textarea::placeholder{color:rgba(255,255,255,0.32)!important;}
.gf-modal-box .gform_wrapper label{color:rgba(255,255,255,0.72)!important;font-size:12px!important;font-weight:600!important;padding-bottom:5px!important;display:block!important;}
.gf-modal-box .gform_wrapper .gfield{padding-bottom:14px!important;}
.gf-modal-box .gform_wrapper .gform_footer input[type="submit"],
.gf-modal-box .gform_wrapper .gform_button{
  background:var(--accent)!important;color:#071428!important;font-weight:800!important;
  font-size:14px!important;padding:13px 32px!important;border-radius:30px!important;
  border:none!important;cursor:pointer!important;font-family:'Inter',sans-serif!important;
  letter-spacing:.3px!important;width:100%!important;transition:opacity .15s!important;
}
.gf-modal-box .gform_wrapper .gform_footer input[type="submit"]:hover,
.gf-modal-box .gform_wrapper .gform_button:hover{opacity:.88!important;}
.gf-modal-box .gform_wrapper .validation_error,
.gf-modal-box .gform_wrapper .gfield_error input,
.gf-modal-box .gform_wrapper .gfield_error select{border-color:#ef4444!important;}
.gf-modal-box .gform_wrapper .validation_message,
.gf-modal-box .gform_wrapper .gfield_error .gfield_label{color:#fca5a5!important;font-size:11px!important;}
.gf-modal-box .gform_confirmation_message{text-align:center;padding:24px 0 8px;font-size:15px;color:#ffffff;font-weight:500;}

/* Honeypot */
.gf-modal-box .gform_wrapper .gform_validation_container,
.gf-modal-box .gform_wrapper li.gfield.gform_validation_container{
  position:absolute!important;left:-9999px!important;top:-9999px!important;
  height:1px!important;width:1px!important;overflow:hidden!important;
  opacity:0!important;pointer-events:none!important;
}
.gf-modal-box .gform_wrapper .gform_validation_container input{
  width:1px!important;height:1px!important;padding:0!important;
  border:none!important;background:transparent!important;
}
body.modal-open{overflow:hidden;}
@media(max-width:600px){.gf-modal-box{padding:28px 22px 24px;}.gf-modal-title{font-size:18px;}}

/* ══ HERO ══ */
.hero{background-image:url('https://media.zycus.com/wp-content/uploads/2026/03/20081423/Boston-Downtown.jpeg');background-size:cover;background-position:center 25%;background-attachment:fixed;padding:0;display:flex;flex-direction:column;position:relative;overflow:hidden;}
.hero::before{content:'';position:absolute;inset:0;background:linear-gradient(180deg,rgba(5,12,28,0.68) 0%,rgba(5,12,28,0.78) 35%,rgba(5,12,28,0.90) 65%,rgba(5,12,28,0.97) 100%);z-index:0;}
.hero-hex{position:absolute;inset:0;background-image:url("data:image/svg+xml,%3Csvg width='44' height='44' viewBox='0 0 44 44' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M22 3l17 9.5v19L22 41 5 31.5v-19z' fill='none' stroke='rgba(255,255,255,0.025)' stroke-width='1'/%3E%3C/svg%3E");pointer-events:none;z-index:0;}
.hero-inner{position:relative;z-index:2;flex:1;display:flex;flex-direction:column;padding:52px 0 0;}
.hero-inner .wrap{flex:1;display:flex;flex-direction:column;}
.hero-brand-bar{display:flex;align-items:center;justify-content:space-between;padding-bottom:24px;}
.hero-brand-badge{display:inline-flex;align-items:center;gap:9px;}
.hero-brand-text{font-size:11px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.55);}
.pill{padding:5px 15px;border-radius:20px;font-size:12px;font-weight:600;border:1px solid rgba(255,255,255,.18);color:rgba(255,255,255,.5)}
.pill.on{background:var(--accent);color:var(--navy-deep);border-color:var(--accent)}
.hero-v9-grid{display:grid;grid-template-columns:1.35fr 0.65fr;gap:28px;align-items:start;position:relative;z-index:2;flex:1;padding-bottom:8px;}
.hero-left-v9{display:flex;flex-direction:column;}
.hero-launch-badge{display:inline-flex;align-items:center;gap:8px;background:rgba(245,166,35,0.12);border:1px solid rgba(245,166,35,0.30);border-radius:6px;padding:5px 13px;font-size:10px;font-weight:800;letter-spacing:2px;text-transform:uppercase;color:var(--accent);margin-bottom:20px;width:fit-content;}
.hero-launch-dot{width:7px;height:7px;background:var(--accent);border-radius:50%;animation:pulse-dot 2s ease-in-out infinite;}
@keyframes pulse-dot{0%,100%{opacity:1;transform:scale(1);}50%{opacity:0.5;transform:scale(0.8);}}
.hero-index-title{padding-bottom:20px;}
.hero-index-line1{font-size:clamp(28px,3.4vw,44px);font-weight:800;color:var(--white);line-height:1.05;display:block;}
.hero-index-line2{font-size:clamp(26px,3.3vw,44px);font-weight:900;color:var(--accent);line-height:1.05;white-space:nowrap;display:block;}
.hero-index-line3{font-size:clamp(22px,2.6vw,34px);font-weight:700;color:rgba(255,255,255,0.82);line-height:1.1;display:block;margin-top:4px;}
.hero-body-copy{font-size:14.5px;color:rgba(255,255,255,0.72);line-height:1.75;padding-bottom:20px;max-width:560px;}
.hero-body-copy strong{color:var(--white);font-weight:700;}
.hero-body-copy em{color:var(--accent);font-style:normal;font-weight:700;}
.hero-brand-attribution{display:flex;align-items:center;gap:10px;padding-bottom:24px;font-size:11px;color:rgba(255,255,255,0.38);}
.hba-pill{display:inline-flex;align-items:center;gap:6px;background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.16);border-radius:6px;padding:5px 12px;font-size:10.5px;font-weight:800;color:rgba(255,255,255,0.75);letter-spacing:1.5px;text-transform:uppercase;}
.hba-x{font-size:14px;color:rgba(255,255,255,0.22);font-weight:300;}
.hero-value-cards{display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;padding-bottom:24px;}
.hvc-card{background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.10);border-radius:12px;padding:16px 14px 14px;backdrop-filter:blur(10px);transition:background .2s,border-color .2s;}
.hvc-card:hover{background:rgba(255,255,255,0.10);border-color:rgba(245,166,35,0.25);}
.hvc-icon{font-size:22px;padding-bottom:8px;display:block;}
.hvc-title{font-size:12.5px;font-weight:800;color:var(--white);line-height:1.25;padding-bottom:5px;}
.hvc-body{font-size:11.5px;color:rgba(255,255,255,0.52);line-height:1.55;}
.hero-cta-row{display:flex;align-items:center;gap:18px;flex-wrap:wrap;}
.hero-cta-sub{font-size:11.5px;color:rgba(255,255,255,0.38);font-style:italic;}
.btn-gold{display:inline-block;background:var(--accent);color:var(--navy-deep);font-weight:800;font-size:14px;padding:13px 30px;border-radius:30px;text-decoration:none;transition:opacity .15s,transform .15s;cursor:pointer;border:none;font-family:'Inter',sans-serif;}
.btn-gold:hover{opacity:.88;transform:translateY(-1px); background: #2575fc; color: #ffffff;}
.bc-cal-link{display:inline-block;font-size:12px;color:rgba(255,255,255,.38);text-decoration:none;}
.bc-cal-link:hover{color:var(--accent)}
.hero-right-v9{background:rgba(5,15,35,0.82);border:1px solid rgba(255,255,255,0.10);border-radius:16px;padding:22px 20px 18px;backdrop-filter:blur(24px);-webkit-backdrop-filter:blur(24px);box-shadow:0 8px 40px rgba(0,0,0,0.5);display:flex;flex-direction:column;}
.hrv9-label{font-size:9px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:rgba(255,255,255,0.30);padding-bottom:14px;display:flex;align-items:center;gap:6px;}
.hrv9-label::before{content:'';display:inline-block;width:8px;height:8px;background:var(--accent);border-radius:50%;}
.hrv9-row{display:flex;align-items:flex-start;gap:10px;padding:8px 0;border-bottom:1px solid rgba(255,255,255,0.06);}
.hrv9-row:last-of-type{border-bottom:none;}
.hrv9-icon{font-size:14px;flex:0 0 18px;margin-top:2px;}
.hrv9-detail{font-size:12.5px;color:rgba(255,255,255,0.75);line-height:1.4;}
.hrv9-detail strong{display:block;font-weight:700;color:var(--white);font-size:13px;}
.hrv9-divider{font-size:9px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.28);margin:12px 0 8px;}
.hrv9-spk{display:flex;align-items:center;gap:12px;padding:8px 0;}
.hrv9-avatar{width:68px;height:68px;flex:0 0 68px;border-radius:10px;border:1.5px solid rgba(245,166,35,0.5);overflow:hidden;}
.hrv9-avatar img{width:100%;height:100%;object-fit:cover;display:block;border-radius:10px;}
.hrv9-avatar-chris{border:2px solid var(--accent);box-shadow:0 0 0 3px rgba(245,158,12,0.15);}
.hrv9-spk-info{display:flex;flex-direction:column;justify-content:center;}
.hrv9-spk-info strong{display:block;font-size:13px;font-weight:700;color:rgba(255,255,255,0.88);line-height:1.2;}
.hrv9-org{font-size:10.5px;color:var(--accent);font-weight:600;margin-top:1px;}
.hrv9-spk-info span{font-size:11px;color:rgba(255,255,255,0.42);line-height:1.3;display:block;}
.hrv9-perks{margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,0.06);}
.hrv9-perk-line{display:flex;align-items:center;gap:8px;font-size:11.5px;color:rgba(255,255,255,0.55);padding-bottom:5px;}
.hrv9-perk-line .perk-star{color:var(--accent);}
.hrv9-perk-line strong{color:var(--accent);font-weight:700;}
.hrv9-perk-tags{display:flex;flex-wrap:wrap;gap:5px;margin-top:7px;}
.hrv9-ptag{font-size:10.5px;font-weight:600;background:rgba(245,158,12,0.10);border:1px solid rgba(245,158,12,0.22);border-radius:20px;padding:3px 9px;color:var(--accent);white-space:nowrap;}
.hrv9-seats{margin-top:10px;display:flex;align-items:center;gap:7px;font-size:11px;font-weight:700;color:var(--accent);}
.hrv9-seats::before{content:'';width:7px;height:7px;background:var(--accent);border-radius:50%;flex:0 0 7px;animation:pulse-dot 1.8s ease-in-out infinite;}
.reg-bar{position:relative;z-index:3;background:rgba(5,12,28,0.72);backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);border-top:1px solid rgba(255,255,255,0.07);padding:18px 0;margin-top:28px;}
.reg-bar-inner{max-width:1080px;margin:0 auto;padding:0 36px;display:flex;align-items:center;justify-content:center;gap:16px;}
.reg-btn{display:inline-block;background:var(--accent);color:var(--navy-deep);font-weight:800;font-size:13px;padding:12px 28px;border-radius:30px;letter-spacing:.3px;white-space:nowrap;transition:opacity .15s,transform .15s;cursor:pointer;border:none;font-family:'Inter',sans-serif;}
.reg-btn:hover{opacity:.88;transform:translateY(-1px)}
.reg-note{font-size:11px;color:rgba(255,255,255,0.32);}

/* ══ ABOUT ══ */
.about{background:#0c1321;padding:56px 0;border-bottom:1px solid rgba(255,255,255,0.06);}
.about-grid-v8{display:flex;flex-direction:column;align-items:center;gap:44px;}
.about-intro{text-align:center;max-width:740px;}
.about-intro .section-title{font-size:clamp(22px,2.8vw,32px);font-weight:900;color:#ffffff;line-height:1.2;padding-bottom:16px;}
.about-intro p{font-size:15px;color:rgba(255,255,255,0.60);line-height:1.82;}
.about-intro p strong{color:rgba(255,255,255,0.88);}
.hl{color:var(--accent);font-weight:700;}
.about-cards{display:grid;grid-template-columns:1fr 1fr 1fr;gap:22px;width:100%;}
.about-card{background:#1a202d;border:1px solid rgba(255,255,255,0.07);border-top:3px solid var(--accent);border-radius:14px;padding:28px 24px;display:flex;flex-direction:column;gap:8px;transition:box-shadow .2s,transform .2s;}
.about-card:hover{background:#20222b;box-shadow:0 10px 36px rgba(0,0,0,0.45);transform:translateY(-3px);}
.about-card .ac-icon{font-size:28px;padding-bottom:2px;}
.about-card .ac-label{font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:var(--accent);}
.about-card .ac-title{font-size:16px;font-weight:800;color:#ffffff;line-height:1.25;}
.about-card .ac-body{font-size:13px;color:rgba(255,255,255,0.55);line-height:1.68;flex:1;}
.about-card .ac-stat{font-size:34px;font-weight:900;color:var(--accent);line-height:1;margin-top:10px;}
.about-card .ac-stat-label{font-size:11px;color:rgba(255,255,255,0.42);}

/* ══ COMBINED ══ */
.combined{background:#101827;padding:64px 0;border-bottom:1px solid rgba(255,255,255,0.06);}
.combined-grid{display:grid;grid-template-columns:1.3fr 0.7fr;gap:44px;align-items:start;}
.report-hero .section-title{font-size:clamp(20px,2.4vw,28px);font-weight:900;color:#ffffff;line-height:1.2;padding-bottom:12px;}
.report-hero p.intro{font-size:15px;color:rgba(255,255,255,0.60);line-height:1.78;padding-bottom:22px;}
.book-row{display:flex;gap:24px;align-items:flex-start;background:#1a202d;border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:24px 22px;box-shadow:0 4px 20px rgba(0,0,0,0.35);padding-bottom:18px;}
.book-cover{flex:0 0 110px;width:110px;background:linear-gradient(160deg,var(--navy-deep) 0%,#0e3a6e 100%);border-radius:3px 10px 10px 3px;padding:14px 12px;box-shadow:-4px 4px 0 #b0bac6,5px 8px 18px rgba(0,0,0,.22),0 0 0 1px rgba(0,0,0,.06);min-height:150px;display:flex;flex-direction:column;justify-content:space-between;position:relative;overflow:hidden;}
.book-spine{position:absolute;left:0;top:0;bottom:0;width:5px;background:rgba(0,0,0,.28);border-radius:3px 0 0 3px;}
.book-badge-sm{position:absolute;top:8px;right:6px;background:var(--accent);color:var(--navy-deep);border-radius:4px;padding:2px 4px;font-size:7px;font-weight:800;text-transform:uppercase;letter-spacing:.4px;line-height:1.3;text-align:center;}
.book-logos-sm{font-size:7px;font-weight:700;color:rgba(255,255,255,.55);letter-spacing:.5px;padding-bottom:8px}
.book-title-sm{font-size:10px;font-weight:900;color:var(--white);line-height:1.3;padding-bottom:4px}
.book-title-sm span{color:var(--accent)}
.book-year-sm{font-size:8px;font-weight:700;letter-spacing:2px;color:var(--accent);text-transform:uppercase}
.book-details{flex:1}
.book-details h3{font-size:15px;font-weight:800;color:#ffffff;line-height:1.25;padding-bottom:8px;}
.book-details p{font-size:13px;color:rgba(255,255,255,0.52);line-height:1.65;padding-bottom:12px}
.takeaway-list{list-style:none;display:flex;flex-direction:column;gap:7px}
.takeaway-list li{display:flex;align-items:flex-start;gap:8px;font-size:13px;color:rgba(255,255,255,0.72);line-height:1.5;}
.takeaway-list li::before{content:'→';color:var(--accent);font-weight:700;flex:0 0 14px;margin-top:1px;}
.stats-sidebar .side-title{font-size:14px;font-weight:800;color:#ffffff;padding-bottom:6px;line-height:1.35;}
.stats-sidebar .side-body{font-size:12px;color:rgba(255,255,255,0.55);line-height:1.65;padding-bottom:16px;}
.stats-sidebar .side-source{font-size:10px;color:rgba(255,255,255,0.35);font-style:italic;padding-bottom:16px;}
.s-stack{display:flex;flex-direction:column;gap:10px}
.s-item{background:#1a202d;border:1px solid rgba(255,255,255,0.07);border-left:3px solid var(--accent);border-radius:8px;padding:12px 14px;display:flex;align-items:center;gap:12px;}
.s-item .s-num{font-size:22px;font-weight:900;color:var(--accent);line-height:1;flex:0 0 auto;min-width:52px;}
.s-item .s-lbl{font-size:12px;color:rgba(255,255,255,0.52);line-height:1.35}
.s-item .s-lbl strong{display:block;font-size:12px;color:rgba(255,255,255,0.82);font-weight:600;padding-bottom:1px;}

/* ══ ASSESS ══ */
.assess{background:#0c1321;padding:56px 0;border-bottom:1px solid rgba(255,255,255,0.06);}
.assess-inner{display:flex;align-items:center;gap:48px}
.assess-left{flex:1}
.assess-left .section-title{font-size:clamp(20px,2.4vw,28px);font-weight:900;color:#ffffff;padding-bottom:10px;}
.assess-left p{font-size:15px;color:rgba(255,255,255,0.60);line-height:1.75;padding-bottom:22px}
.btn-teal{display:inline-block;background:var(--accent);color:var(--navy-deep);font-weight:800;font-size:14px;padding:13px 30px;border-radius:30px;text-decoration:none;transition:opacity .15s,transform .15s;cursor:pointer;border:none;font-family:'Inter',sans-serif;}
.btn-teal:hover{background:#2575fc;color:#ffffff;}
.assess-right{flex:0 0 290px;background:#1a202d;border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:26px 22px;text-align:center;}
.ar-icon{font-size:42px;padding-bottom:10px}
.ar-steps{margin-top:14px;display:flex;flex-direction:column;gap:9px;text-align:left}
.ar-step{display:flex;align-items:flex-start;gap:9px;font-size:13px;color:rgba(255,255,255,0.55)}
.ar-num{flex:0 0 21px;height:21px;background:var(--accent);color:var(--navy-deep);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:800;margin-top:1px;}

/* ══ AGENDA ══ */
.agenda{background:#101827;padding:60px 0;border-bottom:1px solid rgba(255,255,255,0.06)}
.agenda-head{text-align:center;padding-bottom:36px}
.agenda-head .section-title{font-size:clamp(22px,2.8vw,32px);font-weight:900;color:#ffffff;padding-bottom:8px;}
.agenda-head p{color:rgba(255,255,255,0.50);}
.agenda-meta{display:flex;justify-content:center;gap:12px;flex-wrap:wrap;padding-bottom:32px;}
.am-item{display:flex;align-items:center;gap:7px;background:#1a202d;border:1px solid rgba(255,255,255,0.08);border-radius:30px;padding:7px 16px;font-size:13px;font-weight:600;color:rgba(255,255,255,0.75);}
.chi-timeline{max-width:660px;margin:0 auto}
.t-item{display:flex;gap:18px;align-items:flex-start;padding:15px 0;border-bottom:1px solid rgba(255,255,255,0.07);}
.t-item:last-child{border-bottom:none}
.t-time{flex:0 0 68px;font-size:12px;font-weight:700;color:var(--accent);padding-top:2px}
.t-icon{font-size:19px;flex:0 0 26px}
.t-body h4{font-size:14px;font-weight:700;color:#ffffff;padding-bottom:2px}
.t-body p{font-size:13px;color:rgba(255,255,255,0.52);line-height:1.5}
.t-speaker{display:inline-block;margin-top:5px;font-size:11px;font-weight:600;color:var(--accent);background:rgba(245,166,35,.08);border:1px solid rgba(245,166,35,.22);border-radius:20px;padding:2px 10px;}
.perks-row{display:flex;justify-content:center;gap:10px;flex-wrap:wrap;margin-top:28px;}
.pk{display:flex;align-items:center;gap:6px;background:#1a202d;border:1px solid rgba(255,255,255,0.08);border-radius:30px;padding:7px 14px;font-size:12px;font-weight:600;color:rgba(255,255,255,0.70);}

/* ══ CTA ══ */
.cta{background:linear-gradient(135deg,var(--navy-deep) 0%,#0a2244 60%,#0e3a6e 100%);padding:64px 0;text-align:center;}
.cta h2{font-size:clamp(26px,3.5vw,40px);font-weight:900;color:var(--white);padding-bottom:10px}
.cta p{font-size:15px;color:rgba(255,255,255,.6);padding-bottom:30px}
/* CTA actions: stacked flex column, centered */
.cta-actions{
  display:flex;
  flex-direction:column;
  align-items:center;
  gap:16px;
}
.cta-note{
  display:flex;
  align-items:center;
  justify-content:center;
  gap:8px;
  background:rgba(255,255,255,.07);
  border:1px solid rgba(255,255,255,.11);
  border-radius:30px;
  padding:10px 22px;
  font-size:13px;
  color:rgba(255,255,255,.65);
  max-width:480px;
  width:100%;
  text-align:center;
  flex-wrap:wrap;
}
.cta-assess{
  display:inline-block;
  font-size:13px;
  color:var(--teal);
  text-decoration:none;
  font-weight:600;
}

    .elementor-174880 .elementor-element.elementor-element-cda9178 {
             display: none;
    }
}
.cta-assess:hover{text-decoration:underline}

/* ══ TOUR LOCATIONS ══ */
.tour-locations{background:#101827;padding:64px 0;border-bottom:1px solid #d8dde8;}
.tour-locations-head{text-align:center;padding-bottom:40px;}
.tour-locations-head h2{font-size:clamp(22px,2.8vw,32px);font-weight:900;color:#ffffff;letter-spacing:1.5px;text-transform:uppercase;}
.tour-loc-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;max-width:900px;margin:0 auto;}
.tour-loc-card{background:#ffffff;border:1.5px solid #d8dde8;border-radius:16px;padding:36px 6px;text-align:center;display:flex;flex-direction:column;align-items:center;gap:0;transition:box-shadow .2s,transform .2s,border-color .2s;}
.tour-loc-card:hover{box-shadow:0 8px 32px rgba(30,60,140,0.10);transform:translateY(-3px);}
.tour-loc-card.active{border:2.5px solid #1a3a8c;box-shadow:0 6px 28px rgba(26,58,140,0.13);}
.tlc-flag{width:72px;height:72px;border-radius:50%;overflow:hidden;padding-bottom:18px;flex:0 0 72px;}
.tlc-flag img{width:100%;height:100%;object-fit:cover;display:block;}
.tlc-city{font-size:20px;font-weight:800;color:#1a2340;padding-bottom:2px;}
.tlc-country{font-size:13px;font-weight:600;color:#7b8aaa;padding-bottom:20px;}
.tlc-venue-row{display:flex;align-items:center;gap:7px;font-size:13px;color:#3a4a72;padding-bottom:8px;justify-content:center;}
.tlc-venue-row svg{flex:0 0 16px;color:#1a3a8c;}
.tlc-date-row{display:flex;align-items:center;gap:7px;font-size:13px;color:#3a4a72;padding-bottom:0;justify-content:center;}
.tlc-date-row svg{flex:0 0 16px;color:#1a3a8c;}


/* ══════════════════════════════════════════
   MASTER MOBILE RESPONSIVE
══════════════════════════════════════════ */

/* ── Tablet + iPad Mini (≤860px) ── */
@media(max-width:860px){
  .wrap{padding:0 20px}

  /* Nav */
  nav.chi-nav{padding:0 20px!important}
  .nav-links{display:none}

  /* Hero — stack to single column */
  .hero{background-attachment:scroll}
  .hero-inner{padding:36px 0 0}
  .hero-v9-grid{
    grid-template-columns:1fr!important;
    gap:24px;
  }
  .assess-right{flex:none;width:100%;text-align:left;}
  
  .hero-index-line2{white-space:normal}

  /* Value cards — SINGLE column */
  .hero-value-cards{grid-template-columns:1fr!important;gap:10px}

  /* Right panel */
  .hero-right-v9{
    display:flex!important;
    width:100%;
    border-radius:14px;
    padding:20px 18px 16px;
    margin-top:4px;
  }
  .hrv9-spk{gap:10px;padding:6px 0;}
  .hrv9-avatar{width:52px!important;height:52px!important;flex:0 0 52px!important;}

  /* Reg bar */
  .reg-bar-inner{flex-direction:column;gap:10px;padding:0 20px}

  /* About cards — SINGLE column */
  .about-cards{grid-template-columns:1fr!important}
  .about{padding:40px 0}

  /* Research */
  .combined{padding:44px 0}
  .combined-grid{grid-template-columns:1fr!important;gap:28px}
  .book-row{flex-direction:column;gap:18px}
  .book-cover{width:100%;flex:none;min-height:120px;flex-direction:row;padding:14px 16px;border-radius:10px;gap:14px}
  .book-year-sm{margin-top:auto}

  /* Self-assessment */
  .assess{padding:40px 0}
  .assess-inner{flex-direction:column;gap:24px}
  .assess-right{flex:none;width:100%}

  /* Agenda */
  .agenda{padding:44px 0}
  .agenda-meta{gap:8px}
  .am-item{font-size:12px;padding:6px 12px}
  .t-item{gap:12px}
  .t-time{flex:0 0 56px;font-size:11px}

  /* Perks */
  .perks-row{gap:8px}
  .pk{font-size:11px;padding:6px 12px}

  /* CTA */
  .cta{padding:44px 0}
  .cta-note{
    font-size:12px;
    padding:10px 16px;
    max-width:100%;
  }

  /* Tour locations — single column on tablet */
  .tour-loc-grid{grid-template-columns:1fr;max-width:400px;}
  .tour-locations{padding:44px 0;}

  /* Footer */
  footer.chi-footer{flex-direction:column;gap:6px;text-align:center;padding:18px 20px}

  /* Modal */
  .gf-modal-box{padding:28px 18px 24px;margin:0 8px}
  .gf-modal-title{font-size:18px}
}

/* ── Mobile (≤480px) ── */
@media(max-width:480px){
  .wrap{padding:0 16px}
  nav.chi-nav{padding:0 16px!important}

  /* Hero */
  .hero-inner{padding:28px 0 0}
  .hero-index-line1{font-size:26px}
  .hero-index-line2{font-size:26px}
  .hero-index-line3{font-size:20px}
  .hero-body-copy{font-size:13.5px}
  .hero-brand-attribution{flex-wrap:wrap;gap:6px}
    .btn-gold {
        width: 60%;
          }
  /* Value cards — single column */
  .hero-value-cards{grid-template-columns:1fr!important}

  /* Right panel — compact */
  .hero-right-v9{padding:16px 14px 14px}
  .hrv9-avatar{width:44px!important;height:44px!important;flex:0 0 44px!important;border-radius:8px!important;}
  .hrv9-spk-info strong{font-size:12px!important}
  .hrv9-spk-info span{font-size:10px!important}
  .hrv9-org{font-size:10px!important}
  .hrv9-perk-tags{gap:4px}
  .hrv9-ptag{font-size:10px;padding:3px 8px}

  /* About — single column */
  .about-cards{grid-template-columns:1fr!important}
  .assess-right{text-align:left;}

  /* Book */
  .book-row{padding:16px 14px}
  .book-cover{display:none}

  /* Assess */
  .btn-teal{font-size:13px;padding:12px 20px;width:100%;text-align:center;display:block}
  .btn-gold{font-size:13px;padding:12px 22px}

  /* Agenda */
  .t-time{flex:0 0 46px;font-size:10px}
  .t-icon{flex:0 0 20px;font-size:16px}

  /* Perks — 2 per row */
  .perks-row{display:grid;grid-template-columns:1fr 1fr;gap:8px}
  .pk{justify-content:center;font-size:11px;padding:8px 10px}

  /* CTA */
  .cta-actions{padding:0 4px}
  .cta-note{font-size:12px;padding:10px 14px;}
  .btn-gold{width:50%;text-align:center;}

  /* Modal */
  .gf-modal-box{padding:24px 14px 20px;margin:0 4px}

  /* Tour locations */
  .tour-loc-grid{gap:16px;}
  .tour-loc-card{padding:28px 20px;}
}

/* ══ FOOTER ══ */
footer.chi-footer{background:#070d17;padding:18px 36px;display:flex;align-items:center;justify-content:space-between;border-top:1px solid rgba(255,255,255,0.05);}
footer.chi-footer p{font-size:12px;color:rgba(255,255,255,.3)}
footer.chi-footer a{color:rgba(255,255,255,.35);text-decoration:none}
footer.chi-footer a:hover{color:var(--accent)}
@media(max-width:860px){footer.chi-footer{flex-direction:column;gap:6px;text-align:center}}
</style>

<!-- ══ MODAL (Form 297) ══ -->
<div class="gf-modal-overlay" id="modal-register" role="dialog" aria-modal="true" aria-labelledby="modal-register-title">
  <div class="gf-modal-box">
    <button class="gf-modal-close" onclick="closeModal('modal-register')" aria-label="Close">&times;</button>
    <div class="gf-modal-eyebrow">Boston &middot; April 23, 2026</div>
    <div class="gf-modal-title" id="modal-register-title">Reserve Your Seat</div>
    <div class="gf-modal-sub">Invite-only &middot; Executive briefing &middot; Limited to 30 seats</div>
    <?php echo do_shortcode('[gravityforms id="297" title="false" description="false" ajax="true"]'); ?>
  </div>
</div>

<!-- NAV -->
<nav class="chi-nav">
  <div class="logo-wrap">
    <img src="https://www.zycus.com/wp-content/uploads/2025/11/ZYCUS-logo-white.png" alt="Zycus" style="height:28px;width:auto;display:block;" />
  </div>
  <ul class="nav-links">
    <li><a href="#" class="active">Overview</a></li>
    <li><a href="#agenda-section">Agenda</a></li>
    <li><a href="#research-section">Research</a></li>
    <li><a href="#assessment-section">Self-Assessment</a></li>
  </ul>
  <button class="btn-gold" onclick="openModal('modal-register')">Register Now</button>
</nav>


<!-- ══ HERO ══ -->
<section class="hero" id="overview-section">
  <div class="hero-hex"></div>
  <div class="hero-inner">
    <div class="wrap">
      <div class="hero-brand-bar">
        <div class="hero-brand-badge">
          <span class="hero-brand-text">PROCUREMENT AI WORLD TOUR &nbsp;<span style="color:#f5a623;font-weight:900">2026</span></span>
        </div>
        <div style="display:flex;gap:7px;align-items:center">
          <span class="pill on" style="font-size:10px;padding:3px 10px">Boston</span>
          <span class="pill" style="font-size:10px;padding:3px 10px">Atlanta</span>
          <span class="pill" style="font-size:10px;padding:3px 10px">Chicago</span>
        </div>
      </div>

      <div class="hero-v9-grid">
        <div class="hero-left-v9">
          <div class="hero-launch-badge"><span class="hero-launch-dot"></span>Exclusive Launch Event</div>
          <div class="hero-index-title">
            <span class="hero-index-line1">The Agentic AI in</span>
            <span class="hero-index-line2">Procurement Adoption Index</span>
            <span class="hero-index-line3">The First-Ever Industry Benchmark</span>
          </div>
          <p class="hero-body-copy">Be among the first to see <strong>Hackett &amp; Zycus's landmark joint research</strong> — with live findings, real benchmarks, and a <em>personalised diagnostic</em> that maps exactly where your org stands and how to get to Agentic-first.</p>
          <div class="hero-brand-attribution">
            <span>A joint initiative by</span>
            <span class="hba-pill">The Hackett Group</span>
            <span class="hba-x">×</span>
            <span class="hba-pill">Zycus</span>
          </div>
          <div class="hero-value-cards">
            <div class="hvc-card"><span class="hvc-icon">📊</span><div class="hvc-title">Get the Report</div><div class="hvc-body">First-ever Agentic AI Procurement Adoption Index — live findings &amp; real peer benchmarks.</div></div>
            <div class="hvc-card"><span class="hvc-icon">🔍</span><div class="hvc-title">Real-Time Diagnostic</div><div class="hvc-body">See exactly where your organisation stands vs. US &amp; global peers — on the spot.</div></div>
            <div class="hvc-card"><span class="hvc-icon">🗺️</span><div class="hvc-title">Your Personalised Roadmap</div><div class="hvc-body">Walk away with a tailored action plan to move from where you are to Agentic-first.</div></div>
          </div>
          <div class="hero-cta-row">
            <button class="btn-gold" onclick="openModal('modal-register')">Claim Your Seat</button>
            <a href="https://evt.to/p1dwq1ps5sv2" class="bc-cal-link" target="_blank">📅 Add to Calendar</a>
            <span class="hero-cta-sub">Invite-only. Executive briefing.</span>
          </div>
        </div>

        <div class="hero-right-v9">
  <div class="hrv9-label">Event Details</div>
  <div class="hrv9-row"><span class="hrv9-icon">📅</span><div class="hrv9-detail"><strong>Thursday, April 23, 2026</strong>3:30 PM – 6:30 PM ET</div></div>
 <div class="hrv9-row"><span class="hrv9-icon">🏛️</span><div class="hrv9-detail"><strong>The Liberty Hotel </strong> Charles St, Boston MA</div></div> 
  <div class="hrv9-divider">Presenting the Index</div>
  <div class="hrv9-spk">
    <div class="hrv9-avatar hrv9-avatar-chris"><img src="https://www.zycus.com/wp-content/uploads/2024/02/chris-sawchuk.webp" alt="Chris Sawchuk" /></div>
    <div class="hrv9-spk-info"><strong>Chris Sawchuk</strong><div class="hrv9-org">The Hackett Group</div><span>Principal Executive Advisor &amp;<br/>Global Procurement Practice Leader</span></div>
  </div>
  <div class="hrv9-divider">Also Presenting</div>
  <div class="hrv9-spk">
    <div class="hrv9-avatar"><img src="https://www.zycus.com/wp-content/uploads/2025/08/michael.webp" alt="Michael McCarthy" /></div>
    <div class="hrv9-spk-info"><strong>Michael McCarthy</strong><span>Vice President · Zycus</span></div>
  </div>
  <div class="hrv9-spk">
    <div class="hrv9-avatar"><img src="https://www.zycus.com/wp-content/uploads/2023/02/ronit-wadhwa-230.jpg" alt="Ronit Wadhwa" /></div>
    <div class="hrv9-spk-info"><strong>Ronit Wadhwa</strong><span>Senior Solution Architect · Zycus</span></div>
  </div>
  <div class="hrv9-perks">
    <div class="hrv9-perk-line"><span class="perk-star">★</span><span><strong>A Great Evening — On Us</strong></span></div>
    <div class="hrv9-perk-tags">
      <span class="hrv9-ptag">🚗 Uber Vouchers</span>
      <span class="hrv9-ptag">🍴 Cocktails &amp; Bites</span>
      <span class="hrv9-ptag">📘 Hackett Report</span>
    </div>
  </div>
  <div class="hrv9-seats">Limited to 30 seats · Invite-only</div>
</div>
      </div>
    </div>
  </div>
  <div class="reg-bar">
    <div class="reg-bar-inner">
      <span class="reg-note">Seats are limited &mdash; RSVP required</span>
      <button class="btn-gold" onclick="openModal('modal-register')">Reserve Your Seat</button>
    </div>
  </div>
</section>


<!-- ══ ABOUT ══ -->
<section class="about">
  <div class="wrap">
    <div class="about-grid-v8">
      <div class="about-intro">
        <p class="tag">Boston · April 23, 2026</p>
        <h2 class="section-title">An Exclusive Briefing.<br/>Not a Conference.</h2>
        <p><strong>The Procurement AI World Tour arrives in Boston — a curated, invite-only evening for CPOs and senior procurement leaders.</strong> Anchored by the first-ever <span class="hl">Hackett Group Agentic AI in Procurement Adoption Index 2026</span>, the only primary research benchmarking how procurement organizations are navigating the shift to autonomous AI workflows.</p>
      </div>
      <div class="about-cards">
        <div class="about-card"><div class="ac-icon">🔬</div><div class="ac-label">Primary Research</div><div class="ac-title">Live Hackett Index Findings</div><div class="ac-body">The first-ever Agentic AI in Procurement Adoption Index 2026 — 200+ organizations, real benchmarks, presented live by Chris Sawchuk.</div><div class="ac-stat">200+</div><div class="ac-stat-label">organizations benchmarked</div></div>
        <div class="about-card"><div class="ac-icon">🎯</div><div class="ac-label">Invite-Only</div><div class="ac-title">Closed-Door Executive Briefing</div><div class="ac-body">Not a webinar. Not a conference. A curated closed-room session with peers who run procurement at scale — CPOs, VPs and senior leaders only.</div><div class="ac-stat">30</div><div class="ac-stat-label">senior procurement leaders</div></div>
        <div class="about-card"><div class="ac-icon">🚀</div><div class="ac-label">Actionable</div><div class="ac-title">Walk Away With Your Benchmark</div><div class="ac-body">Know exactly where your organization stands on the Agentic AI maturity curve and leave with a physical copy of the Hackett report.</div><div class="ac-stat">86%</div><div class="ac-stat-label">ready for autonomous AI negotiation</div></div>
      </div>
    </div>
  </div>
</section>


<!-- ══ RESEARCH ══ -->
<section class="combined" id="research-section">
  <div class="wrap">
    <div class="combined-grid">
      <div class="report-hero">
        <p class="tag">The Research Behind This Evening</p>
        <h2 class="section-title">The Research That<br/>Changes the Conversation.</h2>
        <p class="intro">Developed in partnership with Zycus, this is the <strong>first and only primary research study</strong> benchmarking Agentic AI adoption across 200+ procurement organizations. Chris Sawchuk will present the live findings at the Boston briefing.</p>
        <div class="book-row">
          <div class="book-cover">
            <div class="book-spine"></div>
            <div class="book-badge-sm">FIRST<br/>OF ITS<br/>KIND</div>
            <div><div class="book-logos-sm">HACKETT × ZYCUS</div><div class="book-title-sm">Agentic AI in<br/>Procurement<br/><span>Adoption Index</span></div></div>
            <div class="book-year-sm">2026</div>
          </div>
          <div class="book-details">
            <h3>What You'll Walk Away With</h3>
            <p>200+ organizations · North America & Europe · Primary research · Live presentation by Chris Sawchuk</p>
            <ul class="takeaway-list">
              <li>Your organization's position on the Hackett Agentic AI maturity model</li>
              <li>How peers are prioritizing use cases & managing governance risk</li>
              <li>Top 5 process areas with highest expected ROI from Agentic AI</li>
              <li>The gap between leaders and laggards — and what separates them</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="stats-sidebar">
        <p class="tag">By the Numbers</p>
        <p class="side-title">Agentic AI Is Already Rewriting Procurement.</p>
        <p class="side-body">The gap between leaders and laggards is wider than anyone expected — and growing fast.</p>
        <p class="side-source">Source: Hackett Group Adoption Index 2026 · 200+ organizations</p>
        <div class="s-stack">
          <div class="s-item"><div class="s-num">86%</div><div class="s-lbl"><strong>Ready to Let AI Negotiate</strong>open to autonomous tail spend agents</div></div>
          <div class="s-item"><div class="s-num">&lt;50%</div><div class="s-lbl"><strong>Confident in Governance</strong>of CPOs can monitor & control it</div></div>
          <div class="s-item"><div class="s-num">3%</div><div class="s-lbl"><strong>Managing Tail Spend Today</strong>the intent-action gap is enormous</div></div>
          <div class="s-item"><div class="s-num">12%</div><div class="s-lbl"><strong>Budget Shift Incoming</strong>of tech spend to Agentic AI in 3 yrs</div></div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══ SELF-ASSESSMENT ══ -->
<section class="assess" id="assessment-section">
  <div class="wrap">
    <div class="assess-inner">
      <div class="assess-left">
        <p class="tag">Know Before You Arrive</p>
        <h2 class="section-title">Where Does Your Organization<br/>Actually Stand?</h2>
        <p>Most procurement leaders know AI is moving fast. Few know exactly where their organization sits on the maturity curve. Take our 5-minute Agentic AI Readiness Assessment — built on the Hackett Index framework — and walk into the room already knowing your score.</p>
        <a href="/resources/tool/agentic-ai-procurement-readiness-assessment" class="btn-gold" target="_blank">Take the Free Self-Assessment</a>
      </div>
      <div class="assess-right">
        <div class="ar-icon">🎯</div>
        <p style="font-size:14px;font-weight:700;color:rgba(255,255,255,0.88);padding-bottom:6px">Agentic AI Readiness Check</p>
        <p style="font-size:12px;color:rgba(255,255,255,0.45);padding-bottom:14px">5 minutes · Free · Hackett Index Framework</p>
        <div class="ar-steps">
          <div class="ar-step"><div class="ar-num">1</div><span>Answer questions mapped to the Hackett framework</span></div>
          <div class="ar-step"><div class="ar-num">2</div><span>Get your maturity score across key AI dimensions</span></div>
          <div class="ar-step"><div class="ar-num">3</div><span>Walk in knowing your position in the room</span></div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ══ AGENDA ══ -->
<section class="agenda" id="agenda-section">
  <div class="wrap">
    <div class="agenda-head">
      <p class="tag">The Evening</p>
      <h2 class="section-title">Where Research Comes to Life.</h2>
      <p style="font-size:14px;max-width:520px;margin:0 auto">The data is the foundation. The evening is where it becomes a conversation with peers who run procurement at scale.</p>
    </div>
    <div class="agenda-meta">
      <div class="am-item">📍 The Liberty Hotel, Charles St, Boston MA</div>
      <div class="am-item">📅 Thursday, April 23, 2026</div>
      <div class="am-item">🕐 3:30 PM – 6:30 PM ET</div>
    </div>
    <div class="chi-timeline">
      <div class="t-item"><span class="t-time">3:30 PM</span><span class="t-icon">☕</span><div class="t-body"><h4>Arrivals & Networking</h4><p>Welcome drinks, coffee and peer connections</p></div></div>
      <div class="t-item"><span class="t-time">4:00 PM</span><span class="t-icon">🎤</span><div class="t-body"><h4>Keynote — Hackett Index Live Findings</h4><p>Agentic AI Adoption Index 2026 · US benchmarks · What the data means for your organization</p><span class="t-speaker">Chris Sawchuk · The Hackett Group</span></div></div>
      <div class="t-item"><span class="t-time">4:50 PM</span><span class="t-icon">💡</span><div class="t-body"><h4>Live Zycus AI Demo</h4><p>Merlin Intake · Autonomous Negotiation Agents · Real use cases, no slides</p>
      <span class="t-speaker">Michael McCarthy & Ronit Wadhwa · Zycus</span>
      </div></div>
      <div class="t-item"><span class="t-time">5:30 PM</span><span class="t-icon">💬</span><div class="t-body"><h4>Interactive Roundtable</h4><p>Closed-room peer discussion on governance, use case prioritization & the path from S2P to I2O</p></div></div>
      <div class="t-item"><span class="t-time">6:15 PM</span><span class="t-icon">🥂</span><div class="t-body"><h4>Executive Networking</h4><p>Handcrafted cocktails · Amazing bites · Great company</p></div></div>
    </div>
    <div class="perks-row">
      <div class="pk">🚗 Uber Vouchers Included</div>
      <div class="pk">🍴 Food & Handcrafted Cocktails</div>
      <div class="pk">📘 Hackett Report Take-Home</div>
    </div>
  </div>
</section>


<!-- ══ CTA ══ -->
<section class="cta">
  <div class="wrap">
    <p class="tag" style="display:block;padding-bottom:10px">April 23, 2026 · Boston</p>
    <h2>Reserve Your Seat</h2>
    <p>Invite-only · CPOs and senior procurement leaders · Seats are limited</p>
    <div class="cta-actions">
      <button class="btn-gold" onclick="openModal('modal-register')">Register Your Interest →</button>
      <div class="cta-note">📘 All attendees receive the exclusive <strong>Hackett Agentic AI in Procurement Adoption Index 2026</strong></div>
      <a href="/resources/tool/agentic-ai-procurement-readiness-assessment" class="cta-assess" target="_blank">🎯 Take the Free Agentic AI Self-Assessment →</a>
    </div>
  </div>
</section>


<!-- ══ TOUR LOCATIONS ══ -->
<section class="tour-locations">
  <div class="wrap">
    <div class="tour-locations-head">
      <h2>Tour Locations</h2>
    </div>
    <div class="tour-loc-grid">

      <!-- Atlanta -->
      <div class="tour-loc-card">
        <div class="tlc-flag">
          <img src="https://flagcdn.com/w160/us.png" alt="USA flag" />
        </div>
        <div class="tlc-city">Atlanta</div>
        <div class="tlc-country">USA</div>
        <div class="tlc-venue-row">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          The Ritz-Carlton, Atlanta
        </div>
        <div class="tlc-date-row">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Thursday, 12th March 2026
        </div>
      </div>

      <!-- Chicago (active/highlighted) -->
      <div class="tour-loc-card active">
        <div class="tlc-flag">
          <img src="https://flagcdn.com/w160/us.png" alt="USA flag" />
        </div>
        <div class="tlc-city">Chicago</div>
        <div class="tlc-country">USA</div>
        <div class="tlc-venue-row">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          The Metropolitan, Willis Tower
        </div>
        <div class="tlc-date-row">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Wednesday, 8th April 2026
        </div>
      </div>

      <!-- Boston -->
      <div class="tour-loc-card">
        <div class="tlc-flag">
          <img src="https://flagcdn.com/w160/us.png" alt="USA flag" />
        </div>
        <div class="tlc-city">Boston</div>
        <div class="tlc-country">USA</div>
        <div class="tlc-venue-row">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          The Liberty Hotel, Charles St, Boston MA
        </div>
        <div class="tlc-date-row">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          Thursday, 23rd April, 2026
        </div>
      </div>

    </div>
  </div>
</section>


<!-- FOOTER -->
<footer class="chi-footer">
  <p>© 2026 Zycus Inc. All rights reserved.</p>
  <p><a href="https://www.zycus.com" target="_blank">zycus.com</a> &nbsp;·&nbsp; <a href="/privacy-policy" target="_blank">Privacy Policy</a></p>
</footer>

<script>
function openModal(id) {
  var overlay = document.getElementById(id);
  if (!overlay) return;
  document.querySelectorAll('.gf-modal-overlay.active').forEach(function(el) {
    if (el.id !== id) el.classList.remove('active');
  });
  overlay.classList.add('active');
  document.body.classList.add('modal-open');
  setTimeout(function() {
    var first = overlay.querySelector('input:not([type="hidden"]), select, textarea');
    if (first) first.focus();
  }, 300);
}

function closeModal(id) {
  var el = document.getElementById(id);
  if (el) el.classList.remove('active');
  document.body.classList.remove('modal-open');
}

document.querySelectorAll('.gf-modal-overlay').forEach(function(overlay) {
  overlay.addEventListener('click', function(e) {
    if (e.target === overlay) closeModal(overlay.id);
  });
});

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    document.querySelectorAll('.gf-modal-overlay.active').forEach(function(el) {
      closeModal(el.id);
    });
  }
});

jQuery(document).on('gform_confirmation_loaded', function(event, formId) {
  if (formId === 297) {
    setTimeout(function() { closeModal('modal-register'); }, 2800);
  }
});
</script>

<?php get_footer(); ?>