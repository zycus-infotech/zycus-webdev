<?php
/*
Template Name: Bogota LP
Description: Custom page template for Bogota LP
*/
// get_header();
?>

<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>Procurement AI World Tour – Bogotá | Zycus × EY</title>
<meta name="description" content="An exclusive, invite-only executive briefing for senior procurement leaders in Bogotá — in partnership with EY."/>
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
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet"/>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html{scroll-behavior:smooth}
:root{
  --navy:#05103a;
  --navy2:#071040;
  --blue:#0546d9;
  --blue2:#0338b8;
  --blue-lt:#e8effd;
  --blue-md:#d0dffb;
  --teal:#00F3FF;
  --teal2:#00a89a;
  --white:#fff;
  --offwhite:#f4f7fe;
  --light-border:#dce7fa;
  --text:#0d1b3e;
  --muted:#5a6a8a;
  --card-bg:rgba(255,255,255,0.055);
  --card-border:rgba(255,255,255,0.1);
  --card-border2:rgba(255,255,255,0.07);
  --font:'Inter',sans-serif;
}
body{font-family:var(--font);background:var(--white);color:var(--text);line-height:1.6;-webkit-font-smoothing:antialiased}
a{color:inherit;text-decoration:none;cursor:pointer}
img{display:block;max-width:100%}

/* Hero form card — placeholder */
.hero-form-card .gform_wrapper input::placeholder,
.hero-form-card .gform_wrapper textarea::placeholder {
  color: rgba(255, 255, 255, 0.45) !important;
}

/* Modal — placeholder */
.modal-box .gform_wrapper input::placeholder,
.modal-box .gform_wrapper textarea::placeholder {
  color: rgba(255, 255, 255, 0.45) !important;
}
/* ── LANG TOGGLE ─────────────────────────── */
.lang-toggle{display:flex;gap:0;border:1px solid rgba(255,255,255,.18);border-radius:6px;overflow:hidden;flex-shrink:0}
.lang-btn{background:none;border:none;font-family:var(--font);font-size:12px;font-weight:600;color:rgba(255,255,255,.55);padding:7px 13px;cursor:pointer;transition:background .2s,color .2s;letter-spacing:.03em;white-space:nowrap}
.lang-btn.active{background:rgba(255,255,255,.15);color:#fff}
.lang-btn:hover:not(.active){color:rgba(255,255,255,.85)}

/* ── NAV ─────────────────────────────── */
.nav{position:sticky;top:0;z-index:999;background:rgba(255,255,255,.97);backdrop-filter:blur(16px);border-bottom:1px solid var(--light-border);box-shadow:0 1px 12px rgba(5,70,217,.07);padding:0 32px}
.nav-in{max-width:1280px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;height:66px;gap:24px}
.nav-logo img{height:auto;width:142px;}
.nav-links{display:flex;gap:32px;list-style:none}
.nav-links a{font-size:13px;font-weight:500;color:#5a6a8a;transition:color .2s;letter-spacing:.01em;cursor:pointer}
.nav-links a:hover,.nav-links a.active{color:var(--blue)}

/* ── NAV BUTTON — Dark style (transparent + blue border on white bg) ── */
.nav-btn{background:transparent;color:#0035af;font-size:15px;font-weight:500;line-height:1em;padding:17px 25px;border-radius:50px;border:2px solid #0036B0;cursor:pointer;font-family:var(--font);transition:background .2s,color .2s,border-color .2s;letter-spacing:.01em}
.nav-btn:hover{background:#0035af;color:#fff;border-color:#0035af;transform:translateY(-1px)}

/* ── MODAL ───────────────────────────── */
.modal-ov{display:none;position:fixed;inset:0;background:rgba(3,8,28,.75);z-index:2000;align-items:center;justify-content:center;padding:20px}
.modal-ov.open{display:flex}
.modal-box{background:#0d1a4a;border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:30px;max-width:460px;width:100%;position:relative;overflow-y:auto}
.modal-x{position:absolute;top:16px;right:16px;background:none;border:none;color:rgba(255,255,255,.6);cursor:pointer;font-size:20px;line-height:1}
.modal-badge{display:inline-block;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--teal);background:rgba(0,199,177,.1);border:1px solid rgba(0,199,177,.25);border-radius:4px;padding:3px 10px;margin-bottom:12px}
.modal-box h3{font-size:20px;font-weight:700;margin-bottom:4px;color:#fff}
.modal-city{color:rgba(255,255,255,.75);font-size:13px;margin-bottom:22px}

/* GF overrides — modal (dark bg) */
.modal-box .gform_wrapper input[type="text"],
.modal-box .gform_wrapper input[type="email"],
.modal-box .gform_wrapper select{
  width:100%;background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.18);border-radius:8px;
  padding:10px 14px;color:#fff;font-family:var(--font);font-size:14px;outline:none;transition:border-color .2s
}
.modal-box .gform_wrapper input[type="text"]:focus,
.modal-box .gform_wrapper input[type="email"]:focus{border-color:var(--blue)}
.modal-box .gform_wrapper label{display:block;font-size:10px;font-weight:600;margin-bottom:5px;color:rgba(255,255,255,.8);text-transform:uppercase;letter-spacing:.05em}
.modal-box .gform_wrapper .gfield{margin-bottom:14px}

/* GF submit — modal — Light button (transparent + white border on dark bg) */
.modal-box .gform_wrapper .gform_footer input[type="submit"],
.modal-box .gform_wrapper .gform_page_footer input[type="submit"]{
  width:100%!important;background:transparent!important;color:#fff!important;
  font-family:var(--font)!important;font-size:15px!important;font-weight:500!important;
  line-height:1em!important;border:2px solid #fff!important;border-radius:50px!important;
  padding:17px 25px!important;cursor:pointer!important;margin-top:6px!important;
  transition:background .2s,color .2s!important;
}
.modal-box .gform_wrapper .gform_footer input[type="submit"]:hover,
.modal-box .gform_wrapper .gform_page_footer input[type="submit"]:hover{
  background:#fff!important;color:#0035af!important;
}
.modal-box .gform_wrapper .gform_description,
.modal-box .gform_wrapper .gfield_description{font-size:11px;color:rgba(255,255,255,.6)}
.modal-box .gform_confirmation_message{font-size:15px;color:var(--teal);font-weight:600;text-align:center;padding:20px 0}

/* GF overrides — hero card (dark bg) */
.hero-form-card .gform_wrapper input[type="text"],
.hero-form-card .gform_wrapper input[type="email"],
.hero-form-card .gform_wrapper select{
  width:100%;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.1);border-radius:8px;
  padding:10px 14px;color:#fff;font-family:var(--font);font-size:14px;outline:none;transition:border-color .2s
}
.hero-form-card .gform_wrapper input[type="text"]:focus,
.hero-form-card .gform_wrapper input[type="email"]:focus{border-color:var(--teal)}
.hero-form-card .gform_wrapper label{display:block;font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:rgb(255 255 255 / 77%);margin-bottom:5px}
.hero-form-card .gform_wrapper .gfield{margin-bottom:13px}

/* GF submit — hero card — Light button (transparent + white border on dark bg) */
.hero-form-card .gform_wrapper .gform_footer input[type="submit"],
.hero-form-card .gform_wrapper .gform_page_footer input[type="submit"]{
  width:100%!important;background:transparent!important;color:#fff!important;
  font-family:var(--font)!important;font-size:15px!important;font-weight:500!important;
  line-height:1em!important;border:2px solid #fff!important;border-radius:50px!important;
  padding:17px 25px!important;cursor:pointer!important;margin-top:6px!important;
  transition:background .2s,color .2s!important;
}
.hero-form-card .gform_wrapper .gform_footer input[type="submit"]:hover,
.hero-form-card .gform_wrapper .gform_page_footer input[type="submit"]:hover{
  background:#fff!important;color:#0035af!important;transform:translateY(-1px);
}
.hero-form-card .gform_confirmation_message{font-size:15px;color:var(--teal);font-weight:600;text-align:center;padding:20px 0}
.hero-form-card .gform_wrapper .gfield_description{font-size:11px;color:rgba(255,255,255,.45)}

/* ── HERO ────────────────────────────── */
.hero{background:linear-gradient(134deg, #001a5e 27%, #0435a5 100% 100%, #00f3ff 100%);padding:80px 32px 0;min-height:100vh;display:flex;align-items:stretch}
.hero-in{max-width:1280px;margin:0 auto;display:grid;grid-template-columns:1fr 420px;gap:60px;align-items:center;width:100%;padding-bottom:80px}

/* Hero left */
.htag{display:inline-flex;align-items:center;gap:8px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--teal);margin-bottom:20px}
.htag::before{content:'';display:inline-block;width:20px;height:2px;background:var(--teal);border-radius:2px}
.tour-row{display:flex;align-items:center;gap:8px;margin-bottom:28px;flex-wrap:wrap}
.tour-lbl{font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.12em;color:rgba(255,255,255,.55)}
.cpills{display:flex;gap:7px;flex-wrap:wrap}
.cpill{font-size:11px;font-weight:600;padding:3px 12px;border-radius:20px;border:1px solid rgba(255,255,255,.2);color:rgba(255,255,255,.6)}
.cpill.on{border-color:var(--teal);color:var(--teal);background:rgba(0,199,177,.08)}
.h1{font-size:clamp(32px,4.5vw,56px);font-weight:800;line-height:1.08;letter-spacing:-.02em;margin-bottom:20px;color:#fff}
.h1 span{color:var(--teal)}
.hsub{font-size:16px;color:rgba(255,255,255,.75);max-width:560px;line-height:1.7;margin-bottom:28px;font-weight:400}
.joint{display:inline-flex;align-items:center;gap:12px;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:10px 18px;margin-bottom:28px}
.joint-lbl{font-size:12px;color:rgba(255,255,255,.6);font-weight:500}
.joint-pts{display:flex;align-items:flex-end;gap:12px}
.pname{font-size:14px;font-weight:700;color:#fff}
.jx{color:rgba(255,255,255,.45)}
.hctas{display:flex;gap:12px;flex-wrap:wrap;margin-bottom:40px;align-items:center}

/* ── HERO CTA BUTTONS — Light style (transparent + white border on dark hero) ── */
.btn-primary{background:transparent;color:#fff;font-size:15px;font-weight:500;line-height:1em;padding:17px 25px;border-radius:50px;border:2px solid #fff;cursor:pointer;font-family:var(--font);transition:background .2s,color .2s}
.btn-primary:hover{background:#fff;color:#0035af;transform:translateY(-1px)}

.btn-cal{display:flex;align-items:center;gap:6px;font-size:15px;font-weight:500;line-height:1em;color:#fff;background:transparent;border:2px solid #fff;border-radius:50px;padding:17px 25px;cursor:pointer;font-family:var(--font);transition:background .2s,color .2s}
.btn-cal:hover{background:#fff;color:#0035af}

.invnote{font-size:12px;color:rgba(255,255,255,.5)}

/* event details strip */
.det-strip{display:flex;gap:0;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:12px;overflow:hidden}
.ditem{display:flex;align-items:flex-start;gap:10px;padding:16px 20px;border-right:1px solid rgba(255,255,255,.07);flex:1}
.ditem:last-child{border-right:none}
.dtxt{font-size:13px;line-height:1.4;color:rgba(255,255,255,.65)}
.dtxt strong{display:block;font-weight:600;color:#fff;font-size:13px;margin-bottom:2px}
.dtxt a{color:var(--teal);font-size:12px}

/* Hero right — register card */
.hero-form-card{background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:16px;padding:32px;position:relative;overflow:hidden}
.hero-form-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:linear-gradient(90deg,var(--teal),var(--blue))}
.hfc-badge{display:inline-block;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--teal);background:rgba(0,199,177,.1);border:1px solid rgba(0,199,177,.25);border-radius:4px;padding:3px 10px;margin-bottom:14px}
.hfc-title{font-size:18px;font-weight:700;margin-bottom:4px;color:#fff}
.hfc-sub{font-size:13px;color:rgba(255,255,255,.6);margin-bottom:22px}

/* ── DETAILS BAR ──────────────────────── */
.details-bar{background:rgba(255,255,255,.04);border-top:1px solid rgba(255,255,255,.07);border-bottom:1px solid rgba(255,255,255,.07);padding:20px 32px}
.details-bar-in{max-width:1280px;margin:0 auto;display:flex;flex-wrap:wrap;gap:32px;align-items:center}
.dbar-item{display:flex;align-items:center;gap:10px;font-size:14px;color:var(--muted)}
.dbar-item strong{color:#fff;font-weight:600}
.dbar-sep{width:1px;height:20px;background:rgba(255,255,255,.1)}

/* ── SPEAKERS ─────────────────────────── */
.spk-sec{padding:72px 32px;background:var(--white);border-top:1px solid var(--light-border)}
.spk-sec-in{max-width:1280px;margin:0 auto}
.sec-tag{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--blue);margin-bottom:12px;display:flex;align-items:center;gap:8px}
.sec-tag::before{content:'';display:block;width:20px;height:2px;background:var(--blue);border-radius:2px}
.sec-title{font-size:clamp(22px,3vw,34px);font-weight:800;letter-spacing:-.02em;margin-bottom:8px;color:var(--text)}
.sec-desc{font-size:15px;color:var(--muted);max-width:600px;line-height:1.65;margin-bottom:40px}
.spk-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:20px}
.spk-card{background:var(--white);border:1.5px solid var(--light-border);border-radius:14px;padding:28px 22px;text-align:center;transition:border-color .2s,transform .2s;box-shadow:0 2px 12px rgba(5,70,217,.06)}
.spk-card:hover{border-color:var(--blue);transform:translateY(-3px);box-shadow:0 8px 28px rgba(5,70,217,.12)}
.spk-card.keynote{border-color:var(--blue);background:var(--blue-lt)}
.spk-card.keynote::before{content:'';display:block;width:calc(100% + 44px);height:3px;background:linear-gradient(90deg,var(--blue),var(--teal));border-radius:2px 2px 0 0;margin-bottom:10px;margin-top:-10px;margin-left:-22px;margin-right:-22px}
.spk-avatar{width:80px;height:80px;border-radius:50%;margin:0 auto 14px;object-fit:cover;border:2px solid var(--blue)}
.spk-avatar-ph{width:80px;height:80px;border-radius:50%;margin:0 auto 14px;background:linear-gradient(135deg,var(--navy),var(--blue));display:flex;align-items:center;justify-content:center;font-size:22px;font-weight:800;color:#fff;border:2px solid var(--blue)}
.spk-role-tag{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:var(--blue);margin-bottom:10px}
.spk-name{font-size:16px;font-weight:700;margin-bottom:4px;color:var(--text)}
.spk-title{font-size:12px;color:var(--muted);line-height:1.4}

/* ── OVERVIEW CARDS ───────────────────── */
.overview-sec{padding:72px 32px;background:var(--offwhite);border-top:1px solid var(--light-border);border-bottom:1px solid var(--light-border)}
.overview-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1px;background:var(--light-border);border:1px solid var(--light-border);border-radius:16px;overflow:hidden;margin-top:40px}
.ov-card{background:var(--white);padding:36px 30px;transition:background .2s,box-shadow .2s}
.ov-card:hover{background:#f0f4ff;box-shadow:inset 0 0 0 1px var(--blue)}
.ov-label{font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.12em;color:var(--blue);margin-bottom:12px}
.ov-card h4{font-size:18px;font-weight:700;margin-bottom:10px;letter-spacing:-.01em;color:var(--text)}
.ov-card p{font-size:14px;color:var(--muted);line-height:1.65}

/* ── AGENDA ───────────────────────────── */
.ag-sec{padding:72px 32px;background:var(--white);border-top:1px solid var(--light-border)}
.ag-meta{display:flex;flex-wrap:wrap;gap:10px;margin-bottom:36px}
.ag-mpill{font-size:13px;color:var(--muted);background:var(--offwhite);border:1px solid var(--light-border);border-radius:20px;padding:6px 16px}
.ag-tl{border:1.5px solid var(--light-border);border-radius:14px;overflow:hidden}
.ag-item{display:grid;grid-template-columns:150px 1fr;border-bottom:1px solid var(--light-border)}
.ag-item:last-child{border-bottom:none}
.ag-tc{background:var(--blue-lt,#e8effd);padding:22px 18px;border-right:1px solid var(--light-border);display:flex;align-items:flex-start}
.ag-time{font-size:11px;font-weight:700;color:var(--blue);line-height:1.5;padding-top:3px}
.ag-bd{padding:22px 28px}
.ag-bd h4{font-size:15px;font-weight:700;margin-bottom:5px;letter-spacing:-.01em;color:var(--text)}
.ag-bd p{font-size:13px;color:var(--muted);line-height:1.55}
.ag-pres{font-size:12px;color:var(--blue);margin-top:6px;font-weight:600}
.ucases{display:flex;flex-wrap:wrap;gap:7px;margin-top:10px}
.uc{background:var(--blue-lt);border:1px solid rgba(5,70,217,.25);border-radius:20px;padding:4px 12px;font-size:12px;font-weight:600;color:var(--blue)}

/* ── EXPECT GRID ──────────────────────── */
.ex-sec{padding:72px 32px;background:var(--offwhite);border-top:1px solid var(--light-border)}
.ex-grid{display:flex;flex-wrap:wrap;gap:20px;margin-top:40px;justify-content:center}
.ex-card{width:calc(25% - 16px);min-width:280px;flex-shrink:0}
.ex-card{background:var(--white);border:1.5px solid var(--light-border);border-radius:14px;overflow:hidden;transition:border-color .2s,transform .2s,box-shadow .2s;box-shadow:0 2px 8px rgba(5,70,217,.05)}
.ex-card:hover{border-color:var(--blue);transform:translateY(-3px);box-shadow:0 8px 28px rgba(5,70,217,.12)}
.ex-img{width:100%;height:170px;object-fit:cover;display:block}
.ex-bd{padding:18px 20px 22px}
.ex-bd h4{font-size:13px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;margin-bottom:7px;color:var(--text)}
.ex-bd p{font-size:13px;color:var(--muted);line-height:1.6}
.gform_wrapper .gform_validation_container,
.gform_wrapper li.gform_validation_container,
.gform_wrapper .gfield.gform_validation_container{display:none!important;position:absolute!important;left:-9999px!important}
.gform_title{display:none!important}

/* ── CTA BUTTON — Light style (transparent + white border on dark bg) ── */
.cta-sec{background:var(--navy2);border-top:1px solid rgba(255,255,255,.06);padding:80px 32px;text-align:center;position:relative;overflow:hidden}
.cta-sec::before{content:'';position:absolute;top:-150px;left:50%;transform:translateX(-50%);width:600px;height:600px;background:radial-gradient(circle,rgba(36,89,229,.12) 0%,transparent 70%)}
.cta-in{max-width:640px;margin:0 auto;position:relative;z-index:1}
.cta-ey{font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:.14em;color:rgba(255,255,255,.8);margin-bottom:14px}
.cta-ttl{font-size:clamp(28px,4vw,44px);font-weight:800;letter-spacing:-.025em;margin-bottom:14px;color:#fff}
.cta-ttl span{color:var(--teal)}
.cta-desc{font-size:15px;color:rgba(255,255,255,.88);max-width:100%;margin:0 auto 36px;line-height:1.65}
.cta-btns{display:flex;flex-wrap:wrap;gap:12px;justify-content:center;margin-bottom:20px}

/* btn-teal — Light button on dark CTA section */
.btn-teal{background:transparent;color:#fff;font-family:var(--font);font-size:15px;font-weight:500;line-height:1em;border:2px solid #fff;border-radius:50px;padding:17px 25px;cursor:pointer;transition:background .2s,color .2s}
.btn-teal:hover{background:#fff;color:#0035af;transform:translateY(-1px)}

.cta-note{font-size:13px;color:rgba(255,255,255,.75)}

/* ── LOCATIONS ────────────────────────── */
.loc-sec{padding:60px 32px;background:var(--white);border-top:1px solid var(--light-border)}
.loc-in{max-width:1280px;margin:0 auto}
.loc-ttl{font-size:20px;font-weight:700;text-align:center;margin-bottom:28px;letter-spacing:-.01em;color:var(--text)}
.loc-grid{display:flex;flex-wrap:wrap;gap:14px;justify-content:center}
.lcard{background:var(--white);border:1.5px solid var(--light-border);border-radius:12px;padding:20px 22px;min-width:170px;display:flex;flex-direction:column;gap:5px;transition:border-color .2s,box-shadow .2s;cursor:pointer}
.lcard:hover{border-color:var(--blue);box-shadow:0 4px 16px rgba(5,70,217,.1)}
.lcard.on{border-color:var(--blue);background:var(--blue-lt)}
.lflag{font-size:24px;margin-bottom:3px}
.lcity{font-size:16px;font-weight:700;color:var(--text)}
.lcountry{font-size:11px;color:var(--muted)}
.lvenue{font-size:12px;color:var(--muted)}
.ldate{font-size:11px;color:var(--blue);font-weight:600;margin-top:2px}

/* ── FOOTER ───────────────────────────── */
.ft{background:var(--navy);border-top:1px solid rgba(255,255,255,.08);padding:24px 32px}
.ft-in{max-width:1280px;margin:0 auto;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px}
.ft-logo img{height:22px;filter:none}
.ft-links{display:flex;gap:20px}
.ft-links a{font-size:12px;color:rgba(255,255,255,.75);transition:color .2s;cursor:pointer}
.ft-links a:hover{color:#fff}
.ft-copy{font-size:12px;color:rgba(255,255,255,.65)}
.gform_validation_errors{color:#f85845;font-size:9px;font-weight:300;line-height:18px}

@media(max-width:1024px){
  .hero-in{grid-template-columns:1fr}
  .hero-form-card{max-width:600px}
  .ex-card{width:calc(50% - 12px)}
}

@media(max-width:900px){
  .hero{padding:60px 20px 0}
  .hero-in{grid-template-columns:1fr;gap:40px;padding-bottom:60px}
  .hero-form-card{max-width:100%}
  .nav-links{display:none}
  .nav-logo img{height:auto;width:115px}
  .nav-btn{font-size:13px;padding:12px 18px}
  .det-strip{flex-direction:column}
  .ditem{border-right:none;border-bottom:1px solid rgba(255,255,255,.07)}
  .ditem:last-child{border-bottom:none}
  .ag-item{grid-template-columns:1fr}
  .ag-tc{border-right:none;border-bottom:1px solid var(--light-border)}
  .spk-grid{grid-template-columns:repeat(2,1fr)}
  .overview-grid{grid-template-columns:1fr}
  .ex-card{width:100%;min-width:unset}
  .loc-grid{flex-direction:column;align-items:stretch}
  .lcard{min-width:unset}
  .ft-in{flex-direction:column;text-align:center}
  .ft-links{justify-content:center}
  .hctas{flex-direction:column;align-items:flex-start}
  .joint{flex-wrap:wrap}
}

@media(max-width:480px){
  .hero{padding:40px 16px 0}
  .nav{padding:0 16px}
  .spk-sec,.overview-sec,.ag-sec,.ex-sec,.cta-sec,.loc-sec{padding:48px 16px}
  .spk-grid{grid-template-columns:1fr}
  .ag-item{grid-template-columns:1fr}
  .cta-ttl{font-size:26px}
  .h1{font-size:28px}
  .modal-box{padding:24px 16px}
  .hero-form-card{padding:24px 16px}
  .cpills{gap:5px}
  .cpill{font-size:10px;padding:2px 10px}
  .tour-row{flex-direction:column;align-items:flex-start}
  .nav-logo img{height:auto;width:115px}
  .nav-btn{font-size:13px;padding:12px 18px}
  .btn-primary,.btn-cal,.btn-teal{font-size:14px;padding:14px 20px}
}

/* Lang-specific form visibility */
[data-lang-form]{display:none}
[data-lang-form].active{display:block}

/* LANG TOGGLE */
.lang-toggle{display:flex;align-items:center;gap:0;border:1px solid rgba(5,70,217,.3);border-radius:6px;overflow:hidden;flex-shrink:0}
.lang-btn{font-size:12px;font-weight:600;padding:7px 14px;cursor:pointer;border:none;font-family:var(--font);transition:background .2s,color .2s;letter-spacing:.03em}
.lang-btn.active{background:var(--blue);color:#fff}
.lang-btn:not(.active){background:#fff;color:var(--muted)}
.lang-btn:not(.active):hover{background:var(--offwhite);color:var(--blue)}
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav" id="overview">
  <div class="nav-in">
    <a href="https://www.zycus.com" class="nav-logo">
      <img src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo-190x38.webp" alt="Zycus"/>
    </a>
    <ul class="nav-links">
      <li><a href="#overview" data-t="nav_overview">Overview</a></li>
      <li><a href="#agenda-section" data-t="nav_agenda">Agenda</a></li>
      <li><a href="#speakers-section" data-t="nav_speakers">Speakers</a></li>
      <li><a href="#locations-section" data-t="nav_locations">Locations</a></li>
    </ul>
    <div class="lang-toggle">
     <button class="lang-btn" id="btn-es" onclick="setLang('es')">Spanish</button>
<button class="lang-btn active" id="btn-en" onclick="setLang('en')">English</button>
     
    </div>
    <button class="nav-btn open-modal" data-t="reg_btn">Register Now</button>
  </div>
</nav>
 
<!-- MODAL -->
<div class="modal-ov" id="regModal">
  <div class="modal-box">
    <button class="modal-x close-modal">×</button>
    <span class="modal-badge">Invite-Only · Limited Seats</span>
    <h3 data-en="Reserve Your Seat" data-es="Reserva tu Lugar">Reserve Your Seat</h3>
    <p class="modal-city" data-en="Bogotá · Tuesday, June 23rd, 2026 · EY Connecta 80" data-es="Bogotá · Mardi, 23 juin 2026 · EY Connecta 80">Bogotá · Tuesday, June 23rd, 2026 · EY Connecta 80</p>
    <div data-lang-form="en"><?php echo do_shortcode('[gravityforms id="409"]'); ?></div>
   <div data-lang-form="es" class="active"><?php echo do_shortcode('[gravityforms id="410"]'); ?></div>
  </div>
</div>

<!-- HERO -->
<section class="hero">
  <div class="hero-in">

    <!-- LEFT -->
    <div>
      <div class="htag" data-t="tour_label">Procurement AI World Tour 2026</div>
      <div class="tour-row">
        <span class="tour-lbl" data-t="stops_lbl">Stops:</span>
        <div class="cpills">
          <span class="cpill">Mexico City</span>
          <span class="cpill">Chicago</span>
          <span class="cpill">Boston</span>
          <span class="cpill on">Bogotá</span>
        </div>
      </div>
      <h1 class="h1" data-t="hero_title">The Agentic AI Shift:<br/><span data-t="hero_title_span">Redefining Procurement in Bogotá</span></h1>
      <p class="hsub" data-t="hero_sub">After electrifying stops across Europe and North America, the Procurement AI World Tour arrives in Bogotá — a curated, invite-only morning for CPOs and senior procurement leaders ready to act on Agentic AI.</p>

      <div class="joint">
        <span class="joint-lbl" data-t="joint_lbl">A joint initiative by</span>
        <div class="joint-pts">
          <img src="https://media.zycus.com/wp-content/uploads/2026/04/08130437/download.png" alt="EY" style="height:28px;width:auto;display:block"/>
          <span class="jx" style="color:rgba(255,255,255,.35);font-size:18px;font-weight:300;line-height:20px;">&amp;</span>
          <img src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo-190x38.webp" alt="Zycus" style="height:18px;width:auto;display:block;filter:brightness(0) invert(1);margin-bottom:2px"/>
        </div>
      </div>

      <div class="hctas">
        <button class="btn-primary open-modal" data-en="Claim Your Seat" data-es="Reserva tu Lugar">Claim Your Seat</button>
        <!--<a href="#" class="btn-cal" data-t="cal_btn">📅 Add to Calendar</a>-->
        <span class="invnote" data-t="invite_note">Invite-only · Executive briefing</span>
      </div>

      <div class="det-strip">
        <div class="ditem">
          <div class="dtxt"><strong data-t="det_date">Tuesday, June 23rd, 2026</strong>9:00 AM – 12:00 PM COT</div>
        </div>
        <div class="ditem">
          <div class="dtxt"><strong data-t="det_venue">EY, Connecta 80</strong>Carrera 72 No. 81B – 13, Floor 15–16, Bogotá</div>
        </div>
        <div class="ditem">
          <div class="dtxt"><strong data-t="det_loc">Location</strong><a href="https://maps.google.com/?q=EY+Connecta+80+Carrera+72+81B-13+Bogota+Colombia" target="_blank">View on Google Maps →</a></div>
        </div>
      </div>
    </div>

    <!-- RIGHT — register card with GF 409 -->
    <div class="hero-form-card">
      <span class="hfc-badge" data-t="form_badge">Invite-Only · Limited to 30 Seats</span>
      <h3 class="hfc-title" data-t="form_title">Reserve Your Seat</h3>
      <p class="hfc-sub" data-t="form_sub">Bogotá · Tuesday, June 23rd, 2026</p>
      <div data-lang-form="en" class="active"><?php echo do_shortcode('[gravityforms id="409"]'); ?></div>
      <div data-lang-form="es"><?php echo do_shortcode('[gravityforms id="410"]'); ?></div>
    </div>

  </div>
</section>

<!-- SPEAKERS -->
<section class="spk-sec" id="speakers-section">
  <div class="spk-sec-in">
    <div class="sec-tag" data-t="spk_tag">Speakers</div>
    <h2 class="sec-title" data-t="spk_title" data-en="Who's in the Room" data-es="¿Quién Estarán en la Sala?">Who's in the Room</h2>
    <p class="sec-desc" style="max-width:100%" data-t="spk_desc">Senior procurement leaders, AI practitioners and EY thought leaders — one roof, one morning of insight.</p>
    <div class="spk-grid">
      <div class="spk-card keynote">
        <div class="spk-role-tag" data-t="spk1_role">Thought Leader Keynote</div>
        <img src="https://media.zycus.com/wp-content/uploads/2026/04/09060505/carolina-pic.jpeg" alt="carolina" class="spk-avatar"/>
        <div class="spk-name">EY Speaker</div>
        <div class="spk-title">EY Colombia<br/>AI-Ready Procurement Insights</div>
      </div>
      <div class="spk-card">
        <div class="spk-role-tag" data-t="spk2_role">Expert Keynote</div>
        <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053513/Alex.jpg" alt="Alexa Bradley" class="spk-avatar"/>
        <div class="spk-name">Alexa Bradley</div>
        <div class="spk-title">VP Sales · Zycus<br/>From Efficiency to Intelligence</div>
      </div>
      <div class="spk-card">
        <div class="spk-role-tag" data-t="spk3_role">Also Presenting</div>
        <img src="https://media.zycus.com/wp-content/uploads/2026/04/09053738/Mario.jpg" alt="Mario J Castro" class="spk-avatar"/>
        <div class="spk-name">Mario J Castro</div>
        <div class="spk-title">Sales Director · Zycus<br/>Merlin Platform Demo</div>
      </div>
    </div>
  </div>
</section>

<!-- OVERVIEW -->
<section class="overview-sec">
  <div style="max-width:1280px;margin:0 auto;padding:0">
    <div class="sec-tag" data-t="ov_tag">Bogotá · June 23rd, 2026</div>
    <h2 class="sec-title" data-t="ov_title" data-en="An Exclusive Briefing. Not a Conference." data-es="Una sesión ejecutiva exclusiva. No una conferencia.">An Exclusive Briefing. Not a Conference.</h2>
    <p class="sec-desc" style="max-width:100%" data-t="ov_desc">A curated, closed-room morning for senior procurement leaders. Not a webinar. Not a conference.</p>
    <div class="overview-grid">
      <div class="ov-card">
        <div class="ov-label">Thought Leadership</div>
        <h4>EY Thought Leader Keynote</h4>
        <p>Live insights from EY's experts on how leading organizations are building AI-ready procurement functions — from EY Colombia leaders.</p>
      </div>
      <div class="ov-card">
        <div class="ov-label">Invite-Only</div>
        <h4>Closed-Door Executive Session</h4>
        <p>A curated session for CPOs, VPs and senior procurement leaders who run procurement at scale and are ready to act on AI.</p>
      </div>
      <div class="ov-card">
        <div class="ov-label">Actionable</div>
        <h4>Walk Away With a Roadmap</h4>
        <p>Leave with clarity on where your organization stands on the Agentic AI maturity curve and a concrete path forward — from S2P to I2O.</p>
      </div>
    </div>
  </div>
</section>

<!-- AGENDA -->
<section class="ag-sec" id="agenda-section">
  <div style="max-width:1280px;margin:0 auto">
    <div class="sec-tag" data-t="ag_tag">Agenda</div>
    <h2 class="sec-title" data-t="ag_title" data-en="What to Expect" data-es="Qué Puedes Esperar">What to Expect</h2>
    <p class="sec-desc" style="max-width:100%" data-t="ag_desc">A focused 3-hour morning — thought leadership, live demo, and peer networking with Bogotá's top procurement leaders.</p>
    <div class="ag-meta">
      <span class="ag-mpill">EY Connecta 80, Floor 15–16 · Bogotá</span>
      <span class="ag-mpill">Tuesday, June 23rd, 2026</span>
      <span class="ag-mpill">9:00 AM – 12:00 PM COT</span>
    </div>
    <div class="ag-tl">
      <div class="ag-item">
        <div class="ag-tc"><span class="ag-time">9:00 – 9:30 AM</span></div>
        <div class="ag-bd"><h4>Connection &amp; Networking over Coffee</h4><p>Opening greetings and overview of the event's theme. Light refreshments and coffee to start the morning.</p></div>
      </div>
      <div class="ag-item">
        <div class="ag-tc"><span class="ag-time">9:30 – 9:50 AM</span></div>
        <div class="ag-bd"><h4>Thought Leader Keynote — EY</h4><p>How leading organizations are building AI-ready procurement functions — perspectives from EY Colombia on procurement transformation across Latin America.</p><p class="ag-pres">EY Colombia</p></div>
      </div>
      <div class="ag-item">
        <div class="ag-tc"><span class="ag-time">9:50 – 10:10 AM</span></div>
        <div class="ag-bd"><h4>Expert Keynote — Zycus</h4><p>From Efficiency to Intelligence: Rethinking Procurement Value in the Age of AI.</p><p class="ag-pres">Alexa Bradley · VP Sales, Zycus</p></div>
      </div>
      <div class="ag-item">
        <div class="ag-tc"><span class="ag-time">10:10 – 10:50 AM</span></div>
        <div class="ag-bd"><h4>Deep Dive: Merlin Agentic Platform in Action</h4><p>An extended, in-depth look at Zycus' Merlin Agentic Platform — covering autonomous intake orchestration, AI-driven negotiation, and real-time spend intelligence. Live scenarios, no slides — real AI tackling real procurement challenges.</p><p class="ag-pres">Zycus Solution Team</p></div>
      </div>
      <div class="ag-item">
        <div class="ag-tc"><span class="ag-time">10:50 – 11:10 AM</span></div>
        <div class="ag-bd"><h4>Closing &amp; Q&amp;A</h4><p>The formal session concludes with a closing summary and open Q&amp;A with EY and Zycus experts.</p></div>
      </div>
      <div class="ag-item">
        <div class="ag-tc"><span class="ag-time">11:10 AM – 12:00 PM</span></div>
        <div class="ag-bd"><h4>Executive Networking &amp; Delicious Pasabocas</h4><p>Conversations with EY and Zycus experts, industry peers and AI thought leaders over delicious pasabocas.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- WHAT TO EXPECT -->
<section class="ex-sec">
  <div style="max-width:1280px;margin:0 auto">
    <div class="sec-tag" data-t="ex_tag">What You'll Gain</div>
    <h2 class="sec-title" data-t="ex_title" data-en="What You'll Gain at the Procurement AI World Tour" data-es="Qué Obtendrás en el Procurement AI World Tour">What You'll Gain at the Procurement AI World Tour</h2>
    <p class="sec-desc" style="max-width:100%">An invite-only, in-person experience for senior procurement leaders driving real impact in 2026 and beyond.</p>
    <div class="ex-grid">
      <div class="ex-card">
        <img src="https://www.zycus.com/wp-content/uploads/2025/07/image.png" alt="Global Challenges, Local Solutions" class="ex-img"/>
        <div class="ex-bd"><h4>Global Challenges, Local Solutions</h4><p>Each session is hyper-relevant to the region — contextual solutions that work for procurement leaders across Latin America.</p></div>
      </div>
      <div class="ex-card">
        <img src="https://www.zycus.com/wp-content/uploads/2025/05/cross-industry-leadership.webp" alt="Cross-Industry Leadership" class="ex-img"/>
        <div class="ex-bd"><h4>Cross-Industry Leadership Panels</h4><p>Hear from leaders across manufacturing, BFSI, healthcare, retail and tech harnessing Agentic AI to create strategic advantage.</p></div>
      </div>
      <div class="ex-card">
        <img src="https://www.zycus.com/wp-content/uploads/2025/07/image.jpg" alt="Future-Ready Frameworks" class="ex-img"/>
        <div class="ex-bd"><h4>Future-Ready Procurement Frameworks</h4><p>Intake orchestration, supplier engagement, IT category management and tail spend control — powered by AI, built for scale.</p></div>
      </div>
      <div class="ex-card">
        <img src="https://www.zycus.com/wp-content/uploads/2025/05/agentic-ai-in-procurment.webp" alt="Agentic AI" class="ex-img"/>
        <div class="ex-bd"><h4>Agentic AI in Procurement</h4><p>See how multi-agent systems are reshaping sourcing, negotiation and procurement operations in real time.</p></div>
      </div>
      <div class="ex-card">
        <img src="https://www.zycus.com/wp-content/uploads/2025/05/tech-you-can-touch.webp" alt="Tech You Can Touch" class="ex-img"/>
        <div class="ex-bd"><h4>Tech You Can Touch</h4><p>Live demos of Zycus' Merlin Intake, Autonomous Negotiation Agents, and Agentic AI use cases. Real AI, no slides.</p></div>
      </div>
      <div class="ex-card">
        <img src="https://www.zycus.com/wp-content/uploads/2025/07/image-1.jpg" alt="Unfiltered Dialogue" class="ex-img"/>
        <div class="ex-bd"><h4>Unfiltered Dialogue with Global Peers</h4><p>Closed-door roundtables where CPOs debate the future of work, AI ethics, talent and sustainability in procurement.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-sec">
  <div class="cta-in">
    <div class="cta-ey" data-t="cta_ey">Tuesday, June 23rd, 2026 · Bogotá</div>
    <h2 class="cta-ttl" data-t="cta_title" data-en="Reserve Your <span>Seat</span>" data-es="Reserva tu <span>Lugar</span>">Reserve Your <span>Seat</span></h2>
    <p class="cta-desc" data-t="cta_desc">Invite-only · Senior procurement leaders · Limited seats</p>
    <div class="cta-btns">
      <button class="btn-teal open-modal" data-t="cta_btn">Register Your Interest</button>
    </div>
    <p class="cta-note">EY Connecta 80 · Carrera 72 No. 81B – 13, Floor 15–16 · Bogotá, Colombia</p>
  </div>
</section>

<!-- LOCATIONS -->
<section class="loc-sec" id="locations-section">
  <div class="loc-in">
    <h3 class="loc-ttl" data-t="loc_title" data-en="Tour Locations" data-es="Ciudades del Tour">Tour Locations</h3>
    <div class="loc-grid">
      <div class="lcard"><div class="lflag">🇲🇽</div><div class="lcity">Mexico City</div><div class="lcountry">Mexico</div><div class="lvenue">EY, Antara Polanco</div><div class="ldate">Wednesday, 4th March 2026</div></div>
      <div class="lcard"><div class="lflag">🇺🇸</div><div class="lcity">Atlanta</div><div class="lcountry">USA</div><div class="lvenue">The Ritz-Carlton, Atlanta</div><div class="ldate">Thursday, 12th March 2026</div></div>
      <div class="lcard"><div class="lflag">🇺🇸</div><div class="lcity">Chicago</div><div class="lcountry">USA</div><div class="lvenue">The Metropolitan, Willis Tower</div><div class="ldate">Wednesday, 8th April 2026</div></div>
      <div class="lcard"><div class="lflag">🇺🇸</div><div class="lcity">Boston</div><div class="lcountry">USA</div><div class="lvenue">Downtown, Boston</div><div class="ldate">Thursday, 23rd April 2026</div></div>
      <div class="lcard on"><div class="lflag">🇨🇴</div><div class="lcity">Bogotá</div><div class="lcountry">Colombia</div><div class="lvenue">EY Connecta 80, Floor 15–16</div><div class="ldate">Tuesday, 23rd June 2026</div></div>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="ft">
  <div class="ft-in">
    <a href="https://www.zycus.com" class="ft-logo"><img src="https://media.zycus.com/wp-content/uploads/2025/11/27075326/ZYCUS-logo-white.png" alt="Zycus"/></a>
    <div class="ft-links"><a href="https://www.zycus.com">zycus.com</a><a href="https://www.zycus.com/privacy-policy">Privacy Policy</a></div>
    <span class="ft-copy">© 2026 Zycus Inc. All rights reserved.</span>
  </div>
</footer>

<script>
(function(){
  var m=document.getElementById('regModal');
  document.querySelectorAll('.open-modal').forEach(function(b){b.addEventListener('click',function(){m.classList.add('open');document.body.style.overflow='hidden'})});
  document.querySelectorAll('.close-modal').forEach(function(b){b.addEventListener('click',close)});
  m.addEventListener('click',function(e){if(e.target===m)close()});
  document.addEventListener('keydown',function(e){if(e.key==='Escape')close()});
  function close(){m.classList.remove('open');document.body.style.overflow=''}
  var nl=document.querySelectorAll('.nav-links a');
  window.addEventListener('scroll',function(){
    var s=window.scrollY+80;
    document.querySelectorAll('[id]').forEach(function(sec){
      if(sec.offsetTop<=s&&sec.offsetTop+sec.offsetHeight>s){
        nl.forEach(function(l){l.style.color='';if(l.getAttribute('href')==='#'+sec.id)l.style.color='var(--blue)'});
      }
    });
  });
})();
</script>

<script>
var T = {
  en: {
    tour_label: "Procurement AI World Tour 2026",
    stops_lbl: "Stops:",
    hero_title: 'The Agentic AI Shift:<br/><span data-t="hero_title_span">Redefining Procurement in Bogotá</span>',
    hero_sub: "After electrifying stops across Europe and North America, the Procurement AI World Tour arrives in Bogotá — a curated, invite-only morning for CPOs and senior procurement leaders ready to act on Agentic AI.",
    joint_lbl: "A joint initiative by",
    claim_btn: "Claim Your Seat",
    cal_btn: "📅 Add to Calendar",
    invite_note: "Invite-only · Executive briefing",
    det_date: "Tuesday, June 23, 2026",
    det_venue: "EY, Connecta 80",
    det_loc: "Location",
    form_badge: "Invite-Only · Limited to 30 Seats",
    form_title: "Reserve Your Seat",
    form_sub: "Bogotá · Tuesday, June 23, 2026",
    form_btn: "Reserve My Seat →",
    reg_btn: "Register Now",
    spk_tag: "Speakers",
    spk_title: "Who's in the Room",
    spk_desc: "Senior procurement leaders, AI practitioners and EY thought leaders — one roof, one morning of insight.",
    spk1_role: "Thought Leader Keynote",
    spk2_role: "Expert Keynote",
    spk3_role: "Also Presenting",
    ov_tag: "Bogotá · June 23, 2026",
    ov_title: "An Exclusive Briefing. Not a Conference.",
    ov_desc: "A curated, closed-room morning for senior procurement leaders. Not a webinar. Not a conference.",
    ag_tag: "Agenda",
    ag_title: "What to Expect",
    ag_desc: "A focused 3-hour morning — thought leadership, live demo, and peer networking with Bogotá's top procurement leaders.",
    cta_ey: "Tuesday, June 23, 2026 · Bogotá",
    cta_title: 'Reserve Your <span>Seat</span>',
    cta_desc: "Invite-only · Senior procurement leaders · Limited seats",
    cta_btn: "Register Your Interest →",
    ex_tag: "What You'll Gain",
    ex_title: "What You'll Gain at the Procurement AI World Tour",
    loc_title: "Tour Locations",
    nav_overview: "Overview",
    nav_agenda: "Agenda",
    nav_speakers: "Speakers",
    nav_locations: "Locations"
  },
  es: {
    tour_label: "Tour Mundial de IA en Compras 2026",
    stops_lbl: "Ciudades:",
    hero_title: 'La evolución hacia la IA agéntica: <br/><span>Transformando la gestión de compras en Bogotá</span>',
    hero_sub: "Tras paradas electrizantes en Europa y América del Norte, el Tour Mundial de IA en Compras llega a Bogotá — una mañana exclusiva y solo por invitación para CPOs y líderes senior de compras listos para actuar con IA Agéntica.",
    joint_lbl: "Una iniciativa conjunta de",
    claim_btn: "Reservar Mi Lugar",
    cal_btn: "📅 Agregar al Calendario",
    invite_note: "Solo por invitación · Sesión ejecutiva",
    det_date: "Mardi, 23 juin 2026",
    det_venue: "EY, Connecta 80",
    det_loc: "Ubicación",
    form_badge: "Evento exclusivo para invitados · Máximo 30 asistentes",
    form_title: "Reserva Tu Lugar",
    form_sub: "Bogotá · Mardi, 23 juin 2026",
    form_btn: "Reservar Mi Lugar →",
    reg_btn: "Registrarse",
    spk_tag: "Conferencistas",
    spk_title: "Quién Estarán en la Sala",
    spk_desc: "Líderes senior de compras, expertos en IA y líderes de pensamiento de EY — un mismo techo, una mañana de conocimiento.",
    spk1_role: "Keynote de Liderazgo de Pensamiento",
    spk2_role: "Keynote de Expertos",
    spk3_role: "También Presenta",
    ov_tag: "Bogotá · 23 juin 2026",
    ov_title: "Una Sesión Exclusiva. No Una Conferencia.",
    ov_desc: "Una mañana cuidadosamente diseñada, en un espacio privado, para líderes senior de compras. No es un webinar. No es una conferencia.",
    ag_tag: "Agenda",
    ag_title: "Qué Puedes Esperar",
    ag_desc: "Una jornada de 3 horas — liderazgo de pensamiento, demo en vivo y networking con los mejores líderes de compras de Bogotá.",
    cta_ey: "Mardi, 23 juin 2026 · Bogotá",
    cta_title: 'Reserva Tu <span>Lugar</span>',
    cta_desc: "Solo por invitación · Líderes senior de compras · Plazas limitadas",
    cta_btn: "Registrar Mi Interés →",
    ex_tag: "Qué Ganarás",
    ex_title: "Qué Ganarás en el Tour Mundial de IA en Compras",
    loc_title: "Ubicaciones del Tour",
    nav_overview: "Resumen",
    nav_agenda: "Agenda",
    nav_speakers: "Ponentes",
    nav_locations: "Ubicaciones"
  }
};

function setLang(lang) {
  document.querySelectorAll('[data-t]').forEach(function(el) {
    var key = el.getAttribute('data-t');
    if (T[lang] && T[lang][key] !== undefined) {
      el.innerHTML = T[lang][key];
    }
  });
  document.getElementById('btn-en').classList.toggle('active', lang === 'en');
  document.getElementById('btn-es').classList.toggle('active', lang === 'es');
  document.documentElement.lang = lang;

  // Switch GF forms
  document.querySelectorAll('[data-lang-form]').forEach(function(el) {
    el.classList.toggle('active', el.getAttribute('data-lang-form') === lang);
  });

  // Swap all elements with data-en / data-es
  document.querySelectorAll('[data-en]').forEach(function(el) {
    var text = el.getAttribute('data-' + lang);
    if (text) el.innerHTML = text;
  });

  // Nav links
  var navMap = {
    en: ['Overview','Agenda','Speakers','Locations'],
    es: ['Resumen','Agenda','Conferencistas','Ubicaciones']
  };
  document.querySelectorAll('.nav-links a').forEach(function(el, i) {
    if (navMap[lang][i]) el.textContent = navMap[lang][i];
  });

  // Speaker roles
  var spkRoleMap = {
    en: ['Thought Leader Keynote','Expert Keynote','Also Presenting'],
    es: ['Keynote de Liderazgo','Keynote de Experto','También Presenta']
  };
  document.querySelectorAll('.spk-role-tag').forEach(function(el, i) {
    if (spkRoleMap[lang][i]) el.textContent = spkRoleMap[lang][i];
  });

  // Section tags
  var tagMap = {
    en: ['Speakers','Bogotá · June 23, 2026','Agenda','What You\'ll Gain'],
    es: ['Conferencistas','Bogotá · 23 juin 2026','Agenda','Lo Que Obtendrás']
  };
  document.querySelectorAll('.sec-tag').forEach(function(el, i) {
    if (tagMap[lang] && tagMap[lang][i]) el.textContent = tagMap[lang][i];
  });

  // Agenda items
  var agendaMap = {
    en: [
      ['Connection & Networking over Coffee','Opening greetings and overview of the event\'s theme. Light refreshments and coffee to start the morning.'],
      ['Thought Leader Keynote — EY','How leading organizations are building AI-ready procurement functions — perspectives from EY Colombia on procurement transformation across Latin America.'],
      ['Expert Keynote — Zycus','From Efficiency to Intelligence: Rethinking Procurement Value in the Age of AI.'],
      ['Deep Dive: Merlin Agentic Platform in Action','An extended, in-depth look at Zycus\' Merlin Agentic Platform — covering autonomous intake orchestration, AI-driven negotiation, and real-time spend intelligence. Live scenarios, no slides — real AI tackling real procurement challenges.'],
      ['Closing & Q&A','The formal session concludes with a closing summary and open Q&A with EY and Zycus experts.'],
      ['Executive Networking & Delicious Pasabocas','Conversations with EY and Zycus experts, industry peers and AI thought leaders over delicious pasabocas.']
    ],
    es: [
      ['Café y Networking','Bienvenida y resumen del tema del evento. Refrigerios y café para comenzar la mañana.'],
      ['Keynote de Liderazgo — EY','Cómo las organizaciones líderes están construyendo funciones de compras preparadas para la IA — perspectivas de EY Colombia sobre la transformación de compras en América Latina.'],
      ['Keynote de Experto — Zycus','De la Eficiencia a la Inteligencia: Repensando el Valor de las Compras en la Era de la IA.'],
      ['Inmersión Profunda: Merlin Agentic Platform en Acción','Una mirada extensa a la plataforma Merlin de Zycus — orquestación autónoma de intake, negociación con IA e inteligencia de gasto en tiempo real. Escenarios en vivo, sin diapositivas.'],
      ['Cierre y Preguntas','La sesión formal concluye con un resumen ejecutivo y preguntas abiertas con expertos de EY y Zycus.'],
      ['Networking Ejecutivo y Deliciosos Pasabocas','Conversaciones con expertos de EY y Zycus, colegas de la industria y líderes de IA acompañados de deliciosos pasabocas.']
    ]
  };
  document.querySelectorAll('.ag-bd').forEach(function(el, i) {
    if (agendaMap[lang] && agendaMap[lang][i]) {
      el.querySelector('h4').textContent = agendaMap[lang][i][0];
      var p = el.querySelector('p');
      if (p) p.textContent = agendaMap[lang][i][1];
    }
  });

  // Overview cards
  var ovMap = {
    en: [
      ['EY Thought Leader Keynote','Live insights from EY\'s experts on how leading organizations are building AI-ready procurement functions — from EY Colombia leaders.'],
      ['Closed-Door Executive Session','A curated session for CPOs, VPs and senior procurement leaders who run procurement at scale and are ready to act on AI.'],
      ['Walk Away With a Roadmap','Leave with clarity on where your organization stands on the Agentic AI maturity curve and a concrete path forward — from S2P to I2O.']
    ],
    es: [
      ['Keynote de Liderazgo EY','Perspectivas en vivo de los expertos de EY sobre cómo las organizaciones líderes están construyendo funciones de compras preparadas para la IA.'],
      ['Sesión Ejecutiva Privada','Una sesión curada para CPOs, VPs y líderes senior de compras que operan a escala y están listos para actuar con IA.'],
      ['Llévate una Hoja de Ruta','Sal con claridad sobre dónde está tu organización en la curva de madurez de IA Agéntica y un camino concreto hacia adelante — de S2P a I2O.']
    ]
  };
  document.querySelectorAll('.ov-card').forEach(function(el, i) {
    if (ovMap[lang] && ovMap[lang][i]) {
      el.querySelector('h4').textContent = ovMap[lang][i][0];
      el.querySelector('p').textContent = ovMap[lang][i][1];
    }
  });

  // What You'll Gain cards
  var exMap = {
    en: [
      ['Global Challenges, Local Solutions','Each session is hyper-relevant to the region — contextual solutions that work for procurement leaders across Latin America.'],
      ['Cross-Industry Leadership Panels','Hear from leaders across manufacturing, BFSI, healthcare, retail and tech harnessing Agentic AI to create strategic advantage.'],
      ['Future-Ready Procurement Frameworks','Intake orchestration, supplier engagement, IT category management and tail spend control — powered by AI, built for scale.'],
      ['Agentic AI in Procurement','See how multi-agent systems are reshaping sourcing, negotiation and procurement operations in real time.'],
      ['Tech You Can Touch','Live demos of Zycus\' Merlin Intake, Autonomous Negotiation Agents, and Agentic AI use cases. Real AI, no slides.'],
      ['Unfiltered Dialogue with Global Peers','Closed-door roundtables where CPOs debate the future of work, AI ethics, talent and sustainability in procurement.']
    ],
    es: [
      ['Desafíos Globales, Soluciones Locales','Cada sesión es relevante para la región — soluciones contextuales que funcionan para líderes de compras en América Latina.'],
      ['Paneles de Liderazgo Intersectoriales','Escucha a líderes de manufactura, BFSI, salud, retail y tecnología aprovechando la IA Agéntica para crear ventaja estratégica.'],
      ['Marcos de Compras para el Futuro','Orquestación de intake, gestión de proveedores, categorías de TI y control de gastos menores — con IA, para escalar.'],
      ['IA Agéntica en Compras','Ve cómo los sistemas multiagente están transformando el sourcing, la negociación y las operaciones de compras en tiempo real.'],
      ['Tecnología que Puedes Ver','Demos en vivo de Merlin Intake, Agentes de Negociación Autónoma y casos de uso de IA Agéntica. IA real, sin slides.'],
      ['Diálogo Abierto con Pares Globales','Mesas redondas privadas donde CPOs debaten el futuro del trabajo, ética de la IA, talento y sostenibilidad en compras.']
    ]
  };
  document.querySelectorAll('.ex-card .ex-bd').forEach(function(el, i) {
    if (exMap[lang] && exMap[lang][i]) {
      el.querySelector('h4').textContent = exMap[lang][i][0];
      el.querySelector('p').textContent = exMap[lang][i][1];
    }
  });

  // Footer
  var ftLinkMap = { en: ['zycus.com','Privacy Policy'], es: ['zycus.com','Política de Privacidad'] };
  document.querySelectorAll('.ft-links a').forEach(function(el, i) {
    if (ftLinkMap[lang][i]) el.textContent = ftLinkMap[lang][i];
  });
  var ftCopy = document.querySelector('.ft-copy');
  if (ftCopy) ftCopy.textContent = lang === 'es' ? '© 2026 Zycus Inc. Todos los derechos reservados.' : '© 2026 Zycus Inc. All rights reserved.';
}
// Set default language to Spanish
// document.addEventListener('DOMContentLoaded', function(){ setLang('es'); });
// document.querySelectorAll('.gfield_required').forEach(function(el) {
//     el.textContent = el.textContent.replace('(Required)', '(Requerido)').replace('(REQUIRED)', '(REQUERIDO)');
// });
document.addEventListener('DOMContentLoaded', function () {

    // Default language
    let currentLang = 'es'; // change to 'en' if needed

    // Apply language
    setLang(currentLang);

    // Function to update Required text
    function updateRequiredText(lang) {
        document.querySelectorAll('.gfield_required').forEach(function(el) {

            if (lang === 'es') {
                el.textContent = el.textContent
                    .replace('(Required)', '(Requerido)')
                    .replace('(REQUIRED)', '(REQUERIDO)');
            } else {
                el.textContent = el.textContent
                    .replace('(Requerido)', '(Required)')
                    .replace('(REQUERIDO)', '(REQUIRED)');
            }

        });
    }

    // Initial load
    updateRequiredText(currentLang);

    // Language buttons
    document.getElementById('btn-es').addEventListener('click', function () {
        currentLang = 'es';
        setLang('es');
        updateRequiredText('es');
    });

    document.getElementById('btn-en').addEventListener('click', function () {
        currentLang = 'en';
        setLang('en');
        updateRequiredText('en');
    });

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
<?php
// get_footer(); // This includes the footer.php file
?>