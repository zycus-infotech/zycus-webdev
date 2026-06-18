<?php
/*
Template Name: Supplier Risk Calculator
Description: Custom page template for displaying the Supplier Risk Calculator
*/
get_header(); // This includes the header.php file
?>

<style>
:root {
  --blue-288: #002D72;
  --blue-293: #003DA5;
  --blue-639: #0095C8;
  --teal-3265: #00C7B1;
  --green: #10b981;
  --orange: #f59e0b;
  --red: #ef4444;
  --bg: #f7f9fc;
  --text: #0b1220;
  --muted: #5b6b86;
  --border: rgba(0,0,0,.08);
  --shadow: 0 14px 40px rgba(0,0,0,.12);
  --radius: 18px;
  --container: 1100px;
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { margin: 0; padding: 0; }
body {
  font-family: "Open Sans", system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, sans-serif;
  color: var(--text);
  background: var(--bg);
  line-height: 1.6;
}
h1,h2,h3,h4,h5,p, span{
font-family: "Open Sans", sans-serif !important;
}
.brand img{
    max-width: 150px;
}
/*.page-id-245173 .ekit-template-content-header{*/
/*    display:none;*/
/*}*/
/*.page-id-245173 .ekit-template-content-footer{*/
/*    display:none;*/
/*}*/
.container { max-width: var(--container); margin: 0 auto; padding: 0 20px; }

/* Header */
.header {
  background: #fff;
  border-bottom: 1px solid var(--border);
  padding: 20px 0;
  text-align: center;
}
.logo { height: 44px; }

/* Hero */
.hero {
  background: #fff;
  padding: 50px 0 60px;
  position: relative;
  overflow: hidden;
}
.hero::before {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, rgba(0,199,177,.03), rgba(0,61,165,.05));
  z-index: 0;
}
.hero-content {
  position: relative;
  z-index: 1;
  text-align: center;
  max-width: 800px;
  margin: 0 auto;
}

.badge {
  display: inline-flex;
  gap: 8px;
  align-items: center;
  font-weight: 700;
  font-size: 13px;
  color: var(--blue-293);
  background: linear-gradient(135deg, rgba(0,199,177,.12), rgba(0,61,165,.12));
  padding: 7px 14px;
  border-radius: 999px;
  margin-bottom: 16px;
  border: 1px solid rgba(0,61,165,.15);
}
.badge-icon {
  width: 16px;
  height: 16px;
  border-radius: 4px;
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-639));
}

h1 {
    font-size: clamp(36px, 5vw, 52px);
    line-height: 1.1;
    margin: 0 0 16px;
    font-weight: 800;
    letter-spacing: -.02em;
    color: #0a1628;
    text-transform: capitalize;
}
.h1-accent {
  background: linear-gradient(90deg, var(--blue-293), var(--blue-639) 50%, var(--teal-3265));
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline;
}

.subhead {
  font-size: 18px;
  color: #2d4461;
  line-height: 1.6;
  max-width: 735px;
  margin: 0 auto;
  padding-bottom: 20px;
}

/* Calculator Section */
.calculator-section { padding: 60px 0 80px; }

.calculator-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 40px;
  align-items: start;
}

/* Input Card */
.input-card {
  background: #fff;
  border: 2px solid var(--blue-293);
  border-radius: var(--radius);
  box-shadow: 0 20px 50px rgba(0,61,165,.15);
  padding: 32px;
}
.input-card h2 {
  font-size: 22px;
  font-weight: 800;
  color: #0a1628;
  margin: 0 0 24px;
  display: flex;
  align-items: center;
  gap: 10px;
  text-transform: capitalize;
}
.input-card h2::before {
  content: '';
  width: 6px;
  height: 28px;
  background: linear-gradient(180deg, var(--blue-293), var(--teal-3265));
  border-radius: 3px;
}

.field { margin-bottom: 20px; }
.field label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #1e3a5f;
  text-transform: uppercase;
  letter-spacing: .03em;
  margin-bottom: 8px;
}
.field .helper {
  font-size: 12px;
  color: var(--muted);
  font-weight: 400;
  text-transform: none;
  letter-spacing: 0;
  margin-left: 4px;
}

.input {
  width: 100%;
  border: 2px solid #e1e8f0;
  border-radius: 12px;
  padding: 13px 16px;
  font-size: 15px;
  font-family: inherit;
  outline: none;
  transition: all .2s;
}
.input:focus {
  border-color: var(--blue-639);
  box-shadow: 0 0 0 4px rgba(0,149,200,.12);
}
select.input {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath fill='%23003DA5' d='M6 8L0 0h12z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 14px center;
  padding-right: 40px;
  background-color: #fff;
}

/* Slider */
.slider-container { position: relative; padding-top: 8px; }
.slider {
  -webkit-appearance: none;
  width: 100%;
  height: 8px;
  border-radius: 4px;
  background: linear-gradient(90deg, var(--teal-3265), var(--blue-293));
  outline: none;
}
.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background: #fff;
  border: 3px solid var(--blue-293);
  box-shadow: 0 2px 8px rgba(0,61,165,.25);
  cursor: pointer;
  transition: all .2s;
}
.slider::-webkit-slider-thumb:hover {
  transform: scale(1.1);
  box-shadow: 0 4px 12px rgba(0,61,165,.35);
}
.slider-value {
  position: absolute;
  right: 0;
  top: -4px;
  font-size: 18px;
  font-weight: 700;
  color: var(--blue-293);
}

.btn {
  appearance: none;
  border: 0;
  cursor: pointer;
  font-weight: 700;
  font-size: 16px;
  border-radius: 14px;
  padding: 16px 28px;
  transition: all .15s;
  width: 100%;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  font-family: inherit;
  margin-top: 8px;
}
.btn:active { transform: translateY(1px); }
.btn-primary {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  box-shadow: 0 12px 28px rgba(0,61,165,.3);
}
.btn-primary:hover {
  box-shadow: 0 16px 36px rgba(0,61,165,.38);
  transform: translateY(-2px);
  color:#fff;
}
.modal-content .gform_button {
    background: linear-gradient(135deg, #003da5, #0095c8) !important;
    color: #fff!important;
    box-shadow: 0 8px 20px rgba(0, 61, 165, .25)!important;
   
}
.modal-content .gform_button:hover {
    transform: translateY(-2px)!important;
    box-shadow: 0 12px 24px rgba(0, 61, 165, .25)!important;
    color:#fff;
}
.ginput_container input[type="text"],
.ginput_container input[type="email"],
.ginput_container input[type="tel"] {
    width: 100%;
    border: 2px solid #e1e8f0;
    border-radius: 12px;
    padding: 13px 16px;
    font-size: 15px;
    font-family: inherit;
    outline: none;
    transition: all .2s;
    background: #fff;
}
/* Results Card */
.results-card {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: var(--radius);
  box-shadow: var(--shadow);
  overflow: hidden;
  position: sticky;
  top: 20px;
}
.results-header {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  padding: 24px 32px;
  text-align: center;
}
.results-header h2 {
  font-size: 22px;
  font-weight: 800;
  color: #fff;
  margin: 0;
  text-transform: capitalize;
}
.results-body { padding: 28px; }

/* Locked State */
.results-locked { text-align: center; padding: 40px 20px; }
.lock-icon {
  width: 80px;
  height: 80px;
  background: linear-gradient(135deg, rgba(0,199,177,.1), rgba(0,149,200,.15));
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 20px;
  font-size: 36px;
}
.results-locked h3 {
  font-size: 20px;
  font-weight: 700;
  color: #0a1628;
  margin: 0 0 12px;
}
.results-locked p {
  color: var(--muted);
  font-size: 15px;
  margin: 0 0 24px;
  line-height: 1.6;
}
.btn-unlock {
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-639));
  color: #fff;
  box-shadow: 0 12px 28px rgba(0,199,177,.3);
}
.btn-unlock:hover {
  box-shadow: 0 16px 36px rgba(0,199,177,.4);
  transform: translateY(-2px);
  color:#fff;
}

/* Results Content */
.results-content { display: none; }
.results-content.visible {
  display: block;
  animation: fadeIn .4s ease-out;
}
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.result-main {
  background: linear-gradient(135deg, rgba(239,68,68,.08), rgba(239,68,68,.03));
  border: 1px solid rgba(239,68,68,.15);
  border-radius: 14px;
  padding: 24px;
  text-align: center;
  margin-bottom: 20px;
}
.result-main-label {
  font-size: 13px;
  font-weight: 600;
  color: var(--red);
  text-transform: uppercase;
  letter-spacing: .05em;
  margin-bottom: 8px;
}
.result-main-value {
  font-size: 42px;
  font-weight: 700;
  color: #991b1b;
}

.result-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px;
  margin-bottom: 24px;
}
.result-item {
  background: #fff;
  border: 1px solid var(--border);
  border-radius: 12px;
  padding: 16px;
  text-align: center;
}
.result-item.success {
  background: linear-gradient(135deg, rgba(16,185,129,.08), rgba(0,199,177,.05));
  border-color: rgba(16,185,129,.2);
}
.result-item.warning {
  background: linear-gradient(135deg, rgba(245,158,11,.08), rgba(245,158,11,.03));
  border-color: rgba(245,158,11,.2);
}
.result-label {
  font-size: 11px;
  font-weight: 600;
  color: var(--muted);
  text-transform: uppercase;
  letter-spacing: .04em;
  margin-bottom: 6px;
}
.result-value {
  font-size: 24px;
  font-weight: 700;
  color: #0a1628;
}
.result-item.success .result-value { color: #065f46; }
.result-item.warning .result-value { color: #92400e; }

.insights { border-top: 1px solid var(--border); padding-top: 20px; }
.insights h4 {
  font-size: 14px;
  font-weight: 700;
  color: #1e3a5f;
  margin: 0 0 14px;
  text-transform: uppercase;
  letter-spacing: .03em;
}
.insight {
  display: flex;
  align-items: start;
  gap: 10px;
  padding: 10px 0;
  border-bottom: 1px solid rgba(0,0,0,.04);
  font-size: 14px;
  color: #2d4461;
  line-height: 1.5;
}
.insight:last-child { border-bottom: 0; }
.insight-icon {
  width: 20px;
  height: 20px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-639));
  display: flex;
  align-items: center;
  justify-content: center;
  color: #fff;
  font-size: 11px;
  font-weight: 700;
  flex-shrink: 0;
  margin-top: 2px;
}

/* Modal */
.modal-overlay {
  display: none;
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,.6);
  backdrop-filter: blur(4px);
  z-index: 9999;
  align-items: center;
  justify-content: center;
}
.modal-overlay.active { display: flex; }
.modal-content {
  background: #fff;
  border-radius: 20px;
  max-width: 480px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 30px 60px rgba(0,0,0,.3);
  animation: modalSlideUp .3s ease-out;
}
@keyframes modalSlideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}
.modal-header {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  padding: 30px;
  border-radius: 20px 20px 0 0;
  position: relative;
}
.modal-header h3 {
  font-size: 24px;
  margin: 0 0 8px;
  font-weight: 700;
  color:#fff;
}
.modal-header p {
  font-size: 14px;
  margin: 0;
  opacity: .95;
}
.modal-close {
  position: absolute;
  top: 20px;
  right: 20px;
  background: rgba(255,255,255,.2);
  border: 0;
  color: #fff;
  font-size: 24px;
  width: 36px !important;
  height: 36px !important;
  border-radius: 50%;
  padding:17px 20px 20px;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all .2s;
  
}
.modal-close:hover {
  background: rgba(255,255,255,.3);
  transform: scale(1.1);
}
.modal-body { padding: 30px; }
.modal-field { margin-bottom: 20px; }
.modal-field label {
  display: block;
  font-size: 13px;
  font-weight: 700;
  color: #1e3a5f;
  text-transform: uppercase;
  letter-spacing: .03em;
  margin-bottom: 8px;
}
.modal-field label .required { color: var(--red); }
.modal-field input {
  width: 100%;
  border: 2px solid #e1e8f0;
  border-radius: 12px;
  padding: 13px 16px;
  font-size: 15px;
  font-family: inherit;
  outline: none;
  transition: all .2s;
}
.modal-field input:focus {
  border-color: var(--blue-639);
  box-shadow: 0 0 0 4px rgba(0,149,200,.12);
}
.btn-modal-submit {
  width: 100%;
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  border: 0;
  border-radius: 12px;
  padding: 16px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all .2s;
  font-family: inherit;
}
.btn-modal-submit:hover {
  transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(0,61,165,.25);
  color:#fff;
}
.modal-footer {
  font-size: 12px;
  color: var(--muted);
  text-align: center;
  margin-top: 16px;
  line-height: 1.6;
}
.modal-footer a {
  color: var(--blue-293);
  text-decoration: underline;
}

/* Footer */
footer {
  padding: 40px 0;
  color: #4b5a73;
  border-top: 1px solid var(--border);
  text-align: center;
}
.brand {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  font-weight: 700;
  font-size: 18px;
  color: var(--blue-293);
  margin-bottom: 12px;
}
.brand-dot {
  width: 18px;
  height: 18px;
  border-radius: 5px;
  background: linear-gradient(135deg, var(--teal-3265), var(--blue-293));
}
.foot-text {
  font-size: 13px;
  color: var(--muted);
}
.cta-container {
    max-width: 750px;
    width: 100%;
}

.cta-card {
    background-color: #f5f5f7;
    border-radius: 24px;
    padding: 30px 20px;
    text-align: center;
}

.cta-heading {
    font-size: 28px;
    font-weight: 600;
    color: #1d1d1f;
    margin-bottom: 16px;
    line-height: 1.3;
}

.cta-subheading {
    font-size: 18px;
    color: #6e6e73;
    margin-bottom: 32px;
    line-height: 1.4;
}

.cta-button {
   width: 100%;
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  border: 0;
  border-radius: 12px;
  padding: 16px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: all .2s;
  font-family: inherit;
}

.cta-button:hover {
   transform: translateY(-2px);
  box-shadow: 0 12px 24px rgba(0,61,165,.25);
  color:#fff;
}

.cta-button:active {
    transform: translateY(0);
}

.cta-disclaimer {
    font-size: 16px;
    color: #86868b;
    font-style: italic;
    line-height: 1.5;
    padding-top: 25px;
}

/* Responsive Design */
@media (max-width: 768px) {
    .cta-card {
        padding: 40px 30px;
    }
    
    .cta-heading {
        font-size: 24px;
    }
    
    .cta-subheading {
        font-size: 16px;
    }
    
    .cta-button {
        font-size: 16px;
        padding: 16px 32px;
        width: 100%;
    }
    
    .cta-disclaimer {
        font-size: 14px;
        padding: 16px 32px;
    }
}
.htop {
    margin-top: 120px;
}
/* Responsive */
@media (max-width: 968px) {
  .calculator-grid { grid-template-columns: 1fr; }
  .results-card { position: static; }
}
@media (max-width: 677px) {
    .htop {
    margin-top: 120px;
}
  h1 { font-size: 32px; }
  .result-grid { grid-template-columns: 1fr; }
  .input-card, .results-body { padding: 24px; }
}
</style>


<!-- Header -->
<!--<header class="header htop">-->
  <!--<div class="brand">-->
  <!--  <img src="/wp-content/uploads/2025/01/zycus-new-logo.webp">-->
  <!--</div>-->
<!--</header>-->

<!-- Hero -->
<section class="hero htop">
  <div class="container hero-content">
    <div class="badge">
      <div class="badge-icon"></div>
      <span>Supplier Risk Management • Healthcare</span>
    </div>
    <h1>Supplier <span class="h1-accent">Risk Exposure</span> Calculator</h1>
    <p class="subhead">
      Quantify the financial impact of supplier disruptions on your clinical trials and operations. Understand your risk exposure and the value of proactive monitoring.
    </p>
  </div>
</section>

<!-- Calculator -->
<section class="calculator-section">
  <div class="container">
    <div class="calculator-grid">
      
      <!-- Input Card -->
      <div class="input-card">
        <h2>Your Supplier Portfolio</h2>
        
        <div class="field">
          <label>Number of Critical Suppliers</label>
          <input type="number" id="numSuppliers" class="input" value="25" min="1" max="500">
        </div>
        
        <div class="field">
          <label>Clinical Trial Portfolio Value <span class="helper">(USD)</span></label>
          <input type="number" id="portfolioValue" class="input" value="50000000" min="1000000" step="1000000">
        </div>
        
        <div class="field">
          <label>Average Daily Trial Delay Cost <span class="helper">(USD)</span></label>
          <input type="number" id="dailyCost" class="input" value="1000000" min="10000" step="10000">
        </div>
        
        <div class="field">
          <label>Alternate Supplier Qualification Time <span class="helper">(Days)</span></label>
          <input type="number" id="qualDays" class="input" value="180" min="30" max="365">
        </div>
        
        <div class="field">
          <label>Single-Source Dependencies</label>
          <div class="slider-container">
            <span class="slider-value" id="singleSourceValue">40%</span>
            <input type="range" id="singleSource" class="slider" min="0" max="100" value="40">
          </div>
        </div>
        
        <div class="field">
          <label>Current Risk Monitoring Approach</label>
          <select id="monitoring" class="input">
            <option value="none">No formal monitoring</option>
            <option value="annual">Annual reviews only</option>
            <option value="quarterly" selected>Quarterly assessments</option>
            <option value="continuous">Continuous monitoring</option>
          </select>
        </div>
        
        <button class="btn btn-primary" onclick="calculate()">
          <span>📊</span>
          <span>Calculate Risk Exposure</span>
        </button>
      </div>
      
      <!-- Results Card -->
      <div class="results-card">
        <div class="results-header">
          <h2>Your Risk Analysis</h2>
        </div>
        <div class="results-body">
          
          <!-- Locked State -->
          <div class="results-locked" id="resultsLocked">
            <div class="lock-icon">🔒</div>
            <h3>Unlock Your Results</h3>
            <p>Enter your details to see your complete risk analysis with personalized insights and recommendations.</p>
            <button class="btn btn-unlock" onclick="openModal()">
              <span>🔓</span>
              <span>Unlock My Results</span>
            </button>
          </div>
          
          <!-- Results Content -->
          <div class="results-content" id="resultsContent">
            <div class="result-main">
              <div class="result-main-label">Total Annual Risk Exposure</div>
              <div class="result-main-value" id="totalExposure">$0</div>
            </div>
            
            <div class="result-grid">
              <div class="result-item">
                <div class="result-label">High-Risk Suppliers</div>
                <div class="result-value" id="highRiskCount">0</div>
              </div>
              <div class="result-item warning">
                <div class="result-label">Avg. Per Supplier</div>
                <div class="result-value" id="avgExposure">$0</div>
              </div>
              <div class="result-item success">
                <div class="result-label">Early Warning Value</div>
                <div class="result-value" id="earlyWarning">$0</div>
              </div>
              <div class="result-item">
                <div class="result-label">Payback Period</div>
                <div class="result-value" id="payback">0 mo</div>
              </div>
            </div>
            
            <div class="insights">
              <h4>Key Insights</h4>
              <div id="insightsList"></div>
            </div>
               <div class="cta-container">
<div class="cta-card">
<h3>These numbers are based on industry benchmarks.</h3>
<p class="subhead">Want to pressure-test them against your actual situation?</p>
<a href="https://www.zycus.com/contact-us" class="cta-button">Book a 30-Min Strategy Session</a>
<p class="cta-disclaimer">No pitch. Just a procurement expert reviewing your inputs and showing what's realistic.</p>
</div>
</div>
          </div>
       
          
        </div>
      </div>
      
    </div>
  </div>
</section>

<!-- Footer -->
<!--<footer>-->
<!--  <div class="container">-->
<!--    <div class="brand">-->
<!--      <img src="/wp-content/uploads/2025/01/zycus-new-logo.webp">-->
<!--    </div>-->
<!--    <p class="foot-text">© 2025 Zycus Inc. All rights reserved.</p>-->
<!--  </div>-->
<!--</footer>-->

<!-- Lead Capture Modal -->
<div class="modal-overlay" id="leadModal">
  <div class="modal-content">
    <div class="modal-header">
      <button class="modal-close" onclick="closeModal()">×</button>
      <h3>Unlock Your Risk Analysis</h3>
      <p>Get your personalized results and recommendations</p>
    </div>
    <div class="modal-body">
        <?php echo do_shortcode('[gravityform id="293" title="false" description="false" ajax="true" ajax="true"]'); ?>
      <form id="leadForm" onsubmit="submitLead(event)" style="display:none;">
        <div class="modal-field">
          <label>First Name <span class="required">*</span></label>
          <input type="text" id="firstName" required placeholder="John">
        </div>
        <div class="modal-field">
          <label>Last Name <span class="required">*</span></label>
          <input type="text" id="lastName" required placeholder="Smith">
        </div>
        <div class="modal-field">
          <label>Work Email <span class="required">*</span></label>
          <input type="email" id="email" required placeholder="john@company.com">
        </div>
        <div class="modal-field">
          <label>Company <span class="required">*</span></label>
          <input type="text" id="company" required placeholder="Acme Pharma">
        </div>
        <div class="modal-field">
          <label>Job Title</label>
          <input type="text" id="title" placeholder="VP Procurement">
        </div>
        <button type="submit" class="btn-modal-submit">
          View My Results →
        </button>
      </form>
      <p class="modal-footer">
        By submitting, you agree to our <a href="/privacy-policy" target="_blank">Privacy Policy</a>.<br>
        We'll never share your information.
      </p>
    </div>
  </div>
</div>

<script>
// Calculation state
let calculatedResults = null;

// Slider update
document.getElementById('singleSource').addEventListener('input', function() {
  document.getElementById('singleSourceValue').textContent = this.value + '%';
});

// Format currency
function formatCurrency(value) {
  if (value >= 1000000000) return '$' + (value / 1000000000).toFixed(1) + 'B';
  if (value >= 1000000) return '$' + (value / 1000000).toFixed(1) + 'M';
  if (value >= 1000) return '$' + (value / 1000).toFixed(0) + 'K';
  return '$' + value.toFixed(0);
}

// Calculate results
function calculate() {
  const numSuppliers = parseInt(document.getElementById('numSuppliers').value) || 25;
  const portfolioValue = parseFloat(document.getElementById('portfolioValue').value) || 50000000;
  const dailyCost = parseFloat(document.getElementById('dailyCost').value) || 1000000;
  const qualDays = parseInt(document.getElementById('qualDays').value) || 180;
  const singleSource = parseInt(document.getElementById('singleSource').value) / 100;
  const monitoring = document.getElementById('monitoring').value;
  
  const baseProbability = 0.05;
  const detectionMultiplier = { 'none': 1.0, 'annual': 0.9, 'quarterly': 0.7, 'continuous': 0.5 }[monitoring];
  const highRiskSuppliers = Math.round(numSuppliers * singleSource);
  const singleSourceExposure = highRiskSuppliers * baseProbability * qualDays * dailyCost * detectionMultiplier;
  const multiSourceSuppliers = numSuppliers - highRiskSuppliers;
  const multiSourceExposure = multiSourceSuppliers * baseProbability * (qualDays * 0.3) * dailyCost * 0.3 * detectionMultiplier;
  const totalExposure = singleSourceExposure + multiSourceExposure;
  const earlyWarningValue = totalExposure * 0.9;
  const annualSolutionCost = 150000;
  const paybackMonths = (annualSolutionCost / earlyWarningValue) * 12;
  
  calculatedResults = {
    totalExposure, highRiskSuppliers,
    avgExposure: totalExposure / numSuppliers,
    earlyWarningValue, paybackMonths,
    singleSource, monitoring, numSuppliers
  };
  
  openModal();
}

function openModal() {
  document.getElementById('leadModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  document.getElementById('leadModal').classList.remove('active');
  document.body.style.overflow = 'auto';
}

document.getElementById('leadModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

// function submitLead(event) {
//   event.preventDefault();
  
//   const email = document.getElementById('email').value;
//   if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
//     alert('Please enter a valid email address.');
//     return;
//   }
  
//   const leadData = {
//     firstName: document.getElementById('firstName').value,
//     lastName: document.getElementById('lastName').value,
//     email: email,
//     company: document.getElementById('company').value,
//     title: document.getElementById('title').value || '',
//     source: 'Supplier Risk Calculator',
//     timestamp: new Date().toISOString()
//   };
  
//   console.log('Lead captured:', leadData);
//   showResults();
//   closeModal();
// }

function showResults() {
  if (!calculatedResults) return;
  const r = calculatedResults;
  
  document.getElementById('totalExposure').textContent = formatCurrency(r.totalExposure);
  document.getElementById('highRiskCount').textContent = r.highRiskSuppliers;
  document.getElementById('avgExposure').textContent = formatCurrency(r.avgExposure);
  document.getElementById('earlyWarning').textContent = formatCurrency(r.earlyWarningValue);
  document.getElementById('payback').textContent = r.paybackMonths < 1 ? '<1 mo' : r.paybackMonths.toFixed(1) + ' mo';
  
  const insights = [];
  if (r.singleSource > 0.5) insights.push('Your high single-source dependency (' + Math.round(r.singleSource * 100) + '%) significantly amplifies risk exposure.');
  if (r.monitoring === 'none' || r.monitoring === 'annual') insights.push('Moving to continuous monitoring could reduce exposure by up to 50%.');
  if (r.paybackMonths < 3) insights.push('With a ' + r.paybackMonths.toFixed(1) + '-month payback, risk monitoring delivers rapid ROI.');
  if (r.highRiskSuppliers > 10) insights.push('Focus on qualifying alternates for your ' + r.highRiskSuppliers + ' single-source suppliers.');
  if (insights.length === 0) insights.push('Your risk management practices are relatively mature—consider advanced analytics.');
  
  document.getElementById('insightsList').innerHTML = insights.slice(0, 3).map(text => 
    '<div class="insight"><div class="insight-icon">→</div><div>' + text + '</div></div>'
  ).join('');
  
  document.getElementById('resultsLocked').style.display = 'none';
  document.getElementById('resultsContent').classList.add('visible');
}
</script>
<script>
jQuery(document).on('gform_confirmation_loaded', function(e, formId){
    if (formId == 293) {
        console.log("GF 293 confirmation callback fired!");

        closeModal();
        showResults();
    }
});

</script>
<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>
