<?php
/*
Template Name: Praemia Customer Brochure
Description: Praemia customer brochure page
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
<!--<title>The Agentic Procurement Summit 2026 | Zycus × The Hackett Group</title>-->
<!--<meta name="description" content="Join 3,000+ CPOs at The Agentic Procurement Summit 2026. The Hackett Group Agentic AI Adoption Index live reveal, Merlin platform demo, and your personal readiness score. Free. Global.">-->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400;1,600&display=swap" rel="stylesheet">

<style>
  :root{
    --navy-deep:#001D5E;
    --navy:#003DA5;
    --navy-dark:#002880;
    --gold:#C9A227;
    --gold-light:#E3C766;
    --gold-pale:#FBF4DD;
    --teal:#00C7B1;
    --blue-pale:#F5F9FF;
    --blue-light:#EBF3FF;
    --white:#FFFFFF;
    --text:#0D1B3E;
    --text2:#3A4A6B;
    --muted:#7A8BAA;
    --border:#D0E0F5;
    /* four category colours — from the Praemia brochure */
    --cat-community:#7C7B3F;   /* olive-gold  — Community Connect */
    --cat-innovation:#9C6B43;  /* bronze      — Forward-looking Innovation */
    --cat-thought:#5E6B78;     /* steel-grey  — Thought Leadership */
    --cat-evangelism:#5C7C73;  /* sage-teal   — Procurement Evangelism */
  }
  *{margin:0;padding:0;box-sizing:border-box;}
  html{scroll-behavior:smooth;}
  body{
    font-family:'Inter',sans-serif;
    color:var(--text2);
    background:var(--white);
    line-height:1.7;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }
  h1,h2,h3,h4{color:var(--navy);line-height:1.2;}
  a{color:var(--navy);text-decoration:none;}
  .wrap{max-width:1180px;margin:0 auto;padding:0 clamp(1.2rem,4vw,2.5rem);}

  /* ---------- top bar ---------- */
  .topbar{background:var(--navy-deep);padding:.85rem 0;position:sticky;top:0;z-index:50;}
  .topbar .wrap{display:flex;align-items:center;justify-content:space-between;gap:1rem;}
  .brand{display:flex;align-items:center;gap:.7rem;}
  .brand-mark{width:34px;height:34px;flex-shrink:0;}
  .brand-text{
    color:var(--white);font-weight:800;
    letter-spacing:.04em;font-size:1.05rem;line-height:1;
  }
  .brand-text span{display:block;color:var(--gold-light);font-weight:700;font-size:.78rem;letter-spacing:.22em;}
  .nav-links{display:flex;gap:1.6rem;}
  .nav-links a{
    color:rgba(255,255,255,.72);font-size:.82rem;font-weight:600;letter-spacing:.03em;
    transition:color .16s ease;
  }
  .nav-links a:hover{color:var(--gold-light);}

  /* ---------- hero ---------- */
  .hero{
    position:relative;
    background:linear-gradient(135deg,var(--navy-deep) 0%,var(--navy-dark) 55%,var(--navy) 100%);
    color:var(--white);overflow:hidden;
    padding:clamp(3rem,7vw,5rem) 0 clamp(3.2rem,7vw,5rem);
  }
  .hero::before{
    content:'';position:absolute;inset:0;
    background-image:radial-gradient(circle,rgba(255,255,255,.06) 1px,transparent 1px);
    background-size:30px 30px;
  }
  .hero-chev{position:absolute;border-style:solid;border-color:transparent transparent transparent var(--gold);}
  .hero-chev.c1{top:-40px;right:-30px;border-width:170px 0 170px 170px;opacity:.16;}
  .hero-chev.c2{bottom:-80px;right:140px;border-width:110px 0 110px 110px;opacity:.1;}
  .hero .wrap{position:relative;z-index:2;}
  .badge-pill{
    display:inline-flex;align-items:center;gap:.5rem;
    background:rgba(201,162,39,.16);border:1px solid rgba(201,162,39,.5);
    color:var(--gold-light);
    font-size:.68rem;font-weight:700;letter-spacing:.16em;text-transform:uppercase;
    padding:.4rem .9rem;border-radius:30px;margin-bottom:1.3rem;
  }
  .badge-pill::before{content:'';width:7px;height:7px;border-radius:50%;background:var(--gold);}
  .hero h1{
    color:var(--white);font-weight:900;
    font-size:clamp(2.1rem,5vw,3.8rem);letter-spacing:-.01em;max-width:18ch;
  }
  .hero h1 .gold{color:#00f3ff;}
  .hero-sub{
    font-weight:300;font-size:clamp(.98rem,1.5vw,1.15rem);
    color:rgba(255,255,255,.82);max-width:62ch;margin:1.3rem 0 0;
  }

  /* ---------- balance strip ---------- */
  .balance-strip{
    background:#0036b0;
    border-bottom:1px solid var(--border);
  }
  .balance-strip .wrap{
    display:flex;flex-wrap:wrap;align-items:center;gap:1.2rem;
    padding-top:1.3rem;padding-bottom:1.3rem;
  }
  .balance-icon{
    width:44px;height:44px;border: 1px solid #ffffff;border-radius:11px;background:var(--navy-deep);
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
  }
  .balance-text{flex:1;min-width:240px;}
  .balance-text strong{color:#ffffff;font-weight:800;}
  .balance-text p{font-size:.92rem;margin-top:.1rem;}
  .balance-strip .pts{
    font-weight:900;
    color:#00f3ff;font-size:1.05rem;
  }

  /* ---------- section shell ---------- */
  section{padding:clamp(3rem,6.5vw,3rem) 0;}
  .sec-head{max-width:64ch;margin-bottom:clamp(1.8rem,4vw,2.8rem);}
  .eyebrow{
    font-size:clamp(.62rem,1vw,.74rem);
    font-weight:700;letter-spacing:.3em;text-transform:uppercase;
    color:#0036b0;display:flex;align-items:center;gap:.7rem;
  }
  .eyebrow::before{content:'';width:26px;height:2px;background:#00f3ff;flex-shrink:0;}
  .sec-head h2{font-size:clamp(1.6rem,3.4vw,2.6rem);font-weight:800;margin:.5rem 0 .7rem;}
  .sec-head h2 .accent{color:#00f3ff;}
  .sec-head p{font-size:clamp(.96rem,1.4vw,1.06rem);}

  /* ---------- how it works steps ---------- */
  .flow{
    display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:1.2rem;
  }
  .flow-step{
    position:relative;background:var(--blue-pale);border:1px solid #00f3ff;
    border-top:4px solid #00f3ff;border-radius:13px;padding:1.6rem 1.4rem;
  }
  .flow-step .n{
    font-weight:700;font-size:2.6rem;
    color:#255193;line-height:1;position:absolute;top:.5rem;right:.9rem;
  }
  .flow-step h3{font-size:1rem;font-weight:800;text-transform:uppercase;letter-spacing:.05em;margin-bottom:.4rem;position:relative;z-index:2;}
  .flow-step p{font-size:.9rem;position:relative;z-index:2;}

  /* ---------- category tables ---------- */
  .cat-block{margin-bottom:2.4rem;--cat:var(--navy-deep);}
  .cat-block.cat-community{--cat:var(--cat-community);}
  .cat-block.cat-innovation{--cat:var(--cat-innovation);}
  .cat-block.cat-thought{--cat:var(--cat-thought);}
  .cat-block.cat-evangelism{--cat:var(--cat-evangelism);}
  .cat-header{
    display:flex;align-items:center;gap:.9rem;margin-bottom:.9rem;
  }
  .cat-icon{
    width:42px;height:42px;border-radius:10px;background:var(--cat);
    display:flex;align-items:center;justify-content:center;flex-shrink:0;
  }
  .cat-icon svg{width:22px;height:22px;}
  .cat-header h3{font-size:1.18rem;font-weight:800;}
  .cat-header .cat-tag{
    font-size:.6rem;font-weight:700;
    letter-spacing:.14em;text-transform:uppercase;color:var(--cat);display:block;
  }
  .pts-table{
    width:100%;border-collapse:collapse;
    border:1px solid var(--border);border-radius:12px;overflow:hidden;
    font-size:.93rem;
  }
  .pts-table thead th{
    background:var(--cat,var(--navy-deep));color:var(--white);
    font-weight:700;
    font-size:.72rem;letter-spacing:.08em;text-transform:uppercase;
    padding:.8rem 1rem;text-align:left;
  }
  .pts-table thead th:last-child,.pts-table td:last-child{text-align:center;width:90px;}
  .pts-table thead th:first-child{width:34%;}
  .pts-table tbody td{
    padding:.8rem 1rem;border-top:1px solid var(--border);vertical-align:top;
  }
  .pts-table tbody tr:nth-child(even){background:var(--blue-pale);}
  .pts-table tbody tr:hover{background:#80E0EA1A;}
  .pts-table .act-name{font-weight:700;color:var(--navy);font-size:.86rem;}
  .pts-table .pts-cell{
    font-weight:900;color:#092c5a;
    font-size:17px;white-space:nowrap;
  }
  .pts-table .act-desc{font-size:.86rem;color:var(--text2);}

  /* ---------- benefits ---------- */
  .benefits-band{background:linear-gradient(135deg,var(--navy-deep) 0%,var(--navy) 100%);position:relative;overflow:hidden;}
  .benefits-band::before{
    content:'';position:absolute;inset:0;
    background-image:radial-gradient(circle,rgba(255,255,255,.05) 1px,transparent 1px);
    background-size:28px 28px;
  }
  .benefits-band .chev-deco{
    position:absolute;top:50%;left:-80px;transform:translateY(-50%);
    border-style:solid;border-width:120px 0 120px 120px;
    border-color:transparent transparent transparent var(--gold);opacity:.1;
  }
  .benefits-band .wrap{position:relative;z-index:2;}
  .benefits-band .sec-head h2{color:var(--white);}
  .benefits-band .sec-head p{color:rgba(255,255,255,.78);}
  .benefits-band .eyebrow{color:#00f3ff;}
  .benefit-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:1.2rem;}
  .benefit{
    background:rgba(255,255,255,.05);border:1px solid #00f3ff;
    border-left:3px solid #00f3ff;border-radius:12px;padding:1.5rem 1.4rem;
  }
  .benefit h3{color:var(--white);font-size:1rem;font-weight:700;margin-bottom:.4rem;}
  .benefit p{color:rgba(255,255,255,.72);font-size:.88rem;line-height:1.6;}

  /* ---------- redeem ---------- */
  .redeem-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:1.2rem;}
  .redeem-card{
    background:var(--blue-pale);border:1px solid #00f3ff;border-radius:13px;
    padding:1.7rem 1.5rem;border-top:4px solid #00f3ff;
  }
  .redeem-card .rn{
    font-weight:900;color:#0036b0;
    font-size:1.6rem;line-height:1;margin-bottom:.6rem;
  }
  .redeem-card h3{font-size:1.02rem;font-weight:800;margin-bottom:.4rem;}
  .redeem-card p{font-size:.9rem;}
  .redeem-note{
    margin-top:1.6rem;background:#0036b0;border:1px solid var(--border);
    border-left:4px solid #00f3ff;border-radius:10px;
    padding:1.1rem 1.3rem;font-size:.92rem;
  }
  .redeem-note strong{color:#ffffff;}

  /* ---------- interest form ---------- */
  .form-section{background:#0036b0;position:relative;overflow:hidden;}
  .form-section .chev-deco{
    position:absolute;bottom:-90px;right:-70px;
    border-style:solid;border-width:140px 0 140px 140px;
    border-color:transparent transparent transparent var(--gold);opacity:.16;
  }
  .form-shell{
    display:grid;grid-template-columns:1fr 1.05fr;gap:clamp(2rem,5vw,4rem);
    align-items:start;position:relative;z-index:2;
  }
  .form-intro h2{font-size:clamp(1.6rem,3.2vw,2.4rem);font-weight:800;margin:.5rem 0 .9rem;}
  .form-intro h2 .accent{color:var(--gold);}
  .form-intro p{font-size:1rem;margin-bottom:1.1rem;}
  .form-note{font-size:.86rem;color:var(--muted);border-left:3px solid #00f3ff;padding-left:.9rem;}
  .form-card{
    background:var(--white);border:1px solid var(--border);border-radius:16px;
    padding:clamp(1.6rem,3vw,2.4rem);box-shadow:0 22px 50px -22px rgba(0,29,94,.3);
  }
  .form-card h3{font-size:1.2rem;font-weight:800;margin-bottom:.3rem;}
  .form-card .card-sub{font-size:.88rem;color:var(--muted);margin-bottom:1.4rem;}
  .field{margin-bottom:1.05rem;}
  .field label{
    display:block;font-size:.72rem;font-weight:700;
    letter-spacing:.08em;text-transform:uppercase;color:var(--navy);margin-bottom:.4rem;
  }
  .field input,.field select,.field textarea{
    width:100%;font-family:'Inter',sans-serif;font-size:.95rem;color:var(--text);
    padding:.78rem .95rem;border:1.5px solid var(--border);border-radius:10px;
    background:var(--blue-pale);
    transition:border-color .18s ease,box-shadow .18s ease,background .18s ease;
  }
  .field input:focus,.field select:focus,.field textarea:focus{
    outline:none;border-color:var(--gold);background:var(--white);
    box-shadow:0 0 0 3px rgba(201,162,39,.16);
  }
  .field textarea{resize:vertical;min-height:84px;}
  /* collapsible multi-select dropdown */
  .multi{position:relative;margin-top:.2rem;}
  .multi-trigger{
    width:100%;font-family:'Inter',sans-serif;font-size:.95rem;
    color:var(--text);text-align:left;cursor:pointer;
    padding:.78rem .95rem;border:1.5px solid var(--border);border-radius:10px;
    background:var(--blue-pale);
    display:flex;align-items:center;justify-content:space-between;gap:.7rem;
    transition:border-color .18s ease,box-shadow .18s ease,background .18s ease;
  }
  .multi-trigger:hover{border-color:var(--gold);}
  .multi.open .multi-trigger{
    border-color:var(--gold);background:var(--white);
    box-shadow:0 0 0 3px rgba(201,162,39,.16);
  }
  .multi-trigger .multi-label{color:var(--muted);}
  .multi-trigger .multi-label.has-selection{color:var(--text);}
  .multi-trigger .multi-caret{
    flex-shrink:0;width:16px;height:16px;transition:transform .22s ease;color:var(--navy);
  }
  .multi.open .multi-trigger .multi-caret{transform:rotate(180deg);}
  .multi-panel{
    position:absolute;top:calc(100% + 6px);left:0;right:0;z-index:20;
    background:var(--white);border:1.5px solid var(--border);border-radius:10px;
    box-shadow:0 18px 40px -16px rgba(0,29,94,.32);
    padding:.5rem;
    max-height:0;overflow:hidden;opacity:0;pointer-events:none;
    transition:max-height .25s ease,opacity .18s ease;
  }
  .multi.open .multi-panel{max-height:340px;overflow-y:auto;opacity:1;pointer-events:auto;}
  .check-item{
    display:flex;align-items:center;gap:.6rem;font-size:.9rem;
    padding:.55rem .65rem;border-radius:8px;cursor:pointer;
    transition:background .14s ease;
  }
  .check-item:hover{background:var(--blue-pale);}
  .check-item input{width:auto;flex-shrink:0;accent-color:var(--gold);}
  .btn{
    font-weight:700;font-size:.92rem;letter-spacing:.02em;
    padding:.95rem 2.1rem;border-radius:40px;cursor:pointer;border:2px solid transparent;
    transition:transform .18s ease,box-shadow .18s ease,background .18s ease;display:inline-block;
  }
  .btn-gold{background:#ffffff;color:var(--navy-deep);border: solid 2px #0036b0;}
  .btn-gold:hover{transform:translateY(-2px);background:#0036b0; color: #ffffff;}
  .form-card .btn{width:100%;text-align:center;margin-top:.5rem;}
  .form-success{display:none;text-align:center;padding:2rem 1rem;}
  .form-success.show{display:block;}
  .form-success .check-circle{
    width:60px;height:60px;border-radius:50%;background:var(--gold);
    margin:0 auto 1.1rem;display:flex;align-items:center;justify-content:center;
  }
  .form-success h3{margin-bottom:.5rem;}
  .form-success p{font-size:.95rem;}

  /* ---------- contact / footer ---------- */
  .contact{
    background:var(--blue-pale);text-align:center;
  }
  .contact h2{font-size:clamp(1.5rem,3vw,2.2rem);font-weight:800;margin-bottom:.6rem;}
  .contact h2 .accent{color:var(--gold);}
  .contact p{font-size:1rem;max-width:50ch;margin:0 auto 1.4rem;}
  .contact a.btn{margin-top:.3rem;}
  footer{background:var(--navy-deep);color:rgba(255,255,255,.65);padding:2.4rem 0;font-size:.84rem;}
  footer .wrap{display:flex;flex-wrap:wrap;gap:1rem;align-items:center;justify-content:space-between;}
  footer .brand-text{font-size:.95rem;}
  footer a{color:var(--gold-light);font-weight:600;}

  /* ---------- reveal ---------- */
  .reveal{opacity:0;transform:translateY(24px);transition:opacity .65s ease,transform .65s cubic-bezier(.22,1,.36,1);}
  .reveal.in{opacity:1;transform:none;}
  .d1{transition-delay:.07s;}.d2{transition-delay:.14s;}.d3{transition-delay:.21s;}.d4{transition-delay:.28s;}

  @media (max-width:820px){
    .nav-links{display:none;}
    .form-shell{grid-template-columns:1fr;}
  }
  @media (max-width:600px){
    .pts-table{font-size:.86rem;}
    .pts-table thead th,.pts-table tbody td{padding:.65rem .7rem;}
    .pts-table .act-desc{display:none;}
    .pts-table thead th:nth-child(2){display:none;}
  }
  @media (prefers-reduced-motion:reduce){
    .reveal{opacity:1;transform:none;transition:none;}
    html{scroll-behavior:auto;}
  }
  
    /* ---------- Gravity Forms overrides (form-card look & feel) ---------- */
/* Reset Gravity's own theme inside our card so our styles win on all devices */
.gform_required_legend, .gfield_required{
    display: none;
}
.form-card .gform_wrapper{margin:0;padding:0;}
.form-card .gform_wrapper form{margin:0;}
.form-card .gform_wrapper .gform_body,
.form-card .gform_wrapper .gform_fields{margin:0;padding:0;}
.form-card .gform_wrapper .gform_fields{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:0 .9rem;
}
/* every field spans the full row by default ... */
.form-card .gform_wrapper .gfield{
  grid-column:1 / -1;
  margin:0 0 1.05rem;
  padding:0;
}
/* ...full-width modifier from Gravity also spans both cols */
.form-card .gform_wrapper .gfield--width-full{grid-column:1 / -1;}
/* honeypot + hidden fields stay invisible (Gravity already hides them, this is belt-and-braces) */
.form-card .gform_wrapper .gform_validation_container,
.form-card .gform_wrapper .gfield--type-honeypot,
.form-card .gform_wrapper .gform_hidden,
.form-card .gform_wrapper .gfield--type-hidden{
  position:absolute !important;
  left:-9999px !important;
  width:1px;height:1px;overflow:hidden;
  margin:0;padding:0;
}

/* labels — show them as our small uppercase eyebrow labels */
.form-card .gform_wrapper .gfield_label{
  display:block;
  font-family:'Inter',sans-serif;
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.08em;
  text-transform:uppercase;
  color:var(--navy);
  margin:0 0 .4rem;
}
/* if Gravity is set to hide labels (hidden_label class), use placeholder-only look */
.form-card .gform_wrapper .gfield.hidden_label .gfield_label{
  position:absolute;left:-9999px;width:1px;height:1px;overflow:hidden;
}
.form-card .gform_wrapper .gfield_required{color:var(--gold);margin-left:.25rem;font-weight:700;}
.form-card .gform_wrapper .gfield_required_text{font-size:.7rem;}

/* inputs, selects, textareas — exactly mirror .field input */
.form-card .gform_wrapper .ginput_container input[type="text"],
.form-card .gform_wrapper .ginput_container input[type="email"],
.form-card .gform_wrapper .ginput_container input[type="tel"],
.form-card .gform_wrapper .ginput_container input[type="number"],
.form-card .gform_wrapper .ginput_container input[type="url"],
.form-card .gform_wrapper .ginput_container select,
.form-card .gform_wrapper .ginput_container textarea{
  width:100%;
  font-family:'Inter',sans-serif;
  font-size:.95rem;
  color:var(--text);
  padding:.78rem .95rem;
  border:1.5px solid var(--border);
  border-radius:10px;
  background:var(--blue-pale);
  transition:border-color .18s ease,box-shadow .18s ease,background .18s ease;
  line-height:1.4;
  box-sizing:border-box;
  -webkit-appearance:none;
  appearance:none;
}
/* native select chevron (since we removed appearance) */
.form-card .gform_wrapper .ginput_container select{
  background-image:url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'><path fill='none' stroke='%230036B0' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' d='M1 1.5l5 5 5-5'/></svg>");
  background-repeat:no-repeat;
  background-position:right 1rem center;
  background-size:12px 8px;
  padding-right:2.4rem;
}
.form-card .gform_wrapper .ginput_container textarea{resize:vertical;max-height:95px;}
.form-card .gform_wrapper .ginput_container input:focus,
.form-card .gform_wrapper .ginput_container select:focus,
.form-card .gform_wrapper .ginput_container textarea:focus{
  outline:none;
  border-color:var(--gold);
  background:var(--white);
  box-shadow:0 0 0 3px rgba(2,250,244,.16);
}
.form-card .gform_wrapper ::placeholder{color:var(--muted);opacity:1;}

/* field-level description + validation messages */
.form-card .gform_wrapper .gfield_description{
  font-size:.8rem;color:var(--muted);margin-top:.35rem;
}
.form-card .gform_wrapper .gfield_validation_message,
.form-card .gform_wrapper .validation_message{
  font-size:.8rem;color:#c0392b;margin-top:.35rem;
}
.form-card .gform_wrapper .gfield_error .ginput_container input,
.form-card .gform_wrapper .gfield_error .ginput_container select,
.form-card .gform_wrapper .gfield_error .ginput_container textarea{
  border-color:#c0392b;
  background:#fff5f3;
}

/* footer / submit button — match .btn .btn-gold */
.form-card .gform_wrapper .gform_footer,
.form-card .gform_wrapper .gform-footer{
  margin:.4rem 0 0;
  padding:0;
}
.form-card .gform_wrapper .gform_button,
.form-card .gform_wrapper input[type="submit"].gform_button{
  width:100%;
  display:inline-block;
  font-family:'Inter',sans-serif;
  font-weight:700;
  font-size:.92rem;
  letter-spacing:.02em;
  padding:.95rem 2.1rem;
  border-radius:40px;
  cursor:pointer;
  border:2px solid #ffffff;
  background-color: #0026b0;
  color:#ffffff;
  transition:transform .18s ease,box-shadow .18s ease,background .18s ease,color .18s ease;
  text-align:center;
}
.form-card .gform_wrapper .gform_button:hover,
.form-card .gform_wrapper input[type="submit"].gform_button:hover{
  transform:translateY(-2px);
  background-color: #ffffff;
  border:2px solid #0036b0;
  color: #0036b0;
}

/* Gravity AJAX spinner */
.form-card .gform_wrapper .gform_ajax_spinner{margin-left:.6rem;vertical-align:middle;}

/* Gravity confirmation message (after submit) — reuse the form-success look */
.form-card .gform_confirmation_wrapper,
.form-card .gform_confirmation_message{
  text-align:center;
  padding:1.5rem 1rem;
  font-size:.95rem;
  color:var(--text2);
}

/* mobile: collapse the two-column grid */
@media (max-width:520px){
  .form-card .gform_wrapper .gform_fields{grid-template-columns:1fr;}
}
  
  
</style>
</head>
<body>

<!-- ============ TOP BAR ============ -->
<div class="topbar">
  <div class="wrap">
    <a class="brand" href="#top" aria-label="Zycus Praemia">
      <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 9h22l-6 6H6V9z" fill="#E3C766"/>
        <path d="M12 17h22l-6 6H12v-6z" fill="#FFFFFF"/>
        <path d="M6 25h22l-6 6H6v-6z" fill="#00C7B1"/>
        <path d="M30 6l5 4-5 4V6z" fill="#E3C766"/>
      </svg>
      <span class="brand-text">ZYCUS<span>PRAEMIA</span></span>
    </a>
    <nav class="nav-links">
      <a href="#how">How It Works</a>
      <a href="#earn">Earn Points</a>
      <a href="#benefits">Benefits</a>
      <a href="#redeem">Redeem</a>
      <a href="#interest">Register Interest</a>
    </nav>
  </div>
</div>

<!-- ============ HERO ============ -->
<header class="hero" id="top">
  <span class="hero-chev c1"></span>
  <span class="hero-chev c2"></span>
  <div class="wrap">
    <h1>The Praemia <span class="gold" style="display:block;">Rewards Program</span></h1>
    <p class="hero-sub">You're already shaping the future of procurement. This is your complete guide to Praemia — the activities you can take part in, the points each one carries, and the rewards waiting as you step forward, alongside your peers, as an <strong style="color:#00f3ff;font-weight:600;">Agentic Procurement Ambassador</strong>.</p>
  </div>
</header>

<!-- ============ BALANCE STRIP ============ -->
<div class="balance-strip">
  <div class="wrap">
    <div class="balance-icon">
      <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 19.3 7.2 16.7l.9-5.4L4.2 7.5l5.4-.8L12 2z" fill="#00f3ff"/></svg>
    </div>
    <div class="balance-text">
      <strong>You're starting with a Beginner's Balance of <span class="pts">250 points</span> — on us</strong>
      <p style="color: #ffffff;">From here, every activity you take part in adds to your total. Your live balance is looked after by your Key Account Manager — just reach out any time for an updated statement.</p>
    </div>
  </div>
</div>

<!-- ============ HOW IT WORKS ============ -->
<section id="how">
  <div class="wrap">
    <div class="sec-head reveal">
      <div class="eyebrow">How It Works</div>
      <h2>Engage, earn, and <span style="color: #0e2356;">enjoy the rewards</span></h2>
      <p>Your Praemia journey is a simple one — take part in the activities that suit you, watch your points grow, and redeem them for rewards that elevate your standing in the procurement community.</p>
    </div>
    <div class="flow">
      <div class="flow-step reveal d1">
        <span class="n">01</span>
        <h3>Express Interest</h3>
        <p>Tell us which activities interest you using the form below, or speak to your Key Account Manager.</p>
      </div>
      <div class="flow-step reveal d2">
        <span class="n">02</span>
        <h3>Participate</h3>
        <p>Take part in the activity — a webinar, a case study, an event, a review, and more.</p>
      </div>
      <div class="flow-step reveal d3">
        <span class="n">03</span>
        <h3>Earn Points</h3>
        <p>Points for each completed activity are credited to your Praemia balance, tracked by Zycus.</p>
      </div>
      <div class="flow-step reveal d4">
        <span class="n">04</span>
        <h3>Redeem Benefits</h3>
        <p>Exchange your points for benefits across learning, events, service credits, and elevated status.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ EARN POINTS ============ -->
<section id="earn" style="background:var(--blue-pale);">
  <div class="wrap">
    <div class="sec-head reveal">
      <div class="eyebrow">Earn Points</div>
      <h2>Activities &amp; <span style="color: #0e2356;">points</span></h2>
      <p>There's a way to take part for every kind of contributor — across four focus areas. Here's the full picture: every activity, and the points it carries.</p>
    </div>

    <!-- Community Connect -->
    <div class="cat-block cat-community reveal">
      <div class="cat-header">
        <div class="cat-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 11a3 3 0 100-6 3 3 0 000 6zM3 19v-1a4 4 0 014-4h4a4 4 0 014 4v1M16 5.5a3 3 0 010 5.8M19 19v-1a4 4 0 00-3-3.9" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div>
          <span class="cat-tag">Category</span>
          <h3>Community Connect</h3>
        </div>
      </div>
      <table class="pts-table">
        <thead><tr><th>Activity</th><th>Description</th><th>Points</th></tr></thead>
        <tbody>
          <tr><td class="act-name">Speaker at flagship industry events and conferences</td><td class="act-desc">Speak at events like Horizon and Gartner.</td><td class="pts-cell">4,000</td></tr>
          <tr><td class="act-name">Speaker at major third-party industry events</td><td class="act-desc">Speak at events like ISM, NAPES, ProcureCon, and SIG.</td><td class="pts-cell">3,000</td></tr>
          <tr><td class="act-name">Speaker at focused industry and sector events</td><td class="act-desc">Speak at events like PLaN and GovProcure.</td><td class="pts-cell">2,000</td></tr>
          <tr><td class="act-name">Speaker at roundtable conferences and webinars</td><td class="act-desc">Speak or panel at roundtable conferences, and in-house or third-party webinars.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Speaker at Zycus events</td><td class="act-desc">Be a speaker at our Confluence, Customer Connect, CAB, or Nexus event.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Speaker at Analyst Day</td><td class="act-desc">Present or speak at our exclusive connect with industry analysts.</td><td class="pts-cell">2,000</td></tr>
        </tbody>
      </table>
    </div>

    <!-- Forward-looking Innovation -->
    <div class="cat-block cat-innovation reveal">
      <div class="cat-header">
        <div class="cat-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6M12 9a3 3 0 100 6 3 3 0 000-6z" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div>
          <span class="cat-tag">Category</span>
          <h3>Forward-looking Innovation</h3>
        </div>
      </div>
      <table class="pts-table">
        <thead><tr><th>Activity</th><th>Description</th><th>Points</th></tr></thead>
        <tbody>
          <tr><td class="act-name">Member of AI Council — Executive Advisory Group (EAG)</td><td class="act-desc">Join the prestigious EAG of the AI Council, a joint initiative by Zycus and SIG. Applicable for senior leadership / C-suite.</td><td class="pts-cell">2,000</td></tr>
          <tr><td class="act-name">Attendance per quarterly AI Council EAG meeting</td><td class="act-desc">Attend the quarterly meeting and exchange ideas on AI use cases, best practices, and community contribution.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">AI Council member — Idea Incubation Group (IIG)</td><td class="act-desc">Join the Idea Incubation Group of the AI Council, a joint initiative by Zycus and SIG.</td><td class="pts-cell">500</td></tr>
          <tr><td class="act-name">Active Idea Incubation Group (IIG) member</td><td class="act-desc">Collaborate with the Zycus product team for beta testing of new products and features.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Merlin Experience Center</td><td class="act-desc">Explore the Merlin Experience Center and fill in the feedback survey form.</td><td class="pts-cell">1,000</td></tr>
        </tbody>
      </table>
    </div>

    <!-- Thought Leadership -->
    <div class="cat-block cat-thought reveal">
      <div class="cat-header">
        <div class="cat-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 18V7a2 2 0 012-2h12a2 2 0 012 2v11M4 18h16M4 18l-1 3h18l-1-3M9 11l2 2 4-4" stroke="#FFFFFF" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <div>
          <span class="cat-tag">Category</span>
          <h3>Thought Leadership</h3>
        </div>
      </div>
      <table class="pts-table">
        <thead><tr><th>Activity</th><th>Description</th><th>Points</th></tr></thead>
        <tbody>
          <tr><td class="act-name">Analyst call</td><td class="act-desc">Meet a leading industry analyst, in person or virtually.</td><td class="pts-cell">2,000</td></tr>
          <tr><td class="act-name">Co-authored content</td><td class="act-desc">Co-author a thought leadership blog, whitepaper, or article in partnership with Zycus.</td><td class="pts-cell">1,500</td></tr>
          <tr><td class="act-name">Co-authored case study</td><td class="act-desc">Share your organisation's successful procurement transformation journey through a co-authored case study.</td><td class="pts-cell">2,000</td></tr>
          <tr><td class="act-name">Nomination for a Procurement Transformation Award</td><td class="act-desc">Participate in procurement transformation awards and emerge as a guiding light in the industry.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Video testimonial</td><td class="act-desc">Record a 2-minute video interview with Zycus on your experience so far.</td><td class="pts-cell">3,000</td></tr>
          <tr><td class="act-name">Speaker at a Zycus-sponsored podcast</td><td class="act-desc">Share your organisation's transformation journey through a Zycus-sponsored podcast.</td><td class="pts-cell">2,000</td></tr>
        </tbody>
      </table>
    </div>

    <!-- Procurement Evangelism -->
    <div class="cat-block cat-evangelism reveal">
      <div class="cat-header">
        <div class="cat-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 19.3 7.2 16.7l.9-5.4L4.2 7.5l5.4-.8L12 2z" stroke="#FFFFFF" stroke-width="1.6" stroke-linejoin="round"/></svg>
        </div>
        <div>
          <span class="cat-tag">Category</span>
          <h3>Procurement Evangelism</h3>
        </div>
      </div>
      <table class="pts-table">
        <thead><tr><th>Activity</th><th>Description</th><th>Points</th></tr></thead>
        <tbody>
          <tr><td class="act-name">Review on external sites</td><td class="act-desc">Write a review about Zycus on websites such as G2 Crowd, Capterra, and similar.</td><td class="pts-cell">500</td></tr>
          <tr><td class="act-name">Logo use on Zycus website</td><td class="act-desc">Display your company logo on our customer list on the Zycus website.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Customer's quote about Zycus</td><td class="act-desc">Provide a shareable quote about your partnership with Zycus or its product.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Press release</td><td class="act-desc">Enable Zycus to publish a press release announcement (new win / go-live) with your organisation's name.</td><td class="pts-cell">2,000</td></tr>
          <tr><td class="act-name">Reference call</td><td class="act-desc">Interact with a Zycus prospective customer on call or email about your experience with Zycus.</td><td class="pts-cell">1,500</td></tr>
          <tr><td class="act-name">Write a review on Zycus-published books</td><td class="act-desc">Share your thoughts and provide review feedback about our latest publication.</td><td class="pts-cell">1,000</td></tr>
          <tr><td class="act-name">Referral translating into a sale</td><td class="act-desc">Earn reward points when your Zycus referral results in a new customer.</td><td class="pts-cell">5,000</td></tr>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ============ BENEFITS ============ -->
<section class="benefits-band" id="benefits">
  <span class="chev-deco"></span>
  <div class="wrap">
    <div class="sec-head reveal">
      <div class="eyebrow">Better, Together</div>
      <h2>What your points <span style="color:#00f3ff;">unlock</span></h2>
      <p>The more you share, the more you unlock. Your points redeem across four kinds of rewards — each one designed to recognise the impact you're making.</p>
    </div>
    <div class="benefit-grid">
      <div class="benefit reveal d1">
        <h3>Grow as a leader</h3>
        <p>Sharpen your edge in exclusive sessions with the analysts, veterans, and Zycus leaders shaping the field.</p>
      </div>
      <div class="benefit reveal d2">
        <h3>Build your network</h3>
        <p>Earn complimentary passes to industry-recognised events — and the peers who attend them.</p>
      </div>
      <div class="benefit reveal d3">
        <h3>Get more from Zycus</h3>
        <p>Redeem points for complimentary access to a host of services across the Zycus suite.</p>
      </div>
      <div class="benefit reveal d4">
        <h3>Shape what's next</h3>
        <p>Take an invite-only seat on the Customer Advisory Board or Procurement AI Council, where your voice helps shape what comes next.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ REDEEM ============ -->
<section id="redeem">
  <div class="wrap">
    <div class="sec-head reveal">
      <div class="eyebrow">How to Redeem</div>
      <h2>Claiming your <span style="color: #0e2356;">rewards</span></h2>
      <p>Redeeming your points is a guided, personal process — your Zycus team handles the tracking, so you can focus on taking part.</p>
    </div>
    <div class="redeem-grid">
      <div class="redeem-card reveal d1">
        <div class="rn">1</div>
        <h3>Check your balance</h3>
        <p>Request an updated points statement from your Key Account Manager or the Praemia team at any time.</p>
      </div>
      <div class="redeem-card reveal d2">
        <div class="rn">2</div>
        <h3>Choose a benefit</h3>
        <p>Pick the reward that's right for you — from leadership development and event access to service credits and an elevated seat at the table.</p>
      </div>
      <div class="redeem-card reveal d3">
        <div class="rn">3</div>
        <h3>Raise a redemption request</h3>
        <p>Share your choice with your Key Account Manager or write to the Praemia team to initiate redemption.</p>
      </div>
      <div class="redeem-card reveal d4">
        <div class="rn">4</div>
        <h3>Enjoy your reward</h3>
        <p>Once confirmed, your points are adjusted and your benefit is arranged by the Zycus team.</p>
      </div>
    </div>
    <div class="redeem-note reveal" style="color:#ffffff;">
      <strong>Good to know:</strong> Your Praemia points balance is maintained centrally by Zycus and kept up to date as you complete activities. For your current balance, redemption options, or any question about a specific reward, your Key Account Manager and the Praemia team are your direct point of contact — just reach out at <a href="mailto:customer_mktg@zycus.com" style="color: #ffffff;">customer_mktg@zycus.com</a>.
    </div>
  </div>
</section>

<!-- ============ INTEREST FORM ============ -->
<section class="form-section" id="interest">
  <span class="chev-deco"></span>
  <div class="wrap">
    <div class="form-shell">
      <div class="form-intro reveal">
        <div class="eyebrow" style="color: #00f3ff;">Join Us</div>
        <h2 style="color: #ffffff;">Tell us where <span class="accent" style="color: #00f3ff;">you'd like to start</span></h2>
        <p style="color: #ffffff;">Pick the areas that interest you most. Your Key Account Manager and the Praemia team will follow up with the details, timelines, and next steps — and welcome you in.</p>
        <p class="form-note" style="color: #ffffff;">Choose as many as you like — there's no commitment at this stage. We'll simply get in touch to help you get started.</p>
      </div>

      <div class="form-card reveal d2">
        <div id="praemiaForm">
          <h3>Count me in</h3>
          <p class="card-sub">A minute is all it takes — we'll take it from there.</p>
          <?php echo do_shortcode('[gravityform id="454" title="false" description="false" ajax="true"]'); ?>
         
         
        </div>

        
      </div>
    </div>
  </div>
</section>

<!-- ============ CONTACT ============ -->
<section class="contact">
  <div class="wrap">
    <div class="reveal">
      <h2>Questions About <span style="color: #0e2356;">Praemia?</span></h2>
      <p>Your Key Account Manager and the Praemia team are always happy to help — with points, activities, redemptions, or anything else.</p>
      <a href="mailto:customer_mktg@zycus.com?subject=Praemia%20Rewards%20Program%20%E2%80%94%20Query" class="btn btn-gold">Connect With Us</a>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer>
  <div class="wrap">
    <div class="brand">
      <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 9h22l-6 6H6V9z" fill="#E3C766"/>
        <path d="M12 17h22l-6 6H12v-6z" fill="#FFFFFF"/>
        <path d="M6 25h22l-6 6H6v-6z" fill="#00C7B1"/>
        <path d="M30 6l5 4-5 4V6z" fill="#E3C766"/>
      </svg>
      <span class="brand-text">ZYCUS<span>PRAEMIA</span></span>
    </div>
    <div>Praemia Rewards Program &mdash; exclusively for Zycus customers.</div>
    <div>&copy; 2026 Zycus Inc. All rights reserved.</div>
  </div>
</footer>

<script>
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
  },{threshold:.12});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));

  /* In-page anchor navigation — handled via JS so it works reliably
     in every environment, including sandboxed preview iframes. */
  document.querySelectorAll('a[href^="#"]').forEach(link=>{
    link.addEventListener('click', function(e){
      const id = this.getAttribute('href').slice(1);
      const target = id ? document.getElementById(id) : null;
      if(target){
        e.preventDefault();
        const top = target.getBoundingClientRect().top + window.pageYOffset - 60;
        window.scrollTo({top: top, behavior:'smooth'});
      }
    });
  });

  /* multi-select activities dropdown */
  (function(){
    const multi = document.getElementById('activitiesMulti');
    if(!multi) return;
    const trigger = document.getElementById('multiTrigger');
    const label = document.getElementById('multiLabel');
    const boxes = multi.querySelectorAll('.multi-panel input[type=checkbox]');

    trigger.addEventListener('click', function(e){
      e.stopPropagation();
      const open = multi.classList.toggle('open');
      trigger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    boxes.forEach(box=>{
      box.addEventListener('change', function(){
        const n = [...boxes].filter(b=>b.checked).length;
        if(n === 0){
          label.textContent = 'Select one or more…';
          label.classList.remove('has-selection');
        } else {
          label.textContent = n === 1 ? '1 activity selected' : n + ' activities selected';
          label.classList.add('has-selection');
        }
      });
    });

    /* close when clicking outside */
    document.addEventListener('click', function(e){
      if(!multi.contains(e.target)) {
        multi.classList.remove('open');
        trigger.setAttribute('aria-expanded','false');
      }
    });
  })();

  function submitPraemia(){
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const company = document.getElementById('company').value.trim();
    if(!name || !email || !company){
      alert('Please fill in your name, corporate email, and company.');
      return;
    }
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
      alert('Please enter a valid email address.');
      return;
    }
    /* TODO: collect selected activities and POST all values to your CRM / form endpoint */
    /* const interests = [...document.querySelectorAll('.multi-panel input:checked')].map(c=>c.value); */
    document.getElementById('praemiaForm').style.display = 'none';
    document.getElementById('formSuccess').classList.add('show');
    window.scrollTo({top: document.getElementById('interest').offsetTop - 60, behavior:'smooth'});
  }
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