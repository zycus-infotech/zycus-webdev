<?php
/*
Template Name: Praemia Rewards Program
Description: Praemia Rewards Program page
*/
// get_header();

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Praemia Rewards Program | Zycus</title>
<meta name="description" content="The Zycus Praemia Rewards Program — an exclusive initiative for Zycus customers to showcase their procurement achievements, guide peers, and emerge as Agentic Procurement Ambassadors.">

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

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
  :root{
      --black: #333;
    --navy-deep:#001d5e;
    --navy:#0036B0;
    --navy-dark:#0036B0;
    --gold:#00f3ff;
    --gold-light:#00f3ff;
    --gold-pale:#FBF4DD;
    --teal:#00C7B1;
    --blue-pale:#F5F9FF;
    --blue-light:#EBF3FF;
    --white:#FFFFFF;
    --text:#0D1B3E;
    --text2:#3A4A6B;
    --muted:#7A8BAA;
    --border:#D0E0F5;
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
  h1,h2,h3,h4{font-family:'Inter',sans-serif;color:var(--navy);line-height:1.2;}
  a{color:var(--navy);text-decoration:none;}
  .wrap{max-width:1180px;margin:0 auto;padding:0 clamp(1.2rem,4vw,2.5rem);}

  /* ---------- decorative chevron motif ---------- */
  .chevron{position:absolute;width:0;height:0;pointer-events:none;}

  /* ---------- top bar ---------- */
  .topbar{
    background:var(--navy-deep);
    padding:.85rem 0;
    position: sticky;
    top: 0;
    z-index:50;
  }
  .topbar .wrap{display:flex;align-items:center;justify-content:space-between;}
  .brand{display:flex;align-items:center;gap:.7rem;}
  .brand-mark{
    width:34px;height:34px;flex-shrink:0;
  }
  .brand-text{
    font-family:'Inter',sans-serif;
    color:var(--white);
    font-weight:800;
    letter-spacing:.04em;
    font-size:1.05rem;
    line-height:1;
  }
  .brand-text span{display:block;color:var(--gold-light);font-weight:700;font-size:.78rem;letter-spacing:.22em;}
  .topbar-link{
    color:rgba(255,255,255,.7);
    font-size:.82rem;
    font-weight:600;
    letter-spacing:.04em;
  }
  .topbar-link:hover{color:var(--gold-light);}

  /* ---------- hero ---------- */
  .hero{
    position:relative;
    background:linear-gradient(135deg,#012065  100%,var(--navy-dark) 55%,var(--navy) 100%);
    color:var(--white);
    overflow:hidden;
    padding:clamp(3.5rem,9vw,6.5rem) 0 clamp(4rem,10vw,7rem);
  }
  .hero::before{
    content:'';position:absolute;inset:0;
    background-image:radial-gradient(circle,rgba(255,255,255,.06) 1px,transparent 1px);
    background-size:30px 30px;
  }
  /* gold chevrons echoing the brochure */
  .hero-chev{
    position:absolute;
    border-style:solid;
    border-color:transparent transparent transparent var(--gold);
    opacity:.85;
  }
  .hero-chev.c3{
    bottom:-30px;left:-60px;
    border-width:110px 0 110px 110px;
    border-color:transparent transparent transparent var(--gold);
    opacity:.13;
  }
  .hero .wrap{position:relative;z-index:2;}
  /* speaker-on-stage photo, right side — swap the URL in the HTML for the real asset */
  .hero-photo{
    position:absolute;top:0;right:0;bottom:0;
    width:60%;
    background-size:cover;
    background-position:62% center;
    z-index:0;
    /* fade the actual image pixels to transparent on the left + bottom,
       so the photo dissolves into the navy with no hard edge */
    -webkit-mask-image:
      linear-gradient(90deg, transparent 0%, rgba(0,0,0,.35) 22%, #000 55%),
      linear-gradient(0deg, transparent 0%, #000 30%);
    -webkit-mask-composite:source-in;
    mask-image:
      linear-gradient(90deg, transparent 0%, rgba(0,0,0,.35) 22%, #000 55%),
      linear-gradient(0deg, transparent 0%, #000 30%);
    mask-composite:intersect;
  }
  /* navy tint over the photo so it sits in the brand palette and text stays clear */
  .hero-photo::after{
    content:'';position:absolute;inset:0;
    background:
      linear-gradient(90deg, var(--navy-deep) 0%, rgba(0,54,176,.55) 30%, rgba(0,54,176,.12) 70%, rgba(0,54,176,0) 100%),
      linear-gradient(0deg, rgba(0,54,176,.5) 0%, rgba(0,54,176,0) 38%);
  }
  .hero-content{max-width:60%;}
  .eyebrow{
    font-family:'Inter',sans-serif;
    font-size:clamp(.62rem,1vw,.74rem);
    font-weight:700;
    letter-spacing:.32em;
    text-transform:uppercase;
    color:var(--gold-light);
    display:flex;align-items:center;gap:.7rem;
    margin-bottom:1.4rem;
  }
  .eyebrow::before{
    content:'';width:26px;height:2px;background:var(--gold);flex-shrink:0;
  }
  .hero h1{
    color:var(--white);
    font-weight:700;
    font-size:clamp(2.1rem,5vw,3.8rem);
    letter-spacing:-.01em;
    max-width:20ch;
  }
  .hero h1 .gold{color:var(--gold-light);display:block;}
  .hero-sub{
    font-weight:300;
    font-size:clamp(1rem,1.7vw,1.22rem);
    color:rgba(255,255,255,.82);
    max-width:54ch;
    margin:1.5rem 0 2.3rem;
  }
  .btn{
    font-family:'Inter',sans-serif;
    font-weight:700;
    font-size:.92rem;
    letter-spacing:.02em;
    padding:.95rem 2.1rem;
    border-radius:40px;
    cursor:pointer;
    border:2px solid transparent;
    transition:transform .18s ease,box-shadow .18s ease,background .18s ease,color .18s ease;
    display:inline-block;
  }
  .btn-gold{
    background:var(--gold);
    color:var(--navy-deep);
    box-shadow:0 10px 26px -8px rgba(2,250,244,.6);
  }
  .btn-gold:hover{transform:translateY(-2px);background:var(--gold-light);box-shadow:0 14px 30px -8px rgba(2,250,244,.7);}
  .btn-ghost{
    background:transparent;
    color:var(--white);
    border-color:rgba(255,255,255,.5);
  }
  .btn-ghost:hover{border-color:var(--gold-light);color:var(--gold-light);transform:translateY(-2px);}
  .btn-navy{
    background:var(--navy);
    color:var(--white);
    box-shadow:0 10px 26px -8px rgba(0,54,176,.5);
  }
  .btn-navy:hover{transform:translateY(-2px);background:var(--navy-dark);}

  /* ---------- section shell ---------- */
  section{padding:clamp(3.2rem,7vw,5.5rem) 0;}
  .sec-head{max-width:60ch;margin-bottom:clamp(2rem,4vw,3rem);}
  .sec-head .eyebrow{color:var(--black);}
  .sec-head .eyebrow::before{background:var(--black);}
  .sec-head h2{
    font-size:clamp(1.7rem,3.2vw,2.5rem);
    font-weight:800;
    margin:.5rem 0 .8rem;
  }
  .sec-head h2 .accent{color:#001d5e;}
  /* explicit two-line headline: each line sits on its own row and never wraps internally */
  .sec-head h2 .h2-line{display:block;white-space:nowrap;}
  .sec-head h2 .h2-line.gold-line{color:#001d5e;}
  .sec-head p{font-size:clamp(.98rem,1.4vw,1.08rem);}

  /* ---------- two-step ENGAGE / AVAIL ---------- */
  .steps{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(260px,1fr));
    gap:1.4rem;
  }
  .step{
    position:relative;
    background:var(--blue-pale);
    border:1px solid var(--border);
    border-top:4px solid var(--gold);
    border-radius:14px;
    padding:2rem 1.8rem;
    overflow:hidden;
  }
  .step-num{
    font-family:'Inter',sans-serif;
    font-weight:900;
    font-size:3.4rem;
    color:var(--blue-light);
    line-height:1;
    position:absolute;
    top:.6rem;right:1.1rem;
  }
  .step h3{
    font-size:1.15rem;font-weight:800;text-transform:uppercase;
    letter-spacing:.06em;color:var(--navy);margin-bottom:.5rem;
    position:relative;z-index:2;
  }
  .step p{position:relative;z-index:2;font-size:.96rem;}

  /* ---------- four pillars ---------- */
  .pillars{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:1.3rem;
  }
  .pillar{
    background:var(--white);
    border:1px solid var(--border);
    border-radius:14px;
    padding:1.8rem 1.6rem;
    transition:transform .2s ease,box-shadow .2s ease,border-color .2s ease;
  }
  .pillar:hover{transform:translateY(-5px);box-shadow:0 18px 38px -16px rgba(0,54,176,.28);border-color:var(--gold);}
  .pillar-icon{
    width:46px;height:46px;border-radius:11px;
    background:var(--navy-deep);
    display:flex;align-items:center;justify-content:center;
    margin-bottom:1.1rem;
  }
  .pillar-icon svg{width:24px;height:24px;}
  .pillar h3{font-size:1.05rem;font-weight:800;margin-bottom:.45rem;}
  .pillar p{font-size:.92rem;}
  .pillar .tag{
    font-family:'Inter',sans-serif;
    font-size:.62rem;font-weight:700;letter-spacing:.16em;
    text-transform:uppercase;color:var(--black);
    display:block;margin-bottom:.55rem;
  }

  /* ---------- benefits band ---------- */
  .benefits-band{
    background:linear-gradient(135deg,var(--navy-deep) 0%,var(--navy) 100%);
    position:relative;overflow:hidden;
  }
  .benefits-band::before{
    content:'';position:absolute;inset:0;
    background-image:radial-gradient(circle,rgba(255,255,255,.05) 1px,transparent 1px);
    background-size:28px 28px;
  }
  .benefits-band .chev-deco{
    position:absolute;top:50%;left:-80px;transform:translateY(-50%);
    border-style:solid;border-width:120px 0 120px 120px;
    border-color:transparent transparent transparent var(--gold);
    opacity:.1;
  }
  .benefits-band .wrap{position:relative;z-index:2;}
  .benefits-band .sec-head h2{color:var(--white);}
  .benefits-band .sec-head p{color:rgba(255,255,255,.78);}
  .benefits-band .eyebrow{color:var(--gold-light);}
  .benefits-band .eyebrow::before{background:var(--gold);}
  .benefit-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:1.2rem;
  }
  .benefit{
    background:rgba(255,255,255,.05);
    border:1px solid rgba(255,255,255,.12);
    border-left:3px solid var(--gold);
    border-radius:12px;
    padding:1.5rem 1.4rem;
    backdrop-filter:blur(2px);
  }
  .benefit h3{color:var(--white);font-size:1rem;font-weight:700;margin-bottom:.4rem;}
  .benefit p{color:rgba(255,255,255,.72);font-size:.88rem;line-height:1.6;}

  /* ---------- punchline band ---------- */
  .punchline{
    background:var(--navy-deep);
    position:relative;overflow:hidden;text-align:center;
    border-bottom:3px solid var(--gold);
    padding-top:clamp(3.4rem,7vw,5.5rem);
    padding-bottom:clamp(3.4rem,7vw,5.5rem);
  }
  .punchline::before{
    content:'';position:absolute;inset:0;
    background-image:radial-gradient(circle,rgba(2,250,244,.07) 1px,transparent 1px);
    background-size:26px 26px;
  }
  /* faint gold quote-mark watermark for a distinct "quote moment" feel */
  .punchline::after{
    content:'\201C';
    position:absolute;top:0.5rem;left:50%;transform:translateX(-50%);
    font-family:'Inter',sans-serif;font-weight:900;
    font-size:11rem;line-height:1;color:var(--gold);opacity:.08;
    pointer-events:none;
  }
  .punchline .wrap{position:relative;z-index:2;}
  .punchline h2{
    color:var(--white);font-weight:800;
    font-size:clamp(1.5rem,3.4vw,2.5rem);line-height:1.3;
    max-width:34ch;margin:0 auto .9rem;
  }
  .punchline h2 .gold{color:var(--gold-light);display:block;}
  .punchline p{
    color:rgba(255,255,255,.8);font-size:clamp(.96rem,1.4vw,1.08rem);
    max-width:52ch;margin:0 auto;
  }

  /* ---------- FAQ ---------- */
  .faq-list{max-width:46rem;margin:0 auto;}
  .faq-item{
    border:1px solid var(--border);border-radius:11px;
    background:var(--white);margin-bottom:.7rem;overflow:hidden;
  }
  .faq-q{
    width:100%;text-align:left;cursor:pointer;
    background:none;border:none;
    font-family:'Inter',sans-serif;font-weight:700;
    font-size:clamp(.95rem,1.4vw,1.05rem);color:var(--navy);
    padding:1.05rem 1.3rem;
    display:flex;align-items:center;justify-content:space-between;gap:1rem;
  }
  .faq-q:hover{color:#001d5e;}
  .faq-q .faq-chevron{
    flex-shrink:0;width:18px;height:18px;
    transition:transform .25s ease;
  }
  .faq-item.open .faq-q .faq-chevron{transform:rotate(180deg);}
  .faq-a{
    max-height:0;overflow:hidden;
    transition:max-height .3s ease;
  }
  .faq-item.open .faq-a{max-height:240px;}
  .faq-a p{
    padding:0 1.3rem 1.15rem;font-size:.95rem;color:var(--text2);margin:0;
  }

  /* ---------- interest form ---------- */
  .form-section{background:#f5f9ff;position:relative;overflow:hidden;}
  .form-section .chev-deco{
    position:absolute;bottom:-90px;right:-70px;
    border-style:solid;border-width:140px 0 140px 140px;
    border-color:transparent transparent transparent var(--gold);
    opacity:.16;
  }
  .form-shell{
    display:grid;
    grid-template-columns:1fr 1.05fr;
    gap:clamp(2rem,5vw,4rem);
    align-items:start;
    position:relative;z-index:2;
  }
  .form-intro .eyebrow{color:var(--black);}
  .form-intro .eyebrow::before{background:var(--black);}
  .form-intro h2{font-size:clamp(1.6rem,3.2vw,2.5rem);font-weight:800;margin:.5rem 0 .9rem;}
  .form-intro h2 .accent{color:#001d5e;}
  .form-intro p{font-size:1rem;margin-bottom:1.3rem;}
  .form-note{
    font-size:.86rem;color:var(--muted);
    border-left:3px solid var(--gold);padding-left:.9rem;
  }
  .form-card{
    background:var(--white);
    border:1px solid var(--border);
    border-radius:16px;
    padding:clamp(1.6rem,3vw,2.4rem);
    box-shadow:0 22px 50px -22px rgba(0,54,176,.3);
  }
  .form-card h3{font-size:1.2rem;font-weight:800;margin-bottom:.3rem;}
  .form-card .card-sub{font-size:.88rem;color:var(--muted);margin-bottom:1.4rem;}
  .field{margin-bottom:1.05rem;}
  .field label{
    display:block;font-family:'Inter',sans-serif;
    font-size:.72rem;font-weight:700;letter-spacing:.08em;
    text-transform:uppercase;color:var(--navy);margin-bottom:.4rem;
  }
  .field input,.field select,.field textarea{
    width:100%;
    font-family:'Inter',sans-serif;
    font-size:.95rem;
    color:var(--text);
    padding:.78rem .95rem;
    border:1.5px solid var(--border);
    border-radius:10px;
    background:var(--blue-pale);
    transition:border-color .18s ease,box-shadow .18s ease,background .18s ease;
  }
  .field input:focus,.field select:focus,.field textarea:focus{
    outline:none;border-color:var(--gold);background:var(--white);
    box-shadow:0 0 0 3px rgba(2,250,244,.16);
  }
  .field textarea{resize:vertical;min-height:84px;}
  .field-row{display:grid;grid-template-columns:1fr 1fr;gap:.9rem;}
  .form-card .btn{width:100%;text-align:center;margin-top:.4rem;}
  .form-consent{
    display:flex;align-items:flex-start;gap:.6rem;
    font-size:.84rem;color:var(--text2);margin:.2rem 0 1rem;
  }
  .form-consent input{width:auto;flex-shrink:0;margin-top:.15rem;accent-color:var(--gold);}
  .form-success{
    display:none;
    text-align:center;
    padding:2rem 1rem;
  }
  .form-success.show{display:block;}
  .form-success .check{
    width:60px;height:60px;border-radius:50%;
    background:var(--gold);margin:0 auto 1.1rem;
    display:flex;align-items:center;justify-content:center;
  }
  .form-success h3{margin-bottom:.5rem;}
  .form-success p{font-size:.95rem;}

  /* ---------- footer ---------- */
  footer{
    background:var(--navy-deep);
    color:rgba(255,255,255,.65);
    padding:2.4rem 0;
    font-size:.84rem;
  }
  footer .wrap{
    display:flex;flex-wrap:wrap;gap:1rem;
    align-items:center;justify-content:space-between;
  }
  footer .brand-text{font-size:.95rem;}
  footer a{color:var(--gold-light);font-weight:600;}

  /* ---------- reveal animation ---------- */
  .reveal{opacity:0;transform:translateY(26px);transition:opacity .7s ease,transform .7s cubic-bezier(.22,1,.36,1);}
  .reveal.in{opacity:1;transform:none;}
  .d1{transition-delay:.08s;}
  .d2{transition-delay:.16s;}
  .d3{transition-delay:.24s;}
  .d4{transition-delay:.32s;}

  @media (max-width:760px){
    .topbar-link{display:none;}
    .hero h1{font-size:clamp(2rem,9vw,2.8rem);}
    .form-shell{grid-template-columns:1fr;}
    .hero-photo{display:none;}
    .hero-content{max-width:100%;}
    /* let headline lines wrap on small screens rather than overflow */
    .sec-head h2 .h2-line{white-space:normal;}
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
  /*grid-column:1 / -1;*/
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
  border:2px solid var(--navy-deep);
  color: var(--navy-deep);
  background:#fff;
  /*box-shadow:0 10px 26px -8px rgba(2,250,244,.6);*/
  transition:transform .18s ease,box-shadow .18s ease,background .18s ease,color .18s ease;
  text-align:center;
}
.form-card .gform_wrapper .gform_button:hover,
.form-card .gform_wrapper input[type="submit"].gform_button:hover{
  transform:translateY(-2px);
  /*background:var(--gold-light);*/
  border:2px solid var(--navy-deep);
  color: #fff;
  background:var(--navy-deep);
  /*box-shadow:0 14px 30px -8px rgba(2,250,244,.7);*/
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
    <a class="brand" href="https://www.zycus.com" aria-label="Zycus home">
      <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 9h22l-6 6H6V9z" fill="#02faf4"/>
        <path d="M12 17h22l-6 6H12v-6z" fill="#FFFFFF"/>
        <path d="M6 25h22l-6 6H6v-6z" fill="#00C7B1"/>
        <path d="M30 6l5 4-5 4V6z" fill="#02faf4"/>
      </svg>
      <span class="brand-text">ZYCUS<span>PRAEMIA</span></span>
    </a>
    <a class="topbar-link" href="https://www.zycus.com">&larr; Back to zycus.com</a>
  </div>
</div>

<!-- ============ HERO ============ -->
<header class="hero">
  <span class="hero-chev c3"></span>
  <!-- speaker-on-stage photo. hero photo is embedded inline as a data URI (self-contained, no external file needed);
       keep it landscape, subject roughly centred, ~1600px+ wide for sharpness. -->
<div class="hero-photo" style="background-image:url(https://media.zycus.com/wp-content/uploads/2026/05/15133947/download.jpg);"></div>
  <div class="wrap">
    <div class="hero-content">
      <h1 class="reveal d1">The Praemia<span class="gold">Rewards Program</span></h1>
      <p class="hero-sub reveal d2">You're already shaping the future of procurement. Praemia is where that work gets seen, shared, and recognised — and where you step forward, alongside your peers, as an <strong style="color:#02faf4;font-weight:600;">Agentic Procurement Ambassador</strong>.</p>
    </div>
  </div>
</header>

<!-- ============ FOUR PILLARS ============ -->
<section style="background:var(--blue-pale);">
  <div class="wrap">
    <div class="sec-head reveal">
      <div class="eyebrow">Ways to Participate</div>
      <h2><span class="h2-line">Whatever your style,</span><span class="h2-line gold-line">there's a way in for you</span></h2>
      <p>Whether you love the stage, the written word, or shaping ideas behind the scenes — the way you contribute is yours to choose. Start anywhere, at your own pace.</p>
    </div>
    <div class="pillars">
      <div class="pillar reveal d1">
        <div class="pillar-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2l2.4 4.9 5.4.8-3.9 3.8.9 5.4L12 19.3 7.2 16.7l.9-5.4L4.2 7.5l5.4-.8L12 2z" stroke="#fff" stroke-width="1.6" stroke-linejoin="round"/></svg>
        </div>
        <span class="tag">Procurement Evangelism</span>
        <h3>Shape how the industry thinks</h3>
        <p>Share your vision for procurement, and help the peers coming up behind you find their footing.</p>
      </div>
      <div class="pillar reveal d2">
        <div class="pillar-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4 18V7a2 2 0 012-2h12a2 2 0 012 2v11M4 18h16M4 18l-1 3h18l-1-3M9 11l2 2 4-4" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <span class="tag">Thought Leadership</span>
        <h3>Tell the story only you can</h3>
        <p>Your transformation journey is worth sharing — and it just might be the spark for someone else's.</p>
      </div>
      <div class="pillar reveal d3">
        <div class="pillar-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6M12 9a3 3 0 100 6 3 3 0 000-6z" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <span class="tag">Forward-looking Innovation</span>
        <h3>Help build what comes next</h3>
        <p>Tell us what you need, and watch your ideas shape where the procurement suite goes from here.</p>
      </div>
      <div class="pillar reveal d4">
        <div class="pillar-icon">
          <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 11a3 3 0 100-6 3 3 0 000 6zM3 19v-1a4 4 0 014-4h4a4 4 0 014 4v1M16 5.5a3 3 0 010 5.8M19 19v-1a4 4 0 00-3-3.9" stroke="#fff" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
        <span class="tag">Community Connect</span>
        <h3>Be heard where it matters</h3>
        <p>Take the stage at Zycus and industry events, and bring the insights only your experience can offer.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ PUNCHLINE ============ -->
<section class="punchline">
  <div class="wrap">
    <h2 class="reveal">Influence isn't built alone.<span class="gold">It's built in good company.</span></h2>
    <p class="reveal d1">The best ideas in procurement rarely come from one desk. Bring yours, and you'll find a room full of people building right alongside you.</p>
  </div>
</section>

<!-- ============ BENEFITS BAND ============ -->
<section class="benefits-band">
  <span class="chev-deco"></span>
  <div class="wrap">
    <div class="sec-head reveal">
      <div class="eyebrow">Better, Together</div>
      <h2><span class="h2-line">Recognition that goes</span><span class="h2-line" style="color:var(--gold-light);">beyond the transaction</span></h2>
      <p>The more you share, the more you unlock — and the more the whole community moves forward with you.</p>
    </div>
    <div class="benefit-grid">
      <div class="benefit reveal d1">
        <h3>Grow as a leader</h3>
        <p>Sharpen your edge in exclusive sessions with the analysts, veterans, and Zycus leaders shaping the field.</p>
      </div>
      <div class="benefit reveal d2">
        <h3>Belong to a community</h3>
        <p>Take your place among the peers redefining procurement — and build the relationships that move careers.</p>
      </div>
      <div class="benefit reveal d3">
        <h3>Get rewarded for it</h3>
        <p>Your participation earns real rewards — complimentary access to services across the Zycus suite.</p>
      </div>
      <div class="benefit reveal d4">
        <h3>Shape what's next</h3>
        <p>Lend your voice where it counts — invite-only seats on the Customer Advisory Board and Procurement AI Council.</p>
      </div>
    </div>
  </div>
</section>

<!-- ============ FAQ ============ -->
<section>
  <div class="wrap">
    <div class="sec-head reveal" style="text-align:center;margin-left:auto;margin-right:auto;">
      <div class="eyebrow" style="justify-content:center;">Questions, Answered</div>
      <h2>In case you're <span class="accent">wondering</span></h2>
    </div>
    <div class="faq-list">
      <div class="faq-item reveal d1">
        <button class="faq-q" type="button">
          Who can join the Praemia program?
          <svg class="faq-chevron" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-a"><p>Praemia is exclusively for Zycus customers. If your organisation works with Zycus, there's a place for you here — we'd love to have you.</p></div>
      </div>
      <div class="faq-item reveal d2">
        <button class="faq-q" type="button">
          What if I've never done this before?
          <svg class="faq-chevron" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-a"><p>That's perfectly fine. Whether it's your first speaking engagement or your fiftieth, there's a way to take part that fits exactly where you are.</p></div>
      </div>
      <div class="faq-item reveal d3">
        <button class="faq-q" type="button">
          Is there a time commitment?
          <svg class="faq-chevron" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-a"><p>No set hours — just occasional opportunities based on your availability and interests. You choose what works for you.</p></div>
      </div>
      <div class="faq-item reveal d4">
        <button class="faq-q" type="button">
          What recognition do Ambassadors receive?
          <svg class="faq-chevron" viewBox="0 0 24 24" fill="none"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
        <div class="faq-a"><p>Your contribution is recognised and rewarded — across learning and development, events and engagement, service credits, and elevated status, including invite-only seats on the Customer Advisory Board and Procurement AI Council.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ INTEREST FORM ============ -->
<section class="form-section" id="interest">
  <span class="chev-deco"></span>
  <div class="wrap">
    <div class="form-shell">
      <div class="form-intro reveal">
        <div class="eyebrow">Interested?</div>
        <h2>Your journey to becoming an <span class="accent">Agentic Procurement Leader</span> begins here</h2>
        <p>Tell us a little about yourself and how you'd like to take part. The Zycus Customer Marketing team will be in touch with everything you need to get started — and welcome you into the community.</p>
        <p class="form-note">The Praemia Rewards Program is exclusively for Zycus customers. If you're exploring Zycus for the first time, we'd still love to hear from you.</p>
      </div>

      <div class="form-card reveal d2">
        <div id="praemiaForm">
          <h3>Join the program</h3>
          <p class="card-sub">A minute is all it takes — we'll take it from there.</p>
                  <?php echo do_shortcode('[gravityform id="451" title="false" description="false" ajax="true"]'); ?>

        </div>

        <div class="form-success" id="formSuccess">
          <div class="check">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="#0036B0" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </div>
          <h3>Welcome aboard!</h3>
          <p>Thanks for raising your hand. The Zycus Customer Marketing team will be in touch within 2 business days to welcome you and help you get started.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ============ FOOTER ============ -->
<footer>
  <div class="wrap">
    <div class="brand">
      <svg class="brand-mark" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 9h22l-6 6H6V9z" fill="#02faf4"/>
        <path d="M12 17h22l-6 6H12v-6z" fill="#FFFFFF"/>
        <path d="M6 25h22l-6 6H6v-6z" fill="#00C7B1"/>
        <path d="M30 6l5 4-5 4V6z" fill="#02faf4"/>
      </svg>
      <span class="brand-text">ZYCUS<span>PRAEMIA</span></span>
    </div>
    <div>Questions? Write to us at <a href="mailto:customer_mktg@zycus.com">customer_mktg@zycus.com</a></div>
    <div>&copy; 2026 Zycus Inc. All rights reserved.</div>
  </div>
</footer>

<script>
  /* scroll reveal */
  const io = new IntersectionObserver((entries)=>{
    entries.forEach(e=>{ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
  },{threshold:.14});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));

  /* FAQ accordion */
  document.querySelectorAll('.faq-q').forEach(btn=>{
    btn.addEventListener('click', function(){
      this.parentElement.classList.toggle('open');
    });
  });

  /* interest form — client-side only; wire to a real endpoint on integration */
  function submitPraemia(){
    const fname = document.getElementById('fname').value.trim();
    const lname = document.getElementById('lname').value.trim();
    const email = document.getElementById('email').value.trim();
    const company = document.getElementById('company').value.trim();
    const consent = document.getElementById('consent').checked;
    if(!fname || !lname || !email || !company){
      alert('Please fill in your name, corporate email, and company.');
      return;
    }
    if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){
      alert('Please enter a valid email address.');
      return;
    }
    if(!consent){
      alert('Please confirm you would like to join the Praemia program.');
      return;
    }
    /* TODO: POST these values to your CRM / form endpoint — use the SAME endpoint as the customer page */
    document.getElementById('praemiaForm').style.display = 'none';
    document.getElementById('formSuccess').classList.add('show');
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