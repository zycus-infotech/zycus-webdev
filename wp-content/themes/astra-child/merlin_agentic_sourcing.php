<?php
/*
Template Name: Merlin Agentic Sourcing
Description: Custom page template for Merlin Agentic Sourcing
*/
get_header(); // This includes the header.php file
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Merlin Agentic Sourcing — Zycus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
  :root{
    /* Zycus brand */
    --navy:#001a5e;
    --navy-2:#0a2470;
    --blue:#0036B0;
    --blue-mid:#2461db;
    --blue-light:#3a72e8;
    --teal:#00f3ff;
    --teal-dark:#00A896;
    --teal-soft:rgba(21,193,159,0.12);
    --teal-lt:#E0FAF7;
    --teal-pale:#F2FDFB;
    --blue-pale:#F5F9FF;
    --ink:#0B1220;
    --ink-2:#1A2338;
    --paper:#FAFAF7;
    --paper-2:#F2F1EB;
    --line:rgba(11,18,32,0.10);
    --line-strong:rgba(11,18,32,0.20);
    --muted:#5B6478;
    --border-2:#D0E0F5;

    /* Brand gradients (replace black bgs) */
    --grad-brand:linear-gradient(135deg,#001a5e 0%,#0036B0 55%,#2461db 100%);
    --grad-brand-soft:linear-gradient(135deg,#001a5e 0%,#0a2470 60%,#0036B0 100%);
  }
  *{box-sizing:border-box;margin:0;padding:0}
  html{scroll-behavior:smooth}
  body{
    font-family:'Inter', system-ui, sans-serif;
    background:var(--paper);
    color:var(--ink);
    line-height:1.5;
    -webkit-font-smoothing:antialiased;
    overflow-x:hidden;
  }
  /* Replaces serif italic accent — now Inter italic, brand-blue */
  .serif{font-family:'Inter', system-ui, sans-serif;font-style:normal;font-weight:400}
  .container{max-width:1240px;margin:0 auto;padding:0 32px}
  .container-narrow{max-width:980px;margin:0 auto;padding:0 32px}

  /* NAV */
  nav.top{
    position:fixed;top:0;left:0;right:0;z-index:100;
    padding:14px 32px;
    display:flex;align-items:center;justify-content:space-between;
    background:rgba(255,255,255,0.78);
    backdrop-filter:blur(16px);
    -webkit-backdrop-filter:blur(16px);
    border-bottom:1px solid var(--line);
  }
  
  .logo-img{height:32px;width:auto;display:block}
  .nav-links{display:flex;gap:32px;align-items:center}
  .nav-links a{color:var(--ink-2);text-decoration:none;font-size:14px;font-weight:500}
  .nav-cta{background:#ffffff00;color:#001a5e;padding:12px 20px;border-radius:999px;border: 2px solid #0036b0;font-size:15px;font-weight:600;text-decoration:none;transition:transform .2s ease, background .2s ease}
  .nav-cta:hover{transform:translateY(-1px);background:var(--blue); color:white}

  /* HERO — premium brand-wash gradient (matches Use Cases Hub) */
  section.hero{
    min-height:100vh;padding:130px 0 80px;
    display:flex;flex-direction:column;justify-content:center;
    position:relative;
    background: linear-gradient(110deg, #ffffff 0%, #ffffff 35%, #f4faf9 60%, #d8efeb 85%, #b8e3dc 100%);
    overflow:hidden;
  }
  /* Soft blue glow radiating from the top-left corner */
  section.hero::before{
    content:'';
    position:absolute;
    top:-30%; left:-10%;
    width:55%; height:160%;
    background: radial-gradient(circle, rgba(36,97,219,0.05) 0%, transparent 60%);
    pointer-events:none;
    z-index:0;
  }
  /* Soft teal glow from bottom-right + dotted texture overlay */
  section.hero::after{
    content:'';
    position:absolute;
    inset:0;
    background:
      radial-gradient(ellipse at 92% 105%, rgba(0,196,204,0.28) 0%, transparent 55%),
      radial-gradient(circle, rgba(0,54,176,0.12) 1px, transparent 1.5px);
    background-size: auto, 14px 14px;
    pointer-events:none;
    z-index:0;
  }
  /* Make sure hero content sits above the glow layers */
  .hero .container{position:relative;z-index:2}

  .hero-grid{
    display:grid;
    grid-template-columns:minmax(0,1fr) minmax(0,1.05fr);
    gap:56px;
    align-items:center;
  }
  h1, .entry-content h1, h2, .entry-content h2, h3, .entry-content h3, h4, .entry-content h4, h5, .entry-content h5, h6, .entry-content h6 {
        text-transform: inherit;
}
.elementor-kit-24369 h2 {
    text-transform: inherit;
}
  .hero-copy{display:flex;flex-direction:column;align-items:flex-start}
  .eyebrow{
    display:inline-flex;align-items:center;gap:8px;
    font-size:12px;font-weight:600;letter-spacing:0.08em;
    text-transform:uppercase;color:var(--ink-2);
    padding:6px 14px;border:1px solid rgba(0,243,255,0.30);border-radius:999px;
    background:rgba(255,255,255,0.85);width:fit-content;
    backdrop-filter:blur(8px);
  }
  .eyebrow .dot{width:6px;height:6px;border-radius:50%;background:var(--teal);box-shadow:0 0 0 3px var(--teal-soft)}
  .hero h1{
    font-size:56px;font-weight:500;
    letter-spacing:-0.035em;line-height:1.0;
    margin:24px 0 24px; color: #0e2356;
  }
  .hero h1 .accent{font-weight:500;font-style:italic;color:var(--blue)}
  .hero .sub{font-size:clamp(15px,1.05vw,17px);color:var(--muted);line-height:1.6}
  .hero .cta-row{margin-top:32px;display:flex;gap:12px;flex-wrap:wrap}
  .hero .btn{padding:14px 24px;font-size:14px}
  .btn{display:inline-flex;align-items:center;gap:8px;padding:16px 28px;border-radius:999px;font-size:15px;font-weight:600;text-decoration:none;transition:transform .2s ease, box-shadow .2s ease, background .2s ease}
  .btn-primary{background: #ffffff; color: #001a5e; border: 2px solid #001a5e}
  .btn-primary:hover{transform:translateY(-1px);background:var(--blue);box-shadow:0 12px 30px -10px rgba(0,26,94,0.45);color: #ffffff}
  .btn-secondary{background:transparent;color:var(--ink);border:2px solid #0036b0}
  .btn-secondary:hover{background:#0036b0;    color: white}
  .btn-arrow{transition:transform .2s ease}
  .btn:hover .btn-arrow{transform:translateX(3px)}

  /* HERO ANIMATED MOCKUP */
  .hero-image{margin-top:0;position:relative;width:100%}
  .hero-anim{
    position:relative;background:#fff;
    border:1px solid var(--border-2);border-radius:18px;
    overflow:hidden;
    box-shadow:0 1px 2px rgba(0,26,94,0.04),0 10px 40px rgba(0,26,94,0.08),0 30px 80px rgba(0,26,94,0.10);
    display:grid;grid-template-columns:200px 1fr;min-height:520px;
  }
  .hero-anim::before{content:'';position:absolute;top:0;left:0;right:0;height:44px;background:var(--paper);border-bottom:1px solid var(--line);z-index:1}
  .hero-chrome{position:absolute;top:14px;left:16px;display:flex;gap:6px;z-index:2}
  .hero-chrome span{width:11px;height:11px;border-radius:50%}
  .hero-chrome span:nth-child(1){background:#FFBAB5}
  .hero-chrome span:nth-child(2){background:#FFE0A8}
  .hero-chrome span:nth-child(3){background:#B8E8C8}
  .hero-app-label{position:absolute;top:12px;left:50%;transform:translateX(-50%);font-size:12px;font-weight:500;color:var(--ink-2);z-index:2;display:flex;align-items:center;gap:8px;white-space:nowrap}
  .hero-app-label::before{content:'';width:16px;height:16px;background:linear-gradient(135deg,var(--navy),var(--teal));border-radius:4px;flex-shrink:0}
  .hero-sidebar{position:relative;padding:60px 16px 20px;background:var(--blue-pale);border-right:1px solid var(--line);overflow:hidden}
  .hero-sidebar-title{font-size:10px;font-weight:600;letter-spacing:0.15em;text-transform:uppercase;color:var(--muted);padding:0 8px 12px}
  .hero-sidebar-item{padding:10px 12px;border-radius:8px;font-size:12px;color:var(--ink-2);display:flex;justify-content:space-between;align-items:center;margin-bottom:2px;gap:8px}
  .hero-sidebar-item span:first-child{overflow:hidden;text-overflow:ellipsis;white-space:nowrap;min-width:0}
  .hero-sidebar-item.active{background:#fff;color:var(--ink);font-weight:600;border:1px solid var(--teal);position:relative}
  .hero-sidebar-item.active::before{content:'';position:absolute;left:-1px;top:10%;bottom:10%;width:3px;background:var(--teal);border-radius:0 2px 2px 0}
  .hero-sidebar-item .date{font-size:10px;color:var(--muted);font-weight:500;flex-shrink:0}
  .hero-chat{position:relative;padding:60px 28px 80px;background:#fff;overflow:hidden;height:100%;min-height:520px}
  .hero-chat-input{position:absolute;bottom:16px;left:20px;right:20px;background:var(--paper);border:1px solid var(--border-2);border-radius:100px;padding:12px 20px;font-size:13px;color:var(--muted);display:flex;align-items:center;gap:10px}
  .hero-chat-input::before{content:'+';color:var(--muted);font-size:18px;font-weight:300}
  .hero-chat-input::after{content:'';margin-left:auto;width:28px;height:28px;background:var(--navy);border-radius:50%;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 14 14' fill='none'%3E%3Cpath d='M1 7h12M7 1l6 6-6 6' stroke='white' stroke-width='1.75' stroke-linecap='round'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:center;flex-shrink:0}
  .hero-scene{position:absolute;top:60px;left:28px;right:28px;bottom:80px;overflow-y:hidden;opacity:0}
  .hero-scene.s1{animation:scene-show 20s infinite;animation-delay:0s}
  .hero-scene.s2{animation:scene-show 20s infinite;animation-delay:6s}
  .hero-scene.s3{animation:scene-show 20s infinite;animation-delay:12s}
  @keyframes scene-show{0%,2%{opacity:0;transform:translateY(8px)}5%,28%{opacity:1;transform:translateY(0)}32%,100%{opacity:0;transform:translateY(-8px)}}
  .chat-bubble{max-width:78%;padding:12px 16px;border-radius:16px;font-size:13px;line-height:1.5;margin-bottom:10px}
  .chat-user{margin-left:auto;background:#E8EEFF;color:var(--ink);border-bottom-right-radius:4px}
  .chat-assistant{background:var(--blue-pale);color:var(--ink);border:1px solid var(--line);border-bottom-left-radius:4px;max-width:92%}
  .chat-meta{display:flex;align-items:center;gap:8px;font-size:10px;color:var(--muted);margin-bottom:6px}
  .chat-meta .avatar{width:18px;height:18px;border-radius:50%;background:linear-gradient(135deg,var(--teal),var(--navy));display:flex;align-items:center;justify-content:center;color:#fff;font-size:9px;font-weight:700}
  .chat-meta .avatar.user{background:#C8D4FF;color:var(--navy)}
  .rich-card{background:#fff;border:1px solid var(--line);border-radius:12px;padding:16px 18px;box-shadow:0 4px 12px rgba(0,26,94,0.06)}
  .rich-card-title{font-size:12px;font-weight:700;color:var(--navy);margin-bottom:8px;display:flex;align-items:center;gap:6px}
  .rich-card-title::before{content:'';width:14px;height:14px;background:var(--teal-lt);border-radius:3px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%2300A896' stroke-width='2.5'%3E%3Cpath d='M3 3v18h18'/%3E%3Cpath d='m7 14 4-4 4 4 6-6'/%3E%3C/svg%3E");background-repeat:no-repeat;background-position:center}
  .rich-card-row{display:flex;justify-content:space-between;padding:6px 0;font-size:11px;border-bottom:1px solid var(--line);gap:8px}
  .rich-card-row:last-child{border-bottom:none}
  .rich-card-row .val{font-weight:600;color:var(--navy);text-align:right}
  .rich-card-row .val.red{color:#D94A4A}
  .rich-card-row .val.green{color:var(--teal-dark)}
  .rich-card-finding{margin-top:10px;padding:10px 12px;background:#FEF3F2;border-left:3px solid #D94A4A;border-radius:4px;font-size:11px;color:var(--ink);line-height:1.5}
  .rich-card-finding.success{background:#EDFBF8;border-left-color:var(--teal-dark)}
  .rich-card-finding strong{color:var(--navy);font-weight:700}
  .typing{display:inline-flex;gap:3px;padding:12px 16px;background:var(--blue-pale);border:1px solid var(--line);border-radius:16px;border-bottom-left-radius:4px}
  .typing span{width:5px;height:5px;border-radius:50%;background:var(--muted);animation:typing-bounce 1.4s infinite}
  .typing span:nth-child(2){animation-delay:0.2s}
  .typing span:nth-child(3){animation-delay:0.4s}
  @keyframes typing-bounce{0%,60%,100%{transform:translateY(0);opacity:0.4}30%{transform:translateY(-4px);opacity:1}}
  .hero-scene.s1 .msg-1{animation:msg-in 0.5s both;animation-delay:0.3s}
  .hero-scene.s1 .msg-2{animation:msg-in 0.5s both;animation-delay:1.2s}
  .hero-scene.s1 .msg-3{animation:msg-in 0.5s both;animation-delay:2.5s}
  .hero-scene.s2 .msg-1{animation:msg-in 0.5s both;animation-delay:6.3s}
  .hero-scene.s2 .msg-2{animation:msg-in 0.5s both;animation-delay:7.2s}
  .hero-scene.s3 .msg-1{animation:msg-in 0.5s both;animation-delay:12.3s}
  .hero-scene.s3 .msg-2{animation:msg-in 0.5s both;animation-delay:13.2s}
  .hero-scene.s3 .msg-3{animation:msg-in 0.5s both;animation-delay:14.5s}
  @keyframes msg-in{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
  .scene-dots{position:absolute;bottom:58px;left:50%;transform:translateX(-50%);display:flex;gap:6px;z-index:3}
  .scene-dots span{width:6px;height:6px;border-radius:50%;background:var(--border-2);transition:all 0.4s}
  .scene-dots span.d1{animation:dot-pulse 20s infinite;animation-delay:0s}
  .scene-dots span.d2{animation:dot-pulse 20s infinite;animation-delay:6s}
  .scene-dots span.d3{animation:dot-pulse 20s infinite;animation-delay:12s}
  @keyframes dot-pulse{0%,2%{background:var(--border-2);width:6px}5%,28%{background:var(--teal);width:18px;border-radius:3px}32%,100%{background:var(--border-2);width:6px}}

  /* S2: PROBLEM */
  section.problem{padding:140px 0;background:var(--paper)}
  .section-label{font-size:12px;font-weight:600;letter-spacing:0.12em;text-transform:uppercase;color:#0036b0;margin-bottom:24px}
  .problem h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;max-width:100%;margin-bottom:48px}
  .problem h2 em{font-style:normal;font-weight:400;color:var(--muted)}
  .problem-body{display:grid;grid-template-columns:1fr 1fr;gap:80px;padding-top:48px;border-top:1px solid var(--line)}
  .problem-body .lede{font-size:20px;line-height:1.55;color:var(--ink-2)}
  .problem-body .lede .strong{display:block;margin-top:16px;color:var(--ink);font-weight:500}
  .problem-fragments{display:flex;flex-direction:column;gap:10px;font-size:18px;color:var(--muted)}
  .problem-fragments span{padding:14px 0;border-bottom:1px solid var(--line)}
  .problem-fragments span:last-child{border-bottom:none}
  .problem-fragments span b{color:var(--ink);font-weight:600}

  /* S3: WHAT MERLIN DOES — brand blue gradient (was black) */
  section.what{padding:140px 0;background:var(--grad-brand);color:#fff;position:relative;overflow:hidden}
  section.what::before{content:"";position:absolute;inset:0;background:radial-gradient(900px 500px at 80% 0%, rgba(21,193,159,0.18), transparent 60%),radial-gradient(700px 400px at 10% 90%, rgba(255,255,255,0.06), transparent 60%);pointer-events:none}
  .what .section-label{color:var(--teal)}
  .what h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;margin-bottom:24px;color: white;}
  .what h2 em{font-style:normal;font-weight:400;color:var(--teal)}
  .what .intro{font-size:19px;color:rgba(255,255,255,0.78);line-height:1.55;padding-bottom:40px}
  .what .intro em{font-style:normal;color:#fff;font-weight:500}
  .what-stage{display:grid;grid-template-columns:1fr 1.15fr;gap:48px;align-items:start;position:relative}
  .capabilities{display:flex;flex-direction:column;gap:14px}
  .cap-card{
    padding:28px 30px;
    background:rgba(255,255,255,0.06);
    border:1px solid rgba(255,255,255,0.12);
    border-radius:18px;
    transition:filter .5s ease, transform .5s ease, background .5s ease, border-color .5s ease, opacity .5s ease;
    cursor:pointer;display:flex;flex-direction:column;position:relative;
  }
  .cap-card.dim{filter:brightness(0.8);opacity:0.55}
  .cap-card.active{background:rgba(21,193,159,0.10);border-color:rgba(21,193,159,0.45);box-shadow:0 30px 80px -30px rgba(21,193,159,0.4)}
  .cap-num{font-style:normal;font-weight:500;font-size:28px;color:var(--teal);margin-bottom:14px;line-height:1}
  .cap-card h3{font-size:20px;font-weight:600;letter-spacing:-0.01em;margin-bottom:12px;line-height:1.25;color:#fff}
  .cap-card p{font-size:14px;color:rgba(255,255,255,0.78);line-height:1.6}

  /* Screenshot panel */
  .what-screens{
    position:sticky;top:120px;height:540px;
    border-radius:20px;background:#fff;
    border:1px solid rgba(255,255,255,0.12);
    box-shadow:0 30px 80px -30px rgba(0,0,0,0.5);
    overflow:hidden;
  }
  .what-screens::before{content:'';position:absolute;top:0;left:0;right:0;height:36px;background:var(--paper);border-bottom:1px solid var(--line);z-index:5}
  .what-screens .chrome{position:absolute;top:12px;left:14px;display:flex;gap:6px;z-index:6}
  .what-screens .chrome span{width:9px;height:9px;border-radius:50%}
  .what-screens .chrome span:nth-child(1){background:#FFBAB5}
  .what-screens .chrome span:nth-child(2){background:#FFE0A8}
  .what-screens .chrome span:nth-child(3){background:#B8E8C8}
  .screen-label{position:absolute;top:10px;left:50%;transform:translateX(-50%);z-index:6;font-size:11px;font-weight:500;color:var(--ink-2);display:flex;align-items:center;gap:6px;white-space:nowrap}
  .screen-label::before{content:'';width:14px;height:14px;background:linear-gradient(135deg,var(--navy),var(--teal));border-radius:3px;flex-shrink:0}

  .screen{
    position:absolute;top:36px;left:0;right:0;bottom:0;
    padding:32px 30px;
    opacity:0;transform:translateX(30px);
    transition:opacity .6s ease, transform .6s ease;
    overflow:hidden;
  }
  .screen.active{opacity:1;transform:translateX(0);transition-delay:.3s}

  /* Screen 1: Analyses */
  .src-grid{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:18px}
  .src-tile{background:var(--blue-pale);border:1px solid var(--line);border-radius:10px;padding:12px 14px;display:flex;flex-direction:column;gap:6px}
  .src-tile .src-l{font-size:9px;font-weight:600;letter-spacing:0.1em;text-transform:uppercase;color:var(--muted)}
  .src-tile .src-v{font-size:18px;font-weight:700;color:var(--navy)}
  .src-tile .src-meta{font-size:10px;color:var(--teal-dark);font-weight:600}
  .src-bar{height:4px;border-radius:2px;background:var(--paper-2);overflow:hidden;margin-top:2px}
  .src-bar > i{display:block;height:100%;background:linear-gradient(90deg,var(--teal),var(--teal-dark));border-radius:2px}
  .src-list{background:#fff;border:1px solid var(--line);border-radius:10px;padding:10px 14px}
  .src-list-title{font-size:10px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);margin-bottom:10px}
  .src-row{display:flex;align-items:center;justify-content:space-between;padding:6px 0;border-bottom:1px solid var(--line);font-size:11px;color:var(--ink-2);gap:8px}
  .src-row:last-child{border-bottom:none}
  .src-tag{font-size:9px;padding:2px 8px;border-radius:999px;font-weight:600;flex-shrink:0}
  .src-tag.green{background:#EDFBF8;color:var(--teal-dark)}
  .src-tag.amber{background:#FFF7E5;color:#B07000}

  /* Screen 2: Recommends */
  .rec-h{font-size:11px;font-weight:600;letter-spacing:0.08em;text-transform:uppercase;color:var(--muted);margin-bottom:14px}
  .rec-row{background:#fff;border:1px solid var(--line);border-left:3px solid var(--line-strong);border-radius:8px;padding:12px 14px;margin-bottom:8px;display:flex;justify-content:space-between;align-items:center;font-size:12px;color:var(--muted);gap:12px}
  .rec-row.top{border-left-color:var(--teal);color:var(--ink);font-weight:500;background:linear-gradient(90deg,rgba(21,193,159,0.06),#fff)}
  .rec-row .rec-fit{font-size:9px;padding:3px 9px;border-radius:999px;background:var(--paper-2);color:var(--muted);font-weight:600;letter-spacing:0.04em;text-transform:uppercase;white-space:nowrap;flex-shrink:0}
  .rec-row.top .rec-fit{background:var(--teal);color:#fff}
  .rec-meta{margin-top:14px;padding:12px 14px;background:var(--blue-pale);border-radius:8px;font-size:11px;color:var(--ink-2);line-height:1.5;border-left:3px solid var(--navy)}
  .rec-meta strong{color:var(--navy);font-weight:700}

  /* Screen 3: Executes */
  .exec-timeline{position:relative;padding-left:18px;margin-bottom:14px}
  .exec-timeline::before{content:'';position:absolute;top:8px;bottom:8px;left:5px;width:1px;background:var(--line)}
  .exec-step{position:relative;padding:8px 0 8px 4px;font-size:12px;color:var(--ink-2);display:flex;align-items:center;justify-content:space-between;gap:12px}
  .exec-step::before{content:'';position:absolute;left:-17px;top:14px;width:9px;height:9px;border-radius:50%;background:#fff;border:2px solid var(--line-strong)}
  .exec-step.done::before{background:var(--teal);border-color:var(--teal)}
  .exec-step.active::before{background:#fff;border-color:var(--teal);box-shadow:0 0 0 3px rgba(21,193,159,0.25)}
  .ex-state{font-size:9px;padding:2px 9px;border-radius:999px;font-weight:600;letter-spacing:0.05em;text-transform:uppercase;white-space:nowrap;flex-shrink:0}
  .ex-state.done{background:#EDFBF8;color:var(--teal-dark)}
  .ex-state.live{background:rgba(21,193,159,0.15);color:var(--teal-dark)}
  .ex-state.next{background:var(--paper-2);color:var(--muted)}
  .exec-stats{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:8px}
  .exec-stat{background:#fff;border:1px solid var(--line);border-radius:8px;padding:10px 12px}
  .exec-stat .es-l{font-size:9px;color:var(--muted);font-weight:600;letter-spacing:0.06em;text-transform:uppercase;margin-bottom:4px}
  .exec-stat .es-v{font-size:16px;font-weight:700;color:var(--teal-dark)}

  /* S4: WHY IT'S NEEDED */
  section.why-needed{padding:140px 0 100px;background:var(--paper);overflow:hidden}
  .why-needed h2{font-size:50px;font-weight:600;letter-spacing:-0.03em;line-height:1.05;max-width:14ch;margin-bottom:64px}
  .scroll-track{
    display:flex;gap:24px;
    animation:scroll 28s linear infinite;
    width:max-content;
  }
  .scroll-track:hover{animation-play-state:paused}
  @keyframes scroll{
    0%{transform:translateX(0)}
    100%{transform:translateX(-50%)}
  }
  .why-card{
    width:480px;flex-shrink:0;
    padding:40px 36px;background:#fff;border:1px solid var(--line);border-radius:18px;
    display:flex;flex-direction:column;gap:18px;
  }
  .why-card .num{font-style:normal;font-weight:500;font-size:32px;color:var(--blue);line-height:1}
  .why-card h3{font-size:22px;font-weight:600;letter-spacing:-0.01em;line-height:1.25}
  .why-card p{font-size:15px;color:var(--muted);line-height:1.6}
  .scroll-fade-l,.scroll-fade-r{position:absolute;top:0;bottom:0;width:120px;pointer-events:none;z-index:2}
  .scroll-fade-l{left:0;background:linear-gradient(90deg,var(--paper),transparent)}
  .scroll-fade-r{right:0;background:linear-gradient(-90deg,var(--paper),transparent)}
  .scroll-wrap{position:relative}

  /* S5: WHY NOW */
  section.why-now{padding:140px 0;background:var(--paper-2)}
  .why-now h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;max-width:23ch;margin-bottom:64px}
  .why-now h2 em{font-style:normal;font-weight:400;color:var(--muted)}
  .accordion{border-top:1px solid var(--line)}
  .acc-item{border-bottom:1px solid var(--line)}
  .acc-head{display:flex;align-items:center;justify-content:space-between;gap:32px;padding:36px 0;cursor:pointer;transition:padding .3s ease}
  .acc-head:hover{padding-left:8px}
  .acc-head .left{display:flex;align-items:baseline;gap:32px;flex:1;min-width:0}
  .acc-num{font-style:normal;font-weight:500;font-size:26px;color:var(--blue);min-width:48px}
  .acc-title{font-size:clamp(20px,2.4vw,32px);font-weight:500;letter-spacing:-0.02em;color:var(--ink)}
  .acc-arrow{width:44px;height:44px;border-radius:50%;border:1px solid var(--line-strong);display:flex;align-items:center;justify-content:center;transition:transform .35s ease, background .3s ease, border-color .3s ease;flex-shrink:0}
  .acc-item.open .acc-arrow{transform:rotate(45deg);background:var(--navy);border-color:var(--navy)}
  .acc-item.open .acc-arrow svg path{stroke:#fff}
  .acc-body{max-height:0;overflow:hidden;transition:max-height .5s ease, padding .5s ease}
  .acc-item.open .acc-body{max-height:300px;padding:0 0 36px 80px}
  .acc-body p{font-size:18px;color:var(--muted);max-width:70ch;line-height:1.6}

  /* S6: HOW IT WORKS */
  section.how{padding:140px 0;background:var(--paper)}
  .how h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;max-width:24ch;margin-bottom:24px}
  .how h2 em{font-style:normal;font-weight:400;color:var(--blue)}
  .how .intro{font-size:19px;color:var(--muted);max-width:60ch;padding-bottom:30px;line-height:1.55}
  .flow{  display:flex;  flex-wrap:wrap;  align-items:stretch;  gap:12px 0;  position:relative}
  .flow-step{  flex:1 1 0;  min-width:200px;  padding:28px 22px;  background:#fff;  border:1px solid var(--line);  border-radius:14px;position:relative;  z-index:2; display:flex;  flex-direction:column;  gap:14px; transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease}
.flow-step:hover{transform:translateY(-4px);border-color:var(--teal);box-shadow:0 18px 40px -20px rgba(21,193,159,0.4)}
.flow-num{width:32px;height:32px;border-radius:50%;background:#0a2470f2;color:#00f3ff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
.flow-step h4{font-size:15px;font-weight:600;letter-spacing:-0.01em;line-height:1.3}
.flow-step p{font-size:13px;color:var(--muted);line-height:1.5}
.flow-arrow{
  flex:0 0 auto;
  align-self:center;
  color:var(--line-strong);
  padding:0 4px;
  z-index:1;
  display:flex;
  align-items:center;
}
  .flow-step{padding:28px 22px;background:#fff;border:1px solid var(--line);border-radius:14px;position:relative;z-index:2;display:flex;flex-direction:column;gap:14px;transition:transform .3s ease, box-shadow .3s ease, border-color .3s ease}
  .flow-step:hover{transform:translateY(-4px);border-color:var(--teal);box-shadow:0 18px 40px -20px rgba(21,193,159,0.4)}
  .flow-num{width:32px;height:32px;border-radius:50%;background:#0a2470f2;color:#00f3ff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px}
  .flow-step h4{font-size:15px;font-weight:600;letter-spacing:-0.01em;line-height:1.3}
  .flow-step p{font-size:13px;color:var(--muted);line-height:1.5}
  .flow-arrow{align-self:center;color:var(--line-strong);margin:0 -8px;z-index:1}

  /* S7: WHO IT'S FOR */
  section.who{padding:140px 0;background:var(--paper-2)}
  .who h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;max-width:21ch;margin-bottom:64px}
  .who h2 em{font-style:normal;font-weight:400;color:var(--muted)}
  .personas{display:grid;grid-template-columns:1fr 1fr;gap:24px}
  .persona{background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden;display:grid;grid-template-columns:160px 1fr;transition:transform .3s ease, box-shadow .3s ease}
  .persona:hover{transform:translateY(-3px);box-shadow:0 24px 50px -25px rgba(0,26,94,0.18)}
  .persona-img{background:var(--paper-2);display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:11px;text-align:center;padding:14px;border-right:1px solid var(--line);position:relative;overflow:hidden}
  .persona-img::before{content:"";position:absolute;inset:0;background:linear-gradient(135deg,rgba(21,193,159,0.10),rgba(0,54,176,0.06))}
  .persona-img .placeholder{position:relative;z-index:2;width:64px;height:64px;border-radius:50%;background:#fff;border:1px solid var(--line);display:flex;align-items:center;justify-content:center;font-size:18px;color:var(--navy);font-weight:700;margin-bottom:10px}
  .persona-img .img-note{position:relative;z-index:2;font-size:10px;line-height:1.3}
  .persona-body{padding:28px 26px;display:flex;flex-direction:column;gap:12px}
  .persona-title{font-size:18px;font-weight:600;letter-spacing:-0.01em}
  .north-star{display:inline-flex;align-items:center;gap:6px;font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:#2461db;font-weight:600;width:fit-content}
  .north-star::before{content:"★";font-size:13px}
  .persona-body p{font-size:14px;color:var(--muted);line-height:1.6}

  /* S8: COMPARISON — brand blue gradient (was black) */
  section.compare{padding:140px 0;background:var(--grad-brand-soft);color:#fff;overflow:hidden;position:relative}
  section.compare::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 400px at 20% 80%, rgba(21,193,159,0.15), transparent 60%),radial-gradient(600px 400px at 90% 20%, rgba(255,255,255,0.05), transparent 60%);pointer-events:none}
  .compare .container{position:relative;z-index:1}
  .compare .section-label{color:var(--teal)}
  .compare h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;padding-bottom:24px; color:white}
  .compare h2 em{font-style:normal;font-weight:400;color:rgba(255,255,255,0.45)}
  .compare .intro{font-size:19px;color:rgba(255,255,255,0.75);max-width:60ch;padding-bottom:30px;line-height:1.55}
  .flip-row{display:flex;flex-direction:column;gap:18px}
  .flip-card{perspective:1500px;height:120px;cursor:pointer}
  .flip-card-inner{position:relative;width:100%;height:100%;transition:transform .8s cubic-bezier(0.4,0.0,0.2,1);transform-style:preserve-3d}
  .flip-card.flipped .flip-card-inner{transform:rotateX(180deg)}
  .flip-face{position:absolute;inset:0;backface-visibility:hidden;-webkit-backface-visibility:hidden;border-radius:14px;padding:32px 36px;display:flex;align-items:center;gap:20px;font-size:18px;line-height:1.4}
  .flip-front{background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.12);color:rgba(255,255,255,0.7)}
  .flip-front .label{font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:rgba(255,255,255,0.5);font-weight:600;padding:5px 11px;border:1px solid rgba(255,255,255,0.2);border-radius:999px;flex-shrink:0}
  .flip-back{background:linear-gradient(135deg,rgba(21,193,159,0.22),rgba(21,193,159,0.08));border:1px solid rgba(21,193,159,0.45);color:#fff;transform:rotateX(180deg)}
  .flip-back .label{font-size:11px;text-transform:uppercase;letter-spacing:0.08em;color:var(--teal);font-weight:700;padding:5px 11px;border:1px solid rgba(21,193,159,0.55);border-radius:999px;flex-shrink:0;background:rgba(21,193,159,0.12)}
  .flip-hint{font-size:13px;color:rgba(255,255,255,0.5);margin-top:24px;display:flex;align-items:center;gap:8px}

  /* S9: ANA + MERLIN */
  section.ana{padding:140px 0;background:var(--paper)}
  .ana h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;margin-bottom:48px}
  .ana h2 em{font-style:normal;font-weight:400;color:var(--blue)}
  .ana-grid{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-bottom:48px}
  .ana-block{padding:36px 32px;background:#fff;border:1px solid var(--line);border-radius:18px;display:flex;flex-direction:column;gap:14px}
  .ana-tag{font-size:12px;text-transform:uppercase;letter-spacing:0.1em;font-weight:600;padding:5px 12px;border-radius:999px;width:fit-content}
  .ana-tag.ana-ana{background:rgba(0,26,94,0.08);color:var(--navy)}
  .ana-tag.ana-merlin{background:var(--teal-soft);color:#0036b0}
  .ana-block h3{font-size:22px;font-weight:600;letter-spacing:-0.01em}
  .ana-block p{font-size:15px;color:var(--muted);line-height:1.6}
  .ana-summary{padding:36px;border-radius:18px;background:var(--grad-brand);color:#fff;font-size:20px;line-height:1.5;text-align:center}
  .ana-summary em{font-style:normal;color:var(--teal);font-weight:500}

  /* S10: PROOF */
  section.proof{padding:80px 0;background:var(--paper-2)}
  .proof-inner{max-width:780px;margin:0 auto;text-align:center}
  .proof h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.1;margin-bottom:32px}
  .proof h2 em{font-style:normal;font-weight:400;color:var(--muted)}
  .proof p{font-size:18px;color:var(--muted);line-height:1.6;margin-bottom:16px}
  .proof p strong{color:var(--ink);font-weight:500}
  .proof .note{font-size:13px;color:var(--muted);margin-top:32px;font-style:normal}

  /* FAQ */
  section.faq{padding:140px 0;background:var(--paper)}
  .faq h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;margin-bottom:48px}
  .faq-item{border-bottom:1px solid var(--line)}
  .faq-q{padding:28px 0;cursor:pointer;display:flex;align-items:center;justify-content:space-between;gap:24px}
  .faq-q h4{font-size:18px;font-weight:500;color:var(--ink)}
  .faq-icon{width:32px;height:32px;border-radius:50%;border:1px solid var(--line-strong);display:flex;align-items:center;justify-content:center;transition:transform .3s ease, background .3s ease;flex-shrink:0;font-size:18px;color:var(--ink-2);font-weight:300}
  .faq-item.open .faq-icon{transform:rotate(45deg);background:var(--navy);color:#fff;border-color:var(--navy)}
  .faq-a{max-height:0;overflow:hidden;transition:max-height .4s ease, padding .4s ease}
  .faq-item.open .faq-a{max-height:400px;padding:0 0 28px}
  .faq-a p{font-size:15px;color:var(--muted);line-height:1.6;max-width:75ch}

  /* FINAL CTA — brand gradient (was black) */
  section.final{padding:140px 0;background:var(--grad-brand);color:#fff;position:relative;overflow:hidden}
  section.final::before{content:"";position:absolute;inset:0;background:radial-gradient(700px 400px at 20% 30%, rgba(21,193,159,0.22), transparent 60%),radial-gradient(600px 400px at 80% 70%, rgba(255,255,255,0.06), transparent 60%);pointer-events:none}
  .final-inner{max-width:820px;margin:0 auto;text-align:center;position:relative;z-index:2}
  .final h2{font-size:50px;font-weight:500;letter-spacing:-0.03em;line-height:1.05;margin-bottom:24px;color: white;}
  .final h2 em{font-style:normal;font-weight:400;color:var(--teal)}
  .final p{font-size:18px;color:rgba(255,255,255,0.78);line-height:1.55;max-width:62ch;margin:0 auto 40px;padding-bottom:20px}
  .final .cta-row{justify-content:center;display:flex;gap:12px;flex-wrap:wrap}
  .final .btn-primary{background:#ffffff;color:var(--navy)}
  .final .btn-primary:hover{background: #0036b0;
    color: #ffffff;
    border: 2px solid white}
  .final .btn-secondary{color:#fff;border-color:white}
  .final .btn-secondary:hover{background:#0036b0}

  /* Footer — brand navy (was black) */
  footer{padding:48px 0;background:var(--navy);border-top:1px solid rgba(255,255,255,0.08);color:rgba(255,255,255,0.6);font-size:13px}
  footer .container{display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:16px}

  /* ============================================
     RESPONSIVE — TABLET + MOBILE IMPROVEMENTS
     ============================================ */

  /* Tablet (≤1024px) */
  @media(max-width:1024px){
    .container,.container-narrow{padding:0 28px}
    section{padding:100px 0!important}

    /* Hero — stack column */
    .hero-grid{grid-template-columns:1fr;gap:48px}
    .hero{padding:120px 0 70px;min-height:auto}
    .hero-anim{min-height:560px;max-width:720px;margin:0 auto}

    /* What — stack capabilities + screens */
    .what-stage{grid-template-columns:1fr;gap:32px}
    .what-screens{position:relative;top:0;height:480px;max-width:720px;margin:0 auto;width:100%}
    .what .intro{margin-bottom:56px}

    /* Problem */
    .problem-body{grid-template-columns:1fr;gap:40px}

    /* Flow */
    /*.flow{grid-template-columns:1fr;gap:18px}*/
    /*.flow-arrow{display:none}*/

    /* Personas */
    .personas{grid-template-columns:1fr}

    /* ANA */
    .ana-grid{grid-template-columns:1fr}

    /* Nav links hidden, CTA stays */
    .nav-links{display:none}

    /* Accordion smaller indent */
    .acc-item.open .acc-body{padding-left:64px}
  }

  /* Small tablet / large mobile (≤768px) */
  @media(max-width:768px){
    section{padding:80px 0!important}
    .container,.container-narrow{padding:0 22px}
    nav.top{padding:12px 22px}
    .logo-img{height:28px}
    .nav-cta{padding:8px 16px;font-size:12px}

    /* Hero */
    .hero{padding:100px 0 60px}
    .hero h1{font-size:clamp(32px,8vw,48px);margin:20px 0 20px}
    .hero .sub{font-size:15px}
    .hero-grid{gap:40px}
    .hero-anim{grid-template-columns:1fr;min-height:540px}
    .hero-sidebar{display:none}
    .hero-chat{padding:60px 20px 80px;min-height:540px}
    .hero-scene{left:20px;right:20px}
    .cta-row .btn{padding:13px 22px;font-size:14px}

    /* Section labels & h2 */
    section.problem h2,
    section.what h2,
    section.why-needed h2,
    section.why-now h2,
    section.how h2,
    section.who h2,
    section.compare h2,
    section.ana h2,
    section.proof h2,
    section.faq h2,
    section.final h2{font-size:clamp(28px,6vw,40px);margin-bottom:32px}

    /* Problem */
    .problem-body{padding-top:32px;gap:32px}
    .problem-fragments{font-size:16px}
    .problem-body .lede{font-size:17px}

    /* What — screen panel */
    .what-screens{height:520px}
    .screen{padding:28px 22px}
    .what .intro,.how .intro,.compare .intro{font-size:16px;margin-bottom:48px}
    .cap-card{padding:22px 24px}
    .cap-card h3{font-size:18px}

    /* Why needed cards */
    .why-card{width:340px;padding:32px 28px}
    .why-card h3{font-size:20px}

    /* Accordion */
    .acc-head{padding:28px 0;gap:20px}
    .acc-head .left{gap:18px}
    .acc-num{font-size:20px;min-width:32px}
    .acc-item.open .acc-body{padding-left:52px;padding-bottom:28px}
    .acc-body p{font-size:16px}
    .why-now h2{margin-bottom:48px}

    /* Personas */
    .persona{grid-template-columns:1fr}
    .persona-img{border-right:none;border-bottom:1px solid var(--line);padding:24px;flex-direction:row;display:flex;gap:14px;align-items:center;justify-content:flex-start}
    .persona-img .placeholder{margin-bottom:0}
    .persona-body{padding:24px}

    /* Flip cards */
    .flip-card{height:auto;min-height:150px}
    .flip-face{padding:24px 26px;font-size:15px;flex-direction:column;align-items:flex-start;gap:14px}

    /* ANA */
    .ana-block{padding:28px 24px}
    .ana-block h3{font-size:19px}
    .ana-summary{padding:28px 24px;font-size:17px}

    /* Final */
    .final p{font-size:16px;margin-bottom:32px}

    /* FAQ */
    .faq-q h4{font-size:16px}
    .faq-q{padding:24px 0;gap:16px}

    /* Footer */
    footer{padding:36px 0;text-align:center}
    footer .container{justify-content:center}
  }

  /* Small mobile (≤480px) */
  @media(max-width:480px){
    .container,.container-narrow{padding:0 18px}
    nav.top{padding:10px 18px}
    .logo-img{height:24px}
    .nav-cta{padding:7px 14px;font-size:11px}

    /* Hero */
    .hero{padding:90px 0 50px}
    .hero h1{font-size:clamp(28px,8vw,38px);margin:18px 0 18px;max-width:100%}
    .hero .sub{font-size:14px}
    .eyebrow{font-size:11px;padding:5px 12px}
    .cta-row{flex-direction:column;width:100%}
    .cta-row .btn{width:100%;justify-content:center}

    /* Hero anim — compact */
    .hero-anim{min-height:480px;border-radius:14px}
    .hero-chat{padding:56px 16px 76px;min-height:480px}
    .hero-scene{left:16px;right:16px;top:56px;bottom:76px}
    .chat-bubble{font-size:12px;padding:10px 14px;max-width:88%}
    .chat-assistant{max-width:100%}
    .hero-app-label{font-size:11px}
    .hero-chat-input{left:14px;right:14px;padding:10px 16px;font-size:12px}
    .rich-card{padding:12px 14px}
    .rich-card-title{font-size:11px}
    .rich-card-row{font-size:10px}
    .rich-card-finding{font-size:10px;padding:8px 10px}

    /* Section labels */
    .section-label{font-size:11px;margin-bottom:18px}
    section.problem h2,
    section.what h2,
    section.why-needed h2,
    section.why-now h2,
    section.how h2,
    section.who h2,
    section.compare h2,
    section.ana h2,
    section.proof h2,
    section.faq h2,
    section.final h2{font-size:clamp(26px,7vw,34px)}

    section{padding:64px 0!important}

    /* Problem fragments */
    .problem-fragments{font-size:15px}
    .problem-fragments span{padding:12px 0}
    .problem-body .lede{font-size:16px}

    /* What */
    .cap-card{padding:20px 22px}
    .cap-card h3{font-size:17px}
    .cap-card p{font-size:13px}
    .what-screens{height:480px}
    .screen{padding:22px 18px}
    .src-grid{grid-template-columns:1fr;gap:8px}
    .src-tile{padding:10px 12px}
    .rec-row{padding:10px 12px;flex-direction:column;align-items:flex-start;gap:8px;font-size:12px}

    /* Why needed */
    .why-card{width:280px;padding:28px 24px}
    .why-card h3{font-size:18px}
    .why-card p{font-size:14px}

    /* Accordion */
    .acc-head{padding:24px 0;gap:14px}
    .acc-head .left{gap:14px;flex-wrap:wrap}
    .acc-arrow{width:36px;height:36px}
    .acc-item.open .acc-body{padding-left:0;padding-bottom:24px}
    .acc-body p{font-size:15px}

    /* Flow */
    .flow-step{padding:24px 20px}

    /* Personas */
    .persona-img{padding:20px}
    .persona-body{padding:20px}

    /* Flip cards */
    .flip-card{min-height:140px}
    .flip-face{padding:20px 22px;font-size:14px;gap:12px}

    /* ANA */
    .ana-summary{font-size:16px;padding:24px 20px}

    /* Final */
    .final p{font-size:15px}
    .final .cta-row{flex-direction:column}
    .final .btn{width:100%;justify-content:center}

    /* FAQ */
    .faq-q h4{font-size:15px}
    .faq-a p{font-size:14px}
  }

  @media (prefers-reduced-motion: reduce){
    .hero-anim *, .scroll-track { animation: none !important; }
    .scroll-track { transform: none !important; }
    .hero-scene { opacity: 1 !important; position: relative !important; }
  }
</style>
</head>
<body>

<!--<nav class="top">-->
<!--  <a href="#" aria-label="Zycus"><img class="logo-img" src="https://www.zycus.com/wp-content/uploads/2025/01/zycus-new-logo.webp" alt="Zycus"></a>-->
<!--  <div class="nav-links">-->
<!--    <a href="#what">What it does</a>-->
<!--    <a href="#how">How it works</a>-->
<!--    <a href="#who">Who it's for</a>-->
<!--    <a href="#faq">FAQ</a>-->
<!--  </div>-->
<!--  <a href="/request-a-demo" class="nav-cta">Book a demo</a>-->
<!--</nav>-->

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="hero-grid">
      <div class="hero-copy">
        <div class="eyebrow"><span class="dot"></span>Merlin Agentic Sourcing</div>
        <h1>Sourcing that <span class="accent">starts</span> before the requisition</h1>
        <p class="sub">Describe a business problem in plain language. Merlin Agentic Sourcing (MAS) analyzes your spend, contracts, suppliers, and the market — then recommends the right action, whether that's running an event, renegotiating, or walking away.</p>
        <div class="cta-row">
          <a href="/request-a-demo" class="btn btn-primary">See MAS in action </a>
          <a href="#what" class="btn btn-secondary">3-min overview</a>
        </div>
      </div>

      <!-- ANIMATED HERO MOCKUP -->
      <div class="hero-image">
      <div class="hero-anim" aria-label="Merlin Agentic Sourcing demo loop">
        <div class="hero-chrome"><span></span><span></span><span></span></div>
        <div class="hero-app-label">Merlin Agentic Sourcing</div>

        <aside class="hero-sidebar">
          <div class="hero-sidebar-title">Sessions</div>
          <div class="hero-sidebar-item active"><span>Bundled IT Services</span><span class="date">03/09</span></div>
          <div class="hero-sidebar-item"><span>Competitive RFx</span><span class="date">03/08</span></div>
          <div class="hero-sidebar-item"><span>Cloud Cost Optim…</span><span class="date">03/08</span></div>
          <div class="hero-sidebar-item"><span>IT Services Strategy</span><span class="date">03/07</span></div>
          <div class="hero-sidebar-item"><span>Technical Data Disc…</span><span class="date">03/07</span></div>
          <div class="hero-sidebar-item"><span>HVAC Maintenance</span><span class="date">03/06</span></div>
        </aside>

        <div class="hero-chat">
          <!-- Scene 1: Intent captured -->
          <div class="hero-scene s1">
            <div class="msg-1">
              <div class="chat-meta" style="justify-content: flex-end;"><span>You · Today</span><span class="avatar user">M</span></div>
              <div class="chat-bubble chat-user">Our managed IT services contract auto-renews in 90 days — I need to see if we're overpaying.</div>
            </div>
            <div class="msg-2" style="margin-top: 14px;">
              <div class="chat-meta"><span class="avatar">M</span><span>Merlin · Assistant</span></div>
              <div class="chat-bubble chat-assistant">Got it. I'll pull spend, contract, and supplier data for your IT services category and benchmark against market. Running category intelligence now.</div>
            </div>
            <div class="msg-3" style="margin-top: 14px;">
              <div class="chat-meta"><span class="avatar">M</span><span>Merlin · Assistant</span></div>
              <div class="typing"><span></span><span></span><span></span></div>
            </div>
          </div>

          <!-- Scene 2: Spend analysis delivered -->
          <div class="hero-scene s2">
            <div class="msg-1">
              <div class="chat-meta"><span class="avatar">M</span><span>Merlin · Assistant</span></div>
              <div class="chat-bubble chat-assistant">Spend analysis complete. I found significant escalation over the last 3 years.</div>
            </div>
            <div class="msg-2" style="margin-top: 14px;">
              <div class="rich-card">
                <div class="rich-card-title">Year-over-Year Spend Trend</div>
                <div class="rich-card-row"><span>2023</span><span class="val">€2.85M</span></div>
                <div class="rich-card-row"><span>2024</span><span class="val red">€5.10M  +78.8%</span></div>
                <div class="rich-card-row"><span>2025</span><span class="val red">€8.43M  +65.2%</span></div>
                <div class="rich-card-row"><span>CAGR</span><span class="val red">+72.0%</span></div>
                <div class="rich-card-finding"><strong>Critical finding:</strong> Spend increased 196% with zero competitive benchmarking. Current pricing is 15–48% above market.</div>
              </div>
            </div>
          </div>

          <!-- Scene 3: Award confirmed -->
          <div class="hero-scene s3">
            <div class="msg-1">
              <div class="chat-meta" style="justify-content: flex-end;"><span>You</span><span class="avatar user">M</span></div>
              <div class="chat-bubble chat-user">Award to OrionCloud</div>
            </div>
            <div class="msg-2" style="margin-top: 14px;">
              <div class="chat-meta"><span class="avatar">M</span><span>Merlin · Assistant</span></div>
              <div class="chat-bubble chat-assistant">Contract award confirmed. Here's the summary:</div>
            </div>
            <div class="msg-3" style="margin-top: 14px;">
              <div class="rich-card">
                <div class="rich-card-title">✓ Award Decision Confirmed</div>
                <div class="rich-card-row"><span>Winning Supplier</span><span class="val">OrionCloud Systems</span></div>
                <div class="rich-card-row"><span>Annual Contract Value</span><span class="val">€4.71M</span></div>
                <div class="rich-card-row"><span>Annual Savings</span><span class="val green">€9.69M  (67.3%)</span></div>
                <div class="rich-card-row"><span>3-Year Total Savings</span><span class="val green">€29.07M</span></div>
                <div class="rich-card-finding success"><strong>20 steps, 1 session.</strong> What would have taken weeks of analyst effort, completed in a single guided conversation.</div>
              </div>
            </div>
          </div>

          <div class="scene-dots" aria-hidden="true">
            <span class="d1"></span>
            <span class="d2"></span>
            <span class="d3"></span>
          </div>

          <div class="hero-chat-input">Type your message…</div>
        </div>
      </div>
      </div>
    </div>
  </div>
</section>

<!-- S2: PROBLEM -->
<section class="problem">
  <div class="container">
    <div class="section-label">The Problem</div>
    <h2>Procurement is accountable for value. </br><em>But by the time you're looped in,<br> the value is already gone.</em></h2>
    <div class="problem-body">
      <div class="problem-fragments">
        <span>The supplier preference is <b>formed</b>.</span>
        <span>The requirements are <b>fixed</b>.</span>
        <span>The timeline is <b>compressed</b>.</span>
        <span>The budget is <b>committed</b>.</span>
      </div>
      <div class="lede">
        You can still run the event. You can still negotiate what's left. But the decisions that moved the value needle happened in a meeting you weren't in.
        <span class="strong">Merlin Agentic Sourcing is built for the room earlier.</span>
      </div>
    </div>
  </div>
</section>

<!-- S3: WHAT MERLIN DOES -->
<section class="what" id="what">
  <div class="container">
    <div class="section-label">WHAT MERLIN AGENTIC SOURCING DOES</div>
    <h2>What Merlin Agentic Sourcing <em></br>actually</em> does</h2>
    <p class="intro">Describe a business problem — <em>"reduce our exposure to single-source data centre providers"</em> - and MAS does the work a strategic sourcing manager would do, in minutes instead of weeks.</p>

    <div class="what-stage">
      <div class="capabilities" id="caps">
        <div class="cap-card" data-cap="0">
          <div class="cap-num">i.</div>
          <h3>Analyses everything that matters.</h3>
          <p>Three years of spend. Every relevant contract. Supplier performance, risk scores, auto-renewals. Community benchmarks. External market data — commodity indexes, geopolitical risk, ESG, inflation forecasts. Plus your own documents, in any format. Non-Zycus data via MCP where available.</p>
        </div>
        <div class="cap-card" data-cap="1">
          <div class="cap-num">ii.</div>
          <h3>Recommends the right action - not just an event.</h3>
          <p>Renegotiate. Issue a non-renewal. Consolidate. Diversify. Run a hybrid RFP. Or hold and revisit. The recommendation fits the business, not the solution.</p>
        </div>
        <div class="cap-card" data-cap="2">
          <div class="cap-num">iii.</div>
          <h3>Executes end-to-end, with you in control.</h3>
          <p>Drafts the RFx, scores responses (including supplier attachments), recommends awards, tracks projected vs. achieved savings. You approve at the decision points. The agent handles the rest.</p>
        </div>
      </div>

      <div class="what-screens" id="whatScreens">
        <div class="chrome"><span></span><span></span><span></span></div>
        <div class="screen-label">Merlin · Category Intelligence</div>

        <!-- SCREEN 1 -->
        <div class="screen active" data-screen="0">
          <div class="src-grid">
            <div class="src-tile">
              <div class="src-l">Spend analysed</div>
              <div class="src-v">€42.8M</div>
              <div class="src-bar"><i style="width:88%"></i></div>
              <div class="src-meta">3 yrs · 1,284 invoices</div>
            </div>
            <div class="src-tile">
              <div class="src-l">Contracts indexed</div>
              <div class="src-v">147</div>
              <div class="src-bar"><i style="width:72%"></i></div>
              <div class="src-meta">12 auto-renew &lt; 90d</div>
            </div>
            <div class="src-tile">
              <div class="src-l">Suppliers scored</div>
              <div class="src-v">86</div>
              <div class="src-bar"><i style="width:64%"></i></div>
              <div class="src-meta">Risk + ESG + performance</div>
            </div>
            <div class="src-tile">
              <div class="src-l">External signals</div>
              <div class="src-v">23</div>
              <div class="src-bar"><i style="width:55%"></i></div>
              <div class="src-meta">Commodity · geo · inflation</div>
            </div>
          </div>
          <div class="src-list">
            <div class="src-list-title">Data sources connected</div>
            <div class="src-row"><span>Zycus Spend Analytics</span><span class="src-tag green">Live</span></div>
            <div class="src-row"><span>Zycus iContract</span><span class="src-tag green">Live</span></div>
            <div class="src-row"><span>SAP Ariba (via MCP)</span><span class="src-tag green">Connected</span></div>
            <div class="src-row"><span>S&amp;P commodity index</span><span class="src-tag amber">Refreshing</span></div>
            <div class="src-row"><span>Internal SOW library</span><span class="src-tag green">Indexed</span></div>
          </div>
        </div>

        <!-- SCREEN 2 -->
        <div class="screen" data-screen="1">
          <div class="rec-h">Recommended actions · ranked by fit</div>
          <div class="rec-row top"><span>Diversify — issue hybrid RFP to 4 alternates</span><span class="rec-fit">Best fit</span></div>
          <div class="rec-row"><span>Renegotiate existing master agreement</span><span class="rec-fit">Lower yield</span></div>
          <div class="rec-row"><span>Issue non-renewal — re-tender Q4</span><span class="rec-fit">High risk</span></div>
          <div class="rec-row"><span>Consolidate spend to incumbent</span><span class="rec-fit">Off-strategy</span></div>
          <div class="rec-row"><span>Hold &amp; revisit Q4</span><span class="rec-fit">Defer</span></div>
          <div class="rec-meta"><strong>Why this fit:</strong> Stated outcome favours resilience over cost. Three viable alternates with ≥85% capability match. Projected savings €1.2M; resilience score +34%.</div>
        </div>

        <!-- SCREEN 3 -->
        <div class="screen" data-screen="2">
          <div class="rec-h">Agent workflow · live</div>
          <div class="exec-timeline">
            <div class="exec-step done"><span>RFx drafted &amp; published</span><span class="ex-state done">Done</span></div>
            <div class="exec-step done"><span>Supplier invites sent (4)</span><span class="ex-state done">Done</span></div>
            <div class="exec-step done"><span>Responses received (4 / 4)</span><span class="ex-state done">Done</span></div>
            <div class="exec-step active"><span>Scoring responses + attachments</span><span class="ex-state live">In progress</span></div>
            <div class="exec-step"><span>Award recommendation &amp; approval</span><span class="ex-state next">Awaiting you</span></div>
            <div class="exec-step"><span>Projected → achieved savings tracking</span><span class="ex-state next">Queued</span></div>
          </div>
          <div class="exec-stats">
            <div class="exec-stat"><div class="es-l">Projected savings</div><div class="es-v">€1.21M</div></div>
            <div class="exec-stat"><div class="es-l">Cycle time saved</div><div class="es-v">~5 wks</div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- S4: WHY IT'S NEEDED -->
<section class="why-needed">
  <div class="container">
    <div class="section-label">Why this exists</div>
    <h2>The world changed. <span class="serif" style="color:var(--muted)">Sourcing didn't.</span></h2>
  </div>
  <div class="scroll-wrap">
    <div class="scroll-fade-l"></div>
    <div class="scroll-fade-r"></div>
    <div class="scroll-track" id="scrollTrack">
      <div class="why-card">
        <div class="num">01</div>
        <h3>Speed of business outpaces sourcing cycles.</h3>
        <p>Business problems arrive faster than sourcing cycles can respond. Supplier risk shifts overnight. Inflation reprices categories mid-year. The traditional cycle is no longer fast enough to be relevant.</p>
      </div>
      <div class="why-card">
        <div class="num">02</div>
        <h3>Procurement teams aren't getting bigger.</h3>
        <p>Most CPOs handle more categories, more suppliers, more risk — with the same headcount they had three years ago. Something has to absorb the analytical depth that used to require a consulting engagement.</p>
      </div>
      <div class="why-card">
        <div class="num">03</div>
        <h3>The data exists. The synthesis doesn't.</h3>
        <p>Every enterprise has spend, contract, and supplier data, plus access to market intelligence. What's missing is the layer that pulls it together fast enough to inform the current decision, not the next one.</p>
      </div>
      <div class="why-card" aria-hidden="true">
        <div class="num">01</div>
        <h3>Speed of business outpaces sourcing cycles.</h3>
        <p>Business problems arrive faster than sourcing cycles can respond. Supplier risk shifts overnight. Inflation reprices categories mid-year. The traditional cycle is no longer fast enough to be relevant.</p>
      </div>
      <div class="why-card" aria-hidden="true">
        <div class="num">02</div>
        <h3>Procurement teams aren't getting bigger.</h3>
        <p>Most CPOs handle more categories, more suppliers, more risk — with the same headcount they had three years ago. Something has to absorb the analytical depth that used to require a consulting engagement.</p>
      </div>
      <div class="why-card" aria-hidden="true">
        <div class="num">03</div>
        <h3>The data exists. The synthesis doesn't.</h3>
        <p>Every enterprise has spend, contract, and supplier data, plus access to market intelligence. What's missing is the layer that pulls it together fast enough to inform the current decision, not the next one.</p>
      </div>
    </div>
  </div>
</section>

<!-- S5: WHY NOW -->
<section class="why-now">
  <div class="container">
    <div class="section-label">Why now</div>
    <h2>Why this couldn't have existed <em>two years ago</em>.</h2>
    <div class="accordion">
      <div class="acc-item open">
        <div class="acc-head">
          <div class="left"><div class="acc-num">01</div><div class="acc-title">Agentic AI grew up.</div></div>
          <div class="acc-arrow"><svg width="14" height="14" viewBox="0 0 14 14"><path d="M7 1V13M1 7H13" stroke="#0B1220" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
        <div class="acc-body"><p>Large language models can now reason across structured and unstructured data, hold context across long workflows, and act within defined guardrails. That wasn't true in 2023.</p></div>
      </div>
      <div class="acc-item">
        <div class="acc-head">
          <div class="left"><div class="acc-num">02</div><div class="acc-title">The S2P data fabric reached critical mass.</div></div>
          <div class="acc-arrow"><svg width="14" height="14" viewBox="0 0 14 14"><path d="M7 1V13M1 7H13" stroke="#0B1220" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
        <div class="acc-body"><p>Zycus has spent years connecting spend, contracts, suppliers, performance, and risk into a single ecosystem. Without that foundation, an agent has nothing reliable to reason over.</p></div>
      </div>
      <div class="acc-item">
        <div class="acc-head">
          <div class="left"><div class="acc-num">03</div><div class="acc-title">Agentic AI has been proven in production.</div></div>
          <div class="acc-arrow"><svg width="14" height="14" viewBox="0 0 14 14"><path d="M7 1V13M1 7H13" stroke="#0B1220" stroke-width="1.5" stroke-linecap="round"/></svg></div>
        </div>
        <div class="acc-body"><p>ANA — Zycus's Autonomous Negotiation Agent — has been running autonomous negotiation on enterprise tail spend in production. The agentic foundations work. Merlin Agentic Sourcing extends them from negotiation on the tail to the full sourcing workflow on the strategic core.</p></div>
      </div>
    </div>
  </div>
</section>

<!-- S6: HOW IT WORKS -->
<section class="how" id="how">
  <div class="container">
    <div class="section-label">How it works</div>
    <h2>From business problem to award - <em>in one conversation</em>.</h2>
    <p class="intro">Most sourcing solutions start with a requisition and twenty form fields. Merlin Agentic Sourcing starts with a sentence.</p>
    <div class="flow">
      <div class="flow-step"><div class="flow-num">1</div><h4>Describe the problem</h4><p>"Diversify our APAC electronics supply base ahead of Q3." No forms, no templates.</p></div>
      <div class="flow-arrow"><svg width="40" height="14" viewBox="0 0 40 14" fill="none"><path d="M0 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
      <div class="flow-step"><div class="flow-num">2</div><h4>MAS analyzes your world</h4><p>Internal spend, contracts, suppliers, risk. External signals. Anything you upload.</p></div>
      <div class="flow-arrow"><svg width="40" height="14" viewBox="0 0 40 14" fill="none"><path d="M0 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
      <div class="flow-step"><div class="flow-num">3</div><h4>You see the strategy, not the data</h4><p>Recommendations ranked by fit to your stated outcome — cost, resilience, innovation, sustainability, speed.</p></div>
      <div class="flow-arrow"><svg width="40" height="14" viewBox="0 0 40 14" fill="none"><path d="M0 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
      <div class="flow-step"><div class="flow-num">4</div><h4>MAS executes the path you choose</h4><p>If it's an event, Merlin builds the RFx and runs it. If it's a renegotiation, Merlin drafts and tracks next steps.</p></div>
      <div class="flow-arrow"><svg width="40" height="14" viewBox="0 0 40 14" fill="none"><path d="M0 7H37M37 7L31 1M37 7L31 13" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/></svg></div>
      <div class="flow-step"><div class="flow-num">5</div><h4>Projected becomes achieved</h4><p>Every recommendation tracked from projection to outcome. Value you can defend in the boardroom.</p></div>
    </div>
  </div>
</section>

<!-- S7: WHO IT'S FOR -->
<section class="who" id="who">
  <div class="container">
    <div class="section-label">Who it's for</div>
    <h2>Built for the people who own <em>the strategy</em>.</h2>
    <div class="personas">
      <div class="persona">
        <div class="persona-img">
          <div style="display:flex;flex-direction:column;align-items:center;position:relative;z-index:2">
            <div class="placeholder">CPO</div>
            <div class="img-note">Senior exec,<br>boardroom setting</div>
          </div>
        </div>
        <div class="persona-body">
          <div class="persona-title">Chief Procurement Officer</div>
          <div class="north-star">Total Value Delivered</div>
          <p>Get procurement into the strategy conversation, not just the execution one. Defend value contribution with projected-vs-achieved data, not anecdotes.</p>
        </div>
      </div>
      <div class="persona">
        <div class="persona-img">
          <div style="display:flex;flex-direction:column;align-items:center;position:relative;z-index:2">
            <div class="placeholder">CM</div>
            <div class="img-note">Mid-career analyst,<br>desk + laptop</div>
          </div>
        </div>
        <div class="persona-body">
          <div class="persona-title">Category Manager</div>
          <div class="north-star">Category Value Optimisation</div>
          <p>Stop spending most of your time on data prep. Compress hours of spend analysis into minutes. Bring a defensible category strategy to every stakeholder meeting.</p>
        </div>
      </div>
      <div class="persona">
        <div class="persona-img">
          <div style="display:flex;flex-direction:column;align-items:center;position:relative;z-index:2">
            <div class="placeholder">SM</div>
            <div class="img-note">Operationally active,<br>mid-workflow</div>
          </div>
        </div>
        <div class="persona-body">
          <div class="persona-title">Sourcing Manager</div>
          <div class="north-star">Sourcing Execution Excellence</div>
          <p>Run more events of higher quality, with the same team. Compress RFP creation from hours to minutes. Compete on insight, not on hours worked.</p>
        </div>
      </div>
      <div class="persona">
        <div class="persona-img">
          <div style="display:flex;flex-direction:column;align-items:center;position:relative;z-index:2">
            <div class="placeholder">CFO</div>
            <div class="img-note">Senior finance exec,<br>measured + composed</div>
          </div>
        </div>
        <div class="persona-body">
          <div class="persona-title">Chief Financial Officer</div>
          <div class="north-star">Verifiable Procurement Value</div>
          <p>Procurement value, finally measurable. Every Merlin Agentic Souring recommendation tracked from projection to outcome — auditable, attributable, built into the workflow.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- S8: HOW IT'S DIFFERENT -->
<section class="compare">
  <div class="container">
    <div class="section-label">HOW MERLIN AGENTIC SOURCING IS DIFFERENT</div>
    <h2>What Merlin Agentic Souring <em>isn't</em>.</h2>
    <p class="intro">A lot of solutions are calling themselves "agentic" right now. Here's how Merlin Agentic Souring is actually different.</p>
    <div class="flip-row" id="flipRow">
      <div class="flip-card" data-flip>
        <div class="flip-card-inner">
          <div class="flip-face flip-front"><span class="label">Merlin Agentic Souring  is not</span><span>An intake solution that automates the request form</span></div>
          <div class="flip-face flip-back"><span class="label">Merlin Agentic Souring  is</span><span>An agentic sourcing solution that recommends whether to source at all</span></div>
        </div>
      </div>
      <div class="flip-card" data-flip>
        <div class="flip-card-inner">
          <div class="flip-face flip-front"><span class="label">Merlin Agentic Souring  is not</span><span>A point-vendor agent operating on the data it can see</span></div>
          <div class="flip-face flip-back"><span class="label">Merlin Agentic Souring  is</span><span>An agent operating on the full S2P ecosystem, community benchmarks, and external market data</span></div>
        </div>
      </div>
      <div class="flip-card" data-flip>
        <div class="flip-card-inner">
          <div class="flip-face flip-front"><span class="label">Merlin Agentic Souring  is not</span><span>A faster way to run an RFx</span></div>
          <div class="flip-face flip-back"><span class="label">Merlin Agentic Souring  is</span><span>A way to know whether an RFx is even the right move</span></div>
        </div>
      </div>
      <div class="flip-card" data-flip>
        <div class="flip-card-inner">
          <div class="flip-face flip-front"><span class="label">Merlin Agentic Souring  is not</span><span>A replacement for category managers</span></div>
          <div class="flip-face flip-back"><span class="label">Merlin Agentic Souring  is</span><span>A replacement for the consulting engagement category managers used to need</span></div>
        </div>
      </div>
    </div>
    <div class="flip-hint">↻ Hover or tap a card to flip</div>
  </div>
</section>

<!-- S9: ANA + MERLIN -->
<section class="ana">
  <div class="container">
    <div class="section-label">ANA and Merlin Agentic Sourcing</div>
    <h2>You may already know ANA. <em></br>Here's where Merlin Agentic Sourcing fits.</em></h2>
    <div class="ana-grid">
      <div class="ana-block">
        <div class="ana-tag ana-ana">ANA — Tail spend</div>
        <h3>Autonomous negotiation, run by business users.</h3>
        <p>ANA — Zycus's Autonomous Negotiation Agent — was built for tail spend. It empowered business users to run autonomous, policy-compliant buying on high-volume, low-risk transactions.</p>
      </div>
      <div class="ana-block">
        <div class="ana-tag ana-merlin">Merlin Agentic Souring  — Strategic core</div>
        <h3>Full sourcing workflow, run by procurement professionals.</h3>
        <p>Merlin Agentic Sourcing is built for the other end of the spend curve — the strategic categories where stakes are high and the work is owned by sourcing professionals.</p>
      </div>
    </div>
    <div class="ana-summary">ANA introduced agentic procurement at Zycus. Merlin Agentic Souring  extends it to the strategic core. <em>Together, they cover the full spend curve — on a single agentic foundation.</em></div>
  </div>
</section>

<!-- S10: PROOF -->
<section class="proof">
  <div class="container">
    <div class="proof-inner">
      <div class="section-label">Proof</div>
      <h2>Built on years of sourcing data, <em>refined by the agentic era</em>.</h2>
      <p>Merlin Agentic Souring  isn't a new company's first product. It's built on the <strong>Zycus Intake-to-Outcomes platform</strong> that powers procurement at hundreds of global enterprises — refined by the data and decisions of thousands of sourcing events.</p>
      <p>The agent is new. <strong>The intelligence underneath it has been compounding for years.</strong></p>
      <!--<div class="note">— Customer logos and named quotes to be added as launch proof comes in.</div>-->
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="faq" id="faq">
  <div class="container-narrow">
    <div class="section-label">Questions</div>
    <h2>Questions you're probably asking.</h2>
    <div class="faq-list">
      <div class="faq-item"><div class="faq-q"><h4>Does this replace my sourcing team?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>No. Merlin Agentic Souring replaces the work a sourcing team does that doesn't need to be done by a human — the data pulls, the benchmark hunts, the document scraping, the first-draft analysis. It frees your team to do the work that does need a human: stakeholder conversations, supplier relationships, judgment calls. The decision points stay with you.</p></div></div>
      <div class="faq-item"><div class="faq-q"><h4>How is this different from ANA?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>ANA is built for tail spend — autonomous negotiation on high-volume, low-risk transactions, run by business users. Merlin Agentic Souring is built for strategic spend — full sourcing workflow on the categories where stakes are highest, run by procurement professionals. Different scope, different users, same agentic foundation. Many customers will use both: ANA on the tail, Merlin Agentic Souring on the strategic core.</p></div></div>
      <div class="faq-item"><div class="faq-q"><h4>How is this different from the AI features other sourcing solutions have added?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>Most are AI-assisted, not agentic. They help with discrete tasks — drafting an RFx, summarising a contract. Merlin Agentic Souring runs the full workflow, from problem statement to award, and recommends the path along the way. The difference is task-level help versus workflow-level autonomy.</p></div></div>
      <div class="faq-item"><div class="faq-q"><h4>What about data security and governance?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>Merlin Agentic Souring runs on the Merlin Agentic Platform — Zycus's enterprise governance layer — with role-based controls, audit trails on every agent action, and human-in-the-loop checkpoints at every consequential decision. You define the guardrails. The agent operates inside them.</p></div></div>
      <div class="faq-item"><div class="faq-q"><h4>What if my data isn't clean enough?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>Merlin Agentic Souring works with the data you have. The Zycus Intake-to-Outcomes platform has been refining enterprise procurement data for years — the cleanup, normalisation, and enrichment is part of the foundation, not something you have to solve before getting value.</p></div></div>
      <div class="faq-item"><div class="faq-q"><h4>What if we don't have all the Zycus modules?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>Merlin Agentic Souring works best with the full Zycus Intake-to-Outcomes ecosystem, but it can also pull from non-Zycus data sources via MCP where available — including ERP and other procurement systems. You don't need every module to start.</p></div></div>
      <div class="faq-item"><div class="faq-q"><h4>Is Merlin Agentic Souring available now?</h4><div class="faq-icon">+</div></div><div class="faq-a"><p>Availability and GA timing details to be confirmed at launch.</p></div></div>
    </div>
  </div>
</section>

<!-- FINAL CTA -->
<section class="final" id="final">
  <div class="container">
    <div class="final-inner">
      <h2>See what sourcing looks like when it <em>starts earlier</em>.</h2>
      <p>A 30-minute demo with one of our solutions architects, walking through Merlin Agentic Souring on a category and a problem you actually care about — not a generic scripted flow.</p>
      <div class="cta-row">
        <a href="/request-a-demo" class="btn btn-primary">Book your demo</a>
             </div>
    </div>
  </div>
</section>

<!--<footer>-->
<!--  <div class="container">-->
<!--    <div>© 2026 Zycus Inc. All rights reserved.</div>-->
    <!--<div>Part of the Intake-to-Outcomes platform</div>-->
<!--  </div>-->
<!--</footer>-->

<script>
  // S3: Capability rotation + screenshot swap
  const caps = document.querySelectorAll('.cap-card');
  const screens = document.querySelectorAll('.screen');
  let capIndex = 0;

  function activateCap(i){
    caps.forEach((c,ii)=>{
      c.classList.remove('active','dim');
      if(ii===i) c.classList.add('active'); else c.classList.add('dim');
    });
    screens.forEach((s,ii)=>{
      s.classList.toggle('active', ii===i);
    });
  }
  function rotateCaps(){
    activateCap(capIndex);
    capIndex = (capIndex+1) % caps.length;
  }
  activateCap(0);
  capIndex = 1;
  let capInterval = setInterval(rotateCaps, 3800);

  caps.forEach((c,i)=>{
    c.addEventListener('mouseenter',()=>{
      clearInterval(capInterval);
      activateCap(i);
      capIndex = (i+1) % caps.length;
    });
    c.addEventListener('mouseleave',()=>{
      capInterval = setInterval(rotateCaps, 3800);
    });
    c.addEventListener('click',()=>{
      clearInterval(capInterval);
      activateCap(i);
      capIndex = (i+1) % caps.length;
      capInterval = setInterval(rotateCaps, 3800);
    });
  });

  // Accordion
  document.querySelectorAll('.acc-item .acc-head').forEach(head=>{
    head.addEventListener('click',()=>{
      const item = head.parentElement;
      const wasOpen = item.classList.contains('open');
      document.querySelectorAll('.acc-item').forEach(i=>i.classList.remove('open'));
      if(!wasOpen) item.classList.add('open');
    });
  });

  // Flip cards
  const flipCards = document.querySelectorAll('[data-flip]');
  let flipIdx = 0;
  function autoFlip(){
    flipCards.forEach(c=>c.classList.remove('flipped'));
    if(flipCards[flipIdx]) flipCards[flipIdx].classList.add('flipped');
    flipIdx = (flipIdx+1) % flipCards.length;
  }
  setTimeout(autoFlip, 800);
  let flipInterval = setInterval(autoFlip, 2400);
  flipCards.forEach(c=>{
    c.addEventListener('mouseenter',()=>{
      clearInterval(flipInterval);
      c.classList.add('flipped');
    });
    c.addEventListener('mouseleave',()=>{
      flipInterval = setInterval(autoFlip, 2400);
    });
    c.addEventListener('click',()=>c.classList.toggle('flipped'));
  });

  // FAQ
  document.querySelectorAll('.faq-item .faq-q').forEach(q=>{
    q.addEventListener('click',()=>q.parentElement.classList.toggle('open'));
  });
</script>

</body>
</html>
<?php get_footer(); ?>