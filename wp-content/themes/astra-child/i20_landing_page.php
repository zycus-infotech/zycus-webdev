<?php
/*
Template Name: I20 Landing Page
Description: Custom page template for I20 Landing Page
*/
// get_header();

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<?php
// Capture wp_head and strip all CSS — keeps Rank Math meta intact
ob_start();
wp_head();
$head = ob_get_clean();
// Remove stylesheet link tags
$head = preg_replace('/<link[^>]+rel=["\']stylesheet["\'][^>]*\/?>/i', '', $head);
// Remove inline style blocks injected by theme/plugins
$head = preg_replace('/<style[^>]*>.*?<\/style>/is', '', $head);
echo $head;
?>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<style>
:root {
  --blue:       #0035af;
  --blue-mid:   #0035af;
  --blue-light: #0035af;
  --teal:       #00F3FF;
  --navy:       #001a5e;
  --navy-deep:  #002a8a;
  --gradient:   #0035af;
  --bg-white:   #ffffff;
  --bg-light:   #f4f7fd;
  --bg-dark:    #001a5e;
  --bg-card:    #ffffff;
  --bg-card-alt:#f0f5ff;
  --text-dark:  #0d1a35;
  --text-mid:   #3d5280;
  --text-light: #ffffff;
  --text-muted: #222223;
  --border:     #dce6f7;
  --border-blue:rgba(0,53,175,0.2);
  --teal-dim:   rgba(21,193,159,0.10);
  --blue-dim:   rgba(0,53,175,0.08);
  --red:        #e34c4c;
  --red-dim:    rgba(227,76,76,0.07);
  --amber:      #d97706;
  --amber-dim:  rgba(217,119,6,0.08);
}

* { margin:0; padding:0; box-sizing:border-box; }
html { scroll-behavior:smooth; }
body {
  font-family:'Inter',sans-serif;
  background: var(--bg-white);
  color: var(--text-dark);
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}
#field_396_30{
    display: none !important;
}
/* ========== NAV ========== */
.nav {
  position:fixed; top:0; width:100%; z-index:100;
  padding:16px 48px;
  display:flex; justify-content:space-between; align-items:center;
  background: transparent;
  backdrop-filter: none;
  border-bottom: 1px solid transparent;
  transition: background 0.3s ease, border-color 0.3s ease, backdrop-filter 0.3s ease;
}
.nav.scrolled {
  background: #001a5e;
  backdrop-filter: blur(20px);
  border-bottom-color: rgba(255, 255, 255, 0.08);
}
.nav-logo { display:block;width:160px; }
.nav-cta {
  background-color: transparent !important;
  font-family: "Inter", sans-serif !important;
  font-size: 15px !important;
  font-weight: 500 !important;
  line-height: 1em !important;
  color: #fff !important;
  border-style: solid !important;
  border-width: 2px !important;
  border-color: #fff !important;
  border-radius: 50px !important;
  padding: 12px 25px !important;
  text-decoration: none;
  cursor: pointer;
  transition: background-color 0.2s, color 0.2s;
  display: inline-block;
}
.nav-cta:hover { background-color: #fff !important; color: #0035af !important; }

/* ========== HERO ========== */
.hero-wrap {
    position: relative;
    overflow: hidden;
    background-color: #010b2a;
    background-image: url(https://media.zycus.com/wp-content/uploads/2026/03/30125631/i20them-hq-scaled.webp);
    background-size: 100%;
    background-position: top right;
    background-repeat: no-repeat;
    min-height: 100vh;
}

.hero-wrap::before {
    content: '';
    position: absolute;
    inset: 0;
    background: linear-gradient(90deg, rgb(4 23 67) 0%, rgb(2 10 37) 45%, rgb(0 51 169 / 22%) 75%, #041641 100%);
    z-index: 1;
    pointer-events: none;
}

/* ── NEW: two-column hero layout ── */
.hero {
  min-height: 100vh;
  display: flex;
  flex-direction: row;
  align-items: center;
  gap: 64px;
  padding: 140px 48px 80px;
  position: relative;
  z-index: 2;
  max-width: 1320px;
  margin: 0 auto;
}
.hero-left {
  flex: 1 1 0;
  min-width: 0;
  display: flex;
  flex-direction: column;
}
.hero-right {
  flex: 0 0 420px;
  width: 420px;
}

.hero-eyebrow {
  font-size:12px; font-weight:700; color:var(--teal);
  text-transform:uppercase; letter-spacing:3px; margin-bottom:28px;
  opacity:0; animation:fadeUp 0.6s 0.2s forwards;
}
.hero h1 {
  font-weight:800; font-size:clamp(40px,4.5vw,55px);
  line-height:1.08; letter-spacing:-1.5px; color:#fff;
  max-width:680px; opacity:0; animation:fadeUp 0.7s 0.35s forwards;
}
.hero h1 em { font-style:italic; color:var(--teal); }

.hero-sub {
  font-size:17px; line-height:1.7; color:rgba(255,255,255,0.78);
  max-width:540px; margin-top:28px;
  opacity:0; animation:fadeUp 0.7s 0.5s forwards;
}
.hero-sub strong { color:#fff; font-weight:600; }

.hero-stats {
  margin-top:44px; opacity:0; animation:fadeUp 0.7s 0.65s forwards;
}
.hero-stats-label {
  font-size:11px; font-weight:700; color:var(--teal);
  text-transform:uppercase; letter-spacing:2.5px;
  margin-bottom:20px; padding-bottom:12px;
  border-bottom:1px solid rgba(0,243,255,0.28);
  display:inline-block;
}
.hero-stats-row { display:flex; gap:40px; flex-wrap:wrap; }
.hero-stat-num { font-size:34px; font-weight:800; color:#00F3FF; }
.hero-stat-label { font-size:12px; color:rgba(255,255,255,0.65); margin-top:4px; line-height:1.4; }

.hero-scroll {
  position:absolute; bottom:40px; left:48px;
  font-size:11px; color:rgba(255,255,255,0.4);
  letter-spacing:2px; text-transform:uppercase;
  display:flex; align-items:center; gap:12px;
  opacity:0; animation:fadeUp 0.7s 0.9s forwards;
  z-index: 2;
}
.hero-scroll::before { content:''; width:24px; height:1px; background:rgba(255,255,255,0.3); }

/* ── NEW: glass form card ── */
.hero-form-card {
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(0,243,255,0.22);
  border-radius: 16px;
  padding: 36px 32px;
  backdrop-filter: blur(12px);
  opacity: 0;
  animation: fadeUp 0.7s 0.5s forwards;
}
.hero-form-card-title {
  font-size: 22px;
  font-weight: 700;
  color: #fff;
  margin-bottom: 6px;
  letter-spacing: -0.3px;
}
.hero-form-card-sub {
  font-size: 14px;
  color: #ffffffbd;
  margin-bottom: 10px;
  line-height: 1.5;
}

/* ── NEW: Gravity Form 396 — dark glass overrides ── */

/* Hide GF title rendered by title="true" and restyle it */
.hero-form-card .gform_wrapper .gform_title {
  display: none; /* we render our own title above */
}
.hero-form-card .gform_wrapper .gform_description {
  display: none;
}

/* Remove GF default wrapper padding/margin */
.hero-form-card .gform_wrapper,
.hero-form-card .gform_wrapper form {
  margin: 0 !important;
  padding: 0 !important;
  background: transparent !important;
  border: none !important;
  box-shadow: none !important;
}

/* Field list */
.hero-form-card .gform_wrapper ul.gform_fields {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0;
}

.hero-form-card .gform_wrapper li.gfield {
  margin-bottom: 12px !important;
  padding: 0 !important;
}

/* Two-column for first/last name (GF half-width fields) */
.hero-form-card .gform_wrapper .gform_fields {
  display: grid;
  grid-template-columns: 1fr;
  gap: 0;
}

/* If GF is configured with two half-width fields side by side */
.hero-form-card .gform_wrapper .gf_left_half,
.hero-form-card .gform_wrapper .gf_right_half {
  width: 48% !important;
  display: inline-block !important;
  vertical-align: top;
  margin-bottom: 12px !important;
}
.hero-form-card .gform_wrapper .gf_left_half  { margin-right: 4% !important; }
.footer-badge a{text-decoration:none;}
/* Labels */
.hero-form-card .gform_wrapper label.gfield_label, .hero-form-card .gform_wrapper .gfield_label {
    font-family: 'Inter', sans-serif !important;
    font-size: 11px !important;
    font-weight: 600 !important;
    color: rgb(255 255 255 / 93%) !important;
    text-transform: uppercase !important;
    letter-spacing: 1.5px !important;
    margin-bottom: 11px !important;
    margin-top: 19px;
    display: block !important;
}

/* Sub-labels (e.g. name field first/last) */
.hero-form-card .gform_wrapper .name_first label,
.hero-form-card .gform_wrapper .name_last label,
.hero-form-card .gform_wrapper .gfield_sublabel {
  font-size: 10px !important;
  color: rgba(255,255,255,0.35) !important;
  text-transform: uppercase !important;
  letter-spacing: 1px !important;
  margin-top: 4px !important;
}

/* Name field two-column split */
.hero-form-card .gform_wrapper .ginput_complex.ginput_container_name {
  display: grid !important;
  grid-template-columns: 1fr 1fr !important;
  gap: 12px !important;
}
.hero-form-card .gform_wrapper .ginput_complex.ginput_container_name span {
  display: flex !important;
  flex-direction: column !important;
}

/* Inputs, selects, textareas */
.hero-form-card .gform_wrapper input[type="text"],
.hero-form-card .gform_wrapper input[type="email"],
.hero-form-card .gform_wrapper input[type="tel"],
.hero-form-card .gform_wrapper input[type="number"],
.hero-form-card .gform_wrapper input[type="url"],
.hero-form-card .gform_wrapper select,
.hero-form-card .gform_wrapper textarea {
  background: rgba(255,255,255,0.07) !important;
  border: 1px solid rgba(255,255,255,0.7) !important;
  border-radius: 8px !important;
  padding: 10px 14px !important;
  font-size: 14px !important;
  font-family: 'Inter', sans-serif !important;
  color: #fff !important;
  outline: none !important;
  width: 100% !important;
  box-shadow: none !important;
  transition: border-color 0.2s, background 0.2s !important;
  -webkit-appearance: none !important;
  appearance: none !important;
  box-sizing: border-box !important;
}

.hero-form-card .gform_wrapper input::placeholder,
.hero-form-card .gform_wrapper textarea::placeholder {
  color: rgba(255,255,255,0.28) !important;
}

.hero-form-card .gform_wrapper input:focus,
.hero-form-card .gform_wrapper select:focus,
.hero-form-card .gform_wrapper textarea:focus {
  border-color: rgba(0,243,255,0.55) !important;
  background: rgba(255,255,255,0.10) !important;
}

/* Select arrow */
.hero-form-card .gform_wrapper select {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='rgba(255,255,255,0.4)' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E") !important;
  background-repeat: no-repeat !important;
  background-position: right 12px center !important;
  padding-right: 36px !important;
  cursor: pointer !important;
}
.hero-form-card .gform_wrapper select option {
  background: #001a5e !important;
  color: #fff !important;
}

/* Checkbox & radio */
.hero-form-card .gform_wrapper .gfield_checkbox li label,
.hero-form-card .gform_wrapper .gfield_radio li label {
  font-size: 13px !important;
  color: rgba(255,255,255,0.75) !important;
  text-transform: none !important;
  letter-spacing: 0 !important;
}

/* Validation errors */
.hero-form-card .gform_wrapper .gfield_error input,
.hero-form-card .gform_wrapper .gfield_error select,
.hero-form-card .gform_wrapper .gfield_error textarea {
  border-color: rgba(227,76,76,0.6) !important;
}
.hero-form-card .gform_wrapper .validation_message,
.hero-form-card .gform_wrapper .gfield_description.validation_message {
  font-size: 11px !important;
  color: #ff8080 !important;
  margin-top: 4px !important;
  font-family: 'Inter', sans-serif !important;
}
.hero-form-card .gform_wrapper .validation_error {
  background: rgba(227,76,76,0.1) !important;
  border: 1px solid rgba(227,76,76,0.25) !important;
  border-radius: 8px !important;
  color: #ff9090 !important;
  font-size: 13px !important;
  padding: 10px 14px !important;
  margin-bottom: 16px !important;
  font-family: 'Inter', sans-serif !important;
}

/* Required asterisk */
.hero-form-card .gform_wrapper .gfield_required {
  color: rgba(0,243,255,0.7) !important;
}

/* Submit button */
.hero-form-card .gform_wrapper .gform_footer, .hero-form-card .gform_wrapper .gform_page_footer {
    padding: 0 !important;
    margin: 20px 0 0 !important;
    border: none !important;
    background: transparent !important;
    text-align: center;
}
.hero-form-card .gform_wrapper input[type="submit"],
.hero-form-card .gform_wrapper button[type="submit"]  {
    background-color: transparent !important;
    font-family: "Inter", sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;
    line-height: 1em !important;
    color: #fff !important;
    border-style: solid !important;
    border-width: 2px !important;
    border-color: #fff !important;
    border-radius: 50px !important;
    padding: 13px 30px !important;
    cursor: pointer;
    text-decoration: none;
    transition: background-color 0.2s, color 0.2s;
    display: inline-block;
}
.hero-form-card .gform_wrapper input[type="submit"]:hover,
.hero-form-card .gform_wrapper button[type="submit"]:hover  {
    background-color: #fff !important;
    color: #0035af !important;
}

/* Confirmation message */
.hero-form-card .gform_confirmation_wrapper,
.hero-form-card .gform_confirmation_message {
  font-family: 'Inter', sans-serif !important;
  font-size: 15px !important;
  color: #fff !important;
  text-align: center !important;
  padding: 24px 0 !important;
  line-height: 1.6 !important;
}

/* Privacy note below form */
.hf-privacy {
  font-size: 11px;
  color: rgba(255,255,255,0.3);
  text-align: center;
  margin-top: 12px;
  line-height: 1.5;
}
.hf-privacy a { color: rgba(0,243,255,0.6); text-decoration: none; }

/* ========== SECTION SHARED ========== */
.section-label { font-size:12px; font-weight:700; color:var(--blue-light); text-transform:uppercase; letter-spacing:3px; margin-bottom:20px; }
.section-label-amber { font-size:12px; font-weight:700; color:#0035af; text-transform:uppercase; letter-spacing:3px; margin-bottom:20px; }
.section-label-teal { font-size:12px; font-weight:700; color:#00f3ff; text-transform:uppercase; letter-spacing:3px; margin-bottom:20px; }

/* ========== TENSION ========== */
.tension { padding:100px 48px; background:var(--bg-light); }
.tension-inner { max-width:1320px; margin:0 auto; }
.tension-header { max-width:720px; margin-bottom:56px; }
.tension h2 { font-weight:800; font-size:clamp(34px,4vw,50px); line-height:1.15; letter-spacing:-1px; color:var(--text-dark); }
.tension-grid { display:grid; grid-template-columns:repeat(3,1fr); gap:24px; }
.tension-card { background:#fff; border:1px solid #00F3FF; border-radius:12px; padding:32px 28px; position:relative; transition:transform 0.25s, box-shadow 0.25s; }
.tension-card:hover { transform:translateY(-4px); box-shadow:0 12px 32px rgba(21,193,159,0.12); }
.tension-icon { width:44px; height:44px; border-radius:10px; background:linear-gradient(135deg, rgb(10,61,178), #00F3FF); display:flex; align-items:center; justify-content:center; margin-bottom:20px; font-size:20px; }
.tension-card h3 { font-size:16px; font-weight:700; margin-bottom:10px; color:#0035af; }
.tension-card p { font-size:14px; line-height:1.7; color:var(--text-mid); }

/* ========== PROVOCATION ========== */
.provocation { background:var(--navy); padding:80px 48px; }
.provocation-inner-wrap { max-width:1320px; margin:0 auto; }
.provocation-inner { background:linear-gradient(135deg, rgba(0,53,175,0.12), rgba(21,193,159,0.06)); border:1px solid rgba(21,193,159,0.2); border-radius:16px; padding:72px 64px; position:relative; overflow:hidden; }
.provocation h2 { font-weight:800; font-size:clamp(30px,3.8vw,50px); line-height:1.12; letter-spacing:-1px; color:#fff; max-width:800px; }
.provocation h2 em { font-style:italic; color:var(--teal); }
.provocation p { font-size:17px; line-height:1.7; color:rgba(255,255,255,0.65); max-width:640px; margin-top:24px; }
.provocation p strong { color:#fff; font-weight:600; }

/* ========== VIDEOS ========== */
.videos { padding:100px 48px; background:var(--bg-white); }
.videos-inner { max-width:1320px; margin:0 auto; }
.videos-header { max-width:720px; margin-bottom:52px; }
.videos h2 { font-weight:800; font-size:clamp(34px,4vw,50px); line-height:1.15; letter-spacing:-1px; color:var(--text-dark); }
.videos h2 em { font-style:italic; color:var(--blue-mid); }
.videos-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:28px; }
.video-card { background:#fff; border:1px solid #00F3FF; border-radius:16px; overflow:hidden; transition:border-color 0.3s, transform 0.3s, box-shadow 0.3s; }
.video-card:hover { transform:translateY(-4px); box-shadow:0 8px 32px rgba(21,193,159,0.15); }
.video-embed { position:relative; width:100%; padding-top:56.25%; background:#000; }
.video-embed iframe { position:absolute; top:0; left:0; width:100%; height:100%; border:0; }
.video-meta { padding:28px 32px; }
.video-company-row { display:flex; align-items:center; gap:12px; margin-bottom:14px; }
.video-company-badge { font-size:11px; font-weight:700; color:var(--blue-mid); background:var(--blue-dim); padding:4px 10px; border-radius:4px; text-transform:uppercase; letter-spacing:1px; }
.video-industry, .video-duration { font-size:11px; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; }
.video-card h3 { font-weight:800; font-size:22px; line-height:1.25; letter-spacing:-0.5px; margin-bottom:10px; color:var(--text-dark); }
.video-card h3 em { font-style:italic; color:var(--blue-mid); }
.video-speaker { font-size:13px; color:var(--text-mid); margin-bottom:18px; }
.video-speaker strong { color:var(--text-dark); font-weight:600; }
.video-stats { display:flex; gap:24px; padding-top:16px; border-top:1px solid var(--border); }
.video-stat { display:flex; flex-direction:column; }
.video-stat-val { font-size:17px; font-weight:800; color:#0035af; }
.video-stat-label { font-size:11px; color:var(--text-muted); margin-top:2px; }

/* ========== PATCHWORK ========== */
.patchwork { padding:100px 48px; background:var(--bg-light); }
.patchwork-inner { max-width:1320px; margin:0 auto; }
.patchwork-layout { display:grid; grid-template-columns:1fr 1fr; gap:64px; align-items:start; }
.patchwork-left h2 { font-weight:800; font-size:clamp(32px,4vw,48px); line-height:1.1; letter-spacing:-1px; margin-bottom:24px; color:var(--text-dark); }
.patchwork-left h2 em { font-style:italic; color:var(--blue-mid); }
.patchwork-left p { font-size:16px; line-height:1.7; color:var(--text-mid); margin-bottom:14px; }
.patchwork-left p strong { color:var(--text-dark); font-weight:600; }
.patchwork-right { display:flex; flex-direction:column; gap:16px; }
.pw-compare { border-radius:12px; padding:28px; border:1px solid var(--border); }
.pw-compare.bad { background:var(--red-dim); border-color:rgba(227,76,76,0.15); }
.pw-compare.good { background:var(--teal-dim); border-color:rgba(21,193,159,0.25); }
.pw-compare-label { font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:2px; margin-bottom:14px; }
.pw-compare.bad .pw-compare-label { color:var(--red); }
.pw-compare.good .pw-compare-label { color:#0035af; }
.pw-list { list-style:none; display:flex; flex-direction:column; gap:10px; }
.pw-list li { font-size:14px; line-height:1.55; color:var(--text-mid); padding-left:22px; position:relative; }
.pw-compare.bad .pw-list li::before { content:'✕'; position:absolute; left:0; color:var(--red); font-weight:700; font-size:12px; }
.pw-compare.good .pw-list li::before { content:'→'; position:absolute; left:0; color:#0035af; font-weight:700; }

/* ========== I2O ========== */
.i2o {
    padding: 100px 48px;
    background-color: var(--navy);
    background-image: url(https://media.zycus.com/wp-content/uploads/2026/03/30125631/i20them-hq-scaled.webp);
    background-size: cover;
    background-position: left top;
    background-repeat: no-repeat;
    position: relative;
}

.i2o::before {
    content: '';
    position: absolute;
    inset: 0;
    background: rgb(0 26 94 / 78%);
    pointer-events: none;
    z-index: 0;
}

.i2o-inner {
  position: relative;
  z-index: 1;
}
.i2o-header { text-align:center; max-width:680px; margin:0 auto 60px; }
.i2o h2 { font-weight:800; font-size:clamp(34px,4vw,50px); line-height:1.1; letter-spacing:-1px; color:#fff; }
.i2o h2 em { font-style:italic; color:var(--teal); }
.i2o-sub { font-size:16px; line-height:1.65; color:rgba(255,255,255,0.6); margin-top:18px; }
.i2o-flow { display:flex; align-items:stretch; position:relative; }
.i2o-flow::before { content:''; position:absolute; top:50%; left:60px; right:60px; height:2px; background:linear-gradient(90deg, #00F3FF, #00F3FF); z-index:0; }
.i2o-step {
    flex: 1;
    background: rgb(0 26 94);
    border: 1px solid rgb(104 137 212);
    border-radius: 12px;
    padding: 28px 20px;
    text-align: center;
    position: relative;
    z-index: 14;
    margin: 0 8px;
    transition: border-color 0.3s, background 0.3s;
}
.i2o-step:hover { background:rgb(8 51 150); }
.i2o-step-num { font-size:10px; font-weight:700; color:var(--teal); text-transform:uppercase; letter-spacing:2px; margin-bottom:10px; }
.i2o-step h4 { font-size:15px; font-weight:700; margin-bottom:8px; color:#fff; }
.i2o-step p { font-size:12px; line-height:1.55; color:rgba(255,255,255,0.55); }

/* ========== CTA ========== */
.cta-section { padding:100px 48px; background:var(--bg-light); text-align:center; }
.cta-inner-wrap { max-width:1320px; margin:0 auto; }
.cta-inner {
  background: #001a5e;
  border-radius: 20px;
  padding: 80px 64px;
  position: relative;
  overflow: hidden;
}

/* Circuit grid pattern */
.cta-inner::before {
  content: '';
  position: absolute;
  inset: 0;
  background-image:
    linear-gradient(rgba(0,243,255,0.06) 1px, transparent 1px),
    linear-gradient(90deg, rgba(0,243,255,0.06) 1px, transparent 1px);
  background-size: 48px 48px;
  border-radius: 20px;
  pointer-events: none;
  z-index: 0;
}

/* Ambient glow blobs */
.cta-inner::after {
  content: '';
  position: absolute;
  top: -80px;
  right: -80px;
  width: 420px;
  height: 420px;
  background: radial-gradient(circle, rgba(0,243,255,0.12) 0%, rgba(0,53,175,0.08) 40%, transparent 70%);
  border-radius: 50%;
  pointer-events: none;
  z-index: 0;
}

/* Ensure content stays above pattern */
.cta-inner > * { position: relative; z-index: 1; }
.cta-section h2 { position: relative; z-index: 1; }
.cta-section p  { position: relative; z-index: 1; }
.cta-buttons    { position: relative; z-index: 1; }
.cta-section h2 { font-weight:800; font-size:clamp(34px,4.5vw,54px); line-height:1.08; letter-spacing:-1.5px; max-width:fit-content; margin:0 auto; position:relative; color:#fff; }
.cta-section h2 em { font-style:italic; color:#00F3FF; }
.cta-section p { font-size:17px; color:rgba(255,255,255,0.8); margin-top:22px; max-width:500px; margin-left:auto; margin-right:auto; line-height:1.65; position:relative; }
.cta-buttons { display:flex; gap:16px; justify-content:center; margin-top:40px; position:relative; }
.btn-primary { background-color:transparent!important; font-family:"Inter",sans-serif!important; font-size:15px!important; font-weight:500!important; line-height:1em!important; color:#0035af!important; border-style:solid!important; border-width:2px!important; border-color:#0035af!important; border-radius:50px!important; padding:17px 25px!important; cursor:pointer; text-decoration:none; transition:background-color 0.2s,color 0.2s; display:inline-block; }
.btn-primary:hover { background-color:#0035af!important; color:#fff!important; }
.btn-secondary { background-color:transparent!important; font-family:"Inter",sans-serif!important; font-size:15px!important; font-weight:500!important; line-height:1em!important; color:#fff!important; border-style:solid!important; border-width:2px!important; border-color:#fff!important; border-radius:50px!important; padding:17px 25px!important; cursor:pointer; text-decoration:none; transition:background-color 0.2s,color 0.2s; display:inline-block; }
.btn-secondary:hover { background-color:#fff!important; color:#0035af!important; }

/* ========== FOOTER ========== */
.footer { padding:36px 48px; border-top:1px solid var(--border); display:flex; justify-content:space-between; align-items:center; max-width:1320px; margin:0 auto; }
.footer-text { font-size:13px; color:var(--text-muted); }
.footer-badges { display:flex; gap:20px; align-items:center; }
.footer-badge { font-size:10px; color:var(--blue-mid); text-transform:uppercase; letter-spacing:1.5px; padding:5px 12px; border:1px solid var(--border-blue); border-radius:4px; }
footer.footer-wrap { background:var(--bg-white); }
.cta-buttons1 {
    display: flex;
    gap: 16px;
    justify-content: flex-start;
    margin-top: 23px;
    position: relative;
}
/* ========== ANIMATIONS ========== */
@keyframes fadeUp { from { opacity:0; transform:translateY(22px); } to { opacity:1; transform:translateY(0); } }

/* ========== RESPONSIVE ========== */
@media (max-width:1100px) {
  .hero-right { flex: 0 0 360px; width: 360px; }
  .hero { gap: 40px; }
}

@media (max-width:900px) {
  .nav { padding:14px 20px; }
  /* Hero stacks vertically on tablet/mobile */
  .hero { flex-direction:column; padding:120px 24px 80px; gap:40px; align-items:flex-start;min-height:30vh; }
  .hero-right { flex:none; width:100%; max-width:80%; }
  .hero-sub{max-width:100%;}
  /* Sections */
  .tension, .videos, .patchwork, .i2o, .cta-section, .provocation { padding-left:20px; padding-right:20px; }
  .tension-grid { grid-template-columns:repeat(2,1fr); }
  .videos-grid { grid-template-columns:1fr; }
  .patchwork-layout { grid-template-columns:1fr; gap:36px; }
  .i2o-flow { flex-direction:column; gap:14px; }
  .i2o-flow::before { display:none; }
  .i2o-step { margin:0; }
  .cta-inner { padding:52px 28px; }
  .cta-buttons { flex-direction:column; align-items:center; }
  .footer { flex-direction:column; gap:18px; text-align:center; }
  .provocation-inner { padding:44px 28px; }
  .hero-stats-row { gap:24px; }
}

@media (max-width:600px) {
  .tension-grid { grid-template-columns:1fr; }
  /* GF name field stacks on small screens */
  .hero-form-card .gform_wrapper .ginput_complex.ginput_container_name {
    grid-template-columns: 1fr !important;
  }
}

@media (max-width:520px) {
  .hero h1 { font-size:36px; }
  .hero-stats-row { flex-direction:column; gap:20px; }
  .hero-stat-num { font-size:28px; }
  .hero-form-card { padding:24px 20px; }
}
</style>
</head>
<!-- NAV -->
<nav class="nav">
  <a href="https://www.zycus.com" class="nav-logo">
    <img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus" height="32" style="display:block;">
  </a>
  <a href="#talktous" class="nav-cta">Talk to Us</a>
</nav>

<!-- HERO -->
<div class="hero-wrap" id="talktous">
  <section class="hero" >

    <!-- LEFT — original hero content, unchanged -->
    <div class="hero-left">
      <div class="hero-eyebrow">For fast-growing companies ready to take the leap</div>
      <h1>Your business scaled.<br>Did your procurement <em>keep up?</em></h1>
      <p class="hero-sub">
        Revenue grew. Markets expanded. Teams multiplied. But behind the scenes — <strong>no POs, no contracts, invoices coded by hand, and a procurement team buried in AP work.</strong> It's time to close the gap.
      </p>
      <div class="hero-stats">
        <div class="hero-stats-label">What Merlin Agentic Procurement delivers</div>
        <div class="hero-stats-row">
          <div>
            <div class="hero-stat-num">9 mo</div>
            <div class="hero-stat-label">Greenfield S2P go-live<br>vs. typical 18+ months</div>
          </div>
          <div>
            <div class="hero-stat-num">60–70%</div>
            <div class="hero-stat-label">Invoice processing<br>automation target</div>
          </div>
          <div>
            <div class="hero-stat-num">&lt;2 yr</div>
            <div class="hero-stat-label">Full payback<br>on investment</div>
          </div>
        </div>
      </div>
    </div>
    <!-- END LEFT -->

    <!-- RIGHT — Gravity Form 396 in glass card -->
    <div class="hero-right" >
      <div class="hero-form-card">
        <p class="hero-form-card-title">Schedule your demo</p>
        <p class="hero-form-card-sub">Get a personalised demo tailored to your procurement challenges.</p>
        <?php echo do_shortcode('[gravityform id="396" title="true"]'); ?>
        <p class="hf-privacy">No spam. By submitting you agree to our <a href="https://www.zycus.com/privacy-policy">Privacy Policy</a>.</p>
      </div>
    </div>
    <!-- END RIGHT -->

    <div class="hero-scroll">See the proof below</div>
  </section>
</div>

<!-- TENSION -->
<section class="tension">
  <div class="tension-inner">
    <div class="tension-header">
      <div class="section-label-amber">The gap no one planned for</div>
      <h2>Fast growth is exhilarating.<br>Until the back office breaks.</h2>
    </div>
    <div class="tension-grid">
      <div class="tension-card">
        <div class="tension-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="12" y2="17"/></svg>
        </div>
        <h3>Invoices without POs</h3>
        <p>Thousands of invoices a year, every one coded manually. Some with 30+ approval steps. Your AP team is doing procurement's job — because procurement never had the tools.</p>
      </div>
      <div class="tension-card">
        <div class="tension-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <h3>Every region, a different reality</h3>
        <p>Country managers, GMs, business units — everyone has their own way. There is no process. There are just habits. And habits don't scale.</p>
      </div>
      <div class="tension-card">
        <div class="tension-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="8" y1="2" x2="8" y2="22"/><line x1="8" y1="4" x2="22" y2="4"/><line x1="8" y1="4" x2="3" y2="4"/>
            <line x1="8" y1="2" x2="22" y2="6"/><line x1="8" y1="2" x2="3" y2="6"/>
            <line x1="18" y1="4" x2="18" y2="10"/><path d="M16 10 Q18 13 20 10"/><line x1="4" y1="22" x2="12" y2="22"/>
          </svg>
        </div>
        <h3>Vendor sprawl, zero visibility</h3>
        <p>Thousands of suppliers. Hundreds onboarded monthly. Zero offboarded. Someone in AP just creates the record and starts paying — no one knows who half of them are.</p>
      </div>
      <div class="tension-card">
        <div class="tension-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19.5 12c0-.23-.01-.45-.03-.68l2.02-1.61a.5.5 0 0 0 .12-.64l-1.97-3.42a.5.5 0 0 0-.61-.22l-2.39.96a6.27 6.27 0 0 0-1.17-.68l-.36-2.54a.49.49 0 0 0-.49-.42h-3.94a.49.49 0 0 0-.49.42l-.36 2.54a6.27 6.27 0 0 0-1.17.68l-2.39-.96a.5.5 0 0 0-.61.22L2.49 9.27a.49.49 0 0 0 .12.64l2.02 1.61A6.1 6.1 0 0 0 4.6 12c0 .23.01.45.03.68l-2.02 1.61a.49.49 0 0 0-.12.64l1.97 3.42a.5.5 0 0 0 .61.22l2.39-.96c.37.26.76.49 1.17.68l.36 2.54c.07.41.43.72.49.42h3.94c.07 0 .42-.31.49-.42l.36-2.54a6.27 6.27 0 0 0 1.17-.68l2.39.96a.5.5 0 0 0 .61-.22l1.97-3.42a.49.49 0 0 0-.12-.64l-2.02-1.61c.02-.23.03-.45.03-.68z"/><circle cx="12" cy="12" r="2.5"/></svg>
        </div>
        <h3>Patchwork tech — if any</h3>
        <p>Half-deployed modules. Tools that worked at $200M but buckle at $1B. Legal bought their own AI. Finance runs a different system. Nothing talks to anything.</p>
      </div>
      <div class="tension-card">
        <div class="tension-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"/></svg>
        </div>
        <h3>Policy? Just a suggestion</h3>
        <p>In fast-growth companies, if there's a policy, it's just a policy. People don't follow it. The company scaled to where it is without one — so why start now?</p>
      </div>
      <div class="tension-card">
        <div class="tension-icon">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 22h14"/><path d="M5 2h14"/><path d="M17 22v-4.17a2 2 0 0 0-.586-1.414L12 12l-4.414 4.416A2 2 0 0 0 7 17.83V22"/><path d="M7 2v4.17a2 2 0 0 0 .586 1.414L12 12l4.414-4.416A2 2 0 0 0 17 6.17V2"/></svg>
        </div>
        <h3>Procurement as a bottleneck</h3>
        <p>Instead of driving negotiations, strategy, and risk management — your team is chasing invoices, onboarding vendors by hand, and fighting to get contracts signed after the fact.</p>
      </div>
    </div>
  </div>
</section>

<!-- PROVOCATION -->
<section class="provocation">
  <div class="provocation-inner-wrap">
    <div class="provocation-inner">
      <h2>Your company runs on <em>AI-first</em> thinking. Why is procurement still stuck in the <em>legacy</em> era?</h2>
      <p>You wouldn't run your product on decade-old infrastructure. You wouldn't ask engineers to compile code by hand. <strong>So why is your procurement team still manually coding invoices and chasing approvals on Slack?</strong></p>
      <div class="cta-buttons1">
        <a href="#talktous" class="btn-secondary">Talk to Us</a>
        
      </div>
    </div>
  </div>
</section>

<!-- VIDEOS -->
<section class="videos">
  <div class="videos-inner">
    <div class="videos-header">
      <div class="section-label">Real transformations — from companies like yours</div>
      <h2>Two CPOs. Rapid growth.<br>The <em>same</em> breaking point.</h2>
    </div>
    <div class="videos-grid">
      <div class="video-card">
        <div class="video-embed">
          <iframe src="https://videos.dyntube.com/iframes/ct9mNENsE2rMzl4PCO36g" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture"></iframe>
        </div>
        <div class="video-meta">
          <div class="video-company-row">
            <span class="video-company-badge">Bolt</span>
            <span class="video-industry">Mobility · Global</span>
            <span class="video-duration">~5 min</span>
          </div>
          <h3>From <em>zero process</em> to I2O<br>in 9 months.</h3>
          <p class="video-speaker"><strong>John Mahjoubi</strong> · Chief Procurement Officer, Bolt</p>
          <div class="video-stats">
            <div class="video-stat"><span class="video-stat-val">200M+</span><span class="video-stat-label">Customers</span></div>
            <div class="video-stat"><span class="video-stat-val">50+</span><span class="video-stat-label">Countries</span></div>
            <div class="video-stat"><span class="video-stat-val">9 mo</span><span class="video-stat-label">Go-live</span></div>
          </div>
        </div>
      </div>
      <div class="video-card">
        <div class="video-embed">
          <iframe src="https://videos.dyntube.com/iframes/VqSLrAT0WP902BECNqA" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture"></iframe>
        </div>
        <div class="video-meta">
          <div class="video-company-row">
            <span class="video-company-badge">Tiger Brands</span>
            <span class="video-industry">FMCG · Global</span>
            <span class="video-duration">~3 min</span>
          </div>
          <h3>Full S2P transformation<br>at a <em>$2B FMCG leader.</em></h3>
          <p class="video-speaker"><strong>Stedrick Saayman</strong> · Group Procurement Director, Tiger Brands</p>
          <div class="video-stats">
            <div class="video-stat"><span class="video-stat-val">$2B</span><span class="video-stat-label">Revenue</span></div>
            <div class="video-stat"><span class="video-stat-val">14,000</span><span class="video-stat-label">Suppliers</span></div>
            <div class="video-stat"><span class="video-stat-val">&lt;2 yr</span><span class="video-stat-label">ROI payback</span></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PATCHWORK VS DECISIVE -->
<section class="patchwork">
  <div class="patchwork-inner">
    <div class="patchwork-layout">
      <div class="patchwork-left">
        <div style="color:#0035af;text-transform:uppercase;">The decisive move</div>
        <h2>Half measures got you here. Only a <em>full reset</em> gets you out.</h2>
        <p>These companies evaluated best-of-breed. They looked at bolting an intake onto one vendor, CLM onto another, sourcing onto a third. <strong>Every time, the complexity killed it.</strong></p>
        <p>Multiple implementations. Multiple process maps. Multiple vendors who don't talk to each other. And a procurement team caught in the middle, doing integration work instead of strategic work.</p>
        <p><strong>The companies that win make one decision:</strong> One platform. Intake to Outcomes. Powered by Agentic AI. Everything under one roof — interconnected, intelligent, and fast.</p>
      </div>
      <div class="patchwork-right">
        <div class="pw-compare bad">
          <div class="pw-compare-label">The patchwork approach</div>
          <ul class="pw-list">
            <li>Intake vendor + CLM vendor + sourcing tool + P2P system</li>
            <li>4 implementations, 4 process maps, 4 vendor relationships</li>
            <li>Data trapped in silos — no end-to-end visibility</li>
            <li>18–24+ month timeline just to get the basics live</li>
            <li>"Intake" without a back-end is just a pretty form</li>
          </ul>
        </div>
        <div class="pw-compare good">
          <div class="pw-compare-label">The I2O approach</div>
          <ul class="pw-list">
            <li>One platform: Intake → Source → Contract → Procure → Pay</li>
            <li>Intake designed with the back-end in mind from day one</li>
            <li>Agentic AI across the entire lifecycle — not just one module</li>
            <li>9–12 months from zero to live, even at global scale</li>
            <li>Your team does strategy. The agents do the rest.</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- I2O FLOW -->
<section class="i2o">
  <div class="i2o-inner">
    <div class="i2o-header">
      <div class="section-label-teal">Intake to Outcomes, powered by Merlin Agentic AI</div>
      <h2>The full picture.<br><em>Not just a piece of it.</em></h2>
      <p class="i2o-sub">One platform. One data model. AI agents that work across every stage — not trapped in a single module.</p>
    </div>
    <div class="i2o-flow">
      <div class="i2o-step"><div class="i2o-step-num">01 — Intake</div><h4>Guided Buying</h4><p>AI-driven intake that takes users by the hand. They never see the back-end complexity.</p></div>
      <div class="i2o-step"><div class="i2o-step-num">02 — Source</div><h4>Strategic Sourcing</h4><p>E-auctions, negotiations, supplier evaluation — driven by agents, decided by humans.</p></div>
      <div class="i2o-step"><div class="i2o-step-num">03 — Contract</div><h4>Contract Lifecycle</h4><p>Authoring, redlining, compliance — one system, not a side tool someone bought on their own.</p></div>
      <div class="i2o-step"><div class="i2o-step-num">04 — Procure</div><h4>Procure to Pay</h4><p>POs, approvals, 3-way match. Automation that turns 30-step approvals into zero-touch flows.</p></div>
      <div class="i2o-step"><div class="i2o-step-num">05 — Outcomes</div><h4>Continuous Intelligence</h4><p>Spend visibility, risk monitoring, fraud detection — agents watching 24/7 so your team doesn't have to.</p></div>
    </div>
    <div class="cta-buttons">
        <a href="#talktous" class="btn-secondary">Talk to Us</a>
        
      </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-section" id="cta">
  <div class="cta-inner-wrap">
    <div class="cta-inner">
      <!-- Decorative SVG pattern -->
      <svg style="position:absolute;inset:0;width:100%;height:100%;pointer-events:none;z-index:0;" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
        <ellipse cx="-40" cy="110%" rx="280" ry="180" fill="rgba(0,243,255,0.07)"/>
        <ellipse cx="105%" cy="-10%" rx="300" ry="220" fill="rgba(0,100,255,0.10)"/>
        <line x1="0" y1="60%" x2="100%" y2="60%" stroke="rgba(0,243,255,0.06)" stroke-width="1"/>
        <path d="M 80% 120% Q 100% 60% 120% 20%" fill="none" stroke="rgba(0,243,255,0.10)" stroke-width="1.5" stroke-dasharray="6 4"/>
        <circle cx="8%" cy="25%" r="3" fill="rgba(0,243,255,0.25)"/>
        <circle cx="92%" cy="75%" r="3" fill="rgba(0,243,255,0.20)"/>
        <circle cx="50%" cy="88%" r="2" fill="rgba(0,243,255,0.18)"/>
        <circle cx="75%" cy="18%" r="2" fill="rgba(0,243,255,0.18)"/>
        <path d="M 24 24 L 24 52 M 24 24 L 52 24" fill="none" stroke="rgba(0,243,255,0.22)" stroke-width="1.5" stroke-linecap="round"/>
        <path d="M calc(100% - 24px) calc(100% - 24px) L calc(100% - 24px) calc(100% - 52px) M calc(100% - 24px) calc(100% - 24px) L calc(100% - 52px) calc(100% - 24px)" fill="none" stroke="rgba(0,243,255,0.22)" stroke-width="1.5" stroke-linecap="round"/>
      </svg>
      <h2>Your business didn't wait.<br>Your procurement <em>shouldn't either.</em></h2>
      <p>See how fast-growing companies went from zero process to full I2O — in months, not years.</p>
      <div class="cta-buttons">
        <a href="https://www.zycus.com/merlin-experience-center" class="btn-secondary">See Zycus in Action</a>
        <a href="https://www.zycus.com/knowledge-hub/research-report/forrester-zycus-procurement-ai-strategy" class="btn-secondary">Download the Playbook</a>
      </div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer-wrap">
  <div class="footer">
    <div class="footer-text">© 2026 Zycus. Intake to Outcomes, powered by Merlin Agentic AI.</div>
    <div class="footer-badges">
        <span class="footer-badge"><a href="https://www.zycus.com/privacy-policy">Privacy Policy</a></span>
      <span class="footer-badge"><a href="https://www.zycus.com/campaigns/zycus-recognized-as-a-leader-in-the-2026-gartner-magic-quadrant-for-source-to-pay-suites">Gartner MQ Leader</a></span>
      <span class="footer-badge"><a href="https://www.zycus.com/campaigns/zycus-recognized-as-a-leader-by-forrester-supplier-value-management-platforms">Forrester Leader</a></span>
      <span class="footer-badge"><a href="https://www.zycus.com/campaigns/zycus-named-a-leader-in-the-idc-marketscape-worldwide-ai-enabled-source-to-pay-2025-vendor-assessment-applications">IDC MarketScape</a></span>
    </div>
  </div>
</footer>

<script>
  const nav = document.querySelector('.nav');
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 20);
  });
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