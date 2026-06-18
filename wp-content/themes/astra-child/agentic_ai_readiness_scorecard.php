<?php
/*
Template Name: Agentic AI Scorecard
Description: Custom page template for Agentic AI Scorecard
*/
get_header();
?>

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Agentic AI Readiness Assessment – Zycus × The Hackett Group</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<?php
/*
 * ── Gravity Forms: enqueue scripts for form 364 ──
 * Required so GF assets load when the form lives inside
 * a hidden container rendered before the modal opens.
 */
gravity_form_enqueue_scripts( 364, true );
?>

<style>
/* ── Reset & Base ─────────────────────────────────────────────────────── */
*, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
html { scroll-behavior: smooth; }
body {
  background: #0A1A3A;
  color: #E8EDF5;
  font-family: 'Inter', sans-serif;
  min-height: 100vh;
  -webkit-font-smoothing: antialiased;
}

/* ── Zycus Brand Tokens ───────────────────────────────────────────────── */
:root {
  --z-blue:     #2461db;
  --z-teal:     #15c19f;
  --z-navy:     #001a5e;
  --z-grad:     linear-gradient(135deg, #2461db 0%, #15c19f 100%);
  --z-grad-shadow: rgba(36, 97, 219, 0.32);
}

/* ── Animations ───────────────────────────────────────────────────────── */
@keyframes fadeUp    { from { opacity:0; transform:translateY(18px) } to { opacity:1; transform:translateY(0) } }
@keyframes modalIn   { from { opacity:0; transform:translateY(24px) scale(.97) } to { opacity:1; transform:translateY(0) scale(1) } }
@keyframes spin      { to { transform:rotate(360deg) } }
@keyframes pulseGlow { 0%,100% { box-shadow:0 4px 20px var(--z-grad-shadow) } 50% { box-shadow:0 6px 32px rgba(21,193,159,0.35) } }

/* ── Scrollbar ─────────────────────────────────────────────────────────── */
::-webkit-scrollbar       { width:5px }
::-webkit-scrollbar-track { background:#071430 }
::-webkit-scrollbar-thumb { background:rgba(255,255,255,0.08); border-radius:3px }

/* ── Shared Button Styles ─────────────────────────────────────────────── */
.btn-primary {
  display: inline-flex; align-items: center; gap: 8px;
  background: none;
  color: #ffffff;
  padding: 15px 34px; font-size: 14px; font-weight: 600;
  font-family: 'Inter', sans-serif; cursor: pointer;
  box-shadow: 0 4px 20px var(--z-grad-shadow);
  transition: all .25s ease;
  position: relative; overflow: hidden;
  border-radius: 30px;
  border: 2px solid #ffffff;
}
.page-id-259122 #new_zycus_header {
  transition: all 0.3s;
  width: 100vw;
  display: none;
}
.page-id-259122.new_zyucs_designs .ekit-template-content-footer .elementor > .elementor-element {
  display: none;
}
@media (max-width: 767px) {
  .elementor-174880 .elementor-element.elementor-element-cda9178 {
    display: none;
  }
}
@media (max-width: 480px) {
  .new_zyucs_designs p {
    font-size: 15px !important;
    padding-bottom: 20px;
  }
}
.btn-primary::after {
  content:''; position:absolute; inset:0;
  background:rgba(255,255,255,0); transition:background .2s;
}
.btn-primary:hover::after { background:rgba(255,255,255,0.06); }
.btn-primary:hover {
  color: #0036b0;
  background-color: #ffffff;
  border-color: #ffffff;
}
.btn-primary:active { transform:translateY(0); }
.btn-primary:disabled {
  background: rgba(36,97,219,0.18); color:#7B90B0;
  cursor:default; box-shadow:none; transform:none;
  pointer-events:none;
}

.btn-ghost {
  background: none; border: 2px solid #ffffff;
  color: #ffffff; border-radius: 30px; padding: 15px 24px;
  font-size: 14px; font-weight: 500; font-family: 'Inter', sans-serif;
  cursor: pointer; transition: all .2s ease;
}
.btn-ghost:hover { border-color:#ffffff; color:#0036b0;background: #ffffff; }
.btn-ghost:disabled { opacity:.3; cursor:default; pointer-events:none; }

.btn-gold-ghost {
  background: none; color: #ffffff;
  border: 2px solid #ffffff; border-radius: 30px;
  padding: 15px 28px; font-size: 14px; font-weight: 500;
  font-family: 'Inter', sans-serif; cursor: pointer;
  display: inline-flex; align-items: center; gap: 6px;
  transition: all .2s ease;
}
.btn-gold-ghost:hover {
  border-color: #ffffff;
  background: #ffffff;
  color: #0036b0;
}

/* ── Print ─────────────────────────────────────────────────────────────── */
@media print {
  .no-print { display:none !important; }
  body { margin:0; background:#fff; }
  #pdf-content { max-width:100% !important; }
  #new_zycus_header,
  #masthead,
  header,
  .site-header,
  nav,
  #wpadminbar,
  .elementor-template-content-header,
  .ekit-template-content-header { display:none !important; }
}

/* ── Option buttons ─────────────────────────────────────────────────────── */
.option-btn {
  display:flex; align-items:flex-start; gap:16px;
  padding:16px 20px; border-radius:10px; margin-bottom:10px;
  cursor:pointer; transition:border-color .18s, background .18s;
  width:100%; text-align:left; font-family:'Inter',sans-serif;
  color:#E8EDF5; background:transparent;
  border:1.5px solid rgba(255,255,255,0.07);
}
.option-btn:hover { border-color:rgba(74,158,245,0.28); background:rgba(74,158,245,0.04); }
.option-btn.selected { border-color:rgba(74,158,245,0.5); background:rgba(74,158,245,0.08); }
.option-btn.selected .opt-radio { border-color:#6BB5FF; }
.option-btn.selected .opt-dot   { transform:scale(1) !important; }
.option-btn.selected .opt-text  { color:#FFFFFF; }

.opt-radio {
  width:20px; height:20px; border-radius:50%;
  border:2px solid #7B90B0; display:flex; align-items:center;
  justify-content:center; flex-shrink:0; margin-top:1px; transition:border-color .18s;
}
.gform_title { display: none; }
.elementor-kit-24369 h2 { text-transform: initial; }
.opt-dot {
  width:8px; height:8px; border-radius:50%;
  background:#6BB5FF; transform:scale(0); transition:transform .2s;
}
.opt-text { font-size:14px; line-height:1.55; color:#B0BFD6; transition:color .18s; }

/* ── Grid layouts ──────────────────────────────────────────────────────── */
.stats-grid  { display:flex; gap:1px; background:rgba(255,255,255,0.07); border-radius:12px; overflow:hidden; border: 1px solid #ffffff;}
.dim-grid    { display:grid; grid-template-columns:1fr 1fr; gap:16px; }
.cta-buttons { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }

/* ── Question screen layout ─────────────────────────────────────────────── */
.q-layout { display:flex; gap:52px; max-width:960px; width:100%; margin:0 auto; padding:52px 32px; }
.q-main   { flex:1; min-width:0; }
.q-sidebar { width:268px; flex-shrink:0; }
.q-sidebar-inner {border:1px solid #ffffff; border-radius:12px; padding:26px; position:sticky; top:32px; }
.q-nav { padding:20px 32px; border-top:1px solid rgba(255,255,255,0.07); display:flex; justify-content:space-between; max-width:960px; width:100%; margin-bottom:90px }

/* ── Gravity Forms modal skin ───────────────────────────────────────────── */
#gf-364-modal .gform_wrapper,
#gf-364-modal .gform_body,
#gf-364-modal form { background: transparent !important; }

#gf-364-modal .gfield_label {
  font-size: 12px !important; font-weight: 600 !important;
  color: #B0BFD6 !important; font-family: 'Inter', sans-serif !important;
  margin-bottom: 6px !important;
}
#gf-364-modal input[type="text"],
#gf-364-modal input[type="email"],
#gf-364-modal input[type="tel"],
#gf-364-modal input[type="number"],
#gf-364-modal select,
#gf-364-modal textarea {
  width: 100% !important; padding: 13px 16px !important;
  border-radius: 8px !important;
  border: 2px solid #ffffff !important;
  background: none !important; color: #ffffff !important;
  font-size: 14px !important; font-family: 'Inter', sans-serif !important;
  outline: none !important; transition: border-color .2s !important;
}
#gf-364-modal input:focus,
#gf-364-modal select:focus,
#gf-364-modal textarea:focus {
  border-color: rgba(74,158,245,0.45) !important;
}
#gf-364-modal input::placeholder,
#gf-364-modal textarea::placeholder { color: #4F6687 !important; }
#gf-364-modal .gfield { margin-bottom: 16px !important; }
#gf-364-modal .gform_footer,
#gf-364-modal .gform_page_footer { margin-top: 8px !important; padding: 0 !important; }

#gf-364-modal input[type="submit"],
#gf-364-modal button[type="submit"] {
  width: 100% !important;
  padding: 15px 24px !important;
  border-radius: 30px !important;
  background: none !important;
  color: #ffffff !important;
  border: 2px solid #ffffff !important;
  font-size: 15px !important;
  font-weight: 600 !important;
  font-family: 'Inter', sans-serif !important;
  cursor: pointer !important;
  box-shadow: 0 4px 20px rgba(36, 97, 219, 0.32) !important;
  transition: transform .25s, box-shadow .25s !important;
}
#gf-364-modal input[type="submit"]:hover,
#gf-364-modal button[type="submit"]:hover {
  transform: translateY(-1px) !important;
  box-shadow: 0 6px 28px rgba(36,97,219,0.42) !important;
}

/* Validation */
#gf-364-modal .gfield_error input,
#gf-364-modal .gfield_error select,
#gf-364-modal .gfield_error textarea { border-color: #EF4444 !important; }
#gf-364-modal .validation_message   { color: #FCA5A5 !important; font-size: 11px !important; }

#gf-364-modal .gform_confirmation_wrapper {
  text-align: center; color: #B0BFD6;
  font-size: 14px; line-height: 1.7; padding: 20px 0;
}

/* ══════════════════════════════════════════════════════════════════════════
   MOBILE RESPONSIVE — all screens ≤ 700px
══════════════════════════════════════════════════════════════════════════ */
@media (max-width: 700px) {

  /* ── Question screen ── */
  h2 { font-size: 16px !important; }

  .q-layout {
    flex-direction: column;
    gap: 24px;
    padding: 28px 18px 16px;
  }
  .q-sidebar  { width: 100%; }
  .q-sidebar-inner { position: static; padding: 18px; }
  .q-nav { padding: 16px 18px; margin-bottom: 80px; }

  /* ── Results: header ── */
  .results-header {
    padding: 40px 16px 32px !important;
  }

  /* ── Results: maturity card ── */
  .maturity-card {
    padding: 32px 20px !important;
  }

  /* ── Results: PDF download bar — stack vertically ── */
  .pdf-download-bar {
    flex-direction: column !important;
    align-items: flex-start !important;
    gap: 16px !important;
  }
  .pdf-download-btn {
    width: 100% !important;
    justify-content: center !important;
  }

  /* ── Results: dimension bar rows — label full-width on top ── */
  .dim-row {
    flex-wrap: wrap !important;
    align-items: stretch !important;
  }
  .dim-row-label {
    width: 100% !important;
    padding: 14px 16px 4px !important;
    font-size: 12px !important;
  }
  .dim-row-bar {
    flex: 1 !important;
    padding: 6px 12px 14px !important;
  }
  .dim-row-delta {
    padding: 6px 12px 14px !important;
    width: auto !important;
  }

  /* ── Results: Above / Below — single column ── */
  .dim-grid {
    grid-template-columns: 1fr !important;
  }

  /* ── Results: CTA section ── */
  .cta-section {
    padding: 36px 20px !important;
  }

  /* ── Intro: bullets row — stack vertically ── */
  .intro-bullets {
    flex-direction: column !important;
  }
  .intro-bullets > div {
    border-right: none !important;
    border-bottom: 1px solid rgba(255,255,255,0.07);
    padding: 12px 0 !important;
  }
  .intro-bullets > div:last-child {
    border-bottom: none !important;
  }

  /* ── Intro: stats grid — stack vertically ── */
  .stats-grid {
    flex-direction: column !important;
    gap: 1px !important;
  }
}
 /* PDF view: maturity score card — stack on mobile */
  .pdf-tier-card {
    flex-direction: column !important;
    align-items: center !important;
    gap: 20px !important;
  }
  .pdf-tier-card .pdf-tier-right {
    border-left: none !important;
    border-top: 1.5px solid rgba(0,0,0,0.08) !important;
    padding-left: 0 !important;
    padding-top: 20px !important;
    text-align: center !important;
    width: 100% !important;
  }
body:not(.rtl) .elementor-174880 .elementor-element.elementor-element-cda9178 {
    left: 0px;
    display: none;
}
  /* PDF view: Above / Below — single column */
  .pdf-above-below {
    flex-direction: column !important;
  }
  @media (max-width: 544px) {
    h1, .entry-content h1 {
        font-size: 22px !important;
    }
}
</style>
</head>
<body>

<div id="gf-364-source" style="display:none" aria-hidden="true">
  <?php gravity_form( 364, true, true, false, '', true ); ?>
</div>

<div id="app"></div>

<script>
/* ═══════════════════════════════════════════════════════════
   DATA
═══════════════════════════════════════════════════════════ */
const QUESTIONS = [
  {
    id:"awareness", dimension:"Awareness & Confidence", icon:"◎",
    question:"How would you rate your procurement team's understanding of agentic AI capabilities and their relevance to your organization?",
    insight:"The Index found that while 77% of procurement leaders are personally confident about agentic AI, only 60% believe their teams share that understanding — creating a dangerous execution gap.",
    options:[
      {label:"No meaningful exposure to agentic AI concepts",score:1},
      {label:"General awareness exists, but unclear on procurement-specific relevance",score:2},
      {label:"Leadership understands the opportunity; teams are still catching up",score:3},
      {label:"Structured education underway across leadership and operational teams",score:4},
      {label:"Deep, aligned understanding across all levels with hands-on experience",score:5}
    ],
    benchmark:3.5, benchmarkLabel:"Index avg: 3.5 — 60% team confidence"
  },
  {
    id:"governance", dimension:"Governance & Control", icon:"⬡",
    question:"How prepared is your organization to monitor, audit, and govern agentic AI systems operating within procurement?",
    insight:"Fewer than half of CPOs surveyed feel confident in their ability to monitor and control agentic AI — the #1 governance concern is loss of human oversight.",
    options:[
      {label:"No governance frameworks or monitoring capabilities exist",score:1},
      {label:"We recognize the need but have no formalized approach",score:2},
      {label:"Early-stage collaboration with IT on monitoring and control frameworks",score:3},
      {label:"Governance structures defined and applied to active pilot use cases",score:4},
      {label:"Comprehensive auditability, escalation paths, and human-override protocols",score:5}
    ],
    benchmark:2.8, benchmarkLabel:"Index avg: 2.8 — <50% feel governance-ready"
  },
  {
    id:"architecture", dimension:"Architecture & Strategy", icon:"△",
    question:"What architectural approach best describes your agentic AI deployment strategy for Source-to-Pay?",
    insight:"65% of executives want orchestrated agentic workflows — not point agents. They also prefer pre-built agents designed to interoperate, not custom single-purpose bots stitched together.",
    options:[
      {label:"No defined strategy — still in exploratory mode",score:1},
      {label:"Deploying individual point agents for isolated tasks",score:2},
      {label:"Point agents with a roadmap to eventually connect them",score:3},
      {label:"Pre-built, interoperable agents integrated within our S2P suite",score:4},
      {label:"Orchestrated end-to-end agentic workflows across the S2P ecosystem",score:5}
    ],
    benchmark:3.8, benchmarkLabel:"Index avg: 3.8 — 65% target orchestrated workflows"
  },
  {
    id:"deployment", dimension:"Deployment Maturity", icon:"◈",
    question:"Where does your organization currently stand in deploying agentic AI across S2P processes?",
    insight:"The majority of organizations are still in evaluation or pilot phases. Only 20–30% report active deployment, concentrated in analytics and P2P efficiency areas.",
    options:[
      {label:"Agentic AI is not on our technology roadmap",score:1},
      {label:"Actively evaluating vendors, use cases, and feasibility",score:2},
      {label:"Running 1–2 proof-of-concept pilots in defined process areas",score:3},
      {label:"Live deployments in 2–4 S2P process areas with measured outcomes",score:4},
      {label:"Scaled deployments across multiple S2P processes with autonomous workflows",score:5}
    ],
    benchmark:2.4, benchmarkLabel:"Index avg: 2.4 — Most still evaluating or piloting"
  },
  {
    id:"tailspend", dimension:"Tail Spend & Autonomous Negotiation", icon:"◇",
    question:"How is your organization approaching tail spend management, and what role does AI play?",
    insight:"86% of procurement leaders would consider AI agents for autonomous tail spend negotiation. Yet only 36% are satisfied with their current tail spend approach — making this the top proving ground.",
    options:[
      {label:"Tail spend is largely untracked and deprioritized",score:1},
      {label:"Some visibility but less than 25% is actively managed",score:2},
      {label:"Managing 26–50% with growing interest in AI-powered approaches",score:3},
      {label:"Piloting AI agents for negotiation in defined low-risk categories",score:4},
      {label:"AI agents autonomously negotiating with policy guardrails and human escalation",score:5}
    ],
    benchmark:2.6, benchmarkLabel:"Index avg: 2.6 — 86% open to AI; only 36% satisfied today"
  },
  {
    id:"readiness", dimension:"Organizational Readiness", icon:"⬢",
    question:"How mature is your organization across data quality, integration, talent, and change management for agentic AI?",
    insight:"The Index reveals a clear maturity gap: organizations are significantly more ready in technology infrastructure than in strategy, governance, change management, and skills development.",
    options:[
      {label:"Material gaps across data, integration, skills, and change management",score:1},
      {label:"Cloud and data infrastructure exists, but skills and governance trail behind",score:2},
      {label:"Mixed maturity — strong in platform areas, weak in people and process",score:3},
      {label:"Active investment in upskilling, integration, and organizational design",score:4},
      {label:"Mature across all dimensions — technology, governance, skills, and change",score:5}
    ],
    benchmark:2.7, benchmarkLabel:"Index avg: 2.7 — Tech leads; skills lag significantly"
  },
  {
    id:"practices", dimension:"Practices & Execution Discipline", icon:"✷",
    question:"Which best characterizes your organization's current agentic AI operational practices?",
    insight:"63% have embraced experimentation, but only 41% have a Center of Excellence and just 19% allow autonomous agent decisions — even within defined thresholds.",
    options:[
      {label:"Ad hoc exploration with no formal practice framework",score:1},
      {label:"Some experimentation and proof of concepts, informally managed",score:2},
      {label:"Defined KPIs, structured pilots, and active vendor evaluations",score:3},
      {label:"CoE established; processes reimagined; service levels updated for AI",score:4},
      {label:"Strategic alignment complete — org restructuring and autonomous thresholds live",score:5}
    ],
    benchmark:2.5, benchmarkLabel:"Index avg: 2.5 — 63% experiment; 19% allow autonomy"
  }
];

const MATURITY_TIERS = [
  {max:1.8, label:"Pre-Awareness", tag:"Stage 0", color:"#DC2626", colorLight:"#FCA5A5", desc:"Agentic AI has not entered the procurement conversation. The window to lead is open — but closing fast."},
  {max:2.6, label:"Exploring",    tag:"Stage 1", color:"#D97706", colorLight:"#FCD34D", desc:"Interest is forming but no structured approach exists. This is where the majority of the Index sits today — parity, not advantage."},
  {max:3.4, label:"Emerging",     tag:"Stage 2", color:"#2563EB", colorLight:"#7DD3FC", desc:"Active pilots and growing organizational conviction. You are pulling ahead of the average, but execution gaps can stall momentum."},
  {max:4.2, label:"Advancing",    tag:"Stage 3", color:"#059669", colorLight:"#6EE7B7", desc:"Structured deployment with strong foundations across technology and organization. Top quartile positioning within the Index."},
  {max:5.1, label:"Leading",      tag:"Stage 4", color:"#2177cd", colorLight:"#C4B5FD", desc:"Orchestrated agentic workflows operating at scale with governance, measurable outcomes, and organizational alignment."}
];

/* ═══════════════════════════════════════════════════════════
   STATE
═══════════════════════════════════════════════════════════ */
const state = {
  screen: 'intro',
  qIdx: 0,
  answers: {},
  sel: null,
  showEmailModal: false,
  gfSubmitted: false
};

/* ═══════════════════════════════════════════════════════════
   HELPERS
═══════════════════════════════════════════════════════════ */
function getTier(s) { return MATURITY_TIERS.find(t => s < t.max) || MATURITY_TIERS[4]; }
function getScores() { return QUESTIONS.map(q => state.answers[q.id] || 0); }
function getBenchmarks() { return QUESTIONS.map(q => q.benchmark); }
function avg(arr) { return arr.reduce((a,b)=>a+b,0)/arr.length; }

function radarSVG(scores, benchmarks, labels, forPrint) {
  const SIZE=380, cx=190, cy=190, R=130;
  const n=labels.length, step=(2*Math.PI)/n, off=-Math.PI/2;
  const pt = (i,v) => ({
    x: cx+(v/5)*R*Math.cos(off+i*step),
    y: cy+(v/5)*R*Math.sin(off+i*step)
  });
  const poly = vals => vals.map((v,i)=>pt(i,v)).map(p=>`${p.x.toFixed(1)},${p.y.toFixed(1)}`).join(' ');
  const gc  = forPrint ? 'rgba(0,0,0,0.07)'  : 'rgba(255,255,255,0.06)';
  const ac  = forPrint ? 'rgba(0,0,0,0.04)'  : 'rgba(255,255,255,0.04)';
  const lc  = forPrint ? '#64748B' : '#B0BFD6';
  const sbg = forPrint ? '#fff' : '#0E2247';

  let s = `<svg viewBox="0 0 ${SIZE} ${SIZE}" style="width:100%;max-width:380px">
  <defs>
    <linearGradient id="radGrad" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%"   stop-color="#2461db" stop-opacity="0.22"/>
      <stop offset="100%" stop-color="#2177cd" stop-opacity="0.08"/>
    </linearGradient>
  </defs>`;

  for(let l=1;l<=5;l++) s+=`<polygon points="${poly(Array(n).fill(l))}" fill="none" stroke="${gc}" stroke-width="1"/>`;
  labels.forEach((_,i)=>{const p=pt(i,5);s+=`<line x1="${cx}" y1="${cy}" x2="${p.x.toFixed(1)}" y2="${p.y.toFixed(1)}" stroke="${ac}"/>`;});
  s+=`<polygon points="${poly(benchmarks)}" fill="rgba(229,185,78,0.07)" stroke="#D4A853" stroke-width="1.5" stroke-dasharray="4 3" opacity="0.9"/>`;
  s+=`<polygon points="${poly(scores)}" fill="url(#radGrad)" stroke="#2461db" stroke-width="2.2"/>`;
  scores.forEach((v,i)=>{const p=pt(i,v);s+=`<circle cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="4.5" fill="#2461db" stroke="${sbg}" stroke-width="2"/>`;});
  benchmarks.forEach((v,i)=>{const p=pt(i,v);s+=`<circle cx="${p.x.toFixed(1)}" cy="${p.y.toFixed(1)}" r="3" fill="#D4A853" stroke="${sbg}" stroke-width="1.5"/>`;});
  labels.forEach((label,i)=>{
    const p=pt(i,6.3);
    const anchor=p.x<cx-20?'end':p.x>cx+20?'start':'middle';
    const words=label.split(/\s+/), mid=Math.ceil(words.length/2);
    s+=`<text text-anchor="${anchor}" dominant-baseline="central" fill="${lc}" font-size="9.5" font-family="Inter,sans-serif" font-weight="500">
      <tspan x="${p.x.toFixed(1)}" y="${(p.y-6).toFixed(1)}">${words.slice(0,mid).join(' ')}</tspan>
      <tspan x="${p.x.toFixed(1)}" y="${(p.y+7).toFixed(1)}">${words.slice(mid).join(' ')}</tspan>
    </text>`;
  });
  s+=`</svg>`;
  return s;
}

/* ═══════════════════════════════════════════════════════════
   GRAVITY FORMS HOOK
═══════════════════════════════════════════════════════════ */
function _onGF364Confirmed() {
  if (state.gfSubmitted) return;
  state.gfSubmitted = true;
  setTimeout(function() {
    state.showEmailModal = false;
    state.screen = 'pdf';
    render();
  }, 1600);
}

if (typeof gform !== 'undefined' && gform.addAction) {
  gform.addAction('gform_confirmation_loaded', function(formId) {
    if (parseInt(formId, 10) === 364) _onGF364Confirmed();
  });
}

document.addEventListener('DOMContentLoaded', function() {
  if (typeof jQuery !== 'undefined') {
    jQuery(document).on('gform_confirmation_loaded', function(e, formId) {
      if (parseInt(formId, 10) === 364) _onGF364Confirmed();
    });
  }
});

/* ═══════════════════════════════════════════════════════════
   ACTIONS
═══════════════════════════════════════════════════════════ */
function startAssessment() { state.screen='question'; state.qIdx=0; state.sel=null; render(); }
function selectOption(score) { state.sel=score; render(); }

function goNext() {
  if(state.sel===null) return;
  state.answers[QUESTIONS[state.qIdx].id]=state.sel;
  state.sel=null;
  if(state.qIdx<QUESTIONS.length-1){ state.qIdx++; render(); }
  else { state.screen='results'; render(); triggerBars(); }
}

function goBack() {
  if(state.qIdx===0) return;
  state.qIdx--;
  state.sel = state.answers[QUESTIONS[state.qIdx].id] || null;
  render();
}

function restart() {
  Object.assign(state,{screen:'intro',qIdx:0,answers:{},sel:null,showEmailModal:false,gfSubmitted:false});
  render();
}

function handleDownloadClick() {
  if (state.gfSubmitted) {
    state.screen = 'pdf';
    render();
  } else {
    state.showEmailModal = true;
    render();
  }
}

function closeModal() { state.showEmailModal=false; render(); }

function _mountGF() {
  requestAnimationFrame(function() {
    var source = document.getElementById('gf-364-source');
    var target = document.getElementById('gf-364-modal');
    if (!source || !target || target.children.length > 0) return;
    var clone = source.cloneNode(true);
    clone.style.display = 'block';
    clone.removeAttribute('aria-hidden');
    clone.removeAttribute('id');
    target.appendChild(clone);
  });
}

function goBackFromPDF() { state.screen='results'; render(); triggerBars(); }
function printPDF()      { window.print(); }

function triggerBars() {
  requestAnimationFrame(function(){
    setTimeout(function(){
      document.querySelectorAll('.bar-fill').forEach(function(b){ b.style.width=b.dataset.target; });
    },280);
  });
}

/* ═══════════════════════════════════════════════════════════
   BACKGROUND LAYER
═══════════════════════════════════════════════════════════ */
function bgLayer() {
  return `
  <div style="position:fixed;inset:0;background-image:linear-gradient(rgba(255,255,255,0.015) 1px,transparent 1px),linear-gradient(90deg,rgba(255,255,255,0.015) 1px,transparent 1px);background-size:64px 64px;pointer-events:none;z-index:0"></div>
  <div style="position:fixed;top:-180px;left:50%;transform:translateX(-50%);width:860px;height:620px;background:radial-gradient(ellipse,rgba(36,97,219,0.07),transparent 70%);pointer-events:none;z-index:0"></div>`;
}

/* ═══════════════════════════════════════════════════════════
   SCREEN: INTRO
═══════════════════════════════════════════════════════════ */
function renderIntro() {
  var bullets = [
    {icon:'📊', text:'Know where you stand vs. peers on adoption, governance, and readiness'},
    {icon:'🔍', text:'Identify the gaps that will determine who leads and who follows in 12 months'},
    {icon:'📋', text:'Build a board-ready case for agentic AI investment with third-party data'}
  ];
  var stats = [
    {n:'78%', l:'Respondents with $1B+ revenue'},
    {n:'84%', l:'Headquartered in NA, EU or UK'},
    {n:'60%', l:'Managing $1B+ annual spend'}
  ];

  return `
  <div style="min-height:100vh;display:flex;flex-direction:column;justify-content:center;align-items:center;padding:56px 24px;text-align:center;background:#001a5e;position:relative;overflow:hidden">
    ${bgLayer()}
    <div style="position:relative;z-index:1;max-width:720px;width:100%">
      <div style="display:inline-flex;align-items:center;gap:10px;border:1px solid rgba(255,255,255,0.12);border-radius:100px;padding:9px 22px;font-family:'Inter',sans-serif;font-size:13px;font-weight:500;letter-spacing:2.5px;text-transform:uppercase;color:#00F3FF;margin-bottom:40px;animation:fadeUp .8s ease both">◈ The Hackett Group × Zycus — 2026</div>
      <h1 style="font-family:'Inter',sans-serif;font-size:clamp(32px,5.2vw,46px);font-weight:700;line-height:1.1;color:#FFFFFF;margin-bottom:20px;text-transform:capitalize;animation:fadeUp .8s .1s ease both">How Does Your Agentic AI <br> Readiness Compare?</h1>
      <p style="font-size:clamp(14px,1.8vw,17px);line-height:1.75;color:#B0BFD6;max-width:560px;margin:0 auto 44px;animation:fadeUp .8s .2s ease both">Benchmark your procurement organization against The Hackett Group's 2026 Agentic AI in Procurement Adoption Index — the first industry study of its kind — across seven critical dimensions.</p></br>
      <div style="max-width:700px;width:100%;margin:0 auto 44px;animation:fadeUp .8s .3s ease both">
        <div style="border:2px solid #ffffff;border-radius:14px;padding:28px 32px;text-align:left">
          <div style="font-family:'Inter',sans-serif;font-size:9.5px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:#00F3FF;margin-bottom:16px">Why This Report Matters</div>
          <div style="font-size:14.5px;line-height:1.8;color:#B0BFD6"><span style="color:#E8EDF5;font-weight:600">Agentic AI is poised to be the fastest-adopted technology across Source-to-Pay</span> — yet most organizations lack the strategy, governance, and skills to capture its value. This Index, based on direct interviews with procurement leaders at companies managing over <span style="color:#E8EDF5;font-weight:500">$1B+ in annual spend</span>, provides the first empirical benchmark of where the market truly stands.</div>
          <div class="intro-bullets" style="margin-top:18px;padding-top:16px;border-top:1px solid rgba(255,255,255,0.07);display:flex;gap:0">
            ${bullets.map((b,i)=>`<div style="flex:1;padding:0 12px;border-right:${i<2?'1px solid rgba(255,255,255,0.07)':'none'}"><div style="font-size:18px;margin-bottom:6px">${b.icon}</div><div style="font-size:12px;line-height:1.6;color:#cbd7e8">${b.text}</div></div>`).join('')}
          </div>
        </div>
      </div>
      <div class="stats-grid" style="max-width:700px;margin:0 auto 48px;animation:fadeUp .8s .4s ease both">
        ${stats.map(s=>`<div style="flex:1;padding:24px 16px;text-align:center"><div style="font-family:'Inter',sans-serif;font-size:30px;font-weight:700;color:#00F3FF;margin-bottom:6px">${s.n}</div><div style="font-size:11px;color:#cbd7e8;line-height:1.4">${s.l}</div></div>`).join('')}
      </div>
      <button onclick="startAssessment()" class="btn-primary" style="font-size:15px;padding:16px 44px;animation:fadeUp .8s .5s ease both, pulseGlow 3s 1.5s ease-in-out infinite">Begin Assessment <span style="font-size:18px">→</span></button>
      <div style="margin-top:14px;font-size:13px;color:#cbd7e8;animation:fadeUp .8s .55s ease both">7 questions · ~4 minutes · Instant scorecard</div>
      <div style="font-family:'Inter',sans-serif;font-size:10px;color:#cbd7e8;margin-top:28px;letter-spacing:.5px;animation:fadeUp .8s .6s ease both">Source: The Hackett Group® Agentic AI in Procurement Adoption Index – 2026</div>
    </div>
  </div>`;
}

/* ═══════════════════════════════════════════════════════════
   SCREEN: QUESTION
═══════════════════════════════════════════════════════════ */
function renderQuestion() {
  var q = QUESTIONS[state.qIdx];
  var progress = (state.qIdx / QUESTIONS.length) * 100;
  var isLast = state.qIdx === QUESTIONS.length - 1;

  var options = q.options.map(function(opt){
    var sel = state.sel === opt.score;
    return `<button onclick="selectOption(${opt.score})" class="option-btn${sel?' selected':''}">
      <div class="opt-radio"><div class="opt-dot" style="transform:${sel?'scale(1)':'scale(0)'}"></div></div>
      <span class="opt-text" style="color:${sel?'#FFFFFF':'#B0BFD6'}">${opt.label}</span>
    </button>`;
  }).join('');

  return `
  <div style="min-height:100vh;display:flex;flex-direction:column;background:#001a5e;position:relative;overflow:hidden">
    ${bgLayer()}
    <div style="position:relative;z-index:1;display:flex;flex-direction:column;min-height:100vh">
      <div style="padding:16px 32px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid rgba(255,255,255,0.07)">
        <span style="font-family:'Inter',sans-serif;font-size:10px;font-weight:500;letter-spacing:2px;text-transform:uppercase;color:#ffffff;">Agentic AI Readiness</span>
        <span style="font-family:'Inter',sans-serif;font-size:13px;font-weight:500;color:#ffffff">${String(state.qIdx+1).padStart(2,'0')} / ${String(QUESTIONS.length).padStart(2,'0')}</span>
      </div>
      <div style="height:2px;background:rgba(255,255,255,0.06)">
        <div style="height:100%;background:var(--z-grad);width:${progress}%;transition:width .55s cubic-bezier(.16,1,.3,1)"></div>
      </div>
      <div class="q-layout" style="flex:1">
        <div class="q-main">
          <div style="display:flex;align-items:center;gap:8px;font-family:'Inter',sans-serif;font-size:10px;font-weight:500;letter-spacing:2.5px;text-transform:uppercase;color:#6BB5FF;margin-bottom:22px">
            <span style="opacity:.6">${q.icon}</span> ${q.dimension}
          </div>
          <h2 style="font-family:'Inter',sans-serif;font-size:clamp(18px,2.8vw,22px);font-weight:500;line-height:1.4;color:#FFFFFF;margin-bottom:25px">${q.question}</h2>
          <div id="q-options">${options}</div>
        </div>
        <div class="q-sidebar">
          <div class="q-sidebar-inner">
            <div style="font-family:'Inter',sans-serif;font-size:8.5px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:##00F3FF;margin-bottom:14px">From the Index</div>
            <div style="font-size:13px;line-height:1.8;color:#B0BFD6">${q.insight}</div>
            <div style="margin-top:16px;padding-top:14px;border-top:1px solid rgba(255,255,255,0.07);font-family:'Inter',sans-serif;font-size:10px;color:#cbd7e8;line-height:1.4">${q.benchmarkLabel}</div>
          </div>
        </div>
      </div>
      <div class="q-nav">
        <button onclick="goBack()" ${state.qIdx===0?'disabled':''} class="btn-ghost" style="padding:12px 24px;font-size:13px">← Back</button>
        <button onclick="goNext()" class="btn-primary" style="padding:12px 28px;font-size:13px;${state.sel===null?'background:rgba(36,97,219,0.18);color:#7B90B0;box-shadow:none;pointer-events:none;animation:none':''}">${isLast?'View My Results':'Continue →'}</button>
      </div>
    </div>
  </div>`;
}

/* ═══════════════════════════════════════════════════════════
   SCREEN: RESULTS
═══════════════════════════════════════════════════════════ */
function renderResults() {
  var scores    = getScores();
  var benchmarks= getBenchmarks();
  var score     = avg(scores);
  var benchAvg  = avg(benchmarks);
  var tier      = getTier(score);
  var diff      = score - benchAvg;
  var above     = QUESTIONS.filter(function(q){ return (state.answers[q.id]||0)>q.benchmark; });
  var below     = QUESTIONS.filter(function(q){ return (state.answers[q.id]||0)<q.benchmark; });

  var ctaTitle = score < benchAvg
    ? "Close the Gap — Before Your Competitors Do"
    : score > benchAvg+0.5
    ? "You're Ahead. Now Accelerate."
    : "You're at Parity. The Next Move Defines the Gap.";

  var ctaBody = score < benchAvg
    ? `Your organization scores ${(benchAvg-score).toFixed(1)} points below the Index average. See how the Merlin Agentic AI Platform addresses your specific gaps in ${below.slice(0,2).map(function(q){return q.dimension.toLowerCase();}).join(' and ')} with production-grade capabilities — not experiments.`
    : score > benchAvg+0.5
    ? `At ${score.toFixed(1)} vs. the Index average of ${benchAvg.toFixed(1)}, you're positioned to lead. Extend your advantage with Zycus's Merlin Platform — orchestrated agentic workflows across the full Intake-to-Outcomes lifecycle.`
    : `At Index parity, the next 12 months will separate leaders from followers. See how Zycus's Merlin Platform accelerates the shift from piloting to scaled, orchestrated agentic workflows.`;

  var dimRows = QUESTIONS.map(function(q,i){
    var s=state.answers[q.id]||0, b=q.benchmark, d=s-b;
    var dStr=d>0?'+'+d.toFixed(1):d<0?d.toFixed(1):'—';
    var dColor=d>0?'#2DD4A8':d<0?'#F5A623':'#7B90B0';
    var barAccent=d>=0?'#15c19f':'#F5A623';
    return `<div class="dim-row" style="display:flex;align-items:center;background:#142d5ca1;border-bottom:${i<QUESTIONS.length-1?'1px solid rgba(255,255,255,0.07)':'none'}">
      <div class="dim-row-label" style="width:200px;flex-shrink:0;padding:18px 20px;font-size:13px;font-weight:500;color:#B0BFD6">${q.dimension}</div>
      <div class="dim-row-bar" style="flex:1;padding:18px 20px;display:flex;align-items:center;gap:16px">
        <div style="flex:1;height:8px;background:rgba(255,255,255,0.04);border-radius:4px;position:relative">
          <div class="bar-fill" data-target="${((s/5)*100).toFixed(1)}%" style="height:100%;border-radius:4px;background:linear-gradient(90deg,var(--z-blue),${barAccent});width:0%;transition:width 1s cubic-bezier(.16,1,.3,1) ${i*0.08}s"></div>
          <div style="position:absolute;top:-5px;bottom:-5px;left:${(b/5*100).toFixed(1)}%;width:2px;border-radius:1px;background:#E5B94E"></div>
        </div>
        <div style="display:flex;gap:8px;align-items:center;flex-shrink:0;width:105px">
          <span style="font-family:'Inter',monospace;font-size:14px;font-weight:600;color:#FFFFFF;width:32px;text-align:right">${s.toFixed(1)}</span>
          <span style="font-size:10px;color:#ffffff">vs</span>
          <span style="font-family:'Inter',sans-serif;font-size:14px;font-weight:500;color:#E5B94E;width:32px">${b.toFixed(1)}</span>
        </div>
      </div>
      <div class="dim-row-delta" style="width:64px;flex-shrink:0;padding:18px 12px;text-align:center;font-family:'Inter',sans-serif;font-size:12px;font-weight:600;color:${dColor}">${dStr}</div>
    </div>`;
  }).join('');

  var aboveHTML = above.length>0
    ? above.map(function(q){ return `<div style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.07);font-size:13px;color:#B0BFD6;display:flex;justify-content:space-between;align-items:center"><span><span style="color:#2DD4A8;margin-right:8px;font-weight:600">↑</span>${q.dimension}</span><span style="font-family:'Inter',sans-serif;font-size:12px;font-weight:600;color:#2DD4A8">+${((state.answers[q.id]||0)-q.benchmark).toFixed(1)}</span></div>`; }).join('')
    : `<div style="font-size:13px;color:#7B90B0;font-style:italic">No dimensions above index average</div>`;

  var belowHTML = below.length>0
    ? below.map(function(q){ return `<div style="padding:10px 0;border-bottom:1px solid rgba(255,255,255,0.07);font-size:13px;color:#B0BFD6;display:flex;justify-content:space-between;align-items:center"><span><span style="color:#F5A623;margin-right:8px;font-weight:600">↓</span>${q.dimension}</span><span style="font-family:'Inter',sans-serif;font-size:12px;font-weight:600;color:#F5A623">${((state.answers[q.id]||0)-q.benchmark).toFixed(1)}</span></div>`; }).join('')
    : `<div style="font-size:13px;color:#7B90B0;font-style:italic">No dimensions below index average</div>`;

  return `
  <div style="background:#001a5e;min-height:100vh;padding:0 24px 80px;position:relative;overflow:hidden">
    ${bgLayer()}
    <div style="position:relative;z-index:1">
      <div class="results-header" style="text-align:center;padding:60px 24px 52px;border-bottom:1px solid rgba(255,255,255,0.07);margin-bottom:52px">
        <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:500;letter-spacing:3px;text-transform:uppercase;color:#00F3FF;margin-bottom:20px">Your Assessment Results</div>
        <h1 style="font-family:'Inter',sans-serif;font-size:clamp(28px,4.2vw,30px);font-weight:700;line-height:1.15;color:#FFFFFF;margin-bottom:14px;text-transform:capitalize">Agentic AI Readiness Scorecard</h1>
        <p style="font-size:15px;line-height:1.65;color:#B0BFD6;max-width:520px;margin:0 auto">Your responses benchmarked against The Hackett Group's 2026 Agentic AI in Procurement Adoption Index.</p>
      </div>
      <div style="max-width:880px;margin:0 auto">

        <!-- Maturity card -->
        <div class="maturity-card" style="background:${tier.color}0D;border:1px solid #ffffff;border-radius:16px;padding:48px 40px;text-align:center;margin-bottom:40px;position:relative;overflow:hidden">
          <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 50% 0%,${tier.color}09,transparent 60%);pointer-events:none"></div>
          <div style="position:relative">
            <div style="display:inline-block;font-family:'Inter',sans-serif;font-size:9px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;padding:6px 16px;border-radius:100px;background:${tier.color}14;color:#00F3FF;border:1px solid ${tier.color}30;margin-bottom:14px">${tier.tag}</div>
            <div style="display:flex;align-items:baseline;justify-content:center;gap:8px;margin-bottom:8px">
              <span style="font-family:'Inter',sans-serif;font-size:72px;font-weight:700;color:#00F3FF;line-height:1">${score.toFixed(1)}</span>
              <span style="font-family:'Inter',sans-serif;font-size:26px;color:#00F3FF">/ 5.0</span>
            </div>
            <div style="font-size:24px;font-weight:600;color:#00F3FF;margin-bottom:16px">${tier.label}</div>
            <div style="font-size:14.5px;line-height:1.75;color:#B0BFD6;max-width:540px;margin:0 auto">${tier.desc}</div>
            <div style="margin-top:24px;padding-top:20px;border-top:1px solid ${tier.color}18;display:flex;align-items:center;justify-content:center;gap:8px;font-size:14px;color:#B0BFD6;flex-wrap:wrap">
              Index average: <strong style="font-family:'Inter',sans-serif;font-weight:600;color:#00F3FF">${benchAvg.toFixed(1)}</strong>
              <span style="color:#00F3FF">·</span>
              ${diff>0?`<span style="color:#00F3FF;font-weight:600">${diff.toFixed(1)} points above</span>`:diff<0?`<span style="color:#F5A623;font-weight:600">${Math.abs(diff).toFixed(1)} points below</span>`:`<span style="font-weight:500">At index parity</span>`}
            </div>
          </div>
        </div>

        <!-- PDF download bar -->
        <div class="pdf-download-bar" style="background:#426fc3bf;border:1px solid rgba(255,255,255,0.12);border-radius:12px;padding:20px 28px;margin-bottom:48px;display:flex;align-items:center;justify-content:space-between;gap:20px">
          <div style="display:flex;align-items:center;gap:14px">
            <div style="width:42px;height:42px;border-radius:10px;background:rgba(36,97,219,0.1);display:flex;align-items:center;justify-content:center;font-size:20px;flex-shrink:0">📄</div>
            <div>
              <div style="font-size:14px;font-weight:600;color:#FFFFFF;margin-bottom:2px">Download your full scorecard as PDF</div>
              <div style="font-size:12px;color:#B0BFD6">${state.gfSubmitted?'Ready to download':'Includes maturity assessment, dimension benchmarks, and recommended next steps'}</div>
            </div>
          </div>
          <button onclick="handleDownloadClick()" class="pdf-download-btn" style="background:none;color:#ffffff;border:2px solid #ffffff;border-radius:30px;padding:11px 24px;font-size:13px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer;transition:all .25s;white-space:nowrap;display:flex;align-items:center;gap:6px;box-shadow:${state.gfSubmitted?'0 4px 16px rgba(21,193,159,.22)':'0 4px 16px rgba(36,97,219,.22)'}">
            ${state.gfSubmitted?'↓ Download PDF':'Get PDF →'}
          </button>
        </div>

        <!-- Radar chart -->
        <div style="margin-bottom:56px">
          <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:#ffffff;margin-bottom:24px">Dimensional Profile</div>
          <div style="background:#426fc3bf;border:1px solid rgba(255,255,255,0.07);border-radius:16px;padding:32px 24px;display:flex;flex-direction:column;align-items:center">
            <div style="display:flex;gap:32px;margin-bottom:20px">
              <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#ffffff"><div style="width:18px;height:2.5px;border-radius:1px;background:#00F3FF"></div> Your Score</div>
              <div style="display:flex;align-items:center;gap:8px;font-size:12px;color:#B0BFD6"><div style="width:18px;border-top:2px dashed #E5B94E"></div> Index Average</div>
            </div>
            ${radarSVG(scores,benchmarks,QUESTIONS.map(function(q){return q.dimension;}))}
          </div>
        </div>

        <!-- Dimension bars -->
        <div style="margin-bottom:56px">
          <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:#ffffff;margin-bottom:24px">Dimension-by-Dimension Comparison</div>
          <div style="border-radius:12px;overflow:hidden;border:1px solid rgba(255,255,255,0.07)">${dimRows}</div>
        </div>

        <!-- Above / Below Index -->
        <div class="dim-grid" style="margin-bottom:56px">
          <div style="background:rgba(45,212,168,0.05);border:1px solid rgba(45,212,168,0.18);border-radius:12px;padding:28px">
            <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#2DD4A8;margin-bottom:18px">Above Index</div>
            ${aboveHTML}
          </div>
          <div style="background:rgba(245,166,35,0.05);border:1px solid rgba(245,166,35,0.18);border-radius:12px;padding:28px">
            <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:#F5A623;margin-bottom:18px">Below Index</div>
            ${belowHTML}
          </div>
        </div>

        <!-- CTA section -->
        <div class="cta-section" style="border:1px solid rgba(255,255,255,0.12);border-radius:16px;padding:56px 44px;text-align:center;position:relative;overflow:hidden;background:#142d5ca1">
          <div style="position:absolute;inset:0;background:radial-gradient(ellipse at 30% 0%,rgba(36,97,219,0.06),transparent 60%),radial-gradient(ellipse at 70% 100%,rgba(229,185,78,0.04),transparent 60%);pointer-events:none"></div>
          <div style="position:relative">
            <div style="font-family:'Inter',sans-serif;font-size:clamp(20px,2.8vw,30px);font-weight:700;line-height:1.3;color:#FFFFFF;margin-bottom:16px">${ctaTitle}</div>
            <div style="font-size:15px;line-height:1.8;color:#B0BFD6;max-width:520px;margin:0 auto 36px">${ctaBody}</div>
            <div class="cta-buttons">
              <a href="/request-a-demo" class="btn btn-primary" role="button">Book an Executive Briefing →</a>
              <button onclick="handleDownloadClick()" class="btn-gold-ghost">↓ Download Full Report</button>
              <button onclick="restart()" class="btn-ghost">Retake Assessment</button>
            </div>
          </div>
        </div>

        <div style="text-align:center;padding-top:52px;font-family:'Inter',sans-serif;font-size:10px;color:#b8c2cf;letter-spacing:.3px;line-height:1.9">
          Source: The Hackett Group® Agentic AI in Procurement Adoption Index – 2026<br>
          Developed in partnership with Zycus · Assessment for benchmarking purposes<br>
          © 2026 The Hackett Group, Inc. All Rights Reserved.
        </div>
      </div>
    </div>
  </div>`;
}

/* ═══════════════════════════════════════════════════════════
   GF MODAL
═══════════════════════════════════════════════════════════ */
function renderEmailModal() {
  return `
  <div style="position:fixed;inset:0;z-index:1000;display:flex;align-items:center;justify-content:center;padding:24px">
    <div onclick="closeModal()" style="position:absolute;inset:0;background:rgba(4,10,24,0.88);backdrop-filter:blur(8px)"></div>
    <div style="position:relative;background:#0f3d92;border:1px solid rgba(255,255,255,0.12);border-radius:20px;padding:40px 36px;max-width:520px;width:100%;animation:modalIn .35s ease both;max-height:90vh;overflow-y:auto">
      <button onclick="closeModal()" style="position:absolute;top:16px;right:16px;background:none;border:none;color:#7B90B0;font-size:22px;cursor:pointer;padding:4px 8px;line-height:1;z-index:1">×</button>
      <div style="text-align:center;margin-bottom:28px">
        <div style="font-family:'Inter',sans-serif;font-size:9px;font-weight:600;letter-spacing:2.5px;text-transform:uppercase;color:#00F3FF;margin-bottom:12px">Download Your Scorecard</div>
        <h2 style="font-family:'Inter',sans-serif;font-size:26px;font-weight:700;color:#FFFFFF;line-height:1.2;margin-bottom:8px">Get Your Personalized<br>Readiness Report as PDF</h2>
        <p style="font-size:13px;color:#7B90B0;line-height:1.6">Complete scorecard with benchmarks, maturity assessment, and recommended next steps.</p>
      </div>
      <div id="gf-364-modal"></div>
      <div style="text-align:center;margin-top:16px;font-size:11px;color:#ffffff;line-height:1.5">By downloading, you agree to receive insights from Zycus. Unsubscribe anytime.</div>
    </div>
  </div>`;
}

/* ═══════════════════════════════════════════════════════════
   SCREEN: PDF VIEW  (print-ready)
═══════════════════════════════════════════════════════════ */
function renderPDF() {
  var scores     = getScores();
  var benchmarks = getBenchmarks();
  var score      = avg(scores);
  var benchAvg   = avg(benchmarks);
  var tier       = getTier(score);
  var diff       = score - benchAvg;
  var above      = QUESTIONS.filter(function(q){ return (state.answers[q.id]||0)>q.benchmark; });
  var below      = QUESTIONS.filter(function(q){ return (state.answers[q.id]||0)<q.benchmark; });
  var dateStr    = new Date().toLocaleDateString('en-US',{year:'numeric',month:'long',day:'numeric'});

  var nextSteps = diff < 0
    ? `Your organization scores <strong>${Math.abs(diff).toFixed(1)} points below the Index average</strong> in ${below.length} of 7 dimensions. The most critical gaps are in <strong>${below.slice(0,3).map(function(q){return q.dimension;}).join(', ')}</strong>. We recommend scheduling an Executive Briefing to explore how the Merlin Agentic AI Platform can address these gaps with production-grade capabilities — from guided intake to autonomous negotiation.`
    : diff > 0.5
    ? `At <strong>${score.toFixed(1)} vs. the Index average of ${benchAvg.toFixed(1)}</strong>, your organization is positioned in the top tier. To sustain this advantage, focus on scaling orchestrated agentic workflows across the full Intake-to-Outcomes lifecycle and establishing measurable ROI frameworks for board-level reporting.`
    : `Your organization is <strong>at Index parity</strong> — the critical inflection point. The next 12 months will separate leaders from followers. We recommend prioritizing <strong>${below.length>0?below.slice(0,2).map(function(q){return q.dimension.toLowerCase();}).join(' and '):'governance and scaled deployment'}</strong> to move decisively into the Advancing tier.`;

  return `
  <style>@media print{.no-print{display:none!important}body{margin:0;background:#fff}#pdf-content{max-width:100%!important}}</style>

  <div class="no-print" style="position:sticky;top:0;z-index:100;background:#001a5e;border-bottom:1px solid rgba(255,255,255,0.12);padding:14px 32px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
    <button onclick="goBackFromPDF()" class="btn-ghost" style="padding:10px 20px;font-size:13px">← Back to Results</button>
    <div style="display:flex;gap:12px;align-items:center;flex-wrap:wrap">
      <span style="font-size:12px;color:#7B90B0">Use "Save as PDF" in the print dialog</span>
      <button onclick="printPDF()" style="background:var(--z-grad);color:#fff;border:none;border-radius:8px;padding:10px 24px;font-size:13px;font-weight:600;font-family:'Inter',sans-serif;cursor:pointer;display:flex;align-items:center;gap:6px;box-shadow:0 4px 16px var(--z-grad-shadow)">🖨️ Save as PDF</button>
    </div>
  </div>

  <div id="pdf-content" style="background:#FFFFFF;color:#1E293B;font-family:'Inter',sans-serif;max-width:820px;margin:0 auto;padding:0">
    <div style="background:linear-gradient(160deg,#063396 0%,#0a3ba8 55%,#0546d9 100%);padding:30px 30px;display:flex;justify-content:space-between;align-items:flex-start">
      <div>
        <div style="font-size:10px;font-weight:600;letter-spacing:3px;text-transform:uppercase;color:#00F3FF;margin-bottom:8px;font-family:'Inter',sans-serif">The Hackett Group × Zycus</div>
        <div style="font-size:28px;font-weight:700;color:#fff;font-family:'Inter',sans-serif;line-height:1.15;margin-bottom:4px">Agentic AI Readiness Scorecard</div>
        <div style="font-size:12px;color:#7B90B0;font-family:'Inter',sans-serif">2026 Procurement Adoption Index — Personalized Assessment</div>
      </div>
      <div style="text-align:right;padding-top:4px">
        <div style="font-size:11px;color:#7B90B0">${dateStr}</div>
      </div>
    </div>

    <div style="padding:30px 20px">
      <div class="pdf-tier-card" style="border:2.5px solid ${tier.color};border-radius:14px;padding:28px 36px;margin-bottom:36px;display:flex;align-items:center;gap:36px;background:${tier.color}08">
        <div style="text-align:center;min-width:150px">
          <div style="font-family:'Inter',monospace;font-size:9px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:${tier.color};margin-bottom:6px">${tier.tag}</div>
          <div style="font-size:60px;font-weight:800;color:${tier.color};line-height:1;font-family:'Inter',sans-serif">${score.toFixed(1)}</div>
          <div style="font-size:13px;color:#64748B;margin-top:4px">out of 5.0</div>
        </div>
       <div class="pdf-tier-right" style="border-left:2px solid ${tier.color}25;padding-left:32px;flex:1">
          <div style="font-size:22px;font-weight:700;color:${tier.color};margin-bottom:8px">${tier.label}</div>
          <div style="font-size:13.5px;line-height:1.7;color:#475569">${tier.desc}</div>
          <div style="margin-top:14px;font-size:13px;color:#64748B">
            Index average: <strong style="font-family:'Inter',sans-serif;color:#B8860B">${benchAvg.toFixed(1)}</strong>
            — ${diff>0?`<span style="color:#059669;font-weight:600">You are ${diff.toFixed(1)} points above</span>`:diff<0?`<span style="color:#D97706;font-weight:600">You are ${Math.abs(diff).toFixed(1)} points below</span>`:'<span>At index parity</span>'}
          </div>
        </div>
      </div>

      <div style="text-align:center;margin-bottom:32px">
        <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#94A3B8;margin-bottom:16px;text-align:left">Dimensional Profile</div>
        <div style="display:flex;justify-content:center;gap:28px;margin-bottom:12px">
          <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#64748B"><div style="width:16px;height:2.5px;border-radius:1px;background:#2461db"></div> Your Score</div>
          <div style="display:flex;align-items:center;gap:6px;font-size:11px;color:#64748B"><div style="width:16px;border-top:2px dashed #D4A853"></div> Index Average</div>
        </div>
        <div style="display:inline-block">${radarSVG(scores,benchmarks,QUESTIONS.map(function(q){return q.dimension;}),true)}</div>
      </div>

      <div style="margin-bottom:32px">
        <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:700;letter-spacing:2.5px;text-transform:uppercase;color:#94A3B8;margin-bottom:14px">Dimension-by-Dimension Comparison</div>
        <table style="width:100%;border-collapse:collapse;border:1px solid #E2E8F0;font-size:13px">
          <thead>
            <tr style="background:#F8FAFC">
              <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;color:#64748B;border-bottom:2px solid #E2E8F0">Dimension</th>
              <th style="padding:10px 16px;text-align:left;font-size:11px;font-weight:600;color:#64748B;border-bottom:2px solid #E2E8F0">Score vs Index</th>
              <th style="padding:10px 8px;text-align:center;font-size:11px;font-weight:700;color:#2461db;border-bottom:2px solid #E2E8F0;width:40px">You</th>
              <th style="padding:10px 4px;text-align:center;font-size:9px;color:#94A3B8;border-bottom:2px solid #E2E8F0;width:20px">vs</th>
              <th style="padding:10px 8px;text-align:center;font-size:11px;font-weight:700;color:#B8860B;border-bottom:2px solid #E2E8F0;width:40px">Idx</th>
              <th style="padding:10px 12px;text-align:center;font-size:11px;font-weight:600;color:#64748B;border-bottom:2px solid #E2E8F0;width:56px">Delta</th>
            </tr>
          </thead>
          <tbody>
            ${QUESTIONS.map(function(q){
              var s=state.answers[q.id]||0, b=q.benchmark, d=s-b;
              var dStr=d>0?'+'+d.toFixed(1):d<0?d.toFixed(1):'—';
              var dColor=d>0?'#059669':d<0?'#D97706':'#94A3B8';
              var barEnd=d>=0?'#15c19f':'#D97706';
              return `<tr>
                <td style="padding:12px 16px;font-weight:500;color:#334155;border-bottom:1px solid #E2E8F0">${q.dimension}</td>
                <td style="padding:12px 16px;border-bottom:1px solid #E2E8F0">
                  <div style="position:relative;height:10px;background:#F1F5F9;border-radius:5px">
                    <div style="height:100%;border-radius:5px;width:${(s/5*100).toFixed(0)}%;background:linear-gradient(90deg,#2461db,${barEnd})"></div>
                    <div style="position:absolute;top:-3px;bottom:-3px;left:${(b/5*100).toFixed(0)}%;width:2px;background:#D4A853;border-radius:1px"></div>
                  </div>
                </td>
                <td style="padding:12px 8px;border-bottom:1px solid #E2E8F0;text-align:center;font-family:'Inter',sans-serif;font-size:13px;font-weight:600;color:#1E293B">${s.toFixed(1)}</td>
                <td style="padding:12px 4px;border-bottom:1px solid #E2E8F0;text-align:center;font-size:10px;color:#CBD5E1"></td>
                <td style="padding:12px 8px;border-bottom:1px solid #E2E8F0;text-align:center;font-family:'Inter',sans-serif;font-size:13px;font-weight:500;color:#B8860B">${b.toFixed(1)}</td>
                <td style="padding:12px 12px;border-bottom:1px solid #E2E8F0;text-align:center;font-family:'Inter',sans-serif;font-size:12px;font-weight:700;color:${dColor}">${dStr}</td>
              </tr>`;
            }).join('')}
          </tbody>
        </table>
      </div>

     <div class="pdf-above-below" style="display:flex;gap:16px;margin-bottom:32px">
        <div style="flex:1;background:#F0FDF9;border:1.5px solid #A7F3D0;border-radius:10px;padding:20px 22px">
          <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#059669;margin-bottom:14px">Above Index</div>
          ${above.length>0?above.map(function(q){ return `<div style="padding:7px 0;border-bottom:1px solid #D1FAE5;font-size:13px;color:#334155;display:flex;justify-content:space-between"><span><span style="color:#059669;font-weight:700;margin-right:6px">↑</span>${q.dimension}</span><span style="font-family:'Inter',sans-serif;font-size:12px;font-weight:600;color:#059669">+${((state.answers[q.id]||0)-q.benchmark).toFixed(1)}</span></div>`; }).join(''):'<div style="color:#94A3B8;font-size:13px;font-style:italic">No dimensions above index</div>'}
        </div>
        <div style="flex:1;background:#FFFBF0;border:1.5px solid #FDE68A;border-radius:10px;padding:20px 22px">
          <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#D97706;margin-bottom:14px">Below Index</div>
          ${below.length>0?below.map(function(q){ return `<div style="padding:7px 0;border-bottom:1px solid #FEF3C7;font-size:13px;color:#334155;display:flex;justify-content:space-between"><span><span style="color:#D97706;font-weight:700;margin-right:6px">↓</span>${q.dimension}</span><span style="font-family:'Inter',sans-serif;font-size:12px;font-weight:600;color:#D97706">${((state.answers[q.id]||0)-q.benchmark).toFixed(1)}</span></div>`; }).join(''):'<div style="color:#94A3B8;font-size:13px;font-style:italic">No dimensions below index</div>'}
        </div>
      </div>

      <div style="background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:10px;padding:24px 28px;margin-bottom:28px">
        <div style="font-family:'Inter',sans-serif;font-size:10px;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:#64748B;margin-bottom:12px">Recommended Next Steps</div>
        <div style="font-size:13.5px;line-height:1.8;color:#334155">${nextSteps}</div>
      </div>

      <div style="background:linear-gradient(160deg,#063396 0%,#0a3ba8 55%,#0546d9 100%);border-radius:10px;padding:28px 32px;display:flex;align-items:center;justify-content:space-between;margin-bottom:28px">
        <div>
          <div style="font-size:18px;font-weight:700;color:#fff;font-family:'Inter',sans-serif;margin-bottom:4px">Ready to accelerate?</div>
          <div style="font-size:12.5px;color:#B0BFD6;line-height:1.5">Book a 30-minute Executive Briefing with a Zycus procurement AI specialist.</div>
        </div>
        <div style="text-align:right;flex-shrink:0">
          <a href="/request-a-demo" style="font-size:14px;font-weight:700;color:#00F3FF;text-decoration:none;">Book Now</a>
          <div style="font-size:11px;color:#7B90B0;margin-top:4px">or contact your Zycus rep</div>
        </div>
      </div>

      <div style="border-top:1.5px solid #E2E8F0;padding-top:20px;display:flex;justify-content:space-between;align-items:flex-end">
        <div style="font-size:10px;color:#191a1c;line-height:1.7">
          Source: The Hackett Group® Agentic AI in Procurement Adoption Index – 2026<br>
          Developed in partnership with Zycus · Assessment for benchmarking purposes<br>
          © 2026 The Hackett Group, Inc. All Rights Reserved.
        </div>
        <div style="display:flex;gap:20px;align-items:center">
          <div style="font-family:'Inter',sans-serif;font-size:16px;font-weight:700;color:#0A1A3A">⬡ The Hackett Group</div>
          <div style="font-family:'Inter',sans-serif;font-size:15px;font-weight:700;color:#0E2247;letter-spacing:1px">≻ ZYCUS</div>
        </div>
      </div>
    </div>
  </div>`;
}

/* ═══════════════════════════════════════════════════════════
   MAIN RENDER
═══════════════════════════════════════════════════════════ */
function render() {
  var app = document.getElementById('app');
  var html = '';

  if      (state.screen==='intro')    html = renderIntro();
  else if (state.screen==='question') html = renderQuestion();
  else if (state.screen==='results')  html = renderResults();
  else if (state.screen==='pdf')      html = renderPDF();

  if (state.showEmailModal) html += renderEmailModal();

  app.innerHTML = html;

  if (state.screen==='results') triggerBars();

  if (state.showEmailModal) _mountGF();
}

// Kick off
render();
</script>

<?php get_footer(); ?>
