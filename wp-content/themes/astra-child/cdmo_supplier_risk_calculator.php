<?php
/*
Template Name: CDMO Supplier Risk Cal
Description: Custom page template for displaying the CDMO Supplier Risk Calculator
*/
get_header(); // This includes the header.php file
?>

<style>
:root {
  --primary-blue: #002d72;
  --dark-blue: #001a47;
  --light-blue: #E6F3F9;
  --accent-blue: #00C7B1;
  --teal-accent: #00C7B1;
  --blue-293: #003DA5;
  --blue-639: #0095C8;
  --button-blue: #0035af;
  --button-border: #0036B0;
  --text-dark: #1A1A1A;
  --text-medium: #4A4A4A;
  --text-light: #6B6B6B;
  --border-light: #E0E6ED;
  --bg-white: #FFFFFF;
  --bg-gray: #F5F7FA;
  --red-alert: #DC3545;
  --orange-warning: #FF9800;
  --green-success: #28A745;
  --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
  --shadow-md: 0 2px 8px rgba(0,0,0,0.08);
  --shadow-lg: 0 4px 16px rgba(0,0,0,0.1);
  --radius: 10px;
  --transition: all 0.25s ease;
  --container-width: 1140px;
}

* {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
  color: var(--text-dark);
  background: var(--bg-gray);
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
}

h1,h2,h3,h4,h5,p, span{
  font-family: "Inter", sans-serif !important;
}

/* Container */
.container {
  max-width: var(--container-width);
  margin: 0 auto;
  padding: 0 20px;
}

/* Hero Section */
.hero {
  background: linear-gradient(180deg, #FFFFFF 0%, #F8FAFC 100%);
  padding: 44px 0 52px;
  border-bottom: 1px solid var(--border-light);
  margin-top: 120px;
}

.hero-content {
  text-align: center;
  max-width: 720px;
  margin: 0 auto;
}

.badge {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  background: var(--light-blue);
  padding: 6px 16px;
  border-radius: 18px;
  font-size: 15px;
  font-weight: 600;
  color: var(--primary-blue);
  margin-bottom: 16px;
  border: 1px solid rgba(0,45,114,0.15);
}

.badge-icon {
  width: 6px;
  height: 6px;
  background: var(--red-alert);
  border-radius: 50%;
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0%, 100% { opacity: 1; }
  50% { opacity: 0.5; }
}

.industry-name {
  font-size: 15px;
  font-weight: 500;
  color: var(--text-medium);
  margin-bottom: 16px;
  letter-spacing: 0.3px;
}

.hero h1 {
  font-size: clamp(36px, 5vw, 52px);
  font-weight: 700;
  line-height: 1.15;
  color: var(--text-dark);
  margin-bottom: 16px;
  letter-spacing: -0.02em;
}

.hero-accent {
  background: linear-gradient(90deg, var(--blue-293), var(--blue-639) 50%, var(--teal-accent));
  -webkit-background-clip: text;
  background-clip: text;
  -webkit-text-fill-color: transparent;
  display: inline;
}

.hero-description {
  font-size: 16px;
  color: var(--text-medium);
  line-height: 1.65;
  max-width: 680px;
  margin: 0 auto;
}

/* Main Section */
.main-section {
  padding: 36px 0 60px;
  background: var(--bg-gray);
}

.calculator-wrapper {
  display: grid;
  grid-template-columns: 1.15fr 0.85fr;
  gap: 20px;
  align-items: start;
}

/* Card Styling */
.card {
  background: var(--bg-white);
  border-radius: var(--radius);
  box-shadow: var(--shadow-sm);
  padding: 28px;
  border: 1px solid var(--border-light);
}

.card-header {
  margin-bottom: 24px;
  padding-bottom: 18px;
  border-bottom: 1px solid var(--border-light);
}

.card-title {
  font-size: 20px;
  font-weight: 700;
  color: var(--text-dark);
  margin-bottom: 6px;
  letter-spacing: -0.01em;
}

.card-subtitle {
  font-size: 15px;
  color: var(--text-light);
  font-weight: 400;
  line-height: 1.5;
}

/* Form Styling */
.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 16px;
  margin-bottom: 16px;
}

.form-group {
  margin-bottom: 16px;
}

.form-group.full-width {
  grid-column: 1 / -1;
}

.form-label {
  display: block;
  font-size: 15px;
  font-weight: 600;
  color: var(--text-dark);
  margin-bottom: 6px;
}

.form-helper {
  font-weight: 400;
  color: var(--text-light);
  font-size: 12px;
}

.form-input {
  width: 100%;
  padding: 9px 12px;
  border: 1.5px solid var(--border-light);
  border-radius: 7px;
  font-size: 14px;
  font-family: inherit;
  color: var(--text-dark);
  transition: var(--transition);
  background: var(--bg-white);
}

.form-input:focus {
  outline: none;
  border-color: var(--teal-accent);
  box-shadow: 0 0 0 3px rgba(0,199,177,0.06);
}

.form-select {
  appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8'%3E%3Cpath fill='%234A4A4A' d='M6 8L0 0h12z'/%3E%3C/svg%3E");
  background-repeat: no-repeat;
  background-position: right 12px center;
  padding-right: 36px;
  cursor: pointer;
}

/* Slider */
.slider-wrapper {
  position: relative;
  padding-top: 6px;
}

.slider-value {
  position: absolute;
  right: 0;
  top: -20px;
  font-size: 14px;
  font-weight: 700;
  color: var(--teal-accent);
}

.slider {
  -webkit-appearance: none;
  width: 100%;
  height: 4px;
  border-radius: 2px;
  background: var(--border-light);
  outline: none;
}

.slider::-webkit-slider-thumb {
  -webkit-appearance: none;
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: var(--teal-accent);
  cursor: pointer;
  box-shadow: 0 1px 4px rgba(0,199,177,0.3);
  transition: var(--transition);
}

.slider::-webkit-slider-thumb:hover {
  transform: scale(1.15);
}

.slider::-moz-range-thumb {
  width: 16px;
  height: 16px;
  border-radius: 50%;
  background: var(--teal-accent);
  cursor: pointer;
  border: none;
  box-shadow: 0 1px 4px rgba(0,199,177,0.3);
}

/* Updated Button Styles */
.btn-calculate,
.btn-unlock {
  width: 100%;
  padding: 17px 25px !important;
  background-color: transparent !important;
  color: var(--button-blue) !important;
  border: 2px solid var(--button-border) !important;
  border-radius: 50px !important;
  font-size: 16px !important;
  font-weight: 500 !important;
  line-height: 1em !important;
  font-family: "Inter", sans-serif !important;
  cursor: pointer;
  transition: all 0.3s ease !important;
  margin-top: 8px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
}

.btn-calculate:hover,
.btn-unlock:hover {
  background-color: var(--button-blue) !important;
  color: #fff !important;
  border-color: var(--button-blue) !important;
  transform: none;
  box-shadow: none;
}

.btn-calculate:active,
.btn-unlock:active {
  transform: scale(0.98);
}

/* Results Card */
.results-card {
  position: sticky;
  top: 90px;
}

.results-header {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  padding: 24px 32px;
  border-radius: var(--radius) var(--radius) 0 0;
  margin: -28px -28px 0 -28px;
  text-align: center;
}

.results-title {
  font-size: 22px;
  font-weight: 800;
  color: #fff;
  margin: 0;
}

.results-body {
  padding: 24px 0 0;
}

/* Locked State */
.locked-state {
  text-align: center;
  padding: 32px 16px;
}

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

.locked-title {
  font-size: 18px;
  font-weight: 700;
  color: var(--text-dark);
  margin-bottom: 10px;
}

.locked-description {
  font-size: 15px;
  color: var(--text-medium);
  margin-bottom: 20px;
  line-height: 1.5;
}

/* Results Content */
.results-content {
  display: none;
}

.results-content.visible {
  display: block;
  animation: fadeIn .4s ease-out;
}

@keyframes fadeIn {
  from { opacity: 0; transform: translateY(10px); }
  to { opacity: 1; transform: translateY(0); }
}

.result-primary {
  text-align: center;
  padding: 24px;
  background: linear-gradient(135deg, #FFF8F8, #FFFFFF);
  border-radius: 8px;
  margin-bottom: 18px;
  border: 2px solid #FFE5E5;
}

.result-label-main {
  font-size: 11px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text-medium);
  margin-bottom: 8px;
}

.result-value-main {
  font-size: 36px;
  font-weight: 800;
  color: var(--red-alert);
  letter-spacing: -0.02em;
}

.result-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 10px;
  margin-bottom: 18px;
}

.result-item {
  background: var(--bg-gray);
  padding: 14px;
  border-radius: 7px;
  text-align: center;
  transition: var(--transition);
  border: 1px solid var(--border-light);
}

.result-item:hover {
  transform: translateY(-2px);
  box-shadow: var(--shadow-sm);
}

.result-item.warning {
  background: #FFF8E1;
  border-color: #FFE082;
}

.result-item.success {
  background: #E8F5E9;
  border-color: #A5D6A7;
}

.result-label {
  font-size: 10px;
  font-weight: 600;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: var(--text-light);
  margin-bottom: 6px;
}

.result-value {
  font-size: 22px;
  font-weight: 800;
  color: var(--text-dark);
}

.result-item.warning .result-value {
  color: var(--orange-warning);
}

.result-item.success .result-value {
  color: var(--green-success);
}

/* Insights */
.insights-box {
  background: var(--light-blue);
  border-radius: 7px;
  padding: 16px;
  border: 1px solid rgba(0,199,177,0.12);
}

.insights-title {
  font-size: 15px;
  font-weight: 700;
  color: var(--teal-accent);
  margin-bottom: 12px;
}

.insight-item {
  display: flex;
  gap: 8px;
  padding: 8px 0;
  border-bottom: 1px solid rgba(0,199,177,0.08);
  font-size: 12px;
  color: var(--text-medium);
  line-height: 1.5;
}

.insight-item:last-child {
  border-bottom: none;
  padding-bottom: 0;
}

.insight-icon {
  color: var(--teal-accent);
  font-weight: 700;
  flex-shrink: 0;
}

/* Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.6);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  opacity: 0;
  visibility: hidden;
  transition: var(--transition);
  backdrop-filter: blur(4px);
}

.modal-overlay.active {
  opacity: 1;
  visibility: visible;
}

.modal-box {
  background: white;
  border-radius: 20px;
  width: 90%;
  max-width: 480px;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 30px 60px rgba(0,0,0,0.3);
  transform: scale(0.95);
  transition: var(--transition);
  animation: modalSlideUp .3s ease-out;
}

@keyframes modalSlideUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.modal-overlay.active .modal-box {
  transform: scale(1);
}

.modal-header {
  background: linear-gradient(135deg, var(--blue-293), var(--blue-639));
  color: #fff;
  padding: 30px;
  border-radius: 20px 20px 0 0;
  text-align: center;
  position: relative;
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
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  transition: all .2s;
  padding: 0;
  line-height: 1;
}

.modal-close:hover {
  background: rgba(255,255,255,.3);
  transform: scale(1.1);
}

.modal-title {
  font-size: 24px;
  font-weight: 700;
  color: #fff;
  margin: 0 0 8px;
}

.modal-description {
  font-size: 14px;
  color: #fff;
  opacity: .95;
  margin: 0;
}

.modal-body {
  padding: 30px;
}

/* Gravity Forms Styling */
.modal-content .gform_wrapper,
.modal-body .gform_wrapper {
  margin: 0 !important;
}

.modal-content .gform_body,
.modal-body .gform_body {
  margin-bottom: 16px;
}

.modal-content .gfield,
.modal-body .gfield {
  margin-bottom: 5px !important;
}

.modal-content .gfield_label,
.modal-body .gfield_label {
  display: block;
  font-size: 15px;
  font-weight: 700;
  color: #1e3a5f;
  text-transform: uppercase;
  letter-spacing: .03em;
  margin-bottom: 8px;
}

.modal-content .gfield_required,
.modal-body .gfield_required {
  color: var(--red-alert);
}

.modal-content .ginput_container input[type="text"],
.modal-content .ginput_container input[type="email"],
.modal-content .ginput_container input[type="tel"],
.modal-body .ginput_container input[type="text"],
.modal-body .ginput_container input[type="email"],
.modal-body .ginput_container input[type="tel"] {
  width: 100%;
  padding: 13px 16px;
  border: 2px solid #e1e8f0;
  border-radius: 12px;
  font-size: 15px;
  font-family: inherit;
  transition: all .2s;
  outline: none;
  background: #fff;
}

.modal-content .ginput_container input:focus,
.modal-body .ginput_container input:focus {
  border-color: var(--blue-639);
  box-shadow: 0 0 0 4px rgba(0,149,200,.12);
}

/* Gravity Form Submit Button */
.modal-content .gform_button,
.modal-body .gform_button {
  width: 100%;
  padding: 17px 25px !important;
  background-color: transparent !important;
  color: var(--button-blue) !important;
  border: 2px solid var(--button-border) !important;
  border-radius: 50px !important;
  font-size: 16px !important;
  font-weight: 500 !important;
  line-height: 1em !important;
  font-family: "Inter", sans-serif !important;
  cursor: pointer;
  transition: all 0.3s ease !important;
  margin-top: 8px;
  box-shadow: none !important;
}

.modal-content .gform_button:hover,
.modal-body .gform_button:hover {
  background-color: var(--button-blue) !important;
  color: #fff !important;
  border-color: var(--button-blue) !important;
  transform: none !important;
  box-shadow: none !important;
}

.modal-content .gform_button:active,
.modal-body .gform_button:active {
  transform: scale(0.98) !important;
}

.modal-footer {
  text-align: center;
  font-size: 12px;
  color: var(--text-light);
  margin-top: 16px;
  line-height: 1.6;
}

.modal-footer a {
  color: var(--blue-293);
  text-decoration: underline;
}

.modal-footer a:hover {
  text-decoration: none;
}

/* Responsive */
@media (max-width: 968px) {
  .calculator-wrapper {
    grid-template-columns: 1fr;
  }
  
  .results-card {
    position: static;
  }
  
  .hero h1 {
    font-size: 32px;
  }
  
  .card {
    padding: 24px;
  }
  
  .form-row {
    grid-template-columns: 1fr;
    gap: 12px;
  }
}

@media (max-width: 640px) {
  .hero {
    margin-top: 80px;
  }
  
  .result-grid {
    grid-template-columns: 1fr;
  }
  
  .hero {
    padding: 28px 0 36px;
  }
  
  .hero h1 {
    font-size: 26px;
  }
  
  .result-value-main {
    font-size: 32px;
  }
  
  .card {
    padding: 20px;
  }
  
  /* Mobile Button Styles */
  .btn-calculate,
  .btn-unlock,
  .modal-content .gform_button,
  .modal-body .gform_button {
    padding: 10px 15px !important;
    font-size: 15px !important;
  }
  
  .form-row {
    gap: 12px;
  }
}
</style>

<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <div class="hero-content">
      <div class="badge">
        <div class="badge-icon"></div>
        <span>Risk Assessment Tool</span>
      </div>
      <p class="industry-name">Contract Manufacturing and Development Organization (CDMO)</p>
      <h1>Supplier <span class="hero-accent">Risk Calculator</span></h1>
      <p class="hero-description">
        Quantify your CDMO's exposure to indirect procurement supplier disruptions across facilities, equipment, lab supplies, and services. Calculate operational impact costs and ROI of proactive supplier risk intelligence.
      </p>
    </div>
  </div>
</section>

<!-- Main Calculator Section -->
<section class="main-section">
  <div class="container">
    <div class="calculator-wrapper">
      
      <!-- Input Card -->
      <div class="card">
        <div class="card-header">
          <h2 class="card-title">Your CDMO Indirect Procurement Risk Profile</h2>
          <p class="card-subtitle">Assess supplier risk across facilities, equipment, packaging, lab supplies, IT, and critical services</p>
        </div>
        
        <form id="calculatorForm">
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Critical Indirect Suppliers</label>
              <input type="number" id="numSuppliers" class="form-input" value="45" min="5" max="500">
            </div>
            
            <div class="form-group">
              <label class="form-label">
                Annual Indirect Spend
                <span class="form-helper">($M USD)</span>
              </label>
              <input type="number" id="materialSpend" class="form-input" value="85" min="1" max="5000" step="1">
            </div>
          </div>
          
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">
                Spend Under Contract
                <span class="form-helper">(%)</span>
              </label>
              <input type="number" id="contractCompliance" class="form-input" value="65" min="0" max="100">
            </div>
            
            <div class="form-group">
              <label class="form-label">
                Spend Concentration
                <span class="form-helper">(Top 3 Categories %)</span>
              </label>
              <input type="number" id="clientPrograms" class="form-input" value="70" min="10" max="100">
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">
              Supplier Qualification Time
              <span class="form-helper">(Days)</span>
            </label>
            <input type="number" id="qualDays" class="form-input" value="120" min="30" max="365">
          </div>
          
          <div class="form-group">
            <label class="form-label">Single-Source Supplier Dependencies</label>
            <div class="slider-wrapper">
              <span class="slider-value" id="singleSourceValue">35%</span>
              <input type="range" id="singleSource" class="slider" min="0" max="100" value="35">
            </div>
          </div>
          
          <div class="form-group">
            <label class="form-label">Current Supplier Risk Monitoring</label>
            <select id="monitoring" class="form-input form-select">
              <option value="none">No formal monitoring</option>
              <option value="annual">Annual reviews only</option>
              <option value="quarterly" selected>Quarterly assessments</option>
              <option value="continuous">Continuous monitoring</option>
            </select>
          </div>
          
          <button type="button" class="btn-calculate" onclick="calculate()">
            <span>📊</span>
            <span>Calculate Risk Exposure</span>
          </button>
        </form>
      </div>
      
      <!-- Results Card -->
      <div class="card results-card">
        <div class="results-header">
          <h2 class="results-title">Your Risk Analysis</h2>
        </div>
        <div class="results-body">
          
          <!-- Locked State -->
          <div class="locked-state" id="lockedState">
            <div class="lock-icon">🔒</div>
            <h3 class="locked-title">Unlock Your Complete Analysis</h3>
            <p class="locked-description">
              Get your personalized indirect procurement risk analysis with CDMO-specific insights, operational impact assessments, and actionable mitigation strategies.
            </p>
            <button class="btn-unlock" onclick="calculate()" style="margin-top:15px;">
              <span>🔓</span>
              <span>Unlock My Results</span>
            </button>
          </div>
          
          <!-- Results Content -->
          <div class="results-content" id="resultsContent">
            <div class="result-primary">
              <div class="result-label-main">Total Annual Risk Exposure</div>
              <div class="result-value-main" id="totalExposure">$0</div>
            </div>
            
            <div class="result-grid">
              <div class="result-item">
                <div class="result-label">High-Risk Suppliers</div>
                <div class="result-value" id="highRiskCount">0</div>
              </div>
              <div class="result-item warning">
                <div class="result-label">Categories at Risk</div>
                <div class="result-value" id="programsAtRisk">0</div>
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
            
            <div class="insights-box">
              <h4 class="insights-title">Key Indirect Procurement Risk Insights</h4>
              <div id="insightsList"></div>
            </div>
          </div>
          
        </div>
      </div>
      
    </div>
  </div>
</section>

<!-- Modal -->
<div class="modal-overlay" id="leadModal">
  <div class="modal-box">
    <div class="modal-header">
      <button class="modal-close" onclick="closeModal()">×</button>
      <h3 class="modal-title">Unlock Your Risk Analysis</h3>
      <p class="modal-description">Get your personalized indirect procurement risk results and actionable recommendations</p>
    </div>
    <div class="modal-body">
      <?php echo do_shortcode('[gravityform id="304" title="false" description="false" ajax="true"]'); ?>
      
      <p class="modal-footer">
        By submitting, you agree to our <a href="https://staging.zycus.com/privacy-policy">Privacy Policy</a>.<br>
        We'll never share your information.
      </p>
    </div>
  </div>
</div>

<script>
let calculatedResults = null;

// Format currency
function formatCurrency(value) {
  if (value >= 1000000000) return '$' + (value / 1000000000).toFixed(1) + 'B';
  if (value >= 1000000) return '$' + (value / 1000000).toFixed(1) + 'M';
  if (value >= 1000) return '$' + (value / 1000).toFixed(0) + 'K';
  return '$' + value.toFixed(0);
}

// Slider value update
document.addEventListener('DOMContentLoaded', function() {
  const singleSourceSlider = document.getElementById('singleSource');
  if (singleSourceSlider) {
    singleSourceSlider.addEventListener('input', function() {
      document.getElementById('singleSourceValue').textContent = this.value + '%';
    });
  }
});

// Calculate function - ALWAYS RUNS BEFORE OPENING MODAL
function calculate() {
  console.log('Calculate button clicked');
  
  const numSuppliers = parseInt(document.getElementById('numSuppliers').value) || 45;
  const materialSpend = parseFloat(document.getElementById('materialSpend').value) * 1000000 || 85000000;
  const contractCompliance = parseInt(document.getElementById('contractCompliance').value) || 65;
  const clientPrograms = parseInt(document.getElementById('clientPrograms').value) || 70;
  const qualDays = parseInt(document.getElementById('qualDays').value) || 120;
  const singleSource = parseInt(document.getElementById('singleSource').value) / 100;
  const monitoring = document.getElementById('monitoring').value;
  
  // Calculate risk based on non-contracted spend
  const nonContractedSpend = materialSpend * (1 - contractCompliance / 100);
  const avgDailySpend = materialSpend / 365;
  
  const baseProbability = 0.06;
  const detectionMultiplier = {
    'none': 1.0,
    'annual': 0.85,
    'quarterly': 0.65,
    'continuous': 0.4
  }[monitoring];
  
  const highRiskSuppliers = Math.round(numSuppliers * singleSource);
  const programsAtRisk = Math.round((clientPrograms / 10) * singleSource * 0.8);
  
  // Risk exposure based on non-contracted spend and disruption probability
  const contractRiskMultiplier = 1 + (1 - contractCompliance / 100);
  const singleSourceExposure = highRiskSuppliers * baseProbability * (qualDays * 0.5) * avgDailySpend * detectionMultiplier * contractRiskMultiplier;
  const multiSourceExposure = (numSuppliers - highRiskSuppliers) * baseProbability * (qualDays * 0.15) * avgDailySpend * 0.3 * detectionMultiplier;
  const totalExposure = singleSourceExposure + multiSourceExposure;
  
  const earlyWarningValue = totalExposure * 0.85;
  const annualSolutionCost = 180000;
  const paybackMonths = (annualSolutionCost / earlyWarningValue) * 12;
  
  calculatedResults = {
    totalExposure,
    highRiskSuppliers,
    programsAtRisk,
    earlyWarningValue,
    paybackMonths,
    singleSource,
    monitoring,
    numSuppliers,
    clientPrograms,
    contractCompliance,
    qualDays,
    nonContractedSpend
  };
  
  console.log('Calculated results:', calculatedResults);
  openModal();
}

// Modal functions
function openModal() {
  console.log('Opening modal with calculatedResults:', calculatedResults);
  document.getElementById('leadModal').classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeModal() {
  console.log('Closing modal');
  document.getElementById('leadModal').classList.remove('active');
  document.body.style.overflow = 'auto';
}

// Close modal on overlay click
document.getElementById('leadModal').addEventListener('click', function(e) {
  if (e.target === this) closeModal();
});

// Show results
function showResults() {
  console.log('ShowResults called with calculatedResults:', calculatedResults);
  
  if (!calculatedResults) {
    console.error('No calculated results found!');
    alert('Please try calculating again by clicking "Calculate Risk Exposure"');
    return;
  }
  
  const r = calculatedResults;
  
  console.log('Displaying results:', r);
  
  document.getElementById('totalExposure').textContent = formatCurrency(r.totalExposure);
  document.getElementById('highRiskCount').textContent = r.highRiskSuppliers;
  document.getElementById('programsAtRisk').textContent = r.programsAtRisk;
  document.getElementById('earlyWarning').textContent = formatCurrency(r.earlyWarningValue);
  document.getElementById('payback').textContent = r.paybackMonths < 1 ? '<1 mo' : r.paybackMonths.toFixed(1) + ' mo';
  
  // Generate insights
  const insights = [];
  
  if (r.singleSource > 0.4) {
    insights.push('Your ' + Math.round(r.singleSource * 100) + '% single-source dependency across indirect categories creates operational vulnerability. With ' + r.clientPrograms + '% spend concentration, a major supplier failure could cascade across multiple categories.');
  }
  
  if (r.contractCompliance < 70) {
    insights.push('Only ' + r.contractCompliance + '% of spend is under contract, leaving ' + formatCurrency(r.nonContractedSpend) + ' exposed to market volatility. Increasing contract coverage reduces price risk and improves budget predictability.');
  }
  
  if (r.clientPrograms > 65) {
    insights.push('High spend concentration (' + r.clientPrograms + '%) in top categories increases exposure. Consider strategic diversification across facilities management, packaging, and lab equipment suppliers.');
  }
  
  if (r.monitoring === 'none' || r.monitoring === 'annual') {
    insights.push('Continuous supplier monitoring provides 60-90 days early warning for indirect categories like facilities services, lab equipment, and packaging—critical time to qualify alternatives before disruption.');
  }
  
  if (r.paybackMonths < 4) {
    insights.push('With a ' + r.paybackMonths.toFixed(1) + '-month payback, supplier risk intelligence delivers rapid ROI by preventing disruptions in critical indirect categories like HVAC, clean utilities, and lab consumables.');
  }
  
  if (r.highRiskSuppliers > 15) {
    insights.push('Focus on dual-sourcing strategies for your ' + r.highRiskSuppliers + ' single-source suppliers across critical indirect categories to reduce operational risk and ensure business continuity.');
  }
  
  if (insights.length === 0) {
    insights.push('Your indirect procurement risk management is relatively mature—consider AI-powered predictive analytics to monitor supplier financial health, geopolitical risks, and ESG compliance.');
  }
  
  document.getElementById('insightsList').innerHTML = insights.slice(0, 4).map(text => 
    '<div class="insight-item"><div class="insight-icon">→</div><div>' + text + '</div></div>'
  ).join('');
  
  document.getElementById('lockedState').style.display = 'none';
  document.getElementById('resultsContent').classList.add('visible');
  
  console.log('Results displayed successfully');
  
  // Scroll to results
  setTimeout(function() {
    document.getElementById('resultsContent').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
  }, 100);
}

// Gravity Forms callback
(function($) {
  $(document).on('gform_confirmation_loaded', function(event, formId) {
    console.log('gform_confirmation_loaded fired for form:', formId);
    if (formId == 304) {
      console.log('Form 304 confirmed - Calculated results exist:', !!calculatedResults);
      closeModal();
      setTimeout(function() {
        showResults();
      }, 300);
    }
  });
})(jQuery);

console.log('Calculator script loaded successfully');
</script>

<?php echo do_shortcode('[elementor-template id="246703"]'); ?> 

<?php
get_footer(); // This includes the footer.php file
?>