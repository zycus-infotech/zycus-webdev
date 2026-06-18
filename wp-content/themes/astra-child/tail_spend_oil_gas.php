<?php
/*
Template Name: Tail spend — Oil and Gas
Description: Industry-specific Merlin ANA tail spend savings calculator Oil and Gas
*/
get_header();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Merlin ANA Savings Calculator v3.2</title>
  <?php gravity_form_enqueue_scripts(415, true); ?>
  <style>* { margin: 0; padding: 0; box-sizing: border-box; } body { background: #040e24; }</style>
</head>
<body>
  <div id="merlin-ana-calculator"></div>

  <div id="mana-gf-modal"
       role="dialog" aria-modal="true" aria-label="Get Your Savings Report"
       style="display:none;position:fixed;top:0;left:0;width:100%;height:100%;z-index:999999;
              background:rgba(2,8,28,0.88);backdrop-filter:blur(6px);
              align-items:center;justify-content:center;">
    <div id="mana-gf-box"
         style="position:relative;background:linear-gradient(160deg,#041334 0%,#0a3ba8 60%,#1a5beb 100%);
                border:1px solid rgba(255,255,255,0.14);border-radius:20px;
                padding:40px 36px 32px;max-width:500px;width:92%;max-height:92vh;
                overflow-y:auto;box-shadow:0 32px 80px rgba(0,0,0,0.6);">
      <button id="mana-gf-close" aria-label="Close"
              style="position:absolute;top:14px;right:18px;background:none;border:none;
                     color:rgba(255,255,255,0.55);font-size:26px;line-height:1;
                     cursor:pointer;font-family:inherit;transition:color .2s;"
              onmouseover="this.style.color='#fff'"
              onmouseout="this.style.color='rgba(255,255,255,0.55)'">×</button>
      <div style="color:#15c19f;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.08em;margin-bottom:10px;">Almost there</div>
      <h3 style="color:#ffffff;font-size:22px;font-weight:800;margin:0 0 8px;font-family:'Inter',sans-serif;line-height:1.25;">
        Get Your Personalized<br>Savings Projection
      </h3>
      <p style="color:#d5dade;font-size:13px;margin:0 0 24px;line-height:1.6;padding-bottom:10px;">
        Enter your details below and your results will appear instantly — no email required to view.
      </p>
      <div id="mana-gf-form-wrap">
        <div id="mana-gf-form-wrap">
              <?php gravity_form(415, false, false, false, null, true, 1); ?>
          </div>
       
         </div>
  </div>

  <style>
    #mana-gf-modal.is-open { display: flex !important; }
    #mana-gf-box { animation: manaSlideUp .25s ease both; }
    @keyframes manaSlideUp {
      from { opacity:0; transform:translateY(18px) scale(.97); }
      to   { opacity:1; transform:translateY(0) scale(1); }
    }
    #mana-gf-form-wrap .gform_wrapper,
    #mana-gf-form-wrap .gform_wrapper.gravity-theme { background: transparent !important; }
    #mana-gf-form-wrap .gfield label,
    #mana-gf-form-wrap .gfield_label,
    #mana-gf-form-wrap .ginput_complex label,
    #mana-gf-form-wrap .gfield_required {
      color: #d5dade !important; font-family: 'Inter', sans-serif !important;
      font-size: 12px !important; font-weight: 600 !important;
      text-transform: uppercase !important; letter-spacing: 0.05em !important;
    }
    #mana-gf-form-wrap input[type="text"],
    #mana-gf-form-wrap input[type="email"],
    #mana-gf-form-wrap input[type="tel"],
    #mana-gf-form-wrap input[type="number"],
    #mana-gf-form-wrap input[type="url"],
    #mana-gf-form-wrap select,
    #mana-gf-form-wrap textarea {
      background: rgba(255,255,255,0.06) !important;
      border: 1px solid rgba(255,255,255,0.16) !important;
      border-radius: 8px !important; color: #ffffff !important;
      font-family: 'Inter', sans-serif !important; font-size: 14px !important;
      padding: 10px 14px !important; width: 100% !important;
      transition: border-color .2s, background .2s !important;
      -webkit-appearance: none !important;
    }
    #mana-gf-form-wrap input[type="text"]::placeholder,
    #mana-gf-form-wrap input[type="email"]::placeholder,
    #mana-gf-form-wrap input[type="tel"]::placeholder,
    #mana-gf-form-wrap input[type="number"]::placeholder { color: rgba(255,255,255,0.35) !important; }
    #mana-gf-form-wrap input:focus,
    #mana-gf-form-wrap select:focus,
    #mana-gf-form-wrap textarea:focus {
      outline: none !important; border-color: #15c19f !important;
      background: rgba(21,193,159,0.07) !important;
      box-shadow: 0 0 0 3px rgba(21,193,159,0.15) !important;
    }
    #mana-gf-form-wrap select option { background: #0a2040 !important; color: #ffffff !important; }
    #mana-gf-form-wrap .gform_footer input[type="submit"],
    #mana-gf-form-wrap .gform_footer button[type="submit"],
    #mana-gf-form-wrap input.gform_button,
    #mana-gf-form-wrap .gform-button--white,
    #mana-gf-form-wrap .gform_next_button,
    #mana-gf-form-wrap button.gform_button {
      width: 100% !important;
      background: linear-gradient(135deg, #0036b0, #2575fc) !important;
      border: 2px solid #ffffff !important; border-radius: 30px !important;
      color: #ffffff !important; font-family: 'Inter', sans-serif !important;
      font-size: 15px !important; font-weight: 700 !important; padding: 14px !important;
      cursor: pointer !important; transition: background .2s, transform .1s !important;
      letter-spacing: 0.02em !important;
    }
    #mana-gf-form-wrap .gform_footer input[type="submit"]:hover,
    #mana-gf-form-wrap button.gform_button:hover {
      background: #0035af !important; transform: translateY(-1px) !important;
    }
    #mana-gf-form-wrap .gfield_error input,
    #mana-gf-form-wrap .gfield_error select,
    #mana-gf-form-wrap .gfield_error textarea { border-color: #e27d60 !important; }
    #mana-gf-form-wrap .validation_message,
    #mana-gf-form-wrap .gfield_description.validation_message { color: #e27d60 !important; font-size: 11px !important; }
    #mana-gf-form-wrap .gform_validation_errors,
    #mana-gf-form-wrap .gf_progressbar_wrapper,
    #mana-gf-form-wrap .validation_error {
      background: rgba(226,125,96,0.10) !important; border: 1px solid rgba(226,125,96,0.3) !important;
      border-radius: 8px !important; color: #e27d60 !important;
      font-size: 12px !important; padding: 10px 14px !important;
    }
    #mana-gf-form-wrap .gform_confirmation_wrapper,
    #mana-gf-form-wrap .gform_confirmation_message {
      color: #15c19f !important; font-family: 'Inter', sans-serif !important;
      font-size: 14px !important; font-weight: 600 !important;
      text-align: center !important; padding: 20px 0 10px !important;
    }
    #mana-gf-form-wrap .gfield { padding-bottom: 14px !important; }
    #mana-gf-form-wrap .gform_fields { gap: 0 !important; list-style: none !important; padding: 0 !important; }
    #mana-gf-form-wrap .gform_title,
    #mana-gf-form-wrap .gform_description { display: none !important; }
    #mana-gf-form-wrap .gform_footer { padding: 10px 0 0 !important; }
  </style>

  <script>
  function handleFormSubmit() {
    var firstName = document.getElementById('input_415_1').value.trim();
    var email     = document.getElementById('input_415_3').value.trim();
    if (!firstName || !email) {
      alert('Please fill in at least your first name and work email.');
      return;
    }
    var formEl = document.getElementById('gform_415');
    var confEl = document.getElementById('gform_confirmation_wrapper_415');
    if (formEl)  formEl.style.display  = 'none';
    if (confEl)  confEl.style.display  = 'block';
    setTimeout(function() {
      if (window.MerlinANACalculator && window.MerlinANACalculator.triggerResults) {
        window.MerlinANACalculator.triggerResults();
      }
    }, 600);
  }
  </script>

  <script>
(function () {
  'use strict';

  var CONTAINER_ID  = 'merlin-ana-calculator';
  var VERSION       = '3.2.1';
  var MODEL_VERSION = 'v3.2 — Mar 2026 — Methodology v4.0';

  // ─── PAGE-RELOAD RECOVERY ──────────────────────────────────────────────────
  var SS_KEY = 'manaCalcState';

  function saveStateToSession() {
    try {
      var toSave = {
        totalSpend: state.totalSpend, industry: state.industry,
        scenario: state.scenario, geography: state.geography,
        currentSavingsRate: state.currentSavingsRate,
        categories: state.categories,
        activeTab: state.activeTab,
        laborRealization: state.laborRealization,
        dpoOverride: state.dpoOverride, cocOverride: state.cocOverride,
        pendingResults: true
      };
      sessionStorage.setItem(SS_KEY, JSON.stringify(toSave));
    } catch(e) {}
  }

  function loadStateFromSession() {
    try {
      var raw = sessionStorage.getItem(SS_KEY);
      if (!raw) return false;
      var saved = JSON.parse(raw);
      sessionStorage.removeItem(SS_KEY);
      if (!saved.pendingResults && !saved.pendingModal) return false;
      state.totalSpend         = saved.totalSpend != null ? saved.totalSpend : state.totalSpend;
      state.industry           = saved.industry         || state.industry;
      state.scenario           = saved.scenario         || state.scenario;
      state.geography          = saved.geography        || state.geography;
      state.currentSavingsRate = saved.currentSavingsRate != null ? saved.currentSavingsRate : state.currentSavingsRate;
      state.categories         = saved.categories       || state.categories;
      state.activeTab          = saved.activeTab        || state.activeTab;
      state.laborRealization   = saved.laborRealization || state.laborRealization;
      state.dpoOverride        = saved.dpoOverride  !== undefined ? saved.dpoOverride  : state.dpoOverride;
      state.cocOverride        = saved.cocOverride  !== undefined ? saved.cocOverride  : state.cocOverride;
      if (saved.pendingResults) { state.step = 2; return 'results'; }
      state.step = 1;
      return 'inputs';
    } catch(e) { return false; }
  }

  // ─── GLOBAL DRAG STATE ─────────────────────────────────────────────────────
  var _activeDrag = null;
  document.addEventListener('mousemove', function(e) { if (!_activeDrag) return; e.preventDefault(); _activeDrag.move(e); });
  document.addEventListener('mouseup',   function()  { if (!_activeDrag) return; _activeDrag.end(); _activeDrag = null; });
  document.addEventListener('touchmove', function(e) { if (!_activeDrag) return; e.preventDefault(); _activeDrag.move(e); }, { passive: false });
  document.addEventListener('touchend',  function()  { if (!_activeDrag) return; _activeDrag.end(); _activeDrag = null; });

  // ─── MODAL CONTROLLER ──────────────────────────────────────────────────────
  var modal = {
    open: function() {
      var el = document.getElementById('mana-gf-modal');
      if (!el) return;
      el.style.display = 'flex';
      document.body.style.overflow = 'hidden';
      setTimeout(function() {
        var first = el.querySelector('input:not([type="hidden"]),select,textarea');
        if (first) first.focus();
      }, 280);
    },
    close: function() {
      var el = document.getElementById('mana-gf-modal');
      if (!el) return;
      el.style.display = 'none';
      document.body.style.overflow = '';
    }
  };

  // ─── SCENARIO PARAMETERS ───────────────────────────────────────────────────
  var scenarioParams = {
    low: {
      label: 'Low Savings', sublabel: 'Cautious estimate — least savings, safest bet',
      grossAIRate: 0.020, acceptanceRate: 0.45, dpoExtensionDays: 3,
      costOfCapital: 0.06, maverickPct: 0.12, savingsLeakage: 0.10,
      complianceRecovery: 0.55, grossToPLHaircut: 0.50
    },
    mid: {
      label: 'Mid-Range Savings', sublabel: 'Balanced estimate — typical AI deployment outcome',
      grossAIRate: 0.030, acceptanceRate: 0.62, dpoExtensionDays: 7,
      costOfCapital: 0.09, maverickPct: 0.18, savingsLeakage: 0.15,
      complianceRecovery: 0.60, grossToPLHaircut: 0.35
    },
    high: {
      label: 'High Savings', sublabel: 'Best-case estimate — maximum AI potential',
      grossAIRate: 0.050, acceptanceRate: 0.72, dpoExtensionDays: 12,
      costOfCapital: 0.13, maverickPct: 0.30, savingsLeakage: 0.20,
      complianceRecovery: 0.65, grossToPLHaircut: 0.20
    }
  };

  // ─── INDUSTRY PRESETS ──────────────────────────────────────────────────────
  var industryPresets = {
    'agriculture':     { name: 'Agriculture & Food Production',      tailSpend: { low: 0.13, mid: 0.16, high: 0.20 }, addressability: 0.65, complexityMultiplier: 1.10, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 10, facilities: 20, office: 10, packaging: 25, tempLabor: 18, it: 6,  other: 11 }, benchmark: { low: 1.0, mid: 2.5, high: 4.5 } },
    'mining':          { name: 'Mining & Metals',                    tailSpend: { low: 0.12, mid: 0.15, high: 0.18 }, addressability: 0.70, complexityMultiplier: 1.10, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 6,  facilities: 30, office: 8,  packaging: 14, tempLabor: 20, it: 8,  other: 14 }, benchmark: { low: 1.0, mid: 2.5, high: 4.5 } },
    'oil_gas':         { name: 'Oil & Gas / Energy Upstream',        tailSpend: { low: 0.14, mid: 0.17, high: 0.20 }, addressability: 0.65, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 6,  facilities: 32, office: 8,  packaging: 10, tempLabor: 22, it: 8,  other: 14 }, benchmark: { low: 0.8, mid: 2.0, high: 4.0 } },
    'utilities':       { name: 'Utilities & Energy Infrastructure',  tailSpend: { low: 0.14, mid: 0.16, high: 0.19 }, addressability: 0.70, complexityMultiplier: 1.10, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 6,  facilities: 32, office: 10, packaging: 8,  tempLabor: 22, it: 10, other: 12 }, benchmark: { low: 1.0, mid: 2.5, high: 4.5 } },
    'construction':    { name: 'Construction & Engineering',         tailSpend: { low: 0.17, mid: 0.20, high: 0.23 }, addressability: 0.60, complexityMultiplier: 1.25, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 8,  facilities: 26, office: 10, packaging: 12, tempLabor: 24, it: 8,  other: 12 }, benchmark: { low: 0.8, mid: 2.0, high: 3.8 } },
    'manufacturing':   { name: 'Industrial Manufacturing',           tailSpend: { low: 0.14, mid: 0.16, high: 0.20 }, addressability: 0.75, complexityMultiplier: 1.10, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 10, facilities: 26, office: 8,  packaging: 18, tempLabor: 18, it: 8,  other: 12 }, benchmark: { low: 1.0, mid: 2.8, high: 5.0 } },
    'automotive':      { name: 'Automotive & Mobility',              tailSpend: { low: 0.14, mid: 0.17, high: 0.21 }, addressability: 0.70, complexityMultiplier: 1.15, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 10, facilities: 24, office: 8,  packaging: 18, tempLabor: 20, it: 8,  other: 12 }, benchmark: { low: 0.9, mid: 2.3, high: 4.3 } },
    'aerospace':       { name: 'Aerospace & Defense',                tailSpend: { low: 0.15, mid: 0.18, high: 0.22 }, addressability: 0.65, complexityMultiplier: 1.25, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 8,  facilities: 22, office: 10, packaging: 12, tempLabor: 18, it: 16, other: 14 }, benchmark: { low: 0.7, mid: 1.8, high: 3.5 } },
    'chemicals':       { name: 'Chemicals & Materials',              tailSpend: { low: 0.12, mid: 0.14, high: 0.18 }, addressability: 0.80, complexityMultiplier: 1.10, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 8,  facilities: 26, office: 8,  packaging: 22, tempLabor: 14, it: 8,  other: 14 }, benchmark: { low: 1.1, mid: 2.8, high: 5.2 } },
    'pharma':          { name: 'Life Sciences / Pharma',             tailSpend: { low: 0.15, mid: 0.18, high: 0.22 }, addressability: 0.65, complexityMultiplier: 1.25, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 10, facilities: 18, office: 10, packaging: 16, tempLabor: 16, it: 14, other: 16 }, benchmark: { low: 0.7, mid: 1.8, high: 3.5 } },
    'consumer_staples':{ name: 'Consumer Products / FMCG',           tailSpend: { low: 0.15, mid: 0.17, high: 0.20 }, addressability: 0.75, complexityMultiplier: 1.10, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 22, facilities: 14, office: 8,  packaging: 24, tempLabor: 14, it: 8,  other: 10 }, benchmark: { low: 1.0, mid: 2.6, high: 4.8 } },
    'retail':          { name: 'Retail & eCommerce',                 tailSpend: { low: 0.18, mid: 0.21, high: 0.24 }, addressability: 0.65, complexityMultiplier: 1.30, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 22, facilities: 20, office: 10, packaging: 14, tempLabor: 14, it: 10, other: 10 }, benchmark: { low: 0.8, mid: 2.0, high: 3.8 } },
    'wholesale':       { name: 'Wholesale & Distribution',           tailSpend: { low: 0.16, mid: 0.18, high: 0.22 }, addressability: 0.70, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 10, facilities: 22, office: 10, packaging: 18, tempLabor: 18, it: 10, other: 12 }, benchmark: { low: 0.9, mid: 2.2, high: 4.1 } },
    'transportation':  { name: 'Transportation & Logistics',         tailSpend: { low: 0.16, mid: 0.19, high: 0.23 }, addressability: 0.65, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 10, facilities: 20, office: 8,  packaging: 12, tempLabor: 22, it: 12, other: 16 }, benchmark: { low: 0.9, mid: 2.2, high: 4.1 } },
    'telecom':         { name: 'Communications & Media',             tailSpend: { low: 0.17, mid: 0.20, high: 0.24 }, addressability: 0.70, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 22, facilities: 14, office: 10, packaging: 4,  tempLabor: 20, it: 20, other: 10 }, benchmark: { low: 0.9, mid: 2.2, high: 4.1 } },
    'technology':      { name: 'Tech & Software',                    tailSpend: { low: 0.18, mid: 0.21, high: 0.24 }, addressability: 0.75, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 22, facilities: 10, office: 10, packaging: 4,  tempLabor: 20, it: 24, other: 10 }, benchmark: { low: 0.9, mid: 2.2, high: 4.2 } },
    'financial':       { name: 'Financial Services (Banking)',       tailSpend: { low: 0.16, mid: 0.19, high: 0.22 }, addressability: 0.70, complexityMultiplier: 1.15, wcApplicable: false, dataConfidence: 'Medium', categories: { marketing: 20, facilities: 16, office: 16, packaging: 2,  tempLabor: 16, it: 20, other: 10 }, benchmark: { low: 0.9, mid: 2.3, high: 4.3 } },
    'insurance':       { name: 'Insurance',                          tailSpend: { low: 0.16, mid: 0.19, high: 0.22 }, addressability: 0.70, complexityMultiplier: 1.15, wcApplicable: false, dataConfidence: 'Low',    categories: { marketing: 22, facilities: 14, office: 16, packaging: 2,  tempLabor: 16, it: 18, other: 12 }, benchmark: { low: 0.9, mid: 2.3, high: 4.3 } },
    'real_estate':     { name: 'Real Estate & Facilities Services',  tailSpend: { low: 0.17, mid: 0.20, high: 0.23 }, addressability: 0.60, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 12, facilities: 34, office: 10, packaging: 4,  tempLabor: 18, it: 10, other: 12 }, benchmark: { low: 0.8, mid: 2.0, high: 3.8 } },
    'healthcare':      { name: 'Healthcare Providers & Services',    tailSpend: { low: 0.20, mid: 0.23, high: 0.26 }, addressability: 0.55, complexityMultiplier: 1.30, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 5,  facilities: 30, office: 12, packaging: 5,  tempLabor: 25, it: 10, other: 13 }, benchmark: { low: 0.7, mid: 1.7, high: 3.2 } },
    'professional':    { name: 'Professional & Business Services',   tailSpend: { low: 0.18, mid: 0.21, high: 0.24 }, addressability: 0.70, complexityMultiplier: 1.20, wcApplicable: true,  dataConfidence: 'Medium', categories: { marketing: 22, facilities: 14, office: 16, packaging: 2,  tempLabor: 22, it: 16, other: 8  }, benchmark: { low: 0.9, mid: 2.2, high: 4.1 } },
    'public_sector':   { name: 'Public Sector & Higher Education',   tailSpend: { low: 0.35, mid: 0.40, high: 0.44 }, addressability: 0.50, complexityMultiplier: 1.30, wcApplicable: true,  dataConfidence: 'Low',    categories: { marketing: 8,  facilities: 24, office: 18, packaging: 6,  tempLabor: 22, it: 14, other: 8  }, benchmark: { low: 0.5, mid: 1.3, high: 2.5 } }
  };

  // ─── CATEGORY META ─────────────────────────────────────────────────────────
  var categoryMeta = {
    marketing:  { name: 'Marketing Services',           icon: '📢', traditional: { low: 12, mid: 16, high: 20 }, aiRate: { low: 0.005, mid: 0.015, high: 0.025 }, catAddr: { low: 0.30, mid: 0.40, high: 0.50 } },
    facilities: { name: 'Facilities / MRO',             icon: '🔧', traditional: { low: 15, mid: 18, high: 22 }, aiRate: { low: 0.015, mid: 0.025, high: 0.040 }, catAddr: { low: 0.45, mid: 0.60, high: 0.70 } },
    office:     { name: 'Office Supplies',              icon: '📎', traditional: { low: 8,  mid: 12, high: 20 }, aiRate: { low: 0.010, mid: 0.020, high: 0.030 }, catAddr: { low: 0.60, mid: 0.70, high: 0.85 } },
    packaging:  { name: 'Packaging & Consumables',      icon: '📦', traditional: { low: 10, mid: 12, high: 15 }, aiRate: { low: 0.015, mid: 0.025, high: 0.040 }, catAddr: { low: 0.45, mid: 0.60, high: 0.70 } },
    tempLabor:  { name: 'Temp Labor & Freelance',       icon: '👥', traditional: { low: 10, mid: 15, high: 20 }, aiRate: { low: 0.010, mid: 0.020, high: 0.035 }, catAddr: { low: 0.40, mid: 0.55, high: 0.70 } },
    it:         { name: 'IT Accessories & Peripherals', icon: '💻', traditional: { low: 10, mid: 12, high: 14 }, aiRate: { low: 0.010, mid: 0.020, high: 0.030 }, catAddr: { low: 0.50, mid: 0.65, high: 0.80 } },
    other:      { name: 'Other / Misc Tail Spend',      icon: '📋', traditional: { low: 6,  mid: 8,  high: 10 }, aiRate: { low: 0.020, mid: 0.030, high: 0.045 }, catAddr: { low: 0.55, mid: 0.70, high: 0.85 } }
  };

  // ─── LABOR PARAMETERS ──────────────────────────────────────────────────────
  var tailTxValueByScenario = { low: 2500, mid: 2000, high: 1500 };
  var laborParams = { hoursPerTx: 1.8, annualHours: 2080 };
  var laborRealizationOptions = {
    full:      { label: 'Full headcount action (100%)',     factor: 1.00, desc: 'all freed FTE capacity converts to cost savings' },
    attrition: { label: 'Attrition / avoided hiring (60%)', factor: 0.60, desc: 'roles absorbed through natural turnover' },
    redeploy:  { label: 'Redeployment only (25%)',          factor: 0.25, desc: 'capacity redirected; minimal direct cost savings' }
  };
  var fteFullyLoadedCost = {
    'us':        { label: 'United States',  cost: 105000 },
    'uk':        { label: 'United Kingdom', cost: 99000  },
    'europe':    { label: 'Western Europe', cost: 70000  },
    'india':     { label: 'India',          cost: 25000  },
    'singapore': { label: 'Singapore',      cost: 80000  },
    'other':     { label: 'Other / Global', cost: 65000  }
  };
  var erosion = { y1: 1.00, y2: 0.75, y3: 0.60 };

  // ─── UTILITIES ─────────────────────────────────────────────────────────────
  function fmt(v) {
    if (!v) return '$0';
    if (v >= 1e9) return '$' + (v / 1e9).toFixed(1) + 'B';
    if (v >= 1e6) return '$' + (v / 1e6).toFixed(1) + 'M';
    if (v >= 1e3) return '$' + Math.round(v / 1e3) + 'K';
    return '$' + Math.round(v);
  }
  function pct(v, d) { return (+(v)).toFixed(d === undefined ? 1 : d) + '%'; }
  function approx(v) { return '≈' + fmt(v); }
  function el(tag, attrs, children) {
    var e = document.createElement(tag);
    if (attrs) Object.keys(attrs).forEach(function(k) {
      if (k === 'style') { var sv = attrs[k]; Object.keys(sv).forEach(function(sk) { e.style[sk] = sv[sk]; }); }
      else if (k === 'class') e.className = attrs[k];
      else e.setAttribute(k, attrs[k]);
    });
    if (children) {
      (Array.isArray(children) ? children : [children]).forEach(function(c) {
        if (c == null) return;
        e.appendChild(typeof c === 'string' ? document.createTextNode(c) : c);
      });
    }
    return e;
  }

  // ─── CALCULATION ENGINE ────────────────────────────────────────────────────
  function calculate(st) {
    var sp     = scenarioParams[st.scenario];
    var preset = industryPresets[st.industry];
    var fteCost = fteFullyLoadedCost[st.geography].cost;

    var catSum = 0;
    Object.keys(st.categories).forEach(function(k) { catSum += (st.categories[k] || 0); });
    var catNorm = {};
    Object.keys(st.categories).forEach(function(k) {
      catNorm[k] = catSum > 0 ? (st.categories[k] || 0) / catSum * 100 : 0;
    });

    var tailPctKey = st.scenario;
    var tailSpend  = st.totalSpend * 1e6 * preset.tailSpend[tailPctKey];
    var addressable = tailSpend * preset.addressability / preset.complexityMultiplier;
    var maverickSpend   = tailSpend * sp.maverickPct;
    var maverickRecovery = maverickSpend * sp.savingsLeakage * sp.complianceRecovery;

    var txCount  = Math.round(addressable / tailTxValueByScenario[st.scenario]);
    var hoursSaved = txCount * laborParams.hoursPerTx;
    var fteSaved = hoursSaved / laborParams.annualHours;
    var laborRealizationFactor = laborRealizationOptions[st.laborRealization].factor;
    var laborCapacityFull = fteSaved * fteCost;
    var laborSavings = laborCapacityFull * laborRealizationFactor;

    var wcDpo = st.dpoOverride !== null ? st.dpoOverride : sp.dpoExtensionDays;
    var wcCoc = st.cocOverride !== null ? st.cocOverride : sp.costOfCapital;
    var wcBenefit = preset.wcApplicable ? tailSpend * (wcDpo / 365) * wcCoc : 0;

    var catResults = Object.keys(categoryMeta).map(function(k) {
      var cm = categoryMeta[k];
      var catSpend  = tailSpend * (catNorm[k] / 100);
      var trad      = catSpend * (cm.traditional[st.scenario] / 100);
      var catAddrPct = cm.catAddr[st.scenario];
      var catAIRate  = cm.aiRate[st.scenario];
      var catAI = catSpend * catAddrPct * catAIRate * sp.acceptanceRate * (1 - sp.grossToPLHaircut);
      return { key: k, name: cm.name, icon: cm.icon, spend: catSpend, traditional: trad, aiUplift: catAI,
               traditionalRate: cm.traditional[st.scenario], catAddrPct: catAddrPct, catAIRate: catAIRate };
    }).sort(function(a, b) { return b.traditional - a.traditional; });

    var totalCatAI = catResults.reduce(function(sum, c) { return sum + c.aiUplift; }, 0);

    var year = {
      y1: { ai: totalCatAI * erosion.y1, maverick: maverickRecovery * erosion.y1, labor: laborSavings, wc: wcBenefit },
      y2: { ai: totalCatAI * erosion.y2, maverick: maverickRecovery * erosion.y2, labor: laborSavings, wc: wcBenefit },
      y3: { ai: totalCatAI * erosion.y3, maverick: maverickRecovery * erosion.y3, labor: laborSavings, wc: wcBenefit }
    };
    function total(y) { return y.ai + y.maverick + y.labor + y.wc; }

    var effRate = tailSpend > 0 ? (totalCatAI / tailSpend * 100) : 0;
    var bStatus = effRate >= preset.benchmark.high ? 'Top Quartile' :
                  effRate >= preset.benchmark.mid  ? 'Above Average' :
                  effRate >= preset.benchmark.low  ? 'Industry Average' : 'Below Average';

    return { tailSpend: tailSpend, addressable: addressable, totalCatAI: totalCatAI,
             maverickSpend: maverickSpend, maverickRecovery: maverickRecovery,
             laborSavings: laborSavings, laborCapacityFull: laborCapacityFull,
             laborRealizationFactor: laborRealizationFactor, fteCost: fteCost,
             wcBenefit: wcBenefit, wcDpo: wcDpo, wcCoc: wcCoc,
             txCount: txCount, fteSaved: fteSaved, hoursSaved: hoursSaved,
             year: year, total: total, catResults: catResults,
             effRate: effRate, bStatus: bStatus, sp: sp, preset: preset };
  }

  // ─── STATE ─────────────────────────────────────────────────────────────────
  var state = {
    totalSpend: 500, industry: 'oil_gas', scenario: 'mid', geography: 'us',
    currentSavingsRate: 2,
    categories: { marketing: 6, facilities: 32, office: 8, packaging: 10, tempLabor: 22, it: 8, other: 14 },
    step: 1, activeTab: 'overview', laborRealization: 'attrition',
    dpoOverride: null, cocOverride: null
  };

  // ─── TRIGGER RESULTS ───────────────────────────────────────────────────────
  function triggerCalculateAndShow() {
    modal.close();
    state.step = 2;
    trackEvent('calculate', { industry: state.industry, scenario: state.scenario, spend: state.totalSpend, geo: state.geography });
    safeRender();
    setTimeout(function() {
      var container = document.getElementById(CONTAINER_ID);
      if (container) container.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }, 100);
  }

  // ─── BIND MODAL EVENTS ─────────────────────────────────────────────────────
  function bindModalEvents() {
    var modalEl  = document.getElementById('mana-gf-modal');
    var closeBtn = document.getElementById('mana-gf-close');
    if (!modalEl) return;

    if (closeBtn) closeBtn.addEventListener('click', function() { modal.close(); });
    modalEl.addEventListener('click', function(e) { if (e.target === modalEl) modal.close(); });
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && modalEl.style.display === 'flex') modal.close();
    });

    var pollTimer = null;
    var _fired    = false;

    function stopPolling() { if (pollTimer) { clearInterval(pollTimer); pollTimer = null; } }

    function fireOnce() {
      if (_fired) return;
      _fired = true;
      stopPolling();
      triggerCalculateAndShow();
    }

    function startPolling() {
      stopPolling();
      pollTimer = setInterval(function() {
        var conf = document.getElementById('gform_confirmation_wrapper_415')
                || document.getElementById('gforms_confirmation_message_415')
                || document.querySelector('.gform_confirmation_wrapper');
        if (conf && conf.offsetParent !== null) { fireOnce(); return; }
        var form = document.getElementById('gform_415');
        if (form && (form.style.display === 'none' || !document.body.contains(form))) {
          setTimeout(fireOnce, 300);
        }
      }, 400);
    }

    document.addEventListener('submit', function(e) {
      var form = e.target;
      if (form && form.id && form.id.indexOf('gform_415') !== -1) {
        saveStateToSession();
      }
    }, true);

    var _baseOpen  = modal.open;
    var _baseClose = modal.close;

    modal.open = function() {
      _fired = false;
      _baseOpen();
      startPolling();
    };

    modal.close = function() {
      stopPolling();
      _baseClose();
    };

    if (window.jQuery) {
      jQuery(document).on('gform_confirmation_loaded', function(evt, formId) {
        if (parseInt(formId, 10) === 415) fireOnce();
      });
    }
    if (window.gform && window.gform.addAction) {
      window.gform.addAction('gform_confirmation_loaded', function(formId) {
        if (parseInt(formId, 10) === 415) fireOnce();
      });
    }

    var bodyObserver = new MutationObserver(function(mutations) {
      for (var i = 0; i < mutations.length; i++) {
        var added = mutations[i].addedNodes;
        for (var j = 0; j < added.length; j++) {
          var node = added[j];
          if (node.nodeType !== 1) continue;
          if (node.id === 'gform_confirmation_wrapper_415'
           || node.id === 'gforms_confirmation_message_415'
           || (node.classList && node.classList.contains('gform_confirmation_wrapper'))) {
            fireOnce(); return;
          }
          if (node.querySelector) {
            var inner = node.querySelector('#gform_confirmation_wrapper_415, #gforms_confirmation_message_415, .gform_confirmation_wrapper');
            if (inner) { fireOnce(); return; }
          }
        }
        if (mutations[i].type === 'attributes') {
          var target = mutations[i].target;
          if (target && target.id
           && (target.id === 'gform_confirmation_wrapper_415' || target.id === 'gforms_confirmation_message_415')) {
            if (target.style.display !== 'none') { fireOnce(); return; }
          }
        }
      }
    });
    bodyObserver.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['style','class'] });
  }

  // ─── RENDER ────────────────────────────────────────────────────────────────
  function render() {
    var container = document.getElementById(CONTAINER_ID);
    if (!container) return;
    container.innerHTML = '';
    injectStyles();

    var wrap = el('div', { class: 'mana-wrap' });

    // ── HEADER: changes title/subtitle based on step ──────────────────────
    if (state.step === 1) {
      wrap.appendChild(el('div', { class: 'mana-header' }, [
        el('div', { class: 'mana-badge' }, 'Zycus Merlin Agentic Platform  ·  AUTONOMOUS NEGOTIATION AGENT'),
        el('h1', { class: 'mana-title' }, 'Oil & Gas and Energy Tail Spend Savings Calculator'),
        el('p', { class: 'mana-header-sub' }, 'Discover the savings sitting inside your MRO, field services, contractors, and indirect spend.')
      ]));
    } else {
      wrap.appendChild(el('div', { class: 'mana-header' }, [
        el('div', { class: 'mana-badge' }, 'Zycus Merlin Agentic Platform  ·  AUTONOMOUS NEGOTIATION AGENT'),
        el('h1', { class: 'mana-title' }, 'Your Energy Tail Spend Savings Opportunity'),
        el('p', { class: 'mana-header-sub' }, 'Here\'s what your operation could unlock annually by automating tail spend negotiation across MRO, services, and indirect categories.')
      ]));
    }

    if (state.step === 1) {
      var inputsWrap = el('div', { class: 'mana-inputs-centered' });

      inputsWrap.appendChild(el('div', { class: 'mana-step-indicator' }, [
        el('div', { class: 'mana-step mana-step--active' }, [
          el('div', { class: 'mana-step-num' }, '1'),
          el('div', { class: 'mana-step-label' }, 'Configure Inputs')
        ]),
        el('div', { class: 'mana-step-divider' }),
        el('div', { class: 'mana-step' }, [
          el('div', { class: 'mana-step-num' }, '2'),
          el('div', { class: 'mana-step-label' }, 'View Savings Report')
        ])
      ]));

      var inputsGrid = el('div', { class: 'mana-inputs-grid' });

      // LEFT COL
      var col1 = el('div', { class: 'mana-inputs-col' });

      col1.appendChild(panel([
        lbl('Industry'),
        makeSelect(Object.keys(industryPresets).map(function(k) {
          return { value: k, label: industryPresets[k].name };
        }), state.industry, function(v) {
          state.industry = v;
          state.categories = JSON.parse(JSON.stringify(industryPresets[v].categories));
          render();
        }),
        el('div', { class: 'mana-meta' }, [
          'Tail %: ', el('strong', null, pct(industryPresets[state.industry].tailSpend.mid * 100, 0)),
          '  ·  Addressability: ', el('strong', null, pct(industryPresets[state.industry].addressability * 100, 0)),
          '  ·  Complexity: ', el('strong', null, industryPresets[state.industry].complexityMultiplier + '×'),
          '  ·  WC: ', el('strong', { style: { color: industryPresets[state.industry].wcApplicable ? '#15c19f' : '#e27d60' } }, industryPresets[state.industry].wcApplicable ? 'On' : 'Off (FS)'),
          '  ·  ', el('strong', { style: { color: (industryPresets[state.industry].dataConfidence || 'Low') === 'Medium' ? '#f0b429' : '#ffffff' } }, (industryPresets[state.industry].dataConfidence || 'Low') + ' confidence')
        ])
      ], true));

      col1.appendChild(panel([
        lbl('Total Annual Procurement Spend'),
        makeSlider(10, 5000, 10, state.totalSpend, '$', 'M', function(v) { state.totalSpend = v; render(); }),
        el('div', { class: 'mana-note' }, [
          'Tail (' + scenarioParams[state.scenario].label + '): ',
          el('strong', null, fmt(state.totalSpend * 1e6 * industryPresets[state.industry].tailSpend[state.scenario])),
          '  ·  Adj. Addressable: ',
          el('strong', { style: { color: '#15c19f' } }, fmt(state.totalSpend * 1e6 * industryPresets[state.industry].tailSpend[state.scenario] * industryPresets[state.industry].addressability / industryPresets[state.industry].complexityMultiplier)),
          el('span', { style: { color: '#d6e2ef', fontSize: '10px' } }, ' (after ' + industryPresets[state.industry].complexityMultiplier + '× complexity)')
        ]),
        el('div', { style: { height: '14px' } }),
        lbl('Current AI Savings Rate on Tail Spend (%)'),
        makeSlider(0, 10, 0.5, state.currentSavingsRate, '', '%', function(v) { state.currentSavingsRate = v; render(); }),
        el('div', { style: { height: '14px' } }),
        lbl('Labor Realization Path'),
        makeSelect(Object.keys(laborRealizationOptions).map(function(k) {
          return { value: k, label: laborRealizationOptions[k].label };
        }), state.laborRealization, function(v) { state.laborRealization = v; render(); }),
        el('div', { style: { height: '14px' } }),
        lbl('Working Capital — DPO Extension (days)'),
        makeSlider(0, 15, 1,
          state.dpoOverride !== null ? state.dpoOverride : scenarioParams[state.scenario].dpoExtensionDays,
          '', ' days', function(v) { state.dpoOverride = v; render(); }),
        el('div', { style: { fontSize: '10px', color: '#d6e2ef', marginTop: '2px' } }, 'Scenario default: ' + scenarioParams[state.scenario].dpoExtensionDays + ' days'),
        el('div', { style: { height: '8px' } }),
        lbl('Working Capital — Cost of Capital (%)'),
        makeSlider(3, 15, 0.5,
          state.cocOverride !== null ? (state.cocOverride * 100) : (scenarioParams[state.scenario].costOfCapital * 100),
          '', '%', function(v) { state.cocOverride = v / 100; render(); }),
        el('div', { style: { fontSize: '10px', color: '#d6e2ef', marginTop: '2px' } }, 'Scenario default: ' + (scenarioParams[state.scenario].costOfCapital * 100) + '%')
      ]));

      inputsGrid.appendChild(col1);

      // RIGHT COL
      var col2 = el('div', { class: 'mana-inputs-col' });

      var catTotal = Object.keys(state.categories).reduce(function(acc, k) { return acc + (state.categories[k] || 0); }, 0);
      var catChildren = [lbl('Tail Spend Category Mix')];

      var pieSize = 320, pieR = 120, pieCx = pieSize/2, pieCy = pieSize/2;
      var pieColors = ['#15c19f','#2461db','#f0b429','#0036B0','#4dd8a8','#5a8de6','#001a5e'];
      var pieSvg = '<svg viewBox="0 0 '+pieSize+' '+pieSize+'" preserveAspectRatio="xMidYMid meet" style="width:100%;height:100%;display:block;">';
      if (catTotal > 0) {
        var angle = -90;
        Object.keys(categoryMeta).forEach(function(k, i) {
          var val = state.categories[k] || 0;
          if (val <= 0) return;
          var slice = (val / Math.max(catTotal, 100)) * 360;
          var startAngle = angle * Math.PI / 180, endAngle = (angle + slice) * Math.PI / 180;
          var largeArc = slice > 180 ? 1 : 0;
          var x1 = pieCx + pieR * Math.cos(startAngle), y1 = pieCy + pieR * Math.sin(startAngle);
          var x2 = pieCx + pieR * Math.cos(endAngle),   y2 = pieCy + pieR * Math.sin(endAngle);
          if (Math.abs(slice - 360) < 0.1) {
            pieSvg += '<circle cx="'+pieCx+'" cy="'+pieCy+'" r="'+pieR+'" fill="'+pieColors[i%pieColors.length]+'" opacity="0.85"/>';
          } else {
            pieSvg += '<path d="M '+pieCx+' '+pieCy+' L '+x1.toFixed(2)+' '+y1.toFixed(2)+' A '+pieR+' '+pieR+' 0 '+largeArc+' 1 '+x2.toFixed(2)+' '+y2.toFixed(2)+' Z" fill="'+pieColors[i%pieColors.length]+'" opacity="0.85"/>';
          }
          angle += slice;
        });
        if (catTotal < 100) {
          var rem = ((100 - catTotal) / 100) * 360;
          var sa2 = angle * Math.PI / 180, ea2 = (angle + rem) * Math.PI / 180;
          var la2 = rem > 180 ? 1 : 0;
          var x1b = pieCx + pieR * Math.cos(sa2), y1b = pieCy + pieR * Math.sin(sa2);
          var x2b = pieCx + pieR * Math.cos(ea2), y2b = pieCy + pieR * Math.sin(ea2);
          pieSvg += '<path d="M '+pieCx+' '+pieCy+' L '+x1b.toFixed(2)+' '+y1b.toFixed(2)+' A '+pieR+' '+pieR+' 0 '+la2+' 1 '+x2b.toFixed(2)+' '+y2b.toFixed(2)+' Z" fill="#0a2040" opacity="0.4"/>';
        }
      } else {
        pieSvg += '<circle cx="'+pieCx+'" cy="'+pieCy+'" r="'+pieR+'" fill="#0a2040" opacity="0.4"/>';
      }
      pieSvg += '<circle cx="'+pieCx+'" cy="'+pieCy+'" r="'+(pieR*0.50)+'" fill="#051630"/>';
      pieSvg += '<text x="'+pieCx+'" y="'+(pieCy-8)+'" text-anchor="middle" fill="'+(catTotal===100?'#15c19f':'#f0b429')+'" font-size="28" font-weight="800" font-family="Inter">'+catTotal+'%</text>';
      pieSvg += '<text x="'+pieCx+'" y="'+(pieCy+18)+'" text-anchor="middle" fill="#ffffff" font-size="13" font-family="Inter,Arial">'+(catTotal===100?'Allocated':'of 100%')+'</text>';
      pieSvg += '</svg>';

      var pieDiv = el('div', { style: { width:'100%', height:'220px', maxWidth:'100%', margin:'0 auto 20px auto', display:'block', overflow:'hidden', pointerEvents:'none' }});
      pieDiv.innerHTML = pieSvg;
      catChildren.push(pieDiv);

      Object.keys(categoryMeta).forEach(function(k, i) {
        var val = state.categories[k] || 0;
        catChildren.push(el('div', { class: 'mana-catrow' }, [
          el('div', { class: 'mana-catrow-top' }, [
            el('span', null, [
              el('span', { style: { display:'inline-block', width:'10px', height:'10px', borderRadius:'2px', background: pieColors[i%pieColors.length], marginRight:'6px', verticalAlign:'middle' } }),
              categoryMeta[k].icon + ' ' + categoryMeta[k].name
            ]),
            el('span', { class: 'mana-catpct' }, val + '%')
          ]),
          makeSlider(0, 100, 1, val, '', '%', (function(key) {
            return function(v) {
              var freshOthers = 0;
              Object.keys(state.categories).forEach(function(ck) { if (ck !== key) freshOthers += (state.categories[ck] || 0); });
              if (freshOthers + v > 100) v = 100 - freshOthers;
              if (v < 0) v = 0;
              state.categories[key] = v;
              render();
            };
          })(k))
        ]));
      });

      var loadMixBtn = el('button', { style: { display:'none' } }, '');
      catChildren.push(loadMixBtn);
      catChildren.push(el('div', { class: 'mana-cattotal', style: { color: catTotal === 100 ? '#15c19f' : catTotal === 0 ? '#ffffff' : '#f0b429' } },
        catTotal === 0 ? 'Drag sliders to allocate 100%' : ('Total: ' + catTotal + '%' + (catTotal === 100 ? ' ✓' : ' ← ' + (100 - catTotal) + '% remaining'))));
      col2.appendChild(panel(catChildren));

      var scRow = el('div', { class: 'mana-scrow' });
      ['low', 'mid', 'high'].forEach(function(k) {
        var btn = el('button', { class: 'mana-scbtn' + (state.scenario === k ? ' mana-scbtn--active' : ''), title: scenarioParams[k].sublabel }, scenarioParams[k].label);
        btn.addEventListener('click', function() { state.scenario = k; render(); });
        scRow.appendChild(btn);
      });
      var sp = scenarioParams[state.scenario];
      col2.appendChild(panel([
        lbl('Projection Scenario'),
        scRow,
        el('div', { style: { fontSize:'11px', color:'#ffffff', marginTop:'4px', marginBottom:'6px', fontStyle:'italic' } }, sp.sublabel),
        el('div', { class: 'mana-note' }, [
          'AI gross rate: ', el('strong', null, pct(sp.grossAIRate * 100, 1)),
          '  ·  Acceptance: ', el('strong', null, pct(sp.acceptanceRate * 100, 0)),
          '  ·  P&L haircut: ', el('strong', null, pct(sp.grossToPLHaircut * 100, 0)),
          '  ·  Realized: ', el('strong', { style: { color: '#15c19f' } }, pct(sp.grossAIRate * sp.acceptanceRate * (1 - sp.grossToPLHaircut) * 100, 2))
        ]),
        el('div', { style: { height: '14px' } }),
        lbl('Geography (FTE Cost)'),
        makeSelect(Object.keys(fteFullyLoadedCost).map(function(k) {
          return { value: k, label: fteFullyLoadedCost[k].label + ' — ' + fmt(fteFullyLoadedCost[k].cost) + '/yr' };
        }), state.geography, function(v) { state.geography = v; render(); })
      ]));

      inputsGrid.appendChild(col2);
      inputsWrap.appendChild(inputsGrid);

      var calcBtn = el('button', { class: 'mana-calcbtn mana-calcbtn--cta', 'aria-label': 'Calculate Savings' }, 'Calculate My Savings');
      calcBtn.addEventListener('click', function() {
        if (state.totalSpend <= 0) { alert('Please enter a total spend amount greater than zero.'); return; }
        modal.open();
      });
      var calcBtnWrap = document.createElement('div');
      calcBtnWrap.className = 'mana-calcbtn-wrap';
      calcBtnWrap.appendChild(calcBtn);
      inputsWrap.appendChild(calcBtnWrap);
      wrap.appendChild(inputsWrap);

    } else {
      var r = calculate(state);
      var resultsWrap = el('div', { class: 'mana-results-page' });

      var topBar = el('div', { class: 'mana-results-topbar' });

      topBar.appendChild(el('div', { class: 'mana-step-indicator mana-step-indicator--slim' }, [
        el('div', { class: 'mana-step' }, [el('div', { class: 'mana-step-num mana-step-num--done' }, '✓'), el('div', { class: 'mana-step-label' }, 'Inputs')]),
        el('div', { class: 'mana-step-divider' }),
        el('div', { class: 'mana-step mana-step--active' }, [el('div', { class: 'mana-step-num' }, '2'), el('div', { class: 'mana-step-label' }, 'Savings Report')])
      ]));

      var recalcBtn = el('button', { class: 'mana-back-btn', style: { background:'rgba(21,193,159,0.15)', borderColor:'rgba(21,193,159,0.4)', color:'#15c19f' } }, '↻ Recalculate');
      recalcBtn.addEventListener('click', function() {
        try {
          var toSave = {
            totalSpend: state.totalSpend, industry: state.industry,
            scenario: state.scenario, geography: state.geography,
            currentSavingsRate: state.currentSavingsRate,
            categories: JSON.parse(JSON.stringify(state.categories)),
            activeTab: state.activeTab,
            laborRealization: state.laborRealization,
            dpoOverride: state.dpoOverride, cocOverride: state.cocOverride,
            pendingModal: true
          };
          sessionStorage.setItem(SS_KEY, JSON.stringify(toSave));
        } catch(e) {}
        window.location.reload();
      });
      topBar.appendChild(recalcBtn);
      resultsWrap.appendChild(topBar);

      var heroBar = el('div', { class: 'mana-results-hero' });
      heroBar.appendChild(el('div', { class: 'mana-results-hero-label' }, r.preset.name + '  ·  ' + r.sp.label + '  ·  ' + fmt(state.totalSpend * 1e6) + ' total spend'));
      heroBar.appendChild(el('div', { class: 'mana-results-hero-val' }, fmt(r.total(r.year.y1))));
      heroBar.appendChild(el('div', { class: 'mana-results-hero-sub' }, 'Total Value Stack — Year 1'));
      var heroChips = el('div', { class: 'mana-hero-chips' });
      [
        { label: 'Maverick · P&L',      val: r.year.y1.maverick, col: '#f0b429' },
        { label: 'AI Negotiation · P&L', val: r.year.y1.ai,      col: '#15c19f' },
        { label: 'Labor · Productivity', val: r.year.y1.labor,   col: '#5a8de6' },
        { label: 'Working Capital · CF', val: r.year.y1.wc,      col: '#4dd8a8' }
      ].forEach(function(chip) {
        heroChips.appendChild(el('div', { class: 'mana-hero-chip', style: { borderColor: chip.col+'44' } }, [
          el('div', { class: 'mana-hero-chip-val', style: { color: chip.col } }, fmt(chip.val)),
          el('div', { class: 'mana-hero-chip-label' }, chip.label)
        ]));
      });
      heroBar.appendChild(heroChips);
      resultsWrap.appendChild(heroBar);

      var cardGrid = el('div', { class: 'mana-cardgrid' });
      cardGrid.appendChild(el('div', { class: 'mana-card mana-card--amber' }, [
        el('div', { class: 'mana-card-label' }, '① Maverick Compliance Recovery · P&L'),
        el('div', { class: 'mana-card-value' }, fmt(r.year.y1.maverick)),
        el('div', { class: 'mana-card-sub' }, ['Tail: ' + fmt(r.tailSpend) + ' × ' + pct(r.sp.maverickPct*100,0) + ' off-contract × ' + pct(r.sp.savingsLeakage*100,0) + ' leakage × ' + pct(r.sp.complianceRecovery*100,0) + ' recovery'])
      ]));
      cardGrid.appendChild(el('div', { class: 'mana-card mana-card--green' }, [
        el('div', { class: 'mana-card-label' }, '② AI Negotiation Savings · P&L'),
        el('div', { class: 'mana-card-value' }, fmt(r.year.y1.ai)),
        el('div', { class: 'mana-card-sub' }, ['Effective rate: ' + pct(r.effRate,2) + '% on tail · ' + pct(r.sp.acceptanceRate*100,0) + '% acceptance · ' + pct(r.sp.grossToPLHaircut*100,0) + ' P&L haircut · ', el('strong', { style: { color: r.bStatus==='Top Quartile'?'#15c19f':r.bStatus==='Above Average'?'#f0b429':'#aaa' } }, r.bStatus)])
      ]));
      cardGrid.appendChild(el('div', { class: 'mana-card mana-card--blue' }, [
        el('div', { class: 'mana-card-label' }, '③ Capacity Value Released (Labor) · Productivity'),
        el('div', { class: 'mana-card-value' }, fmt(r.year.y1.labor) + ' (at ' + pct(r.laborRealizationFactor*100,0) + '%)'),
        el('div', { class: 'mana-card-sub' }, ['Full capacity: ' + fmt(r.laborCapacityFull) + ' (' + r.fteSaved.toFixed(1) + ' FTE × ' + fmt(r.fteCost) + ') · ' + r.txCount.toLocaleString() + ' negotiations'])
      ]));
      cardGrid.appendChild(el('div', { class: 'mana-card mana-card--gray' }, [
        el('div', { class: 'mana-card-label' }, '④ Working Capital · Cash Flow' + (!r.preset.wcApplicable ? ' (N/A)' : '')),
        el('div', { class: 'mana-card-value', style: { color: r.preset.wcApplicable ? '#a0aec0' : '#3a4f67' } }, r.preset.wcApplicable ? fmt(r.year.y1.wc) : 'Excluded'),
        el('div', { class: 'mana-card-sub' }, r.preset.wcApplicable ? fmt(r.tailSpend) + ' × (' + r.wcDpo + '/365) × ' + pct(r.wcCoc*100,1) + ' CoC' : 'DPO inapplicable for Financial Services / Insurance')
      ]));
      resultsWrap.appendChild(cardGrid);

      resultsWrap.appendChild(el('div', { class: 'mana-footnote', style: { marginTop:'8px', marginBottom:'8px' } },
        'Total Value Stack includes P&L savings (AI + Maverick), productivity value (Labor — shown at ' + pct(r.laborRealizationFactor*100,0) + ' realization via ' + laborRealizationOptions[state.laborRealization].desc + '), and cash-flow improvement (Working Capital — balance-sheet benefit). Not all components impact operating budget equally.'
      ));

      var tabBar = el('div', { class: 'mana-tabbar' });
      [['overview','3-Year View'],['breakdown','Category Detail'],['benchmark','Benchmark']].forEach(function(pair) {
        var tab = el('button', { class: 'mana-tab' + (state.activeTab === pair[0] ? ' mana-tab--active' : '') }, pair[1]);
        tab.addEventListener('click', (function(k) { return function() { state.activeTab = k; render(); }; })(pair[0]));
        tabBar.appendChild(tab);
      });
      resultsWrap.appendChild(tabBar);

      var tabContent = el('div', { class: 'mana-panel' });

      if (state.activeTab === 'overview') {
        tabContent.appendChild(el('div', { class: 'mana-tab-title' }, '3-Year Value Projection (Erosion Curve Applied)'));
        var years = [
          { label: 'Year 1 (100%)', data: r.year.y1, note: 'Full deployment value' },
          { label: 'Year 2 (75%)',  data: r.year.y2, note: 'AI + maverick savings decay' },
          { label: 'Year 3 (60%)',  data: r.year.y3, note: 'Cumulative erosion without renegotiation' }
        ];
        var maxTotal = r.total(r.year.y1);
        years.forEach(function(y) {
          var t = r.total(y.data);
          var barPct = Math.round(t / maxTotal * 100);
          tabContent.appendChild(el('div', { class: 'mana-yearblock' }, [
            el('div', { class: 'mana-yearblock-header' }, [
              el('span', { class: 'mana-yearlabel' }, y.label),
              el('span', { class: 'mana-yearval' }, fmt(t)),
              el('span', { class: 'mana-yearnote' }, y.note)
            ]),
            el('div', { class: 'mana-bar-bg', style: { height:'60px' } }, [
              el('div', { style: { display:'flex', height:'60px', width:barPct+'%', borderRadius:'6px', overflow:'hidden' } }, [
                el('div', { style: { width:pct(y.data.maverick/t*100,0), background:'#f0b429', height:'100%' } }),
                el('div', { style: { width:pct(y.data.ai/t*100,0),      background:'#15c19f', height:'100%' } }),
                el('div', { style: { width:pct(y.data.labor/t*100,0),   background:'#2461db', height:'100%' } }),
                el('div', { style: { width:pct(y.data.wc/t*100,0),      background:'#4dd8a8', height:'100%' } })
              ])
            ]),
            el('div', { class: 'mana-yeardetail' }, [
              el('span', { style:{color:'#f0b429'} }, '① Maverick: ' + fmt(y.data.maverick)),
              el('span', { style:{color:'#15c19f'} }, '  ② AI: '     + fmt(y.data.ai)),
              el('span', { style:{color:'#5a8de6'} }, '  ③ Labor: '   + fmt(y.data.labor)),
              el('span', { style:{color:'#4dd8a8'} }, '  ④ WC: '      + fmt(y.data.wc))
            ])
          ]));
        });
        var legend = el('div', { class: 'mana-legend' });
        [['#f0b429','Maverick (erodes)'],['#15c19f','AI Savings (erodes)'],['#2461db','Labor (stable)'],['#4dd8a8','Working Capital (stable)']].forEach(function(l) {
          legend.appendChild(el('div', { class: 'mana-legend-item' }, [el('div', { class:'mana-legend-dot', style:{background:l[0]} }), l[1]]));
        });
        tabContent.appendChild(legend);
        tabContent.appendChild(el('div', { class:'mana-footnote' }, 'Erosion applies to AI Negotiation and Maverick Compliance only. Labor and Working Capital do not erode. To maintain Y1 value in Y3, active supplier renegotiation is required.'));

      } else if (state.activeTab === 'breakdown') {
        tabContent.appendChild(el('div', { class: 'mana-tab-title' }, 'Category Detail — Traditional + AI Incremental'));
        tabContent.appendChild(el('div', { style:{ color:'#f0b429', fontSize:'11px', fontWeight:'600', marginBottom:'10px', padding:'6px 10px', background:'rgba(240,180,41,0.08)', borderRadius:'4px', borderLeft:'3px solid #f0b429' } },
          '⚠ All values are benchmark-based estimates (Low–Medium confidence). Not observed actuals. 🟡 = Low–Medium confidence.'));
        var maxAiUplift = Math.max.apply(null, r.catResults.map(function(c) { return c.aiUplift; })) || 1;
        r.catResults.forEach(function(cr, i) {
          var colors = ['#15c19f','#2461db','#f0b429','#0036B0','#4dd8a8','#5a8de6','#001a5e'];
          tabContent.appendChild(el('div', { class: 'mana-catblock' }, [
            el('div', { class: 'mana-catblock-top' }, [
              el('span', null, cr.icon + ' ' + cr.name),
              el('span', null, el('span', { style:{ color:'#ffffff', fontSize:'11px' } }, 'Spend: ' + fmt(cr.spend)))
            ]),
            el('div', { class: 'mana-catblock-row' }, [
              el('span', { class:'mana-rowlabel', style:{ color:'#aaa' } }, 'Traditional savings (' + cr.traditionalRate + '%)'),
              el('span', { class:'mana-rowval' }, approx(cr.traditional))
            ]),
            el('div', { class: 'mana-bar-bg', style:{ height:'60px' } }, [
              el('div', { class:'mana-bar-fill', style:{ width:Math.min(cr.traditionalRate/22*100,100)+'%', background:'#caccce', height:'60px', borderRadius:'6px' } })
            ]),
            el('div', { class: 'mana-catblock-row', style:{ marginTop:'8px' } }, [
              el('span', { class:'mana-rowlabel', style:{ color:'#15c19f' } }, 'AI Incremental (' + pct((cr.catAddrPct||0)*100,0) + ' addr × ' + pct((cr.catAIRate||0)*100,1) + ' rate × ' + pct(r.sp.acceptanceRate*100,0) + '% accept × ' + pct((1-r.sp.grossToPLHaircut)*100,0) + '% realized)'),
              el('span', { class:'mana-rowval', style:{ color:'#15c19f' } }, approx(cr.aiUplift) + '  🟡')
            ]),
            el('div', { class: 'mana-bar-bg', style:{ height:'60px' } }, [
              el('div', { class:'mana-bar-fill', style:{ width:Math.min(cr.aiUplift/maxAiUplift*100,100)+'%', background:colors[i%colors.length], height:'60px', borderRadius:'6px' } })
            ])
          ]));
        });
        tabContent.appendChild(el('div', { class:'mana-footnote' }, 'Values are benchmark-based estimates. Traditional rates sourced from GAO, McKinsey, BCG, APQC. AI incremental rates use per-category addressability and uplift rates with ' + pct(r.sp.acceptanceRate*100,0) + '% supplier acceptance and ' + pct(r.sp.grossToPLHaircut*100,0) + '% P&L haircut.'));

      } else if (state.activeTab === 'benchmark') {
        tabContent.appendChild(el('div', { class: 'mana-tab-title' }, 'Benchmark — ' + r.preset.name + ' (AI Negotiation Rate on Tail Spend)'));
        var bSections = [
          { heading: 'Industry Benchmarks (Research-Based)', items: [
            { label: 'Top Quartile (AI Optimistic)',   v: r.preset.benchmark.high, c: '#15c19f' },
            { label: 'Industry Average (AI Moderate)', v: r.preset.benchmark.mid,  c: '#2461db' },
            { label: 'Conservative (New Deployments)', v: r.preset.benchmark.low,  c: '#ffffff' }
          ]},
          { heading: 'Your Calculator Output', items: [
            { label: 'Your Projection (Effective AI Rate)', v: +r.effRate.toFixed(2), c: '#f0b429', bold: true }
          ]},
          { heading: 'User-Reported', items: [
            { label: 'Current Baseline (self-reported)', v: state.currentSavingsRate, c: '#e27d60' }
          ]}
        ];
        var allVals = []; bSections.forEach(function(s) { s.items.forEach(function(b) { allVals.push(b.v); }); });
        var bMax = Math.max.apply(null, allVals) * 1.4;
        bSections.forEach(function(s) {
          tabContent.appendChild(el('div', { style:{ color:'#ffffff', fontSize:'11px', fontWeight:'600', textTransform:'uppercase', letterSpacing:'0.5px', marginTop:'16px', marginBottom:'6px', borderBottom:'1px solid #0a2040', paddingBottom:'4px' } }, s.heading));
          s.items.forEach(function(b) {
            tabContent.appendChild(el('div', { class:'mana-benchrow' }, [
              el('div', { class:'mana-benchlabel', style:{ fontWeight:b.bold?'700':'400', color:b.bold?'#f0b429':'#ccc' } }, b.label),
              el('div', { class:'mana-bar-bg', style:{ height:'60px' } }, [
                el('div', { class:'mana-bar-fill', style:{ width:Math.min(b.v/bMax*100,100)+'%', background:b.c, height:b.bold?'60px':'50px', marginTop:b.bold?'0':'5px', borderRadius:'6px', boxShadow:b.bold?'0 0 12px '+b.c:'none', transition:'width .5s' } })
              ]),
              el('div', { class:'mana-benchval', style:{ color:b.c } }, b.v + '%')
            ]));
          });
        });
        tabContent.appendChild(el('div', { class:'mana-footnote' }, 'Industry benchmarks are research-sourced (McKinsey, BCG, Walmart/Pactum). Your Projection is calculated from your inputs above. Anchored to Walmart/Pactum: 1.5% pilot → 3% scaled (Bloomberg 2023, HBR 2022).'));
      }

      resultsWrap.appendChild(tabContent);

      resultsWrap.appendChild(el('div', { class:'mana-research-footnote' }, [
        el('strong', null, 'Methodology: '),
        'AI savings anchored to Walmart/Pactum deployment (1.5% pilot → 3% at scale, 68% deal-closure rate, Bloomberg 2023 / HBR 2022). ',
        'Category benchmarks sourced from McKinsey, BCG, APQC, GAO, and Beeline/Everest Group. ',
        'Industry tail spend profiles from BCG, McKinsey, and Sievo benchmarking data. ',
        'FTE costs: BLS ECEC data with 1.40× load factor. ',
        'Maverick leakage: Hackett Group and Ardent Partners 2025 CPO study. ',
        'All projections are estimates. Actual results depend on implementation quality, supplier mix, and organisational maturity.'
      ]));

      var exportBar = el('div', { class:'mana-exportbar', style:{ display:'flex', gap:'10px', marginTop:'12px' } });
      var copyBtn  = el('button', { class:'mana-calcbtn', style:{ fontSize:'15px', padding:'16px', flex:'1' } }, '📋 Copy Summary');
      copyBtn.addEventListener('click', function() {
        var ok = copySummary(); if (ok) { copyBtn.textContent = '✅ Copied!'; setTimeout(function() { copyBtn.textContent = '📋 Copy Summary'; }, 2000); }
      });
      var reportBtn = el('button', { class:'mana-calcbtn', style:{ fontSize:'15px', padding:'16px', flex:'1', background:'#0035af', color:'#ffffff' } }, '📄 Export Report');
      reportBtn.addEventListener('click', function() {
        var ok = generateReport(); if (ok) { reportBtn.textContent = '✅ Downloaded!'; setTimeout(function() { reportBtn.textContent = '📄 Export Report'; }, 2000); }
      });
      var printBtn = el('button', { class:'mana-calcbtn', style:{ fontSize:'15px', padding:'16px', flex:'1', background:'#0035af' } }, '🖨 Print');
      printBtn.addEventListener('click', function() { window.print(); });
      exportBar.appendChild(copyBtn); exportBar.appendChild(reportBtn); exportBar.appendChild(printBtn);
      resultsWrap.appendChild(exportBar);

      wrap.appendChild(resultsWrap);
    }

    container.appendChild(wrap);
  }

  // ─── UI HELPERS ────────────────────────────────────────────────────────────
  function panel(children, hidden) {
    var p = el('div', { class: 'mana-panel' });
    if (hidden) p.style.display = 'none';
    children.forEach(function(c) { if (c) p.appendChild(c); });
    return p;
  }
  function lbl(t) { return el('label', { class: 'mana-label' }, t); }

  function makeSlider(min, max, step, val, pre, suf, onChange) {
    var currentVal = +val;
    var w     = el('div', { class: 'mana-slrow' });
    var track = el('div', { class: 'mana-cslider', role: 'slider', tabindex: '0' });
    track.setAttribute('aria-valuemin', min);
    track.setAttribute('aria-valuemax', max);
    track.setAttribute('aria-valuenow', currentVal);
    var fill  = el('div', { class: 'mana-cslider-fill' });
    var thumb = el('div', { class: 'mana-cslider-thumb' });
    track.appendChild(fill); track.appendChild(thumb);
    var label = el('span', { class: 'mana-slval' }, pre + currentVal + suf);

    function clamp(v) { return Math.min(max, Math.max(min, v)); }
    function snapStep(v) {
      var snapped = Math.round((v - min) / step) * step + min;
      return +snapped.toFixed((step.toString().split('.')[1] || '').length);
    }
    function pctFromVal(v) { return (v - min) / (max - min) * 100; }
    function applyVal(v, fireChange) {
      currentVal = v;
      var p = pctFromVal(v);
      fill.style.width  = p + '%';
      thumb.style.left  = 'calc(' + p + '% - 11px)';
      label.textContent = pre + v + suf;
      track.setAttribute('aria-valuenow', v);
      if (fireChange) onChange(v);
    }
    applyVal(currentVal, false);

    function valFromPointer(e) {
      var rect = track.getBoundingClientRect();
      var clientX = e.touches ? e.touches[0].clientX : e.clientX;
      var ratio = Math.min(1, Math.max(0, (clientX - rect.left) / rect.width));
      return snapStep(clamp(min + ratio * (max - min)));
    }

    track.addEventListener('mousedown', function(e) {
      e.preventDefault();
      thumb.classList.add('mana-cslider-thumb--active');
      applyVal(valFromPointer(e), false);
      _activeDrag = {
        move: function(ev) { applyVal(valFromPointer(ev), false); },
        end:  function()   { thumb.classList.remove('mana-cslider-thumb--active'); onChange(currentVal); }
      };
    });
    track.addEventListener('touchstart', function(e) {
      e.preventDefault();
      thumb.classList.add('mana-cslider-thumb--active');
      applyVal(valFromPointer(e), false);
      _activeDrag = {
        move: function(ev) { applyVal(valFromPointer(ev), false); },
        end:  function()   { thumb.classList.remove('mana-cslider-thumb--active'); onChange(currentVal); }
      };
    }, { passive: false });
    track.addEventListener('keydown', function(e) {
      var delta = 0;
      if (e.key === 'ArrowRight' || e.key === 'ArrowUp')  delta =  step;
      if (e.key === 'ArrowLeft'  || e.key === 'ArrowDown') delta = -step;
      if (e.key === 'Home') { applyVal(min, true); return; }
      if (e.key === 'End')  { applyVal(max, true); return; }
      if (delta !== 0) { e.preventDefault(); applyVal(snapStep(clamp(currentVal + delta)), true); }
    });

    w.appendChild(track); w.appendChild(label);
    return w;
  }

  function makeSelect(options, selected, onChange) {
    var s = el('select', { class:'mana-select', role:'listbox' });
    options.forEach(function(o) {
      var opt = el('option', { value: o.value }, o.label);
      if (o.value === selected) opt.selected = true;
      s.appendChild(opt);
    });
    s.addEventListener('change', function() { onChange(this.value); });
    return s;
  }

  // ─── STYLES ────────────────────────────────────────────────────────────────
  function injectStyles() {
    if (document.getElementById('mana-styles-v32')) return;
    var s = document.createElement('style');
    s.id = 'mana-styles-v32';
    s.textContent = [
      "@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');",
      "#merlin-ana-calculator .mana-bar-bg svg,#merlin-ana-calculator .mana-results-page svg{max-width:none !important;overflow:visible}",
      ".mana-wrap{font-family:'Inter',-apple-system,sans-serif;background:linear-gradient(160deg,#041334 0%,#0a3ba8 55%,#1a5beb 100%);color:#fff;min-height:600px;padding:140px 16px 60px}",
      ".mana-header{text-align:center;margin-bottom:32px}",
      ".mana-badge{display:inline-block;background:rgba(21,193,159,.15);border-radius:8px;padding:5px 14px;font-size:12px;color:#15c19f;font-weight:600;margin-bottom:10px;letter-spacing:.05em}",
      ".mana-title{font-size:30px;font-weight:800;margin:0 0 8px;background:linear-gradient(135deg,#fff,#fdfeff);-webkit-background-clip:text;-webkit-text-fill-color:transparent}",
      ".mana-header-sub{font-size:15px;color:rgba(255,255,255,0.7);margin:0;line-height:1.6}",
      ".mana-step-indicator{display:flex;align-items:center;justify-content:center;gap:12px;margin-bottom:28px}",
      ".mana-step-indicator--slim{margin-bottom:0;flex:1;justify-content:center}",
      ".mana-step{display:flex;align-items:center;gap:8px}",
      ".mana-step-num{width:28px;height:28px;border-radius:50%;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#aaa}",
      ".mana-step-num--done{background:#15c19f;border-color:#15c19f;color:#fff}",
      ".mana-step--active .mana-step-num{background:linear-gradient(135deg,#2461db,#15c19f);border-color:#15c19f;color:#fff}",
      ".mana-step-label{font-size:12px;font-weight:600;color:#aaa;text-transform:uppercase;letter-spacing:.04em}",
      ".mana-step--active .mana-step-label{color:#ffffff}",
      ".mana-step-divider{flex:1;max-width:60px;height:1px;background:rgba(255,255,255,0.15)}",
      ".mana-inputs-centered{max-width:1080px;margin:0 auto}",
      ".mana-inputs-grid{display:grid;grid-template-columns:1fr 1fr;gap:18px;margin-bottom:20px}",
      "@media(max-width:820px){.mana-inputs-grid{grid-template-columns:1fr}}",
      ".mana-calcbtn-wrap{display:flex;justify-content:flex-end;margin-top:4px}",
      ".mana-calcbtn-wrap .mana-calcbtn{width:50%}",
      "@media(max-width:820px){.mana-calcbtn-wrap{justify-content:center}.mana-calcbtn-wrap .mana-calcbtn{width:100%}}",
      ".mana-results-page{max-width:1080px;margin:0 auto}",
      ".mana-results-topbar{display:flex;align-items:center;gap:12px;margin-bottom:20px;flex-wrap:wrap}",
      ".mana-back-btn{background:rgba(255,255,255,0.07);border:1px solid rgba(255,255,255,0.15);border-radius:8px;color:#ffffff;font-size:13px;font-weight:600;padding:8px 16px;cursor:pointer;font-family:inherit;transition:all .2s;white-space:nowrap}",
      ".mana-back-btn:hover{background:rgba(255,255,255,0.13);border-color:rgba(255,255,255,0.3)}",
      ".mana-results-hero{background:linear-gradient(135deg,rgba(21,193,159,0.12),rgba(36,97,219,0.12));border:1px solid rgba(21,193,159,0.25);border-radius:16px;padding:28px 32px;margin-bottom:18px;text-align:center}",
      ".mana-results-hero-label{font-size:12px;color:#15c19f;font-weight:600;text-transform:uppercase;letter-spacing:.06em;margin-bottom:8px}",
      ".mana-results-hero-val{font-size:54px;font-weight:800;color:#15c19f;line-height:1.1;margin-bottom:4px}",
      ".mana-results-hero-sub{font-size:14px;color:#d5dade;margin-bottom:20px}",
      ".mana-hero-chips{display:flex;gap:12px;justify-content:center;flex-wrap:wrap}",
      ".mana-hero-chip{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:12px 18px;min-width:140px;text-align:center}",
      ".mana-hero-chip-val{font-size:20px;font-weight:700;margin-bottom:3px}",
      ".mana-hero-chip-label{font-size:11px;color:#a0aec0;font-weight:500}",
      ".mana-panel{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);border-radius:12px;padding:18px;margin-bottom:12px}",
      ".mana-label{display:block;font-size:12px;color:#ffffff;margin-bottom:6px;font-weight:600;text-transform:uppercase;letter-spacing:.05em}",
      ".mana-select{width:100%;background:#cbdbff;border:1px solid rgba(255,255,255,.12);border-radius:8px;padding:8px 12px;color:#000000;font-size:13px;font-family:inherit}",
      ".mana-meta{font-size:12px;color:#d5dade;margin-top:7px;line-height:1.6}",
      ".mana-note{font-size:12px;color:#d5dade;margin-top:5px;line-height:1.5}",
      ".mana-slrow{display:flex;align-items:center;gap:12px}",
      ".mana-cslider{position:relative;flex:1;height:36px;cursor:pointer;user-select:none;-webkit-user-select:none;display:flex;align-items:center}",
      ".mana-cslider::before{content:'';position:absolute;left:0;right:0;height:8px;border-radius:4px;background:rgba(255,255,255,0.12);top:50%;transform:translateY(-50%)}",
      ".mana-cslider-fill{position:absolute;left:0;height:8px;border-radius:4px;background:linear-gradient(90deg,#2461db,#15c19f);top:50%;transform:translateY(-50%);pointer-events:none}",
      ".mana-cslider-thumb{position:absolute;width:24px;height:24px;border-radius:50%;background:linear-gradient(135deg,#15c19f,#2461db);border:2.5px solid #ffffff;box-shadow:0 2px 10px rgba(0,0,0,0.5);top:50%;transform:translateY(-50%);pointer-events:none;transition:transform .1s,box-shadow .1s}",
      ".mana-cslider:hover .mana-cslider-thumb{transform:translateY(-50%) scale(1.15);box-shadow:0 4px 16px rgba(21,193,159,0.5)}",
      ".mana-cslider-thumb--active{transform:translateY(-50%) scale(1.25) !important;box-shadow:0 4px 20px rgba(21,193,159,0.7) !important}",
      ".mana-cslider:focus{outline:none}",
      ".mana-cslider:focus .mana-cslider-thumb{box-shadow:0 0 0 3px rgba(21,193,159,0.4),0 2px 10px rgba(0,0,0,0.5)}",
      ".mana-slval{font-size:14px;font-weight:700;min-width:62px;text-align:right;color:#e2e8f0;white-space:nowrap}",
      ".mana-catrow{margin-bottom:10px}",
      ".mana-catrow-top{display:flex;justify-content:space-between;font-size:12px;margin-bottom:3px;color:#ccc}",
      ".mana-catpct{color:#15c19f;font-weight:600}",
      ".mana-cattotal{font-size:12px;margin-top:8px}",
      ".mana-scrow{display:flex;gap:8px;margin-bottom:8px}",
      ".mana-scbtn{flex:1;background:transparent;border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:7px 4px;color:#ffffff;font-size:12px;font-family:inherit;cursor:pointer}",
      ".mana-scbtn--active{background:#3abdeb;border-color:rgba(21,193,159,.3);color:#ffffff;font-weight:600}",
      ".mana-calcbtn{width:100%;background:#0036b0;border:solid 2px white;border-radius:30px;padding:15px;color:#fff;font-size:15px;font-weight:700;font-family:inherit;cursor:pointer;margin-top:2px;transition:all .2s}",
      ".mana-calcbtn--cta{padding:18px;font-size:17px;letter-spacing:.02em;box-shadow:0 8px 32px rgba(37,117,252,0.35)}",
      ".mana-calcbtn:hover,.mana-calcbtn--cta:hover{background:#0035af !important;transform:translateY(-2px);color:#ffffff;border:solid 2px white;box-shadow:0 12px 36px rgba(21,193,159,0.3)}",
      ".mana-cardgrid{display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px}",
      "@media(max-width:640px){.mana-cardgrid{grid-template-columns:1fr}}",
      ".mana-card{border-radius:12px;padding:14px}",
      ".mana-card--amber{background:rgba(240,180,41,.10);border:1px solid rgba(240,180,41,.3)}",
      ".mana-card--green{background:rgba(21,193,159,.08);border:1px solid rgba(21,193,159,.2)}",
      ".mana-card--blue{background:rgba(36,97,219,.08);border:1px solid rgba(36,97,219,.2)}",
      ".mana-card--gray{background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)}",
      ".mana-card-label{font-size:10px;color:#ffffff;margin-bottom:4px;text-transform:uppercase;letter-spacing:.04em;font-weight:600}",
      ".mana-card-value{font-size:22px;font-weight:700;color:#15c19f!important}",
      ".mana-card-sub{font-size:10px;color:#d5dade;margin-top:4px;line-height:1.5}",
      ".mana-card--amber .mana-card-value{color:#f0b429}",
      ".mana-card--blue .mana-card-value{color:#5a8de6}",
      ".mana-card--gray .mana-card-value{color:#a0aec0}",
      ".mana-tabbar{display:flex;gap:8px;margin-bottom:10px}",
      ".mana-tab{background:transparent;border:1px solid rgba(255,255,255,.1);border-radius:8px;padding:8px 16px;color:#ffffff;font-size:13px;font-family:inherit;cursor:pointer;transition:all .2s}",
      ".mana-tab--active{background:rgba(21,193,159,.15);border-color:rgba(21,193,159,.3);color:#15c19f;font-weight:600}",
      ".mana-tab-title{font-size:13px;font-weight:600;margin-bottom:14px;color:#ddd}",
      ".mana-yearblock{margin-bottom:20px}",
      ".mana-yearblock-header{display:flex;align-items:center;gap:10px;margin-bottom:8px}",
      ".mana-yearlabel{font-size:13px;font-weight:600;color:#ccc;min-width:110px}",
      ".mana-yearval{font-size:16px;font-weight:700;color:#15c19f;min-width:80px}",
      ".mana-yearnote{font-size:12px;color:#d5dade}",
      ".mana-yeardetail{font-size:12px;color:#ffffff;margin-top:6px}",
      ".mana-bar-bg{background:rgba(255,255,255,.06);border-radius:6px;overflow:hidden;margin-bottom:2px}",
      ".mana-bar-fill{border-radius:6px;transition:width .5s}",
      ".mana-legend{display:flex;gap:14px;margin-top:14px;flex-wrap:wrap}",
      ".mana-legend-item{display:flex;align-items:center;gap:5px;font-size:11px;color:#ffffff}",
      ".mana-legend-dot{width:10px;height:10px;border-radius:50%}",
      ".mana-catblock{margin-bottom:20px;padding-bottom:16px;border-bottom:1px solid rgba(255,255,255,.05)}",
      ".mana-catblock-top{display:flex;justify-content:space-between;font-size:13px;margin-bottom:8px;color:#ccc;font-weight:600}",
      ".mana-catblock-row{display:flex;justify-content:space-between;font-size:12px;margin-bottom:4px}",
      ".mana-rowlabel{color:#ffffff}",
      ".mana-rowval{font-weight:600}",
      ".mana-benchrow{margin-bottom:16px}",
      ".mana-benchlabel{font-size:12px;margin-bottom:6px}",
      ".mana-benchval{font-size:13px;font-weight:600;text-align:right;margin-top:4px}",
      ".mana-footnote{font-size:12px;color:#d5dade;margin-top:12px;line-height:1.6}",
      ".mana-research-footnote{padding:12px 14px;background:rgba(255,255,255,.02);border:1px solid rgba(255,255,255,.05);border-radius:8px;font-size:10px;color:#caccce;line-height:1.6;margin-top:10px}",
      "@media(max-width:640px){.mana-exportbar{flex-direction:column}.mana-exportbar .mana-calcbtn{width:100%}}"
    ].join('\n');
    document.head.appendChild(s);
  }

  // ─── ANALYTICS ─────────────────────────────────────────────────────────────
  function trackEvent(name, data) {
    try { if (window.MerlinANAAnalytics) window.MerlinANAAnalytics(name, data); } catch(e) {}
  }

  // ─── ERROR BOUNDARY ────────────────────────────────────────────────────────
  function safeRender() {
    try { render(); }
    catch(e) {
      console.error('Merlin ANA render error:', e);
      var c = document.getElementById(CONTAINER_ID);
      if (c) c.innerHTML = '<div style="color:#e27d60;padding:20px;font-family:sans-serif;">Calculator error. Please refresh.</div>';
    }
  }

  // ─── COPY SUMMARY ──────────────────────────────────────────────────────────
  function copySummary() {
    try {
      var r = calculate(state);
      var y1 = r.year.y1;
      var lines = [
        'Merlin ANA Savings — ' + r.preset.name + ' (' + r.sp.label + ')',
        '═══════════════════════════════════════════',
        'Total Value Stack Y1: ' + fmt(r.total(y1)), '',
        'P&L Impact:',
        '  AI Negotiation Savings:       ' + fmt(y1.ai),
        '  Maverick Compliance Recovery: ' + fmt(y1.maverick),
        '  Subtotal P&L:                 ' + fmt(y1.ai + y1.maverick), '',
        'Capacity Value:',
        '  Labor (' + pct(r.laborRealizationFactor*100,0) + ' realization): ' + fmt(y1.labor),
        '  Full capacity:                ' + fmt(r.laborCapacityFull), '',
        'Cash Flow:',
        '  Working Capital:              ' + fmt(y1.wc), '',
        'Key Parameters:',
        '  Tail spend: ' + fmt(r.tailSpend) + ' · Addressable: ' + fmt(r.addressable),
        '  Effective AI rate: ' + pct(r.effRate,2) + ' · Benchmark: ' + r.bStatus,
        '  Negotiations: ' + r.txCount.toLocaleString() + ' · FTE freed: ' + r.fteSaved.toFixed(1), '',
        '3-Year Projection:',
        '  Y1: ' + fmt(r.total(y1)) + ' · Y2: ' + fmt(r.total(r.year.y2)) + ' · Y3: ' + fmt(r.total(r.year.y3)), '',
        'Generated by Merlin ANA Savings Calculator v' + VERSION
      ];
      navigator.clipboard.writeText(lines.join('\n')).then(function() { trackEvent('copy_summary', {}); });
      return true;
    } catch(e) { return false; }
  }

  // ─── REPORT EXPORT ─────────────────────────────────────────────────────────
  function generateReport() {
    try {
      var r = calculate(state);
      var y1 = r.year.y1, y2 = r.year.y2, y3 = r.year.y3;
      var t1 = r.total(y1), t2 = r.total(y2), t3 = r.total(y3);
      var date = new Date().toLocaleDateString('en-US', { year:'numeric', month:'long', day:'numeric' });

      var html = '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><title>Merlin ANA Savings Report</title>';
      html += '<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">';
      html += '<style>body{font-family:Inter,Arial,sans-serif;background:#fff;color:#1a202c;max-width:900px;margin:0 auto;padding:40px 32px;line-height:1.6}h1{font-size:28px;color:#0036B0}h2{font-size:20px;color:#0036B0;margin-top:32px;border-bottom:2px solid #e2e8f0;padding-bottom:6px}table{width:100%;border-collapse:collapse;font-size:13px;margin:12px 0 20px}th{background:#f7fafc;color:#0036B0;font-weight:700;padding:10px 12px;border:1px solid #e2e8f0;text-align:left}td{padding:8px 12px;border:1px solid #e2e8f0}tr:nth-child(even){background:#f7fafc}.num{text-align:right;font-family:monospace}.hero{background:linear-gradient(135deg,#0036B0,#2461db);color:#fff;padding:28px 32px;border-radius:12px;margin:24px 0}.hero-val{font-size:42px;font-weight:800}.disclaimer{background:#fffaf0;border-left:4px solid #ed8936;padding:14px 18px;margin:20px 0;font-size:12px;color:#975a16}.footer{margin-top:40px;border-top:1px solid #e2e8f0;padding-top:20px;font-size:12px;color:#a0aec0;text-align:center}</style></head><body>';
      html += '<h1>Merlin ANA Savings Report</h1>';
      html += '<p style="color:#718096;font-size:14px;">Autonomous Negotiation Agent — Tail Spend ROI Projection · ' + date + '</p>';
      html += '<div class="hero"><div class="hero-val">' + fmt(t1) + '</div><p>Total Value Stack — Year 1 (' + r.sp.label + ') · ' + r.preset.name + ' · ' + fmt(state.totalSpend*1e6) + ' spend</p></div>';
      html += '<h2>3-Year Projection</h2><table><tr><th>Component</th><th class="num">Year 1</th><th class="num">Year 2</th><th class="num">Year 3</th><th>Note</th></tr>';
      html += '<tr><td>AI Negotiation</td><td class="num">'+fmt(y1.ai)+'</td><td class="num">'+fmt(y2.ai)+'</td><td class="num">'+fmt(y3.ai)+'</td><td>Erodes</td></tr>';
      html += '<tr><td>Maverick Recovery</td><td class="num">'+fmt(y1.maverick)+'</td><td class="num">'+fmt(y2.maverick)+'</td><td class="num">'+fmt(y3.maverick)+'</td><td>Erodes</td></tr>';
      html += '<tr><td>Labor Capacity</td><td class="num">'+fmt(y1.labor)+'</td><td class="num">'+fmt(y2.labor)+'</td><td class="num">'+fmt(y3.labor)+'</td><td>Stable</td></tr>';
      html += '<tr><td>Working Capital</td><td class="num">'+fmt(y1.wc)+'</td><td class="num">'+fmt(y2.wc)+'</td><td class="num">'+fmt(y3.wc)+'</td><td>Stable</td></tr>';
      html += '<tr style="font-weight:700;background:#ebf8ff"><td>Total</td><td class="num">'+fmt(t1)+'</td><td class="num">'+fmt(t2)+'</td><td class="num">'+fmt(t3)+'</td><td></td></tr>';
      html += '<tr style="font-weight:700;background:#f0fff4"><td>Cumulative 3-Year</td><td colspan="3" class="num" style="font-size:18px;color:#0036B0">'+fmt(t1+t2+t3)+'</td><td></td></tr></table>';
      html += '<div class="disclaimer">All projections are estimates. Actual results depend on implementation quality, supplier mix, and organisational maturity.</div>';
      html += '<div class="footer">Merlin ANA Savings Calculator v' + VERSION + ' · ' + MODEL_VERSION + '</div></body></html>';

      var blob = new Blob([html], { type:'text/html' });
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = 'Merlin_ANA_Report_' + r.preset.name.replace(/[^a-zA-Z0-9]/g,'_') + '_' + state.scenario + '.html';
      document.body.appendChild(a); a.click(); document.body.removeChild(a);
      URL.revokeObjectURL(url);
      return true;
    } catch(e) { return false; }
  }

  // ─── INIT ──────────────────────────────────────────────────────────────────
  function init() {
    var container = document.getElementById(CONTAINER_ID);
    if (!container) { console.error('Merlin ANA: #' + CONTAINER_ID + ' not found'); return; }

    var restored = loadStateFromSession();
    safeRender();
    bindModalEvents();

    if (restored === 'results') {
      trackEvent('calculate_reload_recovery', { industry: state.industry, scenario: state.scenario });
    }
  }

  if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); }
  else { init(); }

  window.MerlinANACalculator = {
    init: init, version: VERSION,
    setState: function(ns) { Object.assign(state, ns); safeRender(); },
    getResults: function() { return calculate(state); },
    copySummary: copySummary, generateReport: generateReport,
    openModal:  function() { modal.open(); },
    closeModal: function() { modal.close(); },
    triggerResults: triggerCalculateAndShow
  };
})();
  </script>
<?php get_footer(); ?>